<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F81 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F278::run(($l12 + 40) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7, $l8, $l9);
$l9 = 0;
do {
do {
do {
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
$t1 = ($l13 !== 0);
if ($t1) { break 1; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 === 0);
if ($t3) { break 3; }
if (($addr = $l12 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
break 2;
} while (false);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
$t6 = F2347::run($l3, $l13);
$l15 = $t6;
__storeI32($l12 + 36, $l15);
$l16 = (((($l3 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l3 : 512) << (3 & 63);
$l17 = (((64 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : 64;
if (($addr = $l12 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t7;
$l7 = $l10 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t8 = ($l9 === $l13);
if ($t8) { break 1; }
do {
$t9 = $l15;
if ($t9) { break 1; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = (((int)(($t10 === 0))) === 0);
if ($t11) { break 5; }
break 6;
} while (false);
$l18 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t12 = __loadI3216U((($l14 + (((($l9 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t12;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ((($t13 + (__mul32((($l16 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF;
$l9 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = !(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t14) { break 4; }
$t15 = ($l15 === 0);
if ($t15) { break 4; }
do {
do {
do {
$t16 = $l7;
if ($t16) { break 1; }
F1906::run($l12, $l0, $l1, $l2, $l4, $l5, $l6, $l19, $l16, 0, 0, $l17, ($l12 + 36) & 0xFFFFFFFF, $l11);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t18;
break 2;
} while (false);
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 !== $l7);
if ($t20) { break 2; }
F1906::run(($l12 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l4, $l5, $l6, $l19, $l9, $l10, 0, $l17, ($l12 + 36) & 0xFFFFFFFF, $l11);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t21;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t22;
$l16 = $l9;
} while (false);
$l9 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l16 = (($l20 === 1)) ? (((($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l9) : $l9;
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t23;
if (($addr = $l12 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t24;
continue 3;
} while (false);
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
break;
}
} while (false);
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = (((int)(($t25 === 0))) === 0);
if ($t26) { break 3; }
break 4;
} while (false);
$l9 = $l18;
continue 1;
}
} while (false);
F85::run($l14);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
