<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F297 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run($l4, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 40, $l5);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
__storeI64($l4 + 32, $l6);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 28, $t2);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
__storeI32($l4 + 24, $l2);
$l7 = ((($l5 >> 56) & 255)) & 31;
do {
do {
do {
do {
do {
do {
$t4 = F66::run(($l4 + 24) & 0xFFFFFFFF, 1233168);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$l6 = (($l5 < -6917529027641081856)) ? $l7 : $l6;
$t6 = !((10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
do {
$t7 = ($l6 === 11);
if ($t7) { break 1; }
$t8 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF));
$t9 = (($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) <= __s32(4294967231));
if ($t9) { break 5; }
} while (false);
$l7 = (\is_int($v64 = $l6 + -11) ? $v64 : __add64($l6, -11));
$l8 = (((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = (int)(($l5 < -6917529027641081856));
$l7 = ($l9) ? $l7 : $l6;
$l8 = ($l9) ? (($l4 + 24) & 0xFFFFFFFF) : $l2;
} while (false);
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l11 = ($l7 & 0xFFFFFFFF);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
$l6 = 0;
$l2 = 96;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t11 = ($l12 !== $l6);
if ($t11) { break 1; }
$l6 = 0;
$l2 = 0;
break 5;
} while (false);
do {
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t12 + $l2) & 0xFFFFFFFF;
$t13 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l13 = $t13;
$t14 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t15 = ((($l14) ? (((($l13 >> 56) & 255)) & 31) : $t14) !== $l7);
if ($t15) { break 1; }
$t16 = ($l7 === 0);
if ($t16) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = F21::run(($l14) ? $l9 : $t17, $l8, $l11);
$t19 = ($t18 === 0);
if ($t19) { break 4; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l2 = ($l2 + 136) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l2 = ($l9 + 4294967200) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ($l9 + 4294967200) & 0xFFFFFFFF;
} while (false);
do {
$t20 = ($l5 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
F2312::run($l10, $l2, $l3, $l6);
break 4;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l12 === $l6);
if ($t21) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t22 + $l2) & 0xFFFFFFFF;
$t23 = F2313::run(($l9 + 96) & 0xFFFFFFFF, $l8, $l7);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$l2 = ($l2 + 136) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 2;
} while (false);
break;
}
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
F2312::run($l10, $l9, $l3, $l6);
break 4;
} while (false);
$l2 = 0;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 < 1);
if ($t28) { break 4; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(1328180666, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1328180666, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
