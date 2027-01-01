<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1060 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 264) & 0xFFFFFFFF, 0, 40);
F65::run(($l4 + 120) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 424, $t0);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 416, $t1);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 408, $t2);
F670::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l4 + 400, $l5);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 392, $t4);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 384, $t5);
$t6 = F341::run(($l4 + 384) & 0xFFFFFFFF, 1227888);
$l1 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 384) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = $l1 & 1;
$t8 = ($l6 === 0);
if ($t8) { break 1; }
F1048::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF, 1227888);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
F1048::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF, 1227984);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 2; }
} while (false);
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
if (($addr = $l4 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 344, $t15);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 336, $t16);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 328, $t17);
F688::run(($l4 + 304) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF, 44);
do {
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
do {
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t21;
$t22 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t23);
break 2;
} while (false);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
F1985::run(($l4 + 264) & 0xFFFFFFFF, $l7);
__storeI64($l4 + 244, 0);
__storeI32($l4 + 240, 1097352);
__storeI64($l4 + 252, 0);
__storeI32($l4 + 260, 0);
if (($addr = $l4 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t24;
$l11 = $l10 & 1;
if (($addr = $l4 + 296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t25;
if (($addr = $l4 + 292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t26;
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t27;
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t28;
$l5 = $l15;
if (($addr = $l4 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t29;
$l1 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l5 === 0);
if ($t30) { break 2; }
do {
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t31;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = (((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t32) === 0);
if ($t33) { break 1; }
F186::run(($l4 + 240) & 0xFFFFFFFF, 1093912, 1, 4101181969);
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l17 = $t35;
$l18 = (int)(($l17 < -6917529027641081856));
$t36 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F92::run(($l4 + 240) & 0xFFFFFFFF, ($l18) ? $l1 : $t34, ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t36, 4101181969);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l16, $l15, $l14);
F670::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t38;
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t39;
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t40;
do {
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l4 + 240) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 232, $l5);
__storeI64($l4 + 224, $l17);
__storeI32($l4 + 220, $l1);
__storeI32($l4 + 216, $l18);
do {
do {
do {
$t43 = F66::run(($l4 + 216) & 0xFFFFFFFF, 1228008);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
F67::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 3, (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l17);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t45);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t46);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 144, $t47);
do {
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 < 1);
if ($t49) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
F65::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t50;
__storeI64($l4 + 208, $l5);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 200, $t51);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 192, $t52);
do {
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
$t55 = F63::run(1227768, ($l4 + 192) & 0xFFFFFFFF);
$l1 = $t55;
do {
$t56 = ($l5 < 1);
if ($t56) { break 1; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
} while (false);
$t57 = ($l1 < 12);
if ($t57) { break 2; }
$l19 = 180.0;
$l20 = 0;
break 3;
} while (false);
do {
do {
$t58 = F887::run(($l4 + 216) & 0xFFFFFFFF, 1228608);
$t59 = $t58 & 1;
if ($t59) { break 1; }
$t60 = F887::run(($l4 + 216) & 0xFFFFFFFF, 1228584);
$t61 = $t60 & 1;
if ($t61) { break 1; }
$t62 = F887::run(($l4 + 216) & 0xFFFFFFFF, 1228488);
$t63 = $t62 & 1;
if ($t63) { break 1; }
$t64 = F887::run(($l4 + 216) & 0xFFFFFFFF, 1228560);
$t65 = (($t64 & 1) === 0);
if ($t65) { break 2; }
} while (false);
F886::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t66;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t67;
do {
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 < 1);
if ($t69) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l17 === 1));
$l19 = ($l1) ? (\unpack('e', \pack('q', $l5))[1]) : (180.0);
$l11 = ($l1) ? 1 : $l11;
$l20 = 0;
break 3;
} while (false);
$l19 = 180.0;
$l20 = 0;
$t70 = ($l5 < 1);
if ($t70) { break 2; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
break 2;
} while (false);
$t71 = __loadF64((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1228096);
$l19 = $t71;
if (($addr = $l1 + 1228080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t72;
} while (false);
F1986::run(($l4 + 168) & 0xFFFFFFFF, $l7, $l8, $l11, $l2, $l3, 0, 0);
do {
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t73;
$t74 = ((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t74) { break 1; }
do {
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = ($t75 === 0);
if ($t76) { break 1; }
$t77 = __loadI6432U($l4 + 168);
F85::run($t77);
} while (false);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t78);
$l1 = 0;
break 2;
} while (false);
do {
do {
$t79 = (($l10 & 1) === 0);
if ($t79) { break 1; }
do {
$t80 = (($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) <= __s32(0));
if ($t80) { break 1; }
$t81 = F1987::run($l7, $l8, $l11);
$l1 = $t81;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t82);
$t83 = $l1 & 255;
if ($t83) { break 3; }
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t84;
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t85;
__storeI64($l4 + 480, 0);
__storeI64($l4 + 488, 0);
__storeI64($l4 + 496, 0);
$l11 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l7 = ((($l4 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l4 + 478) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l22 = $t86;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l5 = $l8;
$t87 = ($l5 === $l11);
if ($t87) { break 1; }
$l3 = ($l21 + (__mul32((($l5 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t88;
if (($addr = $l3 + 37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t89;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t90;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t91;
$l8 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l1 = ($l21 + (__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t92;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t93;
if (($addr = $l1 + 38) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l22 = $t94;
if (($addr = $l1 + 37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t95;
if (($addr = $l1 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t96;
if (($addr = $l1 + 35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t97;
if (($addr = $l1 + 34) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t98;
if (($addr = $l1 + 33) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t99;
if (($addr = $l1 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t100;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t101;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t102;
do {
$t103 = (((int)(($l5 === 0))) === 0);
if ($t103) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 432) & 0xFFFFFFFF, $l3, 40);
$t104 = F74::run(($l4 + 480) & 0xFFFFFFFF, 40, 3303775171);
__copy($__bloodpdfEngineM, $t104, ($l4 + 432) & 0xFFFFFFFF, 40);
} while (false);
$t105 = ($l24 != (0.0));
if ($t105) { break 2; }
$t106 = ($l31 != (0.0));
if ($t106) { break 2; }
$t107 = $l23 & 1;
if ($t107) { break 2; }
$t108 = $l2 & 1;
if ($t108) { break 2; }
$t109 = (((int)(($l32 > ($l25 + (0.0001))))) === 0);
if ($t109) { break 2; }
$l33 = $l32 - $l25;
$l34 = __fdiv(((float)($l18 >> (24 & 31))), (255.0));
$l35 = __fdiv(((float)($l16 & 255)), (255.0));
$l36 = __fdiv(((float)($l10 & 255)), (255.0));
$l37 = __fdiv(((float)($l29 & 255)), (255.0));
$l38 = __fdiv(((float)($l30 & 255)), (255.0));
$l39 = __fdiv(((float)(($l18 >> (16 & 31)) & 255)), (255.0));
$l40 = __fdiv(((float)(($l18 >> (8 & 31)) & 255)), (255.0));
$l41 = __fdiv(((float)($l18 & 255)), (255.0));
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l5 === 48);
if ($t110) { break 3; }
__storeI328($l4 + 576, 1);
__storeF64($l4 + 568, $l34);
__storeF64($l4 + 560, $l39);
__storeF64($l4 + 552, $l40);
__storeF64($l4 + 544, $l41);
__storeI328($l4 + 536, 1);
__storeF64($l4 + 528, $l35);
__storeF64($l4 + 520, $l36);
__storeF64($l4 + 512, $l37);
__storeF64($l4 + 504, $l38);
$l24 = __fdiv((__u64tof($l5)), (48.0));
F1988::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 544) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF, (1.0) - $l24, $l24, 1.0, $l13, $l12);
$l24 = $l25 + ($l24 * $l33);
do {
do {
if (($addr = $l4 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$t112 = ($t111 !== 1);
if ($t112) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 584) & 0xFFFFFFFF, $l7, 40);
F1050::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF);
$t113 = __loadI6432U($l4 + 624);
$l17 = ($t113 << (8 & 63)) | 1;
break 2;
} while (false);
$l17 = 0;
} while (false);
$t114 = F74::run(($l4 + 480) & 0xFFFFFFFF, 40, 3303775171);
$l1 = $t114;
__storeI64($l1 + 8, 0);
__storeF64($l1, $l24);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 24, 0);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, ((($l17 & 255) === 0)) ? $l18 : ((((($l17 >> 8) & 72057594037927935)) & 0xFFFFFFFF)));
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
__storeI3216($l4 + 478, $l22);
do {
$t115 = ($l14 === 0);
if ($t115) { break 1; }
F85::run($l21);
} while (false);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 184, $t116);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t117);
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t118);
break 5;
} while (false);
$t119 = F74::run(($l4 + 480) & 0xFFFFFFFF, 40, 3303775171);
$l1 = $t119;
__storeF64($l1 + 24, $l26);
__storeF64($l1 + 16, $l27);
__storeI3216($l1 + 38, $l22);
__storeI328($l1 + 37, $l2);
__storeI328($l1 + 36, $l28);
__storeI328($l1 + 35, $l16);
__storeI328($l1 + 34, $l10);
__storeI328($l1 + 33, $l29);
__storeI328($l1 + 32, $l30);
__storeF64($l1 + 8, $l31);
__storeF64($l1, $l32);
continue 1;
}
} while (false);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t120);
break 2;
} while (false);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t121);
} while (false);
__storeF64($l0 + 32, $l19);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t122);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t123);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t124);
__storeI328($l0 + 74, $l20);
__storeI328($l0 + 72, $l6);
__storeI328($l0 + 73, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, 4607182418800017408);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 672) & 0xFFFFFFFF;
}
}
