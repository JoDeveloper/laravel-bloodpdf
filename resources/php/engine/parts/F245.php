<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F245 {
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
$l2 = 0;
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t3;
$l6 = ($l5 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l4) ? $l1 : $t4;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l3 : $l8;
$l1 = ($l3 & 0xFFFFFFFF);
$l4 = ($l1 + 4294967295) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (((((($l1 * 24) & 0xFFFFFFFF)) + $t7) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l3 === 0);
if ($t8) { break 2; }
do {
do {
$t9 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l8 = $t9;
$t10 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$t11 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t10) !== $l5);
if ($t11) { break 1; }
$t12 = ($l5 === 0);
if ($t12) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = F21::run(($l9) ? $l1 : $t13, $l7, $l6);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t16 + ((($l4 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
} while (false);
return $l2;
}
}
