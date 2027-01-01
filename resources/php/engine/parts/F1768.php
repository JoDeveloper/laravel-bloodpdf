<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1768 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l4 <= (0.0));
if ($t0) { break 1; }
do {
$t1 = __loadI64($l0 + 264);
$t2 = __loadI32($l2 + 84);
$l6 = $t2;
$t3 = !__ltu64($l6, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 256);
$t5 = __loadI328U((((($t4 + (__mul32($l6, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t6 = (($t5 & 28) === 4);
if ($t6) { break 2; }
$l7 = $l4;
do {
do {
do {
$t7 = (($l3 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 3; } else { break 2; }
} while (false);
$l7 = $l4 * (0.5);
break 2;
} while (false);
$l7 = 0.0;
} while (false);
do {
$t8 = __loadI64($l0 + 2136);
$t9 = __loadI32($l2 + 88);
$l3 = $t9;
$t10 = !__ltu64($l3, $t8);
if ($t10) { break 1; }
$t11 = __loadF64($l2 + 8);
$l8 = $t11;
$t12 = __loadF64($l2 + 24);
$l9 = $l4 + $t12;
$t13 = __loadI32($l0 + 2128);
$l3 = ($t13 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t14 = __loadF64($l3 + 64);
$l10 = $t14;
$t15 = __loadF64($l3 + 80);
$t16 = F152::run(0.0, ($l9 - $l10) - $t15);
$l11 = $t16;
do {
do {
$t17 = __loadI64($l2 + 40);
$l12 = $t17;
$t18 = (((int)(($l12 === 0))) === 0);
if ($t18) { break 1; }
$l3 = 1298368;
break 2;
} while (false);
$t19 = __loadI32($l2 + 32);
$l3 = $t19;
$t20 = __loadI64($l2 + 48);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l5 + 56, 0);
__storeI64($l5 + 48, $l12);
__storeI32($l5 + 44, 0);
__storeI32($l5 + 40, $l3);
F477::run(($l5 + 40) & 0xFFFFFFFF, $l12, $l12, 3825989153);
$t22 = __loadI32($l5 + 40);
$l3 = $t22;
$t23 = __loadI64($l5 + 48);
$l13 = $t23;
$t24 = __loadI64($l5 + 56);
__storeI64($l2 + 48, $t24);
__storeI64($l2 + 40, $l13);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l3);
} while (false);
$l14 = $l10 + $l8;
$l15 = $l4 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$t25 = ($l12 === 0);
if ($t25) { break 1; }
do {
$t26 = __loadI64($l0 + 264);
$t27 = __loadI32((($l3 + 84) & 0xFFFFFFFF));
$l6 = $t27;
$t28 = !__ltu64($l6, $t26);
if ($t28) { break 1; }
$t29 = __loadI32($l0 + 256);
$l6 = ($t29 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t30 = __loadI328U((($l6 + 3036) & 0xFFFFFFFF));
$t31 = (($t30 & 6) !== 2);
if ($t31) { break 1; }
$t32 = __loadI328U((($l6 + 1368) & 0xFFFFFFFF));
$l16 = $t32;
$t33 = ($l16 === 2);
if ($t33) { break 9; }
do {
$t34 = ($l16 !== 3);
if ($t34) { break 1; }
$t35 = __loadF64((($l6 + 1360) & 0xFFFFFFFF));
$t36 = ($t35 != (0.0));
if ($t36) { break 10; }
} while (false);
$l17 = 1;
do {
$l18 = ($l6 + 1416) & 0xFFFFFFFF;
$t37 = __loadI328U($l18);
$l19 = $t37;
$t38 = ($l19 === 2);
if ($t38) { break 1; }
do {
$t39 = ($l19 !== 3);
if ($t39) { break 1; }
$t40 = __loadF64((($l6 + 1408) & 0xFFFFFFFF));
$t41 = ($t40 != (0.0));
if ($t41) { break 2; }
} while (false);
$t42 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$l19 = $t42;
$t43 = ($l19 === 2);
if ($t43) { break 1; }
do {
$t44 = ($l19 !== 3);
if ($t44) { break 1; }
$t45 = __loadF64((($l6 + 1480) & 0xFFFFFFFF));
$t46 = ($t45 != (0.0));
if ($t46) { break 2; }
} while (false);
$t47 = __loadI328U((($l6 + 1560) & 0xFFFFFFFF));
$l19 = $t47;
$t48 = ($l19 === 2);
if ($t48) { break 1; }
do {
$t49 = ($l19 !== 3);
if ($t49) { break 1; }
$t50 = __loadF64((($l6 + 1552) & 0xFFFFFFFF));
$t51 = ($t50 != (0.0));
if ($t51) { break 2; }
} while (false);
$t52 = __loadI328U((($l6 + 1584) & 0xFFFFFFFF));
$l19 = $t52;
$t53 = ($l19 === 2);
if ($t53) { break 1; }
$t54 = __loadF64((($l6 + 1576) & 0xFFFFFFFF));
$l17 = ((int)(($l19 === 3))) & ((int)(($t54 != (0.0))));
} while (false);
$t55 = $l16;
if ($t55) { break 8; }
$t56 = __loadI328U($l18);
$t57 = $t56;
if ($t57) { break 8; }
$t58 = ($l17 === 0);
if ($t58) { break 6; }
$t59 = __loadI64($l0 + 2136);
$t60 = __loadI32((($l3 + 88) & 0xFFFFFFFF));
$l16 = $t60;
$t61 = !__ltu64($l16, $t59);
if ($t61) { break 3; }
$t62 = __loadI32($l0 + 2128);
$l16 = ($t62 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t63 = __loadF64($l16 + 32);
$l10 = $t63;
$t64 = __loadF64($l16 + 48);
$l20 = $t64;
$t65 = __loadF64($l16 + 64);
$l21 = $t65;
$t66 = __loadF64($l16 + 80);
$l22 = $t66;
$l8 = (($l10 + $l20) + $l21) + $l22;
$t67 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t68 = ($t67 === 0);
if ($t68) { break 4; }
F511::run(($l5 + 24) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF, $l11);
do {
$t69 = __loadI64($l5 + 24);
$t70 = ($t69 !== 1);
if ($t70) { break 1; }
$t71 = __loadI328U((($l6 + 3037) & 0xFFFFFFFF));
$t72 = __loadI64($l5 + 32);
$t73 = F1141::run($t71, \unpack('e', \pack('q', $t72))[1], $l10, $l20, $l21, $l22);
$t74 = F1066::run($l6, $t73, $l11, $l10, $l20, $l21, $l22);
$l8 = $l8 + $t74;
$t75 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l23 = $t75;
break 6;
} while (false);
$t76 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l23 = $t76;
$l8 = $l23;
break 5;
} while (false);
$t77 = ($l7 > (0.0));
if ($t77) { break 6; }
break 15;
} while (false);
do {
$t78 = (((int)(($l7 > (0.0)))) === 0);
if ($t78) { break 1; }
$l3 = ($l0 + 1752) & 0xFFFFFFFF;
$t79 = __loadI6416U($l2 + 100);
$l12 = $t79;
$t80 = __loadI6432U($l2 + 96);
$l13 = $t80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = ($l12 === 0);
if ($t81) { break 2; }
F629::run($l3, $l13, 0.0, $l7);
$l12 = __add64($l12, -1);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
__storeF64($l2 + 24, $l9);
F907::run($l0, $l1, $l2);
break 18;
} while (false);
F48::run(1912994576, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l23 = $t82;
$t83 = F152::run(0.0, $l23 - $l8);
$t84 = F1066::run($l6, $t83, $l11, $l10, $l20, $l21, $l22);
$l8 = $l8 + $t84;
} while (false);
$t85 = (((int)(((\abs(($l8 - $l23))) > (0.01)))) === 0);
if ($t85) { break 1; }
F1478::run($l0, $l1, $l3, $l8);
} while (false);
$t86 = (((int)(($l7 > (0.0)))) === 0);
if ($t86) { break 10; }
} while (false);
F113::run($l0, $l3, 0.0, $l7);
break 9;
} while (false);
$t87 = ($l17 === 0);
if ($t87) { break 2; }
} while (false);
$l24 = (int)(($l16 === 0));
$t88 = __loadI64($l0 + 2136);
$t89 = __loadI32((($l3 + 88) & 0xFFFFFFFF));
$l16 = $t89;
$t90 = !__ltu64($l16, $t88);
if ($t90) { break 2; }
$l17 = ($l6 + 1352) & 0xFFFFFFFF;
$t91 = __loadI32($l0 + 2128);
$l16 = ($t91 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t92 = __loadF64($l16 + 16);
$t93 = __loadI328U((($l6 + 1656) & 0xFFFFFFFF));
$l18 = $t93;
$l20 = ($l18) ? $t92 : (0.0);
$t94 = __loadF64($l16);
$t95 = __loadI328U((($l6 + 1608) & 0xFFFFFFFF));
$l19 = $t95;
$l21 = ($l19) ? $t94 : (0.0);
$t96 = __loadF64($l16 + 32);
$l10 = $t96;
$t97 = __loadF64($l16 + 48);
$l22 = $t97;
$t98 = __loadF64($l16 + 64);
$l23 = $t98;
$t99 = __loadF64($l16 + 80);
$l25 = $t99;
$l8 = (($l10 + $l22) + $l23) + $l25;
do {
$t100 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t101 = ($t100 === 0);
if ($t101) { break 1; }
F511::run(($l5 + 8) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF, $l11);
do {
$t102 = __loadI64($l5 + 8);
$t103 = ($t102 !== 1);
if ($t103) { break 1; }
$t104 = __loadI328U((($l6 + 3037) & 0xFFFFFFFF));
$t105 = __loadI64($l5 + 16);
$t106 = F1141::run($t104, \unpack('e', \pack('q', $t105))[1], $l10, $l22, $l23, $l25);
$t107 = F1066::run($l6, $t106, $l11, $l10, $l22, $l23, $l25);
$l8 = $l8 + $t107;
break 8;
} while (false);
$t108 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l8 = $t108;
break 7;
} while (false);
$t109 = $l24;
if ($t109) { break 5; }
$t110 = __loadI328U((($l6 + 1416) & 0xFFFFFFFF));
$t111 = ($t110 === 0);
if ($t111) { break 5; }
$t112 = F255::run($l17, $l11);
$t113 = F255::run(($l6 + 1400) & 0xFFFFFFFF, $l11);
$t114 = F152::run(0.0, (((($l11 - $t112) - $t113) - $l21) - $l20) - $l8);
$t115 = F1066::run($l6, $t114, $l11, $l10, $l22, $l23, $l25);
$l8 = $l8 + $t115;
break 6;
} while (false);
$t116 = __loadI328U($l18);
$l17 = $t116;
$t117 = ($l16 === 0);
if ($t117) { break 2; }
$t118 = (($l17 & 255) === 0);
if ($t118) { break 6; }
do {
$t119 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t120 = $t119;
if ($t120) { break 1; }
$t121 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
F1478::run($l0, $l1, $l3, $l4 + $t121);
break 7;
} while (false);
$t122 = __loadI328U((($l6 + 1608) & 0xFFFFFFFF));
$t123 = $t122;
if ($t123) { break 6; }
$t124 = __loadI328U((($l6 + 1656) & 0xFFFFFFFF));
$t125 = $t124;
if ($t125) { break 3; }
F113::run($l0, $l3, 0.0, $l15);
break 6;
} while (false);
F48::run(1912994576, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t126 = (($l17 & 255) === 0);
if ($t126) { break 4; }
} while (false);
F113::run($l0, $l3, 0.0, $l4);
break 3;
} while (false);
do {
do {
$t127 = __loadI328U((($l6 + 1560) & 0xFFFFFFFF));
$l16 = $t127;
$t128 = ($l16 === 2);
if ($t128) { break 1; }
do {
$t129 = ($l16 !== 3);
if ($t129) { break 1; }
$t130 = __loadF64((($l6 + 1552) & 0xFFFFFFFF));
$t131 = ($t130 != (0.0));
if ($t131) { break 2; }
} while (false);
$t132 = __loadI328U((($l6 + 1584) & 0xFFFFFFFF));
$l16 = $t132;
$t133 = ($l16 === 2);
if ($t133) { break 1; }
$t134 = ($l16 !== 3);
if ($t134) { break 2; }
$t135 = __loadF64((($l6 + 1576) & 0xFFFFFFFF));
$t136 = ($t135 == (0.0));
if ($t136) { break 2; }
} while (false);
$t137 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$t138 = F152::run(0.0, $t137 - $l8);
$t139 = F1066::run($l6, $t138, $l11, $l10, $l22, $l23, $l25);
$l8 = $l8 + $t139;
break 2;
} while (false);
$t140 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l8 = $t140;
} while (false);
do {
$l16 = ($l3 + 24) & 0xFFFFFFFF;
$t141 = __loadF64($l16);
$l10 = $t141;
$t142 = (((int)(((\abs(($l8 - $l10))) > (0.01)))) === 0);
if ($t142) { break 1; }
F1478::run($l0, $l1, $l3, $l8);
$t143 = __loadF64($l16);
$l10 = $t143;
} while (false);
$t144 = __loadI328U($l6 + 3074);
$t145 = F1069::run($l17, ($l6 + 1400) & 0xFFFFFFFF, (int)(($l19 === 0)), (int)(($l18 === 0)), $l21, $l20, $l14, $l11, $l10, 0, 0.0, 0.0, $t144);
$t146 = __loadF64((($l3 + 8) & 0xFFFFFFFF));
$l8 = $t145 - $t146;
$t147 = (((int)(((\abs($l8)) > (0.001)))) === 0);
if ($t147) { break 1; }
F113::run($l0, $l3, 0.0, $l8);
} while (false);
$l12 = __add64($l12, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1912994576, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1912994576, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
