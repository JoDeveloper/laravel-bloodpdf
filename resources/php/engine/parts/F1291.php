<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1291 {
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
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l6 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
$t1 = ($l9 === 0);
if ($t1) { break 1; }
F78::run($l6, 0, 0, 0, 104, $l9, 0, 2594031639);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
} while (false);
__storeI64($l2 + 8, 0);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
__storeI64($l2, 0);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t5;
__storeI64($l2 + 16, 0);
__storeI64($l6 + 840, $l8);
__storeI64($l6 + 832, 0);
__storeI32($l6 + 828, 0);
__storeI32($l6 + 824, $l7);
$l12 = $l3 + (0.01);
$l13 = $l3 + (-0.01);
$l14 = ($l0 + 1752) & 0xFFFFFFFF;
$l15 = ((($l6 + 24) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l16 = ((($l6 + 720) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t6 = ($l17 === $l9);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 720) & 0xFFFFFFFF, ($l10 + (__mul32((($l17 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t7 = ($l11 !== 0);
if ($t7) { break 1; }
F329::run(($l6 + 720) & 0xFFFFFFFF);
} while (false);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
if (($addr = $l6 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
if (($addr = $l6 + 804) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t9;
if (($addr = $l6 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t10;
if (($addr = $l6 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t11;
if (($addr = $l6 + 756) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t12;
if (($addr = $l6 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t13;
if (($addr = $l6 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t14;
if (($addr = $l6 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t15;
if (($addr = $l6 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t16;
if (($addr = $l6 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t17;
do {
$t18 = __loadI6416U($l6 + 820);
$l8 = $t18;
$t19 = ($l8 === 0);
if ($t19) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l18 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 3; }
__storeI64($l6 + 696, 0);
__storeI64($l6 + 704, 0);
__storeI64($l6 + 712, 0);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = __loadI328U((((($t22 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3103) & 0xFFFFFFFF));
$l27 = $t23;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t24;
$l29 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l8 === 0);
if ($t25) { break 2; }
F1218::run(($l6 + 24) & 0xFFFFFFFF, $l14, $l29);
__copy($__bloodpdfEngineM, ($l6 + 384) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 312);
do {
if (($addr = $l6 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t26;
$t27 = ((((int)(($l30 >= $l13))) & $l28) !== 1);
if ($t27) { break 1; }
F125::run(($l6 + 384) & 0xFFFFFFFF);
break 3;
} while (false);
do {
if (($addr = $l6 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t29 = (((int)((($l30 + $t28) <= $l12))) === 0);
if ($t29) { break 1; }
F133::run(($l6 + 696) & 0xFFFFFFFF, $l7);
$l28 = 1;
__storeI328($l4, 1);
if (($addr = $l6 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t30;
if (($addr = $l6 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t31;
F125::run(($l6 + 384) & 0xFFFFFFFF);
__storeF64($l5, $l31 + $l30);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$l30 = $l3 - $l30;
$t32 = (((int)(($l30 >= (0.0)))) === 0);
if ($t32) { break 1; }
$t33 = ($l30 != (0.0));
if ($t33) { break 2; }
} while (false);
$l30 = 0.0;
} while (false);
F1290::run(($l6 + 360) & 0xFFFFFFFF, $l0, $l1, ($l6 + 384) & 0xFFFFFFFF, $l30, $l27, 0);
F125::run(($l6 + 384) & 0xFFFFFFFF);
if (($addr = $l6 + 360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = ($t34 !== 1);
if ($t35) { break 1; }
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t36;
if (($addr = $l6 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run(($l6 + 696) & 0xFFFFFFFF, $t37);
__storeF64($l5, $l30);
__storeI328($l4, 1);
} while (false);
if (($addr = $l6 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t38;
$l28 = ($l8 & 0xFFFFFFFF);
do {
do {
$t39 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t39) { break 1; }
do {
do {
$t40 = $l28;
if ($t40 === 0) { break 1; } elseif ($t40 === 1) { break 2; } else { break 1; }
} while (false);
do {
if (($addr = $l6 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$t43 = __loadI6432U($l6 + 696);
F85::run($t43);
} while (false);
F153::run($l22, $l20, $l19);
continue 8;
} while (false);
if (($addr = $l6 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t44;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t45;
$l28 = 1;
if (($addr = $l6 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 === 0);
if ($t47) { break 2; }
F85::run($l7);
break 2;
} while (false);
if (($addr = $l0 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t48;
if (($addr = $l6 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t49;
$l7 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l8 === 0);
if ($t50) { break 2; }
$t51 = __loadI6432U($l7);
$t52 = F1157::run($l14, $t51);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 === 0);
if ($t54) { break 1; }
F85::run($l32);
} while (false);
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t55;
$t56 = (((int)((($l26 + $l24) > $l30))) === 0);
if ($t56) { break 1; }
do {
$l24 = $l30 - $l26;
$t57 = (((int)(($l24 >= (0.0)))) === 0);
if ($t57) { break 1; }
$t58 = ($l24 != (0.0));
if ($t58) { break 2; }
} while (false);
$l24 = 0.0;
} while (false);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t59);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t60);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t61);
if (($addr = $l16 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15 + 24, $t62);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, $l20);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 48, $l23);
__storeF64($l6 + 40, $l24);
__storeF64($l6 + 32, $l25);
__storeF64($l6 + 24, $l26);
__storeI32($l6 + 108, $l18);
__storeI3216($l6 + 124, $l28);
__storeI32($l6 + 120, $l27);
if (($addr = $l6 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 112, $t63);
if (($addr = $l6 + 822) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l6 + 126, $t64);
F113::run(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 5;
} while (false);
do {
$t65 = ($l20 === 0);
if ($t65) { break 1; }
__storeI64($l6 + 352, $l19);
__storeI64($l6 + 344, $l20);
__storeI32($l6 + 340, $l21);
__storeI32($l6 + 336, $l22);
F1291::run($l0, $l1, ($l6 + 336) & 0xFFFFFFFF, $l3, $l4, $l5);
if (($addr = $l6 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t66;
if (($addr = $l6 + 340) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t67;
if (($addr = $l6 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t68;
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t69;
F153::run(0, 0, 0);
$t70 = ($l8 === 0);
if ($t70) { break 4; }
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t71;
$t72 = (((int)((($l26 + $l24) > $l30))) === 0);
if ($t72) { break 1; }
do {
$l24 = $l30 - $l26;
$t73 = (((int)(($l24 >= (0.0)))) === 0);
if ($t73) { break 1; }
$t74 = ($l24 != (0.0));
if ($t74) { break 2; }
} while (false);
$l24 = 0.0;
} while (false);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t75);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t76);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t77);
if (($addr = $l16 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15 + 24, $t78);
__storeI64($l6 + 72, $l29);
__storeI64($l6 + 64, $l8);
__storeI32($l6 + 60, $l22);
__storeI32($l6 + 56, $l28);
__storeF64($l6 + 48, $l23);
__storeF64($l6 + 40, $l24);
__storeF64($l6 + 32, $l25);
__storeF64($l6 + 24, $l26);
__storeI32($l6 + 108, $l18);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l7);
if (($addr = $l6 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 112, $t79);
if (($addr = $l6 + 822) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l6 + 126, $t80);
F113::run(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 5;
} while (false);
do {
$l30 = $l26 + $l24;
$t81 = (((int)(($l30 <= $l12))) === 0);
if ($t81) { break 1; }
__storeI328($l4, 1);
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t82;
$t83 = ($l31 > $l30);
if ($t83) { break 1; }
$t84 = ($l30 != $l30);
if ($t84) { break 1; }
do {
$t85 = ($l31 == $l30);
if ($t85) { break 1; }
$l31 = $l30;
break 2;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
} while (false);
__storeF64($l5, $l31);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t86);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t87);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t88);
if (($addr = $l16 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15 + 24, $t89);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, 0);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 48, $l23);
__storeF64($l6 + 40, $l24);
__storeF64($l6 + 32, $l25);
__storeF64($l6 + 24, $l26);
__storeI32($l6 + 108, $l18);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l7);
if (($addr = $l6 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 112, $t90);
if (($addr = $l6 + 822) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l6 + 126, $t91);
F113::run(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 5;
} while (false);
F153::run($l22, 0, $l19);
continue 4;
} while (false);
$t92 = __loadI64(0 + 1298456);
$l8 = $t92;
$l29 = $l8 & 4294967295;
__storeI64(0 + 1298456, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1)))) | ($l8 & -4294967296));
F153::run($l10, ($l10) ? ((($l11 === 0)) ? $l9 : 0) : $l9, $l11);
__storeI6432(0 + 1298456, $l8);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t93, $t94, $t95);
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t96);
if (($addr = $l6 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t97);
if (($addr = $l6 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t98);
$__bloodpdfEngineG0 = ($l6 + 848) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1297015819, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F153::run($l28, 0, $l29);
continue 1;
}
}
}
