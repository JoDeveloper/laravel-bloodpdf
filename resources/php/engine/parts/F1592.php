<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1592 {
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
$l12 = 0.0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = F2073::run($l0, $l3);
$t2 = (($t1 & 1) === 0);
if ($t2) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 1; }
if (($addr = $l1 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 1; }
if (($addr = $l1 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7 & 1;
if ($t8) { break 1; }
if (($addr = $l1 + 296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l5 = $l3;
$l6 = (\is_int($v64 = $l5 + -14) ? $v64 : __add64($l5, -14));
$t11 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t12;
$t13 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t13) { break 3; }
$l8 = ($l1 + 293) & 0xFFFFFFFF;
$l9 = ($l1 + 24) & 0xFFFFFFFF;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
$l11 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t15;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l13 === $l4);
if ($t16) { break 2; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = !(($l13 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN));
if ($t18) { break 5; }
if (($addr = $l11 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l13 & 0xFFFFFFFF);
$t21 = __loadI3216U((($t20 + (($l14 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t21;
$l16 = $l15;
$t22 = !(($l16 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN));
if ($t22) { break 2; }
if (($addr = $l11 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l16 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 6; }
$l17 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
if (($addr = $l11 + 1160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l15 << (1 & 31)) & 0xFFFFFFFF;
$t26 = __loadI3216U((($t25 + $l18) & 0xFFFFFFFF));
$l19 = $t26;
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t27;
$l3 = 0;
if (($addr = $l11 + 1208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI32((($t28 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t29;
$l22 = (int)(((($l21 + 4294840320) & 0xFFFFFFFF) < 2816));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l20 === 0);
if ($t30) { break 2; }
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($t31 + $l3) & 0xFFFFFFFF, 56);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
do {
do {
do {
if (($addr = $l1 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = $l22 & ($t33 ^ 1);
if ($t34) { break 1; }
$t35 = ($l5 !== $l6);
if ($t35) { break 2; }
} while (false);
$t36 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t36) { break 11; }
$l23 = ($l10 + (__mul32((($l5 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l15 = $l19;
do {
$t37 = ($l5 === $l6);
if ($t37) { break 1; }
$t38 = F79::run($l23, $l21);
$l15 = $t38;
} while (false);
$t39 = (($l15 & 65535) === 0);
if ($t39) { break 1; }
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t40;
$l25 = 0.0;
do {
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = !(($l13 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN));
if ($t42) { break 1; }
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t44 = __loadF32((($t43 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = __fdiv(($l24 * $t44), (1000.0));
} while (false);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t46 = F2074::run($l9, ($l2 + 8) & 0xFFFFFFFF, $l23, $l15, $l12, $t45 - $l25, $l24, $l8);
$t47 = $t46 & 1;
if ($t47) { break 2; }
} while (false);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l3 = ($l3 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t48;
$t49 = ($l5 === 0);
if ($t49) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t50;
break 2;
} while (false);
do {
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t51;
$t52 = (((int)(($l5 === 0))) === 0);
if ($t52) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t53 = F267::run($l5, 1, 593243447);
$l3 = ($t53 & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = __loadI6432U($l1);
F85::run($t56);
} while (false);
__storeI64($l1 + 16, $l5);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
} while (false);
$t57 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t57) { break 9; }
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l5);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l3);
F1333::run(($l2 + 120) & 0xFFFFFFFF, $l5, $l5, 593243447);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t60;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t61;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t62);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
} while (false);
__storeI328((($l3 + $l14) & 0xFFFFFFFF), 1);
} while (false);
if (($addr = $l11 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = !(($l16 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN));
if ($t64) { break 9; }
do {
if (($addr = $l11 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t66 = __loadI3216U((($t65 + $l18) & 0xFFFFFFFF));
$l3 = $t66;
$t67 = ($l3 !== 65535);
if ($t67) { break 1; }
$t68 = F276::run($l11, $l19);
$l3 = $t68;
} while (false);
$l24 = 0.0;
do {
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = !(($l13 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN));
if ($t70) { break 1; }
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t72 = __loadF64((($t71 + (($l14 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t72;
} while (false);
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $l12 + ($t74 + (__fdiv((($l24 + ((float)($l3 & 65535))) * $t75), (1000.0))));
$l12 = (($l21 === 32)) ? ($t73 + $l24) : $l24;
$l13 = $l17;
continue 1;
}
} while (false);
do {
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 !== 0);
if ($t77) { break 1; }
if (($addr = $l1 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$t79 = (($t78 & 1) === 0);
if ($t79) { break 1; }
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t80;
$t81 = ($l3 < 14);
if ($t81) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t82;
$t83 = ($l5 === 0);
if ($t83) { break 1; }
if (($addr = $l1 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = $t84 & 255;
if ($t85) { break 1; }
if (($addr = $l1 + 296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = (($t86 & 255) === 0);
if ($t87) { break 1; }
if (($addr = $l1 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t89 = ((\abs($t88)) > (0.0001));
if ($t89) { break 1; }
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 <= (0.0));
if ($t91) { break 1; }
$l20 = (\is_int($v64 = $l3 + -14) ? $v64 : __add64($l3, -14));
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = !(($l20 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN));
if ($t93) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t94 + (__mul32((($l20 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
if (($addr = $l15 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t96 = ($t95 === 0);
if ($t96) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 120, 0);
F97::run(($l2 + 96) & 0xFFFFFFFF, $l5);
__storeI64($l2 + 88, 0);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t97;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t98 = ($l5 === 0);
if ($t98) { break 2; }
do {
$t99 = __loadI6416U($l3);
$t100 = F2075::run($l15, $t99, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l20 = $t100;
$t101 = (($l20 & 255) !== 1);
if ($t101) { break 1; }
F1372::run(($l2 + 96) & 0xFFFFFFFF, (((($l20 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l3 = ($l3 + 2) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 === 0);
if ($t103) { break 1; }
$t104 = __loadI6432U($l2 + 96);
F85::run($t104);
} while (false);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2076::run($t105, $t106, $t107);
break 2;
} while (false);
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
do {
if (($addr = $l1 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = ($t108 !== 1);
if ($t109) { break 1; }
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t110;
$t111 = ($l6 === 0);
if ($t111) { break 1; }
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t112 + 8) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t113 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t113) { break 2; }
do {
$t114 = __loadF32($l3);
$l26 = $t114;
$t115 = F2075::run($l15, (($l26 > (0.0))) ? ((__sat_u32($l26))) : 0, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l20 = $t115;
$t116 = (($l20 & 255) !== 1);
if ($t116) { break 1; }
F1372::run(($l2 + 64) & 0xFFFFFFFF, (((($l20 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
$l5 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
$l3 = ($l3 + 12) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 === 0);
if ($t118) { break 1; }
$t119 = __loadI6432U($l2 + 64);
F85::run($t119);
} while (false);
do {
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$t122 = __loadI6432U($l2 + 96);
F85::run($t122);
} while (false);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2076::run($t123, $t124, $t125);
break 2;
} while (false);
do {
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t127 = ($t126 !== 0);
if ($t127) { break 1; }
do {
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$t130 = __loadI6432U($l2 + 64);
F85::run($t130);
} while (false);
do {
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = ($t131 === 0);
if ($t132) { break 1; }
$t133 = __loadI6432U($l2 + 96);
F85::run($t133);
} while (false);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2076::run($t134, 0, $t135);
break 2;
} while (false);
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2076::run($t136, $t137, $t138);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 64, $t139);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 56, $t140);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 48, $t141);
$l3 = ($l1 + 72) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = ($t142 === 0);
if ($t143) { break 1; }
$t144 = __loadI6432U($l3);
F85::run($t144);
} while (false);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t145);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t146);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t147);
$l3 = ($l1 + 96) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$t150 = __loadI6432U($l3);
F85::run($t150);
} while (false);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t151);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t152);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t153);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
F45::run(296621723, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 179);
throw new \RuntimeException('wasm trap: unreachable');
}
}
