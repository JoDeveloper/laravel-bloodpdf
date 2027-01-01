<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1258 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$l4 = (\is_int($v64 = $l2 - $l1) ? $v64 : __sub64($l2, $l1));
$t0 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l5 = 0;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l2 < -6917529027641081856));
$t3 = ($l4 !== (($l6) ? (((($l2 >> 56) & 255)) & 31) : $t2));
if ($t3) { break 3; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t4;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l2 < -6917529027641081856));
$l2 = ($l7) ? (((($l2 >> 56) & 255)) & 31) : $t5;
$l8 = (\is_int($v64 = $l2 - $l1) ? $v64 : __sub64($l2, $l1));
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l6) ? $l3 : $t6;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ((($l7) ? $l0 : $t7) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l4 === 0))) === 0);
if ($t8) { break 1; }
$l5 = 1;
break 5;
} while (false);
$t9 = ($l2 === 0);
if ($t9) { break 3; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t10;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t11;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t12 = ($l7 === ((((((($l3 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l3 | 32) : $l3) & 255));
if ($t12) { continue 1; }
break 4;
}
} while (false);
F45::run(1638692854, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1638692854, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l5;
}
}
