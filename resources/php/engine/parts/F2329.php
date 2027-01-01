<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2329 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l8 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
$l9 = __add64($l2, -1);
$t1 = __ltu64($l2, $l9);
if ($t1) { break 2; }
} while (false);
do {
$t2 = !__ltu64($l9, $l2);
if ($t2) { break 1; }
__storeI64($l8 + 400, 0);
__storeI32($l8 + 388, 0);
$l10 = $l4 & 1;
__storeI64($l8 + 392, ($l10) ? 2 : 1);
__storeI32($l8 + 384, ($l10) ? 1061224 : 1061183);
$l11 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l10) ? 16 : 8;
$t3 = __loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l13 = $t3;
$t4 = __loadF64($l11);
$l14 = $t4;
F189::run($l0, ($l8 + 384) & 0xFFFFFFFF);
F2330::run(($l8 + 216) & 0xFFFFFFFF, $l3, $l14, $l13);
$t5 = __loadI64($l8 + 232);
$l15 = $t5;
__storeI64($l8 + 376, $l15);
$t6 = __loadI64($l8 + 224);
__storeI64($l8 + 368, $t6);
$t7 = __loadI64($l8 + 216);
__storeI64($l8 + 360, $t7);
F189::run($l0, ($l8 + 360) & 0xFFFFFFFF);
do {
$t8 = ($l15 < 1);
if ($t8) { break 1; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
$t9 = __loadI32($l5);
$t10 = __loadI64($l5 + 16);
$l15 = $t10;
$l16 = (int)(($l15 < -6917529027641081856));
$l11 = ($l16) ? $l5 : $t9;
$t11 = __loadI64($l5 + 8);
$l17 = __add64((($l16) ? ((__shru64($l15, 56)) & 31) : $t11), -5);
$l7 = $l7 & 1;
$l18 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t12 = ($l2 === $l18);
if ($t12) { break 1; }
do {
do {
$t13 = ($l10 === 0);
if ($t13) { break 1; }
$l15 = __add64($l9, -1);
$t14 = !__ltu64($l9, $l15);
if ($t14) { break 2; }
F45::run(464204333, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = __add64($l9, 1);
} while (false);
$t15 = !__ltu64($l15, $l2);
if ($t15) { break 2; }
$l5 = ($l1 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t16 = __loadF64($l5);
$l19 = $t16;
$t17 = __loadF64((($l5 + $l12) & 0xFFFFFFFF));
$l20 = $t17;
do {
do {
do {
do {
$t18 = __ltu64(1, $l17);
if ($t18) { break 1; }
do {
do {
$t19 = ($l17 & 0xFFFFFFFF);
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 1; } else { break 2; }
} while (false);
do {
$t20 = F21::run($l11, 1058519, 6);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = F21::run($l11, 1057872, 6);
$t23 = $t22;
if ($t23) { break 3; }
$t24 = $l10;
if ($t24) { break 5; }
break 9;
} while (false);
__storeI64($l8 + 568, 0);
__storeI64($l8 + 560, 2);
__storeI32($l8 + 556, 0);
__storeI32($l8 + 552, 1061224);
$l14 = ($l14 + $l19) * (0.5);
F2330::run(($l8 + 144) & 0xFFFFFFFF, $l3, $l14, $l13);
$t25 = __loadI64($l8 + 160);
__storeI64($l8 + 352, $t25);
$t26 = __loadI64($l8 + 152);
__storeI64($l8 + 344, $t26);
$t27 = __loadI64($l8 + 144);
__storeI64($l8 + 336, $t27);
F193::run(($l8 + 336) & 0xFFFFFFFF, ($l8 + 552) & 0xFFFFFFFF);
do {
$t28 = __loadI64($l8 + 352);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 552) & 0xFFFFFFFF, 1061224, 2, 928408667);
F2330::run(($l8 + 120) & 0xFFFFFFFF, $l3, $l14, $l20);
$t30 = __loadI64($l8 + 136);
__storeI64($l8 + 328, $t30);
$t31 = __loadI64($l8 + 128);
__storeI64($l8 + 320, $t31);
$t32 = __loadI64($l8 + 120);
__storeI64($l8 + 312, $t32);
F193::run(($l8 + 312) & 0xFFFFFFFF, ($l8 + 552) & 0xFFFFFFFF);
do {
$t33 = __loadI64($l8 + 328);
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F64::run(($l8 + 312) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 552) & 0xFFFFFFFF, 1061224, 2, 928408667);
F189::run($l0, ($l8 + 552) & 0xFFFFFFFF);
$t35 = __loadI64($l8 + 568);
$t36 = ($t35 < 1);
if ($t36) { break 10; }
F64::run(($l8 + 552) & 0xFFFFFFFF);
break 10;
} while (false);
$t37 = F21::run($l11, 1053583, 5);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
} while (false);
$t39 = ($l7 === 0);
if ($t39) { break 3; }
$l21 = __fdiv(($l19 - $l14), (3.0));
$t40 = F2331::run($l1, $l2, $l9, $l4);
F2330::run(($l8 + 48) & 0xFFFFFFFF, $l3, $l14 + $l21, $l13 + ($l21 * $t40));
$t41 = __loadI64($l8 + 64);
__storeI64($l8 + 496, $t41);
$t42 = __loadI64($l8 + 56);
__storeI64($l8 + 488, $t42);
$t43 = __loadI64($l8 + 48);
__storeI64($l8 + 480, $t43);
$t44 = F2331::run($l1, $l2, $l15, $l4);
F2330::run(($l8 + 24) & 0xFFFFFFFF, $l3, $l19 - $l21, $l20 - ($l21 * $t44));
__storeI64($l8 + 448, 0);
__storeI64($l8 + 440, 2);
__storeI32($l8 + 436, 0);
__storeI32($l8 + 432, 1065477);
$t45 = __loadI64($l8 + 40);
__storeI64($l8 + 472, $t45);
$t46 = __loadI64($l8 + 32);
__storeI64($l8 + 464, $t46);
$t47 = __loadI64($l8 + 24);
__storeI64($l8 + 456, $t47);
F193::run(($l8 + 480) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF);
do {
$t48 = __loadI64($l8 + 496);
$t49 = ($t48 < 1);
if ($t49) { break 1; }
F64::run(($l8 + 480) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 432) & 0xFFFFFFFF, 1093900, 1, 928408667);
F193::run(($l8 + 456) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF);
do {
$t50 = __loadI64($l8 + 472);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F64::run(($l8 + 456) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 432) & 0xFFFFFFFF, 1093900, 1, 928408667);
F189::run($l0, ($l8 + 432) & 0xFFFFFFFF);
$t52 = __loadI64($l8 + 448);
$t53 = ($t52 < 1);
if ($t53) { break 8; }
F64::run(($l8 + 432) & 0xFFFFFFFF);
break 8;
} while (false);
$t54 = $l10;
if ($t54) { break 5; }
} while (false);
F2330::run(($l8 + 168) & 0xFFFFFFFF, $l3, $l14, $l20);
$t55 = __loadI64($l8 + 184);
$l9 = $t55;
$t56 = __loadI64($l8 + 176);
$l22 = $t56;
$t57 = __loadI32($l8 + 172);
$l5 = $t57;
$t58 = __loadI32($l8 + 168);
$l16 = $t58;
break 5;
} while (false);
do {
$t59 = (((int)(($l6 > (0.0)))) === 0);
if ($t59) { break 1; }
__storeI64($l8 + 424, 0);
__storeI64($l8 + 416, 2);
__storeI32($l8 + 412, 0);
__storeI32($l8 + 408, 1065477);
$l21 = $l6 * ($l19 - $l14);
F2330::run(($l8 + 96) & 0xFFFFFFFF, $l3, $l14 + $l21, $l13);
$t60 = __loadI64($l8 + 112);
__storeI64($l8 + 304, $t60);
$t61 = __loadI64($l8 + 104);
__storeI64($l8 + 296, $t61);
$t62 = __loadI64($l8 + 96);
__storeI64($l8 + 288, $t62);
F193::run(($l8 + 288) & 0xFFFFFFFF, ($l8 + 408) & 0xFFFFFFFF);
do {
$t63 = __loadI64($l8 + 304);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l8 + 288) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 408) & 0xFFFFFFFF, 1093900, 1, 928408667);
F2330::run(($l8 + 72) & 0xFFFFFFFF, $l3, $l19 - $l21, $l20);
$t65 = __loadI64($l8 + 88);
__storeI64($l8 + 280, $t65);
$t66 = __loadI64($l8 + 80);
__storeI64($l8 + 272, $t66);
$t67 = __loadI64($l8 + 72);
__storeI64($l8 + 264, $t67);
F193::run(($l8 + 264) & 0xFFFFFFFF, ($l8 + 408) & 0xFFFFFFFF);
do {
$t68 = __loadI64($l8 + 280);
$t69 = ($t68 < 1);
if ($t69) { break 1; }
F64::run(($l8 + 264) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 408) & 0xFFFFFFFF, 1093900, 1, 928408667);
F189::run($l0, ($l8 + 408) & 0xFFFFFFFF);
$t70 = __loadI64($l8 + 424);
$t71 = ($t70 < 1);
if ($t71) { break 6; }
F64::run(($l8 + 408) & 0xFFFFFFFF);
break 6;
} while (false);
F189::run($l0, 1245888);
break 5;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 576) & 0xFFFFFFFF;
return;
} while (false);
F48::run(464204333, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2330::run(($l8 + 192) & 0xFFFFFFFF, $l3, $l19, $l13);
$t72 = __loadI64($l8 + 208);
$l9 = $t72;
$t73 = __loadI64($l8 + 200);
$l22 = $t73;
$t74 = __loadI32($l8 + 196);
$l5 = $t74;
$t75 = __loadI32($l8 + 192);
$l16 = $t75;
} while (false);
__storeI32($l8 + 528, $l16);
__storeI64($l8 + 520, 0);
__storeI64($l8 + 512, 2);
__storeI32($l8 + 508, 0);
__storeI32($l8 + 504, 1061224);
__storeI32($l8 + 532, $l5);
__storeI64($l8 + 536, $l22);
__storeI64($l8 + 544, $l9);
F193::run(($l8 + 528) & 0xFFFFFFFF, ($l8 + 504) & 0xFFFFFFFF);
do {
$t76 = __loadI64($l8 + 544);
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l8 + 528) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 504) & 0xFFFFFFFF, 1061224, 2, 928408667);
F189::run($l0, ($l8 + 504) & 0xFFFFFFFF);
$t78 = __loadI64($l8 + 520);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l8 + 504) & 0xFFFFFFFF);
} while (false);
F2330::run($l8, $l3, $l19, $l20);
$t80 = __loadI64($l8 + 16);
$l9 = $t80;
__storeI64($l8 + 256, $l9);
$t81 = __loadI64($l8 + 8);
__storeI64($l8 + 248, $t81);
$t82 = __loadI64($l8);
__storeI64($l8 + 240, $t82);
F189::run($l0, ($l8 + 240) & 0xFFFFFFFF);
do {
$t83 = ($l9 < 1);
if ($t83) { break 1; }
F64::run(($l8 + 240) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l18, 1);
$l13 = $l20;
$l14 = $l19;
$l9 = $l15;
continue 1;
}
} while (false);
F48::run(464204333, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(464204333, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
