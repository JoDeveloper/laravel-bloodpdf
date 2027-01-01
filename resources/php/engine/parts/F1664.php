<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1664 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l10 = ($__bloodpdfEngineG0 - 752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
$l12 = 0;
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
$t1 = ($l13 === 0);
if ($t1) { break 1; }
F78::run(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l13, 0, 3138759363);
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
} while (false);
__storeI64($l10 + 744, $l12);
__storeI64($l10 + 736, 0);
__storeI32($l10 + 732, 0);
__storeI32($l10 + 728, $l11);
$l14 = ($l9 + 1) & 0xFFFFFFFF;
$l15 = (int)(($l14 === 0));
$l16 = ((($l10 + 520) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l17 = ($l6 & 0xFFFFFFFF);
$l18 = ((($l10 + 624) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t4;
$l20 = (int)(($l14 > 255));
$l12 = $l13;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t5;
$l1 = $l21;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l12 === 0);
if ($t6) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 520) & 0xFFFFFFFF, $l1, 104);
do {
$t7 = ($l19 !== 0);
if ($t7) { break 1; }
F329::run(($l10 + 520) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 624) & 0xFFFFFFFF, ($l10 + 520) & 0xFFFFFFFF, 104);
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
$t10 = !(($l11 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t10) { break 3; }
do {
do {
do {
if (($addr = $l10 + 726) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t11;
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t12 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t13 = F1665::run($l22, $l9);
$t14 = $t13 & 1;
if ($t14) { break 1; }
$t15 = $l2 & 1;
if ($t15) { break 2; }
$t16 = F1666::run(($l10 + 624) & 0xFFFFFFFF, $l9);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 2; }
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t19;
F1667::run($l8, ($l10 + 520) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $t18, $l23);
break 2;
} while (false);
do {
$t20 = F1193::run(($l10 + 624) & 0xFFFFFFFF, $l9);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
F406::run(($l10 + 728) & 0xFFFFFFFF, ($l10 + 520) & 0xFFFFFFFF);
break 2;
} while (false);
$l24 = 2294967296;
do {
if (($addr = $l10 + 716) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t22;
$l26 = (int)(($l25 === 4294967295));
$t23 = $l26;
if ($t23) { break 1; }
$t24 = !(($l25 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
$t25 = __loadI32((((($l5 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l24 = $t25;
} while (false);
do {
$t26 = F1668::run($l9, $l24);
$t27 = $t26 & 1;
if ($t27) { break 1; }
$t28 = $l15;
if ($t28) { break 6; }
$t29 = $l20;
if ($t29) { break 1; }
__storeI64($l10 + 496, 0);
__storeI64($l10 + 504, 0);
__storeI64($l10 + 512, 0);
if (($addr = $l10 + 727) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t30;
__storeI328($l10 + 727, $l27 | 128);
do {
if (($addr = $l9 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = ($t31 !== 3);
if ($t32) { break 1; }
$t33 = (((($l22 + 4294967289) & 0xFFFFFFFF) & 255) < 4);
if ($t33) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 80) & 0xFFFFFFFF, ($l10 + 624) & 0xFFFFFFFF, 104);
F329::run(($l10 + 80) & 0xFFFFFFFF);
F406::run(($l10 + 496) & 0xFFFFFFFF, ($l10 + 80) & 0xFFFFFFFF);
} while (false);
$t34 = F1669::run(($l10 + 624) & 0xFFFFFFFF, $l9, $l4, $l5, $l6, $l7);
$l28 = $t34;
do {
do {
$t35 = ($l26 === 0);
if ($t35) { break 1; }
$l22 = 0;
break 2;
} while (false);
$t36 = ($l25 >= $l17);
if ($t36) { break 8; }
$t37 = __loadI64((((($l5 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$l22 = (int)(($t37 !== 0));
} while (false);
if (($addr = $l10 + 724) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l24 = $t38;
do {
do {
$t39 = $l22;
if ($t39) { break 1; }
$t40 = (($l24 & 65535) === 0);
if ($t40) { break 2; }
} while (false);
__storeI64($l10 + 56, 0);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 72, 0);
if (($addr = $l10 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F145::run(($l10 + 392) & 0xFFFFFFFF, 3, ($l10 + 624) & 0xFFFFFFFF, $l11, $t41, $t42, $l24, ($l10 + 56) & 0xFFFFFFFF);
__storeI328($l10 + 495, ($l27 & 2) | 160);
do {
$t43 = ($l22 === 0);
if ($t43) { break 1; }
__storeI32($l10 + 484, $l25);
if (($addr = $l10 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 472, $t44);
} while (false);
__storeI3216($l10 + 724, 0);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t46;
F1667::run($l8, ($l10 + 392) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $t45, $l23);
} while (false);
do {
if (($addr = $l10 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 === 0);
if ($t48) { break 1; }
F1664::run($l18, $l16, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l14);
F153::run(0, 0, 0);
} while (false);
do {
$t49 = (($l28 & 1) === 0);
if ($t49) { break 1; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t50;
$t51 = ($l23 === 0);
if ($t51) { break 1; }
__storeI64($l7 + 8, (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1)));
} while (false);
do {
do {
if (($addr = $l10 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 === 0);
if ($t53) { break 1; }
if (($addr = $l10 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F145::run(($l10 + 288) & 0xFFFFFFFF, 3, ($l10 + 624) & 0xFFFFFFFF, $l11, $t54, 0, 0, ($l10 + 496) & 0xFFFFFFFF);
__storeI328($l10 + 391, 160);
F406::run($l18, ($l10 + 288) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l10 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t55, 0, $t56);
} while (false);
if (($addr = $l9 + 2760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t58 = (((int)(($t57 > (0.0)))) === 0);
if ($t58) { break 1; }
__storeI64($l10 + 32, 0);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 48, 0);
if (($addr = $l10 + 726) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t59;
if (($addr = $l10 + 708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F145::run(($l10 + 184) & 0xFFFFFFFF, $l11, ($l10 + 624) & 0xFFFFFFFF, $t60, $t61, 0, 0, ($l10 + 32) & 0xFFFFFFFF);
do {
$t62 = ($l11 !== 6);
if ($t62) { break 1; }
if (($addr = $l10 + 716) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t63;
$t64 = ($l11 === 4294967295);
if ($t64) { break 1; }
$t65 = ($l11 >= $l17);
if ($t65) { break 9; }
$l11 = ($l5 + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t66 = __loadI328U((($l11 + 152) & 0xFFFFFFFF));
$t67 = ($t66 === 0);
if ($t67) { break 1; }
$t68 = __loadI64((($l11 + 184) & 0xFFFFFFFF));
__storeI64($l10 + 208, $t68);
$t69 = __loadI64((($l11 + 176) & 0xFFFFFFFF));
__storeI64($l10 + 200, $t69);
$t70 = __loadI64((($l11 + 168) & 0xFFFFFFFF));
__storeI64($l10 + 192, $t70);
$t71 = __loadI64((($l11 + 160) & 0xFFFFFFFF));
__storeI64($l10 + 184, $t71);
} while (false);
if (($addr = $l10 + 727) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l10 + 287, ($t72 & 4) | 32);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t74;
F1667::run($l8, ($l10 + 184) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $t73, $l23);
} while (false);
F406::run(($l10 + 728) & 0xFFFFFFFF, ($l10 + 624) & 0xFFFFFFFF);
} while (false);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t75 = __loadI64(0 + 1298456);
$l12 = $t75;
$l23 = $l12 & 4294967295;
__storeI64(0 + 1298456, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1)))) | ($l12 & -4294967296));
F153::run($l21, ($l21) ? ((($l19 === 0)) ? $l13 : 0) : $l13, $l19);
__storeI6432(0 + 1298456, $l12);
if (($addr = $l10 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t76);
if (($addr = $l10 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t77);
if (($addr = $l10 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t78);
$__bloodpdfEngineG0 = ($l10 + 752) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1569379681, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1569379681, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1569379681, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1569379681, 247);
throw new \RuntimeException('wasm trap: unreachable');
}
}
