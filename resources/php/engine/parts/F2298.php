<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2298 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l11 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__fill($__bloodpdfEngineM, ($l11 + 696) & 0xFFFFFFFF, 0, 48);
do {
$t0 = ($l7 > 64);
if ($t0) { break 1; }
$t1 = __loadI64($l9 + 8);
$t2 = !__ltu64($t1, $l8);
if ($t2) { break 1; }
do {
$t3 = F344::run($l1, 1234888);
$t4 = $t3 & 1;
if ($t4) { break 1; }
F2300::run(($l11 + 888) & 0xFFFFFFFF, $l1);
$t5 = __loadI32($l0);
$t6 = __loadI64($l0 + 8);
$l12 = $t6;
$t7 = __loadI32($l4);
$t8 = __loadI64($l4 + 8);
$l13 = $t8;
F2348::run((($l12 === 0)) ? 1298624 : $t5, $l12, ($l11 + 888) & 0xFFFFFFFF, $l2, $l3, (($l13 === 0)) ? 1298624 : $t7, $l13, $l9, $l10);
$t9 = __loadI32($l11 + 888);
$t10 = __loadI64($l11 + 896);
$t11 = __loadI64($l11 + 904);
F254::run($t9, $t10, $t11);
break 2;
} while (false);
$t12 = __loadI32($l0);
$l14 = $t12;
$l15 = ($l14 + 4294967272) & 0xFFFFFFFF;
$t13 = __loadI64($l0 + 8);
$l16 = $t13;
$l12 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l12, 1);
$t14 = ($l16 === $l12);
if ($t14) { break 2; }
$l15 = ($l15 + 24) & 0xFFFFFFFF;
$t15 = F344::run($l15, 1234960);
$t16 = (($t15 & 1) === 0);
if ($t16) { continue 1; }
break 3;
}
} while (false);
$t17 = __ltu64($l16, 2);
if ($t17) { break 1; }
__storeI64($l11 + 952, 0);
__storeI64($l11 + 944, 0);
__storeI64($l11 + 936, 0);
F98::run(($l11 + 936) & 0xFFFFFFFF, 1089796, 4);
$l15 = $l14;
$l12 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l16 === $l12);
if ($t18) { break 2; }
$t19 = __loadI64($l11 + 944);
$l17 = (int)(($l12 === 0));
$l13 = __add64($t19, (($l17) ? 0 : 2));
$t20 = __loadI64((($l15 + 16) & 0xFFFFFFFF));
$l18 = $t20;
$t21 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l18 < -6917529027641081856));
$l20 = ($l19) ? ((__shru64($l18, 56)) & 31) : $t21;
$l18 = __add64($l13, $l20);
$t22 = __ltu64($l18, $l13);
if ($t22) { break 3; }
$l13 = __add64($l18, 1);
$t23 = ($l13 === 0);
if ($t23) { break 4; }
do {
$t24 = __ltu64($l13, 4097);
if ($t24) { break 1; }
$t25 = __loadI64($l11 + 952);
$t26 = ($t25 === 0);
if ($t26) { break 7; }
$l13 = 0;
$l15 = 0;
$l17 = 1097345;
$t27 = __loadI32($l11 + 936);
$l19 = $t27;
$l12 = 0;
break 6;
} while (false);
do {
$t28 = $l17;
if ($t28) { break 1; }
F98::run(($l11 + 936) & 0xFFFFFFFF, 1093896, 2);
} while (false);
$t29 = __loadI32($l15);
F98::run(($l11 + 936) & 0xFFFFFFFF, ($l19) ? $l15 : $t29, $l20);
$l12 = __add64($l12, 1);
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F99::run(($l11 + 936) & 0xFFFFFFFF, 41);
$t30 = __loadI32($l11 + 936);
$l19 = $t30;
$t31 = __loadI64($l11 + 944);
$l12 = $t31;
F642::run(($l11 + 288) & 0xFFFFFFFF, (($l12 === 0)) ? 1298624 : $l19, $l12);
$t32 = __loadI64($l11 + 304);
$l13 = $t32;
$t33 = __loadI64($l11 + 296);
$l12 = $t33;
$t34 = __loadI32($l11 + 292);
$l15 = $t34;
$t35 = __loadI32($l11 + 288);
$l17 = $t35;
$t36 = __loadI64($l11 + 952);
$t37 = ($t36 !== 0);
if ($t37) { break 3; }
break 5;
} while (false);
F45::run(1958911641, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1958911641, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l19);
break 2;
} while (false);
$l12 = 0;
$l15 = 0;
$l17 = 1097345;
$l13 = 0;
} while (false);
__storeI64($l11 + 880, $l13);
__storeI64($l11 + 872, $l12);
__storeI32($l11 + 868, $l15);
__storeI32($l11 + 864, $l17);
__storeI64($l11 + 840, 0);
__storeI64($l11 + 848, 0);
__storeI64($l11 + 856, 0);
$l21 = (($l16 === 0)) ? 1298624 : $l14;
$t38 = __loadI64($l1 + 16);
$l12 = $t38;
$t39 = __loadI64($l1 + 8);
$l15 = (int)(($l12 < -6917529027641081856));
$l18 = ($l15) ? ((__shru64($l12, 56)) & 31) : $t39;
$t40 = __loadI32($l1);
$l22 = ($l15) ? $l1 : $t40;
$l23 = ($l7 + 1) & 0xFFFFFFFF;
$l24 = ($l11 + 628) & 0xFFFFFFFF;
$l25 = (($l11 + 600) & 0xFFFFFFFF) | 4;
$l26 = ((($l11 + 336) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l27 = ((($l11 + 696) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t41 = !__ltu64($l20, $l18);
if ($t41) { break 1; }
$l15 = ($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l20;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l18 === $l13);
if ($t42) { break 2; }
do {
$t43 = __loadI328U($l15);
$l7 = $t43;
$t44 = ((int)(($l7 < 33))) & (((__shru64(4294981120, $l7)) & 0xFFFFFFFF));
if ($t44) { break 1; }
$t45 = ($l7 === 59);
if ($t45) { break 1; }
$l19 = 0;
$l20 = $l13;
break 4;
} while (false);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t46 = __loadI64($l11 + 880);
$t47 = ($t46 >= 1);
if ($t47) { break 3; }
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l28 = $l20;
$l15 = ($l22 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = $l19 & 255;
$l12 = $l28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t48 = __ltu64($l12, $l18);
if ($t48) { break 1; }
$l20 = $l12;
break 12;
} while (false);
$t49 = __loadI328U($l15);
$l7 = $t49;
$t50 = ($l17 === 0);
if ($t50) { break 2; }
$l20 = __add64($l12, 1);
do {
$t51 = ($l7 !== 92);
if ($t51) { break 1; }
$t52 = !__ltu64($l20, $l18);
if ($t52) { break 1; }
$l15 = ($l15 + 2) & 0xFFFFFFFF;
$l12 = __add64($l12, 2);
continue 2;
} while (false);
break;
}
$l19 = (($l7 === $l17)) ? 0 : $l19;
continue 2;
} while (false);
$l20 = __add64($l28, 1);
do {
do {
do {
$t53 = ($l7 !== 92);
if ($t53) { break 1; }
$t54 = !__ltu64($l20, $l18);
if ($t54) { break 1; }
$l20 = __add64($l28, 2);
break 2;
} while (false);
$l19 = $l7;
$t55 = ($l7 === 34);
if ($t55) { continue 3; }
$l19 = $l7;
$t56 = ($l7 === 39);
if ($t56) { continue 3; }
$t57 = ($l7 === 59);
if ($t57) { break 11; }
$t58 = ($l7 === 123);
if ($t58) { break 2; }
} while (false);
$l19 = 0;
continue 2;
} while (false);
break;
}
do {
$t59 = __loadI64($l11 + 848);
$l12 = $t59;
$t60 = ($l12 === 0);
if ($t60) { break 1; }
$t61 = __loadI32($l11 + 840);
$l7 = $t61;
F642::run(($l11 + 240) & 0xFFFFFFFF, $l7, $l12);
$t62 = __loadI64($l11 + 256);
$l12 = $t62;
__storeI64($l11 + 472, $l12);
$t63 = __loadI64($l11 + 248);
__storeI64($l11 + 464, $t63);
$t64 = __loadI64($l11 + 240);
__storeI64($l11 + 456, $t64);
F2300::run(($l11 + 384) & 0xFFFFFFFF, ($l11 + 456) & 0xFFFFFFFF);
do {
$t65 = ($l12 < 1);
if ($t65) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
$t66 = __loadI64($l11 + 400);
$l12 = $t66;
$t67 = __loadI64($l11 + 392);
$l29 = $t67;
$t68 = __loadI32($l11 + 384);
$l15 = $t68;
$t69 = __loadI32($l4);
$t70 = __loadI64($l4 + 8);
$l30 = $t70;
F2348::run($l21, $l16, ($l11 + 384) & 0xFFFFFFFF, $l2, $l3, (($l30 === 0)) ? 1298624 : $t69, $l30, $l9, $l10);
F254::run($l15, $l29, $l12);
do {
$t71 = __loadI64($l11 + 856);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
F85::run($l7);
} while (false);
__storeI64($l11 + 856, 0);
__storeI64($l11 + 848, 0);
__storeI64($l11 + 840, 0);
} while (false);
F67::run(($l11 + 216) & 0xFFFFFFFF, $l1, $l13, $l28);
$t73 = __loadI64($l11 + 232);
__storeI64($l11 + 448, $t73);
$t74 = __loadI64($l11 + 224);
__storeI64($l11 + 440, $t74);
$t75 = __loadI64($l11 + 216);
__storeI64($l11 + 432, $t75);
F65::run(($l11 + 192) & 0xFFFFFFFF, ($l11 + 432) & 0xFFFFFFFF);
$t76 = __loadI64($l11 + 208);
$l12 = $t76;
$t77 = __loadI64($l11 + 200);
$l13 = $t77;
$t78 = __loadI32($l11 + 196);
$l15 = $t78;
$t79 = __loadI32($l11 + 192);
$l7 = $t79;
do {
$t80 = __loadI64($l11 + 448);
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l11 + 432) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 832, $l12);
__storeI64($l11 + 824, $l13);
__storeI32($l11 + 820, $l15);
__storeI32($l11 + 816, $l7);
$t82 = F1720::run($l1, $l28);
$l12 = $t82;
F67::run(($l11 + 168) & 0xFFFFFFFF, $l1, $l20, $l12);
$t83 = __loadI64($l11 + 184);
$l13 = $t83;
__storeI64($l11 + 808, $l13);
$t84 = __loadI64($l11 + 176);
__storeI64($l11 + 800, $t84);
$t85 = __loadI64($l11 + 168);
__storeI64($l11 + 792, $t85);
$l20 = (__ltu64($l12, $l18)) ? (__add64($l12, 1)) : $l18;
do {
$t86 = F66::run(($l11 + 816) & 0xFFFFFFFF, 1234840);
$t87 = (($t86 & 1) === 0);
if ($t87) { break 1; }
$t88 = __loadI64($l11 + 832);
$l12 = $t88;
$t89 = __loadI64($l11 + 824);
$l15 = (int)(($l12 < -6917529027641081856));
$l13 = ($l15) ? ((__shru64($l12, 56)) & 31) : $t89;
$t90 = __loadI32($l11 + 816);
$l15 = ($l15) ? (($l11 + 816) & 0xFFFFFFFF) : $t90;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t91 = ($l13 !== $l12);
if ($t91) { break 1; }
$l12 = $l13;
break 10;
} while (false);
$t92 = __loadI328U($l15);
$l7 = $t92;
$t93 = ((int)(($l7 < 33))) & (((__shru64(4294981120, $l7)) & 0xFFFFFFFF));
if ($t93) { break 9; }
$t94 = ($l7 === 40);
if ($t94) { break 9; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$t95 = __loadI64($l11 + 832);
$l12 = $t95;
$t96 = __loadI64($l11 + 824);
$t97 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t96) === 0);
if ($t97) { break 6; }
F944::run(($l11 + 312) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, 44);
do {
$t98 = __loadI64($l11 + 832);
$t99 = ($t98 < 1);
if ($t99) { break 1; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 576, 0);
__storeI64($l11 + 584, 0);
__storeI64($l11 + 592, 0);
$t100 = __loadI64($l11 + 328);
$l31 = $t100;
$t101 = __loadI64($l11 + 320);
$l30 = $t101;
$l13 = $l30;
$t102 = __loadI32($l11 + 312);
$l19 = $t102;
$l15 = $l19;
$t103 = __loadI64($l11 + 880);
$l12 = $t103;
$t104 = __loadI64($l11 + 872);
$t105 = (((int)((((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t104) === 0))) === 0);
if ($t105) { break 4; }
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l12 === $l16);
if ($t106) { break 6; }
$t107 = __loadI64($l11 + 584);
$t108 = __ltu64(255, $t107);
if ($t108) { break 6; }
$l29 = __add64($l12, 1);
$l17 = ($l14 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l13 = $l30;
$l15 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l13 === 0);
if ($t109) { break 2; }
$t110 = __loadI64($l11 + 584);
$t111 = __ltu64(255, $t110);
if ($t111) { break 2; }
F2349::run(($l11 + 120) & 0xFFFFFFFF, $l17, $l15);
$t112 = __loadI64($l11 + 136);
$l12 = $t112;
__storeI64($l11 + 544, $l12);
$t113 = __loadI64($l11 + 128);
$l28 = $t113;
__storeI64($l11 + 536, $l28);
$t114 = __loadI64($l11 + 120);
__storeI64($l11 + 528, $t114);
do {
do {
$t115 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l28) === 0);
if ($t115) { break 1; }
$t116 = F74::run(($l11 + 576) & 0xFFFFFFFF, 24, 2084747895);
$l7 = $t116;
$t117 = __loadI64($l11 + 544);
__storeI64($l7 + 16, $t117);
$t118 = __loadI64($l11 + 536);
__storeI64($l7 + 8, $t118);
$t119 = __loadI64($l11 + 528);
__storeI64($l7, $t119);
break 2;
} while (false);
$t120 = ($l12 < 1);
if ($t120) { break 1; }
F64::run(($l11 + 528) & 0xFFFFFFFF);
} while (false);
$l13 = __add64($l13, -1);
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = $l29;
continue 1;
}
} while (false);
$t121 = __loadI64($l11 + 880);
$t122 = ($t121 < 1);
if ($t122) { break 2; }
} while (false);
F64::run(($l11 + 864) & 0xFFFFFFFF);
} while (false);
do {
do {
$t123 = __loadI64($l11 + 848);
$l12 = $t123;
$t124 = ($l12 === 0);
if ($t124) { break 1; }
$t125 = __loadI64($l9 + 8);
$t126 = !__ltu64($t125, $l8);
if ($t126) { break 2; }
$t127 = __loadI32($l11 + 840);
$l15 = $t127;
F642::run($l11, $l15, $l12);
$t128 = __loadI64($l11 + 16);
$l12 = $t128;
__storeI64($l11 + 424, $l12);
$t129 = __loadI64($l11 + 8);
__storeI64($l11 + 416, $t129);
$t130 = __loadI64($l11);
__storeI64($l11 + 408, $t130);
do {
$t131 = __loadI64($l11 + 856);
$t132 = ($t131 === 0);
if ($t132) { break 1; }
F85::run($l15);
} while (false);
F2300::run(($l11 + 480) & 0xFFFFFFFF, ($l11 + 408) & 0xFFFFFFFF);
do {
$t133 = ($l12 < 1);
if ($t133) { break 1; }
F64::run(($l11 + 408) & 0xFFFFFFFF);
} while (false);
$t134 = __loadI32($l4);
$t135 = __loadI64($l4 + 8);
$l12 = $t135;
F2348::run($l21, $l16, ($l11 + 480) & 0xFFFFFFFF, $l2, $l3, (($l12 === 0)) ? 1298624 : $t134, $l12, $l9, $l10);
$t136 = __loadI32($l11 + 480);
$t137 = __loadI64($l11 + 488);
$t138 = __loadI64($l11 + 496);
F254::run($t136, $t137, $t138);
break 10;
} while (false);
$t139 = __loadI64($l11 + 856);
$t140 = ($t139 === 0);
if ($t140) { break 9; }
$t141 = __loadI6432U($l11 + 840);
F85::run($t141);
break 9;
} while (false);
$t142 = __loadI64($l11 + 856);
$t143 = ($t142 === 0);
if ($t143) { break 8; }
$t144 = __loadI6432U($l11 + 840);
F85::run($t144);
break 8;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t145 = ($l13 === 0);
if ($t145) { break 2; }
$t146 = __loadI64($l11 + 584);
$t147 = __ltu64(255, $t146);
if ($t147) { break 2; }
F2349::run(($l11 + 144) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, $l15);
$t148 = __loadI64($l11 + 160);
$l12 = $t148;
__storeI64($l11 + 568, $l12);
$t149 = __loadI64($l11 + 152);
$l28 = $t149;
__storeI64($l11 + 560, $l28);
$t150 = __loadI64($l11 + 144);
__storeI64($l11 + 552, $t150);
do {
do {
$t151 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l28) === 0);
if ($t151) { break 1; }
$t152 = F74::run(($l11 + 576) & 0xFFFFFFFF, 24, 2084747895);
$l7 = $t152;
$t153 = __loadI64($l11 + 568);
__storeI64($l7 + 16, $t153);
$t154 = __loadI64($l11 + 560);
__storeI64($l7 + 8, $t154);
$t155 = __loadI64($l11 + 552);
__storeI64($l7, $t155);
break 2;
} while (false);
$t156 = ($l12 < 1);
if ($t156) { break 1; }
F64::run(($l11 + 552) & 0xFFFFFFFF);
} while (false);
$l13 = __add64($l13, -1);
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l19, $l30, $l31);
do {
do {
$t157 = __loadI64($l11 + 584);
$l12 = $t157;
$t158 = ($l12 === 0);
if ($t158) { break 1; }
$t159 = __loadI64($l9 + 8);
$t160 = !__ltu64($t159, $l8);
if ($t160) { break 2; }
F2298::run(($l11 + 576) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
$t161 = __loadI32($l11 + 576);
$t162 = __loadI64($l11 + 584);
$t163 = __loadI64($l11 + 592);
F347::run($t161, $t162, $t163);
$t164 = __loadI64($l11 + 808);
$t165 = ($t164 < 1);
if ($t165) { break 6; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 6;
} while (false);
$t166 = __loadI32($l11 + 576);
$t167 = __loadI64($l11 + 592);
F347::run($t166, 0, $t167);
$t168 = __loadI64($l11 + 808);
$t169 = ($t168 < 1);
if ($t169) { break 5; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 5;
} while (false);
$t170 = __loadI32($l11 + 576);
$t171 = __loadI64($l11 + 592);
F347::run($t170, $l12, $t171);
$t172 = __loadI64($l11 + 808);
$t173 = ($t172 < 1);
if ($t173) { break 4; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t174 = ($l13 < 1);
if ($t174) { break 1; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
$t175 = __loadI64($l11 + 832);
$l12 = $t175;
} while (false);
$t176 = ($l12 < 1);
if ($t176) { break 3; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
break 3;
} while (false);
F67::run(($l11 + 96) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, 0, $l12);
$t177 = __loadI64($l11 + 112);
$l30 = $t177;
__storeI64($l11 + 952, $l30);
$t178 = __loadI64($l11 + 104);
__storeI64($l11 + 944, $t178);
$t179 = __loadI64($l11 + 96);
__storeI64($l11 + 936, $t179);
F831::run(($l11 + 72) & 0xFFFFFFFF, ($l11 + 936) & 0xFFFFFFFF);
$t180 = __loadI64($l11 + 88);
$l28 = $t180;
$t181 = __loadI64($l11 + 80);
$l29 = $t181;
$t182 = __loadI32($l11 + 76);
$l7 = $t182;
$t183 = __loadI32($l11 + 72);
$l15 = $t183;
do {
$t184 = ($l30 < 1);
if ($t184) { break 1; }
F64::run(($l11 + 936) & 0xFFFFFFFF);
} while (false);
F67::run(($l11 + 48) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l12, $l13);
$t185 = __loadI64($l11 + 64);
$l12 = $t185;
__storeI64($l11 + 928, $l12);
$t186 = __loadI64($l11 + 56);
__storeI64($l11 + 920, $t186);
$t187 = __loadI64($l11 + 48);
__storeI64($l11 + 912, $t187);
F65::run(($l11 + 24) & 0xFFFFFFFF, ($l11 + 912) & 0xFFFFFFFF);
$t188 = __loadI64($l11 + 40);
$l13 = $t188;
$t189 = __loadI64($l11 + 32);
$l30 = $t189;
$t190 = __loadI32($l11 + 28);
$l17 = $t190;
$t191 = __loadI32($l11 + 24);
$l19 = $t191;
do {
$t192 = ($l12 < 1);
if ($t192) { break 1; }
F64::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t193 = __loadI64($l11 + 832);
$t194 = ($t193 < 1);
if ($t194) { break 1; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 772, $l7);
__storeI32($l11 + 768, $l15);
__storeI64($l11 + 760, $l13);
__storeI64($l11 + 752, $l30);
__storeI32($l11 + 748, $l17);
__storeI32($l11 + 744, $l19);
__storeI64($l11 + 784, $l28);
__storeI64($l11 + 776, $l29);
$l7 = 0;
do {
$l17 = (int)(($l28 < -6917529027641081856));
$l12 = __add64((($l17) ? ((__shru64($l28, 56)) & 31) : $l29), -6);
$t195 = __ltu64(4, $l12);
if ($t195) { break 1; }
do {
do {
do {
$t196 = ($l12 & 0xFFFFFFFF);
if ($t196 === 0) { break 1; } elseif ($t196 === 1) { break 4; } elseif ($t196 === 2) { break 4; } elseif ($t196 === 3) { break 3; } elseif ($t196 === 4) { break 2; } else { break 1; }
} while (false);
$t197 = F21::run(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1060138, 6);
$t198 = $t197;
if ($t198) { break 3; }
do {
$t199 = ($l28 < 1);
if ($t199) { break 1; }
F64::run(($l11 + 768) & 0xFFFFFFFF);
} while (false);
$t200 = F1871::run(($l11 + 744) & 0xFFFFFFFF, $l5, $l6);
$l15 = $t200;
do {
$t201 = __loadI64($l11 + 760);
$t202 = ($t201 < 1);
if ($t202) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
do {
$t203 = (($l15 & 1) === 0);
if ($t203) { break 1; }
F2298::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
$t204 = __loadI64($l11 + 808);
$t205 = ($t204 < 1);
if ($t205) { break 6; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 6;
} while (false);
$t206 = __loadI64($l11 + 808);
$t207 = ($t206 < 1);
if ($t207) { break 5; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 5;
} while (false);
$t208 = F21::run(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1053671, 10);
$l7 = (int)(($t208 === 0));
break 2;
} while (false);
$t209 = F21::run(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1052360, 9);
$t210 = $t209;
if ($t210) { break 1; }
do {
$t211 = ($l28 < 1);
if ($t211) { break 1; }
F64::run(($l11 + 768) & 0xFFFFFFFF);
} while (false);
$t212 = F1779::run(($l11 + 744) & 0xFFFFFFFF);
$l15 = $t212;
do {
$t213 = __loadI64($l11 + 760);
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
do {
$t215 = (($l15 & 1) === 0);
if ($t215) { break 1; }
F2298::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
$t216 = __loadI64($l11 + 808);
$t217 = ($t216 < 1);
if ($t217) { break 4; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 4;
} while (false);
$t218 = __loadI64($l11 + 808);
$t219 = ($t218 < 1);
if ($t219) { break 3; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t220 = ($l28 < 1);
if ($t220) { break 1; }
F64::run(($l11 + 768) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t221 = ($l7 === 0);
if ($t221) { break 1; }
F1345::run(($l11 + 696) & 0xFFFFFFFF, ($l11 + 744) & 0xFFFFFFFF);
do {
$t222 = __loadI64($l11 + 760);
$t223 = ($t222 < 1);
if ($t223) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
$t224 = __loadI64($l27);
$l28 = $t224;
__storeI64($l27, 0);
$t225 = __loadI64($l27 + 8);
$l13 = $t225;
__storeI64($l27 + 8, 0);
$t226 = __loadI64($l27 + 16);
$l12 = $t226;
__storeI64($l27 + 16, 0);
$t227 = __loadI64($l11 + 712);
__storeI64($l11 + 688, $t227);
$t228 = __loadI64($l11 + 704);
__storeI64($l11 + 680, $t228);
$t229 = __loadI64($l11 + 696);
__storeI64($l11 + 672, $t229);
__storeI64($l11 + 696, 0);
__storeI64($l11 + 704, 0);
__storeI64($l11 + 712, 0);
__storeI64($l11 + 648, $l28);
__storeI64($l11 + 656, $l13);
__storeI64($l11 + 664, $l12);
$t230 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l13) === 0);
if ($t230) { break 2; }
$t231 = __loadI64($l11 + 648);
__storeI64($l26, $t231);
$t232 = __loadI64($l11 + 656);
__storeI64($l26 + 8, $t232);
$t233 = __loadI64($l11 + 664);
__storeI64($l26 + 16, $t233);
$t234 = __loadI64($l11 + 688);
__storeI64($l11 + 352, $t234);
$t235 = __loadI64($l11 + 680);
__storeI64($l11 + 344, $t235);
$t236 = __loadI64($l11 + 672);
__storeI64($l11 + 336, $t236);
$t237 = F74::run($l4, 48, 2084747895);
__copy($__bloodpdfEngineM, $t237, ($l11 + 336) & 0xFFFFFFFF, 48);
F2298::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
do {
$t238 = __loadI64($l11 + 808);
$t239 = ($t238 < 1);
if ($t239) { break 1; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
} while (false);
$t240 = __loadI64($l4 + 8);
$l12 = $t240;
$t241 = ($l12 === 0);
if ($t241) { break 3; }
$l12 = __add64($l12, -1);
__storeI64($l4 + 8, $l12);
$t242 = __loadI32($l4);
__copy($__bloodpdfEngineM, ($l11 + 600) & 0xFFFFFFFF, ($t242 + (__mul32((($l12 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
break 4;
} while (false);
do {
$t243 = __loadI64($l11 + 760);
$t244 = ($t243 < 1);
if ($t244) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
$t245 = __loadI64($l11 + 808);
$t246 = ($t245 < 1);
if ($t246) { break 5; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t247 = ($l12 < 1);
if ($t247) { break 1; }
F64::run(($l11 + 648) & 0xFFFFFFFF);
} while (false);
do {
$t248 = __loadI64($l11 + 688);
$t249 = ($t248 < 1);
if ($t249) { break 1; }
F64::run(($l11 + 672) & 0xFFFFFFFF);
} while (false);
$t250 = __loadI64($l11 + 808);
$t251 = ($t250 < 1);
if ($t251) { break 4; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI64($l25, 0);
__storeI64($l25 + 8, 0);
__storeI32($l25 + 16, 0);
__storeI64($l24, 0);
__storeI64($l24 + 8, 0);
__storeI32($l24 + 16, 0);
__storeI32($l11 + 600, 1097345);
__storeI32($l11 + 624, 1097345);
} while (false);
F2299::run(($l11 + 600) & 0xFFFFFFFF);
break 2;
} while (false);
F67::run(($l11 + 264) & 0xFFFFFFFF, $l1, $l13, $l20);
$t252 = __loadI64($l11 + 280);
$l12 = $t252;
__storeI64($l11 + 520, $l12);
$t253 = __loadI64($l11 + 272);
$l13 = $t253;
__storeI64($l11 + 512, $l13);
$t254 = __loadI32($l11 + 268);
__storeI32($l11 + 508, $t254);
$t255 = __loadI32($l11 + 264);
$l15 = $t255;
__storeI32($l11 + 504, $l15);
$l7 = (int)(($l12 < -6917529027641081856));
F98::run(($l11 + 840) & 0xFFFFFFFF, ($l7) ? (($l11 + 504) & 0xFFFFFFFF) : $l15, ($l7) ? ((__shru64($l12, 56)) & 31) : $l13);
do {
$t256 = __loadI64($l11 + 520);
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l11 + 504) & 0xFFFFFFFF);
} while (false);
F99::run(($l11 + 840) & 0xFFFFFFFF, 59);
} while (false);
$t258 = __loadI64($l9 + 8);
$t259 = __ltu64($t258, $l8);
if ($t259) { continue 1; }
break;
}
do {
$t260 = __loadI64($l11 + 856);
$t261 = ($t260 === 0);
if ($t261) { break 1; }
$t262 = __loadI6432U($l11 + 840);
F85::run($t262);
} while (false);
$t263 = __loadI64($l11 + 880);
$t264 = ($t263 < 1);
if ($t264) { break 1; }
F64::run(($l11 + 864) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 960) & 0xFFFFFFFF;
}
}
