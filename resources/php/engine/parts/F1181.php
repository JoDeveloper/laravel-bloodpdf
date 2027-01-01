<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1181 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F158::run(($l2 + 16) & 0xFFFFFFFF, $l0, $l1);
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (\is_int($v64 = $l1 + $t0) ? $v64 : __add64($l1, $t0));
$t1 = (($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l3;
$t4 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
F158::run($l2, $l0, $l1);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$t6 = F80::run($l5);
$l6 = $t6;
do {
$t7 = (($l5 & 4294967280) === 65024);
if ($t7) { break 1; }
$t8 = $l6 & 1;
if ($t8) { break 1; }
$t9 = (($l5 & 4294967294) !== 8204);
if ($t9) { break 3; }
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (\is_int($v64 = $l1 + $t10) ? $v64 : __add64($l1, $t10));
$t11 = !(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t11) { continue 1; }
break;
}
F45::run(478307772, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
F45::run(478307772, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
