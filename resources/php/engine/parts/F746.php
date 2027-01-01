<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F746 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1;
$t2 = !(($l15 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t3;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI328U((((($t4 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$l17 = $t5;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t7;
$l15 = (($l18 === 0)) ? 1298688 : $t6;
F410::run($l14, $l1, ($l0 + 2144) & 0xFFFFFFFF, $l15, $l18);
$l19 = ($l16 + 1) & 0xFFFFFFFF;
$l20 = (int)(($l19 === 0));
do {
do {
$t8 = F616::run($l1, ($l0 + 1304) & 0xFFFFFFFF, $l15, $l18);
$l21 = $t8;
$t9 = (($l21 & 1) === 0);
if ($t9) { break 1; }
$t10 = $l20;
if ($t10) { break 4; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t11 + 916) & 0xFFFFFFFF;
$l23 = __sub64(0, (((($l3 > $l19)) ? $l3 : $l19)));
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t12;
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t13;
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t14;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t15;
$l28 = $l16;
$l29 = $l3;
$l18 = $l29;
$l30 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l32 = __sub64(0, (((($l27 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l18 : $l27));
$l20 = ($l22 + (__mul32((($l18 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l20;
$l18 = $l31;
$t16 = (((\is_int($v64 = $l23 + $l18) ? $v64 : __add64($l23, $l18))) === -1);
if ($t16) { break 4; }
$t17 = (((\is_int($v64 = $l32 + $l18) ? $v64 : __add64($l32, $l18))) === -1);
if ($t17) { break 7; }
$l20 = ($l15 + 920) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = $t18;
if ($t19) { continue 1; }
break;
}
$l33 = (($l31 === $l29)) ? $l4 : $l26;
$l34 = $l24;
do {
$t20 = ($l31 === $l28);
if ($t20) { break 1; }
$t21 = __loadF64((((($l15 + 4294966380) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF));
$l34 = $t21 - $l25;
} while (false);
do {
do {
$l34 = $l34 - $l33;
$t22 = (((int)(($l34 >= (0.0)))) === 0);
if ($t22) { break 1; }
$t23 = ($l34 != (0.0));
if ($t23) { break 2; }
} while (false);
$l34 = 0.0;
} while (false);
$l18 = (\is_int($v64 = $l18 + 2) ? $v64 : __add64($l18, 2));
$l30 = $l30 + $l34;
continue 1;
}
} while (false);
$t24 = $l20;
if ($t24) { break 5; }
$l28 = $l16;
$l29 = $l3;
$l30 = 0.0;
} while (false);
$l18 = ((($l13 > $l3)) ? $l13 : $l3);
$l35 = $l19;
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t25;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t26;
$l38 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = ((($l35 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l18 : $l35;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t27;
$l27 = ((($l31 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l18 : $l31;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($l18 & 0xFFFFFFFF);
$l15 = ((($t28 + ((($l20 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t29;
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t30;
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l32 === $l18);
if ($t32) { break 2; }
$t33 = ($l27 === $l18);
if ($t33) { break 8; }
$l31 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
do {
do {
$t34 = __loadI328U((($l15 + 316) & 0xFFFFFFFF));
$t35 = $t34;
if ($t35) { break 1; }
$l13 = (int)(($l29 === $l18));
$l24 = ($l13) ? $l4 : $l33;
$l34 = $l26;
do {
$l22 = (int)(($l28 === $l18));
$t36 = $l22;
if ($t36) { break 1; }
$t37 = __loadF64((($l15 + 256) & 0xFFFFFFFF));
$l34 = $t37 - $l25;
} while (false);
do {
do {
$l34 = $l34 - $l24;
$t38 = (((int)(($l34 >= (0.0)))) === 0);
if ($t38) { break 1; }
$t39 = ($l34 != (0.0));
if ($t39) { break 2; }
} while (false);
$l34 = 0.0;
} while (false);
$l23 = (\is_int($v64 = $l18 - $l29) ? $v64 : __sub64($l18, $l29));
$t40 = (($l18 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t40) { break 11; }
do {
do {
$t41 = !(($l23 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t41) { break 1; }
$t42 = __loadI64((($l6 + (((($l23 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t42;
break 2;
} while (false);
$l18 = ($l13) ? $l5 : 0;
} while (false);
$l19 = 0;
do {
$t43 = (($l10 & 1) === 0);
if ($t43) { break 1; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = (int)((($l18 ^ \PHP_INT_MIN) < ($t44 ^ \PHP_INT_MIN)));
} while (false);
$t45 = ($l34 > (0.0));
if ($t45) { break 2; }
$t46 = $l19;
if ($t46) { break 2; }
} while (false);
$l15 = ($l15 + 920) & 0xFFFFFFFF;
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l18 = $l31;
continue 2;
} while (false);
break;
}
F797::run($l0, $l1, $l37, $l36, $l2, $l20, $l24, $l34, $l18, $l8, $l9, $l10, $l17, $l13 | $l17, $l22 | $l17, $l11, $l12, (int)(($l16 > $l3)), $l21, $l38, $l30);
$l38 = $l38 + $l34;
$l18 = $l31;
continue 2;
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l14 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(635111366, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(635111366, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(635111366, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(635111366, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(635111366, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(635111366, 139);
throw new \RuntimeException('wasm trap: unreachable');
}
}
