<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F150 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = __loadF64($l5);
$l10 = $t0;
do {
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 112);
$l10 = $l10 + $t2;
$t3 = __loadF64($l2 + 120);
__storeF64($l5, $l10 + $t3);
} while (false);
$t4 = __loadI64($l2 + 240);
$l11 = $t4;
__storeI64($l2 + 240, 0);
$t5 = __loadI64($l2 + 248);
$l12 = $t5;
__storeI64($l2 + 248, 0);
$t6 = __loadI64($l2 + 256);
$l13 = $t6;
__storeI64($l2 + 256, 0);
__storeI64($l9 + 8, $l11);
__storeI64($l9 + 16, $l12);
__storeI64($l9 + 24, $l13);
$t7 = __loadF64($l2 + 264);
$l14 = $t7;
do {
do {
$t8 = __loadI328U($l2 + 272);
$l15 = $t8;
$l16 = $l3 & $l15;
$t9 = $l16 & 1;
if ($t9) { break 1; }
$t10 = __loadI32($l2 + 228);
$l17 = $t10;
$t11 = F151::run($l0, $l17, $l15 ^ 1, $l3 ^ 1);
$l5 = $t11;
break 2;
} while (false);
$t12 = __loadI32($l2 + 228);
$l17 = $t12;
$l5 = $l17;
} while (false);
do {
do {
do {
do {
do {
do {
$t13 = __loadI64($l0 + 264);
$t14 = !__ltu64($l5, $t13);
if ($t14) { break 1; }
$t15 = __loadI32($l0 + 256);
$l18 = ($t15 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t16 = __loadF64($l4 + 40);
F142::run(($l9 + 256) & 0xFFFFFFFF, $l18, $t16);
F143::run(($l9 + 424) & 0xFFFFFFFF, $l18);
__storeI64($l9 + 248, 0);
__storeI64($l9 + 240, 0);
__storeI64($l9 + 232, 0);
__storeI64($l9 + 224, 0);
$t17 = __loadI64($l9 + 424);
__storeI64($l9 + 288, $t17);
$t18 = __loadI64($l9 + 432);
__storeI64($l9 + 296, $t18);
$t19 = __loadI64($l9 + 440);
__storeI64($l9 + 304, $t19);
$t20 = __loadI64($l9 + 448);
__storeI64($l9 + 312, $t20);
$l19 = ($l0 + 2000) & 0xFFFFFFFF;
$t21 = F144::run($l19, ($l9 + 224) & 0xFFFFFFFF);
$l20 = $t21;
$l21 = 0;
$l22 = 0;
do {
$t22 = __loadI32($l2 + 232);
$l23 = $t22;
$t23 = ($l23 < 14);
if ($t23) { break 1; }
$t24 = __loadI64($l1 + 32);
$l22 = (int)(__ltu64(((($l23 + 4294967282) & 0xFFFFFFFF)), $t24));
} while (false);
$t25 = __loadF64($l2 + 144);
$l24 = $t25;
$t26 = __loadF64($l2 + 152);
$l25 = $t26;
$t27 = __loadF64($l2 + 160);
$t28 = __loadF64($l2 + 168);
$t29 = __loadF64($l2 + 176);
$t30 = __loadF64($l2 + 184);
$t31 = __loadF64($l2 + 192);
$t32 = __loadF64($l2 + 200);
$t33 = F119::run($l22, $l2, $l24, $l25, $t27, $t28, $t29, $t30, $t31, $t32, $l4);
$t34 = __loadF64($l4 + 16);
$t35 = __loadF64($l2 + 216);
$l26 = ($t33 + $t34) + $t35;
$t36 = F152::run(0.0, $l10 - $l14);
$l10 = $t36;
$t37 = __loadF64($l2 + 96);
$l27 = ($l15 & 1) ? $t37 : (0.0);
$t38 = __loadF64($l2 + 112);
$t39 = F152::run(0.0, ($l10 - $l27) - (($l3 & 1) ? $t38 : (0.0)));
$l28 = $t39;
$l3 = 0;
do {
$t40 = __loadI64($l9 + 16);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$l21 = 0;
$l3 = 0;
$t42 = __loadI32($l9 + 8);
$l4 = $t42;
$t43 = __loadI328U($l4 + 102);
$t44 = ($t43 !== 1);
if ($t44) { break 1; }
$l21 = 0;
$l3 = 0;
$t45 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$t46 = ($t45 !== 0);
if ($t46) { break 1; }
do {
$t47 = __loadI3216U($l4 + 100);
$l15 = $t47;
$t48 = $l15;
if ($t48) { break 1; }
$l21 = 0;
$l3 = 0;
break 2;
} while (false);
$l21 = 0;
$l3 = 0;
$t49 = __loadI32($l4 + 84);
$t50 = __loadI32($l0 + 304);
$t51 = ($t49 !== $t50);
if ($t51) { break 1; }
$l21 = 0;
$l3 = 0;
$t52 = F153::run($l18);
$t53 = $t52 & 1;
if ($t53) { break 1; }
$t54 = __loadI32($l4 + 96);
$l3 = $t54;
$t55 = __loadI64($l9 + 24);
F154::run($l4, 1, $t55);
__storeI64($l9 + 24, 0);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
$l21 = $l15;
} while (false);
__storeF64($l9 + 208, $l10);
$l10 = $l26 - $l24;
$t56 = __loadF64($l2 + 128);
$l26 = $t56;
__storeF64($l9 + 200, $l10 - $l26);
$t57 = __loadF64($l2 + 208);
$l29 = $t57;
__storeF64($l9 + 192, $l14 + $l29);
$l24 = $l24 + $l25;
$t58 = __loadF64($l2 + 136);
__storeF64($l9 + 216, ($l26 + $l24) + $t58);
F145::run(($l9 + 320) & 0xFFFFFFFF, 1, ($l9 + 192) & 0xFFFFFFFF, $l5, $l20, $l3, $l21, ($l9 + 8) & 0xFFFFFFFF);
__storeF64($l9 + 184, $l24);
__storeF64($l9 + 176, $l28);
__storeF64($l9 + 168, $l10);
__storeF64($l9 + 160, $l29 + ($l14 + $l27));
$l5 = ($l0 + 3080) & 0xFFFFFFFF;
F146::run(($l9 + 320) & 0xFFFFFFFF, ($l9 + 160) & 0xFFFFFFFF, $l19, $l5);
do {
$t59 = __loadI328U($l2 + 236);
$t60 = ($l16 | $t59) & 1;
if ($t60) { break 1; }
$t61 = F147::run(($l9 + 320) & 0xFFFFFFFF, $l5);
$l11 = $t61;
$t62 = __loadI64($l0 + 3088);
$l12 = $t62;
$t63 = !__ltu64($l11, $l12);
if ($t63) { break 3; }
$t64 = __loadI32($l0 + 3080);
$l3 = $t64;
$t65 = __loadI32($l2 + 224);
$l4 = $t65;
do {
$t66 = __loadI64($l0 + 3096);
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l3);
F148::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$t68 = __loadI32($l9 + 456);
$l3 = $t68;
$t69 = __loadI64($l9 + 464);
$l12 = $t69;
$t70 = __loadI64($l9 + 472);
__storeI64($l0 + 3096, $t70);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
} while (false);
__storeI32((((($l3 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF), $l4);
} while (false);
do {
$t71 = __loadI64($l2 + 88);
$l11 = $t71;
$t72 = __loadI64($l2 + 80);
$t73 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t72) === 0);
if ($t73) { break 1; }
$t74 = F147::run(($l9 + 320) & 0xFFFFFFFF, $l5);
$l11 = $t74;
$t75 = __loadI64($l2 + 88);
$l12 = $t75;
__storeI64($l9 + 152, $l12);
$t76 = __loadI64($l2 + 80);
__storeI64($l9 + 144, $t76);
$t77 = __loadI64($l2 + 72);
__storeI64($l9 + 136, $t77);
do {
do {
$t78 = ($l12 > 0);
if ($t78) { break 1; }
$t79 = ($l12 !== -5764607523034234880);
if ($t79) { break 2; }
} while (false);
F73::run(($l9 + 136) & 0xFFFFFFFF);
} while (false);
$t80 = __loadI64($l0 + 3088);
$l12 = $t80;
$t81 = !__ltu64($l11, $l12);
if ($t81) { break 4; }
$t82 = __loadI32($l0 + 3080);
$l3 = $t82;
do {
$t83 = __loadI64($l0 + 3096);
$t84 = ($t83 !== 0);
if ($t84) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l3);
F148::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$t85 = __loadI32($l9 + 456);
$l3 = $t85;
$t86 = __loadI64($l9 + 464);
$l12 = $t86;
$t87 = __loadI64($l9 + 472);
__storeI64($l0 + 3096, $t87);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
} while (false);
$l4 = ($l3 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 264) & 0xFFFFFFFF;
do {
$t88 = __loadI64((($l4 + 280) & 0xFFFFFFFF));
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F64::run($l3);
} while (false);
$t90 = __loadI64($l9 + 152);
__storeI64($l3 + 16, $t90);
$t91 = __loadI64($l9 + 144);
__storeI64($l3 + 8, $t91);
$t92 = __loadI64($l9 + 136);
__storeI64($l3, $t92);
} while (false);
$t93 = __loadI64($l0 + 264);
$t94 = !__ltu64($l17, $t93);
if ($t94) { break 4; }
do {
$t95 = __loadI32($l0 + 256);
$l3 = ($t95 + (__mul32($l17, 3128))) & 0xFFFFFFFF;
$t96 = __loadI328U($l3 + 3036);
$t97 = ($t96 === 0);
if ($t97) { break 1; }
$t98 = __loadI32($l3 + 2984);
$t99 = ($t98 === 2294967296);
if ($t99) { break 1; }
$t100 = F147::run(($l9 + 320) & 0xFFFFFFFF, $l5);
$l11 = $t100;
$t101 = __loadI64($l0 + 3088);
$l12 = $t101;
$t102 = !__ltu64($l11, $l12);
if ($t102) { break 6; }
$t103 = __loadI32($l0 + 3080);
$l5 = $t103;
$t104 = __loadI32($l3 + 2984);
$l4 = $t104;
do {
$t105 = __loadI64($l0 + 3096);
$t106 = ($t105 !== 0);
if ($t106) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l5);
F148::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$t107 = __loadI32($l9 + 456);
$l5 = $t107;
$t108 = __loadI64($l9 + 464);
$l12 = $t108;
$t109 = __loadI64($l9 + 472);
__storeI64($l0 + 3096, $t109);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l5);
} while (false);
__storeI32((((($l5 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l4);
} while (false);
do {
$t110 = F155::run($l3);
$t111 = (($t110 & 1) === 0);
if ($t111) { break 1; }
$l15 = ($l0 + 3248) & 0xFFFFFFFF;
$t112 = __loadF64($l9 + 328);
$t113 = __loadF64($l9 + 424);
$l24 = $t113;
$l25 = $t112 + $l24;
$t114 = __loadF64($l9 + 320);
$t115 = __loadF64($l9 + 448);
$l10 = $t115;
$l14 = $t114 + $l10;
$t116 = __loadF64($l9 + 336);
$t117 = __loadF64($l9 + 432);
$t118 = F152::run(0.0, ($t116 - $l10) - $t117);
$l10 = $t118;
$t119 = __loadF64($l9 + 344);
$t120 = __loadF64($l9 + 440);
$t121 = F152::run(0.0, ($t119 - $l24) - $t120);
$l24 = $t121;
$t122 = F156::run($l3);
$l17 = $t122 & 1;
$t123 = __loadI32($l2 + 224);
$l4 = $t123;
$t124 = __loadI64($l0 + 3256);
$l12 = $t124;
$t125 = __loadI328U($l3 + 3104);
$l21 = $t125;
$l11 = 0;
$l5 = 0;
$t126 = __loadI32($l0 + 3248);
$l22 = $t126;
$l3 = $l22;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t127 = ($l12 === $l11);
if ($t127) { break 2; }
do {
$t128 = __loadI32($l3);
$t129 = ($t128 !== $l4);
if ($t129) { break 1; }
$l10 = $l14 + $l10;
$t130 = __loadF64($l3 + 8);
$l27 = $t130;
$t131 = F157::run($l27, $l14);
$l14 = $t131;
$t132 = __loadF64($l3 + 16);
$l28 = $t132;
$t133 = F157::run($l28, $l25);
$l26 = $t133;
$t134 = __loadF64($l3 + 24);
$t135 = F152::run($l27 + $t134, $l10);
$l10 = $t135;
$t136 = __loadF64($l3 + 32);
$t137 = F152::run($l28 + $t136, $l25 + $l24);
$l24 = $t137;
$t138 = !__ltu64($l11, $l12);
if ($t138) { break 11; }
do {
$t139 = __loadI64($l0 + 3264);
$t140 = ($t139 !== 0);
if ($t140) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l22);
F158::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12);
$t141 = __loadI32($l9 + 456);
$l22 = $t141;
$t142 = __loadI64($l9 + 464);
$l11 = $t142;
$t143 = __loadI64($l9 + 472);
__storeI64($l0 + 3264, $t143);
__storeI64($l0 + 3256, $l11);
__storeI32($l0 + 3252, 0);
__storeI32($l0 + 3248, $l22);
} while (false);
$l10 = $l10 - $l14;
$l24 = $l24 - $l26;
$l3 = ($l22 + (__mul32($l5, 48))) & 0xFFFFFFFF;
__storeI32($l3, $l4);
break 4;
} while (false);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$t144 = F74::run($l15, 48, 2835302127);
$l3 = $t144;
__storeI32($l3, $l4);
$l26 = $l25;
} while (false);
__storeI328($l3 + 41, $l17);
__storeI328($l3 + 40, $l21);
__storeF64($l3 + 32, $l24);
__storeF64($l3 + 24, $l10);
__storeF64($l3 + 16, $l26);
__storeF64($l3 + 8, $l14);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, ($l9 + 320) & 0xFFFFFFFF, 104);
F64::run(($l2 + 72) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l2, 0, 240);
F114::run((($l7 === 0)) ? $l8 : (((($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF), ($l9 + 32) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l9 + 480) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1417651063, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 284);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 399);
throw new \RuntimeException('wasm trap: unreachable');
}
}
