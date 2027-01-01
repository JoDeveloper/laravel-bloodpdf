<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F395 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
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
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l19 = ($__bloodpdfEngineG0 - 12624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
__fill($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, 0, 1736);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1;
$l21 = (($l20 === 0)) ? 1298688 : $t0;
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t2;
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t3;
$l24 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l23 !== $l24);
if ($t4) { break 1; }
$l24 = $l23;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 184) & 0xFFFFFFFF, $l22, 104);
F329::run(($l19 + 184) & 0xFFFFFFFF);
F75::run(($l19 + 64) & 0xFFFFFFFF, 0, 0, 0, 104, 3306154057);
if (($addr = $l19 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t5;
if (($addr = $l19 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t6;
__copy($__bloodpdfEngineM, $l26, ($l19 + 184) & 0xFFFFFFFF, 104);
$t7 = F396::run($l26, 1, $l4, $l21, $l20, 0);
$l27 = $t7;
F153::run($l26, 1, $l25);
$l22 = ($l22 + 136) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$t8 = (($l27 & 1) === 0);
if ($t8) { continue 1; }
break;
}
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l1, 104);
$l26 = 1;
do {
$t9 = F397::run(($l9 + 168) & 0xFFFFFFFF);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = F397::run(($l9 + 192) & 0xFFFFFFFF);
$l26 = ((int)((($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) | $t11;
} while (false);
$l22 = 0;
__fill($__bloodpdfEngineM, ($l19 + 9360) & 0xFFFFFFFF, 0, 3264);
do {
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 164) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t13;
$t14 = !(($l27 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
if (($addr = $l4 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = __loadI328U((((($t15 + ((($l27 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l22 = $t16;
} while (false);
if (($addr = $l19 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F398::run(($l19 + 4424) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l22, $t17);
__copy($__bloodpdfEngineM, ($l19 + 9360) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, 3264);
$l6 = ($l19 + 10024) & 0xFFFFFFFF;
do {
if (($addr = $l19 + 10024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
F399::run($l6);
} while (false);
__copy($__bloodpdfEngineM, $l6, $l15, 640);
if (($addr = $l19 + 12432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F326::run($t20, $t21, $t22);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 12448, $t23);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 12440, $t24);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 12432, $t25);
do {
do {
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t26;
$t27 = ($l25 === 0);
if ($t27) { break 1; }
F78::run(($l19 + 40) & 0xFFFFFFFF, 0, 0, 0, 232, $l25, 0, 2089719357);
__storeI64($l19 + 9344, 0);
__storeI32($l19 + 9340, 0);
if (($addr = $l19 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 9352, $t28);
if (($addr = $l19 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l19 + 9336, $t29);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t30;
$l24 = $l25;
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t31;
$l22 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l24 === 0);
if ($t32) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 9112) & 0xFFFFFFFF, $l22, 224);
do {
$t33 = ($l23 !== 0);
if ($t33) { break 1; }
F400::run(($l19 + 9112) & 0xFFFFFFFF);
} while (false);
$t34 = F280::run(($l19 + 9336) & 0xFFFFFFFF, 232, 2089719357);
$l17 = $t34;
__storeI328($l17, 1);
__copy($__bloodpdfEngineM, ($l17 + 8) & 0xFFFFFFFF, ($l19 + 9112) & 0xFFFFFFFF, 224);
if (($addr = $l19 + 9344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 9344, (\is_int($v64 = $t35 + 1) ? $v64 : __add64($t35, 1)));
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l22 = ($l22 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t36 = __loadI64(0 + 1298456);
$l24 = $t36;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298456, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1)))) | ($l24 & -4294967296));
F325::run($l4, ($l4) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298456, $l24);
if (($addr = $l19 + 12384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F401::run($t37, $t38, $t39);
if (($addr = $l19 + 9352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 12400, $t40);
if (($addr = $l19 + 9344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 12392, $t41);
if (($addr = $l19 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 12384, $t42);
break 2;
} while (false);
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F325::run($t43, $t44, $t45);
} while (false);
F402::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF);
__storeI328($l19 + 12619, 1);
if (($addr = $l9 + 277) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l19 + 12620, $t46);
$l22 = 1;
do {
$t47 = $l26 & 1;
if ($t47) { break 1; }
if (($addr = $l19 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t49;
$t50 = F396::run($l2, $l3, ($l19 + 10664) & 0xFFFFFFFF, (($l24 === 0)) ? 1298688 : $t48, $l24, 0);
$l22 = $t50;
} while (false);
$l15 = ($l19 + 12432) & 0xFFFFFFFF;
__storeI328($l19 + 12621, $l22 & 1);
if (($addr = $l19 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = (\is_int($v64 = $t51 + 1) ? $v64 : __add64($t51, 1));
if (($addr = $l19 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t52 + 84) & 0xFFFFFFFF;
$l16 = ($l19 + 112) & 0xFFFFFFFF;
if (($addr = $l19 + 10928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t53;
if (($addr = $l19 + 10920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t54;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$t55 = ($l24 === 0);
if ($t55) { break 2; }
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t56;
$t57 = ($l17 >= $l26);
if ($t57) { break 3; }
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t58 = __loadI328U((((($l4 + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t59 = ($t58 !== 2);
if ($t59) { continue 1; }
break;
}
__storeI32($l19 + 12592, 1);
} while (false);
if (($addr = $l19 + 11640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t61;
$t62 = !(($l22 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN));
if ($t62) { break 2; }
if (($addr = $l19 + 11632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t63 + ((($l22 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t64;
if (($addr = $l22 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t65;
if (($addr = $l22 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t66;
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t67;
$t68 = F403::run(($l19 + 9360) & 0xFFFFFFFF);
$l32 = $t68;
$l5 = ($l19 + 10664) & 0xFFFFFFFF;
F404::run(($l19 + 80) & 0xFFFFFFFF, $l5, 0);
$l33 = (($l31 < ($l32 * (0.5)))) ? $l31 : (0.0);
do {
$l1 = ($l19 + 11504) & 0xFFFFFFFF;
if (($addr = $l19 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t70;
$t71 = F405::run(($l19 + 80) & 0xFFFFFFFF, $l5, $l1, (($l24 === 0)) ? 1298688 : $t69, $l24);
$t72 = $t71 & 1;
if ($t72) { break 1; }
if (($addr = $l19 + 180) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t74 = $t73 & 65535;
if ($t74) { break 1; }
if (($addr = $l19 + 10928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 164) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t76;
$t77 = !(($l22 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN));
if ($t77) { break 4; }
if (($addr = $l19 + 10920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t79 = __loadI328U((((($t78 + ((($l22 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t80 = ($t79 !== 1);
if ($t80) { break 5; }
} while (false);
__storeI64($l19 + 9104, 0);
__storeI64($l19 + 9096, 0);
__storeI64($l19 + 9088, 0);
__storeI64($l19 + 9064, 0);
__storeI64($l19 + 9072, 0);
__storeI64($l19 + 9080, 0);
if (($addr = $l19 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t81;
if (($addr = $l19 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t82;
$l24 = $l25;
if (($addr = $l19 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t83;
$l22 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = ($l24 === 0);
if ($t84) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 8816) & 0xFFFFFFFF, $l22, 104);
do {
$t85 = ($l23 !== 0);
if ($t85) { break 1; }
F329::run(($l19 + 8816) & 0xFFFFFFFF);
} while (false);
if (($addr = $l19 + 8919) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
F406::run(($t86 & 16) ? (($l19 + 9088) & 0xFFFFFFFF) : (($l19 + 9064) & 0xFFFFFFFF), ($l19 + 8816) & 0xFFFFFFFF);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t87 = __loadI64(0 + 1298456);
$l24 = $t87;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298456, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1)))) | ($l24 & -4294967296));
F153::run($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298456, $l24);
if (($addr = $l19 + 9064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t88);
if (($addr = $l19 + 9072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t89);
if (($addr = $l19 + 9080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t90);
F153::run(0, 0, 0);
if (($addr = $l19 + 12504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l19 + 12504, $l33 + $t91);
__copy($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, 0, 104);
F407::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, $l28, $l2, $l3, $l11, $l12, $l13);
if (($addr = $l19 + 9104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t92;
if (($addr = $l19 + 9096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t93;
$l24 = $l25;
if (($addr = $l19 + 9088) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t94;
$l22 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t95 = ($l24 === 0);
if ($t95) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 8960) & 0xFFFFFFFF, $l22, 104);
F407::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8960) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t96 = __loadI64(0 + 1298456);
$l24 = $t96;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298456, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1)))) | ($l24 & -4294967296));
F153::run($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298456, $l24);
break 5;
} while (false);
F48::run(1044859678, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = ((int)(($l30 == (0.0)))) & ((int)(($l29 == (0.0))));
$t97 = F408::run(($l19 + 9360) & 0xFFFFFFFF);
F409::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 0, $l33 + $t97);
if (($addr = $l19 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t99;
F410::run(($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, $l1, (($l24 === 0)) ? 1298688 : $t98, $l24);
if (($addr = $l19 + 4432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t100;
if (($addr = $l19 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t101;
if (($addr = $l19 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t102;
if (($addr = $l19 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t103;
F153::run(0, 0, 0);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
F411::run(($l19 + 8816) & 0xFFFFFFFF, (($l25 === 0)) ? 1298688 : $l37, $l25, ($l19 + 9360) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l19 + 8960) & 0xFFFFFFFF, 0, 48);
if (($addr = $l19 + 8936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t104;
if (($addr = $l19 + 8944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t105;
$l40 = (($l39 === 0)) ? 1298688 : $l38;
if (($addr = $l19 + 8912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 8920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t107;
$l42 = (($l41 === 0)) ? 1298688 : $t106;
if (($addr = $l19 + 8888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t108;
if (($addr = $l19 + 8896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t109;
$l44 = (($l43 === 0)) ? 1298688 : $l21;
if (($addr = $l19 + 8864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 8872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t111;
$l46 = (($l45 === 0)) ? 1298688 : $t110;
if (($addr = $l19 + 8840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 8848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t113;
$l48 = (($l47 === 0)) ? 1298688 : $t112;
if (($addr = $l19 + 8816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 8824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t115;
$l50 = (($l49 === 0)) ? 1298688 : $t114;
$l30 = $l29 + ($l30 + $l33);
$l23 = 0;
$l51 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l43;
$l7 = $l51 ^ 1;
$l22 = ($l23 & 0xFFFFFFFF);
$l17 = ($l37 + ((($l22 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = $l23;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t116 = ($l25 === $l24);
if ($t116) { break 3; }
__copy($__bloodpdfEngineM, ($l19 + 8712) & 0xFFFFFFFF, $l17, 104);
do {
$t117 = ($l36 !== 0);
if ($t117) { break 1; }
F329::run(($l19 + 8712) & 0xFFFFFFFF);
} while (false);
if (($addr = $l19 + 10928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 8796) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t119;
$t120 = !(($l26 ^ \PHP_INT_MIN) < ($t118 ^ \PHP_INT_MIN));
if ($t120) { break 4; }
$t121 = ($l20 === $l24);
if ($t121) { break 5; }
$l23 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$t122 = __loadI328U((($l21 + $l22) & 0xFFFFFFFF));
$l4 = $t122;
if (($addr = $l19 + 8815) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t123;
if (($addr = $l19 + 10920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = ($t124 + ((($l26 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l26 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t125 = \ord($__bloodpdfEngineM[$addr]);
$t126 = (($t125 & 6) === 2);
if ($t126) { break 8; }
if (($addr = $l26 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t127;
if (($addr = $l19 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t128;
if (($addr = $l26 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t129;
$t130 = (($l26 & 255) === 0);
if ($t130) { break 2; }
if (($addr = $l19 + 8736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t131;
do {
do {
if (($addr = $l19 + 12568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t133 = (($l7 & ((int)(($t132 === 0)))) !== 1);
if ($t133) { break 1; }
if (($addr = $l19 + 12614) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$t135 = $t134 & 1;
if ($t135) { break 2; }
} while (false);
F412::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8712) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l35, 0, ($l19 + 8960) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l24 = $l23;
continue 2;
} while (false);
break;
}
$l29 = $l31 - $l35;
do {
do {
$t136 = ($l34 === 0);
if ($t136) { break 1; }
$t137 = F413::run($l33, $l29);
$l29 = $t137;
break 2;
} while (false);
$l29 = $l30 + $l29;
} while (false);
do {
$t138 = F414::run(($l19 + 9360) & 0xFFFFFFFF);
$t139 = (((int)(($l29 <= $t138))) === 0);
if ($t139) { break 1; }
if (($addr = $l19 + 12504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l19 + 12504, $l29 + $t140);
} while (false);
F412::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8712) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l31, 0, ($l19 + 8960) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l51 = 1;
continue 8;
} while (false);
$t141 = F415::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8960) & 0xFFFFFFFF, $l16, $l31, $l4);
$t142 = $t141 & 1;
if ($t142) { break 4; }
$l32 = $l31 - $l35;
if (($addr = $l19 + 12614) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t143 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t143;
do {
do {
do {
if (($addr = $l19 + 12568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t145 = (($l7 & ((int)(($t144 === 0)))) !== 1);
if ($t145) { break 1; }
$t146 = $l17 & 1;
if ($t146) { break 2; }
} while (false);
$t147 = $l17 & 1;
if ($t147) { break 7; }
$t148 = F416::run($l4);
$t149 = $t148 & 1;
if ($t149) { break 7; }
$t150 = F414::run(($l19 + 9360) & 0xFFFFFFFF);
$t151 = (((int)(($l32 > ($t150 + (0.02))))) === 0);
if ($t151) { break 2; }
F417::run(($l19 + 9360) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t152 = ($l34 === 0);
if ($t152) { break 1; }
$t153 = F413::run($l33, $l32);
$l32 = $t153;
break 2;
} while (false);
$l32 = $l30 + $l32;
} while (false);
$t154 = F414::run(($l19 + 9360) & 0xFFFFFFFF);
$t155 = (((int)(($l32 <= $t154))) === 0);
if ($t155) { break 5; }
if (($addr = $l19 + 12504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l19 + 12504, $l32 + $t156);
break 5;
} while (false);
do {
$t157 = (((int)(($l32 > (0.0)))) === 0);
if ($t157) { break 1; }
if (($addr = $l19 + 12504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l19 + 12504, $l32 + $t158);
break 6;
} while (false);
$t159 = (((int)(($l32 < (0.0)))) === 0);
if ($t159) { break 5; }
if (($addr = $l19 + 12504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t160;
$l32 = $l32 + $l35;
do {
$t161 = ($l35 < (0.0));
if ($t161) { break 1; }
do {
$t162 = (((int)(($l32 >= (0.0)))) === 0);
if ($t162) { break 1; }
$t163 = ($l32 != (0.0));
if ($t163) { break 2; }
} while (false);
$l32 = 0.0;
} while (false);
__storeF64($l19 + 12504, $l32);
break 5;
} while (false);
F418::run(($l19 + 8816) & 0xFFFFFFFF);
$t164 = __loadI64(0 + 1298456);
$l24 = $t164;
$l23 = $l24 & 4294967295;
__storeI64(0 + 1298456, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1)))) | ($l24 & -4294967296));
F153::run($l37, ($l37) ? ((($l36 === 0)) ? $l25 : 0) : $l25, $l36);
__storeI6432(0 + 1298456, $l24);
break 7;
} while (false);
F48::run(1044859678, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = 1;
} while (false);
if (($addr = $l19 + 8736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $l31 + $t165;
} while (false);
do {
do {
if (($addr = $l19 + 12614) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t166 = \ord($__bloodpdfEngineM[$addr]);
$t167 = $t166;
if ($t167) { break 1; }
$t168 = !(($l24 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t168) { break 2; }
$t169 = __loadI328U((($l38 + $l22) & 0xFFFFFFFF));
$t170 = ($t169 !== 1);
if ($t170) { break 1; }
$t171 = F416::run($l4);
$t172 = $t171 & 1;
if ($t172) { break 1; }
$t173 = F419::run($l24, $l25, $l50, $l49, $l48, $l47, $l46, $l45, $l44, $l43, $l42, $l41, $l40, $l39);
$l31 = $t173;
$t174 = (((int)(($l31 > (0.0)))) === 0);
if ($t174) { break 1; }
$t175 = F414::run(($l19 + 9360) & 0xFFFFFFFF);
$t176 = (((int)(($l31 > ($t175 + (0.02))))) === 0);
if ($t176) { break 1; }
$t177 = F403::run(($l19 + 9360) & 0xFFFFFFFF);
$t178 = (((int)(($l31 <= ($t177 + (0.02))))) === 0);
if ($t178) { break 1; }
F417::run(($l19 + 9360) & 0xFFFFFFFF);
} while (false);
F407::run(($l19 + 9360) & 0xFFFFFFFF, ($l19 + 8712) & 0xFFFFFFFF, ($l27 & 16) ? (0.0) : $l28, $l2, $l3, $l11, $l12, $l13);
$t179 = __loadI6432U($l19 + 12568);
F420::run(($l19 + 9360) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $t179);
continue 2;
} while (false);
break;
}
F48::run(1044859678, 560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = ($l19 + 11976) & 0xFFFFFFFF;
F421::run(($l19 + 9360) & 0xFFFFFFFF);
$l22 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l19 + 12416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t181 = ($t180 === 0);
if ($t181) { break 2; }
$t182 = ($l22 > 999);
if ($t182) { break 2; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
F417::run(($l19 + 9360) & 0xFFFFFFFF);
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
if (($addr = $l19 + 12008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t183;
$l23 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$t184 = (($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t184) { break 1; }
$l7 = ($l19 + 12000) & 0xFFFFFFFF;
do {
$t185 = (($l24 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t185) { break 1; }
if (($addr = $l19 + 12619) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t186 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l19 + 12552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t188 = (((($t186 ^ 1) | ((int)(!(($l23 ^ \PHP_INT_MIN) < ($t187 ^ \PHP_INT_MIN))))) & 1) === 0);
if ($t188) { break 1; }
if (($addr = $l19 + 12000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t189 + (__mul32((($l23 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$t190 = __loadI64((($l22 + 600) & 0xFFFFFFFF));
$t191 = ($t190 !== 0);
if ($t191) { break 1; }
$t192 = !(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t192) { break 3; }
$t193 = __loadI64((($l22 + 744) & 0xFFFFFFFF));
$t194 = ($t193 !== 0);
if ($t194) { break 1; }
$t195 = __loadI328U((($l22 + 916) & 0xFFFFFFFF));
$t196 = $t195;
if ($t196) { break 1; }
F422::run(($l19 + 4424) & 0xFFFFFFFF, $l7);
do {
do {
if (($addr = $l19 + 4424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t197 = \ord($__bloodpdfEngineM[$addr]);
$t198 = $t197;
if ($t198) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 7792) & 0xFFFFFFFF, ($l19 + 4432) & 0xFFFFFFFF, 920);
break 2;
} while (false);
F423::run(($l19 + 7792) & 0xFFFFFFFF, $l8, $l9);
} while (false);
F424::run(($l19 + 7792) & 0xFFFFFFFF);
if (($addr = $l19 + 12008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t199;
} while (false);
__storeI32($l19 + 12592, 0);
F420::run(($l19 + 9360) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $l24);
$l22 = ($l19 + 11680) & 0xFFFFFFFF;
F359::run($l22);
__fill($__bloodpdfEngineM, $l22, 0, 168);
if (($addr = $l19 + 12024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F425::run($t200, $t201, $t202);
__storeI64($l19 + 12040, 0);
__storeI64($l19 + 12032, 0);
__storeI64($l19 + 12024, 0);
$l22 = ($l19 + 12048) & 0xFFFFFFFF;
do {
if (($addr = $l19 + 12064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t204 = ($t203 < 1);
if ($t204) { break 1; }
F64::run($l22);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
if (($addr = $l19 + 12072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F426::run($t205, $t206, $t207);
__storeI64($l19 + 12088, 0);
__storeI64($l19 + 12080, 0);
__storeI64($l19 + 12072, 0);
if (($addr = $l19 + 12216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F427::run($t208, $t209, $t210);
__storeI64($l19 + 12232, 0);
__storeI64($l19 + 12224, 0);
__storeI64($l19 + 12216, 0);
do {
if (($addr = $l19 + 10024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t211 = \ord($__bloodpdfEngineM[$addr]);
$t212 = ($t211 !== 1);
if ($t212) { break 1; }
F399::run($l6);
} while (false);
__fill($__bloodpdfEngineM, $l6, 0, 640);
if (($addr = $l19 + 12240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F428::run($t213, $t214, $t215);
__storeI64($l19 + 12256, 0);
__storeI64($l19 + 12248, 0);
__storeI64($l19 + 12240, 0);
if (($addr = $l19 + 12264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F429::run($t216, $t217, $t218);
__storeI64($l19 + 12280, 0);
__storeI64($l19 + 12272, 0);
__storeI64($l19 + 12264, 0);
if (($addr = $l19 + 12288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F430::run($t219, $t220, $t221);
__storeI64($l19 + 12304, 0);
__storeI64($l19 + 12296, 0);
__storeI64($l19 + 12288, 0);
if (($addr = $l19 + 12312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F431::run($t222, $t223, $t224);
__storeI64($l19 + 12328, 0);
__storeI64($l19 + 12320, 0);
__storeI64($l19 + 12312, 0);
$l22 = ($l19 + 12336) & 0xFFFFFFFF;
do {
if (($addr = $l19 + 12352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t226 = ($t225 === 0);
if ($t226) { break 1; }
$t227 = __loadI6432U($l19 + 12336);
F85::run($t227);
} while (false);
$l2 = ($l19 + 12408) & 0xFFFFFFFF;
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
if (($addr = $l19 + 12360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F432::run($t228, $t229, $t230);
__storeI64($l19 + 12376, 0);
__storeI64($l19 + 12368, 0);
__storeI64($l19 + 12360, 0);
if (($addr = $l19 + 12384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F401::run($t231, $t232, $t233);
__storeI64($l19 + 12400, 0);
__storeI64($l19 + 12392, 0);
__storeI64($l19 + 12384, 0);
do {
if (($addr = $l19 + 12424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t235 = ($t234 === 0);
if ($t235) { break 1; }
$t236 = __loadI6432U($l19 + 12408);
F85::run($t236);
} while (false);
$l24 = 0;
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l22 = ($l19 + 12480) & 0xFFFFFFFF;
do {
if (($addr = $l19 + 12496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t238 = ($t237 === 0);
if ($t238) { break 1; }
$t239 = __loadI6432U($l19 + 12480);
F85::run($t239);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l22 = 0;
$l3 = 0;
do {
if (($addr = $l19 + 12008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t240;
$t241 = ($l23 === 0);
if ($t241) { break 1; }
F78::run(($l19 + 16) & 0xFFFFFFFF, 0, 0, 0, 24, $l23, 0, 2089719357);
if (($addr = $l19 + 12008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t242;
if (($addr = $l19 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t243;
if (($addr = $l19 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t244;
} while (false);
__storeI64($l19 + 7784, $l3);
__storeI64($l19 + 7776, 0);
__storeI32($l19 + 7772, 0);
__storeI32($l19 + 7768, $l22);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t245 = ($l24 === 0);
if ($t245) { break 2; }
$t246 = F74::run(($l19 + 7768) & 0xFFFFFFFF, 24, 2089719357);
$l22 = $t246;
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
continue 1;
}
} while (false);
$l4 = ($l19 + 7696) & 0xFFFFFFFF;
$l26 = ($l19 + 11848) & 0xFFFFFFFF;
$l6 = ($l19 + 12096) & 0xFFFFFFFF;
$l21 = ($l19 + 12144) & 0xFFFFFFFF;
$l24 = 0;
$l22 = 0;
if (($addr = $l19 + 7768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t247;
if (($addr = $l19 + 7776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t248;
if (($addr = $l19 + 12152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t249;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t250 = ($l3 === $l24);
if ($t250) { break 2; }
if (($addr = $l19 + 12152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t252 = !(($l24 ^ \PHP_INT_MIN) < ($t251 ^ \PHP_INT_MIN));
if ($t252) { break 5; }
do {
if (($addr = $l19 + 12144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t253 + $l22) & 0xFFFFFFFF;
$t254 = __loadI32((($l2 + 60) & 0xFFFFFFFF));
$l17 = $t254;
$t255 = !(($l17 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t255) { break 1; }
if (($addr = $l19 + 12096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t257;
F433::run(($l19 + 7688) & 0xFFFFFFFF, $l2, $l26, (($l25 === 0)) ? 1298688 : $t256, $l25);
if (($addr = $l19 + 7688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t258 = \ord($__bloodpdfEngineM[$addr]);
$t259 = ($t258 === 0);
if ($t259) { break 1; }
$t260 = F74::run(($l16 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 72, 2263002861);
__copy($__bloodpdfEngineM, $t260, $l4, 72);
} while (false);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l19 + 12144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 12160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F348::run($t261, $t262, $t263);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
__fill($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, 0, 128);
do {
if (($addr = $l19 + 12104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t265 = ($t264 === 0);
if ($t265) { break 1; }
F434::run(($l19 + 4400) & 0xFFFFFFFF, $l26);
if (($addr = $l19 + 4416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t266;
if (($addr = $l19 + 4408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t267;
$l24 = $l25;
if (($addr = $l19 + 4400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t268;
$l22 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t269 = ($l24 === 0);
if ($t269) { break 6; }
do {
if (($addr = $l19 + 12104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t271 = __loadI32((($l22 + 24) & 0xFFFFFFFF));
$l2 = $t271;
$t272 = !(($l2 ^ \PHP_INT_MIN) < ($t270 ^ \PHP_INT_MIN));
if ($t272) { break 1; }
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t273;
__storeI64($l19 + 4392, $l3);
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4384, $t274);
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4376, $t275);
do {
do {
$t276 = ($l3 > 0);
if ($t276) { break 1; }
$t277 = ($l3 !== -5764607523034234880);
if ($t277) { break 2; }
} while (false);
F73::run(($l19 + 4376) & 0xFFFFFFFF);
} while (false);
if (($addr = $l19 + 12096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t279 = __loadI32((((($t278 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = ($t279 + 1) & 0xFFFFFFFF;
$t280 = ($l2 === 0);
if ($t280) { break 8; }
if (($addr = $l19 + 4376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4380) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run(($l19 + 4424) & 0xFFFFFFFF, $t281, $t282, $t283, $t284, $l2);
} while (false);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l22 = ($l22 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l19 + 12112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t286 = ($t285 === 0);
if ($t286) { break 7; }
break 6;
} while (false);
F45::run(1044859678, 661);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 693);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 753);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F435::run($l17, $l25, $l23);
if (($addr = $l19 + 12112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t288 = (((int)(($t287 === 0))) === 0);
if ($t288) { break 2; }
break 3;
} while (false);
F45::run(1044859678, 807);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t289 = __loadI6432U($l19 + 12096);
F85::run($t289);
} while (false);
$l41 = 0;
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t290;
__storeI64($l7, 0);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t291;
__storeI64($l7 + 8, 0);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t292;
__storeI64($l7 + 16, 0);
if (($addr = $l19 + 7768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4192, $t293);
if (($addr = $l19 + 7776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4200, $t294);
if (($addr = $l19 + 7784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4208, $t295);
__storeI64($l19 + 4168, $l24);
__storeI64($l19 + 4176, $l3);
__storeI64($l19 + 4184, $l23);
if (($addr = $l19 + 12136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4232, $t296);
if (($addr = $l19 + 12128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4224, $t297);
if (($addr = $l19 + 12120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4216, $t298);
__storeI64($l19 + 12136, 0);
__storeI64($l19 + 12128, 0);
__storeI64($l19 + 12120, 0);
if (($addr = $l19 + 12608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19 + 4368, $t299);
if (($addr = $l19 + 12584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t300;
$l37 = ((($l19 + 2640) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l37, $l5, 312);
$l17 = 0;
__fill($__bloodpdfEngineM, $l5, 0, 312);
$l51 = ($l19 + 3864) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l51, $l1, 176);
__fill($__bloodpdfEngineM, $l1, 0, 176);
$l16 = ($l19 + 3616) & 0xFFFFFFFF;
$l22 = ($l19 + 11256) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l16, $l22, 248);
__fill($__bloodpdfEngineM, $l22, 0, 248);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t301;
__storeI64($l27, 0);
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t302;
__storeI64($l27 + 8, 0);
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t303;
__storeI64($l27 + 16, 0);
__storeI64($l19 + 4256, $l25);
__storeI64($l19 + 4248, $l23);
__storeI64($l19 + 4240, $l3);
if (($addr = $l19 + 12192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t304;
__storeI64($l19 + 12192, 0);
__storeI64($l19 + 4264, $l3);
if (($addr = $l19 + 12200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t305;
__storeI64($l19 + 12200, 0);
__storeI64($l19 + 4272, $l3);
if (($addr = $l19 + 12208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t306;
__storeI64($l19 + 12208, 0);
__storeI64($l19 + 4280, $l3);
__copy($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, ($l19 + 9360) & 0xFFFFFFFF, 664);
__fill($__bloodpdfEngineM, ($l19 + 9360) & 0xFFFFFFFF, 0, 664);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t307;
__storeI64($l15, 0);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t308;
__storeI64($l15 + 8, 0);
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t309;
__storeI64($l15 + 16, 0);
if (($addr = $l19 + 12184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4304, $t310);
if (($addr = $l19 + 12176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4296, $t311);
if (($addr = $l19 + 12168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4288, $t312);
__storeI64($l19 + 12168, 0);
__storeI64($l19 + 12176, 0);
__storeI64($l19 + 12184, 0);
__storeI64($l19 + 4312, $l3);
__storeI64($l19 + 4320, $l23);
__storeI64($l19 + 4328, $l25);
$l52 = ($l19 + 4040) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l52, ($l19 + 4424) & 0xFFFFFFFF, 128);
__storeI64($l19 + 4360, $l24);
if (($addr = $l19 + 12472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4352, $t313);
if (($addr = $l19 + 12464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4344, $t314);
if (($addr = $l19 + 12456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4336, $t315);
__storeI64($l19 + 12456, 0);
__storeI64($l19 + 12464, 0);
__storeI64($l19 + 12472, 0);
F436::run(($l19 + 9360) & 0xFFFFFFFF);
$l4 = ($l19 + 4240) & 0xFFFFFFFF;
do {
if (($addr = $l19 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t317 = ($t316 !== 0);
if ($t317) { break 1; }
F437::run(($l19 + 9360) & 0xFFFFFFFF);
F438::run($l37);
__copy($__bloodpdfEngineM, $l37, ($l19 + 9360) & 0xFFFFFFFF, 312);
F439::run(($l19 + 9360) & 0xFFFFFFFF);
F440::run($l51);
__copy($__bloodpdfEngineM, $l51, ($l19 + 9360) & 0xFFFFFFFF, 176);
F441::run(($l19 + 9360) & 0xFFFFFFFF);
F442::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l19 + 9360) & 0xFFFFFFFF, 248);
if (($addr = $l19 + 4240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F331::run($t318, $t319, $t320);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
} while (false);
$l22 = ($l19 + 4168) & 0xFFFFFFFF;
if (($addr = $l19 + 4176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t321;
$t322 = F375::run($l12, $l13);
$l2 = $t322;
if (($addr = $l19 + 4336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t324;
$t325 = F375::run((($l3 === 0)) ? 1298688 : $t323, $l3);
$l7 = $t325;
$l27 = (int)(($l7 > $l2));
$l3 = 0;
do {
$t326 = ($l24 === 0);
if ($t326) { break 1; }
F282::run($l19, 160, $l24, 3306154057);
if (($addr = $l19 + 4176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t327;
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t328;
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t329;
} while (false);
$l40 = ($l19 + 4192) & 0xFFFFFFFF;
$l44 = ($l19 + 4216) & 0xFFFFFFFF;
$l53 = ($l19 + 4264) & 0xFFFFFFFF;
$l26 = ($l19 + 4288) & 0xFFFFFFFF;
$l50 = ($l19 + 4312) & 0xFFFFFFFF;
$l42 = ($l19 + 4336) & 0xFFFFFFFF;
$l48 = ($l27) ? $l7 : $l2;
$l7 = ($l24 & 0xFFFFFFFF);
if (($addr = $l19 + 4168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t330;
__storeI64($l22 + 8, 0);
if (($addr = $l19 + 4184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t331;
__storeI64($l22 + 16, 0);
__storeI64($l22, 0);
__storeI64($l19 + 2632, $l3);
__storeI64($l19 + 2624, 0);
__storeI32($l19 + 2620, 0);
__storeI32($l19 + 2616, $l17);
__storeI64($l19 + 2592, 0);
__storeI64($l19 + 2600, 0);
__storeI64($l19 + 2608, 0);
__storeI64($l19 + 2568, 0);
__storeI64($l19 + 2576, 0);
__storeI64($l19 + 2584, 0);
$l21 = ($l19 + 697) & 0xFFFFFFFF;
$l46 = ($l19 + 616) & 0xFFFFFFFF;
$l17 = ($l19 + 640) & 0xFFFFFFFF;
if (($addr = $l19 + 290) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l34 = $t332;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t333 = ($l20 === $l41);
if ($t333) { break 1; }
$l2 = ($l20 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 728) & 0xFFFFFFFF, ($l38 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF, 920);
do {
$t334 = ($l54 !== 0);
if ($t334) { break 1; }
F443::run(($l19 + 728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 1648) & 0xFFFFFFFF, ($l19 + 728) & 0xFFFFFFFF, 920);
if (($addr = $l19 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t335;
$t336 = (($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t336) { break 2; }
__storeI3216($l19 + 290, $l34);
F48::run(1653077028, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI3216($l19 + 290, $l34);
if (($addr = $l19 + 2568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F435::run($t337, $t338, $t339);
if (($addr = $l19 + 2592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($t340, $t341, $t342);
if (($addr = $l19 + 4192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F444::run($t343, $t344, $t345);
__storeI64($l40 + 16, 0);
__storeI64($l40 + 8, 0);
__storeI64($l40, 0);
if (($addr = $l19 + 4240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F331::run($t346, $t347, $t348);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
if (($addr = $l19 + 4264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F445::run($t349, $t350, $t351);
__storeI64($l53 + 16, 0);
__storeI64($l53 + 8, 0);
__storeI64($l53, 0);
if (($addr = $l19 + 4288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t352, $t353, $t354);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
if (($addr = $l19 + 4312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F326::run($t355, $t356, $t357);
__storeI64($l50 + 16, 0);
__storeI64($l50 + 8, 0);
__storeI64($l50, 0);
do {
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t358 = \ord($__bloodpdfEngineM[$addr]);
$t359 = ($t358 !== 1);
if ($t359) { break 1; }
F446::run($l18);
} while (false);
$t360 = __loadI64(0 + 1298456);
$l24 = $t360;
$l3 = $l24 & 4294967295;
__storeI64(0 + 1298456, ((($l3 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)))) | ($l24 & -4294967296));
F447::run($l38, ($l38) ? ((($l54 === 0)) ? $l41 : 0) : $l41, $l54);
__storeI6432(0 + 1298456, $l24);
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t361;
__storeI64($l44, 0);
__storeI64($l0 + 152, $l24);
if (($addr = $l44 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t362;
__storeI64($l44 + 8, 0);
__storeI64($l0 + 160, $l24);
if (($addr = $l44 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t363;
__storeI64($l44 + 16, 0);
__storeI64($l0 + 168, $l24);
__copy($__bloodpdfEngineM, $l0, $l52, 128);
__fill($__bloodpdfEngineM, $l52, 0, 128);
if (($addr = $l42 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 192, $t364);
if (($addr = $l42 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 184, $t365);
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 176, $t366);
__storeI64($l42, 0);
__storeI64($l42 + 8, 0);
__storeI64($l42 + 16, 0);
if (($addr = $l19 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 128, $t367);
if (($addr = $l19 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 136, $t368);
if (($addr = $l19 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 144, $t369);
F448::run(($l19 + 2640) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 12624) & 0xFFFFFFFF;
return;
} while (false);
if (($addr = $l19 + 4192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t370;
do {
if (($addr = $l19 + 4208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t372 = ($t371 !== 0);
if ($t372) { break 1; }
__storeI64($l19 + 9376, 0);
__storeI64($l19 + 9368, $l24);
__storeI32($l19 + 9364, 0);
__storeI32($l19 + 9360, $l22);
F449::run(($l19 + 9360) & 0xFFFFFFFF, $l24, $l24);
__storeI32($l19 + 4196, 0);
if (($addr = $l19 + 9376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4208, $t373);
if (($addr = $l19 + 9368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4200, $t374);
if (($addr = $l19 + 9360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t375;
__storeI32($l19 + 4192, $l22);
} while (false);
$l22 = ($l22 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t376;
__storeI64($l22, 0);
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t377;
__storeI64($l22 + 8, 0);
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t378;
__storeI64($l22 + 16, 0);
__storeI64($l19 + 720, $l23);
__storeI64($l19 + 712, $l3);
__storeI64($l19 + 704, $l24);
do {
do {
if (($addr = $l19 + 4272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t379;
$t380 = !(($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t380) { break 1; }
if (($addr = $l19 + 4264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t381;
do {
if (($addr = $l19 + 4280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t383 = ($t382 !== 0);
if ($t383) { break 1; }
__storeI64($l19 + 9376, 0);
__storeI64($l19 + 9368, $l24);
__storeI32($l19 + 9364, 0);
__storeI32($l19 + 9360, $l22);
F450::run(($l19 + 9360) & 0xFFFFFFFF, $l24, $l24, 3306154057);
__storeI32($l19 + 4268, 0);
if (($addr = $l19 + 9376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4280, $t384);
if (($addr = $l19 + 9368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 4272, $t385);
if (($addr = $l19 + 9360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t386;
__storeI32($l19 + 4264, $l22);
} while (false);
$l22 = ($l22 + ((($l2 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t387 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t387;
__storeI328($l22, 0);
$t388 = ($l2 === 0);
if ($t388) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF, 120);
if (($addr = $l22 + 161) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l19 + 292, $t389);
if (($addr = $l22 + 163) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t390 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l19 + 294, $t390);
if (($addr = $l22 + 166) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l34 = $t391;
if (($addr = $l22 + 165) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t392 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t392;
if (($addr = $l22 + 164) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t393 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t393;
if (($addr = $l22 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t394 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t394;
if (($addr = $l22 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t395;
if (($addr = $l22 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t396;
if (($addr = $l22 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t397;
if (($addr = $l22 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t398;
if (($addr = $l22 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t399;
if (($addr = $l22 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t400;
break 2;
} while (false);
$l8 = 0;
__fill($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, 0, 120);
$l5 = 1;
if (($addr = $l19 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t401;
if (($addr = $l19 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t402;
$l1 = 0;
$l6 = 0;
$l27 = 0;
$l2 = 1;
$l15 = 0;
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
__copy($__bloodpdfEngineM, ($l19 + 544) & 0xFFFFFFFF, ($l19 + 296) & 0xFFFFFFFF, 120);
if (($addr = $l19 + 292) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l21, $t403);
if (($addr = $l19 + 294) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t404 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l21 + 2, $t404);
__storeI328($l19 + 696, $l27);
__storeI32($l19 + 692, $l6);
__storeI32($l19 + 688, $l5);
__storeI32($l19 + 684, $l1);
__storeI32($l19 + 680, $l8);
__storeF64($l19 + 672, $l31);
__storeF64($l19 + 664, $l32);
__storeI3216($l19 + 702, $l34);
__storeI328($l19 + 701, $l15);
__storeI328($l19 + 700, $l2);
if (($addr = $l19 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F451::run($t405, $t406, $t407);
if (($addr = $l19 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t408);
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t409);
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t410);
do {
do {
do {
do {
do {
if (($addr = $l19 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t411;
$t412 = ($l3 !== 0);
if ($t412) { break 1; }
$t413 = F346::run($l9);
$t414 = (($t413 & 1) === 0);
if ($t414) { break 2; }
} while (false);
$l22 = ($l20 & 0xFFFFFFFF);
F452::run($l26, 0);
if (($addr = $l19 + 2320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t415;
$t416 = (((int)(($l24 === 0))) === 0);
if ($t416) { break 2; }
$l39 = 0;
__storeI64($l19 + 536, 0);
__storeI64($l19 + 528, 0);
__storeI64($l19 + 520, 0);
$l2 = 0;
if (($addr = $l19 + 2592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t417;
if (($addr = $l19 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t418;
$l24 = 0;
break 3;
} while (false);
$t419 = (($l2 & 1) === 0);
if ($t419) { break 3; }
$t420 = (($l27 & 1) === 0);
if ($t420) { break 3; }
F452::run($l26, 0);
F453::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
break 3;
} while (false);
if (($addr = $l19 + 2592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t421;
if (($addr = $l19 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t422;
if (($addr = $l19 + 2312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F454::run(($l19 + 520) & 0xFFFFFFFF, (($l43 === 0)) ? 1298688 : $l27, $l43, $t423, $l24);
if (($addr = $l19 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t424;
if (($addr = $l19 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t425;
if (($addr = $l19 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t426;
} while (false);
if (($addr = $l19 + 3768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 512, $t427);
if (($addr = $l19 + 3744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 504, $t428);
if (($addr = $l19 + 3720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 496, $t429);
if (($addr = $l19 + 3696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 488, $t430);
if (($addr = $l19 + 3848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 480, $t431);
if (($addr = $l19 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 472, $t432);
if (($addr = $l19 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 464, $t433);
if (($addr = $l19 + 4248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t434;
if (($addr = $l19 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t437;
$l15 = (($l23 === 0)) ? 1298688 : $t436;
if (($addr = $l19 + 2336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t439;
$l6 = (($l25 === 0)) ? 1298688 : $t438;
if (($addr = $l19 + 2360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t441;
$l5 = (($l36 === 0)) ? 1298688 : $t440;
F455::run($l18, (($l3 === 0)) ? 1298688 : $t435, $l3, $l22, $l7, $l15, $l23, $l6, $l25, $l5, $l36, $l50, $l37, $l51, $l16, $l4, $l11);
if (($addr = $l19 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l24 === 0));
$l3 = ($l1) ? $l43 : $l24;
if (($addr = $l19 + 2264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t447;
if (($addr = $l19 + 2288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t449;
if (($addr = $l19 + 4312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t451;
F456::run($l26, ($l19 + 728) & 0xFFFFFFFF, $t442, $t443, $t444, $t445, $l22, $l7, $l10, (($l3 === 0)) ? 1298688 : (($l1) ? $l27 : $l2), $l3, (($l43 === 0)) ? 1298688 : $t446, $l43, (($l47 === 0)) ? 1298688 : $t448, $l47, $l11, $l12, $l13, (($l45 === 0)) ? 1298688 : $t450, $l45, $l15, $l23, $l6, $l25, $l5, $l36, $l37, $l51, $l16, $l4);
F323::run($l2, $l24, $l39);
F457::run($l16, ($l19 + 464) & 0xFFFFFFFF);
F458::run($l4, $l49);
__storeI64($l19 + 456, 0);
__storeI64($l19 + 448, 0);
__storeI64($l19 + 440, 0);
F459::run($l14, ($l19 + 728) & 0xFFFFFFFF, $l22, $l7, $l48, $l11, $l26, ($l19 + 440) & 0xFFFFFFFF);
if (($addr = $l19 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t452;
if (($addr = $l19 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t453;
$l24 = $l43;
if (($addr = $l19 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t454;
$l22 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t455 = ($l24 === 0);
if ($t455) { break 2; }
$t456 = __loadI64((($l22 + 32) & 0xFFFFFFFF));
$l3 = $t456;
$t457 = __loadI64((($l22 + 40) & 0xFFFFFFFF));
$l23 = $t457;
$t458 = __loadI64((($l22 + 48) & 0xFFFFFFFF));
$l25 = $t458;
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t459;
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t460;
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t461;
if (($addr = $l22 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t462;
$t463 = F280::run($l17, 72, 3306154057);
$l2 = $t463;
__storeF64($l2 + 24, $l35);
__storeF64($l2 + 16, $l28);
__storeF64($l2 + 8, $l32);
__storeF64($l2, $l31);
__storeI64($l2 + 56, $l25);
__storeI64($l2 + 48, $l23);
__storeI64($l2 + 40, $l3);
__storeI32($l2 + 64, 0);
__storeI328($l2 + 32, 0);
if (($addr = $l19 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 648, (\is_int($v64 = $t464 + 1) ? $v64 : __add64($t464, 1)));
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t465 = __loadI64(0 + 1298456);
$l24 = $t465;
$l3 = $l24 & 4294967295;
__storeI64(0 + 1298456, ((($l3 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)))) | ($l24 & -4294967296));
F348::run($l27, ($l27) ? ((($l36 === 0)) ? $l43 : 0) : $l43, $l36);
__storeI6432(0 + 1298456, $l24);
do {
if (($addr = $l19 + 700) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t466 = \ord($__bloodpdfEngineM[$addr]);
$t467 = ($t466 !== 1);
if ($t467) { break 1; }
F453::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
break 2;
} while (false);
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t468;
__storeI64($l26, 0);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t469;
__storeI64($l26 + 8, 0);
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t470;
__storeI64($l26 + 16, 0);
__storeI64($l19 + 432, $l23);
__storeI64($l19 + 424, $l3);
__storeI64($l19 + 416, $l24);
F460::run($l46, ($l19 + 416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l19 + 2288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t472;
if (($addr = $l19 + 2360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t474;
F461::run(($l19 + 2592) & 0xFFFFFFFF, ($l19 + 2568) & 0xFFFFFFFF, (($l24 === 0)) ? 1298688 : $t471, $l24, (($l3 === 0)) ? 1298688 : $t473, $l3);
F424::run(($l19 + 1648) & 0xFFFFFFFF);
$t475 = F68::run(($l19 + 2616) & 0xFFFFFFFF, 160, 3306154057);
__copy($__bloodpdfEngineM, $t475, ($l19 + 544) & 0xFFFFFFFF, 160);
continue 1;
}
}
}
