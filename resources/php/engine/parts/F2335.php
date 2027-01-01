<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2335 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
$t1 = (((int)(($l13 === 0))) === 0);
if ($t1) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t2, $t3, $t4);
break 2;
} while (false);
if (($addr = $l1 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
if (($addr = $l1 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t6;
F804::run(($l12 + 456) & 0xFFFFFFFF, $l1, $l14, $l15);
if (($addr = $l12 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 468) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = F811::run($t7, $t8);
$l16 = $t9;
if (($addr = $l12 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 484) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = F811::run($t10, $t11);
$l17 = $t12;
if (($addr = $l12 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 500) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = F811::run($t13, $t14);
$l18 = $t15;
if (($addr = $l12 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 516) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = F811::run($t16, $t17);
$l19 = $t18;
if (($addr = $l1 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t19;
$l21 = 0.0;
$l22 = 0.0;
do {
if (($addr = $l12 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t20;
if (($addr = $l12 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l14 - $l23) - $t21;
$t22 = (((int)(($l14 >= (0.0)))) === 0);
if ($t22) { break 1; }
$l22 = $l14;
$t23 = ($l14 != (0.0));
if ($t23) { break 1; }
$l22 = 0.0;
} while (false);
$l24 = $l20 + $l23;
do {
if (($addr = $l12 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t24;
if (($addr = $l12 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = ((($l22 - $l19) - $l17) - $l14) - $t25;
$t26 = (((int)(($l20 >= (0.0)))) === 0);
if ($t26) { break 1; }
$l21 = $l20;
$t27 = ($l20 != (0.0));
if ($t27) { break 1; }
$l21 = 0.0;
} while (false);
$l25 = ($l12 + 504) & 0xFFFFFFFF;
$l26 = ($l12 + 488) & 0xFFFFFFFF;
$l27 = ($l12 + 472) & 0xFFFFFFFF;
$l28 = 0;
$l29 = 0;
F78::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 16, $l13, 0, 607748155);
__storeI64($l12 + 440, 0);
__storeI32($l12 + 436, 0);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 448, $t28);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l12 + 432, $t29);
$l30 = ((($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l13 : $l4;
$l31 = $l21 + (0.5);
$l32 = ($l19 + $l24) + $l14;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t30;
$l34 = 0.0;
$l35 = 0.0;
$l23 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = ($l29 & 0xFFFFFFFF);
$l37 = ($l3 + $l36) & 0xFFFFFFFF;
$l38 = (($l36 * 104) & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t31 = ($l13 === $l29);
if ($t31) { break 1; }
$l39 = 0;
do {
$t32 = !(($l29 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
if (($addr = $l37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l39 = $t33;
} while (false);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t34;
$l41 = ($l33 + $l38) & 0xFFFFFFFF;
$t35 = __loadI32((($l41 + 88) & 0xFFFFFFFF));
$l36 = $t35;
$t36 = !(($l36 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t36) { break 2; }
if (($addr = $l6 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t37;
$l36 = ($l42 + ((($l36 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l36 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t38;
$l43 = 0.0;
do {
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t39;
$t40 = (((int)(($l21 >= (0.0)))) === 0);
if ($t40) { break 1; }
$l43 = $l21;
$t41 = ($l21 != (0.0));
if ($t41) { break 1; }
$l43 = 0.0;
} while (false);
if (($addr = $l36 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t42;
do {
do {
$t43 = (((int)(($l14 >= (0.0)))) === 0);
if ($t43) { break 1; }
$t44 = ($l14 != (0.0));
if ($t44) { break 2; }
} while (false);
$l14 = 0.0;
} while (false);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t45;
$l21 = 0.0;
do {
$t46 = (((int)(($l44 >= (0.0)))) === 0);
if ($t46) { break 1; }
$l21 = $l44;
$t47 = ($l44 != (0.0));
if ($t47) { break 1; }
$l21 = 0.0;
} while (false);
do {
do {
$t48 = (((int)(($l20 >= (0.0)))) === 0);
if ($t48) { break 1; }
$t49 = ($l20 != (0.0));
if ($t49) { break 2; }
} while (false);
$l20 = 0.0;
} while (false);
$l45 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$t50 = __loadF64((($l41 + 24) & 0xFFFFFFFF));
$l46 = $t50;
$t51 = __loadF64((($l41 + 16) & 0xFFFFFFFF));
$l44 = $t51;
do {
do {
$t52 = (($l39 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t52 === 0) { break 1; } elseif ($t52 === 1) { break 2; } else { break 12; }
} while (false);
$l20 = ($l20 + ($l21 + $l44)) + (6.0);
break 5;
} while (false);
$t53 = (($l28 & 1) === 0);
if ($t53) { break 3; }
$l47 = $l21 + ($l23 + $l44);
$t54 = (((int)(($l47 <= $l31))) === 0);
if ($t54) { break 3; }
$l20 = ($l20 + ($l21 + $l44)) + (6.0);
break 5;
} while (false);
if (($addr = $l1 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t58;
$l14 = $l18 + ($t57 + ((($l28 & 1) ? ($l34 + $l35) : $l35) + ($l16 + $l20)));
$l21 = (($l15 + $t55) - $t56) - $l14;
do {
$t59 = (((int)(($l22 > (0.0)))) === 0);
if ($t59) { break 1; }
if (($addr = $l12 + 603) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = (($t60 & 255) === 0);
if ($t61) { break 1; }
$t62 = (((int)(($l14 > (0.0)))) === 0);
if ($t62) { break 1; }
__storeF64($l12 + 216, $l14);
__storeF64($l12 + 208, $l22);
__storeF64($l12 + 200, $l21);
__storeF64($l12 + 192, $l24);
if (($addr = $l12 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, ($l12 + 192) & 0xFFFFFFFF, $t63);
} while (false);
do {
$t64 = (((int)(($l16 > (0.0)))) === 0);
if ($t64) { break 1; }
__storeF64($l12 + 160, $l24);
__storeF64($l12 + 176, $l22);
__storeF64($l12 + 184, $l16);
__storeF64($l12 + 168, $l21);
$l23 = ($l16 * (0.5)) + $l21;
F2344::run($l0, ($l12 + 456) & 0xFFFFFFFF, ($l12 + 160) & 0xFFFFFFFF, $l24, $l23, $l24 + $l22, $l23);
} while (false);
do {
$t65 = (((int)(($l18 > (0.0)))) === 0);
if ($t65) { break 1; }
__storeF64($l12 + 128, $l24);
__storeF64($l12 + 152, $l18);
$l23 = ($l14 + $l21) - $l18;
__storeF64($l12 + 136, $l23);
__storeF64($l12 + 144, $l22);
$l23 = ($l18 * (0.5)) + $l23;
F2344::run($l0, $l26, ($l12 + 128) & 0xFFFFFFFF, $l24, $l23, $l24 + $l22, $l23);
} while (false);
do {
$t66 = (((int)(($l19 > (0.0)))) === 0);
if ($t66) { break 1; }
__storeF64($l12 + 104, $l21);
__storeF64($l12 + 120, $l14);
__storeF64($l12 + 112, $l19);
__storeF64($l12 + 96, $l24);
$l23 = ($l19 * (0.5)) + $l24;
F2344::run($l0, $l25, ($l12 + 96) & 0xFFFFFFFF, $l23, $l21, $l23, $l14 + $l21);
} while (false);
$l23 = $l16 + $l21;
do {
$t67 = (((int)(($l17 > (0.0)))) === 0);
if ($t67) { break 1; }
__storeF64($l12 + 72, $l21);
__storeF64($l12 + 80, $l17);
$l43 = ($l24 + $l22) - $l17;
__storeF64($l12 + 64, $l43);
__storeF64($l12 + 88, $l14);
$l43 = ($l17 * (0.5)) + $l43;
F2344::run($l0, $l27, ($l12 + 64) & 0xFFFFFFFF, $l43, $l21, $l43, $l14 + $l21);
} while (false);
$l21 = $l20 + $l23;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t68;
if (($addr = $l12 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t69;
$l41 = $l33;
if (($addr = $l12 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t70;
$l36 = $l38;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t71 = ($l13 === $l29);
if ($t71) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 224) & 0xFFFFFFFF, $l41, 104);
do {
$t72 = ($l45 !== 0);
if ($t72) { break 1; }
F329::run(($l12 + 224) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 328) & 0xFFFFFFFF, ($l12 + 224) & 0xFFFFFFFF, 104);
$t73 = ($l4 !== $l29);
if ($t73) { break 2; }
F48::run(303874077, 543);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l12 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = ($t74 === 0);
if ($t75) { break 1; }
F85::run($l38);
} while (false);
$t76 = __loadI64(0 + 1298456);
$l29 = $t76;
$l4 = $l29 & 4294967295;
__storeI64(0 + 1298456, ((($l4 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)))) | ($l29 & -4294967296));
F153::run($l33, ($l33) ? ((($l45 === 0)) ? $l13 : 0) : $l13, $l45);
__storeI6432(0 + 1298456, $l29);
break 13;
} while (false);
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t79 = __loadF64((($l36 + 8) & 0xFFFFFFFF));
if (($addr = $l12 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l12 + 328) & 0xFFFFFFFF, $t77 - $t78, ($l21 + $t79) - $t80, $l7, $l8);
__storeI64($l12 + 40, 0);
__storeI64($l12 + 32, 0);
__storeI64($l12 + 56, -4616189618054758400);
__storeI64($l12 + 48, -4616189618054758400);
F756::run($l0, ($l12 + 328) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l12 + 32) & 0xFFFFFFFF);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$l41 = ($l41 + 104) & 0xFFFFFFFF;
$l36 = ($l36 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(303874077, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = !(($l45 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t81) { break 7; }
$t82 = __loadI328U((($l37 + 1) & 0xFFFFFFFF));
$t83 = ($t82 === 0);
if ($t83) { break 7; }
$t84 = __loadI32((($l41 + 192) & 0xFFFFFFFF));
$l36 = $t84;
$t85 = !(($l36 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t85) { break 6; }
do {
do {
$t86 = __loadF64((((($l42 + ((($l36 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l47 = $t86;
$t87 = (((int)(($l47 >= (0.0)))) === 0);
if ($t87) { break 1; }
$t88 = ($l47 != (0.0));
if ($t88) { break 2; }
} while (false);
$l47 = 0.0;
} while (false);
$l20 = ($l20 + ($l21 + $l44)) + (6.0);
$t89 = __loadF64((($l41 + 120) & 0xFFFFFFFF));
$t90 = (((int)((($l20 + ($l47 + $t89)) <= $l31))) === 0);
if ($t90) { break 7; }
} while (false);
$t91 = (($l28 & 1) === 0);
if ($t91) { break 4; }
$l47 = $l21 + ($l23 + $l44);
} while (false);
$t92 = (((int)(($l47 <= $l31))) === 0);
if ($t92) { break 2; }
$t93 = F74::run(($l12 + 432) & 0xFFFFFFFF, 16, 607748155);
$l36 = $t93;
__storeF64($l36 + 8, $l35 + $l43);
__storeF64($l36, ($l32 + $l23) + $l21);
$l28 = 1;
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l38 = ($l38 + 104) & 0xFFFFFFFF;
$l23 = $l23 + $l20;
$l29 = $l45;
$l21 = $l14 + ($l43 + $l46);
$t94 = ($l34 > $l21);
if ($t94) { continue 1; }
$l29 = $l45;
$t95 = ($l21 != $l21);
if ($t95) { continue 1; }
break;
}
$l34 = (($l34 == $l21)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1]) : $l21;
$l28 = 1;
$l29 = $l45;
continue 5;
} while (false);
$l35 = $l34 + $l35;
} while (false);
$l29 = $l45;
$l23 = $l20;
$t96 = F74::run(($l12 + 432) & 0xFFFFFFFF, 16, 607748155);
$l36 = $t96;
__storeF64($l36 + 8, $l43 + $l35);
__storeF64($l36, $l32 + $l21);
$l34 = $l14 + ($l43 + $l46);
$l28 = 1;
continue 3;
} while (false);
F48::run(303874077, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$t97 = F74::run(($l12 + 432) & 0xFFFFFFFF, 16, 607748155);
$l41 = $t97;
__storeF64($l41, $l32 + $l21);
$l36 = $l28 & 1;
$l21 = (($l36) ? ($l34 + $l35) : $l35) + $l43;
__storeF64($l41 + 8, $l21);
$l35 = $l14 + ($l21 + $l46);
$l23 = ($l36) ? (0.0) : $l23;
$l34 = ($l36) ? (0.0) : $l34;
$l28 = 0;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l12 + 608) & 0xFFFFFFFF;
}
}
