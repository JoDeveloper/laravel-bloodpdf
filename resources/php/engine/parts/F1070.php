<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1070 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l23 = ($__bloodpdfEngineG0 - 1088) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l23;
$l24 = ($l4 + 624) & 0xFFFFFFFF;
$l25 = ($l1 + 240) & 0xFFFFFFFF;
$l26 = ($l1 + 120) & 0xFFFFFFFF;
$l27 = ($l1 + 168) & 0xFFFFFFFF;
$l28 = ($l1 + 216) & 0xFFFFFFFF;
$l29 = ($l23 + 240) & 0xFFFFFFFF;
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
$t0 = !__ltu64($l6, $l7);
if ($t0) { break 1; }
$l30 = 0;
do {
$t1 = __loadI328U($l1 + 272);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadI328U($l1 + 273);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$t5 = !__ltu64($l6, $l5);
if ($t5) { break 3; }
$t6 = __loadI328U((($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF));
$l31 = $t6;
$t7 = ($l31 > 26);
if ($t7) { break 1; }
$t8 = ((((1 << ($l31 & 31)) & 0xFFFFFFFF) & 100630528) === 0);
if ($t8) { break 1; }
F1072::run($l3, $l2);
F98::run($l2, 1094939, 14);
$l30 = 1;
} while (false);
$t9 = !__ltu64($l6, $l5);
if ($t9) { break 3; }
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
$l32 = ($l6 & 0xFFFFFFFF);
$l31 = ($l4 + (__mul32($l32, 624))) & 0xFFFFFFFF;
$t10 = __loadI328U($l31);
$t11 = $t10;
if ($t11 === 0) { break 3; } elseif ($t11 === 1) { break 4; } elseif ($t11 === 2) { break 5; } elseif ($t11 === 3) { break 6; } elseif ($t11 === 4) { break 7; } elseif ($t11 === 5) { break 8; } elseif ($t11 === 6) { break 1; } elseif ($t11 === 7) { break 9; } elseif ($t11 === 8) { break 1; } elseif ($t11 === 9) { break 10; } elseif ($t11 === 10) { break 1; } elseif ($t11 === 11) { break 11; } elseif ($t11 === 12) { break 12; } elseif ($t11 === 13) { break 13; } elseif ($t11 === 14) { break 2; } elseif ($t11 === 15) { break 14; } elseif ($t11 === 16) { break 15; } elseif ($t11 === 17) { break 16; } elseif ($t11 === 18) { break 17; } elseif ($t11 === 19) { break 18; } elseif ($t11 === 20) { break 19; } elseif ($t11 === 21) { break 20; } elseif ($t11 === 22) { break 22; } elseif ($t11 === 23) { break 21; } elseif ($t11 === 24) { break 23; } elseif ($t11 === 25) { break 24; } elseif ($t11 === 26) { break 25; } else { break 3; }
} while (false);
F1072::run($l3, $l2);
F98::run($l2, 1094883, 2);
F660::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
break 58;
} while (false);
$t12 = __loadI64((($l31 + 16) & 0xFFFFFFFF));
$l33 = $t12;
$t13 = ($l33 === 0);
if ($t13) { break 57; }
$t14 = __loadI328U($l31 + 32);
$l34 = $t14;
F1072::run($l3, $l2);
$t15 = __loadI32($l31 + 8);
$l35 = $t15;
$l32 = ($l35 + 152) & 0xFFFFFFFF;
$l36 = $l33;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l37 = 0;
$t16 = ($l36 === 0);
if ($t16) { break 2; }
$t17 = __loadI32((($l32 + 128) & 0xFFFFFFFF));
$l38 = $t17;
do {
do {
do {
do {
$t18 = ($l22 === 0);
if ($t18) { break 1; }
$t19 = ($l38 < 14);
if ($t19) { break 3; }
$t20 = ($l38 < $l22);
if ($t20) { break 2; }
break 3;
} while (false);
$t21 = F1376::run($l10, $l11, $l38);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 2; }
} while (false);
$t23 = __loadI64($l32);
$t24 = ($t23 !== 0);
if ($t24) { break 2; }
} while (false);
$l36 = __add64($l36, -1);
$l32 = ($l32 + 312) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l39 = __add64($l6, 2);
$t25 = !__ltu64($l39, $l7);
if ($t25) { break 1; }
$t26 = !__ltu64($l39, $l5);
if ($t26) { break 30; }
$t27 = __loadI328U((($l4 + (__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF));
$t28 = ($t27 !== 3);
if ($t28) { break 1; }
$l39 = __add64($l6, 1);
$l32 = ($l4 + (__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$t29 = __loadI328U($l32);
$t30 = ($t29 !== 19);
if ($t30) { break 1; }
$t31 = __loadF64($l32 + 32);
$l40 = $t31;
$t32 = __loadF64($l32 + 24);
$l41 = $t32;
$l38 = ($l32 + 40) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l23 + 768) & 0xFFFFFFFF, $l38, 64);
$t33 = __loadI328U($l32 + 169);
$t34 = ($t33 !== 1);
if ($t34) { break 1; }
$t35 = (((int)(($l41 > (0.0)))) === 0);
if ($t35) { break 1; }
$t36 = (((int)(($l40 > (0.0)))) === 0);
if ($t36) { break 1; }
$t37 = __loadI64($l32 + 112);
$t38 = __ltu64($t37, 2);
if ($t38) { break 1; }
$l42 = ($l32 + 8) & 0xFFFFFFFF;
F1377::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l42, $l9, ($l32 + 104) & 0xFFFFFFFF);
$t39 = __loadI328U($l23 + 232);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
$t41 = __loadI64($l1 + 128);
$t42 = __loadI32($l23 + 272);
$l32 = $t42;
$t43 = __ltu64($l32, $t41);
if ($t43) { break 2; }
F48::run(503956476, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = $l6;
break 2;
} while (false);
$t44 = __loadI32($l23 + 260);
$l43 = $t44;
$t45 = __loadI328U($l23 + 256);
$l44 = $t45;
__storeI328($l23 + 168, 0);
$t46 = __loadI32($l1 + 120);
$t47 = __loadI32((($t46 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t48 = F1378::run($l0, $l1, $t47, ($l23 + 168) & 0xFFFFFFFF);
$l32 = $t48;
F98::run($l2, 1094018, 2);
$l37 = 1;
do {
$t49 = F1379::run(($l23 + 768) & 0xFFFFFFFF);
$t50 = $t49 & 1;
if ($t50) { break 1; }
F1380::run($l2, $l42, $l38, $l9, 8);
F98::run($l2, 1094051, 4);
} while (false);
F1381::run($l2, $l44, $l43);
F1382::run($l2, 1220376, $l32);
F98::run($l2, 1094841, 8);
F1383::run($l1, $l2, $l35, $l33, $l9, $l10, $l11, $l22);
F98::run($l2, 1094875, 5);
F660::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
} while (false);
$l42 = 1;
do {
$l6 = __add64($l39, 1);
$t51 = !__ltu64($l6, $l7);
if ($t51) { break 1; }
$t52 = !__ltu64($l6, $l5);
if ($t52) { break 29; }
$l32 = ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$t53 = __loadI328U($l32);
$l38 = ($t53 + 4294967277) & 0xFFFFFFFF;
$t54 = (($l38 & 255) > 2);
if ($t54) { break 1; }
$l38 = (($l38 << (2 & 31)) & 0xFFFFFFFF) & 1020;
$t55 = __loadI32($l38 + 1220508);
$t56 = __loadI64((($l32 + $t55) & 0xFFFFFFFF));
$l6 = $t56;
$t57 = __ltu64($l6, 2);
if ($t57) { break 1; }
$t58 = __loadI32($l38 + 1220496);
$t59 = __loadI32((($l32 + $t58) & 0xFFFFFFFF));
$l38 = (($l6 === 0)) ? 1298368 : $t59;
$l32 = ($l38 + 75) & 0xFFFFFFFF;
$t60 = __loadI328U($l38 + 35);
$l35 = $t60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, -1);
$t61 = ($l6 === 0);
if ($t61) { break 2; }
$t62 = __loadI328U($l32);
$l38 = $t62;
$l32 = ($l32 + 40) & 0xFFFFFFFF;
$t63 = ($l38 === ($l35 & 255));
if ($t63) { continue 1; }
break;
}
$l42 = 0;
} while (false);
$t64 = $l37;
if ($t64) { break 46; }
do {
do {
$t65 = __loadI328U($l1 + 272);
$t66 = ((($l42 & (($l34 | $t65) ^ 4294967295)) & ((int)(($l36 !== 0)))) !== 1);
if ($t66) { break 1; }
$t67 = ($l21 < 8);
if ($t67) { break 2; }
} while (false);
F98::run($l2, 1093979, 8);
$t68 = __loadI32($l31 + 8);
F1383::run($l1, $l2, $t68, $l33, $l9, $l10, $l11, $l22);
F98::run($l2, 1094009, 8);
break 47;
} while (false);
F98::run($l2, 1093988, 8);
$t69 = __loadI32($l31 + 8);
$l31 = $t69;
F1383::run($l1, $l2, $l31, $l33, $l9, $l10, $l11, $l22);
F98::run($l2, 1094009, 8);
$l6 = 0;
F78::run($l23, 0, 0, 0, 624, $l33, 0, 1007912953);
__storeI64($l23 + 752, 0);
__storeI32($l23 + 748, 0);
$t70 = __loadI64($l23 + 16);
__storeI64($l23 + 760, $t70);
$t71 = __loadI64($l23);
__storeI6432($l23 + 744, $t71);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = ($l33 === 0);
if ($t72) { break 2; }
__copy($__bloodpdfEngineM, ($l23 + 432) & 0xFFFFFFFF, $l31, 312);
F1384::run(($l23 + 432) & 0xFFFFFFFF);
__storeI32($l23 + 725, 4278190080);
$t73 = F283::run(($l23 + 744) & 0xFFFFFFFF, 624, 1007912953);
$l32 = $t73;
__storeI328($l32, 25);
__copy($__bloodpdfEngineM, ($l32 + 8) & 0xFFFFFFFF, ($l23 + 432) & 0xFFFFFFFF, 312);
$t74 = __loadI64($l23 + 752);
$l6 = __add64($t74, 1);
__storeI64($l23 + 752, $l6);
$l33 = __add64($l33, -1);
$l31 = ($l31 + 312) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t75 = __loadI32($l23 + 744);
$l31 = $t75;
$t76 = F1385::run($l0, $l1, (($l6 === 0)) ? 1298368 : $l31, $l6, 1, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l32 = $t76;
$t77 = __loadI64($l23 + 760);
F352::run($l31, $l6, $t77);
F1386::run($l2, $l32);
F660::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
break 46;
} while (false);
$t78 = __loadI328U($l1 + 272);
$t79 = ($t78 === 0);
if ($t79) { break 56; }
$t80 = __loadI32($l31 + 8);
$l31 = $t80;
F1072::run($l3, $l2);
F1375::run($l1, $l2, $l31);
__storeI328($l1 + 273, 1);
break 56;
} while (false);
$t81 = __loadI328U($l1 + 273);
$t82 = ($t81 === 0);
if ($t82) { break 55; }
F1072::run($l3, $l2);
F98::run($l2, 1094934, 4);
__storeI328($l1 + 273, 0);
break 55;
} while (false);
$t83 = __loadF64($l1);
$l41 = $t83;
$t84 = __loadF64($l1 + 8);
$l40 = $t84;
$t85 = __loadF64($l1 + 16);
$l45 = $t85;
$t86 = __loadF64($l1 + 24);
$l46 = $t86;
$t87 = __loadF64($l1 + 32);
$l47 = $t87;
$t88 = __loadF64($l1 + 40);
$l48 = $t88;
$t89 = F74::run($l25, 48, 1007912953);
$l31 = $t89;
__storeF64($l31 + 40, $l48);
__storeF64($l31 + 32, $l47);
__storeF64($l31 + 24, $l46);
__storeF64($l31 + 16, $l45);
__storeF64($l31 + 8, $l40);
__storeF64($l31, $l41);
F1072::run($l3, $l2);
F98::run($l2, 1094018, 2);
break 54;
} while (false);
$t90 = __loadI64($l1 + 248);
$l36 = $t90;
$t91 = (((int)(($l36 === 0))) === 0);
if ($t91) { break 51; }
$l45 = 0.0;
$l48 = 1.0;
$l40 = 0.0;
$l41 = 0.0;
$l46 = 0.0;
$l47 = 1.0;
break 52;
} while (false);
$t92 = __loadF64($l31 + 16);
$l41 = $t92;
$t93 = __loadF64($l31 + 8);
$l40 = $t93;
F1072::run($l3, $l2);
$t94 = F840::run($l0, $l1, $l40, $l41);
F1386::run($l2, $t94);
break 52;
} while (false);
$t95 = __loadF64($l31 + 8);
$l41 = $t95;
F1072::run($l3, $l2);
$l33 = __add64($l6, 1);
$t96 = F1387::run($l4, $l5, $l33, $l7, 0);
$l36 = $t96;
do {
$t97 = ($l21 > 7);
if ($t97) { break 1; }
$t98 = __ltu64($l33, $l36);
if ($t98) { break 49; }
} while (false);
F98::run($l2, 1094018, 2);
$t99 = F840::run($l0, $l1, $l41, $l41);
F1386::run($l2, $t99);
break 51;
} while (false);
$t100 = __loadI328U($l31 + 16);
$l32 = $t100;
$t101 = __loadF64($l31 + 8);
$l41 = $t101;
F1072::run($l3, $l2);
$l33 = __add64($l6, 1);
$t102 = F1387::run($l4, $l5, $l33, $l7, 1);
$l36 = $t102;
do {
$t103 = ($l21 > 7);
if ($t103) { break 1; }
$t104 = __ltu64($l33, $l36);
if ($t104) { break 47; }
} while (false);
F98::run($l2, 1094018, 2);
$t105 = F1388::run($l0, $l1, $l41, $l41, $l32);
F1386::run($l2, $t105);
break 50;
} while (false);
$t106 = __loadI328U($l31 + 8);
$l38 = $t106;
F1072::run($l3, $l2);
$t107 = ($l21 < 8);
if ($t107) { break 42; }
break 43;
} while (false);
$t108 = __loadF64($l31 + 48);
$l45 = $t108;
$t109 = __loadF64($l31 + 40);
$l46 = $t109;
$t110 = __loadF64($l31 + 8);
$l47 = $t110;
$t111 = __loadF64($l31 + 16);
$l48 = $t111;
$t112 = __loadF64($l31 + 24);
$l41 = $t112;
$t113 = __loadF64($l31 + 32);
$l40 = $t113;
F1072::run($l3, $l2);
__storeF64($l23 + 856, $l40);
__storeF64($l23 + 848, -$l41);
__storeF64($l23 + 840, -$l48);
__storeF64($l23 + 832, $l47);
__storeF64($l23 + 864, $l46 + ($l9 * $l41));
__storeF64($l23 + 872, ($l9 * ((1.0) - $l40)) - $l45);
F1389::run(($l23 + 232) & 0xFFFFFFFF, $l1, ($l23 + 832) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l1, ($l23 + 232) & 0xFFFFFFFF, 48);
F1390::run($l2, ($l23 + 832) & 0xFFFFFFFF);
break 48;
} while (false);
$t114 = __loadF64($l31 + 32);
$l40 = $t114;
$t115 = __loadF64($l31 + 24);
$l41 = $t115;
F1072::run($l3, $l2);
do {
$t116 = (((int)(($l41 > (0.0)))) === 0);
if ($t116) { break 1; }
$t117 = ($l40 > (0.0));
if ($t117) { break 39; }
} while (false);
F98::run($l2, 1094225, 11);
break 39;
} while (false);
$t118 = __loadI328U($l31 + 32);
$l32 = $t118;
F1072::run($l3, $l2);
$t119 = __loadI32($l31 + 8);
$t120 = __loadI64($l31 + 16);
$l36 = $t120;
F1391::run($l2, (($l36 === 0)) ? 1298368 : $t119, $l36, $l9);
$t121 = ($l32 === 0);
if ($t121) { break 36; }
F98::run($l2, 1094056, 5);
break 46;
} while (false);
$t122 = __loadI32($l31 + 104);
__storeI32($l23 + 428, $t122);
$t123 = __loadF64($l31 + 24);
$t124 = (((int)(($t123 > (0.0)))) === 0);
if ($t124) { break 45; }
$t125 = __loadF64($l31 + 32);
$t126 = (((int)(($t125 > (0.0)))) === 0);
if ($t126) { break 45; }
F1392::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 428) & 0xFFFFFFFF, $l9);
break 45;
} while (false);
$t127 = __loadI32($l31 + 104);
__storeI32($l23 + 424, $t127);
$t128 = __loadF64($l31 + 24);
$t129 = (((int)(($t128 > (0.0)))) === 0);
if ($t129) { break 44; }
$t130 = __loadF64($l31 + 32);
$t131 = (((int)(($t130 > (0.0)))) === 0);
if ($t131) { break 44; }
__storeI64($l23 + 136, 0);
__storeI64($l23 + 144, 0);
__storeI64($l23 + 152, 0);
__storeI64($l23 + 160, 0);
$l32 = ($l31 + 8) & 0xFFFFFFFF;
$t132 = __loadF64($l31 + 112);
F1393::run($l0, $l1, $l2, $l3, 0, $l32, $l32, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 136) & 0xFFFFFFFF, ($l23 + 424) & 0xFFFFFFFF, $t132, $l9);
break 44;
} while (false);
$t133 = __loadI32($l31 + 168);
__storeI32($l23 + 420, $t133);
$t134 = __loadF64($l31 + 24);
$t135 = (((int)(($t134 > (0.0)))) === 0);
if ($t135) { break 43; }
$t136 = __loadF64($l31 + 32);
$t137 = (((int)(($t136 > (0.0)))) === 0);
if ($t137) { break 43; }
$t138 = __loadF64($l31 + 176);
F1393::run($l0, $l1, $l2, $l3, 1, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l31 + 72) & 0xFFFFFFFF, ($l31 + 136) & 0xFFFFFFFF, ($l23 + 420) & 0xFFFFFFFF, $t138, $l9);
break 43;
} while (false);
$t139 = __loadI32($l31 + 104);
$l38 = $t139;
__storeI32($l23 + 416, $l38);
$t140 = __loadF64($l31 + 32);
$l47 = $t140;
$t141 = __loadF64($l31 + 24);
$l45 = $t141;
$t142 = __loadF64($l31 + 16);
$l48 = $t142;
$t143 = __loadF64($l31 + 8);
$l40 = $t143;
$t144 = __loadI328U($l31 + 120);
$l32 = $t144;
$t145 = __loadF64($l31 + 112);
$l41 = $t145;
F1072::run($l3, $l2);
$t146 = ($l41 <= (0.0));
if ($t146) { break 42; }
$l38 = $l38 >> (24 & 31);
$t147 = ($l38 === 0);
if ($t147) { break 42; }
$t148 = ($l32 === 0);
if ($t148) { break 42; }
$t149 = ($l32 === 1);
if ($t149) { break 42; }
$t150 = ($l45 <= (0.0));
if ($t150) { break 42; }
$t151 = ($l47 <= (0.0));
if ($t151) { break 42; }
$l37 = ($l31 + 8) & 0xFFFFFFFF;
F98::run($l2, 1094018, 2);
F1394::run($l0, $l1, $l2, $l38);
F1395::run(($l23 + 232) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, $l45, $l47);
do {
do {
do {
do {
$t152 = $l32;
if ($t152 === 0) { break 3; } elseif ($t152 === 1) { break 3; } elseif ($t152 === 2) { break 3; } elseif ($t152 === 3) { break 3; } elseif ($t152 === 4) { break 3; } elseif ($t152 === 5) { break 4; } elseif ($t152 === 6) { break 1; } elseif ($t152 === 7) { break 1; } elseif ($t152 === 8) { break 2; } elseif ($t152 === 9) { break 2; } else { break 3; }
} while (false);
F1396::run(($l23 + 1020) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F987::run(($l23 + 1016) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
$t153 = __loadI32($l23 + 1020);
$l31 = $t153;
$t154 = __loadI32($l23 + 1016);
$l38 = $t154;
$l32 = (int)(($l32 === 6));
__storeI32($l23 + 1012, ($l32) ? $l31 : $l38);
__storeI32($l23 + 1008, ($l32) ? $l38 : $l31);
$l49 = $l41 * (0.5);
do {
$t155 = F1379::run(($l23 + 232) & 0xFFFFFFFF);
$t156 = (($t155 & 1) === 0);
if ($t156) { break 1; }
$l46 = $l40 - $l49;
$l50 = $l9 - ($l48 - $l49);
$l45 = $l49 + ($l45 + $l40);
$l51 = $l45 - $l46;
$l40 = $l9 - ($l49 + ($l47 + $l48));
$l47 = $l50 - $l40;
$t157 = F157::run($l51 * (0.5), $l47 * (0.5));
$t158 = F157::run($l41, $t157);
$l48 = $t158;
$l41 = $l48 * (0.5);
F1397::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l46, $l50 - $l41, $l51, $l41);
$l49 = $l50 - $l48;
F1397::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l46, $l49, $l51, $l41);
F1397::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l46, $l40 + $l41, $l51, $l41);
F1397::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l46, $l40, $l51, $l41);
F98::run($l2, 1094018, 2);
$l51 = $l45 - $l48;
$l52 = $l48 + $l40;
F1398::run($l2, $l45, $l50, $l51, $l49, $l51, $l52, $l45, $l40, 1244072, 1243904, 1239792);
F1397::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l51, $l40, $l41, $l47);
F1397::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l45 - $l41, $l40, $l41, $l47);
F98::run($l2, 1094883, 2);
F98::run($l2, 1094018, 2);
$l45 = $l46 + $l48;
F1398::run($l2, $l46, $l50, $l45, $l49, $l45, $l52, $l46, $l40, 1244072, 1243904, 1239792);
F1397::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l46, $l40, $l41, $l47);
F1397::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l46 + $l41, $l40, $l41, $l47);
F98::run($l2, 1094883, 2);
break 30;
} while (false);
$l41 = $l41 * (0.25);
F1399::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
F1400::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1401::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l49, ($l23 + 1012) & 0xFFFFFFFF, ($l23 + 1008) & 0xFFFFFFFF, $l9);
$l41 = -$l41;
F1399::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l41);
F1400::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1401::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l49, ($l23 + 1008) & 0xFFFFFFFF, ($l23 + 1012) & 0xFFFFFFFF, $l9);
break 29;
} while (false);
F1396::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F987::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
$t159 = __loadI32($l23 + 944);
$l31 = $t159;
$t160 = __loadI32($l23 + 880);
$l38 = $t160;
$l32 = (int)(($l32 === 8));
__storeI32($l23 + 1056, ($l32) ? $l31 : $l38);
__storeI32($l23 + 1024, ($l32) ? $l38 : $l31);
do {
$t161 = F1379::run(($l23 + 232) & 0xFFFFFFFF);
$t162 = (($t161 & 1) === 0);
if ($t162) { break 1; }
$l50 = $l41 * (0.5);
$l46 = $l40 - $l50;
$l49 = $l9 - ($l48 - $l50);
$l45 = $l50 + ($l45 + $l40);
$l51 = $l45 - $l46;
$l40 = $l9 - ($l50 + ($l47 + $l48));
$t163 = F157::run($l51 * (0.5), ($l49 - $l40) * (0.5));
$t164 = F157::run($l41, $t163);
$l41 = $t164;
$l47 = $l49 - $l41;
F1397::run($l2, ($l23 + 1056) & 0xFFFFFFFF, $l46, $l47, $l51, $l41);
F1397::run($l2, ($l23 + 1024) & 0xFFFFFFFF, $l46, $l40, $l51, $l41);
$l48 = $l45 - $l41;
F1398::run($l2, $l48, $l47, $l48, $l40, $l45, $l40, $l45, $l49, 1244072, 1243904, 1239984);
F1402::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
$l45 = $l46 + $l41;
F1398::run($l2, $l46, $l49, $l46, $l40, $l45, $l41 + $l40, $l45, $l49, 1244072, 1243904, 1239984);
break 29;
} while (false);
F1401::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l41, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 1024) & 0xFFFFFFFF, $l9);
break 28;
} while (false);
F1403::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
do {
do {
$l31 = (int)(($l32 === 4));
$l35 = ((int)(($l41 > (1.5)))) & $l31;
$t165 = $l35;
if ($t165) { break 1; }
$t166 = ($l32 === 3);
if ($t166) { break 2; }
$t167 = ((int)(($l41 <= (1.5)))) & $l31;
if ($t167) { break 2; }
break 27;
} while (false);
$t168 = F1379::run(($l23 + 232) & 0xFFFFFFFF);
$t169 = (($t168 & 1) === 0);
if ($t169) { break 26; }
$l41 = $l41 + $l41;
$t170 = F152::run(1.0, \floor(((__fdiv($l45, $l41)) + (0.5))));
$l49 = $t170;
$t171 = F152::run(1.0, \floor(((__fdiv($l47, $l41)) + (0.5))));
$l51 = $t171;
F98::run($l2, 1094804, 11);
$l36 = 0;
$l33 = __add64((__sat_u64($l49)), 1);
$t172 = ($l33 === 0);
if ($t172) { break 16; }
$l46 = $l9 - $l48;
$l50 = $l45 + $l40;
$l48 = $l9 - ($l47 + $l48);
$l39 = __sat_u64($l51);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l33 === $l36);
if ($t173) { break 2; }
$l41 = $l40 + (__fdiv(($l45 * (__u64tof($l36))), $l49));
F1404::run($l2, $l41, $l46, 1240080);
F1404::run($l2, $l41, $l46, 1243904);
F1404::run($l2, $l41, $l48, 1240080);
F1404::run($l2, $l41, $l48, 1243904);
$l36 = __add64($l36, 1);
continue 1;
}
} while (false);
do {
$t174 = __ltu64($l39, 2);
if ($t174) { break 1; }
$l36 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t175 = ($l39 === $l36);
if ($t175) { break 2; }
$l41 = $l46 - (__fdiv(($l47 * (__u64tof($l36))), $l51));
F1404::run($l2, $l40, $l41, 1240080);
F1404::run($l2, $l40, $l41, 1243904);
F1404::run($l2, $l50, $l41, 1240080);
F1404::run($l2, $l50, $l41, 1243904);
$l36 = __add64($l36, 1);
continue 1;
}
} while (false);
F98::run($l2, 1094853, 2);
break 28;
} while (false);
$t176 = F1379::run(($l23 + 232) & 0xFFFFFFFF);
$t177 = (($t176 & 1) === 0);
if ($t177) { break 25; }
$l51 = (($l41 > (0.5))) ? $l41 : (0.5);
$l53 = $l51 + $l51;
$l37 = (int)(($l41 >= (2.25)));
$l31 = (int)(($l32 === 4));
$l54 = ($l31) ? $l41 : (($l37) ? $l53 : ($l51 * (3.0)));
$l50 = $l41 * (0.5);
$l55 = $l45 + $l40;
$l49 = $l50 + $l55;
$l45 = $l40 - $l50;
$l56 = $l47 + $l48;
$l52 = $l56 - $l50;
$l46 = $l9 - ($l50 + $l56);
$l47 = $l9 - ($l48 - $l50);
$l57 = $l50 + $l48;
do {
do {
do {
$t178 = ($l31 === 0);
if ($t178) { break 1; }
$l58 = $l41;
$l59 = $l41;
break 2;
} while (false);
$l60 = $l49 - $l45;
$l61 = $l47 - $l46;
do {
$t179 = ($l37 === 0);
if ($t179) { break 1; }
$l53 = $l41 * (3.0);
$t180 = F152::run(2.0, \floor(((__fdiv(($l41 + $l60), $l53)) + (0.5))));
$l51 = $t180;
$l59 = __fdiv($l60, (($l51 + $l51) + ($l51 + (-1.0))));
$l60 = $l59 + $l59;
$t181 = F152::run(2.0, \floor(((__fdiv(($l41 + $l61), $l53)) + (0.5))));
$l51 = $t181;
$l58 = __fdiv($l61, (($l51 + $l51) + ($l51 + (-1.0))));
$l54 = $l58 + $l58;
break 3;
} while (false);
$l58 = ($l31) ? $l41 : (($l37) ? $l41 : $l53);
$l59 = $l58;
do {
$l62 = $l51 * (6.0);
$t182 = (((int)(($l60 > $l62))) === 0);
if ($t182) { break 1; }
$l59 = $l58;
$l63 = \floor(((__fdiv(($l53 + $l60), ($l51 * (5.0)))) + (0.5)));
$t183 = (((int)(($l63 >= (2.0)))) === 0);
if ($t183) { break 1; }
$t184 = F152::run($l51, __fdiv(($l60 - ($l54 * $l63)), ($l63 + (-1.0))));
$l59 = $t184;
} while (false);
$t185 = (((int)(($l61 > $l62))) === 0);
if ($t185) { break 1; }
$l53 = \floor(((__fdiv(($l53 + $l61), ($l51 * (5.0)))) + (0.5)));
$t186 = (((int)(($l53 >= (2.0)))) === 0);
if ($t186) { break 1; }
$t187 = F152::run($l51, __fdiv(($l61 - ($l54 * $l53)), ($l53 + (-1.0))));
$l58 = $t187;
} while (false);
$l60 = $l54;
} while (false);
$l51 = $l55 - $l50;
$l52 = $l9 - $l52;
$l53 = $l50 + $l40;
$l50 = $l9 - $l57;
$t188 = ($l41 < (2.25));
if ($t188) { break 24; }
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = $l31 & 255;
$t189 = ($l32 > 3);
if ($t189) { break 28; }
F1405::run($l2, $l31, $l45, $l49, $l47, $l46, $l53, $l51, $l50, $l52);
do {
do {
$t190 = ($l32 > 1);
if ($t190) { break 1; }
F1406::run($l2, $l60, $l59);
$l41 = $l9 - (($l31 & 255) ? $l56 : $l48);
F1407::run($l2, $l45, $l41, $l49, $l41);
break 2;
} while (false);
F1406::run($l2, $l54, $l58);
$l41 = ((($l31 & 255) === 2)) ? $l40 : $l55;
F1407::run($l2, $l41, $l47, $l41, $l46);
} while (false);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
F98::run($l2, 1094883, 2);
continue 1;
}
} while (false);
$t191 = (((int)(($l41 < (1.5)))) === 0);
if ($t191) { break 25; }
F1403::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
F98::run($l2, 1094819, 7);
F1380::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094853, 2);
break 26;
} while (false);
$t192 = __loadF64($l31 + 24);
$t193 = (((int)(($t192 > (0.0)))) === 0);
if ($t193) { break 41; }
$t194 = __loadF64($l31 + 32);
$t195 = ($t194 > (0.0));
if ($t195) { break 29; }
break 41;
} while (false);
$t196 = __loadF64($l31 + 24);
$t197 = (((int)(($t196 > (0.0)))) === 0);
if ($t197) { break 40; }
$t198 = __loadF64($l31 + 32);
$t199 = ($t198 > (0.0));
if ($t199) { break 27; }
break 40;
} while (false);
$t200 = __loadF64($l31 + 24);
$l41 = $t200;
$t201 = (((int)(($l41 > (0.0)))) === 0);
if ($t201) { break 39; }
$t202 = __loadF64($l31 + 32);
$l40 = $t202;
$t203 = ($l40 > (0.0));
if ($t203) { break 25; }
break 39;
} while (false);
$t204 = __loadI32($l31 + 40);
$l32 = $t204;
__storeI32($l23 + 228, $l32);
$t205 = __loadF64($l31 + 32);
$l50 = $t205;
$t206 = __loadF64($l31 + 24);
$l46 = $t206;
$t207 = __loadF64($l31 + 16);
$l49 = $t207;
$t208 = __loadF64($l31 + 8);
$l47 = $t208;
$t209 = __loadI328U($l31 + 56);
$l38 = $t209;
$t210 = __loadF64($l31 + 48);
$l45 = $t210;
F1072::run($l3, $l2);
$t211 = ($l45 <= (0.0));
if ($t211) { break 38; }
$l31 = $l32 >> (24 & 31);
$t212 = ($l31 === 0);
if ($t212) { break 38; }
do {
$t213 = (((int)(((\abs(($l46 - $l47))) <= (0.001)))) === 0);
if ($t213) { break 1; }
$t214 = ((\abs(($l50 - $l49))) <= (0.001));
if ($t214) { break 39; }
} while (false);
$t215 = F157::run($l47, $l46);
$l41 = $t215;
$t216 = F152::run($l47, $l46);
$l48 = $t216;
F98::run($l2, 1094018, 2);
F1394::run($l0, $l1, $l2, $l31);
F1408::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l40 = $l9 - $l49;
do {
do {
do {
do {
do {
do {
$t217 = $l38;
if ($t217 === 0) { break 2; } elseif ($t217 === 1) { break 5; } elseif ($t217 === 2) { break 4; } elseif ($t217 === 3) { break 3; } elseif ($t217 === 4) { break 1; } else { break 2; }
} while (false);
$t218 = F152::run(1.0, \floor((($l45 * (1.3333333333333333)) + (0.5))));
$l47 = $t218;
$t219 = F152::run($l45 * (1.61), 1.4);
$l49 = $t219;
$t220 = F152::run($l45 * (3.666667), 3.6);
$l46 = $t220;
$l45 = $l47 * (0.75);
$l47 = $l49 * (1.3333);
$l49 = ($l45 + $l47) * (2.5);
F1409::run($l2, $l41, $l40 - ($l49 * (0.5)), $l48 - $l41, $l49, 1227880);
F668::run($l2, $l45);
F98::run($l2, 1094785, 18);
$l36 = __sat_s64((\floor((__fdiv($l41, $l46)))));
$l41 = $l46 * ((float)$l36);
F1404::run($l2, $l41, $l40, 1244072);
$l49 = $l46 * (0.667);
$l50 = $l46 * (0.333);
$l48 = $l48 + $l46;
$l51 = -$l47;
$l31 = ($l36 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t221 = (((int)(($l41 < $l48))) === 0);
if ($t221) { break 6; }
$l45 = $l40 + (($l31 & 1) ? $l51 : $l47);
F1404::run($l2, $l50 + $l41, $l45, 1243952);
F1404::run($l2, $l49 + $l41, $l45, 1243952);
$l41 = $l46 + $l41;
F1404::run($l2, $l41, $l40, 1244000);
$l31 = $l31 ^ 1;
continue 1;
}
} while (false);
F668::run($l2, $l45);
F98::run($l2, 1093939, 3);
F1410::run($l2, 2, $l45);
F1407::run($l2, $l47, $l40, $l46, $l9 - $l50);
break 22;
} while (false);
$t222 = ($l45 < (2.25));
if ($t222) { break 19; }
break 20;
} while (false);
$t223 = ($l45 < (2.25));
if ($t223) { break 16; }
break 17;
} while (false);
$t224 = F152::run($l45, 0.5);
$l48 = $t224;
$t225 = F152::run($l45, 0.75);
$l41 = $t225;
F668::run($l2, $l48);
F98::run($l2, 1094816, 10);
$l45 = $l9 - $l50;
F1407::run($l2, $l47, $l40 + $l41, $l46, $l41 + $l45);
F1407::run($l2, $l47, $l40 - $l41, $l46, $l45 - $l41);
break 19;
} while (false);
F98::run($l2, 1094853, 2);
break 18;
} while (false);
$t226 = __loadI32($l31 + 40);
$l38 = $t226;
__storeI32($l23 + 224, $l38);
$t227 = __loadF64($l31 + 32);
$l46 = $t227;
$t228 = __loadF64($l31 + 24);
$l47 = $t228;
$t229 = __loadF64($l31 + 16);
$l45 = $t229;
$t230 = __loadF64($l31 + 8);
$l40 = $t230;
$t231 = __loadI328U($l31 + 56);
$l32 = $t231;
$t232 = __loadF64($l31 + 48);
$l41 = $t232;
F1072::run($l3, $l2);
$t233 = ($l41 <= (0.0));
if ($t233) { break 37; }
$l31 = $l38 >> (24 & 31);
$t234 = ($l31 === 0);
if ($t234) { break 37; }
$t235 = ($l32 < 2);
if ($t235) { break 37; }
$l48 = $l47 - $l40;
$l49 = $l46 - $l45;
$l50 = sqrt((($l48 * $l48) + ($l49 * $l49)));
$t236 = ($l50 <= (1.0E-6));
if ($t236) { break 37; }
do {
do {
do {
$t237 = (((int)(((\abs($l48)) >= (\abs($l49))))) === 0);
if ($t237) { break 1; }
$l49 = __fdiv($l49, $l50);
$l48 = __fdiv((-$l48), $l50);
$t238 = ($l48 > (0.0));
if ($t238) { break 2; }
break 3;
} while (false);
$l48 = __fdiv($l48, $l50);
$l49 = __fdiv((-$l49), $l50);
$t239 = (((int)(($l49 > (0.0)))) === 0);
if ($t239) { break 2; }
} while (false);
$l48 = -$l48;
$l49 = -$l49;
} while (false);
F98::run($l2, 1094018, 2);
F1394::run($l0, $l1, $l2, $l31);
do {
do {
do {
do {
do {
do {
do {
do {
$t240 = $l32;
if ($t240 === 0) { break 5; } elseif ($t240 === 1) { break 5; } elseif ($t240 === 2) { break 5; } elseif ($t240 === 3) { break 7; } elseif ($t240 === 4) { break 5; } elseif ($t240 === 5) { break 6; } elseif ($t240 === 6) { break 1; } elseif ($t240 === 7) { break 1; } elseif ($t240 === 8) { break 2; } elseif ($t240 === 9) { break 3; } else { break 5; }
} while (false);
F1396::run(($l23 + 232) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
F987::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
$t241 = __loadI32($l23 + 232);
$l31 = $t241;
$t242 = __loadI32($l23 + 944);
$l38 = $t242;
$l32 = (int)(($l32 === 6));
__storeI32($l23 + 880, ($l32) ? $l31 : $l38);
__storeI32($l23 + 1056, ($l32) ? $l38 : $l31);
F1403::run($l2, ($l23 + 880) & 0xFFFFFFFF, $l41 * (0.5));
F98::run($l2, 1094819, 7);
$l50 = $l41 * (0.25);
$l41 = $l50 * $l49;
$l48 = $l50 * $l48;
F1407::run($l2, $l40 + $l41, $l9 - ($l45 + $l48), $l47 + $l41, $l9 - ($l46 + $l48));
F1408::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
F1407::run($l2, $l40 - $l41, $l9 - ($l45 - $l48), $l47 - $l41, $l9 - ($l46 - $l48));
break 19;
} while (false);
F1396::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
F987::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
} while (false);
$t243 = __loadI32($l23 + 944);
__storeI32($l23 + 232, $t243);
F1403::run($l2, ($l23 + 232) & 0xFFFFFFFF, $l41);
F98::run($l2, 1094819, 7);
F1407::run($l2, $l40, $l9 - $l45, $l47, $l9 - $l46);
break 16;
} while (false);
F1403::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
F1410::run($l2, $l32, $l41);
F1407::run($l2, $l40, $l9 - $l45, $l47, $l9 - $l46);
break 15;
} while (false);
$t244 = (((int)(($l41 < (1.5)))) === 0);
if ($t244) { break 2; }
F1403::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
F98::run($l2, 1094819, 7);
F1407::run($l2, $l40, $l9 - $l45, $l47, $l9 - $l46);
break 14;
} while (false);
F1403::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
$l48 = (($l41 > (0.5))) ? $l41 : (0.5);
$l49 = $l48 * (3.0);
$l31 = (int)(($l41 >= (2.25)));
$t245 = ($l31 === 0);
if ($t245) { break 11; }
$t246 = (((int)(($l50 > $l49))) === 0);
if ($t246) { break 11; }
$t247 = F152::run(2.0, \floor(((__fdiv(($l50 + $l48), $l49)) + (0.5))));
$l48 = $t247;
$l49 = __fdiv($l50, (($l48 + $l48) + ($l48 + (-1.0))));
$l51 = $l49 + $l49;
break 12;
} while (false);
$t248 = F152::run(1.0, \floor((__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0)))));
$l50 = $t248 * (0.75);
F1403::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l50);
F98::run($l2, 1094819, 7);
$l50 = ($l41 - $l50) * (0.5);
$l41 = $l49 * $l50;
$l48 = $l48 * $l50;
F1407::run($l2, $l40 + $l41, $l9 - ($l45 + $l48), $l47 + $l41, $l9 - ($l46 + $l48));
F1407::run($l2, $l40 - $l41, $l9 - ($l45 - $l48), $l47 - $l41, $l9 - ($l46 - $l48));
break 12;
} while (false);
F1072::run($l3, $l2);
F1411::run($l0, $l1, $l2, ($l31 + 8) & 0xFFFFFFFF, $l9);
break 36;
} while (false);
F1412::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, $l9, $l10, $l11, $l22);
break 35;
} while (false);
$t249 = __loadF64($l31 + 32);
$l40 = $t249;
$t250 = (((int)(($l40 > (0.0)))) === 0);
if ($t250) { break 34; }
$t251 = __loadF64($l31 + 40);
$l41 = $t251;
$t252 = ($l41 > (0.0));
if ($t252) { break 19; }
break 34;
} while (false);
$__bloodpdfEngineG0 = ($l23 + 1088) & 0xFFFFFFFF;
return;
} while (false);
F48::run(503956476, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(503956476, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(503956476, 530);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(503956476, 649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(733209589, 597);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l52 = $l48 + $l48;
$l51 = ($l31) ? $l52 : $l49;
$l49 = ($l31) ? $l41 : $l52;
$t253 = (((int)(($l50 > ($l48 * (6.0))))) === 0);
if ($t253) { break 1; }
$l52 = \floor(((__fdiv(($l50 + $l52), ($l48 * (5.0)))) + (0.5)));
$t254 = (((int)(($l52 >= (2.0)))) === 0);
if ($t254) { break 1; }
$t255 = F152::run($l48, __fdiv(($l50 - ($l51 * $l52)), ($l52 + (-1.0))));
$l49 = $t255;
} while (false);
do {
$t256 = (((int)(($l41 < (2.25)))) === 0);
if ($t256) { break 1; }
do {
$t257 = (((int)(((\abs(($l40 - $l47))) < (0.001)))) === 0);
if ($t257) { break 1; }
F1402::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$t258 = F157::run($l45, $l46);
$t259 = F152::run($l45, $l46);
F1413::run($l2, $l40 + ($l41 * (-0.5)), $l9 - $t258, $l9 - $t259, $l41, $l51, $l49);
break 3;
} while (false);
$t260 = (((int)(((\abs(($l45 - $l46))) < (0.001)))) === 0);
if ($t260) { break 1; }
F1402::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$t261 = F157::run($l40, $l47);
$t262 = F152::run($l40, $l47);
F1414::run($l2, $t261, $t262, ($l9 - $l45) + ($l41 * (-0.5)), $l41, $l51, $l49);
break 2;
} while (false);
F1406::run($l2, $l51, $l49);
F1407::run($l2, $l40, $l9 - $l45, $l47, $l9 - $l46);
} while (false);
F98::run($l2, 1094883, 2);
break 25;
} while (false);
$t263 = (((int)(((\abs(($l49 - $l50))) < (0.001)))) === 0);
if ($t263) { break 1; }
$t264 = F152::run(1.0, \floor((($l45 * (1.3333333333333333)) + (0.5))));
$l45 = $t264;
F1402::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l45 = $l45 * (0.75);
$l46 = $l45 * (0.5);
$l40 = $l40 - $l46;
$l31 = 0;
$t265 = F152::run(0.1, $l45 + $l45);
$l47 = $t265;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t266 = (((int)((($l46 + $l41) <= $l48))) === 0);
if ($t266) { break 5; }
$t267 = ($l31 > 4095);
if ($t267) { break 5; }
$t268 = F157::run($l45, $l48 - $l41);
F1409::run($l2, $l41, $l40, $t268, $l45, 1240248);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l41 = $l47 + $l41;
continue 1;
}
} while (false);
F668::run($l2, $l45);
F98::run($l2, 1093939, 3);
F1410::run($l2, 4, $l45);
F1407::run($l2, $l47, $l40, $l46, $l9 - $l50);
break 3;
} while (false);
$t269 = (((int)(((\abs(($l49 - $l50))) < (0.001)))) === 0);
if ($t269) { break 1; }
$t270 = F152::run(1.0, \floor((($l45 * (1.3333333333333333)) + (0.5))));
$l45 = $t270 * (0.75);
$l47 = $l45 * (3.0);
$l46 = $l45 + $l45;
do {
$l49 = $l48 - $l41;
$t271 = (((int)(($l49 > ($l45 * (6.0))))) === 0);
if ($t271) { break 1; }
$l50 = \floor(((__fdiv(($l49 + $l46), ($l45 * (5.0)))) + (0.5)));
$t272 = (((int)(($l50 >= (2.0)))) === 0);
if ($t272) { break 1; }
$t273 = F152::run($l45, __fdiv(($l49 - ($l47 * $l50)), ($l50 + (-1.0))));
$l46 = $t273;
} while (false);
F1402::run($l2, ($l23 + 228) & 0xFFFFFFFF);
F1414::run($l2, $l41, $l48, $l40 + ($l45 * (-0.5)), $l45, $l47, $l46);
break 2;
} while (false);
F668::run($l2, $l45);
F98::run($l2, 1093939, 3);
F1410::run($l2, 3, $l45);
F1407::run($l2, $l47, $l40, $l46, $l9 - $l50);
} while (false);
F98::run($l2, 1094883, 2);
break 20;
} while (false);
F1402::run($l2, ($l23 + 416) & 0xFFFFFFFF);
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t274 = (($l31 & 255) > 3);
if ($t274) { break 4; }
do {
$t275 = ($l38 === 255);
if ($t275) { break 1; }
F1405::run($l2, $l31, $l45, $l49, $l47, $l46, $l53, $l51, $l50, $l52);
} while (false);
do {
do {
$l37 = $l31 & 255;
$t276 = ($l37 > 1);
if ($t276) { break 1; }
$l40 = ($l37) ? $l46 : $l50;
do {
$t277 = ($l32 !== 4);
if ($t277) { break 1; }
F1415::run($l2, 1, 1, $l45, $l49, $l40, $l41, $l41, $l41);
break 3;
} while (false);
F1414::run($l2, $l45, $l49, $l40, $l41, $l60, $l59);
break 2;
} while (false);
$l40 = (($l37 === 2)) ? $l45 : $l51;
do {
$t278 = ($l32 === 4);
if ($t278) { break 1; }
F1413::run($l2, $l40, $l47, $l46, $l41, $l54, $l58);
break 2;
} while (false);
F1415::run($l2, 0, 1, $l50, $l46, $l40, $l41, $l41, $l41);
} while (false);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$t279 = ($l38 === 255);
if ($t279) { continue 1; }
F98::run($l2, 1094883, 2);
continue 1;
}
} while (false);
do {
$t280 = F1379::run(($l23 + 232) & 0xFFFFFFFF);
$t281 = $t280 & 1;
if ($t281) { break 1; }
$l31 = (int)(($l32 !== 3));
$t282 = $l31 & ($l35 ^ 1);
if ($t282) { break 1; }
$t283 = __loadF64($l23 + 232);
$l40 = $t283;
$t284 = __loadF64($l23 + 240);
$l46 = $t284;
$t285 = F152::run(0.0, ($l45 - $l40) - $l46);
$t286 = __loadF64($l23 + 256);
$l48 = $t286;
$t287 = __loadF64($l23 + 248);
$t288 = $l45 - $l48;
$l45 = $t287;
$t289 = F152::run(0.0, $t288 - $l45);
$t290 = __loadF32($l23 + 264);
$l64 = $t290;
$l49 = (($l64 < (0.0))) ? $l40 : $l64;
$t291 = __loadF32($l23 + 276);
$l64 = $t291;
$l50 = (($l64 < (0.0))) ? $l48 : $l64;
$t292 = F152::run(0.0, ($l47 - $l49) - $l50);
$t293 = __loadF32($l23 + 268);
$l64 = $t293;
$l51 = (($l64 < (0.0))) ? $l46 : $l64;
$t294 = __loadF32($l23 + 272);
$l64 = $t294;
$t295 = $l47 - $l51;
$l47 = (($l64 < (0.0))) ? $l45 : $l64;
$t296 = F152::run(0.0, $t295 - $l47);
$l40 = ($l49 * $l49) + ($l40 * $l40);
$t297 = ((($t285 + $t289) + $t292) + $t296) + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l51 * $l51) + ($l46 * $l46);
$t298 = $t297 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l47 * $l47) + ($l45 * $l45);
$t299 = $t298 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l50 * $l50) + ($l48 * $l48);
$l40 = $t299 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
do {
do {
$t300 = $l31;
if ($t300) { break 1; }
do {
do {
$t301 = (((int)(($l41 >= (2.25)))) === 0);
if ($t301) { break 1; }
$t302 = F152::run(4.0, \floor(((__fdiv($l40, ($l41 * (3.0)))) + (0.5))));
$l41 = __fdiv($l40, ($t302 * (3.0)));
$l45 = $l41 + $l41;
break 2;
} while (false);
$l45 = $l41 * (3.0);
$t303 = F152::run(4.0, \floor((__fdiv($l40, ($l41 * (5.0))))));
$l46 = $t303;
$t304 = F152::run($l41, __fdiv(($l40 - ($l45 * $l46)), $l46));
$l41 = $t304;
} while (false);
F1406::run($l2, $l45, $l41);
break 2;
} while (false);
$t305 = F152::run(4.0, \floor(((__fdiv($l40, ($l41 + $l41))) + (0.5))));
$l41 = $t305;
F98::run($l2, 1093649, 7);
F668::run($l2, __fdiv($l40, $l41));
F98::run($l2, 1094820, 6);
} while (false);
F1380::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094853, 2);
break 3;
} while (false);
F1410::run($l2, $l32, $l41);
F1380::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094853, 2);
break 2;
} while (false);
$t306 = F152::run(1.0, \floor((__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0)))));
$l40 = $t306 * (0.75);
$l41 = ($l41 - $l40) * (0.5);
F1399::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
$l45 = -$l41;
F1399::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l45);
F1403::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l40);
F98::run($l2, 1094819, 7);
F1400::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1380::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094853, 2);
$t307 = __loadF64($l23 + 1040);
$t308 = (((int)(($t307 > (0.0)))) === 0);
if ($t308) { break 1; }
$t309 = __loadF64($l23 + 1048);
$t310 = (((int)(($t309 > (0.0)))) === 0);
if ($t310) { break 1; }
F1400::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l45);
F1380::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094853, 2);
} while (false);
F98::run($l2, 1094883, 2);
break 16;
} while (false);
$t311 = __loadF64($l31 + 24);
$l45 = $t311;
$t312 = __loadF64($l31 + 16);
$l46 = $t312;
$t313 = __loadI32($l31 + 8);
$l38 = $t313;
do {
$t314 = __loadI32($l1 + 268);
$t315 = ($t314 === 0);
if ($t315) { break 1; }
$t316 = __loadI64($l1 + 224);
$l36 = __add64($t316, 1);
$t317 = __loadI32($l1 + 216);
$l31 = $t317;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = __add64($l36, -1);
$t318 = ($l36 === 0);
if ($t318) { break 2; }
$t319 = __loadI32($l31);
$l32 = $t319;
$l31 = ($l31 + 4) & 0xFFFFFFFF;
$t320 = ($l32 !== $l38);
if ($t320) { continue 1; }
break 3;
}
} while (false);
$t321 = F74::run($l28, 4, 1007912953);
__storeI32($t321, $l38);
} while (false);
F1072::run($l3, $l2);
F98::run($l2, 1094018, 2);
F1416::run($l2, $l40);
F98::run($l2, 1093904, 5);
F1416::run($l2, $l41);
F99::run($l2, 32);
F1416::run($l2, $l46);
F99::run($l2, 32);
F1416::run($l2, ($l9 - $l45) - $l41);
F98::run($l2, 1055362, 7);
F665::run($l2, $l38);
F98::run($l2, 1094856, 6);
break 15;
} while (false);
$l32 = ($l31 + 40) & 0xFFFFFFFF;
$l38 = ($l31 + 8) & 0xFFFFFFFF;
do {
$t322 = __loadI64($l31 + 112);
$l36 = $t322;
$t323 = ($l36 !== 1);
if ($t323) { break 1; }
$t324 = __loadI32($l31 + 104);
F1392::run($l0, $l1, $l2, $l3, $l38, $l32, ($t324 + 32) & 0xFFFFFFFF, $l9);
break 15;
} while (false);
$t325 = ($l36 === 0);
if ($t325) { break 14; }
$t326 = __loadF64($l31 + 16);
$l46 = $t326;
$t327 = __loadF64($l31 + 8);
$l45 = $t327;
$t328 = __loadI32($l31 + 104);
$t329 = __loadI328U($l31 + 154);
F1417::run(($l23 + 944) & 0xFFFFFFFF, $t328, $l36, $t329, 1.0);
do {
do {
do {
$t330 = __loadI64($l23 + 952);
$l36 = $t330;
$t331 = __ltu64(1, $l36);
if ($t331) { break 1; }
$t332 = __loadI64($l23 + 960);
$t333 = (((int)(($t332 === 0))) === 0);
if ($t333) { break 2; }
break 17;
} while (false);
$t334 = __loadF64($l31 + 136);
$l47 = $t334;
$t335 = __loadI328U($l31 + 152);
$l47 = ($t335) ? ($l41 * $l47) : $l47;
$t336 = F152::run(\abs($l47), \abs(($l41 - $l47)));
$t337 = __loadF64($l31 + 144);
$l48 = $t337;
$t338 = __loadI328U($l31 + 153);
$l48 = ($t338) ? ($l40 * $l48) : $l48;
$t339 = F152::run(\abs($l48), \abs(($l40 - $l48)));
$t340 = F855::run($t336, $t339);
$l49 = $t340 + (2.0);
$t341 = (((int)(($l49 <= (0.1)))) === 0);
if ($t341) { break 2; }
$t342 = __loadI64($l23 + 960);
$t343 = ($t342 === 0);
if ($t343) { break 16; }
} while (false);
$t344 = __loadI6432U($l23 + 944);
F85::run($t344);
break 15;
} while (false);
$t345 = __loadI32($l23 + 944);
$l37 = $t345;
$t346 = __loadF64($l31 + 128);
$l50 = $t346;
$l47 = $l47 + $l45;
$l48 = $l9 - ($l46 + $l48);
$t347 = F1418::run($l0, $l37, $l36, $l50, $l47, $l48, $l49, 0);
$l31 = $t347;
F839::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l36);
do {
do {
do {
$t348 = __loadI328U($l23 + 1024);
$t349 = ($t348 !== 1);
if ($t349) { break 1; }
do {
$t350 = __loadI64($l23 + 960);
$t351 = ($t350 === 0);
if ($t351) { break 1; }
F85::run($l37);
} while (false);
$t352 = __loadI32($l1 + 128);
$l37 = $t352;
$t353 = F74::run($l26, 4, 3804613169);
__storeI32($t353, $l31);
$l36 = 0;
break 2;
} while (false);
do {
$t354 = __loadI328U($l23 + 1025);
$t355 = ($t354 !== 1);
if ($t355) { break 1; }
do {
$t356 = __loadI64($l23 + 960);
$t357 = ($t356 === 0);
if ($t357) { break 1; }
F85::run($l37);
} while (false);
$t358 = __loadI32($l1 + 128);
$l37 = $t358;
$t359 = F74::run($l26, 4, 3804613169);
__storeI32($t359, $l31);
$t360 = __loadI328U($l23 + 1026);
$t361 = F840::run($l0, $l1, __fdiv(((float)$t360), (255.0)), 1.0);
$l36 = ($t361 << (32 & 63)) | 1;
break 2;
} while (false);
__storeI64($l23 + 896, 0);
__storeI64($l23 + 888, 0);
__storeI64($l23 + 880, 0);
$l46 = ($l9 - $l46) - $l40;
$l41 = $l41 + $l45;
$l40 = $l40 + $l46;
F1074::run(($l23 + 880) & 0xFFFFFFFF, $l45, $l46, $l41, $l40);
F848::run(($l23 + 880) & 0xFFFFFFFF, 1220424, $l31);
F98::run(($l23 + 880) & 0xFFFFFFFF, 1068001, 6);
F977::run(($l23 + 1056) & 0xFFFFFFFF, 1220448);
$t362 = __loadI32($l23 + 880);
$l31 = $t362;
$t363 = __loadI64($l23 + 888);
$l33 = $t363;
$t364 = __loadI32($l23 + 1056);
$l42 = $t364;
$t365 = __loadI64($l23 + 1064);
$l39 = $t365;
$t366 = F1077::run($l0, (($l33 === 0)) ? 1298368 : $l31, $l33, (($l39 === 0)) ? 1298368 : $l42, $l39, 0);
$l35 = $t366;
do {
$t367 = __loadI64($l23 + 1072);
$t368 = ($t367 === 0);
if ($t368) { break 1; }
F85::run($l42);
} while (false);
do {
$t369 = __loadI64($l23 + 896);
$t370 = ($t369 === 0);
if ($t370) { break 1; }
F85::run($l31);
} while (false);
$t371 = __loadI32($l1 + 176);
$l31 = $t371;
$t372 = F74::run($l27, 4, 3804613169);
__storeI32($t372, $l35);
$l35 = 1;
$t373 = F1418::run($l0, $l37, $l36, $l50, $l47, $l48, $l49, 1);
$l42 = $t373;
do {
$t374 = __loadI64($l23 + 960);
$t375 = ($t374 === 0);
if ($t375) { break 1; }
F85::run($l37);
} while (false);
$l37 = 0;
__storeI328($l23 + 232, 0);
$t376 = F843::run($l0, $l1, $l42, $l45, $l46, $l41, $l40, ($l23 + 232) & 0xFFFFFFFF);
$l36 = ($t376 << (32 & 63)) | 1;
break 2;
} while (false);
$l31 = 0;
$l35 = 0;
} while (false);
__storeI328($l23 + 24, 0);
F1419::run($l0, $l1, $l2, $l3, $l38, $l32, $l9, $l37, ($l36 & 0xFFFFFFFF), ((__shru64($l36, 32)) & 0xFFFFFFFF), ($l23 + 24) & 0xFFFFFFFF, $l35, $l31, 8);
break 14;
} while (false);
$l38 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
do {
$t377 = __loadI64((($l31 + 168) & 0xFFFFFFFF));
$l36 = $t377;
$t378 = ($l36 !== 1);
if ($t378) { break 1; }
$t379 = __loadI32($l31 + 160);
F1392::run($l0, $l1, $l2, $l3, $l32, $l38, ($t379 + 32) & 0xFFFFFFFF, $l9);
break 14;
} while (false);
F853::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, ($l31 + 104) & 0xFFFFFFFF, 0.0);
do {
$t380 = __loadI328U($l23 + 232);
$t381 = ($t380 !== 1);
if ($t381) { break 1; }
__copy($__bloodpdfEngineM, ($l23 + 328) & 0xFFFFFFFF, $l29, 88);
$t382 = __loadI32($l23 + 408);
$t383 = __loadI328U($l23 + 400);
$t384 = __loadI32($l23 + 404);
F1419::run($l0, $l1, $l2, $l3, $l32, $l38, $l9, $t382, $t383, $t384, ($l23 + 328) & 0xFFFFFFFF, 0, 0, 8);
break 14;
} while (false);
$t385 = ($l36 === 0);
if ($t385) { break 13; }
$t386 = __loadI32($l31 + 160);
F1392::run($l0, $l1, $l2, $l3, $l32, $l38, ((($t386 + (__mul32((($l36 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF, $l9);
break 13;
} while (false);
$l38 = ($l31 + 104) & 0xFFFFFFFF;
$l37 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
do {
$t387 = __loadI64($l31 + 112);
$t388 = ($t387 !== 1);
if ($t388) { break 1; }
$t389 = __loadI32($l38);
F1392::run($l0, $l1, $l2, $l3, $l32, $l37, ($t389 + 32) & 0xFFFFFFFF, $l9);
break 13;
} while (false);
F1377::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, $l38);
$t390 = __loadI328U($l23 + 232);
$t391 = ($t390 !== 1);
if ($t391) { break 12; }
__storeI328($l23 + 80, 0);
$t392 = __loadI32($l23 + 272);
$t393 = __loadI328U($l23 + 256);
$t394 = __loadI32($l23 + 260);
F1419::run($l0, $l1, $l2, $l3, $l32, $l37, $l9, $t392, $t393, $t394, ($l23 + 80) & 0xFFFFFFFF, 0, 0, 4);
break 12;
} while (false);
$l6 = $l39;
break 11;
} while (false);
F98::run($l2, 1094051, 4);
break 10;
} while (false);
$l32 = ($l31 + 40) & 0xFFFFFFFF;
F1395::run(($l23 + 232) & 0xFFFFFFFF, $l32, $l41, $l40);
$t395 = __loadF64($l23 + 232);
$t396 = __loadF64($l23 + 240);
$t397 = F152::run($t395, $t396);
$t398 = __loadF64($l23 + 248);
$t399 = __loadF64($l23 + 256);
$t400 = F152::run($t398, $t399);
$t401 = F152::run($t397, $t400);
F1380::run($l2, ($l31 + 8) & 0xFFFFFFFF, $l32, $l9, (($t401 <= (2.5))) ? 2 : 4);
} while (false);
F98::run($l2, 1094051, 4);
break 8;
} while (false);
$t402 = __loadI64((($l31 + 24) & 0xFFFFFFFF));
$l65 = $t402;
$t403 = ($l65 === 0);
if ($t403) { break 1; }
$t404 = __loadI32($l31 + 16);
$l37 = $t404;
$t405 = F1385::run($l0, $l1, $l37, $l65, $l38, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l31 = $t405;
F98::run($l2, 1094018, 2);
F1386::run($l2, $l31);
$l32 = __mul32($l32, 624);
$l31 = ($l24 + $l32) & 0xFFFFFFFF;
$l38 = 1;
$l39 = __add64($l6, 1);
$l36 = $l39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t406 = __ltu64($l36, $l7);
if ($t406) { break 1; }
$l66 = $l7;
break 2;
} while (false);
$t407 = ($l5 === $l36);
if ($t407) { break 4; }
do {
do {
$t408 = __loadI328U($l31);
$t409 = ($t408 + 4294967287) & 0xFFFFFFFF;
if ($t409 === 0) { break 1; } elseif ($t409 === 1) { break 2; } else { break 4; }
} while (false);
$l38 = ($l38 + 1) & 0xFFFFFFFF;
$t410 = $l38;
if ($t410) { break 3; }
F45::run(503956476, 291);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l38 = ($l38 + 4294967295) & 0xFFFFFFFF;
$t411 = $l38;
if ($t411) { break 2; }
$l66 = $l36;
} while (false);
$l36 = (__ltu64($l7, $l36)) ? $l7 : $l36;
$l33 = (__ltu64($l39, $l36)) ? $l36 : $l39;
$t412 = F1420::run($l37, $l65);
$l37 = $t412;
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t413 = ($l33 === $l36);
if ($t413) { break 6; }
do {
do {
$t414 = ($l5 === $l36);
if ($t414) { break 1; }
do {
do {
do {
do {
do {
$l31 = ($l4 + $l32) & 0xFFFFFFFF;
$t415 = __loadI328U((($l31 + 624) & 0xFFFFFFFF));
$l38 = $t415;
$t416 = ($l38 + 4294967282) & 0xFFFFFFFF;
if ($t416 === 0) { break 2; } elseif ($t416 === 1) { break 7; } elseif ($t416 === 2) { break 2; } else { break 1; }
} while (false);
$t417 = ($l38 + 4294967272) & 0xFFFFFFFF;
if ($t417 === 0) { break 2; } elseif ($t417 === 1) { break 6; } elseif ($t417 === 2) { break 1; } else { break 3; }
} while (false);
$t418 = (($l37 & 1) === 0);
if ($t418) { break 5; }
break 3;
} while (false);
do {
$t419 = __loadI328U((($l31 + 952) & 0xFFFFFFFF));
$t420 = ($t419 === 0);
if ($t420) { break 1; }
$t421 = __loadI32((($l31 + 960) & 0xFFFFFFFF));
$t422 = __loadI64((($l31 + 968) & 0xFFFFFFFF));
$l65 = $t422;
$t423 = F1421::run((($l65 === 0)) ? 1298368 : $t421, $l65);
$t424 = $t423 & 1;
if ($t424) { break 3; }
} while (false);
do {
$t425 = __loadI328U((($l31 + 1032) & 0xFFFFFFFF));
$t426 = ($t425 === 0);
if ($t426) { break 1; }
$t427 = __loadI32((($l31 + 1040) & 0xFFFFFFFF));
$t428 = __loadI64((($l31 + 1048) & 0xFFFFFFFF));
$l65 = $t428;
$t429 = F1421::run((($l65 === 0)) ? 1298368 : $t427, $l65);
$t430 = $t429 & 1;
if ($t430) { break 3; }
} while (false);
do {
$t431 = __loadI328U((($l31 + 632) & 0xFFFFFFFF));
$t432 = ($t431 === 0);
if ($t432) { break 1; }
$t433 = __loadI32((($l31 + 696) & 0xFFFFFFFF));
$t434 = __loadI64((($l31 + 704) & 0xFFFFFFFF));
$l65 = $t434;
$t435 = F1421::run((($l65 === 0)) ? 1298368 : $t433, $l65);
$t436 = $t435 & 1;
if ($t436) { break 3; }
} while (false);
$t437 = __loadI328U((($l31 + 792) & 0xFFFFFFFF));
$t438 = ($t437 === 0);
if ($t438) { break 4; }
$t439 = __loadI32((($l31 + 856) & 0xFFFFFFFF));
$t440 = __loadI64((($l31 + 864) & 0xFFFFFFFF));
$l65 = $t440;
$t441 = F1421::run((($l65 === 0)) ? 1298368 : $t439, $l65);
$t442 = $t441 & 1;
if ($t442) { break 2; }
break 4;
} while (false);
$t443 = ($l38 !== 9);
if ($t443) { break 3; }
} while (false);
$t444 = !__ltu64($l36, $l66);
if ($t444) { break 8; }
F1422::run($l0, $l1, $l2, $l4, $l5, $l39, $l66, 1.0, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = __add64($l66, -1);
break 8;
} while (false);
F48::run(1984834427, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = __add64($l36, 1);
$l32 = ($l32 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l31 = ($l31 + 624) & 0xFFFFFFFF;
$l36 = __add64($l36, 1);
continue 1;
}
} while (false);
F48::run(503956476, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F98::run($l2, 1094018, 2);
} while (false);
F660::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
break 5;
} while (false);
F1422::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, $l32, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l36;
break 4;
} while (false);
F1422::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l36;
break 3;
} while (false);
$l36 = __add64($l36, -1);
__storeI64($l1 + 248, $l36);
$t445 = __loadI32($l1 + 240);
$l31 = ($t445 + (__mul32((($l36 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t446 = __loadF64($l31 + 40);
$l41 = $t446;
$t447 = __loadF64($l31 + 32);
$l40 = $t447;
$t448 = __loadF64($l31 + 16);
$l45 = $t448;
$t449 = __loadF64($l31 + 8);
$l46 = $t449;
$t450 = __loadF64($l31 + 24);
$l47 = $t450;
$t451 = __loadF64($l31);
$l48 = $t451;
} while (false);
__storeF64($l1 + 32, $l40);
__storeF64($l1 + 8, $l46);
__storeF64($l1 + 24, $l47);
__storeF64($l1, $l48);
__storeF64($l1 + 40, $l41);
__storeF64($l1 + 16, $l45);
F1072::run($l3, $l2);
F98::run($l2, 1094883, 2);
F660::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
} while (false);
do {
$t452 = ($l30 === 0);
if ($t452) { break 1; }
F98::run($l2, 1094934, 4);
} while (false);
$l6 = __add64($l6, 1);
$t453 = ($l6 !== 0);
if ($t453) { continue 1; }
break;
}
F45::run(503956476, 1212);
throw new \RuntimeException('wasm trap: unreachable');
}
}
