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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l6 = ($__bloodpdfEngineG0 - 6912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI328U($l2 + 3108);
$l7 = $t0;
$t1 = __loadI328U($l0 + 312);
$l8 = ((int)(($l7 !== 0))) & ((int)(($t1 !== 0)));
$t2 = ($l8 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l2 + 2496);
$l9 = $t3;
__storeI64($l6 + 24, $l9);
$t4 = __loadI64($l2 + 2488);
__storeI64($l6 + 16, $t4);
$t5 = __loadI64($l2 + 2480);
__storeI64($l6 + 8, $t5);
$l5 = ($l4 & 255) ? $l5 : (0.0);
$l4 = (int)(($l7 === 2));
do {
do {
$t6 = ($l9 > 0);
if ($t6) { break 1; }
$t7 = ($l9 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l6 + 8) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 56, $l1);
__storeI328($l6 + 60, $l4);
__storeF64($l6 + 40, $l5);
__storeF64($l6 + 32, $l3);
$t8 = __loadF64($l2 + 2808);
__storeF64($l6 + 48, $t8);
$t9 = F74::run(($l0 + 3296) & 0xFFFFFFFF, 56, 403783513);
__copy($__bloodpdfEngineM, $t9, ($l6 + 8) & 0xFFFFFFFF, 56);
$t10 = __loadI64($l0 + 3304);
$l10 = $t10;
$l2 = (int)(($l10 === 0));
$t11 = $l2;
if ($t11) { break 1; }
$t12 = __loadI328U($l0 + 312);
$t13 = (($t12 & 255) === 0);
if ($t13) { break 1; }
$t14 = __loadI32($l0 + 3296);
$l11 = ($l2) ? 1298624 : $t14;
$t15 = __loadF64($l0 + 3528);
$l5 = $t15;
$t16 = __loadF64($l0 + 3520);
$l3 = $t16;
__copy($__bloodpdfEngineM, ($l6 + 376) & 0xFFFFFFFF, ($l0 + 320) & 0xFFFFFFFF, 168);
F727::run(($l6 + 376) & 0xFFFFFFFF);
$t17 = __loadI64($l6 + 488);
$l12 = $t17;
$t18 = __loadI64($l6 + 480);
$l13 = $t18;
$t19 = __loadI32($l6 + 472);
$l4 = $t19;
$t20 = __loadI64($l6 + 536);
$l9 = $t20;
$t21 = __loadI64($l6 + 528);
$l14 = $t21;
$t22 = __loadI32($l6 + 520);
$l2 = $t22;
$t23 = __loadI64($l6 + 512);
$l15 = $t23;
$t24 = __loadI64($l6 + 504);
$l16 = $t24;
$t25 = __loadI32($l6 + 496);
$l7 = $t25;
$t26 = __loadI64($l6 + 464);
$l17 = $t26;
$t27 = __loadI64($l6 + 456);
$l18 = $t27;
$t28 = __loadI32($l6 + 448);
$l19 = $t28;
$t29 = __loadI64($l6 + 440);
$l20 = $t29;
$t30 = __loadI64($l6 + 432);
$l21 = $t30;
$t31 = __loadI32($l6 + 424);
$l22 = $t31;
$t32 = __loadI64($l6 + 416);
$l23 = $t32;
$t33 = __loadI64($l6 + 408);
$l24 = $t33;
$t34 = __loadI32($l6 + 400);
$l25 = $t34;
$t35 = __loadI64($l6 + 392);
$l26 = $t35;
$t36 = __loadI64($l6 + 384);
$l27 = $t36;
$t37 = __loadI32($l6 + 376);
$l28 = $t37;
$t38 = __loadI64($l0 + 1408);
__storeI64($l6 + 6904, $t38);
$t39 = __loadI64($l0 + 1400);
__storeI64($l6 + 6896, $t39);
$t40 = __loadI64($l0 + 1392);
__storeI64($l6 + 6888, $t40);
$t41 = __loadI64($l0 + 1384);
__storeI64($l6 + 6880, $t41);
F2070::run(($l6 + 6880) & 0xFFFFFFFF);
F368::run(($l6 + 6416) & 0xFFFFFFFF, ($l6 + 376) & 0xFFFFFFFF);
F369::run($l28, $l27, $l26);
F2071::run($l25, $l24, $l23);
F390::run($l22, $l21, $l20);
F347::run($l19, $l18, $l17);
F509::run($l7, $l16, $l15);
F393::run($l2, $l14, $l9);
$l29 = ($l0 + 1472) & 0xFFFFFFFF;
$t42 = __loadI328U($l6 + 6872);
$t43 = __loadI328U($l6 + 6873);
$t44 = __loadI328U($l6 + 6874);
$t45 = __loadI328U($l6 + 6875);
F1605::run(($l6 + 6176) & 0xFFFFFFFF, $l29, ($l6 + 6672) & 0xFFFFFFFF, 4294967295, 0, 4294967295, 0, $t42, $t43, $t44, $t45);
__fill($__bloodpdfEngineM, ($l6 + 6072) & 0xFFFFFFFF, 0, 97);
__fill($__bloodpdfEngineM, ($l6 + 5912) & 0xFFFFFFFF, 0, 129);
$l9 = $l13;
$l2 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l9 === 0);
if ($t46) { break 2; }
__copy($__bloodpdfEngineM, ($l6 + 928) & 0xFFFFFFFF, $l2, 80);
$l9 = __add64($l9, -1);
$l2 = ($l2 + 80) & 0xFFFFFFFF;
F2072::run(($l6 + 928) & 0xFFFFFFFF);
F916::run(($l6 + 5912) & 0xFFFFFFFF, ($l6 + 928) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F2073::run($l4, $l13, $l12);
__storeI64($l6 + 5904, 0);
__storeI64($l6 + 5896, 0);
__storeI64($l6 + 5888, 0);
$l2 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l2 === 4294967295);
if ($t47) { break 2; }
$t48 = __loadI64($l0 + 1624);
$t49 = !__ltu64($l2, $t48);
if ($t49) { break 2; }
$t50 = F74::run(($l6 + 5888) & 0xFFFFFFFF, 4, 1377830443);
__storeI32($t50, $l2);
$t51 = __loadI32($l0 + 1616);
$t52 = __loadI32((($t51 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l2 = $t52;
continue 1;
}
} while (false);
__storeI64($l6 + 5872, 4624971637328130867);
__storeI64($l6 + 5880, 4622945017495814144);
__fill($__bloodpdfEngineM, ($l6 + 5744) & 0xFFFFFFFF, 0, 128);
__storeI64($l6 + 5736, 0);
__storeI64($l6 + 5728, 0);
__storeI64($l6 + 5720, 0);
$t53 = F295::run(64, 4, 1377830443);
$l2 = ($t53 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l2, 255, 256);
__storeI64($l6 + 5712, 64);
__storeI64($l6 + 5704, 64);
__storeI32($l6 + 5700, 0);
__storeI32($l6 + 5696, $l2);
__storeI64($l6 + 5672, 0);
__storeI64($l6 + 5680, 0);
__storeI64($l6 + 5688, 0);
__storeI64($l6 + 5648, 0);
__storeI64($l6 + 5656, 0);
__storeI64($l6 + 5664, 0);
__storeI64($l6 + 5624, 0);
__storeI64($l6 + 5632, 0);
__storeI64($l6 + 5640, 0);
__storeI64($l6 + 5600, 0);
__storeI64($l6 + 5608, 0);
__storeI64($l6 + 5616, 0);
__storeI64($l6 + 5576, 0);
__storeI64($l6 + 5584, 0);
__storeI64($l6 + 5592, 0);
__storeI64($l6 + 5568, 0);
__storeI64($l6 + 5560, 0);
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
__storeI64($l6 + 5432, 0);
__storeI64($l6 + 5440, 0);
__storeI64($l6 + 5448, 0);
__storeI64($l6 + 5424, 0);
__storeI64($l6 + 5416, 0);
__storeI64($l6 + 5408, 0);
__storeI64($l6 + 5400, 0);
__storeI64($l6 + 5392, 0);
__storeI64($l6 + 5384, 0);
__storeI64($l6 + 5376, 0);
__storeI64($l6 + 5368, 0);
__storeI64($l6 + 5360, 0);
__storeI64($l6 + 5352, 0);
__storeI64($l6 + 5344, 0);
__storeI64($l6 + 5336, 0);
__storeI64($l6 + 5328, 0);
__storeI64($l6 + 5320, 0);
__storeI64($l6 + 5312, 0);
__storeI64($l6 + 5304, 0);
__storeI64($l6 + 5296, 0);
__storeI64($l6 + 5288, 0);
__copy($__bloodpdfEngineM, ($l6 + 4976) & 0xFFFFFFFF, $l0, 312);
F2074::run(($l6 + 4976) & 0xFFFFFFFF);
$t54 = __loadI64($l0 + 1432);
__storeI64($l6 + 4968, $t54);
$t55 = __loadI64($l0 + 1424);
__storeI64($l6 + 4960, $t55);
$t56 = __loadI64($l0 + 1416);
__storeI64($l6 + 4952, $t56);
F503::run(($l6 + 4952) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l6 + 4824) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4696) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4568) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4440) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4312) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4184) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4056) & 0xFFFFFFFF, 0, 128);
$l25 = ($l0 + 1416) & 0xFFFFFFFF;
$t57 = __loadI64($l6 + 5896);
$l9 = $t57;
$t58 = __loadI32($l6 + 5888);
$l30 = $t58;
$l4 = ((((((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l30) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t59 = __loadI3216U($l6 + 6404);
$l31 = $t59 & 65535;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t60 = ($l9 === 0);
if ($t60) { break 1; }
$t61 = __loadI64($l0 + 1624);
$t62 = __loadI32($l4);
$l2 = $t62;
$l13 = $l2;
$t63 = !__ltu64($l13, $t61);
if ($t63) { break 7; }
$t64 = __loadI32($l0 + 1616);
$l7 = ($t64 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t65 = __loadI328U($l7 + 26);
$t66 = ($t65 !== 1);
if ($t66) { break 4; }
$t67 = __loadI328U($l7 + 27);
$l22 = $t67;
$l19 = 0;
do {
$t68 = __loadI64($l0 + 1424);
$t69 = !__ltu64($l13, $t68);
if ($t69) { break 1; }
$t70 = __loadI32($l25);
$t71 = __loadI32((($t70 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t71;
} while (false);
$t72 = __loadI3216U($l7 + 24);
$l28 = $t72;
$t73 = __loadI32($l7);
$l7 = $t73;
F500::run(($l6 + 928) & 0xFFFFFFFF, $l0, $l19);
$t74 = (($l22 & 1) === 0);
if ($t74) { break 2; }
F807::run(($l6 + 928) & 0xFFFFFFFF);
break 3;
} while (false);
F325::run(0, 0, 0);
F625::run(($l6 + 4056) & 0xFFFFFFFF);
F625::run(($l6 + 4184) & 0xFFFFFFFF);
F625::run(($l6 + 4312) & 0xFFFFFFFF);
F625::run(($l6 + 4440) & 0xFFFFFFFF);
F625::run(($l6 + 4568) & 0xFFFFFFFF);
F625::run(($l6 + 4696) & 0xFFFFFFFF);
F625::run(($l6 + 4824) & 0xFFFFFFFF);
do {
$t75 = __loadI64($l6 + 4968);
$t76 = ($t75 === 0);
if ($t76) { break 1; }
$t77 = __loadI6432U($l6 + 4952);
F85::run($t77);
} while (false);
F441::run(($l6 + 4976) & 0xFFFFFFFF);
do {
$t78 = __loadI64($l6 + 5904);
$t79 = ($t78 === 0);
if ($t79) { break 1; }
F85::run($l30);
} while (false);
__storeI64($l6 + 920, 0);
__storeI64($l6 + 912, 0);
__storeI64($l6 + 904, 0);
$t80 = __loadI64($l0 + 1624);
$l13 = $t80;
$t81 = __ltu64($l1, $l13);
if ($t81) { break 5; }
$t82 = __loadI32($l6 + 5288);
$t83 = __loadI64($l6 + 5296);
$t84 = __loadI64($l6 + 5304);
F1664::run($t82, $t83, $t84);
$t85 = __loadI32($l6 + 5312);
$t86 = __loadI64($l6 + 5320);
$t87 = __loadI64($l6 + 5328);
F1664::run($t85, $t86, $t87);
$t88 = __loadI32($l6 + 5336);
$t89 = __loadI64($l6 + 5344);
$t90 = __loadI64($l6 + 5352);
F1664::run($t88, $t89, $t90);
$t91 = __loadI32($l6 + 5360);
$t92 = __loadI64($l6 + 5368);
$t93 = __loadI64($l6 + 5376);
F1664::run($t91, $t92, $t93);
$t94 = __loadI32($l6 + 5384);
$t95 = __loadI64($l6 + 5392);
$t96 = __loadI64($l6 + 5400);
F1664::run($t94, $t95, $t96);
$t97 = __loadI32($l6 + 5408);
$t98 = __loadI64($l6 + 5416);
$t99 = __loadI64($l6 + 5424);
F1664::run($t97, $t98, $t99);
$t100 = __loadI32($l6 + 5432);
$t101 = __loadI64($l6 + 5440);
$t102 = __loadI64($l6 + 5448);
F1664::run($t100, $t101, $t102);
$t103 = __loadI32($l6 + 5456);
$t104 = __loadI64($l6 + 5464);
$t105 = __loadI64($l6 + 5472);
F1664::run($t103, $t104, $t105);
do {
$t106 = __loadI64($l6 + 5496);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$t108 = __loadI6432U($l6 + 5480);
F85::run($t108);
} while (false);
do {
$t109 = __loadI64($l6 + 5520);
$t110 = ($t109 === 0);
if ($t110) { break 1; }
$t111 = __loadI6432U($l6 + 5504);
F85::run($t111);
} while (false);
do {
$t112 = __loadI64($l6 + 5544);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI6432U($l6 + 5528);
F85::run($t114);
} while (false);
do {
$t115 = __loadI64($l6 + 5568);
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$t117 = __loadI6432U($l6 + 5552);
F85::run($t117);
} while (false);
do {
$t118 = __loadI64($l6 + 5592);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$t120 = __loadI6432U($l6 + 5576);
F85::run($t120);
} while (false);
do {
$t121 = __loadI64($l6 + 5616);
$t122 = ($t121 === 0);
if ($t122) { break 1; }
$t123 = __loadI6432U($l6 + 5600);
F85::run($t123);
} while (false);
do {
$t124 = __loadI64($l6 + 5640);
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$t126 = __loadI6432U($l6 + 5624);
F85::run($t126);
} while (false);
do {
$t127 = __loadI64($l6 + 5664);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = __loadI6432U($l6 + 5648);
F85::run($t129);
} while (false);
$t130 = __loadI32($l6 + 5672);
$t131 = __loadI64($l6 + 5680);
$t132 = __loadI64($l6 + 5688);
F1751::run($t130, $t131, $t132);
do {
$t133 = __loadI64($l6 + 5712);
$t134 = ($t133 === 0);
if ($t134) { break 1; }
$t135 = __loadI6432U($l6 + 5696);
F85::run($t135);
} while (false);
$t136 = __loadI32($l6 + 5720);
$t137 = __loadI64($l6 + 5728);
$t138 = __loadI64($l6 + 5736);
F1750::run($t136, $t137, $t138);
F625::run(($l6 + 5744) & 0xFFFFFFFF);
F2075::run(($l6 + 5912) & 0xFFFFFFFF);
F1603::run(($l6 + 6176) & 0xFFFFFFFF);
F1722::run(($l6 + 6416) & 0xFFFFFFFF);
$t139 = __loadI32($l6 + 6880);
$t140 = __loadI64($l6 + 6888);
$t141 = __loadI64($l6 + 6896);
F2076::run($t139, $t140, $t141);
break 7;
} while (false);
do {
$t142 = (($l28 & 65535) !== $l31);
if ($t142) { break 1; }
$t143 = __loadF64($l6 + 3736);
$l32 = $t143;
__storeF64($l6 + 5880, $l32);
$t144 = __loadF64($l6 + 3744);
$l33 = $t144;
$t145 = __loadI328U($l6 + 3978);
$l19 = $t145;
F807::run(($l6 + 928) & 0xFFFFFFFF);
__storeF64($l6 + 5872, ($l19) ? ($l32 * $l33) : $l33);
break 2;
} while (false);
F807::run(($l6 + 928) & 0xFFFFFFFF);
} while (false);
$t146 = F1666::run($l29, ($l6 + 6176) & 0xFFFFFFFF, ($l6 + 6416) & 0xFFFFFFFF, $l2, (($l7 === 4294967295)) ? $l2 : $l7, 4294967295, 1298624, 0, ($l6 + 5880) & 0xFFFFFFFF, ($l6 + 5872) & 0xFFFFFFFF, $l3, $l5, ($l6 + 4976) & 0xFFFFFFFF, ($l6 + 4952) & 0xFFFFFFFF, ($l6 + 4824) & 0xFFFFFFFF, ($l6 + 4696) & 0xFFFFFFFF, ($l6 + 4568) & 0xFFFFFFFF, ($l6 + 4440) & 0xFFFFFFFF, ($l6 + 4312) & 0xFFFFFFFF, ($l6 + 4184) & 0xFFFFFFFF, ($l6 + 4056) & 0xFFFFFFFF, ($l6 + 5912) & 0xFFFFFFFF, ($l6 + 5744) & 0xFFFFFFFF, ($l6 + 5720) & 0xFFFFFFFF, ($l6 + 5696) & 0xFFFFFFFF, ($l6 + 5672) & 0xFFFFFFFF, ($l6 + 5648) & 0xFFFFFFFF, ($l6 + 5624) & 0xFFFFFFFF, ($l6 + 5600) & 0xFFFFFFFF, ($l6 + 5576) & 0xFFFFFFFF, ($l6 + 5552) & 0xFFFFFFFF, ($l6 + 5528) & 0xFFFFFFFF, ($l6 + 5504) & 0xFFFFFFFF, ($l6 + 5480) & 0xFFFFFFFF, ($l6 + 5456) & 0xFFFFFFFF, ($l6 + 5432) & 0xFFFFFFFF, ($l6 + 5408) & 0xFFFFFFFF, ($l6 + 5384) & 0xFFFFFFFF, ($l6 + 5360) & 0xFFFFFFFF, ($l6 + 5336) & 0xFFFFFFFF, ($l6 + 5312) & 0xFFFFFFFF, ($l6 + 5288) & 0xFFFFFFFF, ($l6 + 6880) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, -1);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 896, 0);
__storeI64($l6 + 888, 0);
__storeI64($l6 + 880, 0);
$t147 = __loadI32($l0 + 1616);
$l19 = $t147;
$l4 = 4;
$l2 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = __loadI32((((($l19 + (__mul32($l2, 28))) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF));
$l2 = $t148;
$t149 = ($l2 === 4294967295);
if ($t149) { break 2; }
$t150 = F74::run(($l6 + 880) & 0xFFFFFFFF, 4, 1377830443);
__storeI32($t150, $l2);
$l4 = 8;
$t151 = __ltu64($l2, $l13);
if ($t151) { continue 1; }
break;
}
F48::run(688915221, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t152 = __loadI64($l6 + 888);
$l9 = $t152;
$t153 = __loadI32($l6 + 880);
$l22 = $t153;
$l2 = ((((((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l22) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t154 = ($l9 === 0);
if ($t154) { break 2; }
$t155 = __loadI32($l2);
$l7 = $t155;
$t156 = F74::run(($l6 + 904) & 0xFFFFFFFF, 16, 1377830443);
$l4 = $t156;
__storeI64($l4 + 8, -4294967295);
__storeI32($l4 + 4, $l1);
__storeI32($l4, $l7);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l9 = __add64($l9, -1);
continue 1;
}
} while (false);
do {
$t157 = __loadI64($l6 + 896);
$t158 = ($t157 === 0);
if ($t158) { break 1; }
F85::run($l22);
} while (false);
F440::run(($l6 + 64) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 568) & 0xFFFFFFFF, $l0, 312);
__copy($__bloodpdfEngineM, $l0, ($l6 + 64) & 0xFFFFFFFF, 312);
$l31 = ($l0 + 1256) & 0xFFFFFFFF;
$l30 = ($l0 + 1128) & 0xFFFFFFFF;
$l34 = ($l0 + 1000) & 0xFFFFFFFF;
$l35 = ($l0 + 872) & 0xFFFFFFFF;
$l36 = ($l0 + 744) & 0xFFFFFFFF;
$l37 = ($l0 + 616) & 0xFFFFFFFF;
$l38 = ($l0 + 488) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t159 = __loadI64($l6 + 912);
$l9 = $t159;
$t160 = ($l9 === 0);
if ($t160) { break 1; }
$l9 = __add64($l9, -1);
__storeI64($l6 + 912, $l9);
$t161 = __loadI32($l6 + 904);
$l2 = ($t161 + (((($l9 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t162 = __loadI32($l2);
$l1 = $t162;
$l9 = $l1;
$t163 = !__ltu64($l9, $l13);
if ($t163) { continue 3; }
$t164 = __loadI32($l2 + 4);
$l4 = $t164;
$l7 = ($l19 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t165 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t166 = ($t165 === 1);
if ($t166) { break 2; }
$t167 = __loadI64($l0 + 1424);
$l12 = $t167;
$t168 = !__ltu64($l4, $l12);
if ($t168) { break 5; }
$t169 = !__ltu64($l9, $l12);
if ($t169) { break 4; }
$t170 = __loadI32($l0 + 1416);
$l2 = $t170;
$t171 = __loadI32((($l2 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t171;
do {
$t172 = __loadI64($l0 + 1432);
$t173 = ($t172 !== 0);
if ($t173) { break 1; }
__storeI64($l6 + 80, 0);
__storeI64($l6 + 72, $l12);
__storeI32($l6 + 68, 0);
__storeI32($l6 + 64, $l2);
F530::run(($l6 + 64) & 0xFFFFFFFF, $l12, $l12, 1377830443);
$t174 = __loadI32($l6 + 64);
$l2 = $t174;
$t175 = __loadI64($l6 + 72);
$l9 = $t175;
$t176 = __loadI64($l6 + 80);
__storeI64($l0 + 1432, $t176);
__storeI64($l0 + 1424, $l9);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l2);
} while (false);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
continue 3;
} while (false);
do {
$t177 = __loadI64($l6 + 920);
$t178 = ($t177 === 0);
if ($t178) { break 1; }
$t179 = __loadI6432U($l6 + 904);
F85::run($t179);
} while (false);
$t180 = __loadI32($l6 + 5288);
$t181 = __loadI64($l6 + 5296);
$t182 = __loadI64($l6 + 5304);
F1664::run($t180, $t181, $t182);
$t183 = __loadI32($l6 + 5312);
$t184 = __loadI64($l6 + 5320);
$t185 = __loadI64($l6 + 5328);
F1664::run($t183, $t184, $t185);
$t186 = __loadI32($l6 + 5336);
$t187 = __loadI64($l6 + 5344);
$t188 = __loadI64($l6 + 5352);
F1664::run($t186, $t187, $t188);
$t189 = __loadI32($l6 + 5360);
$t190 = __loadI64($l6 + 5368);
$t191 = __loadI64($l6 + 5376);
F1664::run($t189, $t190, $t191);
$t192 = __loadI32($l6 + 5384);
$t193 = __loadI64($l6 + 5392);
$t194 = __loadI64($l6 + 5400);
F1664::run($t192, $t193, $t194);
$t195 = __loadI32($l6 + 5408);
$t196 = __loadI64($l6 + 5416);
$t197 = __loadI64($l6 + 5424);
F1664::run($t195, $t196, $t197);
$t198 = __loadI32($l6 + 5432);
$t199 = __loadI64($l6 + 5440);
$t200 = __loadI64($l6 + 5448);
F1664::run($t198, $t199, $t200);
$t201 = __loadI32($l6 + 5456);
$t202 = __loadI64($l6 + 5464);
$t203 = __loadI64($l6 + 5472);
F1664::run($t201, $t202, $t203);
do {
$t204 = __loadI64($l6 + 5496);
$t205 = ($t204 === 0);
if ($t205) { break 1; }
$t206 = __loadI6432U($l6 + 5480);
F85::run($t206);
} while (false);
do {
$t207 = __loadI64($l6 + 5520);
$t208 = ($t207 === 0);
if ($t208) { break 1; }
$t209 = __loadI6432U($l6 + 5504);
F85::run($t209);
} while (false);
do {
$t210 = __loadI64($l6 + 5544);
$t211 = ($t210 === 0);
if ($t211) { break 1; }
$t212 = __loadI6432U($l6 + 5528);
F85::run($t212);
} while (false);
do {
$t213 = __loadI64($l6 + 5568);
$t214 = ($t213 === 0);
if ($t214) { break 1; }
$t215 = __loadI6432U($l6 + 5552);
F85::run($t215);
} while (false);
do {
$t216 = __loadI64($l6 + 5592);
$t217 = ($t216 === 0);
if ($t217) { break 1; }
$t218 = __loadI6432U($l6 + 5576);
F85::run($t218);
} while (false);
do {
$t219 = __loadI64($l6 + 5616);
$t220 = ($t219 === 0);
if ($t220) { break 1; }
$t221 = __loadI6432U($l6 + 5600);
F85::run($t221);
} while (false);
do {
$t222 = __loadI64($l6 + 5640);
$t223 = ($t222 === 0);
if ($t223) { break 1; }
$t224 = __loadI6432U($l6 + 5624);
F85::run($t224);
} while (false);
do {
$t225 = __loadI64($l6 + 5664);
$t226 = ($t225 === 0);
if ($t226) { break 1; }
$t227 = __loadI6432U($l6 + 5648);
F85::run($t227);
} while (false);
$t228 = __loadI32($l6 + 5672);
$t229 = __loadI64($l6 + 5680);
$t230 = __loadI64($l6 + 5688);
F1751::run($t228, $t229, $t230);
do {
$t231 = __loadI64($l6 + 5712);
$t232 = ($t231 === 0);
if ($t232) { break 1; }
$t233 = __loadI6432U($l6 + 5696);
F85::run($t233);
} while (false);
$t234 = __loadI32($l6 + 5720);
$t235 = __loadI64($l6 + 5728);
$t236 = __loadI64($l6 + 5736);
F1750::run($t234, $t235, $t236);
F625::run(($l6 + 5744) & 0xFFFFFFFF);
F2075::run(($l6 + 5912) & 0xFFFFFFFF);
F1603::run(($l6 + 6176) & 0xFFFFFFFF);
F1722::run(($l6 + 6416) & 0xFFFFFFFF);
$t237 = __loadI32($l6 + 6880);
$t238 = __loadI64($l6 + 6888);
$t239 = __loadI64($l6 + 6896);
F2076::run($t237, $t238, $t239);
F441::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l6 + 568) & 0xFFFFFFFF, 312);
break 6;
} while (false);
$t240 = __loadI32($l2 + 8);
$l28 = $t240;
$t241 = __loadI32($l2 + 12);
$t242 = F1666::run($l29, ($l6 + 6176) & 0xFFFFFFFF, ($l6 + 6416) & 0xFFFFFFFF, $l1, $l4, $t241, $l11, $l10, ($l6 + 5880) & 0xFFFFFFFF, ($l6 + 5872) & 0xFFFFFFFF, $l3, $l5, ($l6 + 568) & 0xFFFFFFFF, $l25, $l38, $l37, $l36, $l35, $l34, $l30, $l31, ($l6 + 5912) & 0xFFFFFFFF, ($l6 + 5744) & 0xFFFFFFFF, ($l6 + 5720) & 0xFFFFFFFF, ($l6 + 5696) & 0xFFFFFFFF, ($l6 + 5672) & 0xFFFFFFFF, ($l6 + 5648) & 0xFFFFFFFF, ($l6 + 5624) & 0xFFFFFFFF, ($l6 + 5600) & 0xFFFFFFFF, ($l6 + 5576) & 0xFFFFFFFF, ($l6 + 5552) & 0xFFFFFFFF, ($l6 + 5528) & 0xFFFFFFFF, ($l6 + 5504) & 0xFFFFFFFF, ($l6 + 5480) & 0xFFFFFFFF, ($l6 + 5456) & 0xFFFFFFFF, ($l6 + 5432) & 0xFFFFFFFF, ($l6 + 5408) & 0xFFFFFFFF, ($l6 + 5384) & 0xFFFFFFFF, ($l6 + 5360) & 0xFFFFFFFF, ($l6 + 5336) & 0xFFFFFFFF, ($l6 + 5312) & 0xFFFFFFFF, ($l6 + 5288) & 0xFFFFFFFF, ($l6 + 6880) & 0xFFFFFFFF);
$t243 = ($l28 > 127);
if ($t243) { continue 1; }
do {
$t244 = __loadI64($l0 + 1424);
$l12 = $t244;
$t245 = !__ltu64($l9, $l12);
if ($t245) { break 1; }
__storeI64($l6 + 544, 0);
__storeI64($l6 + 552, 0);
__storeI64($l6 + 560, 0);
$l2 = ($l7 + 4) & 0xFFFFFFFF;
$t246 = __loadI32($l25);
$t247 = __loadI32((($t246 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l22 = $t247;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t248 = __loadI32($l2);
$l2 = $t248;
$t249 = ($l2 === 4294967295);
if ($t249) { break 1; }
$l9 = $l2;
$t250 = !__ltu64($l9, $l13);
if ($t250) { break 2; }
do {
$l4 = ($l19 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t251 = __loadI328U((($l4 + 26) & 0xFFFFFFFF));
$t252 = ($t251 !== 1);
if ($t252) { break 1; }
$t253 = F74::run(($l6 + 544) & 0xFFFFFFFF, 4, 1377830443);
__storeI32($t253, $l2);
break 5;
} while (false);
$t254 = __ltu64($l9, $l12);
if ($t254) { break 3; }
F48::run(688915221, 499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = ($l28 + 1) & 0xFFFFFFFF;
$t255 = __loadI32($l6 + 544);
$l28 = $t255;
$t256 = __loadI64($l6 + 552);
$l9 = $t256;
$l4 = ((($l28 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t257 = ($l9 === 0);
if ($t257) { break 2; }
$t258 = __loadI32($l4);
$l7 = $t258;
$t259 = F74::run(($l6 + 904) & 0xFFFFFFFF, 16, 1377830443);
$l2 = $t259;
__storeI32($l2 + 12, 4294967295);
__storeI32($l2 + 8, $l22);
__storeI32($l2 + 4, $l1);
__storeI32($l2, $l7);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l9 = __add64($l9, -1);
continue 1;
}
} while (false);
$t260 = __loadI64($l6 + 560);
$t261 = ($t260 === 0);
if ($t261) { continue 6; }
F85::run($l28);
continue 6;
} while (false);
F48::run(688915221, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t262 = __loadI32($l25);
$l7 = $t262;
do {
$t263 = __loadI64($l0 + 1432);
$t264 = ($t263 !== 0);
if ($t264) { break 1; }
__storeI64($l6 + 80, 0);
__storeI64($l6 + 72, $l12);
__storeI32($l6 + 68, 0);
__storeI32($l6 + 64, $l7);
F530::run(($l6 + 64) & 0xFFFFFFFF, $l12, $l12, 1377830443);
$t265 = __loadI32($l6 + 64);
$l7 = $t265;
$t266 = __loadI64($l6 + 72);
$l12 = $t266;
$t267 = __loadI64($l6 + 80);
__storeI64($l0 + 1432, $t267);
__storeI64($l0 + 1424, $l12);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l7);
} while (false);
__storeI32((($l7 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l22);
} while (false);
$l2 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(688915221, 466);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(688915221, 391);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(688915221, 396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(688915221, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 6912) & 0xFFFFFFFF;
return $l8;
}
}
