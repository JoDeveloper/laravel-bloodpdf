<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F695 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l16 = ($__bloodpdfEngineG0 - 3072) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
__storeI64($l16 + 2336, 0);
__storeI64($l16 + 2328, 0);
__storeI64($l16 + 2320, 0);
__storeI64($l16 + 2312, 0);
__fill($__bloodpdfEngineM, ($l16 + 1128) & 0xFFFFFFFF, 0, 48);
do {
$t0 = ($l6 >= 65);
if ($t0) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t1;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t2;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t3;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = (int)(($l17 < -6917529027641081856));
$l20 = ($l19) ? (((($l17 >> 56) & 255)) & 31) : $t4;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($l19) ? $l0 : $t5;
$l22 = ($l6 + 1) & 0xFFFFFFFF;
$l23 = ((($l16 + 1248) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l24 = ((($l16 + 2416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l16 + 1248) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l26 = ((($l16 + 1248) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l27 = (($l16 + 3024) & 0xFFFFFFFF) | 4;
$l28 = (($l16 + 3048) & 0xFFFFFFFF) | 4;
$l29 = (($l16 + 2592) & 0xFFFFFFFF) | 4;
$l30 = ((($l16 + 1176) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l31 = ((($l16 + 1176) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l32 = ($l16 + 1008) & 0xFFFFFFFF;
$l33 = ($l16 + 984) & 0xFFFFFFFF;
$l34 = ((($l16 + 904) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l35 = ((($l16 + 904) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l36 = ((($l16 + 2800) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l37 = ((($l16 + 2592) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l38 = ((($l16 + 2624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = (($l16 + 2976) & 0xFFFFFFFF) | 4;
$l40 = ((($l16 + 904) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l41 = (($l16 + 2472) & 0xFFFFFFFF) | 4;
$l42 = ((($l16 + 2312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l43 = (($l16 + 2368) & 0xFFFFFFFF) | 4;
$l44 = ($l16 + 1060) & 0xFFFFFFFF;
$l45 = (($l16 + 1032) & 0xFFFFFFFF) | 4;
$l46 = ((($l16 + 664) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l47 = ((($l16 + 1128) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = !(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
$l6 = ($l21 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l20 === $l17);
if ($t7) { break 7; }
do {
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t8;
$t9 = ($l19 > 32);
if ($t9) { break 1; }
$t10 = (((__shru64(4294981120, $l19)) & 0xFFFFFFFF)) & 1;
if ($t10) { break 2; }
} while (false);
$t11 = ($l19 === 59);
if ($t11) { break 1; }
$t12 = ($l19 === 64);
if ($t12) { break 2; }
$l48 = 0;
$l49 = $l17;
break 4;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
continue 2;
} while (false);
break;
}
$l50 = ((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l17;
$l49 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = (($l49 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$l49 = $l50;
break 3;
} while (false);
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t14;
$t15 = ($l19 > 32);
if ($t15) { break 1; }
$t16 = (((__shru64(4294981120, $l19)) & 0xFFFFFFFF)) & 1;
if ($t16) { break 3; }
} while (false);
do {
$l48 = ($l19 + 4294967256) & 0xFFFFFFFF;
$t17 = ($l48 > 19);
if ($t17) { break 1; }
$t18 = ((1 << ($l48 & 31)) & 0xFFFFFFFF) & 786433;
if ($t18) { break 3; }
} while (false);
$t19 = ($l19 === 123);
if ($t19) { break 2; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l49 = (\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1));
continue 1;
}
} while (false);
F67::run(($l16 + 640) & 0xFFFFFFFF, $l0, $l17, $l49);
if (($addr = $l16 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
__storeI64($l16 + 776, $l17);
if (($addr = $l16 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 768, $t21);
if (($addr = $l16 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 760, $t22);
F670::run(($l16 + 616) & 0xFFFFFFFF, ($l16 + 760) & 0xFFFFFFFF);
if (($addr = $l16 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t23;
if (($addr = $l16 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t24;
if (($addr = $l16 + 620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t25;
if (($addr = $l16 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t26;
do {
$t27 = ($l17 < 1);
if ($t27) { break 1; }
F64::run(($l16 + 760) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 2584, $l51);
__storeI64($l16 + 2576, $l52);
__storeI32($l16 + 2572, $l6);
__storeI32($l16 + 2568, $l53);
$l54 = 0;
$l50 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = $l50;
$l6 = ($l21 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l48 = $l54 & 255;
$l17 = $l55;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t28 = (($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
$l55 = $l17;
break 4;
} while (false);
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t29;
$t30 = ($l48 === 0);
if ($t30) { break 2; }
$l50 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
do {
$t31 = ($l19 !== 92);
if ($t31) { break 1; }
$t32 = !(($l50 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 2) ? $v64 : __add64($l17, 2));
continue 2;
} while (false);
break;
}
$l54 = (($l19 === $l48)) ? 0 : $l54;
continue 3;
} while (false);
$l50 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
do {
$t33 = ($l19 !== 92);
if ($t33) { break 1; }
$t34 = !(($l50 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
$l50 = (\is_int($v64 = $l55 + 2) ? $v64 : __add64($l55, 2));
$l54 = 0;
continue 3;
} while (false);
$l54 = $l19;
$t35 = ($l19 === 34);
if ($t35) { continue 2; }
$l54 = $l19;
$t36 = ($l19 === 39);
if ($t36) { continue 2; }
$l54 = 0;
$t37 = (($l19 & 191) !== 59);
if ($t37) { continue 2; }
} while (false);
break;
}
F67::run(($l16 + 592) & 0xFFFFFFFF, $l0, $l49, $l55);
if (($addr = $l16 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 752, $t38);
if (($addr = $l16 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 744, $t39);
if (($addr = $l16 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 736, $t40);
F65::run(($l16 + 568) & 0xFFFFFFFF, ($l16 + 736) & 0xFFFFFFFF);
if (($addr = $l16 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t41;
if (($addr = $l16 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t42;
if (($addr = $l16 + 572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t43;
if (($addr = $l16 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t44;
do {
if (($addr = $l16 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l16 + 736) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 2560, $l50);
__storeI64($l16 + 2552, $l49);
__storeI32($l16 + 2548, $l6);
__storeI32($l16 + 2544, $l19);
do {
$t47 = (($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t47) { break 1; }
do {
$t48 = ($l50 < 1);
if ($t48) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
$t49 = ($l51 < 1);
if ($t49) { break 7; }
F64::run(($l16 + 2568) & 0xFFFFFFFF);
break 7;
} while (false);
$t50 = __loadI328U((($l21 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t51 = ($t50 !== 59);
if ($t51) { break 2; }
$l6 = 0;
do {
$l19 = (int)(($l51 < -6917529027641081856));
$t52 = ((($l19) ? (((($l51 >> 56) & 255)) & 31) : $l52) !== 6);
if ($t52) { break 1; }
$t53 = F21::run(($l19) ? (($l16 + 2568) & 0xFFFFFFFF) : $l53, 1053461, 6);
$l6 = (int)(($t53 === 0));
} while (false);
do {
$t54 = ($l51 < 1);
if ($t54) { break 1; }
F64::run(($l16 + 2568) & 0xFFFFFFFF);
} while (false);
$t55 = ($l6 === 0);
if ($t55) { break 3; }
F688::run(($l16 + 2520) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF, 44);
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = ($t56 < 1);
if ($t57) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t58;
if (($addr = $l16 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t59;
$l50 = $l52;
if (($addr = $l16 + 2520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t60;
$l6 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t61 = ($l50 === 0);
if ($t61) { break 1; }
F65::run(($l16 + 96) & 0xFFFFFFFF, $l6);
if (($addr = $l16 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t62;
__storeI64($l16 + 2512, $l17);
if (($addr = $l16 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t63;
__storeI64($l16 + 2504, $l49);
if (($addr = $l16 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2496, $t64);
do {
do {
$t65 = (((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l49) === 0);
if ($t65) { break 1; }
$t66 = (((int)(($l18 === 0))) === 0);
if ($t66) { break 2; }
$l19 = ($l16 + 2496) & 0xFFFFFFFF;
break 5;
} while (false);
$t67 = ($l17 < 1);
if ($t67) { break 6; }
$l19 = ($l16 + 2496) & 0xFFFFFFFF;
break 5;
} while (false);
__storeI64($l41, 0);
__storeI64($l41 + 8, 0);
__storeI32($l41 + 16, 0);
__storeI32($l16 + 2472, 1097352);
F191::run($l2, ($l16 + 2472) & 0xFFFFFFFF);
F186::run(($l16 + 2472) & 0xFFFFFFFF, 1088627, 1, 1244111001);
F191::run(($l16 + 2496) & 0xFFFFFFFF, ($l16 + 2472) & 0xFFFFFFFF);
$l19 = ($l16 + 2472) & 0xFFFFFFFF;
if (($addr = $l16 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 > 0);
if ($t69) { break 2; }
break 3;
} while (false);
F344::run($l48, $l52, $l51);
break 9;
} while (false);
F64::run(($l16 + 2496) & 0xFFFFFFFF);
} while (false);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2464, $t70);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2456, $t71);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2448, $t72);
F679::run(($l16 + 2416) & 0xFFFFFFFF, $l13, $l14, $l15, ($l16 + 2448) & 0xFFFFFFFF, $l2);
$l19 = $l24;
if (($addr = $l16 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F64::run(($l16 + 2448) & 0xFFFFFFFF);
$l19 = $l24;
} while (false);
F64::run($l19);
} while (false);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = $l49;
$l6 = ($l21 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l50 = $l55;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t75 = !(($l50 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t75) { break 8; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t76;
$l54 = $l48 & 255;
$t77 = ($l54 === 0);
if ($t77) { break 2; }
$l49 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
do {
$t78 = ($l19 !== 92);
if ($t78) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l50 = (\is_int($v64 = $l50 + 2) ? $v64 : __add64($l50, 2));
$t79 = (($l49 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t79) { continue 2; }
} while (false);
break;
}
$l48 = (($l19 === $l54)) ? 0 : $l48;
continue 2;
} while (false);
$l49 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
do {
do {
do {
$t80 = ($l19 !== 92);
if ($t80) { break 1; }
$t81 = !(($l49 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t81) { break 1; }
$l49 = (\is_int($v64 = $l55 + 2) ? $v64 : __add64($l55, 2));
break 2;
} while (false);
$l48 = $l19;
$t82 = ($l19 === 34);
if ($t82) { continue 3; }
$l48 = $l19;
$t83 = ($l19 === 39);
if ($t83) { continue 3; }
$t84 = ($l19 === 123);
if ($t84) { break 2; }
} while (false);
$l48 = 0;
continue 2;
} while (false);
break;
}
F67::run(($l16 + 72) & 0xFFFFFFFF, $l0, $l17, $l55);
if (($addr = $l16 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 728, $t85);
if (($addr = $l16 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 720, $t86);
if (($addr = $l16 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 712, $t87);
F65::run(($l16 + 48) & 0xFFFFFFFF, ($l16 + 712) & 0xFFFFFFFF);
if (($addr = $l16 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t88;
if (($addr = $l16 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t89;
if (($addr = $l16 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t90;
if (($addr = $l16 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t91;
do {
if (($addr = $l16 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 < 1);
if ($t93) { break 1; }
F64::run(($l16 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 896, $l17);
__storeI64($l16 + 888, $l50);
__storeI32($l16 + 884, $l6);
__storeI32($l16 + 880, $l19);
$t94 = F696::run($l0, $l55);
$l17 = $t94;
F67::run(($l16 + 24) & 0xFFFFFFFF, $l0, $l49, $l17);
if (($addr = $l16 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t95;
__storeI64($l16 + 872, $l49);
if (($addr = $l16 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 864, $t96);
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 856, $t97);
$l17 = ((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1))) : $l20;
do {
if (($addr = $l16 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t98;
if (($addr = $l16 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t100 = (((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $t99) !== 0);
if ($t100) { break 1; }
do {
$t101 = ($l49 < 1);
if ($t101) { break 1; }
F64::run(($l16 + 856) & 0xFFFFFFFF);
if (($addr = $l16 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t102;
} while (false);
$t103 = ($l50 < 1);
if ($t103) { continue 5; }
F64::run(($l16 + 880) & 0xFFFFFFFF);
continue 5;
} while (false);
F688::run(($l16 + 832) & 0xFFFFFFFF, ($l16 + 880) & 0xFFFFFFFF, 44);
do {
if (($addr = $l16 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 < 1);
if ($t105) { break 1; }
F64::run(($l16 + 880) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 824, 0);
__storeI64($l16 + 816, 0);
__storeI64($l16 + 808, 0);
if (($addr = $l16 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t106;
if (($addr = $l16 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t107;
$l49 = $l52;
if (($addr = $l16 + 832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t108;
$l6 = $l48;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l49 === 0);
if ($t109) { break 2; }
F65::run($l16, $l6);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t110;
__storeI64($l16 + 800, $l50);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t111;
__storeI64($l16 + 792, $l55);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 784, $t112);
do {
do {
$t113 = (((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $l55) === 0);
if ($t113) { break 1; }
$t114 = F74::run(($l16 + 808) & 0xFFFFFFFF, 24, 1244111001);
$l19 = $t114;
if (($addr = $l16 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t115);
if (($addr = $l16 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t116);
if (($addr = $l16 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t117);
break 2;
} while (false);
$t118 = ($l50 < 1);
if ($t118) { break 1; }
F64::run(($l16 + 784) & 0xFFFFFFFF);
} while (false);
$l49 = (\is_int($v64 = $l49 + -1) ? $v64 : __add64($l49, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l48, $l52, $l51);
do {
if (($addr = $l16 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = ($t119 === 0);
if ($t120) { break 1; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F697::run(($l16 + 808) & 0xFFFFFFFF, ($l16 + 856) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, (\is_int($v64 = $t121 + 4096) ? $v64 : __add64($t121, 4096)), $l7, $l12);
if (($addr = $l16 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t122, $t123, $t124);
if (($addr = $l16 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t126 = ($t125 < 1);
if ($t126) { continue 5; }
F64::run(($l16 + 856) & 0xFFFFFFFF);
continue 5;
} while (false);
if (($addr = $l16 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t127, 0, $t128);
if (($addr = $l16 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 < 1);
if ($t130) { continue 4; }
F64::run(($l16 + 856) & 0xFFFFFFFF);
continue 4;
} while (false);
$t131 = F696::run($l0, $l55);
$l17 = $t131;
F67::run(($l16 + 544) & 0xFFFFFFFF, $l0, (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1)), $l17);
if (($addr = $l16 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2408, $t132);
if (($addr = $l16 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2400, $t133);
if (($addr = $l16 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2392, $t134);
$l6 = (int)((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t135 = F63::run(1217584, ($l16 + 2568) & 0xFFFFFFFF);
$l19 = $t135;
do {
$t136 = ($l51 < 1);
if ($t136) { break 1; }
F64::run(($l16 + 2568) & 0xFFFFFFFF);
} while (false);
$l17 = ($l6) ? $l17 : $l20;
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
$t137 = $l19;
if ($t137 === 0) { break 1; } elseif ($t137 === 1) { break 2; } elseif ($t137 === 2) { break 5; } elseif ($t137 === 3) { break 3; } elseif ($t137 === 4) { break 6; } elseif ($t137 === 5) { break 9; } elseif ($t137 === 6) { break 4; } elseif ($t137 === 7) { break 8; } else { break 7; }
} while (false);
$t138 = F698::run(($l16 + 2544) & 0xFFFFFFFF, $l4, $l5);
$l6 = $t138;
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 < 1);
if ($t140) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
do {
$t141 = (($l6 & 1) === 0);
if ($t141) { break 1; }
F695::run(($l16 + 2392) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = ($t142 < 1);
if ($t143) { continue 21; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
continue 21;
} while (false);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t145 = ($t144 < 1);
if ($t145) { continue 20; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
continue 20;
} while (false);
$t146 = F699::run(($l16 + 2544) & 0xFFFFFFFF);
$l6 = $t146;
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
do {
$t149 = (($l6 & 1) === 0);
if ($t149) { break 1; }
F695::run(($l16 + 2392) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 < 1);
if ($t151) { continue 20; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
continue 20;
} while (false);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t153 = ($t152 < 1);
if ($t153) { continue 19; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
continue 19;
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t155;
F361::run(($l16 + 2264) & 0xFFFFFFFF, (($l50 === 0)) ? 1298688 : $t154, $l50);
if (($addr = $l16 + 2264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t156;
if (($addr = $l16 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t157;
F362::run(($l16 + 1344) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF, (($l50 === 0)) ? 1298688 : $l6, $l50, 12.0, $l4, $l5);
if (($addr = $l16 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l6, $l50, $t158);
do {
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l16 + 2248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t163 = \ord($__bloodpdfEngineM[$addr]);
$t164 = ($t163 !== 1);
if ($t164) { break 1; }
$t165 = F74::run($l8, 920, 1244111001);
__copy($__bloodpdfEngineM, $t165, ($l16 + 1344) & 0xFFFFFFFF, 920);
continue 19;
} while (false);
F363::run(($l16 + 1344) & 0xFFFFFFFF);
continue 18;
} while (false);
F700::run(($l16 + 1128) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF);
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l47) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t168;
__storeI64($l47, 0);
if (($addr = $l47 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t169;
__storeI64($l47 + 8, 0);
if (($addr = $l47 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t170;
__storeI64($l47 + 16, 0);
if (($addr = $l16 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1120, $t171);
if (($addr = $l16 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1112, $t172);
if (($addr = $l16 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1104, $t173);
__storeI64($l16 + 1128, 0);
__storeI64($l16 + 1136, 0);
__storeI64($l16 + 1144, 0);
__storeI64($l16 + 1080, $l55);
__storeI64($l16 + 1088, $l49);
__storeI64($l16 + 1096, $l50);
do {
do {
do {
$t174 = (((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $l49) === 0);
if ($t174) { break 1; }
if (($addr = $l16 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l46, $t175);
if (($addr = $l16 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l46 + 8, $t176);
if (($addr = $l16 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l46 + 16, $t177);
if (($addr = $l16 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 680, $t178);
if (($addr = $l16 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 672, $t179);
if (($addr = $l16 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 664, $t180);
$t181 = F74::run($l3, 48, 1244111001);
__copy($__bloodpdfEngineM, $t181, ($l16 + 664) & 0xFFFFFFFF, 48);
F695::run(($l16 + 2392) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
do {
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t183 = ($t182 < 1);
if ($t183) { break 1; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t184;
$t185 = ($l50 === 0);
if ($t185) { break 2; }
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
__storeI64($l3 + 8, $l50);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l16 + 1032) & 0xFFFFFFFF, ($t186 + (__mul32((($l50 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
break 3;
} while (false);
do {
$t187 = ($l50 < 1);
if ($t187) { break 1; }
F64::run(($l16 + 1080) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l16 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F64::run(($l16 + 1104) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = ($t190 < 1);
if ($t191) { continue 19; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
continue 19;
} while (false);
__storeI64($l45, 0);
__storeI64($l45 + 8, 0);
__storeI32($l45 + 16, 0);
__storeI64($l44, 0);
__storeI64($l44 + 8, 0);
__storeI32($l44 + 16, 0);
__storeI32($l16 + 1032, 1097352);
__storeI32($l16 + 1056, 1097352);
} while (false);
F701::run(($l16 + 1032) & 0xFFFFFFFF);
continue 17;
} while (false);
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t192;
if (($addr = $l16 + 2552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t193;
$t194 = (((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $l49) === 0);
if ($t194) { break 12; }
$t195 = (((int)(($l18 === 0))) === 0);
if ($t195) { break 11; }
if (($addr = $l16 + 2548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t196;
if (($addr = $l16 + 2544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t197;
break 13;
} while (false);
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t199 = ($t198 < 1);
if ($t199) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
F702::run(($l16 + 2624) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF);
$l52 = 0;
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
$l54 = 0;
__storeI32($l29 + 16, 0);
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI32($l28 + 16, 0);
__storeI64($l27, 0);
__storeI64($l27 + 8, 0);
__storeI32($l27 + 16, 0);
__storeI32($l16 + 2592, 1097352);
__storeI32($l16 + 3048, 1097352);
__storeI32($l16 + 3024, 1097352);
$l53 = 400;
$l56 = 4636737291354636288;
if (($addr = $l16 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t200;
if (($addr = $l16 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t201;
$l50 = $l58;
if (($addr = $l16 + 2624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = $t202;
$l6 = $l59;
$l51 = 0;
$l60 = 400;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t203 = ($l50 === 0);
if ($t203) { break 1; }
$t204 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l49 = $t204;
$t205 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l49 < -6917529027641081856));
$l49 = __add64((($l19) ? (((($l49 >> 56) & 255)) & 31) : $t205), -3);
$t206 = ((9 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t206) { break 3; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = ($l19) ? $l6 : $t207;
do {
do {
do {
do {
do {
do {
do {
$t208 = ($l49 & 0xFFFFFFFF);
if ($t208 === 0) { break 7; } elseif ($t208 === 1) { break 10; } elseif ($t208 === 2) { break 10; } elseif ($t208 === 3) { break 10; } elseif ($t208 === 4) { break 10; } elseif ($t208 === 5) { break 10; } elseif ($t208 === 6) { break 10; } elseif ($t208 === 7) { break 2; } elseif ($t208 === 8) { break 1; } elseif ($t208 === 9) { break 3; } else { break 7; }
} while (false);
do {
$t209 = __loadI328U((($l19 + 5) & 0xFFFFFFFF));
$l48 = $t209;
$t210 = ($l48 === 119);
if ($t210) { break 1; }
$t211 = ($l48 !== 102);
if ($t211) { break 10; }
$t212 = F21::run($l19, 1049983, 11);
$t213 = $t212;
if ($t213) { break 10; }
F703::run(($l16 + 168) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$l19 = (int)(($l51 < 1));
if (($addr = $l16 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t214;
if (($addr = $l16 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t215;
if (($addr = $l16 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t216;
if (($addr = $l16 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t217;
do {
$t218 = $l19;
if ($t218) { break 1; }
F64::run(($l16 + 2592) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 2608, $l51);
__storeI64($l16 + 2600, $l52);
__storeI32($l16 + 2596, $l48);
__storeI32($l16 + 2592, $l61);
break 10;
} while (false);
$t219 = F21::run($l19, 1051669, 11);
$t220 = $t219;
if ($t220) { break 9; }
F704::run(($l16 + 2928) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
if (($addr = $l16 + 2944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t221;
if (($addr = $l16 + 2928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t222;
if (($addr = $l16 + 2936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t223;
$l55 = (\is_int($v64 = $l62 + -1) ? $v64 : __add64($l62, -1));
$t224 = ((1 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t224) { break 4; }
$t225 = ($l55 & 0xFFFFFFFF);
if ($t225 === 0) { break 3; } elseif ($t225 === 1) { break 5; } else { break 3; }
} while (false);
$t226 = F21::run($l19, 1058235, 10);
$t227 = $t226;
if ($t227) { break 8; }
F705::run(($l16 + 2800) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
if (($addr = $l16 + 2808) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t228 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l16 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t229 = \ord($__bloodpdfEngineM[$addr]);
$l19 = (($t229 === 1)) ? $t228 : 3;
$l54 = ((($l19 & 255) === 3)) ? $l54 : $l19;
break 8;
} while (false);
$t230 = F21::run($l19, 1056576, 12);
$t231 = $t230;
if ($t231) { break 7; }
F706::run(($l16 + 240) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
if (($addr = $l16 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t233 = ($t232 !== 1);
if ($t233) { break 7; }
if (($addr = $l16 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t234;
break 7;
} while (false);
F65::run(($l16 + 216) & 0xFFFFFFFF, $l19);
if (($addr = $l16 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t235;
__storeI64($l16 + 2968, $l62);
if (($addr = $l16 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2960, $t236);
if (($addr = $l16 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2952, $t237);
F670::run(($l16 + 192) & 0xFFFFFFFF, ($l16 + 2952) & 0xFFFFFFFF);
if (($addr = $l16 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t238;
__storeI64($l16 + 2920, $l55);
if (($addr = $l16 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t239;
__storeI64($l16 + 2912, $l63);
if (($addr = $l16 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l16 + 2908, $t240);
if (($addr = $l16 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t241;
__storeI32($l16 + 2904, $l61);
do {
$t242 = ($l62 < 1);
if ($t242) { break 1; }
F64::run(($l16 + 2952) & 0xFFFFFFFF);
} while (false);
$l48 = 0;
do {
$l64 = (int)(($l55 < -6917529027641081856));
$t243 = ((($l64) ? (((($l55 >> 56) & 255)) & 31) : $l63) !== 4);
if ($t243) { break 1; }
$t244 = __loadI32((($l64) ? (($l16 + 2904) & 0xFFFFFFFF) : $l61));
$l48 = (int)(($t244 === 1869903201));
} while (false);
do {
$t245 = ($l55 < 1);
if ($t245) { break 1; }
F64::run(($l16 + 2904) & 0xFFFFFFFF);
} while (false);
do {
$t246 = ($l48 === 0);
if ($t246) { break 1; }
F344::run($l19, 1, $l49);
$l53 = 400;
$l60 = 400;
break 7;
} while (false);
$t247 = F707::run($l19);
$l55 = $t247;
F344::run($l19, 1, $l49);
$t248 = (($l55 & 255) !== 1);
if ($t248) { break 6; }
$l53 = (((($l55 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l60 = $l53;
break 6;
} while (false);
F344::run($l19, $l62, $l49);
break 5;
} while (false);
$t249 = F707::run($l19);
$l55 = $t249;
$t250 = (($l55 & 255) === 1);
if ($t250) { break 3; }
F344::run($l19, 2, $l49);
break 4;
} while (false);
$t251 = __loadI6416U($l19);
$t252 = __loadI648U((($l19 + 2) & 0xFFFFFFFF));
$t253 = (($t251 | ($t252 << (16 & 63))) !== 6517363);
if ($t253) { break 3; }
$l19 = ($l6 + 24) & 0xFFFFFFFF;
F708::run(($l16 + 144) & 0xFFFFFFFF, $l19, 1);
if (($addr = $l16 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t254;
__storeI64($l16 + 3016, $l49);
if (($addr = $l16 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t255;
__storeI64($l16 + 3008, $l55);
if (($addr = $l16 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3000, $t256);
do {
$t257 = (((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $l55) === 0);
if ($t257) { break 1; }
do {
if (($addr = $l16 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t259 = ($t258 < 1);
if ($t259) { break 1; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3064, $t260);
if (($addr = $l16 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3056, $t261);
if (($addr = $l16 + 3000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3048, $t262);
break 4;
} while (false);
do {
$t263 = ($l49 < 1);
if ($t263) { break 1; }
F64::run(($l16 + 3000) & 0xFFFFFFFF);
} while (false);
F708::run(($l16 + 120) & 0xFFFFFFFF, $l19, 0);
if (($addr = $l16 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t264;
__storeI64($l16 + 2992, $l49);
if (($addr = $l16 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t265;
__storeI64($l16 + 2984, $l55);
if (($addr = $l16 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2976, $t266);
do {
$t267 = (((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $l55) === 0);
if ($t267) { break 1; }
do {
if (($addr = $l16 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t269 = ($t268 < 1);
if ($t269) { break 1; }
F64::run(($l16 + 3024) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3040, $t270);
if (($addr = $l16 + 2984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3032, $t271);
if (($addr = $l16 + 2976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3024, $t272);
break 4;
} while (false);
$t273 = ($l49 < 1);
if ($t273) { break 3; }
F64::run(($l16 + 2976) & 0xFFFFFFFF);
break 3;
} while (false);
F251::run($l59, $l58, $l57);
do {
do {
$l6 = (int)((((($l51 < -6917529027641081856)) ? (((($l51 >> 56) & 255)) & 31) : $l52) === 0));
$t274 = $l6;
if ($t274) { break 1; }
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
if (($addr = $l16 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t275);
if (($addr = $l16 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t276);
if (($addr = $l16 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t277);
if (($addr = $l16 + 3024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25, $t278);
if (($addr = $l16 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 8, $t279);
if (($addr = $l16 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 16, $t280);
if (($addr = $l16 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1248, $t281);
if (($addr = $l16 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1256, $t282);
if (($addr = $l16 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1264, $t283);
$l65 = $l56;
$l66 = $l60;
$l67 = $l53;
$l68 = $l54;
break 2;
} while (false);
do {
if (($addr = $l16 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t285 = ($t284 < 1);
if ($t285) { break 1; }
F64::run(($l16 + 3024) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l16 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t287 = ($t286 < 1);
if ($t287) { break 1; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
} while (false);
$t288 = ($l51 < 1);
if ($t288) { break 1; }
F64::run(($l16 + 2592) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t290 = ($t289 >= 1);
if ($t290) { break 11; }
break 12;
} while (false);
$t291 = F707::run(($l19 + 24) & 0xFFFFFFFF);
$l62 = $t291;
F344::run($l19, 2, $l49);
$l49 = (($l55 >> 16) & 281474976710655);
$l55 = (($l62 >> 16) & 281474976710655);
$l19 = ((int)((($l62 & 255) !== 1))) | ((int)((($l55 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))));
$l60 = ($l19) ? $l60 : (($l49 & 0xFFFFFFFF));
$l53 = ($l19) ? $l53 : (($l55 & 0xFFFFFFFF));
} while (false);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t293 = ($t292 < 1);
if ($t293) { break 1; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t295 = ($t294 < 1);
if ($t295) { continue 14; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
continue 14;
} while (false);
__storeI64($l16 + 2624, 0);
__storeI64($l16 + 2632, 0);
__storeI64($l16 + 2640, 0);
__storeI64($l16 + 2648, 0);
__storeI64($l16 + 2592, 0);
__storeI64($l16 + 2600, 0);
__storeI64($l16 + 2608, 0);
__storeI64($l16 + 2616, 0);
F65::run(($l16 + 520) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF);
if (($addr = $l16 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t296;
__storeI64($l16 + 3064, $l57);
if (($addr = $l16 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t297;
__storeI64($l16 + 3056, $l50);
if (($addr = $l16 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3048, $t298);
do {
do {
$t299 = (((($l57 < -6917529027641081856)) ? (((($l57 >> 56) & 255)) & 31) : $l50) !== 0);
if ($t299) { break 1; }
$l19 = 0;
$l6 = 1;
$t300 = ($l57 < 1);
if ($t300) { break 2; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
break 2;
} while (false);
$l55 = 0;
__storeI64($l39, 0);
__storeI64($l39 + 8, 0);
__storeI32($l39 + 16, 0);
__storeI64($l16 + 3040, 0);
__storeI64($l16 + 3032, 8);
__storeI32($l16 + 3028, 0);
__storeI32($l16 + 3024, 1059948);
__storeI64($l16 + 3000, 0);
__storeI64($l16 + 3008, 0);
__storeI64($l16 + 3016, 0);
__storeI32($l16 + 2976, 1097352);
__storeI64($l16 + 2968, 0);
__storeI64($l16 + 2960, 2);
__storeI32($l16 + 2956, 0);
__storeI32($l16 + 2952, 1093905);
F702::run(($l16 + 2928) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF);
if (($addr = $l16 + 2944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t301;
if (($addr = $l16 + 2936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t302;
if (($addr = $l16 + 2928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t303;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t304 = ($l55 === $l52);
if ($t304) { break 1; }
$l19 = ($l54 + (__mul32((($l55 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
F65::run(($l16 + 496) & 0xFFFFFFFF, $l19);
if (($addr = $l16 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t305;
__storeI64($l16 + 2744, $l51);
if (($addr = $l16 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2736, $t306);
if (($addr = $l16 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2728, $t307);
F670::run(($l16 + 472) & 0xFFFFFFFF, ($l16 + 2728) & 0xFFFFFFFF);
if (($addr = $l16 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t308;
if (($addr = $l16 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t309;
if (($addr = $l16 + 476) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t310;
if (($addr = $l16 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t311;
do {
$t312 = ($l51 < 1);
if ($t312) { break 1; }
F64::run(($l16 + 2728) & 0xFFFFFFFF);
} while (false);
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
__storeI32($l16 + 2908, $l48);
__storeI32($l16 + 2904, $l6);
__storeI64($l16 + 2912, $l49);
__storeI64($l16 + 2920, $l50);
F65::run(($l16 + 448) & 0xFFFFFFFF, ($l19 + 24) & 0xFFFFFFFF);
if (($addr = $l16 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2896, $t313);
if (($addr = $l16 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2888, $t314);
if (($addr = $l16 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2880, $t315);
$l19 = 0;
$l48 = (int)(($l50 < -6917529027641081856));
$l49 = __add64((($l48) ? (((($l50 >> 56) & 255)) & 31) : $l49), -6);
$t316 = ((1 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t316) { break 4; }
do {
do {
do {
$t317 = ($l49 & 0xFFFFFFFF);
if ($t317 === 0) { break 1; } elseif ($t317 === 1) { break 2; } else { break 1; }
} while (false);
$l6 = ($l48) ? (($l16 + 2904) & 0xFFFFFFFF) : $l6;
$t318 = F21::run($l6, 1055176, 6);
$t319 = ($t318 === 0);
if ($t319) { break 7; }
$t320 = F21::run($l6, 1050276, 6);
$t321 = ($t320 === 0);
if ($t321) { break 2; }
$t322 = F21::run($l6, 1050269, 6);
$l19 = (int)(($t322 === 0));
break 6;
} while (false);
$t323 = F21::run(($l48) ? (($l16 + 2904) & 0xFFFFFFFF) : $l6, 1052738, 7);
$t324 = $t323;
if ($t324) { break 5; }
do {
$t325 = ($l50 < 1);
if ($t325) { break 1; }
F64::run(($l16 + 2904) & 0xFFFFFFFF);
} while (false);
F704::run(($l16 + 2832) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
do {
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t327 = ($t326 < 1);
if ($t327) { break 1; }
F64::run(($l16 + 2880) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t328;
if (($addr = $l16 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t329;
$l50 = $l56;
if (($addr = $l16 + 2832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t330;
$l19 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t331 = ($l50 === 0);
if ($t331) { break 4; }
F709::run(($l16 + 2800) & 0xFFFFFFFF, $l19);
$l6 = $l36;
do {
if (($addr = $l16 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t332 = \ord($__bloodpdfEngineM[$addr]);
$t333 = $t332;
if ($t333) { break 1; }
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t334;
__storeI64($l16 + 2672, $l49);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2664, $t335);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2656, $t336);
$l6 = ($l16 + 2656) & 0xFFFFFFFF;
do {
$t337 = ($l49 > 0);
if ($t337) { break 1; }
$t338 = ($l49 !== -5764607523034234880);
if ($t338) { break 2; }
} while (false);
F73::run(($l16 + 2656) & 0xFFFFFFFF);
} while (false);
$t339 = F74::run(($l16 + 3000) & 0xFFFFFFFF, 24, 3672777425);
$l48 = $t339;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48 + 16, $t340);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48 + 8, $t341);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48, $t342);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$l19 = ($l19 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t343 = ($l50 < 1);
if ($t343) { break 1; }
F64::run(($l16 + 2904) & 0xFFFFFFFF);
} while (false);
F709::run(($l16 + 2624) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
do {
do {
if (($addr = $l16 + 2624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t344 = \ord($__bloodpdfEngineM[$addr]);
$t345 = $t344;
if ($t345) { break 1; }
__storeI64($l16 + 2648, 0);
__storeI64($l16 + 2640, 0);
__storeI64($l16 + 2632, 0);
__storeI64($l16 + 2624, 0);
if (($addr = $l16 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2776, $t346);
if (($addr = $l16 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2784, $t347);
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t348;
__storeI64($l16 + 2792, $l50);
do {
do {
$t349 = ($l50 > 0);
if ($t349) { break 1; }
$t350 = ($l50 !== -5764607523034234880);
if ($t350) { break 2; }
} while (false);
F73::run(($l16 + 2776) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t352 = ($t351 < 1);
if ($t352) { break 2; }
F64::run(($l16 + 2880) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t354 = ($t353 < 1);
if ($t354) { break 1; }
F64::run(($l16 + 2880) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 2624, 0);
if (($addr = $l38 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2792, $t355);
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2784, $t356);
if (($addr = $l38) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2776, $t357);
__storeI64($l16 + 2632, 0);
__storeI64($l16 + 2640, 0);
__storeI64($l16 + 2648, 0);
} while (false);
do {
if (($addr = $l16 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t359 = ($t358 < 1);
if ($t359) { break 1; }
F64::run(($l16 + 2976) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2992, $t360);
if (($addr = $l16 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2984, $t361);
if (($addr = $l16 + 2776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2976, $t362);
continue 6;
} while (false);
F251::run($l54, $l52, $l58);
if (($addr = $l16 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t364 = ($t363 === 0);
if ($t364) { break 2; }
if (($addr = $l16 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 16, $t365);
if (($addr = $l16 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 8, $t366);
if (($addr = $l16 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40, $t367);
do {
do {
if (($addr = $l16 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t368;
$t369 = ($l50 > 0);
if ($t369) { break 1; }
$t370 = ($l50 !== -5764607523034234880);
if ($t370) { break 2; }
} while (false);
F73::run($l40);
} while (false);
do {
$t371 = ($l57 < 1);
if ($t371) { break 1; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 16, $t372);
if (($addr = $l16 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t373);
if (($addr = $l16 + 3024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t374);
if (($addr = $l16 + 3000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34, $t375);
if (($addr = $l16 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 8, $t376);
if (($addr = $l16 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 16, $t377);
if (($addr = $l16 + 2976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t378);
if (($addr = $l16 + 2984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t379);
if (($addr = $l16 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t380);
if (($addr = $l16 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32 + 16, $t381);
if (($addr = $l16 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32 + 8, $t382);
if (($addr = $l16 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32, $t383);
$l19 = 1;
$l6 = 0;
break 6;
} while (false);
F344::run($l53, $l56, $l51);
continue 4;
} while (false);
do {
if (($addr = $l16 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t385 = ($t384 < 1);
if ($t385) { break 1; }
F64::run(($l16 + 2952) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l16 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t387 = ($t386 < 1);
if ($t387) { break 1; }
F64::run(($l16 + 2976) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t388, 0, $t389);
do {
if (($addr = $l16 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t391 = ($t390 < 1);
if ($t391) { break 1; }
F64::run(($l16 + 3024) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
$l6 = 1;
$t392 = ($l57 < 1);
if ($t392) { break 4; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t393 = ($l50 < 1);
if ($t393) { break 1; }
F64::run(($l16 + 2904) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t394 = ($l19 === 0);
if ($t394) { break 1; }
F709::run(($l16 + 2592) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
if (($addr = $l16 + 2592) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t395 = \ord($__bloodpdfEngineM[$addr]);
$t396 = $t395;
if ($t396) { break 2; }
__storeI64($l16 + 2616, 0);
__storeI64($l16 + 2608, 0);
__storeI64($l16 + 2600, 0);
__storeI64($l16 + 2592, 0);
if (($addr = $l16 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2752, $t397);
if (($addr = $l16 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2760, $t398);
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t399;
__storeI64($l16 + 2768, $l50);
do {
do {
$t400 = ($l50 > 0);
if ($t400) { break 1; }
$t401 = ($l50 !== -5764607523034234880);
if ($t401) { break 2; }
} while (false);
F73::run(($l16 + 2752) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t403 = ($t402 < 1);
if ($t403) { break 3; }
F64::run(($l16 + 2880) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t405 = ($t404 < 1);
if ($t405) { continue 4; }
F64::run(($l16 + 2880) & 0xFFFFFFFF);
continue 4;
} while (false);
do {
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t407 = ($t406 < 1);
if ($t407) { break 1; }
F64::run(($l16 + 2880) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 2592, 0);
if (($addr = $l37 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2768, $t408);
if (($addr = $l37 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2760, $t409);
if (($addr = $l37) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2752, $t410);
__storeI64($l16 + 2600, 0);
__storeI64($l16 + 2608, 0);
__storeI64($l16 + 2616, 0);
} while (false);
do {
if (($addr = $l16 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t412 = ($t411 < 1);
if ($t412) { break 1; }
F64::run(($l16 + 2952) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2968, $t413);
if (($addr = $l16 + 2760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2960, $t414);
if (($addr = $l16 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2952, $t415);
continue 2;
} while (false);
do {
$t416 = ($l50 < 1);
if ($t416) { break 1; }
F64::run(($l16 + 2904) & 0xFFFFFFFF);
} while (false);
F670::run(($l16 + 424) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
if (($addr = $l16 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t417;
if (($addr = $l16 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t418;
if (($addr = $l16 + 428) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t419;
if (($addr = $l16 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t420;
do {
if (($addr = $l16 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t422 = ($t421 < 1);
if ($t422) { break 1; }
F64::run(($l16 + 2880) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 2720, $l50);
__storeI64($l16 + 2712, $l49);
__storeI32($l16 + 2708, $l6);
__storeI32($l16 + 2704, $l19);
F704::run(($l16 + 2856) & 0xFFFFFFFF, ($l16 + 2704) & 0xFFFFFFFF);
do {
if (($addr = $l16 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t424 = ($t423 < 1);
if ($t424) { break 1; }
F64::run(($l16 + 2704) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t425;
do {
if (($addr = $l16 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t426;
$t427 = ($l49 === 0);
if ($t427) { break 1; }
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t428;
__storeI64($l16 + 2696, $l50);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2688, $t429);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2680, $t430);
do {
do {
$t431 = ($l50 > 0);
if ($t431) { break 1; }
$t432 = ($l50 !== -5764607523034234880);
if ($t432) { break 2; }
} while (false);
F73::run(($l16 + 2680) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l6, $l49, $t433);
do {
if (($addr = $l16 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = ($t434 < 1);
if ($t435) { break 1; }
F64::run(($l16 + 3024) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3040, $t436);
if (($addr = $l16 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3032, $t437);
if (($addr = $l16 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3024, $t438);
continue 2;
} while (false);
if (($addr = $l16 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l6, 0, $t439);
continue 1;
}
} while (false);
__storeI328($l16 + 904, $l19);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t441 = ($t440 >= 1);
if ($t441) { break 2; }
break 3;
} while (false);
F65::run(($l16 + 400) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF);
if (($addr = $l16 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t442;
__storeI64($l16 + 2816, $l51);
if (($addr = $l16 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t443;
__storeI64($l16 + 2808, $l50);
if (($addr = $l16 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2800, $t444);
do {
do {
do {
$t445 = F66::run(($l16 + 2800) & 0xFFFFFFFF, 1240648);
$t446 = (($t445 & 1) === 0);
if ($t446) { break 1; }
$t447 = __ltu64(2, ((($l51 < -6917529027641081856)) ? (((($l51 >> 56) & 255)) & 31) : $l50));
if ($t447) { break 2; }
} while (false);
$l6 = 1;
$t448 = ($l51 < 1);
if ($t448) { break 2; }
F64::run(($l16 + 2800) & 0xFFFFFFFF);
break 2;
} while (false);
F702::run(($l16 + 2624) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF);
$l56 = 0;
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
$l64 = 0;
__storeI32($l29 + 16, 0);
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI32($l28 + 16, 0);
$l60 = 1097352;
__storeI32($l16 + 2592, 1097352);
__storeI32($l16 + 3048, 1097352);
if (($addr = $l16 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t449;
if (($addr = $l16 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t450;
$l50 = $l63;
if (($addr = $l16 + 2624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t451;
$l6 = $l69;
$l52 = 0;
$l57 = 0;
$l53 = 0;
$l59 = 0;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t452 = ($l50 === 0);
if ($t452) { break 1; }
do {
$t453 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l49 = $t453;
$t454 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l49 < -6917529027641081856));
$l55 = ($l19) ? (((($l49 >> 56) & 255)) & 31) : $t454;
$l49 = (\is_int($v64 = $l55 + -6) ? $v64 : __add64($l55, -6));
$t455 = !((2 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t455) { break 1; }
$t456 = ($l55 !== 13);
if ($t456) { break 5; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t458 = F21::run(($l19) ? $l6 : $t457, 1057511, 13);
$t459 = $t458;
if ($t459) { break 5; }
F65::run(($l16 + 376) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$l19 = (int)(($l57 < 1));
if (($addr = $l16 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t460;
if (($addr = $l16 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t461;
if (($addr = $l16 + 380) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t462;
if (($addr = $l16 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t463;
do {
$t464 = $l19;
if ($t464) { break 1; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 3064, $l57);
__storeI64($l16 + 3056, $l49);
__storeI32($l16 + 3052, $l48);
__storeI32($l16 + 3048, $l61);
$l64 = 1;
break 5;
} while (false);
do {
do {
$t465 = ($l49 & 0xFFFFFFFF);
if ($t465 === 0) { break 1; } elseif ($t465 === 1) { break 6; } elseif ($t465 === 2) { break 2; } else { break 1; }
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t467 = F21::run(($l19) ? $l6 : $t466, 1050327, 6);
$t468 = $t467;
if ($t468) { break 5; }
F65::run(($l16 + 304) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
if (($addr = $l16 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3016, $t469);
if (($addr = $l16 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3008, $t470);
if (($addr = $l16 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 3000, $t471);
F703::run(($l16 + 280) & 0xFFFFFFFF, ($l16 + 3000) & 0xFFFFFFFF);
if (($addr = $l16 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t472;
if (($addr = $l16 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t473;
if (($addr = $l16 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t474;
if (($addr = $l16 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t475;
do {
if (($addr = $l16 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t477 = ($t476 < 1);
if ($t477) { break 1; }
F64::run(($l16 + 3000) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 2992, $l49);
__storeI64($l16 + 2984, $l55);
__storeI32($l16 + 2980, $l19);
__storeI32($l16 + 2976, $l48);
F65::run(($l16 + 256) & 0xFFFFFFFF, ($l16 + 2976) & 0xFFFFFFFF);
if (($addr = $l16 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t478;
if (($addr = $l16 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t479;
if (($addr = $l16 + 260) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t480;
if (($addr = $l16 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t481;
do {
if (($addr = $l16 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t483 = ($t482 < 1);
if ($t483) { break 1; }
F64::run(($l16 + 2976) & 0xFFFFFFFF);
} while (false);
do {
$t484 = ($l56 < 1);
if ($t484) { break 1; }
F64::run(($l16 + 2592) & 0xFFFFFFFF);
} while (false);
__storeI32($l16 + 2596, $l19);
__storeI32($l16 + 2592, $l60);
__storeI64($l16 + 2608, $l49);
__storeI64($l16 + 2600, $l52);
$l54 = ((int)((((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $l52) !== 0))) | $l54;
$l56 = $l49;
break 5;
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t486 = __loadI64((($l19) ? $l6 : $t485));
$t487 = ($t486 !== 8319390351708679785);
if ($t487) { break 4; }
F65::run(($l16 + 352) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
if (($addr = $l16 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t488;
__storeI64($l16 + 2968, $l58);
if (($addr = $l16 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2960, $t489);
if (($addr = $l16 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 2952, $t490);
F670::run(($l16 + 328) & 0xFFFFFFFF, ($l16 + 2952) & 0xFFFFFFFF);
if (($addr = $l16 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t491;
if (($addr = $l16 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t492;
if (($addr = $l16 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t493;
if (($addr = $l16 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t494;
do {
$t495 = ($l58 < 1);
if ($t495) { break 1; }
F64::run(($l16 + 2952) & 0xFFFFFFFF);
} while (false);
__storeI32($l16 + 3028, $l19);
__storeI32($l16 + 3024, $l48);
__storeI64($l16 + 3040, $l49);
__storeI64($l16 + 3032, $l55);
$l19 = 0;
$l61 = (int)(($l49 < -6917529027641081856));
$l55 = __add64((($l61) ? (((($l49 >> 56) & 255)) & 31) : $l55), -4);
$t496 = ((1 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t496) { break 3; }
do {
do {
$t497 = ($l55 & 0xFFFFFFFF);
if ($t497 === 0) { break 2; } elseif ($t497 === 1) { break 1; } else { break 2; }
} while (false);
$t498 = F21::run(($l61) ? (($l16 + 3024) & 0xFFFFFFFF) : $l48, 1057811, 5);
$l19 = (int)(($t498 === 0));
break 4;
} while (false);
$t499 = __loadI32((($l61) ? (($l16 + 3024) & 0xFFFFFFFF) : $l48));
$t500 = ($t499 !== 1702195828);
if ($t500) { break 3; }
$l53 = 1;
$t501 = ($l49 < 1);
if ($t501) { break 2; }
F64::run(($l16 + 3024) & 0xFFFFFFFF);
break 2;
} while (false);
F251::run($l69, $l63, $l62);
do {
$t502 = ($l54 & $l53) & 1;
if ($t502) { break 1; }
do {
$t503 = ($l57 < 1);
if ($t503) { break 1; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
} while (false);
do {
$t504 = ($l56 < 1);
if ($t504) { break 1; }
F64::run(($l16 + 2592) & 0xFFFFFFFF);
} while (false);
$l6 = 1;
$t505 = ($l51 < 1);
if ($t505) { break 6; }
F64::run(($l16 + 2800) & 0xFFFFFFFF);
break 6;
} while (false);
do {
do {
do {
$l6 = (int)(($l56 < -6917529027641081856));
$t506 = ((($l6) ? (((($l56 >> 56) & 255)) & 31) : $l52) !== 1);
if ($t506) { break 1; }
$t507 = __loadI328U((($l6) ? (($l16 + 2592) & 0xFFFFFFFF) : $l60));
$t508 = (((((int)(($t507 === 42))) | $l64) & 1) === 0);
if ($t508) { break 2; }
break 3;
} while (false);
$t509 = $l64 & 1;
if ($t509) { break 2; }
} while (false);
do {
$t510 = ($l57 < 1);
if ($t510) { break 1; }
F64::run(($l16 + 3048) & 0xFFFFFFFF);
} while (false);
do {
$t511 = ($l56 < 1);
if ($t511) { break 1; }
F64::run(($l16 + 2592) & 0xFFFFFFFF);
} while (false);
$l6 = 1;
$t512 = ($l51 < 1);
if ($t512) { break 6; }
F64::run(($l16 + 2800) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l16 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31, $t513);
if (($addr = $l16 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31 + 8, $t514);
if (($addr = $l16 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31 + 16, $t515);
if (($addr = $l16 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30, $t516);
if (($addr = $l16 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 8, $t517);
if (($addr = $l16 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 16, $t518);
if (($addr = $l16 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1192, $t519);
if (($addr = $l16 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1184, $t520);
if (($addr = $l16 + 2800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 1176, $t521);
$l70 = $l64 & 1;
$l71 = $l59 & 1;
$l6 = 0;
break 5;
} while (false);
$l59 = 1;
break 2;
} while (false);
do {
$t522 = ($l49 < 1);
if ($t522) { break 1; }
F64::run(($l16 + 3024) & 0xFFFFFFFF);
} while (false);
$l53 = $l19 | $l53;
$l59 = ($l19 ^ 1) & $l59;
} while (false);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t524 = ($t523 >= 1);
if ($t524) { break 3; }
break 4;
} while (false);
F64::run(($l16 + 2392) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t526 = ($t525 < 1);
if ($t526) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
$t527 = $l6;
if ($t527) { continue 10; }
$t528 = F74::run($l11, 120, 1244111001);
__copy($__bloodpdfEngineM, $t528, $l40, 120);
continue 10;
} while (false);
F64::run(($l16 + 2392) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t530 = ($t529 < 1);
if ($t530) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
$t531 = $l6;
if ($t531) { continue 8; }
$t532 = F74::run($l10, 80, 1244111001);
$l6 = $t532;
__copy($__bloodpdfEngineM, $l6, ($l16 + 1176) & 0xFFFFFFFF, 72);
__storeI328($l6 + 73, $l70);
__storeI328($l6 + 72, $l71);
continue 8;
} while (false);
F64::run(($l16 + 2392) & 0xFFFFFFFF);
} while (false);
$t533 = $l6;
if ($t533) { continue 6; }
$t534 = F74::run($l9, 112, 1244111001);
$l6 = $t534;
__copy($__bloodpdfEngineM, $l6, ($l16 + 1248) & 0xFFFFFFFF, 96);
__storeI328($l6 + 108, $l68);
__storeI3216($l6 + 106, $l67);
__storeI3216($l6 + 104, $l66);
__storeI64($l6 + 96, $l65);
continue 6;
} while (false);
__storeI64($l43, 0);
__storeI64($l43 + 8, 0);
__storeI32($l43 + 16, 0);
__storeI32($l16 + 2368, 1097352);
F191::run($l2, ($l16 + 2368) & 0xFFFFFFFF);
F186::run(($l16 + 2368) & 0xFFFFFFFF, 1088627, 1, 1244111001);
F191::run(($l16 + 2544) & 0xFFFFFFFF, ($l16 + 2368) & 0xFFFFFFFF);
do {
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t536 = ($t535 < 1);
if ($t536) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t537;
if (($addr = $l16 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t538;
if (($addr = $l16 + 2372) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t539;
if (($addr = $l16 + 2368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t540;
break 2;
} while (false);
$l49 = 0;
$l6 = 0;
$l19 = 1097352;
do {
$t541 = ($l50 < 1);
if ($t541) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
$l50 = 0;
} while (false);
__storeI64($l16 + 2352, $l49);
__storeI32($l16 + 2348, $l6);
__storeI32($l16 + 2344, $l19);
__storeI64($l16 + 2360, $l50);
F679::run(($l16 + 2312) & 0xFFFFFFFF, $l13, $l14, $l15, ($l16 + 2344) & 0xFFFFFFFF, $l2);
do {
$t542 = ($l50 < 1);
if ($t542) { break 1; }
F64::run(($l16 + 2344) & 0xFFFFFFFF);
} while (false);
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t543;
__storeI64($l42, 0);
if (($addr = $l42 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t544;
__storeI64($l42 + 8, 0);
if (($addr = $l42 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t545;
__storeI64($l42 + 16, 0);
__storeI64($l16 + 2288, $l50);
__storeI64($l16 + 2296, $l49);
__storeI64($l16 + 2304, $l55);
if (($addr = $l16 + 2312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F695::run(($l16 + 2392) & 0xFFFFFFFF, $t546, ($l16 + 2288) & 0xFFFFFFFF, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
do {
if (($addr = $l16 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t548 = ($t547 < 1);
if ($t548) { break 1; }
F64::run(($l16 + 2288) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t550 = ($t549 < 1);
if ($t550) { continue 3; }
F64::run(($l16 + 2392) & 0xFFFFFFFF);
continue 3;
} while (false);
if (($addr = $l16 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t552 = ($t551 < 1);
if ($t552) { break 1; }
F64::run(($l16 + 2544) & 0xFFFFFFFF);
} while (false);
$l17 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l16 + 3072) & 0xFFFFFFFF;
}
}
