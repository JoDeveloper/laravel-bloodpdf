<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F368 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l2 = ($__bloodpdfEngineG0 - 1952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__copy($__bloodpdfEngineM, ($l2 + 464) & 0xFFFFFFFF, 1224064, 464);
F1721::run(($l2 + 464) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l2, ($l2 + 464) & 0xFFFFFFFF, 464);
F1721::run($l2);
F1722::run(($l2 + 464) & 0xFFFFFFFF);
$t0 = __loadI328U($l2 + 462);
$l3 = $t0;
$t1 = __loadI328U($l2 + 461);
$l4 = $t1;
$t2 = __loadI328U($l2 + 460);
$l5 = $t2;
$t3 = __loadI328U($l2 + 459);
$l6 = $t3;
$t4 = __loadI328U($l2 + 458);
$l7 = $t4;
$t5 = __loadI328U($l2 + 457);
$l8 = $t5;
$t6 = __loadI328U($l2 + 456);
$l9 = $t6;
$t7 = __loadI64($l2 + 384);
__storeI64($l2 + 1368, $t7);
$t8 = __loadI64($l2 + 392);
__storeI64($l2 + 1376, $t8);
$t9 = __loadI64($l2 + 400);
__storeI64($l2 + 1384, $t9);
$t10 = __loadI64($l2 + 424);
__storeI64($l2 + 1360, $t10);
$t11 = __loadI64($l2 + 416);
__storeI64($l2 + 1352, $t11);
$t12 = __loadI64($l2 + 408);
__storeI64($l2 + 1344, $t12);
__copy($__bloodpdfEngineM, ($l2 + 1216) & 0xFFFFFFFF, $l2, 128);
__copy($__bloodpdfEngineM, ($l2 + 1088) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l2 + 960) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF, 128);
__storeI328($l2 + 935, $l9 & 1);
__storeI328($l2 + 934, $l8 & 1);
__storeI328($l2 + 933, $l7 & 1);
__storeI328($l2 + 932, $l6 & 1);
__storeI328($l2 + 931, $l5 & 1);
__storeI328($l2 + 930, $l4 & 1);
$t13 = __loadI64($l2 + 448);
__storeI64($l2 + 952, $t13);
$t14 = __loadI64($l2 + 440);
__storeI64($l2 + 944, $t14);
$t15 = __loadI64($l2 + 432);
__storeI64($l2 + 936, $t15);
$l10 = $l3 & 1;
$l11 = ((($l2 + 1864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = ((($l2 + 1464) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l13 = ((($l2 + 1464) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
$t16 = __loadI64($l1 + 8);
$l14 = $t16;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l15 === $l14);
if ($t17) { break 2; }
do {
$t18 = __loadI32($l1);
$l9 = ($t18 + (__mul32((($l15 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l16 = ($l9 + 80) & 0xFFFFFFFF;
$t19 = __loadI64($l16);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
__storeI328($l2 + 931, 0);
$l10 = 1;
} while (false);
$l15 = __add64($l15, 1);
$l17 = ($l9 + 72) & 0xFFFFFFFF;
F1723::run(($l2 + 1864) & 0xFFFFFFFF, $l9);
$t21 = __loadI328U($l2 + 1864);
$t22 = ($t21 === 0);
if ($t22) { continue 1; }
$t23 = __loadI32($l2 + 1872);
$l3 = $t23;
$t24 = __loadI64($l2 + 1880);
$l18 = $t24;
F1724::run($l11, ($l2 + 935) & 0xFFFFFFFF, ($l2 + 934) & 0xFFFFFFFF, ($l2 + 933) & 0xFFFFFFFF, ($l2 + 932) & 0xFFFFFFFF, ($l2 + 931) & 0xFFFFFFFF, ($l2 + 930) & 0xFFFFFFFF);
do {
$l19 = __add64($l18, -1);
$t25 = __ltu64($l18, $l19);
if ($t25) { break 1; }
$t26 = __loadI32($l2 + 1376);
$l20 = $t26;
__copy($__bloodpdfEngineM, ($l2 + 1608) & 0xFFFFFFFF, ($l3 + (((($l19 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 128);
F1725::run(($l2 + 1608) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 1736) & 0xFFFFFFFF, ($l2 + 1608) & 0xFFFFFFFF, 128);
$l8 = ($l9 + 24) & 0xFFFFFFFF;
$t27 = __loadI64($l9 + 32);
$l21 = $t27;
$l5 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __mul32((($l19 & 0xFFFFFFFF)), 56);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = $l19;
$t28 = ($l21 === $l22);
if ($t28) { break 2; }
$t29 = __loadI32($l8);
$l6 = $t29;
$l3 = ($l6 + $l4) & 0xFFFFFFFF;
$t30 = F66::run($l3, 1240624);
$l5 = $t30 | $l5;
do {
do {
$t31 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l19 = $t31;
$t32 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l19 < -6917529027641081856));
$l19 = ($l7) ? ((__shru64($l19, 56)) & 31) : $t32;
$t33 = ($l19 === 9);
if ($t33) { break 1; }
$t34 = ($l19 !== 14);
if ($t34) { break 2; }
$t35 = __loadI32($l3);
$t36 = F21::run(($l7) ? $l3 : $t35, 1057886, 14);
$t37 = ($t36 === 0);
if ($t37) { break 5; }
break 2;
} while (false);
$t38 = __loadI32($l3);
$t39 = F21::run(($l7) ? $l3 : $t38, 1053672, 9);
$t40 = ($t39 === 0);
if ($t40) { break 4; }
} while (false);
$l19 = __add64($l22, 1);
$l4 = ($l4 + 56) & 0xFFFFFFFF;
$t41 = F344::run(((($l6 + $l4) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, 1223944);
$t42 = $t41 & 1;
if ($t42) { break 3; }
continue 1;
}
} while (false);
$t43 = __loadI64($l9 + 32);
$l22 = $t43;
$l19 = 0;
$l3 = 4294967240;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t44 = ($l22 !== $l19);
if ($t44) { break 1; }
$l19 = $l22;
break 3;
} while (false);
$l19 = __add64($l19, 1);
$t45 = __loadI32($l8);
$l3 = ($l3 + 56) & 0xFFFFFFFF;
$t46 = F302::run(($t45 + $l3) & 0xFFFFFFFF, 1247832);
$t47 = (($t46 & 1) === 0);
if ($t47) { continue 1; }
break;
}
$l19 = __add64($l19, -1);
} while (false);
$l4 = (int)(__ltu64($l19, $l22));
do {
do {
do {
$t48 = ($l18 !== 1);
if ($t48) { break 1; }
$t49 = __loadI64($l2 + 1816);
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
$t51 = __loadI64($l2 + 1840);
$t52 = ($t51 === 0);
if ($t52) { break 2; }
} while (false);
$l3 = 0;
$t53 = __loadI64($l2 + 1768);
$l19 = $t53;
break 2;
} while (false);
$l3 = 0;
$t54 = __loadI64($l2 + 1768);
$l22 = $t54;
do {
$t55 = __loadI64($l16);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
$l19 = $l22;
break 2;
} while (false);
$l19 = 1;
$t57 = __ltu64(1, $l22);
if ($t57) { break 1; }
do {
do {
do {
$t58 = ($l22 & 0xFFFFFFFF);
if ($t58 === 0) { break 1; } elseif ($t58 === 1) { break 2; } else { break 1; }
} while (false);
$l19 = 0;
$t59 = __loadI64($l2 + 1792);
$l22 = $t59;
$t60 = (((int)(($l22 === 0))) === 0);
if ($t60) { break 2; }
$l3 = 1;
break 3;
} while (false);
$t61 = __loadI64($l2 + 1752);
$l22 = $t61;
$t62 = __loadI64($l2 + 1744);
$t63 = (((($l22 < -6917529027641081856)) ? ((__shru64($l22, 56)) & 31) : $t62) !== 0);
if ($t63) { break 2; }
$t64 = __loadI64($l2 + 1792);
$l3 = (int)(($t64 === 0));
break 2;
} while (false);
$t65 = __loadI64($l2 + 1752);
$l21 = $t65;
$t66 = __loadI64($l2 + 1744);
$l3 = ((int)((((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t66) === 0))) & ((int)(($l22 === 1)));
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 1464) & 0xFFFFFFFF, $l11, 80);
$t67 = __loadI64($l8 + 16);
__storeI64($l13 + 16, $t67);
$t68 = __loadI64($l8 + 8);
__storeI64($l13 + 8, $t68);
$t69 = __loadI64($l8);
__storeI64($l13, $t69);
F1726::run($l13);
$t70 = __loadI64($l17);
__storeI64($l12, $t70);
$t71 = __loadI64($l17 + 8);
__storeI64($l12 + 8, $t71);
$t72 = __loadI64($l17 + 16);
__storeI64($l12 + 16, $t72);
$t73 = __loadI64($l9 + 96);
$l22 = $t73;
F1727::run($l12);
__storeI328($l2 + 1603, $l3);
__storeI328($l2 + 1602, $l4);
__storeI328($l2 + 1601, $l5 & 1);
__storeI328($l2 + 1600, 0);
__storeI64($l2 + 1592, $l22);
$t74 = F74::run(($l2 + 1368) & 0xFFFFFFFF, 144, 2296586169);
__copy($__bloodpdfEngineM, $t74, ($l2 + 1464) & 0xFFFFFFFF, 144);
do {
$t75 = ($l19 === 0);
if ($t75) { break 1; }
$t76 = __loadI32($l2 + 1760);
$l3 = $t76;
$t77 = __loadI64($l3);
__storeI64($l2 + 1440, $t77);
$t78 = __loadI64($l3 + 8);
__storeI64($l2 + 1448, $t78);
$t79 = __loadI64($l3 + 16);
$l19 = $t79;
__storeI64($l2 + 1456, $l19);
do {
do {
$t80 = ($l19 > 0);
if ($t80) { break 1; }
$t81 = ($l19 !== -5764607523034234880);
if ($t81) { break 2; }
} while (false);
F73::run(($l2 + 1440) & 0xFFFFFFFF);
$t82 = __loadI64($l2 + 1456);
$l19 = $t82;
} while (false);
F1728::run(($l2 + 1736) & 0xFFFFFFFF);
$t83 = __loadI32($l2 + 1440);
$t84 = __loadI32($l2 + 1444);
$t85 = __loadI64($l2 + 1448);
F1729::run(($l2 + 1216) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t83, $t84, $t85, $l19, $l20);
continue 5;
} while (false);
do {
$t86 = __loadI64($l2 + 1792);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$t88 = __loadI32($l2 + 1784);
$l3 = $t88;
$t89 = __loadI64($l3);
__storeI64($l2 + 1416, $t89);
$t90 = __loadI64($l3 + 8);
__storeI64($l2 + 1424, $t90);
$t91 = __loadI64($l3 + 16);
$l19 = $t91;
__storeI64($l2 + 1432, $l19);
do {
do {
$t92 = ($l19 > 0);
if ($t92) { break 1; }
$t93 = ($l19 !== -5764607523034234880);
if ($t93) { break 2; }
} while (false);
F73::run(($l2 + 1416) & 0xFFFFFFFF);
$t94 = __loadI64($l2 + 1432);
$l19 = $t94;
} while (false);
F1728::run(($l2 + 1736) & 0xFFFFFFFF);
$t95 = __loadI32($l2 + 1416);
$t96 = __loadI32($l2 + 1420);
$t97 = __loadI64($l2 + 1424);
F1729::run(($l2 + 1088) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t95, $t96, $t97, $l19, $l20);
continue 5;
} while (false);
do {
$t98 = __loadI64($l2 + 1752);
$l19 = $t98;
$t99 = __loadI64($l2 + 1744);
$t100 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $t99) === 0);
if ($t100) { break 1; }
$t101 = __loadI64($l2 + 1752);
$l19 = $t101;
__storeI64($l2 + 1408, $l19);
$t102 = __loadI64($l2 + 1744);
__storeI64($l2 + 1400, $t102);
$t103 = __loadI64($l2 + 1736);
__storeI64($l2 + 1392, $t103);
do {
do {
$t104 = ($l19 > 0);
if ($t104) { break 1; }
$t105 = ($l19 !== -5764607523034234880);
if ($t105) { break 2; }
} while (false);
F73::run(($l2 + 1392) & 0xFFFFFFFF);
$t106 = __loadI64($l2 + 1408);
$l19 = $t106;
} while (false);
F1728::run(($l2 + 1736) & 0xFFFFFFFF);
$t107 = __loadI32($l2 + 1392);
$t108 = __loadI32($l2 + 1396);
$t109 = __loadI64($l2 + 1400);
F1729::run(($l2 + 960) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t107, $t108, $t109, $l19, $l20);
continue 5;
} while (false);
F1728::run(($l2 + 1736) & 0xFFFFFFFF);
$t110 = F74::run(($l2 + 936) & 0xFFFFFFFF, 4, 2296586169);
__storeI32($t110, $l20);
continue 4;
} while (false);
$l19 = __add64($l22, 1);
$l10 = 1;
continue 1;
}
} while (false);
break;
}
F45::run(1148293084, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t111 = __loadI64($l2 + 1384);
__storeI64($l0 + 400, $t111);
$t112 = __loadI64($l2 + 1376);
__storeI64($l0 + 392, $t112);
$t113 = __loadI64($l2 + 1368);
__storeI64($l0 + 384, $t113);
$t114 = __loadI64($l2 + 1344);
__storeI64($l0 + 408, $t114);
$t115 = __loadI64($l2 + 1352);
__storeI64($l0 + 416, $t115);
$t116 = __loadI64($l2 + 1360);
__storeI64($l0 + 424, $t116);
__copy($__bloodpdfEngineM, $l0, ($l2 + 1216) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 128) & 0xFFFFFFFF, ($l2 + 1088) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 256) & 0xFFFFFFFF, ($l2 + 960) & 0xFFFFFFFF, 128);
__storeI328($l0 + 462, $l10);
$t117 = __loadI64($l2 + 952);
__storeI64($l0 + 448, $t117);
$t118 = __loadI64($l2 + 944);
__storeI64($l0 + 440, $t118);
$t119 = __loadI64($l2 + 936);
__storeI64($l0 + 432, $t119);
$t120 = __loadI328U($l2 + 930);
__storeI328($l0 + 461, $t120);
$t121 = __loadI328U($l2 + 931);
__storeI328($l0 + 460, $t121);
$t122 = __loadI328U($l2 + 932);
__storeI328($l0 + 459, $t122);
$t123 = __loadI328U($l2 + 933);
__storeI328($l0 + 458, $t123);
$t124 = __loadI328U($l2 + 934);
__storeI328($l0 + 457, $t124);
$t125 = __loadI328U($l2 + 935);
__storeI328($l0 + 456, $t125);
$__bloodpdfEngineG0 = ($l2 + 1952) & 0xFFFFFFFF;
}
}
