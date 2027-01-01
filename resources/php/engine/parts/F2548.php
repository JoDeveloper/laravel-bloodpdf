<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2548 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t1;
$l9 = ((($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l1;
$l6 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l7) ? $l0 : $t2;
$l7 = ($l1 & 0xFFFFFFFF);
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$l11 = $l1;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === $l11);
if ($t3) { break 2; }
$t4 = ($l9 === $l11);
if ($t4) { break 7; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 === 38);
if ($t6) { break 3; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
$t7 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t7) { break 6; }
$t8 = (($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t8) { break 4; }
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$t9 = __loadI328S($l0);
$t10 = (($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) <= __s32(4294967231));
if ($t10) { break 3; }
do {
$t11 = ($l2 === $l8);
if ($t11) { break 1; }
$t12 = __loadI328S((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t13 = (($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) <= __s32(4294967231));
if ($t13) { break 3; }
} while (false);
F98::run($l4, $l0, (\is_int($v64 = $l2 - $l1) ? $v64 : __sub64($l2, $l1)));
break 6;
} while (false);
do {
do {
do {
$t14 = !(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = (($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t15) { break 3; }
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$t16 = __loadI328S($l0);
$t17 = (($t16 >= 0x80000000 ? $t16 - 0x100000000 : $t16) <= __s32(4294967231));
if ($t17) { break 2; }
F98::run($l4, $l0, (\is_int($v64 = $l11 - $l1) ? $v64 : __sub64($l11, $l1)));
} while (false);
$l12 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l11;
$t18 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t18) { break 8; }
do {
do {
$t19 = !(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
do {
$l7 = ($l6 & 0xFFFFFFFF);
$t20 = __loadI328U((($l10 + $l7) & 0xFFFFFFFF));
$l0 = $t20;
$t21 = ($l0 === 38);
if ($t21) { break 1; }
F99::run($l4, $l0);
$l11 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 4;
} while (false);
$l11 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2));
$t22 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t22) { break 2; }
do {
$t23 = !(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
do {
do {
do {
do {
$l3 = ($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t24;
$t25 = ($l0 !== 35);
if ($t25) { break 1; }
$t26 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t26) { break 4; }
$t27 = __loadI328U((($l10 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = ($t27 + 4294967208) & 0xFFFFFFFF;
$l14 = ($l3 & 223) ? $l9 : ((\is_int($v64 = $l6 + 3) ? $v64 : __add64($l6, 3)));
$l1 = ((($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l8;
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l2;
$l7 = ($l10 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = 0;
$l15 = ($l3 & 4294967263) & 255;
$l16 = 0;
$l6 = $l14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t28 = ($l9 === $l6);
if ($t28) { break 1; }
$t29 = ($l1 === $l6);
if ($t29) { break 11; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t30;
$l3 = ($l17 + 4294967248) & 0xFFFFFFFF;
do {
do {
$t31 = $l15;
if ($t31) { break 1; }
$t32 = (($l3 & 255) < 10);
if ($t32) { break 4; }
do {
$t33 = (((($l17 + 4294967199) & 0xFFFFFFFF) & 255) >= 6);
if ($t33) { break 1; }
$l18 = ((($l17 + 4294967209) & 0xFFFFFFFF)) & 255;
break 6;
} while (false);
$l18 = ((((($l17 + 4294967231) & 0xFFFFFFFF) & 255) < 6)) ? (((((($l17 + 4294967241) & 0xFFFFFFFF)) & 255) << (32 & 63)) | 1) : 0;
$t34 = (($l18 & 1) === 0);
if ($t34) { break 2; }
$l18 = (($l18 >> 32) & 4294967295);
break 5;
} while (false);
$l3 = $l3 & 255;
$t35 = ($l3 < 10);
if ($t35) { break 5; }
} while (false);
$l9 = $l6;
} while (false);
$t36 = !(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t36) { break 14; }
$l7 = 65533;
$t37 = ($l16 | ((int)(($l0 === 0)))) & 1;
if ($t37) { break 7; }
$t38 = (($l0 & 4294967264) === 128);
if ($t38) { break 6; }
$l7 = $l0;
break 7;
} while (false);
$l18 = $l3 & 255;
} while (false);
$l3 = (int)(($l0 > 1114111));
$l0 = ($l3) ? $l0 : (((($l0 << (4 & 31)) & 0xFFFFFFFF) + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l16 = $l3 | $l16;
break 2;
} while (false);
$t39 = (((($l0 * 10) & 0xFFFFFFFF)) + $l3) & 0xFFFFFFFF;
$l3 = (int)(($l0 > 1114111));
$l0 = ($l3) ? $l0 : $t39;
$l16 = $l3 | $l16;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$l7 = $l0;
$l0 = ($l0 + 4294967168) & 0xFFFFFFFF;
$t40 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 536977410;
if ($t40) { break 1; }
$t41 = __loadI3216U((((($l0 << (1 & 31)) & 0xFFFFFFFF) + 1249220) & 0xFFFFFFFF));
$l7 = $t41;
} while (false);
F2554::run($l4, $l7);
$l11 = $l9;
$t42 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t42) { continue 8; }
$t43 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t43) { break 2; }
$t44 = __loadI328U((($l10 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = __add64($l9, (((int)(($t44 === 59)))));
continue 8;
} while (false);
$l16 = __s8_32($l0 & 255);
$t45 = ((((($l16 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t45) { break 6; }
$l14 = $l0;
$l9 = (\is_int($v64 = $l6 + 32) ? $v64 : __add64($l6, 32));
$l1 = ((($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l9 : $l2;
$l18 = ((($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l11;
$l0 = ($l12 + $l7) & 0xFFFFFFFF;
$l9 = $l11;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t46 = !(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t46) { break 1; }
$t47 = ($l8 === $l9);
if ($t47) { break 2; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = F1825::run($t48);
$t50 = $t49 & 1;
if ($t50) { break 3; }
$l18 = $l9;
} while (false);
do {
$t51 = !(($l18 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t51) { break 1; }
$t52 = !(($l18 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t52) { break 5; }
do {
$t53 = __loadI328U((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t53;
$t54 = ($l0 !== 59);
if ($t54) { break 1; }
$t55 = (($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) <= __s32(4294967231));
if ($t55) { break 7; }
__storeI64($l5 + 40, -5764607523034234880);
__storeI32($l5 + 28, 0);
__storeI32($l5 + 24, $l3);
__storeI64($l5 + 32, (\is_int($v64 = $l18 - $l11) ? $v64 : __sub64($l18, $l11)));
$t56 = F2555::run(($l5 + 24) & 0xFFFFFFFF);
$l6 = $t56;
$t57 = (($l6 & 255) !== 1);
if ($t57) { break 16; }
F2554::run($l4, (((($l6 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l11 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
continue 17;
} while (false);
$t58 = ($l13 === 0);
if ($t58) { break 1; }
$t59 = ($l0 === 61);
if ($t59) { break 15; }
$t60 = F1825::run($l0);
$t61 = $t60 & 1;
if ($t61) { break 15; }
} while (false);
$t62 = !(($l6 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t62) { break 6; }
$t63 = (($l8 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t63) { break 6; }
$t64 = (($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) <= __s32(4294967231));
if ($t64) { break 7; }
do {
$t65 = ($l18 === $l8);
if ($t65) { break 1; }
$t66 = __loadI328S((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t67 = (($t66 >= 0x80000000 ? $t66 - 0x100000000 : $t66) <= __s32(4294967231));
if ($t67) { break 9; }
} while (false);
$l9 = (\is_int($v64 = $l18 - $l11) ? $v64 : __sub64($l18, $l11));
$l6 = (\is_int($v64 = $l9 + -2) ? $v64 : __add64($l9, -2));
$t68 = ((2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t68) { break 14; }
do {
do {
do {
do {
$t69 = ($l6 & 0xFFFFFFFF);
if ($t69 === 0) { break 3; } elseif ($t69 === 1) { break 2; } elseif ($t69 === 2) { break 1; } else { break 3; }
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t70;
$t71 = ($l0 === 1886610030);
if ($t71) { break 3; }
$t72 = ($l0 === 1953461617);
if ($t72) { break 3; }
$t73 = ($l0 === 2037411683);
if ($t73) { break 3; }
break 17;
} while (false);
$t74 = __loadI648U((($l3 + 1) & 0xFFFFFFFF));
$t75 = __loadI648U((($l3 + 2) & 0xFFFFFFFF));
$l6 = (($t74 << (8 & 63)) | $l14) | ($t75 << (16 & 63));
$t76 = ($l6 === 6776178);
if ($t76) { break 2; }
$t77 = ($l6 !== 7368033);
if ($t77) { break 16; }
break 2;
} while (false);
$t78 = __loadI328U((($l3 + 1) & 0xFFFFFFFF));
$l0 = ((($t78 << (8 & 31)) & 0xFFFFFFFF) | ($l16 & 255)) & 65535;
$t79 = ($l0 === 29804);
if ($t79) { break 1; }
$t80 = ($l0 !== 29799);
if ($t80) { break 15; }
} while (false);
__storeI64($l5 + 16, -5764607523034234880);
__storeI64($l5 + 8, $l9);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l3);
$t81 = F2555::run($l5);
$l6 = $t81;
$t82 = (($l6 & 255) !== 1);
if ($t82) { break 14; }
F2554::run($l4, (((($l6 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l11 = $l18;
continue 15;
} while (false);
F48::run(1322315194, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
F48::run(1322315194, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1322315194, 310);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1322315194, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1322315194, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F99::run($l4, 38);
continue 1;
}
} while (false);
F52::run(1322315194, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1322315194, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1322315194, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1322315194, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
