<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1465 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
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
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1435::run($l6, $l1, $l2, $l3);
$t0 = F1419::run($l6);
$l1 = $t0;
do {
do {
do {
do {
$t1 = ($l3 <= (0.0));
if ($t1) { break 1; }
$t2 = ($l2 <= (0.0));
if ($t2) { break 1; }
$t3 = $l1 & 1;
if ($t3) { break 1; }
$l7 = 0.0;
$l8 = 0.0;
do {
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$t5 = (((int)(($l9 >= (0.0)))) === 0);
if ($t5) { break 1; }
$l8 = $l9;
$t6 = ($l9 != (0.0));
if ($t6) { break 1; }
$l8 = 0.0;
} while (false);
do {
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$t8 = (((int)(($l9 >= (0.0)))) === 0);
if ($t8) { break 1; }
$l7 = $l9;
$t9 = ($l9 != (0.0));
if ($t9) { break 1; }
$l7 = 0.0;
} while (false);
$l10 = 0.0;
$l11 = 0.0;
do {
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
$t11 = (((int)(($l9 >= (0.0)))) === 0);
if ($t11) { break 1; }
$l11 = $l9;
$t12 = ($l9 != (0.0));
if ($t12) { break 1; }
$l11 = 0.0;
} while (false);
do {
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
$t14 = (((int)(($l9 >= (0.0)))) === 0);
if ($t14) { break 1; }
$l10 = $l9;
$t15 = ($l9 != (0.0));
if ($t15) { break 1; }
$l10 = 0.0;
} while (false);
$l12 = 0.0;
$l13 = 0.0;
do {
$t16 = __loadF32($l6 + 32);
$l14 = $t16;
$t17 = (((int)(($l14 >= (0.0)))) === 0);
if ($t17) { break 1; }
do {
$t18 = ($l14 == (0.0));
if ($t18) { break 1; }
$l13 = $l14;
break 2;
} while (false);
$l13 = 0.0;
} while (false);
do {
$t19 = __loadF32($l6 + 36);
$l14 = $t19;
$t20 = (((int)(($l14 >= (0.0)))) === 0);
if ($t20) { break 1; }
$t21 = ($l14 == (0.0));
if ($t21) { break 1; }
$l12 = $l14;
} while (false);
$l15 = 0.0;
$l16 = 0.0;
do {
$t22 = __loadF32($l6 + 40);
$l14 = $t22;
$t23 = (((int)(($l14 >= (0.0)))) === 0);
if ($t23) { break 1; }
do {
$t24 = ($l14 == (0.0));
if ($t24) { break 1; }
$l16 = $l14;
break 2;
} while (false);
$l16 = 0.0;
} while (false);
do {
$t25 = __loadF32($l6 + 44);
$l14 = $t25;
$t26 = (((int)(($l14 >= (0.0)))) === 0);
if ($t26) { break 1; }
$t27 = ($l14 == (0.0));
if ($t27) { break 1; }
$l15 = $l14;
} while (false);
$l9 = 1.0;
do {
$l17 = $l8 + $l7;
$t28 = (((int)(($l17 > $l2))) === 0);
if ($t28) { break 1; }
$l9 = 1.0;
$l17 = __fdiv($l2, $l17);
$t29 = ($l17 > (1.0));
if ($t29) { break 1; }
$t30 = ($l17 != $l17);
if ($t30) { break 1; }
$l9 = $l17;
$t31 = ($l17 != (1.0));
if ($t31) { break 1; }
$l9 = 1.0;
} while (false);
$l17 = $l11 + $l10;
$t32 = (((int)(($l17 > $l2))) === 0);
if ($t32) { break 3; }
$l2 = __fdiv($l2, $l17);
$t33 = ($l9 < $l2);
if ($t33) { break 3; }
$t34 = ($l2 != $l2);
if ($t34) { break 3; }
$t35 = ($l9 == $l2);
if ($t35) { break 2; }
$l9 = $l2;
break 3;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 64);
break 3;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
do {
$l2 = $l13 + $l15;
$t36 = (((int)(($l2 > $l3))) === 0);
if ($t36) { break 1; }
$l2 = __fdiv($l3, $l2);
$t37 = ($l9 < $l2);
if ($t37) { break 1; }
$t38 = ($l2 != $l2);
if ($t38) { break 1; }
do {
$t39 = ($l9 == $l2);
if ($t39) { break 1; }
$l9 = $l2;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
do {
$l2 = $l12 + $l16;
$t40 = (((int)(($l2 > $l3))) === 0);
if ($t40) { break 1; }
$l3 = __fdiv($l3, $l2);
$t41 = ($l9 < $l3);
if ($t41) { break 1; }
$t42 = ($l3 != $l3);
if ($t42) { break 1; }
do {
$t43 = ($l9 == $l3);
if ($t43) { break 1; }
$l9 = $l3;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
__storeF64($l0 + 56, $l5 * ($l15 * $l9));
__storeF64($l0 + 48, $l4 * ($l10 * $l9));
__storeF64($l0 + 40, $l5 * ($l16 * $l9));
__storeF64($l0 + 32, $l4 * ($l11 * $l9));
__storeF64($l0 + 24, $l5 * ($l12 * $l9));
__storeF64($l0 + 16, $l4 * ($l7 * $l9));
__storeF64($l0 + 8, $l5 * ($l13 * $l9));
__storeF64($l0, $l4 * ($l8 * $l9));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
