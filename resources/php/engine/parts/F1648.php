<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1648 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l8 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, 0, 48);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
$l11 = (int)(($l10 === 0));
F631::run(($l8 + 288) & 0xFFFFFFFF, ($l11) ? 1298688 : $l9, $l10, $l0);
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
if (($addr = $l8 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
if (($addr = $l8 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t5;
if (($addr = $l8 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t6;
if (($addr = $l8 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t7;
$l18 = 0;
$l19 = 0;
do {
$t8 = $l11;
if ($t8) { break 1; }
F78::run($l8, 0, 0, 0, 1, $l10, 0, 3952520397);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t9;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t10;
} while (false);
__storeI64($l8 + 280, $l19);
__storeI64($l8 + 272, 0);
__storeI32($l8 + 268, 0);
__storeI32($l8 + 264, $l18);
$l18 = ($l9 + 84) & 0xFFFFFFFF;
$l19 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l19 === 0);
if ($t11) { break 2; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
$t14 = !(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t14) { break 3; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = __loadI328U((((($t15 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l11 = $t16;
$t17 = F74::run(($l8 + 264) & 0xFFFFFFFF, 1, 3952520397);
__storeI328($t17, $l11);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l8 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t18;
$l21 = ($l20 + 1) & 0xFFFFFFFF;
$l22 = ($l17 + 8) & 0xFFFFFFFF;
$l23 = ($l14 + 8) & 0xFFFFFFFF;
$l24 = ($l0 + 2144) & 0xFFFFFFFF;
$l25 = ((($l8 + 24) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l26 = ((($l8 + 24) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l27 = ((($l8 + 160) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l28 = ((($l8 + 160) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t19;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t20;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t21;
if (($addr = $l8 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t22;
$l18 = $l9;
$l19 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t23 = ($l10 === $l19);
if ($t23) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 160) & 0xFFFFFFFF, $l18, 104);
do {
$t24 = ($l31 !== 0);
if ($t24) { break 1; }
F329::run(($l8 + 160) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t26;
$t27 = (($l11 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
F48::run(1976260198, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l8 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l20);
} while (false);
do {
$t30 = ($l12 === 0);
if ($t30) { break 1; }
F85::run($l14);
} while (false);
do {
$t31 = ($l15 === 0);
if ($t31) { break 1; }
F85::run($l17);
} while (false);
$t32 = __loadI64(0 + 1298456);
$l19 = $t32;
$l7 = $l19 & 4294967295;
__storeI64(0 + 1298456, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1)))) | ($l19 & -4294967296));
F153::run($l9, ($l9) ? ((($l31 === 0)) ? $l10 : 0) : $l10, $l31);
__storeI6432(0 + 1298456, $l19);
$__bloodpdfEngineG0 = ($l8 + 336) & 0xFFFFFFFF;
return;
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
if (($addr = $l8 + 263) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t33;
if (($addr = $l8 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t34;
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t35;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t36;
if (($addr = $l8 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t37;
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t38;
do {
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = ($t39 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l38 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = (($t40 & 6) === 2);
if ($t41) { break 1; }
if (($addr = $l38 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t42;
do {
$t43 = F416::run($l30);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
F568::run($l0, $l30);
$l30 = 0;
__storeI328($l4, 0);
} while (false);
F110::run(($l8 + 128) & 0xFFFFFFFF, $l33, $l24);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t45;
do {
do {
do {
do {
do {
$t46 = (((int)(($l29 >= (0.0)))) === 0);
if ($t46) { break 1; }
$t47 = ($l39 >= (0.0));
if ($t47) { break 2; }
} while (false);
do {
$t48 = (((int)(($l29 <= (0.0)))) === 0);
if ($t48) { break 1; }
$t49 = ($l39 <= (0.0));
if ($t49) { break 3; }
} while (false);
$l29 = $l29 + $l39;
break 4;
} while (false);
$t50 = ($l29 > $l39);
if ($t50) { break 3; }
$t51 = ($l29 != $l39);
if ($t51) { break 2; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l39))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
break 3;
} while (false);
$t52 = ($l29 < $l39);
if ($t52) { break 2; }
$t53 = ($l29 != $l39);
if ($t53) { break 1; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l39))[1]) | (\unpack('q', \pack('e', $l29))[1]))))[1];
break 2;
} while (false);
$l29 = $l39;
} while (false);
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = $t54;
if ($t55) { break 1; }
do {
$t56 = (((int)(($l29 > (0.0)))) === 0);
if ($t56) { break 1; }
do {
$t57 = F414::run($l0);
$t58 = (((int)(($l29 <= $t57))) === 0);
if ($t58) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l29 + $t59);
break 3;
} while (false);
F417::run($l0);
break 2;
} while (false);
$t60 = (((int)(($l29 < (0.0)))) === 0);
if ($t60) { break 1; }
do {
do {
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l29 + $t61;
$t62 = (((int)(($l29 >= (0.0)))) === 0);
if ($t62) { break 1; }
$t63 = ($l29 != (0.0));
if ($t63) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
__storeF64($l0 + 3144, $l29);
} while (false);
do {
$t64 = !(($l19 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = $t65 & 1;
if ($t66) { break 1; }
do {
$t67 = (($l38 & 255) === 2);
if ($t67) { break 1; }
$t68 = !(($l19 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t68) { break 4; }
if (($addr = $l21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$t70 = ($t69 !== 2);
if ($t70) { break 2; }
} while (false);
$t71 = !(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t71) { break 5; }
$t72 = !(($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t72) { break 6; }
do {
do {
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t73 - ($l36 + $l34);
$t74 = (((int)(($l29 >= (0.0)))) === 0);
if ($t74) { break 1; }
$t75 = ($l29 != (0.0));
if ($t75) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = ($l29 + $l34) + $t76;
$t77 = F414::run($l0);
$t78 = (((int)(($l29 > ($t77 + (0.02))))) === 0);
if ($t78) { break 1; }
$t79 = F403::run($l0);
$t80 = (((int)(($l29 <= ($t79 + (0.02))))) === 0);
if ($t80) { break 1; }
F417::run($l0);
} while (false);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t81;
__storeF64($l3, $l29);
$t82 = F416::run($l38);
$t83 = (($t82 & 1) === 0);
if ($t83) { break 1; }
__storeI328($l4, $l38);
$l30 = $l38;
} while (false);
__storeF64($l8 + 48, $l34);
__storeF64($l8 + 40, $l35);
__storeF64($l8 + 32, $l36);
__storeF64($l8 + 24, $l37);
__copy($__bloodpdfEngineM, $l26, $l28, 52);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25, $t84);
if (($addr = $l27 + 7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l25 + 7, $t85);
__storeI32($l8 + 112, $l33);
__storeI32($l8 + 108, $l11);
__storeI328($l8 + 127, $l1);
if (($addr = $l0 + 4344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t87;
F407::run($l0, ($l8 + 24) & 0xFFFFFFFF, ($l1 & 16) ? (0.0) : $l2, (($l40 === 0)) ? 1298688 : $t86, $l40, $l5, $l6, $l7);
if (($addr = $l0 + 4344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t89;
$t90 = __loadI6432U($l0 + 3208);
F420::run($l0, (($l40 === 0)) ? 1298688 : $t88, $l40, $l5, $l6, $l7, $t90);
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1976260198, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976260198, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976260198, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976260198, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
