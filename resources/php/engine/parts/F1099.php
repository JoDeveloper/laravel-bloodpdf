<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1099 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
F65::run(($l4 + 72) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
__storeI64($l4 + 184, $l9);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t5);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t6);
F670::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
__storeI64($l4 + 160, $l10);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
__storeI64($l4 + 152, $l11);
if (($addr = $l4 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 148, $t9);
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
__storeI32($l4 + 144, $l1);
$l3 = 0;
do {
do {
do {
do {
$l11 = __add64(((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l11), -1);
$t11 = ((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
do {
do {
$t12 = ($l11 & 0xFFFFFFFF);
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { break 3; } elseif ($t12 === 2) { break 3; } elseif ($t12 === 3) { break 1; } else { break 2; }
} while (false);
$t13 = __loadI32(((($l10 < -6917529027641081856)) ? (($l4 + 144) & 0xFFFFFFFF) : $l1));
$t14 = ($t13 !== 1701736302);
if ($t14) { break 2; }
$t15 = ($l10 < 1);
if ($t15) { break 3; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
break 3;
} while (false);
$t16 = __loadI328U(((($l10 < -6917529027641081856)) ? (($l4 + 144) & 0xFFFFFFFF) : $l1));
$l3 = (int)(($t16 === 48));
} while (false);
do {
$t17 = ($l10 < 1);
if ($t17) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$t18 = ($l3 === 0);
if ($t18) { break 2; }
} while (false);
do {
$t19 = ($l9 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F704::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
do {
$t20 = ($l9 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$l12 = 0.75;
$l13 = 0;
$l10 = 0;
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t21;
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t22;
if (($addr = $l4 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t23;
$l17 = 0;
$l18 = $l2;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l16 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t24 = ($l15 === $l10);
if ($t24) { break 1; }
F670::run(($l4 + 24) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t25;
__storeI64($l4 + 112, $l9);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t26;
__storeI64($l4 + 104, $l11);
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 100, $t27);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t28;
__storeI32($l4 + 96, $l20);
$l21 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
do {
$t29 = F1097::run(($l4 + 96) & 0xFFFFFFFF);
$l1 = $t29 & 255;
$t30 = ($l1 === 10);
if ($t30) { break 1; }
$l10 = $l21;
$l13 = $l1;
$t31 = ($l9 < 1);
if ($t31) { continue 9; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l21;
$l13 = $l1;
continue 9;
} while (false);
F2079::run(($l4 + 8) & 0xFFFFFFFF, $l3, $l8, $l7, $l6, $l5);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 === 1);
if ($t33) { break 2; }
$l1 = 0;
$l22 = (int)(($l9 < -6917529027641081856));
$t34 = ((($l22) ? (((($l9 >> 56) & 255)) & 31) : $l11) === 12);
if ($t34) { break 3; }
break 4;
} while (false);
F344::run($l16, $l15, $l14);
__storeI328($l0 + 12, $l13);
__storeI328($l0 + 14, $l17 & 1);
__storeI328($l0 + 13, 1);
__storeI32($l0 + 8, $l18);
__storeF64($l0, ($l19 & 1) ? $l12 : (2.25));
break 8;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = \unpack('e', \pack('q', $t35))[1];
$l19 = 1;
$l10 = $l21;
$t36 = ($l9 < 1);
if ($t36) { continue 6; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l21;
continue 6;
} while (false);
$t37 = F21::run(($l22) ? (($l4 + 96) & 0xFFFFFFFF) : $l20, 1053324, 12);
$l1 = (int)(($t37 === 0));
} while (false);
do {
$t38 = ($l9 < 1);
if ($t38) { break 1; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$t39 = $l1;
if ($t39) { break 2; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t40 = F1092::run($l3, $l2);
$l9 = $t40;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t41 = (($l9 & 255) !== 1);
if ($t41) { continue 1; }
break;
}
$l18 = (((($l9 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l18 = $l2;
} while (false);
$l17 = $l1 ^ 1;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
