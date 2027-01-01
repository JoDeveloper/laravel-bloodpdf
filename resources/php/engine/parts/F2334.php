<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2334 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
if (($addr = $l1 + 552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l1 + 553) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2;
$t3 = ($l9 < 16777216);
if ($t3) { break 1; }
__storeI64($l8 + 464, 0);
__storeI64($l8 + 472, 0);
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 488, $t4);
if (($addr = $l1 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 480, $t5);
F1853::run($l0, ($l8 + 464) & 0xFFFFFFFF, $l9);
} while (false);
do {
if (($addr = $l1 + 916) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
if (($addr = $l1 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 552, $t8);
if (($addr = $l1 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 544, $t9);
if (($addr = $l1 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 536, $t10);
if (($addr = $l1 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 528, $t11);
do {
$t12 = ($l3 === 4294967295);
if ($t12) { break 1; }
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !(($l3 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
do {
if (($addr = $l5 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t15 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = __loadI328U((($l3 + 3027) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 1; }
if (($addr = $l3 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, ($l8 + 528) & 0xFFFFFFFF, $t18);
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 368) & 0xFFFFFFFF, 0, 96);
__fill($__bloodpdfEngineM, ($l8 + 304) & 0xFFFFFFFF, 0, 64);
__storeI64($l8 + 344, -4647714812233515008);
__storeI64($l8 + 336, -4647714812233515008);
__fill($__bloodpdfEngineM, ($l8 + 240) & 0xFFFFFFFF, 0, 64);
__storeI64($l8 + 280, -4647714812233515008);
__storeI64($l8 + 272, -4647714812233515008);
F1926::run($l0, $l3, $l4, $l6, $l7, ($l8 + 528) & 0xFFFFFFFF, ($l8 + 368) & 0xFFFFFFFF, ($l8 + 304) & 0xFFFFFFFF, ($l8 + 528) & 0xFFFFFFFF, ($l8 + 240) & 0xFFFFFFFF, 1);
break 2;
} while (false);
if (($addr = $l2 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, ($l8 + 528) & 0xFFFFFFFF, $t21);
} while (false);
if (($addr = $l1 + 428) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t22;
if (($addr = $l1 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23;
if (($addr = $l1 + 412) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t24;
if (($addr = $l1 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
do {
do {
if (($addr = $l1 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 380) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = F620::run($t26, $t27);
$t29 = ($t28 > (0.0));
if ($t29) { break 1; }
if (($addr = $l1 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 396) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = F620::run($t30, $t31);
$t33 = ($t32 > (0.0));
if ($t33) { break 1; }
$t34 = F620::run($l11, $l3);
$t35 = ($t34 > (0.0));
if ($t35) { break 1; }
$t36 = F620::run($l10, $l2);
$t37 = (((int)(($t36 > (0.0)))) === 0);
if ($t37) { break 2; }
} while (false);
$l12 = 1.0;
$l11 = 1.0;
do {
if (($addr = $l1 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t39;
if (($addr = $l1 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t38 - $l13) - $t40;
$t41 = ($l10 < (1.0));
if ($t41) { break 1; }
$l11 = 1.0;
$t42 = ($l10 != $l10);
if ($t42) { break 1; }
$l11 = $l10;
$t43 = ($l10 != (1.0));
if ($t43) { break 1; }
$l11 = 1.0;
} while (false);
$l3 = ($l1 + 416) & 0xFFFFFFFF;
$l2 = ($l1 + 400) & 0xFFFFFFFF;
$l5 = ($l1 + 384) & 0xFFFFFFFF;
$l6 = ($l1 + 368) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t45;
if (($addr = $l1 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t44 - $l14) - $t46;
$t47 = ($l10 < (1.0));
if ($t47) { break 1; }
$t48 = ($l10 != $l10);
if ($t48) { break 1; }
$l12 = $l10;
$t49 = ($l10 != (1.0));
if ($t49) { break 1; }
$l12 = 1.0;
} while (false);
__storeF64($l8 + 520, $l12);
__storeF64($l8 + 512, $l11);
__storeF64($l8 + 504, $l14);
__storeF64($l8 + 496, $l13);
__fill($__bloodpdfEngineM, ($l8 + 176) & 0xFFFFFFFF, 0, 64);
__storeI64($l8 + 216, -4647714812233515008);
__storeI64($l8 + 208, -4647714812233515008);
__storeI328($l8 + 136, 0);
F1587::run($l0, ($l8 + 496) & 0xFFFFFFFF, ($l8 + 176) & 0xFFFFFFFF, $l6, $l5, $l2, $l3, 0, ($l8 + 136) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 128, $t50);
if (($addr = $l1 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 120, $t51);
if (($addr = $l1 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t52;
__storeF64($l8 + 112, $l13);
if (($addr = $l1 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t53;
__storeF64($l8 + 104, $l10);
F973::run($l0, ($l8 + 104) & 0xFFFFFFFF);
$t54 = F1590::run($l10);
$l12 = $l10 - $t54;
do {
do {
do {
if (($addr = $l1 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t55;
$t56 = ($l11 == (1.0));
if ($t56) { break 1; }
__storeF64($l8 + 56, $l11);
$l14 = (1.0) - $l11;
$l12 = ($l10 * $l14) + ($l12 * $l11);
$l10 = $l14 * $l13;
$l1 = ($l8 + 56) & 0xFFFFFFFF;
break 2;
} while (false);
$t57 = (((int)(((\abs($l12)) > (1.0E-5)))) === 0);
if ($t57) { break 2; }
__storeI64($l8 + 8, 4607182418800017408);
$l10 = 0.0;
$l11 = 1.0;
$l1 = ($l8 + 8) & 0xFFFFFFFF;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeF64($l1 + 40, $l10);
__storeF64($l1 + 32, $l12);
__storeF64($l1 + 24, $l11);
F1565::run($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 560) & 0xFFFFFFFF;
}
}
