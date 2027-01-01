<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2779 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$t2 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l5 = (\is_int($v64 = $l7 + $l5) ? $v64 : __add64($l7, $l5));
__storeI64($l1, ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? -1 : $l5);
return;
} while (false);
do {
$t3 = !__ltu64(((\is_int($v64 = $l6 - $l7) ? $v64 : __sub64($l6, $l7))), $l5);
if ($t3) { break 1; }
F2780::run($l0, $l1, $l2, $l3, $l4, $l5);
return;
} while (false);
$l6 = (\is_int($v64 = $l7 + $l5) ? $v64 : __add64($l7, $l5));
do {
do {
$t4 = (($l5 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t5;
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI64($l8, $l2);
__storeI64((($l8 + 8) & 0xFFFFFFFF), $l3);
do {
$t6 = ($l5 === 24);
if ($t6) { break 1; }
$l5 = $l5 << (3 & 63);
$l4 = (__shru64($l3, $l5)) | ($l4 << (((\is_int($v64 = 0 - $l5) ? $v64 : __sub64(0, $l5))) & 63));
} while (false);
__storeI64((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), $l4);
break 2;
} while (false);
do {
do {
$t7 = ((8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$t8 = ((3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t9 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l5 === 0);
if ($t10) { break 4; }
__storeI648($l0, __shru64($l2, $l7));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 8) ? $v64 : __add64($l7, 8));
continue 1;
}
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t11;
__storeI64((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l5 = $l5 << (3 & 63);
$l7 = (\is_int($v64 = $l5 + -64) ? $v64 : __add64($l5, -64));
__storeI64((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), (($l7 === 64)) ? $l3 : ((__shru64($l2, $l7)) | ($l3 << (((\is_int($v64 = 128 - $l5) ? $v64 : __sub64(128, $l5))) & 63))));
break 2;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t12;
__storeI6432((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
__storeI6432((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), __shru64($l2, (__add64(($l5 << (3 & 63)), -32))));
} while (false);
__storeI64($l1, $l6);
}
}
