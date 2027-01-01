<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1123 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 7264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
do {
do {
do {
do {
do {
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
$t1 = __loadI32($l0 + 3632);
$t2 = ($t1 !== $l2);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 3644);
$l3 = $t3;
$t4 = ($l3 === 4294967295);
if ($t4) { break 1; }
__storeI32($l0 + 3632, 4294967295);
$t5 = __loadI32($l0 + 3648);
$l18 = $t5;
__storeI32($l0 + 3648, 4294967295);
$t6 = __loadI32($l0 + 3640);
$l19 = $t6;
__storeI64($l0 + 3640, -1);
$l20 = 0;
do {
$t7 = __loadI64($l0 + 1424);
$t8 = !__ltu64($l2, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 1416);
$t10 = __loadI32((($t9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t10;
} while (false);
$t11 = __loadI64($l0 + 264);
$l21 = $l3;
$t12 = !__ltu64($l21, $t11);
if ($t12) { break 4; }
$t13 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l17 + 4136) & 0xFFFFFFFF, ($t13 + (__mul32($l3, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l17 + 4136) & 0xFFFFFFFF);
do {
do {
$t14 = __loadI328U($l17 + 7222);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadI328U($l17 + 7171);
$t17 = (($t16 & 255) !== 20);
if ($t17) { break 2; }
} while (false);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
break 2;
} while (false);
$t18 = __loadI32($l17 + 6280);
$t19 = __loadI64($l17 + 6288);
$l22 = $t19;
F1124::run(($l17 + 176) & 0xFFFFFFFF, $l0, ($l17 + 4136) & 0xFFFFFFFF, (($l22 === 0)) ? 1298624 : $t18, $l22, $l19);
$t20 = __loadI64($l17 + 192);
$l22 = $t20;
__storeI64($l17 + 4128, $l22);
$t21 = __loadI64($l17 + 184);
$l23 = $t21;
__storeI64($l17 + 4120, $l23);
$t22 = __loadI64($l17 + 176);
__storeI64($l17 + 4112, $t22);
do {
$t23 = (((($l22 < -6917529027641081856)) ? ((__shru64($l22, 56)) & 31) : $l23) !== 0);
if ($t23) { break 1; }
do {
$t24 = ($l22 < 1);
if ($t24) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
break 2;
} while (false);
$l24 = ($l17 + 472) & 0xFFFFFFFF;
$t25 = __loadI64($l9 + 8);
$l23 = $t25;
$t26 = F134::run(($l17 + 4136) & 0xFFFFFFFF, $l6);
$l25 = $t26;
F807::run(($l17 + 4136) & 0xFFFFFFFF);
$l26 = 0;
do {
$t27 = (($l25 & 1) === 0);
if ($t27) { break 1; }
F1125::run($l24, $l0, $l1, $l9, $l3, $l20, $l6, $l4);
$l26 = 1;
} while (false);
__storeI328($l17 + 464, $l26);
F1126::run(($l17 + 3696) & 0xFFFFFFFF, $l0, $l1, $l20);
__storeI328($l17 + 463, 1);
$t28 = __loadI64($l0 + 264);
$t29 = !__ltu64($l21, $t28);
if ($t29) { break 5; }
$t30 = __loadI64($l0 + 1624);
$t31 = !__ltu64($l19, $t30);
if ($t31) { break 6; }
$t32 = __loadI32($l0 + 256);
$t33 = __loadI32($l0 + 1616);
$t34 = __loadI32((((($t33 + (__mul32($l19, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1115::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t32 + (__mul32($l3, 3128))) & 0xFFFFFFFF, $l3, $t34, $l4, 0, 0, ($l17 + 3696) & 0xFFFFFFFF, ($l17 + 463) & 0xFFFFFFFF);
do {
$t35 = ($l22 < 1);
if ($t35) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$t36 = __loadI64($l9 + 8);
$l22 = $t36;
do {
do {
do {
$t37 = __loadI64($l9 + 16);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = __loadI32($l9);
$l3 = $t39;
break 2;
} while (false);
$t40 = !__ltu64($l23, $l22);
if ($t40) { break 2; }
$t41 = __loadI32($l9);
$l3 = $t41;
__storeI64($l17 + 232, 0);
__storeI64($l17 + 224, $l22);
__storeI32($l17 + 220, 0);
__storeI32($l17 + 216, $l3);
F1111::run(($l17 + 216) & 0xFFFFFFFF, $l22, $l22, 262227343);
$t42 = __loadI32($l17 + 216);
$l3 = $t42;
$t43 = __loadI64($l17 + 224);
$l21 = $t43;
$t44 = __loadI64($l17 + 232);
__storeI64($l9 + 16, $t44);
__storeI64($l9 + 8, $l21);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l3);
} while (false);
$l21 = __sub64($l22, $l23);
$l22 = (__ltu64($l22, $l21)) ? 0 : $l21;
$l3 = ((((__mul32((($l23 & 0xFFFFFFFF)), 352)) + $l3) & 0xFFFFFFFF) + 336) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l22 === 0);
if ($t45) { break 2; }
__storeI32($l3, $l18);
$l22 = __add64($l22, -1);
$l3 = ($l3 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t46 = (($l25 & 1) === 0);
if ($t46) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 216) & 0xFFFFFFFF, $l24, 240);
F1127::run($l9, $l24);
F64::run(($l17 + 288) & 0xFFFFFFFF);
} while (false);
F824::run(($l17 + 160) & 0xFFFFFFFF, $l0, $l2);
$t47 = __loadI64($l17 + 160);
$l22 = $t47;
$t48 = (($l22 & 255) === 1);
if ($t48) { break 2; }
break 9;
} while (false);
F825::run(($l17 + 200) & 0xFFFFFFFF, $l0, $l2);
$t49 = __loadI64($l17 + 200);
$l22 = $t49;
$t50 = (($l22 & 255) !== 1);
if ($t50) { break 8; }
F1128::run($l0, $l2);
} while (false);
$l23 = __shru64($l22, 32);
$l19 = ($l23 & 0xFFFFFFFF);
$l20 = 0;
do {
$t51 = __loadI64($l0 + 1424);
$l27 = $l2;
$t52 = !__ltu64($l27, $t51);
if ($t52) { break 1; }
$t53 = __loadI32($l0 + 1416);
$t54 = __loadI32((($t53 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t54;
} while (false);
__fill($__bloodpdfEngineM, ($l17 + 3960) & 0xFFFFFFFF, 0, 152);
__storeI64($l17 + 3720, 0);
__storeI64($l17 + 3712, 0);
__storeI64($l17 + 3704, 0);
__storeI64($l17 + 3696, 0);
$t55 = F1129::run($l0, $l19, $l2, $l4);
$t56 = $t55 & 1;
if ($t56) { break 7; }
$t57 = __loadI64($l0 + 264);
$t58 = !__ltu64($l23, $t57);
if ($t58) { break 4; }
$t59 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, ($t59 + (__mul32($l19, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l17 + 464) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l17 + 4136) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, 3128);
do {
do {
$t60 = __loadI328U($l17 + 7222);
$t61 = ($t60 !== 1);
if ($t61) { break 1; }
$t62 = __loadI328U($l17 + 7171);
$l25 = $t62;
$t63 = ($l25 !== 20);
if ($t63) { break 2; }
} while (false);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
break 8;
} while (false);
$l28 = ($l17 + 264) & 0xFFFFFFFF;
$l29 = ($l17 + 232) & 0xFFFFFFFF;
$l22 = -1;
$t64 = F1130::run(($l17 + 4136) & 0xFFFFFFFF);
$l24 = $t64;
$t65 = F1131::run(($l17 + 4136) & 0xFFFFFFFF);
$l30 = $t65;
$t66 = __loadI64($l17 + 6288);
$l21 = $t66;
$t67 = __loadI32($l17 + 6280);
$l26 = $t67;
$l3 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = __add64($l22, 1);
$t68 = ($l21 === $l22);
if ($t68) { break 2; }
$t69 = __loadI328U($l3);
$l18 = $t69;
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$t70 = ($l18 !== 15);
if ($t70) { continue 1; }
break;
}
$t71 = F1132::run($l25);
$t72 = (($t71 & 1) === 0);
if ($t72) { break 1; }
__storeI328($l17 + 464, 1);
F1133::run($l0, $l1, $l9, ($l17 + 4136) & 0xFFFFFFFF, $l19, $l20, $l2, $l6, $l4, ($l17 + 464) & 0xFFFFFFFF);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
break 8;
} while (false);
F1124::run(($l17 + 136) & 0xFFFFFFFF, $l0, ($l17 + 4136) & 0xFFFFFFFF, (($l21 === 0)) ? 1298624 : $l26, $l21, $l2);
$t73 = __loadI64($l17 + 152);
$l22 = $t73;
__storeI64($l17 + 4128, $l22);
$t74 = __loadI64($l17 + 144);
$l21 = $t74;
__storeI64($l17 + 4120, $l21);
$t75 = __loadI64($l17 + 136);
__storeI64($l17 + 4112, $t75);
do {
$t76 = __loadI328U($l17 + 7223);
$l3 = $t76;
$t77 = $l3;
if ($t77) { break 1; }
$l31 = (__shru64($l22, 56)) & 31;
break 7;
} while (false);
$l31 = (__shru64($l22, 56)) & 31;
$t78 = ($l24 ^ 4294967295) & ((int)((((($l22 < -6917529027641081856)) ? $l31 : $l21) === 0)));
if ($t78) { break 6; }
do {
do {
$t79 = __loadI32($l9);
$t80 = __loadI64($l9 + 8);
$l22 = $t80;
$t81 = F1100::run((($l22 === 0)) ? 1298624 : $t79, $l22);
$t82 = $t81 & 1;
if ($t82) { break 1; }
F1134::run(($l17 + 3960) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7);
do {
$t83 = __loadI64($l17 + 4128);
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, ($l17 + 3960) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l17 + 3960) & 0xFFFFFFFF, 0, 104);
$t85 = __loadI64($l0 + 264);
$t86 = __ltu64($l20, $t85);
if ($t86) { break 2; }
F48::run(197957450, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = __loadI64($l0 + 264);
$t88 = !__ltu64($l20, $t87);
if ($t88) { break 6; }
$t89 = __loadI32($l0 + 256);
$l0 = ($t89 + (__mul32($l20, 3128))) & 0xFFFFFFFF;
$t90 = __loadI32($l0 + 1952);
$t91 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t92 = __loadI3216U($l0 + 3012);
$t93 = __loadI328U($l0 + 3049);
$t94 = F1102::run($l1, $t90, $t91, $t92, $t93, 100.0);
$l18 = $t94;
$t95 = __loadI328U($l17 + 7224);
$l1 = $t95;
F807::run(($l17 + 4136) & 0xFFFFFFFF);
$t96 = __loadI64($l4 + 16);
__storeI64($l29 + 16, $t96);
$t97 = __loadI64($l4 + 8);
__storeI64($l29 + 8, $t97);
$t98 = __loadI64($l4);
__storeI64($l29, $t98);
do {
do {
$t99 = __loadI64($l17 + 248);
$l22 = $t99;
$t100 = ($l22 > 0);
if ($t100) { break 1; }
$t101 = ($l22 !== -5764607523034234880);
if ($t101) { break 2; }
} while (false);
F73::run($l29);
} while (false);
$t102 = __loadI64($l17 + 4128);
__storeI64($l28 + 16, $t102);
$t103 = __loadI64($l17 + 4120);
__storeI64($l28 + 8, $t103);
$t104 = __loadI64($l17 + 4112);
__storeI64($l28, $t104);
__storeI32($l17 + 256, $l19);
__storeI328($l17 + 229, $l1);
__storeI328($l17 + 228, $l3);
__storeI32($l17 + 224, $l2);
__storeI328($l17 + 216, 9);
F1135::run(($l17 + 464) & 0xFFFFFFFF, $l0);
F1120::run($l9, ($l17 + 216) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, $l4);
break 8;
} while (false);
$t105 = __loadI328U($l17 + 7224);
$t106 = __loadI32($l0 + 256);
$t107 = __loadI328U((((($t106 + (__mul32($l20, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t108 = __loadF64($l8);
F910::run($l0, ($l17 + 464) & 0xFFFFFFFF, ((($l17 + 3960) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF, $l3, $t105, $l5, $l6, -1.0, $t107, $t108, $l11, $l10);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
break 7;
} while (false);
F48::run(131113671, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(131113671, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(131113671, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = (($l22 < -6917529027641081856)) ? $l31 : $l21;
do {
do {
$t109 = F1132::run($l25);
$t110 = (($t109 & 1) === 0);
if ($t110) { break 1; }
$t111 = ($l22 === 0);
if ($t111) { break 2; }
$t112 = ($l25 > 7);
if ($t112) { break 2; }
$t113 = ((((1 << ($l25 & 31)) & 0xFFFFFFFF) & 168) === 0);
if ($t113) { break 2; }
F807::run(($l17 + 4136) & 0xFFFFFFFF);
F1136::run(($l17 + 464) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7, 1, 0);
do {
$t114 = __loadI64($l17 + 4128);
$t115 = ($t114 < 1);
if ($t115) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
F1137::run($l0, $l1, $l9, ($l17 + 464) & 0xFFFFFFFF, $l19, $l20, $l4);
break 3;
} while (false);
do {
$t116 = ($l22 === 0);
if ($t116) { break 1; }
$t117 = F1138::run($l25);
$t118 = (($t117 & 1) === 0);
if ($t118) { break 1; }
do {
$t119 = F1130::run(($l17 + 4136) & 0xFFFFFFFF);
$t120 = $t119 & 1;
if ($t120) { break 1; }
$t121 = F134::run(($l17 + 4136) & 0xFFFFFFFF, 1000.0);
$t122 = $t121 & 1;
if ($t122) { break 1; }
$t123 = __loadI328U($l17 + 5600);
$t124 = $t123 & 255;
if ($t124) { break 1; }
$t125 = __loadI328U($l17 + 5624);
$t126 = $t125 & 255;
if ($t126) { break 1; }
do {
$t127 = __loadI328U($l17 + 5744);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = F255::run(($l17 + 5728) & 0xFFFFFFFF, 1000.0);
$t130 = ($t129 != (0.0));
if ($t130) { break 2; }
} while (false);
$t131 = __loadI328U($l17 + 5792);
$t132 = ($t131 === 0);
if ($t132) { break 2; }
$t133 = F255::run(($l17 + 5776) & 0xFFFFFFFF, 1000.0);
$t134 = ($t133 == (0.0));
if ($t134) { break 2; }
} while (false);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
$t135 = __loadI32($l11);
$t136 = __loadI64($l11 + 8);
$l22 = $t136;
F1139::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1298624 : $t135, $l22, $l10, $l14, $l13, $l15);
F1136::run(($l17 + 3752) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7, 0, 1);
do {
$t137 = __loadI64($l17 + 4128);
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$t139 = __loadI32($l17 + 3840);
F111::run(($l17 + 464) & 0xFFFFFFFF, $t139, ($l0 + 2000) & 0xFFFFFFFF);
do {
$t140 = __loadI64($l0 + 264);
$t141 = !__ltu64($l20, $t140);
if ($t141) { break 1; }
do {
do {
$t142 = __loadI32($l0 + 256);
$t143 = __loadI328U((((($t142 + (__mul32($l20, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$t145 = __loadF64($l17 + 472);
$t146 = __loadF64($l17 + 3768);
$l6 = (($l5 + $l6) - $t145) - $t146;
break 2;
} while (false);
$t147 = __loadF64($l17 + 488);
$l6 = $l5 + $t147;
} while (false);
$t148 = __loadF64($l17 + 464);
F1140::run(($l17 + 120) & 0xFFFFFFFF, $t148);
$t149 = __loadF64($l17 + 128);
$l5 = $t149;
$t150 = __loadF64($l17 + 120);
$l7 = $t150;
$t151 = __loadF64($l17 + 480);
F1140::run(($l17 + 104) & 0xFFFFFFFF, $t151);
$t152 = __loadF64($l17 + 112);
$l32 = $t152;
$t153 = __loadF64($l17 + 104);
$l33 = $t153;
do {
do {
$t154 = __loadI328U($l14);
$t155 = ($t154 !== 1);
if ($t155) { break 1; }
$t156 = __loadF64($l13);
$t157 = __loadF64($l13 + 8);
F1141::run(($l17 + 72) & 0xFFFFFFFF, $t156, $t157, $l7, $l5);
$t158 = __loadF64($l17 + 72);
$t159 = __loadF64($l17 + 80);
$l5 = $t158 + $t159;
break 2;
} while (false);
do {
do {
$t160 = $l16 & 1;
if ($t160) { break 1; }
$t161 = __loadI328U($l15);
$t162 = (($t161 & 1) === 0);
if ($t162) { break 2; }
} while (false);
$l5 = $l7 + $l5;
break 2;
} while (false);
$t163 = __loadF64($l12);
$t164 = __loadF64($l12 + 8);
F1141::run(($l17 + 88) & 0xFFFFFFFF, $t163, $t164, $l7, $l5);
$t165 = __loadF64($l17 + 88);
$l5 = $t165;
$t166 = __loadF64($l17 + 96);
__storeF64($l12 + 8, $t166);
__storeF64($l12, $l5);
$l5 = 0.0;
} while (false);
$t167 = __loadF64($l17 + 3752);
$t168 = __loadF64($l8);
$t169 = $l6 - $t167;
$l6 = $l5 + $t168;
$t170 = __loadF64($l17 + 3760);
F113::run($l0, ($l17 + 3752) & 0xFFFFFFFF, $t169, $l6 - $t170);
__storeF64($l13 + 8, $l32);
__storeF64($l13, $l33);
__storeI328($l14, 1);
__storeI328($l15, 1);
$t171 = __loadF64($l17 + 3776);
__storeF64($l8, $l6 + $t171);
F114::run($l10, ($l17 + 3752) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(197957450, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t172 = __loadI64($l17 + 4128);
$l22 = $t172;
$t173 = __loadI64($l17 + 4120);
$t174 = (((($l22 < -6917529027641081856)) ? ((__shru64($l22, 56)) & 31) : $t173) === 0);
if ($t174) { break 1; }
$t175 = __loadI32($l11);
$t176 = __loadI64($l11 + 8);
$l22 = $t176;
$l3 = (($l22 === 0)) ? 1298624 : $t175;
F1139::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, $l3, $l22, $l10, $l14, $l13, $l15);
do {
$t177 = __loadI328U($l14);
$t178 = ($t177 === 0);
if ($t178) { break 1; }
__storeI328($l14, 0);
$t179 = __loadF64($l13);
$l7 = $t179;
__storeI64($l13, 0);
$t180 = __loadF64($l13 + 8);
$l32 = $t180;
__storeI64($l13 + 8, 0);
$t181 = __loadF64($l8);
__storeF64($l8, ($l7 + $l32) + $t181);
} while (false);
__storeI64($l17 + 3744, 0);
__storeI64($l17 + 3736, 0);
__storeI64($l17 + 3728, 0);
$t182 = __loadI64($l0 + 264);
$t183 = !__ltu64($l23, $t182);
if ($t183) { break 2; }
$t184 = __loadI64($l0 + 1624);
$t185 = !__ltu64($l27, $t184);
if ($t185) { break 3; }
$t186 = __loadI32($l0 + 256);
$t187 = __loadI32($l0 + 1616);
$t188 = __loadI32((((($t187 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1142::run(($l17 + 3728) & 0xFFFFFFFF, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t186 + (__mul32($l19, 3128))) & 0xFFFFFFFF, $l19, $t188, $l4);
do {
$t189 = __loadI64($l17 + 4128);
$t190 = ($t189 < 1);
if ($t190) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$t191 = __loadF64($l8);
$l7 = $t191;
F1143::run(($l17 + 3696) & 0xFFFFFFFF, $l0, $l1, ($l17 + 3728) & 0xFFFFFFFF, $l5, $l7, $l6, $l19, $l3, $l22);
$t192 = __loadF64($l17 + 3720);
$l6 = $t192;
$t193 = __loadI64($l17 + 3712);
$l21 = $t193;
$t194 = __loadI64($l17 + 3704);
$l23 = $t194;
$l22 = $l23;
$t195 = __loadI32($l17 + 3696);
$l3 = $t195;
$l0 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t196 = ($l22 === 0);
if ($t196) { break 6; }
__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, $l0, 104);
F114::run($l10, ($l17 + 464) & 0xFFFFFFFF);
$l22 = __add64($l22, -1);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t197 = ($l22 < 1);
if ($t197) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$t198 = (($l24 & 1) === 0);
if ($t198) { break 6; }
$t199 = __loadI32($l11);
$t200 = __loadI64($l11 + 8);
$l22 = $t200;
F1139::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1298624 : $t199, $l22, $l10, $l14, $l13, $l15);
F1144::run(($l17 + 3592) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 1);
$t201 = __loadI32($l17 + 3680);
F111::run(($l17 + 464) & 0xFFFFFFFF, $t201, ($l0 + 2000) & 0xFFFFFFFF);
$t202 = __loadI64($l0 + 264);
$t203 = !__ltu64($l20, $t202);
if ($t203) { break 3; }
do {
do {
$t204 = __loadI32($l0 + 256);
$t205 = __loadI328U((((($t204 + (__mul32($l20, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadF64($l17 + 472);
$t208 = __loadF64($l17 + 3608);
$l6 = (($l5 + $l6) - $t207) - $t208;
break 2;
} while (false);
$t209 = __loadF64($l17 + 488);
$l6 = $l5 + $t209;
} while (false);
$t210 = __loadF64($l17 + 464);
F1140::run(($l17 + 56) & 0xFFFFFFFF, $t210);
$t211 = __loadF64($l17 + 64);
$l5 = $t211;
$t212 = __loadF64($l17 + 56);
$l7 = $t212;
$t213 = __loadF64($l17 + 480);
F1140::run(($l17 + 40) & 0xFFFFFFFF, $t213);
$t214 = __loadF64($l17 + 48);
$l32 = $t214;
$t215 = __loadF64($l17 + 40);
$l33 = $t215;
do {
do {
$t216 = __loadI328U($l14);
$t217 = ($t216 !== 1);
if ($t217) { break 1; }
$t218 = __loadF64($l13);
$t219 = __loadF64($l13 + 8);
F1141::run(($l17 + 8) & 0xFFFFFFFF, $t218, $t219, $l7, $l5);
$t220 = __loadF64($l17 + 8);
$t221 = __loadF64($l17 + 16);
$l5 = $t220 + $t221;
break 2;
} while (false);
do {
do {
$t222 = $l16 & 1;
if ($t222) { break 1; }
$t223 = __loadI328U($l15);
$t224 = (($t223 & 1) === 0);
if ($t224) { break 2; }
} while (false);
$l5 = $l7 + $l5;
break 2;
} while (false);
$t225 = __loadF64($l12);
$t226 = __loadF64($l12 + 8);
F1141::run(($l17 + 24) & 0xFFFFFFFF, $t225, $t226, $l7, $l5);
$t227 = __loadF64($l17 + 24);
$l5 = $t227;
$t228 = __loadF64($l17 + 32);
__storeF64($l12 + 8, $t228);
__storeF64($l12, $l5);
$l5 = 0.0;
} while (false);
$t229 = __loadF64($l17 + 3592);
$t230 = __loadF64($l8);
$t231 = $l6 - $t229;
$l6 = $l5 + $t230;
$t232 = __loadF64($l17 + 3600);
F113::run($l0, ($l17 + 3592) & 0xFFFFFFFF, $t231, $l6 - $t232);
__storeF64($l13 + 8, $l32);
__storeF64($l13, $l33);
__storeI328($l14, 1);
__storeI328($l15, 1);
$t233 = __loadF64($l17 + 3616);
__storeF64($l8, $l6 + $t233);
F114::run($l10, ($l17 + 3592) & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(197957450, 523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 597);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t234 = __loadI64(0 + 1298392);
$l22 = $t234;
$l27 = $l22 & 4294967295;
__storeI64(0 + 1298392, ((($l27 === 4294967295)) ? 4294967295 : (__add64($l27, 1))) | ($l22 & -4294967296));
F154::run($l3, ($l3) ? ((($l21 === 0)) ? $l23 : 0) : $l23, $l21);
__storeF64($l8, $l7 + $l6);
__storeI6432(0 + 1298392, $l22);
__storeI328($l15, 1);
break 2;
} while (false);
F807::run(($l17 + 4136) & 0xFFFFFFFF);
do {
do {
$t235 = __loadI64($l17 + 4128);
$l22 = $t235;
$t236 = __loadI64($l17 + 4120);
$l21 = (($l22 < -6917529027641081856)) ? ((__shru64($l22, 56)) & 31) : $t236;
$t237 = $l30 & ((int)(($l21 !== 0)));
if ($t237) { break 1; }
$t238 = (((int)(($l21 === 0))) === 0);
if ($t238) { break 2; }
do {
$t239 = ($l22 < 1);
if ($t239) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$t240 = (($l24 & 1) === 0);
if ($t240) { break 3; }
F1144::run(($l17 + 3856) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 0);
$t241 = __loadI32($l17 + 3944);
F111::run(($l17 + 464) & 0xFFFFFFFF, $t241, ($l0 + 2000) & 0xFFFFFFFF);
$t242 = __loadI64($l0 + 264);
$t243 = !__ltu64($l23, $t242);
if ($t243) { break 8; }
$t244 = __loadF64($l17 + 480);
$l6 = $t244;
$t245 = __loadF64($l17 + 464);
$l5 = $t245;
$t246 = __loadF64($l17 + 3880);
$l7 = $t246;
$t247 = __loadF64($l17 + 472);
$l32 = $t247;
$t248 = __loadF64($l17 + 488);
$l33 = $t248;
$t249 = __loadF64($l17 + 3872);
$l34 = $t249;
$t250 = __loadI32($l0 + 256);
$l0 = ($t250 + (__mul32($l19, 3128))) & 0xFFFFFFFF;
$t251 = __loadI32($l0 + 1952);
$t252 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t253 = __loadI3216U($l0 + 3012);
$t254 = __loadI328U($l0 + 3049);
$t255 = F1102::run($l1, $t251, $t252, $t253, $t254, 100.0);
$l3 = $t255;
$t256 = F1145::run(($l17 + 3856) & 0xFFFFFFFF);
$l2 = $t256;
$l6 = $l6 + ($l7 + $l5);
__storeF64($l17 + 232, $l6);
__storeI328($l17 + 216, 8);
__storeI32($l17 + 224, $l2);
F1135::run(($l17 + 464) & 0xFFFFFFFF, $l0);
F1120::run($l9, ($l17 + 216) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, $l3, $l32 + ($l34 + $l33), $l6, 0.0, $l6, $l4);
break 3;
} while (false);
F1125::run(($l17 + 464) & 0xFFFFFFFF, $l0, $l1, $l9, $l19, $l20, $l6, $l4);
$t257 = __loadI64($l0 + 264);
$t258 = !__ltu64($l23, $t257);
if ($t258) { break 3; }
$t259 = __loadI64($l0 + 1624);
$t260 = !__ltu64($l27, $t259);
if ($t260) { break 4; }
$t261 = __loadI32($l0 + 256);
$t262 = __loadI32($l0 + 1616);
$t263 = __loadI32((((($t262 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1146::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t261 + (__mul32($l19, 3128))) & 0xFFFFFFFF, $l19, $t263, $l4, 0);
do {
$t264 = __loadI64($l17 + 4128);
$t265 = ($t264 < 1);
if ($t265) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
F1127::run($l9, ($l17 + 464) & 0xFFFFFFFF);
F64::run(($l17 + 536) & 0xFFFFFFFF);
break 2;
} while (false);
$t266 = __loadI64($l0 + 264);
$t267 = !__ltu64($l23, $t266);
if ($t267) { break 4; }
$t268 = __loadI64($l0 + 1624);
$t269 = !__ltu64($l27, $t268);
if ($t269) { break 5; }
$t270 = __loadI32($l0 + 256);
$t271 = __loadI32($l0 + 1616);
$t272 = __loadI32((((($t271 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1146::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t270 + (__mul32($l19, 3128))) & 0xFFFFFFFF, $l19, $t272, $l4, $l30);
$t273 = __loadI64($l17 + 4128);
$t274 = ($t273 < 1);
if ($t274) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l17 + 7264) & 0xFFFFFFFF;
return;
} while (false);
F48::run(197957450, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 312);
throw new \RuntimeException('wasm trap: unreachable');
}
}
