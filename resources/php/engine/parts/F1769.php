<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1769 {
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
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, $l2 + $t2);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0, $l1 + $t3);
do {
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$t5 = ($l7 === 4294967295);
if ($t5) { break 1; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$l9 = $l7;
$t7 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
$l11 = (($l7 * 696) & 0xFFFFFFFF);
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
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = (((int)(($t15 === 0))) === 0);
if ($t16) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l8);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t17;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t19);
__storeI64($l4 + 8, $l8);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l10);
} while (false);
$l12 = ($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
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
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = (((int)(($t26 === 0))) === 0);
if ($t27) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l8);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t28;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t30);
__storeI64($l4 + 8, $l8);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l10);
} while (false);
$l10 = ($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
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
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t32;
break 2;
} while (false);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t33;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t34;
$t35 = __loadI328U((($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t36 = ($t35 === 0);
if ($t36) { break 1; }
do {
do {
do {
$t37 = !(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
do {
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t40;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t41;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t42;
__storeI64($l4 + 16, $l8);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l12);
$t43 = __loadI328U((($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = (int)(($t43 === 0));
$l18 = (int)(($l8 === 0));
} while (false);
$l10 = ($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l10, 0);
$t44 = $l11;
if ($t44) { break 4; }
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t45;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t46;
if (($addr = $l10 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t47;
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
F775::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t51;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t52;
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t53;
} while (false);
$l10 = $l11;
break 3;
} while (false);
F48::run(75542730, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 1298688;
$l21 = 0;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l8 === 0);
if ($t54) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10, $l1 + $t55);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF, 80);
$t56 = !(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t56) { break 4; }
do {
$t57 = ($l18 === 0);
if ($t57) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l17);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l12);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t58;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t59;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t60);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l12);
} while (false);
do {
$l10 = ($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
F766::run($l10);
} while (false);
__storeI64($l10 + 24, $l19);
__storeI64($l10 + 16, $l21);
__storeI32($l10 + 12, $l20);
__storeI32($l10 + 8, $l11);
__storeI328($l10, 1);
__copy($__bloodpdfEngineM, ($l10 + 32) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 80);
} while (false);
$t63 = !(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t63) { break 4; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t64;
$l10 = (($l7 * 696) & 0xFFFFFFFF);
$t65 = __loadI64((((($l18 + $l10) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF));
$l8 = $t65;
$l20 = 0;
do {
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t68;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t69;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t70;
__storeI64($l4 + 16, $l19);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l18);
$t71 = __loadI64((((($l18 + $l10) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF));
$l9 = $t71;
$l20 = (int)(($l19 === 0));
} while (false);
$t72 = (($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t72) { break 5; }
$l11 = ($l18 + $l10) & 0xFFFFFFFF;
do {
do {
$t73 = (((int)(($l9 === 0))) === 0);
if ($t73) { break 1; }
$l10 = 1298688;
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
F778::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t77;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t78;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10, $l1 + $t81);
$l12 = ($l10 + 8) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12, $l2 + $t82);
$l12 = ($l10 + 32) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12, $l1 + $t83);
$l12 = ($l10 + 40) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12, $l2 + $t84);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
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
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t87;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t88;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t89);
__storeI64($l4 + 8, $l9);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l18);
$t90 = __loadI64((((($l18 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF));
$l9 = $t90;
} while (false);
$t91 = (($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t91) { break 6; }
do {
do {
$t92 = (((int)(($l9 === 0))) === 0);
if ($t92) { break 1; }
$l10 = 1298688;
break 2;
} while (false);
$l12 = ($l18 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t93 = __loadI32((($l12 + 456) & 0xFFFFFFFF));
$l10 = $t93;
$t94 = __loadI64((($l12 + 472) & 0xFFFFFFFF));
$t95 = ($t94 !== 0);
if ($t95) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l9);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F775::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t96;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t97;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10, $l1 + $t100);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t101;
$l12 = (($l7 * 696) & 0xFFFFFFFF);
$t102 = __loadI64((((($l10 + $l12) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF));
$l8 = $t102;
do {
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 === 0);
if ($t104) { break 1; }
$l9 = $l8;
break 2;
} while (false);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t105;
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l9);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F148::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t106;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t107;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t108);
__storeI64($l4 + 8, $l9);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l10);
$t109 = __loadI64((((($l10 + $l12) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF));
$l9 = $t109;
} while (false);
$t110 = (($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t110) { break 7; }
do {
do {
$t111 = (((int)(($l9 === 0))) === 0);
if ($t111) { break 1; }
$l10 = 1298688;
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
F1770::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t115;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t116;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l12 + 496) & 0xFFFFFFFF), $t117);
__storeI64((($l12 + 488) & 0xFFFFFFFF), $l9);
__storeI32((($l12 + 484) & 0xFFFFFFFF), 0);
__storeI32((($l12 + 480) & 0xFFFFFFFF), $l10);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t118 = ($l8 === 0);
if ($t118) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10, $l1 + $t119);
$l12 = ($l10 + 16) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12, $l2 + $t120);
$l12 = ($l10 + 8) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12, $l2 + $t121);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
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
F627::run($l3, $l9, $l1, $l2);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
do {
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t125;
$t126 = (((int)(($l8 === 0))) === 0);
if ($t126) { break 1; }
$l10 = 1298688;
break 2;
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t127;
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 !== 0);
if ($t129) { break 1; }
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, $l8);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, $l10);
F474::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t130;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t131;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
F1769::run($l10, $l1, $l2, $l3, $l4, $l12);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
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
