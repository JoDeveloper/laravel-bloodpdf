<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2540 {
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
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l5 = ((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$l3 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ((($l4) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === $l1);
if ($t3) { break 2; }
$t4 = ($l5 === $l1);
if ($t4) { break 3; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t5;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t6 = (((($l4 + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t6) { continue 1; }
break;
}
$l3 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
} while (false);
$s0 = (int)(!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
F48::run(1460778531, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
