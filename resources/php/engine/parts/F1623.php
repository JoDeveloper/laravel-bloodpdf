<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1623 {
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
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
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
$l33 = 0.0;
$l34 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F64::run(($l4 + 584) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI64($l4 + 592);
$l5 = $t0;
$t1 = __ltu64(1, $l5);
if ($t1) { break 1; }
do {
do {
$t2 = ($l5 & 0xFFFFFFFF);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
$t3 = __loadI32($l4 + 584);
$t4 = __loadI64($l4 + 600);
F69::run($t3, 0, $t4);
__storeI328($l0 + 40, 2);
__storeF64($l0 + 32, $l3);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 16, 2);
__storeF64($l0 + 8, $l3);
__storeI64($l0, 0);
break 3;
} while (false);
$t5 = __loadI32($l4 + 584);
$l1 = $t5;
F60::run(($l4 + 104) & 0xFFFFFFFF, $l1);
$t6 = __loadI64($l4 + 120);
$l6 = $t6;
__storeI64($l4 + 560, $l6);
$t7 = __loadI64($l4 + 112);
$l7 = $t7;
__storeI64($l4 + 552, $l7);
$t8 = __loadI32($l4 + 108);
__storeI32($l4 + 548, $t8);
$t9 = __loadI32($l4 + 104);
$l8 = $t9;
__storeI32($l4 + 544, $l8);
$l9 = 0;
do {
$l7 = __add64(((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7), -3);
$t10 = __ltu64(3, $l7);
if ($t10) { break 1; }
do {
do {
$t11 = ($l7 & 0xFFFFFFFF);
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 3; } elseif ($t11 === 2) { break 3; } elseif ($t11 === 3) { break 2; } else { break 1; }
} while (false);
$t12 = F20::run((($l6 < -6917529027641081856)) ? (($l4 + 544) & 0xFFFFFFFF) : $l8, 266919, 3);
$t13 = $t12;
if ($t13) { break 2; }
$l9 = ($l0 + 24) & 0xFFFFFFFF;
do {
$t14 = ($l6 < 1);
if ($t14) { break 1; }
F61::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
$t15 = __loadI64($l4 + 600);
F69::run($l1, 1, $t15);
__storeI328($l0 + 40, 2);
__storeI64($l0 + 8, 4632233691727265792);
__storeI64($l0, 0);
__storeI328($l0 + 16, 2);
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
break 4;
} while (false);
$t16 = F20::run((($l6 < -6917529027641081856)) ? (($l4 + 544) & 0xFFFFFFFF) : $l8, 267791, 6);
$l9 = (int)(($t16 === 0));
} while (false);
do {
$t17 = ($l6 < 1);
if ($t17) { break 1; }
F61::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
do {
$t18 = ($l9 === 0);
if ($t18) { break 1; }
$t19 = __loadI64($l4 + 600);
F69::run($l1, 1, $t19);
__storeI328($l0 + 40, 2);
__storeI64($l0 + 8, 4632233691727265792);
__storeI64($l0, 0);
__storeI328($l0 + 16, 2);
__storeI64($l0 + 32, 4636737291354636288);
__storeI64($l0 + 24, 0);
break 3;
} while (false);
F1867::run(($l4 + 512) & 0xFFFFFFFF, $l1, 1, $l2);
$t20 = __loadI64($l4 + 600);
F69::run($l1, 1, $t20);
do {
$t21 = __loadI328U($l4 + 512);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
__storeI64($l0 + 32, 4632233691727265792);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 40, 2);
$t23 = __loadI64($l4 + 520);
__storeI64($l0, $t23);
$t24 = __loadI64($l4 + 528);
__storeI64($l0 + 8, $t24);
$t25 = __loadI64($l4 + 536);
__storeI64($l0 + 16, $t25);
break 3;
} while (false);
__storeI328($l0 + 40, 2);
__storeF64($l0 + 32, $l3);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 16, 2);
__storeF64($l0 + 8, $l3);
__storeI64($l0, 0);
break 2;
} while (false);
do {
$t26 = __ltu64($l5, 3);
if ($t26) { break 1; }
$l10 = ((($l4 + 128) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$l11 = ((($l4 + 424) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$l12 = (($l4 + 488) & 0xFFFFFFFF) | 1;
$l13 = (($l4 + 488) & 0xFFFFFFFF) | 2;
$l14 = 0;
$l6 = 0;
$l15 = 0.0;
$t27 = __loadI32($l4 + 584);
$l16 = $t27;
$l17 = $l3;
$l18 = 2;
$l19 = 0.0;
$l20 = $l3;
$l21 = 2;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t28 = !__ltu64($l6, $l5);
if ($t28) { break 1; }
F60::run(($l4 + 32) & 0xFFFFFFFF, ($l16 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t29 = __loadI64($l4 + 48);
$l7 = $t29;
__storeI64($l4 + 504, $l7);
$t30 = __loadI64($l4 + 40);
$l23 = $t30;
__storeI64($l4 + 496, $l23);
$t31 = __loadI32($l4 + 36);
__storeI32($l4 + 492, $t31);
$t32 = __loadI32($l4 + 32);
$l1 = $t32;
__storeI32($l4 + 488, $l1);
$l24 = __add64($l6, 1);
$t33 = __ltu64($l24, $l5);
if ($t33) { break 2; }
$l25 = 0;
$l9 = 0;
$l26 = 309776;
$l27 = 0;
break 3;
} while (false);
$t34 = __loadI64($l4 + 600);
F69::run($l16, $l5, $t34);
__storeI328($l0 + 16, $l21);
__storeF64($l0 + 8, $l20);
__storeF64($l0, $l19);
__storeI328($l0 + 40, $l18);
__storeF64($l0 + 32, $l17);
__storeF64($l0 + 24, $l15);
$t35 = __loadI32($l4 + 576);
__storeI32($l0 + 17, $t35);
$t36 = __loadI32($l4 + 579);
__storeI32($l0 + 20, $t36);
$t37 = __loadI32($l4 + 568);
__storeI32($l0 + 41, $t37);
$t38 = __loadI32($l4 + 571);
__storeI32($l0 + 44, $t38);
break 5;
} while (false);
F60::run(($l4 + 8) & 0xFFFFFFFF, ($l16 + (__mul32((($l24 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t39 = __loadI64($l4 + 24);
$l27 = $t39;
$t40 = __loadI64($l4 + 16);
$l25 = $t40;
$t41 = __loadI32($l4 + 12);
$l9 = $t41;
$t42 = __loadI32($l4 + 8);
$l26 = $t42;
} while (false);
__storeI64($l4 + 480, $l27);
__storeI64($l4 + 472, $l25);
__storeI32($l4 + 468, $l9);
__storeI32($l4 + 464, $l26);
$l9 = (int)(($l7 < -6917529027641081856));
$l23 = __add64((($l9) ? ((__shru64($l7, 56)) & 31) : $l23), -3);
$l28 = ($l23 & 0xFFFFFFFF);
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
do {
do {
do {
$l29 = (int)(__ltu64(3, $l23));
$t43 = $l29;
if ($t43) { break 1; }
do {
do {
do {
do {
do {
do {
$t44 = $l28;
if ($t44 === 0) { break 1; } elseif ($t44 === 1) { break 6; } elseif ($t44 === 2) { break 2; } elseif ($t44 === 3) { break 3; } else { break 1; }
} while (false);
$t45 = F20::run(($l9) ? (($l4 + 488) & 0xFFFFFFFF) : $l1, 266919, 3);
$t46 = ($t45 === 0);
if ($t46) { break 3; }
break 6;
} while (false);
$t47 = F20::run(($l9) ? (($l4 + 488) & 0xFFFFFFFF) : $l1, 264594, 5);
$t48 = $t47;
if ($t48) { break 5; }
break 11;
} while (false);
$l8 = ($l9) ? (($l4 + 488) & 0xFFFFFFFF) : $l1;
$t49 = F20::run($l8, 267791, 6);
$t50 = $t49;
if ($t50) { break 2; }
} while (false);
$l30 = 0;
$t51 = ($l27 < 1);
if ($t51) { break 10; }
F61::run(($l4 + 464) & 0xFFFFFFFF);
break 10;
} while (false);
$t52 = F20::run($l8, 266334, 6);
$t53 = $t52;
if ($t53) { break 2; }
$t54 = $l22 & 1;
if ($t54) { break 3; }
$l30 = $l14;
$l31 = (int)(($l27 < -6917529027641081856));
$l25 = __add64((($l31) ? ((__shru64($l27, 56)) & 31) : $l25), -3);
$t55 = __ltu64(3, $l25);
if ($t55) { break 6; }
$l30 = $l14;
$t56 = ($l25 & 0xFFFFFFFF);
if ($t56 === 0) { break 4; } elseif ($t56 === 1) { break 6; } elseif ($t56 === 2) { break 6; } elseif ($t56 === 3) { break 5; } else { break 4; }
} while (false);
$t57 = __loadI32((($l9) ? (($l4 + 488) & 0xFFFFFFFF) : $l1));
$t58 = ($t57 === 1952867692);
if ($t58) { break 7; }
} while (false);
do {
$t59 = ($l27 < 1);
if ($t59) { break 1; }
F61::run(($l4 + 464) & 0xFFFFFFFF);
} while (false);
$l30 = $l22 ^ 1;
break 7;
} while (false);
$l30 = 0;
$t60 = ($l27 >= 1);
if ($t60) { break 4; }
break 7;
} while (false);
$l30 = $l14;
$t61 = F20::run(($l31) ? (($l4 + 464) & 0xFFFFFFFF) : $l26, 266919, 3);
$t62 = $t61;
if ($t62) { break 2; }
$l30 = 1;
$t63 = ($l27 < 1);
if ($t63) { break 6; }
break 3;
} while (false);
$t64 = F20::run(($l31) ? (($l4 + 464) & 0xFFFFFFFF) : $l26, 267791, 6);
$l30 = ((int)(($t64 === 0))) | $l14;
} while (false);
$t65 = ($l27 < 1);
if ($t65) { break 4; }
} while (false);
F61::run(($l4 + 464) & 0xFFFFFFFF);
break 3;
} while (false);
$l30 = 1;
$t66 = ($l27 < 1);
if ($t66) { break 1; }
F61::run(($l4 + 464) & 0xFFFFFFFF);
} while (false);
$l8 = ($l9) ? (($l4 + 488) & 0xFFFFFFFF) : $l1;
do {
$t67 = ($l29 === 0);
if ($t67) { break 1; }
$l32 = 0;
$l33 = 0.0;
break 4;
} while (false);
do {
do {
do {
$t68 = $l28;
if ($t68 === 0) { break 3; } elseif ($t68 === 1) { break 2; } elseif ($t68 === 2) { break 1; } elseif ($t68 === 3) { break 4; } else { break 3; }
} while (false);
$l31 = 1;
$t69 = F20::run($l8, 264594, 5);
$l32 = (int)(($t69 === 0));
$l33 = 0.0;
$t70 = __loadI6432U((($l9) ? $l12 : (($l1 + 1) & 0xFFFFFFFF)));
$t71 = __loadI6432U($l8);
$l27 = $t71;
$t72 = ((($t70 << (32 & 63)) | $l27) === 8388068008398383474);
if ($t72) { break 4; }
$l34 = 0.0;
break 13;
} while (false);
$l32 = 0;
$t73 = __loadI32($l8);
$t74 = ($t73 === 1952867692);
if ($t74) { break 3; }
$l33 = 0.0;
$l31 = 1;
$l34 = 0.0;
break 18;
} while (false);
$l31 = 1;
$l33 = 0.0;
$l32 = 0;
$t75 = __loadI648U((($l9) ? $l12 : (($l1 + 1) & 0xFFFFFFFF)));
$t76 = __loadI648U((($l9) ? $l13 : (($l1 + 2) & 0xFFFFFFFF)));
$t77 = __loadI648U($l8);
$l27 = $t77;
$t78 = (((($t75 << (8 & 63)) | ($t76 << (16 & 63))) | $l27) === 7368564);
if ($t78) { break 2; }
$l34 = 0.0;
break 13;
} while (false);
$t79 = F20::run($l8, 267791, 6);
$l32 = (int)(($t79 === 0));
$t80 = __loadI6432U((($l9) ? $l13 : (($l1 + 2) & 0xFFFFFFFF)));
$t81 = __loadI6432U($l8);
$l27 = $t81;
$t82 = ((($t80 << (32 & 63)) | $l27) === 7885649516067843938);
if ($t82) { break 1; }
$l33 = 0.0;
$l31 = 1;
$l34 = 0.0;
break 7;
} while (false);
$l33 = 0.0;
$t83 = __ltu64($l24, $l5);
if ($t83) { break 2; }
} while (false);
$l31 = 1;
break 2;
} while (false);
F82::run(($l4 + 424) & 0xFFFFFFFF, ($l16 + (__mul32((($l24 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
$l31 = 1;
$t84 = __loadI328U($l4 + 424);
$t85 = ($t84 === 1);
if ($t85) { break 2; }
} while (false);
$l34 = 0.0;
break 2;
} while (false);
$t86 = __loadI32($l11);
__storeI32($l4 + 456, $t86);
$t87 = __loadI32($l11 + 3);
__storeI32($l4 + 459, $t87);
$l24 = __add64($l6, 2);
$t88 = __loadF64($l4 + 432);
$l34 = $t88;
$t89 = __loadF64($l4 + 440);
$l33 = $t89;
$t90 = __loadI328U($l4 + 448);
$l31 = $t90;
} while (false);
$l26 = 0;
$t91 = $l29;
if ($t91) { break 11; }
do {
$t92 = $l28;
if ($t92 === 0) { break 6; } elseif ($t92 === 1) { break 3; } elseif ($t92 === 2) { break 4; } elseif ($t92 === 3) { break 1; } else { break 6; }
} while (false);
$t93 = __loadI6432U($l8);
$l27 = $t93;
} while (false);
$t94 = __loadI6432U((($l9) ? $l13 : (($l1 + 2) & 0xFFFFFFFF)));
$t95 = ((($t94 << (32 & 63)) | $l27) !== 8243122710720177507);
if ($t95) { break 8; }
do {
$t96 = ($l7 < 1);
if ($t96) { break 1; }
F61::run(($l4 + 488) & 0xFFFFFFFF);
} while (false);
$t97 = $l30 & 1;
if ($t97) { break 6; }
$l18 = 2;
$l17 = 50.0;
break 15;
} while (false);
$t98 = __loadI32($l8);
$t99 = ($t98 !== 1952867692);
if ($t99) { break 9; }
$t100 = ($l7 < 1);
if ($t100) { break 10; }
F61::run(($l4 + 488) & 0xFFFFFFFF);
break 10;
} while (false);
$t101 = __loadI6432U($l8);
$l27 = $t101;
} while (false);
$t102 = __loadI6432U((($l9) ? $l12 : (($l1 + 1) & 0xFFFFFFFF)));
$t103 = ((($t102 << (32 & 63)) | $l27) === 8388068008398383474);
if ($t103) { break 4; }
break 6;
} while (false);
$t104 = __loadI648U($l8);
$l27 = $t104;
} while (false);
$t105 = __loadI648U((($l9) ? $l12 : (($l1 + 1) & 0xFFFFFFFF)));
$t106 = __loadI648U((($l9) ? $l13 : (($l1 + 2) & 0xFFFFFFFF)));
$t107 = (((($t105 << (8 & 63)) | $l27) | ($t106 << (16 & 63))) !== 7368564);
if ($t107) { break 4; }
$t108 = ($l7 < 1);
if ($t108) { break 6; }
F61::run(($l4 + 488) & 0xFFFFFFFF);
break 6;
} while (false);
$l1 = ($l4 + 576) & 0xFFFFFFFF;
$l6 = $l24;
$l19 = 0.0;
$l20 = 50.0;
break 8;
} while (false);
$t109 = ($l7 < 1);
if ($t109) { break 4; }
F61::run(($l4 + 488) & 0xFFFFFFFF);
break 4;
} while (false);
$t110 = F20::run($l8, 267791, 6);
$l26 = (int)(($t110 === 0));
break 2;
} while (false);
$l26 = 0;
} while (false);
do {
$t111 = ($l7 < 1);
if ($t111) { break 1; }
F61::run(($l4 + 488) & 0xFFFFFFFF);
} while (false);
$t112 = ($l26 === 0);
if ($t112) { break 2; }
} while (false);
$t113 = ($l32 === 0);
if ($t113) { break 2; }
$l33 = (100.0) - $l33;
$l34 = -$l34;
do {
$t114 = $l30 & 1;
if ($t114) { break 1; }
$l18 = 3;
$l17 = $l33;
$l15 = $l34;
break 6;
} while (false);
$l1 = ($l4 + 576) & 0xFFFFFFFF;
$l6 = $l24;
$l19 = $l34;
$l20 = $l33;
$l21 = 3;
$l22 = 1;
break 6;
} while (false);
F82::run(($l4 + 128) & 0xFFFFFFFF, ((($l16 + (__mul32((($l24 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF, $l2);
do {
$t115 = __loadI328U($l4 + 128);
$t116 = $t115;
if ($t116) { break 1; }
do {
$t117 = $l30 & 1;
if ($t117) { break 1; }
$l18 = 2;
$l17 = $l3;
break 5;
} while (false);
$l1 = ($l4 + 576) & 0xFFFFFFFF;
$l6 = $l24;
$l19 = 0.0;
$l20 = $l3;
break 3;
} while (false);
$t118 = __loadI32($l10);
__storeI32($l4 + 416, $t118);
$t119 = __loadI32($l10 + 3);
__storeI32($l4 + 419, $t119);
$t120 = __loadI328U($l4 + 152);
$l9 = $t120;
$t121 = __loadF64($l4 + 144);
$l33 = $t121;
$t122 = __loadF64($l4 + 136);
$l34 = $t122;
do {
$t123 = $l30 & 1;
if ($t123) { break 1; }
$l18 = $l9;
$l17 = $l33;
$l15 = $l34;
break 5;
} while (false);
$l1 = ($l4 + 576) & 0xFFFFFFFF;
$l6 = $l24;
$l19 = $l34;
$l20 = $l33;
$l21 = $l9;
$l22 = 1;
break 5;
} while (false);
$t124 = __loadI32($l4 + 459);
__storeI32($l4 + 419, $t124);
$t125 = __loadI32($l4 + 456);
__storeI32($l4 + 416, $t125);
do {
$t126 = $l30 & 1;
if ($t126) { break 1; }
$l18 = $l31;
$l17 = $l33;
$l15 = $l34;
break 4;
} while (false);
$l1 = ($l4 + 576) & 0xFFFFFFFF;
$l6 = $l24;
$l19 = $l34;
$l20 = $l33;
$l21 = $l31;
$l22 = 1;
break 4;
} while (false);
$l21 = 2;
$l22 = 1;
break 3;
} while (false);
$l15 = 0.0;
} while (false);
$l6 = $l24;
$l14 = 1;
$l1 = ($l4 + 568) & 0xFFFFFFFF;
} while (false);
$t127 = __loadI32($l4 + 419);
__storeI32($l1 + 3, $t127);
$t128 = __loadI32($l4 + 416);
__storeI32($l1, $t128);
continue 1;
}
} while (false);
__storeI64($l4 + 296, 0);
__storeI64($l4 + 288, 12);
__storeI32($l4 + 284, 0);
__storeI32($l4 + 280, 288191);
$t129 = __loadI32($l4 + 584);
$l1 = $t129;
F60::run(($l4 + 80) & 0xFFFFFFFF, $l1);
$t130 = __loadI64($l4 + 96);
$l6 = $t130;
__storeI64($l4 + 272, $l6);
$t131 = __loadI64($l4 + 88);
__storeI64($l4 + 264, $t131);
$t132 = __loadI64($l4 + 80);
__storeI64($l4 + 256, $t132);
$t133 = F1018::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 256) & 0xFFFFFFFF);
$l9 = $t133;
do {
$t134 = ($l6 < 1);
if ($t134) { break 1; }
F61::run(($l4 + 256) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t135 = (($l9 & 1) === 0);
if ($t135) { break 1; }
__storeI64($l4 + 248, 0);
__storeI64($l4 + 240, 19);
__storeI32($l4 + 236, 0);
__storeI32($l4 + 232, 284752);
$l9 = ($l1 + 24) & 0xFFFFFFFF;
F60::run(($l4 + 56) & 0xFFFFFFFF, $l9);
$t136 = __loadI64($l4 + 72);
$l6 = $t136;
__storeI64($l4 + 224, $l6);
$t137 = __loadI64($l4 + 64);
__storeI64($l4 + 216, $t137);
$t138 = __loadI64($l4 + 56);
__storeI64($l4 + 208, $t138);
$t139 = F1018::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF);
$l8 = $t139;
do {
do {
$t140 = ($l6 < 1);
if ($t140) { break 1; }
F61::run(($l4 + 208) & 0xFFFFFFFF);
$t141 = $l8 & 1;
if ($t141) { break 2; }
break 3;
} while (false);
$t142 = (($l8 & 1) === 0);
if ($t142) { break 2; }
} while (false);
$t143 = __loadI64($l9 + 16);
$l6 = $t143;
__storeI64($l4 + 344, $l6);
$t144 = __loadI64($l9 + 8);
__storeI64($l4 + 336, $t144);
$t145 = __loadI64($l9);
__storeI64($l4 + 328, $t145);
$l9 = 1;
$t146 = ($l6 > 0);
if ($t146) { break 2; }
$t147 = ($l6 !== -5764607523034234880);
if ($t147) { break 3; }
break 2;
} while (false);
$t148 = __loadI64($l1 + 16);
$l6 = $t148;
__storeI64($l4 + 344, $l6);
$t149 = __loadI64($l1 + 8);
__storeI64($l4 + 336, $t149);
$t150 = __loadI64($l1);
__storeI64($l4 + 328, $t150);
$l9 = 0;
$t151 = ($l6 > 0);
if ($t151) { break 1; }
$t152 = ($l6 !== -5764607523034234880);
if ($t152) { break 2; }
} while (false);
F179::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
$t153 = __loadI64($l4 + 344);
__storeI64($l4 + 200, $t153);
$t154 = __loadI64($l4 + 336);
__storeI64($l4 + 192, $t154);
$t155 = __loadI64($l4 + 328);
__storeI64($l4 + 184, $t155);
F1867::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF, 1, $l2);
do {
$t156 = __loadI64($l4 + 200);
$t157 = ($t156 < 1);
if ($t157) { break 1; }
F61::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
do {
do {
$t158 = __loadI328U($l4 + 384);
$t159 = ($t158 === 1);
if ($t159) { break 1; }
$l8 = 2;
$l33 = 0.0;
$l34 = $l3;
break 2;
} while (false);
$l8 = ((($l4 + 384) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t160 = __loadI32($l8);
__storeI32($l4 + 576, $t160);
$t161 = __loadI32($l8 + 3);
__storeI32($l4 + 579, $t161);
$t162 = __loadF64($l4 + 392);
$l33 = $t162;
$t163 = __loadF64($l4 + 400);
$l34 = $t163;
$t164 = __loadI328U($l4 + 408);
$l8 = $t164;
} while (false);
do {
do {
do {
$t165 = ($l9 === 0);
if ($t165) { break 1; }
$t166 = __loadI64($l1 + 16);
$l6 = $t166;
__storeI64($l4 + 320, $l6);
$t167 = __loadI64($l1 + 8);
__storeI64($l4 + 312, $t167);
$t168 = __loadI64($l1);
__storeI64($l4 + 304, $t168);
$t169 = ($l6 > 0);
if ($t169) { break 2; }
$t170 = ($l6 === -5764607523034234880);
if ($t170) { break 2; }
break 3;
} while (false);
$t171 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l6 = $t171;
__storeI64($l4 + 320, $l6);
$t172 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
__storeI64($l4 + 312, $t172);
$t173 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
__storeI64($l4 + 304, $t173);
$t174 = ($l6 > 0);
if ($t174) { break 1; }
$t175 = ($l6 !== -5764607523034234880);
if ($t175) { break 2; }
} while (false);
F179::run(($l4 + 304) & 0xFFFFFFFF);
} while (false);
$t176 = __loadI64($l4 + 320);
__storeI64($l4 + 176, $t176);
$t177 = __loadI64($l4 + 312);
__storeI64($l4 + 168, $t177);
$t178 = __loadI64($l4 + 304);
__storeI64($l4 + 160, $t178);
F1867::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, 0, $l2);
do {
$t179 = __loadI64($l4 + 176);
$t180 = ($t179 < 1);
if ($t180) { break 1; }
F61::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
$t181 = __loadI64($l4 + 600);
F69::run($l1, $l5, $t181);
do {
do {
$t182 = __loadI328U($l4 + 352);
$t183 = ($t182 === 1);
if ($t183) { break 1; }
$l1 = 2;
$l19 = 0.0;
break 2;
} while (false);
$l1 = ((($l4 + 352) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t184 = __loadI32($l1);
__storeI32($l4 + 568, $t184);
$t185 = __loadI32($l1 + 3);
__storeI32($l4 + 571, $t185);
$t186 = __loadF64($l4 + 360);
$l19 = $t186;
$t187 = __loadF64($l4 + 368);
$l3 = $t187;
$t188 = __loadI328U($l4 + 376);
$l1 = $t188;
} while (false);
__storeI328($l0 + 16, $l8);
__storeF64($l0 + 8, $l34);
__storeF64($l0, $l33);
$t189 = __loadI32($l4 + 576);
__storeI32($l0 + 17, $t189);
$t190 = __loadI32($l4 + 579);
__storeI32($l0 + 20, $t190);
__storeI328($l0 + 40, $l1);
__storeF64($l0 + 32, $l3);
__storeF64($l0 + 24, $l19);
$t191 = __loadI32($l4 + 568);
__storeI32($l0 + 41, $t191);
$t192 = __loadI32($l4 + 571);
__storeI32($l0 + 44, $t192);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 608) & 0xFFFFFFFF;
}
}
