"""Regression checks for the pinned translator's PHP statement shapes."""
import subprocess
import unittest
from itertools import count

from compact import compact, fold_temporaries, share_stores
from optimize import inline_operations


class CompactTest(unittest.TestCase):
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
