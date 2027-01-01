<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1037 {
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
$l2 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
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
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, 0);
__storeI64($l2 + 248, 0);
__storeI64($l2 + 224, 0);
__storeI64($l2 + 232, 0);
__storeI64($l2 + 240, 0);
__storeI64($l2 + 200, 0);
__storeI64($l2 + 208, 0);
__storeI64($l2 + 216, 0);
__storeI64($l2 + 176, 0);
__storeI64($l2 + 184, 0);
__storeI64($l2 + 192, 0);
__storeI64($l2 + 152, 0);
__storeI64($l2 + 160, 0);
__storeI64($l2 + 168, 0);
__storeI64($l2 + 144, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, 0);
$l8 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l8 === $l1);
if ($t6) { break 6; }
$l9 = __add64($l8, 1);
$l10 = ($l0 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t7 = __loadI64($l10 + 8);
$l11 = $t7;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = ($l12 !== $l4);
if ($t8) { break 1; }
$l8 = $l9;
continue 3;
} while (false);
do {
do {
do {
do {
$t9 = ($l12 === $l11);
if ($t9) { break 1; }
$l13 = __add64($l12, 1);
$t10 = __loadI32($l10);
F65::run(($l2 + 56) & 0xFFFFFFFF, ($t10 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t11 = __loadI64($l2 + 72);
$l14 = $t11;
__storeI64($l2 + 120, $l14);
$t12 = __loadI64($l2 + 64);
$l6 = $t12;
__storeI64($l2 + 112, $l6);
$t13 = __loadI32($l2 + 60);
__storeI32($l2 + 108, $t13);
$t14 = __loadI32($l2 + 56);
$l5 = $t14;
__storeI32($l2 + 104, $l5);
do {
do {
$l15 = (int)(($l14 < -6917529027641081856));
$l16 = ($l15) ? ((__shru64($l14, 56)) & 31) : $l6;
$t15 = ($l16 === 0);
if ($t15) { break 1; }
$l6 = $l16;
$l17 = ($l15) ? (($l2 + 104) & 0xFFFFFFFF) : $l5;
$l5 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l6 === 0);
if ($t16) { break 2; }
$l6 = __add64($l6, -1);
$t17 = __loadI328U($l5);
$l15 = $t17;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t18 = ($l15 === 46);
if ($t18) { continue 1; }
break;
}
$l18 = ($l16 & 0xFFFFFFFF);
$l6 = 0;
$l15 = 0;
$t19 = __loadI32($l2 + 248);
$l5 = $t19;
$t20 = __loadI64($l2 + 256);
$l19 = $t20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l19 === $l6);
if ($t21) { break 6; }
do {
$t22 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l7 = $t22;
$t23 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l20 = (int)(($l7 < -6917529027641081856));
$t24 = ((($l20) ? ((__shru64($l7, 56)) & 31) : $t23) !== $l16);
if ($t24) { break 1; }
$t25 = __loadI32($l5);
$t26 = F21::run(($l20) ? $l5 : $t25, $l17, $l18);
$t27 = ($t26 === 0);
if ($t27) { break 4; }
} while (false);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = $l13;
$t28 = ($l14 < 1);
if ($t28) { continue 6; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
$l12 = $l13;
continue 6;
} while (false);
do {
$t29 = ($l14 < 1);
if ($t29) { break 1; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$t30 = __loadI64($l2 + 232);
$t31 = !__ltu64($l6, $t30);
if ($t31) { break 2; }
do {
$t32 = __loadI32($l2 + 224);
$l5 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$l15 = ($t32 + $l5) & 0xFFFFFFFF;
$t33 = __loadI64($l15);
$t34 = !__ltu64($l8, $t33);
if ($t34) { break 1; }
__storeI64($l15, $l8);
} while (false);
$t35 = __loadI64($l2 + 208);
$t36 = !__ltu64($l6, $t35);
if ($t36) { break 4; }
do {
$t37 = __loadI32($l2 + 200);
$l15 = ($t37 + $l5) & 0xFFFFFFFF;
$t38 = __loadI64($l15);
$t39 = !__ltu64($t38, $l8);
if ($t39) { break 1; }
__storeI64($l15, $l8);
} while (false);
$t40 = __loadI64($l2 + 184);
$t41 = !__ltu64($l6, $t40);
if ($t41) { break 7; }
do {
$t42 = __loadI32($l2 + 176);
$l15 = ($t42 + $l5) & 0xFFFFFFFF;
$t43 = __loadI64($l15);
$t44 = !__ltu64($l12, $t43);
if ($t44) { break 1; }
__storeI64($l15, $l12);
} while (false);
$t45 = __loadI64($l2 + 160);
$t46 = !__ltu64($l6, $t45);
if ($t46) { break 8; }
do {
$t47 = __loadI32($l2 + 152);
$l15 = ($t47 + $l5) & 0xFFFFFFFF;
$t48 = __loadI64($l15);
$t49 = !__ltu64($t48, $l12);
if ($t49) { break 1; }
__storeI64($l15, $l12);
} while (false);
$t50 = __loadI64($l2 + 136);
$t51 = !__ltu64($l6, $t50);
if ($t51) { break 9; }
$t52 = __loadI32($l2 + 128);
$l5 = ($t52 + $l5) & 0xFFFFFFFF;
$t53 = __loadI64($l5);
$l6 = __add64($t53, 1);
$t54 = ($l6 === 0);
if ($t54) { break 10; }
__storeI64($l5, $l6);
$l12 = $l13;
continue 5;
} while (false);
F48::run(1261888888, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = F74::run(($l2 + 248) & 0xFFFFFFFF, 24, 2523777777);
$l5 = $t55;
$t56 = __loadI64($l2 + 120);
__storeI64($l5 + 16, $t56);
$t57 = __loadI64($l2 + 112);
__storeI64($l5 + 8, $t57);
$t58 = __loadI64($l2 + 104);
__storeI64($l5, $t58);
$t59 = F74::run(($l2 + 224) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t59, $l8);
$t60 = F74::run(($l2 + 200) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t60, $l8);
$t61 = F74::run(($l2 + 176) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t61, $l12);
$t62 = F74::run(($l2 + 152) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t62, $l12);
$t63 = F74::run(($l2 + 128) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t63, 1);
$l12 = $l13;
continue 2;
} while (false);
break;
}
break;
}
F48::run(1261888888, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t64 = __loadI32($l2 + 248);
$l21 = $t64;
$t65 = __loadI32($l2 + 128);
$l22 = $t65;
$t66 = __loadI64($l2 + 136);
$l23 = $t66;
$t67 = __loadI32($l2 + 176);
$l24 = $t67;
$t68 = __loadI32($l2 + 152);
$l25 = $t68;
$t69 = __loadI64($l2 + 184);
$l26 = $t69;
$t70 = __loadI64($l2 + 160);
$l27 = $t70;
$t71 = __loadI32($l2 + 224);
$l28 = $t71;
$t72 = __loadI64($l2 + 232);
$l9 = $t72;
$t73 = __loadI32($l2 + 200);
$l29 = $t73;
$t74 = __loadI64($l2 + 208);
$l1 = $t74;
$t75 = __loadI64($l2 + 256);
$l8 = $t75;
$l4 = 0;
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
do {
do {
$l3 = (int)(($l4 === $l8));
$t76 = $l3;
if ($t76) { break 1; }
$t77 = ($l4 !== $l1);
if ($t77) { break 2; }
F48::run(1261888888, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t78 = __loadI64($l2 + 144);
$t79 = ($t78 === 0);
if ($t79) { break 1; }
F85::run($l22);
} while (false);
do {
$t80 = __loadI64($l2 + 168);
$t81 = ($t80 === 0);
if ($t81) { break 1; }
F85::run($l25);
} while (false);
do {
$t82 = __loadI64($l2 + 192);
$t83 = ($t82 === 0);
if ($t83) { break 1; }
F85::run($l24);
} while (false);
do {
$t84 = __loadI64($l2 + 216);
$t85 = ($t84 === 0);
if ($t85) { break 1; }
F85::run($l29);
} while (false);
$t86 = __loadI64($l2 + 240);
$t87 = (((int)(($t86 === 0))) === 0);
if ($t87) { break 12; }
$l3 = 1;
break 13;
} while (false);
do {
$t88 = ($l4 === $l9);
if ($t88) { break 1; }
$l15 = ($l4 & 0xFFFFFFFF);
$l5 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$t89 = __loadI64((($l29 + $l5) & 0xFFFFFFFF));
$l11 = $t89;
$t90 = __loadI64((($l28 + $l5) & 0xFFFFFFFF));
$l13 = $t90;
$l6 = __sub64($l11, $l13);
$t91 = __ltu64($l11, $l6);
if ($t91) { break 3; }
$t92 = ($l4 === $l27);
if ($t92) { break 4; }
$t93 = ($l4 === $l26);
if ($t93) { break 5; }
$l30 = ($l25 + $l5) & 0xFFFFFFFF;
$t94 = __loadI64($l30);
$l7 = $t94;
$l31 = ($l24 + $l5) & 0xFFFFFFFF;
$t95 = __loadI64($l31);
$l16 = __sub64($l7, $t95);
$t96 = __ltu64($l7, $l16);
if ($t96) { break 6; }
F20::run(($l2 + 32) & 0xFFFFFFFF, __add64($l6, 1), 0, __add64($l16, 1), 0);
$t97 = __loadI64($l2 + 40);
$t98 = (((int)(($t97 === 0))) === 0);
if ($t98) { break 7; }
$t99 = ($l4 === $l23);
if ($t99) { break 8; }
$t100 = __loadI64((($l22 + $l5) & 0xFFFFFFFF));
$t101 = __loadI64($l2 + 32);
$t102 = ($t100 !== $t101);
if ($t102) { break 10; }
$l4 = __add64($l4, 1);
$l15 = ($l21 + (__mul32($l15, 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = __ltu64($l11, $l13);
if ($t103) { continue 3; }
$t104 = __loadI64($l30);
$l12 = $t104;
$l14 = __add64($l12, 1);
$t105 = __loadI64($l31);
$l6 = $t105;
$l5 = __mul32((($l6 & 0xFFFFFFFF)), 24);
$l20 = ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = __ltu64($l12, $l6);
if ($t106) { break 2; }
$t107 = __loadI64($l20 + 8);
$t108 = !__ltu64($l6, $t107);
if ($t108) { break 12; }
$t109 = __loadI32($l20);
F65::run(($l2 + 8) & 0xFFFFFFFF, ($t109 + $l5) & 0xFFFFFFFF);
$t110 = __loadI64($l2 + 24);
$l7 = $t110;
__storeI64($l2 + 96, $l7);
$t111 = __loadI64($l2 + 16);
$l16 = $t111;
__storeI64($l2 + 88, $l16);
$t112 = __loadI32($l2 + 12);
__storeI32($l2 + 84, $t112);
$t113 = __loadI32($l2 + 8);
$l17 = $t113;
__storeI32($l2 + 80, $l17);
do {
do {
$l18 = (int)(($l7 < -6917529027641081856));
$l19 = ($l18) ? ((__shru64($l7, 56)) & 31) : $l16;
$t114 = __loadI64($l15 + 16);
$l16 = $t114;
$t115 = __loadI64($l15 + 8);
$l10 = (int)(($l16 < -6917529027641081856));
$t116 = ($l19 === (($l10) ? ((__shru64($l16, 56)) & 31) : $t115));
if ($t116) { break 1; }
$l17 = 1;
break 2;
} while (false);
do {
$t117 = (((int)(($l19 === 0))) === 0);
if ($t117) { break 1; }
$l17 = 0;
break 2;
} while (false);
$t118 = __loadI32($l15);
$t119 = F21::run(($l18) ? (($l2 + 80) & 0xFFFFFFFF) : $l17, ($l10) ? $l15 : $t118, ($l19 & 0xFFFFFFFF));
$l17 = (int)(($t119 !== 0));
} while (false);
do {
$t120 = ($l7 < 1);
if ($t120) { break 1; }
F64::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t121 = ($l17 === 0);
if ($t121) { break 1; }
do {
$t122 = __loadI64($l2 + 144);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
F85::run($l22);
} while (false);
do {
$t124 = __loadI64($l2 + 168);
$t125 = ($t124 === 0);
if ($t125) { break 1; }
F85::run($l25);
} while (false);
do {
$t126 = __loadI64($l2 + 192);
$t127 = ($t126 === 0);
if ($t127) { break 1; }
F85::run($l24);
} while (false);
do {
$t128 = __loadI64($l2 + 216);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
F85::run($l29);
} while (false);
$t130 = __loadI64($l2 + 240);
$t131 = (((int)(($t130 === 0))) === 0);
if ($t131) { break 16; }
break 15;
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t132 = ($l14 !== $l6);
if ($t132) { continue 1; }
break;
}
} while (false);
$l5 = (int)(($l13 === $l11));
$l13 = __add64($l13, 1);
$t133 = $l5;
if ($t133) { continue 3; }
continue 1;
}
} while (false);
break;
}
F48::run(1261888888, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t134 = __loadI64($l2 + 144);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
F85::run($l22);
} while (false);
do {
$t136 = __loadI64($l2 + 168);
$t137 = ($t136 === 0);
if ($t137) { break 1; }
F85::run($l25);
} while (false);
do {
$t138 = __loadI64($l2 + 192);
$t139 = ($t138 === 0);
if ($t139) { break 1; }
F85::run($l24);
} while (false);
do {
$t140 = __loadI64($l2 + 216);
$t141 = ($t140 === 0);
if ($t141) { break 1; }
F85::run($l29);
} while (false);
$t142 = __loadI64($l2 + 240);
$t143 = (((int)(($t142 === 0))) === 0);
if ($t143) { break 2; }
} while (false);
$l3 = 0;
break 2;
} while (false);
F85::run($l28);
} while (false);
$t144 = __loadI64($l2 + 264);
F347::run($l21, $l8, $t144);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 272) & 0xFFFFFFFF;
return $l3;
}
}
