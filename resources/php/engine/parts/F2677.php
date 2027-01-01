<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2677 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
$t0 = F2674::run($l0, $l1, $l2, $l3, $l6);
$l9 = $t0;
$t1 = ($l9 === 0);
if ($t1) { break 1; }
$l8 = 0;
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, 0);
__storeI64($l7 + 24, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7 + 16, 0);
$l10 = 0;
do {
do {
$t2 = !(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
$t3 = __loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = ($t3 !== 125);
if ($t4) { break 1; }
$t5 = F74::run($l5, 56, 1482472315);
$l0 = $t5;
__storeI328($l0, 5);
__fill($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, 0, 48);
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
break 4;
} while (false);
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
$l2 = (((1541 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? 256 : ((__divu(((($l2 & 0xFFFFFFFF)) & 65535), 6)));
$t7 = ($l2 === 0);
if ($t7) { break 2; }
$l8 = ((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l2 : $l4;
F868::run(($l7 + 24) & 0xFFFFFFFF, $l8);
F2186::run($l7, $l8);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
if (($addr = $l7 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
break 2;
} while (false);
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
} while (false);
$t14 = F2679::run($l0, $l1, $l9, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)), $l14, $l13, $l12, $l10, $l11, $l8, $l5, $l6);
$l8 = $t14;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return $l8;
}
}
