<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F675 {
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
$l2 = ($__bloodpdfEngineG0 - 1888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__copy($__bloodpdfEngineM, ($l2 + 504) & 0xFFFFFFFF, 379088, 464);
F1272::run(($l2 + 504) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, ($l2 + 504) & 0xFFFFFFFF, 464);
F1272::run(($l2 + 40) & 0xFFFFFFFF);
F474::run(($l2 + 504) & 0xFFFFFFFF);
$t0 = __loadI64($l2 + 448);
__storeI64($l2 + 1360, $t0);
$t1 = __loadI64($l2 + 456);
__storeI64($l2 + 1368, $t1);
$t2 = __loadI64($l2 + 464);
__storeI64($l2 + 1376, $t2);
$t3 = __loadI32($l2 + 424);
$l3 = $t3;
$t4 = __loadI32($l2 + 428);
$l4 = $t4;
$t5 = __loadI64($l2 + 432);
$l5 = $t5;
$t6 = __loadI64($l2 + 440);
$l6 = $t6;
$t7 = __loadI328U($l2 + 502);
$l7 = $t7;
$t8 = __loadI328U($l2 + 501);
$l8 = $t8;
$t9 = __loadI328U($l2 + 500);
$l9 = $t9;
__copy($__bloodpdfEngineM, ($l2 + 1232) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l2 + 1104) & 0xFFFFFFFF, ((($l2 + 40) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l2 + 976) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF, 128);
__storeI328($l2 + 971, $l9 & 1);
__storeI328($l2 + 970, $l8 & 1);
$t10 = __loadI328U($l2 + 496);
__storeI328($l2 + 975, $t10 & 1);
$t11 = __loadI328U($l2 + 497);
__storeI328($l2 + 974, $t11 & 1);
$t12 = __loadI328U($l2 + 498);
__storeI328($l2 + 973, $t12 & 1);
$t13 = __loadI328U($l2 + 499);
__storeI328($l2 + 972, $t13 & 1);
$l10 = $l7 & 1;
$t14 = __loadI64($l2 + 488);
$l11 = $t14;
$t15 = __loadI64($l2 + 480);
$l12 = $t15;
$t16 = __loadI32($l2 + 476);
$l13 = $t16;
$t17 = __loadI32($l2 + 472);
$l14 = $t17;
$l15 = ((($l2 + 1800) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l2 + 1456) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l17 = ((($l2 + 1456) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
$t18 = __loadI64($l1 + 8);
$l18 = $t18;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __mul32((($l19 & 0xFFFFFFFF)), 104);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l18 === $l19);
if ($t19) { break 2; }
do {
$t20 = __loadI32($l1);
$l9 = $t20;
$l8 = ($l9 + $l7) & 0xFFFFFFFF;
$t21 = __loadI64((($l8 + 80) & 0xFFFFFFFF));
$t22 = ($t21 === 0);
if ($t22) { break 1; }
__storeI328($l2 + 971, 0);
$l10 = 1;
} while (false);
F1265::run(($l2 + 1800) & 0xFFFFFFFF, $l8);
$l19 = __add64($l19, 1);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$t23 = __loadI328U($l2 + 1800);
$t24 = ($t23 === 0);
if ($t24) { continue 1; }
break;
}
$t25 = __loadI32($l2 + 1808);
$l8 = $t25;
$t26 = __loadI64($l2 + 1816);
$l20 = $t26;
F1267::run($l15, ($l2 + 975) & 0xFFFFFFFF, ($l2 + 974) & 0xFFFFFFFF, ($l2 + 973) & 0xFFFFFFFF, ($l2 + 972) & 0xFFFFFFFF, ($l2 + 971) & 0xFFFFFFFF, ($l2 + 970) & 0xFFFFFFFF);
$l21 = __add64($l20, -1);
$t27 = __ltu64($l20, $l21);
if ($t27) { break 2; }
$l22 = ((($l9 + $l7) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l23 = ($l22 + 72) & 0xFFFFFFFF;
$l24 = ($l5 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 1600) & 0xFFFFFFFF, ($l8 + (((($l21 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 128);
$l25 = ($l22 + 24) & 0xFFFFFFFF;
F1273::run(($l2 + 1600) & 0xFFFFFFFF);
$t28 = __loadI64($l22 + 32);
$l26 = $t28;
$l9 = 0;
$l21 = 0;
$t29 = __loadI64($l2 + 1704);
$l27 = $t29;
$t30 = __loadI64($l2 + 1680);
$l28 = $t30;
$t31 = __loadI64($l2 + 1656);
$l29 = $t31;
$t32 = __loadI32($l2 + 1648);
$l30 = $t32;
$t33 = __loadI64($l2 + 1632);
$l31 = $t33;
$t34 = __loadI32($l2 + 1624);
$l32 = $t34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __mul32((($l21 & 0xFFFFFFFF)), 56);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = $l21;
$t35 = ($l26 === $l33);
if ($t35) { break 2; }
__storeI64($l2 + 1792, 0);
__storeI64($l2 + 1784, 2);
__storeI32($l2 + 1780, 0);
__storeI32($l2 + 1776, 301596);
$t36 = __loadI32($l25);
$l34 = $t36;
$l7 = ($l34 + $l8) & 0xFFFFFFFF;
$t37 = F165::run($l7, ($l2 + 1776) & 0xFFFFFFFF);
$l9 = $t37 | $l9;
do {
do {
do {
$t38 = __loadI64((($l7 + 16) & 0xFFFFFFFF));
$l21 = $t38;
$t39 = __loadI64((($l7 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l21 < -6917529027641081856));
$l21 = ($l35) ? ((__shru64($l21, 56)) & 31) : $t39;
$t40 = ($l21 === 9);
if ($t40) { break 1; }
$t41 = ($l21 !== 14);
if ($t41) { break 2; }
$t42 = __loadI32($l7);
$t43 = F20::run(($l35) ? $l7 : $t42, 270371, 14);
$t44 = $t43;
if ($t44) { break 2; }
break 3;
} while (false);
$t45 = __loadI32($l7);
$t46 = F20::run(($l35) ? $l7 : $t45, 266436, 9);
$t47 = ($t46 === 0);
if ($t47) { break 2; }
} while (false);
__storeI64($l2 + 1768, 0);
__storeI64($l2 + 1760, 2);
__storeI32($l2 + 1756, 0);
__storeI32($l2 + 1752, 266783);
$l21 = __add64($l33, 1);
$l8 = ($l8 + 56) & 0xFFFFFFFF;
$t48 = F210::run(((($l34 + $l8) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, ($l2 + 1752) & 0xFFFFFFFF);
$t49 = (($t48 & 1) === 0);
if ($t49) { continue 2; }
} while (false);
break;
}
$l21 = __add64($l33, 1);
$l10 = 1;
continue 2;
} while (false);
break;
}
$t50 = __loadI64($l22 + 32);
$l33 = $t50;
$l21 = 0;
$l7 = 4294967240;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t51 = ($l33 !== $l21);
if ($t51) { break 1; }
$l21 = $l33;
break 3;
} while (false);
__storeI64($l2 + 1744, 0);
__storeI64($l2 + 1736, 7);
__storeI32($l2 + 1732, 0);
__storeI32($l2 + 1728, 264112);
$l21 = __add64($l21, 1);
$t52 = __loadI32($l25);
$l7 = ($l7 + 56) & 0xFFFFFFFF;
$t53 = F674::run(($t52 + $l7) & 0xFFFFFFFF, ($l2 + 1728) & 0xFFFFFFFF);
$t54 = (($t53 & 1) === 0);
if ($t54) { continue 1; }
break;
}
$l21 = __add64($l21, -1);
} while (false);
$l8 = (int)(__ltu64($l21, $l33));
$l7 = 0;
do {
$t55 = ($l20 !== 1);
if ($t55) { break 1; }
$t56 = ($l28 !== 0);
if ($t56) { break 1; }
$t57 = ($l27 !== 0);
if ($t57) { break 1; }
$t58 = __loadI64((($l22 + 80) & 0xFFFFFFFF));
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
$t60 = __ltu64(1, $l31);
if ($t60) { break 1; }
do {
do {
do {
$t61 = ($l31 & 0xFFFFFFFF);
if ($t61 === 0) { break 1; } elseif ($t61 === 1) { break 2; } else { break 1; }
} while (false);
$t62 = (((int)(($l29 === 0))) === 0);
if ($t62) { break 2; }
$l7 = 1;
break 3;
} while (false);
$t63 = __loadI64($l2 + 1616);
$l21 = $t63;
$t64 = __loadI64($l2 + 1608);
$l7 = (int)(((((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t64) | $l29) === 0));
break 2;
} while (false);
$t65 = __loadI64($l2 + 1616);
$l21 = $t65;
$t66 = __loadI64($l2 + 1608);
$l7 = ((int)((((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t66) === 0))) & ((int)(($l29 === 1)));
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 1456) & 0xFFFFFFFF, $l15, 80);
$t67 = __loadI64($l25 + 16);
__storeI64($l17 + 16, $t67);
$t68 = __loadI64($l25 + 8);
__storeI64($l17 + 8, $t68);
$t69 = __loadI64($l25);
__storeI64($l17, $t69);
F682::run($l17);
$t70 = __loadI64($l23);
__storeI64($l16, $t70);
$t71 = __loadI64($l23 + 8);
__storeI64($l16 + 8, $t71);
$t72 = __loadI64($l23 + 16);
__storeI64($l16 + 16, $t72);
$t73 = __loadI64($l22 + 96);
$l21 = $t73;
F683::run($l16);
__storeI328($l2 + 1595, $l7);
__storeI328($l2 + 1594, $l8);
__storeI328($l2 + 1593, $l9 & 1);
__storeI328($l2 + 1592, 0);
__storeI64($l2 + 1584, $l21);
do {
$t74 = __ltu64($l5, $l6);
if ($t74) { break 1; }
F68::run(($l2 + 24) & 0xFFFFFFFF, $l3, $l5, $l6, 144, 2296586169);
$l4 = 0;
$t75 = __loadI32($l2 + 24);
$l3 = $t75;
$t76 = __loadI64($l2 + 32);
$l6 = $t76;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32($l24, 144))) & 0xFFFFFFFF, ($l2 + 1456) & 0xFFFFFFFF, 144);
$l5 = __add64($l5, 1);
do {
$t77 = ($l31 === 0);
if ($t77) { break 1; }
$t78 = __loadI64($l32 + 16);
$l21 = $t78;
__storeI64($l2 + 1448, $l21);
$t79 = __loadI64($l32 + 8);
__storeI64($l2 + 1440, $t79);
$t80 = __loadI64($l32);
__storeI64($l2 + 1432, $t80);
do {
do {
$t81 = ($l21 > 0);
if ($t81) { break 1; }
$t82 = ($l21 !== -5764607523034234880);
if ($t82) { break 2; }
} while (false);
F179::run(($l2 + 1432) & 0xFFFFFFFF);
$t83 = __loadI64($l2 + 1448);
$l21 = $t83;
} while (false);
F1274::run(($l2 + 1600) & 0xFFFFFFFF);
$t84 = __loadI32($l2 + 1432);
$t85 = __loadI32($l2 + 1436);
$t86 = __loadI64($l2 + 1440);
F1268::run(($l2 + 1232) & 0xFFFFFFFF, ($l2 + 1360) & 0xFFFFFFFF, $t84, $t85, $t86, $l21, $l24);
continue 5;
} while (false);
do {
$t87 = ($l29 === 0);
if ($t87) { break 1; }
$t88 = __loadI64($l30 + 16);
$l21 = $t88;
__storeI64($l2 + 1424, $l21);
$t89 = __loadI64($l30 + 8);
__storeI64($l2 + 1416, $t89);
$t90 = __loadI64($l30);
__storeI64($l2 + 1408, $t90);
do {
do {
$t91 = ($l21 > 0);
if ($t91) { break 1; }
$t92 = ($l21 !== -5764607523034234880);
if ($t92) { break 2; }
} while (false);
F179::run(($l2 + 1408) & 0xFFFFFFFF);
$t93 = __loadI64($l2 + 1424);
$l21 = $t93;
} while (false);
F1274::run(($l2 + 1600) & 0xFFFFFFFF);
$t94 = __loadI32($l2 + 1408);
$t95 = __loadI32($l2 + 1412);
$t96 = __loadI64($l2 + 1416);
F1268::run(($l2 + 1104) & 0xFFFFFFFF, ($l2 + 1360) & 0xFFFFFFFF, $t94, $t95, $t96, $l21, $l24);
continue 5;
} while (false);
$t97 = __loadI64($l2 + 1616);
$l21 = $t97;
$t98 = __loadI64($l2 + 1608);
$t99 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t98) === 0);
if ($t99) { break 3; }
$t100 = __loadI64($l2 + 1616);
$l21 = $t100;
__storeI64($l2 + 1400, $l21);
$t101 = __loadI64($l2 + 1608);
__storeI64($l2 + 1392, $t101);
$t102 = __loadI64($l2 + 1600);
__storeI64($l2 + 1384, $t102);
do {
do {
$t103 = ($l21 > 0);
if ($t103) { break 1; }
$t104 = ($l21 !== -5764607523034234880);
if ($t104) { break 2; }
} while (false);
F179::run(($l2 + 1384) & 0xFFFFFFFF);
$t105 = __loadI64($l2 + 1400);
$l21 = $t105;
} while (false);
F1274::run(($l2 + 1600) & 0xFFFFFFFF);
$t106 = __loadI32($l2 + 1384);
$t107 = __loadI32($l2 + 1388);
$t108 = __loadI64($l2 + 1392);
F1268::run(($l2 + 976) & 0xFFFFFFFF, ($l2 + 1360) & 0xFFFFFFFF, $t106, $t107, $t108, $l21, $l24);
continue 4;
} while (false);
__storeI64($l0 + 400, $l6);
__storeI64($l0 + 392, $l5);
__storeI32($l0 + 388, $l4);
__storeI32($l0 + 384, $l3);
$t109 = __loadI64($l2 + 1360);
__storeI64($l0 + 408, $t109);
$t110 = __loadI64($l2 + 1368);
__storeI64($l0 + 416, $t110);
$t111 = __loadI64($l2 + 1376);
__storeI64($l0 + 424, $t111);
__copy($__bloodpdfEngineM, $l0, ($l2 + 1232) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 128) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 256) & 0xFFFFFFFF, ($l2 + 976) & 0xFFFFFFFF, 128);
__storeI64($l0 + 448, $l11);
__storeI64($l0 + 440, $l12);
__storeI32($l0 + 436, $l13);
__storeI32($l0 + 432, $l14);
__storeI328($l0 + 462, $l10);
$t112 = __loadI328U($l2 + 970);
__storeI328($l0 + 461, $t112);
$t113 = __loadI328U($l2 + 971);
__storeI328($l0 + 460, $t113);
$t114 = __loadI328U($l2 + 972);
__storeI328($l0 + 459, $t114);
$t115 = __loadI328U($l2 + 973);
__storeI328($l0 + 458, $t115);
$t116 = __loadI328U($l2 + 974);
__storeI328($l0 + 457, $t116);
$t117 = __loadI328U($l2 + 975);
__storeI328($l0 + 456, $t117);
$__bloodpdfEngineG0 = ($l2 + 1888) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1148293084, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1274::run(($l2 + 1600) & 0xFFFFFFFF);
do {
$t118 = __ltu64($l12, $l11);
if ($t118) { break 1; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l14, $l12, $l11, 4, 2296586169);
$l13 = 0;
$t119 = __loadI32($l2 + 8);
$l14 = $t119;
$t120 = __loadI64($l2 + 16);
$l11 = $t120;
} while (false);
__storeI32((($l14 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l24);
$l12 = __add64($l12, 1);
continue 1;
}
}
}
