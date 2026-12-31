<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1384 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l9 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
do {
$t0 = __loadI64($l1 + 1344);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t3;
} while (false);
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l10, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l11 = ($t6 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
$t7 = F1232::run($l2, $l11);
$l12 = $t7;
$t8 = __loadF64($l11 + 2632);
F1435::run(($l9 + 416) & 0xFFFFFFFF, ($l1 + 1360) & 0xFFFFFFFF, $l3, $l2, $l12, $t8);
do {
$t9 = __loadI328U($l9 + 464);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = __loadI32($l1 + 3048);
$l13 = $t11;
do {
$t12 = __loadI64($l1 + 3056);
$l14 = $t12;
$t13 = __loadI64($l1 + 3064);
$l15 = $t13;
$t14 = __ltu64($l14, $l15);
if ($t14) { break 1; }
F68::run(($l9 + 104) & 0xFFFFFFFF, $l13, $l14, $l15, 24, 2902859115);
$t15 = __loadI32($l9 + 104);
$l13 = $t15;
$t16 = __loadI64($l9 + 112);
$l15 = $t16;
__storeI64($l1 + 3048, 0);
__storeI64($l1 + 3064, $l15);
__storeI32($l1 + 3048, $l13);
} while (false);
$l13 = ($l13 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 65);
__storeI32($l13 + 4, 0);
__storeI32($l13, 264315);
__storeI64($l1 + 3056, __add64($l14, 1));
} while (false);
F148::run(($l9 + 384) & 0xFFFFFFFF, $l11, $l4);
F149::run(($l9 + 352) & 0xFFFFFFFF, $l11);
F150::run(($l9 + 320) & 0xFFFFFFFF, $l11, $l4);
$l16 = 1.0;
do {
$t17 = __loadF64($l9 + 408);
$l17 = $t17;
$t18 = __loadF64($l9 + 392);
$l18 = $t18;
$t19 = __loadF64($l9 + 376);
$l19 = $t19;
$t20 = __loadF64($l9 + 360);
$l20 = $t20;
$l21 = (($l17 + $l18) + $l19) + $l20;
$t21 = __loadF64($l9 + 344);
$t22 = __loadF64($l9 + 328);
$l22 = (($l4 - $l21) - $t21) - $t22;
$t23 = ($l22 < (1.0));
if ($t23) { break 1; }
$l14 = \unpack('q', \pack('e', $l22))[1];
$t24 = __ltu64(9218868437227405312, ($l14 & 9223372036854775807));
if ($t24) { break 1; }
$l16 = (($l22 > (1.0))) ? $l22 : (\unpack('e', \pack('q', ($l14 & 4607182418800017408)))[1]);
} while (false);
do {
do {
$t25 = (($l7 & 255) !== 1);
if ($t25) { break 1; }
$l22 = 0.0;
$l16 = $l8 - $l21;
$t26 = ($l16 < (0.0));
if ($t26) { break 2; }
$t27 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807));
if ($t27) { break 2; }
$l22 = (($l16 > (0.0))) ? $l16 : (0.0);
break 2;
} while (false);
F197::run(($l9 + 88) & 0xFFFFFFFF, ($l11 + 1320) & 0xFFFFFFFF, $l4);
do {
$t28 = __loadI64($l9 + 88);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadI328U((($l11 + 2853) & 0xFFFFFFFF));
$t31 = __loadI64($l9 + 96);
$t32 = F151::run($t30, \unpack('e', \pack('q', $t31))[1], $l18, $l17, $l20, $l19);
$l22 = $t32;
break 2;
} while (false);
$t33 = __loadF64($l9 + 440);
$t34 = F54::run($l16, $t33);
$l22 = $t34;
} while (false);
$t35 = F945::run($l11, $l22, $l4, $l18, $l17, $l20, $l19);
$l19 = $t35;
$l22 = 0.01;
do {
$t36 = __loadF64($l9 + 440);
$l8 = $t36;
$t37 = ($l8 < (0.01));
if ($t37) { break 1; }
$l14 = \unpack('q', \pack('e', $l8))[1];
$t38 = __ltu64(9218868437227405312, ($l14 & 9223372036854775807));
if ($t38) { break 1; }
$l22 = (($l8 > (0.01))) ? $l8 : (\unpack('e', \pack('q', ($l14 & 4576918229304087675)))[1]);
} while (false);
$l16 = 1.0;
do {
$l22 = __fdiv($l19, $l22);
$t39 = ($l22 > (1.0));
if ($t39) { break 1; }
$l14 = \unpack('q', \pack('e', $l22))[1];
$t40 = __ltu64(9218868437227405312, ($l14 & 9223372036854775807));
if ($t40) { break 1; }
$l16 = (($l22 < (1.0))) ? $l22 : (\unpack('e', \pack('q', ($l14 | 4607182418800017408)))[1]);
} while (false);
$l13 = ($l9 + 184) & 0xFFFFFFFF;
$l23 = ($l9 + 152) & 0xFFFFFFFF;
F197::run(($l9 + 72) & 0xFFFFFFFF, ($l11 + 1344) & 0xFFFFFFFF, $l5);
$t41 = __loadF64($l9 + 448);
$l20 = $t41;
$t42 = __loadF64($l9 + 456);
$l22 = $l20 + $t42;
do {
do {
$t43 = __loadI64($l9 + 72);
$t44 = ($t43 !== 1);
if ($t44) { break 1; }
$l24 = $l16 * $l22;
$t45 = __loadI328U((($l11 + 2853) & 0xFFFFFFFF));
$t46 = __loadI64($l9 + 80);
$t47 = __loadF64($l9 + 384);
$l17 = $t47;
$t48 = __loadF64($l9 + 400);
$l25 = $t48;
$t49 = __loadF64($l9 + 352);
$l18 = $t49;
$t50 = __loadF64($l9 + 368);
$l26 = $t50;
$t51 = F1056::run($t45, \unpack('e', \pack('q', $t46))[1], $l17, $l25, $l18, $l26);
$l27 = $t51;
break 2;
} while (false);
$t52 = __loadF64($l9 + 368);
$l26 = $t52;
$t53 = __loadF64($l9 + 352);
$l18 = $t53;
$t54 = __loadF64($l9 + 400);
$l25 = $t54;
$t55 = __loadF64($l9 + 384);
$l17 = $t55;
$l24 = $l16 * $l22;
$l27 = $l24;
} while (false);
$t56 = F1103::run($l11, $l27, $l5, $l17, $l25, $l18, $l26);
$l5 = $t56;
$l21 = $l21 + $l19;
F1204::run($l11, $l4, $l21, $l7, ($l9 + 320) & 0xFFFFFFFF);
$t57 = __loadI64($l9 + 384);
__storeI64($l23, $t57);
$t58 = __loadI64($l9 + 392);
__storeI64($l23 + 8, $t58);
$t59 = __loadI64($l9 + 400);
__storeI64($l23 + 16, $t59);
$t60 = __loadI64($l9 + 408);
__storeI64($l23 + 24, $t60);
$t61 = __loadI64($l9 + 352);
__storeI64($l13, $t61);
$t62 = __loadI64($l9 + 360);
__storeI64($l13 + 8, $t62);
$t63 = __loadI64($l9 + 368);
__storeI64($l13 + 16, $t63);
$t64 = __loadI64($l9 + 376);
__storeI64($l13 + 24, $t64);
$t65 = __loadI64($l9 + 344);
__storeI64($l9 + 144, $t65);
$t66 = __loadI64($l9 + 336);
__storeI64($l9 + 136, $t66);
$t67 = __loadI64($l9 + 328);
__storeI64($l9 + 128, $t67);
$t68 = __loadI64($l9 + 320);
__storeI64($l9 + 120, $t68);
$t69 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l9 + 120) & 0xFFFFFFFF);
$l13 = $t69;
__storeI64($l9 + 224, 0);
__storeI64($l9 + 216, 0);
__storeI64($l9 + 248, 0);
__storeI64($l9 + 256, 0);
__storeI64($l9 + 264, 0);
__storeI32($l9 + 304, $l13);
__storeI32($l9 + 300, $l10);
__storeI32($l9 + 296, 0);
__storeI64($l9 + 272, -4167731427214848790);
__storeI32($l9 + 316, 851968);
__storeI64($l9 + 308, 4294967295);
__storeF64($l9 + 240, ((($l5 + $l17) + $l25) + $l18) + $l26);
__storeF64($l9 + 232, $l21);
__storeI64($l9 + 288, -4167731427214848790);
__storeI64($l9 + 280, 0);
$l4 = (($l5 < $l24)) ? (__fdiv($l5, $l22)) : $l16;
$l16 = ($l5 - ($l22 * $l4)) * (0.5);
$t70 = (((int)(($l4 > (0.0)))) === 0);
if ($t70) { break 2; }
$l28 = ($l11 + 2844) & 0xFFFFFFFF;
$l8 = ($l19 - ($l8 * $l4)) * (0.5);
$l29 = ($l1 + 2808) & 0xFFFFFFFF;
$t71 = F254::run(($l9 + 216) & 0xFFFFFFFF, $l29);
$l30 = $t71;
$t72 = __loadI32($l11 + 2844);
$l31 = $t72;
$t73 = __loadI32($l9 + 416);
$l13 = $t73;
$t74 = __loadI64($l9 + 424);
$l32 = $t74;
$l10 = 0;
$l14 = 0;
$l33 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t75 = ($l32 === $l14);
if ($t75) { break 1; }
$t76 = __loadF64((($l13 + 24) & 0xFFFFFFFF));
$l22 = $l8 + ($l4 * $t76);
$t77 = __loadF64((($l13 + 32) & 0xFFFFFFFF));
$l5 = $l16 + ($l4 * ($t77 + $l20));
do {
$t78 = __loadI328U((($l13 + 64) & 0xFFFFFFFF));
$t79 = ($t78 !== 1);
if ($t79) { break 1; }
$t80 = __loadF64((($l13 + 40) & 0xFFFFFFFF));
$l18 = $t80;
$t81 = __loadF64((($l13 + 56) & 0xFFFFFFFF));
$l19 = $t81;
$t82 = __loadF64((($l13 + 48) & 0xFFFFFFFF));
$l17 = $t82;
$t83 = __loadI32($l28);
$l35 = $t83;
F68::run(($l9 + 24) & 0xFFFFFFFF, 0, 12, 0, 56, 2799636351);
$t84 = __loadI64($l9 + 32);
$l15 = $t84;
$t85 = __loadI32($l9 + 24);
$l23 = $t85;
__storeF64($l23 + 8, $l22);
__storeI328($l23, 0);
__storeI328((($l23 + 672) & 0xFFFFFFFF), 3);
$l17 = $l4 * $l17;
__storeF64((($l23 + 624) & 0xFFFFFFFF), $l22 + ($l17 * (0.02)));
__storeI328((($l23 + 616) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 568) & 0xFFFFFFFF), $l22 + ($l17 * (0.14)));
__storeI328((($l23 + 560) & 0xFFFFFFFF), 1);
$l25 = $l4 * $l19;
$l19 = $l5 + $l25;
__storeF64((($l23 + 520) & 0xFFFFFFFF), $l19);
__storeF64((($l23 + 512) & 0xFFFFFFFF), $l22 + ($l17 * (0.41)));
__storeI328((($l23 + 504) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 464) & 0xFFFFFFFF), $l19);
__storeF64((($l23 + 456) & 0xFFFFFFFF), $l22 + ($l17 * (0.47)));
__storeI328((($l23 + 448) & 0xFFFFFFFF), 1);
$l18 = $l4 * $l18;
$l26 = $l5 + ($l18 * (0.065));
__storeF64((($l23 + 408) & 0xFFFFFFFF), $l26);
__storeF64((($l23 + 400) & 0xFFFFFFFF), $l22 + ($l17 * (0.92)));
__storeI328((($l23 + 392) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 352) & 0xFFFFFFFF), $l26);
$l26 = $l22 + $l17;
__storeF64((($l23 + 344) & 0xFFFFFFFF), $l26);
__storeI328((($l23 + 336) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 296) & 0xFFFFFFFF), $l5);
__storeF64((($l23 + 288) & 0xFFFFFFFF), $l26);
__storeI328((($l23 + 280) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 240) & 0xFFFFFFFF), $l5);
__storeF64((($l23 + 232) & 0xFFFFFFFF), $l22 + ($l17 * (0.87)));
__storeI328((($l23 + 224) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 184) & 0xFFFFFFFF), $l19 + ($l18 * (-0.19)));
__storeF64((($l23 + 176) & 0xFFFFFFFF), $l22 + ($l17 * (0.45)));
__storeI328((($l23 + 168) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 120) & 0xFFFFFFFF), $l22 + ($l17 * (0.22)));
__storeI328((($l23 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l23 + 64) & 0xFFFFFFFF), $l22 + ($l17 * (0.17)));
__storeI328((($l23 + 56) & 0xFFFFFFFF), 1);
$l22 = $l5 + ($l25 * (0.57));
__storeF64((($l23 + 632) & 0xFFFFFFFF), $l22 + ($l18 * (0.12)));
__storeF64((($l23 + 576) & 0xFFFFFFFF), $l22 + ($l18 * (0.05)));
$l5 = $l22 + ($l18 * (-0.03));
__storeF64((($l23 + 128) & 0xFFFFFFFF), $l5);
__storeF64((($l23 + 72) & 0xFFFFFFFF), $l5);
__storeF64($l23 + 16, $l22 + ($l18 * (0.08)));
do {
$t86 = __ltu64($l14, $l33);
if ($t86) { break 1; }
F68::run(($l9 + 8) & 0xFFFFFFFF, $l34, $l14, $l33, 584, 3735265531);
$t87 = __loadI32($l9 + 8);
$l34 = $t87;
$t88 = __loadI64($l9 + 16);
$l33 = $t88;
} while (false);
$l7 = ($l34 + $l10) & 0xFFFFFFFF;
__storeI328($l7, 22);
__storeI64((($l7 + 560) & 0xFFFFFFFF), 4607182418800017408);
__storeI64((($l7 + 552) & 0xFFFFFFFF), 4607182418800017408);
__storeI64((($l7 + 544) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 536) & 0xFFFFFFFF), 4607182418800017408);
__storeI64((($l7 + 512) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 504) & 0xFFFFFFFF), $l15);
__storeI64((($l7 + 496) & 0xFFFFFFFF), 13);
__storeI32((($l7 + 492) & 0xFFFFFFFF), 0);
__storeI32((($l7 + 488) & 0xFFFFFFFF), $l23);
__storeI328((($l7 + 408) & 0xFFFFFFFF), 0);
__storeI328((($l7 + 328) & 0xFFFFFFFF), 0);
__storeI328((($l7 + 168) & 0xFFFFFFFF), 0);
__storeI328((($l7 + 8) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 520) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 528) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 573) & 0xFFFFFFFF), 0);
__storeI32((($l7 + 569) & 0xFFFFFFFF), $l35);
__storeI328((($l7 + 568) & 0xFFFFFFFF), 1);
__storeI328((($l7 + 581) & 0xFFFFFFFF), 0);
break 6;
} while (false);
$t89 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l15 = $t89;
$t90 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$t91 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t90) === 0);
if ($t91) { break 2; }
$t92 = __loadF64((($l13 + 40) & 0xFFFFFFFF));
F1205::run(($l9 + 496) & 0xFFFFFFFF, $l2, $l12, $l13, $l4 * $t92, $l28, $l22, $l5, 0.0, 0.0, 0);
$t93 = !__ltu64($l14, $l33);
if ($t93) { break 3; }
break 4;
} while (false);
do {
$t94 = __loadI64($l1 + 2816);
$l14 = $t94;
$t95 = !__ltu64($l30, $l14);
if ($t95) { break 1; }
$t96 = __loadI32($l1 + 2808);
$l13 = $t96;
do {
$t97 = __loadI64($l1 + 2824);
$t98 = ($t97 !== 0);
if ($t98) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 488, 0);
__storeI64($l9 + 480, $l14);
__storeI32($l9 + 472, $l13);
F255::run(($l9 + 472) & 0xFFFFFFFF, $l14, $l14, 2902859115);
$t99 = __loadI32($l9 + 472);
$l13 = $t99;
__storeI32($l29, $l13);
$t100 = __loadI64($l9 + 480);
__storeI64($l29 + 8, $t100);
$t101 = __loadI64($l9 + 488);
__storeI64($l29 + 16, $t101);
} while (false);
$l13 = ($l13 + (__mul32((($l30 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t102 = __loadI32($l13 + 240);
$t103 = __loadI64($l13 + 248);
$t104 = __loadI64($l13 + 256);
F420::run($t102, $t103, $t104);
__storeI64($l13 + 256, $l33);
__storeI64($l13 + 248, $l32);
__storeI32($l13 + 244, 0);
__storeI32($l13 + 240, $l34);
$t105 = __loadF64($l9 + 448);
$l20 = $t105;
$t106 = __loadF64($l9 + 456);
$l22 = $l20 + $t106;
$t107 = __loadF64($l9 + 384);
$l17 = $t107;
$t108 = __loadF64($l9 + 352);
$l18 = $t108;
break 8;
} while (false);
F41::run(1451429557, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t109 = __loadF64((($l13 + 40) & 0xFFFFFFFF));
$l17 = $l4 * $t109;
$t110 = __loadF64((($l13 + 56) & 0xFFFFFFFF));
$l18 = $l5 + ($l4 * $t110);
$t111 = __loadF64((($l13 + 48) & 0xFFFFFFFF));
$l19 = $l22 + ($l4 * $t111);
do {
$t112 = __ltu64($l14, $l33);
if ($t112) { break 1; }
F68::run(($l9 + 40) & 0xFFFFFFFF, $l34, $l14, $l33, 584, 3735265531);
$t113 = __loadI32($l9 + 40);
$l34 = $t113;
$t114 = __loadI64($l9 + 48);
$l33 = $t114;
} while (false);
$l23 = ($l34 + $l10) & 0xFFFFFFFF;
__storeI328($l23, 20);
__storeI328((($l23 + 56) & 0xFFFFFFFF), 2);
__storeF64((($l23 + 48) & 0xFFFFFFFF), $l17);
__storeF64((($l23 + 32) & 0xFFFFFFFF), $l18);
__storeF64((($l23 + 24) & 0xFFFFFFFF), $l19);
__storeF64((($l23 + 16) & 0xFFFFFFFF), $l5);
__storeF64((($l23 + 8) & 0xFFFFFFFF), $l22);
__storeI32((($l23 + 40) & 0xFFFFFFFF), $l31);
break 3;
} while (false);
F68::run(($l9 + 56) & 0xFFFFFFFF, $l34, $l14, $l33, 584, 3735265531);
$t115 = __loadI32($l9 + 56);
$l34 = $t115;
$t116 = __loadI64($l9 + 64);
$l33 = $t116;
} while (false);
$l23 = ($l34 + $l10) & 0xFFFFFFFF;
__storeI328($l23, 23);
__copy($__bloodpdfEngineM, ($l23 + 8) & 0xFFFFFFFF, ($l9 + 496) & 0xFFFFFFFF, 240);
} while (false);
$l14 = __add64($l14, 1);
$l13 = ($l13 + 72) & 0xFFFFFFFF;
$l10 = ($l10 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1451429557, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F959::run($l1, ($l9 + 216) & 0xFFFFFFFF, $l3, $l6);
$t117 = __loadF64($l11 + 2632);
$t118 = F54::run($l22, ($t117 * (0.258)) + $l20);
$l22 = $t118;
$t119 = __loadI32($l9 + 416);
$t120 = __loadI64($l9 + 424);
$t121 = __loadI64($l9 + 432);
F1436::run($t119, $t120, $t121);
__copy($__bloodpdfEngineM, $l0, ($l9 + 216) & 0xFFFFFFFF, 104);
__storeF64($l0 + 104, ($l16 + ($l18 + $l17)) + ($l4 * $l22));
$__bloodpdfEngineG0 = ($l9 + 736) & 0xFFFFFFFF;
}
}
