<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2121 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1120) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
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
$t0 = (($l4 & 6) !== 2);
if ($t0) { break 1; }
$l10 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
$t3 = !(($l11 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32((($t4 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t5;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = !(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = (($t10) ? ($t8 + $t9) : (0.0)) + $t11;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI328U((((($t14 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l6 = $t15;
if (($addr = $l2 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t17;
$t18 = F1171::run((($l15 === 0)) ? 1298688 : $t16, $l15);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 9; }
$l10 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = __loadI32((($t22 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t23;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = !(($l10 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN));
if ($t25) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = __loadI328U((((($t26 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t28 = F1202::run($t27);
$t29 = $t28 & 1;
if ($t29) { break 9; }
F1537::run(($l9 + 776) & 0xFFFFFFFF, $l0);
if (($addr = $l0 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 768, $t30);
if (($addr = $l0 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 760, $t31);
if (($addr = $l0 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 752, $t32);
if (($addr = $l0 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 744, $t33);
if (($addr = $l0 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 736, $t34);
if (($addr = $l0 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 728, $t35);
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 720, $t36);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t37;
$l15 = 0;
$l10 = 0;
$l17 = 0;
do {
if (($addr = $l0 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t38;
$t39 = ($l18 === 0);
if ($t39) { break 1; }
F78::run(($l9 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l18, 0, 2890712165);
if (($addr = $l0 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t40;
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t41;
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t42;
} while (false);
$l19 = ($l2 + 288) & 0xFFFFFFFF;
$l5 = ($l0 + 3440) & 0xFFFFFFFF;
$l20 = ($l0 + 3080) & 0xFFFFFFFF;
$l21 = ($l0 + 1752) & 0xFFFFFFFF;
__storeI64($l9 + 712, $l17);
__storeI64($l9 + 704, 0);
__storeI32($l9 + 700, 0);
__storeI32($l9 + 696, $l10);
$l10 = 208;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l15 === 0);
if ($t43) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadI32((($t44 + $l10) & 0xFFFFFFFF));
$l11 = $t45;
$t46 = F74::run(($l9 + 696) & 0xFFFFFFFF, 4, 2890712165);
__storeI32($t46, $l11);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l10 = ($l10 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 688, $t47);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 680, $t48);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 672, $t49);
F2348::run(($l9 + 672) & 0xFFFFFFFF);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t50;
__storeI64($l9 + 664, $l17);
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t51;
__storeI64($l9 + 656, $l15);
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t52;
__storeI64($l9 + 648, $l18);
do {
$t53 = ($l17 === 0);
if ($t53) { break 1; }
do {
$t54 = ($l15 !== 0);
if ($t54) { break 1; }
__storeI64($l9 + 664, 0);
__storeI64($l9 + 656, 0);
__storeI64($l9 + 648, 0);
break 2;
} while (false);
F2349::run($l9, (($l18 & 0xFFFFFFFF)), $l15, $l15, 40, 8, 1);
__storeI32($l9 + 652, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 664, $t55);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 656, $t56);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 648, $t57);
} while (false);
__storeI64($l9 + 640, 0);
__storeI64($l9 + 632, 0);
__storeI64($l9 + 624, 0);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t59;
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
F1192::run(($l9 + 592) & 0xFFFFFFFF, $l0, $l1, ($l9 + 672) & 0xFFFFFFFF, $l14, $l12, $t58, $l22, ($t60) ? $l22 : (-1.0), $l6, $l7, 0, 0, ($l9 + 648) & 0xFFFFFFFF, ($l9 + 624) & 0xFFFFFFFF);
if (($addr = $l9 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t61, $t62, $t63);
do {
if (($addr = $l9 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$t66 = __loadI6432U($l9 + 648);
F85::run($t66);
} while (false);
if (($addr = $l9 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t67;
if (($addr = $l9 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2314::run($t68, $t69, $t70);
F1010::run($l0, ($l9 + 776) & 0xFFFFFFFF);
if (($addr = $l9 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F170::run(($l0 + 3176) & 0xFFFFFFFF, $t71);
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F170::run(($l0 + 3200) & 0xFFFFFFFF, $t72);
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F472::run(($l0 + 3152) & 0xFFFFFFFF, $t73);
if (($addr = $l9 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F467::run($l5, $t74);
if (($addr = $l9 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t75;
if (($addr = $l9 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1538::run($t76, $t77, $t78);
F1137::run(($l0 + 3464) & 0xFFFFFFFF, $l15);
$l10 = 208;
if (($addr = $l9 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t79;
if (($addr = $l9 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t80;
$l2 = $l1;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t81 = ($l17 === $l15);
if ($t81) { break 1; }
if (($addr = $l0 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t82;
$t83 = (($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t83) { break 2; }
F48::run(1445356082, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l9 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 === 0);
if ($t85) { break 1; }
F85::run($l1);
} while (false);
F458::run($l20, $l16);
F457::run($l21, ($l9 + 720) & 0xFFFFFFFF);
$l12 = $l12 + $l22;
break 11;
} while (false);
if (($addr = $l0 + 3440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t86;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t87;
do {
if (($addr = $l0 + 3456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 !== 0);
if ($t89) { break 1; }
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l18);
__storeI32($l9 + 868, 0);
__storeI32($l9 + 864, $l11);
F130::run(($l9 + 864) & 0xFFFFFFFF, $l18, $l18, 2890712165);
if (($addr = $l9 + 864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t90;
if (($addr = $l9 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t91;
if (($addr = $l9 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3456, $t92);
__storeI64($l0 + 3448, $l18);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l11);
} while (false);
__storeI32((($l11 + $l10) & 0xFFFFFFFF), $l5);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = !(($l3 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN));
if ($t94) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t96 = __loadI32((($t95 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t96;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = !(($l10 ^ \PHP_INT_MIN) < ($t97 ^ \PHP_INT_MIN));
if ($t98) { break 3; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t99 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t100 = __loadI64((($l11 + 2592) & 0xFFFFFFFF));
$l15 = $t100;
$t101 = __loadI64((($l11 + 2584) & 0xFFFFFFFF));
$t102 = (((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t101) === 0);
if ($t102) { break 1; }
if (($addr = $l0 + 3669) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
$t104 = $t103 & 1;
if ($t104) { break 1; }
$t105 = F1358::run($l0, $l1, $l3, $l10, $l8);
$l11 = $t105;
__storeI64($l9 + 232, 0);
__storeI64($l9 + 240, 0);
__storeI64($l9 + 88, 0);
__storeI64($l9 + 96, 0);
__storeI64($l9 + 104, 0);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 216, $t106);
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 224, (($t109) ? ($t107 + $t108) : (0.0)) + $t110);
if (($addr = $l0 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F145::run(($l9 + 352) & 0xFFFFFFFF, 0, ($l9 + 216) & 0xFFFFFFFF, $t111, 0, 0, 0, ($l9 + 88) & 0xFFFFFFFF);
$t112 = F147::run(($l9 + 352) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l15 = $t112;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t113;
$t114 = !(($l15 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t114) { break 5; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t115;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l17);
__storeI32($l9 + 868, 0);
__storeI32($l9 + 864, $l10);
F148::run(($l9 + 864) & 0xFFFFFFFF, $l17, $l17, 2890712165);
if (($addr = $l9 + 864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t118;
if (($addr = $l9 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t119;
if (($addr = $l9 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t120);
__storeI64($l0 + 3088, $l17);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l10);
} while (false);
__storeI32((((($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF), $l11);
F113::run(($l2 + 264) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t121 = __loadI328U((($l11 + 3115) & 0xFFFFFFFF));
$t122 = ($t121 !== 1);
if ($t122) { break 1; }
if (($addr = $l0 + 3668) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
$t124 = $t123 & 1;
if ($t124) { break 1; }
$l11 = 1;
do {
if (($addr = $l2 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t126;
$t127 = F1171::run((($l15 === 0)) ? 1298688 : $t125, $l15);
$t128 = (($t127 & 1) === 0);
if ($t128) { break 1; }
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1357::run($l0, $l1, ($l2 + 288) & 0xFFFFFFFF, $l3, $l10, $l7, $t129, $l8, ($l2 + 700) & 0xFFFFFFFF);
break 12;
} while (false);
$t130 = F1936::run($l0, $l1, $l3, $l10, $l7, $l8);
$l10 = $t130;
__storeI64($l9 + 200, 0);
__storeI64($l9 + 208, 0);
__storeI64($l9 + 64, 0);
__storeI64($l9 + 72, 0);
__storeI64($l9 + 80, 0);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 184, $t131);
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 192, (($t134) ? ($t132 + $t133) : (0.0)) + $t135);
if (($addr = $l0 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F145::run(($l9 + 248) & 0xFFFFFFFF, 0, ($l9 + 184) & 0xFFFFFFFF, $t136, 0, 0, 0, ($l9 + 64) & 0xFFFFFFFF);
$t137 = F147::run(($l9 + 248) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l15 = $t137;
F75::run(($l9 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 2890712165);
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t138;
if (($addr = $l9 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t139;
__storeI32($l11, $l10);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t140;
$t141 = !(($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t141) { break 6; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t142;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ($t143 !== 0);
if ($t144) { break 1; }
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l18);
__storeI32($l9 + 868, 0);
__storeI32($l9 + 864, $l10);
F148::run(($l9 + 864) & 0xFFFFFFFF, $l18, $l18, 2890712165);
if (($addr = $l9 + 864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t145;
if (($addr = $l9 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t146;
if (($addr = $l9 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t147);
__storeI64($l0 + 3088, $l18);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l10);
} while (false);
do {
$l0 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l10 = ($l0 + 544) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$t150 = __loadI6432U((($l0 + 528) & 0xFFFFFFFF));
F85::run($t150);
} while (false);
__storeI64($l10, $l17);
__storeI64((($l0 + 536) & 0xFFFFFFFF), 1);
__storeI32((($l0 + 532) & 0xFFFFFFFF), 0);
__storeI32((($l0 + 528) & 0xFFFFFFFF), $l11);
F113::run(($l2 + 264) & 0xFFFFFFFF, ($l9 + 248) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t151 = $l5 & 255;
if ($t151) { break 1; }
$l11 = 0;
break 11;
} while (false);
$l10 = ($l2 + 288) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t153;
$t154 = F1171::run((($l15 === 0)) ? 1298688 : $t152, $l15);
$t155 = (($t154 & 1) === 0);
if ($t155) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t157 = !(($l7 ^ \PHP_INT_MIN) < ($t156 ^ \PHP_INT_MIN));
if ($t157) { break 7; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t158 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t160 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
if (($addr = $l0 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t162 = \ord($__bloodpdfEngineM[$addr]);
$t163 = F1173::run($l1, $t159, $t160, $t161, $t162, 100.0);
$l11 = $t163;
$l2 = ($l9 + 880) & 0xFFFFFFFF;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t164);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t165);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t166);
do {
do {
if (($addr = $l9 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t167;
$t168 = ($l15 > 0);
if ($t168) { break 1; }
$t169 = ($l15 !== -5764607523034234880);
if ($t169) { break 2; }
} while (false);
F73::run($l2);
} while (false);
__storeI64($l9 + 916, 0);
__storeI32($l9 + 912, 1097352);
__storeI32($l9 + 904, 4294967295);
__storeI328($l9 + 877, $l6);
__storeI328($l9 + 876, $l5);
__storeI32($l9 + 872, $l3);
__storeI328($l9 + 864, 9);
__storeI64($l9 + 924, 0);
__storeI32($l9 + 932, 0);
F1205::run(($l9 + 112) & 0xFFFFFFFF, $l0);
F1191::run($l10, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $l11, 0.0, 0.0, 0.0, 0.0, $l8);
break 10;
} while (false);
F1172::run($l10);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t171 = !(($l7 ^ \PHP_INT_MIN) < ($t170 ^ \PHP_INT_MIN));
if ($t171) { break 7; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t173 = __loadI328U((((($t172 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l10 = $t173;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t174;
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t175;
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t176;
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t177;
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t178;
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t179;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t180;
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t181;
__fill($__bloodpdfEngineM, ($l9 + 968) & 0xFFFFFFFF, 0, 152);
F1294::run(($l9 + 968) & 0xFFFFFFFF, $l0, $l1, $l3, $l14, $l12, $l8);
__copy($__bloodpdfEngineM, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 968) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l9 + 968) & 0xFFFFFFFF, 0, 104);
F963::run($l0, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 1072) & 0xFFFFFFFF, $l5, $l6, $l13, $l14, ($l4) ? $l12 : (-1.0), $l10, $l22 + (($l11) ? ($l24 + $l23) : (0.0)), ($l2 + 312) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
break 9;
} while (false);
F48::run(1445356082, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 482);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l6) ? ($l14 + $l13) : $l14;
$l10 = ($l9 + 496) & 0xFFFFFFFF;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t182);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t183);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t184);
__storeI328($l9 + 456, 0);
$l13 = ($l6) ? (1.0) : (0.0);
do {
do {
if (($addr = $l9 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t185;
$t186 = ($l15 > 0);
if ($t186) { break 1; }
$t187 = ($l15 !== -5764607523034234880);
if ($t187) { break 2; }
} while (false);
F73::run($l10);
} while (false);
__storeI32($l9 + 576, $l3);
__storeI64($l9 + 524, 0);
__storeI32($l9 + 520, 1097352);
__storeI64($l9 + 532, 0);
__storeI32($l9 + 540, 0);
__storeI3216($l9 + 588, 256);
__storeF64($l9 + 552, $l12);
__storeF64($l9 + 544, $l14);
__storeI64($l9 + 580, 0);
__storeI64($l9 + 568, 0);
__storeF64($l9 + 560, $l13);
do {
$t188 = (($l4 & 255) !== 3);
if ($t188) { break 1; }
F485::run(($l0 + 3200) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF);
break 2;
} while (false);
F485::run(($l0 + 3176) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1120) & 0xFFFFFFFF;
return $l11;
}
}
