<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2025 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 168, 0);
__storeI64($l5 + 160, 0);
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 0);
do {
do {
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t1) === 0);
if ($t2) { break 1; }
F666::run(($l5 + 144) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l5 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4) { break 2; }
__storeI64($l5 + 204, 0);
__storeI32($l5 + 200, 1097352);
__storeI64($l5 + 212, 0);
__storeI32($l5 + 220, 0);
break 3;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
__storeI64($l5 + 216, $l6);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 208, $t6);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 200, $t7);
do {
$t8 = ($l6 > 0);
if ($t8) { break 1; }
$t9 = ($l6 !== -5764607523034234880);
if ($t9) { break 3; }
} while (false);
F73::run(($l5 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 216, $t10);
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 208, $t11);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 200, $t12);
} while (false);
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 312, $t13);
if (($addr = $l5 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 304, $t14);
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 296, $t15);
F65::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 296) & 0xFFFFFFFF);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t16;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l5 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t18;
if (($addr = $l5 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
do {
if (($addr = $l5 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 288, $l6);
__storeI64($l5 + 280, $l7);
__storeI32($l5 + 276, $l4);
__storeI32($l5 + 272, $l3);
do {
do {
do {
$t22 = F66::run(($l5 + 272) & 0xFFFFFFFF, 1240384);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
$l8 = (($l6 >> 56) & 255);
$l4 = (int)(($l6 < -6917529027641081856));
$t24 = __ltu64((($l4) ? ($l8 & 30) : $l7), 2);
if ($t24) { break 1; }
__storeI32($l5 + 124, 0);
__storeI64($l5 + 136, (($l6 === 0)) ? 0 : -5764607523034234880);
$l6 = ($l4) ? ($l8 & 31) : $l7;
__storeI64($l5 + 128, $l6);
__storeI32($l5 + 120, ($l4) ? (($l5 + 272) & 0xFFFFFFFF) : $l3);
F521::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, 1, $l6, 0, 3460364709);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
__storeI64($l5 + 248, $l7);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t26;
__storeI64($l5 + 264, $l6);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
__storeI64($l5 + 256, $l8);
__storeI64($l5 + 192, $l6);
__storeI64($l5 + 176, $l7);
__storeI64($l5 + 184, $l8);
do {
do {
$t28 = ($l6 > 0);
if ($t28) { break 1; }
$t29 = ($l6 !== -5764607523034234880);
if ($t29) { break 2; }
} while (false);
F73::run(($l5 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t30 = ($l6 < 1);
if ($t30) { break 1; }
F64::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 < 1);
if ($t32) { break 2; }
F64::run(($l5 + 272) & 0xFFFFFFFF);
break 2;
} while (false);
F1075::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 272) & 0xFFFFFFFF, 1240384);
do {
do {
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = (((int)(($t33 === 0))) === 0);
if ($t34) { break 1; }
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
$l7 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t36 = (((int)(($l7 === 0))) === 0);
if ($t36) { break 2; }
F45::run(1730182354, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
$l3 = 0;
$l4 = 1097352;
do {
if (($addr = $l5 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F64::run(($l5 + 272) & 0xFFFFFFFF);
$l6 = 0;
} while (false);
$l7 = 0;
break 3;
} while (false);
do {
if (($addr = $l5 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t39;
if (($addr = $l5 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l6 < -6917529027641081856));
$l8 = ($l3) ? (((($l6 >> 56) & 255)) & 31) : $t40;
$t41 = !(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t41) { break 1; }
__storeI64($l5 + 104, $l8);
__storeI32($l5 + 100, 0);
__storeI64($l5 + 112, (($l6 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l5 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 96, ($l3) ? (($l5 + 272) & 0xFFFFFFFF) : $t42);
F521::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF, (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1)), $l8, 0, 3460364709);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t43;
__storeI64($l5 + 224, $l7);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t44;
__storeI64($l5 + 240, $l6);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t45;
__storeI64($l5 + 232, $l8);
__storeI64($l5 + 192, $l6);
__storeI64($l5 + 176, $l7);
__storeI64($l5 + 184, $l8);
do {
do {
$t46 = ($l6 > 0);
if ($t46) { break 1; }
$t47 = ($l6 !== -5764607523034234880);
if ($t47) { break 2; }
} while (false);
F73::run(($l5 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t48 = ($l6 < 1);
if ($t48) { break 1; }
F64::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 < 1);
if ($t50) { break 2; }
F64::run(($l5 + 272) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t51 = ($l6 < 1);
if ($t51) { break 1; }
F64::run(($l5 + 272) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 180, 0);
__storeI32($l5 + 176, 1097352);
__storeI64($l5 + 188, 0);
__storeI32($l5 + 196, 0);
} while (false);
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t52;
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t53;
if (($addr = $l5 + 180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t54;
if (($addr = $l5 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t55;
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l3);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
}
}
