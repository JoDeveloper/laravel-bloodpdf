<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1494 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l45 = 0;
$l19 = ($__bloodpdfEngineG0 - 880) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t0;
$l21 = (($l13 === 0)) ? $l20 : $l13;
$l22 = (((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : 1;
$l23 = (((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : 1;
$l24 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l25 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l26 = (int)(($l25 < $l14));
$l27 = ($l2 & 0xFFFFFFFF);
$l28 = 0;
$l29 = $l14;
$l30 = 0;
$l31 = $l20;
$l32 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = (($l29 > $l25)) ? $l29 : $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === $l4);
if ($t1) { break 3; }
$l34 = ($l2 & 0xFFFFFFFF);
$l28 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l2 = $l28;
$l34 = ($l3 + (($l34 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l34 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { continue 1; }
break;
}
if (($addr = $l34 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t4;
$t5 = ($l34 >= $l27);
if ($t5) { break 7; }
do {
$l34 = ($l1 + ((($l34 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI64((($l34 + 2208) & 0xFFFFFFFF));
$l2 = $t6;
$t7 = __loadI64((($l34 + 2200) & 0xFFFFFFFF));
$l35 = (int)(($l2 < -6917529027641081856));
$l36 = ($l35) ? (((($l2 >> 56) & 255)) & 31) : $t7;
$t8 = ($l36 === 0);
if ($t8) { break 1; }
$l37 = ($l34 + 2192) & 0xFFFFFFFF;
$l38 = ($l36 & 0xFFFFFFFF);
$l2 = $l6;
$l34 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l2 === 0);
if ($t9) { break 2; }
do {
$t10 = __loadI64((($l34 + 16) & 0xFFFFFFFF));
$l21 = $t10;
$t11 = __loadI64((($l34 + 8) & 0xFFFFFFFF));
$l39 = (int)(($l21 < -6917529027641081856));
$t12 = ((($l39) ? (((($l21 >> 56) & 255)) & 31) : $t11) !== $l36);
if ($t12) { break 1; }
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l37) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = F21::run(($l39) ? $l34 : $t13, ($l35) ? $l37 : $t14, $l38);
$t16 = ($t15 === 0);
if ($t16) { continue 5; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l34 = ($l34 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t17 = $l26;
if ($t17) { break 7; }
$l31 = (($l24 > $l31)) ? $l24 : $l31;
$l29 = $l33;
continue 2;
} while (false);
do {
$l39 = ($l34 + 424) & 0xFFFFFFFF;
$t18 = F1521::run($l39);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 1; }
F1523::run(($l19 + 152) & 0xFFFFFFFF, $l39, $l22, $l7, $l8);
if (($addr = $l19 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t20;
if (($addr = $l19 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
$t22 = (int)(($l21 < 0));
$l21 = (\is_int($v64 = $l2 + $l21) ? $v64 : __add64($l2, $l21));
$t23 = ($t22 !== ((int)(($l21 < $l2))));
if ($t23) { break 6; }
$l31 = (($l21 > $l31)) ? $l21 : $l31;
$l32 = (($l2 < $l32)) ? $l2 : $l32;
} while (false);
$l34 = ($l34 + 512) & 0xFFFFFFFF;
$t24 = F1521::run($l34);
$t25 = (($t24 & 1) === 0);
if ($t25) { continue 1; }
break;
}
F1523::run(($l19 + 136) & 0xFFFFFFFF, $l34, $l23, $l9, $l10);
if (($addr = $l19 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t26;
if (($addr = $l19 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t27;
$t28 = (int)(($l21 < 0));
$l21 = (\is_int($v64 = $l2 + $l21) ? $v64 : __add64($l2, $l21));
$t29 = ($t28 !== ((int)(($l21 < $l2))));
if ($t29) { break 3; }
$l29 = (($l21 > $l29)) ? $l21 : $l29;
$l30 = (($l2 < $l30)) ? $l2 : $l30;
continue 2;
} while (false);
break;
}
do {
$t30 = ($l32 === (PHP_INT_MIN));
if ($t30) { break 1; }
do {
$t31 = ($l30 === (PHP_INT_MIN));
if ($t31) { break 1; }
$t32 = ($l32 === 0);
if ($t32) { break 7; }
__storeI64($l19 + 872, 0);
__storeI64($l19 + 864, 0);
__storeI64($l19 + 856, 0);
__storeI64($l19 + 832, 0);
__storeI64($l19 + 840, 0);
__storeI64($l19 + 848, 0);
$l2 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t33 = ($l2 !== 0);
if ($t33) { break 1; }
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t34;
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t35;
$l34 = $l37;
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t36;
$l39 = $l35;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l20 === 0);
if ($t37) { break 2; }
F1872::run(($l19 + 856) & 0xFFFFFFFF, $l34);
$t38 = ($l2 === 0);
if ($t38) { break 5; }
if (($addr = $l39) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
F962::run(($l19 + 832) & 0xFFFFFFFF, $t39);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l34 = ($l34 + 64) & 0xFFFFFFFF;
$l39 = ($l39 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
continue 1;
}
} while (false);
do {
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 1; }
F85::run($l37);
} while (false);
if (($addr = $l19 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t42);
if (($addr = $l19 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t43);
if (($addr = $l19 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t44);
do {
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 === 0);
if ($t46) { break 1; }
F85::run($l35);
} while (false);
if (($addr = $l19 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t47);
if (($addr = $l19 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t48);
if (($addr = $l19 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t49);
break 10;
} while (false);
F1871::run(($l19 + 568) & 0xFFFFFFFF, $l2, $l13, $l11, $l12);
F1872::run(($l19 + 856) & 0xFFFFFFFF, ($l19 + 568) & 0xFFFFFFFF);
F962::run(($l19 + 832) & 0xFFFFFFFF, 0);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
continue 1;
}
} while (false);
F48::run(818161453, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(818161453, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l33 = (\is_int($v64 = 0 - $l32) ? $v64 : __sub64(0, $l32));
$l2 = (\is_int($v64 = $l31 + $l33) ? $v64 : __add64($l31, $l33));
$t50 = (((int)(($l33 < 0))) !== ((int)(($l2 < $l31))));
if ($t50) { break 1; }
$l30 = (\is_int($v64 = 0 - $l30) ? $v64 : __sub64(0, $l30));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t51;
$t52 = !(($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t52) { break 2; }
F1871::run(($l19 + 504) & 0xFFFFFFFF, (\is_int($v64 = $l21 + $l32) ? $v64 : __add64($l21, $l32)), $l13, $l11, $l12);
F1872::run($l16, ($l19 + 504) & 0xFFFFFFFF);
F962::run($l17, 0);
continue 1;
}
} while (false);
do {
$l24 = (\is_int($v64 = $l29 + $l30) ? $v64 : __add64($l29, $l30));
$t53 = (((int)(($l30 < 0))) !== ((int)(($l24 < $l29))));
if ($t53) { break 1; }
__storeI64($l19 + 824, 0);
__storeI64($l19 + 816, 0);
__storeI64($l19 + 808, 0);
__storeI64($l19 + 784, 0);
__storeI64($l19 + 792, 0);
__storeI64($l19 + 800, 0);
__storeI64($l19 + 760, 0);
__storeI64($l19 + 768, 0);
__storeI64($l19 + 776, 0);
$l35 = 1;
do {
do {
$l34 = $l15 & 255;
$t54 = ($l34 === 1);
if ($t54) { break 1; }
$l35 = (int)(($l34 === 3));
$l39 = 1;
$t55 = ($l34 === 2);
if ($t55) { break 2; }
} while (false);
$l39 = (int)(($l34 === 3));
} while (false);
$l31 = (\is_int($v64 = $l13 - $l32) ? $v64 : __sub64($l13, $l32));
$l40 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
$l32 = (\is_int($v64 = $l14 + $l30) ? $v64 : __add64($l14, $l30));
$l41 = (int)((($l32 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)));
$l14 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$l42 = (int)(($l14 === 0));
$l2 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ($l3 + (((($l2 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t56 = ($l4 === $l2);
if ($t56) { break 3; }
$l37 = ($l19 + 784) & 0xFFFFFFFF;
do {
do {
$t57 = __loadI328U((($l34 + 12) & 0xFFFFFFFF));
$t58 = $t57;
if ($t58) { break 1; }
$t59 = __loadI32((($l34 + 4) & 0xFFFFFFFF));
$l26 = $t59;
$t60 = ($l26 >= $l27);
if ($t60) { break 19; }
do {
$l37 = ($l1 + ((($l26 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t61 = __loadI64((($l37 + 2208) & 0xFFFFFFFF));
$l36 = $t61;
$t62 = __loadI64((($l37 + 2200) & 0xFFFFFFFF));
$l38 = (int)(($l36 < -6917529027641081856));
$l20 = ($l38) ? (((($l36 >> 56) & 255)) & 31) : $t62;
$t63 = ($l20 === 0);
if ($t63) { break 1; }
$l43 = ($l37 + 2192) & 0xFFFFFFFF;
$l44 = ($l20 & 0xFFFFFFFF);
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t64;
$l36 = $l6;
$l37 = $l5;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l36 === 0);
if ($t65) { break 2; }
do {
$t66 = __loadI64((($l37 + 16) & 0xFFFFFFFF));
$l28 = $t66;
$t67 = __loadI64((($l37 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l28 < -6917529027641081856));
$t68 = ((($l15) ? (((($l28 >> 56) & 255)) & 31) : $t67) !== $l20);
if ($t68) { break 1; }
if (($addr = $l37) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t71 = F21::run(($l15) ? $l37 : $t69, ($l38) ? $l43 : $t70, $l44);
$t72 = ($t71 === 0);
if ($t72) { break 4; }
} while (false);
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
$l37 = ($l37 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t73 = ($l41 === 0);
if ($t73) { break 2; }
F45::run(818161453, 460);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l37 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t74;
$l20 = (\is_int($v64 = $l29 + $l30) ? $v64 : __add64($l29, $l30));
$t75 = (($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t75) { break 25; }
if (($addr = $l37 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t76;
$l36 = (\is_int($v64 = $l28 + $l33) ? $v64 : __add64($l28, $l33));
$t77 = (($l36 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t77) { break 20; }
if (($addr = $l37 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t78;
$l28 = (\is_int($v64 = $l25 - $l28) ? $v64 : __sub64($l25, $l28));
$t79 = (($l25 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t79) { break 19; }
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
$t80 = ($l28 === 0);
if ($t80) { break 18; }
if (($addr = $l37 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t81;
$l29 = (\is_int($v64 = $l25 - $l29) ? $v64 : __sub64($l25, $l29));
$t82 = (($l25 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t82) { break 17; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$t83 = ($l29 === 0);
if ($t83) { break 16; }
$l25 = (\is_int($v64 = $l36 + $l28) ? $v64 : __add64($l36, $l28));
$t84 = (($l25 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t84) { break 15; }
do {
$t85 = !(($l21 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t85) { break 1; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t87;
$t88 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $t86, $l21, $l25, $l24, $l24, $l33, $l13, $l11, $l12);
$l21 = $t88;
} while (false);
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l36, $l29, $l28);
$l25 = (\is_int($v64 = $l20 + $l29) ? $v64 : __add64($l20, $l29));
$t89 = (($l25 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t89) { break 14; }
__storeI328($l19 + 496, 0);
__storeI32($l19 + 492, $l26);
__storeI32($l19 + 488, $l45);
__storeI64($l19 + 480, $l29);
__storeI64($l19 + 472, $l20);
__storeI64($l19 + 464, $l28);
__storeI64($l19 + 456, $l36);
__storeI64($l19 + 448, $l2);
if (($addr = $l34 + 13) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l19 + 497, $t90);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN))) ? $l25 : $l24;
$l34 = ($l19 + 448) & 0xFFFFFFFF;
break 6;
} while (false);
do {
$t91 = (($l31 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t91) { break 1; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t93;
$t94 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $t92, $l21, $l40, $l24, $l24, $l33, $l13, $l11, $l12);
$l21 = $t94;
} while (false);
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l32, $l31, 1, 1);
$t95 = $l42;
if ($t95) { break 12; }
__storeI328($l19 + 440, 0);
__storeI32($l19 + 436, $l26);
__storeI32($l19 + 432, $l45);
__storeI64($l19 + 424, 1);
__storeI64($l19 + 416, $l32);
__storeI64($l19 + 408, 1);
__storeI64($l19 + 400, $l31);
__storeI64($l19 + 392, $l2);
if (($addr = $l34 + 13) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l19 + 441, $t96);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l24;
$l34 = ($l19 + 392) & 0xFFFFFFFF;
break 5;
} while (false);
$l15 = ($l37 + 424) & 0xFFFFFFFF;
$t97 = F1521::run($l15);
$l38 = $t97;
$l43 = ($l37 + 512) & 0xFFFFFFFF;
$t98 = F1521::run($l43);
$l37 = $t98;
do {
$t99 = (($l38 & 1) === 0);
if ($t99) { break 1; }
$t100 = $l37 & 1;
if ($t100) { break 3; }
} while (false);
$l37 = ((($l35) ? $l38 : $l37) & 1) ? (($l19 + 760) & 0xFFFFFFFF) : (($l19 + 784) & 0xFFFFFFFF);
} while (false);
$t101 = F74::run($l37, 24, 1636322907);
$l37 = $t101;
__storeI64($l37 + 16, $l2);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 8, $t102);
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37, $t103);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l34 = ($l34 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t104;
F1523::run(($l19 + 120) & 0xFFFFFFFF, $l15, $l22, $l7, $l8);
if (($addr = $l19 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t105;
if (($addr = $l19 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t106;
F1523::run(($l19 + 104) & 0xFFFFFFFF, $l43, $l23, $l9, $l10);
$l36 = (\is_int($v64 = $l20 + $l33) ? $v64 : __add64($l20, $l33));
$t107 = (((int)(($l33 < 0))) !== ((int)(($l36 < $l20))));
if ($t107) { break 7; }
if (($addr = $l19 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t108;
$l20 = (\is_int($v64 = $l29 + $l30) ? $v64 : __add64($l29, $l30));
$t109 = (((int)(($l30 < 0))) !== ((int)(($l20 < $l29))));
if ($t109) { break 6; }
$l25 = (\is_int($v64 = $l36 + $l28) ? $v64 : __add64($l36, $l28));
$t110 = (($l25 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t110) { break 5; }
if (($addr = $l19 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t111;
do {
$t112 = !(($l21 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t112) { break 1; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t114;
$t115 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $t113, $l21, $l25, $l24, $l24, $l33, $l13, $l11, $l12);
$l21 = $t115;
} while (false);
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l36, $l29, $l28);
$l25 = (\is_int($v64 = $l20 + $l29) ? $v64 : __add64($l20, $l29));
$t116 = (($l25 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t116) { break 4; }
__storeI328($l19 + 384, 0);
__storeI32($l19 + 380, $l26);
__storeI32($l19 + 376, $l37);
__storeI64($l19 + 352, $l28);
__storeI64($l19 + 344, $l36);
__storeI64($l19 + 336, $l2);
if (($addr = $l34 + 13) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l19 + 385, $t117);
__storeI64($l19 + 360, $l20);
__storeI64($l19 + 368, $l29);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN))) ? $l25 : $l24;
$l34 = ($l19 + 336) & 0xFFFFFFFF;
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
F1875::run($l18, $l34);
continue 2;
} while (false);
break;
}
__fill($__bloodpdfEngineM, ($l19 + 632) & 0xFFFFFFFF, 0, 128);
if (($addr = $l19 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t118;
if (($addr = $l19 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t119;
$l31 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t120 = ($l31 === $l14);
if ($t120) { break 1; }
$l34 = ($l5 + (__mul32((($l31 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l34 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t121;
$t122 = ($l37 < $l27);
if ($t122) { break 2; }
F48::run(818161453, 658);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F622::run(($l19 + 632) & 0xFFFFFFFF);
do {
if (($addr = $l19 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 === 0);
if ($t124) { break 1; }
F85::run($l5);
} while (false);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t126;
$l3 = (($l28 === 0)) ? 1298688 : $t125;
$l32 = (((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : 1;
if (($addr = $l19 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t127;
$l38 = ($l15 + 12) & 0xFFFFFFFF;
$l2 = 0;
if (($addr = $l19 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t128;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ($l38 + (__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t129 = ($l29 === $l2);
if ($t129) { break 2; }
do {
do {
if (($addr = $l34) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t130 = \ord($__bloodpdfEngineM[$addr]);
$t131 = $t130 & 1;
if ($t131) { break 1; }
$t132 = __loadI32((($l34 + 4294967288) & 0xFFFFFFFF));
$l37 = $t132;
$t133 = ($l37 >= $l27);
if ($t133) { break 7; }
$l36 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l37 = ($l1 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t134 = ($l35 === 0);
if ($t134) { break 1; }
if (($addr = $l37 + 588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t135;
$l34 = (($l34 > 1)) ? $l34 : 1;
$l2 = ((($l34 < 256)) ? $l34 : 256);
$l32 = ((($l2 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l2;
$l2 = $l36;
continue 7;
} while (false);
if (($addr = $l37 + 500) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t136;
$l37 = (($l37 > 1)) ? $l37 : 1;
$l20 = ((($l37 < 256)) ? $l37 : 256);
$t137 = (($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t137) { break 2; }
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l34 = ($l34 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t138 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l3, $l28, $l20, $l24, $l32, $l33, $l13, $l11, $l12);
$l4 = $t138;
$l2 = $l36;
continue 2;
} while (false);
break;
}
break;
}
$l43 = $l35 | $l39;
$l6 = 0;
$l2 = 0;
$l21 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
do {
do {
do {
do {
do {
do {
do {
do {
$t139 = ($l6 === $l29);
if ($t139) { break 1; }
$l34 = ($l15 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t140;
if (($addr = $l34 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t141 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t141;
if (($addr = $l34 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t142;
if (($addr = $l34 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t143;
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t144;
if (($addr = $l34 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t145 & 1;
$t146 = $l5;
if ($t146) { break 3; }
$t147 = ($l37 < $l27);
if ($t147) { break 2; }
F48::run(818161453, 1034);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l19 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = ($t148 === 0);
if ($t149) { break 1; }
F85::run($l15);
} while (false);
do {
if (($addr = $l19 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 === 0);
if ($t151) { break 1; }
$t152 = __loadI6432U($l19 + 808);
F85::run($t152);
} while (false);
__storeI64($l0 + 40, $l23);
__storeI64($l0 + 32, $l22);
__storeI64($l0 + 24, $l24);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l30);
__storeI64($l0, $l33);
$__bloodpdfEngineG0 = ($l19 + 880) & 0xFFFFFFFF;
return;
} while (false);
$l34 = ($l1 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l42 = ($l34 + 424) & 0xFFFFFFFF;
$t153 = F1521::run($l42);
$l44 = $t153;
$l45 = ($l34 + 512) & 0xFFFFFFFF;
$t154 = F1521::run($l45);
$l41 = $t154;
do {
do {
$l44 = $l44 & 1;
$t155 = $l44;
if ($t155) { break 1; }
if (($addr = $l34 + 500) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t156;
$l42 = (($l42 > 1)) ? $l42 : 1;
$l36 = ((($l42 < 256)) ? $l42 : 256);
$l28 = 0;
break 2;
} while (false);
F1523::run(($l19 + 24) & 0xFFFFFFFF, $l42, $l22, $l7, $l8);
if (($addr = $l19 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t157;
$l28 = (\is_int($v64 = $l36 + $l33) ? $v64 : __add64($l36, $l33));
$t158 = ((int)(($l33 < 0))) ^ ((int)(($l28 < $l36)));
if ($t158) { break 27; }
if (($addr = $l19 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t159;
} while (false);
$t160 = (($l41 & 1) === 0);
if ($t160) { break 8; }
F1523::run(($l19 + 8) & 0xFFFFFFFF, $l45, $l23, $l9, $l10);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t161;
$l31 = (\is_int($v64 = $l20 + $l30) ? $v64 : __add64($l20, $l30));
$t162 = (((int)(($l30 < 0))) !== ((int)(($l31 < $l20))));
if ($t162) { break 2; }
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t163;
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
$t164 = ($l35 === 0);
if ($t164) { break 9; }
$l28 = (\is_int($v64 = $l31 + $l20) ? $v64 : __add64($l31, $l20));
$t165 = (($l28 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t165) { break 3; }
do {
$t166 = $l39 | ((int)(!(($l31 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))));
if ($t166) { break 1; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t167 = ($l2 === 0);
if ($t167) { break 5; }
} while (false);
$l21 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t168 = (($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t168) { break 5; }
$l32 = ((($l32 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l32;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t169;
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t170;
do {
$t171 = !(($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t171) { break 1; }
$t172 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l25 === 0)) ? 1298688 : $l34, $l25, $l21, $l24, $l32, $l33, $l13, $l11, $l12);
$l4 = $t172;
} while (false);
$l44 = (($l25 === 0)) ? 1298688 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l19 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t174;
$l34 = (($l28 === 0)) ? 1298688 : $t173;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t175 = F1876::run($l34, $l28, $l4, $l31, $l2, $l20, $l36);
$t176 = (($t175 & 1) === 0);
if ($t176) { break 1; }
$l21 = $l31;
break 23;
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t177 = ($l2 === 0);
if ($t177) { break 8; }
$l21 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t178 = (($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t178) { break 9; }
$t179 = !(($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t179) { continue 1; }
break;
}
$t180 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l44, $l25, $l21, $l24, $l32, $l33, $l13, $l11, $l12);
$l4 = $t180;
continue 1;
}
} while (false);
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
$l36 = 1;
$l20 = 1;
$l28 = 1;
$t181 = $l35;
if ($t181) { break 9; }
break 18;
} while (false);
F45::run(818161453, 1078);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
if (($addr = $l34 + 588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t182;
$l34 = (($l34 > 1)) ? $l34 : 1;
$l20 = ((($l34 < 256)) ? $l34 : 256);
$t183 = $l35;
if ($t183) { break 2; }
} while (false);
$t184 = $l44;
if ($t184) { break 2; }
$l28 = $l20;
break 10;
} while (false);
$l28 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t185 = (($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t185) { break 15; }
$l32 = ((($l32 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l32;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t186;
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t187;
do {
$t188 = !(($l4 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t188) { break 1; }
$t189 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l25 === 0)) ? 1298688 : $l34, $l25, $l28, $l24, $l32, $l33, $l13, $l11, $l12);
$l4 = $t189;
} while (false);
$l44 = (($l25 === 0)) ? 1298688 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l19 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t191;
$l34 = (($l31 === 0)) ? 1298688 : $t190;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t192 = F1876::run($l34, $l31, $l4, $l21, $l2, $l20, $l36);
$t193 = $t192 & 1;
if ($t193) { break 12; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t194 = ($l21 === 0);
if ($t194) { break 4; }
$l28 = (\is_int($v64 = $l21 + $l20) ? $v64 : __add64($l21, $l20));
$t195 = (($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t195) { break 5; }
$t196 = !(($l32 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t196) { continue 1; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t197 = ($l2 === 0);
if ($t197) { break 6; }
$l28 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t198 = (($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t198) { break 7; }
$l21 = 0;
$t199 = !(($l4 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t199) { continue 1; }
break;
}
$l21 = 0;
$t200 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l44, $l25, $l28, $l24, $l32, $l33, $l13, $l11, $l12);
$l4 = $t200;
continue 1;
}
} while (false);
$l31 = (\is_int($v64 = $l28 + $l36) ? $v64 : __add64($l28, $l36));
$t201 = (($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t201) { break 5; }
do {
$t202 = !(($l4 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t202) { break 1; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t204;
$t205 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $t203, $l4, $l31, $l24, $l32, $l33, $l13, $l11, $l12);
$l4 = $t205;
} while (false);
do {
$t206 = $l39 | ((int)(!(($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))));
if ($t206) { break 1; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t207 = ($l21 === 0);
if ($t207) { break 7; }
} while (false);
if (($addr = $l19 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t209;
$l34 = (($l2 === 0)) ? 1298688 : $t208;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t210 = F1876::run($l34, $l2, $l4, $l21, $l28, $l20, $l36);
$t211 = (($t210 & 1) === 0);
if ($t211) { break 1; }
$l2 = $l28;
break 11;
} while (false);
$t212 = ($l21 === -1);
if ($t212) { break 8; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 1;
}
} while (false);
F45::run(818161453, 1251);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1271);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t213 = !(($l4 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t213) { break 1; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t215;
$t216 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $t214, $l4, $l36, $l24, $l32, $l33, $l13, $l11, $l12);
$l4 = $t216;
} while (false);
if (($addr = $l19 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t218;
$l34 = (($l31 === 0)) ? 1298688 : $t217;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t219 = F1876::run($l34, $l31, $l4, $l21, $l2, $l28, $l36);
$t220 = (($t219 & 1) === 0);
if ($t220) { break 1; }
$l20 = $l28;
break 5;
} while (false);
do {
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t221 = ($l2 === 0);
if ($t221) { break 1; }
$l20 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t222 = (($l20 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t222) { break 3; }
$t223 = !(($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t223) { continue 2; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t224 = ($l21 === 0);
if ($t224) { break 4; }
$l2 = 0;
continue 2;
} while (false);
break;
}
F45::run(818161453, 1392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1397);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1407);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l4, $l21, $l2, $l20, $l36);
do {
$l28 = (\is_int($v64 = $l21 + $l20) ? $v64 : __add64($l21, $l20));
$t225 = (($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t225) { break 1; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
__storeI32($l19 + 212, $l37);
__storeI32($l19 + 208, $l26);
__storeI64($l19 + 184, $l36);
__storeI64($l19 + 176, $l2);
__storeI64($l19 + 168, $l14);
__storeI328($l19 + 218, $l38 & 1);
__storeI328($l19 + 217, $l3 & 1);
__storeI328($l19 + 216, $l5);
__storeI64($l19 + 200, $l20);
__storeI64($l19 + 192, $l21);
F1875::run($l18, ($l19 + 168) & 0xFFFFFFFF);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l24;
$t226 = $l43;
if ($t226) { continue 2; }
$l36 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t227 = (($l36 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t227) { break 3; }
$l2 = $l36;
$t228 = (($l36 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t228) { continue 2; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t229 = ($l21 === 0);
if ($t229) { break 4; }
$l2 = 0;
continue 2;
} while (false);
break;
}
F45::run(818161453, 1423);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1458);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1471);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(818161453, 966);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 1057);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t230;
if (($addr = $l34 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t231 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t231;
if (($addr = $l34 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t232 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t232;
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t233;
$l34 = ($l1 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
$t234 = ($l35 === 0);
if ($t234) { break 1; }
F1523::run(($l19 + 56) & 0xFFFFFFFF, ($l34 + 424) & 0xFFFFFFFF, $l22, $l7, $l8);
if (($addr = $l19 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t235;
$l36 = (\is_int($v64 = $l2 + $l33) ? $v64 : __add64($l2, $l33));
$t236 = ((int)(($l33 < 0))) ^ ((int)(($l36 < $l2)));
if ($t236) { break 3; }
if (($addr = $l19 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t237;
$l2 = (\is_int($v64 = $l36 + $l20) ? $v64 : __add64($l36, $l20));
$t238 = (($l2 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t238) { break 5; }
if (($addr = $l34 + 588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t239;
$l34 = (($l34 > 1)) ? $l34 : 1;
$l15 = (int)(($l34 < 256));
do {
$t240 = !(($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t240) { break 1; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t242;
$t243 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $t241, $l21, $l2, $l24, $l24, $l33, $l13, $l11, $l12);
$l21 = $t243;
} while (false);
$l34 = ($l15) ? $l34 : 256;
$l2 = 0;
do {
$t244 = $l39;
if ($t244) { break 1; }
F545::run(($l19 + 40) & 0xFFFFFFFF, ($l19 + 632) & 0xFFFFFFFF, ($l36 & 0xFFFFFFFF));
if (($addr = $l19 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t245;
$l2 = ((($l2 & 255) === 0)) ? 0 : ((($l2 >> 32) & 4294967295));
} while (false);
$l4 = $l34;
if (($addr = $l19 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t247;
$l34 = (($l28 === 0)) ? 1298688 : $t246;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t248 = F1876::run($l34, $l28, $l21, $l2, $l36, $l4, $l20);
$t249 = $t248 & 1;
if ($t249) { break 2; }
$t250 = ($l2 === -1);
if ($t250) { break 8; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
continue 1;
}
} while (false);
$l28 = (\is_int($v64 = $l2 + $l4) ? $v64 : __add64($l2, $l4));
$l34 = (int)((($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
do {
do {
$t251 = $l39;
if ($t251) { break 1; }
$t252 = $l34;
if ($t252) { break 9; }
F291::run(($l19 + 632) & 0xFFFFFFFF, ($l36 & 0xFFFFFFFF), ($l28 & 0xFFFFFFFF));
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l2, $l36, $l4, $l20);
break 2;
} while (false);
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l2, $l36, $l4, $l20);
$t253 = $l34;
if ($t253) { break 9; }
} while (false);
__storeI328($l19 + 328, 0);
__storeI32($l19 + 324, $l37);
__storeI32($l19 + 320, $l26);
__storeI64($l19 + 296, $l20);
__storeI64($l19 + 288, $l36);
__storeI64($l19 + 280, $l6);
__storeI328($l19 + 330, $l38 & 1);
__storeI328($l19 + 329, $l3 & 1);
__storeI64($l19 + 304, $l2);
__storeI64($l19 + 312, $l4);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l24;
$l34 = ($l19 + 280) & 0xFFFFFFFF;
break 2;
} while (false);
F1523::run(($l19 + 88) & 0xFFFFFFFF, ($l34 + 512) & 0xFFFFFFFF, $l23, $l9, $l10);
if (($addr = $l19 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t254;
$l20 = (\is_int($v64 = $l2 + $l30) ? $v64 : __add64($l2, $l30));
$t255 = ((int)(($l30 < 0))) ^ ((int)(($l20 < $l2)));
if ($t255) { break 27; }
if (($addr = $l19 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t256;
do {
if (($addr = $l34 + 500) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t257;
$l34 = (($l34 > 1)) ? $l34 : 1;
$l36 = ((($l34 < 256)) ? $l34 : 256);
$t258 = !(($l21 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t258) { break 1; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t260;
$t261 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l2 === 0)) ? 1298688 : $t259, $l2, $l36, $l24, $l24, $l33, $l13, $l11, $l12);
$l21 = $t261;
} while (false);
$l2 = 0;
do {
$t262 = $l39;
if ($t262) { break 1; }
F545::run(($l19 + 72) & 0xFFFFFFFF, ($l19 + 632) & 0xFFFFFFFF, ($l20 & 0xFFFFFFFF));
if (($addr = $l19 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t263;
$l2 = ((($l2 & 255) === 0)) ? 0 : ((($l2 >> 32) & 4294967295));
} while (false);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t264;
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t265;
do {
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t266 = !(($l21 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t266) { break 1; }
$t267 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l29 === 0)) ? 1298688 : $l34, $l29, $l4, $l24, $l24, $l33, $l13, $l11, $l12);
$l21 = $t267;
} while (false);
$l15 = (($l29 === 0)) ? 1298688 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l19 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t269;
$l34 = (($l32 === 0)) ? 1298688 : $t268;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t270 = F1876::run($l34, $l32, $l21, $l20, $l2, $l28, $l36);
$t271 = $t270 & 1;
if ($t271) { break 2; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t272 = ($l2 === 0);
if ($t272) { break 11; }
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t273 = (($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t273) { break 12; }
$t274 = !(($l21 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t274) { continue 1; }
break;
}
$t275 = F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l15, $l29, $l4, $l24, $l24, $l33, $l13, $l11, $l12);
$l21 = $t275;
continue 2;
} while (false);
break;
}
do {
$t276 = $l39;
if ($t276) { break 1; }
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : __add64($l2, $l36));
$t277 = (($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t277) { break 11; }
F291::run(($l19 + 632) & 0xFFFFFFFF, ($l20 & 0xFFFFFFFF), ($l4 & 0xFFFFFFFF));
} while (false);
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l2, $l28, $l36);
$l4 = (\is_int($v64 = $l20 + $l28) ? $v64 : __add64($l20, $l28));
$t278 = (($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t278) { break 11; }
__storeI328($l19 + 272, 0);
__storeI32($l19 + 268, $l37);
__storeI32($l19 + 264, $l26);
__storeI64($l19 + 240, $l36);
__storeI64($l19 + 232, $l2);
__storeI64($l19 + 224, $l6);
__storeI328($l19 + 274, $l38 & 1);
__storeI328($l19 + 273, $l3 & 1);
__storeI64($l19 + 248, $l20);
__storeI64($l19 + 256, $l28);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l24;
$l34 = ($l19 + 224) & 0xFFFFFFFF;
} while (false);
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
F1875::run($l18, $l34);
continue 2;
} while (false);
break;
}
F45::run(818161453, 672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 683);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 730);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 757);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 867);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 872);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 904);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 917);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 566);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 559);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 553);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 433);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(818161453, 326);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 790);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(818161453, 381);
throw new \RuntimeException('wasm trap: unreachable');
}
}
