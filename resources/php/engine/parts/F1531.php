<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1531 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
do {
do {
do {
do {
do {
if (($addr = $l3 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2) { break 1; }
if (($addr = $l3 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 2; }
} while (false);
$l13 = \unpack('q', \pack('e', $l12))[1];
break 2;
} while (false);
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
F873::run(($l11 + 8) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l14);
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
__storeI64($l11 + 48, $l13);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 40, $t7);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 32, $t8);
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t9;
$t10 = !(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t11;
$l17 = ($l16 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = __loadI328U((($l17 + 27) & 0xFFFFFFFF));
$t13 = F1166::run(($l11 + 32) & 0xFFFFFFFF, $t12);
$l18 = $t13;
do {
$t14 = ($l13 < 1);
if ($t14) { break 1; }
F64::run(($l11 + 32) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
$l13 = 0;
$t15 = $l18 & 1;
if ($t15) { break 11; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t16;
if (($addr = $l3 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t17;
$l21 = $l18;
$t18 = !(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t18) { break 2; }
$l19 = 0;
$l13 = 0;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t19;
$l23 = ($l22 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t20 = __loadI328U((($l23 + 1488) & 0xFFFFFFFF));
$t21 = $t20;
if ($t21) { break 11; }
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t23;
$t24 = !(($l3 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN));
if ($t24) { break 3; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t25 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t26;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t27;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t28;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t29;
$l28 = (($l24 + $l25) + $l26) + $l27;
$t30 = (((int)(($l12 > ($l6 + (0.01))))) === 0);
if ($t30) { break 9; }
if (($addr = $l23 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = $t31;
if ($t32) { break 9; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t33;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t34;
if (($addr = $l4 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t35;
$t36 = ($l31 === 5);
if ($t36) { break 6; }
$l3 = ($l17 + 4) & 0xFFFFFFFF;
$l32 = ($l20 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t37;
$t38 = ($l3 === 4294967295);
if ($t38) { break 7; }
$l13 = $l3;
$t39 = !(($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t39) { break 5; }
do {
$l17 = ($l16 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t40 = __loadI328U((($l17 + 26) & 0xFFFFFFFF));
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$l33 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = !(($l13 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadI32((($t44 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t45;
} while (false);
$t46 = ($l33 >= $l32);
if ($t46) { break 7; }
$l3 = ($l22 + ((($l33 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 === 20);
if ($t48) { break 1; }
if (($addr = $l3 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = (($t49 & 6) === 2);
if ($t50) { break 1; }
$t51 = F1514::run($l3);
$t52 = $t51 & 1;
if ($t52) { break 9; }
} while (false);
$l3 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(286511853, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(286511853, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(286511853, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1079181287, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1079181287, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$t53 = ($l13 === 0);
if ($t53) { break 3; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t54;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t55 = ($l19 === $l7);
if ($t55) { continue 1; }
break;
}
} while (false);
$l19 = 0;
$l13 = 0;
break 4;
} while (false);
$l34 = $l28;
do {
$l29 = ($l6 - $l30) - $l29;
$t56 = ($l28 > $l29);
if ($t56) { break 1; }
$l34 = $l28;
$t57 = ($l29 != $l29);
if ($t57) { break 1; }
do {
$t58 = ($l28 == $l29);
if ($t58) { break 1; }
$l34 = $l29;
break 2;
} while (false);
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
} while (false);
do {
do {
do {
do {
do {
do {
$t59 = ($l31 !== 4);
if ($t59) { break 1; }
if (($addr = $l4 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t60;
$t61 = !(($l3 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t61) { break 2; }
do {
$l17 = ($l22 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l17 + 3070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t62;
$t63 = ($l16 > 1);
if ($t63) { break 1; }
if (($addr = $l17 + 3071) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = $t64;
if ($t65) { break 8; }
} while (false);
$l30 = $l34 - $l28;
$l33 = ($l1 + 2000) & 0xFFFFFFFF;
$l10 = ($l20 & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t66;
$l13 = 0;
$l2 = (int)(($l16 < 2));
$l5 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __mul32((($l13 & 0xFFFFFFFF)), 104);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l19 === $l13);
if ($t67) { break 2; }
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t68 + $l8) & 0xFFFFFFFF;
$t69 = __loadI32((($l14 + 84) & 0xFFFFFFFF));
$l3 = $t69;
$t70 = ($l3 >= $l10);
if ($t70) { break 6; }
$l3 = ($l22 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t71 = $l2;
if ($t71) { break 1; }
$t72 = __loadI328U((($l3 + 2040) & 0xFFFFFFFF));
$l14 = $t72;
$t73 = ($l14 === 2);
if ($t73) { break 10; }
do {
$t74 = ($l14 !== 3);
if ($t74) { break 1; }
$t75 = __loadF64((($l3 + 2032) & 0xFFFFFFFF));
$t76 = ($t75 != (0.0));
if ($t76) { break 11; }
} while (false);
do {
$t77 = ($l14 !== 1);
if ($t77) { break 1; }
if (($addr = $l3 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 == (0.0));
if ($t79) { break 11; }
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t80 = __loadI32((($l14 + 88) & 0xFFFFFFFF));
F110::run(($l11 + 72) & 0xFFFFFFFF, $t80, $l33);
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = ($t81 + $t82) + $t83;
do {
do {
do {
if (($addr = $l17 + 3073) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$t86 = F602::run($t84, $t85);
$t87 = (($t86 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t87 === 0) { break 1; } elseif ($t87 === 1) { break 3; } elseif ($t87 === 2) { break 1; } elseif ($t87 === 3) { break 2; } else { break 3; }
} while (false);
$l29 = $l30;
break 2;
} while (false);
$l29 = ($l30 + $l29) * (0.5);
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t88 = ($l5 > $l29);
if ($t88) { continue 2; }
$t89 = ($l29 != $l29);
if ($t89) { continue 2; }
$l5 = (($l5 == $l29)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l29;
continue 2;
} while (false);
break;
}
$t90 = ($l16 > 1);
if ($t90) { break 7; }
$l5 = $l28 + $l5;
$t91 = ($l12 < $l5);
if ($t91) { break 7; }
$t92 = ($l5 != $l5);
if ($t92) { break 7; }
do {
$t93 = ($l12 == $l5);
if ($t93) { break 1; }
$l12 = $l5;
break 8;
} while (false);
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
break 7;
} while (false);
$t94 = ($l31 !== 5);
if ($t94) { break 6; }
if (($addr = $l23 + 3077) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = $t95;
if ($t96) { break 6; }
if (($addr = $l23 + 3078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = $t97;
if ($t98) { break 6; }
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t99;
$t100 = ($l3 > 2);
if ($t100) { break 6; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t101;
F1537::run(($l11 + 232) & 0xFFFFFFFF, $l1);
__storeI32($l1 + 3572, ($l3 + 1) & 0xFFFFFFFF);
__storeI64($l1 + 3512, 0);
if (($addr = $l1 + 3580) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t102;
__storeI32($l1 + 3580, $l14);
if (($addr = $l1 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 224, $t103);
if (($addr = $l1 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 216, $t104);
if (($addr = $l1 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 208, $t105);
if (($addr = $l1 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 200, $t106);
if (($addr = $l1 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 192, $t107);
if (($addr = $l1 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 184, $t108);
if (($addr = $l1 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 176, $t109);
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t110;
__storeF64($l11 + 64, $l34);
__storeI64($l11 + 56, 1);
F512::run(($l11 + 72) & 0xFFFFFFFF, $l1, $l2, $l14, $l5, $l6, $l10, 1, $l12, ($l11 + 56) & 0xFFFFFFFF);
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t111;
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t112 = ($l8 > $l3);
if ($t112) { break 3; }
__storeI32($l1 + 3580, $l4);
__storeI32($l1 + 3572, $l8);
if (($addr = $l11 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t113;
if (($addr = $l11 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t114, $t115, $t116);
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = !(($l3 ^ \PHP_INT_MIN) < ($t117 ^ \PHP_INT_MIN));
if ($t118) { break 4; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t119 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t120;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t121;
F1010::run($l1, ($l11 + 232) & 0xFFFFFFFF);
if (($addr = $l11 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F170::run(($l1 + 3176) & 0xFFFFFFFF, $t122);
if (($addr = $l11 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F170::run(($l1 + 3200) & 0xFFFFFFFF, $t123);
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F472::run(($l1 + 3152) & 0xFFFFFFFF, $t124);
if (($addr = $l11 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F467::run(($l1 + 3440) & 0xFFFFFFFF, $t125);
if (($addr = $l11 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t126;
if (($addr = $l11 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1538::run($t127, $t128, $t129);
F1137::run(($l1 + 3464) & 0xFFFFFFFF, $l19);
F458::run(($l1 + 3080) & 0xFFFFFFFF, $l13);
F457::run(($l1 + 1752) & 0xFFFFFFFF, ($l11 + 176) & 0xFFFFFFFF);
if (($addr = $l1 + 3512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l12 + ($l5 + $t130);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t131;
break 6;
} while (false);
F48::run(323352079, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(323352079, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(280633038, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(280633038, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0.0;
} while (false);
$t132 = !(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t132) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t134 = F1113::run(($t133 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l12 - $l28, $l6, $l24, $l25, $l26, $l27);
$l13 = \unpack('q', \pack('e', ($l28 + $t134)))[1];
} while (false);
$l19 = 1;
} while (false);
__storeI64($l0, $l19);
__storeI64($l0 + 8, $l13);
$__bloodpdfEngineG0 = ($l11 + 320) & 0xFFFFFFFF;
return;
} while (false);
F48::run(286511853, 167);
throw new \RuntimeException('wasm trap: unreachable');
}
}
