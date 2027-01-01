<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2042 {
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
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t2 + (__mul32((($l2 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
$t4 = $l8;
if ($t4) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$l9 = $l8;
if (($addr = $l7 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$l4 = (\is_int($v64 = $l9 + $l5) ? $v64 : __add64($l9, $l5));
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l2 < -6917529027641081856));
$l2 = ($l6) ? (((($l2 >> 56) & 255)) & 31) : $t7;
$t8 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l4 = 0;
$l5 = 0;
$l6 = 1097352;
break 2;
} while (false);
do {
do {
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l6) ? (($l1 + 192) & 0xFFFFFFFF) : $t9;
$l1 = ($l6 + $l5) & 0xFFFFFFFF;
$t10 = __loadI328S($l1);
$t11 = (($t10 >= 0x80000000 ? $t10 - 0x100000000 : $t10) <= __s32(4294967231));
if ($t11) { break 1; }
do {
$t12 = ($l4 === $l2);
if ($t12) { break 1; }
$t13 = __loadI328S((($l6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t14 = (($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) <= __s32(4294967231));
if ($t14) { break 3; }
} while (false);
F642::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l9, 2393856555);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
break 4;
} while (false);
F52::run(1196928277, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1196928277, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
