<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F884 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$t0 = F372::run($l3, 0.0, 1.0);
$l3 = $t0;
if (($addr = $l1 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l4 = __fdiv(((float)$t1), (255.0));
if (($addr = $l2 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l5 = __fdiv(((float)$t2), (255.0));
$l6 = $l4 + ($l3 * ($l5 - $l4));
$t3 = F372::run(($l6 * (255.0)) + (0.5), 0.0, 255.0);
$l7 = $t3;
do {
$t4 = (((int)(($l6 <= (1.0E-6)))) === 0);
if ($t4) { break 1; }
__storeI32($l0, 0);
return;
} while (false);
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t5;
if (($addr = $l2 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t6;
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t7;
if (($addr = $l2 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t8;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $l4 * ((float)$t9);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = F372::run((__fdiv(($l12 + ($l3 * (($l5 * ((float)$t10)) - $l12))), $l6)) + (0.5), 0.0, 255.0);
$l12 = $t11;
$l13 = $l4 * ((float)$l10);
$t12 = F372::run((__fdiv(($l13 + ($l3 * (($l5 * ((float)$l11)) - $l13))), $l6)) + (0.5), 0.0, 255.0);
$l13 = $t12;
$l4 = $l4 * ((float)$l8);
$t13 = F372::run((__fdiv(($l4 + ($l3 * (($l5 * ((float)$l9)) - $l4))), $l6)) + (0.5), 0.0, 255.0);
$l4 = $t13;
$l3 = \floor($l7);
__storeI328($l0 + 3, (($l3 != $l3)) ? 0 : (__sat_u32((__fmin((__fmax($l3, (0.0))), (255.0))))));
$l3 = \floor($l12);
__storeI328($l0, (($l3 != $l3)) ? 0 : (__sat_u32((__fmin((__fmax($l3, (0.0))), (255.0))))));
$l3 = \floor($l13);
__storeI328($l0 + 1, (($l3 != $l3)) ? 0 : (__sat_u32((__fmin((__fmax($l3, (0.0))), (255.0))))));
$l3 = \floor($l4);
__storeI328($l0 + 2, (($l3 != $l3)) ? 0 : (__sat_u32((__fmin((__fmax($l3, (0.0))), (255.0))))));
}
}
