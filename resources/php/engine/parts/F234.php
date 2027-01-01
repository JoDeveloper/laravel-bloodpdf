<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F234 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
$t2 = F184::run($l1);
$l3 = $t2;
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$l4 = ((($l3 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l3 : 64;
$l5 = __u64tof(((\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1))));
$l6 = (int)(($l3 === 1));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l3);
if ($t4) { break 2; }
$l7 = 0.0;
do {
$t5 = $l6;
if ($t5) { break 1; }
$l7 = __fdiv((__u64tof($l3)), $l5);
} while (false);
F193::run(($l2 + 96) & 0xFFFFFFFF, $l1, $l3);
do {
do {
do {
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t6;
$t7 = ($l8 !== 5);
if ($t7) { break 1; }
F182::run(($l2 + 336) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1233696);
$t8 = F233::run(($l2 + 336) & 0xFFFFFFFF, $l7);
$l9 = $t8;
do {
if (($addr = $l2 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F178::run(($l2 + 336) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 280) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1245264);
F189::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF, 1088425, 0, 7, 0);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
__storeI64($l2 + 272, $l10);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 264, $t12);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 256, $t13);
do {
if (($addr = $l2 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F178::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
__storeI64($l2 + 456, $l11);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 448, $t17);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 440, $t18);
do {
$t19 = ($l10 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 256) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1234272);
$t20 = F233::run(($l2 + 200) & 0xFFFFFFFF, 1.0);
$l7 = $t20;
do {
if (($addr = $l2 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 < 2);
if ($t22) { break 1; }
F178::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 432, 0);
__storeI64($l2 + 424, 14);
__storeI32($l2 + 420, 0);
__storeI32($l2 + 416, 1090417);
F208::run(($l2 + 24) & 0xFFFFFFFF, $l9);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23;
__storeI64($l2 + 192, $l10);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 184, $t24);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 176, $t25);
F191::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
do {
$t26 = ($l10 < 1);
if ($t26) { break 1; }
F64::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 416) & 0xFFFFFFFF, 1090489, 14, 58723347);
F191::run(($l2 + 440) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
do {
$t27 = ($l11 < 1);
if ($t27) { break 1; }
F64::run(($l2 + 440) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 416) & 0xFFFFFFFF, 1091186, 1, 58723347);
F187::run($l0, ($l2 + 416) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l2 + 416) & 0xFFFFFFFF);
} while (false);
do {
$t30 = (((int)(($l7 < (0.9999)))) === 0);
if ($t30) { break 1; }
__storeI64($l2 + 408, 0);
__storeI64($l2 + 400, 15);
__storeI32($l2 + 396, 0);
__storeI32($l2 + 392, 1090155);
F208::run($l2, $l7);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
__storeI64($l2 + 168, $l10);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 160, $t32);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t33);
F191::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
do {
$t34 = ($l10 < 1);
if ($t34) { break 1; }
F64::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 392) & 0xFFFFFFFF, 1091186, 1, 58723347);
F187::run($l0, ($l2 + 392) & 0xFFFFFFFF);
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1244832);
break 2;
} while (false);
$t37 = ($l8 < 2);
if ($t37) { break 2; }
} while (false);
F178::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 464) & 0xFFFFFFFF;
}
}
