<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2022 {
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
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1472) & 0xFFFFFFFF;
$l6 = 0;
$l7 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l3 !== $l6);
if ($t0) { break 1; }
$l6 = $l3;
break 3;
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
$t2 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < __s32(4294967295));
if ($t2) { break 2; }
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l8 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967294) & 0xFFFFFFFF;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } else { break 5; }
} while (false);
F471::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l8);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
__storeI64($l4 + 88, $l9);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t9);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t10);
$t11 = F1491::run(($l4 + 72) & 0xFFFFFFFF);
$l8 = $t11;
do {
$t12 = ($l9 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
$t13 = (($l8 & 1) === 0);
if ($t13) { break 5; }
break 2;
} while (false);
$t14 = (($l8 & 1) === 0);
if ($t14) { break 4; }
} while (false);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 2;
} while (false);
break;
}
F48::run(485256191, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t15 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
$t17 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < __s32(4294967295));
if ($t17) { break 1; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = !(($l8 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN));
if ($t19) { break 2; }
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t21 = __loadI328U((((($t20 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t22 = ($t21 + 4294967294) & 0xFFFFFFFF;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 4; } else { break 2; }
} while (false);
F471::run($l4, $l5, $l8);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
__storeI64($l4 + 64, $l9);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t24);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t25);
$t26 = F1491::run(($l4 + 48) & 0xFFFFFFFF);
$l8 = $t26;
do {
$t27 = ($l9 < 1);
if ($t27) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
$t28 = (($l8 & 1) === 0);
if ($t28) { break 2; }
break 4;
} while (false);
$t29 = $l8 & 1;
if ($t29) { break 3; }
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
F48::run(485256191, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
}
}
