<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F828 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 256) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 272);
$l3 = $t0;
__storeI64($l2 + 416, $l3);
$t1 = __loadI64($l2 + 264);
__storeI64($l2 + 408, $t1);
$t2 = __loadI64($l2 + 256);
__storeI64($l2 + 400, $t2);
F829::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 248);
$l4 = $t3;
$t4 = __loadI64($l2 + 240);
$l5 = $t4;
$t5 = __loadI32($l2 + 236);
$l6 = $t5;
$t6 = __loadI32($l2 + 232);
$l1 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 452, $l6);
__storeI32($l2 + 448, $l1);
__storeI64($l2 + 464, $l4);
__storeI64($l2 + 456, $l5);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$t8 = ($l3 !== 4);
if ($t8) { break 1; }
$t9 = __loadI32((($l6) ? (($l2 + 448) & 0xFFFFFFFF) : $l1));
$t10 = ($t9 !== 1701736302);
if ($t10) { break 1; }
$l5 = 1;
$l3 = 0;
$t11 = ($l4 < 1);
if ($t11) { break 2; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t12 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1244024);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235344);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$t16 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235248);
$t17 = $t16 & 1;
if ($t17) { break 1; }
$t18 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235824);
$t19 = $t18 & 1;
if ($t19) { break 1; }
$t20 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235176);
$t21 = $t20 & 1;
if ($t21) { break 1; }
$t22 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235536);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235728);
$t25 = $t24 & 1;
if ($t25) { break 1; }
$t26 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235488);
$t27 = $t26 & 1;
if ($t27) { break 1; }
$t28 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235440);
$t29 = $t28 & 1;
if ($t29) { break 1; }
$t30 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235776);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 2; }
} while (false);
$t32 = F830::run(($l2 + 448) & 0xFFFFFFFF, 1244048);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
F97::run(($l2 + 520) & 0xFFFFFFFF, __add64($l3, 16));
$l7 = (($l4 < -6917529027641081856)) ? (($l2 + 448) & 0xFFFFFFFF) : $l1;
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t34 = !__ltu64($l4, $l3);
if ($t34) { break 1; }
$l9 = ($l4 & 0xFFFFFFFF);
$l1 = ($l7 + $l9) & 0xFFFFFFFF;
$t35 = __loadI328U($l1);
$l6 = $t35;
do {
$t36 = ($l4 === 0);
if ($t36) { break 1; }
$t37 = __loadI328U((($l8 + $l9) & 0xFFFFFFFF));
$l9 = $t37;
$t38 = ((int)(($l9 !== 46))) & ((int)((((($l9 + 4294967248) & 0xFFFFFFFF) & 255) > 9)));
if ($t38) { break 1; }
$t39 = (((($l6 + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t39) { break 1; }
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t40 = ($l3 !== $l5);
if ($t40) { break 1; }
$l5 = $l3;
break 5;
} while (false);
$t41 = __loadI328U($l1);
$t42 = (((($t41 + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t42) { break 4; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
F99::run(($l2 + 520) & 0xFFFFFFFF, $l6);
$l4 = __add64($l4, 1);
continue 3;
} while (false);
$t43 = __loadI32($l2 + 520);
$l9 = $t43;
$t44 = __loadI64($l2 + 528);
$l4 = $t44;
F641::run(($l2 + 32) & 0xFFFFFFFF, (($l4 === 0)) ? 1298368 : $l9, $l4);
$t45 = __loadI64($l2 + 48);
$l4 = $t45;
$t46 = __loadI64($l2 + 40);
$l5 = $t46;
$t47 = __loadI32($l2 + 36);
$l1 = $t47;
$t48 = __loadI32($l2 + 32);
$l6 = $t48;
do {
$t49 = __loadI64($l2 + 536);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
F85::run($l9);
} while (false);
__storeI32($l2 + 376, $l6);
__storeI32($l2 + 380, $l1);
__storeI64($l2 + 384, $l5);
__storeI64($l2 + 392, $l4);
do {
$t51 = __loadI64($l2 + 464);
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F831::run(($l2 + 424) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
do {
$t53 = ($l4 < 1);
if ($t53) { break 1; }
F64::run(($l2 + 376) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
do {
$t54 = __loadI328U($l2 + 424);
$t55 = ($t54 === 1);
if ($t55) { break 1; }
$l3 = 0;
break 5;
} while (false);
$l3 = 0;
$t56 = __loadI328U($l2 + 440);
$t57 = $t56 & 1;
if ($t57) { break 4; }
$t58 = __loadI64($l2 + 432);
$l3 = $t58;
$l5 = 1;
break 4;
} while (false);
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, $l4, $l5);
$t59 = __loadI64($l2 + 24);
$l10 = $t59;
__storeI64($l2 + 512, $l10);
$t60 = __loadI64($l2 + 16);
$l4 = $t60;
__storeI64($l2 + 504, $l4);
$t61 = __loadI32($l2 + 12);
$l6 = $t61;
__storeI32($l2 + 500, $l6);
$t62 = __loadI32($l2 + 8);
$l1 = $t62;
__storeI32($l2 + 496, $l1);
do {
$l9 = (int)(($l10 < -6917529027641081856));
$l11 = __add64((($l9) ? ((__shru64($l10, 56)) & 31) : $l4), -3);
$t63 = __ltu64(1, $l11);
if ($t63) { break 1; }
$l9 = ($l9) ? (($l2 + 496) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
do {
$t64 = ($l11 & 0xFFFFFFFF);
if ($t64 === 0) { break 1; } elseif ($t64 === 1) { break 2; } else { break 1; }
} while (false);
$t65 = __loadI648U((($l9 + 1) & 0xFFFFFFFF));
$t66 = __loadI648U($l9);
$t67 = __loadI648U((($l9 + 2) & 0xFFFFFFFF));
$l11 = (($t65 << (8 & 63)) | $t66) | ($t67 << (16 & 63));
$t68 = ($l11 === 6578546);
if ($t68) { break 2; }
$t69 = ($l11 !== 6776164);
if ($t69) { break 5; }
$l4 = 2;
$l1 = 1088376;
$t70 = ($l10 >= 1);
if ($t70) { break 3; }
break 4;
} while (false);
do {
$t71 = __loadI32($l9);
$l9 = $t71;
$t72 = ($l9 === 1684107879);
if ($t72) { break 1; }
$t73 = ($l9 !== 1852994932);
if ($t73) { break 5; }
$l4 = 4;
$l1 = 1088407;
$t74 = ($l10 >= 1);
if ($t74) { break 3; }
break 4;
} while (false);
$l4 = 4;
$l1 = 1087896;
$t75 = ($l10 >= 1);
if ($t75) { break 2; }
break 3;
} while (false);
$l4 = 18;
$l1 = 1088236;
$t76 = ($l10 < 1);
if ($t76) { break 2; }
} while (false);
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$l6 = 0;
} while (false);
__storeI32($l2 + 476, $l6);
__storeI64($l2 + 488, $l10);
__storeI64($l2 + 480, $l4);
$l6 = (int)(($l10 < -6917529027641081856));
$l4 = ($l6) ? ((__shru64($l10, 56)) & 31) : $l4;
__storeI32($l2 + 472, $l1);
$l1 = ($l6) ? (($l2 + 472) & 0xFFFFFFFF) : $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l4 === 0);
if ($t77) { break 2; }
$t78 = __loadI328U($l1);
F99::run(($l2 + 520) & 0xFFFFFFFF, $t78);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = $l5;
$t79 = ($l10 < 1);
if ($t79) { continue 1; }
F64::run(($l2 + 472) & 0xFFFFFFFF);
$l4 = $l5;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$t80 = F830::run(($l2 + 448) & 0xFFFFFFFF, 1228024);
$t81 = (($t80 & 1) === 0);
if ($t81) { break 1; }
$l4 = __add64($l3, -3);
$t82 = __ltu64($l3, $l4);
if ($t82) { break 2; }
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$t83 = __loadI64($l2 + 88);
$l4 = $t83;
__storeI64($l2 + 368, $l4);
$t84 = __loadI64($l2 + 80);
__storeI64($l2 + 360, $t84);
$t85 = __loadI64($l2 + 72);
__storeI64($l2 + 352, $t85);
do {
$t86 = __loadI64($l2 + 464);
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$t88 = __loadI64($l2 + 64);
$l3 = $t88;
$t89 = __loadI64($l2 + 56);
$l5 = $t89;
$t90 = ($l4 < 1);
if ($t90) { break 6; }
F64::run(($l2 + 352) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t91 = F830::run(($l2 + 448) & 0xFFFFFFFF, 1227976);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 1; }
$l4 = __add64($l3, -4);
$t93 = __ltu64($l3, $l4);
if ($t93) { break 3; }
F67::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$t94 = __loadI64($l2 + 128);
$l4 = $t94;
__storeI64($l2 + 344, $l4);
$t95 = __loadI64($l2 + 120);
__storeI64($l2 + 336, $t95);
$t96 = __loadI64($l2 + 112);
__storeI64($l2 + 328, $t96);
do {
$t97 = __loadI64($l2 + 464);
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 328) & 0xFFFFFFFF);
$t99 = __loadI64($l2 + 104);
$l5 = $t99;
$t100 = __loadI64($l2 + 96);
$l3 = $t100;
do {
$t101 = ($l4 < 1);
if ($t101) { break 1; }
F64::run(($l2 + 328) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (0.9))))[1]) : 0;
$l5 = $l1;
break 6;
} while (false);
do {
$t102 = F830::run(($l2 + 448) & 0xFFFFFFFF, 1228000);
$t103 = (($t102 & 1) === 0);
if ($t103) { break 1; }
$l4 = __add64($l3, -3);
$t104 = __ltu64($l3, $l4);
if ($t104) { break 4; }
F67::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$t105 = __loadI64($l2 + 168);
$l4 = $t105;
__storeI64($l2 + 320, $l4);
$t106 = __loadI64($l2 + 160);
__storeI64($l2 + 312, $t106);
$t107 = __loadI64($l2 + 152);
__storeI64($l2 + 304, $t107);
do {
$t108 = __loadI64($l2 + 464);
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
$t110 = __loadI64($l2 + 144);
$l5 = $t110;
$t111 = __loadI64($l2 + 136);
$l3 = $t111;
do {
$t112 = ($l4 < 1);
if ($t112) { break 1; }
F64::run(($l2 + 304) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (57.29577951308232))))[1]) : 0;
$l5 = $l1;
break 6;
} while (false);
$t113 = F830::run(($l2 + 448) & 0xFFFFFFFF, 1227904);
$t114 = $t113 & 1;
if ($t114) { break 4; }
F832::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$t115 = __loadI64($l2 + 224);
$l3 = $t115;
$t116 = __loadI64($l2 + 216);
$l5 = $t116;
$t117 = __loadI64($l2 + 464);
$t118 = ($t117 < 1);
if ($t118) { break 5; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
break 5;
} while (false);
F45::run(1291196051, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1291196051, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1291196051, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l4 = __add64($l3, -4);
$t119 = __ltu64($l3, $l4);
if ($t119) { break 1; }
F67::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$t120 = __loadI64($l2 + 208);
$l4 = $t120;
__storeI64($l2 + 296, $l4);
$t121 = __loadI64($l2 + 200);
__storeI64($l2 + 288, $t121);
$t122 = __loadI64($l2 + 192);
__storeI64($l2 + 280, $t122);
do {
$t123 = __loadI64($l2 + 464);
$t124 = ($t123 < 1);
if ($t124) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$t125 = __loadI64($l2 + 184);
$l5 = $t125;
$t126 = __loadI64($l2 + 176);
$l3 = $t126;
do {
$t127 = ($l4 < 1);
if ($t127) { break 1; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (360.0))))[1]) : 0;
$l5 = $l1;
break 2;
} while (false);
F45::run(1291196051, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 544) & 0xFFFFFFFF;
}
}
