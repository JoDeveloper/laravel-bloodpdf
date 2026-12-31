<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2005 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
do {
do {
$l7 = (int)(($l0 === 0));
$t0 = $l7;
if ($t0) { break 1; }
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = __ltu64(16, $l5);
if ($t2) { break 1; }
$t3 = __ltu64(4294967295, (($l3 | $l1) | $l4));
if ($t3) { break 1; }
F1999::run($l6);
$l1 = __mul64($l4, $l3);
$l4 = __add64($l1, 8);
$t4 = F18::run(($l0 & 0xFFFFFFFF), (__ltu64(2147483647, $l4)) ? 4294967295 : (($l4 & 0xFFFFFFFF)));
$l7 = $t4;
$t5 = ($l7 === 0);
if ($t5) { break 2; }
$t6 = __loadI64(0 + 435744);
__storeI64(0 + 435744, __add64($t6, $l4));
__storeI64((($l7 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$s0 = $l7;
return $s0;
} while (false);
$t7 = F2001::run($l3, $l4, $l5, $l6);
$l5 = $t7;
do {
$t8 = $l7;
if ($t8) { break 1; }
do {
$l3 = __mul64($l4, $l3);
$l3 = (__ltu64($l2, $l3)) ? $l2 : $l3;
$l4 = __mul64($l4, $l1);
$l7 = (int)(($l1 === 0));
$l4 = ($l7) ? $l3 : ((__ltu64($l3, $l4)) ? $l3 : $l4);
$t9 = ($l4 === 0);
if ($t9) { break 1; }
$l8 = ($l4 & 0xFFFFFFFF);
$t10 = ($l8 === 0);
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l5 & 0xFFFFFFFF), ($l0 & 0xFFFFFFFF), $l8);
} while (false);
$t11 = $l7;
if ($t11) { break 1; }
F15::run(($l0 & 0xFFFFFFFF));
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F22::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
