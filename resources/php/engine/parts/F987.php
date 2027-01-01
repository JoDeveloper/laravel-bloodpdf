<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F987 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 21552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
__storeI64($l15 + 3880, 0);
__storeI64($l15 + 3872, 0);
__storeI64($l15 + 3864, 0);
__storeI64($l15 + 3856, 0);
do {
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t0;
$t1 = ($l16 !== 0);
if ($t1) { break 1; }
$l13 = 0;
break 2;
} while (false);
$l17 = ((($l15 + 21152) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l18 = ((($l15 + 21128) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l19 = ($l15 + 7224) & 0xFFFFFFFF;
$l20 = ($l15 + 3832) & 0xFFFFFFFF;
$l21 = __divu64($l16, 3);
$l22 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = (($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t3;
$l24 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l22 === 0);
if ($t4) { break 4; }
$l25 = (\is_int($v64 = 0 - $l22) ? $v64 : __sub64(0, $l22));
$l26 = ($l22 & 0xFFFFFFFF);
$l27 = __mul32($l26, 4294967216);
$l28 = (($l26 * 80) & 0xFFFFFFFF);
$l29 = __sub64(0, (((($l16 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l16));
$l30 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1));
$l26 = ($l30 & 0xFFFFFFFF);
$l31 = ($l26 + 4294967295) & 0xFFFFFFFF;
$l32 = __sub64(0, (((($l30 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l30));
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t5;
$l34 = (($l26 * 80) & 0xFFFFFFFF);
$l35 = ($l33 + $l34) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l34;
$l30 = $l21;
$t6 = (((\is_int($v64 = $l29 + $l30) ? $v64 : __add64($l29, $l30))) === -1);
if ($t6) { break 2; }
$t7 = !__ltu64((__add64(((\is_int($v64 = $l25 + $l30) ? $v64 : __add64($l25, $l30))), 1)), $l24);
if ($t7) { break 3; }
$t8 = (((\is_int($v64 = $l32 + $l30) ? $v64 : __add64($l32, $l30))) === -1);
if ($t8) { break 4; }
$l34 = ($l26 + 80) & 0xFFFFFFFF;
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$t9 = F2388::run(($l35 + $l27) & 0xFFFFFFFF, $l35);
$l36 = $t9;
$l35 = ($l35 + 80) & 0xFFFFFFFF;
$t10 = (($l36 & 1) === 0);
if ($t10) { continue 1; }
break;
}
do {
$t11 = ($l23 !== 0);
if ($t11) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l33);
F2389::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
if (($addr = $l15 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t12;
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t13;
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t14;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l33);
} while (false);
$l30 = (\is_int($v64 = $l30 + 2) ? $v64 : __add64($l30, 2));
$l35 = ($l33 + ((($l31 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l15 + 21256) & 0xFFFFFFFF, $l35, 80);
__storeI64($l35 + 4, 0);
__storeI32($l35, 1097352);
__storeI64($l35 + 12, 0);
__storeI32($l35 + 20, 0);
__storeI32($l35 + 24, 1097352);
__fill($__bloodpdfEngineM, ($l35 + 28) & 0xFFFFFFFF, 0, 45);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t15 = !(($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t16;
break 8;
} while (false);
$t17 = !__ltu64(((\is_int($v64 = $l25 + $l21) ? $v64 : __add64($l25, $l21))), $l24);
if ($t17) { break 5; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t18;
$t19 = F2388::run(((($l34 + $l27) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF, ($l15 + 21256) & 0xFFFFFFFF);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 7; }
do {
$t21 = ($l23 !== 0);
if ($t21) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l34);
F2389::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
if (($addr = $l15 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t22;
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t23;
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t24;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l34);
} while (false);
$l35 = ((($l34 + $l27) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l15 + 21176) & 0xFFFFFFFF, $l35, 80);
__storeI64((($l35 + 4) & 0xFFFFFFFF), 0);
__storeI32($l35, 1097352);
__storeI64((($l35 + 12) & 0xFFFFFFFF), 0);
__storeI32((($l35 + 20) & 0xFFFFFFFF), 0);
__storeI32((($l35 + 24) & 0xFFFFFFFF), 1097352);
__fill($__bloodpdfEngineM, ($l35 + 28) & 0xFFFFFFFF, 0, 45);
$t25 = !(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t25) { break 6; }
do {
$t26 = ($l23 !== 0);
if ($t26) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l34);
F2389::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
if (($addr = $l15 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t27;
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t28;
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t29;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l34);
} while (false);
$l21 = (\is_int($v64 = $l21 - $l22) ? $v64 : __sub64($l21, $l22));
$l35 = ($l34 + $l26) & 0xFFFFFFFF;
F993::run($l35);
__copy($__bloodpdfEngineM, $l35, ($l15 + 21176) & 0xFFFFFFFF, 80);
$l26 = ($l26 - $l28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = __divu64($l22, 3);
continue 7;
} while (false);
F48::run(438312298, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t30 = !(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
do {
$t31 = ($l23 !== 0);
if ($t31) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l34);
F2389::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
if (($addr = $l15 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t32;
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t33;
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t34;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l34);
} while (false);
$l26 = ($l34 + (__mul32((($l21 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
F993::run($l26);
__copy($__bloodpdfEngineM, $l26, ($l15 + 21256) & 0xFFFFFFFF, 80);
continue 2;
} while (false);
break;
}
break;
}
F48::run(438312298, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = __add64(((\is_int($v64 = $l22 * 3) ? $v64 : __mul64($l22, 3))), 1);
continue 1;
}
} while (false);
do {
do {
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t35;
$t36 = !(($l4 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t37;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t38;
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t39;
$l28 = ($l31 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t40 = __loadI328U((($l28 + 27) & 0xFFFFFFFF));
$t41 = ($t40 !== 1);
if ($t41) { break 2; }
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l21 === 0);
if ($t42) { break 3; }
__storeI64($l15 + 7208, 0);
__storeI64($l15 + 7200, 118);
__storeI32($l15 + 7196, 0);
__storeI32($l15 + 7192, 1085412);
do {
do {
do {
do {
do {
$t43 = F63::run(($l15 + 7192) & 0xFFFFFFFF, $l26);
$l35 = $t43;
$t44 = (($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35) <= __s32(4294967295));
if ($t44) { break 1; }
$t45 = ($l35 >= 32);
if ($t45) { break 2; }
$l35 = (1 << ($l35 & 31)) & 0xFFFFFFFF;
break 4;
} while (false);
$t46 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t46;
$t47 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? (((($l30 >> 56) & 255)) & 31) : $t47;
$t48 = ($l30 === 4);
if ($t48) { break 2; }
$t49 = ($l30 !== 12);
if ($t49) { break 4; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t51 = F21::run(($l35) ? $l26 : $t50, 1051352, 12);
$t52 = $t51;
if ($t52) { break 4; }
$l35 = 192;
break 3;
} while (false);
F47::run(438312298, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t54 = __loadI32((($l35) ? $l26 : $t53));
$t55 = ($t54 !== 1953394534);
if ($t55) { break 2; }
$l35 = 249;
} while (false);
do {
do {
do {
$l36 = ($l26 + 24) & 0xFFFFFFFF;
$t56 = F299::run($l36, 1235496);
$t57 = $t56 & 1;
if ($t57) { break 1; }
$t58 = F299::run($l36, 1235568);
$t59 = (($t58 & 1) === 0);
if ($t59) { break 2; }
} while (false);
if (($addr = $l0 + 3124) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t60 & ($l35 ^ 4294967295);
break 2;
} while (false);
if (($addr = $l0 + 3124) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t61 | $l35;
} while (false);
__storeI328($l0 + 3124, $l35);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(438312298, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l15 + 21168, 0);
__storeI64($l15 + 21160, 0);
__storeI64($l15 + 21152, 0);
$l21 = $l25;
$l26 = $l34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l21 === 0);
if ($t62) { break 2; }
do {
$t63 = F66::run($l26, 1240648);
$t64 = (($t63 & 1) === 0);
if ($t64) { break 1; }
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t65;
__storeI64($l15 + 3952, $l30);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3944, $t66);
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3936, $t67);
do {
do {
$t68 = ($l30 > 0);
if ($t68) { break 1; }
$t69 = ($l30 !== -5764607523034234880);
if ($t69) { break 2; }
} while (false);
F73::run(($l15 + 3936) & 0xFFFFFFFF);
if (($addr = $l15 + 3952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t70;
} while (false);
F1826::run(($l15 + 528) & 0xFFFFFFFF, $l31, $l24, $l4, $l5, $l26, ($l26 + 24) & 0xFFFFFFFF);
if (($addr = $l15 + 3936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 3940) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 3944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1656::run(($l15 + 21152) & 0xFFFFFFFF, $t71, $t72, $t73, $l30, $t74, $t75, $t76, $t77);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l15 + 21152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t78;
do {
do {
if (($addr = $l15 + 21160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t79;
$l37 = (int)(($l22 === 0));
$t80 = ($l37 === 0);
if ($t80) { break 1; }
$l21 = 0;
$l18 = $l17;
break 2;
} while (false);
F1000::run($l5, $l4, $l35, $l22);
__storeI64($l15 + 21144, 0);
__storeI64($l15 + 21136, 0);
__storeI64($l15 + 21128, 0);
$l33 = ((($l15 + 20784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ((($l15 + 21000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l15 + 20872) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$l29 = $l30 | 1;
$t81 = !(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t81) { break 1; }
$l26 = ($l35 + (__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t82;
__storeI64($l15 + 3928, $l21);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3920, $t83);
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3912, $t84);
do {
do {
$t85 = ($l21 > 0);
if ($t85) { break 1; }
$t86 = ($l21 !== -5764607523034234880);
if ($t86) { break 2; }
} while (false);
F73::run(($l15 + 3912) & 0xFFFFFFFF);
} while (false);
if (($addr = $l15 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t87;
__storeI64($l15 + 21120, $l21);
if (($addr = $l15 + 3920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t88;
__storeI64($l15 + 21112, $l32);
if (($addr = $l15 + 3912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t89;
__storeI64($l15 + 21104, $l23);
__storeI64($l15 + 3888, $l23);
__storeI64($l15 + 3896, $l32);
__storeI64($l15 + 3904, $l21);
do {
do {
$t90 = ($l21 > 0);
if ($t90) { break 1; }
$t91 = ($l21 !== -5764607523034234880);
if ($t91) { break 2; }
} while (false);
F73::run(($l15 + 3888) & 0xFFFFFFFF);
} while (false);
F75::run(($l15 + 224) & 0xFFFFFFFF, 0, 0, 0, 24, 876624597);
if (($addr = $l15 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t92;
if (($addr = $l15 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t93;
if (($addr = $l15 + 3896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t94);
if (($addr = $l15 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t95);
if (($addr = $l15 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t96);
__storeI64($l15 + 21088, 1);
__storeI32($l15 + 21084, 0);
__storeI328($l15 + 21048, 0);
__storeI64($l15 + 21096, $l21);
__storeI32($l15 + 21080, $l26);
__storeI328($l15 + 21044, 0);
__storeI32($l15 + 21040, 0);
__storeI64($l15 + 21032, 0);
$l27 = ($l35 + (__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
F1824::run(($l15 + 21000) & 0xFFFFFFFF, $l27, 1298688, 0, $l31, $l24, $l4, $l5, ($l15 + 21080) & 0xFFFFFFFF, ($l15 + 21048) & 0xFFFFFFFF, ($l15 + 21032) & 0xFFFFFFFF, 0);
do {
if (($addr = $l15 + 21048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
F1024::run(($l15 + 21048) & 0xFFFFFFFF);
} while (false);
F344::run($l26, 1, $l21);
if (($addr = $l15 + 21000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = ($t99 === 0);
if ($t100) { break 4; }
if (($addr = $l36 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20992, $t101);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20984, $t102);
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20976, $t103);
do {
$t104 = !(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t104) { break 1; }
do {
do {
$t105 = F1393::run($l27);
$t106 = (($t105 & 1) === 0);
if ($t106) { break 1; }
F1826::run(($l15 + 200) & 0xFFFFFFFF, $l31, $l24, $l4, $l5, ($l15 + 3912) & 0xFFFFFFFF, ($l15 + 20976) & 0xFFFFFFFF);
if (($addr = $l15 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t107;
if (($addr = $l15 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t108;
if (($addr = $l15 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t109;
if (($addr = $l15 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t110;
if (($addr = $l15 + 20992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 < 1);
if ($t112) { break 2; }
F64::run(($l15 + 20976) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l15 + 20992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t113;
if (($addr = $l15 + 20984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t114;
if (($addr = $l15 + 20980) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t115;
if (($addr = $l15 + 20976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t116;
} while (false);
__storeI32($l15 + 20956, $l27);
__storeI32($l15 + 20952, $l26);
__storeI64($l15 + 20968, $l21);
__storeI64($l15 + 20960, $l29);
do {
$l27 = (int)(($l21 < -6917529027641081856));
$t117 = ((($l27) ? (((($l21 >> 56) & 255)) & 31) : $l29) !== 19);
if ($t117) { break 1; }
$t118 = F21::run(($l27) ? (($l15 + 20952) & 0xFFFFFFFF) : $l26, 1060322, 19);
$t119 = ($t118 === 0);
if ($t119) { break 7; }
} while (false);
F998::run(($l15 + 20784) & 0xFFFFFFFF, $l5, ($l15 + 3912) & 0xFFFFFFFF);
if (($addr = $l15 + 20784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$t121 = ($t120 === 0);
if ($t121) { break 6; }
__copy($__bloodpdfEngineM, ($l15 + 20872) & 0xFFFFFFFF, $l33, 80);
F65::run(($l15 + 176) & 0xFFFFFFFF, $l17);
if (($addr = $l15 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21424, $t122);
if (($addr = $l15 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21416, $t123);
if (($addr = $l15 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21408, $t124);
F703::run(($l15 + 152) & 0xFFFFFFFF, ($l15 + 21408) & 0xFFFFFFFF);
if (($addr = $l15 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21400, $t125);
if (($addr = $l15 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21392, $t126);
if (($addr = $l15 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21384, $t127);
do {
if (($addr = $l15 + 21424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 < 1);
if ($t129) { break 1; }
F64::run(($l15 + 21408) & 0xFFFFFFFF);
} while (false);
F65::run(($l15 + 128) & 0xFFFFFFFF, ($l15 + 21384) & 0xFFFFFFFF);
if (($addr = $l15 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t130;
if (($addr = $l15 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t131;
if (($addr = $l15 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t132;
if (($addr = $l15 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t133;
do {
if (($addr = $l15 + 21400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run(($l15 + 21384) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 628, $l27);
__storeI32($l15 + 624, $l26);
__storeI64($l15 + 640, $l21);
__storeI64($l15 + 632, $l29);
do {
do {
do {
$l27 = (int)(($l21 < -6917529027641081856));
$l29 = ($l27) ? (((($l21 >> 56) & 255)) & 31) : $l29;
$t136 = ((1 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t136) { break 1; }
do {
$t137 = ($l29 & 0xFFFFFFFF);
if ($t137 === 0) { break 3; } elseif ($t137 === 1) { break 1; } else { break 3; }
} while (false);
$t138 = __loadI328U((($l27) ? (($l15 + 624) & 0xFFFFFFFF) : $l26));
$t139 = ($t138 === 42);
if ($t139) { break 2; }
} while (false);
F688::run(($l15 + 10768) & 0xFFFFFFFF, ($l15 + 624) & 0xFFFFFFFF, 124);
do {
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t141 = ($t140 < 1);
if ($t141) { break 1; }
F64::run(($l15 + 624) & 0xFFFFFFFF);
} while (false);
$l32 = 0;
if (($addr = $l15 + 10784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t142;
if (($addr = $l15 + 10776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t143;
if (($addr = $l15 + 10768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t144;
break 2;
} while (false);
$l26 = 1;
$t145 = ($l21 < 1);
if ($t145) { break 5; }
F64::run(($l15 + 624) & 0xFFFFFFFF);
break 5;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t146 = ($l32 === $l23);
if ($t146) { break 1; }
F65::run(($l15 + 104) & 0xFFFFFFFF, ($l27 + (__mul32((($l32 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l15 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t147;
__storeI64($l15 + 21544, $l21);
if (($addr = $l15 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t148;
__storeI64($l15 + 21536, $l29);
if (($addr = $l15 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21528, $t149);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
do {
do {
$t150 = F887::run(($l15 + 21528) & 0xFFFFFFFF, 1235736);
$t151 = (($t150 & 1) === 0);
if ($t151) { break 1; }
$l21 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l29;
$l29 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$t152 = (($l21 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t152) { break 4; }
F67::run(($l15 + 32) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF, 0, $l29);
if (($addr = $l15 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t153;
if (($addr = $l15 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t154;
if (($addr = $l15 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t155;
if (($addr = $l15 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t156;
do {
if (($addr = $l15 + 21544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = ($t157 < 1);
if ($t158) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21376, $l21);
__storeI64($l15 + 21368, $l29);
__storeI32($l15 + 21364, $l26);
__storeI32($l15 + 21360, $l39);
F65::run(($l15 + 8) & 0xFFFFFFFF, ($l15 + 21360) & 0xFFFFFFFF);
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t159;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t160;
if (($addr = $l15 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t161;
if (($addr = $l15 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t162;
do {
if (($addr = $l15 + 21376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t164 = ($t163 < 1);
if ($t164) { break 1; }
F64::run(($l15 + 21360) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21520, $l21);
__storeI64($l15 + 21512, $l29);
__storeI32($l15 + 21508, $l26);
__storeI32($l15 + 21504, $l39);
F704::run(($l15 + 21480) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF);
if (($addr = $l15 + 21480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t165;
if (($addr = $l15 + 21488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t166;
$t167 = ($l29 === 0);
if ($t167) { break 2; }
$l26 = ($l39 + 4294967272) & 0xFFFFFFFF;
$l21 = -1;
if (($addr = $l15 + 21496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t168;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t169 = ($l29 === $l21);
if ($t169) { break 2; }
$l26 = ($l26 + 24) & 0xFFFFFFFF;
$t170 = F2390::run(($l15 + 21504) & 0xFFFFFFFF, $l26, $l8, $l9);
$t171 = $t170 & 1;
if ($t171) { continue 1; }
break;
}
F344::run($l39, $l29, $l16);
$l26 = ($l15 + 21504) & 0xFFFFFFFF;
if (($addr = $l15 + 21520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 < 1);
if ($t173) { continue 11; }
break 7;
} while (false);
F344::run($l39, $l29, $l16);
if (($addr = $l15 + 21520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = ($t174 < 1);
if ($t175) { break 13; }
F64::run(($l15 + 21504) & 0xFFFFFFFF);
break 13;
} while (false);
$t176 = F887::run(($l15 + 21528) & 0xFFFFFFFF, 1240384);
$t177 = $t176 & 1;
if ($t177) { break 4; }
$t178 = F2390::run(($l15 + 21528) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF, $l8, $l9);
$l26 = $t178;
if (($addr = $l15 + 21544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t180 = ($t179 >= 1);
if ($t180) { break 7; }
break 8;
} while (false);
if (($addr = $l15 + 21496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l39, 0, $t181);
$l26 = ($l15 + 21504) & 0xFFFFFFFF;
if (($addr = $l15 + 21520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t183 = ($t182 < 1);
if ($t183) { continue 8; }
break 4;
} while (false);
F344::run($l27, $l23, $l38);
$l26 = 0;
break 11;
} while (false);
F45::run(846447083, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l29;
$l29 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$t184 = (($l21 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t184) { break 2; }
F67::run(($l15 + 80) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF, 0, $l29);
if (($addr = $l15 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t185;
if (($addr = $l15 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t186;
if (($addr = $l15 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t187;
if (($addr = $l15 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t188;
do {
if (($addr = $l15 + 21544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t190 = ($t189 < 1);
if ($t190) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21352, $l21);
__storeI64($l15 + 21344, $l29);
__storeI32($l15 + 21340, $l26);
__storeI32($l15 + 21336, $l39);
F65::run(($l15 + 56) & 0xFFFFFFFF, ($l15 + 21336) & 0xFFFFFFFF);
if (($addr = $l15 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t191;
if (($addr = $l15 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t192;
if (($addr = $l15 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t193;
if (($addr = $l15 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t194;
do {
if (($addr = $l15 + 21352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t196 = ($t195 < 1);
if ($t196) { break 1; }
F64::run(($l15 + 21336) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21472, $l21);
__storeI64($l15 + 21464, $l29);
__storeI32($l15 + 21460, $l26);
__storeI32($l15 + 21456, $l39);
F688::run(($l15 + 21432) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF, 44);
if (($addr = $l15 + 21432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t197;
do {
if (($addr = $l15 + 21440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t198;
$t199 = (((int)(($l29 === 0))) === 0);
if ($t199) { break 1; }
if (($addr = $l15 + 21448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l39, 0, $t200);
$l26 = ($l15 + 21456) & 0xFFFFFFFF;
if (($addr = $l15 + 21472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t202 = ($t201 >= 1);
if ($t202) { break 2; }
continue 6;
} while (false);
$l26 = ($l39 + 4294967272) & 0xFFFFFFFF;
$l21 = -1;
if (($addr = $l15 + 21448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t203;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t204 = ($l29 === $l21);
if ($t204) { break 2; }
$l26 = ($l26 + 24) & 0xFFFFFFFF;
$t205 = F2390::run(($l15 + 21456) & 0xFFFFFFFF, $l26, $l8, $l9);
$t206 = $t205 & 1;
if ($t206) { continue 1; }
break;
}
F344::run($l39, $l29, $l16);
$l26 = ($l15 + 21456) & 0xFFFFFFFF;
if (($addr = $l15 + 21472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t208 = ($t207 < 1);
if ($t208) { continue 6; }
break 2;
} while (false);
F344::run($l39, $l29, $l16);
if (($addr = $l15 + 21472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t210 = ($t209 < 1);
if ($t210) { break 8; }
F64::run(($l15 + 21456) & 0xFFFFFFFF);
break 8;
} while (false);
F64::run($l26);
continue 4;
} while (false);
F45::run(846447083, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$t211 = (($l26 & 1) === 0);
if ($t211) { continue 1; }
break 4;
}
} while (false);
F48::run(438312298, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F344::run(0, 0, 0);
if (($addr = $l15 + 21168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l35, $l22, $t212);
if (($addr = $l15 + 21128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t213;
if (($addr = $l15 + 21136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t214;
F1000::run($l5, $l4, (($l21 === 0)) ? 1298688 : $l35, $l21);
break 8;
} while (false);
F344::run($l27, $l23, $l38);
$l26 = 1;
} while (false);
F972::run(($l15 + 20872) & 0xFFFFFFFF);
$t215 = $l26;
if ($t215) { break 2; }
if (($addr = $l15 + 20968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t217 = ($t216 < 1);
if ($t217) { break 1; }
F64::run(($l15 + 20952) & 0xFFFFFFFF);
} while (false);
F998::run(($l15 + 20672) & 0xFFFFFFFF, $l5, ($l15 + 21104) & 0xFFFFFFFF);
if (($addr = $l15 + 20672) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t218 = \ord($__bloodpdfEngineM[$addr]);
$t219 = ($t218 === 0);
if ($t219) { break 2; }
F2391::run(($l15 + 20672) & 0xFFFFFFFF);
if (($addr = $l15 + 21120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t221 = ($t220 < 1);
if ($t221) { break 3; }
F64::run(($l15 + 21104) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l15 + 20968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20776, $t222);
if (($addr = $l15 + 20960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20768, $t223);
if (($addr = $l15 + 20952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20760, $t224);
$t225 = F74::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t225;
if (($addr = $l15 + 21120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t226);
if (($addr = $l15 + 21112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t227);
if (($addr = $l15 + 21104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t228);
$t229 = F74::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t229;
if (($addr = $l15 + 20776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t230);
if (($addr = $l15 + 20768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t231);
if (($addr = $l15 + 20760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t232);
break 2;
} while (false);
$t233 = F74::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t233;
if (($addr = $l15 + 21120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t234);
if (($addr = $l15 + 21112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t235);
if (($addr = $l15 + 21104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t236);
$t237 = F280::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t237;
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 19);
__storeI32($l26 + 4, 0);
__storeI32($l26, 1060322);
if (($addr = $l15 + 21136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 21136, (\is_int($v64 = $t238 + 1) ? $v64 : __add64($t238, 1)));
} while (false);
$l30 = (\is_int($v64 = $l30 + 2) ? $v64 : __add64($l30, 2));
continue 1;
}
} while (false);
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l35, $l21, $t239);
do {
$t240 = (($l13 & 1) === 0);
if ($t240) { break 1; }
$t241 = __loadI328U((($l28 + 27) & 0xFFFFFFFF));
$t242 = ($t241 !== 1);
if ($t242) { break 1; }
$l35 = ((($l15 + 3760) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t243 = ($l21 === 0);
if ($t243) { break 2; }
do {
do {
do {
do {
$t244 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t244;
$t245 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t245;
$t246 = ($l30 === 9);
if ($t246) { break 1; }
$t247 = ($l30 !== 3);
if ($t247) { break 2; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t249 = F21::run(($l31) ? $l26 : $t248, 1055687, 3);
$t250 = $t249;
if ($t250) { break 2; }
break 3;
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t252 = F21::run(($l31) ? $l26 : $t251, 1058937, 9);
$t253 = ($t252 === 0);
if ($t253) { break 2; }
} while (false);
__storeI64($l15 + 7184, 0);
__storeI64($l15 + 7176, 400);
__storeI32($l15 + 7172, 0);
__storeI32($l15 + 7168, 1074362);
$t254 = F383::run(($l15 + 7168) & 0xFFFFFFFF, $l26);
$t255 = (($t254 & 1) === 0);
if ($t255) { break 2; }
} while (false);
do {
do {
$l31 = ($l26 + 24) & 0xFFFFFFFF;
$t256 = F1393::run($l31);
$t257 = $t256 & 1;
if ($t257) { break 1; }
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t258;
__storeI64($l15 + 20640, $l30);
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20632, $t259);
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20624, $t260);
do {
$t261 = ($l30 > 0);
if ($t261) { break 1; }
$t262 = ($l30 !== -5764607523034234880);
if ($t262) { break 3; }
} while (false);
F73::run(($l15 + 20624) & 0xFFFFFFFF);
break 2;
} while (false);
F2392::run(($l15 + 3856) & 0xFFFFFFFF, $l31, $l3, $l4, $l5);
do {
do {
if (($addr = $l15 + 3856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t263 = \ord($__bloodpdfEngineM[$addr]);
$t264 = $t263;
if ($t264) { break 1; }
$l30 = 0;
$l24 = 5;
$l31 = 0;
$l36 = 1051849;
break 2;
} while (false);
if (($addr = $l15 + 3880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t265;
if (($addr = $l15 + 3872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t266;
if (($addr = $l15 + 3868) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t267;
if (($addr = $l15 + 3864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t268;
} while (false);
__storeI64($l15 + 3880, 0);
__storeI64($l15 + 3872, 0);
__storeI64($l15 + 3864, 0);
__storeI64($l15 + 3856, 0);
__storeI64($l15 + 20664, $l30);
__storeI64($l15 + 20656, $l24);
__storeI32($l15 + 20652, $l31);
__storeI32($l15 + 20648, $l36);
do {
do {
$t269 = F341::run(($l15 + 20648) & 0xFFFFFFFF, 1235688);
$t270 = (($t269 & 1) === 0);
if ($t270) { break 1; }
$t271 = F383::run(1235304, $l26);
$t272 = (($t271 & 1) === 0);
if ($t272) { break 2; }
} while (false);
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t273);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t274);
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t275);
do {
do {
if (($addr = $l15 + 3848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t276;
$t277 = ($l30 > 0);
if ($t277) { break 1; }
$t278 = ($l30 !== -5764607523034234880);
if ($t278) { break 2; }
} while (false);
F73::run($l20);
} while (false);
__storeI64($l15 + 3824, 0);
__storeI64($l15 + 3816, 5);
__storeI32($l15 + 3812, 0);
__storeI32($l15 + 3808, 1089577);
$t279 = F74::run($l12, 48, 876624597);
__copy($__bloodpdfEngineM, $t279, ($l15 + 3808) & 0xFFFFFFFF, 48);
} while (false);
if (($addr = $l15 + 20664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20640, $t280);
if (($addr = $l15 + 20656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20632, $t281);
if (($addr = $l15 + 20648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 20624, $t282);
} while (false);
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t283;
__storeI64($l15 + 3776, $l30);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3768, $t284);
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3760, $t285);
do {
do {
$t286 = ($l30 > 0);
if ($t286) { break 1; }
$t287 = ($l30 !== -5764607523034234880);
if ($t287) { break 2; }
} while (false);
F73::run(($l15 + 3760) & 0xFFFFFFFF);
} while (false);
if (($addr = $l15 + 20640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 16, $t288);
if (($addr = $l15 + 20632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t289);
if (($addr = $l15 + 20624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t290);
$t291 = F74::run($l12, 48, 876624597);
__copy($__bloodpdfEngineM, $t291, ($l15 + 3760) & 0xFFFFFFFF, 48);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = (int)(($l22 !== 0));
$l35 = 0;
__storeI328($l15 + 17488, 0);
__storeI64($l15 + 17432, 0);
__storeF64($l15 + 17408, $l9);
__storeF64($l15 + 17400, $l8);
__storeF64($l15 + 17392, $l6);
__storeI64($l15 + 17440, 0);
__storeI328($l15 + 17480, 0);
__storeF64($l15 + 17472, $l11);
__storeF64($l15 + 17464, $l10);
__storeF64($l15 + 17456, $l7);
if (($addr = $l1 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t292;
__storeF64($l15 + 17416, $l40);
__storeF64($l15 + 17384, $l40);
__storeF64($l15 + 17424, $l40 * (0.5));
if (($addr = $l1 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t293;
if (($addr = $l1 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t294 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t294;
$l43 = ($l42) ? ($l40 * $l41) : $l41;
__storeF64($l15 + 17448, $l43);
$l21 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t295 = ($l21 === 0);
if ($t295) { break 2; }
do {
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t296 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t296;
$t297 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$t298 = ((($l31) ? (((($l30 >> 56) & 255)) & 31) : $t297) !== 12);
if ($t298) { break 1; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t300 = F21::run(($l31) ? $l26 : $t299, 1058182, 12);
$t301 = $t300;
if ($t301) { break 1; }
$t302 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t303 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2393::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t302, $t303, $l3, $l4, $l5, ($l15 + 17384) & 0xFFFFFFFF);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t305;
$t306 = F2394::run((($l21 === 0)) ? 1298688 : $t304, $l21);
$l20 = $t306;
__storeI328($l15 + 17480, $l20 & 1);
$l28 = ($l0 + 1952) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t307 = (((int)(($l21 === 0))) === 0);
if ($t307) { break 1; }
$l26 = 0;
break 3;
} while (false);
do {
do {
$t308 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t308;
$t309 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$t310 = ((($l35) ? (((($l30 >> 56) & 255)) & 31) : $t309) !== 9);
if ($t310) { break 1; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t312 = F21::run(($l35) ? $l26 : $t311, 1057087, 9);
$t313 = ($t312 === 0);
if ($t313) { break 2; }
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__copy($__bloodpdfEngineM, $l19, $l0, 3128);
F135::run($l19);
$l26 = 1;
} while (false);
__storeI328($l15 + 7216, $l26);
__copy($__bloodpdfEngineM, ($l15 + 14248) & 0xFFFFFFFF, ($l15 + 7216) & 0xFFFFFFFF, 3136);
$l18 = (($l25 === 0)) ? 1298688 : $l34;
$l27 = ((($l15 + 14216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = (($l15 + 4008) & 0xFFFFFFFF) | 1;
$l39 = ($l15 + 631) & 0xFFFFFFFF;
if (($addr = $l15 + 14248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t314 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t314;
$l12 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = 0;
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t315 = ($l21 === 0);
if ($t315) { break 1; }
do {
do {
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t316 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t316;
$t317 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l24 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t317;
$l30 = (\is_int($v64 = $l24 + -3) ? $v64 : __add64($l24, -3));
$t318 = ((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t318) { break 1; }
do {
do {
$t319 = ($l30 & 0xFFFFFFFF);
if ($t319 === 0) { break 2; } elseif ($t319 === 1) { break 1; } else { break 2; }
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t321 = __loadI32((($l31) ? $l26 : $t320));
$t322 = ($t321 !== 1953394534);
if ($t322) { break 2; }
break 3;
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t324 = F21::run(($l31) ? $l26 : $t323, 1055687, 3);
$t325 = ($t324 === 0);
if ($t325) { break 4; }
} while (false);
$t326 = F2395::run($l26);
$t327 = (($t326 & 1) === 0);
if ($t327) { break 4; }
$t328 = ($l24 !== 12);
if ($t328) { break 1; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t330 = F21::run(($l31) ? $l26 : $t329, 1058182, 12);
$t331 = ($t330 === 0);
if ($t331) { break 4; }
} while (false);
$t332 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t333 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2393::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t332, $t333, $l3, $l4, $l5, ($l15 + 17384) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t335;
$t336 = F2394::run((($l21 === 0)) ? 1298688 : $t334, $l21);
$l26 = $t336;
$l35 = $l26 & 1;
do {
do {
do {
do {
$t337 = (($l12 & 1) === 0);
if ($t337) { break 1; }
$t338 = ((($l26 ^ $l20) & 1) === 0);
if ($t338) { break 2; }
$t339 = (($l33 & 255) === 0);
if ($t339) { break 3; }
F865::run($l0);
__copy($__bloodpdfEngineM, $l0, $l19, 3128);
__storeI328($l15 + 17480, $l35);
$l33 = 0;
$l20 = $l26;
$l12 = 0;
continue 8;
} while (false);
__storeI328($l15 + 14248, $l33);
$t340 = (($l33 & 255) !== 1);
if ($t340) { break 3; }
F2396::run(($l15 + 14248) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI328($l15 + 14248, $l33);
$t341 = (($l33 & 255) !== 1);
if ($t341) { break 2; }
F2396::run(($l15 + 14248) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI328($l15 + 14248, 0);
} while (false);
__storeI328($l15 + 17480, $l35);
do {
do {
do {
do {
do {
do {
do {
do {
$t342 = $l37;
if ($t342) { break 1; }
if (($addr = $l5 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t344 = ($t343 === 0);
if ($t344) { break 1; }
F545::run(($l15 + 464) & 0xFFFFFFFF, $l5, $l4);
if (($addr = $l15 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t345;
$t346 = (($l21 & 255) !== 1);
if ($t346) { break 1; }
$l21 = (($l21 >> 32) & 4294967295);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t348 = !(($l21 ^ \PHP_INT_MIN) < ($t347 ^ \PHP_INT_MIN));
if ($t348) { break 4; }
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t350 = !(($l21 ^ \PHP_INT_MIN) < ($t349 ^ \PHP_INT_MIN));
if ($t350) { break 5; }
if (($addr = $l5 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = ((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t352 = __loadI32((($t351 + $l35) & 0xFFFFFFFF));
$l26 = $t352;
$l29 = $l26;
__storeI64($l15 + 11016, 0);
__storeI64($l15 + 11024, 0);
__storeI64($l15 + 11032, 0);
$l26 = (($l26 * 24) & 0xFFFFFFFF);
if (($addr = $l5 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t354 = __loadI6432U((($t353 + $l35) & 0xFFFFFFFF));
$l22 = $t354;
$l34 = ($l15 + 10832) & 0xFFFFFFFF;
$l36 = (($l15 + 10800) & 0xFFFFFFFF) | 4;
$l31 = ((($l15 + 10912) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = 0;
$l27 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t355 = !__ltu64(((\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1))), $l22);
if ($t355) { break 2; }
$l25 = (\is_int($v64 = $l29 + $l21) ? $v64 : __add64($l29, $l21));
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t356;
$t357 = !(($l25 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t357) { break 5; }
if (($addr = $l5 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = ($t358 + $l26) & 0xFFFFFFFF;
if (($addr = $l35) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 600, $t359);
if (($addr = $l35 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 608, $t360);
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t361;
__storeI64($l15 + 616, $l30);
do {
do {
$t362 = ($l30 > 0);
if ($t362) { break 1; }
$t363 = ($l30 !== -5764607523034234880);
if ($t363) { break 2; }
} while (false);
F73::run(($l15 + 600) & 0xFFFFFFFF);
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t364;
} while (false);
$t365 = !__ltu64(((\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1))), $l24);
if ($t365) { break 4; }
if (($addr = $l5 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = ($t366 + $l26) & 0xFFFFFFFF;
$t367 = __loadI64((($l35 + 24) & 0xFFFFFFFF));
__storeI64($l15 + 576, $t367);
$t368 = __loadI64((($l35 + 32) & 0xFFFFFFFF));
__storeI64($l15 + 584, $t368);
$t369 = __loadI64((($l35 + 40) & 0xFFFFFFFF));
$l30 = $t369;
__storeI64($l15 + 592, $l30);
do {
do {
$t370 = ($l30 > 0);
if ($t370) { break 1; }
$t371 = ($l30 !== -5764607523034234880);
if ($t371) { break 2; }
} while (false);
F73::run(($l15 + 576) & 0xFFFFFFFF);
} while (false);
if (($addr = $l15 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 11008, $t372);
if (($addr = $l15 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 11000, $t373);
if (($addr = $l15 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10992, $t374);
F998::run(($l15 + 10824) & 0xFFFFFFFF, $l5, ($l15 + 600) & 0xFFFFFFFF);
do {
if (($addr = $l15 + 10824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t375 = \ord($__bloodpdfEngineM[$addr]);
$t376 = ($t375 === 0);
if ($t376) { break 1; }
__copy($__bloodpdfEngineM, ($l15 + 10912) & 0xFFFFFFFF, $l34, 80);
do {
do {
$t377 = F341::run($l31, 1235664);
$t378 = (($t377 & 1) === 0);
if ($t378) { break 1; }
F972::run($l34);
break 2;
} while (false);
$t379 = F341::run($l31, 1235616);
$l35 = $t379;
F972::run($l34);
$t380 = (($l35 & 1) === 0);
if ($t380) { break 2; }
} while (false);
if (($addr = $l0 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t381;
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t382;
if (($addr = $l0 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t383 = \ord($__bloodpdfEngineM[$addr]);
F1235::run(($l15 + 624) & 0xFFFFFFFF, ($l15 + 10992) & 0xFFFFFFFF, $l44, $l6, $l8, $l9, $l44 * (0.5), ($t383) ? ($l44 * $l45) : $l45, $l7, $l10, $l11, 0.0, 0.0);
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t384 = \ord($__bloodpdfEngineM[$addr]);
$t385 = ($t384 !== 1);
if ($t385) { break 1; }
if (($addr = $l15 + 648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t386 = \ord($__bloodpdfEngineM[$addr]);
$t387 = ($t386 !== 1);
if ($t387) { break 1; }
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t388;
__storeI64($l36, 0);
__storeI64($l36 + 8, 0);
__storeI32($l36 + 16, 0);
__storeI32($l15 + 10800, 1097352);
F2142::run(($l15 + 440) & 0xFFFFFFFF, $l44);
if (($addr = $l15 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 4000, $t389);
if (($addr = $l15 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3992, $t390);
if (($addr = $l15 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 3984, $t391);
F191::run(($l15 + 3984) & 0xFFFFFFFF, ($l15 + 10800) & 0xFFFFFFFF);
do {
if (($addr = $l15 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t393 = ($t392 < 1);
if ($t393) { break 1; }
F64::run(($l15 + 3984) & 0xFFFFFFFF);
} while (false);
F186::run(($l15 + 10800) & 0xFFFFFFFF, 1050877, 2, 876624597);
do {
if (($addr = $l15 + 11008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t395 = ($t394 < 1);
if ($t395) { break 1; }
F64::run(($l15 + 10992) & 0xFFFFFFFF);
} while (false);
if (($addr = $l15 + 10816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 11008, $t396);
if (($addr = $l15 + 10808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 11000, $t397);
if (($addr = $l15 + 10800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10992, $t398);
$l27 = 1;
} while (false);
$t399 = F74::run(($l15 + 11016) & 0xFFFFFFFF, 24, 876624597);
$l35 = $t399;
if (($addr = $l15 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 16, $t400);
if (($addr = $l15 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t401);
if (($addr = $l15 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t402);
if (($addr = $l15 + 10992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 552, $t403);
if (($addr = $l15 + 11000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 560, $t404);
if (($addr = $l15 + 11008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 568, $t405);
$t406 = F74::run(($l15 + 11016) & 0xFFFFFFFF, 24, 876624597);
$l35 = $t406;
if (($addr = $l15 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 16, $t407);
if (($addr = $l15 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t408);
if (($addr = $l15 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t409);
$l26 = ($l26 + 48) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
continue 1;
}
} while (false);
if (($addr = $l15 + 11024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t410;
if (($addr = $l15 + 11016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t411;
do {
$t412 = (($l27 & 1) === 0);
if ($t412) { break 1; }
F1000::run($l5, $l4, (($l21 === 0)) ? 1298688 : $l26, $l21);
} while (false);
if (($addr = $l15 + 11032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l26, $l21, $t413);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t414;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t415;
} while (false);
$l33 = (($l25 === 0)) ? 1298688 : $l34;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l32;
$t416 = ($l29 === $l25);
if ($t416) { break 6; }
$l32 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$l26 = ($l33 + (__mul32((($l29 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
$t417 = F66::run($l26, 1240648);
$t418 = $t417 & 1;
if ($t418) { continue 1; }
if (($addr = $l26 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t419;
if (($addr = $l26 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l21 < -6917529027641081856));
$l22 = ($l2) ? (((($l21 >> 56) & 255)) & 31) : $t420;
$l24 = __add64(((((2 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : 2), -2);
$l31 = ($l26 + 24) & 0xFFFFFFFF;
$l21 = 0;
$l35 = 3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l21;
$l21 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$t421 = ($l24 === $l30);
if ($t421) { continue 2; }
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = ((($l2) ? $l31 : $t422) + $l35) & 0xFFFFFFFF;
$t423 = __loadI328U((($l26 + 4294967295) & 0xFFFFFFFF));
$l36 = $t423;
do {
do {
do {
do {
do {
$t424 = __loadI328U((($l26 + 4294967294) & 0xFFFFFFFF));
$l27 = $t424;
$t425 = (($l27 & 223) + 4294967229) & 0xFFFFFFFF;
if ($t425 === 0) { break 2; } elseif ($t425 === 1) { break 4; } elseif ($t425 === 2) { break 1; } else { break 4; }
} while (false);
$t426 = (($l36 & 223) === 88);
if ($t426) { break 2; }
break 3;
} while (false);
$l36 = $l36 & 223;
do {
$t427 = !__ltu64(((\is_int($v64 = $l30 + 3) ? $v64 : __add64($l30, 3))), $l22);
if ($t427) { break 1; }
$t428 = ($l36 !== 65);
if ($t428) { break 1; }
if (($addr = $l26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t429 = \ord($__bloodpdfEngineM[$addr]);
$t430 = (((($t429 + 4294967216) & 0xFFFFFFFF) & 223) === 0);
if ($t430) { break 2; }
break 3;
} while (false);
$t431 = ($l36 !== 72);
if ($t431) { break 2; }
} while (false);
$t432 = __loadI328U((($l26 + 4294967293) & 0xFFFFFFFF));
$l36 = $t432;
$t433 = (((($l36 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t433) { break 2; }
$t434 = (($l36 & 255) === 46);
if ($t434) { break 2; }
} while (false);
do {
$t435 = (($l21 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t435) { break 1; }
$t436 = ($l27 !== 40);
if ($t436) { break 1; }
$t437 = __loadI328U((($l26 + 4294967291) & 0xFFFFFFFF));
$t438 = (($t437 | 32) !== 118);
if ($t438) { break 1; }
$t439 = __loadI328U((($l26 + 4294967292) & 0xFFFFFFFF));
$t440 = (($t439 | 32) !== 97);
if ($t440) { break 1; }
$t441 = __loadI328U((($l26 + 4294967293) & 0xFFFFFFFF));
$t442 = (($t441 | 32) === 114);
if ($t442) { break 2; }
} while (false);
$l35 = ($l35 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t443;
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t444;
$t445 = !(($l29 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t445) { break 6; }
$l27 = ((($l15 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l33;
if (($addr = $l0 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l36 = $t446;
$l31 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t447 = ($l21 === 0);
if ($t447) { break 1; }
do {
$t448 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t448;
$t449 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? (((($l30 >> 56) & 255)) & 31) : $t449;
$t450 = ($l30 === 11);
if ($t450) { break 1; }
$t451 = ($l30 !== 4);
if ($t451) { break 6; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t453 = __loadI32((($l35) ? $l26 : $t452));
$l31 = (($t453 === 1953394534)) ? $l36 : $l31;
break 6;
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t455 = F21::run(($l35) ? $l26 : $t454, 1051669, 11);
$t456 = $t455;
if ($t456) { break 5; }
F2392::run(($l15 + 624) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t457 = \ord($__bloodpdfEngineM[$addr]);
$t458 = ($t457 === 0);
if ($t458) { break 5; }
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t459);
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t460);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10768, $t461);
F65::run(($l15 + 416) & 0xFFFFFFFF, ($l15 + 10768) & 0xFFFFFFFF);
if (($addr = $l15 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t462;
if (($addr = $l15 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t463;
if (($addr = $l15 + 420) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t464;
if (($addr = $l15 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t465;
do {
if (($addr = $l15 + 10784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t467 = ($t466 < 1);
if ($t467) { break 1; }
F64::run(($l15 + 10768) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21512, $l30);
__storeI32($l15 + 21508, $l35);
__storeI32($l15 + 21504, $l2);
__storeI64($l15 + 21520, $l22);
F670::run(($l15 + 392) & 0xFFFFFFFF, ($l15 + 21504) & 0xFFFFFFFF);
if (($addr = $l15 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t468;
if (($addr = $l15 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t469;
if (($addr = $l15 + 396) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t470;
if (($addr = $l15 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t471;
do {
$t472 = ($l22 < 1);
if ($t472) { break 1; }
F64::run(($l15 + 21504) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 21532, $l2);
__storeI64($l15 + 21544, $l30);
__storeI64($l15 + 21536, $l29);
__storeI32($l15 + 21528, $l35);
do {
$l2 = (int)(($l30 < -6917529027641081856));
$l22 = __add64((($l2) ? (((($l30 >> 56) & 255)) & 31) : $l29), -4);
$t473 = ((3 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t473) { break 1; }
$l35 = ($l2) ? (($l15 + 21528) & 0xFFFFFFFF) : $l35;
do {
do {
do {
$t474 = ($l22 & 0xFFFFFFFF);
if ($t474 === 0) { break 3; } elseif ($t474 === 1) { break 4; } elseif ($t474 === 2) { break 1; } elseif ($t474 === 3) { break 2; } else { break 3; }
} while (false);
do {
$t475 = __loadI6432U((($l35 + 2) & 0xFFFFFFFF));
$t476 = __loadI6432U($l35);
$l22 = ($t475 << (32 & 63)) | $t476;
$t477 = ($l22 === 7809643567067066222);
if ($t477) { break 1; }
$t478 = ($l22 !== 8243105109675634530);
if ($t478) { break 4; }
do {
$t479 = ($l30 < 1);
if ($t479) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l35 = $t480;
$l31 = (($l35 < 400)) ? 400 : ((($l35 < 600)) ? 700 : 900);
break 9;
} while (false);
$l31 = 400;
$t481 = ($l30 < 1);
if ($t481) { break 8; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 8;
} while (false);
$t482 = __loadI6432U((($l35 + 3) & 0xFFFFFFFF));
$t483 = __loadI6432U($l35);
$t484 = ((($t482 << (32 & 63)) | $t483) !== 8243122684748589420);
if ($t484) { break 2; }
do {
$t485 = ($l30 < 1);
if ($t485) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l35 = $t486;
$l31 = (($l35 < 600)) ? 100 : ((($l35 < 800)) ? 400 : 700);
break 7;
} while (false);
if (($addr = $l35) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t488 = ($t487 === 1684828002);
if ($t488) { break 5; }
} while (false);
F889::run(($l15 + 376) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF);
if (($addr = $l15 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t489;
if (($addr = $l15 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t490;
if (($addr = $l15 + 21544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t492 = ($t491 >= 1);
if ($t492) { break 2; }
break 3;
} while (false);
$l2 = ((($l15 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l33;
if (($addr = $l0 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t493 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t493;
$l36 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t494 = ($l21 === 0);
if ($t494) { break 2; }
do {
do {
$t495 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t495;
$t496 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? (((($l30 >> 56) & 255)) & 31) : $t496;
$t497 = ($l30 === 10);
if ($t497) { break 1; }
$t498 = ($l30 !== 4);
if ($t498) { break 2; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t500 = __loadI32((($l35) ? $l26 : $t499));
$l36 = (($t500 === 1953394534)) ? $l27 : $l36;
break 2;
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t502 = F21::run(($l35) ? $l26 : $t501, 1058235, 10);
$t503 = $t502;
if ($t503) { break 1; }
F2392::run(($l15 + 624) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t504 = \ord($__bloodpdfEngineM[$addr]);
$t505 = ($t504 === 0);
if ($t505) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t506);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t507);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10768, $t508);
F65::run(($l15 + 352) & 0xFFFFFFFF, ($l15 + 10768) & 0xFFFFFFFF);
if (($addr = $l15 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t509;
if (($addr = $l15 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t510;
if (($addr = $l15 + 356) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t511;
if (($addr = $l15 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t512;
do {
if (($addr = $l15 + 10784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t514 = ($t513 < 1);
if ($t514) { break 1; }
F64::run(($l15 + 10768) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21512, $l30);
__storeI32($l15 + 21508, $l35);
__storeI32($l15 + 21504, $l20);
__storeI64($l15 + 21520, $l22);
F670::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 21504) & 0xFFFFFFFF);
if (($addr = $l15 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t515;
if (($addr = $l15 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t516;
if (($addr = $l15 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t517;
if (($addr = $l15 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t518;
do {
$t519 = ($l22 < 1);
if ($t519) { break 1; }
F64::run(($l15 + 21504) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 21532, $l20);
__storeI64($l15 + 21544, $l30);
__storeI64($l15 + 21536, $l29);
__storeI32($l15 + 21528, $l35);
do {
$l20 = (int)(($l30 < -6917529027641081856));
$t520 = ((($l20) ? (((($l30 >> 56) & 255)) & 31) : $l29) !== 6);
if ($t520) { break 1; }
do {
$l35 = ($l20) ? (($l15 + 21528) & 0xFFFFFFFF) : $l35;
$t521 = F21::run($l35, 1055763, 6);
$t522 = ($t521 === 0);
if ($t522) { break 1; }
$t523 = F21::run($l35, 1059957, 6);
$t524 = $t523;
if ($t524) { break 2; }
$l36 = 1;
$t525 = ($l30 < 1);
if ($t525) { break 3; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 3;
} while (false);
$l36 = 0;
$t526 = ($l30 < 1);
if ($t526) { break 2; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 2;
} while (false);
$t527 = F66::run(($l15 + 21528) & 0xFFFFFFFF, 1239240);
$l35 = $t527;
do {
$t528 = ($l30 < 1);
if ($t528) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l36 = ($l35 & 1) ? 2 : $l36;
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t529;
$l35 = (int)(($l22 === 0));
$t530 = $l35;
if ($t530) { break 10; }
$l26 = (($l24 === 0)) ? 1298688 : $l12;
if (($addr = $l0 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t531;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = ($l35) ? 1298688 : $t532;
if (($addr = $l14 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t533 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t533;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t534 = ($l24 === 0);
if ($t534) { break 1; }
F1256::run(($l15 + 312) & 0xFFFFFFFF, $l26);
if (($addr = $l15 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t535;
if (($addr = $l15 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t536;
$t537 = !(($l30 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t537) { break 7; }
do {
$t538 = F1257::run($l26, $l30, $l21);
$l27 = $t538 & 255;
$t539 = ($l27 === 0);
if ($t539) { break 1; }
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, $l26, $l30, $l21, 0, $l31, $l36, $l44);
do {
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t540 = \ord($__bloodpdfEngineM[$addr]);
$t541 = ($t540 !== 1);
if ($t541) { break 1; }
if (($addr = $l15 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10792, $t542);
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t543);
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t544);
__storeI328($l15 + 10768, 1);
break 6;
} while (false);
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244976, 0, 0, $l27, $l31, $l36, $l44);
do {
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t545 = \ord($__bloodpdfEngineM[$addr]);
$t546 = ($t545 !== 1);
if ($t546) { break 1; }
if (($addr = $l15 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10792, $t547);
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t548);
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t549);
__storeI328($l15 + 10768, 1);
break 6;
} while (false);
$t550 = ($l27 !== 2);
if ($t550) { break 3; }
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244976, 0, 0, 3, $l31, $l36, $l44);
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t551 = \ord($__bloodpdfEngineM[$addr]);
$t552 = ($t551 !== 1);
if ($t552) { break 3; }
if (($addr = $l15 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10792, $t553);
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t554);
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t555);
__storeI328($l15 + 10768, 1);
break 5;
} while (false);
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, $l26, $l30, $l21, 0, $l31, $l36, $l44);
do {
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t556 = \ord($__bloodpdfEngineM[$addr]);
$t557 = ($t556 !== 1);
if ($t557) { break 1; }
if (($addr = $l15 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10792, $t558);
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t559);
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t560);
break 5;
} while (false);
F288::run(($l15 + 288) & 0xFFFFFFFF, $l26);
__storeI32($l15 + 21532, 0);
if (($addr = $l15 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t561;
__storeI64($l15 + 21544, $l21);
if (($addr = $l15 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t562;
__storeI64($l15 + 21536, $l30);
if (($addr = $l15 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t563;
__storeI32($l15 + 21528, $l27);
do {
do {
do {
$t564 = F383::run(1220720, ($l15 + 21528) & 0xFFFFFFFF);
$t565 = (($t564 & 1) === 0);
if ($t565) { break 1; }
$t566 = F289::run(($l15 + 21528) & 0xFFFFFFFF);
$t567 = (($t566 & 1) === 0);
if ($t567) { break 2; }
$l27 = 1;
$t568 = ($l21 < 1);
if ($t568) { break 3; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 3;
} while (false);
$t569 = ($l21 < 1);
if ($t569) { break 9; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 9;
} while (false);
do {
do {
do {
$t570 = F290::run(($l15 + 21528) & 0xFFFFFFFF);
$t571 = $t570 & 1;
if ($t571) { break 1; }
$l12 = (int)(($l21 < -6917529027641081856));
$l27 = ($l12) ? (($l15 + 21528) & 0xFFFFFFFF) : $l27;
$l30 = ($l12) ? (((($l21 >> 56) & 255)) & 31) : $l30;
$t572 = ($l30 === 12);
if ($t572) { break 2; }
$l12 = 1;
$t573 = ($l30 !== 6);
if ($t573) { break 3; }
$t574 = F21::run($l27, 1055564, 6);
$t575 = $t574;
if ($t575) { break 3; }
$t576 = ($l21 < 1);
if ($t576) { break 9; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 9;
} while (false);
$t577 = ($l21 < 1);
if ($t577) { break 8; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 8;
} while (false);
$t578 = F21::run($l27, 1052484, 12);
$l12 = (int)(($t578 !== 0));
} while (false);
do {
$t579 = ($l21 < 1);
if ($t579) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l27 = 3;
$t580 = ($l12 === 0);
if ($t580) { break 6; }
} while (false);
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244976, 0, 0, $l27, $l31, $l36, $l44);
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t581 = \ord($__bloodpdfEngineM[$addr]);
$t582 = ($t581 !== 1);
if ($t582) { break 5; }
if (($addr = $l15 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10792, $t583);
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t584);
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t585);
break 4;
} while (false);
F1260::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244976, 0, 0, 3, $l31, $l36, $l44);
if (($addr = $l15 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t586 = \ord($__bloodpdfEngineM[$addr]);
$t587 = ($t586 !== 1);
if ($t587) { break 2; }
if (($addr = $l15 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10792, $t588);
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10784, $t589);
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10776, $t590);
break 3;
} while (false);
$t591 = $l2 & 1;
if ($t591) { break 5; }
break 4;
} while (false);
F1260::run(($l15 + 10768) & 0xFFFFFFFF, $l35, $l22, 1244976, 0, 0, 0, $l31, $l36, $l44);
if (($addr = $l15 + 10768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t592 = \ord($__bloodpdfEngineM[$addr]);
$t593 = ($t592 !== 1);
if ($t593) { break 15; }
} while (false);
if (($addr = $l15 + 10776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t594;
if (($addr = $l15 + 10784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t595;
if (($addr = $l15 + 10792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t596;
break 16;
} while (false);
$t597 = $l2 & 1;
if ($t597) { break 2; }
} while (false);
__storeI328($l15 + 10768, 0);
break 12;
} while (false);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l26 = ($l26 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l44 = \unpack('e', \pack('q', $l22))[1];
$l31 = (($l30 !== 1)) ? $l31 : ((($l44 >= (1.0))) ? ((($l44 <= (1000.0))) ? ((($l44 != $l44)) ? 0 : (__sat_u32((__fmin((__fmax($l44, (0.0))), (65535.0)))))) : $l31) : $l31);
break 2;
} while (false);
$l31 = 700;
$t598 = ($l30 < 1);
if ($t598) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(438312298, 754);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 746);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 719);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t599;
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t600;
} while (false);
$l45 = 0.5;
$t601 = F2397::run((($l24 === 0)) ? 1298688 : $l12, $l24);
$l46 = ($t601 & 1) ? (0.6) : (0.5);
$l47 = 0.7;
} while (false);
$l35 = 0;
__storeI328($l15 + 10760, 0);
__storeF64($l15 + 10752, $l11);
__storeF64($l15 + 10744, $l10);
__storeF64($l15 + 10736, $l7);
__storeF64($l15 + 10728, $l43);
__storeF64($l15 + 10696, $l40);
__storeF64($l15 + 10688, $l9);
__storeF64($l15 + 10680, $l8);
__storeF64($l15 + 10672, $l6);
if (($addr = $l0 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t602;
__storeF64($l15 + 10664, $l44);
__storeF64($l15 + 10720, $l47 * $l44);
__storeF64($l15 + 10712, $l45 * $l44);
__storeF64($l15 + 10704, $l46 * $l44);
$l36 = ((($l15 + 10608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t603 = ($l21 === 0);
if ($t603) { break 1; }
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t604 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t604;
$t605 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t605;
$l24 = (\is_int($v64 = $l30 + -3) ? $v64 : __add64($l30, -3));
$t606 = !((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t606) { break 2; }
$t607 = ($l30 !== 11);
if ($t607) { break 3; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t609 = F21::run(($l31) ? $l26 : $t608, 1051716, 11);
$t610 = $t609;
if ($t610) { break 3; }
$t611 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t612 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2393::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t611, $t612, $l3, $l4, $l5, ($l15 + 10664) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI328($l15 + 10552, 0);
__storeF64($l15 + 10544, $l11);
__storeF64($l15 + 10536, $l10);
__storeF64($l15 + 10528, $l7);
__storeF64($l15 + 10488, $l40);
__storeF64($l15 + 10480, $l9);
__storeF64($l15 + 10472, $l8);
__storeF64($l15 + 10464, $l6);
__storeI64($l15 + 10432, 0);
__storeI64($l15 + 10440, 0);
__storeI64($l15 + 10448, 0);
if (($addr = $l0 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t613;
__storeF64($l15 + 10456, $l9);
__storeF64($l15 + 10512, $l47 * $l9);
__storeF64($l15 + 10504, $l45 * $l9);
__storeF64($l15 + 10496, $l46 * $l9);
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t614;
if (($addr = $l0 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t615 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l15 + 10520, ($t615) ? ($l9 * $l8) : $l8);
$l36 = ((($l15 + 10352) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t616 = ($l21 !== 0);
if ($t616) { break 1; }
do {
if (($addr = $l15 + 17488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t617 = \ord($__bloodpdfEngineM[$addr]);
$t618 = ($t617 !== 1);
if ($t618) { break 1; }
F2396::run(($l15 + 17488) & 0xFFFFFFFF);
} while (false);
$l21 = 1;
if (($addr = $l15 + 10440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t619;
if (($addr = $l15 + 10432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t620;
$l26 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t621 = !(($l21 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t621) { break 3; }
$t622 = F1653::run($l0, $l1, $l26, ($l26 + 24) & 0xFFFFFFFF, ($l15 + 10456) & 0xFFFFFFFF);
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
$l26 = ($l26 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t623 = F66::run($l26, 1240648);
$t624 = $t623 & 1;
if ($t624) { break 4; }
$t625 = F2395::run($l26);
$t626 = $t625 & 1;
if ($t626) { break 4; }
$t627 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t627;
$t628 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? (((($l30 >> 56) & 255)) & 31) : $t628;
$l24 = (\is_int($v64 = $l30 + -3) ? $v64 : __add64($l30, -3));
$t629 = !((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t629) { break 2; }
$t630 = ($l30 !== 11);
if ($t630) { break 3; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t632 = F21::run(($l31) ? $l26 : $t631, 1051716, 11);
$t633 = $t632;
if ($t633) { break 3; }
break 4;
} while (false);
if (($addr = $l15 + 10448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l35, $l30, $t634);
do {
if (($addr = $l0 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t635 = \ord($__bloodpdfEngineM[$addr]);
$t636 = ($t635 !== 6);
if ($t636) { break 1; }
$t637 = F483::run($l3, $l4, 1248048);
$t638 = (($t637 & 1) === 0);
if ($t638) { break 1; }
__storeI328($l0 + 3052, 4);
} while (false);
F1655::run($l0);
break 12;
} while (false);
do {
do {
do {
$t639 = ($l24 & 0xFFFFFFFF);
if ($t639 === 0) { break 1; } elseif ($t639 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t641 = F21::run(($l31) ? $l26 : $t640, 1055687, 3);
$t642 = $t641;
if ($t642) { break 3; }
if (($addr = $l15 + 10432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 10440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 10448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t643, $t644, $t645);
__storeI64($l15 + 10448, 0);
__storeI64($l15 + 10440, 0);
__storeI64($l15 + 10432, 0);
break 2;
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t647 = __loadI32((($l31) ? $l26 : $t646));
$t648 = ($t647 !== 1953394534);
if ($t648) { break 2; }
} while (false);
if (($addr = $l28) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10408, $t649);
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10416, $t650);
if (($addr = $l28 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10424, $t651);
if (($addr = $l0 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t652;
F994::run(($l15 + 10408) & 0xFFFFFFFF);
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t653;
if (($addr = $l0 + 3050) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l31 = $t654;
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t655;
if (($addr = $l0 + 3119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t656 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t656;
$t657 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t658 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2393::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t657, $t658, $l3, $l4, $l5, ($l15 + 10456) & 0xFFFFFFFF);
__storeF64($l0 + 2808, $l9);
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t659, $t660, $t661);
__storeI328($l0 + 3119, $l2);
__storeI32($l0 + 3028, $l27);
__storeI3216($l0 + 3050, $l31);
__storeF64($l0 + 2816, $l8);
if (($addr = $l15 + 10424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t662);
if (($addr = $l15 + 10416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t663);
if (($addr = $l15 + 10408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t664);
break 2;
} while (false);
do {
$l31 = ($l26 + 24) & 0xFFFFFFFF;
$t665 = F1393::run($l31);
$t666 = (($t665 & 1) === 0);
if ($t666) { break 1; }
F2392::run(($l15 + 10352) & 0xFFFFFFFF, $l31, $l3, $l4, $l5);
do {
if (($addr = $l15 + 10352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t667 = \ord($__bloodpdfEngineM[$addr]);
$t668 = ($t667 === 0);
if ($t668) { break 1; }
if (($addr = $l36 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10400, $t669);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10392, $t670);
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10384, $t671);
$t672 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t673 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2398::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, ($l15 + 10432) & 0xFFFFFFFF, $l26, ($l15 + 10384) & 0xFFFFFFFF, $t672, $t673, 1, ($l15 + 10456) & 0xFFFFFFFF);
if (($addr = $l15 + 10400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t675 = ($t674 < 1);
if ($t675) { break 3; }
F64::run(($l15 + 10384) & 0xFFFFFFFF);
break 3;
} while (false);
$t676 = F1653::run($l0, $l1, $l26, 1235568, ($l15 + 10456) & 0xFFFFFFFF);
break 2;
} while (false);
$t677 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t678 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2398::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, ($l15 + 10432) & 0xFFFFFFFF, $l26, $l31, $t677, $t678, 0, ($l15 + 10456) & 0xFFFFFFFF);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t679 = ($l24 & 0xFFFFFFFF);
if ($t679 === 0) { break 1; } elseif ($t679 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t681 = F21::run(($l31) ? $l26 : $t680, 1055687, 3);
$t682 = $t681;
if ($t682) { break 2; }
F2392::run(($l15 + 10608) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
$l31 = 0;
do {
do {
if (($addr = $l15 + 10608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t683 = \ord($__bloodpdfEngineM[$addr]);
$t684 = $t683;
if ($t684) { break 1; }
$l30 = 0;
$l24 = 5;
$l26 = 1051849;
$l27 = 0;
break 2;
} while (false);
if (($addr = $l36 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10600, $t685);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10592, $t686);
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10584, $t687);
F65::run(($l15 + 264) & 0xFFFFFFFF, ($l15 + 10584) & 0xFFFFFFFF);
if (($addr = $l15 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t688;
if (($addr = $l15 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t689;
if (($addr = $l15 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t690;
if (($addr = $l15 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t691 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t691;
do {
if (($addr = $l15 + 10600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t693 = ($t692 < 1);
if ($t693) { break 1; }
F64::run(($l15 + 10584) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 3968, $l30);
__storeI32($l15 + 3964, $l26);
__storeI32($l15 + 3960, $l27);
__storeI64($l15 + 3976, $l22);
F670::run(($l15 + 240) & 0xFFFFFFFF, ($l15 + 3960) & 0xFFFFFFFF);
if (($addr = $l15 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t694;
if (($addr = $l15 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t695;
if (($addr = $l15 + 244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t696;
if (($addr = $l15 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t697;
$t698 = ($l22 < 1);
if ($t698) { break 1; }
F64::run(($l15 + 3960) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 10564, $l27);
__storeI32($l15 + 10560, $l26);
__storeI64($l15 + 10576, $l30);
__storeI64($l15 + 10568, $l24);
do {
$l27 = (int)(($l30 < -6917529027641081856));
$l24 = __add64((($l27) ? (((($l30 >> 56) & 255)) & 31) : $l24), -5);
$t699 = ((2 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t699) { break 1; }
do {
do {
do {
do {
$t700 = ($l24 & 0xFFFFFFFF);
if ($t700 === 0) { break 3; } elseif ($t700 === 1) { break 2; } elseif ($t700 === 2) { break 1; } else { break 3; }
} while (false);
do {
$l26 = ($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26;
$t701 = F21::run($l26, 1055786, 7);
$t702 = ($t701 === 0);
if ($t702) { break 1; }
$t703 = F21::run($l26, 1051369, 7);
$t704 = $t703;
if ($t704) { break 5; }
break 4;
} while (false);
do {
$t705 = ($l30 < 1);
if ($t705) { break 1; }
F64::run(($l15 + 10560) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 3050, 257);
__storeI64($l0 + 2816, 4608533498688228557);
break 6;
} while (false);
$t706 = F21::run(($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26, 1050758, 6);
$l31 = (int)(($t706 === 0));
break 3;
} while (false);
$t707 = F21::run(($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26, 1051849, 5);
$t708 = $t707;
if ($t708) { break 2; }
} while (false);
do {
$t709 = ($l30 < 1);
if ($t709) { break 1; }
F64::run(($l15 + 10560) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3050, $l42);
__storeF64($l0 + 2816, $l41);
if (($addr = $l1 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t710 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3051, $t710);
break 3;
} while (false);
do {
$t711 = ($l30 < 1);
if ($t711) { break 1; }
F64::run(($l15 + 10560) & 0xFFFFFFFF);
} while (false);
$t712 = ($l31 === 0);
if ($t712) { break 2; }
do {
if (($addr = $l15 + 17488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t713 = \ord($__bloodpdfEngineM[$addr]);
$t714 = ($t713 === 0);
if ($t714) { break 1; }
if (($addr = $l15 + 20312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2816, $t715);
if (($addr = $l15 + 20546) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t716 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 3050, $t716);
break 3;
} while (false);
__storeI328($l0 + 3050, $l42);
__storeF64($l0 + 2816, $l41);
if (($addr = $l1 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t717 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3051, $t717);
break 2;
} while (false);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t719 = __loadI32((($l31) ? $l26 : $t718));
$t720 = ($t719 !== 1953394534);
if ($t720) { break 1; }
if (($addr = $l28) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10640, $t721);
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t722 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10648, $t722);
if (($addr = $l28 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 10656, $t723);
if (($addr = $l0 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t724;
F994::run(($l15 + 10640) & 0xFFFFFFFF);
if (($addr = $l0 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l31 = $t725;
if (($addr = $l0 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t726 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t726;
if (($addr = $l0 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t727 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t727;
$t728 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t729 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2393::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l33, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t728, $t729, $l3, $l4, $l5, ($l15 + 10664) & 0xFFFFFFFF);
__storeF64($l0 + 2808, $l44);
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t731 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t732 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t730, $t731, $t732);
__storeI328($l0 + 3101, $l2);
__storeI328($l0 + 3049, $l27);
__storeI3216($l0 + 3012, $l31);
if (($addr = $l15 + 10656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t733);
if (($addr = $l15 + 10648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t734);
if (($addr = $l15 + 10640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t735);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F2392::run(($l15 + 14216) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
do {
do {
if (($addr = $l15 + 14216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t736 = \ord($__bloodpdfEngineM[$addr]);
$t737 = $t736;
if ($t737) { break 1; }
$l30 = 0;
$l24 = 5;
$l36 = 0;
$l31 = 1051849;
break 2;
} while (false);
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t738 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 14208, $t738);
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 14200, $t739);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t740 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 14192, $t740);
F65::run(($l15 + 504) & 0xFFFFFFFF, ($l15 + 14192) & 0xFFFFFFFF);
if (($addr = $l15 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t741;
if (($addr = $l15 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t742;
if (($addr = $l15 + 508) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t743;
if (($addr = $l15 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t744;
do {
if (($addr = $l15 + 14208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t745 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t746 = ($t745 < 1);
if ($t746) { break 1; }
F64::run(($l15 + 14192) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 7152, $l30);
__storeI32($l15 + 7148, $l31);
__storeI32($l15 + 7144, $l36);
__storeI64($l15 + 7160, $l22);
F670::run(($l15 + 480) & 0xFFFFFFFF, ($l15 + 7144) & 0xFFFFFFFF);
if (($addr = $l15 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t747 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t747;
if (($addr = $l15 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t748 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t748;
if (($addr = $l15 + 484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t749;
if (($addr = $l15 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t750;
$t751 = ($l22 < 1);
if ($t751) { break 1; }
F64::run(($l15 + 7144) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 14172, $l36);
__storeI64($l15 + 14184, $l30);
__storeI64($l15 + 14176, $l24);
__storeI32($l15 + 14168, $l31);
do {
do {
$l36 = (int)(($l30 < -6917529027641081856));
$l24 = __add64((($l36) ? (((($l30 >> 56) & 255)) & 31) : $l24), -5);
$t752 = ((7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t752) { break 1; }
$l31 = ($l36) ? (($l15 + 14168) & 0xFFFFFFFF) : $l31;
do {
do {
do {
do {
do {
$t753 = ($l24 & 0xFFFFFFFF);
if ($t753 === 0) { break 3; } elseif ($t753 === 1) { break 1; } elseif ($t753 === 2) { break 2; } elseif ($t753 === 3) { break 6; } elseif ($t753 === 4) { break 6; } elseif ($t753 === 5) { break 6; } elseif ($t753 === 6) { break 6; } elseif ($t753 === 7) { break 5; } else { break 3; }
} while (false);
do {
$t754 = F21::run($l31, 1050758, 6);
$t755 = $t754;
if ($t755) { break 1; }
F2399::run(($l15 + 17488) & 0xFFFFFFFF, $l1, $l18, $l25, ($l15 + 17384) & 0xFFFFFFFF);
} while (false);
$t756 = __loadI6432U((($l31 + 2) & 0xFFFFFFFF));
$t757 = __loadI6432U($l31);
$t758 = ((($t756 << (32 & 63)) | $t757) === 8390880614927459698);
if ($t758) { break 3; }
break 5;
} while (false);
$t759 = __loadI6432U((($l31 + 3) & 0xFFFFFFFF));
$t760 = __loadI6432U($l31);
$l24 = ($t759 << (32 & 63)) | $t760;
$t761 = ($l24 === 7809639177727340137);
if ($t761) { break 2; }
$t762 = ($l24 === 8388361560772865641);
if ($t762) { break 2; }
break 4;
} while (false);
$t763 = __loadI6432U((($l31 + 1) & 0xFFFFFFFF));
$t764 = __loadI6432U($l31);
$t765 = ((($t763 << (32 & 63)) | $t764) !== 8387236799033077365);
if ($t765) { break 3; }
} while (false);
F2400::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, ($l15 + 14168) & 0xFFFFFFFF);
$t766 = ($l30 < 1);
if ($t766) { break 4; }
F64::run(($l15 + 14168) & 0xFFFFFFFF);
break 4;
} while (false);
$t767 = F21::run($l31, 1053468, 12);
$t768 = ($t767 === 0);
if ($t768) { break 2; }
} while (false);
$t769 = ($l30 < 1);
if ($t769) { break 2; }
F64::run(($l15 + 14168) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t770 = ($l30 < 1);
if ($t770) { break 1; }
F64::run(($l15 + 14168) & 0xFFFFFFFF);
} while (false);
$t771 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t772 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2401::run(($l15 + 11040) & 0xFFFFFFFF, $l1, $l34, $l25, $l6, $l7, $l8, $l9, 0, $t771, $t772);
__copy($__bloodpdfEngineM, $l39, ($l15 + 11040) & 0xFFFFFFFF, 3128);
__storeI328($l15 + 4008, 1);
__copy($__bloodpdfEngineM, $l17, ($l15 + 624) & 0xFFFFFFFF, 3135);
F2400::run($l0, $l1, ($l15 + 4008) & 0xFFFFFFFF, 1235592);
F2396::run(($l15 + 4008) & 0xFFFFFFFF);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l15 + 21552) & 0xFFFFFFFF;
return $l13;
}
}
