<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1550 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = ($l2 <= (0.0));
if ($t0) { break 1; }
$t1 = ($l3 <= (0.0));
if ($t1) { break 1; }
F1435::run($l4, $l1, $l2, $l3);
$t2 = __loadF32($l4 + 44);
$l5 = $t2;
$l1 = (int)(($l5 < (0.0)));
$l6 = $l5;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
$t4 = __loadF32($l4 + 40);
$l5 = $t4;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$t6 = __loadF32($l4 + 36);
$l9 = $t6;
$t7 = __loadF32($l4 + 32);
$l10 = $t7;
$l11 = (int)(($l10 < (0.0)));
$l12 = $l10;
$l13 = 1.0;
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t8;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t9;
$l16 = $l14 + $l15;
$t10 = (((int)(($l16 > (0.0)))) === 0);
if ($t10) { break 1; }
$l13 = 1.0;
$l16 = __fdiv($l2, $l16);
$t11 = ($l16 > (1.0));
if ($t11) { break 1; }
$t12 = ($l16 != $l16);
if ($t12) { break 1; }
$l13 = $l16;
$t13 = ($l16 != (1.0));
if ($t13) { break 1; }
$l13 = 1.0;
} while (false);
$l17 = (int)(($l5 < (0.0)));
$l16 = $l5;
$l18 = (int)(($l9 < (0.0)));
$l19 = $l9;
$l6 = ($l1) ? $l7 : $l6;
$l12 = ($l11) ? $l14 : $l12;
$l20 = $l7 + $l8;
$t14 = (((int)(($l20 > (0.0)))) === 0);
if ($t14) { break 3; }
$l2 = __fdiv($l2, $l20);
$t15 = ($l13 < $l2);
if ($t15) { break 3; }
$t16 = ($l2 != $l2);
if ($t16) { break 3; }
$t17 = ($l13 == $l2);
if ($t17) { break 2; }
$l13 = $l2;
break 3;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 64);
__storeI64($l0 + 40, -4647714812233515008);
__storeI64($l0 + 32, -4647714812233515008);
break 3;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
$l2 = ($l17) ? $l8 : $l16;
$l16 = ($l18) ? $l15 : $l19;
do {
$l19 = $l12 + $l6;
$t18 = (((int)(($l19 > (0.0)))) === 0);
if ($t18) { break 1; }
$l19 = __fdiv($l3, $l19);
$t19 = ($l13 < $l19);
if ($t19) { break 1; }
$t20 = ($l19 != $l19);
if ($t20) { break 1; }
do {
$t21 = ($l13 == $l19);
if ($t21) { break 1; }
$l13 = $l19;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
do {
$l19 = $l16 + $l2;
$t22 = (((int)(($l19 > (0.0)))) === 0);
if ($t22) { break 1; }
$l3 = __fdiv($l3, $l19);
$t23 = ($l13 < $l3);
if ($t23) { break 1; }
$t24 = ($l3 != $l3);
if ($t24) { break 1; }
do {
$t25 = ($l13 == $l3);
if ($t25) { break 1; }
$l13 = $l3;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
__storeI64($l0 + 48, 0);
__storeI64($l0 + 56, 0);
__storeF64($l0 + 24, $l13 * $l7);
__storeF64($l0 + 16, $l13 * $l8);
__storeF64($l0 + 8, $l13 * $l15);
__storeF64($l0, $l13 * $l14);
__storeF32($l0 + 44, __f32(($l6 * $l13)));
__storeF32($l0 + 40, __f32(($l2 * $l13)));
__storeF32($l0 + 36, __f32(($l16 * $l13)));
__storeF32($l0 + 32, __f32(($l12 * $l13)));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
