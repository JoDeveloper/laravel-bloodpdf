<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F991 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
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
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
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
$l74 = 0.0;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 10816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__fill($__bloodpdfEngineM, ($l7 + 4512) & 0xFFFFFFFF, 0, 48);
__storeI64($l7 + 4152, 0);
__storeI64($l7 + 4144, 0);
__storeI64($l7 + 4136, 0);
__storeI64($l7 + 4128, 0);
__storeI64($l7 + 3968, 0);
__storeI64($l7 + 3976, 0);
__storeI64($l7 + 3984, 0);
__storeI64($l7 + 3992, 0);
__storeI64($l7 + 3592, 0);
__storeI64($l7 + 3600, 0);
__storeI64($l7 + 3608, 0);
__storeI64($l7 + 3616, 0);
$t0 = __loadI32($l2);
$t1 = __loadI64($l2 + 16);
$l8 = $t1;
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = ($l9) ? $l2 : $t0;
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
$t2 = __loadI64($l2 + 8);
$l8 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t2;
$l11 = __add64($l8, -20);
$t3 = !__ltu64(1, $l11);
if ($t3) { break 1; }
do {
do {
do {
do {
$t4 = ($l8 === 28);
if ($t4) { break 1; }
$t5 = ($l8 === 9);
if ($t5) { break 3; }
$t6 = ($l8 === 14);
if ($t6) { break 2; }
$t7 = ($l8 !== 3);
if ($t7) { break 15; }
$t8 = F21::run($l10, 1055687, 3);
$t9 = $t8;
if ($t9) { break 15; }
$l9 = 0;
$t10 = __loadI64($l4 + 16);
$l8 = $t10;
$t11 = __loadI64($l4 + 8);
$l11 = __add64(((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t11), -5);
$t12 = __ltu64(2, $l11);
if ($t12) { break 22; }
do {
do {
do {
$t13 = ($l11 & 0xFFFFFFFF);
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 25; } elseif ($t13 === 2) { break 1; } else { break 2; }
} while (false);
do {
$t14 = __loadI32($l4);
$l4 = (($l8 < -6917529027641081856)) ? $l4 : $t14;
$t15 = F21::run($l4, 1055786, 7);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = F21::run($l4, 1051369, 7);
$t18 = $t17;
if ($t18) { break 25; }
$t19 = __loadI328U($l0 + 3104);
$l4 = $t19;
$t20 = __loadI328U($l0 + 3105);
$l2 = $t20;
$t21 = __loadI328U($l0 + 3106);
$l9 = $t21;
__copy($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, $l1, 3128);
F135::run(($l7 + 5256) & 0xFFFFFFFF);
F805::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
break 3;
} while (false);
$t22 = __loadI328U($l0 + 3106);
$l9 = $t22;
$t23 = __loadI328U($l0 + 3105);
$l2 = $t23;
$t24 = __loadI328U($l0 + 3104);
$l4 = $t24;
F782::run(($l7 + 5256) & 0xFFFFFFFF);
F805::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
break 2;
} while (false);
$t25 = __loadI32($l4);
$t26 = F21::run((($l8 < -6917529027641081856)) ? $l4 : $t25, 1051849, 5);
$t27 = $t26;
if ($t27) { break 23; }
$t28 = __loadI328U($l0 + 3106);
$l9 = $t28;
$t29 = __loadI328U($l0 + 3105);
$l2 = $t29;
$t30 = __loadI328U($l0 + 3104);
$l4 = $t30;
F928::run(($l7 + 5256) & 0xFFFFFFFF, $l1);
F805::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
} while (false);
__storeI328($l12, $l2);
__storeI328($l10, $l4);
__storeI328($l1, $l9);
break 21;
} while (false);
$t31 = F21::run($l10, 1056027, 28);
$t32 = $t31;
if ($t32) { break 14; }
break 19;
} while (false);
$t33 = F21::run($l10, 1058922, 14);
$t34 = $t33;
if ($t34) { break 13; }
$l2 = 0;
break 2;
} while (false);
$t35 = F21::run($l10, 1054240, 9);
$t36 = $t35;
if ($t36) { break 12; }
do {
$t37 = __loadI64($l4 + 16);
$l8 = $t37;
$t38 = __loadI64($l4 + 8);
$l12 = (int)(($l8 < -6917529027641081856));
$t39 = ((($l12) ? ((__shru64($l8, 56)) & 31) : $t38) === 4);
if ($t39) { break 1; }
$l2 = 1;
break 2;
} while (false);
$l2 = 1;
$l9 = 1;
$t40 = __loadI32($l4);
$t41 = __loadI32((($l12) ? $l4 : $t40));
$t42 = ($t41 === 1869903201);
if ($t42) { break 3; }
} while (false);
$l9 = 0;
do {
do {
do {
$t43 = F63::run(1218864, $l4);
$t44 = $t43;
if ($t44 === 0) { break 3; } elseif ($t44 === 1) { break 3; } elseif ($t44 === 2) { break 3; } elseif ($t44 === 3) { break 3; } elseif ($t44 === 4) { break 3; } elseif ($t44 === 5) { break 2; } elseif ($t44 === 6) { break 1; } elseif ($t44 === 7) { break 1; } else { break 21; }
} while (false);
$t45 = __loadI328U($l1 + 3055);
$l9 = (int)((((($t45 + 4294967293) & 0xFFFFFFFF) & 255) < 254));
$t46 = $l2;
if ($t46) { break 4; }
break 5;
} while (false);
$t47 = ($l2 === 0);
if ($t47) { break 6; }
$l9 = 0;
break 3;
} while (false);
$t48 = ($l2 === 0);
if ($t48) { break 4; }
$l9 = 1;
break 2;
} while (false);
$t49 = ($l11 & 0xFFFFFFFF);
if ($t49 === 0) { break 8; } elseif ($t49 === 1) { break 9; } else { break 8; }
} while (false);
$t50 = F21::run($l10, 1054240, 9);
$t51 = $t50;
if ($t51) { break 1; }
$l2 = 0;
do {
$t52 = __loadI64($l4 + 16);
$l8 = $t52;
$t53 = __loadI64($l4 + 8);
$l10 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l10) ? ((__shru64($l8, 56)) & 31) : $t53), -5);
$t54 = __ltu64(2, $l8);
if ($t54) { break 1; }
$t55 = __loadI32($l4);
$l4 = ($l10) ? $l4 : $t55;
do {
do {
do {
$t56 = ($l8 & 0xFFFFFFFF);
if ($t56 === 0) { break 2; } elseif ($t56 === 1) { break 4; } elseif ($t56 === 2) { break 1; } else { break 2; }
} while (false);
$t57 = F21::run($l4, 1051369, 7);
$t58 = ($t57 === 0);
if ($t58) { break 2; }
$t59 = F21::run($l4, 1059118, 7);
$l2 = (int)(($t59 === 0));
break 3;
} while (false);
$t60 = F21::run($l4, 1051849, 5);
$t61 = $t60;
if ($t61) { break 2; }
} while (false);
$t62 = __loadI328U($l1 + 3056);
$l2 = $t62;
} while (false);
__storeI328($l0 + 3056, $l2 & 1);
} while (false);
$t63 = ($l9 === 0);
if ($t63) { break 2; }
} while (false);
$l4 = 0;
$t64 = __loadI328U($l0 + 3055);
$l2 = $t64;
$t65 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t65 === 0) { break 4; } elseif ($t65 === 1) { break 2; } else { break 3; }
} while (false);
$t66 = __loadI328U($l0 + 3055);
$l4 = $t66;
$t67 = (((57 >> ($l4 & 31)) & 1) === 0);
if ($t67) { break 3; }
$l4 = ((__shru64(2203351777281, ((($l4 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
break 3;
} while (false);
$l4 = 3;
break 2;
} while (false);
$l4 = $l2;
} while (false);
__storeI328($l0 + 3055, $l4);
break 9;
} while (false);
$t68 = F21::run($l10, 1056035, 20);
$t69 = ($t68 === 0);
if ($t69) { break 7; }
break 2;
} while (false);
$t70 = F21::run($l10, 1051879, 21);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = __loadI64($l4 + 16);
$l8 = $t72;
$t73 = __loadI64($l4 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $t73), -4);
$t74 = __ltu64(3, $l8);
if ($t74) { break 2; }
$t75 = __loadI32($l4);
$l4 = ($l2) ? $l4 : $t75;
do {
do {
do {
do {
do {
do {
$t76 = ($l8 & 0xFFFFFFFF);
if ($t76 === 0) { break 1; } elseif ($t76 === 1) { break 4; } elseif ($t76 === 2) { break 8; } elseif ($t76 === 3) { break 2; } else { break 1; }
} while (false);
$t77 = __loadI32($l4);
$t78 = ($t77 === 1869903201);
if ($t78) { break 2; }
break 7;
} while (false);
$t79 = F21::run($l4, 1055786, 7);
$t80 = $t79;
if ($t80) { break 3; }
} while (false);
__storeI328($l0 + 2304, 0);
__storeI64($l0 + 2296, 0);
__storeI64($l0 + 2288, 0);
break 10;
} while (false);
$t81 = F21::run($l4, 1051849, 5);
$t82 = ($t81 === 0);
if ($t82) { break 2; }
break 4;
} while (false);
$t83 = F21::run($l4, 1051369, 7);
$t84 = $t83;
if ($t84) { break 3; }
} while (false);
$t85 = __loadI64($l1 + 2304);
__storeI64($l0 + 2304, $t85);
$t86 = __loadI64($l1 + 2296);
__storeI64($l0 + 2296, $t86);
$t87 = __loadI64($l1 + 2288);
__storeI64($l0 + 2288, $t87);
break 7;
} while (false);
do {
$t88 = F344::run($l4, 1235704);
$l13 = $t88;
$l9 = $l13 & 1;
$t89 = ($l9 === 0);
if ($t89) { break 1; }
do {
$t90 = F344::run($l4, 1219488);
$t91 = (($t90 & 1) === 0);
if ($t91) { break 1; }
do {
$t92 = ($l8 !== 6);
if ($t92) { break 1; }
$t93 = F21::run($l10, 1051721, 6);
$t94 = $t93;
if ($t94) { break 1; }
$t95 = F66::run($l4, 1219488);
$t96 = (($t95 & 1) === 0);
if ($t96) { break 1; }
$t97 = F830::run($l4, 1244048);
$t98 = $t97 & 1;
if ($t98) { break 3; }
} while (false);
do {
$t99 = __loadI64($l0 + 1296);
$t100 = ($t99 < 1);
if ($t100) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089600);
break 2;
} while (false);
$t101 = F344::run($l4, 1235176);
$t102 = (($t101 & 1) === 0);
if ($t102) { break 1; }
F834::run(($l7 + 5216) & 0xFFFFFFFF, $l3, $l6);
$t103 = __loadI328U($l7 + 5216);
$t104 = $t103;
if ($t104) { break 1; }
F831::run(($l7 + 5192) & 0xFFFFFFFF, $l3);
$t105 = __loadI328U($l7 + 5192);
$t106 = $t105;
if ($t106) { break 1; }
do {
$t107 = __loadI64($l0 + 1296);
$t108 = ($t107 < 1);
if ($t108) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 7);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089612);
} while (false);
$t109 = F992::run($l2);
$l12 = $t109;
do {
do {
$t110 = $l9;
if ($t110) { break 1; }
$t111 = __loadI64($l0 + 1336);
$t112 = ($t111 !== 0);
if ($t112) { break 1; }
$t113 = __loadI64((($l1 + 1336) & 0xFFFFFFFF));
$t114 = ($t113 === 0);
if ($t114) { break 2; }
} while (false);
$t115 = __loadI32($l1 + 1328);
$l9 = $t115;
$t116 = __loadI64($l1 + 1336);
$l11 = $t116;
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
do {
do {
do {
$t117 = F993::run(1218304, $l12);
$t118 = (($t117 & 1) === 0);
if ($t118) { break 1; }
F873::run($l14, $l2);
$t119 = __loadI64($l4 + 16);
$l15 = $t119;
$t120 = __loadI64($l4 + 8);
$l16 = __add64(((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t120), -5);
$t121 = __ltu64(2, $l16);
if ($t121) { break 3; }
do {
do {
$t122 = ($l16 & 0xFFFFFFFF);
if ($t122 === 0) { break 2; } elseif ($t122 === 1) { break 5; } elseif ($t122 === 2) { break 1; } else { break 2; }
} while (false);
$t123 = __loadI32($l4);
$l17 = (($l15 < -6917529027641081856)) ? $l4 : $t123;
$t124 = F21::run($l17, 1051369, 7);
$t125 = $t124;
if ($t125) { break 3; }
$l9 = (($l11 === 0)) ? 1298368 : $l9;
$l18 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t126 = ($l11 === 0);
if ($t126) { break 6; }
do {
$t127 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l15 = $t127;
$t128 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l15 < -6917529027641081856));
$t129 = ((($l17) ? ((__shru64($l15, 56)) & 31) : $t128) !== $l8);
if ($t129) { break 1; }
do {
$t130 = ($l8 === 0);
if ($t130) { break 1; }
$t131 = __loadI32($l9);
$t132 = F21::run(($l17) ? $l9 : $t131, $l10, $l18);
$t133 = $t132;
if ($t133) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, $l9, 80);
F874::run(($l7 + 5256) & 0xFFFFFFFF);
$t134 = F74::run($l14, 80, 3197809227);
__copy($__bloodpdfEngineM, $t134, ($l7 + 5256) & 0xFFFFFFFF, 80);
} while (false);
$l11 = __add64($l11, -1);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t135 = __loadI32($l4);
$t136 = F21::run((($l15 < -6917529027641081856)) ? $l4 : $t135, 1051849, 5);
$t137 = ($t136 === 0);
if ($t137) { break 4; }
break 3;
} while (false);
$l9 = 1054153;
$l11 = 10;
$l15 = 13;
$l17 = 1055115;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t138 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t138 === 0) { break 2; } elseif ($t138 === 1) { break 7; } elseif ($t138 === 2) { break 3; } elseif ($t138 === 3) { break 4; } elseif ($t138 === 4) { break 8; } elseif ($t138 === 5) { break 5; } elseif ($t138 === 6) { break 6; } else { break 1; }
} while (false);
$t139 = ($l12 === 19);
if ($t139) { break 8; }
$t140 = ($l12 !== 24);
if ($t140) { break 11; }
F878::run($l14, 1240656, $l3, $l6);
break 11;
} while (false);
do {
$t141 = (($l5 & 1) === 0);
if ($t141) { break 1; }
$l9 = 1051636;
$l11 = 12;
$l15 = 11;
$l17 = 1051806;
break 6;
} while (false);
$l9 = 1051806;
$l11 = 11;
$l15 = 12;
$l17 = 1051636;
break 5;
} while (false);
do {
$t142 = (($l5 & 1) === 0);
if ($t142) { break 1; }
$l9 = 1051649;
$l11 = 13;
$l15 = 12;
$l17 = 1051818;
break 5;
} while (false);
$l9 = 1051818;
$l11 = 12;
$l15 = 13;
$l17 = 1051649;
break 4;
} while (false);
$l9 = 1054164;
$l11 = 11;
$l15 = 14;
$l17 = 1055129;
break 3;
} while (false);
do {
$t143 = (($l5 & 1) === 0);
if ($t143) { break 1; }
$l9 = 1051657;
$l11 = 5;
$l15 = 4;
$l17 = 1051826;
break 3;
} while (false);
$l9 = 1051826;
$l11 = 4;
$l15 = 5;
$l17 = 1051657;
break 2;
} while (false);
$l9 = 1054172;
$l11 = 3;
$l15 = 6;
$l17 = 1055137;
} while (false);
__storeI64($l7 + 9240, 0);
__storeI64($l7 + 9232, $l11);
__storeI32($l7 + 9228, 0);
__storeI32($l7 + 9224, $l9);
__storeI64($l7 + 10296, 0);
__storeI64($l7 + 10288, $l15);
__storeI32($l7 + 10284, 0);
__storeI32($l7 + 10280, $l17);
F873::run($l14, ($l7 + 9224) & 0xFFFFFFFF);
F873::run($l14, ($l7 + 10280) & 0xFFFFFFFF);
F879::run(($l7 + 8824) & 0xFFFFFFFF, $l3);
$t144 = __loadI64($l7 + 8840);
$l15 = $t144;
$t145 = __loadI32($l7 + 8824);
$l9 = $t145;
do {
$t146 = __loadI64($l7 + 8832);
$l11 = $t146;
$t147 = __ltu64((__add64($l11, -3)), -2);
if ($t147) { break 1; }
do {
do {
do {
$t148 = __ltu64(2, $l11);
if ($t148) { break 1; }
do {
do {
$t149 = ($l11 & 0xFFFFFFFF);
if ($t149 === 0) { break 1; } elseif ($t149 === 1) { break 3; } elseif ($t149 === 2) { break 2; } else { break 1; }
} while (false);
F48::run(1670654724, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t150 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$l16 = $t150;
__storeI64($l7 + 8400, $l16);
$t151 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 8392, $t151);
$t152 = __loadI64((($l9 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 8384, $t152);
$t153 = ($l16 > 0);
if ($t153) { break 2; }
$t154 = ($l16 === -5764607523034234880);
if ($t154) { break 2; }
break 3;
} while (false);
$t155 = __loadI64($l9 + 16);
$l16 = $t155;
__storeI64($l7 + 8400, $l16);
$t156 = __loadI64($l9 + 8);
__storeI64($l7 + 8392, $t156);
$t157 = __loadI64($l9);
__storeI64($l7 + 8384, $t157);
$t158 = ($l16 > 0);
if ($t158) { break 1; }
$t159 = ($l16 !== -5764607523034234880);
if ($t159) { break 2; }
} while (false);
F73::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t160 = __loadI64($l7 + 8400);
__storeI64($l7 + 5272, $t160);
$t161 = __loadI64($l7 + 8392);
__storeI64($l7 + 5264, $t161);
$t162 = __loadI64($l7 + 8384);
__storeI64($l7 + 5256, $t162);
F877::run($l14, ($l7 + 9224) & 0xFFFFFFFF, $l9, $l6);
F877::run($l14, ($l7 + 10280) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, $l6);
$t163 = __loadI64($l7 + 5272);
$t164 = ($t163 < 1);
if ($t164) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
F347::run($l9, $l11, $l15);
break 5;
} while (false);
F878::run($l14, 1244696, $l3, $l6);
break 4;
} while (false);
F878::run($l14, 1240752, $l3, $l6);
break 3;
} while (false);
$t165 = F21::run($l17, 1055786, 7);
$t166 = ($t165 === 0);
if ($t166) { break 2; }
} while (false);
F877::run($l14, $l2, $l3, $l6);
} while (false);
$t167 = __loadI32($l4);
$t168 = __loadI64($l4 + 16);
$l11 = $t168;
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? $l4 : $t167;
do {
do {
do {
do {
do {
do {
do {
do {
$t169 = __loadI64($l4 + 8);
$l11 = ($l9) ? ((__shru64($l11, 56)) & 31) : $t169;
$t170 = ($l11 !== 7);
if ($t170) { break 1; }
$t171 = F21::run($l14, 1051369, 7);
$t172 = ($t171 === 0);
if ($t172) { break 3; }
$t173 = F21::run($l14, 1055786, 7);
$t174 = $t173;
if ($t174) { break 5; }
$t175 = ($l12 !== 85);
if ($t175) { break 2; }
break 5;
} while (false);
$t176 = ($l11 !== 5);
if ($t176) { break 4; }
$t177 = F21::run($l14, 1051849, 5);
$t178 = $t177;
if ($t178) { break 4; }
do {
$l15 = __add64($l8, -9);
$t179 = __ltu64(12, $l15);
if ($t179) { break 1; }
do {
do {
do {
do {
do {
do {
$t180 = ($l15 & 0xFFFFFFFF);
if ($t180 === 0) { break 2; } elseif ($t180 === 1) { break 7; } elseif ($t180 === 2) { break 5; } elseif ($t180 === 3) { break 4; } elseif ($t180 === 4) { break 7; } elseif ($t180 === 5) { break 3; } elseif ($t180 === 6) { break 6; } elseif ($t180 === 7) { break 7; } elseif ($t180 === 8) { break 7; } elseif ($t180 === 9) { break 7; } elseif ($t180 === 10) { break 7; } elseif ($t180 === 11) { break 7; } elseif ($t180 === 12) { break 1; } else { break 2; }
} while (false);
$t181 = F21::run($l10, 1051879, 21);
$t182 = ($t181 === 0);
if ($t182) { break 8; }
break 6;
} while (false);
$t183 = F21::run($l10, 1054240, 9);
$t184 = ($t183 === 0);
if ($t184) { break 7; }
break 5;
} while (false);
$t185 = F21::run($l10, 1058922, 14);
$t186 = ($t185 === 0);
if ($t186) { break 6; }
break 4;
} while (false);
$t187 = F21::run($l10, 1058947, 12);
$t188 = ($t187 === 0);
if ($t188) { break 5; }
break 3;
} while (false);
$t189 = F21::run($l10, 1050397, 11);
$t190 = ($t189 === 0);
if ($t190) { break 4; }
break 2;
} while (false);
$t191 = F21::run($l10, 1058313, 15);
$t192 = ($t191 === 0);
if ($t192) { break 3; }
} while (false);
$t193 = F992::run($l2);
$t194 = F993::run(1225048, $t193);
$l9 = $t194;
$t195 = ($l12 !== 85);
if ($t195) { break 3; }
$t196 = $l9 & 1;
if ($t196) { break 3; }
$t197 = F21::run($l14, 1051849, 5);
$t198 = $t197;
if ($t198) { break 4; }
} while (false);
$l9 = 0;
break 2;
} while (false);
$l9 = 1;
} while (false);
$t199 = F994::run($l2);
$l17 = $t199;
$t200 = (__s32($l17) < __s32(0));
if ($t200) { break 1; }
do {
$t201 = (($l9 & 1) === 0);
if ($t201) { break 1; }
F995::run($l0, $l1, $l17);
break 3;
} while (false);
F782::run(($l7 + 5256) & 0xFFFFFFFF);
F995::run($l0, ($l7 + 5256) & 0xFFFFFFFF, $l17);
F805::run(($l7 + 5256) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 1;
do {
$t202 = F66::run($l2, 1240776);
$t203 = (($t202 & 1) === 0);
if ($t203) { break 1; }
$t204 = __loadI32($l0 + 3028);
$t205 = F996::run(($l0 + 2696) & 0xFFFFFFFF, ($l0 + 2712) & 0xFFFFFFFF, ($l0 + 2728) & 0xFFFFFFFF, ($l0 + 2744) & 0xFFFFFFFF, $l2, $l3, $t204, $l6, $l5);
$t206 = $t205 & 1;
if ($t206) { break 11; }
} while (false);
do {
do {
$t207 = ($l8 !== 11);
if ($t207) { break 1; }
$t208 = F21::run($l10, 1058223, 11);
$t209 = $t208;
if ($t209) { break 1; }
$t210 = F66::run($l3, 1240368);
$t211 = (($t210 & 1) === 0);
if ($t211) { break 2; }
$t212 = F344::run($l3, 1218840);
$t213 = $t212 & 1;
if ($t213) { break 2; }
$t214 = __loadI64($l3 + 16);
$l8 = $t214;
__storeI64($l7 + 3168, $l8);
$t215 = __loadI64($l3 + 8);
__storeI64($l7 + 3160, $t215);
$t216 = __loadI64($l3);
__storeI64($l7 + 3152, $t216);
do {
do {
$t217 = ($l8 > 0);
if ($t217) { break 1; }
$t218 = ($l8 !== -5764607523034234880);
if ($t218) { break 2; }
} while (false);
F73::run(($l7 + 3152) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1304) & 0xFFFFFFFF;
do {
$t219 = __loadI64($l0 + 1320);
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F64::run($l4);
} while (false);
$t221 = __loadI64($l7 + 3168);
__storeI64($l4 + 16, $t221);
$t222 = __loadI64($l7 + 3160);
__storeI64($l4 + 8, $t222);
$t223 = __loadI64($l7 + 3152);
__storeI64($l4, $t223);
break 3;
} while (false);
do {
$t224 = (($l13 & 1) === 0);
if ($t224) { break 1; }
$t225 = F344::run($l4, 1218528);
$l2 = $t225;
$t226 = ((($l12 + 4294967283) & 0xFFFFFFFF) > 4294967291);
if ($t226) { break 1; }
$t227 = (($l2 & 1) === 0);
if ($t227) { break 1; }
do {
$t228 = __loadI64($l0 + 1296);
$t229 = ($t228 < 1);
if ($t229) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 8);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089585);
} while (false);
do {
do {
do {
$t230 = ($l8 === 23);
if ($t230) { break 1; }
$t231 = ($l8 !== 15);
if ($t231) { break 2; }
$t232 = F21::run($l10, 1054203, 15);
$t233 = $t232;
if ($t233) { break 2; }
break 3;
} while (false);
$t234 = F21::run($l10, 1054195, 23);
$t235 = ($t234 === 0);
if ($t235) { break 2; }
} while (false);
do {
$t236 = (($l13 & ((int)(($l12 !== 150)))) === 0);
if ($t236) { break 1; }
$t237 = F344::run($l4, 1219704);
$t238 = (($t237 & 1) === 0);
if ($t238) { break 1; }
F997::run(($l7 + 5136) & 0xFFFFFFFF, $l4, 1219704);
do {
$t239 = __loadI328U($l7 + 5136);
$t240 = $t239;
if ($t240) { break 1; }
do {
$t241 = __loadI64($l0 + 1296);
$t242 = ($t241 < 1);
if ($t242) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089563);
break 2;
} while (false);
$t243 = __loadI64($l7 + 5160);
__storeI64($l7 + 5184, $t243);
$t244 = __loadI64($l7 + 5152);
__storeI64($l7 + 5176, $t244);
$t245 = __loadI64($l7 + 5144);
__storeI64($l7 + 5168, $t245);
__storeI328($l7 + 3411, 1);
$t246 = __loadI32($l0 + 3028);
__storeI32($l7 + 3412, $t246);
F998::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 5168) & 0xFFFFFFFF, ($l7 + 3411) & 0xFFFFFFFF, 0, 1);
do {
$t247 = __loadI328U($l7 + 5256);
$l2 = $t247;
$t248 = ($l2 !== 1);
if ($t248) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 40);
F999::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
} while (false);
do {
$t249 = __loadI64($l7 + 5184);
$t250 = ($t249 < 1);
if ($t250) { break 1; }
F64::run(($l7 + 5168) & 0xFFFFFFFF);
} while (false);
$t251 = ($l2 === 1);
if ($t251) { break 1; }
do {
$t252 = __loadI64($l0 + 1296);
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089563);
} while (false);
$l9 = 0;
$t254 = (__s32($l12) < __s32(0));
if ($t254) { break 12; }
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
do {
do {
$t255 = $l12;
if ($t255 === 0) { break 101; } elseif ($t255 === 1) { break 1; } elseif ($t255 === 2) { break 100; } elseif ($t255 === 3) { break 99; } elseif ($t255 === 4) { break 2; } elseif ($t255 === 5) { break 2; } elseif ($t255 === 6) { break 3; } elseif ($t255 === 7) { break 4; } elseif ($t255 === 8) { break 98; } elseif ($t255 === 9) { break 5; } elseif ($t255 === 10) { break 5; } elseif ($t255 === 11) { break 5; } elseif ($t255 === 12) { break 5; } elseif ($t255 === 13) { break 6; } elseif ($t255 === 14) { break 97; } elseif ($t255 === 15) { break 6; } elseif ($t255 === 16) { break 6; } elseif ($t255 === 17) { break 6; } elseif ($t255 === 18) { break 6; } elseif ($t255 === 19) { break 7; } elseif ($t255 === 20) { break 5; } elseif ($t255 === 21) { break 5; } elseif ($t255 === 22) { break 5; } elseif ($t255 === 23) { break 5; } elseif ($t255 === 24) { break 7; } elseif ($t255 === 25) { break 5; } elseif ($t255 === 26) { break 5; } elseif ($t255 === 27) { break 5; } elseif ($t255 === 28) { break 5; } elseif ($t255 === 29) { break 96; } elseif ($t255 === 30) { break 8; } elseif ($t255 === 31) { break 8; } elseif ($t255 === 32) { break 8; } elseif ($t255 === 33) { break 8; } elseif ($t255 === 34) { break 95; } elseif ($t255 === 35) { break 9; } elseif ($t255 === 36) { break 260; } elseif ($t255 === 37) { break 260; } elseif ($t255 === 38) { break 260; } elseif ($t255 === 39) { break 9; } elseif ($t255 === 40) { break 94; } elseif ($t255 === 41) { break 257; } elseif ($t255 === 42) { break 93; } elseif ($t255 === 43) { break 256; } elseif ($t255 === 44) { break 92; } elseif ($t255 === 45) { break 91; } elseif ($t255 === 46) { break 90; } elseif ($t255 === 47) { break 89; } elseif ($t255 === 48) { break 88; } elseif ($t255 === 49) { break 87; } elseif ($t255 === 50) { break 253; } elseif ($t255 === 51) { break 253; } elseif ($t255 === 52) { break 86; } elseif ($t255 === 53) { break 243; } elseif ($t255 === 54) { break 85; } elseif ($t255 === 55) { break 241; } elseif ($t255 === 56) { break 84; } elseif ($t255 === 57) { break 83; } elseif ($t255 === 58) { break 82; } elseif ($t255 === 59) { break 238; } elseif ($t255 === 60) { break 81; } elseif ($t255 === 61) { break 80; } elseif ($t255 === 62) { break 79; } elseif ($t255 === 63) { break 78; } elseif ($t255 === 64) { break 77; } elseif ($t255 === 65) { break 232; } elseif ($t255 === 66) { break 232; } elseif ($t255 === 67) { break 76; } elseif ($t255 === 68) { break 75; } elseif ($t255 === 69) { break 74; } elseif ($t255 === 70) { break 73; } elseif ($t255 === 71) { break 223; } elseif ($t255 === 72) { break 223; } elseif ($t255 === 73) { break 72; } elseif ($t255 === 74) { break 71; } elseif ($t255 === 75) { break 69; } elseif ($t255 === 76) { break 68; } elseif ($t255 === 77) { break 67; } elseif ($t255 === 78) { break 66; } elseif ($t255 === 79) { break 65; } elseif ($t255 === 80) { break 64; } elseif ($t255 === 81) { break 63; } elseif ($t255 === 82) { break 208; } elseif ($t255 === 83) { break 208; } elseif ($t255 === 84) { break 6; } elseif ($t255 === 85) { break 62; } elseif ($t255 === 86) { break 61; } elseif ($t255 === 87) { break 207; } elseif ($t255 === 88) { break 207; } elseif ($t255 === 89) { break 206; } elseif ($t255 === 90) { break 206; } elseif ($t255 === 91) { break 206; } elseif ($t255 === 92) { break 206; } elseif ($t255 === 93) { break 205; } elseif ($t255 === 94) { break 205; } elseif ($t255 === 95) { break 204; } elseif ($t255 === 96) { break 204; } elseif ($t255 === 97) { break 60; } elseif ($t255 === 98) { break 59; } elseif ($t255 === 99) { break 58; } elseif ($t255 === 100) { break 57; } elseif ($t255 === 101) { break 56; } elseif ($t255 === 102) { break 55; } elseif ($t255 === 103) { break 54; } elseif ($t255 === 104) { break 203; } elseif ($t255 === 105) { break 203; } elseif ($t255 === 106) { break 53; } elseif ($t255 === 107) { break 202; } elseif ($t255 === 108) { break 202; } elseif ($t255 === 109) { break 201; } elseif ($t255 === 110) { break 201; } elseif ($t255 === 111) { break 52; } elseif ($t255 === 112) { break 51; } elseif ($t255 === 113) { break 188; } elseif ($t255 === 114) { break 187; } elseif ($t255 === 115) { break 186; } elseif ($t255 === 116) { break 185; } elseif ($t255 === 117) { break 50; } elseif ($t255 === 118) { break 184; } elseif ($t255 === 119) { break 49; } elseif ($t255 === 120) { break 48; } elseif ($t255 === 121) { break 47; } elseif ($t255 === 122) { break 46; } elseif ($t255 === 123) { break 179; } elseif ($t255 === 124) { break 5; } elseif ($t255 === 125) { break 178; } elseif ($t255 === 126) { break 188; } elseif ($t255 === 127) { break 187; } elseif ($t255 === 128) { break 186; } elseif ($t255 === 129) { break 185; } elseif ($t255 === 130) { break 177; } elseif ($t255 === 131) { break 45; } elseif ($t255 === 132) { break 176; } elseif ($t255 === 133) { break 176; } elseif ($t255 === 134) { break 44; } elseif ($t255 === 135) { break 43; } elseif ($t255 === 136) { break 42; } elseif ($t255 === 137) { break 168; } elseif ($t255 === 138) { break 168; } elseif ($t255 === 139) { break 168; } elseif ($t255 === 140) { break 168; } elseif ($t255 === 141) { break 168; } elseif ($t255 === 142) { break 168; } elseif ($t255 === 143) { break 167; } elseif ($t255 === 144) { break 167; } elseif ($t255 === 145) { break 41; } elseif ($t255 === 146) { break 166; } elseif ($t255 === 147) { break 166; } elseif ($t255 === 148) { break 166; } elseif ($t255 === 149) { break 166; } elseif ($t255 === 150) { break 7; } elseif ($t255 === 151) { break 166; } elseif ($t255 === 152) { break 166; } elseif ($t255 === 153) { break 40; } elseif ($t255 === 154) { break 39; } elseif ($t255 === 155) { break 38; } elseif ($t255 === 156) { break 37; } elseif ($t255 === 157) { break 36; } elseif ($t255 === 158) { break 35; } elseif ($t255 === 159) { break 34; } elseif ($t255 === 160) { break 33; } elseif ($t255 === 161) { break 32; } elseif ($t255 === 162) { break 176; } elseif ($t255 === 163) { break 149; } elseif ($t255 === 164) { break 31; } elseif ($t255 === 165) { break 30; } elseif ($t255 === 166) { break 29; } elseif ($t255 === 167) { break 28; } elseif ($t255 === 168) { break 141; } elseif ($t255 === 169) { break 141; } elseif ($t255 === 170) { break 27; } elseif ($t255 === 171) { break 138; } elseif ($t255 === 172) { break 137; } elseif ($t255 === 173) { break 26; } elseif ($t255 === 174) { break 25; } elseif ($t255 === 175) { break 24; } elseif ($t255 === 176) { break 23; } elseif ($t255 === 177) { break 22; } elseif ($t255 === 178) { break 21; } elseif ($t255 === 179) { break 20; } elseif ($t255 === 180) { break 132; } elseif ($t255 === 181) { break 19; } elseif ($t255 === 182) { break 18; } elseif ($t255 === 183) { break 17; } elseif ($t255 === 184) { break 124; } elseif ($t255 === 185) { break 16; } elseif ($t255 === 186) { break 15; } elseif ($t255 === 187) { break 14; } elseif ($t255 === 188) { break 114; } elseif ($t255 === 189) { break 114; } elseif ($t255 === 190) { break 113; } elseif ($t255 === 191) { break 13; } elseif ($t255 === 192) { break 12; } elseif ($t255 === 193) { break 109; } elseif ($t255 === 194) { break 109; } elseif ($t255 === 195) { break 108; } elseif ($t255 === 196) { break 107; } elseif ($t255 === 197) { break 107; } elseif ($t255 === 198) { break 107; } elseif ($t255 === 199) { break 106; } elseif ($t255 === 200) { break 106; } elseif ($t255 === 201) { break 11; } elseif ($t255 === 202) { break 320; } elseif ($t255 === 203) { break 10; } else { break 320; }
} while (false);
$t256 = F66::run($l4, 1218504);
$t257 = $t256 & 1;
if ($t257) { break 301; }
break 302;
} while (false);
$t258 = F1000::run($l4);
$l4 = $t258 & 255;
$t259 = ($l4 === 5);
if ($t259) { break 318; }
$t260 = ($l12 !== 4);
if ($t260) { break 296; }
__storeI328($l0 + 3039, $l4);
$t261 = __loadI328U($l0 + 3040);
__storeI328($l0 + 3038, ($l4) ? $l4 : $t261);
break 309;
} while (false);
$l9 = 0;
$t262 = F63::run(1218912, $l4);
$l4 = $t262;
$t263 = (__s32($l4) < __s32(0));
if ($t263) { break 317; }
do {
$t264 = ($l4 < 3);
if ($t264) { break 1; }
$t265 = __loadI328U($l1 + 3041);
$l4 = $t265;
} while (false);
__storeI328($l0 + 3041, $l4);
break 308;
} while (false);
$t266 = ($l11 === 4);
if ($t266) { break 292; }
break 293;
} while (false);
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
$t267 = __loadI328U($l7 + 5256);
$t268 = ($t267 !== 1);
if ($t268) { break 315; }
$t269 = __loadI64($l7 + 5280);
__storeI64($l7 + 5080, $t269);
$t270 = __loadI64($l7 + 5272);
__storeI64($l7 + 5072, $t270);
$t271 = __loadI64($l7 + 5264);
__storeI64($l7 + 5064, $t271);
$t272 = ($l12 + 4294967287) & 0xFFFFFFFF;
if ($t272 === 0) { break 289; } elseif ($t272 === 1) { break 288; } elseif ($t272 === 2) { break 287; } elseif ($t272 === 3) { break 286; } elseif ($t272 === 4) { break 277; } elseif ($t272 === 5) { break 277; } elseif ($t272 === 6) { break 277; } elseif ($t272 === 7) { break 277; } elseif ($t272 === 8) { break 277; } elseif ($t272 === 9) { break 277; } elseif ($t272 === 10) { break 277; } elseif ($t272 === 11) { break 285; } elseif ($t272 === 12) { break 284; } elseif ($t272 === 13) { break 283; } elseif ($t272 === 14) { break 282; } elseif ($t272 === 15) { break 277; } elseif ($t272 === 16) { break 281; } elseif ($t272 === 17) { break 280; } elseif ($t272 === 18) { break 279; } elseif ($t272 === 19) { break 278; } else { break 277; }
} while (false);
F1001::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, (int)(($l12 === 84)));
$t273 = __loadI328U($l7 + 5256);
$t274 = ($t273 !== 1);
if ($t274) { break 314; }
$t275 = __loadI64($l7 + 5280);
__storeI64($l7 + 5056, $t275);
$t276 = __loadI64($l7 + 5272);
__storeI64($l7 + 5048, $t276);
$t277 = __loadI64($l7 + 5264);
__storeI64($l7 + 5040, $t277);
$t278 = ($l12 + 4294967283) & 0xFFFFFFFF;
if ($t278 === 0) { break 275; } elseif ($t278 === 1) { break 270; } elseif ($t278 === 2) { break 274; } elseif ($t278 === 3) { break 273; } elseif ($t278 === 4) { break 272; } elseif ($t278 === 5) { break 271; } else { break 270; }
} while (false);
F1002::run(($l7 + 4832) & 0xFFFFFFFF, $l3, $l6);
$t279 = __loadI328U($l7 + 4832);
$t280 = ($t279 !== 1);
if ($t280) { break 313; }
$l9 = ($l7 + 4912) & 0xFFFFFFFF;
$l2 = ($l7 + 4888) & 0xFFFFFFFF;
$l4 = ((($l7 + 4832) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = ($l7 + 4840) & 0xFFFFFFFF;
$t281 = ($l12 === 19);
if ($t281) { break 260; }
$t282 = ($l12 !== 24);
if ($t282) { break 259; }
$t283 = __loadI64($l10 + 16);
__storeI64($l0 + 1704, $t283);
$t284 = __loadI64($l10 + 8);
__storeI64($l0 + 1696, $t284);
$t285 = __loadI64($l10);
__storeI64($l0 + 1688, $t285);
$t286 = __loadI64($l4);
__storeI64($l0 + 1712, $t286);
$t287 = __loadI64($l4 + 8);
__storeI64($l0 + 1720, $t287);
$t288 = __loadI64($l4 + 16);
__storeI64($l0 + 1728, $t288);
$t289 = __loadI64($l2);
__storeI64($l0 + 1736, $t289);
$t290 = __loadI64($l2 + 8);
__storeI64($l0 + 1744, $t290);
$t291 = __loadI64($l2 + 16);
__storeI64($l0 + 1752, $t291);
$t292 = __loadI64($l9 + 16);
__storeI64($l0 + 1776, $t292);
$t293 = __loadI64($l9 + 8);
__storeI64($l0 + 1768, $t293);
$t294 = __loadI64($l9);
__storeI64($l0 + 1760, $t294);
break 304;
} while (false);
F879::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
$t295 = __loadI64($l7 + 8400);
$l8 = $t295;
$t296 = __loadI32($l7 + 8384);
$l4 = $t296;
$t297 = __loadI64($l7 + 8392);
$l11 = $t297;
$t298 = !__ltu64(-3, (__add64($l11, -3)));
if ($t298) { break 257; }
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
$t299 = __loadI328U($l7 + 5256);
$t300 = ($t299 !== 1);
if ($t300) { break 257; }
$t301 = __loadF64($l7 + 5272);
$l19 = $t301;
$t302 = __loadF64($l7 + 5264);
$l20 = $t302;
do {
do {
do {
do {
$t303 = __loadI328U($l7 + 5280);
$t304 = ($t303 + 4294967295) & 0xFFFFFFFF;
if ($t304 === 0) { break 1; } elseif ($t304 === 1) { break 2; } elseif ($t304 === 2) { break 3; } else { break 261; }
} while (false);
$l2 = 0;
$t305 = (((int)(($l20 < (0.0)))) === 0);
if ($t305) { break 3; }
break 260;
} while (false);
$l20 = 0.0;
$t306 = ($l19 < (0.0));
if ($t306) { break 259; }
} while (false);
$t307 = F1003::run($l19);
$l2 = $t307;
} while (false);
$l10 = ($l12 + 4294967266) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t308 = ($l11 !== 2);
if ($t308) { break 1; }
F834::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
F347::run($l4, 2, $l8);
$l9 = 0;
$t309 = __loadI328U($l7 + 5256);
$t310 = ($t309 !== 1);
if ($t310) { break 321; }
$t311 = __loadF64($l7 + 5272);
$l21 = $t311;
$t312 = __loadF64($l7 + 5264);
$l19 = $t312;
$t313 = __loadI328U($l7 + 5280);
$l4 = $t313;
$t314 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t314 === 0) { break 2; } elseif ($t314 === 1) { break 3; } elseif ($t314 === 2) { break 4; } else { break 321; }
} while (false);
F347::run($l4, 1, $l8);
$t315 = $l10 & 255;
if ($t315 === 0) { break 5; } elseif ($t315 === 1) { break 6; } elseif ($t315 === 2) { break 7; } else { break 8; }
} while (false);
$t316 = ($l19 < (0.0));
if ($t316) { break 319; }
$l22 = (($l4 === 2)) ? (0.0) : (__f32($l19));
$l4 = 0;
break 3;
} while (false);
$t317 = ($l21 < (0.0));
if ($t317) { break 318; }
} while (false);
$l22 = (($l4 === 2)) ? (0.0) : (__f32($l19));
$t318 = F1003::run($l21);
$l4 = $t318;
} while (false);
do {
do {
do {
do {
$t319 = $l10 & 255;
if ($t319 === 0) { break 1; } elseif ($t319 === 1) { break 2; } elseif ($t319 === 2) { break 3; } else { break 4; }
} while (false);
__storeI3216($l0 + 816, $l4);
__storeI3216($l0 + 808, $l2);
__storeF32($l0 + 792, $l22);
break 263;
} while (false);
__storeI3216($l0 + 818, $l4);
__storeI3216($l0 + 810, $l2);
__storeF32($l0 + 796, $l22);
break 261;
} while (false);
__storeI3216($l0 + 820, $l4);
__storeI3216($l0 + 812, $l2);
__storeF32($l0 + 800, $l22);
break 259;
} while (false);
__storeI3216($l0 + 822, $l4);
__storeI3216($l0 + 814, $l2);
__storeF32($l0 + 804, $l22);
break 257;
} while (false);
__storeI3216($l0 + 816, 0);
__storeI3216($l0 + 808, $l2);
__storeI32($l0 + 792, 3212836864);
break 259;
} while (false);
__storeI3216($l0 + 818, 0);
__storeI3216($l0 + 810, $l2);
__storeI32($l0 + 796, 3212836864);
break 257;
} while (false);
__storeI3216($l0 + 820, 0);
__storeI3216($l0 + 812, $l2);
__storeI32($l0 + 800, 3212836864);
break 255;
} while (false);
__storeI3216($l0 + 822, 0);
__storeI3216($l0 + 814, $l2);
__storeI32($l0 + 804, 3212836864);
break 253;
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$t320 = __loadI32($l0 + 2528);
$l23 = $t320;
__storeI64($l0 + 2528, 0);
$t321 = __loadI64($l0 + 2536);
$l24 = $t321;
__storeI64($l0 + 2536, 0);
$t322 = __loadI64($l0 + 2544);
$l25 = $t322;
__storeI64($l0 + 2544, 0);
$l26 = ($l0 + 1080) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 10280) & 0xFFFFFFFF, $l26, 56);
$l27 = ($l0 + 1232) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 10224) & 0xFFFFFFFF, $l27, 48);
$l28 = ($l0 + 600) & 0xFFFFFFFF;
$t323 = __loadI328U((($l0 + 3034) & 0xFFFFFFFF));
$l4 = $t323;
$t324 = __loadI3216U($l0 + 3032);
$l2 = $t324;
$t325 = __loadI328U($l0 + 3109);
$l29 = $t325;
$t326 = __loadI328U($l0 + 3110);
$l30 = $t326;
do {
$t327 = __loadI328U($l0 + 600);
$t328 = ($t327 !== 1);
if ($t328) { break 1; }
F136::run($l28);
} while (false);
__storeI328($l0 + 600, 0);
$l31 = ($l0 + 176) & 0xFFFFFFFF;
do {
$t329 = __loadI328U($l0 + 176);
$t330 = ($t329 !== 1);
if ($t330) { break 1; }
F137::run($l31);
} while (false);
__storeI328($l0 + 176, 0);
$l32 = ($l0 + 1016) & 0xFFFFFFFF;
do {
$t331 = __loadI328U($l0 + 1016);
$t332 = ($t331 !== 1);
if ($t332) { break 1; }
F501::run($l32);
} while (false);
__storeI328($l0 + 1016, 0);
$l33 = ($l0 + 2504) & 0xFFFFFFFF;
do {
$t333 = __loadI64($l0 + 2520);
$t334 = ($t333 < 1);
if ($t334) { break 1; }
F64::run($l33);
} while (false);
$l4 = ($l4 << (16 & 31)) & 0xFFFFFFFF;
__storeI64($l0 + 2508, 0);
__storeI32($l0 + 2504, 1097374);
__storeI64($l0 + 2516, 0);
__storeI32($l0 + 2524, 0);
do {
$l34 = (int)(($l12 !== 39));
$t335 = $l34;
if ($t335) { break 1; }
__storeI32($l0 + 3024, 0);
__storeI328($l7 + 8400, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8384, 0);
__storeI64($l7 + 8408, 0);
__storeI64($l7 + 8416, 0);
__storeI328($l7 + 8424, 0);
__copy($__bloodpdfEngineM, $l26, ($l7 + 8384) & 0xFFFFFFFF, 48);
__storeI328($l0 + 1128, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
__storeI64($l0 + 1256, 0);
__storeI328($l0 + 1248, 2);
__storeI64($l0 + 1264, 0);
__storeI3216($l0 + 3033, 0);
__storeI328($l0 + 3032, 0);
__storeI328($l0 + 1272, 2);
__storeI3216($l0 + 3109, 256);
} while (false);
$l35 = ($l0 + 2528) & 0xFFFFFFFF;
$l36 = $l2 | $l4;
F970::run(($l7 + 10000) & 0xFFFFFFFF, $l3, 44);
$l37 = __add64($l24, 1);
$l38 = ((($l7 + 8984) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l7 + 9064) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ($l7 + 5640) & 0xFFFFFFFF;
$l41 = ($l7 + 5584) & 0xFFFFFFFF;
$l42 = ((($l7 + 9224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l43 = ((($l7 + 10168) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l44 = ((($l7 + 8824) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l45 = ($l7 + 5668) & 0xFFFFFFFF;
$l46 = ($l7 + 5664) & 0xFFFFFFFF;
$l47 = ($l7 + 5497) & 0xFFFFFFFF;
$l48 = ($l7 + 5496) & 0xFFFFFFFF;
$l13 = ($l7 + 8831) & 0xFFFFFFFF;
$l49 = ($l7 + 5417) & 0xFFFFFFFF;
$l50 = ((($l7 + 5256) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF;
$l51 = (($l7 + 5256) & 0xFFFFFFFF) | 1;
$l5 = (($l7 + 10112) & 0xFFFFFFFF) | 4;
$l52 = ($l7 + 5616) & 0xFFFFFFFF;
$l53 = ($l7 + 5560) & 0xFFFFFFFF;
$t336 = __loadI64($l7 + 10016);
$l54 = $t336;
$t337 = __loadI64($l7 + 10008);
$l55 = $t337;
$t338 = __loadI32($l7 + 10000);
$l56 = $t338;
$l57 = (int)(($l12 === 39));
$l58 = ($l0 + 3034) & 0xFFFFFFFF;
$l14 = ($l7 + 5690) & 0xFFFFFFFF;
$l59 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t339 = ($l59 === $l55);
if ($t339) { break 1; }
$l3 = 0;
__storeI328($l53 + 16, 0);
__storeI64($l53 + 8, 0);
__storeI64($l53, 0);
__storeI64($l41, 0);
__storeI64($l41 + 8, 0);
__storeI328($l41 + 16, 0);
__storeI64($l52, 0);
__storeI64($l52 + 8, 0);
__storeI64($l40, 0);
__storeI64($l40 + 8, 0);
__storeI328($l7 + 5632, 2);
__storeI328($l7 + 5608, 0);
__storeI328($l7 + 5656, 2);
__storeI328($l7 + 5416, 0);
__storeI328($l7 + 5496, 0);
__storeI328($l7 + 5256, 0);
__storeI32($l7 + 5664, 1097374);
__storeI64($l45 + 15, 0);
__storeI64($l45 + 8, 0);
__storeI64($l45, 0);
$l60 = 1;
__storeI3216($l7 + 5691, 1);
$l4 = ($l56 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l61 = 0;
$l12 = 0;
do {
$t340 = $l57;
if ($t340) { break 1; }
do {
do {
$l8 = __remu64($l59, $l37);
$t341 = ($l8 !== 0);
if ($t341) { break 1; }
__copy($__bloodpdfEngineM, $l53, ($l7 + 10280) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l52, ($l7 + 10224) & 0xFFFFFFFF, 48);
$l12 = $l36;
$l60 = $l30;
$l61 = $l29;
break 2;
} while (false);
$l2 = ($l23 + (__mul32((($l8 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l53, ($l2 + 4294967160) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l52, ($l2 + 4294967216) & 0xFFFFFFFF, 48);
$l9 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t342 = __loadI3216U($l9);
$t343 = __loadI328U((($l9 + 2) & 0xFFFFFFFF));
$l12 = $t342 | (($t343 << (16 & 31)) & 0xFFFFFFFF);
$t344 = __loadI328U((($l2 + 4294967292) & 0xFFFFFFFF));
$l61 = $t344;
$t345 = __loadI328U((($l2 + 4294967291) & 0xFFFFFFFF));
$l60 = $t345;
} while (false);
__storeI3216($l7 + 5688, $l12);
__storeI328($l14, $l12 >> (16 & 31));
__storeI328($l7 + 5692, $l61);
__storeI328($l7 + 5691, $l60);
} while (false);
$l62 = __add64($l59, 1);
F970::run(($l7 + 9944) & 0xFFFFFFFF, $l4, 47);
$l63 = 0;
$t346 = __loadI64($l7 + 9960);
$l64 = $t346;
$t347 = __loadI64($l7 + 9952);
$l65 = $t347;
$t348 = __loadI32($l7 + 9944);
$l66 = $t348;
$l16 = 0;
$l11 = 0;
$l17 = 0;
$l67 = 0;
$l68 = 0;
$l1 = 0;
$l69 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t349 = ($l63 === $l65);
if ($t349) { break 3; }
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI32($l5 + 16, 0);
__storeI32($l7 + 10112, 1097374);
F879::run(($l7 + 9888) & 0xFFFFFFFF, ($l66 + (__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l70 = __add64($l63, 1);
$t350 = __loadI64($l7 + 9904);
$l71 = $t350;
$t351 = __loadI64($l7 + 9896);
$l72 = $t351;
$l8 = $l72;
$t352 = __loadI32($l7 + 9888);
$l18 = $t352;
$l4 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t353 = ($l8 === 0);
if ($t353) { break 1; }
F829::run(($l7 + 224) & 0xFFFFFFFF, $l4);
$t354 = __loadI64($l7 + 240);
$l15 = $t354;
__storeI64($l7 + 10072, $l15);
$t355 = __loadI64($l7 + 232);
__storeI64($l7 + 10064, $t355);
$t356 = __loadI64($l7 + 224);
__storeI64($l7 + 10056, $t356);
do {
$t357 = F66::run(($l7 + 10056) & 0xFFFFFFFF, 1239576);
$t358 = (($t357 & 1) === 0);
if ($t358) { break 1; }
do {
$t359 = ($l15 < 1);
if ($t359) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
F1004::run(($l7 + 200) & 0xFFFFFFFF, $l4, 0);
$l2 = (int)(($l11 < 1));
$t360 = __loadI64($l7 + 216);
$l11 = $t360;
$t361 = __loadI64($l7 + 208);
$l16 = $t361;
$t362 = __loadI32($l7 + 204);
$l9 = $t362;
$t363 = __loadI32($l7 + 200);
$l10 = $t363;
do {
$t364 = $l2;
if ($t364) { break 1; }
F64::run($l46);
} while (false);
__storeI64($l7 + 5680, $l11);
__storeI64($l7 + 5672, $l16);
__storeI32($l7 + 5668, $l9);
__storeI32($l7 + 5664, $l10);
break 8;
} while (false);
do {
$t365 = F1005::run(($l7 + 10056) & 0xFFFFFFFF);
$l2 = $t365 & 255;
$t366 = ($l2 === 4);
if ($t366) { break 1; }
do {
$t367 = __loadI64($l7 + 10072);
$t368 = ($t367 < 1);
if ($t368) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$l9 = $l1 & 255;
$l1 = 2;
do {
do {
$t369 = $l9;
if ($t369 === 0) { break 1; } elseif ($t369 === 1) { break 2; } else { break 10; }
} while (false);
$t370 = F1006::run($l2, $l2);
$l12 = ($t370 & 0xFFFFFFFF);
__storeI328($l14, $l12 >> (16 & 31));
__storeI3216($l7 + 5688, $l12);
$l1 = 1;
$l3 = $l2;
break 9;
} while (false);
$t371 = F1006::run($l3, $l2);
$l12 = ($t371 & 0xFFFFFFFF);
__storeI328($l14, $l12 >> (16 & 31));
__storeI3216($l7 + 5688, $l12);
break 8;
} while (false);
$t372 = F1007::run(($l7 + 10056) & 0xFFFFFFFF);
$l15 = $t372;
$t373 = (($l15 & 255) === 1);
if ($t373) { break 6; }
do {
do {
$t374 = F66::run(($l7 + 10056) & 0xFFFFFFFF, 1236032);
$t375 = $t374 & 1;
if ($t375) { break 1; }
$t376 = F66::run(($l7 + 10056) & 0xFFFFFFFF, 1236080);
$t377 = (($t376 & 1) === 0);
if ($t377) { break 2; }
} while (false);
do {
$t378 = __loadI64($l7 + 10072);
$t379 = ($t378 < 1);
if ($t379) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t380 = __loadI32($l0 + 3028);
F1008::run(($l7 + 9224) & 0xFFFFFFFF, $l4, $t380, $l6);
$t381 = __loadI328U($l7 + 9224);
$t382 = ($t381 === 0);
if ($t382) { break 8; }
__copy($__bloodpdfEngineM, $l13, $l42, 56);
do {
$t383 = (($l17 & 255) !== 1);
if ($t383) { break 1; }
F501::run($l48);
} while (false);
$l17 = 1;
__storeI328($l7 + 5496, 1);
__copy($__bloodpdfEngineM, $l47, ($l7 + 8824) & 0xFFFFFFFF, 63);
break 8;
} while (false);
$t384 = __loadI32($l0 + 3028);
$l2 = $t384;
F1009::run(($l7 + 9064) & 0xFFFFFFFF, $l4, $l2, $l6);
do {
$t385 = __loadI328U($l7 + 9064);
$t386 = ($t385 === 0);
if ($t386) { break 1; }
do {
$t387 = __loadI64($l7 + 10072);
$t388 = ($t387 < 1);
if ($t388) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l13, $l39, 152);
$t389 = (($l68 & 255) === 1);
if ($t389) { break 5; }
break 6;
} while (false);
F1010::run(($l7 + 8984) & 0xFFFFFFFF, $l4, $l2, $l6);
do {
$t390 = __loadI328U($l7 + 8984);
$t391 = ($t390 === 0);
if ($t391) { break 1; }
do {
$t392 = __loadI64($l7 + 10072);
$t393 = ($t392 < 1);
if ($t393) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l13, $l38, 72);
$t394 = (($l67 & 255) === 1);
if ($t394) { break 3; }
break 4;
} while (false);
do {
do {
do {
do {
do {
do {
$t395 = $l34;
if ($t395) { break 1; }
do {
$t396 = F1011::run(($l7 + 10056) & 0xFFFFFFFF);
$l9 = $t396 & 255;
$t397 = ($l9 === 3);
if ($t397) { break 1; }
do {
$t398 = __loadI64($l7 + 10072);
$t399 = ($t398 < 1);
if ($t399) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
do {
$l2 = $l69 & 255;
$t400 = $l2;
if ($t400) { break 1; }
__storeI328($l7 + 5691, $l9);
$l60 = $l9;
} while (false);
$l61 = ($l9) ? ((($l9 === 1)) ? 1 : 2) : 0;
__storeI328($l7 + 5692, $l61);
$l69 = ($l2 + 1) & 0xFFFFFFFF;
$t401 = (($l69 & 255) === $l69);
if ($t401) { break 14; }
F45::run(1966212535, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t402 = __loadI328U($l0 + 3119);
$t403 = F1012::run($l4, $l2, $t402);
$l15 = $t403;
$t404 = (($l15 & 255) !== 1);
if ($t404) { break 1; }
$l2 = ((__shru64($l15, 8)) & 0xFFFFFFFF);
do {
$t405 = __loadI64($l7 + 10072);
$t406 = ($t405 < 1);
if ($t406) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3024, $l2);
break 14;
} while (false);
$l2 = 1;
$t407 = __loadI64($l7 + 10072);
$l15 = $t407;
$t408 = __loadI64($l7 + 10064);
$l9 = (int)(($l15 < -6917529027641081856));
$l73 = __add64((($l9) ? ((__shru64($l15, 56)) & 31) : $t408), -4);
$t409 = __ltu64(2, $l73);
if ($t409) { break 5; }
$t410 = __loadI32($l7 + 10056);
$l9 = ($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $t410;
$t411 = ($l73 & 0xFFFFFFFF);
if ($t411 === 0) { break 2; } elseif ($t411 === 1) { break 4; } elseif ($t411 === 2) { break 3; } else { break 2; }
} while (false);
$t412 = __loadI64($l7 + 10072);
$t413 = ($t412 < 1);
if ($t413) { break 12; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 12;
} while (false);
$t414 = __loadI32($l9);
$t415 = ($t414 !== 1701736302);
if ($t415) { break 3; }
$t416 = ($l15 < 1);
if ($t416) { break 11; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 11;
} while (false);
$t417 = F21::run($l9, 1055645, 6);
$t418 = $t417;
if ($t418) { break 2; }
$t419 = ($l15 < 1);
if ($t419) { break 10; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 10;
} while (false);
$t420 = F21::run($l9, 1059495, 5);
$t421 = ($t420 === 0);
if ($t421) { break 2; }
$t422 = F21::run($l9, 1055801, 5);
$l2 = (int)(($t422 !== 0));
} while (false);
do {
$t423 = ($l15 < 1);
if ($t423) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t424 = ($l2 === 0);
if ($t424) { break 8; }
$t425 = __loadI32($l4);
$t426 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l15 = $t426;
$l2 = (int)(($l15 < -6917529027641081856));
$t427 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
F92::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t425, ($l2) ? ((__shru64($l15, 56)) & 31) : $t427, 3932425071);
F188::run(($l7 + 10112) & 0xFFFFFFFF, 1093929, 1, 3932425071);
break 8;
} while (false);
$t428 = ($l15 < 1);
if ($t428) { break 7; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 7;
} while (false);
F347::run($l18, $l72, $l71);
do {
do {
$t429 = __loadI64($l7 + 10128);
$l8 = $t429;
$t430 = __loadI64($l7 + 10120);
$t431 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t430) === 0);
if ($t431) { break 1; }
$t432 = (((int)(($l63 === 0))) === 0);
if ($t432) { break 2; }
F1013::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6, 0.0);
do {
$t433 = __loadI64($l7 + 10128);
$t434 = ($t433 < 1);
if ($t434) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
$t435 = __loadI64($l44);
__storeI64($l43, $t435);
$t436 = __loadI64($l44 + 8);
__storeI64($l43 + 8, $t436);
$t437 = __loadI64($l44 + 16);
__storeI64($l43 + 16, $t437);
$t438 = __loadI64($l7 + 8840);
__storeI64($l7 + 10184, $t438);
$t439 = __loadI64($l7 + 8832);
__storeI64($l7 + 10176, $t439);
$t440 = __loadI64($l7 + 8824);
__storeI64($l7 + 10168, $t440);
__copy($__bloodpdfEngineM, $l52, ($l7 + 10168) & 0xFFFFFFFF, 48);
$l63 = $l70;
continue 10;
} while (false);
$l63 = $l70;
$t441 = ($l8 < 1);
if ($t441) { continue 9; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
$l63 = $l70;
continue 9;
} while (false);
F1014::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6);
do {
$t442 = __loadI64($l7 + 10128);
$t443 = ($t442 < 1);
if ($t443) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l53, ($l7 + 8824) & 0xFFFFFFFF, 56);
$l63 = $l70;
continue 8;
} while (false);
F136::run($l50);
} while (false);
$l67 = 1;
__storeI328($l7 + 5416, 1);
__copy($__bloodpdfEngineM, $l49, ($l7 + 8824) & 0xFFFFFFFF, 79);
break 4;
} while (false);
F137::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$l68 = 1;
__storeI328($l7 + 5256, 1);
__copy($__bloodpdfEngineM, $l51, ($l7 + 8824) & 0xFFFFFFFF, 159);
break 2;
} while (false);
$l12 = (($l15 & 0xFFFFFFFF)) >> (8 & 31);
do {
$t444 = __loadI64($l7 + 10072);
$t445 = ($t444 < 1);
if ($t445) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__storeI328($l14, $l12 >> (16 & 31));
__storeI3216($l7 + 5688, $l12);
$l1 = 2;
} while (false);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F347::run($l56, $l55, $l54);
F138::run($l23, $l24, $l25);
break 304;
} while (false);
F347::run($l66, $l65, $l64);
$l4 = ((((int)((((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l16) !== 0))) | ((int)((($l67 & 255) !== 0)))) | ((int)((($l68 & 255) !== 0)))) | ((int)((($l17 & 255) !== 0)));
do {
do {
do {
$t446 = ($l59 === 0);
if ($t446) { break 1; }
$t447 = ($l4 === 0);
if ($t447) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 440);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$t448 = F74::run($l35, 440, 3932425071);
__copy($__bloodpdfEngineM, $t448, ($l7 + 8384) & 0xFFFFFFFF, 440);
$l59 = $l62;
continue 4;
} while (false);
$t449 = $l57 | $l4;
if ($t449) { break 2; }
F1015::run(($l7 + 5256) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 3;
} while (false);
F1015::run(($l7 + 5256) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 2;
} while (false);
$t450 = __loadI64($l46);
$l8 = $t450;
__storeI64($l46, 0);
$t451 = __loadI64($l46 + 8);
$l11 = $t451;
__storeI64($l46 + 8, 0);
$t452 = __loadI64($l46 + 16);
$l15 = $t452;
__storeI64($l46 + 16, 0);
__storeI64($l7 + 9848, $l15);
__storeI64($l7 + 9840, $l11);
__storeI64($l7 + 9832, $l8);
do {
$t453 = __loadI64($l0 + 2520);
$t454 = ($t453 < 1);
if ($t454) { break 1; }
F64::run($l33);
} while (false);
$t455 = __loadI64($l7 + 9848);
__storeI64($l33 + 16, $t455);
$t456 = __loadI64($l7 + 9840);
__storeI64($l33 + 8, $t456);
$t457 = __loadI64($l7 + 9832);
__storeI64($l33, $t457);
__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l50, 80);
__fill($__bloodpdfEngineM, $l50, 0, 80);
do {
$t458 = __loadI328U($l28);
$t459 = ($t458 !== 1);
if ($t459) { break 1; }
F136::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l28, ($l7 + 8824) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 160);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 160);
do {
$t460 = __loadI328U($l31);
$t461 = ($t460 !== 1);
if ($t461) { break 1; }
F137::run($l31);
} while (false);
__copy($__bloodpdfEngineM, $l31, ($l7 + 8824) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l48, 64);
__fill($__bloodpdfEngineM, $l48, 0, 64);
do {
$t462 = __loadI328U($l32);
$t463 = ($t462 !== 1);
if ($t463) { break 1; }
F501::run($l32);
} while (false);
__copy($__bloodpdfEngineM, $l32, ($l7 + 8824) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, $l27, $l52, 48);
__copy($__bloodpdfEngineM, $l26, $l53, 56);
__storeI328($l58, $l12 >> (16 & 31));
__storeI3216($l0 + 3032, $l12);
__storeI328($l0 + 3110, $l60);
__storeI328($l0 + 3109, $l61);
$l59 = $l62;
continue 1;
}
} while (false);
$t464 = ($l11 !== 4);
if ($t464) { break 92; }
$t465 = __loadI32($l14);
$t466 = ($t465 === 1869903201);
if ($t466) { break 93; }
break 310;
} while (false);
$l8 = __add64($l11, -11);
$t467 = __ltu64(2, $l8);
if ($t467) { break 309; }
$t468 = ($l8 & 0xFFFFFFFF);
if ($t468 === 0) { break 94; } elseif ($t468 === 1) { break 309; } elseif ($t468 === 2) { break 93; } else { break 94; }
} while (false);
do {
$t469 = ($l11 !== 6);
if ($t469) { break 1; }
$t470 = F21::run($l14, 1055763, 6);
$t471 = $t470;
if ($t471) { break 1; }
$t472 = __loadI32($l0 + 2672);
$t473 = __loadI64($l0 + 2680);
$t474 = __loadI64($l0 + 2688);
F943::run($t472, $t473, $t474);
__storeI64($l0 + 2688, 0);
__storeI64($l0 + 2680, 0);
__storeI64($l0 + 2672, 0);
break 308;
} while (false);
__storeI64($l7 + 8400, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8384, 0);
F970::run(($l7 + 9224) & 0xFFFFFFFF, $l3, 44);
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
$t475 = __loadI64($l7 + 9240);
$l70 = $t475;
$t476 = __loadI64($l7 + 9232);
$l71 = $t476;
$l8 = $l71;
$t477 = __loadI32($l7 + 9224);
$l1 = $t477;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t478 = ($l8 === 0);
if ($t478) { break 1; }
F879::run(($l7 + 10280) & 0xFFFFFFFF, $l4);
$t479 = __loadI64($l7 + 10296);
$l11 = $t479;
$t480 = __loadI32($l7 + 10280);
$l2 = $t480;
do {
$t481 = __loadI64($l7 + 10288);
$l15 = $t481;
$t482 = (((int)(($l15 === 0))) === 0);
if ($t482) { break 1; }
F347::run($l2, 0, $l11);
break 7;
} while (false);
F1016::run(($l7 + 5256) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
do {
$t483 = __loadI328U($l7 + 5256);
$t484 = ($t483 === 0);
if ($t484) { break 1; }
do {
$t485 = __loadI64($l7 + 5280);
$l16 = $t485;
$t486 = __loadI64($l7 + 5272);
$t487 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t486) !== 4);
if ($t487) { break 1; }
$t488 = ($l15 === 1);
if ($t488) { break 6; }
F829::run(($l7 + 2968) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t489 = __loadI32($l7 + 2968);
$l10 = $t489;
$t490 = __loadI32($l7 + 2972);
$l12 = $t490;
$t491 = __loadI64($l7 + 2976);
$l63 = $t491;
$t492 = __loadI64($l7 + 2984);
$l16 = $t492;
F347::run($l2, $l15, $l11);
__storeI64($l7 + 8840, $l16);
__storeI64($l7 + 8832, $l63);
__storeI32($l7 + 8828, $l12);
__storeI32($l7 + 8824, $l10);
$l2 = (int)(($l16 < -6917529027641081856));
$l11 = __add64((($l2) ? ((__shru64($l16, 56)) & 31) : $l63), -2);
$t493 = __ltu64(1, $l11);
if ($t493) { break 5; }
$l2 = ($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l10;
$t494 = ($l11 & 0xFFFFFFFF);
if ($t494 === 0) { break 4; } elseif ($t494 === 1) { break 3; } else { break 4; }
} while (false);
$t495 = ($l16 < 1);
if ($t495) { break 1; }
F64::run($l9);
} while (false);
F347::run($l2, $l15, $l11);
break 10;
} while (false);
$t496 = F21::run($l2, 1057032, 3);
$t497 = $t496;
if ($t497) { break 2; }
$l10 = 0;
$t498 = ($l16 < 1);
if ($t498) { break 8; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 8;
} while (false);
$t499 = __loadI3216U($l2);
$t500 = ($t499 === 28271);
if ($t500) { break 6; }
} while (false);
$t501 = F975::run(($l7 + 8824) & 0xFFFFFFFF);
$l11 = $t501;
$l2 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t502 = __loadI64($l7 + 8840);
$t503 = ($t502 >= 1);
if ($t503) { break 3; }
break 4;
} while (false);
F347::run($l2, 1, $l11);
$l10 = 1;
break 5;
} while (false);
F347::run($l1, $l71, $l70);
$t504 = __loadI32($l7 + 8384);
$l4 = $t504;
$t505 = __loadI64($l7 + 8392);
$l8 = $t505;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t506 = ($l8 === 0);
if ($t506) { break 1; }
$t507 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t507;
$t508 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$t509 = ((($l2) ? ((__shru64($l11, 56)) & 31) : $t508) !== 4);
if ($t509) { break 3; }
do {
$t510 = __loadI32($l4);
$l2 = ($l2) ? $l4 : $t510;
$t511 = __loadI32($l2);
$t512 = ($t511 !== 1836412532);
if ($t512) { break 1; }
$t513 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
__storeI328($l0 + 3103, (int)(($t513 !== 0)));
} while (false);
$t514 = __loadI32($l2);
$t515 = ($t514 !== 1667330662);
if ($t515) { break 2; }
$t516 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
$t517 = ($t516 === 0);
if ($t517) { break 2; }
__storeI328($l0 + 3103, 2);
break 3;
} while (false);
$t518 = __loadI32($l0 + 2672);
$t519 = __loadI64($l0 + 2680);
$t520 = __loadI64($l0 + 2688);
F943::run($t518, $t519, $t520);
$t521 = __loadI64($l7 + 8400);
__storeI64($l0 + 2688, $t521);
$t522 = __loadI64($l7 + 8392);
__storeI64($l0 + 2680, $t522);
$t523 = __loadI64($l7 + 8384);
__storeI64($l0 + 2672, $t523);
break 316;
} while (false);
do {
$t524 = __loadI32($l2);
$t525 = ($t524 === 1634167148);
if ($t525) { break 1; }
$t526 = __loadI32($l2);
$t527 = ($t526 !== 1885564275);
if ($t527) { break 2; }
$t528 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
__storeI328($l0 + 3101, (int)(($t528 !== 0)));
break 2;
} while (false);
$t529 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
__storeI328($l0 + 3102, (int)(($t529 === 0)));
} while (false);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$l10 = ((($l11 & 255) === 0)) ? 1 : $l2;
break 2;
} while (false);
$l10 = 1;
$t530 = ($l16 < 1);
if ($t530) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t531 = F68::run(($l7 + 8384) & 0xFFFFFFFF, 32, 2145620787);
$l2 = $t531;
__storeI32($l2 + 24, $l10);
$t532 = __loadI64($l9 + 16);
__storeI64($l2 + 16, $t532);
$t533 = __loadI64($l9 + 8);
__storeI64($l2 + 8, $t533);
$t534 = __loadI64($l9);
__storeI64($l2, $t534);
} while (false);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = __add64($l11, -3);
$t535 = __ltu64(1, $l8);
if ($t535) { break 307; }
$t536 = ($l8 & 0xFFFFFFFF);
if ($t536 === 0) { break 97; } elseif ($t536 === 1) { break 98; } else { break 97; }
} while (false);
$t537 = ($l11 === 6);
if ($t537) { break 104; }
$t538 = ($l11 === 12);
if ($t538) { break 103; }
break 105;
} while (false);
$t539 = F63::run(1219368, $l4);
$t540 = $t539;
if ($t540 === 0) { break 107; } elseif ($t540 === 1) { break 106; } else { break 305; }
} while (false);
F1017::run(($l7 + 3592) & 0xFFFFFFFF, $l3);
$t541 = __loadI64($l7 + 3608);
$l15 = $t541;
$t542 = __loadI64($l7 + 3600);
$l8 = $t542;
$t543 = __loadI32($l7 + 3592);
$l4 = $t543;
$t544 = __loadI328U($l7 + 3616);
$t545 = ($t544 === 0);
if ($t545) { break 107; }
$t546 = __loadI32($l7 + 3596);
$l2 = $t546;
$t547 = __loadI32($l0 + 2600);
$t548 = __loadI64($l0 + 2608);
$t549 = __loadI64($l0 + 2616);
F818::run($t547, $t548, $t549);
__storeI64($l0 + 2616, $l15);
__storeI64($l0 + 2608, $l8);
__storeI32($l0 + 2604, $l2);
__storeI32($l0 + 2600, $l4);
break 303;
} while (false);
$t550 = F63::run(1218600, $l4);
$t551 = $t550;
if ($t551 === 0) { break 110; } elseif ($t551 === 1) { break 109; } elseif ($t551 === 2) { break 108; } else { break 303; }
} while (false);
$t552 = F63::run(1219080, $l4);
$t553 = $t552;
if ($t553 === 0) { break 112; } elseif ($t553 === 1) { break 111; } elseif ($t553 === 2) { break 110; } else { break 302; }
} while (false);
F879::run(($l7 + 3624) & 0xFFFFFFFF, $l4);
$t554 = __loadI64($l7 + 3632);
$l11 = $t554;
$t555 = (((int)(($l11 === 0))) === 0);
if ($t555) { break 112; }
$t556 = __loadI32($l7 + 3624);
$t557 = __loadI64($l7 + 3640);
F347::run($t556, 0, $t557);
break 301;
} while (false);
$t558 = F1018::run($l4);
$l4 = $t558 & 255;
$t559 = ($l4 === 16);
if ($t559) { break 300; }
__storeI328($l0 + 3044, $l4);
break 299;
} while (false);
$t560 = __loadI32($l0 + 3028);
F1019::run(($l7 + 3696) & 0xFFFFFFFF, $l3, $t560, $l6);
$t561 = __loadI328U($l7 + 3696);
$t562 = ($t561 === 0);
if ($t562) { break 299; }
$l4 = ($l0 + 1928) & 0xFFFFFFFF;
$l2 = ($l7 + 3704) & 0xFFFFFFFF;
$t563 = __loadI64($l0 + 1944);
$t564 = (((int)(($t563 === 0))) === 0);
if ($t564) { break 112; }
break 113;
} while (false);
F879::run(($l7 + 3728) & 0xFFFFFFFF, $l4);
$t565 = __loadI32($l7 + 3728);
$l1 = $t565;
$t566 = __loadI64($l7 + 3736);
$l11 = $t566;
$t567 = !__ltu64((__add64($l11, -3)), -2);
if ($t567) { break 113; }
$t568 = __loadI64($l7 + 3744);
F347::run($l1, $l11, $t568);
break 298;
} while (false);
F65::run(($l7 + 2824) & 0xFFFFFFFF, $l3);
$t569 = __loadI64($l7 + 2840);
$l15 = $t569;
__storeI64($l7 + 5272, $l15);
$t570 = __loadI64($l7 + 2832);
__storeI64($l7 + 5264, $t570);
$t571 = __loadI64($l7 + 2824);
__storeI64($l7 + 5256, $t571);
F829::run(($l7 + 2800) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$t572 = __loadI64($l7 + 2816);
$l8 = $t572;
$t573 = __loadI64($l7 + 2808);
$l11 = $t573;
$t574 = __loadI32($l7 + 2804);
$l2 = $t574;
$t575 = __loadI32($l7 + 2800);
$l4 = $t575;
do {
$t576 = ($l15 < 1);
if ($t576) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 8388, $l2);
__storeI32($l7 + 8384, $l4);
__storeI64($l7 + 8400, $l8);
__storeI64($l7 + 8392, $l11);
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t577 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $l11) !== 4);
if ($t577) { break 1; }
$t578 = __loadI32((($l2) ? (($l7 + 8384) & 0xFFFFFFFF) : $l4));
$t579 = ($t578 !== 1701736302);
if ($t579) { break 1; }
$l4 = 0;
do {
$t580 = ($l8 >= 1);
if ($t580) { break 1; }
break 3;
} while (false);
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 2;
} while (false);
F879::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
do {
$t581 = ($l8 < 1);
if ($t581) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t582 = __loadI32($l7 + 8824);
$l4 = $t582;
$t583 = __loadI64($l7 + 8832);
$l8 = $t583;
$t584 = __ltu64((__add64($l8, -4)), -3);
if ($t584) { break 114; }
F1020::run(($l7 + 2784) & 0xFFFFFFFF, $l4);
$t585 = __loadI64($l7 + 2784);
$t586 = ($t585 !== 1);
if ($t586) { break 114; }
$t587 = __loadI64($l7 + 2792);
$l15 = $t587;
$l11 = $l15;
do {
$t588 = !__ltu64(1, $l8);
if ($t588) { break 1; }
F1020::run(($l7 + 2768) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t589 = __loadI64($l7 + 2768);
$t590 = ($t589 !== 1);
if ($t590) { break 115; }
$t591 = __loadI64($l7 + 2776);
$l11 = $t591;
$t592 = ($l8 !== 3);
if ($t592) { break 1; }
F1020::run(($l7 + 2752) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t593 = __loadI64($l7 + 2752);
$l8 = $t593;
$t594 = __loadI64($l7 + 8840);
F347::run($l4, 3, $t594);
$l4 = 1;
$t595 = ($l8 !== 1);
if ($t595) { break 299; }
break 2;
} while (false);
$t596 = __loadI64($l7 + 8840);
F347::run($l4, $l8, $t596);
$l4 = 1;
} while (false);
__storeI64($l0 + 976, $l11);
__storeI64($l0 + 968, $l15);
$l9 = 1;
__storeI328($l0 + 960, 1);
__storeI328($l0 + 952, $l4);
break 297;
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 48);
F65::run(($l7 + 2728) & 0xFFFFFFFF, $l3);
$t597 = __loadI64($l7 + 2744);
$l15 = $t597;
__storeI64($l7 + 8400, $l15);
$t598 = __loadI64($l7 + 2736);
__storeI64($l7 + 8392, $t598);
$t599 = __loadI64($l7 + 2728);
__storeI64($l7 + 8384, $t599);
F829::run(($l7 + 2704) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$t600 = __loadI64($l7 + 2720);
$l8 = $t600;
$t601 = __loadI64($l7 + 2712);
$l11 = $t601;
$t602 = __loadI32($l7 + 2708);
$l2 = $t602;
$t603 = __loadI32($l7 + 2704);
$l4 = $t603;
do {
$t604 = ($l15 < 1);
if ($t604) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 8828, $l2);
__storeI32($l7 + 8824, $l4);
__storeI64($l7 + 8840, $l8);
__storeI64($l7 + 8832, $l11);
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t605 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $l11) !== 4);
if ($t605) { break 1; }
$t606 = __loadI32((($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l4));
$t607 = ($t606 !== 1701736302);
if ($t607) { break 1; }
$l4 = 0;
$l2 = 2;
do {
$t608 = ($l8 >= 1);
if ($t608) { break 1; }
break 3;
} while (false);
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 2;
} while (false);
F879::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
do {
$t609 = __loadI64($l7 + 8840);
$t610 = ($t609 < 1);
if ($t610) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t611 = __loadI32($l7 + 9224);
$l4 = $t611;
do {
do {
do {
do {
do {
$t612 = __loadI64($l7 + 9232);
$l11 = $t612;
$l8 = __add64($l11, -1);
$t613 = __ltu64(3, $l8);
if ($t613) { break 1; }
do {
do {
$t614 = ($l8 & 0xFFFFFFFF);
if ($t614 === 0) { break 1; } elseif ($t614 === 1) { break 2; } elseif ($t614 === 2) { break 3; } elseif ($t614 === 3) { break 4; } else { break 1; }
} while (false);
F828::run(($l7 + 2608) & 0xFFFFFFFF, $l4);
$t615 = __loadI64($l7 + 2616);
$l8 = $t615;
$t616 = __loadI64($l7 + 2608);
$l11 = $t616;
$t617 = __loadI64($l7 + 9240);
F347::run($l4, 1, $t617);
$t618 = ($l11 !== 1);
if ($t618) { break 299; }
$l4 = 1;
$l2 = 2;
break 7;
} while (false);
$l2 = ($l7 + 5280) & 0xFFFFFFFF;
do {
do {
do {
$t619 = F386::run(1235128, $l4);
$t620 = (($t619 & 1) === 0);
if ($t620) { break 1; }
$t621 = __loadI64($l4 + 16);
$l8 = $t621;
__storeI64($l7 + 5272, $l8);
$t622 = __loadI64($l4 + 8);
__storeI64($l7 + 5264, $t622);
$t623 = __loadI64($l4);
__storeI64($l7 + 5256, $t623);
do {
do {
$t624 = ($l8 > 0);
if ($t624) { break 1; }
$t625 = ($l8 !== -5764607523034234880);
if ($t625) { break 2; }
} while (false);
F73::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$t626 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
__storeI64($l2 + 16, $t626);
$t627 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 8, $t627);
$t628 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l2, $t628);
$t629 = __loadI64($l7 + 5296);
$l8 = $t629;
$t630 = ($l8 > 0);
if ($t630) { break 2; }
$t631 = ($l8 === -5764607523034234880);
if ($t631) { break 2; }
break 3;
} while (false);
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$t632 = F386::run(1235128, $l9);
$t633 = (($t632 & 1) === 0);
if ($t633) { break 5; }
$t634 = __loadI64($l9 + 16);
$l8 = $t634;
__storeI64($l7 + 5272, $l8);
$t635 = __loadI64($l9 + 8);
__storeI64($l7 + 5264, $t635);
$t636 = __loadI64($l9);
__storeI64($l7 + 5256, $t636);
do {
do {
$t637 = ($l8 > 0);
if ($t637) { break 1; }
$t638 = ($l8 !== -5764607523034234880);
if ($t638) { break 2; }
} while (false);
F73::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$t639 = __loadI64($l4 + 16);
__storeI64($l2 + 16, $t639);
$t640 = __loadI64($l4 + 8);
__storeI64($l2 + 8, $t640);
$t641 = __loadI64($l4);
__storeI64($l2, $t641);
$t642 = __loadI64($l7 + 5296);
$l8 = $t642;
$t643 = ($l8 > 0);
if ($t643) { break 1; }
$t644 = ($l8 !== -5764607523034234880);
if ($t644) { break 2; }
} while (false);
F73::run($l2);
} while (false);
$t645 = __loadI64($l7 + 9240);
F347::run($l4, 2, $t645);
$t646 = __loadI32($l7 + 5256);
__storeI32($l7 + 10224, $t646);
$t647 = __loadI64($l2);
__storeI64($l7 + 10280, $t647);
$t648 = __loadI64($l2 + 8);
__storeI64($l7 + 10288, $t648);
$t649 = __loadI64($l2 + 16);
__storeI64($l7 + 10296, $t649);
$t650 = __loadI64($l7 + 5264);
$l16 = $t650;
$t651 = __loadI64($l7 + 5272);
$l11 = $t651;
F828::run(($l7 + 2624) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$t652 = __loadI64($l7 + 2632);
$l8 = $t652;
$t653 = __loadI64($l7 + 2624);
$l15 = $t653;
do {
$t654 = __loadI64($l7 + 10296);
$t655 = ($t654 < 1);
if ($t655) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
$t656 = ($l15 !== 1);
if ($t656) { break 1; }
do {
$l4 = (int)(($l11 < -6917529027641081856));
$l15 = ($l4) ? ((__shru64($l11, 56)) & 31) : $l16;
$t657 = ($l15 !== 1);
if ($t657) { break 1; }
$t658 = __loadI32($l7 + 10224);
$t659 = __loadI328U((($l4) ? (($l7 + 10224) & 0xFFFFFFFF) : $t658));
$t660 = ($t659 !== 122);
if ($t660) { break 1; }
$l4 = 1;
$l2 = 2;
$t661 = ($l11 < 1);
if ($t661) { break 7; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
break 8;
} while (false);
$l4 = 0;
$t662 = F220::run((\unpack('e', \pack('q', $l8))[1]) * (0.017453292519943295));
$l19 = $t662;
do {
$t663 = ($l15 !== 1);
if ($t663) { break 1; }
$t664 = __loadI32($l7 + 10224);
$t665 = __loadI328U(((($l11 < -6917529027641081856)) ? (($l7 + 10224) & 0xFFFFFFFF) : $t664));
$l4 = (int)(($t665 === 120));
} while (false);
do {
$t666 = ($l11 < 1);
if ($t666) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$l20 = ($l4) ? $l19 : (1.0);
$l8 = ($l4) ? 4607182418800017408 : (\unpack('q', \pack('e', $l19))[1]);
$l2 = 1;
$l4 = 1;
break 7;
} while (false);
$t667 = ($l11 < 1);
if ($t667) { break 298; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
break 298;
} while (false);
$t668 = __loadI64($l7 + 9240);
F347::run($l4, $l11, $t668);
break 297;
} while (false);
F832::run(($l7 + 2688) & 0xFFFFFFFF, $l4);
$t669 = __loadI64($l7 + 2688);
$t670 = ($t669 === 1);
if ($t670) { break 2; }
$t671 = __loadI64($l7 + 9240);
F347::run($l4, 4, $t671);
break 296;
} while (false);
$t672 = __loadI64($l7 + 9240);
F347::run($l4, 2, $t672);
break 295;
} while (false);
$t673 = __loadI64($l7 + 2696);
$l11 = $t673;
F832::run(($l7 + 2672) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
do {
$t674 = __loadI64($l7 + 2672);
$t675 = ($t674 === 1);
if ($t675) { break 1; }
$t676 = __loadI64($l7 + 9240);
F347::run($l4, 4, $t676);
break 295;
} while (false);
$t677 = __loadI64($l7 + 2680);
$l15 = $t677;
F832::run(($l7 + 2656) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
do {
do {
$t678 = __loadI64($l7 + 2656);
$t679 = ($t678 !== 1);
if ($t679) { break 1; }
$t680 = __loadF64($l7 + 2664);
$l20 = $t680;
F828::run(($l7 + 2640) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t681 = __loadF64($l7 + 2648);
$l19 = $t681;
$t682 = __loadI64($l7 + 2640);
$l8 = $t682;
$t683 = __loadI64($l7 + 9240);
F347::run($l4, 4, $t683);
$t684 = ($l8 === 1);
if ($t684) { break 2; }
break 296;
} while (false);
$t685 = __loadI64($l7 + 9240);
F347::run($l4, 4, $t685);
break 295;
} while (false);
$l8 = 0;
$l4 = 1;
$l2 = 2;
$t686 = (($l11 & 9223372036854775807) !== 0);
if ($t686) { break 1; }
$t687 = (($l15 & 9223372036854775807) !== 0);
if ($t687) { break 1; }
$t688 = ($l20 == (0.0));
if ($t688) { break 1; }
$l8 = \unpack('q', \pack('e', ((($l20 < (0.0))) ? (-$l19) : $l19)))[1];
break 2;
} while (false);
} while (false);
__storeF64($l0 + 912, $l20);
__storeI64($l0 + 904, $l8);
__storeI328($l0 + 896, $l2);
__storeI328($l0 + 888, $l4);
break 295;
} while (false);
F65::run(($l7 + 2584) & 0xFFFFFFFF, $l3);
$t689 = __loadI64($l7 + 2600);
$l11 = $t689;
__storeI64($l7 + 8400, $l11);
$t690 = __loadI64($l7 + 2592);
__storeI64($l7 + 8392, $t690);
$t691 = __loadI64($l7 + 2584);
__storeI64($l7 + 8384, $t691);
F829::run(($l7 + 2560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$t692 = __loadI64($l7 + 2576);
$l8 = $t692;
__storeI64($l7 + 8840, $l8);
$t693 = __loadI64($l7 + 2568);
$l15 = $t693;
__storeI64($l7 + 8832, $l15);
$t694 = __loadI32($l7 + 2564);
__storeI32($l7 + 8828, $t694);
$t695 = __loadI32($l7 + 2560);
$l2 = $t695;
__storeI32($l7 + 8824, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t696 = ((($l9) ? ((__shru64($l8, 56)) & 31) : $l15) !== 4);
if ($t696) { break 1; }
$t697 = __loadI32((($l9) ? (($l7 + 8824) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t697 === 1701736302));
} while (false);
do {
$t698 = ($l8 < 1);
if ($t698) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t699 = ($l4 === 0);
if ($t699) { break 1; }
$l4 = 0;
do {
$t700 = ($l11 >= 1);
if ($t700) { break 1; }
break 3;
} while (false);
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 2;
} while (false);
F879::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
do {
$t701 = ($l11 < 1);
if ($t701) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t702 = __loadI64($l7 + 9240);
$l11 = $t702;
$t703 = __loadI32($l7 + 9224);
$l4 = $t703;
$t704 = __loadI64($l7 + 9232);
$l8 = $t704;
$t705 = !__ltu64(-4, (__add64($l8, -4)));
if ($t705) { break 2; }
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
$t706 = __loadI328U($l7 + 5256);
$t707 = ($t706 !== 1);
if ($t707) { break 2; }
$t708 = __loadF64($l7 + 5264);
$l21 = $t708;
$l19 = 0.0;
$l20 = 0.0;
do {
do {
$t709 = __loadI328U($l7 + 5280);
$l2 = $t709;
$t710 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t710 === 0) { break 2; } elseif ($t710 === 1) { break 1; } elseif ($t710 === 2) { break 1; } else { break 4; }
} while (false);
$t711 = __loadF64($l7 + 5272);
$l20 = $t711;
} while (false);
$l74 = (($l2 === 2)) ? (0.0) : $l21;
$l21 = 0.0;
do {
$t712 = ($l8 === 1);
if ($t712) { break 1; }
F834::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
$t713 = __loadI328U($l7 + 5256);
$t714 = ($t713 !== 1);
if ($t714) { break 3; }
$t715 = __loadF64($l7 + 5264);
$l19 = $t715;
$l21 = 0.0;
do {
do {
$t716 = __loadI328U($l7 + 5280);
$l2 = $t716;
$t717 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t717 === 0) { break 2; } elseif ($t717 === 1) { break 1; } elseif ($t717 === 2) { break 1; } else { break 5; }
} while (false);
$t718 = __loadF64($l7 + 5272);
$l21 = $t718;
} while (false);
$l19 = (($l2 === 2)) ? (0.0) : $l19;
$t719 = ($l8 !== 3);
if ($t719) { break 1; }
F834::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l6);
F347::run($l4, 3, $l11);
$l4 = 1;
$t720 = __loadI328U($l7 + 5256);
$t721 = ($t720 !== 1);
if ($t721) { break 294; }
$t722 = __loadI328U($l7 + 5280);
$t723 = ($t722 !== 1);
if ($t723) { break 294; }
break 2;
} while (false);
F347::run($l4, $l8, $l11);
$l4 = 1;
} while (false);
__storeF64($l0 + 864, $l21);
__storeF64($l0 + 856, $l20);
__storeF64($l0 + 848, $l19);
__storeF64($l0 + 840, $l74);
__storeI328($l0 + 832, 0);
__storeI328($l0 + 824, $l4);
break 295;
} while (false);
F347::run($l4, $l8, $l11);
break 291;
} while (false);
F1021::run(($l7 + 2544) & 0xFFFFFFFF, $l3);
$t724 = __loadI64($l7 + 2544);
$t725 = ($t724 !== 1);
if ($t725) { break 294; }
$t726 = __loadI64($l7 + 2552);
__storeI64($l0 + 2960, $t726);
break 293;
} while (false);
$t727 = F63::run(1219416, $l4);
$t728 = $t727;
if ($t728 === 0) { break 113; } elseif ($t728 === 1) { break 113; } elseif ($t728 === 2) { break 112; } elseif ($t728 === 3) { break 112; } else { break 293; }
} while (false);
F879::run(($l7 + 3776) & 0xFFFFFFFF, $l4);
$t729 = __loadI32($l7 + 3776);
$l10 = $t729;
$t730 = __loadI64($l7 + 3784);
$l15 = $t730;
$t731 = (((int)(($l15 === 0))) === 0);
if ($t731) { break 114; }
$t732 = __loadI64($l7 + 3792);
F347::run($l10, 0, $t732);
break 292;
} while (false);
F970::run(($l7 + 3896) & 0xFFFFFFFF, $l3, 47);
$t733 = __loadI32($l7 + 3896);
$l4 = $t733;
$t734 = __loadI64($l7 + 3904);
$l8 = $t734;
$t735 = !__ltu64((__add64($l8, -3)), -2);
if ($t735) { break 114; }
$t736 = __loadI64($l7 + 3912);
F347::run($l4, $l8, $t736);
break 291;
} while (false);
$t737 = ($l11 === 4);
if ($t737) { break 114; }
break 115;
} while (false);
$t738 = F63::run(1219320, $l4);
$t739 = $t738;
if ($t739 === 0) { break 117; } elseif ($t739 === 1) { break 116; } elseif ($t739 === 2) { break 115; } else { break 289; }
} while (false);
$t740 = F63::run(1219296, $l4);
$t741 = $t740;
if ($t741 === 0) { break 119; } elseif ($t741 === 1) { break 118; } else { break 288; }
} while (false);
$t742 = F63::run(1219440, $l4);
$t743 = $t742;
if ($t743 === 0) { break 120; } elseif ($t743 === 1) { break 119; } else { break 287; }
} while (false);
$t744 = F63::run(1219560, $l4);
$t745 = $t744;
if ($t745 === 0) { break 121; } elseif ($t745 === 1) { break 120; } else { break 286; }
} while (false);
$t746 = F1022::run($l0, $l4, $l3, 0, $l6);
$l9 = $t746;
break 285;
} while (false);
$t747 = F63::run(1219344, $l4);
$t748 = $t747;
if ($t748 === 0) { break 121; } elseif ($t748 === 1) { break 120; } else { break 284; }
} while (false);
F879::run(($l7 + 4024) & 0xFFFFFFFF, $l4);
$t749 = __loadI32($l7 + 4024);
$l4 = $t749;
$t750 = __loadI64($l7 + 4032);
$l8 = $t750;
$t751 = !__ltu64((__add64($l8, -3)), -2);
if ($t751) { break 121; }
$t752 = __loadI64($l7 + 4040);
F347::run($l4, $l8, $t752);
break 283;
} while (false);
F65::run(($l7 + 2360) & 0xFFFFFFFF, $l3);
$t753 = __loadI64($l7 + 2376);
__storeI64($l7 + 5272, $t753);
$t754 = __loadI64($l7 + 2368);
__storeI64($l7 + 5264, $t754);
$t755 = __loadI64($l7 + 2360);
__storeI64($l7 + 5256, $t755);
F829::run(($l7 + 2336) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$t756 = __loadI64($l7 + 2352);
$l8 = $t756;
__storeI64($l7 + 8400, $l8);
$t757 = __loadI64($l7 + 2344);
__storeI64($l7 + 8392, $t757);
$t758 = __loadI64($l7 + 2336);
__storeI64($l7 + 8384, $t758);
$t759 = F344::run(($l7 + 8384) & 0xFFFFFFFF, 1220576);
$l4 = $t759;
do {
$t760 = ($l8 < 1);
if ($t760) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
do {
do {
$t761 = (($l4 & 1) === 0);
if ($t761) { break 1; }
F970::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 47);
do {
$t762 = __loadI64($l7 + 5272);
$t763 = ($t762 < 1);
if ($t763) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$t764 = __loadI32($l7 + 8824);
$l4 = $t764;
$t765 = __loadI64($l7 + 8832);
$l8 = $t765;
$t766 = ($l8 === 2);
if ($t766) { break 2; }
$t767 = __loadI64($l7 + 8840);
F347::run($l4, $l8, $t767);
break 34;
} while (false);
do {
$t768 = __loadI64($l7 + 5272);
$t769 = ($t768 < 1);
if ($t769) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$t770 = F1023::run($l0, $l3, $l6);
$t771 = (($t770 & 1) === 0);
if ($t771) { break 283; }
__storeI328($l0 + 3093, 0);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
$t772 = __loadI64($l0 + 2232);
$t773 = ($t772 === 0);
if ($t773) { break 1; }
$t774 = __loadI6432U($l4);
F85::run($t774);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
do {
$t775 = __loadI64($l0 + 2256);
$t776 = ($t775 === 0);
if ($t776) { break 1; }
$t777 = __loadI6432U($l4);
F85::run($t777);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 78;
} while (false);
F65::run(($l7 + 2312) & 0xFFFFFFFF, $l4);
$t778 = __loadI64($l7 + 2328);
__storeI64($l7 + 9240, $t778);
$t779 = __loadI64($l7 + 2320);
__storeI64($l7 + 9232, $t779);
$t780 = __loadI64($l7 + 2312);
__storeI64($l7 + 9224, $t780);
F65::run(($l7 + 2288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t781 = __loadI64($l7 + 2304);
__storeI64($l7 + 10296, $t781);
$t782 = __loadI64($l7 + 2296);
__storeI64($l7 + 10288, $t782);
$t783 = __loadI64($l7 + 2288);
__storeI64($l7 + 10280, $t783);
$t784 = __loadI64($l7 + 8840);
F347::run($l4, 2, $t784);
F829::run(($l7 + 2264) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
$t785 = __loadI64($l7 + 2280);
$l8 = $t785;
__storeI64($l7 + 10240, $l8);
$t786 = __loadI64($l7 + 2272);
__storeI64($l7 + 10232, $t786);
$t787 = __loadI64($l7 + 2264);
__storeI64($l7 + 10224, $t787);
F829::run(($l7 + 2240) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$t788 = __loadI64($l7 + 2256);
$l11 = $t788;
__storeI64($l7 + 10184, $l11);
$t789 = __loadI64($l7 + 2248);
__storeI64($l7 + 10176, $t789);
$t790 = __loadI64($l7 + 2240);
__storeI64($l7 + 10168, $t790);
$t791 = __loadI32($l0 + 2168);
$t792 = __loadI64($l0 + 2176);
$t793 = __loadI64($l0 + 2184);
F1024::run($t791, $t792, $t793);
__storeI64($l0 + 2184, 0);
__storeI64($l0 + 2176, 0);
__storeI64($l0 + 2168, 0);
do {
$t794 = F344::run(($l7 + 10224) & 0xFFFFFFFF, 1220576);
$t795 = (($t794 & 1) === 0);
if ($t795) { break 1; }
do {
$t796 = ($l11 < 1);
if ($t796) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
$t797 = F344::run(($l7 + 10224) & 0xFFFFFFFF, 1220552);
$l4 = $t797;
do {
$t798 = ($l8 < 1);
if ($t798) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3093, ($l4 & 1) ? 2 : 0);
__storeI64($l7 + 10112, 0);
__storeI64($l7 + 10120, 0);
__storeI64($l7 + 10128, 0);
F879::run(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
do {
$t799 = __loadI64($l7 + 9240);
$t800 = ($t799 < 1);
if ($t800) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t801 = __loadI64($l7 + 10072);
$l16 = $t801;
$t802 = __loadI64($l7 + 10064);
$l63 = $t802;
$l11 = $l63;
$t803 = __loadI32($l7 + 10056);
$l12 = $t803;
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t804 = ($l11 === 0);
if ($t804) { break 1; }
F829::run(($l7 + 2168) & 0xFFFFFFFF, $l4);
$t805 = __loadI64($l7 + 2184);
$l8 = $t805;
__storeI64($l7 + 10072, $l8);
$t806 = __loadI64($l7 + 2176);
$l15 = $t806;
__storeI64($l7 + 10064, $l15);
$t807 = __loadI32($l7 + 2172);
__storeI32($l7 + 10060, $t807);
$t808 = __loadI32($l7 + 2168);
$l9 = $t808;
__storeI32($l7 + 10056, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = __add64((($l10) ? ((__shru64($l8, 56)) & 31) : $l15), -5);
$t809 = __ltu64(4, $l15);
if ($t809) { break 2; }
do {
do {
$t810 = ($l15 & 0xFFFFFFFF);
if ($t810 === 0) { break 1; } elseif ($t810 === 1) { break 4; } elseif ($t810 === 2) { break 4; } elseif ($t810 === 3) { break 4; } elseif ($t810 === 4) { break 2; } else { break 1; }
} while (false);
$t811 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1057805, 5);
$l2 = (int)(($t811 !== 0));
break 3;
} while (false);
$t812 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9);
$t813 = $t812;
if ($t813) { break 2; }
$t814 = ($l8 < 1);
if ($t814) { break 3; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 3;
} while (false);
F347::run($l12, $l63, $l16);
$t815 = __loadI32($l7 + 10112);
$l4 = $t815;
$t816 = __loadI64($l7 + 10120);
$l8 = $t816;
F641::run(($l7 + 2144) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $l4, $l8);
$t817 = __loadI64($l7 + 2160);
$l8 = $t817;
__storeI64($l7 + 10016, $l8);
$t818 = __loadI64($l7 + 2152);
$l11 = $t818;
__storeI64($l7 + 10008, $l11);
$t819 = __loadI64($l7 + 2144);
__storeI64($l7 + 10000, $t819);
do {
$t820 = __loadI64($l7 + 10128);
$t821 = ($t820 === 0);
if ($t821) { break 1; }
F85::run($l4);
} while (false);
do {
do {
$t822 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11) === 0))) === 0);
if ($t822) { break 1; }
do {
$t823 = ($l8 < 1);
if ($t823) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9960, 0);
__storeI64($l7 + 9952, 0);
__storeI64($l7 + 9944, 0);
break 2;
} while (false);
F1025::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
$t824 = ($l8 <= 0);
if ($t824) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
$t825 = __loadI64($l0 + 2232);
$t826 = ($t825 === 0);
if ($t826) { break 1; }
$t827 = __loadI6432U($l4);
F85::run($t827);
} while (false);
$t828 = __loadI64($l7 + 9960);
__storeI64($l4 + 16, $t828);
$t829 = __loadI64($l7 + 9952);
__storeI64($l4 + 8, $t829);
$t830 = __loadI64($l7 + 9944);
__storeI64($l4, $t830);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
do {
$t831 = __loadI64($l0 + 2256);
$t832 = ($t831 === 0);
if ($t832) { break 1; }
$t833 = __loadI6432U($l4);
F85::run($t833);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
$t834 = __loadI64($l0 + 2088);
$t835 = ($t834 === 0);
if ($t835) { break 1; }
$t836 = __loadI6432U($l4);
F85::run($t836);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
F1025::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l6);
do {
$t837 = __loadI64($l7 + 10296);
$t838 = ($t837 < 1);
if ($t838) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
$t839 = __loadI64($l0 + 2064);
$t840 = ($t839 === 0);
if ($t840) { break 1; }
$t841 = __loadI6432U($l4);
F85::run($t841);
} while (false);
$t842 = __loadI64($l7 + 9904);
__storeI64($l4 + 16, $t842);
$t843 = __loadI64($l7 + 9896);
__storeI64($l4 + 8, $t843);
$t844 = __loadI64($l7 + 9888);
__storeI64($l4, $t844);
break 81;
} while (false);
do {
$t845 = ($l8 < 1);
if ($t845) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t846 = ($l2 === 0);
if ($t846) { break 1; }
do {
$t847 = __loadI64($l7 + 10120);
$t848 = ($t847 === 0);
if ($t848) { break 1; }
F99::run(($l7 + 10112) & 0xFFFFFFFF, 32);
} while (false);
$t849 = __loadI32($l4);
$t850 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t850;
$l2 = (int)(($l8 < -6917529027641081856));
$t851 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
F98::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t849, ($l2) ? ((__shru64($l8, 56)) & 31) : $t851);
} while (false);
$l11 = __add64($l11, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t852 = ($l8 < 1);
if ($t852) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
do {
$t853 = F344::run(($l7 + 10168) & 0xFFFFFFFF, 1220576);
$t854 = (($t853 & 1) === 0);
if ($t854) { break 1; }
$t855 = F344::run(($l7 + 10168) & 0xFFFFFFFF, 1220552);
$l4 = $t855;
do {
$t856 = ($l11 < 1);
if ($t856) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3093, ($l4 & 1) ? 3 : 1);
__storeI64($l7 + 10112, 0);
__storeI64($l7 + 10120, 0);
__storeI64($l7 + 10128, 0);
F879::run(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
do {
$t857 = __loadI64($l7 + 10296);
$t858 = ($t857 < 1);
if ($t858) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$t859 = __loadI64($l7 + 10072);
$l16 = $t859;
$t860 = __loadI64($l7 + 10064);
$l63 = $t860;
$l11 = $l63;
$t861 = __loadI32($l7 + 10056);
$l12 = $t861;
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t862 = ($l11 === 0);
if ($t862) { break 1; }
F829::run(($l7 + 2216) & 0xFFFFFFFF, $l4);
$t863 = __loadI64($l7 + 2232);
$l8 = $t863;
__storeI64($l7 + 10072, $l8);
$t864 = __loadI64($l7 + 2224);
$l15 = $t864;
__storeI64($l7 + 10064, $l15);
$t865 = __loadI32($l7 + 2220);
__storeI32($l7 + 10060, $t865);
$t866 = __loadI32($l7 + 2216);
$l9 = $t866;
__storeI32($l7 + 10056, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = __add64((($l10) ? ((__shru64($l8, 56)) & 31) : $l15), -5);
$t867 = __ltu64(4, $l15);
if ($t867) { break 2; }
do {
do {
$t868 = ($l15 & 0xFFFFFFFF);
if ($t868 === 0) { break 1; } elseif ($t868 === 1) { break 4; } elseif ($t868 === 2) { break 4; } elseif ($t868 === 3) { break 4; } elseif ($t868 === 4) { break 2; } else { break 1; }
} while (false);
$t869 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1057805, 5);
$l2 = (int)(($t869 !== 0));
break 3;
} while (false);
$t870 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9);
$t871 = $t870;
if ($t871) { break 2; }
$t872 = ($l8 < 1);
if ($t872) { break 3; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 3;
} while (false);
F347::run($l12, $l63, $l16);
$t873 = __loadI32($l7 + 10112);
$l4 = $t873;
$t874 = __loadI64($l7 + 10120);
$l8 = $t874;
F641::run(($l7 + 2192) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $l4, $l8);
$t875 = __loadI64($l7 + 2208);
$l8 = $t875;
__storeI64($l7 + 10016, $l8);
$t876 = __loadI64($l7 + 2200);
$l11 = $t876;
__storeI64($l7 + 10008, $l11);
$t877 = __loadI64($l7 + 2192);
__storeI64($l7 + 10000, $t877);
do {
$t878 = __loadI64($l7 + 10128);
$t879 = ($t878 === 0);
if ($t879) { break 1; }
F85::run($l4);
} while (false);
do {
do {
$t880 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11) === 0))) === 0);
if ($t880) { break 1; }
do {
$t881 = ($l8 < 1);
if ($t881) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9960, 0);
__storeI64($l7 + 9952, 0);
__storeI64($l7 + 9944, 0);
break 2;
} while (false);
F1025::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
$t882 = ($l8 <= 0);
if ($t882) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
do {
$t883 = __loadI64($l0 + 2256);
$t884 = ($t883 === 0);
if ($t884) { break 1; }
$t885 = __loadI6432U($l4);
F85::run($t885);
} while (false);
$t886 = __loadI64($l7 + 9960);
__storeI64($l4 + 16, $t886);
$t887 = __loadI64($l7 + 9952);
__storeI64($l4 + 8, $t887);
$t888 = __loadI64($l7 + 9944);
__storeI64($l4, $t888);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
$t889 = __loadI64($l0 + 2232);
$t890 = ($t889 === 0);
if ($t890) { break 1; }
$t891 = __loadI6432U($l4);
F85::run($t891);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
F1025::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
do {
$t892 = __loadI64($l7 + 9240);
$t893 = ($t892 < 1);
if ($t893) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
$t894 = __loadI64($l0 + 2088);
$t895 = ($t894 === 0);
if ($t895) { break 1; }
$t896 = __loadI6432U($l4);
F85::run($t896);
} while (false);
$t897 = __loadI64($l7 + 9904);
__storeI64($l4 + 16, $t897);
$t898 = __loadI64($l7 + 9896);
__storeI64($l4 + 8, $t898);
$t899 = __loadI64($l7 + 9888);
__storeI64($l4, $t899);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
$t900 = __loadI64($l0 + 2064);
$t901 = ($t900 === 0);
if ($t901) { break 1; }
$t902 = __loadI6432U($l4);
F85::run($t902);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 81;
} while (false);
do {
$t903 = ($l8 < 1);
if ($t903) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t904 = ($l2 === 0);
if ($t904) { break 1; }
do {
$t905 = __loadI64($l7 + 10120);
$t906 = ($t905 === 0);
if ($t906) { break 1; }
F99::run(($l7 + 10112) & 0xFFFFFFFF, 32);
} while (false);
$t907 = __loadI32($l4);
$t908 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t908;
$l2 = (int)(($l8 < -6917529027641081856));
$t909 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
F98::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t907, ($l2) ? ((__shru64($l8, 56)) & 31) : $t909);
} while (false);
$l11 = __add64($l11, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t910 = ($l11 < 1);
if ($t910) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
do {
$t911 = __loadI64($l7 + 10296);
$t912 = ($t911 < 1);
if ($t912) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$t913 = __loadI64($l7 + 9240);
$t914 = ($t913 < 1);
if ($t914) { break 32; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
break 32;
} while (false);
$t915 = F1023::run($l0, $l3, $l6);
$l9 = $t915;
break 281;
} while (false);
do {
$l8 = __add64($l11, -4);
$t916 = !__ltu64(2, $l8);
if ($t916) { break 1; }
$l8 = __add64($l11, -16);
$t917 = __ltu64(3, $l8);
if ($t917) { break 126; }
$t918 = ($l8 & 0xFFFFFFFF);
if ($t918 === 0) { break 124; } elseif ($t918 === 1) { break 126; } elseif ($t918 === 2) { break 126; } elseif ($t918 === 3) { break 122; } else { break 124; }
} while (false);
$t919 = ($l8 & 0xFFFFFFFF);
if ($t919 === 0) { break 119; } elseif ($t919 === 1) { break 125; } elseif ($t919 === 2) { break 120; } else { break 119; }
} while (false);
F1017::run(($l7 + 4128) & 0xFFFFFFFF, $l3);
$t920 = __loadI64($l7 + 4144);
__storeI64($l7 + 4120, $t920);
$t921 = __loadI64($l7 + 4136);
__storeI64($l7 + 4112, $t921);
$t922 = __loadI64($l7 + 4128);
__storeI64($l7 + 4104, $t922);
$t923 = __loadI328U($l7 + 4152);
$l4 = $t923;
$t924 = __loadI32($l0 + 2144);
$t925 = __loadI64($l0 + 2152);
$t926 = __loadI64($l0 + 2160);
F818::run($t924, $t925, $t926);
__storeI328($l0 + 3086, $l4);
$t927 = __loadI64($l7 + 4120);
__storeI64($l0 + 2160, $t927);
$t928 = __loadI64($l7 + 4112);
__storeI64($l0 + 2152, $t928);
$t929 = __loadI64($l7 + 4104);
__storeI64($l0 + 2144, $t929);
break 278;
} while (false);
$t930 = F63::run(1218768, $l4);
$t931 = $t930;
if ($t931 === 0) { break 128; } elseif ($t931 === 1) { break 127; } else { break 278; }
} while (false);
__storeI64($l7 + 5256, 0);
__storeI64($l7 + 5264, 0);
__storeI64($l7 + 5272, 0);
F879::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
$t932 = __loadI64($l7 + 8400);
$l15 = $t932;
$t933 = __loadI64($l7 + 8392);
$l16 = $t933;
$l8 = $l16;
$t934 = __loadI32($l7 + 8384);
$l2 = $t934;
$l4 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t935 = ($l8 === 0);
if ($t935) { break 2; }
F1026::run(($l7 + 2080) & 0xFFFFFFFF, $l4, $l6);
do {
$t936 = __loadI64($l7 + 2080);
$t937 = ($t936 !== 1);
if ($t937) { break 1; }
$t938 = __loadI64($l7 + 2088);
$l11 = $t938;
$t939 = F74::run(($l7 + 5256) & 0xFFFFFFFF, 8, 1499350083);
__storeI64($t939, $l11);
} while (false);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l2, $l16, $l15);
$t940 = __loadI64($l7 + 5272);
$l8 = $t940;
$t941 = __loadI32($l7 + 5256);
$l4 = $t941;
$t942 = __loadI64($l7 + 5264);
$l11 = $t942;
$t943 = __ltu64(1, $l11);
if ($t943) { break 129; }
$t944 = ($l11 & 0xFFFFFFFF);
if ($t944 === 0) { break 128; } elseif ($t944 === 1) { break 130; } else { break 128; }
} while (false);
$t945 = F63::run(1219680, $l4);
$t946 = $t945;
if ($t946 === 0) { break 131; } elseif ($t946 === 1) { break 130; } else { break 276; }
} while (false);
__storeI64($l7 + 8384, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8400, 0);
__storeI64($l7 + 5256, 0);
__storeI64($l7 + 5264, 0);
__storeI64($l7 + 5272, 0);
__storeI64($l7 + 5280, 0);
F65::run(($l7 + 2008) & 0xFFFFFFFF, $l3);
$t947 = __loadI64($l7 + 2024);
$l11 = $t947;
__storeI64($l7 + 8840, $l11);
$t948 = __loadI64($l7 + 2016);
$l16 = $t948;
__storeI64($l7 + 8832, $l16);
$t949 = __loadI64($l7 + 2008);
__storeI64($l7 + 8824, $t949);
F829::run(($l7 + 1984) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$t950 = __loadI64($l7 + 2000);
$l8 = $t950;
__storeI64($l7 + 10072, $l8);
$t951 = __loadI64($l7 + 1992);
$l15 = $t951;
__storeI64($l7 + 10064, $l15);
$t952 = __loadI32($l7 + 1988);
__storeI32($l7 + 10060, $t952);
$t953 = __loadI32($l7 + 1984);
$l2 = $t953;
__storeI32($l7 + 10056, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t954 = ((($l9) ? ((__shru64($l8, 56)) & 31) : $l15) !== 4);
if ($t954) { break 1; }
$t955 = __loadI32((($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t955 === 1701736302));
} while (false);
do {
$t956 = ($l8 < 1);
if ($t956) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t957 = $l4;
if ($t957) { break 1; }
$t958 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l16) !== 0);
if ($t958) { break 2; }
} while (false);
do {
$t959 = ($l11 < 1);
if ($t959) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10016, 0);
__storeI64($l7 + 10008, 0);
__storeI64($l7 + 10000, 0);
break 2;
} while (false);
F970::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, 44);
do {
$t960 = ($l11 < 1);
if ($t960) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t961 = __loadI32($l7 + 9224);
$l4 = $t961;
$t962 = __loadI64($l7 + 9232);
$l70 = $t962;
$l11 = $l70;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t963 = ($l11 === 0);
if ($t963) { break 2; }
F65::run(($l7 + 1960) & 0xFFFFFFFF, $l4);
$t964 = __loadI64($l7 + 1976);
$l8 = $t964;
__storeI64($l7 + 10296, $l8);
$t965 = __loadI64($l7 + 1968);
$l15 = $t965;
__storeI64($l7 + 10288, $l15);
$t966 = __loadI64($l7 + 1960);
__storeI64($l7 + 10280, $t966);
do {
do {
$t967 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l15) === 0))) === 0);
if ($t967) { break 1; }
$t968 = ($l8 < 1);
if ($t968) { break 2; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 2;
} while (false);
F1027::run(($l7 + 1944) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, 1243952);
do {
do {
do {
$t969 = __loadI64($l7 + 1944);
$t970 = ($t969 !== 0);
if ($t970) { break 1; }
$t971 = __loadI64($l7 + 1952);
$l15 = $t971;
F67::run(($l7 + 1920) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, 0, $l15);
$t972 = __loadI64($l7 + 1936);
__storeI64($l7 + 10184, $t972);
$t973 = __loadI64($l7 + 1928);
__storeI64($l7 + 10176, $t973);
$t974 = __loadI64($l7 + 1920);
__storeI64($l7 + 10168, $t974);
F65::run(($l7 + 1896) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
$t975 = __loadI64($l7 + 1912);
$l8 = $t975;
__storeI64($l7 + 10808, $l8);
$t976 = __loadI64($l7 + 1904);
$l16 = $t976;
__storeI64($l7 + 10800, $l16);
$t977 = __loadI64($l7 + 1896);
__storeI64($l7 + 10792, $t977);
do {
$t978 = __loadI64($l7 + 10184);
$t979 = ($t978 < 1);
if ($t979) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
$l15 = __add64($l15, 1);
$t980 = ($l15 === 0);
if ($t980) { break 8; }
$t981 = __loadI64($l7 + 10296);
$l63 = $t981;
$t982 = __loadI64($l7 + 10288);
F67::run(($l7 + 1872) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l15, (($l63 < -6917529027641081856)) ? ((__shru64($l63, 56)) & 31) : $t982);
$t983 = __loadI64($l7 + 1888);
$l15 = $t983;
$t984 = __loadI64($l7 + 1880);
$l63 = $t984;
$t985 = __loadI32($l7 + 1876);
$l2 = $t985;
$t986 = __loadI32($l7 + 1872);
$l9 = $t986;
do {
$t987 = __loadI64($l7 + 10296);
$t988 = ($t987 < 1);
if ($t988) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10128, $l15);
__storeI64($l7 + 10120, $l63);
__storeI32($l7 + 10116, $l2);
__storeI32($l7 + 10112, $l9);
F65::run(($l7 + 1848) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
$t989 = __loadI64($l7 + 1864);
$l15 = $t989;
$t990 = __loadI64($l7 + 1856);
$l63 = $t990;
$t991 = __loadI32($l7 + 1852);
$l2 = $t991;
$t992 = __loadI32($l7 + 1848);
$l9 = $t992;
do {
$t993 = __loadI64($l7 + 10128);
$t994 = ($t993 < 1);
if ($t994) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10240, $l15);
__storeI64($l7 + 10232, $l63);
__storeI32($l7 + 10228, $l2);
__storeI32($l7 + 10224, $l9);
F1017::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
do {
$t995 = __loadI64($l7 + 10240);
$t996 = ($t995 < 1);
if ($t996) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
$t997 = __loadI32($l7 + 5260);
$l10 = $t997;
$t998 = __loadI32($l7 + 5256);
$l9 = $t998;
__storeI64($l7 + 5256, 0);
$t999 = __loadI64($l7 + 5264);
$l15 = $t999;
__storeI64($l7 + 5264, 0);
$t1000 = __loadI64($l7 + 5272);
$l63 = $t1000;
__storeI64($l7 + 5272, 0);
$t1001 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l16) === 0);
if ($t1001) { break 2; }
$t1002 = __loadI328U($l7 + 5280);
$t1003 = ($t1002 === 0);
if ($t1003) { break 3; }
$t1004 = F74::run(($l7 + 8384) & 0xFFFFFFFF, 48, 4168146017);
$l2 = $t1004;
__storeI64($l2 + 40, $l63);
__storeI64($l2 + 32, $l15);
__storeI32($l2 + 28, $l10);
__storeI32($l2 + 24, $l9);
$t1005 = __loadI64($l7 + 10808);
__storeI64($l2 + 16, $t1005);
$t1006 = __loadI64($l7 + 10800);
__storeI64($l2 + 8, $t1006);
$t1007 = __loadI64($l7 + 10792);
__storeI64($l2, $t1007);
break 4;
} while (false);
$t1008 = __loadI64($l7 + 10296);
$t1009 = ($t1008 < 1);
if ($t1009) { break 3; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 3;
} while (false);
F818::run($l9, $l15, $l63);
$t1010 = ($l8 < 1);
if ($t1010) { break 2; }
F64::run(($l7 + 10792) & 0xFFFFFFFF);
break 2;
} while (false);
F818::run($l9, $l15, $l63);
$t1011 = ($l8 < 1);
if ($t1011) { break 1; }
F64::run(($l7 + 10792) & 0xFFFFFFFF);
} while (false);
$l11 = __add64($l11, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1012 = __loadI32($l7 + 9224);
$t1013 = __loadI64($l7 + 9240);
F347::run($t1012, $l70, $t1013);
$t1014 = __loadI64($l7 + 8400);
__storeI64($l7 + 10016, $t1014);
$t1015 = __loadI64($l7 + 8392);
__storeI64($l7 + 10008, $t1015);
$t1016 = __loadI64($l7 + 8384);
__storeI64($l7 + 10000, $t1016);
} while (false);
$t1017 = __loadI32($l0 + 2360);
$t1018 = __loadI64($l0 + 2368);
$t1019 = __loadI64($l0 + 2376);
F1028::run($t1017, $t1018, $t1019);
$t1020 = __loadI64($l7 + 10016);
__storeI64($l0 + 2376, $t1020);
$t1021 = __loadI64($l7 + 10008);
__storeI64($l0 + 2368, $t1021);
$t1022 = __loadI64($l7 + 10000);
__storeI64($l0 + 2360, $t1022);
$l9 = 1;
break 276;
} while (false);
F45::run(2084073008, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1023 = F63::run(1219176, $l4);
$t1024 = $t1023;
if ($t1024 === 0) { break 135; } elseif ($t1024 === 1) { break 134; } else { break 274; }
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 72);
__fill($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, 0, 72);
F65::run(($l7 + 1800) & 0xFFFFFFFF, $l3);
$t1025 = __loadI64($l7 + 1816);
__storeI64($l7 + 10296, $t1025);
$t1026 = __loadI64($l7 + 1808);
__storeI64($l7 + 10288, $t1026);
$t1027 = __loadI64($l7 + 1800);
__storeI64($l7 + 10280, $t1027);
F829::run(($l7 + 1776) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$t1028 = __loadI64($l7 + 1792);
$l8 = $t1028;
__storeI64($l7 + 10240, $l8);
$t1029 = __loadI64($l7 + 1784);
$l11 = $t1029;
__storeI64($l7 + 10232, $l11);
$t1030 = __loadI32($l7 + 1780);
__storeI32($l7 + 10228, $t1030);
$t1031 = __loadI32($l7 + 1776);
$l4 = $t1031;
__storeI32($l7 + 10224, $l4);
do {
do {
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$l11 = ($l2) ? ((__shru64($l8, 56)) & 31) : $l11;
$t1032 = ($l11 !== 4);
if ($t1032) { break 1; }
$t1033 = __loadI32((($l2) ? (($l7 + 10224) & 0xFFFFFFFF) : $l4));
$t1034 = ($t1033 !== 1701736302);
if ($t1034) { break 1; }
$t1035 = ($l8 < 1);
if ($t1035) { break 2; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t1036 = ($l8 < 1);
if ($t1036) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
$t1037 = ($l11 !== 0);
if ($t1037) { break 2; }
} while (false);
$l6 = 0;
$t1038 = __loadI64($l7 + 10296);
$t1039 = ($t1038 < 1);
if ($t1039) { break 2; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 2;
} while (false);
F879::run(($l7 + 10168) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
do {
$t1040 = __loadI64($l7 + 10296);
$t1041 = ($t1040 < 1);
if ($t1041) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l48 = ($l7 + 10777) & 0xFFFFFFFF;
$l46 = ($l7 + 10754) & 0xFFFFFFFF;
$l43 = ($l7 + 10729) & 0xFFFFFFFF;
$l18 = ($l7 + 10722) & 0xFFFFFFFF;
$l42 = ($l7 + 10697) & 0xFFFFFFFF;
__storeI64($l7 + 10116, 0);
__storeI32($l7 + 10112, 1097374);
__storeI64($l7 + 10124, 0);
$l9 = 0;
__storeI32($l7 + 10132, 0);
$t1042 = __loadI64($l7 + 10184);
$l63 = $t1042;
$t1043 = __loadI64($l7 + 10176);
$l15 = $t1043;
$t1044 = __loadI32($l7 + 10168);
$l10 = $t1044;
$l8 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1045 = ($l15 === $l8);
if ($t1045) { break 2; }
F829::run(($l7 + 1752) & 0xFFFFFFFF, $l4);
$t1046 = __loadI64($l7 + 1768);
$l11 = $t1046;
__storeI64($l7 + 10072, $l11);
$t1047 = __loadI64($l7 + 1760);
__storeI64($l7 + 10064, $t1047);
$t1048 = __loadI64($l7 + 1752);
__storeI64($l7 + 10056, $t1048);
$t1049 = F63::run(1219920, ($l7 + 10056) & 0xFFFFFFFF);
$l2 = $t1049;
do {
$t1050 = ($l11 < 1);
if ($t1050) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t1051 = ($l2 < 7);
if ($t1051) { break 3; }
do {
$t1052 = __loadI64($l7 + 10128);
$l11 = $t1052;
$t1053 = __loadI64($l7 + 10120);
$t1054 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t1053) !== 0);
if ($t1054) { break 1; }
$t1055 = __loadI64($l4 + 16);
$l16 = $t1055;
__storeI64($l7 + 9456, $l16);
$t1056 = __loadI64($l4 + 8);
__storeI64($l7 + 9448, $t1056);
$t1057 = __loadI64($l4);
__storeI64($l7 + 9440, $t1057);
do {
do {
$t1058 = ($l16 > 0);
if ($t1058) { break 1; }
$t1059 = ($l16 !== -5764607523034234880);
if ($t1059) { break 2; }
} while (false);
F73::run(($l7 + 9440) & 0xFFFFFFFF);
$t1060 = __loadI64($l7 + 10128);
$l11 = $t1060;
} while (false);
do {
$t1061 = ($l11 < 1);
if ($t1061) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
$t1062 = __loadI64($l7 + 9456);
__storeI64($l7 + 10128, $t1062);
$t1063 = __loadI64($l7 + 9448);
__storeI64($l7 + 10120, $t1063);
$t1064 = __loadI64($l7 + 9440);
__storeI64($l7 + 10112, $t1064);
} while (false);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l10, $l15, $l63);
do {
$t1065 = __loadI64($l7 + 10128);
$l8 = $t1065;
$t1066 = __loadI64($l7 + 10120);
$t1067 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1066) === 0);
if ($t1067) { break 1; }
F65::run(($l7 + 1728) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
$t1068 = __loadI64($l7 + 1744);
$l8 = $t1068;
$t1069 = __loadI64($l7 + 1736);
$l11 = $t1069;
$t1070 = __loadI32($l7 + 1732);
$l4 = $t1070;
$t1071 = __loadI32($l7 + 1728);
$l2 = $t1071;
do {
$t1072 = __loadI64($l7 + 10128);
$t1073 = ($t1072 < 1);
if ($t1073) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10016, $l8);
__storeI64($l7 + 10008, $l11);
__storeI32($l7 + 10004, $l4);
__storeI32($l7 + 10000, $l2);
F829::run(($l7 + 1704) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
$t1074 = __loadI64($l7 + 1720);
$l8 = $t1074;
__storeI64($l7 + 9960, $l8);
$t1075 = __loadI64($l7 + 1712);
__storeI64($l7 + 9952, $t1075);
$t1076 = __loadI64($l7 + 1704);
__storeI64($l7 + 9944, $t1076);
do {
$t1077 = F830::run(($l7 + 9944) & 0xFFFFFFFF, 1244048);
$t1078 = $t1077 & 1;
if ($t1078) { break 1; }
do {
$t1079 = ($l8 < 1);
if ($t1079) { break 1; }
F64::run(($l7 + 9944) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$t1080 = __loadI64($l7 + 10016);
$t1081 = ($t1080 < 1);
if ($t1081) { break 5; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
break 5;
} while (false);
F1027::run(($l7 + 1688) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 1235704);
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
$t1082 = __loadI64($l7 + 1688);
$t1083 = ($t1082 !== 0);
if ($t1083) { break 1; }
$t1084 = __loadI64($l7 + 1696);
$l8 = $t1084;
F67::run(($l7 + 1664) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 0, $l8);
$t1085 = __loadI64($l7 + 1680);
$l11 = $t1085;
__storeI64($l7 + 9904, $l11);
$t1086 = __loadI64($l7 + 1672);
__storeI64($l7 + 9896, $t1086);
$t1087 = __loadI64($l7 + 1664);
__storeI64($l7 + 9888, $t1087);
do {
$t1088 = __loadI64($l7 + 9960);
$t1089 = ($t1088 < 1);
if ($t1089) { break 1; }
F64::run(($l7 + 9944) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, 1);
$t1090 = ($l8 === 0);
if ($t1090) { break 7; }
$t1091 = __loadI64($l7 + 10016);
$l15 = $t1091;
$t1092 = __loadI64($l7 + 10008);
$l15 = (($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t1092;
$l16 = __add64($l15, -1);
$t1093 = __ltu64($l15, $l16);
if ($t1093) { break 6; }
F67::run(($l7 + 1640) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l8, $l16);
$t1094 = __loadI64($l7 + 1656);
__storeI64($l7 + 9568, $t1094);
$t1095 = __loadI64($l7 + 1648);
__storeI64($l7 + 9560, $t1095);
$t1096 = __loadI64($l7 + 1640);
__storeI64($l7 + 9552, $t1096);
do {
$t1097 = __loadI64($l7 + 10016);
$t1098 = ($t1097 < 1);
if ($t1098) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 1616) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
$t1099 = __loadI64($l7 + 1632);
$l8 = $t1099;
$t1100 = __loadI64($l7 + 1624);
$l15 = $t1100;
$t1101 = __loadI32($l7 + 1620);
$l4 = $t1101;
$t1102 = __loadI32($l7 + 1616);
$l2 = $t1102;
do {
$t1103 = __loadI64($l7 + 9568);
$t1104 = ($t1103 < 1);
if ($t1104) { break 1; }
F64::run(($l7 + 9552) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9848, $l8);
__storeI64($l7 + 9840, $l15);
__storeI32($l7 + 9836, $l4);
__storeI32($l7 + 9832, $l2);
$t1105 = F63::run(1219992, ($l7 + 9888) & 0xFFFFFFFF);
$l4 = $t1105;
do {
$t1106 = ($l11 < 1);
if ($t1106) { break 1; }
F64::run(($l7 + 9888) & 0xFFFFFFFF);
} while (false);
$t1107 = $l4;
if ($t1107 === 0) { break 2; } elseif ($t1107 === 1) { break 3; } elseif ($t1107 === 2) { break 4; } elseif ($t1107 === 3) { break 5; } elseif ($t1107 === 4) { break 9; } else { break 8; }
} while (false);
do {
$t1108 = __loadI64($l7 + 9960);
$t1109 = ($t1108 < 1);
if ($t1109) { break 1; }
F64::run(($l7 + 9944) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$t1110 = __loadI64($l7 + 10016);
$t1111 = ($t1110 < 1);
if ($t1111) { break 18; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
break 18;
} while (false);
F829::run(($l7 + 1448) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
$t1112 = __loadI64($l7 + 1464);
$l11 = $t1112;
__storeI64($l7 + 9240, $l11);
$t1113 = __loadI64($l7 + 1456);
__storeI64($l7 + 9232, $t1113);
$t1114 = __loadI64($l7 + 1448);
__storeI64($l7 + 9224, $t1114);
F1027::run(($l7 + 1432) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, 1220040);
$t1115 = __loadI64($l7 + 1432);
$t1116 = ($t1115 === 0);
if ($t1116) { break 12; }
do {
$t1117 = ($l11 < 1);
if ($t1117) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1118 = __loadI64($l7 + 9848);
$l8 = $t1118;
$t1119 = __loadI64($l7 + 9840);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1119;
break 13;
} while (false);
F1029::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
do {
$t1120 = __loadI64($l7 + 9848);
$t1121 = ($t1120 < 1);
if ($t1121) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
$t1122 = __loadI64($l7 + 5272);
__storeI64($l7 + 9240, $t1122);
$t1123 = __loadI64($l7 + 5264);
__storeI64($l7 + 9232, $t1123);
$t1124 = __loadI64($l7 + 5256);
__storeI64($l7 + 9224, $t1124);
F1030::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
do {
$t1125 = __loadI64($l7 + 9240);
$t1126 = ($t1125 < 1);
if ($t1126) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
do {
$t1127 = __loadI328U($l7 + 8824);
$t1128 = $t1127;
if ($t1128) { break 1; }
$l42 = 1;
break 2;
} while (false);
$t1129 = __loadI64($l7 + 8833);
__storeI64($l7 + 10672, $t1129);
$t1130 = __loadI64($l7 + 8840);
__storeI64($l7 + 10679, $t1130);
$t1131 = __loadI32($l7 + 8858);
__storeI32($l7 + 10664, $t1131);
$t1132 = __loadI3216U($l7 + 8862);
__storeI3216($l7 + 10668, $t1132);
$t1133 = __loadI328U($l7 + 8857);
$l18 = $t1133;
$t1134 = __loadI328U($l7 + 8856);
$l10 = $t1134;
$t1135 = __loadI64($l7 + 8848);
$l8 = $t1135;
$t1136 = __loadI328U($l7 + 8832);
$l42 = $t1136;
} while (false);
$t1137 = __loadI64($l7 + 5281);
__storeI64($l7 + 10648, $t1137);
$t1138 = __loadI64($l7 + 5288);
__storeI64($l7 + 10655, $t1138);
$t1139 = __loadI32($l7 + 5306);
__storeI32($l7 + 10640, $t1139);
$t1140 = __loadI3216U($l7 + 5310);
__storeI3216($l7 + 10644, $t1140);
$l6 = 3;
$t1141 = __loadI64($l7 + 5320);
$l11 = $t1141;
$t1142 = __loadI64($l7 + 5312);
$l15 = $t1142;
$t1143 = __loadI328U($l7 + 5305);
$l68 = $t1143;
$t1144 = __loadI328U($l7 + 5304);
$l47 = $t1144;
$t1145 = __loadI64($l7 + 5296);
$l16 = $t1145;
$t1146 = __loadI328U($l7 + 5280);
$l4 = $t1146;
$l66 = $l9;
break 17;
} while (false);
F1029::run(($l7 + 8384) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
do {
$t1147 = __loadI64($l7 + 9848);
$t1148 = ($t1147 < 1);
if ($t1148) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
$t1149 = __loadI64($l7 + 8400);
__storeI64($l7 + 9240, $t1149);
$t1150 = __loadI64($l7 + 8392);
__storeI64($l7 + 9232, $t1150);
$t1151 = __loadI64($l7 + 8384);
__storeI64($l7 + 9224, $t1151);
F879::run(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
do {
$t1152 = __loadI64($l7 + 9240);
$t1153 = ($t1152 < 1);
if ($t1153) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$l4 = 1;
$t1154 = __loadI64($l7 + 9792);
$l15 = $t1154;
$t1155 = __loadI32($l7 + 9776);
$l2 = $t1155;
do {
$t1156 = __loadI64($l7 + 9784);
$l11 = $t1156;
$l12 = (int)(($l11 === 0));
$t1157 = ($l12 === 0);
if ($t1157) { break 1; }
$l42 = 1;
break 9;
} while (false);
F1030::run(($l7 + 8824) & 0xFFFFFFFF, $l2, $l6);
do {
do {
$t1158 = __loadI328U($l7 + 8824);
$t1159 = $t1158;
if ($t1159) { break 1; }
$l42 = 1;
break 2;
} while (false);
$t1160 = __loadI64($l7 + 8833);
__storeI64($l7 + 10672, $t1160);
$t1161 = __loadI64($l7 + 8840);
__storeI64($l7 + 10679, $t1161);
$t1162 = __loadI32($l7 + 8858);
__storeI32($l7 + 10664, $t1162);
$t1163 = __loadI3216U($l7 + 8862);
__storeI3216($l7 + 10668, $t1163);
$t1164 = __loadI328U($l7 + 8857);
$l18 = $t1164;
$t1165 = __loadI328U($l7 + 8856);
$l10 = $t1165;
$t1166 = __loadI64($l7 + 8848);
$l8 = $t1166;
$t1167 = __loadI328U($l7 + 8832);
$l42 = $t1167;
} while (false);
$t1168 = ($l11 === 1);
if ($t1168) { break 8; }
F1030::run(($l7 + 8824) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l6);
F347::run($l2, $l11, $l15);
do {
$t1169 = __loadI328U($l7 + 8824);
$t1170 = $t1169;
if ($t1170) { break 1; }
$l4 = 1;
break 10;
} while (false);
$t1171 = __loadI64($l7 + 8833);
__storeI64($l7 + 10648, $t1171);
$t1172 = __loadI64($l7 + 8840);
__storeI64($l7 + 10655, $t1172);
$t1173 = __loadI32($l7 + 8858);
__storeI32($l7 + 10640, $t1173);
$t1174 = __loadI3216U($l7 + 8862);
__storeI3216($l7 + 10644, $t1174);
$t1175 = __loadI328U($l7 + 8832);
$l4 = $t1175;
$t1176 = __loadI64($l7 + 8848);
$l16 = $t1176;
$t1177 = __loadI328U($l7 + 8856);
$l47 = $t1177;
$t1178 = __loadI328U($l7 + 8857);
$l68 = $t1178;
break 9;
} while (false);
F970::run(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
do {
$t1179 = __loadI64($l7 + 9848);
$t1180 = ($t1179 < 1);
if ($t1180) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
$t1181 = __loadI32($l7 + 9776);
$l14 = $t1181;
do {
do {
$t1182 = __loadI64($l7 + 9784);
$l16 = $t1182;
$t1183 = (((int)(($l16 === 0))) === 0);
if ($t1183) { break 1; }
$l10 = 0;
$l11 = 0;
break 2;
} while (false);
F65::run(($l7 + 1496) & 0xFFFFFFFF, $l14);
$t1184 = __loadI64($l7 + 1512);
$l11 = $t1184;
__storeI64($l7 + 9512, $l11);
$t1185 = __loadI64($l7 + 1504);
__storeI64($l7 + 9504, $t1185);
$t1186 = __loadI64($l7 + 1496);
__storeI64($l7 + 9496, $t1186);
F829::run(($l7 + 1472) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
$t1187 = __loadI64($l7 + 1488);
$l8 = $t1187;
$t1188 = __loadI64($l7 + 1480);
$l15 = $t1188;
$t1189 = __loadI32($l7 + 1476);
$l2 = $t1189;
$t1190 = __loadI32($l7 + 1472);
$l4 = $t1190;
do {
$t1191 = ($l11 < 1);
if ($t1191) { break 1; }
F64::run(($l7 + 9496) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 9724, $l2);
__storeI32($l7 + 9720, $l4);
__storeI64($l7 + 9736, $l8);
__storeI64($l7 + 9728, $l15);
$l11 = 0;
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t1192 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $l15) !== 7);
if ($t1192) { break 1; }
$l4 = ($l2) ? (($l7 + 9720) & 0xFFFFFFFF) : $l4;
$t1193 = F21::run($l4, 1059842, 7);
$t1194 = ($t1193 === 0);
if ($t1194) { break 2; }
$t1195 = F21::run($l4, 1054308, 7);
$l11 = ((int)(($t1195 === 0)));
} while (false);
$l10 = 0;
$t1196 = ($l8 >= 1);
if ($t1196) { break 2; }
break 3;
} while (false);
$l11 = 1;
$l10 = 1;
$t1197 = ($l8 < 1);
if ($t1197) { break 2; }
} while (false);
F64::run(($l7 + 9720) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9680, 0);
__storeI64($l7 + 9672, 0);
__storeI64($l7 + 9664, 0);
$l8 = __sub64($l16, $l11);
$l8 = (__ltu64($l16, $l8)) ? 0 : $l8;
$l4 = ($l14 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l7 + 9232) & 0xFFFFFFFF;
$l1 = ((($l7 + 8824) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t1198 = ($l8 === 0);
if ($t1198) { break 1; }
F879::run(($l7 + 9384) & 0xFFFFFFFF, $l4);
$t1199 = __loadI64($l7 + 9400);
$l11 = $t1199;
$t1200 = __loadI32($l7 + 9384);
$l2 = $t1200;
$t1201 = __loadI64($l7 + 9392);
$l15 = $t1201;
$t1202 = !__ltu64(1, $l15);
if ($t1202) { break 2; }
$t1203 = __loadF64($l6);
$l20 = $t1203;
$t1204 = __loadF64($l6 + 8);
$l19 = $t1204;
$t1205 = __loadF64($l6 + 16);
$l21 = $t1205;
$t1206 = __loadF64($l6 + 24);
$l74 = $t1206;
F1031::run(($l7 + 9224) & 0xFFFFFFFF, $l2, $l20, $l19, $l21, $l74);
$t1207 = __loadI328U($l7 + 9224);
$t1208 = ($t1207 !== 1);
if ($t1208) { break 2; }
$t1209 = __loadI64($l12 + 16);
__storeI64($l7 + 9624, $t1209);
$t1210 = __loadI64($l12 + 8);
__storeI64($l7 + 9616, $t1210);
$t1211 = __loadI64($l12);
__storeI64($l7 + 9608, $t1211);
F1031::run(($l7 + 9224) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l20, $l19, $l21, $l74);
F347::run($l2, $l15, $l11);
$t1212 = __loadI328U($l7 + 9224);
$t1213 = ($t1212 !== 1);
if ($t1213) { break 4; }
$t1214 = __loadI64($l12 + 16);
__storeI64($l1 + 16, $t1214);
$t1215 = __loadI64($l12 + 8);
__storeI64($l1 + 8, $t1215);
$t1216 = __loadI64($l12);
__storeI64($l1, $t1216);
$t1217 = __loadI64($l7 + 9608);
__storeI64($l7 + 8824, $t1217);
$t1218 = __loadI64($l7 + 9616);
__storeI64($l7 + 8832, $t1218);
$t1219 = __loadI64($l7 + 9624);
__storeI64($l7 + 8840, $t1219);
$t1220 = F74::run(($l7 + 9664) & 0xFFFFFFFF, 48, 3310737105);
__copy($__bloodpdfEngineM, $t1220, ($l7 + 8824) & 0xFFFFFFFF, 48);
break 4;
} while (false);
$t1221 = __loadI64($l7 + 9792);
F347::run($l14, $l16, $t1221);
$t1222 = __loadI64($l7 + 9672);
$t1223 = __ltu64(2, $t1222);
if ($t1223) { break 2; }
$l6 = 0;
$t1224 = __loadI64($l7 + 9680);
$t1225 = ($t1224 === 0);
if ($t1225) { break 18; }
$t1226 = __loadI6432U($l7 + 9664);
F85::run($t1226);
break 18;
} while (false);
F347::run($l2, $l15, $l11);
break 2;
} while (false);
$t1227 = __loadI64($l7 + 9665);
__storeI64($l7 + 10672, $t1227);
$t1228 = __loadI64($l7 + 9672);
__storeI64($l7 + 10679, $t1228);
$l6 = 5;
$t1229 = __loadI64($l7 + 9680);
$l8 = $t1229;
$t1230 = __loadI328U($l7 + 9664);
$l42 = $t1230;
break 7;
} while (false);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1655368552, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1655368552, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
$t1231 = __loadI64($l7 + 9848);
$t1232 = ($t1231 < 1);
if ($t1232) { break 11; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
break 11;
} while (false);
F970::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
do {
$t1233 = __loadI64($l7 + 9848);
$t1234 = ($t1233 < 1);
if ($t1234) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9780, 0);
__storeI32($l7 + 9776, 1097374);
__storeI64($l7 + 9788, 0);
__storeI32($l7 + 9796, 0);
do {
do {
$t1235 = __loadI64($l7 + 9232);
$l11 = $t1235;
$t1236 = __ltu64($l11, 2);
if ($t1236) { break 1; }
$t1237 = __loadI32($l7 + 9224);
$l4 = $t1237;
F65::run(($l7 + 1568) & 0xFFFFFFFF, $l4);
$t1238 = __loadI64($l7 + 1584);
$l15 = $t1238;
__storeI64($l7 + 9736, $l15);
$t1239 = __loadI64($l7 + 1576);
__storeI64($l7 + 9728, $t1239);
$t1240 = __loadI64($l7 + 1568);
__storeI64($l7 + 9720, $t1240);
F829::run(($l7 + 1544) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$t1241 = __loadI64($l7 + 1560);
$l8 = $t1241;
__storeI64($l7 + 9680, $l8);
$t1242 = __loadI64($l7 + 1552);
$l16 = $t1242;
__storeI64($l7 + 9672, $l16);
$t1243 = __loadI32($l7 + 1548);
__storeI32($l7 + 9668, $t1243);
$t1244 = __loadI32($l7 + 1544);
$l2 = $t1244;
__storeI32($l7 + 9664, $l2);
do {
$t1245 = ($l15 < 1);
if ($t1245) { break 1; }
F64::run(($l7 + 9720) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
do {
$l12 = (int)(($l8 < -6917529027641081856));
$t1246 = ((($l12) ? ((__shru64($l8, 56)) & 31) : $l16) !== 7);
if ($t1246) { break 1; }
$t1247 = F21::run(($l12) ? (($l7 + 9664) & 0xFFFFFFFF) : $l2, 1059842, 7);
$l10 = (int)(($t1247 === 0));
} while (false);
do {
$t1248 = ($l8 < 1);
if ($t1248) { break 1; }
F64::run(($l7 + 9664) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 1520) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t1249 = __loadI64($l7 + 1520);
$l15 = $t1249;
$t1250 = __loadI64($l7 + 1528);
$l16 = $t1250;
$t1251 = __loadI64($l7 + 1536);
$l8 = $t1251;
$t1252 = __loadI64($l7 + 9240);
F347::run($l4, $l11, $t1252);
__storeI64($l7 + 9792, $l8);
__storeI64($l7 + 9784, $l16);
__storeI64($l7 + 9776, $l15);
break 2;
} while (false);
$t1253 = __loadI32($l7 + 9224);
$l4 = $t1253;
do {
do {
$t1254 = ($l11 === 1);
if ($t1254) { break 1; }
$l8 = 0;
$t1255 = __loadI64($l7 + 9240);
F347::run($l4, 0, $t1255);
break 2;
} while (false);
F65::run(($l7 + 1592) & 0xFFFFFFFF, $l4);
$t1256 = __loadI64($l7 + 1592);
$l11 = $t1256;
$t1257 = __loadI64($l7 + 1600);
$l15 = $t1257;
$t1258 = __loadI64($l7 + 1608);
$l8 = $t1258;
$t1259 = __loadI64($l7 + 9240);
F347::run($l4, 1, $t1259);
__storeI64($l7 + 9792, $l8);
__storeI64($l7 + 9784, $l15);
__storeI64($l7 + 9776, $l11);
} while (false);
$l10 = 0;
} while (false);
F1016::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
do {
$t1260 = ($l8 < 1);
if ($t1260) { break 1; }
F64::run(($l7 + 9776) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$t1261 = __loadI328U($l7 + 8824);
$t1262 = ($t1261 === 0);
if ($t1262) { break 10; }
$t1263 = __loadI64($l7 + 8848);
$l8 = $t1263;
$t1264 = __loadI64($l7 + 8840);
$t1265 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1264) === 0);
if ($t1265) { break 2; }
$t1266 = __loadI64($l7 + 8833);
__storeI64($l7 + 10672, $t1266);
$t1267 = __loadI64($l7 + 8840);
__storeI64($l7 + 10679, $t1267);
$l6 = 6;
$t1268 = __loadI328U($l7 + 8832);
$l42 = $t1268;
} while (false);
$l18 = $l9;
break 10;
} while (false);
$t1269 = ($l8 < 1);
if ($t1269) { break 8; }
F64::run(($l7 + 8832) & 0xFFFFFFFF);
break 8;
} while (false);
F347::run($l2, $l11, $l15);
do {
$t1270 = ($l12 === 0);
if ($t1270) { break 1; }
break 2;
} while (false);
$t1271 = __loadI64($l7 + 10679);
__storeI64($l7 + 10655, $t1271);
$t1272 = __loadI64($l7 + 10672);
__storeI64($l7 + 10648, $t1272);
$t1273 = __loadI32($l7 + 10664);
__storeI32($l7 + 10640, $t1273);
$t1274 = __loadI3216U($l7 + 10668);
__storeI3216($l7 + 10644, $t1274);
$l47 = $l10;
$l68 = $l18;
$l16 = $l8;
$l4 = $l42;
} while (false);
$t1275 = __loadI32($l7 + 8425);
__storeI32($l7 + 8824, $t1275);
$t1276 = __loadI32($l7 + 8428);
__storeI32($l7 + 8827, $t1276);
$t1277 = __loadI64($l7 + 8432);
__storeI64($l7 + 8831, $t1277);
$t1278 = __loadF64($l7 + 8448);
$l19 = $t1278;
$t1279 = __loadF64($l7 + 8440);
$l20 = $t1279;
$l6 = 4;
$t1280 = __loadI328U($l7 + 8424);
$l66 = $t1280;
$t1281 = __loadI64($l7 + 8416);
$l11 = $t1281;
$t1282 = __loadI64($l7 + 8408);
$l15 = $t1282;
break 7;
} while (false);
$t1283 = __loadI64($l7 + 1440);
$l8 = $t1283;
$t1284 = ($l11 < 1);
if ($t1284) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
F67::run(($l7 + 1408) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 0, $l8);
$t1285 = __loadI64($l7 + 1424);
$l11 = $t1285;
__storeI64($l7 + 9736, $l11);
$t1286 = __loadI64($l7 + 1416);
__storeI64($l7 + 9728, $t1286);
$t1287 = __loadI64($l7 + 1408);
__storeI64($l7 + 9720, $t1287);
F65::run(($l7 + 1384) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$t1288 = __loadI64($l7 + 1400);
$l15 = $t1288;
__storeI64($l7 + 9792, $l15);
$t1289 = __loadI64($l7 + 1392);
__storeI64($l7 + 9784, $t1289);
$t1290 = __loadI64($l7 + 1384);
__storeI64($l7 + 9776, $t1290);
do {
$t1291 = ($l11 < 1);
if ($t1291) { break 1; }
F64::run(($l7 + 9720) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t1292 = __loadI64($l7 + 9848);
$l11 = $t1292;
$t1293 = __loadI64($l7 + 9840);
$l16 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t1293;
$t1294 = !__ltu64($l8, $l16);
if ($t1294) { break 1; }
F67::run(($l7 + 1360) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, __add64($l8, 7), $l16);
$t1295 = __loadI64($l7 + 1376);
$l8 = $t1295;
__storeI64($l7 + 9680, $l8);
$t1296 = __loadI64($l7 + 1368);
__storeI64($l7 + 9672, $t1296);
$t1297 = __loadI64($l7 + 1360);
__storeI64($l7 + 9664, $t1297);
do {
$t1298 = __loadI64($l7 + 9848);
$t1299 = ($t1298 < 1);
if ($t1299) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 1336) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
$t1300 = __loadI64($l7 + 1352);
$l11 = $t1300;
__storeI64($l7 + 9624, $l11);
$t1301 = __loadI64($l7 + 1344);
__storeI64($l7 + 9616, $t1301);
$t1302 = __loadI64($l7 + 1336);
__storeI64($l7 + 9608, $t1302);
do {
$t1303 = ($l8 < 1);
if ($t1303) { break 1; }
F64::run(($l7 + 9664) & 0xFFFFFFFF);
} while (false);
F1032::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF, $l6);
do {
$t1304 = ($l11 < 1);
if ($t1304) { break 1; }
F64::run(($l7 + 9608) & 0xFFFFFFFF);
} while (false);
$t1305 = __loadI328U($l7 + 8824);
$t1306 = $t1305;
if ($t1306) { break 3; }
__storeI64($l7 + 9503, 0);
__storeI64($l7 + 9496, 0);
break 2;
} while (false);
do {
$t1307 = ($l11 < 1);
if ($t1307) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9503, 0);
__storeI64($l7 + 9496, 0);
} while (false);
$l20 = 0.0;
$l2 = 0;
$l75 = -1.0;
$l12 = 0;
$l1 = 0;
$l14 = 0;
$l3 = 0;
$l17 = 0;
$l5 = 0;
$l13 = 0;
$l19 = 0.0;
$l76 = -1.0;
$l77 = -1.0;
$l22 = -1.0;
$l44 = 0;
break 2;
} while (false);
$t1308 = __loadI64($l7 + 8849);
__storeI64($l7 + 9496, $t1308);
$t1309 = __loadI64($l7 + 8856);
__storeI64($l7 + 9503, $t1309);
$t1310 = __loadF64($l7 + 8840);
$l19 = $t1310;
$t1311 = __loadF64($l7 + 8832);
$l20 = $t1311;
$t1312 = __loadI3216U($l7 + 8894);
$l13 = $t1312;
$t1313 = __loadI3216U($l7 + 8892);
$l5 = $t1313;
$t1314 = __loadI3216U($l7 + 8890);
$l17 = $t1314;
$t1315 = __loadI3216U($l7 + 8888);
$l3 = $t1315;
$t1316 = __loadI3216U($l7 + 8886);
$l14 = $t1316;
$t1317 = __loadI3216U($l7 + 8884);
$l1 = $t1317;
$t1318 = __loadI3216U($l7 + 8882);
$l12 = $t1318;
$t1319 = __loadI3216U($l7 + 8880);
$l2 = $t1319;
$t1320 = __loadI328U($l7 + 8848);
$l44 = $t1320;
$t1321 = __loadF32($l7 + 8864);
$l22 = $t1321;
$t1322 = __loadF32($l7 + 8868);
$l77 = $t1322;
$t1323 = __loadF32($l7 + 8872);
$l76 = $t1323;
$t1324 = __loadF32($l7 + 8876);
$l75 = $t1324;
} while (false);
F1002::run(($l7 + 10688) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF, $l6);
do {
$t1325 = ($l15 < 1);
if ($t1325) { break 1; }
F64::run(($l7 + 9776) & 0xFFFFFFFF);
} while (false);
do {
$t1326 = __loadI328U($l7 + 10688);
$t1327 = ($t1326 === 1);
if ($t1327) { break 1; }
$l6 = 0;
break 5;
} while (false);
$t1328 = __loadI64($l42);
__storeI64($l7 + 10672, $t1328);
$t1329 = __loadI64($l42 + 7);
__storeI64($l7 + 10679, $t1329);
$t1330 = __loadI32($l18);
__storeI32($l7 + 10664, $t1330);
$t1331 = __loadI3216U($l18 + 4);
__storeI3216($l7 + 10668, $t1331);
$t1332 = __loadI328U($l7 + 10696);
$l42 = $t1332;
$t1333 = __loadI64($l7 + 10712);
$l8 = $t1333;
$t1334 = __loadI328U($l7 + 10720);
$l10 = $t1334;
$t1335 = __loadI328U($l7 + 10721);
$l18 = $t1335;
$t1336 = __loadI328U($l7 + 10728);
$l4 = $t1336;
$t1337 = __loadI64($l7 + 10744);
$l16 = $t1337;
$t1338 = __loadI328U($l7 + 10752);
$l47 = $t1338;
$t1339 = __loadI328U($l7 + 10753);
$l68 = $t1339;
$t1340 = __loadI64($l7 + 10760);
$l15 = $t1340;
$t1341 = __loadI64($l7 + 10768);
$l11 = $t1341;
$t1342 = __loadI328U($l7 + 10776);
$l66 = $t1342;
$t1343 = __loadI64($l43 + 7);
__storeI64($l7 + 10655, $t1343);
$t1344 = __loadI64($l43);
__storeI64($l7 + 10648, $t1344);
$t1345 = __loadI3216U($l46 + 4);
__storeI3216($l7 + 10644, $t1345);
$t1346 = __loadI32($l46);
__storeI32($l7 + 10640, $t1346);
$t1347 = __loadI64($l48 + 7);
__storeI64($l7 + 8831, $t1347);
$t1348 = __loadI64($l48);
__storeI64($l7 + 8824, $t1348);
$t1349 = __loadI64($l7 + 9503);
__storeI64($l7 + 9391, $t1349);
$t1350 = __loadI64($l7 + 9496);
__storeI64($l7 + 9384, $t1350);
$l6 = 2;
$l48 = $l9;
$l9 = $l44;
break 5;
} while (false);
do {
$t1351 = ($l8 < 1);
if ($t1351) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
$l6 = $l12 & 1;
$l42 = $l9;
break 4;
} while (false);
$l8 = __add64($l8, 1);
$l9 = ((__shru64(50462976, ((($l2 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
}
} while (false);
} while (false);
$t1352 = __loadI328U($l0);
$t1353 = (((($t1352 + 4294967291) & 0xFFFFFFFF) & 255) < 2);
if ($t1353) { break 135; }
break 136;
} while (false);
F1013::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 50.0);
$t1354 = __loadI64($l7 + 5272);
__storeI64($l7 + 8400, $t1354);
$t1355 = __loadI64($l7 + 5264);
__storeI64($l7 + 8392, $t1355);
$t1356 = __loadI64($l7 + 5256);
__storeI64($l7 + 8384, $t1356);
$t1357 = __loadI64($l7 + 5280);
__storeI64($l7 + 8408, $t1357);
$t1358 = __loadI64($l7 + 5288);
__storeI64($l7 + 8416, $t1358);
$t1359 = __loadI64($l7 + 5296);
__storeI64($l7 + 8424, $t1359);
__copy($__bloodpdfEngineM, ($l0 + 1136) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 48);
$l9 = 1;
break 272;
} while (false);
$l9 = 0;
$t1360 = F63::run(1218552, $l4);
$l4 = $t1360;
$t1361 = (__s32($l4) < __s32(0));
if ($t1361) { break 271; }
__storeI328($l0 + 3089, (($l4 < 4)) ? $l4 : 4);
$l9 = 1;
break 271;
} while (false);
F1026::run(($l7 + 1152) & 0xFFFFFFFF, $l3, $l6);
$t1362 = __loadI64($l7 + 1152);
$t1363 = ($t1362 !== 1);
if ($t1363) { break 270; }
$t1364 = __loadI64($l7 + 1160);
__storeI64($l0 + 2920, $t1364);
$l9 = 1;
break 270;
} while (false);
$t1365 = F63::run(1218816, $l4);
$t1366 = $t1365;
if ($t1366 === 0) { break 143; } elseif ($t1366 === 1) { break 142; } elseif ($t1366 === 2) { break 141; } elseif ($t1366 === 3) { break 140; } elseif ($t1366 === 4) { break 139; } elseif ($t1366 === 5) { break 138; } else { break 269; }
} while (false);
$t1367 = F63::run(1219584, $l4);
$t1368 = $t1367;
if ($t1368 === 0) { break 148; } elseif ($t1368 === 1) { break 147; } elseif ($t1368 === 2) { break 146; } elseif ($t1368 === 3) { break 145; } elseif ($t1368 === 4) { break 144; } elseif ($t1368 === 5) { break 143; } else { break 268; }
} while (false);
$t1369 = F1033::run($l4);
$l4 = $t1369 & 255;
$t1370 = ($l4 === 10);
if ($t1370) { break 267; }
__storeI328($l0 + 3090, $l4);
$l9 = 1;
break 267;
} while (false);
$t1371 = F344::run($l4, 1218696);
$l2 = $t1371;
$t1372 = F344::run($l4, 1220552);
$l4 = $t1372 & 1;
__storeI328($l0 + 3093, ($l2 & 1) ? (($l4) ? 3 : 1) : (($l4) ? 2 : 0));
$l9 = 1;
break 266;
} while (false);
do {
$t1373 = F344::run($l3, 1233496);
$t1374 = (($t1373 & 1) === 0);
if ($t1374) { break 1; }
F970::run(($l7 + 8384) & 0xFFFFFFFF, $l3, 47);
$l11 = 4;
do {
$t1375 = __loadI64($l7 + 8392);
$l8 = $t1375;
$t1376 = !__ltu64(4, $l8);
if ($t1376) { break 1; }
$t1377 = __loadI32($l7 + 8384);
$t1378 = __loadI64($l7 + 8400);
F347::run($t1377, $l8, $t1378);
break 267;
} while (false);
do {
do {
$t1379 = (((int)(($l8 === 0))) === 0);
if ($t1379) { break 1; }
$l15 = 0;
$l4 = 0;
$l2 = 1054303;
$l9 = 0;
break 2;
} while (false);
$t1380 = __loadI32($l7 + 8384);
F65::run(($l7 + 1064) & 0xFFFFFFFF, $t1380);
$l4 = (int)(($l8 !== 1));
$t1381 = __loadI64($l7 + 1080);
$l15 = $t1381;
$t1382 = __loadI64($l7 + 1072);
$l11 = $t1382;
$t1383 = __loadI32($l7 + 1068);
$l9 = $t1383;
$t1384 = __loadI32($l7 + 1064);
$l2 = $t1384;
} while (false);
__storeI64($l7 + 8840, $l15);
__storeI64($l7 + 8832, $l11);
__storeI32($l7 + 8828, $l9);
__storeI32($l7 + 8824, $l2);
do {
do {
$t1385 = ($l4 === 0);
if ($t1385) { break 1; }
$t1386 = __loadI32($l7 + 8384);
F65::run(($l7 + 1040) & 0xFFFFFFFF, ($t1386 + 24) & 0xFFFFFFFF);
$t1387 = __loadI64($l7 + 1056);
__storeI64($l7 + 10016, $t1387);
$t1388 = __loadI64($l7 + 1048);
__storeI64($l7 + 10008, $t1388);
$t1389 = __loadI64($l7 + 1040);
__storeI64($l7 + 10000, $t1389);
break 2;
} while (false);
do {
$t1390 = F1034::run(($l7 + 8824) & 0xFFFFFFFF);
$t1391 = (($t1390 & 1) === 0);
if ($t1391) { break 1; }
$t1392 = __loadI64($l7 + 8840);
$l11 = $t1392;
__storeI64($l7 + 10016, $l11);
$t1393 = __loadI64($l7 + 8832);
__storeI64($l7 + 10008, $t1393);
$t1394 = __loadI64($l7 + 8824);
__storeI64($l7 + 10000, $t1394);
do {
$t1395 = ($l11 > 0);
if ($t1395) { break 1; }
$t1396 = ($l11 !== -5764607523034234880);
if ($t1396) { break 3; }
} while (false);
F73::run(($l7 + 10000) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 10016, 0);
__storeI64($l7 + 10008, 4);
__storeI32($l7 + 10004, 0);
__storeI32($l7 + 10000, 1054303);
} while (false);
$t1397 = __loadI64($l7 + 10016);
__storeI64($l7 + 9240, $t1397);
$t1398 = __loadI64($l7 + 10008);
__storeI64($l7 + 9232, $t1398);
$t1399 = __loadI64($l7 + 10000);
__storeI64($l7 + 9224, $t1399);
do {
do {
$t1400 = __ltu64($l8, 3);
if ($t1400) { break 1; }
$t1401 = __loadI32($l7 + 8384);
F65::run(($l7 + 1016) & 0xFFFFFFFF, ($t1401 + 48) & 0xFFFFFFFF);
$t1402 = __loadI64($l7 + 1032);
__storeI64($l7 + 9960, $t1402);
$t1403 = __loadI64($l7 + 1024);
__storeI64($l7 + 9952, $t1403);
$t1404 = __loadI64($l7 + 1016);
__storeI64($l7 + 9944, $t1404);
break 2;
} while (false);
do {
$t1405 = F1034::run(($l7 + 8824) & 0xFFFFFFFF);
$t1406 = (($t1405 & 1) === 0);
if ($t1406) { break 1; }
$t1407 = __loadI64($l7 + 8840);
$l11 = $t1407;
__storeI64($l7 + 9960, $l11);
$t1408 = __loadI64($l7 + 8832);
__storeI64($l7 + 9952, $t1408);
$t1409 = __loadI64($l7 + 8824);
__storeI64($l7 + 9944, $t1409);
do {
$t1410 = ($l11 > 0);
if ($t1410) { break 1; }
$t1411 = ($l11 !== -5764607523034234880);
if ($t1411) { break 3; }
} while (false);
F73::run(($l7 + 9944) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 9960, 0);
__storeI64($l7 + 9952, 4);
__storeI32($l7 + 9948, 0);
__storeI32($l7 + 9944, 1054303);
} while (false);
$t1412 = __loadI64($l7 + 9960);
__storeI64($l7 + 10296, $t1412);
$t1413 = __loadI64($l7 + 9952);
__storeI64($l7 + 10288, $t1413);
$t1414 = __loadI64($l7 + 9944);
__storeI64($l7 + 10280, $t1414);
$t1415 = __loadI32($l7 + 8384);
$l4 = $t1415;
do {
do {
$t1416 = ($l8 !== 4);
if ($t1416) { break 1; }
F65::run(($l7 + 992) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t1417 = __loadI64($l7 + 1008);
__storeI64($l7 + 9904, $t1417);
$t1418 = __loadI64($l7 + 1000);
__storeI64($l7 + 9896, $t1418);
$t1419 = __loadI64($l7 + 992);
__storeI64($l7 + 9888, $t1419);
$t1420 = __loadI64($l7 + 8400);
F347::run($l4, 4, $t1420);
break 2;
} while (false);
$t1421 = __loadI64($l7 + 8400);
F347::run($l4, $l8, $t1421);
do {
$t1422 = F1034::run(($l7 + 9224) & 0xFFFFFFFF);
$t1423 = (($t1422 & 1) === 0);
if ($t1423) { break 1; }
$t1424 = __loadI64($l7 + 9240);
$l8 = $t1424;
__storeI64($l7 + 9904, $l8);
$t1425 = __loadI64($l7 + 9232);
__storeI64($l7 + 9896, $t1425);
$t1426 = __loadI64($l7 + 9224);
__storeI64($l7 + 9888, $t1426);
do {
$t1427 = ($l8 > 0);
if ($t1427) { break 1; }
$t1428 = ($l8 !== -5764607523034234880);
if ($t1428) { break 3; }
} while (false);
F73::run(($l7 + 9888) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 9904, 0);
__storeI64($l7 + 9896, 4);
__storeI32($l7 + 9892, 0);
__storeI32($l7 + 9888, 1054303);
} while (false);
$t1429 = __loadI64($l7 + 9904);
__storeI64($l7 + 10240, $t1429);
$t1430 = __loadI64($l7 + 9896);
__storeI64($l7 + 10232, $t1430);
$t1431 = __loadI64($l7 + 9888);
__storeI64($l7 + 10224, $t1431);
__storeI64($l7 + 10172, 0);
__storeI32($l7 + 10168, 1097374);
__storeI64($l7 + 10180, 0);
__storeI32($l7 + 10188, 0);
F193::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
do {
$t1432 = __loadI64($l7 + 8840);
$t1433 = ($t1432 < 1);
if ($t1433) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
F188::run(($l7 + 10168) & 0xFFFFFFFF, 1093918, 3, 4054531921);
F193::run(($l7 + 10280) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
do {
$t1434 = __loadI64($l7 + 10296);
$t1435 = ($t1434 < 1);
if ($t1435) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
F1035::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
do {
$t1436 = __loadI64($l7 + 10184);
$t1437 = ($t1436 < 1);
if ($t1437) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1036::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
__storeI64($l7 + 10116, 0);
__storeI32($l7 + 10112, 1097374);
__storeI64($l7 + 10124, 0);
__storeI32($l7 + 10132, 0);
F193::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
do {
$t1438 = __loadI64($l7 + 9240);
$t1439 = ($t1438 < 1);
if ($t1439) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
F188::run(($l7 + 10112) & 0xFFFFFFFF, 1093918, 3, 4054531921);
F193::run(($l7 + 10224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
do {
$t1440 = __loadI64($l7 + 10240);
$t1441 = ($t1440 < 1);
if ($t1441) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
F1035::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
do {
$t1442 = __loadI64($l7 + 10128);
$t1443 = ($t1442 < 1);
if ($t1443) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1036::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
do {
$t1444 = __loadI64($l0 + 2208);
$t1445 = ($t1444 < 1);
if ($t1445) { break 1; }
F64::run(($l0 + 2192) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2196, 0);
__storeI32($l0 + 2192, 1097374);
__storeI64($l0 + 2204, 0);
__storeI32($l0 + 2212, 0);
break 257;
} while (false);
F65::run(($l7 + 1112) & 0xFFFFFFFF, $l3);
$t1446 = __loadI64($l7 + 1128);
__storeI64($l7 + 10072, $t1446);
$t1447 = __loadI64($l7 + 1120);
__storeI64($l7 + 10064, $t1447);
$t1448 = __loadI64($l7 + 1112);
__storeI64($l7 + 10056, $t1448);
do {
do {
$t1449 = F975::run(($l7 + 10056) & 0xFFFFFFFF);
$t1450 = (((int)((($t1449 & 255) === 0))) === 0);
if ($t1450) { break 1; }
F829::run(($l7 + 1088) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
$t1451 = __loadI64($l7 + 1104);
$l8 = $t1451;
__storeI64($l7 + 9848, $l8);
$t1452 = __loadI64($l7 + 1096);
__storeI64($l7 + 9840, $t1452);
$t1453 = __loadI64($l7 + 1088);
__storeI64($l7 + 9832, $t1453);
$t1454 = F66::run(($l7 + 9832) & 0xFFFFFFFF, 1233424);
$l4 = $t1454;
do {
$t1455 = ($l8 < 1);
if ($t1455) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
$t1456 = (($l4 & 1) === 0);
if ($t1456) { break 2; }
} while (false);
F1035::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
do {
$t1457 = __loadI64($l7 + 10072);
$t1458 = ($t1457 < 1);
if ($t1458) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1036::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
F1036::run(($l0 + 424) & 0xFFFFFFFF);
__storeI64($l0 + 428, 0);
__storeI32($l0 + 424, 1097374);
__storeI64($l0 + 436, 0);
__storeI32($l0 + 444, 0);
__storeI64($l0 + 452, 0);
__storeI32($l0 + 448, 1097374);
__storeI64($l0 + 460, 0);
__storeI32($l0 + 468, 0);
__storeI64($l0 + 476, 0);
__storeI32($l0 + 472, 1097374);
__storeI64($l0 + 484, 0);
__storeI64($l0 + 492, 0);
__storeI64($l0 + 500, 1);
do {
$t1459 = __loadI64($l0 + 2208);
$t1460 = ($t1459 < 1);
if ($t1460) { break 1; }
F64::run(($l0 + 2192) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2196, 0);
__storeI32($l0 + 2192, 1097374);
__storeI64($l0 + 2204, 0);
__storeI32($l0 + 2212, 0);
break 257;
} while (false);
$t1461 = __loadI64($l7 + 10072);
__storeI64($l7 + 9792, $t1461);
$t1462 = __loadI64($l7 + 10064);
__storeI64($l7 + 9784, $t1462);
$t1463 = __loadI64($l7 + 10056);
__storeI64($l7 + 9776, $t1463);
$l4 = ($l0 + 2192) & 0xFFFFFFFF;
do {
$t1464 = __loadI64($l0 + 2208);
$t1465 = ($t1464 < 1);
if ($t1465) { break 1; }
F64::run($l4);
} while (false);
$t1466 = __loadI64($l7 + 9792);
__storeI64($l4 + 16, $t1466);
$t1467 = __loadI64($l7 + 9784);
__storeI64($l4 + 8, $t1467);
$t1468 = __loadI64($l7 + 9776);
__storeI64($l4, $t1468);
F1036::run(($l0 + 512) & 0xFFFFFFFF);
__storeI64($l0 + 516, 0);
__storeI32($l0 + 512, 1097374);
__storeI64($l0 + 524, 0);
__storeI32($l0 + 532, 0);
__storeI64($l0 + 540, 0);
__storeI32($l0 + 536, 1097374);
__storeI64($l0 + 548, 0);
__storeI32($l0 + 556, 0);
__storeI64($l0 + 564, 0);
__storeI32($l0 + 560, 1097374);
__storeI64($l0 + 572, 0);
__storeI64($l0 + 580, 0);
__storeI64($l0 + 588, 1);
F1036::run(($l0 + 424) & 0xFFFFFFFF);
__storeI64($l0 + 428, 0);
__storeI32($l0 + 424, 1097374);
__storeI64($l0 + 436, 0);
__storeI32($l0 + 444, 0);
__storeI64($l0 + 452, 0);
__storeI32($l0 + 448, 1097374);
__storeI64($l0 + 460, 0);
__storeI32($l0 + 468, 0);
__storeI64($l0 + 476, 0);
__storeI32($l0 + 472, 1097374);
__storeI64($l0 + 484, 0);
__storeI64($l0 + 492, 0);
__storeI64($l0 + 500, 1);
break 256;
} while (false);
__storeI64($l7 + 8384, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8400, 0);
F65::run(($l7 + 968) & 0xFFFFFFFF, $l3);
$t1469 = __loadI64($l7 + 984);
$l15 = $t1469;
__storeI64($l7 + 8840, $l15);
$t1470 = __loadI64($l7 + 976);
$l16 = $t1470;
__storeI64($l7 + 8832, $l16);
$t1471 = __loadI64($l7 + 968);
__storeI64($l7 + 8824, $t1471);
F829::run(($l7 + 944) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$t1472 = __loadI64($l7 + 960);
$l8 = $t1472;
__storeI64($l7 + 10296, $l8);
$t1473 = __loadI64($l7 + 952);
$l11 = $t1473;
__storeI64($l7 + 10288, $l11);
$t1474 = __loadI32($l7 + 948);
__storeI32($l7 + 10284, $t1474);
$t1475 = __loadI32($l7 + 944);
$l2 = $t1475;
__storeI32($l7 + 10280, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t1476 = ((($l9) ? ((__shru64($l8, 56)) & 31) : $l11) !== 4);
if ($t1476) { break 1; }
$t1477 = __loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t1477 === 1701736302));
} while (false);
do {
$t1478 = ($l8 < 1);
if ($t1478) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t1479 = ($l4 === 0);
if ($t1479) { break 1; }
do {
$t1480 = ($l15 < 1);
if ($t1480) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 4368, 0);
__storeI64($l7 + 4360, 0);
__storeI64($l7 + 4352, 0);
break 2;
} while (false);
$l8 = 0;
do {
$l11 = (($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l16;
$t1481 = ($l11 !== 0);
if ($t1481) { break 1; }
$l8 = 0;
$l4 = 0;
$t1482 = ($l15 < 1);
if ($t1482) { break 3; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
$l8 = 0;
break 3;
} while (false);
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t1483 = !__ltu64($l8, $l11);
if ($t1483) { break 1; }
$t1484 = __loadI32($l7 + 8824);
$t1485 = __loadI64($l7 + 8840);
$l15 = $t1485;
$l4 = (((($l15 < -6917529027641081856)) ? (($l7 + 8824) & 0xFFFFFFFF) : $t1484) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1486 = __loadI328U($l4);
$l2 = $t1486;
$t1487 = ($l2 === 34);
if ($t1487) { break 2; }
$t1488 = ($l2 === 39);
if ($t1488) { break 2; }
$t1489 = ($l2 > 32);
if ($t1489) { break 3; }
$t1490 = (((((__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1) === 0);
if ($t1490) { break 3; }
$l8 = __add64($l8, 1);
continue 6;
} while (false);
do {
$t1491 = __loadI64($l7 + 8840);
$t1492 = ($t1491 < 1);
if ($t1492) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t1493 = __loadI32($l7 + 8384);
$l4 = $t1493;
$t1494 = __loadI64($l7 + 8392);
$l8 = $t1494;
$t1495 = ($l8 === 0);
if ($t1495) { break 3; }
$t1496 = F1037::run($l4, $l8);
$t1497 = (($t1496 & 1) === 0);
if ($t1497) { break 3; }
$t1498 = __loadI64($l7 + 8400);
__storeI64($l7 + 4368, $t1498);
$t1499 = __loadI64($l7 + 8392);
__storeI64($l7 + 4360, $t1499);
$t1500 = __loadI64($l7 + 8384);
__storeI64($l7 + 4352, $t1500);
break 7;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l15 = __add64($l8, 1);
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1501 = ($l11 !== $l8);
if ($t1501) { break 1; }
$l8 = $l11;
break 5;
} while (false);
$t1502 = __loadI328U($l4);
$t1503 = ($t1502 === $l2);
if ($t1503) { break 4; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t1504 = ($l15 < 1);
if ($t1504) { break 4; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 4;
} while (false);
$t1505 = __loadI64($l7 + 8400);
$l11 = $t1505;
break 6;
} while (false);
F67::run(($l7 + 920) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, $l15, $l8);
$t1506 = __loadI64($l7 + 936);
__storeI64($l7 + 9240, $t1506);
$t1507 = __loadI64($l7 + 928);
__storeI64($l7 + 9232, $t1507);
$t1508 = __loadI64($l7 + 920);
__storeI64($l7 + 9224, $t1508);
F1038::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
do {
$t1509 = __loadI64($l7 + 9240);
$t1510 = ($t1509 < 1);
if ($t1510) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
$t1511 = __loadI328U($l7 + 5256);
$t1512 = ($t1511 === 0);
if ($t1512) { break 1; }
$l8 = __add64($l8, (((int)(__ltu64($l8, $l11)))));
$t1513 = F74::run(($l7 + 8384) & 0xFFFFFFFF, 24, 4018314813);
$l4 = $t1513;
$t1514 = __loadI64($l9 + 16);
__storeI64($l4 + 16, $t1514);
$t1515 = __loadI64($l9 + 8);
__storeI64($l4 + 8, $t1515);
$t1516 = __loadI64($l9);
__storeI64($l4, $t1516);
continue 2;
} while (false);
break;
}
$t1517 = __loadI64($l7 + 8840);
$t1518 = ($t1517 < 1);
if ($t1518) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t1519 = __loadI64($l7 + 8400);
$l11 = $t1519;
$t1520 = __loadI64($l7 + 8392);
$l8 = $t1520;
$t1521 = __loadI32($l7 + 8384);
$l4 = $t1521;
break 3;
} while (false);
$t1522 = __loadI32($l0 + 2168);
$t1523 = __loadI64($l0 + 2176);
$t1524 = __loadI64($l0 + 2184);
F1024::run($t1522, $t1523, $t1524);
$t1525 = __loadI64($l7 + 4368);
__storeI64($l0 + 2184, $t1525);
$t1526 = __loadI64($l7 + 4360);
__storeI64($l0 + 2176, $t1526);
$t1527 = __loadI64($l7 + 4352);
__storeI64($l0 + 2168, $t1527);
$l9 = 1;
break 266;
} while (false);
$l11 = 0;
} while (false);
F1024::run($l4, $l8, $l11);
$l9 = 0;
break 264;
} while (false);
F1039::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 263;
} while (false);
F1040::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 262;
} while (false);
F1039::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 261;
} while (false);
F1040::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 260;
} while (false);
$t1528 = F975::run($l4);
$l8 = $t1528;
$t1529 = (($l8 & 255) !== 1);
if ($t1529) { break 259; }
__storeI6432($l0 + 2992, __shru64($l8, 32));
$l9 = 1;
break 259;
} while (false);
$l12 = ($l0 + 1328) & 0xFFFFFFFF;
F873::run($l12, 1220216);
do {
do {
do {
do {
$t1530 = F63::run(1220240, $l4);
$t1531 = $t1530;
if ($t1531 === 0) { break 1; } elseif ($t1531 === 1) { break 2; } elseif ($t1531 === 2) { break 3; } else { break 4; }
} while (false);
__storeI64($l0 + 2864, 0);
__storeI64($l0 + 2856, 0);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2032, 0);
__storeI328($l0 + 2040, 0);
break 56;
} while (false);
__storeI64($l0 + 2864, 4607182418800017408);
__storeI64($l0 + 2856, 4607182418800017408);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2032, 0);
__storeI328($l0 + 2040, 0);
break 55;
} while (false);
__storeI64($l0 + 2864, 4607182418800017408);
__storeI64($l0 + 2856, 0);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2032, 0);
__storeI328($l0 + 2040, 0);
break 54;
} while (false);
F879::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
do {
$t1532 = __loadI64($l7 + 8392);
$l16 = $t1532;
$t1533 = __ltu64(-4, (__add64($l16, -4)));
if ($t1533) { break 1; }
$t1534 = __loadI32($l7 + 8384);
$t1535 = __loadI64($l7 + 8400);
F347::run($t1534, $l16, $t1535);
break 9;
} while (false);
__storeI64($l7 + 8840, 0);
__storeI64($l7 + 8832, 0);
__storeI64($l7 + 8824, 0);
__storeI64($l7 + 9228, 0);
__storeI32($l7 + 9224, 1097374);
__storeI64($l7 + 9236, 0);
__storeI32($l7 + 9244, 0);
$l17 = ($l7 + 5281) & 0xFFFFFFFF;
$t1536 = __loadI64($l7 + 8400);
$l70 = $t1536;
$t1537 = __loadI32($l7 + 8384);
$l1 = $t1537;
$l14 = 0;
$l8 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1538 = ($l16 === $l8);
if ($t1538) { break 1; }
F829::run(($l7 + 896) & 0xFFFFFFFF, $l4);
$t1539 = __loadI64($l7 + 912);
$l11 = $t1539;
__storeI64($l7 + 10296, $l11);
$t1540 = __loadI64($l7 + 904);
$l15 = $t1540;
__storeI64($l7 + 10288, $l15);
$t1541 = __loadI32($l7 + 900);
__storeI32($l7 + 10284, $t1541);
$t1542 = __loadI32($l7 + 896);
$l9 = $t1542;
__storeI32($l7 + 10280, $l9);
$l10 = (int)(($l11 < -6917529027641081856));
$l63 = ($l10) ? ((__shru64($l11, 56)) & 31) : $l15;
$l15 = __add64($l63, -4);
$t1543 = __ltu64(3, $l15);
if ($t1543) { break 6; }
$l9 = ($l10) ? (($l7 + 10280) & 0xFFFFFFFF) : $l9;
$t1544 = ($l15 & 0xFFFFFFFF);
if ($t1544 === 0) { break 2; } elseif ($t1544 === 1) { break 6; } elseif ($t1544 === 2) { break 6; } elseif ($t1544 === 3) { break 3; } else { break 2; }
} while (false);
F347::run($l1, $l16, $l70);
$t1545 = __loadI64($l7 + 8832);
$l8 = $t1545;
$l4 = (int)(($l8 !== 0));
$t1546 = $l4;
if ($t1546) { break 4; }
$t1547 = $l14 & 255;
if ($t1547) { break 4; }
do {
$t1548 = __loadI64($l7 + 9240);
$t1549 = ($t1548 < 1);
if ($t1549) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1550 = __loadI64($l7 + 8840);
$t1551 = ($t1550 === 0);
if ($t1551) { break 16; }
$t1552 = __loadI6432U($l7 + 8824);
F85::run($t1552);
break 16;
} while (false);
$t1553 = __loadI32($l9);
$t1554 = ($t1553 === 1869903201);
if ($t1554) { break 2; }
break 4;
} while (false);
$t1555 = F21::run($l9, 1051173, 7);
$t1556 = $t1555;
if ($t1556) { break 3; }
} while (false);
$l8 = __add64($l8, 1);
do {
$t1557 = (($l14 & 255) === 0);
if ($t1557) { break 1; }
do {
$t1558 = ($l11 < 1);
if ($t1558) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
F347::run($l1, $l16, $l70);
do {
$t1559 = __loadI64($l7 + 9240);
$t1560 = ($t1559 < 1);
if ($t1560) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1561 = __loadI64($l7 + 8840);
$t1562 = ($t1561 === 0);
if ($t1562) { break 14; }
$t1563 = __loadI6432U($l7 + 8824);
F85::run($t1563);
break 14;
} while (false);
$t1564 = __loadI64($l7 + 8832);
$l4 = (int)(($t1564 !== 0));
$l3 = 0;
do {
$t1565 = ($l63 !== 7);
if ($t1565) { break 1; }
$t1566 = F21::run($l9, 1051173, 7);
$l3 = ($t1566) ? 0 : 9;
} while (false);
$l2 = $l4 | $l2;
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
$t1567 = ($l11 < 1);
if ($t1567) { continue 5; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
$l19 = 0.0;
continue 5;
} while (false);
do {
do {
do {
do {
$t1568 = $l4;
if ($t1568) { break 1; }
__storeI64($l0 + 2856, 4607182418800017408);
$t1569 = __loadI64($l7 + 8840);
$l11 = $t1569;
break 2;
} while (false);
$t1570 = __loadI32($l7 + 8824);
$l4 = $t1570;
$t1571 = __loadF64($l4);
__storeF64($l0 + 2856, $t1571);
$t1572 = __loadI64($l7 + 8840);
$l11 = $t1572;
$t1573 = ($l8 === 1);
if ($t1573) { break 1; }
$t1574 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l20 = $t1574;
$t1575 = (((int)(($l11 === 0))) === 0);
if ($t1575) { break 2; }
break 3;
} while (false);
do {
$t1576 = (((int)(($l11 === 0))) === 0);
if ($t1576) { break 1; }
$l20 = 1.0;
break 3;
} while (false);
$l20 = 1.0;
$t1577 = __loadI32($l7 + 8824);
$l4 = $t1577;
} while (false);
F85::run($l4);
} while (false);
__storeF64($l0 + 2864, $l20);
do {
do {
$t1578 = $l14 & 255;
if ($t1578) { break 1; }
$l19 = 0.0;
$l3 = 2;
$l21 = 0.0;
break 2;
} while (false);
$t1579 = __loadI32($l7 + 10171);
__storeI32($l7 + 5259, $t1579);
$t1580 = __loadI32($l7 + 10168);
__storeI32($l7 + 5256, $t1580);
} while (false);
__storeI328($l0 + 2040, $l3);
__storeF64($l0 + 2032, $l19);
__storeF64($l0 + 2024, $l21);
$t1581 = __loadI32($l7 + 5256);
__storeI32($l0 + 2041, $t1581);
$t1582 = __loadI32($l7 + 5259);
__storeI32($l0 + 2044, $t1582);
do {
$t1583 = __loadI64($l7 + 9240);
$l8 = $t1583;
$t1584 = __loadI64($l7 + 9232);
$t1585 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1584) === 0);
if ($t1585) { break 1; }
F877::run($l12, 1220216, ($l7 + 9224) & 0xFFFFFFFF, $l6);
$t1586 = ($l8 < 1);
if ($t1586) { break 58; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
break 58;
} while (false);
$t1587 = ($l8 < 1);
if ($t1587) { break 57; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
break 57;
} while (false);
F832::run(($l7 + 880) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$t1588 = __loadI64($l7 + 888);
$l11 = $t1588;
$t1589 = __loadI64($l7 + 880);
$l15 = $t1589;
do {
$t1590 = __loadI64($l7 + 10296);
$t1591 = ($t1590 < 1);
if ($t1591) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l63 = __add64($l8, 1);
$t1592 = ($l15 !== 1);
if ($t1592) { break 2; }
do {
$l20 = \unpack('e', \pack('q', $l11))[1];
$t1593 = (((((int)(($l20 < (0.0)))) | $l2) & 1) === 0);
if ($t1593) { break 1; }
F347::run($l1, $l16, $l70);
do {
$t1594 = __loadI64($l7 + 9240);
$t1595 = ($t1594 < 1);
if ($t1595) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1596 = __loadI64($l7 + 8840);
$t1597 = ($t1596 === 0);
if ($t1597) { break 12; }
$t1598 = __loadI6432U($l7 + 8824);
F85::run($t1598);
break 12;
} while (false);
do {
$t1599 = __loadI64($l7 + 8832);
$t1600 = __ltu64(1, $t1599);
if ($t1600) { break 1; }
$t1601 = F74::run(($l7 + 8824) & 0xFFFFFFFF, 8, 1969480345);
__storeI64($t1601, $l11);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 0;
continue 2;
} while (false);
break;
}
do {
$t1602 = $l14 & 255;
if ($t1602) { break 1; }
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
$l3 = 1;
$l8 = $l63;
$l2 = 1;
$t1603 = ($l20 == (0.0));
if ($t1603) { continue 3; }
F347::run($l1, $l16, $l70);
do {
$t1604 = __loadI64($l7 + 9240);
$t1605 = ($t1604 < 1);
if ($t1605) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1606 = __loadI64($l7 + 8840);
$t1607 = ($t1606 === 0);
if ($t1607) { break 11; }
$t1608 = __loadI6432U($l7 + 8824);
F85::run($t1608);
break 11;
} while (false);
F347::run($l1, $l16, $l70);
do {
$t1609 = __loadI64($l7 + 9240);
$t1610 = ($t1609 < 1);
if ($t1610) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1611 = __loadI64($l7 + 8840);
$t1612 = ($t1611 === 0);
if ($t1612) { break 10; }
$t1613 = __loadI6432U($l7 + 8824);
F85::run($t1613);
break 10;
} while (false);
F1001::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6, 1);
do {
$t1614 = __loadI328U($l7 + 5256);
$t1615 = ($t1614 === 1);
if ($t1615) { break 1; }
F347::run($l1, $l16, $l70);
do {
$t1616 = __loadI64($l7 + 9240);
$t1617 = ($t1616 < 1);
if ($t1617) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1618 = __loadI64($l7 + 8840);
$t1619 = ($t1618 === 0);
if ($t1619) { break 10; }
$t1620 = __loadI6432U($l7 + 8824);
F85::run($t1620);
break 10;
} while (false);
$t1621 = __loadI32($l17);
__storeI32($l7 + 10112, $t1621);
$t1622 = __loadI32($l17 + 3);
__storeI32($l7 + 10115, $t1622);
do {
$t1623 = (($l14 & 255) === 0);
if ($t1623) { break 1; }
F347::run($l1, $l16, $l70);
do {
$t1624 = __loadI64($l7 + 9240);
$t1625 = ($t1624 < 1);
if ($t1625) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1626 = __loadI64($l7 + 8840);
$t1627 = ($t1626 === 0);
if ($t1627) { break 10; }
$t1628 = __loadI6432U($l7 + 8824);
F85::run($t1628);
break 10;
} while (false);
$t1629 = __loadI328U($l7 + 5280);
$l3 = $t1629;
$t1630 = __loadF64($l7 + 5272);
$l19 = $t1630;
$t1631 = __loadF64($l7 + 5264);
$l21 = $t1631;
$t1632 = __loadI32($l7 + 10112);
__storeI32($l7 + 10168, $t1632);
$t1633 = __loadI32($l7 + 10115);
__storeI32($l7 + 10171, $t1633);
$t1634 = __loadI64($l4);
__storeI64($l7 + 10224, $t1634);
$t1635 = __loadI64($l4 + 8);
__storeI64($l7 + 10232, $t1635);
$t1636 = __loadI64($l4 + 16);
$l8 = $t1636;
__storeI64($l7 + 10240, $l8);
$t1637 = __loadI64($l7 + 8832);
$l11 = $t1637;
do {
do {
$t1638 = ($l8 > 0);
if ($t1638) { break 1; }
$t1639 = ($l8 !== -5764607523034234880);
if ($t1639) { break 2; }
} while (false);
F73::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
$l4 = (int)(($l11 !== 0));
do {
$t1640 = __loadI64($l7 + 9240);
$t1641 = ($t1640 < 1);
if ($t1641) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$l2 = $l4 | $l2;
$t1642 = __loadI64($l7 + 10240);
__storeI64($l7 + 9240, $t1642);
$t1643 = __loadI64($l7 + 10232);
__storeI64($l7 + 9232, $t1643);
$t1644 = __loadI64($l7 + 10224);
__storeI64($l7 + 9224, $t1644);
$l14 = 1;
$l8 = $l63;
continue 1;
}
} while (false);
$t1645 = __loadI328U($l0 + 3074);
$t1646 = F827::run($l4);
$l4 = $t1646 & 255;
__storeI328($l0 + 3074, (($l4 === 9)) ? $t1645 : $l4);
$l9 = 1;
break 257;
} while (false);
$t1647 = __loadI328U($l0 + 3073);
$t1648 = F1041::run($l4);
$l4 = $t1648 & 255;
__storeI328($l0 + 3073, (($l4 === 8)) ? $t1647 : $l4);
$l9 = 1;
break 256;
} while (false);
$t1649 = F61::run($l4);
$l4 = $t1649 & 255;
$t1650 = ($l4 === 12);
if ($t1650) { break 255; }
__storeI328($l0 + 3072, $l4);
$l9 = 1;
break 255;
} while (false);
F879::run(($l7 + 4584) & 0xFFFFFFFF, $l4);
$t1651 = __loadI32($l7 + 4584);
$l10 = $t1651;
$t1652 = __loadI64($l7 + 4592);
$l11 = $t1652;
$t1653 = __ltu64((__add64($l11, -3)), -2);
if ($t1653) { break 144; }
$l12 = 0;
$l8 = 0;
$t1654 = __loadI64($l7 + 4600);
$l16 = $t1654;
$l1 = 0;
$l2 = 0;
$l9 = 0;
break 143;
} while (false);
$t1655 = F63::run(1218624, $l4);
$t1656 = $t1655;
if ($t1656 === 0) { break 146; } elseif ($t1656 === 1) { break 145; } elseif ($t1656 === 2) { break 144; } else { break 253; }
} while (false);
$t1657 = F63::run(1219128, $l4);
$t1658 = $t1657;
if ($t1658 === 0) { break 149; } elseif ($t1658 === 1) { break 148; } elseif ($t1658 === 2) { break 147; } elseif ($t1658 === 3) { break 146; } else { break 252; }
} while (false);
F879::run(($l7 + 5256) & 0xFFFFFFFF, $l3);
do {
$t1659 = __loadI64($l7 + 5264);
$l16 = $t1659;
$t1660 = ($l16 !== 0);
if ($t1660) { break 1; }
$t1661 = __loadI32($l7 + 5256);
$t1662 = __loadI64($l7 + 5272);
F347::run($t1661, 0, $t1662);
break 2;
} while (false);
__storeI64($l7 + 8388, 0);
__storeI32($l7 + 8384, 1097374);
__storeI64($l7 + 8396, 0);
__storeI32($l7 + 8404, 0);
__storeI64($l7 + 8828, 0);
__storeI32($l7 + 8824, 1097374);
__storeI64($l7 + 8836, 0);
__storeI32($l7 + 8844, 0);
__storeI64($l7 + 9228, 0);
__storeI32($l7 + 9224, 1097374);
__storeI64($l7 + 9236, 0);
__storeI32($l7 + 9244, 0);
$l12 = ($l7 + 10616) & 0xFFFFFFFF;
$l10 = (($l7 + 8824) & 0xFFFFFFFF) | 4;
$l14 = (($l7 + 8384) & 0xFFFFFFFF) | 4;
$t1663 = __loadI64($l7 + 5272);
$l63 = $t1663;
$l11 = $l16;
$t1664 = __loadI32($l7 + 5256);
$l3 = $t1664;
$l4 = $l3;
$l6 = 0;
$l1 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1665 = ($l11 === 0);
if ($t1665) { break 1; }
F829::run(($l7 + 840) & 0xFFFFFFFF, $l4);
$t1666 = __loadI64($l7 + 856);
$l8 = $t1666;
__storeI64($l7 + 10296, $l8);
$t1667 = __loadI64($l7 + 848);
$l15 = $t1667;
__storeI64($l7 + 10288, $l15);
$t1668 = __loadI32($l7 + 844);
__storeI32($l7 + 10284, $t1668);
$t1669 = __loadI32($l7 + 840);
$l2 = $t1669;
__storeI32($l7 + 10280, $l2);
do {
$l9 = (int)(($l8 < -6917529027641081856));
$l15 = __add64((($l9) ? ((__shru64($l8, 56)) & 31) : $l15), -6);
$t1670 = __ltu64(1, $l15);
if ($t1670) { break 1; }
$l2 = ($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2;
do {
do {
$t1671 = ($l15 & 0xFFFFFFFF);
if ($t1671 === 0) { break 2; } elseif ($t1671 === 1) { break 1; } else { break 2; }
} while (false);
$t1672 = F21::run($l2, 1058985, 7);
$t1673 = $t1672;
if ($t1673) { break 2; }
$l6 = 0;
$t1674 = ($l8 < 1);
if ($t1674) { break 8; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 8;
} while (false);
$t1675 = F21::run($l2, 1058999, 6);
$t1676 = ($t1675 === 0);
if ($t1676) { break 6; }
} while (false);
do {
$t1677 = F66::run(($l7 + 10280) & 0xFFFFFFFF, 1239576);
$t1678 = (($t1677 & 1) === 0);
if ($t1678) { break 1; }
do {
$t1679 = ($l8 < 1);
if ($t1679) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
F1004::run(($l7 + 816) & 0xFFFFFFFF, $l4, 0);
$t1680 = __loadI64($l7 + 832);
$l8 = $t1680;
__storeI64($l7 + 10240, $l8);
$t1681 = __loadI64($l7 + 824);
$l15 = $t1681;
__storeI64($l7 + 10232, $l15);
$t1682 = __loadI64($l7 + 816);
__storeI64($l7 + 10224, $t1682);
do {
$t1683 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l15) === 0);
if ($t1683) { break 1; }
do {
$t1684 = __loadI64($l7 + 9240);
$t1685 = ($t1684 < 1);
if ($t1685) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$t1686 = __loadI64($l7 + 10240);
__storeI64($l7 + 9240, $t1686);
$t1687 = __loadI64($l7 + 10232);
__storeI64($l7 + 9232, $t1687);
$t1688 = __loadI64($l7 + 10224);
__storeI64($l7 + 9224, $t1688);
break 8;
} while (false);
do {
$t1689 = ($l8 < 1);
if ($t1689) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
F347::run($l3, $l16, $l63);
do {
$t1690 = __loadI64($l7 + 9240);
$t1691 = ($t1690 < 1);
if ($t1691) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
$t1692 = __loadI64($l7 + 8840);
$t1693 = ($t1692 < 1);
if ($t1693) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t1694 = __loadI64($l7 + 8400);
$t1695 = ($t1694 < 1);
if ($t1695) { break 9; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 9;
} while (false);
F1016::run(($l7 + 10608) & 0xFFFFFFFF, $l4);
$t1696 = __loadI328U($l7 + 10608);
$t1697 = ($t1696 === 0);
if ($t1697) { break 4; }
do {
$t1698 = __loadI64($l7 + 10296);
$t1699 = ($t1698 < 1);
if ($t1699) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$t1700 = __loadI64($l7 + 8400);
$t1701 = ($t1700 >= 1);
if ($t1701) { break 2; }
break 3;
} while (false);
F347::run($l3, $l16, $l63);
__storeI328($l0 + 3068, $l1);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
do {
$t1702 = __loadI64($l0 + 1992);
$t1703 = ($t1702 < 1);
if ($t1703) { break 1; }
F64::run($l4);
} while (false);
$t1704 = __loadI64($l7 + 8400);
__storeI64($l4 + 16, $t1704);
$t1705 = __loadI64($l7 + 8392);
__storeI64($l4 + 8, $t1705);
$t1706 = __loadI64($l7 + 8384);
__storeI64($l4, $t1706);
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
do {
$t1707 = __loadI64($l0 + 2640);
$t1708 = ($t1707 < 1);
if ($t1708) { break 1; }
F64::run($l4);
} while (false);
$t1709 = __loadI64($l7 + 8840);
__storeI64($l4 + 16, $t1709);
$t1710 = __loadI64($l7 + 8832);
__storeI64($l4 + 8, $t1710);
$t1711 = __loadI64($l7 + 8824);
__storeI64($l4, $t1711);
$l9 = 1;
__storeI328($l0 + 3069, $l6 & 1);
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
do {
$t1712 = __loadI64($l0 + 2016);
$t1713 = ($t1712 < 1);
if ($t1713) { break 1; }
F64::run($l4);
} while (false);
$t1714 = __loadI64($l7 + 9240);
__storeI64($l4 + 16, $t1714);
$t1715 = __loadI64($l7 + 9232);
__storeI64($l4 + 8, $t1715);
$t1716 = __loadI64($l7 + 9224);
__storeI64($l4, $t1716);
break 257;
} while (false);
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t1717 = __loadI64($l12 + 16);
__storeI64($l7 + 8400, $t1717);
$t1718 = __loadI64($l12 + 8);
__storeI64($l7 + 8392, $t1718);
$t1719 = __loadI64($l12);
__storeI64($l7 + 8384, $t1719);
do {
$t1720 = __loadI64($l7 + 8840);
$t1721 = ($t1720 < 1);
if ($t1721) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 16, 0);
__storeI32($l7 + 8824, 1097374);
$l1 = 20;
break 3;
} while (false);
$t1722 = F1042::run(($l7 + 10280) & 0xFFFFFFFF);
$l1 = $t1722 & 255;
do {
$t1723 = __loadI64($l7 + 10296);
$t1724 = ($t1723 < 1);
if ($t1724) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
$t1725 = ($l1 === 21);
if ($t1725) { break 1; }
do {
$t1726 = __loadI64($l7 + 8400);
$t1727 = ($t1726 < 1);
if ($t1727) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI32($l14 + 16, 0);
__storeI32($l7 + 8384, 1097374);
do {
$t1728 = __loadI64($l7 + 8840);
$t1729 = ($t1728 < 1);
if ($t1729) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 16, 0);
__storeI32($l7 + 8824, 1097374);
break 3;
} while (false);
do {
$t1730 = F344::run($l4, 1235704);
$t1731 = $t1730 & 1;
if ($t1731) { break 1; }
do {
$t1732 = __loadI64($l7 + 8400);
$t1733 = ($t1732 < 1);
if ($t1733) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI32($l14 + 16, 0);
__storeI32($l7 + 8384, 1097374);
$t1734 = __loadI64($l4);
__storeI64($l7 + 10168, $t1734);
$t1735 = __loadI64($l4 + 8);
__storeI64($l7 + 10176, $t1735);
$t1736 = __loadI64($l4 + 16);
$l8 = $t1736;
__storeI64($l7 + 10184, $l8);
do {
do {
$t1737 = ($l8 > 0);
if ($t1737) { break 1; }
$t1738 = ($l8 !== -5764607523034234880);
if ($t1738) { break 2; }
} while (false);
F73::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
do {
$t1739 = __loadI64($l7 + 8840);
$t1740 = ($t1739 < 1);
if ($t1740) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t1741 = __loadI64($l7 + 10184);
__storeI64($l7 + 8840, $t1741);
$t1742 = __loadI64($l7 + 10176);
__storeI64($l7 + 8832, $t1742);
$t1743 = __loadI64($l7 + 10168);
__storeI64($l7 + 8824, $t1743);
$l1 = 4;
break 3;
} while (false);
F347::run($l3, $l16, $l63);
do {
$t1744 = __loadI64($l7 + 9240);
$t1745 = ($t1744 < 1);
if ($t1745) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
$t1746 = __loadI64($l7 + 8840);
$t1747 = ($t1746 < 1);
if ($t1747) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t1748 = __loadI64($l7 + 8400);
$t1749 = ($t1748 < 1);
if ($t1749) { break 4; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 4;
} while (false);
$l6 = 1;
$t1750 = ($l8 < 1);
if ($t1750) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l11 = __add64($l11, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
break 250;
} while (false);
$t1751 = F63::run(1219656, $l4);
$t1752 = $t1751;
if ($t1752 === 0) { break 148; } elseif ($t1752 === 1) { break 147; } else { break 249; }
} while (false);
F1016::run(($l7 + 4632) & 0xFFFFFFFF, $l3);
$t1753 = __loadI328U($l7 + 4632);
$t1754 = ($t1753 === 0);
if ($t1754) { break 148; }
__storeI328($l0 + 3068, 20);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
$l2 = ($l7 + 4640) & 0xFFFFFFFF;
$t1755 = __loadI64($l0 + 1992);
$t1756 = ($t1755 >= 1);
if ($t1756) { break 149; }
break 150;
} while (false);
$t1757 = F63::run(1218576, $l4);
$t1758 = $t1757;
if ($t1758 === 0) { break 153; } elseif ($t1758 === 1) { break 152; } elseif ($t1758 === 2) { break 151; } else { break 247; }
} while (false);
$t1759 = ($l11 !== 9);
if ($t1759) { break 153; }
$t1760 = F21::run($l14, 1055681, 9);
__storeI328($l0 + 3062, (int)(($t1760 === 0)));
$l4 = 0;
break 154;
} while (false);
$l9 = 0;
$t1761 = F63::run(1219032, $l4);
$l4 = $t1761;
$t1762 = (__s32($l4) < __s32(0));
if ($t1762) { break 245; }
__storeI328($l0 + 3106, (($l4 < 5)) ? $l4 : 5);
$l9 = 1;
break 245;
} while (false);
$t1763 = F63::run(1219008, $l4);
$t1764 = $t1763;
if ($t1764 === 0) { break 155; } elseif ($t1764 === 1) { break 154; } else { break 244; }
} while (false);
$l9 = 0;
$t1765 = F63::run(1218672, $l4);
$l4 = $t1765;
$t1766 = (__s32($l4) < __s32(0));
if ($t1766) { break 243; }
__storeI328($l0 + 3098, (($l4 < 6)) ? $l4 : 6);
$l9 = 1;
break 243;
} while (false);
$t1767 = F63::run(1219536, $l4);
$t1768 = $t1767;
if ($t1768 === 0) { break 156; } elseif ($t1768 === 1) { break 155; } else { break 242; }
} while (false);
$t1769 = ($l11 === 4);
if ($t1769) { break 156; }
$t1770 = ($l11 !== 9);
if ($t1770) { break 157; }
$t1771 = F21::run($l14, 1051026, 9);
$t1772 = $t1771;
if ($t1772) { break 157; }
$l9 = 1;
__storeI328($l0 + 3100, 1);
__storeI64($l0 + 2936, 0);
__storeI64($l0 + 2944, 0);
break 241;
} while (false);
$t1773 = F1043::run($l4);
$l4 = $t1773 & 255;
$t1774 = ($l4 === 5);
if ($t1774) { break 240; }
__storeI328($l0 + 3099, $l4);
$l9 = 1;
break 240;
} while (false);
$t1775 = __loadI32($l0 + 3028);
$t1776 = F1044::run($l3, $t1775);
$l8 = $t1776;
$t1777 = (($l8 & 255) !== 1);
if ($t1777) { break 239; }
$l9 = 1;
__storeI328($l0 + 3019, 1);
__storeI6432($l0 + 3020, __shru64($l8, 8));
break 239;
} while (false);
F879::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
$t1778 = __loadI32($l7 + 8384);
$l17 = $t1778;
do {
$t1779 = __loadI64($l7 + 8392);
$l63 = $t1779;
$t1780 = ($l63 !== 0);
if ($t1780) { break 1; }
$t1781 = __loadI64($l7 + 8400);
F347::run($l17, 0, $t1781);
break 239;
} while (false);
$l10 = 0;
$l20 = 0.0;
$t1782 = __loadI64($l7 + 8400);
$l70 = $t1782;
$l11 = $l63;
$l4 = $l17;
$l12 = 0;
$l19 = 0.0;
$l5 = 0;
$l13 = 0;
$l1 = 0;
$l14 = 0;
$l3 = 0;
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
$t1783 = ($l11 === 0);
if ($t1783) { break 1; }
F829::run(($l7 + 768) & 0xFFFFFFFF, $l4);
$t1784 = __loadI64($l7 + 784);
$l8 = $t1784;
__storeI64($l7 + 8840, $l8);
$t1785 = __loadI64($l7 + 776);
$l15 = $t1785;
__storeI64($l7 + 8832, $l15);
$t1786 = __loadI32($l7 + 772);
__storeI32($l7 + 8828, $t1786);
$t1787 = __loadI32($l7 + 768);
$l2 = $t1787;
__storeI32($l7 + 8824, $l2);
$l9 = (int)(($l8 < -6917529027641081856));
$l2 = ($l9) ? (($l7 + 8824) & 0xFFFFFFFF) : $l2;
$l16 = ($l9) ? ((__shru64($l8, 56)) & 31) : $l15;
$l15 = __add64($l16, -4);
$t1788 = __ltu64(8, $l15);
if ($t1788) { break 6; }
$t1789 = ($l15 & 0xFFFFFFFF);
if ($t1789 === 0) { break 5; } elseif ($t1789 === 1) { break 6; } elseif ($t1789 === 2) { break 6; } elseif ($t1789 === 3) { break 6; } elseif ($t1789 === 4) { break 4; } elseif ($t1789 === 5) { break 2; } elseif ($t1789 === 6) { break 6; } elseif ($t1789 === 7) { break 6; } elseif ($t1789 === 8) { break 3; } else { break 5; }
} while (false);
F347::run($l17, $l63, $l70);
__storeI328($l0 + 3099, $l10);
__storeI328($l0 + 3061, $l1 & 1);
__storeI328($l0 + 3060, $l14 & 1);
__storeI328($l0 + 3059, $l3 & 1);
__storeI32($l0 + 3020, $l13);
__storeI328($l0 + 3019, $l5);
__storeI328($l0 + 3100, $l12 & 1);
__storeF64($l0 + 2936, $l19);
__storeF64($l0 + 2944, $l20);
break 237;
} while (false);
$t1790 = F21::run($l2, 1058069, 9);
$t1791 = $t1790;
if ($t1791) { break 4; }
$l3 = 1;
$t1792 = ($l8 < 1);
if ($t1792) { break 6; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 6;
} while (false);
$t1793 = F21::run($l2, 1056551, 12);
$t1794 = $t1793;
if ($t1794) { break 3; }
$l14 = 1;
$t1795 = ($l8 < 1);
if ($t1795) { break 5; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 5;
} while (false);
$t1796 = __loadI64($l2);
$t1797 = ($t1796 !== 7308895159765530223);
if ($t1797) { break 2; }
$l1 = 1;
$t1798 = ($l8 < 1);
if ($t1798) { break 4; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 4;
} while (false);
$t1799 = __loadI32($l2);
$t1800 = ($t1799 === 1701736302);
if ($t1800) { break 2; }
} while (false);
do {
do {
$t1801 = F1043::run(($l7 + 8824) & 0xFFFFFFFF);
$l9 = $t1801 & 255;
$t1802 = ($l9 === 5);
if ($t1802) { break 1; }
$t1803 = ($l8 < 1);
if ($t1803) { break 2; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 0;
do {
do {
do {
do {
$t1804 = ($l16 === 4);
if ($t1804) { break 1; }
$t1805 = ($l16 !== 9);
if ($t1805) { break 2; }
$t1806 = F21::run($l2, 1051026, 9);
$l9 = (int)(($t1806 === 0));
break 2;
} while (false);
$t1807 = __loadI32($l2);
$t1808 = ($t1807 !== 1869903201);
if ($t1808) { break 1; }
$l12 = 0;
$l20 = 0.0;
$t1809 = ($l8 < 1);
if ($t1809) { break 2; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t1810 = ($l8 < 1);
if ($t1810) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t1811 = ($l9 === 0);
if ($t1811) { break 2; }
$l20 = 0.0;
$l12 = 1;
} while (false);
$l19 = 0.0;
break 4;
} while (false);
do {
$t1812 = __loadI32($l0 + 3028);
$t1813 = F1044::run($l4, $t1812);
$l8 = $t1813;
$t1814 = (($l8 & 255) !== 1);
if ($t1814) { break 1; }
$l13 = ((__shru64($l8, 8)) & 0xFFFFFFFF);
$l5 = 1;
break 4;
} while (false);
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
do {
$t1815 = __loadI328U($l7 + 5256);
$t1816 = ($t1815 !== 1);
if ($t1816) { break 1; }
$t1817 = __loadF64($l7 + 5272);
$l20 = $t1817;
$l12 = 0;
$l19 = 0.0;
do {
$t1818 = __loadI328U($l7 + 5280);
$t1819 = ($t1818 + 4294967295) & 0xFFFFFFFF;
if ($t1819 === 0) { break 1; } elseif ($t1819 === 1) { break 5; } else { break 2; }
} while (false);
$t1820 = __loadF64($l7 + 5264);
$l19 = $t1820;
$l20 = 0.0;
break 4;
} while (false);
F347::run($l17, $l63, $l70);
break 237;
} while (false);
$l10 = $l9;
break 2;
} while (false);
$l1 = 0;
do {
$t1821 = ($l8 < 1);
if ($t1821) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$l14 = 0;
$l3 = 0;
} while (false);
$l11 = __add64($l11, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1822 = F63::run(1218888, $l4);
$l4 = $t1822;
$t1823 = (__s32($l4) <= __s32(4294967295));
if ($t1823) { break 156; }
__storeI328($l0 + 2568, 0);
__storeI64($l0 + 2560, 0);
__storeI64($l0 + 2552, 0);
__storeI328($l0 + 3058, (($l4 < 7)) ? $l4 : 7);
$l9 = 1;
break 237;
} while (false);
F832::run(($l7 + 752) & 0xFFFFFFFF, $l4);
$t1824 = __loadI64($l7 + 752);
$t1825 = ($t1824 !== 1);
if ($t1825) { break 156; }
$t1826 = __loadI64($l7 + 760);
$l8 = $t1826;
$t1827 = (((int)(((\unpack('e', \pack('q', $l8))[1]) >= (0.0)))) === 0);
if ($t1827) { break 236; }
__storeI328($l0 + 3057, 0);
__storeI64($l0 + 2848, $l8);
break 227;
} while (false);
F879::run(($l7 + 4696) & 0xFFFFFFFF, $l4);
$l20 = 0.0;
$l4 = 0;
$l16 = 0;
$t1828 = __loadI64($l7 + 4712);
$l63 = $t1828;
$t1829 = __loadI64($l7 + 4704);
$l15 = $t1829;
$t1830 = __loadI32($l7 + 4696);
$l12 = $t1830;
$l1 = 0;
$l19 = 0.0;
$l10 = 0;
break 157;
} while (false);
$l9 = 0;
$t1831 = F63::run(1219248, $l4);
$l2 = $t1831;
$t1832 = (__s32($l2) < __s32(0));
if ($t1832) { break 234; }
$l4 = 0;
$t1833 = $l2;
if ($t1833 === 0) { break 166; } elseif ($t1833 === 1) { break 165; } elseif ($t1833 === 2) { break 164; } elseif ($t1833 === 3) { break 163; } elseif ($t1833 === 4) { break 162; } elseif ($t1833 === 5) { break 161; } elseif ($t1833 === 6) { break 160; } elseif ($t1833 === 7) { break 159; } else { break 158; }
} while (false);
$t1834 = __loadF64($l6);
$t1835 = F974::run($l0, $l3, $t1834, $l6);
$l9 = $t1835;
break 233;
} while (false);
F1045::run(($l7 + 5256) & 0xFFFFFFFF, $l3);
$t1836 = __loadI328U($l7 + 5256);
$t1837 = ($t1836 !== 1);
if ($t1837) { break 232; }
$t1838 = __loadI328U($l7 + 5264);
$l4 = $t1838;
$t1839 = __loadF64($l7 + 5272);
__storeF64($l0 + 2952, $t1839);
__storeI328($l0 + 3049, $l4);
break 223;
} while (false);
$t1840 = F386::run(1219272, $l4);
$t1841 = (($t1840 & 1) === 0);
if ($t1841) { break 165; }
$t1842 = __loadI3216U($l1 + 3012);
$t1843 = F969::run($l3, $t1842);
__storeI3216($l0 + 3012, $t1843);
break 222;
} while (false);
F971::run(($l7 + 688) & 0xFFFFFFFF, $l3, $l6);
$t1844 = __loadI64($l7 + 688);
$t1845 = ($t1844 !== 1);
if ($t1845) { break 230; }
$t1846 = __loadI64($l7 + 696);
__storeI64($l0 + 2808, $t1846);
break 221;
} while (false);
F973::run(($l7 + 4720) & 0xFFFFFFFF, $l3);
$t1847 = __loadI64($l7 + 4728);
$t1848 = ($t1847 === 0);
if ($t1848) { break 164; }
$t1849 = __loadI32($l0 + 1952);
$t1850 = __loadI64($l0 + 1960);
$t1851 = __loadI64($l0 + 1968);
F347::run($t1849, $t1850, $t1851);
$t1852 = __loadI64($l7 + 4736);
__storeI64($l0 + 1968, $t1852);
$t1853 = __loadI64($l7 + 4728);
__storeI64($l0 + 1960, $t1853);
$t1854 = __loadI64($l7 + 4720);
__storeI64($l0 + 1952, $t1854);
break 220;
} while (false);
$t1855 = __loadI3216U($l1 + 3012);
$t1856 = F968::run($l0, $l3, $l6, $t1855);
$l9 = $t1856;
break 228;
} while (false);
F879::run(($l7 + 8824) & 0xFFFFFFFF, $l3);
$t1857 = __loadI64($l7 + 8840);
$l8 = $t1857;
$t1858 = __loadI32($l7 + 8824);
$l4 = $t1858;
do {
do {
$t1859 = __loadI64($l7 + 8832);
$l11 = $t1859;
$t1860 = __ltu64($l11, 3);
if ($t1860) { break 1; }
$t1861 = __loadI64($l4 + 16);
$l15 = $t1861;
__storeI64($l7 + 8400, $l15);
$t1862 = __loadI64($l4 + 8);
__storeI64($l7 + 8392, $t1862);
$t1863 = __loadI64($l4);
__storeI64($l7 + 8384, $t1863);
do {
do {
$t1864 = ($l15 > 0);
if ($t1864) { break 1; }
$t1865 = ($l15 !== -5764607523034234880);
if ($t1865) { break 2; }
} while (false);
F73::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$l2 = ((($l7 + 10560) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
F188::run(($l7 + 8384) & 0xFFFFFFFF, 1093929, 1, 3247544739);
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$t1866 = __loadI32($l9);
$t1867 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l15 = $t1867;
$t1868 = $l9;
$l9 = (int)(($l15 < -6917529027641081856));
$t1869 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
F92::run(($l7 + 8384) & 0xFFFFFFFF, ($l9) ? $t1868 : $t1866, ($l9) ? ((__shru64($l15, 56)) & 31) : $t1869, 3247544739);
F347::run($l4, $l11, $l8);
F1013::run(($l7 + 10560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, $l6, 50.0);
$l4 = ($l7 + 10560) & 0xFFFFFFFF;
$t1870 = __loadI64($l7 + 8400);
$t1871 = ($t1870 < 1);
if ($t1871) { break 2; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = ((($l7 + 10512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
F347::run($l4, $l11, $l8);
F1013::run(($l7 + 10512) & 0xFFFFFFFF, $l3, $l6, 50.0);
$l4 = ($l7 + 10512) & 0xFFFFFFFF;
} while (false);
$t1872 = __loadI64($l4 + 16);
__storeI64($l7 + 5272, $t1872);
$t1873 = __loadI64($l4 + 8);
__storeI64($l7 + 5264, $t1873);
$t1874 = __loadI64($l4);
__storeI64($l7 + 5256, $t1874);
$t1875 = __loadI64($l2);
__storeI64($l7 + 5280, $t1875);
$t1876 = __loadI64($l2 + 8);
__storeI64($l7 + 5288, $t1876);
$t1877 = __loadI64($l2 + 16);
__storeI64($l7 + 5296, $t1877);
__copy($__bloodpdfEngineM, ($l0 + 1184) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 48);
break 218;
} while (false);
$t1878 = ($l11 === 4);
if ($t1878) { break 164; }
break 165;
} while (false);
$t1879 = __loadI32($l0 + 3028);
$t1880 = __loadI328U($l0 + 3119);
$t1881 = F1012::run($l3, $t1879, $t1880);
$l8 = $t1881;
$t1882 = (($l8 & 255) !== 1);
if ($t1882) { break 225; }
__storeI6432($l0 + 3024, __shru64($l8, 8));
break 216;
} while (false);
F1032::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
$t1883 = __loadI328U($l7 + 5256);
$t1884 = ($t1883 !== 1);
if ($t1884) { break 224; }
__copy($__bloodpdfEngineM, ($l7 + 4768) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, ($l0 + 760) & 0xFFFFFFFF, ($l7 + 4768) & 0xFFFFFFFF, 64);
break 215;
} while (false);
$t1885 = F66::run($l4, 1219488);
$t1886 = $t1885 & 1;
if ($t1886) { break 171; }
break 172;
} while (false);
$t1887 = F830::run($l4, 1246304);
$t1888 = $t1887 & 1;
if ($t1888) { break 197; }
F832::run(($l7 + 144) & 0xFFFFFFFF, $l4);
$t1889 = __loadI64($l7 + 144);
$t1890 = ($t1889 !== 1);
if ($t1890) { break 222; }
$t1891 = __loadI64($l7 + 152);
$t1892 = F375::run(\unpack('e', \pack('q', $t1891))[1], 0.0, 1.0);
__storeF64($l0 + 2792, $t1892);
break 213;
} while (false);
F879::run(($l7 + 5088) & 0xFFFFFFFF, $l4);
$t1893 = __loadI32($l7 + 5088);
$l4 = $t1893;
$t1894 = __loadI64($l7 + 5096);
$l8 = $t1894;
$t1895 = !__ltu64((__add64($l8, -3)), -2);
if ($t1895) { break 200; }
$t1896 = __loadI64($l7 + 5104);
F347::run($l4, $l8, $t1896);
break 221;
} while (false);
$t1897 = F63::run(1218960, $l4);
$t1898 = $t1897;
if ($t1898 === 0) { break 201; } elseif ($t1898 === 1) { break 200; } else { break 220; }
} while (false);
$t1899 = F63::run(1218936, $l4);
$l4 = $t1899;
$t1900 = ($l11 === 12);
if ($t1900) { break 205; }
$t1901 = ($l11 === 19);
if ($t1901) { break 204; }
break 206;
} while (false);
$t1902 = ($l11 !== 7);
if ($t1902) { break 218; }
$t1903 = F21::run($l14, 1059118, 7);
$t1904 = $t1903;
if ($t1904) { break 218; }
} while (false);
__storeI328($l0 + 3056, (int)(($l11 !== 4)));
break 216;
} while (false);
$t1905 = F21::run($l14, 1060012, 13);
$t1906 = $t1905;
if ($t1906) { break 216; }
__storeI328($l0 + 3054, 0);
break 215;
} while (false);
do {
do {
do {
do {
do {
do {
$t1907 = __loadI328U($l14);
$t1908 = ($t1907 + 4294967181) & 0xFFFFFFFF;
if ($t1908 === 0) { break 2; } elseif ($t1908 === 1) { break 221; } elseif ($t1908 === 2) { break 221; } elseif ($t1908 === 3) { break 1; } else { break 221; }
} while (false);
$t1909 = __loadI328U((($l14 + 9) & 0xFFFFFFFF));
$l4 = $t1909;
$t1910 = ($l4 === 108);
if ($t1910) { break 3; }
$t1911 = ($l4 !== 114);
if ($t1911) { break 220; }
$t1912 = F21::run($l14, 1055411, 11);
$t1913 = ($t1912 === 0);
if ($t1913) { break 2; }
break 220;
} while (false);
$t1914 = __loadI328U((($l14 + 9) & 0xFFFFFFFF));
$l4 = $t1914;
$t1915 = ($l4 === 108);
if ($t1915) { break 3; }
$t1916 = ($l4 !== 114);
if ($t1916) { break 219; }
$t1917 = F21::run($l14, 1055399, 11);
$t1918 = $t1917;
if ($t1918) { break 219; }
} while (false);
$l9 = 1;
__storeI328($l0 + 3054, 1);
break 218;
} while (false);
$t1919 = F21::run($l14, 1053439, 11);
$t1920 = $t1919;
if ($t1920) { break 217; }
break 2;
} while (false);
$t1921 = F21::run($l14, 1053427, 11);
$t1922 = $t1921;
if ($t1922) { break 216; }
} while (false);
__storeI328($l0 + 3054, 2);
break 214;
} while (false);
$t1923 = F386::run(1219392, $l4);
$t1924 = (($t1923 & 1) === 0);
if ($t1924) { break 214; }
do {
do {
$t1925 = ($l11 !== 9);
if ($t1925) { break 1; }
$l4 = 1;
$t1926 = F21::run($l14, 1052037, 9);
$t1927 = ($t1926 === 0);
if ($t1927) { break 2; }
$t1928 = F21::run($l14, 1054809, 9);
$t1929 = ($t1928 === 0);
if ($t1929) { break 2; }
} while (false);
$l4 = 0;
} while (false);
__storeI328($l0 + 3042, $l4);
break 213;
} while (false);
do {
do {
do {
do {
$t1930 = ($l11 !== 4);
if ($t1930) { break 1; }
$t1931 = __loadI32($l14);
$t1932 = ($t1931 === 1701736302);
if ($t1932) { break 2; }
} while (false);
$t1933 = F344::run($l4, 1221024);
$t1934 = (($t1933 & 1) === 0);
if ($t1934) { break 216; }
$t1935 = ($l11 !== 4);
if ($t1935) { break 2; }
} while (false);
$t1936 = __loadI32($l14);
$t1937 = ($t1936 !== 1701736302);
if ($t1937) { break 1; }
__storeI64($l7 + 3420, 0);
__storeI32($l7 + 3416, 1097374);
__storeI64($l7 + 3428, 0);
__storeI32($l7 + 3436, 0);
break 2;
} while (false);
$t1938 = __loadI64($l3 + 16);
$l11 = $t1938;
__storeI64($l7 + 3432, $l11);
$t1939 = __loadI64($l3 + 8);
__storeI64($l7 + 3424, $t1939);
$t1940 = __loadI64($l3);
__storeI64($l7 + 3416, $t1940);
do {
$t1941 = ($l11 > 0);
if ($t1941) { break 1; }
$t1942 = ($l11 !== -5764607523034234880);
if ($t1942) { break 2; }
} while (false);
F73::run(($l7 + 3416) & 0xFFFFFFFF);
} while (false);
$l2 = ($l0 + 1856) & 0xFFFFFFFF;
do {
$t1943 = __loadI64($l0 + 1872);
$t1944 = ($t1943 < 1);
if ($t1944) { break 1; }
F64::run($l2);
} while (false);
$t1945 = __loadI64($l7 + 3432);
__storeI64($l2 + 16, $t1945);
$t1946 = __loadI64($l7 + 3424);
__storeI64($l2 + 8, $t1946);
$t1947 = __loadI64($l7 + 3416);
__storeI64($l2, $t1947);
$l9 = 1;
$t1948 = ($l8 !== 4);
if ($t1948) { break 213; }
$t1949 = __loadI32($l10);
$t1950 = ($t1949 !== 1802723693);
if ($t1950) { break 213; }
$t1951 = F344::run($l4, 1219464);
__storeI328($l0 + 3042, $t1951 & 1);
break 212;
} while (false);
__storeI64($l7 + 3528, 0);
__storeI64($l7 + 3520, 0);
__storeI64($l7 + 3512, 0);
F970::run(($l7 + 3488) & 0xFFFFFFFF, $l4, 44);
$t1952 = __loadI64($l7 + 3496);
$l15 = $t1952;
$l8 = $l15;
$t1953 = __loadI32($l7 + 3488);
$l10 = $t1953;
$l4 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1954 = ($l8 === 0);
if ($t1954) { break 2; }
F65::run(($l7 + 2992) & 0xFFFFFFFF, $l4);
$t1955 = __loadI64($l7 + 3008);
$l11 = $t1955;
__storeI64($l7 + 3192, $l11);
$t1956 = __loadI64($l7 + 3000);
__storeI64($l7 + 3184, $t1956);
$t1957 = __loadI64($l7 + 2992);
__storeI64($l7 + 3176, $t1957);
$t1958 = F1018::run(($l7 + 3176) & 0xFFFFFFFF);
$l2 = $t1958 & 255;
do {
$t1959 = ($l11 < 1);
if ($t1959) { break 1; }
F64::run(($l7 + 3176) & 0xFFFFFFFF);
} while (false);
do {
$t1960 = ($l2 === 16);
if ($t1960) { break 1; }
$t1961 = F74::run(($l7 + 3512) & 0xFFFFFFFF, 1, 495802353);
__storeI328($t1961, $l2);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t1962 = __loadI64($l7 + 3504);
F347::run($l10, $l15, $t1962);
$t1963 = __loadI64($l7 + 3528);
$t1964 = ($t1963 === 0);
if ($t1964) { break 213; }
$t1965 = __loadI6432U($l7 + 3512);
F85::run($t1965);
break 213;
} while (false);
$t1966 = __loadI64($l7 + 3504);
F347::run($l10, $l15, $t1966);
do {
$t1967 = __loadI64($l7 + 3520);
$t1968 = ($t1967 === 0);
if ($t1968) { break 1; }
$l4 = ($l0 + 1832) & 0xFFFFFFFF;
do {
$t1969 = __loadI64($l0 + 1848);
$t1970 = ($t1969 === 0);
if ($t1970) { break 1; }
$t1971 = __loadI6432U($l4);
F85::run($t1971);
} while (false);
$t1972 = __loadI64($l7 + 3528);
__storeI64($l4 + 16, $t1972);
$t1973 = __loadI64($l7 + 3520);
__storeI64($l4 + 8, $t1973);
$t1974 = __loadI64($l7 + 3512);
__storeI64($l4, $t1974);
break 212;
} while (false);
$t1975 = __loadI64($l7 + 3528);
$t1976 = ($t1975 === 0);
if ($t1976) { break 212; }
$t1977 = __loadI6432U($l7 + 3512);
F85::run($t1977);
break 212;
} while (false);
$t1978 = __loadI32($l0 + 3028);
F1019::run(($l7 + 3536) & 0xFFFFFFFF, $l3, $t1978, $l6);
$t1979 = __loadI328U($l7 + 3536);
$t1980 = ($t1979 === 0);
if ($t1980) { break 211; }
$l4 = ($l0 + 1808) & 0xFFFFFFFF;
$l2 = ($l7 + 3544) & 0xFFFFFFFF;
do {
$t1981 = __loadI64($l0 + 1824);
$t1982 = ($t1981 === 0);
if ($t1982) { break 1; }
$t1983 = __loadI6432U($l4);
F85::run($t1983);
} while (false);
$t1984 = __loadI64($l2 + 16);
__storeI64($l4 + 16, $t1984);
$t1985 = __loadI64($l2 + 8);
__storeI64($l4 + 8, $t1985);
$t1986 = __loadI64($l2);
__storeI64($l4, $t1986);
break 210;
} while (false);
$t1987 = F21::run($l14, 1055687, 3);
$t1988 = $t1987;
if ($t1988) { break 210; }
break 2;
} while (false);
do {
$t1989 = __loadI32($l14);
$t1990 = ($t1989 === 1701736302);
if ($t1990) { break 1; }
$t1991 = __loadI32($l14);
$t1992 = ($t1991 === 1869903201);
if ($t1992) { break 2; }
break 210;
} while (false);
__storeI328($l0 + 3123, 1);
break 208;
} while (false);
__storeI328($l0 + 3123, 0);
break 207;
} while (false);
$t1993 = __loadI32($l0 + 3028);
F1046::run(($l7 + 3568) & 0xFFFFFFFF, $l3, $t1993, $l6, 1);
do {
do {
$t1994 = ($l11 !== 4);
if ($t1994) { break 1; }
$t1995 = __loadI32($l14);
$t1996 = ($t1995 !== 1701736302);
if ($t1996) { break 1; }
$t1997 = __loadI64($l7 + 3576);
$l8 = $t1997;
break 2;
} while (false);
$t1998 = __loadI64($l7 + 3576);
$l8 = $t1998;
F970::run(($l7 + 3200) & 0xFFFFFFFF, $l3, 44);
$t1999 = __loadI32($l7 + 3200);
$t2000 = __loadI64($l7 + 3208);
$l11 = $t2000;
$t2001 = __loadI64($l7 + 3216);
F347::run($t1999, $l11, $t2001);
$t2002 = ($l8 === $l11);
if ($t2002) { break 1; }
$t2003 = __loadI64($l7 + 3584);
$t2004 = ($t2003 === 0);
if ($t2004) { break 208; }
$t2005 = __loadI6432U($l7 + 3568);
F85::run($t2005);
break 208;
} while (false);
$l8 = __add64($l8, 1);
$t2006 = __loadI32($l7 + 3568);
$l10 = $t2006;
$l4 = ($l10 + 24) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l8, -1);
$t2007 = ($l8 === 0);
if ($t2007) { break 2; }
do {
$t2008 = __loadI328U((($l4 + 12) & 0xFFFFFFFF));
$t2009 = $t2008 & 1;
if ($t2009) { break 1; }
$t2010 = __loadF64($l4);
$t2011 = ($t2010 != (0.0));
if ($t2011) { break 1; }
$l2 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 40) & 0xFFFFFFFF;
$t2012 = __loadF64($l2);
$t2013 = (((int)(($t2012 < (0.0)))) === 0);
if ($t2013) { continue 2; }
} while (false);
break;
}
$t2014 = __loadI64($l7 + 3584);
$t2015 = ($t2014 === 0);
if ($t2015) { break 208; }
F85::run($l10);
break 208;
} while (false);
$l4 = ($l0 + 2648) & 0xFFFFFFFF;
do {
$t2016 = __loadI64($l0 + 2664);
$t2017 = ($t2016 === 0);
if ($t2017) { break 1; }
$t2018 = __loadI6432U($l4);
F85::run($t2018);
} while (false);
$t2019 = __loadI64($l7 + 3584);
__storeI64($l4 + 16, $t2019);
$t2020 = __loadI64($l7 + 3576);
__storeI64($l4 + 8, $t2020);
$t2021 = __loadI64($l7 + 3568);
__storeI64($l4, $t2021);
break 206;
} while (false);
do {
$t2022 = ($l11 !== 4);
if ($t2022) { break 1; }
$t2023 = __loadI32($l14);
$t2024 = ($t2023 !== 1701736302);
if ($t2024) { break 1; }
do {
$t2025 = __loadI64($l0 + 1896);
$t2026 = ($t2025 < 1);
if ($t2026) { break 1; }
F64::run(($l0 + 1880) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1884, 0);
__storeI32($l0 + 1880, 1097374);
__storeI64($l0 + 1892, 0);
__storeI32($l0 + 1900, 0);
$l9 = 1;
do {
$t2027 = __loadI328U($l0 + 680);
$t2028 = ($t2027 !== 1);
if ($t2028) { break 1; }
F136::run(($l0 + 680) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3120, 1);
__storeI64($l0 + 2976, 4636737291354636288);
__storeI328($l0 + 680, 0);
break 207;
} while (false);
F879::run(($l7 + 9224) & 0xFFFFFFFF, $l3);
$l12 = ($l0 + 681) & 0xFFFFFFFF;
$l10 = ($l0 + 680) & 0xFFFFFFFF;
$l1 = ((($l7 + 5256) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ($l7 + 8391) & 0xFFFFFFFF;
$l9 = 0;
$t2029 = __loadI64($l7 + 9240);
$l15 = $t2029;
$t2030 = __loadI64($l7 + 9232);
$l16 = $t2030;
$l8 = $l16;
$t2031 = __loadI32($l7 + 9224);
$l17 = $t2031;
$l2 = $l17;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2032 = ($l8 === 0);
if ($t2032) { break 2; }
do {
do {
$t2033 = $l9 & 1;
if ($t2033) { break 1; }
$t2034 = __loadI32($l0 + 3028);
F1010::run(($l7 + 5256) & 0xFFFFFFFF, $l2, $t2034, $l6);
do {
$t2035 = __loadI328U($l7 + 5256);
$t2036 = $t2035;
if ($t2036) { break 1; }
$l9 = 0;
break 3;
} while (false);
__copy($__bloodpdfEngineM, $l14, $l1, 72);
do {
$t2037 = __loadI328U($l10);
$t2038 = ($t2037 !== 1);
if ($t2038) { break 1; }
F136::run($l10);
} while (false);
$l9 = 1;
__storeI328($l10, 1);
__copy($__bloodpdfEngineM, $l12, ($l7 + 8384) & 0xFFFFFFFF, 79);
break 2;
} while (false);
$t2039 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l11 = $t2039;
$t2040 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l9) ? ((__shru64($l11, 56)) & 31) : $t2040), -1);
$t2041 = __ltu64(3, $l11);
if ($t2041) { break 4; }
do {
do {
do {
$t2042 = ($l11 & 0xFFFFFFFF);
if ($t2042 === 0) { break 2; } elseif ($t2042 === 1) { break 7; } elseif ($t2042 === 2) { break 7; } elseif ($t2042 === 3) { break 1; } else { break 2; }
} while (false);
$t2043 = __loadI32($l2);
$t2044 = __loadI32((($l9) ? $l2 : $t2043));
$t2045 = ($t2044 === 1819044198);
if ($t2045) { break 2; }
break 6;
} while (false);
$t2046 = __loadI32($l2);
$t2047 = __loadI328U((($l9) ? $l2 : $t2046));
$t2048 = ($t2047 !== 47);
if ($t2048) { break 5; }
} while (false);
$l9 = 1;
} while (false);
$l8 = __add64($l8, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l17, $l16, $l15);
$l2 = 1;
$t2049 = $l9 & 1;
if ($t2049) { break 2; }
do {
$t2050 = F344::run($l4, 1227208);
$t2051 = $t2050 & 1;
if ($t2051) { break 1; }
$l9 = 0;
$t2052 = F344::run($l4, 1236032);
$t2053 = (($t2052 & 1) === 0);
if ($t2053) { break 210; }
} while (false);
do {
$t2054 = __loadI328U($l10);
$t2055 = ($t2054 !== 1);
if ($t2055) { break 1; }
F136::run($l10);
} while (false);
__storeI328($l10, 0);
$t2056 = __loadI64($l3);
__storeI64($l7 + 8384, $t2056);
$t2057 = __loadI64($l3 + 8);
__storeI64($l7 + 8392, $t2057);
$t2058 = __loadI64($l3 + 16);
$l8 = $t2058;
__storeI64($l7 + 8400, $l8);
do {
do {
$t2059 = ($l8 > 0);
if ($t2059) { break 1; }
$t2060 = ($l8 !== -5764607523034234880);
if ($t2060) { break 2; }
} while (false);
F73::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
do {
$t2061 = __loadI64($l0 + 1896);
$t2062 = ($t2061 < 1);
if ($t2062) { break 1; }
F64::run($l4);
} while (false);
$t2063 = __loadI64($l7 + 8400);
__storeI64($l4 + 16, $t2063);
$t2064 = __loadI64($l7 + 8392);
__storeI64($l4 + 8, $t2064);
$t2065 = __loadI64($l7 + 8384);
__storeI64($l4, $t2065);
break 4;
} while (false);
F65::run(($l7 + 2944) & 0xFFFFFFFF, $l2);
$t2066 = __loadI64($l7 + 2944);
$l63 = $t2066;
$t2067 = __loadI64($l7 + 2952);
$l11 = $t2067;
$t2068 = __loadI64($l7 + 2960);
$l8 = $t2068;
F347::run($l17, $l16, $l15);
__storeI64($l7 + 8400, $l8);
__storeI64($l7 + 8392, $l11);
__storeI64($l7 + 8384, $l63);
do {
do {
$t2069 = F830::run(($l7 + 8384) & 0xFFFFFFFF, 1246304);
$t2070 = $t2069 & 1;
if ($t2070) { break 1; }
F832::run(($l7 + 2928) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$t2071 = __loadI64($l7 + 2936);
$l11 = $t2071;
$t2072 = __loadI64($l7 + 2928);
$l8 = $t2072;
do {
$t2073 = __loadI64($l7 + 8400);
$t2074 = ($t2073 < 1);
if ($t2074) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t2075 = ($l8 === 1);
if ($t2075) { break 2; }
$l2 = 1;
break 3;
} while (false);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11;
$l11 = __add64($l8, -1);
$t2076 = __ltu64($l8, $l11);
if ($t2076) { break 5; }
F67::run(($l7 + 2904) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 0, $l11);
$t2077 = __loadI64($l7 + 2920);
$l8 = $t2077;
__storeI64($l7 + 8840, $l8);
$t2078 = __loadI64($l7 + 2912);
__storeI64($l7 + 8832, $t2078);
$t2079 = __loadI64($l7 + 2904);
__storeI64($l7 + 8824, $t2079);
do {
$t2080 = __loadI64($l7 + 8400);
$t2081 = ($t2080 < 1);
if ($t2081) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
F832::run(($l7 + 2888) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$t2082 = __loadI64($l7 + 2896);
$l15 = $t2082;
$t2083 = __loadI64($l7 + 2888);
$l11 = $t2083;
do {
$t2084 = ($l8 < 1);
if ($t2084) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t2085 = ($l11 !== 1);
if ($t2085) { break 2; }
$t2086 = F375::run(\unpack('e', \pack('q', $l15))[1], 0.0, 100.0);
$l20 = $t2086;
break 3;
} while (false);
$l2 = 0;
$t2087 = F152::run(0.0, \unpack('e', \pack('q', $l11))[1]);
$l20 = $t2087;
break 2;
} while (false);
$l20 = 100.0;
} while (false);
$t2088 = __loadI64($l3 + 16);
$l8 = $t2088;
__storeI64($l7 + 10296, $l8);
$t2089 = __loadI64($l3 + 8);
__storeI64($l7 + 10288, $t2089);
$t2090 = __loadI64($l3);
__storeI64($l7 + 10280, $t2090);
do {
do {
$t2091 = ($l8 > 0);
if ($t2091) { break 1; }
$t2092 = ($l8 !== -5764607523034234880);
if ($t2092) { break 2; }
} while (false);
F73::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
do {
$t2093 = __loadI64($l0 + 1896);
$t2094 = ($t2093 < 1);
if ($t2094) { break 1; }
F64::run($l4);
} while (false);
$t2095 = __loadI64($l7 + 10296);
__storeI64($l4 + 16, $t2095);
$t2096 = __loadI64($l7 + 10288);
__storeI64($l4 + 8, $t2096);
$t2097 = __loadI64($l7 + 10280);
__storeI64($l4, $t2097);
__storeI328($l0 + 3120, $l2);
__storeF64($l0 + 2976, $l20);
} while (false);
$l9 = 1;
break 205;
} while (false);
F45::run(1210956568, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2098 = F21::run($l14, 1052720, 12);
$t2099 = $t2098;
if ($t2099) { break 2; }
$l4 = 1;
break 3;
} while (false);
$t2100 = F21::run($l14, 1055763, 6);
$t2101 = $t2100;
if ($t2101) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 3;
} while (false);
__storeI328($l0 + 3103, $l4);
break 199;
} while (false);
__storeI328($l0 + 3118, 1);
break 198;
} while (false);
__storeI328($l0 + 3118, 0);
break 197;
} while (false);
F818::run($l4, $l8, $l15);
$l8 = __add64($l11, -4);
$t2102 = __ltu64(2, $l8);
if ($t2102) { break 197; }
do {
do {
do {
$t2103 = ($l8 & 0xFFFFFFFF);
if ($t2103 === 0) { break 2; } elseif ($t2103 === 1) { break 200; } elseif ($t2103 === 2) { break 1; } else { break 2; }
} while (false);
$t2104 = F21::run($l14, 1055763, 6);
$t2105 = $t2104;
if ($t2105) { break 199; }
break 2;
} while (false);
$t2106 = __loadI32($l14);
$t2107 = ($t2106 !== 1701736302);
if ($t2107) { break 198; }
} while (false);
$t2108 = __loadI32($l0 + 2600);
$t2109 = __loadI64($l0 + 2608);
$t2110 = __loadI64($l0 + 2616);
F818::run($t2108, $t2109, $t2110);
__storeI64($l0 + 2616, 0);
__storeI64($l0 + 2608, 0);
__storeI64($l0 + 2600, 0);
break 196;
} while (false);
do {
$t2111 = ($l11 !== 4);
if ($t2111) { break 1; }
$t2112 = __loadI32($l14);
$t2113 = ($t2112 !== 1701736302);
if ($t2113) { break 1; }
__storeI328($l0 + 3125, 0);
break 196;
} while (false);
$t2114 = F975::run($l4);
$l8 = $t2114;
$t2115 = (($l8 & 255) !== 1);
if ($t2115) { break 196; }
$l8 = __shru64($l8, 32);
$t2116 = ((((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) > 63);
if ($t2116) { break 196; }
__storeI648($l0 + 3125, $l8);
break 195;
} while (false);
__storeI328($l0 + 3117, 2);
break 194;
} while (false);
__storeI328($l0 + 3117, 1);
break 193;
} while (false);
__storeI328($l0 + 3117, 0);
break 192;
} while (false);
__storeI328($l0 + 3116, 2);
break 191;
} while (false);
__storeI328($l0 + 3116, 1);
break 190;
} while (false);
__storeI328($l0 + 3116, 0);
break 189;
} while (false);
$t2117 = __loadI32($l7 + 3624);
$l2 = $t2117;
do {
$t2118 = ($l11 !== 1);
if ($t2118) { break 1; }
$t2119 = __loadI64($l2 + 16);
$l8 = $t2119;
$t2120 = __loadI64($l2 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
$t2121 = ((($l4) ? ((__shru64($l8, 56)) & 31) : $t2120) !== 4);
if ($t2121) { break 1; }
$t2122 = __loadI32($l2);
$t2123 = __loadI32((($l4) ? $l2 : $t2122));
$t2124 = ($t2123 !== 1701736302);
if ($t2124) { break 1; }
$t2125 = __loadI64($l7 + 3640);
F347::run($l2, 1, $t2125);
__storeI3216($l0 + 3047, 0);
break 189;
} while (false);
$l9 = 0;
$l8 = 0;
$t2126 = __loadI64($l7 + 3640);
$l15 = $t2126;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l2 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2127 = ($l11 === $l8);
if ($t2127) { break 2; }
do {
$t2128 = F63::run(1219224, $l4);
$t2129 = $t2128;
if ($t2129 === 0) { break 4; } elseif ($t2129 === 1) { break 4; } elseif ($t2129 === 2) { break 7; } elseif ($t2129 === 3) { break 5; } elseif ($t2129 === 4) { break 1; } elseif ($t2129 === 5) { break 1; } elseif ($t2129 === 6) { break 1; } else { break 6; }
} while (false);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l2, $l11, $l15);
__storeI328($l0 + 3048, $l9 & 1);
__storeI328($l0 + 3047, $l10 & 1);
break 194;
} while (false);
$l8 = __add64($l8, 1);
$l9 = 1;
break 4;
} while (false);
$l8 = __add64($l8, 1);
$l9 = 1;
continue 4;
} while (false);
F347::run($l2, $l11, $l15);
break 188;
} while (false);
$l8 = __add64($l8, 1);
} while (false);
$l10 = 1;
continue 1;
}
} while (false);
do {
$t2130 = ($l11 !== 4);
if ($t2130) { break 1; }
$t2131 = __loadI32($l14);
$t2132 = ($t2131 !== 1869903201);
if ($t2132) { break 1; }
__storeI3216($l0 + 3045, 0);
break 188;
} while (false);
F970::run(($l7 + 3672) & 0xFFFFFFFF, $l4, 44);
$l11 = 0;
$t2133 = __loadI32($l7 + 3672);
$l10 = $t2133;
do {
$t2134 = __loadI64($l7 + 3680);
$l16 = $t2134;
$t2135 = ($l16 !== 0);
if ($t2135) { break 1; }
$t2136 = __loadI64($l7 + 3688);
F347::run($l10, 0, $t2136);
break 189;
} while (false);
$l12 = 0;
$t2137 = __loadI64($l7 + 3688);
$l63 = $t2137;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l10 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l2 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t2138 = ($l16 === $l11);
if ($t2138) { break 1; }
F65::run(($l7 + 2864) & 0xFFFFFFFF, $l4);
$t2139 = __loadI64($l7 + 2880);
$l8 = $t2139;
__storeI64($l7 + 3664, $l8);
$t2140 = __loadI64($l7 + 2872);
$l15 = $t2140;
__storeI64($l7 + 3656, $l15);
$t2141 = __loadI64($l7 + 2864);
__storeI64($l7 + 3648, $t2141);
do {
$t2142 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l15) === 0))) === 0);
if ($t2142) { break 1; }
do {
$t2143 = ($l8 < 1);
if ($t2143) { break 1; }
F64::run(($l7 + 3648) & 0xFFFFFFFF);
} while (false);
F347::run($l10, $l16, $l63);
break 191;
} while (false);
$t2144 = F386::run(1219152, ($l7 + 3648) & 0xFFFFFFFF);
$t2145 = $t2144 & 1;
if ($t2145) { break 2; }
$t2146 = F386::run(1218984, ($l7 + 3648) & 0xFFFFFFFF);
$l9 = $t2146;
$t2147 = ($l8 >= 1);
if ($t2147) { break 3; }
break 4;
} while (false);
F347::run($l10, $l16, $l63);
__storeI328($l0 + 3046, $l12 & 1);
__storeI328($l0 + 3045, $l2 & 1);
break 192;
} while (false);
$l11 = __add64($l11, 1);
$l12 = 1;
$t2148 = ($l8 < 1);
if ($t2148) { continue 4; }
F64::run(($l7 + 3648) & 0xFFFFFFFF);
continue 4;
} while (false);
F64::run(($l7 + 3648) & 0xFFFFFFFF);
} while (false);
$l11 = __add64($l11, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = $l9 | $l2;
continue 1;
}
break;
}
} while (false);
$t2149 = __loadI6432U($l4);
F85::run($t2149);
} while (false);
$t2150 = __loadI64($l2 + 16);
__storeI64($l4 + 16, $t2150);
$t2151 = __loadI64($l2 + 8);
__storeI64($l4 + 8, $t2151);
$t2152 = __loadI64($l2);
__storeI64($l4, $t2152);
break 185;
} while (false);
$l12 = 1;
$l14 = 0;
$l8 = 0;
$t2153 = __loadI64($l7 + 3744);
$l15 = $t2153;
$l2 = 0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2154 = ($l11 === $l8);
if ($t2154) { break 2; }
$t2155 = F1011::run($l4);
$l9 = $t2155 & 255;
$t2156 = ($l9 === 3);
if ($t2156) { break 3; }
$l8 = __add64($l8, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l10 = $l2 & 1;
$l2 = 1;
$l12 = $l9;
$t2157 = ($l10 === 0);
if ($t2157) { continue 1; }
break 4;
}
} while (false);
F347::run($l1, $l11, $l15);
$t2158 = ((($l2 | $l14) & 1) === 0);
if ($t2158) { break 183; }
__storeI328($l0 + 3043, $l12);
__storeF64($l0 + 2800, $l20);
break 187;
} while (false);
F1026::run(($l7 + 2848) & 0xFFFFFFFF, $l4, $l6);
$t2159 = __loadI64($l7 + 2848);
$t2160 = ($t2159 !== 1);
if ($t2160) { break 1; }
$l8 = __add64($l8, 1);
$t2161 = __loadI64($l7 + 2856);
$l20 = \unpack('e', \pack('q', $t2161))[1];
$l4 = $l14 | ((int)(($l20 < (0.0))));
$l14 = 1;
$t2162 = (($l4 & 1) === 0);
if ($t2162) { continue 2; }
} while (false);
break;
}
F347::run($l1, $l11, $l15);
break 181;
} while (false);
$t2163 = __loadI64($l7 + 8840);
F347::run($l4, $l8, $t2163);
break 184;
} while (false);
do {
$t2164 = ($l11 !== 4);
if ($t2164) { break 1; }
$t2165 = __loadI32($l14);
$t2166 = ($t2165 !== 1869903201);
if ($t2166) { break 1; }
__storeI32($l0 + 3015, 0);
__storeI328($l0 + 3014, 0);
break 183;
} while (false);
$t2167 = __loadI32($l0 + 3028);
$t2168 = F1044::run($l3, $t2167);
$l8 = $t2168;
$t2169 = (($l8 & 255) !== 1);
if ($t2169) { break 183; }
__storeI328($l0 + 3014, 1);
__storeI6432($l0 + 3015, __shru64($l8, 8));
break 182;
} while (false);
do {
$t2170 = ($l11 !== 4);
if ($t2170) { break 1; }
$t2171 = __loadI32($l14);
$t2172 = ($t2171 !== 1701736302);
if ($t2172) { break 1; }
do {
$t2173 = __loadI64($l0 + 2016);
$t2174 = ($t2173 < 1);
if ($t2174) { break 1; }
F64::run(($l0 + 2000) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2004, 0);
__storeI32($l0 + 2000, 1097374);
__storeI64($l0 + 2012, 0);
__storeI32($l0 + 2020, 0);
break 182;
} while (false);
F1004::run(($l7 + 2520) & 0xFFFFFFFF, $l3, 0);
$t2175 = __loadI64($l7 + 2536);
$l8 = $t2175;
__storeI64($l7 + 3768, $l8);
$t2176 = __loadI64($l7 + 2528);
$l11 = $t2176;
__storeI64($l7 + 3760, $l11);
$t2177 = __loadI64($l7 + 2520);
__storeI64($l7 + 3752, $t2177);
do {
$t2178 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11) === 0);
if ($t2178) { break 1; }
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
do {
$t2179 = __loadI64($l0 + 2016);
$t2180 = ($t2179 < 1);
if ($t2180) { break 1; }
F64::run($l4);
} while (false);
$t2181 = __loadI64($l7 + 3768);
__storeI64($l4 + 16, $t2181);
$t2182 = __loadI64($l7 + 3760);
__storeI64($l4 + 8, $t2182);
$t2183 = __loadI64($l7 + 3752);
__storeI64($l4, $t2183);
break 182;
} while (false);
$t2184 = ($l8 < 1);
if ($t2184) { break 177; }
F64::run(($l7 + 3752) & 0xFFFFFFFF);
break 178;
} while (false);
__storeI328($l0 + 3114, 0);
break 180;
} while (false);
__storeI328($l0 + 3114, 1);
break 179;
} while (false);
do {
$t2185 = ($l11 !== 4);
if ($t2185) { break 1; }
$t2186 = __loadI32($l14);
$t2187 = ($t2186 !== 1701736302);
if ($t2187) { break 1; }
__storeI328($l0 + 3112, 0);
__storeI32($l0 + 3008, 0);
break 179;
} while (false);
F832::run(($l7 + 2504) & 0xFFFFFFFF, $l4);
$t2188 = __loadI64($l7 + 2504);
$t2189 = ($t2188 !== 1);
if ($t2189) { break 179; }
$t2190 = __loadF64($l7 + 2512);
$l20 = $t2190;
$t2191 = (((int)(($l20 >= (1.0)))) === 0);
if ($t2191) { break 179; }
$t2192 = ((__ftrunc($l20)) != $l20);
if ($t2192) { break 179; }
__storeI328($l0 + 3112, (int)(($l12 === 169)));
__storeI32($l0 + 3008, __sat_u32($l20));
break 178;
} while (false);
$l9 = 0;
$l8 = 0;
$t2193 = __loadI64($l7 + 3792);
$l16 = $t2193;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __mul32((($l8 & 0xFFFFFFFF)), 24);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2194 = ($l15 === $l8);
if ($t2194) { break 2; }
do {
$l2 = ($l10 + $l4) & 0xFFFFFFFF;
$t2195 = F386::run(1219200, $l2);
$t2196 = $t2195 & 1;
if ($t2196) { break 1; }
F347::run($l10, $l15, $l16);
break 178;
} while (false);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$t2197 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l11 = $t2197;
$t2198 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l2) ? ((__shru64($l11, 56)) & 31) : $t2198), -4);
$t2199 = __ltu64(1, $l11);
if ($t2199) { continue 1; }
break;
}
$l4 = ((($l10 + $l4) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
do {
do {
$t2200 = ($l11 & 0xFFFFFFFF);
if ($t2200 === 0) { break 2; } elseif ($t2200 === 1) { break 1; } else { break 2; }
} while (false);
$t2201 = __loadI32($l4);
$t2202 = F21::run(($l2) ? $l4 : $t2201, 1051663, 5);
$l12 = ((int)(($t2202 === 0))) | $l12;
continue 3;
} while (false);
$t2203 = __loadI32($l4);
$t2204 = __loadI32((($l2) ? $l4 : $t2203));
$l9 = ((int)(($t2204 === 1802658148))) | $l9;
continue 2;
} while (false);
break;
}
F347::run($l10, $l15, $l16);
__storeI328($l0 + 3119, ($l9 & ($l12 ^ 4294967295)) & 1);
break 177;
} while (false);
F65::run(($l7 + 2480) & 0xFFFFFFFF, $l4);
$t2205 = __loadI64($l7 + 2496);
$l16 = $t2205;
__storeI64($l7 + 3888, $l16);
$t2206 = __loadI64($l7 + 2488);
__storeI64($l7 + 3880, $t2206);
$t2207 = __loadI64($l7 + 2480);
__storeI64($l7 + 3872, $t2207);
F829::run(($l7 + 2456) & 0xFFFFFFFF, ($l7 + 3872) & 0xFFFFFFFF);
$t2208 = __loadI64($l7 + 2472);
$l11 = $t2208;
__storeI64($l7 + 3864, $l11);
$t2209 = __loadI64($l7 + 2464);
$l15 = $t2209;
__storeI64($l7 + 3856, $l15);
$t2210 = __loadI32($l7 + 2460);
__storeI32($l7 + 3852, $t2210);
$t2211 = __loadI32($l7 + 2456);
$l9 = $t2211;
__storeI32($l7 + 3848, $l9);
$l2 = 0;
do {
$l10 = (int)(($l11 < -6917529027641081856));
$t2212 = ((($l10) ? ((__shru64($l11, 56)) & 31) : $l15) !== 4);
if ($t2212) { break 1; }
$t2213 = __loadI32((($l10) ? (($l7 + 3848) & 0xFFFFFFFF) : $l9));
$l2 = (int)(($t2213 === 1701736302));
} while (false);
do {
$t2214 = ($l11 < 1);
if ($t2214) { break 1; }
F64::run(($l7 + 3848) & 0xFFFFFFFF);
} while (false);
do {
do {
$t2215 = ($l2 === 0);
if ($t2215) { break 1; }
do {
$t2216 = ($l16 < 1);
if ($t2216) { break 1; }
F64::run(($l7 + 3872) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 3828, 0);
__storeI32($l7 + 3824, 1097374);
__storeI64($l7 + 3836, 0);
__storeI32($l7 + 3844, 0);
break 2;
} while (false);
$t2217 = __loadI64($l7 + 3888);
__storeI64($l7 + 3840, $t2217);
$t2218 = __loadI64($l7 + 3880);
__storeI64($l7 + 3832, $t2218);
$t2219 = __loadI64($l7 + 3872);
__storeI64($l7 + 3824, $t2219);
} while (false);
do {
do {
$t2220 = ($l8 !== 2);
if ($t2220) { break 1; }
F65::run(($l7 + 2432) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t2221 = __loadI64($l7 + 2448);
$l8 = $t2221;
__storeI64($l7 + 3240, $l8);
$t2222 = __loadI64($l7 + 2440);
__storeI64($l7 + 3232, $t2222);
$t2223 = __loadI64($l7 + 2432);
__storeI64($l7 + 3224, $t2223);
$t2224 = __loadI64($l7 + 3912);
F347::run($l4, 2, $t2224);
F829::run(($l7 + 2408) & 0xFFFFFFFF, ($l7 + 3224) & 0xFFFFFFFF);
$t2225 = __loadI64($l7 + 2424);
$l11 = $t2225;
__storeI64($l7 + 3816, $l11);
$t2226 = __loadI64($l7 + 2416);
__storeI64($l7 + 3808, $t2226);
$t2227 = __loadI64($l7 + 2408);
__storeI64($l7 + 3800, $t2227);
do {
$t2228 = ($l8 < 1);
if ($t2228) { break 1; }
F64::run(($l7 + 3224) & 0xFFFFFFFF);
} while (false);
$t2229 = F63::run(1219320, ($l7 + 3800) & 0xFFFFFFFF);
$l2 = $t2229;
do {
$t2230 = ($l11 < 1);
if ($t2230) { break 1; }
F64::run(($l7 + 3800) & 0xFFFFFFFF);
} while (false);
$t2231 = ($l2 < 3);
if ($t2231) { break 2; }
$t2232 = __loadI64($l7 + 3840);
$t2233 = ($t2232 >= 1);
if ($t2233) { break 172; }
break 174;
} while (false);
$t2234 = __loadI64($l7 + 3912);
F347::run($l4, 1, $t2234);
$l2 = 0;
} while (false);
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
do {
$t2235 = __loadI64($l0 + 2496);
$t2236 = ($t2235 < 1);
if ($t2236) { break 1; }
F64::run($l4);
} while (false);
$t2237 = __loadI64($l7 + 3840);
__storeI64($l4 + 16, $t2237);
$t2238 = __loadI64($l7 + 3832);
__storeI64($l4 + 8, $t2238);
$t2239 = __loadI64($l7 + 3824);
__storeI64($l4, $t2239);
__storeI328($l0 + 3108, $l2);
break 176;
} while (false);
$t2240 = __loadI32($l14);
$t2241 = ($t2240 !== 1701736302);
if ($t2241) { break 1; }
do {
$t2242 = __loadI64($l0 + 2496);
$t2243 = ($t2242 < 1);
if ($t2243) { break 1; }
F64::run(($l0 + 2480) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2484, 0);
__storeI32($l0 + 2480, 1097374);
__storeI64($l0 + 2492, 0);
__storeI32($l0 + 2500, 0);
break 175;
} while (false);
F65::run(($l7 + 2384) & 0xFFFFFFFF, $l3);
$t2244 = __loadI64($l7 + 2400);
$l8 = $t2244;
__storeI64($l7 + 3936, $l8);
$t2245 = __loadI64($l7 + 2392);
$l11 = $t2245;
__storeI64($l7 + 3928, $l11);
$t2246 = __loadI64($l7 + 2384);
__storeI64($l7 + 3920, $t2246);
do {
$t2247 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11) === 0))) === 0);
if ($t2247) { break 1; }
$t2248 = ($l8 < 1);
if ($t2248) { break 176; }
F64::run(($l7 + 3920) & 0xFFFFFFFF);
break 176;
} while (false);
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
do {
$t2249 = __loadI64($l0 + 2496);
$t2250 = ($t2249 < 1);
if ($t2250) { break 1; }
F64::run($l4);
} while (false);
$t2251 = __loadI64($l7 + 3936);
__storeI64($l4 + 16, $t2251);
$t2252 = __loadI64($l7 + 3928);
__storeI64($l4 + 8, $t2252);
$t2253 = __loadI64($l7 + 3920);
__storeI64($l4, $t2253);
break 174;
} while (false);
__storeI328($l0 + 3108, 2);
break 173;
} while (false);
__storeI328($l0 + 3108, 1);
break 172;
} while (false);
__storeI328($l0 + 3108, 0);
break 171;
} while (false);
do {
do {
$t2254 = ($l11 !== 4);
if ($t2254) { break 1; }
$t2255 = __loadI32($l14);
$t2256 = ($t2255 === 1701736302);
if ($t2256) { break 2; }
$t2257 = __loadI32($l14);
$t2258 = ($t2257 !== 1869903201);
if ($t2258) { break 1; }
__storeI328($l0 + 3107, 0);
$t2259 = __loadI32($l0 + 2456);
$t2260 = __loadI64($l0 + 2464);
$t2261 = __loadI64($l0 + 2472);
F347::run($t2259, $t2260, $t2261);
__storeI64($l0 + 2472, 0);
__storeI64($l0 + 2464, 0);
__storeI64($l0 + 2456, 0);
break 172;
} while (false);
F1017::run(($l7 + 3968) & 0xFFFFFFFF, $l3);
$t2262 = __loadI64($l7 + 3984);
$l16 = $t2262;
$t2263 = __loadI64($l7 + 3976);
$l15 = $t2263;
$t2264 = __loadI32($l7 + 3968);
$l10 = $t2264;
do {
$t2265 = __loadI328U($l7 + 3992);
$t2266 = $t2265;
if ($t2266) { break 1; }
F818::run($l10, $l15, $l16);
break 173;
} while (false);
__storeI64($l7 + 3960, 0);
__storeI64($l7 + 3952, 0);
__storeI64($l7 + 3944, 0);
$l8 = $l15;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t2267 = ($l8 === 0);
if ($t2267) { break 1; }
do {
$t2268 = __loadI328U($l4);
$t2269 = $t2268;
if ($t2269) { break 1; }
$t2270 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
$l11 = $t2270;
__storeI64($l7 + 3032, $l11);
$t2271 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
__storeI64($l7 + 3024, $t2271);
$t2272 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
__storeI64($l7 + 3016, $t2272);
$t2273 = ($l11 > 0);
if ($t2273) { break 3; }
$t2274 = ($l11 === -5764607523034234880);
if ($t2274) { break 3; }
break 4;
} while (false);
F818::run($l10, $l15, $l16);
$t2275 = __loadI32($l7 + 3944);
$t2276 = __loadI64($l7 + 3952);
$t2277 = __loadI64($l7 + 3960);
F347::run($t2275, $t2276, $t2277);
break 176;
} while (false);
F818::run($l10, $l15, $l16);
do {
$t2278 = __loadI64($l7 + 3952);
$l8 = $t2278;
$t2279 = __ltu64(1, $l8);
if ($t2279) { break 1; }
$t2280 = __loadI32($l7 + 3944);
$t2281 = __loadI64($l7 + 3960);
F347::run($t2280, $l8, $t2281);
break 176;
} while (false);
do {
$t2282 = (($l8 & 1) === 0);
if ($t2282) { break 1; }
$t2283 = __loadI32($l7 + 3944);
$t2284 = __loadI64($l7 + 3960);
F347::run($t2283, $l8, $t2284);
break 176;
} while (false);
__storeI328($l0 + 3107, 0);
$t2285 = __loadI32($l0 + 2456);
$t2286 = __loadI64($l0 + 2464);
$t2287 = __loadI64($l0 + 2472);
F347::run($t2285, $t2286, $t2287);
$t2288 = __loadI64($l7 + 3960);
__storeI64($l0 + 2472, $t2288);
$t2289 = __loadI64($l7 + 3952);
__storeI64($l0 + 2464, $t2289);
$t2290 = __loadI64($l7 + 3944);
__storeI64($l0 + 2456, $t2290);
break 174;
} while (false);
F73::run(($l7 + 3016) & 0xFFFFFFFF);
} while (false);
$t2291 = F74::run(($l7 + 3944) & 0xFFFFFFFF, 24, 495802353);
$l2 = $t2291;
$t2292 = __loadI64($l7 + 3032);
__storeI64($l2 + 16, $t2292);
$t2293 = __loadI64($l7 + 3024);
__storeI64($l2 + 8, $t2293);
$t2294 = __loadI64($l7 + 3016);
__storeI64($l2, $t2294);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l0 + 3107, 1);
$t2295 = __loadI32($l0 + 2456);
$t2296 = __loadI64($l0 + 2464);
$t2297 = __loadI64($l0 + 2472);
F347::run($t2295, $t2296, $t2297);
__storeI64($l0 + 2472, 0);
__storeI64($l0 + 2464, 0);
__storeI64($l0 + 2456, 0);
break 170;
} while (false);
__storeI328($l0 + 3096, 1);
break 169;
} while (false);
__storeI328($l0 + 3096, 0);
break 168;
} while (false);
__storeI328($l0 + 3095, 1);
break 167;
} while (false);
__storeI328($l0 + 3095, 0);
break 166;
} while (false);
__storeI328($l0 + 3111, 1);
break 165;
} while (false);
__storeI328($l0 + 3111, 0);
break 164;
} while (false);
__storeI328($l0 + 3081, 1);
break 163;
} while (false);
__storeI328($l0 + 3081, 0);
break 162;
} while (false);
do {
do {
do {
do {
do {
$t2298 = F1033::run($l4);
$l2 = $t2298 & 255;
$t2299 = ($l2 === 10);
if ($t2299) { break 1; }
$t2300 = __ltu64(1, $l8);
if ($t2300) { break 3; }
break 2;
} while (false);
$t2301 = __loadI64($l7 + 4040);
F347::run($l4, $l8, $t2301);
break 166;
} while (false);
$t2302 = __loadI64($l4 + 16);
$l11 = $t2302;
__storeI64($l7 + 3456, $l11);
$t2303 = __loadI64($l4 + 8);
__storeI64($l7 + 3448, $t2303);
$t2304 = __loadI64($l4);
__storeI64($l7 + 3440, $t2304);
$t2305 = ($l11 > 0);
if ($t2305) { break 2; }
$t2306 = ($l11 !== -5764607523034234880);
if ($t2306) { break 3; }
break 2;
} while (false);
$t2307 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l11 = $t2307;
__storeI64($l7 + 3456, $l11);
$t2308 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 3448, $t2308);
$t2309 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 3440, $t2309);
$t2310 = ($l11 > 0);
if ($t2310) { break 1; }
$t2311 = ($l11 !== -5764607523034234880);
if ($t2311) { break 2; }
} while (false);
F73::run(($l7 + 3440) & 0xFFFFFFFF);
} while (false);
$t2312 = __loadI64($l7 + 3456);
__storeI64($l7 + 4016, $t2312);
$t2313 = __loadI64($l7 + 3448);
__storeI64($l7 + 4008, $t2313);
$t2314 = __loadI64($l7 + 3440);
__storeI64($l7 + 4000, $t2314);
$t2315 = F61::run(($l7 + 4000) & 0xFFFFFFFF);
$l10 = $t2315 & 255;
do {
$t2316 = __loadI64($l7 + 4016);
$t2317 = ($t2316 < 1);
if ($t2317) { break 1; }
F64::run(($l7 + 4000) & 0xFFFFFFFF);
} while (false);
$t2318 = __loadI64($l7 + 4040);
F347::run($l4, $l8, $t2318);
$t2319 = ($l10 === 12);
if ($t2319) { break 162; }
__storeI328($l0 + 3072, $l10);
__storeI328($l0 + 3090, $l2);
break 161;
} while (false);
$t2320 = __loadI32($l14);
$t2321 = ($t2320 === 1701736302);
if ($t2321) { break 3; }
break 6;
} while (false);
$t2322 = __loadI6432U((($l14 + 2) & 0xFFFFFFFF));
$t2323 = __loadI6432U($l14);
$t2324 = ((($t2322 << (32 & 63)) | $t2323) !== 7809643567067066222);
if ($t2324) { break 5; }
break 4;
} while (false);
$t2325 = F21::run($l14, 1052940, 19);
$t2326 = $t2325;
if ($t2326) { break 4; }
} while (false);
$l9 = 1;
__storeI328($l0 + 3102, 1);
break 158;
} while (false);
$t2327 = F21::run($l14, 1052943, 16);
$t2328 = $t2327;
if ($t2328) { break 2; }
} while (false);
__storeI328($l0 + 3102, 0);
break 155;
} while (false);
__storeI328($l0 + 3102, 2);
break 154;
} while (false);
F1047::run(($l7 + 4048) & 0xFFFFFFFF, $l3, $l6);
$t2329 = __loadI328U($l7 + 4048);
$t2330 = ($t2329 !== 1);
if ($t2330) { break 145; }
$l2 = ($l7 + 4056) & 0xFFFFFFFF;
$l9 = ((($l7 + 4048) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = $l5 & (((int)(($l12 === 151))) | (((int)(($l12 === 146))) | ((int)(($l12 === 148)))));
$l4 = ($l10) ? $l2 : $l9;
$l2 = ($l10) ? $l9 : $l2;
do {
do {
do {
do {
do {
do {
$t2331 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t2331 === 0) { break 1; } elseif ($t2331 === 1) { break 2; } elseif ($t2331 === 2) { break 3; } elseif ($t2331 === 3) { break 4; } elseif ($t2331 === 4) { break 6; } elseif ($t2331 === 5) { break 5; } else { break 6; }
} while (false);
$t2332 = __loadI64($l2 + 16);
__storeI64($l0 + 1680, $t2332);
$t2333 = __loadI64($l2 + 8);
__storeI64($l0 + 1672, $t2333);
$t2334 = __loadI64($l2);
__storeI64($l0 + 1664, $t2334);
$t2335 = __loadI64($l4);
__storeI64($l0 + 1616, $t2335);
$t2336 = __loadI64($l4 + 8);
__storeI64($l0 + 1624, $t2336);
$t2337 = __loadI64($l4 + 16);
__storeI64($l0 + 1632, $t2337);
break 158;
} while (false);
$t2338 = __loadI64($l2 + 16);
__storeI64($l0 + 1608, $t2338);
$t2339 = __loadI64($l2 + 8);
__storeI64($l0 + 1600, $t2339);
$t2340 = __loadI64($l2);
__storeI64($l0 + 1592, $t2340);
$t2341 = __loadI64($l4);
__storeI64($l0 + 1640, $t2341);
$t2342 = __loadI64($l4 + 8);
__storeI64($l0 + 1648, $t2342);
$t2343 = __loadI64($l4 + 16);
__storeI64($l0 + 1656, $t2343);
break 157;
} while (false);
$t2344 = __loadI64($l2 + 16);
__storeI64($l0 + 1776, $t2344);
$t2345 = __loadI64($l2 + 8);
__storeI64($l0 + 1768, $t2345);
$t2346 = __loadI64($l2);
__storeI64($l0 + 1760, $t2346);
$t2347 = __loadI64($l4);
__storeI64($l0 + 1712, $t2347);
$t2348 = __loadI64($l4 + 8);
__storeI64($l0 + 1720, $t2348);
$t2349 = __loadI64($l4 + 16);
__storeI64($l0 + 1728, $t2349);
break 156;
} while (false);
$t2350 = __loadI64($l2 + 16);
__storeI64($l0 + 1704, $t2350);
$t2351 = __loadI64($l2 + 8);
__storeI64($l0 + 1696, $t2351);
$t2352 = __loadI64($l2);
__storeI64($l0 + 1688, $t2352);
$t2353 = __loadI64($l4);
__storeI64($l0 + 1736, $t2353);
$t2354 = __loadI64($l4 + 8);
__storeI64($l0 + 1744, $t2354);
$t2355 = __loadI64($l4 + 16);
__storeI64($l0 + 1752, $t2355);
break 155;
} while (false);
$t2356 = __loadI64($l2 + 16);
__storeI64($l0 + 1440, $t2356);
$t2357 = __loadI64($l2 + 8);
__storeI64($l0 + 1432, $t2357);
$t2358 = __loadI64($l2);
__storeI64($l0 + 1424, $t2358);
$t2359 = __loadI64($l4);
__storeI64($l0 + 1376, $t2359);
$t2360 = __loadI64($l4 + 8);
__storeI64($l0 + 1384, $t2360);
$t2361 = __loadI64($l4 + 16);
__storeI64($l0 + 1392, $t2361);
break 154;
} while (false);
$t2362 = __loadI64($l2 + 16);
__storeI64($l0 + 1368, $t2362);
$t2363 = __loadI64($l2 + 8);
__storeI64($l0 + 1360, $t2363);
$t2364 = __loadI64($l2);
__storeI64($l0 + 1352, $t2364);
$t2365 = __loadI64($l4);
__storeI64($l0 + 1400, $t2365);
$t2366 = __loadI64($l4 + 8);
__storeI64($l0 + 1408, $t2366);
$t2367 = __loadI64($l4 + 16);
__storeI64($l0 + 1416, $t2367);
break 153;
} while (false);
$t2368 = F975::run($l4);
$l8 = $t2368;
$t2369 = (($l8 & 255) !== 1);
if ($t2369) { break 153; }
$l4 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t2370 = (__s32($l4) < __s32(1));
if ($t2370) { break 153; }
do {
$t2371 = ($l12 !== 143);
if ($t2371) { break 1; }
__storeI32($l0 + 2996, $l4);
break 153;
} while (false);
__storeI32($l0 + 3000, $l4);
break 152;
} while (false);
F65::run(($l7 + 2120) & 0xFFFFFFFF, $l3);
$t2372 = __loadI64($l7 + 2136);
$l8 = $t2372;
__storeI64($l7 + 5272, $l8);
$t2373 = __loadI64($l7 + 2128);
__storeI64($l7 + 5264, $t2373);
$t2374 = __loadI64($l7 + 2120);
__storeI64($l7 + 5256, $t2374);
F829::run(($l7 + 2096) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$t2375 = __loadI64($l7 + 2112);
$l11 = $t2375;
__storeI64($l7 + 8400, $l11);
$t2376 = __loadI64($l7 + 2104);
__storeI64($l7 + 8392, $t2376);
$t2377 = __loadI64($l7 + 2096);
__storeI64($l7 + 8384, $t2377);
do {
$t2378 = ($l8 < 1);
if ($t2378) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$t2379 = F63::run(1224480, ($l7 + 8384) & 0xFFFFFFFF);
$l4 = $t2379;
do {
$t2380 = ($l11 < 1);
if ($t2380) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t2381 = ($l4 >= 11);
if ($t2381) { break 152; }
$t2382 = __loadI328U($l4 + 1224504);
$l4 = $t2382;
do {
$t2383 = ($l12 > 138);
if ($t2383) { break 1; }
__storeI328($l0 + 3082, $l4);
break 152;
} while (false);
do {
$t2384 = ($l12 > 140);
if ($t2384) { break 1; }
__storeI328($l0 + 3083, $l4);
break 152;
} while (false);
__storeI328($l0 + 3084, $l4);
break 151;
} while (false);
__storeI328($l0 + 3080, 0);
break 150;
} while (false);
__storeI328($l0 + 3080, 1);
break 149;
} while (false);
$t2385 = ($l8 === 0);
if ($t2385) { break 149; }
F85::run($l4);
break 149;
} while (false);
$t2386 = __loadF64($l4);
__storeF64($l0 + 2904, $t2386);
$t2387 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l20 = $t2387;
do {
$t2388 = ($l8 === 0);
if ($t2388) { break 1; }
F85::run($l4);
} while (false);
__storeF64($l0 + 2912, $l20);
$l9 = 1;
break 148;
} while (false);
$t2389 = __loadF64($l4);
$l20 = $t2389;
__storeF64($l0 + 2904, $l20);
do {
$t2390 = ($l8 === 0);
if ($t2390) { break 1; }
F85::run($l4);
} while (false);
__storeF64($l0 + 2912, $l20);
$l9 = 1;
break 147;
} while (false);
__storeI328($l0 + 3079, 0);
$l9 = 1;
break 146;
} while (false);
__storeI328($l0 + 3079, 1);
$l9 = 1;
break 145;
} while (false);
__storeI64($l7 + 5256, 0);
__storeI64($l7 + 5264, 0);
__storeI64($l7 + 5272, 0);
F65::run(($l7 + 2056) & 0xFFFFFFFF, $l3);
$t2391 = __loadI64($l7 + 2072);
$l11 = $t2391;
__storeI64($l7 + 8400, $l11);
$t2392 = __loadI64($l7 + 2064);
$l16 = $t2392;
__storeI64($l7 + 8392, $l16);
$t2393 = __loadI64($l7 + 2056);
__storeI64($l7 + 8384, $t2393);
F829::run(($l7 + 2032) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$t2394 = __loadI64($l7 + 2048);
$l8 = $t2394;
__storeI64($l7 + 10296, $l8);
$t2395 = __loadI64($l7 + 2040);
$l15 = $t2395;
__storeI64($l7 + 10288, $l15);
$t2396 = __loadI32($l7 + 2036);
__storeI32($l7 + 10284, $t2396);
$t2397 = __loadI32($l7 + 2032);
$l2 = $t2397;
__storeI32($l7 + 10280, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t2398 = ((($l9) ? ((__shru64($l8, 56)) & 31) : $l15) !== 4);
if ($t2398) { break 1; }
$t2399 = __loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t2399 === 1701736302));
} while (false);
do {
$t2400 = ($l8 < 1);
if ($t2400) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t2401 = $l4;
if ($t2401) { break 1; }
$t2402 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l16) !== 0);
if ($t2402) { break 2; }
} while (false);
do {
$t2403 = ($l11 < 1);
if ($t2403) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 4176, 0);
__storeI64($l7 + 4168, 0);
__storeI64($l7 + 4160, 0);
break 2;
} while (false);
F879::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
do {
$t2404 = ($l11 < 1);
if ($t2404) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$l10 = (int)(($l12 === 133));
$t2405 = __loadI32($l7 + 8824);
$l9 = $t2405;
$t2406 = __loadI64($l7 + 8832);
$l15 = $t2406;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2407 = !__ltu64($l8, $l15);
if ($t2407) { break 2; }
$l4 = ($l9 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t2408 = __loadI64($l4 + 16);
$l11 = $t2408;
__storeI64($l7 + 9240, $l11);
$t2409 = __loadI64($l4 + 8);
__storeI64($l7 + 9232, $t2409);
$t2410 = __loadI64($l4);
__storeI64($l7 + 9224, $t2410);
do {
do {
$t2411 = ($l11 > 0);
if ($t2411) { break 1; }
$t2412 = ($l11 !== -5764607523034234880);
if ($t2412) { break 2; }
} while (false);
F73::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
do {
$l11 = __add64($l8, 1);
$t2413 = __ltu64($l11, $l15);
if ($t2413) { break 1; }
$l2 = $l10;
break 2;
} while (false);
$l2 = $l10;
$t2414 = F975::run(($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l16 = $t2414;
$t2415 = (($l16 & 255) !== 1);
if ($t2415) { break 1; }
$l11 = __add64($l8, 2);
$l2 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
} while (false);
$t2416 = F68::run(($l7 + 5256) & 0xFFFFFFFF, 32, 1834559415);
$l4 = $t2416;
__storeI32($l4 + 24, $l2);
$t2417 = __loadI64($l7 + 9240);
__storeI64($l4 + 16, $t2417);
$t2418 = __loadI64($l7 + 9232);
__storeI64($l4 + 8, $t2418);
$t2419 = __loadI64($l7 + 9224);
__storeI64($l4, $t2419);
$l8 = $l11;
continue 1;
}
} while (false);
$t2420 = __loadI64($l7 + 8840);
F347::run($l9, $l15, $t2420);
$t2421 = __loadI64($l7 + 5272);
__storeI64($l7 + 4176, $t2421);
$t2422 = __loadI64($l7 + 5264);
__storeI64($l7 + 4168, $t2422);
$t2423 = __loadI64($l7 + 5256);
__storeI64($l7 + 4160, $t2423);
} while (false);
do {
$t2424 = ($l12 !== 132);
if ($t2424) { break 1; }
$t2425 = __loadI32($l0 + 2384);
$t2426 = __loadI64($l0 + 2392);
$t2427 = __loadI64($l0 + 2400);
F1048::run($t2425, $t2426, $t2427);
$t2428 = __loadI64($l7 + 4176);
__storeI64($l0 + 2400, $t2428);
$t2429 = __loadI64($l7 + 4168);
__storeI64($l0 + 2392, $t2429);
$t2430 = __loadI64($l7 + 4160);
__storeI64($l0 + 2384, $t2430);
$l9 = 1;
break 145;
} while (false);
do {
$t2431 = ($l12 !== 133);
if ($t2431) { break 1; }
$t2432 = __loadI32($l0 + 2432);
$t2433 = __loadI64($l0 + 2440);
$t2434 = __loadI64($l0 + 2448);
F1048::run($t2432, $t2433, $t2434);
$t2435 = __loadI64($l7 + 4176);
__storeI64($l0 + 2448, $t2435);
$t2436 = __loadI64($l7 + 4168);
__storeI64($l0 + 2440, $t2436);
$t2437 = __loadI64($l7 + 4160);
__storeI64($l0 + 2432, $t2437);
$l9 = 1;
break 145;
} while (false);
$t2438 = __loadI32($l0 + 2408);
$t2439 = __loadI64($l0 + 2416);
$t2440 = __loadI64($l0 + 2424);
F1048::run($t2438, $t2439, $t2440);
$t2441 = __loadI64($l7 + 4176);
__storeI64($l0 + 2424, $t2441);
$t2442 = __loadI64($l7 + 4168);
__storeI64($l0 + 2416, $t2442);
$t2443 = __loadI64($l7 + 4160);
__storeI64($l0 + 2408, $t2443);
$l9 = 1;
break 144;
} while (false);
do {
do {
$t2444 = ($l11 !== 4);
if ($t2444) { break 1; }
$t2445 = __loadI32($l14);
$t2446 = ($t2445 !== 1869903201);
if ($t2446) { break 1; }
$l8 = 0;
$l4 = 0;
$l2 = 1097374;
$l11 = 0;
break 2;
} while (false);
F65::run(($l7 + 1824) & 0xFFFFFFFF, $l3);
$t2447 = __loadI64($l7 + 1840);
$l11 = $t2447;
$t2448 = __loadI64($l7 + 1832);
$l8 = $t2448;
$t2449 = __loadI32($l7 + 1828);
$l4 = $t2449;
$t2450 = __loadI32($l7 + 1824);
$l2 = $t2450;
} while (false);
do {
$t2451 = __loadI64($l0 + 2352);
$t2452 = ($t2451 < 1);
if ($t2452) { break 1; }
F64::run(($l0 + 2336) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2352, $l11);
__storeI64($l0 + 2344, $l8);
__storeI32($l0 + 2340, $l4);
__storeI32($l0 + 2336, $l2);
$l9 = 1;
break 143;
} while (false);
F879::run(($l7 + 4192) & 0xFFFFFFFF, $l4);
$l10 = ($l0 + 2281) & 0xFFFFFFFF;
$l9 = ($l7 + 5281) & 0xFFFFFFFF;
$t2453 = __loadI64($l7 + 4200);
$l15 = $t2453;
$l8 = $l15;
$t2454 = __loadI32($l7 + 4192);
$l12 = $t2454;
$l4 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2455 = ($l8 === 0);
if ($t2455) { break 2; }
do {
do {
$t2456 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t2456;
$t2457 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$t2458 = ((($l2) ? ((__shru64($l11, 56)) & 31) : $t2457) !== 4);
if ($t2458) { break 1; }
$t2459 = __loadI32($l4);
$t2460 = __loadI32((($l2) ? $l4 : $t2459));
$t2461 = ($t2460 === 1869903201);
if ($t2461) { break 2; }
} while (false);
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
do {
$t2462 = __loadI328U($l7 + 5256);
$t2463 = ($t2462 !== 1);
if ($t2463) { break 1; }
$t2464 = __loadI32($l9);
__storeI32($l7 + 4184, $t2464);
$t2465 = __loadI32($l9 + 3);
__storeI32($l7 + 4187, $t2465);
$t2466 = __loadI328U($l7 + 5280);
$t2467 = ($t2466 !== 1);
if ($t2467) { break 2; }
$t2468 = __loadF64($l7 + 5272);
$l20 = $t2468;
$t2469 = __loadF64($l7 + 5264);
__storeF64($l0 + 2264, $t2469);
__storeI328($l0 + 2280, 1);
$t2470 = __loadI32($l7 + 4184);
__storeI32($l10, $t2470);
$t2471 = __loadI32($l7 + 4187);
__storeI32($l10 + 3, $t2471);
__storeF64($l0 + 2272, $l20);
break 2;
} while (false);
$t2472 = F975::run($l4);
$l11 = $t2472;
$t2473 = (($l11 & 255) !== 1);
if ($t2473) { break 1; }
$l2 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t2474 = (__s32($l2) <= __s32(0));
if ($t2474) { break 1; }
__storeI32($l0 + 3004, $l2);
} while (false);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t2475 = __loadI64($l7 + 4208);
F347::run($l12, $l15, $t2475);
$l9 = 1;
break 142;
} while (false);
do {
$t2476 = ($l11 !== 4);
if ($t2476) { break 1; }
$t2477 = __loadI32($l14);
$t2478 = ($t2477 !== 1869903201);
if ($t2478) { break 1; }
__storeI32($l0 + 3004, 0);
$l9 = 1;
break 142;
} while (false);
$t2479 = F975::run($l4);
$l8 = $t2479;
$t2480 = (($l8 & 255) !== 1);
if ($t2480) { break 141; }
$l4 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t2481 = (__s32($l4) < __s32(1));
if ($t2481) { break 141; }
__storeI32($l0 + 3004, $l4);
$l9 = 1;
break 141;
} while (false);
__storeI328($l0 + 3094, 0);
$l9 = 1;
break 140;
} while (false);
__storeI328($l0 + 3094, 1);
$l9 = 1;
break 139;
} while (false);
F1049::run($l0);
} while (false);
__storeI328($l0 + 8, $l42);
__storeI328($l0, $l6);
$t2482 = __loadI64($l7 + 10672);
__storeI64($l0 + 9, $t2482);
$t2483 = __loadI64($l7 + 10679);
__storeI64($l0 + 16, $t2483);
__storeI328($l0 + 33, $l18);
__storeI328($l0 + 32, $l10);
__storeI64($l0 + 24, $l8);
$t2484 = __loadI32($l7 + 10664);
__storeI32($l0 + 34, $t2484);
$t2485 = __loadI3216U($l7 + 10668);
__storeI3216($l0 + 38, $t2485);
__storeI328($l0 + 40, $l4);
$t2486 = __loadI64($l7 + 10648);
__storeI64($l0 + 41, $t2486);
$t2487 = __loadI64($l7 + 10655);
__storeI64($l0 + 48, $t2487);
__storeI328($l0 + 65, $l68);
__storeI328($l0 + 64, $l47);
__storeI64($l0 + 56, $l16);
__storeI64($l0 + 72, $l15);
__storeI64($l0 + 80, $l11);
__storeI328($l0 + 88, $l66);
__storeI328($l0 + 120, $l9);
__storeF64($l0 + 112, $l19);
__storeF64($l0 + 104, $l20);
$t2488 = __loadI32($l7 + 10640);
__storeI32($l0 + 66, $t2488);
$t2489 = __loadI3216U($l7 + 10644);
__storeI3216($l0 + 70, $t2489);
$t2490 = __loadI64($l7 + 8824);
__storeI64($l0 + 89, $t2490);
$t2491 = __loadI64($l7 + 8831);
__storeI64($l0 + 96, $t2491);
$t2492 = __loadI64($l7 + 9384);
__storeI64($l0 + 121, $t2492);
$t2493 = __loadI64($l7 + 9391);
__storeI64($l0 + 128, $t2493);
__storeI3216($l0 + 158, $l14);
__storeI3216($l0 + 156, $l1);
__storeI3216($l0 + 154, $l12);
__storeI3216($l0 + 152, $l2);
__storeI328($l0 + 168, $l48);
__storeF32($l0 + 148, $l75);
__storeF32($l0 + 144, $l76);
__storeF32($l0 + 140, $l77);
__storeF32($l0 + 136, $l22);
__storeI3216($l0 + 160, $l3);
__storeI3216($l0 + 162, $l17);
__storeI3216($l0 + 164, $l5);
__storeI3216($l0 + 166, $l13);
$l9 = 1;
break 137;
} while (false);
do {
$t2494 = ($l11 !== 4);
if ($t2494) { break 1; }
$t2495 = __loadI32($l14);
$t2496 = ($t2495 !== 1869903201);
if ($t2496) { break 1; }
__storeI64($l0 + 2928, 0);
$l9 = 1;
break 137;
} while (false);
F65::run(($l7 + 1312) & 0xFFFFFFFF, $l4);
$t2497 = __loadI64($l7 + 1328);
$l8 = $t2497;
__storeI64($l7 + 4256, $l8);
$t2498 = __loadI64($l7 + 1320);
$l11 = $t2498;
__storeI64($l7 + 4248, $l11);
$t2499 = __loadI64($l7 + 1312);
__storeI64($l7 + 4240, $t2499);
do {
do {
do {
do {
do {
$t2500 = F66::run(($l7 + 4240) & 0xFFFFFFFF, 1218792);
$t2501 = (($t2500 & 1) === 0);
if ($t2501) { break 1; }
F67::run(($l7 + 1240) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 5, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11);
$t2502 = __loadI64($l7 + 1256);
$l15 = $t2502;
__storeI64($l7 + 3288, $l15);
$t2503 = __loadI64($l7 + 1248);
__storeI64($l7 + 3280, $t2503);
$t2504 = __loadI64($l7 + 1240);
__storeI64($l7 + 3272, $t2504);
F65::run(($l7 + 1216) & 0xFFFFFFFF, ($l7 + 3272) & 0xFFFFFFFF);
$t2505 = __loadI64($l7 + 1232);
$l8 = $t2505;
$t2506 = __loadI64($l7 + 1224);
$l11 = $t2506;
$t2507 = __loadI32($l7 + 1220);
$l4 = $t2507;
$t2508 = __loadI32($l7 + 1216);
$l2 = $t2508;
do {
$t2509 = ($l15 < 1);
if ($t2509) { break 1; }
F64::run(($l7 + 3272) & 0xFFFFFFFF);
} while (false);
$t2510 = __loadI64($l7 + 4256);
$t2511 = ($t2510 >= 1);
if ($t2511) { break 2; }
break 3;
} while (false);
$t2512 = F830::run(($l7 + 4240) & 0xFFFFFFFF, 1218648);
$t2513 = (($t2512 & 1) === 0);
if ($t2513) { break 3; }
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11;
$l11 = __add64($l8, -5);
$t2514 = __ltu64($l8, $l11);
if ($t2514) { break 4; }
F67::run(($l7 + 1288) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 0, $l11);
$t2515 = __loadI64($l7 + 1304);
$l15 = $t2515;
__storeI64($l7 + 3264, $l15);
$t2516 = __loadI64($l7 + 1296);
__storeI64($l7 + 3256, $t2516);
$t2517 = __loadI64($l7 + 1288);
__storeI64($l7 + 3248, $t2517);
F65::run(($l7 + 1264) & 0xFFFFFFFF, ($l7 + 3248) & 0xFFFFFFFF);
$t2518 = __loadI64($l7 + 1280);
$l8 = $t2518;
$t2519 = __loadI64($l7 + 1272);
$l11 = $t2519;
$t2520 = __loadI32($l7 + 1268);
$l4 = $t2520;
$t2521 = __loadI32($l7 + 1264);
$l2 = $t2521;
do {
$t2522 = ($l15 < 1);
if ($t2522) { break 1; }
F64::run(($l7 + 3248) & 0xFFFFFFFF);
} while (false);
$t2523 = __loadI64($l7 + 4256);
$t2524 = ($t2523 < 1);
if ($t2524) { break 2; }
} while (false);
F64::run(($l7 + 4240) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 4256, $l8);
__storeI64($l7 + 4248, $l11);
__storeI32($l7 + 4244, $l4);
__storeI32($l7 + 4240, $l2);
} while (false);
do {
do {
do {
$t2525 = F344::run(($l7 + 4240) & 0xFFFFFFFF, 1233496);
$t2526 = (($t2525 & 1) === 0);
if ($t2526) { break 1; }
F970::run(($l7 + 4216) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 47);
do {
$t2527 = __loadI64($l7 + 4256);
$t2528 = ($t2527 < 1);
if ($t2528) { break 1; }
F64::run(($l7 + 4240) & 0xFFFFFFFF);
} while (false);
$t2529 = __loadI32($l7 + 4216);
$l4 = $t2529;
$t2530 = __loadI64($l7 + 4224);
$l8 = $t2530;
$t2531 = ($l8 !== 2);
if ($t2531) { break 2; }
F832::run(($l7 + 1184) & 0xFFFFFFFF, $l4);
$t2532 = __loadI64($l7 + 1184);
$t2533 = ($t2532 !== 1);
if ($t2533) { break 3; }
$t2534 = __loadF64($l7 + 1192);
$l20 = $t2534;
F832::run(($l7 + 1168) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t2535 = __loadF64($l7 + 1176);
$l19 = $t2535;
$t2536 = __loadI64($l7 + 1168);
$l8 = $t2536;
$t2537 = __loadI64($l7 + 4232);
F347::run($l4, 2, $t2537);
$t2538 = ($l8 !== 1);
if ($t2538) { break 140; }
$t2539 = (((int)(($l20 > (0.0)))) === 0);
if ($t2539) { break 140; }
$t2540 = (((int)(($l19 > (0.0)))) === 0);
if ($t2540) { break 140; }
__storeF64($l0 + 2928, __fdiv($l20, $l19));
$l9 = 1;
break 140;
} while (false);
F832::run(($l7 + 1200) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF);
$t2541 = __loadI64($l7 + 1208);
$l8 = $t2541;
$t2542 = __loadI64($l7 + 1200);
$l11 = $t2542;
do {
$t2543 = __loadI64($l7 + 4256);
$t2544 = ($t2543 < 1);
if ($t2544) { break 1; }
F64::run(($l7 + 4240) & 0xFFFFFFFF);
} while (false);
$t2545 = ($l11 !== 1);
if ($t2545) { break 139; }
$t2546 = (((int)(((\unpack('e', \pack('q', $l8))[1]) > (0.0)))) === 0);
if ($t2546) { break 139; }
__storeI64($l0 + 2928, $l8);
$l9 = 1;
break 139;
} while (false);
$t2547 = __loadI64($l7 + 4232);
F347::run($l4, $l8, $t2547);
break 138;
} while (false);
$t2548 = __loadI64($l7 + 4232);
F347::run($l4, 2, $t2548);
break 137;
} while (false);
F45::run(247901176, 2999);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2549 = __loadI32($l0 + 3028);
$t2550 = F1044::run($l3, $t2549);
$l8 = $t2550;
$t2551 = (($l8 & 255) !== 1);
if ($t2551) { break 135; }
$l4 = ((__shru64($l8, 8)) & 0xFFFFFFFF);
do {
$t2552 = ($l12 !== 116);
if ($t2552) { break 1; }
$l9 = 1;
__storeI328($l0 + 2774, 1);
__storeI32($l0 + 2768, $l4);
break 136;
} while (false);
$l9 = 1;
__storeI328($l0 + 2790, 1);
__storeI32($l0 + 2784, $l4);
break 135;
} while (false);
$t2553 = F1050::run($l4);
$l4 = $t2553 & 255;
$t2554 = ($l4 === 10);
if ($t2554) { break 134; }
do {
$t2555 = ($l12 !== 115);
if ($t2555) { break 1; }
__storeI328($l0 + 2772, $l4);
$l9 = 1;
break 135;
} while (false);
__storeI328($l0 + 2788, $l4);
$l9 = 1;
break 134;
} while (false);
F1051::run(($l7 + 1136) & 0xFFFFFFFF, $l3, $l6);
$t2556 = __loadI64($l7 + 1136);
$t2557 = ($t2556 !== 1);
if ($t2557) { break 133; }
$t2558 = __loadI64($l7 + 1144);
$l8 = $t2558;
do {
$t2559 = ($l12 !== 114);
if ($t2559) { break 1; }
$l9 = 1;
__storeI328($l0 + 2773, 1);
__storeI64($l0 + 2760, $l8);
break 134;
} while (false);
$l9 = 1;
__storeI328($l0 + 2789, 1);
__storeI64($l0 + 2776, $l8);
break 133;
} while (false);
$t2560 = __loadI32($l0 + 3028);
F1052::run(($l7 + 4264) & 0xFFFFFFFF, $l3, $t2560, $l6);
do {
$t2561 = ($l12 !== 113);
if ($t2561) { break 1; }
$t2562 = __loadI328U($l7 + 4278);
__storeI328($l0 + 2774, $t2562);
$t2563 = __loadI3216U($l7 + 4276);
__storeI3216($l0 + 2772, $t2563);
$t2564 = __loadI32($l7 + 4272);
__storeI32($l0 + 2768, $t2564);
$t2565 = __loadF64($l7 + 4264);
__storeF64($l0 + 2760, $t2565);
$l9 = 1;
break 133;
} while (false);
$t2566 = __loadI64($l7 + 4272);
__storeI64($l0 + 2784, $t2566);
$t2567 = __loadI64($l7 + 4264);
__storeI64($l0 + 2776, $t2567);
$l9 = 1;
break 132;
} while (false);
$l9 = 1;
__storeI328($l0 + 3088, ($l5 & 1) ? 1 : 2);
break 131;
} while (false);
$l9 = 1;
__storeI328($l0 + 3088, ($l5 & 1) ? 2 : 1);
break 130;
} while (false);
__storeI328($l0 + 3088, 0);
$l9 = 1;
break 129;
} while (false);
__storeI328($l0 + 3088, 3);
$l9 = 1;
break 128;
} while (false);
__storeI328($l0 + 3088, 2);
$l9 = 1;
break 127;
} while (false);
$l9 = 1;
__storeI328($l0 + 3088, 1);
break 126;
} while (false);
$l9 = 1;
__storeI328($l0 + 3115, 1);
__storeI328($l0 + 3087, 0);
break 125;
} while (false);
__storeI328($l0 + 3115, 0);
$l9 = 1;
__storeI328($l0 + 3087, ($l5 & 1) ? 1 : 2);
break 124;
} while (false);
__storeI328($l0 + 3115, 0);
$l9 = 1;
__storeI328($l0 + 3087, ($l5 & 1) ? 2 : 1);
break 123;
} while (false);
__storeI328($l0 + 3115, 0);
__storeI328($l0 + 3087, 0);
$l9 = 1;
break 122;
} while (false);
__storeI328($l0 + 3115, 0);
__storeI328($l0 + 3087, 2);
$l9 = 1;
break 121;
} while (false);
__storeI328($l0 + 3115, 0);
$l9 = 1;
__storeI328($l0 + 3087, 1);
break 120;
} while (false);
F879::run(($l7 + 4304) & 0xFFFFFFFF, $l4);
do {
$t2568 = __loadI64($l7 + 4312);
$l8 = $t2568;
$t2569 = __ltu64(-3, (__add64($l8, -3)));
if ($t2569) { break 1; }
$t2570 = __loadI32($l7 + 4304);
$t2571 = __loadI64($l7 + 4320);
F347::run($t2570, $l8, $t2571);
break 120;
} while (false);
$t2572 = __loadI32($l7 + 4304);
$l4 = $t2572;
do {
do {
do {
$t2573 = __ltu64(1, $l8);
if ($t2573) { break 1; }
$t2574 = __loadI64($l4 + 16);
$l11 = $t2574;
__storeI64($l7 + 3480, $l11);
$t2575 = __loadI64($l4 + 8);
__storeI64($l7 + 3472, $t2575);
$t2576 = __loadI64($l4);
__storeI64($l7 + 3464, $t2576);
$t2577 = ($l11 > 0);
if ($t2577) { break 2; }
$t2578 = ($l11 === -5764607523034234880);
if ($t2578) { break 2; }
break 3;
} while (false);
$t2579 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l11 = $t2579;
__storeI64($l7 + 3480, $l11);
$t2580 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 3472, $t2580);
$t2581 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 3464, $t2581);
$t2582 = ($l11 > 0);
if ($t2582) { break 1; }
$t2583 = ($l11 !== -5764607523034234880);
if ($t2583) { break 2; }
} while (false);
F73::run(($l7 + 3464) & 0xFFFFFFFF);
} while (false);
$t2584 = __loadI64($l7 + 3480);
$l11 = $t2584;
__storeI64($l7 + 4296, $l11);
$t2585 = __loadI64($l7 + 3472);
$l15 = $t2585;
__storeI64($l7 + 4288, $l15);
$t2586 = __loadI64($l7 + 3464);
__storeI64($l7 + 4280, $t2586);
do {
do {
$l2 = (int)(($l11 < -6917529027641081856));
$t2587 = ((($l2) ? ((__shru64($l11, 56)) & 31) : $l15) !== 8);
if ($t2587) { break 1; }
$t2588 = __loadI32($l7 + 4280);
$t2589 = __loadI64((($l2) ? (($l7 + 4280) & 0xFFFFFFFF) : $t2588));
$t2590 = ($t2589 !== 7308895159548338530);
if ($t2590) { break 1; }
$l2 = 2;
$t2591 = ($l11 < 1);
if ($t2591) { break 2; }
F64::run(($l7 + 3464) & 0xFFFFFFFF);
break 2;
} while (false);
$t2592 = F1053::run(($l7 + 4280) & 0xFFFFFFFF);
$l2 = $t2592 & 255;
do {
$t2593 = ($l11 < 1);
if ($t2593) { break 1; }
F64::run(($l7 + 4280) & 0xFFFFFFFF);
} while (false);
$t2594 = ($l2 !== 8);
if ($t2594) { break 1; }
$t2595 = __loadI64($l7 + 4320);
F347::run($l4, $l8, $t2595);
break 120;
} while (false);
do {
$t2596 = ($l12 === 109);
if ($t2596) { break 1; }
$t2597 = F827::run($l4);
$l10 = $t2597;
$t2598 = __loadI64($l7 + 4320);
F347::run($l4, $l8, $t2598);
$l4 = $l10 & 255;
$t2599 = ($l4 === 9);
if ($t2599) { break 120; }
__storeI328($l0 + 3092, $l2);
__storeI328($l0 + 3074, $l4);
$l9 = 1;
break 120;
} while (false);
$t2600 = F1041::run($l4);
$l10 = $t2600;
$t2601 = __loadI64($l7 + 4320);
F347::run($l4, $l8, $t2601);
$l4 = $l10 & 255;
$t2602 = ($l4 === 8);
if ($t2602) { break 119; }
__storeI328($l0 + 3091, $l2);
__storeI328($l0 + 3073, $l4);
$l9 = 1;
break 119;
} while (false);
$t2603 = F1053::run($l4);
$l4 = $t2603 & 255;
$t2604 = ($l4 === 8);
if ($t2604) { break 118; }
do {
$t2605 = ($l12 !== 107);
if ($t2605) { break 1; }
__storeI328($l0 + 3091, $l4);
$l9 = 1;
break 119;
} while (false);
__storeI328($l0 + 3092, $l4);
$l9 = 1;
break 118;
} while (false);
F1025::run(($l7 + 4328) & 0xFFFFFFFF, $l3, $l6);
do {
do {
do {
$t2606 = ($l12 === 104);
if ($t2606) { break 1; }
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
$t2607 = __loadI64($l0 + 2256);
$t2608 = (((int)(($t2607 === 0))) === 0);
if ($t2608) { break 2; }
break 3;
} while (false);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
$t2609 = __loadI64($l0 + 2232);
$t2610 = ($t2609 === 0);
if ($t2610) { break 1; }
$t2611 = __loadI6432U($l4);
F85::run($t2611);
} while (false);
$t2612 = __loadI64($l7 + 4344);
__storeI64($l4 + 16, $t2612);
$t2613 = __loadI64($l7 + 4336);
__storeI64($l4 + 8, $t2613);
$t2614 = __loadI64($l7 + 4328);
__storeI64($l4, $t2614);
$l9 = 1;
break 119;
} while (false);
$t2615 = __loadI6432U($l4);
F85::run($t2615);
} while (false);
$t2616 = __loadI64($l7 + 4344);
__storeI64($l4 + 16, $t2616);
$t2617 = __loadI64($l7 + 4336);
__storeI64($l4 + 8, $t2617);
$t2618 = __loadI64($l7 + 4328);
__storeI64($l4, $t2618);
$l9 = 1;
break 117;
} while (false);
F1035::run(($l7 + 4376) & 0xFFFFFFFF, $l3);
do {
$t2619 = ($l12 !== 95);
if ($t2619) { break 1; }
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1036::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
break 117;
} while (false);
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1036::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
break 116;
} while (false);
$l2 = ((($l7 + 4512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
do {
do {
do {
do {
$t2620 = ($l11 !== 7);
if ($t2620) { break 1; }
$t2621 = F21::run($l14, 1059442, 7);
$t2622 = ($t2621 === 0);
if ($t2622) { break 2; }
} while (false);
$t2623 = F66::run($l4, 1230544);
$t2624 = $t2623 & 1;
if ($t2624) { break 1; }
$t2625 = F66::run($l4, 1230616);
$t2626 = (($t2625 & 1) === 0);
if ($t2626) { break 2; }
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 4512) & 0xFFFFFFFF, 0, 48);
$l4 = 1;
break 2;
} while (false);
F1054::run(($l7 + 4512) & 0xFFFFFFFF, $l3, $l6);
$l4 = 0;
} while (false);
$t2627 = __loadI64($l7 + 4528);
__storeI64($l7 + 4504, $t2627);
$t2628 = __loadI64($l7 + 4520);
__storeI64($l7 + 4496, $t2628);
$t2629 = __loadI64($l7 + 4512);
__storeI64($l7 + 4488, $t2629);
$t2630 = __loadI64($l2);
__storeI64($l7 + 4464, $t2630);
$t2631 = __loadI64($l2 + 8);
__storeI64($l7 + 4472, $t2631);
$t2632 = __loadI64($l2 + 16);
__storeI64($l7 + 4480, $t2632);
do {
$t2633 = ($l12 !== 93);
if ($t2633) { break 1; }
__storeI328($l0 + 3077, $l4);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
$t2634 = __loadI64($l0 + 2064);
$t2635 = ($t2634 === 0);
if ($t2635) { break 1; }
$t2636 = __loadI6432U($l4);
F85::run($t2636);
} while (false);
$t2637 = __loadI64($l7 + 4504);
__storeI64($l4 + 16, $t2637);
$t2638 = __loadI64($l7 + 4496);
__storeI64($l4 + 8, $t2638);
$t2639 = __loadI64($l7 + 4488);
__storeI64($l4, $t2639);
$t2640 = __loadI32($l0 + 2096);
$t2641 = __loadI64($l0 + 2104);
$t2642 = __loadI64($l0 + 2112);
F1024::run($t2640, $t2641, $t2642);
$t2643 = __loadI64($l7 + 4480);
__storeI64($l0 + 2112, $t2643);
$t2644 = __loadI64($l7 + 4472);
__storeI64($l0 + 2104, $t2644);
$t2645 = __loadI64($l7 + 4464);
__storeI64($l0 + 2096, $t2645);
$l9 = 1;
break 116;
} while (false);
__storeI328($l0 + 3078, $l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
$t2646 = __loadI64($l0 + 2088);
$t2647 = ($t2646 === 0);
if ($t2647) { break 1; }
$t2648 = __loadI6432U($l4);
F85::run($t2648);
} while (false);
$t2649 = __loadI64($l7 + 4504);
__storeI64($l4 + 16, $t2649);
$t2650 = __loadI64($l7 + 4496);
__storeI64($l4 + 8, $t2650);
$t2651 = __loadI64($l7 + 4488);
__storeI64($l4, $t2651);
$t2652 = __loadI32($l0 + 2120);
$t2653 = __loadI64($l0 + 2128);
$t2654 = __loadI64($l0 + 2136);
F1024::run($t2652, $t2653, $t2654);
$t2655 = __loadI64($l7 + 4480);
__storeI64($l0 + 2136, $t2655);
$t2656 = __loadI64($l7 + 4472);
__storeI64($l0 + 2128, $t2656);
$t2657 = __loadI64($l7 + 4464);
__storeI64($l0 + 2120, $t2657);
$l9 = 1;
break 115;
} while (false);
F1055::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
$t2658 = __loadI328U($l7 + 5256);
$t2659 = ($t2658 !== 1);
if ($t2659) { break 114; }
$t2660 = __loadF64($l7 + 5272);
$l19 = $t2660;
$t2661 = __loadF64($l7 + 5264);
$l20 = $t2661;
$t2662 = __loadI328U($l7 + 5280);
$l4 = $t2662 & 1;
do {
$t2663 = ($l12 >= 91);
if ($t2663) { break 1; }
__storeI328($l0 + 3075, $l4);
__storeF64($l0 + 2888, $l19);
__storeF64($l0 + 2872, $l20);
$l9 = 1;
break 115;
} while (false);
__storeI328($l0 + 3076, $l4);
__storeF64($l0 + 2896, $l19);
__storeF64($l0 + 2880, $l20);
$l9 = 1;
break 114;
} while (false);
F879::run(($l7 + 4560) & 0xFFFFFFFF, $l3);
do {
$t2664 = __loadI64($l7 + 4568);
$l8 = $t2664;
$t2665 = __ltu64(-3, (__add64($l8, -3)));
if ($t2665) { break 1; }
$t2666 = __loadI32($l7 + 4560);
$t2667 = __loadI64($l7 + 4576);
F347::run($t2666, $l8, $t2667);
break 114;
} while (false);
$t2668 = __loadI32($l7 + 4560);
$l4 = $t2668;
F1055::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
do {
$t2669 = __loadI328U($l7 + 5256);
$t2670 = ($t2669 === 1);
if ($t2670) { break 1; }
$t2671 = __loadI64($l7 + 4576);
F347::run($l4, $l8, $t2671);
break 114;
} while (false);
$t2672 = __loadI328U($l7 + 5280);
$l2 = $t2672;
$t2673 = __loadF64($l7 + 5272);
$l19 = $t2673;
$t2674 = __loadF64($l7 + 5264);
$l20 = $t2674;
do {
do {
$t2675 = ($l8 !== 2);
if ($t2675) { break 1; }
F1055::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
$t2676 = __loadI64($l7 + 4576);
F347::run($l4, 2, $t2676);
$t2677 = __loadI328U($l7 + 5256);
$t2678 = ($t2677 !== 1);
if ($t2678) { break 115; }
$t2679 = __loadF64($l7 + 5264);
$l21 = $t2679;
$t2680 = __loadF64($l7 + 5272);
$l74 = $t2680;
$t2681 = __loadI328U($l7 + 5280);
$l4 = $t2681;
break 2;
} while (false);
$t2682 = __loadI64($l7 + 4576);
F347::run($l4, $l8, $t2682);
$l4 = $l2;
$l21 = $l20;
$l74 = $l19;
} while (false);
__storeI328($l0 + 3075, $l2 & 1);
__storeF64($l0 + 2888, $l19);
__storeF64($l0 + 2872, $l20);
__storeF64($l0 + 2896, $l74);
__storeF64($l0 + 2880, $l21);
$l9 = 1;
__storeI328($l0 + 3076, $l4 & 1);
break 113;
} while (false);
F832::run(($l7 + 864) & 0xFFFFFFFF, $l4);
$t2683 = __loadI64($l7 + 864);
$t2684 = ($t2683 !== 1);
if ($t2684) { break 112; }
$t2685 = __loadI64($l7 + 872);
$l20 = \unpack('e', \pack('q', $t2685))[1];
$l20 = (($l20 < (0.0))) ? (0.0) : $l20;
do {
$t2686 = ($l12 !== 82);
if ($t2686) { break 1; }
__storeF64($l0 + 2856, $l20);
$l9 = 1;
break 113;
} while (false);
__storeF64($l0 + 2864, $l20);
$l9 = 1;
break 112;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t2687 = ($l11 === $l8);
if ($t2687) { break 1; }
$l15 = __add64($l8, 1);
$t2688 = F63::run(1219104, $l4);
$t2689 = $t2688;
if ($t2689 === 0) { break 2; } elseif ($t2689 === 1) { break 3; } elseif ($t2689 === 2) { break 4; } elseif ($t2689 === 3) { break 5; } elseif ($t2689 === 4) { break 8; } elseif ($t2689 === 5) { break 9; } elseif ($t2689 === 6) { break 10; } else { break 11; }
} while (false);
F347::run($l10, $l11, $l16);
__storeI328($l0 + 3071, $l12);
__storeI328($l0 + 3070, $l9);
$l9 = 1;
break 122;
} while (false);
$t2690 = $l2 & 1;
if ($t2690) { break 9; }
$l9 = 0;
break 4;
} while (false);
$l9 = 1;
$t2691 = (($l2 & 1) === 0);
if ($t2691) { break 3; }
break 8;
} while (false);
$t2692 = $l2 & 1;
if ($t2692) { break 7; }
$l9 = 2;
break 2;
} while (false);
$t2693 = $l2 & 1;
if ($t2693) { break 6; }
$l9 = 3;
} while (false);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
continue 1;
}
} while (false);
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
$l12 = 0;
$t2694 = ($l4 === 0);
if ($t2694) { continue 4; }
break 3;
} while (false);
$l12 = 1;
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
$t2695 = $l4;
if ($t2695) { break 2; }
continue 3;
} while (false);
$l4 = $l1 & 1;
$l12 = 2;
$l8 = $l15;
$l1 = 1;
$t2696 = ($l4 === 0);
if ($t2696) { continue 2; }
} while (false);
break;
}
F347::run($l10, $l11, $l16);
$l9 = 0;
break 111;
} while (false);
$t2697 = __loadI64($l7 + 4600);
F347::run($l10, $l11, $t2697);
break 110;
} while (false);
__storeI328($l0 + 3071, 2);
$l9 = 1;
break 109;
} while (false);
$l9 = 1;
__storeI328($l0 + 3071, 1);
break 108;
} while (false);
__storeI328($l0 + 3071, 0);
$l9 = 1;
break 107;
} while (false);
__storeI328($l0 + 3070, 3);
$l9 = 1;
break 106;
} while (false);
__storeI328($l0 + 3070, 2);
$l9 = 1;
break 105;
} while (false);
$l9 = 1;
__storeI328($l0 + 3070, 1);
break 104;
} while (false);
__storeI328($l0 + 3070, 0);
$l9 = 1;
break 103;
} while (false);
__storeI328($l0 + 3069, 0);
$l9 = 1;
break 102;
} while (false);
$l9 = 1;
__storeI328($l0 + 3069, 1);
break 101;
} while (false);
do {
do {
do {
$t2698 = F1042::run($l3);
$l4 = $t2698 & 255;
$t2699 = ($l4 === 21);
if ($t2699) { break 1; }
__storeI328($l0 + 3068, $l4);
$t2700 = __loadI64($l0 + 1992);
$t2701 = ($t2700 >= 1);
if ($t2701) { break 2; }
break 3;
} while (false);
F65::run(($l7 + 792) & 0xFFFFFFFF, $l3);
$t2702 = __loadI64($l7 + 808);
$l8 = $t2702;
__storeI64($l7 + 4624, $l8);
$t2703 = __loadI64($l7 + 800);
$l11 = $t2703;
__storeI64($l7 + 4616, $l11);
$t2704 = __loadI64($l7 + 792);
__storeI64($l7 + 4608, $t2704);
do {
do {
do {
$t2705 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11) === 0);
if ($t2705) { break 1; }
$t2706 = F344::run(($l7 + 4608) & 0xFFFFFFFF, 1243952);
$t2707 = $t2706 & 1;
if ($t2707) { break 2; }
$t2708 = F344::run(($l7 + 4608) & 0xFFFFFFFF, 1235704);
$t2709 = $t2708 & 1;
if ($t2709) { break 3; }
__storeI328($l0 + 3068, 4);
do {
$t2710 = __loadI64($l0 + 1992);
$t2711 = ($t2710 < 1);
if ($t2711) { break 1; }
F64::run(($l0 + 1976) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1980, 0);
__storeI32($l0 + 1976, 1097374);
__storeI64($l0 + 1988, 0);
__storeI32($l0 + 1996, 0);
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
do {
$t2712 = __loadI64($l0 + 2640);
$t2713 = ($t2712 < 1);
if ($t2713) { break 1; }
F64::run($l4);
} while (false);
$t2714 = __loadI64($l7 + 4624);
__storeI64($l4 + 16, $t2714);
$t2715 = __loadI64($l7 + 4616);
__storeI64($l4 + 8, $t2715);
$t2716 = __loadI64($l7 + 4608);
__storeI64($l4, $t2716);
$l9 = 1;
break 105;
} while (false);
$t2717 = ($l8 < 1);
if ($t2717) { break 104; }
F64::run(($l7 + 4608) & 0xFFFFFFFF);
break 104;
} while (false);
$t2718 = ($l8 < 1);
if ($t2718) { break 103; }
F64::run(($l7 + 4608) & 0xFFFFFFFF);
break 103;
} while (false);
$t2719 = ($l8 < 1);
if ($t2719) { break 102; }
F64::run(($l7 + 4608) & 0xFFFFFFFF);
break 102;
} while (false);
F64::run(($l0 + 1976) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1980, 0);
__storeI32($l0 + 1976, 1097374);
__storeI64($l0 + 1988, 0);
__storeI32($l0 + 1996, 0);
do {
$t2720 = __loadI64($l0 + 2640);
$t2721 = ($t2720 < 1);
if ($t2721) { break 1; }
F64::run(($l0 + 2624) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2628, 0);
__storeI32($l0 + 2624, 1097374);
__storeI64($l0 + 2636, 0);
__storeI32($l0 + 2644, 0);
$l9 = 1;
break 100;
} while (false);
F64::run($l4);
} while (false);
$t2722 = __loadI64($l2 + 16);
__storeI64($l4 + 16, $t2722);
$t2723 = __loadI64($l2 + 8);
__storeI64($l4 + 8, $t2723);
$t2724 = __loadI64($l2);
__storeI64($l4, $t2724);
do {
$t2725 = __loadI64($l0 + 2640);
$t2726 = ($t2725 < 1);
if ($t2726) { break 1; }
F64::run(($l0 + 2624) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2628, 0);
__storeI32($l0 + 2624, 1097374);
__storeI64($l0 + 2636, 0);
__storeI32($l0 + 2644, 0);
$l9 = 1;
break 98;
} while (false);
$l9 = 1;
$t2727 = F386::run(1219056, $l4);
__storeI328($l0 + 3066, $t2727 & 1);
$l4 = 0;
do {
$t2728 = ($l11 !== 8);
if ($t2728) { break 1; }
$t2729 = __loadI64($l14);
$l4 = (int)(($t2729 === 7310016644531187297));
} while (false);
__storeI328($l0 + 3067, $l4);
break 97;
} while (false);
__storeI3216($l0 + 3064, 256);
$l9 = 1;
break 96;
} while (false);
__storeI3216($l0 + 3064, 0);
$l9 = 1;
break 95;
} while (false);
$l9 = 1;
__storeI3216($l0 + 3064, 1);
break 94;
} while (false);
__storeI328($l0 + 3062, 0);
$t2730 = ($l11 !== 8);
if ($t2730) { break 2; }
$t2731 = __loadI64($l14);
$l4 = (int)(($t2731 === 7812726301368083819));
} while (false);
__storeI328($l0 + 3063, $l4);
$l9 = 1;
break 92;
} while (false);
__storeI328($l0 + 3063, 0);
$l9 = 1;
$t2732 = ($l11 !== 10);
if ($t2732) { break 91; }
$t2733 = F21::run($l14, 1059231, 10);
$t2734 = $t2733;
if ($t2734) { break 91; }
$l9 = 1;
__storeI328($l0 + 3066, 1);
break 91;
} while (false);
__storeI3216($l0 + 3104, 0);
$l9 = 1;
break 90;
} while (false);
$l9 = 1;
__storeI3216($l0 + 3104, 1);
break 89;
} while (false);
$l9 = 0;
$t2735 = F63::run(1218744, $l4);
$l4 = $t2735;
$t2736 = (__s32($l4) < __s32(0));
if ($t2736) { break 88; }
do {
$t2737 = ($l12 === 65);
if ($t2737) { break 1; }
$t2738 = ($l4 > 4);
if ($t2738) { break 89; }
} while (false);
__storeI328($l0 + 3101, (($l4 < 5)) ? (((__shru64(8606712321, ($l4 << (3 & 63)))) & 0xFFFFFFFF)) : 0);
$l9 = 1;
$t2739 = ($l12 !== 65);
if ($t2739) { break 88; }
__storeI328($l0 + 3102, 0);
__storeI328($l0 + 3103, (int)(($l4 === 5)));
break 88;
} while (false);
__storeI328($l0 + 3097, 0);
$l9 = 1;
break 87;
} while (false);
$l9 = 1;
__storeI328($l0 + 3097, 1);
break 86;
} while (false);
$t2740 = __loadI32($l14);
$t2741 = ($t2740 === 1869903201);
if ($t2741) { break 2; }
} while (false);
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
$t2742 = __loadI328U($l7 + 5256);
$t2743 = ($t2742 !== 1);
if ($t2743) { break 84; }
do {
do {
$t2744 = __loadI328U($l7 + 5280);
$t2745 = ($t2744 + 4294967295) & 0xFFFFFFFF;
if ($t2745 === 0) { break 2; } elseif ($t2745 === 1) { break 1; } else { break 86; }
} while (false);
$t2746 = __loadF64($l7 + 5272);
$l20 = $t2746;
__storeI328($l0 + 3100, 0);
__storeI64($l0 + 2936, 0);
__storeF64($l0 + 2944, $l20);
$l9 = 1;
break 85;
} while (false);
$t2747 = __loadF64($l7 + 5264);
$l20 = $t2747;
__storeI328($l0 + 3100, 0);
__storeF64($l0 + 2936, $l20);
__storeI64($l0 + 2944, 0);
$l9 = 1;
break 84;
} while (false);
__storeI64($l0 + 2936, 0);
__storeI328($l0 + 3100, 0);
__storeI64($l0 + 2944, 0);
$l9 = 1;
break 83;
} while (false);
do {
$t2748 = ($l11 !== 4);
if ($t2748) { break 1; }
$t2749 = __loadI32($l14);
$t2750 = ($t2749 !== 1701736302);
if ($t2750) { break 1; }
__storeI328($l0 + 3061, 0);
__storeI3216($l0 + 3059, 0);
$l9 = 1;
break 83;
} while (false);
F879::run(($l7 + 4664) & 0xFFFFFFFF, $l4);
$l8 = 0;
$t2751 = __loadI32($l7 + 4664);
$l12 = $t2751;
do {
$t2752 = __loadI64($l7 + 4672);
$l15 = $t2752;
$t2753 = ($l15 !== 0);
if ($t2753) { break 1; }
$t2754 = __loadI64($l7 + 4680);
F347::run($l12, 0, $t2754);
break 83;
} while (false);
$l11 = __add64($l15, 1);
$l2 = 0;
$t2755 = __loadI64($l7 + 4680);
$l16 = $t2755;
$l1 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l12 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l2;
$l4 = $l9;
$l8 = __add64($l8, 1);
$t2756 = ($l11 === $l8);
if ($t2756) { break 2; }
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
$t2757 = F63::run(1218720, $l4);
$t2758 = $t2757;
if ($t2758 === 0) { continue 1; } elseif ($t2758 === 1) { break 4; } elseif ($t2758 === 2) { break 5; } else { break 3; }
}
} while (false);
F347::run($l12, $l15, $l16);
$l9 = 1;
__storeI328($l0 + 3061, $l1 & 1);
__storeI328($l0 + 3060, $l14 & 1);
__storeI328($l0 + 3059, $l10 & 1);
break 87;
} while (false);
F347::run($l12, $l15, $l16);
$l9 = 0;
break 86;
} while (false);
$l14 = 1;
break 2;
} while (false);
$l1 = 1;
} while (false);
$l2 = $l10;
continue 1;
}
} while (false);
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
$t2759 = __loadI328U($l7 + 5256);
$t2760 = ($t2759 !== 1);
if ($t2760) { break 81; }
$t2761 = __loadI328U($l7 + 5280);
$l4 = $t2761;
$t2762 = __loadI32($l7 + 5281);
__storeI32($l7 + 4688, $t2762);
$t2763 = __loadI32($l7 + 5284);
__storeI32($l7 + 4691, $t2763);
$t2764 = (((($l4 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t2764) { break 81; }
$t2765 = __loadF64($l7 + 5272);
$l20 = $t2765;
$t2766 = __loadF64($l7 + 5264);
__storeF64($l0 + 2552, $t2766);
__storeI328($l0 + 2568, $l4);
__storeI328($l0 + 3058, 0);
$t2767 = __loadI32($l7 + 4688);
__storeI32($l0 + 2569, $t2767);
$t2768 = __loadI32($l7 + 4691);
__storeI32($l0 + 2572, $t2768);
__storeF64($l0 + 2560, $l20);
$l9 = 1;
break 81;
} while (false);
F1026::run(($l7 + 736) & 0xFFFFFFFF, $l3, $l6);
$t2769 = __loadI64($l7 + 736);
$t2770 = ($t2769 !== 1);
if ($t2770) { break 80; }
$t2771 = __loadI64($l7 + 744);
$l8 = $t2771;
$t2772 = (((int)(((\unpack('e', \pack('q', $l8))[1]) >= (0.0)))) === 0);
if ($t2772) { break 80; }
$l9 = 1;
__storeI328($l0 + 3057, 1);
__storeI64($l0 + 2848, $l8);
break 80;
} while (false);
$l9 = 0;
$t2773 = F63::run(1219608, $l4);
$l4 = $t2773;
$t2774 = (__s32($l4) < __s32(0));
if ($t2774) { break 79; }
do {
$t2775 = ($l4 < 6);
if ($t2775) { break 1; }
$t2776 = __loadI328U($l1 + 3055);
$l4 = $t2776;
} while (false);
__storeI328($l0 + 3055, $l4);
break 70;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l4;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l4;
$l2 = __mul32((($l16 & 0xFFFFFFFF)), 24);
$l8 = $l16;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t2777 = ($l15 === $l8);
if ($t2777) { break 1; }
$l4 = ($l12 + $l2) & 0xFFFFFFFF;
$t2778 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t2778;
$t2779 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l9) ? ((__shru64($l11, 56)) & 31) : $t2779), -7);
$t2780 = __ltu64(2, $l11);
if ($t2780) { break 4; }
$l16 = __add64($l8, 1);
$t2781 = ($l11 & 0xFFFFFFFF);
if ($t2781 === 0) { break 3; } elseif ($t2781 === 1) { break 4; } elseif ($t2781 === 2) { break 2; } else { break 3; }
} while (false);
F347::run($l12, $l15, $l63);
$l9 = 1;
$t2782 = (($l10 & 1) === 0);
if ($t2782) { break 81; }
__storeF64($l0 + 2968, $l20);
__storeF64($l0 + 2840, $l19);
__storeI328($l0 + 3122, $l14 & 1);
__storeI328($l0 + 3121, $l1 & 1);
break 86;
} while (false);
$t2783 = __loadI32($l4);
$t2784 = F21::run(($l9) ? $l4 : $t2783, 1058123, 9);
$t2785 = $t2784;
if ($t2785) { break 2; }
$l4 = 1;
$t2786 = $l14 & 1;
if ($t2786) { break 5; }
continue 7;
} while (false);
$t2787 = __loadI32($l4);
$t2788 = F21::run(($l9) ? $l4 : $t2787, 1056839, 7);
$t2789 = ($t2788 === 0);
if ($t2789) { break 3; }
} while (false);
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
$t2790 = __loadI328U($l7 + 5256);
$t2791 = ($t2790 !== 1);
if ($t2791) { break 3; }
$t2792 = $l10 & 1;
if ($t2792) { break 3; }
$t2793 = __loadF64($l7 + 5264);
$l19 = $t2793;
$l20 = 0.0;
do {
do {
$t2794 = __loadI328U($l7 + 5280);
$t2795 = ($t2794 + 4294967295) & 0xFFFFFFFF;
if ($t2795 === 0) { break 2; } elseif ($t2795 === 1) { break 1; } else { break 5; }
} while (false);
$t2796 = __loadF64($l7 + 5272);
$l20 = $t2796;
$l19 = 0.0;
} while (false);
$l8 = __add64($l8, 1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l10 = 1;
continue 1;
}
} while (false);
$l4 = 1;
$t2797 = (($l1 & 1) === 0);
if ($t2797) { continue 2; }
} while (false);
break;
}
break;
}
F347::run($l12, $l15, $l63);
break 73;
} while (false);
$l9 = 0;
$t2798 = F63::run(1219632, $l4);
$l4 = $t2798;
$t2799 = (__s32($l4) < __s32(0));
if ($t2799) { break 77; }
do {
$t2800 = ($l4 < 4);
if ($t2800) { break 1; }
$t2801 = __loadI328U($l1 + 3053);
$l4 = $t2801;
} while (false);
__storeI328($l0 + 3053, $l4);
break 68;
} while (false);
$t2802 = __loadI328U($l1 + 3052);
$l4 = $t2802;
$l4 = (($l4 === 4)) ? 1 : $l4;
break 8;
} while (false);
$l4 = 6;
break 7;
} while (false);
$t2803 = __loadI328U($l1 + 3052);
$l4 = $t2803;
break 6;
} while (false);
$l4 = 3;
break 5;
} while (false);
$l4 = 5;
break 4;
} while (false);
$l4 = 2;
break 3;
} while (false);
$l4 = 1;
break 2;
} while (false);
$l4 = 4;
} while (false);
__storeI328($l0 + 3052, $l4);
break 59;
} while (false);
do {
do {
$t2804 = ($l11 !== 6);
if ($t2804) { break 1; }
$t2805 = F21::run($l14, 1055763, 6);
$t2806 = $t2805;
if ($t2806) { break 1; }
$l8 = 0;
break 2;
} while (false);
F1026::run(($l7 + 720) & 0xFFFFFFFF, $l3, $l6);
$t2807 = __loadI64($l7 + 720);
$t2808 = ($t2807 !== 1);
if ($t2808) { break 68; }
$t2809 = __loadI64($l7 + 728);
$l8 = $t2809;
} while (false);
do {
$t2810 = ($l12 !== 50);
if ($t2810) { break 1; }
__storeI64($l0 + 2824, $l8);
break 59;
} while (false);
__storeI64($l0 + 2832, $l8);
break 58;
} while (false);
F832::run(($l7 + 704) & 0xFFFFFFFF, $l4);
$t2811 = __loadI64($l7 + 704);
$t2812 = ($t2811 !== 1);
if ($t2812) { break 66; }
$t2813 = __loadF64($l7 + 712);
$l20 = $t2813;
$t2814 = (((int)(($l20 >= (1.0)))) === 0);
if ($t2814) { break 66; }
$t2815 = (((int)(($l20 <= (1000.0)))) === 0);
if ($t2815) { break 66; }
$t2816 = F375::run($l20, 100.0, 900.0);
$l20 = $t2816;
__storeI3216($l0 + 3012, (($l20 != $l20)) ? 0 : (__sat_u32((__fmin((__fmax($l20, (0.0))), (65535.0))))));
break 57;
} while (false);
$t2817 = __loadI32($l7 + 4720);
$t2818 = __loadI64($l7 + 4736);
F347::run($t2817, 0, $t2818);
break 65;
} while (false);
do {
$t2819 = ($l11 !== 12);
if ($t2819) { break 1; }
$t2820 = F21::run($l14, 1053324, 12);
$t2821 = $t2820;
if ($t2821) { break 1; }
$t2822 = __loadI32($l1 + 3028);
__storeI32($l0 + 3028, $t2822);
break 56;
} while (false);
$t2823 = __loadI32($l1 + 3028);
$t2824 = __loadI328U($l0 + 3119);
$t2825 = F1012::run($l3, $t2823, $t2824);
$l8 = $t2825;
$t2826 = (($l8 & 255) !== 1);
if ($t2826) { break 64; }
__storeI6432($l0 + 3028, __shru64($l8, 8));
break 55;
} while (false);
do {
$t2827 = ($l11 !== 4);
if ($t2827) { break 1; }
$t2828 = __loadI32($l14);
$t2829 = ($t2828 !== 1701736302);
if ($t2829) { break 1; }
$l4 = ($l0 + 1904) & 0xFFFFFFFF;
do {
$t2830 = __loadI64($l0 + 1920);
$t2831 = ($t2830 === 0);
if ($t2831) { break 1; }
$t2832 = __loadI6432U($l4);
F85::run($t2832);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 55;
} while (false);
__storeI64($l7 + 10504, 0);
__storeI64($l7 + 10496, 0);
__storeI64($l7 + 10488, 0);
F65::run(($l7 + 664) & 0xFFFFFFFF, $l3);
$t2833 = __loadI64($l7 + 680);
__storeI64($l7 + 10480, $t2833);
$t2834 = __loadI64($l7 + 672);
__storeI64($l7 + 10472, $t2834);
$t2835 = __loadI64($l7 + 664);
__storeI64($l7 + 10464, $t2835);
F829::run(($l7 + 640) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF);
$t2836 = __loadI64($l7 + 656);
$l8 = $t2836;
__storeI64($l7 + 9376, $l8);
$t2837 = __loadI64($l7 + 648);
$l11 = $t2837;
__storeI64($l7 + 9368, $l11);
$t2838 = __loadI32($l7 + 644);
__storeI32($l7 + 9364, $t2838);
$t2839 = __loadI32($l7 + 640);
$l2 = $t2839;
__storeI32($l7 + 9360, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t2840 = ((($l9) ? ((__shru64($l8, 56)) & 31) : $l11) !== 4);
if ($t2840) { break 1; }
$t2841 = __loadI32((($l9) ? (($l7 + 9360) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t2841 === 1701736302));
} while (false);
do {
$t2842 = ($l8 < 1);
if ($t2842) { break 1; }
F64::run(($l7 + 9360) & 0xFFFFFFFF);
} while (false);
$t2843 = __loadI64($l7 + 10480);
$l8 = $t2843;
do {
do {
$t2844 = $l4;
if ($t2844) { break 1; }
$t2845 = __loadI64($l7 + 10472);
$l15 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t2845;
$t2846 = ($l15 !== 0);
if ($t2846) { break 2; }
} while (false);
$t2847 = ($l8 < 1);
if ($t2847) { break 59; }
F64::run(($l7 + 10464) & 0xFFFFFFFF);
break 59;
} while (false);
$l10 = ((($l7 + 10000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l7 + 9776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l1 = ((($l7 + 9720) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = ((($l7 + 9440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l7 + 9384) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t2848 = !__ltu64($l8, $l15);
if ($t2848) { break 1; }
$t2849 = __loadI32($l7 + 10464);
$t2850 = __loadI64($l7 + 10480);
$l2 = (($t2850 < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2849;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2851 = ($l15 !== $l8);
if ($t2851) { break 1; }
$l8 = $l15;
break 4;
} while (false);
$t2852 = __loadI648U($l4);
$l11 = $t2852;
$t2853 = __ltu64(32, $l11);
if ($t2853) { break 3; }
$t2854 = (((((__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0);
if ($t2854) { break 3; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t2855 = __loadI64($l7 + 10480);
$t2856 = ($t2855 >= 1);
if ($t2856) { break 2; }
break 4;
} while (false);
$l16 = (__ltu64($l8, $l15)) ? $l15 : $l8;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (int)(($l16 === $l11));
$t2857 = $l9;
if ($t2857) { break 2; }
do {
$t2858 = __loadI328U($l4);
$l2 = $t2858;
$t2859 = ($l2 === 40);
if ($t2859) { break 1; }
do {
$t2860 = ($l2 > 32);
if ($t2860) { break 1; }
$t2861 = (((__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1;
if ($t2861) { break 2; }
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 2;
} while (false);
break;
}
$l16 = $l11;
} while (false);
F67::run(($l7 + 616) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l8, $l16);
$t2862 = __loadI64($l7 + 632);
$l8 = $t2862;
__storeI64($l7 + 10352, $l8);
$t2863 = __loadI64($l7 + 624);
__storeI64($l7 + 10344, $t2863);
$t2864 = __loadI64($l7 + 616);
__storeI64($l7 + 10336, $t2864);
F829::run(($l7 + 592) & 0xFFFFFFFF, ($l7 + 10336) & 0xFFFFFFFF);
$t2865 = __loadI64($l7 + 608);
$l70 = $t2865;
__storeI64($l7 + 10456, $l70);
$t2866 = __loadI64($l7 + 600);
__storeI64($l7 + 10448, $t2866);
$t2867 = __loadI64($l7 + 592);
__storeI64($l7 + 10440, $t2867);
do {
$t2868 = ($l8 < 1);
if ($t2868) { break 1; }
F64::run(($l7 + 10336) & 0xFFFFFFFF);
} while (false);
do {
$t2869 = $l9;
if ($t2869) { break 1; }
$t2870 = __loadI32($l7 + 10464);
$t2871 = __loadI64($l7 + 10480);
$l4 = (((($t2871 < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2870) + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t2872 = __loadI328U($l4);
$t2873 = ($t2872 === 40);
if ($t2873) { break 3; }
} while (false);
do {
$t2874 = ($l70 < 1);
if ($t2874) { break 1; }
F64::run(($l7 + 10440) & 0xFFFFFFFF);
} while (false);
$t2875 = __loadI64($l7 + 10480);
$t2876 = ($t2875 < 1);
if ($t2876) { break 3; }
} while (false);
F64::run(($l7 + 10464) & 0xFFFFFFFF);
break 2;
} while (false);
$l16 = __add64($l16, 1);
$l11 = (__ltu64($l16, $l15)) ? $l15 : $l16;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2877 = ($l11 !== $l8);
if ($t2877) { break 1; }
$l63 = $l11;
break 5;
} while (false);
do {
$t2878 = __loadI328U($l4);
$l9 = $t2878;
$t2879 = ($l9 !== 41);
if ($t2879) { break 1; }
$t2880 = $l2;
if ($t2880) { break 1; }
$l63 = $l8;
break 5;
} while (false);
do {
do {
do {
$t2881 = ($l9 + 4294967256) & 0xFFFFFFFF;
if ($t2881 === 0) { break 1; } elseif ($t2881 === 1) { break 2; } else { break 3; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t2882 = $l2;
if ($t2882) { break 2; }
F45::run(9434904, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t2883 = ($l9 > $l2);
if ($t2883) { break 4; }
$l2 = $l9;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t2884 = __loadI64($l7 + 10504);
$l8 = $t2884;
$t2885 = __loadI32($l7 + 10488);
$l4 = $t2885;
do {
$t2886 = __loadI64($l7 + 10496);
$l11 = $t2886;
$t2887 = (((int)(($l11 === 0))) === 0);
if ($t2887) { break 1; }
$l9 = 0;
$t2888 = ($l8 === 0);
if ($t2888) { break 67; }
F85::run($l4);
break 67;
} while (false);
$t2889 = __loadI32($l7 + 10492);
$l2 = $t2889;
do {
$t2890 = __loadI64($l0 + 1920);
$t2891 = ($t2890 === 0);
if ($t2891) { break 1; }
$t2892 = __loadI6432U($l0 + 1904);
F85::run($t2892);
} while (false);
__storeI64($l0 + 1920, $l8);
__storeI64($l0 + 1912, $l11);
__storeI32($l0 + 1908, $l2);
__storeI32($l0 + 1904, $l4);
break 57;
} while (false);
F45::run(9434904, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F67::run(($l7 + 568) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l16, $l63);
$t2893 = __loadI64($l7 + 584);
__storeI64($l7 + 10432, $t2893);
$t2894 = __loadI64($l7 + 576);
__storeI64($l7 + 10424, $t2894);
$t2895 = __loadI64($l7 + 568);
__storeI64($l7 + 10416, $t2895);
F970::run(($l7 + 9336) & 0xFFFFFFFF, ($l7 + 10416) & 0xFFFFFFFF, 44);
$l4 = (int)(($l11 !== $l8));
do {
$t2896 = __loadI64($l7 + 10432);
$t2897 = ($t2896 < 1);
if ($t2897) { break 1; }
F64::run(($l7 + 10416) & 0xFFFFFFFF);
} while (false);
$l8 = $l4;
$t2898 = __loadI64($l7 + 9352);
$l16 = $t2898;
$t2899 = __loadI64($l7 + 9344);
$l11 = $t2899;
$t2900 = __loadI32($l7 + 9336);
$l4 = $t2900;
$t2901 = F63::run(1218264, ($l7 + 10440) & 0xFFFFFFFF);
$l2 = $t2901;
do {
$t2902 = ($l70 < 1);
if ($t2902) { break 1; }
F64::run(($l7 + 10440) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l63, $l8);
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
$t2903 = $l2;
if ($t2903 === 0) { break 2; } elseif ($t2903 === 1) { break 4; } elseif ($t2903 === 2) { break 4; } elseif ($t2903 === 3) { break 5; } elseif ($t2903 === 4) { break 5; } elseif ($t2903 === 5) { break 5; } elseif ($t2903 === 6) { break 6; } elseif ($t2903 === 7) { break 7; } elseif ($t2903 === 8) { break 7; } elseif ($t2903 === 9) { break 7; } elseif ($t2903 === 10) { break 9; } elseif ($t2903 === 11) { break 12; } elseif ($t2903 === 12) { break 1; } elseif ($t2903 === 13) { break 13; } elseif ($t2903 === 14) { break 14; } elseif ($t2903 === 15) { break 6; } elseif ($t2903 === 16) { break 8; } elseif ($t2903 === 17) { break 15; } elseif ($t2903 === 18) { break 11; } elseif ($t2903 === 19) { break 11; } elseif ($t2903 === 20) { break 16; } else { break 33; }
} while (false);
$t2904 = __ltu64(2, $l11);
if ($t2904) { break 2; }
break 32;
} while (false);
$t2905 = ($l11 === 0);
if ($t2905) { break 31; }
} while (false);
F833::run(($l7 + 9312) & 0xFFFFFFFF, $l4, $l6);
$t2906 = __loadF64($l7 + 9328);
$t2907 = __loadI328U($l7 + 9312);
$l2 = $t2907;
$l20 = ($l2) ? $t2906 : (0.0);
$t2908 = __loadF64($l7 + 9320);
$l19 = ($l2) ? $t2908 : (0.0);
do {
do {
$t2909 = ($l11 === 1);
if ($t2909) { break 1; }
F833::run(($l7 + 9288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
F347::run($l4, $l11, $l16);
$t2910 = __loadI328U($l7 + 9288);
$t2911 = $t2910;
if ($t2911) { break 2; }
break 30;
} while (false);
F347::run($l4, 1, $l16);
break 29;
} while (false);
$t2912 = __loadF64($l7 + 9304);
$l74 = $t2912;
$t2913 = __loadF64($l7 + 9296);
$l21 = $t2913;
break 29;
} while (false);
$t2914 = ($l11 === 0);
if ($t2914) { break 17; }
F833::run(($l7 + 10392) & 0xFFFFFFFF, $l4, $l6);
F347::run($l4, $l11, $l16);
$t2915 = __loadI328U($l7 + 10392);
$t2916 = ($t2915 !== 1);
if ($t2916) { continue 30; }
$t2917 = __loadF64($l7 + 10408);
$l20 = $t2917;
$t2918 = __loadF64($l7 + 10400);
$l19 = $t2918;
do {
$t2919 = ($l2 !== 1);
if ($t2919) { break 1; }
__storeI64($l7 + 8416, 0);
__storeF64($l7 + 8408, $l20);
__storeI64($l7 + 8400, 0);
__storeF64($l7 + 8392, $l19);
__storeI328($l7 + 8384, 0);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
continue 31;
} while (false);
__storeF64($l7 + 8856, $l20);
__storeI64($l7 + 8848, 0);
__storeF64($l7 + 8840, $l19);
__storeI64($l7 + 8832, 0);
__storeI328($l7 + 8824, 0);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
continue 30;
} while (false);
$t2920 = ($l11 === 0);
if ($t2920) { break 16; }
F832::run(($l7 + 264) & 0xFFFFFFFF, $l4);
$t2921 = __loadI64($l7 + 264);
$t2922 = ($t2921 !== 1);
if ($t2922) { break 28; }
$t2923 = __loadF64($l7 + 272);
$l20 = $t2923;
$t2924 = ($l2 !== 3);
if ($t2924) { break 12; }
do {
$t2925 = ($l11 === 1);
if ($t2925) { break 1; }
F832::run(($l7 + 248) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t2926 = __loadF64($l7 + 256);
$l19 = $t2926;
$t2927 = __loadI64($l7 + 248);
$l63 = $t2927;
F347::run($l4, $l11, $l16);
$l19 = (($l63 === 0)) ? $l20 : $l19;
break 26;
} while (false);
F347::run($l4, 1, $l16);
$l19 = $l20;
break 25;
} while (false);
$t2928 = ($l11 === 0);
if ($t2928) { break 15; }
F828::run(($l7 + 280) & 0xFFFFFFFF, $l4);
$t2929 = __loadI64($l7 + 288);
$l70 = $t2929;
$t2930 = __loadI64($l7 + 280);
$l63 = $t2930;
F347::run($l4, $l11, $l16);
$t2931 = ($l63 !== 1);
if ($t2931) { continue 28; }
__storeI328($l7 + 10280, 2);
__storeI64($l7 + 10288, $l70);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
continue 28;
} while (false);
$t2932 = ($l11 === 0);
if ($t2932) { break 14; }
F828::run(($l7 + 312) & 0xFFFFFFFF, $l4);
$t2933 = __loadI64($l7 + 312);
$t2934 = ($t2933 !== 1);
if ($t2934) { break 26; }
$t2935 = __loadI64($l7 + 320);
$l63 = $t2935;
do {
$t2936 = ($l2 !== 7);
if ($t2936) { break 1; }
$t2937 = ($l11 === 1);
if ($t2937) { break 12; }
F828::run(($l7 + 296) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t2938 = __loadI64($l7 + 304);
$l71 = $t2938;
$t2939 = __loadI64($l7 + 296);
$l70 = $t2939;
F347::run($l4, $l11, $l16);
$t2940 = ($l70 !== 1);
if ($t2940) { break 23; }
__storeI64($l7 + 10232, $l63);
__storeI328($l7 + 10224, 3);
__storeI64($l7 + 10240, $l71);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
continue 28;
} while (false);
F347::run($l4, $l11, $l16);
$t2941 = ($l2 !== 9);
if ($t2941) { break 22; }
__storeI64($l7 + 10176, $l63);
__storeI328($l7 + 10168, 5);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
continue 27;
} while (false);
$t2942 = !__ltu64(15, $l11);
if ($t2942) { break 25; }
break 2;
} while (false);
$t2943 = !__ltu64(5, $l11);
if ($t2943) { break 24; }
} while (false);
F832::run(($l7 + 408) & 0xFFFFFFFF, $l4);
$t2944 = __loadF64($l7 + 416);
$l20 = $t2944;
$t2945 = __loadI64($l7 + 408);
$l70 = $t2945;
F832::run(($l7 + 392) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t2946 = __loadF64($l7 + 400);
$l19 = $t2946;
$t2947 = __loadI64($l7 + 392);
$l71 = $t2947;
$l2 = (int)(($l2 === 10));
$l9 = ($l4 + (($l2) ? 48 : 96)) & 0xFFFFFFFF;
F832::run(($l7 + 376) & 0xFFFFFFFF, $l9);
$t2948 = __loadF64($l7 + 384);
$l21 = $t2948;
$t2949 = __loadI64($l7 + 376);
$l72 = $t2949;
F832::run(($l7 + 360) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$l63 = ($l2) ? 4 : 12;
$t2950 = !__ltu64($l63, $l11);
if ($t2950) { break 9; }
$t2951 = __loadI64($l7 + 360);
$l65 = $t2951;
$t2952 = __loadF64($l7 + 368);
$l74 = $t2952;
F832::run(($l7 + 344) & 0xFFFFFFFF, ($l4 + (__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = $l63 | 1;
$t2953 = !__ltu64($l63, $l11);
if ($t2953) { break 10; }
$t2954 = __loadI64($l7 + 352);
$l59 = $t2954;
$t2955 = __loadI64($l7 + 344);
$l62 = $t2955;
F832::run(($l7 + 328) & 0xFFFFFFFF, ($l4 + (__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t2956 = __loadI64($l7 + 328);
$l63 = $t2956;
$t2957 = __loadF64($l7 + 336);
$l78 = $t2957;
F347::run($l4, $l11, $l16);
__storeF64($l7 + 10096, (($l62 === 0)) ? (0.0) : ((\unpack('e', \pack('q', $l59))[1]) * (0.75)));
__storeF64($l7 + 10088, (($l65 === 0)) ? (1.0) : $l74);
__storeF64($l7 + 10080, (($l72 === 0)) ? (0.0) : $l21);
__storeF64($l7 + 10072, (($l71 === 0)) ? (0.0) : $l19);
__storeF64($l7 + 10064, (($l70 === 0)) ? (1.0) : $l20);
__storeI328($l7 + 10056, 6);
__storeF64($l7 + 10104, (($l63 === 0)) ? (0.0) : ($l78 * (0.75)));
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
continue 24;
} while (false);
$t2958 = ($l11 === 0);
if ($t2958) { break 10; }
F828::run(($l7 + 488) & 0xFFFFFFFF, $l4);
$t2959 = __loadI64($l7 + 496);
$l70 = $t2959;
$t2960 = __loadI64($l7 + 488);
$l63 = $t2960;
F347::run($l4, $l11, $l16);
$t2961 = ($l63 !== 1);
if ($t2961) { continue 23; }
do {
$t2962 = (($l12 & 1) === 0);
if ($t2962) { break 1; }
__storeI64($l7 + 9672, $l70);
__storeI328($l7 + 9664, (($l2 === 18)) ? 8 : 9);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
$l12 = 1;
continue 24;
} while (false);
$t2963 = F220::run((\unpack('e', \pack('q', $l70))[1]) * (0.017453292519943295));
$l20 = $t2963;
__storeI328($l7 + 9608, 1);
$l4 = (int)(($l2 === 18));
__storeF64($l7 + 9624, ($l4) ? $l20 : (1.0));
__storeF64($l7 + 9616, ($l4) ? (1.0) : $l20);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF);
$l12 = 0;
continue 23;
} while (false);
$t2964 = ($l11 === 0);
if ($t2964) { break 9; }
F834::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
$t2965 = __loadI328U($l7 + 10360);
$t2966 = ($t2965 === 0);
if ($t2966) { break 15; }
F347::run($l4, $l11, $l16);
break 16;
} while (false);
$t2967 = ($l11 === 0);
if ($t2967) { break 8; }
F832::run(($l7 + 440) & 0xFFFFFFFF, $l4);
$t2968 = __loadI64($l7 + 440);
$l63 = $t2968;
F347::run($l4, $l11, $l16);
$t2969 = ($l63 === 0);
if ($t2969) { continue 21; }
__storeI64($l7 + 9960, 4607182418800017408);
__storeI64($l7 + 9952, 4607182418800017408);
__storeI328($l7 + 9944, 1);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF);
continue 21;
} while (false);
$t2970 = !__ltu64(2, $l11);
if ($t2970) { break 19; }
F832::run(($l7 + 472) & 0xFFFFFFFF, $l4);
$t2971 = __loadF64($l7 + 480);
$l20 = $t2971;
$t2972 = __loadI64($l7 + 472);
$l63 = $t2972;
F832::run(($l7 + 456) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t2973 = __loadF64($l7 + 464);
$l19 = $t2973;
$t2974 = __loadI64($l7 + 456);
$l70 = $t2974;
F347::run($l4, $l11, $l16);
__storeF64($l7 + 9896, (($l63 === 0)) ? (1.0) : $l20);
__storeI328($l7 + 9888, 1);
__storeF64($l7 + 9904, (($l70 === 0)) ? (1.0) : $l19);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9888) & 0xFFFFFFFF);
continue 20;
} while (false);
$t2975 = ($l11 === 0);
if ($t2975) { break 6; }
F834::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
F347::run($l4, $l11, $l16);
$t2976 = __loadI328U($l7 + 10360);
$t2977 = ($t2976 !== 1);
if ($t2977) { break 11; }
do {
$t2978 = __loadI328U($l7 + 10384);
$t2979 = ($t2978 !== 1);
if ($t2979) { break 1; }
$t2980 = __loadF64($l7 + 10368);
$l20 = $t2980;
$t2981 = ($l20 > (0.0));
if ($t2981) { break 11; }
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14 + 16, 0);
__storeI64($l14 + 24, 0);
__storeI328($l7 + 9776, 0);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
$l12 = 1;
continue 19;
} while (false);
$t2982 = !__ltu64(3, $l11);
if ($t2982) { break 17; }
F832::run(($l7 + 552) & 0xFFFFFFFF, $l4);
$t2983 = __loadF64($l7 + 560);
$l74 = $t2983;
$t2984 = __loadI64($l7 + 552);
$l70 = $t2984;
F832::run(($l7 + 536) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t2985 = __loadF64($l7 + 544);
$l20 = $t2985;
$t2986 = __loadI64($l7 + 536);
$l71 = $t2986;
F832::run(($l7 + 520) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t2987 = __loadF64($l7 + 528);
$l78 = $t2987;
$t2988 = __loadI64($l7 + 520);
$l72 = $t2988;
F828::run(($l7 + 504) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t2989 = __loadF64($l7 + 512);
$l19 = $t2989;
$t2990 = __loadI64($l7 + 504);
$l63 = $t2990;
F347::run($l4, $l11, $l16);
$t2991 = ($l63 !== 1);
if ($t2991) { continue 18; }
$l21 = (($l71 === 0)) ? (0.0) : $l20;
$l20 = (($l72 === 0)) ? (0.0) : $l78;
do {
$l74 = (($l70 === 0)) ? (0.0) : $l74;
$l4 = (int)(($l74 != (0.0)));
$t2992 = $l4;
if ($t2992) { break 1; }
$t2993 = ($l21 != (0.0));
if ($t2993) { break 1; }
$t2994 = ($l20 != (0.0));
if ($t2994) { break 9; }
} while (false);
$l78 = (($l74 * $l74) + ($l21 * $l21)) + ($l20 * $l20);
$t2995 = ($l20 != (0.0));
if ($t2995) { break 7; }
$t2996 = ($l78 > (0.0));
if ($t2996) { break 6; }
break 7;
} while (false);
F347::run($l4, $l11, $l16);
$l4 = (int)(($l2 === 4));
$l19 = ($l4) ? (1.0) : $l20;
$l20 = ($l4) ? $l20 : (1.0);
break 13;
} while (false);
F347::run($l4, 1, $l16);
break 11;
} while (false);
F48::run(9434904, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(9434904, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l4, 0, $l16);
continue 13;
} while (false);
$t2997 = ($l12 | ($l4 & ((int)(($l21 != (0.0)))))) & 1;
if ($t2997) { break 1; }
$t2998 = F220::run($l19 * (0.017453292519943295));
$l20 = $t2998;
__storeI328($l7 + 9496, 1);
$l4 = (int)(($l74 == (0.0)));
__storeF64($l7 + 9512, ($l4) ? (1.0) : $l20);
__storeF64($l7 + 9504, ($l4) ? $l20 : (1.0));
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
$l12 = 0;
continue 12;
} while (false);
do {
$t2999 = ($l78 != (0.0));
if ($t2999) { break 1; }
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeI328($l7 + 9440, 0);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9440) & 0xFFFFFFFF);
continue 12;
} while (false);
$l19 = $l19 * (0.008726646259971648);
$t3000 = F221::run($l19);
$l79 = $t3000;
$t3001 = F220::run($l19);
$l80 = $t3001;
$t3002 = F221::run($l19);
$l81 = $t3002;
$t3003 = F221::run($l19);
$l82 = $t3003;
__storeI64($l17, 0);
__storeI64($l17 + 8, 0);
__storeI328($l7 + 9384, 6);
$l19 = sqrt($l78);
$l74 = __fdiv($l74, $l19);
$l20 = __fdiv($l20, $l19);
$l83 = $l20 * $l20;
$l78 = ($l74 * $l74) + $l83;
$t3004 = $l78 + $l78;
$l78 = $l81 * $l82;
__storeF64($l7 + 9416, (1.0) - ($t3004 * $l78));
$l19 = __fdiv($l21, $l19);
$l21 = ($l19 * $l19) + $l83;
__storeF64($l7 + 9392, (1.0) - (($l21 + $l21) * $l78));
$l19 = ($l74 * $l19) * $l78;
$l20 = $l20 * ($l79 * $l80);
$l21 = $l19 - $l20;
__storeF64($l7 + 9408, $l21 + $l21);
$l20 = $l20 + $l19;
__storeF64($l7 + 9400, $l20 + $l20);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9384) & 0xFFFFFFFF);
continue 11;
} while (false);
__storeI328($l7 + 9552, 2);
__storeF64($l7 + 9560, (($l20 < (0.0))) ? (-$l19) : $l19);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
continue 10;
} while (false);
__storeF64($l7 + 9840, $l20);
__storeI328($l7 + 9832, 7);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
$l12 = 1;
continue 9;
} while (false);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 24, 0);
__storeI328($l7 + 9720, 0);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$l12 = 1;
continue 8;
} while (false);
F832::run(($l7 + 424) & 0xFFFFFFFF, $l4);
$t3005 = __loadI64($l7 + 424);
$l63 = $t3005;
F347::run($l4, $l11, $l16);
$t3006 = ($l63 === 0);
if ($t3006) { continue 7; }
} while (false);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI328($l7 + 10000, 0);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
continue 6;
} while (false);
__storeI64($l7 + 10120, $l63);
__storeI328($l7 + 10112, 4);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
continue 5;
} while (false);
__storeF64($l7 + 9240, $l19);
__storeF64($l7 + 9232, $l20);
__storeI328($l7 + 9224, 1);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
continue 4;
} while (false);
$l21 = 0.0;
$l74 = 0.0;
} while (false);
__storeF64($l7 + 5288, $l74);
__storeF64($l7 + 5280, $l20);
__storeF64($l7 + 5272, $l21);
__storeF64($l7 + 5264, $l19);
__storeI328($l7 + 5256, 0);
F835::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
continue 2;
} while (false);
F347::run($l4, $l11, $l16);
continue 1;
}
} while (false);
$t3007 = __loadI32($l14);
$t3008 = ($t3007 !== 1701736302);
if ($t3008) { break 1; }
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
do {
$t3009 = __loadI64($l0 + 1800);
$t3010 = ($t3009 === 0);
if ($t3010) { break 1; }
$t3011 = __loadI6432U($l4);
F85::run($t3011);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 53;
} while (false);
$l9 = 0;
$t3012 = __loadI32($l0 + 3028);
F1046::run(($l7 + 4744) & 0xFFFFFFFF, $l3, $t3012, $l6, 0);
do {
$t3013 = __loadI64($l7 + 4752);
$t3014 = (((int)(($t3013 === 0))) === 0);
if ($t3014) { break 1; }
$t3015 = __loadI64($l7 + 4760);
$t3016 = ($t3015 === 0);
if ($t3016) { break 62; }
$t3017 = __loadI6432U($l7 + 4744);
F85::run($t3017);
break 62;
} while (false);
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
do {
$t3018 = __loadI64($l0 + 1800);
$t3019 = ($t3018 === 0);
if ($t3019) { break 1; }
$t3020 = __loadI6432U($l4);
F85::run($t3020);
} while (false);
$t3021 = __loadI64($l7 + 4760);
__storeI64($l4 + 16, $t3021);
$t3022 = __loadI64($l7 + 4752);
__storeI64($l4 + 8, $t3022);
$t3023 = __loadI64($l7 + 4744);
__storeI64($l4, $t3023);
break 52;
} while (false);
F1056::run($l0, $l12, $l3, $l6);
break 51;
} while (false);
__storeF64($l0 + 784, $l20);
break 50;
} while (false);
__storeF64($l0 + 776, $l20);
break 49;
} while (false);
__storeF64($l0 + 768, $l20);
break 48;
} while (false);
__storeF64($l0 + 760, $l20);
break 47;
} while (false);
F347::run($l4, $l11, $l8);
break 50;
} while (false);
$t3024 = __loadI64($l10 + 16);
__storeI64($l0 + 1368, $t3024);
$t3025 = __loadI64($l10 + 8);
__storeI64($l0 + 1360, $t3025);
$t3026 = __loadI64($l10);
__storeI64($l0 + 1352, $t3026);
$t3027 = __loadI64($l4);
__storeI64($l0 + 1376, $t3027);
$t3028 = __loadI64($l4 + 8);
__storeI64($l0 + 1384, $t3028);
$t3029 = __loadI64($l4 + 16);
__storeI64($l0 + 1392, $t3029);
$t3030 = __loadI64($l2);
__storeI64($l0 + 1400, $t3030);
$t3031 = __loadI64($l2 + 8);
__storeI64($l0 + 1408, $t3031);
$t3032 = __loadI64($l2 + 16);
__storeI64($l0 + 1416, $t3032);
$t3033 = __loadI64($l9 + 16);
__storeI64($l0 + 1440, $t3033);
$t3034 = __loadI64($l9 + 8);
__storeI64($l0 + 1432, $t3034);
$t3035 = __loadI64($l9);
__storeI64($l0 + 1424, $t3035);
break 45;
} while (false);
$t3036 = __loadI64($l10 + 16);
__storeI64($l0 + 1608, $t3036);
$t3037 = __loadI64($l10 + 8);
__storeI64($l0 + 1600, $t3037);
$t3038 = __loadI64($l10);
__storeI64($l0 + 1592, $t3038);
$t3039 = __loadI64($l4);
__storeI64($l0 + 1616, $t3039);
$t3040 = __loadI64($l4 + 8);
__storeI64($l0 + 1624, $t3040);
$t3041 = __loadI64($l4 + 16);
__storeI64($l0 + 1632, $t3041);
$t3042 = __loadI64($l2);
__storeI64($l0 + 1640, $t3042);
$t3043 = __loadI64($l2 + 8);
__storeI64($l0 + 1648, $t3043);
$t3044 = __loadI64($l2 + 16);
__storeI64($l0 + 1656, $t3044);
$t3045 = __loadI64($l9 + 16);
__storeI64($l0 + 1680, $t3045);
$t3046 = __loadI64($l9 + 8);
__storeI64($l0 + 1672, $t3046);
$t3047 = __loadI64($l9);
__storeI64($l0 + 1664, $t3047);
break 44;
} while (false);
$t3048 = F830::run($l4, 1244048);
$t3049 = (($t3048 & 1) === 0);
if ($t3049) { break 1; }
$l8 = __add64($l11, -1);
$t3050 = __ltu64($l11, $l8);
if ($t3050) { break 2; }
F67::run(($l7 + 176) & 0xFFFFFFFF, $l4, 10, $l8);
$t3051 = __loadI64($l7 + 192);
$l8 = $t3051;
__storeI64($l7 + 3328, $l8);
$t3052 = __loadI64($l7 + 184);
__storeI64($l7 + 3320, $t3052);
$t3053 = __loadI64($l7 + 176);
__storeI64($l7 + 3312, $t3053);
F970::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 3312) & 0xFFFFFFFF, 44);
do {
$t3054 = ($l8 < 1);
if ($t3054) { break 1; }
F64::run(($l7 + 3312) & 0xFFFFFFFF);
} while (false);
$t3055 = __loadI64($l7 + 5272);
$l8 = $t3055;
$t3056 = __loadI32($l7 + 5256);
$l4 = $t3056;
$t3057 = __loadI64($l7 + 5264);
$l11 = $t3057;
$t3058 = ($l11 !== 2);
if ($t3058) { break 3; }
$t3059 = __loadI64($l4 + 16);
$l11 = $t3059;
$t3060 = __loadI64($l4 + 8);
$l2 = (int)(($l11 < -6917529027641081856));
$t3061 = ((($l2) ? ((__shru64($l11, 56)) & 31) : $t3060) !== 4);
if ($t3061) { break 4; }
$t3062 = __loadI32($l4);
$t3063 = __loadI32((($l2) ? $l4 : $t3062));
$t3064 = ($t3063 !== 1869903201);
if ($t3064) { break 4; }
$t3065 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l11 = $t3065;
__storeI64($l7 + 4976, $l11);
$t3066 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 4968, $t3066);
$t3067 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 4960, $t3067);
do {
do {
$t3068 = ($l11 > 0);
if ($t3068) { break 1; }
$t3069 = ($l11 !== -5764607523034234880);
if ($t3069) { break 2; }
} while (false);
F73::run(($l7 + 4960) & 0xFFFFFFFF);
} while (false);
F347::run($l4, 2, $l8);
__storeI64($l7 + 3296, 0);
__storeI64($l7 + 3304, 0);
$t3070 = __loadF64($l6 + 72);
__storeF64($l7 + 5032, $t3070);
$t3071 = __loadF64($l6 + 64);
__storeF64($l7 + 5024, $t3071);
$t3072 = __loadF64($l6 + 40);
__storeF64($l7 + 5016, $t3072);
$t3073 = __loadF64($l6 + 24);
$l20 = $t3073;
__storeF64($l7 + 5008, $l20);
$t3074 = __loadF64($l6 + 16);
__storeF64($l7 + 5000, $t3074);
$t3075 = __loadF64($l6 + 8);
__storeF64($l7 + 4992, $t3075);
$t3076 = __loadF64($l6);
__storeF64($l7 + 4984, $t3076);
F1057::run(($l7 + 160) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, ($l7 + 3296) & 0xFFFFFFFF, $l20);
do {
$t3077 = __loadI64($l7 + 160);
$t3078 = ($t3077 === 0);
if ($t3078) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 3048) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, 80);
$l9 = 1;
do {
$t3079 = __loadI328U($l0 + 336);
$t3080 = ($t3079 !== 1);
if ($t3080) { break 1; }
F864::run(($l0 + 336) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 336, 1);
__copy($__bloodpdfEngineM, ($l0 + 337) & 0xFFFFFFFF, ($l7 + 3041) & 0xFFFFFFFF, 87);
__storeI328($l0 + 1488, 0);
__storeI64($l0 + 1480, 0);
__storeI64($l0 + 1472, 0);
break 53;
} while (false);
F64::run(($l7 + 4960) & 0xFFFFFFFF);
break 7;
} while (false);
$l9 = 0;
F1001::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 0);
$t3081 = __loadI328U($l7 + 5256);
$t3082 = ($t3081 !== 1);
if ($t3082) { break 51; }
$t3083 = __loadI64($l7 + 5280);
$l8 = $t3083;
__storeI64($l7 + 4952, $l8);
$t3084 = __loadI64($l7 + 5272);
$l11 = $t3084;
__storeI64($l7 + 4944, $l11);
$t3085 = __loadI64($l7 + 5264);
$l15 = $t3085;
__storeI64($l7 + 4936, $l15);
__storeI64($l0 + 1488, $l8);
__storeI64($l0 + 1480, $l11);
__storeI64($l0 + 1472, $l15);
$l4 = ($l0 + 336) & 0xFFFFFFFF;
$l9 = 1;
$t3086 = __loadI328U($l0 + 336);
$t3087 = ($t3086 === 1);
if ($t3087) { break 4; }
break 5;
} while (false);
F45::run(247901176, 931);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l4, $l11, $l8);
break 4;
} while (false);
F347::run($l4, 2, $l8);
break 3;
} while (false);
F864::run($l4);
} while (false);
__storeI328($l4, 0);
break 46;
} while (false);
do {
$t3088 = __loadI64($l0 + 1296);
$t3089 = ($t3088 < 1);
if ($t3089) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
$l9 = 0;
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089600);
break 45;
} while (false);
$t3090 = __loadI64($l7 + 5056);
__storeI64($l0 + 2040, $t3090);
$t3091 = __loadI64($l7 + 5048);
__storeI64($l0 + 2032, $t3091);
$t3092 = __loadI64($l7 + 5040);
__storeI64($l0 + 2024, $t3092);
break 35;
} while (false);
$t3093 = __loadI64($l7 + 5056);
__storeI64($l0 + 1584, $t3093);
$t3094 = __loadI64($l7 + 5048);
__storeI64($l0 + 1576, $t3094);
$t3095 = __loadI64($l7 + 5040);
__storeI64($l0 + 1568, $t3095);
break 34;
} while (false);
$t3096 = __loadI64($l7 + 5056);
__storeI64($l0 + 1560, $t3096);
$t3097 = __loadI64($l7 + 5048);
__storeI64($l0 + 1552, $t3097);
$t3098 = __loadI64($l7 + 5040);
__storeI64($l0 + 1544, $t3098);
break 33;
} while (false);
$t3099 = __loadI64($l7 + 5056);
__storeI64($l0 + 1536, $t3099);
$t3100 = __loadI64($l7 + 5048);
__storeI64($l0 + 1528, $t3100);
$t3101 = __loadI64($l7 + 5040);
__storeI64($l0 + 1520, $t3101);
break 32;
} while (false);
$t3102 = __loadI64($l7 + 5056);
__storeI64($l0 + 1512, $t3102);
$t3103 = __loadI64($l7 + 5048);
__storeI64($l0 + 1504, $t3103);
$t3104 = __loadI64($l7 + 5040);
__storeI64($l0 + 1496, $t3104);
break 31;
} while (false);
$t3105 = __loadI64($l7 + 5056);
__storeI64($l0 + 1464, $t3105);
$t3106 = __loadI64($l7 + 5048);
__storeI64($l0 + 1456, $t3106);
$t3107 = __loadI64($l7 + 5040);
__storeI64($l0 + 1448, $t3107);
break 30;
} while (false);
$t3108 = __loadI64($l7 + 5080);
__storeI64($l0 + 2280, $t3108);
$t3109 = __loadI64($l7 + 5072);
__storeI64($l0 + 2272, $t3109);
$t3110 = __loadI64($l7 + 5064);
__storeI64($l0 + 2264, $t3110);
break 29;
} while (false);
$t3111 = __loadI64($l7 + 5080);
__storeI64($l0 + 1776, $t3111);
$t3112 = __loadI64($l7 + 5072);
__storeI64($l0 + 1768, $t3112);
$t3113 = __loadI64($l7 + 5064);
__storeI64($l0 + 1760, $t3113);
break 28;
} while (false);
$t3114 = __loadI64($l7 + 5080);
__storeI64($l0 + 1752, $t3114);
$t3115 = __loadI64($l7 + 5072);
__storeI64($l0 + 1744, $t3115);
$t3116 = __loadI64($l7 + 5064);
__storeI64($l0 + 1736, $t3116);
break 27;
} while (false);
$t3117 = __loadI64($l7 + 5080);
__storeI64($l0 + 1728, $t3117);
$t3118 = __loadI64($l7 + 5072);
__storeI64($l0 + 1720, $t3118);
$t3119 = __loadI64($l7 + 5064);
__storeI64($l0 + 1712, $t3119);
break 26;
} while (false);
$t3120 = __loadI64($l7 + 5080);
__storeI64($l0 + 1704, $t3120);
$t3121 = __loadI64($l7 + 5072);
__storeI64($l0 + 1696, $t3121);
$t3122 = __loadI64($l7 + 5064);
__storeI64($l0 + 1688, $t3122);
break 25;
} while (false);
$t3123 = __loadI64($l7 + 5080);
__storeI64($l0 + 1680, $t3123);
$t3124 = __loadI64($l7 + 5072);
__storeI64($l0 + 1672, $t3124);
$t3125 = __loadI64($l7 + 5064);
__storeI64($l0 + 1664, $t3125);
break 24;
} while (false);
$t3126 = __loadI64($l7 + 5080);
__storeI64($l0 + 1656, $t3126);
$t3127 = __loadI64($l7 + 5072);
__storeI64($l0 + 1648, $t3127);
$t3128 = __loadI64($l7 + 5064);
__storeI64($l0 + 1640, $t3128);
break 23;
} while (false);
$t3129 = __loadI64($l7 + 5080);
__storeI64($l0 + 1632, $t3129);
$t3130 = __loadI64($l7 + 5072);
__storeI64($l0 + 1624, $t3130);
$t3131 = __loadI64($l7 + 5064);
__storeI64($l0 + 1616, $t3131);
break 22;
} while (false);
$t3132 = __loadI64($l7 + 5080);
__storeI64($l0 + 1608, $t3132);
$t3133 = __loadI64($l7 + 5072);
__storeI64($l0 + 1600, $t3133);
$t3134 = __loadI64($l7 + 5064);
__storeI64($l0 + 1592, $t3134);
break 21;
} while (false);
$t3135 = __loadI64($l7 + 5080);
__storeI64($l0 + 1440, $t3135);
$t3136 = __loadI64($l7 + 5072);
__storeI64($l0 + 1432, $t3136);
$t3137 = __loadI64($l7 + 5064);
__storeI64($l0 + 1424, $t3137);
break 20;
} while (false);
$t3138 = __loadI64($l7 + 5080);
__storeI64($l0 + 1416, $t3138);
$t3139 = __loadI64($l7 + 5072);
__storeI64($l0 + 1408, $t3139);
$t3140 = __loadI64($l7 + 5064);
__storeI64($l0 + 1400, $t3140);
break 19;
} while (false);
$t3141 = __loadI64($l7 + 5080);
__storeI64($l0 + 1392, $t3141);
$t3142 = __loadI64($l7 + 5072);
__storeI64($l0 + 1384, $t3142);
$t3143 = __loadI64($l7 + 5064);
__storeI64($l0 + 1376, $t3143);
break 18;
} while (false);
$t3144 = __loadI64($l7 + 5080);
__storeI64($l0 + 1368, $t3144);
$t3145 = __loadI64($l7 + 5072);
__storeI64($l0 + 1360, $t3145);
$t3146 = __loadI64($l7 + 5064);
__storeI64($l0 + 1352, $t3146);
break 17;
} while (false);
do {
$l8 = __add64($l11, -1);
$t3147 = __ltu64($l11, $l8);
if ($t3147) { break 1; }
F67::run(($l7 + 120) & 0xFFFFFFFF, $l4, 0, $l8);
$t3148 = __loadI64($l7 + 136);
$l8 = $t3148;
__storeI64($l7 + 3352, $l8);
$t3149 = __loadI64($l7 + 128);
__storeI64($l7 + 3344, $t3149);
$t3150 = __loadI64($l7 + 120);
__storeI64($l7 + 3336, $t3150);
F832::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 3336) & 0xFFFFFFFF);
$t3151 = __loadI64($l7 + 112);
$l15 = $t3151;
$t3152 = __loadI64($l7 + 104);
$l11 = $t3152;
do {
$t3153 = ($l8 < 1);
if ($t3153) { break 1; }
F64::run(($l7 + 3336) & 0xFFFFFFFF);
} while (false);
$t3154 = ($l11 !== 1);
if ($t3154) { break 26; }
$t3155 = F375::run(__fdiv((\unpack('e', \pack('q', $l15))[1]), (100.0)), 0.0, 1.0);
__storeF64($l0 + 2792, $t3155);
break 17;
} while (false);
F45::run(247901176, 789);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3156 = __loadI32($l14);
$t3157 = ($t3156 !== 1869903201);
if ($t3157) { break 1; }
__storeI32($l0 + 2984, 2294967296);
break 15;
} while (false);
$t3158 = F975::run($l4);
$l8 = $t3158;
$t3159 = (($l8 & 255) !== 1);
if ($t3159) { break 23; }
__storeI6432($l0 + 2984, __shru64($l8, 32));
break 14;
} while (false);
__storeI328($l0 + 3040, $l4);
$t3160 = __loadI328U($l0 + 3039);
__storeI328($l0 + 3038, ($l4) ? $l4 : $t3160);
break 13;
} while (false);
do {
do {
do {
$t3161 = F1000::run($l4);
$l2 = $t3161 & 255;
$t3162 = ($l2 === 5);
if ($t3162) { break 1; }
$t3163 = ($l8 !== 2);
if ($t3163) { break 2; }
$t3164 = F1000::run(($l4 + 24) & 0xFFFFFFFF);
$l10 = $t3164;
$t3165 = __loadI64($l7 + 5104);
F347::run($l4, 2, $t3165);
$l4 = $l10 & 255;
$t3166 = ($l4 !== 5);
if ($t3166) { break 3; }
break 24;
} while (false);
$t3167 = __loadI64($l7 + 5104);
F347::run($l4, $l8, $t3167);
break 23;
} while (false);
$t3168 = __loadI64($l7 + 5104);
F347::run($l4, $l8, $t3168);
$l4 = $l2;
} while (false);
__storeI328($l0 + 3040, $l4);
__storeI328($l0 + 3039, $l2);
__storeI328($l0 + 3038, ($l2) ? $l2 : $l4);
break 12;
} while (false);
__storeI328($l0 + 3037, 0);
break 11;
} while (false);
$l9 = 1;
__storeI328($l0 + 3037, 1);
break 19;
} while (false);
$t3169 = F830::run($l4, 1244048);
$t3170 = (($t3169 & 1) === 0);
if ($t3170) { break 1; }
F65::run(($l7 + 80) & 0xFFFFFFFF, $l3);
$t3171 = __loadI64($l7 + 96);
$l15 = $t3171;
__storeI64($l7 + 3400, $l15);
$t3172 = __loadI64($l7 + 88);
__storeI64($l7 + 3392, $t3172);
$t3173 = __loadI64($l7 + 80);
__storeI64($l7 + 3384, $t3173);
F65::run(($l7 + 56) & 0xFFFFFFFF, $l3);
$t3174 = __loadI64($l7 + 72);
$l8 = $t3174;
__storeI64($l7 + 3144, $l8);
$t3175 = __loadI64($l7 + 64);
$l11 = $t3175;
__storeI64($l7 + 3136, $l11);
$t3176 = __loadI64($l7 + 56);
__storeI64($l7 + 3128, $t3176);
$l11 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l11;
do {
$t3177 = ($l8 < 1);
if ($t3177) { break 1; }
F64::run(($l7 + 3128) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l11, -1);
$t3178 = __ltu64($l11, $l8);
if ($t3178) { break 2; }
F67::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 3384) & 0xFFFFFFFF, 8, $l8);
$t3179 = __loadI64($l7 + 48);
$l16 = $t3179;
__storeI64($l7 + 3376, $l16);
$t3180 = __loadI64($l7 + 40);
__storeI64($l7 + 3368, $t3180);
$t3181 = __loadI64($l7 + 32);
__storeI64($l7 + 3360, $t3181);
do {
$t3182 = ($l15 < 1);
if ($t3182) { break 1; }
F64::run(($l7 + 3384) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 3360) & 0xFFFFFFFF);
$t3183 = __loadI64($l7 + 24);
$l11 = $t3183;
$t3184 = __loadI64($l7 + 16);
$l8 = $t3184;
$t3185 = __loadI32($l7 + 12);
$l2 = $t3185;
$t3186 = __loadI32($l7 + 8);
$l4 = $t3186;
do {
$t3187 = ($l16 < 1);
if ($t3187) { break 1; }
F64::run(($l7 + 3360) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 5116, $l2);
__storeI32($l7 + 5112, $l4);
__storeI64($l7 + 5128, $l11);
__storeI64($l7 + 5120, $l8);
do {
do {
$l2 = (int)(($l11 < -6917529027641081856));
$l8 = ($l2) ? ((__shru64($l11, 56)) & 31) : $l8;
$t3188 = ($l8 === 0);
if ($t3188) { break 1; }
$l4 = ($l2) ? (($l7 + 5112) & 0xFFFFFFFF) : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3189 = ($l8 === 0);
if ($t3189) { break 3; }
$t3190 = __loadI328U($l4);
$l2 = $t3190;
$t3191 = ((int)(($l2 < 33))) & (((__shru64(4294981120, $l2)) & 0xFFFFFFFF));
if ($t3191) { break 2; }
$l8 = __add64($l8, -1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t3192 = (($l2 & 254) !== 40);
if ($t3192) { continue 1; }
break;
}
} while (false);
$t3193 = ($l11 < 1);
if ($t3193) { break 19; }
F64::run(($l7 + 5112) & 0xFFFFFFFF);
break 19;
} while (false);
__storeI328($l0 + 3036, 0);
$l4 = ($l0 + 2576) & 0xFFFFFFFF;
do {
$t3194 = __loadI64($l0 + 2592);
$t3195 = ($t3194 < 1);
if ($t3195) { break 1; }
F64::run($l4);
} while (false);
$t3196 = __loadI64($l7 + 5128);
__storeI64($l4 + 16, $t3196);
$t3197 = __loadI64($l7 + 5120);
__storeI64($l4 + 8, $t3197);
$t3198 = __loadI64($l7 + 5112);
__storeI64($l4, $t3198);
break 9;
} while (false);
$l9 = 0;
$t3199 = F63::run(1219512, $l4);
$l4 = $t3199;
$t3200 = (__s32($l4) < __s32(0));
if ($t3200) { break 17; }
do {
$t3201 = __loadI64($l0 + 2592);
$t3202 = ($t3201 < 1);
if ($t3202) { break 1; }
F64::run(($l0 + 2576) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2580, 0);
__storeI32($l0 + 2576, 1097374);
__storeI64($l0 + 2588, 0);
__storeI32($l0 + 2596, 0);
__storeI328($l0 + 3036, (($l4 < 4)) ? $l4 : 4);
break 8;
} while (false);
F45::run(247901176, 543);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3203 = F21::run($l14, 1050301, 19);
$t3204 = $t3203;
if ($t3204) { break 2; }
__storeI328($l0 + 3113, 0);
$l2 = 5;
break 3;
} while (false);
$t3205 = F21::run($l14, 1050288, 12);
$t3206 = $t3205;
if ($t3206) { break 1; }
__storeI328($l0 + 3113, 0);
$l2 = 4;
break 2;
} while (false);
$l9 = 0;
$t3207 = (__s32($l4) < __s32(0));
if ($t3207) { break 13; }
__storeI328($l0 + 3113, (int)(((($l4 + 4294967275) & 0xFFFFFFFF) < 2)));
$l2 = 3;
$t3208 = ($l4 > 21);
if ($t3208) { break 1; }
$t3209 = __loadI328U($l4 + 1219728);
$l2 = $t3209;
} while (false);
__storeI328($l0 + 3035, $l2);
break 3;
} while (false);
$t3210 = F1022::run($l0, $l4, $l3, 1, $l6);
$l9 = $t3210;
break 11;
} while (false);
$t3211 = ($l11 !== 4);
if ($t3211) { break 2; }
$t3212 = __loadI32($l14);
$t3213 = ($t3212 !== 1701736302);
if ($t3213) { break 2; }
do {
$t3214 = __loadI64($l0 + 1320);
$t3215 = ($t3214 < 1);
if ($t3215) { break 1; }
F64::run(($l0 + 1304) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1308, 0);
__storeI32($l0 + 1304, 1097374);
__storeI64($l0 + 1316, 0);
__storeI32($l0 + 1324, 0);
} while (false);
$l9 = 1;
break 9;
} while (false);
do {
$t3216 = __loadI64($l0 + 1296);
$t3217 = ($t3216 < 1);
if ($t3217) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
$l9 = 0;
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1058223);
break 8;
} while (false);
F64::run(($l7 + 3824) & 0xFFFFFFFF);
break 3;
} while (false);
F834::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
$t3218 = __loadI328U($l7 + 5256);
$t3219 = ($t3218 !== 1);
if ($t3219) { break 2; }
$t3220 = __loadI328U($l7 + 5280);
$l4 = $t3220;
$t3221 = __loadI32($l7 + 5281);
__storeI32($l7 + 5248, $t3221);
$t3222 = __loadI32($l7 + 5284);
__storeI32($l7 + 5251, $t3222);
$t3223 = (((($l4 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t3223) { break 3; }
} while (false);
$l9 = 0;
break 5;
} while (false);
$l9 = 0;
break 4;
} while (false);
$t3224 = __loadF64($l7 + 5272);
$l20 = $t3224;
$t3225 = __loadF64($l7 + 5264);
__storeF64($l0 + 2288, $t3225);
__storeI328($l0 + 2304, $l4);
$t3226 = __loadI32($l7 + 5248);
__storeI32($l0 + 2305, $t3226);
$t3227 = __loadI32($l7 + 5251);
__storeI32($l0 + 2308, $t3227);
__storeF64($l0 + 2296, $l20);
break 2;
} while (false);
$l9 = 0;
$t3228 = __loadI64($l4 + 16);
$l8 = $t3228;
$t3229 = __loadI64($l4 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $t3229), -5);
$t3230 = __ltu64(2, $l8);
if ($t3230) { break 2; }
$t3231 = __loadI32($l4);
$l4 = ($l2) ? $l4 : $t3231;
do {
do {
do {
do {
do {
$t3232 = ($l8 & 0xFFFFFFFF);
if ($t3232 === 0) { break 1; } elseif ($t3232 === 1) { break 7; } elseif ($t3232 === 2) { break 2; } else { break 1; }
} while (false);
$t3233 = __loadI6432U((($l4 + 1) & 0xFFFFFFFF));
$t3234 = __loadI6432U($l4);
$l8 = ($t3233 << (32 & 63)) | $t3234;
$t3235 = ($l8 === 7305798934770314355);
if ($t3235) { break 2; }
$t3236 = ($l8 === 7308901756768840803);
if ($t3236) { break 3; }
$t3237 = ($l8 === 8387236799033077365);
if ($t3237) { break 2; }
break 6;
} while (false);
$t3238 = __loadI6432U((($l4 + 3) & 0xFFFFFFFF));
$t3239 = __loadI6432U($l4);
$l8 = ($t3238 << (32 & 63)) | $t3239;
$t3240 = ($l8 === 8388361560772865641);
if ($t3240) { break 3; }
$t3241 = ($l8 !== 7809639177727340137);
if ($t3241) { break 5; }
} while (false);
__storeI328($l0 + 3085, 0);
break 3;
} while (false);
$l9 = 1;
__storeI328($l0 + 3085, 1);
break 3;
} while (false);
$t3242 = __loadI328U($l1 + 3085);
__storeI328($l0 + 3085, $t3242);
} while (false);
$l9 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 10816) & 0xFFFFFFFF;
return $l9;
}
}
