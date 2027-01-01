<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F77 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
$l13 = (\is_int($v64 = $l10 - $l9) ? $v64 : __sub64($l10, $l9));
$t0 = (($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l14 = 0;
$l15 = 0;
do {
$t1 = ($l13 === 0);
if ($t1) { break 1; }
F78::run($l12, 0, 0, 0, 28, $l13, 0, 3194186665);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t2;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t3;
} while (false);
__storeI64($l12 + 184, $l15);
__storeI64($l12 + 176, 0);
__storeI32($l12 + 172, 0);
__storeI32($l12 + 168, $l14);
$l16 = ($l9 & 0xFFFFFFFF);
$l17 = ($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l18 = ((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l9;
$l10 = $l18;
$l19 = ((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l8;
$l15 = $l19;
$l20 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l9 === $l10);
if ($t4) { break 2; }
$t5 = ($l9 === $l15);
if ($t5) { break 3; }
$l21 = ((($l13 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN))) ? ((1 << ($l20 & 31)) & 0xFFFFFFFF) : 0;
do {
do {
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t6;
$l23 = (($l22 === 2379)) ? 2375 : ((($l22 === 2380)) ? 2376 : 0);
$t7 = ($l23 === 0);
if ($t7) { break 1; }
$t8 = F79::run($l0, 2366);
$l24 = $t8;
$t9 = F79::run($l0, $l23);
$l25 = $t9;
$t10 = (($l24 & 65535) === 0);
if ($t10) { break 1; }
$t11 = (($l25 & 65535) === 0);
if ($t11) { break 1; }
$t12 = F74::run(($l12 + 168) & 0xFFFFFFFF, 28, 3194186665);
$l14 = $t12;
__storeI32($l14 + 22, 0);
__storeI3216($l14 + 20, $l24);
__storeI32($l14 + 16, $l16);
__storeI32($l14 + 12, $l21);
__storeI32($l14 + 8, 0);
__storeI64($l14, 2366);
__storeI3216($l14 + 26, 0);
$t13 = F74::run(($l12 + 168) & 0xFFFFFFFF, 28, 3194186665);
$l14 = $t13;
__storeI32($l14 + 23, 0);
__storeI328($l14 + 22, 1);
__storeI3216($l14 + 20, $l25);
__storeI32($l14 + 16, $l16);
__storeI32($l14 + 12, 0);
__storeI64($l14 + 4, 0);
__storeI32($l14, $l23);
__storeI328($l14 + 27, 0);
break 2;
} while (false);
$l23 = 0;
$t14 = F79::run($l0, $l22);
$l24 = $t14;
do {
$t15 = (($l22 & 4294967294) === 8204);
if ($t15) { break 1; }
$t16 = F80::run($l22);
$l23 = $t16;
} while (false);
$t17 = F74::run(($l12 + 168) & 0xFFFFFFFF, 28, 3194186665);
$l14 = $t17;
__storeI32($l14 + 24, 0);
__storeI328($l14 + 23, (int)(($l22 === 32)));
__storeI328($l14 + 22, $l23 & 1);
__storeI3216($l14 + 20, $l24);
__storeI32($l14 + 16, $l16);
__storeI32($l14 + 12, $l21);
__storeI64($l14 + 4, 0);
__storeI32($l14, $l22);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$l20 = ($l20 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t18;
$t19 = ($l15 !== 0);
if ($t19) { break 1; }
if (($addr = $l12 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 === 0);
if ($t21) { break 6; }
if (($addr = $l12 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t22;
break 5;
} while (false);
do {
do {
do {
$l21 = (int)(($l3 === 0));
$t23 = $l21;
if ($t23) { break 1; }
__storeI32($l12 + 164, 1634429038);
__storeI64($l12 + 156, 7959386064226837356);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 156) & 0xFFFFFFFF, 3, 0, ($l12 + 168) & 0xFFFFFFFF);
do {
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t24;
$t25 = (($l10 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
if (($addr = $l12 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t26;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 !== 2352);
if ($t28) { break 1; }
$t29 = __loadI32((($l14 + 28) & 0xFFFFFFFF));
$t30 = ($t29 !== 2381);
if ($t30) { break 1; }
do {
$t31 = __loadI32((($l14 + 56) & 0xFFFFFFFF));
$l22 = $t31;
$t32 = ((($l22 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t32) { break 1; }
$t33 = (($l22 & 4294967288) !== 2392);
if ($t33) { break 2; }
} while (false);
__storeI328($l14 + 27, 1);
__storeI32($l12 + 152, 1919969382);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 152) & 0xFFFFFFFF, 1, 1, ($l12 + 168) & 0xFFFFFFFF);
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t34;
$t35 = ($l15 === 0);
if ($t35) { break 4; }
if (($addr = $l12 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328($t36 + 27, ((($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 9 : 0);
} while (false);
__storeI64($l12 + 144, 7092174795091702374);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 144) & 0xFFFFFFFF, 2, 0, ($l12 + 168) & 0xFFFFFFFF);
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t37;
if (($addr = $l12 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t38;
$l14 = ((((__mul32((($l26 & 0xFFFFFFFF)), 28)) + $l22) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
$l10 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l10 === 0);
if ($t39) { break 2; }
$l15 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
do {
do {
$t40 = __loadI328U((($l14 + 27) & 0xFFFFFFFF));
$t41 = ($t40 === 9);
if ($t41) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t42;
$t43 = ((($l17 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t43) { break 2; }
$t44 = (($l17 & 4294967288) === 2392);
if ($t44) { break 2; }
} while (false);
$l14 = ($l14 + 4294967268) & 0xFFFFFFFF;
$l10 = $l15;
continue 2;
} while (false);
break;
}
$t45 = ($l15 === 0);
if ($t45) { break 1; }
$l15 = 0;
$l27 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l10 === $l27);
if ($t46) { break 2; }
$l14 = 1;
do {
$t47 = !__ltu64(((\is_int($v64 = $l15 + 2) ? $v64 : __add64($l15, 2))), $l26);
if ($t47) { break 1; }
$t48 = __loadI32((($l22 + 28) & 0xFFFFFFFF));
$t49 = ($t48 !== 2381);
if ($t49) { break 1; }
$t50 = __loadI32((($l22 + 56) & 0xFFFFFFFF));
$l14 = (int)(($t50 !== 8204));
} while (false);
$t51 = ($l15 === $l26);
if ($t51) { break 5; }
do {
$t52 = $l14 ^ 1;
$l14 = ($l22 + 27) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = $t52 | ((int)(($t53 === 9)));
if ($t54) { break 1; }
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t56 = (($t55 & 4294967294) === 8204);
if ($t56) { break 1; }
__storeI328($l14, 2);
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l22 = ($l22 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI32($l12 + 140, 1751215206);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 140) & 0xFFFFFFFF, 1, 2, ($l12 + 168) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 136, 1667916660);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 136) & 0xFFFFFFFF, 1, 0, ($l12 + 168) & 0xFFFFFFFF);
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t57;
} while (false);
if (($addr = $l12 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t58;
$l17 = ($l20 + 4294967268) & 0xFFFFFFFF;
$l26 = 0;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = ((($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l15;
$l14 = ($l17 + (__mul32((($l10 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t59 = ($l15 === $l10);
if ($t59) { break 2; }
$t60 = ($l27 === $l10);
if ($t60) { break 4; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l14 = ($l14 + 28) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t62 = F82::run($t61);
$t63 = $t62 & 1;
if ($t63) { continue 1; }
break;
}
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t64;
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t65;
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t66;
$l22 = ($l20 + (__mul32((($l26 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l14 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l22 + 24, $t67);
__storeI64($l22 + 16, $l29);
__storeI64($l22 + 8, $l28);
__storeI64($l22, $l27);
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
continue 2;
} while (false);
break;
}
$l10 = $l15;
do {
$t68 = !(($l26 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t68) { break 1; }
__storeI64($l12 + 176, $l26);
$l10 = $l26;
} while (false);
$l26 = ((($l15 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l15 : $l26;
$l15 = 0;
$l22 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l26 === $l15);
if ($t69) { break 2; }
do {
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 === 2367);
if ($t71) { break 1; }
$l22 = ($l22 + 28) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 2;
} while (false);
break;
}
$t72 = ($l15 === 0);
if ($t72) { break 1; }
$l14 = ($l22 + 4294967268) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = 0 - $l15) ? $v64 : __sub64(0, $l15));
if (($addr = $l22 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 128, $t73);
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 120, $t74);
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 112, $t75);
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 104, $t76);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l15 === 0);
if ($t77) { break 2; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l14 + 28) & 0xFFFFFFFF), $t78);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l14 + 36) & 0xFFFFFFFF), $t79);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l14 + 44) & 0xFFFFFFFF), $t80);
if (($addr = $l14 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32((($l14 + 52) & 0xFFFFFFFF), $t81);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l14 = ($l14 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l12 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l20 + 24, $t82);
if (($addr = $l12 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t83);
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t84);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t85);
} while (false);
$l22 = ($l20 + 27) & 0xFFFFFFFF;
$l27 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l22;
$l15 = $l27;
$t86 = ($l26 === $l15);
if ($t86) { break 2; }
$l22 = ($l14 + 28) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$t88 = ($t87 !== 9);
if ($t88) { continue 1; }
break;
}
$l17 = ($l14 + 4294967269) & 0xFFFFFFFF;
$l14 = ($l22 + 4294967241) & 0xFFFFFFFF;
$l22 = ($l20 + (__mul32((($l26 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l26 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t89 = !(($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t89) { break 2; }
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : __add64($l26, -1));
$l22 = ($l22 + 4294967268) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t91 = ((($t90 + 4294964991) & 0xFFFFFFFF) < 3);
if ($t91) { continue 1; }
break;
}
if (($addr = $l17 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 96, $t92);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 88, $t93);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 80, $t94);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 72, $t95);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = !(($l15 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t96) { break 2; }
$l17 = ($l14 + 28) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t97);
$t98 = __loadI64((($l14 + 36) & 0xFFFFFFFF));
__storeI64($l14 + 8, $t98);
$t99 = __loadI64((($l14 + 44) & 0xFFFFFFFF));
__storeI64($l14 + 16, $t99);
$t100 = __loadI32((($l14 + 52) & 0xFFFFFFFF));
__storeI32($l14 + 24, $t100);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l14 = $l17;
continue 1;
}
} while (false);
if (($addr = $l12 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l22 + 24, $t101);
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t102);
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t103);
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t104);
} while (false);
do {
$t105 = $l21;
if ($t105) { break 1; }
__storeI64($l12 + 64, 8102948193490990963);
__storeI64($l12 + 56, 7017301407576515955);
F81::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 56) & 0xFFFFFFFF, 4, 0, ($l12 + 168) & 0xFFFFFFFF);
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t106;
if (($addr = $l12 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t107;
} while (false);
F83::run($l0, $l1, $l2, $l5, $l6, $l20, $l10);
$l14 = ($l20 + 20) & 0xFFFFFFFF;
$l15 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t108 = ($l10 === $l15);
if ($t108) { break 2; }
if (($addr = $l14) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l22 = $t109;
$l14 = ($l14 + 28) & 0xFFFFFFFF;
$t110 = $l22;
if ($t110) { continue 1; }
break 8;
}
} while (false);
$t111 = ((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t111) { break 6; }
$l17 = ($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = 0;
$l0 = 0;
$l22 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t112 = ($l9 === $l18);
if ($t112) { break 2; }
$t113 = ($l14 >= 32);
if ($t113) { break 4; }
$t114 = ($l9 === $l19);
if ($t114) { break 3; }
$l21 = (1 << ($l14 & 31)) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t116 = F82::run($t115);
$l23 = $t116 & 1;
$l22 = (($l23) ? 0 : $l21) | $l22;
$l0 = (($l23) ? $l21 : 0) | $l0;
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l17 = ($l17 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l30 = $l22 | $l0;
$l13 = 0;
$l1 = 0;
$l27 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l27;
$l15 = $l13;
$l21 = 0;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __mul32((($l15 & 0xFFFFFFFF)), 28);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l10 === $l15);
if ($t117) { break 2; }
$l17 = ($l20 + $l14) & 0xFFFFFFFF;
$l23 = ($l17 + 12) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t118;
__storeI32($l23, 0);
$l13 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l23 = $l24 & $l22;
$t119 = $l21 & 1;
if ($t119) { break 3; }
do {
$t120 = $l23;
if ($t120) { break 1; }
$l21 = 0;
__storeI32($l17, 0);
__storeI328((($l17 + 25) & 0xFFFFFFFF), 1);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l14 = ($l14 + 28) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l27 = $l15;
$l25 = $l23;
break 3;
} while (false);
$l14 = $l30 & ($l16 ^ 4294967295);
$t121 = ($l14 === 0);
if ($t121) { break 13; }
do {
$t122 = ($l1 === 0);
if ($t122) { break 1; }
F84::run($l7, $l8, $l9, $l20, $l10, $l26, $l14 | $l1);
break 14;
} while (false);
$t123 = ($l10 === 0);
if ($t123) { break 13; }
F84::run($l7, $l8, $l9, $l20, $l10, 0, $l14);
break 13;
} while (false);
__storeI32($l17, 0);
__storeI328((($l17 + 25) & 0xFFFFFFFF), 1);
$l25 = $l23 | $l25;
} while (false);
$l17 = $l25 | $l16;
$l14 = (31 - (__clz32($l17))) & 0xFFFFFFFF;
$t124 = ($l14 >= 32);
if ($t124) { break 2; }
do {
$l23 = (($l14 > 30)) ? 4294967295 : ((((2 << ($l14 & 31)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF);
$t125 = ((($l23 ^ $l17) & $l22) === 0);
if ($t125) { break 1; }
$l21 = 1;
$l15 = $l13;
$t126 = ($l13 !== $l10);
if ($t126) { continue 2; }
} while (false);
break;
}
$l17 = $l16 ^ 4294967295;
do {
do {
$t127 = ($l13 !== $l10);
if ($t127) { break 1; }
$l1 = $l25 | ($l30 & $l17);
break 2;
} while (false);
$l24 = (($l14 > 31)) ? $l14 : 31;
$l17 = (($l0 & $l17) & $l23) | $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l17;
$t128 = ($l24 === $l14);
if ($t128) { break 2; }
$l21 = (2 << ($l14 & 31)) & 0xFFFFFFFF;
$l17 = $l21 | $l1;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t129 = $l21 & $l0;
if ($t129) { continue 1; }
break;
}
} while (false);
F84::run($l7, $l8, $l9, $l20, $l10, $l27, $l1);
$l16 = $l1 | $l16;
continue 2;
} while (false);
break;
}
F45::run(1080052549, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1080052549, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1080052549, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1597093332, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1597093332, 344);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1597093332, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1597093332, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1597093332, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t130 = ($l10 === 0);
if ($t130) { break 2; }
if (($addr = $l14 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 48, $t131);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 40, $t132);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 32, $t133);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 24, $t134);
$t135 = F74::run($l11, 28, 3194186665);
$l22 = $t135;
if (($addr = $l12 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l22 + 24, $t136);
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t137);
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t138);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t139);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l14 = ($l14 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l12 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t141 = ($t140 === 0);
if ($t141) { break 2; }
} while (false);
F85::run($l20);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 192) & 0xFFFFFFFF;
}
}
