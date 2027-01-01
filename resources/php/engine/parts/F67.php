<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F67 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
$l7 = 1097352;
do {
do {
do {
do {
$t0 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = 0;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l9 < -6917529027641081856));
$l9 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t2;
$t3 = !(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l10) ? $l1 : $t4;
$l1 = ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI328S($l1);
$t6 = (($t5 >= 0x80000000 ? $t5 - 0x100000000 : $t5) <= __s32(4294967231));
if ($t6) { break 2; }
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l3 : $l9;
do {
$t7 = !(($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$t8 = __loadI328S((($l6 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = (($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) <= __s32(4294967231));
if ($t9) { break 4; }
} while (false);
F642::run(($l4 + 8) & 0xFFFFFFFF, $l1, (\is_int($v64 = $l5 - $l2) ? $v64 : __sub64($l5, $l2)), 876632365);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F52::run(438316182, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(438316182, 23);
throw new \RuntimeException('wasm trap: unreachable');
}
}
