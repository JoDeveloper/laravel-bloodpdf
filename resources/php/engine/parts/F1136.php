<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1136 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l13 = ($__bloodpdfEngineG0 - 6576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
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
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
do {
$t1 = __loadI32($l0 + 3272);
$t2 = ($t1 !== $l2);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 3280);
$l3 = $t3;
$t4 = ($l3 === 4294967295);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 3276);
$l14 = $t5;
$l15 = ($l0 + 3272) & 0xFFFFFFFF;
__storeI64($l15, -1);
$t6 = __loadI32($l0 + 3284);
$l16 = $t6;
__storeI64($l15 + 8, -1);
$l15 = 0;
do {
$t7 = __loadI64($l0 + 1344);
$t8 = !__ltu64($l2, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 1336);
$t10 = __loadI32((($t9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t10;
} while (false);
$t11 = __loadI64($l0 + 264);
$l17 = $l3;
$t12 = !__ltu64($l17, $t11);
if ($t12) { break 5; }
$t13 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l13 + 3640) & 0xFFFFFFFF, ($t13 + (__mul32($l3, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l13 + 3640) & 0xFFFFFFFF);
do {
do {
$t14 = __loadI328U($l13 + 6540);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadI328U($l13 + 6491);
$t17 = (($t16 & 255) !== 20);
if ($t17) { break 2; }
} while (false);
F918::run(($l13 + 3640) & 0xFFFFFFFF);
break 2;
} while (false);
$t18 = __loadI32($l13 + 5680);
$t19 = __loadI64($l13 + 5688);
$l18 = $t19;
F1113::run(($l13 + 72) & 0xFFFFFFFF, $l0, ($l13 + 3640) & 0xFFFFFFFF, (($l18 === 0)) ? 437376 : $t18, $l18, $l14);
$t20 = __loadI64($l13 + 88);
$l18 = $t20;
__storeI64($l13 + 3632, $l18);
$t21 = __loadI64($l13 + 80);
$l19 = $t21;
__storeI64($l13 + 3624, $l19);
$t22 = __loadI64($l13 + 72);
__storeI64($l13 + 3616, $t22);
do {
$t23 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l19) !== 0);
if ($t23) { break 1; }
do {
$t24 = ($l18 < 1);
if ($t24) { break 1; }
F61::run(($l13 + 3616) & 0xFFFFFFFF);
} while (false);
F918::run(($l13 + 3640) & 0xFFFFFFFF);
break 2;
} while (false);
$l20 = ($l13 + 424) & 0xFFFFFFFF;
$t25 = __loadI64($l9 + 8);
$l19 = $t25;
$t26 = F248::run(($l13 + 3640) & 0xFFFFFFFF, $l6);
$l21 = $t26;
F918::run(($l13 + 3640) & 0xFFFFFFFF);
$l22 = 0;
do {
$t27 = (($l21 & 1) === 0);
if ($t27) { break 1; }
F1131::run($l20, $l0, $l1, $l9, $l3, $l15, $l6, $l4);
$l22 = 1;
} while (false);
__storeI328($l13 + 416, $l22);
F1132::run(($l13 + 360) & 0xFFFFFFFF, $l0, $l1, $l15);
__storeI328($l13 + 359, 0);
$t28 = __loadI64($l0 + 264);
$t29 = !__ltu64($l17, $t28);
if ($t29) { break 6; }
$t30 = __loadI64($l0 + 1512);
$t31 = !__ltu64($l14, $t30);
if ($t31) { break 7; }
$t32 = __loadI32($l0 + 256);
$t33 = __loadI32($l0 + 1504);
$t34 = __loadI32((($t33 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 20);
$t35 = __loadF64($l13 + 360);
$t36 = __loadF64($l13 + 368);
$t37 = __loadF64($l13 + 376);
$t38 = __loadF64($l13 + 384);
F1133::run($l9, $l1, ($l13 + 3616) & 0xFFFFFFFF, ($t32 + (__mul32($l3, 2936))) & 0xFFFFFFFF, $l3, $t34, $l4, 0, 0, $t35, $t36, $t37, $t38, ($l13 + 359) & 0xFFFFFFFF);
do {
$t39 = ($l18 < 1);
if ($t39) { break 1; }
F61::run(($l13 + 3616) & 0xFFFFFFFF);
} while (false);
$t40 = __loadI64($l9 + 8);
$l18 = $t40;
do {
do {
$t41 = __loadI64($l9 + 16);
$t42 = ($t41 !== 0);
if ($t42) { break 1; }
$t43 = !__ltu64($l19, $l18);
if ($t43) { break 2; }
__storeI64($l13 + 3456, 0);
__storeI64($l13 + 3472, 0);
__storeI64($l13 + 3464, $l18);
$t44 = __loadI32($l9);
__storeI32($l13 + 3456, $t44);
F1137::run(($l13 + 3456) & 0xFFFFFFFF, $l18, $l18, 262227343);
$t45 = __loadI32($l13 + 3456);
__storeI32($l9, $t45);
$t46 = __loadI64($l13 + 3464);
__storeI64($l9 + 8, $t46);
$t47 = __loadI64($l13 + 3472);
__storeI64($l9 + 16, $t47);
} while (false);
$l17 = __sub64($l18, $l19);
$l18 = (__ltu64($l18, $l17)) ? 0 : $l17;
$t48 = __loadI32($l9);
$l3 = ((((__mul32((($l19 & 0xFFFFFFFF)), 304)) + $t48) & 0xFFFFFFFF) + 292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l18 === 0);
if ($t49) { break 2; }
__storeI32($l3, $l16);
$l18 = __add64($l18, -1);
$l3 = ($l3 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t50 = (($l21 & 1) === 0);
if ($t50) { break 1; }
__copy($__bloodpdfEngineM, ($l13 + 112) & 0xFFFFFFFF, $l20, 240);
F1135::run($l9, $l20);
F61::run(($l13 + 184) & 0xFFFFFFFF);
} while (false);
F145::run(($l13 + 56) & 0xFFFFFFFF, $l0, $l2);
$t51 = __loadI64($l13 + 56);
$l18 = $t51;
$t52 = (($l18 & 255) === 1);
if ($t52) { break 2; }
break 3;
} while (false);
F146::run(($l13 + 96) & 0xFFFFFFFF, $l0, $l2);
$t53 = __loadI64($l13 + 96);
$l18 = $t53;
$t54 = (($l18 & 255) !== 1);
if ($t54) { break 2; }
F1138::run($l0, $l2);
} while (false);
$l19 = __shru64($l18, 32);
$l14 = ($l19 & 0xFFFFFFFF);
$l15 = 0;
do {
$t55 = __loadI64($l0 + 1344);
$l23 = $l2;
$t56 = !__ltu64($l23, $t55);
if ($t56) { break 1; }
$t57 = __loadI32($l0 + 1336);
$t58 = __loadI32((($t57 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t58;
} while (false);
__storeI64($l13 + 3456, 0);
__storeI64($l13 + 3464, 0);
__storeI64($l13 + 3472, 0);
__storeI64($l13 + 3480, 0);
$t59 = F1128::run($l0, $l14, $l2, $l4);
$t60 = $t59 & 1;
if ($t60) { break 1; }
$t61 = __loadI64($l0 + 264);
$t62 = !__ltu64($l19, $t61);
if ($t62) { break 5; }
$t63 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l13 + 416) & 0xFFFFFFFF, ($t63 + (__mul32($l14, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l13 + 416) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l13 + 3640) & 0xFFFFFFFF, ($l13 + 416) & 0xFFFFFFFF, 2936);
do {
do {
$t64 = __loadI328U($l13 + 6540);
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
$t66 = __loadI328U($l13 + 6491);
$l21 = $t66;
$t67 = ($l21 !== 20);
if ($t67) { break 2; }
} while (false);
F918::run(($l13 + 416) & 0xFFFFFFFF);
break 2;
} while (false);
$l18 = -1;
$t68 = F1129::run(($l13 + 3640) & 0xFFFFFFFF);
$l20 = $t68;
$t69 = F1029::run(($l13 + 3640) & 0xFFFFFFFF);
$l24 = $t69;
$t70 = __loadI64($l13 + 5688);
$l17 = $t70;
$t71 = __loadI32($l13 + 5680);
$l22 = $t71;
$l3 = $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = __add64($l18, 1);
$t72 = ($l17 === $l18);
if ($t72) { break 2; }
$t73 = __loadI328U($l3);
$l16 = $t73;
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$t74 = ($l16 !== 15);
if ($t74) { continue 1; }
break;
}
$t75 = F982::run($l21);
$t76 = (($t75 & 1) === 0);
if ($t76) { break 1; }
__storeI328($l13 + 112, 0);
F1130::run($l0, $l1, $l9, ($l13 + 416) & 0xFFFFFFFF, $l14, $l15, $l2, $l6, $l4, ($l13 + 112) & 0xFFFFFFFF);
F918::run(($l13 + 416) & 0xFFFFFFFF);
break 2;
} while (false);
F1113::run(($l13 + 32) & 0xFFFFFFFF, $l0, ($l13 + 416) & 0xFFFFFFFF, (($l17 === 0)) ? 437376 : $l22, $l17, $l2);
$t77 = __loadI64($l13 + 48);
__storeI64($l13 + 3632, $t77);
$t78 = __loadI64($l13 + 40);
__storeI64($l13 + 3624, $t78);
$t79 = __loadI64($l13 + 32);
__storeI64($l13 + 3616, $t79);
F918::run(($l13 + 416) & 0xFFFFFFFF);
$t80 = __loadI64($l13 + 3632);
$l18 = $t80;
$t81 = __loadI64($l13 + 3624);
$l17 = (($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $t81;
do {
$t82 = F982::run($l21);
$t83 = (($t82 & 1) === 0);
if ($t83) { break 1; }
do {
$t84 = ($l17 === 0);
if ($t84) { break 1; }
$t85 = __loadI64($l0 + 264);
$t86 = !__ltu64($l19, $t85);
if ($t86) { break 8; }
$t87 = __loadI64($l0 + 1512);
$t88 = !__ltu64($l23, $t87);
if ($t88) { break 9; }
$t89 = __loadI32($l0 + 1504);
$t90 = __loadI32((($t89 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 20);
$l3 = $t90;
$t91 = __loadI32($l0 + 256);
$l0 = ($t91 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
F1139::run(($l13 + 112) & 0xFFFFFFFF, $l1, $l0);
__storeI328($l13 + 360, 1);
$t92 = __loadF64($l13 + 112);
$t93 = __loadF64($l13 + 120);
$t94 = __loadF64($l13 + 128);
$t95 = __loadF64($l13 + 136);
F1133::run($l9, $l1, ($l13 + 3616) & 0xFFFFFFFF, $l0, $l14, $l3, $l4, $l24, 0, $t92, $t93, $t94, $t95, ($l13 + 360) & 0xFFFFFFFF);
$t96 = __loadI64($l13 + 3632);
$t97 = ($t96 < 1);
if ($t97) { break 3; }
F61::run(($l13 + 3616) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t98 = ($l18 < 1);
if ($t98) { break 1; }
F61::run(($l13 + 3616) & 0xFFFFFFFF);
} while (false);
$t99 = (($l20 & 1) === 0);
if ($t99) { break 2; }
F1101::run(($l13 + 3512) & 0xFFFFFFFF, $l0, $l1, $l14, $l6, $l7, 0);
$t100 = __loadI32($l13 + 3600);
F233::run(($l13 + 112) & 0xFFFFFFFF, $t100, ($l0 + 1880) & 0xFFFFFFFF);
$t101 = __loadI64($l0 + 264);
$t102 = !__ltu64($l19, $t101);
if ($t102) { break 9; }
$t103 = __loadF64($l13 + 128);
$l6 = $t103;
$t104 = __loadF64($l13 + 112);
$l5 = $t104;
$t105 = __loadF64($l13 + 3536);
$l7 = $t105;
$t106 = __loadF64($l13 + 120);
$l25 = $t106;
$t107 = __loadF64($l13 + 136);
$l26 = $t107;
$t108 = __loadF64($l13 + 3528);
$l27 = $t108;
$t109 = __loadI32($l0 + 256);
$l0 = ($t109 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t110 = __loadI32($l0 + 1848);
$t111 = __loadI64((($l0 + 1856) & 0xFFFFFFFF));
$t112 = __loadI3216U($l0 + 2828);
$t113 = __loadI328U($l0 + 2865);
$t114 = F158::run($l1, $t110, $t111, $t112, $t113, 100.0);
$l3 = $t114;
$t115 = F1140::run(($l13 + 3512) & 0xFFFFFFFF);
$l2 = $t115;
$l6 = $l6 + ($l7 + $l5);
__storeF64($l13 + 376, $l6);
__storeI328($l13 + 360, 8);
__storeI32($l13 + 368, $l2);
F1124::run(($l13 + 112) & 0xFFFFFFFF, $l0);
F1141::run($l9, ($l13 + 360) & 0xFFFFFFFF, ($l13 + 112) & 0xFFFFFFFF, $l3, $l25 + ($l27 + $l26), $l6, 0.0, $l6, $l4);
break 2;
} while (false);
do {
do {
$t116 = ($l17 === 0);
if ($t116) { break 1; }
F1125::run($l0, $l1, $l9, $l5, $l8, $l6, $l15, $l11, $l12, $l10);
__storeI64($l13 + 3504, 0);
__storeI64($l13 + 3496, 0);
__storeI64($l13 + 3488, 0);
$t117 = __loadI64($l0 + 264);
$t118 = !__ltu64($l19, $t117);
if ($t118) { break 11; }
$t119 = __loadI64($l0 + 1512);
$t120 = !__ltu64($l23, $t119);
if ($t120) { break 12; }
$t121 = __loadI32($l0 + 256);
$t122 = __loadI32($l0 + 1504);
$t123 = __loadI32((($t122 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 20);
F1142::run(($l13 + 3488) & 0xFFFFFFFF, $l1, ($l13 + 3616) & 0xFFFFFFFF, ($t121 + (__mul32($l14, 2936))) & 0xFFFFFFFF, $l14, $t123, $l4);
do {
$t124 = __loadI64($l13 + 3632);
$t125 = ($t124 < 1);
if ($t125) { break 1; }
F61::run(($l13 + 3616) & 0xFFFFFFFF);
} while (false);
$t126 = __loadF64($l8);
$l7 = $t126;
F1126::run(($l13 + 3456) & 0xFFFFFFFF, $l0, $l1, ($l13 + 3488) & 0xFFFFFFFF, $l5, $l7, $l6, $l14, $l11, $l12);
$t127 = __loadI64($l10 + 8);
$l28 = $t127;
$l16 = __mul32((($l28 & 0xFFFFFFFF)), 104);
$t128 = __loadI64($l10 + 16);
$l23 = $t128;
$l0 = 0;
$t129 = __loadF64($l13 + 3480);
$l6 = $t129;
$t130 = __loadI64($l13 + 3472);
$l19 = $t130;
$t131 = __loadI64($l13 + 3464);
$l12 = $t131;
$t132 = __loadI32($l13 + 3456);
$l2 = $t132;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t133 = ($l12 === $l18);
if ($t133) { break 3; }
__copy($__bloodpdfEngineM, ($l13 + 112) & 0xFFFFFFFF, ($l2 + $l0) & 0xFFFFFFFF, 104);
do {
$t134 = ($l19 !== 0);
if ($t134) { break 1; }
F140::run(($l13 + 112) & 0xFFFFFFFF);
} while (false);
$t135 = __loadI32($l10);
$l3 = $t135;
do {
$l17 = __add64($l28, $l18);
$t136 = __ltu64($l17, $l23);
if ($t136) { break 1; }
F68::run(($l13 + 16) & 0xFFFFFFFF, $l3, $l17, $l23, 104, 395914901);
$t137 = __loadI32($l13 + 16);
$l3 = $t137;
$t138 = __loadI64($l13 + 24);
$l23 = $t138;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l23);
__storeI32($l10, $l3);
} while (false);
__copy($__bloodpdfEngineM, ((($l3 + $l16) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF, ($l13 + 112) & 0xFFFFFFFF, 104);
__storeI64($l10 + 8, __add64($l17, 1));
$l18 = __add64($l18, 1);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t139 = ($l18 < 1);
if ($t139) { break 1; }
F61::run(($l13 + 3616) & 0xFFFFFFFF);
} while (false);
$t140 = (($l20 & 1) === 0);
if ($t140) { break 2; }
F1125::run($l0, $l1, $l9, $l5, $l8, $l6, $l15, $l11, $l12, $l10);
F1101::run(($l13 + 3352) & 0xFFFFFFFF, $l0, $l1, $l14, $l6, $l7, 1);
$t141 = __loadI32($l13 + 3440);
F233::run(($l13 + 112) & 0xFFFFFFFF, $t141, ($l0 + 1880) & 0xFFFFFFFF);
$t142 = __loadF64($l13 + 136);
$t143 = __loadF64($l13 + 3352);
$t144 = __loadF64($l8);
$t145 = __loadF64($l13 + 112);
$l6 = $t144 + $t145;
$t146 = __loadF64($l13 + 3360);
F171::run($l0, ($l13 + 3352) & 0xFFFFFFFF, ($l5 + $t142) - $t143, $l6 - $t146);
$t147 = __loadF64($l13 + 3376);
$t148 = __loadF64($l13 + 128);
__storeF64($l8, ($l6 + $t147) + $t148);
$t149 = __loadI32($l10);
$l0 = $t149;
do {
$t150 = __loadI64($l10 + 8);
$l18 = $t150;
$t151 = __loadI64($l10 + 16);
$l17 = $t151;
$t152 = __ltu64($l18, $l17);
if ($t152) { break 1; }
F68::run($l13, $l0, $l18, $l17, 104, 395914901);
$t153 = __loadI32($l13);
$l0 = $t153;
$t154 = __loadI64($l13 + 8);
$l17 = $t154;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l17);
__storeI32($l10, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l18 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l13 + 3352) & 0xFFFFFFFF, 104);
__storeI64($l10 + 8, __add64($l18, 1));
break 2;
} while (false);
$t155 = __loadI64(0 + 437080);
$l18 = $t155;
$l17 = $l18 & 4294967295;
__storeI64(0 + 437080, ((($l17 === 4294967295)) ? 4294967295 : (__add64($l17, 1))) | ($l18 & -4294967296));
F142::run($l2, ($l2) ? ((($l19 === 0)) ? $l12 : 0) : $l12, $l19);
__storeF64($l8, $l7 + $l6);
__storeI6432(0 + 437080, $l18);
} while (false);
$__bloodpdfEngineG0 = ($l13 + 6576) & 0xFFFFFFFF;
return;
} while (false);
F41::run(131113671, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(131113671, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(131113671, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(197957450, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(197957450, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(197957450, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(197957450, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(197957450, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(197957450, 213);
throw new \RuntimeException('wasm trap: unreachable');
}
}
