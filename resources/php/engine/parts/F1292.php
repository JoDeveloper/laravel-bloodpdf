<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1292 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 792, 0);
__storeI64($l6 + 784, 0);
__storeI64($l6 + 776, 0);
$l7 = $l3 + (-0.01);
$l8 = $l3 + (0.01);
$l9 = ($l0 + 1752) & 0xFFFFFFFF;
$l10 = ($l6 + 80) & 0xFFFFFFFF;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($t2 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
F329::run(($l6 + 24) & 0xFFFFFFFF);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 744, $t3);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 752, $t4);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 760, $t5);
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 768, $t6);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t9;
if (($addr = $l6 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t10;
if (($addr = $l6 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t11;
if (($addr = $l6 + 127) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t12;
if (($addr = $l6 + 126) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t13;
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t14;
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t15;
if (($addr = $l6 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t16;
if (($addr = $l6 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t17;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t18;
if (($addr = $l6 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t19;
if (($addr = $l6 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t20;
if (($addr = $l6 + 124) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l26 = $t21;
$t22 = ($l26 === 0);
if ($t22) { break 2; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l24 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 4; }
$l27 = $l26;
__storeI64($l6 + 720, 0);
__storeI64($l6 + 728, 0);
__storeI64($l6 + 736, 0);
$l26 = ((($l25 + $l26) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI328U((((($t25 + ((($l24 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3103) & 0xFFFFFFFF));
$l29 = $t26;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t27;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = (int)(($l27 === 0));
$t29 = $l31;
if ($t29) { break 2; }
F1218::run(($l6 + 24) & 0xFFFFFFFF, $l9, (\is_int($v64 = $l28 + $l27) ? $v64 : __add64($l28, $l27)));
__copy($__bloodpdfEngineM, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 312);
do {
if (($addr = $l6 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t30;
if (($addr = $l6 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $l32 + $t31;
$t32 = ((((int)(($l33 <= $l8))) & $l25) !== 1);
if ($t32) { break 1; }
F125::run(($l6 + 408) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t33 = (((int)(($l32 >= $l7))) === 0);
if ($t33) { break 1; }
F133::run(($l6 + 720) & 0xFFFFFFFF, $l26);
__storeI328($l4, 1);
if (($addr = $l6 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t34;
F125::run(($l6 + 408) & 0xFFFFFFFF);
do {
$t35 = ($l30 < $l32);
if ($t35) { break 1; }
$t36 = ($l32 != $l32);
if ($t36) { break 1; }
do {
$t37 = ($l30 == $l32);
if ($t37) { break 1; }
$l30 = $l32;
break 2;
} while (false);
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
} while (false);
__storeF64($l5, $l30);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l26 = ($l26 + 4294967295) & 0xFFFFFFFF;
$l25 = 1;
continue 2;
} while (false);
break;
}
do {
do {
$l32 = $l33 - $l3;
$t38 = (((int)(($l32 >= (0.0)))) === 0);
if ($t38) { break 1; }
$t39 = ($l32 != (0.0));
if ($t39) { break 2; }
} while (false);
$l32 = 0.0;
} while (false);
F1290::run(($l6 + 384) & 0xFFFFFFFF, $l0, $l1, ($l6 + 408) & 0xFFFFFFFF, $l32, $l29, 1);
F125::run(($l6 + 408) & 0xFFFFFFFF);
if (($addr = $l6 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t42;
if (($addr = $l6 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run(($l6 + 720) & 0xFFFFFFFF, $t43);
__storeI328($l4, 1);
do {
$t44 = ($l30 < $l32);
if ($t44) { break 1; }
$t45 = ($l32 != $l32);
if ($t45) { break 1; }
do {
$t46 = ($l30 == $l32);
if ($t46) { break 1; }
$l30 = $l32;
break 2;
} while (false);
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
} while (false);
__storeF64($l5, $l30);
} while (false);
do {
do {
do {
if (($addr = $l6 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t47;
$t48 = ($l28 === 0);
if ($t48) { break 1; }
if (($addr = $l6 + 720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t49;
$l26 = ((($l29 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
if (($addr = $l0 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t50;
$l27 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l27 === 0);
if ($t51) { break 3; }
$t52 = __loadI6432U($l26);
$t53 = F1157::run($l9, $t52);
$l26 = ($l26 + 4294967292) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
continue 1;
}
} while (false);
do {
if (($addr = $l6 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = __loadI6432U($l6 + 720);
F85::run($t56);
} while (false);
F153::run($l22, $l20, $l19);
break 2;
} while (false);
do {
if (($addr = $l6 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 === 0);
if ($t58) { break 1; }
F85::run($l29);
} while (false);
if (($addr = $l6 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t59);
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t60);
if (($addr = $l6 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t61);
if (($addr = $l6 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 24, $t62);
__storeF64($l6 + 32, $l14);
__storeI328($l6 + 126, $l18);
__storeI32($l6 + 112, $l16);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, $l20);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 24, $l23);
__storeI6416($l6 + 124, $l28);
__storeI32($l6 + 120, $l25);
__storeI32($l6 + 108, $l24);
__storeF64($l6 + 40, $l13);
__storeI328($l6 + 127, $l17);
__storeI32($l6 + 116, $l15);
__storeF64($l6 + 48, $l12);
__storeI64($l6 + 744, 0);
__storeI32($l6 + 768, 0);
__storeI64($l6 + 760, 0);
__storeI64($l6 + 752, 0);
F113::run(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
} while (false);
$t63 = $l31;
if ($t63) { continue 7; }
} while (false);
$l27 = 0;
$l26 = 0;
$l11 = 0;
do {
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t64;
$t65 = ($l28 === 0);
if ($t65) { break 1; }
F78::run($l6, 0, 0, 0, 104, $l28, 0, 1546488243);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t66;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t67;
$l27 = $l28;
} while (false);
__storeI64($l6 + 352, $l11);
__storeI64($l6 + 344, 0);
__storeI32($l6 + 340, 0);
__storeI32($l6 + 336, $l26);
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t68;
$l26 = ((((__mul32((($l28 & 0xFFFFFFFF)), 104)) + $l9) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l27 === 0);
if ($t69) { break 3; }
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, $l26, 104);
$l26 = ($l26 + 4294967192) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
F329::run(($l6 + 24) & 0xFFFFFFFF);
F113::run(($l6 + 336) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
$t70 = ($l20 === 0);
if ($t70) { break 1; }
__storeI64($l6 + 376, $l19);
__storeI64($l6 + 368, $l20);
__storeI32($l6 + 364, $l21);
__storeI32($l6 + 360, $l22);
F1292::run($l0, $l1, ($l6 + 360) & 0xFFFFFFFF, $l3, $l4, $l5);
F153::run(0, 0, 0);
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t71;
if (($addr = $l6 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t72;
do {
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t73;
$t74 = ($l28 === 0);
if ($t74) { break 1; }
if (($addr = $l6 + 364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t75;
if (($addr = $l6 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t76);
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t77);
if (($addr = $l6 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t78);
if (($addr = $l6 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 24, $t79);
__storeF64($l6 + 40, $l13);
__storeF64($l6 + 32, $l14);
__storeI328($l6 + 127, $l17);
__storeI328($l6 + 126, $l18);
__storeI32($l6 + 116, $l15);
__storeI32($l6 + 112, $l16);
__storeI64($l6 + 72, $l27);
__storeI64($l6 + 64, $l28);
__storeI32($l6 + 60, $l31);
__storeI32($l6 + 56, $l26);
__storeF64($l6 + 24, $l23);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l25);
__storeI32($l6 + 108, $l24);
__storeF64($l6 + 48, $l12);
__storeI64($l6 + 744, 0);
__storeI32($l6 + 768, 0);
__storeI64($l6 + 760, 0);
__storeI64($l6 + 752, 0);
F113::run(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 7;
} while (false);
F153::run($l26, 0, $l27);
continue 6;
} while (false);
do {
$t80 = (((int)(($l23 >= $l7))) === 0);
if ($t80) { break 1; }
__storeI328($l4, 1);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t81;
$t82 = ($l32 < $l23);
if ($t82) { break 4; }
$t83 = ($l23 != $l23);
if ($t83) { break 4; }
$l30 = $l23;
$t84 = ($l32 != $l23);
if ($t84) { break 5; }
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | (\unpack('q', \pack('e', $l32))[1]))))[1];
break 5;
} while (false);
F153::run($l22, 0, $l19);
continue 5;
} while (false);
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($l9, $l28, $t85);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t86, $t87, $t88);
if (($addr = $l6 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t89);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t90);
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t91);
$__bloodpdfEngineG0 = ($l6 + 800) & 0xFFFFFFFF;
return;
} while (false);
F48::run(773244121, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l30 = $l32;
} while (false);
__storeF64($l5, $l30);
if (($addr = $l6 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t92);
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t93);
if (($addr = $l6 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t94);
if (($addr = $l6 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 24, $t95);
__storeF64($l6 + 48, $l12);
__storeF64($l6 + 40, $l13);
__storeF64($l6 + 32, $l14);
__storeI328($l6 + 127, $l17);
__storeI328($l6 + 126, $l18);
__storeI32($l6 + 116, $l15);
__storeI32($l6 + 112, $l16);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, 0);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 24, $l23);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l25);
__storeI32($l6 + 108, $l24);
__storeI64($l6 + 744, 0);
__storeI32($l6 + 768, 0);
__storeI64($l6 + 760, 0);
__storeI64($l6 + 752, 0);
F113::run(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
}
}
}
