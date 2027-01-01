<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1338 {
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
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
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
$l6 = ($l4) ? $l1 : $t2;
$l3 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
do {
$t4 = __loadI328S((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t4;
$t5 = ($l4 !== 32);
if ($t5) { break 1; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l7 = 1;
continue 2;
} while (false);
$t6 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > __s32(4294967295));
if ($t6) { break 3; }
F119::run($l2, $l1, $l3);
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
$t8 = ($l4 !== 173);
if ($t8) { break 1; }
__storeI3216($l0, 0);
break 5;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
$t10 = F1924::run($l4);
$l8 = ((((int)(((($l4 + 4294965654) & 0xFFFFFFFF) < 4294967286))) & $t10) & ((int)(((($l4 + 4294965510) & 0xFFFFFFFF) < 4294967286)))) | $l8;
$t11 = ((($l4 + 4294959090) & 0xFFFFFFFF) > 4294967293);
if ($t11) { continue 1; }
do {
$t12 = F1019::run($l4);
$l4 = $t12 & 255;
$t13 = ($l4 > 9);
if ($t13) { break 1; }
$t14 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 524;
if ($t14) { continue 2; }
} while (false);
break;
}
__storeI3216($l0, 0);
break 3;
} while (false);
__storeI328($l0 + 1, $l7 & 1);
__storeI328($l0, $l8 & 1);
break 2;
} while (false);
__storeI3216($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
