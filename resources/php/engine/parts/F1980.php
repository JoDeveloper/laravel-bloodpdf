<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1980 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 80) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 216, $l3);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 208, $l4);
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 204, $t2);
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l2 + 200, $l1);
F1885::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF, 0);
do {
do {
if (($addr = $l2 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
__storeI32($l2 + 108, 0);
__storeI64($l2 + 120, (($l3 === 0)) ? 0 : -5764607523034234880);
$l7 = (int)(($l3 < -6917529027641081856));
__storeI32($l2 + 104, ($l7) ? (($l2 + 200) & 0xFFFFFFFF) : $l1);
$l3 = ($l7) ? (((($l3 >> 56) & 255)) & 31) : $l4;
__storeI64($l2 + 112, $l3);
do {
$t8 = (($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
F521::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, $l5, $l3, 1, 1479926413);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 168, $t9);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 160, $t10);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t11);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
__storeI64($l2 + 144, $l3);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 136, $t13);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 128, $t14);
do {
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
F1744::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t17;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t18;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t19);
__storeI64($l0 + 24, $l4);
__storeI32($l0 + 20, 0);
__storeI32($l0 + 16, $l1);
do {
$t20 = ($l3 < 1);
if ($t20) { break 1; }
F64::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 8, $l6);
$l1 = 1;
break 3;
} while (false);
F48::run(739963206, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
$t21 = ($l3 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
