<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1462 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l24 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l24;
__fill($__bloodpdfEngineM, ($l24 + 192) & 0xFFFFFFFF, 0, 232);
__storeI64($l24 + 208, 4607182418800017408);
__storeI64($l24 + 184, 4607182418800017408);
__fill($__bloodpdfEngineM, ($l24 + 424) & 0xFFFFFFFF, 0, 36);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t0;
__storeI32($l24 + 448, $l25);
if (($addr = $l1 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l24 + 452, $t1);
__storeI328($l24 + 459, 1);
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l24 + 456, $t2 & ($t3 ^ 1));
do {
do {
do {
do {
$l26 = (\is_int($v64 = $l6 - $l5) ? $v64 : __sub64($l6, $l5));
$t4 = (($l6 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
$t5 = ($l26 === 0);
if ($t5) { break 2; }
F20::run($l24, $l26, 0, 48, 0);
if (($addr = $l24 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 3; }
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t8;
$l27 = (\is_int($v64 = $l26 + 64) ? $v64 : __add64($l26, 64));
$t9 = (($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t9) { break 4; }
F97::run(($l24 + 160) & 0xFFFFFFFF, $l27);
__fill($__bloodpdfEngineM, ($l24 + 96) & 0xFFFFFFFF, 0, 59);
F1117::run($l0, ($l24 + 184) & 0xFFFFFFFF, ($l24 + 160) & 0xFFFFFFFF, ($l24 + 96) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, ($l22 + 1) & 0xFFFFFFFF, $l23);
F1119::run(($l24 + 96) & 0xFFFFFFFF, ($l24 + 160) & 0xFFFFFFFF);
F721::run(($l24 + 96) & 0xFFFFFFFF);
F1120::run(($l24 + 64) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l9, $l10);
if (($addr = $l24 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
if (($addr = $l24 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
if (($addr = $l24 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t12;
if (($addr = $l24 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t13;
F97::run(($l24 + 40) & 0xFFFFFFFF, 256);
F1121::run(($l24 + 40) & 0xFFFFFFFF, $l29, $l28, $l9, $l10);
F98::run(($l24 + 40) & 0xFFFFFFFF, 1091840, 63);
F1122::run($l0, ($l24 + 40) & 0xFFFFFFFF, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, ($l24 + 184) & 0xFFFFFFFF);
do {
do {
if (($addr = $l24 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1422::run(($l24 + 40) & 0xFFFFFFFF, 1221008, $t16);
$l19 = ($l24 + 232) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
__storeI64($l19, 0);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
__storeI64($l19 + 8, 0);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t19;
__storeI64($l19 + 16, 0);
__storeI64($l24 + 32, $l20);
__storeI64($l24 + 24, $l5);
__storeI64($l24 + 16, $l6);
F1123::run(($l24 + 184) & 0xFFFFFFFF);
if (($addr = $l0 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
$t21 = F74::run(($l0 + 80) & 0xFFFFFFFF, 40, 4019415059);
$l19 = $t21;
__storeI328($l19 + 32, 0);
__storeI32($l19 + 28, $l17);
__storeI32($l19 + 24, $l25);
if (($addr = $l24 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t22);
if (($addr = $l24 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t23);
if (($addr = $l24 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t24);
break 2;
} while (false);
F1123::run(($l24 + 184) & 0xFFFFFFFF);
} while (false);
if (($addr = $l24 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t25;
if (($addr = $l24 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t26;
if (($addr = $l24 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
if (($addr = $l24 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t28;
if (($addr = $l24 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t29;
$t30 = F1124::run($l0, (($l5 === 0)) ? 1298688 : $l19, $l5, (($l20 === 0)) ? 1298688 : $l17, $l20, $l21);
$l21 = $t30;
do {
$t31 = ($l6 === 0);
if ($t31) { break 1; }
F85::run($l17);
} while (false);
do {
if (($addr = $l24 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 === 0);
if ($t33) { break 1; }
F85::run($l19);
} while (false);
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
$t35 = F74::run(($l1 + 168) & 0xFFFFFFFF, 4, 4019415059);
__storeI32($t35, $l21);
$t36 = F1428::run($l0, $l1, $l7, $l7, $l8);
$l1 = $t36;
F98::run($l2, 1094001, 2);
F1426::run($l2, $l1);
F1422::run($l2, 1221376, $l6);
F98::run($l2, 1094834, 6);
$__bloodpdfEngineG0 = ($l24 + 464) & 0xFFFFFFFF;
return;
} while (false);
F45::run(2009707529, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2009707529, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2009707529, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2009707529, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
