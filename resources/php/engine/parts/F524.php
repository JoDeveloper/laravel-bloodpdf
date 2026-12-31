<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F524 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l12 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = F511::run($l0);
$l13 = $t0;
$l14 = 0;
$l15 = 0;
do {
$t1 = __loadI328U($l9 + 1);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = F511::run($l0);
$l15 = $t3;
} while (false);
do {
$t4 = ($l11 !== 0);
if ($t4) { break 1; }
$t5 = __loadI328U($l9 + 2);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
$t7 = F511::run($l0);
$l14 = $t7;
} while (false);
$t8 = __loadI328U($l9);
F535::run($l0, $l13, $l5, $l6, $t8);
do {
do {
do {
do {
do {
$l16 = (int)(($l8 === 0));
$t9 = ($l16 === 0);
if ($t9) { break 1; }
$l17 = 1;
$l18 = 0;
break 2;
} while (false);
F138::run(($l12 + 96) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 3815075513);
__storeI328($l12 + 678, 0);
$t10 = __loadI32($l12 + 96);
$l18 = $t10;
$t11 = __loadI64($l12 + 112);
$l19 = $t11;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l20 === $l8);
if ($t12) { break 2; }
$l21 = ((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l9 = ($l7 + $l21) & 0xFFFFFFFF;
$t13 = __loadI3216U($l9 + 2);
$l22 = $t13;
__storeI3216($l12 + 676, $l22);
$t14 = __loadI3216U($l9);
$l17 = $t14;
__storeI3216($l12 + 674, $l17);
$l23 = __add64($l20, 1);
$t15 = __loadI32($l0 + 416);
$l9 = $t15;
$t16 = __loadI64($l0 + 424);
$l24 = $t16;
$l6 = 0;
$l5 = 0;
$l17 = $l17 & 65535;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l24 === $l6);
if ($t17) { break 2; }
do {
do {
$t18 = __loadI3216U($l9);
$t19 = ($t18 !== $l17);
if ($t19) { break 1; }
$t20 = __loadI3216U((($l9 + 2) & 0xFFFFFFFF));
$t21 = ($t20 === ($l22 & 65535));
if ($t21) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 6) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t22 = __loadI64($l0 + 448);
$t23 = !__ltu64($l6, $t22);
if ($t23) { break 6; }
$t24 = __loadI32($l0 + 440);
$t25 = __loadI32((($t24 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t25;
break 2;
} while (false);
$t26 = F1099::run($l0, ($l12 + 674) & 0xFFFFFFFF);
$l9 = $t26;
F519::run($l0);
$t27 = __loadI32($l0 + 416);
$l5 = $t27;
do {
$t28 = __loadI64($l0 + 424);
$l6 = $t28;
$t29 = __loadI64($l0 + 432);
$l24 = $t29;
$t30 = __ltu64($l6, $l24);
if ($t30) { break 1; }
F68::run(($l12 + 80) & 0xFFFFFFFF, $l5, $l6, $l24, 6, 1169921725);
$t31 = __loadI32($l12 + 80);
$l5 = $t31;
$t32 = __loadI64($l12 + 88);
$l24 = $t32;
__storeI64($l0 + 416, 0);
__storeI64($l0 + 432, $l24);
__storeI32($l0 + 416, $l5);
} while (false);
__storeI64($l0 + 424, __add64($l6, 1));
$l5 = ($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 6))) & 0xFFFFFFFF;
$t33 = __loadI3216U($l12 + 678);
__storeI3216($l5 + 4, $t33);
$t34 = __loadI32($l12 + 674);
__storeI32($l5, $t34);
$t35 = __loadI32($l0 + 440);
$l5 = $t35;
do {
$t36 = __loadI64($l0 + 448);
$l6 = $t36;
$t37 = __loadI64($l0 + 456);
$l24 = $t37;
$t38 = __ltu64($l6, $l24);
if ($t38) { break 1; }
F68::run(($l12 + 64) & 0xFFFFFFFF, $l5, $l6, $l24, 4, 1169921725);
$t39 = __loadI32($l12 + 64);
$l5 = $t39;
$t40 = __loadI64($l12 + 72);
$l24 = $t40;
__storeI64($l0 + 440, 0);
__storeI64($l0 + 456, $l24);
__storeI32($l0 + 440, $l5);
} while (false);
__storeI64($l0 + 448, __add64($l6, 1));
__storeI32((($l5 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
} while (false);
do {
$t41 = __ltu64($l20, $l19);
if ($t41) { break 1; }
F68::run(($l12 + 48) & 0xFFFFFFFF, $l18, $l20, $l19, 4, 3815075513);
$t42 = __loadI32($l12 + 48);
$l18 = $t42;
$t43 = __loadI64($l12 + 56);
$l19 = $t43;
} while (false);
__storeI32((($l18 + $l21) & 0xFFFFFFFF), $l9);
$l20 = $l23;
continue 1;
}
} while (false);
$l17 = (int)(($l19 === 0));
} while (false);
$l22 = ($l0 + 344) & 0xFFFFFFFF;
$l6 = $l1;
F528::run($l22, $l6);
$t44 = __loadI64($l0 + 464);
$l24 = $t44;
$t45 = __loadI64($l0 + 264);
$l20 = __add64($l24, $t45);
$t46 = __ltu64($l20, $l24);
if ($t46) { break 2; }
$t47 = __loadI64($l0 + 352);
$l24 = $t47;
$t48 = !__ltu64($l6, $l24);
if ($t48) { break 3; }
$l9 = ($l0 + 240) & 0xFFFFFFFF;
$t49 = __loadI32($l0 + 344);
$l5 = $t49;
do {
$t50 = __loadI64($l0 + 360);
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
__storeI64($l12 + 680, 0);
__storeI64($l12 + 696, 0);
__storeI64($l12 + 688, $l24);
__storeI32($l12 + 680, $l5);
F529::run(($l12 + 680) & 0xFFFFFFFF, $l24, $l24, 3815075513);
$t52 = __loadI32($l12 + 680);
$l5 = $t52;
__storeI32($l22, $l5);
$t53 = __loadI64($l12 + 688);
__storeI64($l22 + 8, $t53);
$t54 = __loadI64($l12 + 696);
__storeI64($l22 + 16, $t54);
} while (false);
__storeI64((($l5 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
F93::run($l9, $l6);
__storeI64($l12 + 664, 0);
__storeI64($l12 + 656, 30);
__storeI32($l12 + 652, 0);
__storeI32($l12 + 648, 304333);
F89::run($l9, ($l12 + 648) & 0xFFFFFFFF);
$t55 = __loadI6432U($l0 + 476);
F93::run($l9, $t55);
__storeI64($l12 + 640, 0);
__storeI64($l12 + 632, 20);
__storeI32($l12 + 628, 0);
__storeI32($l12 + 624, 306566);
F89::run($l9, ($l12 + 624) & 0xFFFFFFFF);
F94::run($l9, $l3);
F88::run($l9, 32);
F94::run($l9, $l4);
$l6 = $l13;
do {
do {
$t56 = $l15;
if ($t56) { break 1; }
__storeI64($l12 + 544, 0);
__storeI64($l12 + 536, 12);
__storeI32($l12 + 532, 0);
__storeI32($l12 + 528, 304476);
F89::run($l9, ($l12 + 528) & 0xFFFFFFFF);
F93::run($l9, $l6);
__storeI32($l12 + 504, 273414);
$l6 = 4;
$l5 = ($l12 + 504) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l12 + 616, 0);
__storeI64($l12 + 608, 13);
__storeI32($l12 + 604, 0);
__storeI32($l12 + 600, 272942);
F89::run($l9, ($l12 + 600) & 0xFFFFFFFF);
F93::run($l9, $l6);
__storeI64($l12 + 592, 0);
$l6 = 5;
__storeI64($l12 + 584, 5);
__storeI32($l12 + 580, 0);
__storeI32($l12 + 576, 305865);
F89::run($l9, ($l12 + 576) & 0xFFFFFFFF);
F93::run($l9, $l15);
__storeI32($l12 + 552, 272681);
$l5 = ($l12 + 552) & 0xFFFFFFFF;
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l6);
__storeI32($l5 + 4, 0);
F89::run($l9, $l5);
do {
do {
do {
$t57 = $l16;
if ($t57) { break 1; }
__storeI64($l12 + 448, 0);
__storeI64($l12 + 440, 21);
__storeI32($l12 + 436, 0);
__storeI32($l12 + 432, 304295);
F89::run($l9, ($l12 + 432) & 0xFFFFFFFF);
$t58 = __loadI6432U($l0 + 484);
F93::run($l9, $t58);
__storeI64($l12 + 424, 0);
__storeI64($l12 + 416, 14);
__storeI32($l12 + 412, 0);
__storeI32($l12 + 408, 304446);
F89::run($l9, ($l12 + 408) & 0xFFFFFFFF);
$t59 = __loadI6432U($l0 + 488);
F93::run($l9, $t59);
__storeI64($l12 + 400, 0);
__storeI64($l12 + 392, 18);
__storeI32($l12 + 388, 0);
__storeI32($l12 + 384, 278815);
F89::run($l9, ($l12 + 384) & 0xFFFFFFFF);
__storeI64($l12 + 376, 0);
__storeI64($l12 + 368, 4);
__storeI32($l12 + 364, 0);
__storeI32($l12 + 360, 273400);
$l5 = $l18;
$l6 = 0;
break 2;
} while (false);
do {
$t60 = $l17;
if ($t60) { break 1; }
F70::run($l18);
} while (false);
__storeI64($l12 + 496, 0);
__storeI64($l12 + 488, 12);
__storeI32($l12 + 484, 0);
__storeI32($l12 + 480, 304763);
F89::run($l9, ($l12 + 480) & 0xFFFFFFFF);
$t61 = __loadI6432U($l0 + 492);
F93::run($l9, $t61);
__storeI32($l12 + 456, 273414);
$l6 = 4;
$l5 = ($l12 + 456) & 0xFFFFFFFF;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l8 === $l6);
if ($t62) { break 2; }
F89::run($l9, ($l12 + 360) & 0xFFFFFFFF);
F93::run($l9, $l6);
F88::run($l9, 32);
$t63 = __loadI6432U($l5);
F93::run($l9, $t63);
__storeI64($l12 + 352, 0);
__storeI64($l12 + 344, 4);
__storeI32($l12 + 340, 0);
__storeI32($l12 + 336, 273414);
F89::run($l9, ($l12 + 336) & 0xFFFFFFFF);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
do {
$t64 = $l17;
if ($t64) { break 1; }
F70::run($l18);
} while (false);
__storeI32($l12 + 312, 278433);
$l6 = 6;
$l5 = ($l12 + 312) & 0xFFFFFFFF;
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l6);
__storeI32($l5 + 4, 0);
F89::run($l9, $l5);
do {
$t65 = __loadI328U($l0 + 184);
$t66 = (((($t65 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t66) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, 58);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, 278361);
F89::run($l9, ($l12 + 288) & 0xFFFFFFFF);
} while (false);
do {
$t67 = __loadI328U($l0 + 496);
$t68 = ($t67 !== 1);
if ($t68) { break 1; }
__storeI64($l12 + 280, 0);
__storeI64($l12 + 272, 25);
__storeI32($l12 + 268, 0);
__storeI32($l12 + 264, 304489);
F89::run($l9, ($l12 + 264) & 0xFFFFFFFF);
$t69 = __loadI64($l0 + 64);
F93::run($l9, $t69);
$t70 = __loadI64($l0 + 320);
$l6 = $t70;
__storeI64($l0 + 320, 0);
$t71 = __loadI64($l0 + 328);
$l24 = $t71;
__storeI64($l0 + 328, 0);
$t72 = __loadI64($l0 + 336);
$l8 = $t72;
__storeI64($l0 + 336, 0);
__storeI64($l12 + 136, $l8);
__storeI64($l12 + 128, $l24);
__storeI64($l12 + 120, $l6);
$t73 = __loadI32($l0 + 56);
$l5 = $t73;
do {
$t74 = __loadI64($l0 + 64);
$l6 = $t74;
$t75 = __loadI64($l0 + 72);
$l24 = $t75;
$t76 = __ltu64($l6, $l24);
if ($t76) { break 1; }
F68::run(($l12 + 32) & 0xFFFFFFFF, $l5, $l6, $l24, 40, 3815075513);
$t77 = __loadI32($l12 + 32);
$l5 = $t77;
$t78 = __loadI64($l12 + 40);
$l24 = $t78;
__storeI64($l0 + 56, 0);
__storeI64($l0 + 72, $l24);
__storeI32($l0 + 56, $l5);
} while (false);
$l5 = ($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t79 = __loadI64($l12 + 136);
__storeI64($l5 + 16, $t79);
$t80 = __loadI64($l12 + 128);
__storeI64($l5 + 8, $t80);
$t81 = __loadI64($l12 + 120);
__storeI64($l5, $t81);
__storeI328($l5 + 32, 0);
__storeI32($l5 + 28, 0);
__storeI32($l5 + 24, $l1);
__storeI64($l0 + 64, __add64($l6, 1));
} while (false);
do {
do {
$t82 = ($l11 === 0);
if ($t82) { break 1; }
__storeI64($l12 + 256, 0);
__storeI64($l12 + 248, 10);
__storeI32($l12 + 244, 0);
__storeI32($l12 + 240, 272889);
F89::run($l9, ($l12 + 240) & 0xFFFFFFFF);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l11 === $l6);
if ($t83) { break 2; }
do {
$t84 = ($l6 === 0);
if ($t84) { break 1; }
F88::run($l9, 32);
} while (false);
$t85 = __loadI6432U($l10);
F93::run($l9, $t85);
__storeI64($l12 + 232, 0);
__storeI64($l12 + 224, 4);
__storeI32($l12 + 220, 0);
__storeI32($l12 + 216, 273414);
F89::run($l9, ($l12 + 216) & 0xFFFFFFFF);
$l6 = __add64($l6, 1);
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F88::run($l9, 93);
break 2;
} while (false);
$t86 = ($l14 === 0);
if ($t86) { break 1; }
__storeI64($l12 + 208, 0);
__storeI64($l12 + 200, 9);
__storeI32($l12 + 196, 0);
__storeI32($l12 + 192, 304466);
F89::run($l9, ($l12 + 192) & 0xFFFFFFFF);
F93::run($l9, $l14);
__storeI64($l12 + 184, 0);
__storeI64($l12 + 176, 4);
__storeI32($l12 + 172, 0);
__storeI32($l12 + 168, 273414);
F89::run($l9, ($l12 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 160, 0);
__storeI64($l12 + 152, 11);
__storeI32($l12 + 148, 0);
__storeI32($l12 + 144, 306842);
F89::run($l9, ($l12 + 144) & 0xFFFFFFFF);
do {
$t87 = (($l2 & 1) === 0);
if ($t87) { break 1; }
$t88 = __loadI32($l0 + 368);
$l9 = $t88;
do {
$t89 = __loadI64($l0 + 376);
$l6 = $t89;
$t90 = __loadI64($l0 + 384);
$l24 = $t90;
$t91 = __ltu64($l6, $l24);
if ($t91) { break 1; }
F68::run(($l12 + 16) & 0xFFFFFFFF, $l9, $l6, $l24, 4, 3815075513);
$t92 = __loadI32($l12 + 16);
$l9 = $t92;
$t93 = __loadI64($l12 + 24);
$l24 = $t93;
__storeI64($l0 + 368, 0);
__storeI64($l0 + 384, $l24);
__storeI32($l0 + 368, $l9);
} while (false);
__storeI32((($l9 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
__storeI64($l0 + 376, __add64($l6, 1));
$t94 = __loadI32($l0 + 392);
$l9 = $t94;
do {
$t95 = __loadI64($l0 + 400);
$l6 = $t95;
$t96 = __loadI64($l0 + 408);
$l24 = $t96;
$t97 = __ltu64($l6, $l24);
if ($t97) { break 1; }
F68::run($l12, $l9, $l6, $l24, 8, 3815075513);
$t98 = __loadI32($l12);
$l9 = $t98;
$t99 = __loadI64($l12 + 8);
$l24 = $t99;
__storeI64($l0 + 392, 0);
__storeI64($l0 + 408, $l24);
__storeI32($l0 + 392, $l9);
} while (false);
__storeF64((($l9 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
__storeI64($l0 + 400, __add64($l6, 1));
} while (false);
$__bloodpdfEngineG0 = ($l12 + 704) & 0xFFFFFFFF;
$s0 = ($l14 << (32 & 63)) | $l15;
return $s0;
} while (false);
F41::run(584960862, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1907537756, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1907537756, 69);
throw new \RuntimeException('wasm trap: unreachable');
}
}
