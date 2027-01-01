<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1539 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__storeI64($l12 + 488, 0);
__storeI64($l12 + 480, 0);
__storeI64($l12 + 472, 0);
$l13 = ((($l12 + 408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l12 + 440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ((($l12 + 344) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l12 + 376) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l12 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ((($l12 + 128) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = (($l12 + 256) & 0xFFFFFFFF) | 1;
$l20 = ($l12 + 268) & 0xFFFFFFFF;
$l21 = ((($l12 + 256) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
$l22 = 32;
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
$t1 = __loadI328U($l1);
$t2 = $t1;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 3; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 7; } elseif ($t2 === 8) { break 8; } else { break 21; }
} while (false);
$t3 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t3;
$t4 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l22 = (int)(($l23 < -6917529027641081856));
$t5 = ((($l22) ? ((__shru64($l23, 56)) & 31) : $t4) !== 5);
if ($t5) { break 20; }
$l24 = ($l1 + 8) & 0xFFFFFFFF;
$t6 = __loadI32($l24);
$t7 = F21::run(($l22) ? $l24 : $t6, 1058432, 5);
$t8 = $t7;
if ($t8) { break 20; }
$t9 = F1550::run(($l12 + 472) & 0xFFFFFFFF, $l5);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 20; }
break 22;
} while (false);
$l22 = 56;
} while (false);
$t11 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t11;
$t12 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l25 = (int)(($l23 < -6917529027641081856));
$l23 = __add64((($l25) ? ((__shru64($l23, 56)) & 31) : $t12), -4);
$t13 = __ltu64(1, $l23);
if ($t13) { break 18; }
$l24 = ($l1 + 8) & 0xFFFFFFFF;
$t14 = __loadI328U((($l1 + $l22) & 0xFFFFFFFF));
$l22 = $t14;
do {
do {
$t15 = ($l23 & 0xFFFFFFFF);
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 2; } else { break 1; }
} while (false);
$t16 = __loadI32($l24);
$t17 = __loadI32((($l25) ? $l24 : $t16));
$t18 = ($t17 !== 1701273968);
if ($t18) { break 19; }
F748::run(($l12 + 80) & 0xFFFFFFFF, $l22, $l3);
$t19 = __loadI64($l12 + 96);
__storeI64($l12 + 200, $t19);
$t20 = __loadI64($l12 + 88);
__storeI64($l12 + 192, $t20);
$t21 = __loadI64($l12 + 80);
__storeI64($l12 + 184, $t21);
$t22 = F1550::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 184) & 0xFFFFFFFF);
$l22 = $t22;
$t23 = __loadI64($l12 + 200);
$t24 = ($t23 < 1);
if ($t24) { break 15; }
F64::run(($l12 + 184) & 0xFFFFFFFF);
$t25 = (($l22 & 1) === 0);
if ($t25) { break 19; }
break 21;
} while (false);
$t26 = __loadI32($l24);
$t27 = F21::run(($l25) ? $l24 : $t26, 1053074, 5);
$t28 = $t27;
if ($t28) { break 18; }
F748::run(($l12 + 104) & 0xFFFFFFFF, $l22, $l4);
$t29 = __loadI64($l12 + 120);
__storeI64($l12 + 176, $t29);
$t30 = __loadI64($l12 + 112);
__storeI64($l12 + 168, $t30);
$t31 = __loadI64($l12 + 104);
__storeI64($l12 + 160, $t31);
$t32 = F1550::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 160) & 0xFFFFFFFF);
$l22 = $t32;
$t33 = __loadI64($l12 + 176);
$t34 = ($t33 < 1);
if ($t34) { break 14; }
F64::run(($l12 + 160) & 0xFFFFFFFF);
$t35 = (($l22 & 1) === 0);
if ($t35) { break 18; }
break 20;
} while (false);
$t36 = F1550::run(($l12 + 472) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t37 = (($t36 & 1) === 0);
if ($t37) { break 17; }
break 19;
} while (false);
F1551::run(($l12 + 56) & 0xFFFFFFFF, $l4);
$t38 = __loadI64($l12 + 72);
__storeI64($l12 + 224, $t38);
$t39 = __loadI64($l12 + 64);
__storeI64($l12 + 216, $t39);
$t40 = __loadI64($l12 + 56);
__storeI64($l12 + 208, $t40);
$t41 = F1550::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 208) & 0xFFFFFFFF);
$l22 = $t41;
$t42 = __loadI64($l12 + 224);
$t43 = ($t42 < 1);
if ($t43) { break 12; }
F64::run(($l12 + 208) & 0xFFFFFFFF);
$t44 = (($l22 & 1) === 0);
if ($t44) { break 16; }
break 18;
} while (false);
$l22 = ($l1 + 8) & 0xFFFFFFFF;
$t45 = __loadI328U((($l1 + 32) & 0xFFFFFFFF));
$t46 = $t45;
if ($t46 === 0) { break 7; } elseif ($t46 === 1) { break 4; } elseif ($t46 === 2) { break 6; } elseif ($t46 === 3) { break 5; } else { break 7; }
} while (false);
$t47 = F1550::run(($l12 + 472) & 0xFFFFFFFF, 1220744);
$t48 = (($t47 & 1) === 0);
if ($t48) { break 14; }
break 16;
} while (false);
$t49 = F1550::run(($l12 + 472) & 0xFFFFFFFF, 1220792);
$t50 = $t49 & 1;
if ($t50) { break 15; }
break 13;
} while (false);
F1551::run(($l12 + 32) & 0xFFFFFFFF, $l3);
$t51 = __loadI64($l12 + 48);
__storeI64($l12 + 248, $t51);
$t52 = __loadI64($l12 + 40);
__storeI64($l12 + 240, $t52);
$t53 = __loadI64($l12 + 32);
__storeI64($l12 + 232, $t53);
$t54 = F1550::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l22 = $t54;
$t55 = __loadI64($l12 + 248);
$t56 = ($t55 < 1);
if ($t56) { break 8; }
F64::run(($l12 + 232) & 0xFFFFFFFF);
$t57 = (($l22 & 1) === 0);
if ($t57) { break 12; }
break 14;
} while (false);
F1552::run(($l12 + 256) & 0xFFFFFFFF, $l6, $l7, $l22);
$t58 = __loadI64($l19);
__storeI64($l12 + 128, $t58);
$t59 = __loadI64($l19 + 8);
__storeI64($l12 + 136, $t59);
$t60 = __loadI64($l19 + 16);
__storeI64($l12 + 144, $t60);
$t61 = __loadI64($l19 + 23);
__storeI64($l12 + 151, $t61);
$t62 = __loadI328U($l12 + 256);
$t63 = $t62;
if ($t63) { break 6; }
break 10;
} while (false);
do {
$t64 = F1553::run($l8, $l9, $l22);
$t65 = (($t64 & 1) === 0);
if ($t65) { break 1; }
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
__storeI32($l20 + 16, 0);
__storeI32($l12 + 264, 1097345);
break 5;
} while (false);
F1552::run(($l12 + 312) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l17;
$t66 = __loadI328U($l12 + 312);
$t67 = $t66;
if ($t67) { break 3; }
break 7;
} while (false);
F1552::run(($l12 + 376) & 0xFFFFFFFF, $l10, $l11, $l22);
$l24 = $l16;
$t68 = __loadI328U($l12 + 376);
$t69 = $t68;
if ($t69) { break 2; }
F1552::run(($l12 + 344) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l15;
$t70 = __loadI328U($l12 + 344);
$t71 = ($t70 === 0);
if ($t71) { break 6; }
break 2;
} while (false);
F1552::run(($l12 + 440) & 0xFFFFFFFF, $l8, $l9, $l22);
$l24 = $l14;
$t72 = __loadI328U($l12 + 440);
$t73 = $t72;
if ($t73) { break 1; }
F1552::run(($l12 + 408) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l13;
$t74 = __loadI328U($l12 + 408);
$t75 = ($t74 === 0);
if ($t75) { break 5; }
} while (false);
$t76 = __loadI64($l24 + 16);
__storeI64($l21 + 16, $t76);
$t77 = __loadI64($l24 + 8);
__storeI64($l21 + 8, $t77);
$t78 = __loadI64($l24);
__storeI64($l21, $t78);
} while (false);
__storeI328($l12 + 256, 1);
$t79 = __loadI64($l19 + 23);
__storeI64($l12 + 151, $t79);
$t80 = __loadI64($l19 + 16);
__storeI64($l12 + 144, $t80);
$t81 = __loadI64($l19 + 8);
__storeI64($l12 + 136, $t81);
$t82 = __loadI64($l19);
__storeI64($l12 + 128, $t82);
} while (false);
$t83 = __loadI64($l18 + 16);
__storeI64($l12 + 304, $t83);
$t84 = __loadI64($l18 + 8);
__storeI64($l12 + 296, $t84);
$t85 = __loadI64($l18);
__storeI64($l12 + 288, $t85);
__storeI64($l12 + 128, 0);
__storeI64($l12 + 136, 0);
__storeI64($l12 + 144, 0);
__storeI64($l12 + 151, 0);
$t86 = F1550::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 288) & 0xFFFFFFFF);
$l22 = $t86;
$t87 = __loadI64($l12 + 304);
$t88 = ($t87 >= 1);
if ($t88) { break 3; }
} while (false);
$t89 = (($l22 & 1) === 0);
if ($t89) { break 4; }
break 6;
} while (false);
__storeI328($l12 + 256, 0);
break 2;
} while (false);
F64::run(($l12 + 288) & 0xFFFFFFFF);
$t90 = (($l22 & 1) === 0);
if ($t90) { break 2; }
break 4;
} while (false);
__storeI64($l12 + 151, 0);
__storeI64($l12 + 144, 0);
__storeI64($l12 + 136, 0);
__storeI64($l12 + 128, 0);
$t91 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t91;
$t92 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l24 = (int)(($l23 < -6917529027641081856));
$l23 = __add64((($l24) ? ((__shru64($l23, 56)) & 31) : $t92), -5);
$t93 = __ltu64(3, $l23);
if ($t93) { break 1; }
do {
do {
do {
do {
$t94 = ($l23 & 0xFFFFFFFF);
if ($t94 === 0) { break 3; } elseif ($t94 === 1) { break 5; } elseif ($t94 === 2) { break 2; } elseif ($t94 === 3) { break 1; } else { break 3; }
} while (false);
$t95 = __loadI32($l22);
$t96 = __loadI64((($l24) ? $l22 : $t95));
$t97 = ($t96 === 7308344291588534116);
if ($t97) { break 3; }
break 4;
} while (false);
$t98 = __loadI32($l22);
$t99 = F21::run(($l24) ? $l22 : $t98, 1056922, 7);
$t100 = $t99;
if ($t100) { break 3; }
break 2;
} while (false);
$t101 = __loadI32($l22);
$t102 = F21::run(($l24) ? $l22 : $t101, 1058432, 5);
$t103 = $t102;
if ($t103) { break 2; }
} while (false);
$t104 = F1550::run(($l12 + 472) & 0xFFFFFFFF, $l5);
$t105 = $t104 & 1;
if ($t105) { break 3; }
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t106 = __loadI32($l12 + 472);
$l19 = $t106;
$t107 = __loadI64($l12 + 480);
$l2 = $t107;
F642::run(($l12 + 8) & 0xFFFFFFFF, (($l2 === 0)) ? 1298624 : $l19, $l2);
$t108 = __loadI64($l12 + 24);
$l2 = $t108;
$t109 = __loadI64($l12 + 16);
$l23 = $t109;
$t110 = __loadI32($l12 + 12);
$l1 = $t110;
$t111 = __loadI32($l12 + 8);
$l22 = $t111;
do {
$t112 = __loadI64($l12 + 488);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
F85::run($l19);
} while (false);
__storeI32($l0, $l22);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l23);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l12 + 496) & 0xFFFFFFFF;
}
}
