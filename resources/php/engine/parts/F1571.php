<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1571 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F2048::run(($l10 + 144) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1228848, $l9);
do {
do {
if (($addr = $l10 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
if (($addr = $l10 + 250) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t2;
if (($addr = $l10 + 249) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t3;
if (($addr = $l10 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
if (($addr = $l10 + 248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t5;
if (($addr = $l10 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
if (($addr = $l10 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t7;
__copy($__bloodpdfEngineM, ($l10 + 96) & 0xFFFFFFFF, ((($l10 + 144) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 48);
$l4 = (($l14 === 0)) ? 1298688 : $l3;
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
$t9 = F2049::run($l1, $l4, $l14, 1228848, 1233984, $l9, $l7, 0.0, 0.0, $l15);
$l16 = $t9;
$t10 = F2049::run($l1, $l4, $l14, 1228848, 1233504, $l9, $l8, 0.0, 0.0, $l15);
$l17 = $t10;
$t11 = F2049::run($l1, $l4, $l14, 1228848, 1234464, $l9, $l7, $l7, 1.0, $l15);
$l18 = $t11;
$t12 = F2049::run($l1, $l4, $l14, 1228848, 1233744, $l9, $l8, 0.0, 0.0, $l15);
$l19 = $t12;
do {
$t13 = ($l13 === 0);
if ($t13) { break 1; }
F85::run($l3);
} while (false);
F912::run(($l10 + 80) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l16, $l17);
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t14;
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t15;
F912::run(($l10 + 64) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l18, $l19);
if (($addr = $l10 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t17;
do {
$l1 = $l9 & 1;
$t18 = $l1;
if ($t18) { break 1; }
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t19;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t20;
$l8 = $l21 + ($l8 * $l22);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t21;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t22;
$l20 = $l23 + ($l20 * $l24);
$l7 = $l21 + ($l7 * $l22);
$l15 = $l23 + ($l15 * $l24);
} while (false);
F912::run(($l10 + 48) & 0xFFFFFFFF, $l6, $l15, $l7);
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t23;
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t24;
F912::run(($l10 + 32) & 0xFFFFFFFF, $l6, $l20, $l8);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t25;
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t26;
F912::run(($l10 + 16) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l16 - ($l19 - $l17), $l17 + ($l18 - $l16));
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t27;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t28;
do {
$t29 = $l1;
if ($t29) { break 1; }
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t30 + ($l16 * $t31);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t32 + ($l17 * $t33);
} while (false);
F912::run($l10, $l6, $l17, $l16);
do {
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t34 - $l15;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t35 - $l7;
$l18 = ($l16 * $l16) + ($l17 * $l17);
$t36 = (((int)(($l18 > (0.0)))) === 0);
if ($t36) { break 1; }
$l19 = (($l20 - $l15) * $l16) + (($l8 - $l7) * $l17);
$t37 = (((int)(((\abs($l19)) > ($l18 * (1.0E-6))))) === 0);
if ($t37) { break 1; }
$l8 = $l8 - (__fdiv(($l17 * $l19), $l18));
$l20 = $l20 - (__fdiv(($l16 * $l19), $l18));
} while (false);
do {
$t38 = (($l12 & 1) === 0);
if ($t38) { break 1; }
$l8 = $l8 - $l7;
$l8 = $l7 + ($l8 + $l8);
$l20 = $l20 - $l15;
$l20 = $l15 + ($l20 + $l20);
} while (false);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t39 = F1675::run($l20 - $l15, -($l8 - $l7));
$t40 = F22::run($t39 * (57.29577951308232), 360.0);
$l16 = $t40;
$t41 = (((int)(($l16 < (0.0)))) === 0);
if ($t41) { break 1; }
$l16 = $l16 + (360.0);
$t42 = ($l16 != (360.0));
if ($t42) { break 1; }
$l16 = 0.0;
} while (false);
if (($addr = $l10 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t43);
if (($addr = $l10 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t44);
if (($addr = $l10 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t45);
__storeF64($l0 + 32, $l16);
$l1 = 1;
__storeI3216($l0 + 73, 1);
__storeF64($l0 + 64, $l8);
__storeF64($l0 + 56, $l20);
__storeF64($l0 + 48, $l7);
__storeF64($l0 + 40, $l15);
__storeI328($l0 + 72, $l11 & 1);
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
}
}
