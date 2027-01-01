<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1023 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 528) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 312) & 0xFFFFFFFF, 0, 48);
F65::run(($l3 + 200) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 216);
__storeI64($l3 + 792, $t0);
$t1 = __loadI64($l3 + 208);
__storeI64($l3 + 784, $t1);
$t2 = __loadI64($l3 + 200);
__storeI64($l3 + 776, $t2);
F829::run(($l3 + 176) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 192);
$l5 = $t3;
__storeI64($l3 + 768, $l5);
$t4 = __loadI64($l3 + 184);
$l6 = $t4;
__storeI64($l3 + 760, $l6);
$t5 = __loadI32($l3 + 180);
__storeI32($l3 + 756, $t5);
$t6 = __loadI32($l3 + 176);
$l1 = $t6;
__storeI32($l3 + 752, $l1);
do {
$l7 = (int)(($l5 < -6917529027641081856));
$t7 = ((($l7) ? ((__shru64($l5, 56)) & 31) : $l6) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l7) ? (($l3 + 752) & 0xFFFFFFFF) : $l1));
$l4 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 752) & 0xFFFFFFFF);
} while (false);
do {
do {
$t10 = ($l4 === 0);
if ($t10) { break 1; }
do {
$t11 = __loadI64($l3 + 792);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 776) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
$t13 = __loadI64($l0 + 2088);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l4);
F85::run($t15);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
$t16 = __loadI64($l0 + 2064);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadI6432U($l4);
F85::run($t18);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t19 = __loadI32($l0 + 2168);
$t20 = __loadI64($l0 + 2176);
$t21 = __loadI64($l0 + 2184);
F1024::run($t19, $t20, $t21);
__storeI64($l0 + 2184, 0);
__storeI64($l0 + 2176, 0);
__storeI64($l0 + 2168, 0);
$l4 = 1;
break 2;
} while (false);
do {
do {
do {
do {
$t22 = F344::run(($l3 + 776) & 0xFFFFFFFF, 1235224);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = F344::run(($l3 + 776) & 0xFFFFFFFF, 1235656);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
F970::run(($l3 + 288) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, 47);
do {
$t26 = __loadI64($l3 + 792);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l3 + 776) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
do {
$t28 = __loadI64($l3 + 296);
$l8 = $t28;
$t29 = ($l8 === 0);
if ($t29) { break 1; }
$t30 = __loadI64($l3 + 304);
$l9 = $t30;
$t31 = __loadI32($l3 + 288);
$l10 = $t31;
F65::run(($l3 + 56) & 0xFFFFFFFF, $l10);
__storeI64($l3 + 704, 0);
__storeI64($l3 + 712, 0);
__storeI64($l3 + 720, 0);
__storeI64($l3 + 680, 0);
__storeI64($l3 + 688, 0);
__storeI64($l3 + 696, 0);
$t32 = __loadI64($l3 + 72);
$l6 = $t32;
__storeI64($l3 + 744, $l6);
$t33 = __loadI64($l3 + 64);
$l11 = $t33;
__storeI64($l3 + 736, $l11);
$t34 = __loadI64($l3 + 56);
__storeI64($l3 + 728, $t34);
$l11 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l11;
$l12 = ($l3 + 632) & 0xFFFFFFFF;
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
$t35 = !__ltu64($l5, $l11);
if ($t35) { break 1; }
$t36 = __loadI32($l3 + 728);
$t37 = __loadI64($l3 + 744);
$l13 = $t37;
$l14 = (((($l13 < -6917529027641081856)) ? (($l3 + 728) & 0xFFFFFFFF) : $t36) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = ($l14 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l14;
$l1 = $l15;
$l6 = $l5;
$t38 = ($l11 === $l6);
if ($t38) { break 2; }
$l5 = __add64($l6, 1);
do {
$t39 = __loadI328U($l4);
$l7 = $t39;
$t40 = ($l7 > 32);
if ($t40) { break 1; }
$l15 = ($l1 + 1) & 0xFFFFFFFF;
$l14 = ($l4 + 1) & 0xFFFFFFFF;
$t41 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t41) { continue 2; }
} while (false);
break;
}
$t42 = ($l7 === 34);
if ($t42) { break 5; }
$t43 = ($l7 === 39);
if ($t43) { break 5; }
$t44 = ($l7 !== 91);
if ($t44) { break 10; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t45 = __ltu64($l6, $l11);
if ($t45) { break 1; }
$l5 = $l11;
break 2;
} while (false);
$t46 = __loadI328U($l4);
$t47 = ($t46 !== 93);
if ($t47) { break 2; }
$l5 = $l6;
} while (false);
$l5 = __add64($l5, (((int)(__ltu64($l6, $l11)))));
continue 13;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$t48 = ($l13 >= 1);
if ($t48) { break 2; }
break 3;
} while (false);
$t49 = __loadI64($l3 + 744);
$t50 = ($t49 < 1);
if ($t50) { break 2; }
} while (false);
F64::run(($l3 + 728) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t51 = __loadI64($l3 + 712);
$l5 = $t51;
$t52 = ($l5 === 0);
if ($t52) { break 1; }
$t53 = __loadI32($l3 + 704);
$t54 = F1037::run($t53, $l5);
$t55 = (($t54 & 1) === 0);
if ($t55) { break 1; }
$t56 = __loadI32($l0 + 2168);
$t57 = __loadI64($l0 + 2176);
$t58 = __loadI64($l0 + 2184);
F1024::run($t56, $t57, $t58);
$t59 = __loadI64($l3 + 720);
__storeI64($l0 + 2184, $t59);
$t60 = __loadI64($l3 + 712);
__storeI64($l0 + 2176, $t60);
$t61 = __loadI64($l3 + 704);
__storeI64($l0 + 2168, $t61);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
$t62 = __loadI64($l0 + 2088);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$t64 = __loadI6432U($l4);
F85::run($t64);
} while (false);
$t65 = __loadI64($l3 + 696);
__storeI64($l4 + 16, $t65);
$t66 = __loadI64($l3 + 688);
__storeI64($l4 + 8, $t66);
$t67 = __loadI64($l3 + 680);
__storeI64($l4, $t67);
__storeI3216($l0 + 3077, 0);
$t68 = ($l8 === 1);
if ($t68) { break 2; }
F1054::run(($l3 + 528) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF, $l2);
F347::run($l10, $l8, $l9);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
$l1 = ((($l3 + 528) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
do {
$t69 = __loadI64($l0 + 2064);
$t70 = ($t69 === 0);
if ($t70) { break 1; }
$t71 = __loadI6432U($l4);
F85::run($t71);
} while (false);
$t72 = __loadI64($l3 + 544);
__storeI64($l4 + 16, $t72);
$t73 = __loadI64($l3 + 536);
__storeI64($l4 + 8, $t73);
$t74 = __loadI64($l3 + 528);
__storeI64($l4, $t74);
$t75 = __loadI32($l0 + 2096);
$t76 = __loadI64($l0 + 2104);
$t77 = __loadI64($l0 + 2112);
F1024::run($t75, $t76, $t77);
$t78 = __loadI64($l1 + 16);
__storeI64($l0 + 2112, $t78);
$t79 = __loadI64($l1 + 8);
__storeI64($l0 + 2104, $t79);
$t80 = __loadI64($l1);
__storeI64($l0 + 2096, $t80);
break 3;
} while (false);
do {
$t81 = __loadI64($l3 + 696);
$t82 = ($t81 === 0);
if ($t82) { break 1; }
$t83 = __loadI6432U($l3 + 680);
F85::run($t83);
} while (false);
$t84 = __loadI32($l3 + 704);
$t85 = __loadI64($l3 + 720);
F1024::run($t84, $l5, $t85);
break 4;
} while (false);
F347::run($l10, 1, $l9);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
$t86 = __loadI64($l0 + 2064);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$t88 = __loadI6432U($l4);
F85::run($t88);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t89 = __loadI32($l0 + 2096);
$t90 = __loadI64($l0 + 2104);
$t91 = __loadI64($l0 + 2112);
F1024::run($t89, $t90, $t91);
__storeI64($l0 + 2112, 0);
__storeI64($l0 + 2104, 0);
__storeI64($l0 + 2096, 0);
} while (false);
$t92 = __loadI32($l0 + 2120);
$t93 = __loadI64($l0 + 2128);
$t94 = __loadI64($l0 + 2136);
F1024::run($t92, $t93, $t94);
__storeI64($l0 + 2136, 0);
__storeI64($l0 + 2128, 0);
__storeI64($l0 + 2120, 0);
$l4 = 1;
break 12;
} while (false);
$l13 = (__ltu64($l5, $l11)) ? $l11 : $l5;
$l6 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t95 = !__ltu64($l6, $l11);
if ($t95) { break 1; }
$t96 = __loadI328U($l1);
$t97 = ($t96 !== $l7);
if ($t97) { break 2; }
$l13 = $l6;
} while (false);
F67::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 728) & 0xFFFFFFFF, $l5, $l13);
$t98 = __loadI64($l3 + 48);
__storeI64($l3 + 672, $t98);
$t99 = __loadI64($l3 + 40);
__storeI64($l3 + 664, $t99);
$t100 = __loadI64($l3 + 32);
__storeI64($l3 + 656, $t100);
F1038::run(($l3 + 624) & 0xFFFFFFFF, ($l3 + 656) & 0xFFFFFFFF);
do {
$t101 = __loadI64($l3 + 672);
$t102 = ($t101 < 1);
if ($t102) { break 1; }
F64::run(($l3 + 656) & 0xFFFFFFFF);
} while (false);
$t103 = __loadI328U($l3 + 624);
$t104 = ($t103 === 0);
if ($t104) { break 3; }
$t105 = F74::run(($l3 + 704) & 0xFFFFFFFF, 24, 219832361);
$l4 = $t105;
$t106 = __loadI64($l12 + 16);
__storeI64($l4 + 16, $t106);
$t107 = __loadI64($l12 + 8);
__storeI64($l4 + 8, $t107);
$t108 = __loadI64($l12);
__storeI64($l4, $t108);
$t109 = __loadI32($l3 + 728);
$t110 = __loadI64($l3 + 744);
$l1 = (int)(__ltu64($l6, $l11));
$l4 = (((((($t110 < -6917529027641081856)) ? (($l3 + 728) & 0xFFFFFFFF) : $t109) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l6 = __add64($l13, $l1);
$l5 = (__ltu64($l6, $l11)) ? $l11 : $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t111 = ($l5 === $l6);
if ($t111) { break 8; }
do {
$t112 = __loadI328U($l4);
$l1 = $t112;
$t113 = ($l1 > 32);
if ($t113) { break 1; }
$t114 = (((((__shru64(4294981120, $l1)) & 0xFFFFFFFF)) & 1) === 0);
if ($t114) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$t115 = ($l1 === 34);
if ($t115) { break 6; }
$t116 = ($l1 === 39);
if ($t116) { break 6; }
$t117 = ($l1 === 91);
if ($t117) { break 6; }
$l13 = (__ltu64($l6, $l11)) ? $l11 : $l6;
$l1 = 0;
$l5 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t118 = __ltu64($l5, $l11);
if ($t118) { break 1; }
$l5 = $l13;
break 7;
} while (false);
do {
do {
do {
do {
$t119 = __loadI328U($l4);
$l7 = $t119;
$t120 = ($l7 !== 40);
if ($t120) { break 1; }
$l7 = ($l1 + 1) & 0xFFFFFFFF;
$t121 = (__s32($l7) < __s32($l1));
if ($t121) { break 2; }
$l1 = $l7;
break 4;
} while (false);
do {
$t122 = ($l7 !== 41);
if ($t122) { break 1; }
$t123 = (__s32($l1) > __s32(0));
if ($t123) { break 3; }
} while (false);
$t124 = $l1;
if ($t124) { break 3; }
do {
$t125 = ($l7 > 32);
if ($t125) { break 1; }
$t126 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t126) { break 10; }
} while (false);
$t127 = ($l7 === 34);
if ($t127) { break 9; }
$t128 = ($l7 === 39);
if ($t128) { break 9; }
$l1 = 0;
$t129 = ($l7 === 91);
if ($t129) { break 9; }
break 3;
} while (false);
F45::run(109916180, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
do {
$t130 = __loadI64($l3 + 696);
$t131 = ($t130 === 0);
if ($t131) { break 1; }
$t132 = __loadI6432U($l3 + 680);
F85::run($t132);
} while (false);
$t133 = __loadI32($l3 + 704);
$t134 = __loadI64($l3 + 712);
$t135 = __loadI64($l3 + 720);
F1024::run($t133, $t134, $t135);
$t136 = __loadI64($l3 + 744);
$t137 = ($t136 < 1);
if ($t137) { break 1; }
F64::run(($l3 + 728) & 0xFFFFFFFF);
} while (false);
F347::run($l10, $l8, $l9);
break 8;
} while (false);
F67::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 728) & 0xFFFFFFFF, $l6, $l5);
$t138 = __loadI64($l3 + 24);
__storeI64($l3 + 616, $t138);
$t139 = __loadI64($l3 + 16);
__storeI64($l3 + 608, $t139);
$t140 = __loadI64($l3 + 8);
__storeI64($l3 + 600, $t140);
F1025::run(($l3 + 576) & 0xFFFFFFFF, ($l3 + 600) & 0xFFFFFFFF, $l2);
do {
$t141 = __loadI64($l3 + 616);
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l3 + 600) & 0xFFFFFFFF);
} while (false);
do {
$t143 = __loadI64($l3 + 584);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$t145 = __loadI32($l3 + 576);
$l4 = $t145;
__copy($__bloodpdfEngineM, ($l3 + 224) & 0xFFFFFFFF, $l4, 64);
do {
$t146 = __loadI64($l3 + 592);
$t147 = ($t146 === 0);
if ($t147) { break 1; }
F85::run($l4);
} while (false);
$t148 = F68::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361);
__copy($__bloodpdfEngineM, $t148, ($l3 + 224) & 0xFFFFFFFF, 64);
continue 5;
} while (false);
do {
$t149 = __loadI64($l3 + 592);
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l3 + 576);
F85::run($t151);
} while (false);
$t152 = F742::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361);
$l4 = $t152;
__fill($__bloodpdfEngineM, $l4, 0, 64);
__storeI3216($l4 + 54, 257);
$t153 = __loadI64($l3 + 688);
__storeI64($l3 + 688, __add64($t153, 1));
continue 4;
} while (false);
$l5 = $l6;
} while (false);
$t154 = F742::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361);
$l4 = $t154;
__fill($__bloodpdfEngineM, $l4, 0, 64);
__storeI3216($l4 + 54, 257);
$t155 = __loadI64($l3 + 688);
__storeI64($l3 + 688, __add64($t155, 1));
continue 2;
} while (false);
$l5 = __add64($l6, 1);
continue 1;
}
} while (false);
F48::run(109916180, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F970::run(($l3 + 504) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, 47);
do {
$t156 = __loadI64($l3 + 792);
$t157 = ($t156 < 1);
if ($t157) { break 1; }
F64::run(($l3 + 776) & 0xFFFFFFFF);
} while (false);
$t158 = __loadI32($l3 + 504);
$l4 = $t158;
$t159 = __loadI64($l3 + 512);
$l5 = $t159;
$t160 = ($l5 === 2);
if ($t160) { break 2; }
$t161 = __loadI64($l3 + 520);
F347::run($l4, $l5, $t161);
} while (false);
$l4 = 0;
break 2;
} while (false);
F65::run(($l3 + 152) & 0xFFFFFFFF, $l4);
$t162 = __loadI64($l3 + 168);
$l11 = $t162;
__storeI64($l3 + 496, $l11);
$t163 = __loadI64($l3 + 160);
__storeI64($l3 + 488, $t163);
$t164 = __loadI64($l3 + 152);
__storeI64($l3 + 480, $t164);
F65::run(($l3 + 128) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t165 = __loadI64($l3 + 144);
$l13 = $t165;
__storeI64($l3 + 472, $l13);
$t166 = __loadI64($l3 + 136);
__storeI64($l3 + 464, $t166);
$t167 = __loadI64($l3 + 128);
__storeI64($l3 + 456, $t167);
$t168 = __loadI64($l3 + 520);
F347::run($l4, 2, $t168);
F829::run(($l3 + 104) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF);
$t169 = __loadI64($l3 + 120);
$l5 = $t169;
__storeI64($l3 + 448, $l5);
$t170 = __loadI64($l3 + 112);
$l8 = $t170;
__storeI64($l3 + 440, $l8);
$t171 = __loadI32($l3 + 108);
__storeI32($l3 + 436, $t171);
$t172 = __loadI32($l3 + 104);
$l4 = $t172;
__storeI32($l3 + 432, $l4);
F829::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF);
$t173 = __loadI64($l3 + 96);
$l6 = $t173;
__storeI64($l3 + 424, $l6);
$t174 = __loadI64($l3 + 88);
$l9 = $t174;
__storeI64($l3 + 416, $l9);
$t175 = __loadI32($l3 + 84);
__storeI32($l3 + 412, $t175);
$t176 = __loadI32($l3 + 80);
$l1 = $t176;
__storeI32($l3 + 408, $l1);
do {
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l5, 56)) & 31) : $l8;
$t177 = ($l8 !== 7);
if ($t177) { break 1; }
$t178 = F21::run(($l7) ? (($l3 + 432) & 0xFFFFFFFF) : $l4, 1059442, 7);
$t179 = $t178;
if ($t179) { break 1; }
$l15 = 1;
break 2;
} while (false);
$l15 = 1;
$t180 = F66::run(($l3 + 432) & 0xFFFFFFFF, 1230544);
$t181 = $t180 & 1;
if ($t181) { break 1; }
$t182 = F66::run(($l3 + 432) & 0xFFFFFFFF, 1230616);
$l15 = $t182;
} while (false);
do {
do {
$l7 = (int)(($l6 < -6917529027641081856));
$l9 = ($l7) ? ((__shru64($l6, 56)) & 31) : $l9;
$t183 = ($l9 !== 7);
if ($t183) { break 1; }
$l14 = 1;
$t184 = F21::run(($l7) ? (($l3 + 408) & 0xFFFFFFFF) : $l1, 1059442, 7);
$t185 = ($t184 === 0);
if ($t185) { break 2; }
} while (false);
$l14 = 1;
$t186 = F66::run(($l3 + 408) & 0xFFFFFFFF, 1230544);
$t187 = $t186 & 1;
if ($t187) { break 1; }
$t188 = F66::run(($l3 + 408) & 0xFFFFFFFF, 1230616);
$l14 = $t188;
} while (false);
do {
do {
do {
do {
$t189 = (($l15 & 1) === 0);
if ($t189) { break 1; }
$t190 = ($l5 < 1);
if ($t190) { break 2; }
F64::run(($l3 + 432) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$t191 = ($l8 !== 4);
if ($t191) { break 1; }
$t192 = __loadI32(((($l5 < -6917529027641081856)) ? (($l3 + 432) & 0xFFFFFFFF) : $l4));
$l7 = (int)(($t192 === 1701736302));
} while (false);
do {
$t193 = ($l5 < 1);
if ($t193) { break 1; }
F64::run(($l3 + 432) & 0xFFFFFFFF);
} while (false);
$t194 = ($l7 === 0);
if ($t194) { break 2; }
} while (false);
do {
$t195 = ($l11 < 1);
if ($t195) { break 1; }
F64::run(($l3 + 480) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, 0, 48);
break 2;
} while (false);
F1054::run(($l3 + 360) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF, $l2);
$t196 = ($l11 <= 0);
if ($t196) { break 1; }
F64::run(($l3 + 480) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t197 = (($l14 & 1) === 0);
if ($t197) { break 1; }
$t198 = ($l6 < 1);
if ($t198) { break 2; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = 0;
do {
$t199 = ($l9 !== 4);
if ($t199) { break 1; }
$t200 = __loadI32(((($l6 < -6917529027641081856)) ? (($l3 + 408) & 0xFFFFFFFF) : $l1));
$l4 = (int)(($t200 === 1701736302));
} while (false);
do {
$t201 = ($l6 < 1);
if ($t201) { break 1; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
} while (false);
$t202 = ($l4 === 0);
if ($t202) { break 2; }
} while (false);
do {
$t203 = ($l13 < 1);
if ($t203) { break 1; }
F64::run(($l3 + 456) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 312) & 0xFFFFFFFF, 0, 48);
break 2;
} while (false);
F1054::run(($l3 + 312) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF, $l2);
$t204 = ($l13 <= 0);
if ($t204) { break 1; }
F64::run(($l3 + 456) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
$t205 = __loadI64($l0 + 2088);
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadI6432U($l4);
F85::run($t207);
} while (false);
$l1 = ((($l3 + 312) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l7 = ((($l3 + 360) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l15 = $l15 & 1;
$l14 = $l14 & 1;
$t208 = __loadI64($l3 + 376);
__storeI64($l4 + 16, $t208);
$t209 = __loadI64($l3 + 368);
__storeI64($l4 + 8, $t209);
$t210 = __loadI64($l3 + 360);
__storeI64($l4, $t210);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
$t211 = __loadI64($l0 + 2064);
$t212 = ($t211 === 0);
if ($t212) { break 1; }
$t213 = __loadI6432U($l4);
F85::run($t213);
} while (false);
$t214 = __loadI64($l3 + 328);
__storeI64($l4 + 16, $t214);
$t215 = __loadI64($l3 + 320);
__storeI64($l4 + 8, $t215);
$t216 = __loadI64($l3 + 312);
__storeI64($l4, $t216);
$t217 = __loadI32($l0 + 2120);
$t218 = __loadI64($l0 + 2128);
$t219 = __loadI64($l0 + 2136);
F1024::run($t217, $t218, $t219);
$t220 = __loadI64($l7 + 16);
__storeI64($l0 + 2136, $t220);
$t221 = __loadI64($l7 + 8);
__storeI64($l0 + 2128, $t221);
$t222 = __loadI64($l7);
__storeI64($l0 + 2120, $t222);
$t223 = __loadI32($l0 + 2096);
$t224 = __loadI64($l0 + 2104);
$t225 = __loadI64($l0 + 2112);
F1024::run($t223, $t224, $t225);
__storeI328($l0 + 3078, $l15);
__storeI328($l0 + 3077, $l14);
$t226 = __loadI64($l1 + 16);
__storeI64($l0 + 2112, $t226);
$t227 = __loadI64($l1 + 8);
__storeI64($l0 + 2104, $t227);
$t228 = __loadI64($l1);
__storeI64($l0 + 2096, $t228);
$t229 = __loadI32($l0 + 2168);
$t230 = __loadI64($l0 + 2176);
$t231 = __loadI64($l0 + 2184);
F1024::run($t229, $t230, $t231);
__storeI64($l0 + 2184, 0);
__storeI64($l0 + 2176, 0);
__storeI64($l0 + 2168, 0);
$l4 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 800) & 0xFFFFFFFF;
return $l4;
}
}
