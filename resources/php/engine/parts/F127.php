<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F127 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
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
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0;
$l62 = 0;
$l14 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
__storeI64($l14 + 432, 0);
__storeI64($l14 + 440, 0);
__storeI64($l14 + 448, 0);
$t0 = __loadI32($l1 + 232);
$l15 = $t0;
$t1 = __loadI64($l1 + 224);
$l16 = $t1;
do {
do {
$t2 = ($l2 <= 13);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 32);
$l17 = $t3;
$l18 = ($l2 + 4294967282) & 0xFFFFFFFF;
$l19 = $l18;
$t4 = !__ltu64($l19, $l17);
if ($t4) { break 1; }
$l20 = $l4;
do {
$t5 = ($l4 <= (0.0));
if ($t5) { break 1; }
$l20 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l21 = 0;
$t6 = __loadI32($l0 + 24);
$l22 = $t6;
$l23 = ($l22 + (__mul32($l18, 1624))) & 0xFFFFFFFF;
$t7 = __loadI3216U((($l23 + 768) & 0xFFFFFFFF));
$t8 = F861::run($l4, $t7);
$l24 = $t8;
do {
$l25 = ((int)(($l8 == (0.0)))) & ((int)((($l11 & 255) !== 1)));
$t9 = ($l25 !== 1);
if ($t9) { break 1; }
$t10 = __loadI64((($l23 + 264) & 0xFFFFFFFF));
$l21 = (int)(($t10 !== 0));
} while (false);
$t11 = __loadI328U($l23 + 784);
$l26 = $t11;
$t12 = __loadI64($l3 + 16);
$l27 = $t12;
$t13 = __loadI64($l3 + 8);
$l28 = (($l27 < -6917529027641081856)) ? ((__shru64($l27, 56)) & 31) : $t13;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t14 = F1275::run($l23, $l12);
$l29 = $t14;
$t15 = (((((int)(($l9 == (0.0)))) & ($l29 ^ 4294967295)) & $l25) !== 1);
if ($t15) { break 1; }
$t16 = ($l28 === 0);
if ($t16) { break 1; }
$l30 = __shru64($l16, 13);
$t17 = __loadI64($l1 + 32);
$l31 = $t17;
$t18 = !__ltu64($l30, $l31);
if ($t18) { break 1; }
$t19 = __ltu64(8192, (__add64(($l16 & 8191), $l28)));
if ($t19) { break 1; }
$t20 = __loadI32($l3);
$l32 = (($l27 < -6917529027641081856)) ? $l3 : $t20;
$l33 = ($l32 + 4294967295) & 0xFFFFFFFF;
$l34 = ($l23 + 1384) & 0xFFFFFFFF;
$l35 = ($l23 + 1376) & 0xFFFFFFFF;
$l36 = ($l23 + 1432) & 0xFFFFFFFF;
$l37 = ($l23 + 1424) & 0xFFFFFFFF;
$l38 = $l28;
$l39 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = ($l38 !== 0);
if ($t21) { break 1; }
$t22 = __loadI64($l1 + 40);
$l39 = $t22;
$t23 = __loadI32($l1 + 24);
$l40 = $t23;
$l41 = 0.0;
$l33 = ($l23 + 1384) & 0xFFFFFFFF;
$l25 = ($l23 + 1376) & 0xFFFFFFFF;
$l22 = __mul32((($l30 & 0xFFFFFFFF)), 24);
$l38 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l38 === 0);
if ($t24) { break 4; }
$t25 = !__ltu64($l30, $l31);
if ($t25) { break 9; }
$t26 = __loadI64($l33);
$t27 = __loadI328U($l32);
$l0 = $t27;
$l19 = $l0;
$t28 = !__ltu64($l19, $t26);
if ($t28) { break 8; }
$t29 = __loadI32($l25);
$l11 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$t30 = __loadI3216U((($t29 + $l11) & 0xFFFFFFFF));
$l0 = $t30;
do {
$t31 = ($l39 !== 0);
if ($t31) { break 1; }
__storeI64($l14 + 472, 0);
__storeI64($l14 + 464, $l31);
__storeI32($l14 + 460, 0);
__storeI32($l14 + 456, $l40);
F1286::run(($l14 + 456) & 0xFFFFFFFF, $l31, $l31, 4178815051);
$t32 = __loadI32($l14 + 456);
$l40 = $t32;
$t33 = __loadI64($l14 + 464);
$l31 = $t33;
$t34 = __loadI64($l14 + 472);
$l39 = $t34;
__storeI64($l1 + 40, $l39);
__storeI64($l1 + 32, $l31);
__storeI32($l1 + 28, 0);
__storeI32($l1 + 24, $l40);
} while (false);
F1287::run(($l40 + $l22) & 0xFFFFFFFF, $l0);
$t35 = __loadI64($l23 + 384);
$t36 = !__ltu64($l19, $t35);
if ($t36) { break 7; }
$l38 = __add64($l38, -1);
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$t37 = __loadI32($l23 + 376);
$t38 = __loadI3216U((($t37 + $l11) & 0xFFFFFFFF));
$t39 = F1280::run($l23, $t38);
$l41 = $l41 + ($l8 + ($l24 * ((float)($t39 & 65535))));
continue 1;
}
} while (false);
$l42 = ($l33 + 1) & 0xFFFFFFFF;
$t40 = __loadI328U($l42);
$l40 = $t40;
$t41 = (((($l40 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t41) { break 3; }
$t42 = __loadI64($l34);
$t43 = !__ltu64($l40, $t42);
if ($t43) { break 10; }
$t44 = __loadI32($l35);
$t45 = __loadI3216U((($t44 + (($l40 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t46 = ($t45 === 0);
if ($t46) { break 3; }
do {
$l43 = __add64($l39, 1);
$t47 = (($l21 & ((int)(__ltu64($l43, $l28)))) !== 1);
if ($t47) { break 1; }
$t48 = F1284::run($l23, $l40);
$t49 = $t48 & 1;
if ($t49) { break 4; }
} while (false);
do {
$t50 = ($l39 === 0);
if ($t50) { break 1; }
$t51 = (($l26 & 1) === 0);
if ($t51) { break 1; }
$t52 = __loadI328U($l33);
$l33 = ($t52 + 4294967264) & 0xFFFFFFFF;
$t53 = (($l33 & 255) !== $l33);
if ($t53) { break 10; }
$l39 = __add64((__mul64(($l33 & 255), 95)), (((($l40 + 4294967264) & 0xFFFFFFFF)) & 255));
$t54 = __loadI64($l36);
$t55 = !__ltu64($l39, $t54);
if ($t55) { break 9; }
$t56 = __loadI32($l37);
$t57 = __loadI3216U((($t56 + (((($l39 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t58 = $t57;
if ($t58) { break 4; }
} while (false);
$l38 = __add64($l38, -1);
$l33 = $l42;
$l39 = $l43;
continue 1;
}
} while (false);
$t59 = __loadI64($l1 + 224);
$l38 = $t59;
$l19 = __add64($l38, $l28);
$t60 = __ltu64($l19, $l38);
if ($t60) { break 2; }
__storeI64($l1 + 224, $l19);
$l40 = 0;
$l11 = 0;
break 14;
} while (false);
$t61 = F1288::run($l3);
$t62 = (($t61 & 1) === 0);
if ($t62) { break 8; }
F1289::run(($l14 + 408) & 0xFFFFFFFF, $l23, $l3, $l25, $l29);
$l4 = 0.0;
$t63 = __loadI64($l14 + 416);
$l28 = $t63;
$l44 = 0.0;
do {
$t64 = (((int)(($l20 > (0.0)))) === 0);
if ($t64) { break 1; }
$l44 = __fdiv(($l9 * (1000.0)), $l20);
$l4 = __fdiv(($l8 * (1000.0)), $l20);
} while (false);
$l23 = 0;
$l38 = 0;
do {
$l11 = (int)(($l28 === 0));
$t65 = $l11;
if ($t65) { break 1; }
F78::run(($l14 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l28, 0, 4178815051);
$t66 = __loadI32($l14 + 24);
$l23 = $t66;
$t67 = __loadI64($l14 + 40);
$l38 = $t67;
} while (false);
__storeI64($l14 + 400, $l38);
__storeI64($l14 + 392, 0);
__storeI32($l14 + 388, 0);
__storeI32($l14 + 384, $l23);
__storeI64($l14 + 352, 0);
__storeI64($l14 + 360, 0);
__storeI64($l14 + 368, 0);
__storeI64($l14 + 328, 0);
__storeI64($l14 + 336, 0);
__storeI64($l14 + 344, 0);
$t68 = __loadI32($l14 + 408);
$l42 = $t68;
$l45 = ($l11) ? 1298624 : $l42;
$l46 = ($l42 + 4294967268) & 0xFFFFFFFF;
$l21 = ($l42 + 28) & 0xFFFFFFFF;
$l34 = ($l42 + 50) & 0xFFFFFFFF;
$l47 = -(__f32($l4));
$l25 = __mul32($l18, 1624);
$l22 = 0;
$l38 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l12 = 0;
$l53 = 0;
$l36 = 0;
$l37 = 0;
$l54 = 0.0;
$l41 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = $l12 & $l26;
$l29 = 0;
$l55 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l39 = (__ltu64($l28, $l38)) ? $l38 : $l28;
$l23 = __mul32((($l38 & 0xFFFFFFFF)), 28);
$l40 = ($l21 + $l23) & 0xFFFFFFFF;
$l11 = ($l34 + $l23) & 0xFFFFFFFF;
$l23 = ($l42 + $l23) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l39 === $l38);
if ($t69) { break 2; }
$l38 = __add64($l38, 1);
$t70 = __loadI328U((($l23 + 22) & 0xFFFFFFFF));
$t71 = ($t70 === 0);
if ($t71) { break 3; }
do {
$l32 = ($l23 + 20) & 0xFFFFFFFF;
$t72 = __loadI3216U($l32);
$t73 = $t72;
if ($t73) { break 1; }
$t74 = __loadI32($l23);
F1290::run($l0, $t74);
} while (false);
do {
$t75 = __loadI32($l23);
$l33 = $t75;
$t76 = ($l33 === 0);
if ($t76) { break 1; }
$t77 = ($l33 === 57344);
if ($t77) { break 1; }
$t78 = __loadI64($l0 + 32);
$t79 = !__ltu64($l19, $t78);
if ($t79) { break 14; }
$t80 = __loadI32($l0 + 24);
$t81 = F123::run(($t80 + $l25) & 0xFFFFFFFF, 65535, $l33, 65535);
F1090::run($l1, $t81);
$t82 = F74::run(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051);
__storeF32($t82, $l47);
$t83 = ($l4 == (0.0));
if ($t83) { break 1; }
$l22 = 1;
} while (false);
do {
$t84 = __loadI3216U($l32);
$l32 = $t84;
$t85 = ($l32 === 65535);
if ($t85) { break 1; }
$t86 = __loadI64($l0 + 32);
$t87 = !__ltu64($l19, $t86);
if ($t87) { break 13; }
$t88 = __loadI32($l0 + 24);
$t89 = F123::run(($t88 + $l25) & 0xFFFFFFFF, $l32, 0, 65535);
$l32 = $t89;
$t90 = __loadF32((($l23 + 4) & 0xFFFFFFFF));
$l56 = $t90;
$t91 = F74::run(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051);
__storeF32($t91, __f32(($l20 * (__fdiv(($l54 + $l56), (1000.0))))));
$t92 = __loadF32((($l23 + 8) & 0xFFFFFFFF));
$l56 = $t92;
$t93 = F74::run(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051);
__storeF32($t93, __f32(($l20 * (__fdiv($l56, (1000.0))))));
$t94 = F74::run(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051);
__storeF32($t94, __f32((float)($l32 & 65535)));
} while (false);
$l40 = ($l40 + 28) & 0xFFFFFFFF;
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l23 = ($l23 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l14 + 383, $l22);
do {
$t95 = __loadI64($l14 + 424);
$t96 = ($t95 === 0);
if ($t96) { break 1; }
F85::run($l42);
} while (false);
$t97 = (($l12 & 1) === 0);
if ($t97) { break 20; }
$t98 = __loadI64($l0 + 32);
$t99 = !__ltu64($l19, $t98);
if ($t99) { break 7; }
$t100 = __loadI32($l0 + 24);
$t101 = __loadI32($l14 + 352);
$l23 = $t101;
$t102 = __loadI64($l14 + 360);
$l38 = $t102;
$t103 = F1291::run(($t100 + (__mul32($l18, 1624))) & 0xFFFFFFFF, $l1, ($l14 + 384) & 0xFFFFFFFF, $l52, $l51, $l50, $l49, $l48, $l55, (($l38 === 0)) ? 1298624 : $l23, $l38, $l29, 0.0, $l4, $l44, ($l14 + 383) & 0xFFFFFFFF);
$t104 = __loadI64($l14 + 368);
$t105 = (((int)(($t104 === 0))) === 0);
if ($t105) { break 21; }
break 22;
} while (false);
$l57 = 0.0;
do {
$t106 = (($l35 & 1) === 0);
if ($t106) { break 1; }
do {
$t107 = (__s32((__s8_32($l36 & 255))) > __s32(4294967295));
if ($t107) { break 1; }
$t108 = __loadI328S($l23 + 27);
$t109 = (__s32($t108) > __s32(4294967295));
if ($t109) { break 1; }
do {
$t110 = F1292::run($l53);
$t111 = $t110 & 1;
if ($t111) { break 1; }
$t112 = __loadI32($l23);
$t113 = F1292::run($t112);
$t114 = (($t113 & 1) === 0);
if ($t114) { break 2; }
} while (false);
$t115 = __loadI64($l0 + 32);
$t116 = !__ltu64($l19, $t115);
if ($t116) { break 10; }
$t117 = __loadI32($l0 + 24);
$t118 = __loadI3216U((($l23 + 20) & 0xFFFFFFFF));
$t119 = F1283::run(($t117 + $l25) & 0xFFFFFFFF, $t118, $l37);
$l57 = $t119;
break 2;
} while (false);
$t120 = __loadI64($l0 + 32);
$t121 = !__ltu64($l19, $t120);
if ($t121) { break 8; }
$t122 = __loadI32($l0 + 24);
$t123 = __loadI3216U((($l23 + 20) & 0xFFFFFFFF));
$t124 = F1283::run(($t122 + $l25) & 0xFFFFFFFF, $l37, $t123);
$l57 = $t124;
} while (false);
$l27 = (__ltu64($l38, $l28)) ? $l28 : $l38;
$l39 = $l38;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t125 = !__ltu64($l39, $l28);
if ($t125) { break 1; }
$t126 = __loadI328U($l11);
$t127 = ($t126 === 1);
if ($t127) { break 2; }
$l27 = $l39;
} while (false);
$t128 = __loadI64($l0 + 32);
$t129 = !__ltu64($l19, $t128);
if ($t129) { break 3; }
$t130 = __loadI328S($l23 + 27);
$l11 = $t130;
$t131 = __loadI32($l0 + 24);
$l35 = ($t131 + $l25) & 0xFFFFFFFF;
$l32 = ($l23 + 20) & 0xFFFFFFFF;
$t132 = __loadI3216U($l32);
$t133 = F279::run($l35, $t132);
$l33 = $t133 & 65535;
$l58 = (float)$l33;
do {
do {
do {
do {
$t134 = __loadI32($l23);
$l36 = $t134;
$t135 = ($l36 === 0);
if ($t135) { break 1; }
$t136 = ($l36 === 57344);
if ($t136) { break 1; }
__storeI328($l14 + 383, $l22);
$l59 = $l57;
$t137 = (($l12 & 1) === 0);
if ($t137) { break 4; }
$l59 = (float)__s32($l48);
$l33 = 0;
$t138 = (((((int)(($l57 == (0.0)))) | $l50) & 1) === 0);
if ($t138) { break 2; }
$l60 = $l57;
break 3;
} while (false);
$l54 = $l54 + $l57;
do {
$t139 = __loadI3216U($l32);
$l36 = $t139;
$t140 = ($l36 === 65535);
if ($t140) { break 1; }
$t141 = F123::run($l35, $l36, 0, 65535);
$l35 = $t141;
$t142 = F74::run(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051);
__storeF32($t142, __f32(($l20 * (__fdiv($l54, (1000.0))))));
$t143 = F74::run(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051);
__storeI32($t143, 0);
$t144 = F74::run(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051);
__storeF32($t144, __f32((float)($l35 & 65535)));
} while (false);
do {
do {
do {
do {
do {
$t145 = (__s32($l11) > __s32(4294967295));
if ($t145) { break 1; }
$l11 = ($l46 + (__mul32((($l27 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l39 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t146 = !__ltu64($l38, $l39);
if ($t146) { break 3; }
do {
$t147 = __loadI32($l11);
$l40 = $t147;
$t148 = ($l40 === 0);
if ($t148) { break 1; }
$t149 = ($l40 === 57344);
if ($t149) { break 1; }
$t150 = F74::run(($l14 + 328) & 0xFFFFFFFF, 4, 4178815051);
__storeI32($t150, $l40);
} while (false);
$l39 = __add64($l39, -1);
$l11 = ($l11 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l39 = $l38;
$t151 = (($l12 & 1) === 0);
if ($t151) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t152 = !__ltu64($l39, $l27);
if ($t152) { break 2; }
do {
$t153 = __loadI32($l40);
$l11 = $t153;
$t154 = ($l11 === 0);
if ($t154) { break 1; }
$t155 = ($l11 === 57344);
if ($t155) { break 1; }
$t156 = F74::run(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051);
__storeI32($t156, $l11);
} while (false);
$l39 = __add64($l39, 1);
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1293::run($l0, $l19, $l45, $l28, $l38, $l27, $l54, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
$t157 = (($l12 & 1) === 0);
if ($t157) { break 2; }
$t158 = __loadI328U((($l23 + 25) & 0xFFFFFFFF));
$l29 = $t158 | $l29;
$l55 = $l55 + ($l4 + ($l57 + $l58));
$t159 = __loadI64($l0 + 32);
$l38 = $t159;
break 3;
} while (false);
F1293::run($l0, $l19, $l45, $l28, $l38, $l27, $l54, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
} while (false);
$t160 = __loadI64($l0 + 32);
$l38 = $t160;
$t161 = ($l33 === 0);
if ($t161) { break 1; }
$t162 = !__ltu64($l19, $l38);
if ($t162) { break 10; }
$t163 = __loadI32($l0 + 24);
$t164 = F1222::run($l58);
$l59 = $t164;
$t165 = F123::run(($t163 + $l25) & 0xFFFFFFFF, 65535, 0, (($l59 != $l59)) ? 0 : (__sat_u32((__fmin((__fmax($l59, (0.0))), (65535.0))))));
F1090::run($l1, $t165);
$t166 = F74::run(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051);
__storeI32($t166, 0);
} while (false);
$t167 = !__ltu64($l19, $l38);
if ($t167) { break 10; }
$t168 = __loadI32($l0 + 24);
$t169 = __loadI3216U($l32);
$t170 = F1280::run(($t168 + $l25) & 0xFFFFFFFF, $t169);
$l41 = ($l41 + ($l20 * (__fdiv($l57, (1000.0))))) + ($l8 + ($l24 * ((float)($t170 & 65535))));
$l54 = $l54 + ($l4 + $l58);
$t171 = __loadI3216U($l32);
$l37 = $t171;
$t172 = __loadI32($l23);
$l53 = $t172;
$t173 = __loadI328U($l23 + 27);
$l36 = $t173;
$l38 = $l27;
$l35 = $l26;
continue 7;
} while (false);
$t174 = F1222::run(($l55 + $l59) + $l57);
$t175 = __loadI328U((($l23 + 23) & 0xFFFFFFFF));
$l33 = ((int)(((((__sat_s32($t174)) + 4294901762) & 0xFFFFFFFF) < 4294901763))) | $t175;
$l22 = $l33 & 1;
$l60 = ($l22) ? $l57 : (0.0);
$l55 = ($l22) ? $l55 : ($l55 + $l57);
$l33 = $l33 ^ 1;
} while (false);
$t176 = __loadI32($l14 + 352);
$t177 = __loadI64($l14 + 360);
$l39 = $t177;
$l22 = (int)(($l39 === 0));
$t178 = F1291::run($l35, $l1, ($l14 + 384) & 0xFFFFFFFF, $l52, $l51, $l50, $l49, $l48, $l55, ($l22) ? 1298624 : $t176, $l39, $l29, $l60, $l4, $l44, ($l14 + 383) & 0xFFFFFFFF);
$l60 = $t178;
$l55 = $l55 + $l59;
$l59 = $l60 - ($l55 - $l57);
$l55 = $l57 + ($l60 - $l55);
$l33 = $l33 & 1;
do {
$t179 = $l22;
if ($t179) { break 1; }
__storeI64($l14 + 360, 0);
} while (false);
$l59 = ($l33) ? $l59 : $l55;
$t180 = __loadI32($l23);
$l36 = $t180;
} while (false);
do {
do {
$t181 = __loadI3216U($l32);
$l52 = $t181;
$t182 = ($l52 === 0);
if ($t182) { break 1; }
$l51 = $l36;
break 2;
} while (false);
F1290::run($l0, $l36);
$t183 = __loadI3216U($l32);
$l52 = $t183;
$t184 = __loadI32($l23);
$l51 = $t184;
} while (false);
$l54 = $l54 + $l59;
$l33 = ($l23 + 23) & 0xFFFFFFFF;
$t185 = __loadI328U($l33);
$l50 = $t185;
$l39 = $l38;
do {
do {
do {
$t186 = (__s32($l11) >= __s32(0));
if ($t186) { break 1; }
$t187 = __loadI32($l14 + 328);
$l11 = $t187;
$t188 = __loadI64($l14 + 336);
$l17 = $t188;
$l39 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t189 = ($l39 === 0);
if ($t189) { break 2; }
$t190 = __loadI32($l11);
$l40 = $t190;
$t191 = F74::run(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051);
__storeI32($t191, $l40);
$l39 = __add64($l39, -1);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t192 = ($l17 === 0);
if ($t192) { break 1; }
__storeI64($l14 + 336, 0);
} while (false);
$l11 = ($l46 + (__mul32((($l27 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l39 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t193 = !__ltu64($l38, $l39);
if ($t193) { break 3; }
do {
$t194 = __loadI32($l11);
$l40 = $t194;
$t195 = ($l40 === 0);
if ($t195) { break 1; }
$t196 = ($l40 === 57344);
if ($t196) { break 1; }
$t197 = F74::run(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051);
__storeI32($t197, $l40);
} while (false);
$l39 = __add64($l39, -1);
$l11 = ($l11 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t198 = __ltu64($l39, $l27);
if ($t198) { break 1; }
$l49 = 0;
break 4;
} while (false);
do {
$t199 = __loadI32($l40);
$l11 = $t199;
$t200 = ($l11 === 0);
if ($t200) { break 1; }
$t201 = ($l11 === 57344);
if ($t201) { break 1; }
$t202 = F74::run(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051);
__storeI32($t202, $l11);
} while (false);
$l39 = __add64($l39, 1);
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l49 = ((int)(($l27 !== $l28))) | ($l50 ^ 1);
} while (false);
F1293::run($l0, $l19, $l45, $l28, $l38, $l27, $l54, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
$t203 = __loadI64($l0 + 32);
$t204 = !__ltu64($l19, $t203);
if ($t204) { break 8; }
$t205 = __loadI328U($l33);
$l54 = $l54 + (($l4 + $l58) + (($t205) ? $l44 : (0.0)));
$t206 = __loadI32($l0 + 24);
$t207 = __loadI3216U($l32);
$t208 = F1280::run(($t206 + $l25) & 0xFFFFFFFF, $t207);
$t209 = __loadI328U($l33);
$l41 = ($l41 + ($l20 * (__fdiv($l57, (1000.0))))) + (($l8 + ($l24 * ((float)($t208 & 65535)))) + (($t209) ? $l9 : (0.0)));
$t210 = __loadI3216U($l32);
$l37 = $t210;
$l48 = __sat_s32($l58);
$t211 = __loadI32($l23);
$l53 = $t211;
$t212 = __loadI328U($l23 + 27);
$l36 = $t212;
$l12 = 1;
$t213 = __loadI328U($l14 + 383);
$l22 = $t213;
$l38 = $l27;
continue 5;
} while (false);
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l39 = __add64($l39, 1);
continue 1;
}
} while (false);
break;
}
break;
}
F48::run(2089407525, 579);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 765);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 405);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 270);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l58 = 0.0;
$l40 = (int)(($l8 != (0.0)));
$l11 = (int)((($l11 & 255) === 1));
$l4 = ($l20 * (85.33333333333333)) + (1.0E-9);
$l30 = 0;
do {
$l32 = (int)(($l20 > (0.0)));
$t214 = ($l32 === 0);
if ($t214) { break 1; }
$l30 = __sat_s64((\floor((((__fdiv($l20, (0.75))) * (65536.0)) + (0.5)))));
} while (false);
$l11 = $l40 | $l11;
$l40 = ($l23 + 768) & 0xFFFFFFFF;
$l4 = \floor($l4);
do {
$t215 = (((int)(($l8 > (0.0)))) === 0);
if ($t215) { break 1; }
$l58 = ((\floor(((__fdiv($l8, (0.75))) * (65536.0)))) * (1.1444091796875E-5)) - $l8;
} while (false);
$t216 = __loadI3216U($l40);
$l36 = $t216;
$l35 = $l32 & $l11;
$l59 = $l4 * (0.01171875);
$t217 = __loadI32($l3);
$l32 = $t217;
do {
do {
do {
do {
$t218 = ($l20 <= (0.0));
if ($t218) { break 1; }
$t219 = __loadF64($l23 + 1096);
$t220 = __loadI328U($l23 + 1104);
$t221 = (((((int)(($t219 != $l20))) | ($l35 ^ $t220)) & 1) === 0);
if ($t221) { break 1; }
$l42 = ($l23 + 1048) & 0xFFFFFFFF;
F78::run(($l14 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, 95, 0, 2746584727);
__storeI64($l14 + 536, 0);
__storeI32($l14 + 532, 0);
$t222 = __loadI64($l14 + 168);
__storeI64($l14 + 544, $t222);
$t223 = __loadI64($l14 + 152);
__storeI6432($l14 + 528, $t223);
F78::run(($l14 + 128) & 0xFFFFFFFF, 0, 0, 0, 4, 95, 0, 2746584727);
__storeI64($l14 + 512, 0);
__storeI32($l14 + 508, 0);
$t224 = __loadI64($l14 + 144);
__storeI64($l14 + 520, $t224);
$t225 = __loadI64($l14 + 128);
__storeI6432($l14 + 504, $t225);
$l38 = 32;
$l11 = 64;
$l25 = ($l23 + 768) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t226 = ($l38 === 127);
if ($t226) { break 2; }
$t227 = __loadI64($l23 + 408);
$t228 = !__ltu64($l38, $t227);
if ($t228) { break 6; }
$t229 = __loadI32($l23 + 400);
$t230 = __loadI3216U((($t229 + $l11) & 0xFFFFFFFF));
$l40 = $t230;
$t231 = __loadI64($l23 + 384);
$l39 = $t231;
do {
do {
$t232 = ($l35 === 0);
if ($t232) { break 1; }
$t233 = !__ltu64($l38, $l39);
if ($t233) { break 7; }
$t234 = __loadI32($l23 + 376);
$t235 = __loadI3216U((($t234 + $l11) & 0xFFFFFFFF));
$t236 = F1279::run($l23, $t235, $l59);
$l4 = $t236;
break 2;
} while (false);
$t237 = !__ltu64($l38, $l39);
if ($t237) { break 5; }
$t238 = __loadI32($l23 + 376);
$t239 = __loadI3216U((($t238 + $l11) & 0xFFFFFFFF));
$t240 = F1280::run($l23, $t239);
$l33 = $t240;
$t241 = __loadI3216U($l25);
$l4 = (__fdiv($l20, ((float)$t241))) * ((float)($l33 & 65535));
} while (false);
$t242 = F74::run(($l14 + 528) & 0xFFFFFFFF, 8, 2746584727);
__storeF64($t242, $l4);
$t243 = F74::run(($l14 + 504) & 0xFFFFFFFF, 4, 2746584727);
__storeF32($t243, __f32(((__fdiv(($l4 * (1000.0)), $l20)) - ((float)$l40))));
$l38 = __add64($l38, 1);
$l11 = ($l11 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t244 = __loadI64($l14 + 544);
__storeI64($l14 + 472, $t244);
$t245 = __loadI64($l14 + 536);
__storeI64($l14 + 464, $t245);
$t246 = __loadI64($l14 + 528);
__storeI64($l14 + 456, $t246);
$t247 = __loadI64($l14 + 504);
__storeI64($l14 + 480, $t247);
$t248 = __loadI64($l14 + 512);
__storeI64($l14 + 488, $t248);
$t249 = __loadI64($l14 + 520);
__storeI64($l14 + 496, $t249);
F1294::run($l42);
__copy($__bloodpdfEngineM, $l42, ($l14 + 456) & 0xFFFFFFFF, 48);
__storeI328($l23 + 1104, $l35);
__storeF64($l23 + 1096, $l20);
} while (false);
$l11 = (int)(($l20 > (0.0)));
$l40 = (int)(($l27 < -6917529027641081856));
do {
$t250 = (((int)(($l20 > (0.0)))) === 0);
if ($t250) { break 1; }
$t251 = (($l26 & 1) === 0);
if ($t251) { break 1; }
$t252 = __loadI64((($l23 + 1432) & 0xFFFFFFFF));
$l11 = (int)(($t252 !== 0));
} while (false);
$l60 = (float)$l36;
$l31 = $l36;
$l32 = ($l40) ? $l3 : $l32;
$l42 = __mul32($l18, 1624);
$l33 = $l11 ^ 1;
$l48 = $l35 ^ 4294967295;
$l54 = 0.0;
$l43 = 0;
$l34 = 0;
$l25 = 0;
$l40 = 0;
$l39 = 0;
$l41 = 0.0;
$l11 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l22 + $l42) & 0xFFFFFFFF;
$l37 = $l25;
$l53 = $l40;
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
$l38 = $l39;
$t253 = !__ltu64($l38, $l28);
if ($t253) { break 1; }
$l22 = ($l32 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t254 = __loadI328U($l22);
$l23 = $t254;
$l27 = $l23;
$l25 = ($l23 + 4294967264) & 0xFFFFFFFF;
$l40 = $l25 & 255;
$t255 = $l33 | ((int)(($l40 > 94)));
if ($t255) { break 2; }
$t256 = ((int)(($l9 != (0.0)))) & ((int)(($l23 === 32)));
if ($t256) { break 3; }
$l50 = $l37 & 255;
$t257 = $l34 & ((int)(($l50 === 0)));
if ($t257) { break 3; }
do {
do {
$t258 = (($l29 & 1) === 0);
if ($t258) { break 1; }
$t259 = !__ltu64($l19, $l17);
if ($t259) { break 2; }
$t260 = F86::run($l18, $l23, $l12);
$t261 = $t260 & 1;
if ($t261) { break 5; }
} while (false);
do {
$t262 = !__ltu64($l19, $l17);
if ($t262) { break 1; }
do {
$t263 = __loadI64($l18 + 1384);
$t264 = !__ltu64($l27, $t263);
if ($t264) { break 1; }
$l61 = $l25 & 255;
$t265 = __loadI32($l18 + 1376);
$l52 = ($l23 << (1 & 31)) & 0xFFFFFFFF;
$t266 = __loadI3216U((($t265 + $l52) & 0xFFFFFFFF));
$l45 = $t266;
$l25 = 0;
do {
do {
do {
$t267 = ((($l34 & $l26) & 1) === 0);
if ($t267) { break 1; }
$l25 = ($l50 + 4294967264) & 0xFFFFFFFF;
$t268 = (($l25 & 255) !== $l25);
if ($t268) { break 3; }
$l39 = __add64((__mul64(($l25 & 255), 95)), $l61);
$t269 = __loadI64($l18 + 1432);
$t270 = !__ltu64($l39, $t269);
if ($t270) { break 2; }
$t271 = __loadI32($l18 + 1424);
$t272 = __loadI3216U((($t271 + (((($l39 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t272;
} while (false);
$t273 = (($l45 & 65535) === 0);
if ($t273) { break 8; }
$l50 = $l25 & 65535;
$t274 = ($l50 === 32768);
if ($t274) { break 8; }
do {
$t275 = ($l21 === 0);
if ($t275) { break 1; }
$t276 = F1284::run($l18, $l23);
$t277 = $t276 & 1;
if ($t277) { break 9; }
} while (false);
$t278 = (($l48 & ((int)(($l50 === 0)))) | $l11) & 1;
if ($t278) { break 21; }
$l39 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t279 = (((int)(($l39 === 0))) === 0);
if ($t279) { break 1; }
$l11 = 1;
break 23;
} while (false);
F1091::run($l1, 0.0);
$l39 = __add64($l39, -1);
continue 1;
}
} while (false);
F48::run(2089407525, 1426);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 1432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l40 = 0;
$l9 = 0.0;
$t280 = __ltu64($l43, 16);
if ($t280) { break 31; }
do {
$l4 = \abs($l54);
$t281 = ($l4 >= (0.0002));
if ($t281) { break 1; }
$t282 = __ltu64($l43, 32);
if ($t282) { break 32; }
$t283 = (((int)(($l4 >= (0.00015)))) === 0);
if ($t283) { break 32; }
} while (false);
$l8 = $l8 + (__fdiv($l54, (__u64tof($l43))));
break 31;
} while (false);
$t284 = ($l40 < 95);
if ($t284) { break 1; }
F120::run(($l14 + 312) & 0xFFFFFFFF, $l3, $l38);
$t285 = __loadI64($l14 + 320);
$l39 = $t285;
$t286 = __loadI32($l14 + 312);
$l23 = $t286;
$t287 = F82::run($l23);
$t288 = $t287 & 1;
if ($t288) { continue 15; }
$t289 = __ltu64($l19, $l17);
if ($t289) { break 2; }
F48::run(2089407525, 1653);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l14 + 312, $l23);
$l39 = __add64($l38, 1);
__storeI64($l14 + 320, $l39);
$t290 = !__ltu64($l19, $l17);
if ($t290) { break 2; }
$t291 = __loadI64((($l18 + 384) & 0xFFFFFFFF));
$t292 = !__ltu64($l27, $t291);
if ($t292) { break 3; }
$t293 = __loadI32((($l18 + 376) & 0xFFFFFFFF));
$t294 = __loadI3216U((($t293 + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t294;
do {
$t295 = $l21 & ((int)(__ltu64($l39, $l28)));
if ($t295) { break 1; }
$l25 = $l23;
break 6;
} while (false);
$l25 = $l23;
$t296 = F1284::run($l18, $l23);
$t297 = (($t296 & 1) === 0);
if ($t297) { break 5; }
break 4;
} while (false);
$l25 = 0;
$t298 = F79::run($l18, $l23);
$l40 = $t298;
$t299 = $l21 & ((int)(__ltu64($l39, $l28)));
if ($t299) { break 3; }
break 4;
} while (false);
F48::run(2089407525, 1639);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1639);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F120::run(($l14 + 296) & 0xFFFFFFFF, $l3, $l39);
$t300 = !__ltu64($l19, $l17);
if ($t300) { break 2; }
$t301 = __loadI64($l14 + 304);
$l27 = $t301;
$t302 = __loadI32($l14 + 296);
$l50 = $t302;
$t303 = F79::run($l18, $l50);
$l45 = (($l40 << (16 & 31)) & 0xFFFFFFFF) | ($t303 & 65535);
do {
$t304 = !__ltu64($l27, $l28);
if ($t304) { break 1; }
$l52 = ($l18 + 288) & 0xFFFFFFFF;
$t305 = __loadI64($l52);
$t306 = ($t305 === 0);
if ($t306) { break 1; }
F120::run(($l14 + 280) & 0xFFFFFFFF, $l3, $l27);
$t307 = __loadI64($l14 + 288);
$l61 = $t307;
$t308 = __loadI32($l14 + 280);
$l51 = $t308;
$t309 = F79::run($l18, $l51);
$l49 = $t309;
$t310 = __loadI32((($l18 + 280) & 0xFFFFFFFF));
$t311 = __loadI64($l52);
$l62 = $t311;
$t312 = F882::run((($l62 === 0)) ? 1298624 : $t310, $l62, $l45, $l49);
$l62 = $t312;
$t313 = (($l62 & 255) !== 1);
if ($t313) { break 1; }
$l40 = ((__shru64($l62, 16)) & 0xFFFFFFFF);
do {
$l25 = ((int)(($l23 === 102))) & ((int)(($l50 === 102)));
$t314 = ($l25 !== 1);
if ($t314) { break 1; }
$t315 = ($l51 !== 105);
if ($t315) { break 1; }
$l45 = 0;
$l50 = 64259;
break 9;
} while (false);
do {
$t316 = (($l25 & ((int)(($l51 === 108)))) === 0);
if ($t316) { break 1; }
$l45 = 0;
$l50 = 64260;
break 9;
} while (false);
$t317 = __ltu64($l61, $l38);
if ($t317) { break 4; }
$t318 = __ltu64($l28, $l61);
if ($t318) { break 4; }
$t319 = __loadI328S($l22);
$t320 = (__s32($t319) <= __s32(4294967231));
if ($t320) { break 5; }
do {
$t321 = ($l61 === $l28);
if ($t321) { break 1; }
$t322 = __loadI328S((($l32 + (($l61 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t323 = (__s32($t322) <= __s32(4294967231));
if ($t323) { break 7; }
} while (false);
F645::run(($l14 + 88) & 0xFFFFFFFF, $l22, __sub64($l61, $l38), 4178815051);
$t324 = __loadI32($l14 + 88);
$t325 = __loadI32($l14 + 92);
$t326 = __loadI64($l14 + 96);
$t327 = __loadI64($l14 + 104);
$t328 = F122::run($l18, $t324, $t325, $t326, $t327);
$l50 = $t328 | 1073741824;
$l45 = 0;
$l39 = $l61;
$l25 = 0;
break 9;
} while (false);
$t329 = __loadI32((($l18 + 256) & 0xFFFFFFFF));
$t330 = __loadI64((($l18 + 264) & 0xFFFFFFFF));
$l38 = $t330;
F1282::run(($l14 + 72) & 0xFFFFFFFF, (($l38 === 0)) ? 1298624 : $t329, $l38, $l45);
$t331 = __loadI64($l14 + 72);
$t332 = (($t331 & 255) !== 1);
if ($t332) { break 1; }
$t333 = __loadI64($l14 + 80);
$l40 = ($t333 & 0xFFFFFFFF);
$l45 = 0;
$t334 = F1295::run($l23, $l50);
$l50 = $t334;
$l39 = $l27;
$l25 = 0;
break 8;
} while (false);
$l45 = 1;
do {
$t335 = (($l29 & 1) === 0);
if ($t335) { break 1; }
$t336 = !__ltu64($l19, $l17);
if ($t336) { break 6; }
$t337 = F936::run($l18, $l23, $l40, $l12);
$t338 = $l40 & 65535;
$l40 = $t337;
$l25 = (($t338 === ($l40 & 65535))) ? $l25 : 0;
} while (false);
$l50 = $l23;
break 7;
} while (false);
F48::run(2089407525, 1696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1779);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2089407525, 1779);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2089407525, 1779);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = $l61;
$l23 = 102;
$l25 = 0;
} while (false);
do {
$l18 = $l40 & 65535;
$t339 = $l18;
if ($t339) { break 1; }
F1290::run($l0, $l23);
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t340 = ((($l34 & $l26) & 1) === 0);
if ($t340) { break 1; }
$t341 = __loadI64($l0 + 32);
$t342 = !__ltu64($l19, $t341);
if ($t342) { break 2; }
$t343 = __loadI32($l0 + 24);
$l22 = ($t343 + $l42) & 0xFFFFFFFF;
do {
do {
$l34 = $l37 & 255;
$t344 = ($l34 === 0);
if ($t344) { break 1; }
$t345 = ($l25 === 0);
if ($t345) { break 1; }
$l52 = ($l22 + 1432) & 0xFFFFFFFF;
$t346 = __loadI64($l52);
$l38 = $t346;
$t347 = ($l38 === 0);
if ($t347) { break 1; }
$l34 = ($l34 + 4294967264) & 0xFFFFFFFF;
$t348 = (($l34 & 255) !== $l34);
if ($t348) { break 5; }
$l37 = ($l25 + 4294967264) & 0xFFFFFFFF;
$t349 = (($l37 & 255) !== $l37);
if ($t349) { break 6; }
$l27 = __add64((__mul64(($l34 & 255), 95)), ($l37 & 255));
$t350 = !__ltu64($l27, $l38);
if ($t350) { break 7; }
do {
$t351 = __loadI32($l22 + 1424);
$l37 = ((($l27 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t352 = __loadI3216U((($t351 + $l37) & 0xFFFFFFFF));
$l34 = $t352;
$t353 = ($l34 !== 32768);
if ($t353) { break 1; }
$t354 = F914::run($l22, $l53, $l40);
$l34 = $t354;
$l34 = (($l34 === 4294934528)) ? 0 : $l34;
$t355 = __loadI32($l22 + 1424);
$l53 = $t355;
do {
$t356 = __loadI64($l22 + 1440);
$t357 = ($t356 !== 0);
if ($t357) { break 1; }
$t358 = __loadI64($l52);
$l38 = $t358;
__storeI64($l14 + 472, 0);
__storeI64($l14 + 464, $l38);
__storeI32($l14 + 460, 0);
__storeI32($l14 + 456, $l53);
F1296::run(($l14 + 456) & 0xFFFFFFFF, $l38, $l38);
$t359 = __loadI32($l14 + 456);
$l53 = $t359;
$t360 = __loadI64($l14 + 464);
$l38 = $t360;
$t361 = __loadI64($l14 + 472);
__storeI64($l22 + 1440, $t361);
__storeI64($l52, $l38);
__storeI32($l22 + 1428, 0);
__storeI32($l22 + 1424, $l53);
} while (false);
__storeI3216((($l53 + $l37) & 0xFFFFFFFF), $l34);
} while (false);
$t362 = (($l34 & 65535) === 0);
if ($t362) { break 3; }
$t363 = __loadI3216U($l22 + 768);
$l4 = __fdiv((((float)__s32((__s16_32($l34 & 65535)))) * (1000.0)), ((float)$t363));
break 2;
} while (false);
do {
$l49 = ($l22 + 1456) & 0xFFFFFFFF;
$t364 = __loadI64($l49);
$l38 = $t364;
$t365 = ($l38 !== 0);
if ($t365) { break 1; }
$t366 = F1283::run($l22, $l53, $l40);
$l4 = $t366;
break 2;
} while (false);
$l27 = (__add64((__mul64($l53, 97)), $l40)) & 255;
$t367 = !__ltu64($l27, $l38);
if ($t367) { break 7; }
$l37 = ((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
do {
do {
do {
$l52 = (($l53 << (16 & 31)) & 0xFFFFFFFF) | $l18;
$t368 = ($l52 === 0);
if ($t368) { break 1; }
$t369 = __loadI32($l22 + 1448);
$l34 = ($t369 + $l37) & 0xFFFFFFFF;
$t370 = __loadI32($l34);
$t371 = ($t370 === $l52);
if ($t371) { break 2; }
} while (false);
$t372 = F914::run($l22, $l53, $l40);
$l34 = $t372;
$t373 = __loadI32($l22 + 1448);
$l53 = $t373;
do {
$t374 = __loadI64($l22 + 1464);
$t375 = ($t374 !== 0);
if ($t375) { break 1; }
$t376 = __loadI64($l49);
$l38 = $t376;
__storeI64($l14 + 472, 0);
__storeI64($l14 + 464, $l38);
__storeI32($l14 + 460, 0);
__storeI32($l14 + 456, $l53);
F1297::run(($l14 + 456) & 0xFFFFFFFF, $l38, $l38);
$t377 = __loadI32($l14 + 456);
$l53 = $t377;
$t378 = __loadI64($l14 + 464);
$l38 = $t378;
$t379 = __loadI64($l14 + 472);
__storeI64($l22 + 1464, $t379);
__storeI64($l49, $l38);
__storeI32($l22 + 1452, 0);
__storeI32($l22 + 1448, $l53);
} while (false);
$l37 = ($l53 + $l37) & 0xFFFFFFFF;
__storeI32($l37 + 4, $l34);
__storeI32($l37, $l52);
break 2;
} while (false);
$t380 = __loadI32($l34 + 4);
$l34 = $t380;
} while (false);
$t381 = ($l34 === 0);
if ($t381) { break 2; }
$t382 = __loadI3216U($l22 + 768);
$l4 = __fdiv((((float)__s32($l34)) * (1000.0)), ((float)$t382));
} while (false);
$t383 = ($l4 == (0.0));
if ($t383) { break 1; }
do {
$t384 = $l11 & 1;
if ($t384) { break 1; }
$l38 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t385 = ($l38 === 0);
if ($t385) { break 2; }
F1091::run($l1, 0.0);
$l38 = __add64($l38, -1);
continue 1;
}
} while (false);
$t386 = __loadI64($l1 + 232);
$l27 = $t386;
$l38 = __add64($l27, -1);
$t387 = __ltu64($l27, $l38);
if ($t387) { break 7; }
$t388 = F1298::run($l1, $l38);
F1299::run($l1, $l38, __f32($t388 + (__f32($l4))));
$l41 = $l41 + ($l20 * (__fdiv($l4, (1000.0))));
$l11 = 1;
} while (false);
do {
do {
do {
$t389 = ($l25 === 0);
if ($t389) { break 1; }
$t390 = $l18;
if ($t390) { break 2; }
} while (false);
$t391 = __loadI64($l0 + 32);
$l17 = $t391;
$t392 = !__ltu64($l19, $l17);
if ($t392) { break 9; }
$t393 = __loadI32($l0 + 24);
$l22 = $t393;
$t394 = F121::run(($l22 + $l42) & 0xFFFFFFFF, $l40, $l50);
$l18 = $t394;
break 2;
} while (false);
$t395 = __loadI64($l0 + 32);
$l17 = $t395;
$t396 = !__ltu64($l19, $l17);
if ($t396) { break 9; }
$t397 = __loadI32($l0 + 24);
$l22 = $t397;
$l34 = ($l22 + $l42) & 0xFFFFFFFF;
$l37 = ($l34 + 1384) & 0xFFFFFFFF;
$t398 = __loadI64($l37);
$l38 = $l25;
$t399 = !__ltu64($l38, $t398);
if ($t399) { break 10; }
$l53 = ($l34 + 1376) & 0xFFFFFFFF;
$t400 = __loadI32($l53);
$l52 = ($l25 << (1 & 31)) & 0xFFFFFFFF;
$t401 = __loadI3216U((($t400 + $l52) & 0xFFFFFFFF));
$l18 = $t401;
$t402 = $l18;
if ($t402) { break 1; }
do {
$t403 = F121::run($l34, $l40, $l50);
$l18 = $t403;
$t404 = $l18 & 65535;
if ($t404) { break 1; }
$l18 = 0;
break 2;
} while (false);
$t405 = __loadI64($l37);
$l27 = $t405;
$t406 = !__ltu64($l38, $l27);
if ($t406) { break 11; }
$t407 = __loadI32($l53);
$l50 = $t407;
do {
$l49 = ($l34 + 1392) & 0xFFFFFFFF;
$t408 = __loadI64($l49);
$t409 = ($t408 !== 0);
if ($t409) { break 1; }
__storeI64($l14 + 472, 0);
__storeI64($l14 + 464, $l27);
__storeI32($l14 + 460, 0);
__storeI32($l14 + 456, $l50);
F1300::run(($l14 + 456) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$t410 = __loadI32($l14 + 456);
$l50 = $t410;
$t411 = __loadI64($l14 + 464);
$l38 = $t411;
$t412 = __loadI64($l14 + 472);
__storeI64($l49, $t412);
__storeI64($l37, $l38);
__storeI32((($l34 + 1380) & 0xFFFFFFFF), 0);
__storeI32($l53, $l50);
} while (false);
__storeI3216((($l50 + $l52) & 0xFFFFFFFF), $l18);
} while (false);
F1090::run($l1, $l18);
$l43 = __add64($l43, 1);
$t413 = ($l43 === 0);
if ($t413) { break 11; }
do {
$l18 = $l11 & 1;
$t414 = ($l18 === 0);
if ($t414) { break 1; }
F1091::run($l1, 0.0);
} while (false);
do {
do {
$t415 = ($l25 === 0);
if ($t415) { break 1; }
$t416 = !__ltu64($l19, $l17);
if ($t416) { break 14; }
$l34 = ($l22 + $l42) & 0xFFFFFFFF;
$t417 = __loadI64((($l34 + 408) & 0xFFFFFFFF));
$t418 = !__ltu64($l25, $t417);
if ($t418) { break 15; }
$t419 = __loadI32((($l34 + 400) & 0xFFFFFFFF));
$t420 = __loadI3216U((($t419 + (($l25 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l34 = $t420;
break 2;
} while (false);
$t421 = !__ltu64($l19, $l17);
if ($t421) { break 15; }
$t422 = F279::run(($l22 + $l42) & 0xFFFFFFFF, $l40);
$l34 = $t422;
} while (false);
$l4 = ($l45) ? ((($l23 === 32)) ? $l9 : (0.0)) : (0.0);
do {
do {
do {
do {
do {
do {
$t423 = ($l35 === 0);
if ($t423) { break 1; }
$l55 = (float)($l34 & 65535);
$t424 = F1279::run(($l22 + $l42) & 0xFFFFFFFF, $l40, $l59);
$l57 = $t424;
$l44 = $l57;
break 2;
} while (false);
$t425 = F1280::run(($l22 + $l42) & 0xFFFFFFFF, $l40);
$l57 = $l24 * ((float)($t425 & 65535));
$t426 = (((int)(($l20 > (0.0)))) === 0);
if ($t426) { break 2; }
$t427 = ($l4 == (0.0));
if ($t427) { break 2; }
$l55 = (float)($l34 & 65535);
$l44 = $l20 * (__fdiv($l55, (1000.0)));
} while (false);
do {
$t428 = $l18;
if ($t428) { break 1; }
$l38 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t429 = ($l38 === 0);
if ($t429) { break 2; }
F1091::run($l1, 0.0);
$l38 = __add64($l38, -1);
continue 1;
}
} while (false);
$t430 = __loadI64($l1 + 232);
$l38 = $t430;
$l27 = __add64($l38, -1);
$t431 = __ltu64($l38, $l27);
if ($t431) { break 19; }
F1299::run($l1, $l27, __f32(((__fdiv((($l4 + $l44) * (1000.0)), $l20)) - $l55)));
$t432 = $l36;
if ($t432) { break 2; }
$l11 = 1;
break 4;
} while (false);
$t433 = $l36;
if ($t433) { break 2; }
break 3;
} while (false);
$l11 = 1;
$t434 = !__ltu64($l19, $l17);
if ($t434) { break 18; }
} while (false);
$t435 = F1280::run(($l22 + $l42) & 0xFFFFFFFF, $l40);
$l23 = $t435;
F20::run(($l14 + 48) & 0xFFFFFFFF, $l23 & 65535, 0, $l30, $l30 >> (63 & 63));
$t436 = __loadI64($l14 + 56);
$t437 = __loadI64($l14 + 48);
$l38 = $t437;
$t438 = ($t436 !== ($l38 >> (63 & 63)));
if ($t438) { break 18; }
$l54 = $l54 + ($l58 + ((((float)(__divs64($l38, $l31))) * (1.1444091796875E-5)) - (__fdiv(($l20 * ((float)($l23 & 65535))), $l60))));
} while (false);
$l41 = $l41 + ($l4 + ($l8 + $l57));
$l34 = 1;
continue 20;
} while (false);
F48::run(2089407525, 1885);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1914018926, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1914018926, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1914018926, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1914018926, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 1912);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1948);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1948);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1974);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 1999);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 2013);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 2013);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 2027);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 2109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 2127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 2133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t439 = ($l50 === 0);
if ($t439) { break 1; }
$t440 = __loadI64($l1 + 232);
$l62 = $t440;
$l39 = __add64($l62, -1);
$t441 = __ltu64($l62, $l39);
if ($t441) { break 2; }
$t442 = __loadI3216U($l18 + 768);
$l22 = $t442;
$t443 = F1298::run($l1, $l39);
$l4 = __fdiv((((float)__s32((__s16_32($l25 & 65535)))) * (1000.0)), ((float)$l22));
F1299::run($l1, $l39, __f32($t443 + (__f32($l4))));
$l41 = $l41 + ($l20 * (__fdiv($l4, (1000.0))));
} while (false);
F1090::run($l1, $l45);
$t444 = ($l43 === -1);
if ($t444) { break 4; }
do {
$t445 = (($l11 & 1) === 0);
if ($t445) { break 1; }
$l47 = 0.0;
do {
$t446 = ($l35 === 0);
if ($t446) { break 1; }
$t447 = __loadI64($l18 + 1080);
$t448 = !__ltu64($l61, $t447);
if ($t448) { break 7; }
$t449 = __loadI32($l18 + 1072);
$t450 = __loadF32((($t449 + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t450;
} while (false);
F1091::run($l1, $l47);
} while (false);
do {
$t451 = ($l36 === 0);
if ($t451) { break 1; }
$t452 = __loadI64($l18 + 384);
$t453 = !__ltu64($l27, $t452);
if ($t453) { break 7; }
$t454 = __loadI32($l18 + 376);
$t455 = __loadI3216U((($t454 + $l52) & 0xFFFFFFFF));
$t456 = F1280::run($l18, $t455);
$l25 = $t456;
F20::run(($l14 + 112) & 0xFFFFFFFF, $l25 & 65535, 0, $l30, $l30 >> (63 & 63));
$t457 = __loadI64($l14 + 120);
$t458 = __loadI64($l14 + 112);
$l39 = $t458;
$t459 = ($t457 !== ($l39 >> (63 & 63)));
if ($t459) { break 8; }
$l54 = $l54 + ($l58 + ((((float)(__divs64($l39, $l31))) * (1.1444091796875E-5)) - (__fdiv(($l20 * ((float)($l25 & 65535))), $l60))));
} while (false);
$t460 = __loadI64($l18 + 1056);
$t461 = !__ltu64($l61, $t460);
if ($t461) { break 8; }
$t462 = __loadI64($l18 + 384);
$t463 = !__ltu64($l27, $t462);
if ($t463) { break 9; }
$l43 = __add64($l43, 1);
$l39 = __add64($l38, 1);
$t464 = __loadI32($l18 + 1048);
$t465 = __loadF64((($t464 + (($l40 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $l41 + ($l8 + $t465);
$l34 = 1;
$t466 = __loadI32($l18 + 376);
$t467 = __loadI3216U((($t466 + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l53 = $t467;
$l37 = $l23;
continue 2;
} while (false);
break;
}
break;
}
F45::run(2089407525, 1490);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 1519);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2089407525, 1554);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1583);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2089407525, 1591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1373292363, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1373292363, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1373292363, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t468 = __loadI64($l14 + 368);
$t469 = ($t468 === 0);
if ($t469) { break 2; }
$t470 = __loadI32($l14 + 352);
$l23 = $t470;
} while (false);
F85::run($l23);
} while (false);
$t471 = __loadI32($l0 + 24);
$l40 = ($t471 + (__mul32($l18, 1624))) & 0xFFFFFFFF;
$t472 = __loadI64($l0 + 32);
$l39 = $t472;
$t473 = __loadI328U($l14 + 383);
$l11 = $t473;
$t474 = __loadI64($l14 + 336);
$l38 = $t474;
$t475 = __loadI32($l14 + 328);
$l0 = $t475;
$l23 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t476 = ($l38 === 0);
if ($t476) { break 1; }
$t477 = __ltu64($l19, $l39);
if ($t477) { break 2; }
F48::run(2089407525, 1196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t478 = __loadI64($l14 + 344);
$t479 = ($t478 === 0);
if ($t479) { break 1; }
F85::run($l0);
} while (false);
do {
do {
do {
do {
$t480 = (($l11 & 1) === 0);
if ($t480) { break 1; }
$t481 = __loadI64($l14 + 392);
$l38 = $t481;
$t482 = __loadI32($l14 + 384);
$l0 = $t482;
$l23 = $l0;
break 2;
} while (false);
$t483 = __loadI64($l14 + 400);
$t484 = ($t483 === 0);
if ($t484) { break 3; }
$t485 = __loadI32($l14 + 384);
$l0 = $t485;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t486 = ($l38 === 0);
if ($t486) { break 2; }
$t487 = __loadF32($l23);
F1091::run($l1, $t487);
$l38 = __add64($l38, -1);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t488 = __loadI64($l14 + 400);
$t489 = ($t488 === 0);
if ($t489) { break 2; }
} while (false);
F85::run($l0);
} while (false);
$t490 = __loadI64($l14 + 440);
$l40 = (int)(($t490 !== 0));
$l9 = 0.0;
break 4;
} while (false);
$t491 = __loadI32($l23);
$t492 = F123::run($l40, 65535, $t491, 65535);
F1090::run($l1, $t492);
$t493 = F74::run(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051);
__storeF32($t493, $l47);
$l11 = (($l4 != (0.0))) ? 1 : $l11;
$l38 = __add64($l38, -1);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t494 = __loadI64($l0 + 8);
$l23 = (($l2 < 14)) ? $l2 : 0;
$t495 = __ltu64($l23, $t494);
if ($t495) { break 1; }
F48::run(2089407525, 2216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t496 = __loadI32($l0);
__storeI328((($t496 + $l23) & 0xFFFFFFFF), 1);
$l41 = 0.0;
do {
do {
$t497 = ($l9 != (0.0));
if ($t497) { break 1; }
F1301::run(($l14 + 192) & 0xFFFFFFFF, $l23, $l3, $l4, $l8);
$t498 = __loadI64($l14 + 192);
$t499 = ($t498 !== 1);
if ($t499) { break 1; }
$l40 = 0;
$t500 = __loadF64($l14 + 200);
$l41 = $t500;
break 2;
} while (false);
$t501 = __loadI64($l3 + 16);
$l38 = $t501;
$t502 = __loadI64($l3 + 8);
$l19 = (($l38 < -6917529027641081856)) ? ((__shru64($l38, 56)) & 31) : $t502;
$l11 = (((($l23 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l23 : 0;
$t503 = __loadI64($l0 + 32);
$l40 = ((int)(($l23 > 11))) | ((int)(($t503 === 0)));
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t504 = __ltu64($l38, $l19);
if ($t504) { break 1; }
$l40 = 0;
break 3;
} while (false);
F120::run(($l14 + 264) & 0xFFFFFFFF, $l3, $l38);
$t505 = __loadI64($l14 + 272);
$l38 = $t505;
$t506 = __loadI32($l14 + 264);
$l23 = $t506;
$t507 = F82::run($l23);
$t508 = $t507 & 1;
if ($t508) { continue 1; }
do {
$t509 = $l40 | ((int)(($l23 < 128)));
if ($t509) { break 1; }
F1302::run(($l14 + 176) & 0xFFFFFFFF, $l23);
$t510 = __loadI648U($l14 + 176);
$t511 = ($t510 !== 0);
if ($t511) { break 1; }
F1290::run($l0, $l23);
} while (false);
$t512 = F1281::run($l11, $l23);
$l20 = $l41 + ($l8 + ($l4 * (__fdiv(((float)($t512 & 65535)), (1000.0)))));
$l41 = (($l23 === 32)) ? ($l9 + $l20) : $l20;
continue 1;
}
} while (false);
$l20 = $l4;
$l11 = 0;
} while (false);
do {
$t513 = __loadI64($l1 + 224);
$l38 = $t513;
$l19 = __sub64($l38, ($l16 & 4294967295));
$t514 = __ltu64($l38, $l19);
if ($t514) { break 1; }
$t515 = F1092::run($l1, $l8, $l9);
$t516 = F103::run($l1, __f32($l20), $l5, $l2, $t515, ((($l40) ? 4 : 0) | ($l10 & 1)) | (($l40) ? 8 : 0), 0.0, $l13);
__storeI3216($l14 + 262, $t516);
__storeI6416($l14 + 260, $l19);
__storeI32($l14 + 252, ($l11 & 1) ? $l15 : 4294967295);
__storeI32($l14 + 248, ($l16 & 0xFFFFFFFF));
__storeF32($l14 + 244, __f32($l41));
__storeF32($l14 + 240, __f32($l6));
__storeF64($l14 + 232, $l7);
__storeI32($l14 + 256, 0);
$t517 = F1088::run($l1, ($l14 + 232) & 0xFFFFFFFF);
$l11 = $t517;
do {
do {
$t518 = ($l2 < 14);
if ($t518) { break 1; }
$t519 = __loadI328U($l1 + 242);
$t520 = (($t519 & 1) === 0);
if ($t520) { break 2; }
} while (false);
$t521 = __loadI64($l3 + 16);
$l38 = $t521;
$t522 = __loadI64($l3 + 8);
$l23 = (int)(($l38 < -6917529027641081856));
$l19 = ($l23) ? ((__shru64($l38, 56)) & 31) : $t522;
$l38 = $l19;
$t523 = __loadI32($l3);
$l32 = ($l23) ? $l3 : $t523;
$l23 = $l32;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t524 = ($l38 === 0);
if ($t524) { break 2; }
$l38 = __add64($l38, -1);
$t525 = __loadI328U($l23);
$l0 = $t525;
$l23 = ($l23 + 1) & 0xFFFFFFFF;
$t526 = ($l0 <= 193);
if ($t526) { continue 1; }
break;
}
F97::run(($l14 + 552) & 0xFFFFFFFF, $l19);
__storeI64($l14 + 472, 0);
__storeI64($l14 + 464, $l19);
__storeI32($l14 + 456, $l32);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t527 = F659::run(($l14 + 456) & 0xFFFFFFFF);
$l3 = $t527;
$t528 = ($l3 === 1114112);
if ($t528) { break 3; }
$t529 = F82::run($l3);
$t530 = $t529 & 1;
if ($t530) { continue 1; }
F953::run(($l14 + 552) & 0xFFFFFFFF, $l3);
continue 1;
}
} while (false);
$t531 = __loadI64($l3 + 16);
$l38 = $t531;
__storeI64($l14 + 472, $l38);
$t532 = __loadI64($l3 + 8);
__storeI64($l14 + 464, $t532);
$t533 = __loadI64($l3);
__storeI64($l14 + 456, $t533);
do {
do {
$t534 = ($l38 > 0);
if ($t534) { break 1; }
$t535 = ($l38 !== -5764607523034234880);
if ($t535) { break 2; }
} while (false);
F73::run(($l14 + 456) & 0xFFFFFFFF);
$t536 = __loadI64($l14 + 472);
$l38 = $t536;
} while (false);
$t537 = __loadI64($l14 + 464);
$l19 = $t537;
$t538 = __loadI32($l14 + 460);
$l3 = $t538;
$t539 = __loadI32($l14 + 456);
$l23 = $t539;
break 2;
} while (false);
F267::run($l14, ($l14 + 552) & 0xFFFFFFFF);
$t540 = __loadI64($l14 + 16);
$l38 = $t540;
$t541 = __loadI64($l14 + 8);
$l19 = $t541;
$t542 = __loadI32($l14 + 4);
$l3 = $t542;
$t543 = __loadI32($l14);
$l23 = $t543;
} while (false);
__storeI32($l14 + 208, $l23);
__storeI32($l14 + 212, $l3);
__storeI64($l14 + 216, $l19);
__storeI64($l14 + 224, $l38);
F105::run($l1, $l11, ($l14 + 208) & 0xFFFFFFFF);
$t544 = ($l38 < 1);
if ($t544) { break 1; }
F64::run(($l14 + 208) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t545 = ($l40 === 0);
if ($t545) { break 1; }
$t546 = __loadI32($l14 + 432);
$l3 = $t546;
$t547 = __loadI64($l14 + 440);
$l38 = $t547;
F1093::run($l1, $l11, (($l38 === 0)) ? 1298624 : $l3, $l38);
$t548 = __loadI64($l14 + 448);
$t549 = (((int)(($t548 === 0))) === 0);
if ($t549) { break 2; }
break 3;
} while (false);
$t550 = __loadI64($l14 + 448);
$t551 = ($t550 === 0);
if ($t551) { break 2; }
$t552 = __loadI32($l14 + 432);
$l3 = $t552;
} while (false);
F85::run($l3);
} while (false);
$__bloodpdfEngineG0 = ($l14 + 576) & 0xFFFFFFFF;
$s0 = $l11;
return $s0;
} while (false);
F45::run(2089407525, 2322);
throw new \RuntimeException('wasm trap: unreachable');
}
}
