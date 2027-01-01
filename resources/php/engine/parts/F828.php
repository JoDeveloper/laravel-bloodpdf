<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F828 {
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
$t0 = F375::run($l3, 0.0, 1.0);
$l3 = $t0;
$t1 = __loadI328U($l1 + 3);
$l4 = __fdiv(((float)$t1), (255.0));
$t2 = __loadI328U($l2 + 3);
$l5 = __fdiv(((float)$t2), (255.0));
$l6 = $l4 + ($l3 * ($l5 - $l4));
$t3 = F375::run(($l6 * (255.0)) + (0.5), 0.0, 255.0);
$l7 = $t3;
do {
$t4 = (((int)(($l6 <= (1.0E-6)))) === 0);
if ($t4) { break 1; }
__storeI32($l0, 0);
return;
} while (false);
$t5 = __loadI328U($l1 + 2);
$l8 = $t5;
$t6 = __loadI328U($l2 + 2);
$l9 = $t6;
$t7 = __loadI328U($l1 + 1);
$l10 = $t7;
$t8 = __loadI328U($l2 + 1);
$l11 = $t8;
$t9 = __loadI328U($l1);
$l12 = $l4 * ((float)$t9);
$t10 = __loadI328U($l2);
$t11 = F375::run((__fdiv(($l12 + ($l3 * (($l5 * ((float)$t10)) - $l12))), $l6)) + (0.5), 0.0, 255.0);
$l12 = $t11;
$l13 = $l4 * ((float)$l10);
$t12 = F375::run((__fdiv(($l13 + ($l3 * (($l5 * ((float)$l11)) - $l13))), $l6)) + (0.5), 0.0, 255.0);
$l13 = $t12;
$l4 = $l4 * ((float)$l8);
$t13 = F375::run((__fdiv(($l4 + ($l3 * (($l5 * ((float)$l9)) - $l4))), $l6)) + (0.5), 0.0, 255.0);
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
