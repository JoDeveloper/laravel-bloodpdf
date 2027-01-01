<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F825 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l5 = ($__bloodpdfEngineG0 - 6416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = (($l2 & 255) === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
$l7 = $l2;
$t4 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$l9 = ($l8 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI64((($l9 + 600) & 0xFFFFFFFF));
$l3 = $t6;
$t7 = ($l3 === 0);
if ($t7) { break 1; }
$t8 = __loadI32((($l9 + 592) & 0xFFFFFFFF));
$l10 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l11 = ($l10 & 0xFFFFFFFF);
$l9 = ($t8 + ((($l11 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI328U((($l9 + 102) & 0xFFFFFFFF));
$t10 = ($t9 !== 10);
if ($t10) { break 1; }
do {
do {
$t11 = __loadI32((($l9 + 92) & 0xFFFFFFFF));
$l12 = $t11;
$t12 = ($l12 === 4294967295);
if ($t12) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t13;
$l13 = $l12;
$t14 = !(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
$t16 = __loadI328U((($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = $l4 & 1;
if ($t18) { break 3; }
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$l4 = 0;
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l2, 0);
break 3;
} while (false);
__storeI64($l5 + 6408, 0);
__storeI64($l5 + 6400, $l3);
__storeI32($l5 + 6396, 0);
__storeI32($l5 + 6392, $l14);
F148::run(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
if (($addr = $l5 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t21;
if (($addr = $l5 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t22;
if (($addr = $l5 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t23;
__storeI64($l0 + 2632, $l15);
__storeI64($l0 + 2624, $l3);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l14);
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t24;
__storeI328($l2, 0);
$t25 = ($l4 === 0);
if ($t25) { break 3; }
$l4 = (int)(($l15 === 0));
break 2;
} while (false);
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
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t26;
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
$t28 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
$l16 = ($l0 + 1304) & 0xFFFFFFFF;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t29;
$l4 = ($l14 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t30 = __loadI3216U((($l4 + 2709) & 0xFFFFFFFF));
__storeI3216($l5 + 6388, $t30);
$t31 = __loadI328U((($l4 + 2711) & 0xFFFFFFFF));
__storeI328($l5 + 6390, $t31);
do {
$t32 = __loadI328U((($l4 + 2708) & 0xFFFFFFFF));
$l12 = $t32;
$t33 = ($l12 === 0);
if ($t33) { break 1; }
$t34 = ($l12 === 1);
if ($t34) { break 1; }
$t35 = __loadF64((($l4 + 2696) & 0xFFFFFFFF));
$l17 = $t35;
$t36 = (((int)(($l17 > (0.0)))) === 0);
if ($t36) { break 1; }
$t37 = __loadI32((($l9 + 84) & 0xFFFFFFFF));
$l9 = $t37;
$t38 = !(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t38) { break 3; }
$t39 = __loadI32((($l4 + 2704) & 0xFFFFFFFF));
$l18 = $t39;
$l4 = ($l14 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t40 = __loadI328U((($l4 + 2740) & 0xFFFFFFFF));
$l14 = $t40;
$t41 = __loadF64((($l4 + 2728) & 0xFFFFFFFF));
$l19 = $t41;
$t42 = F2155::run($l17, $l12);
$t43 = F2155::run($l19, $l14);
$t44 = (($t42 >= 0x80000000 ? $t42 - 0x100000000 : $t42) <= ($t43 >= 0x80000000 ? $t43 - 0x100000000 : $t43));
if ($t44) { break 1; }
F497::run(($l5 + 3256) & 0xFFFFFFFF, $l16, $l9);
__storeI328($l5 + 5996, $l12);
__storeI32($l5 + 5992, $l18);
__storeF64($l5 + 5984, $l17);
if (($addr = $l5 + 6388) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l5 + 5997, $t45);
if (($addr = $l5 + 6390) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l5 + 5999, $t46);
$t47 = F139::run($l16, ($l5 + 3256) & 0xFFFFFFFF);
$l12 = $t47;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t48;
$t49 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t49) { break 4; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t50;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 !== 0);
if ($t52) { break 1; }
__storeI64($l5 + 6408, 0);
__storeI64($l5 + 6400, $l6);
__storeI32($l5 + 6396, 0);
__storeI32($l5 + 6392, $l8);
F559::run(($l5 + 6392) & 0xFFFFFFFF, $l6, $l6, 1381128693);
if (($addr = $l5 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t53;
if (($addr = $l5 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t54;
if (($addr = $l5 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t55);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l8);
} while (false);
$l4 = ($l8 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t56 = __loadI64((($l4 + 600) & 0xFFFFFFFF));
$l3 = $t56;
$t57 = !(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t57) { break 5; }
$t58 = __loadI32((($l4 + 592) & 0xFFFFFFFF));
$l9 = $t58;
do {
$l14 = ($l4 + 608) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l5 + 6408, 0);
__storeI64($l5 + 6400, $l3);
__storeI32($l5 + 6396, 0);
__storeI32($l5 + 6392, $l9);
F474::run(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
if (($addr = $l5 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t61;
if (($addr = $l5 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t62;
if (($addr = $l5 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t63);
__storeI64((($l4 + 600) & 0xFFFFFFFF), $l3);
__storeI32((($l4 + 596) & 0xFFFFFFFF), 0);
__storeI32((($l4 + 592) & 0xFFFFFFFF), $l9);
} while (false);
__storeI32((((($l9 + ((($l11 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l12);
} while (false);
$t64 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t64) { break 5; }
$l20 = (($l2 * 920) & 0xFFFFFFFF);
$l2 = ($l8 + $l20) & 0xFFFFFFFF;
$t65 = __loadI64((($l2 + 600) & 0xFFFFFFFF));
$t66 = !(($l10 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN));
if ($t66) { break 6; }
$t67 = __loadI32((($l2 + 592) & 0xFFFFFFFF));
$l21 = (($l11 * 104) & 0xFFFFFFFF);
$l2 = ($t67 + $l21) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t68 - $t69;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t70;
$l24 = ((($l5 + 120) & 0xFFFFFFFF) + 2741) & 0xFFFFFFFF;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t71;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t72;
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t73;
$l27 = ($l8 + $l20) & 0xFFFFFFFF;
$l18 = ($l27 + 600) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l25;
$t74 = ($l15 === $l23);
if ($t74) { break 18; }
$t75 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t75) { break 9; }
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = !(($l10 ^ \PHP_INT_MIN) < ($t76 ^ \PHP_INT_MIN));
if ($t77) { break 10; }
$t78 = __loadI32((($l27 + 592) & 0xFFFFFFFF));
$l2 = ($t78 + $l21) & 0xFFFFFFFF;
$t79 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
$t80 = !(($l15 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN));
if ($t80) { break 11; }
$l25 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t81 = __loadI32((($l2 + 32) & 0xFFFFFFFF));
$l28 = __mul32((($l15 & 0xFFFFFFFF)), 104);
$l9 = ($t81 + $l28) & 0xFFFFFFFF;
if (($addr = $l9 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$t83 = ($t82 !== 11);
if ($t83) { continue 1; }
if (($addr = $l9 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t84;
$t85 = !(($l2 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t85) { break 12; }
$l2 = ($l11 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t86 = __loadI3216U((($l2 + 2741) & 0xFFFFFFFF));
__storeI3216($l5 + 3252, $t86);
$t87 = __loadI328U((($l2 + 2743) & 0xFFFFFFFF));
__storeI328($l5 + 3254, $t87);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t88;
$l29 = $l17 + (0.5);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = ($l17 + $t89) + (-0.5);
$t90 = __loadI32((($l2 + 2736) & 0xFFFFFFFF));
$l30 = $t90;
$l3 = 0;
$t91 = __loadF64((($l2 + 2728) & 0xFFFFFFFF));
$l31 = $t91;
$t92 = __loadI328U((($l2 + 2740) & 0xFFFFFFFF));
$l32 = $t92;
$t93 = F2155::run($l31, $l32);
$l33 = $t93;
$l8 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = __mul32((($l3 & 0xFFFFFFFF)), 104);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l13 === $l3);
if ($t94) { break 2; }
do {
do {
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t95 + $l2) & 0xFFFFFFFF;
$t96 = __loadI328U((($l4 + 102) & 0xFFFFFFFF));
$t97 = ($t96 !== 11);
if ($t97) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l22 + $t98;
$t99 = (((int)(($l17 < $l19))) === 0);
if ($t99) { break 1; }
$t100 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
$t101 = (((int)((($l17 + $t100) > $l29))) === 0);
if ($t101) { break 1; }
$t102 = __loadI32((($l4 + 84) & 0xFFFFFFFF));
$l4 = $t102;
$t103 = !(($l4 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t103) { break 18; }
$l4 = ($l11 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t104 = __loadI3216U((($l4 + 2709) & 0xFFFFFFFF));
__storeI3216($l5 + 3248, $t104);
$t105 = __loadI328U((($l4 + 2711) & 0xFFFFFFFF));
__storeI328($l5 + 3250, $t105);
$t106 = __loadI32((($l4 + 2704) & 0xFFFFFFFF));
$l12 = $t106;
$t107 = __loadF64((($l4 + 2696) & 0xFFFFFFFF));
$l17 = $t107;
$t108 = __loadI328U((($l4 + 2708) & 0xFFFFFFFF));
$l4 = $t108;
$t109 = F2155::run($l17, $l4);
$l14 = $t109;
$t110 = (($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8));
if ($t110) { break 2; }
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
if (($addr = $l5 + 3250) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l5 + 3254, $t111);
if (($addr = $l5 + 3248) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l5 + 3252, $t112);
$l30 = $l12;
$l31 = $l17;
$l32 = $l4;
$l8 = $l14;
continue 2;
} while (false);
break;
}
$t113 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) <= ($l33 >= 0x80000000 ? $l33 - 0x100000000 : $l33));
if ($t113) { continue 1; }
break;
}
if (($addr = $l9 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F497::run(($l5 + 120) & 0xFFFFFFFF, $l16, $t114);
if (($addr = $l5 + 3252) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l24, $t115);
if (($addr = $l5 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l24 + 2, $t116);
__storeI328($l5 + 2860, $l32);
__storeI32($l5 + 2856, $l30);
__storeF64($l5 + 2848, $l31);
$t117 = F139::run($l16, ($l5 + 120) & 0xFFFFFFFF);
$l9 = $t117;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t118;
$t119 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t119) { break 13; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t120;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 !== 0);
if ($t122) { break 1; }
__storeI64($l5 + 6408, 0);
__storeI64($l5 + 6400, $l6);
__storeI32($l5 + 6396, 0);
__storeI32($l5 + 6392, $l8);
F559::run(($l5 + 6392) & 0xFFFFFFFF, $l6, $l6, 1381128693);
if (($addr = $l5 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t123;
if (($addr = $l5 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t124;
if (($addr = $l5 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t125);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l8);
} while (false);
$l2 = ($l8 + $l20) & 0xFFFFFFFF;
$l11 = ($l2 + 600) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t126;
$t127 = !(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t127) { break 14; }
$l12 = ($l2 + 592) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t128;
do {
$l14 = ($l2 + 608) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 !== 0);
if ($t130) { break 1; }
__storeI64($l5 + 6408, 0);
__storeI64($l5 + 6400, $l3);
__storeI32($l5 + 6396, 0);
__storeI32($l5 + 6392, $l4);
F474::run(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
if (($addr = $l5 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t131;
if (($addr = $l5 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t132;
if (($addr = $l5 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t133);
__storeI64($l11, $l3);
__storeI32((($l2 + 596) & 0xFFFFFFFF), 0);
__storeI32($l12, $l4);
} while (false);
$l2 = ($l4 + $l21) & 0xFFFFFFFF;
$l11 = ($l2 + 40) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t134;
$t135 = !(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t135) { break 15; }
$l12 = ($l2 + 32) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t136;
do {
$l14 = ($l2 + 48) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = ($t137 !== 0);
if ($t138) { break 1; }
__storeI64($l5 + 6408, 0);
__storeI64($l5 + 6400, $l3);
__storeI32($l5 + 6396, 0);
__storeI32($l5 + 6392, $l4);
F474::run(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
if (($addr = $l5 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t139;
if (($addr = $l5 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t140;
if (($addr = $l5 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t141);
__storeI64($l11, $l3);
__storeI32((($l2 + 36) & 0xFFFFFFFF), 0);
__storeI32($l12, $l4);
} while (false);
__storeI32((((($l4 + $l28) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l9);
continue 1;
}
} while (false);
F48::run(690564346, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(690564346, 351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 110) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l5 + 12, $t142);
if (($addr = $l2 + 106) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 8, $t143);
__copy($__bloodpdfEngineM, ($l5 + 23) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 97);
do {
$t144 = (($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t144) { break 1; }
F48::run(690564346, 105);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t145 = $l4;
if ($t145) { break 1; }
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l5 + 6408, 0);
__storeI64($l5 + 6400, $l3);
__storeI32($l5 + 6396, 0);
__storeI32($l5 + 6392, $l14);
F148::run(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
if (($addr = $l5 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t146;
if (($addr = $l5 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t147;
if (($addr = $l5 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t148);
__storeI64($l0 + 2624, $l3);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l2);
$l2 = ($l2 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
$t150 = ($t149 !== 1);
if ($t150) { break 1; }
F766::run($l2);
} while (false);
__storeI328($l2, 1);
__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, 104);
__storeI328($l2 + 105, 1);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 106, $t151);
if (($addr = $l5 + 12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 110, $t152);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 6416) & 0xFFFFFFFF;
}
}
