<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1219 {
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
$l7 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l6 < 32);
if ($t0) { break 1; }
$t1 = F82::run($l6);
$t2 = $t1 & 1;
if ($t2) { break 1; }
$t3 = F1297::run($l0, $l1, $l6);
$t4 = $t3 & 1;
if ($t4) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
$l10 = (int)(($l9 === 0));
do {
do {
if (($addr = $l0 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$l11 = 0;
$t9 = ($l9 !== 0);
if ($t9) { break 2; }
} while (false);
F1330::run(($l7 + 64) & 0xFFFFFFFF, $l6);
$t10 = __loadI648U($l7 + 64);
$l11 = (int)(($t10 !== 0));
} while (false);
$l8 = ($l10) ? 1298688 : $l8;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l3 === 0);
if ($t11) { break 2; }
F1256::run(($l7 + 48) & 0xFFFFFFFF, $l2);
do {
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t13;
$t14 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = F1257::run($l2, $l13, $l12);
$l0 = $t15;
$t16 = F1345::run($l8, $l9, $l2, $l13, $l12, 0, $l4, $l5, $l6, 100.0);
$l13 = $t16;
$l12 = $l13 & 255;
do {
$l0 = $l0 & 255;
$t17 = ($l0 === 0);
if ($t17) { break 1; }
do {
$t18 = ($l12 !== 1);
if ($t18) { break 1; }
$l1 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t19 = F1345::run($l8, $l9, 1244976, 0, 0, $l0, $l4, $l5, $l6, 100.0);
$l12 = $t19;
$t20 = (($l12 & 255) !== 1);
if ($t20) { break 1; }
$l1 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t21 = ($l0 !== 2);
if ($t21) { break 1; }
$t22 = F1345::run($l8, $l9, 1244976, 0, 0, 3, $l4, $l5, $l6, 100.0);
$l12 = $t22;
$t23 = (($l12 & 255) !== 1);
if ($t23) { break 1; }
$l1 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 7;
} while (false);
$t24 = ($l11 === 0);
if ($t24) { break 2; }
F288::run(($l7 + 24) & 0xFFFFFFFF, $l2);
__storeI32($l7 + 84, 0);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t25;
__storeI64($l7 + 96, $l3);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 88, $t26);
if (($addr = $l7 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 80, $t27);
$t28 = F1346::run(($l7 + 80) & 0xFFFFFFFF, $l4, $l5);
$l1 = $t28;
$t29 = ($l3 < 1);
if ($t29) { break 6; }
F64::run(($l7 + 80) & 0xFFFFFFFF);
break 6;
} while (false);
$t30 = ($l12 === 1);
if ($t30) { break 4; }
$t31 = ($l11 === 0);
if ($t31) { break 1; }
F288::run($l7, $l2);
__storeI32($l7 + 108, 0);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t32;
__storeI64($l7 + 120, $l12);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 112, $t33);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 104, $t34);
do {
$t35 = F383::run(1220800, ($l7 + 104) & 0xFFFFFFFF);
$t36 = (($t35 & 1) === 0);
if ($t36) { break 1; }
$t37 = F1346::run(($l7 + 104) & 0xFFFFFFFF, $l4, $l5);
$l1 = $t37;
$t38 = ($l12 < 1);
if ($t38) { break 6; }
F64::run(($l7 + 104) & 0xFFFFFFFF);
break 6;
} while (false);
$t39 = ($l12 < 1);
if ($t39) { break 1; }
F64::run(($l7 + 104) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t40 = F1345::run($l8, $l9, 1244976, 0, 0, 0, $l4, $l5, $l6, 100.0);
$l3 = $t40;
$t41 = (($l3 & 255) !== 1);
if ($t41) { break 2; }
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 128) & 0xFFFFFFFF;
return $l1;
}
}
