<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1195 {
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
$l6 = ($__bloodpdfEngineG0 - 3936) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 548, 0);
__storeI32($l6 + 544, 1097352);
__storeI64($l6 + 556, 0);
__storeI32($l6 + 564, 0);
$l7 = ($l1 + 2304) & 0xFFFFFFFF;
$l8 = ($l1 + 2432) & 0xFFFFFFFF;
$l9 = ($l1 + 2560) & 0xFFFFFFFF;
$l10 = ($l1 + 1472) & 0xFFFFFFFF;
$l11 = (($l6 + 3888) & 0xFFFFFFFF) | 4;
$l12 = ($l6 + 480) & 0xFFFFFFFF;
$l13 = (($l6 + 3792) & 0xFFFFFFFF) | 4;
$l14 = (($l6 + 592) & 0xFFFFFFFF) | 4;
$l15 = (($l6 + 640) & 0xFFFFFFFF) | 4;
$l16 = (($l6 + 616) & 0xFFFFFFFF) | 4;
$l17 = ($l6 + 3864) & 0xFFFFFFFF;
$l18 = ($l6 + 456) & 0xFFFFFFFF;
$l19 = ($l6 + 432) & 0xFFFFFFFF;
$l20 = ($l6 + 408) & 0xFFFFFFFF;
$l21 = 0;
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l21 === $l4);
if ($t0) { break 1; }
$l22 = ($l21 & 0xFFFFFFFF);
do {
if (($addr = $l1 + 3669) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
F2024::run(($l6 + 352) & 0xFFFFFFFF, ($l3 + ((($l22 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF);
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t3;
__storeI64($l6 + 528, $l23);
if (($addr = $l6 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t4;
__storeI64($l6 + 520, $l24);
if (($addr = $l6 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 512, $t5);
$l24 = (($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $l24;
do {
$t6 = ($l23 < 1);
if ($t6) { break 1; }
F64::run(($l6 + 512) & 0xFFFFFFFF);
} while (false);
$t7 = ($l24 === 0);
if ($t7) { break 1; }
__storeI328($l1 + 3670, 1);
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
do {
$l22 = ($l3 + ((($l22 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = (((($t8 + 4294967284) & 0xFFFFFFFF) & 255) > 2);
if ($t9) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, $l22, 112);
F878::run(($l6 + 664) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 400) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 112);
__storeI328($l1 + 3664, 1);
do {
do {
do {
if (($addr = $l6 + 400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 + 4294967284) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } else { break 10; }
} while (false);
if (($addr = $l6 + 480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t12;
F2025::run(($l6 + 56) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t13;
__storeI64($l6 + 680, $l24);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t14;
__storeI64($l6 + 672, $l23);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 664, $t15);
$t16 = (((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l23) === 0);
if ($t16) { break 17; }
do {
$t17 = F299::run($l18, 1228440);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
$t19 = F378::run($l7, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t19;
$l25 = (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF);
do {
$t20 = ($l24 < 1);
if ($t20) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
F807::run(($l6 + 8) & 0xFFFFFFFF, $l22, ((($l23 & 255) === 0)) ? 0 : $l25);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t21;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t22;
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t23;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t24;
break 21;
} while (false);
F2026::run($l1);
$t25 = F378::run($l9, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t25;
do {
$t26 = ($l24 < 1);
if ($t26) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$t27 = (($l23 & 255) !== 1);
if ($t27) { break 9; }
F2027::run(($l6 + 3912) & 0xFFFFFFFF, $l10, $l1, (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF), $l18);
do {
do {
do {
if (($addr = $l6 + 3920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t28;
$t29 = ($l23 === 0);
if ($t29) { break 1; }
if (($addr = $l6 + 3912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t30;
$t31 = __loadI32((((($l26 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l25 = $t31;
if (($addr = $l6 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = (((int)(($t32 === 0))) === 0);
if ($t33) { break 2; }
break 3;
} while (false);
$l25 = 0;
if (($addr = $l6 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 === 0);
if ($t35) { break 2; }
if (($addr = $l6 + 3912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t36;
} while (false);
F85::run($l26);
} while (false);
F807::run(($l6 + 32) & 0xFFFFFFFF, $l22, $l25);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t37;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t38;
if (($addr = $l6 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t39;
if (($addr = $l6 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t40;
break 20;
} while (false);
if (($addr = $l6 + 504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t41;
F2025::run(($l6 + 128) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t42;
__storeI64($l6 + 680, $l24);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t43;
__storeI64($l6 + 672, $l23);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 664, $t44);
$t45 = (((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l23) === 0);
if ($t45) { break 15; }
do {
$t46 = F299::run($l18, 1228440);
$t47 = (($t46 & 1) === 0);
if ($t47) { break 1; }
$t48 = F378::run($l7, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t48;
$l25 = (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF);
do {
$t49 = ($l24 < 1);
if ($t49) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
F807::run(($l6 + 80) & 0xFFFFFFFF, $l22, ((($l23 & 255) === 0)) ? 0 : $l25);
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t50;
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t51;
if (($addr = $l6 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t52;
if (($addr = $l6 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t53;
break 20;
} while (false);
F2026::run($l1);
$t54 = F378::run($l9, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t54;
do {
$t55 = ($l24 < 1);
if ($t55) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$t56 = (($l23 & 255) !== 1);
if ($t56) { break 8; }
F2027::run(($l6 + 3912) & 0xFFFFFFFF, $l10, $l1, (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF), $l18);
$l23 = 0;
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI32($l11 + 16, 0);
__storeI32($l6 + 3888, 1097352);
if (($addr = $l6 + 3920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t57;
if (($addr = $l6 + 3912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t58;
$l25 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t59 = ($l27 === $l23);
if ($t59) { break 1; }
do {
$t60 = ($l23 === 0);
if ($t60) { break 1; }
if (($addr = $l6 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t62;
$l26 = (int)(($l24 < -6917529027641081856));
if (($addr = $l6 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F92::run(($l6 + 3888) & 0xFFFFFFFF, ($l26) ? $l12 : $t61, ($l26) ? (((($l24 >> 56) & 255)) & 31) : $t63, 2494144429);
} while (false);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F807::run(($l6 + 104) & 0xFFFFFFFF, $l22, $t64);
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t65;
__storeI64($l6 + 3832, $l24);
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t66;
__storeI64($l6 + 3824, $l29);
if (($addr = $l6 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t67;
__storeI32($l6 + 3820, $l30);
if (($addr = $l6 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t68;
__storeI32($l6 + 3816, $l26);
if (($addr = $l6 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t69;
if (($addr = $l6 + 3896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ((int)(($l31 !== (PHP_INT_MIN)))) & ((int)((($l31 | $t70) !== 0)));
if ($t71) { break 2; }
$t72 = __ltu64(-6917529027641081857, $l24);
if ($t72) { break 2; }
__storeI64($l6 + 3904, $l24);
__storeI64($l6 + 3896, $l29);
__storeI32($l6 + 3892, $l30);
__storeI32($l6 + 3888, $l26);
break 3;
} while (false);
do {
if (($addr = $l6 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 === 0);
if ($t74) { break 1; }
F85::run($l28);
} while (false);
if (($addr = $l6 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t75;
if (($addr = $l6 + 3896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t76;
if (($addr = $l6 + 3892) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t77;
if (($addr = $l6 + 3888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t78;
break 22;
} while (false);
$l30 = (int)(($l24 < -6917529027641081856));
F92::run(($l6 + 3888) & 0xFFFFFFFF, ($l30) ? (($l6 + 3816) & 0xFFFFFFFF) : $l26, ($l30) ? (((($l24 >> 56) & 255)) & 31) : $l29, 2494144429);
$t79 = ($l24 < 1);
if ($t79) { break 1; }
if (($addr = $l6 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l6 + 3816) & 0xFFFFFFFF);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l25 = ($l25 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t82;
F2025::run(($l6 + 328) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t83;
__storeI64($l6 + 3928, $l24);
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t84;
__storeI64($l6 + 3920, $l23);
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3912, $t85);
$t86 = (((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l23) === 0);
if ($t86) { break 13; }
F2026::run($l1);
$t87 = F378::run($l9, ($l6 + 3912) & 0xFFFFFFFF);
$l23 = $t87;
$t88 = (($l23 & 255) !== 1);
if ($t88) { break 3; }
$l23 = (($l23 >> 32) & 4294967295);
do {
$t89 = ($l24 < 1);
if ($t89) { break 1; }
F64::run(($l6 + 3912) & 0xFFFFFFFF);
} while (false);
$l25 = ($l23 & 0xFFFFFFFF);
do {
$t90 = $l22;
if ($t90 === 0) { break 5; } elseif ($t90 === 1) { break 1; } elseif ($t90 === 2) { break 7; } elseif ($t90 === 3) { break 6; } else { break 5; }
} while (false);
F880::run(($l6 + 200) & 0xFFFFFFFF, $l1, $l25);
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t91;
$t92 = (($l23 & 255) === 1);
if ($t92) { break 9; }
break 7;
} while (false);
if (($addr = $l1 + 3600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 540, $t93);
F882::run($l1, $l2, $l22, $l5, 0, 1, ($l6 + 540) & 0xFFFFFFFF, ($l6 + 544) & 0xFFFFFFFF);
if (($addr = $l6 + 540) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 3600, $t94);
continue 18;
} while (false);
if (($addr = $l6 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t95);
if (($addr = $l6 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t96);
if (($addr = $l6 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t97);
$__bloodpdfEngineG0 = ($l6 + 3936) & 0xFFFFFFFF;
return;
} while (false);
do {
if (($addr = $l1 + 2512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t100 = F530::run($l8, $t98, $t99, ($l6 + 3912) & 0xFFFFFFFF);
$l23 = $t100;
if (($addr = $l1 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = (int)(!(($l23 ^ \PHP_INT_MIN) < ($t101 ^ \PHP_INT_MIN)));
$t102 = $l25;
if ($t102) { break 1; }
if (($addr = $l1 + 2536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = ($t103 + (__mul32((($l23 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 664, $t104);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 672, $t105);
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t106;
__storeI64($l6 + 680, $l23);
do {
do {
$t107 = ($l23 > 0);
if ($t107) { break 1; }
$t108 = ($l23 !== -5764607523034234880);
if ($t108) { break 2; }
} while (false);
F73::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t109);
if (($addr = $l6 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t110);
if (($addr = $l6 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t111);
} while (false);
$t112 = ($l24 >= 1);
if ($t112) { break 8; }
break 9;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l6 + 3792, 1097352);
F470::run($l10, $l25, ($l6 + 3792) & 0xFFFFFFFF, 0);
F65::run(($l6 + 152) & 0xFFFFFFFF, ($l6 + 3792) & 0xFFFFFFFF);
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 608, $t113);
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 600, $t114);
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 592, $t115);
if (($addr = $l6 + 3808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 < 1);
if ($t117) { break 6; }
F64::run(($l6 + 3792) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI32($l15 + 16, 0);
__storeI32($l6 + 640, 1097352);
F470::run($l10, $l25, ($l6 + 640) & 0xFFFFFFFF, 0);
F65::run(($l6 + 280) & 0xFFFFFFFF, ($l6 + 640) & 0xFFFFFFFF);
if (($addr = $l6 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t118;
if (($addr = $l6 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t119;
if (($addr = $l6 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t120;
if (($addr = $l6 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t121;
do {
if (($addr = $l6 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F64::run(($l6 + 640) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 668, $l25);
__storeI32($l6 + 664, $l22);
__storeI64($l6 + 680, $l23);
__storeI64($l6 + 672, $l24);
do {
do {
$l25 = (int)(($l23 < -6917529027641081856));
$l24 = ($l25) ? (((($l23 >> 56) & 255)) & 31) : $l24;
$t124 = ($l24 === 0);
if ($t124) { break 1; }
F158::run(($l6 + 3840) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 0);
__storeI32($l6 + 572, 0);
__storeI64($l6 + 584, (($l23 === 0)) ? 0 : -5764607523034234880);
__storeI32($l6 + 568, ($l25) ? (($l6 + 664) & 0xFFFFFFFF) : $l22);
__storeI64($l6 + 576, $l24);
if (($addr = $l6 + 3848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t125;
$t126 = !(($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t126) { break 2; }
F48::run(1247072214, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t127 = ($l23 < 1);
if ($t127) { break 3; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 3;
} while (false);
F521::run(($l6 + 256) & 0xFFFFFFFF, ($l6 + 568) & 0xFFFFFFFF, 0, $l23, 0, 2494144429);
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t128;
__storeI64($l6 + 3816, $l24);
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t129;
__storeI64($l6 + 3832, $l23);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t130;
__storeI64($l6 + 3824, $l29);
__storeI64($l6 + 608, $l23);
__storeI64($l6 + 592, $l24);
__storeI64($l6 + 600, $l29);
do {
do {
$t131 = ($l23 > 0);
if ($t131) { break 1; }
$t132 = ($l23 !== -5764607523034234880);
if ($t132) { break 2; }
} while (false);
F73::run(($l6 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t133 = ($l23 < 1);
if ($t133) { break 1; }
F64::run(($l6 + 3816) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 < 1);
if ($t135) { break 5; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 5;
} while (false);
F881::run(($l6 + 240) & 0xFFFFFFFF, $l1, $l25);
if (($addr = $l6 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t136;
$t137 = (($l23 & 255) !== 1);
if ($t137) { break 1; }
$l23 = (($l23 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = (($l23 ^ \PHP_INT_MIN) < ($t138 ^ \PHP_INT_MIN));
if ($t139) { break 2; }
F48::run(1247072214, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI32($l14 + 16, 0);
__storeI32($l6 + 592, 1097352);
break 3;
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, ($t140 + (__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 664) & 0xFFFFFFFF);
if (($addr = $l6 + 2808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t142;
F2028::run(($l6 + 216) & 0xFFFFFFFF, $l1, ($l6 + 664) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $t141, $l23, $l25);
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 608, $t143);
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 600, $t144);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 592, $t145);
F865::run(($l6 + 664) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l23 = (($l23 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = (($l23 ^ \PHP_INT_MIN) < ($t146 ^ \PHP_INT_MIN));
if ($t147) { break 1; }
F48::run(1247072214, 217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, ($t148 + (__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 664) & 0xFFFFFFFF);
if (($addr = $l6 + 2808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t150;
F2028::run(($l6 + 176) & 0xFFFFFFFF, $l1, ($l6 + 664) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $t149, $l23, $l25);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 608, $t151);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 600, $t152);
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 592, $t153);
F865::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t154;
if (($addr = $l6 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t155;
if (($addr = $l6 + 596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t156;
if (($addr = $l6 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t157;
break 8;
} while (false);
F64::run(($l6 + 3912) & 0xFFFFFFFF);
} while (false);
do {
$t158 = ($l25 === 0);
if ($t158) { break 1; }
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
break 6;
} while (false);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 680, $t159);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 672, $t160);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 664, $t161);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t162 = $l22;
if ($t162 === 0) { break 2; } elseif ($t162 === 1) { break 3; } elseif ($t162 === 2) { break 3; } elseif ($t162 === 3) { break 1; } else { break 3; }
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t163;
if (($addr = $l6 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = (((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t164) === 0);
if ($t165) { break 6; }
F158::run(($l6 + 3840) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 0);
__storeI32($l6 + 572, 0);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t166;
__storeI64($l6 + 584, (($l23 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l6 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = (int)(($l23 < -6917529027641081856));
__storeI32($l6 + 568, ($l22) ? (($l6 + 664) & 0xFFFFFFFF) : $t167);
if (($addr = $l6 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = ($l22) ? (((($l23 >> 56) & 255)) & 31) : $t168;
__storeI64($l6 + 576, $l23);
if (($addr = $l6 + 3848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t169;
$t170 = !(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t170) { break 5; }
F48::run(1247072214, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t171;
__storeI64($l6 + 632, $l23);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 624, $t172);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 616, $t173);
$t174 = ($l23 > 0);
if ($t174) { break 2; }
$t175 = ($l23 === -5764607523034234880);
if ($t175) { break 2; }
break 3;
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = ($t176 < 1);
if ($t177) { break 5; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 5;
} while (false);
F73::run(($l6 + 616) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t179 = ($t178 < 1);
if ($t179) { break 4; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 4;
} while (false);
F521::run(($l6 + 304) & 0xFFFFFFFF, ($l6 + 568) & 0xFFFFFFFF, 0, $l24, 0, 2494144429);
if (($addr = $l6 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t180;
__storeI64($l6 + 3816, $l24);
if (($addr = $l6 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t181;
__storeI64($l6 + 3832, $l23);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t182;
__storeI64($l6 + 3824, $l29);
__storeI64($l6 + 632, $l23);
__storeI64($l6 + 616, $l24);
__storeI64($l6 + 624, $l29);
do {
do {
$t183 = ($l23 > 0);
if ($t183) { break 1; }
$t184 = ($l23 !== -5764607523034234880);
if ($t184) { break 2; }
} while (false);
F73::run(($l6 + 616) & 0xFFFFFFFF);
} while (false);
do {
$t185 = ($l23 < 1);
if ($t185) { break 1; }
F64::run(($l6 + 3816) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 < 1);
if ($t187) { break 3; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 3;
} while (false);
$t188 = ($l23 < 1);
if ($t188) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI32($l16 + 16, 0);
__storeI32($l6 + 616, 1097352);
} while (false);
if (($addr = $l6 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t189;
if (($addr = $l6 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t190;
if (($addr = $l6 + 620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t191;
if (($addr = $l6 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t192;
break 6;
} while (false);
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
$t193 = ($l24 < 1);
if ($t193) { break 4; }
F64::run(($l6 + 3912) & 0xFFFFFFFF);
break 3;
} while (false);
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
$t194 = ($l24 < 1);
if ($t194) { break 3; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 2;
} while (false);
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
$t195 = ($l24 < 1);
if ($t195) { break 2; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$l23 = 0;
} while (false);
$l24 = 0;
} while (false);
__storeI64($l6 + 392, $l24);
__storeI64($l6 + 384, $l23);
__storeI32($l6 + 380, $l22);
__storeI32($l6 + 376, $l25);
F2029::run(($l6 + 400) & 0xFFFFFFFF);
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t196;
do {
if (($addr = $l6 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t197;
if (($addr = $l6 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t199 = ((int)(($l24 !== (PHP_INT_MIN)))) & ((int)((($l24 | $t198) !== 0)));
if ($t199) { break 1; }
$t200 = __ltu64(-6917529027641081857, $l23);
if ($t200) { break 1; }
__storeI64($l6 + 560, $l23);
if (($addr = $l6 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 552, $t201);
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 544, $t202);
continue 2;
} while (false);
if (($addr = $l6 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = (int)(($l23 < -6917529027641081856));
if (($addr = $l6 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F92::run(($l6 + 544) & 0xFFFFFFFF, ($l22) ? (($l6 + 376) & 0xFFFFFFFF) : $t203, ($l22) ? (((($l23 >> 56) & 255)) & 31) : $t204, 814413237);
$t205 = ($l23 < 1);
if ($t205) { continue 1; }
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t207 = ($t206 < 1);
if ($t207) { continue 1; }
F64::run(($l6 + 376) & 0xFFFFFFFF);
continue 1;
}
}
}
