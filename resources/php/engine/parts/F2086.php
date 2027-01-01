<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2086 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$l8 = ((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l7;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l5) ? $l1 : $t3;
$l10 = ($l7 & 0xFFFFFFFF);
$l5 = ($l9 + $l10) & 0xFFFFFFFF;
$l4 = $l7;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l8 === $l4);
if ($t4) { break 2; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t5;
$t6 = ($l11 === 92);
if ($t6) { break 3; }
do {
$t7 = F2096::run($l11);
$t8 = $t7 & 1;
if ($t8) { break 1; }
F67::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l7, $l4);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
if (($addr = $l3 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
if (($addr = $l3 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t12;
break 5;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
__storeI64($l2, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F67::run($l3, $l1, $l7, $l8);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t16;
break 2;
} while (false);
F97::run(($l3 + 72) & 0xFFFFFFFF, (\is_int($v64 = $l6 - $l7) ? $v64 : __sub64($l6, $l7)));
do {
do {
do {
$t17 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$l11 = ($l9 + $l10) & 0xFFFFFFFF;
$t18 = __loadI328S($l11);
$t19 = (($t18 >= 0x80000000 ? $t18 - 0x100000000 : $t18) <= __s32(4294967231));
if ($t19) { break 3; }
$t20 = __loadI328S($l5);
$t21 = (($t20 >= 0x80000000 ? $t20 - 0x100000000 : $t20) <= __s32(4294967231));
if ($t21) { break 2; }
F98::run(($l3 + 72) & 0xFFFFFFFF, $l11, (\is_int($v64 = $l4 - $l7) ? $v64 : __sub64($l4, $l7)));
} while (false);
$l12 = ($l9 + 2) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t22 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
do {
$l13 = ($l4 & 0xFFFFFFFF);
$l1 = ($l9 + $l13) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t23;
$t24 = ($l5 !== 92);
if ($t24) { break 1; }
do {
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t25 = (($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
F1030::run(($l3 + 72) & 0xFFFFFFFF, 65533);
__storeI64($l2, $l8);
break 3;
} while (false);
do {
$t26 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$l5 = $t26;
$t27 = ($l5 > 13);
if ($t27) { break 1; }
$t28 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 13312;
if ($t28) { break 3; }
} while (false);
$t29 = F2097::run($l5);
$l8 = $t29;
$t30 = (($l8 & 255) === 1);
if ($t30) { break 4; }
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
$l11 = ($l12 + $l13) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F99::run(($l3 + 72) & 0xFFFFFFFF, $l5);
__storeI64($l2, $l4);
do {
$t31 = ($l6 !== $l4);
if ($t31) { break 1; }
$l4 = $l6;
continue 7;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t32 = __loadI328S($l11);
$l5 = $t32;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t33 = (($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < __s32(4294967232));
if ($t33) { continue 1; }
break;
}
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
continue 5;
} while (false);
$t34 = F2096::run($l5);
$t35 = $t34 & 1;
if ($t35) { break 2; }
} while (false);
F264::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t36;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t37;
if (($addr = $l3 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t38;
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t39;
break 6;
} while (false);
F99::run(($l3 + 72) & 0xFFFFFFFF, $l5);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
__storeI64($l2, $l4);
continue 2;
} while (false);
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
__storeI64($l2, $l4);
$l11 = (($l8 & 0xFFFFFFFF)) >> (8 & 31);
$l5 = 2;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t40 = $l10;
if ($t40) { break 2; }
$t41 = ((($l5 + 4294967295) & 0xFFFFFFFF) > 5);
if ($t41) { break 2; }
$t42 = __loadI328U((($l1 + $l5) & 0xFFFFFFFF));
$t43 = F2097::run($t42);
$l8 = $t43;
$t44 = (($l8 & 255) !== 1);
if ($t44) { break 3; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
__storeI64($l2, $l4);
$l11 = ((($l8 & 0xFFFFFFFF)) >> (8 & 31)) | (($l11 << (4 & 31)) & 0xFFFFFFFF);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t45 = $l10;
if ($t45) { break 2; }
} while (false);
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
do {
do {
$l1 = ($l9 + (($l13 + $l5) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t46;
$t47 = ($l5 !== 13);
if ($t47) { break 1; }
$t48 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t48) { break 1; }
$t49 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t50 = ($t49 !== 10);
if ($t50) { break 1; }
$l8 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
break 2;
} while (false);
$t51 = ($l5 > 32);
if ($t51) { break 2; }
$t52 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t52) { break 2; }
} while (false);
__storeI64($l2, $l8);
$l4 = $l8;
} while (false);
do {
$t53 = ((($l11 + 4293853184) & 0xFFFFFFFF) < 4293853185);
if ($t53) { break 1; }
$t54 = (($l11 & 2095104) === 55296);
if ($t54) { break 1; }
F1030::run(($l3 + 72) & 0xFFFFFFFF, $l11);
continue 2;
} while (false);
F1030::run(($l3 + 72) & 0xFFFFFFFF, 65533);
continue 1;
}
} while (false);
F52::run(279252307, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(279252307, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
