<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F893 {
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
$t3 = F295::run($l20, 24, 1856675299);
$l21 = ($t3 & 0xFFFFFFFF);
$l24 = $l21;
$l23 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI32($l24, 4294967295);
__storeI64((($l24 + 8) & 0xFFFFFFFF), 0);
__storeI64((($l24 + 16) & 0xFFFFFFFF), 0);
$l24 = ($l24 + 24) & 0xFFFFFFFF;
$l23 = __add64($l23, -1);
$t4 = (((int)(($l23 === 0))) === 0);
if ($t4) { continue 1; }
break;
}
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
$l18 = ($l25 + (__mul32((($l38 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l18;
$t11 = ($l3 === $l38);
if ($t11) { break 2; }
$l18 = ($l24 + 40) & 0xFFFFFFFF;
$l38 = __add64($l38, 1);
$t12 = __loadI64($l24);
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
$t19 = __loadI32((($l24 + 4294967288) & 0xFFFFFFFF));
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
$l24 = ($t25 + (__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t26 = __loadI32($l24 + 4);
$l2 = $t26;
$l23 = $l2;
$t27 = !__ltu64($l23, $l36);
if ($t27) { continue 1; }
$t28 = __loadI328U($l24 + 25);
$l55 = $t28;
$t29 = __loadI32($l24 + 16);
$l56 = $t29;
$t30 = __loadI32($l24 + 12);
$l57 = $t30;
$t31 = __loadI32($l24);
$l18 = $t31;
$t32 = __loadI3216U($l24 + 22);
$l58 = $t32;
$l59 = $l58 & 65535;
$l60 = (__ltu64($l51, $l59)) ? $l51 : $l59;
do {
$t33 = __loadI3216U($l24 + 20);
$l61 = $t33;
$t34 = (($l61 & 65535) === 1);
if ($t34) { break 1; }
$t35 = __loadI3216U($l24 + 26);
$l62 = $t35;
$t36 = __loadI328U($l24 + 24);
$l63 = $t36;
$t37 = __loadI32($l24 + 8);
$l64 = $t37;
$t38 = F74::run(($l19 + 648) & 0xFFFFFFFF, 48, 1856675299);
$l24 = $t38;
__storeI64($l24 + 40, $l60);
__storeI64($l24 + 32, $l49);
__storeI3216($l24 + 26, $l62);
__storeI328($l24 + 25, $l55);
__storeI328($l24 + 24, $l63);
__storeI3216($l24 + 22, $l58);
__storeI3216($l24 + 20, $l61);
__storeI32($l24 + 16, $l56);
__storeI32($l24 + 12, $l57);
__storeI32($l24 + 8, $l64);
__storeI32($l24 + 4, $l2);
__storeI32($l24, $l18);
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
$l18 = ($l4 + (((($l70 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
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
$t44 = __loadI32($l18);
$l24 = $t44;
$t45 = (__s32($l24) >= __s32(4294967295));
if ($t45) { break 1; }
$l55 = $l24 & 1073741823;
F885::run(($l19 + 200) & 0xFFFFFFFF, $l0, $l55, (int)((($l24 & 1073741824) === 0)));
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
$l24 = ($t50 + (__mul32((($l66 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t51 = __loadI32($l24 + 2144);
$t52 = __loadI64($l24 + 2152);
$l66 = $t52;
F823::run(($l19 + 176) & 0xFFFFFFFF, $l0, $l24, (($l66 === 0)) ? 1298624 : $t51, $l66, $l55);
$t53 = __loadI64($l19 + 192);
__storeI64($l19 + 3960, $t53);
$t54 = __loadI64($l19 + 184);
__storeI64($l19 + 3952, $t54);
$t55 = __loadI64($l19 + 176);
__storeI64($l19 + 3944, $t55);
F1581::run(($l19 + 3904) & 0xFFFFFFFF, $l1, $l24, ($l19 + 3944) & 0xFFFFFFFF);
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
$t61 = __loadI328U($l24 + 3035);
$t62 = F1132::run($t61);
$l24 = $t62 & 1;
$l69 = ($l24) ? $l75 : (0.0);
$l74 = ($l24) ? $l75 : $l74;
break 13;
} while (false);
$t63 = __loadI64($l0 + 1624);
$l73 = $l24;
$t64 = !__ltu64($l73, $t63);
if ($t64) { break 6; }
$t65 = __loadI32($l0 + 1616);
$t66 = __loadI328U((((($t65 + (__mul32($l24, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t67 = ($t66 + 4294967295) & 0xFFFFFFFF;
if ($t67 === 0) { break 4; } elseif ($t67 === 1) { break 2; } else { break 1; }
} while (false);
$l66 = __add64($l66, 1);
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F485::run(($l19 + 264) & 0xFFFFFFFF, $l26, $l24);
$t68 = __loadI64($l19 + 264);
$l73 = $t68;
$t69 = (($l73 & 255) === 1);
if ($t69) { break 7; }
$t70 = __loadI64($l0 + 264);
$t71 = ($t70 === 0);
if ($t71) { break 4; }
$t72 = __loadI32($l0 + 256);
$l18 = $t72;
break 8;
} while (false);
$l18 = 0;
do {
$t73 = __loadI64($l0 + 1424);
$t74 = !__ltu64($l73, $t73);
if ($t74) { break 1; }
$t75 = __loadI32($l0 + 1416);
$t76 = __loadI32((($t75 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t76;
} while (false);
$t77 = __loadI64($l0 + 264);
$t78 = !__ltu64($l18, $t77);
if ($t78) { break 4; }
$t79 = __loadI32($l0 + 256);
$l55 = $t79;
F816::run(($l19 + 280) & 0xFFFFFFFF, $l26, $l24);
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
$l55 = ((($l55 + (__mul32($l18, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
$t84 = __loadI328U($l55);
$t85 = F1132::run($t84);
$t86 = (($t85 & 1) === 0);
if ($t86) { break 1; }
$t87 = ($l66 >= 1);
if ($t87) { break 2; }
break 4;
} while (false);
$l18 = (int)(($l66 < -6917529027641081856));
$l73 = __add64((($l18) ? ((__shru64($l66, 56)) & 31) : $l73), -2);
$t88 = __ltu64(1, $l73);
if ($t88) { break 2; }
do {
do {
$t89 = ($l73 & 0xFFFFFFFF);
if ($t89 === 0) { break 1; } elseif ($t89 === 1) { break 2; } else { break 1; }
} while (false);
$t90 = __loadI3216U((($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l56));
$t91 = ($t90 !== 29282);
if ($t91) { break 3; }
$t92 = ($l66 >= 1);
if ($t92) { break 2; }
break 4;
} while (false);
$t93 = F21::run(($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l56, 1053963, 3);
$t94 = $t93;
if ($t94) { break 2; }
$t95 = ($l66 < 1);
if ($t95) { break 3; }
} while (false);
F64::run(($l19 + 3968) & 0xFFFFFFFF);
break 2;
} while (false);
$t96 = F1158::run(($l19 + 3968) & 0xFFFFFFFF);
$l56 = $t96;
do {
$t97 = ($l66 < 1);
if ($t97) { break 1; }
F64::run(($l19 + 3968) & 0xFFFFFFFF);
} while (false);
$l18 = 0;
$t98 = (($l56 & 1) === 0);
if ($t98) { break 2; }
} while (false);
$t99 = __loadI328U($l55);
$l18 = (int)(($t99 !== 0));
} while (false);
$t100 = $l28;
if ($t100) { break 5; }
F889::run(($l19 + 3824) & 0xFFFFFFFF, $l0, $l1, $l24, $l27);
$t101 = __loadF64($l19 + 3824);
$t102 = F152::run($l72, $t101);
$l72 = $t102;
$t103 = __loadF64($l19 + 3832);
$l74 = $t103;
$l75 = $l69 + $l74;
$l69 = ($l18) ? $l75 : (0.0);
$l74 = ($l18) ? $l75 : $l74;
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
$l18 = 0;
do {
$t105 = __loadI64($l0 + 1424);
$l73 = __shru64($l73, 32);
$t106 = !__ltu64($l73, $t105);
if ($t106) { break 1; }
$t107 = __loadI32($l0 + 1416);
$t108 = __loadI32((($t107 + (((($l73 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t108;
} while (false);
do {
$t109 = __loadI64($l0 + 264);
$t110 = __ltu64($l18, $t109);
if ($t110) { break 1; }
F48::run(49552460, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t111 = __loadI32($l0 + 256);
$l18 = ($t111 + (__mul32($l18, 3128))) & 0xFFFFFFFF;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 696) & 0xFFFFFFFF, $l18, 3128);
F135::run(($l19 + 696) & 0xFFFFFFFF);
$t112 = __loadI328U($l19 + 3751);
$l18 = $t112;
F474::run(($l19 + 240) & 0xFFFFFFFF, $l26, $l24);
$t113 = __loadI64($l19 + 256);
__storeI64($l19 + 688, $t113);
$t114 = __loadI64($l19 + 248);
__storeI64($l19 + 680, $t114);
$t115 = __loadI64($l19 + 240);
__storeI64($l19 + 672, $t115);
F1582::run(($l19 + 216) & 0xFFFFFFFF, ($l19 + 672) & 0xFFFFFFFF, $l18, (int)(($l66 === $l65)), (int)(($l70 === $l67)));
$t116 = __loadI64($l19 + 232);
$l66 = $t116;
$t117 = __loadI64($l19 + 224);
$l73 = $t117;
$t118 = __loadI32($l19 + 220);
$l24 = $t118;
$t119 = __loadI32($l19 + 216);
$l18 = $t119;
do {
$t120 = __loadI64($l19 + 688);
$t121 = ($t120 < 1);
if ($t121) { break 1; }
F64::run(($l19 + 672) & 0xFFFFFFFF);
} while (false);
__storeI64($l19 + 4008, $l66);
__storeI64($l19 + 4000, $l73);
__storeI32($l19 + 3996, $l24);
__storeI32($l19 + 3992, $l18);
F1179::run(($l19 + 3864) & 0xFFFFFFFF, $l1, ($l19 + 3992) & 0xFFFFFFFF, ($l19 + 696) & 0xFFFFFFFF);
do {
$t122 = __loadI64($l19 + 4008);
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
F807::run(($l19 + 696) & 0xFFFFFFFF);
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
$l76 = $l18;
$t129 = !__ltu64($l76, $t128);
if ($t129) { break 1; }
$t130 = __loadI32($l0 + 1416);
$t131 = __loadI32((($t130 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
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
$l24 = ($t134 + (__mul32($l55, 3128))) & 0xFFFFFFFF;
F142::run(($l19 + 576) & 0xFFFFFFFF, $l24, $l6);
$t135 = __loadF64($l24 + 2744);
$t136 = __loadI328U((($l24 + 2756) & 0xFFFFFFFF));
$t137 = F888::run($t135, $t136);
$l78 = $t137;
$t138 = __loadF64($l24 + 2712);
$t139 = __loadI328U((($l24 + 2724) & 0xFFFFFFFF));
$t140 = F888::run($t138, $t139);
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
F45::run(928337649, 316);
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
$t157 = F892::run(($t156 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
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
$t168 = F892::run(($t167 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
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
$t172 = __loadI328U($l24 + 1512);
$t173 = ($t172 !== 2);
if ($t173) { break 1; }
$l80 = 0.0;
break 2;
} while (false);
F511::run(($l19 + 416) & 0xFFFFFFFF, ($l24 + 1496) & 0xFFFFFFFF, $l6);
$l80 = 0.0;
$t174 = __loadI64($l19 + 416);
$t175 = ($t174 !== 1);
if ($t175) { break 1; }
$t176 = __loadI64($l19 + 424);
$l80 = \unpack('e', \pack('q', $t176))[1];
$t177 = __loadI328U($l24 + 3037);
$l80 = ($t177) ? $l80 : ($l69 + $l80);
$l58 = 1;
} while (false);
$l61 = 0;
do {
$t178 = __loadI328U($l24 + 1536);
$t179 = ($t178 === 2);
if ($t179) { break 1; }
F511::run(($l19 + 400) & 0xFFFFFFFF, ($l24 + 1520) & 0xFFFFFFFF, $l6);
$t180 = __loadI64($l19 + 400);
$t181 = ($t180 !== 1);
if ($t181) { break 1; }
$t182 = __loadI64($l19 + 408);
$l74 = \unpack('e', \pack('q', $t182))[1];
$t183 = __loadI328U($l24 + 3037);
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
$l62 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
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
$t195 = __loadI328U($l24 + 1464);
$t196 = ($t195 !== 2);
if ($t196) { break 14; }
$t197 = __loadF64($l24 + 1456);
$l81 = $t197;
$t198 = (((int)(($l81 > (0.0)))) === 0);
if ($t198) { break 14; }
$t199 = __loadI64($l14 + 8);
$l66 = $t199;
$t200 = !__ltu64($l23, $l66);
if ($t200) { break 11; }
$t201 = __loadI32($l14);
$l62 = $t201;
$l63 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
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
F894::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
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
$t209 = __loadI328U($l24 + 3037);
$t210 = $t209;
if ($t210) { break 15; }
$t211 = !__ltu64($l23, $l35);
if ($t211) { break 12; }
$l62 = ($l34 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t212 = __loadF64($l62);
$t213 = F152::run($t212, $l69);
__storeF64($l62, $t213);
break 15;
} while (false);
F48::run(928337649, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 347);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 450);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 454);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 475);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 497);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 323);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F511::run(($l19 + 384) & 0xFFFFFFFF, ($l24 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
$t214 = __loadI64($l19 + 384);
$t215 = ($t214 !== 1);
if ($t215) { break 1; }
$t216 = __loadI64($l19 + 392);
$l81 = \unpack('e', \pack('q', $t216))[1];
$t217 = __loadI328U($l24 + 3037);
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
$l63 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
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
F894::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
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
F1583::run(($l19 + 368) & 0xFFFFFFFF, $l26, $l18);
$t236 = __loadI64($l19 + 368);
$t237 = ($t236 === 1);
if ($t237) { break 3; }
F1584::run(($l19 + 352) & 0xFFFFFFFF, $l26, $l18, 1246968);
$t238 = __loadI64($l19 + 352);
$t239 = ($t238 !== 1);
if ($t239) { break 4; }
$t240 = __loadI64($l19 + 360);
$l81 = \unpack('e', \pack('q', $t240))[1];
$t241 = __loadI328U($l24 + 3037);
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
$l63 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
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
F894::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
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
F48::run(928337649, 547);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 642);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t260 = __loadI64($l14 + 8);
$l66 = $t260;
$t261 = __ltu64($l23, $l66);
if ($t261) { break 1; }
F48::run(928337649, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t262 = __loadI32($l14);
$l62 = $t262;
$l63 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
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
F894::run(($l19 + 696) & 0xFFFFFFFF, $l66, $l66, 1856675299);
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
$t271 = __loadI328U($l24 + 3037);
$t272 = $t271;
if ($t272) { break 1; }
$t273 = !__ltu64($l23, $l35);
if ($t273) { break 2; }
$l62 = ($l34 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t274 = __loadF64($l62);
$t275 = F152::run($t274, $l69);
__storeF64($l62, $t275);
} while (false);
$t276 = $l22;
if ($t276) { continue 13; }
do {
$l62 = ($l43 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t277 = __loadI32($l62);
$t278 = $t277;
if ($t278) { break 1; }
__storeI32($l62, $l55);
__storeF64((($l44 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l69);
} while (false);
$t279 = ($l13 > 48);
if ($t279) { break 9; }
$t280 = !__ltu64($l77, $l20);
if ($t280) { break 9; }
$t281 = __loadI328U($l24 + 3035);
$t282 = ($t281 !== 14);
if ($t282) { break 9; }
$t283 = __loadI328U($l24 + 3036);
$t284 = $t283;
if ($t284) { break 9; }
$t285 = __loadI328U($l24 + 3055);
$t286 = $t285;
if ($t286) { break 9; }
$t287 = __loadI328U($l24 + 3053);
$t288 = $t287;
if ($t288) { break 9; }
$t289 = __loadI328U($l24 + 3067);
$t290 = $t289;
if ($t290) { break 9; }
$t291 = __loadI328U($l24 + 3062);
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
$t300 = __loadI32((((($l63 + (__mul32($l18, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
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
F816::run(($l19 + 328) & 0xFFFFFFFF, $l26, $l18);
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
$t322 = F1585::run(($l19 + 3992) & 0xFFFFFFFF);
$t323 = (($t322 & 1) === 0);
if ($t323) { break 1; }
$l63 = (int)(($l66 < -6917529027641081856));
$l59 = ($l63) ? ((__shru64($l66, 56)) & 31) : $l70;
$t324 = F1586::run(($l63) ? (($l19 + 3992) & 0xFFFFFFFF) : $l62, $l59);
$t325 = $t324 & 1;
if ($t325) { break 2; }
} while (false);
$t326 = ($l66 < 1);
if ($t326) { break 10; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
break 10;
} while (false);
do {
do {
$l18 = ($l21 + (__mul32($l55, 24))) & 0xFFFFFFFF;
$t327 = __loadI32($l18);
$l64 = $t327;
$t328 = ($l64 === 4294967295);
if ($t328) { break 1; }
$t329 = __loadF64($l18 + 16);
$l84 = $t329;
$t330 = __loadF64($l18 + 8);
$l82 = $t330;
break 2;
} while (false);
$t331 = __loadI32($l24 + 1952);
$t332 = __loadI64((($l24 + 1960) & 0xFFFFFFFF));
$t333 = __loadI3216U($l24 + 3012);
$t334 = __loadI328U($l24 + 3049);
$t335 = __loadF64($l24 + 2960);
$t336 = F1102::run($l1, $t331, $t332, $t333, $t334, $t335);
$l64 = $t336;
F142::run(($l19 + 696) & 0xFFFFFFFF, $l24, 0.0);
F143::run(($l19 + 3904) & 0xFFFFFFFF, $l24);
F510::run(($l19 + 3864) & 0xFFFFFFFF, $l24, 0.0);
$t337 = __loadF64($l19 + 720);
$t338 = __loadF64($l19 + 704);
$t339 = __loadF64($l19 + 3928);
$l69 = ($t337 + $t338) + $t339;
$l81 = 0.0;
do {
$t340 = __loadF64($l19 + 3888);
$l82 = $t340;
$t341 = (((int)(($l82 >= (0.0)))) === 0);
if ($t341) { break 1; }
$l81 = $l82;
$t342 = ($l82 != (0.0));
if ($t342) { break 1; }
$l81 = 0.0;
} while (false);
$t343 = __loadF64($l19 + 3912);
$l82 = $l69 + $t343;
do {
do {
$t344 = __loadF64($l19 + 3872);
$l69 = $t344;
$t345 = (((int)(($l69 >= (0.0)))) === 0);
if ($t345) { break 1; }
$t346 = ($l69 != (0.0));
if ($t346) { break 2; }
} while (false);
$l69 = 0.0;
} while (false);
__storeF64($l18 + 8, $l82);
__storeI32($l18, $l64);
$l84 = $l81 + $l69;
__storeF64($l18 + 16, $l84);
} while (false);
$l69 = 0.0;
$l60 = 0;
$t347 = F1587::run($l1, $l64, $l24, ($l19 + 3992) & 0xFFFFFFFF);
$l81 = $t347;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t348 = __loadI32($l19 + 3992);
$t349 = __loadI64($l19 + 4008);
$l68 = $t349;
$l83 = (int)(($l68 < -6917529027641081856));
$l62 = ($l83) ? (($l19 + 3992) & 0xFFFFFFFF) : $t348;
$l63 = ($l60 & 0xFFFFFFFF);
$l18 = ($l62 + $l63) & 0xFFFFFFFF;
$l66 = $l60;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = $l66;
$t350 = ($l59 === $l70);
if ($t350) { break 2; }
$l66 = __add64($l70, 1);
$t351 = __loadI328U($l18);
$l55 = $t351;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t352 = ($l55 !== 32);
if ($t352) { continue 1; }
break;
}
$t353 = __ltu64($l70, $l60);
if ($t353) { break 5; }
$t354 = __loadI64($l19 + 4000);
$l68 = ($l83) ? ((__shru64($l68, 56)) & 31) : $t354;
$t355 = __ltu64($l68, $l70);
if ($t355) { break 5; }
do {
$t356 = ($l60 === $l68);
if ($t356) { break 1; }
$t357 = __loadI328S((($l62 + $l63) & 0xFFFFFFFF));
$t358 = (__s32($t357) <= __s32(4294967231));
if ($t358) { break 7; }
} while (false);
__storeI64($l19 + 3984, -5764607523034234880);
__storeI32($l19 + 3972, 0);
__storeI64($l19 + 3976, __sub64($l70, $l60));
__storeI32($l19 + 3968, ($l62 + $l63) & 0xFFFFFFFF);
$l60 = $l66;
$t359 = F1587::run($l1, $l64, $l24, ($l19 + 3968) & 0xFFFFFFFF);
$l85 = $t359;
$t360 = ($l69 > $l85);
if ($t360) { continue 2; }
$l60 = $l66;
$t361 = ($l85 != $l85);
if ($t361) { continue 2; }
$l69 = (($l69 == $l85)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l85))[1]) & (\unpack('q', \pack('e', $l69))[1]))))[1]) : $l85;
$l60 = $l66;
continue 2;
} while (false);
break;
}
$t362 = ($l60 === 0);
if ($t362) { break 5; }
$t363 = __loadI64($l19 + 4000);
$l66 = ($l83) ? ((__shru64($l68, 56)) & 31) : $t363;
$t364 = !__ltu64($l66, $l60);
if ($t364) { break 6; }
F48::run(1278931429, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 590);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1278931429, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1278931429, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1278931429, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t365 = ($l68 < 1);
if ($t365) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
$l69 = 0.0;
$t366 = (((int)(($l81 >= (0.0)))) === 0);
if ($t366) { break 2; }
$l69 = $l81;
$t367 = ($l81 != (0.0));
if ($t367) { break 2; }
$l69 = 0.0;
break 2;
} while (false);
do {
$t368 = ($l66 === $l60);
if ($t368) { break 1; }
$t369 = __loadI328S((($l62 + $l63) & 0xFFFFFFFF));
$t370 = (__s32($t369) <= __s32(4294967231));
if ($t370) { break 3; }
} while (false);
__storeI64($l19 + 3960, -5764607523034234880);
__storeI32($l19 + 3948, 0);
__storeI64($l19 + 3952, __sub64($l66, $l60));
__storeI32($l19 + 3944, ($l62 + $l63) & 0xFFFFFFFF);
$t371 = F1587::run($l1, $l64, $l24, ($l19 + 3944) & 0xFFFFFFFF);
$l85 = $t371;
do {
$t372 = __loadI64($l19 + 4008);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
$t374 = ($l69 > $l85);
if ($t374) { break 1; }
$t375 = ($l85 != $l85);
if ($t375) { break 1; }
do {
$t376 = ($l69 == $l85);
if ($t376) { break 1; }
$l69 = $l85;
break 2;
} while (false);
$l69 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l85))[1]) & (\unpack('q', \pack('e', $l69))[1]))))[1];
} while (false);
$l69 = $l84 + ($l82 + $l69);
do {
do {
$t377 = (((int)(($l81 >= (0.0)))) === 0);
if ($t377) { break 1; }
$t378 = ($l81 != (0.0));
if ($t378) { break 2; }
} while (false);
$l81 = 0.0;
} while (false);
__storeI328($l33 + 16, 0);
__storeI64($l33 + 8, 0);
__storeI64($l33, 0);
__storeF64($l19 + 536, $l69);
__storeF64($l19 + 544, $l84 + ($l82 + $l81));
break 3;
} while (false);
F52::run(1278931429, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1203::run(($l19 + 536) & 0xFFFFFFFF, $l0, $l1, $l18, $l13, 1);
} while (false);
do {
do {
$t379 = ($l56 === 0);
if ($t379) { break 1; }
$t380 = __loadF64($l19 + 536);
$t381 = F152::run(0.0, $l72 + ($t380 - $l71));
$l69 = $t381;
break 2;
} while (false);
$l81 = 0.0;
$l69 = 0.0;
do {
$t382 = ($l57 === 0);
if ($t382) { break 1; }
$l69 = 0.0;
$t383 = $l2;
if ($t383) { break 1; }
$t384 = F152::run(0.0, ($l10 - $l78) * (0.5));
$l69 = $t384;
} while (false);
$l82 = ($l57) ? $l75 : (0.0);
do {
$t385 = ($l57 === 0);
if ($t385) { break 1; }
$t386 = __ltu64((__add64($l23, 1)), $l36);
if ($t386) { break 1; }
$t387 = F152::run(0.0, ($l11 - $l79) * (0.5));
$l81 = $t387;
} while (false);
$t388 = __loadF64($l19 + 536);
$t389 = F152::run(0.0, $t388 - $l82);
$l69 = $l81 + ($l69 + $t389);
} while (false);
$l69 = (($l69 <= (0.0))) ? $l69 : ((\ceil((($l69 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
$t390 = ($l56 === 0);
if ($t390) { break 1; }
$t391 = __loadF64($l19 + 544);
$l72 = $l72 + ($t391 - $l71);
break 2;
} while (false);
$l71 = 0.0;
$l72 = 0.0;
do {
$t392 = ($l57 === 0);
if ($t392) { break 1; }
$l72 = 0.0;
$t393 = $l2;
if ($t393) { break 1; }
$t394 = F152::run(0.0, ($l10 - $l78) * (0.5));
$l72 = $t394;
} while (false);
$l75 = ($l57) ? $l75 : (0.0);
do {
$t395 = ($l57 === 0);
if ($t395) { break 1; }
$t396 = __ltu64((__add64($l23, 1)), $l36);
if ($t396) { break 1; }
$t397 = F152::run(0.0, ($l11 - $l79) * (0.5));
$l71 = $t397;
} while (false);
$t398 = __loadF64($l19 + 544);
$l72 = $l71 + ($l72 + ($t398 - $l75));
} while (false);
$t399 = F152::run($l69, $l72);
$l72 = $t399;
$l72 = (($l72 <= (0.0))) ? $l72 : ((\ceil((($l72 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
do {
$t400 = ($l58 === 0);
if ($t400) { break 1; }
$t401 = F152::run($l69, $l80);
$l69 = $t401;
$t402 = F152::run($l72, $l80);
$l72 = $t402;
$t403 = ($l61 === 0);
if ($t403) { break 3; }
$t404 = F152::run($l80, $l74);
$l74 = $t404;
break 2;
} while (false);
$t405 = ($l61 === 0);
if ($t405) { break 2; }
} while (false);
$t406 = F157::run($l69, $l74);
$l69 = $t406;
$t407 = F157::run($l72, $l74);
$l72 = $t407;
} while (false);
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l32 + $l18) & 0xFFFFFFFF;
$t408 = __loadF64($l24);
$t409 = F152::run($t408, $l69);
__storeF64($l24, $t409);
do {
$t410 = !__ltu64($l23, $l31);
if ($t410) { break 1; }
$l24 = ($l30 + $l18) & 0xFFFFFFFF;
$t411 = __loadF64($l24);
$t412 = F152::run($t411, $l72);
__storeF64($l24, $t412);
continue 4;
} while (false);
F48::run(928337649, 881);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F889::run(($l19 + 608) & 0xFFFFFFFF, $l0, $l1, $l18, $l13);
} while (false);
$l72 = 0.0;
do {
do {
$t413 = (($l8 & 1) === 0);
if ($t413) { break 1; }
$t414 = __loadI328U($l12);
$t415 = ($t414 === 0);
if ($t415) { break 1; }
do {
$t416 = !__ltu64((__add64($l49, $l60)), $l49);
if ($t416) { break 1; }
F45::run(928337649, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t417 = __loadI64($l12 + 64);
$l70 = $t417;
$l73 = __add64($l70, 1);
$t418 = ($l73 === 0);
if ($t418) { break 13; }
$t419 = __loadI64($l12 + 56);
$l66 = $t419;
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
$t420 = ($l60 === $l66);
if ($t420) { break 2; }
do {
$t421 = __ltu64($l70, $l23);
if ($t421) { break 1; }
F20::run(($l19 + 160) & 0xFFFFFFFF, $l66, 0, $l73, 0);
$t422 = __loadI64($l19 + 168);
$t423 = (((int)(($t422 === 0))) === 0);
if ($t423) { break 6; }
$t424 = __loadI64($l19 + 160);
$l68 = $t424;
$l59 = __add64($l68, $l23);
$t425 = __ltu64($l59, $l68);
if ($t425) { break 8; }
$t426 = __loadI64($l12 + 40);
$t427 = !__ltu64($l59, $t426);
if ($t427) { break 9; }
$t428 = __loadI32($l12 + 32);
$t429 = F892::run(($t428 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t430 = F152::run($l72, $t429);
$l72 = $t430;
} while (false);
$l66 = __add64($l66, 1);
$t431 = !__ltu64($l23, $l70);
if ($t431) { continue 1; }
break;
}
F20::run(($l19 + 144) & 0xFFFFFFFF, $l65, 0, $l73, 0);
$t432 = __loadI64($l19 + 152);
$t433 = (((int)(($t432 === 0))) === 0);
if ($t433) { break 8; }
$t434 = __loadI64($l19 + 144);
$l59 = $t434;
$l60 = __add64($l59, $l23);
$t435 = __ltu64($l60, $l59);
if ($t435) { break 9; }
$l59 = __add64($l60, 1);
$t436 = ($l59 === 0);
if ($t436) { break 10; }
$t437 = __loadI64($l12 + 40);
$t438 = !__ltu64($l59, $t437);
if ($t438) { break 11; }
$t439 = __loadI32($l12 + 32);
$t440 = F892::run(($t439 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t441 = F152::run($l71, $t440);
$l71 = $t441;
$l65 = $l66;
continue 2;
} while (false);
break;
}
$l72 = ($l71 + $l72) * (0.5);
} while (false);
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l32 + $l18) & 0xFFFFFFFF;
$t442 = __loadF64($l24);
$t443 = __loadF64($l19 + 608);
$l69 = $t443;
$l71 = $l72 + $l69;
$t444 = F152::run($t442, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l24, $t444);
$t445 = !__ltu64($l23, $l31);
if ($t445) { break 9; }
$l24 = ($l30 + $l18) & 0xFFFFFFFF;
$t446 = __loadF64($l24);
$t447 = __loadF64($l19 + 616);
$t448 = F152::run($l69, $t447);
$l72 = $l72 + $t448;
$t449 = F152::run($t446, (($l72 <= (0.0))) ? $l72 : ((\ceil((($l72 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l24, $t449);
continue 2;
} while (false);
break;
}
F45::run(928337649, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t450 = $l22;
if ($t450) { break 1; }
$t451 = !__ltu64(127, $l41);
if ($t451) { break 1; }
$t452 = __loadI64($l37);
$l23 = $t452;
$t453 = ($l23 === 0);
if ($t453) { break 1; }
$l70 = (__ltu64($l23, $l36)) ? $l23 : $l36;
$l23 = 0;
$l52 = 40;
$l55 = $l43;
$l56 = $l44;
$l18 = $l32;
$l2 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t454 = ($l70 === $l23);
if ($t454) { break 2; }
do {
do {
$t455 = __loadI32($l0 + 3368);
$l24 = ($t455 + $l52) & 0xFFFFFFFF;
$t456 = __loadI64((($l24 + 4294967272) & 0xFFFFFFFF));
$l66 = $t456;
$t457 = __loadI64((($l24 + 4294967264) & 0xFFFFFFFF));
$l58 = (int)((((($l66 < -6917529027641081856)) ? ((__shru64($l66, 56)) & 31) : $t457) === 0));
$t458 = ($l58 === 0);
if ($t458) { break 1; }
$t459 = __loadI64($l24);
$l66 = $t459;
$t460 = __loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
$t461 = (((($l66 < -6917529027641081856)) ? ((__shru64($l66, 56)) & 31) : $t460) === 0);
if ($t461) { break 2; }
} while (false);
$t462 = __loadI64($l0 + 264);
$t463 = __loadI32($l55);
$l57 = $t463;
$t464 = !__ltu64($l57, $t462);
if ($t464) { break 4; }
$t465 = __loadI32($l0 + 256);
$l57 = ($t465 + (__mul32($l57, 3128))) & 0xFFFFFFFF;
$t466 = __loadF64($l56);
$l72 = $t466;
do {
$t467 = $l58;
if ($t467) { break 1; }
F1179::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967256) & 0xFFFFFFFF, $l57);
$t468 = __loadF64($l18);
$t469 = __loadF64($l19 + 696);
$l71 = $l72 + $t469;
$t470 = F152::run($t468, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l18, $t470);
$t471 = !__ltu64($l23, $l31);
if ($t471) { break 6; }
$t472 = __loadF64($l2);
$t473 = __loadF64($l19 + 704);
$l71 = $l72 + $t473;
$t474 = F152::run($t472, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l2, $t474);
} while (false);
$t475 = __loadI64($l24);
$l66 = $t475;
$t476 = __loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
$t477 = (((($l66 < -6917529027641081856)) ? ((__shru64($l66, 56)) & 31) : $t476) === 0);
if ($t477) { break 1; }
F1179::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967280) & 0xFFFFFFFF, $l57);
$t478 = __loadF64($l18);
$t479 = __loadF64($l19 + 696);
$l71 = $l72 + $t479;
$t480 = F152::run($t478, (($l71 <= (0.0))) ? $l71 : ((\ceil((($l71 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l18, $t480);
$t481 = !__ltu64($l23, $l31);
if ($t481) { break 6; }
$t482 = __loadF64($l2);
$t483 = __loadF64($l19 + 704);
$l72 = $l72 + $t483;
$t484 = F152::run($t482, (($l72 <= (0.0))) ? $l72 : ((\ceil((($l72 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
__storeF64($l2, $t484);
} while (false);
$l23 = __add64($l23, 1);
$l52 = ($l52 + 48) & 0xFFFFFFFF;
$l55 = ($l55 + 4) & 0xFFFFFFFF;
$l56 = ($l56 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t485 = $l42;
if ($t485) { break 1; }
F85::run($l44);
F85::run($l43);
} while (false);
$l23 = __add64($l39, $l41);
$t486 = __ltu64($l23, $l39);
if ($t486) { break 4; }
$l39 = $l23;
continue 8;
} while (false);
F48::run(928337649, 923);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 965);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1002);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1014);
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
$t487 = ($l20 === 0);
if ($t487) { break 2; }
} while (false);
F85::run($l21);
} while (false);
do {
do {
do {
$t488 = __loadI64($l19 + 656);
$l60 = $t488;
$t489 = ($l60 === 0);
if ($t489) { break 1; }
$t490 = __loadI32($l19 + 648);
$l52 = $t490;
$l2 = $l52;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t491 = ($l23 !== $l60);
if ($t491) { break 1; }
$t492 = __loadI64($l0 + 1424);
$l65 = $t492;
$t493 = __loadI32($l17);
$l4 = $t493;
$t494 = __loadI64($l17 + 8);
$l49 = $t494;
$t495 = __loadI64($l16 + 8);
$l36 = $t495;
$t496 = __loadI64($l0 + 264);
$l63 = ($t496 & 0xFFFFFFFF);
$l55 = $l9 & 1;
$l59 = 0;
break 2;
} while (false);
$l24 = ($l52 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t497 = __loadI64($l24 + 22);
__storeI64($l19 + 504, $t497);
$t498 = __loadI64($l24 + 30);
__storeI64($l19 + 512, $t498);
$t499 = __loadI64($l24 + 38);
__storeI64($l19 + 520, $t499);
$t500 = __loadI3216U($l24 + 46);
__storeI3216($l19 + 528, $t500);
$l66 = __add64($l23, 1);
$t501 = __loadI32($l24 + 16);
$l55 = $t501;
$t502 = __loadI64($l24 + 8);
$l70 = $t502;
$l56 = ($l70 & 0xFFFFFFFF);
$t503 = __loadI64($l24);
$l54 = $t503;
$l57 = ($l54 & 0xFFFFFFFF);
$l58 = ((__shru64($l70, 32)) & 0xFFFFFFFF);
$l61 = ((__shru64($l54, 32)) & 0xFFFFFFFF);
$t504 = __loadI3216U($l24 + 20);
$l62 = $t504;
$l18 = $l62 & 65535;
$l24 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t505 = (((int)(($l23 === 0))) === 0);
if ($t505) { break 1; }
$l23 = 0;
break 4;
} while (false);
$t506 = __loadI3216U((($l24 + 20) & 0xFFFFFFFF));
$t507 = ($t506 <= $l18);
if ($t507) { break 3; }
__copy($__bloodpdfEngineM, ($l24 + 48) & 0xFFFFFFFF, $l24, 48);
$l23 = __add64($l23, -1);
$l24 = ($l24 + 4294967248) & 0xFFFFFFFF;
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
$t508 = ($l59 === $l60);
if ($t508) { break 1; }
$l24 = 0;
do {
$t509 = __loadI32($l19 + 648);
$l18 = ($t509 + (__mul32((($l59 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t510 = __loadI32($l18);
$l2 = $t510;
$t511 = !__ltu64($l2, $l65);
if ($t511) { break 1; }
$t512 = __loadI32($l0 + 1416);
$t513 = __loadI32((($t512 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t513;
} while (false);
$t514 = ($l24 < $l63);
if ($t514) { break 2; }
F48::run(928337649, 1103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t515 = __loadI32($l16);
$l32 = $t515;
$t516 = __loadI64($l19 + 656);
$l67 = $t516;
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
$t517 = ($l73 === $l67);
if ($t517) { break 1; }
$l18 = 0;
do {
$t518 = __loadI32($l19 + 648);
$l24 = ($t518 + (__mul32((($l73 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t519 = __loadI32($l24);
$l62 = $t519;
$t520 = !__ltu64($l62, $l65);
if ($t520) { break 1; }
$t521 = __loadI32($l0 + 1416);
$t522 = __loadI32((($t521 + (($l62 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t522;
} while (false);
$t523 = ($l18 < $l63);
if ($t523) { break 2; }
F48::run(928337649, 1296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t524 = __loadI64($l19 + 664);
$t525 = (((int)(($t524 === 0))) === 0);
if ($t525) { break 22; }
break 23;
} while (false);
$t526 = __loadI6416U($l24 + 20);
$t527 = __loadI32($l24 + 4);
$l52 = $t527;
$l66 = $l52;
$l23 = __add64($t526, $l66);
$l60 = (__ltu64($l23, $l36)) ? $l23 : $l36;
$t528 = __loadI64($l24 + 40);
$l23 = $t528;
$t529 = __loadI64($l24 + 32);
$l51 = $t529;
$t530 = __loadI32($l0 + 256);
$l57 = ($t530 + (__mul32($l18, 3128))) & 0xFFFFFFFF;
F142::run(($l19 + 472) & 0xFFFFFFFF, $l57, $l6);
$t531 = __loadF64($l57 + 2744);
$t532 = __loadI328U((($l57 + 2756) & 0xFFFFFFFF));
$t533 = F888::run($t531, $t532);
$t534 = __loadF64($l57 + 2712);
$t535 = __loadI328U((($l57 + 2724) & 0xFFFFFFFF));
$t536 = F888::run($t534, $t535);
$l71 = $t533 + $t536;
$l24 = 0;
$l81 = 0.0;
do {
do {
$t537 = $l22;
if ($t537) { break 1; }
$l75 = 0.0;
$l72 = $l71;
break 2;
} while (false);
$l75 = $l71 * (0.5);
do {
$t538 = __loadI328U($l12);
$t539 = $t538;
if ($t539) { break 1; }
$l72 = $l75;
break 2;
} while (false);
do {
$l23 = __add64($l51, $l23);
$t540 = !__ltu64($l23, $l51);
if ($t540) { break 1; }
F45::run(928337649, 1338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t541 = __loadI64($l12 + 64);
$l70 = $t541;
$l53 = __add64($l70, 1);
$t542 = ($l53 === 0);
if ($t542) { break 1; }
$t543 = __loadI64($l12 + 56);
$l54 = $t543;
$l23 = (__ltu64($l23, $l54)) ? $l23 : $l54;
$l59 = (__ltu64($l23, $l51)) ? $l51 : $l23;
$l69 = 0.0;
$l23 = $l51;
$l72 = 0.0;
break 2;
} while (false);
F45::run(928337649, 1345);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t544 = ($l59 === $l23);
if ($t544) { break 2; }
do {
$t545 = __ltu64($l70, $l66);
if ($t545) { break 1; }
F20::run(($l19 + 112) & 0xFFFFFFFF, $l23, 0, $l53, 0);
$t546 = __loadI64($l19 + 120);
$t547 = (((int)(($t546 === 0))) === 0);
if ($t547) { break 14; }
$t548 = __loadI64($l19 + 112);
$l68 = $t548;
$l54 = __add64($l68, $l66);
$t549 = __ltu64($l54, $l68);
if ($t549) { break 13; }
$t550 = __loadI64($l12 + 40);
$t551 = !__ltu64($l54, $t550);
if ($t551) { break 12; }
$t552 = __loadI32($l12 + 32);
$t553 = F892::run(($t552 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t554 = F152::run($l72, $t553);
$l72 = $t554;
} while (false);
$l23 = __add64($l23, 1);
$t555 = __ltu64($l70, $l60);
if ($t555) { continue 1; }
F20::run(($l19 + 96) & 0xFFFFFFFF, $l51, 0, $l53, 0);
$t556 = __loadI64($l19 + 104);
$t557 = (((int)(($t556 === 0))) === 0);
if ($t557) { break 10; }
$t558 = __loadI64($l19 + 96);
$l68 = $t558;
$l54 = __add64($l68, $l60);
$t559 = __ltu64($l54, $l68);
if ($t559) { break 9; }
$t560 = __loadI64($l12 + 40);
$t561 = !__ltu64($l54, $t560);
if ($t561) { break 8; }
$t562 = __loadI32($l12 + 32);
$t563 = F892::run(($t562 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t564 = F152::run($l69, $t563);
$l69 = $t564;
$l51 = $l23;
continue 1;
}
} while (false);
$l72 = ($l69 + $l72) * (0.5);
$l24 = 1;
} while (false);
$t565 = __loadF64($l19 + 480);
$l69 = $t565;
$t566 = __loadF64($l19 + 496);
$l74 = $t566;
do {
$t567 = !__ltu64((__add64($l66, 1)), $l60);
if ($t567) { break 1; }
$l23 = __sub64($l60, $l66);
$l70 = __add64($l23, -1);
$t568 = __ltu64($l23, $l70);
if ($t568) { break 5; }
$l81 = $l7 * (__u64tof($l70));
} while (false);
$l73 = __add64($l73, 1);
$l82 = $l72 + ($l74 + $l69);
do {
do {
$t569 = (($l9 & 1) === 0);
if ($t569) { break 1; }
$t570 = __loadI328U($l57 + 1464);
$t571 = ($t570 === 2);
if ($t571) { continue 3; }
F511::run(($l19 + 32) & 0xFFFFFFFF, ($l57 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
$t572 = __loadI64($l19 + 32);
$t573 = ($t572 !== 1);
if ($t573) { break 1; }
$t574 = __loadI64($l19 + 40);
$l23 = $t574;
break 2;
} while (false);
F1583::run(($l19 + 16) & 0xFFFFFFFF, $l26, $l62);
$t575 = __loadI64($l19 + 16);
$t576 = ($t575 !== 0);
if ($t576) { continue 4; }
F1584::run($l19, $l26, $l62, 1246968);
$t577 = __loadI64($l19);
$t578 = ($t577 !== 1);
if ($t578) { continue 4; }
$t579 = __loadI64($l19 + 8);
$l23 = $t579;
} while (false);
$l72 = \unpack('e', \pack('q', $l23))[1];
$t580 = __loadI328U($l57 + 3037);
$t581 = F152::run(0.0, (($t580) ? $l72 : ($l82 + $l72)) - $l81);
$l72 = $t581;
$l23 = __sub64($l60, $l66);
$t582 = __ltu64($l60, $l23);
if ($t582) { break 5; }
$t583 = ($l23 === 0);
if ($t583) { continue 3; }
$l70 = (__ltu64($l66, $l60)) ? $l60 : $l66;
$l72 = __fdiv($l72, (__u64tof($l23)));
$t584 = __loadI32($l14);
$l2 = $t584;
$t585 = __loadI32($l15);
$l52 = $t585;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t586 = __loadI64($l14 + 8);
$l23 = $t586;
$l54 = (__ltu64($l23, $l66)) ? $l66 : $l23;
$l18 = ($l66 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$t587 = __loadI64($l15 + 8);
$l59 = $t587;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t588 = ($l70 === $l66);
if ($t588) { continue 5; }
$t589 = ($l54 === $l66);
if ($t589) { break 6; }
$l23 = __add64($l66, 1);
do {
do {
$t590 = __loadI328U((($l2 + $l24) & 0xFFFFFFFF));
$t591 = $t590;
if ($t591) { break 1; }
$t592 = !__ltu64($l66, $l59);
if ($t592) { break 6; }
$t593 = __loadI328U((($l52 + $l24) & 0xFFFFFFFF));
$t594 = ($t593 === 0);
if ($t594) { break 2; }
} while (false);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l66 = $l23;
continue 2;
} while (false);
break;
}
do {
$t595 = __loadI64($l15 + 16);
$t596 = ($t595 !== 0);
if ($t596) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l59);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l52);
F894::run(($l19 + 696) & 0xFFFFFFFF, $l59, $l59, 1856675299);
$t597 = __loadI32($l19 + 696);
$l52 = $t597;
$t598 = __loadI64($l19 + 704);
$l66 = $t598;
$t599 = __loadI64($l19 + 712);
__storeI64($l15 + 16, $t599);
__storeI64($l15 + 8, $l66);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l52);
} while (false);
$l24 = ($l52 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l72);
__storeI64($l24, 1);
$l66 = $l23;
continue 1;
}
} while (false);
F1203::run(($l19 + 696) & 0xFFFFFFFF, $l0, $l1, $l62, $l13, 1);
$l59 = (__ltu64($l66, $l49)) ? $l49 : $l66;
$l8 = (int)(__ltu64($l66, $l60));
$l70 = ($l8) ? $l60 : $l66;
$l79 = 0.0;
$t600 = __loadF64($l19 + 696);
$l72 = ($l24) ? ($l71 - $l72) : $l75;
$t601 = F152::run(0.0, ($t600 - $l72) - $l81);
$l11 = $t601;
$t602 = __loadF64($l19 + 704);
$t603 = F152::run($l11, ($t602 - $l72) - $l81);
$l10 = $t603;
$t604 = __loadI64($l14 + 8);
$l47 = $t604;
$l54 = (__ltu64($l66, $l47)) ? $l47 : $l66;
$t605 = __loadI32($l15);
$l56 = $t605;
$t606 = __loadI64($l15 + 8);
$l68 = $t606;
$t607 = __loadI32($l14);
$l55 = $t607;
$l51 = 0;
$l24 = ($l52 << (3 & 31)) & 0xFFFFFFFF;
$l58 = ($l32 + $l24) & 0xFFFFFFFF;
$l18 = $l58;
$l61 = ($l4 + $l24) & 0xFFFFFFFF;
$l2 = $l61;
$l64 = ($l52 << (4 & 31)) & 0xFFFFFFFF;
$l24 = $l64;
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
$t608 = ($l70 === $l23);
if ($t608) { break 1; }
$t609 = ($l59 === $l23);
if ($t609) { break 2; }
$t610 = ($l54 === $l23);
if ($t610) { break 3; }
$t611 = __loadF64($l18);
$l72 = $t611;
$t612 = __loadF64($l2);
$l71 = $t612;
do {
$l52 = ($l55 + $l24) & 0xFFFFFFFF;
$t613 = __loadI328U($l52);
$t614 = ($t613 !== 1);
if ($t614) { break 1; }
$t615 = __loadF64((($l52 + 8) & 0xFFFFFFFF));
$t616 = F152::run($l72, $l6 * (__fdiv($t615, (100.0))));
$l80 = $t616;
break 25;
} while (false);
do {
$t617 = __ltu64($l23, $l68);
if ($t617) { break 1; }
F48::run(928337649, 1626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l52 = ($l56 + $l24) & 0xFFFFFFFF;
$t618 = __loadI328U($l52);
$t619 = ($t618 === 1);
if ($t619) { break 23; }
$l78 = $l78 + $l71;
$l53 = __add64($l53, 1);
$l80 = $l71;
break 24;
} while (false);
$t620 = (((int)(($l11 > $l69))) === 0);
if ($t620) { break 8; }
$l71 = $l11 - $l69;
$t621 = ($l53 === 0);
if ($t621) { break 7; }
$l24 = ($l55 + $l64) & 0xFFFFFFFF;
$l18 = ($l56 + $l64) & 0xFFFFFFFF;
$l69 = __fdiv($l71, (__u64tof($l53)));
$l52 = $l61;
$l2 = $l58;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t622 = ($l70 === $l23);
if ($t622) { break 9; }
$t623 = ($l54 === $l23);
if ($t623) { break 4; }
do {
$t624 = __loadI328U($l24);
$t625 = $t624;
if ($t625) { break 1; }
$t626 = !__ltu64($l23, $l68);
if ($t626) { break 6; }
$t627 = __loadI328U($l18);
$t628 = $t627;
if ($t628) { break 1; }
$l72 = $l69;
do {
$t629 = (((int)(($l78 > (0.001)))) === 0);
if ($t629) { break 1; }
$t630 = !__ltu64($l23, $l49);
if ($t630) { break 8; }
$t631 = __loadF64($l52);
$l72 = $l71 * (__fdiv($t631, $l78));
} while (false);
$t632 = !__ltu64($l23, $l36);
if ($t632) { break 8; }
$t633 = __loadF64($l2);
__storeF64($l2, $l72 + $t633);
} while (false);
$l23 = __add64($l23, 1);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l52 = ($l52 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(928337649, 1603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1694);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1705);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1718);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t634 = ($l51 === 0);
if ($t634) { break 1; }
$l24 = ($l55 + $l64) & 0xFFFFFFFF;
$l18 = ($l56 + $l64) & 0xFFFFFFFF;
$l80 = __fdiv($l71, (__u64tof($l51)));
$l2 = $l58;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t635 = ($l70 === $l23);
if ($t635) { break 6; }
$t636 = ($l54 === $l23);
if ($t636) { break 3; }
do {
$t637 = __loadI328U($l24);
$t638 = $t637;
if ($t638) { break 1; }
$t639 = !__ltu64($l23, $l68);
if ($t639) { break 5; }
$t640 = __loadI328U($l18);
$t641 = ($t640 !== 1);
if ($t641) { break 1; }
$t642 = __loadF64($l2);
$l72 = $t642;
$l69 = $l80;
do {
$t643 = (((int)(($l79 > (0.001)))) === 0);
if ($t643) { break 1; }
$t644 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$t645 = F152::run($l72, $t644);
$l69 = $l71 * (__fdiv($t645, $l79));
} while (false);
__storeF64($l2, $l69 + $l72);
} while (false);
$l23 = __add64($l23, 1);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t646 = $l8;
if ($t646) { break 3; }
break 5;
} while (false);
F48::run(928337649, 1732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1737);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = __sub64($l60, $l66);
$l72 = __fdiv($l71, (__u64tof($l23)));
$l24 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t647 = ($l23 === 0);
if ($t647) { break 2; }
$t648 = __loadF64($l24);
__storeF64($l24, $l72 + $t648);
$l23 = __add64($l23, -1);
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t649 = (((int)(($l10 > $l74))) === 0);
if ($t649) { break 1; }
$l71 = $l10 - $l74;
do {
$t650 = ($l53 === 0);
if ($t650) { break 1; }
$l24 = ($l55 + $l64) & 0xFFFFFFFF;
$l18 = ($l56 + $l64) & 0xFFFFFFFF;
$l69 = __fdiv($l71, (__u64tof($l53)));
$l2 = $l61;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t651 = ($l70 === $l23);
if ($t651) { break 3; }
$t652 = ($l54 === $l23);
if ($t652) { break 4; }
do {
$t653 = __loadI328U($l24);
$t654 = $t653;
if ($t654) { break 1; }
$t655 = !__ltu64($l23, $l68);
if ($t655) { break 6; }
$t656 = __loadI328U($l18);
$t657 = $t656;
if ($t657) { break 1; }
$l72 = $l69;
do {
$t658 = (((int)(($l78 > (0.001)))) === 0);
if ($t658) { break 1; }
$t659 = !__ltu64($l23, $l49);
if ($t659) { break 8; }
$t660 = __loadF64($l2);
$l72 = $l71 * (__fdiv($t660, $l78));
} while (false);
$t661 = !__ltu64($l23, $l49);
if ($t661) { break 8; }
$t662 = __loadF64($l2);
__storeF64($l2, $l72 + $t662);
} while (false);
$l23 = __add64($l23, 1);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t663 = ($l51 === 0);
if ($t663) { break 1; }
$l24 = ($l55 + $l64) & 0xFFFFFFFF;
$l18 = ($l56 + $l64) & 0xFFFFFFFF;
$l69 = __fdiv($l71, (__u64tof($l51)));
$l2 = $l61;
$l23 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t664 = ($l70 === $l23);
if ($t664) { break 2; }
$t665 = ($l54 === $l23);
if ($t665) { break 7; }
do {
$t666 = __loadI328U($l24);
$t667 = $t666;
if ($t667) { break 1; }
$t668 = !__ltu64($l23, $l68);
if ($t668) { break 9; }
$t669 = __loadI328U($l18);
$t670 = ($t669 !== 1);
if ($t670) { break 1; }
$l72 = $l69;
do {
$t671 = (((int)(($l79 > (0.001)))) === 0);
if ($t671) { break 1; }
$t672 = __loadF64($l58);
$t673 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$t674 = F152::run($t672, $t673);
$l72 = $l71 * (__fdiv($t674, $l79));
} while (false);
$t675 = !__ltu64($l23, $l49);
if ($t675) { break 10; }
$t676 = __loadF64($l2);
__storeF64($l2, $l72 + $t676);
} while (false);
$l23 = __add64($l23, 1);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l58 = ($l58 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t677 = __loadI328U($l57 + 1464);
$t678 = ($t677 === 2);
if ($t678) { continue 17; }
F511::run(($l19 + 80) & 0xFFFFFFFF, ($l57 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
$t679 = __loadI64($l19 + 80);
$t680 = ($t679 !== 1);
if ($t680) { break 1; }
$t681 = __loadI64($l19 + 88);
$l23 = $t681;
break 2;
} while (false);
F1583::run(($l19 + 64) & 0xFFFFFFFF, $l26, $l62);
$t682 = __loadI64($l19 + 64);
$t683 = ($t682 !== 0);
if ($t683) { continue 18; }
F1584::run(($l19 + 48) & 0xFFFFFFFF, $l26, $l62, 1246968);
$t684 = __loadI64($l19 + 48);
$t685 = ($t684 !== 1);
if ($t685) { continue 18; }
$t686 = __loadI64($l19 + 56);
$l23 = $t686;
} while (false);
$l72 = \unpack('e', \pack('q', $l23))[1];
$t687 = __loadI328U($l57 + 3037);
$t688 = F152::run(0.0, (($t687) ? $l72 : ($l82 + $l72)) - $l81);
$l72 = $t688;
$t689 = (((int)(($l72 > ($l75 + (0.001))))) === 0);
if ($t689) { continue 17; }
$l69 = $l72 - $l75;
do {
$t690 = ($l53 === 0);
if ($t690) { break 1; }
$l24 = ($l55 + $l64) & 0xFFFFFFFF;
$l18 = ($l56 + $l64) & 0xFFFFFFFF;
$l71 = __fdiv($l69, (__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t691 = ($l70 === $l66);
if ($t691) { continue 19; }
$t692 = ($l54 === $l66);
if ($t692) { break 10; }
do {
$t693 = __loadI328U($l24);
$t694 = $t693;
if ($t694) { break 1; }
$t695 = !__ltu64($l66, $l68);
if ($t695) { break 12; }
$t696 = __loadI328U($l18);
$t697 = $t696;
if ($t697) { break 1; }
$l72 = $l71;
do {
$t698 = (((int)(($l78 > (0.001)))) === 0);
if ($t698) { break 1; }
$t699 = !__ltu64($l66, $l49);
if ($t699) { break 14; }
$t700 = __loadF64($l61);
$l72 = $l69 * (__fdiv($t700, $l78));
} while (false);
$t701 = !__ltu64($l66, $l49);
if ($t701) { break 14; }
$t702 = __loadF64($l61);
__storeF64($l61, $l72 + $t702);
} while (false);
$l66 = __add64($l66, 1);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l61 = ($l61 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t703 = ($l51 === 0);
if ($t703) { continue 17; }
$l72 = __fdiv($l69, (__u64tof($l51)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = (__ltu64($l47, $l66)) ? $l66 : $l47;
$l18 = ($l66 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t704 = ($l70 === $l66);
if ($t704) { continue 20; }
$t705 = ($l54 === $l66);
if ($t705) { break 15; }
$l23 = __add64($l66, 1);
do {
do {
$t706 = __loadI328U((($l55 + $l24) & 0xFFFFFFFF));
$t707 = $t706;
if ($t707) { break 1; }
$t708 = !__ltu64($l66, $l68);
if ($t708) { break 2; }
$l2 = ($l56 + $l24) & 0xFFFFFFFF;
$t709 = __loadI328U($l2);
$t710 = ($t709 === 1);
if ($t710) { break 4; }
} while (false);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l66 = $l23;
continue 2;
} while (false);
break;
}
F48::run(928337649, 2025);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t711 = __loadF64($l2 + 8);
$l71 = $t711;
$l74 = $l72;
do {
$t712 = (((int)(($l79 > (0.001)))) === 0);
if ($t712) { break 1; }
$t713 = __loadF64((($l32 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t714 = F152::run($t713, $l71);
$l74 = $l69 * (__fdiv($t714, $l79));
} while (false);
$l71 = $l71 + $l74;
do {
$t715 = __loadI64($l15 + 16);
$t716 = ($t715 !== 0);
if ($t716) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l56);
F894::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$t717 = __loadI32($l19 + 696);
$l56 = $t717;
$t718 = __loadI64($l19 + 704);
$l66 = $t718;
$t719 = __loadI64($l19 + 712);
__storeI64($l15 + 16, $t719);
__storeI64($l15 + 8, $l66);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l56);
} while (false);
$l24 = ($l56 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l71);
__storeI64($l24, 1);
$t720 = __loadI64($l15 + 8);
$l68 = $t720;
$t721 = __loadI64($l14 + 8);
$l47 = $t721;
$l66 = $l23;
continue 1;
}
} while (false);
F48::run(928337649, 1814);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1818);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1829);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1842);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1861);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1889);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1978);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1982);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1993);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 2006);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 2020);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = __add64($l51, 1);
$t722 = __loadF64((($l52 + 8) & 0xFFFFFFFF));
$t723 = F152::run($l72, $t722);
$l80 = $t723;
$l79 = $l79 + $l80;
} while (false);
$l69 = $l69 + $l72;
$l74 = $l74 + $l71;
$l23 = __add64($l23, 1);
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l75 = $l75 + $l80;
continue 1;
}
} while (false);
break;
}
F48::run(928337649, 1532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1511);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1383);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t724 = __loadI6416U($l18 + 20);
$t725 = __loadI6432U($l18 + 4);
$l23 = $t725;
$l66 = __add64($t724, $l23);
$l66 = (__ltu64($l66, $l36)) ? $l66 : $l36;
$l59 = __add64($l59, 1);
do {
do {
do {
$t726 = __loadI32($l0 + 256);
$l24 = ($t726 + (__mul32($l24, 3128))) & 0xFFFFFFFF;
$t727 = __loadI328U((($l24 + 1464) & 0xFFFFFFFF));
$t728 = $t727;
if ($t728 === 0) { break 2; } elseif ($t728 === 1) { continue 4; } elseif ($t728 === 2) { break 1; } else { continue 4; }
} while (false);
$t729 = __loadF64((($l24 + 1456) & 0xFFFFFFFF));
$l71 = $t729;
$t730 = ($l71 > (0.0));
if ($t730) { break 2; }
continue 3;
} while (false);
F1583::run(($l19 + 128) & 0xFFFFFFFF, $l26, $l2);
$t731 = __loadI64($l19 + 128);
$t732 = ($t731 !== 1);
if ($t732) { continue 2; }
$t733 = __loadF64($l19 + 136);
$l71 = $t733;
} while (false);
do {
do {
do {
$t734 = $l55;
if ($t734) { break 1; }
$l70 = (__ltu64($l23, $l66)) ? $l66 : $l23;
$t735 = __loadI64($l14 + 8);
$l68 = $t735;
$l54 = (__ltu64($l23, $l68)) ? $l68 : $l23;
$t736 = __loadI32($l14);
$l52 = $t736;
$l53 = 0;
$l69 = 0.0;
$l66 = $l23;
$l72 = 0.0;
break 2;
} while (false);
$l54 = __sub64($l66, $l23);
$t737 = __ltu64($l66, $l54);
if ($t737) { break 2; }
$t738 = ($l54 === 0);
if ($t738) { continue 3; }
$l70 = (__ltu64($l23, $l66)) ? $l66 : $l23;
$l72 = __fdiv($l71, (__u64tof($l54)));
$t739 = __loadI32($l15);
$l52 = $t739;
$t740 = __loadI32($l14);
$l2 = $t740;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t741 = __loadI64($l14 + 8);
$l53 = $t741;
$l54 = (__ltu64($l53, $l23)) ? $l23 : $l53;
$l18 = ($l23 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$t742 = __loadI64($l15 + 8);
$l68 = $t742;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t743 = ($l70 === $l23);
if ($t743) { continue 5; }
$t744 = ($l54 === $l23);
if ($t744) { break 6; }
$l66 = __add64($l23, 1);
do {
do {
$t745 = __loadI328U((($l2 + $l24) & 0xFFFFFFFF));
$t746 = $t745;
if ($t746) { break 1; }
$t747 = !__ltu64($l23, $l68);
if ($t747) { break 9; }
$t748 = __loadI328U((($l52 + $l24) & 0xFFFFFFFF));
$t749 = ($t748 === 0);
if ($t749) { break 2; }
} while (false);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = $l66;
continue 2;
} while (false);
break;
}
do {
$t750 = __loadI64($l14 + 16);
$t751 = ($t750 !== 0);
if ($t751) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l53);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l2);
F894::run(($l19 + 696) & 0xFFFFFFFF, $l53, $l53, 1856675299);
$t752 = __loadI32($l19 + 696);
$l2 = $t752;
$t753 = __loadI64($l19 + 704);
$l23 = $t753;
$t754 = __loadI64($l19 + 712);
__storeI64($l14 + 16, $t754);
__storeI64($l14 + 8, $l23);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l2);
} while (false);
$l24 = ($l2 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l72);
__storeI64($l24, 1);
$l23 = $l66;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l66 & 0xFFFFFFFF);
$l24 = ($l52 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t755 = ($l70 === $l66);
if ($t755) { break 3; }
$t756 = ($l54 === $l66);
if ($t756) { break 8; }
do {
$t757 = __loadI328U($l24);
$t758 = ($t757 !== 1);
if ($t758) { break 1; }
$l66 = __add64($l66, 1);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t759 = __loadF64((($l24 + 8) & 0xFFFFFFFF));
$l72 = $l72 + $t759;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t760 = !__ltu64($l66, $l49);
if ($t760) { break 1; }
$l66 = __add64($l66, 1);
$l53 = __add64($l53, 1);
$t761 = __loadF64((($l4 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l69 = $l69 + $t761;
continue 2;
} while (false);
break;
}
F48::run(928337649, 1207);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t762 = (((int)(($l71 > ($l72 + (0.001))))) === 0);
if ($t762) { continue 2; }
$t763 = ($l53 === 0);
if ($t763) { continue 2; }
$l74 = $l71 - $l72;
$l71 = __fdiv($l74, (__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = (__ltu64($l68, $l23)) ? $l23 : $l68;
$l24 = ($l23 & 0xFFFFFFFF);
$l18 = ($l24 + 4294967295) & 0xFFFFFFFF;
$l24 = ($l52 + (($l24 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l66 = $l23;
$t764 = ($l70 === $l66);
if ($t764) { continue 4; }
$t765 = ($l54 === $l66);
if ($t765) { break 8; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = __add64($l66, 1);
$t766 = __loadI328U($l24);
$l2 = $t766;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$t767 = $l2;
if ($t767) { continue 1; }
break;
}
$l72 = $l71;
do {
$t768 = (((int)(($l69 > (0.001)))) === 0);
if ($t768) { break 1; }
$t769 = !__ltu64($l66, $l49);
if ($t769) { break 9; }
$t770 = __loadF64((($l4 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l74 * (__fdiv($t770, $l69));
} while (false);
do {
$t771 = __loadI64($l14 + 16);
$t772 = ($t771 !== 0);
if ($t772) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l52);
F894::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$t773 = __loadI32($l19 + 696);
$l52 = $t773;
$t774 = __loadI64($l19 + 704);
$l66 = $t774;
$t775 = __loadI64($l19 + 712);
__storeI64($l14 + 16, $t775);
__storeI64($l14 + 8, $l66);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l52);
} while (false);
$l24 = ($l52 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l72);
__storeI64($l24, 1);
$t776 = __loadI64($l14 + 8);
$l68 = $t776;
continue 1;
}
} while (false);
break;
}
F45::run(928337649, 1144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = ($l52 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI3216($l24 + 20, $l62);
$t777 = __loadI64($l19 + 504);
__storeI64($l24 + 22, $t777);
$t778 = __loadI64($l19 + 512);
__storeI64($l24 + 30, $t778);
$t779 = __loadI64($l19 + 520);
__storeI64($l24 + 38, $t779);
$t780 = __loadI3216U($l19 + 528);
__storeI3216($l24 + 46, $t780);
__storeI32($l24 + 16, $l55);
__storeI64($l24, $l57 | ($l61 << (32 & 63)));
__storeI64($l24 + 8, $l56 | ($l58 << (32 & 63)));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l23 = $l66;
continue 1;
}
} while (false);
$t781 = __loadI64($l19 + 664);
$t782 = ($t781 === 0);
if ($t782) { break 2; }
} while (false);
$t783 = __loadI6432U($l19 + 648);
F85::run($t783);
} while (false);
$__bloodpdfEngineG0 = ($l19 + 4016) & 0xFFFFFFFF;
}
}
