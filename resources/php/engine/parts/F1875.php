<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1875 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__fill($__bloodpdfEngineM, ($l10 + 416) & 0xFFFFFFFF, 0, 280);
F1321::run(($l10 + 720) & 0xFFFFFFFF, $l1, $l3, 1);
do {
do {
do {
do {
$t0 = __loadI328U($l10 + 720);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
do {
do {
$t2 = __loadI328U($l10 + 728);
$t3 = $t2;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } else { break 3; }
} while (false);
$t4 = __loadI64($l10 + 752);
__storeI64($l10 + 712, $t4);
$t5 = __loadI64($l10 + 744);
__storeI64($l10 + 704, $t5);
$t6 = __loadI64($l10 + 736);
__storeI64($l10 + 696, $t6);
F1197::run(($l10 + 416) & 0xFFFFFFFF, ($l10 + 696) & 0xFFFFFFFF);
do {
$t7 = __loadI64($l10 + 712);
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F61::run(($l10 + 696) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 144) & 0xFFFFFFFF, ($l10 + 416) & 0xFFFFFFFF, 272);
do {
$t9 = __loadI64($l10 + 688);
$l11 = $t9;
$t10 = (($l11 & 255) !== 1);
if ($t10) { break 1; }
$l1 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
F1198::run(($l10 + 112) & 0xFFFFFFFF, ($l10 + 144) & 0xFFFFFFFF, $l1);
$l12 = $l4;
do {
$t11 = __loadI328U($l10 + 136);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l12 = $l4;
$t13 = __loadF64($l10 + 112);
$l13 = $t13;
$t14 = (((int)(($l13 > (0.0)))) === 0);
if ($t14) { break 1; }
$l12 = $l13;
} while (false);
do {
$t15 = __loadI328U($l10 + 137);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadF64($l10 + 120);
$l13 = $t17;
$t18 = (((int)(($l13 > (0.0)))) === 0);
if ($t18) { break 1; }
$l4 = $l13;
} while (false);
__storeF64($l10 + 80, $l4);
__storeF64($l10 + 72, $l12);
$l3 = $l9 & 1;
__storeF64($l10 + 64, ($l3) ? (0.0) : ($l8 - $l4));
__storeF64($l10 + 56, ($l3) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l12 + (5.25)))));
F1203::run(($l10 + 88) & 0xFFFFFFFF, ($l10 + 144) & 0xFFFFFFFF, $l1, ($l10 + 56) & 0xFFFFFFFF, $l2, $l5);
F450::run(($l10 + 144) & 0xFFFFFFFF);
__storeI328($l0, 1);
__storeF64($l0 + 40, $l4);
__storeF64($l0 + 32, $l12);
$t19 = __loadI64($l10 + 88);
__storeI64($l0 + 8, $t19);
$t20 = __loadI64($l10 + 96);
__storeI64($l0 + 16, $t20);
$t21 = __loadI64($l10 + 104);
__storeI64($l0 + 24, $t21);
break 7;
} while (false);
F450::run(($l10 + 144) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 6;
} while (false);
$t22 = __loadI32($l10 + 816);
$l12 = ((float)$t22) * (0.75);
$t23 = __loadI32($l10 + 812);
$l4 = ((float)$t23) * (0.75);
$t24 = __loadI32($l10 + 808);
$l5 = $t24;
$l2 = ($l10 + 736) & 0xFFFFFFFF;
$l14 = ($l1 + 2056) & 0xFFFFFFFF;
$t25 = F492::run($l14, $l3);
$t26 = (($t25 & 255) === 0);
if ($t26) { break 3; }
F1425::run($l2);
break 4;
} while (false);
F714::run(($l10 + 728) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 4;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
$t27 = __loadI64($l3 + 16);
$l11 = $t27;
__storeI64($l10 + 48, $l11);
$t28 = __loadI64($l3 + 8);
__storeI64($l10 + 40, $t28);
$t29 = __loadI64($l3);
__storeI64($l10 + 32, $t29);
do {
do {
$t30 = ($l11 > 0);
if ($t30) { break 1; }
$t31 = ($l11 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F179::run(($l10 + 32) & 0xFFFFFFFF);
$t32 = __loadI64($l10 + 48);
$l11 = $t32;
} while (false);
$t33 = __loadI32($l10 + 32);
$t34 = __loadI32($l10 + 36);
$t35 = __loadI64($l10 + 40);
F403::run($l14, $t33, $t34, $t35, $l11, $l5);
$t36 = __loadI32($l1 + 2856);
$l3 = $t36;
do {
$t37 = __loadI64($l1 + 2864);
$l11 = $t37;
$t38 = __loadI64($l1 + 2872);
$l15 = $t38;
$t39 = __ltu64($l11, $l15);
if ($t39) { break 1; }
F180::run(($l10 + 16) & 0xFFFFFFFF, $l3, $l11, $l15, 96, 3553171755);
$t40 = __loadI32($l10 + 16);
$l3 = $t40;
$t41 = __loadI64($l10 + 24);
$l15 = $t41;
__storeI64($l1 + 2856, 0);
__storeI64($l1 + 2872, $l15);
__storeI32($l1 + 2856, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l11 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF, $l2, 96);
__storeI64($l1 + 2864, __add64($l11, 1));
} while (false);
F68::run($l10, 0, 0, 0, 584, 3553171755);
$t42 = __loadI64($l10 + 8);
$l11 = $t42;
$t43 = __loadI32($l10);
$l1 = $t43;
__storeF64($l1 + 40, $l12);
__storeF64($l1 + 32, $l4);
$l3 = $l9 & 1;
__storeF64($l1 + 24, ($l3) ? (0.0) : ($l8 - $l12));
__storeI32($l1 + 8, $l5);
__storeI328($l1, 24);
__storeF64($l0 + 40, $l12);
__storeF64($l0 + 32, $l4);
__storeI64($l0 + 24, $l11);
__storeI64($l0 + 16, 1);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l1);
__storeI328($l0, 1);
__storeF64($l1 + 16, ($l3) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l4 + (5.25)))));
} while (false);
$__bloodpdfEngineG0 = ($l10 + 832) & 0xFFFFFFFF;
}
}
