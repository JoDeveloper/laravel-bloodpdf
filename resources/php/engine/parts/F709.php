<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F709 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 0);
F65::run(($l2 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 104, $l3);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 96, $l4);
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 92, $t2);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l2 + 88, $l1);
do {
do {
do {
do {
do {
do {
$l5 = (($l3 >> 56) & 255);
$l6 = (int)(($l3 < -6917529027641081856));
$t4 = __ltu64((($l6) ? ($l5 & 30) : $l4), 2);
if ($t4) { break 1; }
$l6 = ($l6) ? (($l2 + 88) & 0xFFFFFFFF) : $l1;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t5;
$t6 = ($l1 === 34);
if ($t6) { break 2; }
$t7 = ($l1 === 39);
if ($t7) { break 2; }
$t8 = ($l3 < 1);
if ($t8) { break 5; }
break 3;
} while (false);
$t9 = ($l3 >= 1);
if ($t9) { break 2; }
break 4;
} while (false);
do {
$t10 = __loadI328U((((($l6 + ((((($l3 < -6917529027641081856)) ? ($l5 & 31) : $l4) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$t11 = ($t10 !== $l1);
if ($t11) { break 1; }
F1066::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l1 = 1;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
if (($addr = $l2 + 80) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { break 3; }
$t17 = ($l4 !== 1);
if ($t17) { break 3; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = $t18;
if ($t19) { break 3; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t20 = ($l3 < 1);
if ($t20) { break 1; }
F64::run(($l2 + 88) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t21);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t22);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t23);
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t24;
$t25 = ($l3 > 0);
if ($t25) { break 1; }
$t26 = ($l3 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run($l7);
} while (false);
F876::run($l6, 1, $l5);
break 5;
} while (false);
$t27 = ($l3 < 1);
if ($t27) { break 3; }
} while (false);
F64::run(($l2 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
F876::run($l6, $l4, $l5);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t28;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF, 1, __add64(((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t29), -1));
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t30;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t31;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t32;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t33);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l7);
__storeI32($l0 + 8, $l6);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 < 1);
if ($t35) { break 2; }
F64::run(($l2 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
