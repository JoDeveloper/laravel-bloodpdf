<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1352 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = __ltu64($l3, 2);
if ($t0) { break 1; }
__storeI64($l7 + 784, 0);
__storeI64($l7 + 776, 7);
__storeI32($l7 + 772, 0);
__storeI32($l7 + 768, 272099);
F297::run(($l7 + 712) & 0xFFFFFFFF, $l4, ($l7 + 768) & 0xFFFFFFFF);
F314::run(($l7 + 136) & 0xFFFFFFFF, ($l7 + 712) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t1 = __loadI64($l7 + 152);
$l8 = $t1;
__storeI64($l7 + 968, $l8);
$t2 = __loadI64($l7 + 144);
__storeI64($l7 + 960, $t2);
$t3 = __loadI64($l7 + 136);
__storeI64($l7 + 952, $t3);
do {
$t4 = __loadI328U($l7 + 712);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F292::run(($l7 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 704, 0);
__storeI64($l7 + 696, 6);
__storeI32($l7 + 692, 0);
__storeI32($l7 + 688, 268793);
F297::run(($l7 + 632) & 0xFFFFFFFF, $l4, ($l7 + 688) & 0xFFFFFFFF);
$t6 = F302::run(($l7 + 632) & 0xFFFFFFFF, 0.0);
$l9 = $t6;
do {
$t7 = __loadI328U($l7 + 632);
$t8 = ($t7 < 2);
if ($t8) { break 1; }
F292::run(($l7 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 624, 0);
__storeI64($l7 + 616, 8);
__storeI32($l7 + 612, 0);
__storeI32($l7 + 608, 270531);
F297::run(($l7 + 552) & 0xFFFFFFFF, $l4, ($l7 + 608) & 0xFFFFFFFF);
$t9 = __loadI328U($l7 + 552);
$l10 = $t9;
$t10 = __loadI328U($l7 + 560);
$l11 = ((int)(($l10 === 1))) & $t10;
do {
$t11 = ($l10 < 2);
if ($t11) { break 1; }
F292::run(($l7 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 944, 0);
__storeI64($l7 + 936, 0);
__storeI64($l7 + 928, 0);
__storeI64($l7 + 920, 0);
F1357::run(($l7 + 920) & 0xFFFFFFFF, $l2, $l3, $l5, 0, ($l7 + 952) & 0xFFFFFFFF, $l9, $l11);
__storeI64($l7 + 544, 0);
__storeI64($l7 + 536, 9);
__storeI32($l7 + 532, 0);
__storeI32($l7 + 528, 270846);
F297::run(($l7 + 864) & 0xFFFFFFFF, $l4, ($l7 + 528) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t12 = __loadI328U($l7 + 864);
$l10 = $t12;
$t13 = ($l10 === 0);
if ($t13) { break 1; }
$t14 = F1350::run(($l7 + 864) & 0xFFFFFFFF);
$t15 = $t14 & 1;
if ($t15) { break 4; }
__storeI64($l7 + 520, 0);
__storeI64($l7 + 512, 5);
__storeI32($l7 + 508, 0);
__storeI32($l7 + 504, 266142);
F297::run(($l7 + 448) & 0xFFFFFFFF, ($l7 + 864) & 0xFFFFFFFF, ($l7 + 504) & 0xFFFFFFFF);
F298::run(($l7 + 112) & 0xFFFFFFFF, ($l7 + 448) & 0xFFFFFFFF, $l6);
$t16 = __loadI64($l7 + 128);
$l12 = $t16;
__storeI64($l7 + 440, $l12);
$t17 = __loadI64($l7 + 120);
__storeI64($l7 + 432, $t17);
$t18 = __loadI64($l7 + 112);
__storeI64($l7 + 424, $t18);
do {
$t19 = __loadI328U($l7 + 448);
$t20 = ($t19 < 2);
if ($t20) { break 1; }
F292::run(($l7 + 448) & 0xFFFFFFFF);
} while (false);
F299::run(($l7 + 88) & 0xFFFFFFFF, ($l7 + 424) & 0xFFFFFFFF);
$t21 = __loadI64($l7 + 104);
$l13 = $t21;
__storeI64($l7 + 856, $l13);
$t22 = __loadI64($l7 + 96);
__storeI64($l7 + 848, $t22);
$t23 = __loadI64($l7 + 88);
__storeI64($l7 + 840, $t23);
do {
$t24 = ($l12 < 1);
if ($t24) { break 1; }
F61::run(($l7 + 424) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 416, 0);
__storeI64($l7 + 408, 7);
__storeI32($l7 + 404, 0);
__storeI32($l7 + 400, 262917);
F297::run(($l7 + 344) & 0xFFFFFFFF, ($l7 + 864) & 0xFFFFFFFF, ($l7 + 400) & 0xFFFFFFFF);
do {
$t25 = ($l10 === 1);
if ($t25) { break 1; }
F292::run(($l7 + 864) & 0xFFFFFFFF);
} while (false);
$t26 = F302::run(($l7 + 344) & 0xFFFFFFFF, 0.3);
$l14 = $t26;
do {
$t27 = __loadI328U($l7 + 344);
$t28 = ($t27 < 2);
if ($t28) { break 1; }
F292::run(($l7 + 344) & 0xFFFFFFFF);
} while (false);
F303::run(($l7 + 64) & 0xFFFFFFFF, $l14);
__storeI64($l7 + 336, 0);
__storeI64($l7 + 328, 9);
__storeI32($l7 + 324, 0);
__storeI32($l7 + 320, 303658);
$t29 = __loadI64($l7 + 80);
$l12 = $t29;
__storeI64($l7 + 832, $l12);
$t30 = __loadI64($l7 + 72);
__storeI64($l7 + 824, $t30);
$t31 = __loadI64($l7 + 64);
__storeI64($l7 + 816, $t31);
F89::run($l0, ($l7 + 320) & 0xFFFFFFFF);
F120::run(($l7 + 48) & 0xFFFFFFFF, ($l7 + 920) & 0xFFFFFFFF);
$t32 = __loadI32($l7 + 48);
$t33 = __loadI64($l7 + 56);
F90::run($l0, $t32, $t33);
F1357::run($l0, $l2, $l3, $l5, 1, ($l7 + 952) & 0xFFFFFFFF, $l9, $l11);
do {
$t34 = ($l8 < 1);
if ($t34) { break 1; }
F61::run(($l7 + 952) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 808, 0);
__storeI64($l7 + 800, 10);
__storeI32($l7 + 796, 0);
__storeI32($l7 + 792, 303334);
F300::run(($l7 + 840) & 0xFFFFFFFF, ($l7 + 792) & 0xFFFFFFFF);
do {
$t35 = ($l13 < 1);
if ($t35) { break 1; }
F61::run(($l7 + 840) & 0xFFFFFFFF);
} while (false);
$t36 = __loadI64($l7 + 800);
$l3 = $t36;
$t37 = __loadI64($l7 + 808);
$l8 = $t37;
$t38 = ($l8 < 1);
if ($t38) { break 2; }
$l13 = __add64($l3, 16);
$t39 = __ltu64($l8, $l13);
if ($t39) { break 2; }
$t40 = __loadI32($l7 + 792);
$l5 = ($t40 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t41 = __loadI64(0 + 302923);
__storeI64($l5, $t41);
$t42 = __loadI64(0 + 302931);
__storeI64($l5 + 8, $t42);
__storeI64($l7 + 800, $l13);
break 3;
} while (false);
$t43 = ($l8 < 1);
if ($t43) { break 5; }
$l5 = ($l7 + 952) & 0xFFFFFFFF;
break 4;
} while (false);
__storeI64($l7 + 1016, $l8);
__storeI64($l7 + 1008, $l3);
$t44 = __loadI64($l7 + 792);
__storeI64($l7 + 1000, $t44);
F301::run(($l7 + 24) & 0xFFFFFFFF, (($l7 + 1000) & 0xFFFFFFFF), 302923, 16, 3441565105);
$t45 = __loadI64($l7 + 40);
__storeI64($l7 + 808, $t45);
$t46 = __loadI64($l7 + 32);
__storeI64($l7 + 800, $t46);
$t47 = __loadI64($l7 + 24);
__storeI64($l7 + 792, $t47);
} while (false);
F300::run(($l7 + 816) & 0xFFFFFFFF, ($l7 + 792) & 0xFFFFFFFF);
do {
$t48 = ($l12 < 1);
if ($t48) { break 1; }
F61::run(($l7 + 816) & 0xFFFFFFFF);
} while (false);
$t49 = __loadI64($l7 + 800);
$l3 = $t49;
do {
$t50 = __loadI64($l7 + 808);
$l8 = $t50;
$t51 = ($l8 < 1);
if ($t51) { break 1; }
$l12 = __add64($l3, 3);
$t52 = __ltu64($l8, $l12);
if ($t52) { break 1; }
$t53 = __loadI32($l7 + 792);
$l5 = ($t53 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t54 = __loadI3216U(0 + 278598);
__storeI3216($l5, $t54);
$t55 = __loadI328U(0 + 278600);
__storeI328($l5 + 2, $t55);
__storeI64($l7 + 800, $l12);
F89::run($l0, ($l7 + 792) & 0xFFFFFFFF);
$l5 = ($l7 + 792) & 0xFFFFFFFF;
break 3;
} while (false);
__storeI64($l7 + 992, $l8);
__storeI64($l7 + 984, $l3);
$t56 = __loadI64($l7 + 792);
__storeI64($l7 + 976, $t56);
F301::run($l7, (($l7 + 976) & 0xFFFFFFFF), 278598, 3, 3441565105);
$t57 = __loadI64($l7 + 16);
$l3 = $t57;
__storeI64($l7 + 808, $l3);
$t58 = __loadI64($l7 + 8);
__storeI64($l7 + 800, $t58);
$t59 = __loadI64($l7);
__storeI64($l7 + 792, $t59);
F89::run($l0, ($l7 + 792) & 0xFFFFFFFF);
$t60 = ($l3 < 1);
if ($t60) { break 3; }
$l5 = ($l7 + 792) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t61 = ($l10 === 1);
if ($t61) { break 1; }
F292::run(($l7 + 864) & 0xFFFFFFFF);
} while (false);
$t62 = ($l8 < 1);
if ($t62) { break 2; }
$l5 = ($l7 + 952) & 0xFFFFFFFF;
} while (false);
F61::run($l5);
} while (false);
__storeI64($l7 + 312, 0);
__storeI64($l7 + 304, 8);
__storeI32($l7 + 300, 0);
__storeI32($l7 + 296, 270590);
F297::run(($l7 + 240) & 0xFFFFFFFF, $l4, ($l7 + 296) & 0xFFFFFFFF);
$t63 = __loadI328U($l7 + 240);
$l5 = $t63;
$t64 = __loadI328U($l7 + 248);
$l2 = ((int)(($l5 !== 1))) | $t64;
do {
$t65 = ($l5 < 2);
if ($t65) { break 1; }
F292::run(($l7 + 240) & 0xFFFFFFFF);
} while (false);
do {
$t66 = (($l2 & 1) === 0);
if ($t66) { break 1; }
__storeI64($l7 + 232, 0);
__storeI64($l7 + 224, 9);
__storeI32($l7 + 220, 0);
__storeI32($l7 + 216, 270826);
F297::run(($l7 + 160) & 0xFFFFFFFF, $l4, ($l7 + 216) & 0xFFFFFFFF);
F708::run($l1, ($l7 + 920) & 0xFFFFFFFF, ($l7 + 160) & 0xFFFFFFFF, $l6);
$t67 = __loadI328U($l7 + 160);
$t68 = ($t67 < 2);
if ($t68) { break 1; }
F292::run(($l7 + 160) & 0xFFFFFFFF);
} while (false);
F118::run(($l7 + 920) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 1024) & 0xFFFFFFFF;
}
}
