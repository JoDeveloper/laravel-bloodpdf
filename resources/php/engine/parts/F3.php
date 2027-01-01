<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l2 = 0;
do {
$t0 = ($l1 > 1073741824);
if ($t0) { break 1; }
$t1 = ((__popcnt($l1)) !== 1);
if ($t1) { break 1; }
$l3 = (($l0 > 1)) ? $l0 : 1;
do {
do {
$t2 = ($l0 > 488);
if ($t2) { break 1; }
$t3 = ($l1 > 16);
if ($t3) { break 1; }
$l1 = ($l3 + 23) & 0xFFFFFFFF;
$l3 = $l1 & 1008;
do {
$l2 = $l1 >> (4 & 31);
$l0 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l0 + 1292748) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
$t5 = ($l1 === 0);
if ($t5) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = ($l0 + 1292748) & 0xFFFFFFFF;
$l0 = $t6;
__storeI32($t7, $l0);
do {
do {
$t8 = ($l0 === 0);
if ($t8) { break 1; }
__storeI32($l0 + 4, 0);
break 2;
} while (false);
F4::run($l2);
} while (false);
$l2 = ($l1 + 8) & 0xFFFFFFFF;
__storeI32($l1 + 4, 1110589772);
__storeI32($l1, $l3 | 3);
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1, $t9 | 2);
break 4;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = 15;
break 2;
} while (false);
$l0 = (($l1 > 16)) ? $l1 : 16;
$l1 = ($l3 + $l0) & 0xFFFFFFFF;
$t10 = ($l1 < $l3);
if ($t10) { break 2; }
$t11 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < __s32(0));
if ($t11) { break 2; }
$l5 = (\is_int($v64 = $l0 + -1) ? $v64 : __add64($l0, -1));
$l3 = (($l3 + 23) & 0xFFFFFFFF) & 4294967280;
$t12 = F5::run($l3);
$l4 = $t12;
} while (false);
$l6 = (\is_int($v64 = $l5 + 8) ? $v64 : __add64($l5, 8));
$t13 = __loadI32(0 + 1292744);
$l1 = $t13;
$t14 = __loadI32(0 + 1292740);
$l7 = $t14;
$l8 = (__add64(((((1298704 > 16)) ? 1298704 : 16)), 23)) & 8589934576;
$l9 = ((($l8 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$l0 = ($l7) ? $l7 : $l9;
$l10 = ($l1) ? $l1 : $l0;
$l11 = $l5 ^ -1;
$l12 = ((\is_int($v64 = $l6 + $l10) ? $v64 : __add64($l6, $l10))) & $l11;
$l13 = (($l3 + 4294967288) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l12 + $l13) ? $v64 : __add64($l12, $l13));
$l15 = ((int)(($l7 === 0))) & ((int)(((4294967280 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))));
$l16 = $l0;
$t15 = __loadI32(0 + 1294448);
$l17 = $t15;
$l18 = 8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l0 = $l4;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t16 = ($l0 > 399);
if ($t16) { break 1; }
do {
$l2 = $l0 >> (4 & 31);
$t17 = __loadI32((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1294348);
$l1 = $t17 & ((4294967295 << (($l0 & 15) & 31)) & 0xFFFFFFFF);
$t18 = ($l1 === 0);
if ($t18) { break 1; }
$l20 = (__ctz32($l1)) | ($l0 & 496);
break 3;
} while (false);
$l1 = $l17 & ((4294967294 << ($l2 & 31)) & 0xFFFFFFFF);
$t19 = ($l1 === 0);
if ($t19) { break 1; }
$l1 = __ctz32($l1);
$t20 = __loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 1294348);
$l20 = (__ctz32($t20)) | (($l1 << (4 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = 0;
$t21 = $l15 & 1;
if ($t21) { break 5; }
do {
do {
$t22 = !(($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$t23 = F6::run($l14);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 2; }
$l16 = $l14;
} while (false);
do {
$t25 = $l7;
if ($t25) { break 1; }
__storeI32(0 + 1292736, $l9);
} while (false);
$l0 = ($l16 & 0xFFFFFFFF);
__storeI32(0 + 1292740, $l0);
__storeI32(0 + 1292744, 0);
break 5;
} while (false);
$l15 = 1;
$l18 = 4294967295;
$t26 = (($l19 & 1) === 0);
if ($t26) { break 5; }
continue 3;
} while (false);
$l1 = ((($l20 << (2 & 31)) & 0xFFFFFFFF) + 1292748) & 0xFFFFFFFF;
$l0 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t27;
$t28 = ($l0 >= $l18);
if ($t28) { break 2; }
$t29 = ($l1 === 0);
if ($t29) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t30 & 4294967280;
$t31 = ($l2 < $l3);
if ($t31) { break 1; }
$l5 = $l1;
$l8 = ((\is_int($v64 = $l6 + $l5) ? $v64 : __add64($l6, $l5))) & $l11;
$t32 = !__ltu64(((\is_int($v64 = $l2 + $l5) ? $v64 : __add64($l2, $l5))), ((\is_int($v64 = $l8 + $l13) ? $v64 : __add64($l8, $l13))));
if ($t32) { break 4; }
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l0 = ($l20 + 1) & 0xFFFFFFFF;
$l19 = $l19 | ((int)(($l1 !== 0)));
continue 2;
} while (false);
break;
}
break;
}
F7::run($l1, $l2);
$l0 = ($l2 + $l1) & 0xFFFFFFFF;
$l10 = $l1;
$l12 = $l8;
} while (false);
$l18 = ($l12 & 0xFFFFFFFF);
$l1 = ($l18 + 4294967288) & 0xFFFFFFFF;
__storeI32($l1 + 4, 1110589772);
$l20 = (int)(($l1 === $l10));
__storeI32($l1, (($l20) ? 3 : 1) | $l3);
$l2 = ($l1 + $l3) & 0xFFFFFFFF;
do {
$t33 = $l20;
if ($t33) { break 1; }
F8::run($l10, ($l1 - $l10) & 0xFFFFFFFF);
} while (false);
do {
$t34 = ($l0 === $l2);
if ($t34) { break 1; }
F8::run($l2, ($l0 - $l2) & 0xFFFFFFFF);
$s0 = $l18;
return $s0;
} while (false);
do {
$t35 = __loadI32(0 + 1292740);
$t36 = ($l0 !== $t35);
if ($t36) { break 1; }
__storeI32(0 + 1292744, 0);
$s0 = $l18;
return $s0;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t37 | 2);
$s0 = $l18;
return $s0;
} while (false);
return $l2;
}
}
