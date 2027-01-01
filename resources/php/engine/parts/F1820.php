<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1820 {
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
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l5) ? $l3 : $t2;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = 1;
$l3 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3 = (($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t4 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l10 = $t4;
$t5 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l5 = (int)(($l10 < -6917529027641081856));
$t6 = ((($l5) ? (((($l10 >> 56) & 255)) & 31) : $t5) !== $l6);
if ($t6) { break 2; }
do {
$t7 = ($l6 === 0);
if ($t7) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = F21::run(($l5) ? $l3 : $t8, $l8, $l7);
$t10 = $t9;
if ($t10) { break 3; }
} while (false);
$l3 = ($l1 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t11);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t12);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t13);
$l3 = 1;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
$t15 = ($l4 > 0);
if ($t15) { break 1; }
$t16 = ($l4 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run($l9);
} while (false);
__storeI328($l0, $l3);
return;
} while (false);
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
}
}
