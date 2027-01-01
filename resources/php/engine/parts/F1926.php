<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1926 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l11 = ($__bloodpdfEngineG0 - 1968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = ((int)(($l2 === 4294967295))) | ((int)(!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))));
$l13 = $l12 | $l10;
$l14 = ($l1 + 760) & 0xFFFFFFFF;
$l15 = ($l6 + 32) & 0xFFFFFFFF;
$l16 = ($l6 + 64) & 0xFFFFFFFF;
$l17 = ($l1 + 3109) & 0xFFFFFFFF;
$l18 = ($l1 + 3110) & 0xFFFFFFFF;
$l19 = ($l1 + 1232) & 0xFFFFFFFF;
$l20 = ($l1 + 1080) & 0xFFFFFFFF;
$l21 = ($l1 + 1016) & 0xFFFFFFFF;
$l22 = ($l1 + 176) & 0xFFFFFFFF;
$l23 = ($l1 + 600) & 0xFFFFFFFF;
$l24 = ($l1 + 2504) & 0xFFFFFFFF;
if (($addr = $l1 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t0;
$l26 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
$l27 = ($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = ((($l11 + 664) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = ((($l11 + 64) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l30 = ((($l11 + 216) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l31 = ((($l11 + 1640) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l32 = ((($l11 + 280) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l33 = ((($l11 + 1704) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l34 = ((($l11 + 344) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l35 = ((($l11 + 1864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ((($l11 + 1584) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l37 = ((($l11 + 1536) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t1;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t2;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t3;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t4;
$l3 = ((($l11 + 1368) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l42 = ($l1 + 3034) & 0xFFFFFFFF;
$l43 = ($l1 + 1840) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = ($l4 === $l26);
if ($t5) { break 1; }
$l44 = (\is_int($v64 = $l25 - $l4) ? $v64 : __sub64($l25, $l4));
do {
$l6 = (int)(($l25 === $l4));
$t6 = ($l6 === 0);
if ($t6) { break 1; }
__storeI32($l11 + 1948, 0);
if (($addr = $l1 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t7;
$l2 = (int)(($l45 === 0));
__storeI64($l11 + 1960, ($l2) ? 0 : -5764607523034234880);
if (($addr = $l1 + 2504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = (int)(($l45 < -6917529027641081856));
__storeI32($l11 + 1944, ($l46) ? $l24 : $t8);
if (($addr = $l1 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1952, ($l46) ? (((($l45 >> 56) & 255)) & 31) : $t9);
do {
$t10 = $l2;
if ($t10) { break 1; }
F73::run(($l11 + 1944) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, $l23, 80);
do {
if (($addr = $l11 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
F1927::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l22, 160);
do {
if (($addr = $l11 + 728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
F1928::run(($l11 + 728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1704) & 0xFFFFFFFF, ($l11 + 728) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l11 + 664) & 0xFFFFFFFF, $l21, 64);
if (($addr = $l11 + 664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 === 1);
if ($t16) { break 4; }
break 5;
} while (false);
$l45 = (\is_int($v64 = $l44 + -1) ? $v64 : __add64($l44, -1));
$t17 = (($l45 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t17) { break 2; }
F48::run(165882213, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1968) & 0xFFFFFFFF;
return;
} while (false);
__storeI32($l11 + 1948, 0);
if (($addr = $l1 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t18 + (__mul32((($l45 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
$t19 = __loadI64((($l2 + 424) & 0xFFFFFFFF));
$l45 = $t19;
$l46 = (int)(($l45 === 0));
__storeI64($l11 + 1960, ($l46) ? 0 : -5764607523034234880);
$l47 = ($l2 + 408) & 0xFFFFFFFF;
if (($addr = $l47) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t21 = $l47;
$l47 = (int)(($l45 < -6917529027641081856));
__storeI32($l11 + 1944, ($l47) ? $t21 : $t20);
$t22 = __loadI64((($l2 + 416) & 0xFFFFFFFF));
__storeI64($l11 + 1952, ($l47) ? (((($l45 >> 56) & 255)) & 31) : $t22);
do {
$t23 = $l46;
if ($t23) { break 1; }
F73::run(($l11 + 1944) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 80);
do {
if (($addr = $l11 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = ($t24 !== 1);
if ($t25) { break 1; }
F1927::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l2, 160);
do {
if (($addr = $l11 + 728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t26 !== 1);
if ($t27) { break 1; }
F1928::run(($l11 + 728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1704) & 0xFFFFFFFF, ($l11 + 728) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l11 + 664) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF, 64);
if (($addr = $l11 + 664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 !== 1);
if ($t29) { break 2; }
} while (false);
F1929::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
__copy($__bloodpdfEngineM, ($l11 + 1640) & 0xFFFFFFFF, ($l11 + 664) & 0xFFFFFFFF, 64);
do {
if (($addr = $l11 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t30;
if (($addr = $l11 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = (($l45 < -6917529027641081856)) ? (((($l45 >> 56) & 255)) & 31) : $t31;
$t32 = ($l48 !== 0);
if ($t32) { break 1; }
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = $t33 & 255;
if ($t34) { break 1; }
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$t36 = $t35 & 255;
if ($t36) { break 1; }
if (($addr = $l11 + 664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = $t37 & 255;
if ($t38) { break 1; }
do {
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
$t41 = ($l45 < 1);
if ($t41) { continue 2; }
F64::run(($l11 + 1944) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
do {
do {
$t42 = $l6;
if ($t42) { break 1; }
$l49 = (\is_int($v64 = $l44 + -1) ? $v64 : __add64($l44, -1));
$t43 = !(($l49 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t43) { break 3; }
if (($addr = $l1 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t44 + (__mul32((($l49 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF, 48);
$t45 = __loadI328U((($l2 + 434) & 0xFFFFFFFF));
__storeI328($l11 + 1534, $t45);
$t46 = __loadI3216U((($l2 + 432) & 0xFFFFFFFF));
__storeI3216($l11 + 1532, $t46);
$l6 = ($l2 + 436) & 0xFFFFFFFF;
$l2 = ($l2 + 435) & 0xFFFFFFFF;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, $l20, 56);
__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, $l19, 48);
if (($addr = $l42) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 1534, $t47);
if (($addr = $l1 + 3032) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l11 + 1532, $t48);
$l2 = $l18;
$l6 = $l17;
} while (false);
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t49;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t50;
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
do {
$l47 = $l13 & 1;
$t51 = $l47;
if ($t51) { break 1; }
if (($addr = $l27 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t52;
do {
if (($addr = $l27 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t53;
$l2 = (int)(($l55 > (0.5)));
$t54 = $l2;
if ($t54) { break 1; }
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
$t55 = (((int)(($l54 > (0.5)))) === 0);
if ($t55) { break 2; }
} while (false);
$l53 = $l41;
do {
$l56 = (int)(($l54 > (0.5)));
$t56 = ($l56 === 0);
if ($t56) { break 1; }
if (($addr = $l27 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l53 = $l41 - $t57;
} while (false);
$l50 = $l38;
$l52 = $l40;
do {
$t58 = ($l2 === 0);
if ($t58) { break 1; }
if (($addr = $l27 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $l40 - $t59;
$l50 = $l55;
} while (false);
$l51 = ($l56) ? $l54 : $l39;
} while (false);
__storeF64($l11 + 1520, $l50);
__storeF64($l11 + 1512, $l51);
__storeF64($l11 + 1504, $l52);
__storeF64($l11 + 1496, $l53);
do {
do {
do {
do {
do {
do {
$l2 = $l10 & 1;
$t60 = $l2;
if ($t60) { break 1; }
do {
do {
do {
do {
$t61 = $l46;
if ($t61 === 0) { break 3; } elseif ($t61 === 1) { break 1; } elseif ($t61 === 2) { break 2; } else { break 3; }
} while (false);
F1552::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
break 3;
} while (false);
F1552::run(($l11 + 600) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
F1552::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 600) & 0xFFFFFFFF, $l15);
break 2;
} while (false);
if (($addr = $l11 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 656, $t62);
if (($addr = $l11 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 648, $t63);
if (($addr = $l11 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 640, $t64);
if (($addr = $l11 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 632, $t65);
} while (false);
if (($addr = $l11 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1488, $t66);
if (($addr = $l11 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1480, $t67);
if (($addr = $l11 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1472, $t68);
if (($addr = $l11 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1464, $t69);
$t70 = $l6;
if ($t70 === 0) { break 3; } elseif ($t70 === 1) { break 4; } elseif ($t70 === 2) { break 5; } elseif ($t70 === 3) { break 2; } else { break 3; }
} while (false);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t71;
__storeI64($l11 + 656, $l49);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t72;
__storeI64($l11 + 648, $l57);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t73;
__storeI64($l11 + 640, $l58);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t74;
__storeI64($l11 + 632, $l59);
__storeI64($l11 + 1464, $l59);
__storeI64($l11 + 1472, $l58);
__storeI64($l11 + 1480, $l57);
__storeI64($l11 + 1488, $l49);
} while (false);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1392, $t75);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1384, $t76);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1376, $t77);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1368, $t78);
__copy($__bloodpdfEngineM, $l3, $l9, 64);
break 4;
} while (false);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1392, $t79);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1384, $t80);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1376, $t81);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1368, $t82);
__copy($__bloodpdfEngineM, $l3, $l9, 64);
break 3;
} while (false);
F1552::run(($l11 + 568) & 0xFFFFFFFF, $l5, $l16);
F1549::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 568) & 0xFFFFFFFF);
F1402::run($l3, $l7, $l16);
break 2;
} while (false);
F1552::run(($l11 + 536) & 0xFFFFFFFF, $l5, $l16);
F1552::run(($l11 + 504) & 0xFFFFFFFF, ($l11 + 536) & 0xFFFFFFFF, $l15);
F1549::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 504) & 0xFFFFFFFF);
F1402::run(($l11 + 440) & 0xFFFFFFFF, $l7, $l16);
F1402::run($l3, ($l11 + 440) & 0xFFFFFFFF, $l15);
} while (false);
if (($addr = $l11 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t83;
if (($addr = $l11 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t84;
if (($addr = $l11 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l53 = $t85;
if (($addr = $l11 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t86;
__copy($__bloodpdfEngineM, ($l11 + 1304) & 0xFFFFFFFF, $l3, 64);
do {
do {
do {
do {
$t87 = ($l50 <= (0.0));
if ($t87) { break 1; }
$t88 = ($l52 <= (0.0));
if ($t88) { break 1; }
$t89 = $l12;
if ($t89) { break 2; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t90 = $l2;
if ($t90) { break 4; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t91 = $l6;
if ($t91) { break 4; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($addr = $l27 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l27 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t94 = (((int)(($t92 > $t93))) === 0);
if ($t94) { break 3; }
break 4;
} while (false);
do {
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = ($t95 !== 1);
if ($t96) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = ($t99 !== 1);
if ($t100) { break 1; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
} while (false);
$t101 = ($l45 < 1);
if ($t101) { continue 5; }
F64::run(($l11 + 1944) & 0xFFFFFFFF);
continue 5;
} while (false);
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t102 = $l2;
if ($t102) { break 2; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t103 = $l6;
if ($t103) { break 2; }
} while (false);
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($addr = $l1 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = $t104;
if ($t105) { break 1; }
F1552::run(($l11 + 408) & 0xFFFFFFFF, $l5, $l16);
F1549::run(($l11 + 64) & 0xFFFFFFFF, ($l11 + 408) & 0xFFFFFFFF);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t106;
$l54 = $l53;
do {
if (($addr = $l1 + 2756) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = ($t107 !== 2);
if ($t108) { break 1; }
$l54 = $l53;
if (($addr = $l1 + 2755) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$t110 = ($t109 !== 255);
if ($t110) { break 1; }
$l54 = $l53;
$t111 = ($l53 > $l61);
if ($t111) { break 1; }
$l54 = $l53;
$t112 = ($l61 != $l61);
if ($t112) { break 1; }
$l54 = $l61;
$t113 = ($l53 != $l61);
if ($t113) { break 1; }
$l54 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) & (\unpack('q', \pack('e', $l53))[1]))))[1];
} while (false);
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $t114;
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t115;
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t116;
$l55 = $l51;
do {
if (($addr = $l1 + 2708) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
$t118 = ($t117 !== 2);
if ($t118) { break 1; }
$l55 = $l51;
if (($addr = $l1 + 2707) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t119 = \ord($__bloodpdfEngineM[$addr]);
$t120 = ($t119 !== 255);
if ($t120) { break 1; }
$l55 = $l51;
$t121 = ($l51 > $l64);
if ($t121) { break 1; }
$l55 = $l51;
$t122 = ($l64 != $l64);
if ($t122) { break 1; }
$l55 = $l64;
$t123 = ($l51 != $l64);
if ($t123) { break 1; }
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l64))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
} while (false);
$l60 = $l53 + $l50;
do {
if (($addr = $l1 + 2724) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t124 = \ord($__bloodpdfEngineM[$addr]);
$t125 = ($t124 !== 2);
if ($t125) { break 1; }
if (($addr = $l1 + 2723) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$t127 = ($t126 !== 255);
if ($t127) { break 1; }
$l61 = $l61 + $l63;
$t128 = ($l60 < $l61);
if ($t128) { break 1; }
$t129 = ($l61 != $l61);
if ($t129) { break 1; }
do {
$t130 = ($l60 == $l61);
if ($t130) { break 1; }
$l60 = $l61;
break 2;
} while (false);
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) | (\unpack('q', \pack('e', $l60))[1]))))[1];
} while (false);
$l61 = $l51 + $l52;
do {
if (($addr = $l1 + 2740) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t131 = \ord($__bloodpdfEngineM[$addr]);
$t132 = ($t131 !== 2);
if ($t132) { break 1; }
if (($addr = $l1 + 2739) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t133 = \ord($__bloodpdfEngineM[$addr]);
$t134 = ($t133 !== 255);
if ($t134) { break 1; }
$l64 = $l64 + $l62;
$t135 = ($l61 < $l64);
if ($t135) { break 1; }
$t136 = ($l64 != $l64);
if ($t136) { break 1; }
do {
$t137 = ($l61 == $l64);
if ($t137) { break 1; }
$l61 = $l64;
break 2;
} while (false);
$l61 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l64))[1]) | (\unpack('q', \pack('e', $l61))[1]))))[1];
} while (false);
$l61 = $l61 - $l55;
$l60 = $l60 - $l54;
} while (false);
F1545::run(($l11 + 1302) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF);
if (($addr = $l11 + 1303) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t138;
if (($addr = $l11 + 1302) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t139 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t139;
do {
do {
if (($addr = $l43) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t140;
$t141 = (((int)(($l49 === 0))) === 0);
if ($t141) { break 1; }
$l65 = 0;
break 2;
} while (false);
if (($addr = $l1 + 1832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t143 = __loadI328U((($t142 + (((__remu64($l44, $l49)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l65 = $t143;
} while (false);
do {
$t144 = ($l45 < 1);
if ($t144) { break 1; }
F64::run(($l11 + 1944) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t145 = ($l48 === 0);
if ($t145) { break 1; }
do {
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$t147 = ($t146 !== 1);
if ($t147) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$t149 = ($t148 !== 1);
if ($t149) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t150 = \ord($__bloodpdfEngineM[$addr]);
$t151 = ($t150 !== 1);
if ($t151) { break 1; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
} while (false);
$t152 = $l12;
if ($t152) { continue 5; }
if (($addr = $l27 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t154 = !(($l44 ^ \PHP_INT_MIN) < ($t153 ^ \PHP_INT_MIN));
if ($t154) { continue 5; }
if (($addr = $l27 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l27 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t157 = __loadI32((($t156 + (((($l44 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t157;
$t158 = !(($l2 ^ \PHP_INT_MIN) < ($t155 ^ \PHP_INT_MIN));
if ($t158) { continue 5; }
if (($addr = $l27 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t159 + ((($l2 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t160;
$t161 = ($l50 <= (0.0));
if ($t161) { continue 5; }
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t162;
$t163 = ($l52 <= (0.0));
if ($t163) { continue 5; }
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t164;
if (($addr = $l11 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t165;
F1544::run(($l11 + 48) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l64, $l63, $l50, $l52);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l53 = $t166;
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t168;
F1546::run(($l11 + 1272) & 0xFFFFFFFF, $l56, $t167, $l64, $l54, $l51, ($l11 + 1536) & 0xFFFFFFFF);
if (($addr = $l11 + 1288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t169;
if (($addr = $l11 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t170;
if (($addr = $l11 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $t171;
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1546::run(($l11 + 1248) & 0xFFFFFFFF, $l46, $t172, $l63, $l55, $l53, $l37);
$t173 = (($l51 + $l62) <= ($l54 + (0.01)));
if ($t173) { continue 5; }
if (($addr = $l11 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t174;
$t175 = (($l53 + $l52) <= ($l55 + (0.01)));
if ($t175) { continue 5; }
$l54 = ($l54 + $l60) + (-0.01);
$t176 = ($l62 >= $l54);
if ($t176) { continue 5; }
$l55 = ($l55 + $l61) + (-0.01);
$t177 = ($l52 >= $l55);
if ($t177) { continue 5; }
if (($addr = $l11 + 1264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t178;
if (($addr = $l11 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l60 = $t179;
do {
$t180 = (($l65 & 255) === 0);
if ($t180) { break 1; }
$t181 = F280::run($l0, 624, 331764427);
$l2 = $t181;
__storeI328($l2 + 16, $l65);
__storeI64($l2 + 8, 4607182418800017408);
__storeI328($l2, 7);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, (\is_int($v64 = $t182 + 1) ? $v64 : __add64($t182, 1)));
} while (false);
F974::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
$l46 = $l47 & 1;
$l47 = $l56 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t183 = (((int)(($l52 < $l55))) === 0);
if ($t183) { break 3; }
$t184 = ($l2 > 255);
if ($t184) { break 3; }
$l50 = $l62;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t185 = (((int)(($l50 < $l54))) === 0);
if ($t185) { break 2; }
$t186 = ($l2 > 255);
if ($t186) { break 2; }
F1547::run($l0, $l6, ($l11 + 1464) & 0xFFFFFFFF, $l50, $l52, $l51, $l53);
do {
$t187 = ($l46 === 0);
if ($t187) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l64 + $l50;
continue 2;
} while (false);
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
$t188 = ($l47 === 0);
if ($t188) { break 3; }
$l52 = $l60 + $l52;
continue 1;
}
} while (false);
do {
do {
$t189 = $l2;
if ($t189) { break 1; }
F1549::run(($l11 + 1216) & 0xFFFFFFFF, ($l11 + 1464) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l11 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1240, $t190);
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1232, $t191);
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1224, $t192);
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1216, $t193);
} while (false);
if (($addr = $l11 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t194;
do {
do {
do {
if (($addr = $l11 + 1632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t195 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t195;
$t196 = ($l2 !== 3);
if ($t196) { break 1; }
F508::run(($l11 + 32) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l63);
if (($addr = $l11 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l66 = $t197;
F508::run(($l11 + 16) & 0xFFFFFFFF, $l36, $l66);
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = (($t199 === 0)) ? $l63 : $t198;
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t201 = ($t200 === 0);
if ($t201) { break 2; }
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = \unpack('e', \pack('q', $t202))[1];
break 3;
} while (false);
if (($addr = $l11 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l66 = $t203;
$l64 = $l63;
} while (false);
$l62 = $l66;
} while (false);
do {
do {
do {
$t204 = ($l64 <= (0.0));
if ($t204) { break 1; }
$t205 = ($l62 <= (0.0));
if ($t205) { break 1; }
F1544::run($l11, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l63, $l66, $l64, $l62);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t206;
$t207 = F1919::run(($l11 + 1536) & 0xFFFFFFFF, $l63 - $l64);
$l67 = $t207;
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $t208;
$t209 = F1919::run($l37, $l66 - $l62);
if (($addr = $l11 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l68 = $t210;
$l69 = $t209 + $l68;
if (($addr = $l11 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l70 = $t211;
$l71 = $l67 + $l70;
$t212 = (((int)(((\abs(($l71 - $l53))) < (0.01)))) === 0);
if ($t212) { break 3; }
$t213 = (((int)(((\abs(($l69 - $l51))) < (0.01)))) === 0);
if ($t213) { break 3; }
$t214 = (((int)(((\abs(($l64 - $l50))) < (0.01)))) === 0);
if ($t214) { break 3; }
$t215 = (((int)(((\abs(($l62 - $l52))) < (0.01)))) === 0);
if ($t215) { break 3; }
do {
$t216 = (($l65 & 255) === 0);
if ($t216) { break 1; }
$t217 = F280::run($l0, 624, 331764427);
$l2 = $t217;
__storeI328($l2 + 16, $l65);
__storeI64($l2 + 8, 4607182418800017408);
__storeI328($l2, 7);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, (\is_int($v64 = $t218 + 1) ? $v64 : __add64($t218, 1)));
} while (false);
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
$t220 = ($t219 === 0);
if ($t220) { break 2; }
do {
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t221 = \ord($__bloodpdfEngineM[$addr]);
$t222 = ($t221 !== 1);
if ($t222) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t223 = \ord($__bloodpdfEngineM[$addr]);
$t224 = ($t223 !== 1);
if ($t224) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1554::run(($l11 + 64) & 0xFFFFFFFF);
F136::run(($l11 + 1864) & 0xFFFFFFFF);
F1555::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
break 5;
} while (false);
do {
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t225 = \ord($__bloodpdfEngineM[$addr]);
$t226 = ($t225 !== 1);
if ($t226) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t227 = \ord($__bloodpdfEngineM[$addr]);
$t228 = ($t227 !== 1);
if ($t228) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t229 = \ord($__bloodpdfEngineM[$addr]);
$t230 = ($t229 !== 1);
if ($t230) { continue 6; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
continue 6;
} while (false);
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t231 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t231;
do {
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t232 = \ord($__bloodpdfEngineM[$addr]);
$t233 = ($t232 === 0);
if ($t233) { break 1; }
do {
$t234 = (($l2 & 255) !== 1);
if ($t234) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1554::run($l29);
F137::run(($l11 + 1704) & 0xFFFFFFFF);
F1556::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t235 = (($l2 & 255) === 0);
if ($t235) { break 3; }
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l28, 56);
F1554::run(($l11 + 64) & 0xFFFFFFFF);
F498::run(($l11 + 664) & 0xFFFFFFFF);
F1920::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t236 = $l47;
if ($t236) { break 1; }
do {
do {
if (($addr = $l27 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t238 = ($t237 > (0.5));
if ($t238) { break 1; }
if (($addr = $l27 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t240 = (((int)(($t239 > (0.5)))) === 0);
if ($t240) { break 3; }
$t241 = ($l2 !== 3);
if ($t241) { break 2; }
break 3;
} while (false);
$t242 = ($l2 === 3);
if ($t242) { break 2; }
} while (false);
$l72 = 0;
__storeI328($l11 + 1208, 0);
__storeF64($l11 + 1200, $l64);
__storeF64($l11 + 1192, $l71);
__storeI328($l11 + 1184, 0);
__storeF64($l11 + 1176, $l62);
__storeF64($l11 + 1168, $l69);
$l47 = 1;
$l73 = $l62;
$l52 = $l69;
$l74 = 0;
$l53 = $l64;
$l67 = $l71;
break 2;
} while (false);
F1546::run(($l11 + 1192) & 0xFFFFFFFF, $l56, $l70, $l63, $l54, $l64, ($l11 + 1536) & 0xFFFFFFFF);
if (($addr = $l11 + 1208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t243 = \ord($__bloodpdfEngineM[$addr]);
$l74 = $t243;
if (($addr = $l11 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l53 = $t244;
if (($addr = $l11 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t245;
F1546::run(($l11 + 1168) & 0xFFFFFFFF, $l46, $l68, $l66, $l55, $l62, $l37);
$l47 = 0;
if (($addr = $l11 + 1184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t246 = \ord($__bloodpdfEngineM[$addr]);
$l72 = $t246;
if (($addr = $l11 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l73 = $t247;
if (($addr = $l11 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t248;
} while (false);
do {
do {
do {
do {
$t249 = (($l64 + $l67) <= ($l54 + (0.01)));
if ($t249) { break 1; }
$t250 = (($l62 + $l52) <= ($l55 + (0.01)));
if ($t250) { break 1; }
$l51 = ($l54 + $l60) + (-0.01);
$t251 = ($l67 >= $l51);
if ($t251) { break 1; }
$l54 = ($l55 + $l61) + (-0.01);
$t252 = ($l52 >= $l54);
if ($t252) { break 1; }
do {
$t253 = (($l65 & 255) === 0);
if ($t253) { break 1; }
$t254 = F280::run($l0, 624, 331764427);
$l46 = $t254;
__storeI328($l46 + 16, $l65);
__storeI64($l46 + 8, 4607182418800017408);
__storeI328($l46, 7);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, (\is_int($v64 = $t255 + 1) ? $v64 : __add64($t255, 1)));
} while (false);
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t256 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t256;
$t257 = $l6;
if ($t257) { break 4; }
$t258 = (($l46 & 255) === 0);
if ($t258) { break 4; }
$t259 = F1419::run(($l11 + 1304) & 0xFFFFFFFF);
$t260 = $t259 & 1;
if ($t260) { break 4; }
$t261 = ($l2 === 3);
if ($t261) { break 4; }
do {
$t262 = $l47;
if ($t262) { break 1; }
$t263 = (((int)(((\abs(($l71 - $l70))) < (0.01)))) === 0);
if ($t263) { break 5; }
$t264 = (((int)(((\abs(($l69 - $l68))) < (0.01)))) === 0);
if ($t264) { break 5; }
$t265 = (((int)(((\abs(($l64 - $l63))) < (0.01)))) === 0);
if ($t265) { break 5; }
$t266 = (((int)(((\abs(($l62 - $l66))) < (0.01)))) === 0);
if ($t266) { break 5; }
} while (false);
if (($addr = $l11 + 1936) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t267 = \ord($__bloodpdfEngineM[$addr]);
$t268 = $t267;
if ($t268) { break 4; }
if (($addr = $l11 + 1937) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t269 = \ord($__bloodpdfEngineM[$addr]);
$t270 = $t269 & 1;
if ($t270) { break 4; }
do {
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$t272 = ($t271 !== 1);
if ($t272) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t273 = \ord($__bloodpdfEngineM[$addr]);
$t274 = ($t273 !== 1);
if ($t274) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 1938) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t275 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t275;
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t276 = (($l6 & 255) < 4);
if ($t276) { break 2; }
if (($addr = $l11 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t277 * (0.017453292519943295);
$t278 = F219::run($l50);
$l53 = $t278;
$t279 = F218::run($l50);
$l50 = -$t279;
break 3;
} while (false);
do {
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t280 = \ord($__bloodpdfEngineM[$addr]);
$t281 = ($t280 !== 1);
if ($t281) { break 1; }
F498::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t282 = \ord($__bloodpdfEngineM[$addr]);
$t283 = ($t282 !== 1);
if ($t283) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t284 = \ord($__bloodpdfEngineM[$addr]);
$t285 = ($t284 !== 1);
if ($t285) { continue 7; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
continue 7;
} while (false);
$l50 = sqrt((($l64 * $l64) + ($l62 * $l62)));
$l46 = (int)(($l50 > (1.0E-9)));
$l53 = ($l46) ? (__fdiv($l62, $l50)) : (0.7071067811865475);
$l53 = (($l2 < 3)) ? $l53 : (-$l53);
$l50 = ($l46) ? (__fdiv($l64, $l50)) : (0.7071067811865475);
do {
$t286 = $l6;
if ($t286 === 0) { break 1; } elseif ($t286 === 1) { break 2; } elseif ($t286 === 2) { break 2; } elseif ($t286 === 3) { break 1; } else { break 2; }
} while (false);
$l50 = -$l50;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1096) & 0xFFFFFFFF, $l35, 72);
F1554::run(($l11 + 1096) & 0xFFFFFFFF);
F136::run(($l11 + 1864) & 0xFFFFFFFF);
__storeI328($l11 + 1161, 1);
$l52 = ($l62 * (0.5)) + $l52;
$l51 = (($l62 * (\abs($l50))) + ($l64 * (\abs($l53)))) * (0.5);
$l50 = $l50 * $l51;
__storeF64($l11 + 1152, $l52 + $l50);
$l54 = ($l64 * (0.5)) + $l67;
$l53 = $l53 * $l51;
__storeF64($l11 + 1144, $l54 + $l53);
__storeF64($l11 + 1136, $l52 - $l50);
__storeF64($l11 + 1128, $l54 - $l53);
F1549::run(($l11 + 1064) & 0xFFFFFFFF, $l5);
if (($addr = $l11 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1550::run(($l11 + 1000) & 0xFFFFFFFF, $l14, $t287, $t288);
F1555::run($l0, ($l11 + 1064) & 0xFFFFFFFF, ($l11 + 1000) & 0xFFFFFFFF, ($l11 + 1096) & 0xFFFFFFFF);
continue 5;
} while (false);
F974::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t289 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t289;
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t290 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t290;
$l6 = $l74 & 1;
$l72 = $l72 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t291 = (((int)(($l52 < $l54))) === 0);
if ($t291) { break 1; }
$l50 = $l67;
$t292 = ($l2 <= 255);
if ($t292) { break 2; }
do {
$t293 = (($l56 & 255) !== 1);
if ($t293) { break 1; }
F498::run(($l11 + 1640) & 0xFFFFFFFF);
} while (false);
do {
$t294 = (($l47 & 255) !== 1);
if ($t294) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t295 = $l46 & 255;
if ($t295) { break 3; }
break 6;
} while (false);
do {
$t296 = (($l56 & 255) !== 1);
if ($t296) { break 1; }
F498::run(($l11 + 1640) & 0xFFFFFFFF);
} while (false);
do {
$t297 = (($l47 & 255) !== 1);
if ($t297) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t298 = $l46 & 255;
if ($t298) { break 2; }
break 5;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t299 = (((int)(($l50 < $l51))) === 0);
if ($t299) { break 2; }
$t300 = ($l2 > 255);
if ($t300) { break 2; }
__storeF64($l11 + 992, $l62);
__storeF64($l11 + 984, $l64);
__storeF64($l11 + 976, $l52);
__storeF64($l11 + 968, $l50);
do {
do {
$t301 = (($l46 & 255) === 0);
if ($t301) { break 1; }
__storeI64($l34, 0);
__storeI64($l34 + 8, 0);
__storeI64($l11 + 368, 0);
__storeI64($l11 + 360, 0);
__storeI64($l11 + 352, 0);
__storeI64($l11 + 344, 0);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1554::run(($l11 + 64) & 0xFFFFFFFF);
__storeI64($l11 + 384, -4647714812233515008);
__storeI64($l11 + 376, -4647714812233515008);
F1555::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 344) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t302 = (($l47 & 255) === 0);
if ($t302) { break 1; }
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
__storeI64($l11 + 304, 0);
__storeI64($l11 + 296, 0);
__storeI64($l11 + 288, 0);
__storeI64($l11 + 280, 0);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1554::run($l29);
__storeI64($l11 + 320, -4647714812233515008);
__storeI64($l11 + 312, -4647714812233515008);
F1556::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 280) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
$t303 = (($l56 & 255) === 0);
if ($t303) { break 1; }
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI64($l11 + 240, 0);
__storeI64($l11 + 232, 0);
__storeI64($l11 + 224, 0);
__storeI64($l11 + 216, 0);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l31, 56);
F1554::run(($l11 + 64) & 0xFFFFFFFF);
__storeI64($l11 + 256, -4647714812233515008);
__storeI64($l11 + 248, -4647714812233515008);
F1920::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 216) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
} while (false);
do {
$t304 = ($l6 === 0);
if ($t304) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l53 + $l50;
continue 2;
} while (false);
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
$t305 = $l72;
if ($t305) { break 2; }
do {
$t306 = (($l56 & 255) !== 1);
if ($t306) { break 1; }
F498::run(($l11 + 1640) & 0xFFFFFFFF);
} while (false);
do {
$t307 = (($l47 & 255) !== 1);
if ($t307) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t308 = (($l46 & 255) === 0);
if ($t308) { break 4; }
} while (false);
F136::run(($l11 + 1864) & 0xFFFFFFFF);
break 3;
} while (false);
$l52 = $l73 + $l52;
continue 1;
}
} while (false);
F1409::run($l0);
} while (false);
$t309 = (($l65 & 255) === 0);
if ($t309) { continue 2; }
$t310 = F280::run($l0, 624, 331764427);
__storeI328($t310, 8);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, (\is_int($v64 = $t311 + 1) ? $v64 : __add64($t311, 1)));
continue 2;
} while (false);
break;
}
F48::run(165882213, 103);
throw new \RuntimeException('wasm trap: unreachable');
}
}
