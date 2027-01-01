<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F88 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
if (($addr = $l1 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l1 + 96);
$t3 = F89::run($l2, $t2);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = \unpack('q', \pack('e', ($t3 - $t4)))[1];
break 2;
} while (false);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t6 = (((int)(($l6 === 0))) === 0);
if ($t6) { break 1; }
$l4 = 0;
$l6 = 0;
break 4;
} while (false);
do {
do {
do {
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t7 + $l7) & 0xFFFFFFFF;
$t8 = __loadI32((($l8 + 84) & 0xFFFFFFFF));
$l9 = $t8;
$t9 = !(($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l9 = ($l3 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = (($t10 & 6) === 2);
if ($t11) { break 2; }
if (($addr = $l9 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 2; }
} while (false);
F88::run($l5, $l8, $l2, $l3, $l4);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 1);
if ($t15) { break 2; }
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = \unpack('q', \pack('e', (($t16 - $t17) + (\unpack('e', \pack('q', $t18))[1]))))[1];
} while (false);
$l4 = 1;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
