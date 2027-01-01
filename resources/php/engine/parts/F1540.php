<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1540 {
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
$l44 = 0.0;
$l45 = 0;
$l6 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1;
$t2 = ($l11 === 0);
if ($t2) { break 1; }
F78::run(($l6 + 240) & 0xFFFFFFFF, 0, 0, 0, 4, $l11, 0, 199243979);
if (($addr = $l6 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
} while (false);
__storeI64($l6 + 792, $l10);
__storeI64($l6 + 784, 0);
__storeI32($l6 + 780, 0);
__storeI32($l6 + 776, $l9);
$l12 = 1;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l8;
$l15 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
F119::run(($l6 + 760) & 0xFFFFFFFF, $l2, $l7);
if (($addr = $l6 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
if (($addr = $l6 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$t8 = ($l9 === 173);
if ($t8) { continue 1; }
break;
}
$t9 = F74::run(($l6 + 776) & 0xFFFFFFFF, 4, 199243979);
__storeI32($t9, $l9);
$t10 = F1924::run($l9);
$l13 = ((((int)(((($l9 + 4294965654) & 0xFFFFFFFF) < 4294967286))) & $t10) & ((int)(((($l9 + 4294965510) & 0xFFFFFFFF) < 4294967286)))) | $l13;
$l8 = 1;
$l12 = 0;
$l16 = ($l9 + 4294959090) & 0xFFFFFFFF;
$t11 = ($l16 < 2);
if ($t11) { continue 2; }
$l12 = 0;
$t12 = ($l9 === 1564);
if ($t12) { continue 2; }
$l12 = 0;
$t13 = ((($l9 + 4294959062) & 0xFFFFFFFF) < 5);
if ($t13) { continue 2; }
$l17 = $l15 ^ 1;
$l15 = (int)(((($l9 + 4294959002) & 0xFFFFFFFF) < 4));
$l8 = $l15 | $l14;
$l12 = 0;
$t14 = $l15;
if ($t14) { continue 2; }
$l12 = 0;
$t15 = $l17 & 1;
if ($t15) { continue 2; }
$l12 = 1;
$l8 = $l14;
$t16 = ($l16 > 4294967293);
if ($t16) { continue 2; }
do {
$t17 = F1019::run($l9);
$l9 = $t17 & 255;
$t18 = ($l9 > 11);
if ($t18) { break 1; }
$l8 = $l14;
$t19 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 2572;
if ($t19) { continue 3; }
} while (false);
$l12 = 0;
$l8 = $l14;
continue 2;
} while (false);
break;
}
$l9 = 0;
$l11 = 0;
do {
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
$t21 = ($l7 === 0);
if ($t21) { break 1; }
F78::run(($l6 + 216) & 0xFFFFFFFF, 0, 0, 0, 28, $l7, 0, 199243979);
if (($addr = $l6 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t22;
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t23;
} while (false);
__storeI64($l6 + 752, $l11);
__storeI32($l6 + 740, 0);
__storeI32($l6 + 736, $l9);
__storeI64($l6 + 744, 0);
do {
do {
$t24 = ($l7 !== 0);
if ($t24) { break 1; }
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 === 0);
if ($t26) { break 2; }
$t27 = __loadI6432U($l6 + 776);
F85::run($t27);
break 2;
} while (false);
do {
do {
$t28 = (($l13 & 1) === 0);
if ($t28) { break 1; }
do {
$t29 = (($l15 & 1) === 0);
if ($t29) { break 1; }
F75::run(($l6 + 184) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t30;
if (($addr = $l6 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t31;
__storeI328($l9 + 16, 1);
__storeI64($l9 + 8, $l7);
__storeI64($l9, 0);
__storeI64($l6 + 720, 1);
__storeI32($l6 + 716, 0);
__storeI64($l6 + 728, $l11);
__storeI32($l6 + 712, $l9);
break 3;
} while (false);
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1816::run(($l6 + 712) & 0xFFFFFFFF, $t32, $l7, 1);
break 2;
} while (false);
do {
$t33 = $l14 & 1;
if ($t33) { break 1; }
F75::run(($l6 + 200) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t34;
if (($addr = $l6 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
__storeI328($l9 + 16, 0);
__storeI64($l9 + 8, $l7);
__storeI64($l9, 0);
__storeI64($l6 + 720, 1);
__storeI32($l6 + 716, 0);
__storeI64($l6 + 728, $l11);
__storeI32($l6 + 712, $l9);
break 2;
} while (false);
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1816::run(($l6 + 712) & 0xFFFFFFFF, $t36, $l7, 0);
} while (false);
if (($addr = $l1 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t38;
$l15 = (($l18 === 0)) ? 1298688 : $t37;
$t39 = __loadI6432U($l1 + 740);
if (($addr = $l1 + 736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t40;
$l20 = $l19;
$l21 = (\is_int($v64 = $t39 + $l20) ? $v64 : __add64($t39, $l20));
$t41 = __loadI6432U($l1 + 732);
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t42;
$l23 = $l22;
$l24 = (\is_int($v64 = $t41 + $l23) ? $v64 : __add64($t41, $l23));
$t43 = __loadI3216U((($l1 + 754) & 0xFFFFFFFF));
$l25 = $t43;
$t44 = __loadI3216U((($l1 + 762) & 0xFFFFFFFF));
$l26 = $t44;
if (($addr = $l6 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t45;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t46 = ($l28 === $l27);
if ($t46) { break 1; }
if (($addr = $l6 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t47 + (__mul32((($l28 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t48;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t49;
$l11 = (\is_int($v64 = $l10 - $l29) ? $v64 : __sub64($l10, $l29));
$t50 = !(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t50) { break 2; }
F45::run(99621989, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l6 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI6432U($l6 + 712);
F85::run($t53);
} while (false);
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = __loadI6432U($l6 + 776);
F85::run($t56);
} while (false);
$t57 = (($l5 & 1) === 0);
if ($t57) { break 8; }
if (($addr = $l6 + 736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t58;
if (($addr = $l6 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l7 === 0);
if ($t60) { break 9; }
do {
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t61;
$t62 = ($l2 > 127);
if ($t62) { break 1; }
if (($addr = $l1 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = !(($l2 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN));
if ($t64) { break 4; }
$l12 = ($l9 + 20) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = $t65;
if (($addr = $l1 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = __loadI3216U((($t66 + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t68 = (($l8 & 65535) !== $t67);
if ($t68) { break 1; }
$t69 = F1016::run($l1, $l2, $l8, 1);
__storeI3216($l12, $t69);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
if (($addr = $l9 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t70;
$t71 = ($l11 === 0);
if ($t71) { continue 6; }
F78::run(($l6 + 160) & 0xFFFFFFFF, 0, 0, 0, 28, $l11, 0, 199243979);
__storeI64($l6 + 696, 0);
__storeI32($l6 + 692, 0);
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 704, $t72);
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l6 + 688, $t73);
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t74;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t75;
do {
$t76 = $l9 & 1;
if ($t76) { break 1; }
$l7 = 0;
$l31 = (\is_int($v64 = $l30 - $l29) ? $v64 : __sub64($l30, $l29));
$l31 = ((($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? 0 : $l31;
$l12 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l2 + ((((((\is_int($v64 = $l29 + $l7) ? $v64 : __add64($l29, $l7))) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l12;
$t77 = ($l11 === $l7);
if ($t77) { break 7; }
$t78 = ($l31 === $l7);
if ($t78) { break 5; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t79;
$l12 = 1;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = $l8 & 4294967168;
$t80 = ($l8 === 2304);
if ($t80) { continue 1; }
break;
}
$l16 = ((int)(($l8 === 3584))) | $l16;
$l12 = $l13;
continue 1;
}
} while (false);
$t81 = (($l10 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t81) { break 3; }
$t82 = (($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t82) { break 3; }
$t83 = F292::run($l11, 1, 313406395);
$l31 = $t83;
$l32 = ($l31 & 0xFFFFFFFF);
$l9 = 0;
do {
$l12 = ($l11 & 0xFFFFFFFF);
$l8 = (int)(($l12 === 0));
$t84 = $l8;
if ($t84) { break 1; }
__fill($__bloodpdfEngineM, $l32, 0, $l12);
} while (false);
$t85 = F292::run($l11, 1, 313406395);
$l33 = $t85;
$l17 = ($l33 & 0xFFFFFFFF);
do {
$t86 = $l8;
if ($t86) { break 1; }
__fill($__bloodpdfEngineM, $l17, 0, $l12);
} while (false);
$l34 = (((($l30 === 0)) ? 1298688 : $l2) + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t87 = F267::run($l11, 1, 313406395);
$l30 = $t87;
$l35 = ($l30 & 0xFFFFFFFF);
$t88 = F267::run($l11, 1, 313406395);
$l36 = $t88;
$l37 = ($l36 & 0xFFFFFFFF);
$t89 = F267::run($l11, 1, 313406395);
$l38 = $t89;
$l39 = ($l38 & 0xFFFFFFFF);
$l7 = 0;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = $l8 & 1;
$l41 = $l12 & 1;
$l42 = $l9 & 1;
$l14 = ($l7 & 0xFFFFFFFF);
$l9 = ($l17 + $l14) & 0xFFFFFFFF;
$l12 = ($l35 + $l14) & 0xFFFFFFFF;
$l8 = ($l37 + $l14) & 0xFFFFFFFF;
$l13 = ($l39 + $l14) & 0xFFFFFFFF;
$l14 = ($l34 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = ($l11 === $l7);
if ($t90) { break 4; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t91;
$t92 = F1771::run($l43);
$l16 = $t92 & 255;
__storeI328($l9, $l16);
__storeI328($l12, $l42);
__storeI328($l8, $l41);
__storeI328($l13, $l40);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
do {
$t93 = ($l16 + 4294967294) & 0xFFFFFFFF;
if ($t93 === 0) { break 1; } elseif ($t93 === 1) { break 1; } elseif ($t93 === 2) { continue 2; } else { break 3; }
} while (false);
break;
}
$l9 = 1;
break 2;
} while (false);
$l9 = 0;
} while (false);
$l12 = ($l43 + 4294965483) & 0xFFFFFFFF;
$l8 = ((int)(($l12 < 27))) & (69206019 >> (($l12 & 134217727) & 31));
$l12 = (int)(($l16 === 1));
continue 2;
} while (false);
break;
}
$l40 = ($l34 + 4294967292) & 0xFFFFFFFF;
$l16 = 0;
$l10 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l16 & 1) ? 4 : 3;
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l12 = ($l10 & 0xFFFFFFFF);
$l9 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l40 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t94 = ($l7 === -1);
if ($t94) { break 1; }
$t95 = __loadI328U((($l17 + $l9) & 0xFFFFFFFF));
$l8 = $t95;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 !== 1808);
if ($t97) { break 2; }
$l13 = $l14;
do {
$t98 = __loadI328U((($l35 + $l9) & 0xFFFFFFFF));
$t99 = $t98;
if ($t99) { break 1; }
$l13 = 0;
$t100 = __loadI328U((($l37 + $l9) & 0xFFFFFFFF));
$t101 = ($l16 | ($t100 ^ 4294967295)) & 1;
if ($t101) { break 1; }
$t102 = __loadI328U((($l39 + $l9) & 0xFFFFFFFF));
$l13 = ($t102 + 5) & 0xFFFFFFFF;
} while (false);
__storeI328((($l32 + $l9) & 0xFFFFFFFF), $l13);
$t103 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t103 === 0) { break 8; } elseif ($t103 === 1) { break 8; } elseif ($t103 === 2) { break 6; } elseif ($t103 === 3) { break 3; } else { break 6; }
} while (false);
F85::run($l38 & 4294967295);
F85::run($l36 & 4294967295);
F85::run($l30 & 4294967295);
F85::run($l33 & 4294967295);
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$l17 = (int)((($l26 & 65535) > ($l25 & 65535)));
$t104 = $l17;
if ($t104) { break 1; }
F78::run(($l6 + 96) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 199243979);
if (($addr = $l6 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t105;
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t106;
} while (false);
__storeI64($l6 + 680, $l10);
__storeI64($l6 + 672, 0);
__storeI32($l6 + 668, 0);
__storeI32($l6 + 664, $l9);
$l13 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l2 + ((((((\is_int($v64 = $l29 + $l7) ? $v64 : __add64($l29, $l7))) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l10 = $l7;
$t107 = ($l11 === $l10);
if ($t107) { break 1; }
$l7 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t108;
$t109 = ((($l9 + 4294965504) & 0xFFFFFFFF) < 80);
if ($t109) { break 3; }
$t110 = (($l9 & 4294967280) === 2144);
if ($t110) { break 3; }
$t111 = (($l9 & 4294967040) === 1536);
if ($t111) { break 2; }
$t112 = ((($l9 + 4294965424) & 0xFFFFFFFF) < 48);
if ($t112) { break 2; }
$l8 = ((int)(((($l9 + 4294965088) & 0xFFFFFFFF) < 96))) | $l8;
$t113 = ($l9 !== 8204);
if ($t113) { break 4; }
$t114 = __loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t114;
$l16 = 0;
$l42 = 1;
$l9 = 8204;
$l14 = 0;
break 6;
} while (false);
F85::run($l31 & 4294967295);
if (($addr = $l6 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t115;
$l7 = __add64(((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : 1), -1);
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t116;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l7 === 0);
if ($t117) { break 2; }
do {
$l2 = ($l9 + 28) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 !== 1617);
if ($t119) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t121 = ((($t120 + 4294965685) & 0xFFFFFFFF) > 5);
if ($t121) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t122;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t123;
__storeI64($l2, $l10);
__storeI64($l9, $l11);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t124;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t125;
__storeI64($l2 + 8, $l30);
__storeI64($l9 + 8, $l11);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t126;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t127;
__storeI64($l2 + 16, $l29);
__storeI64($l9 + 16, $l11);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t128;
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t129;
__storeI32($l2 + 24, $l14);
__storeI32($l9 + 24, $l12);
__storeI32($l6 + 656, $l14);
__storeI64($l6 + 648, $l29);
__storeI64($l6 + 640, $l30);
__storeI64($l6 + 632, $l10);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = $l2;
continue 1;
}
} while (false);
do {
$t130 = (($l13 & ((int)(($l22 !== 0)))) !== 1);
if ($t130) { break 1; }
__storeI32($l6 + 628, 1667460464);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 628) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 624, 1769172844);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 624) & 0xFFFFFFFF, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 620, 1718185569);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 620) & 0xFFFFFFFF, 1, 4, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 616, 1718185522);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 616) & 0xFFFFFFFF, 1, 6, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 612, 1718185523);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 612) & 0xFFFFFFFF, 1, 7, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 608, 1835361385);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 608) & 0xFFFFFFFF, 1, 3, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 604, 1835361330);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 604) & 0xFFFFFFFF, 1, 5, ($l6 + 688) & 0xFFFFFFFF);
__storeI32($l6 + 600, 1768843636);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 600) & 0xFFFFFFFF, 1, 2, ($l6 + 688) & 0xFFFFFFFF);
__storeI64($l6 + 592, 7161124129887512935);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 592) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
$t131 = (($l3 & 1) === 0);
if ($t131) { break 1; }
__storeI32($l6 + 588, 1818847073);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 588) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t132 = (((($l13 ^ 4294967295) | $l8) & 1) === 0);
if ($t132) { break 1; }
$t133 = ($l17 === 0);
if ($t133) { break 2; }
do {
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 === 0);
if ($t135) { break 1; }
$t136 = __loadI6432U($l6 + 664);
F85::run($t136);
} while (false);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 0, 0, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 2, 4, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 3, 3, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 4, 2, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 5, 0, ($l6 + 688) & 0xFFFFFFFF);
$t137 = (($l3 & 1) === 0);
if ($t137) { break 3; }
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 6, 0, ($l6 + 688) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = ($t138 === 0);
if ($t139) { break 2; }
$t140 = __loadI6432U($l6 + 664);
F85::run($t140);
break 2;
} while (false);
do {
$t141 = ($l22 === 0);
if ($t141) { break 1; }
__storeI32($l6 + 584, 1667460464);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1751474802, ($l6 + 584) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t142;
if (($addr = $l6 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t143;
if (($addr = $l6 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t144;
if (($addr = $l6 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t145;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t146 = ($l10 !== $l7);
if ($t146) { break 1; }
$l30 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t147 = !(($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t147) { break 1; }
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t148;
$l16 = ($l30 & 0xFFFFFFFF);
$l13 = ($l14 + ((($l16 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
$t150 = $t149;
if ($t150) { break 3; }
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 !== 1604);
if ($t152) { break 3; }
$l29 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l9 = ($l14 + $l8) & 0xFFFFFFFF;
$l7 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
$t153 = ($l29 === $l11);
if ($t153) { break 4; }
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l2 = ($l9 + 50) & 0xFFFFFFFF;
$l12 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l12;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
$t155 = $t154;
if ($t155) { continue 1; }
break;
}
$l9 = 0;
do {
if (($addr = $l6 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t156;
$t157 = !(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t157) { break 1; }
if (($addr = $l6 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t159 = __loadI328U((($t158 + $l16) & 0xFFFFFFFF));
$l9 = (int)((($t159 & 6) === 2));
} while (false);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t161 = F1912::run($t160, $l9);
$l7 = $t161;
$t162 = (($l7 & 255) !== 1);
if ($t162) { break 3; }
$l9 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t163 = F79::run($l1, $l9);
$l2 = $t163;
$t164 = (($l2 & 65535) === 0);
if ($t164) { break 3; }
__storeI32($l13, $l9);
__storeI3216((($l13 + 20) & 0xFFFFFFFF), $l2);
$l7 = 0;
$l9 = 0;
$l2 = 0;
$l33 = 0;
do {
$t165 = ($l29 === 0);
if ($t165) { break 1; }
F78::run(($l6 + 72) & 0xFFFFFFFF, 0, 0, 0, 28, $l29, 0, 199243979);
if (($addr = $l6 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t166;
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t167;
} while (false);
__storeI64($l6 + 576, $l33);
__storeI64($l6 + 568, 0);
__storeI32($l6 + 564, 0);
__storeI32($l6 + 560, $l2);
do {
$t168 = ($l31 === 0);
if ($t168) { break 1; }
F78::run(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 1, $l31, 0, 199243979);
if (($addr = $l6 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t169;
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t170;
} while (false);
__storeI64($l6 + 552, $l7);
$l7 = 0;
__storeI64($l6 + 544, 0);
__storeI32($l6 + 540, 0);
__storeI32($l6 + 536, $l9);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l9 = $l14;
if (($addr = $l6 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t171;
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t172 = ($l10 === $l7);
if ($t172) { break 3; }
do {
$t173 = ($l11 === $l7);
if ($t173) { break 1; }
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 416, $t174);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 408, $t175);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 400, $t176);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 392, $t177);
$t178 = F74::run(($l6 + 560) & 0xFFFFFFFF, 28, 199243979);
$l12 = $t178;
if (($addr = $l6 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 24, $t179);
if (($addr = $l6 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t180);
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t181);
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t182);
$t183 = !(($l7 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t183) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t184 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t184;
$t185 = F74::run(($l6 + 536) & 0xFFFFFFFF, 1, 199243979);
__storeI328($t185, $l12);
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 === 0);
if ($t187) { break 8; }
$t188 = __loadI6432U($l6 + 664);
F85::run($t188);
break 8;
} while (false);
do {
if (($addr = $l6 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t190 = ($t189 === 0);
if ($t190) { break 1; }
F85::run($l14);
} while (false);
if (($addr = $l6 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 704, $t191);
if (($addr = $l6 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 696, $t192);
if (($addr = $l6 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 688, $t193);
do {
if (($addr = $l6 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t195 = ($t194 === 0);
if ($t195) { break 1; }
F85::run($l13);
} while (false);
if (($addr = $l6 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 680, $t196);
if (($addr = $l6 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 672, $t197);
if (($addr = $l6 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 664, $t198);
if (($addr = $l6 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t199;
} while (false);
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
continue 1;
}
} while (false);
do {
$l13 = (int)((($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)));
$t200 = ($l13 === 0);
if ($t200) { break 1; }
do {
$t201 = __loadI328U((($l9 + 27) & 0xFFFFFFFF));
$t202 = ($t201 === 0);
if ($t202) { break 1; }
$t203 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t203) { break 4; }
$l8 = 65152;
do {
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t204;
$t205 = ($l12 === 1569);
if ($t205) { break 1; }
$l16 = 1;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t206 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t206;
$l14 = $l8;
do {
do {
do {
do {
$t207 = $l8;
if ($t207 === 0) { break 4; } elseif ($t207 === 1) { break 1; } elseif ($t207 === 2) { break 2; } elseif ($t207 === 3) { break 3; } elseif ($t207 === 4) { break 2; } elseif ($t207 === 5) { break 3; } elseif ($t207 === 6) { break 3; } else { break 2; }
} while (false);
$l14 = 0;
$l8 = 2;
break 3;
} while (false);
$l16 = 3;
} while (false);
$l14 = (int)((($l8 & 6) === 2));
$l8 = $l16;
} while (false);
do {
$l16 = ($l12 + 4294965726) & 0xFFFFFFFF;
$t208 = ($l16 > 40);
if ($t208) { break 1; }
$t209 = ((($l12 + 4294965701) & 0xFFFFFFFF) < 6);
if ($t209) { break 3; }
$t210 = __loadI328U((($l16 + 1239408) & 0xFFFFFFFF));
$l8 = (($t210 | 65152) + (((((1 << ($l16 & 63)) & 824633843887) === 0)) ? $l8 : $l14)) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t211 = ($l12 === 1746);
if ($t211) { break 1; }
do {
do {
do {
do {
do {
do {
$t212 = ($l12 === 1670);
if ($t212) { break 1; }
$t213 = ($l12 === 1688);
if ($t213) { break 2; }
$t214 = ($l12 === 1705);
if ($t214) { break 3; }
$t215 = ($l12 === 1711);
if ($t215) { break 4; }
$t216 = ($l12 === 1729);
if ($t216) { break 5; }
$t217 = ($l12 === 1740);
if ($t217) { break 6; }
$t218 = ($l12 !== 1662);
if ($t218) { break 9; }
$l8 = ($l8 + 64342) & 0xFFFFFFFF;
break 8;
} while (false);
$l8 = ($l8 + 64378) & 0xFFFFFFFF;
break 7;
} while (false);
$l8 = $l14 | 64394;
break 6;
} while (false);
$l8 = ($l8 + 64398) & 0xFFFFFFFF;
break 5;
} while (false);
$l8 = ($l8 + 64402) & 0xFFFFFFFF;
break 4;
} while (false);
$l8 = ($l8 + 64422) & 0xFFFFFFFF;
break 3;
} while (false);
$l8 = $l8 | 64508;
break 2;
} while (false);
$l8 = $l14 | 64430;
} while (false);
$t219 = F79::run($l1, $l8);
$l12 = $t219;
$t220 = (($l12 & 65535) === 0);
if ($t220) { break 1; }
$t221 = ($l13 === 0);
if ($t221) { break 5; }
__storeI3216((($l9 + 20) & 0xFFFFFFFF), $l12);
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(99621989, 803);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 809);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t222;
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t223;
do {
$t224 = (($l42 & 1) === 0);
if ($t224) { break 1; }
$l12 = ($l8 + 4294967268) & 0xFFFFFFFF;
$l11 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l12 + (__mul32((($l7 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t225 = ($l30 === $l7);
if ($t225) { break 2; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t227 = ($t226 === 8204);
if ($t227) { continue 1; }
break;
}
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t228;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t229;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t230;
$l2 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 24, $t231);
__storeI64($l2 + 16, $l31);
__storeI64($l2 + 8, $l29);
__storeI64($l2, $l10);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 2;
} while (false);
break;
}
$t232 = !(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t232) { break 1; }
__storeI64($l6 + 696, $l11);
$l30 = $l11;
} while (false);
F83::run($l1, $l15, $l18, $l20, $l21, $l8, $l30);
do {
$t233 = (($l4 & 1) === 0);
if ($t233) { break 1; }
if (($addr = $l1 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t235;
if (($addr = $l1 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F2457::run($l1, $l15, $l18, $l20, $l21, (($l7 === 0)) ? 1298688 : $t234, $l7, $t236, $l8, $l30);
$l7 = __add64(((((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l30 : 1), -1);
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t237 = ($l7 === 0);
if ($t237) { break 2; }
do {
$t238 = __loadI328U((($l9 + 50) & 0xFFFFFFFF));
$t239 = ($t238 !== 1);
if ($t239) { break 1; }
$t240 = __loadI328U((($l9 + 52) & 0xFFFFFFFF));
$t241 = $t240;
if ($t241) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t243 = ($t242 !== 1617);
if ($t243) { break 1; }
$l44 = 210.0;
do {
do {
$t244 = __loadI32((($l9 + 28) & 0xFFFFFFFF));
$l12 = $t244;
$l2 = ($l12 + 4294965685) & 0xFFFFFFFF;
$t245 = ($l2 <= 5);
if ($t245) { break 1; }
$t246 = ($l12 === 1648);
if ($t246) { break 2; }
break 3;
} while (false);
$t247 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 27;
if ($t247) { break 1; }
$l44 = -90.0;
} while (false);
__storeF32((($l9 + 36) & 0xFFFFFFFF), $l44);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
$l11 = 0;
$l7 = 0;
$l2 = 0;
$l10 = 0;
do {
$t248 = ($l30 === 0);
if ($t248) { break 1; }
F78::run(($l6 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l30, 0, 199243979);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t249;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t250;
$l7 = $l30;
} while (false);
__storeI64($l6 + 528, $l10);
__storeI64($l6 + 520, 0);
__storeI32($l6 + 516, 0);
__storeI32($l6 + 512, $l2);
do {
$t251 = ($l7 === 0);
if ($t251) { break 1; }
F78::run($l6, 0, 0, 0, 8, $l7, 0, 199243979);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t252;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t253;
} while (false);
__storeI64($l6 + 504, $l11);
$l10 = 0;
__storeI64($l6 + 496, 0);
__storeI32($l6 + 492, 0);
__storeI32($l6 + 488, $l9);
$l11 = (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1));
$l12 = ($l8 + 50) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t254 = !(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t254) { break 2; }
$l9 = ($l12 + (__mul32((($l10 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l7 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t255 = ($l11 !== $l7);
if ($t255) { break 1; }
$l7 = $l30;
break 3;
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t256 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t256;
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$t257 = $l2;
if ($t257) { continue 1; }
break;
}
} while (false);
$t258 = F74::run(($l6 + 512) & 0xFFFFFFFF, 8, 199243979);
__storeI64($t258, $l10);
$t259 = F74::run(($l6 + 488) & 0xFFFFFFFF, 8, 199243979);
__storeI64($t259, $l7);
$l10 = $l7;
continue 1;
}
} while (false);
if (($addr = $l6 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t260;
$l31 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
if (($addr = $l6 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t261;
if (($addr = $l6 + 512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t262;
if (($addr = $l6 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t263;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t264 = ($l10 === 0);
if ($t264) { break 2; }
$t265 = !(($l31 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t265) { break 3; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l9 = ((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t266 = __loadI64((($l13 + $l9) & 0xFFFFFFFF));
$l7 = $t266;
$t267 = __loadI64((($l14 + $l9) & 0xFFFFFFFF));
$l29 = $t267;
$l11 = (\is_int($v64 = $l7 - $l29) ? $v64 : __sub64($l7, $l29));
$l7 = ((($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? 0 : $l11;
$l11 = (\is_int($v64 = $l30 - $l29) ? $v64 : __sub64($l30, $l29));
$l11 = ((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? 0 : $l11;
$l9 = ($l8 + (__mul32((($l29 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t268 = ($l7 === 0);
if ($t268) { continue 2; }
$t269 = ($l11 === 0);
if ($t269) { break 5; }
if (($addr = $l9 + 23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 479, $t270);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 472, $t271);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 464, $t272);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 456, $t273);
$t274 = __loadI328U((($l9 + 27) & 0xFFFFFFFF));
$l12 = $t274;
$t275 = F74::run(($l6 + 736) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t275;
__storeI328($l2 + 27, $l12 | 128);
if (($addr = $l6 + 479) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 23, $t276);
if (($addr = $l6 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t277);
if (($addr = $l6 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t278);
if (($addr = $l6 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t279);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
if (($addr = $l6 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t281 = ($t280 === 0);
if ($t281) { break 1; }
F85::run($l13);
} while (false);
do {
if (($addr = $l6 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t283 = ($t282 === 0);
if ($t283) { break 1; }
F85::run($l14);
} while (false);
if (($addr = $l6 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t285 = ($t284 === 0);
if ($t285) { continue 23; }
break 22;
} while (false);
F48::run(99621989, 1199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1203);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 1;
break 2;
} while (false);
$l13 = 1;
} while (false);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$t286 = F82::run($l9);
$t287 = $t286 & 1;
if ($t287) { continue 1; }
break;
}
$l12 = $l9;
do {
$t288 = F80::run($l9);
$l40 = $t288;
$l16 = $l40 & 1;
$t289 = $l16;
if ($t289) { break 1; }
$t290 = F1286::run($l9);
$l12 = $t290;
} while (false);
$t291 = F79::run($l1, $l12);
$l14 = $t291;
do {
do {
$t292 = ($l19 === 0);
if ($t292) { break 1; }
$t293 = (($l14 & 65535) === 0);
if ($t293) { break 1; }
$t294 = F1908::run($l1, $l15, $l18, $l20, $l21, $l14);
$l16 = (int)((($t294 & 65535) === 3));
$t295 = __loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t295;
$t296 = $l40 & 1;
if ($t296) { break 3; }
break 2;
} while (false);
$t297 = __loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l41 = $t297;
$t298 = $l16;
if ($t298) { break 2; }
} while (false);
$t299 = F1771::run($l9);
$t300 = (($t299 & 255) === 0);
if ($t300) { break 1; }
$l12 = $l41 & 255;
$l40 = 1;
$l41 = 0;
do {
do {
do {
do {
do {
do {
$t301 = $l12;
if ($t301 === 0) { break 8; } elseif ($t301 === 1) { break 1; } elseif ($t301 === 2) { break 2; } elseif ($t301 === 3) { break 3; } elseif ($t301 === 4) { break 4; } elseif ($t301 === 5) { break 5; } else { break 6; }
} while (false);
$l40 = 2;
$l41 = 1;
break 7;
} while (false);
$l40 = 3;
$l41 = 2;
break 6;
} while (false);
$l40 = 4;
$l41 = 3;
break 5;
} while (false);
$l40 = 5;
$l41 = 4;
break 4;
} while (false);
$l40 = 6;
$l41 = 5;
break 3;
} while (false);
$l40 = 7;
$l41 = 6;
break 2;
} while (false);
$l40 = 0;
} while (false);
$t302 = F74::run(($l6 + 688) & 0xFFFFFFFF, 28, 199243979);
$l12 = $t302;
__storeI64($l12 + 4, 0);
__storeI32($l12, $l9);
__storeI64($l12 + 12, 0);
__storeI328($l12 + 27, $l40);
__storeI328($l12 + 26, 0);
__storeI3216($l12 + 24, 0);
__storeI328($l12 + 23, (int)(($l9 === 32)));
__storeI328($l12 + 22, $l16);
__storeI3216($l12 + 20, $l14);
$t303 = $l17;
if ($t303) { continue 1; }
$t304 = F74::run(($l6 + 664) & 0xFFFFFFFF, 1, 199243979);
__storeI328($t304, $l41);
continue 1;
}
} while (false);
$t305 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t305 === 0) { break 5; } elseif ($t305 === 1) { break 3; } elseif ($t305 === 2) { break 4; } elseif ($t305 === 3) { break 1; } else { break 4; }
} while (false);
$l12 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
continue 1;
}
} while (false);
$l12 = $l16 & 1;
$t306 = __loadI328U((($l35 + $l9) & 0xFFFFFFFF));
__storeI328((($l32 + $l9) & 0xFFFFFFFF), ($t306) ? (($l12) ? 2 : 3) : $l12);
break 3;
} while (false);
$l16 = (int)(($l8 === 3));
$l10 = $l7;
continue 3;
} while (false);
$t307 = __loadI328U((($l35 + $l9) & 0xFFFFFFFF));
__storeI328((($l32 + $l9) & 0xFFFFFFFF), ($t307) ? 3 : 0);
} while (false);
$l16 = 1;
$l10 = $l7;
continue 1;
}
} while (false);
F48::run(99621989, 1861);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t308 = $l13 & 1;
if ($t308) { break 1; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t309 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t309) { break 1; }
$l10 = (\is_int($v64 = $l7 + $l29) ? $v64 : __add64($l7, $l29));
$t310 = !(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t310) { break 2; }
do {
$t311 = __loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t311;
$t312 = F82::run($l12);
$t313 = (($t312 & 1) === 0);
if ($t313) { break 1; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 9;
} while (false);
$l31 = 1;
$t314 = F80::run($l12);
$l8 = $t314;
$t315 = F79::run($l1, $l12);
$l13 = $t315;
$t316 = (($l3 & 1) === 0);
if ($t316) { break 6; }
$t317 = ($l16 | $l8) & 1;
if ($t317) { break 6; }
$t318 = !__ltu64(((\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1))), $l11);
if ($t318) { break 6; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t319 = !(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t319) { break 3; }
$t320 = __loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t320;
$t321 = F80::run($l9);
$t322 = $t321 & 1;
if ($t322) { break 6; }
$t323 = F79::run($l1, $l9);
$l14 = $t323;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t325;
F1309::run(($l6 + 120) & 0xFFFFFFFF, (($l10 === 0)) ? 1298688 : $t324, $l10, (($l13 << (16 & 31)) & 0xFFFFFFFF) | ($l14 & 65535));
$l31 = 1;
$l14 = $l12;
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t327 = (($t326 & 255) !== 1);
if ($t327) { break 7; }
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t328 & 0xFFFFFFFF);
$l31 = 2;
$t329 = F1323::run($l12, $l9);
$l14 = $t329;
break 7;
} while (false);
$t330 = (($l16 & 1) === 0);
if ($t330) { break 9; }
$l11 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l6 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t331;
$t332 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t332) { break 2; }
$l30 = 1;
do {
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t333;
$l12 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t335 = ($t334 !== 3635);
if ($t335) { break 1; }
$l9 = ($l12 + 4294967268) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l7 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t336 = ($l7 !== 1);
if ($t336) { break 1; }
$l7 = 0;
break 3;
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t337;
$l9 = ($l9 + 4294967268) & 0xFFFFFFFF;
$t338 = ((($l2 + 4294963641) & 0xFFFFFFFF) < 6);
if ($t338) { continue 1; }
break;
}
$t339 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t339) { break 2; }
} while (false);
$t340 = F79::run($l1, 3661);
$l13 = $t340;
$t341 = F79::run($l1, 3634);
$l14 = $t341;
$t342 = (($l13 & 65535) === 0);
if ($t342) { break 1; }
$t343 = (($l14 & 65535) === 0);
if ($t343) { break 1; }
$l30 = 0;
F78::run(($l6 + 136) & 0xFFFFFFFF, 0, 0, 0, 28, (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1)), 0, 199243979);
__storeI64($l6 + 440, 0);
__storeI32($l6 + 436, 0);
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 448, $t344);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l6 + 432, $t345);
$l9 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t346 = ($l7 === $l30);
if ($t346) { break 2; }
$t347 = ($l10 === $l30);
if ($t347) { break 8; }
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 384, $t348);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 376, $t349);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 368, $t350);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 360, $t351);
$t352 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t352;
if (($addr = $l6 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 24, $t353);
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t354);
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t355);
if (($addr = $l6 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t356);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
continue 1;
}
} while (false);
$t357 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l9 = $t357;
__storeI64($l9 + 4, 0);
__storeI32($l9, 3635);
__storeI64($l9 + 12, 0);
__storeI32($l9 + 23, 0);
__storeI328($l9 + 22, 1);
__storeI3216($l9 + 20, $l13);
__storeI328($l9 + 27, 0);
$l9 = ($l8 + (__mul32((($l7 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t358 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t358) { break 2; }
$t359 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t359) { break 9; }
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 352, $t360);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 344, $t361);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 336, $t362);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 328, $t363);
$t364 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t364;
if (($addr = $l6 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 24, $t365);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t366);
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t367);
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t368);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
$t369 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l9 = $t369;
__storeI64($l9 + 4, 0);
__storeI32($l9, 57344);
__storeI64($l9 + 12, 0);
__storeI32($l9 + 22, 0);
__storeI3216($l9 + 20, $l14);
__storeI3216($l9 + 26, 0);
$l9 = ($l12 + 28) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t370 = !(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t370) { break 2; }
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 320, $t371);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 312, $t372);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 304, $t373);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 296, $t374);
$t375 = F74::run(($l6 + 432) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t375;
if (($addr = $l6 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 24, $t376);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t377);
if (($addr = $l6 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t378);
if (($addr = $l6 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t379);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l6 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t381 = ($t380 === 0);
if ($t381) { break 1; }
F85::run($l8);
} while (false);
if (($addr = $l6 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 704, $t382);
if (($addr = $l6 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 696, $t383);
if (($addr = $l6 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 688, $t384);
$l30 = 2;
} while (false);
$l11 = (\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30));
continue 1;
}
} while (false);
$t385 = ($l22 === 0);
if ($t385) { break 9; }
__storeI64($l6 + 424, 7811888696627785072);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1952997737, ($l6 + 424) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F83::run($l1, $l15, $l18, $l20, $l21, $t386, $t387);
break 9;
} while (false);
F48::run(99621989, 1510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1557);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1715);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1735);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l12;
} while (false);
$t388 = F74::run(($l6 + 688) & 0xFFFFFFFF, 28, 199243979);
$l9 = $t388;
__storeI64($l9 + 4, 0);
__storeI32($l9, $l14);
__storeI64($l9 + 12, 0);
__storeI32($l9 + 24, 0);
__storeI328($l9 + 23, (int)(($l12 === 32)));
__storeI328($l9 + 22, $l8 & 1);
__storeI3216($l9 + 20, $l13);
$l7 = (\is_int($v64 = $l31 + $l7) ? $v64 : __add64($l31, $l7));
continue 1;
}
} while (false);
$l8 = ($l2 + 4) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = 1 - $l10) ? $v64 : __sub64(1, $l10));
$l36 = (\is_int($v64 = 1 - $l30) ? $v64 : __sub64(1, $l30));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t389 = !(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t389) { break 2; }
do {
do {
do {
do {
do {
$t390 = !(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t390) { break 1; }
do {
do {
$l12 = ((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t391 = __loadI32((($l2 + $l12) & 0xFFFFFFFF));
$l9 = $t391;
$t392 = ((($l9 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t392) { break 1; }
$t393 = (($l9 & 4294967288) !== 2392);
if ($t393) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$t394 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t394) { break 5; }
$l45 = $l29;
$t395 = (($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t395) { break 4; }
F48::run(99621989, 1289);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t396 = (($l9 & 4294967168) !== 2304);
if ($t396) { break 1; }
$l11 = (\is_int($v64 = $l33 + $l29) ? $v64 : __add64($l33, $l29));
$l31 = (\is_int($v64 = $l36 + $l29) ? $v64 : __add64($l36, $l29));
$l9 = ($l8 + $l12) & 0xFFFFFFFF;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t397 = (((int)((((\is_int($v64 = $l11 + $l7) ? $v64 : __add64($l11, $l7))) === 0))) === 0);
if ($t397) { break 1; }
$l7 = $l10;
break 3;
} while (false);
$t398 = (((\is_int($v64 = $l31 + $l7) ? $v64 : __add64($l31, $l7))) === 0);
if ($t398) { break 5; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t399;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t400 = F2458::run($l12);
$t401 = $t400 & 1;
if ($t401) { continue 1; }
break;
}
$l7 = (\is_int($v64 = $l29 + $l7) ? $v64 : __add64($l29, $l7));
} while (false);
F77::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l7, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l7;
continue 7;
} while (false);
do {
$t402 = F82::run($l9);
$t403 = $t402 & 1;
if ($t403) { break 1; }
$t404 = F79::run($l1, $l9);
$l13 = $t404;
$t405 = F80::run($l9);
$l14 = $t405;
$t406 = F74::run(($l6 + 688) & 0xFFFFFFFF, 28, 199243979);
$l12 = $t406;
__storeI64($l12 + 4, 0);
__storeI32($l12, $l9);
__storeI64($l12 + 12, 0);
__storeI32($l12 + 24, 0);
__storeI328($l12 + 23, (int)(($l9 === 32)));
__storeI328($l12 + 22, $l14 & 1);
__storeI3216($l12 + 20, $l13);
} while (false);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
continue 6;
} while (false);
F48::run(99621989, 1270);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
break 2;
} while (false);
$l9 = 1;
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t407 = $l9;
if ($t407 === 0) { break 1; } elseif ($t407 === 1) { break 2; } else { break 2; }
} while (false);
$t408 = __loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = (($t408 === 2364)) ? ((\is_int($v64 = $l45 + 2) ? $v64 : __add64($l45, 2))) : $l11;
break 2;
} while (false);
$t409 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t409) { break 8; }
$t410 = !(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t410) { break 3; }
$t411 = __loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t412 = ($t411 !== 2381);
if ($t412) { break 8; }
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l45 = $l7;
do {
$t413 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t413) { break 1; }
$t414 = !(($l7 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t414) { break 5; }
do {
$t415 = __loadI32((($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t415;
$t416 = ($l9 !== 8204);
if ($t416) { break 1; }
$l45 = (\is_int($v64 = $l11 + 2) ? $v64 : __add64($l11, 2));
break 2;
} while (false);
$l45 = (($l9 === 8205)) ? ((\is_int($v64 = $l11 + 2) ? $v64 : __add64($l11, 2))) : $l7;
} while (false);
$t417 = !(($l45 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t417) { break 9; }
$t418 = !(($l45 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t418) { break 5; }
do {
$t419 = __loadI32((($l2 + (((($l45 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t419;
$t420 = ((($l9 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t420) { break 1; }
$t421 = (($l9 & 4294967288) !== 2392);
if ($t421) { break 10; }
} while (false);
$l11 = (\is_int($v64 = $l45 + 1) ? $v64 : __add64($l45, 1));
$t422 = (($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t422) { break 2; }
} while (false);
$l9 = 1;
continue 6;
} while (false);
$t423 = (($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t423) { break 4; }
F48::run(99621989, 1362);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(99621989, 1346);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
continue 1;
}
} while (false);
$l7 = $l11;
} while (false);
$l31 = ((($l30 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l30;
$l11 = ((($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l10;
$l9 = ($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t424 = ($l11 === $l7);
if ($t424) { break 1; }
$t425 = ($l31 === $l7);
if ($t425) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t427 = F2458::run($t426);
$t428 = $t427 & 1;
if ($t428) { break 3; }
$l11 = $l7;
} while (false);
F77::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l11, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l11;
continue 4;
} while (false);
F48::run(99621989, 1391);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
break;
}
} while (false);
if (($addr = $l6 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t429;
do {
$t430 = (($l4 & 1) === 0);
if ($t430) { break 1; }
if (($addr = $l1 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t432;
if (($addr = $l1 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2457::run($l1, $l15, $l18, $l20, $l21, (($l11 === 0)) ? 1298688 : $t431, $l11, $t433, $t434, $l7);
} while (false);
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t435;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t436 = ($l7 === 0);
if ($t436) { break 2; }
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 288, $t437);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 280, $t438);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 272, $t439);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 264, $t440);
$t441 = F74::run(($l6 + 736) & 0xFFFFFFFF, 28, 199243979);
$l2 = $t441;
if (($addr = $l6 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 24, $t442);
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t443);
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t444);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t445);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t447 = ($t446 === 0);
if ($t447) { continue 2; }
if (($addr = $l6 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t448;
} while (false);
F85::run($l8);
continue 1;
}
} while (false);
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t449);
if (($addr = $l6 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t450);
if (($addr = $l6 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t451);
$__bloodpdfEngineG0 = ($l6 + 800) & 0xFFFFFFFF;
}
}
