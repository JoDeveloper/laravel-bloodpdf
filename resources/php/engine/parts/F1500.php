<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1500 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l6 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$t0 = __loadI64($l2 + 16);
$l11 = $t0;
$t1 = __loadI64($l2 + 8);
$l11 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t1;
$t2 = ($l11 === 0);
if ($t2) { break 1; }
F78::run(($l6 + 240) & 0xFFFFFFFF, 0, 0, 0, 4, $l11, 0, 199243979);
$t3 = __loadI32($l6 + 240);
$l9 = $t3;
$t4 = __loadI64($l6 + 256);
$l10 = $t4;
} while (false);
__storeI64($l6 + 792, $l10);
__storeI64($l6 + 784, 0);
__storeI32($l6 + 780, 0);
__storeI32($l6 + 776, $l9);
$l12 = 1;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l8;
$l15 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !__ltu64($l7, $l11);
if ($t5) { break 2; }
F120::run(($l6 + 760) & 0xFFFFFFFF, $l2, $l7);
$t6 = __loadI64($l6 + 768);
$l7 = $t6;
$t7 = __loadI32($l6 + 760);
$l9 = $t7;
$t8 = ($l9 === 173);
if ($t8) { continue 1; }
break;
}
$t9 = F74::run(($l6 + 776) & 0xFFFFFFFF, 4, 199243979);
__storeI32($t9, $l9);
$t10 = F1887::run($l9);
$l13 = ((((int)(((($l9 + 4294965654) & 0xFFFFFFFF) < 4294967286))) & $t10) & ((int)(((($l9 + 4294965510) & 0xFFFFFFFF) < 4294967286)))) | $l13;
$l8 = 1;
$l12 = 0;
$l16 = ($l9 + 4294959090) & 0xFFFFFFFF;
$t11 = ($l16 < 2);
if ($t11) { continue 2; }
$l12 = 0;
$t12 = ($l9 === 1564);
if ($t12) { continue 2; }
$l12 = 0;
$t13 = ((($l9 + 4294959062) & 0xFFFFFFFF) < 5);
if ($t13) { continue 2; }
$l17 = $l15 ^ 1;
$l15 = (int)(((($l9 + 4294959002) & 0xFFFFFFFF) < 4));
$l8 = $l15 | $l14;
$l12 = 0;
$t14 = $l15;
if ($t14) { continue 2; }
$l12 = 0;
$t15 = $l17 & 1;
if ($t15) { continue 2; }
$l12 = 1;
$l8 = $l14;
$t16 = ($l16 > 4294967293);
if ($t16) { continue 2; }
do {
$t17 = F965::run($l9);
$l9 = $t17 & 255;
$t18 = ($l9 > 11);
if ($t18) { break 1; }
$l8 = $l14;
$t19 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 2572;
if ($t19) { continue 3; }
} while (false);
$l12 = 0;
$l8 = $l14;
continue 2;
} while (false);
break;
}
$l9 = 0;
$l11 = 0;
do {
$t20 = __loadI64($l6 + 784);
$l7 = $t20;
$t21 = ($l7 === 0);
if ($t21) { break 1; }
F78::run(($l6 + 216) & 0xFFFFFFFF, 0, 0, 0, 28, $l7, 0, 199243979);
$t22 = __loadI32($l6 + 216);
$l9 = $t22;
$t23 = __loadI64($l6 + 232);
$l11 = $t23;
} while (false);
__storeI64($l6 + 752, $l11);
__storeI32($l6 + 740, 0);
__storeI32($l6 + 736, $l9);
__storeI64($l6 + 744, 0);
do {
do {
$t24 = ($l7 !== 0);
if ($t24) { break 1; }
$t25 = __loadI64($l6 + 792);
$t26 = ($t25 === 0);
if ($t26) { break 2; }
$t27 = __loadI6432U($l6 + 776);
F85::run($t27);
break 2;
} while (false);
do {
do {
$t28 = (($l13 & 1) === 0);
if ($t28) { break 1; }
do {
$t29 = (($l15 & 1) === 0);
if ($t29) { break 1; }
F75::run(($l6 + 184) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$t30 = __loadI64($l6 + 192);
$l11 = $t30;
$t31 = __loadI32($l6 + 184);
$l9 = $t31;
__storeI328($l9 + 16, 1);
__storeI64($l9 + 8, $l7);
__storeI64($l9, 0);
__storeI64($l6 + 720, 1);
__storeI32($l6 + 716, 0);
__storeI64($l6 + 728, $l11);
__storeI32($l6 + 712, $l9);
break 3;
} while (false);
$t32 = __loadI32($l6 + 776);
F1776::run(($l6 + 712) & 0xFFFFFFFF, $t32, $l7, 1);
break 2;
} while (false);
do {
$t33 = $l14 & 1;
if ($t33) { break 1; }
F75::run(($l6 + 200) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$t34 = __loadI64($l6 + 208);
$l11 = $t34;
$t35 = __loadI32($l6 + 200);
$l9 = $t35;
__storeI328($l9 + 16, 0);
__storeI64($l9 + 8, $l7);
__storeI64($l9, 0);
__storeI64($l6 + 720, 1);
__storeI32($l6 + 716, 0);
__storeI64($l6 + 728, $l11);
__storeI32($l6 + 712, $l9);
break 2;
} while (false);
$t36 = __loadI32($l6 + 776);
F1776::run(($l6 + 712) & 0xFFFFFFFF, $t36, $l7, 0);
} while (false);
$t37 = __loadI32($l1 + 40);
$t38 = __loadI64($l1 + 48);
$l18 = $t38;
$l15 = (($l18 === 0)) ? 1298368 : $t37;
$t39 = __loadI6432U($l1 + 740);
$t40 = __loadI32($l1 + 736);
$l19 = $t40;
$l20 = $l19;
$l21 = __add64($t39, $l20);
$t41 = __loadI6432U($l1 + 732);
$t42 = __loadI32($l1 + 728);
$l22 = $t42;
$l23 = $l22;
$l24 = __add64($t41, $l23);
$t43 = __loadI3216U((($l1 + 754) & 0xFFFFFFFF));
$l25 = $t43;
$t44 = __loadI3216U((($l1 + 762) & 0xFFFFFFFF));
$l26 = $t44;
$t45 = __loadI64($l6 + 720);
$l27 = $t45;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t46 = ($l28 === $l27);
if ($t46) { break 1; }
$t47 = __loadI32($l6 + 712);
$l9 = ($t47 + (__mul32((($l28 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t48 = __loadI64($l9 + 8);
$l10 = $t48;
$t49 = __loadI64($l9);
$l29 = $t49;
$l11 = __sub64($l10, $l29);
$t50 = !__ltu64($l10, $l11);
if ($t50) { break 2; }
F45::run(99621989, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t51 = __loadI64($l6 + 728);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI6432U($l6 + 712);
F85::run($t53);
} while (false);
do {
$t54 = __loadI64($l6 + 792);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = __loadI6432U($l6 + 776);
F85::run($t56);
} while (false);
$t57 = (($l5 & 1) === 0);
if ($t57) { break 8; }
$t58 = __loadI32($l6 + 736);
$l9 = $t58;
$t59 = __loadI64($l6 + 744);
$l7 = $t59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l7 === 0);
if ($t60) { break 9; }
do {
$t61 = __loadI32($l9);
$l2 = $t61;
$t62 = ($l2 > 127);
if ($t62) { break 1; }
$t63 = __loadI64($l1 + 384);
$t64 = !__ltu64($l2, $t63);
if ($t64) { break 4; }
$l12 = ($l9 + 20) & 0xFFFFFFFF;
$t65 = __loadI3216U($l12);
$l8 = $t65;
$t66 = __loadI32($l1 + 376);
$t67 = __loadI3216U((($t66 + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t68 = (($l8 & 65535) !== $t67);
if ($t68) { break 1; }
$t69 = F962::run($l1, $l2, $l8, 1);
__storeI3216($l12, $t69);
} while (false);
$l7 = __add64($l7, -1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l28 = __add64($l28, 1);
$t70 = __loadI328U($l9 + 16);
$l9 = $t70;
$t71 = ($l11 === 0);
if ($t71) { continue 6; }
F78::run(($l6 + 160) & 0xFFFFFFFF, 0, 0, 0, 28, $l11, 0, 199243979);
__storeI64($l6 + 696, 0);
__storeI32($l6 + 692, 0);
$t72 = __loadI64($l6 + 176);
__storeI64($l6 + 704, $t72);
$t73 = __loadI64($l6 + 160);
__storeI6432($l6 + 688, $t73);
$t74 = __loadI32($l6 + 776);
$l2 = $t74;
$t75 = __loadI64($l6 + 784);
$l30 = $t75;
do {
$t76 = $l9 & 1;
if ($t76) { break 1; }
$l7 = 0;
$l31 = __sub64($l30, $l29);
$l31 = (__ltu64($l30, $l31)) ? 0 : $l31;
$l12 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l2 + (((((__add64($l29, $l7)) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l12;
$t77 = ($l11 === $l7);
if ($t77) { break 7; }
$t78 = ($l31 === $l7);
if ($t78) { break 5; }
$l7 = __add64($l7, 1);
$t79 = __loadI32($l9);
$l8 = $t79;
$l12 = 1;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = $l8 & 4294967168;
$t80 = ($l8 === 2304);
if ($t80) { continue 1; }
break;
}
$l16 = ((int)(($l8 === 3584))) | $l16;
$l12 = $l13;
continue 1;
}
} while (false);
$t81 = __ltu64($l10, $l29);
if ($t81) { break 3; }
$t82 = __ltu64($l30, $l10);
if ($t82) { break 3; }
$t83 = F295::run($l11, 1, 313406395);
$l31 = $t83;
$l32 = ($l31 & 0xFFFFFFFF);
$l9 = 0;
do {
$l12 = ($l11 & 0xFFFFFFFF);
$l8 = (int)(($l12 === 0));
$t84 = $l8;
if ($t84) { break 1; }
__fill($__bloodpdfEngineM, $l32, 0, $l12);
} while (false);
$t85 = F295::run($l11, 1, 313406395);
$l33 = $t85;
$l17 = ($l33 & 0xFFFFFFFF);
do {
$t86 = $l8;
if ($t86) { break 1; }
__fill($__bloodpdfEngineM, $l17, 0, $l12);
} while (false);
$l34 = (((($l30 === 0)) ? 1298368 : $l2) + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t87 = F270::run($l11, 1, 313406395);
$l30 = $t87;
$l35 = ($l30 & 0xFFFFFFFF);
$t88 = F270::run($l11, 1, 313406395);
$l36 = $t88;
$l37 = ($l36 & 0xFFFFFFFF);
$t89 = F270::run($l11, 1, 313406395);
$l38 = $t89;
$l39 = ($l38 & 0xFFFFFFFF);
$l7 = 0;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = $l8 & 1;
$l41 = $l12 & 1;
$l42 = $l9 & 1;
$l14 = ($l7 & 0xFFFFFFFF);
$l9 = ($l17 + $l14) & 0xFFFFFFFF;
$l12 = ($l35 + $l14) & 0xFFFFFFFF;
$l8 = ($l37 + $l14) & 0xFFFFFFFF;
$l13 = ($l39 + $l14) & 0xFFFFFFFF;
$l14 = ($l34 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = ($l11 === $l7);
if ($t90) { break 4; }
$t91 = __loadI32($l14);
$l43 = $t91;
$t92 = F1733::run($l43);
$l16 = $t92 & 255;
__storeI328($l9, $l16);
__storeI328($l12, $l42);
__storeI328($l8, $l41);
__storeI328($l13, $l40);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
do {
$t93 = ($l16 + 4294967294) & 0xFFFFFFFF;
if ($t93 === 0) { break 1; } elseif ($t93 === 1) { break 1; } elseif ($t93 === 2) { continue 2; } else { break 3; }
} while (false);
break;
}
$l9 = 1;
break 2;
} while (false);
$l9 = 0;
} while (false);
$l12 = ($l43 + 4294965483) & 0xFFFFFFFF;
$l8 = ((int)(($l12 < 27))) & (69206019 >> (($l12 & 134217727) & 31));
$l12 = (int)(($l16 === 1));
continue 2;
} while (false);
break;
}
$l40 = ($l34 + 4294967292) & 0xFFFFFFFF;
$l16 = 0;
$l10 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l16 & 1) ? 4 : 3;
$l7 = __add64($l10, -1);
$l12 = ($l10 & 0xFFFFFFFF);
$l9 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l40 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t94 = ($l7 === -1);
if ($t94) { break 1; }
$t95 = __loadI328U((($l17 + $l9) & 0xFFFFFFFF));
$l8 = $t95;
$t96 = __loadI32($l12);
$t97 = ($t96 !== 1808);
if ($t97) { break 2; }
$l13 = $l14;
do {
$t98 = __loadI328U((($l35 + $l9) & 0xFFFFFFFF));
$t99 = $t98;
if ($t99) { break 1; }
$l13 = 0;
$t100 = __loadI328U((($l37 + $l9) & 0xFFFFFFFF));
$t101 = ($l16 | ($t100 ^ 4294967295)) & 1;
if ($t101) { break 1; }
$t102 = __loadI328U((($l39 + $l9) & 0xFFFFFFFF));
$l13 = ($t102 + 5) & 0xFFFFFFFF;
} while (false);
__storeI328((($l32 + $l9) & 0xFFFFFFFF), $l13);
$t103 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t103 === 0) { break 8; } elseif ($t103 === 1) { break 8; } elseif ($t103 === 2) { break 6; } elseif ($t103 === 3) { break 3; } else { break 6; }
} while (false);
F85::run($l38 & 4294967295);
F85::run($l36 & 4294967295);
F85::run($l30 & 4294967295);
F85::run($l33 & 4294967295);
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$l17 = (int)((($l26 & 65535) > ($l25 & 65535)));
$t104 = $l17;
if ($t104) { break 1; }
F78::run(($l6 + 96) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 199243979);
$t105 = __loadI32($l6 + 96);
$l9 = $t105;
$t106 = __loadI64($l6 + 112);
$l10 = $t106;
} while (false);
__storeI64($l6 + 680, $l10);
__storeI64($l6 + 672, 0);
__storeI32($l6 + 668, 0);
__storeI32($l6 + 664, $l9);
$l13 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l2 + (((((__add64($l29, $l7)) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l10 = $l7;
$t107 = ($l11 === $l10);
if ($t107) { break 1; }
$l7 = __add64($l10, 1);
$t108 = __loadI32($l12);
$l9 = $t108;
$t109 = ((($l9 + 4294965504) & 0xFFFFFFFF) < 80);
if ($t109) { break 3; }
$t110 = (($l9 & 4294967280) === 2144);
if ($t110) { break 3; }
$t111 = (($l9 & 4294967040) === 1536);
if ($t111) { break 2; }
$t112 = ((($l9 + 4294965424) & 0xFFFFFFFF) < 48);
if ($t112) { break 2; }
$l8 = ((int)(((($l9 + 4294965088) & 0xFFFFFFFF) < 96))) | $l8;
$t113 = ($l9 !== 8204);
if ($t113) { break 4; }
$t114 = __loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t114;
$l16 = 0;
$l42 = 1;
$l9 = 8204;
$l14 = 0;
break 6;
} while (false);
F85::run($l31 & 4294967295);
$t115 = __loadI64($l6 + 696);
$l7 = $t115;
$l7 = __add64(((__ltu64(1, $l7)) ? $l7 : 1), -1);
$t116 = __loadI32($l6 + 688);
$l9 = $t116;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l7 === 0);
if ($t117) { break 2; }
do {
$l2 = ($l9 + 28) & 0xFFFFFFFF;
$t118 = __loadI32($l2);
$t119 = ($t118 !== 1617);
if ($t119) { break 1; }
$t120 = __loadI32($l9);
$t121 = ((($t120 + 4294965685) & 0xFFFFFFFF) > 5);
if ($t121) { break 1; }
$t122 = __loadI64($l2);
$l11 = $t122;
$t123 = __loadI64($l9);
$l10 = $t123;
__storeI64($l2, $l10);
__storeI64($l9, $l11);
$t124 = __loadI64($l2 + 8);
$l11 = $t124;
$t125 = __loadI64($l9 + 8);
$l30 = $t125;
__storeI64($l2 + 8, $l30);
__storeI64($l9 + 8, $l11);
$t126 = __loadI64($l2 + 16);
$l11 = $t126;
$t127 = __loadI64($l9 + 16);
$l29 = $t127;
__storeI64($l2 + 16, $l29);
__storeI64($l9 + 16, $l11);
$t128 = __loadI32($l2 + 24);
$l12 = $t128;
$t129 = __loadI32($l9 + 24);
$l14 = $t129;
__storeI32($l2 + 24, $l14);
__storeI32($l9 + 24, $l12);
__storeI32($l6 + 656, $l14);
__storeI64($l6 + 648, $l29);
__storeI64($l6 + 640, $l30);
__storeI64($l6 + 632, $l10);
} while (false);
$l7 = __add64($l7, -1);
$l9 = $l2;
continue 1;
}
} while (false);
do {
$t130 = (($l13 & ((int)(($l22 !== 0)))) !== 1);
if ($t130) { break 1; }
__storeI32($l6 + 628, 1667460464);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 628) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 624, 1769172844);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 624) & 0xFFFFFFFF, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 620, 1718185569);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 620) & 0xFFFFFFFF, 1, 4, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 616, 1718185522);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 616) & 0xFFFFFFFF, 1, 6, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 612, 1718185523);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 612) & 0xFFFFFFFF, 1, 7, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 608, 1835361385);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 608) & 0xFFFFFFFF, 1, 3, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 604, 1835361330);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 604) & 0xFFFFFFFF, 1, 5, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 600, 1768843636);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 600) & 0xFFFFFFFF, 1, 2, ($l6 + 688) & 0xFFFFFFFF);
__storeI64($l6 + 592, 7161124129887512935);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 592) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
$t131 = (($l3 & 1) === 0);
if ($t131) { break 1; }
__storeI32($l6 + 588, 1818847073);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 588) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t132 = (((($l13 ^ 4294967295) | $l8) & 1) === 0);
if ($t132) { break 1; }
$t133 = ($l17 === 0);
if ($t133) { break 2; }
do {
$t134 = __loadI64($l6 + 680);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
$t136 = __loadI6432U($l6 + 664);
F85::run($t136);
} while (false);
F2450::run($l1, $l15, $l18, $l24, $l20, $l21, 0, 0, ($l6 + 688) & 0xFFFFFFFF);
F2450::run($l1, $l15, $l18, $l24, $l20, $l21, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
F2450::run($l1, $l15, $l18, $l24, $l20, $l21, 2, 4, ($l6 + 688) & 0xFFFFFFFF);
F2450::run($l1, $l15, $l18, $l24, $l20, $l21, 3, 3, ($l6 + 688) & 0xFFFFFFFF);
F2450::run($l1, $l15, $l18, $l24, $l20, $l21, 4, 2, ($l6 + 688) & 0xFFFFFFFF);
F2450::run($l1, $l15, $l18, $l24, $l20, $l21, 5, 0, ($l6 + 688) & 0xFFFFFFFF);
$t137 = (($l3 & 1) === 0);
if ($t137) { break 3; }
F2450::run($l1, $l15, $l18, $l24, $l20, $l21, 6, 0, ($l6 + 688) & 0xFFFFFFFF);
break 3;
} while (false);
$t138 = __loadI64($l6 + 680);
$t139 = ($t138 === 0);
if ($t139) { break 2; }
$t140 = __loadI6432U($l6 + 664);
F85::run($t140);
break 2;
} while (false);
do {
$t141 = ($l22 === 0);
if ($t141) { break 1; }
__storeI32($l6 + 584, 1667460464);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1751474802, ($l6 + 584) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
$t142 = __loadI32($l6 + 688);
$l9 = $t142;
$t143 = __loadI32($l6 + 664);
$l2 = $t143;
$t144 = __loadI64($l6 + 672);
$l11 = $t144;
$t145 = __loadI64($l6 + 696);
$l10 = $t145;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t146 = ($l10 !== $l7);
if ($t146) { break 1; }
$l30 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t147 = !__ltu64($l30, $l10);
if ($t147) { break 1; }
$t148 = __loadI32($l6 + 688);
$l14 = $t148;
$l16 = ($l30 & 0xFFFFFFFF);
$l13 = ($l14 + (__mul32($l16, 28))) & 0xFFFFFFFF;
$t149 = __loadI328U($l13 + 22);
$t150 = $t149;
if ($t150) { break 3; }
$t151 = __loadI32($l13);
$t152 = ($t151 !== 1604);
if ($t152) { break 3; }
$l29 = __add64($l10, -1);
$l9 = ($l14 + $l8) & 0xFFFFFFFF;
$l7 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
$t153 = ($l29 === $l11);
if ($t153) { break 4; }
$l7 = __add64($l11, 1);
$l2 = ($l9 + 50) & 0xFFFFFFFF;
$l12 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l12;
$t154 = __loadI328U($l2);
$t155 = $t154;
if ($t155) { continue 1; }
break;
}
$l9 = 0;
do {
$t156 = __loadI64($l6 + 672);
$l31 = $t156;
$t157 = !__ltu64($l30, $l31);
if ($t157) { break 1; }
$t158 = __loadI32($l6 + 664);
$t159 = __loadI328U((($t158 + $l16) & 0xFFFFFFFF));
$l9 = (int)((($t159 & 6) === 2));
} while (false);
$t160 = __loadI32($l12);
$t161 = F1875::run($t160, $l9);
$l7 = $t161;
$t162 = (($l7 & 255) !== 1);
if ($t162) { break 3; }
$l9 = ((__shru64($l7, 32)) & 0xFFFFFFFF);
$t163 = F79::run($l1, $l9);
$l2 = $t163;
$t164 = (($l2 & 65535) === 0);
if ($t164) { break 3; }
__storeI32($l13, $l9);
__storeI3216((($l13 + 20) & 0xFFFFFFFF), $l2);
$l7 = 0;
$l9 = 0;
$l2 = 0;
$l33 = 0;
do {
$t165 = ($l29 === 0);
if ($t165) { break 1; }
F78::run(($l6 + 72) & 0xFFFFFFFF, 0, 0, 0, 28, $l29, 0, 199243979);
$t166 = __loadI32($l6 + 72);
$l2 = $t166;
$t167 = __loadI64($l6 + 88);
$l33 = $t167;
} while (false);
__storeI64($l6 + 576, $l33);
__storeI64($l6 + 568, 0);
__storeI32($l6 + 564, 0);
__storeI32($l6 + 560, $l2);
do {
$t168 = ($l31 === 0);
if ($t168) { break 1; }
F78::run(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 1, $l31, 0, 199243979);
$t169 = __loadI32($l6 + 48);
$l9 = $t169;
$t170 = __loadI64($l6 + 64);
$l7 = $t170;
} while (false);
__storeI64($l6 + 552, $l7);
$l7 = 0;
__storeI64($l6 + 544, 0);
__storeI32($l6 + 540, 0);
__storeI32($l6 + 536, $l9);
$l11 = __add64($l11, 1);
$l9 = $l14;
$t171 = __loadI32($l6 + 664);
$l13 = $t171;
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t172 = ($l10 === $l7);
if ($t172) { break 3; }
do {
$t173 = ($l11 === $l7);
if ($t173) { break 1; }
$t174 = __loadI32($l9 + 24);
__storeI32($l6 + 416, $t174);
$t175 = __loadI64($l9 + 16);
__storeI64($l6 + 408, $t175);
$t176 = __loadI64($l9 + 8);
__storeI64($l6 + 400, $t176);
$t177 = __loadI64($l9);
__storeI64($l6 + 392, $t177);
$t178 = F74::run(($l6 + 560) & 0xFFFFFFFF, 28, 199243979);
$l12 = $t178;
$t179 = __loadI32($l6 + 416);
__storeI32($l12 + 24, $t179);
$t180 = __loadI64($l6 + 408);
__storeI64($l12 + 16, $t180);
$t181 = __loadI64($l6 + 400);
__storeI64($l12 + 8, $t181);
$t182 = __loadI64($l6 + 392);
__storeI64($l12, $t182);
$t183 = !__ltu64($l7, $l31);
if ($t183) { break 1; }
$t184 = __loadI328U($l2);
$l12 = $t184;
$t185 = F74::run(($l6 + 536) & 0xFFFFFFFF, 1, 199243979);
__storeI328($t185, $l12);
} while (false);
$l7 = __add64($l7, 1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t186 = __loadI64($l6 + 680);
$t187 = ($t186 === 0);
if ($t187) { break 8; }
$t188 = __loadI6432U($l6 + 664);
F85::run($t188);
break 8;
} while (false);
do {
$t189 = __loadI64($l6 + 704);
$t190 = ($t189 === 0);
if ($t190) { break 1; }
F85::run($l14);
} while (false);
$t191 = __loadI64($l6 + 576);
__storeI64($l6 + 704, $t191);
$t192 = __loadI64($l6 + 568);
__storeI64($l6 + 696, $t192);
$t193 = __loadI64($l6 + 560);
__storeI64($l6 + 688, $t193);
do {
$t194 = __loadI64($l6 + 680);
$t195 = ($t194 === 0);
if ($t195) { break 1; }
F85::run($l13);
} while (false);
$t196 = __loadI64($l6 + 552);
__storeI64($l6 + 680, $t196);
$t197 = __loadI64($l6 + 544);
__storeI64($l6 + 672, $t197);
$t198 = __loadI64($l6 + 536);
__storeI64($l6 + 664, $t198);
$t199 = __loadI64($l6 + 696);
$l10 = $t199;
} while (false);
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
do {
$l13 = (int)(__ltu64($l7, $l10));
$t200 = ($l13 === 0);
if ($t200) { break 1; }
do {
$t201 = __loadI328U((($l9 + 27) & 0xFFFFFFFF));
$t202 = ($t201 === 0);
if ($t202) { break 1; }
$t203 = !__ltu64($l7, $l11);
if ($t203) { break 4; }
$l8 = 65152;
do {
$t204 = __loadI32($l9);
$l12 = $t204;
$t205 = ($l12 === 1569);
if ($t205) { break 1; }
$l16 = 1;
$t206 = __loadI328U($l2);
$l8 = $t206;
$l14 = $l8;
do {
do {
do {
do {
$t207 = $l8;
if ($t207 === 0) { break 4; } elseif ($t207 === 1) { break 1; } elseif ($t207 === 2) { break 2; } elseif ($t207 === 3) { break 3; } elseif ($t207 === 4) { break 2; } elseif ($t207 === 5) { break 3; } elseif ($t207 === 6) { break 3; } else { break 2; }
} while (false);
$l14 = 0;
$l8 = 2;
break 3;
} while (false);
$l16 = 3;
} while (false);
$l14 = (int)((($l8 & 6) === 2));
$l8 = $l16;
} while (false);
do {
$l16 = ($l12 + 4294965726) & 0xFFFFFFFF;
$t208 = ($l16 > 40);
if ($t208) { break 1; }
$t209 = ((($l12 + 4294965701) & 0xFFFFFFFF) < 6);
if ($t209) { break 3; }
$t210 = __loadI328U((($l16 + 1239128) & 0xFFFFFFFF));
$l8 = (($t210 | 65152) + (((((1 << ($l16 & 63)) & 824633843887) === 0)) ? $l8 : $l14)) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t211 = ($l12 === 1746);
if ($t211) { break 1; }
do {
do {
do {
do {
do {
do {
$t212 = ($l12 === 1670);
if ($t212) { break 1; }
$t213 = ($l12 === 1688);
if ($t213) { break 2; }
$t214 = ($l12 === 1705);
if ($t214) { break 3; }
$t215 = ($l12 === 1711);
if ($t215) { break 4; }
$t216 = ($l12 === 1729);
if ($t216) { break 5; }
$t217 = ($l12 === 1740);
if ($t217) { break 6; }
$t218 = ($l12 !== 1662);
if ($t218) { break 9; }
$l8 = ($l8 + 64342) & 0xFFFFFFFF;
break 8;
} while (false);
$l8 = ($l8 + 64378) & 0xFFFFFFFF;
break 7;
} while (false);
$l8 = $l14 | 64394;
break 6;
} while (false);
$l8 = ($l8 + 64398) & 0xFFFFFFFF;
break 5;
} while (false);
$l8 = ($l8 + 64402) & 0xFFFFFFFF;
break 4;
} while (false);
$l8 = ($l8 + 64422) & 0xFFFFFFFF;
break 3;
} while (false);
$l8 = $l8 | 64508;
break 2;
} while (false);
$l8 = $l14 | 64430;
} while (false);
$t219 = F79::run($l1, $l8);
$l12 = $t219;
$t220 = (($l12 & 65535) === 0);
if ($t220) { break 1; }
$t221 = ($l13 === 0);
if ($t221) { break 5; }
__storeI3216((($l9 + 20) & 0xFFFFFFFF), $l12);
} while (false);
$l7 = __add64($l7, 1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(99621989, 803);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 809);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t222 = __loadI64($l6 + 696);
$l30 = $t222;
$t223 = __loadI32($l6 + 688);
$l8 = $t223;
do {
$t224 = (($l42 & 1) === 0);
if ($t224) { break 1; }
$l12 = ($l8 + 4294967268) & 0xFFFFFFFF;
$l11 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l12 + (__mul32((($l7 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t225 = ($l30 === $l7);
if ($t225) { break 2; }
$l7 = __add64($l7, 1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$t226 = __loadI32($l9);
$t227 = ($t226 === 8204);
if ($t227) { continue 1; }
break;
}
$t228 = __loadI64($l9);
$l10 = $t228;
$t229 = __loadI64($l9 + 8);
$l29 = $t229;
$t230 = __loadI64($l9 + 16);
$l31 = $t230;
$l2 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t231 = __loadI32($l9 + 24);
__storeI32($l2 + 24, $t231);
__storeI64($l2 + 16, $l31);
__storeI64($l2 + 8, $l29);
__storeI64($l2, $l10);
$l11 = __add64($l11, 1);
continue 2;
} while (false);
break;
}
$t232 = !__ltu64($l11, $l30);
if ($t232) { break 1; }
__storeI64($l6 + 696, $l11);
$l30 = $l11;
} while (false);
F83::run($l1, $l15, $l18, $l20, $l21, $l8, $l30);
do {
$t233 = (($l4 & 1) === 0);
if ($t233) { break 1; }
$t234 = __loadI32($l1 + 352);
$t235 = __loadI64($l1 + 360);
$l7 = $t235;
$t236 = __loadI3216U($l1 + 768);
F2451::run($l1, $l15, $l18, $l20, $l21, (($l7 === 0)) ? 1298368 : $t234, $l7, $t236, $l8, $l30);
$l7 = __add64(((__ltu64(1, $l30)) ? $l30 : 1), -1);
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t237 = ($l7 === 0);
if ($t237) { break 2; }
do {
$t238 = __loadI328U((($l9 + 50) & 0xFFFFFFFF));
$t239 = ($t238 !== 1);
if ($t239) { break 1; }
$t240 = __loadI328U((($l9 + 52) & 0xFFFFFFFF));
$t241 = $t240;
if ($t241) { break 1; }
$t242 = __loadI32($l9);
$t243 = ($t242 !== 1617);
if ($t243) { break 1; }
$l44 = 210.0;
do {
do {
$t244 = __loadI32((($l9 + 28) & 0xFFFFFFFF));
$l12 = $t244;
$l2 = ($l12 + 4294965685) & 0xFFFFFFFF;
$t245 = ($l2 <= 5);
if ($t245) { break 1; }
$t246 = ($l12 === 1648);
if ($t246) { break 2; }
break 3;
} while (false);
$t247 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 27;
if ($t247) { break 1; }
$l44 = -90.0;
} while (false);
__storeF32((($l9 + 36) & 0xFFFFFFFF), $l44);
} while (false);
$l7 = __add64($l7, -1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
$l11 = 0;
$l7 = 0;
$l2 = 0;
$l10 = 0;
do {
$t248 = ($l30 === 0);
if ($t248) { break 1; }
F78::run(($l6 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l30, 0, 199243979);
$t249 = __loadI32($l6 + 24);
$l2 = $t249;
$t250 = __loadI64($l6 + 40);
$l10 = $t250;
$l7 = $l30;
} while (false);
__storeI64($l6 + 528, $l10);
__storeI64($l6 + 520, 0);
__storeI32($l6 + 516, 0);
__storeI32($l6 + 512, $l2);
do {
$t251 = ($l7 === 0);
if ($t251) { break 1; }
F78::run($l6, 0, 0, 0, 8, $l7, 0, 199243979);
$t252 = __loadI32($l6);
$l9 = $t252;
$t253 = __loadI64($l6 + 16);
$l11 = $t253;
} while (false);
__storeI64($l6 + 504, $l11);
$l10 = 0;
__storeI64($l6 + 496, 0);
__storeI32($l6 + 492, 0);
__storeI32($l6 + 488, $l9);
$l11 = __add64($l30, -1);
$l12 = ($l8 + 50) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t254 = !__ltu64($l10, $l30);
if ($t254) { break 2; }
$l9 = ($l12 + (__mul32((($l10 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l7 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t255 = ($l11 !== $l7);
if ($t255) { break 1; }
$l7 = $l30;
break 3;
} while (false);
$l7 = __add64($l7, 1);
$t256 = __loadI328U($l9);
$l2 = $t256;
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$t257 = $l2;
if ($t257) { continue 1; }
break;
}
} while (false);
$t258 = F74::run(($l6 + 512) & 0xFFFFFFFF, 8, 199243979);
__storeI64($t258, $l10);
$t259 = F74::run(($l6 + 488) & 0xFFFFFFFF, 8, 199243979);
__storeI64($t259, $l7);
$l10 = $l7;
continue 1;
}
} while (false);
$t260 = __loadI64($l6 + 520);
$l10 = $t260;
$l31 = __add64($l10, -1);
$t261 = __loadI32($l6 + 488);
$l13 = $t261;
$t262 = __loadI32($l6 + 512);
$l14 = $t262;
$t263 = __loadI64($l6 + 496);
$l33 = $t263;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t264 = ($l10 === 0);
if ($t264) { break 2; }
$t265 = !__ltu64($l31, $l33);
if ($t265) { break 3; }
$l10 = __add64($l10, -1);
$l9 = ((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t266 = __loadI64((($l13 + $l9) & 0xFFFFFFFF));
$l7 = $t266;
$t267 = __loadI64((($l14 + $l9) & 0xFFFFFFFF));
$l29 = $t267;
$l11 = __sub64($l7, $l29);
$l7 = (__ltu64($l7, $l11)) ? 0 : $l11;
$l11 = __sub64($l30, $l29);
$l11 = (__ltu64($l30, $l11)) ? 0 : $l11;
$l9 = ($l8 + (__mul32((($l29 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t268 = ($l7 === 0);
if ($t268) { continue 2; }
$t269 = ($l11 === 0);
if ($t269) { break 5; }
$t270 = __loadI32($l9 + 23);
__storeI32($l6 + 479, $t270);
$t271 = __loadI64($l9 + 16);
__storeI64($l6 + 472, $t271);
$t272 = __loadI64($l9 + 8);
__storeI64($l6 + 464, $t272);
$t273 = __loadI64($l9);
__storeI64($l6 + 456, $t273);
$t274 = __loadI328U((($l9 + 27) & 0xFFFFFFFF));
$l12 = $t274;
$t275 = F74::run(($l6 + 736) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t275;
__storeI328($l2 + 27, $l12 | 128);
$t276 = __loadI32($l6 + 479);
__storeI32($l2 + 23, $t276);
$t277 = __loadI64($l6 + 472);
__storeI64($l2 + 16, $t277);
$t278 = __loadI64($l6 + 464);
__storeI64($l2 + 8, $t278);
$t279 = __loadI64($l6 + 456);
__storeI64($l2, $t279);
$l7 = __add64($l7, -1);
$l11 = __add64($l11, -1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
$t280 = __loadI64($l6 + 504);
$t281 = ($t280 === 0);
if ($t281) { break 1; }
F85::run($l13);
} while (false);
do {
$t282 = __loadI64($l6 + 528);
$t283 = ($t282 === 0);
if ($t283) { break 1; }
F85::run($l14);
} while (false);
$t284 = __loadI64($l6 + 704);
$t285 = ($t284 === 0);
if ($t285) { continue 23; }
break 22;
} while (false);
F48::run(99621989, 1199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1203);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 1;
break 2;
} while (false);
$l13 = 1;
} while (false);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$t286 = F82::run($l9);
$t287 = $t286 & 1;
if ($t287) { continue 1; }
break;
}
$l12 = $l9;
do {
$t288 = F80::run($l9);
$l40 = $t288;
$l16 = $l40 & 1;
$t289 = $l16;
if ($t289) { break 1; }
$t290 = F1246::run($l9);
$l12 = $t290;
} while (false);
$t291 = F79::run($l1, $l12);
$l14 = $t291;
do {
do {
$t292 = ($l19 === 0);
if ($t292) { break 1; }
$t293 = (($l14 & 65535) === 0);
if ($t293) { break 1; }
$t294 = F1871::run($l1, $l15, $l18, $l20, $l21, $l14);
$l16 = (int)((($t294 & 65535) === 3));
$t295 = __loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t295;
$t296 = $l40 & 1;
if ($t296) { break 3; }
break 2;
} while (false);
$t297 = __loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t297;
$t298 = $l16;
if ($t298) { break 2; }
} while (false);
$t299 = F1733::run($l9);
$t300 = (($t299 & 255) === 0);
if ($t300) { break 1; }
$l12 = $l41 & 255;
$l40 = 1;
$l41 = 0;
do {
do {
do {
do {
do {
do {
$t301 = $l12;
if ($t301 === 0) { break 8; } elseif ($t301 === 1) { break 1; } elseif ($t301 === 2) { break 2; } elseif ($t301 === 3) { break 3; } elseif ($t301 === 4) { break 4; } elseif ($t301 === 5) { break 5; } else { break 6; }
} while (false);
$l40 = 2;
$l41 = 1;
break 7;
} while (false);
$l40 = 3;
$l41 = 2;
break 6;
} while (false);
$l40 = 4;
$l41 = 3;
break 5;
} while (false);
$l40 = 5;
$l41 = 4;
break 4;
} while (false);
$l40 = 6;
$l41 = 5;
break 3;
} while (false);
$l40 = 7;
$l41 = 6;
break 2;
} while (false);
$l40 = 0;
} while (false);
$t302 = F74::run(($l6 + 688) & 0xFFFFFFFF, 28, 199243979);
$l12 = $t302;
__storeI64($l12 + 4, 0);
__storeI32($l12, $l9);
__storeI64($l12 + 12, 0);
__storeI328($l12 + 27, $l40);
__storeI328($l12 + 26, 0);
__storeI3216($l12 + 24, 0);
__storeI328($l12 + 23, (int)(($l9 === 32)));
__storeI328($l12 + 22, $l16);
__storeI3216($l12 + 20, $l14);
$t303 = $l17;
if ($t303) { continue 1; }
$t304 = F74::run(($l6 + 664) & 0xFFFFFFFF, 1, 199243979);
__storeI328($t304, $l41);
continue 1;
}
} while (false);
$t305 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t305 === 0) { break 5; } elseif ($t305 === 1) { break 3; } elseif ($t305 === 2) { break 4; } elseif ($t305 === 3) { break 1; } else { break 4; }
} while (false);
$l12 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l7 = __add64($l7, -1);
continue 1;
}
} while (false);
$l12 = $l16 & 1;
$t306 = __loadI328U((($l35 + $l9) & 0xFFFFFFFF));
__storeI328((($l32 + $l9) & 0xFFFFFFFF), ($t306) ? (($l12) ? 2 : 3) : $l12);
break 3;
} while (false);
$l16 = (int)(($l8 === 3));
$l10 = $l7;
continue 3;
} while (false);
$t307 = __loadI328U((($l35 + $l9) & 0xFFFFFFFF));
__storeI328((($l32 + $l9) & 0xFFFFFFFF), ($t307) ? 3 : 0);
} while (false);
$l16 = 1;
$l10 = $l7;
continue 1;
}
} while (false);
F48::run(99621989, 1861);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t308 = $l13 & 1;
if ($t308) { break 1; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t309 = !__ltu64($l7, $l11);
if ($t309) { break 1; }
$l10 = __add64($l7, $l29);
$t310 = !__ltu64($l10, $l30);
if ($t310) { break 2; }
do {
$t311 = __loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t311;
$t312 = F82::run($l12);
$t313 = (($t312 & 1) === 0);
if ($t313) { break 1; }
$l7 = __add64($l7, 1);
continue 9;
} while (false);
$l31 = 1;
$t314 = F80::run($l12);
$l8 = $t314;
$t315 = F79::run($l1, $l12);
$l13 = $t315;
$t316 = (($l3 & 1) === 0);
if ($t316) { break 6; }
$t317 = ($l16 | $l8) & 1;
if ($t317) { break 6; }
$t318 = !__ltu64((__add64($l7, 1)), $l11);
if ($t318) { break 6; }
$l10 = __add64($l10, 1);
$t319 = !__ltu64($l10, $l30);
if ($t319) { break 3; }
$t320 = __loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t320;
$t321 = F80::run($l9);
$t322 = $t321 & 1;
if ($t322) { break 6; }
$t323 = F79::run($l1, $l9);
$l14 = $t323;
$t324 = __loadI32($l1 + 256);
$t325 = __loadI64($l1 + 264);
$l10 = $t325;
F1269::run(($l6 + 120) & 0xFFFFFFFF, (($l10 === 0)) ? 1298368 : $t324, $l10, (($l13 << (16 & 31)) & 0xFFFFFFFF) | ($l14 & 65535));
$l31 = 1;
$l14 = $l12;
$t326 = __loadI64($l6 + 120);
$t327 = (($t326 & 255) !== 1);
if ($t327) { break 7; }
$t328 = __loadI64($l6 + 128);
$l13 = ($t328 & 0xFFFFFFFF);
$l31 = 2;
$t329 = F1282::run($l12, $l9);
$l14 = $t329;
break 7;
} while (false);
$t330 = (($l16 & 1) === 0);
if ($t330) { break 9; }
$l11 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t331 = __loadI64($l6 + 696);
$l10 = $t331;
$t332 = !__ltu64($l11, $l10);
if ($t332) { break 2; }
$l30 = 1;
do {
$t333 = __loadI32($l6 + 688);
$l8 = $t333;
$l12 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t334 = __loadI32($l12);
$t335 = ($t334 !== 3635);
if ($t335) { break 1; }
$l9 = ($l12 + 4294967268) & 0xFFFFFFFF;
$l29 = __add64($l11, 1);
$l7 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t336 = ($l7 !== 1);
if ($t336) { break 1; }
$l7 = 0;
break 3;
} while (false);
$l7 = __add64($l7, -1);
$t337 = __loadI32($l9);
$l2 = $t337;
$l9 = ($l9 + 4294967268) & 0xFFFFFFFF;
$t338 = ((($l2 + 4294963641) & 0xFFFFFFFF) < 6);
if ($t338) { continue 1; }
break;
}
$t339 = !__ltu64($l7, $l11);
if ($t339) { break 2; }
} while (false);
$t340 = F79::run($l1, 3661);
$l13 = $t340;
$t341 = F79::run($l1, 3634);
$l14 = $t341;
$t342 = (($l13 & 65535) === 0);
if ($t342) { break 1; }
$t343 = (($l14 & 65535) === 0);
if ($t343) { break 1; }
$l30 = 0;
F78::run(($l6 + 136) & 0xFFFFFFFF, 0, 0, 0, 28, __add64($l10, 1), 0, 199243979);
__storeI64($l6 + 440, 0);
__storeI32($l6 + 436, 0);
$t344 = __loadI64($l6 + 152);
__storeI64($l6 + 448, $t344);
$t345 = __loadI64($l6 + 136);
__storeI6432($l6 + 432, $t345);
$l9 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t346 = ($l7 === $l30);
if ($t346) { break 2; }
$t347 = ($l10 === $l30);
if ($t347) { break 8; }
$t348 = __loadI32($l9 + 24);
__storeI32($l6 + 384, $t348);
$t349 = __loadI64($l9 + 16);
__storeI64($l6 + 376, $t349);
$t350 = __loadI64($l9 + 8);
__storeI64($l6 + 368, $t350);
$t351 = __loadI64($l9);
__storeI64($l6 + 360, $t351);
$t352 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t352;
$t353 = __loadI32($l6 + 384);
__storeI32($l2 + 24, $t353);
$t354 = __loadI64($l6 + 376);
__storeI64($l2 + 16, $t354);
$t355 = __loadI64($l6 + 368);
__storeI64($l2 + 8, $t355);
$t356 = __loadI64($l6 + 360);
__storeI64($l2, $t356);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
$t357 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l9 = $t357;
__storeI64($l9 + 4, 0);
__storeI32($l9, 3635);
__storeI64($l9 + 12, 0);
__storeI32($l9 + 23, 0);
__storeI328($l9 + 22, 1);
__storeI3216($l9 + 20, $l13);
__storeI328($l9 + 27, 0);
$l9 = ($l8 + (__mul32((($l7 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t358 = !__ltu64($l7, $l11);
if ($t358) { break 2; }
$t359 = !__ltu64($l7, $l10);
if ($t359) { break 9; }
$t360 = __loadI32($l9 + 24);
__storeI32($l6 + 352, $t360);
$t361 = __loadI64($l9 + 16);
__storeI64($l6 + 344, $t361);
$t362 = __loadI64($l9 + 8);
__storeI64($l6 + 336, $t362);
$t363 = __loadI64($l9);
__storeI64($l6 + 328, $t363);
$t364 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t364;
$t365 = __loadI32($l6 + 352);
__storeI32($l2 + 24, $t365);
$t366 = __loadI64($l6 + 344);
__storeI64($l2 + 16, $t366);
$t367 = __loadI64($l6 + 336);
__storeI64($l2 + 8, $t367);
$t368 = __loadI64($l6 + 328);
__storeI64($l2, $t368);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t369 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l9 = $t369;
__storeI64($l9 + 4, 0);
__storeI32($l9, 57344);
__storeI64($l9 + 12, 0);
__storeI32($l9 + 22, 0);
__storeI3216($l9 + 20, $l14);
__storeI3216($l9 + 26, 0);
$l9 = ($l12 + 28) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t370 = !__ltu64($l29, $l10);
if ($t370) { break 2; }
$t371 = __loadI32($l9 + 24);
__storeI32($l6 + 320, $t371);
$t372 = __loadI64($l9 + 16);
__storeI64($l6 + 312, $t372);
$t373 = __loadI64($l9 + 8);
__storeI64($l6 + 304, $t373);
$t374 = __loadI64($l9);
__storeI64($l6 + 296, $t374);
$t375 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t375;
$t376 = __loadI32($l6 + 320);
__storeI32($l2 + 24, $t376);
$t377 = __loadI64($l6 + 312);
__storeI64($l2 + 16, $t377);
$t378 = __loadI64($l6 + 304);
__storeI64($l2 + 8, $t378);
$t379 = __loadI64($l6 + 296);
__storeI64($l2, $t379);
$l29 = __add64($l29, 1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t380 = __loadI64($l6 + 704);
$t381 = ($t380 === 0);
if ($t381) { break 1; }
F85::run($l8);
} while (false);
$t382 = __loadI64($l6 + 448);
__storeI64($l6 + 704, $t382);
$t383 = __loadI64($l6 + 440);
__storeI64($l6 + 696, $t383);
$t384 = __loadI64($l6 + 432);
__storeI64($l6 + 688, $t384);
$l30 = 2;
} while (false);
$l11 = __add64($l11, $l30);
continue 1;
}
} while (false);
$t385 = ($l22 === 0);
if ($t385) { break 9; }
__storeI64($l6 + 424, 7811888696627785072);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1952997737, ($l6 + 424) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
$t386 = __loadI32($l6 + 688);
$t387 = __loadI64($l6 + 696);
F83::run($l1, $l15, $l18, $l20, $l21, $t386, $t387);
break 9;
} while (false);
F48::run(99621989, 1510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1557);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1715);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1735);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l12;
} while (false);
$t388 = F74::run(($l6 + 688) & 0xFFFFFFFF, 28, 199243979);
$l9 = $t388;
__storeI64($l9 + 4, 0);
__storeI32($l9, $l14);
__storeI64($l9 + 12, 0);
__storeI32($l9 + 24, 0);
__storeI328($l9 + 23, (int)(($l12 === 32)));
__storeI328($l9 + 22, $l8 & 1);
__storeI3216($l9 + 20, $l13);
$l7 = __add64($l31, $l7);
continue 1;
}
} while (false);
$l8 = ($l2 + 4) & 0xFFFFFFFF;
$l33 = __sub64(1, $l10);
$l36 = __sub64(1, $l30);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t389 = !__ltu64($l29, $l10);
if ($t389) { break 2; }
do {
do {
do {
do {
do {
$t390 = !__ltu64($l29, $l30);
if ($t390) { break 1; }
do {
do {
$l12 = ((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t391 = __loadI32((($l2 + $l12) & 0xFFFFFFFF));
$l9 = $t391;
$t392 = ((($l9 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t392) { break 1; }
$t393 = (($l9 & 4294967288) !== 2392);
if ($t393) { break 2; }
} while (false);
$l11 = __add64($l29, 1);
$t394 = !__ltu64($l11, $l10);
if ($t394) { break 5; }
$l45 = $l29;
$t395 = __ltu64($l11, $l30);
if ($t395) { break 4; }
F48::run(99621989, 1289);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t396 = (($l9 & 4294967168) !== 2304);
if ($t396) { break 1; }
$l11 = __add64($l33, $l29);
$l31 = __add64($l36, $l29);
$l9 = ($l8 + $l12) & 0xFFFFFFFF;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t397 = (((int)(((__add64($l11, $l7)) === 0))) === 0);
if ($t397) { break 1; }
$l7 = $l10;
break 3;
} while (false);
$t398 = ((__add64($l31, $l7)) === 0);
if ($t398) { break 5; }
$l7 = __add64($l7, 1);
$t399 = __loadI32($l9);
$l12 = $t399;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t400 = F2452::run($l12);
$t401 = $t400 & 1;
if ($t401) { continue 1; }
break;
}
$l7 = __add64($l29, $l7);
} while (false);
F77::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l7, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l7;
continue 7;
} while (false);
do {
$t402 = F82::run($l9);
$t403 = $t402 & 1;
if ($t403) { break 1; }
$t404 = F79::run($l1, $l9);
$l13 = $t404;
$t405 = F80::run($l9);
$l14 = $t405;
$t406 = F74::run(($l6 + 688) & 0xFFFFFFFF, 28, 199243979);
$l12 = $t406;
__storeI64($l12 + 4, 0);
__storeI32($l12, $l9);
__storeI64($l12 + 12, 0);
__storeI32($l12 + 24, 0);
__storeI328($l12 + 23, (int)(($l9 === 32)));
__storeI328($l12 + 22, $l14 & 1);
__storeI3216($l12 + 20, $l13);
} while (false);
$l29 = __add64($l29, 1);
continue 6;
} while (false);
F48::run(99621989, 1270);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
break 2;
} while (false);
$l9 = 1;
} while (false);
do {
do {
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
$t407 = $l9;
if ($t407 === 0) { break 1; } elseif ($t407 === 1) { break 2; } else { break 2; }
} while (false);
$t408 = __loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = (($t408 === 2364)) ? (__add64($l45, 2)) : $l11;
break 2;
} while (false);
$t409 = !__ltu64($l11, $l10);
if ($t409) { break 8; }
$t410 = !__ltu64($l11, $l30);
if ($t410) { break 3; }
$t411 = __loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t412 = ($t411 !== 2381);
if ($t412) { break 8; }
$l7 = __add64($l11, 1);
$l45 = $l7;
do {
$t413 = !__ltu64($l7, $l10);
if ($t413) { break 1; }
$t414 = !__ltu64($l7, $l30);
if ($t414) { break 5; }
do {
$t415 = __loadI32((($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t415;
$t416 = ($l9 !== 8204);
if ($t416) { break 1; }
$l45 = __add64($l11, 2);
break 2;
} while (false);
$l45 = (($l9 === 8205)) ? (__add64($l11, 2)) : $l7;
} while (false);
$t417 = !__ltu64($l45, $l10);
if ($t417) { break 9; }
$t418 = !__ltu64($l45, $l30);
if ($t418) { break 5; }
do {
$t419 = __loadI32((($l2 + (((($l45 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t419;
$t420 = ((($l9 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t420) { break 1; }
$t421 = (($l9 & 4294967288) !== 2392);
if ($t421) { break 10; }
} while (false);
$l11 = __add64($l45, 1);
$t422 = __ltu64($l11, $l10);
if ($t422) { break 2; }
} while (false);
$l9 = 1;
continue 6;
} while (false);
$t423 = __ltu64($l11, $l30);
if ($t423) { break 4; }
F48::run(99621989, 1362);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1346);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
continue 1;
}
} while (false);
$l7 = $l11;
} while (false);
$l31 = (__ltu64($l30, $l7)) ? $l7 : $l30;
$l11 = (__ltu64($l10, $l7)) ? $l7 : $l10;
$l9 = ($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t424 = ($l11 === $l7);
if ($t424) { break 1; }
$t425 = ($l31 === $l7);
if ($t425) { break 2; }
$t426 = __loadI32($l9);
$t427 = F2452::run($t426);
$t428 = $t427 & 1;
if ($t428) { break 3; }
$l11 = $l7;
} while (false);
F77::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l11, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l11;
continue 4;
} while (false);
F48::run(99621989, 1391);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
break;
}
} while (false);
$t429 = __loadI64($l6 + 696);
$l7 = $t429;
do {
$t430 = (($l4 & 1) === 0);
if ($t430) { break 1; }
$t431 = __loadI32($l1 + 352);
$t432 = __loadI64($l1 + 360);
$l11 = $t432;
$t433 = __loadI3216U($l1 + 768);
$t434 = __loadI32($l6 + 688);
F2451::run($l1, $l15, $l18, $l20, $l21, (($l11 === 0)) ? 1298368 : $t431, $l11, $t433, $t434, $l7);
} while (false);
$t435 = __loadI32($l6 + 688);
$l9 = $t435;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t436 = ($l7 === 0);
if ($t436) { break 2; }
$t437 = __loadI32($l9 + 24);
__storeI32($l6 + 288, $t437);
$t438 = __loadI64($l9 + 16);
__storeI64($l6 + 280, $t438);
$t439 = __loadI64($l9 + 8);
__storeI64($l6 + 272, $t439);
$t440 = __loadI64($l9);
__storeI64($l6 + 264, $t440);
$t441 = F74::run(($l6 + 736) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t441;
$t442 = __loadI32($l6 + 288);
__storeI32($l2 + 24, $t442);
$t443 = __loadI64($l6 + 280);
__storeI64($l2 + 16, $t443);
$t444 = __loadI64($l6 + 272);
__storeI64($l2 + 8, $t444);
$t445 = __loadI64($l6 + 264);
__storeI64($l2, $t445);
$l7 = __add64($l7, -1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t446 = __loadI64($l6 + 704);
$t447 = ($t446 === 0);
if ($t447) { continue 2; }
$t448 = __loadI32($l6 + 688);
$l8 = $t448;
} while (false);
F85::run($l8);
continue 1;
}
} while (false);
$t449 = __loadI64($l6 + 752);
__storeI64($l0 + 16, $t449);
$t450 = __loadI64($l6 + 744);
__storeI64($l0 + 8, $t450);
$t451 = __loadI64($l6 + 736);
__storeI64($l0, $t451);
$__bloodpdfEngineG0 = ($l6 + 800) & 0xFFFFFFFF;
}
}
