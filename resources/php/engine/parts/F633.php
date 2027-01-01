<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F633 {
public static function run($l0, $l1) {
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
$l2 = ($__bloodpdfEngineG0 - 2000) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
do {
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l5 = 0;
break 2;
} while (false);
__storeI64($l2 + 1992, 0);
__storeI64($l2 + 1984, $l3);
__storeI32($l2 + 1980, 0);
__storeI32($l2 + 1976, $l4);
F749::run(($l2 + 1976) & 0xFFFFFFFF, $l3, $l3, 3594784031);
if (($addr = $l2 + 1976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l2 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l2 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
__storeI64($l0 + 2872, $l6);
__storeI64($l0 + 2864, $l3);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l4);
$l5 = (int)(($l6 === 0));
} while (false);
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t8;
__storeI328($l4, 0);
$t9 = ($l7 === 0);
if ($t9) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 1008) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 968);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
__storeI64($l1, 0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
__storeI64($l1 + 8, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
__storeI64($l1 + 16, 0);
__storeI64($l2 + 1896, $l9);
__storeI64($l2 + 1888, $l8);
__storeI64($l2 + 1880, $l6);
if (($addr = $l4 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 984, $t13);
if (($addr = $l4 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 992, $t14);
if (($addr = $l4 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1000, $t15);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1635::run($t16, $t17, $t18);
if (($addr = $l2 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t19);
if (($addr = $l2 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t20);
if (($addr = $l2 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t21);
__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 1008) & 0xFFFFFFFF, 968);
$t22 = ($l3 === 0);
if ($t22) { break 2; }
do {
$t23 = ($l5 === 0);
if ($t23) { break 1; }
__storeI64($l2 + 1992, 0);
__storeI64($l2 + 1984, $l3);
__storeI32($l2 + 1980, 0);
__storeI32($l2 + 1976, $l4);
F749::run(($l2 + 1976) & 0xFFFFFFFF, $l3, $l3, 3594784031);
if (($addr = $l2 + 1976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t24;
if (($addr = $l2 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t25;
if (($addr = $l2 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t26);
__storeI64($l0 + 2864, $l3);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l4);
} while (false);
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
F1617::run($l4);
} while (false);
__storeI328($l4, 1);
__copy($__bloodpdfEngineM, ($l4 + 1) & 0xFFFFFFFF, ($l2 + 9) & 0xFFFFFFFF, 975);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 2000) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1797392015, 24);
throw new \RuntimeException('wasm trap: unreachable');
}
}
