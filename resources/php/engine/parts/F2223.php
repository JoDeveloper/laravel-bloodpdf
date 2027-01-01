<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2223 {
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
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__bloodpdfEngineG0 - 1312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 != (0.0));
if ($t1) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 != (0.0));
if ($t3) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
F2208::run(($l5 + 632) & 0xFFFFFFFF, 0.0, 0.0, $l3, $l4, $l2);
if (($addr = $l5 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l5 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
F1916::run(($l5 + 688) & 0xFFFFFFFF, (($l9 === 0)) ? 1298688 : $l8, $l9);
$l9 = (\is_int($v64 = $l1 + 2) ? $v64 : __add64($l1, 2));
$l9 = __add64((((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l7), -1);
$l10 = ($l1 & 0xFFFFFFFF);
$l2 = (((($l7 === 0)) ? 1298688 : $l6) + ((($l10 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
$l11 = $l4 + (-1.0E-6);
if (($addr = $l5 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
$l12 = $l3 + (-1.0E-6);
if (($addr = $l5 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l4 + $t10) + (1.0E-6);
if (($addr = $l5 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l3 + $t11) + (1.0E-6);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l15 = (int)(($l1 === $l9));
$t12 = $l15;
if ($t12) { break 3; }
$t13 = __loadI328U((($l2 + 1248) & 0xFFFFFFFF));
$t14 = ($t13 !== 24);
if ($t14) { break 2; }
do {
do {
$t15 = __loadI328U((($l2 + 1861) & 0xFFFFFFFF));
$t16 = $t15;
if ($t16) { break 1; }
$t17 = __loadI328U((($l2 + 1656) & 0xFFFFFFFF));
$t18 = $t17;
if ($t18) { break 1; }
$t19 = __loadI328U((($l2 + 1416) & 0xFFFFFFFF));
$t20 = ($t19 === 0);
if ($t20) { break 2; }
} while (false);
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = (((int)(($t21 === 0))) === 0);
if ($t22) { break 5; }
break 6;
} while (false);
$t23 = __loadI32((($l2 + 1776) & 0xFFFFFFFF));
$t24 = __loadI64((($l2 + 1784) & 0xFFFFFFFF));
$l16 = $t24;
F1916::run(($l5 + 656) & 0xFFFFFFFF, (($l16 === 0)) ? 1298688 : $t23, $l16);
do {
if (($addr = $l5 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
$t26 = ($l4 < $l12);
if ($t26) { break 1; }
if (($addr = $l5 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t27;
$t28 = ($l3 < $l11);
if ($t28) { break 1; }
if (($addr = $l5 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t30 = (($l4 + $t29) > $l14);
if ($t30) { break 1; }
$l2 = ($l2 + 624) & 0xFFFFFFFF;
if (($addr = $l5 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t32 = (((int)((($l3 + $t31) > $l13))) === 0);
if ($t32) { continue 2; }
} while (false);
break;
}
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = (((int)(($t33 === 0))) === 0);
if ($t34) { break 3; }
break 4;
} while (false);
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 === 0);
if ($t36) { break 3; }
break 2;
} while (false);
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 === 0);
if ($t38) { break 3; }
} while (false);
F85::run($l8);
$t39 = $l15;
if ($t39) { break 2; }
} while (false);
F1409::run($l0);
break 2;
} while (false);
$l8 = ($l6 + ((($l10 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l16 === 2);
if ($t40) { break 3; }
do {
do {
do {
$t41 = !(($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t41) { break 1; }
$l17 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = (\is_int($v64 = $l17 - $l1) ? $v64 : __sub64($l17, $l1));
$t42 = (($l17 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t42) { break 3; }
do {
$t43 = ($l9 === 0);
if ($t43) { break 1; }
$l7 = (\is_int($v64 = $l7 - $l1) ? $v64 : __sub64($l7, $l1));
$l9 = (($l7 === 0)) ? $l7 : 1;
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l7 === 1);
if ($t44) { break 2; }
$t45 = ($l9 === $l7);
if ($t45) { break 7; }
__copy($__bloodpdfEngineM, ($l5 + 688) & 0xFFFFFFFF, $l2, 624);
$l15 = ($l2 + 624) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l2, $l15, 624);
__copy($__bloodpdfEngineM, $l15, ($l5 + 688) & 0xFFFFFFFF, 624);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l2 = $l15;
continue 1;
}
} while (false);
__storeI64($l0 + 8, $l17);
__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l6 + (__mul32((($l17 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
$l7 = $l17;
break 2;
} while (false);
__storeI328($l5 + 8, 2);
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
F333::run(($l5 + 8) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F45::run(1044766713, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1598755971, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1312) & 0xFFFFFFFF;
}
}
