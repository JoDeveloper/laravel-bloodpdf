<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1436 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
do {
$t0 = F1039::run($l1);
$t1 = (((int)(($t0 <= (0.014443844)))) === 0);
if ($t1) { break 1; }
F1040::run($l0, $l1);
return;
} while (false);
do {
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2;
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t3;
$l4 = (($l2 > $l3)) ? $l2 : $l3;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t4;
$l4 = (($l4 > $l5)) ? $l4 : $l5;
$t5 = $l4;
if ($t5) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t6);
return;
} while (false);
$l6 = 0.0;
do {
$l7 = __fdiv(((float)$l4), (255.0));
$l7 = __fdiv(($l7 + (-0.33)), $l7);
$t7 = (((int)(($l7 >= (0.0)))) === 0);
if ($t7) { break 1; }
$l6 = $l7;
$t8 = ($l7 != (0.0));
if ($t8) { break 1; }
$l6 = 0.0;
} while (false);
$t9 = F372::run(\floor((($l6 * ((float)$l5)) + (0.5))), 0.0, 255.0);
$l7 = $t9;
$t10 = F372::run(\floor((($l6 * ((float)$l3)) + (0.5))), 0.0, 255.0);
$l8 = $t10;
$t11 = F372::run(\floor((($l6 * ((float)$l2)) + (0.5))), 0.0, 255.0);
$l6 = $t11;
if (($addr = $l1 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3, $t12);
__storeI328($l0, (($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (255.0))))));
__storeI328($l0 + 1, (($l8 != $l8)) ? 0 : (__sat_u32((__fmin((__fmax($l8, (0.0))), (255.0))))));
__storeI328($l0 + 2, (($l6 != $l6)) ? 0 : (__sat_u32((__fmin((__fmax($l6, (0.0))), (255.0))))));
}
}
