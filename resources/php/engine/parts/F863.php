<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F863 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
do {
do {
$t0 = ((int)(($l1 == (0.0)))) & ((int)(($l2 == (0.0))));
if ($t0) { break 1; }
$t1 = ($l5 >= 128);
if ($t1) { break 1; }
$t2 = __loadF64($l0 + 8);
__storeF64($l0 + 8, $l2 + $t2);
$t3 = __loadF64($l0);
__storeF64($l0, $l1 + $t3);
do {
$t4 = __loadI32($l0 + 92);
$l7 = $t4;
$t5 = ($l7 === 4294967295);
if ($t5) { break 1; }
$t6 = __loadI64($l4 + 8);
$l8 = $t6;
$l9 = $l7;
$t7 = !__ltu64($l9, $l8);
if ($t7) { break 1; }
do {
$t8 = __loadI32($l4);
$l10 = $t8;
$l11 = __mul32($l7, 672);
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
$t9 = __loadI328U($l12 + 112);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadF64($l12 + 144);
$l13 = $t11;
$t12 = __loadF64($l12 + 136);
$l14 = $t12;
$t13 = __loadF64($l12 + 128);
$l15 = $l2 + $t13;
$t14 = __loadF64($l12 + 120);
$l16 = $l1 + $t14;
do {
$t15 = __loadI64($l4 + 16);
$t16 = (((int)(($t15 === 0))) === 0);
if ($t16) { break 1; }
__storeI64($l6 + 344, 0);
__storeI64($l6 + 360, 0);
__storeI64($l6 + 352, $l8);
__storeI32($l6 + 344, $l10);
F255::run(($l6 + 344) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t17 = __loadI32($l6 + 344);
$l10 = $t17;
__storeI32($l4, $l10);
$t18 = __loadI64($l6 + 352);
__storeI64($l4 + 8, $t18);
$t19 = __loadI64($l6 + 360);
__storeI64($l4 + 16, $t19);
} while (false);
$l12 = ($l10 + (__mul32($l7, 672))) & 0xFFFFFFFF;
__storeF64($l12 + 144, $l13);
__storeF64($l12 + 136, $l14);
__storeF64($l12 + 128, $l15);
__storeF64($l12 + 120, $l16);
__storeI328($l12 + 112, 1);
} while (false);
do {
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
$t20 = __loadI328U($l12 + 152);
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
$t22 = __loadF64($l12 + 184);
$l13 = $t22;
$t23 = __loadF64($l12 + 176);
$l14 = $t23;
$t24 = __loadF64($l12 + 168);
$l15 = $l2 + $t24;
$t25 = __loadF64($l12 + 160);
$l16 = $l1 + $t25;
do {
$t26 = __loadI64($l4 + 16);
$t27 = (((int)(($t26 === 0))) === 0);
if ($t27) { break 1; }
__storeI64($l6 + 320, 0);
__storeI64($l6 + 336, 0);
__storeI32($l6 + 320, $l10);
$t28 = __loadI64($l4 + 8);
$l8 = $t28;
__storeI64($l6 + 328, $l8);
F255::run(($l6 + 320) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t29 = __loadI32($l6 + 320);
$l10 = $t29;
__storeI32($l4, $l10);
$t30 = __loadI64($l6 + 328);
__storeI64($l4 + 8, $t30);
$t31 = __loadI64($l6 + 336);
__storeI64($l4 + 16, $t31);
} while (false);
$l10 = ($l10 + (__mul32($l7, 672))) & 0xFFFFFFFF;
__storeF64($l10 + 184, $l13);
__storeF64($l10 + 176, $l14);
__storeF64($l10 + 168, $l15);
__storeF64($l10 + 160, $l16);
__storeI328($l10 + 152, 1);
} while (false);
do {
$t32 = ($l1 == (0.0));
if ($t32) { break 1; }
$t33 = __loadI32($l4);
$l10 = $t33;
$t34 = __loadI328U((($l10 + (__mul32($l7, 672))) & 0xFFFFFFFF));
$t35 = ($t34 === 0);
if ($t35) { break 1; }
do {
do {
do {
$t36 = __loadI64($l4 + 8);
$l8 = $t36;
$t37 = !__ltu64($l9, $l8);
if ($t37) { break 1; }
do {
do {
$t38 = __loadI64($l4 + 16);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$l12 = 0;
break 2;
} while (false);
__storeI64($l6 + 296, 0);
__storeI64($l6 + 312, 0);
__storeI64($l6 + 304, $l8);
__storeI32($l6 + 296, $l10);
F255::run(($l6 + 296) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t40 = __loadI32($l6 + 296);
$l10 = $t40;
__storeI32($l4, $l10);
$t41 = __loadI64($l6 + 304);
__storeI64($l4 + 8, $t41);
$t42 = __loadI64($l6 + 312);
__storeI64($l4 + 16, $t42);
$t43 = __loadI328U((($l10 + (__mul32($l7, 672))) & 0xFFFFFFFF));
$l12 = (int)(($t43 === 0));
} while (false);
$l10 = ($l10 + (__mul32($l7, 672))) & 0xFFFFFFFF;
__storeI328($l10, 0);
$t44 = $l12;
if ($t44) { break 4; }
$t45 = __loadI64($l10 + 24);
$l17 = $t45;
$t46 = __loadI64($l10 + 16);
$l8 = $t46;
$t47 = __loadI32($l10 + 12);
$l11 = $t47;
$t48 = __loadI32($l10 + 8);
$l12 = $t48;
__copy($__bloodpdfEngineM, $l6, ($l10 + 32) & 0xFFFFFFFF, 80);
$t49 = ($l8 === 0);
if ($t49) { break 2; }
do {
do {
$t50 = ($l17 === 0);
if ($t50) { break 1; }
$l18 = $l8;
break 2;
} while (false);
__storeI64($l6 + 272, 0);
__storeI64($l6 + 288, 0);
__storeI64($l6 + 280, $l8);
__storeI32($l6 + 272, $l12);
F633::run(($l6 + 272) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l11 = 0;
$t51 = __loadI32($l6 + 272);
$l12 = $t51;
$t52 = __loadI64($l6 + 288);
$l17 = $t52;
$t53 = __loadI64($l6 + 280);
$l18 = $t53;
} while (false);
$l10 = $l12;
break 3;
} while (false);
F41::run(75542730, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 437376;
$l18 = 0;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l8 === 0);
if ($t54) { break 2; }
$t55 = __loadF64($l10);
__storeF64($l10, $l1 + $t55);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t56 = __loadI64($l4 + 8);
$l8 = $t56;
$t57 = !__ltu64($l9, $l8);
if ($t57) { break 4; }
$t58 = __loadI32($l4);
$l10 = $t58;
do {
$t59 = __loadI64($l4 + 16);
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l6 + 248, 0);
__storeI64($l6 + 264, 0);
__storeI64($l6 + 256, $l8);
__storeI32($l6 + 248, $l10);
F255::run(($l6 + 248) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t61 = __loadI32($l6 + 248);
$l10 = $t61;
__storeI32($l4, $l10);
$t62 = __loadI64($l6 + 256);
__storeI64($l4 + 8, $t62);
$t63 = __loadI64($l6 + 264);
__storeI64($l4 + 16, $t63);
} while (false);
do {
$l10 = ($l10 + (__mul32($l7, 672))) & 0xFFFFFFFF;
$t64 = __loadI328U($l10);
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
F856::run($l10);
} while (false);
__storeI64($l10 + 24, $l17);
__storeI64($l10 + 16, $l18);
__storeI32($l10 + 12, $l11);
__storeI32($l10 + 8, $l12);
__storeI328($l10, 1);
__copy($__bloodpdfEngineM, ($l10 + 32) & 0xFFFFFFFF, $l6, 80);
} while (false);
$t66 = __loadI64($l4 + 8);
$l17 = $t66;
$t67 = !__ltu64($l9, $l17);
if ($t67) { break 4; }
$t68 = __loadI32($l4);
$l10 = $t68;
$l12 = __mul32($l7, 672);
$t69 = __loadI64((($l10 + $l12) & 0xFFFFFFFF) + 512);
$l8 = $t69;
do {
do {
$t70 = __loadI64($l4 + 16);
$t71 = ($t70 === 0);
if ($t71) { break 1; }
$l9 = $l8;
break 2;
} while (false);
__storeI64($l6 + 224, 0);
__storeI64($l6 + 240, 0);
__storeI64($l6 + 232, $l17);
__storeI32($l6 + 224, $l10);
F255::run(($l6 + 224) & 0xFFFFFFFF, $l17, $l17, 151085461);
$t72 = __loadI32($l6 + 224);
$l10 = $t72;
__storeI32($l4, $l10);
$t73 = __loadI64($l6 + 232);
__storeI64($l4 + 8, $t73);
$t74 = __loadI64($l6 + 240);
__storeI64($l4 + 16, $t74);
$t75 = __loadI64((($l10 + $l12) & 0xFFFFFFFF) + 512);
$l9 = $t75;
} while (false);
$t76 = __ltu64($l9, $l8);
if ($t76) { break 5; }
do {
do {
$t77 = (((int)(($l9 === 0))) === 0);
if ($t77) { break 1; }
$l10 = 437376;
break 2;
} while (false);
$l12 = ($l10 + $l12) & 0xFFFFFFFF;
$t78 = __loadI32($l12 + 504);
$l10 = $t78;
$t79 = __loadI64($l12 + 520);
$t80 = ($t79 !== 0);
if ($t80) { break 1; }
__storeI64($l6 + 200, 0);
__storeI64($l6 + 216, 0);
__storeI64($l6 + 208, $l9);
__storeI32($l6 + 200, $l10);
F858::run(($l6 + 200) & 0xFFFFFFFF, $l9, $l9, 151085461);
$t81 = __loadI32($l6 + 200);
$l10 = $t81;
__storeI32($l12 + 504, $l10);
$t82 = __loadI64($l6 + 208);
__storeI64($l12 + 512, $t82);
$t83 = __loadI64($l6 + 216);
__storeI64($l12 + 520, $t83);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = ($l8 === 0);
if ($t84) { break 2; }
$t85 = __loadF64($l10 + 8);
__storeF64($l10 + 8, $l2 + $t85);
$t86 = __loadF64($l10);
__storeF64($l10, $l1 + $t86);
$l12 = ($l10 + 40) & 0xFFFFFFFF;
$t87 = __loadF64($l12);
__storeF64($l12, $l2 + $t87);
$l12 = ($l10 + 32) & 0xFFFFFFFF;
$t88 = __loadF64($l12);
__storeF64($l12, $l1 + $t88);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t89 = __loadI32($l4);
$l10 = $t89;
$l12 = __mul32($l7, 672);
$t90 = __loadI64((($l10 + $l12) & 0xFFFFFFFF) + 464);
$l8 = $t90;
do {
do {
$t91 = __loadI64($l4 + 16);
$t92 = ($t91 === 0);
if ($t92) { break 1; }
$l9 = $l8;
break 2;
} while (false);
__storeI64($l6 + 176, 0);
__storeI64($l6 + 192, 0);
__storeI32($l6 + 176, $l10);
$t93 = __loadI64($l4 + 8);
$l9 = $t93;
__storeI64($l6 + 184, $l9);
F255::run(($l6 + 176) & 0xFFFFFFFF, $l9, $l9, 151085461);
$t94 = __loadI32($l6 + 176);
$l10 = $t94;
__storeI32($l4, $l10);
$t95 = __loadI64($l6 + 184);
__storeI64($l4 + 8, $t95);
$t96 = __loadI64($l6 + 192);
__storeI64($l4 + 16, $t96);
$t97 = __loadI64((($l10 + $l12) & 0xFFFFFFFF) + 464);
$l9 = $t97;
} while (false);
$t98 = __ltu64($l9, $l8);
if ($t98) { break 6; }
do {
do {
$t99 = (((int)(($l9 === 0))) === 0);
if ($t99) { break 1; }
$l10 = 437376;
break 2;
} while (false);
$l12 = ($l10 + $l12) & 0xFFFFFFFF;
$t100 = __loadI32($l12 + 456);
$l10 = $t100;
$t101 = __loadI64($l12 + 472);
$t102 = ($t101 !== 0);
if ($t102) { break 1; }
__storeI64($l6 + 152, 0);
__storeI64($l6 + 168, 0);
__storeI64($l6 + 160, $l9);
__storeI32($l6 + 152, $l10);
F633::run(($l6 + 152) & 0xFFFFFFFF, $l9, $l9, 151085461);
$t103 = __loadI32($l6 + 152);
$l10 = $t103;
__storeI32($l12 + 456, $l10);
$t104 = __loadI64($l6 + 160);
__storeI64($l12 + 464, $t104);
$t105 = __loadI64($l6 + 168);
__storeI64($l12 + 472, $t105);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l8 === 0);
if ($t106) { break 2; }
$t107 = __loadF64($l10);
__storeF64($l10, $l1 + $t107);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t108 = __loadI32($l4);
$l10 = $t108;
$l12 = __mul32($l7, 672);
$t109 = __loadI64((($l10 + $l12) & 0xFFFFFFFF) + 488);
$l8 = $t109;
do {
do {
$t110 = __loadI64($l4 + 16);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
$l9 = $l8;
break 2;
} while (false);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 144, 0);
__storeI32($l6 + 128, $l10);
$t112 = __loadI64($l4 + 8);
$l9 = $t112;
__storeI64($l6 + 136, $l9);
F255::run(($l6 + 128) & 0xFFFFFFFF, $l9, $l9, 151085461);
$t113 = __loadI32($l6 + 128);
$l10 = $t113;
__storeI32($l4, $l10);
$t114 = __loadI64($l6 + 136);
__storeI64($l4 + 8, $t114);
$t115 = __loadI64($l6 + 144);
__storeI64($l4 + 16, $t115);
$t116 = __loadI64((($l10 + $l12) & 0xFFFFFFFF) + 488);
$l9 = $t116;
} while (false);
$t117 = __ltu64($l9, $l8);
if ($t117) { break 7; }
do {
do {
$t118 = (((int)(($l9 === 0))) === 0);
if ($t118) { break 1; }
$l10 = 437376;
break 2;
} while (false);
$l12 = ($l10 + $l12) & 0xFFFFFFFF;
$t119 = __loadI32($l12 + 480);
$l10 = $t119;
$t120 = __loadI64($l12 + 496);
$t121 = ($t120 !== 0);
if ($t121) { break 1; }
__storeI64($l6 + 104, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l9);
__storeI32($l6 + 104, $l10);
F864::run(($l6 + 104) & 0xFFFFFFFF, $l9, $l9);
$t122 = __loadI32($l6 + 104);
$l10 = $t122;
__storeI32($l12 + 480, $l10);
$t123 = __loadI64($l6 + 112);
__storeI64($l12 + 488, $t123);
$t124 = __loadI64($l6 + 120);
__storeI64($l12 + 496, $t124);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t125 = ($l8 === 0);
if ($t125) { break 2; }
$t126 = __loadF64($l10 + 8);
__storeF64($l10 + 8, $l2 + $t126);
$t127 = __loadF64($l10);
__storeF64($l10, $l1 + $t127);
$l12 = ($l10 + 16) & 0xFFFFFFFF;
$t128 = __loadF64($l12);
__storeF64($l12, $l2 + $t128);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t129 = __loadI6416U($l0 + 100);
$l8 = $t129;
$t130 = __loadI6432U($l0 + 96);
$l9 = $t130;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t131 = ($l8 === 0);
if ($t131) { break 2; }
F362::run($l3, $l9, $l1, $l2);
$l8 = __add64($l8, -1);
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
do {
do {
$t132 = __loadI64($l0 + 40);
$l8 = $t132;
$t133 = (((int)(($l8 === 0))) === 0);
if ($t133) { break 1; }
$l10 = 437376;
break 2;
} while (false);
$t134 = __loadI32($l0 + 32);
$l10 = $t134;
$t135 = __loadI64($l0 + 48);
$t136 = ($t135 !== 0);
if ($t136) { break 1; }
__storeI64($l6 + 80, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 88, $l8);
__storeI32($l6 + 80, $l10);
F353::run(($l6 + 80) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t137 = __loadI32($l6 + 80);
$l10 = $t137;
__storeI32($l0 + 32, $l10);
$t138 = __loadI64($l6 + 88);
__storeI64($l0 + 40, $t138);
$t139 = __loadI64($l6 + 96);
__storeI64($l0 + 48, $t139);
} while (false);
$l12 = ($l5 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t140 = ($l8 === 0);
if ($t140) { break 2; }
F863::run($l10, $l1, $l2, $l3, $l4, $l12);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 368) & 0xFFFFFFFF;
return;
} while (false);
F41::run(75542730, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(75542730, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(75542730, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(75542730, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(75542730, 195);
throw new \RuntimeException('wasm trap: unreachable');
}
}
