<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F774 {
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
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l8 = ($__bloodpdfEngineG0 - 7952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
$t0 = __loadI64($l0 + 4760);
$t1 = __loadI32($l0 + 5168);
$l9 = $t1;
$t2 = !__ltu64($l9, $t0);
if ($t2) { break 1; }
$l10 = 0;
$t3 = __loadI328U($l1);
$t4 = ($t3 === 0);
if ($t4) { break 3; }
$t5 = __loadI64($l0 + 3728);
$t6 = __loadI32($l1 + 92);
$l11 = $t6;
$t7 = __ltu64($l11, $t5);
if ($t7) { break 2; }
F41::run(1980276892, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1980276892, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI32($l0 + 3720);
$t9 = __loadI328U((($t8 + (__mul32($l11, 2936))) & 0xFFFFFFFF) + 2852);
$t10 = (($t9 & 6) === 2);
if ($t10) { break 1; }
do {
$t11 = __loadI328U($l1 + 110);
$t12 = ($t11 + 4294967295) & 0xFFFFFFFF;
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 2; } else { break 1; }
} while (false);
$t13 = __loadI32($l0 + 4752);
$l9 = ($t13 + (__mul32($l9, 896))) & 0xFFFFFFFF;
$t14 = __loadF64($l9 + 824);
$l12 = $t14;
$t15 = __loadF64($l0 + 5160);
$l13 = $t15;
$l10 = 0;
do {
do {
$t16 = __loadI32($l1 + 100);
$l11 = $t16;
$t17 = ($l11 === 4294967295);
if ($t17) { break 1; }
$t18 = __loadI64($l0 + 4736);
$t19 = !__ltu64($l11, $t18);
if ($t19) { break 1; }
$t20 = __loadI32($l0 + 4728);
$l11 = ($t20 + (__mul32($l11, 672))) & 0xFFFFFFFF;
$t21 = __loadF64($l11 + 616);
$l14 = $t21;
$l13 = (($l14 > (0.5))) ? $l14 : $l13;
$t22 = __loadI64($l11 + 624);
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
$l20 = ($l0 + 3464) & 0xFFFFFFFF;
$l21 = ($l0 + 4728) & 0xFFFFFFFF;
$l11 = ($l2 + 562) & 0xFFFFFFFF;
$t25 = __loadI328U($l0 + 5208);
$l9 = $t25;
$l14 = 0.0;
$l13 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l3 === 0);
if ($t26) { break 2; }
$t27 = __loadF64((($l11 + 4294967190) & 0xFFFFFFFF));
$l14 = $t27;
$t28 = ($l14 < (0.0));
if ($t28) { break 3; }
$l3 = __add64($l3, -1);
$l13 = $l13 + $l14;
$t29 = __loadF64((($l11 + 4294967182) & 0xFFFFFFFF));
$l14 = $t29;
$t30 = __loadI328U($l11);
$l9 = $t30;
$l11 = ($l11 + 568) & 0xFFFFFFFF;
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
$l22 = 1.0;
do {
$l13 = $l12 - $l13;
$t37 = ($l13 < (1.0));
if ($t37) { break 1; }
$l3 = \unpack('q', \pack('e', $l13))[1];
$t38 = __ltu64(9218868437227405312, ($l3 & 9223372036854775807));
if ($t38) { break 1; }
$l22 = (($l13 > (1.0))) ? $l13 : (\unpack('e', \pack('q', ($l3 & 4607182418800017408)))[1]);
} while (false);
do {
do {
do {
do {
do {
do {
$t39 = ($l16 === 0);
if ($t39) { break 1; }
$t40 = __loadI328U($l0 + 1888);
$l11 = $t40;
__storeI328($l0 + 1888, 0);
$t41 = ($l11 === 0);
if ($t41) { break 1; }
$l23 = ($l0 + 1889) & 0xFFFFFFFF;
$l24 = ($l0 + 1888) & 0xFFFFFFFF;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1080) & 0xFFFFFFFF, $l11, 624);
__fill($__bloodpdfEngineM, ($l8 + 3264) & 0xFFFFFFFF, 0, 3304);
__copy($__bloodpdfEngineM, ($l8 + 6568) & 0xFFFFFFFF, $l20, 312);
__fill($__bloodpdfEngineM, $l20, 0, 308);
__storeI64($l8 + 1640, 0);
__storeI64($l8 + 1648, 0);
__storeI64($l8 + 1656, 0);
$t42 = __loadI64($l0 + 2472);
__storeI64($l8 + 7920, $t42);
$t43 = __loadI64($l0 + 2464);
__storeI64($l8 + 7912, $t43);
$t44 = __loadI64($l0 + 2456);
__storeI64($l8 + 7904, $t44);
__copy($__bloodpdfEngineM, ((($l8 + 6568) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF, ($l0 + 2168) & 0xFFFFFFFF, 128);
$l25 = ($l8 + 1352) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l25, 0, 128);
__copy($__bloodpdfEngineM, ($l8 + 7008) & 0xFFFFFFFF, ($l0 + 2296) & 0xFFFFFFFF, 128);
$l26 = ($l8 + 1480) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l26, 0, 128);
__fill($__bloodpdfEngineM, ($l8 + 7136) & 0xFFFFFFFF, 0, 641);
F437::run(($l8 + 1080) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l8 + 2176) & 0xFFFFFFFF, 0, 80);
__storeI64($l8 + 2264, 4194304);
__storeI64($l8 + 2256, 32);
$t45 = __loadF64($l8 + 1688);
$t46 = __loadF64($l8 + 1696);
F438::run(($l8 + 3264) & 0xFFFFFFFF, $l11, ($l8 + 6568) & 0xFFFFFFFF, ($l8 + 2176) & 0xFFFFFFFF, $t45, $t46);
$l4 = ($l0 + 4304) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 2176) & 0xFFFFFFFF, $l4, 176);
__fill($__bloodpdfEngineM, $l4, 0, 176);
$l2 = ($l8 + 5144) & 0xFFFFFFFF;
F409::run($l2);
__copy($__bloodpdfEngineM, $l2, ($l8 + 2176) & 0xFFFFFFFF, 176);
F410::run(($l8 + 2176) & 0xFFFFFFFF);
$l16 = ($l0 + 4056) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 2768) & 0xFFFFFFFF, $l16, 248);
__copy($__bloodpdfEngineM, $l16, ($l8 + 2176) & 0xFFFFFFFF, 248);
$l27 = ($l8 + 4896) & 0xFFFFFFFF;
F411::run($l27);
__copy($__bloodpdfEngineM, $l27, ($l8 + 2768) & 0xFFFFFFFF, 248);
$t47 = __loadI64($l21);
$l3 = $t47;
__storeI64($l21, 0);
$t48 = __loadI64($l21 + 8);
$l15 = $t48;
__storeI64($l21 + 8, 0);
$t49 = __loadI64($l21 + 16);
$l28 = $t49;
__storeI64($l21 + 16, 0);
__storeI64($l8 + 2192, $l28);
__storeI64($l8 + 2184, $l15);
__storeI64($l8 + 2176, $l3);
$t50 = __loadI32($l8 + 6072);
$t51 = __loadI64($l8 + 6080);
$t52 = __loadI64($l8 + 6088);
F412::run($t50, $t51, $t52);
$t53 = __loadI64($l8 + 2192);
__storeI64($l8 + 6088, $t53);
$t54 = __loadI64($l8 + 2184);
__storeI64($l8 + 6080, $t54);
$t55 = __loadI64($l8 + 2176);
__storeI64($l8 + 6072, $t55);
$t56 = __loadI64($l8 + 1608);
__storeI64($l8 + 6040, $t56);
$t57 = __loadI64($l8 + 1616);
__storeI64($l8 + 6048, $t57);
$t58 = __loadI64($l8 + 1624);
__storeI64($l8 + 6056, $t58);
$t59 = __loadI64($l8 + 1632);
__storeI64($l8 + 6064, $t59);
$t60 = __loadI64($l8 + 1680);
__storeI64($l8 + 2192, $t60);
$t61 = __loadI64($l8 + 1672);
__storeI64($l8 + 2184, $t61);
$t62 = __loadI64($l8 + 1664);
__storeI64($l8 + 2176, $t62);
__storeI64($l8 + 1680, 0);
__storeI64($l8 + 1672, 0);
__storeI64($l8 + 1664, 0);
$t63 = __loadI32($l8 + 6096);
$t64 = __loadI64($l8 + 6104);
$t65 = __loadI64($l8 + 6112);
F445::run($t63, $t64, $t65);
$t66 = __loadI64($l8 + 2192);
__storeI64($l8 + 6112, $t66);
$t67 = __loadI64($l8 + 2184);
__storeI64($l8 + 6104, $t67);
$t68 = __loadI64($l8 + 2176);
__storeI64($l8 + 6096, $t68);
__storeI328($l8 + 6555, 1);
$l29 = ($l8 + 6120) & 0xFFFFFFFF;
$l10 = ($l8 + 6096) & 0xFFFFFFFF;
$l30 = ($l8 + 1664) & 0xFFFFFFFF;
$l11 = ($l8 + 6072) & 0xFFFFFFFF;
$l31 = ($l8 + 1640) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l7 === 0);
if ($t69) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 3040) & 0xFFFFFFFF, $l6, 96);
F813::run(($l8 + 3040) & 0xFFFFFFFF);
$t70 = __loadI32($l8 + 6120);
$l0 = $t70;
do {
$t71 = __loadI64($l8 + 6128);
$l3 = $t71;
$t72 = __loadI64($l8 + 6136);
$l15 = $t72;
$t73 = __ltu64($l3, $l15);
if ($t73) { break 1; }
F180::run($l8, $l0, $l3, $l15, 96, 1754555121);
__storeI64($l8 + 6120, 0);
$t74 = __loadI32($l8);
$l0 = $t74;
__storeI32($l8 + 6120, $l0);
$t75 = __loadI64($l8 + 8);
__storeI64($l8 + 6136, $t75);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l3 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF, ($l8 + 3040) & 0xFFFFFFFF, 96);
__storeI64($l8 + 6128, __add64($l3, 1));
$l7 = __add64($l7, -1);
$l6 = ($l6 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l8 + 3140, 0);
__storeI32($l8 + 3136, 309776);
__storeI64($l8 + 3148, 0);
__storeI32($l8 + 3156, 0);
F170::run(($l8 + 3160) & 0xFFFFFFFF, ($l8 + 3264) & 0xFFFFFFFF, $l5, $l17, $l22, $l19, ($l8 + 3136) & 0xFFFFFFFF, 0, 0.0);
$t76 = __loadI64($l8 + 5280);
$t77 = __loadI32($l8 + 3248);
$l0 = $t77;
$t78 = !__ltu64($l0, $t76);
if ($t78) { break 2; }
$t79 = __loadI32($l8 + 5272);
$l0 = ($t79 + (__mul32($l0, 96))) & 0xFFFFFFFF;
do {
do {
$t80 = (($l9 & 1) === 0);
if ($t80) { break 1; }
$t81 = __loadF64($l0 + 8);
$t82 = __loadF64($l8 + 3176);
$l13 = (($l22 + $l14) - $t81) - $t82;
break 2;
} while (false);
$t83 = __loadF64($l0 + 24);
$l13 = $l14 + $t83;
} while (false);
do {
$t84 = __loadF64($l8 + 3160);
$l13 = $l13 - $t84;
$t85 = (((int)(((\abs($l13)) > (0.001)))) === 0);
if ($t85) { break 1; }
F171::run(($l8 + 3264) & 0xFFFFFFFF, ($l8 + 3160) & 0xFFFFFFFF, $l13, 0.0);
} while (false);
$t86 = F254::run(($l8 + 3160) & 0xFFFFFFFF, $l11);
$l3 = $t86;
$t87 = __loadI64($l8 + 6080);
$l7 = $t87;
$t88 = !__ltu64($l3, $l7);
if ($t88) { break 3; }
$t89 = __loadI32($l8 + 6072);
$l0 = $t89;
do {
$t90 = __loadI64($l8 + 6088);
$t91 = ($t90 !== 0);
if ($t91) { break 1; }
__storeI64($l8 + 7928, 0);
__storeI64($l8 + 7944, 0);
__storeI64($l8 + 7936, $l7);
__storeI32($l8 + 7928, $l0);
F255::run(($l8 + 7928) & 0xFFFFFFFF, $l7, $l7, 1754555121);
__storeI64($l8 + 6072, 0);
$t92 = __loadI32($l8 + 7928);
$l0 = $t92;
__storeI32($l8 + 6072, $l0);
$t93 = __loadI64($l8 + 7944);
__storeI64($l8 + 6088, $t93);
$t94 = __loadI64($l8 + 7936);
__storeI64($l8 + 6080, $t94);
} while (false);
$l6 = __mul32((($l3 & 0xFFFFFFFF)), 672);
$l0 = ($l0 + $l6) & 0xFFFFFFFF;
__storeI32($l0 + 628, $l17);
__storeI3216($l0 + 625, 0);
__storeI328($l0 + 624, 1);
__storeI328((($l0 + 627) & 0xFFFFFFFF), 0);
$t95 = __loadI32($l8 + 6072);
__storeF64((($t95 + $l6) & 0xFFFFFFFF) + 616, $l12);
$l0 = ($l8 + 4472) & 0xFFFFFFFF;
do {
$t96 = __loadI328U($l8 + 4472);
$t97 = ($t96 !== 1);
if ($t97) { break 1; }
F444::run($l0);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 128);
$t98 = __loadI32($l8 + 6120);
$t99 = __loadI64($l8 + 6128);
$t100 = __loadI64($l8 + 6136);
F439::run($t98, $t99, $t100);
__storeI64($l29 + 16, 0);
__storeI64($l29 + 8, 0);
__storeI64($l29, 0);
$t101 = __loadI32($l8 + 6144);
$t102 = __loadI64($l8 + 6152);
$t103 = __loadI64($l8 + 6160);
F142::run($t101, $t102, $t103);
__storeI64($l8 + 6160, 0);
__storeI64($l8 + 6152, 0);
__storeI64($l8 + 6144, 0);
$t104 = __loadI32($l8 + 6168);
$t105 = __loadI64($l8 + 6176);
$t106 = __loadI64($l8 + 6184);
F446::run($t104, $t105, $t106);
__storeI64($l8 + 6184, 0);
__storeI64($l8 + 6176, 0);
__storeI64($l8 + 6168, 0);
$t107 = __loadI32($l8 + 6192);
$t108 = __loadI64($l8 + 6200);
$t109 = __loadI64($l8 + 6208);
F446::run($t107, $t108, $t109);
__storeI64($l8 + 6208, 0);
__storeI64($l8 + 6200, 0);
__storeI64($l8 + 6192, 0);
$l0 = ($l8 + 6216) & 0xFFFFFFFF;
do {
$t110 = __loadI64($l8 + 6232);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
$t112 = __loadI6432U($l8 + 6216);
F70::run($t112);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$l0 = ($l8 + 6240) & 0xFFFFFFFF;
do {
$t113 = __loadI64($l8 + 6256);
$t114 = ($t113 === 0);
if ($t114) { break 1; }
$t115 = __loadI6432U($l8 + 6240);
F70::run($t115);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$t116 = __loadI32($l8 + 6264);
$t117 = __loadI64($l8 + 6272);
$t118 = __loadI64($l8 + 6280);
F443::run($t116, $t117, $t118);
__storeI64($l8 + 6280, 0);
__storeI64($l8 + 6272, 0);
__storeI64($l8 + 6264, 0);
$t119 = __loadI32($l8 + 6288);
$t120 = __loadI64($l8 + 6296);
$t121 = __loadI64($l8 + 6304);
F447::run($t119, $t120, $t121);
__storeI64($l8 + 6304, 0);
__storeI64($l8 + 6296, 0);
__storeI64($l8 + 6288, 0);
$t122 = __loadI32($l8 + 6312);
$t123 = __loadI64($l8 + 6320);
$t124 = __loadI64($l8 + 6328);
F69::run($t122, $t123, $t124);
__storeI64($l8 + 6328, 0);
__storeI64($l8 + 6320, 0);
__storeI64($l8 + 6312, 0);
$t125 = __loadI32($l8 + 6336);
$t126 = __loadI64($l8 + 6344);
$t127 = __loadI64($l8 + 6352);
F448::run($t125, $t126, $t127);
__storeI64($l8 + 6352, 0);
__storeI64($l8 + 6344, 0);
__storeI64($l8 + 6336, 0);
$l0 = ($l8 + 6360) & 0xFFFFFFFF;
do {
$t128 = __loadI64($l8 + 6376);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$t130 = __loadI6432U($l8 + 6360);
F70::run($t130);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$t131 = __loadI32($l8 + 6384);
$t132 = __loadI64($l8 + 6392);
$t133 = __loadI64($l8 + 6400);
F375::run($t131, $t132, $t133);
__storeI64($l8 + 6400, 0);
__storeI64($l8 + 6392, 0);
__storeI64($l8 + 6384, 0);
$t134 = __loadI32($l8 + 6408);
$t135 = __loadI64($l8 + 6416);
$t136 = __loadI64($l8 + 6424);
F373::run($t134, $t135, $t136);
__storeI64($l8 + 6424, 0);
__storeI64($l8 + 6416, 0);
__storeI64($l8 + 6408, 0);
$t137 = __loadI32($l8 + 6432);
$t138 = __loadI64($l8 + 6440);
$t139 = __loadI64($l8 + 6448);
F449::run($t137, $t138, $t139);
__storeI64($l8 + 6448, 0);
__storeI64($l8 + 6440, 0);
__storeI64($l8 + 6432, 0);
$l0 = ($l8 + 4624) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 2768) & 0xFFFFFFFF, $l0, 272);
__fill($__bloodpdfEngineM, $l0, 0, 272);
F450::run(($l8 + 1080) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 1080) & 0xFFFFFFFF, ($l8 + 2768) & 0xFFFFFFFF, 272);
$t140 = __loadI64($l8 + 4616);
__storeI64($l8 + 2760, $t140);
$t141 = __loadI64($l8 + 4608);
__storeI64($l8 + 2752, $t141);
$t142 = __loadI64($l8 + 4600);
__storeI64($l8 + 2744, $t142);
__storeI64($l8 + 4600, 0);
__storeI64($l8 + 4608, 0);
__storeI64($l8 + 4616, 0);
do {
$t143 = __loadI64($l8 + 1656);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$t145 = __loadI6432U($l8 + 1640);
F70::run($t145);
} while (false);
$t146 = __loadI64($l8 + 2760);
__storeI64($l31 + 16, $t146);
$t147 = __loadI64($l8 + 2752);
__storeI64($l31 + 8, $t147);
$t148 = __loadI64($l8 + 2744);
__storeI64($l31, $t148);
$l0 = ((($l8 + 3264) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 2616) & 0xFFFFFFFF, $l0, 128);
__fill($__bloodpdfEngineM, $l0, 0, 128);
F451::run($l25);
__copy($__bloodpdfEngineM, $l25, ($l8 + 2616) & 0xFFFFFFFF, 128);
$l0 = ($l8 + 3704) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 2488) & 0xFFFFFFFF, $l0, 128);
__fill($__bloodpdfEngineM, $l0, 0, 128);
F451::run($l26);
__copy($__bloodpdfEngineM, $l26, ($l8 + 2488) & 0xFFFFFFFF, 128);
$t149 = __loadI64($l10 + 16);
__storeI64($l30 + 16, $t149);
$t150 = __loadI64($l10 + 8);
__storeI64($l30 + 8, $t150);
$t151 = __loadI64($l10);
__storeI64($l30, $t151);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10 + 16, 0);
F445::run(0, 0, 0);
__copy($__bloodpdfEngineM, ($l8 + 2176) & 0xFFFFFFFF, ($l8 + 3264) & 0xFFFFFFFF, 312);
__fill($__bloodpdfEngineM, ($l8 + 3264) & 0xFFFFFFFF, 0, 312);
F407::run($l20);
__copy($__bloodpdfEngineM, $l20, ($l8 + 2176) & 0xFFFFFFFF, 312);
__copy($__bloodpdfEngineM, ($l8 + 2000) & 0xFFFFFFFF, $l2, 176);
__fill($__bloodpdfEngineM, $l2, 0, 176);
F409::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l8 + 2000) & 0xFFFFFFFF, 176);
__copy($__bloodpdfEngineM, ($l8 + 1752) & 0xFFFFFFFF, $l27, 248);
__fill($__bloodpdfEngineM, $l27, 0, 248);
F411::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l8 + 1752) & 0xFFFFFFFF, 248);
$t152 = __loadI64($l11);
$l3 = $t152;
__storeI64($l11, 0);
$t153 = __loadI64($l11 + 8);
$l7 = $t153;
__storeI64($l11 + 8, 0);
$t154 = __loadI64($l11 + 16);
$l15 = $t154;
__storeI64($l11 + 16, 0);
__storeI64($l8 + 1744, $l15);
__storeI64($l8 + 1736, $l7);
__storeI64($l8 + 1728, $l3);
$t155 = __loadI32($l21);
$t156 = __loadI64($l21 + 8);
$t157 = __loadI64($l21 + 16);
F412::run($t155, $t156, $t157);
$t158 = __loadI64($l8 + 1744);
__storeI64($l21 + 16, $t158);
$t159 = __loadI64($l8 + 1736);
__storeI64($l21 + 8, $t159);
$t160 = __loadI64($l8 + 1728);
__storeI64($l21, $t160);
__copy($__bloodpdfEngineM, ($l8 + 976) & 0xFFFFFFFF, ($l8 + 3160) & 0xFFFFFFFF, 104);
F452::run(($l8 + 3264) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ((($l8 + 241) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 1080) & 0xFFFFFFFF, 624);
$l10 = 1;
$t161 = __loadI328U($l24);
$t162 = ($t161 === 1);
if ($t162) { break 5; }
break 6;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 872) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F812::run(($l8 + 872) & 0xFFFFFFFF, $l18, $l20, $l21, 0);
$t163 = F254::run(($l8 + 872) & 0xFFFFFFFF, $l21);
$l3 = $t163;
$t164 = __loadI64($l0 + 4736);
$l7 = $t164;
$t165 = __ltu64($l3, $l7);
if ($t165) { break 3; }
F41::run(1980276892, 241);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(877277560, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(877277560, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$t166 = __loadI32($l0 + 4728);
$l11 = $t166;
do {
$t167 = __loadI64($l0 + 4744);
$t168 = ($t167 !== 0);
if ($t168) { break 1; }
__storeI64($l8 + 1704, 0);
__storeI64($l8 + 1720, 0);
__storeI64($l8 + 1712, $l7);
__storeI32($l8 + 1704, $l11);
F255::run(($l8 + 1704) & 0xFFFFFFFF, $l7, $l7, 3960553785);
$t169 = __loadI32($l8 + 1704);
$l11 = $t169;
__storeI32($l21, $l11);
$t170 = __loadI64($l8 + 1712);
__storeI64($l21 + 8, $t170);
$t171 = __loadI64($l8 + 1720);
__storeI64($l21 + 16, $t171);
} while (false);
__storeF64((($l11 + (__mul32((($l3 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF) + 616, $l12);
__copy($__bloodpdfEngineM, ($l8 + 26) & 0xFFFFFFFF, ($l8 + 872) & 0xFFFFFFFF, 104);
$l10 = 1;
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l6, ($l8 + 19) & 0xFFFFFFFF, 111);
break 3;
} while (false);
F372::run($l24);
} while (false);
__storeI328($l24, 1);
__copy($__bloodpdfEngineM, $l23, ($l8 + 241) & 0xFFFFFFFF, 631);
__copy($__bloodpdfEngineM, ((($l8 + 130) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 976) & 0xFFFFFFFF, 104);
F364::run($l1);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l8 + 130) & 0xFFFFFFFF, 111);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 7952) & 0xFFFFFFFF;
return $l10;
}
}
