<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1197 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 2000) & 0xFFFFFFFF;
$t0 = __loadI32($l0 + 3080);
$t1 = __loadI64($l0 + 3088);
$l6 = $t1;
F413::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1298624 : $t0, $l6);
$t2 = __loadF64($l2 + 24);
$l7 = $t2;
__storeF64($l2 + 24, $l3);
$l8 = $l3 - $l7;
$t3 = __loadF64($l4 + 56);
$t4 = F152::run(0.0, $l8 + $t3);
__storeF64($l4 + 24, $t4);
$t5 = __loadF64($l4 + 48);
__storeF64($l4 + 16, $t5);
$t6 = __loadF64($l4 + 40);
__storeF64($l4 + 8, $t6);
$t7 = __loadF64($l4 + 32);
__storeF64($l4, $t7);
F146::run($l2, $l4, $l5, ($l0 + 3080) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = ($l8 == (0.0));
if ($t8) { break 1; }
$t9 = __loadI64($l0 + 264);
$t10 = __loadI32($l2 + 84);
$l9 = $t10;
$t11 = !__ltu64($l9, $t9);
if ($t11) { break 2; }
$t12 = __loadI32($l0 + 256);
$l9 = ($t12 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t13 = __loadI64((($l9 + 2520) & 0xFFFFFFFF));
$l6 = $t13;
$t14 = __loadI64((($l9 + 2512) & 0xFFFFFFFF));
$t15 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t14) === 0);
if ($t15) { break 1; }
F908::run($l0, $l1, $l2);
} while (false);
$t16 = ($l8 <= (0.01));
if ($t16) { break 7; }
$t17 = __loadI328U($l2 + 102);
$t18 = (($t17 & 255) !== 4);
if ($t18) { break 7; }
$t19 = __loadI64($l0 + 264);
$t20 = __loadI32($l2 + 84);
$l9 = $t20;
$t21 = !__ltu64($l9, $t19);
if ($t21) { break 7; }
$t22 = __loadI64($l2 + 40);
$l10 = $t22;
$t23 = ($l10 === 0);
if ($t23) { break 7; }
do {
$t24 = __loadI32($l0 + 256);
$l11 = ($t24 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t25 = __loadI328U($l11 + 3070);
$t26 = ($t25 <= 1);
if ($t26) { break 1; }
$t27 = __loadI32($l0 + 3080);
$t28 = __loadI64($l0 + 3088);
$l6 = $t28;
F413::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1298624 : $t27, $l6);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 96, 0);
__storeI64($l4 + 104, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 80, 0);
$t29 = __loadF64($l4 + 56);
$l7 = $t29;
$t30 = __loadI32($l2 + 32);
$l12 = $t30;
$l13 = ($l12 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l13 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
$t31 = ($l10 === $l6);
if ($t31) { break 9; }
$t32 = __loadI64($l0 + 264);
$t33 = __loadI32($l5);
$l17 = $t33;
$t34 = !__ltu64($l17, $t32);
if ($t34) { break 5; }
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$t35 = __loadI32($l0 + 256);
$l17 = ($t35 + (__mul32($l17, 3128))) & 0xFFFFFFFF;
$t36 = __loadI328U($l17 + 3036);
$t37 = (($t36 & 6) === 2);
if ($t37) { continue 1; }
break;
}
do {
$t38 = __loadI328U((($l17 + 1608) & 0xFFFFFFFF));
$t39 = $t38;
if ($t39) { break 1; }
$l14 = __add64($l14, 1);
$t40 = ($l14 === 0);
if ($t40) { break 6; }
} while (false);
do {
$t41 = __loadI328U((($l17 + 1656) & 0xFFFFFFFF));
$t42 = $t41;
if ($t42) { break 1; }
$l14 = __add64($l14, 1);
$t43 = ($l14 === 0);
if ($t43) { break 7; }
} while (false);
$l3 = 0.0;
do {
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
$t44 = __loadI328U($l5 + 102);
$t45 = ($t44 === 14);
if ($t45) { break 1; }
$t46 = __loadF64($l17 + 2856);
$l3 = $t46;
} while (false);
$t47 = __loadI64($l0 + 2136);
$t48 = __loadI32($l5 + 88);
$l9 = $t48;
$t49 = !__ltu64($l9, $t47);
if ($t49) { break 7; }
$l15 = __add64($l15, 1);
$t50 = __loadF64($l5 + 24);
$t51 = __loadI32($l0 + 2128);
$l9 = ($t51 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t52 = __loadF64($l9 + 32);
$l18 = $t52;
$t53 = __loadF64($l9 + 48);
$l19 = $t53;
$t54 = __loadF64($l9 + 64);
$l20 = $t54;
$t55 = __loadF64($l9 + 80);
$l21 = $t55;
$l22 = (($l18 + $l19) + $l20) + $l21;
$t56 = F1042::run($l17, ($l8 + $t50) - $l22, $l7, $l18, $l19, $l20, $l21);
$l18 = $t56;
F895::run(($l4 + 88) & 0xFFFFFFFF, $l3);
$t57 = __loadF64($l5 + 24);
$t58 = F152::run(0.0, ($l22 + $l18) - $t57);
F895::run(($l4 + 64) & 0xFFFFFFFF, $t58);
$l16 = $l16 + $l3;
continue 1;
}
} while (false);
$t59 = __loadI32($l2 + 32);
$l5 = $t59;
do {
$t60 = __loadI64($l2 + 48);
$t61 = (((int)(($t60 === 0))) === 0);
if ($t61) { break 1; }
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l10);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l5);
F477::run(($l4 + 32) & 0xFFFFFFFF, $l10, $l10, 229264745);
$t62 = __loadI32($l4 + 32);
$l5 = $t62;
$t63 = __loadI64($l4 + 40);
$l6 = $t63;
$t64 = __loadI64($l4 + 48);
__storeI64($l2 + 48, $t64);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l5);
} while (false);
$l3 = $l8 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l10 === 0);
if ($t65) { break 8; }
do {
$t66 = __loadI64($l0 + 264);
$t67 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l9 = $t67;
$t68 = !__ltu64($l9, $t66);
if ($t68) { break 1; }
$t69 = __loadI32($l0 + 256);
$l9 = ($t69 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t70 = __loadI328U($l9 + 3036);
$t71 = (($t70 & 6) === 2);
if ($t71) { break 1; }
$t72 = __loadI328U((($l9 + 1608) & 0xFFFFFFFF));
$t73 = ($t72 === 0);
if ($t73) { break 1; }
$t74 = __loadI328U((($l9 + 1656) & 0xFFFFFFFF));
$t75 = ($t74 === 0);
if ($t75) { break 1; }
do {
do {
do {
$t76 = __loadI328U($l11 + 3073);
$t77 = __loadI328U($l9 + 3074);
$t78 = F605::run($t76, $t77);
$t79 = $t78 & 255;
if ($t79 === 0) { break 1; } elseif ($t79 === 1) { break 1; } elseif ($t79 === 2) { break 4; } elseif ($t79 === 3) { break 3; } elseif ($t79 === 4) { break 4; } elseif ($t79 === 5) { break 3; } elseif ($t79 === 6) { break 2; } else { break 4; }
} while (false);
$t80 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$t81 = $t80;
if ($t81) { break 3; }
$t82 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
F1197::run($l0, $l1, $l5, $l8 + $t82);
break 3;
} while (false);
F113::run($l0, $l5, 0.0, $l3);
break 2;
} while (false);
F113::run($l0, $l5, 0.0, $l8);
} while (false);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1642415027, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(114632372, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(114632372, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = F157::run(1.0, $l16);
$l19 = $l8 * $t83;
$t84 = __loadI32($l4 + 64);
$l13 = $t84;
$t85 = __loadI64($l4 + 72);
$l23 = $t85;
$t86 = __loadI32($l4 + 88);
$l17 = $t86;
$t87 = __loadI64($l4 + 96);
$l24 = $t87;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t88 = (((int)(($l16 > (0.0)))) === 0);
if ($t88) { break 2; }
$l7 = __fdiv($l19, $l16);
$l25 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t89 = ($l15 === $l6);
if ($t89) { break 2; }
$t90 = ($l24 === $l6);
if ($t90) { break 6; }
do {
do {
$l9 = ($l17 + $l5) & 0xFFFFFFFF;
$t91 = __loadF64($l9);
$l3 = $t91;
$t92 = (((int)(($l3 > (0.0)))) === 0);
if ($t92) { break 1; }
$t93 = !__ltu64($l6, $l23);
if ($t93) { break 9; }
$t94 = __loadF64((($l13 + $l5) & 0xFFFFFFFF));
$l18 = $t94;
$t95 = (($l7 * $l3) > $l18);
if ($t95) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l6 = __add64($l6, 1);
__storeI64($l9, 0);
$l16 = $l16 - $l3;
$l19 = $l19 - $l18;
$l25 = 1;
continue 2;
} while (false);
break;
}
$t96 = $l25 & 1;
if ($t96) { continue 1; }
break;
}
} while (false);
$l6 = 0;
do {
do {
$t97 = __loadI64($l2 + 48);
$t98 = ($t97 === 0);
if ($t98) { break 1; }
$l26 = $l10;
break 2;
} while (false);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l10);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l12);
F477::run(($l4 + 32) & 0xFFFFFFFF, $l10, $l10, 229264745);
$t99 = __loadI32($l4 + 32);
$l12 = $t99;
$t100 = __loadI64($l4 + 40);
$l26 = $t100;
$t101 = __loadI64($l4 + 48);
__storeI64($l2 + 48, $t101);
__storeI64($l2 + 40, $l26);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l12);
} while (false);
$l27 = ($l12 + 84) & 0xFFFFFFFF;
$l28 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l27 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
do {
do {
$t102 = ($l10 === $l6);
if ($t102) { break 1; }
$t103 = __loadI64($l0 + 264);
$t104 = __loadI32($l5);
$l25 = $t104;
$t105 = __ltu64($l25, $t103);
if ($t105) { break 2; }
F48::run(114632372, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t106 = __loadI64($l4 + 80);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
F85::run($l13);
} while (false);
do {
$t108 = __loadI64($l4 + 104);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
F85::run($l17);
} while (false);
$l3 = $l8 - $l3;
$t110 = (((int)(($l3 <= (0.01)))) === 0);
if ($t110) { break 3; }
break 11;
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$t111 = __loadI32($l0 + 256);
$l25 = ($t111 + (__mul32($l25, 3128))) & 0xFFFFFFFF;
$t112 = __loadI328U($l25 + 3036);
$t113 = (($t112 & 6) === 2);
if ($t113) { continue 1; }
break;
}
$t114 = ($l28 === $l24);
if ($t114) { break 5; }
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
do {
do {
$l9 = ((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t115 = __loadF64((($l17 + $l9) & 0xFFFFFFFF));
$l7 = $t115;
$t116 = (((int)(($l7 > (0.0)))) === 0);
if ($t116) { break 1; }
$l7 = __fdiv(($l19 * $l7), $l16);
break 2;
} while (false);
$l7 = 0.0;
$t117 = __loadF64($l25 + 2856);
$t118 = (((int)(($t117 > (0.0)))) === 0);
if ($t118) { break 1; }
$t119 = __loadI328U($l5 + 102);
$t120 = ($t119 === 14);
if ($t120) { break 1; }
$t121 = !__ltu64($l28, $l23);
if ($t121) { break 7; }
$t122 = __loadF64((($l13 + $l9) & 0xFFFFFFFF));
$l7 = $t122;
} while (false);
$t123 = __loadF64($l5 + 24);
$l18 = $t123;
do {
$t124 = (((int)(($l3 > (0.0)))) === 0);
if ($t124) { break 1; }
F113::run($l0, $l5, 0.0, $l3);
} while (false);
do {
$t125 = (((int)(($l7 > (0.0)))) === 0);
if ($t125) { break 1; }
F1197::run($l0, $l1, $l5, $l7 + $l18);
} while (false);
$l28 = __add64($l28, 1);
$l3 = $l3 + $l7;
continue 2;
} while (false);
break;
}
do {
$t126 = ($l14 === 0);
if ($t126) { break 1; }
$l7 = __u64tof($l14);
do {
do {
$t127 = (((int)(($l26 === 0))) === 0);
if ($t127) { break 1; }
$l12 = 1298624;
break 2;
} while (false);
$t128 = __loadI64($l2 + 48);
$t129 = ($t128 !== 0);
if ($t129) { break 1; }
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l26);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l12);
F477::run(($l4 + 32) & 0xFFFFFFFF, $l26, $l26, 229264745);
$t130 = __loadI32($l4 + 32);
$l12 = $t130;
$t131 = __loadI64($l4 + 40);
$l6 = $t131;
$t132 = __loadI64($l4 + 48);
__storeI64($l2 + 48, $t132);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l12);
} while (false);
$l7 = __fdiv($l3, $l7);
$l13 = ($l12 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l13 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
$t133 = ($l26 === $l6);
if ($t133) { break 10; }
$t134 = __loadI64($l0 + 264);
$t135 = __loadI32($l5);
$l17 = $t135;
$t136 = !__ltu64($l17, $t134);
if ($t136) { break 8; }
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$t137 = __loadI32($l0 + 256);
$l17 = ($t137 + (__mul32($l17, 3128))) & 0xFFFFFFFF;
$t138 = __loadI328U($l17 + 3036);
$t139 = (($t138 & 6) === 2);
if ($t139) { continue 1; }
break;
}
do {
$t140 = __loadI328U((($l17 + 1608) & 0xFFFFFFFF));
$l3 = ($t140) ? $l3 : ($l7 + $l3);
$t141 = (((int)(($l3 > (0.0)))) === 0);
if ($t141) { break 1; }
F113::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l3);
} while (false);
$t142 = __loadI328U((($l17 + 1656) & 0xFFFFFFFF));
$l3 = ($t142) ? $l3 : ($l7 + $l3);
continue 1;
}
} while (false);
$l7 = __u64tof($l15);
$t143 = __loadI328U($l11 + 3070);
$l5 = $t143;
do {
do {
$t144 = (((int)(($l26 === 0))) === 0);
if ($t144) { break 1; }
$l12 = 1298624;
break 2;
} while (false);
$t145 = __loadI64($l2 + 48);
$t146 = ($t145 !== 0);
if ($t146) { break 1; }
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l26);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l12);
F477::run(($l4 + 32) & 0xFFFFFFFF, $l26, $l26, 229264745);
$t147 = __loadI32($l4 + 32);
$l12 = $t147;
$t148 = __loadI64($l4 + 40);
$l6 = $t148;
$t149 = __loadI64($l4 + 48);
__storeI64($l2 + 48, $t149);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l12);
} while (false);
$l13 = ($l12 + 84) & 0xFFFFFFFF;
$l16 = $l3 * (0.5);
$l20 = $l7 + (-1.0);
$l8 = __fdiv($l3, $l7);
$l19 = __fdiv($l3, ($l7 + (1.0)));
$l6 = 0;
$l2 = (int)((($l5 & 255) === 3));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l13 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
$t150 = ($l26 === $l6);
if ($t150) { break 9; }
$t151 = __loadI64($l0 + 264);
$t152 = __loadI32($l5);
$l17 = $t152;
$t153 = !__ltu64($l17, $t151);
if ($t153) { break 8; }
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$t154 = __loadI32($l0 + 256);
$t155 = __loadI328U((((($t154 + (__mul32($l17, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t156 = (($t155 & 6) === 2);
if ($t156) { continue 1; }
break;
}
$l18 = __u64tof($l24);
$l7 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
$t157 = __loadI328U($l11 + 3072);
$t158 = $t157;
if ($t158 === 0) { break 1; } elseif ($t158 === 1) { break 1; } elseif ($t158 === 2) { break 1; } elseif ($t158 === 3) { break 2; } elseif ($t158 === 4) { break 8; } elseif ($t158 === 5) { break 7; } elseif ($t158 === 6) { break 8; } elseif ($t158 === 7) { break 8; } elseif ($t158 === 8) { break 3; } elseif ($t158 === 9) { break 4; } elseif ($t158 === 10) { break 5; } else { break 6; }
} while (false);
$l7 = $l3;
$t159 = $l2;
if ($t159) { break 6; }
break 7;
} while (false);
$l7 = $l3;
$t160 = ($l2 === 0);
if ($t160) { break 5; }
break 6;
} while (false);
$l7 = $l16;
break 4;
} while (false);
$t161 = !__ltu64(1, $l15);
if ($t161) { break 4; }
$l7 = __fdiv(($l3 * $l18), $l20);
break 3;
} while (false);
$l7 = $l8 * ($l18 + (0.5));
break 2;
} while (false);
$l7 = $l19 * ($l18 + (1.0));
} while (false);
$t162 = (((int)(($l7 > (0.0)))) === 0);
if ($t162) { break 1; }
F113::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l7);
} while (false);
$l24 = __add64($l24, 1);
continue 1;
}
} while (false);
F48::run(114632372, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
