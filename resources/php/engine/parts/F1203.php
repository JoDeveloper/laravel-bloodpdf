<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1203 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l10 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
do {
$t0 = F134::run($l3, $l7);
$l12 = $t0;
$t1 = (($l12 & 1) === 0);
if ($t1) { break 1; }
F1196::run(((($l10 + 648) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l4, $l5, $l7, $l8);
$l11 = 1;
} while (false);
$l13 = ((($l10 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI328($l10 + 648, $l11);
F1197::run(($l10 + 616) & 0xFFFFFFFF, $l0, $l1, $l5);
if (($addr = $l3 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
if (($addr = $l3 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = F1173::run($l1, $t2, $t3, $t4, $t5, 100.0);
$l14 = $t6;
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
$t8 = F116::run($l1, $l14, $l15);
$l16 = $t8;
$t9 = F117::run($l1, $l14, $l15);
$l7 = $t9;
$t10 = F1174::run($l1, $l14, $l3);
$l17 = $t10;
__storeI64($l10 + 608, 0);
__storeI64($l10 + 600, 0);
__storeI64($l10 + 592, 0);
$l18 = -$l7;
$l19 = $l6;
$l20 = $l4;
if (($addr = $l3 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t11;
$l22 = (($l6 * 28) & 0xFFFFFFFF);
$l23 = (($l4 * 3128) & 0xFFFFFFFF);
$l24 = 0;
do {
do {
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
$t12 = ($l24 === $l21);
if ($t12) { break 1; }
$l25 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
if (($addr = $l3 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t13 + (__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 15);
if ($t15) { break 2; }
do {
if (($addr = $l10 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t16;
$t17 = ($l24 === 0);
if ($t17) { break 1; }
if (($addr = $l10 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
F1195::run(($l10 + 24) & 0xFFFFFFFF, $l0, $l3, $l5, $l24, $l6);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t19;
__storeI64($l10 + 584, $l26);
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t20;
__storeI64($l10 + 576, $l27);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 568, $t21);
do {
do {
do {
$t22 = (((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $l27) === 0);
if ($t22) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l20 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 8; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = !(($l19 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t26) { break 9; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI32((((($t28 + $l22) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1186::run($l2, $l1, ($l10 + 568) & 0xFFFFFFFF, ($t27 + $l23) & 0xFFFFFFFF, $l4, $t29, $l8, 0, 0, ($l10 + 616) & 0xFFFFFFFF, $l9);
if (($addr = $l10 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 >= 1);
if ($t31) { break 2; }
break 3;
} while (false);
$t32 = ($l26 < 1);
if ($t32) { break 2; }
} while (false);
F64::run(($l10 + 568) & 0xFFFFFFFF);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l24 === 0);
if ($t33) { break 2; }
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
F2029::run($l5);
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l10 + 600, 0);
} while (false);
$l5 = ($l11 + 8) & 0xFFFFFFFF;
if (($addr = $l3 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = F1184::run($l1, $l14, $l5, $l15, $t34, $t35, $t36);
$l7 = $t37;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t38);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t39);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t40);
do {
do {
if (($addr = $l10 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t41;
$t42 = ($l24 > 0);
if ($t42) { break 1; }
$t43 = ($l24 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F73::run($l13);
} while (false);
__storeI328($l10 + 160, 3);
F1205::run(($l10 + 232) & 0xFFFFFFFF, $l3);
F1362::run($l2, ($l10 + 160) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, $l4, 4294967295, $l14, $l7, $l16, $l18, $l17, ($l10 + 616) & 0xFFFFFFFF, $l8, 0, 0.0, 0.0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t44;
$l26 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$t45 = (($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t45) { break 6; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = !(($l19 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN));
if ($t47) { break 7; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t49 = __loadI32((((($t48 + $l22) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l11 = $t49;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t50;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 !== 0);
if ($t52) { break 1; }
__storeI64($l10 + 176, 0);
__storeI64($l10 + 168, $l24);
__storeI32($l10 + 164, 0);
__storeI32($l10 + 160, $l5);
F1182::run(($l10 + 160) & 0xFFFFFFFF, $l24, $l24, 2208199793);
if (($addr = $l10 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t53;
if (($addr = $l10 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t54;
if (($addr = $l10 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t55);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l5);
} while (false);
__storeI32((((($l5 + (__mul32((($l26 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF), $l11);
$l24 = $l25;
continue 3;
} while (false);
if (($addr = $l10 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
if (($addr = $l10 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t57;
$t58 = ($l25 === 0);
if ($t58) { break 7; }
F1195::run($l10, $l0, $l3, $l5, $l25, $l6);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t59;
__storeI64($l10 + 560, $l24);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t60;
__storeI64($l10 + 552, $l21);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 544, $t61);
if (($addr = $l10 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($l5, $l25, $t62);
do {
$t63 = (((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l21) === 0);
if ($t63) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = !(($l20 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN));
if ($t65) { break 9; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = !(($l19 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN));
if ($t67) { break 10; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t70 = __loadI32((((($t69 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1186::run($l2, $l1, ($l10 + 544) & 0xFFFFFFFF, ($t68 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4, $t70, $l8, 0, 0, ($l10 + 616) & 0xFFFFFFFF, $l9);
$t71 = ($l24 < 1);
if ($t71) { break 11; }
F64::run(($l10 + 544) & 0xFFFFFFFF);
break 11;
} while (false);
$t72 = ($l24 < 1);
if ($t72) { break 10; }
F64::run(($l10 + 544) & 0xFFFFFFFF);
break 10;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 48) & 0xFFFFFFFF, $l11, 112);
F878::run(($l10 + 48) & 0xFFFFFFFF);
$t73 = F74::run(($l10 + 592) & 0xFFFFFFFF, 112, 2208199793);
__copy($__bloodpdfEngineM, $t73, ($l10 + 48) & 0xFFFFFFFF, 112);
$l24 = $l25;
continue 1;
}
} while (false);
F48::run(1104099896, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1104099896, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1104099896, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1104099896, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l10 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($l5, 0, $t74);
break 3;
} while (false);
F48::run(1104099896, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1104099896, 191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t75 = (($l12 & 1) === 0);
if ($t75) { break 1; }
$l5 = ($l10 + 656) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 304) & 0xFFFFFFFF, $l5, 240);
F1198::run($l2, $l5);
F64::run(($l10 + 376) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 896) & 0xFFFFFFFF;
}
}
