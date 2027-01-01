<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2051 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1895::run(($l3 + 144) & 0xFFFFFFFF, $l0, $l1, 1234920);
do {
if (($addr = $l3 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 192, $t2);
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t3);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 176, $t4);
F65::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
__storeI64($l3 + 136, $l4);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
__storeI64($l3 + 128, $l5);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 120, $t7);
do {
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t10 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) === 0);
if ($t10) { break 1; }
do {
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 1; }
if (($addr = $l2 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
do {
do {
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l8 = 0;
break 2;
} while (false);
__storeI64($l3 + 216, 0);
__storeI64($l3 + 208, $l6);
__storeI32($l3 + 204, 0);
__storeI32($l3 + 200, $l7);
F2052::run(($l3 + 200) & 0xFFFFFFFF, $l6, $l6);
if (($addr = $l3 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
__storeI64($l2 + 296, $l5);
__storeI64($l2 + 288, $l6);
__storeI32($l2 + 284, 0);
__storeI32($l2 + 280, $l7);
$l8 = (int)(($l5 === 0));
} while (false);
F2053::run($l7, ($l3 + 120) & 0xFFFFFFFF, $l1);
F873::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t19;
__storeI64($l3 + 88, $l5);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 80, $t20);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t21);
F1744::run($l3, ($l3 + 72) & 0xFFFFFFFF);
__storeI32($l3 + 100, 0);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t22;
__storeI64($l3 + 112, $l9);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 104, $t23);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 96, $t24);
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$t26 = F63::run(1228536, ($l3 + 96) & 0xFFFFFFFF);
$l0 = $t26;
do {
$t27 = ($l9 < 1);
if ($t27) { break 1; }
F64::run(($l3 + 96) & 0xFFFFFFFF);
} while (false);
do {
$t28 = ($l0 >= 7);
if ($t28) { break 1; }
$t29 = __loadI64((($l0 << (3 & 31)) & 0xFFFFFFFF) + 1228984);
$l5 = $t29;
$t30 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t30) { break 4; }
$l0 = ($l5 & 0xFFFFFFFF);
do {
$t31 = ($l8 === 0);
if ($t31) { break 1; }
__storeI64($l3 + 216, 0);
__storeI64($l3 + 208, $l6);
__storeI32($l3 + 204, 0);
__storeI32($l3 + 200, $l7);
F2052::run(($l3 + 200) & 0xFFFFFFFF, $l6, $l6);
if (($addr = $l3 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t32;
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 296, $t34);
__storeI64($l2 + 288, $l5);
__storeI32($l2 + 284, 0);
__storeI32($l2 + 280, $l7);
} while (false);
F2053::run(($l7 + (($l0 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l1);
$t35 = ($l4 >= 1);
if ($t35) { break 5; }
break 6;
} while (false);
$t36 = ($l4 < 1);
if ($t36) { break 5; }
break 4;
} while (false);
F48::run(90041111, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = ($l4 >= 1);
if ($t37) { break 2; }
break 3;
} while (false);
F48::run(90041111, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
