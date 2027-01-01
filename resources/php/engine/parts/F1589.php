<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1589 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if (($addr = $l6 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
F924::run(($l7 + 24) & 0xFFFFFFFF, $l3, $t0, ($l6 + 2312) & 0xFFFFFFFF);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
__storeI64($l7 + 136, $l8);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t2);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 120, $t3);
if (($addr = $l6 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t4;
if (($addr = $l6 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1351::run($l7, ($l7 + 120) & 0xFFFFFFFF, $l3, $t5);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI64($l7 + 112, $l9);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 104, $t7);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 96, $t8);
do {
$t9 = ($l8 < 1);
if ($t9) { break 1; }
F64::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
F1028::run(($l7 + 72) & 0xFFFFFFFF, ($l7 + 96) & 0xFFFFFFFF);
do {
$t10 = ($l9 < 1);
if ($t10) { break 1; }
F64::run(($l7 + 96) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 64, 0);
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 0);
do {
do {
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
$t12 = ($l10 !== 0);
if ($t12) { break 1; }
do {
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l7 + 72);
F85::run($t15);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
do {
do {
do {
$t16 = (($l3 & 6) === 2);
if ($t16) { break 1; }
$l11 = $l3 & 255;
$l12 = (int)(($l11 !== 1));
$t17 = ($l11 === 5);
if ($t17) { break 2; }
$l13 = 0;
if (($addr = $l7 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t18;
$t19 = ($l11 === 4);
if ($t19) { break 3; }
F1598::run($l1, $l2, $l14, $l10, 0, $l10, $l4, $l5, $l6, 0, (int)((($l3 & 255) !== 1)), 1, 1, ($l7 + 48) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 === 0);
if ($t21) { break 1; }
F85::run($l14);
} while (false);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t22);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t23);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t24);
break 4;
} while (false);
$l12 = (int)((($l3 & 255) !== 2));
} while (false);
$l13 = 1;
if (($addr = $l7 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t25;
} while (false);
$l15 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l16 = 1;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l19 = __sub64($l17, (((($l10 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l17 : $l10));
$l3 = ($l14 + (((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = $l10;
$l9 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t26 = ($l18 === $l8);
if ($t26) { break 1; }
$l20 = (int)(($l17 === $l8));
$t27 = ($l20 === 0);
if ($t27) { break 2; }
$l8 = $l15;
$l9 = $l10;
break 4;
} while (false);
do {
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l14);
} while (false);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t30);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t31);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t32);
break 6;
} while (false);
$t33 = (((\is_int($v64 = $l19 + $l9) ? $v64 : __add64($l19, $l9))) === 0);
if ($t33) { break 3; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t34;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t35 = ($l11 !== 10);
if ($t35) { continue 1; }
break;
}
$l8 = (\is_int($v64 = $l17 + $l9) ? $v64 : __add64($l17, $l9));
$l9 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
} while (false);
F1598::run($l1, $l2, $l14, $l10, $l17, $l9, $l4, $l5, $l6, $l13, $l12, $l20, $l16, ($l7 + 48) & 0xFFFFFFFF);
$l16 = 0;
$l17 = $l8;
continue 2;
} while (false);
break;
}
F48::run(1978060233, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
}
}
