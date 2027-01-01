<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2608 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
do {
$t0 = __ltu64($l4, $l3);
if ($t0) { break 1; }
$t1 = __ltu64($l2, $l4);
if ($t1) { break 1; }
do {
$t2 = ($l3 === $l2);
if ($t2) { break 1; }
$t3 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = (__s32($t3) <= __s32(4294967231));
if ($t4) { break 3; }
} while (false);
do {
$t5 = ($l4 === $l2);
if ($t5) { break 1; }
$t6 = __loadI328S((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = (__s32($t6) <= __s32(4294967231));
if ($t7) { break 4; }
} while (false);
F472::run($l0, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l4, $l3), 1140726275);
return;
} while (false);
F48::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
