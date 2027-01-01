<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1040 {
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
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t1;
$l4 = (($l2 > $l3)) ? $l2 : $l3;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t2;
$l4 = (($l4 > $l5)) ? $l4 : $l5;
$t3 = $l4;
if ($t3) { break 1; }
$l5 = 85;
$l3 = 85;
$l2 = 85;
break 2;
} while (false);
do {
$l6 = __fdiv(((float)$l4), (255.0));
$l7 = __fdiv((1.0), $l6);
$l6 = __fdiv(($l6 + (0.3333333333333333)), $l6);
$t4 = ($l7 < $l6);
if ($t4) { break 1; }
$t5 = ($l6 != $l6);
if ($t5) { break 1; }
do {
$t6 = ($l7 == $l6);
if ($t6) { break 1; }
$l7 = $l6;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
} while (false);
$t7 = F372::run(\floor((($l7 * ((float)$l5)) + (0.5))), 0.0, 255.0);
$l6 = $t7;
$l5 = (($l6 != $l6)) ? 0 : (__sat_u32((__fmin((__fmax($l6, (0.0))), (255.0)))));
$t8 = F372::run(\floor((($l7 * ((float)$l3)) + (0.5))), 0.0, 255.0);
$l6 = $t8;
$l3 = (($l6 != $l6)) ? 0 : (__sat_u32((__fmin((__fmax($l6, (0.0))), (255.0)))));
$t9 = F372::run(\floor((($l7 * ((float)$l2)) + (0.5))), 0.0, 255.0);
$l7 = $t9;
$l2 = (($l7 != $l7)) ? 0 : (__sat_u32((__fmin((__fmax($l7, (0.0))), (255.0)))));
} while (false);
__storeI328($l0 + 2, $l2);
__storeI328($l0 + 1, $l3);
__storeI328($l0, $l5);
if (($addr = $l1 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3, $t10);
}
}
