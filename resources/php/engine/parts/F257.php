<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F257 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l10 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = $l7 ^ 1;
$t0 = __loadI32($l3 + 228);
$l12 = $t0;
do {
do {
$l13 = $l6 ^ 1;
$t1 = $l13 & 1;
if ($t1) { break 1; }
$l14 = $l12;
$t2 = (($l11 & 1) === 0);
if ($t2) { break 2; }
} while (false);
$t3 = F267::run($l1, $l12, $l13, $l11);
$l14 = $t3;
} while (false);
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l14, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l13 = ($t6 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t7 = __loadF64($l8 + 40);
F148::run(($l10 + 104) & 0xFFFFFFFF, $l13, $t7);
F149::run(($l10 + 272) & 0xFFFFFFFF, $l13);
__storeI64($l10 + 96, 0);
__storeI64($l10 + 88, 0);
__storeI64($l10 + 80, 0);
__storeI64($l10 + 72, 0);
$t8 = __loadI64($l10 + 272);
__storeI64($l10 + 136, $t8);
$t9 = __loadI64($l10 + 280);
__storeI64($l10 + 144, $t9);
$t10 = __loadI64($l10 + 288);
__storeI64($l10 + 152, $t10);
$t11 = __loadI64($l10 + 296);
__storeI64($l10 + 160, $t11);
$l15 = ($l1 + 1880) & 0xFFFFFFFF;
$t12 = F252::run($l15, ($l10 + 72) & 0xFFFFFFFF);
$l16 = $t12;
$l11 = 0;
do {
$t13 = __loadI32($l3 + 232);
$l17 = $t13;
$t14 = ($l17 < 14);
if ($t14) { break 1; }
$t15 = __loadI64($l2 + 32);
$l11 = (int)(__ltu64(((($l17 + 4294967282) & 0xFFFFFFFF)), $t15));
} while (false);
$t16 = __loadF64($l3 + 144);
$l18 = $t16;
$t17 = __loadF64($l3 + 152);
$l19 = $t17;
$t18 = __loadF64($l3 + 160);
$t19 = __loadF64($l3 + 168);
$t20 = __loadF64($l3 + 176);
$t21 = __loadF64($l3 + 184);
$t22 = __loadF64($l3 + 192);
$t23 = __loadF64($l3 + 200);
$t24 = F228::run($l11, $l3, $l18, $l19, $t18, $t19, $t20, $t21, $t22, $t23, $l8);
$l20 = $t24;
$t25 = __loadF64($l8 + 16);
$l21 = $t25;
$l22 = 0.0;
$l5 = $l5 - $l4;
$l23 = (__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l5))[1]) & 9223372036854775807))) ? (0.0) : $l5;
$l8 = (int)(($l5 > (0.0)));
$l5 = 0.0;
do {
$t26 = (($l6 & 1) === 0);
if ($t26) { break 1; }
$t27 = __loadF64($l3 + 96);
$l5 = $t27;
} while (false);
$l21 = $l20 + $l21;
$t28 = __loadF64($l3 + 216);
$l24 = $t28;
$l20 = ($l8) ? $l23 : (0.0);
do {
$t29 = (($l7 & 1) === 0);
if ($t29) { break 1; }
$t30 = __loadF64($l3 + 112);
$l22 = $t30;
} while (false);
$l21 = $l21 + $l24;
$l22 = ($l20 - $l5) - $l22;
$l22 = (($l22 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l22))[1]) & 9223372036854775807))) ? (0.0) : $l22) : (0.0);
$l8 = 0;
$l7 = 0;
$t31 = __loadI64($l9 + 8);
$t32 = ($t31 !== 1);
if ($t32) { break 3; }
$l8 = 0;
$l7 = 0;
$t33 = __loadI32($l9);
$l6 = $t33;
$t34 = __loadI328U($l6 + 102);
$t35 = ($t34 !== 1);
if ($t35) { break 3; }
$l8 = 0;
$l7 = 0;
$t36 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$t37 = ($t36 !== 0);
if ($t37) { break 3; }
$t38 = __loadI3216U($l6 + 100);
$l11 = $t38;
$t39 = ($l11 === 0);
if ($t39) { break 2; }
$l8 = 0;
$l7 = 0;
$t40 = __loadI32($l6 + 84);
$t41 = __loadI32($l1 + 304);
$t42 = ($t40 !== $t41);
if ($t42) { break 3; }
$l8 = 0;
$l7 = 0;
$t43 = F268::run($l13);
$t44 = $t43 & 1;
if ($t44) { break 3; }
$t45 = __loadF64($l3 + 128);
$t46 = ($t45 != (0.0));
if ($t46) { break 2; }
$t47 = __loadI32($l6 + 96);
$l7 = $t47;
$t48 = __loadI32($l9);
$t49 = __loadI64($l9 + 8);
$t50 = __loadI64($l9 + 16);
F142::run($t48, $t49, $t50);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
$l8 = $l11;
break 3;
} while (false);
F41::run(1417651063, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
$l7 = 0;
} while (false);
__storeI3216($l10 + 270, 1);
__storeI32($l10 + 260, 4294967295);
__storeI32($l10 + 256, $l16);
__storeI32($l10 + 252, $l14);
__storeI32($l10 + 248, 0);
__storeI64($l10 + 224, -4167731427214848790);
__storeI3216($l10 + 268, $l8);
__storeI32($l10 + 264, $l7);
__storeF64($l10 + 184, $l20);
__storeI64($l10 + 240, -4167731427214848790);
__storeI64($l10 + 232, 0);
$l20 = $l21 - $l18;
$t51 = __loadF64($l3 + 128);
$l21 = $t51;
__storeF64($l10 + 176, $l20 - $l21);
$t52 = __loadF64($l3 + 208);
$l23 = $t52;
__storeF64($l10 + 168, $l4 + $l23);
$l18 = $l18 + $l19;
$t53 = __loadF64($l3 + 136);
__storeF64($l10 + 192, ($l21 + $l18) + $t53);
__storeF64($l10 + 40, $l23 + ($l4 + $l5));
__storeF64($l10 + 48, $l20);
__storeF64($l10 + 56, $l22);
__storeF64($l10 + 64, $l18);
$t54 = __loadI64($l9 + 16);
__storeI64($l10 + 216, $t54);
$t55 = __loadI64($l9 + 8);
__storeI64($l10 + 208, $t55);
$t56 = __loadI64($l9);
__storeI64($l10 + 200, $t56);
$l9 = ($l1 + 2808) & 0xFFFFFFFF;
F253::run(($l10 + 168) & 0xFFFFFFFF, ($l10 + 40) & 0xFFFFFFFF, $l15, $l9);
do {
do {
do {
do {
$t57 = __loadI64((($l3 + 88) & 0xFFFFFFFF));
$l25 = $t57;
$t58 = __loadI64((($l3 + 80) & 0xFFFFFFFF));
$t59 = (((($l25 < -6917529027641081856)) ? ((__shru64($l25, 56)) & 31) : $t58) === 0);
if ($t59) { break 1; }
$t60 = F254::run(($l10 + 168) & 0xFFFFFFFF, $l9);
$l25 = $t60;
$t61 = __loadI64($l3 + 88);
$l26 = $t61;
__storeI64($l10 + 32, $l26);
$t62 = __loadI64($l3 + 80);
__storeI64($l10 + 24, $t62);
$t63 = __loadI64($l3 + 72);
__storeI64($l10 + 16, $t63);
do {
do {
$t64 = ($l26 > 0);
if ($t64) { break 1; }
$t65 = ($l26 !== -5764607523034234880);
if ($t65) { break 2; }
} while (false);
F179::run(($l10 + 16) & 0xFFFFFFFF);
} while (false);
$t66 = __loadI64($l1 + 2816);
$l26 = $t66;
$t67 = !__ltu64($l25, $l26);
if ($t67) { break 2; }
$t68 = __loadI32($l1 + 2808);
$l14 = $t68;
do {
$t69 = __loadI64($l1 + 2824);
$t70 = ($t69 !== 0);
if ($t70) { break 1; }
__storeI64($l10 + 328, 0);
__storeI64($l10 + 344, 0);
__storeI64($l10 + 336, $l26);
__storeI32($l10 + 328, $l14);
F255::run(($l10 + 328) & 0xFFFFFFFF, $l26, $l26, 2835302127);
$t71 = __loadI32($l10 + 328);
$l14 = $t71;
__storeI32($l9, $l14);
$t72 = __loadI64($l10 + 336);
__storeI64($l9 + 8, $t72);
$t73 = __loadI64($l10 + 344);
__storeI64($l9 + 16, $t73);
} while (false);
$l14 = ($l14 + (__mul32((($l25 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$l9 = ($l14 + 264) & 0xFFFFFFFF;
do {
$t74 = __loadI64($l14 + 280);
$t75 = ($t74 < 1);
if ($t75) { break 1; }
F61::run($l9);
} while (false);
$t76 = __loadI64($l10 + 32);
__storeI64($l9 + 16, $t76);
$t77 = __loadI64($l10 + 24);
__storeI64($l9 + 8, $t77);
$t78 = __loadI64($l10 + 16);
__storeI64($l9, $t78);
} while (false);
$t79 = __loadI64($l1 + 264);
$t80 = !__ltu64($l12, $t79);
if ($t80) { break 2; }
do {
$t81 = __loadI32($l1 + 256);
$l9 = ($t81 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
$t82 = F269::run($l9);
$t83 = (($t82 & 1) === 0);
if ($t83) { break 1; }
$t84 = __loadF64($l10 + 192);
$t85 = __loadF64($l10 + 272);
$l5 = $t85;
$t86 = __loadF64($l10 + 288);
$l4 = ($t84 - $l5) - $t86;
$l20 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$t87 = __loadF64($l10 + 184);
$t88 = __loadF64($l10 + 296);
$l18 = $t88;
$t89 = __loadF64($l10 + 280);
$l4 = ($t87 - $l18) - $t89;
$l22 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$t90 = __loadF64($l10 + 176);
$l4 = $t90 + $l5;
$t91 = __loadF64($l10 + 168);
$l5 = $t91 + $l18;
$t92 = F270::run($l9);
$l7 = $t92 & 1;
$t93 = __loadI64($l1 + 2984);
$l26 = $t93;
$t94 = __loadI328U($l9 + 2917);
$l6 = $t94;
$l25 = 0;
$l14 = 0;
$t95 = __loadI32($l1 + 2976);
$l8 = $t95;
$l9 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l26 === $l25);
if ($t96) { break 2; }
do {
$t97 = __loadI32($l9);
$l12 = $t97;
$t98 = __loadI32($l3 + 224);
$t99 = ($l12 !== $t98);
if ($t99) { break 1; }
$t100 = __loadF64($l9 + 8);
$l21 = $t100;
$t101 = F54::run($l21, $l5);
$l18 = $t101;
$t102 = __loadF64($l9 + 16);
$l23 = $t102;
$t103 = F54::run($l23, $l4);
$l19 = $t103;
$t104 = __loadF64($l9 + 24);
$t105 = F55::run($l21 + $t104, $l5 + $l22);
$l5 = $t105;
$t106 = __loadF64($l9 + 32);
$t107 = F55::run($l23 + $t106, $l4 + $l20);
$l4 = $t107;
$t108 = !__ltu64($l25, $l26);
if ($t108) { break 7; }
$l5 = $l5 - $l18;
$l4 = $l4 - $l19;
do {
$t109 = __loadI64($l1 + 2992);
$t110 = ($t109 !== 0);
if ($t110) { break 1; }
__storeI64($l10 + 304, 0);
__storeI64($l10 + 320, 0);
__storeI64($l10 + 312, $l26);
__storeI32($l10 + 304, $l8);
F271::run(($l10 + 304) & 0xFFFFFFFF, $l26, $l26);
$t111 = __loadI32($l10 + 304);
$l8 = $t111;
__storeI32($l1 + 2976, $l8);
$t112 = __loadI64($l10 + 312);
__storeI64($l1 + 2984, $t112);
$t113 = __loadI64($l10 + 320);
__storeI64($l1 + 2992, $t113);
} while (false);
$l3 = ($l8 + (__mul32($l14, 48))) & 0xFFFFFFFF;
__storeI328($l3 + 41, $l7);
__storeI328($l3 + 40, $l6);
__storeF64($l3 + 32, $l4);
__storeF64($l3 + 24, $l5);
__storeF64($l3 + 16, $l19);
__storeF64($l3 + 8, $l18);
__storeI32($l3, $l12);
break 4;
} while (false);
$l9 = ($l9 + 48) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 1;
}
} while (false);
$t114 = __loadI32($l3 + 224);
$l9 = $t114;
do {
$t115 = __loadI64($l1 + 2992);
$l25 = $t115;
$t116 = __ltu64($l26, $l25);
if ($t116) { break 1; }
F68::run($l10, $l8, $l26, $l25, 48, 2835302127);
$t117 = __loadI32($l10);
$l8 = $t117;
$t118 = __loadI64($l10 + 8);
$l25 = $t118;
__storeI64($l1 + 2976, 0);
__storeI64($l1 + 2992, $l25);
__storeI32($l1 + 2976, $l8);
} while (false);
__storeI64($l1 + 2984, __add64($l26, 1));
$l3 = ($l8 + (__mul32((($l26 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI328($l3 + 41, $l7);
__storeI328($l3 + 40, $l6);
__storeF64($l3 + 32, $l20);
__storeF64($l3 + 24, $l22);
__storeF64($l3 + 16, $l4);
__storeF64($l3 + 8, $l5);
__storeI32($l3, $l9);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l10 + 168) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l10 + 352) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1417651063, 232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1417651063, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1417651063, 358);
throw new \RuntimeException('wasm trap: unreachable');
}
}
