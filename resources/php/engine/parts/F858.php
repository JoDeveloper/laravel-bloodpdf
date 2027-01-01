<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F858 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F78::run(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 40, $l2, 0, 1571345671);
__storeI64($l6 + 384, 0);
__storeI32($l6 + 380, 0);
$t0 = __loadI64($l6 + 64);
__storeI64($l6 + 392, $t0);
$t1 = __loadI64($l6 + 48);
__storeI6432($l6 + 376, $t1);
$l7 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 0);
if ($t2) { break 2; }
$t3 = F74::run(($l6 + 376) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t3, $l1, 40);
$l7 = __add64($l7, -1);
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t4 = F152::run(1.0, $l5);
$l8 = $t4;
do {
do {
$t5 = __ltu64($l2, 2);
if ($t5) { break 1; }
F859::run(($l6 + 376) & 0xFFFFFFFF, $l4);
do {
$t6 = __loadI64($l6 + 384);
$l9 = $t6;
$t7 = __ltu64(1, $l9);
if ($t7) { break 1; }
$t8 = __loadI64($l6 + 392);
__storeI64($l0 + 16, $t8);
$t9 = __loadI64($l6 + 384);
__storeI64($l0 + 8, $t9);
$t10 = __loadI64($l6 + 376);
__storeI64($l0, $t10);
break 3;
} while (false);
__storeI64($l6 + 368, 0);
__storeI64($l6 + 360, 0);
__storeI64($l6 + 352, 0);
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
$t11 = (($l3 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadI32($l6 + 376);
$l10 = $t12;
$l1 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t13 = __loadF64((($l1 + 4294967256) & 0xFFFFFFFF));
$t14 = __loadF64($l10);
$l5 = $t14;
$l11 = $t13 - $l5;
$t15 = (((int)(($l11 <= (0.0005)))) === 0);
if ($t15) { break 2; }
$t16 = __loadI32((($l1 + 4294967288) & 0xFFFFFFFF));
$l3 = $t16;
do {
$t17 = __loadI64($l6 + 392);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
F85::run($l10);
} while (false);
F75::run(($l6 + 32) & 0xFFFFFFFF, 0, 1, 0, 40, 1571345671);
$t19 = __loadI64($l6 + 40);
$l7 = $t19;
$t20 = __loadI32($l6 + 32);
$l1 = $t20;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI328($l1 + 38, 0);
__storeI3216($l1 + 36, 0);
__storeI32($l1 + 32, $l3);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, 2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
__storeI64((($l1 + 48) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 40) & 0xFFFFFFFF), 4607182418800017408);
__storeI64((($l1 + 56) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 72) & 0xFFFFFFFF), $l3);
break 12;
} while (false);
$t21 = __loadI32($l6 + 376);
$l10 = $t21;
$t22 = ($l8 > (1.0001));
if ($t22) { break 2; }
break 8;
} while (false);
$t23 = F860::run(__fdiv(((0.0) - $l5), $l11));
$l2 = $t23;
$t24 = F860::run(__fdiv(($l8 - $l5), $l11));
$l7 = $t24;
$l12 = __add64($l7, 1);
$t25 = ($l12 < $l7);
if ($t25) { break 3; }
$l7 = __sub64($l12, $l2);
$t26 = (((int)(($l12 < $l2))) !== ((int)(($l7 < 0))));
if ($t26) { break 4; }
do {
$t27 = ($l7 < 65);
if ($t27) { break 1; }
$l12 = __add64($l2, 64);
$t28 = ($l12 < $l2);
if ($t28) { break 6; }
} while (false);
$l5 = __fdiv($l11, $l8);
$l13 = $l5 + (1.0);
$l14 = -$l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l2 > $l12);
if ($t29) { break 3; }
$l4 = $l11 * ((float)$l2);
$l7 = $l9;
$l1 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l7 === 0);
if ($t30) { break 2; }
do {
$t31 = __loadF64($l1);
$l5 = __fdiv(($l4 + $t31), $l8);
$t32 = (((int)(($l5 >= $l14))) === 0);
if ($t32) { break 1; }
$t33 = (((int)(($l5 <= $l13))) === 0);
if ($t33) { break 1; }
$t34 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$l15 = $t34;
$t35 = F74::run(($l6 + 352) & 0xFFFFFFFF, 40, 1571345671);
$l3 = $t35;
__storeI64($l3 + 8, 0);
__storeF64($l3, $l5);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeI328($l3 + 38, 0);
__storeI3216($l3 + 36, 0);
__storeI32($l3 + 32, $l15);
} while (false);
$l7 = __add64($l7, -1);
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = __add64($l2, 1);
$t36 = ($l7 < $l2);
if ($t36) { break 7; }
$l2 = $l7;
continue 1;
}
} while (false);
$l7 = $l9;
$l1 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l7 === 0);
if ($t37) { break 7; }
$t38 = __loadF64($l1);
__storeF64($l1, __fdiv($t38, $l8));
$l7 = __add64($l7, -1);
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t39 = __loadI64($l6 + 360);
$l2 = $t39;
$t40 = __ltu64($l2, 2);
if ($t40) { break 5; }
$t41 = __loadI32($l6 + 352);
$l16 = $t41;
break 6;
} while (false);
F45::run(785672835, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l10;
$l2 = $l9;
} while (false);
$l9 = 0;
__storeI64($l6 + 344, 0);
__storeI64($l6 + 336, 0);
__storeI64($l6 + 328, 0);
do {
do {
do {
$t42 = __loadF64($l16);
$t43 = ($t42 > (0.0));
if ($t43) { break 1; }
$l1 = ($l16 + 4294967288) & 0xFFFFFFFF;
$l3 = 0;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l7;
$l17 = $l3;
$l7 = $l9;
$t44 = ($l2 === $l7);
if ($t44) { break 2; }
$l9 = __add64($l7, 1);
$l15 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = 1;
$l18 = ($l1 + 40) & 0xFFFFFFFF;
$l1 = $l18;
$t45 = __loadF64($l15);
$l5 = $t45;
$t46 = ($l5 <= (1.0E-9));
if ($t46) { continue 1; }
break;
}
$l1 = ($l12 & 0xFFFFFFFF);
do {
$t47 = (($l17 & 1) === 0);
if ($t47) { break 1; }
$l3 = ($l16 + (__mul32($l1, 40))) & 0xFFFFFFFF;
$t48 = __loadF64($l3);
$l8 = $t48;
$t49 = (((int)(($l8 < (-1.0E-9)))) === 0);
if ($t49) { break 1; }
$l5 = $l5 - $l8;
$t50 = (((int)(($l5 > (1.0E-9)))) === 0);
if ($t50) { break 1; }
F828::run(($l6 + 324) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l18, __fdiv(((0.0) - $l8), $l5));
$t51 = __loadI32($l6 + 324);
$l3 = $t51;
break 5;
} while (false);
$t52 = __loadI32((((($l16 + (__mul32($l1, 40))) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF));
$l3 = $t52;
break 3;
} while (false);
$t53 = __loadI32((((($l16 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l3 = $t53;
break 2;
} while (false);
$t54 = __loadI32($l16 + 32);
$l3 = $t54;
} while (false);
__storeI32($l6 + 324, $l3);
} while (false);
$l17 = ($l6 + 144) & 0xFFFFFFFF;
$t55 = F74::run(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671);
$l1 = $t55;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l3);
$l7 = $l2;
$l1 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t56 = ($l7 === 0);
if ($t56) { break 2; }
do {
$t57 = __loadF64($l1);
$l5 = $t57;
$t58 = (((int)(($l5 > (0.0001)))) === 0);
if ($t58) { break 1; }
$t59 = (((int)(($l5 < (0.9999)))) === 0);
if ($t59) { break 1; }
$t60 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$l15 = $t60;
$t61 = F74::run(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671);
$l3 = $t61;
__storeI64($l3 + 8, 0);
__storeF64($l3, $l5);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeI328($l3 + 38, 0);
__storeI3216($l3 + 36, 0);
__storeI32($l3 + 32, $l15);
} while (false);
$l7 = __add64($l7, -1);
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t62 = __loadF64($l16);
$t63 = ($t62 >= (1.0));
if ($t63) { break 1; }
$l1 = $l16;
$l7 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7;
$t64 = ($l2 === $l9);
if ($t64) { break 2; }
$l7 = __add64($l9, 1);
$l1 = ($l1 + 40) & 0xFFFFFFFF;
$t65 = __loadF64($l1);
$l5 = $t65;
$t66 = (((int)(($l5 >= (0.999999999)))) === 0);
if ($t66) { continue 1; }
break;
}
do {
$l3 = ($l16 + (__mul32((((__add64($l9, -1)) & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t67 = __loadF64($l3);
$l8 = $t67;
$t68 = (((int)(($l8 >= (0.999999999)))) === 0);
if ($t68) { break 1; }
$t69 = __loadI32($l3 + 32);
__storeI32($l6 + 320, $t69);
break 4;
} while (false);
do {
$l5 = $l5 - $l8;
$t70 = (((int)(($l5 <= (1.0E-9)))) === 0);
if ($t70) { break 1; }
$t71 = __loadI32($l3 + 32);
__storeI32($l6 + 320, $t71);
break 4;
} while (false);
F828::run(($l6 + 320) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF, __fdiv(((1.0) - $l8), $l5));
break 3;
} while (false);
$t72 = __loadI32((((($l16 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
__storeI32($l6 + 320, $t72);
break 2;
} while (false);
$t73 = __loadI32($l16 + 32);
__storeI32($l6 + 320, $t73);
} while (false);
do {
$t74 = __loadI64($l6 + 368);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
$t76 = __loadI6432U($l6 + 352);
F85::run($t76);
} while (false);
do {
$t77 = __loadI64($l6 + 392);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
F85::run($l10);
} while (false);
$t79 = __loadI32($l6 + 320);
$l3 = $t79;
$t80 = F74::run(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671);
$l1 = $t80;
__storeI64($l1 + 8, 0);
__storeI64($l1, 4607182418800017408);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 24, 0);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l3);
do {
$t81 = __loadI64($l6 + 336);
$l9 = $t81;
$t82 = ($l9 === 0);
if ($t82) { break 1; }
F78::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 40, $l9, 0, 1571345671);
__storeI64($l6 + 304, 0);
__storeI32($l6 + 300, 0);
$t83 = __loadI64($l6 + 24);
__storeI64($l6 + 312, $t83);
$t84 = __loadI64($l6 + 8);
__storeI6432($l6 + 296, $t84);
$t85 = __loadI32($l6 + 328);
$l16 = $t85;
__copy($__bloodpdfEngineM, ($l6 + 152) & 0xFFFFFFFF, $l16, 40);
$t86 = F74::run(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t86, ($l6 + 152) & 0xFFFFFFFF, 40);
$l1 = ($l6 + 120) & 0xFFFFFFFF;
$l3 = ((($l6 + 216) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l15 = ((($l6 + 256) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l2 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t87 = ($l2 === $l9);
if ($t87) { break 1; }
$l10 = ($l16 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 256) & 0xFFFFFFFF, ($l10 + 4294967256) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l6 + 216) & 0xFFFFFFFF, $l10, 40);
$t88 = __loadF64($l6 + 216);
$t89 = __loadF64($l6 + 256);
$l8 = $t89;
$l4 = $t88 - $l8;
$t90 = (((int)(($l4 > (0.002)))) === 0);
if ($t90) { break 2; }
$t91 = __loadI328U($l6 + 291);
$l10 = $t91 & 255;
$t92 = ($l10 === 0);
if ($t92) { break 2; }
$t93 = __loadI328U($l6 + 251);
$l18 = $t93 & 255;
$t94 = ($l18 === 0);
if ($t94) { break 2; }
$t95 = ($l10 === $l18);
if ($t95) { break 2; }
do {
$t96 = __loadI328U($l6 + 288);
$t97 = __loadI328U($l6 + 248);
$t98 = ($t96 !== $t97);
if ($t98) { break 1; }
$t99 = __loadI328U($l6 + 289);
$t100 = __loadI328U($l6 + 249);
$t101 = ($t99 !== $t100);
if ($t101) { break 1; }
$t102 = __loadI328U($l6 + 290);
$t103 = __loadI328U($l6 + 250);
$t104 = ($t102 === $t103);
if ($t104) { break 3; }
} while (false);
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = ($l7 === 12);
if ($t105) { break 3; }
$l5 = __fdiv((__u64tof($l7)), (12.0));
F828::run($l17, $l15, $l3, $l5);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1 + 16, 0);
__storeI328($l6 + 150, 0);
__storeI3216($l6 + 148, 0);
__storeF64($l6 + 112, $l8 + ($l4 * $l5));
$t106 = F74::run(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t106, ($l6 + 112) & 0xFFFFFFFF, 40);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
do {
$t107 = __loadI64($l6 + 344);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F85::run($l16);
} while (false);
__storeI64($l6 + 208, 0);
__storeI64($l6 + 200, 0);
__storeI64($l6 + 192, 0);
$t109 = __loadI64($l6 + 304);
$l7 = $t109;
$t110 = ($l7 === 0);
if ($t110) { break 3; }
$t111 = __loadI32($l6 + 296);
$l10 = $t111;
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, $l10, 40);
$t112 = F74::run(($l6 + 192) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t112, ($l6 + 72) & 0xFFFFFFFF, 40);
$l3 = ($l10 + 40) & 0xFFFFFFFF;
$l7 = __add64($l7, -1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t113 = ($l7 === 0);
if ($t113) { break 1; }
$t114 = __loadI64($l6 + 200);
$l2 = $t114;
$l9 = __add64($l2, -1);
$t115 = __ltu64($l2, $l9);
if ($t115) { break 9; }
$t116 = __loadI32((($l3 + 32) & 0xFFFFFFFF));
$l15 = $t116;
$t117 = __loadI32($l6 + 192);
$l1 = $t117;
$t118 = __loadF64((($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF));
$l8 = $t118;
$t119 = ($l7 !== 1);
if ($t119) { break 2; }
$l5 = 1.0;
$t120 = (((int)(($l8 >= (0.9999)))) === 0);
if ($t120) { break 3; }
$t121 = !__ltu64(1, $l2);
if ($t121) { break 3; }
$l1 = ($l1 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l17 = ($l1 + 4294967264) & 0xFFFFFFFF;
__storeI64($l17, 0);
__storeI64((($l1 + 4294967256) & 0xFFFFFFFF), 4607180617360166460);
__storeI64($l17 + 8, 0);
__storeI64($l17 + 16, 0);
__storeI328((($l1 + 4294967294) & 0xFFFFFFFF), 0);
__storeI3216((($l1 + 4294967292) & 0xFFFFFFFF), 0);
break 3;
} while (false);
do {
$t122 = __loadI64($l6 + 312);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
F85::run($l10);
} while (false);
$t124 = __loadI64($l6 + 208);
__storeI64($l0 + 16, $t124);
$t125 = __loadI64($l6 + 200);
__storeI64($l0 + 8, $t125);
$t126 = __loadI64($l6 + 192);
__storeI64($l0, $t126);
break 11;
} while (false);
do {
$t127 = __loadF64($l3);
$l5 = $t127;
$t128 = (((int)(($l5 <= ($l8 + (0.0001))))) === 0);
if ($t128) { break 1; }
$t129 = F157::run($l8 + (0.0002), 0.9997);
$l5 = $t129;
} while (false);
$t130 = (((int)(($l5 > $l8))) === 0);
if ($t130) { break 2; }
$t131 = (((int)(($l5 < (0.9998)))) === 0);
if ($t131) { break 2; }
} while (false);
$t132 = F74::run(($l6 + 192) & 0xFFFFFFFF, 40, 1571345671);
$l1 = $t132;
__storeI64($l1 + 8, 0);
__storeF64($l1, $l5);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 24, 0);
__storeI328($l1 + 38, 0);
__storeI3216($l1 + 36, 0);
__storeI32($l1 + 32, $l15);
} while (false);
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$l7 = __add64($l7, -1);
continue 1;
}
} while (false);
$l2 = __add64($l2, 1);
$t133 = F74::run(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t133, ($l6 + 216) & 0xFFFFFFFF, 40);
continue 1;
}
} while (false);
F48::run(785672835, 359);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 375);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l6 + 312, 0);
__storeI64($l6 + 304, 0);
__storeI64($l6 + 296, 0);
F48::run(785672835, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t134 = __loadI64($l6 + 392);
__storeI64($l0 + 16, $t134);
$t135 = __loadI64($l6 + 384);
__storeI64($l0 + 8, $t135);
$t136 = __loadI64($l6 + 376);
__storeI64($l0, $t136);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 400) & 0xFFFFFFFF;
}
}
