<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2545 {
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
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l0 + 544);
$l3 = $t0;
do {
do {
$t1 = __loadI64($l1 + 16);
$l4 = $t1;
$t2 = __loadI64($l1 + 8);
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t2;
$t3 = ($l5 !== 4);
if ($t3) { break 1; }
$t4 = $l3;
if ($t4) { break 1; }
do {
$t5 = F302::run($l1, 1247984);
$t6 = $t5 & 1;
if ($t6) { break 1; }
$t7 = F302::run($l1, 1247768);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 2; }
} while (false);
$t9 = F2535::run($l0);
$l6 = $t9;
$t10 = ($l6 === 0);
if ($t10) { break 1; }
F2546::run($l0);
$t11 = __loadI64($l0 + 448);
$t12 = !__ltu64($l6, $t11);
if ($t12) { break 2; }
__storeI64($l0 + 448, $l6);
break 2;
} while (false);
$t13 = __loadI64($l0 + 448);
$l7 = $t13;
do {
do {
do {
$t14 = __loadI64($l0 + 472);
$l6 = $t14;
$t15 = ($l6 !== 0);
if ($t15) { break 1; }
$t16 = __ltu64($l7, 2);
if ($t16) { break 1; }
$t17 = __loadI64($l0 + 280);
$t18 = __loadI32($l0 + 440);
$t19 = __loadI32((((($t18 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l8 = $t19;
$t20 = !__ltu64($l8, $t17);
if ($t20) { break 3; }
$t21 = __loadI64($l0 + 400);
$t22 = __loadI32($l0 + 272);
$l9 = ($t22 + (__mul32($l8, 28))) & 0xFFFFFFFF;
$t23 = __loadI3216U($l9 + 24);
$l8 = $t23;
$t24 = !__ltu64($l8, $t21);
if ($t24) { break 2; }
$t25 = __loadI32($l0 + 392);
$l10 = ($t25 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t26 = __loadI64($l10 + 16);
$l11 = $t26;
$t27 = __loadI64($l10 + 8);
$l12 = (int)(($l11 < -6917529027641081856));
$t28 = ((($l12) ? ((__shru64($l11, 56)) & 31) : $t27) !== $l5);
if ($t28) { break 1; }
$t29 = __loadI328U($l9 + 27);
$l9 = $t29;
do {
$t30 = ($l5 === 0);
if ($t30) { break 1; }
$t31 = __loadI32($l10);
$t32 = __loadI32($l1);
$t33 = F21::run(($l12) ? $l10 : $t31, (($l4 < -6917529027641081856)) ? $l1 : $t32, ($l5 & 0xFFFFFFFF));
$t34 = $t33;
if ($t34) { break 2; }
} while (false);
F2539::run($l0);
$t35 = __loadI64($l0 + 496);
$l4 = $t35;
$t36 = ($l4 === 0);
if ($t36) { break 4; }
$t37 = $l9 & 1;
if ($t37) { break 4; }
do {
$t38 = F386::run(1248056, $l1);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
__storeI64($l0 + 496, 0);
break 5;
} while (false);
$t40 = __loadI32($l0 + 488);
$l3 = ((((__mul32((($l4 & 0xFFFFFFFF)), 12)) + $t40) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l4 === 0);
if ($t41) { break 5; }
$l4 = __add64($l4, -1);
$t42 = __loadI3216U($l3);
$l10 = $t42;
$l3 = ($l3 + 4294967284) & 0xFFFFFFFF;
$t43 = ($l10 !== $l8);
if ($t43) { continue 1; }
break;
}
__storeI64($l0 + 496, $l4);
break 4;
} while (false);
F829::run($l2, $l1);
$t44 = __loadI64($l2 + 16);
$l13 = $t44;
__storeI64($l2 + 88, $l13);
$t45 = __loadI64($l2 + 8);
$l14 = $t45;
__storeI64($l2 + 80, $l14);
$t46 = __loadI32($l2 + 4);
__storeI32($l2 + 76, $t46);
$t47 = __loadI32($l2);
$l12 = $t47;
__storeI32($l2 + 72, $l12);
do {
do {
$t48 = __loadI64($l0 + 496);
$l5 = $t48;
$t49 = ($l5 === 0);
if ($t49) { break 1; }
do {
$t50 = ($l3 === 0);
if ($t50) { break 1; }
$t51 = __loadI32($l0 + 548);
$t52 = ($t51 === 0);
if ($t52) { break 2; }
} while (false);
$l4 = 0;
do {
$t53 = F386::run(1248056, ($l2 + 72) & 0xFFFFFFFF);
$t54 = $t53 & 1;
if ($t54) { break 1; }
$t55 = F386::run(1247648, ($l2 + 72) & 0xFFFFFFFF);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 2; }
$l8 = (int)(($l13 < -6917529027641081856));
$l11 = ($l8) ? ((__shru64($l13, 56)) & 31) : $l14;
$l15 = ($l11 & 0xFFFFFFFF);
$l4 = __sub64(1, $l5);
$l16 = ($l8) ? (($l2 + 72) & 0xFFFFFFFF) : $l12;
$t57 = __loadI32($l0 + 488);
$l8 = ((((__mul32((($l5 & 0xFFFFFFFF)), 12)) + $t57) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t58 = __loadI32($l0 + 392);
$l17 = $t58;
$t59 = __loadI64($l0 + 400);
$l18 = $t59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l4 === 1);
if ($t60) { break 3; }
$t61 = __loadI3216U($l8);
$l10 = $t61;
$t62 = !__ltu64($l10, $l18);
if ($t62) { break 4; }
do {
do {
$l10 = ($l17 + (__mul32($l10, 24))) & 0xFFFFFFFF;
$t63 = __loadI64($l10 + 16);
$l5 = $t63;
$t64 = __loadI64($l10 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
$t65 = ((($l9) ? ((__shru64($l5, 56)) & 31) : $t64) !== $l11);
if ($t65) { break 1; }
$t66 = ($l11 === 0);
if ($t66) { break 2; }
$t67 = __loadI32($l10);
$t68 = F21::run(($l9) ? $l10 : $t67, $l16, $l15);
$t69 = ($t68 === 0);
if ($t69) { break 2; }
} while (false);
$l8 = ($l8 + 4294967284) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
$l4 = __sub64(0, $l4);
} while (false);
__storeI64($l0 + 496, $l4);
} while (false);
do {
$t70 = F386::run(1248104, ($l2 + 72) & 0xFFFFFFFF);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 1; }
$t72 = $l3;
if ($t72) { break 1; }
$t73 = ($l13 < 1);
if ($t73) { break 5; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
$l3 = (int)(($l13 < -6917529027641081856));
$l14 = ($l3) ? ((__shru64($l13, 56)) & 31) : $l14;
$l19 = ($l14 & 0xFFFFFFFF);
$l15 = ($l3) ? (($l2 + 72) & 0xFFFFFFFF) : $l12;
$t74 = __loadI32($l0 + 464);
$l8 = ((((((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t74) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t75 = __loadI32($l0 + 392);
$l12 = $t75;
$t76 = __loadI64($l0 + 400);
$l11 = $t76;
$l18 = __add64($l14, -4);
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t77 = ($l4 > 0);
if ($t77) { break 1; }
$t78 = __loadI32($l0 + 440);
$l8 = ((((((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t78) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t79 = __loadI32($l0 + 272);
$l16 = $t79;
$t80 = __loadI64($l0 + 280);
$l18 = $t80;
$l20 = __add64($l14, -4);
$l5 = $l7;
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
$l4 = $l5;
$t81 = ($l4 < 2);
if ($t81) { break 1; }
$l5 = __add64($l4, -1);
$t82 = !__ltu64($l5, $l7);
if ($t82) { break 5; }
$t83 = __loadI32($l8);
$l3 = $t83;
$t84 = !__ltu64($l3, $l18);
if ($t84) { break 6; }
$l10 = ($l16 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t85 = __loadI3216U($l10 + 24);
$l3 = $t85;
$t86 = !__ltu64($l3, $l11);
if ($t86) { break 7; }
$l3 = ($l12 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t87 = __loadI32($l3);
$t88 = __loadI64($l3 + 16);
$l6 = $t88;
$l9 = (int)(($l6 < -6917529027641081856));
$l17 = ($l9) ? $l3 : $t87;
$t89 = __loadI64($l3 + 8);
$l6 = ($l9) ? ((__shru64($l6, 56)) & 31) : $t89;
$t90 = __loadI328U($l10 + 27);
$t91 = (($t90 & 1) === 0);
if ($t91) { break 2; }
__storeI64($l2 + 40, -5764607523034234880);
__storeI64($l2 + 32, $l6);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, $l17);
$t92 = F302::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t93 = $t92 & 1;
if ($t93) { break 3; }
break 8;
} while (false);
$t94 = ($l13 < 1);
if ($t94) { break 14; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 14;
} while (false);
$t95 = ($l6 !== $l14);
if ($t95) { break 2; }
$t96 = ($l14 === 0);
if ($t96) { break 1; }
$t97 = F21::run($l17, $l15, $l19);
$t98 = $t97;
if ($t98) { break 2; }
} while (false);
do {
$t99 = ($l13 < 1);
if ($t99) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
F2546::run($l0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t100 = __loadI64($l0 + 448);
$t101 = ($t100 < $l4);
if ($t101) { break 13; }
F2539::run($l0);
continue 1;
}
} while (false);
$t102 = ($l6 !== 5);
if ($t102) { break 4; }
$t103 = F21::run($l17, 1058726, 5);
$t104 = $t103;
if ($t104) { break 4; }
do {
$t105 = __ltu64(1, $l20);
if ($t105) { break 1; }
do {
do {
$t106 = ($l20 & 0xFFFFFFFF);
if ($t106 === 0) { break 1; } elseif ($t106 === 1) { break 2; } else { break 1; }
} while (false);
$t107 = __loadI32($l15);
$t108 = ($t107 === 2036625250);
if ($t108) { break 6; }
$t109 = __loadI32($l15);
$t110 = ($t109 !== 1819112552);
if ($t110) { break 2; }
break 6;
} while (false);
$t111 = F21::run($l15, 1058726, 5);
$t112 = ($t111 === 0);
if ($t112) { break 5; }
} while (false);
$t113 = ($l13 < 1);
if ($t113) { break 11; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 11;
} while (false);
F48::run(775049434, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 330);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
$t114 = ($l6 === 0);
if ($t114) { break 1; }
$t115 = __loadI3216U($l8);
$l3 = $t115;
$t116 = !__ltu64($l3, $l11);
if ($t116) { break 2; }
$l3 = ($l12 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t117 = __loadI32($l3);
$t118 = __loadI64($l3 + 16);
$l5 = $t118;
$l10 = (int)(($l5 < -6917529027641081856));
$l9 = ($l10) ? $l3 : $t117;
$t119 = __loadI64($l3 + 8);
$l5 = ($l10) ? ((__shru64($l5, 56)) & 31) : $t119;
do {
do {
do {
$t120 = __loadI328U((($l8 + 2) & 0xFFFFFFFF));
$t121 = (($t120 & 1) === 0);
if ($t121) { break 1; }
__storeI64($l2 + 64, -5764607523034234880);
__storeI64($l2 + 56, $l5);
__storeI32($l2 + 52, 0);
__storeI32($l2 + 48, $l9);
$t122 = F302::run(($l2 + 48) & 0xFFFFFFFF, $l1);
$t123 = $t122 & 1;
if ($t123) { break 2; }
break 6;
} while (false);
$t124 = ($l5 !== $l14);
if ($t124) { break 2; }
$t125 = ($l14 === 0);
if ($t125) { break 1; }
$t126 = F21::run($l9, $l15, $l19);
$t127 = $t126;
if ($t127) { break 2; }
} while (false);
do {
$t128 = ($l13 < 1);
if ($t128) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t129 = ($l6 < $l4);
if ($t129) { break 10; }
F2543::run($l0);
$t130 = __loadI64($l0 + 472);
$l6 = $t130;
continue 1;
}
} while (false);
$t131 = ($l5 !== 5);
if ($t131) { break 3; }
$t132 = F21::run($l9, 1058726, 5);
$t133 = $t132;
if ($t133) { break 3; }
do {
$t134 = __ltu64(1, $l18);
if ($t134) { break 1; }
do {
do {
$t135 = ($l18 & 0xFFFFFFFF);
if ($t135 === 0) { break 1; } elseif ($t135 === 1) { break 2; } else { break 1; }
} while (false);
$t136 = __loadI32($l15);
$t137 = ($t136 === 2036625250);
if ($t137) { break 5; }
$t138 = __loadI32($l15);
$t139 = ($t138 !== 1819112552);
if ($t139) { break 2; }
break 5;
} while (false);
$t140 = F21::run($l15, 1058726, 5);
$t141 = ($t140 === 0);
if ($t141) { break 4; }
} while (false);
$t142 = ($l13 < 1);
if ($t142) { break 8; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 8;
} while (false);
F48::run(775049434, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = __add64($l4, -1);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(775049434, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
