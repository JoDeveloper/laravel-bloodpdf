<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1358 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
if (($addr = $l0 + 3652) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l0 + 3472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l6 + $t1) & 0xFFFFFFFF;
$t2 = ($l7 < $l6);
if ($t2) { break 1; }
$l6 = ($l5 + 272) & 0xFFFFFFFF;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
__storeI64($l5 + 264, $l8);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 256, $t4);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 248, $t5);
do {
do {
$t6 = ($l8 > 0);
if ($t6) { break 1; }
$t7 = ($l8 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t8);
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t9);
if (($addr = $l0 + 3272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t10);
F1011::run($l6);
__storeI328($l0 + 3670, 0);
__storeI328($l0 + 3665, 0);
__storeI32($l5 + 304, $l3);
__storeI32($l5 + 300, $l2);
__storeI32($l5 + 296, $l7);
if (($addr = $l0 + 3596) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 308, $t11);
F526::run(($l5 + 144) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
do {
do {
if (($addr = $l0 + 3670) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 1; }
if (($addr = $l0 + 3665) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 2; }
} while (false);
$t16 = F74::run(($l0 + 3488) & 0xFFFFFFFF, 72, 3394356999);
__copy($__bloodpdfEngineM, $t16, ($l5 + 248) & 0xFFFFFFFF, 72);
break 2;
} while (false);
F1649::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = !(($l3 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN));
if ($t18) { break 2; }
$l4 = ($l5 + 112) & 0xFFFFFFFF;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t19 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t20 = __loadI64((($l3 + 2592) & 0xFFFFFFFF));
__storeI64($l4 + 16, $t20);
$t21 = __loadI64((($l3 + 2576) & 0xFFFFFFFF));
__storeI64($l4, $t21);
$t22 = __loadI64((($l3 + 2584) & 0xFFFFFFFF));
__storeI64($l4 + 8, $t22);
do {
do {
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t23;
$t24 = ($l8 > 0);
if ($t24) { break 1; }
$t25 = ($l8 !== -5764607523034234880);
if ($t25) { break 2; }
} while (false);
F73::run($l4);
} while (false);
__storeI32($l5 + 136, $l7);
__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF, 104);
$t26 = F74::run(($l0 + 3464) & 0xFFFFFFFF, 136, 3394356999);
__copy($__bloodpdfEngineM, $t26, ($l5 + 8) & 0xFFFFFFFF, 136);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F45::run(1697178499, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1697178499, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
