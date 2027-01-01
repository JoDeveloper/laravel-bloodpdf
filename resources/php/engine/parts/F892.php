<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F892 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l69 = 0.0;
$l70 = 0;
$l71 = 0.0;
$l72 = 0.0;
$l73 = 0;
$l74 = 0.0;
$l75 = 0.0;
$l76 = 0;
$l77 = 0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l19 = ($__bloodpdfEngineG0 - 4016) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
$l21 = 0;
do {
$l22 = $l9 & 1;
$t0 = $l22;
if ($t0) { break 1; }
$l20 = 0;
$l21 = 0;
$t1 = __loadI64($l0 + 264);
$l23 = $t1;
$t2 = ($l23 === 0);
if ($t2) { break 1; }
$l20 = (__ltu64($l23, 2048)) ? $l23 : 2048;
$t3 = F295::run($l20, 4, 1856675299);
$l21 = ($t3 & 0xFFFFFFFF);
$l24 = ((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t4 = ($l24 === 0);
if ($t4) { break 1; }
__fill($__bloodpdfEngineM, $l21, 255, $l24);
} while (false);
__storeI64($l19 + 664, 0);
__storeI64($l19 + 656, 0);
__storeI64($l19 + 648, 0);
$l25 = ($l2 + 8) & 0xFFFFFFFF;
$l26 = ($l0 + 1472) & 0xFFFFFFFF;
$l27 = ($l13 + 1) & 0xFFFFFFFF;
$l28 = (int)(($l27 === 0));
$l29 = ((($l19 + 608) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$t5 = __loadI32($l17);
$l30 = $t5;
$t6 = __loadI64($l17 + 8);
$l31 = $t6;
$t7 = __loadI32($l16);
$l32 = $t7;
$l33 = ((($l19 + 536) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$t8 = __loadI32($l18);
$l34 = $t8;
$t9 = __loadI64($l18 + 8);
$l35 = $t9;
$t10 = __loadI64($l16 + 8);
$l36 = $t10;
$l37 = ($l0 + 3376) & 0xFFFFFFFF;
$l38 = 0;
$l39 = 0;
$l40 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l25 + (__mul32((($l38 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l2;
$t11 = ($l3 === $l38);
if ($t11) { break 2; }
$l2 = ($l18 + 40) & 0xFFFFFFFF;
$l38 = __add64($l38, 1);
$t12 = __loadI64($l18);
$l41 = $t12;
$t13 = ($l41 === 0);
if ($t13) { continue 1; }
break;
}
do {
$t14 = ((($l9 & $l40) & 1) === 0);
if ($t14) { break 1; }
$t15 = (((int)(($l20 === 0))) === 0);
if ($t15) { break 4; }
break 5;
} while (false);
do {
do {
$l42 = (int)(($l36 === 0));
$t16 = ($l42 === 0);
if ($t16) { break 1; }
$l43 = 0;
$l44 = 0;
break 2;
} while (false);
$t17 = F270::run($l36, 4, 1856675299);
$l43 = ($t17 & 0xFFFFFFFF);
$t18 = F270::run($l36, 8, 1856675299);
$l44 = ($t18 & 0xFFFFFFFF);
} while (false);
$l45 = ($l22) ? 1 : $l41;
$l40 = $l9 | $l40;
$t19 = __loadI32((($l18 + 4294967288) & 0xFFFFFFFF));
$l46 = $t19;
$l23 = 0;
$l47 = $l41;
$l48 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = ($l23 === $l45);
if ($t20) { break 1; }
do {
do {
$t21 = ($l41 === $l23);
if ($t21) { break 1; }
do {
$l49 = __add64($l39, $l23);
$t22 = __ltu64($l49, $l39);
if ($t22) { break 1; }
$l50 = __add64($l23, 1);
$l51 = __sub64($l41, $l23);
$l52 = ($l46 + (((($l23 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t23 = __loadI64($l52 + 8);
$l53 = $t23;
$l54 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l54;
$t24 = ($l23 === $l53);
if ($t24) { break 13; }
$l54 = __add64($l23, 1);
$t25 = __loadI32($l52);
$l18 = ($t25 + (__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t26 = __loadI32($l18 + 4);
$l24 = $t26;
$l23 = $l24;
$t27 = !__ltu64($l23, $l36);
if ($t27) { continue 1; }
$t28 = __loadI328U($l18 + 25);
$l55 = $t28;
$t29 = __loadI32($l18 + 16);
$l56 = $t29;
$t30 = __loadI32($l18 + 12);
$l57 = $t30;
$t31 = __loadI32($l18);
$l2 = $t31;
$t32 = __loadI3216U($l18 + 22);
$l58 = $t32;
$l59 = $l58 & 65535;
$l60 = (__ltu64($l51, $l59)) ? $l51 : $l59;
do {
$t33 = __loadI3216U($l18 + 20);
$l61 = $t33;
$t34 = (($l61 & 65535) === 1);
if ($t34) { break 1; }
$t35 = __loadI3216U($l18 + 26);
$l62 = $t35;
$t36 = __loadI328U($l18 + 24);
$l63 = $t36;
$t37 = __loadI32($l18 + 8);
$l64 = $t37;
$t38 = F74::run(($l19 + 648) & 0xFFFFFFFF, 48, 1856675299);
$l18 = $t38;
__storeI64($l18 + 40, $l60);
__storeI64($l18 + 32, $l49);
__storeI3216($l18 + 26, $l62);
__storeI328($l18 + 25, $l55);
__storeI328($l18 + 24, $l63);
__storeI3216($l18 + 22, $l58);
__storeI3216($l18 + 20, $l61);
__storeI32($l18 + 16, $l56);
__storeI32($l18 + 12, $l57);
__storeI32($l18 + 8, $l64);
__storeI32($l18 + 4, $l24);
__storeI32($l18, $l2);
continue 2;
} while (false);
do {
do {
do {
$t39 = (($l55 & 1) === 0);
if ($t39) { break 1; }
$t40 = $l22;
if ($t40) { continue 4; }
$t41 = ($l56 === 0);
if ($t41) { break 2; }
do {
do {
$l65 = $l57;
$t42 = !__ltu64($l65, $l5);
if ($t42) { break 1; }
$l66 = __add64($l56, $l65);
$l67 = (__ltu64($l66, $l5)) ? $l66 : $l5;
$l68 = (__ltu64($l65, $l67)) ? $l67 : $l65;
$l69 = 0.0;
$l70 = $l65;
$l71 = 0.0;
$l72 = 0.0;
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l19 + 608) & 0xFFFFFFFF, 0, 40);
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l4 + (((($l70 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l66 = $l70;
do {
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
$t43 = ($l68 === $l66);
if ($t43) { break 3; }
$l70 = __add64($l66, 1);
do {
do {
do {
$t44 = __loadI32($l2);
$l18 = $t44;
$t45 = (__s32($l18) >= __s32(4294967295));
if ($t45) { break 1; }
$l55 = $l18 & 1073741823;
F884::run(($l19 + 200) & 0xFFFFFFFF, $l0, $l55, (int)((($l18 & 1073741824) === 0)));
$t46 = __loadI64($l19 + 200);
$l73 = $t46;
$t47 = (($l73 & 255) !== 1);
if ($t47) { break 2; }
do {
$l66 = __shru64($l73, 32);
$t48 = __loadI64($l0 + 264);
$t49 = __ltu64($l66, $t48);
if ($t49) { break 1; }
F48::run(49552460, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t50 = __loadI32($l0 + 256);
$l18 = ($t50 + (__mul32((($l66 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t51 = __loadI32($l18 + 2144);
$t52 = __loadI64($l18 + 2152);
$l66 = $t52;
F821::run(($l19 + 176) & 0xFFFFFFFF, $l0, $l18, (($l66 === 0)) ? 1298368 : $t51, $l66, $l55);
$t53 = __loadI64($l19 + 192);
__storeI64($l19 + 3960, $t53);
$t54 = __loadI64($l19 + 184);
__storeI64($l19 + 3952, $t54);
$t55 = __loadI64($l19 + 176);
__storeI64($l19 + 3944, $t55);
F1578::run(($l19 + 3904) & 0xFFFFFFFF, $l1, $l18, ($l19 + 3944) & 0xFFFFFFFF);
do {
$t56 = __loadI64($l19 + 3960);
$t57 = ($t56 < 1);
if ($t57) { break 1; }
F64::run(($l19 + 3944) & 0xFFFFFFFF);
} while (false);
$t58 = __loadF64($l19 + 3904);
$t59 = F152::run($l72, $t58);
$l72 = $t59;
$t60 = __loadF64($l19 + 3912);
$l74 = $t60;
$l75 = $l69 + $l74;
$t61 = __loadI328U($l18 + 3035);
$t62 = F1156::run($t61);
$l18 = $t62 & 1;
$l69 = ($l18) ? $l75 : (0.0);
$l74 = ($l18) ? $l75 : $l74;
break 13;
} while (false);
$t63 = __loadI64($l0 + 1624);
$l73 = $l18;
$t64 = !__ltu64($l73, $t63);
if ($t64) { break 6; }
$t65 = __loadI32($l0 + 1616);
$t66 = __loadI328U((((($t65 + (__mul32($l18, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t67 = ($t66 + 4294967295) & 0xFFFFFFFF;
if ($t67 === 0) { break 4; } elseif ($t67 === 1) { break 2; } else { break 1; }
} while (false);
$l66 = __add64($l66, 1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F485::run(($l19 + 264) & 0xFFFFFFFF, $l26, $l18);
$t68 = __loadI64($l19 + 264);
$l73 = $t68;
$t69 = (($l73 & 255) === 1);
if ($t69) { break 7; }
$t70 = __loadI64($l0 + 264);
$t71 = ($t70 === 0);
if ($t71) { break 4; }
$t72 = __loadI32($l0 + 256);
$l2 = $t72;
break 8;
} while (false);
$l2 = 0;
do {
$t73 = __loadI64($l0 + 1424);
$t74 = !__ltu64($l73, $t73);
if ($t74) { break 1; }
$t75 = __loadI32($l0 + 1416);
$t76 = __loadI32((($t75 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t76;
} while (false);
$t77 = __loadI64($l0 + 264);
$t78 = !__ltu64($l2, $t77);
if ($t78) { break 4; }
$t79 = __loadI32($l0 + 256);
$l55 = $t79;
F814::run(($l19 + 280) & 0xFFFFFFFF, $l26, $l18);
$t80 = __loadI64($l19 + 296);
$l66 = $t80;
__storeI64($l19 + 3984, $l66);
$t81 = __loadI64($l19 + 288);
$l73 = $t81;
__storeI64($l19 + 3976, $l73);
$t82 = __loadI32($l19 + 284);
__storeI32($l19 + 3972, $t82);
$t83 = __loadI32($l19 + 280);
$l56 = $t83;
__storeI32($l19 + 3968, $l56);
do {
do {
do {
do {
do {
$l55 = ((($l55 + (__mul32($l2, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
$t84 = __loadI328U($l55);
$t85 = F1156::run($t84);
$t86 = (($t85 & 1) === 0);
if ($t86) { break 1; }
$t87 = ($l66 >= 1);
if ($t87) { break 2; }
break 4;
} while (false);
$l2 = (int)(($l66 < -6917529027641081856));
$l73 = __add64((($l2) ? ((__shru64($l66, 56)) & 31) : $l73), -2);
$t88 = __ltu64(1, $l73);
if ($t88) { break 2; }
do {
do {
$t89 = ($l73 & 0xFFFFFFFF);
if ($t89 === 0) { break 1; } elseif ($t89 === 1) { break 2; } else { break 1; }
} while (false);
$t90 = __loadI3216U((($l2) ? (($l19 + 3968) & 0xFFFFFFFF) : $l56));
$t91 = ($t90 !== 29282);
if ($t91) { break 3; }
$t92 = ($l66 >= 1);
if ($t92) { break 2; }
break 4;
} while (false);
$t93 = F21::run(($l2) ? (($l19 + 3968) & 0xFFFFFFFF) : $l56, 1053963, 3);
$t94 = $t93;
if ($t94) { break 2; }
$t95 = ($l66 < 1);
if ($t95) { break 3; }
} while (false);
F64::run(($l19 + 3968) & 0xFFFFFFFF);
break 2;
} while (false);
$t96 = F1182::run(($l19 + 3968) & 0xFFFFFFFF);
$l56 = $t96;
do {
$t97 = ($l66 < 1);
if ($t97) { break 1; }
F64::run(($l19 + 3968) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t98 = (($l56 & 1) === 0);
if ($t98) { break 2; }
} while (false);
$t99 = __loadI328U($l55);
$l2 = (int)(($t99 !== 0));
} while (false);
$t100 = $l28;
if ($t100) { break 5; }
F888::run(($l19 + 3824) & 0xFFFFFFFF, $l0, $l1, $l18, $l27);
$t101 = __loadF64($l19 + 3824);
$t102 = F152::run($l72, $t101);
$l72 = $t102;
$t103 = __loadF64($l19 + 3832);
$l74 = $t103;
$l75 = $l69 + $l74;
$l69 = ($l2) ? $l75 : (0.0);
$l74 = ($l2) ? $l75 : $l74;
break 8;
} while (false);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI328($l29 + 16, 0);
$t104 = F152::run($l72, $l71);
__storeF64($l19 + 616, $t104);
__storeF64($l19 + 608, $l72);
break 11;
} while (false);
F48::run(49552460, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(49552460, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(49552460, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(49552460, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
do {
$t105 = __loadI64($l0 + 1424);
$l73 = __shru64($l73, 32);
$t106 = !__ltu64($l73, $t105);
if ($t106) { break 1; }
$t107 = __loadI32($l0 + 1416);
$t108 = __loadI32((($t107 + (((($l73 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t108;
} while (false);
do {
$t109 = __loadI64($l0 + 264);
$t110 = __ltu64($l2, $t109);
if ($t110) { break 1; }
F48::run(49552460, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t111 = __loadI32($l0 + 256);
$l2 = ($t111 + (__mul32($l2, 3128))) & 0xFFFFFFFF;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 696) & 0xFFFFFFFF, $l2, 3128);
F135::run(($l19 + 696) & 0xFFFFFFFF);
$t112 = __loadI328U($l19 + 3751);
$l2 = $t112;
F474::run(($l19 + 240) & 0xFFFFFFFF, $l26, $l18);
$t113 = __loadI64($l19 + 256);
__storeI64($l19 + 688, $t113);
$t114 = __loadI64($l19 + 248);
__storeI64($l19 + 680, $t114);
$t115 = __loadI64($l19 + 240);
__storeI64($l19 + 672, $t115);
F1579::run(($l19 + 216) & 0xFFFFFFFF, ($l19 + 672) & 0xFFFFFFFF, $l2, (int)(($l66 === $l65)), (int)(($l70 === $l67)));
$t116 = __loadI64($l19 + 232);
$l66 = $t116;
$t117 = __loadI64($l19 + 224);
$l73 = $t117;
$t118 = __loadI32($l19 + 220);
$l18 = $t118;
$t119 = __loadI32($l19 + 216);
$l2 = $t119;
do {
$t120 = __loadI64($l19 + 688);
$t121 = ($t120 < 1);
if ($t121) { break 1; }
F64::run(($l19 + 672) & 0xFFFFFFFF);
} while (false);
__storeI64($l19 + 4008, $l66);
__storeI64($l19 + 4000, $l73);
__storeI32($l19 + 3996, $l18);
__storeI32($l19 + 3992, $l2);
F1501::run(($l19 + 3864) & 0xFFFFFFFF, $l1, ($l19 + 3992) & 0xFFFFFFFF, ($l19 + 696) & 0xFFFFFFFF);
do {
$t122 = __loadI64($l19 + 4008);
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
F805::run(($l19 + 696) & 0xFFFFFFFF);
$t124 = __loadF64($l19 + 3864);
$t125 = F152::run($l72, $t124);
$l72 = $t125;
$t126 = __loadF64($l19 + 3872);
$l74 = $l69 + $t126;
$l69 = $l74;
} while (false);
$t127 = F152::run($l71, $l74);
$l71 = $t127;
continue 1;
}
} while (false);
$l55 = 0;
do {
$t128 = __loadI64($l0 + 1424);
$l76 = $l2;
$t129 = !__ltu64($l76, $t128);
if ($t129) { break 1; }
$t130 = __loadI32($l0 + 1416);
$t131 = __loadI32((($t130 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l55 = $t131;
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
do {
do {
do {
do {
do {
do {
do {
$t132 = __loadI64($l0 + 264);
$l77 = $l55;
$t133 = !__ltu64($l77, $t132);
if ($t133) { break 1; }
$t134 = __loadI32($l0 + 256);
$l18 = ($t134 + (__mul32($l55, 3128))) & 0xFFFFFFFF;
F142::run(($l19 + 576) & 0xFFFFFFFF, $l18, $l6);
$t135 = __loadF64($l18 + 2744);
$t136 = __loadI328U((($l18 + 2756) & 0xFFFFFFFF));
$t137 = F887::run($t135, $t136);
$l78 = $t137;
$t138 = __loadF64($l18 + 2712);
$t139 = __loadI328U((($l18 + 2724) & 0xFFFFFFFF));
$t140 = F887::run($t138, $t139);
$l79 = $t140;
$l71 = $l78 + $l79;
$l75 = $l71 * (0.5);
$l58 = 0;
$l72 = $l71;
$l56 = 0;
do {
$l57 = $l8 & 1;
$t141 = ($l57 === 0);
if ($t141) { break 1; }
$l72 = $l75;
$l56 = 0;
$t142 = __loadI328U($l12);
$t143 = ($t142 === 0);
if ($t143) { break 1; }
do {
$t144 = !__ltu64((__add64($l49, $l60)), $l49);
if ($t144) { break 1; }
F45::run(928337649, 313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t145 = __loadI64($l12 + 64);
$l70 = $t145;
$l73 = __add64($l70, 1);
$t146 = ($l73 === 0);
if ($t146) { break 14; }
$t147 = __loadI64($l12 + 56);
$l66 = $t147;
$l59 = __add64($l48, ((__ltu64($l47, $l59)) ? $l47 : $l59));
$l67 = (__ltu64($l66, $l59)) ? $l66 : $l59;
$l69 = 0.0;
$l72 = 0.0;
$l65 = $l49;
$l66 = $l65;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = (__ltu64($l67, $l65)) ? $l65 : $l67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = ($l60 === $l66);
if ($t148) { break 2; }
do {
$t149 = __ltu64($l70, $l23);
if ($t149) { break 1; }
F20::run(($l19 + 448) & 0xFFFFFFFF, $l66, 0, $l73, 0);
$t150 = __loadI64($l19 + 456);
$t151 = (((int)(($t150 === 0))) === 0);
if ($t151) { break 7; }
$t152 = __loadI64($l19 + 448);
$l68 = $t152;
$l59 = __add64($l68, $l23);
$t153 = __ltu64($l59, $l68);
if ($t153) { break 8; }
$t154 = __loadI64($l12 + 40);
$t155 = !__ltu64($l59, $t154);
if ($t155) { break 9; }
$t156 = __loadI32($l12 + 32);
$t157 = F891::run(($t156 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t158 = F152::run($l72, $t157);
$l72 = $t158;
} while (false);
$l66 = __add64($l66, 1);
$t159 = !__ltu64($l23, $l70);
if ($t159) { continue 1; }
break;
}
F20::run(($l19 + 432) & 0xFFFFFFFF, $l65, 0, $l73, 0);
$t160 = __loadI64($l19 + 440);
$t161 = (((int)(($t160 === 0))) === 0);
if ($t161) { break 8; }
$t162 = __loadI64($l19 + 432);
$l59 = $t162;
$l60 = __add64($l59, $l23);
$t163 = __ltu64($l60, $l59);
if ($t163) { break 9; }
$l59 = __add64($l60, 1);
$t164 = ($l59 === 0);
if ($t164) { break 10; }
$t165 = __loadI64($l12 + 40);
$t166 = !__ltu64($l59, $t165);
if ($t166) { break 11; }
$t167 = __loadI32($l12 + 32);
$t168 = F891::run(($t167 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t169 = F152::run($l69, $t168);
$l69 = $t169;
$l65 = $l66;
continue 2;
} while (false);
break;
}
$l72 = ($l69 + $l72) * (0.5);
$l56 = 1;
} while (false);
$t170 = __loadF64($l19 + 600);
$t171 = __loadF64($l19 + 584);
$l69 = $l72 + ($t170 + $t171);
$l74 = 0.0;
do {
do {
$t172 = __loadI328U($l18 + 1512);
$t173 = ($t172 !== 2);
if ($t173) { break 1; }
$l80 = 0.0;
break 2;
} while (false);
F511::run(($l19 + 416) & 0xFFFFFFFF, ($l18 + 1496) & 0xFFFFFFFF, $l6);
$l80 = 0.0;
$t174 = __loadI64($l19 + 416);
$t175 = ($t174 !== 1);
if ($t175) { break 1; }
$t176 = __loadI64($l19 + 424);
$l80 = \unpack('e', \pack('q', $t176))[1];
$t177 = __loadI328U($l18 + 3037);
$l80 = ($t177) ? $l80 : ($l69 + $l80);
$l58 = 1;
} while (false);
$l61 = 0;
do {
$t178 = __loadI328U($l18 + 1536);
$t179 = ($t178 === 2);
if ($t179) { break 1; }
F511::run(($l19 + 400) & 0xFFFFFFFF, ($l18 + 1520) & 0xFFFFFFFF, $l6);
$t180 = __loadI64($l19 + 400);
$t181 = ($t180 !== 1);
if ($t181) { break 1; }
$t182 = __loadI64($l19 + 408);
$l74 = \unpack('e', \pack('q', $t182))[1];
$t183 = __loadI328U($l18 + 3037);
$l74 = ($t183) ? $l74 : ($l69 + $l74);
$l61 = 1;
} while (false);
do {
$t184 = ($l22 === 0);
if ($t184) { break 1; }
$t185 = __loadI64($l14 + 8);
$t186 = !__ltu64($l23, $t185);
if ($t186) { break 10; }
$t187 = __loadI32($l14);
$l62 = ($l24 << (4 & 31)) & 0xFFFFFFFF;
$t188 = __loadI328U((($t187 + $l62) & 0xFFFFFFFF));
$t189 = $t188;
if ($t189) { continue 29; }
$t190 = __loadI64($l15 + 8);
$t191 = !__ltu64($l23, $t190);
if ($t191) { break 11; }
$t192 = __loadI32($l15);
$t193 = __loadI328U((($t192 + $l62) & 0xFFFFFFFF));
$t194 = $t193;
if ($t194) { continue 29; }
} while (false);
$t195 = __loadI328U($l18 + 1464);
$t196 = ($t195 !== 2);
if ($t196) { break 14; }
$t197 = __loadF64($l18 + 1456);
$l81 = $t197;
$t198 = (((int)(($l81 > (0.0)))) === 0);
if ($t198) { break 14; }
$t199 = __loadI64($l14 + 8);
$l66 = $t199;
$t200 = !__ltu64($l23, $l66);
if ($t200) { break 11; }
$t201 = __loadI32($l14);
$l62 = $t201;
$l63 = ($l24 << (4 & 31)) & 0xFFFFFFFF;
$t202 = __loadI328U((($l62 + $l63) & 0xFFFFFFFF));
$t203 = $t202;
if ($t203) { break 15; }
do {
$t204 = __loadI64($l14 + 16);
$t205 = (((int)(($t204 === 0))) === 0);
if ($t205) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l66);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l62);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
$t206 = __loadI32($l19 + 696);
$l62 = $t206;
$t207 = __loadI64($l19 + 704);
$l66 = $t207;
$t208 = __loadI64($l19 + 712);
__storeI64($l14 + 16, $t208);
__storeI64($l14 + 8, $l66);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l62);
} while (false);
$l62 = ($l62 + $l63) & 0xFFFFFFFF;
__storeF64($l62 + 8, $l81);
__storeI64($l62, 1);
$t209 = __loadI328U($l18 + 3037);
$t210 = $t209;
if ($t210) { break 15; }
$t211 = !__ltu64($l23, $l35);
if ($t211) { break 12; }
$l62 = ($l34 + (($l24 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t212 = __loadF64($l62);
$t213 = F152::run($t212, $l69);
__storeF64($l62, $t213);
break 15;
} while (false);
F48::run(928337649, 271);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 345);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 344);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 366);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 451);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F511::run(($l19 + 384) & 0xFFFFFFFF, ($l18 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
$t214 = __loadI64($l19 + 384);
$t215 = ($t214 !== 1);
if ($t215) { break 1; }
$t216 = __loadI64($l19 + 392);
$l81 = \unpack('e', \pack('q', $t216))[1];
$t217 = __loadI328U($l18 + 3037);
$l81 = ($t217) ? $l81 : ($l69 + $l81);
do {
$t218 = ($l61 === 0);
if ($t218) { break 1; }
$t219 = F157::run($l81, $l74);
$l81 = $t219;
} while (false);
do {
$t220 = ($l58 === 0);
if ($t220) { break 1; }
$t221 = F152::run($l81, $l80);
$l81 = $t221;
} while (false);
do {
$t222 = ($l22 === 0);
if ($t222) { break 1; }
$t223 = (((int)(($l81 >= (0.0)))) === 0);
if ($t223) { break 6; }
} while (false);
$t224 = __loadI64($l15 + 8);
$l66 = $t224;
$t225 = !__ltu64($l23, $l66);
if ($t225) { break 2; }
do {
do {
$t226 = __loadI32($l15);
$l62 = $t226;
$l63 = ($l24 << (4 & 31)) & 0xFFFFFFFF;
$l64 = ($l62 + $l63) & 0xFFFFFFFF;
$t227 = __loadI328U($l64);
$t228 = $t227;
if ($t228) { break 1; }
$l82 = 0.0;
break 2;
} while (false);
$t229 = __loadF64($l64 + 8);
$l82 = $t229;
} while (false);
$t230 = F152::run($l82, $l81);
$l81 = $t230;
do {
$t231 = __loadI64($l15 + 16);
$t232 = ($t231 !== 0);
if ($t232) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l66);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l62);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
$t233 = __loadI32($l19 + 696);
$l62 = $t233;
$t234 = __loadI64($l19 + 704);
$l66 = $t234;
$t235 = __loadI64($l19 + 712);
__storeI64($l15 + 16, $t235);
__storeI64($l15 + 8, $l66);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l62);
} while (false);
$l62 = ($l62 + $l63) & 0xFFFFFFFF;
__storeF64($l62 + 8, $l81);
__storeI64($l62, 1);
break 5;
} while (false);
F1580::run(($l19 + 368) & 0xFFFFFFFF, $l26, $l2);
$t236 = __loadI64($l19 + 368);
$t237 = ($t236 === 1);
if ($t237) { break 3; }
F1581::run(($l19 + 352) & 0xFFFFFFFF, $l26, $l2, 1246712);
$t238 = __loadI64($l19 + 352);
$t239 = ($t238 !== 1);
if ($t239) { break 4; }
$t240 = __loadI64($l19 + 360);
$l81 = \unpack('e', \pack('q', $t240))[1];
$t241 = __loadI328U($l18 + 3037);
$l81 = ($t241) ? $l81 : ($l69 + $l81);
do {
$t242 = ($l61 === 0);
if ($t242) { break 1; }
$t243 = F157::run($l81, $l74);
$l81 = $t243;
} while (false);
do {
$t244 = ($l58 === 0);
if ($t244) { break 1; }
$t245 = F152::run($l81, $l80);
$l81 = $t245;
} while (false);
do {
$t246 = ($l22 === 0);
if ($t246) { break 1; }
$t247 = (((int)(($l81 >= (0.0)))) === 0);
if ($t247) { break 5; }
} while (false);
$t248 = __loadI64($l15 + 8);
$l66 = $t248;
$t249 = !__ltu64($l23, $l66);
if ($t249) { break 2; }
do {
do {
$t250 = __loadI32($l15);
$l62 = $t250;
$l63 = ($l24 << (4 & 31)) & 0xFFFFFFFF;
$l64 = ($l62 + $l63) & 0xFFFFFFFF;
$t251 = __loadI328U($l64);
$t252 = $t251;
if ($t252) { break 1; }
$l82 = 0.0;
break 2;
} while (false);
$t253 = __loadF64($l64 + 8);
$l82 = $t253;
} while (false);
$t254 = F152::run($l82, $l81);
$l81 = $t254;
do {
$t255 = __loadI64($l15 + 16);
$t256 = ($t255 !== 0);
if ($t256) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l66);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l62);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
$t257 = __loadI32($l19 + 696);
$l62 = $t257;
$t258 = __loadI64($l19 + 704);
$l66 = $t258;
$t259 = __loadI64($l19 + 712);
__storeI64($l15 + 16, $t259);
__storeI64($l15 + 8, $l66);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l62);
} while (false);
$l62 = ($l62 + $l63) & 0xFFFFFFFF;
__storeF64($l62 + 8, $l81);
__storeI64($l62, 1);
break 4;
} while (false);
F48::run(928337649, 544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 639);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t260 = __loadI64($l14 + 8);
$l66 = $t260;
$t261 = __ltu64($l23, $l66);
if ($t261) { break 1; }
F48::run(928337649, 567);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t262 = __loadI32($l14);
$l62 = $t262;
$l63 = ($l24 << (4 & 31)) & 0xFFFFFFFF;
$t263 = __loadI328U((($l62 + $l63) & 0xFFFFFFFF));
$t264 = $t263;
if ($t264) { break 1; }
$t265 = __loadI64($l19 + 376);
$l70 = $t265;
do {
$t266 = __loadI64($l14 + 16);
$t267 = (((int)(($t266 === 0))) === 0);
if ($t267) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l66);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l62);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
$t268 = __loadI32($l19 + 696);
$l62 = $t268;
$t269 = __loadI64($l19 + 704);
$l66 = $t269;
$t270 = __loadI64($l19 + 712);
__storeI64($l14 + 16, $t270);
__storeI64($l14 + 8, $l66);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l62);
} while (false);
$l62 = ($l62 + $l63) & 0xFFFFFFFF;
__storeI64($l62 + 8, $l70);
__storeI64($l62, 1);
$t271 = __loadI328U($l18 + 3037);
$t272 = $t271;
if ($t272) { break 1; }
$t273 = !__ltu64($l23, $l35);
if ($t273) { break 2; }
$l62 = ($l34 + (($l24 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t274 = __loadF64($l62);
$t275 = F152::run($t274, $l69);
__storeF64($l62, $t275);
} while (false);
$t276 = $l22;
if ($t276) { continue 13; }
do {
$l62 = ($l43 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t277 = __loadI32($l62);
$t278 = $t277;
if ($t278) { break 1; }
__storeI32($l62, $l55);
__storeF64((($l44 + (($l24 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l69);
} while (false);
$t279 = ($l13 > 48);
if ($t279) { break 9; }
$t280 = !__ltu64($l77, $l20);
if ($t280) { break 9; }
$t281 = __loadI328U($l18 + 3035);
$t282 = ($t281 !== 14);
if ($t282) { break 9; }
$t283 = __loadI328U($l18 + 3036);
$t284 = $t283;
if ($t284) { break 9; }
$t285 = __loadI328U($l18 + 3055);
$t286 = $t285;
if ($t286) { break 9; }
$t287 = __loadI328U($l18 + 3053);
$t288 = $t287;
if ($t288) { break 9; }
$t289 = __loadI328U($l18 + 3067);
$t290 = $t289;
if ($t290) { break 9; }
$t291 = __loadI328U($l18 + 3062);
$t292 = $t291;
if ($t292) { break 9; }
$t293 = __loadI64($l0 + 576);
$t294 = ($t293 !== 0);
if ($t294) { break 9; }
$t295 = __loadI64($l0 + 704);
$t296 = ($t295 !== 0);
if ($t296) { break 9; }
$t297 = __loadI64($l0 + 1624);
$l66 = $t297;
$t298 = !__ltu64($l76, $l66);
if ($t298) { break 9; }
$t299 = __loadI32($l0 + 1616);
$l63 = $t299;
$t300 = __loadI32((((($l63 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l62 = $t300;
$t301 = ($l62 === 4294967295);
if ($t301) { break 9; }
$t302 = !__ltu64($l62, $l66);
if ($t302) { break 2; }
$l63 = ($l63 + (__mul32($l62, 28))) & 0xFFFFFFFF;
$t303 = __loadI32((($l63 + 8) & 0xFFFFFFFF));
$t304 = ($t303 !== 4294967295);
if ($t304) { break 9; }
$t305 = __loadI328U((($l63 + 26) & 0xFFFFFFFF));
$t306 = ($t305 !== 2);
if ($t306) { break 9; }
F814::run(($l19 + 328) & 0xFFFFFFFF, $l26, $l2);
$t307 = __loadI64($l19 + 344);
$l66 = $t307;
__storeI64($l19 + 3840, $l66);
$t308 = __loadI64($l19 + 336);
$l70 = $t308;
__storeI64($l19 + 3832, $l70);
$t309 = __loadI32($l19 + 332);
__storeI32($l19 + 3828, $t309);
$t310 = __loadI32($l19 + 328);
$l64 = $t310;
__storeI32($l19 + 3824, $l64);
$l63 = 1;
do {
do {
do {
$l83 = (int)(($l66 < -6917529027641081856));
$t311 = ((($l83) ? ((__shru64($l66, 56)) & 31) : $l70) !== 2);
if ($t311) { break 1; }
$l63 = ($l83) ? (($l19 + 3824) & 0xFFFFFFFF) : $l64;
$t312 = __loadI3216U($l63);
$t313 = ($t312 === 25716);
if ($t313) { break 2; }
$t314 = __loadI3216U($l63);
$l63 = (int)(($t314 !== 26740));
} while (false);
do {
$t315 = ($l66 < 1);
if ($t315) { break 1; }
F64::run(($l19 + 3824) & 0xFFFFFFFF);
} while (false);
$t316 = ($l63 === 0);
if ($t316) { break 2; }
break 11;
} while (false);
$t317 = ($l66 < 1);
if ($t317) { break 1; }
F64::run(($l19 + 3824) & 0xFFFFFFFF);
} while (false);
F474::run(($l19 + 304) & 0xFFFFFFFF, $l26, $l62);
$t318 = __loadI64($l19 + 320);
$l66 = $t318;
__storeI64($l19 + 4008, $l66);
$t319 = __loadI64($l19 + 312);
$l70 = $t319;
__storeI64($l19 + 4000, $l70);
$t320 = __loadI32($l19 + 308);
__storeI32($l19 + 3996, $t320);
$t321 = __loadI32($l19 + 304);
$l62 = $t321;
__storeI32($l19 + 3992, $l62);
do {
do {
$t322 = F1582::run(($l19 + 3992) & 0xFFFFFFFF);
$t323 = (($t322 & 1) === 0);
if ($t323) { break 1; }
$l63 = (int)(($l66 < -6917529027641081856));
$l59 = ($l63) ? ((__shru64($l66, 56)) & 31) : $l70;
$t324 = F1583::run(($l63) ? (($l19 + 3992) & 0xFFFFFFFF) : $l62, $l59);
$t325 = $t324 & 1;
if ($t325) { break 2; }
} while (false);
$t326 = ($l66 < 1);
if ($t326) { break 10; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$l2 = ($l21 + (($l55 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t327 = __loadI32($l2);
$l64 = $t327;
$t328 = ($l64 !== 4294967295);
if ($t328) { break 1; }
$t329 = __loadI32($l18 + 1952);
$t330 = __loadI64((($l18 + 1960) & 0xFFFFFFFF));
$t331 = __loadI3216U($l18 + 3012);
$t332 = __loadI328U($l18 + 3049);
$t333 = __loadF64($l18 + 2960);
$t334 = F1126::run($l1, $t329, $t330, $t331, $t332, $t333);
$l64 = $t334;
__storeI32($l2, $l64);
} while (false);
$l69 = 0.0;
$l60 = 0;
$t335 = F1584::run($l1, $l64, $l18, ($l19 + 3992) & 0xFFFFFFFF);
$l81 = $t335;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t336 = __loadI32($l19 + 3992);
$t337 = __loadI64($l19 + 4008);
$l68 = $t337;
$l83 = (int)(($l68 < -6917529027641081856));
$l62 = ($l83) ? (($l19 + 3992) & 0xFFFFFFFF) : $t336;
$l63 = ($l60 & 0xFFFFFFFF);
$l2 = ($l62 + $l63) & 0xFFFFFFFF;
$l66 = $l60;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = $l66;
$t338 = ($l59 === $l70);
if ($t338) { break 2; }
$l66 = __add64($l70, 1);
$t339 = __loadI328U($l2);
$l55 = $t339;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t340 = ($l55 !== 32);
if ($t340) { continue 1; }
break;
}
$t341 = __ltu64($l70, $l60);
if ($t341) { break 5; }
$t342 = __loadI64($l19 + 4000);
$l68 = ($l83) ? ((__shru64($l68, 56)) & 31) : $t342;
$t343 = __ltu64($l68, $l70);
if ($t343) { break 5; }
do {
$t344 = ($l60 === $l68);
if ($t344) { break 1; }
$t345 = __loadI328S((($l62 + $l63) & 0xFFFFFFFF));
$t346 = (__s32($t345) <= __s32(4294967231));
if ($t346) { break 7; }
} while (false);
__storeI64($l19 + 3984, -5764607523034234880);
__storeI32($l19 + 3972, 0);
__storeI64($l19 + 3976, __sub64($l70, $l60));
__storeI32($l19 + 3968, ($l62 + $l63) & 0xFFFFFFFF);
$l60 = $l66;
$t347 = F1584::run($l1, $l64, $l18, ($l19 + 3968) & 0xFFFFFFFF);
$l82 = $t347;
$t348 = ($l69 > $l82);
if ($t348) { continue 2; }
$l60 = $l66;
$t349 = ($l82 != $l82);
if ($t349) { continue 2; }
$l69 = (($l69 == $l82)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l82))[1]) & (\unpack('q', \pack('e', $l69))[1]))))[1]) : $l82;
$l60 = $l66;
continue 2;
} while (false);
break;
}
$t350 = ($l60 === 0);
if ($t350) { break 5; }
$t351 = __loadI64($l19 + 4000);
$l66 = ($l83) ? ((__shru64($l68, 56)) & 31) : $t351;
$t352 = !__ltu64($l66, $l60);
if ($t352) { break 6; }
F48::run(1278931429, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 587);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1278931429, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1278931429, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1278931429, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t353 = ($l68 < 1);
if ($t353) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
$l69 = 0.0;
$t354 = (((int)(($l81 >= (0.0)))) === 0);
if ($t354) { break 2; }
$l69 = $l81;
$t355 = ($l81 != (0.0));
if ($t355) { break 2; }
$l69 = 0.0;
break 2;
} while (false);
do {
$t356 = ($l66 === $l60);
if ($t356) { break 1; }
$t357 = __loadI328S((($l62 + $l63) & 0xFFFFFFFF));
$t358 = (__s32($t357) <= __s32(4294967231));
if ($t358) { break 3; }
} while (false);
__storeI64($l19 + 3960, -5764607523034234880);
__storeI32($l19 + 3948, 0);
__storeI64($l19 + 3952, __sub64($l66, $l60));
__storeI32($l19 + 3944, ($l62 + $l63) & 0xFFFFFFFF);
$t359 = F1584::run($l1, $l64, $l18, ($l19 + 3944) & 0xFFFFFFFF);
$l82 = $t359;
do {
$t360 = __loadI64($l19 + 4008);
$t361 = ($t360 < 1);
if ($t361) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
$t362 = ($l69 > $l82);
if ($t362) { break 1; }
$t363 = ($l82 != $l82);
if ($t363) { break 1; }
do {
$t364 = ($l69 == $l82);
if ($t364) { break 1; }
$l69 = $l82;
break 2;
} while (false);
$l69 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l82))[1]) & (\unpack('q', \pack('e', $l69))[1]))))[1];
} while (false);
F142::run(($l19 + 696) & 0xFFFFFFFF, $l18, 0.0);
F143::run(($l19 + 3904) & 0xFFFFFFFF, $l18);
F510::run(($l19 + 3864) & 0xFFFFFFFF, $l18, 0.0);
$t365 = __loadF64($l19 + 720);
$t366 = __loadF64($l19 + 704);
$t367 = __loadF64($l19 + 3928);
$l82 = ($t365 + $t366) + $t367;
$t368 = __loadF64($l19 + 3912);
$l84 = $t368;
$l85 = 0.0;
do {
$t369 = __loadF64($l19 + 3888);
$l86 = $t369;
$t370 = (((int)(($l86 >= (0.0)))) === 0);
if ($t370) { break 1; }
$l85 = $l86;
$t371 = ($l86 != (0.0));
if ($t371) { break 1; }
$l85 = 0.0;
} while (false);
$l84 = $l82 + $l84;
do {
do {
$t372 = __loadF64($l19 + 3872);
$l82 = $t372;
$t373 = (((int)(($l82 >= (0.0)))) === 0);
if ($t373) { break 1; }
$t374 = ($l82 != (0.0));
if ($t374) { break 2; }
} while (false);
$l82 = 0.0;
} while (false);
$t375 = $l69 + $l84;
$l69 = $l85 + $l82;
$l82 = $t375 + $l69;
do {
do {
$t376 = (((int)(($l81 >= (0.0)))) === 0);
if ($t376) { break 1; }
$t377 = ($l81 != (0.0));
if ($t377) { break 2; }
} while (false);
$l81 = 0.0;
} while (false);
__storeI328($l33 + 16, 0);
__storeI64($l33 + 8, 0);
__storeI64($l33, 0);
__storeF64($l19 + 536, $l82);
__storeF64($l19 + 544, $l69 + ($l84 + $l81));
break 3;
} while (false);
F52::run(1278931429, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1585::run(($l19 + 536) & 0xFFFFFFFF, $l0, $l1, $l2, $l13, 1);
} while (false);
do {
do {
$t378 = ($l56 === 0);
if ($t378) { break 1; }
$t379 = __loadF64($l19 + 536);
$t380 = F152::run(0.0, $l72 + ($t379 - $l71));
$l69 = $t380;
break 2;
} while (false);
$l81 = 0.0;
$l69 = 0.0;
do {
$t381 = ($l57 === 0);
if ($t381) { break 1; }
$l69 = 0.0;
$t382 = $l24;
if ($t382) { break 1; }
$t383 = F152::run(0.0, ($l10 - $l78) * (0.5));
$l69 = $t383;
} while (false);
$l82 = ($l57) ? $l75 : (0.0);
do {
$t384 = ($l57 === 0);
if ($t384) { break 1; }
$t385 = __ltu64((__add64($l23, 1)), $l36);
if ($t385) { break 1; }
$t386 = F152::run(0.0, ($l11 - $l79) * (0.5));
$l81 = $t386;
} while (false);
$t387 = __loadF64($l19 + 536);
$t388 = F152::run(0.0, $t387 - $l82);
$l69 = $l81 + ($l69 + $t388);
} while (false);
$l69 = (($l69 <= (0.0))) ? $l69 : ((\ceil((($l69 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
$t389 = ($l56 === 0);
if ($t389) { break 1; }
$t390 = __loadF64($l19 + 544);
$l72 = $l72 + ($t390 - $l71);
break 2;
} while (false);
$l71 = 0.0;
$l72 = 0.0;
do {
$t391 = ($l57 === 0);
if ($t391) { break 1; }
$l72 = 0.0;
$t392 = $l24;
if ($t392) { break 1; }
$t393 = F152::run(0.0, ($l10 - $l78) * (0.5));
$l72 = $t393;
} while (false);
$l75 = ($l57) ? $l75 : (0.0);
do {
$t394 = ($l57 === 0);
if ($t394) { break 1; }
$t395 = __ltu64((__add64($l23, 1)), $l36);
if ($t395) { break 1; }
$t396 = F152::run(0.0, ($l11 - $l79) * (0.5));
$l71 = $t396;
} while (false);
$t397 = __loadF64($l19 + 544);
$l72 = $l71 + ($l72 + ($t397 - $l75));
} while (false);
$t398 = F152::run($l69, $l72);
$l72 = $t398;
$l72 = (($l72 <= (0.0))) ? $l72 : ((\ceil((($l72 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
do {
$t399 = ($l58 === 0);
if ($t399) { break 1; }
$t400 = F152::run($l69, $l80);
$l69 = $t400;
$t401 = F152::run($l72, $l80);
$l72 = $t401;
$t402 = ($l61 === 0);
if ($t402) { break 3; }
$t403 = F152::run($l80, $l74);
$l74 = $t403;
break 2;
} while (false);
$t404 = ($l61 === 0);
if ($t404) { break 2; }
} while (false);
$t405 = F157::run($l69, $l74);
$l69 = $t405;
$t406 = F157::run($l72, $l74);
$l72 = $t406;
} while (false);
$l2 = ($l24 << (3 & 31)) & 0xFFFFFFFF;
$l18 = ($l32 + $l2) & 0xFFFFFFFF;
$t407 = __loadF64($l18);
$t408 = F152::run($t407, $l69);
__storeF64($l18, $t408);
do {
$t409 = !__ltu64($l23, $l31);
if ($t409) { break 1; }
$l18 = ($l30 + $l2) & 0xFFFFFFFF;
$t410 = __loadF64($l18);
$t411 = F152::run($t410, $l72);
__storeF64($l18, $t411);
continue 4;
} while (false);
F48::run(928337649, 878);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F888::run(($l19 + 608) & 0xFFFFFFFF, $l0, $l1, $l2, $l13);
} while (false);
$l72 = 0.0;
do {
do {
$t412 = (($l8 & 1) === 0);
if ($t412) { break 1; }
$t413 = __loadI328U($l12);
$t414 = ($t413 === 0);
if ($t414) { break 1; }
do {
$t415 = !__ltu64((__add64($l49, $l60)), $l49);
if ($t415) { break 1; }
F45::run(928337649, 164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t416 = __loadI64($l12 + 64);
$l70 = $t416;
$l73 = __add64($l70, 1);
$t417 = ($l73 === 0);
if ($t417) { break 13; }
$t418 = __loadI64($l12 + 56);
$l66 = $t418;
$l59 = __add64($l48, ((__ltu64($l47, $l59)) ? $l47 : $l59));
$l67 = (__ltu64($l66, $l59)) ? $l66 : $l59;
$l71 = 0.0;
$l72 = 0.0;
$l65 = $l49;
$l66 = $l65;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = (__ltu64($l67, $l65)) ? $l65 : $l67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t419 = ($l60 === $l66);
if ($t419) { break 2; }
do {
$t420 = __ltu64($l70, $l23);
if ($t420) { break 1; }
F20::run(($l19 + 160) & 0xFFFFFFFF, $l66, 0, $l73, 0);
$t421 = __loadI64($l19 + 168);
$t422 = (((int)(($t421 === 0))) === 0);
if ($t422) { break 6; }
$t423 = __loadI64($l19 + 160);
$l68 = $t423;
$l59 = __add64($l68, $l23);
$t424 = __ltu64($l59, $l68);
if ($t424) { break 8; }
$t425 = __loadI64($l12 + 40);
$t426 = !__ltu64($l59, $t425);
if ($t426) { break 9; }
$t427 = __loadI32($l12 + 32);
$t428 = F891::run(($t427 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t429 = F152::run($l72, $t428);
$l72 = $t429;
} while (false);
$l66 = __add64($l66, 1);
$t430 = !__ltu64($l23, $l70);
if ($t430) { continue 1; }
break;
}
F20::run(($l19 + 144) & 0xFFFFFFFF, $l65, 0, $l73, 0);
$t431 = __loadI64($l19 + 152);
$t432 = (((int)(($t431 === 0))) === 0);
if ($t432) { break 8; }
$t433 = __loadI64($l19 + 144);
$l59 = $t433;
$l60 = __add64($l59, $l23);
$t434 = __ltu64($l60, $l59);
if ($t434) { break 9; }
$l59 = __add64($l60, 1);
$t435 = ($l59 === 0);
if ($t435) { break 10; }
$t436 = __loadI64($l12 + 40);
$t437 = !__ltu64($l59, $t436);
if ($t437) { break 11; }
$t438 = __loadI32($l12 + 32);
$t439 = F891::run(($t438 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t440 = F152::run($l71, $t439);
$l71 = $t440;
$l65 = $l66;
continue 2;
} while (false);
break;
}
$l72 = ($l71 + $l72) * (0.5);
} while (false);
$l2 = ($l24 << (3 & 31)) & 0xFFFFFFFF;
$l18 = ($l32 + $l2) & 0xFFFFFFFF;
$t441 = __loadF64($l18);
$t442 = __loadF64($l19 + 608);
$l69 = $t442;
$l71 = $l72 + $l69;
$t443 = F152::run($t441, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l18, $t443);
$t444 = !__ltu64($l23, $l31);
if ($t444) { break 9; }
$l18 = ($l30 + $l2) & 0xFFFFFFFF;
$t445 = __loadF64($l18);
$t446 = __loadF64($l19 + 616);
$t447 = F152::run($l69, $t446);
$l72 = $l72 + $t447;
$t448 = F152::run($t445, (($l72 <= (0.0))) ? $l72 : ((\ceil((($l72 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l18, $t448);
continue 2;
} while (false);
break;
}
F45::run(928337649, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t449 = $l22;
if ($t449) { break 1; }
$t450 = !__ltu64(127, $l41);
if ($t450) { break 1; }
$t451 = __loadI64($l37);
$l23 = $t451;
$t452 = ($l23 === 0);
if ($t452) { break 1; }
$l70 = (__ltu64($l23, $l36)) ? $l23 : $l36;
$l23 = 0;
$l52 = 40;
$l55 = $l43;
$l56 = $l44;
$l2 = $l32;
$l24 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t453 = ($l70 === $l23);
if ($t453) { break 2; }
do {
do {
$t454 = __loadI32($l0 + 3368);
$l18 = ($t454 + $l52) & 0xFFFFFFFF;
$t455 = __loadI64((($l18 + 4294967272) & 0xFFFFFFFF));
$l66 = $t455;
$t456 = __loadI64((($l18 + 4294967264) & 0xFFFFFFFF));
$l58 = (int)((((($l66 < -6917529027641081856)) ? ((__shru64($l66, 56)) & 31) : $t456) === 0));
$t457 = ($l58 === 0);
if ($t457) { break 1; }
$t458 = __loadI64($l18);
$l66 = $t458;
$t459 = __loadI64((($l18 + 4294967288) & 0xFFFFFFFF));
$t460 = (((($l66 < -6917529027641081856)) ? ((__shru64($l66, 56)) & 31) : $t459) === 0);
if ($t460) { break 2; }
} while (false);
$t461 = __loadI64($l0 + 264);
$t462 = __loadI32($l55);
$l57 = $t462;
$t463 = !__ltu64($l57, $t461);
if ($t463) { break 4; }
$t464 = __loadI32($l0 + 256);
$l57 = ($t464 + (__mul32($l57, 3128))) & 0xFFFFFFFF;
$t465 = __loadF64($l56);
$l72 = $t465;
do {
$t466 = $l58;
if ($t466) { break 1; }
F1501::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l18 + 4294967256) & 0xFFFFFFFF, $l57);
$t467 = __loadF64($l2);
$t468 = __loadF64($l19 + 696);
$l71 = $l72 + $t468;
$t469 = F152::run($t467, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l2, $t469);
$t470 = !__ltu64($l23, $l31);
if ($t470) { break 6; }
$t471 = __loadF64($l24);
$t472 = __loadF64($l19 + 704);
$l71 = $l72 + $t472;
$t473 = F152::run($t471, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l24, $t473);
} while (false);
$t474 = __loadI64($l18);
$l66 = $t474;
$t475 = __loadI64((($l18 + 4294967288) & 0xFFFFFFFF));
$t476 = (((($l66 < -6917529027641081856)) ? ((__shru64($l66, 56)) & 31) : $t475) === 0);
if ($t476) { break 1; }
F1501::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l18 + 4294967280) & 0xFFFFFFFF, $l57);
$t477 = __loadF64($l2);
$t478 = __loadF64($l19 + 696);
$l71 = $l72 + $t478;
$t479 = F152::run($t477, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l2, $t479);
$t480 = !__ltu64($l23, $l31);
if ($t480) { break 6; }
$t481 = __loadF64($l24);
$t482 = __loadF64($l19 + 704);
$l72 = $l72 + $t482;
$t483 = F152::run($t481, (($l72 <= (0.0))) ? $l72 : ((\ceil((($l72 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l24, $t483);
} while (false);
$l23 = __add64($l23, 1);
$l52 = ($l52 + 48) & 0xFFFFFFFF;
$l55 = ($l55 + 4) & 0xFFFFFFFF;
$l56 = ($l56 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t484 = $l42;
if ($t484) { break 1; }
F85::run($l44);
F85::run($l43);
} while (false);
$l23 = __add64($l39, $l41);
$t485 = __ltu64($l23, $l39);
if ($t485) { break 4; }
$l39 = $l23;
continue 8;
} while (false);
F48::run(928337649, 920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 962);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 999);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1011);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l47 = __add64($l47, -1);
$l48 = __add64($l48, 1);
$l23 = $l50;
continue 1;
}
} while (false);
break;
}
$t486 = ($l20 === 0);
if ($t486) { break 2; }
} while (false);
F85::run($l21);
} while (false);
do {
do {
do {
$t487 = __loadI64($l19 + 656);
$l60 = $t487;
$t488 = ($l60 === 0);
if ($t488) { break 1; }
$t489 = __loadI32($l19 + 648);
$l52 = $t489;
$l24 = $l52;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t490 = ($l23 !== $l60);
if ($t490) { break 1; }
$t491 = __loadI64($l0 + 1424);
$l65 = $t491;
$t492 = __loadI32($l17);
$l4 = $t492;
$t493 = __loadI64($l17 + 8);
$l49 = $t493;
$t494 = __loadI64($l16 + 8);
$l36 = $t494;
$t495 = __loadI64($l0 + 264);
$l63 = ($t495 & 0xFFFFFFFF);
$l55 = $l9 & 1;
$l59 = 0;
break 2;
} while (false);
$l18 = ($l52 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t496 = __loadI64($l18 + 22);
__storeI64($l19 + 504, $t496);
$t497 = __loadI64($l18 + 30);
__storeI64($l19 + 512, $t497);
$t498 = __loadI64($l18 + 38);
__storeI64($l19 + 520, $t498);
$t499 = __loadI3216U($l18 + 46);
__storeI3216($l19 + 528, $t499);
$l66 = __add64($l23, 1);
$t500 = __loadI32($l18 + 16);
$l55 = $t500;
$t501 = __loadI64($l18 + 8);
$l70 = $t501;
$l56 = ($l70 & 0xFFFFFFFF);
$t502 = __loadI64($l18);
$l54 = $t502;
$l57 = ($l54 & 0xFFFFFFFF);
$l58 = ((__shru64($l70, 32)) & 0xFFFFFFFF);
$l61 = ((__shru64($l54, 32)) & 0xFFFFFFFF);
$t503 = __loadI3216U($l18 + 20);
$l62 = $t503;
$l2 = $l62 & 65535;
$l18 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t504 = (((int)(($l23 === 0))) === 0);
if ($t504) { break 1; }
$l23 = 0;
break 4;
} while (false);
$t505 = __loadI3216U((($l18 + 20) & 0xFFFFFFFF));
$t506 = ($t505 <= $l2);
if ($t506) { break 3; }
__copy($__bloodpdfEngineM, ($l18 + 48) & 0xFFFFFFFF, $l18, 48);
$l23 = __add64($l23, -1);
$l18 = ($l18 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t507 = ($l59 === $l60);
if ($t507) { break 1; }
$l18 = 0;
do {
$t508 = __loadI32($l19 + 648);
$l2 = ($t508 + (__mul32((($l59 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t509 = __loadI32($l2);
$l24 = $t509;
$t510 = !__ltu64($l24, $l65);
if ($t510) { break 1; }
$t511 = __loadI32($l0 + 1416);
$t512 = __loadI32((($t511 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t512;
} while (false);
$t513 = ($l18 < $l63);
if ($t513) { break 2; }
F48::run(928337649, 1100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t514 = __loadI32($l16);
$l32 = $t514;
$t515 = __loadI64($l19 + 656);
$l67 = $t515;
$l22 = $l8 & 1;
$l73 = 0;
do {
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
do {
do {
$t516 = ($l73 === $l67);
if ($t516) { break 1; }
$l2 = 0;
do {
$t517 = __loadI32($l19 + 648);
$l18 = ($t517 + (__mul32((($l73 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t518 = __loadI32($l18);
$l62 = $t518;
$t519 = !__ltu64($l62, $l65);
if ($t519) { break 1; }
$t520 = __loadI32($l0 + 1416);
$t521 = __loadI32((($t520 + (($l62 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t521;
} while (false);
$t522 = ($l2 < $l63);
if ($t522) { break 2; }
F48::run(928337649, 1293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t523 = __loadI64($l19 + 664);
$t524 = (((int)(($t523 === 0))) === 0);
if ($t524) { break 22; }
break 23;
} while (false);
$t525 = __loadI6416U($l18 + 20);
$t526 = __loadI32($l18 + 4);
$l52 = $t526;
$l66 = $l52;
$l23 = __add64($t525, $l66);
$l60 = (__ltu64($l23, $l36)) ? $l23 : $l36;
$t527 = __loadI64($l18 + 40);
$l23 = $t527;
$t528 = __loadI64($l18 + 32);
$l51 = $t528;
$t529 = __loadI32($l0 + 256);
$l57 = ($t529 + (__mul32($l2, 3128))) & 0xFFFFFFFF;
F142::run(($l19 + 472) & 0xFFFFFFFF, $l57, $l6);
$t530 = __loadF64($l57 + 2744);
$t531 = __loadI328U((($l57 + 2756) & 0xFFFFFFFF));
$t532 = F887::run($t530, $t531);
$t533 = __loadF64($l57 + 2712);
$t534 = __loadI328U((($l57 + 2724) & 0xFFFFFFFF));
$t535 = F887::run($t533, $t534);
$l71 = $t532 + $t535;
$l18 = 0;
$l81 = 0.0;
do {
do {
$t536 = $l22;
if ($t536) { break 1; }
$l75 = 0.0;
$l72 = $l71;
break 2;
} while (false);
$l75 = $l71 * (0.5);
do {
$t537 = __loadI328U($l12);
$t538 = $t537;
if ($t538) { break 1; }
$l72 = $l75;
break 2;
} while (false);
do {
$l23 = __add64($l51, $l23);
$t539 = !__ltu64($l23, $l51);
if ($t539) { break 1; }
F45::run(928337649, 1335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t540 = __loadI64($l12 + 64);
$l70 = $t540;
$l53 = __add64($l70, 1);
$t541 = ($l53 === 0);
if ($t541) { break 1; }
$t542 = __loadI64($l12 + 56);
$l54 = $t542;
$l23 = (__ltu64($l23, $l54)) ? $l23 : $l54;
$l59 = (__ltu64($l23, $l51)) ? $l51 : $l23;
$l69 = 0.0;
$l23 = $l51;
$l72 = 0.0;
break 2;
} while (false);
F45::run(928337649, 1342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t543 = ($l59 === $l23);
if ($t543) { break 2; }
do {
$t544 = __ltu64($l70, $l66);
if ($t544) { break 1; }
F20::run(($l19 + 112) & 0xFFFFFFFF, $l23, 0, $l53, 0);
$t545 = __loadI64($l19 + 120);
$t546 = (((int)(($t545 === 0))) === 0);
if ($t546) { break 14; }
$t547 = __loadI64($l19 + 112);
$l68 = $t547;
$l54 = __add64($l68, $l66);
$t548 = __ltu64($l54, $l68);
if ($t548) { break 13; }
$t549 = __loadI64($l12 + 40);
$t550 = !__ltu64($l54, $t549);
if ($t550) { break 12; }
$t551 = __loadI32($l12 + 32);
$t552 = F891::run(($t551 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t553 = F152::run($l72, $t552);
$l72 = $t553;
} while (false);
$l23 = __add64($l23, 1);
$t554 = __ltu64($l70, $l60);
if ($t554) { continue 1; }
F20::run(($l19 + 96) & 0xFFFFFFFF, $l51, 0, $l53, 0);
$t555 = __loadI64($l19 + 104);
$t556 = (((int)(($t555 === 0))) === 0);
if ($t556) { break 10; }
$t557 = __loadI64($l19 + 96);
$l68 = $t557;
$l54 = __add64($l68, $l60);
$t558 = __ltu64($l54, $l68);
if ($t558) { break 9; }
$t559 = __loadI64($l12 + 40);
$t560 = !__ltu64($l54, $t559);
if ($t560) { break 8; }
$t561 = __loadI32($l12 + 32);
$t562 = F891::run(($t561 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t563 = F152::run($l69, $t562);
$l69 = $t563;
$l51 = $l23;
continue 1;
}
} while (false);
$l72 = ($l69 + $l72) * (0.5);
$l18 = 1;
} while (false);
$t564 = __loadF64($l19 + 480);
$l69 = $t564;
$t565 = __loadF64($l19 + 496);
$l74 = $t565;
do {
$t566 = !__ltu64((__add64($l66, 1)), $l60);
if ($t566) { break 1; }
$l23 = __sub64($l60, $l66);
$l70 = __add64($l23, -1);
$t567 = __ltu64($l23, $l70);
if ($t567) { break 5; }
$l81 = $l7 * (__u64tof($l70));
} while (false);
$l73 = __add64($l73, 1);
$l82 = $l72 + ($l74 + $l69);
do {
do {
$t568 = (($l9 & 1) === 0);
if ($t568) { break 1; }
$t569 = __loadI328U($l57 + 1464);
$t570 = ($t569 === 2);
if ($t570) { continue 3; }
F511::run(($l19 + 32) & 0xFFFFFFFF, ($l57 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
$t571 = __loadI64($l19 + 32);
$t572 = ($t571 !== 1);
if ($t572) { break 1; }
$t573 = __loadI64($l19 + 40);
$l23 = $t573;
break 2;
} while (false);
F1580::run(($l19 + 16) & 0xFFFFFFFF, $l26, $l62);
$t574 = __loadI64($l19 + 16);
$t575 = ($t574 !== 0);
if ($t575) { continue 4; }
F1581::run($l19, $l26, $l62, 1246712);
$t576 = __loadI64($l19);
$t577 = ($t576 !== 1);
if ($t577) { continue 4; }
$t578 = __loadI64($l19 + 8);
$l23 = $t578;
} while (false);
$l72 = \unpack('e', \pack('q', $l23))[1];
$t579 = __loadI328U($l57 + 3037);
$t580 = F152::run(0.0, (($t579) ? $l72 : ($l82 + $l72)) - $l81);
$l72 = $t580;
$l23 = __sub64($l60, $l66);
$t581 = __ltu64($l60, $l23);
if ($t581) { break 5; }
$t582 = ($l23 === 0);
if ($t582) { continue 3; }
$l70 = (__ltu64($l66, $l60)) ? $l60 : $l66;
$l72 = __fdiv($l72, (__u64tof($l23)));
$t583 = __loadI32($l14);
$l24 = $t583;
$t584 = __loadI32($l15);
$l52 = $t584;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t585 = __loadI64($l14 + 8);
$l23 = $t585;
$l54 = (__ltu64($l23, $l66)) ? $l66 : $l23;
$l2 = ($l66 & 0xFFFFFFFF);
$l18 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t586 = __loadI64($l15 + 8);
$l59 = $t586;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t587 = ($l70 === $l66);
if ($t587) { continue 5; }
$t588 = ($l54 === $l66);
if ($t588) { break 6; }
$l23 = __add64($l66, 1);
do {
do {
$t589 = __loadI328U((($l24 + $l18) & 0xFFFFFFFF));
$t590 = $t589;
if ($t590) { break 1; }
$t591 = !__ltu64($l66, $l59);
if ($t591) { break 6; }
$t592 = __loadI328U((($l52 + $l18) & 0xFFFFFFFF));
$t593 = ($t592 === 0);
if ($t593) { break 2; }
} while (false);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l66 = $l23;
continue 2;
} while (false);
break;
}
do {
$t594 = __loadI64($l15 + 16);
$t595 = ($t594 !== 0);
if ($t595) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l59);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l52);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l59, $l59, 1856675299);
$t596 = __loadI32($l19 + 696);
$l52 = $t596;
$t597 = __loadI64($l19 + 704);
$l66 = $t597;
$t598 = __loadI64($l19 + 712);
__storeI64($l15 + 16, $t598);
__storeI64($l15 + 8, $l66);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l52);
} while (false);
$l18 = ($l52 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l18 + 8, $l72);
__storeI64($l18, 1);
$l66 = $l23;
continue 1;
}
} while (false);
F1585::run(($l19 + 696) & 0xFFFFFFFF, $l0, $l1, $l62, $l13, 1);
$l59 = (__ltu64($l66, $l49)) ? $l49 : $l66;
$l8 = (int)(__ltu64($l66, $l60));
$l70 = ($l8) ? $l60 : $l66;
$l79 = 0.0;
$t599 = __loadF64($l19 + 696);
$l72 = ($l18) ? ($l71 - $l72) : $l75;
$t600 = F152::run(0.0, ($t599 - $l72) - $l81);
$l11 = $t600;
$t601 = __loadF64($l19 + 704);
$t602 = F152::run($l11, ($t601 - $l72) - $l81);
$l10 = $t602;
$t603 = __loadI64($l14 + 8);
$l47 = $t603;
$l54 = (__ltu64($l66, $l47)) ? $l47 : $l66;
$t604 = __loadI32($l15);
$l56 = $t604;
$t605 = __loadI64($l15 + 8);
$l68 = $t605;
$t606 = __loadI32($l14);
$l55 = $t606;
$l51 = 0;
$l18 = ($l52 << (3 & 31)) & 0xFFFFFFFF;
$l58 = ($l32 + $l18) & 0xFFFFFFFF;
$l2 = $l58;
$l61 = ($l4 + $l18) & 0xFFFFFFFF;
$l24 = $l61;
$l64 = ($l52 << (4 & 31)) & 0xFFFFFFFF;
$l18 = $l64;
$l23 = $l66;
$l78 = 0.0;
$l53 = 0;
$l75 = 0.0;
$l74 = 0.0;
$l69 = 0.0;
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
do {
do {
do {
do {
do {
do {
do {
do {
$t607 = ($l70 === $l23);
if ($t607) { break 1; }
$t608 = ($l59 === $l23);
if ($t608) { break 2; }
$t609 = ($l54 === $l23);
if ($t609) { break 3; }
$t610 = __loadF64($l2);
$l72 = $t610;
$t611 = __loadF64($l24);
$l71 = $t611;
do {
$l52 = ($l55 + $l18) & 0xFFFFFFFF;
$t612 = __loadI328U($l52);
$t613 = ($t612 !== 1);
if ($t613) { break 1; }
$t614 = __loadF64((($l52 + 8) & 0xFFFFFFFF));
$t615 = F152::run($l72, $l6 * (__fdiv($t614, (100.0))));
$l80 = $t615;
break 25;
} while (false);
do {
$t616 = __ltu64($l23, $l68);
if ($t616) { break 1; }
F48::run(928337649, 1623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l52 = ($l56 + $l18) & 0xFFFFFFFF;
$t617 = __loadI328U($l52);
$t618 = ($t617 === 1);
if ($t618) { break 23; }
$l78 = $l78 + $l71;
$l53 = __add64($l53, 1);
$l80 = $l71;
break 24;
} while (false);
$t619 = (((int)(($l11 > $l69))) === 0);
if ($t619) { break 8; }
$l71 = $l11 - $l69;
$t620 = ($l53 === 0);
if ($t620) { break 7; }
$l18 = ($l55 + $l64) & 0xFFFFFFFF;
$l2 = ($l56 + $l64) & 0xFFFFFFFF;
$l69 = __fdiv($l71, (__u64tof($l53)));
$l52 = $l61;
$l24 = $l58;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t621 = ($l70 === $l23);
if ($t621) { break 9; }
$t622 = ($l54 === $l23);
if ($t622) { break 4; }
do {
$t623 = __loadI328U($l18);
$t624 = $t623;
if ($t624) { break 1; }
$t625 = !__ltu64($l23, $l68);
if ($t625) { break 6; }
$t626 = __loadI328U($l2);
$t627 = $t626;
if ($t627) { break 1; }
$l72 = $l69;
do {
$t628 = (((int)(($l78 > (0.001)))) === 0);
if ($t628) { break 1; }
$t629 = !__ltu64($l23, $l49);
if ($t629) { break 8; }
$t630 = __loadF64($l52);
$l72 = $l71 * (__fdiv($t630, $l78));
} while (false);
$t631 = !__ltu64($l23, $l36);
if ($t631) { break 8; }
$t632 = __loadF64($l24);
__storeF64($l24, $l72 + $t632);
} while (false);
$l23 = __add64($l23, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l52 = ($l52 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(928337649, 1600);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1605);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1687);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1691);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1702);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1715);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t633 = ($l51 === 0);
if ($t633) { break 1; }
$l18 = ($l55 + $l64) & 0xFFFFFFFF;
$l2 = ($l56 + $l64) & 0xFFFFFFFF;
$l80 = __fdiv($l71, (__u64tof($l51)));
$l24 = $l58;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t634 = ($l70 === $l23);
if ($t634) { break 6; }
$t635 = ($l54 === $l23);
if ($t635) { break 3; }
do {
$t636 = __loadI328U($l18);
$t637 = $t636;
if ($t637) { break 1; }
$t638 = !__ltu64($l23, $l68);
if ($t638) { break 5; }
$t639 = __loadI328U($l2);
$t640 = ($t639 !== 1);
if ($t640) { break 1; }
$t641 = __loadF64($l24);
$l72 = $t641;
$l69 = $l80;
do {
$t642 = (((int)(($l79 > (0.001)))) === 0);
if ($t642) { break 1; }
$t643 = __loadF64((($l2 + 8) & 0xFFFFFFFF));
$t644 = F152::run($l72, $t643);
$l69 = $l71 * (__fdiv($t644, $l79));
} while (false);
__storeF64($l24, $l69 + $l72);
} while (false);
$l23 = __add64($l23, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t645 = $l8;
if ($t645) { break 3; }
break 5;
} while (false);
F48::run(928337649, 1729);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1734);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = __sub64($l60, $l66);
$l72 = __fdiv($l71, (__u64tof($l23)));
$l18 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t646 = ($l23 === 0);
if ($t646) { break 2; }
$t647 = __loadF64($l18);
__storeF64($l18, $l72 + $t647);
$l23 = __add64($l23, -1);
$l18 = ($l18 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t648 = (((int)(($l10 > $l74))) === 0);
if ($t648) { break 1; }
$l71 = $l10 - $l74;
do {
$t649 = ($l53 === 0);
if ($t649) { break 1; }
$l18 = ($l55 + $l64) & 0xFFFFFFFF;
$l2 = ($l56 + $l64) & 0xFFFFFFFF;
$l69 = __fdiv($l71, (__u64tof($l53)));
$l24 = $l61;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t650 = ($l70 === $l23);
if ($t650) { break 3; }
$t651 = ($l54 === $l23);
if ($t651) { break 4; }
do {
$t652 = __loadI328U($l18);
$t653 = $t652;
if ($t653) { break 1; }
$t654 = !__ltu64($l23, $l68);
if ($t654) { break 6; }
$t655 = __loadI328U($l2);
$t656 = $t655;
if ($t656) { break 1; }
$l72 = $l69;
do {
$t657 = (((int)(($l78 > (0.001)))) === 0);
if ($t657) { break 1; }
$t658 = !__ltu64($l23, $l49);
if ($t658) { break 8; }
$t659 = __loadF64($l24);
$l72 = $l71 * (__fdiv($t659, $l78));
} while (false);
$t660 = !__ltu64($l23, $l49);
if ($t660) { break 8; }
$t661 = __loadF64($l24);
__storeF64($l24, $l72 + $t661);
} while (false);
$l23 = __add64($l23, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t662 = ($l51 === 0);
if ($t662) { break 1; }
$l18 = ($l55 + $l64) & 0xFFFFFFFF;
$l2 = ($l56 + $l64) & 0xFFFFFFFF;
$l69 = __fdiv($l71, (__u64tof($l51)));
$l24 = $l61;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t663 = ($l70 === $l23);
if ($t663) { break 2; }
$t664 = ($l54 === $l23);
if ($t664) { break 7; }
do {
$t665 = __loadI328U($l18);
$t666 = $t665;
if ($t666) { break 1; }
$t667 = !__ltu64($l23, $l68);
if ($t667) { break 9; }
$t668 = __loadI328U($l2);
$t669 = ($t668 !== 1);
if ($t669) { break 1; }
$l72 = $l69;
do {
$t670 = (((int)(($l79 > (0.001)))) === 0);
if ($t670) { break 1; }
$t671 = __loadF64($l58);
$t672 = __loadF64((($l2 + 8) & 0xFFFFFFFF));
$t673 = F152::run($t671, $t672);
$l72 = $l71 * (__fdiv($t673, $l79));
} while (false);
$t674 = !__ltu64($l23, $l49);
if ($t674) { break 10; }
$t675 = __loadF64($l24);
__storeF64($l24, $l72 + $t675);
} while (false);
$l23 = __add64($l23, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l58 = ($l58 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t676 = __loadI328U($l57 + 1464);
$t677 = ($t676 === 2);
if ($t677) { continue 17; }
F511::run(($l19 + 80) & 0xFFFFFFFF, ($l57 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
$t678 = __loadI64($l19 + 80);
$t679 = ($t678 !== 1);
if ($t679) { break 1; }
$t680 = __loadI64($l19 + 88);
$l23 = $t680;
break 2;
} while (false);
F1580::run(($l19 + 64) & 0xFFFFFFFF, $l26, $l62);
$t681 = __loadI64($l19 + 64);
$t682 = ($t681 !== 0);
if ($t682) { continue 18; }
F1581::run(($l19 + 48) & 0xFFFFFFFF, $l26, $l62, 1246712);
$t683 = __loadI64($l19 + 48);
$t684 = ($t683 !== 1);
if ($t684) { continue 18; }
$t685 = __loadI64($l19 + 56);
$l23 = $t685;
} while (false);
$l72 = \unpack('e', \pack('q', $l23))[1];
$t686 = __loadI328U($l57 + 3037);
$t687 = F152::run(0.0, (($t686) ? $l72 : ($l82 + $l72)) - $l81);
$l72 = $t687;
$t688 = (((int)(($l72 > ($l75 + (0.001))))) === 0);
if ($t688) { continue 17; }
$l69 = $l72 - $l75;
do {
$t689 = ($l53 === 0);
if ($t689) { break 1; }
$l18 = ($l55 + $l64) & 0xFFFFFFFF;
$l2 = ($l56 + $l64) & 0xFFFFFFFF;
$l71 = __fdiv($l69, (__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t690 = ($l70 === $l66);
if ($t690) { continue 19; }
$t691 = ($l54 === $l66);
if ($t691) { break 10; }
do {
$t692 = __loadI328U($l18);
$t693 = $t692;
if ($t693) { break 1; }
$t694 = !__ltu64($l66, $l68);
if ($t694) { break 12; }
$t695 = __loadI328U($l2);
$t696 = $t695;
if ($t696) { break 1; }
$l72 = $l71;
do {
$t697 = (((int)(($l78 > (0.001)))) === 0);
if ($t697) { break 1; }
$t698 = !__ltu64($l66, $l49);
if ($t698) { break 14; }
$t699 = __loadF64($l61);
$l72 = $l69 * (__fdiv($t699, $l78));
} while (false);
$t700 = !__ltu64($l66, $l49);
if ($t700) { break 14; }
$t701 = __loadF64($l61);
__storeF64($l61, $l72 + $t701);
} while (false);
$l66 = __add64($l66, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l61 = ($l61 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t702 = ($l51 === 0);
if ($t702) { continue 17; }
$l72 = __fdiv($l69, (__u64tof($l51)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = (__ltu64($l47, $l66)) ? $l66 : $l47;
$l2 = ($l66 & 0xFFFFFFFF);
$l18 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t703 = ($l70 === $l66);
if ($t703) { continue 20; }
$t704 = ($l54 === $l66);
if ($t704) { break 15; }
$l23 = __add64($l66, 1);
do {
do {
$t705 = __loadI328U((($l55 + $l18) & 0xFFFFFFFF));
$t706 = $t705;
if ($t706) { break 1; }
$t707 = !__ltu64($l66, $l68);
if ($t707) { break 2; }
$l24 = ($l56 + $l18) & 0xFFFFFFFF;
$t708 = __loadI328U($l24);
$t709 = ($t708 === 1);
if ($t709) { break 4; }
} while (false);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l66 = $l23;
continue 2;
} while (false);
break;
}
F48::run(928337649, 2022);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t710 = __loadF64($l24 + 8);
$l71 = $t710;
$l74 = $l72;
do {
$t711 = (((int)(($l79 > (0.001)))) === 0);
if ($t711) { break 1; }
$t712 = __loadF64((($l32 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t713 = F152::run($t712, $l71);
$l74 = $l69 * (__fdiv($t713, $l79));
} while (false);
$l71 = $l71 + $l74;
do {
$t714 = __loadI64($l15 + 16);
$t715 = ($t714 !== 0);
if ($t715) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l56);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$t716 = __loadI32($l19 + 696);
$l56 = $t716;
$t717 = __loadI64($l19 + 704);
$l66 = $t717;
$t718 = __loadI64($l19 + 712);
__storeI64($l15 + 16, $t718);
__storeI64($l15 + 8, $l66);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l56);
} while (false);
$l18 = ($l56 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l18 + 8, $l71);
__storeI64($l18, 1);
$t719 = __loadI64($l15 + 8);
$l68 = $t719;
$t720 = __loadI64($l14 + 8);
$l47 = $t720;
$l66 = $l23;
continue 1;
}
} while (false);
F48::run(928337649, 1811);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1815);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1826);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1839);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1853);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1858);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1886);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1975);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1979);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 2003);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 2017);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = __add64($l51, 1);
$t721 = __loadF64((($l52 + 8) & 0xFFFFFFFF));
$t722 = F152::run($l72, $t721);
$l80 = $t722;
$l79 = $l79 + $l80;
} while (false);
$l69 = $l69 + $l72;
$l74 = $l74 + $l71;
$l23 = __add64($l23, 1);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l75 = $l75 + $l80;
continue 1;
}
} while (false);
break;
}
F48::run(928337649, 1529);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1525);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1362);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1366);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t723 = __loadI6416U($l2 + 20);
$t724 = __loadI6432U($l2 + 4);
$l23 = $t724;
$l66 = __add64($t723, $l23);
$l66 = (__ltu64($l66, $l36)) ? $l66 : $l36;
$l59 = __add64($l59, 1);
do {
do {
do {
$t725 = __loadI32($l0 + 256);
$l18 = ($t725 + (__mul32($l18, 3128))) & 0xFFFFFFFF;
$t726 = __loadI328U((($l18 + 1464) & 0xFFFFFFFF));
$t727 = $t726;
if ($t727 === 0) { break 2; } elseif ($t727 === 1) { continue 4; } elseif ($t727 === 2) { break 1; } else { continue 4; }
} while (false);
$t728 = __loadF64((($l18 + 1456) & 0xFFFFFFFF));
$l71 = $t728;
$t729 = ($l71 > (0.0));
if ($t729) { break 2; }
continue 3;
} while (false);
F1580::run(($l19 + 128) & 0xFFFFFFFF, $l26, $l24);
$t730 = __loadI64($l19 + 128);
$t731 = ($t730 !== 1);
if ($t731) { continue 2; }
$t732 = __loadF64($l19 + 136);
$l71 = $t732;
} while (false);
do {
do {
do {
$t733 = $l55;
if ($t733) { break 1; }
$l70 = (__ltu64($l23, $l66)) ? $l66 : $l23;
$t734 = __loadI64($l14 + 8);
$l68 = $t734;
$l54 = (__ltu64($l23, $l68)) ? $l68 : $l23;
$t735 = __loadI32($l14);
$l52 = $t735;
$l53 = 0;
$l69 = 0.0;
$l66 = $l23;
$l72 = 0.0;
break 2;
} while (false);
$l54 = __sub64($l66, $l23);
$t736 = __ltu64($l66, $l54);
if ($t736) { break 2; }
$t737 = ($l54 === 0);
if ($t737) { continue 3; }
$l70 = (__ltu64($l23, $l66)) ? $l66 : $l23;
$l72 = __fdiv($l71, (__u64tof($l54)));
$t738 = __loadI32($l15);
$l52 = $t738;
$t739 = __loadI32($l14);
$l24 = $t739;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t740 = __loadI64($l14 + 8);
$l53 = $t740;
$l54 = (__ltu64($l53, $l23)) ? $l23 : $l53;
$l2 = ($l23 & 0xFFFFFFFF);
$l18 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t741 = __loadI64($l15 + 8);
$l68 = $t741;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t742 = ($l70 === $l23);
if ($t742) { continue 5; }
$t743 = ($l54 === $l23);
if ($t743) { break 6; }
$l66 = __add64($l23, 1);
do {
do {
$t744 = __loadI328U((($l24 + $l18) & 0xFFFFFFFF));
$t745 = $t744;
if ($t745) { break 1; }
$t746 = !__ltu64($l23, $l68);
if ($t746) { break 9; }
$t747 = __loadI328U((($l52 + $l18) & 0xFFFFFFFF));
$t748 = ($t747 === 0);
if ($t748) { break 2; }
} while (false);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l23 = $l66;
continue 2;
} while (false);
break;
}
do {
$t749 = __loadI64($l14 + 16);
$t750 = ($t749 !== 0);
if ($t750) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l53);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l24);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l53, $l53, 1856675299);
$t751 = __loadI32($l19 + 696);
$l24 = $t751;
$t752 = __loadI64($l19 + 704);
$l23 = $t752;
$t753 = __loadI64($l19 + 712);
__storeI64($l14 + 16, $t753);
__storeI64($l14 + 8, $l23);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l24);
} while (false);
$l18 = ($l24 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l18 + 8, $l72);
__storeI64($l18, 1);
$l23 = $l66;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l66 & 0xFFFFFFFF);
$l18 = ($l52 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t754 = ($l70 === $l66);
if ($t754) { break 3; }
$t755 = ($l54 === $l66);
if ($t755) { break 8; }
do {
$t756 = __loadI328U($l18);
$t757 = ($t756 !== 1);
if ($t757) { break 1; }
$l66 = __add64($l66, 1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t758 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$l72 = $l72 + $t758;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t759 = !__ltu64($l66, $l49);
if ($t759) { break 1; }
$l66 = __add64($l66, 1);
$l53 = __add64($l53, 1);
$t760 = __loadF64((($l4 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l69 = $l69 + $t760;
continue 2;
} while (false);
break;
}
F48::run(928337649, 1204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t761 = (((int)(($l71 > ($l72 + (0.001))))) === 0);
if ($t761) { continue 2; }
$t762 = ($l53 === 0);
if ($t762) { continue 2; }
$l74 = $l71 - $l72;
$l71 = __fdiv($l74, (__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = (__ltu64($l68, $l23)) ? $l23 : $l68;
$l18 = ($l23 & 0xFFFFFFFF);
$l2 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l18 = ($l52 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l66 = $l23;
$t763 = ($l70 === $l66);
if ($t763) { continue 4; }
$t764 = ($l54 === $l66);
if ($t764) { break 8; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l23 = __add64($l66, 1);
$t765 = __loadI328U($l18);
$l24 = $t765;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$t766 = $l24;
if ($t766) { continue 1; }
break;
}
$l72 = $l71;
do {
$t767 = (((int)(($l69 > (0.001)))) === 0);
if ($t767) { break 1; }
$t768 = !__ltu64($l66, $l49);
if ($t768) { break 9; }
$t769 = __loadF64((($l4 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l74 * (__fdiv($t769, $l69));
} while (false);
do {
$t770 = __loadI64($l14 + 16);
$t771 = ($t770 !== 0);
if ($t771) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l52);
F893::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$t772 = __loadI32($l19 + 696);
$l52 = $t772;
$t773 = __loadI64($l19 + 704);
$l66 = $t773;
$t774 = __loadI64($l19 + 712);
__storeI64($l14 + 16, $t774);
__storeI64($l14 + 8, $l66);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l52);
} while (false);
$l18 = ($l52 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l18 + 8, $l72);
__storeI64($l18, 1);
$t775 = __loadI64($l14 + 8);
$l68 = $t775;
continue 1;
}
} while (false);
break;
}
F45::run(928337649, 1141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = ($l52 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI3216($l18 + 20, $l62);
$t776 = __loadI64($l19 + 504);
__storeI64($l18 + 22, $t776);
$t777 = __loadI64($l19 + 512);
__storeI64($l18 + 30, $t777);
$t778 = __loadI64($l19 + 520);
__storeI64($l18 + 38, $t778);
$t779 = __loadI3216U($l19 + 528);
__storeI3216($l18 + 46, $t779);
__storeI32($l18 + 16, $l55);
__storeI64($l18, $l57 | ($l61 << (32 & 63)));
__storeI64($l18 + 8, $l56 | ($l58 << (32 & 63)));
$l24 = ($l24 + 48) & 0xFFFFFFFF;
$l23 = $l66;
continue 1;
}
} while (false);
$t780 = __loadI64($l19 + 664);
$t781 = ($t780 === 0);
if ($t781) { break 2; }
} while (false);
$t782 = __loadI6432U($l19 + 648);
F85::run($t782);
} while (false);
$__bloodpdfEngineG0 = ($l19 + 4016) & 0xFFFFFFFF;
}
}
