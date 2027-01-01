<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1976 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l2) ? $l0 : $t2;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3 = ($l3 !== $l1);
if ($t3) { break 1; }
$l1 = $l3;
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t4;
$t5 = ($l0 === 64);
if ($t5) { break 1; }
$l5 = $l0 | 32;
$l4 = $l4 & 255;
$t6 = ($l4 !== 118);
if ($t6) { break 2; }
$t7 = ($l5 < 98);
if ($t7) { break 2; }
} while (false);
$s0 = (int)((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
$l4 = (($l0 === 46)) ? 48 : (((((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10)) ? 48 : ((($l4 === 48)) ? $l5 : 0));
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
return $s0;
}
}
