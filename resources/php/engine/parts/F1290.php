<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1290 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l3 + 120) & 0xFFFFFFFF;
F1028::run(($l7 + 456) & 0xFFFFFFFF, $l8);
$l9 = 1;
do {
$t0 = (($l6 & 1) === 0);
if ($t0) { break 1; }
do {
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (int)(($l10 < -6917529027641081856));
$t3 = __ltu64((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t2), 3);
if ($t3) { break 1; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l11) ? $l8 : $t4;
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 !== 226);
if ($t6) { break 1; }
$l9 = 1;
$t7 = __loadI328U((($l11 + 1) & 0xFFFFFFFF));
$t8 = ($t7 !== 128);
if ($t8) { break 1; }
do {
$t9 = __loadI328U((($l11 + 2) & 0xFFFFFFFF));
$t10 = ($t9 + 4294967123) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 3; } else { break 2; }
} while (false);
$l9 = 0;
break 2;
} while (false);
$t11 = F1272::run($l8);
$l9 = $t11;
} while (false);
if (($addr = $l7 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t13;
$l14 = (($l13 === 0)) ? 1298688 : $l12;
$l15 = $l4 + (0.01);
$l16 = $l9 & 1;
$l17 = $l13;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l18 = $l10;
$t14 = !(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$l10 = __add64(((\is_int($v64 = $l17 - $l18) ? $v64 : __sub64($l17, $l18))), 1);
$t15 = ($l10 === 0);
if ($t15) { break 2; }
$l10 = __add64(((($l10 >> 1) & 9223372036854775807)), $l18);
do {
do {
$t16 = ($l16 === 0);
if ($t16) { break 1; }
F2381::run($l7, $l14, $l13, $l10);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t17;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t18;
if (($addr = $l7 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t19;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t20;
break 2;
} while (false);
F2382::run(($l7 + 24) & 0xFFFFFFFF, $l14, $l13, $l10);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t21;
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t22;
if (($addr = $l7 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t23;
if (($addr = $l7 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t24;
} while (false);
__storeI32($l7 + 432, $l11);
__storeI32($l7 + 436, $l8);
__storeI64($l7 + 440, $l20);
__storeI64($l7 + 448, $l19);
if (($addr = $l3 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t28 = F1337::run($l2, $t25, ($l7 + 432) & 0xFFFFFFFF, $t26, $t27, 0, $l5);
$l4 = $t28;
do {
if (($addr = $l7 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l7 + 432) & 0xFFFFFFFF);
} while (false);
$t31 = ($l4 <= $l15);
if ($t31) { continue 4; }
$l17 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t32 = !(($l10 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t32) { break 3; }
F45::run(1609092349, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t33 = ($l18 !== 0);
if ($t33) { break 1; }
$l3 = 0;
if (($addr = $l7 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 === 0);
if ($t35) { break 5; }
F85::run($l12);
break 5;
} while (false);
do {
do {
do {
$t36 = (($l9 & 1) === 0);
if ($t36) { break 1; }
F2381::run(($l7 + 48) & 0xFFFFFFFF, $l14, $l13, $l18);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t37;
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t38;
if (($addr = $l7 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t39;
if (($addr = $l7 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t40;
if (($addr = $l7 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = (((int)(($t41 === 0))) === 0);
if ($t42) { break 2; }
break 3;
} while (false);
F2382::run(($l7 + 72) & 0xFFFFFFFF, $l14, $l13, $l18);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t43;
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t44;
if (($addr = $l7 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t45;
if (($addr = $l7 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t46;
if (($addr = $l7 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 === 0);
if ($t48) { break 2; }
} while (false);
F85::run($l12);
} while (false);
__storeI32($l7 + 408, $l11);
__storeI32($l7 + 412, $l8);
__storeI64($l7 + 416, $l18);
__storeI64($l7 + 424, $l10);
if (($addr = $l3 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t51;
if (($addr = $l3 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1313::run(($l7 + 96) & 0xFFFFFFFF, $l2, $t49, ($l7 + 408) & 0xFFFFFFFF, $t50, ($l3 + 293) & 0xFFFFFFFF, $l4, $t52, $t53, $t54, 0, $l5);
do {
$t55 = ($l10 < 1);
if ($t55) { break 1; }
F64::run(($l7 + 408) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 297) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l7 + 393, $t56);
if (($addr = $l7 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t57;
do {
do {
$t58 = (($l6 & 1) === 0);
if ($t58) { break 1; }
if (($addr = $l3 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4 + $t59) - $l15;
__storeF64($l7 + 312, $l4);
break 2;
} while (false);
$l4 = $l4 + $l15;
} while (false);
$l11 = ($l1 + 1752) & 0xFFFFFFFF;
$t60 = F124::run($l11, ($l7 + 96) & 0xFFFFFFFF);
$l8 = $t60;
F125::run(($l7 + 96) & 0xFFFFFFFF);
if (($addr = $l3 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F105::run($l11, $l8, $t61);
__storeF64($l0 + 16, $l4);
__storeI32($l0 + 8, $l8);
$l3 = 1;
break 4;
} while (false);
F45::run(1609092349, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l18;
continue 1;
}
} while (false);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l7 + 480) & 0xFFFFFFFF;
}
}
