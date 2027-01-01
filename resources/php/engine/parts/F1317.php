<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1317 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1338::run(($l5 + 142) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
$t0 = $l4 & 1;
if ($t0) { break 1; }
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 785) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2 & 1;
if ($t3) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
if (($addr = $l5 + 142) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7 & 1;
if ($t8) { break 2; }
} while (false);
F1540::run(($l5 + 112) & 0xFFFFFFFF, $l1, $l2, $l3, 1, $l4);
$l6 = -1;
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
if (($addr = $l5 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t11 = ($l7 === $l6);
if ($t11) { break 3; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$t13 = ($l3 !== 3221225471);
if ($t13) { continue 1; }
break;
}
$l6 = 0;
$l4 = 0;
$l9 = 0;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t15;
$t16 = ($l10 === 0);
if ($t16) { break 1; }
F78::run(($l5 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l10, 0, 1088746255);
if (($addr = $l5 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t17;
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
} while (false);
__storeI64($l5 + 200, $l9);
__storeI64($l5 + 192, 0);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l4);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = (($l6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
$l6 = 0;
if (($addr = $l5 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t20;
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = ($l6 !== $l7);
if ($t22) { break 1; }
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 === 0);
if ($t24) { break 6; }
F85::run($l11);
break 6;
} while (false);
$l4 = ($l6 & 0xFFFFFFFF);
$l12 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l6 = $l12;
$l13 = ($l8 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 !== 3221225471);
if ($t26) { continue 1; }
$l6 = 0;
__storeI64($l5 + 160, 0);
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 0);
if (($addr = $l13 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
$l3 = ($l11 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l13 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t28;
$l10 = $l4;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l6 === 32);
if ($t29) { break 2; }
do {
$t30 = ((($l2 >> ($l4 & 31)) & 1) === 0);
if ($t30) { break 1; }
$t31 = !__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : __add64($l10, $l6))), $l9);
if ($t31) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t32;
$t33 = F74::run(($l5 + 144) & 0xFFFFFFFF, 4, 1088746255);
__storeI32($t33, $l14);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l5 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t34;
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1029::run($l5, $l2, $t35);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t36;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t37;
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t38;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t39;
do {
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 1; }
F85::run($l2);
} while (false);
$t42 = F121::run($l1, $l3, $l4, $l10, $l6);
__storeI32($l13, $t42 | 1073741824);
$l6 = $l12;
continue 1;
}
} while (false);
F119::run(($l5 + 168) & 0xFFFFFFFF, $l2, $l6);
if (($addr = $l5 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t43;
if (($addr = $l5 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t44;
$t45 = ($l4 === 173);
if ($t45) { continue 1; }
$t46 = F74::run(($l5 + 184) & 0xFFFFFFFF, 4, 1088746255);
__storeI32($t46, $l4);
continue 1;
}
} while (false);
if (($addr = $l5 + 143) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t47;
F78::run(($l5 + 48) & 0xFFFFFFFF, 0, 0, 0, 28, $l7, 0, 2130320997);
__storeI64($l5 + 96, 0);
__storeI32($l5 + 92, 0);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 104, $t48);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l5 + 88, $t49);
do {
$t50 = $l4 & 1;
if ($t50) { break 1; }
F1925::run($l1, $l2, 0, $l7, ($l5 + 88) & 0xFFFFFFFF);
$l4 = ($l5 + 88) & 0xFFFFFFFF;
break 3;
} while (false);
$t51 = F79::run($l1, 32);
$l13 = $t51;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (($l6 < -6917529027641081856)) ? $l2 : $t52;
$l8 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l9 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t53 = (((int)(($l9 === 0))) === 0);
if ($t53) { break 1; }
$l4 = ($l5 + 88) & 0xFFFFFFFF;
break 4;
} while (false);
do {
do {
$l6 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t54 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
$t55 = __loadI328U((($l14 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t56 = ($t55 === 32);
if ($t56) { break 2; }
$l4 = ($l8 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l10 = $l6;
$t57 = (((int)(($l10 === 0))) === 0);
if ($t57) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l6 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t58;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t59 = ($l3 !== 32);
if ($t59) { continue 1; }
break;
}
F119::run(($l5 + 72) & 0xFFFFFFFF, $l2, $l10);
if (($addr = $l5 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t61 = F1019::run($t60);
$l6 = ((($t61 & 255) === 9)) ? $l6 : $l10;
} while (false);
F1925::run($l1, $l2, $l6, $l9, ($l5 + 88) & 0xFFFFFFFF);
$l9 = $l6;
continue 3;
} while (false);
F48::run(1065160498, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t62 = F74::run(($l5 + 88) & 0xFFFFFFFF, 28, 2130320997);
$l4 = $t62;
__storeI64($l4 + 4, 0);
__storeI32($l4, 32);
__storeI64($l4 + 12, 0);
__storeI3216($l4 + 26, 32768);
__storeI32($l4 + 22, 256);
__storeI3216($l4 + 20, $l13);
$l9 = $l6;
continue 1;
}
} while (false);
$l4 = ($l5 + 112) & 0xFFFFFFFF;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t63);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t64);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t65);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
