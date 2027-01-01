<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F433 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$l7 = ($l1 + 32) & 0xFFFFFFFF;
$t0 = F66::run($l7, 1240384);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI32($l5 + 28, 0);
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
__storeI64($l5 + 40, (($l8 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l8 < -6917529027641081856));
__storeI32($l5 + 24, ($l9) ? $l7 : $t3);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t4;
__storeI64($l5 + 32, $l8);
$t5 = ($l8 === 0);
if ($t5) { break 3; }
F521::run($l5, ($l5 + 24) & 0xFFFFFFFF, 1, $l8, 0, 3676685193);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
__storeI64($l5 + 72, $l10);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
__storeI64($l5 + 88, $l8);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
__storeI64($l5 + 80, $l11);
__storeI64($l5 + 64, $l8);
__storeI64($l5 + 48, $l10);
__storeI64($l5 + 56, $l11);
do {
do {
$t9 = ($l8 > 0);
if ($t9) { break 1; }
$t10 = ($l8 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F73::run(($l5 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t11 = ($l8 < 1);
if ($t11) { break 1; }
F64::run(($l5 + 72) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI64((($l2 + 88) & 0xFFFFFFFF));
$t14 = F530::run($l2, $t12, $t13, ($l5 + 48) & 0xFFFFFFFF);
$l8 = $t14;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = !(($l8 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t16) { break 2; }
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t17 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t18 = ($l2 === 0);
if ($t18) { break 2; }
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
$t20 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
__storeI328($l0 + 40, 1);
__storeI328($l0, 1);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t21);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t22);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t23);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t24);
if (($addr = $l1 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 72, $t25);
$l1 = ($l3 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 56, $t26);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 48, $t27);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 5; }
F64::run(($l5 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
F48::run(1838342596, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t30 = __loadI64((($l1 + 48) & 0xFFFFFFFF));
$l8 = $t30;
$t31 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$t32 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t31) === 0);
if ($t32) { break 1; }
$l2 = ($l0 + 48) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t33);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t34);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t35);
do {
do {
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t36;
$t37 = ($l8 > 0);
if ($t37) { break 1; }
$t38 = ($l8 !== -5764607523034234880);
if ($t38) { break 2; }
} while (false);
F73::run($l2);
} while (false);
__storeI328($l0 + 40, 0);
__storeI328($l0, 1);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t39);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t40);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t41);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t42);
if (($addr = $l1 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 72, $t43);
break 4;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
__storeI328($l0, 0);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 < 1);
if ($t45) { break 2; }
F64::run(($l5 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
F48::run(1838342596, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 96) & 0xFFFFFFFF;
}
}
