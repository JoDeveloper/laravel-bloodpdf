<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F548 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l8 = ($__bloodpdfEngineG0 - 1152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F249::run(($l8 + 584) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1, $l7);
F373::run($l8, ($l8 + 584) & 0xFFFFFFFF);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
if (($addr = $l8 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
if (($addr = $l8 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
if (($addr = $l8 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
if (($addr = $l2 + 276) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
F371::run(($l8 + 16) & 0xFFFFFFFF, $t5, ($l8 + 584) & 0xFFFFFFFF);
$l2 = ($l0 + 568) & 0xFFFFFFFF;
$l7 = ($l0 + 592) & 0xFFFFFFFF;
$l14 = (\ceil((($l13 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
do {
$t6 = $l5 & 255;
if ($t6) { break 1; }
if (($addr = $l8 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
break 2;
} while (false);
if (($addr = $l8 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = ((((\floor(((($l12 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $t8) - $l14;
__storeF64($l8 + 520, $l15);
} while (false);
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t9;
if (($addr = $l8 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t10;
if (($addr = $l8 + 396) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t11;
if (($addr = $l8 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t12;
if (($addr = $l8 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t13;
if (($addr = $l8 + 444) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t14;
if (($addr = $l8 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t15;
__fill($__bloodpdfEngineM, $l7, 0, 216);
__copy($__bloodpdfEngineM, $l0, ($l8 + 16) & 0xFFFFFFFF, 568);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t16);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t17);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t18);
do {
do {
if (($addr = $l0 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t19;
$t20 = ($l21 > 0);
if ($t20) { break 1; }
$t21 = ($l21 !== -5764607523034234880);
if ($t21) { break 2; }
} while (false);
F73::run($l2);
} while (false);
$t22 = F620::run($l18, $l3);
$l18 = $t22;
$t23 = F620::run($l20, $l1);
$l20 = $t23;
__storeI64($l0 + 888, 0);
$t24 = F619::run($l11);
__storeF64($l0 + 880, $l12 - $t24);
$t25 = F619::run($l10);
__storeF64($l0 + 872, $t25);
__storeF64($l0 + 864, $l6);
__storeF64($l0 + 848, $l9);
__storeF64($l0 + 840, $l13);
__storeF64($l0 + 824, $l14);
__storeF64($l0 + 816, ($l18 + $l17) + $l16);
__storeF64($l0 + 808, ($l20 + $l15) + $l19);
__storeI328($l0 + 916, 0);
__storeI64($l0 + 896, 0);
__storeI64($l0 + 904, 0);
__storeI32($l0 + 912, 0);
__storeF64($l0 + 832, (\ceil((($l9 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
__storeF64($l0 + 856, (\ceil((((__fdiv($l9, $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$__bloodpdfEngineG0 = ($l8 + 1152) & 0xFFFFFFFF;
}
}
