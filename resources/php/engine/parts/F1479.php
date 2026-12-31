<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1479 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = __loadI328U($l1 + 552);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 553);
$l9 = $t2;
$t3 = ($l9 < 16777216);
if ($t3) { break 1; }
$t4 = __loadI32($l0);
$l10 = $t4;
$t5 = __loadF64($l1 + 472);
$l11 = $t5;
$t6 = __loadF64($l1 + 464);
$l12 = $t6;
do {
$t7 = __loadI64($l0 + 8);
$l13 = $t7;
$t8 = __loadI64($l0 + 16);
$l14 = $t8;
$t9 = __ltu64($l13, $l14);
if ($t9) { break 1; }
F68::run(($l8 + 80) & 0xFFFFFFFF, $l10, $l13, $l14, 584, 588514075);
$t10 = __loadI32($l8 + 80);
$l10 = $t10;
$t11 = __loadI64($l8 + 88);
$l14 = $t11;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l10);
} while (false);
__storeI64($l0 + 8, __add64($l13, 1));
$l10 = ($l10 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l10 + 80, -4647714812233515008);
__storeI64($l10 + 72, -4647714812233515008);
__storeI328($l10, 15);
__storeI64($l10 + 40, 0);
__storeF64($l10 + 32, $l11);
__storeF64($l10 + 24, $l12);
__storeI64($l10 + 48, 0);
__storeI64($l10 + 56, 0);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 88, 0);
__storeI64($l10 + 96, 0);
__storeI32($l10 + 104, $l9);
__storeI64((($l10 + 8) & 0xFFFFFFFF), 0);
__storeI64((($l10 + 16) & 0xFFFFFFFF), 0);
} while (false);
do {
$t12 = __loadI328U($l1 + 892);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = __loadF64($l1 + 832);
__storeF64($l8 + 568, $t14);
$t15 = __loadF64($l1 + 824);
__storeF64($l8 + 560, $t15);
$t16 = __loadF64($l1 + 816);
__storeF64($l8 + 552, $t16);
$t17 = __loadF64($l1 + 808);
__storeF64($l8 + 544, $t17);
do {
$t18 = ($l3 === 4294967295);
if ($t18) { break 1; }
$t19 = __loadI64($l5 + 264);
$t20 = !__ltu64($l3, $t19);
if ($t20) { break 1; }
do {
$t21 = __loadI32($l5 + 256);
$l3 = ($t21 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
$t22 = __loadI328U((($l3 + 2843) & 0xFFFFFFFF));
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = __loadI64($l8 + 568);
__storeI64($l8 + 216, $t24);
$t25 = __loadI64($l8 + 560);
__storeI64($l8 + 208, $t25);
$t26 = __loadI64($l8 + 552);
__storeI64($l8 + 200, $t26);
$t27 = __loadI64($l8 + 544);
__storeI64($l8 + 192, $t27);
$t28 = __loadI32($l0);
$l10 = $t28;
$t29 = __loadI32($l3 + 2840);
$l2 = $t29;
do {
$t30 = __loadI64($l0 + 8);
$l13 = $t30;
$t31 = __loadI64($l0 + 16);
$l14 = $t31;
$t32 = __ltu64($l13, $l14);
if ($t32) { break 1; }
F68::run(($l8 + 64) & 0xFFFFFFFF, $l10, $l13, $l14, 584, 588514075);
$t33 = __loadI32($l8 + 64);
$l10 = $t33;
$t34 = __loadI64($l8 + 72);
$l14 = $t34;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l10);
} while (false);
$l10 = ($l10 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l10, 15);
__copy($__bloodpdfEngineM, ($l10 + 1) & 0xFFFFFFFF, ($l8 + 185) & 0xFFFFFFFF, 39);
__storeI64($l10 + 80, -4647714812233515008);
__storeI64($l10 + 72, -4647714812233515008);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 56, 0);
__storeI64($l10 + 48, 0);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 88, 0);
__storeI64($l10 + 96, 0);
__storeI32($l10 + 104, $l2);
__storeI64($l0 + 8, __add64($l13, 1));
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 416) & 0xFFFFFFFF, 0, 96);
__storeI64($l8 + 392, -4647714812233515008);
__storeI64($l8 + 384, -4647714812233515008);
__storeI64($l8 + 328, -4647714812233515008);
__storeI64($l8 + 320, -4647714812233515008);
__storeI64($l8 + 376, 0);
__storeI64($l8 + 368, 0);
__storeI64($l8 + 360, 0);
__storeI64($l8 + 352, 0);
__storeI64($l8 + 400, 0);
__storeI64($l8 + 408, 0);
__storeI64($l8 + 288, 0);
__storeI64($l8 + 296, 0);
__storeI64($l8 + 304, 0);
__storeI64($l8 + 312, 0);
__storeI64($l8 + 336, 0);
__storeI64($l8 + 344, 0);
F1254::run($l0, $l3, $l4, $l6, $l7, ($l8 + 544) & 0xFFFFFFFF, ($l8 + 416) & 0xFFFFFFFF, ($l8 + 352) & 0xFFFFFFFF, ($l8 + 544) & 0xFFFFFFFF, ($l8 + 288) & 0xFFFFFFFF, 1);
break 2;
} while (false);
$t35 = __loadI328U($l2 + 3);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$t37 = __loadI64($l8 + 568);
__storeI64($l8 + 177, $t37);
$t38 = __loadI64($l8 + 560);
__storeI64($l8 + 169, $t38);
$t39 = __loadI64($l8 + 552);
__storeI64($l8 + 161, $t39);
$t40 = __loadI64($l8 + 544);
__storeI64($l8 + 153, $t40);
$t41 = __loadI32($l0);
$l10 = $t41;
$t42 = __loadI32($l2);
$l3 = $t42;
do {
$t43 = __loadI64($l0 + 8);
$l7 = $t43;
$t44 = __loadI64($l0 + 16);
$l13 = $t44;
$t45 = __ltu64($l7, $l13);
if ($t45) { break 1; }
F68::run(($l8 + 48) & 0xFFFFFFFF, $l10, $l7, $l13, 584, 588514075);
$t46 = __loadI32($l8 + 48);
$l10 = $t46;
$t47 = __loadI64($l8 + 56);
$l13 = $t47;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l13);
__storeI32($l0, $l10);
} while (false);
$l10 = ($l10 + (__mul32((($l7 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l10, 15);
__copy($__bloodpdfEngineM, ($l10 + 1) & 0xFFFFFFFF, ($l8 + 146) & 0xFFFFFFFF, 39);
__storeI64($l10 + 80, -4647714812233515008);
__storeI64($l10 + 72, -4647714812233515008);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 56, 0);
__storeI64($l10 + 48, 0);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 88, 0);
__storeI64($l10 + 96, 0);
__storeI32($l10 + 104, $l3);
__storeI64($l0 + 8, __add64($l7, 1));
} while (false);
$t48 = __loadI328U($l1 + 428);
$l3 = $t48;
$t49 = __loadF64($l1 + 416);
$l12 = $t49;
$t50 = __loadI328U($l1 + 412);
$l10 = $t50;
$t51 = __loadF64($l1 + 400);
$l11 = $t51;
do {
do {
$t52 = __loadF64($l1 + 368);
$t53 = __loadI328U($l1 + 380);
$t54 = F773::run($t52, $t53);
$t55 = ($t54 > (0.0));
if ($t55) { break 1; }
$t56 = __loadF64($l1 + 384);
$t57 = __loadI328U($l1 + 396);
$t58 = F773::run($t56, $t57);
$t59 = ($t58 > (0.0));
if ($t59) { break 1; }
$t60 = F773::run($l11, $l10);
$t61 = ($t60 > (0.0));
if ($t61) { break 1; }
$t62 = F773::run($l12, $l3);
$t63 = (((int)(($t62 > (0.0)))) === 0);
if ($t63) { break 2; }
} while (false);
$l15 = 1.0;
$l11 = 1.0;
do {
$t64 = __loadF64($l1 + 464);
$t65 = __loadF64($l1 + 504);
$l16 = $t65;
$t66 = __loadF64($l1 + 488);
$l12 = ($t64 - $l16) - $t66;
$t67 = ($l12 < (1.0));
if ($t67) { break 1; }
$l11 = 1.0;
$l7 = \unpack('q', \pack('e', $l12))[1];
$t68 = __ltu64(9218868437227405312, ($l7 & 9223372036854775807));
if ($t68) { break 1; }
$l11 = (($l12 > (1.0))) ? $l12 : (\unpack('e', \pack('q', ($l7 & 4607182418800017408)))[1]);
} while (false);
$l10 = ($l1 + 416) & 0xFFFFFFFF;
$l3 = ($l1 + 400) & 0xFFFFFFFF;
$l2 = ($l1 + 384) & 0xFFFFFFFF;
$l5 = ($l1 + 368) & 0xFFFFFFFF;
do {
$t69 = __loadF64($l1 + 472);
$t70 = __loadF64($l1 + 480);
$l17 = $t70;
$t71 = __loadF64($l1 + 496);
$l12 = ($t69 - $l17) - $t71;
$t72 = ($l12 < (1.0));
if ($t72) { break 1; }
$l7 = \unpack('q', \pack('e', $l12))[1];
$t73 = __ltu64(9218868437227405312, ($l7 & 9223372036854775807));
if ($t73) { break 1; }
$l15 = (($l12 > (1.0))) ? $l12 : (\unpack('e', \pack('q', ($l7 & 4607182418800017408)))[1]);
} while (false);
__storeI64($l8 + 264, -4647714812233515008);
__storeI64($l8 + 256, -4647714812233515008);
__storeF64($l8 + 536, $l15);
__storeF64($l8 + 528, $l11);
__storeF64($l8 + 520, $l17);
__storeF64($l8 + 512, $l16);
__storeI64($l8 + 224, 0);
__storeI64($l8 + 232, 0);
__storeI64($l8 + 240, 0);
__storeI64($l8 + 248, 0);
__storeI64($l8 + 272, 0);
__storeI64($l8 + 280, 0);
F1480::run($l0, ($l8 + 512) & 0xFFFFFFFF, ($l8 + 224) & 0xFFFFFFFF, $l5, $l2, $l3, $l10);
} while (false);
$t74 = __loadI32($l0);
$l10 = $t74;
do {
$t75 = __loadI64($l0 + 8);
$l7 = $t75;
$t76 = __loadI64($l0 + 16);
$l13 = $t76;
$t77 = __ltu64($l7, $l13);
if ($t77) { break 1; }
F68::run(($l8 + 32) & 0xFFFFFFFF, $l10, $l7, $l13, 584, 588514075);
$t78 = __loadI32($l8 + 32);
$l10 = $t78;
$t79 = __loadI64($l8 + 40);
$l13 = $t79;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l13);
__storeI32($l0, $l10);
} while (false);
__storeI328((($l10 + (__mul32((($l7 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
__storeI64($l8 + 112, 0);
__storeI64($l8 + 120, 0);
__storeI64($l8 + 128, 0);
__storeI64($l8 + 136, 0);
__storeI64($l8 + 96, 0);
__storeI64($l8 + 104, 0);
$t80 = __loadF64($l1 + 832);
$l11 = $t80;
$t81 = __loadF64($l1 + 824);
$l16 = $t81;
$t82 = __loadF64($l1 + 816);
$l12 = $t82;
$t83 = __loadF64($l1 + 808);
$l15 = $t83;
do {
$l14 = __add64($l7, 1);
$t84 = __ltu64($l14, $l13);
if ($t84) { break 1; }
F68::run(($l8 + 16) & 0xFFFFFFFF, $l10, $l14, $l13, 584, 588514075);
$t85 = __loadI32($l8 + 16);
$l10 = $t85;
$t86 = __loadI64($l8 + 24);
$l13 = $t86;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l13);
__storeI32($l0, $l10);
} while (false);
$l10 = ($l10 + (__mul32((($l14 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l10 + 32, $l11);
__storeF64($l10 + 24, $l16);
__storeF64($l10 + 16, $l12);
__storeF64($l10 + 8, $l15);
__storeI328($l10, 12);
$t87 = __loadI64($l8 + 120);
__storeI64($l10 + 48, $t87);
$t88 = __loadI64($l8 + 112);
__storeI64($l10 + 40, $t88);
$t89 = __loadI64($l8 + 136);
$l13 = $t89;
$t90 = __loadI64($l8 + 128);
$l14 = $t90;
__storeI64($l10 + 80, -4647714812233515008);
__storeI64($l10 + 72, -4647714812233515008);
__storeI64($l10 + 56, $l14);
__storeI64($l10 + 64, $l13);
$t91 = __loadI64($l8 + 96);
__storeI64($l10 + 88, $t91);
$t92 = __loadI64($l8 + 104);
__storeI64($l10 + 96, $t92);
$l13 = __add64($l7, 2);
__storeI64($l0 + 8, $l13);
do {
$t93 = __loadF64($l1 + 848);
$l11 = $t93;
$t94 = ($l11 == (1.0));
if ($t94) { break 1; }
$l16 = (1.0) - $l11;
$l12 = $l16 * $l12;
$l15 = $l15 * $l16;
$t95 = __loadI32($l0);
$l1 = $t95;
do {
$t96 = __loadI64($l0 + 16);
$l14 = $t96;
$t97 = __ltu64($l13, $l14);
if ($t97) { break 1; }
F68::run($l8, $l1, $l13, $l14, 584, 588514075);
$t98 = __loadI32($l8);
$l1 = $t98;
$t99 = __loadI64($l8 + 8);
$l14 = $t99;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l1);
} while (false);
__storeI64($l0 + 8, __add64($l7, 3));
$l1 = ($l1 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l1 + 16, 0);
__storeF64($l1 + 8, $l11);
__storeI328($l1, 11);
__storeI64($l1 + 24, 0);
__storeF64($l1 + 48, $l12);
__storeF64($l1 + 40, $l15);
__storeF64($l1 + 32, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 576) & 0xFFFFFFFF;
}
}
