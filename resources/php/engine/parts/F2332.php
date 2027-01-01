<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2332 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
$l7 = (\is_int($v64 = $l6 - $l4) ? $v64 : __sub64($l6, $l4));
$l8 = __add64(((($l7 >> 1) & 9223372036854775807)), $l4);
$t3 = !(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
do {
$l9 = ($l8 & 0xFFFFFFFF);
$t4 = __loadI32((($l3 + ((($l9 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t4;
$t5 = ($l1 >= $l10);
if ($t5) { break 1; }
$l6 = $l8;
continue 2;
} while (false);
do {
$t6 = ($l1 <= $l10);
if ($t6) { break 1; }
$l4 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 2;
} while (false);
break;
}
do {
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$l6 = $l5;
break 2;
} while (false);
$l6 = $l5;
$t9 = !__ltu64(((\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1))), $l5);
if ($t9) { break 2; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l5);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l3);
F2343::run(($l2 + 8) & 0xFFFFFFFF, $l5, $l5, 3619796181);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t12);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
} while (false);
$l1 = ($l3 + ((($l9 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = __add64((__add64($l4, ((($l7 >> 1) & 9223372036854775807)))), 1);
$l10 = ($l3 + (__mul32((($l4 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t13) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 8, $t15);
__storeI64($l1, $l8);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l10 = ($l10 + 12) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t16 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
__storeI64($l0 + 8, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1809898090, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
