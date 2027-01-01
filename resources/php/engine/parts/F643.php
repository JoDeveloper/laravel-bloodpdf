<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F643 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 400) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 1040, $l3);
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1032, $t1);
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1024, $t2);
F640::run(($l2 + 376) & 0xFFFFFFFF, ($l2 + 1024) & 0xFFFFFFFF);
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l2 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l2 + 380) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l2 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 1024) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 1244, $l6);
__storeI32($l2 + 1240, $l7);
__storeI64($l2 + 1256, $l4);
__storeI64($l2 + 1248, $l5);
do {
do {
$l8 = ((($l4 >> 56) & 255)) & 31;
$t8 = (((($l4 < -6917529027641081856)) ? $l8 : $l5) !== 0);
if ($t8) { break 1; }
do {
$t9 = ($l4 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057525);
__storeI328($l0, 1);
break 2;
} while (false);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
__storeI64($l2 + 1232, $l3);
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1224, $t11);
if (($addr = $l2 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t12);
do {
do {
$t13 = ($l3 > 0);
if ($t13) { break 1; }
$t14 = ($l3 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F73::run(($l2 + 1216) & 0xFFFFFFFF);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t15;
$l8 = ((($l4 >> 56) & 255)) & 31;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t16;
} while (false);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? $l8 : $l5;
$t17 = !((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
__storeI64($l2 + 888, $l3);
__storeI32($l2 + 884, 0);
__storeI64($l2 + 896, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 880, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t18);
F521::run(($l2 + 352) & 0xFFFFFFFF, ($l2 + 880) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : __add64($l3, -2)), $l3, 1, 1305392637);
if (($addr = $l2 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
__storeI64($l2 + 872, $l3);
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
__storeI64($l2 + 864, $l4);
if (($addr = $l2 + 356) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 860, $t21);
if (($addr = $l2 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
__storeI32($l2 + 856, $l6);
do {
$t23 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) === 2);
if ($t23) { break 1; }
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t24;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t25;
break 2;
} while (false);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t26;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
$t28 = __loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 856) & 0xFFFFFFFF) : $l6));
$t29 = ($t28 !== 28013);
if ($t29) { break 1; }
__storeI32($l2 + 836, 0);
__storeI64($l2 + 848, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 832, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t30);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
__storeI64($l2 + 840, $l4);
F521::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 832) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2)), 1, 1305392637);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1016, $t31);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1008, $t32);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1000, $t33);
F65::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 1000) & 0xFFFFFFFF);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
__storeI64($l2 + 1208, $l5);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1200, $t35);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1192, $t36);
do {
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
__storeI64($l2 + 824, $l4);
if (($addr = $l2 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 816, $t40);
if (($addr = $l2 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 808, $t41);
do {
do {
$t42 = ($l4 > 0);
if ($t42) { break 1; }
$t43 = ($l4 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F73::run(($l2 + 808) & 0xFFFFFFFF);
} while (false);
do {
$t44 = ($l5 < 1);
if ($t44) { break 1; }
F64::run(($l2 + 1192) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1232, $t47);
if (($addr = $l2 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1224, $t48);
if (($addr = $l2 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t49);
$l9 = 2.834645669291339;
break 2;
} while (false);
do {
$l3 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$t50 = !((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
__storeI64($l2 + 792, $l3);
__storeI32($l2 + 788, 0);
__storeI64($l2 + 800, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 784, (($l4 < -6917529027641081856)) ? (($l2 + 1240) & 0xFFFFFFFF) : $t51);
F521::run(($l2 + 328) & 0xFFFFFFFF, ($l2 + 784) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : __add64($l3, -2)), $l3, 1, 1305392637);
if (($addr = $l2 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t52;
__storeI64($l2 + 776, $l4);
if (($addr = $l2 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t53;
__storeI64($l2 + 768, $l5);
if (($addr = $l2 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 764, $t54);
if (($addr = $l2 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t55;
__storeI32($l2 + 760, $l6);
do {
$l7 = (int)(($l4 < -6917529027641081856));
$t56 = ((($l7) ? (((($l4 >> 56) & 255)) & 31) : $l5) === 2);
if ($t56) { break 1; }
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t57;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t58;
break 2;
} while (false);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t59;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t60;
$t61 = __loadI3216U((($l7) ? (($l2 + 760) & 0xFFFFFFFF) : $l6));
$t62 = ($t61 !== 28003);
if ($t62) { break 1; }
__storeI32($l2 + 740, 0);
__storeI64($l2 + 752, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 736, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t63);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
__storeI64($l2 + 744, $l4);
F521::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 736) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2)), 1, 1305392637);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 992, $t64);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 984, $t65);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 976, $t66);
F65::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 976) & 0xFFFFFFFF);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t67;
__storeI64($l2 + 1184, $l5);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1176, $t68);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1168, $t69);
do {
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 < 1);
if ($t71) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t72;
__storeI64($l2 + 728, $l4);
if (($addr = $l2 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 720, $t73);
if (($addr = $l2 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 712, $t74);
do {
do {
$t75 = ($l4 > 0);
if ($t75) { break 1; }
$t76 = ($l4 !== -5764607523034234880);
if ($t76) { break 2; }
} while (false);
F73::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 1168) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1232, $t80);
if (($addr = $l2 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1224, $t81);
if (($addr = $l2 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t82);
$l9 = 28.346456692913385;
break 2;
} while (false);
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$t83 = !((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t83) { break 1; }
__storeI64($l2 + 696, $l3);
__storeI32($l2 + 692, 0);
__storeI64($l2 + 704, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 688, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t84);
F521::run(($l2 + 304) & 0xFFFFFFFF, ($l2 + 688) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : __add64($l3, -2)), $l3, 1, 1305392637);
if (($addr = $l2 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t85;
__storeI32($l2 + 664, $l6);
do {
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t86;
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t87) === 2);
if ($t88) { break 1; }
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t89;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t90;
break 2;
} while (false);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t91;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t92;
$t93 = __loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 664) & 0xFFFFFFFF) : $l6));
$t94 = ($t93 !== 28265);
if ($t94) { break 1; }
__storeI32($l2 + 644, 0);
__storeI64($l2 + 656, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 640, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t95);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
__storeI64($l2 + 648, $l4);
F521::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2)), 1, 1305392637);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 968, $t96);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 960, $t97);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 952, $t98);
F65::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 952) & 0xFFFFFFFF);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t99;
__storeI64($l2 + 1160, $l5);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1152, $t100);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1144, $t101);
do {
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t104;
__storeI64($l2 + 632, $l4);
if (($addr = $l2 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 624, $t105);
if (($addr = $l2 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 616, $t106);
do {
do {
$t107 = ($l4 > 0);
if ($t107) { break 1; }
$t108 = ($l4 !== -5764607523034234880);
if ($t108) { break 2; }
} while (false);
F73::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
do {
$t109 = ($l5 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 1144) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t111 = ($t110 < 1);
if ($t111) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1232, $t112);
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1224, $t113);
if (($addr = $l2 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t114);
$l9 = 72.0;
break 2;
} while (false);
do {
$l3 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$t115 = !((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t115) { break 1; }
__storeI64($l2 + 600, $l3);
__storeI32($l2 + 596, 0);
__storeI64($l2 + 608, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 592, (($l4 < -6917529027641081856)) ? (($l2 + 1240) & 0xFFFFFFFF) : $t116);
F521::run(($l2 + 280) & 0xFFFFFFFF, ($l2 + 592) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : __add64($l3, -2)), $l3, 1, 1305392637);
if (($addr = $l2 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t117;
__storeI32($l2 + 568, $l6);
do {
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t118;
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l4 < -6917529027641081856));
$t120 = ((($l7) ? (((($l4 >> 56) & 255)) & 31) : $t119) === 2);
if ($t120) { break 1; }
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t121;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t122;
break 2;
} while (false);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t123;
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t124;
$t125 = __loadI3216U((($l7) ? (($l2 + 568) & 0xFFFFFFFF) : $l6));
$t126 = ($t125 !== 29808);
if ($t126) { break 1; }
__storeI32($l2 + 548, 0);
__storeI64($l2 + 560, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 544, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t127);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
__storeI64($l2 + 552, $l4);
F521::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2)), 1, 1305392637);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 944, $t128);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 936, $t129);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 928, $t130);
F65::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 928) & 0xFFFFFFFF);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t131;
__storeI64($l2 + 1136, $l5);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1128, $t132);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1120, $t133);
do {
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t136;
__storeI64($l2 + 536, $l4);
if (($addr = $l2 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 528, $t137);
if (($addr = $l2 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 520, $t138);
do {
do {
$t139 = ($l4 > 0);
if ($t139) { break 1; }
$t140 = ($l4 !== -5764607523034234880);
if ($t140) { break 2; }
} while (false);
F73::run(($l2 + 520) & 0xFFFFFFFF);
} while (false);
do {
$t141 = ($l5 < 1);
if ($t141) { break 1; }
F64::run(($l2 + 1120) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = ($t142 < 1);
if ($t143) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1232, $t144);
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1224, $t145);
if (($addr = $l2 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t146);
$l9 = 1.0;
break 2;
} while (false);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$t147 = !((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t147) { break 1; }
__storeI64($l2 + 504, $l5);
__storeI32($l2 + 500, 0);
__storeI64($l2 + 512, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 496, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t148);
F521::run(($l2 + 256) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, (\is_int($v64 = $l5 + -2) ? $v64 : __add64($l5, -2)), $l5, 1, 1305392637);
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t149;
__storeI32($l2 + 472, $l6);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t150;
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t151) !== 2);
if ($t152) { break 2; }
$t153 = __loadI3216U(((($l4 < -6917529027641081856)) ? (($l2 + 472) & 0xFFFFFFFF) : $l6));
$t154 = ($t153 !== 30832);
if ($t154) { break 2; }
__storeI32($l2 + 452, 0);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t155;
__storeI64($l2 + 464, (($l4 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 448, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t156);
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $t157;
__storeI64($l2 + 456, $l4);
F521::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2)), 1, 1305392637);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 920, $t158);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 912, $t159);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 904, $t160);
F65::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 904) & 0xFFFFFFFF);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t161;
__storeI64($l2 + 1112, $l5);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1104, $t162);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1096, $t163);
do {
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = ($t164 < 1);
if ($t165) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t166;
__storeI64($l2 + 440, $l4);
if (($addr = $l2 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 432, $t167);
if (($addr = $l2 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 424, $t168);
do {
do {
$t169 = ($l4 > 0);
if ($t169) { break 1; }
$t170 = ($l4 !== -5764607523034234880);
if ($t170) { break 2; }
} while (false);
F73::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
do {
$t171 = ($l5 < 1);
if ($t171) { break 1; }
F64::run(($l2 + 1096) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1232, $t174);
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1224, $t175);
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t176);
$l9 = 0.75;
break 3;
} while (false);
$l9 = 1.0;
$t177 = ($l4 < 1);
if ($t177) { break 2; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 1.0;
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t179 = ($t178 < 1);
if ($t179) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
F662::run($l2, ($l2 + 1216) & 0xFFFFFFFF);
do {
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t181 = ($t180 !== 0);
if ($t181) { break 1; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = \unpack('e', \pack('q', $t182))[1];
do {
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t184 = ($t183 < 1);
if ($t184) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
do {
$l9 = $l9 * $l10;
$t185 = ($l9 < (0.0));
if ($t185) { break 1; }
$l10 = \abs($l9);
$t186 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l10))[1]));
if ($t186) { break 1; }
$t187 = ($l10 != (INF));
if ($t187) { break 3; }
} while (false);
__storeI64($l2 + 1064, 0);
__storeI64($l2 + 1056, 22);
__storeI32($l2 + 1052, 0);
__storeI32($l2 + 1048, 1090040);
F191::run($l1, ($l2 + 1048) & 0xFFFFFFFF);
F186::run(($l2 + 1048) & 0xFFFFFFFF, 1090074, 1, 1305392637);
__storeI328($l0, 1);
if (($addr = $l2 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t188);
if (($addr = $l2 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t189);
if (($addr = $l2 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t190);
break 3;
} while (false);
do {
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1088, 0);
__storeI64($l2 + 1080, 22);
__storeI32($l2 + 1076, 0);
__storeI32($l2 + 1072, 1090040);
F191::run($l1, ($l2 + 1072) & 0xFFFFFFFF);
F186::run(($l2 + 1072) & 0xFFFFFFFF, 1090074, 1, 1305392637);
__storeI328($l0, 1);
if (($addr = $l2 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t193);
if (($addr = $l2 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t194);
if (($addr = $l2 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t195);
break 2;
} while (false);
__storeF64($l0 + 8, $l9);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1264) & 0xFFFFFFFF;
}
}
