<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2468 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 280, 0);
__storeI64($l3 + 272, 0);
__storeI64($l3 + 264, 0);
do {
do {
do {
do {
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t2 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 1);
if ($t4) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 6;
} while (false);
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l5 + $t6) & 0xFFFFFFFF;
$t7 = ($l6 < $l5);
if ($t7) { break 2; }
$l4 = ($l3 + 104) & 0xFFFFFFFF;
$l7 = ((($l5 > $l6)) ? $l5 : $l6);
$l8 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l7 === $l8);
if ($t8) { break 2; }
F2138::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l8);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t9;
__storeI64($l3 + 192, $l9);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t10);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 176, $t11);
F1744::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
do {
$t15 = ($l9 < 1);
if ($t15) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 244, 0);
__storeI32($l3 + 240, $l5);
__storeI64($l3 + 256, $l10);
__storeI64($l3 + 248, $l11);
do {
do {
do {
do {
$l6 = (int)(($l10 < -6917529027641081856));
$t16 = ((($l6) ? (((($l10 >> 56) & 255)) & 31) : $l11) !== 9);
if ($t16) { break 1; }
$t17 = F21::run(($l6) ? (($l3 + 240) & 0xFFFFFFFF) : $l5, 1057901, 9);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
} while (false);
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, 411);
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, 1073950);
$t19 = F383::run(($l3 + 152) & 0xFFFFFFFF, ($l3 + 240) & 0xFFFFFFFF);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 2; }
} while (false);
F2042::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l8);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t21;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t22;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
$t24 = F74::run(($l3 + 264) & 0xFFFFFFFF, 48, 705636021);
$l5 = $t24;
__storeI64($l5 + 40, $l9);
__storeI64($l5 + 32, $l11);
__storeI64($l5 + 24, $l10);
if (($addr = $l3 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t25);
if (($addr = $l3 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t26);
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t27);
break 2;
} while (false);
$t28 = ($l10 < 1);
if ($t28) { break 1; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
F1895::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1247592);
if (($addr = $l3 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = $t29;
if ($t30) { break 3; }
break 4;
} while (false);
F48::run(352818010, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(352818010, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t31;
$l5 = ($l3 + 216) & 0xFFFFFFFF;
F702::run(($l3 + 128) & 0xFFFFFFFF, $l5);
do {
$t32 = ($l8 < 1);
if ($t32) { break 1; }
F64::run($l5);
} while (false);
__storeI3216($l3 + 206, 256);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t33;
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t34;
if (($addr = $l3 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t35;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t36 = ($l11 === 2);
if ($t36) { break 1; }
$t37 = __loadI328U((((($l3 + 206) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t37 & 255;
$l8 = $l9;
$l5 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l8 === 0);
if ($t38) { break 3; }
do {
$t39 = __loadI328U((($l5 + 48) & 0xFFFFFFFF));
$t40 = ($t39 !== $l1);
if ($t40) { break 1; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t41;
__storeI64($l3 + 96, $l10);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 88, $t42);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 80, $t43);
do {
do {
$t44 = ($l10 > 0);
if ($t44) { break 1; }
$t45 = ($l10 !== -5764607523034234880);
if ($t45) { break 2; }
} while (false);
F73::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
$t46 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
__storeI64($l4 + 16, $t46);
$t47 = __loadI64((($l5 + 32) & 0xFFFFFFFF));
__storeI64($l4 + 8, $t47);
$t48 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
__storeI64($l4, $t48);
do {
do {
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t49;
$t50 = ($l10 > 0);
if ($t50) { break 1; }
$t51 = ($l10 !== -5764607523034234880);
if ($t51) { break 2; }
} while (false);
F73::run($l4);
} while (false);
$t52 = F74::run(($l3 + 264) & 0xFFFFFFFF, 48, 705636021);
__copy($__bloodpdfEngineM, $t52, ($l3 + 80) & 0xFFFFFFFF, 48);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F251::run($l6, $l9, $l7);
break 3;
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
if (($addr = $l3 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t53);
if (($addr = $l3 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t54);
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t55);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 288) & 0xFFFFFFFF;
}
}
