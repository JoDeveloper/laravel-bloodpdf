<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1085 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$l3 = 1;
break 2;
} while (false);
$l3 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$l5 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t3 = ($l1 === $l6);
if ($t3) { break 2; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t5 = ($l7 !== $l4);
if ($t5) { break 3; }
continue 1;
}
} while (false);
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, 0);
__storeI64($l2 + 248, 0);
__storeI64($l2 + 224, 0);
__storeI64($l2 + 232, 0);
__storeI64($l2 + 240, 0);
__storeI64($l2 + 200, 0);
__storeI64($l2 + 208, 0);
__storeI64($l2 + 216, 0);
__storeI64($l2 + 176, 0);
__storeI64($l2 + 184, 0);
__storeI64($l2 + 192, 0);
__storeI64($l2 + 152, 0);
__storeI64($l2 + 160, 0);
__storeI64($l2 + 168, 0);
__storeI64($l2 + 144, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, 0);
$l8 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l8 === $l1);
if ($t6) { break 6; }
$l9 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l10 = ($l0 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = ($l12 !== $l4);
if ($t8) { break 1; }
$l8 = $l9;
continue 3;
} while (false);
do {
do {
do {
do {
$t9 = ($l12 === $l11);
if ($t9) { break 1; }
$l13 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run(($l2 + 56) & 0xFFFFFFFF, ($t10 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
__storeI64($l2 + 120, $l14);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
__storeI64($l2 + 112, $l6);
if (($addr = $l2 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 108, $t13);
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
__storeI32($l2 + 104, $l5);
do {
do {
$l15 = (int)(($l14 < -6917529027641081856));
$l16 = ($l15) ? (((($l14 >> 56) & 255)) & 31) : $l6;
$t15 = ($l16 === 0);
if ($t15) { break 1; }
$l6 = $l16;
$l17 = ($l15) ? (($l2 + 104) & 0xFFFFFFFF) : $l5;
$l5 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l6 === 0);
if ($t16) { break 2; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t17;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t18 = ($l15 === 46);
if ($t18) { continue 1; }
break;
}
$l18 = ($l16 & 0xFFFFFFFF);
$l6 = 0;
$l15 = 0;
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t19;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l19 === $l6);
if ($t21) { break 6; }
do {
$t22 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l7 = $t22;
$t23 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l20 = (int)(($l7 < -6917529027641081856));
$t24 = ((($l20) ? (((($l7 >> 56) & 255)) & 31) : $t23) !== $l16);
if ($t24) { break 1; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = F21::run(($l20) ? $l5 : $t25, $l17, $l18);
$t27 = ($t26 === 0);
if ($t27) { break 4; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = $l13;
$t28 = ($l14 < 1);
if ($t28) { continue 6; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
$l12 = $l13;
continue 6;
} while (false);
do {
$t29 = ($l14 < 1);
if ($t29) { break 1; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = !(($l6 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN));
if ($t31) { break 2; }
do {
if (($addr = $l2 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$l15 = ($t32 + $l5) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = !(($l8 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
__storeI64($l15, $l8);
} while (false);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = !(($l6 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN));
if ($t36) { break 4; }
do {
if (($addr = $l2 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t37 + $l5) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = !(($t38 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t39) { break 1; }
__storeI64($l15, $l8);
} while (false);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = !(($l6 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN));
if ($t41) { break 7; }
do {
if (($addr = $l2 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t42 + $l5) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = !(($l12 ^ \PHP_INT_MIN) < ($t43 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
__storeI64($l15, $l12);
} while (false);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = !(($l6 ^ \PHP_INT_MIN) < ($t45 ^ \PHP_INT_MIN));
if ($t46) { break 8; }
do {
if (($addr = $l2 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t47 + $l5) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = !(($t48 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t49) { break 1; }
__storeI64($l15, $l12);
} while (false);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = !(($l6 ^ \PHP_INT_MIN) < ($t50 ^ \PHP_INT_MIN));
if ($t51) { break 9; }
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t52 + $l5) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t53 + 1) ? $v64 : __add64($t53, 1));
$t54 = ($l6 === 0);
if ($t54) { break 10; }
__storeI64($l5, $l6);
$l12 = $l13;
continue 5;
} while (false);
F48::run(1261888888, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = F74::run(($l2 + 248) & 0xFFFFFFFF, 24, 2523777777);
$l5 = $t55;
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t56);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t57);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t58);
$t59 = F74::run(($l2 + 224) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t59, $l8);
$t60 = F74::run(($l2 + 200) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t60, $l8);
$t61 = F74::run(($l2 + 176) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t61, $l12);
$t62 = F74::run(($l2 + 152) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t62, $l12);
$t63 = F74::run(($l2 + 128) & 0xFFFFFFFF, 8, 2523777777);
__storeI64($t63, 1);
$l12 = $l13;
continue 2;
} while (false);
break;
}
break;
}
F48::run(1261888888, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t64;
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t65;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t66;
if (($addr = $l2 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t67;
if (($addr = $l2 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t68;
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t69;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t70;
if (($addr = $l2 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t71;
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t72;
if (($addr = $l2 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t73;
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t74;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t75;
$l4 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l3 = (int)(($l4 === $l8));
$t76 = $l3;
if ($t76) { break 1; }
$t77 = ($l4 !== $l1);
if ($t77) { break 2; }
F48::run(1261888888, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 === 0);
if ($t79) { break 1; }
F85::run($l22);
} while (false);
do {
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 === 0);
if ($t81) { break 1; }
F85::run($l25);
} while (false);
do {
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = ($t82 === 0);
if ($t83) { break 1; }
F85::run($l24);
} while (false);
do {
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 === 0);
if ($t85) { break 1; }
F85::run($l29);
} while (false);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = (((int)(($t86 === 0))) === 0);
if ($t87) { break 12; }
$l3 = 1;
break 13;
} while (false);
do {
$t88 = ($l4 === $l9);
if ($t88) { break 1; }
$l15 = ($l4 & 0xFFFFFFFF);
$l5 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$t89 = __loadI64((($l29 + $l5) & 0xFFFFFFFF));
$l11 = $t89;
$t90 = __loadI64((($l28 + $l5) & 0xFFFFFFFF));
$l13 = $t90;
$l6 = (\is_int($v64 = $l11 - $l13) ? $v64 : __sub64($l11, $l13));
$t91 = (($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t91) { break 3; }
$t92 = ($l4 === $l27);
if ($t92) { break 4; }
$t93 = ($l4 === $l26);
if ($t93) { break 5; }
$l30 = ($l25 + $l5) & 0xFFFFFFFF;
if (($addr = $l30) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t94;
$l31 = ($l24 + $l5) & 0xFFFFFFFF;
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (\is_int($v64 = $l7 - $t95) ? $v64 : __sub64($l7, $t95));
$t96 = (($l7 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t96) { break 6; }
F20::run(($l2 + 32) & 0xFFFFFFFF, (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1)), 0, (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1)), 0);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = (((int)(($t97 === 0))) === 0);
if ($t98) { break 7; }
$t99 = ($l4 === $l23);
if ($t99) { break 8; }
$t100 = __loadI64((($l22 + $l5) & 0xFFFFFFFF));
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t100 !== $t101);
if ($t102) { break 10; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l15 = ($l21 + ((($l15 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = (($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t103) { continue 3; }
if (($addr = $l30) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t104;
$l14 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t105;
$l5 = __mul32((($l6 & 0xFFFFFFFF)), 24);
$l20 = ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = (($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t106) { break 2; }
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = !(($l6 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN));
if ($t108) { break 12; }
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run(($l2 + 8) & 0xFFFFFFFF, ($t109 + $l5) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t110;
__storeI64($l2 + 96, $l7);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t111;
__storeI64($l2 + 88, $l16);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 84, $t112);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t113;
__storeI32($l2 + 80, $l17);
do {
do {
$l18 = (int)(($l7 < -6917529027641081856));
$l19 = ($l18) ? (((($l7 >> 56) & 255)) & 31) : $l16;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t114;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l16 < -6917529027641081856));
$t116 = ($l19 === (($l10) ? (((($l16 >> 56) & 255)) & 31) : $t115));
if ($t116) { break 1; }
$l17 = 1;
break 2;
} while (false);
do {
$t117 = (((int)(($l19 === 0))) === 0);
if ($t117) { break 1; }
$l17 = 0;
break 2;
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t119 = F21::run(($l18) ? (($l2 + 80) & 0xFFFFFFFF) : $l17, ($l10) ? $l15 : $t118, ($l19 & 0xFFFFFFFF));
$l17 = (int)(($t119 !== 0));
} while (false);
do {
$t120 = ($l7 < 1);
if ($t120) { break 1; }
F64::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t121 = ($l17 === 0);
if ($t121) { break 1; }
do {
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = ($t122 === 0);
if ($t123) { break 1; }
F85::run($l22);
} while (false);
do {
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 === 0);
if ($t125) { break 1; }
F85::run($l25);
} while (false);
do {
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t127 = ($t126 === 0);
if ($t127) { break 1; }
F85::run($l24);
} while (false);
do {
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 === 0);
if ($t129) { break 1; }
F85::run($l29);
} while (false);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = (((int)(($t130 === 0))) === 0);
if ($t131) { break 16; }
break 15;
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t132 = ($l14 !== $l6);
if ($t132) { continue 1; }
break;
}
} while (false);
$l5 = (int)(($l13 === $l11));
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t133 = $l5;
if ($t133) { continue 3; }
continue 1;
}
} while (false);
break;
}
F48::run(1261888888, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1261888888, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1261888888, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 === 0);
if ($t135) { break 1; }
F85::run($l22);
} while (false);
do {
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t137 = ($t136 === 0);
if ($t137) { break 1; }
F85::run($l25);
} while (false);
do {
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = ($t138 === 0);
if ($t139) { break 1; }
F85::run($l24);
} while (false);
do {
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t141 = ($t140 === 0);
if ($t141) { break 1; }
F85::run($l29);
} while (false);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = (((int)(($t142 === 0))) === 0);
if ($t143) { break 2; }
} while (false);
$l3 = 0;
break 2;
} while (false);
F85::run($l28);
} while (false);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l21, $l8, $t144);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 272) & 0xFFFFFFFF;
return $l3;
}
}
