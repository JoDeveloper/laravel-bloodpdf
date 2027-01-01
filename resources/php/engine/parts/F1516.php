<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1516 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 == (0.0));
if ($t1) { break 1; }
$l2 = 1;
break 2;
} while (false);
if (($addr = $l0 + 2224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
__storeI64($l1 + 88, $l3);
if (($addr = $l0 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
__storeI64($l1 + 72, $l4);
if (($addr = $l0 + 2216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 80, (($l3 === 0)) ? 1298688 : $t4);
if (($addr = $l0 + 2072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 64, (($l4 === 0)) ? 1298688 : $t5);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t6 = ($l3 !== 2);
if ($t6) { break 1; }
$l2 = 0;
break 3;
} while (false);
$l5 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l0 = ((($l1 + 64) & 0xFFFFFFFF) + (((($l3 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = ($l4 !== $l6);
if ($t9) { break 1; }
$l3 = $l5;
continue 3;
} while (false);
F1506::run(($l1 + 8) & 0xFFFFFFFF, ($l7 + (((($l4 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
if (($addr = $l1 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l1 + 7, $t10);
if (($addr = $l1 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l1 + 6, $t11);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l0 = ($l1 + 6) & 0xFFFFFFFF;
$l3 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l3 === 0);
if ($t12) { continue 2; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = 1;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t13;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t14 = (($l8 & 6) !== 2);
if ($t14) { continue 1; }
break;
}
break;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l2;
}
}
