<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F641 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
F78::run($l3, 0, 0, 0, 24, 1, 0, 2426699135);
__storeI64($l3 + 344, 0);
__storeI32($l3 + 340, 0);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 352, $t3);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l3 + 336, $t4);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
__storeI64($l3 + 280, $l4);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 264, $t6);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 272, $t7);
do {
do {
$t8 = ($l4 > 0);
if ($t8) { break 1; }
$t9 = ($l4 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l3 + 264) & 0xFFFFFFFF);
} while (false);
$t10 = F74::run(($l3 + 336) & 0xFFFFFFFF, 24, 2426699135);
$l2 = $t10;
if (($addr = $l3 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t11);
if (($addr = $l3 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t12);
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t13);
if (($addr = $l3 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t14);
if (($addr = $l3 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t15);
if (($addr = $l3 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t16);
break 2;
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t18;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t20 = __loadI328S((($l5) ? $l2 : $t19));
$l9 = $t20;
$t21 = F2671::run($l1, 0, $l8, $l2, (int)(($l6 === 1)), $l9);
$l4 = $t21;
$t22 = ($l4 !== $l8);
if ($t22) { break 1; }
F78::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, 1, 0, 2426699135);
__storeI64($l3 + 320, 0);
__storeI32($l3 + 316, 0);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 328, $t23);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l3 + 312, $t24);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
__storeI64($l3 + 256, $l4);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 240, $t26);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 248, $t27);
do {
do {
$t28 = ($l4 > 0);
if ($t28) { break 1; }
$t29 = ($l4 !== -5764607523034234880);
if ($t29) { break 2; }
} while (false);
F73::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$t30 = F74::run(($l3 + 312) & 0xFFFFFFFF, 24, 2426699135);
$l2 = $t30;
if (($addr = $l3 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t31);
if (($addr = $l3 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t32);
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t33);
if (($addr = $l3 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t34);
if (($addr = $l3 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t35);
if (($addr = $l3 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t36);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t37 = ($l6 !== 1);
if ($t37) { break 1; }
do {
$t38 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < __s32(0));
if ($t38) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $t39;
do {
do {
do {
$l11 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l7 = (\is_int($v64 = $l8 - $l11) ? $v64 : __sub64($l8, $l11));
$t40 = (($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN));
if ($t40) { break 1; }
$t41 = (($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t41) { break 10; }
$t42 = F2374::run(($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l9);
$l7 = (\is_int($v64 = $t42 + 2) ? $v64 : __add64($t42, 2));
$t43 = (((int)(($l7 === 0))) === 0);
if ($t43) { break 2; }
$l7 = 0;
$l2 = 0;
break 3;
} while (false);
$l7 = (((31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 8 : 4;
} while (false);
F78::run(($l3 + 144) & 0xFFFFFFFF, 0, 0, 0, 24, $l7, 0, 1562390989);
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t44;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t45;
} while (false);
__storeI64($l3 + 376, $l7);
__storeI64($l3 + 368, 0);
__storeI32($l3 + 364, 0);
__storeI32($l3 + 360, $l2);
$t46 = (($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t46) { break 3; }
F642::run(($l3 + 120) & 0xFFFFFFFF, $l10, $l4, 1562390989);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t47;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t48;
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t49;
$t50 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t50;
__storeI64($l2 + 16, $l6);
__storeI64($l2 + 8, $l7);
__storeI64($l2, $l4);
do {
$t51 = ((63 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t51) { break 1; }
$l7 = $l11;
break 9;
} while (false);
$l12 = (\is_int($v64 = $l8 + -64) ? $v64 : __add64($l8, -64));
$l5 = $l9 & 255;
$l7 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = (($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t52) { break 9; }
$l2 = ($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t53 = __loadI328U((($l2 + 48) & 0xFFFFFFFF));
$t54 = __loadI328U((($l2 + 49) & 0xFFFFFFFF));
$t55 = __loadI328U((($l2 + 51) & 0xFFFFFFFF));
$t56 = __loadI328U((($l2 + 50) & 0xFFFFFFFF));
$t57 = __loadI328U((($l2 + 52) & 0xFFFFFFFF));
$t58 = __loadI328U((($l2 + 53) & 0xFFFFFFFF));
$t59 = __loadI328U((($l2 + 55) & 0xFFFFFFFF));
$t60 = __loadI328U((($l2 + 54) & 0xFFFFFFFF));
$t61 = __loadI328U((($l2 + 60) & 0xFFFFFFFF));
$t62 = __loadI328U((($l2 + 61) & 0xFFFFFFFF));
$t63 = __loadI328U((($l2 + 63) & 0xFFFFFFFF));
$t64 = __loadI328U((($l2 + 62) & 0xFFFFFFFF));
$t65 = __loadI328U((($l2 + 56) & 0xFFFFFFFF));
$t66 = __loadI328U((($l2 + 57) & 0xFFFFFFFF));
$t67 = __loadI328U((($l2 + 59) & 0xFFFFFFFF));
$t68 = __loadI328U((($l2 + 58) & 0xFFFFFFFF));
$t69 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$t70 = __loadI328U((($l2 + 33) & 0xFFFFFFFF));
$t71 = __loadI328U((($l2 + 35) & 0xFFFFFFFF));
$t72 = __loadI328U((($l2 + 34) & 0xFFFFFFFF));
$t73 = __loadI328U((($l2 + 36) & 0xFFFFFFFF));
$t74 = __loadI328U((($l2 + 37) & 0xFFFFFFFF));
$t75 = __loadI328U((($l2 + 38) & 0xFFFFFFFF));
$t76 = __loadI328U((($l2 + 39) & 0xFFFFFFFF));
$t77 = __loadI328U((($l2 + 44) & 0xFFFFFFFF));
$t78 = __loadI328U((($l2 + 45) & 0xFFFFFFFF));
$t79 = __loadI328U((($l2 + 46) & 0xFFFFFFFF));
$t80 = __loadI328U((($l2 + 47) & 0xFFFFFFFF));
$t81 = __loadI328U((($l2 + 40) & 0xFFFFFFFF));
$t82 = __loadI328U((($l2 + 41) & 0xFFFFFFFF));
$t83 = __loadI328U((($l2 + 43) & 0xFFFFFFFF));
$t84 = __loadI328U((($l2 + 42) & 0xFFFFFFFF));
if (($addr = $l2 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t91 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 29) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 30) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t115 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$l4 = (((((((((int)(($t53 === $l5))) | ((((int)(($t54 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t55 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t56 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t57 === $l5))) | ((((int)(($t58 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t59 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t60 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t61 === $l5))) | ((((int)(($t62 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t63 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t64 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t65 === $l5))) | ((((int)(($t66 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t67 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t68 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) << (48 & 63)) | ((((((((((int)(($t69 === $l5))) | ((((int)(($t70 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t71 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t72 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t73 === $l5))) | ((((int)(($t74 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t75 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t76 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t77 === $l5))) | ((((int)(($t78 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t79 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t80 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t81 === $l5))) | ((((int)(($t82 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t83 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t84 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (32 & 63))) | ((((((((((int)(($t85 === $l5))) | ((((int)(($t86 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t87 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t88 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t89 === $l5))) | ((((int)(($t90 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t91 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t92 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t93 === $l5))) | ((((int)(($t94 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t95 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t96 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t97 === $l5))) | ((((int)(($t98 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t99 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t100 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((int)(($t101 === $l5))) | ((((int)(($t102 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t103 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t104 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t105 === $l5))) | ((((int)(($t106 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t107 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t108 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t109 === $l5))) | ((((int)(($t110 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t111 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t112 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t113 === $l5))) | ((((int)(($t114 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t115 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t116 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l4 === 0);
if ($t117) { break 2; }
$l6 = __add64((__ctz64($l4)), $l11);
$t118 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t118) { break 7; }
$t119 = (($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t119) { break 7; }
F642::run(($l3 + 96) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l6 - $l7) ? $v64 : __sub64($l6, $l7)), 1562390989);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t120;
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t121;
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t122;
$t123 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t123;
__storeI64($l2 + 16, $l14);
__storeI64($l2 + 8, $l13);
__storeI64($l2, $l7);
$l7 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l4 = ((\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1))) & $l4;
continue 1;
}
} while (false);
$l11 = (\is_int($v64 = $l11 + 64) ? $v64 : __add64($l11, 64));
continue 1;
}
} while (false);
F49::run(781195494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t124;
F78::run(($l3 + 216) & 0xFFFFFFFF, 0, 0, 0, 24, (((31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 8 : 4, 0, 2426699135);
__storeI64($l3 + 296, 0);
__storeI32($l3 + 292, 0);
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 304, $t125);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l3 + 288, $t126);
$t127 = (($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t127) { break 3; }
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $l5;
F642::run(($l3 + 192) & 0xFFFFFFFF, $l10, $l4, 2426699135);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t128;
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t129;
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t130;
$t131 = F74::run(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135);
$l5 = $t131;
__storeI64($l5 + 16, $l14);
__storeI64($l5 + 8, $l13);
__storeI64($l5, $l7);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l4 + $l6) ? $v64 : __add64($l4, $l6));
$t132 = F2671::run($l1, $l7, $l8, $l2, 0, $l9);
$l4 = $t132;
$t133 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t133) { break 5; }
$t134 = (($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t134) { break 5; }
F642::run(($l3 + 168) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l7) ? $v64 : __sub64($l4, $l7)), 2426699135);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t135;
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t136;
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t137;
$t138 = F74::run(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135);
$l5 = $t138;
__storeI64($l5 + 16, $l14);
__storeI64($l5 + 8, $l13);
__storeI64($l5, $l7);
$t139 = ($l4 !== $l8);
if ($t139) { continue 1; }
break;
}
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t140);
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t141);
if (($addr = $l3 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t142);
break 7;
} while (false);
F48::run(781195494, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(781195494, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1213349567, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1213349567, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(781195494, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t143 = !(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t143) { break 2; }
$t144 = F2672::run($l1, $l11, $l8, $l9);
$l4 = $t144;
$t145 = !(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t145) { break 2; }
$t146 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t146) { break 4; }
F642::run(($l3 + 48) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l7) ? $v64 : __sub64($l4, $l7)), 1562390989);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t147;
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t148;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t149;
$t150 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t150;
__storeI64($l2 + 16, $l13);
__storeI64($l2 + 8, $l6);
__storeI64($l2, $l7);
$l11 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l7 = $l11;
continue 1;
}
} while (false);
do {
$t151 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t151) { break 1; }
F48::run(781195494, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F642::run(($l3 + 72) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l7) ? $v64 : __sub64($l8, $l7)), 1562390989);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t152;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t153;
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t154;
$t155 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t155;
__storeI64($l2 + 16, $l6);
__storeI64($l2 + 8, $l7);
__storeI64($l2, $l4);
if (($addr = $l3 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t156);
if (($addr = $l3 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t157);
if (($addr = $l3 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t158);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 384) & 0xFFFFFFFF;
return;
} while (false);
F48::run(781195494, 153);
throw new \RuntimeException('wasm trap: unreachable');
}
}
