<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1093 {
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
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __ltu64(32, $l3);
if ($t0) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 263584);
break 2;
} while (false);
do {
do {
$t1 = __loadI328U($l2);
$t2 = ($t1 !== 137);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 !== 80);
if ($t4) { break 1; }
$t5 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t6 = ($t5 !== 78);
if ($t6) { break 1; }
$t7 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t8 = ($t7 !== 71);
if ($t8) { break 1; }
$t9 = __loadI328U((($l2 + 4) & 0xFFFFFFFF));
$t10 = ($t9 !== 13);
if ($t10) { break 1; }
$t11 = __loadI328U((($l2 + 5) & 0xFFFFFFFF));
$t12 = ($t11 !== 10);
if ($t12) { break 1; }
$t13 = __loadI328U((($l2 + 6) & 0xFFFFFFFF));
$t14 = ($t13 !== 26);
if ($t14) { break 1; }
$t15 = __loadI328U((($l2 + 7) & 0xFFFFFFFF));
$t16 = ($t15 === 10);
if ($t16) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 21);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270317);
break 2;
} while (false);
$l6 = ($l0 + 56) & 0xFFFFFFFF;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = 0;
__storeI64($l5 + 312, 0);
__storeI64($l5 + 304, 0);
__storeI64($l5 + 296, 0);
__storeI64($l5 + 288, 0);
$l9 = ($l2 + 8) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 8;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l17;
$l26 = $l16;
do {
do {
$l27 = __add64($l13, 12);
$t17 = __ltu64($l3, $l27);
if ($t17) { break 1; }
do {
$l28 = __add64($l13, 8);
$t18 = F1868::run($l2, $l3, $l13);
$l29 = $t18;
$l30 = $l29;
$l31 = __add64($l28, $l30);
$l32 = __add64($l31, 4);
$t19 = !__ltu64($l3, $l32);
if ($t19) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t20 = ($l11 === 0);
if ($t20) { break 1; }
F70::run($l10);
} while (false);
do {
$t21 = ($l14 === 0);
if ($t21) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 19);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268516);
break 5;
} while (false);
$l33 = __add64($l13, 4);
$l34 = ($l2 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t22 = __loadI328U($l34 + 3);
$l35 = $t22;
$t23 = __loadI328U($l34 + 2);
$l36 = $t23;
$t24 = __loadI328U($l34 + 1);
$l37 = $t24;
do {
$t25 = __loadI328U($l34);
$l38 = $t25;
$t26 = $l38 & 32;
if ($t26) { break 1; }
$l39 = __sub64($l31, $l33);
$l16 = 4294967295;
$l33 = 0;
$t27 = F1868::run($l2, $l3, $l31);
$l40 = $t27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t28 = ($l33 === $l39);
if ($t28) { break 1; }
$t29 = __loadI328U((($l34 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $l16 ^ $t29;
$l31 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l31 === 0);
if ($t30) { break 3; }
$l17 = $l16 >> (1 & 31);
$l16 = ($l16 & 1) ? ($l17 ^ 3988292384) : $l17;
$l31 = __add64($l31, -1);
continue 1;
}
} while (false);
$t31 = (($l16 ^ $l40) === 4294967295);
if ($t31) { break 3; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t32 = ($l11 === 0);
if ($t32) { break 1; }
F70::run($l10);
} while (false);
do {
$t33 = ($l14 === 0);
if ($t33) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 21);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 273823);
break 7;
} while (false);
$l33 = __add64($l33, 1);
continue 1;
}
} while (false);
$l40 = ($l13 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l34 = $l38 & 255;
$t34 = ($l34 !== 73);
if ($t34) { break 1; }
$t35 = (($l37 & 255) + 4294967228) & 0xFFFFFFFF;
if ($t35 === 0) { break 7; } elseif ($t35 === 1) { break 9; } elseif ($t35 === 2) { break 9; } elseif ($t35 === 3) { break 9; } elseif ($t35 === 4) { break 2; } else { break 9; }
} while (false);
do {
$t36 = ($l34 + 4294967181) & 0xFFFFFFFF;
if ($t36 === 0) { break 5; } elseif ($t36 === 1) { break 4; } else { break 1; }
} while (false);
$t37 = ($l34 === 80);
if ($t37) { break 2; }
$t38 = ($l34 !== 103);
if ($t38) { break 5; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t39 = ($l29 < 4);
if ($t39) { continue 11; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t40 = (($l37 & 255) !== 65);
if ($t40) { continue 11; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t41 = (($l36 & 255) !== 77);
if ($t41) { continue 11; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t42 = (($l35 & 255) !== 65);
if ($t42) { continue 11; }
$t43 = F1868::run($l2, $l3, $l28);
$l18 = $t43;
break 10;
} while (false);
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t44 = (($l36 & 255) !== 68);
if ($t44) { continue 10; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t45 = (($l35 & 255) !== 82);
if ($t45) { continue 10; }
do {
$t46 = ($l29 > 12);
if ($t46) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t47 = ($l11 === 0);
if ($t47) { break 1; }
F70::run($l10);
} while (false);
do {
$t48 = ($l14 === 0);
if ($t48) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268840);
break 12;
} while (false);
$t49 = F1868::run($l2, $l3, $l28);
$l24 = $t49;
do {
$t50 = F1868::run($l2, $l3, $l27);
$l23 = $t50;
$t51 = ((((16384 - $l23) & 0xFFFFFFFF) | ((16384 - $l24) & 0xFFFFFFFF)) < 16384);
if ($t51) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t52 = ($l11 === 0);
if ($t52) { break 1; }
F70::run($l10);
} while (false);
do {
$t53 = ($l14 === 0);
if ($t53) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 265526);
break 12;
} while (false);
do {
$t54 = __ltu64((__mul64($l23, $l24)), 67108865);
if ($t54) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t55 = ($l11 === 0);
if ($t55) { break 1; }
F70::run($l10);
} while (false);
do {
$t56 = ($l14 === 0);
if ($t56) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 31);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 264381);
break 12;
} while (false);
do {
do {
$l16 = ($l2 + $l40) & 0xFFFFFFFF;
$t57 = __loadI328U((($l16 + 18) & 0xFFFFFFFF));
$t58 = $t57 & 255;
if ($t58) { break 1; }
$t59 = __loadI328U((($l16 + 19) & 0xFFFFFFFF));
$t60 = $t59 & 255;
if ($t60) { break 1; }
$t61 = __loadI328U((($l16 + 20) & 0xFFFFFFFF));
$l20 = $t61;
$t62 = (($l20 & 255) > 1);
if ($t62) { break 1; }
do {
$t63 = __loadI328U((($l16 + 16) & 0xFFFFFFFF));
$l22 = $t63;
$l17 = ($l22 + 4294967295) & 0xFFFFFFFF;
$t64 = ((($l22 ^ $l17) & 255) <= ($l17 & 255));
if ($t64) { break 1; }
$t65 = $l22 & 31;
if ($t65) { break 3; }
} while (false);
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t66 = ($l11 === 0);
if ($t66) { break 1; }
F70::run($l10);
} while (false);
do {
$t67 = ($l14 === 0);
if ($t67) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 21);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268771);
break 13;
} while (false);
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t68 = ($l11 === 0);
if ($t68) { break 1; }
F70::run($l10);
} while (false);
do {
$t69 = ($l14 === 0);
if ($t69) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 44);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 271507);
break 12;
} while (false);
do {
$t70 = __loadI328U((($l16 + 17) & 0xFFFFFFFF));
$l21 = $t70;
$l34 = $l21 & 255;
$t71 = ((int)(($l34 !== 4))) & ((int)((($l21 & 251) !== 2)));
if ($t71) { break 1; }
$t72 = ($l22 === 8);
if ($t72) { break 1; }
$t73 = ($l22 === 16);
if ($t73) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t74 = ($l11 === 0);
if ($t74) { break 1; }
F70::run($l10);
} while (false);
do {
$t75 = ($l14 === 0);
if ($t75) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 36);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270412);
break 12;
} while (false);
$l19 = 1;
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t76 = ($l34 !== 3);
if ($t76) { continue 10; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t77 = ($l22 !== 16);
if ($t77) { continue 10; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t78 = ($l11 === 0);
if ($t78) { break 1; }
F70::run($l10);
} while (false);
do {
$t79 = ($l14 === 0);
if ($t79) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 273753);
break 11;
} while (false);
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t80 = (($l37 & 255) !== 76);
if ($t80) { continue 9; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t81 = (($l36 & 255) !== 84);
if ($t81) { continue 9; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t82 = (($l35 & 255) !== 69);
if ($t82) { continue 9; }
$l16 = ($l9 + $l40) & 0xFFFFFFFF;
$l17 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l30 === 0);
if ($t83) { break 9; }
$t84 = __loadI328U($l16);
$l34 = $t84;
do {
$t85 = __ltu64($l8, $l14);
if ($t85) { break 1; }
$t86 = ($l8 === -1);
if ($t86) { break 7; }
F68::run(($l5 + 112) & 0xFFFFFFFF, $l15, $l8, $l14, 1, 456216571);
$t87 = __loadI32($l5 + 112);
$l15 = $t87;
$t88 = __loadI64($l5 + 120);
$l14 = $t88;
} while (false);
__storeI328((($l15 + $l17) & 0xFFFFFFFF), $l34);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l30 = __add64($l30, -1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t89 = (($l37 & 255) !== 82);
if ($t89) { continue 8; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t90 = (($l36 & 255) !== 78);
if ($t90) { continue 8; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t91 = (($l35 & 255) !== 83);
if ($t91) { continue 8; }
$l16 = ($l9 + $l40) & 0xFFFFFFFF;
$l17 = ($l12 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t92 = ($l30 === 0);
if ($t92) { break 8; }
$t93 = __loadI328U($l16);
$l34 = $t93;
do {
$t94 = __ltu64($l12, $l11);
if ($t94) { break 1; }
F68::run(($l5 + 128) & 0xFFFFFFFF, $l10, $l12, $l11, 1, 456216571);
$t95 = __loadI32($l5 + 128);
$l10 = $t95;
$t96 = __loadI64($l5 + 136);
$l11 = $t96;
} while (false);
__storeI328((($l10 + $l17) & 0xFFFFFFFF), $l34);
$l30 = __add64($l30, -1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t97 = (($l37 & 255) !== 82);
if ($t97) { continue 7; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t98 = (($l36 & 255) !== 71);
if ($t98) { continue 7; }
$l37 = 82;
$l17 = 1;
$l13 = $l32;
$l16 = $l26;
$t99 = (($l35 & 255) === 66);
if ($t99) { continue 7; }
break 4;
} while (false);
$l16 = 1;
$l13 = $l32;
$l17 = $l25;
$t100 = (((($l34 | (($l37 << (8 & 31)) & 0xFFFFFFFF)) & 65535) | ((($l35 << (24 & 31)) & 0xFFFFFFFF) | ((($l36 & 255) << (16 & 31)) & 0xFFFFFFFF))) === 1346585449);
if ($t100) { continue 6; }
break 3;
} while (false);
$l37 = 68;
$t101 = (($l36 & 255) !== 65);
if ($t101) { break 2; }
$t102 = (($l35 & 255) !== 84);
if ($t102) { break 2; }
F90::run(($l5 + 288) & 0xFFFFFFFF, ($l2 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30);
break 4;
} while (false);
F44::run(228108285, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t103 = (($l37 & 255) !== 69);
if ($t103) { continue 3; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t104 = (($l36 & 255) !== 78);
if ($t104) { continue 3; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t105 = (($l35 & 255) !== 68);
if ($t105) { continue 3; }
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
$t106 = ($l34 !== 73);
if ($t106) { continue 3; }
} while (false);
do {
$t107 = $l19 & 1;
if ($t107) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t108 = ($l11 === 0);
if ($t108) { break 1; }
F70::run($l10);
} while (false);
do {
$t109 = ($l14 === 0);
if ($t109) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268493);
break 4;
} while (false);
do {
$t110 = (($l21 & 255) !== 3);
if ($t110) { break 1; }
$t111 = __ltu64(2, $l8);
if ($t111) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t112 = ($l11 === 0);
if ($t112) { break 1; }
F70::run($l10);
} while (false);
do {
$t113 = ($l14 === 0);
if ($t113) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 30);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268536);
break 4;
} while (false);
do {
$t114 = __loadI64($l5 + 312);
$l31 = $t114;
$t115 = ($l31 !== 0);
if ($t115) { break 1; }
F118::run(($l5 + 288) & 0xFFFFFFFF);
do {
$t116 = ($l11 === 0);
if ($t116) { break 1; }
F70::run($l10);
} while (false);
do {
$t117 = ($l14 === 0);
if ($t117) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268470);
break 4;
} while (false);
$t118 = __loadI64($l5 + 296);
$l3 = $t118;
$t119 = __loadI32($l5 + 288);
$l17 = $t119;
$l30 = ($l17) ? ((__ltu64($l31, $l3)) ? $l31 : $l3) : $l3;
$l19 = (((int)(((($l18 + 4293967295) & 0xFFFFFFFF) < 4293968295))) | $l25) | $l26;
$t120 = __loadI64($l5 + 304);
$l13 = $t120;
do {
$t121 = (($l4 & 1) === 0);
if ($t121) { break 1; }
$t122 = $l20 & 255;
if ($t122) { break 1; }
$t123 = (($l19 ^ 4294967295) | ((int)(($l12 !== 0)))) & 1;
if ($t123) { break 1; }
$t124 = __ltu64($l30, 6);
if ($t124) { break 1; }
$t125 = __loadI328U($l17);
$l16 = $t125;
$t126 = (($l16 & 143) !== 8);
if ($t126) { break 1; }
$t127 = __loadI328U((($l17 + 1) & 0xFFFFFFFF));
$t128 = __remu(((($l16 << (8 & 31)) & 0xFFFFFFFF) | $t127), 31);
if ($t128) { break 1; }
$l16 = $l21 & 255;
$l4 = $l22 & 255;
$l34 = (int)(($l4 < 9));
$l2 = (((int)(($l16 === 3))) & $l34) & (((int)(__ltu64((__add64($l8, -3)), 766))) & ((int)(((__remu64($l8, 3)) === 0))));
do {
$l4 = ((int)(($l16 === 2))) & ((int)(($l4 === 8)));
$t129 = ($l16) ? $l4 : $l34;
if ($t129) { break 1; }
$t130 = ($l2 === 0);
if ($t130) { break 2; }
} while (false);
do {
$t131 = ($l11 === 0);
if ($t131) { break 1; }
F70::run($l10);
} while (false);
$l34 = ($l4) ? 3 : 1;
do {
do {
$t132 = ($l2 === 0);
if ($t132) { break 1; }
$l2 = $l15;
break 2;
} while (false);
$l8 = 0;
$l2 = 0;
do {
$t133 = ($l14 === 0);
if ($t133) { break 1; }
F70::run($l15);
} while (false);
$l14 = 0;
} while (false);
__storeI328($l0 + 92, 1);
__storeI32($l0 + 80, $l1);
__storeI328($l0 + 97, $l22);
__storeI32($l0 + 88, $l23);
__storeI32($l0 + 84, $l24);
__storeI328($l0 + 93, $l4);
$l16 = 0;
__storeI328($l0 + 94, 0);
__storeI64($l0 + 24, $l13);
__storeI64($l0 + 16, $l30);
__storeI32($l0 + 8, $l17);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
__storeI328($l0 + 99, $l34);
__storeI328($l0 + 98, 15);
__storeI3216($l0 + 95, 1);
__storeI64($l0 + 72, $l14);
__storeI64($l0 + 64, $l8);
__storeI32($l0 + 60, 0);
__storeI32($l0 + 56, $l2);
break 5;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$l16 = $l21 & 255;
$t134 = ($l16 > 6);
if ($t134) { break 1; }
$t135 = (((93 >> ($l16 & 31)) & 1) === 0);
if ($t135) { break 1; }
$t136 = __loadI648U(($l21 & 255) + 387400);
$l41 = __mul64($t136, ($l22 & 255));
$l42 = $l23;
$l28 = $l24;
do {
do {
$t137 = (($l20 & 255) === 0);
if ($t137) { break 1; }
$l3 = 0;
$l32 = 0;
break 2;
} while (false);
F19::run(($l5 + 64) & 0xFFFFFFFF, $l42, 0, __add64((__shru64((__add64((__mul64($l41, $l28)), 7)), 3)), 1), 0);
$t138 = __loadI64($l5 + 72);
$t139 = (((int)(($t138 === 0))) === 0);
if ($t139) { break 3; }
$t140 = __loadI64($l5 + 64);
$l32 = $t140;
break 8;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l3 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = $l3;
$t141 = ($l31 === 7);
if ($t141) { break 9; }
do {
do {
do {
$t142 = __ltu64(4, (__add64($l31, -1)));
if ($t142) { break 1; }
$t143 = __loadI648U((($l16 + 387391) & 0xFFFFFFFF));
$l33 = $t143;
break 2;
} while (false);
$l39 = 1;
$l33 = 0;
$t144 = __ltu64(5, $l31);
if ($t144) { break 2; }
} while (false);
$t145 = __loadI648U((($l16 + 387408) & 0xFFFFFFFF));
$l39 = $t145;
} while (false);
$l3 = __add64($l31, 1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t146 = !__ltu64($l33, $l28);
if ($t146) { continue 1; }
$t147 = !__ltu64($l39, $l42);
if ($t147) { continue 1; }
break;
}
$l27 = 1;
do {
do {
do {
$t148 = __ltu64(5, $l31);
if ($t148) { break 1; }
$l16 = ($l31 & 0xFFFFFFFF);
$t149 = __loadI648U($l16 + 387416);
$l27 = $t149;
$t150 = __ltu64(4, $l31);
if ($t150) { break 1; }
$l31 = 8;
$t151 = $l16;
if ($t151 === 0) { break 3; } elseif ($t151 === 1) { break 3; } elseif ($t151 === 2) { break 3; } elseif ($t151 === 3) { break 2; } elseif ($t151 === 4) { break 2; } else { break 3; }
} while (false);
$l31 = 2;
break 2;
} while (false);
$l31 = 4;
} while (false);
F19::run(($l5 + 96) & 0xFFFFFFFF, __divu64((__add64((__add64(($l33 ^ -1), $l28)), $l27)), $l27), 0, $l41, 0);
$t152 = __loadI64($l5 + 104);
$t153 = (((int)(($t152 === 0))) === 0);
if ($t153) { break 4; }
$t154 = __loadI64($l5 + 96);
$l33 = $t154;
$l27 = __add64($l33, 7);
$t155 = __ltu64($l27, $l33);
if ($t155) { break 5; }
F19::run(($l5 + 80) & 0xFFFFFFFF, __shru64((__add64((__add64(($l39 ^ -1), $l42)), $l31)), (__ctz64($l31))), 0, __add64((__shru64($l27, 3)), 1), 0);
$t156 = __loadI64($l5 + 88);
$t157 = (((int)(($t156 === 0))) === 0);
if ($t157) { break 6; }
$t158 = __loadI64($l5 + 80);
$l31 = __add64($l32, $t158);
$t159 = __ltu64($l31, $l32);
if ($t159) { break 7; }
$l32 = $l31;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270449);
do {
$t160 = ($l13 === 0);
if ($t160) { break 1; }
F70::run($l17);
} while (false);
do {
$t161 = ($l11 === 0);
if ($t161) { break 1; }
F70::run($l10);
} while (false);
$l16 = 1;
$t162 = ($l14 === 0);
if ($t162) { break 10; }
F70::run($l15);
break 10;
} while (false);
F38::run(3259577, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(3259577, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(3259577, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(3259577, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(3259577, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F726::run(($l5 + 144) & 0xFFFFFFFF, (($l30 === 0)) ? 437376 : $l17, $l30, $l32);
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
$t163 = __loadI328U($l5 + 144);
$t164 = $t163;
if ($t164) { break 1; }
$t165 = __loadI64($l5 + 168);
$l43 = $t165;
$t166 = __loadI64($l5 + 160);
$l44 = $t166;
$t167 = __loadI32($l5 + 152);
$l34 = $t167;
do {
$t168 = ($l13 === 0);
if ($t168) { break 1; }
F70::run($l17);
} while (false);
$l36 = $l21 & 3;
$l16 = 1;
do {
do {
$l17 = $l21 & 255;
$t169 = $l17;
if ($t169) { break 1; }
$t170 = __ltu64(1, $l12);
if ($t170) { break 2; }
} while (false);
do {
$t171 = ($l17 !== 2);
if ($t171) { break 1; }
$t172 = __ltu64(5, $l12);
if ($t172) { break 2; }
} while (false);
$l16 = ((int)((($l21 & 255) === 3))) & ((int)(($l12 !== 0)));
} while (false);
$l31 = __mul64($l28, $l42);
F19::run(($l5 + 48) & 0xFFFFFFFF, $l31, 0, ($l36) ? 3 : 1, 0);
$t173 = __loadI64($l5 + 56);
$t174 = (((int)(($t173 === 0))) === 0);
if ($t174) { break 3; }
$l17 = (int)(__ltu64(8, $l41));
$l16 = $l16 | ((int)((($l21 & 5) === 4)));
$l26 = 0;
$l37 = 0;
do {
$t175 = __loadI64($l5 + 48);
$l3 = $t175;
$l9 = (int)(($l3 === 0));
$t176 = $l9;
if ($t176) { break 1; }
$t177 = F721::run($l3, 1, 456216571);
$l37 = ($t177 & 0xFFFFFFFF);
} while (false);
$l33 = ($l17) ? $l41 : 8;
$l39 = 0;
do {
$t178 = (($l16 & ((int)(($l31 !== 0)))) !== 1);
if ($t178) { break 1; }
$t179 = F720::run($l31, 1, 456216571);
$l26 = ($t179 & 0xFFFFFFFF);
do {
$l17 = ($l31 & 0xFFFFFFFF);
$t180 = ($l17 === 0);
if ($t180) { break 1; }
__fill($__bloodpdfEngineM, $l26, 255, $l17);
} while (false);
$l39 = $l31;
} while (false);
$l45 = __shru64($l33, 3);
__storeI328($l5 + 281, $l21);
__storeI328($l5 + 280, $l22);
__storeI32($l5 + 276, $l23);
__storeI32($l5 + 272, $l24);
__storeI64($l5 + 264, $l11);
__storeI64($l5 + 256, $l12);
__storeI32($l5 + 252, 0);
__storeI32($l5 + 248, $l10);
__storeI64($l5 + 240, $l14);
__storeI64($l5 + 232, $l8);
__storeI32($l5 + 228, 0);
__storeI32($l5 + 224, $l15);
$t181 = $l20 & 255;
if ($t181) { break 5; }
$l46 = __shru64((__add64((__mul64($l41, $l28)), 7)), 3);
$l47 = __add64($l46, 1);
F19::run($l5, $l42, 0, $l47, 0);
$t182 = __loadI64($l5 + 8);
$t183 = (((int)(($t182 === 0))) === 0);
if ($t183) { break 4; }
$t184 = __loadI64($l5);
$t185 = !__ltu64($l44, $t184);
if ($t185) { break 2; }
F1869::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t186 = ($l39 === 0);
if ($t186) { break 1; }
F70::run($l26);
} while (false);
do {
$t187 = $l9;
if ($t187) { break 1; }
F70::run($l37);
} while (false);
do {
$t188 = ($l43 === 0);
if ($t188) { break 1; }
F70::run($l34);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 25);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 272030);
break 19;
} while (false);
$l16 = ($l5 + 152) & 0xFFFFFFFF;
$t189 = __loadI64($l16 + 16);
__storeI64($l7 + 16, $t189);
$t190 = __loadI64($l16 + 8);
__storeI64($l7 + 8, $t190);
$t191 = __loadI64($l16);
__storeI64($l7, $t191);
do {
$t192 = ($l13 === 0);
if ($t192) { break 1; }
F70::run($l17);
} while (false);
do {
$t193 = ($l11 === 0);
if ($t193) { break 1; }
F70::run($l10);
} while (false);
$l16 = 1;
$t194 = ($l14 === 0);
if ($t194) { break 19; }
F70::run($l15);
break 19;
} while (false);
$l40 = 0;
do {
do {
$t195 = (((int)(($l46 === 0))) === 0);
if ($t195) { break 1; }
$l2 = 0;
$l25 = 0;
break 2;
} while (false);
$t196 = F721::run($l46, 1, 456216571);
$l25 = ($t196 & 0xFFFFFFFF);
$t197 = F721::run($l46, 1, 456216571);
$l2 = ($t197 & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 200, 0);
__storeI64($l5 + 216, $l46);
__storeI64($l5 + 208, $l46);
__storeI32($l5 + 200, $l2);
$l29 = (($l44 === 0)) ? 437376 : $l34;
$l15 = ((int)((($l21 & 255) === 6))) & ((int)((($l22 & 255) === 8)));
$l32 = $l28 << (2 & 63);
$l48 = __mul64($l28, 3);
$l22 = __mul32($l24, 3);
$l14 = 2;
$l38 = $l37;
$l27 = 0;
$l35 = $l26;
$l30 = $l46;
$l8 = $l46;
$l11 = $l46;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t198 = ($l12 === $l42);
if ($t198) { break 1; }
$l31 = __mul64($l12, $l47);
$t199 = __loadI328U((($l29 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F1870::run(($l5 + 144) & 0xFFFFFFFF, $t199, $l29, $l44, __add64($l31, 1), (($l8 === 0)) ? 437376 : $l25, $l8, (int)(($l12 !== 0)), $l46, $l45, ($l5 + 200) & 0xFFFFFFFF);
$t200 = __loadI328U($l5 + 144);
$t201 = ($t200 === 0);
if ($t201) { break 2; }
$t202 = __loadI64($l5 + 168);
__storeI64($l7 + 16, $t202);
$t203 = __loadI64($l5 + 160);
__storeI64($l7 + 8, $t203);
$t204 = __loadI64($l5 + 152);
__storeI64($l7, $t204);
do {
$t205 = __loadI64($l5 + 216);
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadI6432U($l5 + 200);
F70::run($t207);
} while (false);
do {
$t208 = ($l11 === 0);
if ($t208) { break 1; }
F70::run($l25);
} while (false);
F1869::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t209 = ($l39 === 0);
if ($t209) { break 1; }
F70::run($l26);
} while (false);
do {
$t210 = $l9;
if ($t210) { break 1; }
F70::run($l37);
} while (false);
$l16 = 1;
$t211 = ($l43 === 0);
if ($t211) { break 21; }
F70::run($l34);
break 21;
} while (false);
do {
$t212 = ($l30 === 0);
if ($t212) { break 1; }
F70::run($l2);
} while (false);
do {
$t213 = ($l11 === 0);
if ($t213) { break 1; }
F70::run($l25);
} while (false);
F1869::run(($l5 + 224) & 0xFFFFFFFF);
$t214 = (((int)(($l43 === 0))) === 0);
if ($t214) { break 15; }
break 16;
} while (false);
$t215 = __loadI64($l5 + 208);
$l33 = $t215;
$t216 = __loadI32($l5 + 200);
$l10 = $t216;
do {
do {
$t217 = $l15;
if ($t217) { break 1; }
$l17 = (($l33 === 0)) ? 437376 : $l10;
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t218 = ($l28 === $l31);
if ($t218) { break 3; }
F1871::run(($l5 + 224) & 0xFFFFFFFF, $l17, $l33, $l31, $l31, $l12, (int)(($l36 === 0)), $l16, $l37, $l3, $l26, $l39);
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
$l31 = 0;
$l30 = $l14;
$l2 = $l38;
$l13 = $l27;
$l4 = $l35;
$l17 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t219 = ($l32 === $l31);
if ($t219) { break 2; }
$t220 = !__ltu64($l31, $l33);
if ($t220) { break 7; }
$t221 = !__ltu64((__add64($l30, -2)), $l3);
if ($t221) { break 8; }
$t222 = __loadI328U($l17);
__storeI328($l2, $t222);
$t223 = !__ltu64((__add64($l31, 1)), $l33);
if ($t223) { break 9; }
$t224 = !__ltu64((__add64($l30, -1)), $l3);
if ($t224) { break 10; }
$t225 = __loadI328U((($l17 + 1) & 0xFFFFFFFF));
__storeI328((($l2 + 1) & 0xFFFFFFFF), $t225);
$t226 = !__ltu64((__add64($l31, 2)), $l33);
if ($t226) { break 11; }
$t227 = !__ltu64($l30, $l3);
if ($t227) { break 12; }
$t228 = __loadI328U((($l17 + 2) & 0xFFFFFFFF));
__storeI328((($l2 + 2) & 0xFFFFFFFF), $t228);
$t229 = !__ltu64((__add64($l31, 3)), $l33);
if ($t229) { break 13; }
$t230 = !__ltu64($l13, $l39);
if ($t230) { break 14; }
$t231 = __loadI328U((($l17 + 3) & 0xFFFFFFFF));
__storeI328($l4, $t231);
$l30 = __add64($l30, 3);
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l31 = __add64($l31, 4);
$l17 = ($l17 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = __add64($l12, 1);
$t232 = __loadI64($l5 + 216);
$l31 = $t232;
__storeI64($l5 + 216, $l11);
__storeI64($l5 + 208, $l8);
$t233 = __loadI32($l5 + 204);
$l17 = $t233;
__storeI32($l5 + 204, $l40);
__storeI32($l5 + 200, $l25);
$l14 = __add64($l14, $l48);
$l38 = ($l38 + $l22) & 0xFFFFFFFF;
$l27 = __add64($l27, $l28);
$l35 = ($l35 + $l24) & 0xFFFFFFFF;
$l2 = $l25;
$l30 = $l11;
$l8 = $l33;
$l11 = $l31;
$l25 = $l10;
$l40 = $l17;
continue 1;
}
} while (false);
F38::run(228108285, 785);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 819);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
$l11 = 0;
break 9;
} while (false);
F41::run(228108285, 908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 904);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 919);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 913);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 926);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 945);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 939);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = ((($l8 & 0xFFFFFFFF)) + 387391) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t234 = ($l8 === 7);
if ($t234) { break 1; }
$l46 = 0;
$l27 = 0;
do {
$t235 = __ltu64(4, (__add64($l8, -1)));
if ($t235) { break 1; }
$t236 = __loadI648U($l17);
$l27 = $t236;
} while (false);
do {
$t237 = !__ltu64(5, $l8);
if ($t237) { break 1; }
$l46 = 1;
$l13 = 1;
break 3;
} while (false);
$l13 = 8;
$l31 = 4;
$l33 = 2;
do {
do {
do {
do {
do {
$l2 = ($l8 & 0xFFFFFFFF);
$t238 = $l2;
if ($t238 === 0) { break 5; } elseif ($t238 === 1) { break 5; } elseif ($t238 === 2) { break 4; } elseif ($t238 === 3) { break 3; } elseif ($t238 === 4) { break 2; } elseif ($t238 === 5) { break 1; } else { break 5; }
} while (false);
$l33 = 0;
} while (false);
$l13 = 2;
$l46 = $l33;
break 3;
} while (false);
$l31 = 0;
} while (false);
$l13 = 4;
$l46 = $l31;
} while (false);
$t239 = __ltu64(4, $l8);
if ($t239) { break 2; }
$l47 = 8;
do {
$t240 = $l2;
if ($t240 === 0) { break 4; } elseif ($t240 === 1) { break 4; } elseif ($t240 === 2) { break 4; } elseif ($t240 === 3) { break 1; } elseif ($t240 === 4) { break 1; } else { break 4; }
} while (false);
$l47 = 4;
break 3;
} while (false);
F1869::run(($l5 + 224) & 0xFFFFFFFF);
$t241 = ($l43 === 0);
if ($t241) { break 9; }
break 8;
} while (false);
$l47 = 2;
} while (false);
$l8 = __add64($l8, 1);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$t242 = !__ltu64($l27, $l28);
if ($t242) { continue 1; }
$t243 = !__ltu64($l46, $l42);
if ($t243) { continue 1; }
break;
}
$l12 = __divu64((__add64((__add64(($l27 ^ -1), $l28)), $l13)), $l13);
F19::run(($l5 + 32) & 0xFFFFFFFF, $l12, 0, $l41, 0);
do {
$t244 = __loadI64($l5 + 40);
$t245 = (((int)(($t244 === 0))) === 0);
if ($t245) { break 1; }
$t246 = __loadI64($l5 + 32);
$l31 = $t246;
$l33 = __add64($l31, 7);
$t247 = __ltu64($l33, $l31);
if ($t247) { break 3; }
$l49 = __shru64((__add64((__add64(($l46 ^ -1), $l42)), $l47)), (__ctz64($l47)));
$l50 = __shru64($l33, 3);
$l51 = __add64($l50, 1);
F19::run(($l5 + 16) & 0xFFFFFFFF, $l49, 0, $l51, 0);
$t248 = __loadI64($l5 + 24);
$t249 = (((int)(($t248 === 0))) === 0);
if ($t249) { break 4; }
$t250 = __loadI64($l5 + 16);
$l31 = __add64($l11, $t250);
$t251 = __ltu64($l31, $l11);
if ($t251) { break 5; }
do {
$t252 = !__ltu64($l44, $l31);
if ($t252) { break 1; }
F1869::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t253 = ($l39 === 0);
if ($t253) { break 1; }
F70::run($l26);
} while (false);
do {
$t254 = $l9;
if ($t254) { break 1; }
F70::run($l37);
} while (false);
do {
$t255 = ($l43 === 0);
if ($t255) { break 1; }
F70::run($l34);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 36);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 272019);
break 11;
} while (false);
$l4 = 0;
$l31 = 0;
do {
do {
$t256 = (((int)(($l50 === 0))) === 0);
if ($t256) { break 1; }
$l17 = 0;
$l33 = 0;
$l2 = 0;
break 2;
} while (false);
$t257 = F721::run($l50, 1, 456216571);
$l2 = ($t257 & 0xFFFFFFFF);
$t258 = F721::run($l50, 1, 456216571);
$l17 = ($t258 & 0xFFFFFFFF);
$l33 = $l50;
} while (false);
$l32 = $l33;
$l48 = $l33;
$l14 = $l33;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l5 + 192, $l32);
__storeI64($l5 + 184, $l33);
__storeI32($l5 + 180, $l4);
__storeI32($l5 + 176, $l17);
do {
do {
$t259 = ($l31 === $l49);
if ($t259) { break 1; }
$t260 = __ltu64($l11, $l44);
if ($t260) { break 2; }
F41::run(228108285, 1064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t261 = ($l32 === 0);
if ($t261) { break 1; }
F70::run($l17);
} while (false);
$t262 = ($l48 === 0);
if ($t262) { continue 4; }
F70::run($l2);
continue 4;
} while (false);
$t263 = __loadI328U((($l34 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F1870::run(($l5 + 144) & 0xFFFFFFFF, $t263, $l34, $l44, __add64($l11, 1), (($l14 === 0)) ? 437376 : $l2, $l14, (int)(($l31 !== 0)), $l50, $l45, ($l5 + 176) & 0xFFFFFFFF);
do {
do {
$t264 = __loadI328U($l5 + 144);
$t265 = $t264;
if ($t265) { break 1; }
$l52 = __add64($l31, 1);
$t266 = __loadI32($l5 + 176);
$l10 = $t266;
$t267 = __loadI64($l5 + 184);
$l30 = $t267;
$l17 = (($l30 === 0)) ? 437376 : $l10;
$l32 = __add64((__mul64($l31, $l47)), $l46);
$l31 = 0;
$l33 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t268 = !__ltu64($l31, $l12);
if ($t268) { break 3; }
F1871::run(($l5 + 224) & 0xFFFFFFFF, $l17, $l30, $l31, $l33, $l32, (int)(($l36 === 0)), $l16, $l37, $l3, $l26, $l39);
$l33 = __add64($l33, $l13);
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
$t269 = __loadI64($l5 + 168);
__storeI64($l7 + 16, $t269);
$t270 = __loadI64($l5 + 160);
__storeI64($l7 + 8, $t270);
$t271 = __loadI64($l5 + 152);
__storeI64($l7, $t271);
do {
$t272 = __loadI64($l5 + 192);
$t273 = ($t272 === 0);
if ($t273) { break 1; }
$t274 = __loadI6432U($l5 + 176);
F70::run($t274);
} while (false);
do {
$t275 = ($l48 === 0);
if ($t275) { break 1; }
F70::run($l2);
} while (false);
F1869::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t276 = ($l39 === 0);
if ($t276) { break 1; }
F70::run($l26);
} while (false);
do {
$t277 = $l9;
if ($t277) { break 1; }
F70::run($l37);
} while (false);
$l16 = 1;
$t278 = ($l43 === 0);
if ($t278) { break 13; }
F70::run($l34);
break 13;
} while (false);
$l11 = __add64($l11, $l51);
$l17 = $l2;
$l4 = $l25;
$l33 = $l14;
$l32 = $l48;
$t279 = __loadI64($l5 + 192);
$l48 = $t279;
$l14 = $l30;
$t280 = __loadI32($l5 + 180);
$l25 = $t280;
$l2 = $l10;
$l31 = $l52;
continue 1;
}
} while (false);
break;
}
F38::run(228108285, 1031);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1030);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1041);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1039);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l34);
} while (false);
do {
do {
do {
do {
$t281 = ($l16 === 0);
if ($t281) { break 1; }
$l31 = $l39;
$l16 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t282 = ($l31 === 0);
if ($t282) { break 2; }
$l31 = __add64($l31, -1);
$t283 = __loadI328U($l16);
$l17 = $t283;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t284 = ($l17 === 255);
if ($t284) { continue 1; }
break 6;
}
} while (false);
$t285 = ($l39 === 0);
if ($t285) { break 3; }
break 2;
} while (false);
$t286 = ($l39 === 0);
if ($t286) { break 2; }
} while (false);
F70::run($l26);
} while (false);
$l39 = 0;
$l26 = 0;
} while (false);
do {
$t287 = $l19 & 1;
if ($t287) { break 1; }
$l53 = __fdiv((100000.0), ((float)$l18));
$l31 = 0;
$t288 = F721::run(256, 1, 1473619567);
$l33 = $t288;
$l2 = ($l33 & 0xFFFFFFFF);
$l16 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t289 = ($l31 !== 256);
if ($t289) { break 1; }
$l31 = $l3;
$l16 = $l37;
break 3;
} while (false);
do {
do {
$t290 = F1872::run(__fdiv((__u64tof($l31)), (255.0)), $l53);
$l54 = $t290;
$t291 = (((int)(($l54 <= (0.0031308)))) === 0);
if ($t291) { break 1; }
$l54 = $l54 * (12.92);
break 2;
} while (false);
$t292 = F1872::run($l54, 0.4166666666666667);
$l54 = ($t292 * (1.055)) + (-0.055);
} while (false);
$t293 = F1217::run((($l54 < (0.0))) ? (0.0) : (((($l54 > (1.0))) ? (1.0) : $l54) * (255.0)));
$l17 = __sat_s32($t293);
__storeI328($l16, ((__s32($l17) < __s32(0))) ? 0 : ((($l17 < 255)) ? $l17 : 255));
$l31 = __add64($l31, 1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t294 = ($l31 === 0);
if ($t294) { break 2; }
$t295 = __loadI328U($l16);
$t296 = __loadI328U((($l2 + $t295) & 0xFFFFFFFF));
__storeI328($l16, $t296);
$l31 = __add64($l31, -1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F70::run($l33 & 4294967295);
} while (false);
do {
$t297 = (($l21 & 255) !== 6);
if ($t297) { break 1; }
$t298 = ($l39 === 0);
if ($t298) { break 1; }
$l21 = __mul32($l24, 3);
$l50 = __mul64($l28, 3);
$l55 = __add64($l28, -1);
$l56 = __add64($l42, -1);
$l9 = 0;
$l27 = $l39;
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t299 = ($l31 === $l42);
if ($t299) { break 2; }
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
$l14 = __mul64($l31, $l28);
$l16 = (int)(($l31 === 0));
$l33 = ($l16) ? 0 : (__sub64($l14, $l28));
$t300 = !__ltu64($l33, $l39);
if ($t300) { break 1; }
$t301 = !__ltu64($l14, $l39);
if ($t301) { break 2; }
$l51 = __add64($l31, 1);
$l17 = (int)(__ltu64($l51, $l42));
$l30 = __add64((($l17) ? $l28 : 0), $l14);
$t302 = !__ltu64($l30, $l39);
if ($t302) { break 3; }
$l13 = ($l16) ? $l31 : 1;
$l12 = __sub64($l31, $l13);
$l41 = __mul64($l28, $l12);
$l11 = __add64((__mul64($l50, $l12)), 2);
$l16 = ($l9 - (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l29 = ($l26 + (__mul32($l24, $l16))) & 0xFFFFFFFF;
$l40 = ($l37 + (__mul32($l21, $l16))) & 0xFFFFFFFF;
$t303 = __loadI328U((($l26 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t304 = __loadI328U((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t305 = __loadI328U((($l26 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l38 = ($t303 | $t304) | $t305;
$l45 = ($l17) ? $l51 : $l56;
$l52 = __add64($l30, 1);
$l48 = __add64($l14, 1);
$l44 = __add64($l33, 1);
$l8 = 0;
$l43 = __sub64($l31, (((int)(($l31 !== 0)))));
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l35;
$l35 = $l38;
$l31 = $l8;
$t306 = ($l31 === $l28);
if ($t306) { break 23; }
$l38 = 0;
do {
$l8 = __add64($l31, 1);
$t307 = !__ltu64($l8, $l28);
if ($t307) { break 1; }
$l33 = __add64($l44, $l31);
$t308 = !__ltu64($l33, $l39);
if ($t308) { break 6; }
$l30 = __add64($l48, $l31);
$t309 = !__ltu64($l30, $l39);
if ($t309) { break 7; }
$l13 = __add64($l52, $l31);
$t310 = !__ltu64($l13, $l39);
if ($t310) { break 8; }
$t311 = __loadI328U((($l26 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t312 = __loadI328U((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t313 = __loadI328U((($l26 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l38 = ($t311 | $t312) | $t313;
} while (false);
$t314 = ($l31 === $l27);
if ($t314) { break 8; }
do {
$l33 = __add64($l31, $l14);
$t315 = __loadI328U((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t316 = $t315;
if ($t316) { break 1; }
$t317 = (((($l16 | $l35) | $l38) & 255) === 0);
if ($t317) { break 1; }
$l33 = __mul64($l33, 3);
$t318 = !__ltu64($l33, $l3);
if ($t318) { break 10; }
$l19 = ($l37 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t319 = __loadI328U($l19);
$t320 = $t319;
if ($t320) { break 1; }
$l30 = __add64($l33, 1);
$t321 = !__ltu64($l30, $l3);
if ($t321) { break 11; }
$t322 = __loadI328U((($l37 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t323 = $t322;
if ($t323) { break 1; }
$l33 = __add64($l33, 2);
$t324 = !__ltu64($l33, $l3);
if ($t324) { break 12; }
$t325 = __loadI328U((($l37 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t326 = $t325;
if ($t326) { break 1; }
$l33 = (($l31 === 0)) ? $l31 : 1;
$l32 = __mul64($l33, -3);
$l16 = ($l33 & 0xFFFFFFFF);
$l15 = ($l29 - $l16) & 0xFFFFFFFF;
$l22 = ($l40 + (__mul32($l16, 4294967293))) & 0xFFFFFFFF;
$l12 = (__ltu64($l8, $l28)) ? $l8 : $l55;
$l49 = __sub64($l31, (((int)(($l31 !== 0)))));
$l34 = 0;
$l13 = $l41;
$l47 = $l11;
$l46 = $l43;
$l25 = 0;
$l4 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t327 = __ltu64($l45, $l46);
if ($t327) { break 2; }
$l17 = $l15;
$l16 = $l22;
$l33 = $l47;
$l31 = $l49;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t328 = __ltu64($l12, $l31);
if ($t328) { break 2; }
$t329 = !__ltu64((__add64($l13, $l31)), $l39);
if ($t329) { break 17; }
do {
$t330 = __loadI328U($l17);
$t331 = ($t330 === 0);
if ($t331) { break 1; }
$l30 = __add64($l32, $l33);
$t332 = !__ltu64((__add64($l30, -2)), $l3);
if ($t332) { break 19; }
$t333 = __loadI328U($l16);
$l10 = ($l2 + $t333) & 0xFFFFFFFF;
$t334 = ($l10 < $l2);
if ($t334) { break 20; }
$t335 = !__ltu64((__add64($l30, -1)), $l3);
if ($t335) { break 21; }
$t336 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$l2 = ($l4 + $t336) & 0xFFFFFFFF;
$t337 = ($l2 < $l4);
if ($t337) { break 22; }
$t338 = !__ltu64($l30, $l3);
if ($t338) { break 23; }
$t339 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$l4 = ($l34 + $t339) & 0xFFFFFFFF;
$t340 = ($l4 < $l34);
if ($t340) { break 24; }
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$t341 = ($l25 === 0);
if ($t341) { break 25; }
$l34 = $l4;
$l4 = $l2;
$l2 = $l10;
} while (false);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l16 = ($l16 + 3) & 0xFFFFFFFF;
$l33 = __add64($l33, 3);
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
$l15 = ($l15 + $l24) & 0xFFFFFFFF;
$l22 = ($l22 + $l21) & 0xFFFFFFFF;
$l13 = __add64($l13, $l28);
$l47 = __add64($l47, $l50);
$l46 = __add64($l46, 1);
continue 1;
}
} while (false);
$t342 = ($l25 === 0);
if ($t342) { break 1; }
$l16 = $l25 >> (1 & 31);
$l17 = ($l2 + $l16) & 0xFFFFFFFF;
$t343 = ($l17 < $l2);
if ($t343) { break 21; }
__storeI328($l19, __divu($l17, $l25));
$l17 = ($l4 + $l16) & 0xFFFFFFFF;
$t344 = ($l17 < $l4);
if ($t344) { break 22; }
__storeI328((($l19 + 1) & 0xFFFFFFFF), __divu($l17, $l25));
$l16 = ($l34 + $l16) & 0xFFFFFFFF;
$t345 = ($l16 < $l34);
if ($t345) { break 23; }
__storeI328((($l19 + 2) & 0xFFFFFFFF), __divu($l16, $l25));
} while (false);
$l29 = ($l29 + 1) & 0xFFFFFFFF;
$l40 = ($l40 + 3) & 0xFFFFFFFF;
$l11 = __add64($l11, 3);
continue 1;
}
} while (false);
F41::run(228108285, 1225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1261);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1284);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1417);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(228108285, 1435);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1442);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1487);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(228108285, 1501);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l27 = __sub64($l27, $l28);
$l31 = $l51;
continue 1;
}
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
__storeI328($l0 + 92, 1);
__storeI32($l0 + 80, $l1);
__storeI64($l0 + 24, $l3);
__storeI64($l0 + 16, $l3);
$l16 = 0;
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l37);
__storeI32($l0 + 88, $l23);
__storeI32($l0 + 84, $l24);
__storeI3216($l0 + 98, 0);
__storeI32($l0 + 94, 134217728);
__storeI64($l0 + 48, $l39);
__storeI64($l0 + 40, $l39);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l26);
__storeI328($l0 + 93, (int)(($l36 !== 0)));
break 4;
} while (false);
$l13 = $l32;
$l16 = $l26;
$l17 = $l25;
continue 1;
}
} while (false);
$l16 = 1;
} while (false);
__storeI328($l0, $l16);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
}
}
