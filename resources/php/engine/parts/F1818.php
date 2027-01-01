<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1818 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadF64($l1 + 16);
$t1 = ($t0 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 24);
$t3 = ($t2 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadI328U($l5 + 3);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
do {
$t6 = __loadF64($l3 + 16);
$t7 = ($t6 <= (0.0));
if ($t7) { break 1; }
$t8 = __loadF64($l3 + 24);
$t9 = ($t8 <= (0.0));
if ($t9) { break 1; }
F78::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, 24, 0, 1863948707);
__storeI64($l6 + 656, 0);
__storeI32($l6 + 652, 0);
$t10 = __loadI64($l6 + 24);
__storeI64($l6 + 664, $t10);
$t11 = __loadI64($l6 + 8);
__storeI6432($l6 + 648, $t11);
F1812::run(($l6 + 648) & 0xFFFFFFFF, $l1, $l2);
F1812::run(($l6 + 648) & 0xFFFFFFFF, $l3, $l4);
__storeI328($l6 + 432, 0);
__storeI328($l6 + 32, 0);
__storeI328($l6 + 352, 0);
__storeI328($l6 + 512, 0);
__storeI328($l6 + 192, 0);
__fill($__bloodpdfEngineM, ($l6 + 552) & 0xFFFFFFFF, 0, 48);
__storeI32($l6 + 639, 0);
__storeI64($l6 + 632, 0);
__storeI3216($l6 + 643, 0);
__storeI64($l6 + 600, 4607182418800017408);
__storeI328($l6 + 645, 0);
__storeI64($l6 + 624, 4607182418800017408);
__storeI64($l6 + 616, 4607182418800017408);
__storeI64($l6 + 608, 0);
$t12 = __loadI64($l6 + 648);
__storeI64($l6 + 552, $t12);
$t13 = __loadI64($l6 + 656);
__storeI64($l6 + 560, $t13);
$t14 = __loadI64($l6 + 664);
__storeI64($l6 + 568, $t14);
__storeI328($l6 + 642, 1);
$t15 = __loadI32($l5);
__storeI32($l6 + 633, $t15);
__storeI328($l6 + 632, 1);
F1382::run($l0, ($l6 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = __loadI32($l5);
F1506::run($l0, $l1, $l2, $t16);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 672) & 0xFFFFFFFF;
}
}
