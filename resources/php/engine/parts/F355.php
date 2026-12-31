<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F355 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l5 = ($__bloodpdfEngineG0 - 6176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = (($l2 & 255) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 4760);
$l3 = $t2;
$t3 = __loadI32($l0 + 5168);
$l2 = $t3;
$l6 = $l2;
$t4 = !__ltu64($l6, $l3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 4752);
$l7 = ($t5 + (__mul32($l2, 896))) & 0xFFFFFFFF;
$t6 = __loadI64((($l7 + 600) & 0xFFFFFFFF));
$l8 = $t6;
$t7 = ($l8 === 0);
if ($t7) { break 1; }
$t8 = __loadI32($l7 + 592);
$l9 = __add64($l8, -1);
$l10 = ($l9 & 0xFFFFFFFF);
$l7 = ($t8 + (__mul32($l10, 104))) & 0xFFFFFFFF;
$t9 = __loadI328U($l7 + 102);
$t10 = ($t9 !== 10);
if ($t10) { break 1; }
do {
$t11 = __loadI32($l7 + 92);
$l11 = $t11;
$t12 = ($l11 === 4294967295);
if ($t12) { break 1; }
$t13 = __loadI64($l0 + 4736);
$l12 = $t13;
$l8 = $l11;
$t14 = !__ltu64($l8, $l12);
if ($t14) { break 1; }
$t15 = __loadI32($l0 + 4728);
$l13 = $t15;
$t16 = __loadI328U((($l13 + (__mul32($l11, 672))) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = $l4 & 1;
if ($t18) { break 2; }
do {
do {
$t19 = __loadI64($l0 + 4744);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$l4 = 0;
break 2;
} while (false);
__storeI64($l5 + 6152, 0);
__storeI64($l5 + 6168, 0);
__storeI64($l5 + 6160, $l12);
__storeI32($l5 + 6152, $l13);
F255::run(($l5 + 6152) & 0xFFFFFFFF, $l12, $l12, 1381128693);
$t21 = __loadI32($l5 + 6152);
$l13 = $t21;
__storeI32($l0 + 4728, $l13);
$t22 = __loadI64($l5 + 6160);
__storeI64($l0 + 4736, $t22);
$t23 = __loadI64($l5 + 6168);
__storeI64($l0 + 4744, $t23);
$t24 = __loadI328U((($l13 + (__mul32($l11, 672))) & 0xFFFFFFFF));
$l4 = (int)(($t24 === 0));
} while (false);
$l2 = ($l13 + (__mul32($l11, 672))) & 0xFFFFFFFF;
__storeI328($l2, 0);
$t25 = __loadI32($l2 + 108);
__storeI32($l5 + 115, $t25);
$t26 = __loadI32($l2 + 105);
__storeI32($l5 + 112, $t26);
$t27 = $l4;
if ($t27) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 15) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 97);
do {
$t28 = __loadI64($l0 + 4736);
$l3 = $t28;
$t29 = !__ltu64($l8, $l3);
if ($t29) { break 1; }
$t30 = __loadI32($l0 + 4728);
$l2 = $t30;
do {
$t31 = __loadI64($l0 + 4744);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l5 + 6128, 0);
__storeI64($l5 + 6144, 0);
__storeI64($l5 + 6136, $l3);
__storeI32($l5 + 6128, $l2);
F255::run(($l5 + 6128) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$t33 = __loadI32($l5 + 6128);
$l2 = $t33;
__storeI32($l0 + 4728, $l2);
$t34 = __loadI64($l5 + 6136);
__storeI64($l0 + 4736, $t34);
$t35 = __loadI64($l5 + 6144);
__storeI64($l0 + 4744, $t35);
} while (false);
$l4 = (($l5 + 112) & 0xFFFFFFFF) | 1;
do {
$l2 = ($l2 + (__mul32($l11, 672))) & 0xFFFFFFFF;
$t36 = __loadI328U($l2);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
F856::run($l2);
} while (false);
__storeI328($l2, 1);
__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, 104);
__storeI328($l2 + 105, 1);
$t38 = __loadI32($l4);
__storeI32($l2 + 106, $t38);
$t39 = __loadI3216U($l4 + 4);
__storeI3216($l2 + 110, $t39);
break 3;
} while (false);
F41::run(690564346, 105);
throw new \RuntimeException('wasm trap: unreachable');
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
$t40 = __loadI64($l0 + 3728);
$l8 = $t40;
$t41 = __loadI32($l1 + 84);
$l4 = $t41;
$t42 = !__ltu64($l4, $l8);
if ($t42) { break 1; }
$l14 = ($l0 + 3464) & 0xFFFFFFFF;
$t43 = __loadI32($l0 + 3720);
$l13 = $t43;
$l4 = ($l13 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t44 = __loadI3216U($l4 + 2533);
__storeI3216($l5 + 6004, $t44);
$t45 = __loadI328U($l4 + 2535);
__storeI328($l5 + 6006, $t45);
do {
$t46 = __loadI328U($l4 + 2532);
$l11 = $t46;
$t47 = ($l11 === 0);
if ($t47) { break 1; }
$t48 = ($l11 === 1);
if ($t48) { break 1; }
$t49 = __loadF64($l4 + 2520);
$l15 = $t49;
$t50 = (((int)(($l15 > (0.0)))) === 0);
if ($t50) { break 1; }
$t51 = __loadI32($l7 + 84);
$l7 = $t51;
$t52 = !__ltu64($l7, $l8);
if ($t52) { break 3; }
$t53 = __loadI32($l4 + 2528);
$l16 = $t53;
$l4 = ($l13 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t54 = __loadI328U($l4 + 2564);
$l13 = $t54;
$t55 = __loadF64($l4 + 2552);
$l17 = $t55;
$t56 = F962::run($l15, $l11);
$t57 = F962::run($l17, $l13);
$t58 = (__s32($t56) <= __s32($t57));
if ($t58) { break 1; }
F365::run(($l5 + 3064) & 0xFFFFFFFF, $l14, $l7);
__storeI328($l5 + 5628, $l11);
__storeI32($l5 + 5624, $l16);
__storeF64($l5 + 5616, $l15);
$t59 = __loadI3216U($l5 + 6004);
__storeI3216($l5 + 5629, $t59);
$t60 = __loadI328U($l5 + 6006);
__storeI328($l5 + 5631, $t60);
$t61 = F168::run($l14, ($l5 + 3064) & 0xFFFFFFFF);
$l7 = $t61;
$t62 = __loadI64($l0 + 4760);
$l3 = $t62;
$t63 = !__ltu64($l6, $l3);
if ($t63) { break 4; }
$t64 = __loadI32($l0 + 4752);
$l4 = $t64;
do {
$t65 = __loadI64($l0 + 4768);
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l5 + 6104, 0);
__storeI64($l5 + 6120, 0);
__storeI64($l5 + 6112, $l3);
__storeI32($l5 + 6104, $l4);
F363::run(($l5 + 6104) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$t67 = __loadI32($l5 + 6104);
$l4 = $t67;
__storeI32($l0 + 4752, $l4);
$t68 = __loadI64($l5 + 6112);
__storeI64($l0 + 4760, $t68);
$t69 = __loadI64($l5 + 6120);
__storeI64($l0 + 4768, $t69);
} while (false);
$l4 = ($l4 + (__mul32($l2, 896))) & 0xFFFFFFFF;
$t70 = __loadI64($l4 + 600);
$l3 = $t70;
$t71 = !__ltu64($l9, $l3);
if ($t71) { break 5; }
$t72 = __loadI32($l4 + 592);
$l11 = $t72;
do {
$t73 = __loadI64($l4 + 608);
$t74 = ($t73 !== 0);
if ($t74) { break 1; }
__storeI64($l5 + 6080, 0);
__storeI64($l5 + 6096, 0);
__storeI64($l5 + 6088, $l3);
__storeI32($l5 + 6080, $l11);
F353::run(($l5 + 6080) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$t75 = __loadI32($l5 + 6080);
$l11 = $t75;
__storeI32($l4 + 592, $l11);
$t76 = __loadI64($l5 + 6088);
__storeI64($l4 + 600, $t76);
$t77 = __loadI64($l5 + 6096);
__storeI64($l4 + 608, $t77);
} while (false);
__storeI32((($l11 + (__mul32($l10, 104))) & 0xFFFFFFFF) + 84, $l7);
$t78 = __loadI64($l0 + 4760);
$l3 = $t78;
} while (false);
$t79 = !__ltu64($l6, $l3);
if ($t79) { break 5; }
$t80 = __loadI32($l0 + 4752);
$l18 = __mul32($l2, 896);
$l2 = ($t80 + $l18) & 0xFFFFFFFF;
$t81 = __loadI64($l2 + 600);
$t82 = !__ltu64($l9, $t81);
if ($t82) { break 6; }
$t83 = __loadI32($l2 + 592);
$l19 = __mul32($l10, 104);
$l2 = ($t83 + $l19) & 0xFFFFFFFF;
$t84 = __loadF64($l2);
$t85 = __loadF64($l1);
$l20 = $t84 - $t85;
$t86 = __loadI64($l2 + 40);
$l21 = $t86;
$l22 = ($l5 + 2685) & 0xFFFFFFFF;
$t87 = __loadI64($l1 + 40);
$l8 = $t87;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l23;
$t88 = ($l12 === $l21);
if ($t88) { break 16; }
$t89 = __loadI64($l0 + 4760);
$t90 = !__ltu64($l6, $t89);
if ($t90) { break 8; }
$t91 = __loadI32($l0 + 4752);
$l2 = ($t91 + $l18) & 0xFFFFFFFF;
$t92 = __loadI64($l2 + 600);
$t93 = !__ltu64($l9, $t92);
if ($t93) { break 9; }
$t94 = __loadI32($l2 + 592);
$l2 = ($t94 + $l19) & 0xFFFFFFFF;
$t95 = __loadI64($l2 + 40);
$t96 = !__ltu64($l12, $t95);
if ($t96) { break 10; }
$l23 = __add64($l12, 1);
$t97 = __loadI32($l2 + 32);
$l24 = __mul32((($l12 & 0xFFFFFFFF)), 104);
$l10 = ($t97 + $l24) & 0xFFFFFFFF;
$t98 = __loadI328U($l10 + 102);
$t99 = ($t98 !== 11);
if ($t99) { continue 1; }
$t100 = __loadI64($l0 + 3728);
$l25 = $t100;
$t101 = __loadI32($l10 + 84);
$l2 = $t101;
$t102 = !__ltu64($l2, $l25);
if ($t102) { break 11; }
$t103 = __loadI32($l0 + 3720);
$l11 = $t103;
$l2 = ($l11 + (__mul32($l2, 2936))) & 0xFFFFFFFF;
$t104 = __loadI3216U($l2 + 2565);
__storeI3216($l5 + 3060, $t104);
$t105 = __loadI328U($l2 + 2567);
__storeI328($l5 + 3062, $t105);
$t106 = __loadF64($l10);
$l15 = $t106;
$l26 = $l15 + (0.5);
$t107 = __loadF64($l10 + 16);
$l17 = ($l15 + $t107) + (-0.5);
$t108 = __loadI32($l2 + 2560);
$l27 = $t108;
$l3 = 0;
$t109 = __loadF64($l2 + 2552);
$l28 = $t109;
$t110 = __loadI328U($l2 + 2564);
$l29 = $t110;
$t111 = F962::run($l28, $l29);
$l30 = $t111;
$l7 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = __mul32((($l3 & 0xFFFFFFFF)), 104);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t112 = ($l8 === $l3);
if ($t112) { break 2; }
do {
do {
$t113 = __loadI32($l1 + 32);
$l4 = ($t113 + $l2) & 0xFFFFFFFF;
$t114 = __loadI328U((($l4 + 102) & 0xFFFFFFFF));
$t115 = ($t114 !== 11);
if ($t115) { break 1; }
$t116 = __loadF64($l4);
$l15 = $l20 + $t116;
$t117 = (((int)(($l15 < $l17))) === 0);
if ($t117) { break 1; }
$t118 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
$t119 = (((int)((($l15 + $t118) > $l26))) === 0);
if ($t119) { break 1; }
$t120 = __loadI32((($l4 + 84) & 0xFFFFFFFF));
$l4 = $t120;
$t121 = !__ltu64($l4, $l25);
if ($t121) { break 17; }
$l4 = ($l11 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t122 = __loadI3216U($l4 + 2533);
__storeI3216($l5 + 3056, $t122);
$t123 = __loadI328U($l4 + 2535);
__storeI328($l5 + 3058, $t123);
$t124 = __loadI32($l4 + 2528);
$l13 = $t124;
$t125 = __loadF64($l4 + 2520);
$l15 = $t125;
$t126 = __loadI328U($l4 + 2532);
$l4 = $t126;
$t127 = F962::run($l15, $l4);
$l16 = $t127;
$t128 = (__s32($l16) > __s32($l7));
if ($t128) { break 2; }
} while (false);
$l3 = __add64($l3, 1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l3 = __add64($l3, 1);
$t129 = __loadI328U($l5 + 3058);
__storeI328($l5 + 3062, $t129);
$t130 = __loadI3216U($l5 + 3056);
__storeI3216($l5 + 3060, $t130);
$l27 = $l13;
$l28 = $l15;
$l29 = $l4;
$l7 = $l16;
continue 2;
} while (false);
break;
}
$t131 = (__s32($l7) <= __s32($l30));
if ($t131) { continue 1; }
$t132 = __loadI32($l10 + 84);
F365::run(($l5 + 120) & 0xFFFFFFFF, $l14, $t132);
$t133 = __loadI3216U($l5 + 3060);
__storeI3216($l22, $t133);
$t134 = __loadI328U($l5 + 3062);
__storeI328($l22 + 2, $t134);
__storeI328($l5 + 2684, $l29);
__storeI32($l5 + 2680, $l27);
__storeF64($l5 + 2672, $l28);
$t135 = F168::run($l14, ($l5 + 120) & 0xFFFFFFFF);
$l7 = $t135;
$t136 = __loadI64($l0 + 4760);
$l3 = $t136;
$t137 = !__ltu64($l6, $l3);
if ($t137) { break 13; }
$t138 = __loadI32($l0 + 4752);
$l2 = $t138;
do {
$t139 = __loadI64($l0 + 4768);
$t140 = ($t139 !== 0);
if ($t140) { break 1; }
__storeI64($l5 + 6056, 0);
__storeI64($l5 + 6072, 0);
__storeI64($l5 + 6064, $l3);
__storeI32($l5 + 6056, $l2);
F363::run(($l5 + 6056) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$t141 = __loadI32($l5 + 6056);
$l2 = $t141;
__storeI32($l0 + 4752, $l2);
$t142 = __loadI64($l5 + 6064);
__storeI64($l0 + 4760, $t142);
$t143 = __loadI64($l5 + 6072);
__storeI64($l0 + 4768, $t143);
} while (false);
$l2 = ($l2 + $l18) & 0xFFFFFFFF;
$t144 = __loadI64($l2 + 600);
$l3 = $t144;
$t145 = !__ltu64($l9, $l3);
if ($t145) { break 14; }
$t146 = __loadI32($l2 + 592);
$l4 = $t146;
do {
$t147 = __loadI64($l2 + 608);
$t148 = ($t147 !== 0);
if ($t148) { break 1; }
__storeI64($l5 + 6032, 0);
__storeI64($l5 + 6048, 0);
__storeI64($l5 + 6040, $l3);
__storeI32($l5 + 6032, $l4);
F353::run(($l5 + 6032) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$t149 = __loadI32($l5 + 6032);
$l4 = $t149;
__storeI32($l2 + 592, $l4);
$t150 = __loadI64($l5 + 6040);
__storeI64($l2 + 600, $t150);
$t151 = __loadI64($l5 + 6048);
__storeI64($l2 + 608, $t151);
} while (false);
$l2 = ($l4 + $l19) & 0xFFFFFFFF;
$t152 = __loadI64($l2 + 40);
$l3 = $t152;
$t153 = !__ltu64($l12, $l3);
if ($t153) { break 15; }
$t154 = __loadI32($l2 + 32);
$l4 = $t154;
do {
$t155 = __loadI64($l2 + 48);
$t156 = ($t155 !== 0);
if ($t156) { break 1; }
__storeI64($l5 + 6008, 0);
__storeI64($l5 + 6024, 0);
__storeI64($l5 + 6016, $l3);
__storeI32($l5 + 6008, $l4);
F353::run(($l5 + 6008) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$t157 = __loadI32($l5 + 6008);
$l4 = $t157;
__storeI32($l2 + 32, $l4);
$t158 = __loadI64($l5 + 6016);
__storeI64($l2 + 40, $t158);
$t159 = __loadI64($l5 + 6024);
__storeI64($l2 + 48, $t159);
} while (false);
__storeI32((($l4 + $l24) & 0xFFFFFFFF) + 84, $l7);
continue 1;
}
} while (false);
F41::run(690564346, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(690564346, 351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 6176) & 0xFFFFFFFF;
}
}
