<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1788 {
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
$l12 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
$t0 = ($l11 > 31);
if ($t0) { break 1; }
$t1 = __loadI328U($l10 + 12);
$t2 = $t1 & 1;
if ($t2) { break 1; }
do {
$t3 = F1361::run($l1);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$t5 = __loadI64($l1 + 16);
__storeI64($l11 + 16, $t5);
$t6 = __loadI64($l1 + 8);
__storeI64($l11 + 8, $t6);
$t7 = __loadI64($l1);
__storeI64($l11, $t7);
$l13 = 1;
do {
$t8 = __loadI64($l0 + 24);
$l14 = $t8;
$t9 = ($l14 > 0);
if ($t9) { break 1; }
$t10 = ($l14 !== -5764607523034234880);
if ($t10) { break 3; }
} while (false);
F73::run($l11);
break 2;
} while (false);
$l15 = ((($l12 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t11 = __loadI64($l1 + 16);
$l14 = $t11;
$t12 = __loadI64($l1 + 8);
$l13 = (int)(($l14 < -6917529027641081856));
$l16 = ($l13) ? ((__shru64($l14, 56)) & 31) : $t12;
F97::run(($l12 + 840) & 0xFFFFFFFF, $l16);
$l17 = ($l11 + 1) & 0xFFFFFFFF;
$t13 = __loadI32($l1);
$l18 = ($l13) ? $l1 : $t13;
$l19 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l20 = ((($l12 + 456) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ((($l12 + 736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l12 + 680) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ((($l12 + 568) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ((($l12 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t14 = __loadI64($l8 + 8);
$l25 = $t14;
$t15 = __loadI32($l8);
$l26 = $t15;
$l27 = 0;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l28 & 0xFFFFFFFF);
$l29 = $l27 & 255;
$l14 = $l28;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = !__ltu64($l14, $l16);
if ($t16) { break 3; }
$l30 = ($l18 + $l13) & 0xFFFFFFFF;
$t17 = __loadI328U($l30);
$l11 = $t17;
$t18 = ($l29 === 0);
if ($t18) { break 2; }
$l31 = __add64($l14, 1);
do {
$t19 = ($l11 !== 92);
if ($t19) { break 1; }
$t20 = !__ltu64($l31, $l16);
if ($t20) { break 1; }
F99::run(($l12 + 840) & 0xFFFFFFFF, 92);
$t21 = __loadI328U((($l30 + 1) & 0xFFFFFFFF));
F99::run(($l12 + 840) & 0xFFFFFFFF, $t21);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = __add64($l14, 2);
continue 2;
} while (false);
break;
}
F99::run(($l12 + 840) & 0xFFFFFFFF, $l11);
$l27 = (($l11 === $l29)) ? 0 : $l27;
$l28 = $l31;
continue 24;
} while (false);
$t22 = ($l11 === 34);
if ($t22) { break 2; }
$t23 = ($l11 === 39);
if ($t23) { break 2; }
do {
do {
$t24 = ($l28 === 0);
if ($t24) { break 1; }
$t25 = __loadI328U((($l19 + $l13) & 0xFFFFFFFF));
$l13 = $t25;
$t26 = F1789::run($l13);
$t27 = $t26 & 1;
if ($t27) { break 2; }
$t28 = ($l13 === 45);
if ($t28) { break 2; }
$t29 = ($l13 === 95);
if ($t29) { break 2; }
} while (false);
$l32 = __add64($l28, 4);
$t30 = __ltu64($l16, $l32);
if ($t30) { break 1; }
F67::run(($l12 + 176) & 0xFFFFFFFF, $l1, $l28, $l32);
$t31 = __loadI64($l12 + 192);
$l14 = $t31;
__storeI64($l12 + 448, $l14);
$t32 = __loadI64($l12 + 184);
__storeI64($l12 + 440, $t32);
$t33 = __loadI64($l12 + 176);
__storeI64($l12 + 432, $t33);
$t34 = F302::run(($l12 + 432) & 0xFFFFFFFF, 1224696);
$l13 = $t34;
do {
$t35 = ($l14 < 1);
if ($t35) { break 1; }
F64::run(($l12 + 432) & 0xFFFFFFFF);
} while (false);
$t36 = (($l13 & 1) === 0);
if ($t36) { break 1; }
$l27 = 1;
$l11 = 0;
$l33 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l18 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = !__ltu64($l14, $l16);
if ($t37) { break 4; }
$t38 = (__s32($l27) < __s32(1));
if ($t38) { break 4; }
$t39 = __loadI328U($l13);
$l11 = $t39;
$l34 = $l29 & 255;
$t40 = ($l34 === 0);
if ($t40) { break 2; }
$l31 = __add64($l14, 1);
do {
$t41 = ($l11 !== 92);
if ($t41) { break 1; }
$t42 = !__ltu64($l31, $l16);
if ($t42) { break 1; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = __add64($l14, 2);
continue 2;
} while (false);
break;
}
$l29 = (($l11 === $l34)) ? 0 : $l29;
$l33 = $l31;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
$t43 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t43 === 0) { break 4; } elseif ($t43 === 1) { break 3; } elseif ($t43 === 2) { break 3; } elseif ($t43 === 3) { break 3; } elseif ($t43 === 4) { break 3; } elseif ($t43 === 5) { break 4; } elseif ($t43 === 6) { break 1; } elseif ($t43 === 7) { break 2; } else { break 3; }
} while (false);
$l13 = ($l27 + 1) & 0xFFFFFFFF;
$t44 = (__s32($l13) < __s32($l27));
if ($t44) { break 10; }
$l11 = 0;
$l27 = $l13;
break 3;
} while (false);
$l11 = 0;
$l27 = ($l27 + 4294967295) & 0xFFFFFFFF;
$t45 = $l27;
if ($t45) { break 2; }
$l14 = $l33;
break 5;
} while (false);
$l11 = 0;
} while (false);
$l33 = __add64($l33, 1);
continue 2;
} while (false);
break;
}
$t46 = $l27;
if ($t46) { break 2; }
} while (false);
F67::run(($l12 + 152) & 0xFFFFFFFF, $l1, $l32, $l14);
$t47 = __loadI64($l12 + 168);
$l31 = $t47;
__storeI64($l12 + 832, $l31);
$t48 = __loadI64($l12 + 160);
$l28 = $t48;
__storeI64($l12 + 824, $l28);
$t49 = __loadI32($l12 + 156);
__storeI32($l12 + 820, $t49);
$t50 = __loadI32($l12 + 152);
$l13 = $t50;
__storeI32($l12 + 816, $l13);
$l11 = (int)(($l31 < -6917529027641081856));
$l28 = ($l11) ? ((__shru64($l31, 56)) & 31) : $l28;
$l34 = ($l11) ? (($l12 + 816) & 0xFFFFFFFF) : $l13;
$l32 = 0;
$l11 = 0;
$l35 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l34 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (int)(!__ltu64($l31, $l28));
$t51 = $l29;
if ($t51) { break 5; }
$t52 = __loadI328U($l13);
$l11 = $t52;
$l27 = $l30 & 255;
$t53 = ($l27 === 0);
if ($t53) { break 2; }
$l33 = __add64($l31, 1);
do {
$t54 = ($l11 !== 92);
if ($t54) { break 1; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l31 = __add64($l31, 2);
$t55 = __ltu64($l33, $l28);
if ($t55) { continue 2; }
} while (false);
break;
}
$l30 = (($l11 === $l27)) ? 0 : $l30;
$l32 = $l33;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
do {
$t56 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t56 === 0) { break 4; } elseif ($t56 === 1) { break 3; } elseif ($t56 === 2) { break 3; } elseif ($t56 === 3) { break 3; } elseif ($t56 === 4) { break 3; } elseif ($t56 === 5) { break 4; } elseif ($t56 === 6) { break 1; } elseif ($t56 === 7) { break 2; } else { break 3; }
} while (false);
$l13 = ($l35 + 1) & 0xFFFFFFFF;
$t57 = (__s32($l13) < __s32($l35));
if ($t57) { break 12; }
$l11 = 0;
$l35 = $l13;
break 3;
} while (false);
$l11 = 0;
$l35 = ($l35 - ((int)((__s32($l35) > __s32(0))))) & 0xFFFFFFFF;
break 2;
} while (false);
$l13 = (int)(($l11 !== 44));
$l11 = 0;
$t58 = $l13;
if ($t58) { break 1; }
$t59 = ($l35 === 0);
if ($t59) { break 2; }
} while (false);
$l32 = __add64($l32, 1);
continue 2;
} while (false);
break;
}
F67::run(($l12 + 104) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, 0, $l32);
$t60 = __loadI64($l12 + 120);
__storeI64($l12 + 424, $t60);
$t61 = __loadI64($l12 + 112);
__storeI64($l12 + 416, $t61);
$t62 = __loadI64($l12 + 104);
__storeI64($l12 + 408, $t62);
F65::run(($l12 + 80) & 0xFFFFFFFF, ($l12 + 408) & 0xFFFFFFFF);
$t63 = __loadI64($l12 + 96);
$l33 = $t63;
$t64 = __loadI64($l12 + 88);
$l36 = $t64;
$t65 = __loadI32($l12 + 84);
$l13 = $t65;
$t66 = __loadI32($l12 + 80);
$l11 = $t66;
$t67 = __loadI64($l12 + 424);
$t68 = ($t67 < 1);
if ($t68) { break 2; }
F64::run(($l12 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
F65::run(($l12 + 128) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF);
$l32 = 0;
$t69 = __loadI64($l12 + 144);
$l33 = $t69;
$t70 = __loadI64($l12 + 136);
$l36 = $t70;
$t71 = __loadI32($l12 + 132);
$l13 = $t71;
$t72 = __loadI32($l12 + 128);
$l11 = $t72;
} while (false);
__storeI32($l12 + 792, $l11);
__storeI32($l12 + 796, $l13);
__storeI64($l12 + 800, $l36);
__storeI64($l12 + 808, $l33);
do {
do {
do {
$t73 = !__ltu64($l31, $l28);
if ($t73) { break 1; }
$t74 = __loadI64($l12 + 832);
$l31 = $t74;
$t75 = __loadI64($l12 + 824);
F67::run(($l12 + 56) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, __add64($l32, 1), (($l31 < -6917529027641081856)) ? ((__shru64($l31, 56)) & 31) : $t75);
$t76 = __loadI64($l12 + 72);
$l31 = $t76;
$t77 = __loadI64($l12 + 64);
$l28 = $t77;
$t78 = __loadI32($l12 + 60);
$l13 = $t78;
$t79 = __loadI32($l12 + 56);
$l11 = $t79;
do {
$t80 = __loadI64($l12 + 832);
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l12 + 816) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 400, $l31);
__storeI64($l12 + 392, $l28);
__storeI32($l12 + 388, $l13);
__storeI32($l12 + 384, $l11);
F65::run(($l12 + 32) & 0xFFFFFFFF, ($l12 + 384) & 0xFFFFFFFF);
$t82 = __loadI64($l12 + 48);
$l31 = $t82;
$t83 = __loadI64($l12 + 40);
$l28 = $t83;
$t84 = __loadI32($l12 + 36);
$l13 = $t84;
$t85 = __loadI32($l12 + 32);
$l11 = $t85;
$t86 = __loadI64($l12 + 400);
$t87 = ($t86 < 1);
if ($t87) { break 3; }
$l30 = ($l12 + 384) & 0xFFFFFFFF;
break 2;
} while (false);
$l28 = 0;
$l13 = 0;
$l11 = 1097345;
do {
$t88 = __loadI64($l12 + 832);
$t89 = ($t88 >= 1);
if ($t89) { break 1; }
$l31 = 0;
break 3;
} while (false);
$l30 = ($l12 + 816) & 0xFFFFFFFF;
$l31 = 0;
} while (false);
F64::run($l30);
} while (false);
__storeI64($l12 + 784, $l31);
__storeI64($l12 + 776, $l28);
__storeI32($l12 + 772, $l13);
__storeI32($l12 + 768, $l11);
do {
$t90 = __loadI32($l10 + 8);
$l13 = $t90;
$t91 = ($l13 < 1024);
if ($t91) { break 1; }
do {
$t92 = ($l31 < 1);
if ($t92) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
do {
$t93 = ($l33 < 1);
if ($t93) { break 1; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
do {
$t94 = __loadI64($l12 + 856);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadI6432U($l12 + 840);
F85::run($t96);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 26;
} while (false);
__storeI32($l10 + 8, ($l13 + 1) & 0xFFFFFFFF);
$t97 = __loadI64($l12 + 792);
__storeI64($l12 + 360, $t97);
$t98 = __loadI64($l12 + 800);
__storeI64($l12 + 368, $t98);
$t99 = __loadI64($l12 + 808);
$l31 = $t99;
__storeI64($l12 + 376, $l31);
do {
do {
$t100 = ($l31 > 0);
if ($t100) { break 1; }
$t101 = ($l31 !== -5764607523034234880);
if ($t101) { break 2; }
} while (false);
F73::run(($l12 + 360) & 0xFFFFFFFF);
$t102 = __loadI64($l12 + 376);
$l31 = $t102;
} while (false);
$t103 = F1570::run($l26, $l25, ($l12 + 360) & 0xFFFFFFFF);
$l13 = $t103;
do {
$t104 = ($l31 < 1);
if ($t104) { break 1; }
F64::run(($l12 + 360) & 0xFFFFFFFF);
} while (false);
do {
$t105 = (($l13 & 1) === 0);
if ($t105) { break 1; }
do {
$t106 = __loadI64($l12 + 784);
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
do {
$t108 = __loadI64($l12 + 856);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$t110 = __loadI6432U($l12 + 840);
F85::run($t110);
} while (false);
$t111 = __loadI64($l12 + 808);
__storeI64($l15 + 16, $t111);
$t112 = __loadI64($l12 + 800);
__storeI64($l15 + 8, $t112);
$t113 = __loadI64($l12 + 792);
__storeI64($l15, $t113);
do {
do {
$t114 = __loadI64($l12 + 352);
$l14 = $t114;
$t115 = ($l14 > 0);
if ($t115) { break 1; }
$t116 = ($l14 !== -5764607523034234880);
if ($t116) { break 2; }
} while (false);
F73::run($l15);
} while (false);
do {
$t117 = ($l33 < 1);
if ($t117) { break 1; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 328, 1);
do {
$t118 = __loadI328U($l9);
$t119 = ($t118 !== 1);
if ($t119) { break 1; }
F946::run($l9);
} while (false);
$t120 = __loadI64($l12 + 352);
__storeI64($l9 + 24, $t120);
$t121 = __loadI64($l12 + 344);
__storeI64($l9 + 16, $t121);
$t122 = __loadI64($l12 + 336);
__storeI64($l9 + 8, $t122);
$t123 = __loadI64($l12 + 328);
__storeI64($l9, $t123);
$l13 = 0;
break 26;
} while (false);
do {
do {
$t124 = ($l6 !== 4294967295);
if ($t124) { break 1; }
F1783::run(($l12 + 680) & 0xFFFFFFFF, $l2, $l3, ($l12 + 792) & 0xFFFFFFFF);
break 2;
} while (false);
F1784::run(($l12 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 736, 0);
do {
$t125 = __loadI328U($l12 + 680);
$t126 = ($t125 === 0);
if ($t126) { break 1; }
$t127 = __loadI64($l22 + 16);
__storeI64($l12 + 728, $t127);
$t128 = __loadI64($l22 + 8);
__storeI64($l12 + 720, $t128);
$t129 = __loadI64($l22);
__storeI64($l12 + 712, $t129);
$t130 = __loadI64($l8);
__storeI64($l12 + 304, $t130);
$t131 = __loadI64($l8 + 8);
__storeI64($l12 + 312, $t131);
$t132 = __loadI64($l8 + 16);
__storeI64($l12 + 320, $t132);
F1790::run(($l12 + 304) & 0xFFFFFFFF);
$t133 = __loadI64($l12 + 320);
__storeI64($l12 + 672, $t133);
$t134 = __loadI64($l12 + 312);
__storeI64($l12 + 664, $t134);
$t135 = __loadI64($l12 + 304);
__storeI64($l12 + 656, $t135);
$t136 = __loadI64($l12 + 808);
$l31 = $t136;
__storeI64($l12 + 296, $l31);
$t137 = __loadI64($l12 + 792);
__storeI64($l12 + 280, $t137);
$t138 = __loadI64($l12 + 800);
__storeI64($l12 + 288, $t138);
$t139 = ($l31 > 0);
if ($t139) { break 7; }
$t140 = ($l31 === -5764607523034234880);
if ($t140) { break 7; }
break 8;
} while (false);
$t141 = ($l33 < 1);
if ($t141) { break 8; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t142 = __loadI64($l10);
$l14 = $t142;
$t143 = __ltu64($l14, 65536);
if ($t143) { break 1; }
do {
$t144 = __loadI64($l12 + 856);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
$t146 = __loadI6432U($l12 + 840);
F85::run($t146);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 25;
} while (false);
__storeI64($l10, __add64($l14, 1));
$t147 = __loadI328U($l30);
F99::run(($l12 + 840) & 0xFFFFFFFF, $t147);
$l28 = __add64($l28, 1);
break 22;
} while (false);
$t148 = __loadI32($l12 + 840);
$l30 = $t148;
$t149 = __loadI64($l12 + 848);
$l14 = $t149;
F642::run(($l12 + 200) & 0xFFFFFFFF, (($l14 === 0)) ? 1298624 : $l30, $l14);
$t150 = __loadI32($l12 + 200);
$l13 = $t150;
$t151 = __loadI32($l12 + 204);
$l11 = $t151;
$t152 = __loadI64($l12 + 208);
$l14 = $t152;
$t153 = __loadI64($l12 + 216);
__storeI64($l0 + 24, $t153);
__storeI64($l0 + 16, $l14);
__storeI32($l0 + 12, $l11);
__storeI32($l0 + 8, $l13);
$l13 = 1;
$t154 = __loadI64($l12 + 856);
$t155 = ($t154 === 0);
if ($t155) { break 23; }
F85::run($l30);
break 23;
} while (false);
F99::run(($l12 + 840) & 0xFFFFFFFF, $l11);
$l28 = __add64($l28, 1);
$l27 = $l11;
continue 21;
} while (false);
F45::run(1745679537, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1745679537, 354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l12 + 280) & 0xFFFFFFFF);
} while (false);
$t156 = F74::run(($l12 + 656) & 0xFFFFFFFF, 24, 3491359075);
$l13 = $t156;
$t157 = __loadI64($l12 + 296);
__storeI64($l13 + 16, $t157);
$t158 = __loadI64($l12 + 288);
__storeI64($l13 + 8, $t158);
$t159 = __loadI64($l12 + 280);
__storeI64($l13, $t159);
F1788::run(($l12 + 248) & 0xFFFFFFFF, ($l12 + 712) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 656) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, $l10, $l17);
$t160 = __loadI32($l12 + 656);
$t161 = __loadI64($l12 + 664);
$t162 = __loadI64($l12 + 672);
F347::run($t160, $t161, $t162);
$t163 = __loadI64($l12 + 272);
__storeI64($l12 + 648, $t163);
$t164 = __loadI64($l12 + 264);
__storeI64($l12 + 640, $t164);
$t165 = __loadI64($l12 + 256);
__storeI64($l12 + 632, $t165);
$t166 = __loadI64($l12 + 248);
__storeI64($l12 + 624, $t166);
$t167 = ($l6 === 4294967295);
if ($t167) { break 3; }
$t168 = F1361::run(($l12 + 712) & 0xFFFFFFFF);
$l13 = $t168;
do {
$t169 = __loadI64($l12 + 728);
$t170 = ($t169 < 1);
if ($t170) { break 1; }
F64::run(($l12 + 712) & 0xFFFFFFFF);
} while (false);
$t171 = (($l13 & 1) === 0);
if ($t171) { break 2; }
$t172 = __loadI328U($l12 + 624);
$t173 = ($t172 === 0);
if ($t173) { break 5; }
F1791::run(($l12 + 8) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF, $l24);
$t174 = __loadI64($l12 + 24);
$l31 = $t174;
$t175 = __loadI64($l12 + 16);
$l28 = $t175;
$t176 = __loadI32($l12 + 12);
$l11 = $t176;
$t177 = __loadI32($l12 + 8);
$l13 = $t177;
do {
$t178 = __loadI328U($l12 + 624);
$t179 = ($t178 !== 1);
if ($t179) { break 1; }
F946::run(($l12 + 624) & 0xFFFFFFFF);
} while (false);
do {
$t180 = ($l33 < 1);
if ($t180) { break 1; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 604, $l11);
__storeI32($l12 + 600, $l13);
__storeI64($l12 + 616, $l31);
__storeI64($l12 + 608, $l28);
$l11 = (int)(($l31 < -6917529027641081856));
$t181 = ((($l11) ? ((__shru64($l31, 56)) & 31) : $l28) !== 19);
if ($t181) { break 4; }
$t182 = F21::run(($l11) ? (($l12 + 600) & 0xFFFFFFFF) : $l13, 1060322, 19);
$t183 = $t182;
if ($t183) { break 4; }
$t184 = ($l31 < 1);
if ($t184) { break 1; }
F64::run(($l12 + 600) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI328($l12 + 568, 0);
break 7;
} while (false);
$t185 = ($l33 < 1);
if ($t185) { break 5; }
break 4;
} while (false);
do {
$t186 = __loadI64($l12 + 728);
$t187 = ($t186 < 1);
if ($t187) { break 1; }
F64::run(($l12 + 712) & 0xFFFFFFFF);
} while (false);
$t188 = ($l33 >= 1);
if ($t188) { break 3; }
break 4;
} while (false);
$t189 = __loadI64($l12 + 600);
__storeI64($l23, $t189);
$t190 = __loadI64($l12 + 608);
__storeI64($l23 + 8, $t190);
$t191 = __loadI64($l12 + 616);
__storeI64($l23 + 16, $t191);
__storeI328($l12 + 568, 1);
$t192 = __loadI328U($l10 + 12);
$t193 = $t192;
if ($t193) { break 5; }
$t194 = __loadI328U($l12 + 736);
$l13 = $t194;
break 8;
} while (false);
$t195 = ($l33 < 1);
if ($t195) { break 2; }
} while (false);
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
$t196 = __loadI64($l12 + 648);
__storeI64($l12 + 592, $t196);
$t197 = __loadI64($l12 + 640);
__storeI64($l12 + 584, $t197);
$t198 = __loadI64($l12 + 632);
__storeI64($l12 + 576, $t198);
$t199 = __loadI64($l12 + 624);
$l31 = $t199;
__storeI64($l12 + 568, $l31);
$l11 = ($l31 & 0xFFFFFFFF);
} while (false);
$t200 = __loadI328U($l10 + 12);
$t201 = ($t200 === 0);
if ($t201) { break 3; }
$t202 = (($l11 & 255) !== 1);
if ($t202) { break 2; }
} while (false);
F946::run(($l12 + 568) & 0xFFFFFFFF);
} while (false);
do {
$t203 = __loadI328U($l12 + 736);
$t204 = ($t203 !== 1);
if ($t204) { break 1; }
F946::run(($l12 + 736) & 0xFFFFFFFF);
} while (false);
do {
$t205 = __loadI64($l12 + 784);
$t206 = ($t205 < 1);
if ($t206) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
$t207 = __loadI64($l12 + 856);
$t208 = ($t207 === 0);
if ($t208) { break 8; }
$t209 = __loadI6432U($l12 + 840);
F85::run($t209);
break 8;
} while (false);
$t210 = __loadI328U($l12 + 736);
$l13 = $t210;
$t211 = (($l11 & 255) === 0);
if ($t211) { break 2; }
} while (false);
do {
$t212 = (($l13 & 255) !== 1);
if ($t212) { break 1; }
F946::run(($l12 + 736) & 0xFFFFFFFF);
} while (false);
do {
$t213 = __loadI64($l12 + 784);
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
$t215 = __loadI64($l23 + 16);
$l28 = $t215;
__storeI64($l12 + 560, $l28);
$t216 = __loadI64($l23 + 8);
$l31 = $t216;
__storeI64($l12 + 552, $l31);
$t217 = __loadI64($l23);
__storeI64($l12 + 544, $t217);
do {
do {
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? ((__shru64($l28, 56)) & 31) : $l31;
$t218 = __ltu64(65536, $l31);
if ($t218) { break 1; }
$t219 = __loadI64($l10);
$l33 = $t219;
$t220 = !__ltu64((__sub64(65536, $l31)), $l33);
if ($t220) { break 2; }
} while (false);
do {
$t221 = ($l28 < 1);
if ($t221) { break 1; }
F64::run(($l12 + 544) & 0xFFFFFFFF);
} while (false);
do {
$t222 = __loadI64($l12 + 856);
$t223 = ($t222 === 0);
if ($t223) { break 1; }
$t224 = __loadI6432U($l12 + 840);
F85::run($t224);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 7;
} while (false);
__storeI64($l10, __add64($l33, $l31));
$t225 = __loadI32($l12 + 544);
F98::run(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 544) & 0xFFFFFFFF) : $t225, $l31);
$t226 = __loadI64($l12 + 560);
$t227 = ($t226 < 1);
if ($t227) { break 3; }
$l13 = ($l12 + 544) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t228 = (($l13 & 255) === 0);
if ($t228) { break 1; }
$t229 = __loadI64($l21);
__storeI64($l12 + 224, $t229);
$t230 = __loadI64($l21 + 8);
__storeI64($l12 + 232, $t230);
$t231 = __loadI64($l21 + 16);
$l31 = $t231;
__storeI64($l12 + 240, $l31);
$t232 = __loadI64($l12 + 760);
$l28 = $t232;
do {
do {
$t233 = ($l31 > 0);
if ($t233) { break 1; }
$t234 = ($l31 !== -5764607523034234880);
if ($t234) { break 2; }
} while (false);
F73::run(($l12 + 224) & 0xFFFFFFFF);
$t235 = __loadI64($l12 + 240);
$l31 = $t235;
} while (false);
$t236 = F1570::run($l26, $l25, ($l12 + 224) & 0xFFFFFFFF);
$l13 = $t236;
do {
$t237 = ($l31 < 1);
if ($t237) { break 1; }
F64::run(($l12 + 224) & 0xFFFFFFFF);
} while (false);
do {
$t238 = (($l13 & 1) === 0);
if ($t238) { break 1; }
do {
$t239 = __loadI64($l12 + 784);
$t240 = ($t239 < 1);
if ($t240) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
do {
$t241 = __loadI64($l12 + 856);
$t242 = ($t241 === 0);
if ($t242) { break 1; }
$t243 = __loadI6432U($l12 + 840);
F85::run($t243);
} while (false);
$t244 = __loadI64($l21 + 16);
__storeI64($l12 + 271, $t244);
$t245 = __loadI64($l21 + 8);
__storeI64($l12 + 263, $t245);
$t246 = __loadI64($l21);
__storeI64($l12 + 255, $t246);
do {
$t247 = __loadI328U($l9);
$t248 = ($t247 !== 1);
if ($t248) { break 1; }
F946::run($l9);
} while (false);
__storeI328($l9, 1);
$t249 = __loadI64($l12 + 248);
__storeI64($l9 + 1, $t249);
$t250 = __loadI64($l12 + 256);
__storeI64($l9 + 9, $t250);
$t251 = __loadI64($l12 + 264);
__storeI64($l9 + 17, $t251);
$t252 = __loadI64($l12 + 271);
__storeI64($l9 + 24, $t252);
$l13 = 0;
break 7;
} while (false);
$t253 = ($l28 < 1);
if ($t253) { break 1; }
F64::run($l21);
} while (false);
do {
do {
do {
$t254 = $l29;
if ($t254) { break 1; }
__storeI328($l12 + 512, 0);
F1788::run(($l12 + 456) & 0xFFFFFFFF, ($l12 + 768) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 512) & 0xFFFFFFFF, $l10, $l17);
do {
$t255 = __loadI64($l12 + 784);
$t256 = ($t255 < 1);
if ($t256) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
$t257 = __loadI328U($l12 + 456);
$t258 = ($t257 === 0);
if ($t258) { break 2; }
do {
$t259 = __loadI328U($l12 + 512);
$t260 = ($t259 !== 1);
if ($t260) { break 1; }
F946::run(($l12 + 512) & 0xFFFFFFFF);
} while (false);
$t261 = __loadI64($l20 + 16);
$l28 = $t261;
__storeI64($l12 + 504, $l28);
$t262 = __loadI64($l20 + 8);
$l31 = $t262;
__storeI64($l12 + 496, $l31);
$t263 = __loadI64($l20);
__storeI64($l12 + 488, $t263);
do {
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? ((__shru64($l28, 56)) & 31) : $l31;
$t264 = __ltu64(65536, $l31);
if ($t264) { break 1; }
$t265 = __loadI64($l10);
$l33 = $t265;
$t266 = !__ltu64((__sub64(65536, $l31)), $l33);
if ($t266) { break 4; }
} while (false);
do {
$t267 = ($l28 < 1);
if ($t267) { break 1; }
F64::run(($l12 + 488) & 0xFFFFFFFF);
} while (false);
do {
$t268 = __loadI64($l12 + 856);
$t269 = ($t268 === 0);
if ($t269) { break 1; }
$t270 = __loadI6432U($l12 + 840);
F85::run($t270);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 8;
} while (false);
do {
$t271 = __loadI64($l12 + 784);
$t272 = ($t271 < 1);
if ($t272) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
$t273 = __loadI64($l12 + 856);
$t274 = ($t273 === 0);
if ($t274) { break 7; }
$t275 = __loadI6432U($l12 + 840);
F85::run($t275);
break 7;
} while (false);
do {
$t276 = __loadI64($l12 + 856);
$t277 = ($t276 === 0);
if ($t277) { break 1; }
$t278 = __loadI6432U($l12 + 840);
F85::run($t278);
} while (false);
$l13 = 0;
$t279 = __loadI328U($l12 + 512);
$t280 = ($t279 === 0);
if ($t280) { break 6; }
$t281 = __loadI64($l12 + 536);
__storeI64($l12 + 271, $t281);
$t282 = __loadI64($l12 + 528);
__storeI64($l12 + 263, $t282);
$t283 = __loadI64($l12 + 520);
__storeI64($l12 + 255, $t283);
do {
$t284 = __loadI328U($l9);
$t285 = ($t284 !== 1);
if ($t285) { break 1; }
F946::run($l9);
} while (false);
__storeI328($l9, 1);
$t286 = __loadI64($l12 + 248);
__storeI64($l9 + 1, $t286);
$t287 = __loadI64($l12 + 256);
__storeI64($l9 + 9, $t287);
$t288 = __loadI64($l12 + 264);
__storeI64($l9 + 17, $t288);
$t289 = __loadI64($l12 + 271);
__storeI64($l9 + 24, $t289);
break 6;
} while (false);
__storeI64($l10, __add64($l33, $l31));
$t290 = __loadI32($l12 + 488);
F98::run(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 488) & 0xFFFFFFFF) : $t290, $l31);
$t291 = __loadI64($l12 + 504);
$t292 = ($t291 < 1);
if ($t292) { break 2; }
$l13 = ($l12 + 488) & 0xFFFFFFFF;
} while (false);
F64::run($l13);
} while (false);
$l28 = __add64($l14, 1);
$t293 = ($l28 !== 0);
if ($t293) { break 1; }
F45::run(1745679537, 647);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = 0;
continue 1;
}
} while (false);
__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 864) & 0xFFFFFFFF;
}
}
