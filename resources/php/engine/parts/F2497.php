<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2497 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F78::run(($l4 + 112) & 0xFFFFFFFF, 0, 0, 0, 152, $l2, 0, 3030358589);
if (($addr = $l4 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
} while (false);
__storeI64($l4 + 152, $l6);
__storeI64($l4 + 144, 0);
__storeI32($l4 + 140, 0);
__storeI32($l4 + 136, $l5);
$l7 = -$l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = __loadF64((($l1 + 56) & 0xFFFFFFFF));
$l8 = $t4;
$t5 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l9 = $t5;
$t6 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l10 = $t6;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
do {
do {
do {
$t8 = __loadI328U((($l1 + 64) & 0xFFFFFFFF));
$t9 = $t8 & 1;
if ($t9) { break 1; }
F2498::run(($l4 + 96) & 0xFFFFFFFF, $l9 - $l11, $l8 - $l10);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
do {
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t11;
$t12 = ($l13 != (0.0));
if ($t12) { break 1; }
$t13 = ($l12 == (0.0));
if ($t13) { break 4; }
} while (false);
$l14 = ($l3 * $l13) * (15.625);
$l15 = $l8 + $l14;
$l16 = ($l12 * $l7) * (15.625);
$l17 = $l9 + $l16;
$l18 = $l10 + $l14;
$l19 = $l11 + $l16;
$l20 = 0;
$l21 = 0.0;
$l22 = $l16;
$l23 = $l12;
$l24 = $l13;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = $l14;
break 2;
} while (false);
$t14 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l29 = $t14;
$t15 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l30 = $t15;
$t16 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l31 = $t16;
$l14 = $l31 - $l11;
$t17 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l32 = $t17;
$l16 = $l32 - $l10;
F2498::run(($l4 + 80) & 0xFFFFFFFF, $l14, $l16);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t18;
do {
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t19;
$t20 = ($l24 != (0.0));
if ($t20) { break 1; }
$t21 = ($l23 != (0.0));
if ($t21) { break 1; }
F2498::run(($l4 + 64) & 0xFFFFFFFF, $l30 - $l11, $l29 - $l10);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t22;
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t23;
} while (false);
do {
$t24 = ($l24 != (0.0));
if ($t24) { break 1; }
$t25 = ($l23 != (0.0));
if ($t25) { break 1; }
F2498::run(($l4 + 48) & 0xFFFFFFFF, $l9 - $l11, $l8 - $l10);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t26;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t27;
} while (false);
$l22 = $l9 - $l30;
$l28 = $l8 - $l29;
F2498::run(($l4 + 32) & 0xFFFFFFFF, $l22, $l28);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t28;
do {
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t29;
$t30 = ($l13 != (0.0));
if ($t30) { break 1; }
$t31 = ($l12 != (0.0));
if ($t31) { break 1; }
F2498::run(($l4 + 16) & 0xFFFFFFFF, $l9 - $l31, $l8 - $l32);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t32;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t33;
} while (false);
F2498::run($l4, (($l14 * (0.75)) + (($l30 - $l31) * (1.5))) + ($l22 * (0.75)), (($l16 * (0.75)) + (($l29 - $l32) * (1.5))) + ($l28 * (0.75)));
$l5 = ((int)(($l13 == (0.0)))) & ((int)(($l12 == (0.0))));
$l13 = ($l5) ? $l24 : $l13;
$l28 = ($l3 * $l13) * (15.625);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t34;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t36 = $l14;
$t37 = (int)(($l14 == (0.0)));
$l14 = $t35;
$l20 = $t37 & ((int)(($l14 == (0.0))));
$l33 = ($l3 * (($l20) ? $l24 : $t36)) * (15.625);
$l21 = $l29 + (($l28 + $l33) * (0.5));
$l12 = ($l5) ? $l23 : $l12;
$l16 = ($l12 * $l7) * (15.625);
$l34 = ((($l20) ? $l23 : $l14) * $l7) * (15.625);
$l25 = $l30 + (($l16 + $l34) * (0.5));
$l15 = $l8 + $l28;
$l17 = $l9 + $l16;
$l14 = ($l3 * $l24) * (15.625);
$l26 = $l32 + (($l14 + $l33) * (0.5));
$l22 = ($l23 * $l7) * (15.625);
$l27 = $l31 + (($l22 + $l34) * (0.5));
$l18 = $l10 + $l14;
$l19 = $l11 + $l22;
$l20 = 1;
$l35 = ($l23 * $l13) - ($l24 * $l12);
$t38 = (((int)(((\abs($l35)) > (0.02)))) === 0);
if ($t38) { break 1; }
$l32 = __fdiv((((((((($l10 * (0.125)) + ($l32 * (0.375))) + ($l29 * (0.375))) + ($l8 * (0.125))) + $l33) * (8.0)) - ($l18 * (4.0))) - ($l15 * (4.0))), (3.0));
$l30 = __fdiv((((((((($l11 * (0.125)) + ($l31 * (0.375))) + ($l30 * (0.375))) + ($l9 * (0.125))) + $l34) * (8.0)) - ($l19 * (4.0))) - ($l17 * (4.0))), (3.0));
$l29 = __fdiv((($l13 * $l32) - ($l12 * $l30)), $l35);
$l11 = $l9 - $l11;
$l10 = $l8 - $l10;
$l31 = (sqrt((($l11 * $l11) + ($l10 * $l10)))) + (1.0);
$l10 = $l31 * (-0.5);
$t39 = (((int)(($l29 >= $l10))) === 0);
if ($t39) { break 1; }
$l11 = __fdiv((($l24 * $l32) - ($l23 * $l30)), $l35);
$t40 = (((int)(($l11 >= $l10))) === 0);
if ($t40) { break 1; }
$l10 = $l31 * (3.0);
$t41 = (((int)(((\abs($l29)) < $l10))) === 0);
if ($t41) { break 1; }
$t42 = (((int)(((\abs($l11)) < $l10))) === 0);
if ($t42) { break 1; }
$l21 = $l15 - ($l12 * $l11);
$l25 = $l17 - ($l13 * $l11);
$l26 = $l18 + ($l23 * $l29);
$l27 = $l19 + ($l24 * $l29);
} while (false);
$t43 = F74::run(($l4 + 136) & 0xFFFFFFFF, 152, 3030358589);
$l5 = $t43;
__storeI328($l5 + 144, $l20);
__storeF64($l5 + 136, $l8);
__storeF64($l5 + 128, $l9);
__storeF64($l5 + 120, $l28);
__storeF64($l5 + 112, $l16);
__storeF64($l5 + 104, $l14);
__storeF64($l5 + 96, $l22);
__storeF64($l5 + 88, $l12);
__storeF64($l5 + 80, $l13);
__storeF64($l5 + 72, $l23);
__storeF64($l5 + 64, $l24);
__storeF64($l5 + 56, $l15);
__storeF64($l5 + 48, $l17);
__storeF64($l5 + 40, $l21);
__storeF64($l5 + 32, $l25);
__storeF64($l5 + 24, $l26);
__storeF64($l5 + 16, $l27);
__storeF64($l5 + 8, $l18);
__storeF64($l5, $l19);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l2 = 0;
do {
do {
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t44;
$t45 = ($l6 !== 0);
if ($t45) { break 1; }
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 === 0);
if ($t47) { break 2; }
$t48 = __loadI6432U($l4 + 136);
F85::run($t48);
break 2;
} while (false);
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t49;
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1444::run($l0, $t50, $t51, 1244352);
$l1 = 1;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t52 = ($l6 === $l2);
if ($t52) { break 1; }
$l5 = ($l36 + $l20) & 0xFFFFFFFF;
$t53 = __loadF64((($l5 + 136) & 0xFFFFFFFF));
$l14 = $t53;
$t54 = __loadF64((($l5 + 128) & 0xFFFFFFFF));
$l16 = $t54;
$t55 = __loadF64((($l5 + 120) & 0xFFFFFFFF));
$l12 = $t55;
$t56 = __loadF64((($l5 + 112) & 0xFFFFFFFF));
$l13 = $t56;
$t57 = __loadF64((($l5 + 88) & 0xFFFFFFFF));
$l10 = $t57;
$t58 = __loadF64((($l5 + 80) & 0xFFFFFFFF));
$l11 = $t58;
$t59 = __loadF64((($l5 + 56) & 0xFFFFFFFF));
$l23 = $t59;
$t60 = __loadF64((($l5 + 48) & 0xFFFFFFFF));
$l24 = $t60;
$l37 = 1244184;
do {
$t61 = __loadI328U((($l5 + 144) & 0xFFFFFFFF));
$t62 = (($t61 & 1) === 0);
if ($t62) { break 1; }
$t63 = __loadF64((($l5 + 32) & 0xFFFFFFFF));
$l8 = $t63;
$t64 = __loadF64((($l5 + 40) & 0xFFFFFFFF));
$l9 = $t64;
$t65 = __loadF64((($l5 + 16) & 0xFFFFFFFF));
$t66 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
F1444::run($l0, $t65, $t66, 1244232);
F1444::run($l0, $l8, $l9, 1244232);
$l37 = 1244280;
} while (false);
F1444::run($l0, $l24, $l23, $l37);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l5 = ($l36 + (__mul32((((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l1 : 0), 152))) & 0xFFFFFFFF;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t67;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t68;
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l11 * $t69) - ($l10 * $t70);
$l37 = (int)(($l10 < (-0.0001)));
$l38 = (int)(($l10 > (0.0001)));
$l39 = (int)(($l3 > (0.0)));
$t71 = ((($l39) ? $l37 : $l38) !== 1);
if ($t71) { break 2; }
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t72;
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t73;
$l10 = (($l13 * $l23) + (244.140625)) + ($l12 * $l24);
$t74 = (((int)(($l10 > (0.0001)))) === 0);
if ($t74) { break 3; }
$l10 = __fdiv((244.140625), $l10);
$l23 = ($l13 + $l23) * $l10;
$l24 = ($l12 + $l24) * $l10;
$t75 = (((int)(((($l23 * $l23) + ($l24 * $l24)) <= (3906.25)))) === 0);
if ($t75) { break 3; }
F1444::run($l0, $l16 + $l23, $l14 + $l24, 1244184);
break 3;
} while (false);
do {
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 === 0);
if ($t77) { break 1; }
F85::run($l36);
} while (false);
F98::run($l0, 1094152, 2);
break 5;
} while (false);
do {
$t78 = ($l39) ? $l38 : $l37;
if ($t78) { break 1; }
$l24 = $l9 - $l24;
$l23 = $l8 - $l23;
$t79 = (((int)(((($l24 * $l24) + ($l23 * $l23)) > (0.01)))) === 0);
if ($t79) { break 3; }
break 2;
} while (false);
F1444::run($l0, $l16, $l14, 1244184);
} while (false);
F1444::run($l0, $l9, $l8, 1244184);
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l20 = ($l20 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
}
}
