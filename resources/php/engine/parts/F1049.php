<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1049 {
public static function run($l0, $l1, $l2, $l3, $l4) {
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
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F688::run(($l5 + 32) & 0xFFFFFFFF, $l1, 44);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l5 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
do {
do {
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = ($l7 === 3);
if ($t3) { break 1; }
F344::run($l1, $l7, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
F704::run(($l5 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
do {
do {
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = (($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (int)(($l10 < -6917529027641081856));
$t10 = ((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t9) !== 2);
if ($t10) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI3216U((($l11) ? $l9 : $t11));
$t13 = ($t12 === 28265);
if ($t13) { break 2; }
} while (false);
F344::run($l9, $l7, $l8);
F344::run($l1, 3, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 66);
__storeI32($l5 + 60, 0);
__storeI32($l5 + 56, 1086929);
do {
$t14 = F63::run(($l5 + 56) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$l11 = $t14;
$t15 = (($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > __s32(4294967295));
if ($t15) { break 1; }
F344::run($l9, $l7, $l8);
F344::run($l1, 3, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
do {
do {
$t16 = ($l7 === 2);
if ($t16) { break 1; }
do {
do {
$t17 = ($l7 !== 4);
if ($t17) { break 1; }
$t18 = ((int)((($l11 & 2147483646) !== 2))) & ((int)((($l11 & 2147483645) !== 5)));
if ($t18) { break 1; }
$t19 = __loadI64((($l9 + 88) & 0xFFFFFFFF));
$l10 = $t19;
$t20 = __loadI64((($l9 + 80) & 0xFFFFFFFF));
$l12 = (int)(($l10 < -6917529027641081856));
$t21 = ((($l12) ? (((($l10 >> 56) & 255)) & 31) : $t20) !== 3);
if ($t21) { break 1; }
$l13 = ($l9 + 72) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = F21::run(($l12) ? $l13 : $t22, 1057557, 3);
$t24 = ($t23 === 0);
if ($t24) { break 2; }
} while (false);
F344::run($l9, $l7, $l8);
F344::run($l1, 3, $l6);
__storeI328($l0, 0);
break 4;
} while (false);
$t25 = F63::run(1231176, ($l9 + 48) & 0xFFFFFFFF);
$l12 = $t25;
F344::run($l9, 4, $l8);
$t26 = (($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > __s32(4294967295));
if ($t26) { break 2; }
F344::run($l1, 3, $l6);
__storeI328($l0, 0);
break 3;
} while (false);
F344::run($l9, 2, $l8);
$l12 = 0;
} while (false);
F2166::run(($l5 + 136) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
do {
if (($addr = $l5 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t29;
F2166::run(($l5 + 80) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF, $l2, $l3, $l4);
F344::run($l1, 3, $l6);
if (($addr = $l5 + 80) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 === 1);
if ($t31) { break 2; }
__storeI328($l0, 0);
break 3;
} while (false);
F344::run($l1, 3, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
do {
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t32;
$l1 = (int)(($l15 < (0.0)));
$l16 = (($l14 < (0.0))) ? (($l1) ? (0.5) : ((1.0) - $l15)) : $l14;
$l15 = ($l1) ? ((1.0) - $l16) : $l15;
$l14 = $l16 + $l15;
$t33 = (((int)(($l14 <= (0.0)))) === 0);
if ($t33) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
F1988::run($l0, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF, __fdiv($l16, $l14), __fdiv($l15, $l14), (($l14 < (1.0))) ? $l14 : (1.0), $l11, $l12);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
