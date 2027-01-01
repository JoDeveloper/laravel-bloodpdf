<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1742 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = (\is_int($v64 = $l4 - $l1) ? $v64 : __sub64($l4, $l1));
$t2 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ((((($l4 & 0xFFFFFFFF)) + (($l3) ? $l0 : $t3)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t4 = ($l5 === $l2);
if ($t4) { break 1; }
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l3 = ($t5 + 4294967287) & 0xFFFFFFFF;
$t6 = ($l3 > 23);
if ($t6) { break 1; }
$t7 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t7) { break 3; }
} while (false);
$l1 = (\is_int($v64 = $l4 - $l2) ? $v64 : __sub64($l4, $l2));
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
continue 1;
}
} while (false);
F45::run(508216544, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
