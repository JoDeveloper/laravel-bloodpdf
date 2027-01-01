<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2320 {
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
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (($l4 + 2208) & 0xFFFFFFFF) | 1;
$l6 = $l3 & 1;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = F186::run($l2);
$l8 = $t0;
do {
do {
$t1 = __ltu64(4095, $l7);
if ($t1) { break 1; }
$t2 = !__ltu64($l7, $l8);
if ($t2) { break 1; }
F195::run(($l4 + 2232) & 0xFFFFFFFF, $l2, $l7);
F184::run(($l4 + 1744) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233736);
$t3 = __loadI328U($l4 + 1752);
$t4 = __loadI328U($l4 + 1744);
$l3 = $t4;
$l9 = (($l3 === 1)) ? $t3 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t5 = ($l3 < 2);
if ($t5) { break 1; }
F180::run(($l4 + 1744) & 0xFFFFFFFF);
} while (false);
$l7 = __add64($l7, 1);
do {
do {
$t6 = (($l9 & 1) === 0);
if ($t6) { break 1; }
F184::run(($l4 + 1688) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233928);
$t7 = __loadI328U($l4 + 1688);
$l3 = $t7;
$t8 = __loadI328U($l4 + 1696);
$l9 = ((int)(($l3 === 1))) & $t8;
do {
$t9 = ($l3 < 2);
if ($t9) { break 1; }
F180::run(($l4 + 1688) & 0xFFFFFFFF);
} while (false);
$t10 = ($l6 === $l9);
if ($t10) { break 2; }
} while (false);
$t11 = __loadI328U($l4 + 2232);
$t12 = ($t11 < 2);
if ($t12) { continue 4; }
break 3;
} while (false);
F184::run(($l4 + 1632) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1246104);
F191::run(($l4 + 744) & 0xFFFFFFFF, ($l4 + 1632) & 0xFFFFFFFF, 1058128, 0, 4, 0);
$t13 = __loadI64($l4 + 760);
$l8 = $t13;
$t14 = __loadI64($l4 + 752);
$l10 = $t14;
$t15 = __loadI32($l4 + 748);
$l9 = $t15;
$t16 = __loadI32($l4 + 744);
$l3 = $t16;
do {
$t17 = __loadI328U($l4 + 1632);
$t18 = ($t17 < 2);
if ($t18) { break 1; }
F180::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2224, $l8);
__storeI64($l4 + 2216, $l10);
__storeI32($l4 + 2212, $l9);
__storeI32($l4 + 2208, $l3);
F184::run(($l4 + 1576) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233664);
$t19 = F197::run(($l4 + 1576) & 0xFFFFFFFF, 0.0);
$l11 = $t19;
do {
$t20 = __loadI328U($l4 + 1576);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F180::run(($l4 + 1576) & 0xFFFFFFFF);
} while (false);
$t22 = __loadF64($l1);
$l12 = $t22;
$t23 = __loadF64($l1 + 16);
$l13 = $t23;
F184::run(($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233184);
$t24 = F197::run(($l4 + 1520) & 0xFFFFFFFF, 0.0);
$l14 = $t24;
do {
$t25 = __loadI328U($l4 + 1520);
$t26 = ($t25 < 2);
if ($t26) { break 1; }
F180::run(($l4 + 1520) & 0xFFFFFFFF);
} while (false);
$t27 = __loadF64($l1 + 8);
$l15 = $t27;
$t28 = __loadF64($l1 + 24);
$l16 = $t28;
F184::run(($l4 + 1464) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234144);
$t29 = F197::run(($l4 + 1464) & 0xFFFFFFFF, 1.0);
$l17 = $t29;
do {
$t30 = __loadI328U($l4 + 1464);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F180::run(($l4 + 1464) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1408) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233424);
$t32 = F197::run(($l4 + 1408) & 0xFFFFFFFF, 1.0);
$l18 = $t32;
do {
$t33 = __loadI328U($l4 + 1408);
$t34 = ($t33 < 2);
if ($t34) { break 1; }
F180::run(($l4 + 1408) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1352) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234576);
F191::run(($l4 + 720) & 0xFFFFFFFF, ($l4 + 1352) & 0xFFFFFFFF, 1087980, 0, 7, 0);
$t35 = __loadI64($l4 + 736);
$l19 = $t35;
$t36 = __loadI64($l4 + 728);
$l20 = $t36;
$t37 = __loadI32($l4 + 724);
$l9 = $t37;
$t38 = __loadI32($l4 + 720);
$l21 = $t38;
do {
$t39 = __loadI328U($l4 + 1352);
$t40 = ($t39 < 2);
if ($t40) { break 1; }
F180::run(($l4 + 1352) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1344, $l19);
__storeI64($l4 + 1336, $l20);
__storeI32($l4 + 1332, $l9);
__storeI32($l4 + 1328, $l21);
F192::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
$t41 = __loadI64($l4 + 712);
$l19 = $t41;
$t42 = __loadI64($l4 + 704);
$l20 = $t42;
$t43 = __loadI32($l4 + 700);
$l9 = $t43;
$t44 = __loadI32($l4 + 696);
$l21 = $t44;
do {
$t45 = __loadI64($l4 + 1344);
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l4 + 1328) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2200, $l19);
__storeI64($l4 + 2192, $l20);
__storeI32($l4 + 2188, $l9);
__storeI32($l4 + 2184, $l21);
F184::run(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233568);
$t47 = F197::run(($l4 + 1272) & 0xFFFFFFFF, 2.0);
$l22 = $t47;
do {
$t48 = __loadI328U($l4 + 1272);
$t49 = ($t48 < 2);
if ($t49) { break 1; }
F180::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
F210::run(($l4 + 672) & 0xFFFFFFFF, $l22);
$t50 = __loadI64($l4 + 688);
$l19 = $t50;
__storeI64($l4 + 2176, $l19);
$t51 = __loadI64($l4 + 680);
__storeI64($l4 + 2168, $t51);
$t52 = __loadI64($l4 + 672);
__storeI64($l4 + 2160, $t52);
do {
do {
do {
do {
do {
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = __add64((($l9) ? ((__shru64($l8, 56)) & 31) : $l10), -3);
$t53 = __ltu64(2, $l10);
if ($t53) { break 1; }
$l22 = $l12 + ($l11 * $l13);
$l11 = $l15 + (((1.0) - $l14) * $l16);
$l14 = $l12 + ($l13 * $l17);
$l17 = $l15 + ($l16 * ((1.0) - $l18));
$l21 = ($l9) ? (($l4 + 2208) & 0xFFFFFFFF) : $l3;
do {
do {
do {
do {
$t54 = ($l10 & 0xFFFFFFFF);
if ($t54 === 0) { break 2; } elseif ($t54 === 1) { break 4; } elseif ($t54 === 2) { break 1; } else { break 2; }
} while (false);
$t55 = __loadI6432U((($l9) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t56 = __loadI6432U($l21);
$l10 = ($t55 << (32 & 63)) | $t56;
$t57 = ($l10 === 7810757299196289388);
if ($t57) { break 7; }
$t58 = ($l10 !== 8389759083152502640);
if ($t58) { break 4; }
F184::run(($l4 + 984) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1240024);
F191::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 1057036, 0, 7, 0);
$t59 = __loadI64($l4 + 664);
$l10 = $t59;
$t60 = __loadI64($l4 + 656);
$l19 = $t60;
$t61 = __loadI32($l4 + 652);
$l3 = $t61;
$t62 = __loadI32($l4 + 648);
$l9 = $t62;
do {
$t63 = __loadI328U($l4 + 984);
$t64 = ($t63 < 2);
if ($t64) { break 1; }
F180::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 976, $l10);
__storeI64($l4 + 968, $l19);
__storeI32($l4 + 964, $l3);
__storeI32($l4 + 960, $l9);
F192::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 960) & 0xFFFFFFFF);
$t65 = __loadI64($l4 + 640);
$l10 = $t65;
$t66 = __loadI64($l4 + 632);
$l19 = $t66;
$t67 = __loadI32($l4 + 628);
$l3 = $t67;
$t68 = __loadI32($l4 + 624);
$l9 = $t68;
do {
$t69 = __loadI64($l4 + 976);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1960, $l10);
__storeI64($l4 + 1952, $l19);
__storeI32($l4 + 1948, $l3);
__storeI32($l4 + 1944, $l9);
F184::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234624);
$t71 = F197::run(($l4 + 904) & 0xFFFFFFFF, 10.0);
$l18 = $t71;
do {
$t72 = __loadI328U($l4 + 904);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F180::run(($l4 + 904) & 0xFFFFFFFF);
} while (false);
F210::run(($l4 + 600) & 0xFFFFFFFF, $l18);
$t74 = __loadI64($l4 + 616);
__storeI64($l4 + 1936, $t74);
$t75 = __loadI64($l4 + 608);
__storeI64($l4 + 1928, $t75);
$t76 = __loadI64($l4 + 600);
__storeI64($l4 + 1920, $t76);
F210::run(($l4 + 576) & 0xFFFFFFFF, ($l22 + $l14) * (0.5));
$t77 = __loadI64($l4 + 592);
__storeI64($l4 + 1912, $t77);
$t78 = __loadI64($l4 + 584);
__storeI64($l4 + 1904, $t78);
$t79 = __loadI64($l4 + 576);
__storeI64($l4 + 1896, $t79);
F210::run(($l4 + 552) & 0xFFFFFFFF, ($l11 + $l17) * (0.5));
$t80 = __loadI64($l4 + 568);
__storeI64($l4 + 1888, $t80);
$t81 = __loadI64($l4 + 560);
__storeI64($l4 + 1880, $t81);
$t82 = __loadI64($l4 + 552);
__storeI64($l4 + 1872, $t82);
F184::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233328);
$t83 = F197::run(($l4 + 848) & 0xFFFFFFFF, 0.0);
$l18 = $t83;
do {
$t84 = __loadI328U($l4 + 848);
$t85 = ($t84 < 2);
if ($t85) { break 1; }
F180::run(($l4 + 848) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1864, 0);
__storeI64($l4 + 1856, 12);
__storeI32($l4 + 1852, 0);
__storeI32($l4 + 1848, 1090283);
F193::run(($l4 + 1896) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1090236, 6, 850124173);
F193::run(($l4 + 1872) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1090508, 5, 850124173);
F193::run(($l4 + 1920) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
$t86 = __loadI64($l4 + 1936);
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l4 + 1920) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1090588, 8, 850124173);
F193::run(($l4 + 1944) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
$t88 = __loadI64($l4 + 1960);
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F64::run(($l4 + 1944) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1091174, 1, 850124173);
F189::run($l0, ($l4 + 1848) & 0xFFFFFFFF);
do {
$t90 = __loadI64($l4 + 1864);
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run(($l4 + 1848) & 0xFFFFFFFF);
} while (false);
$t92 = ($l18 == (0.0));
if ($t92) { break 2; }
__storeI64($l4 + 1840, 0);
__storeI64($l4 + 1832, 19);
__storeI32($l4 + 1828, 0);
__storeI32($l4 + 1824, 1089904);
F210::run(($l4 + 528) & 0xFFFFFFFF, $l18);
$t93 = __loadI64($l4 + 544);
__storeI64($l4 + 840, $t93);
$t94 = __loadI64($l4 + 536);
__storeI64($l4 + 832, $t94);
$t95 = __loadI64($l4 + 528);
__storeI64($l4 + 824, $t95);
F193::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
do {
$t96 = __loadI64($l4 + 840);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run(($l4 + 824) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1824) & 0xFFFFFFFF, 1093900, 1, 850124173);
F193::run(($l4 + 1896) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
do {
$t98 = __loadI64($l4 + 1912);
$t99 = ($t98 < 1);
if ($t99) { break 1; }
F64::run(($l4 + 1896) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1824) & 0xFFFFFFFF, 1093900, 1, 850124173);
F193::run(($l4 + 1872) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
do {
$t100 = __loadI64($l4 + 1888);
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F64::run(($l4 + 1872) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1824) & 0xFFFFFFFF, 1091173, 2, 850124173);
F189::run($l0, ($l4 + 1824) & 0xFFFFFFFF);
$t102 = __loadI64($l4 + 1840);
$t103 = ($t102 < 1);
if ($t103) { break 7; }
$l3 = ($l4 + 1824) & 0xFFFFFFFF;
break 6;
} while (false);
$t104 = __loadI648U((($l9) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t105 = __loadI648U($l21);
$t106 = __loadI648U((($l21 + 2) & 0xFFFFFFFF));
$t107 = (((($t104 << (8 & 63)) | $t105) | ($t106 << (16 & 63))) !== 7892834);
if ($t107) { break 3; }
F184::run(($l4 + 1120) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1240024);
F191::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 1120) & 0xFFFFFFFF, 1058055, 0, 4, 0);
$t108 = __loadI64($l4 + 424);
$l10 = $t108;
$t109 = __loadI64($l4 + 416);
$l19 = $t109;
$t110 = __loadI32($l4 + 412);
$l3 = $t110;
$t111 = __loadI32($l4 + 408);
$l9 = $t111;
do {
$t112 = __loadI328U($l4 + 1120);
$t113 = ($t112 < 2);
if ($t113) { break 1; }
F180::run(($l4 + 1120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1112, $l10);
__storeI64($l4 + 1104, $l19);
__storeI32($l4 + 1100, $l3);
__storeI32($l4 + 1096, $l9);
F192::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 1096) & 0xFFFFFFFF);
$t114 = __loadI64($l4 + 400);
$l10 = $t114;
$t115 = __loadI64($l4 + 392);
$l19 = $t115;
$t116 = __loadI32($l4 + 388);
$l3 = $t116;
$t117 = __loadI32($l4 + 384);
$l9 = $t117;
do {
$t118 = __loadI64($l4 + 1112);
$t119 = ($t118 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 1096) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2128, $l10);
__storeI64($l4 + 2120, $l19);
__storeI32($l4 + 2116, $l3);
__storeI32($l4 + 2112, $l9);
$l18 = $l22;
do {
$t120 = ($l22 < $l14);
if ($t120) { break 1; }
$l18 = $l22;
$t121 = ($l14 != $l14);
if ($t121) { break 1; }
$l18 = $l14;
$t122 = ($l22 != $l14);
if ($t122) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
F210::run(($l4 + 360) & 0xFFFFFFFF, $l18);
$t123 = __loadI64($l4 + 376);
__storeI64($l4 + 2104, $t123);
$t124 = __loadI64($l4 + 368);
__storeI64($l4 + 2096, $t124);
$t125 = __loadI64($l4 + 360);
__storeI64($l4 + 2088, $t125);
$l18 = $l11;
do {
$t126 = ($l11 < $l17);
if ($t126) { break 1; }
$l18 = $l11;
$t127 = ($l17 != $l17);
if ($t127) { break 1; }
$l18 = $l17;
$t128 = ($l11 != $l17);
if ($t128) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
F210::run(($l4 + 336) & 0xFFFFFFFF, $l18);
$t129 = __loadI64($l4 + 352);
__storeI64($l4 + 2080, $t129);
$t130 = __loadI64($l4 + 344);
__storeI64($l4 + 2072, $t130);
$t131 = __loadI64($l4 + 336);
__storeI64($l4 + 2064, $t131);
F210::run(($l4 + 312) & 0xFFFFFFFF, \abs(($l14 - $l22)));
$t132 = __loadI64($l4 + 328);
__storeI64($l4 + 2056, $t132);
$t133 = __loadI64($l4 + 320);
__storeI64($l4 + 2048, $t133);
$t134 = __loadI64($l4 + 312);
__storeI64($l4 + 2040, $t134);
F210::run(($l4 + 288) & 0xFFFFFFFF, \abs(($l17 - $l11)));
$t135 = __loadI64($l4 + 304);
__storeI64($l4 + 2032, $t135);
$t136 = __loadI64($l4 + 296);
__storeI64($l4 + 2024, $t136);
$t137 = __loadI64($l4 + 288);
__storeI64($l4 + 2016, $t137);
F184::run(($l4 + 1040) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1245912);
$t138 = F197::run(($l4 + 1040) & 0xFFFFFFFF, 0.0);
$l18 = $t138;
do {
$t139 = __loadI328U($l4 + 1040);
$t140 = ($t139 < 2);
if ($t140) { break 1; }
F180::run(($l4 + 1040) & 0xFFFFFFFF);
} while (false);
F210::run(($l4 + 264) & 0xFFFFFFFF, $l18);
__storeI64($l4 + 1984, 0);
__storeI64($l4 + 1976, 9);
__storeI32($l4 + 1972, 0);
__storeI32($l4 + 1968, 1090347);
$t141 = __loadI64($l4 + 280);
__storeI64($l4 + 2008, $t141);
$t142 = __loadI64($l4 + 272);
__storeI64($l4 + 2000, $t142);
$t143 = __loadI64($l4 + 264);
__storeI64($l4 + 1992, $t143);
F193::run(($l4 + 2088) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
$t144 = __loadI64($l4 + 2104);
$t145 = ($t144 < 1);
if ($t145) { break 1; }
F64::run(($l4 + 2088) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1968) & 0xFFFFFFFF, 1090263, 5, 850124173);
F193::run(($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
$t146 = __loadI64($l4 + 2080);
$t147 = ($t146 < 1);
if ($t147) { break 1; }
F64::run(($l4 + 2064) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1968) & 0xFFFFFFFF, 1090686, 9, 850124173);
F193::run(($l4 + 2040) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
$t148 = __loadI64($l4 + 2056);
$t149 = ($t148 < 1);
if ($t149) { break 1; }
F64::run(($l4 + 2040) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1968) & 0xFFFFFFFF, 1090373, 10, 850124173);
F193::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
$t150 = __loadI64($l4 + 2032);
$t151 = ($t150 < 1);
if ($t151) { break 1; }
F64::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1968) & 0xFFFFFFFF, 1090269, 6, 850124173);
F193::run(($l4 + 1992) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
$t152 = __loadI64($l4 + 2008);
$t153 = ($t152 < 1);
if ($t153) { break 1; }
F64::run(($l4 + 1992) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1968) & 0xFFFFFFFF, 1090588, 8, 850124173);
F193::run(($l4 + 2112) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
$t154 = __loadI64($l4 + 2128);
$t155 = ($t154 < 1);
if ($t155) { break 1; }
F64::run(($l4 + 2112) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1968) & 0xFFFFFFFF, 1091174, 1, 850124173);
F189::run($l0, ($l4 + 1968) & 0xFFFFFFFF);
$l3 = 1;
$t156 = __loadI64($l4 + 1984);
$t157 = ($t156 < 1);
if ($t157) { break 7; }
F64::run(($l4 + 1968) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t158 = __loadI64($l4 + 1888);
$t159 = ($t158 < 1);
if ($t159) { break 1; }
F64::run(($l4 + 1872) & 0xFFFFFFFF);
} while (false);
$t160 = __loadI64($l4 + 1912);
$t161 = ($t160 < 1);
if ($t161) { break 5; }
$l3 = ($l4 + 1896) & 0xFFFFFFFF;
break 4;
} while (false);
$t162 = __loadI32($l21);
$t163 = ($t162 === 1701734764);
if ($t163) { break 2; }
} while (false);
do {
$t164 = ($l19 < 1);
if ($t164) { break 1; }
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
do {
$t165 = __loadI64($l4 + 2200);
$t166 = ($t165 < 1);
if ($t166) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
do {
$t167 = ($l8 < 1);
if ($t167) { break 1; }
F64::run(($l4 + 2208) & 0xFFFFFFFF);
} while (false);
$t168 = __loadI328U($l4 + 2232);
$t169 = ($t168 < 2);
if ($t169) { continue 7; }
break 6;
} while (false);
__storeI64($l4 + 2152, 0);
__storeI64($l4 + 2144, 10);
__storeI32($l4 + 2140, 0);
__storeI32($l4 + 2136, 1090925);
F210::run(($l4 + 504) & 0xFFFFFFFF, $l22);
$t170 = __loadI64($l4 + 520);
__storeI64($l4 + 1264, $t170);
$t171 = __loadI64($l4 + 512);
__storeI64($l4 + 1256, $t171);
$t172 = __loadI64($l4 + 504);
__storeI64($l4 + 1248, $t172);
F193::run(($l4 + 1248) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
$t173 = __loadI64($l4 + 1264);
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l4 + 1248) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2136) & 0xFFFFFFFF, 1090918, 6, 850124173);
F210::run(($l4 + 480) & 0xFFFFFFFF, $l11);
$t175 = __loadI64($l4 + 496);
__storeI64($l4 + 1240, $t175);
$t176 = __loadI64($l4 + 488);
__storeI64($l4 + 1232, $t176);
$t177 = __loadI64($l4 + 480);
__storeI64($l4 + 1224, $t177);
F193::run(($l4 + 1224) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
$t178 = __loadI64($l4 + 1240);
$t179 = ($t178 < 1);
if ($t179) { break 1; }
F64::run(($l4 + 1224) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2136) & 0xFFFFFFFF, 1090911, 6, 850124173);
F210::run(($l4 + 456) & 0xFFFFFFFF, $l14);
$t180 = __loadI64($l4 + 472);
__storeI64($l4 + 1216, $t180);
$t181 = __loadI64($l4 + 464);
__storeI64($l4 + 1208, $t181);
$t182 = __loadI64($l4 + 456);
__storeI64($l4 + 1200, $t182);
F193::run(($l4 + 1200) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
$t183 = __loadI64($l4 + 1216);
$t184 = ($t183 < 1);
if ($t184) { break 1; }
F64::run(($l4 + 1200) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2136) & 0xFFFFFFFF, 1090904, 6, 850124173);
F210::run(($l4 + 432) & 0xFFFFFFFF, $l17);
$t185 = __loadI64($l4 + 448);
__storeI64($l4 + 1192, $t185);
$t186 = __loadI64($l4 + 440);
__storeI64($l4 + 1184, $t186);
$t187 = __loadI64($l4 + 432);
__storeI64($l4 + 1176, $t187);
F193::run(($l4 + 1176) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
$t188 = __loadI64($l4 + 1192);
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2136) & 0xFFFFFFFF, 1091174, 1, 850124173);
F189::run($l0, ($l4 + 2136) & 0xFFFFFFFF);
$l3 = 1;
$t190 = __loadI64($l4 + 2152);
$t191 = ($t190 < 1);
if ($t191) { break 3; }
F64::run(($l4 + 2136) & 0xFFFFFFFF);
break 3;
} while (false);
F64::run($l3);
} while (false);
$t192 = F21::run($l21, 1055711, 5);
$l3 = (int)(($t192 !== 0));
} while (false);
do {
$t193 = ($l8 < 1);
if ($t193) { break 1; }
F64::run(($l4 + 2208) & 0xFFFFFFFF);
} while (false);
do {
do {
$t194 = ($l3 === 0);
if ($t194) { break 1; }
__storeI64($l4 + 1816, 0);
__storeI64($l4 + 1808, 9);
__storeI32($l4 + 1804, 0);
__storeI32($l4 + 1800, 1090774);
F193::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF);
do {
$t195 = __loadI64($l4 + 2200);
$t196 = ($t195 < 1);
if ($t196) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1800) & 0xFFFFFFFF, 1090597, 16, 850124173);
F193::run(($l4 + 2160) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF);
do {
$t197 = __loadI64($l4 + 2176);
$t198 = ($t197 < 1);
if ($t198) { break 1; }
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1800) & 0xFFFFFFFF, 1091174, 1, 850124173);
F189::run($l0, ($l4 + 1800) & 0xFFFFFFFF);
do {
$t199 = __loadI64($l4 + 1816);
$t200 = ($t199 < 1);
if ($t200) { break 1; }
F64::run(($l4 + 1800) & 0xFFFFFFFF);
} while (false);
F483::run($l0, ($l4 + 2232) & 0xFFFFFFFF);
F189::run($l0, 1244808);
break 2;
} while (false);
do {
$t201 = __loadI64($l4 + 2176);
$t202 = ($t201 < 1);
if ($t202) { break 1; }
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
$t203 = __loadI64($l4 + 2200);
$t204 = ($t203 < 1);
if ($t204) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1246272);
do {
$t205 = __loadI328U($l4 + 2232);
$t206 = ($t205 < 2);
if ($t206) { break 1; }
F180::run(($l4 + 2232) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 768) & 0xFFFFFFFF, ($l4 + 3024) & 0xFFFFFFFF, 56);
F184::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1233400);
F191::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t207 = __loadI64($l4 + 256);
$l8 = $t207;
__storeI64($l4 + 3096, $l8);
$t208 = __loadI64($l4 + 248);
$l10 = $t208;
__storeI64($l4 + 3088, $l10);
$t209 = __loadI64($l4 + 240);
__storeI64($l4 + 3080, $t209);
do {
$t210 = __loadI328U($l4 + 2824);
$t211 = ($t210 < 2);
if ($t211) { break 1; }
F180::run(($l4 + 2824) & 0xFFFFFFFF);
$t212 = __loadI64($l4 + 3096);
$l8 = $t212;
$t213 = __loadI64($l4 + 3088);
$l10 = $t213;
} while (false);
do {
do {
do {
$t214 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l10) !== 0);
if ($t214) { break 1; }
$t215 = ($l8 < 1);
if ($t215) { break 3; }
break 2;
} while (false);
F184::run(($l4 + 2768) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245816);
$t216 = F197::run(($l4 + 2768) & 0xFFFFFFFF, 12.0);
$l18 = $t216;
do {
$t217 = __loadI328U($l4 + 2768);
$t218 = ($t217 < 2);
if ($t218) { break 1; }
F180::run(($l4 + 2768) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245504);
$t219 = F197::run(($l4 + 2712) & 0xFFFFFFFF, 0.5);
$l23 = $t219;
do {
$t220 = __loadI328U($l4 + 2712);
$t221 = ($t220 < 2);
if ($t221) { break 1; }
F180::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245120);
$t222 = F2327::run(($l4 + 3024) & 0xFFFFFFFF, 1245264);
$l24 = $t222;
$t223 = F2327::run(($l4 + 3024) & 0xFFFFFFFF, 1246536);
$l25 = $t223;
F644::run(($l4 + 3000) & 0xFFFFFFFF, ($l4 + 3080) & 0xFFFFFFFF, 1234480);
$l10 = 0;
$t224 = __loadI64($l4 + 3016);
$l20 = $t224;
$t225 = __loadI64($l4 + 3008);
$l26 = $t225;
$l8 = $l26;
$t226 = __loadI32($l4 + 3000);
$l9 = $t226;
$l3 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t227 = ($l8 === 0);
if ($t227) { break 2; }
$t228 = F227::run($l3);
$l19 = $t228;
$l10 = (__ltu64($l10, $l19)) ? $l19 : $l10;
$l8 = __add64($l8, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l9, $l26, $l20);
do {
do {
$t229 = __loadI64($l4 + 3096);
$l8 = $t229;
$t230 = __loadI64($l4 + 3088);
$l3 = (int)(($l8 < -6917529027641081856));
$l8 = ($l3) ? ((__shru64($l8, 56)) & 31) : $t230;
$t231 = (((int)(($l8 === 0))) === 0);
if ($t231) { break 1; }
$l3 = 0;
$l8 = 1;
break 2;
} while (false);
$t232 = __loadI32($l4 + 3080);
$t233 = F2328::run(($l3) ? (($l4 + 3080) & 0xFFFFFFFF) : $t232, $l8, 10);
$l8 = __add64($t233, 1);
$l3 = (int)(($l8 === 0));
} while (false);
do {
$t234 = $l3 & 1;
if ($t234) { break 1; }
$l27 = ($l18 * (0.6)) * (__u64tof($l10));
$t235 = F2327::run(($l4 + 3024) & 0xFFFFFFFF, 1246152);
$l28 = ($l24 + $l27) + $t235;
$l29 = ($l18 * (1.2)) * (__u64tof($l8));
$l30 = $l25 + $l29;
$t236 = F2327::run(($l4 + 3024) & 0xFFFFFFFF, 1245000);
$l31 = $t236;
do {
$t237 = __loadI328U($l4 + 3024);
$t238 = ($t237 < 2);
if ($t238) { break 1; }
F180::run(($l4 + 3024) & 0xFFFFFFFF);
} while (false);
$l32 = ($l22 + (($l14 - $l22) * $l23)) + ($l28 * (-0.5));
$l22 = $l30 + $l31;
$l14 = 0.0;
do {
$l13 = $l13 - $l28;
$t239 = (((int)(($l13 >= (0.0)))) === 0);
if ($t239) { break 1; }
$l14 = $l13;
$t240 = ($l13 != (0.0));
if ($t240) { break 1; }
$l14 = 0.0;
} while (false);
$l11 = ($l11 + (($l17 - $l11) * $l23)) + ($l22 * (-0.5));
$t241 = F239::run($l32, $l12, $l12 + $l14);
$l13 = $t241;
do {
do {
$l12 = $l16 - $l22;
$t242 = (((int)(($l12 >= (0.0)))) === 0);
if ($t242) { break 1; }
$t243 = ($l12 != (0.0));
if ($t243) { break 2; }
} while (false);
$l12 = 0.0;
} while (false);
$t244 = F239::run($l11, $l15, $l15 + $l12);
$l12 = $t244;
F184::run(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1234288);
F191::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1088018, 0, 7, 0);
$t245 = __loadI64($l4 + 232);
__storeI64($l4 + 2648, $t245);
$t246 = __loadI64($l4 + 224);
__storeI64($l4 + 2640, $t246);
$t247 = __loadI64($l4 + 216);
__storeI64($l4 + 2632, $t247);
do {
$t248 = __loadI328U($l4 + 2656);
$t249 = ($t248 < 2);
if ($t249) { break 1; }
F180::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
F192::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF);
$t250 = __loadI64($l4 + 208);
$l8 = $t250;
__storeI64($l4 + 2992, $l8);
$t251 = __loadI64($l4 + 200);
__storeI64($l4 + 2984, $t251);
$t252 = __loadI64($l4 + 192);
__storeI64($l4 + 2976, $t252);
do {
$t253 = __loadI64($l4 + 2648);
$t254 = ($t253 < 1);
if ($t254) { break 1; }
F64::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1233904);
F191::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1058055, 0, 4, 0);
$t255 = __loadI64($l4 + 184);
$l10 = $t255;
__storeI64($l4 + 2568, $l10);
$t256 = __loadI64($l4 + 176);
__storeI64($l4 + 2560, $t256);
$t257 = __loadI64($l4 + 168);
__storeI64($l4 + 2552, $t257);
do {
$t258 = __loadI328U($l4 + 2576);
$t259 = ($t258 < 2);
if ($t259) { break 1; }
F180::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
F192::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF);
$t260 = __loadI64($l4 + 160);
$l19 = $t260;
__storeI64($l4 + 2968, $l19);
$t261 = __loadI64($l4 + 152);
__storeI64($l4 + 2960, $t261);
$t262 = __loadI64($l4 + 144);
__storeI64($l4 + 2952, $t262);
do {
$t263 = ($l10 < 1);
if ($t263) { break 1; }
F64::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2496) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1233544);
$t264 = F197::run(($l4 + 2496) & 0xFFFFFFFF, 0.0);
$l15 = $t264;
do {
$t265 = __loadI328U($l4 + 2496);
$t266 = ($t265 < 2);
if ($t266) { break 1; }
F180::run(($l4 + 2496) & 0xFFFFFFFF);
} while (false);
F210::run(($l4 + 120) & 0xFFFFFFFF, $l15);
$t267 = __loadI64($l4 + 136);
$l10 = $t267;
__storeI64($l4 + 2944, $l10);
$t268 = __loadI64($l4 + 128);
__storeI64($l4 + 2936, $t268);
$t269 = __loadI64($l4 + 120);
__storeI64($l4 + 2928, $t269);
F184::run(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245912);
$t270 = F197::run(($l4 + 2440) & 0xFFFFFFFF, 3.0);
$l15 = $t270;
do {
$t271 = __loadI328U($l4 + 2440);
$t272 = ($t271 < 2);
if ($t272) { break 1; }
F180::run(($l4 + 2440) & 0xFFFFFFFF);
} while (false);
F210::run(($l4 + 96) & 0xFFFFFFFF, $l15);
__storeI64($l4 + 2896, 0);
__storeI64($l4 + 2888, 9);
__storeI32($l4 + 2884, 0);
__storeI32($l4 + 2880, 1090347);
$t273 = __loadI64($l4 + 112);
$l20 = $t273;
__storeI64($l4 + 2920, $l20);
$t274 = __loadI64($l4 + 104);
__storeI64($l4 + 2912, $t274);
$t275 = __loadI64($l4 + 96);
__storeI64($l4 + 2904, $t275);
F210::run(($l4 + 72) & 0xFFFFFFFF, $l13);
$t276 = __loadI64($l4 + 88);
$l26 = $t276;
__storeI64($l4 + 2432, $l26);
$t277 = __loadI64($l4 + 80);
__storeI64($l4 + 2424, $t277);
$t278 = __loadI64($l4 + 72);
__storeI64($l4 + 2416, $t278);
F193::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t279 = ($l26 < 1);
if ($t279) { break 1; }
F64::run(($l4 + 2416) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1090263, 5, 2401986447);
F210::run(($l4 + 48) & 0xFFFFFFFF, $l12);
$t280 = __loadI64($l4 + 64);
$l26 = $t280;
__storeI64($l4 + 2408, $l26);
$t281 = __loadI64($l4 + 56);
__storeI64($l4 + 2400, $t281);
$t282 = __loadI64($l4 + 48);
__storeI64($l4 + 2392, $t282);
F193::run(($l4 + 2392) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t283 = ($l26 < 1);
if ($t283) { break 1; }
F64::run(($l4 + 2392) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1090686, 9, 2401986447);
F210::run(($l4 + 24) & 0xFFFFFFFF, $l28);
$t284 = __loadI64($l4 + 40);
$l26 = $t284;
__storeI64($l4 + 2384, $l26);
$t285 = __loadI64($l4 + 32);
__storeI64($l4 + 2376, $t285);
$t286 = __loadI64($l4 + 24);
__storeI64($l4 + 2368, $t286);
F193::run(($l4 + 2368) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t287 = ($l26 < 1);
if ($t287) { break 1; }
F64::run(($l4 + 2368) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1090373, 10, 2401986447);
F210::run($l4, $l22);
$t288 = __loadI64($l4 + 16);
$l26 = $t288;
__storeI64($l4 + 2360, $l26);
$t289 = __loadI64($l4 + 8);
__storeI64($l4 + 2352, $t289);
$t290 = __loadI64($l4);
__storeI64($l4 + 2344, $t290);
F193::run(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t291 = ($l26 < 1);
if ($t291) { break 1; }
F64::run(($l4 + 2344) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1090269, 6, 2401986447);
F193::run(($l4 + 2904) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t292 = ($l20 < 1);
if ($t292) { break 1; }
F64::run(($l4 + 2904) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1090588, 8, 2401986447);
F193::run(($l4 + 2976) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t293 = ($l8 < 1);
if ($t293) { break 1; }
F64::run(($l4 + 2976) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1090773, 10, 2401986447);
F193::run(($l4 + 2952) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t294 = ($l19 < 1);
if ($t294) { break 1; }
F64::run(($l4 + 2952) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1090597, 16, 2401986447);
F193::run(($l4 + 2928) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t295 = ($l10 < 1);
if ($t295) { break 1; }
F64::run(($l4 + 2928) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2880) & 0xFFFFFFFF, 1068155, 3, 2401986447);
F189::run($l0, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t296 = __loadI64($l4 + 2896);
$t297 = ($t296 < 1);
if ($t297) { break 1; }
F64::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 2288, 0);
F206::run($l0, ($l4 + 3080) & 0xFFFFFFFF, ($l27 * (0.5)) + ($l24 + $l13), ($l29 * (0.5)) + ($l25 + $l12), 1247136, ($l4 + 768) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, $l18, 1234648);
$t298 = __loadI64($l4 + 3096);
$t299 = ($t298 > 0);
if ($t299) { break 2; }
break 3;
} while (false);
F45::run(1200993223, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
do {
$t300 = __loadI328U($l4 + 768);
$t301 = ($t300 < 2);
if ($t301) { break 1; }
F180::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
$t302 = __loadI64($l0 + 8);
$t303 = __ltu64($t302, 16777217);
if ($t303) { continue 3; }
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3104) & 0xFFFFFFFF;
return;
} while (false);
F180::run(($l4 + 2232) & 0xFFFFFFFF);
continue 1;
}
}
}
