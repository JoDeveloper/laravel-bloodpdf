<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1027 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F65::run(($l1 + 24) & 0xFFFFFFFF, $l0);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
__storeI64($l1 + 88, $l2);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
__storeI64($l1 + 80, $l3);
if (($addr = $l1 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 76, $t2);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t3;
__storeI32($l1 + 72, $l0);
$l4 = 0;
do {
do {
$l5 = (int)(($l2 < -6917529027641081856));
$l3 = ($l5) ? (((($l2 >> 56) & 255)) & 31) : $l3;
$t4 = ($l3 !== 0);
if ($t4) { break 1; }
$t5 = ($l2 < 1);
if ($t5) { break 2; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
$l6 = 0;
$l4 = 1;
do {
do {
do {
$l0 = ($l5) ? (($l1 + 72) & 0xFFFFFFFF) : $l0;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 + 4294967253) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 1; } else { break 2; }
} while (false);
$l6 = 1;
break 2;
} while (false);
$l4 = 0;
} while (false);
do {
$t8 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l4 = 0;
$t9 = ($l2 < 1);
if ($t9) { break 2; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
$l0 = ($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = __loadI328S($l0);
$t11 = (($t10 >= 0x80000000 ? $t10 - 0x100000000 : $t10) <= __s32(4294967231));
if ($t11) { break 1; }
__storeI64($l1 + 64, -5764607523034234880);
__storeI32($l1 + 52, 0);
__storeI32($l1 + 48, $l0);
__storeI64($l1 + 56, (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4)));
F671::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
do {
$t14 = ($l2 < 1);
if ($t14) { break 1; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
} while (false);
do {
$t15 = ($l4 === 1);
if ($t15) { break 1; }
$l4 = 0;
break 5;
} while (false);
$t16 = $l6;
if ($t16) { break 2; }
$l4 = 0;
$t17 = ($l3 >= 0);
if ($t17) { break 3; }
break 4;
} while (false);
F52::run(1600480251, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t18 = ($l3 !== (PHP_INT_MIN));
if ($t18) { break 1; }
$l4 = 1;
break 3;
} while (false);
$l4 = 0;
$t19 = ($l3 < 0);
if ($t19) { break 2; }
$l3 = (\is_int($v64 = 0 - $l3) ? $v64 : __sub64(0, $l3));
} while (false);
$l4 = ($l3 << (32 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l4;
}
}
