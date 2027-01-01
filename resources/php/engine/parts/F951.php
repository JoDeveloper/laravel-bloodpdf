<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F951 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0.0;
$l40 = ($__bloodpdfEngineG0 - 2704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l40;
$l41 = 0;
__storeI64($l40 + 2072, 0);
__storeI64($l40 + 2064, 0);
__storeI64($l40 + 2056, 0);
__storeI64($l40 + 2048, 0);
$l42 = $l25 & 1;
$l43 = $l24 & 1;
$l44 = $l22 & 1;
$l45 = $l21 & 1;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1;
$l48 = ($l40 + 304) & 0xFFFFFFFF;
$l49 = ($l40 + 800) & 0xFFFFFFFF;
$l50 = ($l40 + 872) & 0xFFFFFFFF;
$l51 = ($l40 + 856) & 0xFFFFFFFF;
$l52 = ($l40 + 840) & 0xFFFFFFFF;
$l53 = ($l40 + 824) & 0xFFFFFFFF;
$l54 = ($l40 + 608) & 0xFFFFFFFF;
$l55 = ($l40 + 488) & 0xFFFFFFFF;
$l56 = ($l40 + 656) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l41 !== $l47);
if ($t2) { break 1; }
$l57 = 0;
break 3;
} while (false);
$l58 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l59 = ($l46 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l59 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = (\is_int($v64 = $t3 + 1) ? $v64 : __add64($t3, 1));
$l61 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l57 = ($l61 + 28) & 0xFFFFFFFF;
do {
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$t4 = (((int)(($l60 === 0))) === 0);
if ($t4) { break 1; }
$l41 = $l58;
continue 3;
} while (false);
if (($addr = $l59) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = ($t5 + $l61) & 0xFFFFFFFF;
$l61 = $l57;
if (($addr = $l62) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 < 2);
if ($t7) { continue 1; }
break;
}
break;
}
$l57 = (int)((($l41 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)));
} while (false);
do {
do {
do {
do {
do {
$l62 = (int)(($l5 === 0));
$t8 = ($l62 === 0);
if ($t8) { break 1; }
$l63 = 0.0;
break 2;
} while (false);
$l61 = $l4;
do {
$t9 = (($l22 & 1) === 0);
if ($t9) { break 1; }
$l60 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t10 = (($l7 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t10) { break 4; }
$t11 = !(($l60 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
$l61 = ($l4 + (((($l60 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t12;
} while (false);
do {
if (($addr = $l3 + 37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$l61 = 0;
$l60 = 0;
do {
$t15 = ($l47 === 0);
if ($t15) { break 1; }
F78::run(($l40 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
if (($addr = $l40 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t16;
if (($addr = $l40 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t17;
} while (false);
__storeI64($l40 + 2696, $l60);
__storeI64($l40 + 2688, 0);
__storeI32($l40 + 2684, 0);
__storeI32($l40 + 2680, $l61);
$l61 = ($l46 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t18 = ($l47 !== 0);
if ($t18) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1155::run($t19, $t20, $t21);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
__storeI64($l40 + 1352, 0);
__storeF64($l40 + 1344, $l34);
__storeI64($l40 + 1336, 0);
__storeF64($l40 + 1328, $l63);
if (($addr = $l3 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F145::run($l0, $t22, ($l40 + 1328) & 0xFFFFFFFF, $t23, 0, 0, 0, ($l40 + 2680) & 0xFFFFFFFF);
break 6;
} while (false);
$l57 = 0;
do {
if (($addr = $l61) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = $t24;
$t25 = ($l62 === 4294967295);
if ($t25) { break 1; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = !(($l62 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI32((($t28 + (($l62 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l57 = $t29;
} while (false);
__storeI64($l40 + 1112, 0);
__storeI64($l40 + 1104, 0);
__storeI64($l40 + 1096, 0);
__storeI64($l40 + 1384, 0);
__storeF64($l40 + 1376, $l34);
__storeI64($l40 + 1368, 0);
__storeF64($l40 + 1360, $l63);
F145::run(($l40 + 992) & 0xFFFFFFFF, 10, ($l40 + 1360) & 0xFFFFFFFF, $l57, 0, 0, 0, ($l40 + 1096) & 0xFFFFFFFF);
$l47 = (\is_int($v64 = $l47 + -1) ? $v64 : __add64($l47, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
F113::run(($l40 + 2680) & 0xFFFFFFFF, ($l40 + 992) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
do {
$t30 = (($l23 & 1) === 0);
if ($t30) { break 1; }
if (($addr = $l3 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = ($t31 !== 8);
if ($t32) { break 1; }
$t33 = (($l47 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN));
if ($t33) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t35;
$t36 = !(($l57 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN));
if ($t36) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t38 = __loadI32((((($t37 + ((($l57 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3024) & 0xFFFFFFFF));
$l59 = $t38;
$l61 = 0;
$l60 = 0;
do {
$t39 = $l62;
if ($t39) { break 1; }
F78::run(($l40 + 200) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 378967519);
if (($addr = $l40 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t40;
if (($addr = $l40 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t41;
} while (false);
__storeI64($l40 + 2672, $l60);
__storeI64($l40 + 2664, 0);
__storeI32($l40 + 2660, 0);
__storeI32($l40 + 2656, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l5 === 0);
if ($t42) { break 2; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l40 + 2656) & 0xFFFFFFFF, $t43);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t44 = ($l7 === 0);
if ($t44) { break 1; }
F78::run(($l40 + 176) & 0xFFFFFFFF, 0, 0, 0, 8, $l7, 0, 378967519);
if (($addr = $l40 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t45;
if (($addr = $l40 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t46;
} while (false);
__storeI64($l40 + 2648, $l60);
__storeI64($l40 + 2640, 0);
__storeI32($l40 + 2636, 0);
__storeI32($l40 + 2632, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l7 === 0);
if ($t47) { break 2; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l40 + 2632) & 0xFFFFFFFF, $t48);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t49 = ($l9 === 0);
if ($t49) { break 1; }
F78::run(($l40 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l9, 0, 378967519);
if (($addr = $l40 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t50;
if (($addr = $l40 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t51;
} while (false);
__storeI64($l40 + 2624, $l60);
__storeI64($l40 + 2616, 0);
__storeI32($l40 + 2612, 0);
__storeI32($l40 + 2608, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l9 === 0);
if ($t52) { break 2; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l40 + 2608) & 0xFFFFFFFF, $t53);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t54 = ($l11 === 0);
if ($t54) { break 1; }
F78::run(($l40 + 128) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 378967519);
if (($addr = $l40 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t55;
if (($addr = $l40 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t56;
} while (false);
__storeI64($l40 + 2600, $l60);
__storeI64($l40 + 2592, 0);
__storeI32($l40 + 2588, 0);
__storeI32($l40 + 2584, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l11 === 0);
if ($t57) { break 2; }
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
F962::run(($l40 + 2584) & 0xFFFFFFFF, $t58);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t59 = ($l13 === 0);
if ($t59) { break 1; }
F78::run(($l40 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, $l13, 0, 378967519);
if (($addr = $l40 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t60;
if (($addr = $l40 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t61;
} while (false);
__storeI64($l40 + 2576, $l60);
__storeI64($l40 + 2568, 0);
__storeI32($l40 + 2564, 0);
__storeI32($l40 + 2560, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l13 === 0);
if ($t62) { break 2; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2446::run(($l40 + 2560) & 0xFFFFFFFF, $t63);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t64 = ($l15 === 0);
if ($t64) { break 1; }
F78::run(($l40 + 80) & 0xFFFFFFFF, 0, 0, 0, 4, $l15, 0, 378967519);
if (($addr = $l40 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t65;
if (($addr = $l40 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t66;
} while (false);
__storeI64($l40 + 2552, $l60);
__storeI64($l40 + 2544, 0);
__storeI32($l40 + 2540, 0);
__storeI32($l40 + 2536, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l15 === 0);
if ($t67) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run(($l40 + 2536) & 0xFFFFFFFF, $t68);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t69 = ($l27 === 0);
if ($t69) { break 1; }
F78::run(($l40 + 56) & 0xFFFFFFFF, 0, 0, 0, 16, $l27, 0, 378967519);
if (($addr = $l40 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t70;
if (($addr = $l40 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t71;
} while (false);
__storeI64($l40 + 2528, $l60);
__storeI64($l40 + 2520, 0);
__storeI32($l40 + 2516, 0);
__storeI32($l40 + 2512, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = ($l27 === 0);
if ($t72) { break 2; }
$t73 = F74::run(($l40 + 2512) & 0xFFFFFFFF, 16, 378967519);
$l61 = $t73;
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l61 + 8, $t74);
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l61, $t75);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l26 = ($l26 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t76 = ($l29 === 0);
if ($t76) { break 1; }
F78::run(($l40 + 32) & 0xFFFFFFFF, 0, 0, 0, 16, $l29, 0, 378967519);
if (($addr = $l40 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t77;
if (($addr = $l40 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t78;
} while (false);
__storeI64($l40 + 2504, $l60);
__storeI64($l40 + 2496, 0);
__storeI32($l40 + 2492, 0);
__storeI32($l40 + 2488, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l29 === 0);
if ($t79) { break 2; }
$t80 = F74::run(($l40 + 2488) & 0xFFFFFFFF, 16, 378967519);
$l61 = $t80;
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l61 + 8, $t81);
if (($addr = $l28) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l61, $t82);
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : __add64($l29, -1));
$l28 = ($l28 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l40 + 408, 0);
if (($addr = $l1 + 3400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t83;
__fill($__bloodpdfEngineM, $l56, 0, 96);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l55 + 16, $t84);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l55 + 8, $t85);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l55, $t86);
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3 + 16, 0);
if (($addr = $l40 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54, $t87);
if (($addr = $l40 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54 + 8, $t88);
if (($addr = $l40 + 2576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54 + 16, $t89);
if (($addr = $l30) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53, $t90);
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 8, $t91);
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 8, $t92);
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52, $t93);
if (($addr = $l32 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l51 + 8, $t94);
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l51, $t95);
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l50 + 8, $t96);
if (($addr = $l33) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l50, $t97);
if (($addr = $l36 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 16, $t98);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 8, $t99);
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t100);
$l62 = ($l1 + 3392) & 0xFFFFFFFF;
do {
do {
if (($addr = $l40 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t101;
$t102 = ($l60 > 0);
if ($t102) { break 1; }
$t103 = ($l60 !== -5764607523034234880);
if ($t103) { break 2; }
} while (false);
F73::run($l49);
} while (false);
__storeI64($l40 + 896, 0);
__storeI64($l40 + 888, 0);
if (($addr = $l40 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 512, $t104);
if (($addr = $l40 + 2664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 520, $t105);
if (($addr = $l40 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 528, $t106);
if (($addr = $l40 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 536, $t107);
if (($addr = $l40 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 544, $t108);
if (($addr = $l40 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 552, $t109);
if (($addr = $l40 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 560, $t110);
if (($addr = $l40 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 568, $t111);
if (($addr = $l40 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 576, $t112);
__storeI32($l40 + 968, $l18);
__storeI32($l40 + 972, $l57);
__storeI64($l40 + 904, 0);
__storeI64($l40 + 912, 0);
__storeI64($l40 + 920, 0);
__storeI32($l40 + 980, 0);
if (($addr = $l40 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 600, $t113);
if (($addr = $l40 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 592, $t114);
if (($addr = $l40 + 2584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 584, $t115);
if (($addr = $l40 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 632, $t116);
if (($addr = $l40 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 640, $t117);
if (($addr = $l40 + 2552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 648, $t118);
__storeI328($l40 + 987, $l42);
__storeI328($l40 + 986, $l43);
__storeI328($l40 + 985, $l44);
__storeI328($l40 + 984, $l45);
__storeF64($l40 + 936, $l20);
__storeF64($l40 + 928, $l19);
if (($addr = $l40 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 752, $t119);
if (($addr = $l40 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 760, $t120);
if (($addr = $l40 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 768, $t121);
if (($addr = $l40 + 2504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 792, $t122);
if (($addr = $l40 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 784, $t123);
if (($addr = $l40 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 776, $t124);
__storeI32($l40 + 976, $l59);
__storeF64($l40 + 960, $l63);
__storeF64($l40 + 952, $l35);
__storeF64($l40 + 944, $l34);
$t125 = F74::run($l62, 584, 378967519);
__copy($__bloodpdfEngineM, $t125, ($l40 + 408) & 0xFFFFFFFF, 584);
__storeF64($l40 + 1320, __u64tof(((\is_int($v64 = $l47 * 20) ? $v64 : __mul64($l47, 20)))));
__storeF64($l40 + 1312, $l34);
__storeI64($l40 + 1304, 0);
__storeF64($l40 + 1296, $l63);
__storeI64($l40 + 1008, 0);
__storeI64($l40 + 1000, 0);
__storeI64($l40 + 992, 0);
F145::run(($l40 + 2384) & 0xFFFFFFFF, 8, ($l40 + 1296) & 0xFFFFFFFF, $l57, 0, $l61, 0, ($l40 + 992) & 0xFFFFFFFF);
__storeI328($l40 + 2487, 1);
__copy($__bloodpdfEngineM, $l0, ($l40 + 2384) & 0xFFFFFFFF, 104);
break 5;
} while (false);
$l60 = 0;
__storeI64($l40 + 2376, 0);
__storeI64($l40 + 2368, 0);
__storeI64($l40 + 2360, 0);
do {
do {
$t126 = $l57;
if ($t126) { break 1; }
$l61 = 0;
do {
$t127 = ($l47 === 0);
if ($t127) { break 1; }
F78::run(($l40 + 272) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
if (($addr = $l40 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t128;
if (($addr = $l40 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t129;
} while (false);
__storeI64($l40 + 2352, $l60);
__storeI64($l40 + 2344, 0);
__storeI32($l40 + 2340, 0);
__storeI32($l40 + 2336, $l61);
$l61 = ($l46 + 28) & 0xFFFFFFFF;
$l64 = 0.0;
$l60 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t130 = ($l47 !== $l60);
if ($t130) { break 1; }
do {
if (($addr = $l40 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = ($t131 === 0);
if ($t132) { break 1; }
$t133 = __loadI6432U($l40 + 2360);
F85::run($t133);
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1155::run($t134, $t135, $t136);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
do {
do {
$t137 = ($l41 === 0);
if ($t137) { break 1; }
$l35 = 0.0;
$l64 = $l64 - $l20;
$t138 = (((int)(($l64 >= (0.0)))) === 0);
if ($t138) { break 2; }
$l35 = $l64;
$t139 = ($l64 != (0.0));
if ($t139) { break 2; }
} while (false);
$l35 = 0.0;
} while (false);
__storeF64($l40 + 1264, $l35);
__storeF64($l40 + 1256, $l34);
__storeI64($l40 + 1248, 0);
__storeF64($l40 + 1240, $l63);
if (($addr = $l3 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t140 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t141;
F145::run(($l40 + 2128) & 0xFFFFFFFF, $t140, ($l40 + 1240) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2336) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
F2479::run($l1, $l2, ($l40 + 2128) & 0xFFFFFFFF, $t142, $l61, 0, $l16, $l17, $l20);
do {
$t143 = __loadI648U($l3 + 24);
$t144 = ($t143 !== 1);
if ($t144) { break 1; }
F961::run($l1, $l2, ($l40 + 2128) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 2128) & 0xFFFFFFFF, 104);
break 8;
} while (false);
$l58 = (\is_int($v64 = $l38 + $l60) ? $v64 : __add64($l38, $l60));
$t145 = (($l58 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t145) { break 3; }
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t146;
__storeI64($l40 + 1288, 0);
__storeI64($l40 + 1280, 0);
__storeI64($l40 + 1272, 0);
F1154::run(($l40 + 2232) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l60, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l63, $l64, ($l40 + 2360) & 0xFFFFFFFF, $l37, $l58, $l39, ($l40 + 1272) & 0xFFFFFFFF);
do {
if (($addr = $l40 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 === 0);
if ($t148) { break 1; }
$t149 = __loadI6432U($l40 + 1272);
F85::run($t149);
} while (false);
if (($addr = $l40 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = ($l57 & 1) ? $l64 : ($l20 + ($l64 + $t150));
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l41 = __add64($l41, ((($l57 ^ 4294967295)) & 1));
F113::run(($l40 + 2336) & 0xFFFFFFFF, ($l40 + 2232) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t151 = F267::run($l47, 8, 378967519);
$l65 = $t151;
$t152 = F267::run($l47, 1, 378967519);
$l66 = $t152;
$t153 = F267::run($l47, 1, 378967519);
$l67 = $t153;
F78::run(($l40 + 248) & 0xFFFFFFFF, 0, 0, 0, 24, $l47, 0, 378967519);
__storeI64($l40 + 2112, 0);
__storeI32($l40 + 2108, 0);
if (($addr = $l40 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 2120, $t154);
if (($addr = $l40 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l40 + 2104, $t155);
F78::run(($l40 + 224) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
__storeI64($l40 + 2088, 0);
__storeI32($l40 + 2084, 0);
if (($addr = $l40 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 2096, $t156);
if (($addr = $l40 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l40 + 2080, $t157);
$l23 = ($l65 & 0xFFFFFFFF);
$l55 = ($l66 & 0xFFFFFFFF);
$l50 = ($l67 & 0xFFFFFFFF);
$l54 = ($l46 + 60) & 0xFFFFFFFF;
$l68 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t158 = ($l47 !== $l68);
if ($t158) { break 1; }
do {
if (($addr = $l40 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t160 = ($t159 === 0);
if ($t160) { break 1; }
$t161 = __loadI6432U($l40 + 2360);
F85::run($t161);
} while (false);
$l15 = 0;
__storeI64($l40 + 2016, 0);
__storeI64($l40 + 2008, 0);
__storeI64($l40 + 2000, 0);
if (($addr = $l40 + 2104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t162;
if (($addr = $l40 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t163;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l15;
$t164 = ($l47 === $l29);
if ($t164) { break 3; }
$l15 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$l61 = ($l29 & 0xFFFFFFFF);
$l62 = ($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l62 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$t166 = $t165;
if ($t166) { continue 1; }
$l41 = (\is_int($v64 = $l47 - $l29) ? $v64 : __sub64($l47, $l29));
$l57 = 24;
$l28 = ($l10 + ((($l61 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l62 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t167;
$l60 = 0;
$l61 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t168 = ($l27 === $l60);
if ($t168) { continue 2; }
do {
if (($addr = $l62) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t170 = __loadI6416U((($t169 + $l61) & 0xFFFFFFFF));
$l58 = $t170;
$l58 = ((($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? $l41 : $l58;
$t171 = (($l58 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t171) { break 1; }
$t172 = !(($l29 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t172) { break 6; }
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = !(($l60 ^ \PHP_INT_MIN) < ($t173 ^ \PHP_INT_MIN));
if ($t174) { break 1; }
if (($addr = $l28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t176 = __loadF64((($t175 + $l57) & 0xFFFFFFFF));
$l64 = $t176;
$t177 = F68::run(($l40 + 2000) & 0xFFFFFFFF, 32, 378967519);
$l59 = $t177;
__storeF64($l59 + 24, $l64);
__storeI64($l59 + 16, $l58);
__storeI64($l59 + 8, (\is_int($v64 = $l58 + $l29) ? $v64 : __add64($l58, $l29)));
__storeI64($l59, $l29);
} while (false);
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
$l61 = ($l61 + 28) & 0xFFFFFFFF;
$l57 = ($l57 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l49 = ($l68 & 0xFFFFFFFF);
$l62 = ($l46 + (($l49 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l62 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
$t179 = ($t178 !== 1);
if ($t179) { break 3; }
$l69 = (\is_int($v64 = $l47 - $l68) ? $v64 : __sub64($l47, $l68));
if (($addr = $l62 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t180;
$l58 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t181 = ($l58 === $l70);
if ($t181) { break 2; }
$l61 = ($l58 & 0xFFFFFFFF);
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : __add64($l58, 1));
if (($addr = $l62) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t183 = __loadI6416U((((($t182 + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 22) & 0xFFFFFFFF));
$l60 = $t183;
$l60 = ((($l69 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l69 : $l60;
$t184 = (($l60 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t184) { continue 1; }
$l41 = (\is_int($v64 = $l60 + $l68) ? $v64 : __add64($l60, $l68));
$l60 = $l68;
$l61 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l57 = ($l61 + 32) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
$t185 = !(($l60 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t185) { continue 2; }
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t186 = \ord($__bloodpdfEngineM[$addr]);
$l59 = $t186;
$l61 = $l57;
$t187 = $l59;
if ($t187) { continue 1; }
break 6;
}
break;
}
} while (false);
if (($addr = $l1 + 3659) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t188 = \ord($__bloodpdfEngineM[$addr]);
$t189 = $t188;
if ($t189) { break 3; }
__storeI64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$t190 = F74::run(($l40 + 2104) & 0xFFFFFFFF, 24, 378967519);
$l61 = $t190;
__storeI64($l61 + 16, 0);
__storeI64($l61 + 8, 0);
__storeI64($l61, 0);
break 4;
} while (false);
if (($addr = $l40 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t191;
$l13 = (((1 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : 1;
$l62 = 0;
if (($addr = $l40 + 2000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = $t192;
$l60 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t193 = ($l60 !== $l13);
if ($t193) { break 1; }
$l28 = ($l46 + 28) & 0xFFFFFFFF;
$l25 = ($l46 + 4294967292) & 0xFFFFFFFF;
$l26 = ($l46 + 60) & 0xFFFFFFFF;
$l14 = ($l50 + 1) & 0xFFFFFFFF;
$l8 = ($l23 + 8) & 0xFFFFFFFF;
$l11 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t194 = ($l11 === $l69);
if ($t194) { break 1; }
$l61 = ($l59 + (((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t195;
$l29 = ((($l47 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l47;
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t196;
$l58 = ((($l27 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l27;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l61 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t197;
$l64 = 0.0;
$l41 = 0;
$l60 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l28 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t198 = ($l58 === $l60);
if ($t198) { break 5; }
$t199 = ($l29 === $l60);
if ($t199) { break 4; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$l62 = $t200;
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t201 = $l62;
if ($t201) { continue 1; }
break;
}
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$t202 = __loadF64((($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l64 = $l64 + $t202;
continue 1;
}
} while (false);
do {
if (($addr = $l40 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t204 = ($t203 === 0);
if ($t204) { break 1; }
F85::run($l59);
} while (false);
F85::run($l67 & 4294967295);
F85::run($l66 & 4294967295);
$l24 = ($l37 + 8) & 0xFFFFFFFF;
$l25 = ($l1 + 3080) & 0xFFFFFFFF;
$l35 = 0.0;
if (($addr = $l40 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t205;
$l9 = $l47;
$l11 = 0;
$l67 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = ((($l9 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l9;
$l26 = ($l46 + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t206 = ($l11 === $l68);
if ($t206) { break 1; }
$t207 = ($l11 !== $l70);
if ($t207) { break 2; }
F48::run(189483759, 1139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l65 & 4294967295);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1155::run($t208, $t209, $t210);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t211 = __loadI64(0 + 1298456);
$l60 = $t211;
$l47 = $l60 & 4294967295;
__storeI64(0 + 1298456, ((($l47 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l47 + 1) ? $v64 : __add64($l47, 1)))) | ($l60 & -4294967296));
F1145::run($l10, ($l10) ? ((($l71 === 0)) ? $l68 : 0) : $l68, $l71);
__storeI6432(0 + 1298456, $l60);
do {
do {
$t212 = ($l67 === 0);
if ($t212) { break 1; }
$l64 = 0.0;
$l35 = $l35 - $l20;
$t213 = (((int)(($l35 >= (0.0)))) === 0);
if ($t213) { break 2; }
$l64 = $l35;
$t214 = ($l35 != (0.0));
if ($t214) { break 2; }
} while (false);
$l64 = 0.0;
} while (false);
__storeF64($l40 + 1144, $l64);
__storeF64($l40 + 1136, $l34);
__storeI64($l40 + 1128, 0);
__storeF64($l40 + 1120, $l63);
if (($addr = $l3 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t215 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t216;
F145::run(($l40 + 1392) & 0xFFFFFFFF, $t215, ($l40 + 1120) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2080) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t217 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t218 = \ord($__bloodpdfEngineM[$addr]);
F2479::run($l1, $l2, ($l40 + 1392) & 0xFFFFFFFF, $t217, $l61, $t218, $l16, $l17, $l20);
do {
$t219 = __loadI648U($l3 + 24);
$t220 = ($t219 !== 1);
if ($t220) { break 1; }
F961::run($l1, $l2, ($l40 + 1392) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 1392) & 0xFFFFFFFF, 104);
break 26;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t221 = ($l11 === $l47);
if ($t221) { break 1; }
$l57 = ($l11 & 0xFFFFFFFF);
$l61 = ($l10 + ((($l57 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l62 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = 0;
do {
$l59 = ($l46 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l59 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t222;
$t223 = ($l57 === 4294967295);
if ($t223) { break 1; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t225 = !(($l57 ^ \PHP_INT_MIN) < ($t224 ^ \PHP_INT_MIN));
if ($t225) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t227 = __loadI32((($t226 + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t227;
} while (false);
$l69 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l61 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t228;
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t229;
if (($addr = $l61 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t230;
if (($addr = $l61) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t231;
if (($addr = $l62) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t232;
do {
if (($addr = $l59 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t233 = \ord($__bloodpdfEngineM[$addr]);
$t234 = ($t233 !== 1);
if ($t234) { break 1; }
if (($addr = $l1 + 3659) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t235 = \ord($__bloodpdfEngineM[$addr]);
$t236 = (($t235 & 1) === 0);
if ($t236) { break 9; }
} while (false);
$l41 = 0;
$l13 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = ((($l41 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l41;
$l61 = ($l41 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ((($l28 + ((($l61 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 103) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = $l41;
$t237 = ($l27 === $l60);
if ($t237) { break 2; }
$t238 = ($l58 === $l60);
if ($t238) { break 5; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t239 = \ord($__bloodpdfEngineM[$addr]);
$l62 = $t239;
$l61 = ($l61 + 104) & 0xFFFFFFFF;
$t240 = $l62 & 4;
if ($t240) { continue 1; }
break;
}
if (($addr = $l59 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t242 = !(($l60 ^ \PHP_INT_MIN) < ($t241 ^ \PHP_INT_MIN));
if ($t242) { break 5; }
if (($addr = $l59) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = ($t243 + ((($l57 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l61 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 1616, $t244);
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 1600, $t245);
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 1608, $t246);
if (($addr = $l61 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l40 + 1624, $t247);
$t248 = __loadI6416U($l40 + 1622);
$l60 = (\is_int($v64 = $l11 + $t248) ? $v64 : __add64($l11, $t248));
$l9 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l47 : $l60;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = ($t249 + 28) & 0xFFFFFFFF;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t250;
$l66 = 0;
$l19 = 0.0;
if (($addr = $l1 + 3659) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t251 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t251 & 1;
$l60 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = ((($l9 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l9;
$l29 = ((($l70 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l70;
$l61 = ($l60 & 0xFFFFFFFF);
$l62 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t252 = ($l58 === $l60);
if ($t252) { break 2; }
$t253 = ($l29 === $l60);
if ($t253) { break 9; }
$l62 = ($l62 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
do {
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t254 = \ord($__bloodpdfEngineM[$addr]);
$t255 = ($t254 !== 1);
if ($t255) { break 1; }
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t256 = ($l26 === 0);
if ($t256) { continue 2; }
} while (false);
break;
}
$l66 = (\is_int($v64 = $l66 + 1) ? $v64 : __add64($l66, 1));
$t257 = __loadF64((($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $l19 + $t257;
continue 2;
} while (false);
break;
}
$l19 = (((1 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN))) ? ($l19 + ($l20 * (__u64tof(((\is_int($v64 = $l66 + -1) ? $v64 : __add64($l66, -1))))))) : $l19;
do {
$t258 = ($l15 !== 0);
if ($t258) { break 1; }
__storeI64($l40 + 1008, 0);
__storeI64($l40 + 1000, $l13);
$l8 = 0;
__storeI32($l40 + 996, 0);
__storeI32($l40 + 992, $l28);
F474::run(($l40 + 992) & 0xFFFFFFFF, $l13, $l13, 378967519);
if (($addr = $l40 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t259;
if (($addr = $l40 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t260;
if (($addr = $l40 + 992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t261;
} while (false);
F1147::run($l1, $l2, ($l28 + ((($l57 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l40 + 1600) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l19, $l35);
continue 2;
} while (false);
break;
}
__storeI64($l40 + 1008, $l15);
__storeI64($l40 + 1000, $l13);
__storeI32($l40 + 996, $l8);
__storeI32($l40 + 992, $l28);
__storeF64($l40 + 1176, $l64);
__storeF64($l40 + 1168, $l34);
__storeF64($l40 + 1160, $l35);
__storeF64($l40 + 1152, $l63);
F145::run(($l40 + 1496) & 0xFFFFFFFF, 10, ($l40 + 1152) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 992) & 0xFFFFFFFF);
if (($addr = $l37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t262 = \ord($__bloodpdfEngineM[$addr]);
$t263 = $t262;
if ($t263) { break 5; }
break 6;
} while (false);
F48::run(189483759, 1144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1341);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t264 = F147::run(($l40 + 1496) & 0xFFFFFFFF, $l25);
$l60 = $t264;
do {
$l41 = (\is_int($v64 = $l38 + $l11) ? $v64 : __add64($l38, $l11));
$t265 = !(($l41 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t265) { break 1; }
F45::run(189483759, 1420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1148::run($l48, $l24, $l41, $l4, $l5, $l6, $l7, $l22);
__storeI328($l40 + 296, 1);
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t266;
$t267 = !(($l60 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t267) { break 2; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t268;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t270 = ($t269 !== 0);
if ($t270) { break 1; }
__storeI64($l40 + 1008, 0);
__storeI64($l40 + 1000, $l41);
__storeI32($l40 + 996, 0);
__storeI32($l40 + 992, $l61);
F148::run(($l40 + 992) & 0xFFFFFFFF, $l41, $l41, 378967519);
if (($addr = $l40 + 992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t271;
if (($addr = $l40 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t272;
if (($addr = $l40 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t273);
__storeI64($l1 + 3088, $l41);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l61);
} while (false);
do {
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t274 = \ord($__bloodpdfEngineM[$addr]);
$t275 = ($t274 !== 1);
if ($t275) { break 1; }
F766::run($l61);
} while (false);
__copy($__bloodpdfEngineM, $l61, ($l40 + 296) & 0xFFFFFFFF, 112);
} while (false);
do {
if (($addr = $l59 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t276;
$t277 = ($l61 === 4294967295);
if ($t277) { break 1; }
F872::run($l1, ($l40 + 1496) & 0xFFFFFFFF, $l61, $l36);
F961::run($l1, $l2, ($l40 + 1496) & 0xFFFFFFFF);
} while (false);
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : __add64($l67, 1));
$l35 = $l20 + ($l35 + $l64);
F113::run(($l40 + 2080) & 0xFFFFFFFF, ($l40 + 1496) & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t278;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t279;
$l11 = $l69;
continue 4;
} while (false);
F48::run(189483759, 1411);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = 0;
__storeI64($l40 + 1992, 0);
__storeI64($l40 + 1984, 0);
__storeI64($l40 + 1976, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t280 = ($l60 === $l27);
if ($t280) { break 2; }
$l61 = ($l60 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l40 + 1768) & 0xFFFFFFFF, ($l28 + ((($l61 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, 104);
do {
$t281 = ($l15 !== 0);
if ($t281) { break 1; }
F329::run(($l40 + 1768) & 0xFFFFFFFF);
} while (false);
$l29 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
__copy($__bloodpdfEngineM, ($l40 + 1872) & 0xFFFFFFFF, ($l40 + 1768) & 0xFFFFFFFF, 104);
do {
do {
if (($addr = $l59 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t283 = !(($l60 ^ \PHP_INT_MIN) < ($t282 ^ \PHP_INT_MIN));
if ($t283) { break 1; }
do {
do {
do {
if (($addr = $l40 + 1975) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t284 = \ord($__bloodpdfEngineM[$addr]);
$t285 = $t284 & 4;
if ($t285) { break 1; }
if (($addr = $l59) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = ($t286 + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l61 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 1752, $t287);
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 1736, $t288);
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 1744, $t289);
if (($addr = $l61 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l40 + 1760, $t290);
$t291 = __loadI6416U($l40 + 1758);
$l60 = (\is_int($v64 = $l11 + $t291) ? $v64 : __add64($l11, $t291));
$t292 = !__ltu64($l69, (((($l60 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l60 : $l47));
if ($t292) { break 2; }
$l41 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l47 : $l60;
$l64 = 0.0;
$l13 = 0;
$l60 = $l11;
break 3;
} while (false);
if (($addr = $l40 + 1904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t293, $t294, $t295);
$l60 = $l29;
continue 5;
} while (false);
if (($addr = $l40 + 1904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t296, $t297, $t298);
$l60 = $l29;
continue 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = ((($l9 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l9;
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l26 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t299 = ($l41 === $l60);
if ($t299) { break 2; }
$t300 = ($l58 === $l60);
if ($t300) { break 5; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t301 = \ord($__bloodpdfEngineM[$addr]);
$l62 = $t301;
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t302 = $l62;
if ($t302) { continue 1; }
break;
}
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t303 = __loadF64((($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l64 = $l64 + $t303;
continue 2;
} while (false);
break;
}
do {
do {
$t304 = ((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t304) { break 1; }
do {
$t305 = ($l13 & 0xFFFFFFFF);
if ($t305 === 0) { break 1; } elseif ($t305 === 1) { break 3; } else { break 1; }
} while (false);
if (($addr = $l40 + 1904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t306, $t307, $t308);
$l60 = $l29;
continue 5;
} while (false);
$l64 = $l64 + ($l20 * (__u64tof(((\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1))))));
} while (false);
F1147::run($l1, $l2, ($l40 + 1872) & 0xFFFFFFFF, ($l40 + 1736) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l64, $l35);
F113::run(($l40 + 1976) & 0xFFFFFFFF, ($l40 + 1872) & 0xFFFFFFFF);
$l60 = $l29;
continue 3;
} while (false);
if (($addr = $l40 + 1904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t309, $t310, $t311);
$l60 = $l29;
continue 2;
} while (false);
break;
}
F48::run(189483759, 1217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t312 = __loadI64(0 + 1298456);
$l60 = $t312;
$l41 = $l60 & 4294967295;
__storeI64(0 + 1298456, ((($l41 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1)))) | ($l60 & -4294967296));
F153::run($l28, ($l28) ? ((($l15 === 0)) ? $l27 : 0) : $l27, $l15);
__storeI6432(0 + 1298456, $l60);
__storeI64($l40 + 1208, 0);
__storeF64($l40 + 1200, $l34);
__storeF64($l40 + 1192, $l35);
__storeF64($l40 + 1184, $l63);
F145::run(($l40 + 1632) & 0xFFFFFFFF, 10, ($l40 + 1184) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 1976) & 0xFFFFFFFF);
F113::run(($l40 + 2080) & 0xFFFFFFFF, ($l40 + 1632) & 0xFFFFFFFF);
$l11 = $l69;
continue 1;
}
break;
}
} while (false);
F48::run(189483759, 852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l64 = (((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? ($l64 + ($l20 * (__u64tof(((\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1))))))) : $l64;
$t313 = ($l35 <= ($l64 + (0.001)));
if ($t313) { continue 1; }
$t314 = !(($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t314) { continue 1; }
$l35 = $l35 - $l64;
$l9 = 0;
$l41 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l60 = $l41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l47;
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l28 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t315 = ($l27 === $l60);
if ($t315) { break 2; }
$t316 = ($l15 === $l60);
if ($t316) { break 4; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t317 = \ord($__bloodpdfEngineM[$addr]);
$l62 = $t317;
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t318 = $l62;
if ($t318) { continue 1; }
break;
}
$t319 = __loadI648U((($l50 + $l57) & 0xFFFFFFFF));
$l9 = (\is_int($v64 = $l9 + $t319) ? $v64 : __add64($l9, $t319));
continue 2;
} while (false);
break;
}
do {
do {
$t320 = ($l9 !== 0);
if ($t320) { break 1; }
$l72 = 0.0;
$l60 = $l13;
$l19 = 0.0;
break 2;
} while (false);
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l14 + $l62) & 0xFFFFFFFF;
$l64 = __fdiv($l35, (__u64tof($l9)));
$l61 = ($l26 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l8 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t321 = ($l27 === $l41);
if ($t321) { continue 4; }
$t322 = !(($l41 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN));
if ($t322) { break 5; }
do {
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t323 = \ord($__bloodpdfEngineM[$addr]);
$t324 = $t323;
if ($t324) { break 1; }
if (($addr = $l57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t325 = \ord($__bloodpdfEngineM[$addr]);
$t326 = ($t325 !== 1);
if ($t326) { break 1; }
if (($addr = $l62) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l62, $l64 + $t327);
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l62 = ($l60 & 0xFFFFFFFF);
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t328 = ($l58 === $l60);
if ($t328) { break 2; }
$t329 = ($l29 === $l60);
if ($t329) { break 7; }
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
do {
do {
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t330 = \ord($__bloodpdfEngineM[$addr]);
$t331 = $t330;
if ($t331) { break 1; }
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t332;
$t333 = ($l64 > (0.001));
if ($t333) { break 2; }
} while (false);
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l62 = ($l62 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t334 = __loadI328U((($l55 + $l62) & 0xFFFFFFFF));
$l19 = ($t334) ? $l19 : ($l19 + $l64);
$l72 = $l72 + $l64;
continue 2;
} while (false);
break;
}
do {
$t335 = (((int)(($l19 > (0.001)))) === 0);
if ($t335) { break 1; }
$l60 = (\is_int($v64 = $l58 - $l13) ? $v64 : __sub64($l58, $l13));
$l41 = (\is_int($v64 = $l29 - $l13) ? $v64 : __sub64($l29, $l13));
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l55 + $l62) & 0xFFFFFFFF;
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t336 = ($l60 === 0);
if ($t336) { continue 4; }
$t337 = ($l41 === 0);
if ($t337) { break 7; }
do {
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t338 = \ord($__bloodpdfEngineM[$addr]);
$t339 = $t338;
if ($t339) { break 1; }
if (($addr = $l57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t340 = \ord($__bloodpdfEngineM[$addr]);
$t341 = $t340;
if ($t341) { break 1; }
if (($addr = $l62) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t342;
$t343 = (((int)(($l64 > (0.001)))) === 0);
if ($t343) { break 1; }
__storeF64($l62, $l64 + ($l35 * (__fdiv($l64, $l19))));
} while (false);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t344 = (((int)(($l72 <= (0.001)))) === 0);
if ($t344) { break 1; }
$l61 = ($l25 + (((($l27 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$t345 = (($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t345) { break 1; }
$l27 = $l13;
break 3;
} while (false);
$t346 = !(($l27 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN));
if ($t346) { break 9; }
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t347 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t347;
$l61 = ($l61 + 4294967264) & 0xFFFFFFFF;
$t348 = $l57;
if ($t348) { continue 1; }
break;
}
} while (false);
$t349 = !(($l27 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN));
if ($t349) { break 8; }
$l61 = ($l27 & 0xFFFFFFFF);
$t350 = __loadI328U((((($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t351 = $t350;
if ($t351) { continue 3; }
$l61 = ($l23 + (($l61 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l61, $l35 + $t352);
continue 3;
} while (false);
$l60 = (\is_int($v64 = $l58 - $l13) ? $v64 : __sub64($l58, $l13));
$l41 = (\is_int($v64 = $l29 - $l13) ? $v64 : __sub64($l29, $l13));
$l57 = ($l13 & 0xFFFFFFFF);
$l61 = ($l28 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t353 = ($l60 === 0);
if ($t353) { continue 3; }
$t354 = ($l41 === 0);
if ($t354) { break 9; }
do {
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t355 = \ord($__bloodpdfEngineM[$addr]);
$t356 = $t355;
if ($t356) { break 1; }
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t357;
$t358 = (((int)(($l64 > (0.001)))) === 0);
if ($t358) { break 1; }
__storeF64($l57, $l64 + ($l35 * (__fdiv($l64, $l72))));
} while (false);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(189483759, 913);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 945);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 975);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1021);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1066);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1082);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l61 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t359;
if (($addr = $l61 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t360;
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t361;
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t362;
$l57 = $l62;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t363 = (((int)(($l60 === 0))) === 0);
if ($t363) { break 1; }
$l60 = 0;
break 3;
} while (false);
do {
$l61 = ($l59 + $l57) & 0xFFFFFFFF;
$t364 = __loadI64((($l61 + 8) & 0xFFFFFFFF));
$l58 = $t364;
$t365 = (($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t365) { break 1; }
$t366 = ($l58 !== $l41);
if ($t366) { break 3; }
$t367 = __loadI64((($l61 + 16) & 0xFFFFFFFF));
$t368 = !(($l29 ^ \PHP_INT_MIN) < ($t367 ^ \PHP_INT_MIN));
if ($t368) { break 3; }
} while (false);
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l61 + 32) & 0xFFFFFFFF), $t369);
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l61 + 40) & 0xFFFFFFFF), $t370);
if (($addr = $l61 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l61 + 48) & 0xFFFFFFFF), $t371);
if (($addr = $l61 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l61 + 56) & 0xFFFFFFFF), $t372);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l57 = ($l57 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l61 + 24, $l64);
__storeI64($l61 + 16, $l29);
__storeI64($l61 + 8, $l41);
__storeI64($l61, $l15);
$l62 = ($l62 + 32) & 0xFFFFFFFF;
$l60 = $l27;
continue 1;
}
} while (false);
F48::run(189483759, 745);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = (\is_int($v64 = $l38 + $l68) ? $v64 : __add64($l38, $l68));
$t373 = (($l60 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t373) { break 3; }
__storeI64($l40 + 1232, 0);
__storeI64($l40 + 1224, 0);
__storeI64($l40 + 1216, 0);
F1144::run(($l40 + 2048) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l68, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, 1, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l35, $l36, ($l40 + 2360) & 0xFFFFFFFF, $l37, $l60, $l39, ($l40 + 1216) & 0xFFFFFFFF);
do {
if (($addr = $l40 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t375 = ($t374 === 0);
if ($t375) { break 1; }
$t376 = __loadI6432U($l40 + 1216);
F85::run($t376);
} while (false);
if (($addr = $l40 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t377;
if (($addr = $l1 + 3659) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t378 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l62 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t379 = \ord($__bloodpdfEngineM[$addr]);
__storeF64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($t379) ? (($t378 & 1) ? $l64 : (0.0)) : $l64);
if (($addr = $l40 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 2040, $t380);
if (($addr = $l40 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 2032, $t381);
if (($addr = $l40 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 2024, $t382);
__storeI64($l40 + 2048, 0);
__storeI64($l40 + 2056, 0);
__storeI64($l40 + 2064, 0);
do {
if (($addr = $l62 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t383;
$t384 = ($l57 === 4294967295);
if ($t384) { break 1; }
$l61 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t386 = !(($l57 ^ \PHP_INT_MIN) < ($t385 ^ \PHP_INT_MIN));
if ($t386) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t388 = __loadI32((($t387 + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l61 = $t388;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t390 = !(($l61 ^ \PHP_INT_MIN) < ($t389 ^ \PHP_INT_MIN));
if ($t390) { break 5; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t392 = __loadI328U((((($t391 + ((($l61 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t393 = ($t392 !== 1);
if ($t393) { break 1; }
__storeI328((($l55 + $l49) & 0xFFFFFFFF), 1);
} while (false);
$l12 = ($l50 + $l49) & 0xFFFFFFFF;
$l49 = ($l55 + $l49) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l47 - $l68) ? $v64 : __sub64($l47, $l68));
if (($addr = $l62 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t394;
$l61 = 25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t395 = ($l60 === 0);
if ($t395) { break 2; }
do {
do {
if (($addr = $l62) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = ($t396 + $l61) & 0xFFFFFFFF;
$t397 = __loadI6416U((($l57 + 4294967293) & 0xFFFFFFFF));
$l58 = $t397;
$t398 = __ltu64((((($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? $l41 : $l58), 2);
if ($t398) { break 1; }
__storeI328($l12, 1);
break 2;
} while (false);
if (($addr = $l57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t399 = \ord($__bloodpdfEngineM[$addr]);
$t400 = $t399 & 1;
if ($t400) { break 1; }
$l59 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t402 = __loadI32((($l57 + 4294967271) & 0xFFFFFFFF));
$l57 = $t402;
$t403 = !(($l57 ^ \PHP_INT_MIN) < ($t401 ^ \PHP_INT_MIN));
if ($t403) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t405 = __loadI32((($t404 + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l59 = $t405;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t407 = !(($l59 ^ \PHP_INT_MIN) < ($t406 ^ \PHP_INT_MIN));
if ($t407) { break 8; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t409 = __loadI328U((((($t408 + ((($l59 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t410 = ($t409 !== 1);
if ($t410) { break 1; }
__storeI328($l49, 1);
} while (false);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l61 = ($l61 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t411 = F74::run(($l40 + 2104) & 0xFFFFFFFF, 24, 378967519);
$l61 = $t411;
if (($addr = $l40 + 2040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l61 + 16, $t412);
if (($addr = $l40 + 2032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l61 + 8, $t413);
if (($addr = $l40 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l61, $t414);
} while (false);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$l54 = ($l54 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(189483759, 595);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 676);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(189483759, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(189483759, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l40 + 2704) & 0xFFFFFFFF;
}
}
