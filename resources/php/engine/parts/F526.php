<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F526 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 6384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l6 + 3256) & 0xFFFFFFFF, ($t2 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 3256) & 0xFFFFFFFF);
if (($addr = $l6 + 6291) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t3;
if (($addr = $l6 + 4720) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t4;
do {
if (($addr = $l6 + 5848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 < 1);
if ($t6) { break 1; }
F64::run(($l6 + 5832) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 5836, 0);
__storeI32($l6 + 5832, 1097352);
__storeI64($l6 + 5844, 0);
if (($addr = $l6 + 6291) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t7;
__storeI32($l6 + 5852, 0);
__storeI328($l6 + 6291, (($l9 === 2)) ? 0 : $l9);
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 3256) & 0xFFFFFFFF, 3128);
$t8 = F139::run($l1, ($l6 + 24) & 0xFFFFFFFF);
$l10 = $t8;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
$l12 = $l3;
$t10 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l11);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l9);
F527::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t14;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t15;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t16);
__storeI64($l1 + 1424, $l11);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
if (($addr = $l1 + 3669) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t17;
__storeI328($l1 + 3669, 1);
$l13 = 1.0;
$l14 = 1.0;
do {
if (($addr = $l1 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t18;
$t19 = ($l15 < (1.0));
if ($t19) { break 1; }
$l14 = 1.0;
$t20 = ($l15 != $l15);
if ($t20) { break 1; }
$l14 = $l15;
$t21 = ($l15 != (1.0));
if ($t21) { break 1; }
$l14 = 1.0;
} while (false);
$l9 = 2096143 >> ($l7 & 31);
$l7 = (int)(($l8 === 0));
do {
if (($addr = $l1 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t22;
$t23 = ($l15 < (1.0));
if ($t23) { break 1; }
$t24 = ($l15 != $l15);
if ($t24) { break 1; }
$l13 = $l15;
$t25 = ($l15 != (1.0));
if ($t25) { break 1; }
$l13 = 1.0;
} while (false);
$l9 = $l7 & $l9;
F317::run(($l6 + 3152) & 0xFFFFFFFF, $l1, $l2, $l3, $l14, $l13, $l5, 0, 0.0);
if (($addr = $l6 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t26;
do {
do {
if (($addr = $l6 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t27;
$t28 = ((\abs($l14)) > (0.001));
if ($t28) { break 1; }
$t29 = (((int)(((\abs($l15)) > (0.001)))) === 0);
if ($t29) { break 2; }
} while (false);
F112::run($l1, ($l6 + 3152) & 0xFFFFFFFF, -$l14, -$l15);
} while (false);
do {
$t30 = ($l9 === 0);
if ($t30) { break 1; }
F528::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 3152) & 0xFFFFFFFF, $l1, 0);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t31;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t32;
$t33 = (((int)(($l14 > $l15))) === 0);
if ($t33) { break 1; }
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
$t36 = !(($l9 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN));
if ($t36) { break 4; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t37 + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t41 = $l14 - $l15;
$l14 = $t40;
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t42;
$l16 = $t38 + (($t39 + ($t41 + $l14)) + $l13);
if (($addr = $l6 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t44 = (((int)(($l16 < $t43))) === 0);
if ($t44) { break 1; }
do {
if (($addr = $l6 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $l14 + ($l13 + $t45);
$t46 = (((int)(($l15 > ($l14 + (0.01))))) === 0);
if ($t46) { break 1; }
F529::run($l1, ($l6 + 3152) & 0xFFFFFFFF, $l14 - $l15);
} while (false);
__storeF64($l6 + 3168, $l16);
} while (false);
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t47;
$t48 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t48) { break 4; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t49;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l11);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l9);
F527::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t52;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t53;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t54);
__storeI64($l1 + 1424, $l12);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
__storeI328($l1 + 3669, $l10);
__copy($__bloodpdfEngineM, $l0, ($l6 + 3152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 6384) & 0xFFFFFFFF;
return;
} while (false);
F48::run(581547517, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(581547517, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(581547517, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(581547517, 212);
throw new \RuntimeException('wasm trap: unreachable');
}
}
