<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1420 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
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
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = ($l6 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = ($l7 <= (0.0));
if ($t3) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 - $t4) - $l7;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
F1435::run($l5, $l2, $l6, $l7);
do {
$t6 = F1419::run($l5);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
F1448::run($l0, $l8, $l3, $l6, $l7, 1240144);
break 2;
} while (false);
F1465::run($l5, $l2, $l6, $l7, 1.0, 1.0);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t14;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t15;
do {
$t16 = (((int)(((\abs(($l6 - $l7))) < (0.01)))) === 0);
if ($t16) { break 1; }
$l17 = $l6 * (0.499);
$t17 = (((int)(($l16 >= $l17))) === 0);
if ($t17) { break 1; }
$t18 = (((int)(($l14 >= $l17))) === 0);
if ($t18) { break 1; }
$t19 = (((int)(($l12 >= $l17))) === 0);
if ($t19) { break 1; }
$t20 = (((int)(($l10 >= $l17))) === 0);
if ($t20) { break 1; }
$l17 = $l7 * (0.499);
$t21 = (((int)(($l15 >= $l17))) === 0);
if ($t21) { break 1; }
$t22 = (((int)(($l13 >= $l17))) === 0);
if ($t22) { break 1; }
$t23 = (((int)(($l11 >= $l17))) === 0);
if ($t23) { break 1; }
$t24 = (((int)(($l9 >= $l17))) === 0);
if ($t24) { break 1; }
$l6 = $l6 * (0.5);
$l8 = $l8 + $l6;
$l7 = $l3 + ($l7 * (0.5));
F1444::run($l0, $l6 + $l8, $l7, 1244352);
F1466::run($l0, $l8, $l7, $l6, $l6, 0.0, 6.283185307179586, (($l6 <= (3.5))) ? 16 : 32);
F98::run($l0, 1094152, 2);
break 2;
} while (false);
$l17 = $l8 + $l16;
$l7 = $l7 + $l3;
F1444::run($l0, $l17, $l7, 1244352);
$l6 = $l8 + $l6;
$l18 = $l6 - $l14;
F1444::run($l0, $l18, $l7, 1244184);
do {
$t25 = (((int)(($l14 > (0.0)))) === 0);
if ($t25) { break 1; }
$t26 = (((int)(($l13 > (0.0)))) === 0);
if ($t26) { break 1; }
F1467::run($l0, $l18, $l7 - $l13, $l14, $l13, 1.5707963267948966, 0.0, $l4);
} while (false);
$l14 = $l3 + $l11;
F1444::run($l0, $l6, $l14, 1244184);
do {
$t27 = (((int)(($l12 > (0.0)))) === 0);
if ($t27) { break 1; }
$t28 = (((int)(($l11 > (0.0)))) === 0);
if ($t28) { break 1; }
F1467::run($l0, $l6 - $l12, $l14, $l12, $l11, 0.0, -1.5707963267948966, $l4);
} while (false);
$l6 = $l8 + $l10;
F1444::run($l0, $l6, $l3, 1244184);
do {
$t29 = (((int)(($l10 > (0.0)))) === 0);
if ($t29) { break 1; }
$t30 = (((int)(($l9 > (0.0)))) === 0);
if ($t30) { break 1; }
F1467::run($l0, $l6, $l3 + $l9, $l10, $l9, -1.5707963267948966, -3.141592653589793, $l4);
} while (false);
do {
$t31 = (((int)(($l16 > (0.0)))) === 0);
if ($t31) { break 1; }
$t32 = (((int)(($l15 > (0.0)))) === 0);
if ($t32) { break 1; }
$l7 = $l7 - $l15;
F1444::run($l0, $l8, $l7, 1244184);
F1467::run($l0, $l17, $l7, $l16, $l15, 3.141592653589793, 1.5707963267948966, $l4);
} while (false);
F98::run($l0, 1094152, 2);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
