<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F812 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = ($l4 >= 256);
if ($t0) { break 1; }
do {
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = ($l5 === 4294967295);
if ($t2) { break 1; }
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l5 = ($l1 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI64((($l5 + 536) & 0xFFFFFFFF));
$l6 = $t4;
$t5 = ($l6 === 0);
if ($t5) { break 1; }
$t6 = __loadI32((($l5 + 528) & 0xFFFFFFFF));
$l5 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$t9 = F74::run($l3, 4, 2386685009);
__storeI32($t9, $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l6 === 0);
if ($t11) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F812::run(($t12 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
