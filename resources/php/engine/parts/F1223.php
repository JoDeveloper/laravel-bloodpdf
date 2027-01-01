<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1223 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__fill($__bloodpdfEngineM, ($l10 + 264) & 0xFFFFFFFF, 0, 112);
do {
do {
do {
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $l2;
$t1 = !(($l11 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI328U((((($t2 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l12 = $t3;
F873::run(($l10 + 8) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l2);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
__storeI64($l10 + 392, $l13);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
__storeI64($l10 + 384, $l14);
if (($addr = $l10 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 380, $t6);
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
__storeI32($l10 + 376, $l15);
do {
$l16 = (int)(($l13 < -6917529027641081856));
$l14 = ($l16) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$t8 = ($l14 !== 4);
if ($t8) { break 1; }
$t9 = __loadI32((($l16) ? (($l10 + 376) & 0xFFFFFFFF) : $l15));
$t10 = ($t9 !== 1752457581);
if ($t10) { break 1; }
do {
$t11 = ($l13 < 1);
if ($t11) { break 1; }
F64::run(($l10 + 376) & 0xFFFFFFFF);
} while (false);
F1224::run(($l10 + 264) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
__copy($__bloodpdfEngineM, ($l10 + 160) & 0xFFFFFFFF, ($l10 + 264) & 0xFFFFFFFF, 104);
F113::run($l9, ($l10 + 160) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t12 = F1225::run(($l10 + 376) & 0xFFFFFFFF, $l12);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
do {
$t14 = ($l13 < 1);
if ($t14) { break 1; }
F64::run(($l10 + 376) & 0xFFFFFFFF);
} while (false);
F1226::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
F113::run($l9, ($l10 + 56) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t15 = ($l14 !== 3);
if ($t15) { break 1; }
$t16 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 376) & 0xFFFFFFFF) : $l15, 1056982, 3);
$t17 = $t16;
if ($t17) { break 1; }
do {
$t18 = ($l13 < 1);
if ($t18) { break 1; }
F64::run(($l10 + 376) & 0xFFFFFFFF);
} while (false);
F1227::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
F113::run($l9, ($l10 + 56) & 0xFFFFFFFF);
break 5;
} while (false);
$t19 = F1228::run(($l10 + 376) & 0xFFFFFFFF);
$l12 = $t19;
do {
$t20 = ($l13 < 1);
if ($t20) { break 1; }
F64::run(($l10 + 376) & 0xFFFFFFFF);
} while (false);
do {
$t21 = (($l12 & 1) === 0);
if ($t21) { break 1; }
F1229::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5);
F113::run($l9, ($l10 + 56) & 0xFFFFFFFF);
break 5;
} while (false);
$l12 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = !(($l11 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t25 = __loadI32((($t24 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t25;
} while (false);
do {
$t26 = F1230::run($l0, $l12, $l3, $l4);
$l15 = $t26;
$t27 = ($l15 === $l12);
if ($t27) { break 1; }
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t28;
$t29 = !(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t29) { break 3; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t30;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l10 + 72, 0);
__storeI64($l10 + 64, $l13);
__storeI32($l10 + 60, 0);
__storeI32($l10 + 56, $l12);
F527::run(($l10 + 56) & 0xFFFFFFFF, $l13, $l13, 3000869945);
if (($addr = $l10 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t33;
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t34;
if (($addr = $l10 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t35);
__storeI64($l0 + 1424, $l13);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l12);
} while (false);
__storeI32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = !(($l15 ^ \PHP_INT_MIN) < ($t36 ^ \PHP_INT_MIN));
if ($t37) { break 3; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = __loadI328U((((($t38 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l12 = $t39;
$t40 = ($l12 > 9);
if ($t40) { break 1; }
do {
do {
$l15 = (1 << ($l12 & 31)) & 0xFFFFFFFF;
$t41 = $l15 & 48;
if ($t41) { break 1; }
$t42 = $l15 & 192;
if ($t42) { break 2; }
$t43 = ((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 768) === 0);
if ($t43) { break 3; }
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1231::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t44, $t45);
F113::run($l9, ($l10 + 56) & 0xFFFFFFFF);
break 7;
} while (false);
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1232::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t46, $t47);
F113::run($l9, ($l10 + 56) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1233::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t48, $t49);
F113::run($l9, ($l10 + 56) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l10 + 48, 0);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 32, 0);
F1234::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l10 + 32) & 0xFFFFFFFF, $l9);
break 4;
} while (false);
F48::run(1500434972, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1500434972, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1500434972, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 400) & 0xFFFFFFFF;
}
}
