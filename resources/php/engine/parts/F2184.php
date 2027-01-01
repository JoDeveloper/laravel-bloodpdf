<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2184 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l3 + 24) & 0xFFFFFFFF;
do {
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
__storeI64($l3 + 32, 0);
} while (false);
$t2 = F74::run($l5, 1, 3886146825);
__storeI328($t2, 120);
$t3 = F74::run($l5, 1, 3886146825);
__storeI328($t3, ($l2 & 1) ? 1 : 4294967196);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l5, 0);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
__storeI64($l5 + 8, 0);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
__storeI64($l5 + 16, 0);
__storeI64($l4 + 8, $l6);
__storeI64($l4 + 16, $l7);
__storeI64($l4 + 24, $l8);
do {
do {
do {
$t7 = ($l1 !== 0);
if ($t7) { break 1; }
$t8 = F74::run(($l4 + 8) & 0xFFFFFFFF, 1, 3457761073);
__storeI328($t8, 3);
$t9 = F74::run(($l4 + 8) & 0xFFFFFFFF, 1, 3457761073);
__storeI328($t9, 0);
break 2;
} while (false);
do {
$t10 = ((7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
F2417::run($l0, $l1, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
F464::run(($l4 + 8) & 0xFFFFFFFF, __add64(((($l1 >> 1) & 9223372036854775807)), 64));
__storeI32($l4 + 40, 0);
$l6 = 0;
__storeI64($l4 + 32, 0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = !(($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
$l7 = (\is_int($v64 = $l6 + 64000) ? $v64 : __add64($l6, 64000));
$l8 = ((($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l7 : $l1;
F2342::run(($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l6) ? $v64 : __sub64($l8, $l6)), (int)(!(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))), ($l4 + 32) & 0xFFFFFFFF, $l3, ($l4 + 8) & 0xFFFFFFFF);
$l6 = $l8;
continue 1;
}
} while (false);
F369::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
$l7 = (\is_int($v64 = $l6 - $l9) ? $v64 : __sub64($l6, $l9));
$t14 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
$t15 = !__ltu64((__add64((__add64($l1, (__mul64((__divu64($l1, 65535)), 5)))), 5)), $l7);
if ($t15) { break 1; }
do {
$t16 = !(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
__storeI64($l4 + 16, $l9);
} while (false);
F2417::run($l0, $l1, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t17 = F1683::run($l0, $l1);
$l0 = $t17;
$t18 = F74::run(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825);
__storeI328($t18, $l0 >> (24 & 31));
$t19 = F74::run(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825);
__storeI328($t19, $l0 >> (16 & 31));
$t20 = F74::run(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825);
__storeI328($t20, $l0 >> (8 & 31));
$t21 = F74::run(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825);
__storeI328($t21, $l0);
do {
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = __loadI6432U($l5);
F85::run($t24);
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t25);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t26);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t27);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1728880536, 84);
throw new \RuntimeException('wasm trap: unreachable');
}
}
