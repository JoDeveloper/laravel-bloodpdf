<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1594 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$l3 = (int)(((4095 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2;
$l6 = $l3 & ((int)(($l5 !== 0)));
do {
$t3 = $l3;
if ($t3) { break 1; }
$t4 = ($l5 === 0);
if ($t4) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l4 < -6917529027641081856)) ? $l1 : $t5;
$l4 = $l5;
do {
$l7 = (\is_int($v64 = 4096 - $l2) ? $v64 : __sub64(4096, $l2));
$t6 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$l4 = (\is_int($v64 = $l2 + -4096) ? $v64 : __add64($l2, -4096));
$l1 = ((($l3 - (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4096) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = (((int)(($l4 === 0))) === 0);
if ($t7) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t8 = __loadI328S($l1);
$t9 = (($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) > __s32(4294967231));
if ($t9) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
$l4 = (\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4));
} while (false);
$l6 = (int)((($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
F98::run($l0, $l3, $l4);
} while (false);
return $l6;
}
}
