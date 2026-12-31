<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1632 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0;
$l22 = 0.0;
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
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 1344) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI32($l2 + 40);
$l9 = $t0;
$t1 = __loadI64($l2 + 48);
$l10 = $t1;
$l11 = (($l10 === 0)) ? 437376 : $l9;
$t2 = __loadI64($l1 + 8);
$l12 = $t2;
$t3 = __loadI64($l1 + 16);
$l13 = $t3;
$l14 = $l13;
$l15 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !__ltu64($l15, $l14);
if ($t4) { break 2; }
$l16 = __add64($l15, $l14);
$t5 = __ltu64($l16, $l15);
if ($t5) { break 5; }
$l16 = __shru64($l16, 1);
F19::run($l8, $l16, 0, 6, 0);
$t6 = __loadI64($l8 + 8);
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 4; }
$t8 = __loadI64($l8);
$l17 = __add64($l12, $t8);
$t9 = __ltu64($l17, $l12);
if ($t9) { break 3; }
$t10 = F724::run($l11, $l10, $l17);
$l18 = (int)((($t10 & 65535) < ($l3 & 65535)));
$l15 = ($l18) ? (__add64($l16, 1)) : $l15;
$l14 = ($l18) ? $l14 : $l16;
continue 1;
}
} while (false);
F19::run(($l8 + 176) & 0xFFFFFFFF, $l15, 0, 6, 0);
do {
$t11 = __loadI64($l8 + 184);
$t12 = (((int)(($t11 === 0))) === 0);
if ($t12) { break 1; }
do {
$t13 = __loadI64($l8 + 176);
$l14 = __add64($l12, $t13);
$t14 = __ltu64($l14, $l12);
if ($t14) { break 1; }
$l18 = 0;
$t15 = ($l15 === $l13);
if ($t15) { break 8; }
$t16 = F724::run($l11, $l10, $l14);
$t17 = (($t16 & 65535) !== ($l3 & 65535));
if ($t17) { break 8; }
do {
$l15 = __add64($l14, 2);
$t18 = __ltu64($l15, $l14);
if ($t18) { break 1; }
$t19 = F724::run($l11, $l10, $l15);
$l3 = $t19;
do {
$l15 = __add64($l14, 4);
$t20 = __ltu64($l15, $l14);
if ($t20) { break 1; }
$t21 = F724::run($l11, $l10, $l15);
$l19 = $t21;
$t22 = (((($l19 + 4294967167) & 0xFFFFFFFF) & 65535) < 65408);
if ($t22) { break 10; }
$l20 = $l19 & 65535;
$l21 = $l3 & 65535;
$t23 = __loadI64($l1 + 32);
$t24 = __ltu64($t23, (__add64($l20, $l21)));
if ($t24) { break 10; }
$t25 = __loadI3216U($l2 + 692);
$l22 = __fdiv($l6, ((float)$t25));
$t26 = __loadI32($l7);
$l23 = $t26;
$l24 = __fdiv(((float)($l23 >> (24 & 31))), (255.0));
$t27 = __loadI64($l1 + 40);
$l25 = $t27;
$t28 = __loadI64($l1 + 48);
$l26 = $t28;
$l27 = ($l8 + 1328) & 0xFFFFFFFF;
$l28 = ($l8 + 1248) & 0xFFFFFFFF;
$t29 = __loadI64($l1 + 24);
$l29 = $t29;
$l30 = 32768;
$l31 = 0;
$l32 = 0;
$l33 = 0;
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
$t30 = ($l33 === $l20);
if ($t30) { break 18; }
$l15 = __add64($l29, ($l21 << (2 & 63)));
$t31 = __ltu64($l15, $l29);
if ($t31) { break 10; }
$l14 = __add64($l15, 2);
$t32 = __ltu64($l14, $l15);
if ($t32) { break 9; }
$t33 = F724::run($l11, $l10, $l14);
$l18 = $t33;
__storeI328($l8 + 1168, 0);
__storeI328($l8 + 768, 0);
__storeI328($l8 + 1088, 0);
__storeI328($l8 + 928, 0);
__fill($__bloodpdfEngineM, $l28, 0, 48);
__storeI64($l27 + 5, 0);
__storeI64($l27, 0);
__storeI64($l8 + 1320, 4607182418800017408);
__storeI64($l8 + 1312, 4607182418800017408);
__storeI64($l8 + 1304, 0);
__storeI64($l8 + 1296, 4607182418800017408);
__storeI328($l8 + 1341, 0);
do {
do {
$t34 = (($l18 & 65535) !== 65535);
if ($t34) { break 1; }
__storeI32($l8 + 1329, $l23);
__storeI328($l8 + 1328, 1);
break 2;
} while (false);
do {
$l14 = $l18 & 65535;
$t35 = __ltu64($l14, $l26);
if ($t35) { break 1; }
F127::run(($l8 + 768) & 0xFFFFFFFF);
break 21;
} while (false);
$l14 = __add64($l25, ($l14 << (2 & 63)));
$t36 = __ltu64($l14, $l25);
if ($t36) { break 9; }
$l16 = __add64($l14, 2);
$t37 = __ltu64($l16, $l14);
if ($t37) { break 8; }
$t38 = !__ltu64($l16, $l10);
if ($t38) { break 7; }
$l12 = __add64($l14, 3);
$t39 = !__ltu64($l12, $l10);
if ($t39) { break 6; }
__storeF64($l8 + 1312, $l24);
$t40 = __loadI328U((($l9 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l8 + 1332, $t40);
$l18 = ($l9 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t41 = __loadI328U($l18);
__storeI328($l8 + 1331, $t41);
$t42 = __loadI328U((($l9 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l8 + 1329, $t42);
__storeI328($l8 + 1328, 1);
$t43 = __loadI328U((($l18 + 1) & 0xFFFFFFFF));
__storeI328($l8 + 1330, $t43);
} while (false);
$t44 = F724::run($l11, $l10, $l15);
$l18 = $t44;
$t45 = __loadI3216U($l2 + 696);
$t46 = (($l18 & 65535) >= $t45);
if ($t46) { break 3; }
$t47 = __loadI3216U($l2 + 694);
$l3 = $t47;
$t48 = ($l3 > 1);
if ($t48) { break 3; }
$l15 = $l18 & 65535;
$t49 = __loadI6432U($l2 + 644);
$l14 = $t49;
$t50 = __ltu64($l14, ((__add64($l15, 2)) << ((($l3) ? 2 : 1) & 63)));
if ($t50) { break 3; }
$t51 = __loadI6432U($l2 + 640);
$t52 = __ltu64($l10, (__add64($t51, $l14)));
if ($t52) { break 3; }
$t53 = __loadI32($l2 + 652);
$l3 = $t53;
$t54 = __loadI32($l2 + 648);
$l1 = $t54;
$t55 = __ltu64($l10, (__add64($l3, $l1)));
if ($t55) { break 3; }
$t56 = F817::run($l2, $l15);
$l18 = $t56;
$t57 = F817::run($l2, __add64($l15, 1));
$l7 = $t57;
$t58 = ($l7 > $l3);
if ($t58) { break 3; }
$l15 = $l18;
$l14 = $l7;
$t59 = __ltu64($l14, (__add64($l15, 10)));
if ($t59) { break 3; }
$l19 = ((($l9 + $l1) & 0xFFFFFFFF) + $l18) & 0xFFFFFFFF;
$l17 = __sub64($l14, $l15);
$t60 = F724::run($l19, $l17, 0);
$l18 = $t60;
$t61 = (__s32((__s16_32($l18 & 65535))) < __s32(1));
if ($t61) { break 3; }
$t62 = (($l18 & 65535) > 8192);
if ($t62) { break 3; }
$l34 = $l18 & 65535;
$l35 = $l34 << (1 & 63);
$l13 = __add64($l35, 12);
$t63 = __ltu64($l17, $l13);
if ($t63) { break 3; }
$l21 = __add64($l21, 1);
$l36 = __add64($l35, 10);
$l12 = 0;
$l15 = -2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __add64($l15, 2);
$t64 = ($l35 === $l14);
if ($t64) { break 2; }
$t65 = F724::run($l19, $l17, __add64($l15, 12));
$l18 = $t65;
$t66 = (($l18 & 65535) > 8191);
if ($t66) { break 5; }
$l16 = $l18 & 65535;
$l18 = (int)(__ltu64($l16, $l12));
$l15 = $l14;
$l12 = __add64($l16, 1);
$t67 = ($l18 === 0);
if ($t67) { continue 1; }
break 5;
}
} while (false);
$t68 = F724::run($l19, $l17, $l36);
$l13 = __add64($l13, ($t68 & 65535));
$t69 = !__ltu64($l13, $l17);
if ($t69) { break 3; }
$l7 = 0;
$l15 = 0;
$l16 = 0;
do {
$t70 = ($l12 === 0);
if ($t70) { break 1; }
F138::run(($l8 + 152) & 0xFFFFFFFF, 0, 0, 0, 24, $l12, 0, 1197125581);
$t71 = __loadI32($l8 + 152);
$l7 = $t71;
$t72 = __loadI64($l8 + 168);
$l16 = $t72;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t73 = __ltu64($l15, $l12);
if ($t73) { break 1; }
$l36 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t74 = ($l36 === 2);
if ($t74) { break 2; }
$l18 = (int)(($l36 === 0));
$l37 = ($l18) ? 16 : 32;
$l38 = ($l18) ? 2 : 4;
$l39 = __add64($l36, 1);
$l3 = 0;
$l14 = $l12;
$l18 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t75 = (((int)(($l14 === 0))) === 0);
if ($t75) { break 1; }
$l36 = $l39;
continue 3;
} while (false);
do {
do {
do {
do {
$t76 = __loadI328U((($l18 + 16) & 0xFFFFFFFF));
$l1 = $t76;
$t77 = (($l1 & $l38) === 0);
if ($t77) { break 1; }
$t78 = __ltu64($l13, $l17);
if ($t78) { break 2; }
$t79 = (((int)(($l16 === 0))) === 0);
if ($t79) { break 11; }
break 12;
} while (false);
$t80 = $l1 & $l37;
if ($t80) { break 3; }
$l40 = __add64($l13, 2);
$t81 = __ltu64($l40, $l13);
if ($t81) { break 2; }
do {
$t82 = !__ltu64($l17, $l40);
if ($t82) { break 1; }
$t83 = (((int)(($l16 === 0))) === 0);
if ($t83) { break 11; }
break 12;
} while (false);
$t84 = F724::run($l19, $l17, $l13);
$l3 = ($l3 + (__s16_32($t84 & 65535))) & 0xFFFFFFFF;
$l13 = $l40;
break 3;
} while (false);
$t85 = __loadI328U((($l19 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t85;
$l3 = ((($l1 & $l37) ? $l41 : ((0 - $l41) & 0xFFFFFFFF)) + $l3) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
break 2;
} while (false);
F38::run(598562790, 366);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t86 = ((($l3 + 4294934528) & 0xFFFFFFFF) > 4294901759);
if ($t86) { break 1; }
$t87 = (((int)(($l16 === 0))) === 0);
if ($t87) { break 8; }
break 9;
} while (false);
$l6 = $l22 * ((float)__s32($l3));
do {
do {
$t88 = ($l36 !== 0);
if ($t88) { break 1; }
__storeF64($l18, $l4 + $l6);
break 2;
} while (false);
__storeF64((($l18 + 8) & 0xFFFFFFFF), $l5 - $l6);
} while (false);
$l14 = __add64($l14, -1);
$l18 = ($l18 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l36 = 0;
F138::run(($l8 + 128) & 0xFFFFFFFF, 0, 0, 0, 56, __add64($l12, $l35), 0, 1197125581);
$t89 = __loadI32($l8 + 128);
$l41 = $t89;
$t90 = __loadI64($l8 + 144);
$l40 = $t90;
$l14 = 0;
$l42 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t91 = ($l42 === $l34);
if ($t91) { break 1; }
do {
$t92 = F724::run($l19, $l17, __add64(($l42 << (1 & 63)), 10));
$l12 = $t92 & 65535;
$t93 = !__ltu64($l12, $l15);
if ($t93) { break 1; }
$l43 = __add64($l12, 1);
$t94 = !__ltu64($l43, $l14);
if ($t94) { break 3; }
} while (false);
F41::run(598562790, 453);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t95 = ($l16 === 0);
if ($t95) { break 1; }
F70::run($l7);
} while (false);
$t96 = !__ltu64($l30, $l36);
if ($t96) { break 3; }
do {
$t97 = ($l40 === 0);
if ($t97) { break 1; }
F70::run($l41);
} while (false);
F127::run(($l8 + 768) & 0xFFFFFFFF);
break 24;
} while (false);
do {
$l39 = __sub64($l43, $l14);
$t98 = ($l39 === 0);
if ($t98) { break 1; }
$l1 = ($l7 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t99 = __loadF64($l1 + 8);
$l6 = $t99;
$t100 = __loadF64($l1);
$l44 = $t100;
$l14 = 1;
do {
do {
$t101 = __loadI328U($l1 + 16);
$t102 = (($t101 & 1) === 0);
if ($t102) { break 1; }
$l35 = $l39;
$l45 = $l44;
$l46 = $l6;
break 2;
} while (false);
$l35 = __add64($l39, -1);
$l18 = ($l1 + (__mul32((($l35 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t103 = __loadF64($l18 + 8);
$l46 = $t103;
$t104 = __loadF64($l18);
$l45 = $t104;
$l14 = 0;
$t105 = __loadI328U($l18 + 16);
$t106 = $t105 & 1;
if ($t106) { break 1; }
$l45 = ($l44 + $l45) * (0.5);
$l46 = ($l6 + $l46) * (0.5);
$l35 = $l39;
} while (false);
do {
$t107 = __ltu64($l36, $l40);
if ($t107) { break 1; }
F68::run(($l8 + 112) & 0xFFFFFFFF, $l41, $l36, $l40, 56, 3057805571);
$t108 = __loadI32($l8 + 112);
$l41 = $t108;
$t109 = __loadI64($l8 + 120);
$l40 = $t109;
} while (false);
$l42 = __add64($l42, 1);
$l3 = __mul32((($l36 & 0xFFFFFFFF)), 56);
$l18 = ($l41 + $l3) & 0xFFFFFFFF;
__storeF64($l18 + 16, $l46);
__storeF64($l18 + 8, $l45);
__storeI328($l18, 0);
$l47 = $l45;
$l48 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l36, 1);
do {
do {
do {
do {
$t110 = !__ltu64($l14, $l35);
if ($t110) { break 1; }
$l12 = __add64($l14, 1);
$l18 = ($l1 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t111 = __loadF64($l18 + 8);
$l6 = $t111;
$t112 = __loadF64($l18);
$l44 = $t112;
do {
$t113 = __loadI328U($l18 + 16);
$t114 = (($t113 & 1) === 0);
if ($t114) { break 1; }
do {
$t115 = __ltu64($l13, $l40);
if ($t115) { break 1; }
F68::run(($l8 + 80) & 0xFFFFFFFF, $l41, $l13, $l40, 56, 3057805571);
$t116 = __loadI32($l8 + 80);
$l41 = $t116;
$t117 = __loadI64($l8 + 88);
$l40 = $t117;
} while (false);
$l18 = ($l41 + $l3) & 0xFFFFFFFF;
__storeF64((($l18 + 72) & 0xFFFFFFFF), $l6);
__storeF64((($l18 + 64) & 0xFFFFFFFF), $l44);
__storeI328((($l18 + 56) & 0xFFFFFFFF), 1);
break 5;
} while (false);
$l36 = $l35;
$l49 = $l45;
$l50 = $l46;
$t118 = ($l12 === $l35);
if ($t118) { break 3; }
do {
$t119 = __ltu64($l12, $l39);
if ($t119) { break 1; }
F41::run(1528902785, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = ($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t120 = __loadI328U($l18 + 16);
$t121 = (($t120 & 1) === 0);
if ($t121) { break 2; }
$l36 = __add64($l14, 2);
$t122 = __loadF64($l18 + 8);
$l50 = $t122;
$t123 = __loadF64($l18);
$l49 = $t123;
break 3;
} while (false);
do {
$t124 = __ltu64($l13, $l40);
if ($t124) { break 1; }
F68::run(($l8 + 96) & 0xFFFFFFFF, $l41, $l13, $l40, 56, 3057805571);
$t125 = __loadI32($l8 + 96);
$l41 = $t125;
$t126 = __loadI64($l8 + 104);
$l40 = $t126;
} while (false);
__storeI328((($l41 + (__mul32((($l13 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF), 3);
$l36 = __add64($l36, 2);
$l14 = $l43;
continue 6;
} while (false);
$t127 = __loadF64($l18 + 8);
$l50 = ($l6 + $t127) * (0.5);
$t128 = __loadF64($l18);
$l49 = ($l44 + $t128) * (0.5);
$l36 = $l12;
} while (false);
$l51 = $l49 + (($l44 - $l49) * (0.6666666666666666));
$l44 = $l47 + (($l44 - $l47) * (0.6666666666666666));
$l47 = $l50 + (($l6 - $l50) * (0.6666666666666666));
$l6 = $l48 + (($l6 - $l48) * (0.6666666666666666));
do {
$t129 = __ltu64($l13, $l40);
if ($t129) { break 1; }
F68::run(($l8 + 64) & 0xFFFFFFFF, $l41, $l13, $l40, 56, 3057805571);
$t130 = __loadI32($l8 + 64);
$l41 = $t130;
$t131 = __loadI64($l8 + 72);
$l40 = $t131;
} while (false);
$l18 = ($l41 + $l3) & 0xFFFFFFFF;
__storeF64((($l18 + 104) & 0xFFFFFFFF), $l50);
__storeF64((($l18 + 96) & 0xFFFFFFFF), $l49);
__storeF64((($l18 + 88) & 0xFFFFFFFF), $l47);
__storeF64((($l18 + 80) & 0xFFFFFFFF), $l51);
__storeF64((($l18 + 72) & 0xFFFFFFFF), $l6);
__storeF64((($l18 + 64) & 0xFFFFFFFF), $l44);
__storeI328((($l18 + 56) & 0xFFFFFFFF), 2);
$l12 = $l36;
$l44 = $l49;
$l6 = $l50;
} while (false);
$l3 = ($l3 + 56) & 0xFFFFFFFF;
$l36 = $l13;
$l14 = $l12;
$l47 = $l44;
$l48 = $l6;
continue 1;
}
} while (false);
break;
}
F41::run(1528902785, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 1264, $l40);
__storeI32($l8 + 1252, 0);
__storeI32($l8 + 1248, $l41);
__storeI64($l8 + 1256, $l36);
do {
$t132 = __ltu64($l33, $l32);
if ($t132) { break 1; }
F180::run(($l8 + 48) & 0xFFFFFFFF, $l31, $l33, $l32, 576, 1125002533);
$t133 = __loadI32($l8 + 48);
$l31 = $t133;
$t134 = __loadI64($l8 + 56);
$l32 = $t134;
} while (false);
$l30 = __sub64($l30, $l36);
__copy($__bloodpdfEngineM, ($l31 + (__mul32((($l33 & 0xFFFFFFFF)), 576))) & 0xFFFFFFFF, ($l8 + 768) & 0xFFFFFFFF, 576);
$l33 = __add64($l33, 1);
continue 3;
} while (false);
do {
$t135 = __ltu64($l13, $l17);
if ($t135) { break 1; }
$t136 = (((int)(($l16 === 0))) === 0);
if ($t136) { break 4; }
break 5;
} while (false);
do {
$t137 = __loadI328S((($l19 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t137;
$t138 = (__s32($l1) > __s32(4294967295));
if ($t138) { break 1; }
$t139 = (((int)(($l16 === 0))) === 0);
if ($t139) { break 4; }
break 5;
} while (false);
$l14 = 1;
$l36 = __add64($l13, 1);
do {
do {
$t140 = $l1 & 8;
if ($t140) { break 1; }
$l13 = $l36;
break 2;
} while (false);
do {
$t141 = __ltu64($l36, $l17);
if ($t141) { break 1; }
$t142 = (((int)(($l16 === 0))) === 0);
if ($t142) { break 5; }
break 6;
} while (false);
$l13 = __add64($l13, 2);
$t143 = __loadI648U((($l19 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = __add64($t143, 1);
} while (false);
do {
$t144 = __ltu64((__sub64($l12, $l15)), $l14);
if ($t144) { break 1; }
$l36 = __add64($l14, $l15);
$l18 = __mul32((($l15 & 0xFFFFFFFF)), 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t145 = (((int)(($l14 === 0))) === 0);
if ($t145) { break 1; }
$l15 = $l36;
continue 4;
} while (false);
do {
$t146 = __ltu64($l15, $l16);
if ($t146) { break 1; }
$t147 = ($l15 === -1);
if ($t147) { break 8; }
F68::run(($l8 + 32) & 0xFFFFFFFF, $l7, $l15, $l16, 24, 1197125581);
$t148 = __loadI32($l8 + 32);
$l7 = $t148;
$t149 = __loadI64($l8 + 40);
$l16 = $t149;
} while (false);
$l3 = ($l7 + $l18) & 0xFFFFFFFF;
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
__storeI328((($l3 + 16) & 0xFFFFFFFF), $l1);
$l14 = __add64($l14, -1);
$l18 = ($l18 + 24) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
break;
}
break;
}
$t150 = ($l16 === 0);
if ($t150) { break 2; }
} while (false);
F70::run($l7);
} while (false);
F127::run(($l8 + 768) & 0xFFFFFFFF);
break 16;
} while (false);
F44::run(598562790, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(562501266, 176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(562501266, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(562501266, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t151 = __loadI64($l0 + 8);
$l14 = $t151;
$l18 = __mul32((($l14 & 0xFFFFFFFF)), 576);
$t152 = __loadI64($l0 + 16);
$l16 = $t152;
$l15 = $l20;
$l11 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t153 = ($l15 === 0);
if ($t153) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 192) & 0xFFFFFFFF, $l11, 576);
do {
$t154 = ($l32 !== 0);
if ($t154) { break 1; }
F1039::run(($l8 + 192) & 0xFFFFFFFF);
} while (false);
$t155 = __loadI32($l0);
$l3 = $t155;
do {
$t156 = __ltu64($l14, $l16);
if ($t156) { break 1; }
F180::run(($l8 + 16) & 0xFFFFFFFF, $l3, $l14, $l16, 576, 1125002533);
$t157 = __loadI32($l8 + 16);
$l3 = $t157;
$t158 = __loadI64($l8 + 24);
$l16 = $t158;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l16);
__storeI32($l0, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + $l18) & 0xFFFFFFFF, ($l8 + 192) & 0xFFFFFFFF, 576);
$l14 = __add64($l14, 1);
__storeI64($l0 + 8, $l14);
$l15 = __add64($l15, -1);
$l11 = ($l11 + 576) & 0xFFFFFFFF;
$l18 = ($l18 + 576) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t159 = __loadI64(0 + 437080);
$l15 = $t159;
$l14 = $l15 & 4294967295;
__storeI64(0 + 437080, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l15 & -4294967296));
F1855::run($l31, ($l31) ? ((($l32 === 0)) ? $l20 : 0) : $l20, $l32);
__storeI6432(0 + 437080, $l15);
$l18 = 1;
break 2;
} while (false);
F1855::run($l31, $l33, $l32);
$l18 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 1344) & 0xFFFFFFFF;
return $l18;
}
}
