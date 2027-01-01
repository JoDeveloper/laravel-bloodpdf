<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1020 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = $l3 & 1;
if ($t1) { break 1; }
$t2 = F267::run($l2, 1, 1695933443);
$l5 = ($t2 & 0xFFFFFFFF);
break 2;
} while (false);
$t3 = F292::run($l2, 1, 1695933443);
$l5 = ($t3 & 0xFFFFFFFF);
$l6 = ($l2 & 0xFFFFFFFF);
$t4 = ($l6 === 0);
if ($t4) { break 1; }
__fill($__bloodpdfEngineM, $l5, 1, $l6);
} while (false);
$l7 = $l3 & 1;
$t5 = F267::run($l2, 1, 1695933443);
$l8 = $t5;
$l9 = ($l8 & 0xFFFFFFFF);
$t6 = F267::run($l2, 1, 1695933443);
$l10 = $t6;
$l11 = ($l10 & 0xFFFFFFFF);
$l12 = 0;
$l13 = $l2;
$l14 = $l1;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l13 === 0);
if ($t7) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = F1019::run($t8);
$l15 = $t9 & 255;
__storeI328((($l9 + $l6) & 0xFFFFFFFF), $l15);
__storeI328((($l11 + $l6) & 0xFFFFFFFF), $l15);
$l12 = (((int)(($l15 === 10))) | ((int)(((($l15 + 4294967284) & 0xFFFFFFFF) < 9)))) | $l12;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t10 = $l12 & 1;
if ($t10) { break 2; }
$l6 = 0;
F78::run(($l4 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l2, 0, 1695933443);
__storeI64($l4 + 240, 0);
__storeI32($l4 + 236, 0);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 248, $t11);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 232, $t12);
$l13 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l13 === 0);
if ($t13) { break 2; }
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
F133::run(($l4 + 232) & 0xFFFFFFFF, $l6);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t14;
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t15;
$l6 = ($l3 & 1) ? 2 : 1;
F1021::run($l1, $l2, $l9, $l2, (($l13 === 0)) ? 1298688 : $l15, $l13, $l7, $l6, $l6, $l11, $l2, $l5, $l2);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 4; }
$l13 = $l15;
break 3;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
F75::run(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 1695933443);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
__storeI32($l6, $l3 & 1);
__storeI64($l4 + 216, 1);
__storeI32($l4 + 212, 0);
__storeI64($l4 + 184, 0);
__storeI64($l4 + 192, 0);
__storeI64($l4 + 200, 0);
__storeI64($l4 + 224, $l13);
__storeI32($l4 + 208, $l6);
$l14 = ($l2 & 0xFFFFFFFF);
$t20 = F292::run($l2, 4, 1695933443);
$l16 = $t20;
$l17 = ($l16 & 0xFFFFFFFF);
$l6 = $l17;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI32($l6, $l14);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$t21 = ($l13 !== 0);
if ($t21) { continue 1; }
break;
}
$t22 = F267::run($l2, 1, 1695933443);
$l18 = $t22;
$l19 = ($l18 & 0xFFFFFFFF);
$l20 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = 0;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t23 = ($l13 === $l2);
if ($t23) { break 1; }
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t24;
$l24 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$t25 = !(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t25) { break 2; }
F45::run(847966721, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U($l4 + 184);
F85::run($t28);
} while (false);
do {
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 === 0);
if ($t30) { break 1; }
$t31 = __loadI6432U($l4 + 208);
F85::run($t31);
} while (false);
$l6 = 0;
F78::run($l4, 0, 0, 0, 4, $l2, 0, 1695933443);
__storeI64($l4 + 168, 0);
__storeI32($l4 + 164, 0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t32);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 160, $t33);
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t34 = ($l13 === 0);
if ($t34) { break 1; }
do {
$t35 = __loadI328U((($l9 + $l6) & 0xFFFFFFFF));
$l15 = $t35;
$t36 = ($l15 > 16);
if ($t36) { break 1; }
$t37 = ((1 << ($l15 & 31)) & 0xFFFFFFFF) & 128000;
if ($t37) { break 3; }
} while (false);
F133::run(($l4 + 160) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 128, 0);
$t38 = F292::run($l2, 4, 1695933443);
$l25 = $t38;
$l3 = ($l25 & 0xFFFFFFFF);
$l6 = $l3;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI32($l6, $l14);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$t39 = ($l13 !== 0);
if ($t39) { continue 1; }
break;
}
$l13 = 0;
if (($addr = $l4 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t40;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t41;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l13;
$t42 = !(($l23 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t42) { break 2; }
$l27 = ($l23 & 0xFFFFFFFF);
$l15 = ($l21 + (($l27 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t43;
$t44 = ($l6 >= $l14);
if ($t44) { break 3; }
if (($addr = $l4 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t45;
$t46 = __loadI328U((($l5 + $l6) & 0xFFFFFFFF));
$l22 = $t46 & 255;
$l13 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t47 = ($l26 !== $l13);
if ($t47) { break 1; }
$l13 = $l26;
break 3;
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t48;
$t49 = ($l6 >= $l14);
if ($t49) { break 6; }
$t50 = __loadI328U((($l5 + $l6) & 0xFFFFFFFF));
$t51 = ($t50 !== $l22);
if ($t51) { break 2; }
do {
$t52 = !(($l23 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t52) { break 1; }
$t53 = __loadI328U((($l19 + $l6) & 0xFFFFFFFF));
$t54 = $t53;
if ($t54) { break 3; }
} while (false);
$l6 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l3 + $l6) & 0xFFFFFFFF), $l28);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t55 = __loadI32((($l17 + $l6) & 0xFFFFFFFF));
$t56 = ($t55 >= $l14);
if ($t56) { continue 1; }
break;
}
} while (false);
F133::run(($l4 + 136) & 0xFFFFFFFF, $l27);
F133::run(($l4 + 112) & 0xFFFFFFFF, ($l13 & 0xFFFFFFFF));
continue 1;
}
} while (false);
__storeI64($l4 + 104, $l2);
__storeI64($l4 + 96, $l2);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l5);
F284::run(($l4 + 88) & 0xFFFFFFFF);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t57;
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t58;
if (($addr = $l4 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t59;
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t60;
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t61;
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t62;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l13 = $l32;
$t63 = ($l13 === $l24);
if ($t63) { break 1; }
$l15 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l33 = ($l28 + $l15) & 0xFFFFFFFF;
if (($addr = $l33) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t64;
$t65 = (($l6 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t65) { break 2; }
F48::run(847966721, 666);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 === 0);
if ($t67) { break 1; }
F85::run($l30);
} while (false);
F85::run($l25 & 4294967295);
do {
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 === 0);
if ($t69) { break 1; }
F85::run($l27);
} while (false);
do {
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 === 0);
if ($t71) { break 1; }
F85::run($l28);
} while (false);
do {
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 === 0);
if ($t73) { break 1; }
F85::run($l21);
} while (false);
F85::run($l18 & 4294967295);
$l13 = $l16 & 4294967295;
break 23;
} while (false);
$t74 = __loadI32((($l21 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t74;
$l34 = $l20;
$t75 = !(($l34 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t75) { break 4; }
$l32 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t76 = __loadI328U((($l19 + $l20) & 0xFFFFFFFF));
$t77 = $t76;
if ($t77) { continue 1; }
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
$t78 = !(($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t78) { break 5; }
$t79 = __loadI32((($l27 + $l15) & 0xFFFFFFFF));
$t80 = ($t79 === 0);
if ($t80) { break 6; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = !(($l13 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t81) { break 8; }
$t82 = !(($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t82) { break 9; }
$l15 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t83 = __loadI32((($l28 + $l15) & 0xFFFFFFFF));
$l6 = $t83;
$l13 = $l6;
$l23 = (\is_int($v64 = $l26 - $l13) ? $v64 : __sub64($l26, $l13));
$l23 = ((($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? 0 : $l23;
$l22 = ($l27 + $l15) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t84;
$l13 = __sub64((((($l6 > $l15)) ? $l6 : $l15)), $l13);
$l6 = ($l21 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = ($l13 === 0);
if ($t85) { break 2; }
$t86 = ($l23 === 0);
if ($t86) { break 12; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run(($l4 + 64) & 0xFFFFFFFF, $t87);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t88 = __loadI6432U($l22);
$l13 = $t88;
$l23 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$t89 = (($l13 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t89) { break 11; }
$t90 = !(($l23 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t90) { break 12; }
$t91 = __loadI32((($l21 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t91;
$t92 = ($l6 >= $l14);
if ($t92) { break 13; }
do {
$t93 = __loadI32((($l17 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t93;
$t94 = ($l15 >= $l14);
if ($t94) { break 1; }
$t95 = __loadI6432U((($l3 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t95;
$t96 = (($l13 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t96) { continue 2; }
} while (false);
break;
}
$t97 = !(($l34 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t97) { break 13; }
$t98 = __loadI328U((($l30 + $l20) & 0xFFFFFFFF));
$l22 = $t98;
$l20 = $l7;
do {
if (($addr = $l33) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t99;
$t100 = ($l15 === 0);
if ($t100) { break 1; }
$l13 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$t101 = !(($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t101) { break 15; }
$t102 = __loadI32((($l21 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t102;
$t103 = !(($l15 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t103) { break 16; }
$t104 = __loadI328U((($l30 + $l15) & 0xFFFFFFFF));
$l20 = $t104;
} while (false);
$l15 = $l7;
do {
$t105 = __loadI328U((($l9 + $l6) & 0xFFFFFFFF));
$t106 = (((($t105 + 4294967276) & 0xFFFFFFFF) & 255) > 252);
if ($t106) { break 1; }
$l15 = $l7;
$l13 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$t107 = !(($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t107) { break 1; }
$t108 = __loadI32((($l21 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t108;
$t109 = !(($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t109) { break 17; }
$t110 = __loadI328U((($l30 + $l6) & 0xFFFFFFFF));
$l15 = $t110;
} while (false);
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t111;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t112;
$l20 = $l20 & 255;
$l6 = $l22 & 255;
$l15 = $l15 & 255;
F1021::run($l1, $l2, $l9, $l2, (($l13 === 0)) ? 1298688 : $l33, $l13, $l22, ((((($l20 > $l6)) ? $l20 : $l6) & 1) + 1) & 0xFFFFFFFF, ((((($l15 > $l6)) ? $l15 : $l6) & 1) + 1) & 0xFFFFFFFF, $l11, $l2, $l5, $l2);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = ($t113 === 0);
if ($t114) { continue 1; }
F85::run($l33);
continue 1;
}
} while (false);
F48::run(847966721, 577);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 597);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 674);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 686);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(847966721, 684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(847966721, 709);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 717);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 747);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 757);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l26 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
if (($addr = $l4 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t115;
$t116 = __loadI32((($l28 + (((($l24 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t116;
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
$l3 = ($l13 & 0xFFFFFFFF);
$t117 = __loadI328U((($l9 + $l3) & 0xFFFFFFFF));
$l6 = $t117;
$t118 = ($l6 > 16);
if ($t118) { break 1; }
$t119 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 110592;
if ($t119) { break 2; }
} while (false);
$l27 = ($l15 >> (8 & 31)) & 3;
$t120 = (((($l6 + 4294967279) & 0xFFFFFFFF) & 255) >= 3);
if ($t120) { break 2; }
__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
do {
$t121 = ($l27 === 0);
if ($t121) { break 1; }
__storeI328((($l11 + $l3) & 0xFFFFFFFF), $l27);
} while (false);
$t122 = ($l6 + 4294967278) & 0xFFFFFFFF;
if ($t122 === 0) { break 13; } elseif ($t122 === 1) { break 3; } else { break 4; }
} while (false);
__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
do {
do {
$t123 = ($l6 + 4294967283) & 0xFFFFFFFF;
if ($t123 === 0) { break 2; } elseif ($t123 === 1) { break 1; } elseif ($t123 === 2) { break 1; } elseif ($t123 === 3) { break 2; } else { break 1; }
} while (false);
$l15 = (($l15 & 255) + 2) & 0xFFFFFFFF;
$t124 = (($l15 & 255) === $l15);
if ($t124) { break 21; }
F45::run(847966721, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = (($l15 & 255) + 1) & 0xFFFFFFFF;
$t125 = (($l15 & 255) !== $l15);
if ($t125) { break 7; }
$l15 = $l15 | 1;
break 21;
} while (false);
$t126 = ($l6 + 4294967276) & 0xFFFFFFFF;
if ($t126 === 0) { break 3; } elseif ($t126 === 1) { break 5; } else { break 4; }
} while (false);
$t127 = F1018::run(($l1 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l2 - $l26) ? $v64 : __sub64($l2, $l26)), 1);
$t128 = (($t127 & 255) === 1);
if ($t128) { break 10; }
} while (false);
$l6 = (($l15 & 255) + 2) & 0xFFFFFFFF;
$t129 = (($l6 & 255) !== $l6);
if ($t129) { break 5; }
$l6 = $l6 & 510;
break 10;
} while (false);
do {
do {
$t130 = ($l22 === 0);
if ($t130) { break 1; }
$l22 = ($l22 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
$t131 = $l20;
if ($t131) { break 1; }
$l20 = 0;
break 2;
} while (false);
$l6 = ((($l28 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t132 = !(($l23 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t132) { break 1; }
$l23 = 1;
break 3;
} while (false);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
if (($addr = $l6 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t133 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t133;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t134 = (($l15 & 4) === 0);
if ($t134) { continue 1; }
break;
}
} while (false);
__storeI64($l4 + 216, $l23);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l21 = 0;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t135;
$t136 = ($l13 === 0);
if ($t136) { break 1; }
__storeI64($l4 + 192, (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1)));
if (($addr = $l4 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t138 = __loadI32((((($t137 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l6 = $t138;
$t139 = ($l6 >= $l14);
if ($t139) { break 7; }
__storeI32((($l17 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
__storeI328((($l19 + $l3) & 0xFFFFFFFF), 1);
} while (false);
$l22 = 0;
} while (false);
$l13 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$t140 = (($l23 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t140) { break 6; }
$t141 = __loadI32((($l28 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t141;
__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l6);
$l13 = $l26;
$l6 = ($l6 >> (8 & 31)) & 3;
$t142 = ($l6 === 0);
if ($t142) { continue 19; }
__storeI328((($l11 + $l3) & 0xFFFFFFFF), $l6);
break 10;
} while (false);
$t143 = ($l6 === 14);
if ($t143) { break 6; }
__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
$l13 = $l26;
$t144 = ($l6 === 10);
if ($t144) { continue 18; }
$l13 = $l26;
$t145 = ($l27 === 0);
if ($t145) { continue 18; }
__storeI328((($l11 + $l3) & 0xFFFFFFFF), $l27);
break 9;
} while (false);
__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l7);
do {
$t146 = (($l23 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t146) { break 1; }
__storeI64($l4 + 216, 1);
} while (false);
__storeI64($l4 + 192, 0);
$l13 = $l26;
$l20 = 0;
continue 18;
} while (false);
F45::run(847966721, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(847966721, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(847966721, 409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(847966721, 425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
$l13 = $l26;
$t147 = $l22;
if ($t147) { continue 12; }
do {
$t148 = ($l21 === 0);
if ($t148) { break 1; }
$l21 = ($l21 + 4294967295) & 0xFFFFFFFF;
break 12;
} while (false);
$l13 = $l26;
$l21 = 0;
$l22 = 0;
$t149 = $l15 & 1024;
if ($t149) { continue 12; }
$l13 = $l26;
$l21 = 0;
$l22 = 0;
$t150 = (($l23 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t150) { continue 12; }
$l13 = $l26;
$l21 = 0;
$l22 = 0;
$t151 = !(($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t151) { continue 12; }
__storeI64($l4 + 216, $l24);
break 5;
} while (false);
$l6 = (($l15 & 255) + 1) & 0xFFFFFFFF;
$t152 = (($l6 & 255) !== $l6);
if ($t152) { break 5; }
$l6 = $l6 | 1;
} while (false);
do {
$l6 = $l6 & 255;
$t153 = ($l6 > 125);
if ($t153) { break 1; }
$t154 = $l22;
if ($t154) { break 1; }
$t155 = ($l21 === 0);
if ($t155) { break 3; }
} while (false);
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$t156 = ($l22 === 0);
if ($t156) { break 5; }
} while (false);
$l13 = $l26;
continue 9;
} while (false);
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$t157 = ($l20 === 0);
if ($t157) { break 4; }
F133::run(($l4 + 208) & 0xFFFFFFFF, $l6 | 1024);
F133::run(($l4 + 184) & 0xFFFFFFFF, $l3);
} while (false);
$l13 = $l26;
continue 8;
} while (false);
F45::run(847966721, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(847966721, 321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(847966721, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l15 & 510;
} while (false);
do {
do {
do {
$l15 = $l15 & 255;
$t158 = ($l15 > 125);
if ($t158) { break 1; }
$t159 = ($l22 === 0);
if ($t159) { break 2; }
} while (false);
$l13 = $l26;
$t160 = $l22;
if ($t160) { continue 4; }
break 2;
} while (false);
$t161 = $l21;
if ($t161) { break 1; }
$l21 = 0;
F133::run(($l4 + 208) & 0xFFFFFFFF, ((($l6 === 15)) ? 256 : ((($l6 === 16)) ? 512 : 0)) | $l15);
break 2;
} while (false);
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$t162 = $l21;
if ($t162) { break 1; }
F45::run(847966721, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l26;
$l22 = 0;
continue 1;
}
break;
}
} while (false);
F85::run($l13);
} while (false);
F85::run($l10 & 4294967295);
do {
do {
$t163 = (($l12 & 1) === 0);
if ($t163) { break 1; }
$l13 = 0;
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = ((($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l2;
$l6 = ($l13 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t164 = ($l2 === $l13);
if ($t164) { break 3; }
$l23 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
do {
do {
$t165 = __loadI328U((($l9 + $l6) & 0xFFFFFFFF));
$l15 = $t165;
$t166 = ($l15 > 16);
if ($t166) { break 1; }
$t167 = ((1 << ($l15 & 31)) & 0xFFFFFFFF) & 128000;
if ($t167) { break 2; }
} while (false);
do {
$t168 = (($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t168) { break 1; }
F48::run(847966721, 862);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t169 = __loadI328U((($l5 + $l6) & 0xFFFFFFFF));
$l14 = $t169;
$l13 = $l23;
continue 3;
} while (false);
$t170 = ($l26 === $l13);
if ($t170) { break 4; }
__storeI328((($l5 + $l6) & 0xFFFFFFFF), $l14);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l13 = $l23;
continue 1;
}
break;
}
} while (false);
$l14 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l24 = 0;
$l23 = -1;
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t171 = ($l26 === $l31);
if ($t171) { break 1; }
do {
$t172 = ($l26 === $l2);
if ($t172) { break 1; }
$t173 = __loadI328U((($l9 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t174 = (((($t173 + 4294967275) & 0xFFFFFFFF) & 255) > 1);
if ($t174) { break 3; }
} while (false);
do {
$t175 = !(($l26 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t175) { break 1; }
__storeI328((($l5 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
} while (false);
$l13 = $l24;
$l6 = $l14;
$l15 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t176 = ($l13 === 0);
if ($t176) { break 3; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$t178 = (((($t177 + 4294967286) & 0xFFFFFFFF) & 255) > 10);
if ($t178) { break 3; }
do {
$t179 = !(($l23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t179) { break 1; }
__storeI328($l15, $l7);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(847966721, 924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l8 & 4294967295);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
break 4;
} while (false);
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
continue 1;
}
} while (false);
F48::run(847966721, 855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
}
}
