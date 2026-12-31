<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F122 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
$l2 = 1;
do {
$t0 = __loadI32($l0 + 908);
$t1 = $t0;
if ($t1) { break 1; }
F124::run(($l1 + 20) & 0xFFFFFFFF, 646);
F123::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t2 = __loadI32($l1 + 8);
$l2 = $t2;
$t3 = __loadI32($l1 + 12);
$l3 = $t3;
__storeI32($l0 + 908, $l3);
__storeI32($l0 + 904, $l2);
$l2 = (int)(($l3 !== 0));
} while (false);
$__bloodpdfWoff2G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
