<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1693 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F497::run(($l8 + 200) & 0xFFFFFFFF, $l1, $t0);
do {
do {
do {
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2;
$t3 = !(($l9 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t4 + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t5;
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t9;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t10;
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t11;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t12;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t13;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t14;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t15;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t16;
if (($addr = $l8 + 3285) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = $t17;
if ($t18) { break 2; }
do {
$t19 = $l5 & 1;
if ($t19) { break 1; }
__storeI64($l8 + 2903, 0);
__storeI64($l8 + 2896, 0);
__storeI64($l8 + 960, 0);
__storeI64($l8 + 968, 0);
$l21 = 0.0;
$l17 = 0.0;
$l13 = 0.0;
} while (false);
$t20 = $l6 & 1;
if ($t20) { break 3; }
__storeI64($l8 + 2935, 0);
__storeI64($l8 + 2928, 0);
__storeI64($l8 + 976, 0);
__storeI64($l8 + 984, 0);
$l19 = 0.0;
$l11 = 0.0;
$l15 = 0.0;
break 3;
} while (false);
F48::run(175180376, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = ($l6 & 1) ? $l19 : (0.0);
$l21 = ($l5 & 1) ? $l21 : (0.0);
} while (false);
$t21 = F139::run($l1, ($l8 + 200) & 0xFFFFFFFF);
$l9 = $t21;
__storeF64($l8 + 88, $l10);
__storeF64($l8 + 80, $l11);
__storeF64($l8 + 72, $l12);
__storeF64($l8 + 64, $l13);
__storeF64($l8 + 56, $l14);
__storeF64($l8 + 48, $l15);
__storeF64($l8 + 40, $l16);
__storeF64($l8 + 32, $l17);
__storeF64($l8 + 24, $l18);
__storeF64($l8 + 16, $l19);
__storeF64($l8 + 8, $l20);
__storeF64($l8, $l21);
$l6 = ($l1 + 2000) & 0xFFFFFFFF;
$t22 = F144::run($l6, $l8);
$l5 = $t22;
if (($addr = $l2 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
F145::run(($l8 + 96) & 0xFFFFFFFF, $t23, $l3, $l9, $l5, 0, 0, $l7);
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 176, $t24);
F146::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l6, ($l1 + 3080) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l8 + 96) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l8 + 3328) & 0xFFFFFFFF;
}
}
