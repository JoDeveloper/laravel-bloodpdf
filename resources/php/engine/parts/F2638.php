<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2638 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$t2 = (($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4;
$t5 = ($l8 !== 0);
if ($t5) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI64($l4 + 112, $l9);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t7);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 96, $t8);
do {
do {
$t9 = ($l9 > 0);
if ($t9) { break 1; }
$t10 = ($l9 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F73::run(($l4 + 96) & 0xFFFFFFFF);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
} while (false);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
if (($addr = $l4 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t13;
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t14;
break 2;
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t15;
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = (($l7 < -6917529027641081856)) ? $l1 : $t16;
$t17 = F2590::run($l13, $l8, 0, $l8, $l2);
$l14 = $t17;
$t18 = ($l14 !== $l8);
if ($t18) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
__storeI64($l4 + 88, $l9);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t20);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t21);
do {
do {
$t22 = ($l9 > 0);
if ($t22) { break 1; }
$t23 = ($l9 !== -5764607523034234880);
if ($t23) { break 2; }
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t24;
} while (false);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t25;
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t26;
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t27;
break 2;
} while (false);
$t28 = !(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t28) { break 3; }
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t29 = F2374::run(($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l15) ? $v64 : __sub64($l8, $l15)), $l2);
$l7 = $t29;
F20::run(($l4 + 48) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1)), 0, (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1)), 0);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = (((int)(($t30 === 0))) === 0);
if ($t31) { break 4; }
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (\is_int($v64 = $l8 + $t32) ? $v64 : __add64($l8, $t32));
$t33 = (($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t33) { break 5; }
$l12 = (($l5 < -6917529027641081856)) ? $l3 : $l12;
do {
$t34 = ((23 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
__storeI64($l4 + 152, 0);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 136, 0);
F2643::run(($l4 + 136) & 0xFFFFFFFF, 0, $l13, $l8, 0, $l14);
F2643::run(($l4 + 136) & 0xFFFFFFFF, $l14, $l12, $l6, 0, $l6);
$l7 = (\is_int($v64 = $l14 + $l6) ? $v64 : __add64($l14, $l6));
$l5 = __add64(($l14 ^ -1), $l8);
$l1 = ((((($l14 & 0xFFFFFFFF)) + $l13) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l11 = $l2 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l5 === 0);
if ($t35) { break 2; }
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t36;
$t37 = ($l3 !== $l11);
if ($t37) { break 1; }
F2643::run(($l4 + 136) & 0xFFFFFFFF, $l7, $l12, $l6, 0, $l6);
$l14 = $l6;
break 2;
} while (false);
$t38 = ((23 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t38) { break 10; }
__storeI328((((($l4 + 136) & 0xFFFFFFFF) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
$l14 = 1;
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l14 + $l7) ? $v64 : __add64($l14, $l7));
continue 1;
}
} while (false);
F642::run($l4, ($l4 + 136) & 0xFFFFFFFF, $l10, 2797943111);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t39;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t40;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t41;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t42;
break 2;
} while (false);
F78::run(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 0, $l10, 1, 2797943111);
__storeI64($l4 + 128, $l10);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t43;
__storeI32($l4 + 120, $l11);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t44;
F2599::run($l11, $l10, 0, $l13, $l8, 0, $l14);
F2599::run($l11, $l10, $l14, $l12, $l6, 0, $l6);
$l5 = (\is_int($v64 = $l14 + $l6) ? $v64 : __add64($l14, $l6));
do {
do {
$t45 = __ltu64((__shru64((__add64($l8, ($l14 ^ -1))), 4)), $l7);
if ($t45) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t46 = F2590::run($l13, $l8, $l15, $l8, $l2);
$l7 = $t46;
$t47 = ($l7 === $l15);
if ($t47) { break 1; }
$l14 = (\is_int($v64 = $l7 - $l15) ? $v64 : __sub64($l7, $l15));
F2599::run($l11, $l10, $l5, $l13, $l8, $l15, $l14);
$l5 = (\is_int($v64 = $l14 + $l5) ? $v64 : __add64($l14, $l5));
} while (false);
$t48 = ($l7 === $l8);
if ($t48) { break 3; }
F2599::run($l11, $l10, $l5, $l12, $l6, 0, $l6);
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6));
continue 1;
}
} while (false);
$l1 = $l2 & 255;
$l14 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t49 = __ltu64(63, ((\is_int($v64 = $l8 - $l15) ? $v64 : __sub64($l8, $l15))));
if ($t49) { break 1; }
$l2 = $l2 & 255;
break 3;
} while (false);
$l3 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t50 = __loadI328U((($l3 + 48) & 0xFFFFFFFF));
$t51 = __loadI328U((($l3 + 49) & 0xFFFFFFFF));
$t52 = __loadI328U((($l3 + 51) & 0xFFFFFFFF));
$t53 = __loadI328U((($l3 + 50) & 0xFFFFFFFF));
$t54 = __loadI328U((($l3 + 52) & 0xFFFFFFFF));
$t55 = __loadI328U((($l3 + 53) & 0xFFFFFFFF));
$t56 = __loadI328U((($l3 + 55) & 0xFFFFFFFF));
$t57 = __loadI328U((($l3 + 54) & 0xFFFFFFFF));
$t58 = __loadI328U((($l3 + 60) & 0xFFFFFFFF));
$t59 = __loadI328U((($l3 + 61) & 0xFFFFFFFF));
$t60 = __loadI328U((($l3 + 63) & 0xFFFFFFFF));
$t61 = __loadI328U((($l3 + 62) & 0xFFFFFFFF));
$t62 = __loadI328U((($l3 + 56) & 0xFFFFFFFF));
$t63 = __loadI328U((($l3 + 57) & 0xFFFFFFFF));
$t64 = __loadI328U((($l3 + 59) & 0xFFFFFFFF));
$t65 = __loadI328U((($l3 + 58) & 0xFFFFFFFF));
$t66 = __loadI328U((($l3 + 32) & 0xFFFFFFFF));
$t67 = __loadI328U((($l3 + 33) & 0xFFFFFFFF));
$t68 = __loadI328U((($l3 + 35) & 0xFFFFFFFF));
$t69 = __loadI328U((($l3 + 34) & 0xFFFFFFFF));
$t70 = __loadI328U((($l3 + 36) & 0xFFFFFFFF));
$t71 = __loadI328U((($l3 + 37) & 0xFFFFFFFF));
$t72 = __loadI328U((($l3 + 38) & 0xFFFFFFFF));
$t73 = __loadI328U((($l3 + 39) & 0xFFFFFFFF));
$t74 = __loadI328U((($l3 + 44) & 0xFFFFFFFF));
$t75 = __loadI328U((($l3 + 45) & 0xFFFFFFFF));
$t76 = __loadI328U((($l3 + 46) & 0xFFFFFFFF));
$t77 = __loadI328U((($l3 + 47) & 0xFFFFFFFF));
$t78 = __loadI328U((($l3 + 40) & 0xFFFFFFFF));
$t79 = __loadI328U((($l3 + 41) & 0xFFFFFFFF));
$t80 = __loadI328U((($l3 + 43) & 0xFFFFFFFF));
$t81 = __loadI328U((($l3 + 42) & 0xFFFFFFFF));
if (($addr = $l3 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t83 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 29) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t91 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 30) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
$l7 = (((((((((int)(($t50 === $l1))) | ((((int)(($t51 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t52 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t53 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t54 === $l1))) | ((((int)(($t55 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t56 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t57 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t58 === $l1))) | ((((int)(($t59 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t60 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t61 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t62 === $l1))) | ((((int)(($t63 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t64 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t65 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) << (48 & 63)) | ((((((((((int)(($t66 === $l1))) | ((((int)(($t67 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t68 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t69 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t70 === $l1))) | ((((int)(($t71 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t72 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t73 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t74 === $l1))) | ((((int)(($t75 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t76 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t77 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t78 === $l1))) | ((((int)(($t79 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t80 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t81 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (32 & 63))) | ((((((((((int)(($t82 === $l1))) | ((((int)(($t83 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t84 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t85 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t86 === $l1))) | ((((int)(($t87 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t88 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t89 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t90 === $l1))) | ((((int)(($t91 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t92 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t93 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t94 === $l1))) | ((((int)(($t95 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t96 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t97 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((int)(($t98 === $l1))) | ((((int)(($t99 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t100 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t101 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t102 === $l1))) | ((((int)(($t103 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t104 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t105 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t106 === $l1))) | ((((int)(($t107 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t108 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t109 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t110 === $l1))) | ((((int)(($t111 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t112 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t113 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t114 = ($l7 === 0);
if ($t114) { break 2; }
do {
$l16 = __add64((__ctz64($l7)), $l15);
$t115 = ($l16 === $l14);
if ($t115) { break 1; }
$l17 = (\is_int($v64 = $l16 - $l14) ? $v64 : __sub64($l16, $l14));
F2599::run($l11, $l10, $l5, $l13, $l8, $l14, $l17);
$l5 = (\is_int($v64 = $l17 + $l5) ? $v64 : __add64($l17, $l5));
} while (false);
F2644::run(($l4 + 120) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l14 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6));
$l7 = ((\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1))) & $l7;
continue 1;
}
} while (false);
$l15 = (\is_int($v64 = $l15 + 64) ? $v64 : __add64($l15, 64));
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ((($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l15;
$l1 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l15;
$t116 = ($l16 === $l7);
if ($t116) { break 2; }
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t117;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t118 = ($l3 !== $l2);
if ($t118) { continue 1; }
break;
}
do {
$t119 = ($l7 === $l14);
if ($t119) { break 1; }
$l7 = (\is_int($v64 = $l7 - $l14) ? $v64 : __sub64($l7, $l14));
F2599::run($l11, $l10, $l5, $l13, $l8, $l14, $l7);
$l5 = (\is_int($v64 = $l5 + $l7) ? $v64 : __add64($l5, $l7));
} while (false);
F2644::run(($l4 + 120) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6));
$l14 = $l15;
continue 2;
} while (false);
break;
}
$t120 = !(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t120) { break 1; }
F2599::run($l11, $l10, $l5, $l13, $l8, $l14, (\is_int($v64 = $l8 - $l14) ? $v64 : __sub64($l8, $l14)));
} while (false);
$l1 = 0;
} while (false);
__storeI32($l0, $l11);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l10);
__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
return;
} while (false);
F49::run(1398971555);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1398971555, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(549893764, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(549893764, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1398971555, 117);
throw new \RuntimeException('wasm trap: unreachable');
}
}
