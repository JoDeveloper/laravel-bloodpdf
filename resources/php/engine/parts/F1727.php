<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1727 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = ($l0 > 125311);
if ($t0) { break 1; }
$l2 = $l0 >> (5 & 31);
$t1 = __loadI328U(((($l2 | 1) + 273851) & 0xFFFFFFFF));
$t2 = __loadI328U(((($l2 & 4094) + 273851) & 0xFFFFFFFF));
$l3 = __add64((__add64((($l0 & 63)), (((($t1 + 96) & 0xFFFFFFFF) & 127)))), ((((($t2 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)));
$t3 = __ltu64(4134, $l3);
if ($t3) { break 2; }
$l2 = ((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t4 = __loadI328U((($l2 + 391971) & 0xFFFFFFFF));
$t5 = __loadI328U((($l2 + 391972) & 0xFFFFFFFF));
$l3 = ((((($t4 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)) | (((($t5 + 96) & 0xFFFFFFFF) & 127));
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$l1 = __add64((__mul64($l3, 3)), $l1);
$t7 = !__ltu64($l1, 588);
if ($t7) { break 3; }
$l2 = __mul32((($l1 & 0xFFFFFFFF)), 3);
$t8 = __loadI328U((($l2 + 390206) & 0xFFFFFFFF));
$t9 = __loadI328U((($l2 + 390208) & 0xFFFFFFFF));
$t10 = __loadI328U((($l2 + 390207) & 0xFFFFFFFF));
$l0 = (((((((((($t8 + 96) & 0xFFFFFFFF) & 127) << (14 & 31)) & 0xFFFFFFFF) | ((($t9 + 96) & 0xFFFFFFFF) & 127)) | ((((($t10 + 96) & 0xFFFFFFFF) & 127) << (7 & 31)) & 0xFFFFFFFF)) + $l0) & 0xFFFFFFFF) + 4293918720) & 0xFFFFFFFF;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
F41::run(1640754338, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1535662753, 13);
throw new \RuntimeException('wasm trap: unreachable');
}
}
