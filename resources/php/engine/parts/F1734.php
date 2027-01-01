<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1734 {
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l6 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
do {
do {
$t0 = ((int)(($l1 == (0.0)))) & ((int)(($l2 == (0.0))));
if ($t0) { break 1; }
$t1 = ($l5 >= 256);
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
$l11 = __mul32($l7, 696);
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
$t9 = __loadI328U((($l12 + 112) & 0xFFFFFFFF));
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadF64((($l12 + 144) & 0xFFFFFFFF));
$l13 = $t11;
$t12 = __loadF64((($l12 + 136) & 0xFFFFFFFF));
$l14 = $t12;
$t13 = __loadF64((($l12 + 128) & 0xFFFFFFFF));
$l15 = $l2 + $t13;
$t14 = __loadF64((($l12 + 120) & 0xFFFFFFFF));
$l16 = $l1 + $t14;
do {
$t15 = __loadI64($l4 + 16);
$t16 = (((int)(($t15 === 0))) === 0);
if ($t16) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l8);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t17 = __loadI32($l6 + 168);
$l10 = $t17;
$t18 = __loadI64($l6 + 176);
$l8 = $t18;
$t19 = __loadI64($l6 + 184);
__storeI64($l4 + 16, $t19);
__storeI64($l4 + 8, $l8);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l10);
} while (false);
$l12 = ($l10 + (__mul32($l7, 696))) & 0xFFFFFFFF;
__storeF64((($l12 + 144) & 0xFFFFFFFF), $l13);
__storeF64((($l12 + 136) & 0xFFFFFFFF), $l14);
__storeF64((($l12 + 128) & 0xFFFFFFFF), $l15);
__storeF64((($l12 + 120) & 0xFFFFFFFF), $l16);
__storeI328((($l12 + 112) & 0xFFFFFFFF), 1);
} while (false);
do {
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
$t20 = __loadI328U((($l12 + 152) & 0xFFFFFFFF));
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
$t22 = __loadF64((($l12 + 184) & 0xFFFFFFFF));
$l13 = $t22;
$t23 = __loadF64((($l12 + 176) & 0xFFFFFFFF));
$l14 = $t23;
$t24 = __loadF64((($l12 + 168) & 0xFFFFFFFF));
$l15 = $l2 + $t24;
$t25 = __loadF64((($l12 + 160) & 0xFFFFFFFF));
$l16 = $l1 + $t25;
do {
$t26 = __loadI64($l4 + 16);
$t27 = (((int)(($t26 === 0))) === 0);
if ($t27) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l8);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t28 = __loadI32($l6 + 168);
$l10 = $t28;
$t29 = __loadI64($l6 + 176);
$l8 = $t29;
$t30 = __loadI64($l6 + 184);
__storeI64($l4 + 16, $t30);
__storeI64($l4 + 8, $l8);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l10);
} while (false);
$l10 = ($l10 + (__mul32($l7, 696))) & 0xFFFFFFFF;
__storeF64((($l10 + 184) & 0xFFFFFFFF), $l13);
__storeF64((($l10 + 176) & 0xFFFFFFFF), $l14);
__storeF64((($l10 + 168) & 0xFFFFFFFF), $l15);
__storeF64((($l10 + 160) & 0xFFFFFFFF), $l16);
__storeI328((($l10 + 152) & 0xFFFFFFFF), 1);
} while (false);
do {
do {
$t31 = ($l1 != (0.0));
if ($t31) { break 1; }
$t32 = __loadI64($l4 + 8);
$l17 = $t32;
break 2;
} while (false);
$t33 = __loadI64($l4 + 8);
$l17 = $t33;
$t34 = __loadI32($l4);
$l12 = $t34;
$t35 = __loadI328U((($l12 + (__mul32($l7, 696))) & 0xFFFFFFFF));
$t36 = ($t35 === 0);
if ($t36) { break 1; }
do {
do {
do {
$t37 = !__ltu64($l9, $l17);
if ($t37) { break 1; }
do {
do {
$t38 = __loadI64($l4 + 16);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$l11 = 0;
$l18 = 0;
break 2;
} while (false);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l17);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l12);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$t40 = __loadI32($l6 + 168);
$l12 = $t40;
$t41 = __loadI64($l6 + 176);
$l17 = $t41;
$t42 = __loadI64($l6 + 184);
$l8 = $t42;
__storeI64($l4 + 16, $l8);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l12);
$t43 = __loadI328U((($l12 + (__mul32($l7, 696))) & 0xFFFFFFFF));
$l11 = (int)(($t43 === 0));
$l18 = (int)(($l8 === 0));
} while (false);
$l10 = ($l12 + (__mul32($l7, 696))) & 0xFFFFFFFF;
__storeI328($l10, 0);
$t44 = $l11;
if ($t44) { break 4; }
$t45 = __loadI64($l10 + 24);
$l19 = $t45;
$t46 = __loadI64($l10 + 16);
$l8 = $t46;
$t47 = __loadI32($l10 + 12);
$l20 = $t47;
$t48 = __loadI32($l10 + 8);
$l11 = $t48;
__copy($__bloodpdfEngineM, ($l6 + 88) & 0xFFFFFFFF, ($l10 + 32) & 0xFFFFFFFF, 80);
$t49 = ($l8 === 0);
if ($t49) { break 2; }
do {
do {
$t50 = ($l19 === 0);
if ($t50) { break 1; }
$l21 = $l8;
break 2;
} while (false);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l8);
$l20 = 0;
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l11);
F716::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t51 = __loadI64($l6 + 184);
$l19 = $t51;
$t52 = __loadI64($l6 + 176);
$l21 = $t52;
$t53 = __loadI32($l6 + 168);
$l11 = $t53;
} while (false);
$l10 = $l11;
break 3;
} while (false);
F48::run(75542730, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 1298624;
$l21 = 0;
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
__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF, 80);
$t56 = !__ltu64($l9, $l17);
if ($t56) { break 4; }
do {
$t57 = ($l18 === 0);
if ($t57) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l17);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l12);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$t58 = __loadI32($l6 + 168);
$l12 = $t58;
$t59 = __loadI64($l6 + 176);
$l17 = $t59;
$t60 = __loadI64($l6 + 184);
__storeI64($l4 + 16, $t60);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l12);
} while (false);
do {
$l10 = ($l12 + (__mul32($l7, 696))) & 0xFFFFFFFF;
$t61 = __loadI328U($l10);
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
F707::run($l10);
} while (false);
__storeI64($l10 + 24, $l19);
__storeI64($l10 + 16, $l21);
__storeI32($l10 + 12, $l20);
__storeI32($l10 + 8, $l11);
__storeI328($l10, 1);
__copy($__bloodpdfEngineM, ($l10 + 32) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 80);
} while (false);
$t63 = !__ltu64($l9, $l17);
if ($t63) { break 4; }
$t64 = __loadI32($l4);
$l18 = $t64;
$l10 = __mul32($l7, 696);
$t65 = __loadI64((((($l18 + $l10) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF));
$l8 = $t65;
$l20 = 0;
do {
do {
$t66 = __loadI64($l4 + 16);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
$l9 = $l8;
break 2;
} while (false);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l17);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l18);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$t68 = __loadI32($l6 + 168);
$l18 = $t68;
$t69 = __loadI64($l6 + 176);
$l17 = $t69;
$t70 = __loadI64($l6 + 184);
$l19 = $t70;
__storeI64($l4 + 16, $l19);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l18);
$t71 = __loadI64((((($l18 + $l10) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF));
$l9 = $t71;
$l20 = (int)(($l19 === 0));
} while (false);
$t72 = __ltu64($l9, $l8);
if ($t72) { break 5; }
$l11 = ($l18 + $l10) & 0xFFFFFFFF;
do {
do {
$t73 = (((int)(($l9 === 0))) === 0);
if ($t73) { break 1; }
$l10 = 1298624;
break 2;
} while (false);
$t74 = __loadI32((($l11 + 504) & 0xFFFFFFFF));
$l10 = $t74;
$t75 = __loadI64((($l11 + 520) & 0xFFFFFFFF));
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l9);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F719::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$t77 = __loadI32($l6 + 168);
$l10 = $t77;
$t78 = __loadI64($l6 + 176);
$l9 = $t78;
$t79 = __loadI64($l6 + 184);
__storeI64((($l11 + 520) & 0xFFFFFFFF), $t79);
__storeI64((($l11 + 512) & 0xFFFFFFFF), $l9);
__storeI32((($l11 + 508) & 0xFFFFFFFF), 0);
__storeI32((($l11 + 504) & 0xFFFFFFFF), $l10);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l8 === 0);
if ($t80) { break 2; }
$t81 = __loadF64($l10);
__storeF64($l10, $l1 + $t81);
$l12 = ($l10 + 8) & 0xFFFFFFFF;
$t82 = __loadF64($l12);
__storeF64($l12, $l2 + $t82);
$l12 = ($l10 + 32) & 0xFFFFFFFF;
$t83 = __loadF64($l12);
__storeF64($l12, $l1 + $t83);
$l12 = ($l10 + 40) & 0xFFFFFFFF;
$t84 = __loadF64($l12);
__storeF64($l12, $l2 + $t84);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t85 = __loadI64((($l11 + 464) & 0xFFFFFFFF));
$l8 = $t85;
do {
do {
$t86 = $l20;
if ($t86) { break 1; }
$l9 = $l8;
break 2;
} while (false);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l17);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l18);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$t87 = __loadI32($l6 + 168);
$l18 = $t87;
$t88 = __loadI64($l6 + 176);
$l9 = $t88;
$t89 = __loadI64($l6 + 184);
__storeI64($l4 + 16, $t89);
__storeI64($l4 + 8, $l9);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l18);
$t90 = __loadI64((((($l18 + (__mul32($l7, 696))) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF));
$l9 = $t90;
} while (false);
$t91 = __ltu64($l9, $l8);
if ($t91) { break 6; }
do {
do {
$t92 = (((int)(($l9 === 0))) === 0);
if ($t92) { break 1; }
$l10 = 1298624;
break 2;
} while (false);
$l12 = ($l18 + (__mul32($l7, 696))) & 0xFFFFFFFF;
$t93 = __loadI32((($l12 + 456) & 0xFFFFFFFF));
$l10 = $t93;
$t94 = __loadI64((($l12 + 472) & 0xFFFFFFFF));
$t95 = ($t94 !== 0);
if ($t95) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l9);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F716::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$t96 = __loadI32($l6 + 168);
$l10 = $t96;
$t97 = __loadI64($l6 + 176);
$l9 = $t97;
$t98 = __loadI64($l6 + 184);
__storeI64((($l12 + 472) & 0xFFFFFFFF), $t98);
__storeI64((($l12 + 464) & 0xFFFFFFFF), $l9);
__storeI32((($l12 + 460) & 0xFFFFFFFF), 0);
__storeI32((($l12 + 456) & 0xFFFFFFFF), $l10);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t99 = ($l8 === 0);
if ($t99) { break 2; }
$t100 = __loadF64($l10);
__storeF64($l10, $l1 + $t100);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t101 = __loadI32($l4);
$l10 = $t101;
$l12 = __mul32($l7, 696);
$t102 = __loadI64((((($l10 + $l12) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF));
$l8 = $t102;
do {
do {
$t103 = __loadI64($l4 + 16);
$t104 = ($t103 === 0);
if ($t104) { break 1; }
$l9 = $l8;
break 2;
} while (false);
$t105 = __loadI64($l4 + 8);
$l9 = $t105;
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l9);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$t106 = __loadI32($l6 + 168);
$l10 = $t106;
$t107 = __loadI64($l6 + 176);
$l9 = $t107;
$t108 = __loadI64($l6 + 184);
__storeI64($l4 + 16, $t108);
__storeI64($l4 + 8, $l9);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l10);
$t109 = __loadI64((((($l10 + $l12) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF));
$l9 = $t109;
} while (false);
$t110 = __ltu64($l9, $l8);
if ($t110) { break 7; }
do {
do {
$t111 = (((int)(($l9 === 0))) === 0);
if ($t111) { break 1; }
$l10 = 1298624;
break 2;
} while (false);
$l12 = ($l10 + $l12) & 0xFFFFFFFF;
$t112 = __loadI32((($l12 + 480) & 0xFFFFFFFF));
$l10 = $t112;
$t113 = __loadI64((($l12 + 496) & 0xFFFFFFFF));
$t114 = ($t113 !== 0);
if ($t114) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l9);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F1735::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9);
$t115 = __loadI32($l6 + 168);
$l10 = $t115;
$t116 = __loadI64($l6 + 176);
$l9 = $t116;
$t117 = __loadI64($l6 + 184);
__storeI64((($l12 + 496) & 0xFFFFFFFF), $t117);
__storeI64((($l12 + 488) & 0xFFFFFFFF), $l9);
__storeI32((($l12 + 484) & 0xFFFFFFFF), 0);
__storeI32((($l12 + 480) & 0xFFFFFFFF), $l10);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t118 = ($l8 === 0);
if ($t118) { break 2; }
$t119 = __loadF64($l10);
__storeF64($l10, $l1 + $t119);
$l12 = ($l10 + 16) & 0xFFFFFFFF;
$t120 = __loadF64($l12);
__storeF64($l12, $l2 + $t120);
$l12 = ($l10 + 8) & 0xFFFFFFFF;
$t121 = __loadF64($l12);
__storeF64($l12, $l2 + $t121);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t122 = __loadI6416U($l0 + 100);
$l8 = $t122;
$t123 = __loadI6432U($l0 + 96);
$l9 = $t123;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t124 = ($l8 === 0);
if ($t124) { break 2; }
F630::run($l3, $l9, $l1, $l2);
$l8 = __add64($l8, -1);
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
do {
do {
$t125 = __loadI64($l0 + 40);
$l8 = $t125;
$t126 = (((int)(($l8 === 0))) === 0);
if ($t126) { break 1; }
$l10 = 1298624;
break 2;
} while (false);
$t127 = __loadI32($l0 + 32);
$l10 = $t127;
$t128 = __loadI64($l0 + 48);
$t129 = ($t128 !== 0);
if ($t129) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l8);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F477::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$t130 = __loadI32($l6 + 168);
$l10 = $t130;
$t131 = __loadI64($l6 + 176);
$l9 = $t131;
$t132 = __loadI64($l6 + 184);
__storeI64($l0 + 48, $t132);
__storeI64($l0 + 40, $l9);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l10);
} while (false);
$l12 = ($l5 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t133 = ($l8 === 0);
if ($t133) { break 2; }
F1734::run($l10, $l1, $l2, $l3, $l4, $l12);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 192) & 0xFFFFFFFF;
return;
} while (false);
F48::run(75542730, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(75542730, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(75542730, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(75542730, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(75542730, 195);
throw new \RuntimeException('wasm trap: unreachable');
}
}
