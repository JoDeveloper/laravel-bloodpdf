<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1789 {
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
$l10 = 0.0;
$l11 = 0.0;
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
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 184) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 200);
__storeI64($l4 + 600, $t0);
$t1 = __loadI64($l4 + 192);
__storeI64($l4 + 592, $t1);
$t2 = __loadI64($l4 + 184);
__storeI64($l4 + 584, $t2);
F60::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF);
__storeI64($l4 + 296, 0);
__storeI64($l4 + 288, 25);
__storeI32($l4 + 284, 0);
__storeI32($l4 + 280, 302467);
$t3 = __loadI64($l4 + 176);
$l5 = $t3;
__storeI64($l4 + 576, $l5);
$t4 = __loadI64($l4 + 168);
__storeI64($l4 + 568, $t4);
$t5 = __loadI64($l4 + 160);
__storeI64($l4 + 560, $t5);
$t6 = F210::run(($l4 + 560) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF);
$l1 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F61::run(($l4 + 560) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = $l1 & 1;
$t8 = $l6;
if ($t8) { break 1; }
__storeI64($l4 + 248, 0);
__storeI64($l4 + 240, 15);
__storeI32($l4 + 236, 0);
__storeI32($l4 + 232, 302477);
F1791::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF, ($l4 + 232) & 0xFFFFFFFF);
$t9 = __loadI64($l4 + 600);
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 272, 0);
__storeI64($l4 + 264, 25);
__storeI32($l4 + 260, 0);
__storeI32($l4 + 256, 302467);
F1791::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF, ($l4 + 256) & 0xFFFFFFFF);
$t11 = __loadI64($l4 + 600);
$t12 = ($t11 < 1);
if ($t12) { break 2; }
} while (false);
F61::run(($l4 + 584) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
do {
$t13 = __loadI328U($l4 + 528);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l4 + 552);
__storeI64($l4 + 520, $t15);
$t16 = __loadI64($l4 + 544);
__storeI64($l4 + 512, $t16);
$t17 = __loadI64($l4 + 536);
__storeI64($l4 + 504, $t17);
F687::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF, 44);
do {
$t18 = __loadI64($l4 + 520);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI32($l4 + 480);
$l8 = $t20;
do {
$t21 = __loadI64($l4 + 488);
$l9 = $t21;
$t22 = __ltu64(1, $l9);
if ($t22) { break 1; }
$t23 = __loadI64($l4 + 496);
F69::run($l8, $l9, $t23);
break 2;
} while (false);
F64::run(($l4 + 456) & 0xFFFFFFFF, $l8);
$l10 = 0.0;
$l11 = 0.5;
$l5 = 0;
$t24 = __loadI32($l4 + 456);
$l12 = $t24;
do {
do {
$t25 = __loadI64($l4 + 464);
$l13 = $t25;
$t26 = ($l13 === 0);
if ($t26) { break 1; }
$t27 = F67::run($l12, $l2);
$t28 = (($t27 & 255) === 1);
if ($t28) { break 1; }
$t29 = __loadI32($l4 + 456);
$l12 = $t29;
F60::run(($l4 + 136) & 0xFFFFFFFF, $l12);
$t30 = __loadI64($l4 + 152);
$l14 = $t30;
__storeI64($l4 + 448, $l14);
$t31 = __loadI64($l4 + 144);
$l15 = $t31;
__storeI64($l4 + 440, $l15);
$t32 = __loadI32($l4 + 140);
__storeI32($l4 + 436, $t32);
$t33 = __loadI32($l4 + 136);
$l16 = $t33;
__storeI32($l4 + 432, $l16);
$l1 = 0;
do {
do {
$l15 = __add64(((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l15), -2);
$t34 = __ltu64(2, $l15);
if ($t34) { break 1; }
do {
do {
do {
do {
$t35 = ($l15 & 0xFFFFFFFF);
if ($t35 === 0) { break 2; } elseif ($t35 === 1) { break 5; } elseif ($t35 === 2) { break 1; } else { break 2; }
} while (false);
$t36 = __loadI32(((($l14 < -6917529027641081856)) ? (($l4 + 432) & 0xFFFFFFFF) : $l16));
$t37 = ($t36 !== 1836020326);
if ($t37) { break 4; }
$t38 = ($l14 >= 1);
if ($t38) { break 2; }
break 5;
} while (false);
$l1 = (($l14 < -6917529027641081856)) ? (($l4 + 432) & 0xFFFFFFFF) : $l16;
$t39 = __loadI3216U($l1);
$t40 = ($t39 !== 29793);
if ($t40) { break 2; }
$t41 = ($l14 < 1);
if ($t41) { break 4; }
} while (false);
F61::run(($l4 + 432) & 0xFFFFFFFF);
break 3;
} while (false);
$t42 = __loadI3216U($l1);
$l1 = (int)(($t42 === 28265));
} while (false);
do {
$t43 = ($l14 < 1);
if ($t43) { break 1; }
F61::run(($l4 + 432) & 0xFFFFFFFF);
} while (false);
$t44 = ($l1 === 0);
if ($t44) { break 2; }
} while (false);
$l17 = ($l12 + 24) & 0xFFFFFFFF;
$l18 = (($l4 + 384) & 0xFFFFFFFF) | 4;
$l10 = 0.0;
$l11 = 0.5;
$l19 = 1;
$l20 = (($l4 + 608) & 0xFFFFFFFF);
$l21 = (($l4 + 632) & 0xFFFFFFFF);
$l15 = 0;
$l22 = 1;
$l23 = 0.5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t45 = __ltu64($l15, $l13);
if ($t45) { break 1; }
$l5 = 1;
break 4;
} while (false);
$l24 = __mul32((($l15 & 0xFFFFFFFF)), 24);
F60::run(($l4 + 112) & 0xFFFFFFFF, ($l12 + $l24) & 0xFFFFFFFF);
$t46 = __loadI64($l4 + 128);
$l5 = $t46;
__storeI64($l4 + 424, $l5);
$t47 = __loadI64($l4 + 120);
$l14 = $t47;
__storeI64($l4 + 416, $l14);
$t48 = __loadI32($l4 + 116);
__storeI32($l4 + 412, $t48);
$t49 = __loadI32($l4 + 112);
$l16 = $t49;
__storeI32($l4 + 408, $l16);
$l1 = 0;
do {
$l25 = (int)(($l5 < -6917529027641081856));
$l14 = __add64((($l25) ? ((__shru64($l5, 56)) & 31) : $l14), -2);
$t50 = __ltu64(2, $l14);
if ($t50) { break 1; }
do {
do {
$t51 = ($l14 & 0xFFFFFFFF);
if ($t51 === 0) { break 2; } elseif ($t51 === 1) { break 3; } elseif ($t51 === 2) { break 1; } else { break 2; }
} while (false);
$t52 = __loadI32((($l25) ? (($l4 + 408) & 0xFFFFFFFF) : $l16));
$t53 = ($t52 !== 1836020326);
if ($t53) { break 2; }
$l14 = __add64($l15, 1);
$t54 = !__ltu64($l14, $l13);
if ($t54) { break 2; }
do {
$t55 = ($l5 < 1);
if ($t55) { break 1; }
F61::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
F60::run(($l4 + 88) & 0xFFFFFFFF, ($l12 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t56 = __loadI64($l4 + 104);
__storeI64($l4 + 224, $t56);
$t57 = __loadI64($l4 + 96);
__storeI64($l4 + 216, $t57);
$t58 = __loadI64($l4 + 88);
__storeI64($l4 + 208, $t58);
F81::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF);
$t59 = __loadI64($l4 + 80);
$l5 = $t59;
$t60 = __loadI64($l4 + 72);
$l14 = $t60;
do {
$t61 = __loadI64($l4 + 224);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F61::run(($l4 + 208) & 0xFFFFFFFF);
} while (false);
$l10 = (($l14 === 1)) ? (\unpack('e', \pack('q', $l5))[1]) : $l10;
$l15 = __add64($l15, 2);
continue 3;
} while (false);
$t63 = __loadI3216U((($l25) ? (($l4 + 408) & 0xFFFFFFFF) : $l16));
$l1 = (int)(($t63 === 29793));
} while (false);
do {
$t64 = ($l5 < 1);
if ($t64) { break 1; }
F61::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
do {
do {
$t65 = ($l1 === 0);
if ($t65) { break 1; }
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI32($l18 + 16, 0);
__storeI32($l4 + 384, 309776);
$l15 = __add64($l15, 1);
$l1 = ($l17 + $l24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = !__ltu64($l15, $l13);
if ($t66) { break 3; }
F60::run(($l4 + 48) & 0xFFFFFFFF, $l1);
$t67 = __loadI64($l4 + 64);
$l5 = $t67;
__storeI64($l4 + 376, $l5);
$t68 = __loadI64($l4 + 56);
$l14 = $t68;
__storeI64($l4 + 368, $l14);
$t69 = __loadI32($l4 + 52);
__storeI32($l4 + 364, $t69);
$t70 = __loadI32($l4 + 48);
$l25 = $t70;
__storeI32($l4 + 360, $l25);
$l16 = 0;
do {
$l24 = (int)(($l5 < -6917529027641081856));
$l14 = __add64((($l24) ? ((__shru64($l5, 56)) & 31) : $l14), -2);
$t71 = __ltu64(2, $l14);
if ($t71) { break 1; }
do {
do {
$t72 = ($l14 & 0xFFFFFFFF);
if ($t72 === 0) { break 1; } elseif ($t72 === 1) { break 3; } elseif ($t72 === 2) { break 2; } else { break 1; }
} while (false);
$t73 = __loadI3216U((($l24) ? (($l4 + 360) & 0xFFFFFFFF) : $l25));
$t74 = ($t73 !== 28265);
if ($t74) { break 2; }
$t75 = ($l5 < 1);
if ($t75) { break 5; }
F61::run(($l4 + 360) & 0xFFFFFFFF);
break 5;
} while (false);
$t76 = __loadI32((($l24) ? (($l4 + 360) & 0xFFFFFFFF) : $l25));
$l16 = (int)(($t76 === 1836020326));
} while (false);
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F61::run(($l4 + 360) & 0xFFFFFFFF);
} while (false);
$t78 = $l16;
if ($t78) { break 3; }
do {
$t79 = __loadI64($l4 + 400);
$l14 = $t79;
$t80 = __loadI64($l4 + 392);
$l5 = $t80;
$t81 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l5) === 0);
if ($t81) { break 1; }
do {
$t82 = ($l14 < 1);
if ($t82) { break 1; }
$t83 = !__ltu64($l5, $l14);
if ($t83) { break 1; }
$t84 = __loadI32($l4 + 384);
__storeI328((($t84 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l5 = __add64($l5, 1);
__storeI64($l4 + 392, $l5);
break 2;
} while (false);
__storeI64($l4 + 648, $l14);
__storeI64($l4 + 640, $l5);
$t85 = __loadI64($l4 + 384);
__storeI64($l4 + 632, $t85);
F301::run(($l4 + 24) & 0xFFFFFFFF, $l21, 306681, 1, 76399595);
$t86 = __loadI64($l4 + 40);
$l14 = $t86;
__storeI64($l4 + 400, $l14);
$t87 = __loadI64($l4 + 32);
$l5 = $t87;
__storeI64($l4 + 392, $l5);
$t88 = __loadI64($l4 + 24);
__storeI64($l4 + 384, $t88);
} while (false);
do {
$t89 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l26 = $t89;
$t90 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l26 < -6917529027641081856));
$l26 = ($l16) ? ((__shru64($l26, 56)) & 31) : $t90;
$t91 = ($l26 === 0);
if ($t91) { break 1; }
$t92 = __loadI32($l1);
$l16 = ($l16) ? $l1 : $t92;
do {
$t93 = __loadI32($l4 + 384);
$l25 = $t93;
$t94 = ($l25 === 0);
if ($t94) { break 1; }
$t95 = ($l14 < 1);
if ($t95) { break 1; }
$t96 = __ltu64($l14, $l5);
if ($t96) { break 1; }
$t97 = __ltu64((__sub64($l14, $l5)), $l26);
if ($t97) { break 1; }
do {
$l24 = ($l26 & 0xFFFFFFFF);
$t98 = ($l24 === 0);
if ($t98) { break 1; }
__copy($__bloodpdfEngineM, ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l16, $l24);
} while (false);
__storeI64($l4 + 392, __add64($l5, $l26));
break 2;
} while (false);
__storeI64($l4 + 624, $l14);
__storeI64($l4 + 616, $l5);
$t99 = __loadI32($l4 + 388);
__storeI32($l4 + 612, $t99);
__storeI32($l4 + 608, $l25);
F265::run($l4, $l20, $l16, $l26, 76399595);
$t100 = __loadI64($l4 + 16);
__storeI64($l4 + 400, $t100);
$t101 = __loadI64($l4 + 8);
__storeI64($l4 + 392, $t101);
$t102 = __loadI64($l4);
__storeI64($l4 + 384, $t102);
} while (false);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
$l15 = __add64($l15, 1);
continue 2;
} while (false);
do {
$t103 = __loadI64($l4 + 400);
$l5 = $t103;
$t104 = __loadI64($l4 + 392);
$t105 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t104) === 0);
if ($t105) { break 1; }
F1793::run(($l4 + 328) & 0xFFFFFFFF, ($l4 + 384) & 0xFFFFFFFF, $l3);
do {
$t106 = __loadI64($l4 + 400);
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F61::run(($l4 + 384) & 0xFFFFFFFF);
} while (false);
$t108 = __loadI328U($l4 + 352);
$l19 = $t108;
$t109 = __loadF64($l4 + 344);
$l11 = $t109;
$t110 = __loadI328U($l4 + 336);
$l22 = $t110;
$t111 = __loadF64($l4 + 328);
$l23 = $t111;
continue 2;
} while (false);
$t112 = ($l5 < 1);
if ($t112) { continue 1; }
F61::run(($l4 + 384) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l19 = 1;
$l22 = 1;
$l23 = 0.5;
} while (false);
$t113 = __loadI64($l4 + 472);
F69::run($l12, $l13, $t113);
F1794::run(($l4 + 304) & 0xFFFFFFFF, $l8, $l9, $l5, $l2, $l3, 1);
$t114 = __loadI64($l4 + 496);
F69::run($l8, $l9, $t114);
do {
$t115 = __loadI64($l4 + 312);
$t116 = __ltu64(1, $t115);
if ($t116) { break 1; }
$t117 = __loadI64($l4 + 320);
$t118 = ($t117 === 0);
if ($t118) { break 2; }
$t119 = __loadI6432U($l4 + 304);
F70::run($t119);
break 2;
} while (false);
__storeI328($l0 + 58, $l6);
__storeF64($l0 + 48, $l11);
__storeF64($l0 + 40, $l23);
__storeF64($l0 + 32, $l10);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$t120 = __loadI64($l4 + 304);
__storeI64($l1, $t120);
$t121 = __loadI64($l4 + 312);
__storeI64($l1 + 8, $t121);
$t122 = __loadI64($l4 + 320);
__storeI64($l1 + 16, $t122);
$l7 = 1;
__storeI328($l0 + 57, $l19 & 1);
__storeI328($l0 + 56, $l22 & 1);
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
}
}
