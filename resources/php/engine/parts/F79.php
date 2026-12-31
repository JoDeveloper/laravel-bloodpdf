<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F79 {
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
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 456) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 472);
__storeI64($l4 + 664, $t0);
$t1 = __loadI64($l4 + 464);
__storeI64($l4 + 656, $t1);
$t2 = __loadI64($l4 + 456);
__storeI64($l4 + 648, $t2);
F60::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 648) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 448);
$l5 = $t3;
__storeI64($l4 + 640, $l5);
$t4 = __loadI64($l4 + 440);
$l6 = $t4;
__storeI64($l4 + 632, $l6);
$t5 = __loadI32($l4 + 436);
__storeI32($l4 + 628, $t5);
$t6 = __loadI32($l4 + 432);
$l7 = $t6;
__storeI32($l4 + 624, $l7);
$l1 = 0;
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t7 = ((($l8) ? ((__shru64($l5, 56)) & 31) : $l6) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l8) ? (($l4 + 624) & 0xFFFFFFFF) : $l7));
$l1 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F61::run(($l4 + 624) & 0xFFFFFFFF);
} while (false);
do {
do {
$t10 = ($l1 === 0);
if ($t10) { break 1; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t11 = __loadI64($l4 + 664);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t13 = __loadI64($l4 + 664);
$l5 = $t13;
$t14 = __loadI64($l4 + 656);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t14;
$t15 = ($l6 !== 0);
if ($t15) { break 1; }
do {
$t16 = ($l5 < 1);
if ($t16) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t17 = !__ltu64($l5, $l6);
if ($t17) { break 1; }
$t18 = __loadI32($l4 + 648);
$t19 = __loadI64($l4 + 664);
$l13 = $t19;
$l1 = (((($l13 < -6917529027641081856)) ? (($l4 + 648) & 0xFFFFFFFF) : $t18) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === $l5);
if ($t20) { break 2; }
$t21 = __loadI648U($l1);
$l14 = $t21;
$t22 = __ltu64(32, $l14);
if ($t22) { break 3; }
$t23 = (((((__shru64(4294981120, $l14)) & 0xFFFFFFFF)) & 1) === 0);
if ($t23) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t24 = ($l13 >= 1);
if ($t24) { break 4; }
break 5;
} while (false);
$t25 = __ltu64(31, $l10);
if ($t25) { break 2; }
$l13 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l14 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = (int)(!__ltu64($l14, $l6));
$t26 = $l8;
if ($t26) { break 8; }
$t27 = __loadI328U($l1);
$l7 = $t27;
$t28 = ($l7 === 40);
if ($t28) { break 7; }
do {
$t29 = ($l7 > 32);
if ($t29) { break 1; }
$t30 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t30) { break 8; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
$t31 = __loadI64($l4 + 664);
$t32 = ($t31 < 1);
if ($t32) { break 3; }
break 2;
} while (false);
$t33 = ($l13 < 1);
if ($t33) { break 3; }
} while (false);
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
$t34 = ($l10 !== 0);
if ($t34) { break 1; }
do {
$t35 = ($l9 === 0);
if ($t35) { break 1; }
F70::run($l11);
} while (false);
__storeI328($l0, 0);
break 5;
} while (false);
__storeI64($l0 + 24, $l9);
__storeI64($l0 + 16, $l10);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l11);
__storeI328($l0, 1);
break 4;
} while (false);
$l13 = $l14;
} while (false);
F78::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 648) & 0xFFFFFFFF, $l5, $l13);
$t36 = __loadI64($l4 + 424);
$l5 = $t36;
__storeI64($l4 + 544, $l5);
$t37 = __loadI64($l4 + 416);
__storeI64($l4 + 536, $t37);
$t38 = __loadI64($l4 + 408);
__storeI64($l4 + 528, $t38);
F60::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
$t39 = __loadI64($l4 + 400);
$l14 = $t39;
__storeI64($l4 + 616, $l14);
$t40 = __loadI64($l4 + 392);
__storeI64($l4 + 608, $t40);
$t41 = __loadI64($l4 + 384);
__storeI64($l4 + 600, $t41);
do {
$t42 = ($l5 < 1);
if ($t42) { break 1; }
F61::run(($l4 + 528) & 0xFFFFFFFF);
} while (false);
do {
do {
$t43 = $l8;
if ($t43) { break 1; }
$t44 = __loadI32($l4 + 648);
$t45 = __loadI64($l4 + 664);
$l7 = (($t45 < -6917529027641081856)) ? (($l4 + 648) & 0xFFFFFFFF) : $t44;
$t46 = __loadI328U((($l7 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t47 = ($t46 === 40);
if ($t47) { break 2; }
} while (false);
do {
$t48 = ($l14 < 1);
if ($t48) { break 1; }
F61::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
do {
$t49 = ($l9 === 0);
if ($t49) { break 1; }
F70::run($l11);
} while (false);
do {
$t50 = __loadI64($l4 + 664);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
$l1 = 1;
$l13 = __add64($l13, 1);
$l5 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l1 === 0);
if ($t52) { break 2; }
$t53 = !__ltu64($l5, $l6);
if ($t53) { break 2; }
do {
do {
do {
$t54 = __loadI328U((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t55 = ($t54 + 4294967256) & 0xFFFFFFFF;
if ($t55 === 0) { break 1; } elseif ($t55 === 1) { break 2; } else { break 3; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t56 = $l1;
if ($t56) { break 2; }
F38::run(980890993, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = __add64($l5, (((int)(($l1 !== 0)))));
continue 1;
}
} while (false);
F78::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 648) & 0xFFFFFFFF, $l13, $l5);
$t57 = __loadI64($l4 + 376);
__storeI64($l4 + 520, $t57);
$t58 = __loadI64($l4 + 368);
__storeI64($l4 + 512, $t58);
$t59 = __loadI64($l4 + 360);
__storeI64($l4 + 504, $t59);
F59::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
$t60 = __loadI64($l4 + 352);
$l13 = $t60;
$t61 = __loadI64($l4 + 344);
$l15 = $t61;
$t62 = __loadI32($l4 + 340);
$l1 = $t62;
$t63 = __loadI32($l4 + 336);
$l7 = $t63;
do {
$t64 = __loadI64($l4 + 520);
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F61::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 592, $l13);
__storeI64($l4 + 584, $l15);
__storeI32($l4 + 580, $l1);
__storeI32($l4 + 576, $l7);
__storeI64($l4 + 496, 0);
__storeI64($l4 + 488, 89);
__storeI32($l4 + 484, 0);
__storeI32($l4 + 480, 280020);
$l13 = ((int)(__ltu64($l5, $l6)));
$t66 = F58::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 600) & 0xFFFFFFFF);
$l1 = $t66;
do {
$t67 = ($l14 < 1);
if ($t67) { break 1; }
F61::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, $l13);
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
$t68 = $l1;
if ($t68 === 0) { break 1; } elseif ($t68 === 1) { break 2; } elseif ($t68 === 2) { break 3; } elseif ($t68 === 3) { break 4; } elseif ($t68 === 4) { break 5; } elseif ($t68 === 5) { break 6; } elseif ($t68 === 6) { break 7; } elseif ($t68 === 7) { break 9; } elseif ($t68 === 8) { break 10; } elseif ($t68 === 9) { break 8; } else { break 11; }
} while (false);
F75::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t69 = __loadI64($l4 + 24);
$l13 = $t69;
$t70 = __loadI64($l4 + 16);
$l14 = $t70;
do {
$t71 = __loadI64($l4 + 592);
$t72 = ($t71 < 1);
if ($t72) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t73 = ($l14 !== 1);
if ($t73) { break 1; }
do {
$l16 = \unpack('e', \pack('q', $l13))[1];
$t74 = (((int)(($l16 < (0.0)))) === 0);
if ($t74) { break 1; }
do {
$t75 = ($l9 === 0);
if ($t75) { break 1; }
F70::run($l11);
} while (false);
do {
$t76 = __loadI64($l4 + 664);
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 25;
} while (false);
$l16 = (($l16 > (1.0))) ? (1.0) : $l16;
do {
$t78 = __ltu64($l10, $l9);
if ($t78) { break 1; }
F68::run($l4, $l11, $l10, $l9, 40, 1961781987);
$t79 = __loadI32($l4);
$l11 = $t79;
$t80 = __loadI64($l4 + 8);
$l9 = $t80;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l16);
__storeI328($l1, 0);
$l10 = __add64($l10, 1);
continue 23;
} while (false);
do {
$t81 = ($l9 === 0);
if ($t81) { break 1; }
F70::run($l11);
} while (false);
do {
$t82 = __loadI64($l4 + 664);
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 23;
} while (false);
F75::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t84 = __loadI64($l4 + 56);
$l13 = $t84;
$t85 = __loadI64($l4 + 48);
$l14 = $t85;
do {
$t86 = __loadI64($l4 + 592);
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t88 = ($l14 !== 1);
if ($t88) { break 1; }
do {
$l16 = \unpack('e', \pack('q', $l13))[1];
$t89 = (((int)(($l16 < (0.0)))) === 0);
if ($t89) { break 1; }
do {
$t90 = ($l9 === 0);
if ($t90) { break 1; }
F70::run($l11);
} while (false);
do {
$t91 = __loadI64($l4 + 664);
$t92 = ($t91 < 1);
if ($t92) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 24;
} while (false);
$l16 = (($l16 > (1.0))) ? (1.0) : $l16;
do {
$t93 = __ltu64($l10, $l9);
if ($t93) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t94 = __loadI32($l4 + 32);
$l11 = $t94;
$t95 = __loadI64($l4 + 40);
$l9 = $t95;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l16);
__storeI328($l1, 1);
$l10 = __add64($l10, 1);
continue 22;
} while (false);
do {
$t96 = ($l9 === 0);
if ($t96) { break 1; }
F70::run($l11);
} while (false);
do {
$t97 = __loadI64($l4 + 664);
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 22;
} while (false);
F75::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t99 = __loadI64($l4 + 88);
$l14 = $t99;
$t100 = __loadI64($l4 + 80);
$l13 = $t100;
do {
$t101 = __loadI64($l4 + 592);
$t102 = ($t101 < 1);
if ($t102) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t103 = ($l13 !== 1);
if ($t103) { break 1; }
do {
$t104 = (((int)(((\unpack('e', \pack('q', $l14))[1]) < (0.0)))) === 0);
if ($t104) { break 1; }
do {
$t105 = ($l9 === 0);
if ($t105) { break 1; }
F70::run($l11);
} while (false);
do {
$t106 = __loadI64($l4 + 664);
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 23;
} while (false);
do {
$t108 = __ltu64($l10, $l9);
if ($t108) { break 1; }
F68::run(($l4 + 64) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t109 = __loadI32($l4 + 64);
$l11 = $t109;
$t110 = __loadI64($l4 + 72);
$l9 = $t110;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l1 + 8, $l14);
__storeI328($l1, 2);
$l10 = __add64($l10, 1);
continue 21;
} while (false);
do {
$t111 = ($l9 === 0);
if ($t111) { break 1; }
F70::run($l11);
} while (false);
do {
$t112 = __loadI64($l4 + 664);
$t113 = ($t112 < 1);
if ($t113) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 21;
} while (false);
F75::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t114 = __loadI64($l4 + 120);
$l14 = $t114;
$t115 = __loadI64($l4 + 112);
$l13 = $t115;
do {
$t116 = __loadI64($l4 + 592);
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t118 = ($l13 !== 1);
if ($t118) { break 1; }
do {
$t119 = (((int)(((\unpack('e', \pack('q', $l14))[1]) < (0.0)))) === 0);
if ($t119) { break 1; }
do {
$t120 = ($l9 === 0);
if ($t120) { break 1; }
F70::run($l11);
} while (false);
do {
$t121 = __loadI64($l4 + 664);
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 22;
} while (false);
do {
$t123 = __ltu64($l10, $l9);
if ($t123) { break 1; }
F68::run(($l4 + 96) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t124 = __loadI32($l4 + 96);
$l11 = $t124;
$t125 = __loadI64($l4 + 104);
$l9 = $t125;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l1 + 8, $l14);
__storeI328($l1, 3);
$l10 = __add64($l10, 1);
continue 20;
} while (false);
do {
$t126 = ($l9 === 0);
if ($t126) { break 1; }
F70::run($l11);
} while (false);
do {
$t127 = __loadI64($l4 + 664);
$t128 = ($t127 < 1);
if ($t128) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 20;
} while (false);
F75::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t129 = __loadI64($l4 + 152);
$l13 = $t129;
$t130 = __loadI64($l4 + 144);
$l14 = $t130;
do {
$t131 = __loadI64($l4 + 592);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t133 = ($l14 !== 1);
if ($t133) { break 1; }
do {
$l16 = \unpack('e', \pack('q', $l13))[1];
$t134 = (((int)(($l16 < (0.0)))) === 0);
if ($t134) { break 1; }
do {
$t135 = ($l9 === 0);
if ($t135) { break 1; }
F70::run($l11);
} while (false);
do {
$t136 = __loadI64($l4 + 664);
$t137 = ($t136 < 1);
if ($t137) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 21;
} while (false);
$l16 = (($l16 > (1.0))) ? (1.0) : $l16;
do {
$t138 = __ltu64($l10, $l9);
if ($t138) { break 1; }
F68::run(($l4 + 128) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t139 = __loadI32($l4 + 128);
$l11 = $t139;
$t140 = __loadI64($l4 + 136);
$l9 = $t140;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l16);
__storeI328($l1, 4);
$l10 = __add64($l10, 1);
continue 19;
} while (false);
do {
$t141 = ($l9 === 0);
if ($t141) { break 1; }
F70::run($l11);
} while (false);
do {
$t142 = __loadI64($l4 + 664);
$t143 = ($t142 < 1);
if ($t143) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 19;
} while (false);
F75::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t144 = __loadI64($l4 + 184);
$l13 = $t144;
$t145 = __loadI64($l4 + 176);
$l14 = $t145;
do {
$t146 = __loadI64($l4 + 592);
$t147 = ($t146 < 1);
if ($t147) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t148 = ($l14 !== 1);
if ($t148) { break 1; }
do {
$l16 = \unpack('e', \pack('q', $l13))[1];
$t149 = (((int)(($l16 < (0.0)))) === 0);
if ($t149) { break 1; }
do {
$t150 = ($l9 === 0);
if ($t150) { break 1; }
F70::run($l11);
} while (false);
do {
$t151 = __loadI64($l4 + 664);
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 20;
} while (false);
$l16 = (($l16 > (1.0))) ? (1.0) : $l16;
do {
$t153 = __ltu64($l10, $l9);
if ($t153) { break 1; }
F68::run(($l4 + 160) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t154 = __loadI32($l4 + 160);
$l11 = $t154;
$t155 = __loadI64($l4 + 168);
$l9 = $t155;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l16);
__storeI328($l1, 5);
$l10 = __add64($l10, 1);
continue 18;
} while (false);
do {
$t156 = ($l9 === 0);
if ($t156) { break 1; }
F70::run($l11);
} while (false);
do {
$t157 = __loadI64($l4 + 664);
$t158 = ($t157 < 1);
if ($t158) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 18;
} while (false);
F75::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t159 = __loadI64($l4 + 216);
$l14 = $t159;
$t160 = __loadI64($l4 + 208);
$l13 = $t160;
do {
$t161 = __loadI64($l4 + 592);
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t163 = ($l13 !== 1);
if ($t163) { break 1; }
do {
$t164 = (((int)(((\unpack('e', \pack('q', $l14))[1]) < (0.0)))) === 0);
if ($t164) { break 1; }
do {
$t165 = ($l9 === 0);
if ($t165) { break 1; }
F70::run($l11);
} while (false);
do {
$t166 = __loadI64($l4 + 664);
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 19;
} while (false);
do {
$t168 = __ltu64($l10, $l9);
if ($t168) { break 1; }
F68::run(($l4 + 192) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t169 = __loadI32($l4 + 192);
$l11 = $t169;
$t170 = __loadI64($l4 + 200);
$l9 = $t170;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l1 + 8, $l14);
__storeI328($l1, 6);
$l10 = __add64($l10, 1);
continue 17;
} while (false);
do {
$t171 = ($l9 === 0);
if ($t171) { break 1; }
F70::run($l11);
} while (false);
do {
$t172 = __loadI64($l4 + 664);
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 17;
} while (false);
F64::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
do {
$t174 = __loadI64($l4 + 592);
$t175 = ($t174 < 1);
if ($t175) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
$l14 = 0;
$t176 = __loadI64($l4 + 568);
$l17 = $t176;
$t177 = __loadI64($l4 + 560);
$l18 = $t177;
$t178 = __loadI32($l4 + 552);
$l19 = $t178;
$l20 = $l2;
$l13 = 0;
$l21 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l1 = ($l19 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t179 = ($l18 === $l14);
if ($t179) { break 3; }
F80::run(($l4 + 320) & 0xFFFFFFFF, $l1, $l3);
do {
$t180 = __loadI64($l4 + 320);
$t181 = ($t180 !== 1);
if ($t181) { break 1; }
$t182 = __loadI64($l4 + 328);
$l15 = $t182;
do {
$t183 = __ltu64($l13, $l21);
if ($t183) { break 1; }
$t184 = ($l13 === -1);
if ($t184) { break 9; }
F68::run(($l4 + 304) & 0xFFFFFFFF, $l8, $l13, $l21, 8, 1961781987);
$t185 = __loadI32($l4 + 304);
$l8 = $t185;
$t186 = __loadI64($l4 + 312);
$l21 = $t186;
} while (false);
__storeI64((($l8 + $l7) & 0xFFFFFFFF), $l15);
$l14 = __add64($l14, 1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 2;
} while (false);
break;
}
do {
$t187 = F67::run($l1, $l2);
$l15 = $t187;
$t188 = (($l15 & 255) !== 1);
if ($t188) { break 1; }
$l14 = __add64($l14, 1);
$l20 = ((__shru64($l15, 8)) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F69::run($l19, $l18, $l17);
do {
$t189 = ($l21 === 0);
if ($t189) { break 1; }
F70::run($l8);
} while (false);
do {
$t190 = ($l9 === 0);
if ($t190) { break 1; }
F70::run($l11);
} while (false);
do {
$t191 = __loadI64($l4 + 664);
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 17;
} while (false);
F69::run($l19, $l18, $l17);
do {
$t193 = (($l13 & -2) === 2);
if ($t193) { break 1; }
do {
$t194 = ($l21 === 0);
if ($t194) { break 1; }
F70::run($l8);
} while (false);
do {
$t195 = ($l9 === 0);
if ($t195) { break 1; }
F70::run($l11);
} while (false);
do {
$t196 = __loadI64($l4 + 664);
$t197 = ($t196 < 1);
if ($t197) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 17;
} while (false);
$l16 = 0.0;
do {
$t198 = __ltu64($l13, 3);
if ($t198) { break 1; }
$l16 = 0.0;
$t199 = __loadF64((($l8 + 16) & 0xFFFFFFFF));
$l22 = $t199;
$t200 = ($l22 < (0.0));
if ($t200) { break 1; }
$t201 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l22))[1]) & 9223372036854775807));
if ($t201) { break 1; }
$l16 = (($l22 > (0.0))) ? $l22 : (0.0);
} while (false);
do {
$t202 = ($l12 > 7);
if ($t202) { break 1; }
$t203 = __loadF64((($l8 + 8) & 0xFFFFFFFF));
$l22 = $t203;
$t204 = __loadF64($l8);
$l23 = $t204;
do {
$t205 = ($l21 === 0);
if ($t205) { break 1; }
F70::run($l8);
} while (false);
do {
$t206 = __ltu64($l10, $l9);
if ($t206) { break 1; }
F68::run(($l4 + 288) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t207 = __loadI32($l4 + 288);
$l11 = $t207;
$t208 = __loadI64($l4 + 296);
$l9 = $t208;
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI32($l1 + 32, $l20);
__storeF64($l1 + 24, $l16);
__storeF64($l1 + 16, $l22);
__storeF64($l1 + 8, $l23);
__storeI328($l1, 9);
$l10 = __add64($l10, 1);
continue 16;
} while (false);
$t209 = ($l21 === 0);
if ($t209) { continue 15; }
F70::run($l8);
continue 15;
} while (false);
$t210 = __loadI64($l4 + 592);
$l14 = $t210;
$t211 = __loadI64($l4 + 584);
$t212 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t211) === 0);
if ($t212) { break 10; }
F81::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$t213 = __loadI64($l4 + 248);
$l13 = $t213;
$t214 = __loadI64($l4 + 240);
$l14 = $t214;
$t215 = __loadI64($l4 + 592);
$t216 = ($t215 >= 1);
if ($t216) { break 11; }
break 12;
} while (false);
$t217 = __loadI64($l4 + 592);
$l14 = $t217;
$t218 = __loadI64($l4 + 584);
$t219 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t218) === 0);
if ($t219) { break 3; }
F80::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF, $l3);
$t220 = __loadI64($l4 + 280);
$l13 = $t220;
$t221 = __loadI64($l4 + 272);
$l14 = $t221;
$t222 = __loadI64($l4 + 592);
$t223 = ($t222 >= 1);
if ($t223) { break 4; }
break 5;
} while (false);
do {
$t224 = __loadI64($l4 + 592);
$t225 = ($t224 < 1);
if ($t225) { break 1; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t226 = ($l9 === 0);
if ($t226) { break 1; }
F70::run($l11);
} while (false);
do {
$t227 = __loadI64($l4 + 664);
$t228 = ($t227 < 1);
if ($t228) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 13;
} while (false);
F44::run(980890993, 389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 0.0;
$t229 = ($l14 < 1);
if ($t229) { break 3; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
break 3;
} while (false);
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$t230 = ($l14 !== 1);
if ($t230) { break 3; }
$l16 = \unpack('e', \pack('q', $l13))[1];
$t231 = ($l16 < (0.0));
if ($t231) { break 2; }
} while (false);
do {
$t232 = __ltu64($l10, $l9);
if ($t232) { break 1; }
F68::run(($l4 + 256) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t233 = __loadI32($l4 + 256);
$l11 = $t233;
$t234 = __loadI64($l4 + 264);
$l9 = $t234;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l16);
__storeI328($l1, 8);
$l10 = __add64($l10, 1);
continue 7;
} while (false);
do {
$t235 = ($l9 === 0);
if ($t235) { break 1; }
F70::run($l11);
} while (false);
do {
$t236 = __loadI64($l4 + 664);
$t237 = ($t236 < 1);
if ($t237) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
do {
$t238 = ($l9 === 0);
if ($t238) { break 1; }
F70::run($l11);
} while (false);
do {
$t239 = __loadI64($l4 + 664);
$t240 = ($t239 < 1);
if ($t240) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
$l13 = 0;
$t241 = ($l14 < 1);
if ($t241) { break 3; }
F61::run(($l4 + 576) & 0xFFFFFFFF);
break 3;
} while (false);
F61::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$t242 = ($l14 === 1);
if ($t242) { break 1; }
do {
$t243 = ($l9 === 0);
if ($t243) { break 1; }
F70::run($l11);
} while (false);
do {
$t244 = __loadI64($l4 + 664);
$t245 = ($t244 < 1);
if ($t245) { break 1; }
F61::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
do {
$t246 = __ltu64($l10, $l9);
if ($t246) { break 1; }
F68::run(($l4 + 224) & 0xFFFFFFFF, $l11, $l10, $l9, 40, 1961781987);
$t247 = __loadI32($l4 + 224);
$l11 = $t247;
$t248 = __loadI64($l4 + 232);
$l9 = $t248;
} while (false);
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l1 + 8, $l13);
__storeI328($l1, 7);
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 672) & 0xFFFFFFFF;
}
}
