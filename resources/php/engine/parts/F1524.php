<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1524 {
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
F2015::run(($l10 + 144) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1228312, $l9);
do {
do {
$t0 = __loadI328U($l10 + 144);
$t1 = $t0;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = __loadI328U($l10 + 250);
$l11 = $t2;
$t3 = __loadI328U($l10 + 249);
$l12 = $t3;
$t4 = __loadI32($l10 + 224);
$l3 = $t4;
$t5 = __loadI328U($l10 + 248);
$l9 = $t5;
$t6 = __loadI64($l10 + 240);
$l13 = $t6;
$t7 = __loadI64($l10 + 232);
$l14 = $t7;
__copy($__bloodpdfEngineM, ($l10 + 96) & 0xFFFFFFFF, ((($l10 + 144) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 48);
$l4 = (($l14 === 0)) ? 1298624 : $l3;
$t8 = __loadF64($l2 + 328);
$l15 = $t8;
$t9 = F2016::run($l1, $l4, $l14, 1228312, 1233664, $l9, $l7, 0.0, 0.0, $l15);
$l16 = $t9;
$t10 = F2016::run($l1, $l4, $l14, 1228312, 1233184, $l9, $l8, 0.0, 0.0, $l15);
$l17 = $t10;
$t11 = F2016::run($l1, $l4, $l14, 1228312, 1234144, $l9, $l7, $l7, 1.0, $l15);
$l18 = $t11;
$t12 = F2016::run($l1, $l4, $l14, 1228312, 1233424, $l9, $l8, 0.0, 0.0, $l15);
$l19 = $t12;
do {
$t13 = ($l13 === 0);
if ($t13) { break 1; }
F85::run($l3);
} while (false);
F857::run(($l10 + 80) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l16, $l17);
$t14 = __loadF64($l10 + 88);
$l7 = $t14;
$t15 = __loadF64($l10 + 80);
$l15 = $t15;
F857::run(($l10 + 64) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l18, $l19);
$t16 = __loadF64($l10 + 72);
$l8 = $t16;
$t17 = __loadF64($l10 + 64);
$l20 = $t17;
do {
$l1 = $l9 & 1;
$t18 = $l1;
if ($t18) { break 1; }
$t19 = __loadF64($l5 + 8);
$l21 = $t19;
$t20 = __loadF64($l5 + 24);
$l22 = $t20;
$l8 = $l21 + ($l8 * $l22);
$t21 = __loadF64($l5);
$l23 = $t21;
$t22 = __loadF64($l5 + 16);
$l24 = $t22;
$l20 = $l23 + ($l20 * $l24);
$l7 = $l21 + ($l7 * $l22);
$l15 = $l23 + ($l15 * $l24);
} while (false);
F857::run(($l10 + 48) & 0xFFFFFFFF, $l6, $l15, $l7);
$t23 = __loadF64($l10 + 56);
$l7 = $t23;
$t24 = __loadF64($l10 + 48);
$l15 = $t24;
F857::run(($l10 + 32) & 0xFFFFFFFF, $l6, $l20, $l8);
$t25 = __loadF64($l10 + 40);
$l8 = $t25;
$t26 = __loadF64($l10 + 32);
$l20 = $t26;
F857::run(($l10 + 16) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l16 - ($l19 - $l17), $l17 + ($l18 - $l16));
$t27 = __loadF64($l10 + 24);
$l16 = $t27;
$t28 = __loadF64($l10 + 16);
$l17 = $t28;
do {
$t29 = $l1;
if ($t29) { break 1; }
$t30 = __loadF64($l5 + 8);
$t31 = __loadF64($l5 + 24);
$l16 = $t30 + ($l16 * $t31);
$t32 = __loadF64($l5);
$t33 = __loadF64($l5 + 16);
$l17 = $t32 + ($l17 * $t33);
} while (false);
F857::run($l10, $l6, $l17, $l16);
do {
$t34 = __loadF64($l10);
$l16 = $t34 - $l15;
$t35 = __loadF64($l10 + 8);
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
$t39 = F1637::run($l20 - $l15, -($l8 - $l7));
$t40 = F22::run($t39 * (57.29577951308232), 360.0);
$l16 = $t40;
$t41 = (((int)(($l16 < (0.0)))) === 0);
if ($t41) { break 1; }
$l16 = $l16 + (360.0);
$t42 = ($l16 != (360.0));
if ($t42) { break 1; }
$l16 = 0.0;
} while (false);
$t43 = __loadI64($l10 + 216);
__storeI64($l1 + 16, $t43);
$t44 = __loadI64($l10 + 208);
__storeI64($l1 + 8, $t44);
$t45 = __loadI64($l10 + 200);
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
