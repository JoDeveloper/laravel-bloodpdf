<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2158 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = ($l0 > 125311);
if ($t0) { break 1; }
do {
do {
$l2 = $l0;
$l3 = (($l2 >> 5) & 576460752303423487);
$l4 = $l3 & 4094;
$t1 = ((3915 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = __loadI328U(((((($l3 & 0xFFFFFFFF)) | 1) + 1061560) & 0xFFFFFFFF));
$t3 = __loadI328U((((($l4 & 0xFFFFFFFF)) + 1061560) & 0xFFFFFFFF));
$l2 = __add64((__add64(($l2 & 63), (((($t2 + 96) & 0xFFFFFFFF) & 127)))), ((((($t3 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)));
$t4 = (($l2 ^ \PHP_INT_MIN) < (4135 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
F48::run(1640754338, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640754338, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ((($l2 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t5 = __loadI328U((($l5 + 1251689) & 0xFFFFFFFF));
$t6 = __loadI328U((($l5 + 1251690) & 0xFFFFFFFF));
$l2 = ((((($t5 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)) | (((($t6 + 96) & 0xFFFFFFFF) & 127));
$t7 = ($l2 === 0);
if ($t7) { break 1; }
$l1 = __add64(((\is_int($v64 = $l2 * 3) ? $v64 : __mul64($l2, 3))), $l1);
$t8 = !(($l1 ^ \PHP_INT_MIN) < (588 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
$l5 = __mul32((($l1 & 0xFFFFFFFF)), 3);
$t9 = __loadI328U((($l5 + 1249924) & 0xFFFFFFFF));
$t10 = __loadI328U((($l5 + 1249926) & 0xFFFFFFFF));
$t11 = __loadI328U((($l5 + 1249925) & 0xFFFFFFFF));
$l0 = (((((((((((($t9 + 96) & 0xFFFFFFFF) & 127) << (14 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + ((($t10 + 96) & 0xFFFFFFFF) & 127)) & 0xFFFFFFFF) + ((((($t11 + 96) & 0xFFFFFFFF) & 127) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4293918720) & 0xFFFFFFFF;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
F48::run(1535662753, 13);
throw new \RuntimeException('wasm trap: unreachable');
}
}
