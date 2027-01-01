<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2467 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 152) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 408, $l3);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 400, $l4);
if (($addr = $l2 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 396, $t2);
if (($addr = $l2 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI32($l2 + 392, $l5);
F1744::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
__storeI32($l2 + 372, 0);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l2 + 384, $l6);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 376, $t5);
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 368, $t6);
$t7 = F66::run(($l2 + 368) & 0xFFFFFFFF, 1239856);
$l1 = $t7;
do {
$t8 = ($l6 < 1);
if ($t8) { break 1; }
F64::run(($l2 + 368) & 0xFFFFFFFF);
} while (false);
do {
do {
$t9 = $l1 & 1;
if ($t9) { break 1; }
do {
$t10 = ($l3 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$l1 = (int)(($l3 < -6917529027641081856));
$l4 = ($l1) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$l6 = $l4;
do {
do {
do {
do {
$t11 = F887::run(($l2 + 392) & 0xFFFFFFFF, 1244328);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$l6 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t13 = (($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t13) { break 2; }
} while (false);
__storeI64($l2 + 256, $l4);
__storeI32($l2 + 252, 0);
__storeI64($l2 + 264, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI32($l2 + 248, ($l1) ? (($l2 + 392) & 0xFFFFFFFF) : $l5);
$t14 = (($l6 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
$t15 = (($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
F521::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF, 4, $l6, 1, 271958141);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 312, $t16);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 304, $t17);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 296, $t18);
F65::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t22;
do {
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 348, $l5);
__storeI32($l2 + 344, $l1);
__storeI64($l2 + 360, $l3);
__storeI64($l2 + 352, $l6);
do {
$l4 = (($l3 >> 56) & 255);
$l5 = (int)(($l3 < -6917529027641081856));
$t25 = __ltu64((($l5) ? ($l4 & 30) : $l6), 2);
if ($t25) { break 1; }
$l7 = ($l5) ? (($l2 + 344) & 0xFFFFFFFF) : $l1;
$l4 = ($l5) ? ($l4 & 31) : $l6;
$t26 = __loadI328U((((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l5 = $t26;
do {
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t27;
$t28 = ($l8 !== 34);
if ($t28) { break 1; }
$t29 = (($l5 & 255) === 34);
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = ($l8 !== 39);
if ($t30) { break 2; }
$t31 = (($l5 & 255) !== 39);
if ($t31) { break 2; }
} while (false);
__storeI32($l2 + 228, 0);
__storeI32($l2 + 224, $l7);
__storeI64($l2 + 240, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI64($l2 + 232, $l4);
F521::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, 1, (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1)), 1, 271958141);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 288, $t32);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t33);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 272, $t34);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 272) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t35;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t36;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t38;
do {
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l2 + 344) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 360, $l3);
__storeI64($l2 + 352, $l6);
__storeI32($l2 + 348, $l5);
__storeI32($l2 + 344, $l1);
} while (false);
do {
$t41 = F66::run(($l2 + 344) & 0xFFFFFFFF, 1240384);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
__storeI32($l2 + 204, 0);
__storeI64($l2 + 216, (($l3 === 0)) ? 0 : -5764607523034234880);
$l5 = (int)(($l3 < -6917529027641081856));
__storeI32($l2 + 200, ($l5) ? (($l2 + 344) & 0xFFFFFFFF) : $l1);
$l3 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $l6;
__storeI64($l2 + 208, $l3);
$t43 = ($l3 === 0);
if ($t43) { break 4; }
F521::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF, 1, $l3, 0, 271958141);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t44;
__storeI64($l2 + 320, $l6);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t45;
__storeI64($l2 + 336, $l3);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t46;
__storeI64($l2 + 328, $l4);
__storeI64($l2 + 192, $l3);
__storeI64($l2 + 176, $l6);
__storeI64($l2 + 184, $l4);
do {
do {
$t47 = ($l3 > 0);
if ($t47) { break 1; }
$t48 = ($l3 !== -5764607523034234880);
if ($t48) { break 2; }
} while (false);
F73::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t49 = ($l3 < 1);
if ($t49) { break 1; }
F64::run(($l2 + 320) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F64::run(($l2 + 344) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t52);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t53);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t54);
break 5;
} while (false);
do {
$t55 = ($l3 < 1);
if ($t55) { break 1; }
F64::run(($l2 + 344) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
F45::run(135979070, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(135979070, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(135979070, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 416) & 0xFFFFFFFF;
}
}
