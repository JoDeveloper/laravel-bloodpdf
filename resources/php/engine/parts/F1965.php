<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1965 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l6 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 1.0;
do {
$t0 = ($l5 < (1.0));
if ($t0) { break 1; }
$l8 = \unpack('q', \pack('e', $l5))[1];
$t1 = __ltu64(9218868437227405312, ($l8 & 9223372036854775807));
if ($t1) { break 1; }
$l7 = (($l5 > (1.0))) ? $l5 : (\unpack('e', \pack('q', ($l8 & 4607182418800017408)))[1]);
} while (false);
$l9 = ($l6 + 280) & 0xFFFFFFFF;
$l10 = 0;
F138::run(($l6 + 184) & 0xFFFFFFFF, 0, 0, 0, 40, $l2, 0, 1571345671);
__storeI32($l6 + 380, 0);
$t2 = __loadI32($l6 + 184);
$l11 = $t2;
__storeI32($l6 + 376, $l11);
$t3 = __loadI64($l6 + 200);
$l12 = $t3;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === $l8);
if ($t4) { break 2; }
do {
$t5 = __ltu64($l8, $l12);
if ($t5) { break 1; }
F68::run(($l6 + 168) & 0xFFFFFFFF, $l11, $l8, $l12, 40, 1571345671);
__storeI64($l6 + 376, 0);
$t6 = __loadI32($l6 + 168);
$l11 = $t6;
__storeI32($l6 + 376, $l11);
$t7 = __loadI64($l6 + 176);
$l12 = $t7;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + $l10) & 0xFFFFFFFF, ($l1 + $l10) & 0xFFFFFFFF, 40);
$l8 = __add64($l8, 1);
$l10 = ($l10 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 392, $l12);
__storeI64($l6 + 384, $l2);
F1750::run(($l6 + 376) & 0xFFFFFFFF, $l4);
do {
do {
$t8 = __loadI64($l6 + 384);
$l12 = $t8;
$t9 = __ltu64(1, $l12);
if ($t9) { break 1; }
$t10 = __loadI64($l6 + 392);
__storeI64($l0 + 16, $t10);
$t11 = __loadI64($l6 + 384);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l6 + 376);
__storeI64($l0, $t12);
break 2;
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
$t13 = (($l3 & 1) === 0);
if ($t13) { break 1; }
$t14 = __loadI32($l6 + 376);
$l11 = $t14;
$l10 = ($l11 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t15 = __loadF64((($l10 + 4294967256) & 0xFFFFFFFF));
$t16 = __loadF64($l11);
$l5 = $t16;
$l13 = $t15 - $l5;
$t17 = (((int)(($l13 <= (0.0005)))) === 0);
if ($t17) { break 2; }
$t18 = __loadI32((($l10 + 4294967288) & 0xFFFFFFFF));
$l1 = $t18;
do {
$t19 = __loadI64($l6 + 392);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
F70::run($l11);
} while (false);
F68::run(($l6 + 152) & 0xFFFFFFFF, 0, 1, 0, 40, 1571345671);
$t21 = __loadI64($l6 + 160);
$l8 = $t21;
$t22 = __loadI32($l6 + 152);
$l10 = $t22;
__storeI64($l10 + 24, 0);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
__storeI328($l10 + 38, 0);
__storeI3216($l10 + 36, 0);
__storeI32($l10 + 32, $l1);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, 2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
__storeI64((($l10 + 48) & 0xFFFFFFFF), 0);
__storeI64((($l10 + 40) & 0xFFFFFFFF), 4607182418800017408);
__storeI64((($l10 + 56) & 0xFFFFFFFF), 0);
__storeI64((($l10 + 64) & 0xFFFFFFFF), 0);
__storeI328((($l10 + 78) & 0xFFFFFFFF), 0);
__storeI3216((($l10 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l10 + 72) & 0xFFFFFFFF), $l1);
break 14;
} while (false);
$t23 = __loadI32($l6 + 376);
$l11 = $t23;
do {
$t24 = (((int)(($l7 > (1.0001)))) === 0);
if ($t24) { break 1; }
$l8 = $l12;
$l10 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = (((int)(($l8 === 0))) === 0);
if ($t25) { break 1; }
$l14 = 0;
$l15 = 0;
$l16 = $l12;
break 5;
} while (false);
$t26 = __loadF64($l10);
__storeF64($l10, __fdiv($t26, $l7));
$l8 = __add64($l8, -1);
$l10 = ($l10 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l17 = (($l12 === 0)) ? 437376 : $l11;
$l15 = 0;
$l14 = 0;
$l18 = $l12;
break 3;
} while (false);
$t27 = F1966::run(__fdiv(((0.0) - $l5), $l13));
$l19 = $t27;
$t28 = F1966::run(__fdiv(($l7 - $l5), $l13));
$l8 = $t28;
$l20 = __add64($l8, 1);
$t29 = ($l20 < $l8);
if ($t29) { break 3; }
$l8 = __sub64($l20, $l19);
$t30 = (((int)(($l20 < $l19))) !== ((int)(($l8 < 0))));
if ($t30) { break 4; }
do {
$t31 = ($l8 < 65);
if ($t31) { break 1; }
$l20 = __add64($l19, 64);
$t32 = ($l20 < $l19);
if ($t32) { break 6; }
} while (false);
$l5 = __fdiv($l13, $l7);
$l21 = $l5 + (1.0);
$l22 = -$l5;
$l16 = $l12;
$l14 = 0;
$l18 = 0;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l19 > $l20);
if ($t33) { break 2; }
$l4 = $l13 * ((float)$l19);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = (__ltu64($l16, $l8)) ? $l8 : $l16;
$l10 = ((($l11 + (__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l12 === $l8);
if ($t34) { break 2; }
$t35 = ($l2 === $l8);
if ($t35) { break 11; }
$l8 = __add64($l8, 1);
$l10 = ($l10 + 40) & 0xFFFFFFFF;
$t36 = __loadF64($l10);
$l5 = __fdiv(($l4 + $t36), $l7);
$t37 = (((int)(($l5 >= $l22))) === 0);
if ($t37) { continue 1; }
$t38 = (((int)(($l5 <= $l21))) === 0);
if ($t38) { continue 1; }
break;
}
$t39 = __loadI32($l10 + 32);
$l11 = $t39;
do {
$t40 = __ltu64($l18, $l15);
if ($t40) { break 1; }
$t41 = ($l18 === -1);
if ($t41) { break 12; }
F68::run(($l6 + 136) & 0xFFFFFFFF, $l14, $l18, $l15, 40, 1571345671);
$t42 = __loadI32($l6 + 136);
$l14 = $t42;
$t43 = __loadI64($l6 + 144);
$l15 = $t43;
} while (false);
$l10 = ($l14 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l10 + 8, 0);
__storeF64($l10, $l5);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI328($l10 + 38, 0);
__storeI3216($l10 + 36, 0);
__storeI32($l10 + 32, $l11);
$l18 = __add64($l18, 1);
$t44 = __loadI32($l6 + 376);
$l11 = $t44;
$t45 = __loadI64($l6 + 384);
$l16 = $t45;
continue 2;
} while (false);
break;
}
$l8 = __add64($l19, 1);
$t46 = ($l8 < $l19);
if ($t46) { break 10; }
$l19 = $l8;
continue 1;
}
} while (false);
$l17 = $l14;
$t47 = __ltu64(1, $l18);
if ($t47) { break 2; }
} while (false);
$l17 = (($l16 === 0)) ? 437376 : $l11;
$l18 = 0;
do {
$t48 = ($l16 === 0);
if ($t48) { break 1; }
$l18 = $l16;
break 2;
} while (false);
$l10 = 0;
break 9;
} while (false);
$t49 = __loadF64($l17);
$t50 = ($t49 > (0.0));
if ($t50) { break 7; }
$l10 = ($l17 + 4294967288) & 0xFFFFFFFF;
$l11 = 0;
$l2 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l8;
$l3 = $l11;
$l8 = $l2;
$t51 = ($l18 === $l8);
if ($t51) { break 2; }
$l2 = __add64($l8, 1);
$l1 = ($l10 + 8) & 0xFFFFFFFF;
$l11 = 1;
$l23 = ($l10 + 40) & 0xFFFFFFFF;
$l10 = $l23;
$t52 = __loadF64($l1);
$l5 = $t52;
$t53 = ($l5 <= (1.0E-9));
if ($t53) { continue 1; }
break;
}
$l10 = ($l12 & 0xFFFFFFFF);
do {
$t54 = (($l3 & 1) === 0);
if ($t54) { break 1; }
$l11 = ($l17 + (__mul32($l10, 40))) & 0xFFFFFFFF;
$t55 = __loadF64($l11);
$l7 = $t55;
$t56 = (((int)(($l7 < (-1.0E-9)))) === 0);
if ($t56) { break 1; }
$l5 = $l5 - $l7;
$t57 = (((int)(($l5 > (1.0E-9)))) === 0);
if ($t57) { break 1; }
F1377::run(($l6 + 372) & 0xFFFFFFFF, ($l11 + 32) & 0xFFFFFFFF, $l23, __fdiv(((0.0) - $l7), $l5));
$t58 = __loadI32($l6 + 372);
$l10 = $t58;
break 11;
} while (false);
$t59 = __loadI32((($l17 + (__mul32($l10, 40))) & 0xFFFFFFFF) + 32);
$l10 = $t59;
break 9;
} while (false);
$t60 = __loadI32((((($l17 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l10 = $t60;
break 8;
} while (false);
F38::run(785672835, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(785672835, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(785672835, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(785672835, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(785672835, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(785672835, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t61 = __loadI32($l17 + 32);
$l10 = $t61;
} while (false);
__storeI32($l6 + 372, $l10);
} while (false);
F68::run(($l6 + 120) & 0xFFFFFFFF, 0, 0, 0, 40, 1571345671);
$t62 = __loadI64($l6 + 128);
$l19 = $t62;
$t63 = __loadI32($l6 + 120);
$l24 = $t63;
__storeI64($l24 + 24, 0);
__storeI64($l24 + 16, 0);
__storeI64($l24 + 8, 0);
__storeI64($l24, 0);
__storeI32($l24 + 32, $l10);
$l1 = ($l17 + 4294967256) & 0xFFFFFFFF;
$l10 = $l24;
$l8 = 0;
$l12 = 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI328($l10 + 38, 0);
__storeI3216($l10 + 36, 0);
$l10 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l18 === $l8);
if ($t64) { break 2; }
$l8 = __add64($l8, 1);
$l10 = ($l10 + 40) & 0xFFFFFFFF;
$t65 = __loadF64($l10);
$l5 = $t65;
$t66 = (((int)(($l5 > (0.0001)))) === 0);
if ($t66) { continue 1; }
$t67 = (((int)(($l5 < (0.9999)))) === 0);
if ($t67) { continue 1; }
break;
}
$t68 = __loadI32($l10 + 32);
$l11 = $t68;
do {
$t69 = __ltu64($l12, $l19);
if ($t69) { break 1; }
$t70 = ($l12 === -1);
if ($t70) { break 4; }
F68::run(($l6 + 104) & 0xFFFFFFFF, $l24, $l12, $l19, 40, 1571345671);
$t71 = __loadI32($l6 + 104);
$l24 = $t71;
$t72 = __loadI64($l6 + 112);
$l19 = $t72;
} while (false);
$l10 = ($l24 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l10 + 8, 0);
__storeF64($l10, $l5);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI32($l10 + 32, $l11);
$l12 = __add64($l12, 1);
continue 2;
} while (false);
break;
}
do {
$t73 = ($l18 !== 0);
if ($t73) { break 1; }
__storeI32($l6 + 368, 0);
break 4;
} while (false);
$t74 = __loadF64($l17);
$t75 = ($t74 >= (1.0));
if ($t75) { break 2; }
$l10 = $l17;
$l8 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l8;
$t76 = ($l18 === $l2);
if ($t76) { break 2; }
$l8 = __add64($l2, 1);
$l10 = ($l10 + 40) & 0xFFFFFFFF;
$t77 = __loadF64($l10);
$l5 = $t77;
$t78 = (((int)(($l5 >= (0.999999999)))) === 0);
if ($t78) { continue 1; }
break;
}
do {
$l11 = ($l17 + (__mul32((((__add64($l2, -1)) & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t79 = __loadF64($l11);
$l7 = $t79;
$t80 = (((int)(($l7 >= (0.999999999)))) === 0);
if ($t80) { break 1; }
$t81 = __loadI32($l11 + 32);
__storeI32($l6 + 368, $t81);
break 5;
} while (false);
$l11 = ($l11 + 32) & 0xFFFFFFFF;
do {
$l5 = $l5 - $l7;
$t82 = (((int)(($l5 <= (1.0E-9)))) === 0);
if ($t82) { break 1; }
$t83 = __loadI32($l11);
__storeI32($l6 + 368, $t83);
break 5;
} while (false);
F1377::run(($l6 + 368) & 0xFFFFFFFF, $l11, ($l10 + 32) & 0xFFFFFFFF, __fdiv(((1.0) - $l7), $l5));
break 4;
} while (false);
$t84 = __loadI32((((($l17 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
__storeI32($l6 + 368, $t84);
break 3;
} while (false);
F44::run(785672835, 226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t85 = __loadI32($l17 + 32);
__storeI32($l6 + 368, $t85);
} while (false);
do {
$t86 = ($l15 === 0);
if ($t86) { break 1; }
F70::run($l14);
} while (false);
do {
$t87 = __loadI64($l6 + 392);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = __loadI6432U($l6 + 376);
F70::run($t89);
} while (false);
$t90 = __loadI32($l6 + 368);
$l11 = $t90;
do {
do {
do {
$t91 = !__ltu64($l12, $l19);
if ($t91) { break 1; }
$l17 = 0;
break 2;
} while (false);
$t92 = ($l12 === -1);
if ($t92) { break 2; }
F68::run(($l6 + 88) & 0xFFFFFFFF, $l24, $l12, $l19, 40, 1571345671);
$t93 = __loadI64($l6 + 96);
$l17 = (int)(($t93 === 0));
$t94 = __loadI32($l6 + 88);
$l24 = $t94;
} while (false);
$l10 = ($l24 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l10 + 8, 0);
__storeI64($l10, 4607182418800017408);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI328($l10 + 38, 0);
__storeI3216($l10 + 36, 0);
__storeI32($l10 + 32, $l11);
$l20 = __add64($l12, 1);
F138::run(($l6 + 64) & 0xFFFFFFFF, 0, 0, 0, 40, $l20, 0, 1571345671);
$t95 = __loadI64($l6 + 80);
$l18 = $t95;
$t96 = __loadI32($l6 + 64);
$l1 = $t96;
__copy($__bloodpdfEngineM, $l1, $l24, 40);
$l11 = ($l6 + 256) & 0xFFFFFFFF;
$l3 = ((($l6 + 288) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l23 = ((($l6 + 328) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l16 = 1;
$l12 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t97 = ($l16 === $l20);
if ($t97) { break 1; }
$l10 = ($l24 + (__mul32((($l16 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 328) & 0xFFFFFFFF, ($l10 + 4294967256) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l6 + 288) & 0xFFFFFFFF, $l10, 40);
$t98 = __loadF64($l6 + 288);
$t99 = __loadF64($l6 + 328);
$l7 = $t99;
$l4 = $t98 - $l7;
$t100 = (((int)(($l4 > (0.002)))) === 0);
if ($t100) { break 4; }
$t101 = __loadI328U($l6 + 363);
$l10 = $t101 & 255;
$t102 = ($l10 === 0);
if ($t102) { break 4; }
$t103 = __loadI328U($l6 + 323);
$l14 = $t103 & 255;
$t104 = ($l14 === 0);
if ($t104) { break 4; }
$t105 = ($l10 === $l14);
if ($t105) { break 4; }
do {
$t106 = __loadI328U($l6 + 360);
$t107 = __loadI328U($l6 + 320);
$t108 = ($t106 !== $t107);
if ($t108) { break 1; }
$t109 = __loadI328U($l6 + 361);
$t110 = __loadI328U($l6 + 321);
$t111 = ($t109 !== $t110);
if ($t111) { break 1; }
$t112 = __loadI328U($l6 + 362);
$t113 = __loadI328U($l6 + 322);
$t114 = ($t112 === $t113);
if ($t114) { break 5; }
} while (false);
$l10 = __mul32((($l12 & 0xFFFFFFFF)), 40);
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l19 = __add64($l12, $l8);
$l2 = __add64($l19, -1);
$t115 = ($l8 === 12);
if ($t115) { break 6; }
$l5 = __fdiv((__u64tof($l8)), (12.0));
F1377::run($l9, $l23, $l3, $l5);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11 + 16, 0);
__storeI328($l6 + 286, 0);
__storeI3216($l6 + 284, 0);
__storeF64($l6 + 248, $l7 + ($l4 * $l5));
do {
$t116 = __ltu64($l2, $l18);
if ($t116) { break 1; }
$t117 = ($l19 === 0);
if ($t117) { break 4; }
F68::run(($l6 + 48) & 0xFFFFFFFF, $l1, $l2, $l18, 40, 1571345671);
$t118 = __loadI32($l6 + 48);
$l1 = $t118;
$t119 = __loadI64($l6 + 56);
$l18 = $t119;
} while (false);
__copy($__bloodpdfEngineM, ($l1 + $l10) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, 40);
$l8 = __add64($l8, 1);
$l10 = ($l10 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t120 = $l17;
if ($t120) { break 1; }
F70::run($l24);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 208) & 0xFFFFFFFF, $l1, 40);
F68::run(($l6 + 16) & 0xFFFFFFFF, 0, 0, 0, 40, 1571345671);
$t121 = __loadI64($l6 + 24);
$l20 = $t121;
$t122 = __loadI32($l6 + 16);
$l9 = $t122;
__copy($__bloodpdfEngineM, $l9, ($l6 + 208) & 0xFFFFFFFF, 40);
$l14 = ($l1 + 4294967256) & 0xFFFFFFFF;
$l2 = __add64($l12, -1);
$l17 = ((($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l8 = 1;
$l16 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l14 + (__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l3 = __mul32((($l16 & 0xFFFFFFFF)), 40);
$l23 = ($l9 + $l3) & 0xFFFFFFFF;
$l11 = ($l23 + 4294967256) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t123 = ($l12 === $l8);
if ($t123) { break 1; }
$t124 = __loadF64($l11);
$l5 = $t124;
$t125 = ($l2 !== $l8);
if ($t125) { break 3; }
$t126 = __loadI32($l17);
$l24 = $t126;
do {
$t127 = (((int)(($l5 >= (0.9999)))) === 0);
if ($t127) { break 1; }
$t128 = !__ltu64(1, $l16);
if ($t128) { break 1; }
__storeI328((($l23 + 4294967294) & 0xFFFFFFFF), 0);
__storeI3216((($l23 + 4294967292) & 0xFFFFFFFF), 0);
__storeI64($l11, 4607180617360166460);
$l10 = ($l23 + 4294967264) & 0xFFFFFFFF;
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10 + 16, 0);
} while (false);
$t129 = !__ltu64($l16, $l20);
if ($t129) { break 2; }
$l7 = 1.0;
$l8 = $l12;
break 6;
} while (false);
do {
$t130 = ($l18 === 0);
if ($t130) { break 1; }
F70::run($l1);
} while (false);
__storeI64($l0 + 16, $l20);
__storeI64($l0 + 8, $l16);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
break 13;
} while (false);
$l7 = 1.0;
$l8 = $l12;
$t131 = ($l16 !== -1);
if ($t131) { break 3; }
F44::run(785672835, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l10 = ($l10 + 40) & 0xFFFFFFFF;
$t132 = __loadF64($l10);
$l7 = $t132;
$t133 = (((int)(($l7 <= ($l5 + (0.0001))))) === 0);
if ($t133) { break 1; }
$l7 = 0.9997;
$l4 = $l5 + (0.0002);
$l19 = \unpack('q', \pack('e', $l4))[1];
$t134 = __ltu64(9218868437227405312, ($l19 & 9223372036854775807));
if ($t134) { break 1; }
do {
$t135 = (((int)(($l4 < (0.9997)))) === 0);
if ($t135) { break 1; }
$l7 = $l4;
break 2;
} while (false);
$l7 = (($l4 > (0.9997))) ? (0.9997) : (\unpack('e', \pack('q', ($l19 | 4607179716640240986)))[1]);
} while (false);
$l8 = __add64($l8, 1);
$t136 = (((int)(($l7 > $l5))) === 0);
if ($t136) { continue 1; }
$t137 = (((int)(($l7 < (0.9998)))) === 0);
if ($t137) { continue 1; }
break;
}
$t138 = __loadI32($l10 + 32);
$l24 = $t138;
$t139 = __ltu64($l16, $l20);
if ($t139) { break 2; }
$t140 = ($l16 === -1);
if ($t140) { break 5; }
} while (false);
F68::run($l6, $l9, $l16, $l20, 40, 1571345671);
$t141 = __loadI32($l6);
$l9 = $t141;
$t142 = __loadI64($l6 + 8);
$l20 = $t142;
} while (false);
$l10 = ($l9 + $l3) & 0xFFFFFFFF;
__storeI64($l10 + 8, 0);
__storeF64($l10, $l7);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI328($l10 + 38, 0);
__storeI3216($l10 + 36, 0);
__storeI32($l10 + 32, $l24);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
F44::run(785672835, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(785672835, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l12;
} while (false);
do {
do {
$t143 = __ltu64($l2, $l18);
if ($t143) { break 1; }
$t144 = ($l2 === -1);
if ($t144) { break 2; }
F68::run(($l6 + 32) & 0xFFFFFFFF, $l1, $l2, $l18, 40, 1571345671);
$t145 = __loadI32($l6 + 32);
$l1 = $t145;
$t146 = __loadI64($l6 + 40);
$l18 = $t146;
} while (false);
$l16 = __add64($l16, 1);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, 40);
$l12 = __add64($l2, 1);
continue 2;
} while (false);
break;
}
F44::run(785672835, 351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(785672835, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 400) & 0xFFFFFFFF;
}
}
