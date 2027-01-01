<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1403 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l3 = 0;
do {
if (($addr = $l1 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l2 & 65535) >= $t0);
if ($t1) { break 1; }
if (($addr = $l1 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$l5 = $l2 & 65535;
$t4 = __loadI6432U($l1 + 712);
$l6 = $t4;
if (($addr = $l1 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
do {
do {
if (($addr = $l1 + 770) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t8 = $t7;
if ($t8) { break 1; }
$l6 = __add64(($l5 << (1 & 63)), $l6);
$t9 = __ltu64($l7, ((\is_int($v64 = $l6 + 4) ? $v64 : __add64($l6, 4))));
if ($t9) { break 3; }
$t10 = F256::run($l2, $l7, $l6);
$l5 = ($t10 & 65535) << (1 & 63);
$t11 = F256::run($l2, $l7, (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2)));
$l6 = ($t11 & 65535) << (1 & 63);
break 2;
} while (false);
$l6 = __add64(($l5 << (2 & 63)), $l6);
$t12 = __ltu64($l7, ((\is_int($v64 = $l6 + 8) ? $v64 : __add64($l6, 8))));
if ($t12) { break 2; }
$t13 = F255::run($l2, $l7, $l6);
$l5 = $t13;
$t14 = F255::run($l2, $l7, (\is_int($v64 = $l6 + 4) ? $v64 : __add64($l6, 4)));
$l6 = $t14;
} while (false);
$t15 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
$t16 = __ltu64(((\is_int($v64 = $l6 - $l5) ? $v64 : __sub64($l6, $l5))), 10);
if ($t16) { break 1; }
$t17 = __loadI6432U($l1 + 720);
$l5 = (\is_int($v64 = $l5 + $t17) ? $v64 : __add64($l5, $t17));
$t18 = __ltu64($l7, ((\is_int($v64 = $l5 + 10) ? $v64 : __add64($l5, 10))));
if ($t18) { break 1; }
$t19 = F261::run($l2, $l7, (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2)));
$l1 = $t19;
$t20 = F261::run($l2, $l7, (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4)));
$l3 = $t20;
$t21 = F261::run($l2, $l7, (\is_int($v64 = $l5 + 6) ? $v64 : __add64($l5, 6)));
$l8 = $t21;
$t22 = F261::run($l2, $l7, (\is_int($v64 = $l5 + 8) ? $v64 : __add64($l5, 8)));
$l2 = $t22;
$l9 = __fdiv((1000.0), ((float)$l4));
__storeF64($l0 + 8, $l9 * ((float)__s32((__s16_32($l1 & 65535)))));
__storeF64($l0 + 16, $l9 * ((float)__s32((__s16_32($l3 & 65535)))));
__storeF64($l0 + 24, $l9 * ((float)__s32((__s16_32($l8 & 65535)))));
__storeF64($l0 + 32, $l9 * ((float)__s32((__s16_32($l2 & 65535)))));
$l3 = 1;
} while (false);
__storeI328($l0, $l3);
}
}
