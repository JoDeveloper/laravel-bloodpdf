<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1750 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l2 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 1.0E-6;
do {
$t0 = ($l1 < (1.0E-6));
if ($t0) { break 1; }
$l4 = \unpack('q', \pack('e', $l1))[1];
$t1 = __ltu64(9218868437227405312, ($l4 & 9223372036854775807));
if ($t1) { break 1; }
$l3 = (($l1 > (1.0E-6))) ? $l1 : (\unpack('e', \pack('q', ($l4 & 4517329193108106637)))[1]);
} while (false);
$t2 = __loadI64($l0 + 8);
$l5 = $t2;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l8;
$l9 = $l6;
$t3 = ($l9 === $l5);
if ($t3) { break 2; }
$l10 = 1;
do {
$t4 = __loadI32($l0);
$l11 = $t4;
$l12 = __mul32((($l9 & 0xFFFFFFFF)), 40);
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
$t5 = __loadI328U($l13 + 38);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = __loadI328U($l13 + 36);
$l10 = ((int)(($t7 !== 0))) | $l7;
} while (false);
$l6 = __add64($l9, 1);
$l7 = $l10;
$l8 = $l4;
$t8 = __loadI328U($l13 + 37);
$t9 = $t8;
if ($t9) { continue 1; }
$t10 = __loadF64($l13 + 8);
$l1 = __fdiv($t10, $l3);
$t11 = __loadF64($l13);
$l14 = $t11;
do {
$t12 = __loadI64($l0 + 16);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l2 + 344, 0);
__storeI64($l2 + 360, 0);
__storeI32($l2 + 344, $l11);
$t14 = __loadI64($l0 + 8);
$l8 = $t14;
__storeI64($l2 + 352, $l8);
F1035::run(($l2 + 344) & 0xFFFFFFFF, $l8, $l8, 2212467323);
$t15 = __loadI32($l2 + 344);
$l11 = $t15;
__storeI32($l0, $l11);
$t16 = __loadI64($l2 + 352);
__storeI64($l0 + 8, $t16);
$t17 = __loadI64($l2 + 360);
__storeI64($l0 + 16, $t17);
} while (false);
$l1 = $l14 + $l1;
__storeI64((($l11 + $l12) & 0xFFFFFFFF) + 8, 0);
do {
do {
$t18 = ($l9 !== 0);
if ($t18) { break 1; }
$t19 = __loadI32($l0);
$l13 = $t19;
break 2;
} while (false);
$t20 = __loadI64($l0 + 8);
$t21 = !__ltu64($l4, $t20);
if ($t21) { break 4; }
$t22 = __loadI32($l0);
$l13 = $t22;
$t23 = __loadF64((($l13 + (__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF));
$t24 = F55::run($l1, $t23);
$l1 = $t24;
} while (false);
do {
$t25 = __loadI64($l0 + 16);
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
__storeI64($l2 + 320, 0);
__storeI64($l2 + 336, 0);
__storeI32($l2 + 320, $l13);
$t27 = __loadI64($l0 + 8);
$l8 = $t27;
__storeI64($l2 + 328, $l8);
F1035::run(($l2 + 320) & 0xFFFFFFFF, $l8, $l8, 2212467323);
$t28 = __loadI32($l2 + 320);
$l13 = $t28;
__storeI32($l0, $l13);
$t29 = __loadI64($l2 + 328);
__storeI64($l0 + 8, $t29);
$t30 = __loadI64($l2 + 336);
__storeI64($l0 + 16, $t30);
} while (false);
__storeF64((($l13 + $l12) & 0xFFFFFFFF), $l1);
$l7 = $l10;
$l8 = $l9;
$t31 = !__ltu64((__add64($l4, 1)), $l9);
if ($t31) { continue 1; }
$t32 = __loadI32($l0);
$l7 = $t32;
$t33 = __loadF64((($l7 + $l12) & 0xFFFFFFFF));
$l12 = __mul32((($l4 & 0xFFFFFFFF)), 40);
$t34 = __loadF64((($l7 + $l12) & 0xFFFFFFFF));
$l8 = __sub64($l9, $l4);
$l14 = __fdiv(($t33 - $t34), (__u64tof($l8)));
$l13 = ($l12 + 77) & 0xFFFFFFFF;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t35 = ($l8 !== $l4);
if ($t35) { break 1; }
$l7 = $l10;
$l8 = $l9;
continue 3;
} while (false);
$t36 = __loadF64((($l7 + $l12) & 0xFFFFFFFF));
$l1 = ($l14 * (__u64tof($l4))) + $t36;
do {
$t37 = __loadI64($l0 + 16);
$t38 = ($t37 !== 0);
if ($t38) { break 1; }
__storeI64($l2 + 296, 0);
__storeI64($l2 + 312, 0);
__storeI32($l2 + 296, $l7);
$t39 = __loadI64($l0 + 8);
$l15 = $t39;
__storeI64($l2 + 304, $l15);
F1035::run(($l2 + 296) & 0xFFFFFFFF, $l15, $l15, 2212467323);
$t40 = __loadI32($l2 + 296);
$l7 = $t40;
__storeI32($l0, $l7);
$t41 = __loadI64($l2 + 304);
__storeI64($l0 + 8, $t41);
$t42 = __loadI64($l2 + 312);
__storeI64($l0 + 16, $t42);
} while (false);
__storeF64((((($l7 + $l13) & 0xFFFFFFFF) + 4294967259) & 0xFFFFFFFF), $l1);
$t43 = __loadI32($l0);
$l7 = $t43;
__storeI328((($l7 + $l13) & 0xFFFFFFFF), 0);
$l13 = ($l13 + 40) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
break;
}
} while (false);
$t44 = (($l7 & 1) === 0);
if ($t44) { break 2; }
$t45 = __loadI64($l0 + 8);
$l16 = $t45;
$t46 = __ltu64($l16, 2);
if ($t46) { break 2; }
F138::run(($l2 + 72) & 0xFFFFFFFF, 0, 0, 0, 40, $l16 << (2 & 63), 0, 2212467323);
$t47 = __loadI32($l0);
$l17 = $t47;
$t48 = __loadI32($l17 + 32);
$l13 = $t48;
$t49 = __loadI64($l2 + 88);
$l6 = $t49;
$t50 = __loadI32($l2 + 72);
$l10 = $t50;
$t51 = __loadF64($l17);
__storeF64($l10, $t51);
__storeI64($l10 + 8, 0);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI3216($l10 + 36, 0);
__storeI328($l10 + 38, 0);
__storeI32($l10 + 32, $l13);
__storeI64($l2 + 280, 4606461842859638129);
__storeI64($l2 + 272, 4605831338911806259);
__storeI64($l2 + 264, 4604930618986332160);
__storeI64($l2 + 256, 4603939827068310651);
__storeI64($l2 + 248, 4602858963157741732);
__storeI64($l2 + 240, 4601237667291888353);
__storeI64($l2 + 232, 4599436227440940155);
__storeI64($l2 + 224, 4597094355634707497);
__storeI64($l2 + 216, 4594212051873190380);
__storeI64($l2 + 208, 4590429028186199163);
__storeI64($l2 + 200, 4585925428558828667);
__storeI64($l2 + 192, 4579800533065604792);
__storeI64($l2 + 288, 4606912202822375178);
$l18 = ((($l2 + 152) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l19 = ((($l2 + 112) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l15 = 1;
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t52 = ($l15 === $l16);
if ($t52) { break 1; }
$l7 = ($l17 + (__mul32((($l15 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 152) & 0xFFFFFFFF, $l7, 40);
$t53 = __loadI328U($l2 + 190);
$l13 = $t53;
do {
do {
do {
do {
do {
$t54 = __loadI328U($l2 + 188);
$l11 = $t54;
$t55 = ($l11 === 0);
if ($t55) { break 1; }
$t56 = (($l13 & 1) === 0);
if ($t56) { break 2; }
} while (false);
$t57 = __loadF64($l2 + 152);
$l20 = $t57;
$t58 = (($l13 & 1) === 0);
if ($t58) { break 8; }
$t59 = __loadI32($l2 + 184);
$l12 = $t59;
__storeI32($l2 + 100, $l12);
$t60 = __loadI32((($l7 + 4294967288) & 0xFFFFFFFF));
$l13 = $t60;
__storeI32($l2 + 104, $l13);
$t61 = __loadF64((($l7 + 4294967256) & 0xFFFFFFFF));
$l21 = $t61;
$l22 = $l20 - $l21;
$t62 = (((int)(($l22 > (1.0E-6)))) === 0);
if ($t62) { break 8; }
$t63 = __loadF64($l2 + 168);
$t64 = __loadF64($l2 + 176);
$l1 = __fdiv((($t63 + (__fdiv($t64, $l3))) - $l21), $l22);
$t65 = (((int)(($l1 <= (0.0001)))) === 0);
if ($t65) { break 2; }
$l1 = $l21 + ($l22 * (0.0001));
$t66 = __ltu64($l9, $l6);
if ($t66) { break 4; }
$t67 = ($l9 !== -1);
if ($t67) { break 3; }
F44::run(1106233661, 279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 112) & 0xFFFFFFFF, ($l7 + 4294967256) & 0xFFFFFFFF, 40);
$t68 = __loadF64($l2 + 152);
$l20 = $t68;
$t69 = __loadF64($l2 + 112);
$l14 = $t69;
$t70 = (((int)(($l20 > ($l14 + (1.0E-6))))) === 0);
if ($t70) { break 7; }
$l22 = $l20 - $l14;
$l7 = __mul32((($l9 & 0xFFFFFFFF)), 40);
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l9, $l4);
$l8 = __add64($l5, -1);
$t71 = ($l4 === 16);
if ($t71) { break 9; }
$l1 = (__u64tof($l4)) * (0.0625);
F1731::run(($l2 + 108) & 0xFFFFFFFF, $l19, $l18, $l1, $l11);
$t72 = __loadI32($l2 + 108);
$l12 = $t72;
do {
$t73 = __ltu64($l8, $l6);
if ($t73) { break 1; }
$t74 = ($l5 === 0);
if ($t74) { break 7; }
F68::run(($l2 + 56) & 0xFFFFFFFF, $l10, $l8, $l6, 40, 2212467323);
$t75 = __loadI32($l2 + 56);
$l10 = $t75;
$t76 = __loadI64($l2 + 64);
$l6 = $t76;
} while (false);
$l13 = ($l10 + $l7) & 0xFFFFFFFF;
__storeF64($l13, $l14 + ($l1 * $l22));
__storeI64((($l13 + 8) & 0xFFFFFFFF), 0);
__storeI64((($l13 + 16) & 0xFFFFFFFF), 0);
__storeI64((($l13 + 24) & 0xFFFFFFFF), 0);
__storeI328((($l13 + 38) & 0xFFFFFFFF), 0);
__storeI3216((($l13 + 36) & 0xFFFFFFFF), 0);
__storeI32((($l13 + 32) & 0xFFFFFFFF), $l12);
$l4 = __add64($l4, 1);
$l7 = ($l7 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t77 = (((int)(($l1 >= (0.9999)))) === 0);
if ($t77) { break 1; }
$l1 = $l20 + ($l22 * (-0.0001));
do {
$t78 = !__ltu64($l9, $l6);
if ($t78) { break 1; }
$l12 = $l13;
break 4;
} while (false);
$l12 = $l13;
$t79 = ($l9 !== -1);
if ($t79) { break 2; }
F44::run(1106233661, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t80 = (((int)(((\abs(($l1 + (-0.5)))) > (0.001)))) === 0);
if ($t80) { break 6; }
$l7 = __mul32((($l9 & 0xFFFFFFFF)), 40);
$t81 = F1419::run($l1);
$l23 = __fdiv((-1.0), $t81);
$l4 = 0;
$l12 = ($l2 + 192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l9, $l4);
$t82 = ($l4 === 13);
if ($t82) { break 8; }
$t83 = __loadF64($l12);
$l14 = $t83;
$t84 = F1419::run($l14);
$t85 = F1420::run($l23 * $t84);
$l1 = $t85;
F1731::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, ($l2 + 100) & 0xFFFFFFFF, (($l1 < (0.0))) ? (0.0) : ((($l1 > (1.0))) ? (1.0) : $l1), $l11);
$t86 = __loadI32($l2 + 96);
$l24 = $t86;
do {
$t87 = __ltu64($l8, $l6);
if ($t87) { break 1; }
$t88 = ((__add64($l8, 1)) === 0);
if ($t88) { break 7; }
F68::run(($l2 + 24) & 0xFFFFFFFF, $l10, $l8, $l6, 40, 2212467323);
$t89 = __loadI32($l2 + 24);
$l10 = $t89;
$t90 = __loadI64($l2 + 32);
$l6 = $t90;
} while (false);
$l13 = ($l10 + $l7) & 0xFFFFFFFF;
__storeF64($l13, $l21 + ($l22 * $l14));
__storeI64((($l13 + 8) & 0xFFFFFFFF), 0);
__storeI64((($l13 + 16) & 0xFFFFFFFF), 0);
__storeI64((($l13 + 24) & 0xFFFFFFFF), 0);
__storeI328((($l13 + 38) & 0xFFFFFFFF), 0);
__storeI3216((($l13 + 36) & 0xFFFFFFFF), 0);
__storeI32((($l13 + 32) & 0xFFFFFFFF), $l24);
$l4 = __add64($l4, 1);
$l7 = ($l7 + 40) & 0xFFFFFFFF;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F68::run(($l2 + 40) & 0xFFFFFFFF, $l10, $l9, $l6, 40, 2212467323);
$t91 = __loadI32($l2 + 40);
$l10 = $t91;
$t92 = __loadI64($l2 + 48);
$l6 = $t92;
} while (false);
$l13 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l1);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l12);
$l8 = __add64($l9, 1);
break 5;
} while (false);
do {
$t93 = __loadI64($l0 + 16);
$t94 = ($t93 === 0);
if ($t94) { break 1; }
F70::run($l17);
} while (false);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
break 7;
} while (false);
F44::run(1106233661, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1106233661, 336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l9;
} while (false);
$t95 = __loadI32($l2 + 184);
$l7 = $t95;
do {
do {
$t96 = __ltu64($l8, $l6);
if ($t96) { break 1; }
$t97 = ($l8 === -1);
if ($t97) { break 2; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l10, $l8, $l6, 40, 2212467323);
$t98 = __loadI32($l2 + 8);
$l10 = $t98;
$t99 = __loadI64($l2 + 16);
$l6 = $t99;
} while (false);
$l15 = __add64($l15, 1);
$l13 = ($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l20);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l7);
$l9 = __add64($l8, 1);
continue 2;
} while (false);
break;
}
F44::run(1106233661, 348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1106233661, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 368) & 0xFFFFFFFF;
}
}
