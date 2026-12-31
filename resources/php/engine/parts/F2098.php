<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2098 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l3 + 16);
$l5 = $t0;
$t1 = __loadI64($l3 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __ltu64($l6, 2);
if ($t2) { break 1; }
do {
$t3 = __loadI64($l1 + 16);
$l7 = $t3;
$t4 = __loadI64($l1 + 8);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t4;
$t5 = ($l8 !== 0);
if ($t5) { break 1; }
$t6 = __loadI64($l1 + 16);
$l9 = $t6;
__storeI64($l4 + 128, $l9);
$t7 = __loadI64($l1 + 8);
__storeI64($l4 + 120, $t7);
$t8 = __loadI64($l1);
__storeI64($l4 + 112, $t8);
do {
do {
$t9 = ($l9 > 0);
if ($t9) { break 1; }
$t10 = ($l9 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F179::run(($l4 + 112) & 0xFFFFFFFF);
$t11 = __loadI64($l4 + 128);
$l9 = $t11;
} while (false);
$t12 = __loadI64($l4 + 120);
$l10 = $t12;
$t13 = __loadI32($l4 + 116);
$l1 = $t13;
$t14 = __loadI32($l4 + 112);
$l11 = $t14;
break 8;
} while (false);
$t15 = __loadI32($l3);
$l12 = $t15;
do {
$t16 = __loadI32($l1);
$l13 = (($l7 < -6917529027641081856)) ? $l1 : $t16;
$t17 = F2015::run($l13, $l8, 0, $l8, $l2);
$l14 = $t17;
$t18 = ($l14 !== $l8);
if ($t18) { break 1; }
$t19 = __loadI64($l1 + 16);
$l9 = $t19;
__storeI64($l4 + 104, $l9);
$t20 = __loadI64($l1 + 8);
__storeI64($l4 + 96, $t20);
$t21 = __loadI64($l1);
__storeI64($l4 + 88, $t21);
do {
do {
$t22 = ($l9 > 0);
if ($t22) { break 1; }
$t23 = ($l9 !== -5764607523034234880);
if ($t23) { break 2; }
} while (false);
F179::run(($l4 + 88) & 0xFFFFFFFF);
$t24 = __loadI64($l4 + 104);
$l9 = $t24;
} while (false);
$t25 = __loadI64($l4 + 96);
$l10 = $t25;
$t26 = __loadI32($l4 + 92);
$l1 = $t26;
$t27 = __loadI32($l4 + 88);
$l11 = $t27;
break 8;
} while (false);
$t28 = !__ltu64($l14, $l8);
if ($t28) { break 2; }
$l15 = __add64($l14, 1);
$t29 = F1356::run(($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l15), $l2);
$l7 = $t29;
F19::run(($l4 + 48) & 0xFFFFFFFF, __add64($l7, 1), 0, __add64($l6, -1), 0);
$t30 = __loadI64($l4 + 56);
$t31 = (((int)(($t30 === 0))) === 0);
if ($t31) { break 3; }
$t32 = __loadI64($l4 + 48);
$l10 = __add64($l8, $t32);
$t33 = __ltu64($l10, $l8);
if ($t33) { break 4; }
$l12 = (($l5 < -6917529027641081856)) ? $l3 : $l12;
$t34 = __ltu64(23, $l10);
if ($t34) { break 6; }
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t35 = ($l1 !== 24);
if ($t35) { break 1; }
$t36 = __loadI64($l4 + 80);
__storeI64($l4 + 168, $t36);
$t37 = __loadI64($l4 + 72);
__storeI64($l4 + 160, $t37);
$t38 = __loadI64($l4 + 64);
__storeI64($l4 + 152, $t38);
F2017::run(($l4 + 152) & 0xFFFFFFFF, 0, $l13, $l8, 0, $l14);
F2017::run(($l4 + 152) & 0xFFFFFFFF, $l14, $l12, $l6, 0, $l6);
$l7 = __add64($l14, $l6);
$l5 = __add64(($l14 ^ -1), $l8);
$l1 = ((((($l14 & 0xFFFFFFFF)) + $l13) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l11 = $l2 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l5 === 0);
if ($t39) { break 2; }
do {
do {
$t40 = __loadI328U($l1);
$l3 = $t40;
$t41 = ($l3 !== $l11);
if ($t41) { break 1; }
F2017::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l12, $l6, 0, $l6);
$l14 = $l6;
break 2;
} while (false);
$t42 = __ltu64(23, $l7);
if ($t42) { break 10; }
__storeI328((((($l4 + 152) & 0xFFFFFFFF) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
$l14 = 1;
} while (false);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = __add64($l14, $l7);
continue 1;
}
} while (false);
F803::run($l4, ($l4 + 152) & 0xFFFFFFFF, $l10, 2797943111);
$t43 = __loadI64($l4 + 16);
$l9 = $t43;
$t44 = __loadI64($l4 + 8);
$l10 = $t44;
$t45 = __loadI32($l4 + 4);
$l1 = $t45;
$t46 = __loadI32($l4);
$l11 = $t46;
break 9;
} while (false);
__storeI328((((($l4 + 64) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF), 0);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F42::run(1398971555);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1398971555, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(549893764, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(549893764, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1398971555, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F138::run(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 0, $l10, 1, 2797943111);
$t47 = __loadI64($l4 + 32);
$t48 = __ltu64($t47, $l10);
if ($t48) { break 2; }
$t49 = __loadI32($l4 + 24);
$l11 = $t49;
$t50 = __loadI64($l4 + 40);
$l9 = $t50;
__storeI64($l4 + 144, $l10);
__storeI32($l4 + 136, $l11);
F2016::run($l11, $l10, 0, $l13, $l8, 0, $l14);
F2016::run($l11, $l10, $l14, $l12, $l6, 0, $l6);
$l5 = __add64($l14, $l6);
do {
do {
$t51 = __ltu64((__shru64((__add64($l8, ($l14 ^ -1))), 4)), $l7);
if ($t51) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t52 = F2015::run($l13, $l8, $l15, $l8, $l2);
$l7 = $t52;
$t53 = ($l7 === $l15);
if ($t53) { break 1; }
$l14 = __sub64($l7, $l15);
F2016::run($l11, $l10, $l5, $l13, $l8, $l15, $l14);
$l5 = __add64($l14, $l5);
} while (false);
$t54 = ($l7 === $l8);
if ($t54) { break 3; }
F2016::run($l11, $l10, $l5, $l12, $l6, 0, $l6);
$l15 = __add64($l7, 1);
$l5 = __add64($l5, $l6);
continue 1;
}
} while (false);
$l1 = $l2 & 255;
$l14 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t55 = __ltu64(63, (__sub64($l8, $l15)));
if ($t55) { break 1; }
$l2 = $l2 & 255;
break 3;
} while (false);
$l3 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t56 = __loadI328U($l3 + 16);
$l16 = $t56;
$t57 = __loadI328U($l3 + 17);
$l17 = $t57;
$t58 = __loadI328U($l3 + 18);
$l18 = $t58;
$t59 = __loadI328U($l3 + 19);
$l19 = $t59;
$t60 = __loadI328U($l3 + 20);
$l20 = $t60;
$t61 = __loadI328U($l3 + 21);
$l21 = $t61;
$t62 = __loadI328U($l3 + 22);
$l22 = $t62;
$t63 = __loadI328U($l3 + 23);
$l23 = $t63;
$t64 = __loadI328U($l3 + 24);
$l24 = $t64;
$t65 = __loadI328U($l3 + 25);
$l25 = $t65;
$t66 = __loadI328U($l3 + 26);
$l26 = $t66;
$t67 = __loadI328U($l3 + 27);
$l27 = $t67;
$t68 = __loadI328U($l3 + 28);
$l28 = $t68;
$t69 = __loadI328U($l3 + 29);
$l29 = $t69;
$t70 = __loadI328U($l3 + 30);
$l30 = $t70;
$t71 = __loadI328U($l3 + 31);
$l31 = $t71;
$t72 = __loadI328U($l3);
$t73 = __loadI328U($l3 + 1);
$t74 = __loadI328U($l3 + 2);
$t75 = __loadI328U($l3 + 3);
$t76 = __loadI328U($l3 + 4);
$t77 = __loadI328U($l3 + 5);
$t78 = __loadI328U($l3 + 6);
$t79 = __loadI328U($l3 + 7);
$t80 = __loadI328U($l3 + 8);
$t81 = __loadI328U($l3 + 9);
$t82 = __loadI328U($l3 + 10);
$t83 = __loadI328U($l3 + 11);
$t84 = __loadI328U($l3 + 12);
$t85 = __loadI328U($l3 + 13);
$t86 = __loadI328U($l3 + 14);
$t87 = __loadI328U($l3 + 15);
$t88 = F748::run((0 - ((int)(($t72 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t73 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t74 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t75 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t76 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t77 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t78 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t79 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t80 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t81 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t82 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t83 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t84 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t85 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t86 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t87 === $l1)))) & 0xFFFFFFFF);
$l32 = $t88;
$t89 = F748::run((0 - ((int)(($l16 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l1)))) & 0xFFFFFFFF);
$l16 = $t89;
$t90 = __loadI328U((($l3 + 63) & 0xFFFFFFFF));
$l17 = $t90;
$t91 = __loadI328U((($l3 + 62) & 0xFFFFFFFF));
$l18 = $t91;
$t92 = __loadI328U((($l3 + 61) & 0xFFFFFFFF));
$l19 = $t92;
$t93 = __loadI328U((($l3 + 60) & 0xFFFFFFFF));
$l20 = $t93;
$t94 = __loadI328U((($l3 + 59) & 0xFFFFFFFF));
$l21 = $t94;
$t95 = __loadI328U((($l3 + 58) & 0xFFFFFFFF));
$l22 = $t95;
$t96 = __loadI328U((($l3 + 57) & 0xFFFFFFFF));
$l23 = $t96;
$t97 = __loadI328U((($l3 + 56) & 0xFFFFFFFF));
$l24 = $t97;
$t98 = __loadI328U((($l3 + 55) & 0xFFFFFFFF));
$l25 = $t98;
$t99 = __loadI328U((($l3 + 54) & 0xFFFFFFFF));
$l26 = $t99;
$t100 = __loadI328U((($l3 + 53) & 0xFFFFFFFF));
$l27 = $t100;
$t101 = __loadI328U((($l3 + 52) & 0xFFFFFFFF));
$l28 = $t101;
$t102 = __loadI328U((($l3 + 51) & 0xFFFFFFFF));
$l29 = $t102;
$t103 = __loadI328U((($l3 + 50) & 0xFFFFFFFF));
$l30 = $t103;
$t104 = __loadI328U((($l3 + 49) & 0xFFFFFFFF));
$l31 = $t104;
$t105 = __loadI328U((($l3 + 48) & 0xFFFFFFFF));
$l33 = $t105;
$t106 = __loadI328U((($l3 + 32) & 0xFFFFFFFF));
$t107 = __loadI328U((($l3 + 33) & 0xFFFFFFFF));
$t108 = __loadI328U((($l3 + 34) & 0xFFFFFFFF));
$t109 = __loadI328U((($l3 + 35) & 0xFFFFFFFF));
$t110 = __loadI328U((($l3 + 36) & 0xFFFFFFFF));
$t111 = __loadI328U((($l3 + 37) & 0xFFFFFFFF));
$t112 = __loadI328U((($l3 + 38) & 0xFFFFFFFF));
$t113 = __loadI328U((($l3 + 39) & 0xFFFFFFFF));
$t114 = __loadI328U((($l3 + 40) & 0xFFFFFFFF));
$t115 = __loadI328U((($l3 + 41) & 0xFFFFFFFF));
$t116 = __loadI328U((($l3 + 42) & 0xFFFFFFFF));
$t117 = __loadI328U((($l3 + 43) & 0xFFFFFFFF));
$t118 = __loadI328U((($l3 + 44) & 0xFFFFFFFF));
$t119 = __loadI328U((($l3 + 45) & 0xFFFFFFFF));
$t120 = __loadI328U((($l3 + 46) & 0xFFFFFFFF));
$t121 = __loadI328U((($l3 + 47) & 0xFFFFFFFF));
$t122 = F748::run((0 - ((int)(($t106 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t107 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t108 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t109 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t110 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t111 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t112 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t113 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t114 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t115 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t116 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t117 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t118 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t119 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t120 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t121 === $l1)))) & 0xFFFFFFFF);
$t123 = F748::run((0 - ((int)(($l33 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l1)))) & 0xFFFFFFFF);
$l7 = ((($t122 | (($t123 << (16 & 31)) & 0xFFFFFFFF))) << (32 & 63)) | (($l32 | (($l16 << (16 & 31)) & 0xFFFFFFFF)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t124 = ($l7 === 0);
if ($t124) { break 2; }
do {
$l34 = __add64((__ctz64($l7)), $l15);
$t125 = ($l34 === $l14);
if ($t125) { break 1; }
$l35 = __sub64($l34, $l14);
F2016::run($l11, $l10, $l5, $l13, $l8, $l14, $l35);
$l5 = __add64($l35, $l5);
} while (false);
F2136::run(($l4 + 136) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l14 = __add64($l34, 1);
$l5 = __add64($l5, $l6);
$l7 = (__add64($l7, -1)) & $l7;
continue 1;
}
} while (false);
$l15 = __add64($l15, 64);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = (__ltu64($l15, $l8)) ? $l8 : $l15;
$l1 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l15;
$t126 = ($l34 === $l7);
if ($t126) { break 2; }
$l15 = __add64($l7, 1);
$t127 = __loadI328U($l1);
$l3 = $t127;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t128 = ($l3 !== $l2);
if ($t128) { continue 1; }
break;
}
do {
$t129 = ($l7 === $l14);
if ($t129) { break 1; }
$l7 = __sub64($l7, $l14);
F2016::run($l11, $l10, $l5, $l13, $l8, $l14, $l7);
$l5 = __add64($l5, $l7);
} while (false);
F2136::run(($l4 + 136) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l5 = __add64($l5, $l6);
$l14 = $l15;
continue 2;
} while (false);
break;
}
$t130 = !__ltu64($l14, $l8);
if ($t130) { break 1; }
F2016::run($l11, $l10, $l5, $l13, $l8, $l14, __sub64($l8, $l14));
} while (false);
$l1 = 0;
} while (false);
__storeI32($l0, $l11);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l10);
__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1398971555, 152);
throw new \RuntimeException('wasm trap: unreachable');
}
}
