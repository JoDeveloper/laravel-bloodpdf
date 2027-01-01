<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1224 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l9 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t3;
} while (false);
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t6 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = F1726::run($l2, $l11);
$l12 = $t7;
if (($addr = $l11 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1727::run(($l9 + 408) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3, $l2, $l12, $t8);
do {
if (($addr = $l9 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 1; }
F343::run(($l1 + 3344) & 0xFFFFFFFF, 1051377, 0, 65, 0);
} while (false);
F142::run(($l9 + 376) & 0xFFFFFFFF, $l11, $l4);
F143::run(($l9 + 344) & 0xFFFFFFFF, $l11);
F507::run(($l9 + 312) & 0xFFFFFFFF, $l11, $l4);
$l13 = 1.0;
do {
if (($addr = $l9 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t12;
if (($addr = $l9 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t13;
if (($addr = $l9 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t14;
$l18 = (($l14 + $l15) + $l16) + $l17;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = (($l4 - $l18) - $t15) - $t16;
$t17 = ($l19 < (1.0));
if ($t17) { break 1; }
$t18 = ($l19 != $l19);
if ($t18) { break 1; }
$l13 = $l19;
$t19 = ($l19 != (1.0));
if ($t19) { break 1; }
$l13 = 1.0;
} while (false);
do {
do {
$t20 = (($l7 & 255) !== 1);
if ($t20) { break 1; }
$l13 = 0.0;
$l19 = $l8 - $l18;
$t21 = (((int)(($l19 >= (0.0)))) === 0);
if ($t21) { break 2; }
$l13 = $l19;
$t22 = ($l19 != (0.0));
if ($t22) { break 2; }
$l13 = 0.0;
break 2;
} while (false);
F508::run(($l9 + 40) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l4);
do {
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
$t25 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = F509::run($t25, \unpack('e', \pack('q', $t26))[1], $l15, $l14, $l17, $l16);
$l13 = $t27;
break 2;
} while (false);
if (($addr = $l9 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t28;
$t29 = ($l13 < $l19);
if ($t29) { break 1; }
$t30 = ($l19 != $l19);
if ($t30) { break 1; }
do {
$t31 = ($l13 == $l19);
if ($t31) { break 1; }
$l13 = $l19;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
$l19 = 0.01;
$t32 = F510::run($l11, $l13, $l4, $l15, $l14, $l17, $l16);
$l20 = $t32;
do {
if (($addr = $l9 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t33;
$t34 = ($l16 < (0.01));
if ($t34) { break 1; }
$t35 = ($l16 != $l16);
if ($t35) { break 1; }
$l19 = $l16;
$t36 = ($l16 != (0.01));
if ($t36) { break 1; }
$l19 = 0.01;
} while (false);
$l8 = 1.0;
do {
$l13 = __fdiv($l20, $l19);
$t37 = ($l13 > (1.0));
if ($t37) { break 1; }
$t38 = ($l13 != $l13);
if ($t38) { break 1; }
$l8 = $l13;
$t39 = ($l13 != (1.0));
if ($t39) { break 1; }
$l8 = 1.0;
} while (false);
$l21 = ($l9 + 176) & 0xFFFFFFFF;
$l22 = ($l9 + 144) & 0xFFFFFFFF;
F508::run(($l9 + 24) & 0xFFFFFFFF, ($l11 + 1472) & 0xFFFFFFFF, $l5);
if (($addr = $l9 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t40;
if (($addr = $l9 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l17 + $t41;
do {
do {
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 !== 1);
if ($t43) { break 1; }
$l23 = $l8 * $l13;
$t44 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t46;
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t47;
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t48;
if (($addr = $l9 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t49;
$t50 = F1188::run($t44, \unpack('e', \pack('q', $t45))[1], $l14, $l24, $l15, $l25);
$l19 = $t50;
break 2;
} while (false);
if (($addr = $l9 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t51;
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t52;
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t53;
if (($addr = $l9 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t54;
$l23 = $l8 * $l13;
$l19 = $l23;
} while (false);
$t55 = F1113::run($l11, $l19, $l5, $l14, $l24, $l15, $l25);
$l19 = $t55;
$l5 = $l18 + $l20;
F1958::run($l11, $l4, $l5, $l7, ($l9 + 312) & 0xFFFFFFFF);
if (($addr = $l9 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t56);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t57);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t58);
if (($addr = $l9 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 24, $t59);
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t60);
if (($addr = $l9 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t61);
if (($addr = $l9 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t62);
if (($addr = $l9 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 24, $t63);
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 136, $t64);
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 128, $t65);
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 120, $t66);
if (($addr = $l9 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 112, $t67);
$t68 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF);
$l21 = $t68;
__storeI64($l9 + 88, 0);
__storeI64($l9 + 80, 0);
__storeF64($l9 + 104, ((($l19 + $l14) + $l24) + $l15) + $l25);
__storeF64($l9 + 96, $l5);
__storeI64($l9 + 56, 0);
__storeI64($l9 + 64, 0);
__storeI64($l9 + 72, 0);
F145::run(($l9 + 208) & 0xFFFFFFFF, 13, ($l9 + 80) & 0xFFFFFFFF, $l10, $l21, 0, 0, ($l9 + 56) & 0xFFFFFFFF);
$l4 = (($l19 < $l23)) ? (__fdiv($l19, $l13)) : $l8;
$l8 = ($l19 - ($l13 * $l4)) * (0.5);
do {
$t69 = (((int)(($l4 > (0.0)))) === 0);
if ($t69) { break 1; }
$t70 = F147::run(($l9 + 208) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l26 = $t70;
__storeI64($l9 + 776, 0);
__storeI64($l9 + 784, 0);
__storeI64($l9 + 792, 0);
$l27 = ($l11 + 3028) & 0xFFFFFFFF;
$l20 = ($l20 - ($l4 * $l16)) * (0.5);
if (($addr = $l11 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t71;
if (($addr = $l9 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t72;
if (($addr = $l9 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t73;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t74 = ($l28 === 0);
if ($t74) { break 2; }
$t75 = __loadF64((($l21 + 24) & 0xFFFFFFFF));
$l13 = $l20 + ($l4 * $t75);
$t76 = __loadF64((($l21 + 32) & 0xFFFFFFFF));
$l19 = $l8 + ($l4 * ($l17 + $t76));
do {
do {
$t77 = __loadI328U((($l21 + 64) & 0xFFFFFFFF));
$t78 = ($t77 !== 1);
if ($t78) { break 1; }
$t79 = __loadF64((($l21 + 40) & 0xFFFFFFFF));
$l15 = $t79;
$t80 = __loadF64((($l21 + 56) & 0xFFFFFFFF));
$l16 = $t80;
$t81 = __loadF64((($l21 + 48) & 0xFFFFFFFF));
$l14 = $t81;
F75::run(($l9 + 8) & 0xFFFFFFFF, 0, 12, 0, 56, 2799636351);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t82;
if (($addr = $l9 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t83;
__storeF64($l22 + 8, $l13);
__storeI328($l22, 0);
__storeI328((($l22 + 672) & 0xFFFFFFFF), 3);
$l14 = $l4 * $l14;
__storeF64((($l22 + 624) & 0xFFFFFFFF), $l13 + ($l14 * (0.02)));
__storeI328((($l22 + 616) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 568) & 0xFFFFFFFF), $l13 + ($l14 * (0.14)));
__storeI328((($l22 + 560) & 0xFFFFFFFF), 1);
$l5 = $l4 * $l16;
$l16 = $l19 + $l5;
__storeF64((($l22 + 520) & 0xFFFFFFFF), $l16);
__storeF64((($l22 + 512) & 0xFFFFFFFF), $l13 + ($l14 * (0.41)));
__storeI328((($l22 + 504) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 464) & 0xFFFFFFFF), $l16);
__storeF64((($l22 + 456) & 0xFFFFFFFF), $l13 + ($l14 * (0.47)));
__storeI328((($l22 + 448) & 0xFFFFFFFF), 1);
$l15 = $l4 * $l15;
$l24 = $l19 + ($l15 * (0.065));
__storeF64((($l22 + 408) & 0xFFFFFFFF), $l24);
__storeF64((($l22 + 400) & 0xFFFFFFFF), $l13 + ($l14 * (0.92)));
__storeI328((($l22 + 392) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 352) & 0xFFFFFFFF), $l24);
$l24 = $l13 + $l14;
__storeF64((($l22 + 344) & 0xFFFFFFFF), $l24);
__storeI328((($l22 + 336) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 296) & 0xFFFFFFFF), $l19);
__storeF64((($l22 + 288) & 0xFFFFFFFF), $l24);
__storeI328((($l22 + 280) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 240) & 0xFFFFFFFF), $l19);
__storeF64((($l22 + 232) & 0xFFFFFFFF), $l13 + ($l14 * (0.87)));
__storeI328((($l22 + 224) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 184) & 0xFFFFFFFF), $l16 + ($l15 * (-0.19)));
__storeF64((($l22 + 176) & 0xFFFFFFFF), $l13 + ($l14 * (0.45)));
__storeI328((($l22 + 168) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 120) & 0xFFFFFFFF), $l13 + ($l14 * (0.22)));
__storeI328((($l22 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l22 + 64) & 0xFFFFFFFF), $l13 + ($l14 * (0.17)));
__storeI328((($l22 + 56) & 0xFFFFFFFF), 1);
$l13 = $l19 + ($l5 * (0.57));
__storeF64((($l22 + 632) & 0xFFFFFFFF), $l13 + ($l15 * (0.12)));
__storeF64((($l22 + 576) & 0xFFFFFFFF), $l13 + ($l15 * (0.05)));
$l19 = $l13 + ($l15 * (-0.03));
__storeF64((($l22 + 128) & 0xFFFFFFFF), $l19);
__storeF64((($l22 + 72) & 0xFFFFFFFF), $l19);
__storeF64($l22 + 16, $l13 + ($l15 * (0.08)));
$t84 = F280::run(($l9 + 776) & 0xFFFFFFFF, 624, 3735265531);
$l10 = $t84;
__storeI64($l10 + 552, 0);
__storeI64($l10 + 544, $l29);
__storeI64($l10 + 536, 13);
__storeI32($l10 + 532, 0);
__storeI32($l10 + 528, $l22);
__storeI328($l10 + 488, 0);
__storeI328($l10 + 408, 0);
__storeI328($l10 + 328, 0);
__storeI328($l10 + 168, 0);
__storeI328($l10 + 8, 0);
__storeI328($l10, 24);
__storeI64($l10 + 560, 0);
__storeI64($l10 + 568, 0);
__storeI32($l10 + 609, $l7);
__storeI328($l10 + 608, 1);
__storeI64($l10 + 600, 4607182418800017408);
__storeI64($l10 + 592, 4607182418800017408);
__storeI64($l10 + 584, 0);
__storeI64($l10 + 576, 4607182418800017408);
__storeI328($l10 + 621, 0);
__storeI64($l10 + 613, 0);
break 2;
} while (false);
do {
$t85 = __loadI64((($l21 + 16) & 0xFFFFFFFF));
$l29 = $t85;
$t86 = __loadI64((($l21 + 8) & 0xFFFFFFFF));
$t87 = (((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t86) !== 0);
if ($t87) { break 1; }
$t88 = __loadF64((($l21 + 48) & 0xFFFFFFFF));
$l14 = $t88;
$t89 = __loadF64((($l21 + 56) & 0xFFFFFFFF));
$l15 = $t89;
$t90 = __loadF64((($l21 + 40) & 0xFFFFFFFF));
$l16 = $t90;
$t91 = F280::run(($l9 + 776) & 0xFFFFFFFF, 624, 3735265531);
$l22 = $t91;
__storeI328($l22 + 56, 2);
__storeF64($l22 + 48, $l4 * $l16);
__storeF64($l22 + 16, $l19);
__storeF64($l22 + 8, $l13);
__storeI328($l22, 22);
__storeI32($l22 + 40, $l7);
__storeF64($l22 + 32, $l19 + ($l4 * $l15));
__storeF64($l22 + 24, $l13 + ($l4 * $l14));
break 2;
} while (false);
$t92 = __loadF64((($l21 + 40) & 0xFFFFFFFF));
F1313::run(($l9 + 464) & 0xFFFFFFFF, $l2, $l12, $l21, $l4 * $t92, $l27, $l13, $l19, 0.0, 0.0, 0, 0);
$t93 = F280::run(($l9 + 776) & 0xFFFFFFFF, 624, 3735265531);
$l22 = $t93;
__storeI328($l22, 25);
__copy($__bloodpdfEngineM, ($l22 + 8) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF, 312);
} while (false);
if (($addr = $l9 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 784, (\is_int($v64 = $t94 + 1) ? $v64 : __add64($t94, 1)));
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : __add64($l28, -1));
$l21 = ($l21 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t95;
$t96 = !(($l26 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t96) { break 3; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t97;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 !== 0);
if ($t99) { break 1; }
__storeI64($l9 + 480, 0);
__storeI64($l9 + 472, $l28);
__storeI32($l9 + 468, 0);
__storeI32($l9 + 464, $l21);
F148::run(($l9 + 464) & 0xFFFFFFFF, $l28, $l28, 2902859115);
if (($addr = $l9 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t100;
if (($addr = $l9 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t101;
if (($addr = $l9 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t102);
__storeI64($l1 + 3088, $l28);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l21);
} while (false);
$l21 = ($l21 + (__mul32((($l26 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l21 + 240) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l21 + 248) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = ($l21 + 256) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t103, $t104, $t105);
if (($addr = $l9 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t106);
if (($addr = $l9 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t107);
if (($addr = $l9 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t108);
if (($addr = $l9 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t109;
if (($addr = $l9 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l17 + $t110;
if (($addr = $l9 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t111;
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t112;
} while (false);
F872::run($l1, ($l9 + 208) & 0xFFFFFFFF, $l3, $l6);
do {
if (($addr = $l11 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = ($t113 * (0.258)) + $l17;
$t114 = ($l13 < $l19);
if ($t114) { break 1; }
$t115 = ($l19 != $l19);
if ($t115) { break 1; }
do {
$t116 = ($l13 == $l19);
if ($t116) { break 1; }
$l13 = $l19;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
if (($addr = $l9 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t117, $t118, $t119);
__copy($__bloodpdfEngineM, $l0, ($l9 + 208) & 0xFFFFFFFF, 104);
__storeF64($l0 + 104, ($l8 + ($l15 + $l14)) + ($l4 * $l13));
$__bloodpdfEngineG0 = ($l9 + 800) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1451429557, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1451429557, 219);
throw new \RuntimeException('wasm trap: unreachable');
}
}
