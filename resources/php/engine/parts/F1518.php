<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1518 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 2000) & 0xFFFFFFFF;
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
F410::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1298688 : $t0, $l6);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeF64($l2 + 24, $l3);
$l8 = ($l0 + 3080) & 0xFFFFFFFF;
$l9 = 0.0;
do {
$l10 = $l3 - $l7;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l10 + $t3;
$t4 = (((int)(($l3 >= (0.0)))) === 0);
if ($t4) { break 1; }
$l9 = $l3;
$t5 = ($l3 != (0.0));
if ($t5) { break 1; }
$l9 = 0.0;
} while (false);
__storeF64($l4 + 24, $l9);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 16, $t6);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 8, $t7);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4, $t8);
F146::run($l2, $l4, $l5, $l8);
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = ($l10 == (0.0));
if ($t9) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
$t12 = !(($l8 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t13 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t14 = __loadI64((($l8 + 2520) & 0xFFFFFFFF));
$l6 = $t14;
$t15 = __loadI64((($l8 + 2512) & 0xFFFFFFFF));
$t16 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t15) === 0);
if ($t16) { break 1; }
F961::run($l0, $l1, $l2);
} while (false);
$t17 = ($l10 <= (0.01));
if ($t17) { break 7; }
if (($addr = $l2 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = (($t18 & 255) !== 4);
if ($t19) { break 7; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t21;
$t22 = !(($l8 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t22) { break 7; }
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t23;
$t24 = ($l11 === 0);
if ($t24) { break 7; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t25 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 3070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t26 <= 1);
if ($t27) { break 1; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
F410::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1298688 : $t28, $l6);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 96, 0);
__storeI64($l4 + 104, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 80, 0);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t30;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t31;
$l14 = ($l13 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l14 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l8;
$t32 = ($l11 === $l6);
if ($t32) { break 9; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t34;
$t35 = !(($l18 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN));
if ($t35) { break 5; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t36 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = (($t37 & 6) === 2);
if ($t38) { continue 1; }
break;
}
do {
$t39 = __loadI328U((($l18 + 1608) & 0xFFFFFFFF));
$t40 = $t39;
if ($t40) { break 1; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t41 = ($l15 === 0);
if ($t41) { break 6; }
} while (false);
do {
$t42 = __loadI328U((($l18 + 1656) & 0xFFFFFFFF));
$t43 = $t42;
if ($t43) { break 1; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t44 = ($l15 === 0);
if ($t44) { break 7; }
} while (false);
$l3 = 0.0;
do {
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
if (($addr = $l5 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 === 14);
if ($t46) { break 1; }
if (($addr = $l18 + 2856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t47;
} while (false);
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t49;
$t50 = !(($l8 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN));
if ($t50) { break 7; }
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t52 + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t53;
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t54;
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t55;
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t56;
$l22 = (($l9 + $l19) + $l20) + $l21;
$t57 = F1113::run($l18, ($l10 + $t51) - $l22, $l7, $l9, $l19, $l20, $l21);
$l9 = $t57;
F948::run(($l4 + 88) & 0xFFFFFFFF, $l3);
do {
do {
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l22 + $l9) - $t58;
$t59 = (((int)(($l9 >= (0.0)))) === 0);
if ($t59) { break 1; }
$t60 = ($l9 != (0.0));
if ($t60) { break 2; }
} while (false);
$l9 = 0.0;
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
F948::run(($l4 + 64) & 0xFFFFFFFF, $l9);
$l17 = $l17 + $l3;
continue 1;
}
} while (false);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t61;
do {
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = (((int)(($t62 === 0))) === 0);
if ($t63) { break 1; }
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l11);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l5);
F474::run(($l4 + 32) & 0xFFFFFFFF, $l11, $l11, 229264745);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t64;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t65;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t66);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l5);
} while (false);
$l3 = $l10 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l11 === 0);
if ($t67) { break 8; }
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l8 = $t69;
$t70 = !(($l8 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN));
if ($t70) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t71 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = (($t72 & 6) === 2);
if ($t73) { break 1; }
$t74 = __loadI328U((($l8 + 1608) & 0xFFFFFFFF));
$t75 = ($t74 === 0);
if ($t75) { break 1; }
$t76 = __loadI328U((($l8 + 1656) & 0xFFFFFFFF));
$t77 = ($t76 === 0);
if ($t77) { break 1; }
do {
do {
do {
if (($addr = $l12 + 3073) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$t80 = F602::run($t78, $t79);
$t81 = $t80 & 255;
if ($t81 === 0) { break 1; } elseif ($t81 === 1) { break 1; } elseif ($t81 === 2) { break 4; } elseif ($t81 === 3) { break 3; } elseif ($t81 === 4) { break 4; } elseif ($t81 === 5) { break 3; } elseif ($t81 === 6) { break 2; } else { break 4; }
} while (false);
$t82 = __loadI328U((($l8 + 1488) & 0xFFFFFFFF));
$t83 = $t82;
if ($t83) { break 3; }
$t84 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
F1518::run($l0, $l1, $l5, $l10 + $t84);
break 3;
} while (false);
F112::run($l0, $l5, 0.0, $l3);
break 2;
} while (false);
F112::run($l0, $l5, 0.0, $l10);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1642415027, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(114632372, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(114632372, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1.0;
do {
$t85 = ($l17 > (1.0));
if ($t85) { break 1; }
$t86 = ($l17 != $l17);
if ($t86) { break 1; }
$l3 = $l17;
$t87 = ($l17 != (1.0));
if ($t87) { break 1; }
$l3 = 1.0;
} while (false);
$l19 = $l10 * $l3;
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t88;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t89;
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t90;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t91;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t92 = (((int)(($l17 > (0.0)))) === 0);
if ($t92) { break 2; }
$l9 = __fdiv($l19, $l17);
$l25 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t93 = ($l16 === $l6);
if ($t93) { break 2; }
$t94 = ($l24 === $l6);
if ($t94) { break 6; }
do {
do {
$l8 = ($l18 + $l5) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t95;
$t96 = (((int)(($l3 > (0.0)))) === 0);
if ($t96) { break 1; }
$t97 = !(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t97) { break 9; }
$t98 = __loadF64((($l14 + $l5) & 0xFFFFFFFF));
$l7 = $t98;
$t99 = (($l9 * $l3) > $l7);
if ($t99) { break 2; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
__storeI64($l8, 0);
$l17 = $l17 - $l3;
$l19 = $l19 - $l7;
$l25 = 1;
continue 2;
} while (false);
break;
}
$t100 = $l25 & 1;
if ($t100) { continue 1; }
break;
}
} while (false);
$l6 = 0;
do {
do {
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t101 === 0);
if ($t102) { break 1; }
$l26 = $l11;
break 2;
} while (false);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l11);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l13);
F474::run(($l4 + 32) & 0xFFFFFFFF, $l11, $l11, 229264745);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t103;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t104;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t105);
__storeI64($l2 + 40, $l26);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l13);
} while (false);
$l27 = ($l13 + 84) & 0xFFFFFFFF;
$l28 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l27 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l8;
do {
do {
$t106 = ($l11 === $l6);
if ($t106) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t108;
$t109 = (($l25 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN));
if ($t109) { break 2; }
F48::run(114632372, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t111 = ($t110 === 0);
if ($t111) { break 1; }
F85::run($l14);
} while (false);
do {
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = ($t112 === 0);
if ($t113) { break 1; }
F85::run($l18);
} while (false);
$l3 = $l10 - $l3;
$t114 = (((int)(($l3 <= (0.01)))) === 0);
if ($t114) { break 3; }
break 11;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = ($t115 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l25 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = (($t116 & 6) === 2);
if ($t117) { continue 1; }
break;
}
$t118 = ($l28 === $l24);
if ($t118) { break 5; }
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
do {
do {
$l8 = ((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t119 = __loadF64((($l18 + $l8) & 0xFFFFFFFF));
$l9 = $t119;
$t120 = (((int)(($l9 > (0.0)))) === 0);
if ($t120) { break 1; }
$l9 = __fdiv(($l19 * $l9), $l17);
break 2;
} while (false);
$l9 = 0.0;
if (($addr = $l25 + 2856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t122 = (((int)(($t121 > (0.0)))) === 0);
if ($t122) { break 1; }
if (($addr = $l5 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
$t124 = ($t123 === 14);
if ($t124) { break 1; }
$t125 = !(($l28 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t125) { break 7; }
$t126 = __loadF64((($l14 + $l8) & 0xFFFFFFFF));
$l9 = $t126;
} while (false);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t127;
do {
$t128 = (((int)(($l3 > (0.0)))) === 0);
if ($t128) { break 1; }
F112::run($l0, $l5, 0.0, $l3);
} while (false);
do {
$t129 = (((int)(($l9 > (0.0)))) === 0);
if ($t129) { break 1; }
F1518::run($l0, $l1, $l5, $l9 + $l7);
} while (false);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
$l3 = $l3 + $l9;
continue 2;
} while (false);
break;
}
do {
$t130 = ($l15 === 0);
if ($t130) { break 1; }
$l9 = __u64tof($l15);
do {
do {
$t131 = (((int)(($l26 === 0))) === 0);
if ($t131) { break 1; }
$l13 = 1298688;
break 2;
} while (false);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 !== 0);
if ($t133) { break 1; }
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l26);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l13);
F474::run(($l4 + 32) & 0xFFFFFFFF, $l26, $l26, 229264745);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t134;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t135;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t136);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l13);
} while (false);
$l9 = __fdiv($l3, $l9);
$l14 = ($l13 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l14 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l8;
$t137 = ($l26 === $l6);
if ($t137) { break 10; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t139;
$t140 = !(($l18 ^ \PHP_INT_MIN) < ($t138 ^ \PHP_INT_MIN));
if ($t140) { break 8; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t141 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = (($t142 & 6) === 2);
if ($t143) { continue 1; }
break;
}
do {
$t144 = __loadI328U((($l18 + 1608) & 0xFFFFFFFF));
$l3 = ($t144) ? $l3 : ($l9 + $l3);
$t145 = (((int)(($l3 > (0.0)))) === 0);
if ($t145) { break 1; }
F112::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l3);
} while (false);
$t146 = __loadI328U((($l18 + 1656) & 0xFFFFFFFF));
$l3 = ($t146) ? $l3 : ($l9 + $l3);
continue 1;
}
} while (false);
$l9 = __u64tof($l16);
if (($addr = $l12 + 3070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t147 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t147;
do {
do {
$t148 = (((int)(($l26 === 0))) === 0);
if ($t148) { break 1; }
$l13 = 1298688;
break 2;
} while (false);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 !== 0);
if ($t150) { break 1; }
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, $l26);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l13);
F474::run(($l4 + 32) & 0xFFFFFFFF, $l26, $l26, 229264745);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t151;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t152;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t153);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l13);
} while (false);
$l14 = ($l13 + 84) & 0xFFFFFFFF;
$l17 = $l3 * (0.5);
$l20 = $l9 + (-1.0);
$l10 = __fdiv($l3, $l9);
$l19 = __fdiv($l3, ($l9 + (1.0)));
$l6 = 0;
$l2 = (int)((($l5 & 255) === 3));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l14 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l8;
$t154 = ($l26 === $l6);
if ($t154) { break 9; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t156;
$t157 = !(($l18 ^ \PHP_INT_MIN) < ($t155 ^ \PHP_INT_MIN));
if ($t157) { break 8; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t159 = __loadI328U((((($t158 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t160 = (($t159 & 6) === 2);
if ($t160) { continue 1; }
break;
}
$l7 = __u64tof($l24);
$l9 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l12 + 3072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$t162 = $t161;
if ($t162 === 0) { break 1; } elseif ($t162 === 1) { break 1; } elseif ($t162 === 2) { break 1; } elseif ($t162 === 3) { break 2; } elseif ($t162 === 4) { break 8; } elseif ($t162 === 5) { break 7; } elseif ($t162 === 6) { break 8; } elseif ($t162 === 7) { break 8; } elseif ($t162 === 8) { break 3; } elseif ($t162 === 9) { break 4; } elseif ($t162 === 10) { break 5; } elseif ($t162 === 11) { break 6; } else { break 1; }
} while (false);
$l9 = $l3;
$t163 = $l2;
if ($t163) { break 6; }
break 7;
} while (false);
$l9 = $l3;
$t164 = ($l2 === 0);
if ($t164) { break 5; }
break 6;
} while (false);
$l9 = $l17;
break 4;
} while (false);
$t165 = !((1 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t165) { break 4; }
$l9 = __fdiv(($l3 * $l7), $l20);
break 3;
} while (false);
$l9 = $l10 * ($l7 + (0.5));
break 2;
} while (false);
$l9 = $l19 * ($l7 + (1.0));
} while (false);
$t166 = (((int)(($l9 > (0.0)))) === 0);
if ($t166) { break 1; }
F112::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l9);
} while (false);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
continue 1;
}
} while (false);
F48::run(114632372, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(114632372, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
