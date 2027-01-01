<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F977 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = 0;
do {
$t0 = ($l3 === 4294967295);
if ($t0) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t3 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
$t7 = ($l5 === 0);
if ($t7) { break 1; }
$l6 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$l2 = (($l7 * 12) & 0xFFFFFFFF);
$l8 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l9 === 0);
if ($t9) { break 2; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l8 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t12;
$l5 = ($l7 + $l2) & 0xFFFFFFFF;
$l10 = ($l2 + 12) & 0xFFFFFFFF;
$l2 = $l10;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 !== $l3);
if ($t14) { continue 1; }
break;
}
do {
do {
$l2 = ((($l7 + $l10) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t15 = __loadI6432U($l2 + 4);
$l8 = $t15;
$t16 = __loadI6432U($l2 + 8);
$l11 = (\is_int($v64 = $l8 + $t16) ? $v64 : __add64($l8, $t16));
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = __ltu64(((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t18), $l11);
if ($t19) { break 1; }
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l8);
break 2;
} while (false);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
} while (false);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
}
}
