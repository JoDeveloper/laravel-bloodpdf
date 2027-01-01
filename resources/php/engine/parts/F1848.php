<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1848 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
do {
do {
$t4 = F1419::run($l2);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F1300::run($l0, $l6, $l5);
$l7 = $l6 + $l4;
F1301::run($l0, $l7, $l5);
$l5 = $l5 + $l3;
F1301::run($l0, $l7, $l5);
F1301::run($l0, $l6, $l5);
break 2;
} while (false);
$t6 = __loadF32($l2 + 32);
$l8 = $t6;
$t7 = __loadF32($l2 + 36);
$l9 = $t7;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
$t9 = __loadF32($l2 + 40);
$l11 = $t9;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
$t11 = __loadF32($l2 + 44);
$l12 = $t11;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
$l15 = $l6 + $l14;
F1300::run($l0, $l15, $l5);
$l16 = $l6 + $l4;
$l17 = $l16 - $l13;
F1301::run($l0, $l17, $l5);
$l4 = (($l11 < (0.0))) ? $l10 : $l11;
$l18 = (($l9 < (0.0))) ? $l13 : $l9;
do {
do {
$t14 = ($l13 > (0.0));
if ($t14) { break 1; }
$t15 = (((int)(($l18 > (0.0)))) === 0);
if ($t15) { break 2; }
} while (false);
F2006::run($l0, $l17, $l5 + $l18, $l13, $l18, -1.5707963267948966, 0.0);
} while (false);
$l2 = (int)(($l12 < (0.0)));
$l13 = $l12;
$l1 = (int)(($l8 < (0.0)));
$l17 = $l8;
$l18 = $l5 + $l3;
$l3 = $l18 - $l4;
F1301::run($l0, $l16, $l3);
do {
do {
$t16 = ($l10 > (0.0));
if ($t16) { break 1; }
$t17 = (((int)(($l4 > (0.0)))) === 0);
if ($t17) { break 2; }
} while (false);
F2006::run($l0, $l16 - $l10, $l3, $l10, $l4, 0.0, 1.5707963267948966);
} while (false);
$l3 = ($l2) ? $l7 : $l13;
$l13 = ($l1) ? $l14 : $l17;
$l4 = $l6 + $l7;
F1301::run($l0, $l4, $l18);
do {
do {
$t18 = ($l7 > (0.0));
if ($t18) { break 1; }
$t19 = (((int)(($l3 > (0.0)))) === 0);
if ($t19) { break 2; }
} while (false);
F2006::run($l0, $l4, $l18 - $l3, $l7, $l3, 1.5707963267948966, 3.141592653589793);
} while (false);
$l5 = $l5 + $l13;
F1301::run($l0, $l6, $l5);
do {
$t20 = ($l14 > (0.0));
if ($t20) { break 1; }
$t21 = (((int)(($l13 > (0.0)))) === 0);
if ($t21) { break 2; }
} while (false);
F2006::run($l0, $l15, $l5, $l14, $l13, 3.141592653589793, 4.71238898038469);
} while (false);
F1302::run($l0);
}
}
