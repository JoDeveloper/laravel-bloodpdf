<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2455 {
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
$l20 = 0.0;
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
$l44 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
$t0 = ($l6 === 0);
if ($t0) { break 1; }
$t1 = (($l7 & 65535) === 0);
if ($t1) { break 1; }
__storeI64($l10 + 40, 0);
__storeI64($l10 + 48, 0);
__storeI64($l10 + 56, 0);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI64($l10 + 32, 0);
$t2 = __loadI64($l0 + 672);
$l11 = $t2;
$l12 = -1;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __mul32((($l13 & 0xFFFFFFFF)), 28);
$l14 = $l13;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l9 === $l14);
if ($t3) { break 2; }
$l17 = ($l8 + $l16) & 0xFFFFFFFF;
$t4 = __loadI328U((($l17 + 22) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { break 3; }
do {
do {
$l17 = ($l17 + 20) & 0xFFFFFFFF;
$t6 = __loadI3216U($l17);
$t7 = ($t6 === 65535);
if ($t7) { break 1; }
$t8 = F74::run(($l10 + 40) & 0xFFFFFFFF, 8, 3212469863);
__storeI64($t8, $l14);
$t9 = F74::run(($l10 + 16) & 0xFFFFFFFF, 8, 3212469863);
__storeI64($t9, $l12);
$t10 = ($l11 !== 0);
if ($t10) { break 2; }
} while (false);
$l14 = __add64($l14, 1);
$l16 = ($l16 + 28) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l13 = __add64($l14, 1);
$l14 = -1;
$t11 = __loadI3216U($l17);
$l16 = $t11;
$t12 = !__ltu64($l16, $l11);
if ($t12) { continue 5; }
$t13 = __loadI32($l0 + 664);
$t14 = __loadI64((($t13 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t14 | $l15;
continue 5;
} while (false);
do {
$t15 = __loadI64($l10 + 48);
$l18 = $t15;
$t16 = ($l18 === 0);
if ($t16) { break 1; }
do {
$l19 = (int)(($l11 === 0));
$t17 = $l19;
if ($t17) { break 1; }
$t18 = ($l15 === 0);
if ($t18) { break 2; }
} while (false);
$l20 = __fdiv((1000.0), ((float)($l7 & 65535)));
$l21 = 0;
$t19 = __loadI32($l10 + 16);
$l22 = $t19;
$t20 = __loadI64($l10 + 24);
$l23 = $t20;
$t21 = __loadI32($l10 + 40);
$l24 = $t21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l14 = $l21;
$t22 = !__ltu64($l14, $l6);
if ($t22) { break 1; }
$l25 = ($l5 + (__mul32((($l14 & 0xFFFFFFFF)), 44))) & 0xFFFFFFFF;
$l16 = ($l25 + 24) & 0xFFFFFFFF;
$t23 = __loadI3216U($l16);
$l17 = $t23;
$l21 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t24 = ($l6 !== $l21);
if ($t24) { break 1; }
$l21 = $l6;
break 4;
} while (false);
$t25 = __loadI3216U($l16);
$t26 = ($t25 !== ($l17 & 65535));
if ($t26) { break 3; }
$l16 = ($l16 + 44) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
do {
$t27 = __loadI64($l10 + 32);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
F85::run($l22);
} while (false);
$t29 = __loadI64($l10 + 56);
$t30 = (((int)(($t29 === 0))) === 0);
if ($t30) { break 5; }
break 8;
} while (false);
$l26 = 1 << ($l17 & 63);
do {
$t31 = $l19;
if ($t31) { break 1; }
$t32 = (($l26 & $l15) === 0);
if ($t32) { continue 2; }
} while (false);
$l27 = 0;
$l14 = __sub64($l21, $l14);
$l28 = (__ltu64($l21, $l14)) ? 0 : $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l27;
$t33 = ($l12 === $l18);
if ($t33) { continue 2; }
do {
$l16 = ((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t34 = __loadI64((($l24 + $l16) & 0xFFFFFFFF));
$l13 = $t34;
$t35 = __ltu64($l13, $l9);
if ($t35) { break 1; }
F48::run(1606234931, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = __add64($l12, 1);
$l29 = ($l8 + (__mul32((($l13 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l7 = ($l29 + 20) & 0xFFFFFFFF;
$t36 = __loadI3216U($l7);
$l17 = $t36;
do {
$t37 = $l19;
if ($t37) { break 1; }
$t38 = !__ltu64($l17, $l11);
if ($t38) { break 1; }
$t39 = __loadI32($l0 + 664);
$t40 = __loadI64((($t39 + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t41 = (($t40 & $l26) === 0);
if ($t41) { continue 2; }
} while (false);
$l30 = ($l22 + $l16) & 0xFFFFFFFF;
$l31 = ($l29 + 22) & 0xFFFFFFFF;
$l14 = $l28;
$l16 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l14 === 0);
if ($t42) { continue 2; }
do {
$t43 = __loadI3216U((($l16 + 32) & 0xFFFFFFFF));
$t44 = ($l17 < $t43);
if ($t44) { break 1; }
$t45 = __loadI3216U((($l16 + 34) & 0xFFFFFFFF));
$t46 = ($l17 > $t45);
if ($t46) { break 1; }
$t47 = __loadI3216U((($l16 + 26) & 0xFFFFFFFF));
$l32 = $t47;
$t48 = __loadI3216U((($l16 + 28) & 0xFFFFFFFF));
$l33 = $t48;
$t49 = __loadI3216U($l7);
$t50 = __loadI328U($l31);
$t51 = F1874::run($l0, $l1, $l2, $l3, $l4, $l32, $l33, $t49, $t50);
$t52 = $t51 & 1;
if ($t52) { break 1; }
$t53 = __loadI6432U((($l16 + 16) & 0xFFFFFFFF));
$l34 = $t53;
$t54 = __loadI6432U((($l16 + 12) & 0xFFFFFFFF));
$l35 = $t54;
$t55 = __loadI6416U((($l16 + 30) & 0xFFFFFFFF));
$l36 = $t55;
$t56 = __loadI6432U((($l16 + 20) & 0xFFFFFFFF));
$l37 = $t56;
do {
do {
do {
do {
do {
$t57 = __loadI328U((($l16 + 40) & 0xFFFFFFFF));
$l38 = $t57;
$t58 = (($l38 & 254) === 4);
if ($t58) { break 1; }
$t59 = ($l13 === 0);
if ($t59) { break 6; }
$t60 = ($l38 !== 6);
if ($t60) { break 6; }
F1880::run($l10, $l0, $l1, $l2, $l3, $l4, $l32, $l33, $l8, $l9, $l13);
$t61 = __loadI64($l10);
$t62 = ($t61 !== 1);
if ($t62) { break 6; }
$t63 = __loadI64($l10 + 8);
$l39 = $t63;
$t64 = __ltu64($l39, $l9);
if ($t64) { break 2; }
F48::run(1606234931, 557);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t65 = !__ltu64($l12, $l23);
if ($t65) { break 3; }
$t66 = __loadI64($l30);
$l39 = $t66;
$t67 = ($l39 === -1);
if ($t67) { break 5; }
$t68 = !__ltu64($l39, $l9);
if ($t68) { break 4; }
$t69 = __loadI3216U((((($l8 + (__mul32((($l39 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l32 = $t69;
$t70 = __loadI3216U((($l16 + 36) & 0xFFFFFFFF));
$t71 = ($l32 < $t70);
if ($t71) { break 5; }
$t72 = __loadI3216U((($l16 + 38) & 0xFFFFFFFF));
$t73 = ($l32 > $t72);
if ($t73) { break 5; }
$t74 = __loadI6432U((($l16 + 4) & 0xFFFFFFFF));
$t75 = F280::run($l1, $l2, $t74, $l37, $l17);
$l39 = $t75;
$t76 = (($l39 & 255) !== 1);
if ($t76) { break 5; }
$t77 = __loadI6432U((($l16 + 8) & 0xFFFFFFFF));
$t78 = F280::run($l1, $l2, $t77, $l37, $l32);
$l40 = $t78;
$t79 = (($l40 & 255) !== 1);
if ($t79) { break 5; }
$t80 = F2470::run($l1, $l2, $l35, __shru64($l39, 32), $l37);
$l39 = $t80;
$t81 = (($l39 & 255) !== 1);
if ($t81) { break 5; }
$l41 = __shru64($l39, 16);
$l42 = $l41 & 65535;
$t82 = !__ltu64($l42, $l36);
if ($t82) { break 5; }
$l40 = __shru64($l40, 32);
$l35 = __add64($l34, 2);
do {
do {
$t83 = ($l38 !== 4);
if ($t83) { break 1; }
$t84 = __ltu64($l37, $l35);
if ($t84) { break 7; }
$t85 = F259::run($l1, $l2, $l34);
$t86 = !__ltu64($l40, ($t85 & 65535));
if ($t86) { break 7; }
$l35 = __add64(((__add64($l42, (__mul64($l40, $l36)))) << (1 & 63)), $l35);
$t87 = __ltu64($l37, (__add64($l35, 2)));
if ($t87) { break 7; }
$t88 = F259::run($l1, $l2, $l35);
$l32 = $t88;
$t89 = (($l32 & 65535) === 0);
if ($t89) { break 7; }
$l35 = __add64(($l32 & 65535), $l34);
break 2;
} while (false);
$t90 = __ltu64($l37, $l35);
if ($t90) { break 6; }
$t91 = F259::run($l1, $l2, $l34);
$t92 = !__ltu64($l40, ($t91 & 65535));
if ($t92) { break 6; }
$l40 = $l40 << (1 & 63);
$t93 = __ltu64($l37, (__add64((__add64($l34, $l40)), 4)));
if ($t93) { break 6; }
$t94 = F259::run($l1, $l2, __add64($l40, $l35));
$l35 = __add64(($t94 & 65535), $l34);
$l34 = __add64($l35, 2);
$t95 = __ltu64($l37, $l34);
if ($t95) { break 6; }
$t96 = F259::run($l1, $l2, $l35);
$l32 = $t96;
$t97 = (($l32 & 65535) === 0);
if ($t97) { break 6; }
$t98 = __loadI648U((($l29 + 26) & 0xFFFFFFFF));
$l40 = $t98;
$l43 = $l32 & 65535;
$l36 = __add64(((__add64((__mul64(((__ltu64($l40, $l43)) ? $l40 : (__add64($l43, -1))), $l36)), $l42)) << (1 & 63)), $l34);
$t99 = __ltu64($l37, (__add64($l36, 2)));
if ($t99) { break 6; }
$t100 = F259::run($l1, $l2, $l36);
$l32 = $t100;
$t101 = (($l32 & 65535) === 0);
if ($t101) { break 6; }
$l35 = __add64($l35, ($l32 & 65535));
} while (false);
$t102 = F2471::run($l1, $l2, $l35, $l37);
$l37 = $t102;
$t103 = (($l37 & 255) !== 1);
if ($t103) { break 5; }
__storeF32((($l29 + 4) & 0xFFFFFFFF), __f32(($l20 * ((float)__s32(((((__s32((($l37 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - ((__s32((($l41 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))))));
$l44 = __f32(($l20 * ((float)__s32(((((__s32((((__shru64($l37, 16)) & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - ((($l39 >> (48 & 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
break 2;
} while (false);
$l32 = ($l8 + (__mul32((($l39 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t104 = __loadI328U($l32 + 22);
$t105 = ($t104 !== 1);
if ($t105) { break 4; }
$t106 = __loadI3216U($l32 + 20);
$l33 = $t106;
$t107 = __loadI3216U((($l16 + 36) & 0xFFFFFFFF));
$t108 = ($l33 < $t107);
if ($t108) { break 4; }
$t109 = __loadI3216U((($l16 + 38) & 0xFFFFFFFF));
$t110 = ($l33 > $t109);
if ($t110) { break 4; }
$t111 = __loadI6432U((($l16 + 4) & 0xFFFFFFFF));
$t112 = F280::run($l1, $l2, $t111, $l37, $l17);
$l39 = $t112;
$t113 = (($l39 & 255) !== 1);
if ($t113) { break 4; }
$t114 = __loadI6432U((($l16 + 8) & 0xFFFFFFFF));
$t115 = F280::run($l1, $l2, $t114, $l37, $l33);
$l40 = $t115;
$t116 = (($l40 & 255) !== 1);
if ($t116) { break 4; }
$t117 = F2470::run($l1, $l2, $l35, __shru64($l39, 32), $l37);
$l39 = $t117;
$t118 = (($l39 & 255) !== 1);
if ($t118) { break 4; }
$l41 = __shru64($l39, 16);
$l35 = $l41 & 65535;
$t119 = !__ltu64($l35, $l36);
if ($t119) { break 4; }
$l42 = __add64($l34, 2);
$t120 = __ltu64($l37, $l42);
if ($t120) { break 4; }
$l40 = __shru64($l40, 32);
$t121 = F259::run($l1, $l2, $l34);
$t122 = !__ltu64($l40, ($t121 & 65535));
if ($t122) { break 4; }
$l35 = __add64(((__add64($l35, (__mul64($l40, $l36)))) << (1 & 63)), $l42);
$t123 = __ltu64($l37, (__add64($l35, 2)));
if ($t123) { break 4; }
$t124 = F259::run($l1, $l2, $l35);
$l33 = $t124;
$t125 = (($l33 & 65535) === 0);
if ($t125) { break 4; }
$t126 = F2471::run($l1, $l2, __add64(($l33 & 65535), $l34), $l37);
$l37 = $t126;
$t127 = (($l37 & 255) !== 1);
if ($t127) { break 4; }
$t128 = __loadF32((($l32 + 4) & 0xFFFFFFFF));
__storeF32((($l29 + 4) & 0xFFFFFFFF), __f32($t128 + (__f32(($l20 * ((float)__s32(((((__s32((($l37 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - ((__s32((($l41 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))))))));
$t129 = __loadF32((($l32 + 8) & 0xFFFFFFFF));
$l44 = __f32($t129 + (__f32(($l20 * ((float)__s32(((((__s32((((__shru64($l37, 16)) & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF) - ((($l39 >> (48 & 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF)))))));
} while (false);
__storeI328((($l29 + 24) & 0xFFFFFFFF), 1);
__storeF32((($l29 + 8) & 0xFFFFFFFF), $l44);
continue 5;
} while (false);
F48::run(1606234931, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1606234931, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = __add64($l14, -1);
$l16 = ($l16 + 44) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
do {
$t130 = __loadI64($l10 + 32);
$t131 = ($t130 === 0);
if ($t131) { break 1; }
$t132 = __loadI6432U($l10 + 16);
F85::run($t132);
} while (false);
$t133 = __loadI64($l10 + 56);
$t134 = ($t133 === 0);
if ($t134) { break 5; }
$t135 = __loadI32($l10 + 40);
$l24 = $t135;
break 2;
} while (false);
$l13 = __add64($l14, 1);
$l12 = $l14;
continue 2;
} while (false);
break;
}
break;
}
F85::run($l24);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 64) & 0xFFFFFFFF;
}
}
