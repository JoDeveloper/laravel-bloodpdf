<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F763 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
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
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l0 + 2616) & 0xFFFFFFFF;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l12 = ((($l9 + 119) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l13 = (($l9 + 112) & 0xFFFFFFFF) | 1;
$l14 = ((($l9 + 7) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l15 = $l6;
$l16 = (($l6 * 920) & 0xFFFFFFFF);
$l17 = $l8 & 1;
$l18 = $l5 & 1;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = ($l19 === $l2);
if ($t0) { break 1; }
F109::run(($l9 + 224) & 0xFFFFFFFF, ($l1 + (__mul32((($l19 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l11, $l10);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !(($l15 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t3 + $l16) & 0xFFFFFFFF;
if (($addr = $l8 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l9 + 224) & 0xFFFFFFFF, $l3 + $t4, ($l7 + $t5) - $t6, $l11, $l10);
do {
$t7 = ($l17 === 0);
if ($t7) { break 1; }
F764::run(($l9 + 224) & 0xFFFFFFFF, $l10);
} while (false);
do {
$t8 = ($l18 === 0);
if ($t8) { break 1; }
F557::run($l0, ($l9 + 224) & 0xFFFFFFFF, $l6);
break 4;
} while (false);
do {
if (($addr = $l0 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
F765::run(($l9 + 224) & 0xFFFFFFFF, $l11);
} while (false);
if (($addr = $l9 + 326) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 7);
if ($t12) { break 3; }
if (($addr = $l9 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($t13 + 92) & 0xFFFFFFFF;
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t14;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t15;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t16;
$l24 = 0;
if (($addr = $l9 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l20 + (__mul32((($l24 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l25 === $l24);
if ($t18) { break 5; }
do {
do {
$t19 = __loadI328U((($l8 + 10) & 0xFFFFFFFF));
$t20 = ($t19 !== 10);
if ($t20) { break 1; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
$t22 = ($l5 === 4294967295);
if ($t22) { break 1; }
$l26 = $l5;
$t23 = (($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t23) { break 2; }
} while (false);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t24 = ($l21 !== 0);
if ($t24) { break 1; }
__storeI64($l9 + 344, 0);
__storeI64($l9 + 336, $l23);
__storeI32($l9 + 332, 0);
__storeI32($l9 + 328, $l22);
F148::run(($l9 + 328) & 0xFFFFFFFF, $l23, $l23, 1107810861);
if (($addr = $l9 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t25;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t26;
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t27;
__storeI64($l0 + 2632, $l21);
__storeI64($l0 + 2624, $l23);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l22);
} while (false);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l27 = (($l5 * 696) & 0xFFFFFFFF);
$l8 = ($l22 + $l27) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t28;
__copy($__bloodpdfEngineM, ($l9 + 119) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, 105);
if (($addr = $l8 + 110) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l9 + 116, $t29);
if (($addr = $l8 + 106) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 112, $t30);
__storeI328($l8, 0);
$t31 = ($l5 === 0);
if ($t31) { continue 1; }
if (($addr = $l13 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 4, $t32);
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9, $t33);
__copy($__bloodpdfEngineM, $l14, $l12, 98);
do {
$t34 = !(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
do {
$t35 = ($l21 !== 0);
if ($t35) { break 1; }
__storeI64($l9 + 344, 0);
__storeI64($l9 + 336, $l23);
__storeI32($l9 + 332, 0);
__storeI32($l9 + 328, $l22);
F148::run(($l9 + 328) & 0xFFFFFFFF, $l23, $l23, 1107810861);
if (($addr = $l9 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t36;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t37;
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t38;
__storeI64($l0 + 2632, $l21);
__storeI64($l0 + 2624, $l23);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l22);
} while (false);
do {
$l8 = ($l22 + $l27) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
F766::run($l8);
} while (false);
__storeI328($l8, 1);
__copy($__bloodpdfEngineM, ($l8 + 1) & 0xFFFFFFFF, ($l9 + 7) & 0xFFFFFFFF, 105);
__storeI328($l8 + 106, 1);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 107, $t41);
if (($addr = $l9 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l8 + 111, $t42);
continue 2;
} while (false);
break;
}
F48::run(553905430, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 352) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(553905430, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
if (($addr = $l9 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t43;
F558::run($l0, $l6, ($l9 + 224) & 0xFFFFFFFF);
$l7 = $l4 + ($l7 + $l28);
continue 1;
}
return $s0;
}
}
