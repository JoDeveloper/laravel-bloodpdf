<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F567 {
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
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l2 = ($__bloodpdfEngineG0 - 1792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l0 + 2688) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l1 : $t0;
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2;
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l7 < -6917529027641081856));
$t5 = ($l4 !== (($l5) ? (((($l7 >> 56) & 255)) & 31) : $t4));
if ($t5) { break 1; }
$t6 = ($l4 === 0);
if ($t6) { break 2; }
if (($addr = $l0 + 2688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = F21::run($l6, ($l5) ? $l3 : $t7, ($l4 & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
do {
do {
do {
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11) { break 1; }
if (($addr = $l0 + 3253) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12 & 1;
if ($t13) { break 2; }
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
F249::run(($l2 + 1224) & 0xFFFFFFFF, ($l0 + 2320) & 0xFFFFFFFF, ($l0 + 1616) & 0xFFFFFFFF, $l5, $l1, 1, 0);
F373::run($l2, ($l2 + 1224) & 0xFFFFFFFF);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t16;
if (($addr = $l2 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t18 = F619::run($t17);
$l10 = $t18;
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t20 = F619::run($t19);
$l11 = $t20;
if (($addr = $l0 + 1892) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t21;
if (($addr = $l2 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t22;
__copy($__bloodpdfEngineM, ($l2 + 88) & 0xFFFFFFFF, ($l2 + 1224) & 0xFFFFFFFF, 568);
F371::run(($l2 + 656) & 0xFFFFFFFF, $l6, ($l2 + 88) & 0xFFFFFFFF);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t23;
$l13 = $l5;
$t24 = (($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t24) { break 2; }
F48::run(35436421, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F547::run($l0, $l1);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t26;
$t27 = (($l5 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
F48::run(35436421, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t28;
$l6 = ($l14 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t29;
if (($addr = $l6 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t30;
if (($addr = $l2 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = F620::run($t31, $t32);
$l17 = $t33;
if (($addr = $l2 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t34;
if (($addr = $l2 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t35;
if (($addr = $l2 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = F620::run($t36, $t37);
$l20 = $t38;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
__storeI64($l2 + 80, $l4);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 64, $t40);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 72, $t41);
if (($addr = $l2 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t42;
if (($addr = $l2 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t43;
do {
do {
$t44 = ($l4 > 0);
if ($t44) { break 1; }
$t45 = ($l4 !== -5764607523034234880);
if ($t45) { break 2; }
} while (false);
F73::run(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$l17 = $l17 + $l19;
$l19 = $l20 + $l21;
$l23 = 0;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l7);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l14);
F559::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t48;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t49;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t50;
__storeI64($l0 + 2656, $l4);
__storeI64($l0 + 2648, $l7);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l14);
$l23 = (int)(($l4 === 0));
} while (false);
$l17 = $l17 + $l18;
$l18 = $l19 + $l22;
$l24 = ($l14 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = ($l24 + 568) & 0xFFFFFFFF;
do {
$t51 = __loadI64((($l24 + 584) & 0xFFFFFFFF));
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t53);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t54);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t55);
__storeF64((($l24 + 816) & 0xFFFFFFFF), $l18);
__storeF64((($l24 + 808) & 0xFFFFFFFF), $l17);
do {
do {
do {
do {
do {
do {
$t56 = !(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t56) { break 1; }
$l19 = (\ceil((($l9 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
$t57 = ($l23 === 0);
if ($t57) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l7);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l14);
F559::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t58;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t59;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t60);
__storeI64($l0 + 2648, $l4);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l14);
} while (false);
__storeF64((((($l14 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF), $l19);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t61;
$t62 = !(($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t62) { break 2; }
$l19 = $l12 - $l11;
$l20 = (\ceil((($l8 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t63;
$l14 = 0;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l4);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l24);
F559::run(($l2 + 88) & 0xFFFFFFFF, $l4, $l4, 70872843);
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t66;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t67;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t68;
__storeI64($l0 + 2656, $l7);
__storeI64($l0 + 2648, $l4);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l24);
$l14 = (int)(($l7 === 0));
} while (false);
$l6 = ($l24 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64((($l6 + 880) & 0xFFFFFFFF), $l19);
__storeF64((($l6 + 872) & 0xFFFFFFFF), $l10);
__storeF64((($l6 + 848) & 0xFFFFFFFF), $l8);
__storeF64((($l6 + 840) & 0xFFFFFFFF), $l9);
__storeF64((($l6 + 832) & 0xFFFFFFFF), $l20);
$t69 = !(($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t69) { break 3; }
$t70 = __loadF64((($l6 + 864) & 0xFFFFFFFF));
$l8 = (\ceil((((__fdiv($l8, $t70)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
$t71 = ($l14 === 0);
if ($t71) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l4);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l24);
F559::run(($l2 + 88) & 0xFFFFFFFF, $l4, $l4, 70872843);
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t72;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t73;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t74);
__storeI64($l0 + 2648, $l4);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l24);
} while (false);
$l6 = (($l5 * 920) & 0xFFFFFFFF);
__storeF64((((($l24 + $l6) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF), $l8);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t75 + $l6) & 0xFFFFFFFF;
F358::run($l6);
__copy($__bloodpdfEngineM, $l6, ($l2 + 656) & 0xFFFFFFFF, 568);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t76;
__storeI64($l2 + 56, $l4);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t77);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 40, $t78);
do {
do {
$t79 = ($l4 > 0);
if ($t79) { break 1; }
$t80 = ($l4 !== -5764607523034234880);
if ($t80) { break 2; }
} while (false);
F73::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run($l3);
} while (false);
$l8 = $l17 - $l16;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t83);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t84);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t85);
__storeI32($l0 + 3212, 0);
do {
$t86 = __loadI328U((($l6 + 563) & 0xFFFFFFFF));
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
__storeI32($l0 + 3240, 0);
} while (false);
$l9 = $l18 - $l15;
do {
$t88 = ((\abs($l8)) > (0.01));
if ($t88) { break 1; }
$t89 = (((int)(((\abs($l9)) > (0.01)))) === 0);
if ($t89) { break 9; }
} while (false);
$l24 = ($l0 + 2616) & 0xFFFFFFFF;
$l14 = ($l0 + 1896) & 0xFFFFFFFF;
$t90 = __loadI64((($l6 + 600) & 0xFFFFFFFF));
$l25 = $t90;
$l3 = (($l5 * 920) & 0xFFFFFFFF);
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = ($l25 === $l4);
if ($t91) { break 9; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t92;
$t93 = !(($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t93) { break 5; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t94;
$t95 = __loadI64((((($l5 + $l3) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l7 = $t95;
$t96 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t96) { break 6; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = ($t97 !== 0);
if ($t98) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l26);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l5);
F559::run(($l2 + 88) & 0xFFFFFFFF, $l26, $l26, 70872843);
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t99;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t100;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t101);
__storeI64($l0 + 2648, $l7);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l5);
$t102 = __loadI64((((($l5 + $l3) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l7 = $t102;
} while (false);
$t103 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t103) { break 7; }
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$l23 = ($l6 + 592) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t104;
do {
$l27 = ($l6 + 608) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t106 = ($t105 !== 0);
if ($t106) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l7);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l5);
F474::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t107;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t108;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t109);
__storeI64((($l6 + 600) & 0xFFFFFFFF), $l7);
__storeI32((($l6 + 596) & 0xFFFFFFFF), 0);
__storeI32($l23, $l5);
} while (false);
F556::run(($l5 + $l1) & 0xFFFFFFFF, $l8, $l9, $l14, $l24);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(35436421, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t110 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t111 = __loadI64((($l5 + 568) & 0xFFFFFFFF));
__storeI64($l2 + 16, $t111);
$t112 = __loadI64((($l5 + 576) & 0xFFFFFFFF));
__storeI64($l2 + 24, $t112);
$t113 = __loadI64((($l5 + 584) & 0xFFFFFFFF));
$l7 = $t113;
__storeI64($l2 + 32, $l7);
do {
do {
$t114 = ($l7 > 0);
if ($t114) { break 1; }
$t115 = ($l7 !== -5764607523034234880);
if ($t115) { break 2; }
} while (false);
F73::run(($l2 + 16) & 0xFFFFFFFF);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t116;
} while (false);
do {
do {
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l7 < -6917529027641081856));
$t118 = ((($l5) ? (((($l7 >> 56) & 255)) & 31) : $t117) !== $l4);
if ($t118) { break 1; }
$t119 = ($l4 === 0);
if ($t119) { break 2; }
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t121 = F21::run(($l5) ? (($l2 + 16) & 0xFFFFFFFF) : $t120, $l6, ($l4 & 0xFFFFFFFF));
$t122 = ($t121 === 0);
if ($t122) { break 2; }
} while (false);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 < 1);
if ($t124) { break 1; }
F64::run($l3);
} while (false);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t125);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t126);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t127);
F567::run($l0, $l1);
break 2;
} while (false);
$t128 = ($l7 < 1);
if ($t128) { break 1; }
F64::run(($l2 + 16) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3255, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1792) & 0xFFFFFFFF;
}
}
