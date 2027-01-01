<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1822 {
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
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F545::run($l4, $l1, $l2);
$l5 = 0;
do {
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = (($l6 & 255) !== 1);
if ($t1) { break 1; }
do {
do {
do {
do {
$l6 = (($l6 >> 32) & 4294967295);
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
if (($addr = $l1 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l1 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t7 = __loadI6432U((($t6 + $l2) & 0xFFFFFFFF));
if (($addr = $l1 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI32((($t8 + $l2) & 0xFFFFFFFF));
$l2 = $t9;
$l6 = $l2;
$l8 = (\is_int($v64 = $t7 + $l6) ? $v64 : __add64($t7, $l6));
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t11;
$l12 = ($l11 & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l10) ? $l3 : $t12;
$l3 = (($l2 * 24) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !__ltu64(((\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1))), $l8);
if ($t13) { break 7; }
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t14;
$t15 = !(($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t15) { break 4; }
do {
if (($addr = $l1 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t16;
$l2 = ($l15 + $l3) & 0xFFFFFFFF;
$t17 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l9 = $t17;
$t18 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$t19 = ((($l10) ? (((($l9 >> 56) & 255)) & 31) : $t18) !== $l11);
if ($t19) { break 1; }
$t20 = ($l11 === 0);
if ($t20) { break 6; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = F21::run(($l10) ? $l2 : $t21, $l13, $l12);
$t23 = $t22;
if ($t23) { break 1; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
break 7;
} while (false);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2));
continue 1;
}
} while (false);
F48::run(205258279, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(205258279, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(205258279, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
} while (false);
$t24 = !(($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t24) { break 2; }
$l3 = ($l15 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t25);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t26);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t27);
$l5 = 1;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t28;
$t29 = ($l6 > 0);
if ($t29) { break 1; }
$t30 = ($l6 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F73::run($l7);
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
F48::run(205258279, 41);
throw new \RuntimeException('wasm trap: unreachable');
}
}
