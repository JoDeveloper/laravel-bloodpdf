<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2708 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l6 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = F2619::run($l1, $l2, $l5);
$l8 = $t0;
$t1 = !(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t2;
$t3 = ($l9 < 32);
if ($t3) { break 1; }
$l10 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = ($l9 !== 34);
if ($t4) { break 1; }
__storeI64($l3, $l11);
break 2;
} while (false);
$t5 = !(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t5) { break 8; }
$t6 = __loadI328U((($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = ($t6 < 32);
if ($t7) { break 8; }
$l12 = ($l1 + 3) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = F2619::run($l1, $l2, $l13);
$l11 = $t8;
$t9 = !(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t9) { break 9; }
do {
$l14 = ($l11 & 0xFFFFFFFF);
$t10 = __loadI328U((($l1 + $l14) & 0xFFFFFFFF));
$l9 = $t10;
$t11 = ($l9 === 34);
if ($t11) { break 1; }
$t12 = ($l9 < 32);
if ($t12) { break 10; }
$l13 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t13 = !(($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t13) { break 10; }
$t14 = __loadI328U((($l1 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = ($t14 < 32);
if ($t15) { break 10; }
$l11 = (\is_int($v64 = $l11 + 3) ? $v64 : __add64($l11, 3));
$l9 = ($l12 + $l14) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t16 = !(($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t16) { continue 3; }
$t17 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$t18 = ($t17 !== 92);
if ($t18) { continue 3; }
$t19 = !(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t19) { break 11; }
$l11 = (\is_int($v64 = $l11 + 2) ? $v64 : __add64($l11, 2));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t20;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$t21 = ($l14 >= 32);
if ($t21) { continue 1; }
break 11;
}
} while (false);
break;
}
$l13 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t22 = ($l13 === $l4);
if ($t22) { break 8; }
__storeI64($l3, $l13);
$t23 = ($l8 !== $l11);
if ($t23) { break 2; }
} while (false);
$t24 = (($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t24) { break 2; }
do {
$t25 = F2626::run(($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l5) ? $v64 : __sub64($l8, $l5)));
$t26 = $t25 & 1;
if ($t26) { break 1; }
__storeI64($l0 + 64, $l4);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 6);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
break 9;
} while (false);
do {
do {
$t27 = ($l8 !== $l10);
if ($t27) { break 1; }
$l11 = 0;
$l9 = 1097352;
$l14 = 0;
$l2 = 0;
break 2;
} while (false);
$t28 = (($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t28) { break 4; }
F642::run(($l6 + 8) & 0xFFFFFFFF, ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l10) ? $v64 : __sub64($l8, $l10)), 3145218743);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t29;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t30;
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t31;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t32;
} while (false);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l14);
__storeI32($l0 + 8, $l9);
__storeI328($l0, 0);
break 8;
} while (false);
$t33 = (($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t33) { break 3; }
do {
$t34 = ($l11 !== $l10);
if ($t34) { break 1; }
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 1097352);
__storeI328($l0, 0);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
break 8;
} while (false);
$l2 = (\is_int($v64 = $l8 - $l10) ? $v64 : __sub64($l8, $l10));
$l13 = (\is_int($v64 = $l5 - $l10) ? $v64 : __sub64($l5, $l10));
$l9 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
$l11 = (\is_int($v64 = $l11 - $l10) ? $v64 : __sub64($l11, $l10));
$t35 = ((23 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
F2709::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, $l10, $l13, $l2);
if (($addr = $l6 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = $t36;
if ($t37) { break 2; }
__storeI64($l6 + 136, 0);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 152, 0);
__storeI64($l6 + 128, 24);
__storeI32($l6 + 120, ($l6 + 136) & 0xFFFFFFFF);
F2710::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, ($l6 + 120) & 0xFFFFFFFF, $l10, $l2);
do {
if (($addr = $l6 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = $t38;
if ($t39) { break 1; }
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t40;
$t41 = !(($l11 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN));
if ($t41) { break 8; }
F642::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, $l11, 1013399583);
if (($addr = $l6 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t42;
if (($addr = $l6 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t43;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t44;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t45);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l14);
__storeI32($l0 + 8, $l9);
__storeI328($l0, 0);
break 11;
} while (false);
__copy($__bloodpdfEngineM, $l7, ($l6 + 168) & 0xFFFFFFFF, 72);
break 3;
} while (false);
F2709::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, $l10, $l13, $l2);
do {
do {
do {
if (($addr = $l6 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = $t46;
if ($t47) { break 1; }
F78::run(($l6 + 56) & 0xFFFFFFFF, 0, 0, 0, 0, $l11, 1, 3280318015);
__storeI64($l6 + 248, $l11);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t48;
$l14 = ($l8 & 0xFFFFFFFF);
__storeI32($l6 + 240, $l14);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t49;
F2710::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, ($l6 + 240) & 0xFFFFFFFF, $l10, $l2);
if (($addr = $l6 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$t51 = ($t50 === 0);
if ($t51) { break 3; }
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t52;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t53;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t54;
if (($addr = $l6 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t55;
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t56;
__copy($__bloodpdfEngineM, ($l6 + 80) & 0xFFFFFFFF, ((($l6 + 160) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
F85::run($l8 & 4294967295);
break 2;
} while (false);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t57;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t58;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t59;
if (($addr = $l6 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t60;
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t61;
__copy($__bloodpdfEngineM, ($l6 + 80) & 0xFFFFFFFF, ((($l6 + 160) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
} while (false);
__storeI64($l0 + 32, $l11);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l13);
__storeI32($l0 + 12, $l9);
__storeI32($l0 + 8, $l14);
__copy($__bloodpdfEngineM, ($l0 + 40) & 0xFFFFFFFF, ($l6 + 80) & 0xFFFFFFFF, 40);
break 3;
} while (false);
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t62;
$t63 = (($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t63) { break 7; }
do {
$t64 = ($l2 !== 0);
if ($t64) { break 1; }
F85::run($l8 & 4294967295);
$l14 = 0;
$l13 = 0;
} while (false);
__storeI64($l0 + 24, $l13);
__storeI64($l0 + 16, $l2);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l14);
__storeI328($l0, 0);
break 9;
} while (false);
__copy($__bloodpdfEngineM, $l7, ($l6 + 168) & 0xFFFFFFFF, 72);
} while (false);
if (($addr = $l0 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t65;
F181::run($l7);
__storeI64($l0 + 64, $l4);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, $l9);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
break 7;
} while (false);
F48::run(1572609371, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1572609371, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1572609371, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(506699791, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(506699791, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3, $l4);
$l9 = ((($l6 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
F1126::run($l9, $l1, $l2, $l4);
__copy($__bloodpdfEngineM, $l7, $l9, 72);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 256) & 0xFFFFFFFF;
}
}
