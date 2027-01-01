<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1801 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
do {
$t0 = ($l4 > 15);
if ($t0) { break 1; }
do {
do {
if (($addr = $l1 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI6432U($l1 + 96);
F1158::run(($l5 + 16) & 0xFFFFFFFF, $l2, $t3);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
break 2;
} while (false);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l7 === 0);
if ($t6) { break 3; }
do {
do {
do {
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t8 + $l4) & 0xFFFFFFFF;
$t9 = __loadI32((($l9 + 84) & 0xFFFFFFFF));
$l10 = $t9;
$t10 = !(($l10 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t11 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = (($t12 & 6) === 2);
if ($t13) { break 2; }
$t14 = F923::run($l10);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = \unpack('q', \pack('e', ($t16 + $t17)))[1];
break 5;
} while (false);
F1801::run($l5, $l9, $l2, $l3, $l8);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 === 1);
if ($t19) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
} while (false);
$l6 = 1;
break 2;
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
