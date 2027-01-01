<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1639 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l7 = ($l1 + 2296) & 0xFFFFFFFF;
F1643::run($l7, (\is_int($v64 = $l5 - $l6) ? $v64 : __sub64($l5, $l6)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l1 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($t3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 3; }
$t5 = F74::run($l7, 4, 2962238985);
__storeI32($t5, 0);
continue 1;
}
} while (false);
$t6 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
__storeI64($l1 + 2304, $l5);
} while (false);
if (($addr = $l1 + 2832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2836) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 457) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 458) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 459) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
F1644::run($l0, $l2, ($l1 + 256) & 0xFFFFFFFF, $l3, $l4, $t7, $t8, $t9, $t10, $t11, $t12);
}
}
