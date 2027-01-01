<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F512 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F78::run($l10, 0, 0, 0, 104, 1, 0, 483115785);
__storeI64($l10 + 160, 0);
__storeI32($l10 + 156, 0);
__storeI64($l10 + 128, 0);
__storeI64($l10 + 136, 0);
__storeI64($l10 + 144, 0);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 168, $t0);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l10 + 152, $t1);
F2072::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, ($l10 + 128) & 0xFFFFFFFF, ($l10 + 152) & 0xFFFFFFFF);
if (($addr = $l10 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
if (($addr = $l10 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
do {
do {
do {
if (($addr = $l10 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t4;
$t5 = ($l12 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 24) & 0xFFFFFFFF, $l7, 104);
$t6 = __loadI64(0 + 1298456);
$l13 = $t6;
$l14 = $l13 & 4294967295;
__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)))) | ($l13 & -4294967296));
$t7 = ($l11 === 0);
if ($t7) { break 2; }
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l9 = ($l7 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l12 === 0))) === 0);
if ($t8) { break 1; }
$l12 = 0;
break 4;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t9, $t10, $t11);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = __loadI64(0 + 1298456);
$l12 = $t12;
$l14 = $l12 & 4294967295;
__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)))) | ($l12 & -4294967296));
F153::run($l7, 0, $l11);
__storeI6432(0 + 1298456, $l12);
F632::run($l0, 0, 0);
break 2;
} while (false);
F153::run($l7, $l12, $l11);
__storeI6432(0 + 1298456, $l14);
__copy($__bloodpdfEngineM, $l0, ($l10 + 24) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 176) & 0xFFFFFFFF;
}
}
