<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1715 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l26 = 0.0;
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
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
$t0 = ($l6 === 0);
if ($t0) { break 1; }
$t1 = (($l7 & 65535) === 0);
if ($t1) { break 1; }
$l11 = ($l8 + 14) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 600);
$l12 = $t2;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = -1;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = ($l11 + (__mul32((($l13 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l23;
$l15 = $l13;
$t3 = ($l9 === $l15);
if ($t3) { break 2; }
$t4 = __loadI328U($l24);
$t5 = ($t4 !== 1);
if ($t5) { break 6; }
$l13 = __add64($l15, 1);
$l23 = ($l24 + 20) & 0xFFFFFFFF;
$t6 = __loadI3216U((($l24 + 4294967294) & 0xFFFFFFFF));
$t7 = ($t6 === 65535);
if ($t7) { continue 1; }
break;
}
do {
$t8 = __ltu64($l21, $l20);
if ($t8) { break 1; }
$t9 = ($l21 === -1);
if ($t9) { break 4; }
F68::run(($l10 + 32) & 0xFFFFFFFF, $l14, $l21, $l20, 8, 3212469863);
$t10 = __loadI32($l10 + 32);
$l14 = $t10;
$t11 = __loadI64($l10 + 40);
$l20 = $t11;
} while (false);
__storeI64((($l14 + (((($l21 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
do {
$t12 = __ltu64($l18, $l19);
if ($t12) { break 1; }
$t13 = ($l18 === -1);
if ($t13) { break 3; }
F68::run(($l10 + 16) & 0xFFFFFFFF, $l17, $l18, $l19, 8, 3212469863);
$t14 = __loadI32($l10 + 16);
$l17 = $t14;
$t15 = __loadI64($l10 + 24);
$l19 = $t15;
} while (false);
$l21 = __add64($l21, 1);
__storeI64((($l17 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l18 = __add64($l18, 1);
$t16 = ($l12 === 0);
if ($t16) { continue 7; }
$l15 = -1;
$t17 = __loadI3216U((($l24 + 4294967282) & 0xFFFFFFFF) + 12);
$l24 = $t17;
$t18 = !__ltu64($l24, $l12);
if ($t18) { continue 8; }
$t19 = __loadI32($l0 + 592);
$t20 = __loadI64((($t19 + (($l24 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t20 | $l22;
continue 8;
} while (false);
$t21 = ($l21 === 0);
if ($t21) { break 3; }
do {
$l25 = (int)(($l12 === 0));
$t22 = $l25;
if ($t22) { break 1; }
$t23 = ($l22 === 0);
if ($t23) { break 4; }
} while (false);
$l26 = __fdiv((1000.0), ((float)($l7 & 65535)));
$l27 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l13 = $l27;
$t24 = !__ltu64($l13, $l6);
if ($t24) { break 1; }
$l28 = ($l5 + (__mul32((($l13 & 0xFFFFFFFF)), 44))) & 0xFFFFFFFF;
$l24 = ($l28 + 24) & 0xFFFFFFFF;
$t25 = __loadI3216U($l28 + 24);
$l23 = $t25;
$l27 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t26 = ($l6 !== $l27);
if ($t26) { break 1; }
$l27 = $l6;
break 4;
} while (false);
$t27 = __loadI3216U($l24);
$t28 = ($t27 !== ($l23 & 65535));
if ($t28) { break 3; }
$l24 = ($l24 + 44) & 0xFFFFFFFF;
$l27 = __add64($l27, 1);
continue 1;
}
} while (false);
do {
$t29 = ($l19 === 0);
if ($t29) { break 1; }
F70::run($l17);
} while (false);
$t30 = (((int)(($l20 === 0))) === 0);
if ($t30) { break 8; }
break 11;
} while (false);
$l29 = 1 << ($l23 & 63);
do {
$t31 = $l25;
if ($t31) { break 1; }
$t32 = (($l29 & $l22) === 0);
if ($t32) { continue 2; }
} while (false);
$l30 = 0;
$l15 = (__ltu64($l6, $l27)) ? $l6 : $l27;
$l13 = __sub64($l15, $l13);
$l31 = (__ltu64($l15, $l13)) ? 0 : $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l30;
$t33 = ($l15 === $l21);
if ($t33) { continue 2; }
do {
$l24 = ((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t34 = __loadI64((($l14 + $l24) & 0xFFFFFFFF));
$l16 = $t34;
$t35 = __ltu64($l16, $l9);
if ($t35) { break 1; }
F41::run(1606234931, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l30 = __add64($l15, 1);
$l32 = ($l8 + (__mul32((($l16 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$l11 = ($l32 + 12) & 0xFFFFFFFF;
$t36 = __loadI3216U($l11);
$l23 = $t36;
do {
$t37 = $l25;
if ($t37) { break 1; }
$t38 = !__ltu64($l23, $l12);
if ($t38) { break 1; }
$t39 = __loadI32($l0 + 592);
$t40 = __loadI64((($t39 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t41 = (($t40 & $l29) === 0);
if ($t41) { continue 2; }
} while (false);
$l33 = ($l17 + $l24) & 0xFFFFFFFF;
$l7 = ($l32 + 14) & 0xFFFFFFFF;
$l13 = $l31;
$l24 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l13 === 0);
if ($t42) { continue 2; }
do {
do {
$t43 = __loadI3216U((($l24 + 32) & 0xFFFFFFFF));
$t44 = ($l23 < $t43);
if ($t44) { break 1; }
$t45 = __loadI3216U((($l24 + 34) & 0xFFFFFFFF));
$t46 = ($l23 > $t45);
if ($t46) { break 1; }
$t47 = __loadI3216U((($l24 + 26) & 0xFFFFFFFF));
$l34 = $t47;
$t48 = __loadI3216U((($l24 + 28) & 0xFFFFFFFF));
$l35 = $t48;
$t49 = __loadI3216U($l11);
$t50 = __loadI328U($l7);
$t51 = F1668::run($l0, $l1, $l2, $l3, $l4, $l34, $l35, $t49, $t50);
$t52 = $t51 & 1;
if ($t52) { break 1; }
$t53 = __loadI6432U((($l24 + 16) & 0xFFFFFFFF));
$l36 = $t53;
$t54 = __loadI6432U((($l24 + 12) & 0xFFFFFFFF));
$l37 = $t54;
$t55 = __loadI6416U((($l24 + 30) & 0xFFFFFFFF));
$l38 = $t55;
$t56 = __loadI6432U((($l24 + 20) & 0xFFFFFFFF));
$l39 = $t56;
do {
do {
do {
$t57 = __loadI328U((($l24 + 40) & 0xFFFFFFFF));
$l40 = $t57;
$t58 = (($l40 & 254) === 4);
if ($t58) { break 1; }
$t59 = ($l16 === 0);
if ($t59) { break 4; }
$t60 = ($l40 !== 6);
if ($t60) { break 4; }
F1672::run($l10, $l0, $l1, $l2, $l3, $l4, $l34, $l35, $l8, $l9, $l16);
$t61 = __loadI64($l10);
$t62 = ($t61 !== 1);
if ($t62) { break 4; }
$t63 = __loadI64($l10 + 8);
$l41 = $t63;
$t64 = __ltu64($l41, $l9);
if ($t64) { break 2; }
F41::run(1606234931, 557);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t65 = !__ltu64($l15, $l18);
if ($t65) { break 4; }
$t66 = __loadI64($l33);
$l41 = $t66;
$t67 = ($l41 === -1);
if ($t67) { break 3; }
$t68 = !__ltu64($l41, $l9);
if ($t68) { break 8; }
$t69 = __loadI3216U((($l8 + (__mul32((($l41 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 12);
$l34 = $t69;
$t70 = __loadI3216U((($l24 + 36) & 0xFFFFFFFF));
$t71 = ($l34 < $t70);
if ($t71) { break 3; }
$t72 = __loadI3216U((($l24 + 38) & 0xFFFFFFFF));
$t73 = ($l34 > $t72);
if ($t73) { break 3; }
$t74 = __loadI6432U((($l24 + 4) & 0xFFFFFFFF));
$t75 = F739::run($l1, $l2, $t74, $l39, $l23);
$l41 = $t75;
$t76 = (($l41 & 255) !== 1);
if ($t76) { break 3; }
$t77 = __loadI6432U((($l24 + 8) & 0xFFFFFFFF));
$t78 = F739::run($l1, $l2, $t77, $l39, $l34);
$l42 = $t78;
$t79 = (($l42 & 255) !== 1);
if ($t79) { break 3; }
$t80 = F1971::run($l1, $l2, $l37, __shru64($l41, 32), $l39);
$l41 = $t80;
$t81 = (($l41 & 255) !== 1);
if ($t81) { break 3; }
$l43 = (__shru64($l41, 16)) & 65535;
$t82 = !__ltu64($l43, $l38);
if ($t82) { break 3; }
$l42 = __shru64($l42, 32);
$l37 = __add64($l36, 2);
do {
do {
$t83 = ($l40 !== 4);
if ($t83) { break 1; }
$t84 = __ltu64($l39, $l37);
if ($t84) { break 5; }
$t85 = F724::run($l1, $l2, $l36);
$t86 = !__ltu64($l42, ($t85 & 65535));
if ($t86) { break 5; }
$l37 = __add64(((__add64($l43, (__mul64($l42, $l38)))) << (1 & 63)), $l37);
$t87 = __ltu64($l39, (__add64($l37, 2)));
if ($t87) { break 5; }
$t88 = F724::run($l1, $l2, $l37);
$l34 = $t88;
$t89 = (($l34 & 65535) === 0);
if ($t89) { break 5; }
$l37 = __add64(($l34 & 65535), $l36);
break 2;
} while (false);
$t90 = __ltu64($l39, $l37);
if ($t90) { break 4; }
$t91 = F724::run($l1, $l2, $l36);
$t92 = !__ltu64($l42, ($t91 & 65535));
if ($t92) { break 4; }
$l42 = $l42 << (1 & 63);
$t93 = __ltu64($l39, (__add64((__add64($l36, $l42)), 4)));
if ($t93) { break 4; }
$t94 = F724::run($l1, $l2, __add64($l42, $l37));
$l37 = __add64(($t94 & 65535), $l36);
$l36 = __add64($l37, 2);
$t95 = __ltu64($l39, $l36);
if ($t95) { break 4; }
$t96 = F724::run($l1, $l2, $l37);
$l34 = $t96;
$t97 = (($l34 & 65535) === 0);
if ($t97) { break 4; }
$t98 = __loadI648U($l32 + 17);
$l42 = $t98;
$l44 = $l34 & 65535;
$l38 = __add64(((__add64((__mul64(((__ltu64($l42, $l44)) ? $l42 : (__add64($l44, -1))), $l38)), $l43)) << (1 & 63)), $l36);
$t99 = __ltu64($l39, (__add64($l38, 2)));
if ($t99) { break 4; }
$t100 = F724::run($l1, $l2, $l38);
$l34 = $t100;
$t101 = (($l34 & 65535) === 0);
if ($t101) { break 4; }
$l37 = __add64($l37, ($l34 & 65535));
} while (false);
$t102 = F1972::run($l1, $l2, $l37, $l39);
$l39 = $t102;
$t103 = (($l39 & 255) !== 1);
if ($t103) { break 3; }
__storeF32($l32 + 4, __f32(($l26 * ((float)__s32(((((__s32((($l39 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - (__s16_32((((__shru64($l41, 32)) & 0xFFFFFFFF)) & 65535))) & 0xFFFFFFFF))))));
$l45 = __f32(($l26 * ((float)__s32(((((__s32((((__shru64($l39, 16)) & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - ((($l41 >> (48 & 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
break 2;
} while (false);
$l34 = ($l8 + (__mul32((($l41 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$t104 = __loadI328U($l34 + 14);
$t105 = ($t104 !== 1);
if ($t105) { break 2; }
$t106 = __loadI3216U($l34 + 12);
$l35 = $t106;
$t107 = __loadI3216U((($l24 + 36) & 0xFFFFFFFF));
$t108 = ($l35 < $t107);
if ($t108) { break 2; }
$t109 = __loadI3216U((($l24 + 38) & 0xFFFFFFFF));
$t110 = ($l35 > $t109);
if ($t110) { break 2; }
$t111 = __loadI6432U((($l24 + 4) & 0xFFFFFFFF));
$t112 = F739::run($l1, $l2, $t111, $l39, $l23);
$l41 = $t112;
$t113 = (($l41 & 255) !== 1);
if ($t113) { break 2; }
$t114 = __loadI6432U((($l24 + 8) & 0xFFFFFFFF));
$t115 = F739::run($l1, $l2, $t114, $l39, $l35);
$l42 = $t115;
$t116 = (($l42 & 255) !== 1);
if ($t116) { break 2; }
$t117 = F1971::run($l1, $l2, $l37, __shru64($l41, 32), $l39);
$l41 = $t117;
$t118 = (($l41 & 255) !== 1);
if ($t118) { break 2; }
$l37 = (__shru64($l41, 16)) & 65535;
$t119 = !__ltu64($l37, $l38);
if ($t119) { break 2; }
$l43 = __add64($l36, 2);
$t120 = __ltu64($l39, $l43);
if ($t120) { break 2; }
$l42 = __shru64($l42, 32);
$t121 = F724::run($l1, $l2, $l36);
$t122 = !__ltu64($l42, ($t121 & 65535));
if ($t122) { break 2; }
$l37 = __add64(((__add64($l37, (__mul64($l42, $l38)))) << (1 & 63)), $l43);
$t123 = __ltu64($l39, (__add64($l37, 2)));
if ($t123) { break 2; }
$t124 = F724::run($l1, $l2, $l37);
$l35 = $t124;
$t125 = (($l35 & 65535) === 0);
if ($t125) { break 2; }
$t126 = F1972::run($l1, $l2, __add64(($l35 & 65535), $l36), $l39);
$l39 = $t126;
$t127 = (($l39 & 255) !== 1);
if ($t127) { break 2; }
$t128 = __loadF32($l34 + 4);
__storeF32($l32 + 4, __f32($t128 + (__f32(($l26 * ((float)__s32(((((__s32((($l39 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - (__s16_32((((__shru64($l41, 32)) & 0xFFFFFFFF)) & 65535))) & 0xFFFFFFFF))))))));
$t129 = __loadF32($l34 + 8);
$l45 = __f32($t129 + (__f32(($l26 * ((float)__s32((((__s16_32((((__shru64($l39, 32)) & 0xFFFFFFFF)) & 65535)) - ((($l41 >> (48 & 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF)))))));
} while (false);
__storeI328($l32 + 16, 1);
__storeF32($l32 + 8, $l45);
continue 4;
} while (false);
$l13 = __add64($l13, -1);
$l24 = ($l24 + 44) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
break;
}
F41::run(1606234931, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1606234931, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1606234931, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1606234931, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t130 = ($l19 === 0);
if ($t130) { break 1; }
F70::run($l17);
} while (false);
$t131 = (((int)(($l20 === 0))) === 0);
if ($t131) { break 2; }
break 5;
} while (false);
$l13 = __add64($l15, 1);
$l16 = $l15;
continue 2;
} while (false);
break;
}
break;
}
F70::run($l14);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 48) & 0xFFFFFFFF;
}
}
