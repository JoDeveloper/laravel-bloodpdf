<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1149 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 <= (0.0));
if ($t2) { break 1; }
$t3 = F147::run($l1, ($l0 + 3080) & 0xFFFFFFFF);
$l5 = $t3;
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
$l1 = __mul32((($l5 & 0xFFFFFFFF)), 696);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === 0);
if ($t9) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, $l2, 80);
__storeF64($l4 + 32, $l9);
__storeF64($l4 + 16, $l10);
$t10 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t10) { break 3; }
do {
$t11 = ($l6 !== 0);
if ($t11) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l7);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l8);
F148::run(($l4 + 88) & 0xFFFFFFFF, $l7, $l7, 1267074465);
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
__storeI64($l0 + 3096, $l6);
__storeI64($l0 + 3088, $l7);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l8);
} while (false);
F816::run(((($l8 + $l1) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(633537232, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
