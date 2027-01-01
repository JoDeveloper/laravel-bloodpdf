<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F456 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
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
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l30 = ($__bloodpdfEngineG0 - 14992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l30;
__fill($__bloodpdfEngineM, ($l30 + 10464) & 0xFFFFFFFF, 0, 40);
__storeI64($l30 + 10544, 0);
__storeI64($l30 + 10536, 0);
__storeI64($l30 + 10528, 0);
$l31 = (($l3 < (1.0))) ? (1.0) : ((($l3 != $l3)) ? (1.0) : $l3);
$l32 = (($l2 < (1.0))) ? (1.0) : ((($l2 != $l2)) ? (1.0) : $l2);
$l33 = \unpack('q', \pack('e', $l5))[1];
$l34 = \unpack('q', \pack('e', $l4))[1];
$l35 = ($l19 & 0xFFFFFFFF);
$l36 = ($l30 + 10472) & 0xFFFFFFFF;
if (($addr = $l1 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t0;
$l38 = 0;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = __mul32((($l39 & 0xFFFFFFFF)), 608);
$l41 = $l39;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l37 === $l41);
if ($t1) { break 2; }
do {
do {
if (($addr = $l1 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = ($t2 + $l40) & 0xFFFFFFFF;
$l43 = ($l42 + 232) & 0xFFFFFFFF;
if (($addr = $l43) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t3;
$t4 = ($l39 === 0);
if ($t4) { break 1; }
$l44 = ($l42 + 224) & 0xFFFFFFFF;
if (($addr = $l44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1578::run(($l30 + 10864) & 0xFFFFFFFF, $t5, $l39);
do {
if (($addr = $l30 + 10464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
F1579::run(($l30 + 10464) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l30 + 10464) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l30 + 104) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF, 40);
F1580::run(($l30 + 104) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF);
do {
do {
if (($addr = $l30 + 104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l45 = $t8;
$t9 = ($l45 === 0);
if ($t9) { break 1; }
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t10;
__storeI64($l36, 0);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t11;
__storeI64($l36 + 8, 0);
if (($addr = $l36 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t12;
__storeI64($l36 + 16, 0);
__storeI64($l30 + 10520, $l47);
__storeI64($l30 + 10512, $l46);
__storeI64($l30 + 10504, $l39);
if (($addr = $l30 + 10496) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = F1581::run(($l30 + 10504) & 0xFFFFFFFF, $t13, $l20, $l21, $l22, $l23, $l24, $l25);
$l39 = $t14;
do {
if (($addr = $l30 + 10520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l30 + 10504) & 0xFFFFFFFF);
} while (false);
$l46 = (($l39 >> 32) & 4294967295);
$l43 = ((($l39 & 255) === 1)) ? (((($l46 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? (($l46 & 0xFFFFFFFF)) : 4294967295) : 4294967295;
$l46 = 0;
$l44 = 0;
$l48 = 1097352;
$l39 = 0;
break 2;
} while (false);
if (($addr = $l44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l43) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t18;
F1583::run(($l30 + 56) & 0xFFFFFFFF, (($l39 === 0)) ? 1298688 : $t17, $l39, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
$l43 = 4294967295;
if (($addr = $l30 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t19;
if (($addr = $l30 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t20;
if (($addr = $l30 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t21;
if (($addr = $l30 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t22;
} while (false);
__storeI64($l30 + 10456, $l39);
__storeI64($l30 + 10448, $l46);
__storeI32($l30 + 10444, $l44);
__storeI32($l30 + 10440, $l48);
$t23 = ($l45 === 0);
if ($t23) { break 2; }
$t24 = ($l43 !== 4294967295);
if ($t24) { break 2; }
$t25 = ($l39 < 1);
if ($t25) { break 1; }
F64::run(($l30 + 10440) & 0xFFFFFFFF);
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l40 = ($l40 + 608) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l49 = $l4;
do {
if (($addr = $l1 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t26;
$t27 = ($l4 < $l3);
if ($t27) { break 1; }
$l49 = $l4;
$t28 = ($l3 != $l3);
if ($t28) { break 1; }
$l49 = $l3;
$t29 = ($l4 != $l3);
if ($t29) { break 1; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | $l34)))[1];
} while (false);
if (($addr = $l42 + 594) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t30;
$l2 = $l3 + $l32;
$t31 = ($l2 > $l5);
if ($t31) { break 2; }
$t32 = ($l5 != $l5);
if ($t32) { break 2; }
$l50 = $l5;
$t33 = ($l2 != $l5);
if ($t33) { break 3; }
$l50 = \unpack('e', \pack('q', ($l33 & (\unpack('q', \pack('e', $l2))[1]))))[1];
break 3;
} while (false);
$l43 = ($l30 + 14168) & 0xFFFFFFFF;
$l48 = ((($l30 + 14088) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l51 = ((($l30 + 10552) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l35 = ($l30 + 14304) & 0xFFFFFFFF;
$l52 = ($l30 + 14280) & 0xFFFFFFFF;
$l53 = ((($l30 + 14784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ($l30 + 12096) & 0xFFFFFFFF;
$l45 = ($l30 + 11944) & 0xFFFFFFFF;
$l20 = ($l30 + 10720) & 0xFFFFFFFF;
$l54 = ((($l30 + 14912) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ($l30 + 13898) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t34 = ($l25 === $l38);
if ($t34) { break 1; }
if (($addr = $l30 + 10528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t35;
$l42 = ($l40 + (__mul32((($l25 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
if (($addr = $l42 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t36;
$t37 = !(($l39 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t37) { break 2; }
if (($addr = $l1 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t38;
if (($addr = $l42 + 153) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t39;
$l56 = (int)(($l44 < 2));
do {
do {
if (($addr = $l42 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = $t40;
if ($t41) { break 1; }
if (($addr = $l42 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t42;
break 2;
} while (false);
$t43 = __loadF64((($l42 + (($l56) ? 16 : 24)) & 0xFFFFFFFF));
$l2 = $t43;
$t44 = ($l44 === 4);
if ($t44) { break 1; }
$l41 = 0;
__storeI64($l30 + 10880, 0);
__storeI64($l30 + 10872, 0);
__storeI64($l30 + 10864, 0);
$l57 = 0;
__storeI328($l30 + 14090, 0);
__storeI3216($l30 + 14088, 0);
$l58 = (((($l38 === 0)) ? 1298688 : $l40) + 153) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = ($l58 + (__mul32((($l41 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = $l36;
$t45 = ($l38 === $l41);
if ($t45) { break 2; }
$l36 = ($l40 + 160) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
if (($addr = $l40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = ($t46 !== $l44);
if ($t47) { continue 1; }
break;
}
$l40 = ($l40 + 4294967143) & 0xFFFFFFFF;
if (($addr = $l40 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t48;
$t49 = !(($l46 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t49) { break 6; }
$l36 = ($l46 & 0xFFFFFFFF);
if (($addr = $l40 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
__storeI328((((($l30 + 14088) & 0xFFFFFFFF) + $l36) & 0xFFFFFFFF), $t50);
if (($addr = $l40 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($l30 + 10864) & 0xFFFFFFFF) + (($l36 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t51);
$l57 = ((int)(($l46 === 1))) | $l57;
continue 2;
} while (false);
break;
}
do {
do {
do {
$t52 = (($l57 & 1) === 0);
if ($t52) { break 1; }
if (($addr = $l30 + 10872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t53;
do {
do {
if (($addr = $l30 + 14089) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = ($t54 === 1);
if ($t55) { break 1; }
$l3 = $l5;
break 2;
} while (false);
do {
if (($addr = $l30 + 10864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t56;
if (($addr = $l30 + 14088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$l40 = $t57;
$l4 = ($l40) ? (0.0) : $l49;
if (($addr = $l30 + 10880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t58;
if (($addr = $l30 + 14090) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t59;
$l3 = ($l36) ? (0.0) : $l59;
$t60 = ($l4 > $l3);
if ($t60) { break 1; }
$t61 = ($l3 != $l3);
if ($t61) { break 1; }
do {
$t62 = ($l4 == $l3);
if ($t62) { break 1; }
$l4 = $l3;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
do {
$l49 = ($l40) ? $l49 : (0.0);
$l3 = ($l36) ? $l59 : (0.0);
$t63 = ($l49 > $l3);
if ($t63) { break 1; }
$t64 = ($l3 != $l3);
if ($t64) { break 1; }
do {
$t65 = ($l49 == $l3);
if ($t65) { break 1; }
$l49 = $l3;
break 2;
} while (false);
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
} while (false);
$l3 = $l2;
do {
$l49 = $l5 + ($l49 + $l49);
$t66 = (((int)(($l49 > (0.0)))) === 0);
if ($t66) { break 1; }
$l3 = __fdiv(($l2 * $l5), $l49);
} while (false);
do {
$l5 = $l2 - ($l4 + $l4);
$t67 = ($l3 < $l5);
if ($t67) { break 1; }
$t68 = ($l5 != $l5);
if ($t68) { break 1; }
do {
$t69 = ($l3 == $l5);
if ($t69) { break 1; }
$l3 = $l5;
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
do {
$t70 = (((int)(($l3 >= (0.0)))) === 0);
if ($t70) { break 1; }
$t71 = ($l3 != (0.0));
if ($t71) { break 2; }
} while (false);
$l3 = 0.0;
} while (false);
do {
if (($addr = $l42 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 !== 1);
if ($t73) { break 1; }
$l2 = $l3;
break 5;
} while (false);
$l3 = $l2 - $l3;
$l2 = 0.0;
$l3 = $l3 * (0.5);
$t74 = (((int)(($l3 >= (0.0)))) === 0);
if ($t74) { break 4; }
$l2 = $l3;
$t75 = ($l3 == (0.0));
if ($t75) { break 2; }
break 4;
} while (false);
if (($addr = $l42 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = (\is_int($v64 = 2 - $t76) ? $v64 : __sub64(2, $t76));
$t77 = !(($l41 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t77) { break 7; }
$l40 = ($l41 & 0xFFFFFFFF);
$t78 = __loadI328U((((($l30 + 14088) & 0xFFFFFFFF) + $l40) & 0xFFFFFFFF));
$t79 = $t78;
if ($t79) { break 2; }
$t80 = __loadF64((((($l30 + 10864) & 0xFFFFFFFF) + (($l40 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $l2 - $t80;
$l2 = 0.0;
$t81 = (((int)(($l3 >= (0.0)))) === 0);
if ($t81) { break 3; }
$l2 = $l3;
$t82 = ($l3 != (0.0));
if ($t82) { break 3; }
} while (false);
$l2 = 0.0;
break 2;
} while (false);
do {
if (($addr = $l30 + 10864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l30 + 10880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t83 + $t84;
$t85 = (((int)(($l3 > (0.0)))) === 0);
if ($t85) { break 1; }
if (($addr = $l42 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = __fdiv(($l2 * $t86), $l3);
break 2;
} while (false);
$l2 = $l2 * (0.5);
} while (false);
$l36 = ($l55 + (__mul32((($l39 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
if (($addr = $l42 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t87;
if (($addr = $l42 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t88;
if (($addr = $l42 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l60 = $t89;
if (($addr = $l42 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 598) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$l40 = $t92;
$t93 = F1584::run(($l36 + 320) & 0xFFFFFFFF, ($l36 + 368) & 0xFFFFFFFF, ($l36 + 392) & 0xFFFFFFFF, $l49, ((($l56) ? $l2 : $l49) - $l5) - $l60, $t90 + $t91, $l40);
$l3 = $t93;
if (($addr = $l42 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t94;
$l56 = $l44 & 254;
if (($addr = $l42 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t95;
if (($addr = $l42 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t96;
if (($addr = $l42 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t99 = F1584::run(($l36 + 344) & 0xFFFFFFFF, ($l36 + 416) & 0xFFFFFFFF, ($l36 + 440) & 0xFFFFFFFF, $l59, (((($l56 === 2)) ? $l2 : $l59) - $l4) - $l32, $t97 + $t98, $l40);
$l2 = $t99;
if (($addr = $l36 + 594) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$l40 = $t100;
do {
do {
$t101 = ($l44 !== 2);
if ($t101) { break 1; }
$l55 = (int)((($l40 & 11) === 0));
$l44 = 1;
break 2;
} while (false);
do {
$t102 = $l44;
if ($t102) { break 1; }
$l55 = 1;
break 7;
} while (false);
$l55 = (int)((($l40 & 11) === 0));
$t103 = ($l44 <= 1);
if ($t103) { break 6; }
$l40 = $l40 & 255;
$l44 = ((int)(($l40 === 0))) | ((int)(($l40 === 5)));
} while (false);
$l49 = $l49 - $l3;
$t104 = __loadI328U((($l36 + 40) & 0xFFFFFFFF));
$l40 = $t104;
do {
do {
do {
$t105 = __loadI328U((($l36 + 88) & 0xFFFFFFFF));
$t106 = $t105;
if ($t106) { break 1; }
$t107 = $l40 & 255;
if ($t107) { break 2; }
$l5 = $l49 * (0.5);
break 3;
} while (false);
$t108 = ($l44 ^ 1) | ((int)((($l40 & 255) === 0)));
if ($t108) { break 2; }
} while (false);
$l5 = $l49 - $l60;
} while (false);
$t109 = ($l56 !== 2);
if ($t109) { break 6; }
if (($addr = $l42 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 + ((((($l59 - $l2) - $l4) - $l32) * (__u64tof($t110))) * (0.5));
break 7;
} while (false);
if (($addr = $l30 + 10528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l30 + 10544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1585::run($t111, $l38, $t112);
do {
if (($addr = $l30 + 10464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
$t114 = ($t113 !== 1);
if ($t114) { break 1; }
F1579::run(($l30 + 10464) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l30 + 14992) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1378629295, 410);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1130382839, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1130382839, 158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l42 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $l5 + ((((($l49 - $l3) - $l5) - $l60) * (__u64tof($t115))) * (0.5));
} while (false);
$l49 = $l59 - $l2;
$t116 = __loadI328U((($l36 + 64) & 0xFFFFFFFF));
$l40 = $t116;
do {
do {
$t117 = __loadI328U((($l36 + 16) & 0xFFFFFFFF));
$t118 = $t117;
if ($t118) { break 1; }
$t119 = $l40 & 255;
if ($t119) { break 2; }
$l4 = $l49 * (0.5);
break 3;
} while (false);
$t120 = ($l55 ^ 1) | ((int)((($l40 & 255) === 0)));
if ($t120) { break 2; }
} while (false);
$l4 = $l49 - $l32;
} while (false);
__storeF64($l30 + 10408, $l2);
if (($addr = $l42 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $l4 + $t121;
__storeF64($l30 + 10392, $l32);
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l60 = $l5 + $t122;
__storeF64($l30 + 10384, $l60);
__storeF64($l30 + 10400, $l3);
do {
$t123 = (((int)(($l3 > (0.0)))) === 0);
if ($t123) { break 1; }
$t124 = (((int)(($l2 > (0.0)))) === 0);
if ($t124) { break 1; }
F1549::run(($l30 + 14056) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF);
if (($addr = $l30 + 14072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t125;
if (($addr = $l30 + 14080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t126;
F1550::run(($l30 + 13992) & 0xFFFFFFFF, ($l36 + 96) & 0xFFFFFFFF, $l4, $l49);
do {
$t127 = __loadI328U((($l36 + 593) & 0xFFFFFFFF));
$t128 = ($t127 === 0);
if ($t128) { break 1; }
if (($addr = $l36 + 590) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1553::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, $t129);
} while (false);
$l56 = ((int)(($l4 > (0.0)))) & ((int)(($l49 > (0.0))));
$l59 = ($l4 + $l4) * $l49;
if (($addr = $l36 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t130;
$l39 = (\is_int($v64 = $l47 + -1) ? $v64 : __add64($l47, -1));
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t131 = ($l47 === $l41);
if ($t131) { break 1; }
$l46 = (\is_int($v64 = $l39 - $l41) ? $v64 : __sub64($l39, $l41));
$t132 = (($l39 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t132) { break 2; }
do {
if (($addr = $l36 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t133 + (__mul32((($l46 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
if (($addr = $l40 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t134;
$t135 = (($l46 & 255) !== 1);
if ($t135) { break 1; }
F842::run(($l30 + 10864) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l45, ($l40 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l24, ($l40 + 360) & 0xFFFFFFFF, 48);
if (($addr = $l40 + 432) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l44 = $t136;
$t137 = __loadI328U((($l40 + 434) & 0xFFFFFFFF));
__storeI328($l22, $t137);
__storeI3216($l30 + 13896, $l44);
F1106::run(($l30 + 14784) & 0xFFFFFFFF, (((($l46 >> 32) & 4294967295)) & 0xFFFFFFFF), $l45, $l3, $l2, $l16, $l17);
do {
if (($addr = $l30 + 14784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$t139 = ($t138 === 0);
if ($t139) { break 1; }
F481::run(($l30 + 14088) & 0xFFFFFFFF);
$t140 = F74::run($l52, 48, 3105222937);
__copy($__bloodpdfEngineM, $t140, $l53, 48);
$t141 = F74::run($l35, 4, 3105222937);
__storeI32($t141, 0);
F1543::run($l0, ($l30 + 14088) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF);
F1586::run(($l30 + 14088) & 0xFFFFFFFF);
} while (false);
F865::run(($l30 + 10864) & 0xFFFFFFFF);
break 6;
} while (false);
$t142 = __loadI64((($l40 + 456) & 0xFFFFFFFF));
$l46 = $t142;
$t143 = __loadI64((($l40 + 448) & 0xFFFFFFFF));
$t144 = (((($l46 < -6917529027641081856)) ? (((($l46 >> 56) & 255)) & 31) : $t143) === 0);
if ($t144) { break 5; }
__storeI64($l48, 0);
__storeI64($l48 + 8, 0);
__storeI64($l43, 0);
__storeI64($l43 + 8, 0);
__storeI328($l43 + 16, 0);
__storeI64($l30 + 14128, 4618441417868443648);
__storeI64($l30 + 14120, 4622945017495814144);
__storeI64($l30 + 14112, 4650616558573448069);
__storeI64($l30 + 14104, 4648447354073241354);
__storeI64($l30 + 14096, 4622945017495814144);
__storeI64($l30 + 14088, 4622945017495814144);
__storeI64($l30 + 14160, 4624971637328130867);
__storeI64($l30 + 14152, 4624971637328130867);
$l40 = ($l40 + 440) & 0xFFFFFFFF;
if (($addr = $l36 + 586) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1060::run(($l30 + 14912) & 0xFFFFFFFF, $l40, $t145, ($l30 + 14088) & 0xFFFFFFFF);
do {
if (($addr = $l30 + 14912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$t147 = ($t146 === 0);
if ($t147) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + 14840) & 0xFFFFFFFF, $l54, 72);
if (($addr = $l30 + 14906) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$t149 = ((int)(($t148 !== 0))) & $l56;
if ($t149) { break 4; }
if (($addr = $l30 + 14864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = __fdiv(($t150 * (3.141592653589793)), (180.0));
$t151 = F219::run($l5);
$t152 = F218::run($l5);
$l5 = ($l4 * (\abs($t151))) + ($l49 * (\abs($t152)));
break 5;
} while (false);
__storeI64($l48, 0);
__storeI64($l48 + 8, 0);
__storeI64($l43, 0);
__storeI64($l43 + 8, 0);
__storeI328($l43 + 16, 0);
__storeI64($l30 + 14128, 4618441417868443648);
__storeI64($l30 + 14120, 4622945017495814144);
__storeI64($l30 + 14112, 4650616558573448069);
__storeI64($l30 + 14104, 4648447354073241354);
__storeI64($l30 + 14096, 4622945017495814144);
__storeI64($l30 + 14088, 4622945017495814144);
__storeI64($l30 + 14160, 4624971637328130867);
__storeI64($l30 + 14152, 4624971637328130867);
F1059::run(($l30 + 10552) & 0xFFFFFFFF, $l40, 4278190080, ($l30 + 14088) & 0xFFFFFFFF);
if (($addr = $l30 + 10552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$t154 = ($t153 === 0);
if ($t154) { break 5; }
F1556::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, $l51);
break 5;
} while (false);
__storeI328($l30 + 14088, 0);
F1587::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l36 + 488) & 0xFFFFFFFF, ($l36 + 536) & 0xFFFFFFFF, ($l36 + 504) & 0xFFFFFFFF, ($l36 + 520) & 0xFFFFFFFF, 0, ($l30 + 14088) & 0xFFFFFFFF);
break 6;
} while (false);
F45::run(783496810, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t155 = F911::run($l4, $l49);
$l5 = __fdiv($l59, $t155);
} while (false);
F914::run(($l30 + 14840) & 0xFFFFFFFF, $l5);
__copy($__bloodpdfEngineM, $l20, ($l30 + 14840) & 0xFFFFFFFF, 72);
__copy($__bloodpdfEngineM, ($l30 + 10792) & 0xFFFFFFFF, $l20, 72);
F1555::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l30 + 10792) & 0xFFFFFFFF);
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
continue 1;
}
} while (false);
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
do {
if (($addr = $l42 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t156;
$t157 = ($l40 === 4294967295);
if ($t157) { break 1; }
$t158 = !(($l40 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t158) { break 1; }
$l5 = 0.0;
do {
if (($addr = $l42 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 - $t159) - $t160;
$t161 = (((int)(($l3 >= (0.0)))) === 0);
if ($t161) { break 1; }
$l5 = $l3;
$t162 = ($l3 != (0.0));
if ($t162) { break 1; }
$l5 = 0.0;
} while (false);
do {
do {
if (($addr = $l42 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l2 - $t163) - $t164;
$t165 = (((int)(($l2 >= (0.0)))) === 0);
if ($t165) { break 1; }
$t166 = ($l2 != (0.0));
if ($t166) { break 2; }
} while (false);
$l2 = 0.0;
} while (false);
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t167;
if (($addr = $l28 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t168;
F109::run(($l30 + 10280) & 0xFFFFFFFF, ($l18 + ((($l40 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l28, $l29);
if (($addr = $l42 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l60 + $t169;
if (($addr = $l30 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t170;
do {
if (($addr = $l36 + 596) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t171 = \ord($__bloodpdfEngineM[$addr]);
$l40 = (1 << ($t171 & 31)) & 0xFFFFFFFF;
$t172 = $l40 & 25;
if ($t172) { break 1; }
do {
$t173 = $l40 & 36;
if ($t173) { break 1; }
$l3 = (($l5 > $l4)) ? ($l3 + (($l5 - $l4) * (0.5))) : $l3;
break 2;
} while (false);
$l3 = (($l5 > $l4)) ? ($l3 + ($l5 - $l4)) : $l3;
} while (false);
if (($addr = $l30 + 10304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l2 - $t174;
if (($addr = $l42 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l32 + $t175;
$l2 = 0.0;
do {
do {
do {
if (($addr = $l36 + 597) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$t177 = ($t176 + 4294967295) & 0xFFFFFFFF;
if ($t177 === 0) { break 3; } elseif ($t177 === 1) { break 2; } elseif ($t177 === 2) { break 2; } elseif ($t177 === 3) { break 1; } else { break 2; }
} while (false);
$l2 = $l4;
break 2;
} while (false);
$l2 = $l4 * (0.5);
} while (false);
if (($addr = $l30 + 10280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l30 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l30 + 10280) & 0xFFFFFFFF, $l3 - $t178, ($l5 + $l2) - $t179, $l28, $l29);
__storeI64($l30 + 152, 0);
__storeI64($l30 + 144, 0);
__storeI64($l30 + 168, -4616189618054758400);
__storeI64($l30 + 160, -4616189618054758400);
F756::run($l0, ($l30 + 10280) & 0xFFFFFFFF, $l26, $l27, $l28, $l29, $l15, $l16, $l17, ($l30 + 144) & 0xFFFFFFFF);
F761::run($l28, $l39);
F458::run($l29, $l41);
continue 2;
} while (false);
$l40 = ($l42 + 96) & 0xFFFFFFFF;
$t180 = __loadI64((($l42 + 112) & 0xFFFFFFFF));
$l41 = $t180;
$t181 = __loadI64((($l42 + 104) & 0xFFFFFFFF));
$t182 = (((($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $t181) === 0);
if ($t182) { continue 1; }
if (($addr = $l36 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t184 = ($t183 <= (0.0));
if ($t184) { continue 1; }
if (($addr = $l42 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t185;
F1588::run(($l30 + 10864) & 0xFFFFFFFF, $l36);
__copy($__bloodpdfEngineM, ($l30 + 7152) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 3128);
$l5 = 0.0;
do {
if (($addr = $l42 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 - $t186) - $t187;
$t188 = (((int)(($l3 >= (0.0)))) === 0);
if ($t188) { break 1; }
$l5 = $l3;
$t189 = ($l3 != (0.0));
if ($t189) { break 1; }
$l5 = 0.0;
} while (false);
do {
do {
if (($addr = $l42 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l2 - $t190) - $t191;
$t192 = (((int)(($l3 >= (0.0)))) === 0);
if ($t192) { break 1; }
$t193 = ($l3 != (0.0));
if ($t193) { break 2; }
} while (false);
$l3 = 0.0;
} while (false);
if (($addr = $l36 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1589::run(($l30 + 7128) & 0xFFFFFFFF, $l15, $l44, $l40, $t194, $l5, ($l30 + 7152) & 0xFFFFFFFF);
$t195 = F1174::run($l15, $l44, ($l30 + 7152) & 0xFFFFFFFF);
$l4 = $t195;
F865::run(($l30 + 7152) & 0xFFFFFFFF);
if (($addr = $l36 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t197 = F116::run($l15, $l44, $t196);
$l2 = $t197;
if (($addr = $l36 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t199 = F117::run($l15, $l44, $t198);
$l49 = -$t199;
$l56 = 0;
do {
$t200 = ($l44 < 14);
if ($t200) { break 1; }
if (($addr = $l15 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = (int)(__ltu64(((($l44 + 4294967282) & 0xFFFFFFFF)), $t201));
} while (false);
F140::run(($l30 + 24) & 0xFFFFFFFF, $l56, $l4, $l2, $l49);
if (($addr = $l30 + 7136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t202;
$l59 = $l3 - ($l4 * (__u64tof($l39)));
$l3 = 0.0;
if (($addr = $l30 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t203;
do {
do {
do {
if (($addr = $l36 + 597) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t204 = \ord($__bloodpdfEngineM[$addr]);
$t205 = ($t204 + 4294967295) & 0xFFFFFFFF;
if ($t205 === 0) { break 3; } elseif ($t205 === 1) { break 2; } elseif ($t205 === 2) { break 2; } elseif ($t205 === 3) { break 1; } else { break 2; }
} while (false);
$l3 = $l59;
break 2;
} while (false);
$l3 = $l59 * (0.5);
} while (false);
if (($addr = $l42 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l49 + ($l2 + ($l3 + ($l32 + $t206)));
$l2 = $l3;
do {
$t207 = ($l56 === 0);
if ($t207) { break 1; }
$t208 = F1590::run($l3);
$l2 = $t208;
} while (false);
do {
do {
$t209 = ($l39 === 1);
if ($t209) { break 1; }
if (($addr = $l30 + 7128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t210;
break 2;
} while (false);
if (($addr = $l30 + 7128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t211;
if (($addr = $l36 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t213 = ($l56 ^ 1) | ((int)((($t212 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN))));
if ($t213) { break 1; }
if (($addr = $l55 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t215 = ($t214 != (0.0));
if ($t215) { break 1; }
if (($addr = $l30 + 7144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1591::run($l55, 1, $t216);
$l39 = 0;
__storeI64($l30 + 7120, 0);
__storeI64($l30 + 7112, 0);
__storeI64($l30 + 7104, 0);
__storeI64($l30 + 7080, 0);
__storeI64($l30 + 7088, 0);
__storeI64($l30 + 7096, 0);
if (($addr = $l36 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t217;
$l4 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = __mul32((($l39 & 0xFFFFFFFF)), 112);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t218 = ($l47 === $l39);
if ($t218) { break 2; }
if (($addr = $l36 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1583::run($l30, (($t220 === 0)) ? 1298688 : (($t219 + $l40) & 0xFFFFFFFF), 1, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
if (($addr = $l30 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t221;
__storeI64($l30 + 7072, $l41);
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t222;
__storeI64($l30 + 7064, $l46);
if (($addr = $l30) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 7056, $t223);
do {
$t224 = (((($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $l46) !== 0);
if ($t224) { break 1; }
do {
$t225 = ($l41 < 1);
if ($t225) { break 1; }
F64::run(($l30 + 7056) & 0xFFFFFFFF);
} while (false);
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1));
$l40 = ($l40 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1));
if (($addr = $l36 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 599) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t228 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l36 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t229 = \ord($__bloodpdfEngineM[$addr]);
$t230 = F1184::run($l15, $l44, ($l30 + 7056) & 0xFFFFFFFF, $t226, $t227, $t228, $t229);
$l3 = $t230;
$t231 = F74::run(($l30 + 7104) & 0xFFFFFFFF, 24, 2757258591);
$l40 = $t231;
if (($addr = $l30 + 7072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 16, $t232);
if (($addr = $l30 + 7064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 8, $t233);
if (($addr = $l30 + 7056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40, $t234);
$t235 = F74::run(($l30 + 7080) & 0xFFFFFFFF, 8, 2757258591);
$l3 = (($l3 <= (0.0))) ? $l3 : ((\ceil((($l3 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
__storeF64($t235, $l3);
$l4 = $l4 + $l3;
continue 2;
} while (false);
break;
}
if (($addr = $l42 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l60 + $t236;
do {
if (($addr = $l36 + 596) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t237 = \ord($__bloodpdfEngineM[$addr]);
$l40 = (1 << ($t237 & 31)) & 0xFFFFFFFF;
$t238 = $l40 & 25;
if ($t238) { break 1; }
do {
$t239 = $l40 & 36;
if ($t239) { break 1; }
$l3 = (($l5 > $l4)) ? ($l3 + (($l5 - $l4) * (0.5))) : $l3;
break 2;
} while (false);
$l3 = (($l5 > $l4)) ? ($l3 + ($l5 - $l4)) : $l3;
} while (false);
$l56 = ($l36 + 586) & 0xFFFFFFFF;
$l41 = 0;
if (($addr = $l30 + 7088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t240;
if (($addr = $l30 + 7112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t241;
if (($addr = $l30 + 7104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t242;
$l40 = $l55;
if (($addr = $l30 + 7080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t243;
$l42 = $l57;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t244 = ($l39 === $l41);
if ($t244) { break 1; }
if (($addr = $l36 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 599) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l36 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t248 = \ord($__bloodpdfEngineM[$addr]);
F1313::run(($l30 + 6744) & 0xFFFFFFFF, $l15, $l44, $l40, $t245, $l56, $l3, $l2, $t246, 0.0, $t247, $t248);
F1592::run($l15, ($l30 + 6744) & 0xFFFFFFFF);
F1408::run($l0, ($l30 + 6744) & 0xFFFFFFFF);
$t249 = ($l46 !== $l41);
if ($t249) { break 2; }
F48::run(1378629295, 806);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l30 + 7096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = ($t250 === 0);
if ($t251) { break 1; }
F85::run($l57);
} while (false);
if (($addr = $l30 + 7120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l55, $l39, $t252);
continue 4;
} while (false);
$l40 = ($l40 + 24) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l3 + $t253;
$l42 = ($l42 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l58 = ($l36 + 586) & 0xFFFFFFFF;
if (($addr = $l30 + 7144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t254;
$l41 = $l39;
$l40 = $l55;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t255 = ($l41 === 0);
if ($t255) { break 2; }
if (($addr = $l42 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $l60 + $t256;
$t257 = __loadF64((($l40 + 24) & 0xFFFFFFFF));
$l49 = $t257;
do {
if (($addr = $l36 + 596) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t258 = \ord($__bloodpdfEngineM[$addr]);
$l57 = (1 << ($t258 & 31)) & 0xFFFFFFFF;
$t259 = $l57 & 25;
if ($t259) { break 1; }
do {
$t260 = $l57 & 36;
if ($t260) { break 1; }
$l2 = (($l5 > $l49)) ? ($l2 + (($l5 - $l49) * (0.5))) : $l2;
break 2;
} while (false);
$l2 = (($l5 > $l49)) ? ($l2 + ($l5 - $l49)) : $l2;
} while (false);
if (($addr = $l36 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t261;
$l49 = $l3;
do {
$t262 = ($l56 === 0);
if ($t262) { break 1; }
$t263 = F1590::run($l3);
$l49 = $t263;
} while (false);
if (($addr = $l36 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t265 = __loadF64((($l40 + 32) & 0xFFFFFFFF));
if (($addr = $l36 + 599) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t266 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l36 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t267 = \ord($__bloodpdfEngineM[$addr]);
F1313::run(($l30 + 6432) & 0xFFFFFFFF, $l15, $l44, $l40, $l59, $l58, $l2, $l49, $t264, $t265, $t266, $t267);
F1592::run($l15, ($l30 + 6432) & 0xFFFFFFFF);
F1408::run($l0, ($l30 + 6432) & 0xFFFFFFFF);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 48) & 0xFFFFFFFF;
$l3 = $l4 + $l3;
continue 1;
}
} while (false);
F1591::run($l55, $l39, $l46);
continue 1;
}
} while (false);
$l50 = $l2;
} while (false);
if (($addr = $l1 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t268;
if (($addr = $l1 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $t269;
$l46 = 0;
$l40 = 0;
$l59 = 0.0;
if (($addr = $l1 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t270;
$l2 = $l63;
$l60 = 0.0;
$l45 = 4;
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
$t271 = $l44;
if ($t271 === 0) { break 18; } elseif ($t271 === 1) { break 4; } elseif ($t271 === 2) { break 6; } elseif ($t271 === 3) { break 8; } elseif ($t271 === 4) { break 1; } elseif ($t271 === 5) { break 2; } elseif ($t271 === 6) { break 5; } elseif ($t271 === 7) { break 7; } elseif ($t271 === 8) { break 9; } elseif ($t271 === 9) { break 3; } elseif ($t271 === 10) { break 12; } elseif ($t271 === 11) { break 12; } elseif ($t271 === 12) { break 12; } elseif ($t271 === 13) { break 11; } elseif ($t271 === 14) { break 11; } elseif ($t271 === 15) { break 11; } else { break 18; }
} while (false);
$l2 = $l63;
break 15;
} while (false);
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t272 - $l61;
$l2 = $l61;
$l60 = 0.0;
break 15;
} while (false);
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t273 - $l61;
$l2 = $l61;
break 13;
} while (false);
$l3 = 1.0;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
$t274 = ($l50 < (1.0));
if ($t274) { break 10; }
$t275 = ($l50 != $l50);
if ($t275) { break 10; }
$t276 = ($l50 == (1.0));
if ($t276) { break 10; }
$l2 = $l63;
$l60 = $l49;
$l3 = $l50;
break 14;
} while (false);
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t277 - $l61;
$l40 = 1;
$l3 = $l50 - $l49;
$t278 = ($l3 < (1.0));
if ($t278) { break 8; }
$t279 = ($l3 != $l3);
if ($t279) { break 8; }
$t280 = ($l3 == (1.0));
if ($t280) { break 5; }
break 10;
} while (false);
$l3 = 1.0;
$l46 = 1;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
$t281 = ($l50 < (1.0));
if ($t281) { break 8; }
$t282 = ($l50 != $l50);
if ($t282) { break 8; }
$t283 = ($l50 == (1.0));
if ($t283) { break 8; }
$l2 = $l63;
$l60 = $l49;
$l3 = $l50;
break 12;
} while (false);
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t284 - $l61;
$l46 = 1;
$l40 = 1;
$l3 = $l50 - $l49;
$t285 = ($l3 < (1.0));
if ($t285) { break 6; }
$t286 = ($l3 != $l3);
if ($t286) { break 6; }
$t287 = ($l3 != (1.0));
if ($t287) { break 8; }
break 3;
} while (false);
$l3 = 1.0;
$l46 = 2;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
$t288 = ($l50 < (1.0));
if ($t288) { break 6; }
$t289 = ($l50 != $l50);
if ($t289) { break 6; }
$t290 = ($l50 == (1.0));
if ($t290) { break 6; }
$l2 = $l63;
$l60 = $l49;
$l3 = $l50;
break 10;
} while (false);
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t291 - $l61;
$l46 = 2;
$l40 = 1;
$l3 = $l50 - $l49;
$t292 = ($l3 < (1.0));
if ($t292) { break 4; }
$t293 = ($l3 != $l3);
if ($t293) { break 4; }
$t294 = ($l3 != (1.0));
if ($t294) { break 6; }
} while (false);
$l40 = 1;
break 3;
} while (false);
$l3 = $l62;
$l59 = $l50;
} while (false);
$l60 = $l59;
$l45 = 0;
$l40 = 1;
$l2 = $l31;
$l59 = $l63;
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
$t295 = ($l44 + 4294967295) & 0xFFFFFFFF;
if ($t295 === 0) { break 20; } elseif ($t295 === 1) { break 1; } elseif ($t295 === 2) { break 2; } elseif ($t295 === 3) { break 11; } elseif ($t295 === 4) { break 11; } elseif ($t295 === 5) { break 5; } elseif ($t295 === 6) { break 3; } elseif ($t295 === 7) { break 4; } elseif ($t295 === 8) { break 11; } elseif ($t295 === 9) { break 12; } elseif ($t295 === 10) { break 6; } elseif ($t295 === 11) { break 7; } elseif ($t295 === 12) { break 10; } elseif ($t295 === 13) { break 8; } elseif ($t295 === 14) { break 9; } else { break 11; }
} while (false);
$l46 = 1;
break 13;
} while (false);
$l46 = 2;
break 12;
} while (false);
$l46 = 1;
break 2;
} while (false);
$l46 = 2;
} while (false);
$l40 = 1;
$l2 = $l31;
$l59 = $l63;
$l45 = 1;
break 15;
} while (false);
$l46 = 1;
break 6;
} while (false);
$l46 = 2;
break 5;
} while (false);
$l46 = 1;
break 2;
} while (false);
$l46 = 2;
} while (false);
$l45 = 3;
break 3;
} while (false);
$l40 = 0;
$l2 = $l31;
$l59 = $l63;
break 8;
} while (false);
$l45 = 2;
} while (false);
$l40 = 0;
} while (false);
$l2 = $l31;
$l59 = $l63;
break 6;
} while (false);
$l2 = $l61;
$l60 = $l49;
$l3 = 1.0;
$l45 = 1;
break 5;
} while (false);
$l2 = $l63;
$l60 = $l49;
break 4;
} while (false);
$l40 = 1;
$l2 = $l61;
$l60 = $l49;
$l45 = 1;
break 3;
} while (false);
$l60 = $l50;
$l3 = $l62;
} while (false);
$l45 = 4;
} while (false);
$t296 = F252::run($l42, $l2);
$l50 = $t296;
$t297 = F252::run(($l42 + 24) & 0xFFFFFFFF, $l3);
$l63 = $t297;
$t298 = F252::run(($l42 + 48) & 0xFFFFFFFF, $l2);
$l61 = $t298;
$t299 = F252::run(($l42 + 72) & 0xFFFFFFFF, $l3);
$l62 = $t299;
if (($addr = $l42 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t300 + (($l2 * $t301) * (0.01));
if (($addr = $l42 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t303 = __loadI328U((($l42 + 500) & 0xFFFFFFFF));
$t304 = F620::run($t302, $t303);
$l64 = $t304;
if (($addr = $l42 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l65 = $t305 + (($l3 * $t306) * (0.01));
if (($addr = $l42 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t308 = __loadI328U((($l42 + 548) & 0xFFFFFFFF));
$t309 = F620::run($t307, $t308);
$l66 = $t309;
if (($addr = $l42 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t310 + (($l2 * $t311) * (0.01));
if (($addr = $l42 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t313 = __loadI328U((($l42 + 516) & 0xFFFFFFFF));
$t314 = F620::run($t312, $t313);
$l68 = $t314;
if (($addr = $l42 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l69 = $t315 + (($l3 * $t316) * (0.01));
if (($addr = $l42 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t318 = __loadI328U((($l42 + 532) & 0xFFFFFFFF));
$t319 = F620::run($t317, $t318);
$l70 = $t319;
do {
do {
$t320 = __loadI64((($l42 + 472) & 0xFFFFFFFF));
$l39 = $t320;
$t321 = ($l39 !== 0);
if ($t321) { break 1; }
if (($addr = $l42 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t322;
__storeI64($l30 + 96, $l39);
if (($addr = $l42 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 88, $t323);
if (($addr = $l42 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 80, $t324);
do {
do {
$t325 = ($l39 > 0);
if ($t325) { break 1; }
$t326 = ($l39 !== -5764607523034234880);
if ($t326) { break 2; }
} while (false);
F73::run(($l30 + 80) & 0xFFFFFFFF);
} while (false);
F75::run(($l30 + 40) & 0xFFFFFFFF, 0, 0, 0, 24, 2757258591);
if (($addr = $l30 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t327;
if (($addr = $l30 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l48 = $t328;
if (($addr = $l30 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48 + 16, $t329);
if (($addr = $l30 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48 + 8, $t330);
if (($addr = $l30 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48, $t331);
if (($addr = $l42 + 584) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 595) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t333 = \ord($__bloodpdfEngineM[$addr]);
$t334 = F1173::run($l15, $l48, 1, $t332, $t333, 100.0);
$l44 = $t334;
F344::run($l48, 1, $l39);
break 2;
} while (false);
if (($addr = $l42 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 584) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42 + 595) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t337 = \ord($__bloodpdfEngineM[$addr]);
$t338 = F1173::run($l15, $t335, $l39, $t336, $t337, 100.0);
$l44 = $t338;
} while (false);
$l64 = $l64 + $l49;
$l65 = $l66 + $l65;
$l66 = $l68 + $l67;
$l67 = $l70 + $l69;
if (($addr = $l42 + 598) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t339 = \ord($__bloodpdfEngineM[$addr]);
$l52 = $t339;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t340 = ($l40 === 0);
if ($t340) { break 1; }
$l56 = ($l42 + 320) & 0xFFFFFFFF;
$t341 = __loadI328U((($l42 + 336) & 0xFFFFFFFF));
$l40 = $t341;
$l53 = (int)(($l40 === 0));
$t342 = ($l43 === 4294967295);
if ($t342) { break 2; }
$t343 = ($l43 >= $l35);
if ($t343) { break 9; }
$l49 = $l65 + $l67;
$t344 = __loadF64((((($l18 + ((($l43 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t345 = F1584::run($l56, ($l42 + 368) & 0xFFFFFFFF, ($l42 + 392) & 0xFFFFFFFF, $l3, $l49 + $t344, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l63 + ($l62 + $t345);
break 8;
} while (false);
$l40 = ($l42 + 344) & 0xFFFFFFFF;
$t346 = __loadI328U((($l42 + 360) & 0xFFFFFFFF));
$l53 = (int)(($t346 === 0));
$t347 = ($l43 === 4294967295);
if ($t347) { break 2; }
$t348 = ($l43 >= $l35);
if ($t348) { break 8; }
$l49 = $l64 + $l66;
$t349 = __loadF64((((($l18 + ((($l43 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t350 = F1584::run($l40, ($l42 + 416) & 0xFFFFFFFF, ($l42 + 440) & 0xFFFFFFFF, $l2, $l49 + $t349, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l61 + ($l50 + $t350);
break 7;
} while (false);
$l68 = 0.0;
$t351 = $l40;
if ($t351) { break 3; }
if (($addr = $l30 + 10456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t352;
if (($addr = $l30 + 10448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t354 = (((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t353) === 0);
if ($t354) { break 3; }
if (($addr = $l42 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t355;
F1588::run(($l30 + 10864) & 0xFFFFFFFF, $l42);
__copy($__bloodpdfEngineM, ($l30 + 3304) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 3128);
F1589::run(($l30 + 10416) & 0xFFFFFFFF, $l15, $l44, ($l30 + 10440) & 0xFFFFFFFF, $l49, 1000000000000.0, ($l30 + 3304) & 0xFFFFFFFF);
F865::run(($l30 + 3304) & 0xFFFFFFFF);
if (($addr = $l30 + 10416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t356;
$l54 = ($l55 + 24) & 0xFFFFFFFF;
$l68 = 0.0;
$l39 = 0;
if (($addr = $l30 + 10424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t357;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = ($l54 + (__mul32((($l39 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t358 = ($l47 === $l39);
if ($t358) { break 4; }
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1));
if (($addr = $l40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t359;
$l48 = ($l40 + 48) & 0xFFFFFFFF;
$l40 = $l48;
$t360 = ($l68 > $l49);
if ($t360) { continue 1; }
$l40 = $l48;
$t361 = ($l49 != $l49);
if ($t361) { continue 1; }
break;
}
$l68 = (($l68 == $l49)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l68))[1]))))[1]) : $l49;
continue 1;
}
} while (false);
$l49 = $l64 + $l66;
if (($addr = $l30 + 10456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t362;
if (($addr = $l30 + 10448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t364 = (((int)((((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t363) === 0))) === 0);
if ($t364) { break 3; }
$l68 = 0.0;
break 4;
} while (false);
if (($addr = $l30 + 10432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1591::run($l55, $l47, $t365);
} while (false);
$l49 = $l65 + $l67;
$t366 = F1584::run($l56, ($l42 + 368) & 0xFFFFFFFF, ($l42 + 392) & 0xFFFFFFFF, $l3, $l49 + $l68, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l63 + ($l62 + $t366);
break 3;
} while (false);
F1588::run(($l30 + 176) & 0xFFFFFFFF, $l42);
$t367 = F1174::run($l15, $l44, ($l30 + 176) & 0xFFFFFFFF);
$l68 = $t367;
F865::run(($l30 + 176) & 0xFFFFFFFF);
} while (false);
$t368 = F1584::run($l40, ($l42 + 416) & 0xFFFFFFFF, ($l42 + 440) & 0xFFFFFFFF, $l2, $l49 + $l68, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l61 + ($l50 + $t368);
} while (false);
$l39 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$t369 = F803::run(($l30 + 10528) & 0xFFFFFFFF, 160, 2757258591);
$l40 = $t369;
__storeI328($l40 + 153, $l45);
__storeI64($l40 + 120, $l41);
__storeI64($l40 + 128, $l46);
__storeI32($l40 + 144, $l44);
__storeF64($l40 + 88, $l62);
__storeF64($l40 + 80, $l61);
__storeF64($l40 + 72, $l63);
__storeF64($l40 + 64, $l50);
__storeF64($l40 + 56, $l67);
__storeF64($l40 + 48, $l66);
__storeF64($l40 + 40, $l65);
__storeF64($l40 + 32, $l64);
__storeF64($l40 + 24, $l2);
if (($addr = $l30 + 10456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 112, $t370);
if (($addr = $l30 + 10448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 104, $t371);
if (($addr = $l30 + 10440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 96, $t372);
__storeF64($l40 + 16, $l3);
__storeF64($l40 + 8, $l59);
__storeF64($l40, $l60);
__storeI328($l40 + 152, $l53);
__storeF64($l40 + 136, $l49);
__storeI32($l40 + 148, $l43);
if (($addr = $l30 + 10536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = (\is_int($v64 = $t373 + 1) ? $v64 : __add64($t373, 1));
__storeI64($l30 + 10536, $l38);
continue 2;
} while (false);
break;
}
F48::run(1378629295, 234);
throw new \RuntimeException('wasm trap: unreachable');
}
}
