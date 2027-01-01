<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F146 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t3 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l6 + $t5;
$l8 = 0.0;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
$l13 = 0.0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t10 - $l6) - $t11;
$l6 = $t12;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t13 - $l6) - $t14;
$t15 = (((int)(($l14 >= (0.0)))) === 0);
if ($t15) { break 1; }
$l13 = $l14;
$t16 = ($l14 != (0.0));
if ($t16) { break 1; }
$l13 = 0.0;
} while (false);
$l6 = $l6 + $l7;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = ((($t17 - $l10) - $l9) - $l12) - $l11;
$t18 = (((int)(($l7 >= (0.0)))) === 0);
if ($t18) { break 1; }
$l8 = $l7;
$t19 = ($l7 != (0.0));
if ($t19) { break 1; }
$l8 = 0.0;
} while (false);
do {
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t21 = ((\abs(($t20 - $l6))) > (1.0E-9));
if ($t21) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t24 = ((\abs(($t22 - ($l12 + ($l10 + $t23))))) > (1.0E-9));
if ($t24) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = ((\abs(($t25 - $l13))) > (1.0E-9));
if ($t26) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t28 = ((\abs(($t27 - $l8))) > (1.0E-9));
if ($t28) { break 1; }
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t29;
$t30 = ($l2 === 4294967295);
if ($t30) { break 2; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t31;
$t32 = !(($l2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t32) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t33;
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, $l15);
__storeI32($l4 + 44, 0);
__storeI32($l4 + 40, $l1);
F148::run(($l4 + 40) & 0xFFFFFFFF, $l15, $l15, 3766435747);
if (($addr = $l4 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t37;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t38);
__storeI64($l3 + 8, $l15);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l1);
} while (false);
__storeI328((((($l1 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), 0);
break 2;
} while (false);
$t39 = F147::run($l0, $l3);
$l15 = $t39;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 32, $t40);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t41);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t42);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t43);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t44;
$t45 = !(($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t45) { break 3; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t46;
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 !== 0);
if ($t48) { break 1; }
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, $l16);
__storeI32($l4 + 44, 0);
__storeI32($l4 + 40, $l2);
F148::run(($l4 + 40) & 0xFFFFFFFF, $l16, $l16, 3766435747);
if (($addr = $l4 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t49;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t50;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t51);
__storeI64($l3 + 8, $l16);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeI328((($l2 + 112) & 0xFFFFFFFF), 1);
__copy($__bloodpdfEngineM, ($l2 + 113) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, 39);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1883217873, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1883217873, 113);
throw new \RuntimeException('wasm trap: unreachable');
}
}
