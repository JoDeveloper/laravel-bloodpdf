<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F471 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1097352;
do {
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l4 = 0;
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t2 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = (((($t3 + 4294967292) & 0xFFFFFFFF) & 255) < 254);
if ($t4) { break 1; }
$l7 = 0;
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$t6 = ($l8 === 0);
if ($t6) { break 2; }
do {
$l9 = $l8;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t7;
$l7 = (\is_int($v64 = $l9 + $l2) ? $v64 : __add64($l9, $l2));
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t9;
$t10 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$l4 = 0;
$l5 = 0;
$l6 = 1097352;
break 2;
} while (false);
do {
do {
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5) ? (($l1 + 192) & 0xFFFFFFFF) : $t11;
$l1 = ($l5 + $l2) & 0xFFFFFFFF;
$t12 = __loadI328S($l1);
$t13 = (($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) <= __s32(4294967231));
if ($t13) { break 1; }
do {
$t14 = ($l7 === $l4);
if ($t14) { break 1; }
$t15 = __loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= __s32(4294967231));
if ($t16) { break 3; }
} while (false);
F642::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l9, 4102055633);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t18;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t19;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
break 4;
} while (false);
F52::run(2051027816, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2051027816, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
