<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F143 {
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
$t0 = __loadI64($l1 + 8);
$l2 = $t0;
__storeI32($l1 + 28, 0);
__storeI64($l1 + 20, 17179869184);
F123::run($l1, ($l1 + 20) & 0xFFFFFFFF);
$t1 = __loadI64($l1);
$l3 = $t1;
__storeI3216($l0 + 20, 0);
__storeI32($l0 + 16, 0);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l2);
$__bloodpdfWoff2G0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
