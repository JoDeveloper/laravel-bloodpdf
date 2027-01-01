<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1366 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
do {
$t0 = ($l6 > 15);
if ($t0) { break 1; }
do {
do {
do {
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 3);
if ($t2) { break 1; }
do {
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = (((int)(($l9 > (-1.0E+30)))) === 0);
if ($t4) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = \unpack('q', \pack('e', ($l9 + $t5)))[1];
break 4;
} while (false);
if (($addr = $l1 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 === 0);
if ($t7) { break 2; }
$t8 = __loadI6432U($l1 + 96);
$t9 = F89::run($l2, $t8);
$l10 = \unpack('q', \pack('e', $t9))[1];
break 3;
} while (false);
if (($addr = $l1 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = __loadI6432U($l1 + 96);
$t13 = F89::run($l2, $t12);
$l10 = \unpack('q', \pack('e', $t13))[1];
break 2;
} while (false);
$l11 = ($l6 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l10 === 0);
if ($t15) { break 3; }
do {
do {
do {
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t16 + $l6) & 0xFFFFFFFF;
$t17 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l13 = $t17;
$t18 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = __loadI328U((((($l4 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t20 = (($t19 & 6) === 2);
if ($t20) { break 2; }
} while (false);
F1366::run($l7, $l12, $l2, $l3, $l4, $l5, $l11);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 === 1);
if ($t22) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23;
} while (false);
$l8 = 1;
break 2;
} while (false);
$l10 = 0;
} while (false);
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
