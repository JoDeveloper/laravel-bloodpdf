<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1538 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$l3 = 1;
break 2;
} while (false);
$l3 = 0;
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$l5 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, 1);
$t3 = ($l1 === $l6);
if ($t3) { break 2; }
$t4 = __loadI64($l5);
$l7 = $t4;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t5 = ($l7 !== $l4);
if ($t5) { break 3; }
continue 1;
}
} while (false);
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l11 === $l1);
if ($t6) { break 2; }
$l27 = __add64($l11, 1);
$l28 = ($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t7 = __loadI64($l28 + 8);
$l29 = $t7;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = ($l30 !== $l4);
if ($t8) { break 1; }
$l11 = $l27;
continue 3;
} while (false);
$t9 = ($l30 === $l29);
if ($t9) { break 4; }
$l31 = __add64($l30, 1);
$t10 = __loadI32($l28);
F59::run(($l2 + 152) & 0xFFFFFFFF, ($t10 + (__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t11 = __loadI64($l2 + 168);
$l32 = $t11;
__storeI64($l2 + 216, $l32);
$t12 = __loadI64($l2 + 160);
$l6 = $t12;
__storeI64($l2 + 208, $l6);
$t13 = __loadI32($l2 + 156);
__storeI32($l2 + 204, $t13);
$t14 = __loadI32($l2 + 152);
$l5 = $t14;
__storeI32($l2 + 200, $l5);
do {
do {
do {
$l33 = (int)(($l32 < -6917529027641081856));
$l34 = ($l33) ? ((__shru64($l32, 56)) & 31) : $l6;
$t15 = ($l34 === 0);
if ($t15) { break 1; }
$l6 = $l34;
$l35 = ($l33) ? (($l2 + 200) & 0xFFFFFFFF) : $l5;
$l5 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l6 === 0);
if ($t16) { break 2; }
$l6 = __add64($l6, -1);
$t17 = __loadI328U($l5);
$l33 = $t17;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t18 = ($l33 === 46);
if ($t18) { continue 1; }
break;
}
$l36 = ($l34 & 0xFFFFFFFF);
$l6 = 0;
$l33 = 0;
$l5 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l9 === $l6);
if ($t19) { break 3; }
do {
$t20 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l7 = $t20;
$t21 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l37 = (int)(($l7 < -6917529027641081856));
$t22 = ((($l37) ? ((__shru64($l7, 56)) & 31) : $t21) !== $l34);
if ($t22) { break 1; }
$t23 = __loadI32($l5);
$t24 = F20::run(($l37) ? $l5 : $t23, $l35, $l36);
$t25 = ($t24 === 0);
if ($t25) { break 5; }
} while (false);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l33 = ($l33 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l30 = $l31;
$t26 = ($l32 < 1);
if ($t26) { continue 3; }
F61::run(($l2 + 200) & 0xFFFFFFFF);
$l30 = $l31;
continue 3;
} while (false);
do {
$t27 = __ltu64($l9, $l10);
if ($t27) { break 1; }
F68::run(($l2 + 136) & 0xFFFFFFFF, $l8, $l9, $l10, 24, 2523777777);
$t28 = __loadI32($l2 + 136);
$l8 = $t28;
$t29 = __loadI64($l2 + 144);
$l10 = $t29;
} while (false);
$l5 = ($l8 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t30 = __loadI64($l2 + 216);
__storeI64($l5 + 16, $t30);
$t31 = __loadI64($l2 + 208);
__storeI64($l5 + 8, $t31);
$t32 = __loadI64($l2 + 200);
__storeI64($l5, $t32);
do {
$t33 = __ltu64($l25, $l26);
if ($t33) { break 1; }
$t34 = ($l25 === -1);
if ($t34) { break 7; }
F68::run(($l2 + 120) & 0xFFFFFFFF, $l24, $l25, $l26, 8, 2523777777);
$t35 = __loadI32($l2 + 120);
$l24 = $t35;
$t36 = __loadI64($l2 + 128);
$l26 = $t36;
} while (false);
__storeI64((($l24 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
do {
$t37 = __ltu64($l22, $l23);
if ($t37) { break 1; }
$t38 = ($l22 === -1);
if ($t38) { break 8; }
F68::run(($l2 + 104) & 0xFFFFFFFF, $l21, $l22, $l23, 8, 2523777777);
$t39 = __loadI32($l2 + 104);
$l21 = $t39;
$t40 = __loadI64($l2 + 112);
$l23 = $t40;
} while (false);
__storeI64((($l21 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
do {
$t41 = __ltu64($l19, $l20);
if ($t41) { break 1; }
$t42 = ($l19 === -1);
if ($t42) { break 9; }
F68::run(($l2 + 88) & 0xFFFFFFFF, $l18, $l19, $l20, 8, 2523777777);
$t43 = __loadI32($l2 + 88);
$l18 = $t43;
$t44 = __loadI64($l2 + 96);
$l20 = $t44;
} while (false);
__storeI64((($l18 + (((($l19 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l30);
do {
$t45 = __ltu64($l16, $l17);
if ($t45) { break 1; }
$t46 = ($l16 === -1);
if ($t46) { break 10; }
F68::run(($l2 + 72) & 0xFFFFFFFF, $l15, $l16, $l17, 8, 2523777777);
$t47 = __loadI32($l2 + 72);
$l15 = $t47;
$t48 = __loadI64($l2 + 80);
$l17 = $t48;
} while (false);
__storeI64((($l15 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l30);
do {
$t49 = __ltu64($l13, $l14);
if ($t49) { break 1; }
$t50 = ($l13 === -1);
if ($t50) { break 11; }
F68::run(($l2 + 56) & 0xFFFFFFFF, $l12, $l13, $l14, 8, 2523777777);
$t51 = __loadI32($l2 + 56);
$l12 = $t51;
$t52 = __loadI64($l2 + 64);
$l14 = $t52;
} while (false);
$l9 = __add64($l9, 1);
$l25 = __add64($l25, 1);
$l22 = __add64($l22, 1);
$l19 = __add64($l19, 1);
$l16 = __add64($l16, 1);
__storeI64((($l12 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 1);
$l13 = __add64($l13, 1);
$l30 = $l31;
continue 2;
} while (false);
do {
$t53 = ($l32 < 1);
if ($t53) { break 1; }
F61::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
$t54 = !__ltu64($l6, $l25);
if ($t54) { break 10; }
do {
$l5 = ($l33 << (3 & 31)) & 0xFFFFFFFF;
$l33 = ($l24 + $l5) & 0xFFFFFFFF;
$t55 = __loadI64($l33);
$t56 = !__ltu64($l11, $t55);
if ($t56) { break 1; }
__storeI64($l33, $l11);
} while (false);
$t57 = !__ltu64($l6, $l22);
if ($t57) { break 11; }
do {
$l33 = ($l21 + $l5) & 0xFFFFFFFF;
$t58 = __loadI64($l33);
$t59 = !__ltu64($t58, $l11);
if ($t59) { break 1; }
__storeI64($l33, $l11);
} while (false);
$t60 = !__ltu64($l6, $l19);
if ($t60) { break 12; }
do {
$l33 = ($l18 + $l5) & 0xFFFFFFFF;
$t61 = __loadI64($l33);
$t62 = !__ltu64($l30, $t61);
if ($t62) { break 1; }
__storeI64($l33, $l30);
} while (false);
$t63 = !__ltu64($l6, $l16);
if ($t63) { break 13; }
do {
$l33 = ($l15 + $l5) & 0xFFFFFFFF;
$t64 = __loadI64($l33);
$t65 = !__ltu64($t64, $l30);
if ($t65) { break 1; }
__storeI64($l33, $l30);
} while (false);
$t66 = !__ltu64($l6, $l13);
if ($t66) { break 14; }
$l5 = ($l12 + $l5) & 0xFFFFFFFF;
$t67 = __loadI64($l5);
$l6 = __add64($t67, 1);
$t68 = ($l6 === 0);
if ($t68) { break 15; }
__storeI64($l5, $l6);
$l30 = $l31;
continue 1;
}
break;
}
} while (false);
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l3 = (int)(($l29 === $l9));
$t69 = $l3;
if ($t69) { break 1; }
$t70 = ($l29 !== $l22);
if ($t70) { break 2; }
F41::run(1261888888, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t71 = ($l14 === 0);
if ($t71) { break 1; }
F70::run($l12);
} while (false);
do {
$t72 = ($l17 === 0);
if ($t72) { break 1; }
F70::run($l15);
} while (false);
do {
$t73 = ($l20 === 0);
if ($t73) { break 1; }
F70::run($l18);
} while (false);
do {
$t74 = ($l23 === 0);
if ($t74) { break 1; }
F70::run($l21);
} while (false);
$t75 = (((int)(($l26 === 0))) === 0);
if ($t75) { break 25; }
$l3 = 1;
break 26;
} while (false);
$t76 = ($l29 === $l25);
if ($t76) { break 14; }
$l33 = ($l29 & 0xFFFFFFFF);
$l5 = ($l33 << (3 & 31)) & 0xFFFFFFFF;
$t77 = __loadI64((($l21 + $l5) & 0xFFFFFFFF));
$l11 = $t77;
$t78 = __loadI64((($l24 + $l5) & 0xFFFFFFFF));
$l4 = $t78;
$l6 = __sub64($l11, $l4);
$t79 = __ltu64($l11, $l6);
if ($t79) { break 15; }
$t80 = ($l29 === $l16);
if ($t80) { break 16; }
$t81 = ($l29 === $l19);
if ($t81) { break 17; }
$l38 = ($l15 + $l5) & 0xFFFFFFFF;
$t82 = __loadI64($l38);
$l7 = $t82;
$l39 = ($l18 + $l5) & 0xFFFFFFFF;
$t83 = __loadI64($l39);
$l34 = __sub64($l7, $t83);
$t84 = __ltu64($l7, $l34);
if ($t84) { break 18; }
F19::run(($l2 + 32) & 0xFFFFFFFF, __add64($l6, 1), 0, __add64($l34, 1), 0);
$t85 = __loadI64($l2 + 40);
$t86 = (((int)(($t85 === 0))) === 0);
if ($t86) { break 19; }
$t87 = ($l29 === $l13);
if ($t87) { break 20; }
$t88 = __loadI64((($l12 + $l5) & 0xFFFFFFFF));
$t89 = __loadI64($l2 + 32);
$t90 = ($t88 !== $t89);
if ($t90) { break 22; }
$l29 = __add64($l29, 1);
$l33 = ($l8 + (__mul32($l33, 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = __ltu64($l11, $l4);
if ($t91) { continue 2; }
$t92 = __loadI64($l38);
$l32 = $t92;
$l31 = __add64($l32, 1);
$t93 = __loadI64($l39);
$l6 = $t93;
$l5 = __mul32((($l6 & 0xFFFFFFFF)), 24);
$l37 = ($l0 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = __ltu64($l32, $l6);
if ($t94) { break 2; }
$t95 = __loadI64($l37 + 8);
$t96 = !__ltu64($l6, $t95);
if ($t96) { break 24; }
$t97 = __loadI32($l37);
F59::run(($l2 + 8) & 0xFFFFFFFF, ($t97 + $l5) & 0xFFFFFFFF);
$t98 = __loadI64($l2 + 24);
$l7 = $t98;
__storeI64($l2 + 192, $l7);
$t99 = __loadI64($l2 + 16);
$l34 = $t99;
__storeI64($l2 + 184, $l34);
$t100 = __loadI32($l2 + 12);
__storeI32($l2 + 180, $t100);
$t101 = __loadI32($l2 + 8);
$l35 = $t101;
__storeI32($l2 + 176, $l35);
do {
do {
$l36 = (int)(($l7 < -6917529027641081856));
$l30 = ($l36) ? ((__shru64($l7, 56)) & 31) : $l34;
$t102 = __loadI64($l33 + 16);
$l34 = $t102;
$t103 = __loadI64($l33 + 8);
$l28 = (int)(($l34 < -6917529027641081856));
$t104 = ($l30 === (($l28) ? ((__shru64($l34, 56)) & 31) : $t103));
if ($t104) { break 1; }
$l35 = 1;
break 2;
} while (false);
do {
$t105 = (((int)(($l30 === 0))) === 0);
if ($t105) { break 1; }
$l35 = 0;
break 2;
} while (false);
$t106 = __loadI32($l33);
$t107 = F20::run(($l36) ? (($l2 + 176) & 0xFFFFFFFF) : $l35, ($l28) ? $l33 : $t106, ($l30 & 0xFFFFFFFF));
$l35 = (int)(($t107 !== 0));
} while (false);
do {
$t108 = ($l7 < 1);
if ($t108) { break 1; }
F61::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t109 = ($l35 === 0);
if ($t109) { break 1; }
do {
$t110 = ($l14 === 0);
if ($t110) { break 1; }
F70::run($l12);
} while (false);
do {
$t111 = ($l17 === 0);
if ($t111) { break 1; }
F70::run($l15);
} while (false);
do {
$t112 = ($l20 === 0);
if ($t112) { break 1; }
F70::run($l18);
} while (false);
do {
$t113 = ($l23 === 0);
if ($t113) { break 1; }
F70::run($l21);
} while (false);
$t114 = (((int)(($l26 === 0))) === 0);
if ($t114) { break 28; }
break 27;
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t115 = ($l31 !== $l6);
if ($t115) { continue 1; }
break;
}
} while (false);
$l5 = (int)(($l4 === $l11));
$l4 = __add64($l4, 1);
$t116 = $l5;
if ($t116) { continue 2; }
continue 1;
}
break;
}
} while (false);
F41::run(1261888888, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1261888888, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1261888888, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1261888888, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1261888888, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1261888888, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1261888888, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1261888888, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1261888888, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1261888888, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1261888888, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t117 = ($l14 === 0);
if ($t117) { break 1; }
F70::run($l12);
} while (false);
do {
$t118 = ($l17 === 0);
if ($t118) { break 1; }
F70::run($l15);
} while (false);
do {
$t119 = ($l20 === 0);
if ($t119) { break 1; }
F70::run($l18);
} while (false);
do {
$t120 = ($l23 === 0);
if ($t120) { break 1; }
F70::run($l21);
} while (false);
$t121 = (((int)(($l26 === 0))) === 0);
if ($t121) { break 2; }
} while (false);
$l3 = 0;
break 2;
} while (false);
F70::run($l24);
} while (false);
F69::run($l8, $l9, $l10);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
return $l3;
}
}
