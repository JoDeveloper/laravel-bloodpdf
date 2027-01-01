<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2444 {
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
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 1488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32(0 + 1298376);
$l6 = $t0;
$t1 = __loadI64(0 + 1296784);
$l7 = $t1;
F57::run(($l5 + 208) & 0xFFFFFFFF, (int)(($l6 === 0)), $l7);
$t2 = __loadI64(0 + 1298144);
$l8 = $t2;
__storeI64($l5 + 200, $l8);
do {
$t3 = ($l8 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298144, 0);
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
F176::run(($l5 + 784) & 0xFFFFFFFF, $l0);
do {
$t12 = __loadI328U($l5 + 784);
$t13 = $t12;
if ($t13) { break 1; }
$l2 = 4294967295;
break 9;
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 472) & 0xFFFFFFFF, ($l5 + 792) & 0xFFFFFFFF, 312);
F641::run(($l5 + 176) & 0xFFFFFFFF, $l1, $l8);
$t14 = __loadI32($l5 + 180);
__storeI32($l5 + 372, $t14);
$t15 = __loadI32($l5 + 176);
$l1 = $t15;
__storeI32($l5 + 368, $l1);
$t16 = __loadI64($l5 + 192);
$l8 = $t16;
__storeI64($l5 + 384, $l8);
$t17 = __loadI64($l5 + 184);
$l10 = $t17;
__storeI64($l5 + 376, $l10);
$t18 = __loadI64($l5 + 368);
__storeI64($l5 + 1200, $t18);
__storeI64($l5 + 1208, $l10);
__storeI64($l5 + 1216, $l8);
do {
do {
$t19 = ($l8 > 0);
if ($t19) { break 1; }
$t20 = ($l8 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F73::run(($l5 + 1200) & 0xFFFFFFFF);
$t21 = __loadI32($l5 + 368);
$l1 = $t21;
$t22 = __loadI64($l5 + 384);
$l8 = $t22;
$t23 = __loadI64($l5 + 376);
$l10 = $t23;
} while (false);
$l11 = ($l5 + 328) & 0xFFFFFFFF;
$t24 = __loadI64($l5 + 1216);
__storeI64($l5 + 1480, $t24);
$t25 = __loadI64($l5 + 1208);
__storeI64($l5 + 1472, $t25);
$t26 = __loadI64($l5 + 1200);
__storeI64($l5 + 1464, $t26);
$l2 = (int)(($l8 < -6917529027641081856));
$l10 = ($l2) ? ((__shru64($l8, 56)) & 31) : $l10;
$l1 = ($l2) ? (($l5 + 368) & 0xFFFFFFFF) : $l1;
$l12 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = 1097374;
$l13 = 0;
do {
$t27 = ($l10 !== $l8);
if ($t27) { break 1; }
$l14 = 0;
break 3;
} while (false);
do {
$t28 = __loadI328U($l1);
$t29 = ($t28 === 61);
if ($t29) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 2;
} while (false);
break;
}
$l14 = 0;
$t30 = ($l8 < 1);
if ($t30) { break 1; }
F531::run(($l5 + 152) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF, 0, $l8, 1, 1589221211);
$t31 = __loadI64($l5 + 168);
__storeI64($l5 + 1264, $t31);
$t32 = __loadI64($l5 + 160);
__storeI64($l5 + 1256, $t32);
$t33 = __loadI64($l5 + 152);
__storeI64($l5 + 1248, $t33);
F65::run(($l5 + 128) & 0xFFFFFFFF, ($l5 + 1248) & 0xFFFFFFFF);
$t34 = __loadI64($l5 + 128);
$l15 = $t34;
__storeI64($l5 + 1440, $l15);
$t35 = __loadI64($l5 + 144);
$l16 = $t35;
__storeI64($l5 + 1456, $l16);
$t36 = __loadI64($l5 + 136);
$l14 = $t36;
__storeI64($l5 + 1448, $l14);
__storeI64($l5 + 1192, $l16);
__storeI64($l5 + 1176, $l15);
__storeI64($l5 + 1184, $l14);
do {
do {
$t37 = ($l16 > 0);
if ($t37) { break 1; }
$t38 = ($l16 !== -5764607523034234880);
if ($t38) { break 2; }
} while (false);
F73::run(($l5 + 1176) & 0xFFFFFFFF);
} while (false);
do {
$t39 = ($l16 < 1);
if ($t39) { break 1; }
F64::run(($l5 + 1440) & 0xFFFFFFFF);
} while (false);
$t40 = __loadI64($l5 + 1192);
$l14 = $t40;
$t41 = __loadI64($l5 + 1184);
$l12 = $t41;
$t42 = __loadI32($l5 + 1180);
$l13 = $t42;
$t43 = __loadI32($l5 + 1176);
$l4 = $t43;
F531::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF, __add64($l8, 1), $l10, 1, 1589221211);
$t44 = __loadI64($l5 + 120);
__storeI64($l5 + 1240, $t44);
$t45 = __loadI64($l5 + 112);
__storeI64($l5 + 1232, $t45);
$t46 = __loadI64($l5 + 104);
__storeI64($l5 + 1224, $t46);
F65::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 1224) & 0xFFFFFFFF);
$t47 = __loadI64($l5 + 80);
$l10 = $t47;
__storeI64($l5 + 1416, $l10);
$t48 = __loadI64($l5 + 96);
$l8 = $t48;
__storeI64($l5 + 1432, $l8);
$t49 = __loadI64($l5 + 88);
$l16 = $t49;
__storeI64($l5 + 1424, $l16);
__storeI64($l5 + 1168, $l8);
__storeI64($l5 + 1152, $l10);
__storeI64($l5 + 1160, $l16);
do {
do {
$t50 = ($l8 > 0);
if ($t50) { break 1; }
$t51 = ($l8 !== -5764607523034234880);
if ($t51) { break 2; }
} while (false);
F73::run(($l5 + 1152) & 0xFFFFFFFF);
} while (false);
do {
$t52 = ($l8 < 1);
if ($t52) { break 1; }
F64::run(($l5 + 1416) & 0xFFFFFFFF);
} while (false);
do {
$t53 = __loadI64($l5 + 1480);
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l5 + 1464) & 0xFFFFFFFF);
} while (false);
$t55 = __loadI64($l5 + 1168);
__storeI64($l5 + 1480, $t55);
$t56 = __loadI64($l5 + 1160);
__storeI64($l5 + 1472, $t56);
$t57 = __loadI64($l5 + 1152);
__storeI64($l5 + 1464, $t57);
} while (false);
$t58 = __loadI64($l5 + 1480);
$l15 = $t58;
$t59 = __loadI64($l5 + 1472);
$l1 = (int)(($l15 < -6917529027641081856));
$l16 = ($l1) ? ((__shru64($l15, 56)) & 31) : $t59;
$l10 = -1;
$l8 = 0;
$t60 = __loadI32($l5 + 1464);
$l17 = ($l1) ? (($l5 + 1464) & 0xFFFFFFFF) : $t60;
$l1 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l16 === $l8);
if ($t61) { break 2; }
$t62 = __loadI328U($l1);
$l2 = $t62;
$l10 = (($l2 === 92)) ? $l8 : ((($l2 === 47)) ? $l8 : $l10);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t63 = ($l10 > -1);
if ($t63) { break 5; }
$t64 = __loadI64($l5 + 1480);
$l8 = $t64;
__storeI64($l5 + 1288, $l8);
$t65 = __loadI64($l5 + 1472);
__storeI64($l5 + 1280, $t65);
$t66 = __loadI64($l5 + 1464);
__storeI64($l5 + 1272, $t66);
$t67 = ($l8 > 0);
if ($t67) { break 6; }
$t68 = ($l8 === -5764607523034234880);
if ($t68) { break 6; }
break 7;
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l5 + 1132, 0);
__storeI32($l5 + 1128, $l17);
__storeI64($l5 + 1144, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l5 + 1136, $l16);
do {
$t69 = !__ltu64($l10, $l16);
if ($t69) { break 1; }
F531::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 1128) & 0xFFFFFFFF, __add64($l10, 1), $l16, 0, 1589221211);
$t70 = __loadI64($l5 + 56);
$l10 = $t70;
__storeI64($l5 + 1392, $l10);
$t71 = __loadI64($l5 + 72);
$l8 = $t71;
__storeI64($l5 + 1408, $l8);
$t72 = __loadI64($l5 + 64);
$l16 = $t72;
__storeI64($l5 + 1400, $l16);
__storeI64($l5 + 1288, $l8);
__storeI64($l5 + 1272, $l10);
__storeI64($l5 + 1280, $l16);
do {
do {
$t73 = ($l8 > 0);
if ($t73) { break 1; }
$t74 = ($l8 !== -5764607523034234880);
if ($t74) { break 2; }
} while (false);
F73::run(($l5 + 1272) & 0xFFFFFFFF);
} while (false);
$t75 = ($l8 < 1);
if ($t75) { break 3; }
F64::run(($l5 + 1392) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(794610605, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l5 + 1272) & 0xFFFFFFFF);
} while (false);
$t76 = __loadI64($l5 + 1288);
$l15 = $t76;
__storeI64($l5 + 1384, $l15);
$t77 = __loadI64($l5 + 1280);
$l8 = $t77;
__storeI64($l5 + 1376, $l8);
$t78 = __loadI64($l5 + 1272);
$l18 = $t78;
__storeI64($l5 + 1368, $l18);
$l1 = (int)(($l15 < -6917529027641081856));
$l16 = ($l1) ? ((__shru64($l15, 56)) & 31) : $l8;
$l10 = -1;
$l8 = 0;
$l2 = ($l1) ? (($l5 + 1368) & 0xFFFFFFFF) : (($l18 & 0xFFFFFFFF));
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l16 === $l8);
if ($t79) { break 2; }
$t80 = __loadI328U($l1);
$l10 = (($t80 === 46)) ? $l8 : $l10;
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
$t81 = ($l10 > 0);
if ($t81) { break 1; }
$t82 = __loadI64($l5 + 1288);
$l8 = $t82;
__storeI64($l5 + 1336, $l8);
$t83 = __loadI64($l5 + 1280);
__storeI64($l5 + 1328, $t83);
$t84 = __loadI64($l5 + 1272);
__storeI64($l5 + 1320, $t84);
$t85 = ($l8 > 0);
if ($t85) { break 2; }
$t86 = ($l8 === -5764607523034234880);
if ($t86) { break 2; }
break 3;
} while (false);
__storeI32($l5 + 1108, 0);
__storeI32($l5 + 1104, $l2);
__storeI64($l5 + 1120, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l5 + 1112, $l16);
do {
$t87 = __ltu64($l16, $l10);
if ($t87) { break 1; }
F531::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 1104) & 0xFFFFFFFF, 0, $l10, 0, 1589221211);
$t88 = __loadI64($l5 + 32);
$l10 = $t88;
__storeI64($l5 + 1344, $l10);
$t89 = __loadI64($l5 + 48);
$l8 = $t89;
__storeI64($l5 + 1360, $l8);
$t90 = __loadI64($l5 + 40);
$l16 = $t90;
__storeI64($l5 + 1352, $l16);
__storeI64($l5 + 1336, $l8);
__storeI64($l5 + 1320, $l10);
__storeI64($l5 + 1328, $l16);
do {
do {
$t91 = ($l8 > 0);
if ($t91) { break 1; }
$t92 = ($l8 !== -5764607523034234880);
if ($t92) { break 2; }
} while (false);
F73::run(($l5 + 1320) & 0xFFFFFFFF);
} while (false);
do {
$t93 = ($l8 < 1);
if ($t93) { break 1; }
F64::run(($l5 + 1344) & 0xFFFFFFFF);
} while (false);
$t94 = __loadI64($l5 + 1384);
$t95 = ($t94 >= 1);
if ($t95) { break 4; }
break 5;
} while (false);
F48::run(794610605, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l5 + 1320) & 0xFFFFFFFF);
} while (false);
$t96 = ($l15 < 1);
if ($t96) { break 2; }
} while (false);
F64::run(($l5 + 1368) & 0xFFFFFFFF);
} while (false);
F642::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF);
$t97 = __loadI64($l5 + 24);
$l8 = $t97;
__storeI64($l5 + 1312, $l8);
$t98 = __loadI64($l5 + 16);
__storeI64($l5 + 1304, $t98);
$t99 = __loadI64($l5 + 8);
__storeI64($l5 + 1296, $t99);
do {
$t100 = __loadI64($l5 + 1336);
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F64::run(($l5 + 1320) & 0xFFFFFFFF);
} while (false);
$l1 = 800;
do {
$t102 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1238864);
$t103 = $t102 & 1;
if ($t103) { break 1; }
$t104 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1238936);
$t105 = $t104 & 1;
if ($t105) { break 1; }
$l1 = 600;
$t106 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1239104);
$t107 = $t106 & 1;
if ($t107) { break 1; }
$t108 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1239080);
$t109 = $t108 & 1;
if ($t109) { break 1; }
do {
$t110 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1239008);
$t111 = (($t110 & 1) === 0);
if ($t111) { break 1; }
$l1 = 700;
break 2;
} while (false);
do {
$t112 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1238888);
$t113 = (($t112 & 1) === 0);
if ($t113) { break 1; }
$l1 = 500;
break 2;
} while (false);
$t114 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1238840);
$l1 = ($t114 & 1) ? 300 : (((((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l12) === 0)) ? 0 : 400);
} while (false);
do {
do {
$t115 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1238984);
$t116 = (($t115 & 1) === 0);
if ($t116) { break 1; }
$l2 = 1;
$t117 = ($l8 < 1);
if ($t117) { break 2; }
F64::run(($l5 + 1296) & 0xFFFFFFFF);
break 2;
} while (false);
$t118 = F2445::run(($l5 + 1296) & 0xFFFFFFFF, 1238960);
$l2 = $t118;
do {
$t119 = ($l8 < 1);
if ($t119) { break 1; }
F64::run(($l5 + 1296) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 & 1) ? 2 : 0;
} while (false);
__storeI328($l5 + 466, $l2);
__storeI3216($l5 + 464, $l1);
__storeI64($l5 + 432, $l14);
__storeI64($l5 + 424, $l12);
__storeI32($l5 + 420, $l13);
__storeI32($l5 + 416, $l4);
$t120 = __loadI64($l5 + 1464);
__storeI64($l5 + 440, $t120);
$t121 = __loadI64($l5 + 1472);
__storeI64($l5 + 448, $t121);
$t122 = __loadI64($l5 + 1480);
__storeI64($l5 + 456, $t122);
do {
$t123 = __loadI64($l5 + 384);
$t124 = ($t123 < 1);
if ($t124) { break 1; }
F64::run(($l5 + 368) & 0xFFFFFFFF);
} while (false);
F97::run(($l5 + 392) & 0xFFFFFFFF, $l9);
F214::run(($l5 + 392) & 0xFFFFFFFF, $l3, $l9);
$t125 = __loadI64($l5 + 408);
__storeI64($l11 + 16, $t125);
$t126 = __loadI64($l5 + 400);
__storeI64($l11 + 8, $t126);
$t127 = __loadI64($l5 + 392);
__storeI64($l11, $t127);
$t128 = __loadI64($l5 + 432);
$l8 = $t128;
__storeI64($l5 + 320, $l8);
$t129 = __loadI64($l5 + 416);
__storeI64($l5 + 304, $t129);
$t130 = __loadI64($l5 + 424);
__storeI64($l5 + 312, $t130);
do {
do {
$t131 = ($l8 > 0);
if ($t131) { break 1; }
$t132 = ($l8 !== -5764607523034234880);
if ($t132) { break 2; }
} while (false);
F73::run(($l5 + 304) & 0xFFFFFFFF);
} while (false);
F2446::run(($l5 + 416) & 0xFFFFFFFF);
__storeI328($l5 + 364, $l2);
$l2 = 0;
__storeI3216($l5 + 362, 0);
__storeI3216($l5 + 360, $l1);
__storeI64($l5 + 352, 4636737291354636288);
$t133 = F68::run(($l5 + 568) & 0xFFFFFFFF, 64, 3059934467);
__copy($__bloodpdfEngineM, $t133, ($l5 + 304) & 0xFFFFFFFF, 64);
F181::run($l0, ($l5 + 472) & 0xFFFFFFFF);
} while (false);
do {
$t134 = __loadI32(0 + 1298376);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
do {
do {
$t136 = __loadI32(0 + 1296776);
$t137 = $t136;
if ($t137) { break 1; }
__storeI64(0 + 1296784, $l7);
break 2;
} while (false);
F55::run($l7);
} while (false);
$t138 = $l6;
if ($t138) { break 1; }
F56::run();
} while (false);
F58::run(($l5 + 208) & 0xFFFFFFFF);
do {
$t139 = __loadI64(0 + 1298144);
$t140 = __loadI64($l5 + 200);
$l8 = $t140;
$t141 = ($t139 === $l8);
if ($t141) { break 1; }
__storeI64(0 + 1298144, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1488) & 0xFFFFFFFF;
return $l2;
}
}
