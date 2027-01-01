<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2610 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2611::run($l3, $l1);
$l4 = 0;
$t0 = __loadI64($l3 + 8);
$l5 = $t0;
$t1 = __loadI64($l3);
$l1 = $t1;
do {
$t2 = ($l2 === 16);
if ($t2) { break 1; }
$l2 = $l2 << (3 & 63);
$l4 = __sub64(0, $l2);
$l1 = (__shru64($l1, $l4)) | ($l5 << ($l2 & 63));
$l4 = $l4 & 56;
} while (false);
__storeI64($l0, $l1);
__storeI64($l0 + 8, __shru64($l5, $l4));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
