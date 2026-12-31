<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F327 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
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
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l8 = ($__bloodpdfEngineG0 - 1520) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
__storeI64($l8 + 1320, 0);
__storeI64($l8 + 1312, 9);
__storeI32($l8 + 1308, 0);
__storeI32($l8 + 1304, 303658);
F89::run($l0, ($l8 + 1304) & 0xFFFFFFFF);
__storeI64($l8 + 1296, 0);
__storeI32($l8 + 1284, 0);
__storeI32($l8 + 1280, 273465);
$t1 = __loadF64($l1 + 8);
$l9 = $t1;
__storeI64($l8 + 1288, 1);
$t2 = __loadF64($l1);
$l10 = $t2;
F89::run($l0, ($l8 + 1280) & 0xFFFFFFFF);
F303::run(($l8 + 432) & 0xFFFFFFFF, $l10);
$t3 = __loadI64($l8 + 448);
$l11 = $t3;
__storeI64($l8 + 1272, $l11);
$t4 = __loadI64($l8 + 440);
__storeI64($l8 + 1264, $t4);
$t5 = __loadI64($l8 + 432);
__storeI64($l8 + 1256, $t5);
F89::run($l0, ($l8 + 1256) & 0xFFFFFFFF);
do {
$t6 = ($l11 < 1);
if ($t6) { break 1; }
F61::run(($l8 + 1256) & 0xFFFFFFFF);
} while (false);
F88::run($l0, 32);
F303::run(($l8 + 408) & 0xFFFFFFFF, $l9);
$t7 = __loadI64($l8 + 424);
$l11 = $t7;
__storeI64($l8 + 1248, $l11);
$t8 = __loadI64($l8 + 416);
__storeI64($l8 + 1240, $t8);
$t9 = __loadI64($l8 + 408);
__storeI64($l8 + 1232, $t9);
F89::run($l0, ($l8 + 1232) & 0xFFFFFFFF);
do {
$t10 = ($l11 < 1);
if ($t10) { break 1; }
F61::run(($l8 + 1232) & 0xFFFFFFFF);
} while (false);
$l12 = (int)(($l7 > (0.0)));
$l13 = $l12 & ((int)(__ltu64(2, $l2)));
$l14 = __sub64(0, $l2);
$l10 = $l7 * (0.5);
$l15 = $l3 & $l12;
$l12 = (($l8 + 1352) & 0xFFFFFFFF) | 4;
$l16 = (($l8 + 1400) & 0xFFFFFFFF);
$l17 = (($l8 + 1424) & 0xFFFFFFFF);
$l18 = (($l8 + 1448) & 0xFFFFFFFF);
$l19 = (($l8 + 1472) & 0xFFFFFFFF);
$l20 = (($l8 + 1496) & 0xFFFFFFFF);
$l21 = $l3 & 1;
$l22 = $l1;
$l11 = 2;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l23 = __add64($l11, -1);
$t11 = __ltu64($l23, $l2);
if ($t11) { break 1; }
$t12 = ((int)(((__add64($l14, $l11)) === 1))) & $l15;
if ($t12) { break 1; }
do {
$t13 = (($l3 & 1) === 0);
if ($t13) { break 1; }
__storeI64($l8 + 1056, 0);
__storeI64($l8 + 1048, 2);
__storeI32($l8 + 1044, 0);
__storeI32($l8 + 1040, 273386);
F89::run($l0, ($l8 + 1040) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI328U($l6);
$t15 = $t14;
if ($t15) { break 3; }
$l24 = 4;
$l12 = 270540;
$l22 = 0;
$l11 = 0;
break 4;
} while (false);
$l25 = ($l1 + (((((__remu64($l23, $l2)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = __loadF64($l25 + 8);
$l7 = $t16;
$t17 = __loadF64($l25);
$l9 = $t17;
do {
do {
$t18 = $l13;
if ($t18) { break 1; }
__storeI64($l8 + 1128, 0);
__storeI64($l8 + 1120, 2);
__storeI32($l8 + 1116, 0);
__storeI32($l8 + 1112, 273509);
F89::run($l0, ($l8 + 1112) & 0xFFFFFFFF);
break 2;
} while (false);
$t19 = !__ltu64((__add64($l11, -2)), $l2);
if ($t19) { break 6; }
$t20 = __loadF64((($l22 + 8) & 0xFFFFFFFF));
$l26 = $t20;
$t21 = __loadF64($l22);
$l27 = $t21;
do {
do {
$t22 = $l21;
if ($t22) { break 1; }
$l25 = 0;
$t23 = ($l11 === 2);
if ($t23) { break 2; }
} while (false);
$l25 = ((__remu64((__add64((__add64($l2, $l11)), -3)), $l2)) & 0xFFFFFFFF);
} while (false);
$l25 = ($l1 + (($l25 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = __loadF64($l25 + 8);
$l28 = $t24;
$t25 = __loadF64($l25);
$l29 = $t25;
do {
do {
$t26 = $l21;
if ($t26) { break 1; }
$l24 = $l23;
$t27 = ($l2 === $l11);
if ($t27) { break 2; }
} while (false);
$l24 = __remu64($l11, $l2);
} while (false);
__storeI64($l8 + 1392, 0);
__storeI64($l8 + 1384, 2);
__storeI32($l8 + 1380, 0);
__storeI32($l8 + 1376, 277768);
$l25 = ($l1 + (((($l24 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = __loadF64($l25 + 8);
$l30 = $t28;
$t29 = __loadF64($l25);
$l31 = $t29;
F303::run(($l8 + 240) & 0xFFFFFFFF, $l27 + ($l10 * ($l9 - $l29)));
$t30 = __loadI64($l8 + 256);
__storeI64($l8 + 1224, $t30);
$t31 = __loadI64($l8 + 248);
__storeI64($l8 + 1216, $t31);
$t32 = __loadI64($l8 + 240);
__storeI64($l8 + 1208, $t32);
F300::run(($l8 + 1208) & 0xFFFFFFFF, ($l8 + 1376) & 0xFFFFFFFF);
do {
$t33 = __loadI64($l8 + 1224);
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F61::run(($l8 + 1208) & 0xFFFFFFFF);
} while (false);
$t35 = __loadI64($l8 + 1384);
$l24 = $t35;
do {
do {
$t36 = __loadI64($l8 + 1392);
$l32 = $t36;
$t37 = ($l32 < 1);
if ($t37) { break 1; }
$t38 = !__ltu64($l24, $l32);
if ($t38) { break 1; }
$t39 = __loadI32($l8 + 1376);
__storeI328((($t39 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l24 = __add64($l24, 1);
break 2;
} while (false);
__storeI64($l8 + 1512, $l32);
__storeI64($l8 + 1504, $l24);
$t40 = __loadI64($l8 + 1376);
__storeI64($l8 + 1496, $t40);
F301::run(($l8 + 216) & 0xFFFFFFFF, $l20, 306681, 1, 2570252327);
$t41 = __loadI64($l8 + 232);
__storeI64($l8 + 1392, $t41);
$t42 = __loadI64($l8 + 216);
__storeI64($l8 + 1376, $t42);
$t43 = __loadI64($l8 + 224);
$l24 = $t43;
} while (false);
__storeI64($l8 + 1384, $l24);
F303::run(($l8 + 192) & 0xFFFFFFFF, $l26 + ($l10 * ($l7 - $l28)));
$t44 = __loadI64($l8 + 208);
__storeI64($l8 + 1200, $t44);
$t45 = __loadI64($l8 + 200);
__storeI64($l8 + 1192, $t45);
$t46 = __loadI64($l8 + 192);
__storeI64($l8 + 1184, $t46);
F300::run(($l8 + 1184) & 0xFFFFFFFF, ($l8 + 1376) & 0xFFFFFFFF);
do {
$t47 = __loadI64($l8 + 1200);
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F61::run(($l8 + 1184) & 0xFFFFFFFF);
} while (false);
$t49 = __loadI64($l8 + 1384);
$l24 = $t49;
do {
do {
$t50 = __loadI64($l8 + 1392);
$l32 = $t50;
$t51 = ($l32 < 1);
if ($t51) { break 1; }
$t52 = !__ltu64($l24, $l32);
if ($t52) { break 1; }
$t53 = __loadI32($l8 + 1376);
__storeI328((($t53 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l24 = __add64($l24, 1);
break 2;
} while (false);
__storeI64($l8 + 1488, $l32);
__storeI64($l8 + 1480, $l24);
$t54 = __loadI64($l8 + 1376);
__storeI64($l8 + 1472, $t54);
F301::run(($l8 + 168) & 0xFFFFFFFF, $l19, 306681, 1, 2570252327);
$t55 = __loadI64($l8 + 184);
__storeI64($l8 + 1392, $t55);
$t56 = __loadI64($l8 + 168);
__storeI64($l8 + 1376, $t56);
$t57 = __loadI64($l8 + 176);
$l24 = $t57;
} while (false);
__storeI64($l8 + 1384, $l24);
F303::run(($l8 + 144) & 0xFFFFFFFF, $l9 - ($l10 * ($l31 - $l27)));
$t58 = __loadI64($l8 + 160);
__storeI64($l8 + 1176, $t58);
$t59 = __loadI64($l8 + 152);
__storeI64($l8 + 1168, $t59);
$t60 = __loadI64($l8 + 144);
__storeI64($l8 + 1160, $t60);
F300::run(($l8 + 1160) & 0xFFFFFFFF, ($l8 + 1376) & 0xFFFFFFFF);
do {
$t61 = __loadI64($l8 + 1176);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F61::run(($l8 + 1160) & 0xFFFFFFFF);
} while (false);
$t63 = __loadI64($l8 + 1384);
$l24 = $t63;
do {
do {
$t64 = __loadI64($l8 + 1392);
$l32 = $t64;
$t65 = ($l32 < 1);
if ($t65) { break 1; }
$t66 = !__ltu64($l24, $l32);
if ($t66) { break 1; }
$t67 = __loadI32($l8 + 1376);
__storeI328((($t67 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l24 = __add64($l24, 1);
break 2;
} while (false);
__storeI64($l8 + 1464, $l32);
__storeI64($l8 + 1456, $l24);
$t68 = __loadI64($l8 + 1376);
__storeI64($l8 + 1448, $t68);
F301::run(($l8 + 120) & 0xFFFFFFFF, $l18, 306681, 1, 2570252327);
$t69 = __loadI64($l8 + 136);
__storeI64($l8 + 1392, $t69);
$t70 = __loadI64($l8 + 120);
__storeI64($l8 + 1376, $t70);
$t71 = __loadI64($l8 + 128);
$l24 = $t71;
} while (false);
__storeI64($l8 + 1384, $l24);
F303::run(($l8 + 96) & 0xFFFFFFFF, $l7 - ($l10 * ($l30 - $l26)));
$t72 = __loadI64($l8 + 112);
__storeI64($l8 + 1152, $t72);
$t73 = __loadI64($l8 + 104);
__storeI64($l8 + 1144, $t73);
$t74 = __loadI64($l8 + 96);
__storeI64($l8 + 1136, $t74);
F300::run(($l8 + 1136) & 0xFFFFFFFF, ($l8 + 1376) & 0xFFFFFFFF);
do {
$t75 = __loadI64($l8 + 1152);
$t76 = ($t75 < 1);
if ($t76) { break 1; }
F61::run(($l8 + 1136) & 0xFFFFFFFF);
} while (false);
$t77 = __loadI64($l8 + 1384);
$l24 = $t77;
do {
do {
$t78 = __loadI64($l8 + 1392);
$l32 = $t78;
$t79 = ($l32 < 1);
if ($t79) { break 1; }
$t80 = !__ltu64($l24, $l32);
if ($t80) { break 1; }
$t81 = __loadI32($l8 + 1376);
__storeI328((($t81 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
__storeI64($l8 + 1384, __add64($l24, 1));
F89::run($l0, ($l8 + 1376) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 1440, $l32);
__storeI64($l8 + 1432, $l24);
$t82 = __loadI64($l8 + 1376);
__storeI64($l8 + 1424, $t82);
F301::run(($l8 + 72) & 0xFFFFFFFF, $l17, 306681, 1, 2570252327);
$t83 = __loadI64($l8 + 88);
$l24 = $t83;
__storeI64($l8 + 1392, $l24);
$t84 = __loadI64($l8 + 72);
__storeI64($l8 + 1376, $t84);
$t85 = __loadI64($l8 + 80);
__storeI64($l8 + 1384, $t85);
F89::run($l0, ($l8 + 1376) & 0xFFFFFFFF);
$t86 = ($l24 < 1);
if ($t86) { break 2; }
} while (false);
F61::run(($l8 + 1376) & 0xFFFFFFFF);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI32($l12 + 16, 0);
__storeI32($l8 + 1352, 309776);
F303::run(($l8 + 48) & 0xFFFFFFFF, $l9);
$t87 = __loadI64($l8 + 64);
__storeI64($l8 + 1104, $t87);
$t88 = __loadI64($l8 + 56);
__storeI64($l8 + 1096, $t88);
$t89 = __loadI64($l8 + 48);
__storeI64($l8 + 1088, $t89);
F300::run(($l8 + 1088) & 0xFFFFFFFF, ($l8 + 1352) & 0xFFFFFFFF);
do {
$t90 = __loadI64($l8 + 1104);
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F61::run(($l8 + 1088) & 0xFFFFFFFF);
} while (false);
$t92 = __loadI64($l8 + 1360);
$l24 = $t92;
do {
do {
$t93 = __loadI64($l8 + 1368);
$l32 = $t93;
$t94 = ($l32 < 1);
if ($t94) { break 1; }
$t95 = !__ltu64($l24, $l32);
if ($t95) { break 1; }
$t96 = __loadI32($l8 + 1352);
__storeI328((($t96 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l24 = __add64($l24, 1);
break 2;
} while (false);
__storeI64($l8 + 1416, $l32);
__storeI64($l8 + 1408, $l24);
$t97 = __loadI64($l8 + 1352);
__storeI64($l8 + 1400, $t97);
F301::run(($l8 + 24) & 0xFFFFFFFF, $l16, 306681, 1, 2570252327);
$t98 = __loadI64($l8 + 40);
__storeI64($l8 + 1368, $t98);
$t99 = __loadI64($l8 + 24);
__storeI64($l8 + 1352, $t99);
$t100 = __loadI64($l8 + 32);
$l24 = $t100;
} while (false);
__storeI64($l8 + 1360, $l24);
F303::run($l8, $l7);
$t101 = __loadI64($l8 + 16);
__storeI64($l8 + 1080, $t101);
$t102 = __loadI64($l8 + 8);
__storeI64($l8 + 1072, $t102);
$t103 = __loadI64($l8);
__storeI64($l8 + 1064, $t103);
F300::run(($l8 + 1064) & 0xFFFFFFFF, ($l8 + 1352) & 0xFFFFFFFF);
do {
$t104 = __loadI64($l8 + 1080);
$t105 = ($t104 < 1);
if ($t105) { break 1; }
F61::run(($l8 + 1064) & 0xFFFFFFFF);
} while (false);
F89::run($l0, ($l8 + 1352) & 0xFFFFFFFF);
do {
$t106 = __loadI64($l8 + 1368);
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F61::run(($l8 + 1352) & 0xFFFFFFFF);
} while (false);
$t108 = ($l23 === -1);
if ($t108) { break 6; }
$l22 = ($l22 + 16) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
__storeI64($l8 + 1032, 0);
__storeI64($l8 + 1024, 5);
__storeI32($l8 + 1020, 0);
__storeI32($l8 + 1016, 266142);
F297::run(($l8 + 960) & 0xFFFFFFFF, $l6, ($l8 + 1016) & 0xFFFFFFFF);
F298::run(($l8 + 384) & 0xFFFFFFFF, ($l8 + 960) & 0xFFFFFFFF, $l5);
$t109 = __loadI64($l8 + 400);
$l11 = $t109;
$t110 = __loadI64($l8 + 392);
$l24 = $t110;
$t111 = __loadI32($l8 + 388);
$l22 = $t111;
$t112 = __loadI32($l8 + 384);
$l12 = $t112;
$t113 = __loadI328U($l8 + 960);
$t114 = ($t113 < 2);
if ($t114) { break 1; }
F292::run(($l8 + 960) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 1344, $l11);
__storeI64($l8 + 1336, $l24);
__storeI32($l8 + 1332, $l22);
__storeI32($l8 + 1328, $l12);
__storeI64($l8 + 952, 0);
__storeI64($l8 + 944, 7);
__storeI32($l8 + 940, 0);
__storeI32($l8 + 936, 262917);
F297::run(($l8 + 880) & 0xFFFFFFFF, $l6, ($l8 + 936) & 0xFFFFFFFF);
$t115 = F302::run(($l8 + 880) & 0xFFFFFFFF, 0.22);
$l7 = $t115;
do {
$t116 = __loadI328U($l8 + 880);
$t117 = ($t116 < 2);
if ($t117) { break 1; }
F292::run(($l8 + 880) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 872, 0);
__storeI64($l8 + 864, 8);
__storeI32($l8 + 860, 0);
__storeI32($l8 + 856, 303352);
F89::run($l0, ($l8 + 856) & 0xFFFFFFFF);
F299::run(($l8 + 360) & 0xFFFFFFFF, ($l8 + 1328) & 0xFFFFFFFF);
$t118 = __loadI64($l8 + 376);
$l24 = $t118;
__storeI64($l8 + 848, $l24);
$t119 = __loadI64($l8 + 368);
__storeI64($l8 + 840, $t119);
$t120 = __loadI64($l8 + 360);
__storeI64($l8 + 832, $t120);
do {
$t121 = ($l11 < 1);
if ($t121) { break 1; }
F61::run(($l8 + 1328) & 0xFFFFFFFF);
} while (false);
F89::run($l0, ($l8 + 832) & 0xFFFFFFFF);
do {
$t122 = ($l24 < 1);
if ($t122) { break 1; }
F61::run(($l8 + 832) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 824, 0);
__storeI64($l8 + 816, 16);
__storeI32($l8 + 812, 0);
__storeI32($l8 + 808, 302923);
F89::run($l0, ($l8 + 808) & 0xFFFFFFFF);
F303::run(($l8 + 336) & 0xFFFFFFFF, $l7);
$t123 = __loadI64($l8 + 352);
$l11 = $t123;
__storeI64($l8 + 800, $l11);
$t124 = __loadI64($l8 + 344);
__storeI64($l8 + 792, $t124);
$t125 = __loadI64($l8 + 336);
__storeI64($l8 + 784, $t125);
F89::run($l0, ($l8 + 784) & 0xFFFFFFFF);
do {
$t126 = ($l11 < 1);
if ($t126) { break 1; }
F61::run(($l8 + 784) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 776, 0);
__storeI64($l8 + 768, 10);
__storeI32($l8 + 764, 0);
__storeI32($l8 + 760, 303537);
F89::run($l0, ($l8 + 760) & 0xFFFFFFFF);
__storeI64($l8 + 752, 0);
__storeI64($l8 + 744, 5);
__storeI32($l8 + 740, 0);
__storeI32($l8 + 736, 266142);
F297::run(($l8 + 680) & 0xFFFFFFFF, $l4, ($l8 + 736) & 0xFFFFFFFF);
F298::run(($l8 + 312) & 0xFFFFFFFF, ($l8 + 680) & 0xFFFFFFFF, $l5);
$t127 = __loadI64($l8 + 328);
$l11 = $t127;
__storeI64($l8 + 672, $l11);
$t128 = __loadI64($l8 + 320);
__storeI64($l8 + 664, $t128);
$t129 = __loadI64($l8 + 312);
__storeI64($l8 + 656, $t129);
do {
$t130 = __loadI328U($l8 + 680);
$t131 = ($t130 < 2);
if ($t131) { break 1; }
F292::run(($l8 + 680) & 0xFFFFFFFF);
} while (false);
F299::run(($l8 + 288) & 0xFFFFFFFF, ($l8 + 656) & 0xFFFFFFFF);
$t132 = __loadI64($l8 + 304);
$l24 = $t132;
__storeI64($l8 + 648, $l24);
$t133 = __loadI64($l8 + 296);
__storeI64($l8 + 640, $t133);
$t134 = __loadI64($l8 + 288);
__storeI64($l8 + 632, $t134);
do {
$t135 = ($l11 < 1);
if ($t135) { break 1; }
F61::run(($l8 + 656) & 0xFFFFFFFF);
} while (false);
F89::run($l0, ($l8 + 632) & 0xFFFFFFFF);
do {
$t136 = ($l24 < 1);
if ($t136) { break 1; }
F61::run(($l8 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 624, 0);
__storeI64($l8 + 616, 16);
__storeI32($l8 + 612, 0);
__storeI32($l8 + 608, 303361);
F89::run($l0, ($l8 + 608) & 0xFFFFFFFF);
__storeI64($l8 + 600, 0);
__storeI64($l8 + 592, 5);
__storeI32($l8 + 588, 0);
__storeI32($l8 + 584, 269094);
F297::run(($l8 + 528) & 0xFFFFFFFF, $l4, ($l8 + 584) & 0xFFFFFFFF);
$t137 = F302::run(($l8 + 528) & 0xFFFFFFFF, 2.0);
$l7 = $t137;
do {
$t138 = __loadI328U($l8 + 528);
$t139 = ($t138 < 2);
if ($t139) { break 1; }
F292::run(($l8 + 528) & 0xFFFFFFFF);
} while (false);
F303::run(($l8 + 264) & 0xFFFFFFFF, $l7);
$t140 = __loadI64($l8 + 280);
$l11 = $t140;
__storeI64($l8 + 520, $l11);
$t141 = __loadI64($l8 + 272);
__storeI64($l8 + 512, $t141);
$t142 = __loadI64($l8 + 264);
__storeI64($l8 + 504, $t142);
F89::run($l0, ($l8 + 504) & 0xFFFFFFFF);
do {
$t143 = ($l11 < 1);
if ($t143) { break 1; }
F61::run(($l8 + 504) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 496, 0);
__storeI64($l8 + 488, 1);
__storeI32($l8 + 484, 0);
__storeI32($l8 + 480, 303938);
F89::run($l0, ($l8 + 480) & 0xFFFFFFFF);
F333::run($l0, $l4);
__storeI64($l8 + 472, 0);
__storeI64($l8 + 464, 22);
__storeI32($l8 + 460, 0);
__storeI32($l8 + 456, 278536);
F89::run($l0, ($l8 + 456) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 1520) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1285126163, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1285126163, 193);
throw new \RuntimeException('wasm trap: unreachable');
}
}
