<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1787 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 248) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 264);
__storeI64($l4 + 856, $t0);
$t1 = __loadI64($l4 + 256);
__storeI64($l4 + 848, $t1);
$t2 = __loadI64($l4 + 248);
__storeI64($l4 + 840, $t2);
F60::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF);
__storeI64($l4 + 600, 0);
__storeI64($l4 + 592, 26);
__storeI32($l4 + 588, 0);
__storeI32($l4 + 584, 302413);
$t3 = __loadI64($l4 + 240);
$l5 = $t3;
__storeI64($l4 + 832, $l5);
$t4 = __loadI64($l4 + 232);
__storeI64($l4 + 824, $t4);
$t5 = __loadI64($l4 + 224);
__storeI64($l4 + 816, $t5);
$t6 = F210::run(($l4 + 816) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF);
$l1 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F61::run(($l4 + 816) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = $l1 & 1;
$t8 = $l6;
if ($t8) { break 1; }
__storeI64($l4 + 552, 0);
__storeI64($l4 + 544, 16);
__storeI32($l4 + 540, 0);
__storeI32($l4 + 536, 302423);
F1791::run(($l4 + 784) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
$t9 = __loadI64($l4 + 856);
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 576, 0);
__storeI64($l4 + 568, 26);
__storeI32($l4 + 564, 0);
__storeI32($l4 + 560, 302413);
F1791::run(($l4 + 784) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF, ($l4 + 560) & 0xFFFFFFFF);
$t11 = __loadI64($l4 + 856);
$t12 = ($t11 < 1);
if ($t12) { break 2; }
} while (false);
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$t13 = __loadI328U($l4 + 784);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l4 + 808);
__storeI64($l4 + 776, $t15);
$t16 = __loadI64($l4 + 800);
__storeI64($l4 + 768, $t16);
$t17 = __loadI64($l4 + 792);
__storeI64($l4 + 760, $t17);
F687::run(($l4 + 736) & 0xFFFFFFFF, ($l4 + 760) & 0xFFFFFFFF, 44);
do {
$t18 = __loadI64($l4 + 776);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 760) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI32($l4 + 736);
$l7 = $t20;
do {
$t21 = __loadI64($l4 + 744);
$l8 = $t21;
$t22 = __ltu64(1, $l8);
if ($t22) { break 1; }
$t23 = __loadI64($l4 + 752);
F69::run($l7, $l8, $t23);
break 2;
} while (false);
F59::run(($l4 + 200) & 0xFFFFFFFF, $l7);
$t24 = __loadI64($l4 + 216);
$l5 = $t24;
__storeI64($l4 + 528, $l5);
$t25 = __loadI64($l4 + 208);
__storeI64($l4 + 520, $t25);
$t26 = __loadI64($l4 + 200);
__storeI64($l4 + 512, $t26);
F60::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 512) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 192);
$l9 = $t27;
$t28 = __loadI64($l4 + 184);
$l10 = $t28;
$t29 = __loadI32($l4 + 180);
$l1 = $t29;
$t30 = __loadI32($l4 + 176);
$l11 = $t30;
do {
$t31 = ($l5 < 1);
if ($t31) { break 1; }
F61::run(($l4 + 512) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 728, $l9);
__storeI64($l4 + 720, $l10);
__storeI32($l4 + 716, $l1);
__storeI32($l4 + 712, $l11);
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, 3);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, 304948);
do {
do {
do {
do {
do {
$t32 = F165::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 488) & 0xFFFFFFFF);
$t33 = $t32 & 1;
if ($t33) { break 1; }
__storeI64($l4 + 472, 4);
__storeI32($l4 + 468, 0);
__storeI32($l4 + 464, 304947);
__storeI64($l4 + 480, 0);
F1507::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
$t34 = __loadI64($l4 + 728);
$l10 = $t34;
$l12 = (__shru64($l10, 56)) & 31;
$t35 = __loadI64($l4 + 720);
$l13 = $t35;
$t36 = __loadI64($l4 + 160);
$t37 = ($t36 !== 0);
if ($t37) { break 2; }
$t38 = __loadI64($l4 + 168);
$l9 = $t38;
break 3;
} while (false);
F64::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF);
$t39 = __loadI64($l4 + 696);
$l9 = $t39;
$t40 = __ltu64($l9, 2);
if ($t40) { break 3; }
__storeI64($l4 + 680, 0);
__storeI64($l4 + 672, 0);
__storeI64($l4 + 664, 0);
__storeI64($l4 + 656, 0);
$t41 = __loadI32($l4 + 688);
$l11 = $t41;
$l1 = ($l11 + 48) & 0xFFFFFFFF;
$l5 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l9 === $l5);
if ($t42) { break 2; }
do {
$t43 = !__ltu64(2, $l5);
if ($t43) { break 1; }
F88::run(($l4 + 656) & 0xFFFFFFFF, 32);
} while (false);
$l5 = __add64($l5, 1);
F89::run(($l4 + 656) & 0xFFFFFFFF, $l1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t44 = __loadI64($l4 + 704);
F69::run($l11, $l9, $t44);
F120::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
$t45 = __loadI32($l4 + 96);
$t46 = __loadI64($l4 + 104);
F598::run(($l4 + 72) & 0xFFFFFFFF, $t45, $t46);
$t47 = __loadI64($l4 + 88);
$l9 = $t47;
$t48 = __loadI64($l4 + 80);
$l10 = $t48;
$t49 = __loadI32($l4 + 76);
$l1 = $t49;
$t50 = __loadI32($l4 + 72);
$l11 = $t50;
F118::run(($l4 + 656) & 0xFFFFFFFF);
$l5 = 1;
do {
$t51 = __loadI64($l4 + 728);
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F61::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 728, $l9);
__storeI64($l4 + 720, $l10);
__storeI32($l4 + 716, $l1);
__storeI32($l4 + 712, $l11);
break 4;
} while (false);
$l9 = (($l10 < -6917529027641081856)) ? $l12 : $l13;
} while (false);
$l5 = 0;
$t53 = !__ltu64($l9, ((($l10 < -6917529027641081856)) ? $l12 : $l13));
if ($t53) { break 2; }
F78::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, 0, $l9);
$t54 = __loadI64($l4 + 152);
$l5 = $t54;
__storeI64($l4 + 456, $l5);
$t55 = __loadI64($l4 + 144);
__storeI64($l4 + 448, $t55);
$t56 = __loadI64($l4 + 136);
__storeI64($l4 + 440, $t56);
F59::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t57 = __loadI64($l4 + 128);
$l9 = $t57;
$t58 = __loadI64($l4 + 120);
$l10 = $t58;
$t59 = __loadI32($l4 + 116);
$l1 = $t59;
$t60 = __loadI32($l4 + 112);
$l11 = $t60;
do {
$t61 = ($l5 < 1);
if ($t61) { break 1; }
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
do {
$t62 = __loadI64($l4 + 728);
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F61::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 728, $l9);
__storeI64($l4 + 720, $l10);
__storeI32($l4 + 716, $l1);
__storeI32($l4 + 712, $l11);
$l5 = 0;
break 2;
} while (false);
$t64 = __loadI32($l4 + 688);
$t65 = __loadI64($l4 + 704);
F69::run($t64, $l9, $t65);
$l5 = 1;
} while (false);
__storeI64($l4 + 432, 0);
__storeI64($l4 + 424, 3);
__storeI32($l4 + 420, 0);
__storeI32($l4 + 416, 304918);
do {
do {
do {
$t66 = F165::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 416) & 0xFFFFFFFF);
$t67 = $t66 & 1;
if ($t67) { break 1; }
__storeI64($l4 + 360, 0);
__storeI64($l4 + 352, 3);
__storeI32($l4 + 348, 0);
__storeI32($l4 + 344, 269547);
do {
$t68 = F76::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
$t69 = $t68 & 1;
if ($t69) { break 1; }
__storeI64($l4 + 336, 0);
__storeI64($l4 + 328, 3);
__storeI32($l4 + 324, 0);
__storeI32($l4 + 320, 272196);
$t70 = F76::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
$t71 = $t70 & 1;
if ($t71) { break 1; }
__storeI64($l4 + 312, 0);
__storeI64($l4 + 304, 4);
__storeI32($l4 + 300, 0);
__storeI32($l4 + 296, 267115);
$t72 = F76::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF);
$t73 = $t72 & 1;
if ($t73) { break 1; }
__storeI64($l4 + 288, 0);
__storeI64($l4 + 280, 4);
$l1 = 0;
__storeI32($l4 + 276, 0);
__storeI32($l4 + 272, 272195);
$t74 = F76::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
$t75 = (($t74 & 1) === 0);
if ($t75) { break 3; }
} while (false);
F81::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF);
$t76 = __loadI64($l4 + 64);
$l9 = $t76;
$t77 = __loadI64($l4 + 56);
$l10 = $t77;
do {
$t78 = __loadI64($l4 + 728);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F61::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l10 === 1));
$l14 = ($l1) ? (\unpack('e', \pack('q', $l9))[1]) : (180.0);
$l5 = ($l1) ? 1 : $l5;
$l1 = 0;
break 3;
} while (false);
$t80 = __loadI64($l4 + 728);
$l5 = $t80;
$t81 = __loadI64($l4 + 720);
F78::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, 3, (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t81);
$t82 = __loadI64($l4 + 48);
$l5 = $t82;
__storeI64($l4 + 408, $l5);
$t83 = __loadI64($l4 + 40);
__storeI64($l4 + 400, $t83);
$t84 = __loadI64($l4 + 32);
__storeI64($l4 + 392, $t84);
do {
$t85 = __loadI64($l4 + 728);
$t86 = ($t85 < 1);
if ($t86) { break 1; }
F61::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
F59::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF);
$t87 = __loadI64($l4 + 24);
$l9 = $t87;
__storeI64($l4 + 648, $l9);
$t88 = __loadI64($l4 + 16);
__storeI64($l4 + 640, $t88);
$t89 = __loadI64($l4 + 8);
__storeI64($l4 + 632, $t89);
do {
$t90 = ($l5 < 1);
if ($t90) { break 1; }
F61::run(($l4 + 392) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 384, 0);
__storeI64($l4 + 376, 111);
$l1 = 0;
__storeI32($l4 + 372, 0);
__storeI32($l4 + 368, 285863);
$l5 = 1;
$t91 = F58::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF);
$l11 = $t91;
do {
$t92 = ($l9 < 1);
if ($t92) { break 1; }
F61::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
$l14 = 180.0;
$t93 = ($l11 >= 12);
if ($t93) { break 2; }
$t94 = __loadF64((($l11 << (3 & 31)) & 0xFFFFFFFF) + 387208);
$l14 = $t94;
$t95 = __loadI328U($l11 + 387190);
$l1 = $t95;
break 2;
} while (false);
$l14 = 180.0;
$t96 = __loadI64($l4 + 728);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F61::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
F1792::run(($l4 + 608) & 0xFFFFFFFF, $l7, $l8, $l5, $l2, $l3);
$t98 = __loadI64($l4 + 752);
F69::run($l7, $l8, $t98);
do {
$t99 = __loadI64($l4 + 616);
$t100 = __ltu64(1, $t99);
if ($t100) { break 1; }
$l1 = 0;
$t101 = __loadI64($l4 + 624);
$t102 = ($t101 === 0);
if ($t102) { break 2; }
$t103 = __loadI6432U($l4 + 608);
F70::run($t103);
break 2;
} while (false);
__storeF64($l0 + 32, $l14);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$t104 = __loadI64($l4 + 608);
__storeI64($l7, $t104);
$t105 = __loadI64($l4 + 616);
__storeI64($l7 + 8, $t105);
$t106 = __loadI64($l4 + 624);
__storeI64($l7 + 16, $t106);
__storeI328($l0 + 74, $l1);
__storeI328($l0 + 72, $l6);
__storeI328($l0 + 73, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, 4607182418800017408);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 864) & 0xFFFFFFFF;
}
}
