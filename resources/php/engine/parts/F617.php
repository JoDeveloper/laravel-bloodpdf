<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F617 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$l7 = $l6;
$l8 = 0;
do {
$t1 = ($l6 === 4294967295);
if ($t1) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l7 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI64((((($t4 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$l8 = (int)(($t5 !== 0));
} while (false);
if (($addr = $l1 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
do {
do {
do {
do {
do {
do {
$t7 = $l8;
if ($t7) { break 1; }
$t8 = (($l9 & 65535) === 0);
if ($t8) { break 2; }
} while (false);
$l10 = $l9 & 65535;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
$t10 = F555::run($l0);
$l2 = $l2 + $t10;
$t11 = F408::run($l0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l3 + $t11) - $t12;
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
$l15 = $l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l10 === 0);
if ($t14) { break 2; }
F627::run($l11, $l15, $l2, $l13);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 1;
}
} while (false);
$l16 = ($l0 + 2144) & 0xFFFFFFFF;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t15;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
F410::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l16, (($l10 === 0)) ? 1298688 : $l11, $l10);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
$t18 = F408::run($l0);
$l17 = $t18;
__storeI64($l5 + 80, 0);
__storeF64($l5 + 56, $l2 + $l13);
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5 + 16, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5 + 72, $t19);
__storeF64($l5 + 64, $l3 + $l17);
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F145::run(($l5 + 112) & 0xFFFFFFFF, 14, ($l5 + 56) & 0xFFFFFFFF, $t20, 0, $l14, $l9, $l5);
$l1 = ($l0 + 2616) & 0xFFFFFFFF;
do {
$t21 = ($l8 === 0);
if ($t21) { break 1; }
$t22 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t22) { break 3; }
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l10);
__storeI32($l5 + 252, 0);
__storeI32($l5 + 248, $l11);
F148::run(($l5 + 248) & 0xFFFFFFFF, $l10, $l10, 3179835185);
if (($addr = $l5 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
if (($addr = $l5 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t26;
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t27);
__storeI64($l0 + 2624, $l10);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l11);
} while (false);
$l11 = ($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = ($l11 + 240) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t28;
__storeI64($l8, 0);
$l8 = ($l11 + 248) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t29;
__storeI64($l8, 0);
$l11 = ($l11 + 256) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t30;
__storeI64($l11, 0);
__storeI64($l5 + 104, $l18);
__storeI64($l5 + 96, $l15);
__storeI64($l5 + 88, $l10);
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t31;
$t32 = F408::run($l0);
$l17 = $t32;
__storeI64($l5 + 48, 0);
__storeF64($l5 + 24, $l2 + $l13);
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5 + 40, $t33);
__storeF64($l5 + 32, $l4 + ($l3 + $l17));
F146::run(($l5 + 112) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l16, $l1);
$t34 = F147::run(($l5 + 112) & 0xFFFFFFFF, $l1);
$l15 = $t34;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t35;
$t36 = !(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t36) { break 4; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t37;
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 !== 0);
if ($t39) { break 1; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l10);
__storeI32($l5 + 252, 0);
__storeI32($l5 + 248, $l11);
F148::run(($l5 + 248) & 0xFFFFFFFF, $l10, $l10, 3179835185);
if (($addr = $l5 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t40;
if (($addr = $l5 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t41;
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t42);
__storeI64($l0 + 2624, $l10);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l11);
} while (false);
$l8 = ($l11 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l9 = ($l8 + 240) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l8 + 248) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l8 + 256) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t43, $t44, $t45);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t46);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t47);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t48);
} while (false);
do {
$t49 = ($l6 === 4294967295);
if ($t49) { break 1; }
$t50 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
$t51 = __loadI32((((($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$t52 = ($t51 === 2294967296);
if ($t52) { break 1; }
$t53 = F147::run(($l5 + 112) & 0xFFFFFFFF, $l1);
$l10 = $t53;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t54;
$t55 = !(($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t55) { break 5; }
$t56 = !(($l10 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t56) { break 6; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t57;
$t58 = __loadI32((((($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t58;
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l15);
__storeI32($l5 + 252, 0);
__storeI32($l5 + 248, $l11);
F148::run(($l5 + 248) & 0xFFFFFFFF, $l15, $l15, 3179835185);
if (($addr = $l5 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t61;
if (($addr = $l5 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t62;
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t63);
__storeI64($l0 + 2624, $l15);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l11);
} while (false);
__storeI32((((($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l1);
} while (false);
F558::run($l0, $l12, ($l5 + 112) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 272) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1589917592, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1589917592, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1589917592, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1589917592, 182);
throw new \RuntimeException('wasm trap: unreachable');
}
}
