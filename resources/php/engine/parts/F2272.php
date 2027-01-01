<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2272 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l10 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
$t1 = ($l11 === 0);
if ($t1) { break 1; }
$l12 = 0;
if (($addr = $l1 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t2;
if (($addr = $l1 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t3;
do {
if (($addr = $l1 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l11);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l14);
F749::run(($l10 + 88) & 0xFFFFFFFF, $l11, $l11, 1494678983);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t6;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2872, $t8);
__storeI64($l1 + 2864, $l11);
__storeI32($l1 + 2860, 0);
__storeI32($l1 + 2856, $l14);
} while (false);
__storeI64($l10 + 368, 0);
$l15 = 0;
__storeI32($l10 + 376, 0);
do {
do {
if (($addr = $l14 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t9;
$t10 = (($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$l17 = 0;
$l18 = 0;
break 2;
} while (false);
$l19 = ($l13 & 0xFFFFFFFF);
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t11;
do {
if (($addr = $l14 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l16);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l20);
F959::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t14;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t15;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 2568, $t16);
__storeI64($l14 + 2560, $l16);
__storeI32($l14 + 2556, 0);
__storeI32($l14 + 2552, $l20);
} while (false);
$l20 = ($l20 + ((($l19 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t17 = __loadI32((($l20 + 252) & 0xFFFFFFFF));
$l15 = $t17;
$l19 = ($l20 + 248) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t18;
__storeI64($l19, 0);
$l19 = ($l20 + 256) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t19;
__storeI64($l19, 0);
$l20 = ($l20 + 264) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
__storeI64($l20, 0);
} while (false);
__storeI64($l10 + 400, $l17);
__storeI64($l10 + 392, $l12);
__storeI32($l10 + 388, $l15);
__storeI32($l10 + 384, $l18);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t21;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t22;
__storeI64($l10 + 680, 0);
__storeI64($l10 + 688, 0);
__storeI64($l10 + 696, 0);
$l20 = 4294967295;
do {
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t23;
$t24 = !(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI32((((($t25 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l20 = $t26;
} while (false);
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t27;
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l20;
$t29 = ($l6 === 4294967295);
if ($t29) { break 2; }
do {
$l11 = $l6;
$t30 = !(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t32 = __loadI328U((((($t31 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t33 = ($t32 !== 1);
if ($t33) { break 1; }
$l26 = 0;
do {
$t34 = !(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
$t35 = __loadI6432U((($l22 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t35;
} while (false);
$t36 = !(($l26 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
$t37 = __loadI328U((((($l24 + (__mul32((($l26 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t38 = ($t37 !== 13);
if ($t38) { break 1; }
F133::run(($l10 + 680) & 0xFFFFFFFF, $l6);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t39;
} while (false);
$l20 = 4294967295;
$t40 = !(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t40) { continue 1; }
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t42 = __loadI32((((($t41 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l20 = $t42;
continue 1;
}
} while (false);
$l20 = (int)(($l21 === 0));
$l6 = 0;
$l11 = 0;
do {
if (($addr = $l10 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t43;
$t44 = ($l27 === 0);
if ($t44) { break 1; }
F282::run(($l10 + 72) & 0xFFFFFFFF, 32, $l27, 1051462785);
if (($addr = $l10 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t45;
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t46;
} while (false);
$l28 = ($l20) ? 1298688 : $l22;
__storeI64($l10 + 672, $l11);
__storeI64($l10 + 664, 0);
__storeI32($l10 + 660, 0);
__storeI32($l10 + 656, $l6);
__storeI64($l10 + 632, 0);
__storeI64($l10 + 640, 0);
__storeI64($l10 + 648, 0);
$l29 = ((($l10 + 88) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t47 = ($l27 === $l11);
if ($t47) { break 1; }
if (($addr = $l10 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = (($l11 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN));
if ($t49) { break 2; }
F48::run(525731392, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l10 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 === 0);
if ($t51) { break 1; }
$t52 = __loadI6432U($l10 + 680);
F85::run($t52);
} while (false);
if (($addr = $l10 + 636) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 368, $t53);
if (($addr = $l10 + 644) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 376, $t54);
if (($addr = $l10 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t55;
if (($addr = $l10 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t56;
if (($addr = $l10 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t57;
if (($addr = $l10 + 660) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t58;
if (($addr = $l10 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t59;
if (($addr = $l10 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t60;
if (($addr = $l10 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 480, $t61);
if (($addr = $l10 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 472, $t62);
__storeI32($l10 + 376, 0);
__storeI64($l10 + 368, 0);
$t63 = !(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t63) { break 4; }
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t64;
do {
if (($addr = $l14 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l16);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l20);
F959::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t67;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t68;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 2568, $t69);
__storeI64($l14 + 2560, $l16);
__storeI32($l14 + 2556, 0);
__storeI32($l14 + 2552, $l20);
} while (false);
$l19 = ($l20 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$l20 = ($l19 + 248) & 0xFFFFFFFF;
do {
$t70 = __loadI64((($l19 + 264) & 0xFFFFFFFF));
$t71 = ($t70 === 0);
if ($t71) { break 1; }
$t72 = __loadI6432U($l20);
F85::run($t72);
} while (false);
if (($addr = $l10 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t73);
if (($addr = $l10 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t74);
if (($addr = $l10 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t75);
break 5;
} while (false);
$l23 = 0;
do {
if (($addr = $l10 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = ($l11 & 0xFFFFFFFF);
$t77 = __loadI32((($t76 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t77;
$l26 = $l33;
$t78 = !(($l26 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t78) { break 1; }
$t79 = __loadI6432U((($l22 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t79;
} while (false);
$l34 = 0;
do {
$t80 = !(($l23 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t80) { break 1; }
$t81 = __loadI328U((((($l24 + (__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3041) & 0xFFFFFFFF));
$l34 = (int)(($t81 === 2));
} while (false);
__storeI64($l10 + 624, 0);
__storeI64($l10 + 616, 0);
__storeI64($l10 + 608, 0);
$l6 = 4294967295;
do {
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t82;
$t83 = !(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t83) { break 1; }
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t85 = __loadI32((((($t84 + ((($l33 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t85;
} while (false);
$l35 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l36 = (\is_int($v64 = $l27 - $l11) ? $v64 : __sub64($l27, $l11));
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t86;
$l11 = 0;
if (($addr = $l10 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t87;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l20 = $l6;
$t88 = ($l20 === 4294967295);
if ($t88) { break 1; }
$l26 = $l20;
$t89 = !(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t89) { break 4; }
do {
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t91 = __loadI328U((((($t90 + ((($l20 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t92 = ($t91 + 4294967295) & 0xFFFFFFFF;
if ($t92 === 0) { break 1; } elseif ($t92 === 1) { break 3; } else { break 5; }
} while (false);
$l23 = 0;
do {
$t93 = !(($l26 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t93) { break 1; }
$t94 = __loadI6432U((($l22 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t94;
} while (false);
do {
do {
$t95 = (($l23 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t95) { break 1; }
$l31 = 3;
$l6 = 0;
break 2;
} while (false);
$l6 = ($l37 + (__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t96 = __loadI328U((($l6 + 3058) & 0xFFFFFFFF));
$l31 = $t96;
$t97 = __loadI328U((($l6 + 3035) & 0xFFFFFFFF));
$l6 = $t97;
} while (false);
do {
do {
do {
do {
do {
$t98 = F483::run($l2, $l20, 1248504);
$t99 = $t98 & 1;
if ($t99) { break 1; }
$t100 = F483::run($l2, $l20, 1247976);
$t101 = (($t100 & 1) === 0);
if ($t101) { break 2; }
$t102 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) >= 4);
if ($t102) { break 2; }
break 3;
} while (false);
$t103 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 4);
if ($t103) { break 2; }
} while (false);
$t104 = 0;
if ($t104) { break 1; }
$l6 = $l6 & 255;
$t105 = ($l6 !== 14);
if ($t105) { break 2; }
} while (false);
if (($addr = $l10 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t106;
$t107 = (($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t107) { break 2; }
$l39 = $l38;
break 5;
} while (false);
$t108 = ($l6 === 20);
if ($t108) { break 5; }
F133::run(($l10 + 632) & 0xFFFFFFFF, $l20);
break 5;
} while (false);
$l23 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l19 = ($l11 & 0xFFFFFFFF);
$l6 = ($l18 + (($l19 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t109 = ($l23 !== $l11);
if ($t109) { break 1; }
$l19 = ($l23 & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l6) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t111 = $t110;
if ($t111) { break 2; }
$l23 = $l11;
} while (false);
__storeI32($l10 + 524, 65537);
__storeI32($l10 + 508, $l19);
__storeI3216($l10 + 528, 259);
__storeI32($l10 + 512, $l32);
__storeI6432($l10 + 520, (\is_int($v64 = $l39 - $l38) ? $v64 : __sub64($l39, $l38)));
$l6 = ($l38 & 0xFFFFFFFF);
__storeI32($l10 + 516, $l6);
if (($addr = $l10 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t113 = __loadI32((($t112 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l10 + 504, $t113);
F1903::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 504) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$t114 = ($l11 === 0);
if ($t114) { break 3; }
break 6;
} while (false);
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
F45::run(525731392, 270);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l10 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t115;
$t116 = !(($l38 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t116) { break 1; }
$l6 = ($l11 & 0xFFFFFFFF);
$l20 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l26 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l11 = (\is_int($v64 = $l26 - $l11) ? $v64 : __sub64($l26, $l11));
$l6 = ($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t117 = ($l11 !== 0);
if ($t117) { break 1; }
$l20 = ($l26 & 0xFFFFFFFF);
break 3;
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l20 = ($l20 + 1) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l19 = $t118;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$t119 = $l19;
if ($t119) { continue 1; }
break;
}
} while (false);
__storeI32($l10 + 464, 65537);
__storeI32($l10 + 448, $l20);
__storeI3216($l10 + 468, 259);
__storeI32($l10 + 452, $l32);
__storeI6432($l10 + 460, (\is_int($v64 = $l23 - $l38) ? $v64 : __sub64($l23, $l38)));
$l6 = ($l38 & 0xFFFFFFFF);
__storeI32($l10 + 456, $l6);
if (($addr = $l10 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t121 = __loadI32((($t120 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l10 + 444, $t121);
F1903::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 444) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
$l23 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l11 & 0xFFFFFFFF);
$l20 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l12 === $l11);
if ($t122) { break 2; }
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l6) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l19 = $t123;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$t124 = ($l19 === 0);
if ($t124) { continue 1; }
break;
}
do {
$t125 = ($l17 !== 0);
if ($t125) { break 1; }
__storeI64($l10 + 424, 0);
__storeI64($l10 + 416, $l23);
$l15 = 0;
__storeI32($l10 + 412, 0);
__storeI32($l10 + 408, $l18);
F1328::run(($l10 + 408) & 0xFFFFFFFF, $l23, $l23, 1051462785);
if (($addr = $l10 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t126;
if (($addr = $l10 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t127;
if (($addr = $l10 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t128;
} while (false);
__storeI3216((($l18 + (($l20 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($l19 + 4294967295) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
__storeI64($l10 + 400, $l17);
__storeI32($l10 + 384, $l18);
__storeI64($l10 + 392, $l23);
__storeI32($l10 + 388, $l15);
if (($addr = $l10 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 424, $t129);
if (($addr = $l10 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 416, $t130);
if (($addr = $l10 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 408, $t131);
__storeI328($l10 + 436, $l34);
__storeI32($l10 + 432, $l33);
F1818::run(($l10 + 656) & 0xFFFFFFFF, ($l10 + 408) & 0xFFFFFFFF);
$l12 = $l23;
$l11 = $l35;
continue 5;
} while (false);
F471::run(($l10 + 48) & 0xFFFFFFFF, $l2, $l20);
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t132;
__storeI64($l10 + 552, $l23);
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 544, $t133);
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 536, $t134);
$t135 = F1491::run(($l10 + 536) & 0xFFFFFFFF);
$l6 = $t135;
do {
$t136 = ($l23 < 1);
if ($t136) { break 1; }
F64::run(($l10 + 536) & 0xFFFFFFFF);
} while (false);
$t137 = $l6 & 1;
if ($t137) { break 2; }
F133::run(($l10 + 632) & 0xFFFFFFFF, $l20);
break 2;
} while (false);
$l23 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l6 = ($l18 + (((($l11 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t138 = ($l23 === $l11);
if ($t138) { break 1; }
if (($addr = $l6) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t140 = $t139;
if ($t140) { break 2; }
$l23 = $l11;
} while (false);
$t141 = F2020::run($l2, $l20, 1248552);
$l40 = $t141;
F666::run(($l10 + 88) & 0xFFFFFFFF, $l2, $l20, 1248144);
do {
do {
if (($addr = $l10 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = $t142;
if ($t143) { break 1; }
$l41 = 1;
break 2;
} while (false);
if (($addr = $l29 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 600, $t144);
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 592, $t145);
if (($addr = $l29) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 584, $t146);
F65::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 584) & 0xFFFFFFFF);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t147;
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t148;
if (($addr = $l10 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t149;
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t150;
do {
if (($addr = $l10 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F64::run(($l10 + 584) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 568, $l38);
__storeI32($l10 + 564, $l6);
__storeI32($l10 + 560, $l19);
__storeI64($l10 + 576, $l11);
F671::run(($l10 + 8) & 0xFFFFFFFF, ($l10 + 560) & 0xFFFFFFFF);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t153;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t154;
do {
$t155 = ($l11 < 1);
if ($t155) { break 1; }
F64::run(($l10 + 560) & 0xFFFFFFFF);
} while (false);
$l41 = 1;
$t156 = ($l42 !== 1);
if ($t156) { break 1; }
$l41 = $l36;
do {
do {
$t157 = ($l38 === 0);
if ($t157) { break 1; }
$l42 = 65534;
$l41 = $l38;
$t158 = ((65534 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t158) { break 2; }
} while (false);
$l42 = $l41;
$t159 = (($l41 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t159) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l23 + $l40) ? $v64 : __add64($l23, $l40));
$t160 = (($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t160) { break 4; }
do {
$t161 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t161) { break 1; }
F1006::run(($l10 + 384) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l12) ? $v64 : __sub64($l11, $l12)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l10 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t162;
$t163 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t163) { break 2; }
$t164 = F74::run(($l10 + 384) & 0xFFFFFFFF, 2, 1051462785);
__storeI3216($t164, 0);
continue 1;
}
} while (false);
if (($addr = $l10 + 388) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t165;
if (($addr = $l10 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t166;
if (($addr = $l10 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t167;
} while (false);
$l38 = ((($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l11;
$l41 = ((($l42 ^ \PHP_INT_MIN) < (65534 ^ \PHP_INT_MIN))) ? $l42 : 65534;
$l43 = ($l41 & 0xFFFFFFFF);
$l30 = $l43 & 65535;
$l11 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l11 & 0xFFFFFFFF);
$l19 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t168 = ($l38 === $l11);
if ($t168) { break 2; }
$t169 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t169) { break 8; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l19 = ($l19 + 1) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l44 = $t170;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$t171 = ($l44 >= $l30);
if ($t171) { continue 1; }
break;
}
do {
$t172 = ($l17 !== 0);
if ($t172) { break 1; }
__storeI64($l10 + 424, 0);
__storeI64($l10 + 416, $l12);
$l15 = 0;
__storeI32($l10 + 412, 0);
__storeI32($l10 + 408, $l18);
F1328::run(($l10 + 408) & 0xFFFFFFFF, $l12, $l12, 1051462785);
if (($addr = $l10 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t173;
if (($addr = $l10 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t174;
if (($addr = $l10 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t175;
} while (false);
__storeI3216((($l18 + (($l19 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l43);
continue 2;
} while (false);
break;
}
__storeI64($l10 + 400, $l17);
__storeI64($l10 + 392, $l12);
__storeI32($l10 + 384, $l18);
__storeI32($l10 + 388, $l15);
} while (false);
__storeI6416($l10 + 494, $l41);
__storeI32($l10 + 472, $l20);
__storeI328($l10 + 497, 0);
__storeI328($l10 + 496, $l31);
__storeI32($l10 + 480, $l32);
__storeI64($l10 + 484, 0);
__storeI6432($l10 + 476, $l23);
__storeI6416($l10 + 492, $l40);
F1903::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 472) & 0xFFFFFFFF);
do {
$l11 = (\is_int($v64 = $l23 + $l40) ? $v64 : __add64($l23, $l40));
$t176 = !(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t176) { break 1; }
F45::run(525731392, 406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l38 = $l39;
break 5;
} while (false);
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
F45::run(525731392, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(525731392, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 4294967295;
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t177;
$t178 = !(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t178) { continue 1; }
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t180 = __loadI32((((($t179 + ((($l20 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l6 = $t180;
continue 1;
}
break;
}
} while (false);
do {
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t182 = ($t181 === 0);
if ($t182) { break 1; }
$t183 = __loadI6432U($l8);
F85::run($t183);
} while (false);
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t185 = ($t184 === 0);
if ($t185) { break 1; }
$t186 = __loadI6432U($l7);
F85::run($t186);
} while (false);
F622::run($l5);
F622::run($l4);
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t188 = ($t187 === 0);
if ($t188) { break 1; }
$t189 = __loadI6432U($l3);
F85::run($t189);
} while (false);
F337::run($l2);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
$t190 = ($l17 === 0);
if ($t190) { break 1; }
F85::run($l18);
} while (false);
do {
do {
do {
do {
do {
do {
$t191 = !(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t191) { break 1; }
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t192;
$l44 = ($l13 & 0xFFFFFFFF);
$l19 = ($l20 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t193 = __loadI328U((($l19 + 576) & 0xFFFFFFFF));
$l18 = $t193;
$t194 = __loadI64((($l19 + 136) & 0xFFFFFFFF));
$l38 = $t194;
do {
do {
$t195 = ($l11 === 0);
if ($t195) { break 1; }
$t196 = (($l18 & 1) === 0);
if ($t196) { break 1; }
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F522::run(($l10 + 408) & 0xFFFFFFFF, $l6, $l11, (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1)), $l38, $l28, $l21, $t197, $t198, 1);
$l18 = 1;
break 2;
} while (false);
__storeI64($l10 + 424, 0);
__storeI64($l10 + 416, 0);
__storeI64($l10 + 408, 0);
} while (false);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t199;
do {
do {
if (($addr = $l14 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t200;
$t201 = ($l26 === 0);
if ($t201) { break 1; }
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t202;
break 2;
} while (false);
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l16);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l20);
F959::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t203;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t204;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t205;
__storeI64($l14 + 2568, $l26);
__storeI64($l14 + 2560, $l41);
__storeI32($l14 + 2556, 0);
__storeI32($l14 + 2552, $l19);
$l20 = $l19;
} while (false);
$l29 = (($l44 * 584) & 0xFFFFFFFF);
__storeI328((((($l20 + $l29) & 0xFFFFFFFF) + 578) & 0xFFFFFFFF), (int)(($l40 !== 0)));
$l29 = ($l19 + $l29) & 0xFFFFFFFF;
$l20 = ($l29 + 344) & 0xFFFFFFFF;
do {
$t206 = __loadI64((($l29 + 360) & 0xFFFFFFFF));
$t207 = ($t206 === 0);
if ($t207) { break 1; }
$t208 = __loadI6432U($l20);
F85::run($t208);
} while (false);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t209);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t210);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t211);
$t212 = (($l9 ^ 4294967295) & ((int)(((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))))) & $l18;
if ($t212) { break 2; }
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = (((int)(($t213 === 0))) === 0);
if ($t214) { break 4; }
do {
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t216 = ($t215 === 0);
if ($t216) { break 1; }
$t217 = __loadI6432U($l8);
F85::run($t217);
} while (false);
if (($addr = $l14 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t218;
$t219 = (($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t219) { break 3; }
F48::run(416171890, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l10 + 424, 0);
__storeI64($l10 + 416, 0);
__storeI64($l10 + 408, 0);
do {
$t220 = ($l23 === 0);
if ($t220) { break 1; }
F85::run($l30);
} while (false);
F1155::run($l6, $l11, $l12);
do {
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t222 = ($t221 === 0);
if ($t222) { break 1; }
$t223 = __loadI6432U($l8);
F85::run($t223);
} while (false);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t225 = ($t224 === 0);
if ($t225) { break 5; }
$t226 = __loadI6432U($l7);
F85::run($t226);
break 5;
} while (false);
do {
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t228 = ($t227 === 0);
if ($t228) { break 1; }
$t229 = __loadI6432U($l8);
F85::run($t229);
} while (false);
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F522::run(($l10 + 504) & 0xFFFFFFFF, $l6, $l11, (\is_int($v64 = $l11 + -2) ? $v64 : __add64($l11, -2)), $l38, $l28, $l21, $t230, $t231, 0);
if (($addr = $l14 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t232;
$t233 = !(($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t233) { break 6; }
do {
if (($addr = $l14 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t234;
$t235 = ($l26 !== 0);
if ($t235) { break 1; }
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l38);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l19);
F959::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t236;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t237;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t238;
__storeI64($l14 + 2568, $l26);
__storeI64($l14 + 2560, $l38);
__storeI32($l14 + 2556, 0);
__storeI32($l14 + 2552, $l19);
} while (false);
$l18 = ($l19 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328((($l18 + 579) & 0xFFFFFFFF), 1);
$l20 = ($l18 + 368) & 0xFFFFFFFF;
do {
$t239 = __loadI64((($l18 + 384) & 0xFFFFFFFF));
$t240 = ($t239 === 0);
if ($t240) { break 1; }
$t241 = __loadI6432U($l20);
F85::run($t241);
} while (false);
if (($addr = $l10 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t242;
if (($addr = $l10 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t243;
if (($addr = $l10 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t244);
__storeI64($l20 + 8, $l41);
__storeI64($l20, $l40);
break 3;
} while (false);
do {
$t245 = ($l26 !== 0);
if ($t245) { break 1; }
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l38);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l19);
F959::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t246;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t247;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t248;
__storeI64($l14 + 2568, $l26);
__storeI64($l14 + 2560, $l38);
__storeI32($l14 + 2556, 0);
__storeI32($l14 + 2552, $l19);
} while (false);
$l18 = ($l19 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328((($l18 + 579) & 0xFFFFFFFF), 0);
$l20 = ($l18 + 368) & 0xFFFFFFFF;
do {
$t249 = __loadI64((($l18 + 384) & 0xFFFFFFFF));
$t250 = ($t249 === 0);
if ($t250) { break 1; }
$t251 = __loadI6432U($l20);
F85::run($t251);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
break 2;
} while (false);
if (($addr = $l14 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t252;
$t253 = !(($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t253) { break 5; }
do {
$t254 = ($l26 !== 0);
if ($t254) { break 1; }
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l38);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l19);
F959::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t255;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t256;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t257;
__storeI64($l14 + 2568, $l26);
__storeI64($l14 + 2560, $l38);
__storeI32($l14 + 2556, 0);
__storeI32($l14 + 2552, $l19);
} while (false);
$l18 = ($l19 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328((($l18 + 579) & 0xFFFFFFFF), 1);
$l20 = ($l18 + 368) & 0xFFFFFFFF;
do {
$t258 = __loadI64((($l18 + 384) & 0xFFFFFFFF));
$t259 = ($t258 === 0);
if ($t259) { break 1; }
$t260 = __loadI6432U($l20);
F85::run($t260);
} while (false);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t261);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t262);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t263);
} while (false);
$t264 = !(($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t264) { break 5; }
do {
$t265 = ($l26 !== 0);
if ($t265) { break 1; }
__storeI64($l10 + 104, 0);
__storeI64($l10 + 96, $l38);
__storeI32($l10 + 92, 0);
__storeI32($l10 + 88, $l19);
F959::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t266;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t267;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 2568, $t268);
__storeI64($l14 + 2560, $l26);
__storeI32($l14 + 2556, 0);
__storeI32($l14 + 2552, $l19);
} while (false);
$l44 = (($l44 * 584) & 0xFFFFFFFF);
$l20 = ($l19 + $l44) & 0xFFFFFFFF;
$l19 = ($l20 + 80) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l20 + 88) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = ($l20 + 96) & 0xFFFFFFFF;
if (($addr = $l29) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1155::run($t269, $t270, $t271);
__storeI64($l29, $l12);
__storeI64($l18, $l11);
__storeI32((($l20 + 84) & 0xFFFFFFFF), $l31);
__storeI32($l19, $l6);
do {
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t272 + $l44) & 0xFFFFFFFF;
$l20 = ($l6 + 240) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = ($t273 === 0);
if ($t274) { break 1; }
$t275 = __loadI6432U((($l6 + 224) & 0xFFFFFFFF));
F85::run($t275);
} while (false);
__storeI32((($l6 + 224) & 0xFFFFFFFF), $l30);
if (($addr = $l10 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l6 + 228) & 0xFFFFFFFF), $t276);
if (($addr = $l10 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32((($l6 + 236) & 0xFFFFFFFF), $t277);
__storeI64($l20, $l23);
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t278 = \ord($__bloodpdfEngineM[$addr]);
$t279 = ($t278 !== 1);
if ($t279) { break 1; }
F953::run($l6);
} while (false);
__storeI328($l6, 0);
__storeI64((($l6 + 480) & 0xFFFFFFFF), 0);
__storeI64((($l6 + 488) & 0xFFFFFFFF), 0);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 88) & 0xFFFFFFFF, $l2, 280);
$l6 = ($l14 + 976) & 0xFFFFFFFF;
F337::run($l6);
__copy($__bloodpdfEngineM, $l6, ($l10 + 88) & 0xFFFFFFFF, 280);
$l6 = ($l14 + 2528) & 0xFFFFFFFF;
do {
if (($addr = $l14 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t281 = ($t280 === 0);
if ($t281) { break 1; }
$t282 = __loadI6432U($l6);
F85::run($t282);
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t283);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t284);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t285);
$l6 = ($l14 + 1256) & 0xFFFFFFFF;
F622::run($l6);
__copy($__bloodpdfEngineM, $l6, $l4, 128);
$l6 = ($l14 + 1384) & 0xFFFFFFFF;
F622::run($l6);
__copy($__bloodpdfEngineM, $l6, $l5, 128);
if (($addr = $l10 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t286);
if (($addr = $l10 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t287);
if (($addr = $l10 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t288);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 704) & 0xFFFFFFFF;
return;
} while (false);
F48::run(416171890, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(416171890, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(416171890, 185);
throw new \RuntimeException('wasm trap: unreachable');
}
}
