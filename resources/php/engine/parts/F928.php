<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F928 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__storeI64($l0 + 8, 0);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
__storeI64($l0, 0);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l0 + 16, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t5;
$l9 = ($l8 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l7) ? $l1 : $t6;
$l6 = $l3;
$l1 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
__copy($__bloodpdfEngineM, $l2, $l1, 80);
do {
$t8 = ($l5 !== 0);
if ($t8) { break 1; }
F929::run($l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, $l2, 80);
do {
do {
do {
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l11 < -6917529027641081856));
$t11 = ((($l7) ? (((($l11 >> 56) & 255)) & 31) : $t10) !== $l8);
if ($t11) { break 1; }
$t12 = ($l8 === 0);
if ($t12) { break 2; }
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = F21::run(($l7) ? (($l2 + 80) & 0xFFFFFFFF) : $t13, $l10, $l9);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$t16 = F74::run($l0, 80, 1240453659);
__copy($__bloodpdfEngineM, $t16, $l2, 80);
break 2;
} while (false);
F930::run($l2);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t17 = __loadI64(0 + 1298456);
$l6 = $t17;
$l11 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1)))) | ($l6 & -4294967296));
F931::run($l4, ($l4) ? ((($l5 === 0)) ? $l3 : 0) : $l3, $l5);
__storeI6432(0 + 1298456, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
