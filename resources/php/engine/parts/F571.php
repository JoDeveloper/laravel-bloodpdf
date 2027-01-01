<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F571 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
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
$l8 = ($__bloodpdfEngineG0 - 7376) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
$t0 = __loadI64($l0 + 6336);
$t1 = __loadI32($l0 + 6848);
$l9 = $t1;
$t2 = !__ltu64($l9, $t0);
if ($t2) { break 1; }
$l10 = 0;
$t3 = __loadI328U($l1);
$t4 = ($t3 === 0);
if ($t4) { break 3; }
$t5 = __loadI64($l0 + 5256);
$t6 = __loadI32($l1 + 92);
$l11 = $t6;
$t7 = __ltu64($l11, $t5);
if ($t7) { break 2; }
F48::run(1980276892, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1980276892, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI32($l0 + 5248);
$t9 = __loadI328U((((($t8 + (__mul32($l11, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t10 = (($t9 & 6) === 2);
if ($t10) { break 1; }
do {
$t11 = __loadI328U($l1 + 110);
$t12 = ($t11 + 4294967295) & 0xFFFFFFFF;
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 2; } else { break 1; }
} while (false);
$t13 = __loadI32($l0 + 6328);
$l9 = ($t13 + (__mul32($l9, 920))) & 0xFFFFFFFF;
$t14 = __loadF64($l9 + 824);
$l12 = $t14;
$t15 = __loadF64($l0 + 6840);
$l13 = $t15;
$l10 = 0;
do {
do {
$t16 = __loadI32($l1 + 100);
$l11 = $t16;
$t17 = ($l11 === 4294967295);
if ($t17) { break 1; }
$t18 = __loadI64($l0 + 6312);
$t19 = !__ltu64($l11, $t18);
if ($t19) { break 1; }
$t20 = __loadI32($l0 + 6304);
$l11 = ($t20 + (__mul32($l11, 696))) & 0xFFFFFFFF;
$t21 = __loadF64((($l11 + 632) & 0xFFFFFFFF));
$l14 = $t21;
$l13 = (($l14 > (0.5))) ? $l14 : $l13;
$t22 = __loadI64((($l11 + 640) & 0xFFFFFFFF));
$l15 = $t22;
$l16 = (int)((($l15 & 255) === 1));
$l17 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$l16 = 0;
$l17 = 0;
} while (false);
$l18 = $l12 - $l13;
$t23 = ((\abs($l18)) <= (0.5));
if ($t23) { break 1; }
$t24 = __loadF64($l9 + 832);
$l19 = $t24;
$l20 = ($l0 + 4992) & 0xFFFFFFFF;
$l21 = ($l0 + 6304) & 0xFFFFFFFF;
$l11 = ($l2 + 620) & 0xFFFFFFFF;
$t25 = __loadI328U($l0 + 6898);
$l9 = $t25;
$l14 = 0.0;
$l13 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l3 === 0);
if ($t26) { break 2; }
$t27 = __loadF64((($l11 + 4294967180) & 0xFFFFFFFF));
$l14 = $t27;
$t28 = ($l14 < (0.0));
if ($t28) { break 3; }
$l3 = __add64($l3, -1);
$l13 = $l13 + $l14;
$t29 = __loadF64((($l11 + 4294967172) & 0xFFFFFFFF));
$l14 = $t29;
$t30 = __loadI328U($l11);
$l9 = $t30;
$l11 = ($l11 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t31 = __loadI328U($l4);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$t33 = __loadF64($l4 + 8);
$l14 = $t33;
$t34 = ($l14 < (0.0));
if ($t34) { break 2; }
$l13 = $l13 + $l14;
$t35 = __loadI328U($l4 + 24);
$l9 = $t35;
$t36 = __loadF64($l4 + 16);
$l14 = $t36;
} while (false);
$t37 = F152::run(1.0, $l12 - $l13);
$l13 = $t37;
do {
do {
do {
do {
do {
do {
$t38 = ($l16 === 0);
if ($t38) { break 1; }
$t39 = __loadI328U($l0 + 4352);
$l11 = $t39;
__storeI328($l0 + 4352, 0);
$t40 = ($l11 === 0);
if ($t40) { break 1; }
$l22 = ($l0 + 4353) & 0xFFFFFFFF;
$l23 = ($l0 + 4352) & 0xFFFFFFFF;
$l11 = ($l0 + 4360) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 968) & 0xFFFFFFFF, $l11, 632);
__fill($__bloodpdfEngineM, ($l8 + 2232) & 0xFFFFFFFF, 0, 3672);
__copy($__bloodpdfEngineM, ($l8 + 5904) & 0xFFFFFFFF, $l20, 312);
__fill($__bloodpdfEngineM, $l20, 0, 308);
__storeI64($l8 + 1536, 0);
__storeI64($l8 + 1544, 0);
__storeI64($l8 + 1552, 0);
$t41 = __loadI64($l0 + 4944);
__storeI64($l8 + 7336, $t41);
$t42 = __loadI64($l0 + 4936);
__storeI64($l8 + 7328, $t42);
$t43 = __loadI64($l0 + 4928);
__storeI64($l8 + 7320, $t43);
$l24 = ((($l8 + 968) & 0xFFFFFFFF) + 280) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l24, 0, 128);
__copy($__bloodpdfEngineM, ($l8 + 6392) & 0xFFFFFFFF, ($l0 + 4640) & 0xFFFFFFFF, 128);
$l25 = ($l8 + 1376) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l25, 0, 128);
__copy($__bloodpdfEngineM, ($l8 + 6520) & 0xFFFFFFFF, ($l0 + 4768) & 0xFFFFFFFF, 128);
__storeI64($l8 + 7344, 0);
__storeI328($l8 + 6216, 0);
__storeI64($l8 + 7352, 0);
__storeI64($l8 + 7360, 0);
$t44 = __loadF64($l8 + 1232);
$l18 = $t44;
__fill($__bloodpdfEngineM, ($l8 + 6648) & 0xFFFFFFFF, 0, 665);
__storeF64($l8 + 7368, $l18 * (0.75));
F313::run(($l8 + 968) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l11, 280);
__fill($__bloodpdfEngineM, ($l8 + 1984) & 0xFFFFFFFF, 0, 80);
__storeI64($l8 + 2072, 4194304);
__storeI64($l8 + 2064, 32);
$t45 = __loadF64($l8 + 1584);
$t46 = __loadF64($l8 + 1592);
F317::run(($l8 + 2232) & 0xFFFFFFFF, ($l8 + 1600) & 0xFFFFFFFF, ($l8 + 5904) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, $t45, $t46);
$l4 = ($l0 + 5832) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l4, 176);
__fill($__bloodpdfEngineM, $l4, 0, 176);
$l2 = ($l8 + 4232) & 0xFFFFFFFF;
F443::run($l2);
__copy($__bloodpdfEngineM, $l2, ($l8 + 1600) & 0xFFFFFFFF, 176);
F444::run(($l8 + 1600) & 0xFFFFFFFF);
$l16 = ($l0 + 5584) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1984) & 0xFFFFFFFF, $l16, 248);
__copy($__bloodpdfEngineM, $l16, ($l8 + 1600) & 0xFFFFFFFF, 248);
$l26 = ($l8 + 3984) & 0xFFFFFFFF;
F445::run($l26);
__copy($__bloodpdfEngineM, $l26, ($l8 + 1984) & 0xFFFFFFFF, 248);
$t47 = __loadI64($l21);
$l3 = $t47;
__storeI64($l21, 0);
$t48 = __loadI64($l21 + 8);
$l15 = $t48;
__storeI64($l21 + 8, 0);
$t49 = __loadI64($l21 + 16);
$l27 = $t49;
__storeI64($l21 + 16, 0);
__storeI64($l8 + 1960, $l3);
__storeI64($l8 + 1968, $l15);
__storeI64($l8 + 1976, $l27);
$t50 = __loadI32($l8 + 5312);
$t51 = __loadI64($l8 + 5320);
$t52 = __loadI64($l8 + 5328);
F334::run($t50, $t51, $t52);
$t53 = __loadI64($l8 + 1976);
__storeI64($l8 + 5328, $t53);
$t54 = __loadI64($l8 + 1968);
__storeI64($l8 + 5320, $t54);
$t55 = __loadI64($l8 + 1960);
__storeI64($l8 + 5312, $t55);
$t56 = __loadI64($l8 + 1504);
__storeI64($l8 + 5256, $t56);
$t57 = __loadI64($l8 + 1512);
__storeI64($l8 + 5264, $t57);
$t58 = __loadI64($l8 + 1520);
__storeI64($l8 + 5272, $t58);
$t59 = __loadI64($l8 + 1528);
__storeI64($l8 + 5280, $t59);
$t60 = __loadI64($l8 + 1560);
__storeI64($l8 + 1936, $t60);
$t61 = __loadI64($l8 + 1568);
__storeI64($l8 + 1944, $t61);
$t62 = __loadI64($l8 + 1576);
__storeI64($l8 + 1952, $t62);
__storeI64($l8 + 1560, 0);
__storeI64($l8 + 1576, 0);
__storeI64($l8 + 1568, 0);
$t63 = __loadI32($l8 + 5336);
$t64 = __loadI64($l8 + 5344);
$t65 = __loadI64($l8 + 5352);
F322::run($t63, $t64, $t65);
__storeI328($l8 + 5892, 1);
$t66 = __loadI64($l8 + 1952);
__storeI64($l8 + 5352, $t66);
$t67 = __loadI64($l8 + 1944);
__storeI64($l8 + 5344, $t67);
$t68 = __loadI64($l8 + 1936);
__storeI64($l8 + 5336, $t68);
$l0 = ($l8 + 5360) & 0xFFFFFFFF;
$l10 = ($l8 + 5336) & 0xFFFFFFFF;
$l28 = ($l8 + 1560) & 0xFFFFFFFF;
$l11 = ($l8 + 5312) & 0xFFFFFFFF;
$l29 = ($l8 + 1536) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l7 === 0);
if ($t69) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l6, 96);
F507::run(($l8 + 1600) & 0xFFFFFFFF);
F623::run($l0, ($l8 + 1600) & 0xFFFFFFFF);
$l7 = __add64($l7, -1);
$l6 = ($l6 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F320::run(($l8 + 1984) & 0xFFFFFFFF, ($l8 + 2232) & 0xFFFFFFFF, $l5, $l17, $l13, $l19, 1244696, 0, 0.0);
$t70 = __loadI64($l8 + 4368);
$t71 = __loadI32($l8 + 2072);
$l6 = $t71;
$t72 = !__ltu64($l6, $t70);
if ($t72) { break 2; }
$t73 = __loadI32($l8 + 4360);
$l6 = ($t73 + (__mul32($l6, 96))) & 0xFFFFFFFF;
do {
do {
$t74 = (($l9 & 1) === 0);
if ($t74) { break 1; }
$t75 = __loadF64($l6 + 8);
$t76 = __loadF64($l8 + 2000);
$l13 = (($l14 + $l13) - $t75) - $t76;
break 2;
} while (false);
$t77 = __loadF64($l6 + 24);
$l13 = $l14 + $t77;
} while (false);
do {
$t78 = __loadF64($l8 + 1984);
$l13 = $l13 - $t78;
$t79 = (((int)(((\abs($l13)) > (0.001)))) === 0);
if ($t79) { break 1; }
F113::run(($l8 + 2232) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, $l13, 0.0);
} while (false);
$t80 = F147::run(($l8 + 1984) & 0xFFFFFFFF, $l11);
$l3 = $t80;
$t81 = __loadI64($l8 + 5320);
$l7 = $t81;
$t82 = !__ltu64($l3, $l7);
if ($t82) { break 3; }
$t83 = __loadI32($l8 + 5312);
$l6 = $t83;
do {
$t84 = __loadI64($l8 + 5328);
$t85 = ($t84 !== 0);
if ($t85) { break 1; }
__storeI64($l8 + 1616, 0);
__storeI64($l8 + 1608, $l7);
__storeI32($l8 + 1604, 0);
__storeI32($l8 + 1600, $l6);
F148::run(($l8 + 1600) & 0xFFFFFFFF, $l7, $l7, 1754555121);
__storeI32($l8 + 5316, 0);
$t86 = __loadI64($l8 + 1616);
__storeI64($l8 + 5328, $t86);
$t87 = __loadI64($l8 + 1608);
__storeI64($l8 + 5320, $t87);
$t88 = __loadI32($l8 + 1600);
$l6 = $t88;
__storeI32($l8 + 5312, $l6);
} while (false);
$l9 = __mul32((($l3 & 0xFFFFFFFF)), 696);
$l6 = ($l6 + $l9) & 0xFFFFFFFF;
__storeI32((($l6 + 644) & 0xFFFFFFFF), $l17);
__storeI328((($l6 + 643) & 0xFFFFFFFF), 0);
__storeI3216((($l6 + 641) & 0xFFFFFFFF), 0);
__storeI328((($l6 + 640) & 0xFFFFFFFF), 1);
$t89 = __loadI32($l8 + 5312);
__storeF64((((($t89 + $l9) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF), $l12);
$l6 = ($l8 + 5288) & 0xFFFFFFFF;
do {
$t90 = __loadI64($l8 + 5304);
$t91 = ($t90 === 0);
if ($t91) { break 1; }
$t92 = __loadI6432U($l8 + 5288);
F85::run($t92);
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$l6 = ($l8 + 2544) & 0xFFFFFFFF;
do {
$t93 = __loadI328U($l8 + 2544);
$t94 = ($t93 !== 1);
if ($t94) { break 1; }
F499::run($l6);
} while (false);
__fill($__bloodpdfEngineM, $l6, 0, 176);
$t95 = __loadI32($l8 + 3672);
$t96 = __loadI64($l8 + 3680);
$t97 = __loadI64($l8 + 3688);
F509::run($t95, $t96, $t97);
__storeI64($l8 + 3688, 0);
__storeI64($l8 + 3680, 0);
__storeI64($l8 + 3672, 0);
$t98 = __loadI32($l8 + 5360);
$t99 = __loadI64($l8 + 5368);
$t100 = __loadI64($l8 + 5376);
F318::run($t98, $t99, $t100);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$t101 = __loadI32($l8 + 5384);
$t102 = __loadI64($l8 + 5392);
$t103 = __loadI64($l8 + 5400);
F154::run($t101, $t102, $t103);
__storeI64($l8 + 5400, 0);
__storeI64($l8 + 5392, 0);
__storeI64($l8 + 5384, 0);
$t104 = __loadI32($l8 + 5408);
$t105 = __loadI64($l8 + 5416);
$t106 = __loadI64($l8 + 5424);
F323::run($t104, $t105, $t106);
__storeI64($l8 + 5424, 0);
__storeI64($l8 + 5416, 0);
__storeI64($l8 + 5408, 0);
$t107 = __loadI32($l8 + 5432);
$t108 = __loadI64($l8 + 5440);
$t109 = __loadI64($l8 + 5448);
F323::run($t107, $t108, $t109);
__storeI64($l8 + 5448, 0);
__storeI64($l8 + 5440, 0);
__storeI64($l8 + 5432, 0);
$l0 = ($l8 + 5456) & 0xFFFFFFFF;
do {
$t110 = __loadI64($l8 + 5472);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
$t112 = __loadI6432U($l8 + 5456);
F85::run($t112);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$l0 = ($l8 + 5480) & 0xFFFFFFFF;
do {
$t113 = __loadI64($l8 + 5496);
$t114 = ($t113 === 0);
if ($t114) { break 1; }
$t115 = __loadI6432U($l8 + 5480);
F85::run($t115);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$t116 = __loadI32($l8 + 5504);
$t117 = __loadI64($l8 + 5512);
$t118 = __loadI64($l8 + 5520);
F324::run($t116, $t117, $t118);
__storeI64($l8 + 5520, 0);
__storeI64($l8 + 5512, 0);
__storeI64($l8 + 5504, 0);
$t119 = __loadI32($l8 + 5528);
$t120 = __loadI64($l8 + 5536);
$t121 = __loadI64($l8 + 5544);
F325::run($t119, $t120, $t121);
__storeI64($l8 + 5544, 0);
__storeI64($l8 + 5536, 0);
__storeI64($l8 + 5528, 0);
$l0 = ($l8 + 5552) & 0xFFFFFFFF;
do {
$t122 = __loadI64($l8 + 5568);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
$t124 = __loadI6432U($l8 + 5552);
F85::run($t124);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$t125 = __loadI32($l8 + 5576);
$t126 = __loadI64($l8 + 5584);
$t127 = __loadI64($l8 + 5592);
F347::run($t125, $t126, $t127);
__storeI64($l8 + 5592, 0);
__storeI64($l8 + 5584, 0);
__storeI64($l8 + 5576, 0);
$t128 = __loadI32($l8 + 5600);
$t129 = __loadI64($l8 + 5608);
$t130 = __loadI64($l8 + 5616);
F326::run($t128, $t129, $t130);
__storeI64($l8 + 5616, 0);
__storeI64($l8 + 5608, 0);
__storeI64($l8 + 5600, 0);
$t131 = __loadI32($l8 + 5624);
$t132 = __loadI64($l8 + 5632);
$t133 = __loadI64($l8 + 5640);
F327::run($t131, $t132, $t133);
__storeI64($l8 + 5640, 0);
__storeI64($l8 + 5632, 0);
__storeI64($l8 + 5624, 0);
$l0 = ($l8 + 5648) & 0xFFFFFFFF;
do {
$t134 = __loadI64($l8 + 5664);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
$t136 = __loadI6432U($l8 + 5648);
F85::run($t136);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$t137 = __loadI32($l8 + 5672);
$t138 = __loadI64($l8 + 5680);
$t139 = __loadI64($l8 + 5688);
F328::run($t137, $t138, $t139);
__storeI64($l8 + 5688, 0);
__storeI64($l8 + 5680, 0);
__storeI64($l8 + 5672, 0);
$t140 = __loadI32($l8 + 5696);
$t141 = __loadI64($l8 + 5704);
$t142 = __loadI64($l8 + 5712);
F329::run($t140, $t141, $t142);
__storeI64($l8 + 5712, 0);
__storeI64($l8 + 5704, 0);
__storeI64($l8 + 5696, 0);
$t143 = __loadI32($l8 + 5720);
$t144 = __loadI64($l8 + 5728);
$t145 = __loadI64($l8 + 5736);
F330::run($t143, $t144, $t145);
__storeI64($l8 + 5736, 0);
__storeI64($l8 + 5728, 0);
__storeI64($l8 + 5720, 0);
$l0 = ($l8 + 3704) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l0, 280);
__fill($__bloodpdfEngineM, $l0, 0, 280);
F340::run(($l8 + 968) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 968) & 0xFFFFFFFF, ($l8 + 1600) & 0xFFFFFFFF, 280);
$t146 = __loadI64($l8 + 3648);
$l3 = $t146;
__storeI64($l8 + 3648, 0);
__storeI64($l8 + 1912, $l3);
$t147 = __loadI64($l8 + 3656);
$l3 = $t147;
__storeI64($l8 + 3656, 0);
__storeI64($l8 + 1920, $l3);
$t148 = __loadI64($l8 + 3664);
$l3 = $t148;
__storeI64($l8 + 3664, 0);
__storeI64($l8 + 1928, $l3);
do {
$t149 = __loadI64($l8 + 1552);
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l8 + 1536);
F85::run($t151);
} while (false);
$t152 = __loadI64($l8 + 1928);
__storeI64($l29 + 16, $t152);
$t153 = __loadI64($l8 + 1920);
__storeI64($l29 + 8, $t153);
$t154 = __loadI64($l8 + 1912);
__storeI64($l29, $t154);
$l0 = ($l8 + 2720) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l0, 128);
__fill($__bloodpdfEngineM, $l0, 0, 128);
F624::run($l24);
__copy($__bloodpdfEngineM, $l24, ($l8 + 1600) & 0xFFFFFFFF, 128);
$l0 = ($l8 + 2848) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l0, 128);
__fill($__bloodpdfEngineM, $l0, 0, 128);
F624::run($l25);
__copy($__bloodpdfEngineM, $l25, ($l8 + 1600) & 0xFFFFFFFF, 128);
$t155 = __loadI64($l10 + 16);
__storeI64($l28 + 16, $t155);
$t156 = __loadI64($l10 + 8);
__storeI64($l28 + 8, $t156);
$t157 = __loadI64($l10);
__storeI64($l28, $t157);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10 + 16, 0);
F322::run(0, 0, 0);
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, ($l8 + 2232) & 0xFFFFFFFF, 312);
__fill($__bloodpdfEngineM, ($l8 + 2232) & 0xFFFFFFFF, 0, 312);
F441::run($l20);
__copy($__bloodpdfEngineM, $l20, ($l8 + 1600) & 0xFFFFFFFF, 312);
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l2, 176);
__fill($__bloodpdfEngineM, $l2, 0, 176);
F443::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l8 + 1600) & 0xFFFFFFFF, 176);
__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l26, 248);
__fill($__bloodpdfEngineM, $l26, 0, 248);
F445::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l8 + 1600) & 0xFFFFFFFF, 248);
$t158 = __loadI64($l11);
$l3 = $t158;
__storeI64($l11, 0);
$t159 = __loadI64($l11 + 8);
$l7 = $t159;
__storeI64($l11 + 8, 0);
$t160 = __loadI64($l11 + 16);
$l15 = $t160;
__storeI64($l11 + 16, 0);
__storeI64($l8 + 1600, $l3);
__storeI64($l8 + 1608, $l7);
__storeI64($l8 + 1616, $l15);
$t161 = __loadI32($l21);
$t162 = __loadI64($l21 + 8);
$t163 = __loadI64($l21 + 16);
F334::run($t161, $t162, $t163);
$t164 = __loadI64($l8 + 1616);
__storeI64($l21 + 16, $t164);
$t165 = __loadI64($l8 + 1608);
__storeI64($l21 + 8, $t165);
$t166 = __loadI64($l8 + 1600);
__storeI64($l21, $t166);
__copy($__bloodpdfEngineM, ($l8 + 864) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, 104);
F342::run(($l8 + 2232) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ((($l8 + 121) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 968) & 0xFFFFFFFF, 632);
$t167 = __loadI328U($l23);
$t168 = ($t167 === 1);
if ($t168) { break 5; }
break 6;
} while (false);
__storeI328($l1, 0);
__copy($__bloodpdfEngineM, ($l8 + 760) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F625::run(($l8 + 760) & 0xFFFFFFFF, $l18, $l20, $l21, 0);
$t169 = F147::run(($l8 + 760) & 0xFFFFFFFF, $l21);
$l3 = $t169;
$t170 = __loadI64($l0 + 6312);
$l7 = $t170;
$t171 = !__ltu64($l3, $l7);
if ($t171) { break 3; }
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$t172 = __loadI32($l0 + 6304);
$l11 = $t172;
do {
$t173 = __loadI64($l0 + 6320);
$t174 = ($t173 !== 0);
if ($t174) { break 1; }
__storeI64($l8 + 2248, 0);
__storeI64($l8 + 2240, $l7);
__storeI32($l8 + 2236, 0);
__storeI32($l8 + 2232, $l11);
F148::run(($l8 + 2232) & 0xFFFFFFFF, $l7, $l7, 3960553785);
$t175 = __loadI32($l8 + 2232);
$l11 = $t175;
$t176 = __loadI64($l8 + 2240);
$l7 = $t176;
$t177 = __loadI64($l8 + 2248);
__storeI64($l0 + 6320, $t177);
__storeI64($l0 + 6312, $l7);
__storeI32($l0 + 6308, 0);
__storeI32($l0 + 6304, $l11);
} while (false);
__storeF64((((($l11 + (__mul32((($l3 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF), $l12);
__copy($__bloodpdfEngineM, ($l8 + 17) & 0xFFFFFFFF, ($l8 + 760) & 0xFFFFFFFF, 104);
$l10 = 1;
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l6, ($l8 + 10) & 0xFFFFFFFF, 111);
break 6;
} while (false);
F48::run(877277560, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(877277560, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1980276892, 241);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F402::run($l23);
} while (false);
__storeI328($l23, 1);
__copy($__bloodpdfEngineM, $l22, ($l8 + 121) & 0xFFFFFFFF, 639);
__copy($__bloodpdfEngineM, ((($l8 + 2232) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 864) & 0xFFFFFFFF, 104);
do {
$t178 = __loadI328U($l1);
$t179 = ($t178 !== 1);
if ($t179) { break 1; }
F573::run($l1);
} while (false);
$l10 = 1;
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l8 + 2232) & 0xFFFFFFFF, 111);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 7376) & 0xFFFFFFFF;
return $l10;
}
}
