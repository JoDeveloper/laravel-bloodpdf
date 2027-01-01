<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1152 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 4184) & 0xFFFFFFFF;
if (($addr = $l0 + 4392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
if (($addr = $l0 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4737) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 4720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4739) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 4344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
F831::run($l0, $l9, (($l10 === 0)) ? 1298688 : $t0, $l10, $t2, $t3, $l2, $t4, $t5, $t6, $t7, $t8, $l1, (($l11 === 0)) ? 1298688 : $t9, $l11, $l5, $l6, $l7);
$l5 = 0;
$l6 = 0;
do {
$t11 = (($l3 & 255) === 0);
if ($t11) { break 1; }
$l6 = 0;
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 === 0);
if ($t13) { break 1; }
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = F1136::run($t14, $t15, $l4);
$l6 = $t16;
} while (false);
$l1 = ($l0 + 4739) & 0xFFFFFFFF;
$l2 = ($l0 + 4664) & 0xFFFFFFFF;
$l3 = ($l0 + 4656) & 0xFFFFFFFF;
$l12 = ($l0 + 4720) & 0xFFFFFFFF;
do {
$t17 = (($l6 & 1) === 0);
if ($t17) { break 1; }
if (($addr = $l0 + 3259) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 1; }
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t21 = $t20;
if ($t21) { break 1; }
if (($addr = $l0 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = __loadI6432U($l0 + 3208);
$t24 = ($t22 !== $t23);
if ($t24) { break 1; }
F457::run(($l0 + 1896) & 0xFFFFFFFF, ($l0 + 4288) & 0xFFFFFFFF);
if (($addr = $l0 + 4648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F458::run(($l0 + 2616) & 0xFFFFFFFF, $t25);
$l5 = 1;
} while (false);
if (($addr = $l0 + 4368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t27;
if (($addr = $l0 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4738) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 4632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F832::run($l0, $l9, (($l7 === 0)) ? 1298688 : $t26, $l7, $t28, $t29, $t30, $t31, $t32, $l12, $l3, $l2, $l1, ($l0 + 4672) & 0xFFFFFFFF);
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
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
$t35 = !(($l6 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
do {
if (($addr = $l0 + 3252) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = $t36;
if ($t37) { break 1; }
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t38;
$t39 = ($l10 === 0);
if ($t39) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = __loadF64((((($t40 + ((($l6 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF));
$l13 = $t41;
if (($addr = $l0 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t42;
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t43;
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 !== 0);
if ($t45) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l10);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l1);
F749::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l10, 2506594973);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t46;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t47;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t48);
__storeI64($l0 + 2864, $l10);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l1);
} while (false);
if (($addr = $l1 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t49;
$t50 = !(($l7 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
if (($addr = $l1 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t51;
$l15 = ($l7 & 0xFFFFFFFF);
$l0 = ($l6 + ((($l15 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t52 = __loadI328U((($l0 + 574) & 0xFFFFFFFF));
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
$t54 = ($l13 <= (0.5));
if ($t54) { break 1; }
$t55 = __loadF64((($l0 + 496) & 0xFFFFFFFF));
$l16 = $t55;
$t56 = ($l16 <= (0.5));
if ($t56) { break 1; }
$t57 = ((\abs(($l13 - $l16))) <= (0.5));
if ($t57) { break 1; }
$l16 = __fdiv($l13, $l16);
$t58 = __loadI64((($l0 + 136) & 0xFFFFFFFF));
$l10 = $t58;
$l2 = (($l15 * 584) & 0xFFFFFFFF);
$l0 = 0;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t59 = ($l10 === $l7);
if ($t59) { break 2; }
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t60 = __loadI64((($l3 + 136) & 0xFFFFFFFF));
$l11 = $t60;
$t61 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t61) { break 5; }
$t62 = __loadI32((($l3 + 128) & 0xFFFFFFFF));
$l9 = $t62;
$t63 = __loadF64((($l9 + $l0) & 0xFFFFFFFF));
$l17 = $t63;
$l12 = 0;
do {
if (($addr = $l1 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F959::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t66;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t67;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t68;
__storeI64($l1 + 2568, $l4);
__storeI64($l1 + 2560, $l14);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l6);
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t69 = __loadI64((($l3 + 136) & 0xFFFFFFFF));
$l11 = $t69;
$t70 = __loadI32((($l3 + 128) & 0xFFFFFFFF));
$l9 = $t70;
$l12 = (int)(($l4 === 0));
} while (false);
$t71 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t71) { break 6; }
$l17 = $l16 * $l17;
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$l18 = ($l3 + 144) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 !== 0);
if ($t73) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l11);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F775::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t74;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t75;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t76);
__storeI64((($l3 + 136) & 0xFFFFFFFF), $l11);
__storeI32((($l3 + 132) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 128) & 0xFFFFFFFF), $l9);
} while (false);
__storeF64((($l9 + $l0) & 0xFFFFFFFF), $l17);
do {
$t77 = __loadI64((($l3 + 160) & 0xFFFFFFFF));
$l11 = $t77;
$t78 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t78) { break 1; }
$t79 = __loadI32((($l3 + 152) & 0xFFFFFFFF));
$l3 = $t79;
$t80 = __loadF64((($l3 + $l0) & 0xFFFFFFFF));
$l17 = $t80;
do {
$t81 = ($l12 === 0);
if ($t81) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F959::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t82;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t83;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2568, $t84);
__storeI64($l1 + 2560, $l14);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l6);
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t85 = __loadI64((($l3 + 160) & 0xFFFFFFFF));
$l11 = $t85;
$t86 = __loadI32((($l3 + 152) & 0xFFFFFFFF));
$l3 = $t86;
} while (false);
$t87 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t87) { break 8; }
$l17 = $l16 * $l17;
do {
$l9 = ($l6 + $l2) & 0xFFFFFFFF;
$l12 = ($l9 + 168) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 !== 0);
if ($t89) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l11);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l3);
F775::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t90;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t91;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t92);
__storeI64((($l9 + 160) & 0xFFFFFFFF), $l11);
__storeI32((($l9 + 156) & 0xFFFFFFFF), 0);
__storeI32((($l9 + 152) & 0xFFFFFFFF), $l3);
} while (false);
__storeF64((($l3 + $l0) & 0xFFFFFFFF), $l17);
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = (($l15 * 584) & 0xFFFFFFFF);
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
if (($addr = $l0 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t93;
if (($addr = $l0 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t94;
do {
do {
do {
if (($addr = $l0 + 577) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = $t95;
if ($t96) { break 1; }
$l11 = 0;
break 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l0 = ($l10 & 0xFFFFFFFF);
$l9 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l2 = ((($l0 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l9;
$l10 = $l7;
$t97 = ($l10 === -1);
if ($t97) { break 4; }
do {
if (($addr = $l1 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 !== 0);
if ($t99) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F959::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t100;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t101;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2568, $t102);
__storeI64($l1 + 2560, $l14);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l6);
} while (false);
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$l18 = ($l0 + 112) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t103;
$t104 = !(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t104) { break 10; }
$l20 = ($l0 + 104) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t105;
do {
$l21 = ($l0 + 120) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 !== 0);
if ($t107) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l7);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F775::run(($l8 + 8) & 0xFFFFFFFF, $l7, $l7, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t108;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t109;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t110);
__storeI64($l18, $l7);
__storeI32((($l0 + 108) & 0xFFFFFFFF), 0);
__storeI32($l20, $l9);
} while (false);
__storeF64((($l9 + $l2) & 0xFFFFFFFF), $l17);
do {
$t111 = __loadI64((($l0 + 184) & 0xFFFFFFFF));
$t112 = !(($l10 ^ \PHP_INT_MIN) < ($t111 ^ \PHP_INT_MIN));
if ($t112) { break 1; }
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t113 = __loadI32((($l0 + 176) & 0xFFFFFFFF));
$t114 = __loadI328U((($t113 + $l3) & 0xFFFFFFFF));
$t115 = $t114;
if ($t115) { continue 2; }
} while (false);
break;
}
$t116 = __loadI64((($l0 + 136) & 0xFFFFFFFF));
$t117 = !(($l10 ^ \PHP_INT_MIN) < ($t116 ^ \PHP_INT_MIN));
if ($t117) { break 10; }
$t118 = __loadI32((($l0 + 128) & 0xFFFFFFFF));
$t119 = __loadF64((($t118 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $l19 + ($l17 + $t119);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l11 & 0xFFFFFFFF);
$l2 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l9;
$l7 = $l11;
$t120 = ($l10 === $l7);
if ($t120) { break 3; }
do {
if (($addr = $l1 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 !== 0);
if ($t122) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F959::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t123;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t124;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2568, $t125);
__storeI64($l1 + 2560, $l14);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l6);
} while (false);
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$l18 = ($l0 + 112) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t126;
$t127 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t127) { break 11; }
$l20 = ($l0 + 104) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t128;
do {
$l21 = ($l0 + 120) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 !== 0);
if ($t130) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l11);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F775::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t131;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t132;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t133);
__storeI64($l18, $l11);
__storeI32((($l0 + 108) & 0xFFFFFFFF), 0);
__storeI32($l20, $l9);
} while (false);
__storeF64((($l9 + $l2) & 0xFFFFFFFF), $l17);
do {
$t134 = __loadI64((($l0 + 184) & 0xFFFFFFFF));
$t135 = !(($l7 ^ \PHP_INT_MIN) < ($t134 ^ \PHP_INT_MIN));
if ($t135) { break 1; }
$l11 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l9 = ($l3 + 1) & 0xFFFFFFFF;
$t136 = __loadI32((($l0 + 176) & 0xFFFFFFFF));
$t137 = __loadI328U((($t136 + $l3) & 0xFFFFFFFF));
$t138 = $t137;
if ($t138) { continue 2; }
} while (false);
break;
}
$l11 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t139 = __loadI64((($l0 + 136) & 0xFFFFFFFF));
$t140 = !(($l7 ^ \PHP_INT_MIN) < ($t139 ^ \PHP_INT_MIN));
if ($t140) { break 11; }
$t141 = __loadI32((($l0 + 128) & 0xFFFFFFFF));
$t142 = __loadF64((($t141 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $l19 + ($l17 + $t142);
continue 1;
}
} while (false);
$l3 = (($l15 * 584) & 0xFFFFFFFF);
$t143 = __loadF64((((($l6 + $l3) & 0xFFFFFFFF) + 536) & 0xFFFFFFFF));
$l17 = $l16 * $t143;
do {
if (($addr = $l1 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t144;
$t145 = ($l4 !== 0);
if ($t145) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F959::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t146;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t147;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t148;
__storeI64($l1 + 2568, $l4);
__storeI64($l1 + 2560, $l14);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l6);
} while (false);
$l0 = ($l6 + $l3) & 0xFFFFFFFF;
__storeF64((($l0 + 496) & 0xFFFFFFFF), $l13);
__storeF64((($l0 + 536) & 0xFFFFFFFF), $l17);
$t149 = __loadI64((($l0 + 328) & 0xFFFFFFFF));
$l11 = $t149;
$l0 = 16;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t150 = ($l11 === $l7);
if ($t150) { break 2; }
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$t151 = __loadI64((($l2 + 328) & 0xFFFFFFFF));
$l10 = $t151;
$t152 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t152) { break 11; }
$t153 = __loadI32((($l2 + 320) & 0xFFFFFFFF));
$l9 = $t153;
$t154 = __loadF64((((($l9 + $l0) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF));
$l17 = $t154;
do {
$t155 = ($l4 !== 0);
if ($t155) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F959::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t156;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t157;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t158;
__storeI64($l1 + 2568, $l4);
__storeI64($l1 + 2560, $l14);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l6);
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$t159 = __loadI64((($l2 + 328) & 0xFFFFFFFF));
$l10 = $t159;
$t160 = __loadI32((($l2 + 320) & 0xFFFFFFFF));
$l9 = $t160;
} while (false);
$t161 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t161) { break 12; }
$l17 = $l16 * $l17;
do {
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$l12 = ($l2 + 336) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 !== 0);
if ($t163) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l10);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F778::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l10, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t164;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t165;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t166);
__storeI64((($l2 + 328) & 0xFFFFFFFF), $l10);
__storeI32((($l2 + 324) & 0xFFFFFFFF), 0);
__storeI32((($l2 + 320) & 0xFFFFFFFF), $l9);
} while (false);
__storeF64((((($l9 + $l0) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF), $l17);
$l18 = ($l2 + 328) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t167;
$t168 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t168) { break 13; }
$l20 = ($l2 + 320) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t169;
$t170 = __loadF64((($l9 + $l0) & 0xFFFFFFFF));
$l17 = $l16 * $t170;
do {
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t172 = ($t171 !== 0);
if ($t172) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l10);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F778::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l10, 1759813029);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t173;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t174;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t175);
__storeI64($l18, $l10);
__storeI32((($l2 + 324) & 0xFFFFFFFF), 0);
__storeI32($l20, $l9);
} while (false);
__storeF64((($l9 + $l0) & 0xFFFFFFFF), $l17);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l0 = ($l0 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F48::run(1253297486, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 289);
throw new \RuntimeException('wasm trap: unreachable');
}
}
