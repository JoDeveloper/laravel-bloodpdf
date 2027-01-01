<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2172 {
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
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = F2170::run($l1);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
F688::run($l0, $l1, 44);
break 2;
} while (false);
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 0);
F688::run(($l2 + 80) & 0xFFFFFFFF, $l1, 47);
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
do {
do {
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 1; }
F704::run(($l2 + 56) & 0xFFFFFFFF, $l3);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$l6 = $l5;
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$l1 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t8);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 40, $t9);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 32, $t10);
$t11 = F74::run(($l2 + 104) & 0xFFFFFFFF, 24, 2464895189);
$l8 = $t11;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t12);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t13);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t14);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t15 = __loadI64(0 + 1298456);
$l6 = $t15;
$l9 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l9 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1)))) | ($l6 & -4294967296));
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t16;
F344::run($l7, ($l7) ? ((($l9 === 0)) ? $l5 : 0) : $l5, $l9);
__storeI6432(0 + 1298456, $l6);
do {
$t17 = ($l4 === 1);
if ($t17) { break 1; }
$t18 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l6 = $t18;
__storeI64($l2 + 24, $l6);
$t19 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 16, $t19);
$t20 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l2 + 8, $t20);
do {
do {
$t21 = ($l6 > 0);
if ($t21) { break 1; }
$t22 = ($l6 !== -5764607523034234880);
if ($t22) { break 2; }
} while (false);
F73::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l3, $l4, $t23);
$t24 = F74::run(($l2 + 104) & 0xFFFFFFFF, 24, 2464895189);
$l1 = $t24;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t25);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t26);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t27);
break 3;
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l3, 1, $t28);
break 2;
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l3, 0, $t29);
} while (false);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t30);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t31);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t32);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
