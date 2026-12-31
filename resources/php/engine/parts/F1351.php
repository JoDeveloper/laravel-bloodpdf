<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1351 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l7 = ($__bloodpdfEngineG0 - 768) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 736, 0);
__storeI64($l7 + 728, 0);
__storeI64($l7 + 720, 0);
__storeI64($l7 + 712, 0);
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadF64($l2);
$l8 = $t1;
$t2 = $l4 & 1;
if ($t2) { break 3; }
$l4 = 16;
break 2;
} while (false);
$t3 = __loadF64($l2 + 8);
$l8 = $t3;
$t4 = $l4 & 1;
if ($t4) { break 2; }
$l4 = 24;
} while (false);
$t5 = __loadF64((($l2 + $l4) & 0xFFFFFFFF));
$l8 = $l8 + $t5;
} while (false);
__storeI64($l7 + 544, 0);
__storeI64($l7 + 536, 7);
__storeI32($l7 + 532, 0);
__storeI32($l7 + 528, 272099);
F297::run(($l7 + 472) & 0xFFFFFFFF, $l1, ($l7 + 528) & 0xFFFFFFFF);
F314::run(($l7 + 112) & 0xFFFFFFFF, ($l7 + 472) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t6 = __loadI64($l7 + 128);
$l9 = $t6;
__storeI64($l7 + 704, $l9);
$t7 = __loadI64($l7 + 120);
__storeI64($l7 + 696, $t7);
$t8 = __loadI64($l7 + 112);
__storeI64($l7 + 688, $t8);
do {
$t9 = __loadI328U($l7 + 472);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F292::run(($l7 + 472) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 464, 0);
__storeI64($l7 + 456, 6);
__storeI32($l7 + 452, 0);
__storeI32($l7 + 448, 268793);
F297::run(($l7 + 392) & 0xFFFFFFFF, $l1, ($l7 + 448) & 0xFFFFFFFF);
$t11 = F302::run(($l7 + 392) & 0xFFFFFFFF, 0.0);
$l10 = $t11;
do {
$t12 = __loadI328U($l7 + 392);
$t13 = ($t12 < 2);
if ($t13) { break 1; }
F292::run(($l7 + 392) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 8);
__storeI32($l7 + 372, 0);
__storeI32($l7 + 368, 270531);
F297::run(($l7 + 312) & 0xFFFFFFFF, $l1, ($l7 + 368) & 0xFFFFFFFF);
$t14 = __loadI328U($l7 + 320);
$l4 = $t14;
do {
$t15 = __loadI328U($l7 + 312);
$l11 = $t15;
$t16 = ($l11 < 2);
if ($t16) { break 1; }
F292::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
$l11 = (int)(($l11 === 1));
__storeI64($l7 + 304, 0);
__storeI64($l7 + 296, 12);
__storeI32($l7 + 292, 0);
__storeI32($l7 + 288, 265610);
F297::run(($l7 + 232) & 0xFFFFFFFF, $l1, ($l7 + 288) & 0xFFFFFFFF);
$t17 = __loadI328U($l7 + 232);
$l12 = $t17;
$l13 = (int)(($l12 === 1));
$t18 = __loadI328U($l7 + 240);
$l14 = $t18;
do {
$t19 = ($l12 < 2);
if ($t19) { break 1; }
F292::run(($l7 + 232) & 0xFFFFFFFF);
} while (false);
$l15 = $l11 & $l4;
$l11 = $l13 & $l14;
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 4);
__storeI32($l7 + 212, 0);
__storeI32($l7 + 208, 272415);
F297::run(($l7 + 632) & 0xFFFFFFFF, $l1, ($l7 + 208) & 0xFFFFFFFF);
$l16 = (($l7 + 744) & 0xFFFFFFFF);
$l17 = $l5 & 1;
$l4 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = F313::run(($l7 + 632) & 0xFFFFFFFF);
$l21 = $t20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ((int)(__ltu64($l18, 2))) | ($l6 & ((int)(($l18 === 2))));
$l5 = ((int)(($l4 === 0))) | ((int)(($l18 === 0)));
$l14 = __mul32((($l18 & 0xFFFFFFFF)), 24);
$l13 = ((($l4 + $l14) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t21 = __ltu64($l21, $l20);
if ($t21) { break 1; }
$t22 = F313::run(($l7 + 632) & 0xFFFFFFFF);
$t23 = !__ltu64($l20, $t22);
if ($t23) { break 2; }
F305::run(($l7 + 576) & 0xFFFFFFFF, ($l7 + 632) & 0xFFFFFFFF, $l20);
$l20 = __add64($l20, 1);
$t24 = __loadI328U($l7 + 576);
$l12 = $t24;
$t25 = ($l12 === 0);
if ($t25) { break 3; }
F1353::run(($l7 + 88) & 0xFFFFFFFF, $l3, ($l7 + 576) & 0xFFFFFFFF, $l2);
$t26 = __loadF64($l7 + 104);
$l22 = $t26;
$t27 = __loadF64($l7 + 96);
$l23 = $t27;
$t28 = __loadF64($l7 + 88);
$l24 = $t28;
do {
$t29 = ($l12 === 1);
if ($t29) { break 1; }
F292::run(($l7 + 576) & 0xFFFFFFFF);
} while (false);
$l23 = ($l17) ? $l22 : $l23;
do {
$t30 = __ltu64($l18, $l19);
if ($t30) { break 1; }
F68::run(($l7 + 72) & 0xFFFFFFFF, $l4, $l18, $l19, 24, 3694584805);
$t31 = __loadI32($l7 + 72);
$l4 = $t31;
$t32 = __loadI64($l7 + 80);
$l19 = $t32;
} while (false);
$l1 = ($l4 + $l14) & 0xFFFFFFFF;
__storeF64($l1 + 16, $l22);
__storeF64($l1 + 8, $l23);
__storeF64($l1, $l24);
$l18 = __add64($l18, 1);
continue 7;
} while (false);
do {
$t33 = __loadI328U($l7 + 632);
$t34 = ($t33 < 2);
if ($t34) { break 1; }
F292::run(($l7 + 632) & 0xFFFFFFFF);
} while (false);
do {
$t35 = ($l19 === 0);
if ($t35) { break 1; }
F70::run($l4);
} while (false);
do {
$t36 = ($l9 < 1);
if ($t36) { break 1; }
F61::run(($l7 + 688) & 0xFFFFFFFF);
} while (false);
$t37 = __loadI64($l7 + 736);
__storeI64($l0 + 24, $t37);
$t38 = __loadI64($l7 + 728);
__storeI64($l0 + 16, $t38);
$t39 = __loadI64($l7 + 720);
__storeI64($l0 + 8, $t39);
$t40 = __loadI64($l7 + 712);
__storeI64($l0, $t40);
$__bloodpdfEngineG0 = ($l7 + 768) & 0xFFFFFFFF;
return;
} while (false);
$l20 = __add64($l20, 1);
$t41 = (((int)(($l20 === 0))) === 0);
if ($t41) { break 2; }
F38::run(1847292402, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = $l11;
if ($t42) { continue 2; }
} while (false);
do {
$t43 = $l1;
if ($t43) { break 1; }
F1357::run(($l7 + 712) & 0xFFFFFFFF, $l4, $l18, $l3, 0, ($l7 + 688) & 0xFFFFFFFF, $l10, $l15);
do {
$t44 = $l6 & 1;
if ($t44) { break 1; }
$t45 = __loadF64($l4);
$l22 = $t45;
$t46 = __loadF64($l13);
$l23 = $t46;
__storeI64($l7 + 568, 0);
__storeI64($l7 + 560, 2);
__storeI32($l7 + 556, 0);
__storeI32($l7 + 552, 273509);
F1358::run(($l7 + 48) & 0xFFFFFFFF, $l3, $l23, $l8);
$t47 = __loadI64($l7 + 64);
__storeI64($l7 + 200, $t47);
$t48 = __loadI64($l7 + 56);
__storeI64($l7 + 192, $t48);
$t49 = __loadI64($l7 + 48);
__storeI64($l7 + 184, $t49);
F300::run(($l7 + 184) & 0xFFFFFFFF, ($l7 + 552) & 0xFFFFFFFF);
do {
$t50 = __loadI64($l7 + 200);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F61::run(($l7 + 184) & 0xFFFFFFFF);
} while (false);
$t52 = __loadI64($l7 + 560);
$l25 = $t52;
do {
do {
$t53 = __loadI64($l7 + 568);
$l26 = $t53;
$t54 = ($l26 < 1);
if ($t54) { break 1; }
$l27 = __add64($l25, 2);
$t55 = __ltu64($l26, $l27);
if ($t55) { break 1; }
$t56 = __loadI32($l7 + 552);
__storeI3216((($t56 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF), 19488);
__storeI64($l7 + 560, $l27);
break 2;
} while (false);
__storeI64($l7 + 760, $l26);
__storeI64($l7 + 752, $l25);
$t57 = __loadI64($l7 + 552);
__storeI64($l7 + 744, $t57);
F301::run(($l7 + 24) & 0xFFFFFFFF, $l16, 273509, 2, 3694584805);
$t58 = __loadI64($l7 + 40);
__storeI64($l7 + 568, $t58);
$t59 = __loadI64($l7 + 32);
__storeI64($l7 + 560, $t59);
$t60 = __loadI64($l7 + 24);
__storeI64($l7 + 552, $t60);
} while (false);
F1358::run($l7, $l3, $l22, $l8);
$t61 = __loadI64($l7 + 16);
__storeI64($l7 + 176, $t61);
$t62 = __loadI64($l7 + 8);
__storeI64($l7 + 168, $t62);
$t63 = __loadI64($l7);
__storeI64($l7 + 160, $t63);
F300::run(($l7 + 160) & 0xFFFFFFFF, ($l7 + 552) & 0xFFFFFFFF);
do {
$t64 = __loadI64($l7 + 176);
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F61::run(($l7 + 160) & 0xFFFFFFFF);
} while (false);
F89::run(($l7 + 712) & 0xFFFFFFFF, ($l7 + 552) & 0xFFFFFFFF);
$t66 = __loadI64($l7 + 568);
$t67 = ($t66 < 1);
if ($t67) { break 1; }
F61::run(($l7 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 152, 0);
__storeI64($l7 + 144, 2);
__storeI32($l7 + 140, 0);
__storeI32($l7 + 136, 273386);
F89::run(($l7 + 712) & 0xFFFFFFFF, ($l7 + 136) & 0xFFFFFFFF);
} while (false);
$t68 = $l5;
if ($t68) { continue 1; }
break;
}
$l18 = 0;
continue 1;
}
break;
}
}
}
