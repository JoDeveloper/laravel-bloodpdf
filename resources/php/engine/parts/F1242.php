<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1242 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < (14 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 71);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 !== 73);
if ($t4) { break 1; }
$t5 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t6 = ($t5 !== 70);
if ($t6) { break 1; }
$t7 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t8 = ($t7 === 56);
if ($t8) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053921);
break 2;
} while (false);
do {
do {
$t9 = __loadI328S((($l2 + 10) & 0xFFFFFFFF));
$l5 = $t9;
$t10 = (($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) <= __s32(4294967295));
if ($t10) { break 1; }
$l6 = 13;
$l7 = 0;
$l8 = 0;
break 2;
} while (false);
$l9 = 1;
$l8 = 13;
$l7 = 3 << ((((($l5 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = (\is_int($v64 = $l7 + 13) ? $v64 : __add64($l7, 13));
$t11 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 28);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057594);
break 3;
} while (false);
$l10 = ($l0 + 56) & 0xFFFFFFFF;
$l11 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l12 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l3;
$l5 = ($l11 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l6;
$t12 = ($l14 === $l15);
if ($t12) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t13;
$t14 = ($l9 === 59);
if ($t14) { break 4; }
$t15 = ($l9 === 44);
if ($t15) { break 2; }
$l6 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t16 = ($l9 !== 33);
if ($t16) { continue 1; }
break;
}
$t17 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
$l14 = (\is_int($v64 = $l15 + 2) ? $v64 : __add64($l15, 2));
do {
$t18 = __loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t19 = ($t18 !== 249);
if ($t19) { break 1; }
$t20 = __ltu64($l3, ((\is_int($v64 = $l15 + 7) ? $v64 : __add64($l15, 7))));
if ($t20) { break 1; }
$t21 = __loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = ($t21 < 4);
if ($t22) { break 1; }
$t23 = __loadI328U((($l5 + 6) & 0xFFFFFFFF));
$l13 = $t23;
$t24 = __loadI328U((($l5 + 3) & 0xFFFFFFFF));
$l12 = $t24;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = (($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
$l6 = $l14;
continue 4;
} while (false);
$l6 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t26 = __loadI648U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t26;
$l14 = (\is_int($v64 = $l6 + $l15) ? $v64 : __add64($l6, $l15));
$t27 = ($l15 === 0);
if ($t27) { continue 3; }
continue 1;
}
} while (false);
break;
}
do {
$l6 = (\is_int($v64 = $l15 + 10) ? $v64 : __add64($l15, 10));
$t28 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 30);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053251);
break 3;
} while (false);
$t29 = F1254::run($l2, $l3, (\is_int($v64 = $l15 + 5) ? $v64 : __add64($l15, 5)));
$l16 = $t29;
do {
do {
$t30 = F1254::run($l2, $l3, (\is_int($v64 = $l15 + 7) ? $v64 : __add64($l15, 7)));
$l11 = $t30;
$t31 = (((((16384 - $l11) & 0xFFFFFFFF) | ((16384 - $l16) & 0xFFFFFFFF)) & 65535) > 16383);
if ($t31) { break 1; }
$l17 = $l11 & 65535;
$l18 = $l16 & 65535;
$l19 = (\is_int($v64 = $l17 * $l18) ? $v64 : __mul64($l17, $l18));
$t32 = (($l19 ^ \PHP_INT_MIN) < (67108865 ^ \PHP_INT_MIN));
if ($t32) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052688);
break 3;
} while (false);
do {
do {
$t33 = __loadI328S((($l5 + 9) & 0xFFFFFFFF));
$l20 = $t33;
$t34 = (($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) <= __s32(4294967295));
if ($t34) { break 1; }
$l6 = $l6;
break 2;
} while (false);
$l9 = 1;
$l8 = $l6;
$l7 = 3 << ((((($l20 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = (\is_int($v64 = $l7 + $l6) ? $v64 : __add64($l7, $l6));
$t35 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057566);
break 4;
} while (false);
do {
do {
$t36 = (($l7 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
$t37 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t37) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 35);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1060089);
break 3;
} while (false);
do {
$t38 = __loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l21 = $t38;
$t39 = (((($l21 + 4294967287) & 0xFFFFFFFF) & 255) > 248);
if ($t39) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 25);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057290);
break 3;
} while (false);
$l22 = $l16 & 65535;
$l23 = $l11 & 65535;
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t40) { break 2; }
$t41 = __loadI648U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t41;
$t42 = ($l15 === 0);
if ($t42) { break 2; }
do {
$l14 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l6 = (\is_int($v64 = $l14 + $l15) ? $v64 : __add64($l14, $l15));
$t43 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
do {
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI6432U($l4 + 8);
F85::run($t46);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1055941);
break 5;
} while (false);
F212::run(($l4 + 8) & 0xFFFFFFFF, ($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15);
continue 1;
}
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t47;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t48;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t49;
do {
do {
$l26 = (int)(($l19 === 0));
$t50 = ($l26 === 0);
if ($t50) { break 1; }
$l27 = 0;
break 2;
} while (false);
$t51 = F267::run($l19, 1, 1480994017);
$l27 = ($t51 & 0xFFFFFFFF);
} while (false);
$t52 = F267::run(4096, 2, 1480994017);
$l28 = $t52;
$t53 = F267::run(4096, 1, 1480994017);
$l29 = $t53;
$l30 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l14 = $l30;
$l6 = 0;
$t54 = F267::run(4096, 1, 1480994017);
$l31 = $t54;
$l32 = ($l29 & 0xFFFFFFFF);
$l9 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t55 = ($l14 !== $l6);
if ($t55) { break 1; }
$l33 = ($l30 + 1) & 0xFFFFFFFF;
$l34 = ($l31 & 0xFFFFFFFF);
$l35 = ($l28 & 0xFFFFFFFF);
$l9 = 0;
$l36 = 0;
$l37 = 0;
$l5 = 65535;
$l6 = 0;
$l11 = 0;
$l38 = ($l30 + 2) & 0xFFFFFFFF;
$l39 = $l38;
$l40 = ($l21 + 1) & 0xFFFFFFFF;
$l41 = $l40;
break 3;
} while (false);
__storeI648($l9, $l6);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t56 = !(($l36 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t56) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = $l41;
$l42 = $l39;
$l43 = $l5;
$l5 = ($l25 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l44 = (int)(($l9 >= $l21));
$t57 = $l44;
if ($t57) { break 2; }
$t58 = !(($l6 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t58) { break 2; }
$t59 = ($l9 >= 32);
if ($t59) { break 8; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$l11 = (($t60 << ($l9 & 31)) & 0xFFFFFFFF) | $l11;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t61 = $l44;
if ($t61) { break 1; }
F85::run($l31 & 4294967295);
F85::run($l29 & 4294967295);
F85::run($l28 & 4294967295);
$t62 = (((int)(($l24 === 0))) === 0);
if ($t62) { break 5; }
break 6;
} while (false);
$t63 = ($l21 >= 32);
if ($t63) { break 7; }
$l9 = ($l9 - $l21) & 0xFFFFFFFF;
$l45 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l44 = $l11 & (($l45 + 4294967295) & 0xFFFFFFFF);
$l5 = 65535;
$l46 = $l11 >> ($l21 & 31);
$l11 = $l46;
$l39 = $l38;
$l41 = $l40;
$t64 = ($l44 === $l30);
if ($t64) { continue 1; }
break;
}
do {
$t65 = ($l44 !== $l33);
if ($t65) { break 1; }
F85::run($l31 & 4294967295);
F85::run($l29 & 4294967295);
F85::run($l28 & 4294967295);
$t66 = (((int)(($l24 === 0))) === 0);
if ($t66) { break 4; }
break 5;
} while (false);
$l14 = 0;
$l11 = $l44;
do {
$t67 = ($l44 < $l42);
if ($t67) { break 1; }
do {
do {
$t68 = ($l43 === 65535);
if ($t68) { break 1; }
$t69 = ($l44 === $l42);
if ($t69) { break 2; }
} while (false);
F85::run($l31 & 4294967295);
F85::run($l29 & 4294967295);
F85::run($l28 & 4294967295);
$t70 = (((int)(($l24 === 0))) === 0);
if ($t70) { break 5; }
break 6;
} while (false);
__storeI328($l34, $l37);
$l14 = 1;
$l11 = $l43;
} while (false);
$l5 = ($l34 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t71 = ($l11 < $l30);
if ($t71) { break 2; }
$t72 = ((4094 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t72) { break 2; }
$t73 = ($l11 >= 4096);
if ($t73) { break 9; }
$t74 = __loadI328U((($l32 + $l11) & 0xFFFFFFFF));
__storeI328($l5, $t74);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t75 = __loadI3216U((($l35 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t75;
continue 1;
}
} while (false);
$t76 = ($l11 >= 4096);
if ($t76) { break 8; }
$t77 = __loadI328U((($l32 + $l11) & 0xFFFFFFFF));
$l37 = $t77;
__storeI328($l5, $l37);
$l11 = ($l27 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l47 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l48 = __add64(((\is_int($v64 = $l36 + $l47) ? $v64 : __add64($l36, $l47))), 1);
$t78 = ($l14 === $l47);
if ($t78) { break 2; }
$t79 = !(($l48 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t79) { break 2; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11, $t80);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l47 = (\is_int($v64 = $l47 + 1) ? $v64 : __add64($l47, 1));
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
$l39 = $l42;
$l41 = $l21;
$t81 = ($l43 === 65535);
if ($t81) { continue 1; }
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
$l39 = $l42;
$l41 = $l21;
$t82 = ($l42 > 4095);
if ($t82) { continue 1; }
__storeI3216((($l35 + (($l42 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l43);
__storeI328((($l32 + $l42) & 0xFFFFFFFF), $l37);
$l39 = ($l42 + 1) & 0xFFFFFFFF;
$l41 = ($l21 + (((int)(($l21 < 12))) & ((int)(($l39 === $l45))))) & 0xFFFFFFFF;
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
continue 1;
}
} while (false);
F85::run($l31 & 4294967295);
F85::run($l29 & 4294967295);
F85::run($l28 & 4294967295);
$t83 = ($l24 === 0);
if ($t83) { break 2; }
} while (false);
F85::run($l25);
} while (false);
$l43 = $l20 & 64;
$l31 = 0;
do {
do {
do {
do {
$t84 = ($l26 === 0);
if ($t84) { break 1; }
$l39 = 0;
$l49 = 0;
break 2;
} while (false);
$l49 = (\is_int($v64 = $l19 * 3) ? $v64 : __mul64($l19, 3));
$t85 = F267::run($l49, 1, 1480994017);
$l39 = ($t85 & 0xFFFFFFFF);
$t86 = $l12 & 1;
if ($t86) { break 2; }
} while (false);
$l42 = 0;
$l19 = 0;
break 2;
} while (false);
$t87 = F292::run($l19, 1, 1480994017);
$l42 = ($t87 & 0xFFFFFFFF);
$l9 = ($l19 & 0xFFFFFFFF);
$t88 = ($l9 === 0);
if ($t88) { break 1; }
__fill($__bloodpdfEngineM, $l42, 255, $l9);
} while (false);
$l24 = ($l43) ? 4 : 1;
$l16 = $l16 & 65535;
$l7 = (\is_int($v64 = $l8 + $l7) ? $v64 : __add64($l8, $l7));
$l48 = 0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t89 = ($l31 === $l24);
if ($t89) { break 10; }
$l47 = 0;
$l28 = 1;
do {
$t90 = ($l43 === 0);
if ($t90) { break 1; }
$l9 = ($l31 & 0xFFFFFFFF);
$t91 = __loadI648U((($l9 + 1220748) & 0xFFFFFFFF));
$l28 = $t91;
$t92 = __loadI648U((($l9 + 1220744) & 0xFFFFFFFF));
$l47 = $t92;
} while (false);
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
$l29 = (\is_int($v64 = $l18 * $l28) ? $v64 : __mul64($l18, $l28));
$l41 = __mul32($l16, (($l28 & 0xFFFFFFFF)));
$l21 = __mul32($l16, (($l47 & 0xFFFFFFFF)));
$l36 = __add64(((\is_int($v64 = $l18 * $l47) ? $v64 : __mul64($l18, $l47))), -1);
$l44 = ($l27 + (__mul32($l16, (($l48 & 0xFFFFFFFF))))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t93 = !(($l47 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t93) { continue 2; }
$t94 = !(($l48 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t94) { continue 2; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l44 + $l9) & 0xFFFFFFFF;
$l9 = ($l39 + (__mul32((($l21 + $l9) & 0xFFFFFFFF), 3))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t95 = ($l18 === $l6);
if ($t95) { break 2; }
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t96;
$l15 = __add64((__mul64(($l11 & 255), 3)), $l8);
$l14 = (\is_int($v64 = $l15 + 2) ? $v64 : __add64($l15, 2));
$t97 = !(($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t97) { break 1; }
$t98 = !(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t98) { break 11; }
$t99 = __loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l9, $t99);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t100 = !(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t100) { break 12; }
$t101 = __loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328((($l9 + 1) & 0xFFFFFFFF), $t101);
$t102 = !(($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t102) { break 13; }
$t103 = __loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328((($l9 + 2) & 0xFFFFFFFF), $t103);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 3) & 0xFFFFFFFF;
$t104 = (($l12 & ((int)((($l11 & 255) === ($l13 & 255))))) !== 1);
if ($t104) { continue 1; }
break;
}
$l15 = (\is_int($v64 = $l36 + $l6) ? $v64 : __add64($l36, $l6));
$t105 = !(($l15 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t105) { break 12; }
__storeI328((($l42 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$l30 = 1;
continue 2;
} while (false);
break;
}
$l44 = ($l44 + $l16) & 0xFFFFFFFF;
$l21 = ($l21 + $l41) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + $l29) ? $v64 : __add64($l36, $l29));
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
$l47 = (\is_int($v64 = $l47 + $l28) ? $v64 : __add64($l47, $l28));
continue 1;
}
break;
}
} while (false);
F47::run(740497008, 501);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(740497008, 531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(740497008, 622);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(740497008, 643);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(740497008, 835);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(740497008, 846);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(740497008, 859);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(740497008, 872);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t106 = $l26;
if ($t106) { break 1; }
F85::run($l27);
} while (false);
do {
do {
$t107 = (($l30 & 1) === 0);
if ($t107) { break 1; }
$l2 = $l42;
break 2;
} while (false);
$l9 = (int)(($l19 === 0));
$l2 = 0;
$l19 = 0;
$t108 = $l9;
if ($t108) { break 1; }
F85::run($l42);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
__storeI32($l0 + 80, $l1);
__storeI32($l0 + 88, $l23);
__storeI32($l0 + 84, $l22);
__storeI3216($l0 + 96, 257);
$l9 = 0;
__storeI3216($l0 + 102, 0);
__storeI32($l0 + 98, 134217728);
__storeI64($l0 + 48, $l19);
__storeI64($l0 + 40, $l19);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l2);
__storeI64($l0 + 24, $l49);
__storeI64($l0 + 16, $l49);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l39);
__storeI32($l0 + 92, 0);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058195);
} while (false);
$l9 = 1;
} while (false);
__storeI328($l0, $l9);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
