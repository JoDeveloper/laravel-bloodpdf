<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F65 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F72::run($l3, $l1, $l2);
do {
$t0 = __loadI64($l3);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 8);
$l4 = $t2;
__storeI328($l0 + 13, 1);
__storeI64($l0, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
