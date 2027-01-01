<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F610 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l9 = ($__bloodpdfEngineG0 - 2960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 624);
__storeI64($l9 + 2568, 0);
__storeI64($l9 + 2560, 0);
__storeI64($l9 + 2552, 0);
__storeI328($l9 + 680, 0);
do {
do {
$t0 = F560::run($l0, $l1, $l2, $l3, ($l9 + 2552) & 0xFFFFFFFF, ($l9 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8);
$t1 = $t0 & 1;
if ($t1) { break 1; }
if (($addr = $l9 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
break 2;
} while (false);
$l11 = ($l0 + 3000) & 0xFFFFFFFF;
$l12 = ($l0 + 2688) & 0xFFFFFFFF;
$l13 = ($l0 + 2144) & 0xFFFFFFFF;
$l14 = ($l0 + 1304) & 0xFFFFFFFF;
$l15 = ($l9 + 63) & 0xFFFFFFFF;
$l16 = (($l9 + 1928) & 0xFFFFFFFF) | 1;
$l17 = ((($l9 + 56) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ($l9 + 2088) & 0xFFFFFFFF;
$l19 = ($l9 + 2280) & 0xFFFFFFFF;
$l20 = ($l9 + 2208) & 0xFFFFFFFF;
$l21 = ($l9 + 2160) & 0xFFFFFFFF;
$l22 = ($l9 + 2232) & 0xFFFFFFFF;
$l23 = ((($l9 + 1928) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l24 = ($l9 + 2184) & 0xFFFFFFFF;
$l25 = ($l9 + 2136) & 0xFFFFFFFF;
$l26 = ($l9 + 2112) & 0xFFFFFFFF;
$l27 = ((($l9 + 1928) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF;
$l28 = ($l9 + 2256) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
if (($addr = $l9 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$t4 = (((int)(($l10 === 0))) === 0);
if ($t4) { break 1; }
$l10 = 0;
break 3;
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
__storeI64($l9 + 2560, $l10);
if (($addr = $l9 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, ($t5 + (__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l9 + 2504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t6;
if (($addr = $l9 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t7;
$t8 = !(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
do {
do {
do {
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t9;
$t10 = !(($l29 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t11;
$l33 = ($l29 & 0xFFFFFFFF);
$l34 = (($l33 * 112) & 0xFFFFFFFF);
$l1 = ($l32 + $l34) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
if (($addr = $l1 + 110) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 3);
if ($t15) { break 2; }
do {
if (($addr = $l9 + 2400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ((1 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
if (($addr = $l9 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = (($t18 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t19) { break 3; }
} while (false);
$l35 = (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1));
$l36 = __add64(((\is_int($v64 = $l29 - $l30) ? $v64 : __sub64($l29, $l30))), 1);
$l37 = __add64(((\is_int($v64 = $l29 - $l31) ? $v64 : __sub64($l29, $l31))), 1);
$l3 = ($l1 + 222) & 0xFFFFFFFF;
$l38 = 0;
$l39 = $l29;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l38;
$t20 = (((\is_int($v64 = $l36 + $l10) ? $v64 : __add64($l36, $l10))) === 0);
if ($t20) { break 2; }
$t21 = (((\is_int($v64 = $l37 + $l10) ? $v64 : __add64($l37, $l10))) === 0);
if ($t21) { break 3; }
$l40 = (\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1));
do {
$t22 = __loadI328U((($l3 + 4294967186) & 0xFFFFFFFF));
$t23 = $t22;
if ($t23) { break 1; }
$l35 = $l39;
$l30 = $l40;
break 3;
} while (false);
$l38 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t24;
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$l39 = $l40;
$t25 = ($l41 === 3);
if ($t25) { continue 1; }
break;
}
$l35 = (\is_int($v64 = $l29 + $l10) ? $v64 : __add64($l29, $l10));
$l30 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
} while (false);
$l10 = (\is_int($v64 = $l30 - $l29) ? $v64 : __sub64($l30, $l29));
$t26 = (($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t26) { break 3; }
__storeI64($l9 + 2504, $l30);
F78::run(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 648522105);
__storeI64($l9 + 2944, 0);
__storeI32($l9 + 2940, 0);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2952, $t27);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 2936, $t28);
$l3 = ($l33 << (3 & 31)) & 0xFFFFFFFF;
$l10 = $l29;
$l1 = $l27;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t29;
$t30 = (($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t30) { break 2; }
if (($addr = $l9 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = !(($l10 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN));
if ($t32) { break 4; }
do {
do {
if (($addr = $l9 + 2112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t34 = __loadF64((($t33 + $l3) & 0xFFFFFFFF));
$l2 = $t34 - $l2;
$t35 = (((int)(($l2 >= (0.0)))) === 0);
if ($t35) { break 1; }
$t36 = ($l2 != (0.0));
if ($t36) { break 2; }
} while (false);
$l2 = 0.0;
} while (false);
$t37 = F74::run(($l9 + 2936) & 0xFFFFFFFF, 8, 648522105);
__storeF64($t37, $l2);
if (($addr = $l9 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = !(($l10 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN));
if ($t39) { break 3; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l9 + 2136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t40 + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l9 + 2496, $l2);
$l42 = (\is_int($v64 = 0 - $l29) ? $v64 : __sub64(0, $l29));
if (($addr = $l9 + 2936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t41;
$l33 = ($l43 - (($l33 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9 + 2944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t42;
$l40 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = (($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t43) { break 7; }
$l37 = (\is_int($v64 = $l42 + $l40) ? $v64 : __add64($l42, $l40));
$l3 = ($l40 & 0xFFFFFFFF);
$l44 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$l34 = (($l3 * 112) & 0xFFFFFFFF);
$l31 = (\is_int($v64 = $l40 - $l29) ? $v64 : __sub64($l40, $l29));
$l32 = ($l43 + (((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = F414::run($l0);
$l45 = $t44;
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
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t46;
$t47 = !(($l3 ^ \PHP_INT_MIN) < ($t45 ^ \PHP_INT_MIN));
if ($t47) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = ($t48 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l41 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t49;
if (($addr = $l41 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t50;
$l46 = 0.0;
$l10 = 0;
$l3 = $l44;
$l1 = $l34;
if (($addr = $l41 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t51;
$l48 = $l47;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l38 = (\is_int($v64 = $l40 + $l10) ? $v64 : __add64($l40, $l10));
$l41 = (int)((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)));
$t52 = $l41;
if ($t52) { break 2; }
do {
do {
$t53 = ($l10 !== 0);
if ($t53) { break 1; }
$l49 = 0.0;
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = $t54 & 1;
if ($t55) { break 2; }
} while (false);
$t56 = !__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : __add64($l37, $l10))), $l36);
if ($t56) { break 5; }
$t57 = __loadF64((($l33 + $l3) & 0xFFFFFFFF));
$l49 = $t57;
} while (false);
if (($addr = $l9 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = !(($l38 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN));
if ($t59) { break 5; }
if (($addr = $l9 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = !(($l38 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN));
if ($t61) { break 6; }
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = !(($l38 ^ \PHP_INT_MIN) < ($t62 ^ \PHP_INT_MIN));
if ($t63) { break 7; }
if (($addr = $l9 + 2112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t65 = __loadF64((($t64 + $l3) & 0xFFFFFFFF));
$l50 = $t65;
if (($addr = $l9 + 2136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = __loadF64((($t66 + $l3) & 0xFFFFFFFF));
$l51 = $t67;
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F574::run(($l9 + 2688) & 0xFFFFFFFF, $l0, ($t68 + $l1) & 0xFFFFFFFF, $l48, $l2, $l39);
$l50 = $l51 - $l50;
do {
do {
if (($addr = $l9 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t69;
$l2 = $l45 - ($l48 - $l47);
$t70 = (((int)(($l2 >= (0.0)))) === 0);
if ($t70) { break 1; }
$t71 = ($l2 != (0.0));
if ($t71) { break 2; }
} while (false);
$l2 = 0.0;
} while (false);
$l46 = ($l46 + $l49) + $l50;
$t72 = (((int)(($l46 <= ($l2 + (0.02))))) === 0);
if ($t72) { break 2; }
if (($addr = $l9 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t73;
if (($addr = $l9 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t74;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t75;
if (($addr = $l9 + 2400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t76;
do {
$t77 = $l41;
if ($t77) { break 1; }
$t78 = !(($l10 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t78) { break 1; }
$t79 = $l3 & 1;
if ($t79) { break 1; }
$t80 = !(($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t80) { break 7; }
break 13;
} while (false);
do {
$l1 = (int)(($l10 !== 0));
$t81 = $l1;
if ($t81) { break 1; }
$t82 = $l3 & 1;
if ($t82) { break 1; }
$t83 = (($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t83) { break 13; }
F48::run(324261052, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = ($l1) ? $l10 : 1;
$l10 = (\is_int($v64 = $l40 + $l39) ? $v64 : __add64($l40, $l39));
$t84 = (($l10 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t84) { break 7; }
$l10 = (\is_int($v64 = $l30 - $l10) ? $v64 : __sub64($l30, $l10));
$t85 = (($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t85) { break 8; }
do {
$t86 = ($l10 === 0);
if ($t86) { break 1; }
$t87 = !(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t87) { break 1; }
if (($addr = $l9 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t88;
$t89 = !(($l10 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t89) { break 1; }
$l10 = (\is_int($v64 = $l31 - $l10) ? $v64 : __sub64($l31, $l10));
$l31 = (\is_int($v64 = $l39 - $l10) ? $v64 : __sub64($l39, $l10));
$l31 = ((($l38 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l31 : $l38;
$l39 = ((($l10 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (((($l31 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l31 : $l39) : $l38;
} while (false);
$l3 = ($l33 + $l44) & 0xFFFFFFFF;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = ($l39 === $l10);
if ($t90) { break 2; }
do {
do {
$t91 = ($l10 !== 0);
if ($t91) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$t93 = $t92 & 1;
if ($t93) { break 2; }
} while (false);
$t94 = !__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : __add64($l37, $l10))), $l36);
if ($t94) { break 12; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t95;
$t96 = (((int)(($l2 > (0.0)))) === 0);
if ($t96) { break 1; }
$t97 = F414::run($l0);
$t98 = (((int)(($l2 <= $t97))) === 0);
if ($t98) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l2 + $t99);
} while (false);
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t100;
$t101 = !__ltu64(((\is_int($v64 = $l40 + $l10) ? $v64 : __add64($l40, $l10))), $l38);
if ($t101) { break 12; }
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t102;
if (($addr = $l9 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t103;
do {
if (($addr = $l9 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 !== 0);
if ($t105) { break 1; }
__storeI64($l9 + 2704, 0);
__storeI64($l9 + 2696, $l38);
__storeI32($l9 + 2692, 0);
__storeI32($l9 + 2688, $l1);
F583::run(($l9 + 2688) & 0xFFFFFFFF, $l38, $l38, 648522105);
__storeI32($l9 + 2260, 0);
if (($addr = $l9 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2272, $t106);
if (($addr = $l9 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2264, $t107);
if (($addr = $l9 + 2688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t108;
__storeI32($l9 + 2256, $l1);
} while (false);
F576::run($l0, ($l1 + $l34) & 0xFFFFFFFF, $l2);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l34 = ($l34 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t109;
if (($addr = $l9 + 2536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t111 = ($l3 === $t110);
if ($t111) { break 1; }
__storeI32($l9 + 2536, $l3);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t112;
break 2;
} while (false);
if (($addr = $l9 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t113;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t114;
$t115 = ($l2 > $l49);
if ($t115) { break 1; }
$t116 = ($l49 != $l49);
if ($t116) { break 1; }
do {
$t117 = ($l2 == $l49);
if ($t117) { break 1; }
$l2 = $l49;
break 2;
} while (false);
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
__storeF64($l9 + 2520, $l2);
$l40 = (\is_int($v64 = $l39 + $l40) ? $v64 : __add64($l39, $l40));
$t118 = (($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t118) { continue 14; }
$l10 = (\is_int($v64 = $l40 - $l29) ? $v64 : __sub64($l40, $l29));
$t119 = !(($l10 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t119) { break 11; }
__storeI64((($l43 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
F417::run($l0);
continue 14;
} while (false);
F48::run(324261052, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(324261052, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(324261052, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l32, 0);
F417::run($l0);
continue 1;
}
break;
}
} while (false);
F48::run(324261052, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
__storeI64($l9 + 2504, $l10);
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
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$l43 = $t120;
$t121 = $l43;
if ($t121) { break 1; }
$l44 = 0;
$l49 = 0.0;
$l2 = 0.0;
$l41 = 0;
$l3 = 0;
break 2;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t123;
$t124 = !(($l3 ^ \PHP_INT_MIN) < ($t122 ^ \PHP_INT_MIN));
if ($t124) { break 2; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = ($t125 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l41 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$l3 = (int)((($t126 & 6) === 2));
if (($addr = $l41 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t127;
if (($addr = $l41 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t128 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t128;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t129;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t130;
} while (false);
if (($addr = $l9 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = !(($l29 ^ \PHP_INT_MIN) < ($t131 ^ \PHP_INT_MIN));
if ($t132) { break 2; }
if (($addr = $l9 + 2184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t134 = __loadI328U((($t133 + $l33) & 0xFFFFFFFF));
$l1 = $t134;
$t135 = $l3;
if ($t135) { break 10; }
do {
$t136 = (($l41 & 255) === 0);
if ($t136) { break 1; }
do {
if (($addr = $l9 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = ($t137 !== 0);
if ($t138) { break 1; }
__storeI64($l9 + 2704, 0);
__storeI64($l9 + 2696, $l31);
__storeI32($l9 + 2692, 0);
__storeI32($l9 + 2688, $l32);
F583::run(($l9 + 2688) & 0xFFFFFFFF, $l31, $l31, 648522105);
__storeI32($l9 + 2260, 0);
if (($addr = $l9 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2272, $t139);
if (($addr = $l9 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2264, $t140);
if (($addr = $l9 + 2688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t141;
__storeI32($l9 + 2256, $l32);
$t142 = __loadI328U((($l32 + $l34) & 0xFFFFFFFF));
$l43 = $t142;
} while (false);
$l3 = ($l32 + $l34) & 0xFFFFFFFF;
__storeI328($l3, 0);
$t143 = (($l43 & 255) === 0);
if ($t143) { continue 19; }
__copy($__bloodpdfEngineM, ($l9 + 2832) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 104);
if (($addr = $l9 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F412::run($l0, ($l9 + 2832) & 0xFFFFFFFF, $t144, $l41, $l44, $l2, $l49, $l1, $t145, (int)(($l29 === 0)), $l23, $l4, $l5, $l6, $l7, $l8);
continue 19;
} while (false);
$t146 = F415::run($l0, $l23, $l44, $l2, $l1);
$t147 = $t146 & 1;
if ($t147) { break 8; }
if (($addr = $l9 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $l2 - $t148;
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t149;
$t150 = ($l41 === 1);
if ($t150) { break 7; }
$t151 = F416::run($l1);
$t152 = $t151 & 1;
if ($t152) { break 7; }
do {
$t153 = F414::run($l0);
$l48 = $t153;
$t154 = (((int)(($l46 > ($l48 + (0.02))))) === 0);
if ($t154) { break 1; }
F417::run($l0);
if (($addr = $l9 + 2304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t155 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t155;
$t156 = ($l41 !== 1);
if ($t156) { break 10; }
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = !(($l29 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN));
if ($t158) { break 4; }
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = ($t159 + $l34) & 0xFFFFFFFF;
if (($addr = $l41) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t160 = \ord($__bloodpdfEngineM[$addr]);
$t161 = ($t160 === 0);
if ($t161) { break 9; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l41 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t163;
$t164 = !(($l44 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN));
if ($t164) { break 5; }
if (($addr = $l9 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = (($l29 === 0)) ? $l46 : ($l46 - $t165);
do {
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t167 = __loadI328U((((($t166 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1608) & 0xFFFFFFFF));
$t168 = $t167;
if ($t168) { break 1; }
if (($addr = $l9 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t170;
$l50 = $l51 - (($l41) ? $t169 : (0.0));
break 2;
} while (false);
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l41 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t172;
$t173 = !(($l41 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN));
if ($t173) { break 7; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t175 = __loadF64((($t174 + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l50 = $t175;
if (($addr = $l9 + 2336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t176;
} while (false);
do {
$t177 = (($l41 & 255) !== 1);
if ($t177) { break 1; }
if (($addr = $l9 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $l50 + $t178;
$t179 = ($l51 < $l45);
if ($t179) { break 1; }
$t180 = ($l45 != $l45);
if ($t180) { break 1; }
do {
$t181 = ($l51 == $l45);
if ($t181) { break 1; }
$l51 = $l45;
break 2;
} while (false);
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l51))[1]))))[1];
} while (false);
$l51 = $l51 - $l48;
do {
$l46 = $l46 - $l48;
$t182 = ($l50 < $l46);
if ($t182) { break 1; }
$t183 = ($l46 != $l46);
if ($t183) { break 1; }
do {
$t184 = ($l50 == $l46);
if ($t184) { break 1; }
$l50 = $l46;
break 2;
} while (false);
$l50 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l50))[1]))))[1];
} while (false);
do {
$t185 = ($l51 > $l50);
if ($t185) { break 1; }
$t186 = ($l50 != $l50);
if ($t186) { break 1; }
do {
$t187 = ($l51 == $l50);
if ($t187) { break 1; }
$l51 = $l50;
break 2;
} while (false);
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
} while (false);
$t188 = (((int)(($l51 > (0.0)))) === 0);
if ($t188) { break 9; }
do {
$t189 = F414::run($l0);
$l46 = $t189;
$t190 = ($l51 < $l46);
if ($t190) { break 1; }
$t191 = ($l46 != $l46);
if ($t191) { break 1; }
do {
$t192 = ($l51 == $l46);
if ($t192) { break 1; }
$l51 = $l46;
break 2;
} while (false);
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l51))[1]))))[1];
} while (false);
__storeI328($l0 + 3254, 0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l51 + $t193);
break 9;
} while (false);
$t194 = ($l46 > (0.0));
if ($t194) { break 6; }
$t195 = (((int)(($l46 < (0.0)))) === 0);
if ($t195) { break 8; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t196;
$l46 = $l46 + $l48;
do {
$t197 = ($l48 < (0.0));
if ($t197) { break 1; }
do {
$t198 = (((int)(($l46 >= (0.0)))) === 0);
if ($t198) { break 1; }
$t199 = ($l46 != (0.0));
if ($t199) { break 2; }
} while (false);
$l46 = 0.0;
} while (false);
__storeF64($l0 + 3144, $l46);
break 8;
} while (false);
F48::run(324261052, 484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 617);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 631);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l46 + $t200);
break 2;
} while (false);
$t201 = ($l29 !== 0);
if ($t201) { break 1; }
$t202 = ($l41 === 0);
if ($t202) { break 1; }
$t203 = (((int)(($l46 > (0.0)))) === 0);
if ($t203) { break 1; }
$t204 = F414::run($l0);
$t205 = (((int)(($l46 <= $t204))) === 0);
if ($t205) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l46 + $t206);
} while (false);
if (($addr = $l9 + 2304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t207 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t207;
} while (false);
__storeF64($l9 + 2496, $l49 + $l2);
$t208 = (($l41 & 255) === 0);
if ($t208) { break 1; }
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t210 = !(($l29 ^ \PHP_INT_MIN) < ($t209 ^ \PHP_INT_MIN));
if ($t210) { break 3; }
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = ($t211 + $l34) & 0xFFFFFFFF;
if (($addr = $l41) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t212 = \ord($__bloodpdfEngineM[$addr]);
$t213 = ($t212 === 0);
if ($t213) { break 1; }
do {
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l41 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t215;
$t216 = !(($l44 ^ \PHP_INT_MIN) < ($t214 ^ \PHP_INT_MIN));
if ($t216) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t218 = __loadI328U((((($t217 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1656) & 0xFFFFFFFF));
$t219 = $t218;
if ($t219) { break 2; }
$l38 = 0;
$l39 = 0;
break 3;
} while (false);
F48::run(324261052, 776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l41 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t221;
$t222 = !(($l41 ^ \PHP_INT_MIN) < ($t220 ^ \PHP_INT_MIN));
if ($t222) { break 3; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t224 = __loadI64((((($t223 + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l39 = $t224;
$l38 = 1;
} while (false);
__storeI64($l9 + 2344, $l39);
__storeI64($l9 + 2336, $l38);
} while (false);
do {
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t225 = \ord($__bloodpdfEngineM[$addr]);
$t226 = $t225;
if ($t226) { break 1; }
if (($addr = $l9 + 2240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t227;
$t228 = !(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t228) { break 2; }
if (($addr = $l9 + 2232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t229;
$t230 = __loadI328U((($l41 + $l33) & 0xFFFFFFFF));
$t231 = ($t230 !== 1);
if ($t231) { break 1; }
$t232 = F416::run($l1);
$t233 = $t232 & 1;
if ($t233) { break 1; }
if (($addr = $l9 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t236;
if (($addr = $l9 + 2136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t238;
if (($addr = $l9 + 2160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t240;
if (($addr = $l9 + 2184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t242;
if (($addr = $l9 + 2208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t244;
$t245 = F419::run($l29, $t234, (($l39 === 0)) ? 1298688 : $t235, $l39, (($l40 === 0)) ? 1298688 : $t237, $l40, (($l35 === 0)) ? 1298688 : $t239, $l35, (($l36 === 0)) ? 1298688 : $t241, $l36, (($l37 === 0)) ? 1298688 : $t243, $l37, $l41, $l38);
$l2 = $t245;
$t246 = (((int)(($l2 > (0.0)))) === 0);
if ($t246) { break 1; }
$t247 = F414::run($l0);
$t248 = (((int)(($l2 > ($t247 + (0.02))))) === 0);
if ($t248) { break 1; }
$t249 = F403::run($l0);
$t250 = (((int)(($l2 <= ($t249 + (0.02))))) === 0);
if ($t250) { break 1; }
F417::run($l0);
} while (false);
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t251 = \ord($__bloodpdfEngineM[$addr]);
$t252 = $t251;
if ($t252) { break 7; }
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t254 = (((int)(($t253 > (0.0)))) === 0);
if ($t254) { break 7; }
if (($addr = $l9 + 2547) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t255 = \ord($__bloodpdfEngineM[$addr]);
$t256 = $t255 & 1;
if ($t256) { break 7; }
if (($addr = $l9 + 2541) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t257 = \ord($__bloodpdfEngineM[$addr]);
$t258 = $t257 & 1;
if ($t258) { break 7; }
do {
if (($addr = $l9 + 2240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t259;
$t260 = !(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t260) { break 1; }
if (($addr = $l9 + 2232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t261;
$t262 = __loadI328U((($l41 + $l33) & 0xFFFFFFFF));
$t263 = ($t262 !== 1);
if ($t263) { break 8; }
$t264 = F416::run($l1);
$t265 = $t264 & 1;
if ($t265) { break 8; }
if (($addr = $l9 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t267 = F789::run($l41, $l38, $l10, $t266);
if (($addr = $l9 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t269 = ($t267 !== $t268);
if ($t269) { break 8; }
$l52 = 1;
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t270 !== $t271);
if ($t272) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t276 = (((int)(($t273 <= (($t274 + $t275) + (0.5))))) === 0);
if ($t276) { break 1; }
$l52 = 0;
} while (false);
$t277 = F414::run($l0);
$l2 = $t277;
do {
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t279 = !(($l29 ^ \PHP_INT_MIN) < ($t278 ^ \PHP_INT_MIN));
if ($t279) { break 1; }
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t281 = F578::run($l0, ($t280 + $l34) & 0xFFFFFFFF);
$l46 = $l2 - $t281;
$l2 = $l46 + (0.02);
$t282 = (((int)(($l49 <= $l2))) === 0);
if ($t282) { break 9; }
if (($addr = $l9 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $l49 + $t283;
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t285 = (((int)((($l48 + $t284) > $l2))) === 0);
if ($t285) { break 9; }
do {
if (($addr = $l9 + 2542) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t286 = \ord($__bloodpdfEngineM[$addr]);
$t287 = ($t286 !== 1);
if ($t287) { break 1; }
if (($addr = $l9 + 2304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t288 = \ord($__bloodpdfEngineM[$addr]);
$t289 = $t288 & 255;
if ($t289) { break 1; }
$t290 = (((int)(($l48 <= $l2))) === 0);
if ($t290) { break 10; }
} while (false);
do {
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = !(($l29 ^ \PHP_INT_MIN) < ($t291 ^ \PHP_INT_MIN));
if ($t292) { break 1; }
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t293 + $l34) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t294 = \ord($__bloodpdfEngineM[$addr]);
$t295 = ($t294 === 0);
if ($t295) { break 9; }
if (($addr = $l0 + 1568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t296;
$l53 = 0;
$l54 = ($l1 + 8) & 0xFFFFFFFF;
$l33 = $l54;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l33 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t297;
$t298 = ($l41 >= $l32);
if ($t298) { break 2; }
$l44 = ($l33 + 40) & 0xFFFFFFFF;
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t300 = ($t299 === 0);
if ($t300) { break 11; }
if (($addr = $l33 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t301 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t301;
$t302 = ($l1 === 5);
if ($t302) { break 11; }
$t303 = ($l1 === 10);
if ($t303) { break 11; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t304;
$l41 = ($l43 + ((($l41 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t305 = F564::run($l41);
$t306 = $t305 & 1;
if ($t306) { break 11; }
$t307 = ($l53 > 255);
if ($t307) { break 11; }
if (($addr = $l41 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t308 = \ord($__bloodpdfEngineM[$addr]);
$t309 = (($t308 & 255) === 2);
if ($t309) { break 11; }
do {
$t310 = F603::run($l33, $l14);
$t311 = (($t310 & 1) === 0);
if ($t311) { break 1; }
$t312 = F790::run($l33, $l14);
$t313 = (($t312 & 1) === 0);
if ($t313) { break 12; }
break 11;
} while (false);
$t314 = F572::run($l33);
$l55 = $t314;
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t315;
$t316 = $l55 & 1;
if ($t316) { break 9; }
$l39 = 0;
$l55 = 1;
$l44 = (int)(($l1 !== 6));
$l40 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ((__mul32((($l39 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
$l10 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t317 = ($l38 === $l10);
if ($t317) { break 1; }
if (($addr = $l33 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t318;
do {
$t319 = $l44;
if ($t319) { break 1; }
$t320 = __loadI328U((((($l41 + $l1) & 0xFFFFFFFF) + 18) & 0xFFFFFFFF));
$t321 = ($t320 + 4294967288) & 0xFFFFFFFF;
if ($t321 === 0) { break 1; } elseif ($t321 === 1) { break 5; } elseif ($t321 === 2) { break 1; } else { break 5; }
} while (false);
$l41 = ($l41 + $l1) & 0xFFFFFFFF;
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t323 = F791::run($t322, $l14);
$t324 = $t323 & 1;
if ($t324) { break 4; }
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t325;
$t326 = ($l41 >= $l32);
if ($t326) { break 2; }
$t327 = __loadI328U((((($l43 + ((($l41 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t328 = $t327;
if ($t328) { break 4; }
$l39 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = $l55 & 1;
$l55 = 0;
$l40 = $l10;
$t329 = $l1;
if ($t329) { continue 6; }
break 16;
} while (false);
$t330 = $l55 & 1;
if ($t330) { break 16; }
$t331 = (($l40 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t331) { break 2; }
F48::run(954090649, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(954090649, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l53 = ($l53 + 1) & 0xFFFFFFFF;
if (($addr = $l33 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = ($t332 + (__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
continue 4;
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
F48::run(954090649, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 966);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 922);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 881);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 809);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 771);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t333 = __loadI6432U($l41 + 3000);
$t334 = __loadI6432U($l41 + 2996);
$t335 = __ltu64($l38, ((\is_int($v64 = $t333 + $t334) ? $v64 : __add64($t333, $t334))));
if ($t335) { break 2; }
} while (false);
$t336 = F792::run($l54, $l14, $l13, 0);
$l2 = $t336;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t337;
__storeI32($l9 + 2320, $l1);
$l2 = ($l46 - ($l49 - $l2)) + (0.1);
__storeF64($l9 + 2328, $l2);
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t338;
$t339 = !(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t339) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t340;
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t341 = __loadF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$l2 = $l2 + $t341;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t343 = ($t342 !== 0);
if ($t343) { break 1; }
__storeI64($l9 + 2704, 0);
__storeI64($l9 + 2696, $l10);
__storeI32($l9 + 2692, 0);
__storeI32($l9 + 2688, $l41);
F559::run(($l9 + 2688) & 0xFFFFFFFF, $l10, $l10, 648522105);
if (($addr = $l9 + 2688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t344;
if (($addr = $l9 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t345;
if (($addr = $l9 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t346);
__storeI64($l0 + 2648, $l10);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l41);
} while (false);
__storeF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
break 3;
} while (false);
F48::run(324261052, 1008);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t347 = $l52;
if ($t347) { break 1; }
$t348 = F626::run($l0);
$t349 = (($t348 & 1) === 0);
if ($t349) { break 2; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t350 = \ord($__bloodpdfEngineM[$addr]);
$t351 = $t350 & 1;
if ($t351) { break 2; }
} while (false);
F417::run($l0);
} while (false);
do {
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t352;
$t353 = !(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t353) { break 1; }
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t354;
do {
if (($addr = $l9 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t356 = ($t355 !== 0);
if ($t356) { break 1; }
__storeI64($l9 + 2704, 0);
__storeI64($l9 + 2696, $l10);
__storeI32($l9 + 2692, 0);
__storeI32($l9 + 2688, $l1);
F583::run(($l9 + 2688) & 0xFFFFFFFF, $l10, $l10, 648522105);
__storeI32($l9 + 2260, 0);
if (($addr = $l9 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2272, $t357);
if (($addr = $l9 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2264, $t358);
if (($addr = $l9 + 2688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t359;
__storeI32($l9 + 2256, $l1);
} while (false);
$l1 = ($l1 + $l34) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l9 + 2688) & 0xFFFFFFFF, $l1, 112);
__storeI328($l1, 0);
__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 2688) & 0xFFFFFFFF, 112);
do {
$t360 = ($l3 === 0);
if ($t360) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 2576) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF, 112);
$t361 = F74::run($l19, 112, 648522105);
__copy($__bloodpdfEngineM, $t361, ($l9 + 2576) & 0xFFFFFFFF, 112);
continue 4;
} while (false);
if (($addr = $l9 + 2548) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t362 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 2824, $t362);
if (($addr = $l9 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 2816, $t363);
if (($addr = $l9 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 2808, $t364);
__storeI328($l9 + 2800, 1);
if (($addr = $l9 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t366 = \ord($__bloodpdfEngineM[$addr]);
$t367 = F560::run($l0, ($l9 + 56) & 0xFFFFFFFF, $t365, $t366, ($l9 + 2552) & 0xFFFFFFFF, ($l9 + 2800) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8);
$l3 = $t367;
do {
if (($addr = $l9 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t368 = \ord($__bloodpdfEngineM[$addr]);
$t369 = ($t368 !== 1);
if ($t369) { break 1; }
F571::run(($l9 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t370 = (($l3 & 1) === 0);
if ($t370) { break 1; }
if (($addr = $l9 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t371;
$t372 = ($l10 === 0);
if ($t372) { break 5; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
__storeI64($l9 + 2560, $l10);
if (($addr = $l9 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l9 + 1304) & 0xFFFFFFFF, ($t373 + (__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 1928) & 0xFFFFFFFF, 624);
__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 624);
F618::run(($l9 + 2552) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF);
F618::run(($l9 + 2552) & 0xFFFFFFFF, ($l9 + 1304) & 0xFFFFFFFF);
continue 6;
} while (false);
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t374;
if (($addr = $l9 + 2536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t376 = ($l3 === $t375);
if ($t376) { break 1; }
__storeI32($l9 + 2536, $l3);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 2520, $t377);
continue 4;
} while (false);
do {
if (($addr = $l9 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t378;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t379;
$t380 = ($l49 > $l2);
if ($t380) { break 1; }
$t381 = ($l2 != $l2);
if ($t381) { break 1; }
do {
$t382 = ($l49 == $l2);
if ($t382) { break 1; }
$l49 = $l2;
break 2;
} while (false);
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
} while (false);
__storeF64($l9 + 2520, $l49);
continue 3;
} while (false);
F48::run(324261052, 1035);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l9 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t384 = ($t383 === 0);
if ($t384) { continue 1; }
F85::run($l43);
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
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t385;
if (($addr = $l9 + 2320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t386;
$t387 = !(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t387) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t388;
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t389 = __loadF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
if (($addr = $l9 + 2328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t389 - $t390;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t392 = ($t391 !== 0);
if ($t392) { break 1; }
__storeI64($l9 + 72, 0);
__storeI64($l9 + 64, $l10);
__storeI32($l9 + 60, 0);
__storeI32($l9 + 56, $l3);
F559::run(($l9 + 56) & 0xFFFFFFFF, $l10, $l10, 1665775623);
if (($addr = $l9 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t393;
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t394;
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t395);
__storeI64($l0 + 2648, $l10);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l3);
} while (false);
__storeF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
do {
do {
if (($addr = $l9 + 2543) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t396 = \ord($__bloodpdfEngineM[$addr]);
$t397 = ($t396 !== 1);
if ($t397) { break 1; }
do {
do {
if (($addr = $l9 + 2392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t398 - $t399;
$t400 = (((int)(($l2 >= (0.0)))) === 0);
if ($t400) { break 1; }
$t401 = ($l2 != (0.0));
if ($t401) { break 2; }
} while (false);
$l2 = 0.0;
} while (false);
if (($addr = $l9 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F601::run($l0, $t402, $l2 + $t403);
__storeI64($l9 + 2480, 0);
do {
if (($addr = $l9 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t405 = ($t404 === 0);
if ($t405) { break 1; }
$t406 = __loadI6432U($l9 + 2112);
F85::run($t406);
} while (false);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
do {
if (($addr = $l9 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t408 = ($t407 === 0);
if ($t408) { break 1; }
$t409 = __loadI6432U($l9 + 2136);
F85::run($t409);
} while (false);
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
do {
if (($addr = $l9 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t411 = ($t410 === 0);
if ($t411) { break 1; }
$t412 = __loadI6432U($l9 + 2160);
F85::run($t412);
} while (false);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
do {
if (($addr = $l9 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t414 = ($t413 === 0);
if ($t414) { break 1; }
$t415 = __loadI6432U($l9 + 2184);
F85::run($t415);
} while (false);
__storeI64($l24 + 16, 0);
__storeI64($l24 + 8, 0);
__storeI64($l24, 0);
do {
if (($addr = $l9 + 2224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t417 = ($t416 === 0);
if ($t417) { break 1; }
$t418 = __loadI6432U($l9 + 2208);
F85::run($t418);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
do {
if (($addr = $l9 + 2248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t420 = ($t419 === 0);
if ($t420) { break 1; }
$t421 = __loadI6432U($l9 + 2232);
F85::run($t421);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F600::run($t422, $t423, $t424);
__storeI64($l28 + 16, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28, 0);
break 2;
} while (false);
do {
if (($addr = $l9 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t426 = ($t425 === 0);
if ($t426) { break 1; }
$t427 = __loadI6432U($l9 + 2112);
F85::run($t427);
} while (false);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
do {
if (($addr = $l9 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t429 = ($t428 === 0);
if ($t429) { break 1; }
$t430 = __loadI6432U($l9 + 2136);
F85::run($t430);
} while (false);
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
do {
if (($addr = $l9 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t432 = ($t431 === 0);
if ($t432) { break 1; }
$t433 = __loadI6432U($l9 + 2160);
F85::run($t433);
} while (false);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
do {
if (($addr = $l9 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = ($t434 === 0);
if ($t435) { break 1; }
$t436 = __loadI6432U($l9 + 2184);
F85::run($t436);
} while (false);
__storeI64($l24 + 16, 0);
__storeI64($l24 + 8, 0);
__storeI64($l24, 0);
do {
if (($addr = $l9 + 2224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t438 = ($t437 === 0);
if ($t438) { break 1; }
$t439 = __loadI6432U($l9 + 2208);
F85::run($t439);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
do {
if (($addr = $l9 + 2248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t441 = ($t440 === 0);
if ($t441) { break 1; }
$t442 = __loadI6432U($l9 + 2232);
F85::run($t442);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
if (($addr = $l9 + 2256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F600::run($t443, $t444, $t445);
__storeI64($l28 + 16, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28, 0);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t448 = ($t446 !== $t447);
if ($t448) { break 1; }
if (($addr = $l9 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t449;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t451 = (((int)(($l2 > $t450))) === 0);
if ($t451) { break 1; }
__storeF64($l0 + 3144, $l2);
} while (false);
F784::run(($l9 + 1280) & 0xFFFFFFFF, $l23, 3);
do {
if (($addr = $l9 + 1280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t452 = \ord($__bloodpdfEngineM[$addr]);
$t453 = ($t452 !== 1);
if ($t453) { break 1; }
if (($addr = $l9 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t456 = (((int)(($t454 <= ($t455 + (0.5))))) === 0);
if ($t456) { break 1; }
if (($addr = $l9 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t457;
do {
if (($addr = $l9 + 1284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t458;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t459;
$t460 = ($l3 > $l1);
if ($t460) { break 1; }
$t461 = ($l3 !== $l1);
if ($t461) { break 2; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t463 = (((int)(($l2 > ($t462 + (0.01))))) === 0);
if ($t463) { break 2; }
} while (false);
__storeI32($l0 + 3208, $l3);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t465 = !(($l3 ^ \PHP_INT_MIN) < ($t464 ^ \PHP_INT_MIN));
if ($t465) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t466 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t467 = __loadI64((($l3 + 568) & 0xFFFFFFFF));
__storeI64($l9 + 32, $t467);
$t468 = __loadI64((($l3 + 576) & 0xFFFFFFFF));
__storeI64($l9 + 40, $t468);
$t469 = __loadI64((($l3 + 584) & 0xFFFFFFFF));
$l10 = $t469;
__storeI64($l9 + 48, $l10);
do {
do {
$t470 = ($l10 > 0);
if ($t470) { break 1; }
$t471 = ($l10 !== -5764607523034234880);
if ($t471) { break 2; }
} while (false);
F73::run(($l9 + 32) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t473 = ($t472 < 1);
if ($t473) { break 1; }
F64::run($l12);
} while (false);
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t474);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t475);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t476);
__storeI328($l0 + 3254, 0);
__storeF64($l0 + 3144, $l2);
} while (false);
if (($addr = $l9 + 2541) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t477 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l9 + 2542) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t478 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t477 | $t478;
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t479 = \ord($__bloodpdfEngineM[$addr]);
$t480 = $t479;
if ($t480) { break 1; }
do {
if (($addr = $l9 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t481;
$t482 = F414::run($l0);
$l49 = $t482;
$t483 = ($l2 < $l49);
if ($t483) { break 1; }
$t484 = ($l49 != $l49);
if ($t484) { break 1; }
do {
$t485 = ($l2 == $l49);
if ($t485) { break 1; }
$l2 = $l49;
break 2;
} while (false);
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l2 + $t486);
do {
do {
if (($addr = $l9 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t487 - $l2;
$t488 = (((int)(($l2 >= (0.0)))) === 0);
if ($t488) { break 1; }
$t489 = ($l2 != (0.0));
if ($t489) { break 2; }
} while (false);
$l2 = 0.0;
} while (false);
if (($addr = $l0 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3168, $l2 + $t490);
} while (false);
do {
do {
$t491 = $l3 & 1;
if ($t491) { break 1; }
if (($addr = $l0 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t492;
if (($addr = $l9 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t493;
break 2;
} while (false);
if (($addr = $l9 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t494;
__storeF64($l0 + 3168, $l2);
$l46 = $l2;
} while (false);
if (($addr = $l9 + 2392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t496;
$l2 = ($t495 - $l49) - ($l46 - $l2);
$t497 = (((int)(($l2 >= (0.0)))) === 0);
if ($t497) { break 8; }
$t498 = ($l2 == (0.0));
if ($t498) { break 7; }
$t499 = (((int)(($l2 > (0.5)))) === 0);
if ($t499) { break 7; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t500;
if (($addr = $l9 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t501;
$l41 = (int)(($l33 === $l1));
$t502 = ((($l3 | $l41) & 1) === 0);
if ($t502) { break 7; }
do {
$t503 = ($l41 === 0);
if ($t503) { break 1; }
do {
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t504 - $t505;
$t506 = (((int)(($l49 >= (0.0)))) === 0);
if ($t506) { break 1; }
$t507 = ($l49 != (0.0));
if ($t507) { break 6; }
} while (false);
$l49 = 0.0;
break 5;
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t508;
$t509 = (($l1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t509) { break 3; }
F48::run(832887811, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(832887811, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(832887811, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l1 + 1) & 0xFFFFFFFF;
$t510 = ($l3 === 0);
if ($t510) { break 2; }
do {
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t511;
$t512 = __loadF64((((($l41 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF));
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t513;
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t512 - $l48) - $t514;
$t515 = (((int)(($l49 >= (0.0)))) === 0);
if ($t515) { break 1; }
$t516 = ($l49 != (0.0));
if ($t516) { break 2; }
} while (false);
$l49 = 0.0;
} while (false);
$l41 = ($l41 + 916) & 0xFFFFFFFF;
$l35 = $l33;
$l10 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l39 = ((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l40;
$l38 = ((($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l35;
$l1 = ($l41 + (__mul32((($l10 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l1;
$t517 = ($l38 === $l10);
if ($t517) { break 2; }
$t518 = ($l39 === $l10);
if ($t518) { break 6; }
$l1 = ($l3 + 920) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t519 = \ord($__bloodpdfEngineM[$addr]);
$t520 = $t519;
if ($t520) { continue 1; }
break;
}
do {
do {
$t521 = __loadF64((($l3 + 4294966380) & 0xFFFFFFFF) + 856);
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = ($t521 - $l48) - $t522;
$t523 = (((int)(($l46 >= (0.0)))) === 0);
if ($t523) { break 1; }
$t524 = ($l46 != (0.0));
if ($t524) { break 2; }
} while (false);
$l46 = 0.0;
} while (false);
$l49 = $l49 + $l46;
continue 2;
} while (false);
break;
}
do {
do {
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t525 - $t526;
$t527 = (((int)(($l46 >= (0.0)))) === 0);
if ($t527) { break 1; }
$t528 = ($l46 != (0.0));
if ($t528) { break 2; }
} while (false);
$l46 = 0.0;
} while (false);
$l49 = $l49 + $l46;
} while (false);
$t529 = (((int)(($l2 > ($l49 + (0.02))))) === 0);
if ($t529) { break 3; }
$t530 = F414::run($l0);
$l46 = $t530;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t531;
do {
$l2 = $l2 - $l49;
$t532 = (((int)(($l2 <= ($l46 + (0.02))))) === 0);
if ($t532) { break 1; }
__storeI328($l0 + 3254, 0);
__storeF64($l0 + 3144, $l2 + $l48);
break 4;
} while (false);
$l3 = 0;
__storeI328($l0 + 3254, 0);
__storeF64($l0 + 3144, $l46 + $l48);
$l2 = $l2 - $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t533 = (((int)(($l2 > (0.02)))) === 0);
if ($t533) { break 4; }
$t534 = ($l3 > 255);
if ($t534) { break 4; }
$t535 = F403::run($l0);
$t536 = (((int)(($t535 >= (1.0)))) === 0);
if ($t536) { break 4; }
F417::run($l0);
$l49 = $l2;
do {
$t537 = F414::run($l0);
$l46 = $t537;
$t538 = ($l2 < $l46);
if ($t538) { break 1; }
$l49 = $l2;
$t539 = ($l46 != $l46);
if ($t539) { break 1; }
do {
$t540 = ($l2 == $l46);
if ($t540) { break 1; }
$l49 = $l46;
break 2;
} while (false);
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
__storeI328($l0 + 3254, 0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l49 + $t541);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = $l2 - $l49;
continue 1;
}
} while (false);
F45::run(832887811, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(832887811, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t542;
} while (false);
if (($addr = $l9 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3152, $t543);
if (($addr = $l9 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3160, $t544);
do {
$t545 = (((int)(($l49 > (0.0)))) === 0);
if ($t545) { break 1; }
$t546 = F414::run($l0);
$l49 = $t546;
do {
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t547;
$t548 = (((int)(($l2 > ($l49 + (0.02))))) === 0);
if ($t548) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t549 = \ord($__bloodpdfEngineM[$addr]);
$t550 = $t549 & 1;
if ($t550) { break 1; }
F417::run($l0);
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t551;
} while (false);
__storeI328($l0 + 3254, 0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $t552 + $l2);
} while (false);
do {
do {
if (($addr = $l9 + 2288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t553;
$t554 = ($l39 === 0);
if ($t554) { break 1; }
$l2 = 0.0;
$l1 = 0;
do {
if (($addr = $l9 + 2545) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t555 = \ord($__bloodpdfEngineM[$addr]);
$t556 = ($t555 === 0);
if ($t556) { break 1; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t559 = ($t557 <= $t558);
if ($t559) { break 1; }
if (($addr = $l9 + 1928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t560 = \ord($__bloodpdfEngineM[$addr]);
$t561 = (($t560 & 255) === 0);
if ($t561) { break 1; }
$t562 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t562 + $t563) - ($t564 + $t565);
$l1 = 1;
if (($addr = $l9 + 2288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t566;
} while (false);
if (($addr = $l9 + 2280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t567;
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
if (($addr = $l9 + 2296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t568;
__storeI64($l19 + 16, 0);
F600::run(0, 0, 0);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l10 = $l39;
$l3 = $l41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t569 = ($l10 === 0);
if ($t569) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 1056) & 0xFFFFFFFF, $l3, 112);
do {
$t570 = ($l38 !== 0);
if ($t570) { break 1; }
if (($addr = $l9 + 1056) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t571 = \ord($__bloodpdfEngineM[$addr]);
$t572 = ($t571 !== 1);
if ($t572) { break 1; }
F793::run(($l9 + 1056) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1168) & 0xFFFFFFFF, ($l9 + 1056) & 0xFFFFFFFF, 112);
if (($addr = $l9 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F561::run($l0, ($l9 + 1168) & 0xFFFFFFFF, $t573, $l1, $l2, $l4, $l5, $l6, $l7, $l8);
do {
if (($addr = $l9 + 1168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t574 = \ord($__bloodpdfEngineM[$addr]);
$t575 = ($t574 !== 1);
if ($t575) { break 1; }
F571::run(($l9 + 1168) & 0xFFFFFFFF);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t576 = __loadI64(0 + 1298456);
$l10 = $t576;
$l40 = $l10 & 4294967295;
__storeI64(0 + 1298456, ((($l40 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1)))) | ($l10 & -4294967296));
F600::run($l41, ($l41) ? ((($l38 === 0)) ? $l39 : 0) : $l39, $l38);
__storeI6432(0 + 1298456, $l10);
break 2;
} while (false);
if (($addr = $l9 + 2280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F600::run($t577, 0, $t578);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
} while (false);
if (($addr = $l9 + 2532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 3216, $t579);
if (($addr = $l9 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3176, $t580);
if (($addr = $l9 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3184, $t581);
do {
do {
do {
if (($addr = $l9 + 2544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t582 = \ord($__bloodpdfEngineM[$addr]);
$t583 = ($t582 !== 1);
if ($t583) { break 1; }
if (($addr = $l9 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t584;
do {
if (($addr = $l9 + 2550) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t585 = \ord($__bloodpdfEngineM[$addr]);
$t586 = ($t585 === 0);
if ($t586) { break 1; }
F744::run(($l9 + 56) & 0xFFFFFFFF, $l11);
if (($addr = $l9 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t587 = \ord($__bloodpdfEngineM[$addr]);
$t588 = $t587;
if ($t588) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 816) & 0xFFFFFFFF, $l17, 240);
if (($addr = $l9 + 1044) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t589;
$l3 = (($l1 > $l3)) ? $l1 : $l3;
F745::run(($l9 + 816) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 1928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t590 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t590;
__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, $l16, 111);
__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 112);
$t591 = ($l1 === 0);
if ($t591) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 712) & 0xFFFFFFFF, $l15, 104);
if (($addr = $l9 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2088) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t597;
if (($addr = $l9 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2546) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t600 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l9 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F746::run($l0, ($l9 + 712) & 0xFFFFFFFF, $t592, $t593, $t594, $t595, (($l10 === 0)) ? 1298688 : $t596, $l10, $t598, $t599, $t600, $t601, (int)(($t602 >= (0.0))), $l3);
if (($addr = $l9 + 744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t603, $t604, $t605);
if (($addr = $l9 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t607 = ($t606 === 0);
if ($t607) { break 3; }
$t608 = __loadI6432U($l9 + 2088);
F85::run($t608);
break 3;
} while (false);
do {
if (($addr = $l9 + 1928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t609 = \ord($__bloodpdfEngineM[$addr]);
$t610 = ($t609 !== 1);
if ($t610) { break 1; }
F571::run(($l9 + 1928) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 112);
if (($addr = $l9 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t612 = ($t611 === 0);
if ($t612) { break 2; }
$t613 = __loadI6432U($l9 + 2088);
F85::run($t613);
break 2;
} while (false);
if (($addr = $l9 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t615 = ($t614 === 0);
if ($t615) { break 1; }
$t616 = __loadI6432U($l9 + 2088);
F85::run($t616);
} while (false);
__storeI64($l18 + 16, 0);
__storeI64($l18 + 8, 0);
__storeI64($l18, 0);
do {
if (($addr = $l9 + 2549) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t617 = \ord($__bloodpdfEngineM[$addr]);
$t618 = ($t617 !== 1);
if ($t618) { break 1; }
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t619;
$t620 = ($l3 === 0);
if ($t620) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 3232, $l3);
$t621 = $l3;
if ($t621) { break 1; }
$t622 = __loadI6432U($l0 + 3208);
F420::run($l0, $l4, $l5, $l6, $l7, $l8, $t622);
} while (false);
if (($addr = $l9 + 2540) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t623 = \ord($__bloodpdfEngineM[$addr]);
F568::run($l0, $t623);
if (($addr = $l9 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t624;
$t625 = ($l10 === 0);
if ($t625) { continue 1; }
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t626;
if (($addr = $l9 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t627 + (__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$l41 = ($l3 + 4294967280) & 0xFFFFFFFF;
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t629 = ($l1 === $t628);
if ($t629) { break 1; }
__storeI32($l41, $l1);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64((($l3 + 4294967264) & 0xFFFFFFFF), $t630);
continue 2;
} while (false);
do {
$l3 = ($l3 + 4294967264) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t631;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t632;
$t633 = ($l49 > $l2);
if ($t633) { break 1; }
$t634 = ($l2 != $l2);
if ($t634) { break 1; }
do {
$t635 = ($l49 == $l2);
if ($t635) { break 1; }
$l49 = $l2;
break 2;
} while (false);
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
} while (false);
__storeF64($l3, $l49);
continue 1;
}
} while (false);
if (($addr = $l9 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F794::run($t636, $l10, $t637);
$__bloodpdfEngineG0 = ($l9 + 2960) & 0xFFFFFFFF;
}
}
