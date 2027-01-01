<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1884 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ((($l3) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l2 === $l1);
if ($t3) { break 1; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t4;
$t5 = ((int)(($l3 < 33))) & (((__shru64(4294981120, $l3)) & 0xFFFFFFFF));
if ($t5) { break 2; }
$t6 = ($l3 === 44);
if ($t6) { break 2; }
$l2 = $l1;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
continue 1;
}
return $s0;
}
}
