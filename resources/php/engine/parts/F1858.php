<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1858 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 696, 0);
__storeI64($l2 + 688, 0);
__storeI64($l2 + 680, 0);
F1195::run(($l2 + 656) & 0xFFFFFFFF, $l1, 59);
$l3 = ((($l2 + 272) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t0 = __loadI64($l2 + 664);
$l4 = $t0;
$l5 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === $l4);
if ($t1) { break 2; }
$t2 = __loadI32($l2 + 656);
F65::run(($l2 + 248) & 0xFFFFFFFF, ($t2 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 264);
$l6 = $t3;
__storeI64($l2 + 648, $l6);
$t4 = __loadI64($l2 + 256);
$l7 = $t4;
__storeI64($l2 + 640, $l7);
$t5 = __loadI32($l2 + 252);
__storeI32($l2 + 636, $t5);
$t6 = __loadI32($l2 + 248);
$l1 = $t6;
__storeI32($l2 + 632, $l1);
$l5 = __add64($l5, 1);
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l6, 56)) & 31) : $l7;
$t7 = (((int)(($l9 === 0))) === 0);
if ($t7) { break 1; }
$t8 = ($l6 < 1);
if ($t8) { continue 2; }
F64::run(($l2 + 632) & 0xFFFFFFFF);
continue 2;
} while (false);
$l7 = 0;
$l8 = ($l8) ? (($l2 + 632) & 0xFFFFFFFF) : $l1;
$l1 = $l8;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l9 === $l7);
if ($t9) { break 2; }
do {
$t10 = __loadI328U($l1);
$t11 = ($t10 === 58);
if ($t11) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 2;
} while (false);
break;
}
__storeI64($l2 + 400, $l9);
__storeI32($l2 + 396, 0);
__storeI32($l2 + 392, $l8);
__storeI64($l2 + 408, (($l6 === 0)) ? 0 : -5764607523034234880);
F531::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF, 0, $l7, 1, 872228409);
$t12 = __loadI64($l2 + 240);
__storeI64($l2 + 528, $t12);
$t13 = __loadI64($l2 + 232);
__storeI64($l2 + 520, $t13);
$t14 = __loadI64($l2 + 224);
__storeI64($l2 + 512, $t14);
F65::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 512) & 0xFFFFFFFF);
$t15 = __loadI64($l2 + 216);
$l6 = $t15;
__storeI64($l2 + 504, $l6);
$t16 = __loadI64($l2 + 208);
__storeI64($l2 + 496, $t16);
$t17 = __loadI64($l2 + 200);
__storeI64($l2 + 488, $t17);
F1701::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
__storeI32($l2 + 612, 0);
$t18 = __loadI64($l2 + 192);
$l9 = $t18;
__storeI64($l2 + 624, $l9);
$t19 = __loadI64($l2 + 184);
$l10 = $t19;
__storeI64($l2 + 616, $l10);
$t20 = __loadI32($l2 + 176);
__storeI32($l2 + 608, $t20);
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 372, 0);
$t22 = __loadI64($l2 + 648);
$l6 = $t22;
__storeI64($l2 + 384, (($l6 === 0)) ? 0 : -5764607523034234880);
$t23 = __loadI32($l2 + 632);
$l1 = (int)(($l6 < -6917529027641081856));
__storeI32($l2 + 368, ($l1) ? (($l2 + 632) & 0xFFFFFFFF) : $t23);
$t24 = __loadI64($l2 + 640);
$l6 = ($l1) ? ((__shru64($l6, 56)) & 31) : $t24;
__storeI64($l2 + 376, $l6);
F531::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 368) & 0xFFFFFFFF, __add64($l7, 1), $l6, 1, 872228409);
$t25 = __loadI64($l2 + 168);
__storeI64($l2 + 480, $t25);
$t26 = __loadI64($l2 + 160);
__storeI64($l2 + 472, $t26);
$t27 = __loadI64($l2 + 152);
__storeI64($l2 + 464, $t27);
F65::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 464) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 144);
$l7 = $t28;
$t29 = __loadI64($l2 + 136);
$l6 = $t29;
$t30 = __loadI32($l2 + 132);
$l1 = $t30;
$t31 = __loadI32($l2 + 128);
$l8 = $t31;
do {
$t32 = __loadI64($l2 + 648);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l2 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 600, $l7);
__storeI64($l2 + 592, $l6);
__storeI32($l2 + 588, $l1);
__storeI32($l2 + 584, $l8);
F1701::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 584) & 0xFFFFFFFF);
__storeI32($l2 + 564, 0);
$t34 = __loadI64($l2 + 120);
$l7 = $t34;
__storeI64($l2 + 576, $l7);
$t35 = __loadI64($l2 + 112);
__storeI64($l2 + 568, $t35);
$t36 = __loadI32($l2 + 104);
__storeI32($l2 + 560, $t36);
$t37 = F830::run(($l2 + 560) & 0xFFFFFFFF, 1240680);
$l1 = $t37;
do {
$t38 = ($l7 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 560) & 0xFFFFFFFF);
} while (false);
$t39 = (($l1 & 1) === 0);
if ($t39) { break 3; }
__storeI32($l2 + 348, 0);
$t40 = __loadI64($l2 + 600);
$l7 = $t40;
__storeI64($l2 + 360, (($l7 === 0)) ? 0 : -5764607523034234880);
$t41 = __loadI32($l2 + 584);
$l1 = (int)(($l7 < -6917529027641081856));
__storeI32($l2 + 344, ($l1) ? (($l2 + 584) & 0xFFFFFFFF) : $t41);
$t42 = __loadI64($l2 + 592);
$l7 = ($l1) ? ((__shru64($l7, 56)) & 31) : $t42;
__storeI64($l2 + 352, $l7);
$l6 = __add64($l7, -9);
$t43 = __ltu64($l7, $l6);
if ($t43) { break 6; }
F531::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF, 0, $l6, 1, 872228409);
$t44 = __loadI64($l2 + 96);
__storeI64($l2 + 456, $t44);
$t45 = __loadI64($l2 + 88);
__storeI64($l2 + 448, $t45);
$t46 = __loadI64($l2 + 80);
__storeI64($l2 + 440, $t46);
F65::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
$t47 = __loadI64($l2 + 72);
$l7 = $t47;
__storeI64($l2 + 552, $l7);
$t48 = __loadI64($l2 + 64);
$l6 = $t48;
__storeI64($l2 + 544, $l6);
$t49 = __loadI32($l2 + 60);
__storeI32($l2 + 540, $t49);
$t50 = __loadI32($l2 + 56);
$l1 = $t50;
__storeI32($l2 + 536, $l1);
$t51 = F830::run(($l2 + 536) & 0xFFFFFFFF, 1240344);
$t52 = (($t51 & 1) === 0);
if ($t52) { break 2; }
__storeI32($l2 + 324, 0);
__storeI64($l2 + 336, (($l7 === 0)) ? 0 : -5764607523034234880);
$l8 = (int)(($l7 < -6917529027641081856));
__storeI32($l2 + 320, ($l8) ? (($l2 + 536) & 0xFFFFFFFF) : $l1);
$l7 = ($l8) ? ((__shru64($l7, 56)) & 31) : $l6;
__storeI64($l2 + 328, $l7);
$l6 = __add64($l7, -1);
$t53 = __ltu64($l7, $l6);
if ($t53) { break 7; }
F531::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF, 0, $l6, 1, 872228409);
$t54 = __loadI64($l2 + 48);
__storeI64($l2 + 432, $t54);
$t55 = __loadI64($l2 + 40);
__storeI64($l2 + 424, $t55);
$t56 = __loadI64($l2 + 32);
__storeI64($l2 + 416, $t56);
F65::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
$t57 = __loadI64($l2 + 24);
$l7 = $t57;
$t58 = __loadI64($l2 + 16);
$l6 = $t58;
$t59 = __loadI32($l2 + 12);
$l1 = $t59;
$t60 = __loadI32($l2 + 8);
$l8 = $t60;
do {
$t61 = __loadI64($l2 + 552);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l2 + 536) & 0xFFFFFFFF);
} while (false);
do {
$t63 = __loadI64($l2 + 600);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 600, $l7);
__storeI64($l2 + 592, $l6);
__storeI32($l2 + 588, $l1);
__storeI32($l2 + 584, $l8);
break 3;
} while (false);
$t65 = ($l6 < 1);
if ($t65) { continue 3; }
F64::run(($l2 + 632) & 0xFFFFFFFF);
continue 3;
} while (false);
$t66 = ($l7 < 1);
if ($t66) { break 1; }
F64::run(($l2 + 536) & 0xFFFFFFFF);
} while (false);
do {
do {
$t67 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) === 0);
if ($t67) { break 1; }
$t68 = __loadI64($l2 + 600);
$l7 = $t68;
$t69 = __loadI64($l2 + 592);
$t70 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t69) === 0);
if ($t70) { break 2; }
$t71 = __loadI64($l2 + 600);
__storeI64($l3 + 16, $t71);
$t72 = __loadI64($l2 + 592);
__storeI64($l3 + 8, $t72);
$t73 = __loadI64($l2 + 584);
__storeI64($l3, $t73);
$t74 = __loadI64($l2 + 608);
__storeI64($l2 + 272, $t74);
$t75 = __loadI64($l2 + 616);
__storeI64($l2 + 280, $t75);
$t76 = __loadI64($l2 + 624);
__storeI64($l2 + 288, $t76);
$t77 = F74::run(($l2 + 680) & 0xFFFFFFFF, 48, 872228409);
__copy($__bloodpdfEngineM, $t77, ($l2 + 272) & 0xFFFFFFFF, 48);
continue 3;
} while (false);
do {
$t78 = __loadI64($l2 + 600);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
$t80 = ($l9 < 1);
if ($t80) { continue 2; }
F64::run(($l2 + 608) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t81 = ($l7 < 1);
if ($t81) { break 1; }
F64::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
$t82 = ($l9 < 1);
if ($t82) { continue 1; }
F64::run(($l2 + 608) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t83 = __loadI32($l2 + 656);
$t84 = __loadI64($l2 + 672);
F347::run($t83, $l4, $t84);
$t85 = __loadI64($l2 + 696);
__storeI64($l0 + 16, $t85);
$t86 = __loadI64($l2 + 688);
__storeI64($l0 + 8, $t86);
$t87 = __loadI64($l2 + 680);
__storeI64($l0, $t87);
$__bloodpdfEngineG0 = ($l2 + 704) & 0xFFFFFFFF;
return;
} while (false);
F45::run(436114204, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(436114204, 86);
throw new \RuntimeException('wasm trap: unreachable');
}
}
