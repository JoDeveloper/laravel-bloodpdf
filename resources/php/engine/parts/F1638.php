<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1638 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
F1639::run(($l6 + 32) & 0xFFFFFFFF, $l0, $l1, $l3, $l4);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
$l4 = ($l7 & 0xFFFFFFFF);
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = (((($l4 * 28) & 0xFFFFFFFF)) + 4294967268) & 0xFFFFFFFF;
$l8 = $l2;
$l9 = $l7;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t2 = !(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
do {
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((($t3 + $l4) & 0xFFFFFFFF));
$l10 = $t4;
$t5 = ($l10 >= $l2);
if ($t5) { break 1; }
$t6 = F1640::run($l0, $l1, $l10);
$l11 = $t6;
$t7 = F74::run(($l6 + 8) & 0xFFFFFFFF, 16, 3861285433);
$l12 = $t7;
__storeI32($l12 + 12, $l11);
__storeI32($l12 + 8, 4);
__storeI32($l12 + 4, $l10);
__storeI32($l12, $l3);
} while (false);
$l4 = ($l4 + 4294967268) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1641::run($l0, $l1, ($l6 + 32) & 0xFFFFFFFF, $l5, ($l6 + 8) & 0xFFFFFFFF);
do {
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l6 + 8);
F85::run($t10);
} while (false);
F1642::run(($l6 + 32) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1930642716, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
