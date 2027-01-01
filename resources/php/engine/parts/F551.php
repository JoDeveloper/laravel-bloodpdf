<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F551 {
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
F252::run(($l8 + 584) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1, $l7);
F376::run($l8, ($l8 + 584) & 0xFFFFFFFF);
$t0 = __loadF64($l8 + 8);
$l9 = $t0;
$t1 = __loadF64($l8 + 1088);
$l10 = $t1;
$t2 = __loadF64($l8 + 1072);
$l11 = $t2;
$t3 = __loadF64($l8 + 1048);
$l12 = $t3;
$t4 = __loadF64($l8);
$l13 = $t4;
$t5 = __loadI328U($l2 + 276);
F374::run(($l8 + 16) & 0xFFFFFFFF, $t5, ($l8 + 584) & 0xFFFFFFFF);
$l2 = ($l0 + 568) & 0xFFFFFFFF;
$l7 = ($l0 + 592) & 0xFFFFFFFF;
$l14 = (\ceil((($l13 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
do {
$t6 = $l5 & 255;
if ($t6) { break 1; }
$t7 = __loadF64($l8 + 520);
$l15 = $t7;
break 2;
} while (false);
$t8 = __loadF64($l8 + 504);
$l15 = ((((\floor(((($l12 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $t8) - $l14;
__storeF64($l8 + 520, $l15);
} while (false);
$t9 = __loadF64($l8 + 536);
$l16 = $t9;
$t10 = __loadF64($l8 + 496);
$l17 = $t10;
$t11 = __loadI328U($l8 + 396);
$l3 = $t11;
$t12 = __loadF64($l8 + 384);
$l18 = $t12;
$t13 = __loadF64($l8 + 560);
$l19 = $t13;
$t14 = __loadI328U($l8 + 444);
$l1 = $t14;
$t15 = __loadF64($l8 + 432);
$l20 = $t15;
__fill($__bloodpdfEngineM, $l7, 0, 216);
__copy($__bloodpdfEngineM, $l0, ($l8 + 16) & 0xFFFFFFFF, 568);
$t16 = __loadI64($l4 + 16);
__storeI64($l2 + 16, $t16);
$t17 = __loadI64($l4 + 8);
__storeI64($l2 + 8, $t17);
$t18 = __loadI64($l4);
__storeI64($l2, $t18);
do {
do {
$t19 = __loadI64($l0 + 584);
$l21 = $t19;
$t20 = ($l21 > 0);
if ($t20) { break 1; }
$t21 = ($l21 !== -5764607523034234880);
if ($t21) { break 2; }
} while (false);
F73::run($l2);
} while (false);
$t22 = F623::run($l18, $l3);
$l18 = $t22;
$t23 = F623::run($l20, $l1);
$l20 = $t23;
__storeI64($l0 + 888, 0);
$t24 = F622::run($l11);
__storeF64($l0 + 880, $l12 - $t24);
$t25 = F622::run($l10);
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
