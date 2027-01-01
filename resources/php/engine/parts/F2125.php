<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2125 {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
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
$l32 = 0.0;
$l33 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
__fill($__bloodpdfEngineM, ($l6 + 176) & 0xFFFFFFFF, 0, 48);
do {
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
$t1 = ($l8 >= 256);
if ($t1) { break 1; }
__storeI32($l0 + 3608, ($l8 + 1) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $l3;
$t3 = !(($l9 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t5;
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $l7;
$t7 = !(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t8 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = F1354::run($l0, $l8, $l3);
$l11 = $t9;
$l12 = ($l0 + 1472) & 0xFFFFFFFF;
F937::run(($l6 + 88) & 0xFFFFFFFF, $l12, $l3, $l5);
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 328, $t10);
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 320, $t11);
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 312, $t12);
$t13 = F676::run($l8);
$l13 = $t13;
__storeI32($l6 + 308, $l7);
__storeI328($l6 + 306, 0);
__storeI328($l6 + 307, $l13 & 1);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t14;
F880::run(($l6 + 72) & 0xFFFFFFFF, $l0, $l3);
$l15 = ($l2 + 288) & 0xFFFFFFFF;
$l16 = $l4;
do {
do {
$t15 = __loadI648U($l6 + 72);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = !(($l16 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN));
if ($t18) { break 2; }
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = __loadI328U((((($t22 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1355::run($l0, $l1, $l15, $l3, $l7, 1, $t19, $l17, ($t21) ? $l17 : (-1.0), $t23, ($l6 + 312) & 0xFFFFFFFF, ($l2 + 700) & 0xFFFFFFFF);
} while (false);
$l8 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t24;
$t25 = !(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = __loadI32((((($t26 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l8 = $t27;
} while (false);
$l19 = ($l2 + 264) & 0xFFFFFFFF;
$l20 = ($l2 + 584) & 0xFFFFFFFF;
$l21 = ($l2 + 160) & 0xFFFFFFFF;
$l22 = ($l2 + 700) & 0xFFFFFFFF;
$l23 = ($l6 + 200) & 0xFFFFFFFF;
$l24 = (($l4 * 3128) & 0xFFFFFFFF);
$l25 = $l13;
$l26 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$t28 = ($l8 === 4294967295);
if ($t28) { break 1; }
$l9 = $l8;
$t29 = !(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t29) { break 2; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l8 * 28) & 0xFFFFFFFF);
$t31 = __loadI328U((((($t30 + $l5) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$l28 = $t31;
$t32 = ($l28 !== 2);
if ($t32) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = !(($l16 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN));
if ($t34) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1185::run(($l6 + 272) & 0xFFFFFFFF, $l1, ($t35 + $l24) & 0xFFFFFFFF);
F471::run(($l6 + 24) & 0xFFFFFFFF, $l12, $l8);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = !(($l27 ^ \PHP_INT_MIN) < ($t36 ^ \PHP_INT_MIN));
if ($t37) { break 5; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = !(($l9 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN));
if ($t39) { break 6; }
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t40;
if (($addr = $l6 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t41;
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t42;
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t44 = __loadI32((((($t43 + $l5) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l29 = $t44;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 144, $t45);
__storeI64($l6 + 136, $l18);
__storeI32($l6 + 132, $l8);
__storeI32($l6 + 128, $l28);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1186::run($l15, $l1, ($l6 + 128) & 0xFFFFFFFF, ($t46 + ((($l26 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l26, $l29, ($l6 + 312) & 0xFFFFFFFF, $l25, 0, ($l6 + 272) & 0xFFFFFFFF, $l22);
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 < 1);
if ($t48) { break 29; }
$l8 = ($l6 + 128) & 0xFFFFFFFF;
break 28;
} while (false);
F873::run(($l6 + 48) & 0xFFFFFFFF, $l12, $l8);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t49;
__storeI64($l6 + 264, $l18);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t50;
__storeI64($l6 + 256, $l30);
if (($addr = $l6 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 252, $t51);
if (($addr = $l6 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t52;
__storeI32($l6 + 248, $l29);
do {
do {
$t53 = ($l28 !== 1);
if ($t53) { break 1; }
$t54 = F1353::run(($l6 + 248) & 0xFFFFFFFF);
$t55 = (($t54 & 1) === 0);
if ($t55) { break 2; }
} while (false);
$t56 = ($l18 < 1);
if ($t56) { break 29; }
$l8 = ($l6 + 248) & 0xFFFFFFFF;
break 28;
} while (false);
F2120::run($l0, $l8, 1);
$l28 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = !(($l9 ^ \PHP_INT_MIN) < ($t57 ^ \PHP_INT_MIN));
if ($t58) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t60 = __loadI32((($t59 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l28 = $t60;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = !(($l28 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN));
if ($t62) { break 6; }
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = ($t63 + ((($l28 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l28 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t64;
$t65 = ($l31 === 20);
if ($t65) { break 1; }
if (($addr = $l28 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l28 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l28 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$t69 = F2121::run($l0, $l1, $l2, $l8, $t66, $t67, $t68, $l4, ($l6 + 312) & 0xFFFFFFFF);
$t70 = (($t69 & 1) === 0);
if ($t70) { break 2; }
} while (false);
$t71 = ($l18 < 1);
if ($t71) { break 29; }
$l8 = ($l6 + 248) & 0xFFFFFFFF;
break 28;
} while (false);
do {
$t72 = F1202::run($l31);
$t73 = $t72 & 1;
if ($t73) { break 1; }
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = __add64((($l28) ? (((($l18 >> 56) & 255)) & 31) : $l30), -2);
$t74 = ((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t74) { break 11; }
$l28 = ($l28) ? (($l6 + 248) & 0xFFFFFFFF) : $l29;
do {
do {
$t75 = ($l27 & 0xFFFFFFFF);
if ($t75 === 0) { break 2; } elseif ($t75 === 1) { break 1; } else { break 2; }
} while (false);
$t76 = F21::run($l28, 1053963, 3);
$t77 = ($t76 === 0);
if ($t77) { break 2; }
break 12;
} while (false);
if (($addr = $l28) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 !== 29282);
if ($t79) { break 11; }
} while (false);
$t80 = $l31;
if ($t80 === 0) { break 12; } elseif ($t80 === 1) { break 13; } elseif ($t80 === 2) { break 11; } else { break 13; }
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = !(($l16 ^ \PHP_INT_MIN) < ($t81 ^ \PHP_INT_MIN));
if ($t82) { break 6; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t83;
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$l17 = ($t84) ? $l32 : (-1.0);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t86 = __loadI328U((((($t85 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l8 = $t86;
F881::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l3);
do {
do {
do {
$t87 = __loadI648U($l6 + 8);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1355::run($l0, $l1, $l15, $l3, $l7, 0, $t89, $l32, $l17, (int)((($l8 & 255) !== 0)), ($l6 + 312) & 0xFFFFFFFF, $l22);
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 >= 1);
if ($t91) { break 2; }
break 3;
} while (false);
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 < 1);
if ($t93) { break 2; }
} while (false);
F64::run(($l6 + 312) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = !(($l10 ^ \PHP_INT_MIN) < ($t94 ^ \PHP_INT_MIN));
if ($t95) { break 7; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1364::run($l15, $l14, ($t96 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t97, $l17, (int)((($l8 & 255) !== 0)));
F1356::run($l0, $l11);
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t98;
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t99 = ($l5 > $l8);
if ($t99) { break 8; }
__storeI32($l0 + 3608, $l5);
break 32;
} while (false);
F48::run(225391964, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 569);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(225391964, 626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t100 = F1228::run(($l6 + 248) & 0xFFFFFFFF);
$l28 = $t100;
$t101 = ($l31 === 0);
if ($t101) { break 2; }
$t102 = (($l28 & 1) === 0);
if ($t102) { break 2; }
$t103 = ($l31 !== 2);
if ($t103) { break 3; }
} while (false);
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = __add64((($l28) ? (((($l18 >> 56) & 255)) & 31) : $l30), -2);
$t104 = ((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t104) { break 11; }
$l28 = ($l28) ? (($l6 + 248) & 0xFFFFFFFF) : $l29;
$t105 = ($l27 & 0xFFFFFFFF);
if ($t105 === 0) { break 3; } elseif ($t105 === 1) { break 4; } else { break 3; }
} while (false);
do {
$t106 = ($l18 < 1);
if ($t106) { break 1; }
F64::run(($l6 + 248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t107;
$t108 = !(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t108) { break 6; }
$t109 = !(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t109) { break 7; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t110;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
$t114 = __loadI328U((((($l28 + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1364::run($l15, $l14, ($l28 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t111, ($t113) ? $t112 : (-1.0), $t114);
F2350::run($l0, $l15, $l14, $l26, $l25);
F1170::run($l0, $l1, $l2, $l4);
F2351::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
if (($addr = $l2 + 680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t115 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t115;
if (($addr = $l2 + 195) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t116;
$l29 = $l21;
do {
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t118 = (((int)(($t117 > (0.0)))) === 0);
if ($t118) { break 1; }
$l29 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = !(($l9 ^ \PHP_INT_MIN) < ($t119 ^ \PHP_INT_MIN));
if ($t120) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t122 = __loadI32((($t121 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = $t122;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = !(($l29 ^ \PHP_INT_MIN) < ($t123 ^ \PHP_INT_MIN));
if ($t124) { break 9; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t126 = __loadI328U((((($t125 + ((($l29 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$l29 = ($t126) ? $l20 : $l21;
} while (false);
$l28 = $l28 | $l26;
__storeI64($l6 + 224, 0);
__storeI64($l6 + 232, 0);
__storeI64($l6 + 240, 0);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t127;
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t128;
$t129 = (((int)(($l18 === 0))) === 0);
if ($t129) { break 4; }
if (($addr = $l29) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t130;
$l33 = 0.0;
break 5;
} while (false);
$t131 = ($l18 < 1);
if ($t131) { break 12; }
break 11;
} while (false);
if (($addr = $l28) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 === 29282);
if ($t133) { break 9; }
break 8;
} while (false);
$t134 = F21::run($l28, 1053963, 3);
$t135 = $t134;
if ($t135) { break 7; }
$t136 = ($l18 >= 1);
if ($t136) { break 9; }
break 10;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = !(($l16 ^ \PHP_INT_MIN) < ($t137 ^ \PHP_INT_MIN));
if ($t138) { break 5; }
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t141 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t145 = __loadI328U((((($t144 + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1221::run(($l6 + 176) & 0xFFFFFFFF, $l0, $l8, $l31, $t139, $t140, $l17, $t141, $t142, $t143, $l28, $t145, $t146, $l18);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t147;
__storeI64($l23, 0);
if (($addr = $l23 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t148;
__storeI64($l23 + 8, 0);
if (($addr = $l23 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t149;
__storeI64($l23 + 16, 0);
__storeI64($l6 + 152, $l18);
__storeI64($l6 + 160, $l27);
__storeI64($l6 + 168, $l30);
__storeI64($l6 + 224, $l18);
__storeI64($l6 + 232, $l27);
__storeI64($l6 + 240, $l30);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t150;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t151;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t152;
} while (false);
__storeI64($l6 + 112, 0);
__storeI64($l6 + 120, 0);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2072::run($l0, $l1, $l8, $l32, $t153, ($l6 + 312) & 0xFFFFFFFF, 0, 0.0, ($l6 + 112) & 0xFFFFFFFF, ($l6 + 224) & 0xFFFFFFFF, $l19);
F2116::run($l0, $l1, $l2, $l8, $l31, $l28, $l33, $l17, $l32);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t154;
break 9;
} while (false);
F48::run(225391964, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 474);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = !(($l9 ^ \PHP_INT_MIN) < ($t155 ^ \PHP_INT_MIN));
if ($t156) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t158 = __loadI328U((((($t157 + $l5) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t159 = F1166::run(($l6 + 248) & 0xFFFFFFFF, $t158);
$l28 = $t159;
do {
$t160 = ($l18 < 1);
if ($t160) { break 1; }
F64::run(($l6 + 248) & 0xFFFFFFFF);
} while (false);
$t161 = $l28 & 1;
if ($t161) { break 4; }
$t162 = F2124::run($l0, $l8, 0);
$t163 = (($t162 & 1) === 0);
if ($t163) { break 4; }
F2350::run($l0, $l15, $l14, $l26, $l25);
F2125::run($l0, $l1, $l2, $l8, $l4, ($l6 + 312) & 0xFFFFFFFF);
F2351::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t164;
break 5;
} while (false);
F48::run(225391964, 285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t165 = ($l18 < 1);
if ($t165) { break 2; }
} while (false);
F64::run(($l6 + 248) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = (($l16 ^ \PHP_INT_MIN) < ($t166 ^ \PHP_INT_MIN));
if ($t167) { break 1; }
F48::run(225391964, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t169;
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t172 = __loadI328U((((($t171 + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1352::run($l0, $l1, $l15, $l8, $l26, $t168, $l17, ($t170) ? $l17 : (-1.0), $t172, ($l6 + 312) & 0xFFFFFFFF, $l22);
} while (false);
$l8 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t173;
$t174 = !(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t174) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t176 = __loadI32((((($t175 + $l5) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t176;
} while (false);
if (($addr = $l6 + 307) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t177;
if (($addr = $l6 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t178;
continue 4;
} while (false);
F64::run($l8);
} while (false);
$l8 = 4294967295;
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t179;
$t180 = !(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t180) { continue 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t182 = __loadI32((((($t181 + $l5) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t182;
continue 1;
}
break;
}
} while (false);
F48::run(225391964, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 336) & 0xFFFFFFFF;
}
}
