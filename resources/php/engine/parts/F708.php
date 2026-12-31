<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F708 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 496, 0);
__storeI64($l4 + 488, 5);
__storeI32($l4 + 484, 0);
__storeI32($l4 + 480, 266142);
F297::run(($l4 + 424) & 0xFFFFFFFF, $l2, ($l4 + 480) & 0xFFFFFFFF);
F298::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 424) & 0xFFFFFFFF, $l3);
$t0 = __loadI64($l4 + 184);
$l5 = $t0;
__storeI64($l4 + 416, $l5);
$t1 = __loadI64($l4 + 176);
__storeI64($l4 + 408, $t1);
$t2 = __loadI64($l4 + 168);
__storeI64($l4 + 400, $t2);
do {
$t3 = __loadI328U($l4 + 424);
$t4 = ($t3 < 2);
if ($t4) { break 1; }
F292::run(($l4 + 424) & 0xFFFFFFFF);
} while (false);
F299::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 160);
$l6 = $t5;
__storeI64($l4 + 592, $l6);
$t6 = __loadI64($l4 + 152);
__storeI64($l4 + 584, $t6);
$t7 = __loadI64($l4 + 144);
__storeI64($l4 + 576, $t7);
do {
$t8 = ($l5 < 1);
if ($t8) { break 1; }
F61::run(($l4 + 400) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 392, 0);
__storeI64($l4 + 384, 5);
__storeI32($l4 + 380, 0);
__storeI32($l4 + 376, 269094);
F297::run(($l4 + 320) & 0xFFFFFFFF, $l2, ($l4 + 376) & 0xFFFFFFFF);
$t9 = F302::run(($l4 + 320) & 0xFFFFFFFF, 2.0);
$l7 = $t9;
do {
$t10 = __loadI328U($l4 + 320);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F292::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
F303::run(($l4 + 120) & 0xFFFFFFFF, $l7);
__storeI64($l4 + 312, 0);
__storeI64($l4 + 304, 7);
__storeI32($l4 + 300, 0);
__storeI32($l4 + 296, 262917);
$t12 = __loadI64($l4 + 136);
$l8 = $t12;
__storeI64($l4 + 568, $l8);
$t13 = __loadI64($l4 + 128);
__storeI64($l4 + 560, $t13);
$t14 = __loadI64($l4 + 120);
__storeI64($l4 + 552, $t14);
F297::run(($l4 + 240) & 0xFFFFFFFF, $l2, ($l4 + 296) & 0xFFFFFFFF);
$t15 = F302::run(($l4 + 240) & 0xFFFFFFFF, 1.0);
$l7 = $t15;
do {
$t16 = __loadI328U($l4 + 240);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F292::run(($l4 + 240) & 0xFFFFFFFF);
} while (false);
F303::run(($l4 + 96) & 0xFFFFFFFF, $l7);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, 9);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, 303658);
$t18 = __loadI64($l4 + 112);
$l9 = $t18;
__storeI64($l4 + 544, $l9);
$t19 = __loadI64($l4 + 104);
__storeI64($l4 + 536, $t19);
$t20 = __loadI64($l4 + 96);
__storeI64($l4 + 528, $t20);
F89::run($l0, ($l4 + 216) & 0xFFFFFFFF);
F120::run(($l4 + 80) & 0xFFFFFFFF, $l1);
$t21 = __loadI32($l4 + 80);
$t22 = __loadI64($l4 + 88);
F90::run($l0, $t21, $t22);
__storeI64($l4 + 520, 0);
__storeI64($l4 + 512, 22);
__storeI32($l4 + 508, 0);
__storeI32($l4 + 504, 303525);
F300::run(($l4 + 576) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
do {
$t23 = ($l6 < 1);
if ($t23) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$t24 = __loadI64($l4 + 512);
$l5 = $t24;
do {
do {
$t25 = __loadI64($l4 + 520);
$l6 = $t25;
$t26 = ($l6 < 1);
if ($t26) { break 1; }
$l10 = __add64($l5, 16);
$t27 = __ltu64($l6, $l10);
if ($t27) { break 1; }
$t28 = __loadI32($l4 + 504);
$l3 = ($t28 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t29 = __loadI64(0 + 303361);
__storeI64($l3, $t29);
$t30 = __loadI64(0 + 303369);
__storeI64($l3 + 8, $t30);
__storeI64($l4 + 512, $l10);
break 2;
} while (false);
__storeI64($l4 + 664, $l6);
__storeI64($l4 + 656, $l5);
$t31 = __loadI64($l4 + 504);
__storeI64($l4 + 648, $t31);
F301::run(($l4 + 56) & 0xFFFFFFFF, (($l4 + 648) & 0xFFFFFFFF), 303361, 16, 3808460527);
$t32 = __loadI64($l4 + 72);
__storeI64($l4 + 520, $t32);
$t33 = __loadI64($l4 + 64);
__storeI64($l4 + 512, $t33);
$t34 = __loadI64($l4 + 56);
__storeI64($l4 + 504, $t34);
} while (false);
F300::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
do {
$t35 = ($l8 < 1);
if ($t35) { break 1; }
F61::run(($l4 + 552) & 0xFFFFFFFF);
} while (false);
$t36 = __loadI64($l4 + 512);
$l5 = $t36;
do {
do {
$t37 = __loadI64($l4 + 520);
$l6 = $t37;
$t38 = ($l6 < 1);
if ($t38) { break 1; }
$l8 = __add64($l5, 18);
$t39 = __ltu64($l6, $l8);
if ($t39) { break 1; }
$t40 = __loadI32($l4 + 504);
$l3 = ($t40 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t41 = __loadI64(0 + 302940);
__storeI64($l3, $t41);
$t42 = __loadI64(0 + 302948);
__storeI64($l3 + 8, $t42);
$t43 = __loadI3216U(0 + 302956);
__storeI3216($l3 + 16, $t43);
__storeI64($l4 + 512, $l8);
break 2;
} while (false);
__storeI64($l4 + 640, $l6);
__storeI64($l4 + 632, $l5);
$t44 = __loadI64($l4 + 504);
__storeI64($l4 + 624, $t44);
F301::run(($l4 + 32) & 0xFFFFFFFF, (($l4 + 624) & 0xFFFFFFFF), 302940, 18, 3808460527);
$t45 = __loadI64($l4 + 48);
__storeI64($l4 + 520, $t45);
$t46 = __loadI64($l4 + 40);
__storeI64($l4 + 512, $t46);
$t47 = __loadI64($l4 + 32);
__storeI64($l4 + 504, $t47);
} while (false);
F300::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
do {
$t48 = ($l9 < 1);
if ($t48) { break 1; }
F61::run(($l4 + 528) & 0xFFFFFFFF);
} while (false);
$t49 = __loadI64($l4 + 512);
$l5 = $t49;
do {
do {
do {
$t50 = __loadI64($l4 + 520);
$l6 = $t50;
$t51 = ($l6 < 1);
if ($t51) { break 1; }
$t52 = !__ltu64($l5, $l6);
if ($t52) { break 1; }
$t53 = __loadI32($l4 + 504);
__storeI328((($t53 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l4 + 512, __add64($l5, 1));
F89::run($l0, ($l4 + 504) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 616, $l6);
__storeI64($l4 + 608, $l5);
$t54 = __loadI64($l4 + 504);
__storeI64($l4 + 600, $t54);
F301::run(($l4 + 8) & 0xFFFFFFFF, (($l4 + 600) & 0xFFFFFFFF), 303938, 1, 3808460527);
$t55 = __loadI64($l4 + 24);
$l5 = $t55;
__storeI64($l4 + 520, $l5);
$t56 = __loadI64($l4 + 8);
__storeI64($l4 + 504, $t56);
$t57 = __loadI64($l4 + 16);
__storeI64($l4 + 512, $t57);
F89::run($l0, ($l4 + 504) & 0xFFFFFFFF);
$t58 = ($l5 < 1);
if ($t58) { break 2; }
} while (false);
F61::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
F333::run($l0, $l2);
__storeI64($l4 + 208, 0);
__storeI64($l4 + 200, 2);
__storeI32($l4 + 196, 0);
__storeI32($l4 + 192, 278599);
F89::run($l0, ($l4 + 192) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 672) & 0xFFFFFFFF;
}
}
