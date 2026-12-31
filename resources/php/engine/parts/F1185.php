<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1185 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l15 = ($__bloodpdfEngineG0 - 8192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
__storeI328($l15 + 360, 0);
__fill($__bloodpdfEngineM, ($l15 + 680) & 0xFFFFFFFF, 0, 63);
__storeI64($l15 + 751, 0);
__storeI64($l15 + 744, 0);
__storeI64($l15 + 760, 0);
__storeI64($l15 + 767, 0);
__storeI64($l15 + 776, 0);
__storeI64($l15 + 783, 0);
__storeI32($l15 + 913, 0);
__storeI328($l15 + 912, 0);
__storeF64($l15 + 864, $l10);
__storeF64($l15 + 856, $l9);
__storeF64($l15 + 848, $l8);
__storeF64($l15 + 840, $l7);
__storeF64($l15 + 832, $l6);
__storeF64($l15 + 824, $l5);
__storeI64($l15 + 872, 4622945017495814144);
__storeI64($l15 + 792, 0);
__storeI64($l15 + 800, 0);
__storeI64($l15 + 808, 0);
__storeI64($l15 + 816, 0);
__storeI64($l15 + 904, 0);
__storeI64($l15 + 896, 0);
__storeI64($l15 + 888, 0);
__storeI64($l15 + 880, 0);
__storeI32($l15 + 920, 0);
__storeI32($l15 + 917, 0);
__storeI328($l15 + 328, 0);
__storeI328($l15 + 296, 0);
__storeI328($l15 + 264, 0);
__storeI328($l15 + 232, 0);
__storeI328($l15 + 200, 0);
__storeI328($l15 + 168, 0);
__storeI328($l15 + 136, 0);
__storeI328($l15 + 104, 0);
__storeI328($l15 + 72, 0);
__storeI328($l15 + 40, 0);
__storeI328($l15 + 39, $l11 & 1);
__storeI64($l15 + 12, 0);
__storeI32($l15 + 8, 309776);
__storeI64($l15 + 20, 0);
__storeI32($l15 + 28, 0);
$l11 = (($l2 === 0)) ? 437376 : $l1;
$l1 = (int)((($l4 & 1) === 0));
$l16 = (int)(($l4 === 0));
F1612::run(($l15 + 360) & 0xFFFFFFFF, ($l15 + 40) & 0xFFFFFFFF, ($l15 + 39) & 0xFFFFFFFF, $l11, $l2, ($l15 + 8) & 0xFFFFFFFF, $l4, $l14, $l1, $l16, $l12, $l13);
do {
$t0 = __loadI64($l3 + 16);
$l17 = $t0;
$t1 = __loadI64($l3 + 8);
$t2 = (((($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
F1612::run(($l15 + 360) & 0xFFFFFFFF, ($l15 + 40) & 0xFFFFFFFF, ($l15 + 39) & 0xFFFFFFFF, $l11, $l2, $l3, $l4, $l14, $l1, $l16, $l12, $l13);
} while (false);
do {
$t3 = __loadI328U($l15 + 39);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadF64($l15 + 824);
$l10 = $t5;
$t6 = __loadF64($l15 + 832);
$l9 = $t6;
$t7 = (((int)(($l10 < $l9))) === 0);
if ($t7) { break 1; }
__storeF64($l15 + 832, $l10);
__storeF64($l15 + 824, $l9);
} while (false);
do {
$t8 = __loadI328U($l15 + 40);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadF64($l15 + 832);
$t11 = F934::run(($l15 + 48) & 0xFFFFFFFF, $t10);
__storeF64($l15 + 840, $t11);
} while (false);
do {
$t12 = __loadI328U($l15 + 72);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadF64($l15 + 824);
$t15 = F934::run(($l15 + 80) & 0xFFFFFFFF, $t14);
__storeF64($l15 + 848, $t15);
} while (false);
do {
$t16 = __loadI328U($l15 + 104);
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
$t18 = __loadF64($l15 + 832);
$t19 = F934::run(($l15 + 112) & 0xFFFFFFFF, $t18);
__storeF64($l15 + 856, $t19);
} while (false);
do {
$t20 = __loadI328U($l15 + 136);
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
$t22 = __loadF64($l15 + 824);
$t23 = F934::run(($l15 + 144) & 0xFFFFFFFF, $t22);
__storeF64($l15 + 864, $t23);
} while (false);
do {
$t24 = __loadI328U($l15 + 168);
$t25 = ($t24 !== 1);
if ($t25) { break 1; }
$t26 = __loadF64($l15 + 824);
$t27 = F934::run(($l15 + 176) & 0xFFFFFFFF, $t26);
$l10 = $t27;
__storeF64($l15 + 880, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
} while (false);
do {
$t28 = __loadI328U($l15 + 200);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadF64($l15 + 824);
$t31 = F934::run(($l15 + 208) & 0xFFFFFFFF, $t30);
$l10 = $t31;
__storeF64($l15 + 888, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
} while (false);
do {
$t32 = __loadI328U($l15 + 232);
$t33 = ($t32 !== 1);
if ($t33) { break 1; }
$t34 = __loadF64($l15 + 824);
$t35 = F934::run(($l15 + 240) & 0xFFFFFFFF, $t34);
$l10 = $t35;
__storeF64($l15 + 896, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
} while (false);
do {
$t36 = __loadI328U($l15 + 264);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
$t38 = __loadF64($l15 + 824);
$t39 = F934::run(($l15 + 272) & 0xFFFFFFFF, $t38);
$l10 = $t39;
__storeF64($l15 + 904, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
} while (false);
do {
$t40 = __loadI328U($l15 + 296);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$t42 = __loadF64($l15 + 824);
$t43 = F934::run(($l15 + 304) & 0xFFFFFFFF, $t42);
$l10 = $t43;
__storeI64($l15 + 792, 1);
__storeF64($l15 + 800, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
} while (false);
do {
$t44 = __loadI328U($l15 + 328);
$t45 = ($t44 !== 1);
if ($t45) { break 1; }
$t46 = __loadF64($l15 + 832);
$t47 = F934::run(($l15 + 336) & 0xFFFFFFFF, $t46);
$l10 = $t47;
__storeI64($l15 + 808, 1);
__storeF64($l15 + 816, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t48 = __loadI64($l15 + 688);
$l18 = $t48;
$t49 = ($l18 === 0);
if ($t49) { break 1; }
F181::run(($l15 + 5184) & 0xFFFFFFFF);
$t50 = __loadF64($l15 + 872);
__storeF64($l15 + 7816, $t50);
F1063::run(($l15 + 2248) & 0xFFFFFFFF, ($l15 + 5184) & 0xFFFFFFFF);
__storeI64($l15 + 2232, 0);
__storeI64($l15 + 2224, 4624971637328130867);
__storeI64($l15 + 2216, 4624971637328130867);
__storeI64($l15 + 2208, 4618441417868443648);
__storeI64($l15 + 2240, 0);
__storeI64($l15 + 2144, 0);
__storeI64($l15 + 2152, 0);
__storeI64($l15 + 2160, 0);
$t51 = __loadF64($l15 + 7816);
$l8 = $t51;
__storeF64($l15 + 2200, $l8);
$t52 = __loadF64($l15 + 832);
$l10 = $t52;
__storeF64($l15 + 2192, $l10);
$t53 = __loadF64($l15 + 824);
$l9 = $t53;
__storeF64($l15 + 2184, $l9);
__storeF64($l15 + 2176, $l8);
__storeF64($l15 + 2168, $l8);
$t54 = __loadI32($l15 + 704);
$t55 = __loadI64($l15 + 712);
$l2 = $t55;
F1617::run(($l15 + 2248) & 0xFFFFFFFF, ($l15 + 5184) & 0xFFFFFFFF, (($l2 === 0)) ? 437376 : $t54, $l2, ($l15 + 2168) & 0xFFFFFFFF, ($l15 + 2144) & 0xFFFFFFFF);
$t56 = __loadI32($l15 + 2144);
$t57 = __loadI64($l15 + 2152);
$t58 = __loadI64($l15 + 2160);
F849::run($t56, $t57, $t58);
$l19 = ((($l15 + 928) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
$t59 = __loadI64($l15 + 696);
$l20 = $t59;
$t60 = __loadI64($l15 + 688);
$l21 = $t60;
$t61 = __loadI32($l15 + 680);
$l22 = $t61;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l23 === $l18);
if ($t62) { break 2; }
$t63 = !__ltu64($l23, $l21);
if ($t63) { break 4; }
$l24 = __mul32((($l23 & 0xFFFFFFFF)), 608);
$t64 = __loadI328U((($l22 + $l24) & 0xFFFFFFFF) + 594);
$l4 = $t64;
do {
$t65 = ($l20 !== 0);
if ($t65) { break 1; }
__storeI64($l15 + 8168, 0);
__storeI64($l15 + 8184, 0);
__storeI64($l15 + 8176, $l21);
__storeI32($l15 + 8168, $l22);
F847::run(($l15 + 8168) & 0xFFFFFFFF, $l21, $l21, 3879617757);
$t66 = __loadI64($l15 + 8184);
$l20 = $t66;
__storeI64($l15 + 696, $l20);
$t67 = __loadI64($l15 + 8176);
$l21 = $t67;
__storeI64($l15 + 688, $l21);
$t68 = __loadI32($l15 + 8168);
$l22 = $t68;
__storeI32($l15 + 680, $l22);
} while (false);
$l25 = __add64($l23, 1);
$l14 = ($l22 + $l24) & 0xFFFFFFFF;
$t69 = __loadI64($l14 + 264);
__storeI64($l15 + 2136, $t69);
$t70 = __loadI64($l14 + 256);
__storeI64($l15 + 2128, $t70);
$t71 = __loadI64($l14 + 248);
__storeI64($l15 + 2120, $t71);
$l26 = 0;
__storeI64($l14 + 248, 0);
__storeI64($l14 + 256, 0);
__storeI64($l14 + 264, 0);
$t72 = __loadF64($l15 + 7816);
F1624::run(($l15 + 928) & 0xFFFFFFFF, $l4, ($l15 + 2120) & 0xFFFFFFFF, ($l15 + 2248) & 0xFFFFFFFF, $t72, $l9, $l10);
__copy($__bloodpdfEngineM, ($l15 + 1824) & 0xFFFFFFFF, ($l15 + 928) & 0xFFFFFFFF, 296);
$t73 = __loadI64($l15 + 1240);
$l27 = $t73;
$t74 = __loadI64($l15 + 1232);
$l28 = $t74;
$t75 = __loadI32($l15 + 1228);
$l29 = $t75;
$t76 = __loadI32($l15 + 1224);
$l16 = $t76;
__copy($__bloodpdfEngineM, ($l15 + 1536) & 0xFFFFFFFF, $l19, 288);
$l30 = $l28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l26 === $l28);
if ($t77) { break 2; }
$l4 = ($l26 & 0xFFFFFFFF);
$l26 = __add64($l26, 1);
$l31 = __mul32($l4, 472);
$l4 = ($l16 + $l31) & 0xFFFFFFFF;
$l12 = ($l4 + 408) & 0xFFFFFFFF;
$t78 = __loadI64((($l4 + 424) & 0xFFFFFFFF));
$l2 = $t78;
$t79 = __loadI64((($l4 + 416) & 0xFFFFFFFF));
$l11 = (int)(($l2 < -6917529027641081856));
$l32 = ($l11) ? ((__shru64($l2, 56)) & 31) : $t79;
$t80 = ($l32 === 0);
if ($t80) { continue 1; }
$t81 = !__ltu64($l23, $l21);
if ($t81) { break 7; }
$l1 = ($l32 & 0xFFFFFFFF);
$t82 = __loadI64($l14 + 304);
$l2 = $t82;
$l4 = 408;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l2 === 0);
if ($t83) { continue 2; }
do {
do {
$t84 = __loadI32($l14 + 296);
$l3 = ($t84 + $l4) & 0xFFFFFFFF;
$t85 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l17 = $t85;
$t86 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l17 < -6917529027641081856));
$t87 = ((($l13) ? ((__shru64($l17, 56)) & 31) : $t86) !== $l32);
if ($t87) { break 1; }
$t88 = __loadI32($l3);
$t89 = __loadI32($l12);
$t90 = F20::run(($l13) ? $l3 : $t88, ($l11) ? $l12 : $t89, $l1);
$t91 = ($t90 === 0);
if ($t91) { break 2; }
} while (false);
$l2 = __add64($l2, -1);
$l4 = ($l4 + 472) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t92 = __loadI64((($l3 + 56) & 0xFFFFFFFF));
$l2 = $t92;
do {
$t93 = ($l27 !== 0);
if ($t93) { break 1; }
__storeI64($l15 + 8144, 0);
__storeI64($l15 + 8160, 0);
__storeI64($l15 + 8152, $l30);
__storeI32($l15 + 8144, $l16);
F848::run(($l15 + 8144) & 0xFFFFFFFF, $l30, $l30, 3879617757);
$l29 = 0;
$t94 = __loadI32($l15 + 8144);
$l16 = $t94;
$t95 = __loadI64($l15 + 8160);
$l27 = $t95;
$t96 = __loadI64($l15 + 8152);
$l30 = $t96;
} while (false);
__storeI64((($l16 + $l31) & 0xFFFFFFFF) + 464, $l2);
continue 1;
}
} while (false);
$t97 = !__ltu64($l23, $l21);
if ($t97) { break 6; }
do {
$t98 = ($l20 !== 0);
if ($t98) { break 1; }
__storeI64($l15 + 8120, 0);
__storeI64($l15 + 8136, 0);
__storeI64($l15 + 8128, $l21);
__storeI32($l15 + 8120, $l22);
F847::run(($l15 + 8120) & 0xFFFFFFFF, $l21, $l21, 3879617757);
$t99 = __loadI64($l15 + 8136);
$l20 = $t99;
__storeI64($l15 + 696, $l20);
$t100 = __loadI64($l15 + 8128);
$l21 = $t100;
__storeI64($l15 + 688, $l21);
$t101 = __loadI32($l15 + 8120);
$l22 = $t101;
__storeI32($l15 + 680, $l22);
} while (false);
$l4 = ($l22 + $l24) & 0xFFFFFFFF;
F1634::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l15 + 1824) & 0xFFFFFFFF, 296);
__storeI64($l4 + 312, $l27);
__storeI64($l4 + 304, $l30);
__storeI32($l4 + 300, $l29);
__storeI32($l4 + 296, $l16);
__copy($__bloodpdfEngineM, ($l4 + 320) & 0xFFFFFFFF, ($l15 + 1536) & 0xFFFFFFFF, 288);
$l23 = $l25;
continue 1;
}
} while (false);
F918::run(($l15 + 2248) & 0xFFFFFFFF);
F918::run(($l15 + 5184) & 0xFFFFFFFF);
} while (false);
$l10 = 0.0;
$l9 = 0.0;
do {
$t102 = __loadI328U($l15 + 788);
$t103 = ($t102 < 2);
if ($t103) { break 1; }
$l9 = 0.0;
$t104 = __loadF64($l15 + 776);
$l8 = $t104;
$t105 = ($l8 < (0.0));
if ($t105) { break 1; }
$t106 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807));
if ($t106) { break 1; }
$l9 = (($l8 > (0.0))) ? $l8 : (0.0);
} while (false);
do {
$t107 = __loadI328U($l15 + 756);
$t108 = ($t107 < 2);
if ($t108) { break 1; }
$l10 = 0.0;
$t109 = __loadF64($l15 + 744);
$l8 = $t109;
$t110 = ($l8 < (0.0));
if ($t110) { break 1; }
$t111 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807));
if ($t111) { break 1; }
$l10 = (($l8 > (0.0))) ? $l8 : (0.0);
} while (false);
$l8 = 0.0;
$l7 = 0.0;
do {
$t112 = __loadI328U($l15 + 740);
$t113 = ($t112 < 2);
if ($t113) { break 1; }
$l7 = 0.0;
$t114 = __loadF64($l15 + 728);
$l6 = $t114;
$t115 = ($l6 < (0.0));
if ($t115) { break 1; }
$t116 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807));
if ($t116) { break 1; }
$l7 = (($l6 > (0.0))) ? $l6 : (0.0);
} while (false);
do {
$t117 = __loadI328U($l15 + 772);
$t118 = ($t117 < 2);
if ($t118) { break 1; }
$l8 = 0.0;
$t119 = __loadF64($l15 + 760);
$l6 = $t119;
$t120 = ($l6 < (0.0));
if ($t120) { break 1; }
$t121 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807));
if ($t121) { break 1; }
$l8 = (($l6 > (0.0))) ? $l6 : (0.0);
} while (false);
do {
$t122 = __loadI328U($l15 + 792);
$t123 = ($t122 !== 1);
if ($t123) { break 1; }
$t124 = __loadF64($l15 + 800);
$l6 = $t124;
$t125 = __loadF64($l15 + 904);
$t126 = __loadF64($l15 + 888);
$l10 = (($l9 + $l10) + $t125) + $t126;
do {
do {
$t127 = __loadI328U($l15 + 917);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = F55::run($l6, $l10);
$l10 = $t129;
break 2;
} while (false);
$l10 = $l6 + $l10;
} while (false);
$t130 = __loadF64($l15 + 824);
$t131 = __loadF64($l15 + 864);
$t132 = __loadI328U($l15 + 921);
$l4 = $t132;
$t133 = __loadF64($l15 + 848);
$t134 = __loadI328U($l15 + 919);
$l3 = $t134;
$t135 = $l10 + (($l4) ? (0.0) : $t131);
$l10 = ($l3) ? (0.0) : $t133;
$l9 = $t130 - ($t135 + $l10);
$t136 = $l3 & $l4;
if ($t136) { break 5; }
do {
$t137 = ($l4 === 0);
if ($t137) { break 1; }
__storeF64($l15 + 864, $l9);
break 7;
} while (false);
$l10 = $l10 + $l9;
break 6;
} while (false);
do {
$t138 = __loadI328U($l15 + 921);
$t139 = ($t138 === 0);
if ($t139) { break 1; }
__storeI64($l15 + 864, 0);
} while (false);
$l10 = 0.0;
$t140 = __loadI328U($l15 + 919);
$t141 = ($t140 !== 1);
if ($t141) { break 6; }
break 5;
} while (false);
F41::run(1939808878, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1939808878, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1939808878, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l9 * (0.5);
__storeF64($l15 + 864, $l10);
} while (false);
__storeF64($l15 + 848, $l10);
} while (false);
do {
do {
do {
do {
$t142 = __loadI328U($l15 + 808);
$t143 = ($t142 !== 1);
if ($t143) { break 1; }
$t144 = __loadF64($l15 + 816);
$l10 = $t144;
$t145 = __loadF64($l15 + 880);
$t146 = __loadF64($l15 + 896);
$l9 = (($l7 + $l8) + $t145) + $t146;
do {
do {
$t147 = __loadI328U($l15 + 917);
$t148 = ($t147 === 0);
if ($t148) { break 1; }
$t149 = F55::run($l10, $l9);
$l10 = $t149;
break 2;
} while (false);
$l10 = $l10 + $l9;
} while (false);
$t150 = __loadF64($l15 + 832);
$t151 = __loadF64($l15 + 840);
$t152 = __loadI328U($l15 + 918);
$l4 = $t152;
$t153 = __loadF64($l15 + 856);
$t154 = __loadI328U($l15 + 920);
$l3 = $t154;
$t155 = $l10 + (($l4) ? (0.0) : $t151);
$l10 = ($l3) ? (0.0) : $t153;
$l9 = $t150 - ($t155 + $l10);
$t156 = $l3 & $l4;
if ($t156) { break 2; }
do {
$t157 = ($l4 === 0);
if ($t157) { break 1; }
__storeF64($l15 + 840, $l9);
break 4;
} while (false);
$l10 = $l10 + $l9;
break 3;
} while (false);
do {
$t158 = __loadI328U($l15 + 918);
$t159 = ($t158 === 0);
if ($t159) { break 1; }
__storeI64($l15 + 840, 0);
} while (false);
$l10 = 0.0;
$t160 = __loadI328U($l15 + 920);
$t161 = ($t160 !== 1);
if ($t161) { break 3; }
break 2;
} while (false);
$l10 = $l9 * (0.5);
__storeF64($l15 + 840, $l10);
} while (false);
__storeF64($l15 + 856, $l10);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l15 + 360) & 0xFFFFFFFF, 568);
$__bloodpdfEngineG0 = ($l15 + 8192) & 0xFFFFFFFF;
}
}
