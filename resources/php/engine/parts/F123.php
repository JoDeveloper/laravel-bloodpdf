<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F123 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l5 = $l1 & 65535;
$t0 = ($l5 === 65535);
if ($t0) { break 1; }
$t1 = $l5;
if ($t1) { break 2; }
__storeI328($l0 + 1616, 1);
$l6 = 0;
$t2 = __loadI328U($l0 + 1610);
$t3 = ($t2 === 0);
if ($t3) { break 13; }
do {
do {
$t4 = F79::run($l0, 65533);
$l5 = $t4;
$t5 = (($l5 & 65535) === 0);
if ($t5) { break 1; }
F1303::run(($l4 + 80) & 0xFFFFFFFF, $l0, $l5);
$t6 = __loadI64($l4 + 88);
$l7 = $t6;
do {
$t7 = __loadI64($l4 + 96);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI6432U($l4 + 80);
F85::run($t9);
} while (false);
$t10 = ($l7 === 0);
if ($t10) { break 2; }
} while (false);
do {
$t11 = F79::run($l0, 63);
$l5 = $t11;
$t12 = (($l5 & 65535) === 0);
if ($t12) { break 1; }
F1303::run(($l4 + 56) & 0xFFFFFFFF, $l0, $l5);
$t13 = __loadI64($l4 + 64);
$l7 = $t13;
do {
$t14 = __loadI64($l4 + 72);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l4 + 56);
F85::run($t16);
} while (false);
$t17 = ($l7 === 0);
if ($t17) { break 2; }
} while (false);
$l5 = 65535;
$t18 = F79::run($l0, 32);
$l8 = $t18;
$t19 = (($l8 & 65535) === 0);
if ($t19) { break 1; }
F1303::run(($l4 + 32) & 0xFFFFFFFF, $l0, $l8);
$t20 = __loadI64($l4 + 40);
$l7 = $t20;
do {
$t21 = __loadI64($l4 + 48);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$t23 = __loadI6432U($l4 + 32);
F85::run($t23);
} while (false);
$l5 = (($l7 === 0)) ? $l8 : 4294967295;
} while (false);
$l8 = 63;
do {
$t24 = ((($l2 + 1) & 0xFFFFFFFF) < 2);
if ($t24) { break 1; }
$t25 = ((($l2 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t25) { break 1; }
$t26 = ($l2 === 65279);
if ($t26) { break 1; }
$l8 = $l2;
} while (false);
$t27 = F1304::run($l0, $l5, $l8, $l3);
$l5 = $t27;
$t28 = (($l5 & 65535) === 0);
if ($t28) { break 13; }
$t29 = __loadI64($l0 + 1360);
$l7 = $t29;
$t30 = !__ltu64(($l5 & 65535), $l7);
if ($t30) { break 3; }
$t31 = __loadI32($l0 + 1352);
$l9 = $t31;
$l10 = $l5 & 65535;
$t32 = __loadI328U((($l9 + $l10) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 12; }
do {
$t34 = __loadI64($l0 + 1368);
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l7);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l9);
F1305::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l7, 3693084755);
$t36 = __loadI32($l4 + 152);
$l9 = $t36;
$t37 = __loadI64($l4 + 160);
$l7 = $t37;
$t38 = __loadI64($l4 + 168);
__storeI64($l0 + 1368, $t38);
__storeI64($l0 + 1360, $l7);
__storeI32($l0 + 1356, 0);
__storeI32($l0 + 1352, $l9);
} while (false);
__storeI328((($l9 + $l10) & 0xFFFFFFFF), 1);
$t39 = F74::run(($l0 + 1304) & 0xFFFFFFFF, 8, 3693084755);
$l0 = $t39;
__storeI3216($l0 + 4, $l5);
__storeI32($l0, $l8);
break 12;
} while (false);
$t40 = F1304::run($l0, 65535, $l2, $l3);
$l6 = $t40;
break 7;
} while (false);
$l11 = $l1 & 65535;
do {
$t41 = __loadI64($l0 + 1408);
$l7 = $t41;
$t42 = ($l7 !== 0);
if ($t42) { break 1; }
$t43 = __loadI3216U($l0 + 772);
$l8 = $t43;
$l5 = $l8 & 65535;
$t44 = ($l5 > 4096);
if ($t44) { break 1; }
do {
do {
$t45 = $l5;
if ($t45) { break 1; }
$l5 = 0;
$l7 = 0;
break 2;
} while (false);
$l7 = $l8 & 65535;
$t46 = F270::run($l7, 2, 3693084755);
$l5 = ($t46 & 0xFFFFFFFF);
} while (false);
do {
$t47 = __loadI64($l0 + 1416);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI6432U($l0 + 1400);
F85::run($t49);
} while (false);
__storeI64($l0 + 1416, $l7);
__storeI64($l0 + 1408, $l7);
__storeI32($l0 + 1404, 0);
__storeI32($l0 + 1400, $l5);
} while (false);
do {
do {
$t50 = !__ltu64($l11, $l7);
if ($t50) { break 1; }
$t51 = __loadI32($l0 + 1400);
$l8 = $l1 & 65535;
$t52 = __loadI3216U((($t51 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t52;
$t53 = $l6;
if ($t53) { break 2; }
break 6;
} while (false);
$l8 = $l1 & 65535;
F548::run(($l4 + 16) & 0xFFFFFFFF, ($l0 + 792) & 0xFFFFFFFF, $l8);
$l6 = 0;
$t54 = __loadI64($l4 + 16);
$l7 = $t54;
$l5 = ((($l7 & 255) === 1)) ? (((((__shru64($l7, 16)) & 0xFFFFFFFF)) & 4294901760) | 1) : 0;
$t55 = (($l5 & 1) === 0);
if ($t55) { break 5; }
$t56 = ($l5 < 65536);
if ($t56) { break 9; }
$l6 = $l5 >> (16 & 31);
} while (false);
$t57 = (($l3 & 65535) !== 65535);
if ($t57) { break 5; }
$t58 = __loadI64($l0 + 1216);
$l11 = $t58;
$l7 = $l6;
$t59 = !__ltu64($l7, $l11);
if ($t59) { break 2; }
$t60 = __loadI32($l0 + 1208);
$l8 = $t60;
$t61 = __loadI32((($l8 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t61;
$t62 = ($l5 === $l2);
if ($t62) { break 7; }
$t63 = ($l5 !== 4294967295);
if ($t63) { break 3; }
do {
$t64 = ((($l2 + 4294840320) & 0xFFFFFFFF) >= 2816);
if ($t64) { break 1; }
__storeI328($l0 + 1608, 1);
} while (false);
do {
$t65 = __loadI64($l0 + 1224);
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l8);
F530::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$t67 = __loadI32($l4 + 152);
$l8 = $t67;
$t68 = __loadI64($l4 + 160);
$l11 = $t68;
$t69 = __loadI64($l4 + 168);
__storeI64($l0 + 1224, $t69);
__storeI64($l0 + 1216, $l11);
__storeI32($l0 + 1212, 0);
__storeI32($l0 + 1208, $l8);
} while (false);
__storeI32((($l8 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
break 7;
} while (false);
F48::run(1846542377, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1846542377, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t70 = F1304::run($l0, $l1, $l2, 65535);
$l6 = $t70;
break 3;
} while (false);
$l9 = ($l0 + 792) & 0xFFFFFFFF;
$t71 = F1306::run($l0, $l1, 65535, ((($l3 & 65535) === 65535)) ? $l2 : 4294967295);
$l6 = $t71;
F294::run($l9, $l8, $l6 & 65535);
do {
$t72 = __loadI64($l0 + 1408);
$l7 = $t72;
$t73 = !__ltu64($l11, $l7);
if ($t73) { break 1; }
$t74 = __loadI32($l0 + 1400);
$l5 = $t74;
do {
$t75 = __loadI64($l0 + 1416);
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l7);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l5);
F1300::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l7, 3693084755);
$t77 = __loadI32($l4 + 152);
$l5 = $t77;
$t78 = __loadI64($l4 + 160);
$l7 = $t78;
$t79 = __loadI64($l4 + 168);
__storeI64($l0 + 1416, $t79);
__storeI64($l0 + 1408, $l7);
__storeI32($l0 + 1404, 0);
__storeI32($l0 + 1400, $l5);
} while (false);
__storeI3216((($l5 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
} while (false);
F75::run($l4, 0, 0, 0, 2, 3693084755);
$t80 = __loadI64($l4 + 8);
$l7 = $t80;
$t81 = __loadI32($l4);
$l5 = $t81;
__storeI3216($l5, $l1);
__storeI64($l4 + 136, 1);
__storeI32($l4 + 132, 0);
__storeI64($l4 + 144, $l7);
__storeI32($l4 + 128, $l5);
$l7 = 1;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t82 = !__ltu64($l12, $l7);
if ($t82) { break 1; }
$t83 = __loadI32($l4 + 128);
$t84 = __loadI3216U((($t83 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1303::run(($l4 + 104) & 0xFFFFFFFF, $l0, $t84);
$t85 = __loadI64($l4 + 112);
$l7 = $t85;
$t86 = __loadI32($l4 + 104);
$l13 = $t86;
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l7 === 0);
if ($t87) { break 3; }
do {
$t88 = __loadI3216U($l8);
$l5 = $t88;
$t89 = F534::run($l9, $l5);
$t90 = $t89 & 1;
if ($t90) { break 1; }
$t91 = __loadI3216U($l0 + 772);
$t92 = ($l5 >= ($t91 & 65535));
if ($t92) { break 1; }
$t93 = F1306::run($l0, $l5, 65535, 4294967295);
$l10 = $t93;
F294::run($l9, $l5, $l10 & 65535);
do {
$t94 = __loadI64($l0 + 1408);
$l11 = $t94;
$t95 = !__ltu64($l5, $l11);
if ($t95) { break 1; }
$t96 = __loadI32($l0 + 1400);
$l14 = $t96;
do {
$t97 = __loadI64($l0 + 1416);
$t98 = ($t97 !== 0);
if ($t98) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l14);
F1300::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$t99 = __loadI32($l4 + 152);
$l14 = $t99;
$t100 = __loadI64($l4 + 160);
$l11 = $t100;
$t101 = __loadI64($l4 + 168);
__storeI64($l0 + 1416, $t101);
__storeI64($l0 + 1408, $l11);
__storeI32($l0 + 1404, 0);
__storeI32($l0 + 1400, $l14);
} while (false);
__storeI3216((($l14 + (($l5 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
} while (false);
$t102 = F74::run(($l4 + 128) & 0xFFFFFFFF, 2, 3693084755);
__storeI3216($t102, $l5);
} while (false);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t103 = __loadI64($l4 + 144);
$t104 = ($t103 === 0);
if ($t104) { break 1; }
$t105 = __loadI6432U($l4 + 128);
F85::run($t105);
} while (false);
$t106 = (($l3 & 65535) === 65535);
if ($t106) { break 4; }
break 3;
} while (false);
do {
$t107 = __loadI64($l4 + 120);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F85::run($l13);
} while (false);
$l12 = __add64($l12, 1);
$t109 = __loadI64($l4 + 136);
$l7 = $t109;
continue 1;
}
} while (false);
$t110 = F1304::run($l0, $l1, $l2, $l3);
$l6 = $t110;
} while (false);
do {
$t111 = $l6 & 65535;
if ($t111) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l7 = $l6 & 65535;
} while (false);
$t112 = __loadI64($l0 + 1360);
$l11 = $t112;
$t113 = !__ltu64($l7, $l11);
if ($t113) { break 2; }
$t114 = __loadI32($l0 + 1352);
$l5 = $t114;
$l8 = $l6 & 65535;
$t115 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$t116 = $t115;
if ($t116) { break 1; }
do {
do {
do {
$t117 = ((($l2 + 1) & 0xFFFFFFFF) < 2);
if ($t117) { break 1; }
$t118 = ((($l2 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t118) { break 1; }
$t119 = ($l2 === 57344);
if ($t119) { break 1; }
$t120 = ($l2 === 65279);
if ($t120) { break 1; }
$t121 = __loadI64($l0 + 1368);
$t122 = ($t121 !== 0);
if ($t122) { break 3; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l5);
F1305::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$t123 = __loadI32($l4 + 152);
$l5 = $t123;
$t124 = __loadI64($l4 + 160);
$l7 = $t124;
$t125 = __loadI64($l4 + 168);
__storeI64($l0 + 1368, $t125);
__storeI64($l0 + 1360, $l7);
__storeI32($l0 + 1356, 0);
break 2;
} while (false);
$t126 = __loadI328U($l0 + 1611);
$t127 = ($t126 !== 1);
if ($t127) { break 3; }
$l2 = 8203;
$t128 = __loadI64($l0 + 1368);
$t129 = ($t128 !== 0);
if ($t129) { break 2; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l5);
F1305::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$t130 = __loadI32($l4 + 152);
$l5 = $t130;
$t131 = __loadI64($l4 + 160);
$l7 = $t131;
$t132 = __loadI64($l4 + 168);
__storeI64($l0 + 1368, $t132);
__storeI64($l0 + 1360, $l7);
__storeI32($l0 + 1356, 0);
} while (false);
__storeI32($l0 + 1352, $l5);
} while (false);
__storeI328((($l5 + $l8) & 0xFFFFFFFF), 1);
$t133 = F74::run(($l0 + 1304) & 0xFFFFFFFF, 8, 3693084755);
$l5 = $t133;
__storeI3216($l5 + 4, $l6);
__storeI32($l5, $l2);
} while (false);
__storeI328($l0 + 1616, 1);
break 3;
} while (false);
F48::run(1846542377, 420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l5;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
return $l6;
}
}
