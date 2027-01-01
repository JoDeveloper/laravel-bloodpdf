<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F115 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l15 = ($__bloodpdfEngineG0 - 3472) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t0;
$t1 = F116::run($l1, $l2, $l16);
$l17 = $t1;
$t2 = F117::run($l1, $l2, $l16);
$l18 = -$t2;
$l19 = 0.0;
do {
if (($addr = $l8 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t3;
$t4 = ($l20 !== 1);
if ($t4) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t5;
} while (false);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t6;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t14 = F118::run(((int)(($l2 > 13))) & ((int)(__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t7))), $l5, $l17, $l18, $t8, $t9, $t10, $t11, $t12, $t13, $l10);
$l22 = $t14;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $l22 + $t15;
$l24 = $l9 + $l19;
if (($addr = $l5 + 60) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t16;
if (($addr = $l8 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t17;
$l19 = \abs($l26);
do {
do {
do {
do {
do {
$t18 = ((\abs($l22)) > (0.001));
if ($t18) { break 1; }
$t19 = ($l19 > (0.001));
if ($t19) { break 1; }
$t20 = (($l25 & 255) === 0);
if ($t20) { break 2; }
} while (false);
$l27 = 1;
$t21 = (($l25 & 255) < 6);
if ($t21) { break 4; }
$t22 = ($l19 > (0.001));
if ($t22) { break 4; }
$t23 = (($l25 & 255) === 7);
if ($t23) { break 2; }
$l27 = 0;
break 4;
} while (false);
$t24 = __loadI328U((($l5 + 16) & 0xFFFFFFFF));
$t25 = ($t24 === 0);
if ($t25) { break 2; }
$l27 = 1;
break 3;
} while (false);
if (($addr = $l10 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t26;
break 2;
} while (false);
if (($addr = $l10 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t27 ^ 1;
} while (false);
$l19 = $l23 + $l26;
$l22 = $l24 + $l21;
do {
do {
do {
do {
do {
if (($addr = $l5 + 48) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l25 = $t28;
$t29 = ($l25 === 0);
if ($t29) { break 1; }
$l28 = $l2;
$l29 = (\is_int($v64 = $l28 + -14) ? $v64 : __add64($l28, -14));
$t30 = (($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t30) { break 3; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = !(($l29 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN));
if ($t32) { break 4; }
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t33;
F119::run(($l15 + 328) & 0xFFFFFFFF, $l3, 0);
$l4 = ($l4 + (__mul32((($l29 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
if (($addr = $l15 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t34;
do {
do {
if (($addr = $l15 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t36;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = __ltu64($t35, ((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t37));
if ($t38) { break 1; }
$t39 = F120::run($l4, $l25, $l30);
$l30 = $t39;
break 2;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t40;
__storeI64($l15 + 360, $l29);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 352, $t41);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 344, $t42);
do {
do {
$t43 = ($l29 > 0);
if ($t43) { break 1; }
$t44 = ($l29 !== -5764607523034234880);
if ($t44) { break 2; }
} while (false);
F73::run(($l15 + 344) & 0xFFFFFFFF);
if (($addr = $l15 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t45;
} while (false);
if (($addr = $l15 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 348) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = F121::run($l4, $t46, $t47, $t48, $l29);
$l31 = $t49;
do {
$t50 = ((($l30 + 4294840320) & 0xFFFFFFFF) > 2815);
if ($t50) { break 1; }
__storeI328($l4 + 1608, 1);
} while (false);
$t51 = F122::run($l4, $l25, $l31 | 1073741824, 65535);
$l30 = $t51;
} while (false);
$l4 = ($l15 + 136) & 0xFFFFFFFF;
$l31 = ($l15 + 184) & 0xFFFFFFFF;
$l23 = $l16;
do {
$t52 = ($l16 <= (0.0));
if ($t52) { break 1; }
$l23 = (__fdiv((\floor((($l16 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l27 = $l27 & 1;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t53;
$t54 = F123::run($l1, $l2, $l25, $l16, $l24);
$l16 = $t54;
F75::run($l15, 0, 0, 0, 2, 1076341059);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t55;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t56;
__storeI3216($l1, $l30);
__storeI64($l15 + 168, 1);
__storeI32($l15 + 164, 0);
__storeI64($l15 + 176, $l29);
__storeI32($l15 + 160, $l1);
__fill($__bloodpdfEngineM, ($l15 + 16) & 0xFFFFFFFF, 0, 120);
__fill($__bloodpdfEngineM, $l31, 0, 48);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t57);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t58);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t59);
if (($addr = $l5 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15 + 309, $t60);
do {
do {
if (($addr = $l15 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t61;
$t62 = ($l29 > 0);
if ($t62) { break 1; }
$t63 = ($l29 !== -5764607523034234880);
if ($t63) { break 2; }
} while (false);
F73::run($l4);
} while (false);
__storeI32($l15 + 300, 0);
__storeI32($l15 + 296, $l2);
__storeF64($l15 + 240, $l19);
__storeF64($l15 + 232, $l22);
__storeI328($l15 + 314, 1);
__storeF64($l15 + 272, $l16);
__storeI64($l15 + 264, 0);
__storeF64($l15 + 256, $l24);
__storeF64($l15 + 248, $l23);
__storeI32($l15 + 305, 0);
__storeI328($l15 + 304, 0);
__storeI64($l15 + 280, 0);
__storeI64($l15 + 288, 0);
__storeI32($l15 + 315, 0);
__storeI328($l15 + 319, 0);
__storeI328($l15 + 313, $l27);
if (($addr = $l5 + 63) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l15 + 320, $t64);
$t65 = F124::run(($l0 + 1752) & 0xFFFFFFFF, ($l15 + 16) & 0xFFFFFFFF);
$l25 = $t65;
F125::run(($l15 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$l30 = ($l0 + 1752) & 0xFFFFFFFF;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l5 + 58) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l5 + 63) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$t71 = F126::run($l1, $l30, $l2, $l3, $l16, ($l5 + 52) & 0xFFFFFFFF, $l22, $l19, $t66, $t67, $l27, $t68, $t69, $t70);
$l25 = $t71;
do {
if (($addr = $l10 + 73) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t72;
$t73 = ($l27 !== 1);
if ($t73) { break 1; }
F127::run($l30, $l25, $l3);
} while (false);
if (($addr = $l5 + 50) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t74;
do {
do {
if (($addr = $l5 + 62) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t75;
$t76 = $l31;
if ($t76) { break 1; }
$t77 = (($l3 & 65535) === 0);
if ($t77) { break 2; }
} while (false);
F128::run($l30, $l25, $l31, __fdiv(((float)__s32((__s16_32($l3 & 65535)))), (2000.0)));
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t78;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = (((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t79) === 0);
if ($t80) { break 1; }
$t81 = ($l2 < 14);
if ($t81) { break 1; }
$t82 = $l27;
if ($t82) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = !__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t83);
if ($t84) { break 1; }
F129::run($l30, $l25, $l4);
} while (false);
$l1 = ($l0 + 1752) & 0xFFFFFFFF;
if (($addr = $l8 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F105::run($l1, $l25, $t85);
do {
if (($addr = $l8 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t86;
$t87 = ($l2 === 4294967295);
if ($t87) { break 1; }
if (($addr = $l0 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t88;
$t89 = !(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t89) { break 1; }
if (($addr = $l0 + 3440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t90;
$t91 = __loadI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 208) & 0xFFFFFFFF));
$t92 = ($t91 !== 4294967295);
if ($t92) { break 1; }
do {
if (($addr = $l0 + 3456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = ($t93 !== 0);
if ($t94) { break 1; }
__storeI64($l15 + 360, 0);
__storeI64($l15 + 352, $l29);
__storeI32($l15 + 348, 0);
__storeI32($l15 + 344, $l4);
F130::run(($l15 + 344) & 0xFFFFFFFF, $l29, $l29, 451675573);
if (($addr = $l15 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t95;
if (($addr = $l15 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t96;
if (($addr = $l15 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3456, $t97);
__storeI64($l0 + 3448, $l29);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l4);
} while (false);
__storeI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 208) & 0xFFFFFFFF), $l25);
} while (false);
do {
if (($addr = $l8 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t98;
$t99 = ($l2 === 4294967295);
if ($t99) { break 1; }
if (($addr = $l0 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t100;
$t101 = !(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t101) { break 1; }
if (($addr = $l0 + 3440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t102;
$t103 = __loadI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 212) & 0xFFFFFFFF));
$t104 = ($t103 !== 4294967295);
if ($t104) { break 1; }
do {
if (($addr = $l0 + 3456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t106 = ($t105 !== 0);
if ($t106) { break 1; }
__storeI64($l15 + 360, 0);
__storeI64($l15 + 352, $l29);
__storeI32($l15 + 348, 0);
__storeI32($l15 + 344, $l4);
F130::run(($l15 + 344) & 0xFFFFFFFF, $l29, $l29, 451675573);
if (($addr = $l15 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t107;
if (($addr = $l15 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t108;
if (($addr = $l15 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3456, $t109);
__storeI64($l0 + 3448, $l29);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l4);
} while (false);
__storeI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 212) & 0xFFFFFFFF), $l25);
} while (false);
do {
$t110 = F131::run($l1, $l25);
$l16 = $t110;
$t111 = ($l16 > (0.0));
if ($t111) { break 1; }
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t112;
} while (false);
do {
do {
if (($addr = $l5 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
$t114 = ($t113 === 0);
if ($t114) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = (($l9 + $l16) + $t115) + $t116;
break 2;
} while (false);
$l2 = (($l12 === 0)) ? $l13 : (((($l11 + (__mul32((($l12 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF);
$l21 = $l9 + $l21;
do {
do {
$t117 = ($l20 === 0);
if ($t117) { break 1; }
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = ($l16 + $t120) + $t121;
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F132::run($l0, $l6, $l7, $l21, $l22, $l19, $l17, $l18, $t118, $t119, $l23, $l16, $l25, 1, $t122, $l2);
$l16 = $l23;
break 2;
} while (false);
do {
do {
do {
if (($addr = $l8 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t123;
$t124 = ($l5 !== 4294967295);
if ($t124) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t125;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t127 = (((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t126) !== 0);
if ($t127) { break 2; }
if (($addr = $l8 + 121) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t128 = \ord($__bloodpdfEngineM[$addr]);
$t129 = $t128;
if ($t129) { break 2; }
F133::run($l14, $l25);
break 4;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $l5;
$t131 = !(($l29 ^ \PHP_INT_MIN) < ($t130 ^ \PHP_INT_MIN));
if ($t131) { break 7; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t132 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t133 = F134::run($l8, 1000.0);
$t134 = $t133 & 1;
if ($t134) { break 1; }
if (($addr = $l8 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t135 = \ord($__bloodpdfEngineM[$addr]);
$t136 = ($t135 === 2);
if ($t136) { break 3; }
} while (false);
do {
if (($addr = $l0 + 3544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t137;
$t138 = (($l12 & 255) !== 1);
if ($t138) { break 1; }
$t139 = ($l5 !== ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF)));
if ($t139) { break 1; }
if (($addr = $l0 + 3552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t140;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l15 + 344) & 0xFFFFFFFF, $l8, 3128);
F135::run(($l15 + 344) & 0xFFFFFFFF);
__storeI32($l15 + 3368, 0);
__storeI328($l15 + 3379, 2);
do {
if (($addr = $l15 + 944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t141 = \ord($__bloodpdfEngineM[$addr]);
$t142 = ($t141 !== 1);
if ($t142) { break 1; }
F136::run(($l15 + 944) & 0xFFFFFFFF);
} while (false);
__storeI328($l15 + 944, 0);
do {
if (($addr = $l15 + 520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t143 = \ord($__bloodpdfEngineM[$addr]);
$t144 = ($t143 !== 1);
if ($t144) { break 1; }
F137::run(($l15 + 520) & 0xFFFFFFFF);
} while (false);
__storeI328($l15 + 520, 0);
do {
if (($addr = $l15 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = ($t145 < 1);
if ($t146) { break 1; }
F64::run(($l15 + 2848) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 2852, 0);
__storeI32($l15 + 2848, 1097352);
__storeI64($l15 + 2860, 0);
__storeI32($l15 + 2868, 0);
if (($addr = $l15 + 2872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F138::run($t147, $t148, $t149);
__storeI64($l15 + 2888, 0);
__storeI64($l15 + 2880, 0);
__storeI64($l15 + 2872, 0);
$l1 = ($l15 + 2128) & 0xFFFFFFFF;
do {
if (($addr = $l15 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 === 0);
if ($t151) { break 1; }
$t152 = __loadI6432U($l15 + 2128);
F85::run($t152);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI64($l15 + 3040, 0);
__storeI64($l15 + 3047, 0);
__storeI64($l15 + 3056, 0);
__storeI64($l15 + 3063, 0);
__storeI64($l15 + 3072, 0);
__storeI64($l15 + 3079, 0);
__storeI64($l15 + 3088, 0);
__storeI64($l15 + 3095, 0);
__fill($__bloodpdfEngineM, ($l15 + 1104) & 0xFFFFFFFF, 0, 64);
__storeI64($l15 + 2032, 0);
__storeI64($l15 + 1144, -4647714812233515008);
__storeI64($l15 + 1136, -4647714812233515008);
__storeI64($l15 + 2040, 0);
__storeI64($l15 + 2056, 0);
__storeI328($l15 + 2048, 1);
__storeI64($l15 + 2064, 0);
__storeI64($l15 + 2080, 0);
__storeI328($l15 + 2072, 1);
__storeI64($l15 + 2088, 0);
__storeI64($l15 + 2104, 0);
__storeI328($l15 + 2096, 1);
__storeI64($l15 + 2112, 0);
__storeI328($l15 + 2120, 1);
__storeI64($l15 + 1944, 0);
__storeI64($l15 + 1936, 0);
__storeI328($l15 + 1952, 1);
__storeI64($l15 + 1968, 0);
__storeI64($l15 + 1960, 0);
__storeI328($l15 + 1976, 1);
__storeI64($l15 + 1984, 0);
__storeI64($l15 + 1992, 0);
__storeI328($l15 + 2000, 1);
__storeI64($l15 + 2008, 0);
__storeI64($l15 + 2016, 0);
__storeI328($l15 + 2024, 1);
__storeI64($l15 + 3104, 0);
__storeI64($l15 + 3111, 0);
__storeI3216($l15 + 3382, 0);
__storeI328($l15 + 3384, 0);
do {
do {
if (($addr = $l8 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$t154 = $t153;
if ($t154) { break 1; }
if (($addr = $l8 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t155 = \ord($__bloodpdfEngineM[$addr]);
$t156 = $t155;
if ($t156) { break 1; }
if (($addr = $l8 + 3061) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t157 = \ord($__bloodpdfEngineM[$addr]);
$t158 = ($t157 !== 1);
if ($t158) { break 2; }
} while (false);
__storeI328($l15 + 3405, 0);
__storeI3216($l15 + 3403, 0);
__storeI32($l15 + 3332, $l5);
} while (false);
$t159 = F139::run($l0, ($l15 + 344) & 0xFFFFFFFF);
$l5 = $t159;
__storeI32($l0 + 3552, $l5);
__storeI64($l0 + 3544, ($l29 << (32 & 63)) | 1);
break 2;
} while (false);
if (($addr = $l0 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t160;
} while (false);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F132::run($l0, $l5, $l7, $l21, $l22, $l19, $l17, $l18, 0.0, 0.0, $l16, $l16, $l25, 1, $t161, $l2);
} while (false);
$l16 = $l9 + $l16;
} while (false);
$__bloodpdfEngineG0 = ($l15 + 3472) & 0xFFFFFFFF;
$s0 = $l16;
return $s0;
} while (false);
F45::run(538170529, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(538170529, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1022440117, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
