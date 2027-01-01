<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F132 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l16 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l1 === 4294967295)) ? $t1 : $l1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
__storeI64($l16 + 112, 0);
__storeI64($l16 + 120, 0);
__storeI64($l16 + 128, 0);
__storeI64($l16 + 136, 0);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t3 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l16 + 144) & 0xFFFFFFFF, $l17, $l14);
F143::run(($l16 + 176) & 0xFFFFFFFF, $l17);
$l17 = ($l0 + 2000) & 0xFFFFFFFF;
$t4 = F144::run($l17, ($l16 + 112) & 0xFFFFFFFF);
$l18 = $t4;
$l14 = $l6 + $l7;
__storeF64($l16 + 104, ($l14 + $l8) + $l9);
__storeF64($l16 + 96, $l10);
$l6 = $l5 - $l6;
__storeF64($l16 + 88, $l6 - $l8);
__storeF64($l16 + 80, $l3);
__storeI64($l16 + 24, 0);
__storeI64($l16 + 32, 0);
__storeI64($l16 + 40, 0);
F145::run(($l16 + 208) & 0xFFFFFFFF, 1, ($l16 + 80) & 0xFFFFFFFF, $l1, $l18, $l12, $l13, ($l16 + 24) & 0xFFFFFFFF);
__storeF64($l16 + 72, $l14);
__storeF64($l16 + 64, $l11);
__storeF64($l16 + 56, $l6);
__storeF64($l16 + 48, $l4);
$l1 = ($l0 + 3080) & 0xFFFFFFFF;
F146::run(($l16 + 208) & 0xFFFFFFFF, ($l16 + 48) & 0xFFFFFFFF, $l17, $l1);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t5;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $t6) === 0);
if ($t7) { break 1; }
$t8 = F147::run(($l16 + 208) & 0xFFFFFFFF, $l1);
$l19 = $t8;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t9;
__storeI64($l16 + 16, $l20);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t10);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t11);
do {
do {
$t12 = ($l20 > 0);
if ($t12) { break 1; }
$t13 = ($l20 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F73::run($l16);
} while (false);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t14;
$t15 = !(($l19 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t15) { break 3; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t16;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l16 + 328, 0);
__storeI64($l16 + 320, $l20);
__storeI32($l16 + 316, 0);
__storeI32($l16 + 312, $l2);
F148::run(($l16 + 312) & 0xFFFFFFFF, $l20, $l20, 1864564431);
if (($addr = $l16 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
if (($addr = $l16 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t20;
if (($addr = $l16 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t21);
__storeI64($l0 + 3088, $l20);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l19 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l0 = ($l2 + 264) & 0xFFFFFFFF;
do {
$t22 = __loadI64((($l2 + 280) & 0xFFFFFFFF));
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run($l0);
} while (false);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t24);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t25);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t26);
} while (false);
F113::run($l15, ($l16 + 208) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l16 + 336) & 0xFFFFFFFF;
return;
} while (false);
F48::run(932282215, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(932282215, 77);
throw new \RuntimeException('wasm trap: unreachable');
}
}
