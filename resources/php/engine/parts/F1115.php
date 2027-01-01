<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1115 {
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
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0.0;
$l79 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 1552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = __loadI328U($l3 + 3053);
$l12 = ($l3 + 2312) & 0xFFFFFFFF;
F870::run(($l11 + 352) & 0xFFFFFFFF, $l2, $t0, $l12, $l10);
$t1 = __loadI64($l11 + 368);
__storeI64($l11 + 832, $t1);
$t2 = __loadI64($l11 + 360);
__storeI64($l11 + 824, $t2);
$t3 = __loadI64($l11 + 352);
__storeI64($l11 + 816, $t3);
do {
$t4 = __loadI64($l3 + 2680);
$l13 = $t4;
$t5 = ($l13 === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l3 + 2672);
$l10 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l13 === 0);
if ($t7) { break 2; }
do {
do {
$t8 = __loadI64((($l10 + 16) & 0xFFFFFFFF));
$l14 = $t8;
$t9 = __loadI64((($l10 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l14 < -6917529027641081856));
$t10 = ((($l2) ? ((__shru64($l14, 56)) & 31) : $t9) !== 4);
if ($t10) { break 1; }
$t11 = __loadI32($l10);
$t12 = __loadI32((($l2) ? $l10 : $t11));
$t13 = ($t12 !== 1667330662);
if ($t13) { break 1; }
$t14 = __loadI32((($l10 + 24) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { break 2; }
} while (false);
$l13 = __add64($l13, -1);
$l10 = ($l10 + 32) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t16 = F344::run(($l11 + 816) & 0xFFFFFFFF, 1220816);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$t18 = __loadI64($l11 + 832);
$l13 = $t18;
$t19 = __loadI64($l11 + 824);
$l10 = (int)(($l13 < -6917529027641081856));
$l14 = ($l10) ? ((__shru64($l13, 56)) & 31) : $t19;
F97::run(($l11 + 984) & 0xFFFFFFFF, $l14);
$t20 = __loadI32($l11 + 816);
$l2 = ($l10) ? (($l11 + 816) & 0xFFFFFFFF) : $t20;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t21 = !__ltu64($l13, $l14);
if ($t21) { break 1; }
$l10 = ($l13 & 0xFFFFFFFF);
$l15 = __add64($l13, 2);
$t22 = !__ltu64($l15, $l14);
if ($t22) { break 4; }
$l16 = ($l2 + $l10) & 0xFFFFFFFF;
$t23 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$t24 = ($t23 !== 47);
if ($t24) { break 4; }
$t25 = __loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l17 = $t25;
do {
do {
do {
$t26 = __loadI328U($l16);
$l16 = $t26;
$t27 = ($l16 + 4294967247) & 0xFFFFFFFF;
if ($t27 === 0) { break 3; } elseif ($t27 === 1) { break 2; } elseif ($t27 === 2) { break 1; } else { break 2; }
} while (false);
$t28 = (($l17 & 255) !== 52);
if ($t28) { break 6; }
$l10 = 1048576;
$l15 = 2;
break 5;
} while (false);
$t29 = ($l16 !== 50);
if ($t29) { break 5; }
$t30 = (($l17 & 255) !== 51);
if ($t30) { break 5; }
$l10 = 1049024;
$l15 = 3;
break 4;
} while (false);
$l16 = (($l17 + 4294967246) & 0xFFFFFFFF) & 255;
$t31 = ($l16 < 3);
if ($t31) { break 2; }
break 4;
} while (false);
F267::run(($l11 + 328) & 0xFFFFFFFF, ($l11 + 984) & 0xFFFFFFFF);
$t32 = __loadI64($l11 + 344);
$l13 = $t32;
$t33 = __loadI64($l11 + 336);
$l14 = $t33;
$t34 = __loadI32($l11 + 328);
$l10 = $t34;
do {
$t35 = __loadI64($l11 + 832);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 832, $l13);
__storeI64($l11 + 824, $l14);
__storeI32($l11 + 820, 0);
__storeI32($l11 + 816, $l10);
break 6;
} while (false);
$t37 = __loadI64((($l16 << (3 & 31)) & 0xFFFFFFFF) + 1230376);
$l15 = $t37;
$t38 = ($l15 === 0);
if ($t38) { break 2; }
$t39 = __loadI32((($l16 << (2 & 31)) & 0xFFFFFFFF) + 1230360);
$l10 = $t39;
} while (false);
F98::run(($l11 + 984) & 0xFFFFFFFF, $l10, $l15);
$l15 = 3;
break 2;
} while (false);
$t40 = __loadI328U((($l2 + $l10) & 0xFFFFFFFF));
F99::run(($l11 + 984) & 0xFFFFFFFF, $t40);
$l15 = 1;
} while (false);
$l13 = __add64($l13, $l15);
continue 1;
}
} while (false);
do {
do {
do {
$t41 = __loadI328U($l3 + 3055);
$l10 = $t41;
$t42 = ($l10 > 5);
if ($t42) { break 1; }
$l18 = 1;
$t43 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 44) === 0);
if ($t43) { break 1; }
F1322::run(($l11 + 304) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l10);
$t44 = __loadI64($l11 + 320);
$l13 = $t44;
$t45 = __loadI64($l11 + 312);
$l14 = $t45;
$t46 = __loadI32($l11 + 308);
$l2 = $t46;
$t47 = __loadI32($l11 + 304);
$l16 = $t47;
$t48 = __loadI64($l11 + 832);
$t49 = ($t48 >= 1);
if ($t49) { break 2; }
break 3;
} while (false);
$t50 = __loadF64($l3 + 2848);
F1323::run(($l11 + 280) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l10, $t50);
$l18 = 0;
$t51 = __loadI64($l11 + 296);
$l13 = $t51;
$t52 = __loadI64($l11 + 288);
$l14 = $t52;
$t53 = __loadI32($l11 + 284);
$l2 = $t53;
$t54 = __loadI32($l11 + 280);
$l16 = $t54;
$t55 = __loadI64($l11 + 832);
$t56 = ($t55 < 1);
if ($t56) { break 2; }
} while (false);
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 792, $l16);
__storeI32($l11 + 796, $l2);
__storeI64($l11 + 800, $l14);
__storeI64($l11 + 808, $l13);
do {
do {
$t57 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l14) !== 0);
if ($t57) { break 1; }
$t58 = ($l13 < 1);
if ($t58) { break 2; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 2;
} while (false);
$t59 = F1205::run($l1, $l3);
$l17 = $t59;
$t60 = __loadF64($l3 + 2808);
$l19 = $t60;
$t61 = F117::run($l1, $l17, $l19);
$l20 = $t61;
$t62 = F118::run($l1, $l17, $l19);
$l21 = $t62;
$t63 = F1103::run($l1, $l17, $l3);
$l22 = $t63;
$t64 = __loadI32($l3 + 1952);
$t65 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
$t66 = __loadI3216U($l3 + 3012);
$l23 = $t66;
$t67 = __loadI328U($l3 + 3049);
$l24 = $t67;
$t68 = F1149::run($l1, $l17, $t64, $t65, $l23, $l24, 32);
$l25 = $t68;
$l26 = $l19;
do {
$t69 = __loadI328U($l3 + 3101);
$l27 = $t69;
$t70 = ($l27 !== 2);
if ($t70) { break 1; }
$l26 = 0.0;
$t71 = ($l19 <= (0.0));
if ($t71) { break 1; }
$l26 = (\floor(((($l19 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
} while (false);
$t72 = __loadF64($l3 + 2824);
$l28 = $t72;
$t73 = __loadI328U($l3 + 3102);
$l29 = $t73;
$t74 = __loadI328U($l3 + 3103);
$l30 = $t74;
$t75 = F1113::run($l1, $l25, 1244208, $l26, $l28, $l29, $l30);
$l31 = $t75;
$t76 = __loadF64($l3 + 2832);
$l32 = $t76;
F1104::run(($l11 + 720) & 0xFFFFFFFF, $l1, $l17, $l3);
do {
$t77 = (($l8 & 1) === 0);
if ($t77) { break 1; }
__storeI64($l11 + 720, 0);
__storeI328($l11 + 780, 0);
__storeI64($l11 + 728, 0);
__storeI328($l11 + 736, 0);
} while (false);
$l2 = (int)(($l10 === 4));
__copy($__bloodpdfEngineM, ($l11 + 648) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, 72);
__storeF64($l11 + 672, $l26);
$t78 = F153::run($l3);
$l8 = $t78 & 1;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
do {
$l37 = $l7 & 1;
$t79 = ($l37 === 0);
if ($t79) { break 1; }
$t80 = F255::run(($l3 + 1760) & 0xFFFFFFFF, 0.0);
$t81 = __loadF64($l3 + 2744);
$t82 = __loadI328U((($l3 + 2756) & 0xFFFFFFFF));
$t83 = F888::run($t81, $t82);
$l34 = $t80 + $t83;
$t84 = F255::run(($l3 + 1712) & 0xFFFFFFFF, 0.0);
$t85 = __loadF64($l3 + 2712);
$t86 = __loadI328U((($l3 + 2724) & 0xFFFFFFFF));
$t87 = F888::run($t85, $t86);
$l35 = $t84 + $t87;
$t88 = F255::run(($l3 + 1688) & 0xFFFFFFFF, 0.0);
$t89 = __loadF64($l3 + 2696);
$t90 = __loadI328U((($l3 + 2708) & 0xFFFFFFFF));
$t91 = F888::run($t89, $t90);
$l33 = $t88 + $t91;
$t92 = F255::run(($l3 + 1736) & 0xFFFFFFFF, 0.0);
$t93 = __loadF64($l3 + 2728);
$t94 = __loadI328U((($l3 + 2740) & 0xFFFFFFFF));
$t95 = F888::run($t93, $t94);
$l36 = $t92 + $t95;
} while (false);
$l38 = ((($l11 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = $l18 | $l2;
$l26 = -$l21;
$l39 = $l31 + $l32;
$l40 = ($l37) ? $l4 : 4294967295;
$l41 = ($l8) ? $l4 : 4294967295;
$t96 = __loadI64($l11 + 808);
$l13 = $t96;
$t97 = __loadI64($l11 + 800);
$l14 = (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t97;
$l42 = $l7 & 1;
$l43 = ($l11 + 1176) & 0xFFFFFFFF;
$l44 = ($l11 + 1304) & 0xFFFFFFFF;
$l45 = ($l11 + 1272) & 0xFFFFFFFF;
$l46 = ((($l11 + 1008) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$t98 = __loadF64($l9 + 24);
$l47 = $t98;
$t99 = __loadF64($l9 + 16);
$l48 = $t99;
$t100 = __loadF64($l9 + 8);
$l49 = $t100;
$t101 = __loadF64($l9);
$l50 = $t101;
$l51 = (($l11 + 1456) & 0xFFFFFFFF) | 4;
$l52 = ($l11 + 1152) & 0xFFFFFFFF;
$l53 = ((($l11 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l54 = ((($l11 + 1360) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t102 = __loadI64($l0 + 8);
$l55 = $t102;
$l56 = (int)(($l10 === 5));
$l57 = ($l3 + 1960) & 0xFFFFFFFF;
$l13 = 0;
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
do {
do {
do {
do {
do {
do {
do {
$t103 = !__ltu64($l13, $l14);
if ($t103) { break 1; }
$t104 = __loadI32($l11 + 792);
$t105 = __loadI64($l11 + 808);
$l58 = $t105;
$l37 = (int)(($l58 < -6917529027641081856));
$l8 = ($l37) ? (($l11 + 792) & 0xFFFFFFFF) : $t104;
$l59 = ($l13 & 0xFFFFFFFF);
$l10 = ($l8 + $l59) & 0xFFFFFFFF;
$t106 = __loadI328U($l10);
$l2 = $t106;
$t107 = (($l16 & ((int)(($l2 === 10)))) === 0);
if ($t107) { break 2; }
__storeI328($l11 + 1008, 4);
F1120::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l17, 0.0, $l20, $l26, $l22, $l6);
$l13 = __add64($l13, 1);
continue 17;
} while (false);
do {
$t108 = __loadI64($l11 + 808);
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
} while (false);
$t110 = __loadI64($l0 + 8);
$l13 = $t110;
$t111 = __loadI64($l0 + 16);
$l15 = $t111;
$t112 = ($l15 === 0);
if ($t112) { break 2; }
$t113 = __loadI32($l0);
$l10 = $t113;
$l14 = $l13;
break 3;
} while (false);
do {
$t114 = ($l18 ^ 1) | ((int)(($l2 !== 9)));
if ($t114) { break 1; }
$t115 = __loadF64($l3 + 2848);
$l21 = $t115;
$t116 = __loadI328U($l3 + 3057);
__storeI328($l11 + 1024, $t116);
__storeF64($l11 + 1016, $l21);
__storeI328($l11 + 1008, 2);
F1331::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l25, 0.0, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l13 = __add64($l13, 1);
continue 16;
} while (false);
$t117 = ($l2 === 9);
if ($t117) { break 12; }
$t118 = ($l2 === 32);
if ($t118) { break 12; }
$l60 = 1;
$l15 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l61 = 0;
$t119 = !__ltu64($l15, $l14);
if ($t119) { break 14; }
$t120 = __loadI32($l11 + 792);
$t121 = __loadI64($l11 + 808);
$l2 = ($l15 & 0xFFFFFFFF);
$t122 = __loadI328U(((((($t121 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t120) + $l2) & 0xFFFFFFFF));
$l10 = $t122;
$t123 = ($l10 === 9);
if ($t123) { break 14; }
$t124 = ($l10 === 32);
if ($t124) { break 14; }
$l10 = __s8_32($l10 & 255);
$t125 = $l16 & ((int)(($l10 === 10)));
if ($t125) { break 14; }
do {
$t126 = F1339::run(($l11 + 792) & 0xFFFFFFFF, $l13, $l15);
$t127 = (($t126 & 1) === 0);
if ($t127) { break 1; }
$l15 = __add64($l15, 1);
break 15;
} while (false);
do {
$t128 = ($l10 !== 63);
if ($t128) { break 1; }
$l60 = 1;
$l62 = 0;
$l15 = __add64($l15, 1);
$t129 = F1320::run(($l11 + 792) & 0xFFFFFFFF, $l15);
$t130 = (($t129 & 1) === 0);
if ($t130) { continue 2; }
break 16;
} while (false);
do {
$t131 = (__s32($l10) < __s32(0));
if ($t131) { break 1; }
$l15 = __add64($l15, 1);
$l60 = 1;
continue 2;
} while (false);
F160::run(($l11 + 608) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l15);
$t132 = __loadI64($l11 + 616);
$l58 = $t132;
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
$t133 = __loadI32($l11 + 608);
$l10 = $t133;
$t134 = ($l10 === 173);
if ($t134) { break 1; }
$t135 = ($l10 === 8212);
if ($t135) { break 2; }
do {
$t136 = ($l10 === 8288);
if ($t136) { break 1; }
$t137 = ($l10 !== 8203);
if ($t137) { break 4; }
$l62 = 1;
$l60 = 1;
break 27;
} while (false);
$l58 = __add64($l15, $l58);
$t138 = __ltu64($l58, $l15);
if ($t138) { break 6; }
$l60 = 0;
$l15 = $l58;
continue 12;
} while (false);
$l61 = 1;
$t139 = __loadI328U($l3 + 3064);
$t140 = ($t139 !== 1);
if ($t140) { break 22; }
$l58 = __add64($l15, $l58);
$t141 = __ltu64($l58, $l15);
if ($t141) { break 6; }
$l60 = 1;
$l15 = $l58;
continue 11;
} while (false);
$l60 = 1;
$t142 = F1321::run(($l11 + 792) & 0xFFFFFFFF, $l15, $l13);
$t143 = (($t142 & 1) === 0);
if ($t143) { break 2; }
break 20;
} while (false);
$t144 = ((($l10 + 4294959085) & 0xFFFFFFFF) > 1);
if ($t144) { break 2; }
} while (false);
$l58 = __add64($l15, $l58);
$t145 = __ltu64($l58, $l15);
if ($t145) { break 4; }
$l60 = 1;
$l15 = $l58;
$l62 = 0;
$t146 = F1320::run(($l11 + 792) & 0xFFFFFFFF, $l58);
$t147 = (($t146 & 1) === 0);
if ($t147) { continue 8; }
break 22;
} while (false);
$t148 = __loadI328U($l3 + 3063);
$l8 = $t148;
do {
$t149 = ((($l10 + 4294963643) & 0xFFFFFFFF) < 4294967291);
if ($t149) { break 1; }
$t150 = $l8 & 1;
if ($t150) { break 1; }
$l10 = 1;
do {
$t151 = __ltu64($l15, 3);
if ($t151) { break 1; }
$l10 = 1;
$t152 = __loadI32($l11 + 792);
$t153 = __loadI64($l11 + 808);
$l2 = (((($t153 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t152) + $l2) & 0xFFFFFFFF;
$t154 = __loadI328U((($l2 + 4294967293) & 0xFFFFFFFF));
$t155 = ($t154 !== 224);
if ($t155) { break 1; }
$l10 = 1;
$t156 = __loadI328U((($l2 + 4294967294) & 0xFFFFFFFF));
$t157 = ($t156 !== 185);
if ($t157) { break 1; }
$t158 = __loadI328U((($l2 + 4294967295) & 0xFFFFFFFF));
$l10 = (int)(($t158 !== 140));
} while (false);
$t159 = $l60 & (((int)(__ltu64($l13, $l15))) & $l10);
if ($t159) { break 19; }
$l58 = __add64($l15, $l58);
$t160 = __ltu64($l58, $l15);
if ($t160) { break 5; }
$l60 = 1;
$l15 = $l58;
continue 8;
} while (false);
do {
do {
$t161 = $l8 & 1;
if ($t161) { break 1; }
$t162 = F161::run($l10);
$t163 = $t162 & 1;
if ($t163) { break 2; }
break 8;
} while (false);
$t164 = ((($l10 + 4294955007) & 0xFFFFFFFF) < 2);
if ($t164) { break 1; }
$t165 = ($l10 !== 65292);
if ($t165) { break 7; }
} while (false);
do {
$t166 = (($l60 ^ 4294967295) | ((int)(!__ltu64($l13, $l15)))) & 1;
if ($t166) { break 1; }
$l60 = 1;
$t167 = F164::run($l10);
$t168 = (($t167 & 1) === 0);
if ($t168) { break 18; }
} while (false);
$l58 = __add64($l15, $l58);
$t169 = __ltu64($l58, $l15);
if ($t169) { break 5; }
$l60 = 1;
$l15 = $l58;
$t170 = F162::run($l10);
$t171 = $t170 & 1;
if ($t171) { continue 7; }
$t172 = !__ltu64($l58, $l14);
if ($t172) { continue 7; }
do {
$t173 = __loadI32($l11 + 792);
$t174 = __loadI64($l11 + 808);
$t175 = __loadI328U(((((($t174 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t173) + (($l58 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = ($t175 + 4294967287) & 0xFFFFFFFF;
$t176 = ($l10 > 23);
if ($t176) { break 1; }
$t177 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388611;
if ($t177) { continue 8; }
} while (false);
F160::run(($l11 + 592) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l15);
$t178 = __loadI32($l11 + 592);
$l10 = $t178;
$t179 = ($l10 === 8288);
if ($t179) { continue 7; }
$l60 = 1;
$l62 = 0;
$t180 = F164::run($l10);
$t181 = $t180 & 1;
if ($t181) { continue 7; }
break 21;
} while (false);
F45::run(950921479, 562);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 702);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 750);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l58 = __add64($l15, $l58);
$t182 = __ltu64($l58, $l15);
if ($t182) { break 1; }
$l60 = 1;
$l15 = $l58;
continue 2;
} while (false);
break;
}
F45::run(950921479, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t183 = !__ltu64($l55, $l13);
if ($t183) { break 2; }
$t184 = __loadI32($l0);
$l10 = $t184;
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1111::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$t185 = __loadI32($l11 + 1008);
$l10 = $t185;
$t186 = __loadI64($l11 + 1016);
$l14 = $t186;
$t187 = __loadI64($l11 + 1024);
$l15 = $t187;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l14);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
$l58 = __sub64($l13, $l55);
$l13 = (__ltu64($l13, $l58)) ? 0 : $l58;
$l10 = ((((__mul32((($l55 & 0xFFFFFFFF)), 352)) + $l10) & 0xFFFFFFFF) + 316) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t188 = ($l13 === 0);
if ($t188) { break 2; }
__storeI32($l10, $l4);
$l13 = __add64($l13, -1);
$l10 = ($l10 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t189 = $l5;
if ($t189) { break 2; }
$l13 = $l14;
break 7;
} while (false);
$t190 = $l5;
if ($t190) { break 2; }
break 5;
} while (false);
$t191 = (((int)(($l15 === 0))) === 0);
if ($t191) { break 2; }
$l13 = $l14;
} while (false);
$t192 = !__ltu64($l55, $l13);
if ($t192) { break 3; }
$t193 = __loadI32($l0);
$l10 = $t193;
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1111::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$t194 = __loadI32($l11 + 1008);
$l10 = $t194;
$t195 = __loadI64($l11 + 1016);
$l58 = $t195;
$t196 = __loadI64($l11 + 1024);
$l15 = $t196;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l58);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
$l14 = $l13;
break 2;
} while (false);
$t197 = __loadI32($l0);
$l10 = $t197;
$l58 = $l14;
} while (false);
$l13 = __sub64($l14, $l55);
$l13 = (__ltu64($l14, $l13)) ? 0 : $l13;
$l10 = ((((__mul32((($l55 & 0xFFFFFFFF)), 352)) + $l10) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t198 = (((int)(($l13 === 0))) === 0);
if ($t198) { break 1; }
$l13 = $l58;
break 4;
} while (false);
__storeI32($l10, $l5);
$l13 = __add64($l13, -1);
$l10 = ($l10 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = 0;
} while (false);
$t199 = (($l7 & 1) === 0);
if ($t199) { break 7; }
$t200 = !__ltu64($l55, $l13);
if ($t200) { break 7; }
$t201 = __loadI32($l0);
$l10 = $t201;
$l2 = 0;
do {
$t202 = ($l15 !== 0);
if ($t202) { break 1; }
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1111::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$t203 = __loadI32($l11 + 1008);
$l10 = $t203;
$t204 = __loadI64($l11 + 1016);
$l13 = $t204;
$t205 = __loadI64($l11 + 1024);
$l14 = $t205;
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l13);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
$l2 = (int)(($l14 === 0));
} while (false);
__storeF64((((($l10 + (__mul32((($l55 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 264) & 0xFFFFFFFF), $l34);
do {
$l14 = __add64($l13, -1);
$t206 = !__ltu64($l55, $l14);
if ($t206) { break 1; }
$t207 = __loadI328U((($l10 + (__mul32((($l14 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF));
$l14 = (($t207 === 5)) ? (__add64($l13, -2)) : $l14;
} while (false);
do {
$t208 = ($l2 === 0);
if ($t208) { break 1; }
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1111::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$t209 = __loadI32($l11 + 1008);
$l10 = $t209;
$t210 = __loadI64($l11 + 1016);
$l13 = $t210;
$t211 = __loadI64($l11 + 1024);
__storeI64($l0 + 16, $t211);
__storeI64($l0 + 8, $l13);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
__storeF64((((($l10 + (__mul32((($l14 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF), $l35);
break 7;
} while (false);
$l62 = 0;
break 4;
} while (false);
$l62 = 0;
$l60 = 1;
break 3;
} while (false);
do {
do {
do {
do {
$t212 = ($l18 === 0);
if ($t212) { break 1; }
$t213 = $l56;
if ($t213) { break 2; }
$l63 = __sub64($l14, $l13);
$l10 = ($l8 + $l59) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t214 = ($l63 !== $l15);
if ($t214) { break 1; }
$l15 = $l63;
$l63 = $l14;
break 6;
} while (false);
do {
$t215 = __loadI328U($l10);
$t216 = ($t215 !== 32);
if ($t216) { break 1; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 2;
} while (false);
break;
}
$l63 = __add64($l13, $l15);
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t217 = ($l14 !== $l13);
if ($t217) { break 1; }
$l13 = $l14;
break 4;
} while (false);
do {
$t218 = __loadI328U($l10);
$l2 = $t218;
$t219 = ($l2 === 32);
if ($t219) { break 1; }
$t220 = ($l2 !== 9);
if ($t220) { break 4; }
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$l63 = __add64($l13, 1);
$l15 = ((int)(($l2 === 32)));
break 2;
} while (false);
__storeI328($l11 + 1040, 1);
__storeI64($l11 + 1032, 0);
__storeI64($l11 + 1024, 1);
__storeI32($l11 + 1020, 0);
__storeI32($l11 + 1016, 1093900);
__storeI328($l11 + 1008, 1);
F1331::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 648) & 0xFFFFFFFF, $l40, $l41, $l25, $l39, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
continue 4;
} while (false);
__storeI32($l11 + 500, 0);
__storeI32($l11 + 496, $l8);
__storeI64($l11 + 512, (($l58 === 0)) ? 0 : -5764607523034234880);
$t221 = __loadI64($l11 + 800);
$l58 = ($l37) ? ((__shru64($l58, 56)) & 31) : $t221;
__storeI64($l11 + 504, $l58);
do {
$t222 = __ltu64($l63, $l13);
if ($t222) { break 1; }
$t223 = __ltu64($l58, $l63);
if ($t223) { break 1; }
F524::run(($l11 + 256) & 0xFFFFFFFF, ($l11 + 496) & 0xFFFFFFFF, $l13, $l63, 0, 1901842959);
$t224 = __loadI64($l11 + 256);
$l58 = $t224;
__storeI64($l11 + 624, $l58);
$t225 = __loadI64($l11 + 272);
$l13 = $t225;
__storeI64($l11 + 640, $l13);
$t226 = __loadI64($l11 + 264);
$l64 = $t226;
__storeI64($l11 + 632, $l64);
__storeI64($l11 + 488, $l13);
__storeI64($l11 + 472, $l58);
__storeI64($l11 + 480, $l64);
do {
do {
$t227 = ($l13 > 0);
if ($t227) { break 1; }
$t228 = ($l13 !== -5764607523034234880);
if ($t228) { break 2; }
} while (false);
F73::run(($l11 + 472) & 0xFFFFFFFF);
} while (false);
do {
$t229 = ($l13 < 1);
if ($t229) { break 1; }
F64::run(($l11 + 624) & 0xFFFFFFFF);
} while (false);
$t230 = __loadI64($l11 + 488);
__storeI64($l38 + 16, $t230);
$t231 = __loadI64($l11 + 480);
__storeI64($l38 + 8, $t231);
$t232 = __loadI64($l11 + 472);
__storeI64($l38, $t232);
$t233 = F1113::run($l1, $l25, ($l11 + 472) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t233;
__storeI328($l11 + 1040, 0);
__storeI328($l11 + 1008, 1);
F1331::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l25, $l21 + ($l32 * (__u64tof($l15))), $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l13 = $l63;
continue 4;
} while (false);
F48::run(950921479, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l62 = 0;
$l60 = 0;
} while (false);
do {
$t234 = !__ltu64($l13, $l15);
if ($t234) { break 1; }
__storeI32($l11 + 452, 0);
$t235 = __loadI64($l11 + 808);
$l58 = $t235;
__storeI64($l11 + 464, (($l58 === 0)) ? 0 : -5764607523034234880);
$t236 = __loadI32($l11 + 792);
$l10 = (int)(($l58 < -6917529027641081856));
__storeI32($l11 + 448, ($l10) ? (($l11 + 792) & 0xFFFFFFFF) : $t236);
$t237 = __loadI64($l11 + 800);
$l58 = ($l10) ? ((__shru64($l58, 56)) & 31) : $t237;
__storeI64($l11 + 456, $l58);
do {
do {
do {
do {
do {
do {
$t238 = __ltu64($l58, $l15);
if ($t238) { break 1; }
F524::run(($l11 + 232) & 0xFFFFFFFF, ($l11 + 448) & 0xFFFFFFFF, $l13, $l15, 0, 1901842959);
$t239 = __loadI64($l11 + 232);
$l58 = $t239;
__storeI64($l11 + 568, $l58);
$t240 = __loadI64($l11 + 248);
$l13 = $t240;
__storeI64($l11 + 584, $l13);
$t241 = __loadI64($l11 + 240);
$l63 = $t241;
__storeI64($l11 + 576, $l63);
__storeI64($l11 + 560, $l13);
__storeI64($l11 + 544, $l58);
__storeI64($l11 + 552, $l63);
do {
do {
$t242 = ($l13 > 0);
if ($t242) { break 1; }
$t243 = ($l13 !== -5764607523034234880);
if ($t243) { break 2; }
} while (false);
F73::run(($l11 + 544) & 0xFFFFFFFF);
} while (false);
do {
$t244 = ($l13 < 1);
if ($t244) { break 1; }
F64::run(($l11 + 568) & 0xFFFFFFFF);
} while (false);
$t245 = __loadI64($l11 + 544);
$l13 = $t245;
$t246 = __loadI64($l11 + 552);
$l58 = $t246;
$t247 = __loadI64($l11 + 560);
__storeI64($l11 + 976, $t247);
__storeI64($l11 + 968, $l58);
__storeI64($l11 + 960, $l13);
$t248 = __loadI328U($l3 + 3065);
$t249 = ($t248 !== 1);
if ($t249) { break 5; }
$t250 = __loadI328U($l3 + 3064);
$t251 = $t250;
if ($t251) { break 5; }
F65::run(($l11 + 208) & 0xFFFFFFFF, $l12);
$t252 = __loadI64($l11 + 224);
$l63 = $t252;
__storeI64($l11 + 1376, $l63);
$t253 = __loadI64($l11 + 216);
__storeI64($l11 + 1368, $t253);
$t254 = __loadI64($l11 + 208);
__storeI64($l11 + 1360, $t254);
F831::run(($l11 + 184) & 0xFFFFFFFF, ($l11 + 1360) & 0xFFFFFFFF);
$t255 = __loadI64($l11 + 200);
$l13 = $t255;
$t256 = __loadI64($l11 + 192);
$l58 = $t256;
$t257 = __loadI32($l11 + 188);
$l2 = $t257;
$t258 = __loadI32($l11 + 184);
$l10 = $t258;
do {
$t259 = ($l63 < 1);
if ($t259) { break 1; }
F64::run(($l11 + 1360) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 1012, $l2);
__storeI32($l11 + 1008, $l10);
__storeI64($l11 + 1024, $l13);
__storeI64($l11 + 1016, $l58);
do {
$l63 = __shru64($l13, 56);
$l2 = (int)(($l13 < -6917529027641081856));
$t260 = __ltu64(1, (($l2) ? ($l63 & 30) : $l58));
if ($t260) { break 1; }
$t261 = ($l13 >= 1);
if ($t261) { break 4; }
break 6;
} while (false);
$t262 = F66::run(($l11 + 1008) & 0xFFFFFFFF, 1220264);
$t263 = (($t262 & 1) === 0);
if ($t263) { break 2; }
do {
do {
do {
do {
$t264 = ((($l2) ? ($l63 & 31) : $l58) !== 2);
if ($t264) { break 1; }
$t265 = ($l13 >= 1);
if ($t265) { break 2; }
break 4;
} while (false);
$t266 = __loadI328U((((($l2) ? (($l11 + 1008) & 0xFFFFFFFF) : $l10) + 2) & 0xFFFFFFFF));
$l10 = $t266;
$t267 = ($l10 !== 45);
if ($t267) { break 2; }
$t268 = ($l13 < 1);
if ($t268) { break 3; }
} while (false);
F64::run(($l11 + 1008) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t269 = ($l13 < 1);
if ($t269) { break 1; }
F64::run(($l11 + 1008) & 0xFFFFFFFF);
} while (false);
$t270 = ($l10 !== 95);
if ($t270) { break 6; }
} while (false);
$t271 = __loadI64($l11 + 976);
$l13 = $t271;
$t272 = __loadI64($l11 + 968);
$t273 = __ltu64(((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t272), 5);
if ($t273) { break 5; }
$t274 = F1340::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF);
$t275 = (($t274 & 1) === 0);
if ($t275) { break 5; }
$t276 = __loadI64($l11 + 976);
$l64 = $t276;
$t277 = __loadI64($l11 + 968);
$l10 = (int)(($l64 < -6917529027641081856));
$l63 = ($l10) ? ((__shru64($l64, 56)) & 31) : $t277;
$l65 = 0;
$t278 = __loadI32($l11 + 960);
$l8 = ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t278;
$l10 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t279 = ($l63 !== $l65);
if ($t279) { break 1; }
$l65 = $l63;
break 6;
} while (false);
$t280 = __loadI328U($l10);
$t281 = ((((($t280 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t281) { break 5; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l65 = __add64($l65, 1);
continue 1;
}
} while (false);
F48::run(950921479, 830);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t282 = ($l13 < 1);
if ($t282) { break 3; }
} while (false);
F64::run(($l11 + 1008) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = ((($l8 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l13 = $l63;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = $l13;
$t283 = !__ltu64($l65, $l58);
if ($t283) { break 2; }
$l13 = __add64($l58, -1);
$t284 = __loadI328U($l10);
$l2 = $t284;
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t285 = ((((($l2 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t285) { continue 1; }
break;
}
$t286 = __ltu64((__sub64($l58, $l65)), 5);
if ($t286) { break 1; }
__storeI64($l11 + 872, $l63);
__storeI32($l11 + 868, 0);
__storeI32($l11 + 864, $l8);
__storeI64($l11 + 880, (($l64 === 0)) ? 0 : -5764607523034234880);
F524::run(($l11 + 160) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, $l65, $l58, 0, 73452479);
$t287 = __loadI64($l11 + 160);
$l58 = $t287;
__storeI64($l11 + 936, $l58);
$t288 = __loadI64($l11 + 176);
$l13 = $t288;
__storeI64($l11 + 952, $l13);
$t289 = __loadI64($l11 + 168);
$l63 = $t289;
__storeI64($l11 + 944, $l63);
__storeI64($l11 + 928, $l13);
__storeI64($l11 + 912, $l58);
__storeI64($l11 + 920, $l63);
do {
do {
$t290 = ($l13 > 0);
if ($t290) { break 1; }
$t291 = ($l13 !== -5764607523034234880);
if ($t291) { break 2; }
} while (false);
F73::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t292 = ($l13 < 1);
if ($t292) { break 1; }
F64::run(($l11 + 936) & 0xFFFFFFFF);
} while (false);
$l63 = 0;
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
$l59 = 1;
$l37 = 0;
do {
$t293 = __loadI64($l11 + 928);
$l66 = $t293;
$t294 = __loadI64($l11 + 920);
$l10 = (int)(($l66 < -6917529027641081856));
$l67 = ($l10) ? ((__shru64($l66, 56)) & 31) : $t294;
$t295 = __ltu64($l67, 5);
if ($t295) { break 1; }
F97::run(($l11 + 1360) & 0xFFFFFFFF, __add64($l67, 2));
F1341::run(($l11 + 1360) & 0xFFFFFFFF, 46);
$t296 = __loadI32($l11 + 912);
$l2 = ($l10) ? (($l11 + 912) & 0xFFFFFFFF) : $t296;
$l13 = $l67;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t297 = ($l13 === 0);
if ($t297) { break 2; }
do {
do {
$t298 = __loadI328U($l2);
$l10 = $t298;
$t299 = (((($l10 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t299) { break 1; }
$l8 = $l10 & 255;
$t300 = ($l8 <= 96);
if ($t300) { break 5; }
$t301 = ($l8 < 123);
if ($t301) { break 2; }
$t302 = __loadI64($l11 + 1376);
$t303 = (((int)(($t302 === 0))) === 0);
if ($t303) { break 6; }
break 8;
} while (false);
$l10 = $l10 | 32;
} while (false);
F1341::run(($l11 + 1360) & 0xFFFFFFFF, $l10);
$l13 = __add64($l13, -1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1341::run(($l11 + 1360) & 0xFFFFFFFF, 46);
$l58 = 1;
$t304 = __loadI64($l11 + 1368);
$l64 = $t304;
$t305 = F270::run(__add64($l64, 1), 1, 949930561);
$l68 = $t305;
F97::run(($l11 + 1528) & 0xFFFFFFFF, 16);
F97::run(($l11 + 1504) & 0xFFFFFFFF, 17);
$l69 = ($l68 & 0xFFFFFFFF);
$t306 = __loadI32($l11 + 1360);
$l70 = $t306;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t307 = __ltu64(1288, $l58);
if ($t307) { break 4; }
$l10 = ((($l58 & 0xFFFFFFFF)) + 1085519) & 0xFFFFFFFF;
$l2 = $l10;
$l13 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l71 = 1289;
do {
do {
$t308 = ($l13 === 1289);
if ($t308) { break 1; }
$t309 = __loadI328U($l2);
$t310 = ($t309 !== 59);
if ($t310) { break 2; }
$l71 = $l13;
} while (false);
__storeI64($l11 + 1512, 0);
__storeI64($l11 + 1536, 0);
F1341::run(($l11 + 1504) & 0xFFFFFFFF, 0);
$l13 = __sub64($l71, $l58);
$l13 = (__ltu64($l71, $l13)) ? 0 : $l13;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t311 = ($l13 === 0);
if ($t311) { break 2; }
do {
do {
$t312 = __loadI328U($l10);
$l2 = $t312;
$l8 = ($l2 + 4294967248) & 0xFFFFFFFF;
$t313 = (($l8 & 255) < 10);
if ($t313) { break 1; }
F1341::run(($l11 + 1528) & 0xFFFFFFFF, $l2);
F1341::run(($l11 + 1504) & 0xFFFFFFFF, 0);
break 2;
} while (false);
$t314 = __loadI64($l11 + 1512);
$l58 = $t314;
$l63 = __add64($l58, -1);
$t315 = __ltu64($l58, $l63);
if ($t315) { break 4; }
$t316 = __loadI32($l11 + 1504);
__storeI328((($t316 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
} while (false);
$l13 = __add64($l13, -1);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t317 = __loadI64($l11 + 1536);
$l63 = $t317;
$t318 = !__ltu64((__add64($l63, -1)), $l64);
if ($t318) { break 2; }
$l72 = __add64($l63, 1);
$l73 = __sub64($l64, $l63);
$l58 = 0;
$t319 = __loadI32($l11 + 1504);
$l74 = $t319;
$t320 = __loadI64($l11 + 1512);
$l75 = $t320;
$t321 = __loadI32($l11 + 1528);
$l76 = $t321;
$l59 = $l69;
$l37 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t322 = __ltu64($l73, $l58);
if ($t322) { break 3; }
$l77 = __add64($l58, 1);
$l13 = 0;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t323 = ($l63 !== $l13);
if ($t323) { break 1; }
$l10 = 0;
$l13 = $l72;
$l58 = $l75;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t324 = ($l13 === 0);
if ($t324) { break 5; }
$t325 = ($l58 === 0);
if ($t325) { break 4; }
do {
$t326 = __loadI328U((($l74 + $l10) & 0xFFFFFFFF));
$l2 = $t326;
$l8 = ($l59 + $l10) & 0xFFFFFFFF;
$t327 = __loadI328U($l8);
$t328 = ($l2 <= $t327);
if ($t328) { break 1; }
__storeI328($l8, $l2);
} while (false);
$l13 = __add64($l13, -1);
$l58 = __add64($l58, -1);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t329 = !__ltu64((__add64($l58, $l13)), $l64);
if ($t329) { break 1; }
$l2 = ($l76 + $l10) & 0xFFFFFFFF;
$l8 = ($l37 + $l10) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t330 = __loadI328U($l8);
$t331 = __loadI328U($l2);
$t332 = ($t330 !== $t331);
if ($t332) { break 4; }
continue 2;
} while (false);
break;
}
F48::run(474965280, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(474965280, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = ($l59 + 1) & 0xFFFFFFFF;
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l58 = $l77;
continue 1;
}
} while (false);
F45::run(474965280, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l58 = __add64($l71, 1);
continue 3;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
break;
}
} while (false);
$t333 = __loadI64($l11 + 1376);
$t334 = ($t333 === 0);
if ($t334) { break 3; }
} while (false);
$t335 = __loadI6432U($l11 + 1360);
F85::run($t335);
break 2;
} while (false);
do {
$t336 = __loadI64($l11 + 1520);
$t337 = ($t336 === 0);
if ($t337) { break 1; }
$t338 = __loadI6432U($l11 + 1504);
F85::run($t338);
} while (false);
do {
$t339 = __loadI64($l11 + 1544);
$t340 = ($t339 === 0);
if ($t340) { break 1; }
$t341 = __loadI6432U($l11 + 1528);
F85::run($t341);
} while (false);
do {
$t342 = __loadI64($l11 + 1376);
$t343 = ($t342 === 0);
if ($t343) { break 1; }
F85::run($l70);
} while (false);
$l58 = __add64($l67, -4);
$l10 = ($l69 + 3) & 0xFFFFFFFF;
$l63 = __add64(((__ltu64(2, $l64)) ? $l64 : 2), -2);
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t344 = ($l58 === $l13);
if ($t344) { break 2; }
$t345 = ($l63 === $l13);
if ($t345) { break 3; }
do {
$t346 = __loadI328U($l10);
$t347 = (($t346 & 1) === 0);
if ($t347) { break 1; }
F755::run(($l11 + 1008) & 0xFFFFFFFF, __add64($l13, 2));
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
F85::run($l68 & 4294967295);
$t348 = __loadI64($l11 + 1024);
$l59 = (int)(($t348 === 0));
$t349 = __loadI64($l11 + 1016);
$l63 = $t349;
$t350 = __loadI32($l11 + 1008);
$l37 = $t350;
break 2;
} while (false);
F48::run(474965280, 242);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t351 = ($l66 < 1);
if ($t351) { break 1; }
F64::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
$t352 = ($l63 !== 0);
if ($t352) { break 2; }
$t353 = $l59;
if ($t353) { break 1; }
F85::run($l37);
} while (false);
do {
do {
do {
do {
$t354 = ($l27 === 0);
if ($t354) { break 1; }
F1235::run(($l11 + 88) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF, 1, $l12);
$t355 = __loadI64($l11 + 104);
$l13 = $t355;
__storeI64($l11 + 904, $l13);
$t356 = __loadI64($l11 + 96);
__storeI64($l11 + 896, $t356);
$t357 = __loadI64($l11 + 88);
__storeI64($l11 + 888, $t357);
$t358 = F1340::run($l1, $l17, ($l11 + 888) & 0xFFFFFFFF);
$l10 = $t358;
do {
$t359 = ($l13 < 1);
if ($t359) { break 1; }
F64::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
$t360 = $l10 & 1;
if ($t360) { break 2; }
} while (false);
$t361 = F1340::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF);
$t362 = (($t361 & 1) === 0);
if ($t362) { break 3; }
$t363 = ($l27 === 0);
if ($t363) { break 2; }
} while (false);
F950::run(($l11 + 1528) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF);
$t364 = __loadI32($l11 + 1528);
$l74 = $t364;
$l69 = ($l74 + 4) & 0xFFFFFFFF;
$t365 = __loadI328U($l3 + 3101);
$l70 = $t365;
$l13 = 0;
$t366 = __loadI64($l11 + 1536);
$l58 = $t366;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t367 = !__ltu64($l13, $l58);
if ($t367) { break 1; }
$l10 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t368 = __loadI32((($l74 + $l10) & 0xFFFFFFFF));
$l2 = $t368;
$t369 = F954::run($l2);
$l37 = $t369;
F75::run(($l11 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 2338211961);
$t370 = __loadI64($l11 + 56);
$l63 = $t370;
$t371 = __loadI32($l11 + 48);
$l8 = $t371;
__storeI32($l8, $l2);
__storeI32($l11 + 1508, 0);
__storeI64($l11 + 1520, $l63);
__storeI32($l11 + 1504, $l8);
$l76 = (int)((($l70 & 255) === 2));
$l59 = $l37 | $l76;
$l10 = ($l69 + $l10) & 0xFFFFFFFF;
__storeI64($l11 + 1512, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l13 = __add64($l13, 1);
$t372 = ($l58 !== $l13);
if ($t372) { break 1; }
$l13 = $l58;
break 4;
} while (false);
$t373 = __loadI32($l10);
$l8 = $t373;
$t374 = F954::run($l8);
$l2 = $t374;
$t375 = ($l37 ^ $l2) & 1;
if ($t375) { break 3; }
$t376 = ($l59 ^ ($l76 | $l2)) & 1;
if ($t376) { break 3; }
F133::run(($l11 + 1504) & 0xFFFFFFFF, $l8);
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t377 = __loadI64($l11 + 1544);
$t378 = ($t377 === 0);
if ($t378) { break 1; }
F85::run($l74);
} while (false);
$t379 = __loadI64($l11 + 976);
$t380 = ($t379 < 1);
if ($t380) { break 6; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
break 6;
} while (false);
$t381 = __loadI32($l11 + 1504);
$l2 = $t381;
$t382 = __loadI64($l11 + 1512);
F952::run(($l11 + 24) & 0xFFFFFFFF, $l2, $t382);
$t383 = __loadI64($l11 + 40);
$l63 = $t383;
$t384 = __loadI64($l11 + 32);
$l64 = $t384;
$t385 = __loadI32($l11 + 24);
$l10 = $t385;
do {
$t386 = __loadI64($l11 + 1520);
$t387 = ($t386 === 0);
if ($t387) { break 1; }
F85::run($l2);
} while (false);
__storeI64($l11 + 1496, $l63);
__storeI64($l11 + 1488, $l64);
__storeI32($l11 + 1484, 0);
__storeI32($l11 + 1480, $l10);
do {
do {
$t388 = (($l37 & 1) === 0);
if ($t388) { break 1; }
$t389 = __loadI64($l11 + 1496);
$l63 = $t389;
__storeI64($l11 + 1472, $l63);
$t390 = __loadI64($l11 + 1488);
__storeI64($l11 + 1464, $t390);
$t391 = __loadI64($l11 + 1480);
__storeI64($l11 + 1456, $t391);
do {
do {
$t392 = ($l63 > 0);
if ($t392) { break 1; }
$t393 = ($l63 !== -5764607523034234880);
if ($t393) { break 2; }
} while (false);
F73::run(($l11 + 1456) & 0xFFFFFFFF);
} while (false);
F1235::run($l11, ($l11 + 1480) & 0xFFFFFFFF, 1, $l12);
$t394 = __loadI64($l11 + 16);
$l63 = $t394;
$t395 = __loadI64($l11 + 8);
$l64 = $t395;
$t396 = __loadI32($l11 + 4);
$l2 = $t396;
$t397 = __loadI32($l11);
$l10 = $t397;
$t398 = __loadI64($l11 + 1496);
$t399 = ($t398 < 1);
if ($t399) { break 2; }
F64::run(($l11 + 1480) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l51, 0);
__storeI64($l51 + 8, 0);
$l2 = 0;
__storeI32($l51 + 16, 0);
__storeI32($l11 + 1456, 1097345);
} while (false);
__storeI64($l11 + 1448, $l63);
__storeI64($l11 + 1440, $l64);
__storeI32($l11 + 1436, $l2);
__storeI32($l11 + 1432, $l10);
$t400 = __loadF64($l3 + 2808);
$l21 = $t400;
$l31 = $l21;
do {
$t401 = (($l59 & 1) === 0);
if ($t401) { break 1; }
$l31 = 0.0;
$t402 = ($l21 <= (0.0));
if ($t402) { break 1; }
$l31 = (\floor(((($l21 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
} while (false);
F1104::run(($l11 + 1360) & 0xFFFFFFFF, $l1, $l17, $l3);
__storeF64($l11 + 1384, $l31);
$t403 = F117::run($l1, $l17, $l21);
$l78 = $t403;
$t404 = F118::run($l1, $l17, $l21);
$l79 = $t404;
$t405 = F1103::run($l1, $l17, $l3);
$l21 = $t405;
$t406 = __loadF64($l3 + 2824);
$t407 = __loadI328U($l3 + 3102);
$t408 = __loadI328U($l3 + 3103);
$t409 = F1309::run($l1, $l17, ($l11 + 1432) & 0xFFFFFFFF, $l31, $t406, $t407, $t408);
$l31 = $t409;
$t410 = __loadI64($l6 + 16);
__storeI64($l52 + 16, $t410);
$t411 = __loadI64($l11 + 1448);
__storeI64($l53 + 16, $t411);
$t412 = __loadI64($l11 + 1440);
__storeI64($l53 + 8, $t412);
$t413 = __loadI64($l11 + 1432);
__storeI64($l53, $t413);
$t414 = __loadI64($l6);
__storeI64($l52, $t414);
$t415 = __loadI64($l6 + 8);
__storeI64($l52 + 8, $t415);
__storeI328($l11 + 1008, 0);
$l79 = -$l79;
do {
do {
$t416 = __loadI64($l11 + 1168);
$l63 = $t416;
$t417 = ($l63 > 0);
if ($t417) { break 1; }
$t418 = ($l63 !== -5764607523034234880);
if ($t418) { break 2; }
} while (false);
F73::run($l52);
} while (false);
__copy($__bloodpdfEngineM, $l46, ($l11 + 1360) & 0xFFFFFFFF, 72);
__storeI64($l45, 0);
__storeI64($l45 + 8, 0);
__storeI32($l11 + 1332, $l17);
__storeI32($l11 + 1328, $l41);
__storeI32($l11 + 1324, 4294967295);
__storeI32($l11 + 1320, $l40);
__storeI328($l11 + 1352, $l42);
__storeF64($l11 + 1264, $l47);
__storeF64($l11 + 1256, $l48);
__storeF64($l11 + 1248, $l49);
__storeF64($l11 + 1240, $l50);
__storeF64($l11 + 1232, $l21);
__storeF64($l11 + 1224, $l21);
__storeF64($l11 + 1216, $l79);
__storeF64($l11 + 1208, $l78);
__storeF64($l11 + 1200, $l31);
__storeI32($l11 + 1336, 0);
__storeF64($l11 + 1296, $l36);
__storeF64($l11 + 1288, $l33);
__storeI64($l44 + 8, 0);
__storeI64($l44, 0);
$t419 = __loadI64($l11 + 1456);
__storeI64($l43, $t419);
$t420 = __loadI64($l11 + 1464);
__storeI64($l43 + 8, $t420);
$t421 = __loadI64($l11 + 1472);
__storeI64($l43 + 16, $t421);
__storeI32($l11 + 1348, 4294967295);
__storeI64($l11 + 1340, -1);
__storeI328($l11 + 1353, 0);
F1105::run($l0, ($l11 + 1008) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t422 = F1309::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t422;
$t423 = __loadI64($l11 + 976);
__storeI64($l53 + 16, $t423);
$t424 = __loadI64($l11 + 968);
__storeI64($l53 + 8, $t424);
$t425 = __loadI64($l11 + 960);
__storeI64($l53, $t425);
__storeI328($l11 + 1008, 0);
F1331::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
break 3;
} while (false);
$t426 = __loadI64($l11 + 976);
$l13 = $t426;
$t427 = __loadI64($l11 + 968);
$l63 = (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t427;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l58 = $l13;
$t428 = !__ltu64($l58, $l63);
if ($t428) { break 1; }
F120::run(($l11 + 840) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF, $l58);
$t429 = __loadI64($l11 + 848);
$l13 = $t429;
$t430 = __loadI32($l11 + 840);
$l10 = $t430;
$t431 = ((($l10 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t431) { continue 3; }
$t432 = ($l10 === 8419);
if ($t432) { continue 3; }
F1342::run(($l11 + 1528) & 0xFFFFFFFF, $l1, $l17, $l3, ($l11 + 960) & 0xFFFFFFFF, $l58);
__storeI32($l11 + 1460, 0);
$t433 = __loadI64($l11 + 976);
$l13 = $t433;
__storeI64($l11 + 1472, (($l13 === 0)) ? 0 : -5764607523034234880);
$t434 = __loadI32($l11 + 960);
$l10 = (int)(($l13 < -6917529027641081856));
__storeI32($l11 + 1456, ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t434);
$t435 = __loadI64($l11 + 968);
$l64 = ($l10) ? ((__shru64($l13, 56)) & 31) : $t435;
__storeI64($l11 + 1464, $l64);
do {
$t436 = __loadI64($l11 + 1536);
$l13 = $t436;
$t437 = __ltu64($l13, $l58);
if ($t437) { break 1; }
$t438 = !__ltu64($l64, $l13);
if ($t438) { break 3; }
} while (false);
F48::run(36726239, 406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t439 = __loadI64($l11 + 976);
$t440 = ($t439 < 1);
if ($t440) { break 4; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
break 4;
} while (false);
$t441 = __loadI3216U($l11 + 1544);
$l2 = $t441;
$t442 = __loadI32($l11 + 1528);
$l10 = $t442;
F524::run(($l11 + 64) & 0xFFFFFFFF, ($l11 + 1456) & 0xFFFFFFFF, $l58, $l13, 0, 73452479);
$t443 = __loadI64($l11 + 64);
$l64 = $t443;
__storeI64($l11 + 1504, $l64);
$t444 = __loadI64($l11 + 80);
$l58 = $t444;
__storeI64($l11 + 1520, $l58);
$t445 = __loadI64($l11 + 72);
$l65 = $t445;
__storeI64($l11 + 1512, $l65);
__storeI64($l11 + 1448, $l58);
__storeI64($l11 + 1432, $l64);
__storeI64($l11 + 1440, $l65);
do {
do {
$t446 = ($l58 > 0);
if ($t446) { break 1; }
$t447 = ($l58 !== -5764607523034234880);
if ($t447) { break 2; }
} while (false);
F73::run(($l11 + 1432) & 0xFFFFFFFF);
} while (false);
do {
$t448 = ($l58 < 1);
if ($t448) { break 1; }
F64::run(($l11 + 1504) & 0xFFFFFFFF);
} while (false);
$t449 = __loadI64($l11 + 1448);
__storeI64($l11 + 1496, $t449);
$t450 = __loadI64($l11 + 1440);
__storeI64($l11 + 1488, $t450);
$t451 = __loadI64($l11 + 1432);
__storeI64($l11 + 1480, $t451);
$l21 = $l26;
$l31 = $l20;
$l78 = $l22;
do {
$t452 = __loadI328U($l3 + 3051);
$t453 = ($t452 !== 1);
if ($t453) { break 1; }
$l21 = $l26;
$l31 = $l20;
$l78 = $l22;
$t454 = ($l10 === $l17);
if ($t454) { break 1; }
$t455 = F117::run($l1, $l10, $l19);
$l31 = $t455;
$t456 = F118::run($l1, $l10, $l19);
$l21 = -$t456;
$t457 = F1314::run($l1, $l10, $l19);
$l78 = $t457;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, 72);
__storeI3216($l11 + 1056, $l2);
do {
$t458 = ($l10 === $l17);
if ($t458) { break 1; }
$t459 = F1236::run($l1, $l10, $l23);
__storeI328($l11 + 1070, $t459 & 1);
$t460 = __loadF64($l3 + 2952);
$t461 = F1319::run($l1, $l10, $l24, $t460);
$t462 = F1222::run($t461 * (2000.0));
$t463 = F157::run(32767.0, $t462);
$t464 = F152::run(-32767.0, $t463);
$l79 = $t464;
__storeI3216($l11 + 1058, (($l79 != $l79)) ? 0 : (__sat_s32((__fmin((__fmax($l79, (-32768.0))), (32767.0))))));
} while (false);
do {
do {
$t465 = (($l2 & 65535) === 0);
if ($t465) { break 1; }
$t466 = F124::run($l1, $l10, $l2, $l19, $l28);
$l79 = $t466;
break 2;
} while (false);
$t467 = F1309::run($l1, $l10, ($l11 + 1480) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l79 = $t467;
} while (false);
$t468 = __loadI64($l11 + 1496);
__storeI64($l54 + 16, $t468);
$t469 = __loadI64($l11 + 1488);
__storeI64($l54 + 8, $t469);
$t470 = __loadI64($l11 + 1480);
__storeI64($l54, $t470);
__storeI328($l11 + 1360, 0);
F1331::run($l0, ($l11 + 1360) & 0xFFFFFFFF, ($l11 + 1008) & 0xFFFFFFFF, $l40, $l41, $l10, $l79, $l31, $l21, $l78, $l9, $l6, $l7, $l33, $l36);
continue 1;
}
} while (false);
$l64 = 0;
$t471 = __loadI32($l3 + 1952);
$t472 = __loadI64($l57);
$t473 = F1149::run($l1, $l17, $t471, $t472, $l23, $l24, 45);
$l2 = $t473;
$t474 = F1269::run($l1, $l2, 8208);
$l10 = $t474;
__storeI64($l11 + 1376, 0);
__storeI32($l11 + 1364, 0);
$l10 = $l10 & 1;
__storeI64($l11 + 1368, ($l10) ? 3 : 1);
__storeI32($l11 + 1360, ($l10) ? 1049185 : 1088703);
$t475 = F1113::run($l1, $l2, ($l11 + 1360) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t475;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t476 = __loadI64($l11 + 976);
$l71 = $t476;
$l73 = (__shru64($l71, 56)) & 31;
$t477 = __loadI64($l11 + 968);
$l72 = $t477;
$l8 = (int)(($l71 < -6917529027641081856));
$l77 = ($l8) ? $l73 : $l72;
$l10 = ($l37 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t478 = ($l63 === $l13);
if ($t478) { break 1; }
$t479 = __loadI64($l10);
$l58 = __add64($l65, $t479);
$t480 = !__ltu64($l58, $l65);
if ($t480) { break 2; }
F45::run(36726239, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t481 = $l59;
if ($t481) { break 1; }
F85::run($l37);
$t482 = __loadI64($l11 + 976);
$l71 = $t482;
$l73 = (__shru64($l71, 56)) & 31;
$t483 = __loadI64($l11 + 968);
$l72 = $t483;
} while (false);
$l10 = (int)(($l71 < -6917529027641081856));
$l13 = ($l10) ? $l73 : $l72;
$t484 = !__ltu64($l64, $l13);
if ($t484) { break 3; }
__storeI64($l11 + 848, $l13);
__storeI32($l11 + 844, 0);
__storeI64($l11 + 856, (($l71 === 0)) ? 0 : -5764607523034234880);
$t485 = __loadI32($l11 + 960);
__storeI32($l11 + 840, ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t485);
F524::run(($l11 + 112) & 0xFFFFFFFF, ($l11 + 840) & 0xFFFFFFFF, $l64, $l13, 0, 73452479);
$t486 = __loadI64($l11 + 112);
$l58 = $t486;
__storeI64($l11 + 1480, $l58);
$t487 = __loadI64($l11 + 128);
$l13 = $t487;
__storeI64($l11 + 1496, $l13);
$t488 = __loadI64($l11 + 120);
$l63 = $t488;
__storeI64($l11 + 1488, $l63);
__storeI64($l11 + 1472, $l13);
__storeI64($l11 + 1456, $l58);
__storeI64($l11 + 1464, $l63);
do {
do {
$t489 = ($l13 > 0);
if ($t489) { break 1; }
$t490 = ($l13 !== -5764607523034234880);
if ($t490) { break 2; }
} while (false);
F73::run(($l11 + 1456) & 0xFFFFFFFF);
} while (false);
do {
$t491 = ($l13 < 1);
if ($t491) { break 1; }
F64::run(($l11 + 1480) & 0xFFFFFFFF);
} while (false);
do {
$t492 = __loadI64($l11 + 976);
$t493 = ($t492 < 1);
if ($t493) { break 1; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
} while (false);
$t494 = F1309::run($l1, $l17, ($l11 + 1456) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t494;
$t495 = __loadI64($l11 + 1472);
__storeI64($l53 + 16, $t495);
$t496 = __loadI64($l11 + 1464);
__storeI64($l53 + 8, $t496);
$t497 = __loadI64($l11 + 1456);
__storeI64($l53, $t497);
__storeI328($l11 + 1008, 0);
F1331::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
break 5;
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t498 = !__ltu64($l64, $l58);
if ($t498) { continue 1; }
$t499 = !__ltu64($l58, $l77);
if ($t499) { continue 1; }
break;
}
__storeI64($l11 + 1440, $l77);
__storeI32($l11 + 1436, 0);
__storeI64($l11 + 1448, (($l71 === 0)) ? 0 : -5764607523034234880);
$t500 = __loadI32($l11 + 960);
__storeI32($l11 + 1432, ($l8) ? (($l11 + 960) & 0xFFFFFFFF) : $t500);
F524::run(($l11 + 136) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, $l64, $l58, 0, 73452479);
$t501 = __loadI64($l11 + 136);
$l77 = $t501;
__storeI64($l11 + 1528, $l77);
$t502 = __loadI64($l11 + 152);
$l64 = $t502;
__storeI64($l11 + 1544, $l64);
$t503 = __loadI64($l11 + 144);
$l71 = $t503;
__storeI64($l11 + 1536, $l71);
__storeI64($l11 + 904, $l64);
__storeI64($l11 + 888, $l77);
__storeI64($l11 + 896, $l71);
do {
do {
$t504 = ($l64 > 0);
if ($t504) { break 1; }
$t505 = ($l64 !== -5764607523034234880);
if ($t505) { break 2; }
} while (false);
F73::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
do {
$t506 = ($l64 < 1);
if ($t506) { break 1; }
F64::run(($l11 + 1528) & 0xFFFFFFFF);
} while (false);
$t507 = __loadI64($l11 + 904);
__storeI64($l11 + 1520, $t507);
$t508 = __loadI64($l11 + 896);
__storeI64($l11 + 1512, $t508);
$t509 = __loadI64($l11 + 888);
__storeI64($l11 + 1504, $t509);
$t510 = F1309::run($l1, $l17, ($l11 + 1504) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l31 = $t510;
$t511 = __loadI64($l11 + 1520);
__storeI64($l53 + 16, $t511);
$t512 = __loadI64($l11 + 1512);
__storeI64($l53 + 8, $t512);
$t513 = __loadI64($l11 + 1504);
__storeI64($l53, $t513);
__storeI328($l11 + 1008, 0);
F1331::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l31, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
__storeI328($l11 + 1008, 5);
F1331::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l2, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l64 = $l58;
continue 2;
} while (false);
break;
}
$t514 = ($l71 < 1);
if ($t514) { break 1; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
} while (false);
$l13 = $l15;
$t515 = ($l60 === 0);
if ($t515) { continue 1; }
do {
do {
do {
do {
do {
do {
$t516 = ($l61 === 0);
if ($t516) { break 1; }
$t517 = __loadI32($l11 + 792);
$t518 = __loadI64($l11 + 808);
$l10 = (((($t518 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t517) + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = __add64($l13, 1);
$t519 = ($l15 === 0);
if ($t519) { break 4; }
$t520 = !__ltu64($l15, $l14);
if ($t520) { break 3; }
$t521 = __loadI328U($l10);
$t522 = ($t521 !== 194);
if ($t522) { break 3; }
$t523 = __loadI328U((($l10 + 1) & 0xFFFFFFFF));
$t524 = ($t523 !== 173);
if ($t524) { break 3; }
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l13 = __add64($l13, 2);
continue 1;
}
} while (false);
$l21 = 0.0;
$l2 = 4294967295;
$t525 = ($l62 === 0);
if ($t525) { break 4; }
$t526 = __loadI32($l11 + 792);
$t527 = __loadI64($l11 + 808);
$l10 = (((($t527 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t526) + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l15, 2);
$t528 = __ltu64($l13, $l15);
if ($t528) { break 4; }
$t529 = !__ltu64($l13, $l14);
if ($t529) { break 5; }
$t530 = __loadI328U($l10);
$t531 = ($t530 !== 226);
if ($t531) { break 5; }
$t532 = __loadI328U((($l10 + 1) & 0xFFFFFFFF));
$t533 = ($t532 !== 128);
if ($t533) { break 5; }
$t534 = __loadI328U((($l10 + 2) & 0xFFFFFFFF));
$t535 = ($t534 !== 139);
if ($t535) { break 5; }
$l10 = ($l10 + 3) & 0xFFFFFFFF;
$l15 = __add64($l15, 3);
continue 1;
}
} while (false);
$t536 = __loadI32($l3 + 1952);
$t537 = __loadI64($l57);
$t538 = F1149::run($l1, $l17, $t536, $t537, $l23, $l24, 45);
$l10 = $t538;
$t539 = F1269::run($l1, $l10, 8208);
$l2 = $t539;
__storeI64($l11 + 536, 0);
__storeI32($l11 + 524, 0);
$l2 = $l2 & 1;
__storeI64($l11 + 528, ($l2) ? 3 : 1);
__storeI32($l11 + 520, ($l2) ? 1049185 : 1088703);
$t540 = F1113::run($l1, $l10, ($l11 + 520) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t540;
$l2 = $l41;
$l8 = $l40;
break 4;
} while (false);
F45::run(950921479, 872);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 939);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 4294967295;
$l10 = $l17;
$l13 = $l15;
} while (false);
__storeI328($l11 + 376, 5);
F1331::run($l0, ($l11 + 376) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l8, $l2, $l10, $l21, $l20, $l26, $l22, $l9, $l6, $l7 & $l61, $l33, $l36);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1552) & 0xFFFFFFFF;
}
}
