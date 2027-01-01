<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F296 {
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
$l4 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F297::run(($l4 + 464) & 0xFFFFFFFF, $l1, $l3, $l2);
do {
do {
if (($addr = $l4 + 464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
__storeI328($l0 + 16, 0);
__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ((($l4 + 464) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 96);
__storeI328($l0, 0);
__storeI328($l0 + 8, 1);
break 2;
} while (false);
F298::run(($l4 + 432) & 0xFFFFFFFF, $l1, $l3);
do {
if (($addr = $l4 + 432) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
__storeI328($l0 + 16, 1);
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t4);
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t5);
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t6);
__storeI328($l0 + 8, 1);
__storeI328($l0, 0);
break 2;
} while (false);
F65::run(($l4 + 24) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
__storeI64($l4 + 424, $l5);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
__storeI64($l4 + 416, $l6);
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 412, $t9);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
__storeI32($l4 + 408, $l3);
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$t11 = ((4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__storeI328($l0 + 8, 0);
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
$t13 = ($l6 === 5);
if ($t13) { break 1; }
$t14 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 408) & 0xFFFFFFFF) : $l3) + 5) & 0xFFFFFFFF));
$t15 = (($t14 >= 0x80000000 ? $t14 - 0x100000000 : $t14) <= __s32(4294967231));
if ($t15) { break 2; }
} while (false);
__storeI64($l4 + 64, -5764607523034234880);
__storeI64($l4 + 56, 5);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, ($l7) ? (($l4 + 408) & 0xFFFFFFFF) : $l3);
do {
$t16 = F299::run(($l4 + 48) & 0xFFFFFFFF, 1225784);
$t17 = $t16 & 1;
if ($t17) { break 1; }
do {
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__storeI328($l0 + 8, 0);
break 15;
} while (false);
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
$t22 = F300::run(($l4 + 408) & 0xFFFFFFFF);
$l8 = $t22;
F301::run(($l4 + 304) & 0xFFFFFFFF, $l1, $l8, ($l4 + 408) & 0xFFFFFFFF, $l2);
do {
if (($addr = $l4 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
do {
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ($l4 + 312) & 0xFFFFFFFF, 96);
__storeI328($l0, 0);
__storeI328($l0 + 8, 1);
break 15;
} while (false);
F302::run(($l4 + 720) & 0xFFFFFFFF, $l2, ($l4 + 408) & 0xFFFFFFFF);
if (($addr = $l4 + 720) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = $t27;
if ($t28) { break 8; }
if (($addr = $l4 + 728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t29;
__copy($__bloodpdfEngineM, ($l4 + 568) & 0xFFFFFFFF, ($l4 + 729) & 0xFFFFFFFF, 103);
do {
$t30 = $l3;
if ($t30) { break 1; }
$l9 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
__copy($__bloodpdfEngineM, ($l4 + 208) & 0xFFFFFFFF, ($l4 + 575) & 0xFFFFFFFF, 96);
do {
if (($addr = $l4 + 296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
do {
if (($addr = $l4 + 299) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = $t33;
if ($t34) { break 1; }
if (($addr = $l4 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t35;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t36;
F303::run(($l4 + 720) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l3, $l5);
do {
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 === 0);
if ($t38) { break 1; }
F85::run($l3);
} while (false);
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 224, $t39);
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 216, $t40);
if (($addr = $l4 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 208, $t41);
__storeI328($l4 + 299, 1);
} while (false);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t42;
$t43 = ($l5 === 0);
if ($t43) { break 1; }
if (($addr = $l4 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$t45 = $t44 & 1;
if ($t45) { break 1; }
$l3 = ($l4 + 232) & 0xFFFFFFFF;
if (($addr = $l4 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t46;
F303::run(($l4 + 568) & 0xFFFFFFFF, $l2, $l5);
do {
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 === 0);
if ($t48) { break 1; }
F85::run($l2);
} while (false);
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t49);
if (($addr = $l4 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t50);
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t51);
__storeI328($l4 + 300, 1);
} while (false);
do {
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t52;
$t53 = (($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t53) { break 1; }
$l3 = ((($l4 + 72) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t54);
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t55);
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t56);
do {
do {
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t57;
$t58 = ($l5 > 0);
if ($t58) { break 1; }
$t59 = ($l5 !== -5764607523034234880);
if ($t59) { break 2; }
} while (false);
F73::run($l3);
} while (false);
do {
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 < 1);
if ($t61) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 72, 1);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $l9 + $t62) ? $v64 : __add64($l9, $t62));
$t63 = (($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t63) { break 4; }
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $l5 + $t64) ? $v64 : __add64($l5, $t64));
$t65 = (($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t65) { break 5; }
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (\is_int($v64 = $l6 + $t66) ? $v64 : __add64($l6, $t66));
$t67 = (($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t67) { break 6; }
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t68;
$t69 = ($l12 === 0);
if ($t69) { break 7; }
$t70 = (($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t70) { break 7; }
$l2 = ($l1 + 48) & 0xFFFFFFFF;
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t71;
$l3 = ($l7 + 144) & 0xFFFFFFFF;
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t72;
$l13 = 0;
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t73;
$l6 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t74 = (((int)(($l6 === 0))) === 0);
if ($t74) { break 1; }
$l13 = $l14;
break 13;
} while (false);
do {
$t75 = !(($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t75) { break 1; }
$l15 = (\is_int($v64 = $l5 + $l11) ? $v64 : __add64($l5, $l11));
$t76 = (($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t76) { break 10; }
$t77 = !(($l10 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t77) { break 13; }
} while (false);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (\is_int($v64 = $l5 - $t78) ? $v64 : __sub64($l5, $t78));
$t79 = (($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t79) { break 10; }
__storeI64($l1 + 72, $l15);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l3 = ($l3 + 152) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l5 = $l15;
continue 1;
}
} while (false);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 < 1);
if ($t81) { break 11; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
break 11;
} while (false);
do {
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 105) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 103);
break 11;
} while (false);
F52::run(2118311486, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F304::run(($l4 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
F45::run(180054727, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l4 + 728) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t84);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t85);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t86);
do {
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 < 1);
if ($t88) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
break 6;
} while (false);
do {
$t89 = ($l13 === 0);
if ($t89) { break 1; }
$l6 = (\is_int($v64 = $l14 - $l13) ? $v64 : __sub64($l14, $l13));
$t90 = (($l14 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t90) { break 4; }
F78::run($l4, 0, 0, 0, 152, (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1)), 0, 360109455);
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t91;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t92;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t93;
__storeI64($l2 + 16, 0);
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
__storeI64($l4 + 880, 0);
__storeI32($l4 + 876, 0);
__storeI64($l4 + 888, $l12);
__storeI6432($l4 + 872, $l6);
$l6 = $l14;
$l3 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l6 === 0);
if ($t94) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 720) & 0xFFFFFFFF, $l3, 152);
do {
$t95 = ($l15 !== 0);
if ($t95) { break 1; }
F305::run(($l4 + 720) & 0xFFFFFFFF);
} while (false);
do {
do {
$t96 = ($l13 === 0);
if ($t96) { break 1; }
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
F306::run(($l4 + 720) & 0xFFFFFFFF);
break 2;
} while (false);
$t97 = F74::run(($l4 + 872) & 0xFFFFFFFF, 152, 360109455);
__copy($__bloodpdfEngineM, $t97, ($l4 + 720) & 0xFFFFFFFF, 152);
$l13 = 0;
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l3 = ($l3 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t98 = __loadI64(0 + 1298456);
$l6 = $t98;
$l13 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1)))) | ($l6 & -4294967296));
F307::run($l7, ($l7) ? ((($l15 === 0)) ? $l14 : 0) : $l14, $l15);
__storeI6432(0 + 1298456, $l6);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F307::run($t99, $t100, $t101);
if (($addr = $l4 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t102);
if (($addr = $l4 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t103);
if (($addr = $l4 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t104);
} while (false);
$l6 = (\is_int($v64 = $l5 + $l11) ? $v64 : __add64($l5, $l11));
$t105 = (($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t105) { break 4; }
__storeI64($l1 + 72, $l6);
F308::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 0);
__storeI64($l4 + 712, $l11);
__storeI64($l4 + 704, $l9);
__storeI64($l4 + 696, $l8);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 688, $t106);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 680, $t107);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 672, $t108);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 664, $t109);
$t110 = F74::run($l2, 152, 360109455);
__copy($__bloodpdfEngineM, $t110, ($l4 + 568) & 0xFFFFFFFF, 152);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
$l3 = 0;
} while (false);
__storeI328($l0 + 16, $l3);
__storeI328($l0 + 8, 1);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, ($l0 + 17) & 0xFFFFFFFF, ($l4 + 105) & 0xFFFFFFFF, 103);
break 3;
} while (false);
F45::run(180054727, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 896) & 0xFFFFFFFF;
}
}
