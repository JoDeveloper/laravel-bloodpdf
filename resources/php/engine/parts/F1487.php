<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1487 {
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
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l6 = ($__bloodpdfEngineG0 - 6960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
if (($addr = $l2 + 3108) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t0;
if (($addr = $l0 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l8 = ((int)(($l7 !== 0))) & ((int)(($t1 !== 0)));
$t2 = ($l8 === 0);
if ($t2) { break 1; }
if (($addr = $l2 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
__storeI64($l6 + 16, $l9);
if (($addr = $l2 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t4);
if (($addr = $l2 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t5);
$l5 = ($l4 & 255) ? $l5 : (0.0);
$l4 = (int)(($l7 === 2));
do {
do {
$t6 = ($l9 > 0);
if ($t6) { break 1; }
$t7 = ($l9 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run($l6);
} while (false);
__storeI32($l6 + 48, $l1);
__storeI328($l6 + 52, $l4);
__storeF64($l6 + 32, $l5);
__storeF64($l6 + 24, $l3);
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 40, $t8);
$t9 = F74::run(($l0 + 3296) & 0xFFFFFFFF, 56, 403783513);
__copy($__bloodpdfEngineM, $t9, $l6, 56);
if (($addr = $l0 + 3304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
$l2 = (int)(($l10 === 0));
$t11 = $l2;
if ($t11) { break 1; }
if (($addr = $l0 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = (($t12 & 255) === 0);
if ($t13) { break 1; }
if (($addr = $l0 + 3296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l2) ? 1298688 : $t14;
if (($addr = $l0 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l0 + 3520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
__copy($__bloodpdfEngineM, ($l6 + 400) & 0xFFFFFFFF, ($l0 + 320) & 0xFFFFFFFF, 168);
F786::run(($l6 + 400) & 0xFFFFFFFF);
if (($addr = $l6 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
if (($addr = $l6 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
if (($addr = $l6 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t19;
if (($addr = $l6 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l6 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t21;
if (($addr = $l6 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t22;
if (($addr = $l6 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t23;
if (($addr = $l6 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t24;
if (($addr = $l6 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
if (($addr = $l6 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t26;
if (($addr = $l6 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t27;
if (($addr = $l6 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t28;
if (($addr = $l6 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t29;
if (($addr = $l6 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t30;
if (($addr = $l6 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t31;
if (($addr = $l6 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t32;
if (($addr = $l6 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t33;
if (($addr = $l6 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t34;
if (($addr = $l6 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t35;
if (($addr = $l6 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t36;
if (($addr = $l6 + 400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t37;
if (($addr = $l0 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 6928, $t38);
if (($addr = $l0 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 6920, $t39);
if (($addr = $l0 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 6912, $t40);
if (($addr = $l0 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 6904, $t41);
F2107::run(($l6 + 6904) & 0xFFFFFFFF);
F365::run(($l6 + 6440) & 0xFFFFFFFF, ($l6 + 400) & 0xFFFFFFFF);
F366::run($l28, $l27, $l26);
F2108::run($l25, $l24, $l23);
F387::run($l22, $l21, $l20);
F344::run($l19, $l18, $l17);
F506::run($l7, $l16, $l15);
F390::run($l2, $l14, $l9);
$l29 = ($l0 + 1472) & 0xFFFFFFFF;
if (($addr = $l6 + 6896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 6897) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 6898) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 6899) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
F1644::run(($l6 + 6200) & 0xFFFFFFFF, $l29, ($l6 + 6696) & 0xFFFFFFFF, 4294967295, 0, 4294967295, 0, $t42, $t43, $t44, $t45);
__fill($__bloodpdfEngineM, ($l6 + 6096) & 0xFFFFFFFF, 0, 97);
__fill($__bloodpdfEngineM, ($l6 + 5936) & 0xFFFFFFFF, 0, 129);
$l9 = $l13;
$l2 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l9 === 0);
if ($t46) { break 2; }
__copy($__bloodpdfEngineM, ($l6 + 952) & 0xFFFFFFFF, $l2, 80);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
F684::run(($l6 + 952) & 0xFFFFFFFF);
F970::run(($l6 + 5936) & 0xFFFFFFFF, ($l6 + 952) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F2109::run($l4, $l13, $l12);
__storeI64($l6 + 5928, 0);
__storeI64($l6 + 5920, 0);
__storeI64($l6 + 5912, 0);
$l2 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l2 === 4294967295);
if ($t47) { break 2; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = !(($l2 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN));
if ($t49) { break 2; }
$t50 = F74::run(($l6 + 5912) & 0xFFFFFFFF, 4, 1377830443);
__storeI32($t50, $l2);
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t52 = __loadI32((($t51 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l2 = $t52;
continue 1;
}
} while (false);
__storeI64($l6 + 5896, 4624971637328130867);
__storeI64($l6 + 5904, 4622945017495814144);
__fill($__bloodpdfEngineM, ($l6 + 5768) & 0xFFFFFFFF, 0, 128);
__storeI64($l6 + 5760, 0);
__storeI64($l6 + 5752, 0);
__storeI64($l6 + 5744, 0);
$t53 = F292::run(64, 4, 1377830443);
$l2 = ($t53 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l2, 255, 256);
__storeI64($l6 + 5736, 64);
__storeI64($l6 + 5728, 64);
__storeI32($l6 + 5724, 0);
__storeI32($l6 + 5720, $l2);
__storeI64($l6 + 5696, 0);
__storeI64($l6 + 5704, 0);
__storeI64($l6 + 5712, 0);
__storeI64($l6 + 5672, 0);
__storeI64($l6 + 5680, 0);
__storeI64($l6 + 5688, 0);
__storeI64($l6 + 5648, 0);
__storeI64($l6 + 5656, 0);
__storeI64($l6 + 5664, 0);
__storeI64($l6 + 5624, 0);
__storeI64($l6 + 5632, 0);
__storeI64($l6 + 5640, 0);
__storeI64($l6 + 5600, 0);
__storeI64($l6 + 5608, 0);
__storeI64($l6 + 5616, 0);
__storeI64($l6 + 5592, 0);
__storeI64($l6 + 5584, 0);
__storeI64($l6 + 5576, 0);
__storeI64($l6 + 5568, 0);
__storeI64($l6 + 5560, 0);
__storeI64($l6 + 5552, 0);
__storeI64($l6 + 5544, 0);
__storeI64($l6 + 5536, 0);
__storeI64($l6 + 5528, 0);
__storeI64($l6 + 5520, 0);
__storeI64($l6 + 5512, 0);
__storeI64($l6 + 5504, 0);
__storeI64($l6 + 5496, 0);
__storeI64($l6 + 5488, 0);
__storeI64($l6 + 5480, 0);
__storeI64($l6 + 5456, 0);
__storeI64($l6 + 5464, 0);
__storeI64($l6 + 5472, 0);
__storeI64($l6 + 5448, 0);
__storeI64($l6 + 5440, 0);
__storeI64($l6 + 5432, 0);
__storeI64($l6 + 5424, 0);
__storeI64($l6 + 5416, 0);
__storeI64($l6 + 5408, 0);
__storeI64($l6 + 5400, 0);
__storeI64($l6 + 5392, 0);
__storeI64($l6 + 5384, 0);
__storeI64($l6 + 5376, 0);
__storeI64($l6 + 5368, 0);
__storeI64($l6 + 5360, 0);
__storeI64($l6 + 5352, 0);
__storeI64($l6 + 5344, 0);
__storeI64($l6 + 5336, 0);
__storeI64($l6 + 5328, 0);
__storeI64($l6 + 5320, 0);
__storeI64($l6 + 5312, 0);
__copy($__bloodpdfEngineM, ($l6 + 5000) & 0xFFFFFFFF, $l0, 312);
F2110::run(($l6 + 5000) & 0xFFFFFFFF);
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 4992, $t54);
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 4984, $t55);
if (($addr = $l0 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 4976, $t56);
F500::run(($l6 + 4976) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l6 + 4848) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4720) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4592) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4464) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4336) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4208) & 0xFFFFFFFF, 0, 128);
__fill($__bloodpdfEngineM, ($l6 + 4080) & 0xFFFFFFFF, 0, 128);
$l25 = ($l0 + 1416) & 0xFFFFFFFF;
if (($addr = $l6 + 5920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t57;
if (($addr = $l6 + 5912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t58;
$l4 = ((((((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l30) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
if (($addr = $l6 + 6428) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l31 = $t59 & 65535;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t60 = ($l9 === 0);
if ($t60) { break 1; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t62;
$l13 = $l2;
$t63 = !(($l13 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN));
if ($t63) { break 7; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t64 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = ($t65 !== 1);
if ($t66) { break 4; }
if (($addr = $l7 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t67;
$l19 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = !(($l13 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN));
if ($t69) { break 1; }
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t71 = __loadI32((($t70 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t71;
} while (false);
if (($addr = $l7 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l28 = $t72;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t73;
F497::run(($l6 + 952) & 0xFFFFFFFF, $l0, $l19);
$t74 = (($l22 & 1) === 0);
if ($t74) { break 2; }
F865::run(($l6 + 952) & 0xFFFFFFFF);
break 3;
} while (false);
F322::run(0, 0, 0);
F622::run(($l6 + 4080) & 0xFFFFFFFF);
F622::run(($l6 + 4208) & 0xFFFFFFFF);
F622::run(($l6 + 4336) & 0xFFFFFFFF);
F622::run(($l6 + 4464) & 0xFFFFFFFF);
F622::run(($l6 + 4592) & 0xFFFFFFFF);
F622::run(($l6 + 4720) & 0xFFFFFFFF);
F622::run(($l6 + 4848) & 0xFFFFFFFF);
do {
if (($addr = $l6 + 4992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = ($t75 === 0);
if ($t76) { break 1; }
$t77 = __loadI6432U($l6 + 4976);
F85::run($t77);
} while (false);
F438::run(($l6 + 5000) & 0xFFFFFFFF);
do {
if (($addr = $l6 + 5928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 === 0);
if ($t79) { break 1; }
F85::run($l30);
} while (false);
__storeI64($l6 + 944, 0);
__storeI64($l6 + 936, 0);
__storeI64($l6 + 928, 0);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t80;
$t81 = (($l1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t81) { break 5; }
if (($addr = $l6 + 5312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t82, $t83, $t84);
if (($addr = $l6 + 5336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t85, $t86, $t87);
if (($addr = $l6 + 5360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t88, $t89, $t90);
if (($addr = $l6 + 5384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t91, $t92, $t93);
if (($addr = $l6 + 5408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t94, $t95, $t96);
if (($addr = $l6 + 5432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t97, $t98, $t99);
if (($addr = $l6 + 5456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t100, $t101, $t102);
if (($addr = $l6 + 5480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t103, $t104, $t105);
do {
if (($addr = $l6 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$t108 = __loadI6432U($l6 + 5504);
F85::run($t108);
} while (false);
do {
if (($addr = $l6 + 5544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = ($t109 === 0);
if ($t110) { break 1; }
$t111 = __loadI6432U($l6 + 5528);
F85::run($t111);
} while (false);
do {
if (($addr = $l6 + 5568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI6432U($l6 + 5552);
F85::run($t114);
} while (false);
do {
if (($addr = $l6 + 5592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$t117 = __loadI6432U($l6 + 5576);
F85::run($t117);
} while (false);
do {
if (($addr = $l6 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$t120 = __loadI6432U($l6 + 5600);
F85::run($t120);
} while (false);
do {
if (($addr = $l6 + 5640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 === 0);
if ($t122) { break 1; }
$t123 = __loadI6432U($l6 + 5624);
F85::run($t123);
} while (false);
do {
if (($addr = $l6 + 5664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$t126 = __loadI6432U($l6 + 5648);
F85::run($t126);
} while (false);
do {
if (($addr = $l6 + 5688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = __loadI6432U($l6 + 5672);
F85::run($t129);
} while (false);
if (($addr = $l6 + 5696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1784::run($t130, $t131, $t132);
do {
if (($addr = $l6 + 5736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t134 = ($t133 === 0);
if ($t134) { break 1; }
$t135 = __loadI6432U($l6 + 5720);
F85::run($t135);
} while (false);
if (($addr = $l6 + 5744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F988::run($t136, $t137, $t138);
F622::run(($l6 + 5768) & 0xFFFFFFFF);
F2111::run(($l6 + 5936) & 0xFFFFFFFF);
F1642::run(($l6 + 6200) & 0xFFFFFFFF);
F1759::run(($l6 + 6440) & 0xFFFFFFFF);
if (($addr = $l6 + 6904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 6912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 6920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2112::run($t139, $t140, $t141);
break 7;
} while (false);
do {
$t142 = (($l28 & 65535) !== $l31);
if ($t142) { break 1; }
if (($addr = $l6 + 3760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t143;
__storeF64($l6 + 5904, $l32);
if (($addr = $l6 + 3768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t144;
if (($addr = $l6 + 4002) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t145;
F865::run(($l6 + 952) & 0xFFFFFFFF);
__storeF64($l6 + 5896, ($l19) ? ($l32 * $l33) : $l33);
break 2;
} while (false);
F865::run(($l6 + 952) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 384, 0);
__storeI64($l6 + 376, 0);
__storeI64($l6 + 368, 0);
__storeI64($l6 + 392, 4294967295);
$t146 = F975::run($l29, ($l6 + 6200) & 0xFFFFFFFF, ($l6 + 6440) & 0xFFFFFFFF, $l2, (($l7 === 4294967295)) ? $l2 : $l7, 4294967295, 1298688, 0, ($l6 + 368) & 0xFFFFFFFF, 0, ($l6 + 5904) & 0xFFFFFFFF, ($l6 + 5896) & 0xFFFFFFFF, $l3, $l5, ($l6 + 5000) & 0xFFFFFFFF, ($l6 + 4976) & 0xFFFFFFFF, ($l6 + 4848) & 0xFFFFFFFF, ($l6 + 4720) & 0xFFFFFFFF, ($l6 + 4592) & 0xFFFFFFFF, ($l6 + 4464) & 0xFFFFFFFF, ($l6 + 4336) & 0xFFFFFFFF, ($l6 + 4208) & 0xFFFFFFFF, ($l6 + 4080) & 0xFFFFFFFF, ($l6 + 5936) & 0xFFFFFFFF, ($l6 + 5768) & 0xFFFFFFFF, ($l6 + 5744) & 0xFFFFFFFF, ($l6 + 5720) & 0xFFFFFFFF, ($l6 + 5696) & 0xFFFFFFFF, ($l6 + 5672) & 0xFFFFFFFF, ($l6 + 5648) & 0xFFFFFFFF, ($l6 + 5624) & 0xFFFFFFFF, ($l6 + 5600) & 0xFFFFFFFF, ($l6 + 5576) & 0xFFFFFFFF, ($l6 + 5552) & 0xFFFFFFFF, ($l6 + 5528) & 0xFFFFFFFF, ($l6 + 5504) & 0xFFFFFFFF, ($l6 + 5480) & 0xFFFFFFFF, ($l6 + 5456) & 0xFFFFFFFF, ($l6 + 5432) & 0xFFFFFFFF, ($l6 + 5408) & 0xFFFFFFFF, ($l6 + 5384) & 0xFFFFFFFF, ($l6 + 5360) & 0xFFFFFFFF, ($l6 + 5336) & 0xFFFFFFFF, ($l6 + 5312) & 0xFFFFFFFF, ($l6 + 6904) & 0xFFFFFFFF);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 920, 0);
__storeI64($l6 + 912, 0);
__storeI64($l6 + 904, 0);
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t147;
$l4 = 4;
$l2 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = __loadI32((((($l19 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF));
$l2 = $t148;
$t149 = ($l2 === 4294967295);
if ($t149) { break 2; }
$t150 = F74::run(($l6 + 904) & 0xFFFFFFFF, 4, 1377830443);
__storeI32($t150, $l2);
$l4 = 8;
$t151 = (($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t151) { continue 1; }
break;
}
F48::run(688915221, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t152;
if (($addr = $l6 + 904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t153;
$l2 = ((((((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l22) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t154 = ($l9 === 0);
if ($t154) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t155;
$t156 = F74::run(($l6 + 928) & 0xFFFFFFFF, 16, 1377830443);
$l4 = $t156;
__storeI64($l4 + 8, -4294967295);
__storeI32($l4 + 4, $l1);
__storeI32($l4, $l7);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
continue 1;
}
} while (false);
do {
if (($addr = $l6 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = ($t157 === 0);
if ($t158) { break 1; }
F85::run($l22);
} while (false);
F437::run(($l6 + 56) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 592) & 0xFFFFFFFF, $l0, 312);
__copy($__bloodpdfEngineM, $l0, ($l6 + 56) & 0xFFFFFFFF, 312);
$l31 = ($l0 + 1256) & 0xFFFFFFFF;
$l30 = ($l0 + 1128) & 0xFFFFFFFF;
$l34 = ($l0 + 1000) & 0xFFFFFFFF;
$l35 = ($l0 + 872) & 0xFFFFFFFF;
$l36 = ($l0 + 744) & 0xFFFFFFFF;
$l37 = ($l0 + 616) & 0xFFFFFFFF;
$l38 = ($l0 + 488) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
if (($addr = $l6 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t159;
$t160 = ($l9 === 0);
if ($t160) { break 1; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
__storeI64($l6 + 936, $l9);
if (($addr = $l6 + 928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t161 + (((($l9 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t162;
$l9 = $l1;
$t163 = !(($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t163) { continue 3; }
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t164;
$l7 = ($l19 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t165 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t166 = ($t165 === 1);
if ($t166) { break 2; }
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t167;
$t168 = !(($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t168) { break 5; }
$t169 = !(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t169) { break 4; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t170;
$t171 = __loadI32((($l2 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t171;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 !== 0);
if ($t173) { break 1; }
__storeI64($l6 + 6952, 0);
__storeI64($l6 + 6944, $l12);
__storeI32($l6 + 6940, 0);
__storeI32($l6 + 6936, $l2);
F527::run(($l6 + 6936) & 0xFFFFFFFF, $l12, $l12, 1377830443);
if (($addr = $l6 + 6936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t174;
if (($addr = $l6 + 6944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t175;
if (($addr = $l6 + 6952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t176);
__storeI64($l0 + 1424, $l9);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l2);
} while (false);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
continue 3;
} while (false);
do {
if (($addr = $l6 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t178 = ($t177 === 0);
if ($t178) { break 1; }
$t179 = __loadI6432U($l6 + 928);
F85::run($t179);
} while (false);
if (($addr = $l6 + 5312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t180, $t181, $t182);
if (($addr = $l6 + 5336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t183, $t184, $t185);
if (($addr = $l6 + 5360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t186, $t187, $t188);
if (($addr = $l6 + 5384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t189, $t190, $t191);
if (($addr = $l6 + 5408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t192, $t193, $t194);
if (($addr = $l6 + 5432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t195, $t196, $t197);
if (($addr = $l6 + 5456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t198, $t199, $t200);
if (($addr = $l6 + 5480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t201, $t202, $t203);
do {
if (($addr = $l6 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t205 = ($t204 === 0);
if ($t205) { break 1; }
$t206 = __loadI6432U($l6 + 5504);
F85::run($t206);
} while (false);
do {
if (($addr = $l6 + 5544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t208 = ($t207 === 0);
if ($t208) { break 1; }
$t209 = __loadI6432U($l6 + 5528);
F85::run($t209);
} while (false);
do {
if (($addr = $l6 + 5568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t211 = ($t210 === 0);
if ($t211) { break 1; }
$t212 = __loadI6432U($l6 + 5552);
F85::run($t212);
} while (false);
do {
if (($addr = $l6 + 5592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 === 0);
if ($t214) { break 1; }
$t215 = __loadI6432U($l6 + 5576);
F85::run($t215);
} while (false);
do {
if (($addr = $l6 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t217 = ($t216 === 0);
if ($t217) { break 1; }
$t218 = __loadI6432U($l6 + 5600);
F85::run($t218);
} while (false);
do {
if (($addr = $l6 + 5640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t220 = ($t219 === 0);
if ($t220) { break 1; }
$t221 = __loadI6432U($l6 + 5624);
F85::run($t221);
} while (false);
do {
if (($addr = $l6 + 5664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t223 = ($t222 === 0);
if ($t223) { break 1; }
$t224 = __loadI6432U($l6 + 5648);
F85::run($t224);
} while (false);
do {
if (($addr = $l6 + 5688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t226 = ($t225 === 0);
if ($t226) { break 1; }
$t227 = __loadI6432U($l6 + 5672);
F85::run($t227);
} while (false);
if (($addr = $l6 + 5696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1784::run($t228, $t229, $t230);
do {
if (($addr = $l6 + 5736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t232 = ($t231 === 0);
if ($t232) { break 1; }
$t233 = __loadI6432U($l6 + 5720);
F85::run($t233);
} while (false);
if (($addr = $l6 + 5744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F988::run($t234, $t235, $t236);
F622::run(($l6 + 5768) & 0xFFFFFFFF);
F2111::run(($l6 + 5936) & 0xFFFFFFFF);
F1642::run(($l6 + 6200) & 0xFFFFFFFF);
F1759::run(($l6 + 6440) & 0xFFFFFFFF);
if (($addr = $l6 + 6904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 6912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 6920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2112::run($t237, $t238, $t239);
F438::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l6 + 592) & 0xFFFFFFFF, 312);
break 6;
} while (false);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t240;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t241;
__storeI64($l6 + 72, 0);
__storeI64($l6 + 64, 0);
__storeI64($l6 + 56, 0);
__storeI64($l6 + 80, 4294967295);
$t242 = F975::run($l29, ($l6 + 6200) & 0xFFFFFFFF, ($l6 + 6440) & 0xFFFFFFFF, $l1, $l4, $l22, $l11, $l10, ($l6 + 56) & 0xFFFFFFFF, 0, ($l6 + 5904) & 0xFFFFFFFF, ($l6 + 5896) & 0xFFFFFFFF, $l3, $l5, ($l6 + 592) & 0xFFFFFFFF, $l25, $l38, $l37, $l36, $l35, $l34, $l30, $l31, ($l6 + 5936) & 0xFFFFFFFF, ($l6 + 5768) & 0xFFFFFFFF, ($l6 + 5744) & 0xFFFFFFFF, ($l6 + 5720) & 0xFFFFFFFF, ($l6 + 5696) & 0xFFFFFFFF, ($l6 + 5672) & 0xFFFFFFFF, ($l6 + 5648) & 0xFFFFFFFF, ($l6 + 5624) & 0xFFFFFFFF, ($l6 + 5600) & 0xFFFFFFFF, ($l6 + 5576) & 0xFFFFFFFF, ($l6 + 5552) & 0xFFFFFFFF, ($l6 + 5528) & 0xFFFFFFFF, ($l6 + 5504) & 0xFFFFFFFF, ($l6 + 5480) & 0xFFFFFFFF, ($l6 + 5456) & 0xFFFFFFFF, ($l6 + 5432) & 0xFFFFFFFF, ($l6 + 5408) & 0xFFFFFFFF, ($l6 + 5384) & 0xFFFFFFFF, ($l6 + 5360) & 0xFFFFFFFF, ($l6 + 5336) & 0xFFFFFFFF, ($l6 + 5312) & 0xFFFFFFFF, ($l6 + 6904) & 0xFFFFFFFF);
$t243 = ($l28 > 127);
if ($t243) { continue 1; }
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t244;
$t245 = !(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t245) { break 1; }
__storeI64($l6 + 568, 0);
__storeI64($l6 + 576, 0);
__storeI64($l6 + 584, 0);
$l2 = ($l7 + 4) & 0xFFFFFFFF;
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t247 = __loadI32((($t246 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l22 = $t247;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t248;
$t249 = ($l2 === 4294967295);
if ($t249) { break 1; }
$l9 = $l2;
$t250 = !(($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t250) { break 2; }
do {
$l4 = ($l19 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t251 = __loadI328U((($l4 + 26) & 0xFFFFFFFF));
$t252 = ($t251 !== 1);
if ($t252) { break 1; }
$t253 = F74::run(($l6 + 568) & 0xFFFFFFFF, 4, 1377830443);
__storeI32($t253, $l2);
break 5;
} while (false);
$t254 = (($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t254) { break 3; }
F48::run(688915221, 503);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = ($l28 + 1) & 0xFFFFFFFF;
if (($addr = $l6 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t255;
if (($addr = $l6 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t256;
$l4 = ((($l28 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t257 = ($l9 === 0);
if ($t257) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t258;
$t259 = F74::run(($l6 + 928) & 0xFFFFFFFF, 16, 1377830443);
$l2 = $t259;
__storeI32($l2 + 12, 4294967295);
__storeI32($l2 + 8, $l22);
__storeI32($l2 + 4, $l1);
__storeI32($l2, $l7);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
continue 1;
}
} while (false);
if (($addr = $l6 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t261 = ($t260 === 0);
if ($t261) { continue 6; }
F85::run($l28);
continue 6;
} while (false);
F48::run(688915221, 498);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t262;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t264 = ($t263 !== 0);
if ($t264) { break 1; }
__storeI64($l6 + 6952, 0);
__storeI64($l6 + 6944, $l12);
__storeI32($l6 + 6940, 0);
__storeI32($l6 + 6936, $l7);
F527::run(($l6 + 6936) & 0xFFFFFFFF, $l12, $l12, 1377830443);
if (($addr = $l6 + 6936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t265;
if (($addr = $l6 + 6944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t266;
if (($addr = $l6 + 6952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t267);
__storeI64($l0 + 1424, $l12);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l7);
} while (false);
__storeI32((($l7 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l22);
} while (false);
$l2 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(688915221, 470);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(688915221, 393);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(688915221, 398);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(688915221, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 6960) & 0xFFFFFFFF;
return $l8;
}
}
