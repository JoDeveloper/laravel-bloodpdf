<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F194 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l4 = ($__bloodpdfEngineG0 - 2912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F182::run(($l4 + 1200) & 0xFFFFFFFF, $l1, 1234536);
F182::run(($l4 + 1144) & 0xFFFFFFFF, $l1, 1245480);
F199::run(($l4 + 1112) & 0xFFFFFFFF, $l1, $l2, $l3);
F182::run(($l4 + 968) & 0xFFFFFFFF, $l1, 1234488);
$t0 = F195::run(($l4 + 968) & 0xFFFFFFFF, 10.0);
$l5 = $t0;
do {
if (($addr = $l4 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F178::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI3216($l4 + 1110, 256);
$l6 = $l2 * (0.5);
$l7 = ($l4 + 1504) & 0xFFFFFFFF;
$l8 = ($l4 + 1344) & 0xFFFFFFFF;
$l9 = ($l4 + 1320) & 0xFFFFFFFF;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 1.0;
$l13 = 1.0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l11 + $l13;
$l16 = $l10 + $l12;
$l17 = $l11 + ($l13 * (0.5));
$l18 = $l10 + ($l12 * (0.5));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l14 === 2);
if ($t3) { break 2; }
$t4 = __loadI328U((((($l4 + 1110) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l19 = $t4;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l15 + $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l11 - $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = $l16 + $l23;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = F184::run(($l4 + 1200) & 0xFFFFFFFF);
$t6 = !(($l21 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
F193::run(($l4 + 1048) & 0xFFFFFFFF, ($l4 + 1200) & 0xFFFFFFFF, $l21);
F182::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 2752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t8;
$l29 = (($l28 === 1)) ? $t7 : 2;
$l29 = ((int)((($l29 & 255) === 2))) | $l29;
do {
$t9 = ($l28 < 2);
if ($t9) { break 1; }
F178::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
do {
do {
$t10 = (($l29 & 1) === 0);
if ($t10) { break 1; }
F182::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1247304);
F182::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1234704);
F182::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1245840);
F182::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 1245840);
$t11 = F195::run(($l4 + 2688) & 0xFFFFFFFF, 12.0);
$l3 = $t11;
do {
if (($addr = $l4 + 2688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 < 2);
if ($t13) { break 1; }
F178::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
$t14 = F195::run(($l4 + 2632) & 0xFFFFFFFF, $l3);
$l3 = $t14;
do {
if (($addr = $l4 + 2632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F178::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1245528);
F189::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1051826, 0, 4, 0);
if (($addr = $l4 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t17;
__storeI64($l4 + 1976, $l30);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1968, $t18);
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1960, $t19);
do {
if (($addr = $l4 + 2576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F178::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$t22 = F2365::run(($l4 + 1960) & 0xFFFFFFFF);
$l31 = $t22;
do {
$t23 = ($l30 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 2528) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t25;
$l29 = (($l28 === 1)) ? $t24 : 2;
$l29 = ((int)((($l29 & 255) === 2))) | $l29;
do {
$t26 = ($l28 < 2);
if ($t26) { break 1; }
F178::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t27 = (($l29 & 1) === 0);
if ($t27) { break 1; }
$l30 = 0;
$t28 = F184::run(($l4 + 2800) & 0xFFFFFFFF);
$l32 = $t28;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l32 === $l30);
if ($t29) { break 3; }
F193::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, $l30);
F182::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 2464) & 0xFFFFFFFF, 1246296);
do {
if (($addr = $l4 + 2464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F178::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2072) & 0xFFFFFFFF, 56);
F189::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t32;
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t33;
if (($addr = $l4 + 484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t34;
if (($addr = $l4 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t35;
do {
if (($addr = $l4 + 2408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 < 2);
if ($t37) { break 1; }
F178::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2024, $l35);
__storeI32($l4 + 2020, $l28);
__storeI32($l4 + 2016, $l29);
__storeI64($l4 + 2032, $l34);
$t38 = F225::run(($l4 + 2016) & 0xFFFFFFFF);
$l35 = $t38;
do {
$t39 = ($l34 < 1);
if ($t39) { break 1; }
F64::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
$l33 = ((($l33 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l33;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = ($t40 < 2);
if ($t41) { break 1; }
F178::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
$l3 = 4.0;
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t42 < 2);
if ($t43) { break 2; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l4 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$t45 = ($t44 < 2);
if ($t45) { break 1; }
F178::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246056);
$t46 = F195::run(($l4 + 2352) & 0xFFFFFFFF, 0.0);
$l36 = $t46;
do {
if (($addr = $l4 + 2352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 < 2);
if ($t48) { break 1; }
F178::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$l36 = __fdiv(($l36 * (3.141592653589793)), (180.0));
$t49 = F218::run($l36);
$l37 = $t49;
$t50 = F219::run($l36);
$l36 = $t50;
F182::run(($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1245240);
do {
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 < 2);
if ($t52) { break 1; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$l38 = $l3 * (__u64tof($l33));
$t53 = F195::run(($l4 + 2296) & 0xFFFFFFFF, 7.0);
$l39 = $t53;
do {
if (($addr = $l4 + 2296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = ($t54 < 2);
if ($t55) { break 1; }
F178::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
$l38 = $l38 * (0.6);
$l37 = \abs($l37);
$l36 = \abs($l36);
do {
do {
$t56 = (($l31 & 1) === 0);
if ($t56) { break 1; }
$l3 = ($l38 * $l37) + ($l3 * $l36);
break 2;
} while (false);
$l3 = ($l3 * $l37) + ($l38 * $l36);
} while (false);
$l3 = ($l39 + $l3) + (4.0);
} while (false);
F182::run(($l4 + 2240) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1248216);
F189::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t57;
__storeI64($l4 + 1920, $l30);
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t58;
__storeI64($l4 + 1912, $l33);
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1904, $t59);
do {
if (($addr = $l4 + 2240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = ($t60 < 2);
if ($t61) { break 1; }
F178::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
$l33 = (($l30 < -6917529027641081856)) ? (((($l30 >> 56) & 255)) & 31) : $l33;
do {
$t62 = ($l30 < 1);
if ($t62) { break 1; }
F64::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
do {
$t63 = ($l33 === 0);
if ($t63) { break 1; }
F182::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1235064);
F182::run(($l4 + 2128) & 0xFFFFFFFF, ($l4 + 2184) & 0xFFFFFFFF, 1245840);
do {
if (($addr = $l4 + 2184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = ($t64 < 2);
if ($t65) { break 1; }
F178::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$t66 = F195::run(($l4 + 2128) & 0xFFFFFFFF, 12.0);
$l36 = $t66;
do {
if (($addr = $l4 + 2128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$t68 = ($t67 < 2);
if ($t68) { break 1; }
F178::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l36 + (6.0));
} while (false);
$t69 = (((int)(($l3 <= (0.0)))) === 0);
if ($t69) { break 2; }
} while (false);
if (($addr = $l4 + 1048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$t71 = ($t70 < 2);
if ($t71) { continue 6; }
F178::run(($l4 + 1048) & 0xFFFFFFFF);
continue 6;
} while (false);
F182::run(($l4 + 912) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1245528);
F189::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 912) & 0xFFFFFFFF, 1051826, 0, 4, 0);
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t72;
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t73;
if (($addr = $l4 + 436) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t74;
if (($addr = $l4 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t75;
do {
if (($addr = $l4 + 912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = ($t76 < 2);
if ($t77) { break 1; }
F178::run(($l4 + 912) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1028, $l28);
__storeI32($l4 + 1024, $l40);
__storeI64($l4 + 1040, $l32);
__storeI64($l4 + 1032, $l30);
$l41 = (int)(($l32 < -6917529027641081856));
$l30 = __add64((($l41) ? (((($l32 >> 56) & 255)) & 31) : $l30), -3);
$l42 = ($l30 & 0xFFFFFFFF);
do {
do {
$l43 = (int)(((2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)));
$t78 = $l43;
if ($t78) { break 1; }
do {
do {
do {
$t79 = $l42;
if ($t79 === 0) { break 3; } elseif ($t79 === 1) { break 1; } elseif ($t79 === 2) { break 2; } else { break 3; }
} while (false);
$t80 = __loadI32((($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40));
$t81 = ($t80 !== 1952867692);
if ($t81) { break 3; }
$l44 = $l10 - $l24;
break 4;
} while (false);
$t82 = F21::run(($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40, 1051657, 5);
$t83 = $t82;
if ($t83) { break 2; }
$l44 = $l27;
break 3;
} while (false);
$t84 = F21::run(($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40, 1054172, 3);
$t85 = $t84;
if ($t85) { break 1; }
$l44 = $l26;
break 2;
} while (false);
$l44 = $l25;
} while (false);
$t86 = (($l19 & 1) === 0);
if ($t86) { break 2; }
$l45 = 1.0;
$l29 = 0;
$t87 = F2365::run(($l4 + 1024) & 0xFFFFFFFF);
$l28 = $t87;
do {
$t88 = ((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t88) { break 1; }
do {
do {
do {
$t89 = $l42;
if ($t89 === 0) { break 2; } elseif ($t89 === 1) { break 1; } else { break 2; }
} while (false);
$t90 = __loadI32((($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40));
$t91 = ($t90 === 1952867692);
if ($t91) { break 2; }
break 3;
} while (false);
$t92 = F21::run(($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40, 1054172, 3);
$t93 = $t92;
if ($t93) { break 2; }
} while (false);
$l45 = -1.0;
$l29 = 1;
} while (false);
F182::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1245984);
F182::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1247376);
F182::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1246752);
F182::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1247304);
F182::run(($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1245240);
$t94 = F195::run(($l4 + 2296) & 0xFFFFFFFF, 7.0);
$l36 = $t94;
do {
if (($addr = $l4 + 2296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = ($t95 < 2);
if ($t96) { break 1; }
F178::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1245840);
F182::run(($l4 + 2240) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 1245840);
$t97 = F195::run(($l4 + 2240) & 0xFFFFFFFF, 12.0);
$l37 = $t97;
do {
if (($addr = $l4 + 2240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$t99 = ($t98 < 2);
if ($t99) { break 1; }
F178::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
$t100 = F195::run(($l4 + 2184) & 0xFFFFFFFF, $l37);
$l46 = $t100;
do {
if (($addr = $l4 + 2184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
$t102 = ($t101 < 2);
if ($t102) { break 1; }
F178::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$l36 = $l45 * $l36;
F182::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1234704);
F182::run(($l4 + 2128) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1234776);
if (($addr = $l4 + 2136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t104;
$l47 = (($l31 === 1)) ? $t103 : 2;
$l47 = ((int)((($l47 & 255) === 2))) | $l47;
do {
$t105 = ($l31 < 2);
if ($t105) { break 1; }
F178::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
$l48 = ($l29) ? 3 : 5;
$l49 = ($l29) ? 1059339 : 1050812;
$l50 = $l44 + $l36;
$l51 = $l50 + (($l45 * $l46) * (0.5));
$l52 = $l46 * (0.6);
$l53 = -100000.0;
$l54 = 0.0;
$l55 = 0;
$t106 = F184::run(($l4 + 2632) & 0xFFFFFFFF);
$l35 = $t106;
$l47 = $l47 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l55;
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
do {
$t107 = !(($l30 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t107) { break 1; }
F193::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF, $l30);
F182::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1234152);
$t108 = F195::run(($l4 + 2072) & 0xFFFFFFFF, 0.0);
$l36 = $t108;
do {
if (($addr = $l4 + 2072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$t110 = ($t109 < 2);
if ($t110) { break 1; }
F178::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, 1246248);
$l37 = $l12 * $l36;
$l36 = $l13 * ((1.0) - $l36);
if (($addr = $l4 + 2016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t111;
if (($addr = $l4 + 2024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$l31 = ((int)(($l29 === 1))) & $t112;
do {
$t113 = ($l29 < 2);
if ($t113) { break 1; }
F178::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
$l37 = $l10 + $l37;
$l36 = $l11 + $l36;
$t114 = ($l31 === 0);
if ($t114) { break 4; }
F182::run(($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, 1246344);
$t115 = (($l28 & 1) === 0);
if ($t115) { break 2; }
F201::run($l0, $l10, $l36, $l16, $l36, ($l4 + 2520) & 0xFFFFFFFF, 1246224);
if (($addr = $l4 + 2520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = ($t116 >= 2);
if ($t117) { break 3; }
break 4;
} while (false);
do {
if (($addr = $l4 + 2632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$t119 = ($t118 < 2);
if ($t119) { break 1; }
F178::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$t121 = ($t120 < 2);
if ($t121) { break 1; }
F178::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t122 = \ord($__bloodpdfEngineM[$addr]);
$t123 = ($t122 < 2);
if ($t123) { break 1; }
F178::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t124 = \ord($__bloodpdfEngineM[$addr]);
$t125 = ($t124 < 2);
if ($t125) { break 1; }
F178::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1680) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 1680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t127;
$l31 = (($l29 === 1)) ? $t126 : 2;
$l31 = ((int)((($l31 & 255) === 2))) | $l31;
do {
$t128 = ($l29 < 2);
if ($t128) { break 1; }
F178::run(($l4 + 1680) & 0xFFFFFFFF);
} while (false);
$t129 = (($l31 & 1) === 0);
if ($t129) { break 5; }
F182::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246344);
do {
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t130 = \ord($__bloodpdfEngineM[$addr]);
$t131 = ($t130 < 2);
if ($t131) { break 1; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$t132 = (($l28 & 1) === 0);
if ($t132) { break 6; }
F201::run($l0, $l44, $l11, $l44, $l15, ($l4 + 2408) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 2408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t133 = \ord($__bloodpdfEngineM[$addr]);
$t134 = ($t133 < 2);
if ($t134) { break 8; }
$l29 = ($l4 + 2408) & 0xFFFFFFFF;
break 7;
} while (false);
F201::run($l0, $l37, $l11, $l37, $l15, ($l4 + 2520) & 0xFFFFFFFF, 1246224);
if (($addr = $l4 + 2520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t135 = \ord($__bloodpdfEngineM[$addr]);
$t136 = ($t135 < 2);
if ($t136) { break 2; }
} while (false);
F178::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1960) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 1968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t137 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 1960) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t138;
$l31 = (($l29 === 1)) ? $t137 : 2;
$l31 = ((int)((($l31 & 255) === 2))) | $l31;
do {
$t139 = ($l29 < 2);
if ($t139) { break 1; }
F178::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
do {
$t140 = (($l31 & 1) === 0);
if ($t140) { break 1; }
F182::run(($l4 + 1904) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 1246704);
$t141 = F195::run(($l4 + 1904) & 0xFFFFFFFF, 4.0);
$l38 = $t141;
do {
if (($addr = $l4 + 1904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = ($t142 < 2);
if ($t143) { break 1; }
F178::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 1246344);
$l38 = $l44 + ($l45 * $l38);
do {
do {
$t144 = (($l28 & 1) === 0);
if ($t144) { break 1; }
F201::run($l0, $l44, $l36, $l38, $l36, ($l4 + 2464) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 2464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
$t146 = ($t145 >= 2);
if ($t146) { break 2; }
break 3;
} while (false);
F201::run($l0, $l37, $l44, $l37, $l38, ($l4 + 2464) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 2464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t147 = \ord($__bloodpdfEngineM[$addr]);
$t148 = ($t147 < 2);
if ($t148) { break 2; }
} while (false);
F178::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1848) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 1856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 1848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t150 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t150;
$l31 = (($l29 === 1)) ? $t149 : 2;
$l31 = ((int)((($l31 & 255) === 2))) | $l31;
do {
$t151 = ($l29 < 2);
if ($t151) { break 1; }
F178::run(($l4 + 1848) & 0xFFFFFFFF);
} while (false);
do {
do {
$t152 = (($l31 & 1) === 0);
if ($t152) { break 1; }
F182::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1246296);
do {
if (($addr = $l4 + 2576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$t154 = ($t153 < 2);
if ($t154) { break 1; }
F178::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1792) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, 56);
F189::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 1792) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t155;
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t156;
if (($addr = $l4 + 388) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t157;
if (($addr = $l4 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t158;
do {
if (($addr = $l4 + 1792) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t159 = \ord($__bloodpdfEngineM[$addr]);
$t160 = ($t159 < 2);
if ($t160) { break 1; }
F178::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1616, $l33);
__storeI64($l4 + 1608, $l34);
__storeI32($l4 + 1604, $l29);
__storeI32($l4 + 1600, $l31);
$t161 = F225::run(($l4 + 1600) & 0xFFFFFFFF);
$t162 = F197::run($l6, (($l46 * (__u64tof($t161))) * (0.3)) + (2.0));
$l38 = $t162;
$t163 = F236::run($l37, $l38, $l2 - $l38);
$l39 = $t163;
F182::run(($l4 + 1736) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1246056);
$t164 = F195::run(($l4 + 1736) & 0xFFFFFFFF, 0.0);
$l56 = $t164;
do {
if (($addr = $l4 + 1736) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$t166 = ($t165 < 2);
if ($t166) { break 1; }
F178::run(($l4 + 1736) & 0xFFFFFFFF);
} while (false);
$l37 = $l52;
do {
$l29 = $l28 & 1;
$t167 = $l29;
if ($t167) { break 1; }
$t168 = F218::run(__fdiv(($l56 * (3.141592653589793)), (180.0)));
$l37 = $l38 * (\abs($t168));
} while (false);
$t169 = $l47;
if ($t169) { break 2; }
$l30 = $l55;
break 8;
} while (false);
if (($addr = $l4 + 2576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$t171 = ($t170 < 2);
if ($t171) { break 8; }
F178::run(($l4 + 2576) & 0xFFFFFFFF);
break 8;
} while (false);
$t172 = (((int)(((\abs(((($l29) ? $l36 : $l39) - $l53))) < (($l54 + $l37) + (2.0))))) === 0);
if ($t172) { break 6; }
do {
if (($addr = $l4 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l4 + 1600) & 0xFFFFFFFF);
} while (false);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t175 = \ord($__bloodpdfEngineM[$addr]);
$t176 = ($t175 < 2);
if ($t176) { break 3; }
$l29 = ($l4 + 2856) & 0xFFFFFFFF;
break 2;
} while (false);
F201::run($l0, $l10, $l44, $l16, $l44, ($l4 + 2408) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 2408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$t178 = ($t177 < 2);
if ($t178) { break 2; }
$l29 = ($l4 + 2408) & 0xFFFFFFFF;
} while (false);
F178::run($l29);
} while (false);
F182::run(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1248216);
F189::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 1624) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t179;
__storeI64($l4 + 1544, $l34);
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t180;
__storeI64($l4 + 1536, $l33);
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1528, $t181);
$l30 = $l34;
do {
if (($addr = $l4 + 1624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t182 = \ord($__bloodpdfEngineM[$addr]);
$t183 = ($t182 < 2);
if ($t183) { break 1; }
F178::run(($l4 + 1624) & 0xFFFFFFFF);
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t184;
if (($addr = $l4 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t185;
} while (false);
do {
do {
do {
$t186 = (((($l30 < -6917529027641081856)) ? (((($l30 >> 56) & 255)) & 31) : $l33) !== 0);
if ($t186) { break 1; }
$t187 = ($l34 < 1);
if ($t187) { break 3; }
break 2;
} while (false);
F182::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1235064);
F182::run(($l4 + 1424) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1245840);
$t188 = F195::run(($l4 + 1424) & 0xFFFFFFFF, 12.0);
$l36 = $t188;
do {
if (($addr = $l4 + 1424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t189 = \ord($__bloodpdfEngineM[$addr]);
$t190 = ($t189 < 2);
if ($t190) { break 1; }
F178::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
$l36 = $l44 + ($l45 * (($l3 + ($l36 * (-0.5))) + (-3.0)));
do {
$t191 = (($l28 & 1) === 0);
if ($t191) { break 1; }
__fill($__bloodpdfEngineM, ($l4 + 1480) & 0xFFFFFFFF, 0, 48);
F228::run(($l4 + 1368) & 0xFFFFFFFF, $l45 * (-90.0));
F206::run(($l4 + 1480) & 0xFFFFFFFF, 1246056, ($l4 + 1368) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
$t193 = ($t192 < 2);
if ($t193) { break 1; }
F178::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t194);
if (($addr = $l4 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t195);
if (($addr = $l4 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t196);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t197);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t198);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t199);
__storeI328($l4 + 1312, 5);
F210::run(($l4 + 1256) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
F178::run(($l4 + 1312) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$t201 = ($t200 < 2);
if ($t201) { break 1; }
F178::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
F204::run($l0, ($l4 + 1528) & 0xFFFFFFFF, $l36, $l17, 1247160, ($l4 + 1256) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 12.0, 1246608);
do {
if (($addr = $l4 + 1256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t202 = \ord($__bloodpdfEngineM[$addr]);
$t203 = ($t202 < 2);
if ($t203) { break 1; }
F178::run(($l4 + 1256) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t205 = ($t204 >= 1);
if ($t205) { break 2; }
break 3;
} while (false);
F204::run($l0, ($l4 + 1528) & 0xFFFFFFFF, $l18, $l36, 1247160, ($l4 + 2352) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 12.0, 1246608);
do {
if (($addr = $l4 + 2352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t206 = \ord($__bloodpdfEngineM[$addr]);
$t207 = ($t206 < 2);
if ($t207) { break 1; }
F178::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t209 = ($t208 < 1);
if ($t209) { break 2; }
} while (false);
F64::run(($l4 + 1528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t210 = \ord($__bloodpdfEngineM[$addr]);
$t211 = ($t210 >= 2);
if ($t211) { break 6; }
break 7;
} while (false);
do {
do {
$t212 = ($l29 === 0);
if ($t212) { break 1; }
__storeI64($l4 + 1592, 0);
__storeI64($l4 + 1584, $l48);
__storeI32($l4 + 1580, 0);
__storeI32($l4 + 1576, $l49);
F204::run($l0, ($l4 + 1600) & 0xFFFFFFFF, $l50, $l36, ($l4 + 1576) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, $l46, 1247520);
do {
if (($addr = $l4 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F64::run(($l4 + 1576) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t216 = ($t215 < 1);
if ($t216) { break 2; }
F64::run(($l4 + 1600) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 1568, 0);
__storeI32($l4 + 1556, 0);
$l29 = (int)((($l45 * $l56) > (0.0)));
$l31 = (int)(($l56 == (0.0)));
__storeI64($l4 + 1560, ($l31) ? 6 : (($l29) ? 3 : 5));
__storeI32($l4 + 1552, ($l31) ? 1058519 : (($l29) ? 1059339 : 1050812));
F204::run($l0, ($l4 + 1600) & 0xFFFFFFFF, $l39, $l51, ($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, $l46, 1247520);
do {
if (($addr = $l4 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t218 = ($t217 < 1);
if ($t218) { break 1; }
F64::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F64::run(($l4 + 1600) & 0xFFFFFFFF);
} while (false);
$l54 = $l37;
$l53 = $l39;
break 2;
} while (false);
$l54 = $l37;
$l53 = $l36;
} while (false);
$l55 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
continue 1;
}
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t221 = $l19 & 1;
if ($t221) { continue 10; }
$t222 = F196::run($l24, $l5);
$l3 = $t222;
$t223 = F196::run($l22, $l5);
$l36 = $t223;
if (($addr = $l4 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t224;
if (($addr = $l4 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l3 + $l37;
$t226 = F196::run($l23, $l5);
$t227 = F196::run(1.0, (($l37 + $t225) - $l10) - $t226);
$l12 = $t227;
if (($addr = $l4 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t228;
if (($addr = $l4 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l36 + $l3;
$t230 = F196::run($l20, $l5);
$t231 = F196::run(1.0, (($l3 + $t229) - $l11) - $t230);
$l13 = $t231;
continue 12;
} while (false);
if (($addr = $l4 + 1048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t232 = \ord($__bloodpdfEngineM[$addr]);
$t233 = ($t232 < 2);
if ($t233) { break 2; }
} while (false);
F178::run(($l4 + 1048) & 0xFFFFFFFF);
} while (false);
$l29 = 0;
$t234 = $l43;
if ($t234) { break 3; }
$l28 = ($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40;
do {
do {
$t235 = $l42;
if ($t235 === 0) { break 2; } elseif ($t235 === 1) { break 1; } elseif ($t235 === 2) { break 4; } else { break 2; }
} while (false);
if (($addr = $l28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t237 = ($t236 !== 1952867692);
if ($t237) { break 4; }
do {
$t238 = ($l32 < 1);
if ($t238) { break 1; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
} while (false);
$l24 = $l24 + $l3;
continue 2;
} while (false);
break;
}
$t239 = F21::run($l28, 1054172, 3);
$l29 = (int)(($t239 === 0));
break 2;
} while (false);
$t240 = F21::run($l28, 1051657, 5);
$t241 = $t240;
if ($t241) { break 1; }
do {
$t242 = ($l32 < 1);
if ($t242) { break 1; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
} while (false);
$l23 = $l23 + $l3;
continue 2;
} while (false);
break;
}
do {
$t243 = ($l32 < 1);
if ($t243) { break 1; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
} while (false);
do {
$t244 = ($l29 === 0);
if ($t244) { break 1; }
$l22 = $l22 + $l3;
continue 2;
} while (false);
break;
}
$l20 = $l20 + $l3;
continue 1;
}
break;
}
} while (false);
break;
}
do {
if (($addr = $l4 + 1144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t245 = \ord($__bloodpdfEngineM[$addr]);
$t246 = ($t245 < 2);
if ($t246) { break 1; }
F178::run(($l4 + 1144) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$t248 = ($t247 < 2);
if ($t248) { break 1; }
F178::run(($l4 + 1200) & 0xFFFFFFFF);
} while (false);
__storeI3216($l4 + 904, 0);
__storeI64($l4 + 896, 4607182418800017408);
__storeI64($l4 + 888, 4607182418800017408);
__storeI64($l4 + 880, 4607182418800017408);
__storeI64($l4 + 872, 0);
__storeI64($l4 + 864, 4607182418800017408);
__storeI64($l4 + 856, 0);
__storeF64($l4 + 848, $l13);
__storeF64($l4 + 840, $l12);
__storeF64($l4 + 832, $l11);
__storeF64($l4 + 824, $l10);
F182::run(($l4 + 768) & 0xFFFFFFFF, $l1, 1233528);
F2366::run($l0, ($l4 + 824) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1);
F182::run(($l4 + 552) & 0xFFFFFFFF, $l1, 1244712);
F192::run($l0, ($l4 + 552) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t249 = \ord($__bloodpdfEngineM[$addr]);
$t250 = ($t249 < 2);
if ($t250) { break 1; }
F178::run(($l4 + 552) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 712) & 0xFFFFFFFF, $l1, 1247208);
__storeI64($l4 + 704, 0);
__storeI64($l4 + 696, 0);
__storeI64($l4 + 688, 0);
__storeI64($l4 + 664, 0);
__storeI64($l4 + 672, 0);
__storeI64($l4 + 680, 0);
$l30 = 0;
$l57 = 0;
$l48 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t251 = F184::run(($l4 + 712) & 0xFFFFFFFF);
$t252 = !(($l48 ^ \PHP_INT_MIN) < ($t251 ^ \PHP_INT_MIN));
if ($t252) { break 1; }
F193::run(($l4 + 608) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, $l48);
F182::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1244496);
do {
$t253 = F2367::run(($l4 + 2856) & 0xFFFFFFFF);
$t254 = $t253 & 1;
if ($t254) { break 1; }
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t255 = \ord($__bloodpdfEngineM[$addr]);
$t256 = ($t255 < 2);
if ($t256) { break 4; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
break 4;
} while (false);
F182::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234752);
if (($addr = $l4 + 2696) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t257 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t257;
do {
if (($addr = $l4 + 2688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t258 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t258;
$t259 = ($l29 < 2);
if ($t259) { break 1; }
F178::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1245264);
F189::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF, 1059850, 0, 7, 0);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t260;
__storeI64($l4 + 2256, $l58);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2248, $t261);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2240, $t262);
do {
if (($addr = $l4 + 2632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t263 = \ord($__bloodpdfEngineM[$addr]);
$t264 = ($t263 < 2);
if ($t264) { break 1; }
F178::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1234272);
$t265 = F195::run(($l4 + 2576) & 0xFFFFFFFF, 1.0);
$l3 = $t265;
do {
if (($addr = $l4 + 2576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t266 = \ord($__bloodpdfEngineM[$addr]);
$t267 = ($t266 < 2);
if ($t267) { break 1; }
F178::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$l29 = (int)(($l29 === 1));
F208::run(($l4 + 336) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2200, $t268);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2192, $t269);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2184, $t270);
F182::run(($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1234872);
if (($addr = $l4 + 2520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t271;
if (($addr = $l4 + 2528) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t272 = \ord($__bloodpdfEngineM[$addr]);
$l47 = ((int)(($l31 === 1))) & $t272;
do {
$t273 = ($l31 < 2);
if ($t273) { break 1; }
F178::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
$l29 = $l29 & $l28;
do {
$t274 = ($l47 === 0);
if ($t274) { break 1; }
do {
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t275 = \ord($__bloodpdfEngineM[$addr]);
$t276 = ($t275 < 2);
if ($t276) { break 1; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
F2368::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF, $l29, 0, 0, 1);
do {
if (($addr = $l4 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t277;
$t278 = ($l30 === 0);
if ($t278) { break 1; }
F187::run($l0, 1234824);
if (($addr = $l4 + 2800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t279;
F212::run($l0, $l28, $l30);
do {
if (($addr = $l4 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t281 = ($t280 === 0);
if ($t281) { break 1; }
F85::run($l28);
} while (false);
__storeI64($l4 + 2760, 0);
__storeI64($l4 + 2752, 8);
__storeI32($l4 + 2748, 0);
__storeI32($l4 + 2744, 1090600);
F190::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t282;
__storeI64($l4 + 2480, $l30);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2472, $t283);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2464, $t284);
do {
$t285 = ($l58 < 1);
if ($t285) { break 1; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
F191::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF);
do {
$t286 = ($l30 < 1);
if ($t286) { break 1; }
F64::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2744) & 0xFFFFFFFF, 1090171, 16, 3790236783);
F191::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t288 = ($t287 < 1);
if ($t288) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2744) & 0xFFFFFFFF, 1068167, 3, 3790236783);
F187::run($l0, ($l4 + 2744) & 0xFFFFFFFF);
if (($addr = $l4 + 2760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t290 = ($t289 < 1);
if ($t290) { break 5; }
F64::run(($l4 + 2744) & 0xFFFFFFFF);
break 5;
} while (false);
do {
if (($addr = $l4 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ($t291 === 0);
if ($t292) { break 1; }
$t293 = __loadI6432U($l4 + 2800);
F85::run($t293);
} while (false);
do {
if (($addr = $l4 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t295 = ($t294 < 1);
if ($t295) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$t296 = ($l58 < 1);
if ($t296) { break 4; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
break 4;
} while (false);
F182::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1233600);
F183::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 2464) & 0xFFFFFFFF);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t297;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t298;
do {
if (($addr = $l4 + 2464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t299 = \ord($__bloodpdfEngineM[$addr]);
$t300 = ($t299 < 2);
if ($t300) { break 1; }
F178::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
do {
$t301 = ($l21 !== 1);
if ($t301) { break 1; }
F193::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, $l30);
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2744) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 2744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t302 = \ord($__bloodpdfEngineM[$addr]);
$t303 = ($t302 <= 1);
if ($t303) { break 2; }
F244::run(($l4 + 2744) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l4 + 712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t304 = \ord($__bloodpdfEngineM[$addr]);
$t305 = ($t304 >= 2);
if ($t305) { break 4; }
break 5;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 56);
F182::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1234920);
__storeI64($l4 + 2144, 0);
__storeI64($l4 + 2136, 8);
__storeI32($l4 + 2132, 0);
__storeI32($l4 + 2128, 1088672);
F185::run(($l4 + 2128) & 0xFFFFFFFF, $l48);
F246::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2128) & 0xFFFFFFFF);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1808, $t306);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1800, $t307);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1792, $t308);
do {
if (($addr = $l4 + 2408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t309 = \ord($__bloodpdfEngineM[$addr]);
$t310 = ($t309 < 2);
if ($t310) { break 1; }
F178::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t312 = ($t311 < 1);
if ($t312) { break 1; }
F64::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
F190::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 1792) & 0xFFFFFFFF);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2088, $t313);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2080, $t314);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2072, $t315);
do {
if (($addr = $l4 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t317 = ($t316 < 1);
if ($t317) { break 1; }
F64::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1233840);
if (($addr = $l4 + 2352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t318 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t318;
if (($addr = $l4 + 2360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t319 = \ord($__bloodpdfEngineM[$addr]);
$l31 = ((int)(($l28 === 1))) & $t319;
do {
$t320 = ($l28 < 2);
if ($t320) { break 1; }
F178::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$l47 = $l29 ^ $l31;
$l19 = $l47 ^ 1;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t321 = ($l30 === 2);
if ($t321) { break 1; }
__storeI64($l4 + 2032, 0);
__storeI64($l4 + 2024, 5);
__storeI32($l4 + 2020, 0);
$l28 = (int)(($l30 === 0));
__storeI32($l4 + 2016, ($l28) ? 1057336 : 1050386);
F2368::run(($l4 + 1680) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF, $l29, $l47 ^ $l28, (int)(($l21 === 0)), 0);
if (($addr = $l4 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t322;
if (($addr = $l4 + 1680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t323;
if (($addr = $l4 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t324;
F2368::run(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF, $l29, $l28 ^ $l19, 0, 0);
if (($addr = $l4 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t325;
if (($addr = $l4 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t326;
do {
$t327 = ($l33 === 0);
if ($t327) { break 1; }
if (($addr = $l4 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t328;
$t329 = (((int)(($l32 === 0))) === 0);
if ($t329) { break 3; }
} while (false);
do {
$t330 = ($l35 === 0);
if ($t330) { break 1; }
F85::run($l28);
} while (false);
do {
$t331 = ($l34 === 0);
if ($t331) { break 1; }
F85::run($l31);
} while (false);
if (($addr = $l4 + 2032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t333 = ($t332 < 1);
if ($t333) { break 4; }
$l28 = ($l4 + 2016) & 0xFFFFFFFF;
break 3;
} while (false);
do {
if (($addr = $l4 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t335 = ($t334 < 1);
if ($t335) { break 1; }
F64::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t336 = \ord($__bloodpdfEngineM[$addr]);
$t337 = ($t336 < 2);
if ($t337) { break 1; }
F178::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t339 = ($t338 < 1);
if ($t339) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
do {
$t340 = ($l58 < 1);
if ($t340) { break 1; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t341 = \ord($__bloodpdfEngineM[$addr]);
$t342 = ($t341 < 2);
if ($t342) { break 5; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
break 5;
} while (false);
F182::run(($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, ($l4 + 2016) & 0xFFFFFFFF);
F246::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t343;
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t344;
if (($addr = $l4 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t345;
if (($addr = $l4 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t346;
do {
if (($addr = $l4 + 2296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t347 = \ord($__bloodpdfEngineM[$addr]);
$t348 = ($t347 < 2);
if ($t348) { break 1; }
F178::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1752, $l14);
__storeI64($l4 + 1744, $l55);
__storeI32($l4 + 1740, $l40);
__storeI32($l4 + 1736, $l41);
F190::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 1736) & 0xFFFFFFFF);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t349;
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t350;
if (($addr = $l4 + 228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t351;
if (($addr = $l4 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t352;
do {
if (($addr = $l4 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t354 = ($t353 < 1);
if ($t354) { break 1; }
F64::run(($l4 + 1736) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1976, $l14);
__storeI64($l4 + 1968, $l55);
__storeI32($l4 + 1964, $l40);
__storeI32($l4 + 1960, $l41);
__storeI64($l4 + 1920, 0);
__storeI64($l4 + 1912, 20);
__storeI32($l4 + 1908, 0);
__storeI32($l4 + 1904, 1090852);
F191::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 1904) & 0xFFFFFFFF);
F186::run(($l4 + 1904) & 0xFFFFFFFF, 1088715, 1, 3790236783);
F191::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 1904) & 0xFFFFFFFF);
F186::run(($l4 + 1904) & 0xFFFFFFFF, 1090904, 11, 3790236783);
F187::run($l0, ($l4 + 1904) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t356 = ($t355 < 1);
if ($t356) { break 1; }
F64::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
F212::run($l0, $l31, $l33);
do {
$t357 = ($l34 === 0);
if ($t357) { break 1; }
F85::run($l31);
} while (false);
F187::run($l0, 1234368);
F212::run($l0, $l28, $l32);
do {
$t358 = ($l35 === 0);
if ($t358) { break 1; }
F85::run($l28);
} while (false);
__storeI64($l4 + 1864, 0);
__storeI64($l4 + 1856, 8);
__storeI32($l4 + 1852, 0);
__storeI32($l4 + 1848, 1090600);
F191::run(($l4 + 1960) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t360 = ($t359 < 1);
if ($t360) { break 1; }
F64::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1090171, 16, 3790236783);
F191::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1090093, 18, 3790236783);
F191::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1088715, 1, 3790236783);
F191::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t362 = ($t361 < 1);
if ($t362) { break 1; }
F64::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1068166, 4, 3790236783);
F187::run($l0, ($l4 + 1848) & 0xFFFFFFFF);
if (($addr = $l4 + 1864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t364 = ($t363 <= 0);
if ($t364) { break 2; }
$l28 = ($l4 + 1848) & 0xFFFFFFFF;
} while (false);
F64::run($l28);
} while (false);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
continue 1;
}
} while (false);
F207::run(($l4 + 176) & 0xFFFFFFFF, $l1, $l48);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t365;
__storeI64($l4 + 544, $l21);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 536, $t366);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 528, $t367);
F182::run(($l4 + 2240) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234752);
if (($addr = $l4 + 2248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t368 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t368;
do {
if (($addr = $l4 + 2240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t369 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t369;
$t370 = ($l31 < 2);
if ($t370) { break 1; }
F178::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246128);
F189::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 2184) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t371;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t372;
if (($addr = $l4 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t373;
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t374;
do {
if (($addr = $l4 + 2184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t375 = \ord($__bloodpdfEngineM[$addr]);
$t376 = ($t375 < 2);
if ($t376) { break 1; }
F178::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1328, $l35);
__storeI64($l4 + 1320, $l33);
__storeI32($l4 + 1316, $l47);
__storeI32($l4 + 1312, $l28);
F182::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245360);
F182::run(($l4 + 2128) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246080);
F189::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 2128) & 0xFFFFFFFF, 1058526, 0, 6, 0);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t377;
__storeI64($l4 + 1272, $l14);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1264, $t378);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1256, $t379);
do {
if (($addr = $l4 + 2128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t380 = \ord($__bloodpdfEngineM[$addr]);
$t381 = ($t380 < 2);
if ($t381) { break 1; }
F178::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245816);
$t382 = F195::run(($l4 + 2072) & 0xFFFFFFFF, 6.0);
$l39 = $t382;
do {
if (($addr = $l4 + 2072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t383 = \ord($__bloodpdfEngineM[$addr]);
$t384 = ($t383 < 2);
if ($t384) { break 1; }
F178::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1244568);
$t385 = F195::run(($l4 + 2016) & 0xFFFFFFFF, 0.0);
$l56 = $t385;
do {
if (($addr = $l4 + 2016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t386 = \ord($__bloodpdfEngineM[$addr]);
$t387 = ($t386 < 2);
if ($t387) { break 1; }
F178::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
$l31 = (int)(($l31 === 1));
F182::run(($l4 + 1960) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1244856);
if (($addr = $l4 + 1968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t388 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t388;
do {
if (($addr = $l4 + 1960) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t389 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t389;
$t390 = ($l19 < 2);
if ($t390) { break 1; }
F178::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
$l19 = (int)(($l19 === 1));
$l31 = $l31 & $l29;
F182::run(($l4 + 1904) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234176);
$t391 = F195::run(($l4 + 1904) & 0xFFFFFFFF, 0.0);
$l3 = $t391;
do {
if (($addr = $l4 + 1904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t392 = \ord($__bloodpdfEngineM[$addr]);
$t393 = ($t392 < 2);
if ($t393) { break 1; }
F178::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
$l29 = $l19 & $l47;
$l30 = 0;
__storeI64($l4 + 1216, 0);
__storeI64($l4 + 1208, 0);
__storeI64($l4 + 1200, 0);
F182::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1247472);
$l46 = $l3 * (($l31) ? $l13 : $l12);
$l47 = (int)(($l35 < -6917529027641081856));
$l19 = ($l47) ? (($l4 + 1312) & 0xFFFFFFFF) : $l28;
$l55 = ($l47) ? (((($l35 >> 56) & 255)) & 31) : $l33;
$l32 = (\is_int($v64 = $l55 + -3) ? $v64 : __add64($l55, -3));
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t394 = F184::run(($l4 + 2408) & 0xFFFFFFFF);
$l34 = $t394;
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t395;
if (($addr = $l4 + 1200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t396;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t397 = !(($l30 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t397) { break 2; }
F193::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, $l30);
if (($addr = $l4 + 2352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t398 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t398;
$t399 = $l28;
if ($t399) { break 3; }
do {
$t400 = $l29;
if ($t400) { break 1; }
F2369::run($l0, ($l4 + 688) & 0xFFFFFFFF, $l47, $l33, ($l4 + 608) & 0xFFFFFFFF, $l31, ($l4 + 528) & 0xFFFFFFFF);
$l33 = (($l33 === 0)) ? $l33 : 0;
} while (false);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
continue 1;
}
} while (false);
__storeI64($l4 + 1208, $l33);
do {
if (($addr = $l4 + 2408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t401 = \ord($__bloodpdfEngineM[$addr]);
$t402 = ($t401 < 2);
if ($t402) { break 1; }
F178::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
do {
$t403 = ($l14 < 1);
if ($t403) { break 1; }
F64::run(($l4 + 1256) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t404 = \ord($__bloodpdfEngineM[$addr]);
$t405 = ($t404 < 2);
if ($t405) { break 1; }
F178::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
$t406 = ($l35 >= 1);
if ($t406) { break 3; }
break 4;
} while (false);
__storeI64($l4 + 1208, $l33);
F2370::run(($l4 + 104) & 0xFFFFFFFF, $l31, ($l4 + 2352) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t407;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t408;
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t409;
F182::run(($l4 + 1848) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1245360);
F210::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 2464) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t410 = \ord($__bloodpdfEngineM[$addr]);
$t411 = ($t410 < 2);
if ($t411) { break 1; }
F178::run(($l4 + 1848) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 56);
do {
do {
do {
do {
do {
do {
do {
$t412 = ((3 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t412) { break 1; }
do {
do {
$t413 = ($l32 & 0xFFFFFFFF);
if ($t413 === 0) { break 2; } elseif ($t413 === 1) { break 3; } elseif ($t413 === 2) { break 3; } elseif ($t413 === 3) { break 1; } else { break 2; }
} while (false);
$t414 = F21::run($l19, 1058549, 6);
$t415 = $t414;
if ($t415) { break 2; }
break 3;
} while (false);
$t416 = F21::run($l19, 1054016, 3);
$t417 = ($t416 === 0);
if ($t417) { break 3; }
} while (false);
$t418 = F74::run(($l4 + 1200) & 0xFFFFFFFF, 24, 1799110705);
$l47 = $t418;
__storeF64($l47 + 16, $l38);
__storeF64($l47 + 8, $l3);
__storeF64($l47, $l36);
} while (false);
F182::run(($l4 + 1792) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1245816);
$t419 = F195::run(($l4 + 1792) & 0xFFFFFFFF, $l39);
$l37 = $t419;
do {
if (($addr = $l4 + 1792) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t420 = \ord($__bloodpdfEngineM[$addr]);
$t421 = ($t420 < 2);
if ($t421) { break 1; }
F178::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1736) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1233768);
$t422 = F195::run(($l4 + 1736) & 0xFFFFFFFF, $l37 * (0.5));
$l37 = $t422;
do {
if (($addr = $l4 + 1736) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t423 = \ord($__bloodpdfEngineM[$addr]);
$t424 = ($t423 < 2);
if ($t424) { break 1; }
F178::run(($l4 + 1736) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1680) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1246080);
F246::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 1680) & 0xFFFFFFFF, ($l4 + 1256) & 0xFFFFFFFF);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t425;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t426;
if (($addr = $l4 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t427;
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t428;
do {
if (($addr = $l4 + 1680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t429 = \ord($__bloodpdfEngineM[$addr]);
$t430 = ($t429 < 2);
if ($t430) { break 1; }
F178::run(($l4 + 1680) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1160, $l33);
__storeI64($l4 + 1152, $l34);
__storeI32($l4 + 1148, $l47);
__storeI32($l4 + 1144, $l40);
F182::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1244568);
do {
$t431 = ($l28 === 1);
if ($t431) { break 1; }
F178::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$l11 = ($l31) ? $l36 : $l3;
$l10 = ($l31) ? $l3 : $l36;
__copy($__bloodpdfEngineM, ($l4 + 1624) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 56);
$t432 = F195::run(($l4 + 1624) & 0xFFFFFFFF, $l56);
$l44 = $t432;
do {
if (($addr = $l4 + 1624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t433 = \ord($__bloodpdfEngineM[$addr]);
$t434 = ($t433 < 2);
if ($t434) { break 1; }
F178::run(($l4 + 1624) & 0xFFFFFFFF);
} while (false);
F211::run(($l4 + 664) & 0xFFFFFFFF, $l10, $l11, $l37 + $l37, ($l4 + 1144) & 0xFFFFFFFF, $l44, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
do {
$t435 = ($l33 < 1);
if ($t435) { break 1; }
F64::run(($l4 + 1144) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t436 = \ord($__bloodpdfEngineM[$addr]);
$t437 = ($t436 < 2);
if ($t437) { break 3; }
break 2;
} while (false);
do {
$t438 = ($l28 === 1);
if ($t438) { break 1; }
F178::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
F2371::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, $l36, $l46);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t439;
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t440;
F182::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1247136);
F182::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1233624);
$t441 = F195::run(($l4 + 2856) & 0xFFFFFFFF, 0.9);
$l10 = $t441;
do {
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t442 = \ord($__bloodpdfEngineM[$addr]);
$t443 = ($t442 < 2);
if ($t443) { break 1; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$t444 = F195::run(($l4 + 2800) & 0xFFFFFFFF, $l37 * $l10);
$l37 = $t444;
do {
if (($addr = $l4 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t445 = \ord($__bloodpdfEngineM[$addr]);
$t446 = ($t445 < 2);
if ($t446) { break 1; }
F178::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1233552);
$t447 = F195::run(($l4 + 2744) & 0xFFFFFFFF, $l37);
$l10 = $t447;
do {
if (($addr = $l4 + 2744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t448 = \ord($__bloodpdfEngineM[$addr]);
$t449 = ($t448 < 2);
if ($t449) { break 1; }
F178::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
$t450 = F197::run($l37, $l10);
$l37 = $t450;
F182::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234392);
$l10 = $l37 * (-0.5);
$t451 = F195::run(($l4 + 2688) & 0xFFFFFFFF, 0.0);
$l44 = $t451;
$l53 = \abs(($l3 - $l38));
do {
if (($addr = $l4 + 2688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t452 = \ord($__bloodpdfEngineM[$addr]);
$t453 = ($t452 < 2);
if ($t453) { break 1; }
F178::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
$l11 = $l11 + $l10;
$t454 = F196::run($l53, $l44);
$l10 = $t454;
$l44 = (($l3 < $l38)) ? ($l38 - $l10) : $l38;
do {
do {
$t455 = ($l31 === 0);
if ($t455) { break 1; }
F2372::run($l0, $l44, $l11, $l10, $l37, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
break 2;
} while (false);
F2372::run($l0, $l11, $l44, $l37, $l10, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
} while (false);
$l37 = 0.0;
if (($addr = $l4 + 2296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t456 = \ord($__bloodpdfEngineM[$addr]);
$t457 = ($t456 < 2);
if ($t457) { break 3; }
} while (false);
F178::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
$l40 = 0;
$t458 = ($l55 !== 3);
if ($t458) { break 2; }
} while (false);
$t459 = F21::run($l19, 1054016, 3);
$l40 = (int)(($t459 === 0));
} while (false);
F182::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234104);
F182::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t460 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t460;
if (($addr = $l4 + 2808) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t461 = \ord($__bloodpdfEngineM[$addr]);
$l47 = ((int)(($l28 === 1))) & $t461;
do {
$t462 = ($l28 < 2);
if ($t462) { break 1; }
F178::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t463 = $l47;
if ($t463) { break 1; }
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t464 = \ord($__bloodpdfEngineM[$addr]);
$t465 = ($t464 < 2);
if ($t465) { break 3; }
break 2;
} while (false);
F182::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234632);
F193::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, $l30);
do {
if (($addr = $l4 + 2744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t466 = \ord($__bloodpdfEngineM[$addr]);
$t467 = ($t466 < 2);
if ($t467) { break 1; }
F178::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
F189::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t468;
__storeI64($l4 + 1440, $l57);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t469;
__storeI64($l4 + 1432, $l34);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1424, $t470);
$l33 = $l57;
do {
if (($addr = $l4 + 2688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t471 = \ord($__bloodpdfEngineM[$addr]);
$t472 = ($t471 < 2);
if ($t472) { break 1; }
F178::run(($l4 + 2688) & 0xFFFFFFFF);
if (($addr = $l4 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t473;
if (($addr = $l4 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t474;
} while (false);
do {
$t475 = (((($l33 < -6917529027641081856)) ? (((($l33 >> 56) & 255)) & 31) : $l34) !== 0);
if ($t475) { break 1; }
do {
$t476 = ($l57 < 1);
if ($t476) { break 1; }
F64::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t477 = \ord($__bloodpdfEngineM[$addr]);
$t478 = ($t477 >= 2);
if ($t478) { break 2; }
break 3;
} while (false);
F182::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1234200);
F189::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF, 1053570, 0, 6, 0);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t479;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t480;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t481;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t482;
do {
if (($addr = $l4 + 2632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t483 = \ord($__bloodpdfEngineM[$addr]);
$t484 = ($t483 < 2);
if ($t484) { break 1; }
F178::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1384, $l33);
__storeI64($l4 + 1376, $l34);
__storeI32($l4 + 1372, $l47);
__storeI32($l4 + 1368, $l28);
$l11 = (($l3 < $l38)) ? (-1.0) : (1.0);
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
$t485 = ($l40 === 0);
if ($t485) { break 1; }
F2371::run($l4, ($l4 + 608) & 0xFFFFFFFF, $l36, $l46);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t486;
F182::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234392);
$t487 = F195::run(($l4 + 2576) & 0xFFFFFFFF, 0.0);
$l37 = $t487;
$l10 = \abs(($l3 - $l38));
do {
if (($addr = $l4 + 2576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t488 = \ord($__bloodpdfEngineM[$addr]);
$t489 = ($t488 < 2);
if ($t489) { break 1; }
F178::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$l3 = 0.5;
$t490 = F196::run($l10, $l37);
$l37 = $t490;
$l47 = (int)(($l33 < -6917529027641081856));
$l34 = __add64((($l47) ? (((($l33 >> 56) & 255)) & 31) : $l34), -3);
$t491 = ((2 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t491) { break 7; }
$t492 = ($l34 & 0xFFFFFFFF);
if ($t492 === 0) { break 2; } elseif ($t492 === 1) { break 7; } elseif ($t492 === 2) { break 3; } else { break 2; }
} while (false);
$l47 = 0;
$l40 = (int)(($l33 < -6917529027641081856));
$l34 = __add64((($l40) ? (((($l33 >> 56) & 255)) & 31) : $l34), -3);
$t493 = ((3 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t493) { break 5; }
$t494 = ($l34 & 0xFFFFFFFF);
if ($t494 === 0) { break 3; } elseif ($t494 === 1) { break 5; } elseif ($t494 === 2) { break 5; } elseif ($t494 === 3) { break 4; } else { break 3; }
} while (false);
$t495 = F21::run(($l47) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1059339, 3);
$l3 = ($t495) ? (0.5) : (1.0);
break 5;
} while (false);
$t496 = F21::run(($l47) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1050812, 5);
$t497 = $t496;
if ($t497) { break 4; }
$l3 = 0.0;
$t498 = ($l33 < 1);
if ($t498) { break 6; }
break 5;
} while (false);
$t499 = F21::run(($l40) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1059339, 3);
$l47 = (int)(($t499 === 0));
break 2;
} while (false);
$t500 = F21::run(($l40) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1053570, 6);
$t501 = $t500;
if ($t501) { break 1; }
$t502 = ($l33 < 1);
if ($t502) { break 5; }
F64::run(($l4 + 1368) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t503 = ($l33 < 1);
if ($t503) { break 1; }
F64::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l37 * (($l47) ? $l11 : (-$l11)));
break 4;
} while (false);
$t504 = ($l33 < 1);
if ($t504) { break 2; }
} while (false);
F64::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
$l3 = $l38 + (($l11 * $l37) * $l3);
} while (false);
do {
$t505 = $l31;
if ($t505) { break 1; }
__storeI328($l4 + 2520, 0);
F2236::run(($l4 + 664) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, $l36, $l3, 0.0, $l11, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t507 = ($t506 < 1);
if ($t507) { break 1; }
F64::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t508 = \ord($__bloodpdfEngineM[$addr]);
$t509 = ($t508 >= 2);
if ($t509) { break 2; }
break 3;
} while (false);
__storeI328($l4 + 2520, 0);
F2236::run(($l4 + 664) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, $l3, $l36, $l11, 0.0, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t511 = ($t510 < 1);
if ($t511) { break 1; }
F64::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t512 = \ord($__bloodpdfEngineM[$addr]);
$t513 = ($t512 <= 1);
if ($t513) { break 2; }
} while (false);
F178::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t516;
$t517 = __ltu64((__add64(((\is_int($v64 = $t514 + $t515) ? $v64 : __add64($t514, $t515))), $l57)), 16777217);
if ($t517) { continue 1; }
break;
}
do {
if (($addr = $l4 + 2408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t518 = \ord($__bloodpdfEngineM[$addr]);
$t519 = ($t518 < 2);
if ($t519) { break 1; }
F178::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
do {
$t520 = ($l14 < 1);
if ($t520) { break 1; }
F64::run(($l4 + 1256) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t521 = \ord($__bloodpdfEngineM[$addr]);
$t522 = ($t521 < 2);
if ($t522) { break 1; }
F178::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
$t523 = ($l35 < 1);
if ($t523) { break 2; }
} while (false);
F64::run(($l4 + 1312) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t524;
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2369::run($l0, ($l4 + 688) & 0xFFFFFFFF, $l28, $t525, ($l4 + 608) & 0xFFFFFFFF, $l31, ($l4 + 528) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t527 = ($t526 === 0);
if ($t527) { break 1; }
F85::run($l28);
} while (false);
do {
$t528 = ($l21 < 1);
if ($t528) { break 1; }
F64::run(($l4 + 528) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t529 = \ord($__bloodpdfEngineM[$addr]);
$t530 = ($t529 < 2);
if ($t530) { break 1; }
F178::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t532;
$t533 = !__ltu64(16777216, (__add64(((\is_int($v64 = $t531 + $l30) ? $v64 : __add64($t531, $l30))), $l57)));
if ($t533) { continue 1; }
break;
}
if (($addr = $l4 + 712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t534 = \ord($__bloodpdfEngineM[$addr]);
$t535 = ($t534 < 2);
if ($t535) { break 2; }
} while (false);
F178::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t536;
F212::run($l0, (($l30 === 0)) ? 1298688 : $l28, $l30);
do {
if (($addr = $l4 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t538 = ($t537 === 0);
if ($t538) { break 1; }
F85::run($l28);
} while (false);
if (($addr = $l4 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t539;
F212::run($l0, (($l57 === 0)) ? 1298688 : $l28, $l57);
do {
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t541 = ($t540 === 0);
if ($t541) { break 1; }
F85::run($l28);
} while (false);
F2366::run($l0, ($l4 + 824) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 0);
do {
if (($addr = $l4 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t542 = \ord($__bloodpdfEngineM[$addr]);
$t543 = ($t542 < 2);
if ($t543) { break 1; }
F178::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 2912) & 0xFFFFFFFF;
}
}
