<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2115 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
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
$l12 = ($__bloodpdfEngineG0 - 14272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = ($l13 + $l15) & 0xFFFFFFFF;
$t2 = ($l16 < $l13);
if ($t2) { break 1; }
do {
$t3 = ($l16 < 256);
if ($t3) { break 1; }
do {
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l10);
F85::run($t6);
} while (false);
do {
$t7 = ($l14 === 0);
if ($t7) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1222::run(((($t8 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
break 10;
} while (false);
F1222::run($l11);
break 9;
} while (false);
$l13 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $l3;
$t10 = !(($l17 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI32((($t11 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t12;
} while (false);
do {
$t13 = F1230::run($l0, $l13, $l4, $l5);
$l16 = $t13;
$t14 = ($l16 === $l13);
if ($t14) { break 1; }
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t15;
$t16 = !(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t16) { break 3; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l12 + 11160, 0);
__storeI64($l12 + 11152, $l18);
__storeI32($l12 + 11148, 0);
__storeI32($l12 + 11144, $l13);
F527::run(($l12 + 11144) & 0xFFFFFFFF, $l18, $l18, 225951231);
if (($addr = $l12 + 11144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t20;
if (($addr = $l12 + 11152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t21;
if (($addr = $l12 + 11160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t22);
__storeI64($l0 + 1424, $l18);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l13);
} while (false);
__storeI32((($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
} while (false);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t23;
$l16 = ($l0 + 1472) & 0xFFFFFFFF;
F873::run(($l12 + 392) & 0xFFFFFFFF, $l16, $l3);
if (($addr = $l12 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t24;
__storeI64($l12 + 4408, $l18);
if (($addr = $l12 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t25;
__storeI64($l12 + 4400, $l20);
if (($addr = $l12 + 396) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 4396, $t26);
if (($addr = $l12 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t27;
__storeI32($l12 + 4392, $l21);
$l13 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = !(($l17 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t31 = __loadI32((($t30 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t31;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = !(($l13 ^ \PHP_INT_MIN) < ($t32 ^ \PHP_INT_MIN));
if ($t33) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t34 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l12 + 11144) & 0xFFFFFFFF, $l13, $l4);
F143::run(($l12 + 8016) & 0xFFFFFFFF, $l13);
F507::run(($l12 + 4808) & 0xFFFFFFFF, $l13, $l4);
if (($addr = $l12 + 8032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t35;
if (($addr = $l12 + 8016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t36;
if (($addr = $l12 + 11160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t37;
if (($addr = $l12 + 11144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t38;
F1480::run(($l12 + 376) & 0xFFFFFFFF, $l0, $l1, $l3, $l13, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l12 + 4808) & 0xFFFFFFFF);
$l26 = $l22 + ($l23 + ($l25 + $l24));
$t39 = __loadI328U((($l13 + 3035) & 0xFFFFFFFF));
$l27 = $t39;
if (($addr = $l12 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t40;
if (($addr = $l12 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t41;
do {
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t42;
$t43 = ($l29 !== 1);
if ($t43) { break 1; }
$l30 = 0.0;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t44 - $l26;
$t45 = (((int)(($l31 >= (0.0)))) === 0);
if ($t45) { break 2; }
$l30 = $l31;
$t46 = ($l31 != (0.0));
if ($t46) { break 2; }
$l30 = 0.0;
break 2;
} while (false);
$l30 = -1.0;
$t47 = (($l27 & 255) === 14);
if ($t47) { break 1; }
F508::run(($l12 + 360) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l5);
do {
if (($addr = $l12 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 !== 1);
if ($t49) { break 1; }
$t50 = __loadI328U((($l13 + 3037) & 0xFFFFFFFF));
if (($addr = $l12 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = F1188::run($t50, \unpack('e', \pack('q', $t51))[1], $l25, $l24, $l23, $l22);
$t53 = F1113::run($l13, $t52, $l5, $l25, $l24, $l23, $l22);
$l30 = $t53;
break 2;
} while (false);
if (($addr = $l12 + 11152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 8024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 8040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1481::run(($l12 + 344) & 0xFFFFFFFF, $l13, $l8, $t54, $t55, $t56, $t57);
if (($addr = $l12 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 === 0);
if ($t59) { break 1; }
$t60 = F1542::run($l13, $l8, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF);
$t61 = F1113::run($l13, $t60, $l5, $l25, $l24, $l23, $l22);
$l30 = $t61;
} while (false);
do {
do {
if (($addr = $l13 + 3076) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$t63 = ($t62 !== 1);
if ($t63) { break 1; }
if (($addr = $l13 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t64 + ($l8 * (__fdiv($t65, (100.0))));
break 2;
} while (false);
if (($addr = $l13 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t66;
} while (false);
do {
if (($addr = $l13 + 3004) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t67;
$t68 = ($l33 > 1);
if ($t68) { break 1; }
F508::run(($l12 + 328) & 0xFFFFFFFF, ($l13 + 2264) & 0xFFFFFFFF, $l8);
if (($addr = $l12 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 === 0);
if ($t70) { break 7; }
} while (false);
F508::run(($l12 + 312) & 0xFFFFFFFF, ($l13 + 2264) & 0xFFFFFFFF, $l8);
$l34 = 1;
do {
do {
do {
if (($addr = $l12 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
$l35 = 1;
do {
if (($addr = $l12 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t73;
$t74 = (((int)(($l31 > (1.0)))) === 0);
if ($t74) { break 1; }
$l34 = __sat_u64((__fdiv(($l8 + $l32), ($l32 + $l31))));
$l35 = (((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN))) ? $l34 : 1;
} while (false);
do {
$t75 = ($l35 === 0);
if ($t75) { break 1; }
$t76 = ($l33 > 1);
if ($t76) { break 4; }
} while (false);
$t77 = ($l33 > 1);
if ($t77) { break 2; }
$l34 = 1;
$l36 = $l35;
$l31 = $l8;
$t78 = ((1 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t78) { break 8; }
break 10;
} while (false);
$l31 = $l8;
$t79 = ($l33 <= 1);
if ($t79) { break 9; }
} while (false);
$l36 = $l33;
break 6;
} while (false);
$l36 = $l33;
$t80 = (($l35 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t80) { break 4; }
break 5;
} while (false);
F45::run(112975615, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1231175189, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = $l35;
$t81 = (($l35 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t81) { break 2; }
} while (false);
$l31 = 20.0;
do {
$l37 = __fdiv(($l8 - ($l32 * (__u64tof(((\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1))))))), (__u64tof($l36)));
$t82 = ($l37 < (20.0));
if ($t82) { break 1; }
$t83 = ($l37 != $l37);
if ($t83) { break 1; }
$l31 = 20.0;
$t84 = ($l37 == (20.0));
if ($t84) { break 1; }
$l31 = $l37;
} while (false);
$l34 = $l36;
break 2;
} while (false);
$l34 = 1;
$l31 = $l8;
} while (false);
F880::run(($l12 + 296) & 0xFFFFFFFF, $l0, $l3);
$l33 = 1;
do {
$t85 = __loadI648U($l12 + 296);
$t86 = ($t85 !== 0);
if ($t86) { break 1; }
if (($addr = $l0 + 3632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = (int)(($t87 === $l3));
} while (false);
F881::run(($l12 + 280) & 0xFFFFFFFF, $l0, $l3);
$t88 = __loadI648U($l12 + 280);
$l35 = $t88;
do {
do {
do {
do {
do {
$l38 = (int)(($l18 < -6917529027641081856));
$l36 = ($l38) ? (((($l18 >> 56) & 255)) & 31) : $l20;
$t89 = ($l36 !== 4);
if ($t89) { break 1; }
$l39 = 1;
$t90 = (($l27 & 255) === 14);
if ($t90) { break 3; }
$t91 = __loadI32((($l38) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$t92 = ($t91 !== 2036625250);
if ($t92) { break 2; }
break 3;
} while (false);
$l39 = 1;
$t93 = (($l27 & 255) === 14);
if ($t93) { break 3; }
} while (false);
$l39 = 0;
} while (false);
$l40 = 1;
$t94 = (($l27 & 255) === 1);
if ($t94) { break 2; }
} while (false);
$l40 = 1;
$t95 = F923::run($l13);
$t96 = $t95 & 1;
if ($t96) { break 1; }
if (($addr = $l13 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = $t97;
if ($t98) { break 1; }
if (($addr = $l13 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = $t99;
if ($t100) { break 1; }
$t101 = (($l27 & 255) === 17);
if ($t101) { break 1; }
if (($addr = $l13 + 3095) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = $t102 & 1;
if ($t103) { break 1; }
do {
$t104 = ($l36 !== 8);
if ($t104) { break 1; }
$t105 = __loadI64(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$t106 = ($t105 !== 8387236756199926118);
if ($t106) { break 1; }
$l40 = 1;
break 2;
} while (false);
$l40 = 1;
if (($addr = $l13 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = $t107;
if ($t108) { break 1; }
if (($addr = $l13 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$t110 = (($t109 & 6) === 2);
if ($t110) { break 1; }
$t111 = $l7 & 255;
if ($t111) { break 1; }
if (($addr = $l0 + 3636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ((int)(((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) | (((int)((($l27 & 255) === 14))) | ((int)(($t112 === $l3))));
} while (false);
$l7 = 0;
$l41 = 1;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t113;
$t114 = !(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t114) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t115;
$t116 = __loadI32((((($l42 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l38 = $t116;
$t117 = ($l38 === 4294967295);
if ($t117) { break 1; }
do {
do {
$t118 = !(($l38 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t118) { break 1; }
$l41 = 0;
$l7 = ($l42 + ((($l38 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t119 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$t120 = ($t119 === 4294967295);
if ($t120) { break 2; }
$l7 = 0;
break 3;
} while (false);
F48::run(1231175189, 322);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t121 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$l7 = (int)(($t121 === 2));
} while (false);
do {
do {
do {
$t122 = ($l19 !== 0);
if ($t122) { break 1; }
$t123 = ($l34 !== 1);
if ($t123) { break 1; }
$t124 = (($l7 & ((int)(($l29 === 0)))) === 0);
if ($t124) { break 1; }
$t125 = $l33 | ((int)(($l35 !== 0)));
if ($t125) { break 1; }
$l42 = 0;
if (($addr = $l13 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$t127 = ($t126 > 1);
if ($t127) { break 2; }
if (($addr = $l13 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 != (0.0));
if ($t129) { break 2; }
if (($addr = $l13 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t131 = ($t130 != (0.0));
if ($t131) { break 2; }
if (($addr = $l13 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 != (0.0));
if ($t133) { break 2; }
if (($addr = $l13 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$t135 = $t134;
if ($t135) { break 2; }
$t136 = __loadI64((($l13 + 2680) & 0xFFFFFFFF));
$t137 = ($t136 !== 0);
if ($t137) { break 2; }
if (($addr = $l13 + 3097) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$t139 = $t138;
if ($t139) { break 2; }
if (($addr = $l13 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t140 = \ord($__bloodpdfEngineM[$addr]);
$t141 = $t140;
if ($t141) { break 2; }
if (($addr = $l13 + 3105) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = $t142;
if ($t143) { break 2; }
if (($addr = $l13 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t144 = \ord($__bloodpdfEngineM[$addr]);
$t145 = $t144;
if ($t145) { break 2; }
if (($addr = $l13 + 3098) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$t147 = ($t146 === 6);
if ($t147) { break 2; }
do {
$t148 = (($l27 & 255) !== 18);
if ($t148) { break 1; }
if (($addr = $l13 + 3069) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
$t150 = $t149;
if ($t150) { break 3; }
} while (false);
if (($addr = $l13 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = $t151;
if ($t152) { break 2; }
if (($addr = $l13 + 3065) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$t154 = $t153;
if ($t154) { break 2; }
if (($addr = $l13 + 3008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t156 = $t155;
if ($t156) { break 2; }
if (($addr = $l0 + 3604) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t158 = (($t157 >= 0x80000000 ? $t157 - 0x100000000 : $t157) > __s32(4294967295));
if ($t158) { break 2; }
F545::run(($l12 + 264) & 0xFFFFFFFF, ($l0 + 872) & 0xFFFFFFFF, $l3);
$t159 = __loadI648U($l12 + 264);
$t160 = ($t159 !== 0);
if ($t160) { break 2; }
F545::run(($l12 + 248) & 0xFFFFFFFF, ($l0 + 1000) & 0xFFFFFFFF, $l3);
$t161 = __loadI648U($l12 + 248);
$t162 = ($t161 !== 0);
if ($t162) { break 2; }
F545::run(($l12 + 232) & 0xFFFFFFFF, ($l0 + 744) & 0xFFFFFFFF, $l3);
$t163 = __loadI648U($l12 + 232);
$t164 = ($t163 !== 0);
if ($t164) { break 2; }
do {
$l20 = (\is_int($v64 = $l36 + -6) ? $v64 : __add64($l36, -6));
$t165 = ((2 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t165) { break 1; }
$l27 = (($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21;
do {
do {
do {
$t166 = ($l20 & 0xFFFFFFFF);
if ($t166 === 0) { break 3; } elseif ($t166 === 1) { break 1; } elseif ($t166 === 2) { break 2; } else { break 3; }
} while (false);
$t167 = __loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21) + 3) & 0xFFFFFFFF));
$t168 = __loadI6432U($l27);
$l20 = ($t167 << (32 & 63)) | $t168;
$l42 = ((int)(($l20 !== 8317138478814225764))) & ((int)(($l20 !== 8751164148549514611)));
break 5;
} while (false);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t170 = ($t169 !== 8387236756199926118);
if ($t170) { break 2; }
break 4;
} while (false);
$t171 = __loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21) + 2) & 0xFFFFFFFF));
$t172 = __loadI6432U($l27);
$t173 = ((($t171 << (32 & 63)) | $t172) === 7957707110105773410);
if ($t173) { break 3; }
} while (false);
$l42 = 1;
break 2;
} while (false);
$l38 = 1;
$l42 = 0;
$t174 = $l29;
if ($t174) { break 2; }
} while (false);
F508::run(($l12 + 216) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l5);
if (($addr = $l12 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = (int)(($t175 !== 0));
} while (false);
$l27 = 1;
do {
$t176 = $l40;
if ($t176) { break 1; }
do {
$t177 = ($l36 !== 4);
if ($t177) { break 1; }
$t178 = __loadI32(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$t179 = ($t178 === 1819112552);
if ($t179) { break 2; }
} while (false);
$l27 = 0;
} while (false);
$l40 = (int)(($l24 > (0.0)));
$l29 = $l27 | ((int)(($l22 > (0.0))));
$l43 = (int)(($l25 > (0.0)));
$l44 = $l27 | ((int)(($l23 > (0.0))));
if (($addr = $l12 + 11168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t180;
if (($addr = $l12 + 8040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t181;
$t182 = F154::run($l13);
$l45 = $t182;
$l7 = 0;
do {
$t183 = ($l36 !== 2);
if ($t183) { break 1; }
$t184 = __loadI3216U(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$l7 = $l41 & ((int)(($t184 === 29288)));
} while (false);
$l21 = $l40 | $l29;
$l40 = $l43 | $l44;
if (($addr = $l13 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t185 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t185;
do {
$t186 = ($l18 < 1);
if ($t186) { break 1; }
F64::run(($l12 + 4392) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 11168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 3984, $t187);
if (($addr = $l12 + 11160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 3976, $t188);
if (($addr = $l12 + 11152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 3968, $t189);
if (($addr = $l12 + 11144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 3960, $t190);
if (($addr = $l12 + 8016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 3992, $t191);
if (($addr = $l12 + 8024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4000, $t192);
if (($addr = $l12 + 8032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4008, $t193);
if (($addr = $l12 + 8040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4016, $t194);
if (($addr = $l12 + 4808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4024, $t195);
if (($addr = $l12 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4032, $t196);
if (($addr = $l12 + 4824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4040, $t197);
if (($addr = $l12 + 4832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4048, $t198);
__storeF64($l12 + 4112, $l30);
__storeF64($l12 + 4104, $l26);
$l23 = $l23 + $l25;
__storeF64($l12 + 4096, $l23);
$l25 = $l24 + $l22;
__storeF64($l12 + 4088, $l25);
__storeF64($l12 + 4080, $l28);
__storeI328($l12 + 4152, $l38);
__storeI328($l12 + 4162, (int)(($l35 !== 0)));
__storeI328($l12 + 4160, $l42);
__storeI328($l12 + 4159, $l7);
__storeI328($l12 + 4158, $l39);
__storeI328($l12 + 4156, $l21 & 1);
__storeI328($l12 + 4155, $l40 & 1);
__storeI328($l12 + 4154, $l27);
__storeI328($l12 + 4153, $l45 & 1);
__storeF64($l12 + 4144, $l32);
__storeI328($l12 + 4161, $l33);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4064, $t199);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4056, $t200);
__storeI328($l12 + 4157, (int)((($l13 & 255) === 0)));
__storeI64($l12 + 4128, $l34);
__storeF64($l12 + 4136, $l31);
__storeF64($l12 + 4072, $l8);
$l31 = (((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN))) ? $l31 : $l8;
__storeF64($l12 + 4120, $l31);
F937::run(($l12 + 192) & 0xFFFFFFFF, $l16, $l3, $l6);
if (($addr = $l12 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t201;
__storeI64($l12 + 3952, $l18);
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 3944, $t202);
if (($addr = $l12 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 3936, $t203);
do {
$t204 = ($l7 === 0);
if ($t204) { break 1; }
do {
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadI6432U($l10);
F85::run($t207);
} while (false);
do {
$t208 = ($l14 === 0);
if ($t208) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2126::run($l0, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, ((($t209 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
$t210 = ($l18 < 1);
if ($t210) { break 3; }
F64::run(($l12 + 3936) & 0xFFFFFFFF);
break 3;
} while (false);
F2126::run($l0, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, $l11);
$t211 = ($l18 < 1);
if ($t211) { break 2; }
F64::run(($l12 + 3936) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t213 = !(($l17 ^ \PHP_INT_MIN) < ($t212 ^ \PHP_INT_MIN));
if ($t213) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t215 = __loadI32((($t214 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t215;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t216;
$l36 = $l7;
$l39 = 4294967295;
do {
do {
do {
do {
do {
do {
do {
$l21 = (int)(($l14 === 0));
$t217 = ($l21 === 0);
if ($t217) { break 1; }
$l29 = 4294967295;
break 2;
} while (false);
$t218 = !(($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t218) { break 2; }
$l29 = 4294967295;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t219 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t220 = __loadI328U((($l13 + 3087) & 0xFFFFFFFF));
$t221 = $t220;
if ($t221) { break 1; }
$l29 = 4294967295;
$l39 = 4294967295;
do {
$l13 = ($l13 + 3036) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t222 = \ord($__bloodpdfEngineM[$addr]);
$t223 = (($t222 & 6) === 2);
if ($t223) { break 1; }
$l39 = 4294967295;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t224 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t225 = __loadI328U((($l9 + 4294967291) & 0xFFFFFFFF));
$t226 = $t225;
if ($t226) { break 1; }
$t227 = __loadI32((($l9 + 4294967232) & 0xFFFFFFFF));
F545::run(($l12 + 176) & 0xFFFFFFFF, ($l0 + 872) & 0xFFFFFFFF, $t227);
do {
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t228;
$t229 = (($l14 & 255) !== 1);
if ($t229) { break 1; }
$l39 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
$t230 = __loadI32((($l9 + 4294967260) & 0xFFFFFFFF));
$l39 = $t230;
} while (false);
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t231 = \ord($__bloodpdfEngineM[$addr]);
$t232 = (($t231 & 6) === 2);
if ($t232) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t233 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t234 = __loadI328U((($l13 + 4294967290) & 0xFFFFFFFF));
$t235 = $t234;
if ($t235) { break 1; }
$t236 = __loadI32((($l13 + 4294967232) & 0xFFFFFFFF));
F545::run(($l12 + 160) & 0xFFFFFFFF, ($l0 + 1000) & 0xFFFFFFFF, $t236);
do {
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t237;
$t238 = (($l14 & 255) !== 1);
if ($t238) { break 1; }
$l29 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
$t239 = __loadI32((($l13 + 4294967264) & 0xFFFFFFFF));
$l29 = $t239;
} while (false);
$t240 = !(($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t240) { break 2; }
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = (($l7 * 3128) & 0xFFFFFFFF);
$l9 = ($t241 + $l13) & 0xFFFFFFFF;
$t242 = __loadI328U((($l9 + 3108) & 0xFFFFFFFF));
$t243 = $t242;
if ($t243) { break 1; }
$l38 = 0;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 808) & 0xFFFFFFFF, $l9, 3128);
F135::run(($l12 + 808) & 0xFFFFFFFF);
$t244 = F1487::run($l0, $l3, ($l12 + 808) & 0xFFFFFFFF, $l8, $l38, ($l38) ? $l30 : (0.0));
$l38 = $t244;
F865::run(($l12 + 808) & 0xFFFFFFFF);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t246 = !(($l36 ^ \PHP_INT_MIN) < ($t245 ^ \PHP_INT_MIN));
if ($t246) { break 4; }
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t248 = F1354::run($l0, ($t247 + $l13) & 0xFFFFFFFF, $l3);
$l44 = $t248;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t250 = !(($l36 ^ \PHP_INT_MIN) < ($t249 ^ \PHP_INT_MIN));
if ($t250) { break 4; }
if (($addr = $l0 + 3604) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t251;
$l43 = 0;
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t252 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 3008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t253;
$t254 = ($l9 === 0);
if ($t254) { break 1; }
do {
if (($addr = $l13 + 3112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t255 = \ord($__bloodpdfEngineM[$addr]);
$t256 = $t255;
if ($t256) { break 1; }
if (($addr = $l13 + 3113) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t257 = \ord($__bloodpdfEngineM[$addr]);
$t258 = ($t257 !== 1);
if ($t258) { break 2; }
if (($addr = $l13 + 3114) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t259 = \ord($__bloodpdfEngineM[$addr]);
$t260 = ($t259 !== 1);
if ($t260) { break 2; }
} while (false);
__storeI32($l0 + 3604, $l9);
$l43 = 1;
} while (false);
$l6 = 1;
$t261 = (($l42 & ($l38 ^ 1)) !== 1);
if ($t261) { break 5; }
$t262 = ($l39 !== 4294967295);
if ($t262) { break 5; }
$t263 = ($l29 !== 4294967295);
if ($t263) { break 5; }
do {
do {
$t264 = $l21;
if ($t264) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t266 = F2127::run($l0, $l1, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, ((($t265 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
$t267 = $t266 & 1;
if ($t267) { break 2; }
break 7;
} while (false);
$t268 = F2127::run($l0, $l1, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, $l11);
$t269 = (($t268 & 1) === 0);
if ($t269) { break 6; }
} while (false);
do {
$t270 = ($l18 < 1);
if ($t270) { break 1; }
F64::run(($l12 + 3936) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 === 0);
if ($t272) { break 1; }
$t273 = __loadI6432U($l10);
F85::run($t273);
} while (false);
F1356::run($l0, $l44);
F1525::run($l0, 0);
break 6;
} while (false);
F48::run(112975615, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12 + 800, 0);
__storeI64($l12 + 792, 0);
__storeI64($l12 + 784, 0);
__storeI64($l12 + 760, 0);
__storeI64($l12 + 768, 0);
__storeI64($l12 + 776, 0);
__storeF64($l12 + 728, $l23);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 736, $t274);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 744, $t275);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 752, $t276);
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t277;
if (($addr = $l0 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t278;
$l42 = 21;
do {
do {
$t279 = F483::run($l16, $l3, 1229360);
$t280 = $t279 & 1;
if ($t280) { break 1; }
$l41 = 1;
break 2;
} while (false);
$t281 = F672::run($l16, $l3, 1229240);
$l9 = $t281 & 1;
do {
do {
$t282 = F2021::run($l16, $l3, 1229312);
$l18 = $t282;
$t283 = (($l18 & 255) !== 1);
if ($t283) { break 1; }
$l6 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
$l6 = 1;
$t284 = ($l9 === 0);
if ($t284) { break 1; }
$l13 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t285;
$t286 = !(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t286) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t288 = __loadI32((((($t287 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l13 = $t288;
} while (false);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t289 = ($l13 === 4294967295);
if ($t289) { break 3; }
do {
$t290 = !(($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t290) { break 1; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t291 + ((($l13 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t292 = __loadI328U((($l10 + 26) & 0xFFFFFFFF));
$t293 = ($t292 !== 1);
if ($t293) { break 1; }
$t294 = F483::run($l16, $l13, 1247784);
$t295 = (($t294 & 1) === 0);
if ($t295) { break 1; }
$l13 = ($l6 + 1) & 0xFFFFFFFF;
$t296 = (($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6));
if ($t296) { break 4; }
$l6 = $l13;
} while (false);
$t297 = __loadI32((($l10 + 8) & 0xFFFFFFFF));
$l13 = $t297;
continue 2;
} while (false);
break;
}
F48::run(112975615, 463);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(112975615, 477);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l41 = ($l9) ? 4294967295 : 1;
F666::run(($l12 + 672) & 0xFFFFFFFF, $l16, $l3, 1246128);
if (($addr = $l12 + 672) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t298 = \ord($__bloodpdfEngineM[$addr]);
$t299 = ($t298 === 0);
if ($t299) { break 1; }
if (($addr = $l12 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 720, $t300);
if (($addr = $l12 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 712, $t301);
if (($addr = $l12 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 704, $t302);
F65::run(($l12 + 136) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
if (($addr = $l12 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t303;
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t304;
if (($addr = $l12 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t305;
if (($addr = $l12 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t306;
do {
if (($addr = $l12 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t308 = ($t307 < 1);
if ($t308) { break 1; }
F64::run(($l12 + 704) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 652, $l10);
__storeI32($l12 + 648, $l13);
__storeI64($l12 + 664, $l18);
__storeI64($l12 + 656, $l20);
do {
do {
do {
do {
do {
do {
$l10 = (int)(($l18 < -6917529027641081856));
$t309 = ((($l10) ? (((($l18 >> 56) & 255)) & 31) : $l20) !== 1);
if ($t309) { break 1; }
$t310 = __loadI328U((($l10) ? (($l12 + 648) & 0xFFFFFFFF) : $l13));
$l13 = $t310;
do {
$t311 = ($l18 < 1);
if ($t311) { break 1; }
F64::run(($l12 + 648) & 0xFFFFFFFF);
} while (false);
$l42 = 6;
$l13 = ($l13 + 4294967247) & 0xFFFFFFFF;
$t312 = ((($l13 << (5 & 31)) & 0xFFFFFFFF) | (($l13 & 248) >> (3 & 31))) & 255;
if ($t312 === 0) { break 6; } elseif ($t312 === 1) { break 2; } elseif ($t312 === 2) { break 3; } elseif ($t312 === 3) { break 5; } elseif ($t312 === 4) { break 2; } elseif ($t312 === 5) { break 2; } elseif ($t312 === 6) { break 7; } elseif ($t312 === 7) { break 4; } else { break 2; }
} while (false);
$t313 = ($l18 < 1);
if ($t313) { break 6; }
F64::run(($l12 + 648) & 0xFFFFFFFF);
} while (false);
$l42 = 21;
break 5;
} while (false);
$l42 = 7;
break 4;
} while (false);
$l42 = 8;
break 3;
} while (false);
$l42 = 9;
break 2;
} while (false);
$l42 = 4;
} while (false);
$l11 = 0;
do {
$t314 = F483::run($l16, $l3, 1229192);
$l13 = $t314 & 1;
$t315 = ($l13 === 0);
if ($t315) { break 1; }
$t316 = F672::run($l16, $l3, 1229336);
$l11 = $t316 ^ 1;
} while (false);
$t317 = F483::run($l16, $l3, 1238616);
$l46 = $t317;
do {
do {
$t318 = ($l13 === 0);
if ($t318) { break 1; }
$l13 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t319;
$t320 = !(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t320) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t322 = __loadI32((((($t321 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l13 = $t322;
} while (false);
$l9 = 4294967295;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t323 = ($l13 === 4294967295);
if ($t323) { break 2; }
$t324 = !(($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t324) { break 4; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t325 + ((($l13 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t326 = __loadI328U((($l10 + 26) & 0xFFFFFFFF));
$t327 = ($t326 !== 1);
if ($t327) { break 1; }
$l9 = (($l9 === 4294967295)) ? $l13 : $l9;
$t328 = F483::run($l16, $l13, 1229216);
$t329 = $t328 & 1;
if ($t329) { break 4; }
} while (false);
$t330 = __loadI32((($l10 + 8) & 0xFFFFFFFF));
$l13 = $t330;
continue 1;
}
} while (false);
F2128::run($l0, ($l12 + 760) & 0xFFFFFFFF, $l1, $l7, $l11 ^ 1, ($l12 + 3936) & 0xFFFFFFFF);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t332 = !(($l36 ^ \PHP_INT_MIN) < ($t331 ^ \PHP_INT_MIN));
if ($t332) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t333 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1185::run(($l12 + 616) & 0xFFFFFFFF, $l1, $l13);
__storeI328($l12 + 615, 0);
F1186::run(($l12 + 760) & 0xFFFFFFFF, $l1, 1229264, $l13, $l7, 0, ($l12 + 3936) & 0xFFFFFFFF, 0, 1, ($l12 + 616) & 0xFFFFFFFF, ($l12 + 615) & 0xFFFFFFFF);
break 4;
} while (false);
$t334 = ($l11 | ((int)(($l13 === $l9)))) & 1;
if ($t334) { break 3; }
__storeI64($l12 + 600, 0);
__storeI64($l12 + 592, 0);
__storeI64($l12 + 584, 0);
F753::run($l0, $l1, $l13, $l31, $l30, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, ($l12 + 584) & 0xFFFFFFFF);
if (($addr = $l12 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t335;
if (($addr = $l12 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t336;
$l18 = $l47;
if (($addr = $l12 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t337;
$l10 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t338 = ($l18 === 0);
if ($t338) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 480) & 0xFFFFFFFF, $l10, 104);
if (($addr = $l12 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l12 + 480) & 0xFFFFFFFF, $l25 - $t339, $l23 - $t340);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
if (($addr = $l12 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $l23 + $t341;
F113::run(($l12 + 784) & 0xFFFFFFFF, ($l12 + 480) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t342 = __loadI64(0 + 1298456);
$l18 = $t342;
$l48 = $l18 & 4294967295;
__storeI64(0 + 1298456, ((($l48 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1)))) | ($l18 & -4294967296));
__storeF64($l12 + 728, $l23);
F153::run($l9, ($l9) ? ((($l20 === 0)) ? $l47 : 0) : $l47, $l20);
__storeI6432(0 + 1298456, $l18);
break 4;
} while (false);
F48::run(112975615, 574);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 627);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = 4294967295;
} while (false);
do {
$t343 = F483::run($l16, $l3, 1229216);
$t344 = (($t343 & 1) === 0);
if ($t344) { break 1; }
F482::run(($l12 + 120) & 0xFFFFFFFF, $l16, $l3);
if (($addr = $l12 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t345;
$t346 = (($l18 & 255) !== 1);
if ($t346) { break 1; }
$l9 = 0;
do {
$l10 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t347 = F483::run($l16, $l10, 1229192);
$t348 = (($t347 & 1) === 0);
if ($t348) { break 1; }
$t349 = F672::run($l16, $l10, 1229336);
$l9 = $t349;
} while (false);
$t350 = F483::run($l16, $l10, 1229192);
$t351 = (($t350 & 1) === 0);
if ($t351) { break 1; }
F2128::run($l0, ($l12 + 760) & 0xFFFFFFFF, $l1, $l7, $l9, ($l12 + 3936) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t353 = !(($l36 ^ \PHP_INT_MIN) < ($t352 ^ \PHP_INT_MIN));
if ($t353) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t354 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t355 = __loadI328U((($l10 + 3035) & 0xFFFFFFFF));
$t356 = ($t355 !== 18);
if ($t356) { break 4; }
$t357 = __loadI328U((($l10 + 3069) & 0xFFFFFFFF));
$t358 = ($t357 !== 1);
if ($t358) { break 4; }
$t359 = $l21;
if ($t359) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t360 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
$t361 = F2021::run($l16, $l3, 1238928);
$l18 = $t361;
$t362 = (($l18 & 255) !== 1);
if ($t362) { break 1; }
$l49 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
$t363 = __loadI32((($l10 + 4294967244) & 0xFFFFFFFF));
$l49 = $t363;
} while (false);
$t364 = __loadI328U((($l10 + 4294967279) & 0xFFFFFFFF));
$l9 = $t364;
break 3;
} while (false);
F48::run(112975615, 759);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t365 = F2021::run($l16, $l3, 1238928);
$l18 = $t365;
$l49 = ((($l18 & 255) === 0)) ? 1 : ((((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l9 = 21;
} while (false);
$l10 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t367 = !(($l17 ^ \PHP_INT_MIN) < ($t366 ^ \PHP_INT_MIN));
if ($t367) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t369 = __loadI32((($t368 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t369;
} while (false);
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
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t370;
$t371 = !(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t371) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t372;
__copy($__bloodpdfEngineM, ($l12 + 8016) & 0xFFFFFFFF, ($l7 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l12 + 8016) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF, 3128);
if (($addr = $l12 + 14212) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t373 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t373;
F545::run(($l12 + 104) & 0xFFFFFFFF, ($l0 + 744) & 0xFFFFFFFF, $l3);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t374;
$l10 = ((($l36 & 255) === 0)) ? $l10 : ((((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF));
$t375 = !(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t375) { break 2; }
$l16 = ((($l9 & 255) !== 21)) ? ((($l16 === 4)) ? $l9 : $l16) : $l16;
__copy($__bloodpdfEngineM, ($l12 + 8016) & 0xFFFFFFFF, ($l7 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l12 + 8016) & 0xFFFFFFFF);
do {
if (($addr = $l12 + 11102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t376 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t376;
$t377 = $l9;
if ($t377) { break 1; }
$t378 = $l16 & 255;
if ($t378) { break 1; }
F865::run(($l12 + 8016) & 0xFFFFFFFF);
F865::run(($l12 + 11144) & 0xFFFFFFFF);
break 11;
} while (false);
if (($addr = $l12 + 14248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t379 = \ord($__bloodpdfEngineM[$addr]);
$l50 = $t379;
if (($addr = $l12 + 9968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 9976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11028) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11065) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t383 = \ord($__bloodpdfEngineM[$addr]);
$t384 = F1173::run($l1, $t380, $t381, $t382, $t383, 100.0);
$l10 = $t384;
if (($addr = $l12 + 11044) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t385;
if (($addr = $l12 + 10824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t386;
$t387 = F116::run($l1, $l10, $l23);
$l24 = $t387;
$t388 = F117::run($l1, $l10, $l23);
$l32 = $t388;
$t389 = F1174::run($l1, $l10, ($l12 + 8016) & 0xFFFFFFFF);
$l22 = $t389;
F1185::run(($l12 + 7984) & 0xFFFFFFFF, $l1, ($l12 + 11144) & 0xFFFFFFFF);
do {
do {
do {
$t390 = $l9;
if ($t390) { break 1; }
do {
if (($addr = $l12 + 13160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t391;
if (($addr = $l12 + 13152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t393 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t392) === 0);
if ($t393) { break 1; }
$l9 = $l50 & 255;
F1380::run(($l12 + 7936) & 0xFFFFFFFF, $l0, $l1, ((($l12 + 11144) & 0xFFFFFFFF) + 2000) & 0xFFFFFFFF, $l23, $l7, (int)(($l9 !== 0)), 0.0, 0.0, 1);
if (($addr = $l12 + 7936) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t394 = \ord($__bloodpdfEngineM[$addr]);
$t395 = ($t394 === 0);
if ($t395) { break 1; }
if (($addr = $l12 + 7976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t396;
if (($addr = $l12 + 7968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t397;
F865::run(($l12 + 11144) & 0xFFFFFFFF);
F842::run(($l12 + 4808) & 0xFFFFFFFF);
__storeI328($l12 + 7843, 3);
$t398 = F139::run($l0, ($l12 + 4808) & 0xFFFFFFFF);
$l16 = $t398;
__storeF64($l12 + 4416, ($l9) ? (5.25) : (0.0));
__storeI64($l12 + 4408, 0);
__storeF64($l12 + 4400, ($l9) ? (0.0) : (5.25));
__storeI64($l12 + 4392, 0);
__fill($__bloodpdfEngineM, ((($l12 + 4392) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF, 0, 64);
$t399 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l12 + 4392) & 0xFFFFFFFF);
$l9 = $t399;
__storeI64($l12 + 4368, 0);
__storeI64($l12 + 4360, 0);
__storeF64($l12 + 4384, $l23);
__storeF64($l12 + 4376, $l24);
__storeI64($l12 + 4576, 0);
__storeI64($l12 + 4584, 0);
__storeI64($l12 + 4592, 0);
F145::run(($l12 + 4704) & 0xFFFFFFFF, 13, ($l12 + 4360) & 0xFFFFFFFF, $l16, $l9, 0, 0, ($l12 + 4576) & 0xFFFFFFFF);
$t400 = F147::run(($l12 + 4704) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l18 = $t400;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t401;
$t402 = !(($l18 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t402) { break 7; }
$l16 = ($l12 + 7944) & 0xFFFFFFFF;
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t403;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t405 = ($t404 !== 0);
if ($t405) { break 1; }
__storeI64($l12 + 4304, 0);
__storeI64($l12 + 4296, $l36);
__storeI32($l12 + 4292, 0);
__storeI32($l12 + 4288, $l9);
F148::run(($l12 + 4288) & 0xFFFFFFFF, $l36, $l36, 2988330775);
if (($addr = $l12 + 4288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t406;
if (($addr = $l12 + 4296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t407;
if (($addr = $l12 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t408);
__storeI64($l0 + 3088, $l36);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l18 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l7 = ($l9 + 240) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($l9 + 248) & 0xFFFFFFFF;
if (($addr = $l49) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l9 + 256) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t409, $t410, $t411);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t412);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t413);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t414);
if (($addr = $l12 + 11044) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 4340, $t415);
if (($addr = $l12 + 10568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4288, $t416);
if (($addr = $l12 + 10576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4296, $t417);
if (($addr = $l12 + 10584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4304, $t418);
if (($addr = $l12 + 11078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t419 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t419;
if (($addr = $l12 + 11082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t420 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t420;
if (($addr = $l12 + 10824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t421;
if (($addr = $l12 + 10840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t422;
if (($addr = $l12 + 10848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t423;
if (($addr = $l12 + 11118) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l7 = $t424;
if (($addr = $l12 + 11057) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t425 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t425;
if (($addr = $l12 + 11071) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t426 = \ord($__bloodpdfEngineM[$addr]);
$l50 = $t426;
if (($addr = $l12 + 11074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t427 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l12 + 4348, $t427);
__storeI328($l12 + 4347, $l50);
__storeI328($l12 + 4344, $l49);
__storeI32($l12 + 4336, 0);
__storeI3216($l12 + 4345, $l7);
__storeF64($l12 + 4328, $l28);
__storeF64($l12 + 4320, $l26);
__storeF64($l12 + 4312, $l32);
__storeI328($l12 + 4350, 0);
__storeI328($l12 + 4352, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
if (($addr = $l12 + 11070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t428 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l12 + 4351, $t428);
if (($addr = $l12 + 11081) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t429 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l12 + 4349, $t429);
F865::run(($l12 + 8016) & 0xFFFFFFFF);
F1368::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4704) & 0xFFFFFFFF, $l23, ($l12 + 4288) & 0xFFFFFFFF, $l10, $l24 + (5.25), $l23, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF);
break 14;
} while (false);
do {
$l9 = $l16 & 255;
$t430 = ((($l9 + 4294967295) & 0xFFFFFFFF) < 3);
if ($t430) { break 1; }
$t431 = ($l9 !== 20);
if ($t431) { break 3; }
if (($addr = $l12 + 13136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t432;
__storeI64($l12 + 4528, $l18);
if (($addr = $l12 + 13128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4520, $t433);
if (($addr = $l12 + 13120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4512, $t434);
do {
do {
$t435 = ($l18 > 0);
if ($t435) { break 1; }
$t436 = ($l18 !== -5764607523034234880);
if ($t436) { break 2; }
} while (false);
F73::run(($l12 + 4512) & 0xFFFFFFFF);
if (($addr = $l12 + 4528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t437;
} while (false);
F865::run(($l12 + 11144) & 0xFFFFFFFF);
if (($addr = $l12 + 4520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t438;
break 4;
} while (false);
$l9 = ((($l12 + 4192) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l26 = 1.0;
F865::run(($l12 + 11144) & 0xFFFFFFFF);
do {
$l28 = \floor((($l24 * (1.3333333333333333)) + (0.5)));
$l24 = \floor(((__fdiv($l28, (3.0))) + (0.5)));
$t439 = ($l24 < (1.0));
if ($t439) { break 1; }
$t440 = ($l24 != $l24);
if ($t440) { break 1; }
$l26 = $l24;
$t441 = ($l24 != (1.0));
if ($t441) { break 1; }
$l26 = 1.0;
} while (false);
F842::run(($l12 + 4808) & 0xFFFFFFFF);
__storeI32($l12 + 7836, $l7);
__storeI328($l12 + 7843, 3);
__storeF64($l12 + 7616, $l23);
$t442 = F139::run($l0, ($l12 + 4808) & 0xFFFFFFFF);
$l49 = $t442;
__storeI64($l12 + 4208, 0);
__storeI64($l12 + 4192, 0);
$l32 = $l23 + (0.75);
$l50 = $l50 & 255;
__storeF64($l12 + 4216, ($l50) ? $l32 : (0.0));
__storeF64($l12 + 4200, ($l50) ? (0.0) : $l32);
__fill($__bloodpdfEngineM, $l9, 0, 64);
$t443 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l12 + 4192) & 0xFFFFFFFF);
$l9 = $t443;
__storeI64($l12 + 4368, 0);
__storeI64($l12 + 4360, 0);
$l23 = $l26 * (0.75);
__storeF64($l12 + 4384, $l23);
__storeF64($l12 + 4376, $l23);
__storeI64($l12 + 4576, 0);
__storeI64($l12 + 4584, 0);
__storeI64($l12 + 4592, 0);
F145::run(($l12 + 4600) & 0xFFFFFFFF, 13, ($l12 + 4360) & 0xFFFFFFFF, $l49, $l9, 0, 0, ($l12 + 4576) & 0xFFFFFFFF);
$t444 = F147::run(($l12 + 4600) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l18 = $t444;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t445;
$t446 = !(($l18 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t446) { break 7; }
$l24 = $l23 * (0.5);
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t447;
$l49 = ($l18 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t449 = ($t448 !== 0);
if ($t449) { break 1; }
__storeI64($l12 + 4304, 0);
__storeI64($l12 + 4296, $l36);
__storeI32($l12 + 4292, 0);
__storeI32($l12 + 4288, $l9);
F148::run(($l12 + 4288) & 0xFFFFFFFF, $l36, $l36, 2988330775);
if (($addr = $l12 + 4288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t450;
if (($addr = $l12 + 4296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t451;
if (($addr = $l12 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t452);
__storeI64($l0 + 3088, $l18);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l9);
} while (false);
F1394::run(((($l9 + ((($l49 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l16, $l24, $l24, $l24, $l23, $l7);
if (($addr = $l12 + 11044) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 4340, $t453);
if (($addr = $l12 + 10568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4288, $t454);
if (($addr = $l12 + 10576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4296, $t455);
if (($addr = $l12 + 10584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4304, $t456);
if (($addr = $l12 + 11078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t457 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t457;
if (($addr = $l12 + 11082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t458 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t458;
if (($addr = $l12 + 11081) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t459 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t459;
if (($addr = $l12 + 11070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t460 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t460;
if (($addr = $l12 + 10824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t461;
if (($addr = $l12 + 10840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t462;
if (($addr = $l12 + 10848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t463;
if (($addr = $l12 + 11057) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t464 = \ord($__bloodpdfEngineM[$addr]);
$l50 = $t464;
if (($addr = $l12 + 11118) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l51 = $t465;
if (($addr = $l12 + 11071) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t466 = \ord($__bloodpdfEngineM[$addr]);
$l52 = $t466;
if (($addr = $l12 + 11074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t467 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l12 + 4348, $t467);
__storeI328($l12 + 4347, $l52);
__storeI3216($l12 + 4345, $l51);
__storeI328($l12 + 4344, $l50);
__storeI32($l12 + 4336, 0);
__storeF64($l12 + 4328, $l37);
__storeF64($l12 + 4320, $l26);
__storeF64($l12 + 4312, $l24);
__storeI328($l12 + 4351, $l49);
__storeI328($l12 + 4350, 0);
__storeI328($l12 + 4349, $l7);
__storeI328($l12 + 4352, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
F865::run(($l12 + 8016) & 0xFFFFFFFF);
F1368::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4600) & 0xFFFFFFFF, (\floor((($l28 * (0.45)) + (0.5)))) * (0.75), ($l12 + 4288) & 0xFFFFFFFF, $l10, $l32 + $l23, $l23, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF);
break 13;
} while (false);
F865::run(($l12 + 11144) & 0xFFFFFFFF);
if (($addr = $l0 + 3596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t468 + 1) & 0xFFFFFFFF;
$t469 = ($l16 === 0);
if ($t469) { break 7; }
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t470;
__storeI32($l12 + 4836, $l16);
__storeI32($l12 + 4832, $l49);
__storeI64($l12 + 4824, 0);
__storeI64($l12 + 4816, 9);
__storeI32($l12 + 4812, 0);
__storeI32($l12 + 4808, 1055183);
$l16 = ($l0 + 3272) & 0xFFFFFFFF;
F1723::run($l16, ($l12 + 4808) & 0xFFFFFFFF);
if (($addr = $l12 + 10160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 10168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t472;
F1195::run(($l12 + 56) & 0xFFFFFFFF, $l0, ($l12 + 8016) & 0xFFFFFFFF, (($l18 === 0)) ? 1298688 : $t471, $l18, $l3);
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t473;
__storeI64($l12 + 4528, $l18);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t474;
__storeI64($l12 + 4520, $l36);
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4512, $t475);
F1399::run($l16, $l20);
break 2;
} while (false);
F865::run(($l12 + 11144) & 0xFFFFFFFF);
F1685::run(($l12 + 80) & 0xFFFFFFFF, $l16, $l49);
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t476;
__storeI64($l12 + 4528, $l18);
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t477;
__storeI64($l12 + 4520, $l36);
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4512, $t478);
} while (false);
if (($addr = $l12 + 4528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4376, $t479);
if (($addr = $l12 + 4520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4368, $t480);
if (($addr = $l12 + 4512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4360, $t481);
do {
$t482 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l36) !== 0);
if ($t482) { break 1; }
do {
if (($addr = $l12 + 4376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t484 = ($t483 < 1);
if ($t484) { break 1; }
F64::run(($l12 + 4360) & 0xFFFFFFFF);
} while (false);
F865::run(($l12 + 8016) & 0xFFFFFFFF);
break 11;
} while (false);
if (($addr = $l12 + 11044) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 4860, $t485);
if (($addr = $l12 + 10568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4808, $t486);
if (($addr = $l12 + 10576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4816, $t487);
if (($addr = $l12 + 10584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4824, $t488);
if (($addr = $l12 + 11078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t489 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t489;
if (($addr = $l12 + 11082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t490 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t490;
if (($addr = $l12 + 11081) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t491 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t491;
if (($addr = $l12 + 11070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t492 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t492;
if (($addr = $l12 + 10824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t493;
if (($addr = $l12 + 10840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t494;
if (($addr = $l12 + 10848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t495;
if (($addr = $l12 + 11057) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t496 = \ord($__bloodpdfEngineM[$addr]);
$l50 = $t496;
if (($addr = $l12 + 11118) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l51 = $t497;
if (($addr = $l12 + 11071) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t498 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l12 + 4867, $t498);
__storeI3216($l12 + 4865, $l51);
__storeI328($l12 + 4864, $l50);
__storeI32($l12 + 4856, 0);
__storeF64($l12 + 4848, $l37);
__storeF64($l12 + 4840, $l28);
__storeF64($l12 + 4832, $l26);
__storeI328($l12 + 4871, $l49);
__storeI328($l12 + 4870, 0);
__storeI328($l12 + 4869, $l7);
__storeI328($l12 + 4868, 0);
__storeI64($l12 + 4808, 0);
__storeI64($l12 + 4816, 0);
__storeI328($l12 + 4824, 0);
__storeI328($l12 + 4872, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
do {
$t499 = F887::run(($l12 + 4512) & 0xFFFFFFFF, 1244232);
$t500 = (($t499 & 1) === 0);
if ($t500) { break 1; }
if (($addr = $l12 + 4376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t501;
$l36 = (($l18 >> 56) & 255);
if (($addr = $l12 + 4368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t502;
$l16 = (int)(($l18 < -6917529027641081856));
$t503 = !__ltu64(1, (($l16) ? ($l36 & 30) : $l20));
if ($t503) { break 1; }
__storeI32($l12 + 4172, 0);
__storeI64($l12 + 4184, (($l18 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l12 + 4360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 4168, ($l16) ? (($l12 + 4360) & 0xFFFFFFFF) : $t504);
$l18 = ($l16) ? ($l36 & 31) : $l20;
__storeI64($l12 + 4176, $l18);
F521::run(($l12 + 32) & 0xFFFFFFFF, ($l12 + 4168) & 0xFFFFFFFF, 0, (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1)), 0, 2988330775);
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t505;
__storeI64($l12 + 4576, $l36);
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t506;
__storeI64($l12 + 4592, $l18);
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t507;
__storeI64($l12 + 4584, $l20);
__storeI64($l12 + 4504, $l18);
__storeI64($l12 + 4488, $l36);
__storeI64($l12 + 4496, $l20);
do {
do {
$t508 = ($l18 > 0);
if ($t508) { break 1; }
$t509 = ($l18 !== -5764607523034234880);
if ($t509) { break 2; }
} while (false);
F73::run(($l12 + 4488) & 0xFFFFFFFF);
} while (false);
do {
$t510 = ($l18 < 1);
if ($t510) { break 1; }
F64::run(($l12 + 4576) & 0xFFFFFFFF);
} while (false);
$l7 = 1;
if (($addr = $l12 + 4376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t512 = ($t511 >= 1);
if ($t512) { break 9; }
break 10;
} while (false);
if (($addr = $l12 + 4528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t513;
__storeI64($l12 + 4504, $l18);
if (($addr = $l12 + 4520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4496, $t514);
if (($addr = $l12 + 4512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4488, $t515);
$t516 = ($l18 > 0);
if ($t516) { break 6; }
$t517 = ($l18 === -5764607523034234880);
if ($t517) { break 6; }
break 7;
} while (false);
F48::run(1494165387, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1494165387, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1494165387, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1494165387, 307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1494165387, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l12 + 4488) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
if (($addr = $l12 + 4376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t519 = ($t518 < 1);
if ($t519) { break 2; }
} while (false);
F64::run(($l12 + 4360) & 0xFFFFFFFF);
} while (false);
$l16 = ($l12 + 4296) & 0xFFFFFFFF;
$l32 = -$l32;
if (($addr = $l12 + 4504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4568, $t520);
if (($addr = $l12 + 4496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4560, $t521);
if (($addr = $l12 + 4488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4552, $t522);
if (($addr = $l12 + 10840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11118) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t524 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 11119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t525 = \ord($__bloodpdfEngineM[$addr]);
$t526 = F1337::run($l1, $l10, ($l12 + 4552) & 0xFFFFFFFF, $l23, $t523, $t524, $t525);
$l26 = $t526;
do {
do {
$t527 = F1371::run($l1, $l10, ($l12 + 4552) & 0xFFFFFFFF);
$t528 = (($t527 & 1) === 0);
if ($t528) { break 1; }
$l9 = $l10;
break 2;
} while (false);
F119::run(($l12 + 4536) & 0xFFFFFFFF, ($l12 + 4552) & 0xFFFFFFFF, 0);
$l9 = $l10;
if (($addr = $l12 + 9968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 9976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11028) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11065) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t532 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 4536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t534 = F1219::run($l1, $l10, $t529, $t530, $t531, $t532, $t533);
$l49 = $t534;
$t535 = ($l49 === $l10);
if ($t535) { break 1; }
if (($addr = $l12 + 10840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11118) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t537 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 11119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t538 = \ord($__bloodpdfEngineM[$addr]);
$t539 = F1337::run($l1, $l49, ($l12 + 4552) & 0xFFFFFFFF, $l23, $t536, $t537, $t538);
$l26 = $t539;
$l9 = $l49;
} while (false);
if (($addr = $l12 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t540);
if (($addr = $l12 + 4560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t541);
if (($addr = $l12 + 4552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t542);
__storeI328($l12 + 4288, 0);
F1362::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4288) & 0xFFFFFFFF, ($l12 + 4808) & 0xFFFFFFFF, 4294967295, 4294967295, $l9, $l26, $l24, $l32, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, 0.0);
do {
$t543 = ($l7 === 0);
if ($t543) { break 1; }
if (($addr = $l12 + 9968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 9976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11028) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11065) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t547 = \ord($__bloodpdfEngineM[$addr]);
$t548 = F1219::run($l1, $l10, $t544, $t545, $t546, $t547, 32);
$l10 = $t548;
if (($addr = $l12 + 10840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 11118) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t550 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 11119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t551 = \ord($__bloodpdfEngineM[$addr]);
$t552 = F1184::run($l1, $l10, 1244232, $l23, $t549, $t550, $t551);
$l23 = $t552;
if (($addr = $l12 + 10848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t553;
F865::run(($l12 + 8016) & 0xFFFFFFFF);
__storeI328($l12 + 4320, 1);
__storeI64($l12 + 4312, 0);
__storeI64($l12 + 4304, 1);
__storeI32($l12 + 4300, 0);
__storeI32($l12 + 4296, 1093912);
__storeI328($l12 + 4288, 1);
F1362::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4288) & 0xFFFFFFFF, ($l12 + 4808) & 0xFFFFFFFF, 4294967295, 4294967295, $l10, $l23 + $l26, $l24, $l32, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, 0.0);
break 2;
} while (false);
F865::run(($l12 + 8016) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 4048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t554;
if (($addr = $l12 + 4040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t555;
if (($addr = $l12 + 4032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t556;
if (($addr = $l12 + 4024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t557;
F1210::run(($l12 + 16) & 0xFFFFFFFF, $l32);
__storeI64($l12 + 448, 0);
__storeI64($l12 + 456, 0);
__storeI328($l12 + 447, 0);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 472, $t558);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 464, $t559);
if (($addr = $l12 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI328($l12 + 446, (int)(($t560 !== 0)));
do {
$t561 = ($l33 === 0);
if ($t561) { break 1; }
F1194::run($l0, $l1, $l3, 1, ($l12 + 3936) & 0xFFFFFFFF, $l25, $l31, $l30, ($l12 + 728) & 0xFFFFFFFF, ($l12 + 760) & 0xFFFFFFFF, ($l12 + 784) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, ($l12 + 464) & 0xFFFFFFFF, ($l12 + 448) & 0xFFFFFFFF, ($l12 + 447) & 0xFFFFFFFF, ($l12 + 446) & 0xFFFFFFFF, $l40);
} while (false);
$l10 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t563 = !(($l17 ^ \PHP_INT_MIN) < ($t562 ^ \PHP_INT_MIN));
if ($t563) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t565 = __loadI32((((($t564 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l10 = $t565;
} while (false);
do {
do {
do {
do {
$t566 = ($l21 === 0);
if ($t566) { break 1; }
if (($addr = $l0 + 3666) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t567 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t567 & ((int)(($t568 === 0)))) & ((int)(($l34 === 1)));
break 2;
} while (false);
$l9 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t570 = !(($l17 ^ \PHP_INT_MIN) < ($t569 ^ \PHP_INT_MIN));
if ($t570) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t572 = __loadI32((($t571 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t572;
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t574 = (($l9 ^ \PHP_INT_MIN) < ($t573 ^ \PHP_INT_MIN));
if ($t574) { break 1; }
F48::run(112975615, 893);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 0;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t575 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t576 = __loadI328U((($l1 + 4294967287) & 0xFFFFFFFF));
$t577 = ($t576 === 0);
if ($t577) { break 1; }
$t578 = __loadI64((($l1 + 4294966912) & 0xFFFFFFFF));
$t579 = ($t578 !== 0);
if ($t579) { break 1; }
$t580 = ($l34 !== 1);
if ($t580) { break 1; }
$l16 = 0;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t581 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t582 = \ord($__bloodpdfEngineM[$addr]);
$t583 = $t582;
if ($t583) { break 2; }
$t584 = __loadI328U((($l0 + 1488) & 0xFFFFFFFF));
$t585 = $t584;
if ($t585) { break 2; }
$t586 = F252::run(($l0 + 1544) & 0xFFFFFFFF, -1.0);
$t587 = (((int)(($t586 <= (0.0)))) === 0);
if ($t587) { break 2; }
if (($addr = $l0 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t588 = \ord($__bloodpdfEngineM[$addr]);
$t589 = ($t588 === 2);
if ($t589) { break 2; }
if (($addr = $l0 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t590 = \ord($__bloodpdfEngineM[$addr]);
$t591 = $t590;
if ($t591) { break 2; }
$t592 = F168::run($l0);
$t593 = $t592 & 1;
if ($t593) { break 2; }
if (($addr = $l0 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t595 = (((int)(($t594 >= (0.999)))) === 0);
if ($t595) { break 2; }
$t596 = __loadI64((($l0 + 1936) & 0xFFFFFFFF));
$t597 = ($t596 !== 0);
if ($t597) { break 2; }
if (($addr = $l0 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t598 = \ord($__bloodpdfEngineM[$addr]);
$l16 = (int)(($t598 === 0));
break 2;
} while (false);
$t599 = ((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t599) { break 2; }
} while (false);
$l8 = 0.0;
$t600 = $l21 | $l27;
if ($t600) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t602 = __loadF64((((($t601 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF));
$l8 = $t602;
} while (false);
F1210::run($l12, $l23);
if (($addr = $l12 + 3936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 416, $t603);
if (($addr = $l12 + 3944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 424, $t604);
if (($addr = $l12 + 3952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 432, $t605);
if (($addr = $l12 + 446) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t606 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t606;
if (($addr = $l12 + 447) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t607 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t607;
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t608;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t609;
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t610;
$t611 = F68::run($l2, 704, 225951231);
$l0 = $t611;
__copy($__bloodpdfEngineM, $l0, ($l12 + 3960) & 0xFFFFFFFF, 208);
__storeF64($l0 + 232, $l22);
__storeF64($l0 + 224, $l23);
__storeF64($l0 + 216, $l24);
__storeF64($l0 + 208, $l32);
if (($addr = $l12 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 240, $t612);
if (($addr = $l12 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 248, $t613);
if (($addr = $l12 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 256, $t614);
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 264, $t615);
if (($addr = $l12 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 272, $t616);
if (($addr = $l12 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 280, $t617);
if (($addr = $l12 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t618);
if (($addr = $l12 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 296, $t619);
if (($addr = $l12 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 304, $t620);
if (($addr = $l12 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 328, $t621);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 320, $t622);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 312, $t623);
__fill($__bloodpdfEngineM, ($l0 + 336) & 0xFFFFFFFF, 0, 96);
__storeF64($l0 + 456, $l30);
__storeF64($l0 + 448, $l31);
__storeI64($l0 + 480, 0);
__storeI64($l0 + 488, 0);
__storeI64($l0 + 496, 0);
__storeI64($l0 + 504, 0);
__storeI64($l0 + 544, $l35);
__storeI64($l0 + 536, $l14);
__storeI64($l0 + 528, $l19);
__storeF64($l0 + 520, $l5);
__storeF64($l0 + 512, $l4);
if (($addr = $l12 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 440, $t624);
if (($addr = $l12 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 432, $t625);
if (($addr = $l12 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 464, $t626);
if (($addr = $l12 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 472, $t627);
__storeI64($l0 + 568, 0);
__storeI64($l0 + 560, 0);
__storeI64($l0 + 552, 0);
__storeF64($l0 + 584, $l8);
__storeF64($l0 + 576, $l25);
__fill($__bloodpdfEngineM, ($l0 + 592) & 0xFFFFFFFF, 0, 48);
__storeI32($l0 + 682, 0);
__storeI328($l0 + 681, $l27);
__storeI328($l0 + 680, $l9);
__storeI32($l0 + 676, $l13);
__storeI32($l0 + 672, $l29);
__storeI32($l0 + 668, $l39);
__storeI32($l0 + 664, $l45);
__storeI32($l0 + 660, 0);
__storeI32($l0 + 656, $l10);
__storeI32($l0 + 652, $l6);
__storeI32($l0 + 648, $l41);
__storeI32($l0 + 644, $l44);
__storeI32($l0 + 640, $l3);
__storeI328($l0 + 686, 0);
__storeI328($l0 + 700, 0);
__storeI3216($l0 + 698, 0);
__storeI328($l0 + 697, $l43);
__storeI328($l0 + 696, 0);
__storeI328($l0 + 695, $l16);
__storeI328($l0 + 694, $l38 & 1);
__storeI32($l0 + 690, 0);
__storeI328($l0 + 689, $l46 & 1);
__storeI328($l0 + 688, $l11 & 1);
__storeI328($l0 + 687, $l42);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 14272) & 0xFFFFFFFF;
}
}
