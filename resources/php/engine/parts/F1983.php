<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1983 {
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
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l0 + 520);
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
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 4);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, 263056);
do {
$t5 = F674::run($l1, ($l2 + 104) & 0xFFFFFFFF);
$t6 = $t5 & 1;
if ($t6) { break 1; }
__storeI64($l2 + 96, 0);
__storeI64($l2 + 88, 4);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, 268280);
$t7 = F674::run($l1, ($l2 + 80) & 0xFFFFFFFF);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 2; }
} while (false);
$t9 = F1982::run($l0);
$l6 = $t9;
$t10 = ($l6 === 0);
if ($t10) { break 1; }
F1980::run($l0);
$t11 = __loadI32($l0 + 448);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
$t13 = __loadI64($l0 + 456);
$t14 = !__ltu64($l6, $t13);
if ($t14) { break 2; }
__storeI64($l0 + 456, $l6);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t15 = __loadI64($l0 + 480);
$l6 = $t15;
$t16 = ($l6 !== 0);
if ($t16) { break 1; }
$t17 = __loadI64($l0 + 456);
$l7 = $t17;
$t18 = __ltu64($l7, 2);
if ($t18) { break 1; }
$t19 = __loadI64($l0 + 312);
$t20 = __loadI32($l0 + 448);
$t21 = __loadI32((((($t20 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l8 = $t21;
$t22 = !__ltu64($l8, $t19);
if ($t22) { break 4; }
$t23 = __loadI64($l0 + 408);
$t24 = __loadI32($l0 + 304);
$t25 = __loadI3216U((($t24 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 24);
$l8 = $t25;
$t26 = !__ltu64($l8, $t23);
if ($t26) { break 3; }
do {
$t27 = __loadI32($l0 + 400);
$l8 = ($t27 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t28 = __loadI64($l8 + 16);
$l7 = $t28;
$t29 = __loadI64($l8 + 8);
$l9 = (int)(($l7 < -6917529027641081856));
$l7 = ($l9) ? ((__shru64($l7, 56)) & 31) : $t29;
$t30 = ($l7 === 0);
if ($t30) { break 1; }
$t31 = __loadI32($l8);
$l8 = ($l9) ? $l8 : $t31;
$t32 = __loadI328S($l8);
$t33 = (__s32($t32) <= __s32(4294967231));
if ($t33) { break 3; }
$t34 = ($l7 !== $l5);
if ($t34) { break 2; }
$t35 = __loadI32($l1);
$t36 = F20::run($l8, (($l4 < -6917529027641081856)) ? $l1 : $t35, ($l5 & 0xFFFFFFFF));
$t37 = $t36;
if ($t37) { break 2; }
break 7;
} while (false);
$t38 = ($l5 === 0);
if ($t38) { break 6; }
} while (false);
F60::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$t39 = __loadI64($l2 + 24);
$l10 = $t39;
__storeI64($l2 + 144, $l10);
$t40 = __loadI64($l2 + 16);
$l4 = $t40;
__storeI64($l2 + 136, $l4);
$t41 = __loadI32($l2 + 12);
__storeI32($l2 + 132, $t41);
$t42 = __loadI32($l2 + 8);
$l8 = $t42;
__storeI32($l2 + 128, $l8);
__storeI64($l2 + 168, 0);
__storeI64($l2 + 160, 70);
__storeI32($l2 + 156, 0);
__storeI32($l2 + 152, 285779);
do {
$t43 = F1018::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
$t45 = $l3;
if ($t45) { break 1; }
$t46 = ($l10 < 1);
if ($t46) { break 7; }
F61::run(($l2 + 128) & 0xFFFFFFFF);
break 7;
} while (false);
$l3 = (int)(($l10 < -6917529027641081856));
$l11 = ($l3) ? ((__shru64($l10, 56)) & 31) : $l4;
$l12 = ($l11 & 0xFFFFFFFF);
$l13 = ($l3) ? (($l2 + 128) & 0xFFFFFFFF) : $l8;
$t47 = __loadI32($l0 + 472);
$l8 = ((((((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t47) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t48 = __loadI32($l0 + 400);
$l14 = $t48;
$t49 = __loadI64($l0 + 408);
$l7 = $t49;
$l15 = __add64($l11, -4);
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t50 = ($l4 < 1);
if ($t50) { break 1; }
$t51 = ($l6 === 0);
if ($t51) { break 4; }
$t52 = __loadI3216U($l8);
$l3 = $t52;
$t53 = !__ltu64($l3, $l7);
if ($t53) { break 3; }
$t54 = __loadI328U((($l8 + 2) & 0xFFFFFFFF));
$l16 = $t54;
$l3 = ($l14 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t55 = __loadI32($l3);
$t56 = __loadI64($l3 + 16);
$l5 = $t56;
$l17 = (int)(($l5 < -6917529027641081856));
$l9 = ($l17) ? $l3 : $t55;
do {
$t57 = __loadI64($l3 + 8);
$l5 = ($l17) ? ((__shru64($l5, 56)) & 31) : $t57;
$l3 = (int)(($l5 === 0));
$t58 = $l3;
if ($t58) { break 1; }
$t59 = __loadI328S($l9);
$t60 = (__s32($t59) <= __s32(4294967231));
if ($t60) { break 3; }
} while (false);
do {
$t61 = (($l16 & 1) === 0);
if ($t61) { break 1; }
__storeI64($l2 + 72, -5764607523034234880);
__storeI64($l2 + 64, $l5);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, $l9);
$t62 = F674::run(($l2 + 56) & 0xFFFFFFFF, $l1);
$t63 = $t62 & 1;
if ($t63) { break 12; }
break 7;
} while (false);
do {
do {
do {
$t64 = $l3;
if ($t64) { break 1; }
$t65 = ($l5 === $l11);
if ($t65) { break 2; }
} while (false);
$t66 = ($l5 !== $l11);
if ($t66) { break 2; }
break 13;
} while (false);
$t67 = F20::run($l9, $l13, $l12);
$t68 = ($t67 === 0);
if ($t68) { break 12; }
} while (false);
$t69 = ($l5 !== 5);
if ($t69) { break 6; }
$t70 = F20::run($l9, 271143, 5);
$t71 = $t70;
if ($t71) { break 6; }
do {
$t72 = __ltu64(1, $l15);
if ($t72) { break 1; }
do {
do {
$t73 = ($l15 & 0xFFFFFFFF);
if ($t73 === 0) { break 1; } elseif ($t73 === 1) { break 2; } else { break 1; }
} while (false);
$t74 = __loadI32($l13);
$t75 = ($t74 === 2036625250);
if ($t75) { break 8; }
$t76 = __loadI32($l13);
$t77 = ($t76 !== 1819112552);
if ($t77) { break 2; }
break 8;
} while (false);
$t78 = F20::run($l13, 271143, 5);
$t79 = ($t78 === 0);
if ($t79) { break 7; }
} while (false);
$t80 = ($l10 < 1);
if ($t80) { break 13; }
F61::run(($l2 + 128) & 0xFFFFFFFF);
break 13;
} while (false);
$t81 = __loadI64($l0 + 456);
$l15 = $t81;
$t82 = __loadI32($l0 + 448);
$l8 = ((((((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t82) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t83 = __loadI32($l0 + 304);
$l18 = $t83;
$t84 = __loadI64($l0 + 312);
$l19 = $t84;
$l20 = __add64($l11, -4);
$l5 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$l4 = $l5;
$t85 = ($l4 < 2);
if ($t85) { break 1; }
$l5 = __add64($l4, -1);
$t86 = !__ltu64($l5, $l15);
if ($t86) { break 3; }
$t87 = __loadI32($l8);
$l3 = $t87;
$t88 = !__ltu64($l3, $l19);
if ($t88) { break 4; }
$l3 = ($l18 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t89 = __loadI3216U($l3 + 24);
$l9 = $t89;
$t90 = !__ltu64($l9, $l7);
if ($t90) { break 5; }
$t91 = __loadI328U($l3 + 27);
$l16 = $t91;
$l3 = ($l14 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t92 = __loadI32($l3);
$t93 = __loadI64($l3 + 16);
$l6 = $t93;
$l17 = (int)(($l6 < -6917529027641081856));
$l9 = ($l17) ? $l3 : $t92;
do {
$t94 = __loadI64($l3 + 8);
$l6 = ($l17) ? ((__shru64($l6, 56)) & 31) : $t94;
$l3 = (int)(($l6 === 0));
$t95 = $l3;
if ($t95) { break 1; }
$t96 = __loadI328S($l9);
$t97 = (__s32($t96) <= __s32(4294967231));
if ($t97) { break 7; }
} while (false);
$t98 = (($l16 & 1) === 0);
if ($t98) { break 2; }
__storeI64($l2 + 48, -5764607523034234880);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l9);
$t99 = F674::run(($l2 + 32) & 0xFFFFFFFF, $l1);
$t100 = $t99 & 1;
if ($t100) { break 12; }
break 7;
} while (false);
$t101 = ($l10 < 1);
if ($t101) { break 19; }
F61::run(($l2 + 128) & 0xFFFFFFFF);
break 19;
} while (false);
do {
do {
do {
$t102 = $l3;
if ($t102) { break 1; }
$t103 = ($l6 === $l11);
if ($t103) { break 2; }
} while (false);
$t104 = ($l6 !== $l11);
if ($t104) { break 2; }
break 12;
} while (false);
$t105 = F20::run($l9, $l13, $l12);
$t106 = ($t105 === 0);
if ($t106) { break 11; }
} while (false);
$t107 = ($l6 !== 5);
if ($t107) { break 5; }
$t108 = F20::run($l9, 271143, 5);
$t109 = $t108;
if ($t109) { break 5; }
do {
$t110 = __ltu64(1, $l20);
if ($t110) { break 1; }
do {
do {
$t111 = ($l20 & 0xFFFFFFFF);
if ($t111 === 0) { break 1; } elseif ($t111 === 1) { break 2; } else { break 1; }
} while (false);
$t112 = __loadI32($l13);
$t113 = ($t112 === 2036625250);
if ($t113) { break 7; }
$t114 = __loadI32($l13);
$t115 = ($t114 !== 1819112552);
if ($t115) { break 2; }
break 7;
} while (false);
$t116 = F20::run($l13, 271143, 5);
$t117 = ($t116 === 0);
if ($t117) { break 6; }
} while (false);
$t118 = ($l10 < 1);
if ($t118) { break 18; }
F61::run(($l2 + 128) & 0xFFFFFFFF);
break 18;
} while (false);
F41::run(775049434, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(775049434, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(775049434, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(775049434, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F46::run(775049434, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(775049434, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(775049434, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t119 = ($l10 < 1);
if ($t119) { break 1; }
F61::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
F1980::run($l0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t120 = __loadI64($l0 + 456);
$t121 = ($t120 < $l4);
if ($t121) { break 9; }
F1978::run($l0);
continue 1;
}
} while (false);
$l4 = __add64($l4, -1);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F46::run(775049434, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(775049434, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(775049434, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t122 = ($l10 < 1);
if ($t122) { break 1; }
F61::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t123 = ($l6 < $l4);
if ($t123) { break 3; }
F1981::run($l0);
$t124 = __loadI64($l0 + 480);
$l6 = $t124;
continue 1;
}
} while (false);
F1978::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
}
}
