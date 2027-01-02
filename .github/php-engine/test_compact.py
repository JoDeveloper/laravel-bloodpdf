"""Regression checks for the pinned translator's PHP statement shapes."""
import subprocess
import unittest
from hashlib import sha256
from itertools import count
from pathlib import Path
from unittest.mock import patch

from compact import compact, fold_temporaries, initialize_memory, share_stores
from optimize import inline_operations, short_string_paths


class CompactTest(unittest.TestCase):
    def test_shipped_engine_keeps_reviewed_shortcuts_after_translation(self):
        # Function numbers can move on any upstream release. Check the emitted
        # call sites so a stale fingerprint cannot silently slow down PHP.
        engine = Path(__file__).resolve().parents[2] / "resources/php/engine"
        missing = {
            r"namespace\__inlineText($l0, $l1, true)",
            r"namespace\__inlineText($l0, $l1, false)",
            r"namespace\__packText($l0, $l1, $l2)",
            r"namespace\__fill($__bloodpdfEngineM, $l7, 0, 65536)",
            r"[, $ptr, $len, $cap] = \unpack('P3'",
        }
        for path in engine.rglob("*.php"):
            source = path.read_text()
            missing = {call for call in missing if call not in source}
            if not missing:
                break
        self.assertFalse(missing, f"Review translated helper fingerprints for {missing}")

    def test_inline_strings_require_every_reviewed_function(self):
        kinds = ['trim', 'trim_start', 'trim_end', 'pack', 'lower']
        functions = [f"function f{i}($l0, $l1) {{\n}}" for i in range(len(kinds))]
        reviewed = {sha256(body.encode()).hexdigest(): kind for body, kind in zip(functions, kinds)}
        with patch('optimize.SHORT_STRINGS', reviewed):
            self.assertEqual(len(short_string_paths(functions)), 3)
            for i in range(len(functions)):
                changed = functions.copy()
                changed[i] = changed[i].replace('}', 'return; }')
                self.assertEqual(short_string_paths(changed), {})

    def test_initial_data_segment_preserves_padding_and_guard_bytes(self):
        init = r"""$__bloodpdfEngineM = str_repeat("\0", 1 * 65536 + 8); global $__bloodpdfEngineN; $__bloodpdfEngineN = 1 * 65536;
$__bloodpdfEngineM = substr_replace($__bloodpdfEngineM, base64_decode('AAH/'), 65000, 3);"""
        result = initialize_memory(init)
        self.assertNotIn("substr_replace", result)
        php = ("<?php\n" + init + "\n$reference = $__bloodpdfEngineM;\n" + result +
               "\nif ($reference !== $__bloodpdfEngineM || $__bloodpdfEngineN !== 65536) exit(1);")
        subprocess.run(["php"], input=php, text=True, timeout=5, check=True)
        with self.assertRaises(ValueError):
            initialize_memory(init.replace("65000", "65543"))

    def test_nested_block_exits_and_loop_back_edges(self):
        body = """$l1 = 0;
do {
while (true) {
do {
if ($l0 === 0) { break 3; }
$l0 = $l0 - 1;
if ($l0 & 1) { continue 2; }
if ($l0 === 2) { break 1; }
$l1 = $l1 + 1;
} while (false);
$l1 = $l1 + 3;
}
} while (false);
return $l1;
}"""
        result = compact(body)
        self.assertIn("continue 1;", result)
        self.assertIn("goto B", result)
        php = ("<?php\nfunction original($l0) {\n" + body +
               "\nfunction optimized($l0) {\n" + result +
               "\nfor ($i = 0; $i < 20; ++$i) if (original($i) !== optimized($i)) exit(1);")
        subprocess.run(["php"], input=php, text=True, timeout=5, check=True)

    def test_trapping_load_is_never_moved_past_a_guard_or_another_call(self):
        load = "$t0 = __loadI32($l0);\n"
        for use in ("return $l1 && $t0;", "return $l1 ? 0 : $t0;",
                    "return F1::run(F2::run(), $t0);", "return $t0 + $t0;"):
            self.assertEqual(fold_temporaries(load + use), load + use)
        self.assertEqual(fold_temporaries(load + "return $t0;"), "return (__loadI32($l0));")

    def test_only_contiguous_stores_to_the_same_base_are_shared(self):
        writes = ("__storeI64($l0 + 48, $l1);\n__storeI64($l0 + 40, 0);\n"
                  "__storeI32($l0 + 36, 0);\n__storeI32($l0 + 32, $l2);")
        self.assertEqual(share_stores(writes), "__store24($l0 + 32, $l1, 0, $l2);")
        for change in ("$l3 + 40", "$l0 + 41"):
            mixed = writes.replace("$l0 + 40", change)
            self.assertEqual(share_stores(mixed), mixed)

    def test_site_numbers_match_the_training_pass(self):
        body = ("global $__bloodpdfEngineM, $__bloodpdfEngineN;\n"
                "$t0 = __loadI32($l1);\n$t1 = __loadI64($l1 + 8);")
        training = inline_operations(body, count(), None)
        self.assertIn("__hit(1);\n$t1", training)
        final = inline_operations(body, count(), {1})
        self.assertNotIn("__hit", final)
        self.assertIn("__loadI32($l1)", final)
        self.assertIn("$addr + 8 > $__bloodpdfEngineN", final)


if __name__ == "__main__":
    unittest.main()
