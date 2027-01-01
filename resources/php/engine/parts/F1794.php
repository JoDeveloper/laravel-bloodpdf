<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1794 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = 0;
do {
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t1;
$t2 = ($l7 === 0);
if ($t2) { break 1; }
do {
$l8 = (\is_int($v64 = $l4 + $l7) ? $v64 : __add64($l4, $l7));
$t3 = (($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = (($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l6 < -6917529027641081856)) ? $l3 : $t5;
$l2 = (\is_int($v64 = $l2 - $l7) ? $v64 : __sub64($l2, $l7));
$l10 = ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
$l6 = $l7;
$l11 = $l10;
$l12 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = (((int)(($l6 === 0))) === 0);
if ($t7) { break 1; }
$l5 = 1;
break 6;
} while (false);
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t8;
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t9;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t10 = (((((((($l1 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l1 | 32) : $l1) & 255) === ((((((($l3 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l3 | 32) : $l3) & 255));
if ($t10) { continue 1; }
break;
}
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
F45::run(1366229826, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l5);
}
}
