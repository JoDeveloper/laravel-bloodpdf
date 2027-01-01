<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1973 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 6944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 272) & 0xFFFFFFFF, $l0);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 432, $l3);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 424, $t1);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 416, $t2);
F670::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 408, $t3);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 400, $t4);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 392, $t5);
do {
$t6 = ($l3 < 1);
if ($t6) { break 1; }
F64::run(($l2 + 416) & 0xFFFFFFFF);
} while (false);
F1974::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
if (($addr = $l2 + 228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l2 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t10;
do {
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 6936, $l3);
__storeI64($l2 + 6928, $l4);
__storeI32($l2 + 6924, $l5);
__storeI32($l2 + 6920, $l0);
F65::run(($l2 + 200) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 6912, $t13);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 6904, $t14);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 6896, $t15);
F670::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 6896) & 0xFFFFFFFF);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t16;
__storeI64($l2 + 6888, $l6);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 6880, $t17);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 6872, $t18);
do {
do {
do {
do {
do {
do {
do {
$t19 = F887::run(($l2 + 6872) & 0xFFFFFFFF, 1227648);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 6872) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 6912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
if (($addr = $l2 + 6904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t23;
$l7 = (\is_int($v64 = $l6 + -10) ? $v64 : __add64($l6, -10));
$t24 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t24) { break 3; }
F67::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 6896) & 0xFFFFFFFF, 0, $l7);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 384, $t25);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 376, $t26);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 368, $t27);
do {
if (($addr = $l2 + 6912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l2 + 6896) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 368) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t30;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t31;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t32;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
if (($addr = $l2 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 < 1);
if ($t35) { break 2; }
F64::run(($l2 + 368) & 0xFFFFFFFF);
break 2;
} while (false);
$t36 = F887::run(($l2 + 6872) & 0xFFFFFFFF, 1240960);
$l1 = $t36;
do {
$t37 = ($l6 < 1);
if ($t37) { break 1; }
F64::run(($l2 + 6872) & 0xFFFFFFFF);
} while (false);
do {
$t38 = (($l1 & 1) === 0);
if ($t38) { break 1; }
if (($addr = $l2 + 6912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t39;
if (($addr = $l2 + 6904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t40;
$l7 = (\is_int($v64 = $l6 + -9) ? $v64 : __add64($l6, -9));
$t41 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t41) { break 4; }
F67::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 6896) & 0xFFFFFFFF, 0, $l7);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 360, $t42);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 352, $t43);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 344, $t44);
F65::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t45;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t46;
if (($addr = $l2 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t47;
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t48;
do {
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 < 1);
if ($t50) { break 1; }
F64::run(($l2 + 344) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 6864, $l6);
__storeI64($l2 + 6856, $l7);
__storeI32($l2 + 6852, $l1);
__storeI32($l2 + 6848, $l5);
do {
$t51 = F887::run(($l2 + 6848) & 0xFFFFFFFF, 1240624);
$t52 = (($t51 & 1) === 0);
if ($t52) { break 1; }
do {
if (($addr = $l2 + 6912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l2 + 6896) & 0xFFFFFFFF);
if (($addr = $l2 + 6864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t55;
if (($addr = $l2 + 6856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t56;
} while (false);
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$l7 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t57 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t57) { break 6; }
F67::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 6848) & 0xFFFFFFFF, 0, $l7);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 336, $t58);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 328, $t59);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 320, $t60);
do {
if (($addr = $l2 + 6864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l2 + 6848) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t63;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t64;
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t65;
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t66;
if (($addr = $l2 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 < 1);
if ($t68) { break 3; }
F64::run(($l2 + 320) & 0xFFFFFFFF);
break 3;
} while (false);
$t69 = ($l6 < 1);
if ($t69) { break 1; }
F64::run(($l2 + 6848) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 6912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t70;
if (($addr = $l2 + 6904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t71;
if (($addr = $l2 + 6900) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t72;
if (($addr = $l2 + 6896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t73;
} while (false);
__storeI64($l2 + 6840, $l7);
__storeI64($l2 + 6832, $l6);
__storeI32($l2 + 6828, $l1);
__storeI32($l2 + 6824, $l5);
F670::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 6824) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t74;
__storeI64($l2 + 6816, $l6);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t75;
__storeI64($l2 + 6808, $l8);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 6804, $t76);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t77;
__storeI32($l2 + 6800, $l1);
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t78 = ($l4 === 0);
if ($t78) { break 1; }
$l8 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l8;
$t79 = ($l8 !== 0);
if ($t79) { break 2; }
} while (false);
do {
$t80 = ($l6 < 1);
if ($t80) { break 1; }
F64::run(($l2 + 6800) & 0xFFFFFFFF);
} while (false);
do {
$t81 = ($l7 < 1);
if ($t81) { break 1; }
F64::run(($l2 + 6824) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t82 = ($l3 < 1);
if ($t82) { break 6; }
$l1 = ($l2 + 6920) & 0xFFFFFFFF;
break 5;
} while (false);
do {
$t83 = F66::run(($l2 + 6920) & 0xFFFFFFFF, 1240648);
$t84 = (($t83 & 1) === 0);
if ($t84) { break 1; }
do {
$t85 = ($l6 < 1);
if ($t85) { break 1; }
F64::run(($l2 + 6800) & 0xFFFFFFFF);
} while (false);
do {
$t86 = ($l7 < 1);
if ($t86) { break 1; }
F64::run(($l2 + 6824) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t87 = ($l3 < 1);
if ($t87) { break 6; }
$l1 = ($l2 + 6920) & 0xFFFFFFFF;
break 5;
} while (false);
do {
$l4 = (\is_int($v64 = $l4 + -20) ? $v64 : __add64($l4, -20));
$t88 = ((2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t88) { break 1; }
$l0 = (($l3 < -6917529027641081856)) ? (($l2 + 6920) & 0xFFFFFFFF) : $l0;
do {
do {
$t89 = ($l4 & 0xFFFFFFFF);
if ($t89 === 0) { break 2; } elseif ($t89 === 1) { break 3; } elseif ($t89 === 2) { break 1; } else { break 2; }
} while (false);
$t90 = F21::run($l0, 1052917, 22);
$t91 = $t90;
if ($t91) { break 2; }
do {
$t92 = ($l7 < 1);
if ($t92) { break 1; }
F64::run(($l2 + 6824) & 0xFFFFFFFF);
} while (false);
do {
$t93 = ($l3 < 1);
if ($t93) { break 1; }
F64::run(($l2 + 6920) & 0xFFFFFFFF);
} while (false);
$t94 = F383::run(1227672, ($l2 + 6800) & 0xFFFFFFFF);
$l0 = $t94;
$t95 = ($l6 < 1);
if ($t95) { break 7; }
$l1 = ($l2 + 6800) & 0xFFFFFFFF;
break 6;
} while (false);
$t96 = F21::run($l0, 1059927, 20);
$t97 = $t96;
if ($t97) { break 1; }
do {
$t98 = ($l7 < 1);
if ($t98) { break 1; }
F64::run(($l2 + 6824) & 0xFFFFFFFF);
} while (false);
do {
$t99 = ($l3 < 1);
if ($t99) { break 1; }
F64::run(($l2 + 6920) & 0xFFFFFFFF);
} while (false);
$t100 = F383::run(1227624, ($l2 + 6800) & 0xFFFFFFFF);
$l0 = $t100;
$t101 = ($l6 < 1);
if ($t101) { break 6; }
$l1 = ($l2 + 6800) & 0xFFFFFFFF;
break 5;
} while (false);
do {
$t102 = F1043::run(($l2 + 6920) & 0xFFFFFFFF);
$t103 = (($t102 >= 0x80000000 ? $t102 - 0x100000000 : $t102) > __s32(4294967295));
if ($t103) { break 1; }
__storeI64($l2 + 312, 0);
__storeI64($l2 + 304, 463);
__storeI32($l2 + 300, 0);
__storeI32($l2 + 296, 1073229);
$t104 = F383::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 6920) & 0xFFFFFFFF);
$t105 = $t104 & 1;
if ($t105) { break 1; }
$t106 = F383::run(1227456, ($l2 + 6920) & 0xFFFFFFFF);
$t107 = $t106 & 1;
if ($t107) { break 1; }
do {
$t108 = ($l6 < 1);
if ($t108) { break 1; }
F64::run(($l2 + 6800) & 0xFFFFFFFF);
} while (false);
do {
$t109 = ($l7 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 6824) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t110 = ($l3 < 1);
if ($t110) { break 6; }
$l1 = ($l2 + 6920) & 0xFFFFFFFF;
break 5;
} while (false);
do {
do {
do {
$t111 = F1393::run(($l2 + 6824) & 0xFFFFFFFF);
$t112 = (($t111 & 1) === 0);
if ($t112) { break 1; }
$t113 = ($l6 >= 1);
if ($t113) { break 2; }
break 3;
} while (false);
$l0 = 0;
do {
do {
$l4 = (\is_int($v64 = $l8 + -5) ? $v64 : __add64($l8, -5));
$t114 = ((7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t114) { break 1; }
$l5 = (($l6 < -6917529027641081856)) ? (($l2 + 6800) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
$t115 = ($l4 & 0xFFFFFFFF);
if ($t115 === 0) { break 2; } elseif ($t115 === 1) { break 3; } elseif ($t115 === 2) { break 1; } elseif ($t115 === 3) { break 5; } elseif ($t115 === 4) { break 5; } elseif ($t115 === 5) { break 5; } elseif ($t115 === 6) { break 5; } elseif ($t115 === 7) { break 4; } else { break 2; }
} while (false);
$t116 = __loadI6432U(((((($l6 < -6917529027641081856)) ? (($l2 + 6800) & 0xFFFFFFFF) : $l1) + 3) & 0xFFFFFFFF));
$t117 = __loadI6432U($l5);
$l4 = ($t116 << (32 & 63)) | $t117;
$t118 = ($l4 === 7809639177727340137);
if ($t118) { break 5; }
$t119 = ($l4 !== 8388361560772865641);
if ($t119) { break 4; }
$t120 = ($l6 >= 1);
if ($t120) { break 6; }
break 7;
} while (false);
$t121 = __loadI6432U(((((($l6 < -6917529027641081856)) ? (($l2 + 6800) & 0xFFFFFFFF) : $l1) + 1) & 0xFFFFFFFF));
$t122 = __loadI6432U($l5);
$t123 = ((($t121 << (32 & 63)) | $t122) !== 8387236799033077365);
if ($t123) { break 3; }
$t124 = ($l6 >= 1);
if ($t124) { break 5; }
break 6;
} while (false);
$t125 = __loadI6432U(((((($l6 < -6917529027641081856)) ? (($l2 + 6800) & 0xFFFFFFFF) : $l1) + 2) & 0xFFFFFFFF));
$t126 = __loadI6432U($l5);
$t127 = ((($t125 << (32 & 63)) | $t126) !== 8390880614927459698);
if ($t127) { break 2; }
$t128 = ($l6 >= 1);
if ($t128) { break 4; }
break 5;
} while (false);
$t129 = F21::run($l5, 1053468, 12);
$l0 = (int)(($t129 === 0));
} while (false);
do {
$t130 = ($l6 < 1);
if ($t130) { break 1; }
F64::run(($l2 + 6800) & 0xFFFFFFFF);
} while (false);
$t131 = $l0;
if ($t131) { break 3; }
F842::run(($l2 + 3672) & 0xFFFFFFFF);
F842::run(($l2 + 544) & 0xFFFFFFFF);
__storeI64($l2 + 488, 0);
__storeI64($l2 + 480, 4618441417868443648);
__storeI64($l2 + 472, 4622945017495814144);
__storeI64($l2 + 464, 4650616558573448069);
__storeI64($l2 + 456, 4648447354073241354);
__storeI64($l2 + 448, 4622945017495814144);
__storeI64($l2 + 440, 4622945017495814144);
__storeI64($l2 + 496, 0);
__storeI64($l2 + 520, 0);
__storeI64($l2 + 512, 4624971637328130867);
__storeI64($l2 + 504, 4624971637328130867);
__storeI64($l2 + 528, 0);
__storeI328($l2 + 536, 0);
$t132 = F1653::run(($l2 + 3672) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, ($l2 + 6920) & 0xFFFFFFFF, ($l2 + 6824) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
$l0 = $t132;
F865::run(($l2 + 544) & 0xFFFFFFFF);
F865::run(($l2 + 3672) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 6840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t134 = ($t133 < 1);
if ($t134) { break 1; }
F64::run(($l2 + 6824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 6936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t136 = ($t135 < 1);
if ($t136) { break 8; }
$l1 = ($l2 + 6920) & 0xFFFFFFFF;
break 7;
} while (false);
$t137 = ($l6 < 1);
if ($t137) { break 2; }
} while (false);
F64::run(($l2 + 6800) & 0xFFFFFFFF);
} while (false);
do {
$t138 = ($l7 < 1);
if ($t138) { break 1; }
F64::run(($l2 + 6824) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t139 = ($l3 < 1);
if ($t139) { break 5; }
$l1 = ($l2 + 6920) & 0xFFFFFFFF;
break 4;
} while (false);
F45::run(226160838, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(226160838, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(226160838, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run($l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 6944) & 0xFFFFFFFF;
return $l0;
}
}
