<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F712 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 1680) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 936, 0);
__storeI64($l3 + 928, 0);
__storeI64($l3 + 920, 0);
$l4 = ($l3 + 748) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$l6 = ((($l3 + 200) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l7 = ($l3 + 528) & 0xFFFFFFFF;
$l8 = ((($l3 + 584) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l9 = 0;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l10 === 14);
if ($t1) { break 2; }
$t2 = ($l5 === $l10);
if ($t2) { break 3; }
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI328U((($t3 + $l9) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
do {
do {
$l11 = (((($l9 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l9 : 0;
$l12 = $l11 & 255;
$t6 = ($l12 <= 12);
if ($t6) { break 1; }
$l13 = 1052497;
$l14 = 12;
break 2;
} while (false);
$t7 = __loadI32((($l12 << (2 & 31)) & 0xFFFFFFFF) + 1218504);
$l13 = $t7;
$t8 = __loadI64((($l12 << (3 & 31)) & 0xFFFFFFFF) + 1218400);
$l14 = $t8;
} while (false);
F713::run(($l3 + 584) & 0xFFFFFFFF, $l11);
__fill($__bloodpdfEngineM, $l8, 0, 72);
__storeI64($l4, 0);
__storeI64($l4 + 8, 0);
__storeI32($l4 + 16, 0);
__storeI328($l3 + 772, 0);
__storeI32($l3 + 768, $l9);
__storeI64($l3 + 640, 0);
__storeI64($l3 + 632, $l14);
__storeI32($l3 + 628, 0);
__storeI32($l3 + 624, $l13);
__storeI32($l3 + 744, 1097352);
__storeI64($l3 + 664, 0);
__storeI64($l3 + 656, $l14);
__storeI32($l3 + 652, 0);
__storeI32($l3 + 648, $l13);
$t9 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
__copy($__bloodpdfEngineM, $t9, ($l3 + 584) & 0xFFFFFFFF, 192);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = ((($l3 + 392) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l16 = ((($l3 + 392) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l17 = ($l3 + 460) & 0xFFFFFFFF;
$l18 = ((($l3 + 392) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l19 = (($l3 + 776) & 0xFFFFFFFF) | 4;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t10;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t11 = ($l10 === $l20);
if ($t11) { break 1; }
$l9 = ($l10 & 0xFFFFFFFF);
$l21 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l10 = $l21;
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t12 + ((($l9 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22 + 1616) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 !== 1);
if ($t14) { continue 6; }
do {
if (($addr = $l22 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
$t16 = !__ltu64(((\is_int($v64 = $l14 + -65536) ? $v64 : __add64($l14, -65536))), -65535);
if ($t16) { break 1; }
$l4 = 1050946;
$l13 = 0;
$l10 = 26;
$l14 = 0;
break 5;
} while (false);
if (($addr = $l22 + 1304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
if (($addr = $l22 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t18;
$l24 = (int)(($l23 === 0));
$l4 = ($l24) ? 1298688 : $l12;
if (($addr = $l22 + 1160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l14 === 0)) ? 1298688 : $t19;
$l25 = ($l22 + 792) & 0xFFFFFFFF;
if (($addr = $l22 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t20;
if (($addr = $l22 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
$l26 = 0;
__storeI64($l3 + 1368, 0);
__storeI64($l3 + 1376, 0);
__storeI64($l3 + 1384, 0);
if (($addr = $l22 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t22;
if (($addr = $l22 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t23;
if (($addr = $l22 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t24;
if (($addr = $l22 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t25;
$l30 = $l14 << (2 & 63);
F97::run(($l3 + 1344) & 0xFFFFFFFF, (\is_int($v64 = $l30 + 4) ? $v64 : __add64($l30, 4)));
$l31 = (($l29 === 0)) ? 1298688 : $l28;
$l32 = (($l27 === 0)) ? 1298688 : $l13;
$l10 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l9 + (((($l10 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l33 = ($l26 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l14 === $l10);
if ($t26) { break 2; }
F257::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
do {
do {
if (($addr = $l13) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
$t28 = ($l8 === 65535);
if ($t28) { break 1; }
if (($addr = $l22 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t30 = ($l8 >= $t29);
if ($t30) { break 1; }
$l34 = $l8;
$t31 = F714::run($l22, $l34);
$l8 = $t31;
$t32 = F714::run($l22, (\is_int($v64 = $l34 + 1) ? $v64 : __add64($l34, 1)));
$l35 = $t32;
$t33 = ($l35 <= $l8);
if ($t33) { break 1; }
$t34 = __loadI6432U($l22 + 720);
$l34 = $t34;
$l36 = $l35;
$t35 = !__ltu64($l29, ((\is_int($v64 = $l34 + $l36) ? $v64 : __add64($l34, $l36))));
if ($t35) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l13 = ($l13 + 2) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l37 = $l8;
$l38 = (\is_int($v64 = $l34 + $l37) ? $v64 : __add64($l34, $l37));
$l39 = (\is_int($v64 = $l36 - $l37) ? $v64 : __sub64($l36, $l37));
F212::run(($l3 + 1368) & 0xFFFFFFFF, ($l31 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l39);
do {
$t36 = (($l39 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
$t37 = F261::run($l31, $l29, $l38);
$t38 = (__s32((__s16_32($t37 & 65535))) > __s32(4294967295));
if ($t38) { break 1; }
$l40 = (\is_int($v64 = $l38 + 2) ? $v64 : __add64($l38, 2));
$l34 = 10;
if (($addr = $l3 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t39;
if (($addr = $l3 + 1368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = (\is_int($v64 = $l34 + 4) ? $v64 : __add64($l34, 4));
$t41 = (($l36 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t41) { break 7; }
$t42 = (($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t42) { break 2; }
$t43 = F256::run($l31, $l29, (\is_int($v64 = $l34 + $l38) ? $v64 : __add64($l34, $l38)));
$l13 = $t43;
$t44 = F256::run($l31, $l29, (\is_int($v64 = $l40 + $l34) ? $v64 : __add64($l40, $l34)));
F545::run(($l3 + 184) & 0xFFFFFFFF, $l25, $t44 & 65535);
$l36 = (\is_int($v64 = $l26 + $l34) ? $v64 : __add64($l26, $l34));
$t45 = (($l36 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t45) { break 6; }
$l37 = (\is_int($v64 = $l36 + 2) ? $v64 : __add64($l36, 2));
$t46 = (($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t46) { break 5; }
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t47;
F715::run($l8, $l41, $l37, ((($l36 & 255) === 1)) ? ((((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF)) : 0);
$l34 = __add64((($l13 & 1) ? 8 : 6), $l34);
do {
do {
$t48 = (($l13 & 8) === 0);
if ($t48) { break 1; }
$l36 = 2;
break 2;
} while (false);
do {
$t49 = (($l13 & 64) === 0);
if ($t49) { break 1; }
$l36 = 4;
break 2;
} while (false);
$l36 = (($l13 >> (4 & 31)) & 8);
} while (false);
$l34 = (\is_int($v64 = $l34 + $l36) ? $v64 : __add64($l34, $l36));
$t50 = $l13 & 32;
if ($t50) { continue 1; }
break;
}
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l3 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t51;
$t52 = (($l26 & 3) === 0);
if ($t52) { continue 3; }
F99::run(($l3 + 1368) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
break;
}
F257::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
do {
$t53 = ($l26 !== 0);
if ($t53) { break 1; }
F716::run(($l3 + 1368) & 0xFFFFFFFF, 0);
} while (false);
F97::run(($l3 + 1320) & 0xFFFFFFFF, $l30);
$t54 = __loadI6416U($l22 + 768);
$l36 = $t54;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l14 === $l10);
if ($t55) { break 2; }
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l13 = $t56;
do {
do {
$t57 = !(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
$t58 = __loadI6416U($l11);
$l34 = $t58;
$t59 = ($l34 === 65535);
if ($t59) { break 1; }
$l33 = ((__divu64((__add64(((\is_int($v64 = $l34 * $l36) ? $v64 : __mul64($l34, $l36))), 500)), 1000)) & 0xFFFFFFFF);
break 2;
} while (false);
$t60 = F275::run($l22, $l13);
$l33 = $t60;
} while (false);
$l8 = 0;
do {
$l35 = $l13 & 65535;
$t61 = ($l35 === 65535);
if ($t61) { break 1; }
if (($addr = $l22 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t63 = ($l35 >= $t62);
if ($t63) { break 1; }
$l34 = $l13 & 65535;
$t64 = __loadI6432U($l22 + 704);
$l26 = $t64;
do {
do {
if (($addr = $l22 + 774) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l13 = $t65;
$t66 = ($l35 >= ($l13 & 65535));
if ($t66) { break 1; }
$l34 = __add64(($l34 << (2 & 63)), $l26);
$t67 = __ltu64($l29, ((\is_int($v64 = $l34 + 4) ? $v64 : __add64($l34, 4))));
if ($t67) { break 3; }
$l34 = (\is_int($v64 = $l34 + 2) ? $v64 : __add64($l34, 2));
break 2;
} while (false);
$l30 = $l13 & 65535;
$l34 = __add64((__add64((((\is_int($v64 = $l34 - $l30) ? $v64 : __sub64($l34, $l30))) << (1 & 63)), ($l30 << (2 & 63)))), $l26);
$t68 = __ltu64($l29, ((\is_int($v64 = $l34 + 2) ? $v64 : __add64($l34, 2))));
if ($t68) { break 2; }
} while (false);
$t69 = F261::run($l28, $l29, $l34);
$l8 = $t69;
} while (false);
F258::run(($l3 + 1320) & 0xFFFFFFFF, $l33);
F258::run(($l3 + 1320) & 0xFFFFFFFF, $l8);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F260::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751474532);
do {
do {
do {
if (($addr = $l3 + 1576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$t71 = $t70;
if ($t71) { break 1; }
if (($addr = $l3 + 1592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t72;
F97::run(($l3 + 1296) & 0xFFFFFFFF, 54);
$t73 = __ltu64($l29, ((\is_int($v64 = $l9 + 54) ? $v64 : __add64($l9, 54))));
if ($t73) { break 3; }
F212::run(($l3 + 1296) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, 54);
if (($addr = $l3 + 1296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t74;
if (($addr = $l3 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t75;
F717::run($l9, $l10, 8, 0);
F715::run($l9, $l10, 50, 1);
F715::run($l9, $l10, 52, 0);
F260::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751672161);
if (($addr = $l3 + 1576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = ($t76 === 0);
if ($t77) { break 2; }
if (($addr = $l3 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t78;
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t79;
if (($addr = $l3 + 1588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t80;
if (($addr = $l3 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t81;
do {
if (($addr = $l3 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = ($t82 === 0);
if ($t83) { break 1; }
F85::run($l9);
} while (false);
do {
if (($addr = $l3 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 === 0);
if ($t85) { break 1; }
$t86 = __loadI6432U($l3 + 1320);
F85::run($t86);
} while (false);
do {
if (($addr = $l3 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = __loadI6432U($l3 + 1344);
F85::run($t89);
} while (false);
if (($addr = $l3 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = (((int)(($t90 === 0))) === 0);
if ($t91) { break 9; }
break 10;
} while (false);
if (($addr = $l3 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t92;
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t93;
if (($addr = $l3 + 1588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t94;
if (($addr = $l3 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t95;
do {
if (($addr = $l3 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 === 0);
if ($t97) { break 1; }
$t98 = __loadI6432U($l3 + 1320);
F85::run($t98);
} while (false);
do {
if (($addr = $l3 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t100 = ($t99 === 0);
if ($t100) { break 1; }
$t101 = __loadI6432U($l3 + 1344);
F85::run($t101);
} while (false);
if (($addr = $l3 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 === 0);
if ($t103) { break 9; }
break 8;
} while (false);
if (($addr = $l3 + 1592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t104;
F97::run(($l3 + 1272) & 0xFFFFFFFF, 36);
do {
$t105 = __ltu64($l29, ((\is_int($v64 = $l13 + 36) ? $v64 : __add64($l13, 36))));
if ($t105) { break 1; }
F212::run(($l3 + 1272) & 0xFFFFFFFF, ($l28 + $l13) & 0xFFFFFFFF, 36);
if (($addr = $l3 + 1272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t106;
if (($addr = $l3 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l14 & 0xFFFFFFFF);
F715::run($l11, $t107, 34, $l13);
F260::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1835104368);
if (($addr = $l3 + 1576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = $t108;
if ($t109) { break 7; }
if (($addr = $l3 + 1592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t110;
$t111 = __loadI6432U($l3 + 1596);
$l10 = $t111;
F97::run(($l3 + 1248) & 0xFFFFFFFF, $l10);
do {
$t112 = __ltu64($l29, ((\is_int($v64 = $l10 + $l9) ? $v64 : __add64($l10, $l9))));
if ($t112) { break 1; }
F212::run(($l3 + 1248) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, $l10);
if (($addr = $l3 + 1248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F715::run($t113, $t114, 4, $l13);
if (($addr = $l3 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1152, $t115);
if (($addr = $l3 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1144, $t116);
if (($addr = $l3 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1136, $t117);
if (($addr = $l3 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1112, $t118);
if (($addr = $l3 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1120, $t119);
if (($addr = $l3 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1128, $t120);
if (($addr = $l3 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1088, $t121);
if (($addr = $l3 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1096, $t122);
if (($addr = $l3 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1104, $t123);
if (($addr = $l3 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1080, $t124);
if (($addr = $l3 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1072, $t125);
if (($addr = $l3 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1064, $t126);
if (($addr = $l3 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1040, $t127);
if (($addr = $l3 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1048, $t128);
if (($addr = $l3 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1056, $t129);
if (($addr = $l3 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1016, $t130);
if (($addr = $l3 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1024, $t131);
if (($addr = $l3 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1032, $t132);
$l10 = 0;
$l9 = 0;
$l14 = 0;
do {
$t133 = $l24;
if ($t133) { break 1; }
F78::run(($l3 + 160) & 0xFFFFFFFF, 0, 0, 0, 8, $l23, 0, 2344548699);
if (($addr = $l3 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t134;
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t135;
} while (false);
__storeI64($l3 + 1592, $l14);
__storeI64($l3 + 1584, 0);
__storeI32($l3 + 1580, 0);
__storeI32($l3 + 1576, $l9);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t136 = ($l23 === $l10);
if ($t136) { break 2; }
do {
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t137;
$t138 = ($l9 > 1114111);
if ($t138) { break 1; }
$t139 = F74::run(($l3 + 1576) & 0xFFFFFFFF, 8, 2344548699);
__storeI64($t139, ($l9 << (32 & 63)) | $l10);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l3 + 1576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t140;
if (($addr = $l3 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t141;
F273::run($l8, $l26);
$l5 = 0;
__storeI64($l3 + 1560, 0);
__storeI64($l3 + 1552, 0);
__storeI64($l3 + 1544, 0);
$l24 = 0;
$l14 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = ((($l26 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l26;
$l9 = ($l8 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l42 = ($l5 & 0xFFFFFFFF);
$l11 = ((($l24 + (($l42 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l10 = $l14;
$t142 = ($l26 === $l10);
if ($t142) { break 1; }
$t143 = ($l36 !== $l10);
if ($t143) { break 2; }
F48::run(1172274349, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t145 = ($t144 === 0);
if ($t145) { break 1; }
F85::run($l8);
} while (false);
$l14 = 0;
__storeI64($l3 + 1528, 0);
__storeI64($l3 + 1520, 0);
__storeI64($l3 + 1512, 0);
__storeI64($l3 + 1608, 0);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1488, 0);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1504, 0);
$l25 = ($l24 + 12) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t146 = !(($l14 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t146) { break 2; }
do {
$t147 = !(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t147) { break 1; }
$l10 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l4 = ((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l9 = ($l25 + $l4) & 0xFFFFFFFF;
$l4 = ($l24 + $l4) & 0xFFFFFFFF;
if (($addr = $l4 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l33 = $t148;
$l13 = $l33;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t149;
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t150 = ($l34 !== $l10);
if ($t150) { break 1; }
$l14 = $l34;
break 2;
} while (false);
$t151 = ($l5 === $l10);
if ($t151) { break 2; }
$l11 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
$t152 = ($l12 !== $l11);
if ($t152) { break 3; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t153 = __loadI3216U((($l9 + 4294967292) & 0xFFFFFFFF));
$t154 = ($l12 !== $t153);
if ($t154) { break 1; }
$l11 = (($l13 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
$t155 = ($l12 !== $l11);
if ($t155) { break 4; }
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t157 = ($t156 === $l12);
if ($t157) { break 5; }
$l14 = $l10;
} while (false);
$t158 = F74::run(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t158, $l8);
$t159 = F74::run(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t159, $l4);
$t160 = F74::run(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t160, ($l33 - $l8) & 0xFFFFFFFF);
continue 7;
} while (false);
F48::run(1172274349, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(1172274349, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t161 = F74::run(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t161, 65535);
$t162 = F74::run(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t162, 65535);
$t163 = F74::run(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t163, 1);
if (($addr = $l3 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t164;
$l11 = ($l10 & 0xFFFFFFFF);
$l13 = ($l11 << (1 & 31)) & 0xFFFFFFFF;
$l14 = $l13 & 65534;
$l9 = 2;
$l4 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t165 = __ltu64($l14, (($l9 & 65535) << (1 & 63)));
if ($t165) { break 2; }
$l4 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
$t166 = (($l4 & 65535) !== $l4);
if ($t166) { break 3; }
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l3 + 1480, 0);
__storeI64($l3 + 1472, 0);
__storeI64($l3 + 1464, 0);
F718::run(($l3 + 1464) & 0xFFFFFFFF, 1024);
F258::run(($l3 + 1464) & 0xFFFFFFFF, ((($l11 << (3 & 31)) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF);
F718::run(($l3 + 1464) & 0xFFFFFFFF, 0);
F258::run(($l3 + 1464) & 0xFFFFFFFF, $l13);
F258::run(($l3 + 1464) & 0xFFFFFFFF, $l9);
F258::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
$l4 = (($l13 & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
$t167 = (($l4 & 65535) !== $l4);
if ($t167) { break 2; }
$l14 = 0;
if (($addr = $l3 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t168;
if (($addr = $l3 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t169;
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F258::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
do {
do {
$t170 = ($l10 === $l14);
if ($t170) { break 1; }
$t171 = ($l26 !== $l14);
if ($t171) { break 2; }
F48::run(1172274349, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 === 0);
if ($t173) { break 5; }
F85::run($l13);
break 5;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t174;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1172274349, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$l14 = $l10;
if (($addr = $l3 + 1512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t175;
$l9 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F258::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
$t176 = ($l14 === 0);
if ($t176) { break 2; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t177;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l3 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t179 = ($t178 === 0);
if ($t179) { break 1; }
F85::run($l13);
} while (false);
$l14 = 0;
if (($addr = $l3 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t180;
if (($addr = $l3 + 1488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t181;
$l9 = $l4;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t182 = ($l10 === $l14);
if ($t182) { break 1; }
$t183 = ($l26 !== $l14);
if ($t183) { break 2; }
F48::run(1172274349, 279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l3 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t185 = ($t184 === 0);
if ($t185) { break 1; }
F85::run($l4);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t186 = ($l10 === 0);
if ($t186) { break 2; }
F718::run(($l3 + 1464) & 0xFFFFFFFF, 0);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
continue 1;
}
} while (false);
if (($addr = $l3 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t187;
if (($addr = $l3 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t188;
if (($addr = $l3 + 1464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t189;
$l44 = (int)(!(($l34 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
$t190 = $l44;
if ($t190) { break 6; }
$l10 = 0;
__storeI64($l3 + 1456, 0);
__storeI64($l3 + 1448, 0);
__storeI64($l3 + 1440, 0);
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t191 = !(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t191) { break 6; }
$l9 = ($l10 & 0xFFFFFFFF);
$t192 = ($l42 + ($l9 ^ 4294967295)) & 0xFFFFFFFF;
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l4 = ($l24 + $l9) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t193;
$l45 = ($t192 + $l12) & 0xFFFFFFFF;
$l34 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l9 = ($l25 + $l9) & 0xFFFFFFFF;
if (($addr = $l4 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l33 = $t194;
$l4 = 0;
$l35 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l14 = $l34;
$t195 = ($l5 !== $l14);
if ($t195) { break 1; }
$l8 = $l45;
$l14 = $l5;
break 3;
} while (false);
$l8 = ($l12 + $l4) & 0xFFFFFFFF;
$l13 = ($l8 + 1) & 0xFFFFFFFF;
$t196 = ($l13 === 0);
if ($t196) { break 6; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
do {
$t197 = __loadI32((($l9 + 4294967292) & 0xFFFFFFFF));
$t198 = ($t197 === $l13);
if ($t198) { break 1; }
$l8 = $l35;
$l14 = $l10;
break 3;
} while (false);
$l34 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l11 = $t199;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l35 = $l13;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t200 = ($l11 === (($l33 + $l4) & 0xFFFFFFFF));
if ($t200) { continue 1; }
break;
}
} while (false);
F257::run(($l3 + 1440) & 0xFFFFFFFF, $l12);
F257::run(($l3 + 1440) & 0xFFFFFFFF, $l8);
F257::run(($l3 + 1440) & 0xFFFFFFFF, $l33);
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
$t201 = ($l26 === 0);
if ($t201) { break 5; }
$l10 = $l14;
continue 1;
}
} while (false);
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F258::run(($l3 + 1464) & 0xFFFFFFFF, $t202);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
F45::run(1172274349, 341);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 383);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l3 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t204 = ($t203 === 0);
if ($t204) { break 1; }
F85::run($l24);
} while (false);
__storeI64($l3 + 1432, 0);
__storeI64($l3 + 1424, 0);
__storeI64($l3 + 1416, 0);
F718::run(($l3 + 1416) & 0xFFFFFFFF, 3072);
F718::run(($l3 + 1416) & 0xFFFFFFFF, 0);
F20::run(($l3 + 144) & 0xFFFFFFFF, $l26, 0, 12, 0);
do {
do {
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t206 = (((int)(($t205 === 0))) === 0);
if ($t206) { break 1; }
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t207;
$l14 = (\is_int($v64 = $l10 + 16) ? $v64 : __add64($l10, 16));
$t208 = (($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t208) { break 2; }
F257::run(($l3 + 1416) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F716::run(($l3 + 1416) & 0xFFFFFFFF, 0);
F257::run(($l3 + 1416) & 0xFFFFFFFF, ($l26 & 0xFFFFFFFF));
if (($addr = $l3 + 1440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t209;
if (($addr = $l3 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t210;
F212::run(($l3 + 1416) & 0xFFFFFFFF, (($l10 === 0)) ? 1298688 : $l9, $l10);
do {
if (($addr = $l3 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t212 = ($t211 === 0);
if ($t212) { break 1; }
F85::run($l9);
} while (false);
if (($addr = $l3 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($t213 === 0));
$l9 = 2;
if (($addr = $l3 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t214;
if (($addr = $l3 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t215;
break 4;
} while (false);
F45::run(1172274349, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
$l13 = 0;
$l10 = 0;
do {
if (($addr = $l3 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t217 = ($t216 === 0);
if ($t217) { break 1; }
F85::run($l24);
$l4 = 1;
} while (false);
$l9 = 1;
} while (false);
__storeI64($l3 + 1408, 0);
__storeI64($l3 + 1400, 0);
__storeI64($l3 + 1392, 0);
F718::run(($l3 + 1392) & 0xFFFFFFFF, 0);
F258::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
F718::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F718::run(($l3 + 1392) & 0xFFFFFFFF, 256);
$l9 = (($l9 << (3 & 31)) & 0xFFFFFFFF) | 4;
F257::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
do {
do {
do {
do {
do {
do {
$t218 = $l44;
if ($t218) { break 1; }
F718::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F718::run(($l3 + 1392) & 0xFFFFFFFF, 2560);
$l11 = ($l9 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t219 = ($l11 < $l9);
if ($t219) { break 2; }
F257::run(($l3 + 1392) & 0xFFFFFFFF, $l11);
} while (false);
F212::run(($l3 + 1392) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $l43, $l23);
do {
$t220 = ($l36 === 0);
if ($t220) { break 1; }
F85::run($l43);
} while (false);
do {
$t221 = $l44;
if ($t221) { break 1; }
F212::run(($l3 + 1392) & 0xFFFFFFFF, (($l10 === 0)) ? 1298688 : $l13, $l10);
} while (false);
do {
$t222 = $l4;
if ($t222) { break 1; }
F85::run($l13);
} while (false);
if (($addr = $l3 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1008, $t223);
if (($addr = $l3 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1000, $t224);
if (($addr = $l3 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 992, $t225);
do {
do {
$t226 = __loadI64((($l22 + 104) & 0xFFFFFFFF));
$l10 = $t226;
$t227 = __loadI64((($l22 + 96) & 0xFFFFFFFF));
$t228 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t227) === 0);
if ($t228) { break 1; }
if (($addr = $l22 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t229;
__storeI64($l3 + 1592, $l10);
if (($addr = $l22 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1584, $t230);
if (($addr = $l22 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1576, $t231);
do {
$t232 = ($l10 > 0);
if ($t232) { break 1; }
$t233 = ($l10 !== -5764607523034234880);
if ($t233) { break 3; }
} while (false);
F73::run(($l3 + 1576) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1584, 8);
__storeI32($l3 + 1580, 0);
__storeI32($l3 + 1576, 1061501);
} while (false);
do {
do {
$t234 = __loadI64((($l22 + 128) & 0xFFFFFFFF));
$l10 = $t234;
$t235 = __loadI64((($l22 + 120) & 0xFFFFFFFF));
$t236 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t235) === 0);
if ($t236) { break 1; }
$l9 = ($l22 + 112) & 0xFFFFFFFF;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t237;
__storeI64($l3 + 1560, $l10);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1552, $t238);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1544, $t239);
do {
$t240 = ($l10 > 0);
if ($t240) { break 1; }
$t241 = ($l10 !== -5764607523034234880);
if ($t241) { break 3; }
} while (false);
F73::run(($l3 + 1544) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 1560, 0);
__storeI64($l3 + 1552, 15);
__storeI32($l3 + 1548, 0);
__storeI32($l3 + 1544, 1051997);
} while (false);
__storeI64($l3 + 1528, 0);
__storeI64($l3 + 1520, 0);
__storeI64($l3 + 1512, 0);
F75::run(($l3 + 128) & 0xFFFFFFFF, 0, 3, 0, 2, 820831263);
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t242;
$l12 = ($l26 & 0xFFFFFFFF);
__storeI64($l12, 1688867040264193);
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t243;
__storeI64($l3 + 1432, $l10);
if (($addr = $l3 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1416, $t244);
if (($addr = $l3 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1424, $t245);
do {
do {
$t246 = ($l10 > 0);
if ($t246) { break 1; }
$t247 = ($l10 !== -5764607523034234880);
if ($t247) { break 2; }
} while (false);
F73::run(($l3 + 1416) & 0xFFFFFFFF);
} while (false);
$l14 = 0;
F75::run(($l3 + 112) & 0xFFFFFFFF, 0, 3, 0, 24, 820831263);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t248;
if (($addr = $l3 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t249;
if (($addr = $l3 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t250);
if (($addr = $l3 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t251);
if (($addr = $l3 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t252);
__storeI64((($l13 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l13 + 32) & 0xFFFFFFFF), 7);
__storeI32((($l13 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l13 + 24) & 0xFFFFFFFF), 1053981);
if (($addr = $l3 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l13 + 48) & 0xFFFFFFFF), $t253);
if (($addr = $l3 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l13 + 56) & 0xFFFFFFFF), $t254);
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l13 + 64) & 0xFFFFFFFF), $t255);
if (($addr = $l3 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l13 + 72) & 0xFFFFFFFF), $t256);
if (($addr = $l3 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l13 + 80) & 0xFFFFFFFF), $t257);
if (($addr = $l3 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l13 + 88) & 0xFFFFFFFF), $t258);
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1608, 0);
__storeI64($l3 + 1504, 0);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1488, 0);
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t259 = ($l10 === 4);
if ($t259) { break 2; }
__storeI64($l3 + 1480, 0);
$l9 = ($l13 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t261;
$l4 = (int)(($l5 < -6917529027641081856));
__storeI32($l3 + 1464, ($l4) ? $l9 : $t260);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1472, ($l4) ? (((($l5 >> 56) & 255)) & 31) : $t262);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t263 = F719::run(($l3 + 1464) & 0xFFFFFFFF);
$l9 = $t263;
$t264 = ($l9 === 1114112);
if ($t264) { break 2; }
$t265 = ($l9 > 65535);
if ($t265) { continue 1; }
F258::run(($l3 + 1512) & 0xFFFFFFFF, $l9);
continue 1;
}
} while (false);
$t266 = F74::run(($l3 + 1608) & 0xFFFFFFFF, 2, 820831263);
$l9 = ($l14 & 0xFFFFFFFF);
__storeI3216($t266, $l9);
if (($addr = $l3 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t267;
$l9 = (((($l14 & 0xFFFFFFFF)) & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
$t268 = (($l9 & 65535) !== $l9);
if ($t268) { break 4; }
$t269 = F74::run(($l3 + 1488) & 0xFFFFFFFF, 2, 820831263);
__storeI3216($t269, $l9);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
F344::run($l13, 4, $l34);
$l10 = 0;
__storeI64($l3 + 1440, 0);
__storeI64($l3 + 1448, 0);
__storeI64($l3 + 1456, 0);
if (($addr = $l3 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t270;
if (($addr = $l3 + 1512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t271;
$l9 = 0;
F718::run(($l3 + 1440) & 0xFFFFFFFF, 0);
F718::run(($l3 + 1440) & 0xFFFFFFFF, 1024);
$l4 = 54;
if (($addr = $l3 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t272;
if (($addr = $l3 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t273;
if (($addr = $l3 + 1488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t274;
if (($addr = $l3 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t275;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F258::run(($l3 + 1440) & 0xFFFFFFFF, $l4);
do {
do {
$t276 = ($l10 === 4);
if ($t276) { break 1; }
F718::run(($l3 + 1440) & 0xFFFFFFFF, 768);
F718::run(($l3 + 1440) & 0xFFFFFFFF, 256);
F718::run(($l3 + 1440) & 0xFFFFFFFF, 2308);
$t277 = __loadI3216U((($l12 + $l9) & 0xFFFFFFFF));
F258::run(($l3 + 1440) & 0xFFFFFFFF, $t277);
$t278 = ($l5 !== $l10);
if ($t278) { break 2; }
F48::run(410415631, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l3 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t280 = ($t279 === 0);
if ($t280) { break 1; }
F85::run($l13);
} while (false);
do {
if (($addr = $l3 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t282 = ($t281 === 0);
if ($t282) { break 1; }
F85::run($l11);
} while (false);
F85::run($l26 & 4294967295);
F212::run(($l3 + 1440) & 0xFFFFFFFF, (($l14 === 0)) ? 1298688 : $l8, $l14);
do {
$t283 = ($l23 === 0);
if ($t283) { break 1; }
F85::run($l8);
} while (false);
if (($addr = $l3 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 984, $t284);
if (($addr = $l3 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 976, $t285);
if (($addr = $l3 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 968, $t286);
__storeI64($l3 + 1576, 0);
__storeI64($l3 + 1584, 0);
__storeI64($l3 + 1592, 0);
F716::run(($l3 + 1576) & 0xFFFFFFFF, 768);
F262::run(($l3 + 1512) & 0xFFFFFFFF, $l32, $l27, 1886352244);
if (($addr = $l3 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t287 = \ord($__bloodpdfEngineM[$addr]);
$t288 = ($t287 === 1);
if ($t288) { break 3; }
break 7;
} while (false);
$t289 = __loadI3216U((($l13 + $l9) & 0xFFFFFFFF));
F258::run(($l3 + 1440) & 0xFFFFFFFF, $t289);
$t290 = ($l34 === $l10);
if ($t290) { break 5; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t291 = __loadI3216U((($l11 + $l9) & 0xFFFFFFFF));
$l4 = $t291;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l3 + 1528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t293 = ($t292 < 32);
if ($t293) { break 4; }
if (($addr = $l3 + 1524) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t294;
$t295 = __ltu64($l29, ((\is_int($v64 = $l9 + 32) ? $v64 : __add64($l9, 32))));
if ($t295) { break 4; }
F212::run(($l3 + 1576) & 0xFFFFFFFF, ((($l28 + $l9) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 28);
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
break 5;
} while (false);
F45::run(1172274349, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(410415631, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(410415631, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t296 = (((int)(($l10 === 0))) === 0);
if ($t296) { break 1; }
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
break 3;
} while (false);
F99::run(($l3 + 1576) & 0xFFFFFFFF, 0);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
continue 1;
}
} while (false);
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t297;
__storeI64($l9 + 16, $l10);
if (($addr = $l3 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t298;
__storeI64($l9 + 8, $l14);
if (($addr = $l3 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t299;
__storeI64($l9, $l5);
__storeI64($l3 + 944, $l5);
__storeI64($l3 + 952, $l14);
__storeI64($l3 + 960, $l10);
F69::run(($l3 + 96) & 0xFFFFFFFF, 0, 8, 0, 32, 113519515);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t300;
if (($addr = $l3 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t301;
if (($addr = $l3 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t302);
if (($addr = $l3 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t303);
if (($addr = $l3 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t304);
__storeI32($l9 + 24, 1751474532);
if (($addr = $l3 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 32) & 0xFFFFFFFF), $t305);
if (($addr = $l3 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 40) & 0xFFFFFFFF), $t306);
if (($addr = $l3 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 48) & 0xFFFFFFFF), $t307);
__storeI32((($l9 + 56) & 0xFFFFFFFF), 1751672161);
if (($addr = $l3 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 64) & 0xFFFFFFFF), $t308);
if (($addr = $l3 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 72) & 0xFFFFFFFF), $t309);
if (($addr = $l3 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 80) & 0xFFFFFFFF), $t310);
__storeI32((($l9 + 88) & 0xFFFFFFFF), 1835104368);
__storeI32((($l9 + 120) & 0xFFFFFFFF), 1752003704);
__storeI32((($l9 + 152) & 0xFFFFFFFF), 1819239265);
if (($addr = $l3 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 112) & 0xFFFFFFFF), $t311);
if (($addr = $l3 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 104) & 0xFFFFFFFF), $t312);
if (($addr = $l3 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 96) & 0xFFFFFFFF), $t313);
if (($addr = $l3 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 144) & 0xFFFFFFFF), $t314);
if (($addr = $l3 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 136) & 0xFFFFFFFF), $t315);
if (($addr = $l3 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 128) & 0xFFFFFFFF), $t316);
if (($addr = $l3 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 176) & 0xFFFFFFFF), $t317);
if (($addr = $l3 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 168) & 0xFFFFFFFF), $t318);
if (($addr = $l3 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 160) & 0xFFFFFFFF), $t319);
__storeI32((($l9 + 184) & 0xFFFFFFFF), 1735162214);
if (($addr = $l3 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 208) & 0xFFFFFFFF), $t320);
if (($addr = $l3 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 200) & 0xFFFFFFFF), $t321);
if (($addr = $l3 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 192) & 0xFFFFFFFF), $t322);
__storeI32((($l9 + 216) & 0xFFFFFFFF), 1668112752);
if (($addr = $l3 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 240) & 0xFFFFFFFF), $t323);
if (($addr = $l3 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 232) & 0xFFFFFFFF), $t324);
if (($addr = $l3 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 224) & 0xFFFFFFFF), $t325);
__storeI32((($l9 + 248) & 0xFFFFFFFF), 1851878757);
if (($addr = $l3 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 272) & 0xFFFFFFFF), $t326);
if (($addr = $l3 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 264) & 0xFFFFFFFF), $t327);
if (($addr = $l3 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 256) & 0xFFFFFFFF), $t328);
__storeI32((($l9 + 280) & 0xFFFFFFFF), 1886352244);
__storeI64($l3 + 1240, $l10);
__storeI64($l3 + 1232, 9);
__storeI32($l3 + 1228, 0);
__storeI32($l3 + 1224, $l9);
__storeI32($l3 + 1220, 1886545264);
__storeI64($l3 + 1212, 7449362185239684973);
__storeI64($l3 + 1204, 7167043539125350194);
$l9 = ($l3 + 1204) & 0xFFFFFFFF;
$l10 = 5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t329 = ($l10 === 0);
if ($t329) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t330;
F262::run(($l3 + 1184) & 0xFFFFFFFF, $l32, $l27, $l4);
do {
if (($addr = $l3 + 1184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t331 = \ord($__bloodpdfEngineM[$addr]);
$t332 = ($t331 !== 1);
if ($t332) { break 1; }
$t333 = __loadI6432U($l3 + 1200);
$l14 = $t333;
$t334 = ($l14 === 0);
if ($t334) { break 1; }
if (($addr = $l3 + 1196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t335;
$t336 = __ltu64($l29, ((\is_int($v64 = $l14 + $l13) ? $v64 : __add64($l14, $l13))));
if ($t336) { break 1; }
F97::run(($l3 + 1160) & 0xFFFFFFFF, $l14);
F212::run(($l3 + 1160) & 0xFFFFFFFF, ($l31 + $l13) & 0xFFFFFFFF, $l14);
$t337 = F68::run(($l3 + 1224) & 0xFFFFFFFF, 32, 113519515);
$l13 = $t337;
__storeI32($l13 + 24, $l4);
if (($addr = $l3 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t338);
if (($addr = $l3 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t339);
if (($addr = $l3 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t340);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 1;
if (($addr = $l3 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t341;
$l29 = (((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : 1;
$l33 = 0;
$l23 = -1;
if (($addr = $l3 + 1228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t342;
if (($addr = $l3 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t343;
if (($addr = $l3 + 1224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t344;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t345 = ($l10 === $l29);
if ($t345) { break 2; }
$l36 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l5 = $l23;
$l4 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t346 = ($l5 === 0);
if ($t346) { break 2; }
$l26 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t347 = !(($l26 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t347) { break 8; }
$t348 = !(($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t348) { break 7; }
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$t349 = __loadI32((($l9 + 24) & 0xFFFFFFFF));
$t350 = __loadI32((($l9 + 56) & 0xFFFFFFFF));
$t351 = ($t349 <= $t350);
if ($t351) { break 2; }
do {
$t352 = ($l34 !== 0);
if ($t352) { break 1; }
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, $l14);
$l35 = 0;
__storeI32($l3 + 1612, 0);
__storeI32($l3 + 1608, $l13);
F720::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
if (($addr = $l3 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t353;
if (($addr = $l3 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t354;
if (($addr = $l3 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t355;
} while (false);
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1600, $t356);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1592, $t357);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1584, $t358);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1576, $t359);
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9 + 16, 0);
__storeI32($l9 + 24, 0);
$t360 = !(($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t360) { break 6; }
do {
$t361 = ($l34 !== 0);
if ($t361) { break 1; }
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, $l14);
$l35 = 0;
__storeI32($l3 + 1612, 0);
__storeI32($l3 + 1608, $l13);
F720::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
if (($addr = $l3 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t362;
if (($addr = $l3 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t363;
if (($addr = $l3 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t364;
} while (false);
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$l11 = ($l9 + 56) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1568, $t365);
$l12 = ($l9 + 48) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1560, $t366);
$l8 = ($l9 + 40) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1552, $t367);
$l9 = ($l9 + 32) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1544, $t368);
if (($addr = $l3 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t369);
if (($addr = $l3 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t370);
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t371);
if (($addr = $l3 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t372);
$t373 = !(($l26 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t373) { break 5; }
do {
$t374 = ($l34 !== 0);
if ($t374) { break 1; }
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, $l14);
$l35 = 0;
__storeI32($l3 + 1612, 0);
__storeI32($l3 + 1608, $l13);
F720::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
if (($addr = $l3 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t375;
if (($addr = $l3 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t376;
if (($addr = $l3 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t377;
} while (false);
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1536, $t378);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1528, $t379);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1520, $t380);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1512, $t381);
if (($addr = $l3 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t382);
if (($addr = $l3 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t383);
if (($addr = $l3 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t384);
if (($addr = $l3 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 24, $t385);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l4 = ($l4 + 4294967264) & 0xFFFFFFFF;
F721::run(($l3 + 1512) & 0xFFFFFFFF);
$l10 = $l26;
continue 1;
}
} while (false);
__storeI64($l3 + 1232, $l14);
__storeI32($l3 + 1228, $l35);
__storeI32($l3 + 1224, $l13);
__storeI64($l3 + 1240, $l34);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l33 = ($l33 + 32) & 0xFFFFFFFF;
$l10 = $l36;
continue 1;
}
} while (false);
$l10 = $l14 << (4 & 63);
$l9 = 16;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t386 = __ltu64($l10, (($l9 & 65535) << (1 & 63)));
if ($t386) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l23 = 0;
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1608, 0);
F716::run(($l3 + 1608) & 0xFFFFFFFF, 256);
F258::run(($l3 + 1608) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F258::run(($l3 + 1608) & 0xFFFFFFFF, $l9);
F258::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F258::run(($l3 + 1608) & 0xFFFFFFFF, ((($l10 & 0xFFFFFFFF)) - $l9) & 0xFFFFFFFF);
$l10 = $l10 | 12;
$l5 = $l14;
$l9 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t387 = ($l5 !== 0);
if ($t387) { break 1; }
$l10 = 0;
break 3;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l9 + 8) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t389;
$t390 = F722::run((($l26 === 0)) ? 1298688 : $t388, $l26);
$l11 = $t390;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t391;
$t392 = __loadI32((($l9 + 24) & 0xFFFFFFFF));
$l4 = $t392;
F257::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F257::run(($l3 + 1608) & 0xFFFFFFFF, $l11);
F257::run(($l3 + 1608) & 0xFFFFFFFF, ($l10 & 0xFFFFFFFF));
F257::run(($l3 + 1608) & 0xFFFFFFFF, ($l26 & 0xFFFFFFFF));
$l23 = (($l4 === 1751474532)) ? $l10 : $l23;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l9 = ($l9 + 32) & 0xFFFFFFFF;
$l10 = __add64((((\is_int($v64 = $l26 + 3) ? $v64 : __add64($l26, 3))) & 562949953421308), $l10);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t393 = ($l10 === $l14);
if ($t393) { break 1; }
$l9 = ($l13 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t395;
F212::run(($l3 + 1608) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $t394, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l3 + 1616) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t396 = \ord($__bloodpdfEngineM[$addr]);
$t397 = (($t396 & 3) === 0);
if ($t397) { break 3; }
F99::run(($l3 + 1608) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
if (($addr = $l3 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t398;
do {
do {
$t399 = ($l23 !== 0);
if ($t399) { break 1; }
if (($addr = $l3 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t400;
break 2;
} while (false);
if (($addr = $l3 + 1608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t401;
$t402 = __ltu64($l10, ((\is_int($v64 = $l23 + 12) ? $v64 : __add64($l23, 12))));
if ($t402) { break 1; }
$t403 = F722::run((($l10 === 0)) ? 1298688 : $l9, $l10);
F717::run($l9, $l10, (\is_int($v64 = $l23 + 8) ? $v64 : __add64($l23, 8)), (2981146554 - $t403) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 1612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t404;
if (($addr = $l3 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t405;
F723::run($l13, $l14, $l34);
__storeI64($l3 + 888, $l5);
__storeI64($l3 + 880, $l10);
__storeI32($l3 + 876, $l4);
__storeI32($l3 + 872, $l9);
break 21;
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
F48::run(409347378, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(409347378, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(409347378, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(409347378, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t406 = __loadI6432U($l9);
$l14 = $t406;
$t407 = !(($l14 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t407) { break 2; }
$l13 = ($l12 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t408;
do {
$t409 = ($l5 === 0);
if ($t409) { break 1; }
$l14 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t411 = ($t410 === $l4);
if ($t411) { continue 2; }
} while (false);
break;
}
$l14 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t412 = F74::run(($l3 + 1544) & 0xFFFFFFFF, 8, 2344548699);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($t412, $t413);
$l34 = __add64($l34, (((int)(($l4 < 65535)))));
if (($addr = $l3 + 1544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t414;
if (($addr = $l3 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t415;
continue 2;
} while (false);
break;
}
F48::run(1172274349, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(56759757, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(56759757, 181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(56759757, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(819165120, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(819165120, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(819165120, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t416 = (($l2 & 1) === 0);
if ($t416) { break 1; }
if (($addr = $l3 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t418 = ($t417 !== 0);
if ($t418) { break 1; }
F713::run(($l3 + 200) & 0xFFFFFFFF, 0);
__storeI32($l3 + 384, 0);
__fill($__bloodpdfEngineM, $l6, 0, 72);
__storeI328($l3 + 388, 0);
__storeI64($l3 + 256, 0);
__storeI64($l3 + 248, 9);
__storeI32($l3 + 244, 0);
__storeI32($l3 + 240, 1060198);
__storeI64($l3 + 364, 0);
__storeI32($l3 + 360, 1097352);
__storeI64($l3 + 280, 0);
__storeI64($l3 + 272, 9);
__storeI32($l3 + 268, 0);
__storeI32($l3 + 264, 1060198);
__storeI64($l3 + 372, 0);
__storeI32($l3 + 380, 0);
$t419 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
__copy($__bloodpdfEngineM, $t419, ($l3 + 200) & 0xFFFFFFFF, 192);
} while (false);
if (($addr = $l3 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t420);
if (($addr = $l3 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t421);
if (($addr = $l3 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t422);
$__bloodpdfEngineG0 = ($l3 + 1680) & 0xFFFFFFFF;
return;
} while (false);
if (($addr = $l3 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t423;
if (($addr = $l3 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t424;
if (($addr = $l3 + 1588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t425;
if (($addr = $l3 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t426;
do {
if (($addr = $l3 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t428 = ($t427 === 0);
if ($t428) { break 1; }
F85::run($l11);
} while (false);
do {
if (($addr = $l3 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t430 = ($t429 === 0);
if ($t430) { break 1; }
F85::run($l9);
} while (false);
do {
if (($addr = $l3 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t432 = ($t431 === 0);
if ($t432) { break 1; }
$t433 = __loadI6432U($l3 + 1320);
F85::run($t433);
} while (false);
do {
if (($addr = $l3 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = ($t434 === 0);
if ($t435) { break 1; }
$t436 = __loadI6432U($l3 + 1344);
F85::run($t436);
} while (false);
if (($addr = $l3 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t438 = ($t437 === 0);
if ($t438) { break 2; }
} while (false);
$t439 = __loadI6432U($l3 + 1368);
F85::run($t439);
} while (false);
__storeI64($l3 + 912, $l14);
__storeI64($l3 + 904, $l10);
__storeI32($l3 + 900, $l13);
__storeI32($l3 + 896, $l4);
F64::run(($l3 + 896) & 0xFFFFFFFF);
if (($addr = $l22 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 888, $t440);
if (($addr = $l22 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 880, $t441);
if (($addr = $l22 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 872, $t442);
F284::run(($l3 + 872) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l10 = 0;
$l14 = 0;
$l4 = 0;
$l5 = 0;
do {
if (($addr = $l22 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t443;
$t444 = ($l34 === 0);
if ($t444) { break 1; }
F78::run(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 4, $l34, 0, 491623999);
if (($addr = $l22 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t445;
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t446;
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t447;
} while (false);
$l11 = ($l22 + 1304) & 0xFFFFFFFF;
__storeI64($l3 + 864, $l5);
__storeI64($l3 + 856, 0);
__storeI32($l3 + 852, 0);
__storeI32($l3 + 848, $l4);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t448 = ($l14 === $l10);
if ($t448) { break 2; }
if (($addr = $l22 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t450 = !(($l10 ^ \PHP_INT_MIN) < ($t449 ^ \PHP_INT_MIN));
if ($t450) { break 3; }
do {
if (($addr = $l22 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t452 = __loadI3216U((($t451 + $l9) & 0xFFFFFFFF));
$l4 = $t452;
$t453 = ($l4 !== 65535);
if ($t453) { break 1; }
if (($addr = $l22 + 1160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t455 = __loadI3216U((($t454 + $l9) & 0xFFFFFFFF));
$t456 = F276::run($l22, $t455);
$l4 = $t456;
} while (false);
$t457 = F74::run(($l3 + 848) & 0xFFFFFFFF, 4, 491623999);
$l13 = $t457;
__storeI3216($l13 + 2, $l4);
__storeI3216($l13, ($l10 & 0xFFFFFFFF));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t458 = __loadI64((($l22 + 128) & 0xFFFFFFFF));
$l10 = $t458;
$t459 = __loadI64((($l22 + 120) & 0xFFFFFFFF));
$l9 = ($l22 + (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t459) === 0)) ? 1136 : 112)) & 0xFFFFFFFF;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t460;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l10 < -6917529027641081856));
$l10 = ($l4) ? (((($l10 >> 56) & 255)) & 31) : $t461;
F97::run(($l3 + 1656) & 0xFFFFFFFF, $l10);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4) ? $l9 : $t462;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t463 = ($l10 === 0);
if ($t463) { break 2; }
do {
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t464 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t464;
$t465 = (((($l9 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t465) { break 1; }
$t466 = ((((($l9 & 4294967263) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t466) { break 1; }
$l13 = $l9 & 255;
$t467 = ($l13 === 95);
if ($t467) { break 1; }
$t468 = ($l13 !== 45);
if ($t468) { break 2; }
} while (false);
F99::run(($l3 + 1656) & 0xFFFFFFFF, $l9);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F264::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 1656) & 0xFFFFFFFF);
__storeI32($l3 + 1580, 0);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t469;
__storeI64($l3 + 1592, $l10);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t470;
__storeI64($l3 + 1584, $l14);
if (($addr = $l3 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t471;
__storeI32($l3 + 1576, $l9);
do {
$t472 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l14) !== 0);
if ($t472) { break 1; }
$l4 = (int)(($l10 < 1));
$l9 = 1051125;
$l14 = 13;
$l10 = 0;
$t473 = $l4;
if ($t473) { break 1; }
F64::run(($l3 + 1576) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 840, $l10);
__storeI64($l3 + 832, $l14);
__storeI32($l3 + 828, 0);
__storeI32($l3 + 824, $l9);
if (($addr = $l22 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t474;
if (($addr = $l22 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t475;
$l10 = 6;
F97::run(($l3 + 1632) & 0xFFFFFFFF, 6);
$l9 = ((__mul32($l9, 2654435761)) ^ ((($l4 * 40503) & 0xFFFFFFFF))) ^ 1513888638;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t476 = ($l10 === 0);
if ($t476) { break 2; }
$l4 = __divu($l9, 26);
F99::run(($l3 + 1632) & 0xFFFFFFFF, (((((($l4 * 230) & 0xFFFFFFFF)) + $l9) & 0xFFFFFFFF) + 65) & 0xFFFFFFFF);
$l9 = ($l4 ^ ($l9 >> (5 & 31))) ^ 2654435769;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
continue 1;
}
} while (false);
F264::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 1632) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t477;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t478;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t479;
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
__storeI32($l19 + 16, 0);
__storeI32($l3 + 804, 0);
__storeI32($l3 + 776, 1097352);
__storeI64($l3 + 816, $l14);
__storeI64($l3 + 808, $l10);
__storeI32($l3 + 800, $l9);
F191::run(($l3 + 800) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t481 = ($t480 < 1);
if ($t481) { break 1; }
F64::run(($l3 + 800) & 0xFFFFFFFF);
} while (false);
F186::run(($l3 + 776) & 0xFFFFFFFF, 1088778, 1, 491623999);
F191::run(($l3 + 824) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t483 = ($t482 < 1);
if ($t483) { break 1; }
F64::run(($l3 + 824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l22 + 1304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l22 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t485;
if (($addr = $l22 + 1328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l22 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t487;
F724::run($l3, (($l10 === 0)) ? 1298688 : $t484, $l10, (($l14 === 0)) ? 1298688 : $t486, $l14);
if (($addr = $l22 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t488;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t489;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t490;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t491;
__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l22, 40);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t492);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t493);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t494);
F725::run($l7);
__storeI64($l17, 0);
__storeI64($l17 + 8, 0);
__storeI32($l17 + 16, 0);
if (($addr = $l3 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t495);
if (($addr = $l3 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t496);
if (($addr = $l3 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t497);
if (($addr = $l3 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t498);
if (($addr = $l3 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t499);
if (($addr = $l3 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t500);
__storeI32($l3 + 576, $l9);
__storeI328($l3 + 580, 1);
__storeI32($l3 + 456, 1097352);
if (($addr = $l3 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t501);
if (($addr = $l3 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t502);
if (($addr = $l3 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t503);
__storeI64($l3 + 568, $l14);
__storeI64($l3 + 560, $l10);
__storeI32($l3 + 556, 0);
__storeI32($l3 + 552, $l4);
$t504 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
__copy($__bloodpdfEngineM, $t504, ($l3 + 392) & 0xFFFFFFFF, 192);
$l10 = $l21;
continue 2;
} while (false);
break;
}
F48::run(245811999, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(245811999, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
