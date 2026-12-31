<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1396 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l12 = ($__bloodpdfEngineG0 - 2144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__storeI64($l12 + 600, 0);
__storeI64($l12 + 592, 0);
__storeI64($l12 + 584, 0);
do {
do {
do {
$t0 = ($l9 >= 13);
if ($t0) { break 1; }
__storeI64($l12 + 1040, 0);
__storeI64($l12 + 1032, 11);
__storeI32($l12 + 1028, 0);
__storeI32($l12 + 1024, 268969);
$t1 = __loadF64($l6 + 416);
$l13 = $t1;
F1397::run(($l12 + 408) & 0xFFFFFFFF, $l0, $l1, ($l12 + 1024) & 0xFFFFFFFF, 3.0, $l13);
__storeI64($l12 + 1016, 0);
__storeI64($l12 + 1008, 12);
__storeI32($l12 + 1004, 0);
__storeI32($l12 + 1000, 264618);
$t2 = __loadF64($l12 + 416);
$l14 = $t2;
$t3 = __loadI64($l12 + 408);
$l15 = $t3;
F1397::run(($l12 + 392) & 0xFFFFFFFF, $l0, $l1, ($l12 + 1000) & 0xFFFFFFFF, 3.0, $l13);
$l14 = (($l15 === 0)) ? (3.0) : $l14;
$t4 = ($l14 <= (0.0));
if ($t4) { break 1; }
$t5 = __loadF64($l12 + 400);
$t6 = __loadI64($l12 + 392);
$l16 = (($t6 === 0)) ? (3.0) : $t5;
$t7 = ($l16 <= (0.0));
if ($t7) { break 1; }
$l15 = 0;
__storeI64($l12 + 992, 0);
$l17 = 11;
__storeI64($l12 + 984, 11);
$l18 = 0;
__storeI32($l12 + 980, 0);
__storeI32($l12 + 976, 265339);
F1005::run(($l12 + 552) & 0xFFFFFFFF, $l0, $l1, ($l12 + 976) & 0xFFFFFFFF);
$l19 = 268981;
do {
$t8 = __loadI328U($l12 + 552);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadI64($l12 + 576);
$l15 = $t10;
$t11 = __loadI64($l12 + 568);
$l17 = $t11;
$t12 = __loadI32($l12 + 564);
$l18 = $t12;
$t13 = __loadI32($l12 + 560);
$l19 = $t13;
} while (false);
__storeI64($l12 + 968, $l15);
__storeI64($l12 + 960, $l17);
__storeI32($l12 + 956, $l18);
__storeI32($l12 + 952, $l19);
F59::run(($l12 + 368) & 0xFFFFFFFF, ($l12 + 952) & 0xFFFFFFFF);
$t14 = __loadI64($l12 + 384);
$l20 = $t14;
__storeI64($l12 + 944, $l20);
$t15 = __loadI64($l12 + 376);
__storeI64($l12 + 936, $t15);
$t16 = __loadI64($l12 + 368);
__storeI64($l12 + 928, $t16);
do {
$t17 = __loadI64($l12 + 968);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F61::run(($l12 + 952) & 0xFFFFFFFF);
} while (false);
F1006::run(($l12 + 344) & 0xFFFFFFFF, ($l12 + 928) & 0xFFFFFFFF);
$t19 = __loadI64($l12 + 360);
$l15 = $t19;
$t20 = __loadI64($l12 + 352);
$l17 = $t20;
$t21 = __loadI32($l12 + 344);
$l18 = $t21;
do {
$t22 = ($l20 < 1);
if ($t22) { break 1; }
F61::run(($l12 + 928) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
__storeI32($l12 + 2028, 0);
__storeI32($l12 + 2024, $l18);
__storeI64($l12 + 2040, $l15);
__storeI64($l12 + 2032, $l17);
do {
$l21 = (int)(($l15 < -6917529027641081856));
$t23 = ((($l21) ? ((__shru64($l15, 56)) & 31) : $l17) !== 14);
if ($t23) { break 1; }
$t24 = F20::run(($l21) ? (($l12 + 2024) & 0xFFFFFFFF) : $l18, 270232, 14);
$l19 = (int)(($t24 === 0));
} while (false);
do {
$t25 = ($l15 < 1);
if ($t25) { break 1; }
F61::run(($l12 + 2024) & 0xFFFFFFFF);
} while (false);
do {
do {
$t26 = ($l19 === 0);
if ($t26) { break 1; }
$l22 = 1.0;
break 2;
} while (false);
$t27 = __loadF64($l6 + 376);
$l22 = $t27;
$t28 = ($l22 <= (0.0));
if ($t28) { break 2; }
} while (false);
$l15 = 0;
__storeI64($l12 + 920, 0);
__storeI64($l12 + 912, 6);
$l18 = 0;
__storeI32($l12 + 908, 0);
__storeI32($l12 + 904, 264210);
F1005::run(($l12 + 520) & 0xFFFFFFFF, $l0, $l1, ($l12 + 904) & 0xFFFFFFFF);
$l19 = 301448;
$l17 = 1;
do {
$t29 = __loadI328U($l12 + 520);
$t30 = ($t29 !== 1);
if ($t30) { break 1; }
$t31 = __loadI64($l12 + 544);
$l15 = $t31;
$t32 = __loadI64($l12 + 536);
$l17 = $t32;
$t33 = __loadI32($l12 + 532);
$l18 = $t33;
$t34 = __loadI32($l12 + 528);
$l19 = $t34;
} while (false);
__storeI64($l12 + 2016, $l15);
__storeI64($l12 + 2008, $l17);
__storeI32($l12 + 2004, $l18);
__storeI32($l12 + 2000, $l19);
F59::run(($l12 + 320) & 0xFFFFFFFF, ($l12 + 2000) & 0xFFFFFFFF);
$t35 = __loadI64($l12 + 336);
$l20 = $t35;
__storeI64($l12 + 2112, $l20);
$t36 = __loadI64($l12 + 328);
__storeI64($l12 + 2104, $t36);
$t37 = __loadI64($l12 + 320);
__storeI64($l12 + 2096, $t37);
F1006::run(($l12 + 296) & 0xFFFFFFFF, ($l12 + 2096) & 0xFFFFFFFF);
$t38 = __loadI64($l12 + 312);
$l15 = $t38;
$t39 = __loadI64($l12 + 304);
$l17 = $t39;
$t40 = __loadI32($l12 + 296);
$l18 = $t40;
do {
$t41 = ($l20 < 1);
if ($t41) { break 1; }
F61::run(($l12 + 2096) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 1916, 0);
__storeI64($l12 + 1928, $l15);
__storeI64($l12 + 1920, $l17);
__storeI32($l12 + 1912, $l18);
$l19 = (int)(($l15 < -6917529027641081856));
$l18 = ($l19) ? (($l12 + 1912) & 0xFFFFFFFF) : $l18;
do {
do {
do {
$l17 = ($l19) ? ((__shru64($l15, 56)) & 31) : $l17;
$t42 = ($l17 === 18);
if ($t42) { break 1; }
$t43 = ($l17 !== 4);
if ($t43) { break 2; }
$t44 = __loadI32($l18);
$t45 = ($t44 !== 1869903201);
if ($t45) { break 2; }
do {
$t46 = ($l15 < 1);
if ($t46) { break 1; }
F61::run(($l12 + 1912) & 0xFFFFFFFF);
} while (false);
$l4 = $l4 * (57.29577951308232);
break 3;
} while (false);
$t47 = F20::run($l18, 270255, 18);
$t48 = $t47;
if ($t48) { break 1; }
do {
$t49 = ($l15 < 1);
if ($t49) { break 1; }
F61::run(($l12 + 1912) & 0xFFFFFFFF);
} while (false);
$l4 = (($l5 & 1) ? ($l4 + (3.141592653589793)) : $l4) * (57.29577951308232);
break 2;
} while (false);
F1338::run(($l12 + 2120) & 0xFFFFFFFF, ($l12 + 1912) & 0xFFFFFFFF, 0);
do {
$t50 = __loadI328U($l12 + 2120);
$t51 = ($t50 === 1);
if ($t51) { break 1; }
$l4 = 0.0;
$t52 = ($l15 < 1);
if ($t52) { break 2; }
F61::run(($l12 + 1912) & 0xFFFFFFFF);
break 2;
} while (false);
$t53 = __loadI64($l12 + 2136);
$l20 = $t53;
$t54 = __loadF64($l12 + 2128);
$l4 = $t54;
__storeI32($l12 + 2052, 0);
__storeI32($l12 + 2048, $l18);
__storeI64($l12 + 2064, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l12 + 2056, $l17);
do {
$t55 = !__ltu64($l17, $l20);
if ($t55) { break 1; }
F41::run(1166430868, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F308::run(($l12 + 272) & 0xFFFFFFFF, ($l12 + 2048) & 0xFFFFFFFF, $l20, $l17, 1, 2332861737);
$t56 = __loadI64($l12 + 288);
__storeI64($l12 + 2088, $t56);
$t57 = __loadI64($l12 + 280);
__storeI64($l12 + 2080, $t57);
$t58 = __loadI64($l12 + 272);
__storeI64($l12 + 2072, $t58);
F59::run(($l12 + 248) & 0xFFFFFFFF, ($l12 + 2072) & 0xFFFFFFFF);
$t59 = __loadI64($l12 + 264);
$l15 = $t59;
$t60 = __loadI64($l12 + 256);
$l17 = $t60;
$t61 = __loadI32($l12 + 252);
$l18 = $t61;
$t62 = __loadI32($l12 + 248);
$l5 = $t62;
do {
$t63 = __loadI64($l12 + 1928);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F61::run(($l12 + 1912) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 2124, $l18);
__storeI32($l12 + 2120, $l5);
__storeI64($l12 + 2136, $l15);
__storeI64($l12 + 2128, $l17);
$l18 = 0;
do {
$l17 = __add64(((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l17), -3);
$t65 = __ltu64(1, $l17);
if ($t65) { break 1; }
do {
do {
$t66 = ($l17 & 0xFFFFFFFF);
if ($t66 === 0) { break 1; } elseif ($t66 === 1) { break 2; } else { break 1; }
} while (false);
$t67 = F20::run((($l15 < -6917529027641081856)) ? (($l12 + 2120) & 0xFFFFFFFF) : $l5, 272196, 3);
$t68 = $t67;
if ($t68) { break 2; }
do {
$t69 = ($l15 < 1);
if ($t69) { break 1; }
F61::run(($l12 + 2120) & 0xFFFFFFFF);
} while (false);
$l4 = $l4 * (57.29577951308232);
break 3;
} while (false);
do {
$l5 = (($l15 < -6917529027641081856)) ? (($l12 + 2120) & 0xFFFFFFFF) : $l5;
$t70 = __loadI32($l5);
$t71 = ($t70 !== 1684107879);
if ($t71) { break 1; }
do {
$t72 = ($l15 < 1);
if ($t72) { break 1; }
F61::run(($l12 + 2120) & 0xFFFFFFFF);
} while (false);
$l4 = $l4 * (0.9);
break 3;
} while (false);
$t73 = __loadI32($l5);
$l18 = (int)(($t73 === 1852994932));
} while (false);
do {
$t74 = ($l15 < 1);
if ($t74) { break 1; }
F61::run(($l12 + 2120) & 0xFFFFFFFF);
} while (false);
$l4 = ($l18) ? ($l4 * (360.0)) : $l4;
} while (false);
do {
$t75 = __loadI64($l12 + 2016);
$t76 = ($t75 < 1);
if ($t76) { break 1; }
F61::run(($l12 + 2000) & 0xFFFFFFFF);
} while (false);
$l23 = $l16 * $l22;
$l24 = $l14 * $l22;
F1398::run(($l12 + 232) & 0xFFFFFFFF, $l4 * (0.017453292519943295));
$l15 = 0;
__storeI64($l12 + 1984, 0);
__storeI64($l12 + 1992, 0);
$t77 = __loadF64($l12 + 240);
$l4 = $t77;
__storeF64($l12 + 1976, $l4);
$t78 = __loadF64($l12 + 232);
$l25 = $t78;
__storeF64($l12 + 1960, $l25);
__storeF64($l12 + 1952, $l4);
__storeF64($l12 + 1968, -$l25);
F1328::run(($l12 + 1912) & 0xFFFFFFFF, $l0, $l1);
do {
do {
do {
do {
$t79 = __loadI328U($l12 + 1912);
$t80 = ($t79 !== 1);
if ($t80) { break 1; }
$t81 = __loadF64($l12 + 1944);
$l16 = $t81;
$t82 = __loadF64($l12 + 1936);
$l14 = $t82;
$t83 = __loadF64($l12 + 1928);
$l4 = $t83;
$t84 = __loadF64($l12 + 1920);
$l22 = $t84;
__storeI64($l12 + 896, 0);
__storeI64($l12 + 888, 19);
$l5 = 0;
__storeI32($l12 + 884, 0);
__storeI32($l12 + 880, 267066);
F1005::run(($l12 + 488) & 0xFFFFFFFF, $l0, $l1, ($l12 + 880) & 0xFFFFFFFF);
$t85 = __loadI328U($l12 + 488);
$t86 = $t85;
if ($t86) { break 2; }
$l17 = 13;
$l18 = 264946;
break 3;
} while (false);
__storeI64($l12 + 1832, 0);
__storeF64($l12 + 1824, $l22);
__storeI64($l12 + 1840, 0);
__storeI64($l12 + 1856, 0);
__storeF64($l12 + 1848, $l22);
__storeI64($l12 + 1864, 0);
break 3;
} while (false);
$t87 = __loadI64($l12 + 512);
$l15 = $t87;
$t88 = __loadI64($l12 + 504);
$l17 = $t88;
$t89 = __loadI32($l12 + 500);
$l5 = $t89;
$t90 = __loadI32($l12 + 496);
$l18 = $t90;
} while (false);
__storeI64($l12 + 1904, $l15);
__storeI64($l12 + 1896, $l17);
__storeI32($l12 + 1892, $l5);
__storeI32($l12 + 1888, $l18);
__storeI64($l12 + 848, 0);
__storeI64($l12 + 856, 0);
__storeF64($l12 + 872, $l23);
__storeF64($l12 + 864, $l24);
F1329::run(($l12 + 1824) & 0xFFFFFFFF, $l22, $l4, $l14, $l16, ($l12 + 848) & 0xFFFFFFFF, ($l12 + 1888) & 0xFFFFFFFF);
$t91 = __loadI64($l12 + 1904);
$t92 = ($t91 < 1);
if ($t92) { break 1; }
F61::run(($l12 + 1888) & 0xFFFFFFFF);
} while (false);
__storeF64($l12 + 1880, $l16);
__storeF64($l12 + 1872, $l14);
__copy($__bloodpdfEngineM, ($l12 + 1776) & 0xFFFFFFFF, ($l12 + 1824) & 0xFFFFFFFF, 48);
$l15 = 0;
__storeI64($l12 + 840, 0);
__storeI64($l12 + 832, 4);
$l5 = 0;
__storeI32($l12 + 828, 0);
__storeI32($l12 + 824, 263254);
F1005::run(($l12 + 456) & 0xFFFFFFFF, $l0, $l1, ($l12 + 824) & 0xFFFFFFFF);
$l17 = 1;
$l18 = 301448;
$l19 = 301448;
$l21 = 0;
$l20 = 1;
$l26 = 0;
do {
$t93 = __loadI328U($l12 + 456);
$t94 = ($t93 !== 1);
if ($t94) { break 1; }
$t95 = __loadI64($l12 + 480);
$l26 = $t95;
$t96 = __loadI64($l12 + 472);
$l20 = $t96;
$t97 = __loadI32($l12 + 468);
$l21 = $t97;
$t98 = __loadI32($l12 + 464);
$l19 = $t98;
} while (false);
__storeI64($l12 + 1768, $l26);
__storeI64($l12 + 1760, $l20);
__storeI32($l12 + 1756, $l21);
__storeI32($l12 + 1752, $l19);
__storeI64($l12 + 816, 0);
__storeI64($l12 + 808, 4);
__storeI32($l12 + 804, 0);
__storeI32($l12 + 800, 263050);
F1005::run(($l12 + 424) & 0xFFFFFFFF, $l0, $l1, ($l12 + 800) & 0xFFFFFFFF);
do {
$t99 = __loadI328U($l12 + 424);
$t100 = ($t99 !== 1);
if ($t100) { break 1; }
$t101 = __loadI64($l12 + 448);
$l15 = $t101;
$t102 = __loadI64($l12 + 440);
$l17 = $t102;
$t103 = __loadI32($l12 + 436);
$l5 = $t103;
$t104 = __loadI32($l12 + 432);
$l18 = $t104;
} while (false);
__storeI64($l12 + 1744, $l15);
__storeI64($l12 + 1736, $l17);
__storeI32($l12 + 1732, $l5);
__storeI32($l12 + 1728, $l18);
F59::run(($l12 + 208) & 0xFFFFFFFF, ($l12 + 1752) & 0xFFFFFFFF);
$t105 = __loadI64($l12 + 224);
$l20 = $t105;
__storeI64($l12 + 792, $l20);
$t106 = __loadI64($l12 + 216);
__storeI64($l12 + 784, $t106);
$t107 = __loadI64($l12 + 208);
__storeI64($l12 + 776, $t107);
F1006::run(($l12 + 184) & 0xFFFFFFFF, ($l12 + 776) & 0xFFFFFFFF);
$t108 = __loadI64($l12 + 200);
$l15 = $t108;
$t109 = __loadI64($l12 + 192);
$l17 = $t109;
$t110 = __loadI32($l12 + 184);
$l5 = $t110;
do {
$t111 = ($l20 < 1);
if ($t111) { break 1; }
F61::run(($l12 + 776) & 0xFFFFFFFF);
} while (false);
$l18 = 0;
__storeI32($l12 + 1708, 0);
__storeI32($l12 + 1704, $l5);
__storeI64($l12 + 1720, $l15);
__storeI64($l12 + 1712, $l17);
do {
do {
$l17 = __add64(((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l17), -4);
$t112 = __ltu64(2, $l17);
if ($t112) { break 1; }
do {
do {
do {
$t113 = ($l17 & 0xFFFFFFFF);
if ($t113 === 0) { break 1; } elseif ($t113 === 1) { break 3; } elseif ($t113 === 2) { break 2; } else { break 1; }
} while (false);
$t114 = __loadI32(((($l15 < -6917529027641081856)) ? (($l12 + 1704) & 0xFFFFFFFF) : $l5));
$t115 = ($t114 !== 1952867692);
if ($t115) { break 3; }
do {
$t116 = ($l15 < 1);
if ($t116) { break 1; }
F61::run(($l12 + 1704) & 0xFFFFFFFF);
} while (false);
$l4 = 0.0;
$t117 = __loadI64($l12 + 1768);
$t118 = ($t117 < 1);
if ($t118) { break 4; }
F61::run(($l12 + 1752) & 0xFFFFFFFF);
break 4;
} while (false);
$t119 = F20::run((($l15 < -6917529027641081856)) ? (($l12 + 1704) & 0xFFFFFFFF) : $l5, 266334, 6);
$t120 = $t119;
if ($t120) { break 2; }
do {
$t121 = ($l15 < 1);
if ($t121) { break 1; }
F61::run(($l12 + 1704) & 0xFFFFFFFF);
} while (false);
do {
$t122 = __loadI64($l12 + 1768);
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F61::run(($l12 + 1752) & 0xFFFFFFFF);
} while (false);
$l4 = $l14 * (0.5);
break 3;
} while (false);
$t124 = F20::run((($l15 < -6917529027641081856)) ? (($l12 + 1704) & 0xFFFFFFFF) : $l5, 264594, 5);
$l18 = (int)(($t124 === 0));
} while (false);
do {
$t125 = ($l15 < 1);
if ($t125) { break 1; }
F61::run(($l12 + 1704) & 0xFFFFFFFF);
} while (false);
do {
$t126 = ($l18 === 0);
if ($t126) { break 1; }
$l4 = $l14;
$t127 = __loadI64($l12 + 1768);
$t128 = ($t127 < 1);
if ($t128) { break 2; }
F61::run(($l12 + 1752) & 0xFFFFFFFF);
$l4 = $l14;
break 2;
} while (false);
F1012::run(($l12 + 168) & 0xFFFFFFFF, ($l12 + 1752) & 0xFFFFFFFF, $l14, $l13);
$t129 = __loadI64($l12 + 176);
$l15 = $t129;
$t130 = __loadI64($l12 + 168);
$l17 = $t130;
do {
$t131 = __loadI64($l12 + 1768);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F61::run(($l12 + 1752) & 0xFFFFFFFF);
} while (false);
$l4 = (($l17 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l15))[1]);
} while (false);
F59::run(($l12 + 144) & 0xFFFFFFFF, ($l12 + 1728) & 0xFFFFFFFF);
$t133 = __loadI64($l12 + 160);
$l20 = $t133;
__storeI64($l12 + 768, $l20);
$t134 = __loadI64($l12 + 152);
__storeI64($l12 + 760, $t134);
$t135 = __loadI64($l12 + 144);
__storeI64($l12 + 752, $t135);
F1006::run(($l12 + 120) & 0xFFFFFFFF, ($l12 + 752) & 0xFFFFFFFF);
$t136 = __loadI64($l12 + 136);
$l15 = $t136;
$t137 = __loadI64($l12 + 128);
$l17 = $t137;
$t138 = __loadI32($l12 + 120);
$l5 = $t138;
do {
$t139 = ($l20 < 1);
if ($t139) { break 1; }
F61::run(($l12 + 752) & 0xFFFFFFFF);
} while (false);
$l18 = 0;
__storeI32($l12 + 1684, 0);
__storeI32($l12 + 1680, $l5);
__storeI64($l12 + 1696, $l15);
__storeI64($l12 + 1688, $l17);
do {
do {
$l17 = __add64(((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l17), -3);
$t140 = __ltu64(3, $l17);
if ($t140) { break 1; }
do {
do {
$t141 = ($l17 & 0xFFFFFFFF);
if ($t141 === 0) { break 1; } elseif ($t141 === 1) { break 3; } elseif ($t141 === 2) { break 3; } elseif ($t141 === 3) { break 2; } else { break 1; }
} while (false);
$t142 = F20::run((($l15 < -6917529027641081856)) ? (($l12 + 1680) & 0xFFFFFFFF) : $l5, 266919, 3);
$t143 = $t142;
if ($t143) { break 2; }
do {
$t144 = ($l15 < 1);
if ($t144) { break 1; }
F61::run(($l12 + 1680) & 0xFFFFFFFF);
} while (false);
$l13 = 0.0;
$t145 = __loadI64($l12 + 1744);
$t146 = ($t145 < 1);
if ($t146) { break 3; }
F61::run(($l12 + 1728) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$l5 = (($l15 < -6917529027641081856)) ? (($l12 + 1680) & 0xFFFFFFFF) : $l5;
$t147 = F20::run($l5, 266334, 6);
$t148 = $t147;
if ($t148) { break 1; }
do {
$t149 = ($l15 < 1);
if ($t149) { break 1; }
F61::run(($l12 + 1680) & 0xFFFFFFFF);
} while (false);
do {
$t150 = __loadI64($l12 + 1744);
$t151 = ($t150 < 1);
if ($t151) { break 1; }
F61::run(($l12 + 1728) & 0xFFFFFFFF);
} while (false);
$l13 = $l16 * (0.5);
break 3;
} while (false);
$t152 = F20::run($l5, 267791, 6);
$l18 = (int)(($t152 === 0));
} while (false);
do {
$t153 = ($l15 < 1);
if ($t153) { break 1; }
F61::run(($l12 + 1680) & 0xFFFFFFFF);
} while (false);
do {
$t154 = ($l18 === 0);
if ($t154) { break 1; }
$l13 = $l16;
$t155 = __loadI64($l12 + 1744);
$t156 = ($t155 < 1);
if ($t156) { break 2; }
F61::run(($l12 + 1728) & 0xFFFFFFFF);
$l13 = $l16;
break 2;
} while (false);
F1012::run(($l12 + 104) & 0xFFFFFFFF, ($l12 + 1728) & 0xFFFFFFFF, $l16, $l13);
$t157 = __loadI64($l12 + 112);
$l15 = $t157;
$t158 = __loadI64($l12 + 104);
$l17 = $t158;
do {
$t159 = __loadI64($l12 + 1744);
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F61::run(($l12 + 1728) & 0xFFFFFFFF);
} while (false);
$l13 = (($l17 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l15))[1]);
} while (false);
F1341::run(($l12 + 88) & 0xFFFFFFFF, ($l12 + 1776) & 0xFFFFFFFF, $l4, $l13);
__storeI64($l12 + 664, 0);
__storeI64($l12 + 656, 4607182418800017408);
__storeI64($l12 + 672, 0);
__storeF64($l12 + 696, $l3);
__storeF64($l12 + 688, $l2);
__storeI64($l12 + 680, 4607182418800017408);
__storeI64($l12 + 712, 0);
__storeI64($l12 + 704, 4607182418800017408);
__storeI64($l12 + 720, 0);
__storeI64($l12 + 728, 4607182418800017408);
$t161 = __loadF64($l12 + 96);
__storeF64($l12 + 744, -$t161);
$t162 = __loadF64($l12 + 88);
__storeF64($l12 + 736, -$t162);
F1020::run(($l12 + 608) & 0xFFFFFFFF, ($l12 + 1952) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
F1020::run(($l12 + 1632) & 0xFFFFFFFF, ($l12 + 656) & 0xFFFFFFFF, ($l12 + 608) & 0xFFFFFFFF);
F1020::run(($l12 + 1584) & 0xFFFFFFFF, $l6, ($l12 + 1632) & 0xFFFFFFFF);
F1020::run(($l12 + 1536) & 0xFFFFFFFF, ($l12 + 1584) & 0xFFFFFFFF, ($l12 + 1776) & 0xFFFFFFFF);
$t163 = __loadI32($l6 + 442);
F1332::run(($l12 + 1072) & 0xFFFFFFFF, ($l12 + 1536) & 0xFFFFFFFF, $t163);
F1002::run(($l12 + 1072) & 0xFFFFFFFF, $l0, $l1, $l14, $l16, $l8, 0);
do {
$t164 = __loadI64($l12 + 1344);
$t165 = ($t164 < 1);
if ($t165) { break 1; }
F61::run(($l12 + 1328) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 1332, 0);
__storeI32($l12 + 1328, 309776);
__storeI64($l12 + 1340, 0);
__storeI32($l12 + 1348, 0);
do {
$t166 = __loadI64($l12 + 1368);
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F61::run(($l12 + 1352) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 1356, 0);
__storeI32($l12 + 1352, 309776);
__storeI64($l12 + 1364, 0);
__storeI32($l12 + 1372, 0);
do {
$t168 = __loadI64($l12 + 1392);
$t169 = ($t168 < 1);
if ($t169) { break 1; }
F61::run(($l12 + 1376) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 1380, 0);
__storeI32($l12 + 1376, 309776);
__storeI64($l12 + 1388, 0);
__storeI32($l12 + 1396, 0);
do {
do {
$t170 = __loadI328U($l12 + 1525);
$t171 = $t170;
if ($t171) { break 1; }
$t172 = __loadF64($l12 + 1464);
$l3 = $t172;
$t173 = (((int)(($l3 <= (0.0)))) === 0);
if ($t173) { break 2; }
} while (false);
F1333::run(($l12 + 1072) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t174 = __loadF64($l6 + 392);
$l3 = $l3 * $t174;
$t175 = (((int)(($l3 < (0.999)))) === 0);
if ($t175) { break 1; }
$t176 = __loadI32($l11);
$l6 = $t176;
do {
$t177 = __loadI64($l11 + 8);
$l15 = $t177;
$t178 = __loadI64($l11 + 16);
$l17 = $t178;
$t179 = __ltu64($l15, $l17);
if ($t179) { break 1; }
F68::run(($l12 + 72) & 0xFFFFFFFF, $l6, $l15, $l17, 584, 329487277);
$t180 = __loadI32($l12 + 72);
$l6 = $t180;
$t181 = __loadI64($l12 + 80);
$l17 = $t181;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l17);
__storeI32($l11, $l6);
} while (false);
$l6 = ($l6 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l6 + 8, $l3);
__storeI328($l6, 5);
__storeI64($l11 + 8, __add64($l15, 1));
} while (false);
do {
$t182 = __loadI328U($l12 + 1526);
$l5 = $t182;
$t183 = $l5;
if ($t183) { break 1; }
F1399::run(($l12 + 584) & 0xFFFFFFFF, 0.0, 0.0, $l24, $l23, 0.0, 0.0);
$t184 = __loadI32($l12 + 584);
$t185 = __loadI64($l12 + 592);
$l15 = $t185;
F1400::run(($l12 + 1048) & 0xFFFFFFFF, (($l15 === 0)) ? 437376 : $t184, $l15, ($l12 + 1584) & 0xFFFFFFFF);
$t186 = __loadI32($l11);
$l6 = $t186;
do {
$t187 = __loadI64($l11 + 8);
$l15 = $t187;
$t188 = __loadI64($l11 + 16);
$l17 = $t188;
$t189 = __ltu64($l15, $l17);
if ($t189) { break 1; }
F68::run(($l12 + 56) & 0xFFFFFFFF, $l6, $l15, $l17, 584, 329487277);
$t190 = __loadI32($l12 + 56);
$l6 = $t190;
$t191 = __loadI64($l12 + 64);
$l17 = $t191;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l17);
__storeI32($l11, $l6);
} while (false);
__storeI328((($l6 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
do {
$l20 = __add64($l15, 1);
$t192 = __ltu64($l20, $l17);
if ($t192) { break 1; }
F68::run(($l12 + 40) & 0xFFFFFFFF, $l6, $l20, $l17, 584, 329487277);
$t193 = __loadI32($l12 + 40);
$l6 = $t193;
$t194 = __loadI64($l12 + 48);
$l17 = $t194;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l17);
__storeI32($l11, $l6);
} while (false);
$l6 = ($l6 + (__mul32((($l20 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l6, 13);
$t195 = __loadI64($l12 + 1048);
$l17 = $t195;
$t196 = __loadI64($l12 + 1056);
$l20 = $t196;
$t197 = __loadI64($l12 + 1064);
__storeI64($l6 + 24, $t197);
__storeI64($l6 + 16, $l20);
__storeI64($l6 + 8, $l17);
__storeI328($l6 + 32, 0);
__storeI64($l11 + 8, __add64($l15, 2));
} while (false);
$t198 = __loadI64($l0 + 152);
$l15 = $t198;
$t199 = !__ltu64($l1, $l15);
if ($t199) { break 2; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t200 = __loadI32($l0 + 144);
$l6 = $t200;
$l1 = ((($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t201 = __loadI32($l1);
$l1 = $t201;
$t202 = ($l1 === 4294967295);
if ($t202) { break 2; }
F1335::run($l0, $l1, ($l12 + 1072) & 0xFFFFFFFF, $l14, $l16, $l7, $l8, $l9, $l10, $l11);
$t203 = !__ltu64($l1, $l15);
if ($t203) { break 5; }
$l1 = ((($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1333::run(($l12 + 1072) & 0xFFFFFFFF);
do {
$t204 = $l5;
if ($t204) { break 1; }
$t205 = __loadI32($l11);
$l0 = $t205;
do {
$t206 = __loadI64($l11 + 8);
$l15 = $t206;
$t207 = __loadI64($l11 + 16);
$l17 = $t207;
$t208 = __ltu64($l15, $l17);
if ($t208) { break 1; }
F68::run(($l12 + 24) & 0xFFFFFFFF, $l0, $l15, $l17, 584, 329487277);
$t209 = __loadI32($l12 + 24);
$l0 = $t209;
$t210 = __loadI64($l12 + 32);
$l17 = $t210;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l17);
__storeI32($l11, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l11 + 8, __add64($l15, 1));
} while (false);
do {
$t211 = (((int)(($l3 < (0.999)))) === 0);
if ($t211) { break 1; }
$t212 = __loadI32($l11);
$l0 = $t212;
do {
$t213 = __loadI64($l11 + 8);
$l15 = $t213;
$t214 = __loadI64($l11 + 16);
$l17 = $t214;
$t215 = __ltu64($l15, $l17);
if ($t215) { break 1; }
F68::run(($l12 + 8) & 0xFFFFFFFF, $l0, $l15, $l17, 584, 329487277);
$t216 = __loadI32($l12 + 8);
$l0 = $t216;
$t217 = __loadI64($l12 + 16);
$l17 = $t217;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l17);
__storeI32($l11, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l11 + 8, __add64($l15, 1));
} while (false);
$t218 = __loadI64($l12 + 600);
$t219 = ($t218 === 0);
if ($t219) { break 1; }
$t220 = __loadI6432U($l12 + 584);
F70::run($t220);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 2144) & 0xFFFFFFFF;
return;
} while (false);
F41::run(164743638, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(164743638, 322);
throw new \RuntimeException('wasm trap: unreachable');
}
}
