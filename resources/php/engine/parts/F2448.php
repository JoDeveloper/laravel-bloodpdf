<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2448 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1472) & 0xFFFFFFFF;
$l9 = $l4 & 1;
$l10 = 0;
$l11 = $l3;
$l12 = $l2;
$l13 = 0;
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
$t0 = ($l11 === 0);
if ($t0) { break 1; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
$t2 = (($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < __s32(4294967295));
if ($t2) { break 9; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $l14;
$t4 = !(($l15 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } else { break 12; }
} while (false);
F471::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l14);
if (($addr = $l7 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
__storeI64($l7 + 176, $l15);
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 168, $t9);
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 160, $t10);
$t11 = F1491::run(($l7 + 160) & 0xFFFFFFFF);
$l14 = $t11;
do {
$t12 = ($l15 < 1);
if ($t12) { break 1; }
F64::run(($l7 + 160) & 0xFFFFFFFF);
} while (false);
$l10 = ($l14 ^ 1) | $l10;
break 11;
} while (false);
F873::run(($l7 + 80) & 0xFFFFFFFF, $l8, $l14);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t13;
__storeI64($l7 + 392, $l16);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 384, $t14);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 376, $t15);
$t16 = F1353::run(($l7 + 376) & 0xFFFFFFFF);
$l17 = $t16;
do {
$t17 = ($l16 < 1);
if ($t17) { break 1; }
F64::run(($l7 + 376) & 0xFFFFFFFF);
} while (false);
$t18 = $l17 & 1;
if ($t18) { break 10; }
$l17 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = !(($l15 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI32((($t21 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t22;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l17 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t25 + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t26;
$t27 = ($l17 === 20);
if ($t27) { break 10; }
if (($addr = $l14 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = (($t28 & 6) === 2);
if ($t29) { break 10; }
$t30 = ($l17 !== 13);
if ($t30) { break 9; }
do {
$t31 = (($l10 & 1) === 0);
if ($t31) { break 1; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t32 = ($l13 === 0);
if ($t32) { break 5; }
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t33 = ($l13 === 0);
if ($t33) { break 5; }
$l10 = 0;
break 10;
} while (false);
do {
$t34 = (($l10 & 1) === 0);
if ($t34) { break 1; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t35 = ($l13 === 0);
if ($t35) { break 6; }
break 7;
} while (false);
$t36 = (((int)(($l13 === 0))) === 0);
if ($t36) { break 6; }
$l12 = 0;
$l13 = 0;
$l11 = 0;
break 7;
} while (false);
F48::run(1315547396, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1315547396, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1315547396, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1315547396, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1315547396, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F282::run(($l7 + 64) & 0xFFFFFFFF, 32, $l13, 2631094793);
if (($addr = $l7 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t37;
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t38;
} while (false);
__storeI64($l7 + 368, $l11);
__storeI64($l7 + 360, 0);
__storeI32($l7 + 356, 0);
__storeI32($l7 + 352, $l12);
__storeI64($l7 + 328, 0);
__storeI64($l7 + 336, 0);
__storeI64($l7 + 344, 0);
__storeI64($l7 + 304, 0);
__storeI64($l7 + 312, 0);
__storeI64($l7 + 320, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t39 = ($l3 === 0);
if ($t39) { break 1; }
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t40;
$t41 = (($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > __s32(4294967294));
if ($t41) { break 1; }
F133::run(($l7 + 304) & 0xFFFFFFFF, $l12);
break 7;
} while (false);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $l12;
$t43 = !(($l11 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN));
if ($t43) { break 2; }
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadI328U((((($t44 + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t46 = ($t45 + 4294967295) & 0xFFFFFFFF;
if ($t46 === 0) { break 2; } elseif ($t46 === 1) { break 1; } else { break 8; }
} while (false);
F133::run(($l7 + 304) & 0xFFFFFFFF, $l12);
break 7;
} while (false);
F873::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l12);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t47;
__storeI64($l7 + 296, $l15);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 288, $t48);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 280, $t49);
$t50 = F1353::run(($l7 + 280) & 0xFFFFFFFF);
$l14 = $t50;
do {
$t51 = ($l15 < 1);
if ($t51) { break 1; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t52 = $l14 & 1;
if ($t52) { break 6; }
$l14 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = !(($l11 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t56 = __loadI32((($t55 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t56;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = !(($l14 ^ \PHP_INT_MIN) < ($t57 ^ \PHP_INT_MIN));
if ($t58) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t59 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t60;
$t61 = ($l10 === 20);
if ($t61) { break 6; }
if (($addr = $l14 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$t63 = (($t62 & 6) === 2);
if ($t63) { break 6; }
$t64 = ($l10 !== 13);
if ($t64) { break 4; }
do {
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t65;
$t66 = ($l11 === 0);
if ($t66) { break 1; }
if (($addr = $l7 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t67;
F2022::run(($l7 + 24) & 0xFFFFFFFF, $l1, $l10, $l11);
do {
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t68;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t69;
$t70 = !(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t70) { break 1; }
$t71 = (($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t71) { break 7; }
if (($addr = $l7 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t72;
F2018::run(($l7 + 256) & 0xFFFFFFFF, $l1, ($l10 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l15 - $l16) ? $v64 : __sub64($l15, $l16)), $l11, ((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 - $l11) ? $v64 : __sub64($l13, $l11))) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
do {
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 === 0);
if ($t74) { break 1; }
__storeI32($l7 + 152, 4294967295);
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t75);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t76);
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 144, $t77);
__storeI328($l7 + 156, $l9);
F1818::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 === 0);
if ($t79) { break 1; }
$t80 = __loadI6432U($l7 + 256);
F85::run($t80);
} while (false);
__storeI64($l7 + 312, 0);
} while (false);
if (($addr = $l7 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t81;
F2447::run(($l7 + 232) & 0xFFFFFFFF, $l1, $l12);
if (($addr = $l7 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t82;
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t83;
F2018::run(($l7 + 208) & 0xFFFFFFFF, $l1, (($l15 === 0)) ? 1298688 : $l10, $l15, $l11, ((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 - $l11) ? $v64 : __sub64($l13, $l11))) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
do {
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 === 0);
if ($t85) { break 1; }
F85::run($l10);
} while (false);
$l10 = 1;
do {
$t86 = $l4 & 1;
if ($t86) { break 1; }
if (($addr = $l14 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$l10 = (int)(($t87 === 2));
} while (false);
__storeI32($l7 + 152, $l12);
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t88);
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t89);
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 144, $t90);
__storeI328($l7 + 156, $l10);
F1818::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
break 6;
} while (false);
do {
do {
do {
do {
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t91;
$t92 = ($l3 === 0);
if ($t92) { break 1; }
if (($addr = $l7 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t93;
F2022::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t94;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t95;
$t96 = !(($l15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t96) { break 2; }
$t97 = !(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t97) { break 3; }
F48::run(1315547396, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l7 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 === 0);
if ($t99) { break 1; }
$t100 = __loadI6432U($l7 + 304);
F85::run($t100);
} while (false);
if (($addr = $l7 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t101 === 0);
if ($t102) { break 3; }
$t103 = __loadI6432U($l7 + 328);
F85::run($t103);
break 3;
} while (false);
do {
if (($addr = $l7 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 === 0);
if ($t105) { break 1; }
F85::run($l2);
} while (false);
if (($addr = $l7 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 === 0);
if ($t107) { break 2; }
$t108 = __loadI6432U($l7 + 328);
F85::run($t108);
break 2;
} while (false);
if (($addr = $l7 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t109;
F2018::run(($l7 + 184) & 0xFFFFFFFF, $l1, ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l15) ? $v64 : __sub64($l11, $l15)), $l3, ((($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 - $l3) ? $v64 : __sub64($l13, $l3))) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
do {
if (($addr = $l7 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t111 = ($t110 === 0);
if ($t111) { break 1; }
F85::run($l2);
} while (false);
do {
if (($addr = $l7 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI6432U($l7 + 328);
F85::run($t114);
} while (false);
do {
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 === 0);
if ($t116) { break 1; }
__storeI32($l7 + 152, 4294967295);
if (($addr = $l7 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t117);
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t118);
if (($addr = $l7 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 144, $t119);
__storeI328($l7 + 156, $l9);
F1818::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l7 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$t122 = __loadI6432U($l7 + 184);
F85::run($t122);
} while (false);
if (($addr = $l7 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t123);
if (($addr = $l7 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t124);
if (($addr = $l7 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t125);
$__bloodpdfEngineG0 = ($l7 + 400) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1315547396, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1315547396, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F133::run(($l7 + 304) & 0xFFFFFFFF, $l12);
break 2;
} while (false);
F48::run(1315547396, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 1;
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
}
}
