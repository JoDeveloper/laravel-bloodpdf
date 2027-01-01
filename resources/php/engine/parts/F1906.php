<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1906 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l14 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
$l16 = 0;
do {
$t0 = (($l10 & 255) > 8);
if ($t0) { break 1; }
$l15 = 0;
do {
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t1;
$t2 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l16 = 0;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t3;
$t4 = ($l18 === 0);
if ($t4) { break 2; }
do {
$l9 = $l9 & 255;
$t5 = ($l9 === 0);
if ($t5) { break 1; }
$l15 = 0;
$l16 = 0;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI328U((((($t6 + (__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t8 = ($t7 !== $l9);
if ($t8) { break 3; }
} while (false);
$l15 = 0;
$l16 = 0;
if (($addr = $l1 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = !__ltu64(($l7 & 65535), $t9);
if ($t10) { break 2; }
$l15 = 0;
$l16 = 0;
if (($addr = $l1 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI32((($t11 + ((($l7 & 65535) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t12;
$l9 = $l7 >> (16 & 31);
$l19 = $l7 & 65535;
$t13 = ($l9 >= $l19);
if ($t13) { break 2; }
do {
do {
do {
$l20 = $l9;
$l21 = (\is_int($v64 = $l20 * 5) ? $v64 : __mul64($l20, 5));
if (($addr = $l1 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t14;
$t15 = !(($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
do {
$l23 = (\is_int($v64 = $l21 + 4) ? $v64 : __add64($l21, 4));
$t16 = !(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$l15 = 0;
$l16 = 0;
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
$t18 = __loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t18;
$t19 = __loadI32((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t19;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t20;
$l27 = ($l8 & 0xFFFFFFFF);
$l28 = ($l26 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = ($l28 + 20) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI328U((($l28 + 22) & 0xFFFFFFFF));
$t23 = F1907::run($l1, $l2, $l3, $l5, $l6, $l24, $l25, $t21, $t22);
$t24 = $t23 & 1;
if ($t24) { break 6; }
$l29 = $l19;
$l30 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l31 = $t25;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l20 === $l29);
if ($t26) { break 6; }
$t27 = ($l18 === 0);
if ($t27) { break 5; }
do {
do {
do {
do {
do {
do {
$l21 = (\is_int($v64 = $l20 * 5) ? $v64 : __mul64($l20, 5));
$l23 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t28 = !(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t29 = __loadI32((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t29;
$l19 = $l9 >> (16 & 31);
$l32 = $l31 & 65535;
$t30 = ($l32 > ($l9 & 65535));
if ($t30) { continue 7; }
$t31 = ($l32 < $l19);
if ($t31) { continue 7; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
$l23 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
$t32 = !(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t32) { break 2; }
$l33 = (\is_int($v64 = $l21 + 3) ? $v64 : __add64($l21, 3));
$t33 = !(($l33 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t33) { break 3; }
$t34 = __loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t34;
$l19 = $l9 >> (16 & 31);
$t35 = __loadI6432U((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t35;
$t36 = __loadI6432U((($l7 + (((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t36;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l9 = $l9 >> (24 & 31);
$t37 = ($l9 !== 1);
if ($t37) { break 1; }
$t38 = F277::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t38;
$t39 = (($l21 & 255) !== 1);
if ($t39) { continue 16; }
$l21 = (($l21 >> 32) & 4294967295);
$t40 = (($l19 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t40 === 0) { break 2; } elseif ($t40 === 1) { break 3; } else { continue 16; }
} while (false);
do {
$t41 = ($l9 !== 2);
if ($t41) { break 1; }
$t42 = (($l19 & 255) === 1);
if ($t42) { break 5; }
} while (false);
do {
$t43 = ($l9 !== 4);
if ($t43) { break 1; }
$t44 = (($l19 & 255) === 1);
if ($t44) { break 6; }
} while (false);
$t45 = ((($l9 + 4294967291) & 0xFFFFFFFF) >= 2);
if ($t45) { continue 15; }
$l32 = $l19 & 255;
$t46 = ($l32 !== 3);
if ($t46) { break 8; }
$l21 = (\is_int($v64 = $l23 + 2) ? $v64 : __add64($l23, 2));
$l33 = 0;
$l9 = (int)(($l9 === 6));
$t47 = $l9;
if ($t47) { break 6; }
$l34 = 0;
break 7;
} while (false);
$t48 = F261::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4)));
$l10 = ($t48 + $l31) & 0xFFFFFFFF;
break 2;
} while (false);
$t49 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4)));
$t50 = !__ltu64($l21, ($t49 & 65535));
if ($t50) { continue 13; }
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t51 = __ltu64($l4, ((\is_int($v64 = $l21 + 8) ? $v64 : __add64($l21, 8))));
if ($t51) { continue 13; }
$t52 = F256::run($l2, $l3, (\is_int($v64 = $l21 + 6) ? $v64 : __add64($l21, 6)));
$l10 = $t52;
} while (false);
__storeI3216((($l28 + 20) & 0xFFFFFFFF), $l10);
$t53 = ($l5 === 0);
if ($t53) { break 15; }
$t54 = F1908::run($l1, $l2, $l3, $l5, $l6, $l10);
__storeI328((($l28 + 22) & 0xFFFFFFFF), (int)((($t54 & 65535) === 3)));
break 15;
} while (false);
$t55 = F277::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t55;
$t56 = (($l21 & 255) !== 1);
if ($t56) { continue 11; }
$l21 = (($l21 >> 32) & 4294967295);
$t57 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4)));
$t58 = __ltu64($l21, ($t57 & 65535));
if ($t58) { break 10; }
continue 11;
} while (false);
$t59 = F277::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t59;
$t60 = (($l21 & 255) !== 1);
if ($t60) { continue 10; }
$l21 = (($l21 >> 32) & 4294967295);
$t61 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4)));
$t62 = __ltu64($l21, ($t61 & 65535));
if ($t62) { break 8; }
continue 10;
} while (false);
$l33 = (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4));
$t63 = (($l4 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t63) { continue 9; }
$t64 = F256::run($l2, $l3, $l21);
$l34 = $t64 & 65535;
$l21 = __add64(($l34 << (1 & 63)), $l33);
} while (false);
$l35 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
$t65 = (($l4 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t65) { continue 8; }
$t66 = F256::run($l2, $l3, $l21);
$l36 = $t66 & 65535;
do {
do {
$t67 = $l9;
if ($t67) { break 1; }
$l37 = (\is_int($v64 = $l21 + 4) ? $v64 : __add64($l21, 4));
$t68 = (($l4 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t68) { continue 10; }
$l38 = __add64(($l36 << (1 & 63)), $l37);
$l39 = 0;
$t69 = F256::run($l2, $l3, $l35);
$l9 = $t69;
$l21 = 0;
break 2;
} while (false);
$l37 = __add64(($l36 << (1 & 63)), $l35);
$l21 = (\is_int($v64 = $l37 + 2) ? $v64 : __add64($l37, 2));
$t70 = (($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t70) { continue 9; }
$t71 = F256::run($l2, $l3, $l37);
$l39 = $t71 & 65535;
$l37 = __add64(($l39 << (1 & 63)), $l21);
$l38 = (\is_int($v64 = $l37 + 2) ? $v64 : __add64($l37, 2));
$t72 = (($l4 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t72) { continue 9; }
$t73 = F256::run($l2, $l3, $l37);
$l9 = $t73;
$l37 = $l35;
} while (false);
$l35 = $l9 & 65535;
$t74 = __ltu64($l4, (__add64(($l35 << (2 & 63)), $l38)));
if ($t74) { continue 8; }
F1909::run(($l14 + 320) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, $l26, $l17, $l8, 3, $l23, 0, 0, 0, $l33, $l34, $l37, $l36, $l21, $l39);
if (($addr = $l14 + 320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$t76 = ($t75 !== 1);
if ($t76) { continue 8; }
if (($addr = $l14 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t77;
__copy($__bloodpdfEngineM, ($l14 + 256) & 0xFFFFFFFF, ($l14 + 328) & 0xFFFFFFFF, 64);
$l15 = 1;
$t78 = F1910::run($l1, $l2, $l3, $l4, $l5, $l6, $l38, $l35, ($l14 + 256) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13);
$l16 = $t78;
break 14;
} while (false);
$t79 = (((($l19 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t79) { continue 7; }
$t80 = F277::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t80;
$t81 = (($l21 & 255) !== 1);
if ($t81) { continue 7; }
do {
$t82 = ($l32 === 1);
if ($t82) { break 1; }
do {
$t83 = ($l9 === 6);
if ($t83) { break 1; }
$l33 = (\is_int($v64 = $l23 + 8) ? $v64 : __add64($l23, 8));
$t84 = (($l4 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t84) { continue 9; }
$t85 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4)));
$l40 = $t85;
$t86 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 6) ? $v64 : __add64($l23, 6)));
$l32 = $t86;
$l36 = __add64(($l40 & 65535), $l23);
$t87 = F1905::run($l2, $l3, $l36, $l4, $l31);
$l21 = $t87 & 65535;
$l37 = 0;
$l38 = 0;
break 6;
} while (false);
$l33 = (\is_int($v64 = $l23 + 12) ? $v64 : __add64($l23, 12));
$t88 = (($l4 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t88) { continue 8; }
$t89 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 6) ? $v64 : __add64($l23, 6)));
$l40 = $t89;
$t90 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4)));
$l37 = __add64(($t90 & 65535), $l23);
$t91 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 8) ? $v64 : __add64($l23, 8)));
$l38 = __add64(($t91 & 65535), $l23);
$t92 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 10) ? $v64 : __add64($l23, 10)));
$l32 = $t92;
$l36 = __add64(($l40 & 65535), $l23);
$t93 = F1905::run($l2, $l3, $l36, $l4, $l31);
$l21 = $t93 & 65535;
break 5;
} while (false);
$l21 = (($l21 >> 32) & 4294967295);
$l33 = (\is_int($v64 = $l23 + 6) ? $v64 : __add64($l23, 6));
$l37 = 0;
$t94 = F256::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : __add64($l23, 4)));
$l32 = $t94;
$l36 = 0;
$l38 = 0;
break 4;
} while (false);
F48::run(1383817071, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t95 = !__ltu64($l21, ($l32 & 65535));
if ($t95) { continue 3; }
$l21 = __add64($l33, ($l21 << (1 & 63)));
$t96 = __ltu64($l4, ((\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2))));
if ($t96) { continue 3; }
$t97 = F256::run($l2, $l3, $l21);
$l32 = $t97;
$t98 = (($l32 & 65535) === 0);
if ($t98) { continue 3; }
$l39 = __add64(($l32 & 65535), $l23);
$l21 = (\is_int($v64 = $l39 + 2) ? $v64 : __add64($l39, 2));
$t99 = (($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t99) { continue 3; }
$t100 = F256::run($l2, $l3, $l39);
$l35 = $t100 & 65535;
$t101 = __ltu64($l4, (__add64(($l35 << (1 & 63)), $l21)));
if ($t101) { continue 3; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l35 === 0);
if ($t102) { continue 4; }
$t103 = ($l18 === 0);
if ($t103) { break 8; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
$t104 = F256::run($l2, $l3, $l21);
$l33 = __add64($l39, ($t104 & 65535));
$l34 = 0;
do {
do {
do {
do {
$t105 = ($l9 === 6);
if ($t105) { break 1; }
$l41 = 0;
break 2;
} while (false);
$l34 = (\is_int($v64 = $l33 + 2) ? $v64 : __add64($l33, 2));
$t106 = (($l4 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t106) { break 2; }
$t107 = F256::run($l2, $l3, $l33);
$l41 = $t107 & 65535;
$l33 = __add64(($l41 << (1 & 63)), $l34);
} while (false);
$l42 = (\is_int($v64 = $l33 + 2) ? $v64 : __add64($l33, 2));
$t108 = (($l4 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t108) { break 1; }
$t109 = F256::run($l2, $l3, $l33);
$l32 = $t109;
$t110 = (($l32 & 65535) === 0);
if ($t110) { break 1; }
$l43 = $l32 & 65535;
do {
do {
$t111 = ($l9 === 6);
if ($t111) { break 1; }
$l44 = (\is_int($v64 = $l33 + 4) ? $v64 : __add64($l33, 4));
$t112 = (($l4 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t112) { break 3; }
$l45 = __add64($l42, ($l43 << (1 & 63)));
$l46 = 0;
$t113 = F256::run($l2, $l3, $l42);
$l32 = $t113;
$l33 = 0;
break 2;
} while (false);
$l45 = __add64(($l43 << (1 & 63)), $l33);
$l33 = (\is_int($v64 = $l45 + 2) ? $v64 : __add64($l45, 2));
$t114 = (($l4 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t114) { break 2; }
$t115 = F256::run($l2, $l3, $l45);
$l46 = $t115 & 65535;
$l44 = __add64(($l46 << (1 & 63)), $l33);
$l45 = (\is_int($v64 = $l44 + 2) ? $v64 : __add64($l44, 2));
$t116 = (($l4 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN));
if ($t116) { break 2; }
$t117 = F256::run($l2, $l3, $l44);
$l32 = $t117;
$l44 = $l42;
} while (false);
$l42 = $l32 & 65535;
$t118 = __ltu64($l4, (__add64(($l42 << (2 & 63)), $l45)));
if ($t118) { break 1; }
F1909::run(($l14 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, $l26, $l17, $l8, $l19, $l23, $l37, $l36, $l38, $l34, $l41, $l44, (\is_int($v64 = $l43 + -1) ? $v64 : __add64($l43, -1)), $l33, $l46);
if (($addr = $l14 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t119 = \ord($__bloodpdfEngineM[$addr]);
$t120 = ($t119 === 1);
if ($t120) { break 2; }
} while (false);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
continue 2;
} while (false);
break;
}
if (($addr = $l14 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t121;
__copy($__bloodpdfEngineM, ($l14 + 112) & 0xFFFFFFFF, ($l14 + 184) & 0xFFFFFFFF, 64);
$l15 = 1;
$t122 = F1910::run($l1, $l2, $l3, $l4, $l5, $l6, $l45, $l42, ($l14 + 112) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13);
$l16 = $t122;
break 9;
} while (false);
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t123 = __ltu64($l4, ((\is_int($v64 = $l21 + 8) ? $v64 : __add64($l21, 8))));
if ($t123) { continue 2; }
$t124 = F256::run($l2, $l3, (\is_int($v64 = $l21 + 6) ? $v64 : __add64($l21, 6)));
$l34 = __add64(($t124 & 65535), $l23);
$l36 = (\is_int($v64 = $l34 + 2) ? $v64 : __add64($l34, 2));
$t125 = (($l4 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t125) { continue 2; }
$t126 = F256::run($l2, $l3, $l34);
$l37 = $t126 & 65535;
$t127 = __ltu64($l4, (__add64(($l37 << (1 & 63)), $l36)));
if ($t127) { continue 2; }
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t128 = ($l21 === $l37);
if ($t128) { continue 3; }
$t129 = ($l18 === 0);
if ($t129) { break 7; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
$l23 = $l21 << (1 & 63);
$l35 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l21 = $l35;
$t130 = F256::run($l2, $l3, (\is_int($v64 = $l23 + $l36) ? $v64 : __add64($l23, $l36)));
$l33 = __add64($l34, ($t130 & 65535));
$l23 = (\is_int($v64 = $l33 + 4) ? $v64 : __add64($l33, 4));
$t131 = (($l4 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t131) { continue 1; }
$t132 = F256::run($l2, $l3, $l33);
$l19 = $t132;
$l38 = (\is_int($v64 = $l33 + 2) ? $v64 : __add64($l33, 2));
$t133 = F256::run($l2, $l3, $l38);
$l9 = $t133;
$l33 = $l9 & 65535;
$l21 = $l35;
$t134 = (($l9 & 65535) < 2);
if ($t134) { continue 1; }
$l21 = $l35;
$t135 = __ltu64($l4, (__add64($l38, ($l33 << (1 & 63)))));
if ($t135) { continue 1; }
__storeI64($l14 + 416, 0);
__storeI64($l14 + 408, 0);
__storeI64($l14 + 400, 0);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : __add64($l33, -1));
$l21 = $l16;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t136 = ($l33 === 0);
if ($t136) { break 3; }
F1911::run(($l14 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l24, $l25, $l26, $l17, $l21);
if (($addr = $l14 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = ($t137 !== 1);
if ($t138) { break 2; }
if (($addr = $l14 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t139;
$t140 = F256::run($l2, $l3, $l23);
$l9 = $t140;
do {
$t141 = !(($l21 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t141) { break 1; }
$t142 = __loadI3216U((((($l26 + (__mul32((($l21 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t143 = ($t142 !== ($l9 & 65535));
if ($t143) { break 3; }
$t144 = F74::run(($l14 + 400) & 0xFFFFFFFF, 8, 2767634143);
__storeI64($t144, $l21);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : __add64($l33, -1));
$l23 = (\is_int($v64 = $l23 + 2) ? $v64 : __add64($l23, 2));
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 2;
} while (false);
break;
}
F48::run(1383817071, 679);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = $l35;
if (($addr = $l14 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = ($t145 === 0);
if ($t146) { continue 2; }
$t147 = __loadI6432U($l14 + 400);
F85::run($t147);
$l21 = $l35;
continue 2;
} while (false);
break;
}
__storeI3216((($l28 + 20) & 0xFFFFFFFF), $l19);
if (($addr = $l14 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t148;
$l15 = $l11;
if (($addr = $l14 + 400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t149;
$l10 = $l32;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t150 = ($l15 === 0);
if ($t150) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t151;
$t152 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t152) { break 3; }
$l12 = ($l28 + 12) & 0xFFFFFFFF;
$t153 = __loadI32((((($l26 + (__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF));
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12, $t153 | $t154);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t155 = ($l5 === 0);
if ($t155) { break 1; }
$t156 = F1908::run($l1, $l2, $l3, $l5, $l6, $l19);
__storeI328((($l28 + 22) & 0xFFFFFFFF), (int)((($t156 & 65535) === 3)));
} while (false);
$t157 = ($l11 !== 1);
if ($t157) { break 5; }
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t158;
$t159 = !(($l15 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t159) { break 2; }
$l10 = ($l26 + (__mul32((($l15 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l10 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t160 = \ord($__bloodpdfEngineM[$addr]);
$t161 = $t160;
if ($t161) { break 5; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t162;
if (($addr = $l28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t163;
$t164 = ($l12 !== 1604);
if ($t164) { break 3; }
$t165 = F1912::run($l10, 0);
$l15 = $t165;
$t166 = (($l15 & 255) !== 1);
if ($t166) { break 3; }
$l10 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(1383817071, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 757);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t167 = ((($l12 + 4294967295) & 0xFFFFFFFF) > 32766);
if ($t167) { break 2; }
$t168 = ((($l10 + 4294967295) & 0xFFFFFFFF) >= 32767);
if ($t168) { break 2; }
$l10 = ((($l12 << (15 & 31)) & 0xFFFFFFFF) | $l10) | 2147483648;
} while (false);
__storeI32($l28, $l10);
} while (false);
do {
$l15 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t169 = (($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t169) { break 1; }
$t170 = __loadI64((($l32 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t170;
$l18 = 0;
$l15 = $l16;
$l8 = $l16;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ((($l17 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l17;
$l2 = __mul32((($l8 & 0xFFFFFFFF)), 28);
$l7 = __mul32((($l15 & 0xFFFFFFFF)), 28);
$l19 = ($l32 + (((($l21 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t171 = ($l20 === $l15);
if ($t171) { break 1; }
$l3 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t172 = (($l4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t172) { break 2; }
$t173 = !(($l21 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t173) { break 3; }
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = ($l15 !== $t174);
if ($t175) { break 3; }
do {
$l12 = ($l26 + (__mul32((($l15 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l12 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$t177 = ($t176 !== 1);
if ($t177) { break 1; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t178;
$t179 = ((($l1 + 4294965744) & 0xFFFFFFFF) > 751);
if ($t179) { break 1; }
if (($addr = $l12 + 12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t180;
if (($addr = $l12 + 22) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l2 = $t181;
$l10 = ($l26 + (__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l12 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t182 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l10 + 27, $t182);
__storeI328($l10 + 26, $l18);
if (($addr = $l12 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t183 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l10 + 25, $t183);
__storeI328($l10 + 24, 1);
__storeI3216($l10 + 22, $l2);
__storeI3216($l10 + 20, 65535);
__storeI64($l10 + 12, $l15);
__storeI64($l10 + 4, 0);
__storeI32($l10, $l1);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
} while (false);
$t184 = ($l21 === 255);
if ($t184) { break 4; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l15 = $l3;
continue 7;
} while (false);
do {
if (($addr = $l14 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = ($t185 === 0);
if ($t186) { break 1; }
F85::run($l32);
} while (false);
$t187 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t187) { break 12; }
__storeI64($l13 + 8, $l8);
break 12;
} while (false);
$l12 = ($l10 + $l7) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t188;
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t189;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t190;
$l1 = ($l10 + $l2) & 0xFFFFFFFF;
if (($addr = $l12 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 24, $t191);
__storeI64($l1 + 16, $l6);
__storeI64($l1 + 8, $l5);
__storeI64($l1, $l15);
break 3;
} while (false);
$l1 = ($l10 + $l7) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t192;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t193;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t194;
if (($addr = $l1 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l9 = $t195;
$l12 = ($l10 + $l2) & 0xFFFFFFFF;
__storeI328((($l12 + 26) & 0xFFFFFFFF), $l18);
$t196 = __loadI328U((($l1 + 27) & 0xFFFFFFFF));
$l1 = $t196;
__storeI3216($l12 + 24, $l9);
__storeI64($l12 + 16, $l6);
__storeI64($l12 + 8, $l5);
__storeI64($l12, $l15);
__storeI328((($l12 + 27) & 0xFFFFFFFF), $l1);
break 2;
} while (false);
F45::run(1383817071, 915);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = ($l10 + 28) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l15 = $l3;
continue 1;
}
break;
}
} while (false);
F45::run(1383817071, 827);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t197 = __ltu64($l4, ((\is_int($v64 = $l21 + 8) ? $v64 : __add64($l21, 8))));
if ($t197) { continue 1; }
$t198 = F256::run($l2, $l3, (\is_int($v64 = $l21 + 6) ? $v64 : __add64($l21, 6)));
$l21 = __add64(($t198 & 65535), $l23);
$l23 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
$t199 = (($l4 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t199) { continue 1; }
$t200 = F256::run($l2, $l3, $l21);
$l9 = $t200;
$l21 = $l9 & 65535;
$t201 = (((($l9 + 4294967263) & 0xFFFFFFFF) & 65535) < 65504);
if ($t201) { continue 1; }
$l33 = (\is_int($v64 = $l30 + $l21) ? $v64 : __add64($l30, $l21));
$t202 = (($l11 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t202) { continue 1; }
$t203 = __ltu64($l4, (__add64(($l21 << (1 & 63)), $l23)));
if ($t203) { continue 1; }
break;
}
$t204 = __loadI328U((($l28 + 22) & 0xFFFFFFFF));
$l18 = $t204;
if (($addr = $l28 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t205;
if (($addr = $l28 + 23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t206 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t206;
if (($addr = $l28 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t207;
if (($addr = $l28 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t208;
if (($addr = $l28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t209;
$l10 = 0;
$l16 = 0;
do {
$t210 = ($l33 === 0);
if ($t210) { break 1; }
F78::run(($l14 + 8) & 0xFFFFFFFF, 0, 0, 0, 28, $l33, 0, 2767634143);
if (($addr = $l14 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t211;
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t212;
} while (false);
__storeI64($l14 + 440, $l16);
__storeI64($l14 + 432, 0);
__storeI32($l14 + 428, 0);
__storeI32($l14 + 424, $l10);
$l16 = $l8;
$l10 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t213 = ($l16 !== 0);
if ($t213) { break 1; }
$l28 = (($l9 === 3635)) ? 57344 : 0;
$l15 = $l21 << (1 & 63);
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t214 = ($l15 !== $l16);
if ($t214) { break 1; }
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l10 = (((((($l27 * 28) & 0xFFFFFFFF)) + $l26) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t215 = !(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t215) { break 4; }
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l14 + 72, $t216);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 64, $t217);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 56, $t218);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 48, $t219);
$t220 = F74::run(($l14 + 424) & 0xFFFFFFFF, 28, 2767634143);
$l12 = $t220;
if (($addr = $l14 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 24, $t221);
if (($addr = $l14 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t222);
if (($addr = $l14 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t223);
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t224);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l10 = ($l10 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t225 = F256::run($l2, $l3, (\is_int($v64 = $l23 + $l16) ? $v64 : __add64($l23, $l16)));
$l12 = $t225;
$l7 = $l18;
do {
$t226 = ($l5 === 0);
if ($t226) { break 1; }
$t227 = F1908::run($l1, $l2, $l3, $l5, $l6, $l12);
$l7 = (int)((($t227 & 65535) === 3));
} while (false);
$t228 = F74::run(($l14 + 424) & 0xFFFFFFFF, 28, 2767634143);
$l10 = $t228;
__storeI328($l10 + 27, $l19);
__storeI328($l10 + 26, 0);
__storeI3216($l10 + 24, 0);
__storeI328($l10 + 22, $l7 & 1);
__storeI3216($l10 + 20, $l12);
__storeI32($l10 + 16, $l31);
__storeI64($l10 + 4, 0);
$l12 = (int)(($l16 === 0));
__storeI328($l10 + 23, $l12 & $l32);
__storeI32($l10 + 12, ($l12) ? $l24 : 0);
__storeI32($l10, ($l12) ? $l9 : $l28);
$l16 = (\is_int($v64 = $l16 + 2) ? $v64 : __add64($l16, 2));
continue 1;
}
} while (false);
do {
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t230 = ($t229 === 0);
if ($t230) { break 1; }
F85::run($l26);
} while (false);
if (($addr = $l14 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t231);
if (($addr = $l14 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t232);
if (($addr = $l14 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t233);
$l16 = (\is_int($v64 = $l8 + $l21) ? $v64 : __add64($l8, $l21));
break 5;
} while (false);
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l14 + 104, $t234);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 96, $t235);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 88, $t236);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 80, $t237);
$t238 = F74::run(($l14 + 424) & 0xFFFFFFFF, 28, 2767634143);
$l12 = $t238;
if (($addr = $l14 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 24, $t239);
if (($addr = $l14 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t240);
if (($addr = $l14 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t241);
if (($addr = $l14 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t242);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l10 = ($l10 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1383817071, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 1;
break 3;
} while (false);
$l15 = 0;
} while (false);
$l16 = 0;
} while (false);
__storeI64($l0, $l15);
__storeI64($l0 + 8, $l16);
$__bloodpdfEngineG0 = ($l14 + 448) & 0xFFFFFFFF;
}
}
