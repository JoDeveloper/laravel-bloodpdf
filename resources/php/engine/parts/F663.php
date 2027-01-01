<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F663 {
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
$l6 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 664, 0);
__storeI64($l6 + 656, 0);
__storeI64($l6 + 648, 0);
__storeI64($l6 + 640, 0);
__storeI64($l6 + 608, 0);
__storeI64($l6 + 616, 0);
__storeI64($l6 + 624, 0);
__storeI64($l6 + 632, 0);
__storeI64($l6 + 576, 0);
__storeI64($l6 + 584, 0);
__storeI64($l6 + 592, 0);
__storeI64($l6 + 600, 0);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
__fill($__bloodpdfEngineM, ($l6 + 1224) & 0xFFFFFFFF, 0, 128);
__storeI328($l6 + 1223, 0);
$l8 = $l2;
$l9 = 0;
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
$l11 = (int)(($l10 === 0));
$t2 = $l11;
if ($t2) { break 1; }
$t3 = F267::run($l10, 1, 1422330935);
$l9 = ($t3 & 0xFFFFFFFF);
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
$l8 = ((($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l2;
} while (false);
$l12 = ($l0 + 24) & 0xFFFFFFFF;
$l13 = (($l6 + 1624) & 0xFFFFFFFF) | 2;
$l14 = (($l6 + 1624) & 0xFFFFFFFF) | 1;
$l15 = ((($l6 + 944) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l6 + 864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l6 + 1136) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ((($l6 + 1448) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l19 = ((($l6 + 1504) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l20 = ((($l6 + 1536) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ((($l6 + 1592) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l6 + 1648) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ($l6 + 1052) & 0xFFFFFFFF;
$l24 = ($l6 + 1048) & 0xFFFFFFFF;
$l25 = ($l6 + 1028) & 0xFFFFFFFF;
$l26 = ($l6 + 1024) & 0xFFFFFFFF;
$l27 = ((($l6 + 976) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
$l28 = ((($l6 + 976) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l29 = 0;
$l30 = 0;
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l32 = $l2;
$t5 = ($l32 === $l8);
if ($t5) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
$t7 = (($l32 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
F48::run(711165467, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t8 = $l11;
if ($t8) { break 1; }
F85::run($l9);
} while (false);
F316::run(($l6 + 1224) & 0xFFFFFFFF);
do {
$t9 = (($l31 & 1) === 0);
if ($t9) { break 1; }
__fill($__bloodpdfEngineM, ($l6 + 1648) & 0xFFFFFFFF, 0, 128);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t10;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t11;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
$l32 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = ($l10 & 0xFFFFFFFF);
$l36 = (($l35 * 112) & 0xFFFFFFFF);
$l1 = ($l35 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t13 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$l2 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t14 = !(($l2 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
$l35 = ($l34 + $l36) & 0xFFFFFFFF;
$t15 = __loadI32((($l35 + 4294967280) & 0xFFFFFFFF));
$l37 = $t15;
do {
$t16 = __loadI64((($l35 + 4294967200) & 0xFFFFFFFF));
$l38 = $t16;
$t17 = __loadI64((($l35 + 4294967192) & 0xFFFFFFFF));
$l39 = (int)(($l38 < -6917529027641081856));
$t18 = ((($l39) ? (((($l38 >> 56) & 255)) & 31) : $t17) !== 2);
if ($t18) { break 1; }
$l40 = ($l35 + 4294967184) & 0xFFFFFFFF;
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t20 = __loadI3216U((($l39) ? $l40 : $t19));
$t21 = ($t20 !== 21076);
if ($t21) { break 1; }
F545::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 1648) & 0xFFFFFFFF, $l37);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t22;
$l35 = (((((($l38 >> 32) & 4294967295)) & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
do {
$l38 = $l38 & 255;
$t23 = ($l38 === 0);
if ($t23) { break 1; }
$t24 = ($l35 === 0);
if ($t24) { break 5; }
} while (false);
F291::run(($l6 + 1648) & 0xFFFFFFFF, $l37, (($l38 !== 0)) ? $l35 : 1);
break 7;
} while (false);
$t25 = __loadI32((($l35 + 4294967284) & 0xFFFFFFFF));
$t26 = $t25;
if ($t26) { break 6; }
$t27 = !(($l37 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t27) { break 4; }
$t28 = __loadI32((((($l34 + ((($l37 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF));
F545::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 1648) & 0xFFFFFFFF, $t28);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t29;
$l35 = (((((($l10 >> 32) & 4294967295)) & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
do {
$l10 = $l10 & 255;
$t30 = ($l10 === 0);
if ($t30) { break 1; }
$t31 = ($l35 === 0);
if ($t31) { break 6; }
} while (false);
$l35 = (($l10 !== 0)) ? $l35 : 1;
do {
$t32 = ($l33 !== 0);
if ($t32) { break 1; }
__storeI64($l6 + 1608, 0);
__storeI64($l6 + 1600, $l32);
__storeI32($l6 + 1596, 0);
__storeI32($l6 + 1592, $l34);
F664::run(($l6 + 1592) & 0xFFFFFFFF, $l32, $l32);
if (($addr = $l6 + 1592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t33;
if (($addr = $l6 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t34;
if (($addr = $l6 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t35;
__storeI64($l0 + 16, $l33);
__storeI64($l0 + 8, $l32);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l34);
} while (false);
__storeI32((((($l34 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 100) & 0xFFFFFFFF), $l35);
$l10 = $l2;
continue 8;
} while (false);
F622::run(($l6 + 1648) & 0xFFFFFFFF);
break 8;
} while (false);
F48::run(447605228, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(447605228, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(447605228, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(447605228, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l36 = ($l36 + 4294967184) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 1776) & 0xFFFFFFFF;
return;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t36;
$l41 = ($l32 & 0xFFFFFFFF);
$l39 = (($l41 * 28) & 0xFFFFFFFF);
$l35 = ($l36 + $l39) & 0xFFFFFFFF;
if (($addr = $l35 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t37;
if (($addr = $l35 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l37 = $t38;
if (($addr = $l35) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t39;
if (($addr = $l35 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l40 = $t40;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 !== 0);
if ($t42) { break 1; }
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l36);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t43;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t44;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t45);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l36);
} while (false);
$l2 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
__storeI32((((($l36 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), 0);
do {
$l35 = $l37 & 255;
$t46 = $l35;
if ($t46) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t47;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 !== 0);
if ($t49) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t50;
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l35);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t51;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t52;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t53);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l35);
} while (false);
__storeI32((((($l35 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), 1);
continue 2;
} while (false);
$l38 = $l40;
$l10 = $l34;
$t54 = ($l35 === 3);
if ($t54) { continue 1; }
$t55 = !(($l10 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t55) { continue 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = ($t56 + ((($l34 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t57 = __loadI32((($l36 + 20) & 0xFFFFFFFF));
$l37 = $t57;
$t58 = ($l37 === 0);
if ($t58) { continue 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t59;
$l43 = $l37;
$t60 = !(($l43 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t60) { continue 1; }
do {
$l44 = $l42 & 1;
$t61 = ($l44 === 0);
if ($t61) { break 1; }
$t62 = __loadI328U((($l36 + 27) & 0xFFFFFFFF));
$t63 = $t62;
if ($t63) { continue 2; }
} while (false);
$l45 = 0;
do {
$t64 = !(($l32 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
$t65 = __loadI6432U((($l4 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l45 = $t65;
} while (false);
do {
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t66;
$l47 = (int)(!(($l45 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)));
$t67 = $l47;
if ($t67) { break 1; }
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = ($t68 + (__mul32((($l45 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t69 = __loadI328U((($l36 + 3035) & 0xFFFFFFFF));
$t70 = ($t69 === 20);
if ($t70) { continue 2; }
$t71 = __loadI64((($l36 + 2592) & 0xFFFFFFFF));
$l48 = $t71;
$t72 = __loadI64((($l36 + 2584) & 0xFFFFFFFF));
$t73 = (((($l48 < -6917529027641081856)) ? (((($l48 >> 56) & 255)) & 31) : $t72) !== 0);
if ($t73) { continue 2; }
$t74 = __loadI328U((($l36 + 3036) & 0xFFFFFFFF));
$t75 = ($t74 !== 3);
if ($t75) { break 1; }
F666::run(($l6 + 640) & 0xFFFFFFFF, $l1, $l41, 1217752);
do {
do {
if (($addr = $l6 + 640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = $t76;
if ($t77) { break 1; }
$l49 = 0;
$l50 = 0;
$l36 = 1097352;
$l48 = 0;
break 2;
} while (false);
if (($addr = $l6 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t78;
if (($addr = $l6 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t79;
if (($addr = $l6 + 652) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t80;
if (($addr = $l6 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t81;
} while (false);
__storeI64($l6 + 664, 0);
__storeI64($l6 + 656, 0);
__storeI64($l6 + 648, 0);
__storeI64($l6 + 640, 0);
__storeI64($l6 + 1208, $l48);
__storeI64($l6 + 1200, $l49);
__storeI32($l6 + 1196, $l50);
__storeI32($l6 + 1192, $l36);
do {
$t82 = F483::run($l1, $l41, 1218064);
$t83 = (($t82 & 1) === 0);
if ($t83) { break 1; }
$t84 = ($l48 < 1);
if ($t84) { continue 3; }
F64::run(($l6 + 1192) & 0xFFFFFFFF);
continue 3;
} while (false);
do {
$t85 = F483::run($l1, $l41, 1218040);
$t86 = (($t85 & 1) === 0);
if ($t86) { break 1; }
$t87 = ($l48 < 1);
if ($t87) { continue 3; }
F64::run(($l6 + 1192) & 0xFFFFFFFF);
continue 3;
} while (false);
do {
do {
$l51 = (int)(($l48 < -6917529027641081856));
$l49 = ($l51) ? (((($l48 >> 56) & 255)) & 31) : $l49;
$t88 = ($l49 === 11);
if ($t88) { break 1; }
$l50 = 0;
$t89 = ($l49 !== 6);
if ($t89) { break 2; }
$t90 = F21::run(($l51) ? (($l6 + 1192) & 0xFFFFFFFF) : $l36, 1053664, 6);
$t91 = $t90;
if ($t91) { break 2; }
$t92 = ($l48 < 1);
if ($t92) { continue 4; }
F64::run(($l6 + 1192) & 0xFFFFFFFF);
continue 4;
} while (false);
$t93 = F21::run(($l51) ? (($l6 + 1192) & 0xFFFFFFFF) : $l36, 1054365, 11);
$l50 = (int)(($t93 === 0));
} while (false);
do {
$t94 = ($l48 < 1);
if ($t94) { break 1; }
F64::run(($l6 + 1192) & 0xFFFFFFFF);
} while (false);
$t95 = $l50;
if ($t95) { continue 2; }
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
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t96;
$l36 = ($l50 + ((($l37 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l36 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t97;
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = (int)(($l48 < -6917529027641081856));
$t99 = ((($l51) ? (((($l48 >> 56) & 255)) & 31) : $t98) !== 3);
if ($t99) { break 1; }
if (($addr = $l36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t101 = F21::run(($l51) ? $l36 : $t100, 1055730, 3);
$t102 = $t101;
if ($t102) { break 1; }
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$t103 = ($l37 === 0);
if ($t103) { break 2; }
$l43 = $l37;
} while (false);
do {
$t104 = !(($l43 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t104) { break 1; }
$l52 = (($l37 * 112) & 0xFFFFFFFF);
$t105 = __loadI328U((((($l50 + $l52) & 0xFFFFFFFF) + 108) & 0xFFFFFFFF));
$l51 = $t105;
do {
do {
$t106 = $l47;
if ($t106) { break 1; }
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t108 = __loadI328U((((($t107 + (__mul32((($l45 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3041) & 0xFFFFFFFF));
$l36 = $t108;
do {
$t109 = ($l35 === 2);
if ($t109) { break 1; }
$l53 = (int)(($l36 !== 0));
break 3;
} while (false);
$t110 = $l36;
if ($t110) { continue 24; }
break 23;
} while (false);
$l53 = 0;
$t111 = ($l35 === 2);
if ($t111) { break 22; }
} while (false);
do {
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = !(($l38 ^ \PHP_INT_MIN) < ($t112 ^ \PHP_INT_MIN));
if ($t113) { break 1; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = ($t114 + ((($l40 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l35 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t115;
if (($addr = $l35) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t116;
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t117;
F666::run(($l6 + 1136) & 0xFFFFFFFF, $l1, $l41, 1217536);
do {
if (($addr = $l6 + 1136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1184, $t120);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1176, $t121);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1168, $t122);
F65::run(($l6 + 528) & 0xFFFFFFFF, ($l6 + 1168) & 0xFFFFFFFF);
if (($addr = $l6 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t123;
if (($addr = $l6 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t124;
if (($addr = $l6 + 532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t125;
if (($addr = $l6 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t126;
do {
if (($addr = $l6 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = ($t127 < 1);
if ($t128) { break 1; }
F64::run(($l6 + 1168) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 824, $l48);
__storeI32($l6 + 820, $l36);
__storeI32($l6 + 816, $l40);
__storeI64($l6 + 832, $l38);
$t129 = F299::run(($l6 + 816) & 0xFFFFFFFF, 1217848);
$l36 = $t129;
do {
$t130 = ($l38 < 1);
if ($t130) { break 1; }
F64::run(($l6 + 816) & 0xFFFFFFFF);
} while (false);
$t131 = $l36 & 1;
if ($t131) { continue 24; }
} while (false);
$l40 = (int)(($l10 < -6917529027641081856));
$l38 = ((($l10 >> 56) & 255)) & 31;
F666::run(($l6 + 608) & 0xFFFFFFFF, $l1, $l41, 1221328);
do {
do {
do {
if (($addr = $l6 + 608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t132 = \ord($__bloodpdfEngineM[$addr]);
$t133 = $t132;
if ($t133) { break 1; }
$l10 = 0;
__storeI64($l6 + 632, 0);
__storeI64($l6 + 624, 0);
__storeI64($l6 + 616, 0);
__storeI64($l6 + 608, 0);
F666::run(($l6 + 576) & 0xFFFFFFFF, $l1, $l41, 1217728);
$l36 = ($l6 + 576) & 0xFFFFFFFF;
if (($addr = $l6 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$t135 = $t134;
if ($t135) { break 2; }
$l50 = 0;
$l54 = 1097352;
$l48 = 0;
break 3;
} while (false);
$l36 = ($l6 + 608) & 0xFFFFFFFF;
if (($addr = $l6 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t136;
if (($addr = $l6 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t137;
if (($addr = $l6 + 620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t138;
if (($addr = $l6 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t139;
break 2;
} while (false);
if (($addr = $l6 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t140;
if (($addr = $l6 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t141;
if (($addr = $l6 + 588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t142;
if (($addr = $l6 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t143;
} while (false);
$l55 = ($l40) ? $l38 : $l33;
__storeI64($l36 + 24, 0);
__storeI64($l36 + 16, 0);
__storeI64($l36 + 8, 0);
__storeI64($l36, 0);
__storeI64($l6 + 808, $l48);
__storeI64($l6 + 800, $l10);
__storeI32($l6 + 796, $l50);
__storeI32($l6 + 792, $l54);
F65::run(($l6 + 504) & 0xFFFFFFFF, ($l6 + 792) & 0xFFFFFFFF);
if (($addr = $l6 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1128, $t144);
if (($addr = $l6 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1120, $t145);
if (($addr = $l6 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1112, $t146);
do {
if (($addr = $l6 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F64::run(($l6 + 792) & 0xFFFFFFFF);
} while (false);
$l54 = ($l40) ? $l35 : $l47;
do {
$l56 = (int)(($l55 !== 4));
$t149 = $l56;
if ($t149) { break 1; }
if (($addr = $l54) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 !== 1819112552);
if ($t151) { break 1; }
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t153 = ($t152 < 1);
if ($t153) { break 1; }
F64::run($l12);
} while (false);
if (($addr = $l6 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t154);
if (($addr = $l6 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t155);
if (($addr = $l6 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t156);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t157;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t159 = ($t158 !== 0);
if ($t159) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t160;
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l35);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t161;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t162;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t163);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l35);
} while (false);
__storeI32((((($l35 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l37);
continue 24;
} while (false);
F667::run(($l6 + 480) & 0xFFFFFFFF, $l1, $l41, ($l6 + 1224) & 0xFFFFFFFF, ($l6 + 1223) & 0xFFFFFFFF);
if (($addr = $l6 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1104, $t164);
if (($addr = $l6 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1096, $t165);
if (($addr = $l6 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1088, $t166);
F666::run(($l6 + 1592) & 0xFFFFFFFF, $l1, $l41, 1217752);
$l57 = 1097352;
$l58 = 1;
$l59 = 0;
do {
if (($addr = $l6 + 1592) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t167 = \ord($__bloodpdfEngineM[$addr]);
$t168 = $t167;
if ($t168) { break 1; }
$l48 = 0;
break 20;
} while (false);
if (($addr = $l6 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t169;
F668::run(($l6 + 1448) & 0xFFFFFFFF, $l21);
do {
$t170 = ($l10 < 1);
if ($t170) { break 1; }
F64::run($l21);
} while (false);
$l10 = 0;
if (($addr = $l6 + 1448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t171;
if (($addr = $l6 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t172;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = !(($l10 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t173) { break 19; }
$l35 = ($l40 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t174 = ($l38 !== $l10);
if ($t174) { break 1; }
$l48 = $l38;
$l10 = $l48;
break 2;
} while (false);
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t175 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t175;
$t176 = ($l36 === 32);
if ($t176) { break 2; }
$t177 = ($l36 === 9);
if ($t177) { break 2; }
$t178 = ($l36 === 10);
if ($t178) { break 2; }
$t179 = ($l36 === 13);
if ($t179) { break 2; }
$l48 = $l10;
} while (false);
$l33 = ((($l38 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l48 : $l38;
$l47 = ($l48 & 0xFFFFFFFF);
$l36 = ($l40 + $l47) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t180 = ($l33 !== $l10);
if ($t180) { break 1; }
$l10 = $l38;
break 5;
} while (false);
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t181 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t181;
$t182 = ($l35 === 32);
if ($t182) { break 4; }
$t183 = ($l35 === 9);
if ($t183) { break 4; }
$t184 = ($l35 === 10);
if ($t184) { break 4; }
$t185 = ($l35 === 13);
if ($t185) { break 4; }
$l36 = ($l36 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
$l35 = ($l35 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
$t186 = !(($l48 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t186) { continue 1; }
do {
do {
$t187 = (((int)(($l38 === 0))) === 0);
if ($t187) { break 1; }
$l35 = 1298688;
break 2;
} while (false);
$l35 = ($l40 + $l47) & 0xFFFFFFFF;
} while (false);
F669::run(($l6 + 1648) & 0xFFFFFFFF, $l35, (\is_int($v64 = $l10 - $l48) ? $v64 : __sub64($l10, $l48)));
do {
do {
if (($addr = $l6 + 1648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t188 = \ord($__bloodpdfEngineM[$addr]);
$t189 = ($t188 === 0);
if ($t189) { break 1; }
$l33 = 0;
$l35 = 0;
$l36 = 1097352;
$l48 = 0;
break 2;
} while (false);
if (($addr = $l6 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t190;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t191;
if (($addr = $l6 + 1660) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t192;
if (($addr = $l6 + 1656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t193;
} while (false);
__storeI64($l6 + 1576, $l33);
__storeI32($l6 + 1572, $l35);
__storeI32($l6 + 1568, $l36);
__storeI64($l6 + 1584, $l48);
F670::run(($l6 + 456) & 0xFFFFFFFF, ($l6 + 1568) & 0xFFFFFFFF);
if (($addr = $l6 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t194;
if (($addr = $l6 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t195;
if (($addr = $l6 + 460) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t196;
if (($addr = $l6 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t197;
do {
$t198 = ($l48 < 1);
if ($t198) { break 1; }
F64::run(($l6 + 1568) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 1628, $l36);
__storeI64($l6 + 1640, $l33);
__storeI64($l6 + 1632, $l49);
__storeI32($l6 + 1624, $l35);
$l50 = 0;
do {
$l36 = (int)(($l33 < -6917529027641081856));
$l48 = __add64((($l36) ? (((($l33 >> 56) & 255)) & 31) : $l49), -3);
$t199 = ((14 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t199) { break 1; }
$l47 = ($l36) ? (($l6 + 1624) & 0xFFFFFFFF) : $l35;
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
$t200 = ($l48 & 0xFFFFFFFF);
if ($t200 === 0) { break 4; } elseif ($t200 === 1) { break 2; } elseif ($t200 === 2) { break 6; } elseif ($t200 === 3) { break 9; } elseif ($t200 === 4) { break 3; } elseif ($t200 === 5) { break 5; } elseif ($t200 === 6) { break 7; } elseif ($t200 === 7) { break 8; } elseif ($t200 === 8) { break 44; } elseif ($t200 === 9) { break 1; } elseif ($t200 === 10) { break 32; } elseif ($t200 === 11) { break 44; } elseif ($t200 === 12) { break 15; } elseif ($t200 === 13) { break 44; } elseif ($t200 === 14) { break 14; } else { break 4; }
} while (false);
do {
if (($addr = $l47) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t201 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t201;
$t202 = ($l35 + 4294967197) & 0xFFFFFFFF;
if ($t202 === 0) { break 21; } elseif ($t202 === 1) { break 37; } else { break 1; }
} while (false);
$t203 = ($l35 !== 112);
if ($t203) { break 43; }
$t204 = F21::run($l47, 1054560, 12);
$t205 = $t204;
if ($t205) { break 43; }
do {
$t206 = ($l33 < 1);
if ($t206) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t208 = (((int)(($t207 === 0))) === 0);
if ($t208) { break 10; }
break 61;
} while (false);
if (($addr = $l47) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t209;
$t210 = ($l35 === 1684632167);
if ($t210) { break 16; }
$t211 = ($l35 === 1701080931);
if ($t211) { break 25; }
$t212 = ($l35 === 1701736302);
if ($t212) { break 8; }
$t213 = ($l35 === 1702129518);
if ($t213) { break 33; }
$t214 = ($l35 === 1752457581);
if ($t214) { break 37; }
$t215 = ($l35 === 1802398060);
if ($t215) { break 38; }
$t216 = ($l35 === 1819043171);
if ($t216) { break 21; }
$t217 = ($l35 === 1836216166);
if ($t217) { break 32; }
$t218 = ($l35 === 1852399981);
if ($t218) { break 28; }
$t219 = ($l35 !== 1953720684);
if ($t219) { break 42; }
do {
$t220 = ($l33 < 1);
if ($t220) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1061225;
$l10 = 1;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t222 = ($t221 === 0);
if ($t222) { break 59; }
F85::run($l40);
break 59;
} while (false);
$t223 = __loadI6432U((($l47 + 3) & 0xFFFFFFFF));
$t224 = __loadI6432U($l47);
$l48 = ($t223 << (32 & 63)) | $t224;
$t225 = ($l48 === 7163382462128481639);
if ($t225) { break 38; }
$t226 = ($l48 === 7308325599707427425);
if ($t226) { break 26; }
$t227 = ($l48 === 7453010313246500200);
if ($t227) { break 9; }
$t228 = ($l48 !== 7957695015477600611);
if ($t228) { break 41; }
do {
$t229 = ($l33 < 1);
if ($t229) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1054481;
$l10 = 7;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t231 = ($t230 === 0);
if ($t231) { break 58; }
F85::run($l40);
break 58;
} while (false);
$t232 = __loadI648U((($l36) ? $l14 : (($l35 + 1) & 0xFFFFFFFF)));
$t233 = __loadI648U($l47);
$t234 = __loadI648U((($l36) ? $l13 : (($l35 + 2) & 0xFFFFFFFF)));
$l48 = (($t232 << (8 & 63)) | $t233) | ($t234 << (16 & 63));
$t235 = ($l48 === 6778217);
if ($t235) { break 9; }
$t236 = ($l48 !== 7827314);
if ($t236) { break 40; }
do {
$t237 = ($l33 < 1);
if ($t237) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1061117;
$l10 = 2;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t239 = ($t238 === 0);
if ($t239) { break 57; }
F85::run($l40);
break 57;
} while (false);
if (($addr = $l47) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t240;
$t241 = ($l48 === 7235440064755757684);
if ($t241) { break 14; }
$t242 = ($l48 === 7310590614127734628);
if ($t242) { break 31; }
$t243 = ($l48 === 7812730931141767783);
if ($t243) { break 19; }
$t244 = ($l48 === 7882834719056030060);
if ($t244) { break 11; }
$t245 = ($l48 !== 8103505641675911026);
if ($t245) { break 38; }
do {
$t246 = ($l33 < 1);
if ($t246) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1050017;
$l10 = 5;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t248 = ($t247 === 0);
if ($t248) { break 56; }
F85::run($l40);
break 56;
} while (false);
$t249 = __loadI6432U((($l36) ? $l14 : (($l35 + 1) & 0xFFFFFFFF)));
$t250 = __loadI6432U($l47);
$l48 = ($t249 << (32 & 63)) | $t250;
$t251 = ($l48 === 7308324465885208948);
if ($t251) { break 11; }
$t252 = ($l48 !== 8103505641910268519);
if ($t252) { break 38; }
do {
$t253 = ($l33 < 1);
if ($t253) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t255 = (((int)(($t254 === 0))) === 0);
if ($t255) { break 36; }
break 53;
} while (false);
if (($addr = $l47) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t256 = \ord($__bloodpdfEngineM[$addr]);
$t257 = ($t256 + 4294967184) & 0xFFFFFFFF;
if ($t257 === 0) { break 21; } elseif ($t257 === 1) { break 37; } elseif ($t257 === 2) { break 15; } else { break 37; }
} while (false);
if (($addr = $l47) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t258 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t258;
$t259 = ($l35 === 110);
if ($t259) { break 23; }
$t260 = ($l35 !== 98);
if ($t260) { break 36; }
$t261 = F21::run($l47, 1057623, 10);
$t262 = $t261;
if ($t262) { break 36; }
do {
$t263 = ($l33 < 1);
if ($t263) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1057657;
$l10 = 10;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t265 = (((int)(($t264 === 0))) === 0);
if ($t265) { break 18; }
break 53;
} while (false);
$t266 = __loadI6432U((($l36) ? $l13 : (($l35 + 2) & 0xFFFFFFFF)));
$t267 = __loadI6432U($l47);
$l48 = ($t266 << (32 & 63)) | $t267;
$t268 = ($l48 === 7521981565495240051);
if ($t268) { break 24; }
$t269 = ($l48 !== 7957694959457887602);
if ($t269) { break 35; }
do {
$t270 = ($l33 < 1);
if ($t270) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 === 0);
if ($t272) { break 48; }
break 47;
} while (false);
do {
$t273 = ($l33 < 1);
if ($t273) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t275 = ($t274 === 0);
if ($t275) { break 52; }
} while (false);
F85::run($l40);
break 51;
} while (false);
do {
$t276 = ($l33 < 1);
if ($t276) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t278 = ($t277 === 0);
if ($t278) { break 1; }
F85::run($l40);
} while (false);
F666::run(($l6 + 1648) & 0xFFFFFFFF, $l1, $l41, 1217776);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l6 + 1648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t279 = \ord($__bloodpdfEngineM[$addr]);
$t280 = ($t279 === 0);
if ($t280) { break 1; }
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1552, $t281);
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1544, $t282);
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1536, $t283);
F65::run(($l6 + 432) & 0xFFFFFFFF, ($l6 + 1536) & 0xFFFFFFFF);
if (($addr = $l6 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t284;
__storeI64($l6 + 1520, $l10);
if (($addr = $l6 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1512, $t285);
if (($addr = $l6 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1504, $t286);
do {
if (($addr = $l6 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t288 = ($t287 < 1);
if ($t288) { break 1; }
F64::run(($l6 + 1536) & 0xFFFFFFFF);
} while (false);
F671::run(($l6 + 416) & 0xFFFFFFFF, ($l6 + 1504) & 0xFFFFFFFF);
if (($addr = $l6 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t289;
if (($addr = $l6 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t290;
do {
$t291 = ($l10 < 1);
if ($t291) { break 1; }
F64::run(($l6 + 1504) & 0xFFFFFFFF);
} while (false);
$t292 = ($l33 !== 1);
if ($t292) { break 1; }
$t293 = (((int)(($l38 === 0))) === 0);
if ($t293) { break 2; }
} while (false);
$t294 = ($l55 !== 2);
if ($t294) { break 2; }
$t295 = __loadI6416U($l54);
$l10 = __rotl64(((\is_int($v64 = $t295 + -12648) ? $v64 : __add64($t295, -12648))), 56);
$t296 = ((5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t296) { break 2; }
do {
$t297 = ($l10 & 0xFFFFFFFF);
if ($t297 === 0) { break 1; } elseif ($t297 === 1) { break 3; } elseif ($t297 === 2) { break 4; } elseif ($t297 === 3) { break 5; } elseif ($t297 === 4) { break 6; } elseif ($t297 === 5) { break 7; } else { break 1; }
} while (false);
$l35 = 1088313;
break 49;
} while (false);
$l35 = 1088313;
$l10 = 2;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
$l36 = 0;
$t298 = ((((((($l38 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? $l38 : 6) & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
if ($t298 === 0) { break 59; } elseif ($t298 === 1) { break 1; } elseif ($t298 === 2) { break 2; } elseif ($t298 === 3) { break 3; } elseif ($t298 === 4) { break 4; } else { break 5; }
} while (false);
$l35 = 1088208;
break 47;
} while (false);
$l35 = 1088083;
break 46;
} while (false);
$l35 = 1088041;
break 45;
} while (false);
$l35 = 1088019;
break 44;
} while (false);
$l35 = 1087953;
break 43;
} while (false);
do {
$t299 = ($l33 < 1);
if ($t299) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t301 = (((int)(($t300 === 0))) === 0);
if ($t301) { break 40; }
break 41;
} while (false);
$t302 = F21::run($l47, 1051193, 17);
$t303 = $t302;
if ($t303) { break 30; }
do {
$t304 = ($l33 < 1);
if ($t304) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t306 = ($t305 === 0);
if ($t306) { break 40; }
break 39;
} while (false);
$t307 = F21::run($l47, 1055427, 15);
$t308 = $t307;
if ($t308) { break 29; }
do {
$t309 = ($l33 < 1);
if ($t309) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t311 = ($t310 === 0);
if ($t311) { break 39; }
break 38;
} while (false);
do {
$t312 = ($l33 < 1);
if ($t312) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1061368;
$l10 = 2;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t314 = ($t313 === 0);
if ($t314) { break 45; }
F85::run($l40);
break 45;
} while (false);
do {
$t315 = ($l33 < 1);
if ($t315) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t317 = (((int)(($t316 === 0))) === 0);
if ($t317) { break 3; }
break 35;
} while (false);
do {
$t318 = ($l33 < 1);
if ($t318) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t320 = ($t319 === 0);
if ($t320) { break 34; }
break 2;
} while (false);
do {
$t321 = ($l33 < 1);
if ($t321) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t323 = ($t322 === 0);
if ($t323) { break 33; }
} while (false);
F85::run($l40);
break 32;
} while (false);
$t324 = F21::run($l47, 1053796, 12);
$t325 = $t324;
if ($t325) { break 23; }
do {
$t326 = ($l33 < 1);
if ($t326) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1061371;
$l10 = 2;
$l57 = 1054669;
$l48 = 6;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t328 = ($t327 === 0);
if ($t328) { break 30; }
F85::run($l40);
break 30;
} while (false);
$t329 = __loadI64((($l36) ? $l14 : (($l35 + 1) & 0xFFFFFFFF)));
$t330 = ($t329 !== 8243105062447511407);
if ($t330) { break 22; }
do {
$t331 = ($l33 < 1);
if ($t331) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1061371;
$l10 = 2;
$l57 = 1050409;
$l48 = 3;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t333 = ($t332 === 0);
if ($t333) { break 29; }
F85::run($l40);
break 29;
} while (false);
do {
$t334 = ($l33 < 1);
if ($t334) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t336 = (((int)(($t335 === 0))) === 0);
if ($t336) { break 2; }
break 27;
} while (false);
do {
$t337 = ($l33 < 1);
if ($t337) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t339 = ($t338 === 0);
if ($t339) { break 26; }
} while (false);
F85::run($l40);
break 25;
} while (false);
F85::run($l40);
break 35;
} while (false);
do {
$t340 = ($l33 < 1);
if ($t340) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1058980;
$l10 = 4;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t342 = ($t341 === 0);
if ($t342) { break 34; }
F85::run($l40);
break 34;
} while (false);
$t343 = __loadI64((($l36) ? $l14 : (($l35 + 1) & 0xFFFFFFFF)));
$t344 = ($t343 !== 7525622121324704353);
if ($t344) { break 16; }
do {
$t345 = ($l33 < 1);
if ($t345) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1061160;
$l10 = 1;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t347 = ($t346 === 0);
if ($t347) { break 33; }
F85::run($l40);
break 33;
} while (false);
do {
$t348 = ($l33 < 1);
if ($t348) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1050818;
$l10 = 3;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t350 = ($t349 === 0);
if ($t350) { break 32; }
F85::run($l40);
break 32;
} while (false);
do {
$t351 = ($l33 < 1);
if ($t351) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t353 = (((int)(($t352 === 0))) === 0);
if ($t353) { break 26; }
break 27;
} while (false);
$t354 = F21::run($l47, 1054626, 10);
$t355 = $t354;
if ($t355) { break 13; }
do {
$t356 = ($l33 < 1);
if ($t356) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t358 = (((int)(($t357 === 0))) === 0);
if ($t358) { break 25; }
break 26;
} while (false);
$t359 = F21::run($l47, 1049942, 13);
$t360 = $t359;
if ($t360) { break 12; }
do {
$t361 = ($l33 < 1);
if ($t361) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t363 = (((int)(($t362 === 0))) === 0);
if ($t363) { break 24; }
break 25;
} while (false);
do {
$t364 = ($l33 < 1);
if ($t364) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t366 = (((int)(($t365 === 0))) === 0);
if ($t366) { break 23; }
break 24;
} while (false);
do {
$t367 = ($l33 < 1);
if ($t367) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t369 = (((int)(($t368 === 0))) === 0);
if ($t369) { break 22; }
break 23;
} while (false);
do {
$t370 = ($l33 < 1);
if ($t370) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t372 = (((int)(($t371 === 0))) === 0);
if ($t372) { break 3; }
break 14;
} while (false);
do {
$t373 = ($l33 < 1);
if ($t373) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t375 = ($t374 === 0);
if ($t375) { break 13; }
break 2;
} while (false);
$t376 = F21::run($l47, 1057678, 12);
$t377 = $t376;
if ($t377) { break 7; }
do {
$t378 = ($l33 < 1);
if ($t378) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t380 = ($t379 === 0);
if ($t380) { break 12; }
} while (false);
F85::run($l40);
break 11;
} while (false);
do {
$t381 = ($l33 < 1);
if ($t381) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1060130;
$l10 = 7;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t383 = ($t382 === 0);
if ($t383) { break 22; }
F85::run($l40);
break 22;
} while (false);
do {
$t384 = ($l33 < 1);
if ($t384) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$l35 = 1055923;
$l10 = 4;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t386 = ($t385 === 0);
if ($t386) { break 21; }
F85::run($l40);
break 21;
} while (false);
do {
$t387 = ($l33 < 1);
if ($t387) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t389 = ($t388 === 0);
if ($t389) { break 18; }
} while (false);
F85::run($l40);
break 17;
} while (false);
if (($addr = $l47) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = (int)(($t390 === 8389754676633104228));
} while (false);
do {
$t391 = ($l33 < 1);
if ($t391) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
$t392 = ($l50 === 0);
if ($t392) { continue 1; }
break;
}
$l35 = 1051221;
$l10 = 8;
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t394 = ($t393 === 0);
if ($t394) { break 16; }
F85::run($l40);
break 16;
} while (false);
F48::run(711165467, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(711165467, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(711165467, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 1057691;
break 9;
} while (false);
$l35 = 1061520;
break 5;
} while (false);
$l58 = 0;
break 10;
} while (false);
$l35 = 1058766;
$l10 = 5;
break 8;
} while (false);
F85::run($l40);
} while (false);
$l35 = 1057861;
$l10 = 6;
break 6;
} while (false);
$l10 = 2;
break 5;
} while (false);
F85::run($l40);
} while (false);
$l35 = 1052084;
} while (false);
$l10 = 4;
break 2;
} while (false);
$l35 = 1050492;
$l10 = 3;
} while (false);
$l57 = 1097352;
$l48 = 0;
$l47 = 0;
} while (false);
$l36 = 0;
break 5;
} while (false);
$l57 = 1097352;
$l48 = 0;
$l47 = 1;
$l58 = 1;
break 3;
} while (false);
$l48 = 0;
if (($addr = $l6 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t396 = ($t395 === 0);
if ($t396) { break 1; }
F85::run($l40);
} while (false);
$l47 = 0;
} while (false);
$l36 = 1;
$l10 = 0;
$l35 = 1097352;
} while (false);
do {
do {
do {
if (($addr = $l6 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t397;
if (($addr = $l6 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = (($l38 < -6917529027641081856)) ? (((($l38 >> 56) & 255)) & 31) : $t398;
$t399 = ($l33 !== 0);
if ($t399) { break 1; }
$t400 = ($l55 !== 1);
if ($t400) { break 2; }
do {
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t401 = \ord($__bloodpdfEngineM[$addr]);
$t402 = ($t401 === 97);
if ($t402) { break 1; }
$l40 = 0;
$l59 = $l47;
break 4;
} while (false);
$t403 = F672::run($l1, $l41, 1232176);
$l59 = $l47 & ($t403 ^ 1);
} while (false);
$l40 = (int)(($l55 === 5));
break 2;
} while (false);
$l59 = $l47;
$l40 = (int)(($l55 === 5));
$t404 = (($l47 & $l40) !== 1);
if ($t404) { break 1; }
do {
$t405 = F21::run($l54, 1058726, 5);
$t406 = ($t405 === 0);
if ($t406) { break 1; }
$l40 = 1;
$l59 = 1;
break 2;
} while (false);
$l59 = 1;
__storeI328((($l9 + $l41) & 0xFFFFFFFF), 1);
$l40 = 1;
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
$t407 = __loadI328U((($l9 + $l34) & 0xFFFFFFFF));
$l34 = $t407;
$t408 = ($l34 !== 1);
if ($t408) { break 1; }
$t409 = ($l36 === 0);
if ($t409) { break 2; }
$l49 = (\is_int($v64 = $l55 + -2) ? $v64 : __add64($l55, -2));
$t410 = ((3 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t410) { break 1; }
do {
do {
do {
$t411 = ($l49 & 0xFFFFFFFF);
if ($t411 === 0) { break 2; } elseif ($t411 === 1) { break 4; } elseif ($t411 === 2) { break 4; } elseif ($t411 === 3) { break 1; } else { break 2; }
} while (false);
$t412 = __loadI6432U((($l54 + 1) & 0xFFFFFFFF));
$t413 = __loadI6432U($l54);
$l49 = ($t412 << (32 & 63)) | $t413;
$t414 = ($l49 === 7233173975518767220);
if ($t414) { break 2; }
$t415 = ($l49 === 8390047116561442420);
if ($t415) { break 2; }
$t416 = ($l49 === 8747238844642845300);
if ($t416) { break 2; }
break 3;
} while (false);
$t417 = __loadI6416U($l54);
$t418 = ($t417 !== 29300);
if ($t418) { break 2; }
} while (false);
__storeI328((($l9 + $l41) & 0xFFFFFFFF), 1);
} while (false);
$t419 = $l53 | $l59;
if ($t419) { break 2; }
$t420 = ($l36 === 0);
if ($t420) { break 4; }
$t421 = (($l45 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t421) { break 3; }
break 5;
} while (false);
$t422 = (($l53 | $l59) !== 1);
if ($t422) { break 3; }
} while (false);
$t423 = ($l55 !== 3);
if ($t423) { break 4; }
do {
$t424 = F21::run($l54, 1056982, 3);
$t425 = ($t424 === 0);
if ($t425) { break 1; }
$t426 = F21::run($l54, 1056717, 3);
$t427 = $t426;
if ($t427) { break 5; }
} while (false);
do {
$t428 = ($l38 < 1);
if ($t428) { break 1; }
F64::run(($l6 + 1088) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t430 = ($t429 < 1);
if ($t430) { continue 10; }
F64::run(($l6 + 1112) & 0xFFFFFFFF);
continue 10;
} while (false);
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t432 = __loadI328U((((($t431 + (__mul32((($l45 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3115) & 0xFFFFFFFF));
$t433 = ($t432 === 0);
if ($t433) { break 2; }
$l35 = 1057691;
break 4;
} while (false);
$t434 = ($l10 !== 0);
if ($t434) { break 6; }
break 2;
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
$t435 = $l34;
if ($t435) { break 1; }
$l10 = (\is_int($v64 = $l55 + -1) ? $v64 : __add64($l55, -1));
$t436 = ((9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t436) { break 13; }
do {
do {
do {
$t437 = ($l10 & 0xFFFFFFFF);
if ($t437 === 0) { break 14; } elseif ($t437 === 1) { break 1; } elseif ($t437 === 2) { break 11; } elseif ($t437 === 3) { break 8; } elseif ($t437 === 4) { break 3; } elseif ($t437 === 5) { break 5; } elseif ($t437 === 6) { break 2; } elseif ($t437 === 7) { break 16; } elseif ($t437 === 8) { break 16; } elseif ($t437 === 9) { break 9; } else { break 14; }
} while (false);
$t438 = __loadI328U((($l54 + 1) & 0xFFFFFFFF));
$l35 = ($t438 << (8 & 31)) & 0xFFFFFFFF;
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t439 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t439;
break 14;
} while (false);
$t440 = __loadI6432U((($l54 + 3) & 0xFFFFFFFF));
$l10 = $t440 << (32 & 63);
$t441 = __loadI6432U($l54);
$l45 = $t441;
break 5;
} while (false);
$t442 = __loadI6432U((($l54 + 1) & 0xFFFFFFFF));
$l45 = $t442 << (32 & 63);
$t443 = __loadI6432U($l54);
$l49 = $t443;
break 3;
} while (false);
$l10 = (\is_int($v64 = $l55 + -1) ? $v64 : __add64($l55, -1));
$t444 = ((9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t444) { break 12; }
do {
do {
do {
$t445 = ($l10 & 0xFFFFFFFF);
if ($t445 === 0) { break 13; } elseif ($t445 === 1) { break 2; } elseif ($t445 === 2) { break 10; } elseif ($t445 === 3) { break 7; } elseif ($t445 === 4) { break 1; } elseif ($t445 === 5) { break 4; } elseif ($t445 === 6) { break 3; } elseif ($t445 === 7) { break 15; } elseif ($t445 === 8) { break 15; } elseif ($t445 === 9) { break 8; } else { break 13; }
} while (false);
$t446 = __loadI6432U((($l54 + 1) & 0xFFFFFFFF));
$l45 = $t446 << (32 & 63);
$t447 = __loadI6432U($l54);
$l49 = $t447;
$l10 = $l45 | $l49;
$t448 = ($l10 === 7233173975518767220);
if ($t448) { break 14; }
$t449 = ($l10 === 8390047116561442420);
if ($t449) { break 14; }
$t450 = ($l10 !== 8747238844642845300);
if ($t450) { break 4; }
break 14;
} while (false);
$t451 = __loadI328U((($l54 + 1) & 0xFFFFFFFF));
$l35 = ($t451 << (8 & 31)) & 0xFFFFFFFF;
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t452 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t452;
$l34 = ($l35 | $l36) & 65535;
$t453 = ($l34 === 25716);
if ($t453) { break 13; }
$t454 = ($l34 === 26740);
if ($t454) { break 13; }
$t455 = ($l34 !== 29300);
if ($t455) { break 12; }
break 13;
} while (false);
$t456 = __loadI6432U((($l54 + 3) & 0xFFFFFFFF));
$l10 = $t456 << (32 & 63);
$t457 = __loadI6432U($l54);
$l45 = $t457;
$t458 = (($l10 | $l45) !== 7957695015477600611);
if ($t458) { break 3; }
break 12;
} while (false);
$t459 = __loadI6432U((($l54 + 2) & 0xFFFFFFFF));
$t460 = __loadI6432U($l54);
$l10 = ($t459 << (32 & 63)) | $t460;
$t461 = ($l10 === 7310034232387529062);
if ($t461) { break 14; }
$t462 = ($l10 === 8243105062430270824);
if ($t462) { break 14; }
$t463 = ($l10 !== 8243122715015212902);
if ($t463) { break 11; }
break 14;
} while (false);
$l10 = 5;
do {
do {
$l45 = $l45 | $l49;
$t464 = ($l45 === 7233173975518767220);
if ($t464) { break 1; }
$t465 = ($l45 === 7306080439828575073);
if ($t465) { break 8; }
do {
$t466 = ($l45 !== 7308324465885208948);
if ($t466) { break 1; }
$l35 = 1058766;
break 17;
} while (false);
$t467 = ($l45 === 8390047116561442420);
if ($t467) { break 2; }
$t468 = ($l45 !== 8747238844642845300);
if ($t468) { break 12; }
$l35 = 1050017;
break 16;
} while (false);
$l35 = 1059877;
break 15;
} while (false);
$l35 = 1050898;
break 14;
} while (false);
do {
$l10 = $l10 | $l45;
$t469 = ($l10 === 7308325599707427425);
if ($t469) { break 1; }
$t470 = ($l10 === 7957695015476749683);
if ($t470) { break 6; }
$t471 = ($l10 === 7957695015477600611);
if ($t471) { break 4; }
break 10;
} while (false);
$l35 = 1050818;
$l10 = 3;
break 13;
} while (false);
do {
if (($addr = $l54) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t472;
$t473 = ($l35 !== 1701080931);
if ($t473) { break 1; }
$l35 = 1058980;
break 10;
} while (false);
do {
$t474 = ($l35 === 1752457581);
if ($t474) { break 1; }
$t475 = ($l35 !== 1852399981);
if ($t475) { break 9; }
break 5;
} while (false);
$l35 = 1060130;
$l10 = 7;
break 12;
} while (false);
do {
do {
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t476 = \ord($__bloodpdfEngineM[$addr]);
$t477 = ($t476 + 4294967198) & 0xFFFFFFFF;
if ($t477 === 0) { break 1; } elseif ($t477 === 1) { break 9; } elseif ($t477 === 2) { break 9; } elseif ($t477 === 3) { break 9; } elseif ($t477 === 4) { break 2; } else { break 9; }
} while (false);
$t478 = F21::run($l54, 1057623, 10);
$t479 = $t478;
if ($t479) { break 8; }
$l35 = 1057657;
$l10 = 10;
break 12;
} while (false);
$t480 = F21::run($l54, 1054456, 10);
$t481 = $t480;
if ($t481) { break 7; }
} while (false);
$l35 = 1054481;
$l10 = 7;
break 10;
} while (false);
do {
$t482 = __loadI6416U($l54);
$t483 = __loadI648U((($l54 + 2) & 0xFFFFFFFF));
$l10 = $t482 | ($t483 << (16 & 63));
$t484 = ($l10 !== 6648432);
if ($t484) { break 1; }
$l35 = 1061160;
$l10 = 1;
break 10;
} while (false);
$t485 = ($l10 === 6778217);
if ($t485) { break 2; }
$t486 = ($l10 === 6780531);
if ($t486) { break 2; }
$t487 = ($l10 === 7758190);
if ($t487) { break 1; }
$t488 = ($l10 === 7760228);
if ($t488) { break 8; }
break 5;
} while (false);
$l35 = 1052084;
break 5;
} while (false);
$l35 = 1057861;
$l10 = 6;
break 7;
} while (false);
$l35 = 1061160;
$l10 = 1;
do {
do {
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t489 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t489;
$t490 = ($l36 + 4294967184) & 0xFFFFFFFF;
if ($t490 === 0) { break 8; } elseif ($t490 === 1) { break 1; } else { break 2; }
} while (false);
$l35 = 1057662;
$l10 = 5;
break 7;
} while (false);
$t491 = ($l36 !== 97);
if ($t491) { break 2; }
$t492 = F672::run($l1, $l41, 1232176);
$l35 = $t492 & 1;
$t493 = ($l35 === 0);
if ($t493) { break 2; }
$l35 = ($l35) ? 1055923 : 1097352;
break 3;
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
$l36 = ($l35 | $l36) & 65535;
$t494 = ($l36 === 12648);
if ($t494) { break 1; }
$t495 = ($l36 === 12904);
if ($t495) { break 2; }
$t496 = ($l36 === 13160);
if ($t496) { break 3; }
$t497 = ($l36 === 13416);
if ($t497) { break 4; }
$t498 = ($l36 === 13672);
if ($t498) { break 5; }
$t499 = ($l36 === 13928);
if ($t499) { break 6; }
$t500 = ($l36 === 25716);
if ($t500) { break 9; }
$t501 = ($l36 === 26740);
if ($t501) { break 8; }
$t502 = ($l36 === 26988);
if ($t502) { break 7; }
$l35 = 1061225;
$l10 = 1;
$t503 = ($l36 === 27759);
if ($t503) { break 14; }
$t504 = ($l36 === 27765);
if ($t504) { break 14; }
$t505 = ($l36 !== 29300);
if ($t505) { break 10; }
$l35 = 1061117;
$l10 = 2;
break 14;
} while (false);
$l35 = 1088313;
$l10 = 2;
break 13;
} while (false);
$l35 = 1088208;
$l10 = 2;
break 12;
} while (false);
$l35 = 1088083;
$l10 = 2;
break 11;
} while (false);
$l35 = 1088041;
$l10 = 2;
break 10;
} while (false);
$l35 = 1088019;
$l10 = 2;
break 9;
} while (false);
$l35 = 1087953;
$l10 = 2;
break 8;
} while (false);
$l35 = 1061368;
$l10 = 2;
break 7;
} while (false);
$l35 = 1061371;
$l10 = 2;
break 6;
} while (false);
$l35 = 1061520;
$l10 = 2;
break 5;
} while (false);
do {
if (($addr = $l6 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t506;
if (($addr = $l6 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t508 = ((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t507) | $l33) !== 0);
if ($t508) { break 1; }
do {
$t509 = ($l38 < 1);
if ($t509) { break 1; }
F64::run(($l6 + 1088) & 0xFFFFFFFF);
} while (false);
do {
$t510 = ($l10 < 1);
if ($t510) { break 1; }
F64::run(($l6 + 1112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t511;
$t512 = !(($l32 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t512) { break 3; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t513;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t515 = ($t514 !== 0);
if ($t515) { break 1; }
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l35);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t516;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t517;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t518);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l35);
} while (false);
__storeI32((((($l35 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l37);
continue 7;
} while (false);
do {
$t519 = $l56;
if ($t519) { break 1; }
if (($addr = $l54) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t521 = ($t520 === 2036625250);
if ($t521) { break 4; }
} while (false);
$l35 = 1054936;
} while (false);
$l10 = 4;
break 3;
} while (false);
F48::run(711165467, 530);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 1050492;
$l10 = 3;
} while (false);
$l36 = 1;
do {
$t522 = $l51 & 1;
if ($t522) { break 1; }
do {
$t523 = ($l40 === 0);
if ($t523) { break 1; }
$t524 = F21::run($l54, 1059871, 5);
$t525 = ($t524 === 0);
if ($t525) { break 2; }
$t526 = F21::run($l54, 1050892, 5);
$t527 = ($t526 === 0);
if ($t527) { break 2; }
} while (false);
$l36 = 0;
} while (false);
__storeI32($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
__storeI32($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
__storeI64($l23, 0);
__storeI64($l23 + 8, 0);
__storeI32($l23 + 16, 0);
__storeI32($l6 + 1024, 1097352);
__storeI32($l6 + 1000, 1097352);
__storeI64($l6 + 992, 0);
__storeI64($l6 + 984, $l10);
__storeI32($l6 + 980, 0);
__storeI32($l6 + 976, $l35);
__storeI328($l6 + 1084, $l36);
__storeI64($l6 + 1076, 4294967297);
__storeI32($l6 + 1072, $l37);
__storeI32($l6 + 1048, 1097352);
if (($addr = $l6 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t528);
if (($addr = $l6 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t529);
if (($addr = $l6 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t530);
do {
$t531 = $l58;
if ($t531) { break 1; }
__storeI64($l6 + 1064, 0);
__storeI64($l6 + 1056, $l48);
__storeI32($l6 + 1052, 0);
__storeI32($l6 + 1048, $l57);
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
$l10 = (\is_int($v64 = $l10 + -2) ? $v64 : __add64($l10, -2));
$t532 = ((5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t532) { break 1; }
do {
do {
do {
$t533 = ($l10 & 0xFFFFFFFF);
if ($t533 === 0) { break 1; } elseif ($t533 === 1) { break 4; } elseif ($t533 === 2) { break 4; } elseif ($t533 === 3) { break 4; } elseif ($t533 === 4) { break 3; } elseif ($t533 === 5) { break 2; } else { break 1; }
} while (false);
do {
if (($addr = $l35) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t535 = ($t534 === 18516);
if ($t535) { break 1; }
if (($addr = $l35) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t537 = ($t536 !== 17492);
if ($t537) { break 4; }
} while (false);
F666::run(($l6 + 1648) & 0xFFFFFFFF, $l1, $l41, 1248552);
do {
if (($addr = $l6 + 1648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t538 = \ord($__bloodpdfEngineM[$addr]);
$t539 = ($t538 === 0);
if ($t539) { break 1; }
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1640, $t540);
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1632, $t541);
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1624, $t542);
F65::run(($l6 + 296) & 0xFFFFFFFF, ($l6 + 1624) & 0xFFFFFFFF);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t543;
__storeI64($l6 + 1416, $l45);
if (($addr = $l6 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1408, $t544);
if (($addr = $l6 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1400, $t545);
do {
if (($addr = $l6 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t547 = ($t546 < 1);
if ($t547) { break 1; }
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
F671::run(($l6 + 280) & 0xFFFFFFFF, ($l6 + 1400) & 0xFFFFFFFF);
if (($addr = $l6 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t548;
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t549;
$t550 = ($l45 < 1);
if ($t550) { break 11; }
$l35 = ($l6 + 1400) & 0xFFFFFFFF;
break 10;
} while (false);
F666::run(($l6 + 1592) & 0xFFFFFFFF, $l1, $l41, 1217656);
if (($addr = $l6 + 1592) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t551 = \ord($__bloodpdfEngineM[$addr]);
$t552 = ($t551 === 0);
if ($t552) { break 11; }
if (($addr = $l21 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1640, $t553);
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1632, $t554);
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1624, $t555);
F65::run(($l6 + 256) & 0xFFFFFFFF, ($l6 + 1624) & 0xFFFFFFFF);
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t556;
__storeI64($l6 + 1416, $l45);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1408, $t557);
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1400, $t558);
if (($addr = $l6 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t560 = ($t559 >= 1);
if ($t560) { break 7; }
break 8;
} while (false);
$t561 = F21::run($l35, 1060130, 7);
$t562 = $t561;
if ($t562) { break 2; }
$t563 = ($l33 === 0);
if ($t563) { break 3; }
if (($addr = $l6 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t564);
if (($addr = $l6 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t565);
if (($addr = $l6 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t566);
break 12;
} while (false);
$t567 = F21::run($l35, 1057861, 6);
$t568 = ($t567 === 0);
if ($t568) { break 10; }
} while (false);
$t569 = ($l33 === 0);
if ($t569) { break 2; }
if (($addr = $l6 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t570);
if (($addr = $l6 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t571);
if (($addr = $l6 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t572);
break 10;
} while (false);
do {
$t573 = ($l38 < 1);
if ($t573) { break 1; }
F64::run(($l6 + 1088) & 0xFFFFFFFF);
} while (false);
F666::run(($l6 + 864) & 0xFFFFFFFF, $l1, $l41, 1217440);
if (($addr = $l6 + 864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t574 = \ord($__bloodpdfEngineM[$addr]);
$t575 = ($t574 === 0);
if ($t575) { break 2; }
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 912, $t576);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 904, $t577);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 896, $t578);
F65::run(($l6 + 392) & 0xFFFFFFFF, ($l6 + 896) & 0xFFFFFFFF);
if (($addr = $l6 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t579;
__storeI64($l6 + 712, $l10);
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t580;
__storeI64($l6 + 704, $l38);
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 696, $t581);
$l38 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l38;
do {
$t582 = ($l10 < 1);
if ($t582) { break 1; }
F64::run(($l6 + 696) & 0xFFFFFFFF);
} while (false);
do {
$t583 = ($l38 === 0);
if ($t583) { break 1; }
F65::run(($l6 + 368) & 0xFFFFFFFF, ($l6 + 896) & 0xFFFFFFFF);
if (($addr = $l6 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t584;
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t585;
if (($addr = $l6 + 372) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t586;
if (($addr = $l6 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t587;
do {
if (($addr = $l6 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t589 = ($t588 < 1);
if ($t589) { break 1; }
F64::run(($l6 + 896) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l6 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t591 = ($t590 < 1);
if ($t591) { break 1; }
F64::run($l28);
} while (false);
__storeI64($l6 + 1016, $l10);
__storeI64($l6 + 1008, $l38);
__storeI32($l6 + 1004, $l35);
__storeI32($l6 + 1000, $l36);
break 10;
} while (false);
if (($addr = $l6 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t593 = ($t592 < 1);
if ($t593) { break 2; }
F64::run(($l6 + 896) & 0xFFFFFFFF);
break 2;
} while (false);
$t594 = ($l38 < 1);
if ($t594) { break 8; }
F64::run(($l6 + 1088) & 0xFFFFFFFF);
break 8;
} while (false);
F673::run(($l6 + 344) & 0xFFFFFFFF, $l1, $l41);
__storeI32($l6 + 676, 0);
if (($addr = $l6 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 688, $t595);
if (($addr = $l6 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 680, $t596);
if (($addr = $l6 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 672, $t597);
F65::run(($l6 + 320) & 0xFFFFFFFF, ($l6 + 672) & 0xFFFFFFFF);
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t598;
__storeI64($l6 + 856, $l10);
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t599;
__storeI64($l6 + 848, $l38);
if (($addr = $l6 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 840, $t600);
do {
if (($addr = $l6 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t602 = ($t601 < 1);
if ($t602) { break 1; }
F64::run(($l6 + 672) & 0xFFFFFFFF);
} while (false);
do {
$t603 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l38) === 0);
if ($t603) { break 1; }
do {
if (($addr = $l6 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t605 = ($t604 < 1);
if ($t605) { break 1; }
F64::run($l28);
} while (false);
if (($addr = $l6 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t606);
if (($addr = $l6 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t607);
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t608);
break 8;
} while (false);
$t609 = ($l10 < 1);
if ($t609) { break 7; }
F64::run(($l6 + 840) & 0xFFFFFFFF);
break 7;
} while (false);
F64::run(($l6 + 1624) & 0xFFFFFFFF);
} while (false);
F671::run(($l6 + 240) & 0xFFFFFFFF, ($l6 + 1400) & 0xFFFFFFFF);
if (($addr = $l6 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t610;
if (($addr = $l6 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t611;
$t612 = ($l45 < 1);
if ($t612) { break 2; }
$l35 = ($l6 + 1400) & 0xFFFFFFFF;
} while (false);
F64::run($l35);
} while (false);
$l10 = (((1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : 1;
__storeI32($l6 + 1080, (($l48 === 0)) ? 1 : (((((($l10 ^ \PHP_INT_MIN) < (1000 ^ \PHP_INT_MIN))) ? $l10 : 1000) & 0xFFFFFFFF)));
} while (false);
F666::run(($l6 + 1536) & 0xFFFFFFFF, $l1, $l41, 1248144);
do {
do {
do {
do {
if (($addr = $l6 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t613 = \ord($__bloodpdfEngineM[$addr]);
$t614 = ($t613 === 0);
if ($t614) { break 1; }
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1584, $t615);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1576, $t616);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1568, $t617);
F65::run(($l6 + 216) & 0xFFFFFFFF, ($l6 + 1568) & 0xFFFFFFFF);
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t618;
__storeI64($l6 + 1392, $l45);
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1384, $t619);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1376, $t620);
do {
if (($addr = $l6 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t622 = ($t621 < 1);
if ($t622) { break 1; }
F64::run(($l6 + 1568) & 0xFFFFFFFF);
} while (false);
F671::run(($l6 + 200) & 0xFFFFFFFF, ($l6 + 1376) & 0xFFFFFFFF);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t623;
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t624;
$t625 = ($l45 < 1);
if ($t625) { break 3; }
$l35 = ($l6 + 1376) & 0xFFFFFFFF;
break 2;
} while (false);
F666::run(($l6 + 1504) & 0xFFFFFFFF, $l1, $l41, 1217488);
if (($addr = $l6 + 1504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t626 = \ord($__bloodpdfEngineM[$addr]);
$t627 = ($t626 === 0);
if ($t627) { break 3; }
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1584, $t628);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1576, $t629);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1568, $t630);
F65::run(($l6 + 176) & 0xFFFFFFFF, ($l6 + 1568) & 0xFFFFFFFF);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t631;
__storeI64($l6 + 1392, $l45);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1384, $t632);
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1376, $t633);
do {
if (($addr = $l6 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t635 = ($t634 < 1);
if ($t635) { break 1; }
F64::run(($l6 + 1568) & 0xFFFFFFFF);
} while (false);
F671::run(($l6 + 160) & 0xFFFFFFFF, ($l6 + 1376) & 0xFFFFFFFF);
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t636;
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t637;
$t638 = ($l45 < 1);
if ($t638) { break 2; }
$l35 = ($l6 + 1376) & 0xFFFFFFFF;
} while (false);
F64::run($l35);
} while (false);
__storeI32($l6 + 1076, (($l48 === 0)) ? 1 : (((((($l10 ^ \PHP_INT_MIN) < (65534 ^ \PHP_INT_MIN))) ? $l10 : 65534) & 0xFFFFFFFF)));
} while (false);
do {
if (($addr = $l6 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t639;
if (($addr = $l6 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = (int)(($l10 < -6917529027641081856));
$t641 = ((($l35) ? (((($l10 >> 56) & 255)) & 31) : $t640) !== 2);
if ($t641) { break 1; }
if (($addr = $l6 + 976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t643 = __loadI3216U((($l35) ? (($l6 + 976) & 0xFFFFFFFF) : $t642));
$t644 = ($t643 !== 18516);
if ($t644) { break 1; }
F666::run(($l6 + 1448) & 0xFFFFFFFF, $l1, $l41, 1217416);
if (($addr = $l6 + 1448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t645 = \ord($__bloodpdfEngineM[$addr]);
$t646 = ($t645 === 0);
if ($t646) { break 1; }
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1496, $t647);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1488, $t648);
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1480, $t649);
F65::run(($l6 + 136) & 0xFFFFFFFF, ($l6 + 1480) & 0xFFFFFFFF);
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t650;
__storeI64($l6 + 1368, $l45);
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1360, $t651);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 1352, $t652);
do {
if (($addr = $l6 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t654 = ($t653 < 1);
if ($t654) { break 1; }
F64::run(($l6 + 1480) & 0xFFFFFFFF);
} while (false);
F670::run(($l6 + 112) & 0xFFFFFFFF, ($l6 + 1352) & 0xFFFFFFFF);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t655;
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t656;
if (($addr = $l6 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t657;
if (($addr = $l6 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t658;
do {
$t659 = ($l45 < 1);
if ($t659) { break 1; }
F64::run(($l6 + 1352) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 1428, $l36);
__storeI64($l6 + 1440, $l10);
__storeI64($l6 + 1432, $l48);
__storeI32($l6 + 1424, $l35);
$l36 = 0;
do {
do {
$l37 = (int)(($l10 < -6917529027641081856));
$l48 = __add64((($l37) ? (((($l10 >> 56) & 255)) & 31) : $l48), -3);
$t660 = ((5 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t660) { break 1; }
$l35 = ($l37) ? (($l6 + 1424) & 0xFFFFFFFF) : $l35;
do {
do {
do {
do {
do {
$t661 = ($l48 & 0xFFFFFFFF);
if ($t661 === 0) { break 1; } elseif ($t661 === 1) { break 5; } elseif ($t661 === 2) { break 6; } elseif ($t661 === 3) { break 6; } elseif ($t661 === 4) { break 6; } elseif ($t661 === 5) { break 2; } else { break 1; }
} while (false);
$t662 = __loadI648U((($l35 + 1) & 0xFFFFFFFF));
$t663 = __loadI648U($l35);
$t664 = __loadI648U((($l35 + 2) & 0xFFFFFFFF));
$l48 = (($t662 << (8 & 63)) | $t663) | ($t664 << (16 & 63));
$t665 = ($l48 === 7106403);
if ($t665) { break 2; }
$t666 = ($l48 !== 7827314);
if ($t666) { break 5; }
$l48 = 3;
$l35 = 1050409;
$t667 = ($l10 < 1);
if ($t667) { break 6; }
F64::run(($l6 + 1424) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l35) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t668;
$t669 = ($l48 === 8103505641675190115);
if ($t669) { break 2; }
$t670 = ($l48 !== 8103505641675911026);
if ($t670) { break 4; }
$l48 = 3;
$l35 = 1050409;
$t671 = ($l10 < 1);
if ($t671) { break 5; }
F64::run(($l6 + 1424) & 0xFFFFFFFF);
break 5;
} while (false);
$l48 = 6;
$l35 = 1054669;
$t672 = ($l10 < 1);
if ($t672) { break 4; }
F64::run(($l6 + 1424) & 0xFFFFFFFF);
break 4;
} while (false);
$l48 = 6;
$l35 = 1054669;
$t673 = ($l10 < 1);
if ($t673) { break 3; }
F64::run(($l6 + 1424) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l35) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = (int)(($t674 === 1752461154));
} while (false);
do {
$t675 = ($l10 < 1);
if ($t675) { break 1; }
F64::run(($l6 + 1424) & 0xFFFFFFFF);
} while (false);
$l48 = ($l36) ? 4 : 0;
$l35 = ($l36) ? 1056115 : 1097352;
} while (false);
do {
if (($addr = $l6 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t677 = ($t676 < 1);
if ($t677) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l6 + 1064, 0);
__storeI64($l6 + 1056, $l48);
__storeI32($l6 + 1052, 0);
__storeI32($l6 + 1048, $l35);
} while (false);
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t678;
$t679 = !(($l43 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t679) { break 1; }
do {
if (($addr = $l6 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t680;
if (($addr = $l6 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = (int)(($l10 < -6917529027641081856));
$t682 = ((($l35) ? (((($l10 >> 56) & 255)) & 31) : $t681) !== 2);
if ($t682) { break 1; }
if (($addr = $l6 + 976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t684 = __loadI3216U((($l35) ? (($l6 + 976) & 0xFFFFFFFF) : $t683));
$t685 = ($t684 !== 18516);
if ($t685) { break 1; }
if (($addr = $l6 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t686;
if (($addr = $l6 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t688 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t687) !== 0);
if ($t688) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t689;
$t690 = __loadI32((((($l35 + $l52) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF));
$l36 = $t690;
$t691 = !(($l36 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t691) { break 3; }
$l35 = ($l35 + ((($l36 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t692;
if (($addr = $l35 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = (int)(($l48 < -6917529027641081856));
$t694 = ((($l36) ? (((($l48 >> 56) & 255)) & 31) : $t693) !== 5);
if ($t694) { break 1; }
if (($addr = $l35) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t696 = F21::run(($l36) ? $l35 : $t695, 1059877, 5);
$t697 = $t696;
if ($t697) { break 1; }
do {
$t698 = ($l10 < 1);
if ($t698) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l6 + 1064, 0);
__storeI64($l6 + 1056, 6);
__storeI32($l6 + 1052, 0);
__storeI32($l6 + 1048, 1054669);
} while (false);
if (($addr = $l6 + 1076) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t699 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = ((int)(($t699 === 0))) | $l31;
do {
$t700 = ($l33 === 0);
if ($t700) { break 1; }
do {
if (($addr = $l6 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t702 = ($t701 < 1);
if ($t702) { break 1; }
F64::run($l28);
} while (false);
if (($addr = $l6 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t703 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t703);
if (($addr = $l6 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t704);
if (($addr = $l6 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t705);
break 5;
} while (false);
$t706 = ($l38 < 1);
if ($t706) { break 4; }
F64::run(($l6 + 1088) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(711165467, 631);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(711165467, 649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F674::run(($l6 + 944) & 0xFFFFFFFF, $l1, $l41, $l42, ($l6 + 1088) & 0xFFFFFFFF);
do {
$t707 = ($l38 < 1);
if ($t707) { break 1; }
F64::run(($l6 + 1088) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l6 + 944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t708 = \ord($__bloodpdfEngineM[$addr]);
$t709 = ($t708 === 0);
if ($t709) { break 1; }
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 936, $t710);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 928, $t711);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 920, $t712);
$t713 = ($l44 === 0);
if ($t713) { break 2; }
F65::run(($l6 + 88) & 0xFFFFFFFF, ($l6 + 920) & 0xFFFFFFFF);
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t714;
__storeI64($l6 + 784, $l10);
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t715;
__storeI64($l6 + 776, $l38);
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t716 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 768, $t716);
$l38 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l38;
do {
$t717 = ($l10 < 1);
if ($t717) { break 1; }
F64::run(($l6 + 768) & 0xFFFFFFFF);
} while (false);
$t718 = ($l38 !== 0);
if ($t718) { break 2; }
do {
if (($addr = $l6 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t719 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t720 = ($t719 < 1);
if ($t720) { break 1; }
F64::run(($l6 + 920) & 0xFFFFFFFF);
} while (false);
F673::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l41);
__storeI32($l6 + 748, 0);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 760, $t721);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t722 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 752, $t722);
if (($addr = $l6 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 744, $t723);
F65::run(($l6 + 40) & 0xFFFFFFFF, ($l6 + 744) & 0xFFFFFFFF);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t724;
__storeI64($l6 + 736, $l10);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t725;
__storeI64($l6 + 728, $l38);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t726 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 720, $t726);
do {
if (($addr = $l6 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t727 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t728 = ($t727 < 1);
if ($t728) { break 1; }
F64::run(($l6 + 744) & 0xFFFFFFFF);
} while (false);
$l38 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l38;
do {
$t729 = ($l10 < 1);
if ($t729) { break 1; }
F64::run(($l6 + 720) & 0xFFFFFFFF);
} while (false);
do {
$t730 = ($l38 !== 0);
if ($t730) { break 1; }
F675::run(($l6 + 976) & 0xFFFFFFFF);
continue 6;
} while (false);
do {
if (($addr = $l6 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t731 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t732 = ($t731 < 1);
if ($t732) { break 1; }
F64::run(($l6 + 976) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 992, 0);
__storeI64($l6 + 984, 4);
__storeI32($l6 + 980, 0);
__storeI32($l6 + 976, 1054936);
break 3;
} while (false);
F675::run(($l6 + 976) & 0xFFFFFFFF);
continue 4;
} while (false);
if (($addr = $l6 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 568, $t733);
if (($addr = $l6 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 560, $t734);
if (($addr = $l6 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 552, $t735);
do {
if (($addr = $l6 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t737 = ($t736 < 1);
if ($t737) { break 1; }
F64::run($l28);
} while (false);
if (($addr = $l6 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t738 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t738);
if (($addr = $l6 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t739);
if (($addr = $l6 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t740 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t740);
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t741;
$l35 = 0;
do {
if (($addr = $l6 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t742;
if (($addr = $l6 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = (int)(($l10 < -6917529027641081856));
$t744 = ((($l37) ? (((($l10 >> 56) & 255)) & 31) : $t743) !== 2);
if ($t744) { break 1; }
if (($addr = $l6 + 976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t745 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t746 = __loadI3216U((($l37) ? (($l6 + 976) & 0xFFFFFFFF) : $t745));
$l35 = (int)(($t746 === 18764));
} while (false);
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t747 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t747;
$t748 = !(($l32 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t748) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t749;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t751 = ($t750 !== 0);
if ($t751) { break 1; }
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l37);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t752 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t752;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t753 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t753;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t754);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l37);
} while (false);
__storeI32((((($l37 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l36);
$t755 = F74::run($l0, 112, 1422330935);
__copy($__bloodpdfEngineM, $t755, ($l6 + 976) & 0xFFFFFFFF, 112);
$t756 = ($l35 === 0);
if ($t756) { continue 3; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t757 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t757;
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t758;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t760 = ($t759 !== 0);
if ($t760) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t761;
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l35);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t762;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t763 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t763;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t764 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t764);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l35);
} while (false);
__storeI32((((($l35 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l37);
$t765 = F74::run($l0, 112, 1422330935);
$l35 = $t765;
__storeI64($l35 + 28, 0);
__storeI32($l35 + 24, 1097352);
__storeI64($l35 + 16, 0);
__storeI64($l35 + 8, 3);
__storeI32($l35 + 4, 0);
__storeI32($l35, 1055730);
__storeI64($l35 + 36, 0);
__storeI32($l35 + 44, 0);
__storeI64($l35 + 52, 0);
__storeI32($l35 + 48, 1097352);
__storeI64($l35 + 60, 0);
__storeI32($l35 + 68, 0);
__storeI64($l35 + 76, 0);
__storeI32($l35 + 72, 1097352);
__storeI64($l35 + 84, 0);
__storeI32($l35 + 92, 0);
__storeI328($l35 + 108, $l51);
__storeI64($l35 + 100, 4294967297);
__storeI32($l35 + 96, $l36);
$t766 = F74::run($l0, 112, 1422330935);
$l35 = $t766;
__storeI64($l35 + 28, 0);
__storeI32($l35 + 24, 1097352);
__storeI64($l35 + 16, 0);
__storeI64($l35 + 8, 5);
__storeI32($l35 + 4, 0);
__storeI32($l35, 1050023);
__storeI64($l35 + 36, 0);
__storeI32($l35 + 44, 0);
__storeI64($l35 + 52, 0);
__storeI32($l35 + 48, 1097352);
__storeI64($l35 + 60, 0);
__storeI32($l35 + 68, 0);
__storeI64($l35 + 76, 0);
__storeI32($l35 + 72, 1097352);
__storeI64($l35 + 84, 0);
__storeI32($l35 + 92, 0);
__storeI328($l35 + 108, $l51);
__storeI64($l35 + 100, 4294967297);
__storeI32($l35 + 96, $l36);
continue 3;
} while (false);
F48::run(711165467, 745);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l38 = 0;
do {
$t767 = !(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t767) { break 1; }
$t768 = __loadI6432U((($l4 + (($l34 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l38 = $t768;
} while (false);
do {
$l36 = ($l33 & 0xFFFFFFFF);
$t769 = ($l30 !== (($l36 + 4294967295) & 0xFFFFFFFF));
if ($t769) { break 1; }
$t770 = __loadI32((((($l50 + ((($l30 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF));
$t771 = ($t770 !== $l37);
if ($t771) { break 1; }
$t772 = !(($l38 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t772) { break 1; }
$t773 = !(($l29 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t773) { break 1; }
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t774;
$l34 = ($l35 + (__mul32((($l29 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l34 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t775 = \ord($__bloodpdfEngineM[$addr]);
$l35 = ($l35 + (__mul32((($l38 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l35 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t776 = \ord($__bloodpdfEngineM[$addr]);
$t777 = ($t775 !== $t776);
if ($t777) { break 1; }
if (($addr = $l34 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t778 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l35 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t779 = \ord($__bloodpdfEngineM[$addr]);
$t780 = ($t778 !== $t779);
if ($t780) { break 1; }
if (($addr = $l34 + 3061) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t781 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l35 + 3061) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t782 = \ord($__bloodpdfEngineM[$addr]);
$t783 = ($t781 !== $t782);
if ($t783) { break 1; }
$t784 = F676::run($l34);
$t785 = F676::run($l35);
$t786 = ($t784 ^ $t785) & 1;
if ($t786) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t787;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t788 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t789 = ($t788 !== 0);
if ($t789) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t790 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t790;
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l35);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t791;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t792;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t793);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l35);
} while (false);
__storeI32((((($l35 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l30);
continue 2;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t794 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t794;
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t795 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t796 = ($t795 !== 0);
if ($t796) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t797 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t797;
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1656, $l10);
__storeI32($l6 + 1652, 0);
__storeI32($l6 + 1648, $l35);
F665::run(($l6 + 1648) & 0xFFFFFFFF, $l10, $l10, 1422330935);
if (($addr = $l6 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t798;
if (($addr = $l6 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t799;
if (($addr = $l6 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 160, $t800);
__storeI64($l1 + 152, $l10);
__storeI32($l1 + 148, 0);
__storeI32($l1 + 144, $l35);
} while (false);
__storeI32((((($l35 + $l39) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l36);
$t801 = F74::run($l0, 112, 1422330935);
$l35 = $t801;
__storeI64($l35 + 28, 0);
__storeI32($l35 + 24, 1097352);
__storeI64($l35 + 16, 0);
__storeI64($l35 + 8, 4);
__storeI32($l35 + 4, 0);
__storeI32($l35, 1054936);
__storeI64($l35 + 36, 0);
__storeI32($l35 + 44, 0);
__storeI64($l35 + 52, 0);
__storeI32($l35 + 48, 1097352);
__storeI64($l35 + 60, 0);
__storeI32($l35 + 68, 0);
__storeI64($l35 + 76, 0);
__storeI32($l35 + 72, 1097352);
__storeI64($l35 + 84, 0);
__storeI32($l35 + 92, 0);
__storeI328($l35 + 108, $l51);
__storeI64($l35 + 100, 4294967297);
__storeI32($l35 + 96, $l37);
$l29 = $l38;
$l30 = $l36;
continue 1;
}
}
}
