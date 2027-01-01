<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2313 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l0 : $t0;
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2;
$t3 = ($l4 !== $l2);
if ($t3) { break 1; }
$l5 = 1;
$t4 = ($l2 === 0);
if ($t4) { break 2; }
$t5 = F21::run($l6, $l1, ($l2 & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 2; }
} while (false);
do {
$t7 = F66::run($l0, 1233144);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = !((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
do {
$t10 = ($l4 === 2);
if ($t10) { break 1; }
$t11 = __loadI328S((($l6 + 2) & 0xFFFFFFFF));
$t12 = (($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) <= __s32(4294967231));
if ($t12) { break 5; }
} while (false);
$l4 = (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2));
$l6 = ($l6 + 2) & 0xFFFFFFFF;
} while (false);
__storeI64($l3 + 24, -5764607523034234880);
__storeI64($l3 + 16, $l2);
$l5 = 0;
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
do {
$t13 = F66::run(($l3 + 8) & 0xFFFFFFFF, 1233144);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$t15 = !((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t15) { break 5; }
do {
$t16 = ($l2 === 2);
if ($t16) { break 1; }
$t17 = __loadI328S((($l1 + 2) & 0xFFFFFFFF));
$t18 = (($t17 >= 0x80000000 ? $t17 - 0x100000000 : $t17) <= __s32(4294967231));
if ($t18) { break 7; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -2) ? $v64 : __add64($l2, -2));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
$t19 = ($l4 !== $l2);
if ($t19) { break 1; }
do {
$t20 = (((int)(($l4 === 0))) === 0);
if ($t20) { break 1; }
$l5 = 1;
break 2;
} while (false);
$t21 = F21::run($l6, $l1, ($l4 & 0xFFFFFFFF));
$l5 = (int)(($t21 === 0));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F48::run(522694334, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(522694334, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(522694334, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(522694334, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
