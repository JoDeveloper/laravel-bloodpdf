<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F420 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 1872) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
if (($addr = $l0 + 3259) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
$l6 = ((($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l9 : $l6;
$l10 = ((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l6;
$l11 = ($l0 + 48) & 0xFFFFFFFF;
$l12 = ($l0 + 512) & 0xFFFFFFFF;
$l13 = ($l0 + 488) & 0xFFFFFFFF;
$l14 = ($l0 + 1616) & 0xFFFFFFFF;
$l15 = ($l0 + 2976) & 0xFFFFFFFF;
$l16 = ($l0 + 2952) & 0xFFFFFFFF;
$l17 = ($l0 + 2928) & 0xFFFFFFFF;
$l18 = ($l0 + 2904) & 0xFFFFFFFF;
$l19 = ($l0 + 2144) & 0xFFFFFFFF;
$l20 = ($l0 + 3248) & 0xFFFFFFFF;
$l21 = ($l0 + 632) & 0xFFFFFFFF;
$l22 = ($l0 + 568) & 0xFFFFFFFF;
$l23 = ($l0 + 2808) & 0xFFFFFFFF;
$l24 = ($l0 + 1304) & 0xFFFFFFFF;
$l25 = ($l0 + 2616) & 0xFFFFFFFF;
$l26 = ($l0 + 2040) & 0xFFFFFFFF;
$l27 = ($l0 + 1992) & 0xFFFFFFFF;
$l28 = ($l0 + 1896) & 0xFFFFFFFF;
$l29 = ($l0 + 2832) & 0xFFFFFFFF;
$l30 = ((($l7 + 421) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l31 = ((($l7 + 512) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l32 = ((($l7 + 224) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF;
$l33 = ((($l7 + 121) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l34 = ((($l7 + 512) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l35 = ((($l7 + 512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l36 = ((($l7 + 224) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l37 = ((($l7 + 224) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l38 = ((($l7 + 224) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l39 = ((($l7 + 224) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l40 = ((($l7 + 1816) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l41 = ((($l7 + 1784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l42 = ((($l7 + 1800) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l43 = ((($l7 + 1832) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l44 = ((($l7 + 456) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l45 = ($l7 + 1390) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l8 === $l10);
if ($t6) { break 2; }
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t7;
$l47 = (int)(($l46 !== 0));
$t8 = $l47;
if ($t8) { break 1; }
if (($addr = $l0 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
$t10 = (($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
do {
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
$t12 = (($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$t13 = __loadI6432U($l0 + 2832);
$l48 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l49 = $l9 << (1 & 63);
F78::run(($l7 + 88) & 0xFFFFFFFF, $t13, $l6, $l9, 168, (($l9 < 1)) ? $l48 : (((($l49 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l48 : $l49), 0, 1164100693);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2848, $t15);
__storeI32($l0 + 2836, 0);
__storeI6432($l0 + 2832, $l6);
if (($addr = $l0 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t16;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = (($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t17) { break 2; }
$t18 = F280::run($l29, 168, 1895740777);
__storeI328($t18, 0);
if (($addr = $l0 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t19 + 1) ? $v64 : __add64($t19, 1));
__storeI64($l0 + 2840, $l6);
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
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
$t21 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = ($l8 & 0xFFFFFFFF);
$l51 = (($l50 * 920) & 0xFFFFFFFF);
$l52 = ($t22 + $l51) & 0xFFFFFFFF;
if (($addr = $l52 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l53 = $t23;
if (($addr = $l52 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t24;
do {
if (($addr = $l0 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t25;
$t26 = ($l9 === 0);
if ($t26) { break 1; }
$t27 = __loadI328U((($l52 + 916) & 0xFFFFFFFF));
$t28 = $t27;
if ($t28) { break 1; }
$l6 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l55 = ($l50 + 1) & 0xFFFFFFFF;
$l56 = ((__mul32((($l9 & 0xFFFFFFFF)), 240)) + 4294967056) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l6 === -1);
if ($t29) { break 2; }
if (($addr = $l0 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = !(($l6 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN));
if ($t31) { break 5; }
do {
if (($addr = $l0 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t32;
$l52 = ($l57 + $l56) & 0xFFFFFFFF;
$t33 = __loadI32((($l52 + 224) & 0xFFFFFFFF));
$l58 = $t33;
$t34 = ($l58 > $l50);
if ($t34) { break 1; }
$t35 = __loadI32((($l52 + 228) & 0xFFFFFFFF));
$t36 = ($t35 > $l50);
if ($t36) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = !(($l8 ^ \PHP_INT_MIN) < ($t37 ^ \PHP_INT_MIN));
if ($t38) { break 7; }
do {
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t40 = __loadF64((((($t39 + $l51) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF));
$t41 = __loadF64((($l52 + 216) & 0xFFFFFFFF));
$l59 = (int)(($l58 === $l50));
$t42 = __loadF64((((($l57 + (($l59) ? 168 : 208)) & 0xFFFFFFFF) + $l56) & 0xFFFFFFFF));
$l60 = $t42;
$l61 = ($t40 - $t41) - $l60;
$t43 = (((int)(($l61 >= (0.0)))) === 0);
if ($t43) { break 1; }
$t44 = ($l61 != (0.0));
if ($t44) { break 2; }
} while (false);
$l61 = 0.0;
} while (false);
$l9 = (\is_int($v64 = $l8 - $l58) ? $v64 : __sub64($l8, $l58));
$t45 = (($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t45) { break 8; }
do {
do {
$t46 = __loadI64((($l52 + 144) & 0xFFFFFFFF));
$t47 = !(($l9 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN));
if ($t47) { break 1; }
$t48 = __loadI32((($l52 + 136) & 0xFFFFFFFF));
$t49 = __loadI64((($t48 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t49;
break 2;
} while (false);
$l9 = 0;
$t50 = ($l58 !== $l50);
if ($t50) { break 1; }
$t51 = __loadI64((($l52 + 176) & 0xFFFFFFFF));
$l9 = $t51;
} while (false);
$t52 = __loadF64((($l52 + 104) & 0xFFFFFFFF));
$t53 = __loadF64((($l52 + 120) & 0xFFFFFFFF));
$t54 = __loadF64((($l52 + 160) & 0xFFFFFFFF));
$t55 = __loadF64((($l52 + 184) & 0xFFFFFFFF));
$t56 = __loadF64((($l52 + 192) & 0xFFFFFFFF));
$t57 = __loadI328U((($l52 + 232) & 0xFFFFFFFF));
$t58 = __loadI328U((($l52 + 233) & 0xFFFFFFFF));
$l58 = $t58;
$t59 = __loadF64((($l52 + 200) & 0xFFFFFFFF));
$t60 = __loadI328U((($l52 + 234) & 0xFFFFFFFF));
F797::run($l0, $l52, $t52, $t53, $t54, $l50, $l60, $l61, $l9, $t55, $t56, $t57, $l58, $l59 | $l58, $l58, $t59, $t60, 1, 0, 0.0, 0.0);
if (($addr = $l0 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t61;
$t62 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t62) { break 9; }
if (($addr = $l0 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t63;
do {
if (($addr = $l0 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
__storeI64($l7 + 824, 0);
__storeI64($l7 + 816, $l9);
__storeI32($l7 + 812, 0);
__storeI32($l7 + 808, $l52);
F795::run(($l7 + 808) & 0xFFFFFFFF, $l9, $l9, 1045736429);
if (($addr = $l7 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t66;
if (($addr = $l7 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t67;
if (($addr = $l7 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3016, $t68);
__storeI64($l0 + 3008, $l9);
__storeI32($l0 + 3004, 0);
__storeI32($l0 + 3000, $l52);
} while (false);
__storeI32((((($l52 + $l56) & 0xFFFFFFFF) + 228) & 0xFFFFFFFF), $l55);
} while (false);
$l56 = ($l56 + 4294967056) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
continue 1;
}
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t69;
} while (false);
$t70 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t70) { break 6; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t71;
F755::run(($l7 + 776) & 0xFFFFFFFF, ($l52 + $l51) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 !== 0);
if ($t73) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t74;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t75;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t76);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 592) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t77;
__storeI64($l56, 0);
$l56 = ($l52 + 600) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t78;
__storeI64($l56, 0);
$l52 = ($l52 + 608) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t79;
__storeI64($l52, 0);
__storeI64($l7 + 768, $l48);
__storeI64($l7 + 760, $l9);
__storeI64($l7 + 752, $l6);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t80;
$t81 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t81) { break 7; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t82;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = ($t83 !== 0);
if ($t84) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t85;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t86;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t87);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 784) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = $t88;
__storeI64($l56, 0);
$l56 = ($l52 + 792) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t89;
__storeI64($l56, 0);
$l52 = ($l52 + 800) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t90;
__storeI64($l52, 0);
do {
$t91 = ($l63 === 0);
if ($t91) { break 1; }
$l6 = $l63;
$l52 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t92 = ($l6 === 0);
if ($t92) { break 2; }
do {
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t94;
$l9 = $l58;
$t95 = !(($l9 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN));
if ($t95) { break 1; }
F1158::run(($l7 + 808) & 0xFFFFFFFF, $l28, $l9);
if (($addr = $l7 + 838) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l7 + 1376) & 0xFFFFFFFF, $l28, $t96);
if (($addr = $l7 + 1386) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F2325::run(($l7 + 72) & 0xFFFFFFFF, $l28, $t97);
if (($addr = $l7 + 1384) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t99 = __loadF32($l7 + 1376);
$t100 = __loadF32($l7 + 816);
if (($addr = $l7 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1388) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t105 = F126::run($l3, $l28, $t98, ($l52 + 8) & 0xFFFFFFFF, $t99, $l45, $t100, $t101, $t102, $t103, $t104, 0, 0, 0);
$l57 = $t105;
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t106;
$t107 = !(($l9 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t107) { break 1; }
$l49 = $l57;
$t108 = !(($l49 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t108) { break 1; }
F1158::run(($l7 + 808) & 0xFFFFFFFF, $l28, $l49);
$l48 = (($l9 >> 9) & 36028797018963967);
if (($addr = $l0 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t109;
$t110 = !(($l48 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t110) { break 11; }
$l9 = $l9 & 511;
if (($addr = $l0 + 1896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t111;
if (($addr = $l7 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l65 = $t112;
do {
if (($addr = $l0 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = ($t113 !== 0);
if ($t114) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l49);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l56);
F106::run(($l7 + 1480) & 0xFFFFFFFF, $l49, $l49, 3830956009);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t115;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t116;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1912, $t117);
__storeI64($l0 + 1904, $l49);
__storeI32($l0 + 1900, 0);
__storeI32($l0 + 1896, $l56);
} while (false);
$l56 = ($l56 + (__mul32((($l48 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l56 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t118;
$t119 = !(($l9 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t119) { break 12; }
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t120;
do {
if (($addr = $l56 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 !== 0);
if ($t122) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l48);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l55);
F107::run(($l7 + 1480) & 0xFFFFFFFF, $l48, $l48, 3830956009);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t123;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t124;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 16, $t125);
__storeI64($l56 + 8, $l48);
__storeI32($l56 + 4, 0);
__storeI32($l56, $l55);
} while (false);
$l59 = ((($l9 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
__storeI32((((($l55 + $l59) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l65);
if (($addr = $l56 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t126;
$t127 = !(($l9 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t127) { break 13; }
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t128;
if (($addr = $l7 + 836) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l65 = $t129;
do {
if (($addr = $l56 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = ($t130 !== 0);
if ($t131) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l48);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l55);
F107::run(($l7 + 1480) & 0xFFFFFFFF, $l48, $l48, 3830956009);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t132;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t133;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 16, $t134);
__storeI64($l56 + 8, $l48);
__storeI32($l56 + 4, 0);
__storeI32($l56, $l55);
} while (false);
__storeI3216((((($l55 + $l59) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF), $l65);
if (($addr = $l56 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t135;
$t136 = !(($l9 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t136) { break 14; }
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t137;
if (($addr = $l7 + 828) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l65 = $t138;
do {
if (($addr = $l56 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 !== 0);
if ($t140) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l48);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l55);
F107::run(($l7 + 1480) & 0xFFFFFFFF, $l48, $l48, 3830956009);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t141;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t142;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 16, $t143);
__storeI64($l56 + 8, $l48);
__storeI32($l56 + 4, 0);
__storeI32($l56, $l55);
} while (false);
__storeI32((((($l55 + $l59) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l65);
if (($addr = $l56 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t144;
$t145 = !(($l9 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t145) { break 15; }
$t146 = __loadF32($l7 + 820);
$l66 = $t146;
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t147;
do {
if (($addr = $l56 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = ($t148 !== 0);
if ($t149) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l48);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l55);
F107::run(($l7 + 1480) & 0xFFFFFFFF, $l48, $l48, 3830956009);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t150;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t151;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 16, $t152);
__storeI64($l56 + 8, $l9);
__storeI32($l56 + 4, 0);
__storeI32($l56, $l55);
} while (false);
__storeF32((((($l55 + $l59) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF), $l66);
if (($addr = $l0 + 1992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t154;
F1160::run(($l7 + 808) & 0xFFFFFFFF, (($l9 === 0)) ? 1298688 : $t153, $l9, $l57);
do {
do {
if (($addr = $l7 + 808) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t155 = \ord($__bloodpdfEngineM[$addr]);
$t156 = ($t155 !== 1);
if ($t156) { break 1; }
if (($addr = $l7 + 812) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 816) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F2331::run($l27, $l58, $t157, $t158);
break 2;
} while (false);
F2332::run($l27, $l58);
} while (false);
if (($addr = $l0 + 2040) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t160;
F1160::run(($l7 + 1480) & 0xFFFFFFFF, (($l9 === 0)) ? 1298688 : $t159, $l9, $l57);
do {
if (($addr = $l7 + 1480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$t162 = ($t161 !== 1);
if ($t162) { break 1; }
if (($addr = $l7 + 1484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1488) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F2331::run($l26, $l58, $t163, $t164);
break 2;
} while (false);
F2332::run($l26, $l58);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1392::run($l62, $l63, $l64);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t165;
$t166 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t166) { break 13; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t167;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 !== 0);
if ($t169) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t170;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t171;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t172);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 736) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t173;
__storeI64($l56, 0);
$l56 = ($l52 + 744) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t174;
__storeI64($l56, 0);
$l52 = ($l52 + 752) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t175;
__storeI64($l52, 0);
__storeI64($l7 + 744, $l48);
__storeI64($l7 + 736, $l9);
__storeI64($l7 + 728, $l6);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t176;
$t177 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t177) { break 14; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t178;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t180 = ($t179 !== 0);
if ($t180) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t181;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t182;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t183);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 760) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l67 = $t184;
__storeI64($l56, 0);
$l56 = ($l52 + 768) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t185;
__storeI64($l56, 0);
$l52 = ($l52 + 776) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t186;
__storeI64($l52, 0);
$l58 = 0;
$l56 = 0;
do {
if (($addr = $l7 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t187;
$l55 = (int)(($l63 === 0));
$t188 = $l55;
if ($t188) { break 1; }
if (($addr = $l7 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t191;
$t192 = F396::run($t189, $l63, $l24, (($l6 === 0)) ? 1298688 : $t190, $l6, 0);
$l56 = $t192;
} while (false);
do {
if (($addr = $l0 + 3224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t193;
$t194 = ($l52 === 4294967295);
if ($t194) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t196 = !(($l52 ^ \PHP_INT_MIN) < ($t195 ^ \PHP_INT_MIN));
if ($t196) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t198 = F2009::run(($t197 + ((($l52 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l58 = $t198;
} while (false);
$l59 = 0;
do {
$t199 = $l47;
if ($t199) { break 1; }
$l59 = 1;
if (($addr = $l0 + 3261) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$t201 = ($l56 | ($l58 | $t200)) & 1;
if ($t201) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t203 = !(($l8 ^ \PHP_INT_MIN) < ($t202 ^ \PHP_INT_MIN));
if ($t203) { break 16; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l65 = ($t204 + $l51) & 0xFFFFFFFF;
if (($addr = $l65 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t205;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t206 = ($l6 === $l48);
if ($t206) { break 2; }
$l49 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l65 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = ($t207 + (__mul32((($l6 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t208 = __loadI64((($l56 + 304) & 0xFFFFFFFF));
$l6 = (\is_int($v64 = $t208 + 1) ? $v64 : __add64($t208, 1));
$l52 = 456;
$l57 = ($l56 + 296) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = ($l52 + 472) & 0xFFFFFFFF;
do {
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t209 = (((int)(($l6 === 0))) === 0);
if ($t209) { break 1; }
$l6 = $l49;
continue 3;
} while (false);
if (($addr = $l57) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = ($t210 + $l52) & 0xFFFFFFFF;
$l52 = $l58;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t211;
$t212 = __loadI64((($l56 + 4294967288) & 0xFFFFFFFF));
$t213 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t212) === 0);
if ($t213) { continue 1; }
break 4;
}
break;
}
} while (false);
$l59 = 1;
if (($addr = $l7 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t215;
$l52 = (($l6 === 0)) ? 1298688 : $t214;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t217;
$t218 = F396::run($l52, $l6, $l24, (($l9 === 0)) ? 1298688 : $t216, $l9, 0);
$t219 = $t218 & 1;
if ($t219) { break 1; }
$t220 = F2333::run($l52, $l6, $l28, 0);
$l59 = $t220;
} while (false);
F452::run($l23, 0);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t222 = !(($l8 ^ \PHP_INT_MIN) < ($t221 ^ \PHP_INT_MIN));
if ($t222) { break 16; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t223;
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t224;
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t225;
$l56 = ($l52 + $l51) & 0xFFFFFFFF;
if (($addr = $l56 + 916) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t226 = \ord($__bloodpdfEngineM[$addr]);
$t227 = $t226;
if ($t227) { break 1; }
do {
$t228 = ($l2 === 0);
if ($t228) { break 1; }
if (($addr = $l0 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t229 = \ord($__bloodpdfEngineM[$addr]);
$l57 = ((int)(($l8 !== 0))) & $t229;
if (($addr = $l56 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t230;
if (($addr = $l56 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l60 = $t231;
__storeI64($l7 + 1768, 0);
__storeI64($l7 + 1760, 0);
__storeI64($l7 + 1752, 0);
__storeI64($l7 + 1720, 0);
__storeI64($l7 + 1728, 0);
__storeI64($l7 + 1736, 0);
$l6 = $l2;
$l52 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t232 = ($l6 === 0);
if ($t232) { break 2; }
F109::run(($l7 + 1584) & 0xFFFFFFFF, $l52, $l28, $l25);
do {
$t233 = ($l57 === 0);
if ($t233) { break 1; }
F765::run(($l7 + 1584) & 0xFFFFFFFF, $l28);
} while (false);
F556::run(($l7 + 1584) & 0xFFFFFFFF, $l60, $l61, $l28, $l25);
do {
do {
if (($addr = $l7 + 1676) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t234;
$t235 = ($l56 === 4294967295);
if ($t235) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t237 = !(($l56 ^ \PHP_INT_MIN) < ($t236 ^ \PHP_INT_MIN));
if ($t237) { break 1; }
$l58 = ($l7 + 1720) & 0xFFFFFFFF;
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t239 = __loadI32((((($t238 + ((($l56 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$t240 = ($t239 !== 2294967296);
if ($t240) { break 2; }
} while (false);
$l58 = ($l7 + 1752) & 0xFFFFFFFF;
} while (false);
F406::run($l58, ($l7 + 1584) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l7 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t241;
$t242 = ($l48 === 0);
if ($t242) { break 1; }
if (($addr = $l7 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t243;
if (($addr = $l7 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t244;
if (($addr = $l7 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t245;
if (($addr = $l7 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t246;
F78::run(($l7 + 48) & 0xFFFFFFFF, 0, 0, 0, 104, __add64(((\is_int($v64 = $l49 + $l48) ? $v64 : __add64($l49, $l48))), $l64), 0, 2727007945);
__storeI64($l7 + 1696, 0);
__storeI32($l7 + 1692, 0);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1704, $t247);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l7 + 1688, $t248);
if (($addr = $l7 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t249;
$l6 = $l48;
if (($addr = $l7 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t250;
$l52 = $l58;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t251 = ($l6 === 0);
if ($t251) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 808) & 0xFFFFFFFF, $l52, 104);
$t252 = F74::run(($l7 + 1688) & 0xFFFFFFFF, 104, 2727007945);
__copy($__bloodpdfEngineM, $t252, ($l7 + 808) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t253 = __loadI64(0 + 1298456);
$l6 = $t253;
$l73 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l73 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l73 + 1) ? $v64 : __add64($l73, 1)))) | ($l6 & -4294967296));
F153::run($l58, ($l58) ? ((($l72 === 0)) ? $l48 : 0) : $l48, $l72);
__storeI6432(0 + 1298456, $l6);
$l6 = $l49;
$l52 = $l56;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t254 = ($l6 === 0);
if ($t254) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 1480) & 0xFFFFFFFF, $l52, 104);
do {
$t255 = ($l9 !== 0);
if ($t255) { break 1; }
F329::run(($l7 + 1480) & 0xFFFFFFFF);
} while (false);
$t256 = F74::run(($l7 + 1688) & 0xFFFFFFFF, 104, 2727007945);
__copy($__bloodpdfEngineM, $t256, ($l7 + 1480) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t257 = __loadI64(0 + 1298456);
$l6 = $t257;
$l48 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l48 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1)))) | ($l6 & -4294967296));
F153::run($l56, ($l56) ? ((($l9 === 0)) ? $l49 : 0) : $l49, $l9);
__storeI6432(0 + 1298456, $l6);
if (($addr = $l7 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t258;
$l6 = $l64;
if (($addr = $l7 + 1720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t259;
$l52 = $l56;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t260 = ($l6 === 0);
if ($t260) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 1376) & 0xFFFFFFFF, $l52, 104);
$t261 = F74::run(($l7 + 1688) & 0xFFFFFFFF, 104, 2727007945);
__copy($__bloodpdfEngineM, $t261, ($l7 + 1376) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t262 = __loadI64(0 + 1298456);
$l6 = $t262;
$l48 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l48 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1)))) | ($l6 & -4294967296));
F153::run($l56, ($l56) ? ((($l9 === 0)) ? $l64 : 0) : $l64, $l9);
__storeI6432(0 + 1298456, $l6);
F153::run(0, 0, 0);
if (($addr = $l7 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 768, $t263);
if (($addr = $l7 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 760, $t264);
if (($addr = $l7 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 752, $t265);
break 2;
} while (false);
if (($addr = $l7 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t266, 0, $t267);
if (($addr = $l7 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t268;
if (($addr = $l7 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t269;
$l6 = $l48;
if (($addr = $l7 + 1720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t270;
$l52 = $l56;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t271 = ($l6 === 0);
if ($t271) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 808) & 0xFFFFFFFF, $l52, 104);
$t272 = F74::run(($l7 + 752) & 0xFFFFFFFF, 104, 2727007945);
__copy($__bloodpdfEngineM, $t272, ($l7 + 808) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t273 = __loadI64(0 + 1298456);
$l6 = $t273;
$l49 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l49 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1)))) | ($l6 & -4294967296));
F153::run($l56, ($l56) ? ((($l9 === 0)) ? $l48 : 0) : $l48, $l9);
__storeI6432(0 + 1298456, $l6);
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t275 = !(($l8 ^ \PHP_INT_MIN) < ($t274 ^ \PHP_INT_MIN));
if ($t275) { break 18; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t276;
} while (false);
$t277 = __loadF64((((($l52 + $l51) & 0xFFFFFFFF) + 808) & 0xFFFFFFFF));
$l61 = $t277;
do {
$t278 = F1590::run($l61);
$l60 = $l61 - $t278;
$t279 = (((int)(((\abs($l60)) > (1.0E-5)))) === 0);
if ($t279) { break 1; }
$l61 = -$l60;
$l6 = 0;
$l52 = 0;
if (($addr = $l7 + 756) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t280;
if (($addr = $l7 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t281;
if (($addr = $l7 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t282;
if (($addr = $l7 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t283;
$l9 = $l48;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t284 = ($l48 === $l6);
if ($t284) { break 2; }
$t285 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t285) { break 21; }
do {
$t286 = ($l49 !== 0);
if ($t286) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l9);
$l58 = 0;
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l56);
F474::run(($l7 + 1480) & 0xFFFFFFFF, $l9, $l9, 1895740777);
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t287;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t288;
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t289;
} while (false);
F556::run(($l56 + $l52) & 0xFFFFFFFF, $l61, 0.0, $l28, $l25);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l7 + 768, $l49);
__storeI64($l7 + 760, $l9);
__storeI32($l7 + 752, $l56);
__storeI32($l7 + 756, $l58);
if (($addr = $l7 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 776, $t290 - $l60);
} while (false);
do {
$t291 = (($l59 & 1) === 0);
if ($t291) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t293 = !(($l8 ^ \PHP_INT_MIN) < ($t292 ^ \PHP_INT_MIN));
if ($t293) { break 20; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t298;
F2334::run($l23, ($t294 + $l51) & 0xFFFFFFFF, $l20, $t295, $t296, $l24, (($l6 === 0)) ? 1298688 : $t297, $l6);
F330::run($l23, ($l7 + 752) & 0xFFFFFFFF, $l24, $l19, $l28, $l25, $l3, $l4, $l5, ($l7 + 776) & 0xFFFFFFFF);
do {
do {
$t299 = $l55;
if ($t299) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t301 = !(($l8 ^ \PHP_INT_MIN) < ($t300 ^ \PHP_INT_MIN));
if ($t301) { break 23; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2335::run($l23, ($t302 + $l51) & 0xFFFFFFFF, ($l7 + 728) & 0xFFFFFFFF, (($l68 === 0)) ? 1298688 : $l67, $l68, $l24, $l19, $l28, $l25, $l3, $l4, $l5);
$t303 = ($l69 === 0);
if ($t303) { break 2; }
F85::run($l67);
break 2;
} while (false);
do {
$t304 = ($l69 === 0);
if ($t304) { break 1; }
F85::run($l67);
} while (false);
if (($addr = $l7 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t305, 0, $t306);
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t308 = !(($l8 ^ \PHP_INT_MIN) < ($t307 ^ \PHP_INT_MIN));
if ($t308) { break 22; }
F1409::run($l23);
F2336::run($l0, $l4, $l5);
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30 + 16, 0);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t309;
__storeI64($l23, 0);
if (($addr = $l23 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t310;
__storeI64($l23 + 8, 0);
if (($addr = $l23 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t311;
__storeI64($l23 + 16, 0);
__storeI64($l7 + 408, $l48);
__storeI64($l7 + 400, $l9);
__storeI64($l7 + 392, $l6);
if (($addr = $l0 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t312;
$t313 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t313) { break 23; }
if (($addr = $l0 + 2832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t314;
do {
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t316 = ($t315 !== 0);
if ($t316) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F450::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t317;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t318;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2848, $t319);
__storeI64($l0 + 2840, $l6);
__storeI32($l0 + 2836, 0);
__storeI32($l0 + 2832, $l52);
} while (false);
do {
$l52 = ($l52 + ((($l50 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t320 = \ord($__bloodpdfEngineM[$addr]);
$t321 = ($t320 !== 1);
if ($t321) { break 1; }
F2337::run($l52);
} while (false);
__storeI328($l52, 1);
if (($addr = $l7 + 421) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 1, $t322);
if (($addr = $l7 + 429) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 9, $t323);
if (($addr = $l7 + 437) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 17, $t324);
if (($addr = $l7 + 444) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 24, $t325);
__fill($__bloodpdfEngineM, ($l52 + 32) & 0xFFFFFFFF, 0, 48);
__storeI64($l52 + 104, 0);
__storeI64($l52 + 112, 0);
__storeI64($l52 + 120, 0);
__storeI3216($l52 + 164, 0);
__storeI328($l52 + 160, 0);
__storeI64($l52 + 152, 1);
__storeI64($l52 + 144, 0);
__storeF64($l52 + 136, $l53);
__storeF64($l52 + 128, $l54);
if (($addr = $l7 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 96, $t326);
if (($addr = $l7 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 88, $t327);
if (($addr = $l7 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 80, $t328);
break 26;
} while (false);
do {
do {
$l74 = (int)(($l46 === 0));
$t329 = $l74;
if ($t329) { break 1; }
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t330;
$t331 = (((int)(($l6 === 0))) === 0);
if ($t331) { break 2; }
break 25;
} while (false);
F462::run($l0, $l3);
break 24;
} while (false);
if (($addr = $l0 + 2880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t332;
do {
if (($addr = $l0 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t334 = ($t333 !== 0);
if ($t334) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F757::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t335;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t336;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2896, $t337);
__storeI64($l0 + 2888, $l6);
__storeI32($l0 + 2884, 0);
__storeI32($l0 + 2880, $l52);
} while (false);
$t338 = F70::run($l3);
__storeI32($l0 + 656, $t338);
$t339 = F100::run(($l52 + 280) & 0xFFFFFFFF);
$l75 = $t339;
__storeI328($l52 + 273, 0);
__storeI32($l52 + 264, $l75);
if (($addr = $l0 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t340 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l52 + 864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t341 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l52 + 272, ($t340 | $t341) & 1);
do {
if (($addr = $l52 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t343 = ($t342 === 0);
if ($t343) { break 1; }
__storeI64($l52 + 56, 0);
} while (false);
__storeI64($l52 + 8, 0);
__storeI64($l52, 4607182418800017408);
__storeI64($l52 + 16, 0);
__storeI64($l52 + 32, 0);
__storeI64($l52 + 24, 4607182418800017408);
__storeI64($l52 + 40, 0);
do {
if (($addr = $l52 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t345 = ($t344 === 0);
if ($t345) { break 1; }
__storeI64($l52 + 248, 0);
} while (false);
F721::run($l22);
__fill($__bloodpdfEngineM, $l22, 0, 59);
if (($addr = $l0 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t347 = ($t346 === 0);
if ($t347) { break 24; }
__storeI64($l0 + 640, 0);
break 24;
} while (false);
F48::run(947870388, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(522868214, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(522868214, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(522868214, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(522868214, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915478004, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915478004, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915478004, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915478004, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915478004, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 261);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 302);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 357);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l75 = 0;
} while (false);
do {
do {
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t349 = !(($l8 ^ \PHP_INT_MIN) < ($t348 ^ \PHP_INT_MIN));
if ($t349) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t354;
F2334::run($l23, ($t350 + $l51) & 0xFFFFFFFF, $l20, $t351, $t352, $l24, (($l6 === 0)) ? 1298688 : $t353, $l6);
if (($addr = $l7 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l76 = $t356;
$l52 = (($l76 === 0)) ? 1298688 : $t355;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t358;
$t359 = F1703::run($l52, $l76, $l24, (($l6 === 0)) ? 1298688 : $t357, $l6, 0);
$t360 = $t359 & 1;
if ($t360) { break 2; }
__storeI64($l44, 0);
__storeI64($l44 + 8, 0);
__storeI32($l44 + 16, 0);
__storeI64($l7 + 456, 0);
__storeI64($l7 + 464, 0);
__storeI64($l7 + 472, 0);
__storeI64($l7 + 480, -4436860832214679552);
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t362;
$t363 = F1704::run($l52, $l76, $l24, (($l6 === 0)) ? 1298688 : $t361, $l6, $l28, $l3, ($l7 + 456) & 0xFFFFFFFF, 0);
$l52 = $t363;
if (($addr = $l7 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1705::run($t364, $t365);
$t366 = $l52 & 1;
if ($t366) { break 2; }
$l77 = (\is_int($v64 = $l76 + -1) ? $v64 : __add64($l76, -1));
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t367 = !(($l49 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN));
if ($t367) { break 1; }
do {
do {
if (($addr = $l7 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $t368;
$t369 = !(($l49 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t369) { break 1; }
if (($addr = $l7 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t370;
$l58 = ($l49 & 0xFFFFFFFF);
$l80 = (($l58 * 104) & 0xFFFFFFFF);
$l52 = ($l79 + $l80) & 0xFFFFFFFF;
$t371 = F2338::run($l52, $l24);
$t372 = (($t371 & 1) === 0);
if ($t372) { break 2; }
$l9 = (\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1));
$l48 = (\is_int($v64 = $l78 + -1) ? $v64 : __add64($l78, -1));
$l57 = ($l52 + 206) & 0xFFFFFFFF;
if (($addr = $l52 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t373;
$l46 = $l49;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l56 = $l57;
$l6 = $l9;
do {
$l64 = $l46;
$t374 = ($l64 !== $l77);
if ($t374) { break 1; }
$l64 = $l77;
$l46 = $l76;
break 7;
} while (false);
$t375 = ($l64 === $l48);
if ($t375) { break 2; }
$t376 = __loadF64((($l79 + ((($l58 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24);
$l60 = $t376;
do {
do {
do {
$l46 = (\is_int($v64 = $l64 + 1) ? $v64 : __add64($l64, 1));
$l58 = ($l46 & 0xFFFFFFFF);
$l52 = ($l79 + ((($l58 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l59 = ($l52 + 102) & 0xFFFFFFFF;
if (($addr = $l59) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t377 = \ord($__bloodpdfEngineM[$addr]);
$t378 = ($t377 !== 10);
if ($t378) { break 1; }
if (($addr = $l52 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t380 = ($t379 !== 4294967295);
if ($t380) { break 1; }
if (($addr = $l52 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t382 = $t381;
if ($t382) { break 1; }
if (($addr = $l52 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = ($l79 + (__mul32((($l64 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l62 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t385 = ($t383 !== $t384);
if ($t385) { break 1; }
if (($addr = $l52 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t386;
if (($addr = $l62 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t388 = ($l9 !== $t387);
if ($t388) { break 1; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l57 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t389 = ($l9 === 0);
if ($t389) { break 3; }
if (($addr = $l52 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = ($t390 + $l57) & 0xFFFFFFFF;
$t391 = __loadI328U((($l55 + 18) & 0xFFFFFFFF));
$t392 = ($t391 !== 11);
if ($t392) { break 2; }
$t393 = __loadI64((($l55 + 4294967252) & 0xFFFFFFFF));
$t394 = ($t393 !== 0);
if ($t394) { break 2; }
$t395 = __loadI32((($l55 + 8) & 0xFFFFFFFF));
$t396 = ($t395 !== 4294967295);
if ($t396) { break 2; }
if (($addr = $l62 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l65 = ($t397 + $l57) & 0xFFFFFFFF;
$l57 = ($l57 + 104) & 0xFFFFFFFF;
if (($addr = $l55) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l65) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t400 = ($t398 === $t399);
if ($t400) { continue 1; }
break;
}
} while (false);
$t401 = F2338::run($l52, $l24);
$t402 = (($t401 & 1) === 0);
if ($t402) { break 2; }
} while (false);
$l60 = $l61 + $l60;
$l9 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l57 = ($l56 + 104) & 0xFFFFFFFF;
if (($addr = $l52 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t403;
$t404 = ($l61 >= ($l60 + (-0.01)));
if ($t404) { continue 2; }
} while (false);
break;
}
if (($addr = $l59) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t405 = \ord($__bloodpdfEngineM[$addr]);
$t406 = ($t405 !== 10);
if ($t406) { break 5; }
$l9 = ((($l6 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN))) ? $l76 : $l6;
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN))) ? $l78 : $l6;
$l48 = ((($l76 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN))) ? $l46 : $l76;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t407 = ($l9 === $l46);
if ($t407) { break 1; }
$t408 = ($l6 === $l46);
if ($t408) { break 2; }
if (($addr = $l56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t409 = \ord($__bloodpdfEngineM[$addr]);
$t410 = (((($t409 + 4294967289) & 0xFFFFFFFF) & 255) <= 3);
if ($t410) { break 3; }
$l48 = $l46;
} while (false);
F2339::run($l0, ($l7 + 752) & 0xFFFFFFFF, $l49, $l48, $l54, $l53, $l3, $l4, $l5, ($l7 + 776) & 0xFFFFFFFF);
$l49 = $l48;
continue 9;
} while (false);
F48::run(947870388, 568);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l56 = ($l56 + 104) & 0xFFFFFFFF;
$l46 = (\is_int($v64 = $l46 + 1) ? $v64 : __add64($l46, 1));
continue 1;
}
} while (false);
F48::run(947870388, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 474);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t411 = __loadI328U((($l52 + 102) & 0xFFFFFFFF));
$l55 = $t411;
$t412 = $l55;
if ($t412 === 0) { break 1; } elseif ($t412 === 1) { break 5; } elseif ($t412 === 2) { break 5; } elseif ($t412 === 3) { break 1; } elseif ($t412 === 4) { break 5; } elseif ($t412 === 5) { break 5; } elseif ($t412 === 6) { break 5; } elseif ($t412 === 7) { break 2; } elseif ($t412 === 8) { break 2; } elseif ($t412 === 9) { break 2; } elseif ($t412 === 10) { break 2; } else { break 5; }
} while (false);
$t413 = __loadI32((($l52 + 92) & 0xFFFFFFFF));
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t415;
$l59 = (($l9 === 0)) ? 1298688 : $t414;
$t416 = F1975::run($t413, $l59, $l9);
$t417 = $t416 & 1;
if ($t417) { break 4; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l52 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t419;
$t420 = !(($l56 ^ \PHP_INT_MIN) < ($t418 ^ \PHP_INT_MIN));
if ($t420) { break 2; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = ($t421 + ((($l56 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t422 = F2340::run($l56);
$t423 = (($t422 & 1) === 0);
if ($t423) { break 4; }
$t424 = __loadI328U((($l56 + 3027) & 0xFFFFFFFF));
$t425 = $t424;
if ($t425) { break 4; }
if (($addr = $l56 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t427 = ($t426 > (0.0));
if ($t427) { break 4; }
if (($addr = $l56 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t429 = ($t428 > (0.0));
if ($t429) { break 4; }
if (($addr = $l56 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t431 = ($t430 > (0.0));
if ($t431) { break 4; }
if (($addr = $l56 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t433 = ($t432 > (0.0));
if ($t433) { break 4; }
$t434 = F152::run($l56);
$t435 = $t434 & 1;
if ($t435) { break 4; }
$l57 = ($l52 + 40) & 0xFFFFFFFF;
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t436 + 1) ? $v64 : __add64($t436, 1));
$l58 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t437 = ($l6 === 0);
if ($t437) { break 6; }
do {
$t438 = __loadI32((($l52 + 32) & 0xFFFFFFFF));
$l56 = ($t438 + $l58) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t439 = \ord($__bloodpdfEngineM[$addr]);
$t440 = ($t439 !== 3);
if ($t440) { break 1; }
$t441 = __loadI64((($l56 + 4294967234) & 0xFFFFFFFF));
$t442 = ($t441 !== 0);
if ($t442) { break 1; }
$t443 = __loadI32((($l56 + 4294967278) & 0xFFFFFFFF));
if (($addr = $l0 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t445 = ($t443 !== $t444);
if ($t445) { break 1; }
$l58 = ($l58 + 104) & 0xFFFFFFFF;
$t446 = __loadI32((($l56 + 4294967286) & 0xFFFFFFFF));
$t447 = F1975::run($t446, $l59, $l9);
$t448 = (($t447 & 1) === 0);
if ($t448) { continue 2; }
} while (false);
break;
}
$t449 = ((($l55 + 4294967289) & 0xFFFFFFFF) > 3);
if ($t449) { break 4; }
} while (false);
$l48 = (\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1));
$l9 = $l49;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = $l48;
$t450 = ($l76 !== $l6);
if ($t450) { break 1; }
$l6 = $l76;
break 3;
} while (false);
$t451 = !(($l6 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t451) { break 4; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
do {
$t452 = __loadI328U((($l52 + 206) & 0xFFFFFFFF));
$t453 = (((($t452 + 4294967289) & 0xFFFFFFFF) & 255) <= 3);
if ($t453) { break 1; }
$l6 = $l9;
break 3;
} while (false);
$l48 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
$t454 = F2338::run($l52, $l24);
$t455 = (($t454 & 1) === 0);
if ($t455) { continue 1; }
break;
}
} while (false);
F2339::run($l0, ($l7 + 752) & 0xFFFFFFFF, $l49, $l6, $l54, $l53, $l3, $l4, $l5, ($l7 + 776) & 0xFFFFFFFF);
$l49 = $l6;
continue 9;
} while (false);
F48::run(197464832, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F632::run(($l7 + 808) & 0xFFFFFFFF, 0, 0);
do {
if (($addr = $l7 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t457 = (((int)(($t456 === 0))) === 0);
if ($t457) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l78);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l79);
F474::run(($l7 + 1480) & 0xFFFFFFFF, $l78, $l78, 1895740777);
__storeI32($l7 + 756, 0);
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 768, $t458);
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 760, $t459);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t460;
__storeI32($l7 + 752, $l79);
} while (false);
$l52 = ($l79 + $l80) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 624) & 0xFFFFFFFF, $l52, 104);
__copy($__bloodpdfEngineM, $l52, ($l7 + 808) & 0xFFFFFFFF, 104);
F756::run($l23, ($l7 + 624) & 0xFFFFFFFF, $l24, $l19, $l28, $l25, $l3, $l4, $l5, ($l7 + 776) & 0xFFFFFFFF);
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t462 = (($t461 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN));
if ($t462) { break 2; }
F2336::run($l0, $l4, $l5);
F2328::run($l0, $l54, $l53);
break 2;
} while (false);
do {
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t464 = ($t463 === 0);
if ($t464) { break 1; }
F2328::run($l0, $l54, $l53);
} while (false);
F2327::run($l0, $l52, $l54, $l53, $l3, ($l7 + 776) & 0xFFFFFFFF);
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t465;
$l6 = 0;
$l56 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t466 = ($l9 === $l6);
if ($t466) { break 2; }
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t468 = !(($l6 ^ \PHP_INT_MIN) < ($t467 ^ \PHP_INT_MIN));
if ($t468) { break 4; }
$t469 = __loadI32((($l52 + 32) & 0xFFFFFFFF));
F2327::run($l0, ($t469 + $l56) & 0xFFFFFFFF, $l54, $l53, $l3, ($l7 + 776) & 0xFFFFFFFF);
$l56 = ($l56 + 104) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l7 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t471 = ($t470 !== 0);
if ($t471) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l78);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l79);
F474::run(($l7 + 1480) & 0xFFFFFFFF, $l78, $l78, 1895740777);
__storeI32($l7 + 756, 0);
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 768, $t472);
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 760, $t473);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t474;
__storeI32($l7 + 752, $l79);
} while (false);
$l52 = ($l79 + $l80) & 0xFFFFFFFF;
$l56 = ($l52 + 32) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = ($l52 + 40) & 0xFFFFFFFF;
if (($addr = $l58) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = ($l52 + 48) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t475, $t476, $t477);
__storeI64($l52, 0);
__storeI64($l58, 0);
__storeI64($l56, 0);
} while (false);
$l49 = (\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1));
continue 4;
} while (false);
F48::run(947870388, 662);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l7 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t478, $t479, $t480);
if (($addr = $l7 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t481;
break 5;
} while (false);
do {
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t483 = ($t482 === 0);
if ($t483) { break 1; }
F2328::run($l0, $l54, $l53);
} while (false);
$l73 = ((($l78 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l49 : $l78;
$l72 = ((($l49 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN))) ? $l46 : $l49;
$l63 = 0;
$l9 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t484 = ($l9 !== $l72);
if ($t484) { break 1; }
$l81 = (\is_int($v64 = $l72 - $l49) ? $v64 : __sub64($l72, $l49));
$l82 = (\is_int($v64 = $l73 - $l49) ? $v64 : __sub64($l73, $l49));
$l58 = ((($l79 + $l80) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l48 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t485 = ($l48 !== $l63);
if ($t485) { break 1; }
$l6 = $l49;
break 3;
} while (false);
$l83 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
$l56 = __mul32((($l48 & 0xFFFFFFFF)), 104);
$l6 = $l81;
$l9 = $l82;
$l52 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t486 = (((int)(($l6 === 0))) === 0);
if ($t486) { break 1; }
$l48 = $l83;
continue 3;
} while (false);
$t487 = ($l9 === 0);
if ($t487) { break 4; }
do {
$t488 = __loadI64((($l52 + 8) & 0xFFFFFFFF));
$t489 = !(($l48 ^ \PHP_INT_MIN) < ($t488 ^ \PHP_INT_MIN));
if ($t489) { break 1; }
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2327::run($l0, ($t490 + $l56) & 0xFFFFFFFF, $l54, $l53, $l3, ($l7 + 776) & 0xFFFFFFFF);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t491 = ($l6 === $l72);
if ($t491) { break 1; }
do {
$t492 = ($l6 === $l73);
if ($t492) { break 1; }
$l9 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
__fill($__bloodpdfEngineM, ($l7 + 1480) & 0xFFFFFFFF, 0, 37);
__fill($__bloodpdfEngineM, ($l7 + 1376) & 0xFFFFFFFF, 0, 37);
$l55 = ($l79 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t493 = __loadI64((($l55 + 40) & 0xFFFFFFFF));
$l6 = $t493;
$l56 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t494 = ($l6 === 0);
if ($t494) { break 4; }
do {
$t495 = __loadI32((($l55 + 32) & 0xFFFFFFFF));
$l52 = ($t495 + $l56) & 0xFFFFFFFF;
$t496 = __loadF64((($l52 + 4294967228) & 0xFFFFFFFF));
$l61 = $t496;
$t497 = ($l61 <= (0.0));
if ($t497) { break 1; }
$t498 = __loadF64((($l52 + 4294967236) & 0xFFFFFFFF));
$l84 = $t498;
$t499 = ($l84 <= (0.0));
if ($t499) { break 1; }
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t501;
$t502 = !(($l58 ^ \PHP_INT_MIN) < ($t500 ^ \PHP_INT_MIN));
if ($t502) { break 1; }
$t503 = __loadF64((($l52 + 4294967220) & 0xFFFFFFFF));
$l85 = $t503;
$t504 = __loadF64((($l52 + 4294967212) & 0xFFFFFFFF));
$l60 = $t504;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = ($t505 + ((($l58 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1851::run(($l7 + 1832) & 0xFFFFFFFF, ($l52 + 2696) & 0xFFFFFFFF);
F1851::run(($l7 + 1816) & 0xFFFFFFFF, ($l52 + 2712) & 0xFFFFFFFF);
F1851::run(($l7 + 1800) & 0xFFFFFFFF, ($l52 + 2728) & 0xFFFFFFFF);
F1851::run(($l7 + 1784) & 0xFFFFFFFF, ($l52 + 2744) & 0xFFFFFFFF);
$l57 = 0;
$l58 = 0;
do {
if (($addr = $l7 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $t506;
$l47 = (int)(($l86 > (0.0)));
$t507 = ($l47 === 0);
if ($t507) { break 1; }
$l58 = 0;
if (($addr = $l7 + 1844) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t508 = \ord($__bloodpdfEngineM[$addr]);
$t509 = (($t508 & 255) !== 2);
if ($t509) { break 1; }
if (($addr = $l7 + 1843) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t510 = \ord($__bloodpdfEngineM[$addr]);
$l58 = (int)(($t510 !== 0));
} while (false);
do {
if (($addr = $l7 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t511;
$l88 = (int)(($l87 > (0.0)));
$t512 = ($l88 === 0);
if ($t512) { break 1; }
if (($addr = $l7 + 1812) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t513 = \ord($__bloodpdfEngineM[$addr]);
$t514 = (($t513 & 255) !== 2);
if ($t514) { break 1; }
if (($addr = $l7 + 1811) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t515 = \ord($__bloodpdfEngineM[$addr]);
$l57 = (int)(($t515 !== 0));
} while (false);
$l59 = 0;
$l52 = 0;
do {
if (($addr = $l7 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t516;
$l65 = (int)(($l89 > (0.0)));
$t517 = ($l65 === 0);
if ($t517) { break 1; }
$l52 = 0;
if (($addr = $l7 + 1796) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t518 = \ord($__bloodpdfEngineM[$addr]);
$t519 = (($t518 & 255) !== 2);
if ($t519) { break 1; }
if (($addr = $l7 + 1795) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t520 = \ord($__bloodpdfEngineM[$addr]);
$l52 = (int)(($t520 !== 0));
} while (false);
do {
if (($addr = $l7 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l90 = $t521;
$l62 = (int)(($l90 > (0.0)));
$t522 = ($l62 === 0);
if ($t522) { break 1; }
if (($addr = $l7 + 1828) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t523 = \ord($__bloodpdfEngineM[$addr]);
$t524 = (($t523 & 255) !== 2);
if ($t524) { break 1; }
if (($addr = $l7 + 1827) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t525 = \ord($__bloodpdfEngineM[$addr]);
$l59 = (int)(($t525 !== 0));
} while (false);
do {
$t526 = ($l58 | $l57) | $l52;
if ($t526) { break 1; }
$t527 = ($l59 === 0);
if ($t527) { break 3; }
} while (false);
$l61 = $l60 + $l61;
$l91 = $l60 + ($l89 * (-0.5));
$t528 = F1590::run(($l65) ? $l91 : $l60);
$l60 = $t528;
do {
do {
$t529 = ($l62 === 0);
if ($t529) { break 1; }
$t530 = F1590::run($l61 + ($l90 * (-0.5)));
$l92 = $l90 + $t530;
break 2;
} while (false);
$t531 = F1590::run($l61);
$l92 = $t531;
} while (false);
do {
$t532 = ($l58 === 0);
if ($t532) { break 1; }
$t533 = F1590::run($l85 + ($l86 * (-0.5)));
F2104::run($l0, ($l7 + 1480) & 0xFFFFFFFF, $l60, $t533, $l92, $l86, $l43, $l53);
} while (false);
do {
$t534 = ($l57 === 0);
if ($t534) { break 1; }
$t535 = F1590::run(($l85 + $l84) + ($l87 * (-0.5)));
F2104::run($l0, ($l7 + 1376) & 0xFFFFFFFF, $l60, $t535, $l92, $l87, $l42, $l53);
} while (false);
$t536 = (($l52 | $l59) !== 1);
if ($t536) { break 2; }
$l84 = $l85 + $l84;
$t537 = F1590::run(($l47) ? ($l85 + ($l86 * (-0.5))) : $l85);
$l60 = $t537;
do {
do {
$t538 = ($l88 === 0);
if ($t538) { break 1; }
$t539 = F1590::run($l84 + ($l87 * (-0.5)));
$l85 = $l87 + $t539;
break 2;
} while (false);
$t540 = F1590::run($l84);
$l85 = $t540;
} while (false);
$l85 = $l85 - $l60;
$t541 = (((int)(($l85 > (0.0)))) === 0);
if ($t541) { break 2; }
do {
$t542 = ($l52 === 0);
if ($t542) { break 1; }
__storeF64($l7 + 1744, $l85);
__storeF64($l7 + 1736, $l89);
__storeF64($l7 + 1728, $l60);
$t543 = F1590::run($l91);
__storeF64($l7 + 1720, $t543);
F2102::run($l0, ($l7 + 1720) & 0xFFFFFFFF, $l41, $l53);
} while (false);
$t544 = ($l59 === 0);
if ($t544) { break 2; }
__storeF64($l7 + 1712, $l85);
__storeF64($l7 + 1704, $l90);
__storeF64($l7 + 1696, $l60);
$t545 = F1590::run($l61 + ($l90 * (-0.5)));
__storeF64($l7 + 1688, $t545);
F2102::run($l0, ($l7 + 1688) & 0xFFFFFFFF, $l40, $l53);
break 2;
} while (false);
F48::run(2043122376, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l56 = ($l56 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(2043122376, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l56 = ($l80 + 32) & 0xFFFFFFFF;
if (($addr = $l7 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t546;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t547 = (($l64 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t547) { break 2; }
$t548 = !(($l49 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t548) { break 3; }
do {
$t549 = ($l6 !== 0);
if ($t549) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l78);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l79);
F474::run(($l7 + 1480) & 0xFFFFFFFF, $l78, $l78, 1895740777);
__storeI32($l7 + 756, 0);
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t550;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $t551;
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t552;
} while (false);
$l52 = ($l79 + $l56) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l52 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l52 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t553, $t554, $t555);
__storeI64($l52 + 16, 0);
__storeI64($l52 + 8, 0);
__storeI64($l52, 0);
$l49 = (\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1));
$l56 = ($l56 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l7 + 768, $l6);
__storeI64($l7 + 760, $l78);
__storeI32($l7 + 752, $l79);
$l49 = $l46;
continue 7;
} while (false);
F48::run(947870388, 609);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2105::run($l0, ($l7 + 1480) & 0xFFFFFFFF, $l53);
F2105::run($l0, ($l7 + 1376) & 0xFFFFFFFF, $l53);
$l6 = $l9;
continue 1;
}
} while (false);
F48::run(2043122376, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t556 = ($l9 === $l73);
if ($t556) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = ($l79 + (__mul32((($l9 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l57 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t558;
$t559 = !(($l52 ^ \PHP_INT_MIN) < ($t557 ^ \PHP_INT_MIN));
if ($t559) { break 2; }
if (($addr = $l57 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t560;
$l56 = (int)((($l63 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = ($t561 + ((($l52 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t562 = __loadI328U((($l52 + 3027) & 0xFFFFFFFF));
$t563 = ($t562 === 0);
if ($t563) { break 1; }
F1549::run(($l7 + 1752) & 0xFFFFFFFF, $l57);
F2102::run($l0, ($l7 + 1752) & 0xFFFFFFFF, ($l52 + 3024) & 0xFFFFFFFF, $l53);
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l63 = ($l56) ? $l6 : $l63;
$l52 = 0;
__fill($__bloodpdfEngineM, ($l7 + 808) & 0xFFFFFFFF, 0, 37);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t564 = ($l6 === 0);
if ($t564) { break 5; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l57 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = ($t566 + $l52) & 0xFFFFFFFF;
$t567 = __loadI32((($l58 + 84) & 0xFFFFFFFF));
$l56 = $t567;
$t568 = !(($l56 ^ \PHP_INT_MIN) < ($t565 ^ \PHP_INT_MIN));
if ($t568) { break 4; }
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = ($t569 + ((($l56 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t570 = __loadI328U((($l56 + 3027) & 0xFFFFFFFF));
$t571 = ($t570 === 0);
if ($t571) { break 1; }
F1549::run(($l7 + 1480) & 0xFFFFFFFF, $l58);
if (($addr = $l7 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t572;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2104::run($l0, ($l7 + 808) & 0xFFFFFFFF, $l61, $t573, $l61 + $t574, $t575, ($l56 + 3024) & 0xFFFFFFFF, $l53);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(2043122376, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2043122376, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2043122376, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2105::run($l0, ($l7 + 808) & 0xFFFFFFFF, $l53);
continue 1;
}
break;
}
} while (false);
F48::run(947870388, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F330::run($l23, ($l7 + 752) & 0xFFFFFFFF, $l24, $l19, $l28, $l25, $l3, $l4, $l5, ($l7 + 776) & 0xFFFFFFFF);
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
do {
do {
do {
$t576 = ($l63 === 0);
if ($t576) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t578 = !(($l8 ^ \PHP_INT_MIN) < ($t577 ^ \PHP_INT_MIN));
if ($t578) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2335::run($l23, ($t579 + $l51) & 0xFFFFFFFF, ($l7 + 728) & 0xFFFFFFFF, (($l68 === 0)) ? 1298688 : $l67, $l68, $l24, $l19, $l28, $l25, $l3, $l4, $l5);
$t580 = ($l69 === 0);
if ($t580) { break 2; }
F85::run($l67);
break 2;
} while (false);
do {
$t581 = ($l69 === 0);
if ($t581) { break 1; }
F85::run($l67);
} while (false);
if (($addr = $l7 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t582 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t582, 0, $t583);
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t585 = !(($l8 ^ \PHP_INT_MIN) < ($t584 ^ \PHP_INT_MIN));
if ($t585) { break 2; }
F1409::run($l23);
F2336::run($l0, $l4, $l5);
F2328::run($l0, $l54, $l53);
do {
do {
do {
do {
$t586 = $l74;
if ($t586) { break 1; }
F451::run(0, 0, 0);
if (($addr = $l0 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t587 + 1) ? $v64 : __add64($t587, 1));
if (($addr = $l0 + 2784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = ($t588 + 60) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t589 = ($l6 === 0);
if ($t589) { break 3; }
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t590;
$l52 = ($l52 + 64) & 0xFFFFFFFF;
$t591 = ($l56 !== $l50);
if ($t591) { continue 1; }
break;
}
$l52 = 1;
break 3;
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t593 = (($l8 ^ \PHP_INT_MIN) < ($t592 ^ \PHP_INT_MIN));
if ($t593) { break 3; }
F48::run(947870388, 987);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 3262) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t594 = \ord($__bloodpdfEngineM[$addr]);
$l52 = $t594;
} while (false);
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t595;
$t596 = ($l6 === 0);
if ($t596) { break 15; }
__storeI3216($l7 + 453, 257);
__storeI328($l7 + 455, $l52 & 1);
if (($addr = $l0 + 3260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t597 = \ord($__bloodpdfEngineM[$addr]);
$l58 = $t597;
__storeI328($l7 + 452, $l58);
if (($addr = $l0 + 2880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t598;
do {
if (($addr = $l0 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t600 = ($t599 !== 0);
if ($t600) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F757::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t601;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t602;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2896, $t603);
__storeI64($l0 + 2888, $l6);
__storeI32($l0 + 2884, 0);
__storeI32($l0 + 2880, $l52);
} while (false);
F1119::run($l22, $l21);
F1125::run($l52);
do {
if (($addr = $l52 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t604 = \ord($__bloodpdfEngineM[$addr]);
$t605 = ($t604 !== 1);
if ($t605) { break 1; }
if (($addr = $l52 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t606;
__storeI64($l52 + 48, 0);
if (($addr = $l52 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t607;
__storeI64($l52 + 56, 0);
if (($addr = $l52 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t608;
__storeI64($l52 + 64, 0);
__storeI64($l7 + 824, $l48);
__storeI64($l7 + 816, $l9);
__storeI64($l7 + 808, $l6);
$l56 = ($l52 + 664) & 0xFFFFFFFF;
do {
if (($addr = $l52 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t610 = ($t609 === 0);
if ($t610) { break 1; }
$t611 = __loadI6432U($l56);
F85::run($t611);
} while (false);
if (($addr = $l7 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 16, $t612);
if (($addr = $l7 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 8, $t613);
if (($addr = $l7 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56, $t614);
__storeI328($l52 + 864, 1);
} while (false);
if (($addr = $l0 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t616;
$l56 = (($l6 === 0)) ? 1298688 : $t615;
do {
do {
$t617 = (($l58 & 1) === 0);
if ($t617) { break 1; }
F2184::run($l56, $l6, 0, ($l52 + 280) & 0xFFFFFFFF);
if (($addr = $l52 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t618;
if (($addr = $l52 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t619;
__storeI64($l52 + 304, 0);
if (($addr = $l52 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t620;
__storeI64($l52 + 312, 0);
if (($addr = $l52 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t621;
__storeI64($l52 + 320, 0);
F2265::run(($l7 + 612) & 0xFFFFFFFF, $l52, $l75, 1, $l54, $l53, (($l6 === 0)) ? 1298688 : $l56, $l6, 1298688, 0, ($l7 + 452) & 0xFFFFFFFF, 1298688, 0);
do {
if (($addr = $l52 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t623 = ($t622 === 0);
if ($t623) { break 1; }
$t624 = __loadI6432U((($l52 + 304) & 0xFFFFFFFF));
F85::run($t624);
} while (false);
__storeI64($l52 + 320, $l9);
__storeI64($l52 + 312, $l6);
__storeI32($l52 + 308, $l58);
__storeI32($l52 + 304, $l56);
break 2;
} while (false);
F2265::run(($l7 + 612) & 0xFFFFFFFF, $l52, $l75, 1, $l54, $l53, $l56, $l6, 1298688, 0, ($l7 + 452) & 0xFFFFFFFF, 1298688, 0);
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t625;
$t626 = !(($l8 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t626) { break 4; }
if (($addr = $l7 + 620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l88 = $t627;
if (($addr = $l7 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l67 = $t628;
if (($addr = $l7 + 612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l80 = $t629;
if (($addr = $l0 + 2344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = ($t630 + 911) & 0xFFFFFFFF;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = $t631;
$l55 = ($l62 + $l51) & 0xFFFFFFFF;
$t632 = __loadI328U((($l55 + 916) & 0xFFFFFFFF));
$l79 = $t632;
if (($addr = $l0 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t633;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t634 = ($l9 !== $l6);
if ($t634) { break 1; }
$l6 = $l9;
break 3;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t635 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t635;
$l52 = ($l52 + 920) & 0xFFFFFFFF;
$t636 = ($l56 !== 1);
if ($t636) { continue 1; }
break;
}
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
} while (false);
$l65 = ($l55 + 568) & 0xFFFFFFFF;
$l58 = (int)(($l8 === 0));
do {
do {
$t637 = (($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t637) { break 1; }
if (($addr = $l55 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t638;
if (($addr = $l55 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = (int)(($l6 < -6917529027641081856));
$l48 = ($l52) ? (((($l6 >> 56) & 255)) & 31) : $t639;
$l57 = ($l48 & 0xFFFFFFFF);
if (($addr = $l55 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = ($l52) ? $l65 : $t640;
if (($addr = $l0 + 2928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t641;
if (($addr = $l0 + 2936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t642;
$l6 = 0;
$l47 = $l50 & 1;
$l74 = $l79 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t643 = ($l49 === $l6);
if ($t643) { break 2; }
do {
$t644 = __loadI64((($l52 + 16) & 0xFFFFFFFF));
$l9 = $t644;
$t645 = __loadI64((($l52 + 8) & 0xFFFFFFFF));
$l56 = (int)(($l9 < -6917529027641081856));
$t646 = ((($l56) ? (((($l9 >> 56) & 255)) & 31) : $t645) !== $l48);
if ($t646) { break 1; }
do {
$t647 = ($l48 === 0);
if ($t647) { break 1; }
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t649 = F21::run(($l56) ? $l52 : $t648, $l59, $l57);
$t650 = $t649;
if ($t650) { break 2; }
} while (false);
$t651 = __loadI328U((($l52 + 24) & 0xFFFFFFFF));
$t652 = ($l58 ^ $t651) & 1;
if ($t652) { break 1; }
$t653 = __loadI328U((($l52 + 25) & 0xFFFFFFFF));
$t654 = ($l47 === $t653);
if ($t654) { break 1; }
$t655 = __loadI328U((($l52 + 26) & 0xFFFFFFFF));
$t656 = ($l74 === $t655);
if ($t656) { break 4; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l52 = ($l52 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l52 = ($l50 ^ 4294967295) & 1;
if (($addr = $l0 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t657;
__copy($__bloodpdfEngineM, ($l7 + 808) & 0xFFFFFFFF, $l55, 568);
F2341::run(($l7 + 808) & 0xFFFFFFFF);
$t658 = F74::run($l18, 568, 3031297277);
__copy($__bloodpdfEngineM, $t658, ($l7 + 808) & 0xFFFFFFFF, 568);
if (($addr = $l65 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t659;
__storeI64($l7 + 1496, $l9);
if (($addr = $l65 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1488, $t660);
if (($addr = $l65) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1480, $t661);
do {
do {
$t662 = ($l9 > 0);
if ($t662) { break 1; }
$t663 = ($l9 !== -5764607523034234880);
if ($t663) { break 2; }
} while (false);
F73::run(($l7 + 1480) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 1506, $l79);
__storeI328($l7 + 1505, $l52);
__storeI328($l7 + 1504, $l58);
$t664 = F68::run($l17, 32, 3031297277);
$l52 = $t664;
if (($addr = $l7 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t665 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 24, $t665);
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 16, $t666);
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 8, $t667);
if (($addr = $l7 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52, $t668);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t669;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = $t670;
} while (false);
$t671 = !(($l8 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t671) { break 5; }
$l52 = ($l62 + $l51) & 0xFFFFFFFF;
if (($addr = $l52 + 916) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t672 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t672;
if (($addr = $l52 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t673;
if (($addr = $l52 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l60 = $t674;
if (($addr = $l52 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l85 = $t675;
if (($addr = $l52 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $t676;
if (($addr = $l52 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t677;
if (($addr = $l52 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $t678;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t680 = ($t679 !== 0);
if ($t680) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l63);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l62);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l63, $l63, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = $t681;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t682;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t683);
__storeI64($l0 + 2648, $l9);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l62);
} while (false);
$l52 = ($l62 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 632) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 240, $t684);
$l58 = ($l52 + 624) & 0xFFFFFFFF;
if (($addr = $l58) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 232, $t685);
$l52 = ($l52 + 616) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 224, $t686);
__storeI64($l52, 0);
__storeI64($l58, 0);
__storeI64($l56, 0);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t687;
$t688 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t688) { break 6; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t689;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t691 = ($t690 !== 0);
if ($t691) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l9);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l9, $l9, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t692;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t693;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t694);
__storeI64($l0 + 2648, $l9);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 640) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t695;
__storeI64($l56, 0);
$l56 = ($l52 + 648) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t696;
__storeI64($l56, 0);
$l52 = ($l52 + 656) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t697;
__storeI64($l52, 0);
__storeI64($l39 + 16, $l49);
__storeI64($l39 + 8, $l48);
__storeI64($l39, $l9);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t698;
$t699 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t699) { break 7; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t700;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t702 = ($t701 !== 0);
if ($t702) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l9);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l9, $l9, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t703 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t703;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t704;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t705);
__storeI64($l0 + 2648, $l9);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 664) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t706;
__storeI64($l56, 0);
$l56 = ($l52 + 672) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t707;
__storeI64($l56, 0);
$l52 = ($l52 + 680) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t708;
__storeI64($l52, 0);
__storeI64($l38 + 16, $l49);
__storeI64($l38 + 8, $l48);
__storeI64($l38, $l9);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t709;
$t710 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t710) { break 8; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t711;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t713 = ($t712 !== 0);
if ($t713) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l9);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l9, $l9, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t714;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t715;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t716 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t716);
__storeI64($l0 + 2648, $l9);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 688) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t717 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t717;
__storeI64($l56, 0);
$l56 = ($l52 + 696) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t718;
__storeI64($l56, 0);
$l52 = ($l52 + 704) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t719 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t719;
__storeI64($l52, 0);
__storeI64($l37 + 16, $l49);
__storeI64($l37 + 8, $l48);
__storeI64($l37, $l9);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t720 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t720;
$t721 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t721) { break 9; }
$l56 = ($l50 + 1) & 0xFFFFFFFF;
$l58 = ($l6 & 0xFFFFFFFF);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t722 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t722;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t724 = ($t723 !== 0);
if ($t724) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l9);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l9, $l9, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t725;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t726 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t726;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t727 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t727);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l59 = ($l52 + 728) & 0xFFFFFFFF;
if (($addr = $l59) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t728 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 16, $t728);
$l55 = ($l52 + 720) & 0xFFFFFFFF;
if (($addr = $l55) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 8, $t729);
$l52 = ($l52 + 712) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36, $t730);
__storeI64($l52, 0);
__storeI64($l55, 0);
__storeI64($l59, 0);
__fill($__bloodpdfEngineM, $l32, 0, 48);
$t731 = F74::run($l16, 248, 1895740777);
$l52 = $t731;
__copy($__bloodpdfEngineM, $l52, ($l7 + 224) & 0xFFFFFFFF, 168);
__storeI328($l52 + 246, $l57);
__storeI3216($l52 + 244, $l58);
__storeI32($l52 + 240, $l56);
__storeI32($l52 + 236, $l67);
__storeI32($l52 + 232, $l80);
__storeF64($l52 + 224, $l61);
__storeF64($l52 + 216, $l60);
__storeF64($l52 + 208, $l85);
__storeF64($l52 + 200, $l84);
__storeF64($l52 + 192, $l87);
__storeF64($l52 + 184, $l86);
__storeF64($l52 + 176, $l53);
__storeF64($l52 + 168, $l54);
do {
$t732 = ($l88 === 0);
if ($t732) { break 1; }
$t733 = F74::run($l15, 16, 1895740777);
$l52 = $t733;
__storeI32($l52 + 12, $l88);
__storeI32($l52 + 8, $l50);
__storeF64($l52, $l53);
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t734;
$t735 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t735) { break 10; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t736;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t737 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t738 = ($t737 !== 0);
if ($t738) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F559::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t739;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t740 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t740;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t741);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l52);
} while (false);
$l52 = ($l52 + $l51) & 0xFFFFFFFF;
$l56 = ($l52 + 320) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = ($l52 + 328) & 0xFFFFFFFF;
if (($addr = $l58) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = ($l52 + 336) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F250::run($t742, $t743, $t744);
__storeI64($l52, 0);
__storeI64($l58, 0);
__storeI64($l56, 0);
break 15;
} while (false);
$l52 = 1;
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t745 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t746 = __loadI64((((($t745 + $l51) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF));
$t747 = (((int)(($t746 === 0))) === 0);
if ($t747) { break 1; }
$t748 = F346::run($l14);
$l52 = $t748;
} while (false);
if (($addr = $l0 + 3260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t749 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t749;
__storeI64($l7 + 1480, 0);
__storeI64($l7 + 1488, 0);
__storeI64($l7 + 1496, 0);
F1119::run($l22, $l21);
if (($addr = $l0 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t751;
$l58 = (int)(($l9 === 0));
$l56 = ($l58) ? 1298688 : $t750;
$t752 = ($l57 !== 1);
if ($t752) { break 10; }
do {
$t753 = (($l52 & 1) === 0);
if ($t753) { break 1; }
do {
if (($addr = $l0 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t755 = ($t754 === 0);
if ($t755) { break 1; }
__storeI64($l0 + 520, 0);
} while (false);
$t756 = F74::run($l12, 1, 604229689);
__storeI328($t756, 120);
$t757 = F74::run($l12, 1, 604229689);
__storeI328($t757, 156);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t758;
__storeI64($l12, 0);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t759;
__storeI64($l12 + 8, 0);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t760 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t760;
__storeI64($l12 + 16, 0);
__storeI32($l7 + 1760, 0);
__storeI64($l7 + 1752, 0);
__storeI64($l7 + 1848, $l6);
__storeI64($l7 + 1856, $l48);
__storeI64($l7 + 1864, $l49);
do {
$t761 = (($l9 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t761) { break 1; }
F464::run(($l7 + 1848) & 0xFFFFFFFF, __add64(((($l9 >> 1) & 9223372036854775807)), 64));
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t762 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t762) { break 2; }
$l48 = (\is_int($v64 = $l6 + 64000) ? $v64 : __add64($l6, 64000));
$l48 = ((($l48 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l48 : $l9;
F2342::run(($l56 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l48 - $l6) ? $v64 : __sub64($l48, $l6)), 0, ($l7 + 1752) & 0xFFFFFFFF, $l13, ($l7 + 1848) & 0xFFFFFFFF);
$l6 = $l48;
continue 1;
}
} while (false);
F370::run(($l7 + 1752) & 0xFFFFFFFF, ($l7 + 1848) & 0xFFFFFFFF);
break 14;
} while (false);
$t763 = ($l58 === 0);
if ($t763) { break 12; }
break 13;
} while (false);
F1575::run(($l7 + 1376) & 0xFFFFFFFF, $l56, $l9, $l13);
$l49 = 1;
$l55 = 0;
$l58 = 0;
$l59 = 0;
break 13;
} while (false);
F48::run(947870388, 777);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 795);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 953);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 959);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 934);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(947870388, 974);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1576::run(($l7 + 1376) & 0xFFFFFFFF, $l56, $l9);
$l49 = 1;
$l58 = 0;
$l59 = 0;
$l55 = 0;
break 3;
} while (false);
$t764 = F74::run(($l7 + 1848) & 0xFFFFFFFF, 1, 604229689);
__storeI328($t764, 0);
$t765 = F74::run(($l7 + 1848) & 0xFFFFFFFF, 1, 604229689);
$l52 = ($l9 & 0xFFFFFFFF);
__storeI328($t765, $l52);
$t766 = F74::run(($l7 + 1848) & 0xFFFFFFFF, 1, 604229689);
__storeI328($t766, 0);
$t767 = F74::run(($l7 + 1848) & 0xFFFFFFFF, 1, 604229689);
__storeI328($t767, $l52 ^ 4294967295);
$l58 = 255;
$l6 = $l9;
$l52 = $l56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t768 = F74::run(($l7 + 1848) & 0xFFFFFFFF, 1, 604229689);
__storeI328($t768, $l58);
$t769 = ($l6 === 0);
if ($t769) { break 2; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
if (($addr = $l52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t770 = \ord($__bloodpdfEngineM[$addr]);
$l58 = $t770;
$l52 = ($l52 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t771 = F466::run(1, 0, $l56, $l9);
$l49 = $t771;
do {
do {
if (($addr = $l7 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t772;
$t773 = ($l6 !== 0);
if ($t773) { break 1; }
__storeI64($l7 + 824, 0);
__storeI64($l7 + 816, 0);
__storeI64($l7 + 808, 0);
break 2;
} while (false);
$t774 = F267::run($l6, 1, 604229689);
$l9 = $t774;
__storeI64($l7 + 824, $l6);
__storeI64($l7 + 816, $l6);
__storeI32($l7 + 812, 0);
__storeI6432($l7 + 808, $l9);
F2034::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 808) & 0xFFFFFFFF);
if (($addr = $l7 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t776 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t777 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1637::run($t775, $t776, $t777, $l6);
} while (false);
do {
if (($addr = $l0 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t779 = ($t778 === 0);
if ($t779) { break 1; }
$t780 = __loadI6432U($l12);
F85::run($t780);
} while (false);
if (($addr = $l7 + 1864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t781);
if (($addr = $l7 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t782);
if (($addr = $l7 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t783);
if (($addr = $l7 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t784;
__storeI64($l7 + 1480, $l6);
if (($addr = $l7 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t785;
__storeI64($l7 + 1488, $l9);
if (($addr = $l7 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t786;
__storeI64($l7 + 1496, $l48);
__storeI64($l7 + 1392, $l48);
__storeI64($l7 + 1384, $l9);
__storeI64($l7 + 1376, $l6);
if (($addr = $l7 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t787;
if (($addr = $l7 + 1760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t788 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = $t788;
__storeI328($l7 + 1754, 0);
__storeI3216($l7 + 1752, 0);
$l55 = 1;
} while (false);
do {
do {
if (($addr = $l0 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t789;
$t790 = (((int)(($l6 === 0))) === 0);
if ($t790) { break 1; }
$l9 = 0;
$l52 = 0;
break 2;
} while (false);
F78::run(($l7 + 8) & 0xFFFFFFFF, 0, 0, 0, 4, $l6, 0, 2075100867);
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t791;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t792;
} while (false);
__storeI64($l7 + 824, $l9);
__storeI64($l7 + 816, 0);
__storeI32($l7 + 812, 0);
__storeI32($l7 + 808, $l52);
$l52 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t793 = ($l6 === 0);
if ($t793) { break 2; }
if (($addr = $l0 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t794 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t795 = __loadI32((((($t794 + $l52) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF));
$l56 = $t795;
$t796 = F74::run(($l7 + 808) & 0xFFFFFFFF, 4, 2075100867);
__storeI32($t796, $l56);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l52 = ($l52 + 6) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l31, 0);
__storeI64($l31 + 8, 0);
__storeI64($l31 + 16, 0);
if (($addr = $l7 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t797 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t797);
if (($addr = $l7 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t798);
if (($addr = $l7 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 16, $t799);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t800;
__storeI64($l11, 0);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t801;
__storeI64($l11 + 8, 0);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t802;
__storeI64($l11 + 16, 0);
__storeI64($l7 + 528, $l48);
__storeI64($l7 + 520, $l9);
__storeI64($l7 + 512, $l6);
if (($addr = $l7 + 1754) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t803 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l7 + 120, $t803);
if (($addr = $l7 + 1752) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 118, $t804);
if (($addr = $l7 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 16, $t805);
if (($addr = $l7 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 8, $t806);
if (($addr = $l7 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34, $t807);
__copy($__bloodpdfEngineM, $l33, ($l7 + 512) & 0xFFFFFFFF, 96);
if (($addr = $l0 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t808;
$t809 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t809) { break 2; }
if (($addr = $l0 + 2832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t810 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t810;
do {
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t811 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t812 = ($t811 !== 0);
if ($t812) { break 1; }
__storeI64($l7 + 1496, 0);
__storeI64($l7 + 1488, $l6);
__storeI32($l7 + 1484, 0);
__storeI32($l7 + 1480, $l52);
F450::run(($l7 + 1480) & 0xFFFFFFFF, $l6, $l6, 1895740777);
if (($addr = $l7 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t813 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t813;
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t814 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t814;
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2848, $t815);
__storeI64($l0 + 2840, $l6);
__storeI32($l0 + 2836, 0);
__storeI32($l0 + 2832, $l52);
} while (false);
do {
$l52 = ($l52 + ((($l50 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t816 = \ord($__bloodpdfEngineM[$addr]);
$t817 = ($t816 !== 1);
if ($t817) { break 1; }
F2337::run($l52);
} while (false);
__storeI328($l52, 1);
__copy($__bloodpdfEngineM, ($l52 + 1) & 0xFFFFFFFF, ($l7 + 121) & 0xFFFFFFFF, 103);
__storeI64($l52 + 120, 0);
__storeI64($l52 + 112, 0);
__storeI64($l52 + 104, 0);
__storeI328($l52 + 160, $l55);
__storeI64($l52 + 152, $l49);
__storeI32($l52 + 148, $l59);
__storeI32($l52 + 144, $l58);
__storeF64($l52 + 136, $l53);
__storeF64($l52 + 128, $l54);
__storeI328($l52 + 165, $l57);
__storeI328($l52 + 164, 1);
if (($addr = $l7 + 118) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l52 + 161, $t818);
if (($addr = $l7 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t819 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l52 + 163, $t819);
} while (false);
F761::run($l28, $l71);
F458::run($l25, $l70);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
__storeI64($l0 + 3192, $l8);
continue 2;
} while (false);
break;
}
F48::run(947870388, 1013);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 1872) & 0xFFFFFFFF;
}
}
