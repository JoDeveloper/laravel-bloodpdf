<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F160 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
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
$l35 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$t2 = !__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 24);
$l1 = ($t3 + (__mul32($l1, 1384))) & 0xFFFFFFFF;
do {
$t4 = ($l3 <= (0.0));
if ($t4) { break 1; }
$l3 = (__fdiv((\floor((($l3 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
$l7 = ($l1 + 4294947920) & 0xFFFFFFFF;
$l8 = ((int)(($l4 == (0.0)))) & ((int)((($l5 & 255) !== 1)));
do {
$t5 = F923::run($l2);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
do {
$t7 = ($l8 === 0);
if ($t7) { break 1; }
$t8 = __loadI64((($l1 + 4294949192) & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI64($l2 + 16);
$l9 = $t10;
$t11 = __loadI64($l2 + 8);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t11;
$t12 = !__ltu64(-256, (__add64($l9, -256)));
if ($t12) { break 1; }
F924::run(($l6 + 80) & 0xFFFFFFFF, $l7, $l2, 0, $l9);
$t13 = __loadI648U($l6 + 80);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$t15 = __loadI64($l6 + 88);
$l9 = $t15;
$t16 = __loadI64((($l1 + 4294949216) & 0xFFFFFFFF));
$t17 = __ltu64($l9, $t16);
if ($t17) { break 4; }
F41::run(1518329528, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F925::run(($l6 + 56) & 0xFFFFFFFF, $l7, $l2, $l8, 0);
$t18 = __loadI32($l6 + 56);
$l2 = $t18;
$t19 = __loadI64($l6 + 64);
$l9 = $t19;
F926::run(($l6 + 80) & 0xFFFFFFFF, $l7, (($l9 === 0)) ? 437376 : $l2, $l9);
do {
$t20 = __loadI64($l6 + 72);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
F70::run($l2);
} while (false);
$t22 = __loadF64($l6 + 80);
$t23 = __loadI3216U($l6 + 88);
$l10 = ($l3 * (__fdiv($t22, (1000.0)))) + ($l4 * ((float)$t23));
break 10;
} while (false);
do {
do {
$t24 = $l8;
if ($t24) { break 1; }
$l11 = (\floor((($l3 * (85.33333333333333)) + (1.0E-9)))) * (0.01171875);
$l12 = 0;
break 2;
} while (false);
$t25 = __loadI64((($l1 + 4294948184) & 0xFFFFFFFF));
$l12 = (int)(($t25 !== 0));
$l11 = 0.0;
} while (false);
$t26 = __loadI64($l2 + 16);
$l9 = $t26;
$l5 = (int)(($l9 < -6917529027641081856));
$l9 = (__shru64($l9, 56)) & 31;
$t27 = __loadI64($l2 + 8);
$l13 = $t27;
$t28 = __loadI32($l2);
$l14 = $t28;
$t29 = __loadI328U((($l1 + 4294948628) & 0xFFFFFFFF));
$l15 = $t29;
$l0 = 0;
do {
$t30 = __loadF64((($l1 + 4294948808) & 0xFFFFFFFF));
$t31 = ($t30 != $l3);
if ($t31) { break 1; }
$l0 = 0;
$t32 = __loadI328U((($l1 + 4294948816) & 0xFFFFFFFF));
$t33 = ($l8 === $t32);
if ($t33) { break 1; }
$t34 = __loadI64((($l1 + 4294948768) & 0xFFFFFFFF));
$l16 = $t34;
$l0 = (int)(($l16 !== 0));
$t35 = ($l16 === 0);
if ($t35) { break 1; }
$t36 = (($l15 & 1) === 0);
if ($t36) { break 1; }
$t37 = __loadI64((($l1 + 4294949144) & 0xFFFFFFFF));
$l0 = (int)(($t37 !== 0));
} while (false);
$l13 = ($l5) ? $l9 : $l13;
$l5 = ($l5) ? $l2 : $l14;
$l17 = ($l1 + 4294948760) & 0xFFFFFFFF;
$l18 = ($l1 + 4294948248) & 0xFFFFFFFF;
$l19 = ($l1 + 4294948256) & 0xFFFFFFFF;
$l20 = ($l1 + 4294948184) & 0xFFFFFFFF;
$l21 = ($l1 + 4294948176) & 0xFFFFFFFF;
$l22 = ($l1 + 4294948224) & 0xFFFFFFFF;
$l23 = ($l1 + 4294948232) & 0xFFFFFFFF;
$l24 = ($l1 + 4294948768) & 0xFFFFFFFF;
$l25 = ($l1 + 4294948612) & 0xFFFFFFFF;
$l26 = ($l1 + 4294949136) & 0xFFFFFFFF;
$l27 = ($l1 + 4294949144) & 0xFFFFFFFF;
$l9 = 0;
$l14 = $l0 ^ 1;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l10 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = !__ltu64($l9, $l13);
if ($t38) { break 10; }
$t39 = __loadI328U((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t39;
$l16 = $l1;
do {
do {
do {
do {
$l31 = ($l1 + 4294967264) & 0xFFFFFFFF;
$l0 = $l31 & 255;
$t40 = $l14 | ((int)(($l0 > 94)));
if ($t40) { break 1; }
$l32 = $l29 & 255;
$t41 = $l28 & ((int)(($l32 === 0)));
if ($t41) { break 2; }
do {
$t42 = ($l12 === 0);
if ($t42) { break 1; }
$t43 = F927::run($l7, $l1);
$t44 = $t43 & 1;
if ($t44) { break 3; }
} while (false);
$l33 = $l31 & 255;
do {
$t45 = ((($l28 & $l15) & 1) === 0);
if ($t45) { break 1; }
$l31 = ($l32 + 4294967264) & 0xFFFFFFFF;
$t46 = (($l31 & 255) !== $l31);
if ($t46) { break 9; }
$l34 = __add64((__mul64(($l31 & 255), 95)), $l33);
$t47 = __loadI64($l27);
$t48 = !__ltu64($l34, $t47);
if ($t48) { break 10; }
$t49 = __loadI32($l26);
$t50 = __loadI3216U((($t49 + (((($l34 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l31 = $t50;
$t51 = ($l31 === 0);
if ($t51) { break 1; }
$t52 = ($l31 === 32768);
if ($t52) { break 3; }
$t53 = __loadI3216U($l25);
$l10 = $l10 + ($l3 * (__fdiv((__fdiv((((float)__s32((__s16_32($l31 & 65535)))) * (1000.0)), ((float)$t53))), (1000.0))));
} while (false);
$t54 = __loadI64($l24);
$t55 = !__ltu64($l33, $t54);
if ($t55) { break 10; }
$t56 = __loadI64($l23);
$t57 = !__ltu64($l16, $t56);
if ($t57) { break 11; }
$l9 = __add64($l9, 1);
$t58 = __loadI32($l17);
$t59 = __loadF64((($t58 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $l10 + ($l4 + $t59);
$l28 = 1;
$t60 = __loadI32($l22);
$t61 = __loadI3216U((($t60 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t61;
$l29 = $l1;
continue 5;
} while (false);
$t62 = ($l0 < 95);
if ($t62) { break 1; }
F238::run(($l6 + 40) & 0xFFFFFFFF, $l2, $l9);
$t63 = __loadI64($l6 + 48);
$l9 = $t63;
$t64 = __loadI32($l6 + 40);
$l0 = $t64;
$t65 = F186::run($l0);
$t66 = $t65 & 1;
if ($t66) { continue 4; }
$l1 = 0;
$t67 = F183::run($l7, $l0);
$l0 = $t67;
$t68 = $l12 & ((int)(__ltu64($l9, $l13)));
if ($t68) { break 2; }
break 3;
} while (false);
__storeI32($l6 + 40, $l1);
$l9 = __add64($l9, 1);
__storeI64($l6 + 48, $l9);
$t69 = __loadI64($l23);
$t70 = !__ltu64($l16, $t69);
if ($t70) { break 10; }
$t71 = __loadI32($l22);
$t72 = __loadI3216U((($t71 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t72;
$t73 = (($l12 & ((int)(__ltu64($l9, $l13)))) === 0);
if ($t73) { break 2; }
$t74 = F927::run($l7, $l1);
$t75 = (($t74 & 1) === 0);
if ($t75) { break 2; }
} while (false);
F238::run(($l6 + 80) & 0xFFFFFFFF, $l2, $l9);
$t76 = __loadI64($l6 + 88);
$l16 = $t76;
$t77 = __loadI32($l6 + 80);
$t78 = F183::run($l7, $t77);
$l31 = $t78;
$t79 = __loadI32($l21);
$t80 = __loadI64($l20);
$l33 = $t80;
F928::run(($l6 + 8) & 0xFFFFFFFF, (($l33 === 0)) ? 437376 : $t79, $l33, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l31 & 65535));
$t81 = __loadI3216U($l6 + 16);
$t82 = __loadI648U($l6 + 8);
$l31 = (int)(($t82 === 1));
$l0 = ($l31) ? $t81 : $l0;
$l1 = ($l31) ? 0 : $l1;
$l9 = ($l31) ? $l16 : $l9;
} while (false);
do {
$t83 = ((($l28 & $l15) & 1) === 0);
if ($t83) { break 1; }
$t84 = F929::run($l7, ((($l29 & 255) << (8 & 31)) & 0xFFFFFFFF) | $l1, (($l30 << (16 & 31)) & 0xFFFFFFFF) | ($l0 & 65535));
$l35 = $t84;
$t85 = ($l35 == (0.0));
if ($t85) { break 1; }
$l10 = $l10 + ($l3 * (__fdiv($l35, (1000.0))));
} while (false);
do {
do {
$t86 = ($l1 === 0);
if ($t86) { break 1; }
$t87 = __loadI64($l19);
$t88 = !__ltu64($l1, $t87);
if ($t88) { break 11; }
$t89 = __loadI32($l18);
$t90 = __loadI3216U((($t89 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l31 = $t90;
break 2;
} while (false);
$t91 = F738::run($l7, $l0);
$l31 = $t91;
} while (false);
do {
do {
$t92 = $l8;
if ($t92) { break 1; }
$t93 = F221::run($l7, $l0, $l11);
$l35 = $t93;
break 2;
} while (false);
$l35 = $l3 * (__fdiv(((float)($l31 & 65535)), (1000.0)));
} while (false);
$l10 = $l10 + ($l4 + $l35);
$l28 = 1;
$l29 = $l1;
$l30 = $l0;
continue 1;
}
} while (false);
F930::run(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
do {
$t94 = __loadI64($l6 + 24);
$t95 = ($t94 !== 1);
if ($t95) { break 1; }
$t96 = __loadI64($l6 + 32);
$l10 = \unpack('e', \pack('q', $t96))[1];
break 9;
} while (false);
$l1 = (($l1 < 14)) ? (($l1 + 4294967295) & 0xFFFFFFFF) : 4294967295;
$l0 = (($l1 < 13)) ? (($l1 + 1) & 0xFFFFFFFF) : 0;
$t97 = __loadI64($l2 + 16);
$l9 = $t97;
$t98 = __loadI64($l2 + 8);
$l13 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t98;
$l10 = 0.0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t99 = !__ltu64($l9, $l13);
if ($t99) { break 9; }
F238::run(($l6 + 80) & 0xFFFFFFFF, $l2, $l9);
$t100 = __loadI64($l6 + 88);
$l9 = $t100;
$t101 = __loadI32($l6 + 80);
$l1 = $t101;
$t102 = F186::run($l1);
$t103 = $t102 & 1;
if ($t103) { continue 1; }
$t104 = F931::run($l0, $l1);
$l10 = $l10 + ($l4 + ($l3 * (__fdiv(((float)($t104 & 65535)), (1000.0)))));
continue 1;
}
} while (false);
$t105 = __loadI32((($l1 + 4294949208) & 0xFFFFFFFF));
$t106 = __loadF32((($t105 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $l3 * (__fdiv($t106, (1000.0)));
break 7;
} while (false);
F38::run(1518329528, 212);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1518329528, 206);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1518329528, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1518329528, 258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1518329528, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1518329528, 419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 112) & 0xFFFFFFFF;
return $l10;
}
}
