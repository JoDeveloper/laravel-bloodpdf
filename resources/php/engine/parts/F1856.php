<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1856 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
do {
do {
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
if (($addr = $l6 + 3019) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = __loadI32((($t1) ? (($l6 + 3020) & 0xFFFFFFFF) : $l5));
$l9 = $t2;
$t3 = ($l9 >= 16777216);
if ($t3) { break 2; }
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t4 = __loadI3216S($l7 + 14);
if (($addr = $l7 + 12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$l10 = ($l5) ? ((float)$l5) : (1000.0);
$l11 = (\floor((__fdiv((((float)($t4 >= 0x80000000 ? $t4 - 0x100000000 : $t4)) * (65536.0)), $l10)))) * (1.52587890625E-5);
$l12 = $l4 * (1.3333333333333333);
do {
do {
do {
do {
do {
if (($addr = $l6 + 2936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
$t7 = ($l13 > (0.0));
if ($t7) { break 1; }
if (($addr = $l6 + 2944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t8;
$t9 = ($l14 > (0.0));
if ($t9) { break 2; }
if (($addr = $l6 + 3100) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = __loadI3216S($l7 + 36);
$l5 = $t11;
$l15 = $t10 & ((int)((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > __s32(0))));
$t12 = $l15;
if ($t12) { break 3; }
$l14 = \floor(((__fdiv($l12, (12.0))) + (0.5)));
break 4;
} while (false);
$l16 = 1.0;
do {
$l14 = $l13 * (1.3333333333333333);
$t13 = ($l14 < (1.0));
if ($t13) { break 1; }
$l16 = $l14;
$t14 = ($l14 != (1.0));
if ($t14) { break 1; }
$l16 = 1.0;
} while (false);
$l14 = 0.75;
$t15 = ($l13 < (0.75));
if ($t15) { break 4; }
$l14 = 0.75;
$t16 = ($l13 == (0.75));
if ($t16) { break 4; }
$l14 = $l13;
break 4;
} while (false);
$l16 = 1.0;
do {
$l13 = __fdiv($l14, (100.0));
$l14 = $l12 * $l13;
$t17 = ($l14 < (1.0));
if ($t17) { break 1; }
$t18 = ($l14 != $l14);
if ($t18) { break 1; }
$l16 = $l14;
$t19 = ($l14 != (1.0));
if ($t19) { break 1; }
$l16 = 1.0;
} while (false);
$l14 = 0.75;
$l13 = $l4 * $l13;
$t20 = ($l13 < (0.75));
if ($t20) { break 3; }
$t21 = ($l13 != $l13);
if ($t21) { break 3; }
$l14 = 0.75;
$t22 = ($l13 == (0.75));
if ($t22) { break 3; }
$l14 = $l13;
break 3;
} while (false);
$l14 = $l12 * (__fdiv(((float)($l5 & 65535)), $l10));
} while (false);
$l16 = 1.0;
do {
$t23 = ($l14 < (1.0));
if ($t23) { break 1; }
$t24 = ($l14 != $l14);
if ($t24) { break 1; }
$l16 = $l14;
$t25 = ($l14 != (1.0));
if ($t25) { break 1; }
$l16 = 1.0;
} while (false);
do {
$t26 = $l15;
if ($t26) { break 1; }
$l14 = $l16 * (0.75);
break 2;
} while (false);
$l14 = 0.75;
$l13 = $l4 * (__fdiv(((float)($l5 & 65535)), $l10));
$t27 = ($l13 < (0.75));
if ($t27) { break 1; }
$t28 = ($l13 != $l13);
if ($t28) { break 1; }
$l14 = 0.75;
$t29 = ($l13 == (0.75));
if ($t29) { break 1; }
$l14 = $l13;
} while (false);
$l11 = $l12 * $l11;
$l13 = $l16;
do {
if (($addr = $l6 + 3099) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t30;
$t31 = (($l5 & 6) !== 2);
if ($t31) { break 1; }
$l13 = 1.0;
$l17 = \floor(($l16 + (0.5)));
$t32 = ($l17 < (1.0));
if ($t32) { break 1; }
$t33 = ($l17 != $l17);
if ($t33) { break 1; }
$l13 = $l17;
$t34 = ($l17 != (1.0));
if ($t34) { break 1; }
$l13 = 1.0;
} while (false);
$l17 = $l11 + (0.5);
$l15 = ((int)(($l14 < (2.25)))) & ((int)(($l5 === 3)));
$l11 = ($l15) ? ((\floor(($l1 * (1.3333333333333333)))) * (0.75)) : $l1;
$l3 = $l1 + $l3;
$l3 = ($l15) ? ((\floor(($l3 * (1.3333333333333333)))) * (0.75)) : $l3;
do {
if (($addr = $l6 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
do {
do {
$t37 = __loadI328U((($l6 + 2304) & 0xFFFFFFFF));
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = F252::run(($l6 + 2288) & 0xFFFFFFFF, $l4);
$l1 = \floor((($t39 * (1.3333333333333333)) + (0.5)));
break 2;
} while (false);
$l18 = 1.0;
$l1 = 1.0;
do {
$t40 = __loadI3216S($l7 + 34);
$l7 = $t40;
$l4 = \floor((((($l16 >= (2.0))) ? (0.5) : (($l16 + (-1.0)) * (-0.5))) - ($l12 * (__fdiv((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < __s32(0))) ? ((float)($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7)) : ($l10 * (-0.095))), $l10)))));
$t41 = ($l4 < (1.0));
if ($t41) { break 1; }
$l1 = 1.0;
$t42 = ($l4 != $l4);
if ($t42) { break 1; }
$l1 = $l4;
$t43 = ($l4 != (1.0));
if ($t43) { break 1; }
$l1 = 1.0;
} while (false);
do {
$l4 = \floor(((__fdiv($l12, (12.0))) + (0.5)));
$t44 = ($l4 < (1.0));
if ($t44) { break 1; }
$t45 = ($l4 != $l4);
if ($t45) { break 1; }
$l18 = $l4;
$t46 = ($l4 != (1.0));
if ($t46) { break 1; }
$l18 = 1.0;
} while (false);
$t47 = (((int)(($l16 > ($l18 + (0.5))))) === 0);
if ($t47) { break 1; }
$l1 = 1.0;
$l16 = \ceil(($l16 * (0.5)));
$t48 = ($l16 < (1.0));
if ($t48) { break 1; }
$t49 = ($l16 != $l16);
if ($t49) { break 1; }
$l1 = $l16;
$t50 = ($l16 != (1.0));
if ($t50) { break 1; }
$l1 = 1.0;
} while (false);
$l16 = $l2 + ((($l13 * (0.5)) + $l1) * (0.75));
$l1 = 0.0;
do {
$t51 = ($l5 !== 4);
if ($t51) { break 1; }
$l1 = $l14 * (1.72);
$t52 = ($l1 > (1.72));
if ($t52) { break 1; }
$l1 = 1.72;
} while (false);
F2414::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l16 + $l1, $l3, $l9, $l14, $l5);
} while (false);
$l1 = \floor($l17);
do {
if (($addr = $l6 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
$l4 = $l2 + ((($l13 * (0.5)) - (\floor((($l1 * (0.38)) + (0.5))))) * (0.75));
$l16 = 0.0;
do {
$t55 = ($l5 !== 1);
if ($t55) { break 1; }
$l16 = $l14;
$t56 = ($l14 > (0.75));
if ($t56) { break 1; }
$l16 = 0.75;
} while (false);
F2414::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l4 + $l16, $l3, $l9, $l14, $l5);
} while (false);
do {
if (($addr = $l6 + 3061) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = ($t57 !== 1);
if ($t58) { break 1; }
$l16 = $l2 + ((($l13 * (0.5)) - ($l1 + $l13)) * (0.75));
$l1 = 0.0;
do {
$t59 = ($l5 !== 1);
if ($t59) { break 1; }
$l1 = $l14;
$t60 = ($l14 > (0.75));
if ($t60) { break 1; }
$l1 = 0.75;
} while (false);
F2414::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l16 - $l1, $l3, $l9, $l14, $l5);
} while (false);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t61);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t62);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t63);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
}
}
