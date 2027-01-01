<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F486 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l8 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ((((__mul32((($l9 & 0xFFFFFFFF)), 136)) + $t1) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l11 = $l6 & 255;
$l12 = $l5 & 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l9 === 0);
if ($t2) { break 2; }
$t3 = __loadI328U((($l10 + 4294967208) & 0xFFFFFFFF));
$l5 = ($t3) ? (($l10 + 4294967216) & 0xFFFFFFFF) : $l3;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 208, $t4);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 216, $t5);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 224, $t6);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 232, $t7);
$t8 = __loadI32((($l10 + 32) & 0xFFFFFFFF));
$l5 = $t8;
do {
do {
$t9 = __loadI328U((($l10 + 44) & 0xFFFFFFFF));
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l5 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 5; }
$t13 = __loadI32((($l10 + 36) & 0xFFFFFFFF));
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI32((((($t14 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t16 = __loadI328U((($l10 + 45) & 0xFFFFFFFF));
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$t19 = __loadF64((($l10 + 16) & 0xFFFFFFFF));
$t20 = __loadF64((($l10 + 24) & 0xFFFFFFFF));
F1111::run($l8, $l0, $l1, $t13, $t15, ($l10 + 4294967272) & 0xFFFFFFFF, ($l8 + 208) & 0xFFFFFFFF, ($l10 + 4294967248) & 0xFFFFFFFF, $l4, $t16, $t17, $t18, $t19, $t20);
break 2;
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t22;
$t23 = __loadI328U((($l10 + 45) & 0xFFFFFFFF));
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t25 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$t26 = __loadF64((($l10 + 16) & 0xFFFFFFFF));
$t27 = __loadF64((($l10 + 24) & 0xFFFFFFFF));
F1112::run($l8, $l0, $l1, $l5, ($l8 + 208) & 0xFFFFFFFF, ($l10 + 4294967248) & 0xFFFFFFFF, (($l13 === 0)) ? 1298688 : $t21, $l13, $l4, $t23, $t24, $t25, $t26, $t27);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 104) & 0xFFFFFFFF, $l8, 104);
do {
$t28 = ($l11 === 0);
if ($t28) { break 1; }
if (($addr = $l8 + 207) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l8 + 207, $t29 | $l6);
} while (false);
do {
do {
do {
$t30 = ($l12 === 0);
if ($t30) { break 1; }
$t31 = F1773::run(($l8 + 104) & 0xFFFFFFFF, $l3, $l0, $l1, 0);
$t32 = $t31 & 1;
if ($t32) { break 2; }
} while (false);
F113::run($l7, ($l8 + 104) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l8 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t33, $t34, $t35);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l10 = ($l10 + 4294967160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F320::run($t36, $t37, $t38);
$__bloodpdfEngineG0 = ($l8 + 240) & 0xFFFFFFFF;
return;
} while (false);
F48::run(928833748, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
