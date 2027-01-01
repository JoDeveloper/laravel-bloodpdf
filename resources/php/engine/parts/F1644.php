<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1644 {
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
$l11 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
do {
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2;
$t3 = ($l20 === 0);
if ($t3) { break 1; }
F78::run(($l11 + 120) & 0xFFFFFFFF, 0, 0, 0, 1, $l20, 0, 208398733);
if (($addr = $l11 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t4;
if (($addr = $l11 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t5;
F78::run(($l11 + 96) & 0xFFFFFFFF, 0, 0, 0, 4, $l20, 0, 208398733);
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t6;
if (($addr = $l11 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t7;
F78::run(($l11 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l20, 0, 208398733);
if (($addr = $l11 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t8;
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t9;
} while (false);
__storeI64($l11 + 376, $l15);
__storeI64($l11 + 368, 0);
__storeI32($l11 + 364, 0);
__storeI32($l11 + 360, $l14);
__storeI64($l11 + 352, $l19);
__storeI64($l11 + 344, 0);
__storeI32($l11 + 340, 0);
__storeI32($l11 + 336, $l18);
$l21 = 65535;
$l14 = 0;
$l15 = 0;
$l22 = 0;
$l23 = 65535;
$l24 = 65535;
$l25 = 65535;
$l26 = 65535;
$l27 = 4294967295;
$l28 = 4294967295;
$l29 = 4294967295;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l20 === $l15);
if ($t10) { break 2; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l12 + 16) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t12;
$l30 = (int)(($l19 < -6917529027641081856));
$l31 = ($l12 + 8) & 0xFFFFFFFF;
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = F1750::run(($l30) ? $l12 : $t11, ($l30) ? (((($l19 >> 56) & 255)) & 31) : $t13, 0);
$l19 = $t14;
$t15 = F74::run(($l11 + 336) & 0xFFFFFFFF, 8, 208398733);
__storeI64($t15, $l19);
do {
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t16;
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (int)(($l19 < -6917529027641081856));
$l19 = __add64((($l18) ? (((($l19 >> 56) & 255)) & 31) : $t17), -2);
$t18 = ((9 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l18) ? $l12 : $t19;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t20 = ($l19 & 0xFFFFFFFF);
if ($t20 === 0) { break 1; } elseif ($t20 === 1) { break 4; } elseif ($t20 === 2) { break 3; } elseif ($t20 === 3) { break 2; } elseif ($t20 === 4) { break 7; } elseif ($t20 === 5) { break 10; } elseif ($t20 === 6) { break 10; } elseif ($t20 === 7) { break 10; } elseif ($t20 === 8) { break 10; } elseif ($t20 === 9) { break 8; } else { break 1; }
} while (false);
do {
if (($addr = $l18) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l18 = $t21;
$t22 = ($l18 !== 25705);
if ($t22) { break 1; }
$l29 = $l14;
break 10;
} while (false);
$t23 = ($l18 === 25716);
if ($t23) { break 4; }
$t24 = ($l18 === 26740);
if ($t24) { break 5; }
$t25 = ($l18 !== 29300);
if ($t25) { break 9; }
$l21 = ($l15 & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t26 = __loadI6432U((($l18 + 1) & 0xFFFFFFFF));
$t27 = __loadI6432U($l18);
$l19 = ($t26 << (32 & 63)) | $t27;
$t28 = ($l19 !== 7308349836258538611);
if ($t28) { break 1; }
$l27 = $l14;
break 9;
} while (false);
$t29 = ($l19 === 8315171538478069106);
if ($t29) { break 7; }
$t30 = ($l19 !== 8319100055103564899);
if ($t30) { break 8; }
$l28 = $l14;
break 8;
} while (false);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = (($t31 === 1819112552)) ? (($l15 & 0xFFFFFFFF)) : $l26;
break 7;
} while (false);
$t32 = __loadI6416U($l18);
$t33 = __loadI648U((($l18 + 2) & 0xFFFFFFFF));
$l25 = ((($t32 | ($t33 << (16 & 63))) === 6906978)) ? (($l15 & 0xFFFFFFFF)) : $l25;
break 6;
} while (false);
$l24 = ($l15 & 0xFFFFFFFF);
break 5;
} while (false);
$l23 = ($l15 & 0xFFFFFFFF);
break 4;
} while (false);
$t34 = __loadI6432U((($l18 + 2) & 0xFFFFFFFF));
$t35 = __loadI6432U($l18);
$l19 = ($t34 << (32 & 63)) | $t35;
$l22 = (((int)(($l19 === 7955443181119365494))) | ((int)(($l19 === 8243105135445831522)))) | $l22;
break 3;
} while (false);
$t36 = F21::run($l18, 1056875, 11);
$t37 = $t36;
if ($t37) { break 2; }
} while (false);
$l22 = 1;
} while (false);
__storeI64($l11 + 160, 0);
__storeI64($l11 + 152, 165);
__storeI32($l11 + 148, 0);
__storeI32($l11 + 144, 1084482);
$t38 = F383::run(($l11 + 144) & 0xFFFFFFFF, $l12);
__storeI328((($l17 + $l14) & 0xFFFFFFFF), $t38 & 1);
$t39 = F378::run($l2, $l12);
$l19 = $t39;
$t40 = F74::run(($l11 + 360) & 0xFFFFFFFF, 4, 208398733);
__storeI32($t40, ((($l19 & 255) === 1)) ? ((((($l19 >> 32) & 4294967295)) & 0xFFFFFFFF)) : 4294967295);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
do {
$l2 = (int)(($l13 === 0));
$t41 = $l2;
if ($t41) { break 1; }
$l34 = 0;
$l35 = 0;
$t42 = (($l7 & 1) === 0);
if ($t42) { break 1; }
$t43 = F267::run($l13, 4, 208398733);
$l35 = ($t43 & 0xFFFFFFFF);
$l34 = $l13;
} while (false);
do {
$t44 = $l2;
if ($t44) { break 1; }
$t45 = (($l8 & 1) === 0);
if ($t45) { break 1; }
$t46 = F267::run($l13, 4, 208398733);
$l32 = ($t46 & 0xFFFFFFFF);
$l33 = $l13;
} while (false);
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
do {
$t47 = $l2;
if ($t47) { break 1; }
$l38 = 0;
$l39 = 0;
$t48 = (($l9 & 1) === 0);
if ($t48) { break 1; }
$t49 = F292::run($l13, 4, 208398733);
$l39 = ($t49 & 0xFFFFFFFF);
do {
$l12 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t50 = ($l12 === 0);
if ($t50) { break 1; }
__fill($__bloodpdfEngineM, $l39, 255, $l12);
} while (false);
$l38 = $l13;
} while (false);
do {
do {
$t51 = ($l2 === 0);
if ($t51) { break 1; }
$l40 = 0;
break 2;
} while (false);
$l40 = 0;
$t52 = (($l10 & 1) === 0);
if ($t52) { break 1; }
$t53 = F267::run($l13, 4, 208398733);
$l36 = ($t53 & 0xFFFFFFFF);
$t54 = F267::run($l13, 4, 208398733);
$l40 = ($t54 & 0xFFFFFFFF);
$l37 = $l13;
} while (false);
do {
do {
$l41 = (($l7 | $l8) | $l9) & 1;
$t55 = $l41;
if ($t55) { break 1; }
$t56 = (($l10 & 1) === 0);
if ($t56) { break 2; }
} while (false);
__storeI64($l11 + 328, 0);
__storeI64($l11 + 320, 0);
__storeI64($l11 + 312, 0);
__storeI64($l11 + 288, 0);
__storeI64($l11 + 296, 0);
__storeI64($l11 + 304, 0);
__storeI64($l11 + 264, 0);
__storeI64($l11 + 272, 0);
__storeI64($l11 + 280, 0);
$l42 = $l21 & 65535;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l15 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l15 & 0xFFFFFFFF);
$l18 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l14 = (((($l12 * 28) & 0xFFFFFFFF)) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t57 = ($l13 !== $l15);
if ($t57) { break 1; }
do {
if (($addr = $l11 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 === 0);
if ($t59) { break 1; }
F85::run($l44);
} while (false);
do {
if (($addr = $l11 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 === 0);
if ($t61) { break 1; }
F85::run($l43);
} while (false);
if (($addr = $l11 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 === 0);
if ($t63) { break 8; }
$t64 = __loadI6432U($l11 + 312);
F85::run($t64);
break 8;
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t65;
$l12 = ($l30 + $l14) & 0xFFFFFFFF;
$l14 = ($l14 + 28) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t66;
$t67 = ($l12 === 4294967295);
if ($t67) { continue 1; }
break;
}
do {
$t68 = ($l47 === 0);
if ($t68) { break 1; }
__storeI64($l11 + 320, 0);
} while (false);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l12 === 4294967295);
if ($t69) { break 2; }
$t70 = !(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t70) { break 3; }
do {
$l14 = ($l30 + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t71 = __loadI328U((($l14 + 26) & 0xFFFFFFFF));
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
$t73 = F74::run(($l11 + 312) & 0xFFFFFFFF, 4, 208398733);
__storeI32($t73, $l12);
} while (false);
$t74 = __loadI32((($l14 + 8) & 0xFFFFFFFF));
$l12 = $t74;
continue 1;
}
} while (false);
if (($addr = $l11 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t75;
$l48 = ($l47 & 0xFFFFFFFF);
$t76 = ($l48 === 0);
if ($t76) { continue 4; }
$l49 = (($l5 === $l18)) ? $l6 : 0;
$l21 = (($l3 === $l18)) ? $l4 : 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t77 = ($l41 === 0);
if ($t77) { break 1; }
$l12 = ($l21 + $l48) & 0xFFFFFFFF;
$l50 = ($l12 + $l49) & 0xFFFFFFFF;
$l51 = (int)(($l50 < $l12));
$l52 = (int)(($l12 < $l21));
$l31 = 4294967295;
$l18 = 0;
if (($addr = $l11 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t78;
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l19 === 0);
if ($t79) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t80;
$l53 = $l12;
do {
$t81 = (($l7 & 1) === 0);
if ($t81) { break 1; }
$l54 = ($l21 + $l18) & 0xFFFFFFFF;
$t82 = ($l54 < $l21);
if ($t82) { break 10; }
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$t83 = ($l54 === 0);
if ($t83) { break 9; }
$t84 = !(($l53 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t84) { break 8; }
__storeI32((($l35 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l54);
} while (false);
do {
$t85 = (($l8 & 1) === 0);
if ($t85) { break 1; }
$t86 = $l52;
if ($t86) { break 7; }
$t87 = $l51;
if ($t87) { break 6; }
$t88 = !(($l53 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t88) { break 5; }
__storeI32((($l32 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l50);
} while (false);
do {
$t89 = (($l9 & 1) === 0);
if ($t89) { break 1; }
$t90 = !(($l53 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t90) { break 4; }
__storeI32((($l39 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
} while (false);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l31 = $l12;
continue 1;
}
} while (false);
$t91 = (($l10 & 1) === 0);
if ($t91) { continue 11; }
do {
do {
do {
$t92 = ($l48 !== 1);
if ($t92) { break 1; }
$t93 = ($l47 === 0);
if ($t93) { break 3; }
if (($addr = $l11 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t94;
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t95;
$t96 = !(($l12 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t96) { break 2; }
$l12 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l36 + $l12) & 0xFFFFFFFF), 1);
__storeI32((($l40 + $l12) & 0xFFFFFFFF), 1);
break 13;
} while (false);
do {
$t97 = ($l46 === 0);
if ($t97) { break 1; }
__storeI64($l11 + 296, 0);
} while (false);
do {
$t98 = ($l45 === 0);
if ($t98) { break 1; }
__storeI64($l11 + 272, 0);
} while (false);
$l46 = 0;
if (($addr = $l11 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t99;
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
$t100 = ($l46 === $l47);
if ($t100) { break 1; }
$t101 = __loadI32((($l31 + (((($l46 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t101;
$l45 = $l54;
$t102 = !(($l45 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t102) { break 2; }
$l46 = (\is_int($v64 = $l46 + 1) ? $v64 : __add64($l46, 1));
$t103 = __loadI3216U((((($l30 + ((($l54 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l18 = $t103;
$l19 = 0;
$l14 = 0;
if (($addr = $l11 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t104;
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t105;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l53 === $l19);
if ($t106) { break 2; }
do {
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 === ($l18 & 65535));
if ($t108) { break 1; }
$l12 = ($l12 + 2) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
continue 2;
} while (false);
break;
}
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = (($l19 ^ \PHP_INT_MIN) < ($t109 ^ \PHP_INT_MIN));
if ($t110) { break 7; }
F48::run(104199366, 412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t111 = F74::run(($l11 + 288) & 0xFFFFFFFF, 2, 208398733);
__storeI3216($t111, $l18);
$l12 = 1;
$t112 = F74::run(($l11 + 264) & 0xFFFFFFFF, 4, 208398733);
__storeI32($t112, 1);
$t113 = !(($l45 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t113) { break 20; }
break 7;
} while (false);
$l53 = 0;
if (($addr = $l11 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t114;
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t115;
if (($addr = $l11 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t116;
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t117;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t118 = ($l53 === $l47);
if ($t118) { break 21; }
$t119 = __loadI32((($l31 + (((($l53 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t119;
$l55 = $l54;
$t120 = !(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t120) { break 3; }
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : __add64($l53, 1));
$l19 = 0;
$l14 = 0;
$t121 = __loadI3216U((((($l30 + ((($l54 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l18 = $t121 & 65535;
$l12 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l46 === $l19);
if ($t122) { continue 2; }
do {
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 !== $l18);
if ($t124) { break 1; }
$t125 = !(($l19 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN));
if ($t125) { break 6; }
$t126 = !(($l55 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t126) { break 7; }
$t127 = __loadI32((($l44 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32((($l40 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t127);
continue 3;
} while (false);
$l12 = ($l12 + 2) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
continue 1;
}
break;
}
} while (false);
F48::run(104199366, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 449);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 469);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 465);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t128 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t129 + 1) & 0xFFFFFFFF;
$t130 = ($l12 === 0);
if ($t130) { break 3; }
__storeI32($l14, $l12);
$t131 = (($l45 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t131) { break 1; }
F48::run(104199366, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32((($l36 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
continue 1;
}
} while (false);
F45::run(104199366, 411);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 350);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 323);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 310);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 434);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t132 = (($l21 | $l49) === 0);
if ($t132) { continue 1; }
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t133 = ($l19 === 0);
if ($t133) { continue 2; }
do {
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t134;
$l53 = $l12;
$t135 = !(($l53 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t135) { break 1; }
do {
$t136 = __loadI3216U((((($l30 + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t137 = ($t136 !== $l42);
if ($t137) { break 1; }
$t138 = !(($l53 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t138) { break 5; }
$l14 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l18 = ($l36 + $l14) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t139;
$l54 = ($l12 + $l21) & 0xFFFFFFFF;
$t140 = ($l54 < $l12);
if ($t140) { break 6; }
__storeI32($l18, $l54);
$l18 = ($l40 + $l14) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t141;
$l12 = ($l14 + $l21) & 0xFFFFFFFF;
$t142 = ($l12 < $l14);
if ($t142) { break 7; }
$l14 = ($l12 + $l49) & 0xFFFFFFFF;
$t143 = ($l14 < $l12);
if ($t143) { break 8; }
__storeI32($l18, $l14);
} while (false);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l31 = ($l31 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F48::run(104199366, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 506);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 515);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 514);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0;
$l12 = 0;
$l14 = 0;
$l19 = 0;
do {
$t144 = $l2;
if ($t144) { break 1; }
F78::run(($l11 + 48) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 208398733);
if (($addr = $l11 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t145;
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t146;
} while (false);
__storeI64($l11 + 256, $l19);
__storeI64($l11 + 248, 0);
__storeI32($l11 + 244, 0);
__storeI32($l11 + 240, $l14);
do {
$t147 = $l2;
if ($t147) { break 1; }
F78::run(($l11 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 208398733);
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t148;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t149;
} while (false);
__storeI64($l11 + 232, $l15);
$l45 = 0;
__storeI64($l11 + 224, 0);
__storeI32($l11 + 220, 0);
__storeI32($l11 + 216, $l12);
$l2 = ($l1 + 192) & 0xFFFFFFFF;
if (($addr = $l11 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t150;
if (($addr = $l11 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t151;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t152 = ($l45 !== $l13);
if ($t152) { break 1; }
do {
if (($addr = $l11 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t154 = ($t153 === 0);
if ($t154) { break 1; }
F85::run($l31);
} while (false);
__storeI3216($l0 + 234, $l23);
__storeI3216($l0 + 232, $l24);
__storeI3216($l0 + 230, $l25);
__storeI3216($l0 + 228, $l26);
__storeI32($l0 + 224, $l27);
__storeI32($l0 + 220, $l28);
__storeI32($l0 + 216, $l29);
__storeI64($l0 + 112, $l37);
__storeI64($l0 + 104, $l37);
__storeI32($l0 + 100, 0);
__storeI32($l0 + 96, $l40);
__storeI64($l0 + 88, $l37);
__storeI64($l0 + 80, $l37);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l36);
__storeI64($l0 + 64, $l38);
__storeI64($l0 + 56, $l38);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l39);
__storeI64($l0 + 40, $l33);
__storeI64($l0 + 32, $l33);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l32);
__storeI64($l0 + 16, $l34);
__storeI64($l0 + 8, $l34);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l35);
__storeI328($l0 + 236, $l22 & 1);
__storeI64($l0 + 136, $l16);
__storeI64($l0 + 128, $l20);
__storeI32($l0 + 124, 0);
__storeI32($l0 + 120, $l17);
if (($addr = $l11 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 144, $t155);
if (($addr = $l11 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 152, $t156);
if (($addr = $l11 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 160, $t157);
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 168, $t158);
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 176, $t159);
if (($addr = $l11 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 184, $t160);
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 192, $t161);
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 200, $t162);
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 208, $t163);
$__bloodpdfEngineG0 = ($l11 + 384) & 0xFFFFFFFF;
return;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = ($l45 & 0xFFFFFFFF);
$l12 = ($t164 + ((($l30 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t165;
if (($addr = $l12 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l18 = $t166;
$l55 = 0;
$l15 = 0;
do {
do {
do {
do {
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t167;
$t168 = ($l12 === 4294967295);
if ($t168) { break 1; }
$l15 = -1;
$l19 = $l12;
$t169 = !(($l19 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN));
if ($t169) { break 1; }
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t171 = !(($l19 ^ \PHP_INT_MIN) < ($t170 ^ \PHP_INT_MIN));
if ($t171) { break 3; }
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = !(($l19 ^ \PHP_INT_MIN) < ($t172 ^ \PHP_INT_MIN));
if ($t173) { break 2; }
if (($addr = $l11 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l12 << (3 & 31)) & 0xFFFFFFFF;
$t175 = __loadI64((($t174 + $l12) & 0xFFFFFFFF));
if (($addr = $l11 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t177 = __loadI64((($t176 + $l12) & 0xFFFFFFFF));
$l15 = $t175 | $t177;
} while (false);
$t178 = F74::run(($l11 + 216) & 0xFFFFFFFF, 8, 208398733);
__storeI64($t178, $l15);
$t179 = (($l14 & 255) !== 1);
if ($t179) { break 3; }
$l55 = 0;
do {
do {
$l15 = $l18;
$t180 = !(($l15 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t180) { break 1; }
$t181 = !(($l15 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t181) { break 2; }
$t182 = __loadI64((($l31 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l55 = $t182;
} while (false);
F977::run(($l11 + 192) & 0xFFFFFFFF, $l1, $l30, $l28);
if (($addr = $l11 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t183 = \ord($__bloodpdfEngineM[$addr]);
$t184 = ($t183 !== 1);
if ($t184) { break 4; }
do {
if (($addr = $l11 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t185;
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t186;
$t187 = (($l15 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t187) { break 1; }
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t188;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t190 = __ltu64(((($l53 < -6917529027641081856)) ? (((($l53 >> 56) & 255)) & 31) : $t189), $l15);
if ($t190) { break 1; }
F521::run($l11, $l2, $l19, $l15, 0, 208398733);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t191;
__storeI64($l11 + 184, $l57);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t192;
__storeI64($l11 + 176, $l15);
if (($addr = $l11 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 172, $t193);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t194;
__storeI32($l11 + 168, $l12);
$l14 = (int)(($l57 < -6917529027641081856));
$l46 = ($l14) ? (((($l57 >> 56) & 255)) & 31) : $l15;
$l14 = ($l14) ? (($l11 + 168) & 0xFFFFFFFF) : $l12;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t195 = !(($l15 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t195) { break 1; }
$l12 = ($l14 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t196 = ($l46 !== $l15);
if ($t196) { break 1; }
$l47 = $l46;
break 4;
} while (false);
do {
$t197 = __loadI648U($l12);
$l19 = $t197;
$t198 = ((32 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t198) { break 1; }
$t199 = (((((__shru64(4294981120, $l19)) & 0xFFFFFFFF)) & 1) === 0);
if ($t199) { break 1; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 2;
} while (false);
break;
}
$l47 = $l15;
break 2;
} while (false);
$t200 = ($l57 < 1);
if ($t200) { break 7; }
F64::run(($l11 + 168) & 0xFFFFFFFF);
break 7;
} while (false);
$l15 = ((($l47 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN))) ? $l46 : $l47;
$l18 = ($l47 & 0xFFFFFFFF);
$l12 = ($l14 + $l18) & 0xFFFFFFFF;
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t201 = ($l15 === $l19);
if ($t201) { break 1; }
$t202 = __loadI648U($l12);
$l53 = $t202;
$t203 = ((32 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN));
if ($t203) { break 2; }
$t204 = (((((__shru64(4294981120, $l53)) & 0xFFFFFFFF)) & 1) === 0);
if ($t204) { break 2; }
$l15 = $l19;
} while (false);
$t205 = !(($l47 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t205) { continue 3; }
$t206 = F1750::run(($l14 + $l18) & 0xFFFFFFFF, (\is_int($v64 = $l15 - $l47) ? $v64 : __sub64($l15, $l47)), 1);
$l55 = $t206 | $l55;
continue 3;
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
continue 1;
}
break;
}
} while (false);
F48::run(104199366, 601);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 563);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 559);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l45 = (\is_int($v64 = $l45 + 1) ? $v64 : __add64($l45, 1));
$t207 = F74::run(($l11 + 240) & 0xFFFFFFFF, 8, 208398733);
__storeI64($t207, $l55);
continue 1;
}
}
}
