<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2379 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
__storeI328($l3, 12);
__storeI64($l3 + 80, -4647714812233515008);
__storeI64($l3 + 72, -4647714812233515008);
$t0 = __loadI64($l1);
__storeI64($l3 + 8, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l3 + 24, $t2);
$t3 = __loadI64($l1 + 24);
__storeI64($l3 + 32, $t3);
$l2 = (($l2 > (0.0))) ? $l2 : (0.0);
__storeF64($l3 + 64, $l2);
__storeF64($l3 + 56, $l2);
__storeF64($l3 + 48, $l2);
__storeF64($l3 + 40, $l2);
F866::run($l0, $l3);
$__bloodpdfEngineG0 = ($l3 + 624) & 0xFFFFFFFF;
}
}
