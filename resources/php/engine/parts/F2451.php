<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2451 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$l4 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t4;
$t5 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l2 < -6917529027641081856)) ? $l1 : $t6;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l5 < -6917529027641081856)) ? $l0 : $t7;
$l6 = (\is_int($v64 = $l6 - $l3) ? $v64 : __sub64($l6, $l3));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = (($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
$l2 = $l3;
$l1 = $l8;
$l0 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l2 === 0);
if ($t9) { break 3; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t10;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t11;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t12 = ($l10 === $l9);
if ($t12) { continue 1; }
break;
}
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
$l4 = 1;
} while (false);
return $l4;
}
}
