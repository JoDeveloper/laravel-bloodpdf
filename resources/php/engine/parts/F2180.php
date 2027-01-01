<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2180 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
F97::run(($l4 + 120) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 16) ? $v64 : __add64($l7, 16)));
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l6) ? $l1 : $t2;
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = !(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
do {
$l11 = ($l10 & 0xFFFFFFFF);
$l6 = ($l8 + $l11) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t4;
$t5 = ((((($l12 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t5) { break 1; }
$t6 = ($l12 !== 95);
if ($t6) { break 2; }
} while (false);
$l5 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = ($l7 !== $l5);
if ($t7) { break 1; }
$l5 = $l7;
break 5;
} while (false);
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t8;
$t9 = F1825::run($l12);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = ($l12 === 95);
if ($t11) { break 1; }
$t12 = ($l12 !== 45);
if ($t12) { break 5; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
F99::run(($l4 + 120) & 0xFFFFFFFF, $l12);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 3;
} while (false);
if (($addr = $l4 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
F639::run(($l4 + 48) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l11, $l5);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
if (($addr = $l4 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
do {
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 === 0);
if ($t20) { break 1; }
F85::run($l11);
} while (false);
__storeI32($l0, $l12);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l7);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
F67::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l10, $l5);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t21;
__storeI64($l4 + 112, $l13);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t22;
__storeI64($l4 + 104, $l14);
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 100, $t23);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t24;
__storeI32($l4 + 96, $l15);
do {
do {
do {
do {
do {
$t25 = ($l10 === 0);
if ($t25) { break 1; }
$t26 = __loadI328U((($l9 + $l11) & 0xFFFFFFFF));
$l6 = $t26;
$l6 = ((int)((((($l6 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) & ((int)(($l6 !== 46)));
$t27 = (($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
$t28 = ($l6 === 0);
if ($t28) { break 3; }
break 4;
} while (false);
$l6 = 1;
$t29 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t29) { break 3; }
} while (false);
$t30 = ($l6 === 0);
if ($t30) { break 1; }
$t31 = __loadI328U((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t32 = (($t31 & 255) !== 40);
if ($t32) { break 2; }
} while (false);
$l16 = ((($l13 >> 56) & 255)) & 31;
break 2;
} while (false);
$l6 = (int)(($l13 < -6917529027641081856));
$l17 = ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l15;
do {
do {
$l16 = ((($l13 >> 56) & 255)) & 31;
$l18 = ($l6) ? $l16 : $l14;
$t33 = ($l18 !== 4);
if ($t33) { break 1; }
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 !== 1701736302);
if ($t35) { break 1; }
F98::run(($l4 + 120) & 0xFFFFFFFF, 1088553, 1);
break 2;
} while (false);
$l19 = ($l18 & 0xFFFFFFFF);
$l12 = 0;
$l10 = 4;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l10 === 0);
if ($t36) { break 3; }
do {
do {
$t37 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l20 = $t37;
$t38 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l20 < -6917529027641081856));
$t39 = ($l18 !== (($l11) ? (((($l20 >> 56) & 255)) & 31) : $t38));
if ($t39) { break 1; }
$t40 = ($l18 === 0);
if ($t40) { break 2; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t42 = F21::run($l17, ($l11) ? $l6 : $t41, $l19);
$t43 = ($t42 === 0);
if ($t43) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t44 = __loadF64((($l3 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t44;
$t45 = ((\abs($l21)) < (1.0E-5));
if ($t45) { break 1; }
F2142::run($l4, $l21);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t46;
__storeI64($l4 + 88, $l10);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t47;
__storeI64($l4 + 80, $l20);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 76, $t48);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t49;
__storeI32($l4 + 72, $l6);
$l12 = (int)(($l10 < -6917529027641081856));
F98::run(($l4 + 120) & 0xFFFFFFFF, ($l12) ? (($l4 + 72) & 0xFFFFFFFF) : $l6, ($l12) ? (((($l10 >> 56) & 255)) & 31) : $l20);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 < 1);
if ($t51) { break 2; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
F98::run(($l4 + 120) & 0xFFFFFFFF, 1088553, 1);
} while (false);
$l10 = $l5;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 < 1);
if ($t53) { continue 2; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l5;
continue 2;
} while (false);
$l6 = (int)(($l13 < -6917529027641081856));
F98::run(($l4 + 120) & 0xFFFFFFFF, ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l15, ($l6) ? $l16 : $l14);
$l10 = $l5;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 < 1);
if ($t55) { continue 1; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l5;
continue 1;
}
}
}
