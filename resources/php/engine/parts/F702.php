<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F702 {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F694::run(($l2 + 304) & 0xFFFFFFFF, $l1);
__storeI64($l2 + 688, 0);
__storeI64($l2 + 696, 0);
__storeI64($l2 + 704, 0);
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 728, $t0);
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 720, $t1);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 712, $t2);
F688::run(($l2 + 664) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 59);
do {
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 < 1);
if ($t4) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
$l3 = ((($l2 + 328) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if (($addr = $l2 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
$l6 = $l5;
if (($addr = $l2 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$l1 = $l7;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l6 === 0);
if ($t8) { break 2; }
F65::run(($l2 + 280) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
__storeI64($l2 + 656, $l8);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
__storeI64($l2 + 648, $l9);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 640, $t11);
do {
do {
$t12 = (((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) === 0))) === 0);
if ($t12) { break 1; }
$t13 = ($l8 < 1);
if ($t13) { break 2; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
F1075::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 1240840);
do {
do {
do {
do {
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
F67::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 0, $l10);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 488, $t17);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 480, $t18);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 472, $t19);
F65::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t20;
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
if (($addr = $l2 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t22;
if (($addr = $l2 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t23;
do {
if (($addr = $l2 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 472) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 632, $l8);
__storeI64($l2 + 624, $l9);
__storeI32($l2 + 620, $l11);
__storeI32($l2 + 616, $l12);
do {
$t26 = F66::run(($l2 + 616) & 0xFFFFFFFF, 1240648);
$t27 = $t26 & 1;
if ($t27) { break 1; }
F670::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t28;
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t29;
if (($addr = $l2 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t30;
if (($addr = $l2 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t31;
do {
$t32 = ($l8 < 1);
if ($t32) { break 1; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 464, $l9);
__storeI64($l2 + 456, $l13);
__storeI32($l2 + 452, $l11);
__storeI32($l2 + 448, $l12);
F1974::run(($l2 + 168) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t33;
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t34;
if (($addr = $l2 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t35;
if (($addr = $l2 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t36;
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 608, $l8);
__storeI64($l2 + 600, $l9);
__storeI32($l2 + 596, $l11);
__storeI32($l2 + 592, $l12);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t39 = ($l10 === 0);
if ($t39) { break 9; }
if (($addr = $l2 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t40;
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, $l10, (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t41);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t42;
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t43;
if (($addr = $l2 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t44;
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t45;
do {
if (($addr = $l2 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 440, $l10);
__storeI64($l2 + 432, $l13);
__storeI32($l2 + 428, $l11);
__storeI32($l2 + 424, $l12);
F65::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t48;
__storeI64($l2 + 584, $l10);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t49;
__storeI64($l2 + 576, $l13);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 568, $t50);
do {
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
$t53 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1240648);
$l11 = $t53;
$t54 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) === 0);
if ($t54) { break 2; }
$t55 = ((int)((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l13) === 0))) & ($l11 ^ 1);
if ($t55) { break 2; }
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 560, $t56);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 552, $t57);
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 544, $t58);
F670::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 568) & 0xFFFFFFFF);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
__storeI64($l2 + 536, $l9);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 528, $t60);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 520, $t61);
$t62 = F887::run(($l2 + 520) & 0xFFFFFFFF, 1240960);
$l12 = $t62;
do {
$t63 = ($l9 < 1);
if ($t63) { break 1; }
F64::run(($l2 + 520) & 0xFFFFFFFF);
} while (false);
$t64 = (($l12 & 1) === 0);
if ($t64) { break 4; }
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t65;
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t66;
$l10 = (\is_int($v64 = $l9 + -9) ? $v64 : __add64($l9, -9));
$t67 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t67) { break 10; }
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, $l10);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 416, $t68);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 408, $t69);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 400, $t70);
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t71;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t72;
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t73;
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t74;
do {
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = ($t75 < 1);
if ($t76) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 512, $l9);
__storeI64($l2 + 504, $l10);
__storeI32($l2 + 500, $l12);
__storeI32($l2 + 496, $l14);
$t77 = F887::run(($l2 + 496) & 0xFFFFFFFF, 1240624);
$t78 = (($t77 & 1) === 0);
if ($t78) { break 3; }
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t79 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t79) { break 11; }
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, 0, $l10);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t80;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t81;
if (($addr = $l2 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t82;
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t83;
do {
if (($addr = $l2 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 < 1);
if ($t85) { break 1; }
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 392, $l9);
__storeI64($l2 + 384, $l10);
__storeI32($l2 + 380, $l12);
__storeI32($l2 + 376, $l14);
F65::run($l2, ($l2 + 376) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t86;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t87;
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t88;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t89;
do {
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run(($l2 + 376) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 < 1);
if ($t93) { break 1; }
F64::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 560, $l9);
__storeI64($l2 + 552, $l10);
__storeI32($l2 + 548, $l12);
__storeI32($l2 + 544, $l14);
$l12 = 1;
break 5;
} while (false);
if (($addr = $l2 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 < 1);
if ($t95) { break 5; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t96 = ($l10 < 1);
if ($t96) { break 1; }
F64::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$t97 = ($l8 < 1);
if ($t97) { break 4; }
F64::run(($l2 + 592) & 0xFFFFFFFF);
break 4;
} while (false);
$t98 = ($l9 < 1);
if ($t98) { break 1; }
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t99;
} while (false);
do {
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t101 = ($l11 ^ 4294967295) & ((int)((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t100) === 0)));
if ($t101) { break 1; }
if (($addr = $l2 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t102);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t103);
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t104);
if (($addr = $l2 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 344, $t105);
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 336, $t106);
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 328, $t107);
$t108 = F74::run(($l2 + 688) & 0xFFFFFFFF, 56, 3852920507);
$l11 = $t108;
__copy($__bloodpdfEngineM, $l11, ($l2 + 328) & 0xFFFFFFFF, 48);
__storeI328($l11 + 48, $l12);
break 2;
} while (false);
do {
$t109 = ($l9 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
$t110 = ($l8 < 1);
if ($t110) { break 1; }
F64::run(($l2 + 592) & 0xFFFFFFFF);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l7, $l5, $l4);
if (($addr = $l2 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t111);
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t112);
if (($addr = $l2 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t113);
$__bloodpdfEngineG0 = ($l2 + 736) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1926460253, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1926460253, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1926460253, 103);
throw new \RuntimeException('wasm trap: unreachable');
}
}
