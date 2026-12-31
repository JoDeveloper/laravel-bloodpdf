<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F132 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfWoff2G0 - 48) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
__storeI32($l1 + 44, 0);
__storeI64($l1 + 36, 4294967296);
F64::run(($l1 + 24) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t0 = __loadI32($l0 + 924);
$l2 = $t0;
$t1 = __loadI32($l0 + 920);
$l3 = $t1;
$t2 = __loadI64($l1 + 24);
__storeI64($l0 + 920, $t2);
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
F24::run($l3, $l2, 1);
} while (false);
__storeI32($l1 + 44, 0);
__storeI64($l1 + 36, 4294967296);
F64::run(($l1 + 16) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t4 = __loadI32($l0 + 932);
$l2 = $t4;
$t5 = __loadI32($l0 + 928);
$l3 = $t5;
$t6 = __loadI64($l1 + 16);
__storeI64($l0 + 928, $t6);
do {
$t7 = ($l2 === 0);
if ($t7) { break 1; }
F24::run($l3, $l2, 1);
} while (false);
__storeI32($l1 + 44, 0);
__storeI64($l1 + 36, 4294967296);
F64::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t8 = __loadI32($l0 + 900);
$l2 = $t8;
$t9 = __loadI32($l0 + 896);
$l3 = $t9;
$t10 = __loadI64($l1 + 8);
__storeI64($l0 + 896, $t10);
do {
$t11 = ($l2 === 0);
if ($t11) { break 1; }
F24::run($l3, $l2, 1);
} while (false);
F133::run(($l0 + 824) & 0xFFFFFFFF);
F133::run(($l0 + 848) & 0xFFFFFFFF);
F133::run(($l0 + 872) & 0xFFFFFFFF);
$__bloodpdfWoff2G0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
