<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F234 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 3296) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = __loadF64($l4 + 24);
$l13 = $t0;
$t1 = F235::run($l1, $l2, $l13);
$l14 = $t1;
$t2 = F236::run($l1, $l2, $l13);
$l15 = $t2;
$l16 = 0.0;
do {
$t3 = __loadI328U($l7 + 120);
$l17 = $t3;
$t4 = ($l17 !== 1);
if ($t4) { break 1; }
$t5 = __loadF64($l7);
$l16 = $t5;
} while (false);
$l15 = -$l15;
$l18 = 0;
$l19 = 0;
do {
$t6 = ($l2 < 14);
if ($t6) { break 1; }
$t7 = __loadI64($l1 + 32);
$l19 = (int)(__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t7));
} while (false);
$l20 = $l8 + $l16;
$t8 = __loadF64($l7 + 88);
$l16 = $t8;
$t9 = __loadF64($l7 + 32);
$t10 = __loadF64($l7 + 40);
$t11 = __loadF64($l7 + 48);
$t12 = __loadF64($l7 + 56);
$t13 = __loadF64($l7 + 64);
$t14 = __loadF64($l7 + 72);
$t15 = F228::run($l19, $l4, $l14, $l15, $t9, $t10, $t11, $t12, $t13, $t14, $l9);
$t16 = __loadF64($l9 + 16);
$l21 = $t15 + $t16;
$t17 = __loadF64($l7 + 96);
$l22 = $t17;
do {
$t18 = __loadI328U($l9 + 72);
$t19 = $t18;
if ($t19) { break 1; }
$t20 = __loadI328U($l4 + 59);
$l18 = (int)((($t20 | 4294967288) < 4294967294));
} while (false);
$l20 = $l20 + $l16;
$l21 = $l21 + $l22;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t21 = __loadI3216U($l4 + 48);
$l23 = $t21;
$t22 = ($l23 === 0);
if ($t22) { break 1; }
$l24 = $l2;
$l25 = __add64($l24, -14);
$t23 = __ltu64($l24, $l25);
if ($t23) { break 3; }
$t24 = __loadI64($l1 + 32);
$l24 = $t24;
$t25 = !__ltu64($l25, $l24);
if ($t25) { break 4; }
$t26 = __loadI32($l1 + 24);
$l19 = $t26;
$l26 = ($l25 & 0xFFFFFFFF);
do {
$t27 = __loadI64($l1 + 40);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l12 + 336, 0);
__storeI64($l12 + 352, 0);
__storeI64($l12 + 344, $l24);
__storeI32($l12 + 336, $l19);
F237::run(($l12 + 336) & 0xFFFFFFFF, $l24, $l24, 1076341059);
$t29 = __loadI32($l12 + 336);
$l19 = $t29;
__storeI32($l1 + 24, $l19);
$t30 = __loadI64($l12 + 344);
__storeI64($l1 + 32, $t30);
$t31 = __loadI64($l12 + 352);
__storeI64($l1 + 40, $t31);
} while (false);
$l27 = ($l12 + 96) & 0xFFFFFFFF;
$l28 = ($l12 + 144) & 0xFFFFFFFF;
F238::run(($l12 + 360) & 0xFFFFFFFF, $l3, 0);
$t32 = __loadI32($l12 + 360);
$l29 = $t32;
$l30 = ($l19 + (__mul32($l26, 1384))) & 0xFFFFFFFF;
do {
do {
$t33 = __loadI64($l12 + 368);
$t34 = __loadI64($l3 + 16);
$l25 = $t34;
$t35 = __loadI64($l3 + 8);
$l19 = (int)(($l25 < -6917529027641081856));
$l31 = ($l19) ? ((__shru64($l25, 56)) & 31) : $t35;
$t36 = __ltu64($t33, $l31);
if ($t36) { break 1; }
$t37 = F239::run($l30, $l23, $l29);
$l19 = $t37;
break 2;
} while (false);
$t38 = __loadI32($l3);
$l32 = ($l19) ? $l3 : $t38;
$l33 = ($l31 & 0xFFFFFFFF);
$l34 = 0;
$t39 = __loadI64($l30 + 1128);
$l35 = $t39;
$l25 = $l35;
$l19 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l25 === 0);
if ($t40) { break 2; }
do {
$t41 = __loadI32($l30 + 1120);
$l26 = ($t41 + $l19) & 0xFFFFFFFF;
$t42 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l24 = $t42;
$t43 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l36 = (int)(($l24 < -6917529027641081856));
$t44 = ((($l36) ? ((__shru64($l24, 56)) & 31) : $t43) !== $l31);
if ($t44) { break 1; }
$t45 = __loadI32($l26);
$t46 = F20::run(($l36) ? $l26 : $t45, $l32, $l33);
$t47 = ($t46 === 0);
if ($t47) { break 4; }
} while (false);
$l25 = __add64($l25, -1);
$l19 = ($l19 + 24) & 0xFFFFFFFF;
$l34 = ($l34 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t48 = __loadI64($l3 + 16);
$l25 = $t48;
__storeI64($l12 + 376, $l25);
$t49 = __loadI64($l3 + 8);
__storeI64($l12 + 368, $t49);
$t50 = __loadI64($l3);
__storeI64($l12 + 360, $t50);
do {
do {
$t51 = ($l25 > 0);
if ($t51) { break 1; }
$t52 = ($l25 !== -5764607523034234880);
if ($t52) { break 2; }
} while (false);
F179::run(($l12 + 360) & 0xFFFFFFFF);
} while (false);
$l34 = ($l35 & 0xFFFFFFFF);
$t53 = __loadI32($l30 + 1120);
$l19 = $t53;
do {
$t54 = __loadI64($l30 + 1136);
$l25 = $t54;
$t55 = __ltu64($l35, $l25);
if ($t55) { break 1; }
F68::run(($l12 + 32) & 0xFFFFFFFF, $l19, $l35, $l25, 24, 4234872181);
$t56 = __loadI32($l12 + 32);
$l19 = $t56;
$t57 = __loadI64($l12 + 40);
$l25 = $t57;
__storeI64($l30 + 1120, 0);
__storeI64($l30 + 1136, $l25);
__storeI32($l30 + 1120, $l19);
} while (false);
__storeI64($l30 + 1128, __add64($l35, 1));
$l19 = ($l19 + (__mul32($l34, 24))) & 0xFFFFFFFF;
$t58 = __loadI64($l12 + 376);
__storeI64($l19 + 16, $t58);
$t59 = __loadI64($l12 + 368);
__storeI64($l19 + 8, $t59);
$t60 = __loadI64($l12 + 360);
__storeI64($l19, $t60);
} while (false);
do {
$t61 = ((($l29 + 4294840320) & 0xFFFFFFFF) > 2815);
if ($t61) { break 1; }
__storeI328($l30 + 1374, 1);
} while (false);
$t62 = F240::run($l30, $l23, $l34 | 1073741824, 65535);
$l19 = $t62;
} while (false);
$t63 = __loadF64($l4 + 32);
$l22 = $t63;
$t64 = F241::run($l1, $l2, $l23, $l13, $l22);
$l37 = $t64;
F68::run(($l12 + 16) & 0xFFFFFFFF, 0, 0, 0, 2, 1076341059);
$t65 = __loadI64($l12 + 24);
$l25 = $t65;
$t66 = __loadI32($l12 + 16);
$l26 = $t66;
__storeI3216($l26, $l19);
__storeI64($l12 + 128, 1);
__storeI32($l12 + 124, 0);
__storeI64($l12 + 136, $l25);
__storeI32($l12 + 120, $l26);
__fill($__bloodpdfEngineM, ($l12 + 48) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, $l28, 0, 48);
$t67 = __loadI64($l3 + 16);
__storeI64($l27 + 16, $t67);
$t68 = __loadI64($l3);
__storeI64($l27, $t68);
$t69 = __loadI64($l3 + 8);
__storeI64($l27 + 8, $t69);
$t70 = __loadI32($l4 + 52);
__storeI32($l12 + 269, $t70);
do {
do {
$t71 = __loadI64($l12 + 112);
$l25 = $t71;
$t72 = ($l25 > 0);
if ($t72) { break 1; }
$t73 = ($l25 !== -5764607523034234880);
if ($t73) { break 2; }
} while (false);
F179::run($l27);
} while (false);
do {
$t74 = ($l13 <= (0.0));
if ($t74) { break 1; }
$l13 = (__fdiv((\floor((($l13 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
__storeI32($l12 + 260, 0);
__storeI32($l12 + 256, $l2);
__storeF64($l12 + 200, $l21);
__storeF64($l12 + 192, $l20);
__storeI328($l12 + 274, 1);
__storeF64($l12 + 232, $l37);
__storeI64($l12 + 224, 0);
__storeF64($l12 + 216, $l22);
__storeF64($l12 + 208, $l13);
__storeI32($l12 + 265, 0);
__storeI328($l12 + 264, 0);
__storeI64($l12 + 240, 0);
__storeI64($l12 + 248, 0);
__storeI32($l12 + 275, 0);
__storeI328($l12 + 279, 0);
__storeI328($l12 + 273, $l18);
$t75 = __loadI328U($l4 + 64);
__storeI328($l12 + 280, $t75);
$t76 = F242::run(($l0 + 1632) & 0xFFFFFFFF, ($l12 + 48) & 0xFFFFFFFF);
$l19 = $t76;
F98::run(($l12 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$l34 = ($l0 + 1632) & 0xFFFFFFFF;
$t77 = __loadF64($l4 + 32);
$t78 = __loadF64($l4 + 40);
$t79 = __loadI328U($l4 + 57);
$t80 = __loadI328U($l4 + 64);
$t81 = F243::run($l1, $l34, $l2, $l3, $l13, ($l4 + 52) & 0xFFFFFFFF, $l20, $l21, $t77, $t78, $l18, $t79, $t80);
$l19 = $t81;
do {
$t82 = __loadI328U($l9 + 73);
$t83 = ($t82 !== 1);
if ($t83) { break 1; }
F244::run($l34, $l19, $l3);
} while (false);
$t84 = __loadI3216U($l4 + 50);
$l26 = $t84;
do {
$t85 = __loadI328U($l4 + 63);
$l36 = $t85;
$t86 = $l36;
if ($t86) { break 1; }
$t87 = (($l26 & 65535) === 0);
if ($t87) { break 2; }
} while (false);
F245::run($l34, $l19, $l36, __fdiv(((float)__s32((__s16_32($l26 & 65535)))), (2000.0)));
} while (false);
$l34 = ($l0 + 1632) & 0xFFFFFFFF;
$t88 = __loadI32($l7 + 108);
F225::run($l34, $l19, $t88);
do {
$t89 = __loadI32($l7 + 112);
$l26 = $t89;
$t90 = ($l26 === 4294967295);
if ($t90) { break 1; }
$t91 = __loadI64($l0 + 3128);
$l25 = $t91;
$t92 = !__ltu64($l26, $l25);
if ($t92) { break 1; }
$t93 = __loadI32($l0 + 3120);
$l36 = $t93;
$t94 = __loadI32((($l36 + (__mul32($l26, 224))) & 0xFFFFFFFF) + 208);
$t95 = ($t94 !== 4294967295);
if ($t95) { break 1; }
do {
$t96 = __loadI64($l0 + 3136);
$t97 = ($t96 !== 0);
if ($t97) { break 1; }
__storeI64($l12 + 312, 0);
__storeI64($l12 + 328, 0);
__storeI64($l12 + 320, $l25);
__storeI32($l12 + 312, $l36);
F246::run(($l12 + 312) & 0xFFFFFFFF, $l25, $l25, 451675573);
$t98 = __loadI32($l12 + 312);
$l36 = $t98;
__storeI32($l0 + 3120, $l36);
$t99 = __loadI64($l12 + 320);
__storeI64($l0 + 3128, $t99);
$t100 = __loadI64($l12 + 328);
__storeI64($l0 + 3136, $t100);
} while (false);
__storeI32((($l36 + (__mul32($l26, 224))) & 0xFFFFFFFF) + 208, $l19);
} while (false);
do {
$t101 = __loadI32($l7 + 116);
$l26 = $t101;
$t102 = ($l26 === 4294967295);
if ($t102) { break 1; }
$t103 = __loadI64($l0 + 3128);
$l25 = $t103;
$t104 = !__ltu64($l26, $l25);
if ($t104) { break 1; }
$t105 = __loadI32($l0 + 3120);
$l36 = $t105;
$t106 = __loadI32((($l36 + (__mul32($l26, 224))) & 0xFFFFFFFF) + 212);
$t107 = ($t106 !== 4294967295);
if ($t107) { break 1; }
do {
$t108 = __loadI64($l0 + 3136);
$t109 = ($t108 !== 0);
if ($t109) { break 1; }
__storeI64($l12 + 288, 0);
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 288, $l36);
F246::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 451675573);
$t110 = __loadI32($l12 + 288);
$l36 = $t110;
__storeI32($l0 + 3120, $l36);
$t111 = __loadI64($l12 + 296);
__storeI64($l0 + 3128, $t111);
$t112 = __loadI64($l12 + 304);
__storeI64($l0 + 3136, $t112);
} while (false);
__storeI32((($l36 + (__mul32($l26, 224))) & 0xFFFFFFFF) + 212, $l19);
} while (false);
do {
$t113 = F176::run($l34, $l19);
$l13 = $t113;
$t114 = ($l13 > (0.0));
if ($t114) { break 1; }
$t115 = __loadF64($l7 + 80);
$l13 = $t115;
} while (false);
do {
$t116 = __loadI328U($l4 + 56);
$t117 = ($t116 === 0);
if ($t117) { break 1; }
$t118 = __loadF64($l7);
$t119 = __loadF64($l7 + 8);
$l13 = (($l8 + $l13) + $t118) + $t119;
break 10;
} while (false);
$l16 = $l8 + $l16;
do {
$t120 = ($l17 === 0);
if ($t120) { break 1; }
$t121 = __loadF64($l7 + 16);
$t122 = __loadF64($l7 + 24);
$t123 = __loadF64($l7);
$t124 = __loadF64($l7 + 8);
$l22 = ($l13 + $t123) + $t124;
$t125 = __loadF64($l9 + 40);
F247::run($l0, $l5, $l6, $l16, $l20, $l21, $l14, $l15, $t121, $t122, $l22, $l13, $l19, 1, $t125, $l10);
$l13 = $l22;
break 9;
} while (false);
$t126 = __loadI32($l7 + 104);
$l26 = $t126;
$t127 = ($l26 === 4294967295);
if ($t127) { break 4; }
$t128 = __loadI64($l0 + 264);
$l25 = $l26;
$t129 = !__ltu64($l25, $t128);
if ($t129) { break 3; }
do {
$t130 = __loadI32($l0 + 256);
$l34 = ($t130 + (__mul32($l26, 2936))) & 0xFFFFFFFF;
$t131 = F248::run($l34, 1000.0);
$t132 = $t131 & 1;
if ($t132) { break 1; }
$t133 = __loadI328U($l34 + 2851);
$t134 = ($t133 === 2);
if ($t134) { break 6; }
} while (false);
do {
$t135 = __loadI64($l0 + 3216);
$l24 = $t135;
$t136 = (($l24 & 255) !== 1);
if ($t136) { break 1; }
$t137 = ($l26 !== (((__shru64($l24, 32)) & 0xFFFFFFFF)));
if ($t137) { break 1; }
$t138 = __loadI32($l0 + 3224);
$l26 = $t138;
break 6;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 360) & 0xFFFFFFFF, $l34, 2936);
F167::run(($l12 + 360) & 0xFFFFFFFF);
__storeI32($l12 + 3200, 0);
__storeI328($l12 + 3211, 2);
do {
$t139 = __loadI328U($l12 + 784);
$t140 = ($t139 !== 1);
if ($t140) { break 1; }
F249::run(($l12 + 784) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 784, 0);
do {
$t141 = __loadI328U($l12 + 536);
$t142 = ($t141 !== 1);
if ($t142) { break 1; }
F250::run(($l12 + 536) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 536, 0);
do {
$t143 = __loadI64($l12 + 2776);
$t144 = ($t143 < 1);
if ($t144) { break 1; }
F61::run(($l12 + 2760) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 2764, 0);
__storeI32($l12 + 2760, 309776);
__storeI64($l12 + 2772, 0);
__storeI32($l12 + 2780, 0);
$t145 = __loadI32($l12 + 2784);
$t146 = __loadI64($l12 + 2792);
$t147 = __loadI64($l12 + 2800);
F251::run($t145, $t146, $t147);
__storeI64($l12 + 2800, 0);
__storeI64($l12 + 2792, 0);
__storeI64($l12 + 2784, 0);
$l7 = ($l12 + 2016) & 0xFFFFFFFF;
do {
$t148 = __loadI64($l12 + 2032);
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$t150 = __loadI6432U($l12 + 2016);
F70::run($t150);
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
__storeI64($l12 + 2880, 0);
__storeI64($l12 + 2887, 0);
__storeI64($l12 + 2896, 0);
__storeI64($l12 + 2903, 0);
__storeI64($l12 + 2912, 0);
__storeI64($l12 + 2919, 0);
__storeI64($l12 + 2928, 0);
__storeI64($l12 + 2935, 0);
__storeI64($l12 + 864, 0);
__storeI64($l12 + 872, 0);
__storeI64($l12 + 880, 0);
__storeI64($l12 + 888, 0);
__storeI64($l12 + 920, 0);
__storeI64($l12 + 912, 0);
__storeI64($l12 + 904, -4647714812233515008);
__storeI64($l12 + 896, -4647714812233515008);
__storeI64($l12 + 1920, 0);
__storeI64($l12 + 1928, 0);
__storeI328($l12 + 1936, 1);
__storeI64($l12 + 1944, 0);
__storeI64($l12 + 1952, 0);
__storeI328($l12 + 1960, 1);
__storeI64($l12 + 1968, 0);
__storeI64($l12 + 1976, 0);
__storeI328($l12 + 1984, 1);
__storeI64($l12 + 1992, 0);
__storeI64($l12 + 2000, 0);
__storeI328($l12 + 2008, 1);
__storeI64($l12 + 1824, 0);
__storeI64($l12 + 1832, 0);
__storeI328($l12 + 1840, 1);
__storeI64($l12 + 1848, 0);
__storeI64($l12 + 1856, 0);
__storeI64($l12 + 1872, 0);
__storeI328($l12 + 1864, 1);
__storeI64($l12 + 1880, 0);
__storeI64($l12 + 1896, 0);
__storeI328($l12 + 1888, 1);
__storeI64($l12 + 1904, 0);
__storeI64($l12 + 2944, 0);
__storeI328($l12 + 1912, 1);
__storeI64($l12 + 2951, 0);
__storeI328($l12 + 3216, 0);
__storeI3216($l12 + 3214, 0);
do {
do {
$t151 = __loadI328U($l34 + 2875);
$t152 = $t151;
if ($t152) { break 1; }
$t153 = __loadI328U($l34 + 2876);
$t154 = $t153;
if ($t154) { break 1; }
$t155 = __loadI328U($l34 + 2877);
$t156 = ($t155 !== 1);
if ($t156) { break 2; }
} while (false);
__storeI328($l12 + 3237, 0);
__storeI3216($l12 + 3235, 0);
__storeI32($l12 + 3164, $l26);
} while (false);
$t157 = F168::run($l0, ($l12 + 360) & 0xFFFFFFFF);
$l26 = $t157;
__storeI32($l0 + 3224, $l26);
__storeI64($l0 + 3216, ($l25 << (32 & 63)) | 1);
break 5;
} while (false);
F38::run(538170529, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(538170529, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1022440117, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t158 = __loadI64($l6 + 16);
$l25 = $t158;
$t159 = __loadI64($l6 + 8);
$t160 = (((($l25 < -6917529027641081856)) ? ((__shru64($l25, 56)) & 31) : $t159) !== 0);
if ($t160) { break 1; }
$t161 = __loadI328U($l7 + 121);
$t162 = $t161;
if ($t162) { break 1; }
$t163 = __loadI32($l11);
$l26 = $t163;
$t164 = __loadI64($l11 + 8);
$l25 = $t164;
$t165 = __loadI64($l11 + 16);
$l24 = $t165;
$t166 = !__ltu64($l25, $l24);
if ($t166) { break 3; }
break 4;
} while (false);
$t167 = __loadI32($l0 + 304);
$l26 = $t167;
} while (false);
$t168 = __loadF64($l9 + 40);
F247::run($l0, $l26, $l6, $l16, $l20, $l21, $l14, $l15, 0.0, 0.0, $l13, $l13, $l19, 1, $t168, $l10);
break 3;
} while (false);
F68::run($l12, $l26, $l25, $l24, 4, 451675573);
$t169 = __loadI32($l12);
$l26 = $t169;
$t170 = __loadI64($l12 + 8);
$l24 = $t170;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l24);
__storeI32($l11, $l26);
} while (false);
__storeI64($l11 + 8, __add64($l25, 1));
__storeI32((($l26 + (((($l25 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
} while (false);
$l13 = $l8 + $l13;
} while (false);
$__bloodpdfEngineG0 = ($l12 + 3296) & 0xFFFFFFFF;
return $l13;
}
}
