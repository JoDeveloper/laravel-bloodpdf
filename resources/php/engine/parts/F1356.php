<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1356 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 96, 0);
__storeI64($l7 + 88, 0);
__storeI32($l7 + 104, $l6);
__storeI64($l7 + 80, -4647714812233515008);
__storeI64($l7 + 72, -4647714812233515008);
__storeF64($l7 + 32, $l4);
__storeF64($l7 + 24, $l3);
__storeF64($l7 + 16, $l2);
__storeF64($l7 + 8, $l1);
__storeI328($l7, 15);
$l5 = (($l5 > (0.0))) ? $l5 : (0.0);
__storeF64($l7 + 64, $l5);
__storeF64($l7 + 56, $l5);
__storeF64($l7 + 48, $l5);
__storeF64($l7 + 40, $l5);
F866::run($l0, $l7);
$__bloodpdfEngineG0 = ($l7 + 624) & 0xFFFFFFFF;
}
}
