<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1780 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F65::run(($l6 + 480) & 0xFFFFFFFF, $l0);
if (($addr = $l6 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
__storeI64($l6 + 736, $l7);
if (($addr = $l6 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 728, $t1);
if (($addr = $l6 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 720, $t2);
F670::run(($l6 + 456) & 0xFFFFFFFF, ($l6 + 720) & 0xFFFFFFFF);
if (($addr = $l6 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
if (($addr = $l6 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
if (($addr = $l6 + 460) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t5;
if (($addr = $l6 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
do {
$t7 = ($l7 < 1);
if ($t7) { break 1; }
F64::run(($l6 + 720) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 888, $l8);
__storeI64($l6 + 880, $l9);
__storeI32($l6 + 876, $l0);
__storeI32($l6 + 872, $l10);
do {
do {
do {
$t8 = F66::run(($l6 + 872) & 0xFFFFFFFF, 1235688);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
$t10 = F887::run(($l6 + 872) & 0xFFFFFFFF, 1244328);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$l9 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t12 = (($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
F67::run(($l6 + 432) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 1, $l9);
if (($addr = $l6 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 712, $t13);
if (($addr = $l6 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 704, $t14);
if (($addr = $l6 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 696, $t15);
F65::run(($l6 + 408) & 0xFFFFFFFF, ($l6 + 696) & 0xFFFFFFFF);
if (($addr = $l6 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
if (($addr = $l6 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
if (($addr = $l6 + 412) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t18;
if (($addr = $l6 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t19;
do {
if (($addr = $l6 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l6 + 696) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 888, $l8);
__storeI64($l6 + 880, $l9);
__storeI32($l6 + 876, $l0);
__storeI32($l6 + 872, $l10);
} while (false);
do {
$l7 = ((($l8 >> 56) & 255)) & 31;
$t24 = (((($l8 < -6917529027641081856)) ? $l7 : $l9) !== 0);
if ($t24) { break 1; }
$l0 = 0;
$t25 = ($l8 < 1);
if ($t25) { break 3; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t26 = $l4 & 1;
if ($t26) { break 1; }
$t27 = F383::run(1225176, ($l6 + 872) & 0xFFFFFFFF);
$t28 = $t27 & 1;
if ($t28) { break 2; }
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
$l7 = ((($l8 >> 56) & 255)) & 31;
if (($addr = $l6 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t30;
} while (false);
$l0 = (int)(($l8 < -6917529027641081856));
$l9 = ($l0) ? $l7 : $l9;
$t31 = ($l9 !== 10);
if ($t31) { break 2; }
if (($addr = $l6 + 872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t33 = F21::run(($l0) ? (($l6 + 872) & 0xFFFFFFFF) : $t32, 1058171, 10);
$t34 = $t33;
if ($t34) { break 2; }
$l0 = 0;
$t35 = ($l8 < 1);
if ($t35) { break 4; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
break 4;
} while (false);
$l0 = 1;
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 3; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
break 3;
} while (false);
$l7 = 0;
__storeI64($l6 + 864, 0);
__storeI64($l6 + 856, 0);
__storeI64($l6 + 848, 0);
__storeI64($l6 + 824, 0);
__storeI64($l6 + 832, 0);
__storeI64($l6 + 840, 0);
$l0 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$t38 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t38) { break 1; }
do {
if (($addr = $l6 + 872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (($t40 < -6917529027641081856)) ? (($l6 + 872) & 0xFFFFFFFF) : $t39;
$t41 = __loadI328U((($l11 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t41;
$t42 = ($l10 !== 40);
if ($t42) { break 1; }
$l10 = ($l0 + 1) & 0xFFFFFFFF;
$t43 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < ($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0));
if ($t43) { break 3; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l0 = $l10;
continue 13;
} while (false);
do {
$t44 = ($l10 !== 41);
if ($t44) { break 1; }
$t45 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(1));
if ($t45) { break 1; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
continue 13;
} while (false);
do {
$t46 = $l0;
if ($t46) { break 1; }
do {
do {
do {
do {
do {
$t47 = ($l10 + 4294967236) & 0xFFFFFFFF;
if ($t47 === 0) { break 2; } elseif ($t47 === 1) { break 5; } elseif ($t47 === 2) { break 1; } else { break 6; }
} while (false);
$l12 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t48 = !(($l12 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t48) { break 2; }
$t49 = __loadI328U((($l11 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t50 = ($t49 !== 61);
if ($t50) { break 2; }
F67::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 688, $t51);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 680, $t52);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 672, $t53);
F65::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 672) & 0xFFFFFFFF);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t54;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t55;
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t56;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t57;
do {
if (($addr = $l6 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 < 1);
if ($t59) { break 1; }
F64::run(($l6 + 672) & 0xFFFFFFFF);
} while (false);
$t60 = F74::run(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909);
$l0 = $t60;
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l11);
$t61 = F74::run(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909);
__storeI328($t61, 1);
break 15;
} while (false);
$l12 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t62 = !(($l12 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t62) { break 2; }
$t63 = __loadI328U((($l11 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t64 = ($t63 !== 61);
if ($t64) { break 2; }
F67::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 664, $t65);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 656, $t66);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 648, $t67);
F65::run(($l6 + 104) & 0xFFFFFFFF, ($l6 + 648) & 0xFFFFFFFF);
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t68;
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t69;
if (($addr = $l6 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t70;
if (($addr = $l6 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t71;
do {
if (($addr = $l6 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 < 1);
if ($t73) { break 1; }
F64::run(($l6 + 648) & 0xFFFFFFFF);
} while (false);
$t74 = F74::run(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909);
$l0 = $t74;
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l11);
$t75 = F74::run(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909);
__storeI328($t75, 2);
break 14;
} while (false);
F67::run(($l6 + 80) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 640, $t76);
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 632, $t77);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 624, $t78);
F65::run(($l6 + 56) & 0xFFFFFFFF, ($l6 + 624) & 0xFFFFFFFF);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t79;
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t80;
if (($addr = $l6 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t81;
if (($addr = $l6 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t82;
do {
if (($addr = $l6 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l6 + 624) & 0xFFFFFFFF);
} while (false);
$t85 = F74::run(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909);
$l0 = $t85;
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l11);
$t86 = F74::run(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909);
__storeI328($t86, 3);
$l0 = 0;
$l7 = $l12;
$l8 = $l12;
continue 15;
} while (false);
F67::run(($l6 + 176) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 616, $t87);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 608, $t88);
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 600, $t89);
F65::run(($l6 + 152) & 0xFFFFFFFF, ($l6 + 600) & 0xFFFFFFFF);
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t90;
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t91;
if (($addr = $l6 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t92;
if (($addr = $l6 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t93;
do {
if (($addr = $l6 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F64::run(($l6 + 600) & 0xFFFFFFFF);
} while (false);
$t96 = F74::run(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909);
$l0 = $t96;
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l11);
$t97 = F74::run(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909);
__storeI328($t97, 4);
$l0 = 0;
$l7 = $l12;
$l8 = $l12;
continue 14;
} while (false);
F67::run(($l6 + 224) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
if (($addr = $l6 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 592, $t98);
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 584, $t99);
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 576, $t100);
F65::run(($l6 + 200) & 0xFFFFFFFF, ($l6 + 576) & 0xFFFFFFFF);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t101;
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t102;
if (($addr = $l6 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t103;
if (($addr = $l6 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t104;
do {
if (($addr = $l6 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t106 = ($t105 < 1);
if ($t106) { break 1; }
F64::run(($l6 + 576) & 0xFFFFFFFF);
} while (false);
$t107 = F74::run(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909);
$l0 = $t107;
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l11);
$t108 = F74::run(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909);
__storeI328($t108, 5);
$l7 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
break 12;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 12;
} while (false);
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
do {
do {
if (($addr = $l6 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t109;
$t110 = ($l8 === 0);
if ($t110) { break 1; }
F67::run(($l6 + 384) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l9);
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 568, $t111);
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 560, $t112);
if (($addr = $l6 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 552, $t113);
do {
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t115 = ($t114 < 1);
if ($t115) { break 1; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
} while (false);
F65::run(($l6 + 360) & 0xFFFFFFFF, ($l6 + 552) & 0xFFFFFFFF);
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t116;
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t117;
if (($addr = $l6 + 364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t118;
if (($addr = $l6 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t119;
do {
if (($addr = $l6 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t121 = ($t120 < 1);
if ($t121) { break 1; }
F64::run(($l6 + 552) & 0xFFFFFFFF);
} while (false);
$t122 = F74::run(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909);
$l0 = $t122;
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l11);
if (($addr = $l6 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t123;
$t124 = ($l8 !== 1);
if ($t124) { break 5; }
$t125 = ($l9 !== 2);
if ($t125) { break 5; }
if (($addr = $l6 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t126;
F1781::run(($l6 + 744) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l5);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$t128 = ($t127 !== 1);
if ($t128) { break 4; }
if (($addr = $l6 + 760) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t129;
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t130;
F1781::run(($l6 + 744) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l0, 2, $t131);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t132 = \ord($__bloodpdfEngineM[$addr]);
$t133 = ($t132 !== 1);
if ($t133) { break 3; }
if (($addr = $l6 + 760) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$t135 = ($t134 ^ $l10) & 1;
if ($t135) { break 2; }
$l0 = 0;
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t137 = ($t136 === 0);
if ($t137) { break 27; }
$t138 = __loadI6432U($l6 + 824);
F85::run($t138);
break 27;
} while (false);
do {
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 === 0);
if ($t140) { break 1; }
$t141 = __loadI6432U($l6 + 824);
F85::run($t141);
} while (false);
if (($addr = $l6 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t142, $t143, $t144);
F1075::run(($l6 + 344) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 1240840);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = (((int)(($t145 === 0))) === 0);
if ($t146) { break 5; }
if (($addr = $l6 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t147;
F67::run(($l6 + 320) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 0, $l7);
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 544, $t148);
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 536, $t149);
if (($addr = $l6 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 528, $t150);
F65::run(($l6 + 296) & 0xFFFFFFFF, ($l6 + 528) & 0xFFFFFFFF);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t151;
if (($addr = $l6 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t152;
if (($addr = $l6 + 300) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t153;
if (($addr = $l6 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t154;
do {
if (($addr = $l6 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l6 + 528) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 816, $l8);
__storeI64($l6 + 808, $l9);
__storeI32($l6 + 804, $l10);
__storeI32($l6 + 800, $l0);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t157 = ($l7 === 0);
if ($t157) { break 15; }
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t158;
if (($addr = $l6 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l6 + 272) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t159);
if (($addr = $l6 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 520, $t160);
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 512, $t161);
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 504, $t162);
do {
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t164 = ($t163 < 1);
if ($t164) { break 1; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
} while (false);
F65::run(($l6 + 248) & 0xFFFFFFFF, ($l6 + 504) & 0xFFFFFFFF);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t165;
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t166;
if (($addr = $l6 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t167;
if (($addr = $l6 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t168;
do {
if (($addr = $l6 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t170 = ($t169 < 1);
if ($t170) { break 1; }
F64::run(($l6 + 504) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 792, $l7);
__storeI64($l6 + 784, $l12);
__storeI32($l6 + 780, $l10);
__storeI32($l6 + 776, $l11);
$t171 = F63::run(1225152, ($l6 + 800) & 0xFFFFFFFF);
$t172 = $t171;
if ($t172 === 0) { break 6; } elseif ($t172 === 1) { break 7; } elseif ($t172 === 2) { break 8; } elseif ($t172 === 3) { break 9; } elseif ($t172 === 4) { break 10; } elseif ($t172 === 5) { break 11; } elseif ($t172 === 6) { break 12; } elseif ($t172 === 7) { break 13; } elseif ($t172 === 8) { break 6; } elseif ($t172 === 9) { break 7; } elseif ($t172 === 10) { break 8; } elseif ($t172 === 11) { break 9; } elseif ($t172 === 12) { break 10; } elseif ($t172 === 13) { break 11; } else { break 19; }
} while (false);
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t173;
if (($addr = $l6 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t174;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t175 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t175;
do {
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = ($t176 === 0);
if ($t177) { break 1; }
F85::run($l10);
} while (false);
$t178 = F1782::run($l13, $l0, $l1);
$l0 = $t178;
break 25;
} while (false);
$l0 = 0;
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t180 = ($t179 === 0);
if ($t180) { break 24; }
$t181 = __loadI6432U($l6 + 824);
F85::run($t181);
break 24;
} while (false);
do {
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t183 = ($t182 === 0);
if ($t183) { break 1; }
$t184 = __loadI6432U($l6 + 824);
F85::run($t184);
} while (false);
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l0, 2, $t185);
$l0 = 0;
break 23;
} while (false);
do {
do {
do {
do {
$t186 = ($l8 !== 2);
if ($t186) { break 1; }
$t187 = ($l9 !== 3);
if ($t187) { break 2; }
$l4 = 1;
if (($addr = $l6 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t188;
$t189 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$l11 = $t189;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t190 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t190;
do {
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t192 = ($t191 === 0);
if ($t192) { break 1; }
F85::run($l0);
} while (false);
$t193 = ($l10 + 4294967294) & 0xFFFFFFFF;
if ($t193 === 0) { break 3; } elseif ($t193 === 1) { break 4; } elseif ($t193 === 2) { break 3; } else { break 4; }
} while (false);
do {
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t195 = ($t194 === 0);
if ($t195) { break 1; }
$t196 = __loadI6432U($l6 + 824);
F85::run($t196);
} while (false);
if (($addr = $l6 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t197, $l9, $t198);
$l0 = 0;
break 25;
} while (false);
do {
if (($addr = $l6 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t200 = ($t199 === 0);
if ($t200) { break 1; }
$t201 = __loadI6432U($l6 + 824);
F85::run($t201);
} while (false);
if (($addr = $l6 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t202, $l9, $t203);
$l0 = 0;
break 24;
} while (false);
$l4 = (int)((((($l11 + 4294967294) & 0xFFFFFFFF) & 253) !== 0));
} while (false);
do {
$t204 = ((((int)((($l10 & 253) !== 1))) | ((int)((($l11 & 253) !== 1)))) !== 1);
if ($t204) { break 1; }
$t205 = ($l4 === 0);
if ($t205) { break 1; }
if (($addr = $l6 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t206, 3, $t207);
$l0 = 0;
break 23;
} while (false);
if (($addr = $l6 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t208;
F1781::run(($l6 + 744) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l5);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t209 = \ord($__bloodpdfEngineM[$addr]);
$t210 = ($t209 === 1);
if ($t210) { break 17; }
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l0, 3, $t211);
$l0 = 0;
break 22;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t212 = (($l4 & 1) === 0);
if ($t212) { break 1; }
$l10 = 0;
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t213;
if (($addr = $l6 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l0 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l0) ? (((($l8 >> 56) & 255)) & 31) : $t214), -5);
$t215 = ((6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t215) { break 6; }
if (($addr = $l6 + 872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l0) ? (($l6 + 872) & 0xFFFFFFFF) : $t216;
do {
$t217 = ($l9 & 0xFFFFFFFF);
if ($t217 === 0) { break 1; } elseif ($t217 === 1) { break 5; } elseif ($t217 === 2) { break 7; } elseif ($t217 === 3) { break 7; } elseif ($t217 === 4) { break 7; } elseif ($t217 === 5) { break 6; } elseif ($t217 === 6) { break 3; } else { break 1; }
} while (false);
$t218 = F21::run($l0, 1056482, 5);
$t219 = ($t218 === 0);
if ($t219) { break 3; }
break 6;
} while (false);
$l0 = 0;
if (($addr = $l6 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t221 = ($t220 < 1);
if ($t221) { break 27; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
break 27;
} while (false);
$t222 = F21::run($l0, 1057147, 11);
$t223 = $t222;
if ($t223) { break 4; }
} while (false);
do {
$t224 = ($l8 < 1);
if ($t224) { break 1; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 > (0.0)));
break 25;
} while (false);
$t225 = F21::run($l0, 1051721, 6);
$t226 = $t225;
if ($t226) { break 2; }
do {
$t227 = ($l8 < 1);
if ($t227) { break 1; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t228 = (((int)(($l2 > (0.0)))) === 0);
if ($t228) { break 24; }
$t229 = (($l5 & 1) === 0);
if ($t229) { break 24; }
break 3;
} while (false);
$t230 = F21::run($l0, 1057116, 10);
$l10 = (int)(($t230 === 0));
} while (false);
do {
$t231 = ($l8 < 1);
if ($t231) { break 1; }
F64::run(($l6 + 872) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t232 = (($l5 & 1) === 0);
if ($t232) { break 22; }
$t233 = ((((int)(($l2 > (0.0)))) & $l10) === 0);
if ($t233) { break 22; }
} while (false);
$l0 = 1;
break 21;
} while (false);
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t234 = \ord($__bloodpdfEngineM[$addr]);
$t235 = ($t234 !== 1);
if ($t235) { break 13; }
if (($addr = $l6 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t236 = \ord($__bloodpdfEngineM[$addr]);
$t237 = ($t236 !== 1);
if ($t237) { break 13; }
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t238;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t240 = ($t239 < 1);
if ($t240) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t241 = ($l8 < 1);
if ($t241) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 >= ($l2 + (-0.01))));
break 20;
} while (false);
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t242 = \ord($__bloodpdfEngineM[$addr]);
$t243 = ($t242 !== 1);
if ($t243) { break 12; }
if (($addr = $l6 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t244 = \ord($__bloodpdfEngineM[$addr]);
$t245 = ($t244 !== 1);
if ($t245) { break 12; }
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t246;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t248 = ($t247 < 1);
if ($t248) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t249 = ($l8 < 1);
if ($t249) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 <= ($l2 + (0.01))));
break 19;
} while (false);
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t250 = \ord($__bloodpdfEngineM[$addr]);
$t251 = ($t250 !== 1);
if ($t251) { break 11; }
if (($addr = $l6 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t252 = \ord($__bloodpdfEngineM[$addr]);
$t253 = ($t252 !== 1);
if ($t253) { break 11; }
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t254;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t256 = ($t255 < 1);
if ($t256) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t257 = ($l8 < 1);
if ($t257) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(((\abs(($l1 - $l2))) < (0.5)));
break 18;
} while (false);
do {
$t258 = $l5 & 1;
if ($t258) { break 1; }
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t260 = ($t259 < 1);
if ($t260) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t261 = ($l8 < 1);
if ($t261) { break 18; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
break 18;
} while (false);
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t262 = \ord($__bloodpdfEngineM[$addr]);
$t263 = ($t262 !== 1);
if ($t263) { break 10; }
if (($addr = $l6 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t264 = \ord($__bloodpdfEngineM[$addr]);
$t265 = ($t264 !== 1);
if ($t265) { break 10; }
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t266;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t268 = ($t267 < 1);
if ($t268) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t269 = ($l8 < 1);
if ($t269) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l2 >= ($l1 + (-0.01))));
break 17;
} while (false);
do {
$t270 = $l5 & 1;
if ($t270) { break 1; }
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 < 1);
if ($t272) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t273 = ($l8 < 1);
if ($t273) { break 17; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
break 17;
} while (false);
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t274 = \ord($__bloodpdfEngineM[$addr]);
$t275 = ($t274 !== 1);
if ($t275) { break 9; }
if (($addr = $l6 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t276 = \ord($__bloodpdfEngineM[$addr]);
$t277 = ($t276 !== 1);
if ($t277) { break 9; }
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t278;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t280 = ($t279 < 1);
if ($t280) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t281 = ($l8 < 1);
if ($t281) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l2 <= ($l1 + (0.01))));
break 16;
} while (false);
do {
$t282 = $l5 & 1;
if ($t282) { break 1; }
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t284 = ($t283 < 1);
if ($t284) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t285 = ($l8 < 1);
if ($t285) { break 16; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
break 16;
} while (false);
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t286 = \ord($__bloodpdfEngineM[$addr]);
$t287 = ($t286 !== 1);
if ($t287) { break 8; }
if (($addr = $l6 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t288 = \ord($__bloodpdfEngineM[$addr]);
$t289 = ($t288 !== 1);
if ($t289) { break 8; }
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t290;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ($t291 < 1);
if ($t292) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t293 = ($l8 < 1);
if ($t293) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(((\abs(($l2 - $l1))) < (0.5)));
break 15;
} while (false);
$t294 = (($l4 & 1) === 0);
if ($t294) { break 6; }
$t295 = (($l5 & 1) === 0);
if ($t295) { break 8; }
break 6;
} while (false);
do {
$t296 = ($l8 < 1);
if ($t296) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t297;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$t299 = ((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t298) === 5);
if ($t299) { break 3; }
break 4;
} while (false);
F45::run(819416954, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(819416954, 512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t301 = F21::run(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t300, 1051663, 5);
$l0 = (int)(($t301 === 0));
} while (false);
$t302 = ($l8 < 1);
if ($t302) { break 9; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 9;
} while (false);
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t303;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l7 < -6917529027641081856));
$l12 = __add64((($l10) ? (((($l7 >> 56) & 255)) & 31) : $t304), -8);
$t305 = ((1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t305) { break 1; }
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t306;
do {
do {
$t307 = ($l12 & 0xFFFFFFFF);
if ($t307 === 0) { break 2; } elseif ($t307 === 1) { break 1; } else { break 2; }
} while (false);
$t308 = F21::run($l10, 1058036, 9);
$t309 = $t308;
if ($t309) { break 2; }
do {
$t310 = ($l7 < 1);
if ($t310) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t311 = ($l8 < 1);
if ($t311) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 > $l2));
break 9;
} while (false);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t313 = ($t312 !== 8388342925162082160);
if ($t313) { break 1; }
do {
$t314 = ($l7 < 1);
if ($t314) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
do {
$t315 = ($l8 < 1);
if ($t315) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l2 >= $l1));
break 8;
} while (false);
$l10 = 0;
do {
do {
$l7 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$l9 = (\is_int($v64 = $l7 + -5) ? $v64 : __add64($l7, -5));
$t316 = !((11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t316) { break 1; }
$t317 = ($l7 !== 22);
if ($t317) { break 2; }
$t318 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1054489, 22);
$t319 = $t318;
if ($t319) { break 2; }
do {
$t320 = ($l8 < 1);
if ($t320) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t321;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$t323 = ((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t322) !== 13);
if ($t323) { break 1; }
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t325 = F21::run(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t324, 1059085, 13);
$l0 = (int)(($t325 === 0));
} while (false);
$t326 = ($l8 < 1);
if ($t326) { break 9; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 9;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t327 = ($l9 & 0xFFFFFFFF);
if ($t327 === 0) { break 4; } elseif ($t327 === 1) { break 9; } elseif ($t327 === 2) { break 1; } elseif ($t327 === 3) { break 9; } elseif ($t327 === 4) { break 3; } elseif ($t327 === 5) { break 9; } elseif ($t327 === 6) { break 6; } elseif ($t327 === 7) { break 9; } elseif ($t327 === 8) { break 2; } elseif ($t327 === 9) { break 9; } elseif ($t327 === 10) { break 9; } elseif ($t327 === 11) { break 8; } else { break 4; }
} while (false);
$t328 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1053537, 7);
$t329 = ($t328 === 0);
if ($t329) { break 6; }
break 8;
} while (false);
$t330 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1052549, 13);
$t331 = $t330;
if ($t331) { break 7; }
do {
$t332 = ($l8 < 1);
if ($t332) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t333;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$t335 = ((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t334) !== 4);
if ($t335) { break 1; }
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t337 = __loadI32((($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t336));
$l0 = (int)(($t337 === 1701736302));
} while (false);
$t338 = ($l8 < 1);
if ($t338) { break 14; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 14;
} while (false);
$t339 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1053498, 9);
$t340 = $t339;
if ($t340) { break 6; }
break 2;
} while (false);
$t341 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1053502, 5);
$t342 = $t341;
if ($t342) { break 5; }
} while (false);
do {
$t343 = ($l8 < 1);
if ($t343) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t344;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$t346 = ((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t345) !== 5);
if ($t346) { break 1; }
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t348 = F21::run(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t347, 1053502, 5);
$l0 = (int)(($t348 === 0));
} while (false);
$t349 = ($l8 < 1);
if ($t349) { break 11; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 11;
} while (false);
$l0 = (($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0;
$t350 = F21::run($l0, 1053533, 11);
$t351 = ($t350 === 0);
if ($t351) { break 1; }
$t352 = F21::run($l0, 1050614, 11);
$l10 = (int)(($t352 === 0));
break 3;
} while (false);
do {
$t353 = ($l8 < 1);
if ($t353) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t354;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$t356 = ((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t355) !== 4);
if ($t356) { break 1; }
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t358 = __loadI32((($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t357));
$l0 = (int)(($t358 === 1701734758));
} while (false);
$t359 = ($l8 < 1);
if ($t359) { break 9; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 9;
} while (false);
$t360 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1050640, 16);
$t361 = $t360;
if ($t361) { break 1; }
do {
$t362 = ($l8 < 1);
if ($t362) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t363;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$t365 = ((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t364) !== 13);
if ($t365) { break 1; }
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t367 = F21::run(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t366, 1059085, 13);
$l0 = (int)(($t367 === 0));
} while (false);
$t368 = ($l8 < 1);
if ($t368) { break 8; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t369 = ($l8 < 1);
if ($t369) { break 1; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
} while (false);
do {
$t370 = ($l10 === 0);
if ($t370) { break 1; }
$l0 = 0;
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t371;
if (($addr = $l6 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$t373 = ((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t372) !== 4);
if ($t373) { break 1; }
if (($addr = $l6 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t375 = __loadI32((($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t374));
$l0 = (int)(($t375 === 1650946675));
} while (false);
$t376 = ($l8 < 1);
if ($t376) { break 8; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 8;
} while (false);
$l0 = 0;
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t378 = ($t377 < 1);
if ($t378) { break 7; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
break 7;
} while (false);
do {
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t380 = ($t379 < 1);
if ($t380) { break 1; }
F64::run(($l6 + 776) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t381 = ($l8 < 1);
if ($t381) { break 6; }
F64::run(($l6 + 800) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l6 + 760) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t382 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t382;
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t383;
F1781::run(($l6 + 744) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
do {
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t384 = \ord($__bloodpdfEngineM[$addr]);
$t385 = ($t384 === 1);
if ($t385) { break 1; }
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l0, 3, $t386);
$l0 = 0;
break 6;
} while (false);
if (($addr = $l6 + 760) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t387 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t387;
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t388;
F1781::run(($l6 + 744) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
if (($addr = $l6 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l0, 3, $t389);
$l0 = 0;
if (($addr = $l6 + 744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t390 = \ord($__bloodpdfEngineM[$addr]);
$t391 = ($t390 !== 1);
if ($t391) { break 5; }
$t392 = $l4 & 1;
if ($t392) { break 5; }
$t393 = (($l14 & 1) === 0);
if ($t393) { break 5; }
if (($addr = $l6 + 760) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t394 = \ord($__bloodpdfEngineM[$addr]);
$t395 = $t394 & 1;
if ($t395) { break 5; }
if (($addr = $l6 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t396;
$t397 = F1782::run($l13, $l10, $l15);
$t398 = (($t397 & 1) === 0);
if ($t398) { break 5; }
$t399 = F1782::run($l15, $l11, $l1);
$l0 = $t399;
break 5;
} while (false);
$l7 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
} while (false);
$l0 = 0;
$l8 = $l7;
continue 1;
}
} while (false);
F45::run(819416954, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 896) & 0xFFFFFFFF;
return $l0;
}
}
