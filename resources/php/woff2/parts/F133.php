<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F133 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
__storeI32($l1 + 28, 0);
__storeI64($l1 + 20, 17179869184);
F123::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t0 = __loadI32($l0 + 4);
$l2 = $t0;
$t1 = __loadI32($l0);
$l3 = $t1;
$t2 = __loadI64($l1 + 8);
__storeI64($l0, $t2);
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
F24::run($l3, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l1 + 28, 0);
__storeI64($l1 + 20, 17179869184);
F123::run($l1, ($l1 + 20) & 0xFFFFFFFF);
$t4 = __loadI32($l0 + 12);
$l2 = $t4;
$t5 = __loadI32($l0 + 8);
$l3 = $t5;
$t6 = __loadI64($l1);
__storeI64($l0 + 8, $t6);
do {
$t7 = ($l2 === 0);
if ($t7) { break 1; }
F24::run($l3, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__bloodpdfWoff2G0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
