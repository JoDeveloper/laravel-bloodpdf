<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1800 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l10 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t2 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l12 + $t4;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
$l15 = 0.0;
do {
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t6;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t8;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l6 - ((($l16 + $t7) + $l17) + $t9);
$t10 = (((int)(($l18 >= (0.0)))) === 0);
if ($t10) { break 1; }
$l15 = $l18;
$t11 = ($l18 != (0.0));
if ($t11) { break 1; }
$l15 = 0.0;
} while (false);
$l13 = $l13 + $l14;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t12;
F471::run(($l10 + 72) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3);
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t13;
__storeI64($l10 + 568, $l19);
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t14;
__storeI64($l10 + 560, $l20);
if (($addr = $l10 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t15;
__storeI32($l10 + 556, $l21);
if (($addr = $l10 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t16;
__storeI32($l10 + 552, $l22);
do {
if (($addr = $l11 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t17;
$t18 = $l23;
if ($t18) { break 1; }
$l23 = 1;
$t19 = F1622::run(($l10 + 552) & 0xFFFFFFFF);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 4; }
break 5;
} while (false);
F1264::run(($l10 + 48) & 0xFFFFFFFF, ($l10 + 552) & 0xFFFFFFFF, $l23, ($l11 + 2312) & 0xFFFFFFFF);
$l23 = (int)(($l19 > 0));
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t21;
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t22;
if (($addr = $l10 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t23;
if (($addr = $l10 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t24;
$t25 = $l23;
if ($t25) { break 2; }
break 3;
} while (false);
F48::run(1401749451, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l10 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 536, $l20);
__storeI32($l10 + 532, $l21);
__storeI32($l10 + 528, $l22);
__storeI64($l10 + 544, $l19);
if (($addr = $l11 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1351::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 528) & 0xFFFFFFFF, $t26, $t27);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t28;
__storeI64($l10 + 416, $l24);
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 408, $t29);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 400, $t30);
do {
$t31 = ($l19 < 1);
if ($t31) { break 1; }
F64::run(($l10 + 528) & 0xFFFFFFFF);
} while (false);
F65::run($l10, ($l10 + 400) & 0xFFFFFFFF);
$l23 = 0;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t32;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t33;
if (($addr = $l10 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t34;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t35;
$t36 = ($l24 < 1);
if ($t36) { break 1; }
F64::run(($l10 + 400) & 0xFFFFFFFF);
} while (false);
$l25 = ($l0 + 8) & 0xFFFFFFFF;
$l13 = $l13 + $l18;
__storeI32($l10 + 508, $l21);
__storeI32($l10 + 504, $l22);
__storeI64($l10 + 520, $l19);
__storeI64($l10 + 512, $l20);
do {
do {
$t37 = (((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l20) !== 0);
if ($t37) { break 1; }
do {
$t38 = ($l19 < 1);
if ($t38) { break 1; }
F64::run(($l10 + 504) & 0xFFFFFFFF);
} while (false);
do {
$t39 = ($l9 !== 4294967295);
if ($t39) { break 1; }
__storeI64($l10 + 328, 0);
__storeI64($l10 + 320, 0);
__storeI64($l10 + 312, 0);
__storeI64($l10 + 304, 0);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 336, $t40);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 344, $t41);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 352, $t42);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 360, $t43);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 368, $t44);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 376, $t45);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 384, $t46);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 392, $t47);
$t48 = F1189::run($l1, ($l10 + 304) & 0xFFFFFFFF);
$l9 = $t48;
} while (false);
__storeF64($l10 + 296, $l13);
__storeF64($l10 + 288, $l6);
__storeI64($l10 + 280, 0);
__storeF64($l10 + 272, $l5);
__storeI64($l10 + 120, 0);
__storeI64($l10 + 128, 0);
__storeI64($l10 + 136, 0);
F145::run($l25, 11, ($l10 + 272) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l10 + 120) & 0xFFFFFFFF);
$l1 = 1;
break 2;
} while (false);
F1808::run(($l10 + 480) & 0xFFFFFFFF, $l1, $l2, $l4);
if (($addr = $l10 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t49;
do {
if (($addr = $l10 + 500) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$t51 = $l23 & $t50;
if ($t51) { break 1; }
$t52 = F1371::run($l2, $l21, ($l10 + 504) & 0xFFFFFFFF);
$t53 = $t52 & 1;
if ($t53) { break 1; }
$l1 = 0;
$t54 = ($l19 < 1);
if ($t54) { break 2; }
F64::run(($l10 + 504) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l1 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 472, $t55);
if (($addr = $l1 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 464, $t56);
if (($addr = $l1 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 456, $t57);
if (($addr = $l1 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 448, $t58);
if (($addr = $l1 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 440, $t59);
if (($addr = $l1 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 432, $t60);
if (($addr = $l1 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 424, $t61);
$l23 = ($l1 + 1752) & 0xFFFFFFFF;
if (($addr = $l11 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l16 + ($l5 + $l17);
if (($addr = $l10 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$t68 = F126::run($l2, $l23, $l21, ($l10 + 504) & 0xFFFFFFFF, $t62, ($l11 + 3028) & 0xFFFFFFFF, $l18, ($l12 + $l14) + $t63, $t64, 0.0, 1, $t65, $t66, $t67);
$l22 = $t68;
do {
$t69 = ($l19 < 1);
if ($t69) { break 1; }
F64::run(($l10 + 504) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t71 = F1265::run($l2, $l21, $t70);
$l26 = $t71;
if (($addr = $l11 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t74 = F1347::run($l2, $l21, $t72, $t73);
$l14 = $t74;
do {
do {
$t75 = $l26 & 1;
if ($t75) { break 1; }
$t76 = ($l14 == (0.0));
if ($t76) { break 2; }
} while (false);
F128::run($l23, $l22, $l26, $l14);
} while (false);
do {
$l19 = $l22;
$t77 = F131::run($l23, $l19);
$l14 = $t77;
$t78 = (((int)(($l14 > ($l15 + (0.01))))) === 0);
if ($t78) { break 1; }
if (($addr = $l11 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$t80 = ($t79 === 1);
if ($t80) { break 1; }
F457::run($l23, ($l10 + 424) & 0xFFFFFFFF);
$l1 = 0;
break 2;
} while (false);
do {
$t81 = F1809::run($l11);
$l11 = $t81;
$t82 = (($l11 & 255) === 0);
if ($t82) { break 1; }
$t83 = F1288::run($l18, $l15, $l14, $l11);
$l15 = $t83;
$t84 = ($l15 == $l18);
if ($t84) { break 1; }
F627::run($l23, $l19, $l15 - $l18, 0.0);
} while (false);
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = !(($l3 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN));
if ($t86) { break 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t88 = __loadI32((((($t87 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F105::run($l23, $l22, $t88);
do {
$t89 = ($l9 !== 4294967295);
if ($t89) { break 1; }
__storeI64($l10 + 200, 0);
__storeI64($l10 + 192, 0);
__storeI64($l10 + 184, 0);
__storeI64($l10 + 176, 0);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 208, $t90);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 216, $t91);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 224, $t92);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 232, $t93);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 240, $t94);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 248, $t95);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 256, $t96);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 264, $t97);
$t98 = F1189::run($l1, ($l10 + 176) & 0xFFFFFFFF);
$l9 = $t98;
} while (false);
__storeF64($l10 + 160, $l6);
__storeI64($l10 + 152, 0);
__storeF64($l10 + 144, $l5);
__storeI64($l10 + 96, 0);
__storeI64($l10 + 104, 0);
__storeI64($l10 + 112, 0);
if (($addr = $l10 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10 + 168, $l13 + $t99);
$l1 = 1;
F145::run($l25, 11, ($l10 + 144) & 0xFFFFFFFF, $l4, $l9, $l22, 1, ($l10 + 96) & 0xFFFFFFFF);
break 2;
} while (false);
F48::run(1401749451, 261);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l10 + 576) & 0xFFFFFFFF;
}
}
