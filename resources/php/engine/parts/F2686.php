<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2686 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 40, 0);
__storeI64($l11 + 32, 0);
__storeI64($l11 + 24, 0);
$l5 = ((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))) ? $l5 : 8;
$l12 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l4 + 328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t0;
$l14 = ((($l13 < 8)) ? $l13 : 8);
F868::run(($l11 + 24) & 0xFFFFFFFF, ((($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l14);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 0);
if ($t1) { break 2; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
__storeI64($l11 + 16, $l12);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t3);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t4);
do {
do {
$t5 = ($l12 > 0);
if ($t5) { break 1; }
$t6 = ($l12 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run($l11);
} while (false);
$t7 = F74::run(($l11 + 24) & 0xFFFFFFFF, 24, 3165060921);
$l13 = $t7;
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t8);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t9);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t10);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = F2679::run($l0, $l1, $l2, $l3, $t11, $t12, $t13, $l6, $l7, $l8, $l9, $l10);
$l5 = $t14;
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
return $l5;
}
}
