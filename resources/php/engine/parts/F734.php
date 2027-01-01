<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F734 {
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
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
$t5 = F74::run(($l0 + 144) & 0xFFFFFFFF, 28, 776222275);
$l9 = $t5;
__storeI64($l9 + 20, 562949953421312);
__storeI64($l9 + 4, -1);
__storeI32($l9, $l1);
$l10 = (int)(($l8 < -6917529027641081856));
$l8 = ($l10) ? (((($l8 >> 56) & 255)) & 31) : $l7;
__storeI6432($l9 + 16, $l8);
__storeI6432($l9 + 12, (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l5);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F469::run(($l0 + 192) & 0xFFFFFFFF, ($l10) ? $l2 : $t6, $l8, 776222275);
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
$t8 = !(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t9;
do {
if (($addr = $l0 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l6);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l2);
F665::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 776222275);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t12;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 160, $t14);
__storeI64($l0 + 152, $l6);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l2);
} while (false);
$l0 = ($l4 & 0xFFFFFFFF);
__storeI32((((($l2 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l0);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
F48::run(388111137, 27);
throw new \RuntimeException('wasm trap: unreachable');
}
}
