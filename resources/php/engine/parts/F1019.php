<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1019 {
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
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 256) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 272);
__storeI64($l4 + 648, $t0);
$t1 = __loadI64($l4 + 264);
__storeI64($l4 + 640, $t1);
$t2 = __loadI64($l4 + 256);
__storeI64($l4 + 632, $t2);
F829::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 248);
$l5 = $t3;
__storeI64($l4 + 624, $l5);
$t4 = __loadI64($l4 + 240);
$l6 = $t4;
__storeI64($l4 + 616, $l6);
$t5 = __loadI32($l4 + 236);
__storeI32($l4 + 612, $t5);
$t6 = __loadI32($l4 + 232);
$l7 = $t6;
__storeI32($l4 + 608, $l7);
$l1 = 0;
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t7 = ((($l8) ? ((__shru64($l5, 56)) & 31) : $l6) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l8) ? (($l4 + 608) & 0xFFFFFFFF) : $l7));
$l1 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$l8 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t10 = ($l1 === 0);
if ($t10) { break 1; }
do {
$t11 = __loadI64($l4 + 648);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t13 = __loadI64($l4 + 648);
$l5 = $t13;
$t14 = __loadI64($l4 + 640);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t14;
$t15 = ($l6 !== 0);
if ($t15) { break 1; }
do {
$t16 = ($l5 < 1);
if ($t16) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l4 + 600, 0);
__storeI64($l4 + 592, 0);
__storeI64($l4 + 584, 0);
$l5 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t17 = !__ltu64($l5, $l6);
if ($t17) { break 1; }
$t18 = __loadI32($l4 + 632);
$t19 = __loadI64($l4 + 648);
$l10 = $t19;
$l1 = (((($l10 < -6917529027641081856)) ? (($l4 + 632) & 0xFFFFFFFF) : $t18) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === $l5);
if ($t20) { break 2; }
$t21 = __loadI648U($l1);
$l11 = $t21;
$t22 = __ltu64(32, $l11);
if ($t22) { break 3; }
$t23 = (((((__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0);
if ($t23) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t24 = ($l10 >= 1);
if ($t24) { break 4; }
break 5;
} while (false);
$t25 = __loadI64($l4 + 592);
$t26 = __ltu64(31, $t25);
if ($t26) { break 2; }
$l10 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l11 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = (int)(!__ltu64($l11, $l6));
$t27 = $l12;
if ($t27) { break 8; }
$t28 = __loadI328U($l1);
$l7 = $t28;
$t29 = ($l7 === 40);
if ($t29) { break 7; }
do {
$t30 = ($l7 > 32);
if ($t30) { break 1; }
$t31 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t31) { break 8; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$t32 = __loadI64($l4 + 648);
$t33 = ($t32 < 1);
if ($t33) { break 3; }
break 2;
} while (false);
$t34 = ($l10 < 1);
if ($t34) { break 3; }
} while (false);
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
$t35 = __loadI64($l4 + 592);
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
do {
$t37 = __loadI64($l4 + 600);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = __loadI6432U($l4 + 584);
F85::run($t39);
} while (false);
__storeI328($l0, 0);
break 5;
} while (false);
__storeI328($l0, 1);
$t40 = __loadI64($l4 + 584);
__storeI64($l8, $t40);
$t41 = __loadI64($l4 + 592);
__storeI64($l8 + 8, $t41);
$t42 = __loadI64($l4 + 600);
__storeI64($l8 + 16, $t42);
break 4;
} while (false);
$l10 = $l11;
} while (false);
F67::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF, $l5, $l10);
$t43 = __loadI64($l4 + 224);
$l5 = $t43;
__storeI64($l4 + 480, $l5);
$t44 = __loadI64($l4 + 216);
__storeI64($l4 + 472, $t44);
$t45 = __loadI64($l4 + 208);
__storeI64($l4 + 464, $t45);
F829::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
$t46 = __loadI64($l4 + 200);
$l11 = $t46;
__storeI64($l4 + 576, $l11);
$t47 = __loadI64($l4 + 192);
__storeI64($l4 + 568, $t47);
$t48 = __loadI64($l4 + 184);
__storeI64($l4 + 560, $t48);
do {
$t49 = ($l5 < 1);
if ($t49) { break 1; }
F64::run(($l4 + 464) & 0xFFFFFFFF);
} while (false);
do {
do {
$t50 = $l12;
if ($t50) { break 1; }
$t51 = __loadI32($l4 + 632);
$t52 = __loadI64($l4 + 648);
$l7 = (($t52 < -6917529027641081856)) ? (($l4 + 632) & 0xFFFFFFFF) : $t51;
$t53 = __loadI328U((($l7 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t54 = ($t53 === 40);
if ($t54) { break 2; }
} while (false);
do {
$t55 = ($l11 < 1);
if ($t55) { break 1; }
F64::run(($l4 + 560) & 0xFFFFFFFF);
} while (false);
do {
$t56 = __loadI64($l4 + 600);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
$t58 = __loadI6432U($l4 + 584);
F85::run($t58);
} while (false);
do {
$t59 = __loadI64($l4 + 648);
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
$l1 = 1;
$l10 = __add64($l10, 1);
$l5 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l1 === 0);
if ($t61) { break 2; }
$t62 = !__ltu64($l5, $l6);
if ($t62) { break 2; }
do {
do {
do {
$t63 = __loadI328U((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t64 = ($t63 + 4294967256) & 0xFFFFFFFF;
if ($t64 === 0) { break 1; } elseif ($t64 === 1) { break 2; } else { break 3; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t65 = $l1;
if ($t65) { break 2; }
F45::run(980890993, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = __add64($l5, (((int)(($l1 !== 0)))));
continue 1;
}
} while (false);
F67::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF, $l10, $l5);
$t66 = __loadI64($l4 + 176);
__storeI64($l4 + 456, $t66);
$t67 = __loadI64($l4 + 168);
__storeI64($l4 + 448, $t67);
$t68 = __loadI64($l4 + 160);
__storeI64($l4 + 440, $t68);
F65::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t69 = __loadI64($l4 + 152);
$l10 = $t69;
$t70 = __loadI64($l4 + 144);
$l13 = $t70;
$t71 = __loadI32($l4 + 140);
$l1 = $t71;
$t72 = __loadI32($l4 + 136);
$l7 = $t72;
do {
$t73 = __loadI64($l4 + 456);
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 552, $l10);
__storeI64($l4 + 544, $l13);
__storeI32($l4 + 540, $l1);
__storeI32($l4 + 536, $l7);
$l10 = ((int)(__ltu64($l5, $l6)));
$t75 = F63::run(1228456, ($l4 + 560) & 0xFFFFFFFF);
$l1 = $t75;
do {
$t76 = ($l11 < 1);
if ($t76) { break 1; }
F64::run(($l4 + 560) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, $l10);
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
do {
do {
do {
do {
do {
$t77 = $l1;
if ($t77 === 0) { break 1; } elseif ($t77 === 1) { break 1; } elseif ($t77 === 2) { break 1; } elseif ($t77 === 3) { break 1; } elseif ($t77 === 4) { break 1; } elseif ($t77 === 5) { break 1; } elseif ($t77 === 6) { break 1; } elseif ($t77 === 7) { break 3; } elseif ($t77 === 8) { break 4; } elseif ($t77 === 9) { break 2; } else { break 5; }
} while (false);
F65::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
$t78 = __loadI64($l4 + 80);
$l11 = $t78;
__storeI64($l4 + 696, $l11);
$t79 = __loadI64($l4 + 72);
$l10 = $t79;
__storeI64($l4 + 688, $l10);
$t80 = __loadI64($l4 + 64);
__storeI64($l4 + 680, $t80);
do {
$l10 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l10;
$t81 = ($l10 !== 0);
if ($t81) { break 1; }
$l10 = 1;
$l13 = 4607182418800017408;
$t82 = ($l11 < 1);
if ($t82) { break 18; }
F64::run(($l4 + 680) & 0xFFFFFFFF);
break 18;
} while (false);
$t83 = F830::run(($l4 + 680) & 0xFFFFFFFF, 1246304);
$t84 = $t83 & 1;
if ($t84) { break 15; }
F832::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 680) & 0xFFFFFFFF);
$t85 = __loadI64($l4 + 56);
$l13 = $t85;
$t86 = __loadI64($l4 + 48);
$l10 = $t86;
$t87 = __loadI64($l4 + 696);
$t88 = ($t87 >= 1);
if ($t88) { break 16; }
break 17;
} while (false);
F879::run(($l4 + 512) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
do {
$t89 = __loadI64($l4 + 552);
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, 0);
__storeI64($l4 + 488, 0);
$t91 = __loadI64($l4 + 528);
$l14 = $t91;
$t92 = __loadI64($l4 + 520);
$l13 = $t92;
$t93 = __loadI32($l4 + 512);
$l7 = $t93;
$l12 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l7 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l13 === $l11);
if ($t94) { break 3; }
F1026::run(($l4 + 120) & 0xFFFFFFFF, $l1, $l3);
do {
$t95 = __loadI64($l4 + 120);
$t96 = ($t95 !== 1);
if ($t96) { break 1; }
$t97 = __loadI64($l4 + 128);
$l10 = $t97;
$t98 = F74::run(($l4 + 488) & 0xFFFFFFFF, 8, 1961781987);
__storeI64($t98, $l10);
$l11 = __add64($l11, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t99 = F1044::run($l1, $l2);
$l10 = $t99;
$t100 = (($l10 & 255) !== 1);
if ($t100) { break 1; }
$l11 = __add64($l11, 1);
$l12 = ((__shru64($l10, 8)) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F347::run($l7, $l13, $l14);
do {
$t101 = __loadI64($l4 + 504);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
$t103 = __loadI6432U($l4 + 488);
F85::run($t103);
} while (false);
do {
$t104 = __loadI64($l4 + 600);
$t105 = ($t104 === 0);
if ($t105) { break 1; }
$t106 = __loadI6432U($l4 + 584);
F85::run($t106);
} while (false);
do {
$t107 = __loadI64($l4 + 648);
$t108 = ($t107 < 1);
if ($t108) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 19;
} while (false);
F347::run($l7, $l13, $l14);
do {
$t109 = __loadI64($l4 + 496);
$l11 = $t109;
$t110 = (($l11 & 281474976710654) === 2);
if ($t110) { break 1; }
do {
$t111 = __loadI64($l4 + 504);
$t112 = ($t111 === 0);
if ($t112) { break 1; }
$t113 = __loadI6432U($l4 + 488);
F85::run($t113);
} while (false);
do {
$t114 = __loadI64($l4 + 600);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
$t116 = __loadI6432U($l4 + 584);
F85::run($t116);
} while (false);
do {
$t117 = __loadI64($l4 + 648);
$t118 = ($t117 < 1);
if ($t118) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 19;
} while (false);
$l15 = 0.0;
do {
$t119 = __ltu64($l11, 3);
if ($t119) { break 1; }
$t120 = __loadI32($l4 + 488);
$t121 = __loadF64((($t120 + 16) & 0xFFFFFFFF));
$t122 = F152::run(0.0, $t121);
$l15 = $t122;
} while (false);
do {
$t123 = ($l9 > 7);
if ($t123) { break 1; }
$t124 = __loadI32($l4 + 488);
$l1 = $t124;
$t125 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l16 = $t125;
$t126 = __loadF64($l1);
$l17 = $t126;
do {
$t127 = __loadI64($l4 + 504);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
F85::run($l1);
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
__storeI32($l4 + 312, $l12);
__storeF64($l4 + 304, $l15);
__storeF64($l4 + 296, $l16);
__storeF64($l4 + 288, $l17);
__storeI328($l4 + 280, 9);
F2028::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF);
continue 18;
} while (false);
$t129 = __loadI64($l4 + 504);
$t130 = ($t129 === 0);
if ($t130) { continue 17; }
$t131 = __loadI6432U($l4 + 488);
F85::run($t131);
continue 17;
} while (false);
$t132 = __loadI64($l4 + 552);
$l11 = $t132;
$t133 = __loadI64($l4 + 544);
$t134 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t133) === 0);
if ($t134) { break 9; }
F828::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
$t135 = __loadI64($l4 + 96);
$l10 = $t135;
$t136 = __loadI64($l4 + 88);
$l11 = $t136;
$t137 = __loadI64($l4 + 552);
$t138 = ($t137 >= 1);
if ($t138) { break 10; }
break 11;
} while (false);
$t139 = __loadI64($l4 + 552);
$l11 = $t139;
$t140 = __loadI64($l4 + 544);
$t141 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t140) === 0);
if ($t141) { break 2; }
F1026::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF, $l3);
$t142 = __loadI64($l4 + 112);
$l10 = $t142;
$t143 = __loadI64($l4 + 104);
$l11 = $t143;
$t144 = __loadI64($l4 + 552);
$t145 = ($t144 >= 1);
if ($t145) { break 3; }
break 4;
} while (false);
do {
$t146 = __loadI64($l4 + 552);
$t147 = ($t146 < 1);
if ($t147) { break 1; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
do {
$t148 = __loadI64($l4 + 600);
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$t150 = __loadI6432U($l4 + 584);
F85::run($t150);
} while (false);
do {
$t151 = __loadI64($l4 + 648);
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 15;
} while (false);
$l15 = 0.0;
$t153 = ($l11 < 1);
if ($t153) { break 3; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
break 3;
} while (false);
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
$t154 = ($l11 !== 1);
if ($t154) { break 3; }
$l15 = \unpack('e', \pack('q', $l10))[1];
$t155 = ($l15 < (0.0));
if ($t155) { break 2; }
} while (false);
__storeF64($l4 + 328, $l15);
__storeI328($l4 + 320, 8);
F2028::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
continue 10;
} while (false);
do {
$t156 = __loadI64($l4 + 600);
$t157 = ($t156 === 0);
if ($t157) { break 1; }
$t158 = __loadI6432U($l4 + 584);
F85::run($t158);
} while (false);
do {
$t159 = __loadI64($l4 + 648);
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
do {
$t161 = __loadI64($l4 + 600);
$t162 = ($t161 === 0);
if ($t162) { break 1; }
$t163 = __loadI6432U($l4 + 584);
F85::run($t163);
} while (false);
do {
$t164 = __loadI64($l4 + 648);
$t165 = ($t164 < 1);
if ($t165) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
$l10 = 0;
$t166 = ($l11 < 1);
if ($t166) { break 3; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
break 3;
} while (false);
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
$t167 = ($l11 === 1);
if ($t167) { break 1; }
do {
$t168 = __loadI64($l4 + 600);
$t169 = ($t168 === 0);
if ($t169) { break 1; }
$t170 = __loadI6432U($l4 + 584);
F85::run($t170);
} while (false);
do {
$t171 = __loadI64($l4 + 648);
$t172 = ($t171 < 1);
if ($t172) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
__storeI64($l4 + 368, $l10);
__storeI328($l4 + 360, 7);
F2028::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF);
continue 4;
} while (false);
F67::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 680) & 0xFFFFFFFF, 0, __add64($l10, -1));
$t173 = __loadI64($l4 + 40);
$l11 = $t173;
__storeI64($l4 + 672, $l11);
$t174 = __loadI64($l4 + 32);
__storeI64($l4 + 664, $t174);
$t175 = __loadI64($l4 + 24);
__storeI64($l4 + 656, $t175);
do {
$t176 = __loadI64($l4 + 696);
$t177 = ($t176 < 1);
if ($t177) { break 1; }
F64::run(($l4 + 680) & 0xFFFFFFFF);
} while (false);
F832::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
$t178 = __loadI64($l4 + 16);
$l18 = $t178;
$t179 = __loadI64($l4 + 8);
$l14 = $t179;
do {
$t180 = ($l11 < 1);
if ($t180) { break 1; }
F64::run(($l4 + 656) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$l13 = 0;
$t181 = ($l14 !== 1);
if ($t181) { break 2; }
$l13 = \unpack('q', \pack('e', (__fdiv((\unpack('e', \pack('q', $l18))[1]), (100.0)))))[1];
$l10 = 1;
break 2;
} while (false);
F64::run(($l4 + 680) & 0xFFFFFFFF);
} while (false);
do {
$t182 = __loadI64($l4 + 552);
$t183 = ($t182 < 1);
if ($t183) { break 1; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t184 = ($l10 !== 1);
if ($t184) { break 1; }
do {
$l15 = \unpack('e', \pack('q', $l13))[1];
$t185 = (((int)(($l15 < (0.0)))) === 0);
if ($t185) { break 1; }
do {
$t186 = __loadI64($l4 + 600);
$t187 = ($t186 === 0);
if ($t187) { break 1; }
$t188 = __loadI6432U($l4 + 584);
F85::run($t188);
} while (false);
do {
$t189 = __loadI64($l4 + 648);
$t190 = ($t189 < 1);
if ($t190) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 12;
} while (false);
$l7 = 0;
$t191 = F375::run($l15, 0.0, 1.0);
$l16 = $t191;
$t192 = $l1;
if ($t192 === 0) { break 9; } elseif ($t192 === 1) { break 8; } elseif ($t192 === 2) { break 6; } elseif ($t192 === 3) { break 5; } elseif ($t192 === 4) { break 4; } elseif ($t192 === 5) { break 3; } else { break 2; }
} while (false);
do {
$t193 = __loadI64($l4 + 600);
$t194 = ($t193 === 0);
if ($t194) { break 1; }
$t195 = __loadI6432U($l4 + 584);
F85::run($t195);
} while (false);
do {
$t196 = __loadI64($l4 + 648);
$t197 = ($t196 < 1);
if ($t197) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
$l7 = 6;
break 5;
} while (false);
$l7 = 5;
break 6;
} while (false);
$l7 = 4;
break 5;
} while (false);
$l7 = 3;
break 2;
} while (false);
$l7 = 2;
} while (false);
$l16 = $l15;
break 2;
} while (false);
$l7 = 1;
} while (false);
__storeF64($l4 + 408, $l16);
__storeI328($l4 + 400, $l7);
F2028::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
}
}
