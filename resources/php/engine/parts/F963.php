<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F963 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
do {
do {
$t0 = __loadI328U($l1 + 2);
$l2 = $t0;
$t1 = __loadI328U($l1 + 1);
$l3 = $t1;
$l4 = (($l2 > $l3)) ? $l2 : $l3;
$t2 = __loadI328U($l1);
$l5 = $t2;
$l4 = (($l4 > $l5)) ? $l4 : $l5;
$t3 = $l4;
if ($t3) { break 1; }
$l5 = 85;
$l3 = 85;
$l2 = 85;
break 2;
} while (false);
$l6 = __fdiv(((float)$l4), (255.0));
$t4 = F157::run(__fdiv((1.0), $l6), __fdiv(($l6 + (0.3333333333333333)), $l6));
$l6 = $t4;
$t5 = F375::run(\floor((($l6 * ((float)$l5)) + (0.5))), 0.0, 255.0);
$l7 = $t5;
$l5 = (($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (255.0)))));
$t6 = F375::run(\floor((($l6 * ((float)$l3)) + (0.5))), 0.0, 255.0);
$l7 = $t6;
$l3 = (($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (255.0)))));
$t7 = F375::run(\floor((($l6 * ((float)$l2)) + (0.5))), 0.0, 255.0);
$l6 = $t7;
$l2 = (($l6 != $l6)) ? 0 : (__sat_u32((__fmin((__fmax($l6, (0.0))), (255.0)))));
} while (false);
__storeI328($l0 + 2, $l2);
__storeI328($l0 + 1, $l3);
__storeI328($l0, $l5);
$t8 = __loadI328U($l1 + 3);
__storeI328($l0 + 3, $t8);
}
}
