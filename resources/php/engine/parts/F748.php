<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F748 {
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l3 = ($__bloodpdfEngineG0 - 8976) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F421::run($l0);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l0 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 2; }
$t2 = ($l4 > 999);
if ($t2) { break 2; }
F417::run($l0);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l6 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t4 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l7 = ($l0 + 2640) & 0xFFFFFFFF;
do {
do {
$t5 = (($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l0 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (($l6 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t8 + (__mul32((($l6 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$t9 = __loadI64((($l4 + 600) & 0xFFFFFFFF));
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
$t11 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
$t12 = __loadI64((($l4 + 744) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
$t14 = __loadI328U((($l4 + 916) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { break 1; }
F422::run(($l3 + 5304) & 0xFFFFFFFF, $l7);
do {
do {
if (($addr = $l3 + 5304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = $t16;
if ($t17) { break 1; }
__copy($__bloodpdfEngineM, $l3, ($l3 + 5312) & 0xFFFFFFFF, 920);
break 2;
} while (false);
F423::run($l3, ($l0 + 2320) & 0xFFFFFFFF, ($l0 + 1616) & 0xFFFFFFFF);
} while (false);
F424::run($l3);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
} while (false);
__storeI32($l0 + 3232, 0);
if (($addr = $l0 + 4344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t22;
F420::run($l0, (($l6 === 0)) ? 1298688 : $t19, $l6, $l1, (($l8 === 0)) ? 1298688 : $t21, $l8, $l5);
if (($addr = $l0 + 4544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 === 0);
if ($t24) { break 3; }
$l9 = ($l0 + 4536) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, ($l3 + 1368) & 0xFFFFFFFF, 0, 128);
F434::run(($l3 + 1344) & 0xFFFFFFFF, ($l0 + 2488) & 0xFFFFFFFF);
if (($addr = $l3 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t25;
$l5 = $l8;
if (($addr = $l3 + 1344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t26;
$l4 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l5 === 0);
if ($t27) { break 2; }
do {
if (($addr = $l0 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
$l11 = $t29;
$t30 = !(($l11 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t31;
__storeI64($l3 + 1088, $l6);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1080, $t32);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1072, $t33);
do {
do {
$t34 = ($l6 > 0);
if ($t34) { break 1; }
$t35 = ($l6 !== -5764607523034234880);
if ($t35) { break 2; }
} while (false);
F73::run(($l3 + 1072) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 2736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = __loadI32((((($t36 + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l11 = ($t37 + 1) & 0xFFFFFFFF;
$t38 = ($l11 === 0);
if ($t38) { break 4; }
if (($addr = $l3 + 1072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1076) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run(($l3 + 1368) & 0xFFFFFFFF, $t39, $t40, $t41, $t42, $l11);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l3 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F435::run($l10, $l8, $t43);
if (($addr = $l0 + 4536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t44;
__storeI64($l9, 0);
if (($addr = $l0 + 4544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t45;
__storeI64($l9 + 8, 0);
if (($addr = $l0 + 4552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t46;
__storeI64($l9 + 16, 0);
$l13 = ($l0 + 2808) & 0xFFFFFFFF;
$l14 = ($l0 + 2616) & 0xFFFFFFFF;
$l15 = ($l0 + 1896) & 0xFFFFFFFF;
$l16 = ($l0 + 2144) & 0xFFFFFFFF;
$l17 = ($l0 + 1304) & 0xFFFFFFFF;
$l18 = ((($l3 + 1129) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = ($l3 + 928) & 0xFFFFFFFF;
$l20 = ((($l3 + 1497) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l3 + 7736) & 0xFFFFFFFF;
$l22 = ($l3 + 7608) & 0xFFFFFFFF;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t47 = ($l5 === $l8);
if ($t47) { break 1; }
$l4 = ($l10 + (__mul32((($l5 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l4 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t48;
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t49;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t50;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t51;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t52;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t53;
$l6 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l5 = $l6;
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 === 0);
if ($t55) { continue 3; }
__copy($__bloodpdfEngineM, ($l3 + 944) & 0xFFFFFFFF, ($l3 + 1368) & 0xFFFFFFFF, 128);
F502::run(($l3 + 944) & 0xFFFFFFFF);
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t56;
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 !== 0);
if ($t58) { break 1; }
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t59;
__storeI64($l3 + 5320, 0);
__storeI64($l3 + 5312, $l5);
__storeI32($l3 + 5308, 0);
__storeI32($l3 + 5304, $l4);
F749::run(($l3 + 5304) & 0xFFFFFFFF, $l5, $l5, 2904265227);
if (($addr = $l3 + 5304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t60;
if (($addr = $l3 + 5312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t61;
if (($addr = $l3 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t62);
__storeI64($l0 + 2864, $l5);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l4);
} while (false);
do {
do {
$t63 = ($l11 === 4294967295);
if ($t63) { break 1; }
if (($addr = $l4 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = (($l11 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN));
if ($t65) { break 2; }
} while (false);
F316::run(($l3 + 944) & 0xFFFFFFFF);
$l5 = $l6;
continue 4;
} while (false);
F750::run(($l3 + 5304) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, 0);
F316::run($l22);
__copy($__bloodpdfEngineM, $l22, ($l3 + 944) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l3 + 1608) & 0xFFFFFFFF, ($l4 + 1512) & 0xFFFFFFFF, 128);
F751::run(($l3 + 1608) & 0xFFFFFFFF);
F752::run($l21);
__copy($__bloodpdfEngineM, $l21, ($l3 + 1608) & 0xFFFFFFFF, 128);
__storeI64($l3 + 5280, 0);
__storeI64($l3 + 5288, 0);
__storeI64($l3 + 5296, 0);
F753::run(($l3 + 5304) & 0xFFFFFFFF, $l1, $l11, $l24, $l23, 1244976, 0, 0.0, ($l3 + 5280) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 1608) & 0xFFFFFFFF, ($l3 + 5304) & 0xFFFFFFFF, 3672);
F754::run(($l3 + 1608) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, $l1);
if (($addr = $l3 + 5296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t66;
if (($addr = $l3 + 5280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t67;
do {
if (($addr = $l3 + 5288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t68;
$t69 = ($l5 === 0);
if ($t69) { break 1; }
__copy($__bloodpdfEngineM, $l20, $l11, 104);
$t70 = __loadI64(0 + 1298456);
$l28 = $t70;
$l29 = $l28 & 4294967295;
__storeI64(0 + 1298456, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1)))) | ($l28 & -4294967296));
$t71 = ($l27 === 0);
if ($t71) { break 3; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l11 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t72 = (((int)(($l5 === 0))) === 0);
if ($t72) { break 1; }
$l5 = 0;
break 5;
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t73, $t74, $t75);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t76 = __loadI64(0 + 1298456);
$l5 = $t76;
$l29 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1)))) | ($l5 & -4294967296));
F153::run($l11, 0, $l27);
__storeI6432(0 + 1298456, $l5);
$l5 = $l6;
continue 3;
} while (false);
F316::run(($l3 + 1368) & 0xFFFFFFFF);
$t77 = __loadI64(0 + 1298456);
$l6 = $t77;
$l5 = $l6 & 4294967295;
$l6 = ((($l5 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1)))) | ($l6 & -4294967296);
__storeI64(0 + 1298456, $l6);
do {
$t78 = ($l12 === 0);
if ($t78) { break 1; }
F85::run($l10);
$t79 = __loadI64(0 + 1298456);
$l6 = $t79;
} while (false);
__storeI64(0 + 1298456, ($l6 & -4294967296) | $l5);
break 7;
} while (false);
F153::run($l11, $l5, $l27);
__storeI6432(0 + 1298456, $l29);
__copy($__bloodpdfEngineM, ($l3 + 1129) & 0xFFFFFFFF, ($l3 + 1497) & 0xFFFFFFFF, 111);
__copy($__bloodpdfEngineM, ($l3 + 1240) & 0xFFFFFFFF, $l18, 104);
do {
do {
if (($addr = $l0 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $l9;
$t81 = !(($l5 ^ \PHP_INT_MIN) < ($t80 ^ \PHP_INT_MIN));
if ($t81) { break 1; }
if (($addr = $l0 + 2952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l9 * 248) & 0xFFFFFFFF);
$t83 = __loadF64((((($t82 + $l4) & 0xFFFFFFFF) + 184) & 0xFFFFFFFF));
if (($addr = $l3 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l3 + 1240) & 0xFFFFFFFF, ($l26 + $t83) - $t84, $l25 - $t85, $l15, $l14);
F452::run($l13, 0);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t86;
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t87;
do {
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = !(($l5 ^ \PHP_INT_MIN) < ($t88 ^ \PHP_INT_MIN));
if ($t89) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F755::run(($l3 + 1096) & 0xFFFFFFFF, ($t90 + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 1104, 0);
__storeI64($l3 + 1096, 0);
__storeI64($l3 + 1120, -4616189618054758400);
__storeI64($l3 + 1112, -4616189618054758400);
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t92;
F756::run($l13, ($l3 + 1240) & 0xFFFFFFFF, $l17, $l16, $l15, $l14, $l1, (($l27 === 0)) ? 1298688 : $t91, $l27, ($l3 + 1096) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t93;
$t94 = ($l27 === 0);
if ($t94) { break 1; }
if (($addr = $l0 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = !(($l5 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN));
if ($t96) { break 3; }
if (($addr = $l0 + 2880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t97;
if (($addr = $l0 + 2952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t98 + $l4) & 0xFFFFFFFF;
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t99;
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t100;
if (($addr = $l0 + 3260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t101;
do {
if (($addr = $l0 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 !== 0);
if ($t103) { break 1; }
__storeI64($l3 + 5320, 0);
__storeI64($l3 + 5312, $l27);
__storeI32($l3 + 5308, 0);
__storeI32($l3 + 5304, $l11);
F757::run(($l3 + 5304) & 0xFFFFFFFF, $l27, $l27, 2904265227);
if (($addr = $l3 + 5304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t104;
if (($addr = $l3 + 5312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t105;
if (($addr = $l3 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2896, $t106);
__storeI64($l0 + 2888, $l27);
__storeI32($l0 + 2884, 0);
__storeI32($l0 + 2880, $l11);
} while (false);
$t107 = F758::run($l0, $l11, $l24, $l23, $l13, $l1, $l9);
$l11 = $t107;
if (($addr = $l0 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t108;
$t109 = !(($l5 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t109) { break 5; }
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
__storeI32($l3 + 920, $l11);
if (($addr = $l0 + 2952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t110;
do {
if (($addr = $l0 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 !== 0);
if ($t112) { break 1; }
__storeI64($l3 + 5320, 0);
__storeI64($l3 + 5312, $l27);
__storeI32($l3 + 5308, 0);
__storeI32($l3 + 5304, $l11);
F759::run(($l3 + 5304) & 0xFFFFFFFF, $l27, $l27, 2904265227);
if (($addr = $l3 + 5304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t113;
if (($addr = $l3 + 5312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t114;
if (($addr = $l3 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2968, $t115);
__storeI64($l0 + 2960, $l5);
__storeI32($l0 + 2956, 0);
__storeI32($l0 + 2952, $l11);
} while (false);
F760::run(((($l11 + $l4) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF, ($l3 + 920) & 0xFFFFFFFF);
} while (false);
F761::run($l15, $l28);
F458::run($l14, $l29);
$l5 = $l6;
continue 3;
} while (false);
if (($addr = $l3 + 1272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t116, $t117, $t118);
$l5 = $l6;
continue 2;
} while (false);
break;
}
F48::run(1452132613, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1452132613, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1452132613, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1229170683, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1229170683, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l0 + 4344) & 0xFFFFFFFF;
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F427::run($t119, $t120, $t121);
__storeI64($l0 + 2872, 0);
__storeI64($l0 + 2864, 0);
__storeI64($l0 + 2856, 0);
do {
if (($addr = $l0 + 3080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = ($t122 !== 0);
if ($t123) { break 1; }
if (($addr = $l0 + 3264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t124 = \ord($__bloodpdfEngineM[$addr]);
$t125 = $t124 & 255;
if ($t125) { break 1; }
F437::run(($l3 + 5304) & 0xFFFFFFFF);
$l11 = ($l0 + 1304) & 0xFFFFFFFF;
F438::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 5304) & 0xFFFFFFFF, 312);
F439::run(($l3 + 5304) & 0xFFFFFFFF);
$l11 = ($l0 + 2144) & 0xFFFFFFFF;
F440::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 5304) & 0xFFFFFFFF, 176);
F441::run(($l3 + 5304) & 0xFFFFFFFF);
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
F442::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 5304) & 0xFFFFFFFF, 248);
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F331::run($t126, $t127, $t128);
__storeI64($l0 + 2632, 0);
__storeI64($l0 + 2624, 0);
__storeI64($l0 + 2616, 0);
} while (false);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F447::run($t129, $t130, $t131);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
if (($addr = $l0 + 4368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t132, $t133, $t134);
__storeI64($l0 + 4384, 0);
__storeI64($l0 + 4376, 0);
__storeI64($l0 + 4368, 0);
if (($addr = $l0 + 4392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t135, $t136, $t137);
__storeI64($l0 + 4408, 0);
__storeI64($l0 + 4400, 0);
__storeI64($l0 + 4392, 0);
if (($addr = $l0 + 4344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t138, $t139, $t140);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$__bloodpdfEngineG0 = ($l3 + 8976) & 0xFFFFFFFF;
}
}
