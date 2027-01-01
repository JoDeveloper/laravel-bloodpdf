<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2437 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l12 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 80, $t0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 72, $t1);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 64, $t2);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 56, $t3);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 88, $t4);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 96, $t5);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 104, $t6);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 112, $t7);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 120, $t8);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 128, $t9);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 136, $t10);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 144, $t11);
$t12 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l12 + 56) & 0xFFFFFFFF);
$l4 = $t12;
__storeI64($l12 + 32, 0);
__storeI64($l12 + 24, 0);
__storeF64($l12 + 48, $l8);
__storeF64($l12 + 40, $l7);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l12 + 16, 0);
F145::run(($l12 + 152) & 0xFFFFFFFF, 2, ($l12 + 24) & 0xFFFFFFFF, $l3, $l4, $l9, $l10, $l12);
do {
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !(($l2 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = __loadI32((((($t15 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l6 = $t16;
$t17 = ($l6 === 0);
if ($t17) { break 1; }
$l3 = ($l1 + 1752) & 0xFFFFFFFF;
$l13 = $l10 & 65535;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l13 === 0);
if ($t18) { break 2; }
$l5 = ($l9 + $l4) & 0xFFFFFFFF;
$t19 = ($l5 < $l9);
if ($t19) { break 4; }
F105::run($l3, $l5, $l6);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F872::run($l1, ($l12 + 152) & 0xFFFFFFFF, $l2, $l11);
__copy($__bloodpdfEngineM, $l0, ($l12 + 152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l12 + 256) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1400640070, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1400640070, 41);
throw new \RuntimeException('wasm trap: unreachable');
}
}
