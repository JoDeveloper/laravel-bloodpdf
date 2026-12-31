<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1173 {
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l6 = ($__bloodpdfEngineG0 - 7072) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI328U($l2 + 2921);
$l7 = $t0;
$t1 = __loadI328U($l0 + 1208);
$l8 = ((int)(($l7 !== 0))) & ((int)(($t1 !== 0)));
$t2 = ($l8 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l2 + 2392);
$l9 = $t3;
__storeI64($l6 + 112, $l9);
$t4 = __loadI64($l2 + 2384);
__storeI64($l6 + 104, $t4);
$t5 = __loadI64($l2 + 2376);
__storeI64($l6 + 96, $t5);
$l5 = ($l4 & 255) ? $l5 : (0.0);
$l2 = (int)(($l7 === 2));
do {
do {
$t6 = ($l9 > 0);
if ($t6) { break 1; }
$t7 = ($l9 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F179::run(($l6 + 96) & 0xFFFFFFFF);
} while (false);
__storeI328($l6 + 140, $l2);
__storeF64($l6 + 128, $l5);
__storeF64($l6 + 120, $l3);
__storeI32($l6 + 136, $l1);
$t8 = __loadI32($l0 + 3024);
$l10 = $t8;
do {
$t9 = __loadI64($l0 + 3032);
$l9 = $t9;
$t10 = __loadI64($l0 + 3040);
$l11 = $t10;
$t11 = __ltu64($l9, $l11);
if ($t11) { break 1; }
F68::run(($l6 + 80) & 0xFFFFFFFF, $l10, $l9, $l11, 48, 403783513);
$t12 = __loadI32($l6 + 80);
$l10 = $t12;
$t13 = __loadI64($l6 + 88);
$l11 = $t13;
__storeI64($l0 + 3024, 0);
__storeI64($l0 + 3040, $l11);
__storeI32($l0 + 3024, $l10);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, ($l6 + 96) & 0xFFFFFFFF, 48);
$l12 = __add64($l9, 1);
__storeI64($l0 + 3032, $l12);
$t14 = __loadI328U($l0 + 1208);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadF64($l0 + 3192);
$l5 = $t16;
$t17 = __loadF64($l0 + 3200);
$l3 = $t17;
__copy($__bloodpdfEngineM, ($l6 + 816) & 0xFFFFFFFF, ($l0 + 1216) & 0xFFFFFFFF, 120);
F472::run(($l6 + 816) & 0xFFFFFFFF);
$t18 = __loadI64($l6 + 928);
$l13 = $t18;
$t19 = __loadI64($l6 + 920);
$l14 = $t19;
$t20 = __loadI32($l6 + 912);
$l7 = $t20;
$t21 = __loadI64($l6 + 904);
$l9 = $t21;
$t22 = __loadI64($l6 + 896);
$l11 = $t22;
$t23 = __loadI32($l6 + 888);
$l2 = $t23;
$t24 = __loadI64($l6 + 880);
$l15 = $t24;
$t25 = __loadI64($l6 + 872);
$l16 = $t25;
$t26 = __loadI32($l6 + 864);
$l4 = $t26;
$t27 = __loadI64($l6 + 856);
$l17 = $t27;
$t28 = __loadI64($l6 + 848);
$l18 = $t28;
$t29 = __loadI32($l6 + 840);
$l19 = $t29;
$t30 = __loadI64($l6 + 832);
$l20 = $t30;
$t31 = __loadI64($l6 + 824);
$l21 = $t31;
$t32 = __loadI32($l6 + 816);
$l22 = $t32;
F675::run(($l6 + 6584) & 0xFFFFFFFF, ($l6 + 816) & 0xFFFFFFFF);
F471::run($l22, $l21, $l20);
F501::run($l19, $l18, $l17);
F743::run($l4, $l16, $l15);
F69::run($l2, $l11, $l9);
$l23 = ($l0 + 1360) & 0xFFFFFFFF;
$t33 = __loadI328U($l6 + 7040);
$t34 = __loadI328U($l6 + 7041);
$t35 = __loadI328U($l6 + 7042);
$t36 = __loadI328U($l6 + 7043);
F1107::run(($l6 + 6344) & 0xFFFFFFFF, $l23, ($l6 + 6840) & 0xFFFFFFFF, $t33, $t34, $t35, $t36);
__fill($__bloodpdfEngineM, ($l6 + 6016) & 0xFFFFFFFF, 0, 328);
$l4 = ($l6 + 6144) & 0xFFFFFFFF;
$l11 = $l14;
$l2 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l11 === 0);
if ($t37) { break 2; }
$t38 = __loadI64($l2 + 16);
$l9 = $t38;
__storeI64($l6 + 808, $l9);
$t39 = __loadI64($l2 + 8);
__storeI64($l6 + 800, $t39);
$t40 = __loadI64($l2);
__storeI64($l6 + 792, $t40);
do {
do {
$t41 = ($l9 > 0);
if ($t41) { break 1; }
$t42 = ($l9 !== -5764607523034234880);
if ($t42) { break 2; }
} while (false);
F179::run(($l6 + 792) & 0xFFFFFFFF);
$t43 = __loadI64($l6 + 808);
$l9 = $t43;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 2480) & 0xFFFFFFFF, $l2, 80);
F686::run(($l6 + 2480) & 0xFFFFFFFF);
$t44 = __loadI32($l6 + 792);
$t45 = __loadI32($l6 + 796);
$t46 = __loadI64($l6 + 800);
F1174::run($l4, $t44, $t45, $t46, $l9, ($l6 + 2480) & 0xFFFFFFFF);
$l11 = __add64($l11, -1);
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1175::run($l7, $l14, $l13);
$l9 = 0;
$l7 = 0;
$l4 = 0;
$l2 = $l1;
$l11 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l2 === 4294967295);
if ($t47) { break 2; }
$t48 = __loadI64($l0 + 1512);
$t49 = !__ltu64($l2, $t48);
if ($t49) { break 2; }
do {
$t50 = __ltu64($l9, $l11);
if ($t50) { break 1; }
$t51 = ($l9 === -1);
if ($t51) { break 4; }
F68::run(($l6 + 64) & 0xFFFFFFFF, $l7, $l9, $l11, 4, 1377830443);
$t52 = __loadI32($l6 + 64);
$l7 = $t52;
$t53 = __loadI64($l6 + 72);
$l11 = $t53;
} while (false);
__storeI32((($l7 + $l4) & 0xFFFFFFFF), $l2);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
$t54 = __loadI32($l0 + 1504);
$t55 = __loadI32((($t54 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l2 = $t55;
continue 1;
}
} while (false);
__storeI64($l6 + 6000, 4624971637328130867);
__storeI64($l6 + 6008, 4622945017495814144);
__fill($__bloodpdfEngineM, ($l6 + 5872) & 0xFFFFFFFF, 0, 128);
__storeI64($l6 + 5864, 0);
__storeI64($l6 + 5856, 0);
__storeI64($l6 + 5848, 0);
$t56 = F720::run(64, 4, 1377830443);
$l2 = ($t56 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l2, 255, 256);
__storeI64($l6 + 5824, 0);
__storeI64($l6 + 5840, 64);
__storeI64($l6 + 5832, 64);
__storeI64($l6 + 5800, 0);
__storeI64($l6 + 5808, 0);
__storeI64($l6 + 5816, 0);
__storeI64($l6 + 5776, 0);
__storeI64($l6 + 5784, 0);
__storeI64($l6 + 5792, 0);
__storeI64($l6 + 5752, 0);
__storeI64($l6 + 5760, 0);
__storeI64($l6 + 5768, 0);
__storeI64($l6 + 5728, 0);
__storeI64($l6 + 5736, 0);
__storeI64($l6 + 5744, 0);
__storeI64($l6 + 5704, 0);
__storeI64($l6 + 5712, 0);
__storeI64($l6 + 5720, 0);
__storeI32($l6 + 5824, $l2);
__storeI64($l6 + 5696, 0);
__storeI64($l6 + 5688, 0);
__storeI64($l6 + 5680, 0);
__storeI64($l6 + 5672, 0);
__storeI64($l6 + 5664, 0);
__storeI64($l6 + 5656, 0);
__storeI64($l6 + 5648, 0);
__storeI64($l6 + 5640, 0);
__storeI64($l6 + 5632, 0);
__storeI64($l6 + 5624, 0);
__storeI64($l6 + 5616, 0);
__storeI64($l6 + 5608, 0);
__storeI64($l6 + 5600, 0);
__storeI64($l6 + 5592, 0);
__storeI64($l6 + 5584, 0);
__storeI64($l6 + 5560, 0);
__storeI64($l6 + 5568, 0);
__storeI64($l6 + 5576, 0);
__storeI64($l6 + 5552, 0);
__storeI64($l6 + 5544, 0);
__storeI64($l6 + 5536, 0);
__storeI64($l6 + 5528, 0);
__storeI64($l6 + 5520, 0);
__storeI64($l6 + 5512, 0);
__storeI64($l6 + 5504, 0);
__storeI64($l6 + 5496, 0);
__storeI64($l6 + 5488, 0);
__storeI64($l6 + 5480, 0);
__storeI64($l6 + 5472, 0);
__storeI64($l6 + 5464, 0);
__storeI64($l6 + 5456, 0);
__storeI64($l6 + 5448, 0);
__storeI64($l6 + 5440, 0);
__storeI64($l6 + 5432, 0);
__storeI64($l6 + 5424, 0);
__storeI64($l6 + 5416, 0);
$l9 = __sub64(0, $l9);
$l22 = ($l0 + 1336) & 0xFFFFFFFF;
$l4 = ((($l7 + $l4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t57 = __loadI3216U($l6 + 6572);
$l24 = $t57 & 65535;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t58 = ($l9 === 0);
if ($t58) { break 1; }
$t59 = __loadI64($l0 + 1512);
$t60 = __loadI32($l4);
$l2 = $t60;
$l14 = $l2;
$t61 = !__ltu64($l14, $t59);
if ($t61) { break 7; }
$t62 = __loadI32($l0 + 1504);
$l19 = ($t62 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t63 = __loadI328U($l19 + 26);
$t64 = ($t63 !== 1);
if ($t64) { break 4; }
$t65 = __loadI328U($l19 + 27);
$l25 = $t65;
$l26 = 0;
do {
$t66 = __loadI64($l0 + 1344);
$t67 = !__ltu64($l14, $t66);
if ($t67) { break 1; }
$t68 = __loadI32($l22);
$t69 = __loadI32((($t68 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t69;
} while (false);
$t70 = __loadI3216U($l19 + 24);
$l27 = $t70;
$t71 = __loadI32($l19);
$l19 = $t71;
F365::run(($l6 + 2480) & 0xFFFFFFFF, $l0, $l26);
$t72 = (($l25 & 1) === 0);
if ($t72) { break 2; }
F918::run(($l6 + 2480) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t73 = ($l11 === 0);
if ($t73) { break 1; }
F70::run($l7);
} while (false);
$t74 = __loadI64($l0 + 1512);
$l14 = $t74;
$t75 = __ltu64($l1, $l14);
if ($t75) { break 5; }
$t76 = __loadI32($l6 + 5416);
$t77 = __loadI64($l6 + 5424);
$t78 = __loadI64($l6 + 5432);
F1176::run($t76, $t77, $t78);
$t79 = __loadI32($l6 + 5440);
$t80 = __loadI64($l6 + 5448);
$t81 = __loadI64($l6 + 5456);
F1176::run($t79, $t80, $t81);
$t82 = __loadI32($l6 + 5464);
$t83 = __loadI64($l6 + 5472);
$t84 = __loadI64($l6 + 5480);
F1176::run($t82, $t83, $t84);
$t85 = __loadI32($l6 + 5488);
$t86 = __loadI64($l6 + 5496);
$t87 = __loadI64($l6 + 5504);
F1176::run($t85, $t86, $t87);
$t88 = __loadI32($l6 + 5512);
$t89 = __loadI64($l6 + 5520);
$t90 = __loadI64($l6 + 5528);
F1176::run($t88, $t89, $t90);
$t91 = __loadI32($l6 + 5536);
$t92 = __loadI64($l6 + 5544);
$t93 = __loadI64($l6 + 5552);
F1176::run($t91, $t92, $t93);
$t94 = __loadI32($l6 + 5560);
$t95 = __loadI64($l6 + 5568);
$t96 = __loadI64($l6 + 5576);
F1176::run($t94, $t95, $t96);
$t97 = __loadI32($l6 + 5584);
$t98 = __loadI64($l6 + 5592);
$t99 = __loadI64($l6 + 5600);
F1176::run($t97, $t98, $t99);
do {
$t100 = __loadI64($l6 + 5624);
$t101 = ($t100 === 0);
if ($t101) { break 1; }
$t102 = __loadI6432U($l6 + 5608);
F70::run($t102);
} while (false);
do {
$t103 = __loadI64($l6 + 5648);
$t104 = ($t103 === 0);
if ($t104) { break 1; }
$t105 = __loadI6432U($l6 + 5632);
F70::run($t105);
} while (false);
do {
$t106 = __loadI64($l6 + 5672);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$t108 = __loadI6432U($l6 + 5656);
F70::run($t108);
} while (false);
do {
$t109 = __loadI64($l6 + 5696);
$t110 = ($t109 === 0);
if ($t110) { break 1; }
$t111 = __loadI6432U($l6 + 5680);
F70::run($t111);
} while (false);
do {
$t112 = __loadI64($l6 + 5720);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI6432U($l6 + 5704);
F70::run($t114);
} while (false);
do {
$t115 = __loadI64($l6 + 5744);
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$t117 = __loadI6432U($l6 + 5728);
F70::run($t117);
} while (false);
do {
$t118 = __loadI64($l6 + 5768);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$t120 = __loadI6432U($l6 + 5752);
F70::run($t120);
} while (false);
do {
$t121 = __loadI64($l6 + 5792);
$t122 = ($t121 === 0);
if ($t122) { break 1; }
$t123 = __loadI6432U($l6 + 5776);
F70::run($t123);
} while (false);
$t124 = __loadI32($l6 + 5800);
$t125 = __loadI64($l6 + 5808);
$t126 = __loadI64($l6 + 5816);
F1177::run($t124, $t125, $t126);
do {
$t127 = __loadI64($l6 + 5840);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = __loadI6432U($l6 + 5824);
F70::run($t129);
} while (false);
$t130 = __loadI32($l6 + 5848);
$t131 = __loadI64($l6 + 5856);
$t132 = __loadI64($l6 + 5864);
F1178::run($t130, $t131, $t132);
F451::run(($l6 + 5872) & 0xFFFFFFFF);
F1179::run(($l6 + 6016) & 0xFFFFFFFF);
F539::run(($l6 + 6344) & 0xFFFFFFFF);
F474::run(($l6 + 6584) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t133 = (($l27 & 65535) !== $l24);
if ($t133) { break 1; }
$t134 = __loadF64($l6 + 5112);
$l28 = $t134;
__storeF64($l6 + 6008, $l28);
$t135 = __loadF64($l6 + 5120);
$l29 = $t135;
$t136 = __loadI328U($l6 + 5346);
$l26 = $t136;
F918::run(($l6 + 2480) & 0xFFFFFFFF);
__storeF64($l6 + 6000, ($l26) ? ($l28 * $l29) : $l29);
break 2;
} while (false);
F918::run(($l6 + 2480) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 480) & 0xFFFFFFFF, $l0, 312);
F1180::run(($l6 + 480) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 2168) & 0xFFFFFFFF, ($l6 + 480) & 0xFFFFFFFF, 312);
$t137 = __loadI64($l22 + 16);
__storeI64($l6 + 472, $t137);
$t138 = __loadI64($l22 + 8);
__storeI64($l6 + 464, $t138);
$t139 = __loadI64($l22);
__storeI64($l6 + 456, $t139);
F853::run(($l6 + 456) & 0xFFFFFFFF);
$t140 = __loadI64($l6 + 472);
__storeI64($l6 + 2160, $t140);
$t141 = __loadI64($l6 + 464);
__storeI64($l6 + 2152, $t141);
$t142 = __loadI64($l6 + 456);
__storeI64($l6 + 2144, $t142);
__fill($__bloodpdfEngineM, ($l6 + 2016) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 1888) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 1760) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 1632) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 1504) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 1376) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 1248) & 0xFFFFFFFF, 0, 128);
$t143 = F1181::run($l23, ($l6 + 6344) & 0xFFFFFFFF, ($l6 + 6584) & 0xFFFFFFFF, $l2, (($l19 === 4294967295)) ? $l2 : $l19, 4294967295, 437376, 0, ($l6 + 6008) & 0xFFFFFFFF, ($l6 + 6000) & 0xFFFFFFFF, $l5, $l3, ($l6 + 2168) & 0xFFFFFFFF, ($l6 + 2144) & 0xFFFFFFFF, ($l6 + 2016) & 0xFFFFFFFF, ($l6 + 1888) & 0xFFFFFFFF, ($l6 + 1760) & 0xFFFFFFFF, ($l6 + 1632) & 0xFFFFFFFF, ($l6 + 1504) & 0xFFFFFFFF, ($l6 + 1376) & 0xFFFFFFFF, ($l6 + 1248) & 0xFFFFFFFF, ($l6 + 6016) & 0xFFFFFFFF, ($l6 + 5872) & 0xFFFFFFFF, ($l6 + 5848) & 0xFFFFFFFF, ($l6 + 5824) & 0xFFFFFFFF, ($l6 + 5800) & 0xFFFFFFFF, ($l6 + 5776) & 0xFFFFFFFF, ($l6 + 5752) & 0xFFFFFFFF, ($l6 + 5728) & 0xFFFFFFFF, ($l6 + 5704) & 0xFFFFFFFF, ($l6 + 5680) & 0xFFFFFFFF, ($l6 + 5656) & 0xFFFFFFFF, ($l6 + 5632) & 0xFFFFFFFF, ($l6 + 5608) & 0xFFFFFFFF, ($l6 + 5584) & 0xFFFFFFFF, ($l6 + 5560) & 0xFFFFFFFF, ($l6 + 5536) & 0xFFFFFFFF, ($l6 + 5512) & 0xFFFFFFFF, ($l6 + 5488) & 0xFFFFFFFF, ($l6 + 5464) & 0xFFFFFFFF, ($l6 + 5440) & 0xFFFFFFFF, ($l6 + 5416) & 0xFFFFFFFF);
F447::run(0, 0, 0);
F451::run(($l6 + 1248) & 0xFFFFFFFF);
F451::run(($l6 + 1376) & 0xFFFFFFFF);
F451::run(($l6 + 1504) & 0xFFFFFFFF);
F451::run(($l6 + 1632) & 0xFFFFFFFF);
F451::run(($l6 + 1760) & 0xFFFFFFFF);
F451::run(($l6 + 1888) & 0xFFFFFFFF);
F451::run(($l6 + 2016) & 0xFFFFFFFF);
do {
$t144 = __loadI64($l6 + 2160);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
$t146 = __loadI6432U($l6 + 2144);
F70::run($t146);
} while (false);
F407::run(($l6 + 2168) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, 1);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t147 = __loadI32($l0 + 1504);
$l26 = $t147;
$l11 = 0;
$l27 = 0;
$l4 = 0;
$l2 = $l1;
$l7 = 4;
$l15 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t148 = __loadI32((((($l26 + (__mul32($l2, 28))) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
$l2 = $t148;
$t149 = ($l2 !== 4294967295);
if ($t149) { break 1; }
$l2 = ((($l27 + $l4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l25 = 0;
$l13 = 0;
$l4 = 12;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t150 = ($l11 === $l9);
if ($t150) { break 4; }
$t151 = __loadI32($l2);
$l19 = $t151;
do {
$t152 = __ltu64($l9, $l13);
if ($t152) { break 1; }
F68::run(($l6 + 32) & 0xFFFFFFFF, $l25, $l9, $l13, 16, 1377830443);
$t153 = __loadI32($l6 + 32);
$l25 = $t153;
$t154 = __loadI64($l6 + 40);
$l13 = $t154;
} while (false);
$l7 = ($l25 + $l4) & 0xFFFFFFFF;
__storeI64((($l7 + 4294967292) & 0xFFFFFFFF), -4294967295);
__storeI32((($l7 + 4294967288) & 0xFFFFFFFF), $l1);
__storeI32((($l7 + 4294967284) & 0xFFFFFFFF), $l19);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
do {
$t155 = __ltu64($l11, $l15);
if ($t155) { break 1; }
$t156 = ($l11 === -1);
if ($t156) { break 5; }
F68::run(($l6 + 48) & 0xFFFFFFFF, $l27, $l11, $l15, 4, 1377830443);
$t157 = __loadI32($l6 + 48);
$l27 = $t157;
$t158 = __loadI64($l6 + 56);
$l15 = $t158;
} while (false);
__storeI32((($l27 + $l4) & 0xFFFFFFFF), $l2);
$t159 = !__ltu64($l2, $l14);
if ($t159) { break 3; }
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
$l7 = 8;
continue 1;
}
} while (false);
do {
$t160 = ($l15 === 0);
if ($t160) { break 1; }
F70::run($l27);
} while (false);
F406::run(($l6 + 144) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 936) & 0xFFFFFFFF, $l0, 312);
__copy($__bloodpdfEngineM, $l0, ($l6 + 144) & 0xFFFFFFFF, 312);
$l24 = ($l0 + 1080) & 0xFFFFFFFF;
$l30 = ($l0 + 952) & 0xFFFFFFFF;
$l31 = ($l0 + 824) & 0xFFFFFFFF;
$l32 = ($l0 + 696) & 0xFFFFFFFF;
$l33 = ($l0 + 568) & 0xFFFFFFFF;
$l34 = ($l0 + 440) & 0xFFFFFFFF;
$l35 = ($l0 + 312) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = __add64($l9, -1);
$l2 = ((($l9 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l4 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = ((($l25 + $l2) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t161 = ($l11 === -1);
if ($t161) { break 1; }
$t162 = __loadI32($l2);
$l7 = $t162;
$l9 = $l7;
$t163 = !__ltu64($l9, $l14);
if ($t163) { break 3; }
$t164 = __loadI32((($l2 + 4) & 0xFFFFFFFF));
$l19 = $t164;
$l1 = ($l26 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t165 = __loadI328U($l1 + 26);
$t166 = ($t165 === 1);
if ($t166) { break 2; }
$t167 = __loadI64($l0 + 1344);
$l15 = $t167;
$t168 = !__ltu64($l19, $l15);
if ($t168) { break 8; }
$t169 = !__ltu64($l9, $l15);
if ($t169) { break 7; }
$t170 = __loadI32($l0 + 1336);
$l1 = $t170;
$t171 = __loadI32((($l1 + (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t171;
do {
$t172 = __loadI64($l0 + 1352);
$t173 = ($t172 !== 0);
if ($t173) { break 1; }
__storeI64($l6 + 144, 0);
__storeI64($l6 + 160, 0);
__storeI64($l6 + 152, $l15);
__storeI32($l6 + 144, $l1);
F169::run(($l6 + 144) & 0xFFFFFFFF, $l15, $l15, 1377830443);
$t174 = __loadI32($l6 + 144);
$l1 = $t174;
__storeI32($l22, $l1);
$t175 = __loadI64($l6 + 152);
__storeI64($l22 + 8, $t175);
$t176 = __loadI64($l6 + 160);
__storeI64($l22 + 16, $t176);
} while (false);
__storeI32((($l1 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
break 3;
} while (false);
do {
$t177 = ($l13 === 0);
if ($t177) { break 1; }
F70::run($l25);
} while (false);
$t178 = __loadI32($l6 + 5416);
$t179 = __loadI64($l6 + 5424);
$t180 = __loadI64($l6 + 5432);
F1176::run($t178, $t179, $t180);
$t181 = __loadI32($l6 + 5440);
$t182 = __loadI64($l6 + 5448);
$t183 = __loadI64($l6 + 5456);
F1176::run($t181, $t182, $t183);
$t184 = __loadI32($l6 + 5464);
$t185 = __loadI64($l6 + 5472);
$t186 = __loadI64($l6 + 5480);
F1176::run($t184, $t185, $t186);
$t187 = __loadI32($l6 + 5488);
$t188 = __loadI64($l6 + 5496);
$t189 = __loadI64($l6 + 5504);
F1176::run($t187, $t188, $t189);
$t190 = __loadI32($l6 + 5512);
$t191 = __loadI64($l6 + 5520);
$t192 = __loadI64($l6 + 5528);
F1176::run($t190, $t191, $t192);
$t193 = __loadI32($l6 + 5536);
$t194 = __loadI64($l6 + 5544);
$t195 = __loadI64($l6 + 5552);
F1176::run($t193, $t194, $t195);
$t196 = __loadI32($l6 + 5560);
$t197 = __loadI64($l6 + 5568);
$t198 = __loadI64($l6 + 5576);
F1176::run($t196, $t197, $t198);
$t199 = __loadI32($l6 + 5584);
$t200 = __loadI64($l6 + 5592);
$t201 = __loadI64($l6 + 5600);
F1176::run($t199, $t200, $t201);
do {
$t202 = __loadI64($l6 + 5624);
$t203 = ($t202 === 0);
if ($t203) { break 1; }
$t204 = __loadI6432U($l6 + 5608);
F70::run($t204);
} while (false);
do {
$t205 = __loadI64($l6 + 5648);
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadI6432U($l6 + 5632);
F70::run($t207);
} while (false);
do {
$t208 = __loadI64($l6 + 5672);
$t209 = ($t208 === 0);
if ($t209) { break 1; }
$t210 = __loadI6432U($l6 + 5656);
F70::run($t210);
} while (false);
do {
$t211 = __loadI64($l6 + 5696);
$t212 = ($t211 === 0);
if ($t212) { break 1; }
$t213 = __loadI6432U($l6 + 5680);
F70::run($t213);
} while (false);
do {
$t214 = __loadI64($l6 + 5720);
$t215 = ($t214 === 0);
if ($t215) { break 1; }
$t216 = __loadI6432U($l6 + 5704);
F70::run($t216);
} while (false);
do {
$t217 = __loadI64($l6 + 5744);
$t218 = ($t217 === 0);
if ($t218) { break 1; }
$t219 = __loadI6432U($l6 + 5728);
F70::run($t219);
} while (false);
do {
$t220 = __loadI64($l6 + 5768);
$t221 = ($t220 === 0);
if ($t221) { break 1; }
$t222 = __loadI6432U($l6 + 5752);
F70::run($t222);
} while (false);
do {
$t223 = __loadI64($l6 + 5792);
$t224 = ($t223 === 0);
if ($t224) { break 1; }
$t225 = __loadI6432U($l6 + 5776);
F70::run($t225);
} while (false);
$t226 = __loadI32($l6 + 5800);
$t227 = __loadI64($l6 + 5808);
$t228 = __loadI64($l6 + 5816);
F1177::run($t226, $t227, $t228);
do {
$t229 = __loadI64($l6 + 5840);
$t230 = ($t229 === 0);
if ($t230) { break 1; }
$t231 = __loadI6432U($l6 + 5824);
F70::run($t231);
} while (false);
$t232 = __loadI32($l6 + 5848);
$t233 = __loadI64($l6 + 5856);
$t234 = __loadI64($l6 + 5864);
F1178::run($t232, $t233, $t234);
F451::run(($l6 + 5872) & 0xFFFFFFFF);
F1179::run(($l6 + 6016) & 0xFFFFFFFF);
F539::run(($l6 + 6344) & 0xFFFFFFFF);
F474::run(($l6 + 6584) & 0xFFFFFFFF);
F407::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l6 + 936) & 0xFFFFFFFF, 312);
break 12;
} while (false);
$t235 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l27 = $t235;
$t236 = __loadI32((($l2 + 12) & 0xFFFFFFFF));
$t237 = F1181::run($l23, ($l6 + 6344) & 0xFFFFFFFF, ($l6 + 6584) & 0xFFFFFFFF, $l7, $l19, $t236, $l10, $l12, ($l6 + 6008) & 0xFFFFFFFF, ($l6 + 6000) & 0xFFFFFFFF, $l5, $l3, ($l6 + 936) & 0xFFFFFFFF, $l22, $l35, $l34, $l33, $l32, $l31, $l30, $l24, ($l6 + 6016) & 0xFFFFFFFF, ($l6 + 5872) & 0xFFFFFFFF, ($l6 + 5848) & 0xFFFFFFFF, ($l6 + 5824) & 0xFFFFFFFF, ($l6 + 5800) & 0xFFFFFFFF, ($l6 + 5776) & 0xFFFFFFFF, ($l6 + 5752) & 0xFFFFFFFF, ($l6 + 5728) & 0xFFFFFFFF, ($l6 + 5704) & 0xFFFFFFFF, ($l6 + 5680) & 0xFFFFFFFF, ($l6 + 5656) & 0xFFFFFFFF, ($l6 + 5632) & 0xFFFFFFFF, ($l6 + 5608) & 0xFFFFFFFF, ($l6 + 5584) & 0xFFFFFFFF, ($l6 + 5560) & 0xFFFFFFFF, ($l6 + 5536) & 0xFFFFFFFF, ($l6 + 5512) & 0xFFFFFFFF, ($l6 + 5488) & 0xFFFFFFFF, ($l6 + 5464) & 0xFFFFFFFF, ($l6 + 5440) & 0xFFFFFFFF, ($l6 + 5416) & 0xFFFFFFFF);
$t238 = ($l27 < 128);
if ($t238) { break 3; }
} while (false);
$l4 = ($l4 + 4294967280) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l11 = __add64($l11, -1);
continue 1;
}
} while (false);
do {
$t239 = __loadI64($l0 + 1344);
$t240 = !__ltu64($l9, $t239);
if ($t240) { break 1; }
$l2 = ($l1 + 4) & 0xFFFFFFFF;
$t241 = __loadI32($l22);
$t242 = __loadI32((($t241 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l36 = $t242;
$l16 = 0;
$l37 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t243 = __loadI32($l2);
$l2 = $t243;
$t244 = ($l2 !== 4294967295);
if ($t244) { break 1; }
$l27 = ($l27 + 1) & 0xFFFFFFFF;
$l19 = ((($l37 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l11, $l15);
$t245 = ($l16 === $l15);
if ($t245) { break 3; }
$t246 = __loadI32($l19);
$l1 = $t246;
do {
$t247 = __ltu64($l9, $l13);
if ($t247) { break 1; }
F68::run($l6, $l25, $l9, $l13, 16, 1377830443);
$t248 = __loadI32($l6);
$l25 = $t248;
$t249 = __loadI64($l6 + 8);
$l13 = $t249;
} while (false);
$l2 = ($l25 + $l4) & 0xFFFFFFFF;
__storeI32($l2, $l27);
__storeI32((($l2 + 4) & 0xFFFFFFFF), 4294967295);
__storeI32((($l2 + 4294967292) & 0xFFFFFFFF), $l7);
__storeI32((($l2 + 4294967288) & 0xFFFFFFFF), $l1);
$l19 = ($l19 + 4294967292) & 0xFFFFFFFF;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
$l9 = $l2;
$t250 = !__ltu64($l9, $l14);
if ($t250) { break 2; }
do {
$l19 = ($l26 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t251 = __loadI328U($l19 + 26);
$t252 = ($t251 !== 1);
if ($t252) { break 1; }
do {
$t253 = __ltu64($l16, $l17);
if ($t253) { break 1; }
$t254 = ($l16 === -1);
if ($t254) { break 5; }
F68::run(($l6 + 16) & 0xFFFFFFFF, $l37, $l16, $l17, 4, 1377830443);
$t255 = __loadI32($l6 + 16);
$l37 = $t255;
$t256 = __loadI64($l6 + 24);
$l17 = $t256;
} while (false);
__storeI32((($l37 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l16 = __add64($l16, 1);
break 6;
} while (false);
$t257 = __loadI64($l0 + 1344);
$l15 = $t257;
$t258 = __ltu64($l9, $l15);
if ($t258) { break 4; }
F41::run(688915221, 497);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t259 = ($l17 === 0);
if ($t259) { continue 7; }
F70::run($l37);
continue 7;
} while (false);
F41::run(688915221, 492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(688915221, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t260 = __loadI32($l0 + 1336);
$l1 = $t260;
do {
$t261 = __loadI64($l0 + 1352);
$t262 = ($t261 !== 0);
if ($t262) { break 1; }
__storeI64($l6 + 7048, 0);
__storeI64($l6 + 7064, 0);
__storeI64($l6 + 7056, $l15);
__storeI32($l6 + 7048, $l1);
F169::run(($l6 + 7048) & 0xFFFFFFFF, $l15, $l15, 1377830443);
$t263 = __loadI32($l6 + 7048);
$l1 = $t263;
__storeI32($l22, $l1);
$t264 = __loadI64($l6 + 7056);
__storeI64($l22 + 8, $t264);
$t265 = __loadI64($l6 + 7064);
__storeI64($l22 + 16, $t265);
} while (false);
__storeI32((($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l36);
} while (false);
$l2 = ($l19 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F41::run(688915221, 464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(688915221, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(688915221, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(688915221, 308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(688915221, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(688915221, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(688915221, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 7072) & 0xFFFFFFFF;
return $l8;
}
}
