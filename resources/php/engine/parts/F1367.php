<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1367 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
$l10 = 0;
do {
$t0 = ($l7 >= 16);
if ($t0) { break 1; }
do {
do {
$t1 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l9 = $t1;
$t2 = ($l9 === 0);
if ($t2) { break 1; }
$l11 = ($l7 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ((((__mul32((($l9 & 0xFFFFFFFF)), 104)) + $t3) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l9 === 0);
if ($t4) { break 2; }
do {
do {
do {
$t5 = __loadI32((($l7 + 84) & 0xFFFFFFFF));
$l12 = $t5;
$t6 = !(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$t7 = __loadI328U((((($l5 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t8 = (($t7 & 6) === 2);
if ($t8) { break 2; }
} while (false);
do {
$t9 = __loadI328U((($l7 + 102) & 0xFFFFFFFF));
$t10 = ($t9 !== 3);
if ($t10) { break 1; }
do {
$t11 = __loadF64((($l7 + 56) & 0xFFFFFFFF));
$l13 = $t11;
$t12 = (((int)(($l13 > (-1.0E+30)))) === 0);
if ($t12) { break 1; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = \unpack('q', \pack('e', ($l13 + $t13)))[1];
break 7;
} while (false);
do {
$t14 = __loadI6416U((($l7 + 100) & 0xFFFFFFFF));
$l10 = $t14;
$t15 = ($l10 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l7 + 96);
$t17 = F89::run($l3, __add64(((\is_int($v64 = $l10 + $t16) ? $v64 : __add64($l10, $t16))), -1));
$l10 = \unpack('q', \pack('e', $t17))[1];
break 7;
} while (false);
$t18 = __loadI64((($l7 + 40) & 0xFFFFFFFF));
$l10 = $t18;
$t19 = ($l10 === 0);
if ($t19) { break 1; }
$t20 = __loadI32((($l7 + 32) & 0xFFFFFFFF));
$l12 = ($t20 + (__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t21 = __loadI328U((($l12 + 4294967294) & 0xFFFFFFFF));
$t22 = (($t21 & 14) !== 12);
if ($t22) { break 1; }
$t23 = __loadF64((($l12 + 4294967216) & 0xFFFFFFFF));
$l13 = $t23;
$t24 = __loadF64((($l12 + 4294967200) & 0xFFFFFFFF));
$l14 = $t24;
$t25 = __loadI32((($l12 + 4294967280) & 0xFFFFFFFF));
F110::run(($l8 + 16) & 0xFFFFFFFF, $t25, $l2);
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = \unpack('q', \pack('e', (($l14 + $l13) + $t26)))[1];
break 6;
} while (false);
F1367::run($l8, $l7, $l2, $l3, $l4, $l5, $l6, $l11);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 === 1);
if ($t28) { break 2; }
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l7 = ($l7 + 4294967192) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t29;
break 2;
} while (false);
do {
$t30 = __loadI6416U($l1 + 100);
$l9 = $t30;
$t31 = (((int)(($l9 === 0))) === 0);
if ($t31) { break 1; }
$l9 = 0;
$l10 = 0;
break 3;
} while (false);
$t32 = __loadI6432U($l1 + 96);
$t33 = F89::run($l3, __add64(((\is_int($v64 = $l9 + $t32) ? $v64 : __add64($l9, $t32))), -1));
$l10 = \unpack('q', \pack('e', $t33))[1];
} while (false);
$l9 = 1;
} while (false);
__storeI64($l0, $l9);
__storeI64($l0 + 8, $l10);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
}
}
