<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1525 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F2015::run(($l11 + 224) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1228264, $l10);
do {
do {
$t0 = __loadI328U($l11 + 224);
$t1 = $t0;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = __loadI328U($l11 + 330);
$l3 = $t2;
$t3 = __loadF64($l11 + 272);
$l12 = $t3;
$t4 = __loadF64($l11 + 264);
$l13 = $t4;
$t5 = __loadF64($l11 + 256);
$l14 = $t5;
$t6 = __loadF64($l11 + 248);
$l15 = $t6;
$t7 = __loadF64($l11 + 240);
$l16 = $t7;
$t8 = __loadF64($l11 + 232);
$l17 = $t8;
$t9 = __loadI64($l11 + 320);
$l18 = $t9;
$t10 = F856::run($l8, $l9);
$l19 = $t10;
$t11 = __loadI32($l11 + 304);
$l20 = $t11;
$t12 = __loadI64($l11 + 312);
$l21 = $t12;
$l4 = (($l21 === 0)) ? 1298624 : $l20;
$t13 = __loadI328U($l11 + 328);
$l10 = $t13;
$t14 = __loadF64($l2 + 328);
$l22 = $t14;
$t15 = F2016::run($l1, $l4, $l21, 1228264, 1228144, $l10, $l8, $l8 * (0.5), 0.5, $l22);
$l23 = $t15;
$t16 = F2016::run($l1, $l4, $l21, 1228264, 1228288, $l10, $l9, $l9 * (0.5), 0.5, $l22);
$l24 = $t16;
$l25 = $l19 * (0.7071067811865475);
$t17 = F2016::run($l1, $l4, $l21, 1228264, 1233448, $l10, $l25, $l25 * (0.5), 0.5, $l22);
$l19 = $t17;
$t18 = F2016::run($l1, $l4, $l21, 1228264, 1228216, $l10, $l8, $l23, $l23, $l22);
$l8 = $t18;
$t19 = F2016::run($l1, $l4, $l21, 1228264, 1228360, $l10, $l9, $l24, $l24, $l22);
$l9 = $t19;
$t20 = F2016::run($l1, $l4, $l21, 1228264, 1230448, $l10, $l25, 0.0, 0.0, $l22);
$l22 = $t20;
do {
$t21 = ($l18 === 0);
if ($t21) { break 1; }
F85::run($l20);
} while (false);
$l4 = 1;
do {
$t22 = __loadF64($l7 + 8);
$t23 = (((int)(((\abs($t22)) < (1.0E-6)))) === 0);
if ($t23) { break 1; }
$l4 = 1;
$t24 = __loadF64($l7 + 16);
$t25 = (((int)(((\abs($t24)) < (1.0E-6)))) === 0);
if ($t25) { break 1; }
$l4 = (((int)(((\abs($l16)) < (1.0E-6)))) ^ 1) | (((int)(((\abs($l15)) < (1.0E-6)))) ^ 1);
} while (false);
$l20 = ($l0 + 16) & 0xFFFFFFFF;
$l2 = $l3 & 1;
$l1 = ($l11 + 280) & 0xFFFFFFFF;
$l3 = ($l11 + 232) & 0xFFFFFFFF;
do {
do {
do {
$t26 = $l10 & 1;
if ($t26) { break 1; }
$t27 = __loadI328U($l6);
$t28 = $l4 | ((int)(($t27 === 0)));
if ($t28) { break 2; }
__storeI32($l0 + 144, 16843009);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 148, 1);
__storeI3216($l0 + 149, 1024);
$l25 = \abs($l17);
__storeF64($l0 + 136, $l22 * $l25);
__storeF64($l0 + 128, ($l9 * $l14) + $l12);
__storeF64($l0 + 120, ($l8 * $l17) + $l13);
__storeF64($l0 + 112, $l19 * (\abs($l14)));
__storeF64($l0 + 104, $l19 * $l25);
__storeF64($l0 + 96, ($l24 * $l14) + $l12);
__storeF64($l0 + 88, ($l23 * $l17) + $l13);
break 3;
} while (false);
F1397::run(($l11 + 80) & 0xFFFFFFFF, $l7, $l3);
do {
$t29 = __loadI328U($l6);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
$t31 = __loadF64($l11 + 88);
$t32 = (((int)(((\abs($t31)) < (1.0E-6)))) === 0);
if ($t32) { break 1; }
$t33 = __loadF64($l11 + 96);
$t34 = (((int)(((\abs($t33)) < (1.0E-6)))) === 0);
if ($t34) { break 1; }
$t35 = __loadF64($l6 + 16);
$l25 = $t35;
$t36 = __loadF64($l6 + 8);
$l14 = $t36;
F857::run(($l11 + 16) & 0xFFFFFFFF, ($l11 + 80) & 0xFFFFFFFF, $l23, $l24);
$t37 = __loadF64($l11 + 16);
$l23 = $t37;
$t38 = __loadF64($l11 + 24);
$l24 = $t38;
F857::run($l11, ($l11 + 80) & 0xFFFFFFFF, $l8, $l9);
$t39 = __loadF64($l11);
$l9 = $t39;
$t40 = __loadF64($l11 + 8);
$l8 = $t40;
__storeI32($l0 + 144, 0);
__storeF64($l0 + 96, $l24 - $l25);
__storeF64($l0 + 88, $l23 - $l14);
__storeI328($l0 + 8, 0);
__storeI3216($l0 + 148, 0);
__storeI328($l0 + 150, 4);
__storeF64($l0 + 128, $l8 - $l25);
__storeF64($l0 + 120, $l9 - $l14);
$t41 = __loadF64($l11 + 80);
$l9 = \abs($t41);
__storeF64($l0 + 136, $l22 * $l9);
$t42 = __loadF64($l11 + 104);
__storeF64($l0 + 112, $l19 * (\abs($t42)));
__storeF64($l0 + 104, $l19 * $l9);
break 3;
} while (false);
__copy($__bloodpdfEngineM, $l20, ($l11 + 80) & 0xFFFFFFFF, 48);
__storeI3216($l0 + 149, 1024);
__storeI32($l0 + 145, 16843009);
__storeI328($l0 + 144, 0);
__storeF64($l0 + 136, $l22);
__storeF64($l0 + 128, $l9);
__storeF64($l0 + 120, $l8);
__storeF64($l0 + 112, $l19);
__storeF64($l0 + 104, $l19);
__storeF64($l0 + 96, $l24);
__storeF64($l0 + 88, $l23);
__storeI328($l0 + 8, 1);
break 2;
} while (false);
__storeI64($l11 + 184, 0);
__storeI64($l11 + 192, 0);
$t43 = __loadF64($l5 + 16);
__storeF64($l11 + 176, $t43);
$t44 = __loadF64($l5 + 8);
__storeF64($l11 + 216, $t44);
$t45 = __loadF64($l5);
__storeF64($l11 + 208, $t45);
$t46 = __loadF64($l5 + 24);
__storeF64($l11 + 200, $t46);
F1397::run(($l11 + 32) & 0xFFFFFFFF, $l7, ($l11 + 176) & 0xFFFFFFFF);
F1397::run(($l11 + 128) & 0xFFFFFFFF, ($l11 + 32) & 0xFFFFFFFF, $l3);
__storeI328($l0 + 8, 1);
__copy($__bloodpdfEngineM, $l20, ($l11 + 128) & 0xFFFFFFFF, 48);
__storeI3216($l0 + 149, 1024);
__storeI32($l0 + 145, 16843009);
__storeI328($l0 + 144, 0);
__storeF64($l0 + 136, $l22);
__storeF64($l0 + 128, $l9);
__storeF64($l0 + 120, $l8);
__storeF64($l0 + 112, $l19);
__storeF64($l0 + 104, $l19);
__storeF64($l0 + 96, $l24);
__storeF64($l0 + 88, $l23);
} while (false);
__storeI328($l0 + 152, 0);
__storeI328($l0 + 151, $l2);
$t47 = __loadI64($l1);
__storeI64($l0 + 64, $t47);
$t48 = __loadI64($l1 + 8);
__storeI64($l0 + 72, $t48);
$t49 = __loadI64($l1 + 16);
__storeI64($l0 + 80, $t49);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l11 + 336) & 0xFFFFFFFF;
}
}
