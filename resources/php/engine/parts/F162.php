<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F162 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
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
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
do {
do {
$t0 = __ltu64(128, $l4);
if ($t0) { break 1; }
$t1 = __loadI32($l5);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 152);
$t4 = !__ltu64($l2, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 144);
$l8 = ($t5 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t6 = __loadI328U($l8 + 26);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
do {
$t8 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l9 = $t8;
$t9 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$t10 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t9) === 0);
if ($t10) { break 1; }
$t11 = F1682::run($l0, $l2, $l3);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 2; }
} while (false);
$l10 = ($l0 + 192) & 0xFFFFFFFF;
$t13 = __loadI64($l3 + 32);
$l11 = $t13;
$l12 = 0;
$l13 = ($l1 + 216) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l11 === 0);
if ($t14) { break 2; }
$t15 = __loadI32($l3 + 24);
$l14 = $t15;
$t16 = __loadI32($l13);
F1271::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t16);
$l7 = 0;
$t17 = __loadI328U($l6 + 216);
$t18 = ($t17 !== 1);
if ($t18) { break 3; }
do {
$t19 = __loadI64($l6 + 232);
$l9 = $t19;
$t20 = __loadI64($l6 + 224);
$l15 = $t20;
$t21 = __ltu64($l9, $l15);
if ($t21) { break 1; }
$t22 = __loadI64($l0 + 208);
$l16 = $t22;
$t23 = __loadI64($l0 + 200);
$l17 = (int)(($l16 < -6917529027641081856));
$l16 = ($l17) ? ((__shru64($l16, 56)) & 31) : $t23;
$t24 = __ltu64($l16, $l9);
if ($t24) { break 1; }
$t25 = __loadI32($l0 + 192);
$l17 = ($l17) ? $l10 : $t25;
do {
$t26 = ($l15 === $l16);
if ($t26) { break 1; }
$t27 = __loadI328S((($l17 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t28 = (__s32($t27) <= __s32(4294967231));
if ($t28) { break 7; }
} while (false);
do {
$t29 = ($l9 === $l16);
if ($t29) { break 1; }
$t30 = __loadI328S((($l17 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = (__s32($t30) <= __s32(4294967231));
if ($t31) { break 6; }
} while (false);
$l18 = __sub64($l9, $l15);
$l14 = ($l14 + $l12) & 0xFFFFFFFF;
$t32 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l16 = $t32;
$t33 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l16 < -6917529027641081856));
$t34 = ($l18 !== (($l19) ? ((__shru64($l16, 56)) & 31) : $t33));
if ($t34) { break 4; }
do {
$t35 = ($l9 === $l15);
if ($t35) { break 1; }
$t36 = __loadI32($l14);
$t37 = F20::run(($l17 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l19) ? $l14 : $t36, ($l18 & 0xFFFFFFFF));
$t38 = $t37;
if ($t38) { break 5; }
} while (false);
$l11 = __add64($l11, -1);
$l12 = ($l12 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = __loadI64($l3 + 56);
$l20 = $t39;
$l21 = 0;
$l13 = ($l1 + 220) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t40 = ($l21 === $l20);
if ($t40) { break 1; }
$t41 = __loadI32($l3 + 48);
$l7 = $t41;
$t42 = __loadI32($l13);
F1271::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t42);
$t43 = __loadI328U($l6 + 216);
$t44 = ($t43 !== 1);
if ($t44) { break 4; }
do {
do {
$t45 = __loadI64($l6 + 224);
$l11 = $t45;
$t46 = __loadI64($l6 + 232);
$l9 = $t46;
$t47 = __ltu64($l9, $l11);
if ($t47) { break 1; }
$t48 = __loadI64($l0 + 208);
$l15 = $t48;
$t49 = __loadI64($l0 + 200);
$t50 = !__ltu64(((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t49), $l9);
if ($t50) { break 2; }
} while (false);
F41::run(1004004429, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F308::run(($l6 + 72) & 0xFFFFFFFF, $l10, $l11, $l9, 0, 2008008859);
$t51 = __loadI64($l6 + 88);
$l22 = $t51;
__storeI64($l6 + 208, $l22);
$t52 = __loadI64($l6 + 80);
$l9 = $t52;
__storeI64($l6 + 200, $l9);
$t53 = __loadI32($l6 + 76);
__storeI32($l6 + 196, $t53);
$t54 = __loadI32($l6 + 72);
$l12 = $t54;
__storeI32($l6 + 192, $l12);
$l7 = ($l7 + (__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t55 = __loadI64($l7 + 16);
$l15 = $t55;
$t56 = __loadI64($l7 + 8);
$l14 = (int)(($l15 < -6917529027641081856));
$l23 = ($l14) ? ((__shru64($l15, 56)) & 31) : $t56;
$l17 = (int)(($l22 < -6917529027641081856));
$l16 = ($l17) ? ((__shru64($l22, 56)) & 31) : $l9;
$t57 = __loadI32($l7);
$l19 = ($l14) ? $l7 : $t57;
$l12 = ($l17) ? (($l6 + 192) & 0xFFFFFFFF) : $l12;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = (int)(!__ltu64($l9, $l16));
$t58 = $l17;
if ($t58) { break 3; }
$l7 = ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t59 = ($l16 !== $l9);
if ($t59) { break 1; }
$l18 = $l16;
break 3;
} while (false);
do {
$t60 = __loadI648U($l7);
$l15 = $t60;
$t61 = __ltu64(32, $l15);
if ($t61) { break 1; }
$t62 = (((((__shru64(4294981120, $l15)) & 0xFFFFFFFF)) & 1) === 0);
if ($t62) { break 1; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 2;
} while (false);
break;
}
$l18 = $l9;
} while (false);
$l9 = (__ltu64($l18, $l16)) ? $l16 : $l18;
$l14 = ($l18 & 0xFFFFFFFF);
$l7 = ($l12 + $l14) & 0xFFFFFFFF;
$l15 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t63 = ($l9 === $l15);
if ($t63) { break 1; }
$t64 = __loadI648U($l7);
$l11 = $t64;
$t65 = __ltu64(32, $l11);
if ($t65) { break 2; }
$t66 = (((((__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0);
if ($t66) { break 2; }
$l9 = $l15;
} while (false);
$t67 = !__ltu64($l18, $l9);
if ($t67) { continue 3; }
$t68 = ((__sub64($l9, $l18)) !== $l23);
if ($t68) { continue 3; }
$t69 = F920::run(($l12 + $l14) & 0xFFFFFFFF, $l23, $l19, $l23);
$t70 = (($t69 & 1) === 0);
if ($t70) { continue 3; }
$t71 = ($l22 >= 1);
if ($t71) { break 6; }
break 8;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 1;
}
break;
}
} while (false);
$t72 = __loadI64($l3 + 80);
$l23 = $t72;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t73 = ($l18 === $l23);
if ($t73) { break 1; }
$t74 = __loadI328U($l8 + 26);
$t75 = ($t74 !== 1);
if ($t75) { break 7; }
$t76 = __loadI32($l8 + 16);
$l12 = $t76;
$t77 = ($l12 === 0);
if ($t77) { break 7; }
$t78 = __loadI32($l3 + 72);
$l17 = ($t78 + (__mul32((($l18 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t79 = __loadI328U($l8 + 27);
$l19 = $t79;
$t80 = __loadI32($l8 + 12);
$l14 = $t80;
$l7 = __mul32($l14, 12);
$l9 = $l12;
$l15 = $l14;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = ($l9 === 0);
if ($t81) { break 11; }
$t82 = __loadI64($l0 + 176);
$t83 = !__ltu64($l15, $t82);
if ($t83) { break 11; }
do {
do {
$t84 = __loadI64($l0 + 224);
$t85 = __loadI32($l0 + 168);
$l12 = ($t85 + $l7) & 0xFFFFFFFF;
$t86 = __loadI32($l12);
$l14 = $t86;
$t87 = !__ltu64($l14, $t84);
if ($t87) { break 1; }
$t88 = __loadI6432U((($l12 + 4) & 0xFFFFFFFF));
$l11 = $t88;
$t89 = __loadI6432U((($l12 + 8) & 0xFFFFFFFF));
$l16 = $t89;
$t90 = __loadI32($l0 + 216);
$t91 = F674::run(($t90 + (__mul32($l14, 24))) & 0xFFFFFFFF, $l17);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 1; }
$t93 = __loadI328U($l17 + 48);
$l13 = $t93;
$t94 = ($l13 === 0);
if ($t94) { break 9; }
$l9 = __add64($l16, $l11);
$t95 = __loadI64($l0 + 208);
$l15 = $t95;
$t96 = __loadI64($l0 + 200);
$l12 = (int)(($l15 < -6917529027641081856));
$l21 = ($l12) ? ((__shru64($l15, 56)) & 31) : $t96;
$l7 = (int)(__ltu64($l21, $l9));
$l15 = ($l7) ? 0 : $l9;
$l9 = ($l7) ? 0 : $l11;
$l14 = 1;
do {
do {
do {
$t97 = __loadI328U($l17 + 49);
$t98 = ($t97 + 4294967295) & 0xFFFFFFFF;
if ($t98 === 0) { break 3; } elseif ($t98 === 1) { break 2; } else { break 1; }
} while (false);
$t99 = $l19 & 1;
if ($t99) { break 1; }
__storeI64($l6 + 112, 0);
__storeI64($l6 + 104, 335);
__storeI32($l6 + 100, 0);
__storeI32($l6 + 96, 289506);
$t100 = F1018::run(($l6 + 96) & 0xFFFFFFFF, $l17);
$l14 = $t100;
break 2;
} while (false);
$l14 = 0;
} while (false);
$t101 = __ltu64($l15, $l9);
if ($t101) { break 2; }
$t102 = __loadI32($l10);
$l12 = ($l12) ? $l10 : $t102;
do {
$t103 = ($l9 === $l21);
if ($t103) { break 1; }
$t104 = __loadI328S((($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t105 = (__s32($t104) <= __s32(4294967231));
if ($t105) { break 5; }
} while (false);
do {
$t106 = ($l15 === $l21);
if ($t106) { break 1; }
$t107 = __loadI328S((($l12 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t108 = (__s32($t107) <= __s32(4294967231));
if ($t108) { break 6; }
} while (false);
F1676::run(($l6 + 48) & 0xFFFFFFFF, ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l7) ? 0 : $l16, 1722439437);
$t109 = __loadI64($l6 + 64);
$l9 = $t109;
__storeI64($l6 + 232, $l9);
$t110 = __loadI64($l6 + 56);
$l15 = $t110;
__storeI64($l6 + 224, $l15);
$t111 = __loadI32($l6 + 52);
$l7 = $t111;
__storeI32($l6 + 220, $l7);
$t112 = __loadI32($l6 + 48);
$l12 = $t112;
__storeI32($l6 + 216, $l12);
do {
$l14 = $l14 & 1;
$t113 = ($l14 === 0);
if ($t113) { break 1; }
$l19 = (int)(($l9 < 1));
F60::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
$t114 = __loadI64($l6 + 40);
$l9 = $t114;
$t115 = __loadI64($l6 + 32);
$l15 = $t115;
$t116 = __loadI32($l6 + 28);
$l7 = $t116;
$t117 = __loadI32($l6 + 24);
$l12 = $t117;
$t118 = $l19;
if ($t118) { break 1; }
F61::run(($l6 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 208, $l9);
__storeI64($l6 + 200, $l15);
__storeI32($l6 + 196, $l7);
__storeI32($l6 + 192, $l12);
$l7 = ($l17 + 24) & 0xFFFFFFFF;
do {
$t119 = ($l14 === 0);
if ($t119) { break 1; }
F60::run($l6, $l7);
$t120 = __loadI64($l6 + 16);
__storeI64($l6 + 136, $t120);
$t121 = __loadI64($l6 + 8);
__storeI64($l6 + 128, $t121);
$t122 = __loadI64($l6);
__storeI64($l6 + 120, $t122);
break 9;
} while (false);
$t123 = __loadI64($l7 + 16);
$l9 = $t123;
__storeI64($l6 + 136, $l9);
$t124 = __loadI64($l7 + 8);
__storeI64($l6 + 128, $t124);
$t125 = __loadI64($l7);
__storeI64($l6 + 120, $t125);
$t126 = ($l9 > 0);
if ($t126) { break 6; }
$t127 = ($l9 === -5764607523034234880);
if ($t127) { break 6; }
break 8;
} while (false);
$l9 = __add64($l9, -1);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 2;
} while (false);
break;
}
F41::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l6 + 120) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t128 = __loadI64((($l3 + 104) & 0xFFFFFFFF));
$l9 = $t128;
$t129 = (((int)(($l9 === 0))) === 0);
if ($t129) { break 1; }
$l7 = 1;
break 10;
} while (false);
$t130 = __loadI32($l3 + 96);
$t131 = F1688::run($l0, $l1, $l2, $t130, $l9, $l4, $l5);
$l7 = $t131;
break 9;
} while (false);
$t132 = __loadI64($l6 + 136);
__storeI64($l6 + 184, $t132);
$t133 = __loadI64($l6 + 128);
__storeI64($l6 + 176, $t133);
$t134 = __loadI64($l6 + 120);
__storeI64($l6 + 168, $t134);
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
do {
do {
$t135 = ($l13 + 4294967295) & 0xFFFFFFFF;
if ($t135 === 0) { break 6; } elseif ($t135 === 1) { break 1; } elseif ($t135 === 2) { break 2; } elseif ($t135 === 3) { break 3; } elseif ($t135 === 4) { break 4; } elseif ($t135 === 5) { break 5; } else { break 6; }
} while (false);
$t136 = __loadI64($l6 + 136);
$l9 = $t136;
$t137 = __loadI64($l6 + 128);
$t138 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t137) === 0);
if ($t138) { break 8; }
F64::run(($l6 + 144) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF);
do {
$t139 = __loadI64($l6 + 208);
$t140 = ($t139 < 1);
if ($t140) { break 1; }
F61::run(($l6 + 192) & 0xFFFFFFFF);
} while (false);
$t141 = __loadI32($l6 + 144);
$l12 = $t141;
$t142 = __loadI64($l6 + 152);
$l9 = $t142;
$t143 = F1067::run($l12, $l9, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t143;
$t144 = __loadI64($l6 + 160);
F69::run($l12, $l9, $t144);
$t145 = __loadI64($l6 + 184);
$t146 = ($t145 < 1);
if ($t146) { break 12; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
$t147 = (($l7 & 1) === 0);
if ($t147) { break 17; }
break 13;
} while (false);
$t148 = __loadI32($l6 + 192);
$t149 = __loadI64($l6 + 208);
$l9 = $t149;
$l7 = (int)(($l9 < -6917529027641081856));
$l12 = ($l7) ? (($l6 + 192) & 0xFFFFFFFF) : $t148;
$t150 = __loadI64($l6 + 200);
$l11 = ($l7) ? ((__shru64($l9, 56)) & 31) : $t150;
$t151 = __loadI64($l6 + 184);
$l15 = $t151;
$t152 = __loadI64($l6 + 176);
$l7 = (int)(($l15 < -6917529027641081856));
$l16 = ($l7) ? ((__shru64($l15, 56)) & 31) : $t152;
$t153 = ($l11 === $l16);
if ($t153) { break 5; }
break 6;
} while (false);
do {
$t154 = __loadI64($l6 + 136);
$l9 = $t154;
$t155 = __loadI64($l6 + 128);
$t156 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t155) === 0);
if ($t156) { break 1; }
$t157 = F165::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t157;
do {
$t158 = __loadI64($l6 + 184);
$t159 = ($t158 < 1);
if ($t159) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t160 = __loadI64($l6 + 208);
$t161 = ($t160 < 1);
if ($t161) { break 11; }
F61::run(($l6 + 192) & 0xFFFFFFFF);
$t162 = (($l7 & 1) === 0);
if ($t162) { break 16; }
break 12;
} while (false);
do {
$t163 = __loadI64($l6 + 184);
$t164 = ($t163 < 1);
if ($t164) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t165 = __loadI64($l6 + 208);
$t166 = ($t165 < 1);
if ($t166) { break 15; }
break 7;
} while (false);
do {
$t167 = __loadI64($l6 + 136);
$l9 = $t167;
$t168 = __loadI64($l6 + 128);
$t169 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t168) === 0);
if ($t169) { break 1; }
$t170 = F76::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t170;
do {
$t171 = __loadI64($l6 + 184);
$t172 = ($t171 < 1);
if ($t172) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t173 = __loadI64($l6 + 208);
$t174 = ($t173 < 1);
if ($t174) { break 10; }
F61::run(($l6 + 192) & 0xFFFFFFFF);
$t175 = (($l7 & 1) === 0);
if ($t175) { break 15; }
break 11;
} while (false);
do {
$t176 = __loadI64($l6 + 184);
$t177 = ($t176 < 1);
if ($t177) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t178 = __loadI64($l6 + 208);
$t179 = ($t178 < 1);
if ($t179) { break 14; }
break 6;
} while (false);
do {
$t180 = __loadI64($l6 + 136);
$l9 = $t180;
$t181 = __loadI64($l6 + 128);
$t182 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t181) === 0);
if ($t182) { break 1; }
$t183 = F210::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t183;
do {
$t184 = __loadI64($l6 + 184);
$t185 = ($t184 < 1);
if ($t185) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t186 = __loadI64($l6 + 208);
$t187 = ($t186 < 1);
if ($t187) { break 9; }
F61::run(($l6 + 192) & 0xFFFFFFFF);
$t188 = (($l7 & 1) === 0);
if ($t188) { break 14; }
break 10;
} while (false);
do {
$t189 = __loadI64($l6 + 184);
$t190 = ($t189 < 1);
if ($t190) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t191 = __loadI64($l6 + 208);
$t192 = ($t191 < 1);
if ($t192) { break 13; }
break 5;
} while (false);
$t193 = __loadI64($l6 + 208);
$l9 = $t193;
$t194 = __loadI64($l6 + 200);
$l12 = (int)(($l9 < -6917529027641081856));
$l11 = ($l12) ? ((__shru64($l9, 56)) & 31) : $t194;
$t195 = __loadI64($l6 + 184);
$l15 = $t195;
$t196 = __loadI64($l6 + 176);
$l7 = (int)(($l15 < -6917529027641081856));
$t197 = ($l11 === (($l7) ? ((__shru64($l15, 56)) & 31) : $t196));
if ($t197) { break 5; }
$l7 = 0;
break 6;
} while (false);
do {
$t198 = ($l11 === 0);
if ($t198) { break 1; }
$t199 = __loadI32($l6 + 168);
$t200 = F20::run($l12, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t199, ($l11 & 0xFFFFFFFF));
$t201 = $t200;
if ($t201) { break 2; }
} while (false);
do {
$t202 = ($l15 < 1);
if ($t202) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
$t203 = __loadI64($l6 + 208);
$l9 = $t203;
} while (false);
$t204 = ($l9 < 1);
if ($t204) { break 7; }
F61::run(($l6 + 192) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t205 = F165::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$t206 = (($t205 & 1) === 0);
if ($t206) { break 1; }
$t207 = !__ltu64($l16, $l11);
if ($t207) { break 2; }
do {
$t208 = ($l15 < 1);
if ($t208) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
$t209 = __loadI64($l6 + 208);
$l9 = $t209;
} while (false);
$t210 = __loadI328U((($l12 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t210;
do {
$t211 = ($l9 < 1);
if ($t211) { break 1; }
F61::run(($l6 + 192) & 0xFFFFFFFF);
} while (false);
$t212 = (($l7 & 255) !== 45);
if ($t212) { break 12; }
break 8;
} while (false);
do {
$t213 = ($l15 < 1);
if ($t213) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
$t214 = __loadI64($l6 + 208);
$l9 = $t214;
} while (false);
$t215 = ($l9 < 1);
if ($t215) { break 11; }
break 3;
} while (false);
do {
$t216 = ($l15 < 1);
if ($t216) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
$t217 = __loadI64($l6 + 208);
$l9 = $t217;
} while (false);
$t218 = ($l9 < 1);
if ($t218) { break 10; }
break 2;
} while (false);
do {
$t219 = __loadI64($l6 + 184);
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t221 = __loadI64($l6 + 208);
$t222 = ($t221 < 1);
if ($t222) { break 9; }
} while (false);
F61::run(($l6 + 192) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t223 = (((int)(($l11 === 0))) === 0);
if ($t223) { break 1; }
$l7 = 1;
break 2;
} while (false);
$t224 = __loadI32($l6 + 192);
$t225 = __loadI32($l6 + 168);
$t226 = F20::run(($l12) ? (($l6 + 192) & 0xFFFFFFFF) : $t224, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t225, ($l11 & 0xFFFFFFFF));
$l7 = (int)(($t226 === 0));
} while (false);
do {
$t227 = ($l15 < 1);
if ($t227) { break 1; }
F61::run(($l6 + 120) & 0xFFFFFFFF);
$t228 = __loadI64($l6 + 208);
$l9 = $t228;
} while (false);
$t229 = ($l9 < 1);
if ($t229) { break 1; }
F61::run(($l6 + 192) & 0xFFFFFFFF);
$t230 = ($l7 === 0);
if ($t230) { break 6; }
break 2;
} while (false);
$t231 = (($l7 & 1) === 0);
if ($t231) { break 5; }
} while (false);
$l18 = __add64($l18, 1);
continue 1;
}
} while (false);
$t232 = ($l22 < 1);
if ($t232) { break 2; }
} while (false);
F61::run(($l6 + 192) & 0xFFFFFFFF);
$t233 = ($l17 === 0);
if ($t233) { break 2; }
} while (false);
$l7 = 0;
break 3;
} while (false);
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F46::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
