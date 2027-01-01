<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2283 {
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
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
if (($addr = $l0 + 457) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l0 + 458) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2 & 1;
if ($t3) { break 1; }
if (($addr = $l0 + 459) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 2; }
} while (false);
do {
do {
$t6 = (($l3 & 1) === 0);
if ($t6) { break 1; }
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t8;
$l8 = ($l1 + 656) & 0xFFFFFFFF;
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
$l9 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t10 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
do {
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l6) ? $l8 : $t11;
$l1 = ($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 === 60);
if ($t13) { break 1; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 8;
} while (false);
do {
$l11 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
$t14 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t16 = ($t15 !== 33);
if ($t16) { break 1; }
$t17 = __loadI328U((($l1 + 2) & 0xFFFFFFFF));
$t18 = ($t17 !== 45);
if ($t18) { break 1; }
$t19 = __loadI328U((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t20 = ($t19 !== 45);
if ($t20) { break 1; }
$l11 = (\is_int($v64 = $l5 + 6) ? $v64 : __add64($l5, 6));
$l11 = __add64((((($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l11), -2);
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t21 = !__ltu64(((\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2))), $l7);
if ($t21) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 !== 45);
if ($t23) { break 2; }
$t24 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t25 = ($t24 !== 45);
if ($t25) { break 2; }
$t26 = __loadI328U((($l1 + 2) & 0xFFFFFFFF));
$t27 = ($t26 !== 62);
if ($t27) { break 2; }
$l11 = $l5;
} while (false);
$l5 = (\is_int($v64 = $l11 + 3) ? $v64 : __add64($l11, 3));
continue 10;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
$l12 = 0;
$l13 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l14 = $l13;
do {
$t28 = !(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
$t29 = __loadI328U((($l3 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = (int)(($t29 === 47));
$l14 = ($l12) ? ((\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2))) : $l13;
} while (false);
$l11 = ((($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l14;
$l15 = ($l14 & 0xFFFFFFFF);
$l1 = ($l3 + $l15) & 0xFFFFFFFF;
$l5 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l11 === $l5);
if ($t30) { break 2; }
do {
$t31 = __loadI328S($l1);
$l16 = $t31;
$t32 = F2287::run($l16);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 2;
} while (false);
break;
}
do {
$t34 = ($l14 === $l7);
if ($t34) { break 1; }
$t35 = __loadI328S((($l3 + $l15) & 0xFFFFFFFF));
$t36 = (($t35 >= 0x80000000 ? $t35 - 0x100000000 : $t35) <= __s32(4294967231));
if ($t36) { break 3; }
} while (false);
$t37 = (($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) <= __s32(4294967231));
if ($t37) { break 3; }
__storeI64($l4 + 120, -5764607523034234880);
__storeI32($l4 + 108, 0);
$l11 = (\is_int($v64 = $l5 - $l14) ? $v64 : __sub64($l5, $l14));
__storeI64($l4 + 112, $l11);
$l3 = ($l3 + $l15) & 0xFFFFFFFF;
__storeI32($l4 + 104, $l3);
do {
do {
do {
$t38 = F299::run(($l4 + 104) & 0xFFFFFFFF, 1248048);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
$t40 = ($l12 === 0);
if ($t40) { break 2; }
$t41 = ($l9 === 0);
if ($t41) { break 12; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
break 9;
} while (false);
$t42 = $l9;
if ($t42) { break 8; }
$t43 = ($l12 === 0);
if ($t43) { break 2; }
break 7;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t44 = $l9;
if ($t44) { break 7; }
F45::run(920717665, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 72, -5764607523034234880);
__storeI64($l4 + 64, $l11);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, $l3);
$t45 = F299::run(($l4 + 56) & 0xFFFFFFFF, 1248264);
$t46 = (($t45 & 1) === 0);
if ($t46) { break 5; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t47 = ($l10 === 0);
if ($t47) { break 4; }
$l9 = 0;
$t48 = ($l10 > 511);
if ($t48) { break 9; }
break 6;
} while (false);
$l10 = (($l10 > 1)) ? $l10 : 1;
break 8;
} while (false);
F52::run(920717665, 168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(920717665, 168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(920717665, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 96, -5764607523034234880);
__storeI64($l4 + 88, $l11);
__storeI32($l4 + 84, 0);
__storeI32($l4 + 80, $l3);
$t49 = F299::run(($l4 + 80) & 0xFFFFFFFF, 1247952);
$t50 = $t49 & 1;
if ($t50) { break 4; }
__storeI64($l4 + 48, -5764607523034234880);
__storeI64($l4 + 40, $l11);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, $l3);
$t51 = F299::run(($l4 + 32) & 0xFFFFFFFF, 1247880);
$t52 = $t51 & 1;
if ($t52) { break 4; }
__storeI64($l4 + 24, -5764607523034234880);
__storeI64($l4 + 16, $l11);
$l9 = 0;
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l3);
$t53 = F299::run(($l4 + 8) & 0xFFFFFFFF, 1248072);
$t54 = $t53 & 1;
if ($t54) { break 4; }
} while (false);
$l11 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t55 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t55) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t56;
do {
$l12 = $l3 & 255;
$t57 = ($l12 === 0);
if ($t57) { break 1; }
$l3 = (($l16 === $l12)) ? 0 : $l3;
break 5;
} while (false);
$t58 = ($l16 === 34);
if ($t58) { break 3; }
$t59 = ($l16 === 39);
if ($t59) { break 3; }
$t60 = ($l16 !== 62);
if ($t60) { break 2; }
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
} while (false);
$l5 = ((($l13 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l13;
continue 5;
} while (false);
$l3 = 0;
break 2;
} while (false);
$l3 = $l16;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
break;
}
} while (false);
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t61;
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t62;
$l3 = ($l1 + 656) & 0xFFFFFFFF;
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t63;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t64 = (($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
$l10 = 0;
break 3;
} while (false);
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($l6) ? $l3 : $t65;
$l8 = ($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t66;
$l1 = ($l12 + 4294967287) & 0xFFFFFFFF;
$t67 = ($l1 > 23);
if ($t67) { break 1; }
$t68 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t68) { break 1; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 2;
} while (false);
$l10 = 1;
$t69 = ($l12 !== 60);
if ($t69) { break 2; }
do {
$l11 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
$t70 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t70) { break 1; }
$t71 = __loadI328U((($l8 + 1) & 0xFFFFFFFF));
$t72 = ($t71 !== 33);
if ($t72) { break 1; }
$t73 = __loadI328U((($l8 + 2) & 0xFFFFFFFF));
$t74 = ($t73 !== 45);
if ($t74) { break 1; }
$t75 = __loadI328U((($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t76 = ($t75 !== 45);
if ($t76) { break 1; }
$l11 = (\is_int($v64 = $l5 + 6) ? $v64 : __add64($l5, 6));
$l11 = __add64((((($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l11), -2);
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
$l1 = ($l8 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t77 = !__ltu64(((\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2))), $l7);
if ($t77) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$t79 = ($t78 !== 45);
if ($t79) { break 2; }
$t80 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t81 = ($t80 !== 45);
if ($t81) { break 2; }
$t82 = __loadI328U((($l1 + 2) & 0xFFFFFFFF));
$t83 = ($t82 !== 62);
if ($t83) { break 2; }
$l11 = $l5;
} while (false);
$l5 = (\is_int($v64 = $l11 + 3) ? $v64 : __add64($l11, 3));
continue 4;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t84 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t84) { break 2; }
$t85 = __loadI328U((($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t86 = ($t85 !== 47);
if ($t86) { break 2; }
$l1 = ($l8 + 2) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l5 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t87 = ($l7 !== $l5);
if ($t87) { break 1; }
$l5 = $l7;
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$t89 = F2287::run($t88);
$t90 = (($t89 & 1) === 0);
if ($t90) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
do {
$t91 = ($l11 === $l7);
if ($t91) { break 1; }
$t92 = __loadI328S((($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t93 = (($t92 >= 0x80000000 ? $t92 - 0x100000000 : $t92) > __s32(4294967231));
if ($t93) { break 1; }
F52::run(256496657, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t94 = ($l5 === $l7);
if ($t94) { break 1; }
$t95 = __loadI328S((($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t96 = (($t95 >= 0x80000000 ? $t95 - 0x100000000 : $t95) <= __s32(4294967231));
if ($t96) { break 2; }
} while (false);
__storeI64($l4 + 120, -5764607523034234880);
$l10 = 0;
__storeI32($l4 + 108, 0);
$l14 = (\is_int($v64 = $l5 - $l11) ? $v64 : __sub64($l5, $l11));
__storeI64($l4 + 112, $l14);
$l1 = ($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l4 + 104, $l1);
$t97 = F299::run(($l4 + 104) & 0xFFFFFFFF, 1248288);
$t98 = $t97 & 1;
if ($t98) { break 3; }
__storeI64($l4 + 96, -5764607523034234880);
__storeI64($l4 + 88, $l14);
$l10 = 0;
__storeI32($l4 + 84, 0);
__storeI32($l4 + 80, $l1);
$t99 = F299::run(($l4 + 80) & 0xFFFFFFFF, 1248024);
$t100 = $t99 & 1;
if ($t100) { break 3; }
$l11 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l1 = ($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t101 = ($l11 === $l5);
if ($t101) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = ($t102 !== 62);
if ($t103) { break 2; }
$l11 = $l5;
} while (false);
$l5 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 4;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
break;
}
F52::run(256496657, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 2836, $l10);
__storeI32($l0 + 2832, ($l10) ? $l2 : 4294967295);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
