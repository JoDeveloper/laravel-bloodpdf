<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1259 {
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4) ? $l1 : $t2;
$l6 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
$l7 = ($l6 & 0xFFFFFFFF);
$l1 = ($l4 + $l7) & 0xFFFFFFFF;
$l3 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l5 !== $l3);
if ($t4) { break 1; }
$l3 = $l5;
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 === 59);
if ($t6) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
do {
do {
$t7 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l1 = ($l4 + $l7) & 0xFFFFFFFF;
$t8 = __loadI328S($l1);
$t9 = (($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) <= __s32(4294967231));
if ($t9) { break 2; }
do {
$t10 = ($l3 === $l5);
if ($t10) { break 1; }
$t11 = __loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t12 = (($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) <= __s32(4294967231));
if ($t12) { break 5; }
} while (false);
__storeI64($l2 + 24, -5764607523034234880);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l1);
__storeI64($l2 + 16, (\is_int($v64 = $l3 - $l6) ? $v64 : __sub64($l3, $l6)));
$t13 = F341::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$t14 = $t13 & 1;
if ($t14) { break 5; }
} while (false);
$l6 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 2;
} while (false);
break;
}
F52::run(970843408, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(970843408, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return (int)((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
}
}
