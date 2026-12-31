<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1655 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l8 = ($__bloodpdfEngineG0 - 2944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F365::run(($l8 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
$t0 = __loadI328U($l8 + 2851);
$t1 = $t0;
if ($t1) { break 1; }
__storeI32($l8 + 2848, $l4);
} while (false);
do {
$t2 = __loadF64($l3);
$t3 = ($t2 != (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l3 + 8);
$t5 = ($t4 != (0.0));
if ($t5) { break 1; }
$t6 = __loadF64($l3 + 16);
$t7 = ($t6 != (0.0));
if ($t7) { break 1; }
$t8 = __loadF64($l3 + 24);
$t9 = ($t8 != (0.0));
if ($t9) { break 1; }
__storeI64($l3 + 24, 4604930618986332160);
__storeI64($l3 + 16, 4604930618986332160);
__storeI64($l3 + 8, 4604930618986332160);
__storeI64($l3, 4604930618986332160);
__storeI328($l8 + 2590, 0);
__storeI3216($l8 + 2588, 2);
__storeI32($l8 + 2584, $l5);
__storeI64($l8 + 2576, 4604930618986332160);
__storeI328($l8 + 2574, 0);
__storeI3216($l8 + 2572, 2);
__storeI32($l8 + 2568, $l5);
__storeI64($l8 + 2560, 4604930618986332160);
__storeI328($l8 + 2558, 0);
__storeI3216($l8 + 2556, 2);
__storeI32($l8 + 2552, $l5);
__storeI64($l8 + 2544, 4604930618986332160);
__storeI328($l8 + 2542, 0);
__storeI3216($l8 + 2540, 2);
__storeI32($l8 + 2536, $l5);
__storeI64($l8 + 2528, 4604930618986332160);
} while (false);
do {
$t10 = F1042::run(($l8 + 512) & 0xFFFFFFFF);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
__storeI64($l8 + 552, -4647714812233515008);
__storeI64($l8 + 544, -4647714812233515008);
__storeI64($l8 + 568, 0);
__storeI64($l8 + 560, 0);
__storeF64($l8 + 536, $l6);
__storeF64($l8 + 528, $l6);
__storeF64($l8 + 520, $l6);
__storeF64($l8 + 512, $l6);
} while (false);
do {
$t12 = (($l7 & 1) === 0);
if ($t12) { break 1; }
__storeI328($l8 + 2862, 1);
} while (false);
$t13 = __loadF64($l8 + 2656);
$l6 = $t13;
$t14 = F168::run($l1, ($l8 + 8) & 0xFFFFFFFF);
$l3 = $t14;
__storeF64($l0 + 8, $l6);
__storeI32($l0, $l3);
$__bloodpdfEngineG0 = ($l8 + 2944) & 0xFFFFFFFF;
}
}
