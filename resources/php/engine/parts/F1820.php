<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1820 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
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
$t1 = __loadI328U($l6 + 3019);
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
$t5 = __loadI3216U($l7 + 12);
$l5 = $t5;
$l10 = ($l5) ? ((float)$l5) : (1000.0);
$l11 = (\floor((__fdiv((((float)__s32($t4)) * (65536.0)), $l10)))) * (1.52587890625E-5);
$l12 = $l4 * (1.3333333333333333);
do {
do {
do {
do {
do {
$t6 = __loadF64($l6 + 2936);
$l13 = $t6;
$t7 = ($l13 > (0.0));
if ($t7) { break 1; }
$t8 = __loadF64($l6 + 2944);
$l13 = $t8;
$t9 = ($l13 > (0.0));
if ($t9) { break 2; }
$t10 = __loadI328U($l6 + 3100);
$t11 = __loadI3216S($l7 + 36);
$l5 = $t11;
$l14 = $t10 & ((int)((__s32($l5) > __s32(0))));
$t12 = $l14;
if ($t12) { break 3; }
$l13 = \floor(((__fdiv($l12, (12.0))) + (0.5)));
break 4;
} while (false);
$t13 = F152::run(1.0, $l13 * (1.3333333333333333));
$l15 = $t13;
$t14 = F152::run(0.75, $l13);
$l13 = $t14;
break 4;
} while (false);
$l13 = __fdiv($l13, (100.0));
$t15 = F152::run(1.0, $l12 * $l13);
$l15 = $t15;
$t16 = F152::run(0.75, $l4 * $l13);
$l13 = $t16;
break 3;
} while (false);
$l13 = $l12 * (__fdiv(((float)($l5 & 65535)), $l10));
} while (false);
$t17 = F152::run(1.0, $l13);
$l15 = $t17;
do {
$t18 = $l14;
if ($t18) { break 1; }
$l13 = $l15 * (0.75);
break 2;
} while (false);
$t19 = F152::run(0.75, $l4 * (__fdiv(((float)($l5 & 65535)), $l10)));
$l13 = $t19;
} while (false);
$l16 = $l12 * $l11;
$l11 = $l15;
do {
$t20 = __loadI328U($l6 + 3099);
$l5 = $t20;
$t21 = (($l5 & 6) !== 2);
if ($t21) { break 1; }
$t22 = F152::run(1.0, \floor(($l15 + (0.5))));
$l11 = $t22;
} while (false);
$l17 = $l16 + (0.5);
$l14 = ((int)(($l13 < (2.25)))) & ((int)(($l5 === 3)));
$l16 = ($l14) ? ((\floor(($l1 * (1.3333333333333333)))) * (0.75)) : $l1;
$l3 = $l1 + $l3;
$l3 = ($l14) ? ((\floor(($l3 * (1.3333333333333333)))) * (0.75)) : $l3;
do {
$t23 = __loadI328U($l6 + 3059);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
do {
do {
$t25 = __loadI328U((($l6 + 2304) & 0xFFFFFFFF));
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$t27 = F255::run(($l6 + 2288) & 0xFFFFFFFF, $l4);
$l1 = \floor((($t27 * (1.3333333333333333)) + (0.5)));
break 2;
} while (false);
$t28 = __loadI3216S($l7 + 34);
$l7 = $t28;
$t29 = F152::run(1.0, \floor((((($l15 >= (2.0))) ? (0.5) : (($l15 + (-1.0)) * (-0.5))) - ($l12 * (__fdiv((((__s32($l7) < __s32(0))) ? ((float)__s32($l7)) : ($l10 * (-0.095))), $l10))))));
$l1 = $t29;
$t30 = F152::run(1.0, \floor(((__fdiv($l12, (12.0))) + (0.5))));
$t31 = (((int)(($l15 > ($t30 + (0.5))))) === 0);
if ($t31) { break 1; }
$t32 = F152::run(1.0, \ceil(($l15 * (0.5))));
$l1 = $t32;
} while (false);
$l4 = $l2 + ((($l11 * (0.5)) + $l1) * (0.75));
$l1 = 0.0;
do {
$t33 = ($l5 !== 4);
if ($t33) { break 1; }
$t34 = F152::run($l13 * (1.72), 1.72);
$l1 = $t34;
} while (false);
F2412::run(($l8 + 8) & 0xFFFFFFFF, $l16, $l4 + $l1, $l3, $l9, $l13, $l5);
} while (false);
$l1 = \floor($l17);
do {
$t35 = __loadI328U($l6 + 3060);
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
$l15 = $l2 + ((($l11 * (0.5)) - (\floor((($l1 * (0.38)) + (0.5))))) * (0.75));
$l4 = 0.0;
do {
$t37 = ($l5 !== 1);
if ($t37) { break 1; }
$t38 = F152::run($l13, 0.75);
$l4 = $t38;
} while (false);
F2412::run(($l8 + 8) & 0xFFFFFFFF, $l16, $l15 + $l4, $l3, $l9, $l13, $l5);
} while (false);
do {
$t39 = __loadI328U($l6 + 3061);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
$l4 = $l2 + ((($l11 * (0.5)) - ($l1 + $l11)) * (0.75));
$l1 = 0.0;
do {
$t41 = ($l5 !== 1);
if ($t41) { break 1; }
$t42 = F152::run($l13, 0.75);
$l1 = $t42;
} while (false);
F2412::run(($l8 + 8) & 0xFFFFFFFF, $l16, $l4 - $l1, $l3, $l9, $l13, $l5);
} while (false);
$t43 = __loadI64($l8 + 24);
__storeI64($l0 + 16, $t43);
$t44 = __loadI64($l8 + 16);
__storeI64($l0 + 8, $t44);
$t45 = __loadI64($l8 + 8);
__storeI64($l0, $t45);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
}
}
