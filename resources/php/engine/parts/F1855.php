<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1855 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l6 >= 32);
if ($t0) { break 1; }
do {
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
$t3 = !(($l8 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t4 + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
F1549::run(($l7 + 320) & 0xFFFFFFFF, $l0);
if (($addr = $l7 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
$l12 = $l9 + ($l10 + $l11);
$t8 = __loadI6416U($l0 + 100);
$l13 = $t8;
$t9 = __loadI6432U($l0 + 96);
$l14 = $t9;
$l8 = ($l2 + 216) & 0xFFFFFFFF;
$l15 = $l4 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t10 = ($l13 === 0);
if ($t10) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l14 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
F1218::run(($l7 + 8) & 0xFFFFFFFF, $l2, $l14);
$t13 = $l15;
if ($t13) { break 4; }
if (($addr = $l7 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t14;
$t15 = ($l16 < 14);
if ($t15) { break 4; }
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = !__ltu64(((($l16 + 4294967282) & 0xFFFFFFFF)), $t16);
if ($t17) { break 4; }
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t18;
$t19 = ($l17 !== 1);
if ($t19) { break 1; }
$t20 = ($l9 > (0.0));
if ($t20) { break 3; }
} while (false);
do {
if (($addr = $l7 + 305) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t24 = F1590::run($t23);
$l10 = $t24;
break 4;
} while (false);
$t25 = ($l17 !== 3);
if ($t25) { break 4; }
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t26 + ($l11 - $t27);
break 3;
} while (false);
$l15 = ($l6 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t28;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l14 === 0);
if ($t29) { break 7; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1855::run(($t30 + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l15);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t32 = F116::run($l3, $l16, $t31);
$l10 = $t32 + $l12;
} while (false);
__storeF64($l7 + 232, $l10);
} while (false);
$t33 = F74::run($l5, 312, 4100367623);
__copy($__bloodpdfEngineM, $t33, ($l7 + 8) & 0xFFFFFFFF, 312);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
F48::run(2050183811, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 352) & 0xFFFFFFFF;
}
}
