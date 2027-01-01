<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2636 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = (($l2 & 255) === ($l3 & 255));
if ($t0) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l5 < -6917529027641081856)) ? $l1 : $t4;
$t5 = F2590::run($l7, $l6, 0, $l6, $l2);
$t6 = ($t5 !== $l6);
if ($t6) { break 2; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
__storeI64($l4 + 88, $l5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t8);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t9);
do {
do {
$t10 = ($l5 > 0);
if ($t10) { break 1; }
$t11 = ($l5 !== -5764607523034234880);
if ($t11) { break 2; }
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
} while (false);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t13;
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t14;
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
break 3;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t16;
__storeI64($l4 + 112, $l5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t17);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 96, $t18);
do {
do {
$t19 = ($l5 > 0);
if ($t19) { break 1; }
$t20 = ($l5 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F73::run(($l4 + 96) & 0xFFFFFFFF);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
} while (false);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t22;
if (($addr = $l4 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t23;
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t24;
break 2;
} while (false);
__storeI64($l4 + 160, $l6);
__storeI32($l4 + 152, $l7);
__storeI64($l4 + 144, $l6);
__storeI328($l4 + 143, $l2);
__storeI328($l4 + 142, $l3);
__storeI32($l4 + 136, ($l4 + 142) & 0xFFFFFFFF);
__storeI32($l4 + 132, ($l4 + 143) & 0xFFFFFFFF);
__storeI32($l4 + 128, ($l4 + 144) & 0xFFFFFFFF);
__storeI32($l4 + 124, ($l4 + 152) & 0xFFFFFFFF);
do {
do {
do {
$t25 = ((23 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
__storeI64($l4 + 184, 0);
__storeI64($l4 + 176, 0);
__storeI64($l4 + 168, 0);
$t26 = F2642::run(($l4 + 168) & 0xFFFFFFFF, $l6, ($l4 + 124) & 0xFFFFFFFF);
$l5 = $t26;
$t27 = (($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
F642::run($l4, ($l4 + 168) & 0xFFFFFFFF, $l5, 2095534377);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t28;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t30;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t31;
break 4;
} while (false);
F78::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 2095534377);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t33;
$l1 = ($l9 & 0xFFFFFFFF);
$t34 = F2642::run($l1, $l6, ($l4 + 124) & 0xFFFFFFFF);
$l8 = $t34;
$t35 = (($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t35) { break 2; }
do {
$t36 = ($l8 !== 0);
if ($t36) { break 1; }
F85::run($l9 & 4294967295);
$l8 = 0;
$l2 = 0;
$l1 = 1097352;
$l5 = 0;
break 4;
} while (false);
do {
$t37 = ((23 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
F642::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l8, 2095534377);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t38;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t39;
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t40;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t41;
F85::run($l9 & 4294967295);
break 4;
} while (false);
$l2 = 0;
break 3;
} while (false);
F51::run(1047767188, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l9 & 4294967295);
F51::run(1047767188, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
