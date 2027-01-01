<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F354 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 5056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, 0, 168);
__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, $l3, 696);
__storeI328($l3, 0);
do {
$t0 = __loadI328U($l4 + 32);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F355::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t2 = __loadI32($l1);
$l3 = $t2;
$t3 = __loadI64($l1 + 8);
$l5 = $t3;
__storeI64($l4 + 4088, 0);
__storeI64($l4 + 4096, 0);
__storeI64($l4 + 4104, 0);
__storeI64($l4 + 4080, 0);
__storeI64($l4 + 2232, 0);
$t4 = __loadI328U($l2 + 274);
$l6 = $t4;
$t5 = __loadF64((($l2 + (($l6) ? 216 : 224)) & 0xFFFFFFFF));
$l7 = $t5;
$t6 = __loadF64((($l2 + (($l6) ? 224 : 216)) & 0xFFFFFFFF));
$l8 = $t6;
$l9 = 1000;
$l10 = $l5;
$l6 = (($l5 === 0)) ? 1298624 : $l3;
$l3 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l10 === 0);
if ($t7) { break 2; }
F356::run(($l4 + 3912) & 0xFFFFFFFF, $l3, $l9, $l8, $l7);
__copy($__bloodpdfEngineM, ($l4 + 3744) & 0xFFFFFFFF, ($l4 + 3912) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l4 + 3912) & 0xFFFFFFFF, 0, 168);
$t8 = __loadI32($l4 + 4080);
$l9 = $t8;
$t9 = F74::run(($l4 + 4088) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t9, ($l4 + 3744) & 0xFFFFFFFF, 168);
$l10 = __add64($l10, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = ($l2 + 72) & 0xFFFFFFFF;
do {
$t10 = __loadI64((($l2 + 88) & 0xFFFFFFFF));
$l10 = $t10;
$t11 = __loadI64((($l2 + 80) & 0xFFFFFFFF));
$l12 = (int)((((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t11) === 0));
$t12 = $l12;
if ($t12) { break 1; }
F356::run(($l4 + 3568) & 0xFFFFFFFF, $l11, $l9, $l8, $l7);
$t13 = F74::run(($l4 + 4088) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t13, ($l4 + 3568) & 0xFFFFFFFF, 168);
} while (false);
$t14 = __loadI32($l4 + 4088);
$l3 = $t14;
$t15 = __loadI64($l4 + 4096);
$l10 = $t15;
F357::run(($l4 + 3400) & 0xFFFFFFFF, $l3, $l10);
$t16 = __loadI64($l4 + 4104);
F358::run($l3, $l10, $t16);
$t17 = __loadF64($l2 + 264);
$t18 = F359::run($t17);
$l13 = $t18;
F360::run(($l4 + 2832) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2);
F252::run(($l4 + 2264) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1244952, 0, 0);
$t19 = __loadF64($l4 + 2736);
$l14 = (\floor((__fdiv((__fdiv($t19, $l13)), (0.75))))) * (0.75);
$t20 = __loadF64($l4 + 2728);
$l15 = $t20;
F361::run(($l4 + 2264) & 0xFFFFFFFF);
do {
do {
$l15 = (\floor((__fdiv((__fdiv($l15, $l13)), (0.75))))) * (0.75);
$t21 = ((\abs(($l15 - $l8))) > (0.5));
if ($t21) { break 1; }
$t22 = ((\abs(($l14 - $l7))) > (0.5));
if ($t22) { break 1; }
F361::run(($l4 + 2832) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 2256, 0);
__storeI64($l4 + 2248, 0);
__storeI64($l4 + 2240, 0);
$l3 = 1000;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l5 === 0);
if ($t23) { break 2; }
F356::run(($l4 + 2064) & 0xFFFFFFFF, $l6, $l3, $l15, $l14);
__copy($__bloodpdfEngineM, ($l4 + 1896) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l4 + 2064) & 0xFFFFFFFF, 0, 168);
$t24 = __loadI32($l4 + 2232);
$l3 = $t24;
$t25 = F74::run(($l4 + 2240) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t25, ($l4 + 1896) & 0xFFFFFFFF, 168);
$l5 = __add64($l5, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t26 = $l12;
if ($t26) { break 1; }
F356::run(($l4 + 1720) & 0xFFFFFFFF, $l11, $l3, $l15, $l14);
$t27 = F74::run(($l4 + 2240) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t27, ($l4 + 1720) & 0xFFFFFFFF, 168);
} while (false);
$t28 = __loadI32($l4 + 2240);
$l3 = $t28;
$t29 = __loadI64($l4 + 2248);
$l10 = $t29;
F357::run(($l4 + 4112) & 0xFFFFFFFF, $l3, $l10);
$t30 = __loadI64($l4 + 2256);
F358::run($l3, $l10, $t30);
F362::run(($l4 + 3400) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 3400) & 0xFFFFFFFF, ($l4 + 4112) & 0xFFFFFFFF, 168);
do {
$t31 = ($l13 == (1.0));
if ($t31) { break 1; }
$t32 = __loadF64($l4 + 3304);
$l8 = $t32;
$t33 = __loadF64($l4 + 3296);
$l7 = $t33;
F361::run(($l4 + 2832) & 0xFFFFFFFF);
$t34 = __loadI64($l4 + 3432);
$l10 = $t34;
$t35 = ($l10 === 0);
if ($t35) { break 2; }
$t36 = __loadI32($l4 + 3400);
$t37 = __loadI64($l4 + 3408);
$l5 = $t37;
$l3 = (($l5 === 0)) ? 1298624 : $t36;
$t38 = F363::run($l3, $l5, $l7, $l8);
$l14 = $t38;
F364::run(($l4 + 5032) & 0xFFFFFFFF, $l3, $l5);
$t39 = __loadI32($l4 + 5032);
$l9 = $t39;
$t40 = __loadI64($l4 + 5040);
$l16 = $t40;
$l6 = (($l16 === 0)) ? 1298624 : $l9;
$t41 = __loadI32($l4 + 3424);
$l3 = $t41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l10 === 0);
if ($t42) { break 2; }
do {
$t43 = __loadI64((($l3 + 752) & 0xFFFFFFFF));
$l5 = $t43;
$t44 = __loadI64((($l3 + 744) & 0xFFFFFFFF));
$t45 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t44) === 0);
if ($t45) { break 1; }
F365::run(($l4 + 4112) & 0xFFFFFFFF, ($l3 + 712) & 0xFFFFFFFF, ($l3 + 736) & 0xFFFFFFFF, $l6, $l16, $l14, $l7, $l8);
F366::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l4 + 4112) & 0xFFFFFFFF, 920);
} while (false);
$l10 = __add64($l10, -1);
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t46 = __loadI64($l4 + 5048);
F347::run($l9, $l16, $t46);
break 2;
} while (false);
F361::run(($l4 + 2832) & 0xFFFFFFFF);
} while (false);
F251::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1244952);
$t47 = __loadF64($l4 + 24);
$l8 = $t47;
$t48 = __loadF64($l4 + 16);
$l7 = $t48;
F367::run($l4, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1244952);
$t49 = __loadF64($l4 + 8);
$l14 = $t49;
$t50 = __loadF64($l4);
$l15 = $t50;
__copy($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, 168);
__copy($__bloodpdfEngineM, ($l4 + 1384) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF, 168);
F368::run(($l4 + 920) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF);
do {
$t51 = __loadI328U($l4 + 1382);
$t52 = $t51;
if ($t52) { break 1; }
$t53 = __loadI32($l4 + 1384);
$t54 = __loadI64($l4 + 1392);
$t55 = __loadI64($l4 + 1400);
F369::run($t53, $t54, $t55);
__storeI64($l4 + 1400, 0);
__storeI64($l4 + 1392, 0);
__storeI64($l4 + 1384, 0);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 728) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF, 168);
$t56 = __loadI64($l1 + 16);
__storeI64($l4 + 912, $t56);
$t57 = __loadI64($l1 + 8);
__storeI64($l4 + 904, $t57);
$t58 = __loadI64($l1);
__storeI64($l4 + 896, $t58);
__copy($__bloodpdfEngineM, ($l0 + 464) & 0xFFFFFFFF, ($l4 + 728) & 0xFFFFFFFF, 192);
__storeF64($l0 + 680, $l14);
__storeF64($l0 + 672, $l15);
__storeF64($l0 + 656, (\floor((__fdiv((__fdiv($l7, $l13)), (0.75))))) * (0.75));
__storeF64($l0 + 664, (\floor((__fdiv((__fdiv($l8, $l13)), (0.75))))) * (0.75));
__copy($__bloodpdfEngineM, $l0, ($l4 + 920) & 0xFFFFFFFF, 464);
$__bloodpdfEngineG0 = ($l4 + 5056) & 0xFFFFFFFF;
}
}
