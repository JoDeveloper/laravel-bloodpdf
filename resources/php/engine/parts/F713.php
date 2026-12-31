<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F713 {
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
$l4 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 168) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l4 + 184);
$l5 = $t0;
__storeI64($l4 + 552, $l5);
$t1 = __loadI64($l4 + 176);
$l6 = $t1;
__storeI64($l4 + 544, $l6);
$t2 = __loadI32($l4 + 172);
__storeI32($l4 + 540, $t2);
$t3 = __loadI32($l4 + 168);
$l2 = $t3;
__storeI32($l4 + 536, $l2);
do {
do {
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? ((__shru64($l5, 56)) & 31) : $l6;
$t4 = __ltu64(4, $l6);
if ($t4) { break 1; }
do {
$t5 = ($l5 < 1);
if ($t5) { break 1; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 263642);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$l7 = ($l7) ? (($l4 + 536) & 0xFFFFFFFF) : $l2;
$t6 = __loadI328S($l7);
$t7 = (__s32($t6) <= __s32(4294967231));
if ($t7) { break 1; }
do {
$t8 = ($l6 === 5);
if ($t8) { break 1; }
$t9 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 536) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
$t10 = (__s32($t9) <= __s32(4294967231));
if ($t10) { break 3; }
} while (false);
__storeI64($l4 + 232, -5764607523034234880);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, $l7);
__storeI64($l4 + 224, 5);
F828::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
__storeI32($l4 + 516, 0);
$t11 = __loadI64($l4 + 160);
$l5 = $t11;
__storeI64($l4 + 528, $l5);
$t12 = __loadI64($l4 + 152);
$l6 = $t12;
__storeI64($l4 + 520, $l6);
$t13 = __loadI32($l4 + 144);
$l7 = $t13;
__storeI32($l4 + 512, $l7);
$l2 = 1;
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t14 = ((($l8) ? ((__shru64($l5, 56)) & 31) : $l6) !== 5);
if ($t14) { break 1; }
$t15 = F20::run(($l8) ? (($l4 + 512) & 0xFFFFFFFF) : $l7, 300373, 5);
$l2 = (int)(($t15 !== 0));
} while (false);
do {
$t16 = ($l5 < 1);
if ($t16) { break 1; }
F61::run(($l4 + 512) & 0xFFFFFFFF);
} while (false);
do {
$t17 = ($l2 === 0);
if ($t17) { break 1; }
do {
$t18 = __loadI64($l4 + 552);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 300349);
break 9;
} while (false);
$l9 = ($l0 + 16) & 0xFFFFFFFF;
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = 5;
$t20 = __loadI64($l4 + 552);
$l11 = $t20;
$t21 = __loadI64($l4 + 544);
$l2 = (int)(($l11 < -6917529027641081856));
$l5 = ($l2) ? ((__shru64($l11, 56)) & 31) : $t21;
$l5 = (__ltu64(5, $l5)) ? $l5 : 5;
$t22 = __loadI32($l4 + 536);
$l7 = $t22;
$l2 = ((($l2) ? (($l4 + 536) & 0xFFFFFFFF) : $l7) + 5) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l5 === $l6);
if ($t23) { break 2; }
$t24 = __loadI328U($l2);
$t25 = ($t24 === 44);
if ($t25) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
do {
$t26 = ($l11 < 1);
if ($t26) { break 1; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 41);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 266052);
break 9;
} while (false);
$l2 = (((($l11 < -6917529027641081856)) ? (($l4 + 536) & 0xFFFFFFFF) : $l7) + 5) & 0xFFFFFFFF;
$t27 = __loadI328S($l2);
$t28 = (__s32($t27) <= __s32(4294967231));
if ($t28) { break 3; }
$l12 = 0;
__storeI32($l4 + 196, 0);
__storeI32($l4 + 192, $l2);
__storeI64($l4 + 200, __add64($l6, -5));
__storeI64($l4 + 208, -5764607523034234880);
F828::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 348, 0);
$t29 = __loadI64($l4 + 136);
__storeI64($l4 + 504, $t29);
$t30 = __loadI64($l4 + 128);
__storeI64($l4 + 496, $t30);
$t31 = __loadI32($l4 + 120);
__storeI32($l4 + 488, $t31);
$l5 = 0;
$t32 = __loadI64($l4 + 552);
$l11 = $t32;
__storeI64($l4 + 360, (($l11 === 0)) ? 0 : -5764607523034234880);
$t33 = __loadI32($l4 + 536);
$l2 = (int)(($l11 < -6917529027641081856));
__storeI32($l4 + 344, ($l2) ? (($l4 + 536) & 0xFFFFFFFF) : $t33);
$t34 = __loadI64($l4 + 544);
$l11 = ($l2) ? ((__shru64($l11, 56)) & 31) : $t34;
__storeI64($l4 + 352, $l11);
F308::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF, __add64($l6, 1), $l11, 1, 3903768239);
__storeI64($l4 + 456, 0);
__storeI64($l4 + 448, 10);
__storeI32($l4 + 444, 0);
__storeI32($l4 + 440, 267465);
$t35 = __loadI64($l4 + 112);
$l13 = $t35;
__storeI64($l4 + 480, $l13);
$t36 = __loadI64($l4 + 104);
$l14 = $t36;
__storeI64($l4 + 472, $l14);
$t37 = __loadI32($l4 + 100);
__storeI32($l4 + 468, $t37);
$t38 = __loadI32($l4 + 96);
$l15 = $t38;
__storeI32($l4 + 464, $l15);
F1016::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 488) & 0xFFFFFFFF, 59);
do {
$t39 = __loadI64($l4 + 504);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F61::run(($l4 + 488) & 0xFFFFFFFF);
} while (false);
$t41 = __loadI32($l4 + 416);
$l16 = $t41;
$t42 = __loadI64($l4 + 424);
$l17 = $t42;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l16 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l17 === $l5);
if ($t43) { break 2; }
F59::run(($l4 + 72) & 0xFFFFFFFF, $l2);
$t44 = __loadI64($l4 + 88);
$l6 = $t44;
__storeI64($l4 + 408, $l6);
$t45 = __loadI64($l4 + 80);
$l11 = $t45;
__storeI64($l4 + 400, $l11);
$t46 = __loadI32($l4 + 76);
__storeI32($l4 + 396, $t46);
$t47 = __loadI32($l4 + 72);
$l7 = $t47;
__storeI32($l4 + 392, $l7);
$l8 = (int)(($l6 < -6917529027641081856));
$l11 = ($l8) ? ((__shru64($l6, 56)) & 31) : $l11;
do {
do {
do {
$t48 = (((int)(($l5 === 0))) === 0);
if ($t48) { break 1; }
$t49 = ($l11 === 0);
if ($t49) { break 2; }
do {
$t50 = __loadI64($l4 + 456);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
$t52 = __loadI64($l4 + 408);
__storeI64($l4 + 456, $t52);
$t53 = __loadI64($l4 + 400);
__storeI64($l4 + 448, $t53);
$t54 = __loadI64($l4 + 392);
__storeI64($l4 + 440, $t54);
break 3;
} while (false);
do {
$t55 = ($l11 !== 6);
if ($t55) { break 1; }
$t56 = F20::run(($l8) ? (($l4 + 392) & 0xFFFFFFFF) : $l7, 301033, 6);
$l12 = ((int)(($t56 === 0))) | $l12;
} while (false);
$l5 = __add64($l5, 1);
$t57 = ($l6 < 1);
if ($t57) { continue 5; }
F61::run(($l4 + 392) & 0xFFFFFFFF);
continue 5;
} while (false);
$t58 = ($l6 < 1);
if ($t58) { break 1; }
F61::run(($l4 + 392) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, 1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t59 = __loadI64($l4 + 432);
F69::run($l16, $l17, $t59);
$l2 = (int)(($l13 < -6917529027641081856));
$l11 = ($l2) ? ((__shru64($l13, 56)) & 31) : $l14;
$t60 = $l12 & 1;
if ($t60) { break 4; }
F520::run(($l4 + 240) & 0xFFFFFFFF, $l11);
$l7 = ($l2) ? (($l4 + 464) & 0xFFFFFFFF) : $l15;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = !__ltu64($l5, $l11);
if ($t61) { break 2; }
$l6 = 1;
do {
$l8 = ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t62 = __loadI328U($l8);
$l2 = $t62;
$t63 = ($l2 !== 37);
if ($t63) { break 1; }
$l2 = 37;
$l17 = __add64($l5, 2);
$t64 = !__ltu64($l17, $l11);
if ($t64) { break 1; }
$t65 = __loadI328U((($l8 + 1) & 0xFFFFFFFF));
$t66 = F1092::run($t65);
$l8 = $t66;
$t67 = __loadI328U((($l7 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t68 = F1092::run($t67);
$l16 = $t68;
$t69 = (__s32(($l8 | $l16)) < __s32(0));
if ($t69) { break 1; }
$l2 = $l16 | (($l8 << (4 & 31)) & 0xFFFFFFFF);
$l6 = 3;
} while (false);
F88::run(($l4 + 240) & 0xFFFFFFFF, $l2);
$l5 = __add64($l5, $l6);
continue 1;
}
} while (false);
$t70 = __loadI64($l4 + 264);
$l6 = $t70;
$t71 = __loadI64($l4 + 248);
$l5 = $t71;
$t72 = __loadI32($l4 + 240);
$l7 = $t72;
$l5 = ($l7) ? ((__ltu64($l6, $l5)) ? $l6 : $l5) : $l5;
$t73 = __loadI64($l4 + 256);
$l6 = $t73;
$t74 = __loadI64($l4 + 552);
$t75 = ($t74 < 1);
if ($t75) { break 6; }
break 5;
} while (false);
F46::run(1951884119, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1951884119, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1951884119, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F520::run(($l4 + 240) & 0xFFFFFFFF, __add64((__shru64((__mul64($l11, 3)), 2)), 4));
$l5 = 0;
F138::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 256, 0, 3845529395);
$t76 = __loadI32($l4 + 48);
$l2 = $t76;
$t77 = __loadI64($l4 + 64);
$l6 = $t77;
$l7 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t78 = ($l5 !== 256);
if ($t78) { break 1; }
$l5 = 0;
$l18 = (($l13 < -6917529027641081856)) ? (($l4 + 464) & 0xFFFFFFFF) : $l15;
$l7 = $l18;
break 3;
} while (false);
$t79 = F1089::run($l8);
$l16 = $t79;
$l16 = ((__s32($l16) < __s32(0))) ? 64 : $l16;
do {
$t80 = __ltu64($l5, $l6);
if ($t80) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, $l6, 4, 3845529395);
$t81 = __loadI32($l4 + 32);
$l2 = $t81;
$t82 = __loadI64($l4 + 40);
$l6 = $t82;
} while (false);
__storeI32((($l2 + $l7) & 0xFFFFFFFF), $l16);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = __add64($l5, 4);
$t83 = __ltu64($l11, $l17);
if ($t83) { break 2; }
do {
$t84 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t85 = __loadI32((($l2 + (($t84 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t85;
$t86 = __loadI328U($l7);
$t87 = __loadI32((($l2 + (($t86 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t87;
$t88 = __loadI328U((($l7 + 2) & 0xFFFFFFFF));
$t89 = __loadI32((($l2 + (($t88 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t89;
$t90 = __loadI328U((($l7 + 3) & 0xFFFFFFFF));
$t91 = __loadI32((($l2 + (($t90 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t91;
$t92 = (((($l16 | $l8) | $l12) | $l15) > 63);
if ($t92) { break 1; }
$t93 = (($l16 << (12 & 31)) & 0xFFFFFFFF) | (($l8 << (18 & 31)) & 0xFFFFFFFF);
$l8 = ($l12 << (6 & 31)) & 0xFFFFFFFF;
$l16 = $t93 | $l8;
F88::run(($l4 + 240) & 0xFFFFFFFF, $l16 >> (16 & 31));
F88::run(($l4 + 240) & 0xFFFFFFFF, $l16 >> (8 & 31));
F88::run(($l4 + 240) & 0xFFFFFFFF, $l15 | $l8);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l5 = $l17;
continue 2;
} while (false);
break;
}
$t94 = (((int)(($l6 === 0))) === 0);
if ($t94) { break 2; }
break 3;
} while (false);
$t95 = ($l6 === 0);
if ($t95) { break 2; }
} while (false);
F70::run($l2);
} while (false);
$l6 = (__ltu64($l5, $l11)) ? $l11 : $l5;
$l2 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l2;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l18 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l6 === $l5);
if ($t96) { break 2; }
$t97 = __loadI328U($l2);
$l8 = $t97;
$l7 = ($l8 + 4294967287) & 0xFFFFFFFF;
$t98 = ($l7 > 23);
if ($t98) { break 3; }
$t99 = ((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t99) { break 3; }
$l5 = __add64($l5, 1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t100 = __loadI64($l4 + 264);
$l6 = $t100;
$t101 = __loadI64($l4 + 248);
$l5 = $t101;
$t102 = __loadI32($l4 + 240);
$l7 = $t102;
$l5 = ($l7) ? ((__ltu64($l6, $l5)) ? $l6 : $l5) : $l5;
$t103 = __loadI64($l4 + 256);
$l6 = $t103;
$t104 = __loadI64($l4 + 552);
$t105 = ($t104 >= 1);
if ($t105) { break 4; }
break 5;
} while (false);
do {
$t106 = ($l8 !== 61);
if ($t106) { break 1; }
$l5 = __add64($l5, 1);
$l16 = 1;
continue 2;
} while (false);
break;
}
do {
$t107 = (($l16 & 1) === 0);
if ($t107) { break 1; }
$l2 = 269476;
$l5 = 34;
break 5;
} while (false);
do {
$t108 = F1089::run($l8);
$l2 = $t108;
$t109 = (__s32($l2) >= __s32(0));
if ($t109) { break 1; }
$l2 = 266397;
$l5 = 24;
break 5;
} while (false);
$l5 = __add64($l5, 1);
$l12 = $l2 | (($l12 << (6 & 31)) & 0xFFFFFFFF);
$l2 = ($l15 + 6) & 0xFFFFFFFF;
$t110 = ($l2 < 8);
if ($t110) { continue 1; }
$l2 = ($l15 + 4294967294) & 0xFFFFFFFF;
F88::run(($l4 + 240) & 0xFFFFFFFF, $l12 >> ($l2 & 31));
continue 1;
}
} while (false);
F61::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 384, 0);
__storeI64($l4 + 376, 236);
__storeI32($l4 + 372, 0);
__storeI32($l4 + 368, 288432);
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
do {
do {
do {
do {
do {
$t111 = F58::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t112 = $t111;
if ($t112 === 0) { break 5; } elseif ($t112 === 1) { break 1; } elseif ($t112 === 2) { break 6; } elseif ($t112 === 3) { break 2; } elseif ($t112 === 4) { break 7; } elseif ($t112 === 5) { break 8; } elseif ($t112 === 6) { break 3; } elseif ($t112 === 7) { break 9; } elseif ($t112 === 8) { break 4; } elseif ($t112 === 9) { break 10; } elseif ($t112 === 10) { break 11; } elseif ($t112 === 11) { break 12; } elseif ($t112 === 12) { break 13; } elseif ($t112 === 13) { break 14; } elseif ($t112 === 14) { break 15; } elseif ($t112 === 15) { break 16; } else { break 17; }
} while (false);
$t113 = __loadI64($l4 + 456);
$t114 = ($t113 < 1);
if ($t114) { break 26; }
break 25;
} while (false);
$t115 = __loadI64($l4 + 456);
$t116 = ($t115 < 1);
if ($t116) { break 23; }
break 22;
} while (false);
$t117 = __loadI64($l4 + 456);
$t118 = ($t117 < 1);
if ($t118) { break 18; }
break 17;
} while (false);
$t119 = __loadI64($l4 + 456);
$t120 = ($t119 < 1);
if ($t120) { break 15; }
break 14;
} while (false);
do {
$t121 = __loadI64($l4 + 456);
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
F1093::run(($l4 + 240) & 0xFFFFFFFF, $l1, (($l5 === 0)) ? 437376 : $l7, $l5, $l3);
$l2 = ($l4 + 248) & 0xFFFFFFFF;
$t123 = __loadI328U($l4 + 240);
$t124 = ($t123 === 0);
if ($t124) { break 24; }
break 23;
} while (false);
$t125 = __loadI64($l4 + 456);
$t126 = ($t125 >= 1);
if ($t126) { break 20; }
break 21;
} while (false);
$t127 = __loadI64($l4 + 456);
$t128 = ($t127 >= 1);
if ($t128) { break 17; }
break 18;
} while (false);
do {
$t129 = __loadI64($l4 + 456);
$t130 = ($t129 < 1);
if ($t130) { break 1; }
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
F1094::run(($l4 + 240) & 0xFFFFFFFF, $l1, (($l5 === 0)) ? 437376 : $l7, $l5);
$l2 = ($l4 + 248) & 0xFFFFFFFF;
$t131 = __loadI328U($l4 + 240);
$t132 = ($t131 === 0);
if ($t132) { break 15; }
break 14;
} while (false);
$t133 = __loadI64($l4 + 456);
$t134 = ($t133 >= 1);
if ($t134) { break 11; }
break 12;
} while (false);
$t135 = __loadI64($l4 + 456);
$t136 = ($t135 >= 1);
if ($t136) { break 8; }
break 9;
} while (false);
$t137 = __loadI64($l4 + 456);
$t138 = ($t137 >= 1);
if ($t138) { break 7; }
break 8;
} while (false);
$t139 = __loadI64($l4 + 456);
$t140 = ($t139 >= 1);
if ($t140) { break 6; }
break 7;
} while (false);
$t141 = __loadI64($l4 + 456);
$t142 = ($t141 >= 1);
if ($t142) { break 5; }
break 6;
} while (false);
$t143 = __loadI64($l4 + 456);
$t144 = ($t143 >= 1);
if ($t144) { break 4; }
break 5;
} while (false);
$t145 = __loadI64($l4 + 456);
$t146 = ($t145 >= 1);
if ($t146) { break 3; }
break 4;
} while (false);
$t147 = __loadI64($l4 + 456);
$t148 = ($t147 >= 1);
if ($t148) { break 2; }
break 3;
} while (false);
$l2 = (($l5 === 0)) ? 437376 : $l7;
do {
do {
do {
do {
do {
do {
$t149 = __ltu64($l5, 8);
if ($t149) { break 1; }
$t150 = __loadI328U($l2);
$l8 = $t150;
$t151 = ($l8 !== 137);
if ($t151) { break 2; }
do {
$t152 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t153 = ($t152 !== 80);
if ($t153) { break 1; }
$t154 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t155 = ($t154 !== 78);
if ($t155) { break 1; }
$t156 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t157 = ($t156 === 71);
if ($t157) { break 7; }
} while (false);
$t158 = __ltu64(53, $l5);
if ($t158) { break 5; }
$l8 = 137;
break 3;
} while (false);
$t159 = __ltu64($l5, 3);
if ($t159) { break 4; }
$t160 = __loadI328U($l2);
$l8 = $t160;
} while (false);
do {
$t161 = (($l8 & 255) !== 255);
if ($t161) { break 1; }
$t162 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t163 = ($t162 === 216);
if ($t163) { break 5; }
$t164 = __ltu64(53, $l5);
if ($t164) { break 4; }
$l8 = 255;
break 2;
} while (false);
$t165 = !__ltu64(53, $l5);
if ($t165) { break 1; }
$t166 = (($l8 & 255) !== 66);
if ($t166) { break 2; }
$t167 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t168 = ($t167 !== 77);
if ($t168) { break 3; }
break 4;
} while (false);
$t169 = __ltu64($l5, 14);
if ($t169) { break 2; }
} while (false);
$t170 = (($l8 & 255) !== 71);
if ($t170) { break 1; }
$t171 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t172 = ($t171 !== 73);
if ($t172) { break 1; }
$t173 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t174 = ($t173 !== 70);
if ($t174) { break 1; }
$t175 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t176 = ($t175 === 56);
if ($t176) { break 2; }
} while (false);
__storeI328($l0 + 8, 3);
$t177 = __loadI64($l4 + 440);
__storeI64($l9, $t177);
$t178 = __loadI64($l4 + 448);
__storeI64($l9 + 8, $t178);
$t179 = __loadI64($l4 + 456);
__storeI64($l9 + 16, $t179);
__storeI64($l0 + 56, $l6);
__storeI64($l0 + 48, $l5);
__storeI32($l0 + 40, $l7);
$l2 = 0;
break 17;
} while (false);
do {
$t180 = __loadI64($l4 + 456);
$t181 = ($t180 < 1);
if ($t181) { break 1; }
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
$t182 = __loadI328U($l2);
$l16 = $t182;
$l8 = ($l4 + 248) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
$t183 = __ltu64($l5, 8);
if ($t183) { break 1; }
$t184 = (($l16 & 255) !== 137);
if ($t184) { break 1; }
$t185 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t186 = ($t185 !== 80);
if ($t186) { break 2; }
$t187 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t188 = ($t187 !== 78);
if ($t188) { break 2; }
$t189 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t190 = ($t189 !== 71);
if ($t190) { break 2; }
F1093::run(($l4 + 240) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
break 5;
} while (false);
do {
do {
$t191 = (($l16 & 255) !== 255);
if ($t191) { break 1; }
$t192 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t193 = ($t192 !== 216);
if ($t193) { break 2; }
F1095::run(($l4 + 240) & 0xFFFFFFFF, $l1, $l2, $l5);
break 6;
} while (false);
$t194 = !__ltu64(53, $l5);
if ($t194) { break 3; }
$t195 = (($l16 & 255) !== 66);
if ($t195) { break 4; }
$t196 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t197 = ($t196 !== 77);
if ($t197) { break 6; }
F1090::run(($l4 + 240) & 0xFFFFFFFF, $l1, $l2, $l5);
break 5;
} while (false);
$t198 = __ltu64(53, $l5);
if ($t198) { break 5; }
$l16 = 255;
break 2;
} while (false);
$t199 = __ltu64(53, $l5);
if ($t199) { break 4; }
$l16 = 137;
} while (false);
$t200 = __ltu64($l5, 14);
if ($t200) { break 3; }
} while (false);
$t201 = (($l16 & 255) !== 71);
if ($t201) { break 2; }
$t202 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t203 = ($t202 !== 73);
if ($t203) { break 2; }
$t204 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t205 = ($t204 !== 70);
if ($t205) { break 2; }
$t206 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t207 = ($t206 !== 56);
if ($t207) { break 2; }
F1094::run(($l4 + 240) & 0xFFFFFFFF, $l1, $l2, $l5);
} while (false);
$t208 = __loadI328U($l4 + 240);
$t209 = $t208;
if ($t209) { break 2; }
__copy($__bloodpdfEngineM, $l9, $l8, 96);
$t210 = ($l6 === 0);
if ($t210) { break 15; }
F70::run($l7);
break 15;
} while (false);
__storeI64($l4 + 264, 0);
__storeI64($l4 + 256, 24);
__storeI32($l4 + 252, 0);
__storeI32($l4 + 248, 264999);
} while (false);
$t211 = __loadI64($l8 + 16);
__storeI64($l10 + 16, $t211);
$t212 = __loadI64($l8 + 8);
__storeI64($l10 + 8, $t212);
$t213 = __loadI64($l8);
__storeI64($l10, $t213);
$l2 = 1;
$t214 = ($l6 === 0);
if ($t214) { break 16; }
F70::run($l7);
break 16;
} while (false);
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 32, $l6);
__storeI64($l0 + 24, $l5);
__storeI32($l0 + 16, $l7);
__storeI328($l0 + 8, 2);
$l2 = 0;
break 14;
} while (false);
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
F598::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 437376 : $l7, $l5);
$t215 = __loadI32($l4 + 8);
$l2 = $t215;
$t216 = __loadI32($l4 + 12);
$l8 = $t216;
$t217 = __loadI64($l4 + 16);
$l5 = $t217;
$t218 = __loadI64($l4 + 24);
__storeI64($l0 + 32, $t218);
__storeI64($l0 + 24, $l5);
__storeI32($l0 + 20, $l8);
__storeI32($l0 + 16, $l2);
do {
$t219 = ($l6 === 0);
if ($t219) { break 1; }
F70::run($l7);
} while (false);
__storeI328($l10, 1);
$l2 = 0;
break 12;
} while (false);
$t220 = __loadI64($l2 + 16);
__storeI64($l10 + 16, $t220);
$t221 = __loadI64($l2 + 8);
__storeI64($l10 + 8, $t221);
$t222 = __loadI64($l2);
__storeI64($l10, $t222);
$l2 = 1;
$t223 = ($l6 === 0);
if ($t223) { break 11; }
F70::run($l7);
break 11;
} while (false);
__copy($__bloodpdfEngineM, $l9, $l2, 96);
$t224 = ($l6 === 0);
if ($t224) { break 7; }
F70::run($l7);
break 7;
} while (false);
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
F1090::run(($l4 + 240) & 0xFFFFFFFF, $l1, (($l5 === 0)) ? 437376 : $l7, $l5);
$l2 = ($l4 + 248) & 0xFFFFFFFF;
do {
$t225 = __loadI328U($l4 + 240);
$t226 = $t225;
if ($t226) { break 1; }
__copy($__bloodpdfEngineM, $l9, $l2, 96);
$t227 = ($l6 === 0);
if ($t227) { break 6; }
F70::run($l7);
break 6;
} while (false);
$t228 = __loadI64($l2 + 16);
__storeI64($l10 + 16, $t228);
$t229 = __loadI64($l2 + 8);
__storeI64($l10 + 8, $t229);
$t230 = __loadI64($l2);
__storeI64($l10, $t230);
$l2 = 1;
$t231 = ($l6 === 0);
if ($t231) { break 8; }
F70::run($l7);
break 8;
} while (false);
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
F1095::run(($l4 + 240) & 0xFFFFFFFF, $l1, (($l5 === 0)) ? 437376 : $l7, $l5);
$l2 = ($l4 + 248) & 0xFFFFFFFF;
do {
$t232 = __loadI328U($l4 + 240);
$t233 = $t232;
if ($t233) { break 1; }
__copy($__bloodpdfEngineM, $l9, $l2, 96);
$t234 = ($l6 === 0);
if ($t234) { break 4; }
F70::run($l7);
break 4;
} while (false);
$t235 = __loadI64($l2 + 16);
__storeI64($l10 + 16, $t235);
$t236 = __loadI64($l2 + 8);
__storeI64($l10 + 8, $t236);
$t237 = __loadI64($l2);
__storeI64($l10, $t237);
$l2 = 1;
$t238 = ($l6 === 0);
if ($t238) { break 6; }
F70::run($l7);
break 6;
} while (false);
$t239 = __loadI64($l2 + 16);
__storeI64($l10 + 16, $t239);
$t240 = __loadI64($l2 + 8);
__storeI64($l10 + 8, $t240);
$t241 = __loadI64($l2);
__storeI64($l10, $t241);
$l2 = 1;
$t242 = ($l6 === 0);
if ($t242) { break 5; }
F70::run($l7);
break 5;
} while (false);
__copy($__bloodpdfEngineM, $l9, $l2, 96);
$t243 = ($l6 === 0);
if ($t243) { break 1; }
F70::run($l7);
} while (false);
$l2 = 0;
__storeI328($l10, 0);
break 3;
} while (false);
F118::run(($l4 + 240) & 0xFFFFFFFF);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l2);
do {
$t244 = __loadI64($l4 + 456);
$t245 = ($t244 < 1);
if ($t245) { break 1; }
F61::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t246 = __loadI64($l4 + 552);
$t247 = ($t246 < 1);
if ($t247) { break 2; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 560) & 0xFFFFFFFF;
}
}
