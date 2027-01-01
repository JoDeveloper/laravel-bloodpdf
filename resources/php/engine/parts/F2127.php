<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2127 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l7 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $l2;
$t1 = !(($l9 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((((($t2 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l8 = $t3;
} while (false);
$l10 = ($l0 + 1472) & 0xFFFFFFFF;
$l11 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l9 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI32((($t6 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t7;
} while (false);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t8;
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t9;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t11;
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t12;
F471::run(($l7 + 72) & 0xFFFFFFFF, $l10, $l8);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
__storeI64($l7 + 888, $l9);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t14;
__storeI64($l7 + 880, $l17);
if (($addr = $l7 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t15;
__storeI32($l7 + 876, $l18);
if (($addr = $l7 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t16;
__storeI32($l7 + 872, $l19);
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = !(($l11 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t20;
$t21 = $l20;
if ($t21) { break 1; }
$l21 = 1;
$t22 = F1622::run(($l7 + 872) & 0xFFFFFFFF);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 4; }
break 5;
} while (false);
F1264::run(($l7 + 48) & 0xFFFFFFFF, ($l7 + 872) & 0xFFFFFFFF, $l20, ($l10 + 2312) & 0xFFFFFFFF);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t24;
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t25;
if (($addr = $l7 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t26;
if (($addr = $l7 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t27;
if (($addr = $l7 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 > 0);
if ($t29) { break 2; }
break 3;
} while (false);
F48::run(1616281702, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l7 + 872) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 864, $l9);
__storeI64($l7 + 856, $l17);
__storeI32($l7 + 852, $l18);
__storeI32($l7 + 848, $l19);
if (($addr = $l10 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1351::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 848) & 0xFFFFFFFF, $t30, $t31);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t32;
__storeI64($l7 + 520, $l22);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 512, $t33);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 504, $t34);
do {
if (($addr = $l7 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l7 + 848) & 0xFFFFFFFF);
if (($addr = $l7 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t37;
} while (false);
F65::run($l7, ($l7 + 504) & 0xFFFFFFFF);
$l21 = 0;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t38;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t39;
if (($addr = $l7 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t40;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t41;
$t42 = ($l22 < 1);
if ($t42) { break 1; }
F64::run(($l7 + 504) & 0xFFFFFFFF);
} while (false);
$l23 = ($l3 + 64) & 0xFFFFFFFF;
$l20 = ($l3 + 32) & 0xFFFFFFFF;
__storeI32($l7 + 828, $l18);
__storeI32($l7 + 824, $l19);
__storeI64($l7 + 840, $l9);
__storeI64($l7 + 832, $l17);
$t43 = __loadI328U((($l10 + 3035) & 0xFFFFFFFF));
$l19 = $t43;
do {
do {
do {
do {
do {
$t44 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l17) !== 0);
if ($t44) { break 1; }
$l18 = ((($l7 + 408) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l8 = ((($l7 + 408) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
do {
$t45 = ($l9 < 1);
if ($t45) { break 1; }
F64::run(($l7 + 824) & 0xFFFFFFFF);
} while (false);
$t46 = F955::run((int)((($l19 & 255) === 14)), $l10, 0.0, $l15, $l4, $l3, $l20);
$l15 = $t46;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 24, $t47);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t48);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t49);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t50);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t51);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t52);
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t53);
if (($addr = $l20 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 24, $t54);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 408, $t55);
if (($addr = $l23 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 416, $t56);
if (($addr = $l23 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 424, $t57);
if (($addr = $l23 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 432, $t58);
$t59 = F1189::run($l0, ($l7 + 408) & 0xFFFFFFFF);
$l3 = $t59;
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 0);
__storeF64($l7 + 400, $l12 + $l15);
__storeF64($l7 + 392, $l16);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 232, 0);
__storeI64($l7 + 240, 0);
F145::run(($l7 + 720) & 0xFFFFFFFF, 0, ($l7 + 376) & 0xFFFFFFFF, $l11, $l3, 0, 0, ($l7 + 224) & 0xFFFFFFFF);
$l3 = ($l7 + 720) & 0xFFFFFFFF;
break 2;
} while (false);
F1808::run(($l7 + 696) & 0xFFFFFFFF, $l0, $l1, $l11);
if (($addr = $l7 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t60;
do {
if (($addr = $l7 + 716) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$t62 = $l21 & $t61;
if ($t62) { break 1; }
$t63 = F1371::run($l1, $l18, ($l7 + 824) & 0xFFFFFFFF);
$t64 = $t63 & 1;
if ($t64) { break 1; }
$t65 = ($l9 < 1);
if ($t65) { break 4; }
F64::run(($l7 + 824) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l7 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t66;
if (($addr = $l7 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t67;
$t68 = F1809::run($l10);
$l26 = $t68;
if (($addr = $l10 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 692, $t69);
if (($addr = $l0 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 680, $t70);
if (($addr = $l0 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 672, $t71);
if (($addr = $l0 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 664, $t72);
if (($addr = $l0 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 656, $t73);
if (($addr = $l0 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 648, $t74);
if (($addr = $l0 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 640, $t75);
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 632, $t76);
$l21 = ($l0 + 1752) & 0xFFFFFFFF;
if (($addr = $l10 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t77;
if (($addr = $l10 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$t82 = F126::run($l1, $l21, $l18, ($l7 + 824) & 0xFFFFFFFF, $l27, ($l7 + 692) & 0xFFFFFFFF, $l14, $l13 + $l25, $t78, 0.0, 1, $t79, $t80, $t81);
$l28 = $t82;
do {
$t83 = ($l9 < 1);
if ($t83) { break 1; }
F64::run(($l7 + 824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t85 = F1265::run($l1, $l18, $t84);
$l29 = $t85;
if (($addr = $l10 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t88 = F1347::run($l1, $l18, $t86, $t87);
$l13 = $t88;
do {
do {
$t89 = $l29 & 1;
if ($t89) { break 1; }
$t90 = ($l13 == (0.0));
if ($t90) { break 2; }
} while (false);
F128::run($l21, $l28, $l29, $l13);
} while (false);
$l9 = $l28;
$t91 = F131::run($l21, $l9);
$l13 = $t91;
do {
if (($addr = $l10 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t92;
$t93 = F955::run((int)((($l19 & 255) === 14)), $l10, ($l18) ? $l13 : $l24, $l15, $l4, $l3, $l20);
$l4 = $t93;
$t94 = (((int)(($l13 > ((($l18) ? $l4 : $l15) + (0.01))))) === 0);
if ($t94) { break 1; }
if (($addr = $l10 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = ($t95 === 1);
if ($t96) { break 1; }
F457::run($l21, ($l7 + 632) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
$t97 = ($l18 === 0);
if ($t97) { break 1; }
$l14 = 0.0;
if (($addr = $l10 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$l15 = (($t98 === 1)) ? ($l15 - $l24) : (0.0);
do {
$l18 = $l26 & 255;
$t99 = ((1 << ($l18 & 31)) & 0xFFFFFFFF) & 25;
if ($t99) { break 1; }
do {
$t100 = ((1 << ($l18 & 31)) & 0xFFFFFFFF) & 36;
if ($t100) { break 1; }
$l14 = (($l4 > $l13)) ? ((($l4 - $l13) * (0.5)) + (0.0)) : (0.0);
break 2;
} while (false);
$l14 = (($l4 > $l13)) ? (($l4 - $l13) + (0.0)) : (0.0);
} while (false);
F627::run($l21, $l9, ($l24 + $l15) - $l25, ($l27 + $l14) - $l25);
break 2;
} while (false);
$t101 = (($l26 & 255) === 0);
if ($t101) { break 1; }
$t102 = F1288::run($l14, $l15, $l13, $l26);
$l15 = $t102;
$t103 = ($l15 == $l14);
if ($t103) { break 1; }
F627::run($l21, $l9, $l15 - $l14, 0.0);
} while (false);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = !(($l8 ^ \PHP_INT_MIN) < ($t104 ^ \PHP_INT_MIN));
if ($t105) { break 2; }
$l18 = ((($l7 + 280) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l29 = ((($l7 + 280) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t107 = __loadI32((((($t106 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F105::run($l21, $l28, $t107);
do {
$t108 = (($l19 & 255) !== 14);
if ($t108) { break 1; }
$t109 = (((int)(($l4 > $l24))) === 0);
if ($t109) { break 1; }
$l15 = $l4 - $l24;
do {
do {
if (($addr = $l10 + 3058) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = ($t110 + 4294967293) & 0xFFFFFFFF;
if ($t111 === 0) { break 1; } elseif ($t111 === 1) { break 2; } else { break 3; }
} while (false);
$l15 = $l15 * (0.5);
} while (false);
$t112 = (((int)(($l15 > (0.0)))) === 0);
if ($t112) { break 1; }
F627::run($l21, $l9, 0.0, $l15);
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 24, $t113);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 16, $t114);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 8, $t115);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29, $t116);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t117);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t118);
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t119);
if (($addr = $l20 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 24, $t120);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 280, $t121);
if (($addr = $l23 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 288, $t122);
if (($addr = $l23 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 296, $t123);
if (($addr = $l23 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 304, $t124);
$t125 = F1189::run($l0, ($l7 + 280) & 0xFFFFFFFF);
$l3 = $t125;
__storeI64($l7 + 256, 0);
__storeI64($l7 + 248, 0);
__storeF64($l7 + 272, $l12 + $l4);
__storeF64($l7 + 264, $l16);
__storeI64($l7 + 200, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 216, 0);
F145::run(($l7 + 528) & 0xFFFFFFFF, 0, ($l7 + 248) & 0xFFFFFFFF, $l11, $l3, $l28, 1, ($l7 + 200) & 0xFFFFFFFF);
$l3 = ($l7 + 528) & 0xFFFFFFFF;
} while (false);
F872::run($l0, $l3, $l2, $l5);
F961::run($l0, $l1, $l3);
__copy($__bloodpdfEngineM, ($l7 + 96) & 0xFFFFFFFF, $l3, 104);
F113::run($l6, ($l7 + 96) & 0xFFFFFFFF);
$l0 = 1;
break 3;
} while (false);
F48::run(1616281702, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 896) & 0xFFFFFFFF;
return $l0;
}
}
