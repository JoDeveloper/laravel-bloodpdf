<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2760 {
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
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__fill($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, 0, 40);
$l3 = 0;
$l4 = \unpack('q', \pack('e', $l1))[1];
$l5 = ((($l4 >> 52) & 4095)) & 2047;
$l6 = (((1108 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? (__shru64(((\is_int($v64 = $l5 + -1077) ? $v64 : __add64($l5, -1077))), 5)) : 0;
$l7 = ($l6 & 0xFFFFFFFF);
$l8 = ((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1288440) & 0xFFFFFFFF;
$l9 = $l4 & 4294967295;
$l10 = 36;
$l11 = 8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l11 === 0);
if ($t0) { break 2; }
$t1 = __loadI6432U((((($l8 + $l10) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l3 = __add64(((\is_int($v64 = $l9 * $t1) ? $v64 : __mul64($l9, $t1))), $l3);
__storeI6432((((($l2 + 40) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF), $l3);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
$l3 = (($l3 >> 32) & 4294967295);
continue 1;
}
} while (false);
__storeI6432($l2 + 44, $l3);
$l7 = ((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1288440) & 0xFFFFFFFF;
$l9 = (((($l4 >> 32) & 4294967295)) & 1048575) | 1048576;
$l3 = 0;
$l10 = 28;
$l11 = 8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l11 === 0);
if ($t2) { break 2; }
$l8 = ((((($l2 + 40) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t3 = __loadI6432U($l8);
$t4 = __loadI6432U((($l7 + $l10) & 0xFFFFFFFF));
$l3 = __add64(((\is_int($v64 = $l3 + $t3) ? $v64 : __add64($l3, $t3))), ((\is_int($v64 = $l9 * $t4) ? $v64 : __mul64($l9, $t4))));
__storeI6432($l8, $l3);
$l3 = (($l3 >> 32) & 4294967295);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI6432($l2 + 40, $l3);
$l11 = __sub64(($l6 << (5 & 63)), $l5);
$t5 = F2761::run(($l2 + 40) & 0xFFFFFFFF, (\is_int($v64 = $l11 + 1331) ? $v64 : __add64($l11, 1331)));
$l9 = $t5;
$t6 = F2761::run(($l2 + 40) & 0xFFFFFFFF, (\is_int($v64 = $l11 + 1267) ? $v64 : __add64($l11, 1267)));
$l3 = $t6;
$t7 = F2761::run(($l2 + 40) & 0xFFFFFFFF, (\is_int($v64 = $l11 + 1203) ? $v64 : __add64($l11, 1203)));
$l11 = $t7;
do {
do {
$t8 = ($l3 > -1);
if ($t8) { break 1; }
F2762::run(($l2 + 24) & 0xFFFFFFFF, __sub64(((($l11 !== 0)) ? -1 : 0), $l3), (\is_int($v64 = 0 - $l11) ? $v64 : __sub64(0, $l11)));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = -$t9;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = -$t10;
break 2;
} while (false);
F2762::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l11);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t11;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
} while (false);
__storeF64($l0 + 16, $l1);
__storeF64($l0 + 8, $l12);
__storeI64($l0, $l9 & 3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
