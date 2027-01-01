<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F596 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = F772::run($t0, $t1, $l4, $l5, $l7, $l8);
$l11 = $t2;
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
F145::run(($l10 + 336) & 0xFFFFFFFF, $t3, $l2, ($l11 & 0xFFFFFFFF), (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF), 0, 0, $l6);
if (($addr = $l1 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 416, $t4);
if (($addr = $l10 + 439) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l10 + 439, $t5 | ($t6 & 94));
F146::run(($l10 + 336) & 0xFFFFFFFF, $l3, $l8, $l9);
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
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$t8 = ($l7 === 4294967295);
if ($t8) { break 1; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $l7;
$t10 = !(($l12 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t11 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
if (($addr = $l8 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
$t14 = __loadI64((($l8 + 512) & 0xFFFFFFFF));
$l15 = $t14;
if (($addr = $l8 + 672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t15;
if (($addr = $l8 + 668) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t16;
if (($addr = $l8 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t18;
$t19 = $l18;
if ($t19) { break 1; }
$t20 = __loadI64((($l8 + 200) & 0xFFFFFFFF));
$t21 = (($l15 | (($l13 | $t20) | $l14)) !== 0);
if ($t21) { break 1; }
$t22 = ($l3 !== 2294967296);
if ($t22) { break 1; }
$t23 = ($l16 <= $l17);
if ($t23) { break 2; }
} while (false);
$t24 = F147::run(($l10 + 336) & 0xFFFFFFFF, $l9);
$l19 = $t24;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
$t26 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t26) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t27;
$l8 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t28 = __loadI64((($l8 + 192) & 0xFFFFFFFF));
__storeI64($l10 + 184, $t28);
$t29 = __loadI64((($l8 + 200) & 0xFFFFFFFF));
__storeI64($l10 + 192, $t29);
$t30 = __loadI64((($l8 + 208) & 0xFFFFFFFF));
__storeI64($l10 + 200, $t30);
F773::run(($l10 + 184) & 0xFFFFFFFF);
$t31 = !(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t31) { break 3; }
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 !== 0);
if ($t33) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l11);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l6);
F148::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t35;
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t36);
__storeI64($l9 + 8, $l11);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l6);
} while (false);
$l20 = ($l19 & 0xFFFFFFFF);
$l8 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = ($l8 + 192) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($l8 + 200) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = ($l8 + 208) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F495::run($t37, $t38, $t39);
if (($addr = $l10 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23, $t40);
if (($addr = $l10 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t41);
if (($addr = $l10 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t42);
$l22 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t43 = __loadI64((($l22 + 216) & 0xFFFFFFFF));
__storeI64($l10 + 160, $t43);
$t44 = __loadI64((($l22 + 224) & 0xFFFFFFFF));
__storeI64($l10 + 168, $t44);
$t45 = __loadI64((($l22 + 232) & 0xFFFFFFFF));
__storeI64($l10 + 176, $t45);
$l21 = ($l8 + 216) & 0xFFFFFFFF;
F500::run(($l10 + 160) & 0xFFFFFFFF);
do {
$t46 = __loadI64((($l8 + 232) & 0xFFFFFFFF));
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = __loadI6432U($l21);
F85::run($t48);
} while (false);
if (($addr = $l10 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t49);
if (($addr = $l10 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t50);
if (($addr = $l10 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t51);
__storeI32((($l8 + 672) & 0xFFFFFFFF), $l16);
__storeI32((($l8 + 668) & 0xFFFFFFFF), $l17);
__storeI32((($l8 + 656) & 0xFFFFFFFF), $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t52;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t53;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t54 - $t55;
do {
$t56 = ($l18 === 0);
if ($t56) { break 1; }
if (($addr = $l22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 232) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF, 104);
F774::run(($l10 + 232) & 0xFFFFFFFF);
do {
$t59 = ($l26 == (0.0));
if ($t59) { break 1; }
do {
do {
if (($addr = $l10 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t60;
$t61 = (((int)(($l11 === 0))) === 0);
if ($t61) { break 1; }
$l1 = 1298688;
break 2;
} while (false);
if (($addr = $l10 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t62;
if (($addr = $l10 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 !== 0);
if ($t64) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l11);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l1);
F775::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
__storeI32($l10 + 236, 0);
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 248, $t65);
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 240, $t66);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t67;
__storeI32($l10 + 232, $l1);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l11 === 0);
if ($t68) { break 2; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l1, $l26 + $t69);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t70 = $l4 & 1;
if ($t70) { break 1; }
do {
do {
if (($addr = $l10 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t71;
$t72 = (((int)(($l11 === 0))) === 0);
if ($t72) { break 1; }
$l1 = 1298688;
break 2;
} while (false);
if (($addr = $l10 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t73;
if (($addr = $l10 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l11);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l1);
F776::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11);
__storeI32($l10 + 260, 0);
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 272, $t76);
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 264, $t77);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t78;
__storeI32($l10 + 256, $l1);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l11 === 0);
if ($t79) { break 2; }
__storeI64($l1 + 7, 0);
__storeI64($l1, 0);
__storeI32((($l1 + 16) & 0xFFFFFFFF), 4294967295);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t80 = $l5 & 1;
if ($t80) { break 1; }
do {
do {
if (($addr = $l10 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t81;
$t82 = (((int)(($l11 === 0))) === 0);
if ($t82) { break 1; }
$l1 = 1298688;
break 2;
} while (false);
if (($addr = $l10 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t83;
if (($addr = $l10 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 !== 0);
if ($t85) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l11);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l1);
F776::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11);
__storeI32($l10 + 284, 0);
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 296, $t86);
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 288, $t87);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t88;
__storeI32($l10 + 280, $l1);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t89 = ($l11 === 0);
if ($t89) { break 2; }
__storeI64($l1 + 7, 0);
__storeI64($l1, 0);
__storeI32((($l1 + 16) & 0xFFFFFFFF), 4294967295);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 56) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, 104);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t90;
$t91 = !(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t91) { break 5; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t92;
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = ($t93 !== 0);
if ($t94) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l11);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l6);
F148::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t95;
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t96;
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t97);
__storeI64($l9 + 8, $l11);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l6);
} while (false);
do {
$l1 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$t99 = ($t98 !== 1);
if ($t99) { break 1; }
F766::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l10 + 49) & 0xFFFFFFFF, 111);
} while (false);
$l24 = $l25 - $l24;
do {
$t100 = ($l15 === 0);
if ($t100) { break 1; }
$t101 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t101) { break 6; }
$l1 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t102 = __loadI64((($l1 + 520) & 0xFFFFFFFF));
__storeI64($l10 + 224, $t102);
$t103 = __loadI64((($l1 + 512) & 0xFFFFFFFF));
__storeI64($l10 + 216, $t103);
$t104 = __loadI64((($l1 + 504) & 0xFFFFFFFF));
__storeI64($l10 + 208, $t104);
F777::run(($l10 + 208) & 0xFFFFFFFF);
do {
do {
$t105 = ($l26 != (0.0));
if ($t105) { break 1; }
$t106 = ($l24 == (0.0));
if ($t106) { break 2; }
} while (false);
do {
do {
if (($addr = $l10 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t107;
$t108 = (((int)(($l11 === 0))) === 0);
if ($t108) { break 1; }
$l1 = 1298688;
break 2;
} while (false);
if (($addr = $l10 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t109;
if (($addr = $l10 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t111 = ($t110 !== 0);
if ($t111) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l11);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l1);
F778::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
__storeI32($l10 + 212, 0);
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 224, $t112);
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 216, $t113);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t114;
__storeI32($l10 + 208, $l1);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t115 = ($l11 === 0);
if ($t115) { break 2; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l1, $l26 + $t116);
$l8 = ($l1 + 8) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8, $l24 + $t117);
$l8 = ($l1 + 32) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8, $l26 + $t118);
$l8 = ($l1 + 40) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8, $l24 + $t119);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t120;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t121;
} while (false);
$t122 = !(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t122) { break 7; }
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 !== 0);
if ($t124) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l11);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l6);
F148::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t125;
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t126;
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t127);
__storeI64($l9 + 8, $l11);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l6);
} while (false);
$l8 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = ($l8 + 504) & 0xFFFFFFFF;
do {
$t128 = __loadI64((($l8 + 520) & 0xFFFFFFFF));
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$t130 = __loadI6432U($l1);
F85::run($t130);
} while (false);
if (($addr = $l10 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t131;
if (($addr = $l10 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t132;
if (($addr = $l10 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t133);
__storeI64($l1 + 8, $l15);
__storeI64($l1, $l11);
} while (false);
do {
$t134 = ($l13 === 0);
if ($t134) { break 1; }
$l1 = 0;
$l11 = 0;
F78::run(($l10 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 3280677989);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t135;
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t136;
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t137;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t138;
$l5 = ($l4 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = ($l5 + 464) & 0xFFFFFFFF;
$l5 = ($l5 + 456) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t139 = ($l13 === $l11);
if ($t139) { break 2; }
$t140 = !(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t140) { break 10; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = !(($l11 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN));
if ($t142) { break 11; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t144 = __loadF64((($t143 + $l1) & 0xFFFFFFFF));
__storeF64((($l8 + $l1) & 0xFFFFFFFF), $l26 + $t144);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t145 = !(($l19 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t145) { break 10; }
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ($t146 !== 0);
if ($t147) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l15);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l4);
F148::run(($l10 + 440) & 0xFFFFFFFF, $l15, $l15, 3280677989);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t148;
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t149;
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t150);
__storeI64($l9 + 8, $l11);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l4);
} while (false);
do {
$l1 = ($l4 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = ($l1 + 472) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 === 0);
if ($t152) { break 1; }
$t153 = __loadI6432U((($l1 + 456) & 0xFFFFFFFF));
F85::run($t153);
} while (false);
__storeI64($l2, $l27);
__storeI64((($l1 + 464) & 0xFFFFFFFF), $l13);
__storeI32((($l1 + 460) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 456) & 0xFFFFFFFF), $l8);
} while (false);
$t154 = ($l14 === 0);
if ($t154) { break 1; }
$l1 = 0;
$l11 = 0;
F78::run($l10, 0, 0, 0, 24, $l14, 0, 3280677989);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t155;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t156;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t157;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t158;
$l8 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l8 + 488) & 0xFFFFFFFF;
$l4 = ($l8 + 480) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t159 = ($l14 === $l11);
if ($t159) { break 2; }
$t160 = !(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t160) { break 12; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t162 = !(($l11 ^ \PHP_INT_MIN) < ($t161 ^ \PHP_INT_MIN));
if ($t162) { break 13; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t163 + $l1) & 0xFFFFFFFF;
$t164 = __loadF64((($l8 + 8) & 0xFFFFFFFF));
$l25 = $t164;
$t165 = __loadF64((($l8 + 16) & 0xFFFFFFFF));
$l28 = $t165;
$l7 = ($l2 + $l1) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7, $l26 + $t166);
__storeF64((($l7 + 16) & 0xFFFFFFFF), $l24 + $l28);
__storeF64((($l7 + 8) & 0xFFFFFFFF), $l24 + $l25);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t167 = !(($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t167) { break 12; }
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 !== 0);
if ($t169) { break 1; }
__storeI64($l10 + 456, 0);
__storeI64($l10 + 448, $l13);
__storeI32($l10 + 444, 0);
__storeI32($l10 + 440, $l6);
F148::run(($l10 + 440) & 0xFFFFFFFF, $l13, $l13, 3280677989);
if (($addr = $l10 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t170;
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t171;
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t172);
__storeI64($l9 + 8, $l11);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l6);
} while (false);
do {
$l1 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = ($l1 + 496) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 === 0);
if ($t174) { break 1; }
$t175 = __loadI6432U((($l1 + 480) & 0xFFFFFFFF));
F85::run($t175);
} while (false);
__storeI64($l9, $l15);
__storeI64((($l1 + 488) & 0xFFFFFFFF), $l14);
__storeI32((($l1 + 484) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 480) & 0xFFFFFFFF), $l2);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l10 + 336) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l10 + 464) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1640338994, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 241);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1640338994, 381);
throw new \RuntimeException('wasm trap: unreachable');
}
}
