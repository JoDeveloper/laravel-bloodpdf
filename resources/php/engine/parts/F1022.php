<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1022 {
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
$l19 = 0;
$l20 = 0;
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F704::run(($l4 + 312) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
do {
do {
do {
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = (((int)(($l7 === 0))) === 0);
if ($t3) { break 1; }
F344::run($l6, 0, $l5);
break 2;
} while (false);
$l8 = ((($l4 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l4 + 192) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ((($l4 + 224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI328($l4 + 624, 0);
$l11 = 400;
$l12 = 0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ((($l7 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l7;
$l1 = ($l6 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t4 = ($l15 === $l12);
if ($t4) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t5;
__storeI64($l4 + 304, $l16);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 296, $t6);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 288, $t7);
do {
do {
$t8 = ($l16 > 0);
if ($t8) { break 1; }
$t9 = ($l16 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 616, $t10);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 608, $t11);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 600, $t12);
F670::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t13;
__storeI64($l4 + 592, $l16);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t14;
__storeI64($l4 + 584, $l17);
if (($addr = $l4 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 580, $t15);
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t16;
__storeI32($l4 + 576, $l18);
do {
$l19 = (int)(($l16 < -6917529027641081856));
$l17 = __add64((($l19) ? (((($l16 >> 56) & 255)) & 31) : $l17), -6);
$t17 = ((4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$l18 = ($l19) ? (($l4 + 576) & 0xFFFFFFFF) : $l18;
do {
do {
do {
do {
$t18 = ($l17 & 0xFFFFFFFF);
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 5; } elseif ($t18 === 3) { break 5; } elseif ($t18 === 4) { break 4; } else { break 1; }
} while (false);
$t19 = F21::run($l18, 1059957, 6);
$t20 = $t19;
if ($t20) { break 2; }
do {
$t21 = ($l16 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$l14 = 1;
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 < 1);
if ($t23) { break 10; }
break 9;
} while (false);
$t24 = F21::run($l18, 1057427, 7);
$t25 = $t24;
if ($t25) { break 3; }
do {
$t26 = ($l16 < 1);
if ($t26) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$l14 = 2;
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 >= 1);
if ($t28) { break 8; }
break 9;
} while (false);
$t29 = F21::run($l18, 1055763, 6);
$t30 = $t29;
if ($t30) { break 2; }
do {
$t31 = ($l16 < 1);
if ($t31) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 5; }
break 4;
} while (false);
$t34 = F21::run($l18, 1052576, 10);
$t35 = $t34;
if ($t35) { break 1; }
do {
$t36 = ($l16 < 1);
if ($t36) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l13 = 1;
continue 8;
} while (false);
do {
$t39 = F383::run(1218968, ($l4 + 576) & 0xFFFFFFFF);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 1; }
do {
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$t43 = F1023::run(($l4 + 576) & 0xFFFFFFFF, $l3);
$l11 = $t43;
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 < 1);
if ($t45) { break 7; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
do {
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t46;
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (int)(($l16 < -6917529027641081856));
$t48 = ((($l18) ? (((($l16 >> 56) & 255)) & 31) : $t47) !== 6);
if ($t48) { break 1; }
if (($addr = $l4 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = F21::run(($l18) ? (($l4 + 576) & 0xFFFFFFFF) : $t49, 1055763, 6);
$t51 = ($t50 === 0);
if ($t51) { break 2; }
} while (false);
__storeI64($l4 + 400, 0);
__storeI64($l4 + 392, 118);
__storeI32($l4 + 388, 0);
__storeI32($l4 + 384, 1085098);
$t52 = F383::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
$l18 = $t52;
do {
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
$t55 = (($l18 & 1) === 0);
if ($t55) { break 2; }
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = ($t56 >= 1);
if ($t57) { break 4; }
break 5;
} while (false);
$t58 = ($l16 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 576) & 0xFFFFFFFF);
} while (false);
F688::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 600) & 0xFFFFFFFF, 47);
do {
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t61;
$t62 = ($l16 === 0);
if ($t62) { break 1; }
if (($addr = $l4 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t63;
F65::run(($l4 + 112) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 544, $t64);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 536, $t65);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 528, $t66);
F693::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t67;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t68;
do {
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F64::run(($l4 + 528) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t71 = ($l17 !== 1);
if ($t71) { break 1; }
do {
do {
$t72 = ($l16 === 1);
if ($t72) { break 1; }
F65::run(($l4 + 72) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t73;
__storeI64($l4 + 520, $l17);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t74;
__storeI64($l4 + 512, $l20);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 504, $t75);
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l16, $t76);
$t77 = (((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l20) === 0);
if ($t77) { break 2; }
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, $t78);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 272, $t79);
if (($addr = $l4 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t80;
__storeI64($l4 + 280, $l16);
__storeI328($l4 + 624, 1);
__storeI64($l4 + 648, $l16);
if (($addr = $l4 + 257) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 625, $t81);
if (($addr = $l4 + 265) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 633, $t82);
if (($addr = $l4 + 273) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 641, $t83);
$l17 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
break 6;
} while (false);
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, 1, $t84);
$l17 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t85 = !(($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t85) { break 5; }
do {
$l1 = ($l6 + (__mul32((($l17 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t86;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (int)(($l16 < -6917529027641081856));
$l16 = ($l18) ? (((($l16 >> 56) & 255)) & 31) : $t87;
$t88 = ($l16 !== 1);
if ($t88) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t90 = __loadI328U((($l18) ? $l1 : $t89));
$t91 = ($t90 === 47);
if ($t91) { break 4; }
} while (false);
$t92 = F66::run($l1, 1233480);
$t93 = (($t92 & 1) === 0);
if ($t93) { break 5; }
F67::run(($l4 + 48) & 0xFFFFFFFF, $l1, 1, $l16);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 376, $t94);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 368, $t95);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 360, $t96);
F65::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t97;
__storeI64($l4 + 496, $l16);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t98;
__storeI64($l4 + 488, $l17);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 480, $t99);
do {
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F64::run(($l4 + 360) & 0xFFFFFFFF);
} while (false);
$t102 = (((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l17) === 0);
if ($t102) { break 4; }
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, $t103);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 272, $t104);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t105;
__storeI64($l4 + 280, $l16);
__storeI328($l4 + 624, 1);
__storeI64($l4 + 648, $l16);
if (($addr = $l4 + 257) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 625, $t106);
if (($addr = $l4 + 265) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 633, $t107);
if (($addr = $l4 + 273) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 641, $t108);
$l17 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
break 5;
} while (false);
do {
$t109 = ($l17 < 1);
if ($t109) { break 1; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
$l16 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t110 = !(($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t110) { break 9; }
$l1 = ($l6 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t111);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t112);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t113);
do {
do {
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t114;
$t115 = ($l16 > 0);
if ($t115) { break 1; }
$t116 = ($l16 !== -5764607523034234880);
if ($t116) { break 2; }
} while (false);
F73::run($l10);
} while (false);
__storeI328($l4 + 224, 1);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 632, $t117);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 640, $t118);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 648, $t119);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 624, $t120);
$l17 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
break 4;
} while (false);
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l16, $t121);
break 8;
} while (false);
$l16 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
$t122 = !(($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t122) { break 7; }
$l1 = ($l6 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t123);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t124);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t125);
do {
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t126;
$t127 = ($l16 > 0);
if ($t127) { break 1; }
$t128 = ($l16 !== -5764607523034234880);
if ($t128) { break 2; }
} while (false);
F73::run($l9);
} while (false);
__storeI328($l4 + 192, 1);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 632, $t129);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 640, $t130);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 648, $t131);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 624, $t132);
$l17 = (\is_int($v64 = $l12 + 3) ? $v64 : __add64($l12, 3));
break 2;
} while (false);
do {
$t133 = ($l16 < 1);
if ($t133) { break 1; }
F64::run(($l4 + 480) & 0xFFFFFFFF);
} while (false);
$l16 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
$t134 = !(($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t134) { break 6; }
$l1 = ($l6 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t135);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t136);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t137);
do {
do {
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t138;
$t139 = ($l16 > 0);
if ($t139) { break 1; }
$t140 = ($l16 !== -5764607523034234880);
if ($t140) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI328($l4 + 160, 1);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 632, $t141);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 640, $t142);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 648, $t143);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 624, $t144);
$l17 = (\is_int($v64 = $l12 + 3) ? $v64 : __add64($l12, 3));
} while (false);
do {
do {
$t145 = !(($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t145) { break 1; }
__storeI64($l4 + 472, 0);
__storeI64($l4 + 464, 0);
__storeI64($l4 + 456, 0);
$l18 = __mul32((($l17 & 0xFFFFFFFF)), 24);
$l12 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t146 = ($l7 === $l12);
if ($t146) { break 3; }
do {
$t147 = !(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t147) { break 1; }
F99::run(($l4 + 456) & 0xFFFFFFFF, 32);
} while (false);
$l1 = ($l6 + $l18) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t149 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l16 = $t149;
$l19 = (int)(($l16 < -6917529027641081856));
$t150 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F98::run(($l4 + 456) & 0xFFFFFFFF, ($l19) ? $l1 : $t148, ($l19) ? (((($l16 >> 56) & 255)) & 31) : $t150);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l18 = ($l18 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = ($t151 !== 1);
if ($t152) { break 6; }
F1024::run(($l4 + 624) & 0xFFFFFFFF);
break 6;
} while (false);
F344::run($l6, $l7, $l5);
if (($addr = $l4 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t153;
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t154;
F639::run($l4, (($l12 === 0)) ? 1298688 : $l1, $l12);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t155;
__storeI64($l4 + 352, $l12);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 344, $t156);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 336, $t157);
do {
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t159 = ($t158 === 0);
if ($t159) { break 1; }
F85::run($l1);
} while (false);
F1025::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF);
do {
$t160 = ($l12 < 1);
if ($t160) { break 1; }
F64::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t161;
$t162 = ($l12 !== 0);
if ($t162) { break 1; }
if (($addr = $l4 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t163, 0, $t164);
$l1 = 0;
if (($addr = $l4 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$t166 = ($t165 !== 1);
if ($t166) { break 14; }
F1024::run(($l4 + 624) & 0xFFFFFFFF);
break 14;
} while (false);
do {
if (($addr = $l4 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t167 = \ord($__bloodpdfEngineM[$addr]);
$t168 = ($t167 === 0);
if ($t168) { break 1; }
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 424, $t169);
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 416, $t170);
if (($addr = $l4 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 408, $t171);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t173 = F1026::run($l0, ($l4 + 408) & 0xFFFFFFFF, $t172, $l2);
$l1 = $t173;
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = ($t174 >= 1);
if ($t175) { break 3; }
break 4;
} while (false);
__storeI3216($l0 + 3050, 257);
__storeI64($l0 + 2816, 4608533498688228557);
break 4;
} while (false);
F48::run(899950532, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
$t176 = $l1 & 1;
if ($t176) { break 1; }
if (($addr = $l4 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t177, $l12, $t178);
break 9;
} while (false);
__storeI3216($l0 + 3102, 0);
__storeI328($l0 + 3101, $l13);
__storeI3216($l0 + 3012, $l11);
__storeI328($l0 + 3049, $l14);
__storeI64($l0 + 2808, $l15);
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t179, $t180, $t181);
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1968, $t182);
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1960, $t183);
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1952, $t184);
$l1 = 1;
break 9;
} while (false);
F344::run($l6, $l7, $l5);
break 7;
} while (false);
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
F64::run(($l4 + 600) & 0xFFFFFFFF);
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
$l1 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
return $l1;
}
}
