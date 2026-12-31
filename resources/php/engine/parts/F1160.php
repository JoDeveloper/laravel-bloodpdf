<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1160 {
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
$t0 = F1755::run($l1);
$t1 = (((int)(($t0 <= (0.014443844)))) === 0);
if ($t1) { break 1; }
F1756::run($l0, $l1);
return;
} while (false);
do {
$t2 = __loadI328U($l1 + 2);
$l2 = $t2;
$t3 = __loadI328U($l1 + 1);
$l3 = $t3;
$l4 = (($l2 > $l3)) ? $l2 : $l3;
$t4 = __loadI328U($l1);
$l5 = $t4;
$l4 = (($l4 > $l5)) ? $l4 : $l5;
$t5 = $l4;
if ($t5) { break 1; }
$t6 = __loadI32($l1);
__storeI32($l0, $t6);
return;
} while (false);
$t7 = __loadI328U($l1 + 3);
__storeI328($l0 + 3, $t7);
$l6 = __fdiv(((float)$l4), (255.0));
$l6 = __fdiv(($l6 + (-0.33)), $l6);
$l6 = (($l6 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807))) ? (0.0) : $l6) : (0.0);
$l7 = \floor((($l6 * ((float)$l2)) + (0.5)));
$l8 = (($l7 > (255.0))) ? (255.0) : $l7;
__storeI328($l0 + 2, (($l7 < (0.0))) ? 0 : ((($l8 != $l8)) ? 0 : (__sat_u32((__fmin((__fmax($l8, (0.0))), (255.0)))))));
$l7 = \floor((($l6 * ((float)$l3)) + (0.5)));
$l8 = (($l7 > (255.0))) ? (255.0) : $l7;
__storeI328($l0 + 1, (($l7 < (0.0))) ? 0 : ((($l8 != $l8)) ? 0 : (__sat_u32((__fmin((__fmax($l8, (0.0))), (255.0)))))));
$l6 = \floor((($l6 * ((float)$l5)) + (0.5)));
$l7 = (($l6 > (255.0))) ? (255.0) : $l6;
__storeI328($l0, (($l6 < (0.0))) ? 0 : ((($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (255.0)))))));
}
}
