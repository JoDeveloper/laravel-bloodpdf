<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2163 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 64) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 184, $l5);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t1);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t2);
F670::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l4 + 160, $l6);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
__storeI64($l4 + 152, $l7);
if (($addr = $l4 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 148, $t5);
if (($addr = $l4 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
__storeI32($l4 + 144, $l1);
$l8 = (int)(($l6 < -6917529027641081856));
$l1 = ($l8) ? (($l4 + 144) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
$l7 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$t7 = ($l7 === 11);
if ($t7) { break 1; }
$t8 = ($l7 !== 4);
if ($t8) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== 1869903201);
if ($t10) { break 2; }
do {
$t11 = ($l6 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 0);
__storeI64($l0 + 24, 0);
break 3;
} while (false);
do {
$t13 = F21::run($l1, 1051169, 11);
$t14 = $t13;
if ($t14) { break 1; }
do {
$t15 = ($l6 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t16 = ($l5 < 1);
if ($t16) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 5);
__storeI64($l0 + 24, 0);
break 3;
} while (false);
$t17 = F21::run($l1, 1051145, 11);
$t18 = $t17;
if ($t18) { break 1; }
do {
$t19 = ($l6 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t20 = ($l5 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 6);
__storeI64($l0 + 24, 0);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t21 = (($l3 & 1) === 0);
if ($t21) { break 1; }
$t22 = F887::run(($l4 + 144) & 0xFFFFFFFF, 1231056);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 3; }
do {
$t24 = ($l5 < 1);
if ($t24) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l7 + -2) ? $v64 : __add64($l7, -2));
$t25 = (($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t25) { break 2; }
F67::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, 0, $l5);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t26;
__storeI64($l4 + 104, $l7);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 96, $t27);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 88, $t28);
do {
$t29 = ($l6 < 1);
if ($t29) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
F889::run($l4, ($l4 + 88) & 0xFFFFFFFF);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t30;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t31;
do {
$t32 = ($l7 < 1);
if ($t32) { break 1; }
F64::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t33 = ($l5 !== 1);
if ($t33) { break 7; }
$t34 = (((int)(((\unpack('e', \pack('q', $l6))[1]) >= (0.0)))) === 0);
if ($t34) { break 7; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, $l6);
__storeI328($l0 + 8, 4);
break 6;
} while (false);
$t35 = ($l6 < 1);
if ($t35) { break 4; }
break 3;
} while (false);
F45::run(418918927, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = ($l6 < 1);
if ($t36) { break 2; }
} while (false);
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1235::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF, $t37, $t38, $t39, $t40, $t41, $t42, $t43, $t44, $t45, 0.0, 0.0);
do {
$t46 = ($l5 < 1);
if ($t46) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
if (($addr = $l4 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 !== 1);
if ($t48) { break 2; }
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t49;
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t50;
do {
if (($addr = $l4 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t51;
$l1 = $l8 & 255;
$t52 = ($l1 !== 1);
if ($t52) { break 1; }
$t53 = (((int)(($l10 >= (0.0)))) === 0);
if ($t53) { break 1; }
__storeI64($l0 + 24, 0);
__storeF64($l0 + 16, $l10);
$l2 = 1;
__storeI328($l0 + 8, 1);
break 3;
} while (false);
do {
$t54 = ($l1 !== 2);
if ($t54) { break 1; }
$t55 = (((int)(($l9 >= (0.0)))) === 0);
if ($t55) { break 1; }
__storeI64($l0 + 24, 0);
__storeF64($l0 + 16, $l9);
__storeI328($l0 + 8, 2);
break 2;
} while (false);
$t56 = (($l8 & 255) !== 3);
if ($t56) { break 2; }
__storeF64($l0 + 24, $l9);
__storeF64($l0 + 16, $l10);
__storeI328($l0 + 8, 3);
} while (false);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
