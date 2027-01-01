<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1376 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l4 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = ($l6 >= (0.0));
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 2;
} while (false);
do {
do {
do {
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 !== 0);
if ($t3) { break 1; }
if (($addr = $l1 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4 & 1;
if ($t5) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
if (($addr = $l1 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10 & 1;
if ($t11) { break 1; }
if (($addr = $l1 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12 & 1;
if ($t13) { break 1; }
if (($addr = $l1 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 == (0.0));
if ($t15) { break 2; }
} while (false);
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $l8 + $t17;
$l10 = 1;
break 2;
} while (false);
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l1 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t20 | ((int)(($l9 > (0.0))));
$l9 = ($l10) ? ($l8 + $l9) : (0.0);
} while (false);
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1343::run(($l4 + 176) & 0xFFFFFFFF, $l3, $t21);
do {
do {
$l11 = __fdiv($l8, (1000.0));
$t22 = __loadI3216S($l4 + 206);
$l12 = $l11 * ((float)($t22 >= 0x80000000 ? $t22 - 0x100000000 : $t22));
$t23 = ($l12 > $l8);
if ($t23) { break 1; }
$t24 = ($l8 != $l8);
if ($t24) { break 1; }
$l13 = $l8;
$t25 = ($l12 != $l8);
if ($t25) { break 2; }
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
break 2;
} while (false);
$l13 = $l12;
} while (false);
do {
$t26 = __loadI3216S($l4 + 202);
$l14 = $l11 * (-((float)($t26 >= 0x80000000 ? $t26 - 0x100000000 : $t26)));
$l12 = $l8 * (0.5);
$t27 = ($l14 > $l12);
if ($t27) { break 1; }
$t28 = ($l12 != $l12);
if ($t28) { break 1; }
do {
$t29 = ($l14 == $l12);
if ($t29) { break 1; }
$l14 = $l12;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
$l12 = 0.0;
$t30 = __loadI3216S($l4 + 200);
$l15 = $l11 * (-((float)($t30 >= 0x80000000 ? $t30 - 0x100000000 : $t30)));
$l15 = (($l15 > (0.0))) ? $l15 : (0.0);
do {
$t31 = __loadI3216S($l4 + 204);
$l11 = $l11 * ((float)($t31 >= 0x80000000 ? $t31 - 0x100000000 : $t31));
$t32 = ($l11 > $l8);
if ($t32) { break 1; }
$t33 = ($l8 != $l8);
if ($t33) { break 1; }
do {
$t34 = ($l11 == $l8);
if ($t34) { break 1; }
$l11 = $l8;
break 2;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t35;
$l8 = ($l16 - $l13) - $l9;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t36;
$l13 = ($l17 - $l15) - $l9;
do {
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t37;
$t38 = (((int)(($l15 >= (0.0)))) === 0);
if ($t38) { break 1; }
$l12 = $l15;
$t39 = ($l15 != (0.0));
if ($t39) { break 1; }
$l12 = 0.0;
} while (false);
$l7 = 1;
do {
$l11 = $l9 + ($l11 + ($l17 + $l12));
$l9 = $l9 + ($l14 + $l16);
$t40 = F1377::run($l2, $l13, $l8, $l11, $l9);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
__copy($__bloodpdfEngineM, $l5, $l1, 312);
break 2;
} while (false);
do {
$t42 = F1378::run($l2, $l13, $l8, $l11, $l9);
$t43 = (($t42 & 1) === 0);
if ($t43) { break 1; }
do {
do {
$t44 = $l10;
if ($t44) { break 1; }
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t45;
$t46 = ($l7 < 14);
if ($t46) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t47;
$t48 = ($l18 === 0);
if ($t48) { break 1; }
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = __ltu64(((($l7 + 4294967282) & 0xFFFFFFFF)), $t49);
if ($t50) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 3;
} while (false);
$l19 = ($l1 + 144) & 0xFFFFFFFF;
__storeI64($l4 + 280, 0);
__storeI64($l4 + 288, 0);
__storeI64($l4 + 296, 0);
__storeI64($l4 + 272, 0);
$l20 = ($l1 + 120) & 0xFFFFFFFF;
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t52;
$l7 = (int)(($l21 < -6917529027641081856));
__storeI32($l4 + 256, ($l7) ? $l20 : $t51);
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, ($l7) ? (((($l21 >> 56) & 255)) & 31) : $t53);
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t54;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = F719::run(($l4 + 256) & 0xFFFFFFFF);
$l7 = $t55;
$t56 = ($l7 === 1114112);
if ($t56) { break 2; }
$t57 = F74::run(($l4 + 280) & 0xFFFFFFFF, 4, 2846310129);
__storeI32($t57, $l7);
continue 1;
}
} while (false);
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t58;
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t59;
$l7 = 0;
$l23 = 0;
F78::run(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1)), 0, 2846310129);
__storeI64($l4 + 240, 0);
__storeI32($l4 + 236, 0);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 248, $t60);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 232, $t61);
$l24 = (int)(($l22 === $l18));
$l25 = ($l24 & ((int)(($l9 != (0.0))))) & ((int)(($l8 > (0.0))));
$l26 = ($l1 + 168) & 0xFFFFFFFF;
$l9 = __fdiv($l8, (1000.0));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t62;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $l17 + $t63;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t64;
$l16 = $l15 + $l6;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t65;
$l10 = 0;
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t66;
$l29 = $l28;
$l30 = 0;
$l31 = $l18;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = $l23;
$t67 = ($l18 === $l21);
if ($t67) { break 2; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = !(($l21 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN));
if ($t69) { break 3; }
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t72 = __loadI3216U((($t71 + $l7) & 0xFFFFFFFF));
F1379::run(($l4 + 176) & 0xFFFFFFFF, $l3, $t70, $t72);
do {
if (($addr = $l4 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$t74 = ($t73 !== 1);
if ($t74) { break 1; }
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t75;
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t76;
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t77;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t78;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t79;
if (($addr = $l4 + 224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t80;
$t81 = F74::run(($l4 + 232) & 0xFFFFFFFF, 8, 2846310129);
__storeF64($t81, $l8);
do {
do {
$t82 = $l32 & 1;
if ($t82) { break 1; }
$t83 = (((int)(($l8 >= $l15))) === 0);
if ($t83) { break 2; }
$t84 = (((int)(($l8 <= $l16))) === 0);
if ($t84) { break 2; }
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t85;
$t86 = (((int)(($l12 >= $l17))) === 0);
if ($t86) { break 2; }
$t87 = (((int)(($l12 <= $l27))) === 0);
if ($t87) { break 2; }
$l31 = (($l31 === $l18)) ? $l21 : $l31;
$l30 = $l21;
break 2;
} while (false);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t89 = $l8 + ($l9 * $l6);
$l6 = $t88;
$t90 = F1378::run($l2, $t89, $l6 - ($l9 * $l12), $l8 + ($l9 * $l14), $l6 - ($l9 * $l13));
$l32 = $t90 & 1;
$l31 = ($l32) ? ((($l31 === $l18)) ? $l21 : $l31) : $l31;
$l30 = ($l32) ? $l21 : $l30;
} while (false);
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l8 + ($l9 * $l11)) + $t91;
do {
$l23 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t92 = !(($l23 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t92) { break 1; }
do {
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = !(($l21 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN));
if ($t94) { break 1; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t96 = __loadF64((($t95 + $l10) & 0xFFFFFFFF));
$l8 = $l8 + ($l9 * $t96);
} while (false);
$t97 = ($l25 === 0);
if ($t97) { break 1; }
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 !== 32);
if ($t99) { break 1; }
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l8 + $t100;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l29 = ($l29 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t101 === 0);
if ($t102) { break 1; }
$t103 = __loadI6432U($l4 + 232);
F85::run($t103);
} while (false);
do {
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 === 0);
if ($t105) { break 1; }
F85::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 8;
} while (false);
$t106 = F74::run(($l4 + 232) & 0xFFFFFFFF, 8, 2846310129);
__storeF64($t106, $l8);
do {
$t107 = ($l31 !== $l18);
if ($t107) { break 1; }
do {
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$t110 = __loadI6432U($l4 + 232);
F85::run($t110);
} while (false);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 === 0);
if ($t112) { break 7; }
F85::run($l28);
break 7;
} while (false);
$l23 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
do {
$t113 = ($l31 !== 0);
if ($t113) { break 1; }
$t114 = ($l23 !== $l18);
if ($t114) { break 1; }
do {
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$t117 = __loadI6432U($l4 + 232);
F85::run($t117);
} while (false);
do {
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 === 0);
if ($t119) { break 1; }
F85::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 8;
} while (false);
do {
$t120 = $l24;
if ($t120) { break 1; }
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t121;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t122) === 0);
if ($t123) { break 1; }
do {
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$t126 = __loadI6432U($l4 + 232);
F85::run($t126);
} while (false);
do {
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = ($t127 === 0);
if ($t128) { break 1; }
F85::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 8;
} while (false);
$l21 = (\is_int($v64 = $l23 - $l31) ? $v64 : __sub64($l23, $l31));
$t129 = (($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t129) { break 2; }
$l33 = 0;
$l2 = 0;
$l7 = 0;
$l34 = 0;
do {
$t130 = ($l21 === 0);
if ($t130) { break 1; }
F78::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, $l21, 0, 2846310129);
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t131;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t132;
} while (false);
__storeI64($l4 + 168, $l34);
__storeI64($l4 + 160, 0);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l7);
__storeI64($l4 + 128, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
do {
$t133 = ($l23 === $l31);
if ($t133) { break 1; }
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, $l21, 0, 2846310129);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t134;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t135;
} while (false);
__storeI64($l4 + 120, $l33);
__storeI64($l4 + 112, 0);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, $l2);
$l29 = ($l31 & 0xFFFFFFFF);
$l2 = ($l29 << (1 & 31)) & 0xFFFFFFFF;
$l7 = ($l29 << (3 & 31)) & 0xFFFFFFFF;
$l3 = ($l28 + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = $l31;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t136 = (($l30 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t136) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = (($l21 ^ \PHP_INT_MIN) < ($t137 ^ \PHP_INT_MIN));
if ($t138) { break 2; }
F48::run(1423155064, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 === 0);
if ($t140) { break 1; }
F85::run($l28);
} while (false);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t141;
$t142 = !(($l31 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t142) { break 8; }
if (($addr = $l4 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t143;
$t144 = __loadF64((($l2 + (($l29 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t144;
__storeF64($l1 + 216, $l8);
$t145 = !(($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t145) { break 9; }
$t146 = __loadF64((($l2 + (((($l23 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t146;
do {
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 === 0);
if ($t148) { break 1; }
F85::run($l2);
} while (false);
__storeF64($l1 + 256, $l9 - $l8);
do {
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l19);
F85::run($t151);
} while (false);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t152);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t153);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t154);
do {
if (($addr = $l1 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = ($t155 === 0);
if ($t156) { break 1; }
$t157 = __loadI6432U($l26);
F85::run($t157);
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t158);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t159);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t160);
$t161 = ($l22 !== $l18);
if ($t161) { break 3; }
if (($addr = $l4 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t162;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1029::run(($l4 + 8) & 0xFFFFFFFF, $l7, $t163);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t164;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t165;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t166;
do {
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t168 = ($t167 === 0);
if ($t168) { break 1; }
F85::run($l7);
} while (false);
do {
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t170 = ($t169 < 1);
if ($t170) { break 1; }
F64::run($l20);
} while (false);
__storeI64($l1 + 136, $l21);
__storeI64($l1 + 128, $l18);
__storeI32($l1 + 124, 0);
__storeI32($l1 + 120, $l2);
break 4;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t172 = __loadI3216U((($t171 + $l2) & 0xFFFFFFFF));
$l10 = $t172;
$t173 = F74::run(($l4 + 152) & 0xFFFFFFFF, 2, 2846310129);
__storeI3216($t173, $l10);
do {
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = !(($l21 ^ \PHP_INT_MIN) < ($t174 ^ \PHP_INT_MIN));
if ($t175) { break 1; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t177 = __loadF64((($t176 + $l7) & 0xFFFFFFFF));
$l8 = $t177;
$t178 = F74::run(($l4 + 128) & 0xFFFFFFFF, 8, 2846310129);
__storeF64($t178, $l8);
} while (false);
do {
$t179 = ($l22 !== $l18);
if ($t179) { break 1; }
$t180 = !(($l21 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t180) { break 7; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t181;
$t182 = F74::run(($l4 + 104) & 0xFFFFFFFF, 4, 2846310129);
__storeI32($t182, $l10);
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t184 = ($t183 === 0);
if ($t184) { break 1; }
$t185 = __loadI6432U($l4 + 104);
F85::run($t185);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 7;
} while (false);
F48::run(1423155064, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1423155064, 314);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1423155064, 358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1423155064, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1423155064, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F125::run($l1);
$l7 = 0;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 304) & 0xFFFFFFFF;
}
}
