<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1125 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
if (($addr = $l0 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = ($l0 + 712) & 0xFFFFFFFF;
$l4 = ($l0 + 688) & 0xFFFFFFFF;
if (($addr = $l0 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
__storeI64($l0 + 464, 0);
if (($addr = $l0 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l0 + 456, 0);
if (($addr = $l0 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
__storeI64($l0 + 472, 0);
$l8 = $l2;
$l0 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { break 2; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 24, $t6);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t7);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t8);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t9);
do {
$t10 = ($l7 !== 0);
if ($t10) { break 1; }
F284::run($l1);
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2267::run($l4, $l5, $l3, $t11);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
F212::run($l4, (($l9 === 0)) ? 1298688 : $t12, $l9);
F721::run($l1);
F98::run($l4, 1094097, 8);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l0 = ($l0 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t14 = __loadI64(0 + 1298456);
$l8 = $t14;
$l9 = $l8 & 4294967295;
__storeI64(0 + 1298456, ((($l9 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1)))) | ($l8 & -4294967296));
F723::run($l6, ($l6) ? ((($l7 === 0)) ? $l2 : 0) : $l2, $l7);
__storeI6432(0 + 1298456, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
