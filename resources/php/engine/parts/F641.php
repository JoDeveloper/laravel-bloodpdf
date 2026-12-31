<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F641 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
$t2 = F313::run($l1);
$l3 = $t2;
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$l4 = (__ltu64($l3, 64)) ? $l3 : 64;
$l5 = __u64tof((__add64($l4, -1)));
$l6 = (($l2 + 632) & 0xFFFFFFFF);
$l7 = (($l2 + 656) & 0xFFFFFFFF);
$l8 = (($l2 + 680) & 0xFFFFFFFF);
$l9 = (int)(($l3 === 1));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l3);
if ($t4) { break 2; }
$l10 = 0.0;
do {
$t5 = $l9;
if ($t5) { break 1; }
$l10 = __fdiv((__u64tof($l3)), $l5);
} while (false);
F305::run(($l2 + 168) & 0xFFFFFFFF, $l1, $l3);
do {
do {
do {
$t6 = __loadI328U($l2 + 168);
$l11 = $t6;
$t7 = ($l11 !== 5);
if ($t7) { break 1; }
__storeI64($l2 + 552, 0);
__storeI64($l2 + 544, 6);
__storeI32($l2 + 540, 0);
__storeI32($l2 + 536, 264861);
F297::run(($l2 + 480) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, ($l2 + 536) & 0xFFFFFFFF);
$t8 = F640::run(($l2 + 480) & 0xFFFFFFFF, $l10);
$l12 = $t8;
do {
$t9 = __loadI328U($l2 + 480);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F292::run(($l2 + 480) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 472, 0);
__storeI64($l2 + 464, 5);
__storeI32($l2 + 460, 0);
__storeI32($l2 + 456, 266142);
F297::run(($l2 + 400) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF);
F314::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 301340, 0, 7, 0);
$t11 = __loadI64($l2 + 160);
$l13 = $t11;
__storeI64($l2 + 392, $l13);
$t12 = __loadI64($l2 + 152);
__storeI64($l2 + 384, $t12);
$t13 = __loadI64($l2 + 144);
__storeI64($l2 + 376, $t13);
do {
$t14 = __loadI328U($l2 + 400);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F292::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
F299::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t16 = __loadI64($l2 + 136);
$l14 = $t16;
__storeI64($l2 + 624, $l14);
$t17 = __loadI64($l2 + 128);
__storeI64($l2 + 616, $t17);
$t18 = __loadI64($l2 + 120);
__storeI64($l2 + 608, $t18);
do {
$t19 = ($l13 < 1);
if ($t19) { break 1; }
F61::run(($l2 + 376) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 368, 0);
__storeI64($l2 + 360, 7);
__storeI32($l2 + 356, 0);
__storeI32($l2 + 352, 262917);
F297::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$t20 = F640::run(($l2 + 296) & 0xFFFFFFFF, 1.0);
$l10 = $t20;
do {
$t21 = __loadI328U($l2 + 296);
$t22 = ($t21 < 2);
if ($t22) { break 1; }
F292::run(($l2 + 296) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 600, 0);
__storeI64($l2 + 592, 14);
__storeI32($l2 + 588, 0);
__storeI32($l2 + 584, 303169);
F303::run(($l2 + 96) & 0xFFFFFFFF, $l12);
$t23 = __loadI64($l2 + 112);
$l13 = $t23;
__storeI64($l2 + 288, $l13);
$t24 = __loadI64($l2 + 104);
__storeI64($l2 + 280, $t24);
$t25 = __loadI64($l2 + 96);
__storeI64($l2 + 272, $t25);
F300::run(($l2 + 272) & 0xFFFFFFFF, ($l2 + 584) & 0xFFFFFFFF);
do {
$t26 = ($l13 < 1);
if ($t26) { break 1; }
F61::run(($l2 + 272) & 0xFFFFFFFF);
} while (false);
$t27 = __loadI64($l2 + 592);
$l13 = $t27;
do {
do {
$t28 = __loadI64($l2 + 600);
$l15 = $t28;
$t29 = ($l15 < 1);
if ($t29) { break 1; }
$l16 = __add64($l13, 14);
$t30 = __ltu64($l15, $l16);
if ($t30) { break 1; }
$t31 = __loadI32($l2 + 584);
$l11 = ($t31 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t32 = __loadI64(0 + 303241);
__storeI64($l11, $t32);
$t33 = __loadI64(0 + 303247);
__storeI64($l11 + 6, $t33);
__storeI64($l2 + 592, $l16);
break 2;
} while (false);
__storeI64($l2 + 696, $l15);
__storeI64($l2 + 688, $l13);
$t34 = __loadI64($l2 + 584);
__storeI64($l2 + 680, $t34);
F301::run(($l2 + 72) & 0xFFFFFFFF, $l8, 303241, 14, 58723347);
$t35 = __loadI64($l2 + 88);
__storeI64($l2 + 600, $t35);
$t36 = __loadI64($l2 + 80);
__storeI64($l2 + 592, $t36);
$t37 = __loadI64($l2 + 72);
__storeI64($l2 + 584, $t37);
} while (false);
F300::run(($l2 + 608) & 0xFFFFFFFF, ($l2 + 584) & 0xFFFFFFFF);
do {
$t38 = ($l14 < 1);
if ($t38) { break 1; }
F61::run(($l2 + 608) & 0xFFFFFFFF);
} while (false);
$t39 = __loadI64($l2 + 592);
$l13 = $t39;
do {
do {
do {
$t40 = __loadI64($l2 + 600);
$l15 = $t40;
$t41 = ($l15 < 1);
if ($t41) { break 1; }
$t42 = !__ltu64($l13, $l15);
if ($t42) { break 1; }
$t43 = __loadI32($l2 + 584);
__storeI328((($t43 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l2 + 592, __add64($l13, 1));
F89::run($l0, ($l2 + 584) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 672, $l15);
__storeI64($l2 + 664, $l13);
$t44 = __loadI64($l2 + 584);
__storeI64($l2 + 656, $t44);
F301::run(($l2 + 48) & 0xFFFFFFFF, $l7, 303938, 1, 58723347);
$t45 = __loadI64($l2 + 64);
$l13 = $t45;
__storeI64($l2 + 600, $l13);
$t46 = __loadI64($l2 + 48);
__storeI64($l2 + 584, $t46);
$t47 = __loadI64($l2 + 56);
__storeI64($l2 + 592, $t47);
F89::run($l0, ($l2 + 584) & 0xFFFFFFFF);
$t48 = ($l13 < 1);
if ($t48) { break 2; }
} while (false);
F61::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
do {
$t49 = (((int)(($l10 < (0.9999)))) === 0);
if ($t49) { break 1; }
__storeI64($l2 + 576, 0);
__storeI64($l2 + 568, 15);
__storeI32($l2 + 564, 0);
__storeI32($l2 + 560, 302907);
F303::run(($l2 + 24) & 0xFFFFFFFF, $l10);
$t50 = __loadI64($l2 + 40);
$l13 = $t50;
__storeI64($l2 + 264, $l13);
$t51 = __loadI64($l2 + 32);
__storeI64($l2 + 256, $t51);
$t52 = __loadI64($l2 + 24);
__storeI64($l2 + 248, $t52);
F300::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 560) & 0xFFFFFFFF);
do {
$t53 = ($l13 < 1);
if ($t53) { break 1; }
F61::run(($l2 + 248) & 0xFFFFFFFF);
} while (false);
$t54 = __loadI64($l2 + 568);
$l13 = $t54;
do {
do {
$t55 = __loadI64($l2 + 576);
$l15 = $t55;
$t56 = ($l15 < 1);
if ($t56) { break 1; }
$t57 = !__ltu64($l13, $l15);
if ($t57) { break 1; }
$t58 = __loadI32($l2 + 560);
__storeI328((($t58 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l2 + 568, __add64($l13, 1));
F89::run($l0, ($l2 + 560) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 648, $l15);
__storeI64($l2 + 640, $l13);
$t59 = __loadI64($l2 + 560);
__storeI64($l2 + 632, $t59);
F301::run($l2, $l6, 303938, 1, 58723347);
$t60 = __loadI64($l2 + 16);
$l13 = $t60;
__storeI64($l2 + 576, $l13);
$t61 = __loadI64($l2);
__storeI64($l2 + 560, $t61);
$t62 = __loadI64($l2 + 8);
__storeI64($l2 + 568, $t62);
F89::run($l0, ($l2 + 560) & 0xFFFFFFFF);
$t63 = ($l13 < 1);
if ($t63) { break 2; }
} while (false);
F61::run(($l2 + 560) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 240, 0);
__storeI64($l2 + 232, 2);
__storeI32($l2 + 228, 0);
__storeI32($l2 + 224, 278599);
F89::run($l0, ($l2 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
$t64 = ($l11 < 2);
if ($t64) { break 2; }
} while (false);
F292::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 704) & 0xFFFFFFFF;
}
}
