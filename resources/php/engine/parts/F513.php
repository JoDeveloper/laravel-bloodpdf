<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F513 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l9 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F78::run($l9, 0, 0, 0, 104, 1, 0, 2060612617);
__storeI64($l9 + 176, 0);
__storeI32($l9 + 172, 0);
__storeI64($l9 + 128, 0);
__storeI64($l9 + 136, 0);
__storeI64($l9 + 144, 0);
__storeI64($l9 + 152, 0);
__storeI64($l9 + 160, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 184, $t0);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 168, $t1);
F1234::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l9 + 152) & 0xFFFFFFFF, ($l9 + 128) & 0xFFFFFFFF, ($l9 + 168) & 0xFFFFFFFF);
if (($addr = $l9 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
if (($addr = $l9 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
do {
do {
do {
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
$t5 = ($l11 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 24) & 0xFFFFFFFF, $l6, 104);
$t6 = __loadI64(0 + 1298456);
$l12 = $t6;
$l13 = $l12 & 4294967295;
__storeI64(0 + 1298456, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1)))) | ($l12 & -4294967296));
$t7 = ($l10 === 0);
if ($t7) { break 2; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l7 = ($l6 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l11 === 0))) === 0);
if ($t8) { break 1; }
$l11 = 0;
break 4;
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t9, $t10, $t11);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = __loadI64(0 + 1298456);
$l11 = $t12;
$l13 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1)))) | ($l11 & -4294967296));
F153::run($l6, 0, $l10);
__storeI6432(0 + 1298456, $l11);
F632::run($l0, 0, 0);
break 2;
} while (false);
F153::run($l6, $l11, $l10);
__storeI6432(0 + 1298456, $l13);
__copy($__bloodpdfEngineM, $l0, ($l9 + 24) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 192) & 0xFFFFFFFF;
}
}
