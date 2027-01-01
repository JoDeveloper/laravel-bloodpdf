<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2525 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1125::run($l0);
if (($addr = $l2 + 93) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t0;
$l6 = (($l5) ? $l5 : 8);
do {
do {
do {
if (($addr = $l2 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2) { break 1; }
F97::run(($l4 + 56) & 0xFFFFFFFF, 240);
$t3 = __loadI6432U($l2 + 76);
$t4 = __loadI6432U($l2 + 80);
F1398::run(($l4 + 56) & 0xFFFFFFFF, $t3, $t4);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1092898, 13);
if (($addr = $l2 + 89) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t5;
F2526::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l3);
F1422::run(($l4 + 56) & 0xFFFFFFFF, 1245384, $l6);
do {
$t6 = ($l5 !== 2);
if ($t6) { break 1; }
if (($addr = $l2 + 90) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
F98::run(($l4 + 56) & 0xFFFFFFFF, 1060397, 26);
} while (false);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1058960, 19);
$t9 = F2527::run($l0, $l1);
$l5 = $t9;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
F2502::run($l0, $l5, (($l7 === 0)) ? 1298688 : $l1, $l7, (($l6 === 0)) ? 1298688 : $t12, $l6, 0);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = (((int)(($t14 === 0))) === 0);
if ($t15) { break 2; }
break 3;
} while (false);
$l8 = 0;
do {
do {
$t16 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
$l9 = $t16;
$t17 = ($l9 !== 0);
if ($t17) { break 1; }
$t18 = __loadI6432U($l2 + 80);
$l7 = $t18;
$t19 = __loadI6432U($l2 + 76);
$l10 = $t19;
break 2;
} while (false);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
$t20 = __loadI6432U($l2 + 76);
$l10 = $t20;
$t21 = __loadI6432U($l2 + 80);
$l7 = $t21;
F1398::run(($l4 + 32) & 0xFFFFFFFF, $l10, $l7);
F98::run(($l4 + 32) & 0xFFFFFFFF, 1087905, 44);
if (($addr = $l2 + 92) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t22;
if (($addr = $l0 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t23;
$t24 = F100::run(($l0 + 280) & 0xFFFFFFFF);
$l12 = $t24;
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t25;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2528::run($l0, $l12, (($l8 === 0)) ? 1298688 : $l13, $l8, $t27, $l9, ($l5) ? 2 : $l11);
do {
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l13);
} while (false);
$l8 = ($l12 << (32 & 63)) | 1;
} while (false);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
F1398::run(($l4 + 8) & 0xFFFFFFFF, $l10, $l7);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1092898, 13);
do {
do {
$t30 = __loadI64((($l2 + 56) & 0xFFFFFFFF));
$l7 = $t30;
$t31 = ((2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t31) { break 1; }
if (($addr = $l2 + 89) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
F2526::run(($l4 + 8) & 0xFFFFFFFF, $t32, $l3);
break 2;
} while (false);
F1422::run(($l4 + 8) & 0xFFFFFFFF, 1245216, __add64((__divu64($l7, 3)), -1));
F98::run(($l4 + 8) & 0xFFFFFFFF, 1068468, 2);
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l7 === 0);
if ($t34) { break 2; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
F1793::run(($l4 + 8) & 0xFFFFFFFF, $t35);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1060380, 2);
} while (false);
F1422::run(($l4 + 8) & 0xFFFFFFFF, 1245384, $l6);
do {
if (($addr = $l2 + 94) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 !== 15);
if ($t37) { break 1; }
if (($addr = $l2 + 91) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = ($t38 !== 1);
if ($t39) { break 1; }
if (($addr = $l2 + 95) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t40;
F1422::run(($l4 + 8) & 0xFFFFFFFF, 1246368, (($l5) ? $l5 : 3));
F1422::run(($l4 + 8) & 0xFFFFFFFF, 1245384, $l6);
F1422::run(($l4 + 8) & 0xFFFFFFFF, 1246200, $l10);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1068101, 3);
} while (false);
do {
if (($addr = $l2 + 90) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = ($t41 !== 1);
if ($t42) { break 1; }
if (($addr = $l2 + 89) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = ($t43 !== 2);
if ($t44) { break 1; }
F98::run(($l4 + 8) & 0xFFFFFFFF, 1060397, 26);
} while (false);
do {
$t45 = (($l8 & 255) !== 1);
if ($t45) { break 1; }
F904::run(($l4 + 8) & 0xFFFFFFFF, 1247328, (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF));
} while (false);
if (($addr = $l2 + 91) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t46;
if (($addr = $l0 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t47;
$t48 = F2527::run($l0, $l1);
$l5 = $t48;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t49;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t50;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t52;
F2528::run($l0, $l5, (($l7 === 0)) ? 1298688 : $l1, $l7, (($l6 === 0)) ? 1298688 : $t51, $l6, ($l3) ? 2 : $l11);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 === 0);
if ($t54) { break 2; }
} while (false);
F85::run($l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l5;
}
}
