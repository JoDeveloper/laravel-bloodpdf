<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1892 {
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
$l5 = ($__bloodpdfEngineG0 - 1680) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32(0 + 437384);
$l6 = $t0;
$t1 = __loadI64(0 + 435720);
$l7 = $t1;
F51::run(($l5 + 224) & 0xFFFFFFFF, (int)(($l6 === 0)), $l7);
$t2 = __loadI64(0 + 437088);
$l8 = $t2;
__storeI64($l5 + 216, $l8);
do {
$t3 = ($l8 === 0);
if ($t3) { break 1; }
__storeI64(0 + 437088, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = (__s32($l2) < __s32(0));
if ($t4) { break 1; }
$l8 = $l2;
$t5 = !__ltu64((__add64($l1, $l8)), 4294967296);
if ($t5) { break 1; }
do {
$t6 = $l1;
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 3; }
} while (false);
$t8 = (__s32($l4) < __s32(0));
if ($t8) { break 3; }
$l9 = $l4;
$t9 = !__ltu64((__add64($l3, $l9)), 4294967296);
if ($t9) { break 3; }
do {
$t10 = $l3;
if ($t10) { break 1; }
$t11 = $l4;
if ($t11) { break 5; }
} while (false);
F288::run(($l5 + 808) & 0xFFFFFFFF, $l0);
do {
$t12 = __loadI328U($l5 + 808);
$t13 = $t12;
if ($t13) { break 1; }
$l1 = 4294967295;
break 9;
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 496) & 0xFFFFFFFF, ($l5 + 816) & 0xFFFFFFFF, 312);
F598::run(($l5 + 192) & 0xFFFFFFFF, $l1, $l8);
$t14 = __loadI64($l5 + 208);
$l8 = $t14;
__storeI64($l5 + 400, $l8);
$t15 = __loadI64($l5 + 200);
$l10 = $t15;
__storeI64($l5 + 392, $l10);
$t16 = __loadI32($l5 + 196);
__storeI32($l5 + 388, $t16);
$t17 = __loadI32($l5 + 192);
$l1 = $t17;
__storeI32($l5 + 384, $l1);
$t18 = __loadI64($l5 + 384);
__storeI64($l5 + 1224, $t18);
$t19 = __loadI64($l5 + 392);
__storeI64($l5 + 1232, $t19);
$t20 = __loadI64($l5 + 400);
$l11 = $t20;
__storeI64($l5 + 1240, $l11);
do {
do {
$t21 = ($l11 > 0);
if ($t21) { break 1; }
$t22 = ($l11 !== -5764607523034234880);
if ($t22) { break 2; }
} while (false);
F179::run(($l5 + 1224) & 0xFFFFFFFF);
$t23 = __loadI32($l5 + 384);
$l1 = $t23;
$t24 = __loadI64($l5 + 400);
$l8 = $t24;
$t25 = __loadI64($l5 + 392);
$l10 = $t25;
} while (false);
$t26 = __loadI64($l5 + 1240);
__storeI64($l5 + 336, $t26);
$t27 = __loadI64($l5 + 1232);
__storeI64($l5 + 328, $t27);
$t28 = __loadI64($l5 + 1224);
__storeI64($l5 + 320, $t28);
$l2 = (int)(($l8 < -6917529027641081856));
$l11 = ($l2) ? ((__shru64($l8, 56)) & 31) : $l10;
$l1 = ($l2) ? (($l5 + 384) & 0xFFFFFFFF) : $l1;
$l12 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = 309776;
$l13 = 0;
do {
$t29 = ($l11 !== $l8);
if ($t29) { break 1; }
$l14 = 0;
break 3;
} while (false);
do {
$t30 = __loadI328U($l1);
$t31 = ($t30 === 61);
if ($t31) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 2;
} while (false);
break;
}
$l14 = 0;
$t32 = ($l8 < 1);
if ($t32) { break 1; }
F308::run(($l5 + 168) & 0xFFFFFFFF, ($l5 + 384) & 0xFFFFFFFF, 0, $l8, 1, 1589221211);
$t33 = __loadI64($l5 + 184);
__storeI64($l5 + 1504, $t33);
$t34 = __loadI64($l5 + 176);
__storeI64($l5 + 1496, $t34);
$t35 = __loadI64($l5 + 168);
__storeI64($l5 + 1488, $t35);
F59::run(($l5 + 144) & 0xFFFFFFFF, ($l5 + 1488) & 0xFFFFFFFF);
$t36 = __loadI64($l5 + 144);
$l15 = $t36;
__storeI64($l5 + 408, $l15);
$t37 = __loadI64($l5 + 160);
$l10 = $t37;
__storeI64($l5 + 424, $l10);
$t38 = __loadI64($l5 + 152);
$l12 = $t38;
__storeI64($l5 + 416, $l12);
__storeI64($l5 + 1216, $l10);
__storeI64($l5 + 1200, $l15);
__storeI64($l5 + 1208, $l12);
do {
do {
$t39 = ($l10 > 0);
if ($t39) { break 1; }
$t40 = ($l10 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F179::run(($l5 + 1200) & 0xFFFFFFFF);
} while (false);
do {
$t41 = ($l10 < 1);
if ($t41) { break 1; }
F61::run(($l5 + 408) & 0xFFFFFFFF);
} while (false);
$t42 = __loadI64($l5 + 1216);
$l12 = $t42;
$t43 = __loadI64($l5 + 1208);
$l14 = $t43;
$t44 = __loadI32($l5 + 1204);
$l13 = $t44;
$t45 = __loadI32($l5 + 1200);
$l4 = $t45;
F308::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 384) & 0xFFFFFFFF, __add64($l8, 1), $l11, 1, 1589221211);
$t46 = __loadI64($l5 + 136);
__storeI64($l5 + 1480, $t46);
$t47 = __loadI64($l5 + 128);
__storeI64($l5 + 1472, $t47);
$t48 = __loadI64($l5 + 120);
__storeI64($l5 + 1464, $t48);
F59::run(($l5 + 96) & 0xFFFFFFFF, ($l5 + 1464) & 0xFFFFFFFF);
$t49 = __loadI64($l5 + 96);
$l11 = $t49;
__storeI64($l5 + 1656, $l11);
$t50 = __loadI64($l5 + 112);
$l8 = $t50;
__storeI64($l5 + 1672, $l8);
$t51 = __loadI64($l5 + 104);
$l10 = $t51;
__storeI64($l5 + 1664, $l10);
__storeI64($l5 + 1192, $l8);
__storeI64($l5 + 1176, $l11);
__storeI64($l5 + 1184, $l10);
do {
do {
$t52 = ($l8 > 0);
if ($t52) { break 1; }
$t53 = ($l8 !== -5764607523034234880);
if ($t53) { break 2; }
} while (false);
F179::run(($l5 + 1176) & 0xFFFFFFFF);
} while (false);
do {
$t54 = ($l8 < 1);
if ($t54) { break 1; }
F61::run(($l5 + 1656) & 0xFFFFFFFF);
} while (false);
do {
$t55 = __loadI64($l5 + 336);
$t56 = ($t55 < 1);
if ($t56) { break 1; }
F61::run(($l5 + 320) & 0xFFFFFFFF);
} while (false);
$t57 = __loadI64($l5 + 1192);
__storeI64($l5 + 336, $t57);
$t58 = __loadI64($l5 + 1184);
__storeI64($l5 + 328, $t58);
$t59 = __loadI64($l5 + 1176);
__storeI64($l5 + 320, $t59);
} while (false);
$t60 = __loadI64($l5 + 336);
$l15 = $t60;
$t61 = __loadI64($l5 + 328);
$l1 = (int)(($l15 < -6917529027641081856));
$l10 = ($l1) ? ((__shru64($l15, 56)) & 31) : $t61;
$l11 = -1;
$l8 = 0;
$t62 = __loadI32($l5 + 320);
$l16 = ($l1) ? (($l5 + 320) & 0xFFFFFFFF) : $t62;
$l1 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = ($l10 === $l8);
if ($t63) { break 2; }
$t64 = __loadI328U($l1);
$l2 = $t64;
$l11 = (($l2 === 92)) ? $l8 : ((($l2 === 47)) ? $l8 : $l11);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t65 = ($l11 > -1);
if ($t65) { break 5; }
$t66 = __loadI64($l5 + 336);
$l8 = $t66;
__storeI64($l5 + 1528, $l8);
$t67 = __loadI64($l5 + 328);
__storeI64($l5 + 1520, $t67);
$t68 = __loadI64($l5 + 320);
__storeI64($l5 + 1512, $t68);
$t69 = ($l8 > 0);
if ($t69) { break 6; }
$t70 = ($l8 === -5764607523034234880);
if ($t70) { break 6; }
break 7;
} while (false);
F45::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l5 + 1156, 0);
__storeI32($l5 + 1152, $l16);
__storeI64($l5 + 1168, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l5 + 1160, $l10);
do {
$t71 = !__ltu64($l11, $l10);
if ($t71) { break 1; }
F308::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 1152) & 0xFFFFFFFF, __add64($l11, 1), $l10, 0, 1589221211);
$t72 = __loadI64($l5 + 72);
$l11 = $t72;
__storeI64($l5 + 1632, $l11);
$t73 = __loadI64($l5 + 88);
$l8 = $t73;
__storeI64($l5 + 1648, $l8);
$t74 = __loadI64($l5 + 80);
$l10 = $t74;
__storeI64($l5 + 1640, $l10);
__storeI64($l5 + 1528, $l8);
__storeI64($l5 + 1512, $l11);
__storeI64($l5 + 1520, $l10);
do {
do {
$t75 = ($l8 > 0);
if ($t75) { break 1; }
$t76 = ($l8 !== -5764607523034234880);
if ($t76) { break 2; }
} while (false);
F179::run(($l5 + 1512) & 0xFFFFFFFF);
} while (false);
$t77 = ($l8 < 1);
if ($t77) { break 3; }
F61::run(($l5 + 1632) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(794610605, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l5 + 1512) & 0xFFFFFFFF);
} while (false);
$t78 = __loadI64($l5 + 1528);
$l15 = $t78;
__storeI64($l5 + 1624, $l15);
$t79 = __loadI64($l5 + 1520);
$l8 = $t79;
__storeI64($l5 + 1616, $l8);
$t80 = __loadI64($l5 + 1512);
$l17 = $t80;
__storeI64($l5 + 1608, $l17);
$l1 = (int)(($l15 < -6917529027641081856));
$l10 = ($l1) ? ((__shru64($l15, 56)) & 31) : $l8;
$l11 = -1;
$l8 = 0;
$l2 = ($l1) ? (($l5 + 1608) & 0xFFFFFFFF) : (($l17 & 0xFFFFFFFF));
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = ($l10 === $l8);
if ($t81) { break 2; }
$t82 = __loadI328U($l1);
$l11 = (($t82 === 46)) ? $l8 : $l11;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$t83 = ($l11 > 0);
if ($t83) { break 1; }
$t84 = __loadI64($l5 + 1528);
$l8 = $t84;
__storeI64($l5 + 1576, $l8);
$t85 = __loadI64($l5 + 1520);
__storeI64($l5 + 1568, $t85);
$t86 = __loadI64($l5 + 1512);
__storeI64($l5 + 1560, $t86);
$t87 = ($l8 > 0);
if ($t87) { break 2; }
$t88 = ($l8 === -5764607523034234880);
if ($t88) { break 2; }
break 3;
} while (false);
__storeI32($l5 + 1132, 0);
__storeI32($l5 + 1128, $l2);
__storeI64($l5 + 1144, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l5 + 1136, $l10);
do {
$t89 = __ltu64($l10, $l11);
if ($t89) { break 1; }
F308::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 1128) & 0xFFFFFFFF, 0, $l11, 0, 1589221211);
$t90 = __loadI64($l5 + 48);
$l11 = $t90;
__storeI64($l5 + 1584, $l11);
$t91 = __loadI64($l5 + 64);
$l8 = $t91;
__storeI64($l5 + 1600, $l8);
$t92 = __loadI64($l5 + 56);
$l10 = $t92;
__storeI64($l5 + 1592, $l10);
__storeI64($l5 + 1576, $l8);
__storeI64($l5 + 1560, $l11);
__storeI64($l5 + 1568, $l10);
do {
do {
$t93 = ($l8 > 0);
if ($t93) { break 1; }
$t94 = ($l8 !== -5764607523034234880);
if ($t94) { break 2; }
} while (false);
F179::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
do {
$t95 = ($l8 < 1);
if ($t95) { break 1; }
F61::run(($l5 + 1584) & 0xFFFFFFFF);
} while (false);
$t96 = __loadI64($l5 + 1624);
$t97 = ($t96 >= 1);
if ($t97) { break 4; }
break 5;
} while (false);
F41::run(794610605, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
$t98 = ($l15 < 1);
if ($t98) { break 2; }
} while (false);
F61::run(($l5 + 1608) & 0xFFFFFFFF);
} while (false);
F800::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 1560) & 0xFFFFFFFF);
$t99 = __loadI64($l5 + 40);
$l8 = $t99;
__storeI64($l5 + 1552, $l8);
$t100 = __loadI64($l5 + 32);
__storeI64($l5 + 1544, $t100);
$t101 = __loadI64($l5 + 24);
__storeI64($l5 + 1536, $t101);
do {
$t102 = __loadI64($l5 + 1576);
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F61::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 1456, 0);
__storeI64($l5 + 1448, 9);
__storeI32($l5 + 1444, 0);
__storeI32($l5 + 1440, 271703);
$l1 = 800;
do {
$t104 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1440) & 0xFFFFFFFF);
$t105 = $t104 & 1;
if ($t105) { break 1; }
__storeI64($l5 + 1432, 0);
__storeI64($l5 + 1424, 5);
__storeI32($l5 + 1420, 0);
__storeI32($l5 + 1416, 268706);
$t106 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1416) & 0xFFFFFFFF);
$t107 = $t106 & 1;
if ($t107) { break 1; }
__storeI64($l5 + 1408, 0);
__storeI64($l5 + 1400, 8);
__storeI32($l5 + 1396, 0);
__storeI32($l5 + 1392, 271685);
$l1 = 600;
$t108 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1392) & 0xFFFFFFFF);
$t109 = $t108 & 1;
if ($t109) { break 1; }
__storeI64($l5 + 1384, 0);
__storeI64($l5 + 1376, 8);
__storeI32($l5 + 1372, 0);
__storeI32($l5 + 1368, 271694);
$t110 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1368) & 0xFFFFFFFF);
$t111 = $t110 & 1;
if ($t111) { break 1; }
__storeI64($l5 + 1360, 0);
__storeI64($l5 + 1352, 4);
__storeI32($l5 + 1348, 0);
__storeI32($l5 + 1344, 271708);
do {
$t112 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1344) & 0xFFFFFFFF);
$t113 = (($t112 & 1) === 0);
if ($t113) { break 1; }
$l1 = 700;
break 2;
} while (false);
__storeI64($l5 + 1336, 0);
__storeI64($l5 + 1328, 6);
__storeI32($l5 + 1324, 0);
__storeI32($l5 + 1320, 267728);
do {
$t114 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF);
$t115 = (($t114 & 1) === 0);
if ($t115) { break 1; }
$l1 = 500;
break 2;
} while (false);
__storeI64($l5 + 1312, 0);
__storeI64($l5 + 1304, 5);
__storeI32($l5 + 1296, 264600);
__storeI32($l5 + 1300, 0);
$t116 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1296) & 0xFFFFFFFF);
$l1 = ($t116 & 1) ? 300 : (((((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l14) === 0)) ? 0 : 400);
} while (false);
__storeI64($l5 + 1288, 0);
__storeI64($l5 + 1280, 6);
__storeI32($l5 + 1276, 0);
__storeI32($l5 + 1272, 272252);
do {
do {
$t117 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1272) & 0xFFFFFFFF);
$t118 = (($t117 & 1) === 0);
if ($t118) { break 1; }
$l2 = 1;
$t119 = ($l8 < 1);
if ($t119) { break 2; }
F61::run(($l5 + 1536) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l5 + 1264, 0);
__storeI64($l5 + 1256, 7);
__storeI32($l5 + 1252, 0);
__storeI32($l5 + 1248, 269907);
$t120 = F1893::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1248) & 0xFFFFFFFF);
$l2 = $t120;
do {
$t121 = ($l8 < 1);
if ($t121) { break 1; }
F61::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 & 1) ? 2 : 0;
} while (false);
__storeI328($l5 + 490, $l2);
__storeI3216($l5 + 488, $l1);
__storeI64($l5 + 456, $l12);
__storeI64($l5 + 448, $l14);
__storeI32($l5 + 444, $l13);
__storeI32($l5 + 440, $l4);
$t122 = __loadI64($l5 + 320);
__storeI64($l5 + 464, $t122);
$t123 = __loadI64($l5 + 328);
__storeI64($l5 + 472, $t123);
$t124 = __loadI64($l5 + 336);
__storeI64($l5 + 480, $t124);
do {
$t125 = __loadI64($l5 + 400);
$t126 = ($t125 < 1);
if ($t126) { break 1; }
F61::run(($l5 + 384) & 0xFFFFFFFF);
} while (false);
F520::run(($l5 + 408) & 0xFFFFFFFF, $l9);
F90::run(($l5 + 408) & 0xFFFFFFFF, $l3, $l9);
$t127 = __loadI64($l5 + 424);
__storeI64($l5 + 360, $t127);
$t128 = __loadI32($l5 + 408);
$l4 = $t128;
__storeI32($l5 + 344, $l4);
$t129 = __loadI64($l5 + 456);
$l11 = $t129;
__storeI64($l5 + 336, $l11);
$t130 = __loadI64($l5 + 440);
__storeI64($l5 + 320, $t130);
$t131 = __loadI64($l5 + 448);
__storeI64($l5 + 328, $t131);
$t132 = __loadI64($l5 + 432);
$l10 = $t132;
$t133 = __loadI64($l5 + 416);
$l8 = $t133;
__storeI64($l5 + 352, ($l4) ? ((__ltu64($l10, $l8)) ? $l10 : $l8) : $l8);
do {
do {
$t134 = ($l11 > 0);
if ($t134) { break 1; }
$t135 = ($l11 !== -5764607523034234880);
if ($t135) { break 2; }
} while (false);
F179::run(($l5 + 320) & 0xFFFFFFFF);
} while (false);
F1894::run(($l5 + 440) & 0xFFFFFFFF);
__storeI328($l5 + 378, $l2);
__storeI3216($l5 + 376, $l1);
__storeI64($l5 + 368, 4636737291354636288);
$t136 = __loadI32($l5 + 592);
$l1 = $t136;
do {
$t137 = __loadI64($l5 + 600);
$l8 = $t137;
$t138 = __loadI64($l5 + 608);
$l11 = $t138;
$t139 = __ltu64($l8, $l11);
if ($t139) { break 1; }
F180::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l8, $l11, 64, 3059934467);
__storeI64($l5 + 592, 0);
$t140 = __loadI32($l5 + 8);
$l1 = $t140;
__storeI32($l5 + 592, $l1);
$t141 = __loadI64($l5 + 16);
__storeI64($l5 + 608, $t141);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (((($l8 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l5 + 320) & 0xFFFFFFFF, 64);
__storeI64($l5 + 600, __add64($l8, 1));
F293::run($l0, ($l5 + 496) & 0xFFFFFFFF);
$l1 = 0;
} while (false);
do {
$t142 = __loadI32(0 + 437384);
$t143 = ($t142 === 0);
if ($t143) { break 1; }
do {
do {
$t144 = __loadI32(0 + 435712);
$t145 = $t144;
if ($t145) { break 1; }
__storeI64(0 + 435720, $l7);
break 2;
} while (false);
F49::run($l7);
} while (false);
$t146 = $l6;
if ($t146) { break 1; }
F50::run();
} while (false);
$t147 = __loadI32($l5 + 224);
F52::run($t147);
do {
$t148 = __loadI64(0 + 437088);
$t149 = __loadI64($l5 + 216);
$l8 = $t149;
$t150 = ($t148 === $l8);
if ($t150) { break 1; }
__storeI64(0 + 437088, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1680) & 0xFFFFFFFF;
return $l1;
}
}
