<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F521 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $t2;
$t3 = (($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l8) ? $l1 : $t4;
do {
$t5 = ($l2 === $l9);
if ($t5) { break 1; }
$t6 = __loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = (($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) <= __s32(4294967231));
if ($t7) { break 3; }
} while (false);
do {
$t8 = ($l3 === $l9);
if ($t8) { break 1; }
$t9 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = (($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) <= __s32(4294967231));
if ($t10) { break 3; }
} while (false);
do {
$t11 = ($l3 !== $l2);
if ($t11) { break 1; }
$l3 = 0;
$l1 = 0;
$l8 = 1097342;
$l2 = 0;
break 5;
} while (false);
$l3 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$l10 = (\is_int($v64 = $l2 + $l1) ? $v64 : __add64($l2, $l1));
do {
$t12 = (($l4 & 1) === 0);
if ($t12) { break 1; }
$l4 = (int)(($l7 === 0));
$t13 = (($l4 | ((int)(((23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))))) === 0);
if ($t13) { break 1; }
$l1 = (int)(($l10 === 0));
$l3 = ($l1) ? 0 : $l3;
$t14 = !(($l3 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN));
if ($t14) { break 4; }
$l8 = ($l1) ? 1097342 : (($l10 & 0xFFFFFFFF));
$l2 = ($l1) ? 0 : (($l4) ? 0 : -5764607523034234880);
$l1 = (((($l10 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 5;
} while (false);
F969::run(($l6 + 8) & 0xFFFFFFFF, $l10, $l3, $l5);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t17;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
break 4;
} while (false);
F24::run(4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(10, $l5);
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l8);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
