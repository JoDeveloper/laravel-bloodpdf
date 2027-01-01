<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1523 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l18 = 0;
$l19 = 0;
$l5 = 1;
do {
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = $l6;
if ($t1) { break 1; }
$t2 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l7 = $t2;
$t3 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l5 = (int)((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t3) !== 0));
} while (false);
$l8 = 1;
do {
if (($addr = $l1 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$t5 = $l9;
if ($t5) { break 1; }
$t6 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l7 = $t6;
$t7 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l8 = (int)((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t7) !== 0));
} while (false);
do {
do {
$t8 = (($l5 & $l8) !== 1);
if ($t8) { break 1; }
do {
$t9 = F1522::run($l6, $l1, $l2, $l3, $l4);
$l7 = $t9;
$l7 = (($l7 > -256)) ? $l7 : -256;
$l10 = (($l7 < 256)) ? $l7 : 256;
$t10 = F1522::run($l9, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
$l11 = $t10;
$l11 = (($l11 > -256)) ? $l11 : -256;
$l11 = (($l11 < 256)) ? $l11 : 256;
$t11 = ($l10 !== $l11);
if ($t11) { break 1; }
$l12 = 1;
break 3;
} while (false);
do {
$t12 = ($l7 >= $l11);
if ($t12) { break 1; }
$l7 = (\is_int($v64 = $l11 - $l10) ? $v64 : __sub64($l11, $l10));
$l12 = ((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256;
break 3;
} while (false);
$l7 = (\is_int($v64 = $l10 - $l11) ? $v64 : __sub64($l10, $l11));
$l12 = ((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256;
$l10 = $l11;
break 2;
} while (false);
if (($addr = $l1 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t13;
$l13 = (($l13 > 1)) ? $l13 : 1;
$l12 = ((($l13 < 256)) ? $l13 : 256);
do {
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = F1522::run($l6, $l1, $l2, $l3, $l4);
$l7 = $t15;
$l7 = (($l7 > -256)) ? $l7 : -256;
$l10 = (($l7 < 256)) ? $l7 : 256;
$t16 = __loadI64((($l1 + 64) & 0xFFFFFFFF));
$l7 = $t16;
$t17 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
$l13 = (int)(($l7 < -6917529027641081856));
$l14 = ($l13) ? (((($l7 >> 56) & 255)) & 31) : $t17;
$t18 = ($l14 === 0);
if ($t18) { break 3; }
$l9 = ($l1 + 48) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l10 + $l12) ? $v64 : __add64($l10, $l12));
$l16 = ($l14 & 0xFFFFFFFF);
$l17 = 0;
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l19 = $l17;
$t19 = ($l19 === $l4);
if ($t19) { break 1; }
$l17 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
$t20 = ($l19 <= $l10);
if ($t20) { continue 3; }
$l6 = ($l3 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l7 === 0);
if ($t22) { continue 4; }
do {
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t23 + $l1) & 0xFFFFFFFF;
$t24 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l11 = $t24;
$t25 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
$t26 = ((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t25) !== $l14);
if ($t26) { break 1; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = F21::run(($l8) ? $l5 : $t27, ($l13) ? $l9 : $t28, $l16);
$t30 = ($t29 === 0);
if ($t30) { break 4; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l19 = $l15;
$t31 = !(($l18 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t31) { break 3; }
$l7 = (\is_int($v64 = $l12 - $l18) ? $v64 : __sub64($l12, $l18));
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l11 = (($l2 > $l11)) ? $l2 : $l11;
$l19 = (\is_int($v64 = $l11 + $l7) ? $v64 : __add64($l11, $l7));
$t32 = ((((int)(($l7 < 0))) ^ ((int)(($l19 < $l11)))) === 0);
if ($t32) { break 3; }
F45::run(282941154, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$t33 = ($l18 !== $l12);
if ($t33) { continue 1; }
break;
}
} while (false);
$l7 = (\is_int($v64 = $l19 - $l10) ? $v64 : __sub64($l19, $l10));
$t34 = (((int)(($l19 < $l10))) !== ((int)(($l7 < 0))));
if ($t34) { break 2; }
$l12 = (($l7 === 0)) ? 1 : (((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256);
break 3;
} while (false);
$l10 = 0;
$t35 = ($l8 === 0);
if ($t35) { break 2; }
$t36 = F1522::run($l9, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
$l18 = $t36;
$l7 = (($l18 > -256)) ? $l18 : -256;
$l17 = (($l7 < 256)) ? $l7 : 256;
$l2 = (\is_int($v64 = $l17 - $l12) ? $v64 : __sub64($l17, $l12));
do {
$t37 = __loadI64((($l1 + 64) & 0xFFFFFFFF));
$l7 = $t37;
$t38 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
$l13 = (int)(($l7 < -6917529027641081856));
$l14 = ($l13) ? (((($l7 >> 56) & 255)) & 31) : $t38;
$t39 = ($l14 === 0);
if ($t39) { break 1; }
$l9 = ($l1 + 48) & 0xFFFFFFFF;
$l16 = ($l14 & 0xFFFFFFFF);
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l4 === 0);
if ($t40) { break 2; }
$l1 = (int)(($l4 > $l17));
$l19 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l4 = $l19;
$t41 = $l1;
if ($t41) { continue 1; }
$l6 = ($l3 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t42;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t43 = (((int)(($l7 === 0))) === 0);
if ($t43) { break 1; }
$l4 = $l19;
continue 3;
} while (false);
do {
do {
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t44 + $l1) & 0xFFFFFFFF;
$t45 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l11 = $t45;
$t46 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
$t47 = ((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t46) !== $l14);
if ($t47) { break 1; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = F21::run(($l8) ? $l5 : $t48, ($l13) ? $l9 : $t49, $l16);
$t51 = ($t50 === 0);
if ($t51) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l4 = $l19;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t52 = ($l10 !== $l12);
if ($t52) { continue 1; }
break 3;
}
} while (false);
$l19 = $l2;
$t53 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t53) { break 1; }
$l19 = __add64((__sub64(((($l18 > 1)) ? 0 : ((\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1)))), $l12)), $l10);
} while (false);
$l7 = (($l19 > -256)) ? $l19 : -256;
$l10 = (($l7 < 256)) ? $l7 : 256;
$l7 = (\is_int($v64 = $l17 - $l19) ? $v64 : __sub64($l17, $l19));
$l12 = (($l17 === $l19)) ? 1 : (((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256);
break 3;
} while (false);
$l10 = (($l2 > -256)) ? $l2 : -256;
break 2;
} while (false);
F45::run(282941154, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 8, $l12);
__storeI64($l0, $l10);
}
}
