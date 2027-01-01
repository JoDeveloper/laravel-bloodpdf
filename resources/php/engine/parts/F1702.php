<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1702 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l9 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
$t0 = ($l8 > 255);
if ($t0) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
$t2 = (((int)(($l10 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t3, $t4, $t5);
break 2;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
$t7 = F1703::run($l11, $l10, $l2, $l4, $l5, 0);
$t8 = $t7 & 1;
if ($t8) { break 1; }
__storeI64($l9 + 128, 0);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 144, 0);
__storeI64($l9 + 136, -4436860832214679552);
__storeI64($l9 + 152, 0);
__storeI32($l9 + 160, 0);
$t9 = F1704::run($l11, $l10, $l2, $l4, $l5, $l6, $l7, ($l9 + 112) & 0xFFFFFFFF, 0);
$l11 = $t9;
if (($addr = $l9 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1705::run($t10, $t11);
$t12 = $l11 & 1;
if ($t12) { break 1; }
F1706::run($l0, $l1, $l8);
break 2;
} while (false);
__storeI64($l9 + 912, 0);
__storeI64($l9 + 904, 0);
__storeI64($l9 + 896, 0);
__storeI64($l9 + 872, 0);
__storeI64($l9 + 880, 0);
__storeI64($l9 + 888, 0);
__storeI64($l9 + 848, 0);
__storeI64($l9 + 856, 0);
__storeI64($l9 + 864, 0);
__storeI64($l9 + 824, 0);
__storeI64($l9 + 832, 0);
__storeI64($l9 + 840, 0);
__storeI64($l9 + 800, 0);
__storeI64($l9 + 808, 0);
__storeI64($l9 + 816, 0);
F1707::run(($l9 + 776) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l9 + 896) & 0xFFFFFFFF, ($l9 + 872) & 0xFFFFFFFF, ($l9 + 848) & 0xFFFFFFFF, ($l9 + 824) & 0xFFFFFFFF, ($l9 + 800) & 0xFFFFFFFF, 0);
do {
if (($addr = $l9 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l9 + 896);
F85::run($t15);
} while (false);
__storeI64($l9 + 768, 0);
__storeI64($l9 + 760, 0);
__storeI64($l9 + 752, 0);
do {
do {
do {
if (($addr = $l9 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
$t17 = ($l10 !== 0);
if ($t17) { break 1; }
__storeI64($l9 + 56, 0);
__storeI64($l9 + 64, 0);
__storeI64($l9 + 72, 0);
__storeI64($l9 + 88, 0);
__storeI64($l9 + 80, -4436860832214679552);
__storeI64($l9 + 96, 0);
__storeI32($l9 + 104, 0);
if (($addr = $l9 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t19;
$t20 = F1704::run((($l12 === 0)) ? 1298688 : $t18, $l12, $l2, $l4, $l5, $l6, $l7, ($l9 + 56) & 0xFFFFFFFF, 0);
$l1 = $t20;
if (($addr = $l9 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1705::run($t21, $t22);
$t23 = $l1 & 1;
if ($t23) { break 1; }
if (($addr = $l9 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($t24 === 0));
break 2;
} while (false);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 728, 0);
if (($addr = $l9 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 32, $t25);
if (($addr = $l9 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 40, $t26);
if (($addr = $l9 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 48, $t27);
F1664::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 32) & 0xFFFFFFFF, (int)(($l10 !== 0)), $l2, $l3, $l4, $l5, ($l9 + 728) & 0xFFFFFFFF, ($l9 + 752) & 0xFFFFFFFF, 0);
do {
if (($addr = $l9 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = __loadI6432U($l9 + 728);
F85::run($t30);
} while (false);
if (($addr = $l9 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($t31 === 0));
$t32 = ($l10 === 0);
if ($t32) { break 1; }
$l7 = 1;
if (($addr = $l9 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t33;
break 2;
} while (false);
do {
if (($addr = $l9 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t35;
$t36 = (($t34 | $l12) === 0);
if ($t36) { break 1; }
$l7 = 1;
break 2;
} while (false);
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($t37 !== 0));
$l12 = 0;
} while (false);
F1708::run($l0, ($l9 + 800) & 0xFFFFFFFF, $l8);
do {
do {
do {
do {
$t38 = ($l12 === 0);
if ($t38) { break 1; }
$l10 = 0;
F78::run(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 184, $l12, 0, 2317311703);
__storeI64($l9 + 712, 0);
__storeI32($l9 + 708, 0);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 720, $t39);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 704, $t40);
if (($addr = $l9 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t41;
$l5 = $l12;
if (($addr = $l9 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t42;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l5 === 0);
if ($t43) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 528) & 0xFFFFFFFF, $l1, 176);
$t44 = F280::run(($l9 + 704) & 0xFFFFFFFF, 184, 2317311703);
$l4 = $t44;
__storeI328($l4, 1);
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, ($l9 + 528) & 0xFFFFFFFF, 176);
if (($addr = $l9 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (\is_int($v64 = $t45 + 1) ? $v64 : __add64($t45, 1));
__storeI64($l9 + 712, $l10);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l1 = ($l1 + 176) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t46 = __loadI64(0 + 1298456);
$l5 = $t46;
$l14 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)))) | ($l5 & -4294967296));
F1709::run($l2, ($l2) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeI6432(0 + 1298456, $l5);
$l5 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l1 = ((__mul32((($l12 & 0xFFFFFFFF)), 184)) + 4294967112) & 0xFFFFFFFF;
$l11 = ($l9 + 176) & 0xFFFFFFFF;
if (($addr = $l9 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t47;
if (($addr = $l9 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l5 === -1);
if ($t49) { break 3; }
$t50 = !(($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t50) { break 4; }
do {
$t51 = ($l12 !== 0);
if ($t51) { break 1; }
__storeI64($l9 + 936, 0);
__storeI64($l9 + 928, $l10);
__storeI32($l9 + 924, 0);
__storeI32($l9 + 920, $l6);
F1710::run(($l9 + 920) & 0xFFFFFFFF, $l10, $l10, 2317311703);
if (($addr = $l9 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t52;
if (($addr = $l9 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t53;
if (($addr = $l9 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t54;
} while (false);
$l4 = ($l6 + $l1) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t55;
__copy($__bloodpdfEngineM, ($l9 + 169) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, 183);
__storeI328($l4, 0);
do {
$t56 = ($l2 === 0);
if ($t56) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 352) & 0xFFFFFFFF, $l11, 176);
do {
if (($addr = $l9 + 454) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = ($t57 !== 11);
if ($t58) { break 1; }
F1711::run($l0);
} while (false);
F1712::run($l0, ($l9 + 352) & 0xFFFFFFFF, $l8);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l1 = ($l1 + 4294967112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1709::run($t59, 0, $t60);
break 3;
} while (false);
F1713::run($l6, $l10, $l12);
break 2;
} while (false);
F48::run(1158655851, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l9 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 === 0);
if ($t62) { break 1; }
F1714::run($l0, ($l9 + 752) & 0xFFFFFFFF, $l8);
break 2;
} while (false);
if (($addr = $l9 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1709::run($t63, 0, $t64);
} while (false);
do {
do {
if (($addr = $l9 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 === 0);
if ($t66) { break 1; }
F1714::run($l0, ($l9 + 848) & 0xFFFFFFFF, $l8);
break 2;
} while (false);
if (($addr = $l9 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1709::run($t67, 0, $t68);
} while (false);
do {
$t69 = ($l7 === 0);
if ($t69) { break 1; }
F1711::run($l0);
} while (false);
F1706::run($l0, ($l9 + 776) & 0xFFFFFFFF, $l8);
do {
$t70 = $l3;
if ($t70) { break 1; }
F1711::run($l0);
F1708::run($l0, ($l9 + 872) & 0xFFFFFFFF, $l8);
break 2;
} while (false);
if (($addr = $l9 + 872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1715::run($t71, $t72, $t73);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 944) & 0xFFFFFFFF;
}
}
