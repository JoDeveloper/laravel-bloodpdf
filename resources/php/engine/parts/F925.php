<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F925 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0.0;
$l55 = 0;
$l5 = ($__bloodpdfEngineG0 - 816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t0 = __loadI64($l2 + 16);
$l10 = $t0;
$t1 = __loadI64($l2 + 8);
$l10 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t1;
$t2 = ($l10 === 0);
if ($t2) { break 1; }
F138::run(($l5 + 504) & 0xFFFFFFFF, 0, 0, 0, 4, $l10, 0, 199243979);
$t3 = __loadI32($l5 + 504);
$l9 = $t3;
$t4 = __loadI64($l5 + 520);
$l8 = $t4;
} while (false);
$l11 = -1;
$l12 = 1;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l6;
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
$t5 = !__ltu64($l7, $l10);
if ($t5) { break 2; }
F238::run(($l5 + 800) & 0xFFFFFFFF, $l2, $l7);
$t6 = __loadI64($l5 + 808);
$l7 = $t6;
$t7 = __loadI32($l5 + 800);
$l16 = $t7;
$t8 = ($l16 === 173);
if ($t8) { continue 1; }
break;
}
do {
$t9 = __ltu64($l14, $l8);
if ($t9) { break 1; }
$t10 = ($l14 === -1);
if ($t10) { break 3; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l9, $l14, $l8, 4, 199243979);
$t11 = __loadI32($l5 + 8);
$l9 = $t11;
$t12 = __loadI64($l5 + 16);
$l8 = $t12;
} while (false);
__storeI32((($l9 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
do {
$t13 = F1609::run($l16);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$l13 = (((int)(((($l16 + 4294965654) & 0xFFFFFFFF) < 4294967286))) & ((int)(((($l16 + 4294965510) & 0xFFFFFFFF) < 4294967286)))) | $l13;
} while (false);
$l6 = 1;
$t15 = ((($l16 + 4294959090) & 0xFFFFFFFF) < 2);
if ($t15) { break 7; }
$t16 = ($l16 === 1564);
if ($t16) { break 7; }
$t17 = ((($l16 + 4294959062) & 0xFFFFFFFF) < 5);
if ($t17) { break 7; }
$l17 = (int)(((($l16 + 4294959002) & 0xFFFFFFFF) < 4));
$l6 = $l17 | $l15;
$t18 = $l17;
if ($t18) { break 7; }
$l17 = $l12 ^ 1;
$l12 = 0;
$t19 = $l17 & 1;
if ($t19) { break 8; }
$t20 = F1529::run($l16);
$t21 = (int)((($l16 & 4294967294) === 8204));
$l16 = $t20 & 255;
$l12 = $t21 | (((int)((($l16 & 30) === 2))) | ((int)((($l16 & 29) === 9))));
$l6 = $l15;
break 8;
} while (false);
$l18 = 0;
do {
$t22 = ($l14 !== 0);
if ($t22) { break 1; }
$l6 = 0;
$l19 = 0;
$t23 = ($l8 === 0);
if ($t23) { break 6; }
break 5;
} while (false);
F138::run(($l5 + 480) & 0xFFFFFFFF, 0, 0, 0, 20, $l14, 0, 199243979);
$t24 = __loadI32($l5 + 480);
$l6 = $t24;
$t25 = __loadI64($l5 + 496);
$l19 = $t25;
do {
$t26 = (($l13 & 1) === 0);
if ($t26) { break 1; }
do {
$t27 = (($l12 & 1) === 0);
if ($t27) { break 1; }
F68::run(($l5 + 448) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$t28 = __loadI64($l5 + 456);
$l7 = $t28;
$t29 = __loadI32($l5 + 448);
$l16 = $t29;
__storeI328($l16 + 16, 1);
__storeI64($l16 + 8, $l14);
__storeI64($l16, 0);
__storeI64($l5 + 784, 1);
__storeI32($l5 + 780, 0);
__storeI64($l5 + 792, $l7);
__storeI32($l5 + 776, $l16);
break 5;
} while (false);
F1530::run(($l5 + 776) & 0xFFFFFFFF, $l9, $l14, 1);
break 4;
} while (false);
$t30 = $l15 & 1;
if ($t30) { break 2; }
F68::run(($l5 + 464) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$t31 = __loadI64($l5 + 472);
$l7 = $t31;
$t32 = __loadI32($l5 + 464);
$l16 = $t32;
__storeI328($l16 + 16, 0);
__storeI64($l16 + 8, $l14);
__storeI64($l16, 0);
__storeI64($l5 + 784, 1);
__storeI32($l5 + 780, 0);
__storeI64($l5 + 792, $l7);
__storeI32($l5 + 776, $l16);
break 3;
} while (false);
F44::run(99621989, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1530::run(($l5 + 776) & 0xFFFFFFFF, $l9, $l14, 0);
} while (false);
$t33 = __loadI32($l1 + 40);
$t34 = __loadI64($l1 + 48);
$l20 = $t34;
$l21 = (($l20 === 0)) ? 437376 : $t33;
$l22 = ($l9 + 4294967292) & 0xFFFFFFFF;
$l23 = ($l9 + 4) & 0xFFFFFFFF;
$t35 = __loadI6432U($l1 + 668);
$t36 = __loadI32($l1 + 664);
$l24 = $t36;
$l25 = $l24;
$l26 = __add64($t35, $l25);
$t37 = __loadI6432U($l1 + 660);
$t38 = __loadI32($l1 + 656);
$l27 = $t38;
$l28 = $l27;
$l29 = __add64($t37, $l28);
$t39 = __loadI3216U((($l1 + 678) & 0xFFFFFFFF));
$l30 = $t39;
$t40 = __loadI3216U((($l1 + 686) & 0xFFFFFFFF));
$l31 = $t40;
$t41 = __loadI64($l5 + 784);
$l32 = $t41;
$l7 = 0;
$l18 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = __loadI32($l5 + 776);
$l15 = $t42;
$l16 = ((($l15 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t43 = ($l32 === $l7);
if ($t43) { break 1; }
$t44 = __loadI64((($l16 + 32) & 0xFFFFFFFF));
$l10 = $t44;
$l2 = ($l16 + 24) & 0xFFFFFFFF;
$t45 = __loadI64($l2);
$l33 = $t45;
$l34 = __sub64($l10, $l33);
$t46 = !__ltu64($l10, $l34);
if ($t46) { break 2; }
F38::run(99621989, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t47 = __loadI64($l5 + 792);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
F70::run($l15);
} while (false);
$t49 = (((int)(($l8 === 0))) === 0);
if ($t49) { break 9; }
break 10;
} while (false);
$l7 = __add64($l7, 1);
$l16 = $l2;
$t50 = ($l34 === 0);
if ($t50) { continue 1; }
break;
}
$t51 = __loadI328U($l2 + 16);
$l16 = $t51;
F138::run(($l5 + 424) & 0xFFFFFFFF, 0, 0, 0, 20, $l34, 0, 199243979);
__storeI64($l5 + 760, 0);
__storeI32($l5 + 756, 0);
$t52 = __loadI64($l5 + 440);
$l35 = $t52;
__storeI64($l5 + 768, $l35);
$t53 = __loadI32($l5 + 424);
$l13 = $t53;
__storeI32($l5 + 752, $l13);
do {
do {
do {
do {
do {
do {
$t54 = $l16 & 1;
if ($t54) { break 1; }
$l36 = (__ltu64($l33, $l14)) ? $l33 : $l14;
$l16 = ($l9 + (((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = 0;
$l37 = $l34;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l37 === 0);
if ($t55) { break 5; }
$t56 = ($l14 === $l36);
if ($t56) { break 3; }
$l37 = __add64($l37, -1);
$l36 = __add64($l36, 1);
$t57 = __loadI32($l16);
$l12 = $t57 & 4294967168;
$l2 = ((int)(($l12 === 2304))) | $l2;
$l15 = ((int)(($l12 === 3584))) | $l15;
$l16 = ($l16 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t58 = __ltu64($l10, $l33);
if ($t58) { break 2; }
$t59 = __ltu64($l14, $l10);
if ($t59) { break 2; }
$t60 = F720::run($l34, 1, 313406395);
$l38 = $t60;
$l39 = ($l38 & 0xFFFFFFFF);
$l16 = 0;
do {
$l2 = ($l34 & 0xFFFFFFFF);
$l15 = (int)(($l2 === 0));
$t61 = $l15;
if ($t61) { break 1; }
__fill($__bloodpdfEngineM, $l39, 0, $l2);
} while (false);
$t62 = F720::run($l34, 1, 313406395);
$l36 = $t62;
$l40 = ($l36 & 0xFFFFFFFF);
do {
$t63 = $l15;
if ($t63) { break 1; }
__fill($__bloodpdfEngineM, $l40, 0, $l2);
} while (false);
$t64 = F721::run($l34, 1, 313406395);
$l35 = $t64;
$l41 = ($l35 & 0xFFFFFFFF);
$t65 = F721::run($l34, 1, 313406395);
$l42 = $t65;
$l43 = ($l42 & 0xFFFFFFFF);
$t66 = F721::run($l34, 1, 313406395);
$l44 = $t66;
$l45 = ($l44 & 0xFFFFFFFF);
$l46 = ((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l47 = ($l9 + $l46) & 0xFFFFFFFF;
$l10 = 0;
$l2 = 0;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l48 = $l15 & 1;
$l49 = $l2 & 1;
$l50 = $l16 & 1;
$l16 = ($l10 & 0xFFFFFFFF);
$l2 = ($l40 + $l16) & 0xFFFFFFFF;
$l15 = ($l41 + $l16) & 0xFFFFFFFF;
$l12 = ($l43 + $l16) & 0xFFFFFFFF;
$l13 = ($l45 + $l16) & 0xFFFFFFFF;
$l16 = ($l47 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l34 === $l10);
if ($t67) { break 4; }
$t68 = __loadI32($l16);
$l51 = $t68;
$t69 = F1714::run($l51);
$l17 = $t69 & 255;
__storeI328($l2, $l17);
__storeI328($l15, $l50);
__storeI328($l12, $l49);
__storeI328($l13, $l48);
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
do {
$t70 = ($l17 + 4294967294) & 0xFFFFFFFF;
if ($t70 === 0) { break 1; } elseif ($t70 === 1) { break 1; } elseif ($t70 === 2) { continue 2; } else { break 3; }
} while (false);
break;
}
$l16 = 1;
break 2;
} while (false);
$l16 = 0;
} while (false);
$l2 = ($l51 + 4294965483) & 0xFFFFFFFF;
$l15 = ((int)(($l2 < 27))) & (69206019 >> (($l2 & 134217727) & 31));
$l2 = (int)(($l17 === 1));
continue 2;
} while (false);
break;
}
$l50 = ($l22 + $l46) & 0xFFFFFFFF;
$l17 = 0;
$l37 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l17 & 1) ? 4 : 3;
$l10 = __add64($l37, -1);
$l2 = ($l37 & 0xFFFFFFFF);
$l16 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l50 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t71 = ($l10 === -1);
if ($t71) { break 1; }
$t72 = __loadI328U((($l40 + $l16) & 0xFFFFFFFF));
$l15 = $t72;
$t73 = __loadI32($l2);
$t74 = ($t73 !== 1808);
if ($t74) { break 2; }
$l12 = $l13;
do {
$t75 = __loadI328U((($l41 + $l16) & 0xFFFFFFFF));
$t76 = $t75;
if ($t76) { break 1; }
$l12 = 0;
$t77 = __loadI328U((($l43 + $l16) & 0xFFFFFFFF));
$t78 = ($l17 | ($t77 ^ 4294967295)) & 1;
if ($t78) { break 1; }
$t79 = __loadI328U((($l45 + $l16) & 0xFFFFFFFF));
$l12 = ($t79 + 5) & 0xFFFFFFFF;
} while (false);
__storeI328((($l39 + $l16) & 0xFFFFFFFF), $l12);
$t80 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ($t80 === 0) { break 8; } elseif ($t80 === 1) { break 8; } elseif ($t80 === 2) { break 6; } elseif ($t80 === 3) { break 3; } else { break 6; }
} while (false);
F70::run($l44 & 4294967295);
F70::run($l42 & 4294967295);
F70::run($l35 & 4294967295);
F70::run($l36 & 4294967295);
$l15 = 0;
$l10 = 0;
$l44 = 0;
$l50 = 0;
do {
$l40 = (int)((($l31 & 65535) > ($l30 & 65535)));
$t81 = $l40;
if ($t81) { break 1; }
F138::run(($l5 + 232) & 0xFFFFFFFF, 0, 0, 0, 1, $l34, 0, 199243979);
$t82 = __loadI32($l5 + 232);
$l50 = $t82;
$t83 = __loadI64($l5 + 248);
$l44 = $t83;
} while (false);
$l12 = 0;
$l51 = 0;
$l42 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = __loadI64($l5 + 768);
$l35 = $t84;
$t85 = __loadI64($l5 + 760);
$l36 = $t85;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l9 + (((((__add64($l33, $l10)) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l37 = $l10;
$t86 = ($l34 === $l37);
if ($t86) { break 1; }
$t87 = __loadI32($l2);
$l16 = $t87;
$t88 = ((($l16 + 4294965504) & 0xFFFFFFFF) < 80);
if ($t88) { break 3; }
$t89 = (($l16 & 4294967280) === 2144);
if ($t89) { break 3; }
$t90 = (($l16 & 4294967040) === 1536);
if ($t90) { break 2; }
$t91 = ((($l16 + 4294965424) & 0xFFFFFFFF) < 48);
if ($t91) { break 2; }
$l15 = ((int)(((($l16 + 4294965088) & 0xFFFFFFFF) < 96))) | $l15;
$t92 = ($l16 !== 8204);
if ($t92) { break 4; }
$l10 = __add64($l37, 1);
$l49 = 0;
$l2 = 1;
$l16 = 8204;
$l13 = 0;
$l51 = 1;
break 6;
} while (false);
F70::run($l38 & 4294967295);
$l10 = __add64(((__ltu64(1, $l36)) ? $l36 : 1), -1);
$t93 = __loadI32($l5 + 752);
$l16 = $t93;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l10 === 0);
if ($t94) { break 2; }
do {
$l2 = ($l16 + 20) & 0xFFFFFFFF;
$t95 = __loadI32($l2);
$t96 = ($t95 !== 1617);
if ($t96) { break 1; }
$t97 = __loadI32($l16);
$t98 = ((($t97 + 4294965685) & 0xFFFFFFFF) > 5);
if ($t98) { break 1; }
$t99 = __loadI64($l2);
$l34 = $t99;
$t100 = __loadI64($l16);
$l33 = $t100;
__storeI64($l2, $l33);
__storeI64($l16, $l34);
$t101 = __loadI64($l2 + 8);
$l34 = $t101;
$t102 = __loadI64($l16 + 8);
$l37 = $t102;
__storeI64($l2 + 8, $l37);
__storeI64($l16 + 8, $l34);
$t103 = __loadI32($l2 + 16);
$l13 = $t103;
$t104 = __loadI32($l16 + 16);
$l17 = $t104;
__storeI32($l2 + 16, $l17);
__storeI32($l16 + 16, $l13);
__storeI32($l5 + 744, $l17);
__storeI64($l5 + 736, $l37);
__storeI64($l5 + 728, $l33);
} while (false);
$l10 = __add64($l10, -1);
$l16 = $l2;
continue 1;
}
} while (false);
do {
$t105 = (($l12 & ((int)(($l27 !== 0)))) !== 1);
if ($t105) { break 1; }
__storeI32($l5 + 724, 1667460464);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 724) & 0xFFFFFFFF, 1, 0, ($l5 + 752) & 0xFFFFFFFF);
__storeI32($l5 + 720, 1769172844);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 720) & 0xFFFFFFFF, 1, 1, ($l5 + 752) & 0xFFFFFFFF);
__storeI32($l5 + 716, 1718185569);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 716) & 0xFFFFFFFF, 1, 4, ($l5 + 752) & 0xFFFFFFFF);
__storeI32($l5 + 712, 1718185522);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 712) & 0xFFFFFFFF, 1, 6, ($l5 + 752) & 0xFFFFFFFF);
__storeI32($l5 + 708, 1718185523);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 708) & 0xFFFFFFFF, 1, 7, ($l5 + 752) & 0xFFFFFFFF);
__storeI32($l5 + 704, 1835361385);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 704) & 0xFFFFFFFF, 1, 3, ($l5 + 752) & 0xFFFFFFFF);
__storeI32($l5 + 700, 1835361330);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 700) & 0xFFFFFFFF, 1, 5, ($l5 + 752) & 0xFFFFFFFF);
__storeI32($l5 + 696, 1768843636);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 696) & 0xFFFFFFFF, 1, 2, ($l5 + 752) & 0xFFFFFFFF);
__storeI64($l5 + 688, 7161124129887512935);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 688) & 0xFFFFFFFF, 2, 0, ($l5 + 752) & 0xFFFFFFFF);
$t106 = (($l3 & 1) === 0);
if ($t106) { break 1; }
__storeI32($l5 + 684, 1818847073);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1937338979, ($l5 + 684) & 0xFFFFFFFF, 1, 0, ($l5 + 752) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t107 = (((($l12 ^ 4294967295) | $l15) & 1) === 0);
if ($t107) { break 1; }
$t108 = ($l40 === 0);
if ($t108) { break 2; }
do {
$t109 = ($l44 === 0);
if ($t109) { break 1; }
F70::run($l50);
} while (false);
F1421::run($l1, $l21, $l20, $l29, $l25, $l26, 0, 0, ($l5 + 752) & 0xFFFFFFFF);
F1421::run($l1, $l21, $l20, $l29, $l25, $l26, 1, 1, ($l5 + 752) & 0xFFFFFFFF);
F1421::run($l1, $l21, $l20, $l29, $l25, $l26, 2, 4, ($l5 + 752) & 0xFFFFFFFF);
F1421::run($l1, $l21, $l20, $l29, $l25, $l26, 3, 3, ($l5 + 752) & 0xFFFFFFFF);
F1421::run($l1, $l21, $l20, $l29, $l25, $l26, 4, 2, ($l5 + 752) & 0xFFFFFFFF);
F1421::run($l1, $l21, $l20, $l29, $l25, $l26, 5, 0, ($l5 + 752) & 0xFFFFFFFF);
$t110 = (($l3 & 1) === 0);
if ($t110) { break 3; }
F1421::run($l1, $l21, $l20, $l29, $l25, $l26, 6, 0, ($l5 + 752) & 0xFFFFFFFF);
break 3;
} while (false);
$t111 = ($l44 === 0);
if ($t111) { break 2; }
F70::run($l50);
break 2;
} while (false);
do {
$t112 = ($l27 === 0);
if ($t112) { break 1; }
__storeI32($l5 + 680, 1667460464);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1751474802, ($l5 + 680) & 0xFFFFFFFF, 1, 0, ($l5 + 752) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$l16 = 12;
$t113 = __loadI64($l5 + 760);
$l34 = $t113;
$l15 = $l50;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t114 = ($l34 !== $l10);
if ($t114) { break 1; }
$l33 = 0;
$l12 = 0;
$t115 = __loadI64($l5 + 760);
$l36 = $t115;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t116 = !__ltu64($l33, $l36);
if ($t116) { break 1; }
$t117 = __loadI32($l5 + 752);
$l16 = $t117;
$l17 = ($l33 & 0xFFFFFFFF);
$l40 = __mul32($l17, 20);
$l13 = ($l16 + $l40) & 0xFFFFFFFF;
$t118 = __loadI328U($l13 + 14);
$t119 = $t118;
if ($t119) { break 3; }
$t120 = __loadI32($l13);
$t121 = ($t120 !== 1604);
if ($t121) { break 3; }
$l37 = __add64($l36, -1);
$l16 = ($l16 + $l12) & 0xFFFFFFFF;
$l10 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = $l10;
$t122 = ($l37 === $l34);
if ($t122) { break 4; }
$l10 = __add64($l34, 1);
$l2 = ($l16 + 34) & 0xFFFFFFFF;
$l15 = ($l16 + 20) & 0xFFFFFFFF;
$l16 = $l15;
$t123 = __loadI328U($l2);
$t124 = $t123;
if ($t124) { continue 1; }
break;
}
$l16 = 0;
do {
$t125 = !__ltu64($l33, $l42);
if ($t125) { break 1; }
$t126 = __loadI328U((($l50 + $l17) & 0xFFFFFFFF));
$l16 = (int)((($t126 & 6) === 2));
} while (false);
$t127 = !__ltu64($l10, $l36);
if ($t127) { break 5; }
$t128 = __loadI32($l15);
$t129 = F1510::run($t128, $l16);
$l10 = $t129;
$t130 = (($l10 & 255) !== 1);
if ($t130) { break 3; }
$l16 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$t131 = F183::run($l1, $l16);
$l2 = $t131;
$t132 = (($l2 & 65535) === 0);
if ($t132) { break 3; }
$t133 = !__ltu64($l33, $l36);
if ($t133) { break 6; }
__storeI3216($l13 + 12, $l2);
$t134 = __loadI32($l5 + 752);
__storeI32((($t134 + $l40) & 0xFFFFFFFF), $l16);
$l52 = 0;
$l15 = 0;
$l16 = 0;
$l38 = 0;
do {
$t135 = __loadI64($l5 + 760);
$l37 = $t135;
$l10 = __add64($l37, -1);
$t136 = ($l10 === 0);
if ($t136) { break 1; }
F138::run(($l5 + 176) & 0xFFFFFFFF, 0, 0, 0, 20, $l10, 0, 199243979);
$t137 = __loadI32($l5 + 176);
$l16 = $t137;
$t138 = __loadI64($l5 + 192);
$l38 = $t138;
} while (false);
do {
$t139 = ($l42 === 0);
if ($t139) { break 1; }
F138::run(($l5 + 152) & 0xFFFFFFFF, 0, 0, 0, 1, $l42, 0, 199243979);
$t140 = __loadI32($l5 + 152);
$l15 = $t140;
$t141 = __loadI64($l5 + 168);
$l52 = $t141;
} while (false);
$l35 = __add64($l34, 2);
$l34 = 0;
$l53 = 0;
$l36 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l34;
$t142 = ($l37 === $l10);
if ($t142) { break 3; }
$l34 = __add64($l10, 1);
$t143 = ($l35 === $l34);
if ($t143) { continue 1; }
$t144 = __loadI32($l5 + 752);
$l13 = ($l10 & 0xFFFFFFFF);
$l2 = ($t144 + (__mul32($l13, 20))) & 0xFFFFFFFF;
$t145 = __loadI64($l2);
__storeI64($l5 + 624, $t145);
$t146 = __loadI64($l2 + 8);
__storeI64($l5 + 632, $t146);
$t147 = __loadI32($l2 + 16);
__storeI32($l5 + 640, $t147);
do {
$t148 = __ltu64($l36, $l38);
if ($t148) { break 1; }
$t149 = ($l36 === -1);
if ($t149) { break 9; }
F68::run(($l5 + 136) & 0xFFFFFFFF, $l16, $l36, $l38, 20, 199243979);
$t150 = __loadI32($l5 + 136);
$l16 = $t150;
$t151 = __loadI64($l5 + 144);
$l38 = $t151;
} while (false);
$l2 = ($l16 + (__mul32((($l36 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$t152 = __loadI32($l5 + 640);
__storeI32($l2 + 16, $t152);
$t153 = __loadI64($l5 + 632);
__storeI64($l2 + 8, $t153);
$t154 = __loadI64($l5 + 624);
__storeI64($l2, $t154);
$l36 = __add64($l36, 1);
$t155 = !__ltu64($l10, $l42);
if ($t155) { continue 1; }
$t156 = __loadI328U((($l50 + $l13) & 0xFFFFFFFF));
$l2 = $t156;
do {
$t157 = __ltu64($l53, $l52);
if ($t157) { break 1; }
$t158 = ($l53 === -1);
if ($t158) { break 10; }
F68::run(($l5 + 120) & 0xFFFFFFFF, $l15, $l53, $l52, 1, 199243979);
$t159 = __loadI32($l5 + 120);
$l15 = $t159;
$t160 = __loadI64($l5 + 128);
$l52 = $t160;
} while (false);
__storeI328((($l15 + (($l53 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l53 = __add64($l53, 1);
continue 1;
}
} while (false);
$t161 = ($l44 === 0);
if ($t161) { break 11; }
F70::run($l50);
break 11;
} while (false);
do {
$t162 = __loadI64($l5 + 768);
$t163 = ($t162 === 0);
if ($t163) { break 1; }
$t164 = __loadI6432U($l5 + 752);
F70::run($t164);
} while (false);
__storeI64($l5 + 768, $l38);
__storeI64($l5 + 760, $l36);
__storeI32($l5 + 756, 0);
__storeI32($l5 + 752, $l16);
do {
$t165 = ($l44 === 0);
if ($t165) { break 1; }
F70::run($l50);
} while (false);
$l42 = $l53;
$l44 = $l52;
$l50 = $l15;
} while (false);
$l12 = ($l12 + 20) & 0xFFFFFFFF;
$l33 = __add64($l33, 1);
continue 1;
}
} while (false);
F41::run(99621989, 918);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(99621989, 964);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(99621989, 974);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t166 = __loadI64($l5 + 760);
$t167 = !__ltu64($l10, $t166);
if ($t167) { break 1; }
do {
$t168 = __loadI32($l5 + 752);
$l12 = ($t168 + $l16) & 0xFFFFFFFF;
$t169 = __loadI328U((($l12 + 6) & 0xFFFFFFFF));
$t170 = ($t169 === 0);
if ($t170) { break 1; }
$t171 = !__ltu64($l10, $l42);
if ($t171) { break 4; }
$l13 = 65152;
do {
$t172 = __loadI32((($l12 + 4294967284) & 0xFFFFFFFF));
$l2 = $t172;
$t173 = ($l2 === 1569);
if ($t173) { break 1; }
$t174 = __loadI328U($l15);
$l13 = $t174;
$l17 = (int)((($l13 & 6) === 2));
$t175 = __loadI328U($l13 + 379596);
$l13 = $t175;
do {
$t176 = ((($l2 + 4294965726) & 0xFFFFFFFF) > 40);
if ($t176) { break 1; }
$t177 = __loadI328U((($l2 + 377982) & 0xFFFFFFFF));
$l40 = $t177;
$t178 = ($l40 === 255);
if ($t178) { break 3; }
$l13 = (($l40 | 65152) + (((__s32((__s8_32($l40 & 255))) < __s32(4294967295))) ? $l13 : $l17)) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t179 = ($l2 === 1746);
if ($t179) { break 1; }
do {
do {
do {
do {
do {
do {
$t180 = ($l2 === 1670);
if ($t180) { break 1; }
$t181 = ($l2 === 1688);
if ($t181) { break 2; }
$t182 = ($l2 === 1705);
if ($t182) { break 3; }
$t183 = ($l2 === 1711);
if ($t183) { break 4; }
$t184 = ($l2 === 1729);
if ($t184) { break 5; }
$t185 = ($l2 === 1740);
if ($t185) { break 6; }
$t186 = ($l2 !== 1662);
if ($t186) { break 9; }
$l13 = ($l13 + 64342) & 0xFFFFFFFF;
break 8;
} while (false);
$l13 = ($l13 + 64378) & 0xFFFFFFFF;
break 7;
} while (false);
$l13 = $l17 | 64394;
break 6;
} while (false);
$l13 = ($l13 + 64398) & 0xFFFFFFFF;
break 5;
} while (false);
$l13 = ($l13 + 64402) & 0xFFFFFFFF;
break 4;
} while (false);
$l13 = ($l13 + 64422) & 0xFFFFFFFF;
break 3;
} while (false);
$l13 = $l13 | 64508;
break 2;
} while (false);
$l13 = $l17 | 64430;
} while (false);
$t187 = ($l13 === $l2);
if ($t187) { break 1; }
$t188 = F183::run($l1, $l13);
$l2 = $t188;
$t189 = (($l2 & 65535) === 0);
if ($t189) { break 1; }
__storeI3216($l12, $l2);
} while (false);
$l10 = __add64($l10, 1);
$l16 = ($l16 + 20) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(99621989, 802);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t190 = __loadI64($l5 + 760);
$l34 = $t190;
$t191 = __loadI32($l5 + 752);
$l2 = $t191;
do {
$t192 = (($l51 & 1) === 0);
if ($t192) { break 1; }
$l15 = ($l2 + 4294967276) & 0xFFFFFFFF;
$l33 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l15 + (__mul32((($l10 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t193 = ($l34 === $l10);
if ($t193) { break 2; }
$l10 = __add64($l10, 1);
$l16 = ($l16 + 20) & 0xFFFFFFFF;
$t194 = __loadI32($l16);
$t195 = ($t194 === 8204);
if ($t195) { continue 1; }
break;
}
$t196 = __loadI64($l16);
$l37 = $t196;
$t197 = __loadI64($l16 + 8);
$l36 = $t197;
$l12 = ($l2 + (__mul32((($l33 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$t198 = __loadI32($l16 + 16);
__storeI32($l12 + 16, $t198);
__storeI64($l12 + 8, $l36);
__storeI64($l12, $l37);
$l33 = __add64($l33, 1);
continue 2;
} while (false);
break;
}
$t199 = ($l2 === 0);
if ($t199) { break 1; }
$t200 = !__ltu64($l33, $l34);
if ($t200) { break 1; }
__storeI64($l5 + 760, $l33);
$l34 = $l33;
} while (false);
F187::run($l1, $l21, $l20, $l25, $l26, $l2, $l34);
do {
$t201 = (($l4 & 1) === 0);
if ($t201) { break 1; }
$t202 = __loadI32($l1 + 280);
$t203 = __loadI64($l1 + 288);
$l10 = $t203;
$t204 = __loadI3216U($l1 + 692);
F1715::run($l1, $l21, $l20, $l25, $l26, (($l10 === 0)) ? 437376 : $t202, $l10, $t204, $l2, $l34);
$l10 = __add64(((__ltu64(1, $l34)) ? $l34 : 1), -1);
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t205 = ($l10 === 0);
if ($t205) { break 2; }
do {
$t206 = __loadI32($l5 + 752);
$l2 = ($t206 + $l16) & 0xFFFFFFFF;
$t207 = __loadI328U((($l2 + 34) & 0xFFFFFFFF));
$t208 = ($t207 !== 1);
if ($t208) { break 1; }
$t209 = __loadI328U((($l2 + 36) & 0xFFFFFFFF));
$t210 = $t209;
if ($t210) { break 1; }
$t211 = __loadI32($l2);
$t212 = ($t211 !== 1617);
if ($t212) { break 1; }
$l54 = 210.0;
do {
do {
$t213 = __loadI32((($l2 + 20) & 0xFFFFFFFF));
$l12 = $t213;
$l15 = ($l12 + 4294965685) & 0xFFFFFFFF;
$t214 = ($l15 <= 5);
if ($t214) { break 1; }
$t215 = ($l12 === 1648);
if ($t215) { break 2; }
break 3;
} while (false);
$t216 = ((1 << ($l15 & 31)) & 0xFFFFFFFF) & 27;
if ($t216) { break 1; }
$l54 = -90.0;
} while (false);
__storeF32((($l2 + 28) & 0xFFFFFFFF), $l54);
} while (false);
$l10 = __add64($l10, -1);
$l16 = ($l16 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t217 = __loadI64($l5 + 760);
$l34 = $t217;
} while (false);
$l40 = 0;
$l37 = 0;
$l36 = 0;
$l42 = 0;
$l44 = 0;
$l50 = 0;
do {
$t218 = ($l34 === 0);
if ($t218) { break 1; }
F138::run(($l5 + 96) & 0xFFFFFFFF, 0, 0, 0, 8, $l34, 0, 199243979);
$t219 = __loadI64($l5 + 112);
$l44 = $t219;
$t220 = __loadI32($l5 + 96);
$l50 = $t220;
F138::run(($l5 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l34, 0, 199243979);
$t221 = __loadI32($l5 + 72);
$l40 = $t221;
$t222 = __loadI64($l5 + 88);
$l42 = $t222;
$l36 = $l34;
} while (false);
$l35 = -1;
$l33 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t223 = __ltu64($l37, $l36);
if ($t223) { break 1; }
$l37 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t224 = ($l37 === 0);
if ($t224) { break 4; }
$t225 = !__ltu64($l35, $l33);
if ($t225) { break 6; }
$l37 = __add64($l37, -1);
$l16 = ((($l37 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t226 = __loadI64((($l50 + $l16) & 0xFFFFFFFF));
$l10 = $t226;
$t227 = __loadI64((($l40 + $l16) & 0xFFFFFFFF));
$l34 = $t227;
$l34 = (__ltu64($l34, $l10)) ? $l10 : $l34;
$l13 = __mul32((($l18 & 0xFFFFFFFF)), 20);
$l17 = __mul32((($l10 & 0xFFFFFFFF)), 20);
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t228 = ($l34 === $l10);
if ($t228) { continue 2; }
$t229 = __loadI64($l5 + 760);
$t230 = !__ltu64($l10, $t229);
if ($t230) { break 8; }
$t231 = __loadI32($l5 + 752);
$l16 = ((($t231 + $l17) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t232 = __loadI64($l16);
__storeI64($l5 + 656, $t232);
$t233 = __loadI64($l16 + 8);
__storeI64($l5 + 664, $t233);
$t234 = __loadI3216U($l16 + 16);
__storeI3216($l5 + 672, $t234);
$t235 = __loadI328U((($l16 + 18) & 0xFFFFFFFF));
$l15 = $t235;
$t236 = __loadI328U((($l16 + 19) & 0xFFFFFFFF));
$l12 = $t236;
do {
$t237 = __ltu64($l18, $l19);
if ($t237) { break 1; }
$t238 = ($l18 === -1);
if ($t238) { break 10; }
F68::run(($l5 + 56) & 0xFFFFFFFF, $l6, $l18, $l19, 20, 199243979);
$t239 = __loadI32($l5 + 56);
$l6 = $t239;
$t240 = __loadI64($l5 + 64);
$l19 = $t240;
} while (false);
$l16 = ((($l6 + $l13) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t241 = __loadI3216U($l5 + 672);
__storeI3216($l16 + 16, $t241);
$t242 = __loadI64($l5 + 664);
__storeI64($l16 + 8, $t242);
$t243 = __loadI64($l5 + 656);
__storeI64($l16, $t243);
__storeI328((($l16 + 19) & 0xFFFFFFFF), $l12);
__storeI328((($l16 + 18) & 0xFFFFFFFF), $l15 | 4294967168);
$l10 = __add64($l10, 1);
$l2 = ($l2 + 20) & 0xFFFFFFFF;
$l18 = __add64($l18, 1);
continue 1;
}
break;
}
} while (false);
$l34 = __add64($l36, -1);
$t244 = __loadI32($l5 + 752);
$l16 = ((($t244 + (__mul32((($l37 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 34) & 0xFFFFFFFF;
$l10 = $l37;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t245 = ($l34 !== $l10);
if ($t245) { break 1; }
$l10 = $l36;
break 3;
} while (false);
$l10 = __add64($l10, 1);
$t246 = __loadI328U($l16);
$l2 = $t246;
$l16 = ($l16 + 20) & 0xFFFFFFFF;
$t247 = $l2;
if ($t247) { continue 1; }
break;
}
} while (false);
do {
$t248 = __ltu64($l33, $l44);
if ($t248) { break 1; }
$t249 = ($l33 === -1);
if ($t249) { break 4; }
F68::run(($l5 + 40) & 0xFFFFFFFF, $l50, $l33, $l44, 8, 199243979);
$t250 = __loadI32($l5 + 40);
$l50 = $t250;
$t251 = __loadI64($l5 + 48);
$l44 = $t251;
} while (false);
$l16 = ((($l33 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
__storeI64((($l50 + $l16) & 0xFFFFFFFF), $l37);
do {
$t252 = __ltu64($l33, $l42);
if ($t252) { break 1; }
F68::run(($l5 + 24) & 0xFFFFFFFF, $l40, $l33, $l42, 8, 199243979);
$t253 = __loadI32($l5 + 24);
$l40 = $t253;
$t254 = __loadI64($l5 + 32);
$l42 = $t254;
} while (false);
$l33 = __add64($l33, 1);
__storeI64((($l40 + $l16) & 0xFFFFFFFF), $l10);
$l35 = __add64($l35, 1);
$t255 = __loadI64($l5 + 760);
$l36 = $t255;
$l37 = $l10;
continue 1;
}
} while (false);
do {
$t256 = ($l42 === 0);
if ($t256) { break 1; }
F70::run($l40);
} while (false);
do {
$t257 = ($l44 === 0);
if ($t257) { break 1; }
F70::run($l50);
} while (false);
$t258 = __loadI64($l5 + 768);
$t259 = ($t258 === 0);
if ($t259) { continue 27; }
break 25;
} while (false);
F44::run(99621989, 1171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(99621989, 1213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 1;
break 2;
} while (false);
$l12 = 1;
} while (false);
$l10 = __add64($l37, 1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t260 = F186::run($l16);
$t261 = $t260 & 1;
if ($t261) { continue 1; }
break;
}
$l13 = $l16;
do {
$t262 = F184::run($l16);
$l2 = $t262;
$t263 = $l2 & 1;
if ($t263) { break 1; }
$t264 = F1487::run($l16);
$l13 = $t264;
} while (false);
$t265 = F183::run($l1, $l13);
$l13 = $t265;
do {
$t266 = ($l24 === 0);
if ($t266) { break 1; }
$t267 = (($l13 & 65535) === 0);
if ($t267) { break 1; }
$t268 = F1505::run($l1, $l21, $l20, $l25, $l26, $l13);
$l49 = (int)((($t268 & 65535) === 3));
break 2;
} while (false);
$l49 = $l2;
} while (false);
$t269 = !__ltu64($l37, $l34);
if ($t269) { break 2; }
$t270 = __loadI328U((($l39 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t270;
$l17 = 0;
do {
$t271 = $l2 & 1;
if ($t271) { break 1; }
$t272 = F1714::run($l16);
$l17 = ($t272 & 255) ? (($l41 + 1) & 0xFFFFFFFF) : 0;
} while (false);
$l49 = $l49 & 1;
$l48 = (int)(($l16 === 32));
$t273 = __loadI32($l5 + 752);
$l2 = $t273;
do {
$t274 = __ltu64($l36, $l35);
if ($t274) { break 1; }
F68::run(($l5 + 216) & 0xFFFFFFFF, $l2, $l36, $l35, 20, 199243979);
__storeI64($l5 + 752, 0);
$t275 = __loadI32($l5 + 216);
$l2 = $t275;
__storeI32($l5 + 752, $l2);
$t276 = __loadI64($l5 + 224);
$l35 = $t276;
__storeI64($l5 + 768, $l35);
} while (false);
$l2 = ($l2 + (__mul32((($l36 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI328($l2 + 18, $l17);
__storeI3216($l2 + 16, 0);
__storeI328($l2 + 15, $l48);
__storeI328($l2 + 14, $l49);
__storeI3216($l2 + 12, $l13);
__storeI64($l2 + 4, 0);
__storeI32($l2, $l16);
$l36 = __add64($l36, 1);
__storeI64($l5 + 760, $l36);
$t277 = $l40;
if ($t277) { continue 1; }
break;
}
do {
$t278 = __ltu64($l42, $l44);
if ($t278) { break 1; }
$t279 = ($l42 === -1);
if ($t279) { break 4; }
F68::run(($l5 + 200) & 0xFFFFFFFF, $l50, $l42, $l44, 1, 199243979);
$t280 = __loadI32($l5 + 200);
$l50 = $t280;
$t281 = __loadI64($l5 + 208);
$l44 = $t281;
} while (false);
__storeI328((($l50 + (($l42 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l41);
$l42 = __add64($l42, 1);
continue 2;
} while (false);
break;
}
F41::run(99621989, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(99621989, 426);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t282 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ($t282 === 0) { break 5; } elseif ($t282 === 1) { break 3; } elseif ($t282 === 2) { break 4; } elseif ($t282 === 3) { break 1; } else { break 4; }
} while (false);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l10 = __add64($l10, -1);
continue 1;
}
} while (false);
$l2 = $l17 & 1;
$t283 = __loadI328U((($l41 + $l16) & 0xFFFFFFFF));
__storeI328((($l39 + $l16) & 0xFFFFFFFF), ($t283) ? (($l2) ? 2 : 3) : $l2);
break 3;
} while (false);
$l17 = (int)(($l15 === 3));
$l37 = $l10;
continue 3;
} while (false);
$t284 = __loadI328U((($l41 + $l16) & 0xFFFFFFFF));
__storeI328((($l39 + $l16) & 0xFFFFFFFF), ($t284) ? 3 : 0);
} while (false);
$l17 = 1;
$l37 = $l10;
continue 1;
}
} while (false);
F41::run(99621989, 1228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t285 = $l2 & 1;
if ($t285) { break 1; }
$l37 = 0;
$l10 = 0;
break 2;
} while (false);
$l35 = __add64($l10, -1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t286 = !__ltu64($l33, $l10);
if ($t286) { break 1; }
$t287 = !__ltu64($l33, $l14);
if ($t287) { break 2; }
do {
do {
$l2 = ((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t288 = __loadI32((($l9 + $l2) & 0xFFFFFFFF));
$l16 = $t288;
$t289 = ((($l16 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t289) { break 1; }
$t290 = (($l16 & 4294967288) !== 2392);
if ($t290) { break 2; }
} while (false);
$l37 = __add64($l33, 1);
$t291 = !__ltu64($l37, $l10);
if ($t291) { break 6; }
$l55 = $l33;
$t292 = __ltu64($l37, $l14);
if ($t292) { break 5; }
F41::run(99621989, 1288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t293 = (($l16 & 4294967168) !== 2304);
if ($t293) { break 1; }
$l16 = ($l23 + $l2) & 0xFFFFFFFF;
$l34 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t294 = ($l35 !== $l34);
if ($t294) { break 1; }
$l34 = $l10;
break 3;
} while (false);
$t295 = ($l11 === $l34);
if ($t295) { break 6; }
$l34 = __add64($l34, 1);
$t296 = __loadI32($l16);
$l2 = $t296;
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$t297 = F1716::run($l2);
$t298 = $t297 & 1;
if ($t298) { continue 1; }
break;
}
} while (false);
F182::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, $l9, $l14, $l33, $l34, ($l5 + 752) & 0xFFFFFFFF);
$l33 = $l34;
continue 8;
} while (false);
do {
$t299 = F186::run($l16);
$t300 = $t299 & 1;
if ($t300) { break 1; }
$l15 = (int)(($l16 === 32));
$t301 = F183::run($l1, $l16);
$l12 = $t301;
$t302 = F184::run($l16);
$l13 = $t302 & 1;
$t303 = __loadI32($l5 + 752);
$l2 = $t303;
do {
$t304 = __loadI64($l5 + 760);
$l34 = $t304;
$t305 = __loadI64($l5 + 768);
$l37 = $t305;
$t306 = __ltu64($l34, $l37);
if ($t306) { break 1; }
F68::run(($l5 + 256) & 0xFFFFFFFF, $l2, $l34, $l37, 20, 199243979);
__storeI64($l5 + 752, 0);
$t307 = __loadI32($l5 + 256);
$l2 = $t307;
__storeI32($l5 + 752, $l2);
$t308 = __loadI64($l5 + 264);
__storeI64($l5 + 768, $t308);
} while (false);
$l2 = ($l2 + (__mul32((($l34 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI328($l2 + 18, 0);
__storeI3216($l2 + 16, 0);
__storeI328($l2 + 15, $l15);
__storeI328($l2 + 14, $l13);
__storeI3216($l2 + 12, $l12);
__storeI64($l2 + 4, 0);
__storeI32($l2, $l16);
__storeI64($l5 + 760, __add64($l34, 1));
} while (false);
$l33 = __add64($l33, 1);
continue 7;
} while (false);
$t309 = __loadI64($l5 + 760);
$l37 = $t309;
break 8;
} while (false);
F41::run(99621989, 1269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 0;
break 2;
} while (false);
$l16 = 1;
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
$t310 = $l16;
if ($t310 === 0) { break 1; } elseif ($t310 === 1) { break 2; } else { break 2; }
} while (false);
$t311 = __loadI32((($l9 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l37 = (($t311 === 2364)) ? (__add64($l55, 2)) : $l37;
break 2;
} while (false);
$t312 = !__ltu64($l37, $l10);
if ($t312) { break 8; }
$t313 = !__ltu64($l37, $l14);
if ($t313) { break 3; }
$t314 = __loadI32((($l9 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t315 = ($t314 !== 2381);
if ($t315) { break 8; }
$l34 = __add64($l37, 1);
$l55 = $l34;
do {
$t316 = !__ltu64($l34, $l10);
if ($t316) { break 1; }
$t317 = !__ltu64($l34, $l14);
if ($t317) { break 5; }
do {
$t318 = __loadI32((($l9 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t318;
$t319 = ($l16 !== 8204);
if ($t319) { break 1; }
$l55 = __add64($l37, 2);
break 2;
} while (false);
$l55 = (($l16 === 8205)) ? (__add64($l37, 2)) : $l34;
} while (false);
$t320 = !__ltu64($l55, $l10);
if ($t320) { break 9; }
$t321 = !__ltu64($l55, $l14);
if ($t321) { break 5; }
do {
$t322 = __loadI32((($l9 + (((($l55 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t322;
$t323 = ((($l16 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t323) { break 1; }
$t324 = (($l16 & 4294967288) !== 2392);
if ($t324) { break 10; }
} while (false);
$l37 = __add64($l55, 1);
$t325 = __ltu64($l37, $l10);
if ($t325) { break 2; }
} while (false);
$l16 = 1;
continue 6;
} while (false);
$t326 = __ltu64($l37, $l14);
if ($t326) { break 4; }
F41::run(99621989, 1361);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1323);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1345);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 0;
continue 1;
}
} while (false);
$l34 = $l37;
} while (false);
$l36 = (__ltu64($l14, $l34)) ? $l34 : $l14;
$l37 = (__ltu64($l10, $l34)) ? $l34 : $l10;
$l16 = ($l9 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t327 = ($l37 === $l34);
if ($t327) { break 1; }
$t328 = ($l36 === $l34);
if ($t328) { break 2; }
$t329 = __loadI32($l16);
$t330 = F1716::run($t329);
$t331 = $t330 & 1;
if ($t331) { break 3; }
$l37 = $l34;
} while (false);
F182::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, $l9, $l14, $l33, $l37, ($l5 + 752) & 0xFFFFFFFF);
$l33 = $l37;
continue 4;
} while (false);
F41::run(99621989, 1390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l34 = __add64($l34, 1);
continue 1;
}
break;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l9 + (((((__add64($l33, $l10)) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t332 = !__ltu64($l10, $l34);
if ($t332) { break 2; }
$l36 = __add64($l33, $l10);
$t333 = !__ltu64($l36, $l14);
if ($t333) { break 6; }
do {
$t334 = __loadI32($l16);
$l2 = $t334;
$t335 = F186::run($l2);
$t336 = (($t335 & 1) === 0);
if ($t336) { break 1; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 2;
} while (false);
break;
}
$l42 = 1;
$t337 = F184::run($l2);
$l16 = $t337;
$t338 = F183::run($l1, $l2);
$l12 = $t338;
do {
do {
do {
$t339 = (($l3 & 1) === 0);
if ($t339) { break 1; }
$t340 = ($l15 | $l16) & 1;
if ($t340) { break 1; }
$t341 = !__ltu64((__add64($l10, 1)), $l34);
if ($t341) { break 1; }
$l36 = __add64($l36, 1);
$t342 = !__ltu64($l36, $l14);
if ($t342) { break 10; }
$t343 = __loadI32((($l9 + (((($l36 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t343;
$t344 = F184::run($l40);
$t345 = (($t344 & 1) === 0);
if ($t345) { break 2; }
} while (false);
$l17 = $l2;
break 2;
} while (false);
$t346 = F183::run($l1, $l40);
$l17 = $t346;
$t347 = __loadI32($l1 + 256);
$t348 = __loadI64($l1 + 264);
$l36 = $t348;
F928::run(($l5 + 304) & 0xFFFFFFFF, (($l36 === 0)) ? 437376 : $t347, $l36, (($l12 << (16 & 31)) & 0xFFFFFFFF) | ($l17 & 65535));
$l42 = 1;
$l17 = $l2;
$t349 = __loadI64($l5 + 304);
$t350 = (($t349 & 255) !== 1);
if ($t350) { break 1; }
$t351 = __loadI64($l5 + 312);
$l12 = ($t351 & 0xFFFFFFFF);
$l42 = 2;
$t352 = F1292::run($l2, $l40);
$l17 = $t352;
} while (false);
$l40 = $l16 & 1;
do {
$t353 = __ltu64($l37, $l35);
if ($t353) { break 1; }
F68::run(($l5 + 288) & 0xFFFFFFFF, $l13, $l37, $l35, 20, 199243979);
__storeI64($l5 + 752, 0);
$t354 = __loadI32($l5 + 288);
$l13 = $t354;
__storeI32($l5 + 752, $l13);
$t355 = __loadI64($l5 + 296);
$l35 = $t355;
__storeI64($l5 + 768, $l35);
} while (false);
$l16 = ($l13 + (__mul32((($l37 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI328($l16 + 18, 0);
__storeI3216($l16 + 16, 0);
__storeI328($l16 + 15, (int)(($l2 === 32)));
__storeI328($l16 + 14, $l40);
__storeI3216($l16 + 12, $l12);
__storeI64($l16 + 4, 0);
__storeI32($l16, $l17);
$l37 = __add64($l37, 1);
__storeI64($l5 + 760, $l37);
$l10 = __add64($l42, $l10);
continue 2;
} while (false);
break;
}
$t356 = (($l15 & 1) === 0);
if ($t356) { break 1; }
$l34 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t357 = !__ltu64($l34, $l37);
if ($t357) { break 2; }
$l33 = 1;
do {
$l12 = __mul32((($l34 & 0xFFFFFFFF)), 20);
$l16 = ($l13 + $l12) & 0xFFFFFFFF;
$t358 = __loadI32($l16);
$t359 = ($t358 !== 3635);
if ($t359) { break 1; }
$l10 = __add64($l34, 1);
$l16 = ($l16 + 4294967276) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t360 = ($l10 !== 1);
if ($t360) { break 1; }
$l10 = 0;
break 3;
} while (false);
$l10 = __add64($l10, -1);
$t361 = __loadI32($l16);
$l2 = $t361;
$l16 = ($l16 + 4294967276) & 0xFFFFFFFF;
$t362 = ((($l2 + 4294963641) & 0xFFFFFFFF) < 6);
if ($t362) { continue 1; }
break;
}
$t363 = !__ltu64($l10, $l34);
if ($t363) { break 2; }
} while (false);
$t364 = F183::run($l1, 3661);
$l15 = $t364;
$t365 = F183::run($l1, 3634);
$l17 = $t365;
$t366 = (($l15 & 65535) === 0);
if ($t366) { break 1; }
$t367 = (($l17 & 65535) === 0);
if ($t367) { break 1; }
$l16 = 0;
$l33 = 0;
F138::run(($l5 + 400) & 0xFFFFFFFF, 0, 0, 0, 20, __add64($l37, 1), 0, 199243979);
$t368 = __loadI32($l5 + 400);
$l13 = $t368;
$t369 = __loadI64($l5 + 416);
$l36 = $t369;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t370 = ($l10 === $l33);
if ($t370) { break 2; }
$t371 = __loadI64($l5 + 760);
$t372 = !__ltu64($l33, $t371);
if ($t372) { break 11; }
$t373 = __loadI32($l5 + 752);
$l2 = ($t373 + $l16) & 0xFFFFFFFF;
$t374 = __loadI64($l2);
__storeI64($l5 + 600, $t374);
$t375 = __loadI64($l2 + 8);
__storeI64($l5 + 608, $t375);
$t376 = __loadI32($l2 + 16);
__storeI32($l5 + 616, $t376);
do {
$t377 = __ltu64($l33, $l36);
if ($t377) { break 1; }
F68::run(($l5 + 384) & 0xFFFFFFFF, $l13, $l33, $l36, 20, 199243979);
$t378 = __loadI32($l5 + 384);
$l13 = $t378;
$t379 = __loadI64($l5 + 392);
$l36 = $t379;
} while (false);
$l2 = ($l13 + $l16) & 0xFFFFFFFF;
$t380 = __loadI32($l5 + 616);
__storeI32($l2 + 16, $t380);
$t381 = __loadI64($l5 + 608);
__storeI64($l2 + 8, $t381);
$t382 = __loadI64($l5 + 600);
__storeI64($l2, $t382);
$l33 = __add64($l33, 1);
$l16 = ($l16 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t383 = __ltu64($l10, $l36);
if ($t383) { break 1; }
F68::run(($l5 + 368) & 0xFFFFFFFF, $l13, $l10, $l36, 20, 199243979);
$t384 = __loadI32($l5 + 368);
$l13 = $t384;
$t385 = __loadI64($l5 + 376);
$l36 = $t385;
} while (false);
$l16 = __mul32((($l10 & 0xFFFFFFFF)), 20);
$l2 = ($l13 + $l16) & 0xFFFFFFFF;
__storeI32($l2 + 15, 0);
__storeI328($l2 + 14, 1);
__storeI3216($l2 + 12, $l15);
__storeI32($l2 + 8, 0);
__storeI64($l2, 3635);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = __add64($l10, 1);
$t386 = !__ltu64($l10, $l34);
if ($t386) { break 2; }
$t387 = __loadI64($l5 + 760);
$t388 = !__ltu64($l10, $t387);
if ($t388) { break 12; }
$t389 = __loadI32($l5 + 752);
$l2 = ($t389 + $l16) & 0xFFFFFFFF;
$t390 = __loadI64($l2);
__storeI64($l5 + 576, $t390);
$t391 = __loadI64($l2 + 8);
__storeI64($l5 + 584, $t391);
$t392 = __loadI32($l2 + 16);
__storeI32($l5 + 592, $t392);
do {
$t393 = __ltu64($l33, $l36);
if ($t393) { break 1; }
F68::run(($l5 + 320) & 0xFFFFFFFF, $l13, $l33, $l36, 20, 199243979);
$t394 = __loadI32($l5 + 320);
$l13 = $t394;
$t395 = __loadI64($l5 + 328);
$l36 = $t395;
} while (false);
$l2 = ($l13 + $l16) & 0xFFFFFFFF;
$t396 = __loadI32($l5 + 592);
__storeI32((($l2 + 36) & 0xFFFFFFFF), $t396);
$t397 = __loadI64($l5 + 584);
__storeI64((($l2 + 28) & 0xFFFFFFFF), $t397);
$t398 = __loadI64($l5 + 576);
__storeI64((($l2 + 20) & 0xFFFFFFFF), $t398);
$l16 = ($l16 + 20) & 0xFFFFFFFF;
$l10 = $l33;
continue 1;
}
} while (false);
do {
$t399 = __ltu64($l33, $l36);
if ($t399) { break 1; }
$t400 = ($l33 === -1);
if ($t400) { break 12; }
F68::run(($l5 + 352) & 0xFFFFFFFF, $l13, $l33, $l36, 20, 199243979);
$t401 = __loadI32($l5 + 352);
$l13 = $t401;
$t402 = __loadI64($l5 + 360);
$l36 = $t402;
} while (false);
$l2 = 20;
$l15 = ($l13 + (__mul32((($l33 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI32($l15 + 14, 0);
__storeI3216($l15 + 12, $l17);
__storeI32($l15 + 8, 0);
__storeI64($l15, 57344);
__storeI328($l15 + 18, 0);
$l33 = 1;
$t403 = __loadI64($l5 + 760);
$l35 = $t403;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l37 = __add64((__add64($l10, $l33)), 1);
$t404 = !__ltu64((__add64($l34, $l33)), $l35);
if ($t404) { break 2; }
$t405 = __loadI32($l5 + 752);
$l15 = ((($t405 + $l12) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t406 = __loadI64($l15);
__storeI64($l5 + 552, $t406);
$t407 = __loadI64($l15 + 8);
__storeI64($l5 + 560, $t407);
$t408 = __loadI32($l15 + 16);
__storeI32($l5 + 568, $t408);
do {
$t409 = __ltu64($l37, $l36);
if ($t409) { break 1; }
F68::run(($l5 + 336) & 0xFFFFFFFF, $l13, $l37, $l36, 20, 199243979);
$t410 = __loadI32($l5 + 336);
$l13 = $t410;
$t411 = __loadI64($l5 + 344);
$l36 = $t411;
} while (false);
$l15 = ((($l13 + $l16) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t412 = __loadI32($l5 + 568);
__storeI32((($l15 + 36) & 0xFFFFFFFF), $t412);
$t413 = __loadI64($l5 + 560);
__storeI64((($l15 + 28) & 0xFFFFFFFF), $t413);
$t414 = __loadI64($l5 + 552);
__storeI64((($l15 + 20) & 0xFFFFFFFF), $t414);
$l33 = __add64($l33, 1);
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t415 = __loadI64($l5 + 768);
$t416 = ($t415 === 0);
if ($t416) { break 1; }
$t417 = __loadI6432U($l5 + 752);
F70::run($t417);
} while (false);
__storeI64($l5 + 768, $l36);
__storeI64($l5 + 760, $l37);
__storeI32($l5 + 756, 0);
__storeI32($l5 + 752, $l13);
$l33 = 2;
} while (false);
$l34 = __add64($l34, $l33);
continue 1;
}
} while (false);
$t418 = ($l27 === 0);
if ($t418) { break 1; }
__storeI64($l5 + 648, 7811888696627785072);
F185::run($l1, $l21, $l20, $l28, $l29, $l25, $l26, 1952997737, ($l5 + 648) & 0xFFFFFFFF, 2, 0, ($l5 + 752) & 0xFFFFFFFF);
$t419 = __loadI32($l5 + 752);
$t420 = __loadI64($l5 + 760);
$l37 = $t420;
F187::run($l1, $l21, $l20, $l25, $l26, $t419, $l37);
} while (false);
do {
$t421 = (($l4 & 1) === 0);
if ($t421) { break 1; }
$t422 = __loadI32($l1 + 280);
$t423 = __loadI64($l1 + 288);
$l10 = $t423;
$t424 = __loadI3216U($l1 + 692);
$t425 = __loadI32($l5 + 752);
F1715::run($l1, $l21, $l20, $l25, $l26, (($l10 === 0)) ? 437376 : $t422, $l10, $t424, $t425, $l37);
} while (false);
$l15 = __mul32((($l18 & 0xFFFFFFFF)), 20);
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t426 = ($l37 === 0);
if ($t426) { break 2; }
$t427 = __loadI32($l5 + 752);
$l2 = ($t427 + $l16) & 0xFFFFFFFF;
$t428 = __loadI64($l2);
__storeI64($l5 + 528, $t428);
$t429 = __loadI64($l2 + 8);
__storeI64($l5 + 536, $t429);
$t430 = __loadI32($l2 + 16);
__storeI32($l5 + 544, $t430);
do {
$t431 = __ltu64($l18, $l19);
if ($t431) { break 1; }
$t432 = ($l18 === -1);
if ($t432) { break 11; }
F68::run(($l5 + 272) & 0xFFFFFFFF, $l6, $l18, $l19, 20, 199243979);
$t433 = __loadI32($l5 + 272);
$l6 = $t433;
$t434 = __loadI64($l5 + 280);
$l19 = $t434;
} while (false);
$l2 = ((($l6 + $l15) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF;
$t435 = __loadI32($l5 + 544);
__storeI32($l2 + 16, $t435);
$t436 = __loadI64($l5 + 536);
__storeI64($l2 + 8, $t436);
$t437 = __loadI64($l5 + 528);
__storeI64($l2, $t437);
$l37 = __add64($l37, -1);
$l16 = ($l16 + 20) & 0xFFFFFFFF;
$l18 = __add64($l18, 1);
continue 1;
}
} while (false);
$t438 = __loadI64($l5 + 768);
$t439 = ($t438 === 0);
if ($t439) { continue 3; }
} while (false);
$t440 = __loadI6432U($l5 + 752);
F70::run($t440);
continue 2;
} while (false);
break;
}
F41::run(99621989, 1509);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1714);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(99621989, 1734);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(99621989, 1737);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(99621989, 1834);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l9);
} while (false);
__storeI64($l0 + 16, $l19);
__storeI64($l0 + 8, $l18);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 816) & 0xFFFFFFFF;
return;
} while (false);
$l12 = 0;
} while (false);
$l14 = __add64($l14, 1);
$l11 = __add64($l11, 1);
continue 1;
}
}
}
