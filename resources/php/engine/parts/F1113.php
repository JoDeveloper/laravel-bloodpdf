<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1113 {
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
$l44 = 0;
$l45 = 0;
$l6 = ($__bloodpdfEngineG0 - 4592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l1 + 2184) & 0xFFFFFFFF;
$l8 = ($l1 + 2312) & 0xFFFFFFFF;
$l9 = ($l1 + 1360) & 0xFFFFFFFF;
$l10 = ($l6 + 1112) & 0xFFFFFFFF;
$l11 = (($l6 + 4496) & 0xFFFFFFFF) | 4;
$l12 = (($l6 + 1488) & 0xFFFFFFFF) | 4;
$l13 = (($l6 + 1536) & 0xFFFFFFFF) | 4;
$l14 = ($l6 + 1088) & 0xFFFFFFFF;
$l15 = ((($l6 + 1032) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l16 = ((($l6 + 1032) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l6 + 1192) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = (($l6 + 4544) & 0xFFFFFFFF);
$l19 = (($l6 + 4568) & 0xFFFFFFFF);
$l20 = (($l6 + 1440) & 0xFFFFFFFF);
$l21 = (($l6 + 1416) & 0xFFFFFFFF);
$l22 = (($l6 + 1392) & 0xFFFFFFFF);
$l23 = (($l6 + 1344) & 0xFFFFFFFF);
$l24 = (($l6 + 1368) & 0xFFFFFFFF);
$l25 = (($l6 + 1320) & 0xFFFFFFFF);
$l26 = (($l6 + 1296) & 0xFFFFFFFF);
$l27 = (($l6 + 1272) & 0xFFFFFFFF);
$l28 = (($l6 + 1248) & 0xFFFFFFFF);
$l29 = 0;
$l30 = 309776;
$l31 = 0;
$l32 = 0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = $l33;
$l35 = $l32;
$l36 = $l31;
$l37 = $l30;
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
$t0 = ($l29 === $l4);
if ($t0) { break 1; }
$l38 = ($l29 & 0xFFFFFFFF);
do {
$t1 = __loadI328U($l1 + 3295);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
F1114::run(($l6 + 728) & 0xFFFFFFFF, ($l3 + (__mul32($l38, 112))) & 0xFFFFFFFF);
$t3 = __loadI64($l6 + 744);
$l32 = $t3;
__storeI64($l6 + 1160, $l32);
$t4 = __loadI64($l6 + 736);
$l33 = $t4;
__storeI64($l6 + 1152, $l33);
$t5 = __loadI64($l6 + 728);
__storeI64($l6 + 1144, $t5);
$l33 = (($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33;
do {
$t6 = ($l32 < 1);
if ($t6) { break 1; }
F61::run(($l6 + 1144) & 0xFFFFFFFF);
} while (false);
$t7 = ($l33 === 0);
if ($t7) { break 1; }
__storeI328($l1 + 3296, 1);
} while (false);
$l29 = __add64($l29, 1);
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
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
$l39 = ($l3 + (__mul32($l38, 112))) & 0xFFFFFFFF;
$t8 = __loadI328U($l39);
$t9 = $t8;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 5; } elseif ($t9 === 2) { break 5; } elseif ($t9 === 3) { break 2; } elseif ($t9 === 4) { continue 35; } elseif ($t9 === 5) { break 6; } elseif ($t9 === 6) { break 3; } elseif ($t9 === 7) { break 7; } elseif ($t9 === 8) { break 8; } elseif ($t9 === 9) { break 9; } elseif ($t9 === 10) { break 10; } elseif ($t9 === 11) { continue 35; } elseif ($t9 === 12) { break 4; } elseif ($t9 === 13) { break 4; } elseif ($t9 === 14) { break 4; } elseif ($t9 === 15) { continue 35; } else { break 1; }
} while (false);
$t10 = __loadI32($l39 + 8);
$t11 = __loadI64($l39 + 24);
$l40 = $t11;
$l38 = (int)(($l40 < -6917529027641081856));
$l41 = ($l38) ? (($l39 + 8) & 0xFFFFFFFF) : $t10;
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
$t12 = __loadI64($l39 + 16);
$l40 = ($l38) ? ((__shru64($l40, 56)) & 31) : $t12;
$t13 = ($l40 === 0);
if ($t13) { continue 34; }
do {
$t14 = ($l37 === 0);
if ($t14) { break 1; }
$t15 = ($l34 < 1);
if ($t15) { break 1; }
$t16 = __ltu64($l34, $l35);
if ($t16) { break 1; }
$t17 = __ltu64((__sub64($l34, $l35)), $l40);
if ($t17) { break 1; }
do {
$l30 = ($l40 & 0xFFFFFFFF);
$t18 = ($l30 === 0);
if ($t18) { break 1; }
__copy($__bloodpdfEngineM, ($l37 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l41, $l30);
} while (false);
$l32 = __add64($l40, $l35);
break 34;
} while (false);
__storeI64($l6 + 1456, $l34);
__storeI64($l6 + 1448, $l35);
__storeI32($l6 + 1444, $l36);
__storeI32($l6 + 1440, $l37);
F265::run($l6, $l20, $l41, $l40, 814413237);
$t19 = __loadI64($l6 + 16);
$l33 = $t19;
$t20 = __loadI64($l6 + 8);
$l32 = $t20;
$t21 = __loadI32($l6 + 4);
$l31 = $t21;
$t22 = __loadI32($l6);
$l30 = $t22;
continue 34;
} while (false);
F157::run(($l6 + 1192) & 0xFFFFFFFF, $l9, $l5, ($l39 + 8) & 0xFFFFFFFF);
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
$t23 = __loadI328U($l6 + 1192);
$t24 = ($t23 === 0);
if ($t24) { continue 33; }
$t25 = __loadI64($l17 + 16);
$l32 = $t25;
__storeI64($l6 + 1240, $l32);
$t26 = __loadI64($l17 + 8);
$l33 = $t26;
__storeI64($l6 + 1232, $l33);
$t27 = __loadI64($l17);
$l40 = $t27;
__storeI64($l6 + 1224, $l40);
$l30 = (int)(($l32 < -6917529027641081856));
$l32 = ($l30) ? ((__shru64($l32, 56)) & 31) : $l33;
$t28 = (((int)(($l32 === 0))) === 0);
if ($t28) { break 30; }
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
break 31;
} while (false);
$t29 = __loadI328U($l39 + 56);
$l41 = $t29;
F1106::run(($l6 + 1168) & 0xFFFFFFFF, $l1, ($l39 + 8) & 0xFFFFFFFF);
$l42 = ($l39 + 32) & 0xFFFFFFFF;
$l40 = 0;
$l38 = 0;
$t30 = __loadI64($l6 + 1176);
$l43 = $t30;
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t31 = ($l43 === $l40);
if ($t31) { break 1; }
$t32 = ($l40 === 0);
if ($t32) { break 3; }
$t33 = __loadI64($l39 + 48);
$l34 = $t33;
$t34 = __loadI64($l39 + 40);
$l37 = (int)(($l34 < -6917529027641081856));
$l34 = ($l37) ? ((__shru64($l34, 56)) & 31) : $t34;
$t35 = ($l34 === 0);
if ($t35) { break 3; }
$t36 = __loadI32($l39 + 32);
$l37 = ($l37) ? $l42 : $t36;
$t37 = ($l30 === 0);
if ($t37) { break 2; }
$t38 = ($l33 < 1);
if ($t38) { break 2; }
$t39 = __ltu64($l33, $l32);
if ($t39) { break 2; }
$t40 = __ltu64((__sub64($l33, $l32)), $l34);
if ($t40) { break 2; }
do {
$l36 = ($l34 & 0xFFFFFFFF);
$t41 = ($l36 === 0);
if ($t41) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l37, $l36);
} while (false);
$l32 = __add64($l34, $l32);
break 3;
} while (false);
$t42 = __loadI64($l6 + 1184);
$t43 = ($t42 === 0);
if ($t43) { continue 35; }
$t44 = __loadI6432U($l6 + 1168);
F70::run($t44);
continue 35;
} while (false);
__storeI64($l6 + 1384, $l33);
__storeI64($l6 + 1376, $l32);
__storeI32($l6 + 1372, $l31);
__storeI32($l6 + 1368, $l30);
F265::run(($l6 + 144) & 0xFFFFFFFF, $l24, $l37, $l34, 814413237);
$t45 = __loadI64($l6 + 160);
$l33 = $t45;
$t46 = __loadI64($l6 + 152);
$l32 = $t46;
$t47 = __loadI32($l6 + 148);
$l31 = $t47;
$t48 = __loadI32($l6 + 144);
$l30 = $t48;
} while (false);
$t49 = __loadI32($l6 + 1168);
$t50 = __loadI32((($t49 + $l38) & 0xFFFFFFFF));
F764::run(($l6 + 120) & 0xFFFFFFFF, $l41, $t50);
$t51 = __loadI64($l6 + 136);
$l34 = $t51;
__storeI64($l6 + 976, $l34);
$t52 = __loadI64($l6 + 128);
$l35 = $t52;
__storeI64($l6 + 968, $l35);
$t53 = __loadI32($l6 + 124);
$l36 = $t53;
__storeI32($l6 + 964, $l36);
$t54 = __loadI32($l6 + 120);
$l37 = $t54;
__storeI32($l6 + 960, $l37);
do {
do {
$t55 = ((int)(($l33 !== (PHP_INT_MIN)))) & ((int)((($l33 | $l32) !== 0)));
if ($t55) { break 1; }
$t56 = !__ltu64($l34, -6917529027641081856);
if ($t56) { break 1; }
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
break 2;
} while (false);
do {
$l36 = (int)(($l34 < -6917529027641081856));
$l35 = ($l36) ? ((__shru64($l34, 56)) & 31) : $l35;
$t57 = ($l35 === 0);
if ($t57) { break 1; }
$l37 = ($l36) ? (($l6 + 960) & 0xFFFFFFFF) : $l37;
do {
$t58 = ($l30 === 0);
if ($t58) { break 1; }
$t59 = ($l33 < 1);
if ($t59) { break 1; }
$t60 = __ltu64($l33, $l32);
if ($t60) { break 1; }
$t61 = __ltu64((__sub64($l33, $l32)), $l35);
if ($t61) { break 1; }
do {
$l36 = ($l35 & 0xFFFFFFFF);
$t62 = ($l36 === 0);
if ($t62) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l37, $l36);
} while (false);
$l32 = __add64($l35, $l32);
break 2;
} while (false);
__storeI64($l6 + 1360, $l33);
__storeI64($l6 + 1352, $l32);
__storeI32($l6 + 1348, $l31);
__storeI32($l6 + 1344, $l30);
F265::run(($l6 + 96) & 0xFFFFFFFF, $l23, $l37, $l35, 814413237);
$t63 = __loadI64($l6 + 112);
$l33 = $t63;
$t64 = __loadI64($l6 + 104);
$l32 = $t64;
$t65 = __loadI32($l6 + 100);
$l31 = $t65;
$t66 = __loadI32($l6 + 96);
$l30 = $t66;
} while (false);
$t67 = ($l34 < 1);
if ($t67) { break 1; }
$t68 = __loadI64($l6 + 976);
$t69 = ($t68 < 1);
if ($t69) { break 1; }
F61::run(($l6 + 960) & 0xFFFFFFFF);
} while (false);
$l40 = __add64($l40, 1);
$l38 = ($l38 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 800) & 0xFFFFFFFF, $l39, 112);
F1115::run(($l6 + 800) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 1032) & 0xFFFFFFFF, ($l6 + 800) & 0xFFFFFFFF, 112);
do {
do {
do {
$t70 = __loadI328U($l6 + 1032);
$t71 = ($t70 + 4294967284) & 0xFFFFFFFF;
if ($t71 === 0) { break 1; } elseif ($t71 === 1) { break 2; } elseif ($t71 === 2) { break 3; } else { break 15; }
} while (false);
$t72 = __loadI328U($l6 + 1112);
$l30 = $t72;
F1116::run(($l6 + 336) & 0xFFFFFFFF, $l9, $l5, $l16, $l15);
$t73 = __loadI64($l6 + 352);
$l32 = $t73;
__storeI64($l6 + 1576, $l32);
$t74 = __loadI64($l6 + 344);
$l33 = $t74;
__storeI64($l6 + 1568, $l33);
$t75 = __loadI64($l6 + 336);
__storeI64($l6 + 1560, $t75);
$t76 = (((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33) === 0);
if ($t76) { break 20; }
__storeI64($l6 + 1528, 0);
__storeI64($l6 + 1520, 4);
__storeI32($l6 + 1516, 0);
__storeI32($l6 + 1512, 271241);
do {
$t77 = F674::run($l14, ($l6 + 1512) & 0xFFFFFFFF);
$t78 = (($t77 & 1) === 0);
if ($t78) { break 1; }
$t79 = F492::run($l7, ($l6 + 1560) & 0xFFFFFFFF);
$l33 = $t79;
$l38 = ((__shru64($l33, 32)) & 0xFFFFFFFF);
do {
$t80 = ($l32 < 1);
if ($t80) { break 1; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
} while (false);
F764::run(($l6 + 288) & 0xFFFFFFFF, $l30, ((($l33 & 255) === 0)) ? 0 : $l38);
$t81 = __loadI64($l6 + 304);
$l33 = $t81;
$t82 = __loadI64($l6 + 296);
$l32 = $t82;
$t83 = __loadI32($l6 + 292);
$l38 = $t83;
$t84 = __loadI32($l6 + 288);
$l30 = $t84;
break 23;
} while (false);
F1117::run($l1);
$t85 = F492::run($l8, ($l6 + 1560) & 0xFFFFFFFF);
$l33 = $t85;
do {
$t86 = ($l32 < 1);
if ($t86) { break 1; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
} while (false);
$t87 = (($l33 & 255) !== 1);
if ($t87) { break 14; }
F1118::run(($l6 + 4520) & 0xFFFFFFFF, $l9, $l1, ((__shru64($l33, 32)) & 0xFFFFFFFF), $l14);
do {
do {
do {
$t88 = __loadI64($l6 + 4528);
$l32 = $t88;
$t89 = ($l32 === 0);
if ($t89) { break 1; }
$t90 = __loadI32($l6 + 4520);
$l39 = $t90;
$t91 = __loadI32((((($l39 + (((($l32 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l38 = $t91;
$t92 = __loadI64($l6 + 4536);
$t93 = (((int)(($t92 === 0))) === 0);
if ($t93) { break 2; }
break 3;
} while (false);
$l38 = 0;
$t94 = __loadI64($l6 + 4536);
$t95 = ($t94 === 0);
if ($t95) { break 2; }
$t96 = __loadI32($l6 + 4520);
$l39 = $t96;
} while (false);
F70::run($l39);
} while (false);
F764::run(($l6 + 312) & 0xFFFFFFFF, $l30, $l38);
$t97 = __loadI64($l6 + 328);
$l33 = $t97;
$t98 = __loadI64($l6 + 320);
$l32 = $t98;
$t99 = __loadI32($l6 + 316);
$l38 = $t99;
$t100 = __loadI32($l6 + 312);
$l30 = $t100;
break 22;
} while (false);
$t101 = __loadI328U($l6 + 1136);
$l39 = $t101;
F1116::run(($l6 + 456) & 0xFFFFFFFF, $l9, $l5, $l16, $l15);
$t102 = __loadI64($l6 + 472);
$l32 = $t102;
__storeI64($l6 + 1576, $l32);
$t103 = __loadI64($l6 + 464);
$l33 = $t103;
__storeI64($l6 + 1568, $l33);
$t104 = __loadI64($l6 + 456);
__storeI64($l6 + 1560, $t104);
$t105 = (((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33) === 0);
if ($t105) { break 18; }
__storeI64($l6 + 1528, 0);
__storeI64($l6 + 1520, 4);
__storeI32($l6 + 1516, 0);
__storeI32($l6 + 1512, 271241);
do {
$t106 = F674::run($l14, ($l6 + 1512) & 0xFFFFFFFF);
$t107 = (($t106 & 1) === 0);
if ($t107) { break 1; }
$t108 = F492::run($l7, ($l6 + 1560) & 0xFFFFFFFF);
$l33 = $t108;
$l30 = ((__shru64($l33, 32)) & 0xFFFFFFFF);
do {
$t109 = ($l32 < 1);
if ($t109) { break 1; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
} while (false);
F764::run(($l6 + 360) & 0xFFFFFFFF, $l39, ((($l33 & 255) === 0)) ? 0 : $l30);
$t110 = __loadI64($l6 + 376);
$l33 = $t110;
$t111 = __loadI64($l6 + 368);
$l32 = $t111;
$t112 = __loadI32($l6 + 364);
$l38 = $t112;
$t113 = __loadI32($l6 + 360);
$l30 = $t113;
break 22;
} while (false);
F1117::run($l1);
$t114 = F492::run($l8, ($l6 + 1560) & 0xFFFFFFFF);
$l33 = $t114;
do {
$t115 = ($l32 < 1);
if ($t115) { break 1; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
} while (false);
$t116 = (($l33 & 255) !== 1);
if ($t116) { break 13; }
F1118::run(($l6 + 4520) & 0xFFFFFFFF, $l9, $l1, ((__shru64($l33, 32)) & 0xFFFFFFFF), $l14);
$l30 = 309776;
$l32 = 0;
$l38 = 0;
$t117 = __loadI64($l6 + 4528);
$l44 = $t117;
$l31 = 0;
$l40 = 0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t118 = ($l44 === $l40);
if ($t118) { break 1; }
$t119 = ($l40 === 0);
if ($t119) { break 3; }
$t120 = __loadI64($l6 + 1128);
$l43 = $t120;
$t121 = __loadI64($l6 + 1120);
$l41 = (int)(($l43 < -6917529027641081856));
$l43 = ($l41) ? ((__shru64($l43, 56)) & 31) : $t121;
$t122 = ($l43 === 0);
if ($t122) { break 3; }
$t123 = __loadI32($l6 + 1112);
$l41 = ($l41) ? $l10 : $t123;
$t124 = ($l30 === 0);
if ($t124) { break 2; }
$t125 = ($l33 < 1);
if ($t125) { break 2; }
$t126 = __ltu64($l33, $l32);
if ($t126) { break 2; }
$t127 = __ltu64((__sub64($l33, $l32)), $l43);
if ($t127) { break 2; }
do {
$l42 = ($l43 & 0xFFFFFFFF);
$t128 = ($l42 === 0);
if ($t128) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l41, $l42);
} while (false);
$l32 = __add64($l43, $l32);
break 3;
} while (false);
$t129 = __loadI64($l6 + 4536);
$t130 = ($t129 === 0);
if ($t130) { break 24; }
$t131 = __loadI6432U($l6 + 4520);
F70::run($t131);
break 24;
} while (false);
__storeI64($l6 + 4584, $l33);
__storeI64($l6 + 4576, $l32);
__storeI32($l6 + 4572, $l38);
__storeI32($l6 + 4568, $l30);
F265::run(($l6 + 432) & 0xFFFFFFFF, $l19, $l41, $l43, 2494144429);
$t132 = __loadI64($l6 + 448);
$l33 = $t132;
$t133 = __loadI64($l6 + 440);
$l32 = $t133;
$t134 = __loadI32($l6 + 436);
$l38 = $t134;
$t135 = __loadI32($l6 + 432);
$l30 = $t135;
} while (false);
$t136 = __loadI32($l6 + 4520);
$t137 = __loadI32((($t136 + $l31) & 0xFFFFFFFF));
F764::run(($l6 + 408) & 0xFFFFFFFF, $l39, $t137);
$t138 = __loadI64($l6 + 424);
$l43 = $t138;
__storeI64($l6 + 1480, $l43);
$t139 = __loadI64($l6 + 416);
$l45 = $t139;
__storeI64($l6 + 1472, $l45);
$t140 = __loadI32($l6 + 412);
$l42 = $t140;
__storeI32($l6 + 1468, $l42);
$t141 = __loadI32($l6 + 408);
$l41 = $t141;
__storeI32($l6 + 1464, $l41);
do {
do {
$t142 = ((int)(($l33 !== (PHP_INT_MIN)))) & ((int)((($l33 | $l32) !== 0)));
if ($t142) { break 1; }
$t143 = !__ltu64($l43, -6917529027641081856);
if ($t143) { break 1; }
$l30 = $l41;
$l38 = $l42;
$l32 = $l45;
$l33 = $l43;
break 2;
} while (false);
do {
$l42 = (int)(($l43 < -6917529027641081856));
$l45 = ($l42) ? ((__shru64($l43, 56)) & 31) : $l45;
$t144 = ($l45 === 0);
if ($t144) { break 1; }
$l41 = ($l42) ? (($l6 + 1464) & 0xFFFFFFFF) : $l41;
do {
$t145 = ($l30 === 0);
if ($t145) { break 1; }
$t146 = ($l33 < 1);
if ($t146) { break 1; }
$t147 = __ltu64($l33, $l32);
if ($t147) { break 1; }
$t148 = __ltu64((__sub64($l33, $l32)), $l45);
if ($t148) { break 1; }
do {
$l42 = ($l45 & 0xFFFFFFFF);
$t149 = ($l42 === 0);
if ($t149) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l41, $l42);
} while (false);
$l32 = __add64($l45, $l32);
break 2;
} while (false);
__storeI64($l6 + 4560, $l33);
__storeI64($l6 + 4552, $l32);
__storeI32($l6 + 4548, $l38);
__storeI32($l6 + 4544, $l30);
F265::run(($l6 + 384) & 0xFFFFFFFF, $l18, $l41, $l45, 2494144429);
$t150 = __loadI64($l6 + 400);
$l33 = $t150;
$t151 = __loadI64($l6 + 392);
$l32 = $t151;
$t152 = __loadI32($l6 + 388);
$l38 = $t152;
$t153 = __loadI32($l6 + 384);
$l30 = $t153;
} while (false);
$t154 = ($l43 < 1);
if ($t154) { break 1; }
$t155 = __loadI64($l6 + 1480);
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F61::run(($l6 + 1464) & 0xFFFFFFFF);
} while (false);
$l40 = __add64($l40, 1);
$l31 = ($l31 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t157 = __loadI328U($l6 + 1088);
$l30 = $t157;
F1116::run(($l6 + 632) & 0xFFFFFFFF, $l9, $l5, $l16, $l15);
$t158 = __loadI64($l6 + 648);
$l32 = $t158;
__storeI64($l6 + 4536, $l32);
$t159 = __loadI64($l6 + 640);
$l33 = $t159;
__storeI64($l6 + 4528, $l33);
$t160 = __loadI64($l6 + 632);
__storeI64($l6 + 4520, $t160);
$t161 = (((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33) === 0);
if ($t161) { break 16; }
F1117::run($l1);
$t162 = F492::run($l8, ($l6 + 4520) & 0xFFFFFFFF);
$l33 = $t162;
do {
$t163 = ($l32 < 1);
if ($t163) { break 1; }
F61::run(($l6 + 4520) & 0xFFFFFFFF);
} while (false);
do {
$t164 = (($l33 & 255) === 1);
if ($t164) { break 1; }
$l32 = 0;
$l38 = 0;
$l30 = 309776;
$l33 = 0;
break 21;
} while (false);
$l38 = ((__shru64($l33, 32)) & 0xFFFFFFFF);
do {
$t165 = $l30;
if ($t165 === 0) { break 10; } elseif ($t165 === 1) { break 1; } elseif ($t165 === 2) { break 12; } elseif ($t165 === 3) { break 11; } else { break 10; }
} while (false);
F145::run(($l6 + 528) & 0xFFFFFFFF, $l1, $l38);
$t166 = __loadI64($l6 + 528);
$l32 = $t166;
$t167 = (($l32 & 255) === 1);
if ($t167) { break 14; }
break 12;
} while (false);
F1114::run(($l6 + 704) & 0xFFFFFFFF, $l39);
$t168 = __loadI64($l6 + 720);
$l32 = $t168;
__storeI64($l6 + 1024, $l32);
$t169 = __loadI64($l6 + 712);
__storeI64($l6 + 1016, $t169);
$t170 = __loadI64($l6 + 704);
__storeI64($l6 + 1008, $t170);
$t171 = __loadI64($l1 + 3228);
$t172 = __loadI32($l1 + 3236);
$t173 = F1105::run($t171, $t172, ($l6 + 1008) & 0xFFFFFFFF);
$l40 = $t173;
do {
$t174 = ($l32 < 1);
if ($t174) { break 1; }
F61::run(($l6 + 1008) & 0xFFFFFFFF);
} while (false);
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
$t175 = (($l40 & 255) !== 1);
if ($t175) { continue 30; }
F1119::run(($l6 + 680) & 0xFFFFFFFF, ((__shru64($l40, 32)) & 0xFFFFFFFF));
$t176 = __loadI64($l6 + 696);
$l40 = $t176;
__storeI64($l6 + 768, $l40);
$t177 = __loadI64($l6 + 688);
$l32 = $t177;
__storeI64($l6 + 760, $l32);
$t178 = __loadI32($l6 + 684);
$l31 = $t178;
__storeI32($l6 + 756, $l31);
$t179 = __loadI32($l6 + 680);
$l30 = $t179;
__storeI32($l6 + 752, $l30);
$t180 = ((int)(($l34 !== (PHP_INT_MIN)))) & ((int)((($l34 | $l35) !== 0)));
if ($t180) { break 7; }
$l33 = $l40;
$t181 = __ltu64($l40, -6917529027641081856);
if ($t181) { continue 30; }
break 7;
} while (false);
$t182 = __loadI328U($l39 + 32);
$t183 = F1104::run($l1, ($l39 + 8) & 0xFFFFFFFF);
F764::run(($l6 + 72) & 0xFFFFFFFF, $t182, $t183);
$t184 = __loadI64($l6 + 88);
$l40 = $t184;
__storeI64($l6 + 1000, $l40);
$t185 = __loadI64($l6 + 80);
$l32 = $t185;
__storeI64($l6 + 992, $l32);
$t186 = __loadI32($l6 + 76);
$l31 = $t186;
__storeI32($l6 + 988, $l31);
$t187 = __loadI32($l6 + 72);
$l30 = $t187;
__storeI32($l6 + 984, $l30);
$t188 = ((int)(($l34 !== (PHP_INT_MIN)))) & ((int)((($l34 | $l35) !== 0)));
if ($t188) { break 25; }
$l33 = $l40;
$t189 = __ltu64($l40, -6917529027641081856);
if ($t189) { continue 29; }
break 25;
} while (false);
$t190 = __loadI32($l1 + 3248);
F1120::run(($l6 + 192) & 0xFFFFFFFF, $l2, $t190, 1);
$t191 = __loadI64($l6 + 208);
$l33 = $t191;
__storeI64($l6 + 952, $l33);
$t192 = __loadI64($l6 + 200);
$l32 = $t192;
__storeI64($l6 + 944, $l32);
$t193 = __loadI32($l6 + 196);
$l38 = $t193;
__storeI32($l6 + 940, $l38);
$t194 = __loadI32($l6 + 192);
$l30 = $t194;
__storeI32($l6 + 936, $l30);
$t195 = ((int)(($l34 !== (PHP_INT_MIN)))) & ((int)((($l34 | $l35) !== 0)));
if ($t195) { break 22; }
$t196 = !__ltu64($l33, -6917529027641081856);
if ($t196) { break 22; }
$l37 = $l30;
$l36 = $l38;
$l34 = $l33;
break 23;
} while (false);
$t197 = __loadI32($l1 + 3248);
$l30 = $t197;
$t198 = $l30;
if ($t198) { break 19; }
$l30 = 0;
break 20;
} while (false);
$t199 = __loadI32($l1 + 3248);
$l30 = ($t199 + 1) & 0xFFFFFFFF;
$t200 = $l30;
if ($t200) { break 16; }
F38::run(407206618, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
$t201 = __loadI32($l1 + 3248);
$l38 = $t201;
$t202 = ($l38 === 0);
if ($t202) { continue 25; }
__storeI32($l1 + 3248, ($l38 + 4294967295) & 0xFFFFFFFF);
break 16;
} while (false);
__storeI64($l0 + 16, $l34);
__storeI64($l0 + 8, $l35);
__storeI32($l0 + 4, $l36);
__storeI32($l0, $l37);
$__bloodpdfEngineG0 = ($l6 + 4592) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
$l38 = (int)(($l40 < -6917529027641081856));
$l32 = ($l38) ? ((__shru64($l40, 56)) & 31) : $l32;
$t203 = (((int)(($l32 === 0))) === 0);
if ($t203) { break 1; }
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
break 2;
} while (false);
$l30 = ($l38) ? (($l6 + 752) & 0xFFFFFFFF) : $l30;
do {
$t204 = ($l37 === 0);
if ($t204) { break 1; }
$t205 = ($l34 < 1);
if ($t205) { break 1; }
$t206 = __ltu64($l34, $l35);
if ($t206) { break 1; }
$t207 = __ltu64((__sub64($l34, $l35)), $l32);
if ($t207) { break 1; }
do {
$l38 = ($l32 & 0xFFFFFFFF);
$t208 = ($l38 === 0);
if ($t208) { break 1; }
__copy($__bloodpdfEngineM, ($l37 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l38);
} while (false);
$l32 = __add64($l32, $l35);
$l30 = $l37;
$l31 = $l36;
$l33 = $l34;
break 2;
} while (false);
__storeI64($l6 + 1264, $l34);
__storeI64($l6 + 1256, $l35);
__storeI32($l6 + 1252, $l36);
__storeI32($l6 + 1248, $l37);
F265::run(($l6 + 656) & 0xFFFFFFFF, $l28, $l30, $l32, 814413237);
$t209 = __loadI64($l6 + 672);
$l33 = $t209;
$t210 = __loadI64($l6 + 664);
$l32 = $t210;
$t211 = __loadI32($l6 + 660);
$l31 = $t211;
$t212 = __loadI32($l6 + 656);
$l30 = $t212;
} while (false);
$t213 = ($l40 < 1);
if ($t213) { continue 23; }
$t214 = __loadI64($l6 + 768);
$t215 = ($t214 < 1);
if ($t215) { continue 23; }
F61::run(($l6 + 752) & 0xFFFFFFFF);
continue 23;
} while (false);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI32($l11 + 16, 0);
__storeI32($l6 + 4496, 309776);
F1121::run($l9, $l38, ($l6 + 4496) & 0xFFFFFFFF, 0);
F59::run(($l6 + 480) & 0xFFFFFFFF, ($l6 + 4496) & 0xFFFFFFFF);
$t216 = __loadI64($l6 + 496);
__storeI64($l6 + 1504, $t216);
$t217 = __loadI64($l6 + 488);
__storeI64($l6 + 1496, $t217);
$t218 = __loadI64($l6 + 480);
__storeI64($l6 + 1488, $t218);
$t219 = __loadI64($l6 + 4512);
$t220 = ($t219 < 1);
if ($t220) { break 6; }
F61::run(($l6 + 4496) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l6 + 1536, 309776);
F1121::run($l9, $l38, ($l6 + 1536) & 0xFFFFFFFF, 0);
F59::run(($l6 + 608) & 0xFFFFFFFF, ($l6 + 1536) & 0xFFFFFFFF);
$t221 = __loadI64($l6 + 624);
$l32 = $t221;
$t222 = __loadI64($l6 + 616);
$l33 = $t222;
$t223 = __loadI32($l6 + 612);
$l38 = $t223;
$t224 = __loadI32($l6 + 608);
$l30 = $t224;
do {
$t225 = __loadI64($l6 + 1552);
$t226 = ($t225 < 1);
if ($t226) { break 1; }
F61::run(($l6 + 1536) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 1564, $l38);
__storeI32($l6 + 1560, $l30);
__storeI64($l6 + 1576, $l32);
__storeI64($l6 + 1568, $l33);
do {
do {
$l38 = (int)(($l32 < -6917529027641081856));
$l33 = ($l38) ? ((__shru64($l32, 56)) & 31) : $l33;
$t227 = ($l33 === 0);
if ($t227) { break 1; }
F273::run(($l6 + 1512) & 0xFFFFFFFF, ($l6 + 1560) & 0xFFFFFFFF, 0);
__storeI32($l6 + 1468, 0);
__storeI64($l6 + 1480, (($l32 === 0)) ? 0 : -5764607523034234880);
__storeI32($l6 + 1464, ($l38) ? (($l6 + 1560) & 0xFFFFFFFF) : $l30);
__storeI64($l6 + 1472, $l33);
$t228 = __loadI64($l6 + 1520);
$l32 = $t228;
$t229 = !__ltu64($l33, $l32);
if ($t229) { break 2; }
F41::run(1247072214, 244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t230 = ($l32 < 1);
if ($t230) { break 3; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
break 3;
} while (false);
F308::run(($l6 + 584) & 0xFFFFFFFF, ($l6 + 1464) & 0xFFFFFFFF, 0, $l32, 0, 2494144429);
$t231 = __loadI64($l6 + 584);
$l33 = $t231;
__storeI64($l6 + 1512, $l33);
$t232 = __loadI64($l6 + 600);
$l32 = $t232;
__storeI64($l6 + 1528, $l32);
$t233 = __loadI64($l6 + 592);
$l40 = $t233;
__storeI64($l6 + 1520, $l40);
__storeI64($l6 + 1504, $l32);
__storeI64($l6 + 1488, $l33);
__storeI64($l6 + 1496, $l40);
do {
do {
$t234 = ($l32 > 0);
if ($t234) { break 1; }
$t235 = ($l32 !== -5764607523034234880);
if ($t235) { break 2; }
} while (false);
F179::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
do {
$t236 = ($l32 < 1);
if ($t236) { break 1; }
F61::run(($l6 + 1512) & 0xFFFFFFFF);
} while (false);
$t237 = __loadI64($l6 + 1576);
$t238 = ($t237 < 1);
if ($t238) { break 5; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
break 5;
} while (false);
F146::run(($l6 + 568) & 0xFFFFFFFF, $l1, $l38);
$t239 = __loadI64($l6 + 568);
$l32 = $t239;
$t240 = (($l32 & 255) !== 1);
if ($t240) { break 1; }
$l32 = __shru64($l32, 32);
$t241 = __loadI64($l1 + 264);
$t242 = __ltu64($l32, $t241);
if ($t242) { break 2; }
F41::run(1247072214, 207);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI32($l12 + 16, 0);
__storeI32($l6 + 1488, 309776);
break 3;
} while (false);
$t243 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l6 + 1560) & 0xFFFFFFFF, ($t243 + (__mul32((($l32 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l6 + 1560) & 0xFFFFFFFF);
$t244 = __loadI32($l6 + 3600);
$t245 = __loadI64($l6 + 3608);
$l32 = $t245;
F1122::run(($l6 + 544) & 0xFFFFFFFF, $l1, ($l6 + 1560) & 0xFFFFFFFF, (($l32 === 0)) ? 437376 : $t244, $l32, $l38);
$t246 = __loadI64($l6 + 560);
__storeI64($l6 + 1504, $t246);
$t247 = __loadI64($l6 + 552);
__storeI64($l6 + 1496, $t247);
$t248 = __loadI64($l6 + 544);
__storeI64($l6 + 1488, $t248);
F918::run(($l6 + 1560) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l32 = __shru64($l32, 32);
$t249 = __loadI64($l1 + 264);
$t250 = __ltu64($l32, $t249);
if ($t250) { break 1; }
F41::run(1247072214, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t251 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l6 + 1560) & 0xFFFFFFFF, ($t251 + (__mul32((($l32 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l6 + 1560) & 0xFFFFFFFF);
$t252 = __loadI32($l6 + 3600);
$t253 = __loadI64($l6 + 3608);
$l32 = $t253;
F1122::run(($l6 + 504) & 0xFFFFFFFF, $l1, ($l6 + 1560) & 0xFFFFFFFF, (($l32 === 0)) ? 437376 : $t252, $l32, $l38);
$t254 = __loadI64($l6 + 520);
__storeI64($l6 + 1504, $t254);
$t255 = __loadI64($l6 + 512);
__storeI64($l6 + 1496, $t255);
$t256 = __loadI64($l6 + 504);
__storeI64($l6 + 1488, $t256);
F918::run(($l6 + 1560) & 0xFFFFFFFF);
} while (false);
$t257 = __loadI64($l6 + 1504);
$l33 = $t257;
$t258 = __loadI64($l6 + 1496);
$l32 = $t258;
$t259 = __loadI32($l6 + 1492);
$l38 = $t259;
$t260 = __loadI32($l6 + 1488);
$l30 = $t260;
break 5;
} while (false);
$l38 = 0;
$l30 = 309776;
$t261 = ($l32 < 1);
if ($t261) { break 3; }
F61::run(($l6 + 4520) & 0xFFFFFFFF);
break 3;
} while (false);
$l38 = 0;
$l30 = 309776;
$t262 = ($l32 < 1);
if ($t262) { break 2; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
break 2;
} while (false);
$l38 = 0;
$l30 = 309776;
$t263 = ($l32 < 1);
if ($t263) { break 1; }
F61::run(($l6 + 1560) & 0xFFFFFFFF);
} while (false);
$l32 = 0;
$l33 = 0;
} while (false);
__storeI32($l6 + 776, $l30);
__storeI32($l6 + 780, $l38);
__storeI64($l6 + 784, $l32);
__storeI64($l6 + 792, $l33);
F1123::run(($l6 + 1032) & 0xFFFFFFFF);
$t264 = __loadI64($l6 + 792);
$l40 = $t264;
do {
$t265 = ((int)(($l34 !== (PHP_INT_MIN)))) & ((int)((($l34 | $l35) !== 0)));
if ($t265) { break 1; }
$t266 = __ltu64(-6917529027641081857, $l40);
if ($t266) { break 1; }
$t267 = __loadI32($l6 + 776);
$l30 = $t267;
$t268 = __loadI32($l6 + 780);
$l31 = $t268;
$t269 = __loadI64($l6 + 784);
$l32 = $t269;
$l33 = $l40;
continue 12;
} while (false);
do {
do {
$t270 = __loadI64($l6 + 784);
$l30 = (int)(($l40 < -6917529027641081856));
$l32 = ($l30) ? ((__shru64($l40, 56)) & 31) : $t270;
$t271 = (((int)(($l32 === 0))) === 0);
if ($t271) { break 1; }
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
break 2;
} while (false);
$t272 = __loadI32($l6 + 776);
$l30 = ($l30) ? (($l6 + 776) & 0xFFFFFFFF) : $t272;
do {
$t273 = ($l37 === 0);
if ($t273) { break 1; }
$t274 = ($l34 < 1);
if ($t274) { break 1; }
$t275 = __ltu64($l34, $l35);
if ($t275) { break 1; }
$t276 = __ltu64((__sub64($l34, $l35)), $l32);
if ($t276) { break 1; }
do {
$l38 = ($l32 & 0xFFFFFFFF);
$t277 = ($l38 === 0);
if ($t277) { break 1; }
__copy($__bloodpdfEngineM, ($l37 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l38);
} while (false);
$l32 = __add64($l32, $l35);
$l30 = $l37;
$l31 = $l36;
$l33 = $l34;
break 2;
} while (false);
__storeI64($l6 + 1288, $l34);
__storeI64($l6 + 1280, $l35);
__storeI32($l6 + 1276, $l36);
__storeI32($l6 + 1272, $l37);
F265::run(($l6 + 264) & 0xFFFFFFFF, $l27, $l30, $l32, 814413237);
$t278 = __loadI64($l6 + 280);
$l33 = $t278;
$t279 = __loadI64($l6 + 272);
$l32 = $t279;
$t280 = __loadI32($l6 + 268);
$l31 = $t280;
$t281 = __loadI32($l6 + 264);
$l30 = $t281;
} while (false);
$t282 = ($l40 < 1);
if ($t282) { continue 11; }
$t283 = __loadI64($l6 + 792);
$t284 = ($t283 < 1);
if ($t284) { continue 11; }
F61::run(($l6 + 776) & 0xFFFFFFFF);
continue 11;
} while (false);
__storeI32($l1 + 3248, $l30);
} while (false);
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
continue 9;
} while (false);
$l30 = ($l30 + 4294967295) & 0xFFFFFFFF;
__storeI32($l1 + 3248, $l30);
} while (false);
F1120::run(($l6 + 240) & 0xFFFFFFFF, $l2, $l30, 0);
$t285 = __loadI64($l6 + 256);
$l40 = $t285;
__storeI64($l6 + 928, $l40);
$t286 = __loadI64($l6 + 248);
$l32 = $t286;
__storeI64($l6 + 920, $l32);
$t287 = __loadI32($l6 + 244);
$l31 = $t287;
__storeI32($l6 + 916, $l31);
$t288 = __loadI32($l6 + 240);
$l30 = $t288;
__storeI32($l6 + 912, $l30);
do {
$t289 = ((int)(($l34 !== (PHP_INT_MIN)))) & ((int)((($l34 | $l35) !== 0)));
if ($t289) { break 1; }
$l33 = $l40;
$t290 = __ltu64($l40, -6917529027641081856);
if ($t290) { continue 8; }
} while (false);
do {
do {
$l38 = (int)(($l40 < -6917529027641081856));
$l32 = ($l38) ? ((__shru64($l40, 56)) & 31) : $l32;
$t291 = (((int)(($l32 === 0))) === 0);
if ($t291) { break 1; }
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
break 2;
} while (false);
$l30 = ($l38) ? (($l6 + 912) & 0xFFFFFFFF) : $l30;
do {
$t292 = ($l37 === 0);
if ($t292) { break 1; }
$t293 = ($l34 < 1);
if ($t293) { break 1; }
$t294 = __ltu64($l34, $l35);
if ($t294) { break 1; }
$t295 = __ltu64((__sub64($l34, $l35)), $l32);
if ($t295) { break 1; }
do {
$l38 = ($l32 & 0xFFFFFFFF);
$t296 = ($l38 === 0);
if ($t296) { break 1; }
__copy($__bloodpdfEngineM, ($l37 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l38);
} while (false);
$l32 = __add64($l32, $l35);
$l30 = $l37;
$l31 = $l36;
$l33 = $l34;
break 2;
} while (false);
__storeI64($l6 + 1312, $l34);
__storeI64($l6 + 1304, $l35);
__storeI32($l6 + 1300, $l36);
__storeI32($l6 + 1296, $l37);
F265::run(($l6 + 216) & 0xFFFFFFFF, $l26, $l30, $l32, 814413237);
$t297 = __loadI64($l6 + 232);
$l33 = $t297;
$t298 = __loadI64($l6 + 224);
$l32 = $t298;
$t299 = __loadI32($l6 + 220);
$l31 = $t299;
$t300 = __loadI32($l6 + 216);
$l30 = $t300;
} while (false);
$t301 = ($l40 < 1);
if ($t301) { continue 7; }
$t302 = __loadI64($l6 + 928);
$t303 = ($t302 < 1);
if ($t303) { continue 7; }
F61::run(($l6 + 912) & 0xFFFFFFFF);
continue 7;
} while (false);
do {
do {
$l38 = (int)(($l33 < -6917529027641081856));
$l32 = ($l38) ? ((__shru64($l33, 56)) & 31) : $l32;
$t304 = (((int)(($l32 === 0))) === 0);
if ($t304) { break 1; }
$l32 = $l35;
break 2;
} while (false);
$l30 = ($l38) ? (($l6 + 936) & 0xFFFFFFFF) : $l30;
do {
$t305 = ($l37 === 0);
if ($t305) { break 1; }
$t306 = ($l34 < 1);
if ($t306) { break 1; }
$t307 = __ltu64($l34, $l35);
if ($t307) { break 1; }
$t308 = __ltu64((__sub64($l34, $l35)), $l32);
if ($t308) { break 1; }
do {
$l38 = ($l32 & 0xFFFFFFFF);
$t309 = ($l38 === 0);
if ($t309) { break 1; }
__copy($__bloodpdfEngineM, ($l37 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l38);
} while (false);
$l32 = __add64($l32, $l35);
break 2;
} while (false);
__storeI64($l6 + 1336, $l34);
__storeI64($l6 + 1328, $l35);
__storeI32($l6 + 1324, $l36);
__storeI32($l6 + 1320, $l37);
F265::run(($l6 + 168) & 0xFFFFFFFF, $l25, $l30, $l32, 814413237);
$t310 = __loadI64($l6 + 184);
$l34 = $t310;
$t311 = __loadI64($l6 + 176);
$l32 = $t311;
$t312 = __loadI32($l6 + 172);
$l36 = $t312;
$t313 = __loadI32($l6 + 168);
$l37 = $t313;
} while (false);
$t314 = ($l33 < 1);
if ($t314) { break 1; }
$t315 = __loadI64($l6 + 952);
$t316 = ($t315 < 1);
if ($t316) { break 1; }
F61::run(($l6 + 936) & 0xFFFFFFFF);
} while (false);
do {
$t317 = __loadI32($l1 + 3248);
$l30 = ($t317 + 1) & 0xFFFFFFFF;
$t318 = ($l30 === 0);
if ($t318) { break 1; }
__storeI32($l1 + 3248, $l30);
break 5;
} while (false);
F38::run(407206618, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l38 = (int)(($l40 < -6917529027641081856));
$l32 = ($l38) ? ((__shru64($l40, 56)) & 31) : $l32;
$t319 = (((int)(($l32 === 0))) === 0);
if ($t319) { break 1; }
$l30 = $l37;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
break 2;
} while (false);
$l30 = ($l38) ? (($l6 + 984) & 0xFFFFFFFF) : $l30;
do {
$t320 = ($l37 === 0);
if ($t320) { break 1; }
$t321 = ($l34 < 1);
if ($t321) { break 1; }
$t322 = __ltu64($l34, $l35);
if ($t322) { break 1; }
$t323 = __ltu64((__sub64($l34, $l35)), $l32);
if ($t323) { break 1; }
do {
$l38 = ($l32 & 0xFFFFFFFF);
$t324 = ($l38 === 0);
if ($t324) { break 1; }
__copy($__bloodpdfEngineM, ($l37 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l38);
} while (false);
$l32 = __add64($l32, $l35);
$l30 = $l37;
$l31 = $l36;
$l33 = $l34;
break 2;
} while (false);
__storeI64($l6 + 1408, $l34);
__storeI64($l6 + 1400, $l35);
__storeI32($l6 + 1396, $l36);
__storeI32($l6 + 1392, $l37);
F265::run(($l6 + 48) & 0xFFFFFFFF, $l22, $l30, $l32, 814413237);
$t325 = __loadI64($l6 + 64);
$l33 = $t325;
$t326 = __loadI64($l6 + 56);
$l32 = $t326;
$t327 = __loadI32($l6 + 52);
$l31 = $t327;
$t328 = __loadI32($l6 + 48);
$l30 = $t328;
} while (false);
$t329 = ($l40 < 1);
if ($t329) { continue 4; }
$t330 = __loadI64($l6 + 1000);
$t331 = ($t330 < 1);
if ($t331) { continue 4; }
F61::run(($l6 + 984) & 0xFFFFFFFF);
continue 4;
} while (false);
$l30 = ($l30) ? (($l6 + 1224) & 0xFFFFFFFF) : (($l40 & 0xFFFFFFFF));
do {
$t332 = ($l37 === 0);
if ($t332) { break 1; }
$t333 = ($l34 < 1);
if ($t333) { break 1; }
$t334 = __ltu64($l34, $l35);
if ($t334) { break 1; }
$t335 = __ltu64((__sub64($l34, $l35)), $l32);
if ($t335) { break 1; }
do {
$l38 = ($l32 & 0xFFFFFFFF);
$t336 = ($l38 === 0);
if ($t336) { break 1; }
__copy($__bloodpdfEngineM, ($l37 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l38);
} while (false);
$l32 = __add64($l32, $l35);
$l30 = $l37;
$l31 = $l36;
$l33 = $l34;
break 2;
} while (false);
__storeI64($l6 + 1432, $l34);
__storeI64($l6 + 1424, $l35);
__storeI32($l6 + 1420, $l36);
__storeI32($l6 + 1416, $l37);
F265::run(($l6 + 24) & 0xFFFFFFFF, $l21, $l30, $l32, 814413237);
$t337 = __loadI64($l6 + 40);
$l33 = $t337;
$t338 = __loadI64($l6 + 32);
$l32 = $t338;
$t339 = __loadI32($l6 + 28);
$l31 = $t339;
$t340 = __loadI32($l6 + 24);
$l30 = $t340;
} while (false);
$t341 = __loadI64($l6 + 1240);
$t342 = ($t341 < 1);
if ($t342) { continue 2; }
F61::run(($l6 + 1224) & 0xFFFFFFFF);
continue 2;
} while (false);
$l30 = $l37;
$l31 = $l36;
$l33 = $l34;
continue 1;
}
}
}
