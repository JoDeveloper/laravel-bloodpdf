<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1179 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = (int)(!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
$t2 = $l4;
if ($t2) { break 2; }
F158::run($l1, $l0, $l2);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = F82::run($t3);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 2; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $l2 + $t6) ? $v64 : __add64($l2, $t6));
$t7 = (($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
$l2 = $l5;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F45::run(1981295387, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
