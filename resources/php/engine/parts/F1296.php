<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1296 {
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l2 + 120) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t5;
$t6 = (($l8 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$l6 = 0;
$l11 = 0;
F78::run(($l5 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1)), 0, 1149189797);
__storeI64($l5 + 992, 0);
__storeI32($l5 + 988, 0);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1000, $t7);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l5 + 984, $t8);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l8 === $l11);
if ($t9) { break 2; }
do {
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI328S(((((($l7 < -6917529027641081856)) ? $l10 : $t10) + $l6) & 0xFFFFFFFF));
$t12 = (($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) < __s32(4294967232));
if ($t12) { break 1; }
F813::run(($l5 + 984) & 0xFFFFFFFF, $l11);
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F813::run(($l5 + 984) & 0xFFFFFFFF, $l8);
do {
do {
if (($addr = $l5 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
$l13 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$t14 = (($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
do {
$t15 = ((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
$l6 = 0;
if (($addr = $l5 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 4; }
$t18 = __loadI6432U($l5 + 984);
F85::run($t18);
break 4;
} while (false);
$l14 = 0.0;
do {
if (($addr = $l2 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t21;
} while (false);
$l11 = 0;
$l3 = $l3 - $l14;
$t22 = (((int)(($l3 > (0.0)))) === 0);
if ($t22) { break 2; }
$l3 = $l3 + (0.001);
if (($addr = $l5 + 984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t23;
$l15 = $l13;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
$t24 = !(($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t24) { break 3; }
do {
do {
do {
do {
$l7 = __add64(((\is_int($v64 = $l15 - $l11) ? $v64 : __sub64($l15, $l11))), 1);
$t25 = ($l7 === 0);
if ($t25) { break 1; }
$l7 = __add64(((($l7 >> 1) & 9223372036854775807)), $l11);
$t26 = !(($l7 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t26) { break 2; }
$t27 = __loadI64((($l6 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t27;
$t28 = (($l8 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t28) { break 3; }
F521::run($l5, $l10, 0, $l16, 1, 1149189797);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 976, $t29);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 968, $t30);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 960, $t31);
if (($addr = $l2 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 129) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 130) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = F1337::run($l1, $t32, ($l5 + 960) & 0xFFFFFFFF, $t33, $t34, $t35, $t36);
$t38 = ($t37 <= $l3);
if ($t38) { continue 5; }
$l15 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t39 = !(($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t39) { break 4; }
F45::run(574594898, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(574594898, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(574594898, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(574594898, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l11;
continue 1;
}
} while (false);
F45::run(574594898, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t40 = $l4 & 1;
if ($t40) { break 1; }
$t41 = ($l11 !== 0);
if ($t41) { break 1; }
$l6 = 0;
if (($addr = $l5 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 === 0);
if ($t43) { break 2; }
$t44 = __loadI6432U($l5 + 984);
F85::run($t44);
break 2;
} while (false);
do {
$l11 = (($l11 !== 0)) ? $l11 : 1;
$t45 = (($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t45) { break 1; }
$l6 = 0;
if (($addr = $l5 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 === 0);
if ($t47) { break 2; }
$t48 = __loadI6432U($l5 + 984);
F85::run($t48);
break 2;
} while (false);
do {
do {
$t49 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t49) { break 1; }
if (($addr = $l5 + 984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t50;
$t51 = __loadI64((($l6 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t51;
do {
if (($addr = $l5 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 === 0);
if ($t53) { break 1; }
F85::run($l6);
} while (false);
$t54 = (($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t54) { break 2; }
F521::run(($l5 + 48) & 0xFFFFFFFF, $l10, 0, $l7, 0, 1149189797);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t55;
__storeI64($l5 + 936, $l15);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t56;
__storeI64($l5 + 952, $l11);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t57;
__storeI64($l5 + 944, $l16);
__storeI64($l5 + 928, $l11);
__storeI64($l5 + 912, $l15);
__storeI64($l5 + 920, $l16);
do {
do {
$t58 = ($l11 > 0);
if ($t58) { break 1; }
$t59 = ($l11 !== -5764607523034234880);
if ($t59) { break 2; }
} while (false);
F73::run(($l5 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t60 = ($l11 < 1);
if ($t60) { break 1; }
F64::run(($l5 + 936) & 0xFFFFFFFF);
} while (false);
F521::run(($l5 + 24) & 0xFFFFFFFF, $l10, $l7, $l8, 0, 1149189797);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t61;
__storeI64($l5 + 888, $l8);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t62;
__storeI64($l5 + 904, $l11);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t63;
__storeI64($l5 + 896, $l7);
__storeI64($l5 + 880, $l11);
__storeI64($l5 + 864, $l8);
__storeI64($l5 + 872, $l7);
do {
do {
$t64 = ($l11 > 0);
if ($t64) { break 1; }
$t65 = ($l11 !== -5764607523034234880);
if ($t65) { break 2; }
} while (false);
F73::run(($l5 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t66 = ($l11 < 1);
if ($t66) { break 1; }
F64::run(($l5 + 888) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t67;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t68;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t69;
if (($addr = $l2 + 129) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t70;
if (($addr = $l2 + 130) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t71;
$t72 = F1337::run($l1, $l6, ($l5 + 912) & 0xFFFFFFFF, $l3, $l14, $l10, $l4);
$l17 = $t72;
$t73 = F1337::run($l1, $l6, ($l5 + 864) & 0xFFFFFFFF, $l3, $l14, $l10, $l4);
$l3 = $t73;
__copy($__bloodpdfEngineM, ($l5 + 512) & 0xFFFFFFFF, $l2, 352);
F1177::run(($l5 + 512) & 0xFFFFFFFF);
if (($addr = $l5 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 152, $t74);
if (($addr = $l5 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 144, $t75);
if (($addr = $l5 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 136, $t76);
do {
do {
if (($addr = $l5 + 512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t77;
$t78 = ($l6 > 7);
if ($t78) { break 1; }
$t79 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 180;
if ($t79) { break 2; }
} while (false);
F1183::run(($l5 + 512) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 512, 0);
if (($addr = $l5 + 129) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 513, $t80);
if (($addr = $l5 + 137) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 521, $t81);
if (($addr = $l5 + 145) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 529, $t82);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 536, $t83);
__storeI64($l5 + 784, 0);
__storeF64($l5 + 704, $l17);
__copy($__bloodpdfEngineM, ($l5 + 160) & 0xFFFFFFFF, $l2, 352);
F1177::run(($l5 + 160) & 0xFFFFFFFF);
if (($addr = $l5 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 121, $t84);
if (($addr = $l5 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 113, $t85);
if (($addr = $l5 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 105, $t86);
do {
do {
if (($addr = $l5 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t87;
$t88 = ($l2 > 7);
if ($t88) { break 1; }
$t89 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 180;
if ($t89) { break 2; }
} while (false);
F1183::run(($l5 + 160) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 160, 0);
if (($addr = $l5 + 98) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 161, $t90);
if (($addr = $l5 + 106) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 169, $t91);
if (($addr = $l5 + 114) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 177, $t92);
if (($addr = $l5 + 121) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 184, $t93);
__storeI64($l5 + 424, 0);
__storeF64($l5 + 352, $l3);
__copy($__bloodpdfEngineM, $l9, ($l5 + 512) & 0xFFFFFFFF, 352);
__copy($__bloodpdfEngineM, ($l0 + 360) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, 352);
$l6 = 1;
break 3;
} while (false);
F48::run(574594898, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(574594898, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 1008) & 0xFFFFFFFF;
}
}
