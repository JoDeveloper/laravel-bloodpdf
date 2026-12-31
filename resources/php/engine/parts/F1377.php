<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1377 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
do {
$t0 = __loadI328U($l1 + 3);
$l4 = __fdiv(((float)$t0), (255.0));
$l5 = (($l3 < (0.0))) ? (0.0) : ((($l3 > (1.0))) ? (1.0) : $l3);
$t1 = __loadI328U($l2 + 3);
$l6 = __fdiv(((float)$t1), (255.0));
$l3 = $l4 + ($l5 * ($l6 - $l4));
$t2 = (((int)(($l3 <= (1.0E-6)))) === 0);
if ($t2) { break 1; }
__storeI32($l0, 0);
return;
} while (false);
$l7 = ($l3 * (255.0)) + (0.5);
$l7 = \floor(((($l7 > (255.0))) ? (255.0) : $l7));
__storeI328($l0 + 3, (($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (255.0))))));
$t3 = __loadI328U($l1 + 2);
$l7 = $l4 * ((float)$t3);
$t4 = __loadI328U($l2 + 2);
$l7 = (__fdiv(($l7 + ($l5 * (($l6 * ((float)$t4)) - $l7))), $l3)) + (0.5);
$l8 = \floor(((($l7 > (255.0))) ? (255.0) : $l7));
__storeI328($l0 + 2, (($l7 < (0.0))) ? 0 : ((($l8 != $l8)) ? 0 : (__sat_u32((__fmin((__fmax($l8, (0.0))), (255.0)))))));
$t5 = __loadI328U($l1 + 1);
$l7 = $l4 * ((float)$t5);
$t6 = __loadI328U($l2 + 1);
$l7 = (__fdiv(($l7 + ($l5 * (($l6 * ((float)$t6)) - $l7))), $l3)) + (0.5);
$l8 = \floor(((($l7 > (255.0))) ? (255.0) : $l7));
__storeI328($l0 + 1, (($l7 < (0.0))) ? 0 : ((($l8 != $l8)) ? 0 : (__sat_u32((__fmin((__fmax($l8, (0.0))), (255.0)))))));
$t7 = __loadI328U($l1);
$l4 = $l4 * ((float)$t7);
$t8 = __loadI328U($l2);
$l3 = (__fdiv(($l4 + ($l5 * (($l6 * ((float)$t8)) - $l4))), $l3)) + (0.5);
$l4 = \floor(((($l3 > (255.0))) ? (255.0) : $l3));
__storeI328($l0, (($l3 < (0.0))) ? 0 : ((($l4 != $l4)) ? 0 : (__sat_u32((__fmin((__fmax($l4, (0.0))), (255.0)))))));
}
}
