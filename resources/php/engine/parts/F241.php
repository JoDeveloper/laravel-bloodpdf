<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F241 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F182::run(($l3 + 232) & 0xFFFFFFFF, $l1, 1234896);
F246::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l3 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l3 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
do {
if (($addr = $l3 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F178::run(($l3 + 232) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 396, $l6);
__storeI32($l3 + 392, $l2);
__storeI64($l3 + 408, $l4);
__storeI64($l3 + 400, $l5);
do {
do {
do {
do {
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$t6 = ((($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 4);
if ($t6) { break 1; }
$t7 = __loadI32((($l6) ? (($l3 + 392) & 0xFFFFFFFF) : $l2));
$t8 = ($t7 === 1701736302);
if ($t8) { break 2; }
} while (false);
__storeI64($l3 + 384, 0);
__storeI64($l3 + 376, 9);
__storeI32($l3 + 372, 0);
__storeI32($l3 + 368, 1090786);
F190::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 392) & 0xFFFFFFFF);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
__storeI64($l3 + 224, $l5);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 216, $t10);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 208, $t11);
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 392) & 0xFFFFFFFF);
} while (false);
F191::run(($l3 + 208) & 0xFFFFFFFF, ($l3 + 368) & 0xFFFFFFFF);
do {
$t13 = ($l5 < 1);
if ($t13) { break 1; }
F64::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
F186::run(($l3 + 368) & 0xFFFFFFFF, 1091186, 1, 910964939);
F187::run($l0, ($l3 + 368) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F64::run(($l3 + 368) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 360, 0);
__storeI64($l3 + 352, 15);
__storeI32($l3 + 348, 0);
__storeI32($l3 + 344, 1090610);
F239::run(($l3 + 32) & 0xFFFFFFFF, $l1, 1233888, 1.0);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
__storeI64($l3 + 200, $l4);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 192, $t17);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t18);
F191::run(($l3 + 184) & 0xFFFFFFFF, ($l3 + 344) & 0xFFFFFFFF);
do {
$t19 = ($l4 < 1);
if ($t19) { break 1; }
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
F186::run(($l3 + 344) & 0xFFFFFFFF, 1091186, 1, 910964939);
F187::run($l0, ($l3 + 344) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l3 + 344) & 0xFFFFFFFF);
} while (false);
F182::run(($l3 + 288) & 0xFFFFFFFF, $l1, 1245792);
if (($addr = $l3 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t22;
$t23 = ($l1 !== 4);
if ($t23) { break 2; }
$t24 = F184::run(($l3 + 288) & 0xFFFFFFFF);
$l7 = $t24;
$t25 = ($l7 === 0);
if ($t25) { break 3; }
F187::run($l0, 1233936);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l7 === $l4);
if ($t26) { break 5; }
do {
$t27 = ($l4 === 0);
if ($t27) { break 1; }
$t28 = ($l4 === 64);
if ($t28) { break 6; }
F187::run($l0, 1244232);
} while (false);
F193::run(($l3 + 128) & 0xFFFFFFFF, ($l3 + 288) & 0xFFFFFFFF, $l4);
$t29 = F195::run(($l3 + 128) & 0xFFFFFFFF, 0.0);
$l8 = $t29;
do {
if (($addr = $l3 + 128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F178::run(($l3 + 128) & 0xFFFFFFFF);
} while (false);
F208::run(($l3 + 8) & 0xFFFFFFFF, $l8);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
__storeI64($l3 + 120, $l5);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t33);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 104, $t34);
F187::run($l0, ($l3 + 104) & 0xFFFFFFFF);
do {
$t35 = ($l5 < 1);
if ($t35) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
$t36 = ($l4 < 1);
if ($t36) { break 4; }
F64::run(($l3 + 392) & 0xFFFFFFFF);
break 4;
} while (false);
$t37 = ($l1 < 2);
if ($t37) { break 3; }
F178::run(($l3 + 288) & 0xFFFFFFFF);
break 3;
} while (false);
F178::run(($l3 + 288) & 0xFFFFFFFF);
break 2;
} while (false);
F178::run(($l3 + 288) & 0xFFFFFFFF);
F187::run($l0, 1235208);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 416) & 0xFFFFFFFF;
}
}
