<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2238 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
$t2 = $l2 & 1;
if ($t2) { break 1; }
__storeI328($l0, 0);
break 9;
} while (false);
if (($addr = $l1 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = (\is_int($v64 = $l4 + $t3) ? $v64 : __add64($l4, $t3));
$l4 = $t4;
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t6;
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
$l6 = (\is_int($v64 = $l4 - $l5) ? $v64 : __sub64($l4, $l5));
F97::run(($l3 + 184) & 0xFFFFFFFF, __add64($t5, (((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6)));
$l7 = ($l1 + 656) & 0xFFFFFFFF;
do {
$t8 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($l4 < -6917529027641081856));
$l5 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t10;
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
$t12 = (($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t12) { break 5; }
if (($addr = $l1 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l8) ? $l7 : $t13;
$l9 = ($l4 & 0xFFFFFFFF);
do {
$t14 = ($l5 === $l4);
if ($t14) { break 1; }
$t15 = __loadI328S((($l8 + $l9) & 0xFFFFFFFF));
$t16 = (($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= __s32(4294967231));
if ($t16) { break 7; }
} while (false);
F98::run(($l3 + 184) & 0xFFFFFFFF, ($l8 + $l9) & 0xFFFFFFFF, (\is_int($v64 = $l5 - $l4) ? $v64 : __sub64($l5, $l4)));
} while (false);
do {
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run($l7);
} while (false);
__storeI64($l1 + 660, 0);
__storeI32($l1 + 656, 1097352);
__storeI64($l1 + 668, 0);
__storeI32($l1 + 676, 0);
do {
if (($addr = $l1 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t19;
$t20 = ($l4 === 0);
if ($t20) { break 1; }
if (($addr = $l1 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F212::run(($l3 + 184) & 0xFFFFFFFF, $t21, $l4);
if (($addr = $l1 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 === 0);
if ($t23) { break 1; }
__storeI64($l1 + 688, 0);
} while (false);
$l7 = ($l1 + 704) & 0xFFFFFFFF;
if (($addr = $l1 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
F212::run(($l3 + 184) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $t24, $l4);
do {
if (($addr = $l1 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U($l7);
F85::run($t28);
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t29);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t30);
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t31);
F2239::run($l1, ($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$t32 = (($l2 & 1) === 0);
if ($t32) { break 2; }
} while (false);
if (($addr = $l1 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
$t34 = ($l5 === 0);
if ($t34) { break 1; }
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t35;
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t36;
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t37;
$l10 = (\is_int($v64 = $l4 - $l6) ? $v64 : __sub64($l4, $l6));
F97::run(($l3 + 160) & 0xFFFFFFFF, __add64((((($l4 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10), $l5));
$l8 = ($l1 + 656) & 0xFFFFFFFF;
do {
$t38 = !(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t38) { break 1; }
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l4 < -6917529027641081856));
$l5 = ($l7) ? (((($l4 >> 56) & 255)) & 31) : $t40;
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t41;
$t42 = (($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t42) { break 5; }
if (($addr = $l1 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l7) ? $l8 : $t43;
$l9 = ($l4 & 0xFFFFFFFF);
do {
$t44 = ($l5 === $l4);
if ($t44) { break 1; }
$t45 = __loadI328S((($l7 + $l9) & 0xFFFFFFFF));
$t46 = (($t45 >= 0x80000000 ? $t45 - 0x100000000 : $t45) <= __s32(4294967231));
if ($t46) { break 7; }
} while (false);
F98::run(($l3 + 160) & 0xFFFFFFFF, ($l7 + $l9) & 0xFFFFFFFF, (\is_int($v64 = $l5 - $l4) ? $v64 : __sub64($l5, $l4)));
} while (false);
if (($addr = $l1 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t48;
F212::run(($l3 + 160) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $t47, $l4);
do {
if (($addr = $l1 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 === 0);
if ($t50) { break 1; }
__storeI64($l1 + 688, 0);
} while (false);
F264::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t51;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t52;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t53;
do {
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run($l8);
} while (false);
__storeI64($l1 + 752, 0);
__storeI64($l1 + 672, $l4);
__storeI64($l1 + 664, $l5);
__storeI32($l1 + 660, 0);
__storeI32($l1 + 656, $l7);
} while (false);
if (($addr = $l1 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t56;
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t57;
__storeI64($l1 + 660, 0);
__storeI32($l1 + 656, 1097352);
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t58;
__storeI64($l1 + 668, 0);
__storeI32($l1 + 676, 0);
__storeI64($l3 + 152, $l4);
__storeI64($l3 + 144, $l5);
__storeI64($l3 + 136, $l6);
F737::run(($l3 + 80) & 0xFFFFFFFF, $l1, ($l3 + 136) & 0xFFFFFFFF, $l2);
do {
do {
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = !__ltu64($t59, ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5));
if ($t60) { break 1; }
$l2 = ($l1 + 656) & 0xFFFFFFFF;
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 48, $t61);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 40, $t62);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t63);
do {
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F64::run($l2);
} while (false);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t66);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t67);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t68);
break 2;
} while (false);
do {
$t69 = ($l4 < 1);
if ($t69) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 752, 0);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l3 + 80) & 0xFFFFFFFF, 56);
break 5;
} while (false);
F48::run(2114635607, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2114635607, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2114635607, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2114635607, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
}
}
