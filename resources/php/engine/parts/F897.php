<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F897 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l2 !== 2);
if ($t0) { break 1; }
$t1 = F900::run($l0, ($l1 + 32) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF, $l3);
$l5 = $t1;
break 2;
} while (false);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 24, 0);
$l5 = ($l1 + 72) & 0xFFFFFFFF;
$l6 = __sub64($l2, (((int)(($l2 !== 0)))));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === 0);
if ($t2) { break 2; }
$t3 = F900::run($l0, ($l5 + 4294967256) & 0xFFFFFFFF, $l5, $l3);
$l7 = $t3;
$t4 = F74::run(($l4 + 24) & 0xFFFFFFFF, 4, 2336118749);
__storeI32($t4, $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
F901::run($l4, 1218776, (($l8 === 0)) ? 1298688 : $l7, $l8);
F98::run($l4, 1060854, 10);
$l2 = (((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 2;
$l5 = ($l1 + 40) & 0xFFFFFFFF;
$l6 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l2 === $l6);
if ($t7) { break 2; }
do {
$t8 = __ltu64(((\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1))), 2);
if ($t8) { break 1; }
F99::run($l4, 32);
} while (false);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t10 = F372::run($t9, 0.0, 1.0);
F902::run($l4, $t10, 1000000.0, 1000000, 100000, 0);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run($l4, 1060889, 11);
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F85::run($l7);
} while (false);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l8 === $l6);
if ($t13) { break 2; }
do {
$t14 = ($l6 === 0);
if ($t14) { break 1; }
F99::run($l4, 32);
} while (false);
F98::run($l4, 1088362, 3);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
F98::run($l4, 1067936, 4);
$t15 = F903::run($l0, $l4);
$l5 = $t15;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l5;
}
}
