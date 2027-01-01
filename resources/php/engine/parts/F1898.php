<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1898 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = F63::run(1231816, $l3);
$t1 = $t0;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 6; } else { break 7; }
} while (false);
F1895::run(($l7 + 168) & 0xFFFFFFFF, $l1, $l2, 1225320);
if (($addr = $l7 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 6; }
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 216, $t4);
if (($addr = $l7 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 208, $t5);
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 200, $t6);
F1841::run($l0, ($l7 + 200) & 0xFFFFFFFF);
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 >= 1);
if ($t8) { break 7; }
break 8;
} while (false);
$t9 = F1892::run($l1, $l2, 1243920, $l4, $l6);
$l8 = $t9;
$t10 = F1892::run($l1, $l2, 1243992, $l5, $l6);
$l9 = $t10;
$t11 = F1892::run($l1, $l2, 1246992, $l4, $l6);
$l10 = $t11;
$t12 = F1892::run($l1, $l2, 1240312, $l5, $l6);
$l11 = $t12;
F1893::run(($l7 + 24) & 0xFFFFFFFF, $l1, $l2, 1232128, $l4, $l6);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
F1893::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, 1225512, $l5, $l6);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($t16 === 0));
$l1 = (int)(($l12 === 0));
F1563::run($l0, $l8, $l9, $l10, $l11, ($l1) ? (($l2) ? (0.0) : $l6) : $l4, ($l2) ? (($l1) ? (0.0) : $l4) : $l6);
break 7;
} while (false);
$t17 = F1892::run($l1, $l2, 1228680, $l4, $l6);
$t18 = F1892::run($l1, $l2, 1228824, $l5, $l6);
$t19 = F1892::run($l1, $l2, 1233768, $l4, $l6);
$l6 = $t19;
F1899::run($l0, $t17, $t18, $l6, $l6);
break 6;
} while (false);
$t20 = F1892::run($l1, $l2, 1228680, $l4, $l6);
$t21 = F1892::run($l1, $l2, 1228824, $l5, $l6);
$t22 = F1892::run($l1, $l2, 1232128, $l4, $l6);
$t23 = F1892::run($l1, $l2, 1225512, $l5, $l6);
F1899::run($l0, $t20, $t21, $t22, $t23);
break 5;
} while (false);
$t24 = F1892::run($l1, $l2, 1233984, $l4, $l6);
$l8 = $t24;
$t25 = F1892::run($l1, $l2, 1233504, $l5, $l6);
$l9 = $t25;
$t26 = F1892::run($l1, $l2, 1234464, $l4, $l6);
$l4 = $t26;
$t27 = F1892::run($l1, $l2, 1233744, $l5, $l6);
$l6 = $t27;
__storeI64($l7 + 160, 0);
__storeI64($l7 + 152, 0);
__storeI64($l7 + 144, 0);
F1300::run(($l7 + 144) & 0xFFFFFFFF, $l8, $l9);
F1301::run(($l7 + 144) & 0xFFFFFFFF, $l4, $l6);
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t28);
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t29);
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t30);
break 4;
} while (false);
F1895::run(($l7 + 88) & 0xFFFFFFFF, $l1, $l2, 1225584);
if (($addr = $l7 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t33);
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t34);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 120, $t35);
F1900::run(($l7 + 64) & 0xFFFFFFFF, ($l7 + 120) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
$l12 = 3;
do {
do {
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t38;
$t39 = !((3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t39) { break 1; }
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 40, 0);
if (($addr = $l7 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t40;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t42 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
F1300::run(($l7 + 40) & 0xFFFFFFFF, $t41, $t42);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = !(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t43) { break 3; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadF64((($l2 + 8) & 0xFFFFFFFF));
F1301::run(($l7 + 40) & 0xFFFFFFFF, $t44, $t45);
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
$l2 = ($l2 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 === 0);
if ($t47) { break 2; }
$t48 = __loadI6432U($l7 + 64);
F85::run($t48);
break 2;
} while (false);
do {
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 === 0);
if ($t50) { break 1; }
F85::run($l1);
} while (false);
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t51;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l12 < -6917529027641081856));
$t53 = ((($l2) ? (((($l12 >> 56) & 255)) & 31) : $t52) !== 7);
if ($t53) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t55 = F21::run(($l2) ? $l3 : $t54, 1054648, 7);
$t56 = $t55;
if ($t56) { break 1; }
F1302::run(($l7 + 40) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t57);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t58);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t59);
break 3;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F64::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 224) & 0xFFFFFFFF;
}
}
