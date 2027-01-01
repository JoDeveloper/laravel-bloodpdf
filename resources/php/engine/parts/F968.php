<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F968 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F879::run(($l4 + 312) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 328);
$l5 = $t0;
$t1 = __loadI32($l4 + 312);
$l6 = $t1;
do {
do {
do {
$t2 = __loadI64($l4 + 320);
$l7 = $t2;
$t3 = (((int)(($l7 === 0))) === 0);
if ($t3) { break 1; }
F347::run($l6, 0, $l5);
break 2;
} while (false);
$l8 = ((($l4 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l4 + 192) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ((($l4 + 224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI328($l4 + 624, 0);
$l11 = 400;
$l12 = 0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = (__ltu64($l7, $l12)) ? $l12 : $l7;
$l1 = ($l6 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t4 = ($l15 === $l12);
if ($t4) { break 1; }
$t5 = __loadI64($l1 + 16);
$l16 = $t5;
__storeI64($l4 + 304, $l16);
$t6 = __loadI64($l1 + 8);
__storeI64($l4 + 296, $t6);
$t7 = __loadI64($l1);
__storeI64($l4 + 288, $t7);
do {
do {
$t8 = ($l16 > 0);
if ($t8) { break 1; }
$t9 = ($l16 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
$t10 = __loadI64($l4 + 304);
__storeI64($l4 + 616, $t10);
$t11 = __loadI64($l4 + 296);
__storeI64($l4 + 608, $t11);
$t12 = __loadI64($l4 + 288);
__storeI64($l4 + 600, $t12);
F829::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF);
$t13 = __loadI64($l4 + 152);
$l16 = $t13;
__storeI64($l4 + 592, $l16);
$t14 = __loadI64($l4 + 144);
$l17 = $t14;
__storeI64($l4 + 584, $l17);
$t15 = __loadI32($l4 + 140);
__storeI32($l4 + 580, $t15);
$t16 = __loadI32($l4 + 136);
$l18 = $t16;
__storeI32($l4 + 576, $l18);
do {
$l19 = (int)(($l16 < -6917529027641081856));
$l17 = __add64((($l19) ? ((__shru64($l16, 56)) & 31) : $l17), -6);
$t17 = __ltu64(4, $l17);
if ($t17) { break 1; }
$l18 = ($l19) ? (($l4 + 576) & 0xFFFFFFFF) : $l18;
do {
do {
do {
do {
$t18 = ($l17 & 0xFFFFFFFF);
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 5; } elseif ($t18 === 3) { break 5; } elseif ($t18 === 4) { break 4; } else { break 1; }
} while (false);
$t19 = F21::run($l18, 1059957, 6);
$t20 = $t19;
if ($t20) { break 2; }
do {
$t21 = ($l16 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$l14 = 1;
$t22 = __loadI64($l4 + 616);
$t23 = ($t22 < 1);
if ($t23) { break 10; }
break 9;
} while (false);
$t24 = F21::run($l18, 1057427, 7);
$t25 = $t24;
if ($t25) { break 3; }
do {
$t26 = ($l16 < 1);
if ($t26) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$l14 = 2;
$t27 = __loadI64($l4 + 616);
$t28 = ($t27 >= 1);
if ($t28) { break 8; }
break 9;
} while (false);
$t29 = F21::run($l18, 1055763, 6);
$t30 = $t29;
if ($t30) { break 2; }
do {
$t31 = ($l16 < 1);
if ($t31) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$t32 = __loadI64($l4 + 616);
$t33 = ($t32 < 1);
if ($t33) { break 5; }
break 4;
} while (false);
$t34 = F21::run($l18, 1052576, 10);
$t35 = $t34;
if ($t35) { break 1; }
do {
$t36 = ($l16 < 1);
if ($t36) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t37 = __loadI64($l4 + 616);
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l12, 1);
$l13 = 1;
continue 8;
} while (false);
do {
$t39 = F386::run(1218432, ($l4 + 576) & 0xFFFFFFFF);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 1; }
do {
$t41 = __loadI64($l4 + 616);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$t43 = F969::run(($l4 + 576) & 0xFFFFFFFF, $l3);
$l11 = $t43;
$t44 = __loadI64($l4 + 592);
$t45 = ($t44 < 1);
if ($t45) { break 7; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
do {
$t46 = __loadI64($l4 + 592);
$l16 = $t46;
$t47 = __loadI64($l4 + 584);
$l18 = (int)(($l16 < -6917529027641081856));
$t48 = ((($l18) ? ((__shru64($l16, 56)) & 31) : $t47) !== 6);
if ($t48) { break 1; }
$t49 = __loadI32($l4 + 576);
$t50 = F21::run(($l18) ? (($l4 + 576) & 0xFFFFFFFF) : $t49, 1055763, 6);
$t51 = ($t50 === 0);
if ($t51) { break 2; }
} while (false);
__storeI64($l4 + 400, 0);
__storeI64($l4 + 392, 118);
__storeI32($l4 + 388, 0);
__storeI32($l4 + 384, 1085115);
$t52 = F386::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$l18 = $t52;
do {
$t53 = __loadI64($l4 + 592);
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$t55 = (($l18 & 1) === 0);
if ($t55) { break 2; }
$t56 = __loadI64($l4 + 616);
$t57 = ($t56 >= 1);
if ($t57) { break 4; }
break 5;
} while (false);
$t58 = ($l16 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
F970::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 600) & 0xFFFFFFFF, 47);
do {
$t59 = __loadI64($l4 + 616);
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t61 = __loadI64($l4 + 560);
$l16 = $t61;
$t62 = ($l16 === 0);
if ($t62) { break 1; }
$t63 = __loadI32($l4 + 552);
$l1 = $t63;
F65::run(($l4 + 112) & 0xFFFFFFFF, $l1);
$t64 = __loadI64($l4 + 128);
__storeI64($l4 + 544, $t64);
$t65 = __loadI64($l4 + 120);
__storeI64($l4 + 536, $t65);
$t66 = __loadI64($l4 + 112);
__storeI64($l4 + 528, $t66);
F971::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF, $l2);
$t67 = __loadI64($l4 + 104);
$l15 = $t67;
$t68 = __loadI64($l4 + 96);
$l17 = $t68;
do {
$t69 = __loadI64($l4 + 544);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F64::run(($l4 + 528) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t71 = ($l17 !== 1);
if ($t71) { break 1; }
do {
do {
$t72 = ($l16 === 1);
if ($t72) { break 1; }
F65::run(($l4 + 72) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t73 = __loadI64($l4 + 88);
$l17 = $t73;
__storeI64($l4 + 520, $l17);
$t74 = __loadI64($l4 + 80);
$l20 = $t74;
__storeI64($l4 + 512, $l20);
$t75 = __loadI64($l4 + 72);
__storeI64($l4 + 504, $t75);
$t76 = __loadI64($l4 + 568);
F347::run($l1, $l16, $t76);
$t77 = (((($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l20) === 0);
if ($t77) { break 2; }
$t78 = __loadI64($l4 + 504);
__storeI64($l4 + 264, $t78);
$t79 = __loadI64($l4 + 512);
__storeI64($l4 + 272, $t79);
$t80 = __loadI64($l4 + 520);
$l16 = $t80;
__storeI64($l4 + 280, $l16);
__storeI328($l4 + 624, 1);
__storeI64($l4 + 648, $l16);
$t81 = __loadI64($l4 + 257);
__storeI64($l4 + 625, $t81);
$t82 = __loadI64($l4 + 265);
__storeI64($l4 + 633, $t82);
$t83 = __loadI64($l4 + 273);
__storeI64($l4 + 641, $t83);
$l17 = __add64($l12, 1);
break 6;
} while (false);
$t84 = __loadI64($l4 + 568);
F347::run($l1, 1, $t84);
$l17 = __add64($l12, 1);
$t85 = !__ltu64($l17, $l7);
if ($t85) { break 5; }
do {
$l1 = ($l6 + (__mul32((($l17 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t86 = __loadI64($l1 + 16);
$l16 = $t86;
$t87 = __loadI64($l1 + 8);
$l18 = (int)(($l16 < -6917529027641081856));
$l16 = ($l18) ? ((__shru64($l16, 56)) & 31) : $t87;
$t88 = ($l16 !== 1);
if ($t88) { break 1; }
$t89 = __loadI32($l1);
$t90 = __loadI328U((($l18) ? $l1 : $t89));
$t91 = ($t90 === 47);
if ($t91) { break 4; }
} while (false);
$t92 = F66::run($l1, 1233496);
$t93 = (($t92 & 1) === 0);
if ($t93) { break 5; }
F67::run(($l4 + 48) & 0xFFFFFFFF, $l1, 1, $l16);
$t94 = __loadI64($l4 + 64);
__storeI64($l4 + 376, $t94);
$t95 = __loadI64($l4 + 56);
__storeI64($l4 + 368, $t95);
$t96 = __loadI64($l4 + 48);
__storeI64($l4 + 360, $t96);
F65::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF);
$t97 = __loadI64($l4 + 40);
$l16 = $t97;
__storeI64($l4 + 496, $l16);
$t98 = __loadI64($l4 + 32);
$l17 = $t98;
__storeI64($l4 + 488, $l17);
$t99 = __loadI64($l4 + 24);
__storeI64($l4 + 480, $t99);
do {
$t100 = __loadI64($l4 + 376);
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F64::run(($l4 + 360) & 0xFFFFFFFF);
} while (false);
$t102 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l17) === 0);
if ($t102) { break 4; }
$t103 = __loadI64($l4 + 480);
__storeI64($l4 + 264, $t103);
$t104 = __loadI64($l4 + 488);
__storeI64($l4 + 272, $t104);
$t105 = __loadI64($l4 + 496);
$l16 = $t105;
__storeI64($l4 + 280, $l16);
__storeI328($l4 + 624, 1);
__storeI64($l4 + 648, $l16);
$t106 = __loadI64($l4 + 257);
__storeI64($l4 + 625, $t106);
$t107 = __loadI64($l4 + 265);
__storeI64($l4 + 633, $t107);
$t108 = __loadI64($l4 + 273);
__storeI64($l4 + 641, $t108);
$l17 = __add64($l12, 2);
break 5;
} while (false);
do {
$t109 = ($l17 < 1);
if ($t109) { break 1; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l12, 1);
$t110 = !__ltu64($l16, $l7);
if ($t110) { break 9; }
$l1 = ($l6 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t111 = __loadI64($l1 + 16);
__storeI64($l10 + 16, $t111);
$t112 = __loadI64($l1 + 8);
__storeI64($l10 + 8, $t112);
$t113 = __loadI64($l1);
__storeI64($l10, $t113);
do {
do {
$t114 = __loadI64($l4 + 248);
$l16 = $t114;
$t115 = ($l16 > 0);
if ($t115) { break 1; }
$t116 = ($l16 !== -5764607523034234880);
if ($t116) { break 2; }
} while (false);
F73::run($l10);
} while (false);
__storeI328($l4 + 224, 1);
$t117 = __loadI64($l4 + 232);
__storeI64($l4 + 632, $t117);
$t118 = __loadI64($l4 + 240);
__storeI64($l4 + 640, $t118);
$t119 = __loadI64($l4 + 248);
__storeI64($l4 + 648, $t119);
$t120 = __loadI64($l4 + 224);
__storeI64($l4 + 624, $t120);
$l17 = __add64($l12, 2);
break 4;
} while (false);
$t121 = __loadI64($l4 + 568);
F347::run($l1, $l16, $t121);
break 8;
} while (false);
$l16 = __add64($l12, 2);
$t122 = !__ltu64($l16, $l7);
if ($t122) { break 7; }
$l1 = ($l6 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t123 = __loadI64($l1 + 16);
__storeI64($l9 + 16, $t123);
$t124 = __loadI64($l1 + 8);
__storeI64($l9 + 8, $t124);
$t125 = __loadI64($l1);
__storeI64($l9, $t125);
do {
do {
$t126 = __loadI64($l4 + 216);
$l16 = $t126;
$t127 = ($l16 > 0);
if ($t127) { break 1; }
$t128 = ($l16 !== -5764607523034234880);
if ($t128) { break 2; }
} while (false);
F73::run($l9);
} while (false);
__storeI328($l4 + 192, 1);
$t129 = __loadI64($l4 + 200);
__storeI64($l4 + 632, $t129);
$t130 = __loadI64($l4 + 208);
__storeI64($l4 + 640, $t130);
$t131 = __loadI64($l4 + 216);
__storeI64($l4 + 648, $t131);
$t132 = __loadI64($l4 + 192);
__storeI64($l4 + 624, $t132);
$l17 = __add64($l12, 3);
break 2;
} while (false);
do {
$t133 = ($l16 < 1);
if ($t133) { break 1; }
F64::run(($l4 + 480) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l12, 2);
$t134 = !__ltu64($l16, $l7);
if ($t134) { break 6; }
$l1 = ($l6 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t135 = __loadI64($l1 + 16);
__storeI64($l8 + 16, $t135);
$t136 = __loadI64($l1 + 8);
__storeI64($l8 + 8, $t136);
$t137 = __loadI64($l1);
__storeI64($l8, $t137);
do {
do {
$t138 = __loadI64($l4 + 184);
$l16 = $t138;
$t139 = ($l16 > 0);
if ($t139) { break 1; }
$t140 = ($l16 !== -5764607523034234880);
if ($t140) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI328($l4 + 160, 1);
$t141 = __loadI64($l4 + 168);
__storeI64($l4 + 632, $t141);
$t142 = __loadI64($l4 + 176);
__storeI64($l4 + 640, $t142);
$t143 = __loadI64($l4 + 184);
__storeI64($l4 + 648, $t143);
$t144 = __loadI64($l4 + 160);
__storeI64($l4 + 624, $t144);
$l17 = __add64($l12, 3);
} while (false);
do {
do {
$t145 = !__ltu64($l17, $l7);
if ($t145) { break 1; }
__storeI64($l4 + 472, 0);
__storeI64($l4 + 464, 0);
__storeI64($l4 + 456, 0);
$l18 = __mul32((($l17 & 0xFFFFFFFF)), 24);
$l12 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t146 = ($l7 === $l12);
if ($t146) { break 3; }
do {
$t147 = !__ltu64($l17, $l12);
if ($t147) { break 1; }
F99::run(($l4 + 456) & 0xFFFFFFFF, 32);
} while (false);
$l1 = ($l6 + $l18) & 0xFFFFFFFF;
$t148 = __loadI32($l1);
$t149 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l16 = $t149;
$l19 = (int)(($l16 < -6917529027641081856));
$t150 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F98::run(($l4 + 456) & 0xFFFFFFFF, ($l19) ? $l1 : $t148, ($l19) ? ((__shru64($l16, 56)) & 31) : $t150);
$l12 = __add64($l12, 1);
$l18 = ($l18 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t151 = __loadI328U($l4 + 624);
$t152 = ($t151 !== 1);
if ($t152) { break 6; }
F972::run(($l4 + 624) & 0xFFFFFFFF);
break 6;
} while (false);
F347::run($l6, $l7, $l5);
$t153 = __loadI32($l4 + 456);
$l1 = $t153;
$t154 = __loadI64($l4 + 464);
$l12 = $t154;
F641::run($l4, (($l12 === 0)) ? 1298368 : $l1, $l12);
$t155 = __loadI64($l4 + 16);
$l12 = $t155;
__storeI64($l4 + 352, $l12);
$t156 = __loadI64($l4 + 8);
__storeI64($l4 + 344, $t156);
$t157 = __loadI64($l4);
__storeI64($l4 + 336, $t157);
do {
$t158 = __loadI64($l4 + 472);
$t159 = ($t158 === 0);
if ($t159) { break 1; }
F85::run($l1);
} while (false);
F973::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF);
do {
$t160 = ($l12 < 1);
if ($t160) { break 1; }
F64::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
do {
$t161 = __loadI64($l4 + 440);
$l12 = $t161;
$t162 = ($l12 !== 0);
if ($t162) { break 1; }
$t163 = __loadI32($l4 + 432);
$t164 = __loadI64($l4 + 448);
F347::run($t163, 0, $t164);
$l1 = 0;
$t165 = __loadI328U($l4 + 624);
$t166 = ($t165 !== 1);
if ($t166) { break 14; }
F972::run(($l4 + 624) & 0xFFFFFFFF);
break 14;
} while (false);
do {
$t167 = __loadI328U($l4 + 624);
$t168 = ($t167 === 0);
if ($t168) { break 1; }
$t169 = __loadI64($l4 + 648);
__storeI64($l4 + 424, $t169);
$t170 = __loadI64($l4 + 640);
__storeI64($l4 + 416, $t170);
$t171 = __loadI64($l4 + 632);
__storeI64($l4 + 408, $t171);
$t172 = __loadF64($l2);
$t173 = F974::run($l0, ($l4 + 408) & 0xFFFFFFFF, $t172, $l2);
$l1 = $t173;
$t174 = __loadI64($l4 + 424);
$t175 = ($t174 >= 1);
if ($t175) { break 3; }
break 4;
} while (false);
__storeI3216($l0 + 3050, 257);
__storeI64($l0 + 2816, 4608533498688228557);
break 4;
} while (false);
F48::run(899950532, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
$t176 = $l1 & 1;
if ($t176) { break 1; }
$t177 = __loadI32($l4 + 432);
$t178 = __loadI64($l4 + 448);
F347::run($t177, $l12, $t178);
break 9;
} while (false);
__storeI3216($l0 + 3102, 0);
__storeI328($l0 + 3101, $l13);
__storeI3216($l0 + 3012, $l11);
__storeI328($l0 + 3049, $l14);
__storeI64($l0 + 2808, $l15);
$t179 = __loadI32($l0 + 1952);
$t180 = __loadI64($l0 + 1960);
$t181 = __loadI64($l0 + 1968);
F347::run($t179, $t180, $t181);
$t182 = __loadI64($l4 + 448);
__storeI64($l0 + 1968, $t182);
$t183 = __loadI64($l4 + 440);
__storeI64($l0 + 1960, $t183);
$t184 = __loadI64($l4 + 432);
__storeI64($l0 + 1952, $t184);
$l1 = 1;
break 9;
} while (false);
F347::run($l6, $l7, $l5);
break 7;
} while (false);
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$l1 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
return $l1;
}
}
