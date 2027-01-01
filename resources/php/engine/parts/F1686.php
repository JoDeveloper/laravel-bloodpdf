<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1686 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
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
$l58 = 0;
$l59 = 0.0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 3872) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
__fill($__bloodpdfEngineM, ($l17 + 952) & 0xFFFFFFFF, 0, 208);
__fill($__bloodpdfEngineM, ($l17 + 601) & 0xFFFFFFFF, 0, 111);
__fill($__bloodpdfEngineM, ($l17 + 490) & 0xFFFFFFFF, 0, 111);
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t0;
$t1 = (((int)(($l18 === 0))) === 0);
if ($t1) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t2, $t3, $t4);
$l19 = 0.0;
break 2;
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t5;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t6;
$l22 = (($l21 === 0)) ? 1298688 : $l20;
$l23 = ($l0 + 2000) & 0xFFFFFFFF;
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t7;
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t8;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t9;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = $l27;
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
$l19 = $l29;
$l33 = __mul32((($l32 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l18 === $l32);
if ($t10) { break 4; }
$l34 = ($l26 + $l33) & 0xFFFFFFFF;
$t11 = __loadF64((($l34 + 24) & 0xFFFFFFFF));
$l35 = $t11;
$l36 = ($l34 + 88) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l17 + 1480) & 0xFFFFFFFF, $t12, $l23);
$t13 = __loadI32((($l34 + 84) & 0xFFFFFFFF));
$l37 = $t13;
$t14 = !(($l37 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t14) { break 7; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$l37 = ($l20 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t15 = __loadI328U((($l37 + 3087) & 0xFFFFFFFF));
$t16 = ($t15 === 0);
if ($t16) { break 3; }
$l29 = 0.0;
do {
if (($addr = $l17 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t17;
$t18 = (((int)(($l38 >= (0.0)))) === 0);
if ($t18) { break 1; }
$l29 = $l38;
$t19 = ($l38 != (0.0));
if ($t19) { break 1; }
$l29 = 0.0;
} while (false);
$l35 = $l35 + $l29;
do {
do {
if (($addr = $l17 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t20;
$t21 = (((int)(($l29 >= (0.0)))) === 0);
if ($t21) { break 1; }
$t22 = ($l29 != (0.0));
if ($t22) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
$l29 = $l35 + $l29;
$l30 = $l30 + $l29;
do {
$t23 = F1687::run($l34, $l20, $l21);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
do {
do {
$t25 = (((int)(($l38 >= (0.0)))) === 0);
if ($t25) { break 1; }
$t26 = ($l38 != (0.0));
if ($t26) { break 2; }
} while (false);
$l38 = 0.0;
} while (false);
$t27 = F1688::run($l34, $l37, $l25, $l24);
$l29 = $l38 + $t27;
$t28 = ($l19 > $l29);
if ($t28) { break 12; }
$t29 = ($l29 != $l29);
if ($t29) { break 12; }
$t30 = ($l19 != $l29);
if ($t30) { break 13; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
break 13;
} while (false);
$l33 = ($l33 + 104) & 0xFFFFFFFF;
$l32 = $l27;
$t31 = ($l19 > $l29);
if ($t31) { continue 1; }
$l32 = $l27;
$t32 = ($l29 != $l29);
if ($t32) { continue 1; }
break;
}
$l32 = $l27;
$t33 = ($l19 != $l29);
if ($t33) { continue 1; }
break;
}
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
continue 11;
} while (false);
do {
do {
$t34 = F1689::run($l34, $l20, $l21);
$t35 = (($t34 & 1) === 0);
if ($t35) { break 1; }
if (($addr = $l36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t36;
$t37 = !(($l33 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t37) { break 5; }
if (($addr = $l34 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t38;
$t39 = ($l39 === 0);
if ($t39) { break 4; }
do {
$l33 = ($l25 + ((($l33 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l33 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l33 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l34 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t42;
if (($addr = $l34 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = ($t40 + $t41) + $t43;
$t44 = ($l19 > $l29);
if ($t44) { break 1; }
$t45 = ($l29 != $l29);
if ($t45) { break 1; }
do {
$t46 = ($l19 == $l29);
if ($t46) { break 1; }
$l19 = $l29;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
$l37 = ($l34 + 24) & 0xFFFFFFFF;
$l40 = 0;
break 2;
} while (false);
$t47 = ($l19 > $l35);
if ($t47) { break 7; }
$t48 = ($l35 != $l35);
if ($t48) { break 7; }
$l29 = $l35;
$t49 = ($l19 != $l35);
if ($t49) { break 8; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
break 8;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ($l37 + (__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l39 === $l40);
if ($t50) { break 8; }
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1));
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t51;
$l33 = ($l34 + 104) & 0xFFFFFFFF;
$l34 = $l33;
$t52 = ($l19 > $l29);
if ($t52) { continue 1; }
$l34 = $l33;
$t53 = ($l29 != $l29);
if ($t53) { continue 1; }
break;
}
$l19 = (($l19 == $l29)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1]) : $l29;
continue 1;
}
} while (false);
do {
$t54 = ($l31 > $l30);
if ($t54) { break 1; }
$t55 = ($l30 != $l30);
if ($t55) { break 1; }
do {
$t56 = ($l31 == $l30);
if ($t56) { break 1; }
$l31 = $l30;
break 2;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
} while (false);
do {
$t57 = !(($l2 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
$l41 = ($l20 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l41 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t58;
do {
do {
do {
$t59 = $l14 & 1;
if ($t59) { break 1; }
F508::run(($l17 + 48) & 0xFFFFFFFF, ($l41 + 1472) & 0xFFFFFFFF, $l7);
if (($addr = $l17 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 === 1);
if ($t61) { break 2; }
} while (false);
$l43 = ($l41 + 3096) & 0xFFFFFFFF;
$l44 = 0;
$l45 = 0.0;
break 2;
} while (false);
$l43 = ($l41 + 3096) & 0xFFFFFFFF;
$l44 = 1;
$t62 = __loadI328U((($l41 + 3037) & 0xFFFFFFFF));
if (($addr = $l17 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = F1188::run($t62, \unpack('e', \pack('q', $t63))[1], $l3, $l4, $l5, $l6);
$l45 = $t64;
$l35 = $l45;
$l30 = $l45;
if (($addr = $l41 + 3096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = $t65;
if ($t66) { break 6; }
} while (false);
do {
$l29 = (__fdiv($l31, (__u64tof($l10)))) + (0.01);
$t67 = ($l19 > $l29);
if ($t67) { break 1; }
$t68 = ($l29 != $l29);
if ($t68) { break 1; }
do {
$t69 = ($l19 == $l29);
if ($t69) { break 1; }
$l19 = $l29;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t71;
$l47 = (($l46 === 0)) ? 1298688 : $t70;
$l34 = ($l26 + 40) & 0xFFFFFFFF;
$l27 = $l18;
$l32 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t72 = ($l27 === 0);
if ($t72) { break 1; }
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t73;
$l40 = __add64($l32, ((((1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? $l40 : 1));
$t74 = !(($l40 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t74) { break 2; }
F45::run(236085858, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l27 = (\is_int($v64 = $l32 + 2) ? $v64 : __add64($l32, 2));
$t75 = (($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t75) { break 1; }
$l48 = ((($l27 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l27 : 512;
$l49 = ($l26 + 84) & 0xFFFFFFFF;
$l36 = ($l21 & 0xFFFFFFFF);
$l50 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t76 = ($l50 === $l48);
if ($t76) { break 9; }
$l28 = $l19 + (0.5);
$l51 = 1;
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
$l37 = 0;
$l29 = 0.0;
$l35 = -1.0;
$l32 = 0;
$l2 = 0;
$l30 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = ($l49 + (__mul32((($l32 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = $l33;
$t77 = ($l18 === $l32);
if ($t77) { break 2; }
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t78;
$t79 = ($l20 >= $l36);
if ($t79) { break 3; }
$l33 = ($l34 + 104) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t80 = __loadI328U((((($l22 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t81 = $t80;
if ($t81) { continue 1; }
break;
}
$l33 = ($l34 + 4294967212) & 0xFFFFFFFF;
if (($addr = $l33 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t82;
$l34 = ($l33 + 88) & 0xFFFFFFFF;
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l17 + 1512) & 0xFFFFFFFF, $t83, $l23);
$t84 = F587::run($l33, $l22, $l21, 0);
$l52 = $t84;
do {
do {
$t85 = (($l37 & 1) === 0);
if ($t85) { break 1; }
do {
do {
$t86 = F586::run($l33, $l22, $l21, 0);
$t87 = (($t86 & 255) === 7);
if ($t87) { break 1; }
$t88 = (($l2 & 255) !== 7);
if ($t88) { break 2; }
} while (false);
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1));
$t89 = ($l51 === 0);
if ($t89) { break 6; }
$l29 = 0.0;
break 3;
} while (false);
$l37 = 1;
if (($addr = $l17 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t91 = F413::run($l30, $t90);
$l30 = $t91;
break 7;
} while (false);
$t92 = ($l51 !== 1);
if ($t92) { break 5; }
$l51 = 1;
} while (false);
$l30 = 0.0;
$l37 = 0;
if (($addr = $l17 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t93;
$t94 = (((int)(($l31 >= (0.0)))) === 0);
if ($t94) { break 5; }
$t95 = ($l31 == (0.0));
if ($t95) { break 5; }
$l30 = $l31;
break 5;
} while (false);
$t96 = !(($l10 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t96) { break 14; }
$t97 = ($l35 <= (0.0));
if ($t97) { break 14; }
$l19 = $l19 + $l35;
continue 6;
} while (false);
F48::run(1407021002, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l30 = 0.0;
$l37 = 0;
} while (false);
$l30 = $l29 + $l30;
$l29 = $l38 + $l30;
do {
do {
do {
$t98 = F1689::run($l33, $l22, $l21);
$t99 = (($t98 & 1) === 0);
if ($t99) { break 1; }
$t100 = (((int)(($l29 > $l28))) === 0);
if ($t100) { break 1; }
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t101;
$t102 = !(($l34 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t102) { break 3; }
$l34 = ($l25 + ((($l34 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l34 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l34 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t103 + $t104;
if (($addr = $l34 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l34 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t105 + $t106;
do {
if (($addr = $l33 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = ($t107 !== 6);
if ($t108) { break 1; }
if (($addr = $l33 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t109;
$l31 = 0.0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ((__mul32((($l27 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l53 === $l27);
if ($t110) { break 2; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
if (($addr = $l33 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t111;
$l20 = ($l2 + $l34) & 0xFFFFFFFF;
$l14 = ($l34 + 104) & 0xFFFFFFFF;
$l34 = $l14;
if (($addr = $l20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$t113 = ($t112 !== 7);
if ($t113) { continue 1; }
break;
}
$t114 = __loadF64((((($l2 + $l14) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 24);
$l31 = $l31 + $t114;
continue 2;
} while (false);
break;
}
$l29 = ($l30 + $l29) + $l31;
$l40 = 0;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ((__mul32((($l54 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t115 = ($l53 === $l54);
if ($t115) { break 3; }
if (($addr = $l33 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t116;
$l2 = ($l20 + $l34) & 0xFFFFFFFF;
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : __add64($l54, 1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l20 = ((($l20 + $l34) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF;
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
$t118 = ($t117 + 4294967288) & 0xFFFFFFFF;
if ($t118 === 0) { break 1; } elseif ($t118 === 1) { continue 2; } elseif ($t118 === 2) { break 3; } else { continue 2; }
} while (false);
break;
}
if (($addr = $l20 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t119;
$l56 = (\is_int($v64 = $l55 + $l40) ? $v64 : __add64($l55, $l40));
$l27 = 0;
$l34 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l39 = (\is_int($v64 = $l40 + $l27) ? $v64 : __add64($l40, $l27));
do {
$t120 = ($l55 !== $l27);
if ($t120) { break 1; }
$l40 = $l56;
continue 5;
} while (false);
if (($addr = $l20 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t122 = __loadF64((($t121 + $l34) & 0xFFFFFFFF));
$l30 = $t122;
do {
$t123 = ((($l37 | ((int)(($l39 !== 0)))) & 1) === 0);
if ($t123) { break 1; }
$l38 = $l29 + $l30;
$t124 = (((int)(($l38 > $l28))) === 0);
if ($t124) { break 1; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1));
$t125 = ($l51 === 0);
if ($t125) { break 12; }
$l29 = $l38 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l31;
} while (false);
$t126 = (($l27 ^ $l40) === -1);
if ($t126) { break 12; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l29 = $l30 + $l29;
$l37 = 1;
continue 1;
}
} while (false);
if (($addr = $l20 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t127;
do {
$t128 = ((($l37 | ((int)(($l40 !== 0)))) & 1) === 0);
if ($t128) { break 1; }
$l38 = $l29 + $l30;
$t129 = (((int)(($l38 > $l28))) === 0);
if ($t129) { break 1; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1));
$t130 = ($l51 === 0);
if ($t130) { break 12; }
$l29 = $l38 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l31;
} while (false);
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1));
$t131 = ($l40 === 0);
if ($t131) { break 12; }
$l29 = $l30 + $l29;
$l37 = 1;
continue 2;
} while (false);
break;
}
$l29 = $l6 + $l29;
break 3;
} while (false);
F410::run(($l17 + 3544) & 0xFFFFFFFF, $l33, $l23, $l47, $l46);
$l29 = $l30 + $l29;
if (($addr = $l17 + 3552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t132;
$l40 = 0;
$l34 = 24;
if (($addr = $l33 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t133;
$l27 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = ($l27 === 0);
if ($t134) { break 3; }
do {
do {
if (($addr = $l33 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($t135 + $l34) & 0xFFFFFFFF;
$t136 = __loadF64((($l20 + 4294967280) & 0xFFFFFFFF));
$l31 = $t136;
$l30 = $l31 - $l30;
$t137 = (((int)(($l30 >= (0.0)))) === 0);
if ($t137) { break 1; }
$t138 = ($l30 != (0.0));
if ($t138) { break 2; }
} while (false);
$l30 = 0.0;
} while (false);
$l39 = (\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1));
$l7 = (($l39 === $l54)) ? $l6 : (0.0);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t139;
$l29 = $l29 + ($l7 + ($l30 + $l38));
do {
$t140 = ((int)(($l40 === 0))) & ($l37 ^ 1);
if ($t140) { break 1; }
$t141 = (((int)(($l29 > $l28))) === 0);
if ($t141) { break 1; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1));
$t142 = ($l51 === 0);
if ($t142) { break 12; }
$l29 = $l29 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l7 + $l38;
} while (false);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l30 = $l38 + $l31;
$l37 = 1;
$l40 = $l39;
continue 1;
}
} while (false);
$l34 = $l37 & ((int)(($l29 > $l28)));
$l37 = 1;
$t143 = ($l34 !== 1);
if ($t143) { break 1; }
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1));
$t144 = ($l51 === 0);
if ($t144) { break 10; }
$l29 = $l29 - $l19;
$l35 = (($l35 < (0.0))) ? $l29 : ((($l29 < $l35)) ? $l29 : $l35);
$l29 = $l38;
} while (false);
$l2 = $l52 & 255;
if (($addr = $l17 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t145;
continue 2;
} while (false);
break;
}
break;
}
F48::run(1407021002, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 485);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(236085858, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t146 = $l44;
if ($t146) { break 1; }
$l35 = $l19;
$l30 = $l19;
break 8;
} while (false);
do {
$t147 = ($l19 < $l45);
if ($t147) { break 1; }
$t148 = ($l45 != $l45);
if ($t148) { break 1; }
do {
$t149 = ($l19 == $l45);
if ($t149) { break 1; }
$l35 = $l45;
$l30 = $l45;
break 9;
} while (false);
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
$l35 = $l45;
break 8;
} while (false);
$l35 = $l45;
$l30 = $l19;
break 7;
} while (false);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l32 = $l40;
continue 1;
}
} while (false);
F48::run(1515031057, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1515031057, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1515031057, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1515031057, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = ($l26 + 102) & 0xFFFFFFFF;
$l32 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t150 = ($l18 === $l32);
if ($t150) { break 2; }
if (($addr = $l34) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t151;
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$t152 = ($l33 === 3);
if ($t152) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
$t153 = ($l18 !== $l32);
if ($t153) { break 1; }
$t154 = ($l44 === 0);
if ($t154) { break 1; }
if (($addr = $l41 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t155;
if (($addr = $l41 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t156;
if (($addr = $l43) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t157 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t157;
$l54 = 0;
__storeI64($l17 + 1472, 0);
__storeI64($l17 + 1464, 0);
__storeI64($l17 + 1456, 0);
do {
$t158 = $l20 & (((int)(($l34 > 1))) | ((int)(($l33 > 1))));
if ($t158) { break 1; }
$t159 = ($l34 > 2);
if ($t159) { break 1; }
$t160 = ($l33 <= 2);
if ($t160) { break 3; }
} while (false);
$l55 = ((($l33 > 1)) ? $l33 : 1);
$l51 = ((($l34 > 1)) ? $l34 : 1);
$l37 = ($l26 + 24) & 0xFFFFFFFF;
$l30 = $l35 + (0.5);
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t161 = (($l39 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t161) { break 1; }
$l30 = $l35;
break 4;
} while (false);
$l27 = (\is_int($v64 = $l18 - $l39) ? $v64 : __sub64($l18, $l39));
$l34 = ($l37 + (__mul32((($l39 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l40 = (\is_int($v64 = $l54 + 1) ? $v64 : __add64($l54, 1));
$l20 = (int)(($l40 === 0));
$l32 = 0;
$l29 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = (int)(($l27 === $l32));
$t162 = $l33;
if ($t162) { break 2; }
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l29 + $t163;
do {
$t164 = ($l32 === 0);
if ($t164) { break 1; }
$t165 = ($l29 <= $l30);
if ($t165) { break 1; }
$t166 = $l20;
if ($t166) { break 9; }
$t167 = !(($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t167) { break 1; }
$l53 = __sub64($l18, ((\is_int($v64 = $l39 + $l32) ? $v64 : __add64($l39, $l32))));
$l27 = $l32;
break 4;
} while (false);
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
continue 1;
}
} while (false);
$l53 = 0;
$t168 = $l20;
if ($t168) { break 5; }
} while (false);
do {
$t169 = !(($l51 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t169) { break 1; }
$t170 = $l33;
if ($t170) { break 1; }
$t171 = !(($l53 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t171) { break 1; }
$l32 = (\is_int($v64 = $l55 - $l53) ? $v64 : __sub64($l55, $l53));
$l53 = (\is_int($v64 = $l27 - $l32) ? $v64 : __sub64($l27, $l32));
$l53 = ((($l51 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l51;
$l27 = ((($l32 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? (((($l53 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l53 : $l27) : $l51;
} while (false);
$l54 = ((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l40 : $l54;
F813::run(($l17 + 1456) & 0xFFFFFFFF, $l27);
$l39 = (\is_int($v64 = $l27 + $l39) ? $v64 : __add64($l27, $l39));
continue 1;
}
} while (false);
__storeI64($l17 + 1472, 0);
__storeI64($l17 + 1464, 0);
__storeI64($l17 + 1456, 0);
} while (false);
__storeI328($l17 + 1320, 0);
__storeI64($l17 + 1440, 0);
__storeF64($l17 + 1448, $l9);
__storeI64($l17 + 1432, 0);
__storeI64($l17 + 1296, 0);
__storeI64($l17 + 1304, 0);
__storeI64($l17 + 1312, 0);
$l57 = ($l0 + 1752) & 0xFFFFFFFF;
$l58 = ($l0 + 3080) & 0xFFFFFFFF;
$l59 = $l30 + (0.5);
$l38 = $l11 + $l12;
$l5 = (__u64tof($l10)) + (-1.0);
if (($addr = $l43) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t172 = \ord($__bloodpdfEngineM[$addr]);
$l60 = $t172;
$l37 = $l44 & $l60;
$l61 = ((($l17 + 1320) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l52 = ((($l17 + 1512) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l33 = ((($l17 + 1512) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l25 = ((($l17 + 3648) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l34 = ((($l17 + 3648) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l62 = ((($l17 + 601) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ((($l17 + 490) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l20 = ($l17 + 96) & 0xFFFFFFFF;
$l64 = ((($l17 + 379) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ((($l17 + 1512) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l66 = (($l17 + 1320) & 0xFFFFFFFF) | 1;
$l67 = ((($l17 + 952) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t173;
$l68 = $l13 & 1;
$l22 = 0;
$l36 = 1;
$l14 = 0;
$l54 = 0;
$l21 = 0;
$l69 = 0;
$l31 = 0.0;
$l2 = 0;
$l29 = $l9;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t174 = $l22 & 1;
if ($t174) { break 1; }
$t175 = !(($l54 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t175) { break 2; }
} while (false);
do {
do {
$t176 = ($l14 === 4096);
if ($t176) { break 1; }
__storeI328($l17 + 1320, 0);
$t177 = $l36 & 1;
if ($t177) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 168) & 0xFFFFFFFF, $l61, 104);
break 7;
} while (false);
do {
$t178 = (($l22 & 1) === 0);
if ($t178) { break 1; }
F571::run(($l17 + 1320) & 0xFFFFFFFF);
} while (false);
F153::run($l26, $l18, $l48);
if (($addr = $l17 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t180 = (((int)(($t179 === 0))) === 0);
if ($t180) { break 3; }
break 4;
} while (false);
$t181 = (($l54 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t181) { break 4; }
F48::run(1515031057, 549);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F153::run($l26, $l18, $l48);
if (($addr = $l17 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t183 = ($t182 === 0);
if ($t183) { break 2; }
} while (false);
$t184 = __loadI6432U($l17 + 1456);
F85::run($t184);
} while (false);
$l34 = 64;
$l33 = (int)((($l42 & 255) !== 0));
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l17 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t185;
$t186 = ($l27 === 0);
if ($t186) { break 3; }
do {
do {
do {
$t187 = $l37;
if ($t187) { break 1; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t188 = ($l32 === 0);
if ($t188) { break 3; }
$t189 = !(($l32 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t189) { break 6; }
$t190 = $l34;
if ($t190) { break 2; }
break 6;
} while (false);
$t191 = ($l34 === 0);
if ($t191) { break 5; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t192 = ($l32 === 0);
if ($t192) { break 4; }
} while (false);
__storeF64($l17 + 1448, $l9);
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, $l33, $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l34 = ($l34 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(1515031057, 1447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 1462);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l17 + 1296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t193, $l27, $t194);
do {
$t195 = (($l2 & ((int)(($l31 > (0.0))))) !== 1);
if ($t195) { break 1; }
$l29 = $l31 + ($l29 - $l9);
do {
if (($addr = $l17 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t197 = ($t196 === 0);
if ($t197) { break 1; }
$t198 = (((int)(($l30 > (0.0)))) === 0);
if ($t198) { break 1; }
do {
$t199 = ($l30 < $l29);
if ($t199) { break 1; }
$t200 = ($l29 != $l29);
if ($t200) { break 1; }
$t201 = ($l30 != $l29);
if ($t201) { break 2; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
break 2;
} while (false);
$l29 = $l30;
} while (false);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t202;
$t203 = ($l30 > $l29);
if ($t203) { break 1; }
$t204 = ($l29 != $l29);
if ($t204) { break 1; }
do {
$t205 = ($l30 == $l29);
if ($t205) { break 1; }
$l30 = $l29;
break 2;
} while (false);
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l30))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l30);
} while (false);
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t206;
$l29 = $l19;
do {
$t207 = ($l44 === 0);
if ($t207) { break 1; }
$l29 = $l19;
$t208 = (($l60 & 1) === 0);
if ($t208) { break 1; }
$l29 = $l19;
$t209 = ($l19 > $l45);
if ($t209) { break 1; }
$l29 = $l19;
$t210 = ($l45 != $l45);
if ($t210) { break 1; }
do {
$t211 = ($l19 == $l45);
if ($t211) { break 1; }
$l29 = $l45;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
if (($addr = $l17 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t212;
$t213 = ($l27 === 0);
if ($t213) { break 11; }
$t214 = (((int)(($l29 > (0.0)))) === 0);
if ($t214) { break 11; }
$l30 = $l12 * (0.5);
$l35 = $l9 + $l29;
$l32 = 0;
$l33 = $l42 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t215 = ($l27 === $l32);
if ($t215) { break 12; }
$l29 = __u64tof($l32);
do {
do {
$t216 = ($l33 === 0);
if ($t216) { break 1; }
$l29 = ($l8 + ($l38 * ($l5 - $l29))) - $l30;
break 2;
} while (false);
$l29 = $l30 + ($l11 + ($l8 + ($l38 * $l29)));
} while (false);
$t217 = F74::run($l16, 24, 3030062115);
$l34 = $t217;
__storeF64($l34 + 16, $l35);
__storeF64($l34 + 8, $l9);
__storeF64($l34, $l29);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
continue 1;
}
} while (false);
F632::run(($l17 + 1512) & 0xFFFFFFFF, 0, 0);
do {
$t218 = ($l48 !== 0);
if ($t218) { break 1; }
__storeI64($l17 + 3560, 0);
__storeI64($l17 + 3552, $l18);
__storeI32($l17 + 3548, 0);
__storeI32($l17 + 3544, $l26);
F474::run(($l17 + 3544) & 0xFFFFFFFF, $l18, $l18, 3030062115);
if (($addr = $l17 + 3560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t219;
if (($addr = $l17 + 3552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t220;
if (($addr = $l17 + 3544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t221;
} while (false);
$l22 = ($l26 + (__mul32((($l54 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l17 + 168) & 0xFFFFFFFF, $l22, 104);
__copy($__bloodpdfEngineM, $l22, ($l17 + 1512) & 0xFFFFFFFF, 104);
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : __add64($l54, 1));
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 1192) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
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
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t222;
if (($addr = $l17 + 1276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t223;
$t224 = !(($l36 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t224) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t225;
$l36 = ($l22 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l36 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t226 = \ord($__bloodpdfEngineM[$addr]);
$t227 = ($t226 === 0);
if ($t227) { break 1; }
if (($addr = $l17 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t228;
if (($addr = $l17 + 1280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l17 + 1160) & 0xFFFFFFFF, $t229, $l23);
do {
do {
$t230 = (($l2 & 1) === 0);
if ($t230) { break 1; }
$l35 = 0.0;
$l28 = 0.0;
do {
$t231 = (((int)(($l31 >= (0.0)))) === 0);
if ($t231) { break 1; }
$l28 = $l31;
$t232 = ($l31 != (0.0));
if ($t232) { break 1; }
$l28 = 0.0;
} while (false);
do {
if (($addr = $l17 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t233;
$t234 = (((int)(($l6 >= (0.0)))) === 0);
if ($t234) { break 1; }
$l35 = $l6;
$t235 = ($l6 != (0.0));
if ($t235) { break 1; }
$l35 = 0.0;
} while (false);
$l35 = $l28 + $l35;
break 2;
} while (false);
$l35 = 0.0;
if (($addr = $l17 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t236;
$t237 = (((int)(($l6 >= (0.0)))) === 0);
if ($t237) { break 1; }
$t238 = ($l6 == (0.0));
if ($t238) { break 1; }
$l35 = $l6;
} while (false);
$l49 = $l2;
do {
$t239 = $l37;
if ($t239) { break 1; }
$l40 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t240 = ($l40 === 0);
if ($t240) { break 4; }
$l49 = ((int)((($l40 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) & $l2;
} while (false);
$l7 = $l19;
do {
$t241 = F1687::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l27);
$l22 = $t241;
$t242 = (($l22 & 1) === 0);
if ($t242) { break 1; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t245 = F1688::run(($l17 + 168) & 0xFFFFFFFF, $l36, $t243, $t244);
$l7 = $t245;
} while (false);
do {
$l28 = ($l30 - ($l29 - $l9)) - $l35;
$t246 = (($l49 & ((int)(($l7 > ($l28 + (0.5)))))) !== 1);
if ($t246) { break 1; }
do {
if (($addr = $l17 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t247;
$t248 = ($l29 > $l35);
if ($t248) { break 1; }
$t249 = ($l35 != $l35);
if ($t249) { break 1; }
do {
$t250 = ($l29 == $l35);
if ($t250) { break 1; }
$l29 = $l35;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t251;
$l29 = $l29 - $l9;
$t252 = ($l35 > $l29);
if ($t252) { break 1; }
$t253 = ($l29 != $l29);
if ($t253) { break 1; }
do {
$t254 = ($l35 == $l29);
if ($t254) { break 1; }
$l35 = $l29;
break 2;
} while (false);
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l35);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t255 = ($l32 === 0);
if ($t255) { break 5; }
__storeF64($l17 + 1448, $l9);
$l31 = 0.0;
$l35 = 0.0;
do {
$t256 = (((int)(($l6 >= (0.0)))) === 0);
if ($t256) { break 1; }
$l35 = $l6;
$t257 = ($l6 != (0.0));
if ($t257) { break 1; }
$l35 = 0.0;
} while (false);
$l69 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l28 = $l30 - $l35;
$l21 = 0;
$l2 = 0;
$l29 = $l9;
} while (false);
do {
$t258 = $l37;
if ($t258) { break 1; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t259 = ($l27 === 0);
if ($t259) { break 6; }
$l22 = $l22 & ((int)((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))));
} while (false);
$l6 = __u64tof($l32);
$l6 = ($l42 & 255) ? ($l5 - $l6) : $l6;
$l35 = $l35 + $l29;
do {
do {
$t260 = (($l22 & 1) === 0);
if ($t260) { break 1; }
$t261 = (((int)(($l28 > (0.5)))) === 0);
if ($t261) { break 1; }
$l4 = $l28 + (0.5);
$t262 = (((int)(($l19 > $l4))) === 0);
if ($t262) { break 1; }
$t263 = (((int)(($l4 >= $l7))) === 0);
if ($t263) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
F1691::run(($l17 + 952) & 0xFFFFFFFF, $l0, ($l17 + 1512) & 0xFFFFFFFF, $l28);
__copy($__bloodpdfEngineM, ($l17 + 848) & 0xFFFFFFFF, ($l17 + 952) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l17 + 952) & 0xFFFFFFFF, 0, 104);
__copy($__bloodpdfEngineM, ($l17 + 744) & 0xFFFFFFFF, $l67, 104);
__fill($__bloodpdfEngineM, $l67, 0, 104);
if (($addr = $l17 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t264;
if (($addr = $l17 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 848) & 0xFFFFFFFF, (($l8 + ($l38 * $l6)) + ($l19 - $l8)) - $l19, $l35 - $t265);
do {
if (($addr = $l17 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t266;
if (($addr = $l17 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $l35 + $t267;
$t268 = ($l19 > $l35);
if ($t268) { break 1; }
$t269 = ($l35 != $l35);
if ($t269) { break 1; }
do {
$t270 = ($l19 == $l35);
if ($t270) { break 1; }
$l19 = $l35;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
__storeF64($l17 + 1448, $l19);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t271;
$l35 = $l19 - $l9;
$t272 = ($l28 > $l35);
if ($t272) { break 1; }
$t273 = ($l35 != $l35);
if ($t273) { break 1; }
do {
$t274 = ($l28 == $l35);
if ($t274) { break 1; }
$l28 = $l35;
break 2;
} while (false);
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l28);
if (($addr = $l17 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t275;
__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
F113::run($l15, ($l17 + 848) & 0xFFFFFFFF);
F113::run(($l17 + 1296) & 0xFFFFFFFF, ($l17 + 744) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l17 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t276;
if (($addr = $l17 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 1192) & 0xFFFFFFFF, (($l8 + ($l38 * $l6)) + ($l28 - $l8)) - $l28, $l35 - $t277);
$l28 = $l19 + $l35;
do {
do {
if (($addr = $l17 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t278;
$t279 = (((int)(($l19 >= (0.0)))) === 0);
if ($t279) { break 1; }
$t280 = ($l19 != (0.0));
if ($t280) { break 2; }
} while (false);
$l19 = 0.0;
} while (false);
do {
if (($addr = $l17 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t281;
$l19 = $l28 + $l19;
$t282 = ($l35 > $l19);
if ($t282) { break 1; }
$t283 = ($l19 != $l19);
if ($t283) { break 1; }
do {
$t284 = ($l35 == $l19);
if ($t284) { break 1; }
$l35 = $l19;
break 2;
} while (false);
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l35))[1]))))[1];
} while (false);
__storeF64($l17 + 1448, $l35);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t285;
$l35 = $l35 - $l9;
$t286 = ($l19 > $l35);
if ($t286) { break 1; }
$t287 = ($l35 != $l35);
if ($t287) { break 1; }
do {
$t288 = ($l19 == $l35);
if ($t288) { break 1; }
$l19 = $l35;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l19);
if (($addr = $l17 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t289;
__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
F113::run($l15, ($l17 + 1192) & 0xFFFFFFFF);
} while (false);
$l22 = 0;
$l36 = 1;
continue 28;
} while (false);
do {
if (($addr = $l36 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t290 = \ord($__bloodpdfEngineM[$addr]);
$t291 = ($t290 === 0);
if ($t291) { break 1; }
if (($addr = $l17 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t292;
$t293 = (((int)(($l35 > $l29))) === 0);
if ($t293) { break 1; }
$l29 = $l35;
} while (false);
$t294 = F586::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l27, 0);
$l36 = $t294;
$t295 = F587::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l27, 0);
$l22 = $t295;
if (($addr = $l17 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t296;
if (($addr = $l17 + 1280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l17 + 712) & 0xFFFFFFFF, $t297, $l23);
$l70 = $l22 & 255;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t298 = $l2 & 1;
if ($t298) { break 1; }
$l2 = 0;
$l7 = 0.0;
$t299 = ($l68 === 0);
if ($t299) { break 2; }
$t300 = ($l32 !== 0);
if ($t300) { break 2; }
$l7 = 0.0;
$l32 = 0;
if (($addr = $l17 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t301;
$t302 = (((int)(($l19 >= (0.0)))) === 0);
if ($t302) { break 2; }
$t303 = ($l19 == (0.0));
if ($t303) { break 2; }
$l7 = $l19;
break 2;
} while (false);
if (($addr = $l17 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t304;
$t305 = F413::run($l31, $l19);
$l7 = $t305;
do {
$t306 = $l37;
if ($t306) { break 1; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t307 = ($l27 === 0);
if ($t307) { break 14; }
$t308 = (($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t308) { break 1; }
$l22 = (int)(($l27 === 0));
$l3 = $l29 - $l9;
$l28 = ($l30 - $l3) - $l7;
$l2 = 1;
break 3;
} while (false);
do {
$t309 = (($l36 & 255) === 7);
if ($t309) { break 1; }
$l2 = 1;
$t310 = (($l69 & 255) !== 7);
if ($t310) { break 2; }
} while (false);
$l29 = $l29 - $l9;
do {
do {
$t311 = (((int)(($l31 >= (0.0)))) === 0);
if ($t311) { break 1; }
$t312 = ($l31 != (0.0));
if ($t312) { break 2; }
} while (false);
$l31 = 0.0;
} while (false);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t313;
$l29 = $l29 + $l31;
$t314 = ($l28 > $l29);
if ($t314) { break 1; }
$t315 = ($l29 != $l29);
if ($t315) { break 1; }
do {
$t316 = ($l28 == $l29);
if ($t316) { break 1; }
$l28 = $l29;
break 2;
} while (false);
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l28);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t317 = ($l32 === 0);
if ($t317) { break 14; }
__storeF64($l17 + 1448, $l9);
$l31 = 0.0;
$l7 = 0.0;
do {
$t318 = (((int)(($l19 >= (0.0)))) === 0);
if ($t318) { break 1; }
$l7 = $l19;
$t319 = ($l19 != (0.0));
if ($t319) { break 1; }
$l7 = 0.0;
} while (false);
$l69 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l2 = 0;
$l29 = $l9;
} while (false);
$l3 = $l29 - $l9;
$l28 = ($l30 - $l3) - $l7;
$t320 = $l37;
if ($t320) { break 2; }
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$l22 = (int)(($l27 === 0));
} while (false);
$t321 = $l22 & 1;
if ($t321) { break 13; }
do {
$t322 = !(($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t322) { break 1; }
$t323 = ($l35 > ($l28 + (0.5)));
if ($t323) { break 3; }
} while (false);
if (($addr = $l17 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t324;
$t325 = ($l27 === 0);
if ($t325) { break 3; }
break 26;
} while (false);
$t326 = (((int)(($l35 > ($l28 + (0.5))))) === 0);
if ($t326) { break 3; }
} while (false);
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l71 = $t327;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t328;
$t329 = F1689::run(($l17 + 168) & 0xFFFFFFFF, (($l50 === 0)) ? 1298688 : $l71, $l50);
$t330 = (($t329 & 1) === 0);
if ($t330) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
do {
do {
if (($addr = $l17 + 166) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t331 = \ord($__bloodpdfEngineM[$addr]);
$t332 = ($t331 !== 6);
if ($t332) { break 1; }
if (($addr = $l17 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t333;
$t334 = !(($l72 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t334) { break 15; }
$l73 = 0.0;
$l19 = 0.0;
do {
$l22 = ($l71 + ((($l72 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t335 = __loadI328U((($l22 + 3079) & 0xFFFFFFFF));
$l74 = $t335;
$t336 = $l74;
if ($t336) { break 1; }
$t337 = __loadF64((($l22 + 2912) & 0xFFFFFFFF));
$l19 = $t337;
} while (false);
if (($addr = $l17 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l75 = $t338;
$l27 = 0;
__storeI64($l20, 0);
if (($addr = $l17 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t339;
__storeI64($l20 + 8, 0);
if (($addr = $l17 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t340;
__storeI64($l20 + 16, 0);
__storeI64($l17 + 3848, 0);
__storeI64($l17 + 3856, 0);
__storeI64($l17 + 3864, 0);
__storeI64($l17 + 3824, 0);
__storeI64($l17 + 3832, 0);
__storeI64($l17 + 3840, 0);
__storeI64($l17 + 3800, 0);
__storeI64($l17 + 3808, 0);
__storeI64($l17 + 3816, 0);
__storeI64($l17 + 3792, 0);
__storeI64($l17 + 3784, 0);
__storeI64($l17 + 3776, 0);
__storeI64($l17 + 3768, 0);
__storeI64($l17 + 3760, 0);
__storeI64($l17 + 3752, 0);
$l76 = 4294967295;
$l4 = 0.0;
if (($addr = $l17 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l77 = $t341;
$l78 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = ($l75 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t342 = ($l51 === $l27);
if ($t342) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3648) & 0xFFFFFFFF, $l22, 104);
do {
$t343 = ($l53 !== 0);
if ($t343) { break 1; }
F329::run(($l17 + 3648) & 0xFFFFFFFF);
} while (false);
$l55 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
if (($addr = $l17 + 3751) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t344 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t344;
if (($addr = $l17 + 3740) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t345;
if (($addr = $l17 + 3736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t346;
if (($addr = $l17 + 3732) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t347;
if (($addr = $l17 + 3696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t348;
if (($addr = $l17 + 3688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t349;
if (($addr = $l17 + 3684) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t350;
if (($addr = $l17 + 3680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t351;
if (($addr = $l17 + 3672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t352;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l17 + 3750) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t353 = \ord($__bloodpdfEngineM[$addr]);
$l43 = $t353;
$t354 = ($l43 + 4294967289) & 0xFFFFFFFF;
if ($t354 === 0) { break 1; } elseif ($t354 === 1) { break 3; } elseif ($t354 === 2) { break 2; } elseif ($t354 === 3) { break 4; } else { break 5; }
} while (false);
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t355);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t356);
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t357);
if (($addr = $l34 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l33 + 24, $t358);
if (($addr = $l17 + 3664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1528, $t359);
if (($addr = $l17 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1520, $t360);
if (($addr = $l17 + 3648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1512, $t361);
__storeI64($l17 + 1560, $l40);
__storeI64($l17 + 1552, $l39);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l49);
__storeF64($l17 + 1536, $l35);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l52, $t362);
if (($addr = $l25 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l52 + 4, $t363);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l47);
__storeI32($l17 + 1596, $l36);
__storeI328($l17 + 1615, $l41);
__storeI328($l17 + 1614, 7);
$l4 = $l4 + ($l19 + $l35);
F113::run(($l17 + 3800) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = $l55;
continue 9;
} while (false);
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t364);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t365);
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t366);
if (($addr = $l34 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l33 + 24, $t367);
if (($addr = $l17 + 3664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1528, $t368);
if (($addr = $l17 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1520, $t369);
if (($addr = $l17 + 3648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1512, $t370);
__storeI64($l17 + 1560, $l40);
__storeI64($l17 + 1552, $l39);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l49);
__storeF64($l17 + 1536, $l35);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l52, $t371);
if (($addr = $l25 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l52 + 4, $t372);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l47);
__storeI32($l17 + 1596, $l36);
__storeI328($l17 + 1615, $l41);
__storeI328($l17 + 1614, 9);
F113::run(($l17 + 3776) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
break 4;
} while (false);
F473::run(0, 0, 0);
$l27 = $l39;
$l22 = $l49;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t373 = ($l27 === 0);
if ($t373) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3544) & 0xFFFFFFFF, $l22, 104);
do {
$t374 = ($l40 !== 0);
if ($t374) { break 1; }
F329::run(($l17 + 3544) & 0xFFFFFFFF);
} while (false);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
F113::run(($l17 + 3752) & 0xFFFFFFFF, ($l17 + 3544) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t375 = __loadI64(0 + 1298456);
$l27 = $t375;
$l56 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l56 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1)))) | ($l27 & -4294967296));
F153::run($l49, ($l49) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
$l76 = (($l76 === 4294967295)) ? $l1 : $l76;
$l27 = $l55;
$l78 = $l47;
$l72 = $l36;
continue 7;
} while (false);
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t376);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t377);
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t378);
if (($addr = $l34 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l33 + 24, $t379);
if (($addr = $l17 + 3664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1528, $t380);
if (($addr = $l17 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1520, $t381);
if (($addr = $l17 + 3648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1512, $t382);
__storeI64($l17 + 1560, $l40);
__storeI64($l17 + 1552, $l39);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l49);
__storeF64($l17 + 1536, $l35);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l52, $t383);
if (($addr = $l25 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l52 + 4, $t384);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l47);
__storeI32($l17 + 1596, $l36);
__storeI328($l17 + 1615, $l41);
__storeI328($l17 + 1614, 10);
F113::run(($l17 + 3752) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
break 2;
} while (false);
$t385 = !(($l36 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t385) { break 21; }
$t386 = __loadI328U((((($l71 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
$t387 = ($t386 === 0);
if ($t387) { break 2; }
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t388);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t389);
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t390);
if (($addr = $l34 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l33 + 24, $t391);
if (($addr = $l17 + 3664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1528, $t392);
if (($addr = $l17 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1520, $t393);
if (($addr = $l17 + 3648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1512, $t394);
__storeI64($l17 + 1560, $l40);
__storeI64($l17 + 1552, $l39);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l49);
__storeF64($l17 + 1536, $l35);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l52, $t395);
if (($addr = $l25 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l52 + 4, $t396);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l47);
__storeI32($l17 + 1596, $l36);
__storeI328($l17 + 1614, $l43);
__storeI328($l17 + 1615, $l41);
F113::run(($l17 + 3824) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
} while (false);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t397);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t398);
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t399);
if (($addr = $l34 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l33 + 24, $t400);
if (($addr = $l17 + 3664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1528, $t401);
if (($addr = $l17 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1520, $t402);
if (($addr = $l17 + 3648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 1512, $t403);
__storeI64($l17 + 1560, $l40);
__storeI64($l17 + 1552, $l39);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l49);
__storeF64($l17 + 1536, $l35);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l52, $t404);
if (($addr = $l25 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l52 + 4, $t405);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l47);
__storeI32($l17 + 1596, $l36);
__storeI328($l17 + 1614, $l43);
__storeI328($l17 + 1615, $l41);
$l73 = $l73 + $l35;
F113::run(($l17 + 3848) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = $l55;
continue 2;
} while (false);
break;
}
$t406 = __loadI64(0 + 1298456);
$l27 = $t406;
$l40 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l40 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1)))) | ($l27 & -4294967296));
F153::run($l75, ($l75) ? ((($l53 === 0)) ? $l51 : 0) : $l51, $l53);
__storeI6432(0 + 1298456, $l27);
do {
if (($addr = $l17 + 3760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t407;
$t408 = ((1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t408) { break 1; }
if (($addr = $l17 + 3864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t409;
if (($addr = $l17 + 3856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t410;
$l27 = $l39;
if (($addr = $l17 + 3848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t411;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t412 = ($l27 === 0);
if ($t412) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t413 = __loadI64(0 + 1298456);
$l27 = $t413;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t414;
if (($addr = $l17 + 3808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t415;
$l27 = $l39;
if (($addr = $l17 + 3800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t416;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t417 = ($l27 === 0);
if ($t417) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t418 = __loadI64(0 + 1298456);
$l27 = $t418;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2344, $t419);
if (($addr = $l17 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2336, $t420);
if (($addr = $l17 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2328, $t421);
if (($addr = $l17 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2320, $t422);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F113::run($l20, ($l17 + 3336) & 0xFFFFFFFF);
if (($addr = $l17 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t423;
if (($addr = $l17 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t424;
$l27 = $l39;
if (($addr = $l17 + 3776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t425;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t426 = ($l27 === 0);
if ($t426) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t427 = __loadI64(0 + 1298456);
$l27 = $t427;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t428;
if (($addr = $l17 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t429;
$l27 = $l39;
if (($addr = $l17 + 3824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t430;
$l22 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t431 = ($l27 === 0);
if ($t431) { break 4; }
__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t433 = !(($l77 ^ \PHP_INT_MIN) < ($t432 ^ \PHP_INT_MIN));
if ($t433) { break 17; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = ($t434 + ((($l77 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l36 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t435 + $t436;
$l35 = $l4 + ($l19 + ($l73 + $l79));
if (($addr = $l17 + 3752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t437;
$l22 = ($l49 + 24) & 0xFFFFFFFF;
$l6 = $l28 + (0.5);
if (($addr = $l36 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l80 = $t438;
if (($addr = $l36 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l81 = $t439;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t440 = ($l40 !== $l27);
if ($t440) { break 1; }
$l27 = $l40;
break 26;
} while (false);
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t441;
$t442 = (((int)((($l35 + $l28) <= $l6))) === 0);
if ($t442) { break 25; }
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l35 = $l35 + ($l19 + $l28);
continue 1;
}
} while (false);
if (($addr = $l17 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t443;
$t444 = !(($l36 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t444) { break 17; }
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t446;
$t447 = !(($l22 ^ \PHP_INT_MIN) < ($t445 ^ \PHP_INT_MIN));
if ($t447) { break 18; }
if (($addr = $l17 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t448;
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t449 + ((($l22 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t450;
if (($addr = $l22 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l73 = $t451;
if (($addr = $l22 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t452;
if (($addr = $l22 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t453;
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t455;
F410::run(($l17 + 3336) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, $l23, (($l27 === 0)) ? 1298688 : $t454, $l27);
$l51 = 1;
$l53 = 1;
do {
$t456 = F1692::run(($l17 + 64) & 0xFFFFFFFF);
$t457 = (($t456 & 1) === 0);
if ($t457) { break 1; }
$l22 = ($l71 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t458;
$l53 = ((($l36 > 1)) ? $l36 : 1);
if (($addr = $l22 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t459;
$l51 = ((($l22 > 1)) ? $l22 : 1);
} while (false);
$l6 = $l6 + $l35;
if (($addr = $l17 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t460;
$l22 = ($l36 + 24) & 0xFFFFFFFF;
$l39 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
$l4 = $l28 + (0.5);
$l27 = 0;
if (($addr = $l17 + 3344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t461;
$l35 = $l79;
$l73 = $l73 + $l19;
$l19 = $l73;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t462 = ($l40 !== $l27);
if ($t462) { break 1; }
$l27 = $l40;
break 22;
} while (false);
do {
do {
$t463 = __loadF64((($l22 + 4294967280) & 0xFFFFFFFF));
$l28 = $t463;
$l35 = $l28 - $l35;
$t464 = (((int)(($l35 >= (0.0)))) === 0);
if ($t464) { break 1; }
$t465 = ($l35 != (0.0));
if ($t465) { break 2; }
} while (false);
$l35 = 0.0;
} while (false);
do {
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t467 = $l19 + $l35;
$l35 = $t466;
$l19 = $t467 + $l35;
$t468 = (((int)(((((($l39 === $l27)) ? $l6 : (0.0)) + $l19) <= $l4))) === 0);
if ($t468) { break 1; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l35 = $l35 + $l28;
continue 2;
} while (false);
break;
}
$t469 = ((int)(!(($l27 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) | ($l2 ^ 1);
if ($t469) { break 20; }
__copy($__bloodpdfEngineM, $l63, ($l17 + 168) & 0xFFFFFFFF, 104);
break 21;
} while (false);
$l22 = 0;
$t470 = __loadI64(0 + 1298456);
$l27 = $t470;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
__copy($__bloodpdfEngineM, $l62, ($l17 + 64) & 0xFFFFFFFF, 104);
break 23;
} while (false);
if (($addr = $l17 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t471;
$t472 = (((int)(($l27 === 0))) === 0);
if ($t472) { break 24; }
$t473 = $l37;
if ($t473) { break 3; }
} while (false);
$l27 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t474 = ($l27 === 0);
if ($t474) { break 16; }
$t475 = $l2 & ((int)((($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))));
if ($t475) { break 3; }
break 25;
} while (false);
if (($addr = $l17 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t476;
$t477 = ($l27 !== 0);
if ($t477) { break 22; }
} while (false);
$t478 = ($l2 === 0);
if ($t478) { break 23; }
} while (false);
$t479 = (((int)((($l35 + ($l3 + $l7)) > $l59))) === 0);
if ($t479) { break 22; }
break 21;
} while (false);
F48::run(1515031057, 562);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 656);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 725);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 938);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 966);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 1024);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 1259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t480 = ((int)(($l27 !== 0))) | ($l2 ^ 1);
if ($t480) { break 2; }
__copy($__bloodpdfEngineM, $l63, ($l17 + 168) & 0xFFFFFFFF, 104);
} while (false);
$l49 = 0;
$l22 = 1;
break 4;
} while (false);
do {
$l39 = (((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 1;
$t481 = (($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t481) { break 1; }
__copy($__bloodpdfEngineM, $l62, ($l17 + 168) & 0xFFFFFFFF, 104);
$l49 = 1;
$l22 = 0;
break 4;
} while (false);
do {
$t482 = !(($l51 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t482) { break 1; }
$l27 = (\is_int($v64 = $l40 - $l39) ? $v64 : __sub64($l40, $l39));
$t483 = !(($l27 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN));
if ($t483) { break 1; }
$l27 = (\is_int($v64 = $l53 - $l27) ? $v64 : __sub64($l53, $l27));
$l53 = (\is_int($v64 = $l39 - $l27) ? $v64 : __sub64($l39, $l27));
$l53 = ((($l51 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l51;
$l39 = ((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (((($l53 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l53 : $l39) : $l51;
} while (false);
$l27 = 0;
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
if (($addr = $l17 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t484;
__storeI64($l20 + 16, 0);
$l22 = 0;
F78::run(($l17 + 24) & 0xFFFFFFFF, 0, 0, 0, 104, $l39, 0, 2535395813);
__storeI64($l17 + 2304, 0);
__storeI32($l17 + 2300, 0);
if (($addr = $l17 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 2312, $t485);
if (($addr = $l17 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l17 + 2296, $t486);
$l53 = 0;
do {
$t487 = ($l40 === $l39);
if ($t487) { break 1; }
F78::run($l17, 0, 0, 0, 104, (\is_int($v64 = $l40 - $l39) ? $v64 : __sub64($l40, $l39)), 0, 2535395813);
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t488;
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t489;
} while (false);
__storeI64($l17 + 2288, $l53);
__storeI64($l17 + 2280, 0);
__storeI32($l17 + 2276, 0);
__storeI32($l17 + 2272, $l22);
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t490 = ($l40 === $l27);
if ($t490) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
do {
$t491 = ($l51 !== 0);
if ($t491) { break 1; }
F329::run(($l17 + 1512) & 0xFFFFFFFF);
} while (false);
F113::run(((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (($l17 + 2296) & 0xFFFFFFFF) : (($l17 + 2272) & 0xFFFFFFFF), ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t492 = __loadI64(0 + 1298456);
$l27 = $t492;
$l39 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l51 === 0)) ? $l40 : 0) : $l40, $l51);
__storeI6432(0 + 1298456, $l27);
do {
do {
if (($addr = $l17 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t493;
$l40 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$t494 = (($l27 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t494) { break 1; }
do {
do {
if (($addr = $l17 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t495 + (__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l22 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = ($t496 + $t497) - $l79;
$t498 = (((int)(($l35 >= (0.0)))) === 0);
if ($t498) { break 1; }
$t499 = ($l35 != (0.0));
if ($t499) { break 2; }
} while (false);
$l35 = 0.0;
} while (false);
if (($addr = $l17 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t500;
__storeF64($l17 + 3248, $l4);
if (($addr = $l17 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t501;
__storeF64($l17 + 3240, $l28);
if (($addr = $l17 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l80 = $t502;
__storeF64($l17 + 3232, $l80);
if (($addr = $l17 + 3352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l81 = $t503;
__storeF64($l17 + 3144, $l81);
__storeF64($l17 + 3136, $l79);
if (($addr = $l17 + 3336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t504;
__storeF64($l17 + 3128, $l79);
__storeF64($l17 + 3152, $l35);
__storeF64($l17 + 3256, $l73 + $l35);
F1693::run(($l17 + 3544) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 3232) & 0xFFFFFFFF, ($l17 + 3128) & 0xFFFFFFFF, 1, 0, ($l17 + 2296) & 0xFFFFFFFF);
if (($addr = $l17 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t505;
$t506 = ($l27 === 0);
if ($t506) { break 2; }
do {
do {
if (($addr = $l17 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t507;
$l36 = ($l22 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t508 = __loadF64((($l36 + 4294967200) & 0xFFFFFFFF));
$t509 = __loadF64((($l36 + 4294967216) & 0xFFFFFFFF));
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t510;
$l19 = ($t508 + $t509) - $l35;
$t511 = (((int)(($l19 >= (0.0)))) === 0);
if ($t511) { break 1; }
$t512 = ($l19 != (0.0));
if ($t512) { break 2; }
} while (false);
$l19 = 0.0;
} while (false);
$l35 = $l28 - $l35;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t513 = ($l27 === 0);
if ($t513) { break 2; }
F112::run($l0, $l22, 0.0, $l35);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l17 + 2336, $l4);
__storeF64($l17 + 2328, $l28);
__storeF64($l17 + 2320, $l80);
__storeF64($l17 + 2808, $l81);
__storeF64($l17 + 2800, $l28);
__storeF64($l17 + 2792, $l79);
__storeF64($l17 + 2816, $l19);
__storeF64($l17 + 2344, $l6 + $l19);
$l22 = 0;
F1693::run(($l17 + 3440) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2320) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, 0, 1, ($l17 + 2272) & 0xFFFFFFFF);
F473::run(0, 0, 0);
__copy($__bloodpdfEngineM, $l62, ($l17 + 3544) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l63, ($l17 + 3440) & 0xFFFFFFFF, 104);
$l49 = 0;
break 5;
} while (false);
F45::run(1267697906, 1117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 1169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t514 = ((int)(($l27 !== 0))) | ($l2 ^ 1);
if ($t514) { break 1; }
if (($addr = $l17 + 3864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t515;
if (($addr = $l17 + 3856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t516;
$l27 = $l39;
if (($addr = $l17 + 3848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t517;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t518 = ($l27 === 0);
if ($t518) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t519 = __loadI64(0 + 1298456);
$l27 = $t519;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t520;
if (($addr = $l17 + 3808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t521;
$l27 = $l39;
if (($addr = $l17 + 3800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t522;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t523 = ($l27 === 0);
if ($t523) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t524 = __loadI64(0 + 1298456);
$l27 = $t524;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l4 + ($l79 + ($l73 + $t525));
do {
do {
if (($addr = $l17 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = (($t526 - $l73) - $l79) - $l4;
$t527 = (((int)(($l35 >= (0.0)))) === 0);
if ($t527) { break 1; }
$t528 = ($l35 != (0.0));
if ($t528) { break 2; }
} while (false);
$l35 = 0.0;
} while (false);
__storeF64($l17 + 2344, $l35);
if (($addr = $l17 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2336, $t529);
__storeF64($l17 + 2328, $l19);
if (($addr = $l17 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2320, $t530);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F113::run($l20, ($l17 + 3336) & 0xFFFFFFFF);
if (($addr = $l17 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t531;
if (($addr = $l17 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t532;
$l27 = $l39;
if (($addr = $l17 + 3776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t533;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t534 = ($l27 === 0);
if ($t534) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t535 = __loadI64(0 + 1298456);
$l27 = $t535;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t536;
if (($addr = $l17 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t537;
$l27 = $l39;
if (($addr = $l17 + 3824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t538;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t539 = ($l27 === 0);
if ($t539) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l49 = 0;
$t540 = __loadI64(0 + 1298456);
$l27 = $t540;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
__copy($__bloodpdfEngineM, $l63, ($l17 + 64) & 0xFFFFFFFF, 104);
$l22 = 1;
break 3;
} while (false);
do {
$l39 = (((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 1;
$t541 = (($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t541) { break 1; }
if (($addr = $l17 + 3864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t542;
if (($addr = $l17 + 3856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t543;
$l27 = $l39;
if (($addr = $l17 + 3848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t544;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t545 = ($l27 === 0);
if ($t545) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t546 = __loadI64(0 + 1298456);
$l27 = $t546;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t547;
if (($addr = $l17 + 3808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t548;
$l27 = $l39;
if (($addr = $l17 + 3800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t549;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t550 = ($l27 === 0);
if ($t550) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t551 = __loadI64(0 + 1298456);
$l27 = $t551;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l4 + ($l79 + ($l73 + $t552));
do {
do {
if (($addr = $l17 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = (($t553 - $l73) - $l79) - $l4;
$t554 = (((int)(($l35 >= (0.0)))) === 0);
if ($t554) { break 1; }
$t555 = ($l35 != (0.0));
if ($t555) { break 2; }
} while (false);
$l35 = 0.0;
} while (false);
__storeF64($l17 + 2344, $l35);
if (($addr = $l17 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2336, $t556);
__storeF64($l17 + 2328, $l19);
if (($addr = $l17 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 2320, $t557);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F113::run($l20, ($l17 + 3336) & 0xFFFFFFFF);
if (($addr = $l17 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t558;
if (($addr = $l17 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t559;
$l27 = $l39;
if (($addr = $l17 + 3776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t560;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t561 = ($l27 === 0);
if ($t561) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t562 = __loadI64(0 + 1298456);
$l27 = $t562;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t563;
if (($addr = $l17 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t564;
$l27 = $l39;
if (($addr = $l17 + 3824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t565;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t566 = ($l27 === 0);
if ($t566) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
F113::run($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = 0;
$t567 = __loadI64(0 + 1298456);
$l27 = $t567;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
__copy($__bloodpdfEngineM, $l62, ($l17 + 64) & 0xFFFFFFFF, 104);
break 2;
} while (false);
$l27 = 0;
__storeI64($l17 + 3120, 0);
__storeI64($l17 + 3112, 0);
__storeI64($l17 + 3104, 0);
__storeI64($l17 + 3080, 0);
__storeI64($l17 + 3088, 0);
__storeI64($l17 + 3096, 0);
if (($addr = $l17 + 3768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t568;
$l22 = $l49;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t569 = ($l40 === $l27);
if ($t569) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F113::run(((($l27 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (($l17 + 3104) & 0xFFFFFFFF) : (($l17 + 3080) & 0xFFFFFFFF), ($l17 + 3440) & 0xFFFFFFFF);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
continue 1;
}
} while (false);
$t570 = __loadI64(0 + 1298456);
$l27 = $t570;
$l39 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1)))) | ($l27 & -4294967296));
F153::run($l49, ($l49) ? ((($l51 === 0)) ? $l40 : 0) : $l40, $l51);
__storeI6432(0 + 1298456, $l27);
__storeI64($l17 + 3056, 0);
__storeI64($l17 + 3064, 0);
__storeI64($l17 + 3072, 0);
if (($addr = $l17 + 3808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t571;
$l27 = $l40;
if (($addr = $l17 + 3800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t572;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t573 = ($l27 === 0);
if ($t573) { break 2; }
F109::run(($l17 + 1512) & 0xFFFFFFFF, $l22, $l57, $l58);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
F113::run(($l17 + 3056) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l17 + 3048, 0);
__storeI64($l17 + 3040, 0);
__storeI64($l17 + 3032, 0);
if (($addr = $l17 + 3864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t574;
if (($addr = $l17 + 3856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t575;
$l27 = $l51;
if (($addr = $l17 + 3848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t576;
$l22 = $l49;
if (($addr = $l17 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t577;
$l35 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t578 = ($l27 === 0);
if ($t578) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2928) & 0xFFFFFFFF, $l22, 104);
if (($addr = $l17 + 2936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 2928) & 0xFFFFFFFF, 0.0, $l35 - $t579);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
if (($addr = $l17 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $l35 + $t580;
F113::run(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 2928) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t581 = __loadI64(0 + 1298456);
$l27 = $t581;
$l53 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l53 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l53 + 1) ? $v64 : __add64($l53, 1)))) | ($l27 & -4294967296));
F153::run($l49, ($l49) ? ((($l39 === 0)) ? $l51 : 0) : $l51, $l39);
__storeI6432(0 + 1298456, $l27);
$l35 = ($l19 + $l79) + $l35;
if (($addr = $l17 + 3816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t582 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t582;
$l27 = $l40;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t583 = ($l27 === 0);
if ($t583) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2824) & 0xFFFFFFFF, $l22, 104);
if (($addr = $l17 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 2824) & 0xFFFFFFFF, 0.0, $l35 - $t584);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
if (($addr = $l17 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $l35 + ($l19 + $t585);
F113::run(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 2824) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t586 = __loadI64(0 + 1298456);
$l27 = $t586;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l39 === 0)) ? $l40 : 0) : $l40, $l39);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t587;
if (($addr = $l17 + 3112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t588;
$l28 = $l35;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t589 = ($l27 === 0);
if ($t589) { break 2; }
$t590 = __loadF64((($l22 + 8) & 0xFFFFFFFF));
F112::run($l0, $l22, 0.0, $l28 - $t590);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$t591 = __loadF64((($l22 + 24) & 0xFFFFFFFF));
$l28 = $l28 + ($l19 + $t591);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$l4 = ($l28 - $l35) - $l19;
$t592 = (((int)(($l4 >= (0.0)))) === 0);
if ($t592) { break 1; }
$t593 = ($l4 != (0.0));
if ($t593) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
__storeF64($l17 + 2264, $l4);
if (($addr = $l17 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t594;
__storeF64($l17 + 2256, $l4);
__storeF64($l17 + 2248, $l35);
if (($addr = $l17 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l73 = $t595;
__storeF64($l17 + 2240, $l73);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2240) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3104) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F113::run(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 3336) & 0xFFFFFFFF);
__storeF64($l17 + 2808, $l4);
__storeF64($l17 + 2792, $l73);
__storeF64($l17 + 2800, $l6);
__storeF64($l17 + 2816, $l28 - $l6);
F1693::run(($l17 + 3232) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, 1, 0, ($l17 + 3032) & 0xFFFFFFFF);
__storeI64($l17 + 2784, 0);
__storeI64($l17 + 2776, 0);
__storeI64($l17 + 2768, 0);
if (($addr = $l17 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t596;
$l49 = ((int)(($l40 !== 0))) | $l74;
$l28 = $l19 + ((($l49) ? $l79 : (0.0)) + $l6);
if (($addr = $l17 + 3072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t597;
$l27 = $l40;
if (($addr = $l17 + 3056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t598;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t599 = ($l27 === 0);
if ($t599) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2664) & 0xFFFFFFFF, $l22, 104);
if (($addr = $l17 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 2664) & 0xFFFFFFFF, 0.0, $l28 - $t600);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
if (($addr = $l17 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $l28 + ($l19 + $t601);
F113::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2664) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t602 = __loadI64(0 + 1298456);
$l27 = $t602;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l39 === 0)) ? $l40 : 0) : $l40, $l39);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t603;
if (($addr = $l17 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t604;
$l35 = $l28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t605 = ($l27 === 0);
if ($t605) { break 2; }
$t606 = __loadF64((($l22 + 8) & 0xFFFFFFFF));
F112::run($l0, $l22, 0.0, $l35 - $t606);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$t607 = __loadF64((($l22 + 24) & 0xFFFFFFFF));
$l35 = $l35 + ($l19 + $t607);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$l79 = ($l35 - $l28) - $l19;
$t608 = (((int)(($l79 >= (0.0)))) === 0);
if ($t608) { break 1; }
$t609 = ($l79 != (0.0));
if ($t609) { break 2; }
} while (false);
$l79 = 0.0;
} while (false);
__storeF64($l17 + 2232, $l79);
__storeF64($l17 + 2224, $l4);
__storeF64($l17 + 2216, $l28);
__storeF64($l17 + 2208, $l73);
F145::run(($l17 + 3128) & 0xFFFFFFFF, 8, ($l17 + 2208) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3080) & 0xFFFFFFFF);
do {
$t610 = ($l76 === 4294967295);
if ($t610) { break 1; }
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t611;
$t612 = !(($l76 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t612) { break 1; }
if (($addr = $l58) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($t613 + ((($l76 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F595::run(($l17 + 1512) & 0xFFFFFFFF);
$t614 = F74::run($l58, 696, 2535395813);
__copy($__bloodpdfEngineM, $t614, ($l17 + 1512) & 0xFFFFFFFF, 696);
__storeI6432($l17 + 3220, $l27);
} while (false);
F113::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 3128) & 0xFFFFFFFF);
if (($addr = $l17 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t615;
if (($addr = $l17 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t616;
$l27 = $l39;
if (($addr = $l17 + 3776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t617;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t618 = ($l27 === 0);
if ($t618) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2560) & 0xFFFFFFFF, $l22, 104);
if (($addr = $l17 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 2560) & 0xFFFFFFFF, 0.0, $l35 - $t619);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
if (($addr = $l17 + 2584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $l35 + ($l19 + $t620);
F113::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2560) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t621 = __loadI64(0 + 1298456);
$l27 = $t621;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
if (($addr = $l17 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t622;
if (($addr = $l17 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t623;
$l27 = $l39;
if (($addr = $l17 + 3824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t624;
$l22 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t625 = ($l27 === 0);
if ($t625) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2456) & 0xFFFFFFFF, $l22, 104);
if (($addr = $l17 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 2456) & 0xFFFFFFFF, 0.0, $l35 - $t626);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l22 = ($l22 + 104) & 0xFFFFFFFF;
if (($addr = $l17 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $l35 + $t627;
F113::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2456) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l22 = 0;
$t628 = __loadI64(0 + 1298456);
$l27 = $t628;
$l51 = $l27 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l27 & -4294967296));
F153::run($l36, ($l36) ? ((($l40 === 0)) ? $l39 : 0) : $l39, $l40);
__storeI6432(0 + 1298456, $l27);
__storeF64($l17 + 2440, $l4);
__storeF64($l17 + 2424, $l73);
__storeF64($l17 + 2432, $l6);
__storeF64($l17 + 2448, ($l81 + $l80) + ($l35 - $l6));
F1693::run(($l17 + 2320) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2424) & 0xFFFFFFFF, ($l17 + 2424) & 0xFFFFFFFF, $l49, 1, ($l17 + 2768) & 0xFFFFFFFF);
F473::run(0, 0, 0);
__copy($__bloodpdfEngineM, $l62, ($l17 + 3232) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l63, ($l17 + 2320) & 0xFFFFFFFF, 104);
$l49 = 0;
break 2;
} while (false);
$l49 = 1;
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($l17 + 601) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l17 + 601) & 0xFFFFFFFF, 0, 111);
__copy($__bloodpdfEngineM, ($l17 + 379) & 0xFFFFFFFF, ($l17 + 490) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l17 + 490) & 0xFFFFFFFF, 0, 111);
do {
do {
do {
$t629 = $l22;
if ($t629) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 272) & 0xFFFFFFFF, $l65, 104);
if (($addr = $l17 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = __u64tof($l32);
$l22 = $l42 & 255;
if (($addr = $l17 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l29 + $l7;
if (($addr = $l17 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 272) & 0xFFFFFFFF, ($t630 + ($l8 + ($l38 * (($l22) ? ($l5 - $l35) : $l35)))) - $t631, $l29 - $t632);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t633;
if (($addr = $l17 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l29 + $t634;
$l35 = $l29 - $l9;
$t635 = ($l19 > $l35);
if ($t635) { break 1; }
$t636 = ($l35 != $l35);
if ($t636) { break 1; }
do {
$t637 = ($l19 == $l35);
if ($t637) { break 1; }
$l19 = $l35;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l19);
if (($addr = $l17 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t638;
__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
F113::run($l15, ($l17 + 272) & 0xFFFFFFFF);
do {
$t639 = $l49;
if ($t639) { break 1; }
do {
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t640 = (((int)(($l32 === 0))) === 0);
if ($t640) { break 1; }
F45::run(1515031057, 1124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l17 + 1448, $l9);
$l36 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)(($l22 !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
__copy($__bloodpdfEngineM, $l65, $l64, 104);
$l22 = 1;
__storeI328($l17 + 1320, 1);
__copy($__bloodpdfEngineM, $l66, ($l17 + 1512) & 0xFFFFFFFF, 111);
break 3;
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t641 = (((int)(($l21 === 0))) === 0);
if ($t641) { break 3; }
F45::run(1515031057, 1178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = 0;
$l36 = 1;
$t642 = $l49;
if ($t642) { continue 10; }
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t643;
$t644 = ($l29 > $l3);
if ($t644) { break 1; }
$t645 = ($l3 != $l3);
if ($t645) { break 1; }
do {
$t646 = ($l29 == $l3);
if ($t646) { break 1; }
$l29 = $l3;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l29);
do {
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t647 = (((int)(($l32 === 0))) === 0);
if ($t647) { break 1; }
F45::run(1515031057, 1195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l17 + 1448, $l9);
$l36 = 0;
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
__copy($__bloodpdfEngineM, $l65, $l64, 104);
$l22 = 1;
__storeI328($l17 + 1320, 1);
__copy($__bloodpdfEngineM, $l66, ($l17 + 1512) & 0xFFFFFFFF, 111);
} while (false);
$l21 = 0;
$l69 = 0;
$l31 = 0.0;
$l2 = 0;
$l29 = $l9;
continue 9;
} while (false);
$l36 = 1;
$l22 = 0;
if (($addr = $l17 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t648;
break 7;
} while (false);
$t649 = !(($l32 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t649) { break 2; }
if (($addr = $l17 + 1456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t651 = __loadI64((($t650 + (((($l32 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t652 = (($l21 ^ \PHP_INT_MIN) < ($t651 ^ \PHP_INT_MIN));
if ($t652) { break 2; }
} while (false);
do {
if (($addr = $l17 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t653;
$t654 = ($l29 > $l19);
if ($t654) { break 1; }
$t655 = ($l19 != $l19);
if ($t655) { break 1; }
do {
$t656 = ($l29 == $l19);
if ($t656) { break 1; }
$l29 = $l19;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t657;
$l29 = $l29 - $l9;
$t658 = ($l19 > $l29);
if ($t658) { break 1; }
$t659 = ($l29 != $l29);
if ($t659) { break 1; }
do {
$t660 = ($l19 == $l29);
if ($t660) { break 1; }
$l19 = $l29;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l19);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
$t661 = ($l32 === 0);
if ($t661) { break 2; }
__storeF64($l17 + 1448, $l9);
F1690::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l32, $l10, $l11, $l12, $l8, $l9, $l30, (int)((($l42 & 255) !== 0)), $l37, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l7 = 0.0;
$l29 = $l9;
} while (false);
$l19 = __u64tof($l32);
$l31 = ($l42 & 255) ? ($l5 - $l19) : $l19;
$l29 = $l7 + $l29;
if (($addr = $l17 + 1294) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t662 = \ord($__bloodpdfEngineM[$addr]);
$t663 = ($t662 !== 3);
if ($t663) { break 2; }
do {
$t664 = ($l32 === 0);
if ($t664) { break 1; }
$l19 = 0.0;
if (($addr = $l17 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t665 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t666 = (((int)(($t665 > ($l29 + (0.1))))) === 0);
if ($t666) { break 4; }
} while (false);
if (($addr = $l17 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t667 - $l8;
break 3;
} while (false);
F45::run(1515031057, 1290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l17 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t668;
} while (false);
if (($addr = $l17 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 1192) & 0xFFFFFFFF, (($l8 + ($l38 * $l31)) + $l19) - $t669, $l29 - $t670);
do {
if (($addr = $l17 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t671;
$l29 = $l35 + $l29;
$l35 = $l29 - $l9;
$t672 = ($l19 > $l35);
if ($t672) { break 1; }
$t673 = ($l35 != $l35);
if ($t673) { break 1; }
do {
$t674 = ($l19 == $l35);
if ($t674) { break 1; }
$l19 = $l35;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
__storeF64($l17 + 1440, $l19);
if (($addr = $l17 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t675;
__storeI64($l17 + 1432, ((($l27 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l27);
do {
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t676 = (((int)(($l21 === 0))) === 0);
if ($t676) { break 1; }
F45::run(1515031057, 1425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l17 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t677;
F113::run($l15, ($l17 + 1192) & 0xFFFFFFFF);
$l36 = 1;
$l22 = 0;
} while (false);
$l69 = $l70;
$l2 = 1;
continue 1;
}
} while (false);
F45::run(1515031057, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l29 = $l19;
} while (false);
if (($addr = $l17 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t678;
do {
do {
$t679 = ($l32 !== 0);
if ($t679) { break 1; }
do {
$t680 = (((int)(($l38 >= (0.0)))) === 0);
if ($t680) { break 1; }
$t681 = ($l38 != (0.0));
if ($t681) { break 3; }
} while (false);
$l38 = 0.0;
break 2;
} while (false);
$t682 = F413::run($l28, $l38);
$l38 = $t682;
} while (false);
$l31 = $l35 + ($l31 + $l38);
if (($addr = $l17 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t683;
continue 3;
} while (false);
$l29 = $l19;
} while (false);
$t684 = __loadI64((($l34 + 40) & 0xFFFFFFFF));
$l40 = $t684;
$l32 = 0;
$l36 = ($l34 + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ((__mul32((($l32 & 0xFFFFFFFF)), 104)) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t685 = ($l40 === $l32);
if ($t685) { continue 3; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
if (($addr = $l36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = ($t686 + $l34) & 0xFFFFFFFF;
$l37 = ($l34 + 104) & 0xFFFFFFFF;
$l34 = $l37;
if (($addr = $l33) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t687;
$t688 = ($l29 > $l35);
if ($t688) { continue 1; }
$l34 = $l37;
$t689 = ($l35 != $l35);
if ($t689) { continue 1; }
break;
}
$l29 = (($l29 == $l35)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l35))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1]) : $l35;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l17 + 3872) & 0xFFFFFFFF;
return $l19;
}
}
