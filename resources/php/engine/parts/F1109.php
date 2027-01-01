<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1109 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l9 = ($__bloodpdfEngineG0 - 3312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F497::run(($l9 + 160) & 0xFFFFFFFF, $l1, $l3);
$l10 = ($l9 + 96) & 0xFFFFFFFF;
do {
do {
if (($addr = $l9 + 3187) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l9 + 2856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 > (0.0));
if ($t3) { break 1; }
if (($addr = $l9 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 > (0.0));
if ($t5) { break 1; }
if (($addr = $l9 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 > (0.0));
if ($t7) { break 1; }
if (($addr = $l9 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 > (0.0));
if ($t9) { break 1; }
F865::run(($l9 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = ($l9 + 2856) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2872) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2888) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2904) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
__storeI32($l9 + 3184, 0);
$t10 = F139::run($l1, ($l9 + 160) & 0xFFFFFFFF);
$l3 = $t10;
} while (false);
__fill($__bloodpdfEngineM, $l10, 0, 64);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 88, $t11);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 80, $t12);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 72, $t13);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 64, $t14);
$t15 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l9 + 64) & 0xFFFFFFFF);
$l4 = $t15;
__storeI64($l9 + 40, 0);
__storeI64($l9 + 32, 0);
__storeF64($l9 + 56, $l6);
__storeF64($l9 + 48, $l5);
__storeI64($l9 + 8, 0);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 24, 0);
F145::run($l0, 13, ($l9 + 32) & 0xFFFFFFFF, $l3, $l4, 0, 0, ($l9 + 8) & 0xFFFFFFFF);
do {
$t16 = F147::run($l0, ($l1 + 3080) & 0xFFFFFFFF);
$l11 = $t16;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
$t18 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t19;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l9 + 3304, 0);
__storeI64($l9 + 3296, $l12);
__storeI32($l9 + 3292, 0);
__storeI32($l9 + 3288, $l4);
F148::run(($l9 + 3288) & 0xFFFFFFFF, $l12, $l12, 2248191925);
if (($addr = $l9 + 3288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
if (($addr = $l9 + 3296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t23;
if (($addr = $l9 + 3304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t24);
__storeI64($l1 + 3088, $l12);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l4);
} while (false);
$l4 = ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 240) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l4 + 248) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4 + 256) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t25, $t26, $t27);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t28);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t29);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t30);
F872::run($l1, $l0, $l2, $l8);
$__bloodpdfEngineG0 = ($l9 + 3312) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1124095962, 92);
throw new \RuntimeException('wasm trap: unreachable');
}
}
