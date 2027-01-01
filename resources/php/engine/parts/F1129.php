<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1129 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
if (($addr = $l1 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l8 = ($l1 + 2144) & 0xFFFFFFFF;
$l9 = ($l1 + 1304) & 0xFFFFFFFF;
if (($addr = $l1 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t6 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t8;
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t9;
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t11 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
$l15 = $l4 ^ 1;
$t12 = $l15 & 1;
if ($t12) { break 1; }
if (($addr = $l1 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t13;
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t14;
$l18 = 0;
break 2;
} while (false);
if (($addr = $l1 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t15;
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t16;
$t17 = F615::run($l2, $l9, (($l17 === 0)) ? 1298688 : $l16, $l17);
$l18 = $t17;
} while (false);
$l14 = $l11 + $l14;
$l19 = (($l17 === 0)) ? 1298688 : $l16;
$t18 = F405::run($l2, $l9, $l8, $l19, $l17);
$l20 = $t18;
if (($addr = $l10 + 3085) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t19;
F410::run(($l5 + 80) & 0xFFFFFFFF, $l2, $l8, $l19, $l17);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t20;
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t21;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t22;
do {
$l4 = $l4 & 1;
$t23 = $l4;
if ($t23) { break 1; }
do {
if (($addr = $l10 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t24;
$t25 = F416::run($l8);
$t26 = (($t25 & 1) === 0);
if ($t26) { break 1; }
F568::run($l1, $l8);
} while (false);
$t27 = (((int)(($l14 > (0.0)))) === 0);
if ($t27) { break 1; }
$t28 = F414::run($l1);
$t29 = (((int)(($l14 > $t28))) === 0);
if ($t29) { break 1; }
if (($addr = $l1 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = $t30 & 1;
if ($t31) { break 1; }
F417::run($l1);
} while (false);
if (($addr = $l1 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t32;
if (($addr = $l1 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t33;
$t34 = F408::run($l1);
F409::run($l1, $l2, $l8, $l24 + $t34);
do {
do {
$t35 = ($l4 === 0);
if ($t35) { break 1; }
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t36;
if (($addr = $l1 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t37;
if (($addr = $l1 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t38;
$l28 = 0;
break 2;
} while (false);
do {
do {
do {
if (($addr = $l10 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = $t39;
if ($t40) { break 1; }
$t41 = F168::run($l10);
$t42 = $t41 & 1;
if ($t42) { break 1; }
if (($addr = $l10 + 3046) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = $t43;
if ($t44) { break 1; }
if (($addr = $l10 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 !== 1);
if ($t46) { break 2; }
} while (false);
$l4 = ($l1 + 3184) & 0xFFFFFFFF;
$l19 = ($l1 + 3176) & 0xFFFFFFFF;
$l29 = ($l1 + 3216) & 0xFFFFFFFF;
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t47;
if (($addr = $l1 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t48;
if (($addr = $l1 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t49;
break 2;
} while (false);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t50;
if (($addr = $l1 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t51;
if (($addr = $l1 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t52;
$l28 = 0;
if (($addr = $l10 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 1);
if ($t54) { break 2; }
$l4 = ($l1 + 3184) & 0xFFFFFFFF;
$l19 = ($l1 + 3176) & 0xFFFFFFFF;
$l29 = ($l1 + 3216) & 0xFFFFFFFF;
} while (false);
__storeI32($l29, $l8);
__storeF64($l19, $l11 + $l24);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4, $l11 + $t55);
$l28 = 1;
} while (false);
if (($addr = $l1 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = !(($l8 ^ \PHP_INT_MIN) < ($t56 ^ \PHP_INT_MIN));
if ($t57) { break 3; }
if (($addr = $l1 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t59 = __loadI64((((($t58 + ((($l8 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l30 = $t59;
do {
do {
$l4 = $l18 | $l20;
$t60 = (($l4 & 1) === 0);
if ($t60) { break 1; }
F599::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l8);
break 2;
} while (false);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 0);
} while (false);
if (($addr = $l1 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t61;
if (($addr = $l1 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t62;
if (($addr = $l1 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t63;
$l19 = 0;
do {
if (($addr = $l1 + 3259) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = ((($l4 & $t64) & 1) === 0);
if ($t65) { break 1; }
$t66 = $l20;
if ($t66) { break 1; }
if (($addr = $l1 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t68;
$t69 = F616::run($l2, $l9, (($l17 === 0)) ? 1298688 : $t67, $l17);
$l19 = $t69 ^ 1;
} while (false);
do {
$l32 = $l4 & ($l19 ^ 1);
$t70 = (($l32 & 1) === 0);
if ($t70) { break 1; }
$l9 = ($l20 + 1) & 0xFFFFFFFF;
$t71 = ($l9 === 0);
if ($t71) { break 5; }
__storeI32($l1 + 3232, $l9);
} while (false);
$l33 = 0.0;
do {
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t72;
$t73 = ($l9 === 4294967295);
if ($t73) { break 1; }
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = !(($l9 ^ \PHP_INT_MIN) < ($t74 ^ \PHP_INT_MIN));
if ($t75) { break 1; }
if (($addr = $l1 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t77 = __loadF64((((($t76 + ((($l9 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF));
$l33 = $t77;
} while (false);
$l12 = $l13 + $l12;
$l18 = $l18 & 1;
$t78 = __loadI328U((($l10 + 1464) & 0xFFFFFFFF));
$l20 = (int)(($t78 === 0));
if (($addr = $l2 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t79;
if (($addr = $l2 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t80;
do {
$t81 = (($l19 & 1) === 0);
if ($t81) { break 1; }
$l10 = 0;
$l35 = 0;
do {
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t82;
$t83 = ($l17 === 0);
if ($t83) { break 1; }
F78::run(($l5 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l17, 0, 3297096485);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t84;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t85;
} while (false);
__storeI64($l5 + 48, $l35);
__storeI64($l5 + 40, 0);
__storeI32($l5 + 36, 0);
__storeI32($l5 + 32, $l10);
if (($addr = $l5 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t86;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l17 === 0);
if ($t87) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t88;
$t89 = F74::run(($l5 + 32) & 0xFFFFFFFF, 8, 3297096485);
__storeI64($t89, $l35);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t90 = F280::run(($l1 + 3000) & 0xFFFFFFFF, 240, 3297096485);
$l10 = $t90;
__storeI64($l10 + 32, 0);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 48, 0);
__storeI328($l10 + 103, $l29);
__storeI328($l10 + 102, $l34);
__storeI3216($l10 + 100, 0);
__storeI32($l10 + 96, 0);
__storeI32($l10 + 92, $l9);
__storeI32($l10 + 88, $l6);
__storeI32($l10 + 84, $l7);
__storeI32($l10 + 80, 0);
__storeI64($l10 + 72, -4167731427214848790);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 56, -4167731427214848790);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 24, $t91);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t92);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t93);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t94);
__storeF64($l10 + 160, $l3);
__storeI32($l10 + 224, $l8);
__storeF64($l10 + 168, $l24);
__storeI64($l10 + 176, $l30);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 128, $t95);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 120, $t96);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 112, $t97);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 104, $t98);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 136, $t99);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 144, $t100);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 152, $t101);
__storeI328($l10 + 233, $l16);
__storeI328($l10 + 232, $l18);
__storeF64($l10 + 192, $l12);
__storeF64($l10 + 184, $l14);
__storeF64($l10 + 200, $l33);
__storeI328($l10 + 234, $l20);
__storeF64($l10 + 208, $l31);
__storeF64($l10 + 216, $l11);
__storeI32($l10 + 228, 0);
if (($addr = $l1 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3008, (\is_int($v64 = $t102 + 1) ? $v64 : __add64($t102, 1)));
} while (false);
do {
$t103 = (($l16 & 1) === 0);
if ($t103) { break 1; }
__storeF64($l1 + 3160, $l12 + $l11);
__storeF64($l1 + 3152, $l14 + $l31);
} while (false);
do {
$t104 = ((($l4 | $l15) & 1) === 0);
if ($t104) { break 1; }
if (($addr = $l1 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l1 + 3144, $l14 + $t105);
$t106 = (((int)(($l14 > (0.0)))) === 0);
if ($t106) { break 1; }
__storeI328($l1 + 3254, 0);
} while (false);
do {
if (($addr = $l2 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F617::run($l1, $l2, $l3, $l24, $l14);
} while (false);
__storeI64($l0 + 128, 0);
__storeI64($l0 + 136, 0);
__storeI64($l0 + 144, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
__storeF64($l0 + 168, $l22);
__storeF64($l0 + 152, $l3);
__storeI328($l0 + 103, $l29);
__storeI328($l0 + 102, $l34);
__storeI3216($l0 + 100, 0);
__storeI32($l0 + 96, 0);
__storeI32($l0 + 92, $l9);
__storeI32($l0 + 88, $l6);
__storeI32($l0 + 84, $l7);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, -4167731427214848790);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t109);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t110);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t111);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t112);
$l3 = $l23 - $l21;
__storeF64($l0 + 160, $l3);
if (($addr = $l1 + 3252) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 256, (($l4 | $l16) | ($l15 & $t113)) & 1);
__storeI64($l0 + 184, $l30);
__storeF64($l0 + 176, $l24);
__storeI32($l0 + 248, $l8);
__storeI328($l0 + 258, $l16);
__storeI328($l0 + 257, $l18);
__storeF64($l0 + 200, $l12);
__storeF64($l0 + 192, $l14);
__storeI328($l0 + 259, $l20);
__storeF64($l0 + 208, $l33);
__storeI328($l0 + 263, $l28);
__storeI328($l0 + 262, $l32 & 1);
__storeI328($l0 + 261, $l19 & 1);
__storeF64($l0 + 224, $l11);
__storeF64($l0 + 216, $l31);
__storeI328($l0 + 260, $l4 & 1);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 120, $t114);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 112, $t115);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 104, $t116);
__storeF64($l0 + 232, $l26);
__storeI32($l0 + 252, $l27);
__storeF64($l0 + 240, $l25);
__storeF64($l0 + 264, $l3);
__storeF64($l0 + 272, $l22);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1648548242, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1648548242, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1648548242, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1648548242, 230);
throw new \RuntimeException('wasm trap: unreachable');
}
}
