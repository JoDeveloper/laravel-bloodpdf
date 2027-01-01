<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1746 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (($addr = $l0 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
if (($addr = $l0 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
if (($addr = $l0 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
$l4 = ((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l1;
if (($addr = $l0 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ((($l2) ? (($l0 + 112) & 0xFFFFFFFF) : $t3) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l1);
if ($t4) { break 2; }
$t5 = __loadI648U($l2);
$l3 = $t5;
$t6 = ((32 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
$t7 = (((((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t7) { break 2; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
__storeI64($l0 + 168, $l1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
