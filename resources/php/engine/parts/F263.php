<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F263 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F97::run(($l5 + 24) & 0xFFFFFFFF, $l4);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t0 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
$t1 = !__ltu64(((\is_int($v64 = $l7 + $l3) ? $v64 : __add64($l7, $l3))), $l2);
if ($t1) { break 2; }
do {
do {
$t2 = F256::run($l1, $l2, (\is_int($v64 = $l3 + $l6) ? $v64 : __add64($l3, $l6)));
$l8 = $t2;
$l9 = $l8 & 65535;
$t3 = ($l9 > 57343);
if ($t3) { break 1; }
$t4 = (((($l8 + 4294967264) & 0xFFFFFFFF) & 65535) > 55263);
if ($t4) { break 2; }
} while (false);
F1030::run(($l5 + 24) & 0xFFFFFFFF, $l9);
} while (false);
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2));
continue 1;
}
} while (false);
F264::run($l5, ($l5 + 24) & 0xFFFFFFFF);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t7);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
