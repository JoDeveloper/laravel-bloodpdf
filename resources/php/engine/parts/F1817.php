<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1817 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
do {
do {
do {
$t0 = ($l1 >= 65);
if ($t0) { break 1; }
F65::run(($l2 + 288) & 0xFFFFFFFF, $l0);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 728, $l4);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
__storeI64($l2 + 720, $l5);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 712, $t3);
do {
$t4 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0);
if ($t4) { break 1; }
$t5 = ($l4 < 1);
if ($t5) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
F704::run(($l2 + 312) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
do {
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
$t9 = ($l5 !== 0);
if ($t9) { break 1; }
F344::run($l7, 0, $l6);
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 < 1);
if ($t11) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t12 = F1971::run($l7, $l5, 1227696, 1, $l1);
$l3 = $t12 & 255;
$t13 = ($l3 === 2);
if ($t13) { break 1; }
F344::run($l7, $l5, $l6);
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 < 1);
if ($t15) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t16 = F1971::run($l7, $l5, 1227576, 0, $l1);
$l3 = $t16 & 255;
$t17 = ($l3 === 2);
if ($t17) { break 1; }
F344::run($l7, $l5, $l6);
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
$t20 = F299::run($l7, 1227480);
$l3 = $t20;
do {
$t21 = ($l5 === 1);
if ($t21) { break 1; }
$t22 = (($l3 & 1) === 0);
if ($t22) { break 1; }
do {
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 704, 0);
__storeI64($l2 + 696, 0);
__storeI64($l2 + 688, 0);
$l3 = ($l7 + 24) & 0xFFFFFFFF;
$l4 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l5 === $l4);
if ($t25) { break 2; }
do {
$t26 = !((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
F99::run(($l2 + 688) & 0xFFFFFFFF, 32);
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l8 = $t28;
$l0 = (int)(($l8 < -6917529027641081856));
$t29 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
F98::run(($l2 + 688) & 0xFFFFFFFF, ($l0) ? $l3 : $t27, ($l0) ? (((($l8 >> 56) & 255)) & 31) : $t29);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l7, $l5, $l6);
if (($addr = $l2 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t30;
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t31;
F639::run(($l2 + 8) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $l3, $l4);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t32;
__storeI64($l2 + 536, $l4);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 528, $t33);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 520, $t34);
do {
if (($addr = $l2 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 === 0);
if ($t36) { break 1; }
F85::run($l3);
} while (false);
$t37 = F1817::run(($l2 + 520) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF);
$l3 = $t37;
do {
$t38 = ($l4 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 520) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 ^ 1;
break 2;
} while (false);
F344::run($l7, $l5, $l6);
F670::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
__storeI64($l2 + 680, $l4);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 672, $t40);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 664, $t41);
$t42 = F66::run(($l2 + 664) & 0xFFFFFFFF, 1227720);
$l3 = $t42;
do {
$t43 = ($l4 < 1);
if ($t43) { break 1; }
F64::run(($l2 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t44 = (($l3 & 1) === 0);
if ($t44) { break 1; }
$t45 = F887::run(($l2 + 712) & 0xFFFFFFFF, 1244328);
$t46 = (($t45 & 1) === 0);
if ($t46) { break 1; }
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t47;
if (($addr = $l2 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t48;
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t49 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t49) { break 3; }
F67::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 9, $l5);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t50;
__storeI64($l2 + 512, $l4);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 504, $t51);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 496, $t52);
do {
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t55;
__storeI64($l2 + 656, $l5);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 648, $t56);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 640, $t57);
do {
$t58 = ($l4 < 1);
if ($t58) { break 1; }
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
F1760::run(($l2 + 408) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF);
do {
$t59 = ($l5 < 1);
if ($t59) { break 1; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = $t60;
if ($t61) { break 1; }
$l3 = 0;
break 3;
} while (false);
F1972::run(($l2 + 408) & 0xFFFFFFFF);
$l3 = 1;
break 2;
} while (false);
do {
do {
$t62 = F66::run(($l2 + 712) & 0xFFFFFFFF, 1235688);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 1; }
$t64 = F887::run(($l2 + 712) & 0xFFFFFFFF, 1244328);
$t65 = $t64 & 1;
if ($t65) { break 2; }
$l3 = 0;
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 < 1);
if ($t67) { break 3; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 3;
} while (false);
$l3 = 0;
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 < 1);
if ($t69) { break 2; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t70;
if (($addr = $l2 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t71;
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t72 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t72) { break 3; }
F67::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 1, $l5);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t73;
__storeI64($l2 + 400, $l4);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 392, $t74);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 384, $t75);
do {
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 384) & 0xFFFFFFFF);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t78;
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t79;
if (($addr = $l2 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t80;
if (($addr = $l2 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t81;
do {
$t82 = ($l4 < 1);
if ($t82) { break 1; }
F64::run(($l2 + 384) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 632, $l5);
__storeI64($l2 + 624, $l8);
__storeI32($l2 + 620, $l3);
__storeI32($l2 + 616, $l0);
F670::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t83;
__storeI64($l2 + 608, $l4);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 600, $t84);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 592, $t85);
do {
do {
do {
do {
do {
$t86 = F66::run(($l2 + 616) & 0xFFFFFFFF, 1235688);
$t87 = (($t86 & 1) === 0);
if ($t87) { break 1; }
$t88 = ($l4 >= 1);
if ($t88) { break 2; }
break 4;
} while (false);
do {
$t89 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1227504);
$t90 = (($t89 & 1) === 0);
if ($t90) { break 1; }
$t91 = ($l4 >= 1);
if ($t91) { break 2; }
break 4;
} while (false);
$t92 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1227744);
$t93 = (($t92 & 1) === 0);
if ($t93) { break 2; }
$t94 = ($l4 < 1);
if ($t94) { break 3; }
} while (false);
F64::run(($l2 + 592) & 0xFFFFFFFF);
break 2;
} while (false);
$t95 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1227720);
$l3 = $t95;
do {
$t96 = ($l4 < 1);
if ($t96) { break 1; }
F64::run(($l2 + 592) & 0xFFFFFFFF);
} while (false);
$t97 = (($l3 & 1) === 0);
if ($t97) { break 2; }
} while (false);
$t98 = F1817::run(($l2 + 616) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF);
$l3 = $t98;
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t100 = ($t99 < 1);
if ($t100) { break 2; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
break 2;
} while (false);
F1075::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, 1240840);
do {
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t101 !== 0);
if ($t102) { break 1; }
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t103;
F67::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, 0, $l5);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t104;
__storeI64($l2 + 376, $l8);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 368, $t105);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 360, $t106);
F65::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t107;
__storeI64($l2 + 584, $l4);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 576, $t108);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 568, $t109);
do {
$t110 = ($l8 < 1);
if ($t110) { break 1; }
F64::run(($l2 + 360) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t111 = ($l5 === 0);
if ($t111) { break 5; }
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t112;
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, $l5, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t113);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t114;
__storeI64($l2 + 352, $l5);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 344, $t115);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 336, $t116);
do {
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 < 1);
if ($t118) { break 1; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t119;
__storeI64($l2 + 560, $l8);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 552, $t120);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 544, $t121);
do {
$t122 = ($l5 < 1);
if ($t122) { break 1; }
F64::run(($l2 + 336) & 0xFFFFFFFF);
} while (false);
$t123 = F1973::run(($l2 + 568) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF);
$l3 = $t123;
do {
$t124 = ($l8 < 1);
if ($t124) { break 1; }
F64::run(($l2 + 544) & 0xFFFFFFFF);
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t125;
} while (false);
$t126 = ($l4 < 1);
if ($t126) { break 2; }
F64::run(($l2 + 568) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = 0;
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = ($t127 < 1);
if ($t128) { break 1; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 736) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
F45::run(269109559, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269109559, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269109559, 180);
throw new \RuntimeException('wasm trap: unreachable');
}
}
