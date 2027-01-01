<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1778 {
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
$l2 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
do {
do {
do {
$t0 = ($l1 >= 65);
if ($t0) { break 1; }
F65::run(($l2 + 288) & 0xFFFFFFFF, $l0);
$t1 = __loadI64($l2 + 304);
$l4 = $t1;
__storeI64($l2 + 728, $l4);
$t2 = __loadI64($l2 + 296);
$l5 = $t2;
__storeI64($l2 + 720, $l5);
$t3 = __loadI64($l2 + 288);
__storeI64($l2 + 712, $t3);
do {
$t4 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t4) { break 1; }
$t5 = ($l4 < 1);
if ($t5) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
F879::run(($l2 + 312) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
$t6 = __loadI64($l2 + 328);
$l6 = $t6;
$t7 = __loadI32($l2 + 312);
$l7 = $t7;
do {
$t8 = __loadI64($l2 + 320);
$l5 = $t8;
$t9 = ($l5 !== 0);
if ($t9) { break 1; }
F347::run($l7, 0, $l6);
$t10 = __loadI64($l2 + 728);
$t11 = ($t10 < 1);
if ($t11) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t12 = F1935::run($l7, $l5, 1227112, 1, $l1);
$l3 = $t12 & 255;
$t13 = ($l3 === 2);
if ($t13) { break 1; }
F347::run($l7, $l5, $l6);
$t14 = __loadI64($l2 + 728);
$t15 = ($t14 < 1);
if ($t15) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t16 = F1935::run($l7, $l5, 1226992, 0, $l1);
$l3 = $t16 & 255;
$t17 = ($l3 === 2);
if ($t17) { break 1; }
F347::run($l7, $l5, $l6);
$t18 = __loadI64($l2 + 728);
$t19 = ($t18 < 1);
if ($t19) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
$t20 = F302::run($l7, 1226896);
$l3 = $t20;
do {
$t21 = ($l5 === 1);
if ($t21) { break 1; }
$t22 = (($l3 & 1) === 0);
if ($t22) { break 1; }
do {
$t23 = __loadI64($l2 + 728);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 704, 0);
__storeI64($l2 + 696, 0);
__storeI64($l2 + 688, 0);
$l3 = ($l7 + 24) & 0xFFFFFFFF;
$l4 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l5 === $l4);
if ($t25) { break 2; }
do {
$t26 = !__ltu64(1, $l4);
if ($t26) { break 1; }
F99::run(($l2 + 688) & 0xFFFFFFFF, 32);
} while (false);
$t27 = __loadI32($l3);
$t28 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l8 = $t28;
$l0 = (int)(($l8 < -6917529027641081856));
$t29 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
F98::run(($l2 + 688) & 0xFFFFFFFF, ($l0) ? $l3 : $t27, ($l0) ? ((__shru64($l8, 56)) & 31) : $t29);
$l4 = __add64($l4, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l7, $l5, $l6);
$t30 = __loadI32($l2 + 688);
$l3 = $t30;
$t31 = __loadI64($l2 + 696);
$l4 = $t31;
F641::run(($l2 + 8) & 0xFFFFFFFF, (($l4 === 0)) ? 1298368 : $l3, $l4);
$t32 = __loadI64($l2 + 24);
$l4 = $t32;
__storeI64($l2 + 536, $l4);
$t33 = __loadI64($l2 + 16);
__storeI64($l2 + 528, $t33);
$t34 = __loadI64($l2 + 8);
__storeI64($l2 + 520, $t34);
do {
$t35 = __loadI64($l2 + 704);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
F85::run($l3);
} while (false);
$t37 = F1778::run(($l2 + 520) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF);
$l3 = $t37;
do {
$t38 = ($l4 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 520) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 ^ 1;
break 2;
} while (false);
F347::run($l7, $l5, $l6);
F829::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
$t39 = __loadI64($l2 + 280);
$l4 = $t39;
__storeI64($l2 + 680, $l4);
$t40 = __loadI64($l2 + 272);
__storeI64($l2 + 672, $t40);
$t41 = __loadI64($l2 + 264);
__storeI64($l2 + 664, $t41);
$t42 = F66::run(($l2 + 664) & 0xFFFFFFFF, 1227136);
$l3 = $t42;
do {
$t43 = ($l4 < 1);
if ($t43) { break 1; }
F64::run(($l2 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t44 = (($l3 & 1) === 0);
if ($t44) { break 1; }
$t45 = F830::run(($l2 + 712) & 0xFFFFFFFF, 1244048);
$t46 = (($t45 & 1) === 0);
if ($t46) { break 1; }
$t47 = __loadI64($l2 + 728);
$l4 = $t47;
$t48 = __loadI64($l2 + 720);
$l4 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t48;
$l5 = __add64($l4, -1);
$t49 = __ltu64($l4, $l5);
if ($t49) { break 3; }
F67::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 9, $l5);
$t50 = __loadI64($l2 + 72);
$l4 = $t50;
__storeI64($l2 + 512, $l4);
$t51 = __loadI64($l2 + 64);
__storeI64($l2 + 504, $t51);
$t52 = __loadI64($l2 + 56);
__storeI64($l2 + 496, $t52);
do {
$t53 = __loadI64($l2 + 728);
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF);
$t55 = __loadI64($l2 + 48);
$l5 = $t55;
__storeI64($l2 + 656, $l5);
$t56 = __loadI64($l2 + 40);
__storeI64($l2 + 648, $t56);
$t57 = __loadI64($l2 + 32);
__storeI64($l2 + 640, $t57);
do {
$t58 = ($l4 < 1);
if ($t58) { break 1; }
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
F1718::run(($l2 + 408) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF);
do {
$t59 = ($l5 < 1);
if ($t59) { break 1; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
} while (false);
do {
$t60 = __loadI328U($l2 + 408);
$t61 = $t60;
if ($t61) { break 1; }
$l3 = 0;
break 3;
} while (false);
F1936::run(($l2 + 408) & 0xFFFFFFFF);
$l3 = 1;
break 2;
} while (false);
do {
do {
$t62 = F66::run(($l2 + 712) & 0xFFFFFFFF, 1235704);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 1; }
$t64 = F830::run(($l2 + 712) & 0xFFFFFFFF, 1244048);
$t65 = $t64 & 1;
if ($t65) { break 2; }
$l3 = 0;
$t66 = __loadI64($l2 + 728);
$t67 = ($t66 < 1);
if ($t67) { break 3; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 3;
} while (false);
$l3 = 0;
$t68 = __loadI64($l2 + 728);
$t69 = ($t68 < 1);
if ($t69) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
$t70 = __loadI64($l2 + 728);
$l4 = $t70;
$t71 = __loadI64($l2 + 720);
$l4 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t71;
$l5 = __add64($l4, -1);
$t72 = __ltu64($l4, $l5);
if ($t72) { break 3; }
F67::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 1, $l5);
$t73 = __loadI64($l2 + 256);
$l4 = $t73;
__storeI64($l2 + 400, $l4);
$t74 = __loadI64($l2 + 248);
__storeI64($l2 + 392, $t74);
$t75 = __loadI64($l2 + 240);
__storeI64($l2 + 384, $t75);
do {
$t76 = __loadI64($l2 + 728);
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 384) & 0xFFFFFFFF);
$t78 = __loadI64($l2 + 232);
$l5 = $t78;
$t79 = __loadI64($l2 + 224);
$l8 = $t79;
$t80 = __loadI32($l2 + 220);
$l3 = $t80;
$t81 = __loadI32($l2 + 216);
$l0 = $t81;
do {
$t82 = ($l4 < 1);
if ($t82) { break 1; }
F64::run(($l2 + 384) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 632, $l5);
__storeI64($l2 + 624, $l8);
__storeI32($l2 + 620, $l3);
__storeI32($l2 + 616, $l0);
F829::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF);
$t83 = __loadI64($l2 + 208);
$l4 = $t83;
__storeI64($l2 + 608, $l4);
$t84 = __loadI64($l2 + 200);
__storeI64($l2 + 600, $t84);
$t85 = __loadI64($l2 + 192);
__storeI64($l2 + 592, $t85);
do {
do {
do {
do {
do {
$t86 = F66::run(($l2 + 616) & 0xFFFFFFFF, 1235704);
$t87 = (($t86 & 1) === 0);
if ($t87) { break 1; }
$t88 = ($l4 >= 1);
if ($t88) { break 2; }
break 4;
} while (false);
do {
$t89 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1226920);
$t90 = (($t89 & 1) === 0);
if ($t90) { break 1; }
$t91 = ($l4 >= 1);
if ($t91) { break 2; }
break 4;
} while (false);
$t92 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1227160);
$t93 = (($t92 & 1) === 0);
if ($t93) { break 2; }
$t94 = ($l4 < 1);
if ($t94) { break 3; }
} while (false);
F64::run(($l2 + 592) & 0xFFFFFFFF);
break 2;
} while (false);
$t95 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1227136);
$l3 = $t95;
do {
$t96 = ($l4 < 1);
if ($t96) { break 1; }
F64::run(($l2 + 592) & 0xFFFFFFFF);
} while (false);
$t97 = (($l3 & 1) === 0);
if ($t97) { break 2; }
} while (false);
$t98 = F1778::run(($l2 + 616) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF);
$l3 = $t98;
$t99 = __loadI64($l2 + 632);
$t100 = ($t99 < 1);
if ($t100) { break 2; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
break 2;
} while (false);
F1027::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, 1240560);
do {
$t101 = __loadI64($l2 + 176);
$t102 = ($t101 !== 0);
if ($t102) { break 1; }
$t103 = __loadI64($l2 + 184);
$l5 = $t103;
F67::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, 0, $l5);
$t104 = __loadI64($l2 + 168);
$l8 = $t104;
__storeI64($l2 + 376, $l8);
$t105 = __loadI64($l2 + 160);
__storeI64($l2 + 368, $t105);
$t106 = __loadI64($l2 + 152);
__storeI64($l2 + 360, $t106);
F65::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
$t107 = __loadI64($l2 + 144);
$l4 = $t107;
__storeI64($l2 + 584, $l4);
$t108 = __loadI64($l2 + 136);
__storeI64($l2 + 576, $t108);
$t109 = __loadI64($l2 + 128);
__storeI64($l2 + 568, $t109);
do {
$t110 = ($l8 < 1);
if ($t110) { break 1; }
F64::run(($l2 + 360) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, 1);
$t111 = ($l5 === 0);
if ($t111) { break 5; }
$t112 = __loadI64($l2 + 632);
$l8 = $t112;
$t113 = __loadI64($l2 + 624);
F67::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, $l5, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t113);
$t114 = __loadI64($l2 + 120);
$l5 = $t114;
__storeI64($l2 + 352, $l5);
$t115 = __loadI64($l2 + 112);
__storeI64($l2 + 344, $t115);
$t116 = __loadI64($l2 + 104);
__storeI64($l2 + 336, $t116);
do {
$t117 = __loadI64($l2 + 632);
$t118 = ($t117 < 1);
if ($t118) { break 1; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF);
$t119 = __loadI64($l2 + 96);
$l8 = $t119;
__storeI64($l2 + 560, $l8);
$t120 = __loadI64($l2 + 88);
__storeI64($l2 + 552, $t120);
$t121 = __loadI64($l2 + 80);
__storeI64($l2 + 544, $t121);
do {
$t122 = ($l5 < 1);
if ($t122) { break 1; }
F64::run(($l2 + 336) & 0xFFFFFFFF);
} while (false);
$t123 = F1937::run(($l2 + 568) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF);
$l3 = $t123;
do {
$t124 = ($l8 < 1);
if ($t124) { break 1; }
F64::run(($l2 + 544) & 0xFFFFFFFF);
$t125 = __loadI64($l2 + 584);
$l4 = $t125;
} while (false);
$t126 = ($l4 < 1);
if ($t126) { break 2; }
F64::run(($l2 + 568) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = 0;
$t127 = __loadI64($l2 + 632);
$t128 = ($t127 < 1);
if ($t128) { break 1; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 736) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
F45::run(269109559, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269109559, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269109559, 180);
throw new \RuntimeException('wasm trap: unreachable');
}
}
