<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2015 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 1248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
$t0 = __loadI64($l4 + 16);
$l9 = $t0;
$t1 = __loadI64($l4 + 8);
$t2 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$t3 = F1517::run($l1, $l2, 1, $l4);
$l9 = $t3;
$t4 = (($l9 & 255) !== 1);
if ($t4) { break 1; }
$l10 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
F816::run(($l7 + 304) & 0xFFFFFFFF, $l1, $l10);
$t5 = __loadI64($l7 + 320);
$l11 = $t5;
__storeI64($l7 + 440, $l11);
$t6 = __loadI64($l7 + 312);
__storeI64($l7 + 432, $t6);
$t7 = __loadI64($l7 + 304);
__storeI64($l7 + 424, $t7);
F1706::run(($l7 + 280) & 0xFFFFFFFF, ($l7 + 424) & 0xFFFFFFFF);
__storeI32($l7 + 356, 0);
$t8 = __loadI64($l7 + 296);
$l9 = $t8;
__storeI64($l7 + 368, $l9);
$t9 = __loadI64($l7 + 288);
$l12 = $t9;
__storeI64($l7 + 360, $l12);
$t10 = __loadI32($l7 + 280);
$l4 = $t10;
__storeI32($l7 + 352, $l4);
do {
$t11 = ($l11 < 1);
if ($t11) { break 1; }
F64::run(($l7 + 424) & 0xFFFFFFFF);
} while (false);
do {
do {
$l8 = (int)(($l9 < -6917529027641081856));
$l12 = ($l8) ? ((__shru64($l9, 56)) & 31) : $l12;
$t12 = __loadI64($l5 + 16);
$l11 = $t12;
$t13 = __loadI64($l5 + 8);
$l13 = (int)(($l11 < -6917529027641081856));
$t14 = ($l12 === (($l13) ? ((__shru64($l11, 56)) & 31) : $t13));
if ($t14) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t15 = (((int)(($l12 === 0))) === 0);
if ($t15) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t16 = __loadI32($l5);
$t17 = F21::run(($l8) ? (($l7 + 352) & 0xFFFFFFFF) : $l4, ($l13) ? $l5 : $t16, ($l12 & 0xFFFFFFFF));
$l4 = (int)(($t17 !== 0));
} while (false);
do {
$t18 = ($l9 < 1);
if ($t18) { break 1; }
F64::run(($l7 + 352) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
$t19 = $l4;
if ($t19) { break 1; }
$l14 = ($l0 + 8) & 0xFFFFFFFF;
$l15 = ($l7 + 760) & 0xFFFFFFFF;
$l16 = ((($l7 + 744) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI328($l7 + 632, 0);
__storeI328($l7 + 664, 0);
__storeI328($l7 + 600, 0);
__storeI64($l7 + 576, 0);
__storeI64($l7 + 584, 0);
__storeI64($l7 + 592, 0);
$l17 = ((($l7 + 544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = 0;
$l18 = 0;
$l5 = 0;
$l19 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l5 === 16);
if ($t20) { break 2; }
$t21 = __loadI64($l7 + 584);
$l9 = __add64($t21, 1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t22 = __loadI32($l7 + 576);
$l4 = $t22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, -1);
$t23 = ($l9 === 0);
if ($t23) { break 2; }
$t24 = __loadI32($l4);
$l8 = $t24;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t25 = ($l8 !== $l10);
if ($t25) { continue 1; }
break 4;
}
} while (false);
$t26 = F74::run(($l7 + 576) & 0xFFFFFFFF, 4, 18509517);
__storeI32($t26, $l10);
do {
$t27 = __loadI328U($l7 + 664);
$t28 = $t27;
if ($t28) { break 1; }
F1861::run(($l7 + 664) & 0xFFFFFFFF, $l1, $l10, 1228336);
} while (false);
do {
$t29 = __loadI328U($l7 + 632);
$t30 = $t29;
if ($t30) { break 1; }
F1861::run(($l7 + 632) & 0xFFFFFFFF, $l1, $l10, 1228096);
} while (false);
do {
$t31 = __loadI328U($l7 + 600);
$t32 = $t31;
if ($t32) { break 1; }
F1861::run(($l7 + 600) & 0xFFFFFFFF, $l1, $l10, 1228240);
} while (false);
$l4 = $l13 & 255;
$l13 = 1;
do {
$t33 = $l4;
if ($t33) { break 1; }
$l4 = 4294967295;
do {
$t34 = __loadI64($l1 + 152);
$l11 = $t34;
$t35 = !__ltu64($l10, $l11);
if ($t35) { break 1; }
$t36 = __loadI32($l1 + 144);
$t37 = __loadI32((((($t36 + (__mul32($l10, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t37;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t38 = ($l4 !== 4294967295);
if ($t38) { break 1; }
$l13 = 0;
break 3;
} while (false);
do {
do {
$t39 = !__ltu64($l4, $l11);
if ($t39) { break 1; }
$t40 = __loadI32($l1 + 144);
$l8 = ($t40 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t41 = __loadI328U((($l8 + 26) & 0xFFFFFFFF));
$t42 = ($t41 !== 1);
if ($t42) { break 2; }
F816::run(($l7 + 256) & 0xFFFFFFFF, $l1, $l4);
$t43 = __loadI64($l7 + 272);
$l12 = $t43;
__storeI64($l7 + 1208, $l12);
$t44 = __loadI64($l7 + 264);
__storeI64($l7 + 1200, $t44);
$t45 = __loadI64($l7 + 256);
__storeI64($l7 + 1192, $t45);
F1706::run(($l7 + 232) & 0xFFFFFFFF, ($l7 + 1192) & 0xFFFFFFFF);
__storeI32($l7 + 1140, 0);
$t46 = __loadI64($l7 + 248);
$l9 = $t46;
__storeI64($l7 + 1152, $l9);
$t47 = __loadI64($l7 + 240);
$l20 = $t47;
__storeI64($l7 + 1144, $l20);
$t48 = __loadI32($l7 + 232);
$l13 = $t48;
__storeI32($l7 + 1136, $l13);
do {
$t49 = ($l12 < 1);
if ($t49) { break 1; }
F64::run(($l7 + 1192) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
do {
$l21 = (int)(($l9 < -6917529027641081856));
$t50 = ((($l21) ? ((__shru64($l9, 56)) & 31) : $l20) !== 4);
if ($t50) { break 1; }
$t51 = __loadI32((($l21) ? (($l7 + 1136) & 0xFFFFFFFF) : $l13));
$l4 = (int)(($t51 === 1886352499));
} while (false);
do {
$t52 = ($l9 < 1);
if ($t52) { break 1; }
F64::run(($l7 + 1136) & 0xFFFFFFFF);
} while (false);
$t53 = ($l4 === 0);
if ($t53) { break 2; }
$l13 = 1;
$l18 = $l10;
$l19 = 1;
break 4;
} while (false);
F48::run(1220093356, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t54 = __loadI32((($l8 + 8) & 0xFFFFFFFF));
$l4 = $t54;
continue 1;
}
} while (false);
F1885::run(($l7 + 544) & 0xFFFFFFFF, $l1, $l10);
$t55 = __loadI328U($l7 + 544);
$t56 = ($t55 === 0);
if ($t56) { break 2; }
$t57 = __loadI64($l7 + 568);
$l11 = $t57;
$t58 = F1517::run($l1, $l2, 1, $l17);
$l9 = $t58;
do {
$t59 = ($l11 < 1);
if ($t59) { break 1; }
F64::run($l17);
} while (false);
$l10 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$t60 = (($l9 & 255) === 1);
if ($t60) { continue 1; }
break;
}
} while (false);
do {
$t61 = (($l19 & 255) !== 1);
if ($t61) { break 1; }
__storeI64($l7 + 992, 0);
__storeI64($l7 + 1000, 0);
__storeI64($l7 + 1008, 0);
$l5 = 4294967295;
do {
$t62 = __loadI64($l1 + 152);
$l22 = $t62;
$t63 = !__ltu64($l18, $l22);
if ($t63) { break 1; }
$t64 = __loadI32($l1 + 144);
$t65 = __loadI32((((($t64 + (__mul32($l18, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l5 = $t65;
} while (false);
$l23 = ((($l7 + 768) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ((($l7 + 824) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l7 + 856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ((($l7 + 1136) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ((($l7 + 1192) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t66 = ($l5 === 4294967295);
if ($t66) { break 1; }
do {
do {
$l28 = $l5;
$t67 = !__ltu64($l28, $l22);
if ($t67) { break 1; }
$t68 = __loadI32($l1 + 144);
$l18 = $t68;
$l17 = ($l18 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t69 = __loadI328U((($l17 + 26) & 0xFFFFFFFF));
$t70 = ($t69 !== 1);
if ($t70) { break 6; }
F816::run(($l7 + 208) & 0xFFFFFFFF, $l1, $l5);
$t71 = __loadI64($l7 + 224);
$l11 = $t71;
__storeI64($l7 + 736, $l11);
$t72 = __loadI64($l7 + 216);
__storeI64($l7 + 728, $t72);
$t73 = __loadI64($l7 + 208);
__storeI64($l7 + 720, $t73);
F1706::run(($l7 + 184) & 0xFFFFFFFF, ($l7 + 720) & 0xFFFFFFFF);
__storeI32($l7 + 700, 0);
$t74 = __loadI64($l7 + 200);
$l9 = $t74;
__storeI64($l7 + 712, $l9);
$t75 = __loadI64($l7 + 192);
$l12 = $t75;
__storeI64($l7 + 704, $l12);
$t76 = __loadI32($l7 + 184);
$l8 = $t76;
__storeI32($l7 + 696, $l8);
do {
$t77 = ($l11 < 1);
if ($t77) { break 1; }
F64::run(($l7 + 720) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
do {
$l10 = (int)(($l9 < -6917529027641081856));
$t78 = ((($l10) ? ((__shru64($l9, 56)) & 31) : $l12) !== 4);
if ($t78) { break 1; }
$t79 = __loadI32((($l10) ? (($l7 + 696) & 0xFFFFFFFF) : $l8));
$l4 = (int)(($t79 === 1886352499));
} while (false);
do {
$t80 = ($l9 < 1);
if ($t80) { break 1; }
F64::run(($l7 + 696) & 0xFFFFFFFF);
} while (false);
$t81 = ($l4 === 0);
if ($t81) { break 6; }
$t82 = F2007::run($l1, $l5, 1233376, 0.0);
$l29 = $t82;
$t83 = __loadI64($l3 + 1424);
$l30 = $t83;
$t84 = __ltu64($l28, $l30);
if ($t84) { break 2; }
$l19 = 0;
$l10 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = ($l10 === 4294967295);
if ($t85) { break 5; }
$t86 = !__ltu64($l10, $l22);
if ($t86) { break 5; }
$t87 = ($l19 > 31);
if ($t87) { break 5; }
F1861::run(($l7 + 1192) & 0xFFFFFFFF, $l1, $l10, 1247568);
do {
do {
$t88 = __loadI328U($l7 + 1192);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
$t90 = __loadI64($l27 + 16);
__storeI64($l7 + 1240, $t90);
$t91 = __loadI64($l27 + 8);
__storeI64($l7 + 1232, $t91);
$t92 = __loadI64($l27);
__storeI64($l7 + 1224, $t92);
F1862::run(($l7 + 1064) & 0xFFFFFFFF, ($l7 + 1224) & 0xFFFFFFFF);
do {
$t93 = __loadI64($l7 + 1240);
$t94 = ($t93 < 1);
if ($t94) { break 1; }
F64::run(($l7 + 1224) & 0xFFFFFFFF);
} while (false);
$t95 = __loadI64($l7 + 1080);
$l31 = $t95;
$t96 = __loadI64($l7 + 1072);
$l32 = $t96;
$l9 = $l32;
$t97 = __loadI32($l7 + 1064);
$l33 = $t97;
$l4 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t98 = ($l9 === 0);
if ($t98) { break 2; }
do {
$t99 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t99;
$t100 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
$t101 = ((($l8) ? ((__shru64($l11, 56)) & 31) : $t100) !== 5);
if ($t101) { break 1; }
$t102 = __loadI32($l4);
$t103 = F21::run(($l8) ? $l4 : $t102, 1053372, 5);
$t104 = $t103;
if ($t104) { break 1; }
$l2 = ($l4 + 24) & 0xFFFFFFFF;
F65::run(($l7 + 160) & 0xFFFFFFFF, $l2);
$t105 = __loadI64($l7 + 176);
$l12 = $t105;
__storeI64($l7 + 1128, $l12);
$t106 = __loadI64($l7 + 168);
__storeI64($l7 + 1120, $t106);
$t107 = __loadI64($l7 + 160);
__storeI64($l7 + 1112, $t107);
F1706::run(($l7 + 136) & 0xFFFFFFFF, ($l7 + 1112) & 0xFFFFFFFF);
__storeI32($l7 + 1044, 0);
$t108 = __loadI64($l7 + 152);
$l11 = $t108;
__storeI64($l7 + 1056, $l11);
$t109 = __loadI64($l7 + 144);
$l20 = $t109;
__storeI64($l7 + 1048, $l20);
$t110 = __loadI32($l7 + 136);
$l13 = $t110;
__storeI32($l7 + 1040, $l13);
do {
$t111 = ($l12 < 1);
if ($t111) { break 1; }
F64::run(($l7 + 1112) & 0xFFFFFFFF);
} while (false);
$l8 = 1;
do {
$l21 = (int)(($l11 < -6917529027641081856));
$t112 = ((($l21) ? ((__shru64($l11, 56)) & 31) : $l20) !== 12);
if ($t112) { break 1; }
$t113 = F21::run(($l21) ? (($l7 + 1040) & 0xFFFFFFFF) : $l13, 1053324, 12);
$l8 = (int)(($t113 !== 0));
} while (false);
do {
$t114 = ($l11 < 1);
if ($t114) { break 1; }
F64::run(($l7 + 1040) & 0xFFFFFFFF);
} while (false);
$t115 = ($l8 === 0);
if ($t115) { break 1; }
$t116 = F2021::run($l2, $l6);
$l11 = $t116;
$t117 = (($l11 & 255) === 1);
if ($t117) { break 5; }
} while (false);
$l9 = __add64($l9, -1);
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F326::run($l33, $l32, $l31);
} while (false);
F1861::run(($l7 + 1136) & 0xFFFFFFFF, $l1, $l10, 1245240);
do {
$t118 = __loadI328U($l7 + 1136);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$t120 = __loadI64($l26 + 16);
__storeI64($l7 + 1184, $t120);
$t121 = __loadI64($l26 + 8);
__storeI64($l7 + 1176, $t121);
$t122 = __loadI64($l26);
__storeI64($l7 + 1168, $t122);
F65::run(($l7 + 112) & 0xFFFFFFFF, ($l7 + 1168) & 0xFFFFFFFF);
$t123 = __loadI64($l7 + 128);
$l11 = $t123;
__storeI64($l7 + 1104, $l11);
$t124 = __loadI64($l7 + 120);
__storeI64($l7 + 1096, $t124);
$t125 = __loadI64($l7 + 112);
__storeI64($l7 + 1088, $t125);
F1706::run(($l7 + 88) & 0xFFFFFFFF, ($l7 + 1088) & 0xFFFFFFFF);
__storeI32($l7 + 1020, 0);
$t126 = __loadI64($l7 + 104);
$l9 = $t126;
__storeI64($l7 + 1032, $l9);
$t127 = __loadI64($l7 + 96);
$l12 = $t127;
__storeI64($l7 + 1024, $l12);
$t128 = __loadI32($l7 + 88);
$l8 = $t128;
__storeI32($l7 + 1016, $l8);
do {
$t129 = ($l11 < 1);
if ($t129) { break 1; }
F64::run(($l7 + 1088) & 0xFFFFFFFF);
} while (false);
$l4 = 1;
do {
$l2 = (int)(($l9 < -6917529027641081856));
$t130 = ((($l2) ? ((__shru64($l9, 56)) & 31) : $l12) !== 12);
if ($t130) { break 1; }
$t131 = F21::run(($l2) ? (($l7 + 1016) & 0xFFFFFFFF) : $l8, 1053324, 12);
$l4 = (int)(($t131 !== 0));
} while (false);
do {
$t132 = ($l9 < 1);
if ($t132) { break 1; }
F64::run(($l7 + 1016) & 0xFFFFFFFF);
} while (false);
do {
$t133 = ($l4 === 0);
if ($t133) { break 1; }
$t134 = F2021::run(($l7 + 1168) & 0xFFFFFFFF, $l6);
$l9 = $t134;
do {
$t135 = __loadI64($l7 + 1184);
$t136 = ($t135 < 1);
if ($t136) { break 1; }
F64::run(($l7 + 1168) & 0xFFFFFFFF);
} while (false);
$t137 = (($l9 & 255) !== 1);
if ($t137) { break 2; }
$l2 = ((__shru64($l9, 8)) & 0xFFFFFFFF);
break 9;
} while (false);
$t138 = __loadI64($l7 + 1184);
$t139 = ($t138 < 1);
if ($t139) { break 1; }
F64::run(($l7 + 1168) & 0xFFFFFFFF);
} while (false);
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$t140 = __loadI32((($l18 + (__mul32($l10, 28))) & 0xFFFFFFFF));
$l10 = $t140;
continue 2;
} while (false);
break;
}
F326::run($l33, $l32, $l31);
$l2 = ((__shru64($l11, 8)) & 0xFFFFFFFF);
break 5;
} while (false);
F48::run(987732460, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t141 = __loadI64($l3 + 264);
$t142 = __loadI32($l3 + 1416);
$t143 = __loadI32((($t142 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t143;
$t144 = !__ltu64($l4, $t141);
if ($t144) { break 1; }
$t145 = __loadI32($l3 + 256);
$t146 = __loadI32((((($t145 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3028) & 0xFFFFFFFF));
$l2 = $t146;
break 4;
} while (false);
F48::run(435334018, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t147 = __loadI64($l7 + 1008);
$l12 = $t147;
$t148 = __loadI32($l7 + 992);
$l5 = $t148;
do {
$t149 = __loadI64($l7 + 1000);
$l9 = $t149;
$t150 = ($l9 === 0);
if ($t150) { break 1; }
$t151 = __loadI32($l7 + 996);
$l8 = $t151;
$t152 = __loadI64($l7 + 680);
$t153 = __loadI328U($l7 + 664);
$l4 = $t153;
__storeI64($l7 + 408, ($l4) ? $t152 : 17);
$l2 = 0;
$t154 = __loadI32($l7 + 676);
__storeI32($l7 + 404, ($l4) ? $t154 : 0);
$t155 = __loadI32($l7 + 672);
__storeI32($l7 + 400, ($l4) ? $t155 : 1050228);
$t156 = __loadI64($l7 + 688);
$l20 = ($l4) ? $t156 : 0;
__storeI64($l7 + 416, $l20);
F1706::run(($l7 + 48) & 0xFFFFFFFF, ($l7 + 400) & 0xFFFFFFFF);
__storeI32($l7 + 332, 0);
$t157 = __loadI64($l7 + 64);
$l11 = $t157;
__storeI64($l7 + 344, $l11);
$t158 = __loadI64($l7 + 56);
$l22 = $t158;
__storeI64($l7 + 336, $l22);
$t159 = __loadI32($l7 + 48);
$l4 = $t159;
__storeI32($l7 + 328, $l4);
do {
$t160 = ($l20 < 1);
if ($t160) { break 1; }
F64::run(($l7 + 400) & 0xFFFFFFFF);
} while (false);
do {
$l10 = (int)(($l11 < -6917529027641081856));
$t161 = ((($l10) ? ((__shru64($l11, 56)) & 31) : $l22) !== 14);
if ($t161) { break 1; }
$t162 = F21::run(($l10) ? (($l7 + 328) & 0xFFFFFFFF) : $l4, 1057747, 14);
$l2 = (int)(($t162 === 0));
} while (false);
do {
$t163 = ($l11 < 1);
if ($t163) { break 1; }
F64::run(($l7 + 328) & 0xFFFFFFFF);
} while (false);
$t164 = __loadI64($l7 + 616);
$t165 = __loadI328U($l7 + 600);
$l4 = $t165;
__storeI64($l7 + 384, ($l4) ? $t164 : 3);
$l10 = 0;
$t166 = __loadI32($l7 + 612);
__storeI32($l7 + 380, ($l4) ? $t166 : 0);
$t167 = __loadI32($l7 + 608);
__storeI32($l7 + 376, ($l4) ? $t167 : 1059867);
$t168 = __loadI64($l7 + 624);
$l22 = ($l4) ? $t168 : 0;
__storeI64($l7 + 392, $l22);
F1706::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 376) & 0xFFFFFFFF);
$t169 = __loadI64($l7 + 40);
$l11 = $t169;
$t170 = __loadI64($l7 + 32);
$l20 = $t170;
$t171 = __loadI32($l7 + 24);
$l4 = $t171;
do {
$t172 = ($l22 < 1);
if ($t172) { break 1; }
F64::run(($l7 + 376) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 524, 0);
__storeI64($l7 + 536, $l11);
__storeI64($l7 + 528, $l20);
__storeI32($l7 + 520, $l4);
do {
do {
$l1 = (int)(($l11 < -6917529027641081856));
$l20 = __add64((($l1) ? ((__shru64($l11, 56)) & 31) : $l20), -6);
$t173 = !__ltu64(1, $l20);
if ($t173) { break 1; }
$l13 = 0;
break 2;
} while (false);
$l4 = ($l1) ? (($l7 + 520) & 0xFFFFFFFF) : $l4;
do {
do {
$t174 = ($l20 & 0xFFFFFFFF);
if ($t174 === 0) { break 2; } elseif ($t174 === 1) { break 1; } else { break 2; }
} while (false);
$t175 = F21::run($l4, 1052047, 7);
$l10 = (int)(($t175 === 0));
$l13 = $l10;
break 2;
} while (false);
$t176 = F21::run($l4, 1052218, 6);
$l13 = (int)(($t176 === 0));
$l10 = 0;
} while (false);
do {
$t177 = ($l11 < 1);
if ($t177) { break 1; }
F64::run(($l7 + 520) & 0xFFFFFFFF);
} while (false);
do {
do {
$t178 = $l10;
if ($t178) { break 1; }
$l11 = $l12;
$l4 = $l5;
break 2;
} while (false);
F78::run($l7, 0, 0, 0, 40, $l9 << (1 & 63), 0, 2339832679);
__storeI64($l7 + 1200, 0);
__storeI32($l7 + 1196, 0);
$t179 = __loadI64($l7 + 16);
__storeI64($l7 + 1208, $t179);
$t180 = __loadI64($l7);
__storeI6432($l7 + 1192, $t180);
$l11 = $l9;
$l8 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t181 = ($l11 !== 0);
if ($t181) { break 1; }
$l8 = ((((__mul32((($l9 & 0xFFFFFFFF)), 40)) + $l5) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t182 = ($l9 === 0);
if ($t182) { break 2; }
$t183 = __loadI32((($l8 + 32) & 0xFFFFFFFF));
$l1 = $t183;
$t184 = __loadF64($l8);
$l29 = $t184;
$t185 = F74::run(($l7 + 1192) & 0xFFFFFFFF, 40, 2339832679);
$l4 = $t185;
__storeI64($l4 + 8, 0);
__storeF64($l4, ($l29 * (-0.5)) + (1.0));
__storeI64($l4 + 16, 0);
__storeI64($l4 + 24, 0);
__storeI328($l4 + 38, 0);
__storeI3216($l4 + 36, 0);
__storeI32($l4 + 32, $l1);
$l8 = ($l8 + 4294967256) & 0xFFFFFFFF;
$l9 = __add64($l9, -1);
continue 1;
}
} while (false);
$t186 = __loadI64($l7 + 1208);
$l11 = $t186;
$t187 = __loadI64($l7 + 1200);
$l9 = $t187;
$t188 = __loadI32($l7 + 1196);
$l8 = $t188;
$t189 = __loadI32($l7 + 1192);
$l4 = $t189;
$t190 = ($l12 === 0);
if ($t190) { break 3; }
F85::run($l5);
break 3;
} while (false);
$t191 = __loadI32((($l8 + 32) & 0xFFFFFFFF));
$l1 = $t191;
$t192 = __loadF64($l8);
$l29 = $t192;
$t193 = F74::run(($l7 + 1192) & 0xFFFFFFFF, 40, 2339832679);
$l4 = $t193;
__storeI64($l4 + 8, 0);
__storeF64($l4, $l29 * (0.5));
__storeI64($l4 + 16, 0);
__storeI64($l4 + 24, 0);
__storeI328($l4 + 38, 0);
__storeI3216($l4 + 36, 0);
__storeI32($l4 + 32, $l1);
$l11 = __add64($l11, -1);
$l8 = ($l8 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t194 = __loadI328U($l7 + 632);
$t195 = ($t194 === 0);
if ($t195) { break 1; }
$t196 = __loadI64($l7 + 656);
__storeI64($l7 + 512, $t196);
$t197 = __loadI64($l7 + 648);
__storeI64($l7 + 504, $t197);
$t198 = __loadI64($l7 + 640);
__storeI64($l7 + 496, $t198);
F1855::run(($l7 + 448) & 0xFFFFFFFF, ($l7 + 496) & 0xFFFFFFFF);
$t199 = __loadI64($l7 + 512);
$t200 = ($t199 < 1);
if ($t200) { break 2; }
F64::run(($l7 + 496) & 0xFFFFFFFF);
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 456) & 0xFFFFFFFF, 0, 40);
__storeI64($l7 + 472, 4607182418800017408);
__storeI64($l7 + 448, 4607182418800017408);
} while (false);
__storeI328($l0 + 106, $l13);
__storeI328($l0 + 105, $l10);
__storeI328($l0 + 104, $l2);
__storeI64($l0 + 72, $l11);
__storeI64($l0 + 64, $l9);
__storeI32($l0 + 60, $l8);
__storeI32($l0 + 56, $l4);
__copy($__bloodpdfEngineM, $l14, ($l7 + 448) & 0xFFFFFFFF, 48);
$t201 = __loadI64($l7 + 592);
__storeI64($l0 + 96, $t201);
$t202 = __loadI64($l7 + 584);
__storeI64($l0 + 88, $t202);
$t203 = __loadI64($l7 + 576);
__storeI64($l0 + 80, $t203);
$l8 = 1;
break 7;
} while (false);
do {
$t204 = ($l12 === 0);
if ($t204) { break 1; }
F85::run($l5);
} while (false);
do {
$t205 = __loadI64($l7 + 592);
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadI6432U($l7 + 576);
F85::run($t207);
} while (false);
do {
$t208 = __loadI328U($l7 + 600);
$t209 = ($t208 !== 1);
if ($t209) { break 1; }
F946::run(($l7 + 600) & 0xFFFFFFFF);
} while (false);
do {
$t210 = __loadI328U($l7 + 632);
$t211 = ($t210 !== 1);
if ($t211) { break 1; }
F946::run(($l7 + 632) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
$t212 = __loadI328U($l7 + 664);
$t213 = ($t212 !== 1);
if ($t213) { break 6; }
F946::run(($l7 + 664) & 0xFFFFFFFF);
break 6;
} while (false);
$l2 = $l6;
} while (false);
__storeI64($l7 + 984, 0);
__storeI64($l7 + 976, 5);
__storeI32($l7 + 972, 0);
__storeI32($l7 + 968, 1056021);
__storeI64($l7 + 960, 0);
__storeI64($l7 + 952, 1);
__storeI32($l7 + 948, 0);
__storeI32($l7 + 944, 1088352);
do {
do {
do {
$t214 = !__ltu64($l28, $l30);
if ($t214) { break 1; }
F2022::run(($l7 + 888) & 0xFFFFFFFF, $l3, $l5);
$t215 = __loadI328U($l7 + 888);
$t216 = ($t215 === 0);
if ($t216) { break 3; }
$t217 = __loadI32($l7 + 896);
$l4 = $t217;
__storeI32($l7 + 936, $l4);
$t218 = __loadI64($l7 + 904);
$l9 = $t218;
__storeI64($l7 + 928, $l9);
$t219 = __loadI64($l7 + 912);
__storeI64($l7 + 920, $t219);
$l5 = ($l7 + 936) & 0xFFFFFFFF;
$l13 = ($l7 + 920) & 0xFFFFFFFF;
$l21 = ($l7 + 928) & 0xFFFFFFFF;
break 2;
} while (false);
F1861::run(($l7 + 856) & 0xFFFFFFFF, $l1, $l5, 1228192);
do {
$t220 = __loadI328U($l7 + 856);
$t221 = ($t220 === 0);
if ($t221) { break 1; }
do {
$t222 = __loadI64($l7 + 984);
$t223 = ($t222 < 1);
if ($t223) { break 1; }
F64::run(($l7 + 968) & 0xFFFFFFFF);
} while (false);
$t224 = __loadI64($l25 + 16);
__storeI64($l7 + 984, $t224);
$t225 = __loadI64($l25 + 8);
__storeI64($l7 + 976, $t225);
$t226 = __loadI64($l25);
__storeI64($l7 + 968, $t226);
} while (false);
F1861::run(($l7 + 824) & 0xFFFFFFFF, $l1, $l5, 1228168);
do {
$t227 = __loadI328U($l7 + 824);
$t228 = ($t227 === 0);
if ($t228) { break 1; }
do {
$t229 = __loadI64($l7 + 960);
$t230 = ($t229 < 1);
if ($t230) { break 1; }
F64::run(($l7 + 944) & 0xFFFFFFFF);
} while (false);
$t231 = __loadI64($l24 + 16);
__storeI64($l7 + 960, $t231);
$t232 = __loadI64($l24 + 8);
__storeI64($l7 + 952, $t232);
$t233 = __loadI64($l24);
__storeI64($l7 + 944, $t233);
} while (false);
F1861::run(($l7 + 768) & 0xFFFFFFFF, $l1, $l5, 1247568);
$t234 = __loadI328U($l7 + 768);
$t235 = ($t234 === 0);
if ($t235) { break 2; }
$t236 = __loadI64($l23 + 16);
__storeI64($l7 + 816, $t236);
$t237 = __loadI64($l23 + 8);
__storeI64($l7 + 808, $t237);
$t238 = __loadI64($l23);
__storeI64($l7 + 800, $t238);
F1862::run(($l7 + 744) & 0xFFFFFFFF, ($l7 + 800) & 0xFFFFFFFF);
do {
$t239 = __loadI64($l7 + 816);
$t240 = ($t239 < 1);
if ($t240) { break 1; }
F64::run(($l7 + 800) & 0xFFFFFFFF);
} while (false);
$l5 = ($l7 + 744) & 0xFFFFFFFF;
$t241 = __loadI32($l7 + 744);
$l4 = $t241;
$t242 = __loadI64($l7 + 752);
$l9 = $t242;
$l21 = $l16;
$l13 = $l15;
} while (false);
$l4 = (($l9 === 0)) ? 1298624 : $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t243 = ($l9 === 0);
if ($t243) { break 2; }
do {
$t244 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t244;
$t245 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l8) ? ((__shru64($l11, 56)) & 31) : $t245), -10);
$t246 = __ltu64(2, $l11);
if ($t246) { break 1; }
$l10 = ($l4 + 24) & 0xFFFFFFFF;
do {
do {
$t247 = ($l11 & 0xFFFFFFFF);
if ($t247 === 0) { break 1; } elseif ($t247 === 1) { break 3; } elseif ($t247 === 2) { break 2; } else { break 1; }
} while (false);
$t248 = __loadI32($l4);
$t249 = F21::run(($l8) ? $l4 : $t248, 1053350, 10);
$t250 = $t249;
if ($t250) { break 2; }
$t251 = __loadI64($l10 + 16);
$l11 = $t251;
__storeI64($l7 + 1208, $l11);
$t252 = __loadI64($l10 + 8);
__storeI64($l7 + 1200, $t252);
$t253 = __loadI64($l10);
__storeI64($l7 + 1192, $t253);
do {
do {
$t254 = ($l11 > 0);
if ($t254) { break 1; }
$t255 = ($l11 !== -5764607523034234880);
if ($t255) { break 2; }
} while (false);
F73::run(($l7 + 1192) & 0xFFFFFFFF);
} while (false);
do {
$t256 = __loadI64($l7 + 984);
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l7 + 968) & 0xFFFFFFFF);
} while (false);
$t258 = __loadI64($l7 + 1208);
__storeI64($l7 + 984, $t258);
$t259 = __loadI64($l7 + 1200);
__storeI64($l7 + 976, $t259);
$t260 = __loadI64($l7 + 1192);
__storeI64($l7 + 968, $t260);
break 2;
} while (false);
$t261 = __loadI32($l4);
$t262 = F21::run(($l8) ? $l4 : $t261, 1049855, 12);
$t263 = $t262;
if ($t263) { break 1; }
$t264 = __loadI64($l10 + 16);
$l11 = $t264;
__storeI64($l7 + 1152, $l11);
$t265 = __loadI64($l10 + 8);
__storeI64($l7 + 1144, $t265);
$t266 = __loadI64($l10);
__storeI64($l7 + 1136, $t266);
do {
do {
$t267 = ($l11 > 0);
if ($t267) { break 1; }
$t268 = ($l11 !== -5764607523034234880);
if ($t268) { break 2; }
} while (false);
F73::run(($l7 + 1136) & 0xFFFFFFFF);
} while (false);
do {
$t269 = __loadI64($l7 + 960);
$t270 = ($t269 < 1);
if ($t270) { break 1; }
F64::run(($l7 + 944) & 0xFFFFFFFF);
} while (false);
$t271 = __loadI64($l7 + 1152);
__storeI64($l7 + 960, $t271);
$t272 = __loadI64($l7 + 1144);
__storeI64($l7 + 952, $t272);
$t273 = __loadI64($l7 + 1136);
__storeI64($l7 + 944, $t273);
} while (false);
$l9 = __add64($l9, -1);
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t274 = __loadI32($l5);
$t275 = __loadI64($l21);
$t276 = __loadI64($l13);
F326::run($t274, $t275, $t276);
} while (false);
$t277 = F2021::run(($l7 + 968) & 0xFFFFFFFF, $l2);
$l9 = $t277;
do {
$t278 = __loadI64($l7 + 984);
$t279 = ($t278 < 1);
if ($t279) { break 1; }
F64::run(($l7 + 968) & 0xFFFFFFFF);
} while (false);
do {
do {
$t280 = (((int)((($l9 & 255) === 0))) === 0);
if ($t280) { break 1; }
$l34 = 255.0;
$l8 = 0;
$l10 = 0;
$l5 = 0;
break 2;
} while (false);
$l5 = ((__shru64($l9, 24)) & 0xFFFFFFFF);
$l10 = ((__shru64($l9, 16)) & 0xFFFFFFFF);
$l34 = (float)((((__shru64($l9, 32)) & 0xFFFFFFFF)) & 255);
$l8 = ((__shru64($l9, 8)) & 0xFFFFFFFF);
} while (false);
F2023::run(($l7 + 72) & 0xFFFFFFFF, ($l7 + 944) & 0xFFFFFFFF);
$t281 = __loadI64($l7 + 80);
$l9 = $t281;
$t282 = __loadI64($l7 + 72);
$l11 = $t282;
do {
$t283 = __loadI64($l7 + 960);
$t284 = ($t283 < 1);
if ($t284) { break 1; }
F64::run(($l7 + 944) & 0xFFFFFFFF);
} while (false);
$t285 = F2011::run(((($l11 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l9))[1])) * $l34);
$l2 = $t285;
$t286 = F375::run($l29, 0.0, 1.0);
$l29 = $t286;
$t287 = F74::run(($l7 + 992) & 0xFFFFFFFF, 40, 1975464921);
$l4 = $t287;
__storeI64($l4 + 8, 0);
__storeF64($l4, $l29);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 24, 0);
__storeI328($l4 + 38, 0);
__storeI3216($l4 + 36, 0);
__storeI328($l4 + 35, $l2);
__storeI328($l4 + 34, $l5);
__storeI328($l4 + 33, $l10);
__storeI328($l4 + 32, $l8);
} while (false);
$t288 = __loadI32((($l17 + 8) & 0xFFFFFFFF));
$l5 = $t288;
continue 1;
}
} while (false);
do {
$t289 = __loadI64($l7 + 592);
$t290 = ($t289 === 0);
if ($t290) { break 1; }
$t291 = __loadI6432U($l7 + 576);
F85::run($t291);
} while (false);
do {
$t292 = __loadI328U($l7 + 600);
$t293 = ($t292 !== 1);
if ($t293) { break 1; }
F946::run(($l7 + 600) & 0xFFFFFFFF);
} while (false);
do {
$t294 = __loadI328U($l7 + 632);
$t295 = ($t294 !== 1);
if ($t295) { break 1; }
F946::run(($l7 + 632) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
$t296 = __loadI328U($l7 + 664);
$t297 = ($t296 !== 1);
if ($t297) { break 1; }
F946::run(($l7 + 664) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 1248) & 0xFFFFFFFF;
}
}
