<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F131 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l2 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
F58::run(($l2 + 20) & 0xFFFFFFFF, $l1);
F64::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF);
$t0 = __loadI64($l2 + 8);
__storeI64($l0, $t0);
$__bloodpdfWoff2G0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
