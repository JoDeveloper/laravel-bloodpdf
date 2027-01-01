<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2740 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t0;
do {
do {
do {
$t1 = $l5 & 1;
if ($t1) { break 1; }
F2744::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l2, $l3, $l2, $l4);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
do {
if (($addr = $l6 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
F2741::run(($l6 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0, 0);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t7;
break 4;
} while (false);
$l8 = 0;
if (($addr = $l6 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 2; }
} while (false);
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
F2744::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l2, $l8, $l2, $l4);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
$l8 = (\is_int($v64 = $l8 - $l3) ? $v64 : __sub64($l8, $l3));
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
if (($addr = $l6 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
F2741::run($l6, $l1, $l2, $l3, $l4, $l8, 1);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
break 2;
} while (false);
do {
$t16 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
F2743::run(($l6 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l8);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t17;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$l2 = 1;
break 2;
} while (false);
F2610::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l4, $l8, (($l7 === 45)) ? (PHP_INT_MIN) : 0);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t20;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l8);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
