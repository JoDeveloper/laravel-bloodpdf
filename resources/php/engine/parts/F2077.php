<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2077 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
$t0 = ($l9 > 3);
if ($t0) { break 1; }
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t2 = (($l1 & 65535) >= $t1);
if ($t2) { break 1; }
if (($addr = $l0 + 770) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
$t4 = ($l12 > 1);
if ($t4) { break 1; }
$l13 = $l1 & 65535;
$t5 = __loadI6432U($l0 + 716);
$l14 = $t5;
$t6 = __ltu64($l14, (((\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2))) << ((($l12) ? 2 : 1) & 63)));
if ($t6) { break 1; }
$t7 = __loadI6432U($l0 + 712);
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = (\is_int($v64 = $t7 + $l14) ? $v64 : __add64($t7, $l14));
$l14 = $t8;
$t10 = (($l14 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l0 + 724) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
if (($addr = $l0 + 720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t12;
$t13 = __ltu64($l14, ((\is_int($v64 = $l12 + $l15) ? $v64 : __add64($l12, $l15))));
if ($t13) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t14;
$l1 = 1;
$t15 = F714::run($l0, $l13);
$l17 = $t15;
$t16 = F714::run($l0, (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1)));
$l18 = $t16;
$t17 = ($l17 === $l18);
if ($t17) { break 2; }
$t18 = ($l18 > $l12);
if ($t18) { break 1; }
$l14 = $l17;
$l13 = $l18;
$t19 = __ltu64($l13, ((\is_int($v64 = $l14 + 10) ? $v64 : __add64($l14, 10))));
if ($t19) { break 1; }
$l12 = ((($l16 + $l15) & 0xFFFFFFFF) + $l17) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 - $l14) ? $v64 : __sub64($l13, $l14));
$t20 = F261::run($l12, $l13, 0);
$l15 = $t20;
$t21 = (($l15 & 65535) === 0);
if ($t21) { break 2; }
do {
do {
do {
$t22 = (__s32((__s16_32($l15 & 65535))) > __s32(4294967295));
if ($t22) { break 1; }
$l17 = ($l9 + 1) & 0xFFFFFFFF;
$l19 = ($l12 + 5) & 0xFFFFFFFF;
$l14 = 10;
$l15 = 32;
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = (($l9 & 1) === 0);
if ($t23) { break 4; }
$t24 = ($l15 === 0);
if ($t24) { break 4; }
$l20 = (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4));
$t25 = (($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t25) { break 3; }
$l9 = 1;
$t26 = (($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t26) { break 4; }
$t27 = F256::run($l12, $l13, $l14);
$l1 = $t27;
$t28 = F256::run($l12, $l13, (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2)));
$l18 = $t28;
$t29 = (($l1 & 2) === 0);
if ($t29) { break 4; }
do {
do {
$t30 = (($l1 & 1) === 0);
if ($t30) { break 1; }
$l21 = (\is_int($v64 = $l14 + 8) ? $v64 : __add64($l14, 8));
$t31 = (($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t31) { break 6; }
$t32 = F261::run($l12, $l13, $l20);
$l22 = (float)__s32((__s16_32($t32 & 65535)));
$t33 = F261::run($l12, $l13, (\is_int($v64 = $l14 + 6) ? $v64 : __add64($l14, 6)));
$l23 = (float)__s32((__s16_32($t33 & 65535)));
break 2;
} while (false);
$l21 = (\is_int($v64 = $l14 + 6) ? $v64 : __add64($l14, 6));
$t34 = (($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t34) { break 5; }
$t35 = __loadI328S((($l19 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t35;
$l24 = $l16 & 255;
$l23 = (float)__s32((((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < __s32(0))) ? ($l24 | 4294967040) : $l24));
$t36 = __loadI328S((($l12 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t36;
$l24 = $l16 & 255;
$l22 = (float)__s32((((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < __s32(0))) ? ($l24 | 4294967040) : $l24));
} while (false);
do {
do {
$t37 = (($l1 & 8) === 0);
if ($t37) { break 1; }
$l14 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
$t38 = (($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t38) { break 6; }
$l25 = 0.0;
$l26 = 0.0;
$t39 = F261::run($l12, $l13, $l21);
$l27 = ((float)__s32((__s16_32($t39 & 65535)))) * (6.103515625E-5);
$l28 = $l27;
break 2;
} while (false);
do {
$t40 = (($l1 & 64) === 0);
if ($t40) { break 1; }
$l14 = (\is_int($v64 = $l21 + 4) ? $v64 : __add64($l21, 4));
$t41 = (($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t41) { break 6; }
$t42 = F261::run($l12, $l13, $l21);
$l28 = ((float)__s32((__s16_32($t42 & 65535)))) * (6.103515625E-5);
$t43 = F261::run($l12, $l13, (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2)));
$l27 = ((float)__s32((__s16_32($t43 & 65535)))) * (6.103515625E-5);
$l25 = 0.0;
$l26 = 0.0;
break 2;
} while (false);
do {
$t44 = $l1 & 128;
if ($t44) { break 1; }
$l25 = 0.0;
$l27 = 1.0;
$l26 = 0.0;
$l28 = 1.0;
$l14 = $l21;
break 2;
} while (false);
$l14 = (\is_int($v64 = $l21 + 8) ? $v64 : __add64($l21, 8));
$t45 = (($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t45) { break 5; }
$t46 = F261::run($l12, $l13, $l21);
$l28 = ((float)__s32((__s16_32($t46 & 65535)))) * (6.103515625E-5);
$t47 = F261::run($l12, $l13, (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2)));
$l25 = ((float)__s32((__s16_32($t47 & 65535)))) * (6.103515625E-5);
$t48 = F261::run($l12, $l13, (\is_int($v64 = $l21 + 4) ? $v64 : __add64($l21, 4)));
$l26 = ((float)__s32((__s16_32($t48 & 65535)))) * (6.103515625E-5);
$t49 = F261::run($l12, $l13, (\is_int($v64 = $l21 + 6) ? $v64 : __add64($l21, 6)));
$l27 = ((float)__s32((__s16_32($t49 & 65535)))) * (6.103515625E-5);
} while (false);
$l9 = 1;
$t50 = F2077::run($l0, $l18, $l2 + ($l4 * (($l6 * $l23) + ($l5 * $l22))), $l3 - ($l4 * (($l8 * $l23) + ($l7 * $l22))), $l4, ($l6 * $l25) + ($l5 * $l28), ($l6 * $l27) + ($l5 * $l26), ($l8 * $l25) + ($l7 * $l28), ($l8 * $l27) + ($l7 * $l26), $l17, $l10);
$t51 = (($t50 & 1) === 0);
if ($t51) { break 4; }
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l1 & 32) >> (5 & 31);
continue 1;
}
} while (false);
$t52 = (($l15 & 65535) > 8192);
if ($t52) { break 3; }
$l29 = $l15 & 65535;
$l30 = $l29 << (1 & 63);
$l31 = (\is_int($v64 = $l30 + 12) ? $v64 : __add64($l30, 12));
$t53 = (($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t53) { break 3; }
$l32 = (\is_int($v64 = $l30 + 10) ? $v64 : __add64($l30, 10));
$l21 = 0;
$l14 = -2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
$t54 = ($l30 === $l20);
if ($t54) { break 2; }
$t55 = F256::run($l12, $l13, (\is_int($v64 = $l14 + 12) ? $v64 : __add64($l14, 12)));
$l0 = $t55;
$t56 = (($l0 & 65535) > 8191);
if ($t56) { break 5; }
$l33 = $l0 & 65535;
$l0 = (int)((($l33 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)));
$l14 = $l20;
$l21 = (\is_int($v64 = $l33 + 1) ? $v64 : __add64($l33, 1));
$t57 = $l0;
if ($t57) { break 5; }
continue 1;
}
} while (false);
$l1 = 0;
$t58 = F256::run($l12, $l13, $l32);
$l20 = __add64($l31, ($t58 & 65535));
$t59 = !(($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t59) { break 4; }
$l0 = 0;
$l14 = 0;
do {
$t60 = ($l21 === 0);
if ($t60) { break 1; }
F78::run($l11, 0, 0, 0, 24, $l21, 0, 1661531695);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t61;
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t62;
} while (false);
__storeI64($l11 + 40, $l14);
__storeI64($l11 + 32, 0);
__storeI32($l11 + 28, 0);
__storeI32($l11 + 24, $l0);
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t63 = (($l33 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t63) { break 1; }
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t64;
$l30 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t65 = ($l30 !== 2);
if ($t65) { break 1; }
$l0 = $l16;
break 3;
} while (false);
$l0 = (int)(($l30 === 0));
$l17 = ($l0) ? 16 : 32;
$l18 = ($l0) ? 2 : 4;
$l32 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$l1 = 0;
$l14 = $l21;
$l0 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t66 = (((int)(($l14 === 0))) === 0);
if ($t66) { break 1; }
$l30 = $l32;
continue 3;
} while (false);
do {
do {
do {
do {
$t67 = __loadI328U((($l0 + 16) & 0xFFFFFFFF));
$l9 = $t67;
$t68 = (($l9 & $l18) === 0);
if ($t68) { break 1; }
$t69 = (($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t69) { break 2; }
$l1 = 0;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 === 0);
if ($t71) { break 13; }
F85::run($l16);
break 13;
} while (false);
$t72 = $l9 & $l17;
if ($t72) { break 3; }
$l31 = (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2));
$t73 = (($l31 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t73) { break 2; }
do {
$t74 = !(($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t74) { break 1; }
$l1 = 0;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = ($t75 === 0);
if ($t76) { break 13; }
F85::run($l16);
break 13;
} while (false);
$t77 = F261::run($l12, $l13, $l20);
$l1 = ($l1 + (__s16_32($t77 & 65535))) & 0xFFFFFFFF;
$l20 = $l31;
break 3;
} while (false);
$t78 = __loadI328U((($l12 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t78;
$l1 = ((($l9 & $l17) ? $l15 : ((0 - $l15) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
break 2;
} while (false);
F45::run(830765847, 763);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t79 = ((($l1 + 4294934528) & 0xFFFFFFFF) > 4294901759);
if ($t79) { break 1; }
$l1 = 0;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 === 0);
if ($t81) { break 10; }
F85::run($l16);
break 10;
} while (false);
$l22 = (float)($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1);
do {
do {
$t82 = ($l30 !== 0);
if ($t82) { break 1; }
__storeF64($l0, $l22);
break 2;
} while (false);
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l22);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l21 === 0);
if ($t83) { break 2; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t84;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t85;
__storeF64($l1, $l3 - ($l4 * (($l7 * $l22) + ($l8 * $l23))));
__storeF64($l0, $l2 + ($l4 * (($l5 * $l22) + ($l6 * $l23))));
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l14 = 0;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t86 = ($l32 === $l29);
if ($t86) { break 1; }
do {
$t87 = F256::run($l12, $l13, __add64(($l32 << (1 & 63)), 10));
$l21 = $t87 & 65535;
$t88 = !(($l21 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t88) { break 1; }
$l34 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t89 = !(($l34 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t89) { break 3; }
} while (false);
F48::run(830765847, 885);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 1;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 === 0);
if ($t91) { break 8; }
F85::run($l16);
break 8;
} while (false);
do {
$l31 = (\is_int($v64 = $l34 - $l14) ? $v64 : __sub64($l34, $l14));
$t92 = ($l31 === 0);
if ($t92) { break 1; }
$l1 = ($l16 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t93;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t94;
$l14 = 1;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = $t95 & 1;
if ($t96) { break 1; }
$l20 = (\is_int($v64 = $l31 + -1) ? $v64 : __add64($l31, -1));
$l0 = ($l1 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t97;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t98;
$l14 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 1; }
$l22 = $l8;
$l2 = $l4;
break 3;
} while (false);
$l2 = ($l2 + $l4) * (0.5);
$l22 = ($l22 + $l8) * (0.5);
} while (false);
$l20 = $l31;
} while (false);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t101 = F74::run($l10, 56, 3057805571);
$l0 = $t101;
__storeF64($l0 + 16, $l2);
__storeF64($l0 + 8, $l22);
__storeI328($l0, 0);
$l5 = $l22;
$l3 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t102 = !(($l14 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t102) { break 1; }
$l21 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l0 = ($l1 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t103;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t104;
do {
if (($addr = $l0 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
$t106 = (($t105 & 1) === 0);
if ($t106) { break 1; }
$t107 = F74::run($l10, 56, 3057805571);
$l0 = $t107;
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l8);
__storeI328($l0, 1);
$l5 = $l8;
$l3 = $l4;
$l14 = $l21;
continue 5;
} while (false);
$l7 = $l22;
$l6 = $l2;
$l30 = $l20;
$t108 = ($l21 === $l20);
if ($t108) { break 3; }
do {
$t109 = (($l21 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t109) { break 1; }
F48::run(1528902785, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l1 + (__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l0 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = (($t110 & 1) === 0);
if ($t111) { break 2; }
$l30 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t112;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t113;
break 3;
} while (false);
$t114 = F74::run($l10, 56, 3057805571);
__storeI328($t114, 3);
$l14 = $l34;
continue 5;
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4 + $t115) * (0.5);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l8 + $t116) * (0.5);
$l30 = $l21;
} while (false);
$t117 = F74::run($l10, 56, 3057805571);
$l0 = $t117;
__storeF64($l0 + 48, $l6);
__storeF64($l0 + 40, $l7);
__storeI328($l0, 2);
__storeF64($l0 + 32, $l6 + (($l4 - $l6) * (0.6666666666666666)));
__storeF64($l0 + 24, $l7 + (($l8 - $l7) * (0.6666666666666666)));
__storeF64($l0 + 16, $l3 + (($l4 - $l3) * (0.6666666666666666)));
__storeF64($l0 + 8, $l5 + (($l8 - $l5) * (0.6666666666666666)));
$l5 = $l7;
$l3 = $l6;
$l14 = $l30;
continue 1;
}
} while (false);
break;
}
F48::run(1528902785, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t118 = (($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t118) { break 1; }
$l1 = 0;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = ($t119 === 0);
if ($t120) { break 6; }
$t121 = __loadI6432U($l11 + 24);
F85::run($t121);
break 6;
} while (false);
do {
$t122 = __loadI328S((($l12 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t122;
$t123 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > __s32(4294967295));
if ($t123) { break 1; }
$l1 = 0;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 === 0);
if ($t125) { break 6; }
$t126 = __loadI6432U($l11 + 24);
F85::run($t126);
break 6;
} while (false);
$l14 = 1;
$l30 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
do {
do {
$t127 = $l1 & 8;
if ($t127) { break 1; }
$l20 = $l30;
break 2;
} while (false);
do {
$t128 = (($l30 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t128) { break 1; }
$l1 = 0;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 === 0);
if ($t130) { break 7; }
$t131 = __loadI6432U($l11 + 24);
F85::run($t131);
break 7;
} while (false);
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2));
$t132 = __loadI648U((($l12 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = (\is_int($v64 = $t132 + 1) ? $v64 : __add64($t132, 1));
} while (false);
do {
$t133 = !__ltu64(((\is_int($v64 = $l21 - $l33) ? $v64 : __sub64($l21, $l33))), $l14);
if ($t133) { break 1; }
$l1 = 0;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 === 0);
if ($t135) { break 6; }
$t136 = __loadI6432U($l11 + 24);
F85::run($t136);
break 6;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t137 = ($l14 === 0);
if ($t137) { break 2; }
$t138 = F74::run(($l11 + 24) & 0xFFFFFFFF, 24, 1661531695);
$l0 = $t138;
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI328($l0 + 16, $l1);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
continue 1;
}
} while (false);
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t139;
continue 1;
}
} while (false);
F45::run(830765847, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l9 ^ 1;
break 2;
} while (false);
$l1 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
return $l1;
}
}
