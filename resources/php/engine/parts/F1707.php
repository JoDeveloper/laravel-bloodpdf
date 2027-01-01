<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1707 {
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
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l12 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__fill($__bloodpdfEngineM, ($l12 + 528) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l12 + 256) & 0xFFFFFFFF, 0, 48);
$l13 = 0;
$l14 = 0;
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t0;
$t1 = ($l15 === 0);
if ($t1) { break 1; }
F78::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l15, 0, 140886807);
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t2;
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t3;
} while (false);
$l16 = ((($l12 + 32) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l17 = ((($l12 + 256) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
__storeI64($l12 + 824, $l14);
__storeI64($l12 + 816, 0);
__storeI32($l12 + 812, 0);
__storeI32($l12 + 808, $l13);
$l18 = ($l11 + 1) & 0xFFFFFFFF;
$l19 = (int)(($l18 === 0));
$l20 = ((($l12 + 600) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l21 = ($l12 + 184) & 0xFFFFFFFF;
$l22 = ($l12 + 160) & 0xFFFFFFFF;
$l23 = ((($l12 + 528) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l24 = ((($l12 + 704) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t4;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t5;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = ($l14 === $l15);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 600) & 0xFFFFFFFF, ($l26 + (__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t7 = ($l25 !== 0);
if ($t7) { break 1; }
F329::run(($l12 + 600) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 704) & 0xFFFFFFFF, ($l12 + 600) & 0xFFFFFFFF, 104);
$l1 = 2294967296;
do {
if (($addr = $l12 + 692) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
$t9 = ($l13 === 4294967295);
if ($t9) { break 1; }
$t10 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$t11 = __loadI32((((($l4 + ((($l13 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t11;
} while (false);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 788) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t13;
$t14 = !(($l27 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
do {
$l28 = (int)(($l1 !== 2294967296));
$l13 = ($l28) ? $l1 : 0;
$t15 = (($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) > __s32(4294967295));
if ($t15) { break 1; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t17;
F1716::run($l7, $l13, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1298688 : $t16, $l29);
continue 10;
} while (false);
do {
$t18 = ($l13 === 0);
if ($t18) { break 1; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t20;
F1716::run($l10, $l13, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1298688 : $t19, $l29);
continue 10;
} while (false);
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t21 + ((($l27 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t22 = F1668::run($l13, $l1);
$l27 = $t22;
$l1 = 1;
do {
if (($addr = $l12 + 806) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 !== 11);
if ($t24) { break 1; }
if (($addr = $l13 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $l28 | ($l27 | ((int)(($t25 === 0))));
} while (false);
do {
$t26 = __loadI328U((($l13 + 3036) & 0xFFFFFFFF));
$l30 = $t26;
$t27 = (((($l30 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t27) { break 1; }
$l1 = $l1 & ((int)((($l30 & 255) === 4)));
} while (false);
do {
do {
do {
$t28 = $l28;
if ($t28) { break 1; }
$t29 = $l1 & 1;
if ($t29) { break 1; }
$t30 = $l27 & 1;
if ($t30) { break 9; }
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t31;
if (($addr = $l13 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = ($t32 === 0);
if ($t33) { break 3; }
$t34 = (((int)(($l29 === 0))) === 0);
if ($t34) { break 2; }
break 10;
} while (false);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($l27 | ((int)(($t35 === 0)))) & 1;
if ($t36) { break 8; }
$t37 = $l19;
if ($t37) { break 5; }
$t38 = ($l18 > 255);
if ($t38) { break 8; }
__storeI64($l12 + 592, 0);
__storeI64($l12 + 584, 0);
__storeI64($l12 + 576, 0);
F1717::run(($l12 + 528) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 576) & 0xFFFFFFFF, $l10, $l11);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t39;
__storeI64($l23, 0);
if (($addr = $l23 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t40;
__storeI64($l23 + 8, 0);
if (($addr = $l23 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t41;
__storeI64($l23 + 16, 0);
if (($addr = $l12 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 520, $t42);
if (($addr = $l12 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 512, $t43);
if (($addr = $l12 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 504, $t44);
__storeI64($l12 + 528, 0);
__storeI64($l12 + 536, 0);
__storeI64($l12 + 544, 0);
__storeI64($l12 + 480, $l29);
__storeI64($l12 + 488, $l31);
__storeI64($l12 + 496, $l32);
__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, 104);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t45);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t46);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t47);
F1718::run($l16);
if (($addr = $l12 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t48);
if (($addr = $l12 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t49);
if (($addr = $l12 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t50);
if (($addr = $l12 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t51);
if (($addr = $l12 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t52);
if (($addr = $l12 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t53);
F1670::run($l9, ($l12 + 32) & 0xFFFFFFFF);
if (($addr = $l12 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t54;
if (($addr = $l12 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t55;
$l29 = $l32;
if (($addr = $l12 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t56;
$l1 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l29 === 0);
if ($t57) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 304) & 0xFFFFFFFF, $l1, 176);
F1670::run($l9, ($l12 + 304) & 0xFFFFFFFF);
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : __add64($l29, -1));
$l1 = ($l1 + 176) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t58 = __loadI64(0 + 1298456);
$l29 = $t58;
$l33 = $l29 & 4294967295;
__storeI64(0 + 1298456, ((($l33 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l33 + 1) ? $v64 : __add64($l33, 1)))) | ($l29 & -4294967296));
F1709::run($l13, ($l13) ? ((($l31 === 0)) ? $l32 : 0) : $l32, $l31);
__storeI6432(0 + 1298456, $l29);
continue 11;
} while (false);
$t59 = $l19;
if ($t59) { break 5; }
$t60 = ($l18 > 255);
if ($t60) { break 8; }
F1717::run(($l12 + 256) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, $l9, $l10, $l11);
break 9;
} while (false);
do {
$t61 = ($l29 === 0);
if ($t61) { break 1; }
$t62 = $l19;
if ($t62) { break 6; }
$t63 = ($l18 > 255);
if ($t63) { break 1; }
$t64 = F1669::run(($l12 + 600) & 0xFFFFFFFF, $l13, $l3, $l4, $l5, $l6);
$l1 = $t64;
F1707::run($l24, $l20, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l18);
F153::run(0, 0, 0);
$t65 = (($l1 & 1) === 0);
if ($t65) { break 1; }
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t66;
$t67 = ($l29 === 0);
if ($t67) { break 1; }
__storeI64($l6 + 8, (\is_int($v64 = $l29 + -1) ? $v64 : __add64($l29, -1)));
} while (false);
F406::run(($l12 + 808) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
continue 9;
} while (false);
$t68 = __loadI64(0 + 1298456);
$l14 = $t68;
$l29 = $l14 & 4294967295;
__storeI64(0 + 1298456, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1)))) | ($l14 & -4294967296));
F153::run($l26, ($l26) ? ((($l25 === 0)) ? $l15 : 0) : $l15, $l25);
__storeI6432(0 + 1298456, $l14);
if (($addr = $l12 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t69);
if (($addr = $l12 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t70);
if (($addr = $l12 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t71);
$__bloodpdfEngineG0 = ($l12 + 832) & 0xFFFFFFFF;
return;
} while (false);
F48::run(70443403, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70443403, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70443403, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70443403, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t73;
F1667::run($l9, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1298688 : $t72, $l29);
continue 3;
} while (false);
__fill($__bloodpdfEngineM, ($l12 + 256) & 0xFFFFFFFF, 0, 48);
} while (false);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t74;
__storeI64($l17, 0);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t75;
__storeI64($l17 + 8, 0);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t76;
__storeI64($l17 + 16, 0);
if (($addr = $l12 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 248, $t77);
if (($addr = $l12 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 240, $t78);
if (($addr = $l12 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 232, $t79);
__storeI64($l12 + 256, 0);
__storeI64($l12 + 264, 0);
__storeI64($l12 + 272, 0);
__storeI64($l12 + 208, $l29);
__storeI64($l12 + 216, $l31);
__storeI64($l12 + 224, $l32);
__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, 104);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t80);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t81);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t82);
F1718::run($l16);
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t83);
if (($addr = $l12 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t84);
if (($addr = $l12 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t85);
if (($addr = $l12 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t86);
if (($addr = $l12 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t87);
if (($addr = $l12 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t88);
F1670::run($l8, ($l12 + 32) & 0xFFFFFFFF);
continue 1;
}
}
}
