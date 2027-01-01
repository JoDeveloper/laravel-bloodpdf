<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2346 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l3 = ((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ((($l4) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l3 === $l1);
if ($t3) { break 1; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== $l2);
if ($t5) { break 2; }
$l5 = $l1;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
continue 1;
}
return $s0;
}
}
