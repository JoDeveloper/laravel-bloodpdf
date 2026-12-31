<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F520 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
F138::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 0, $l1, 1, 2128932509);
$t1 = __loadI32($l2 + 8);
$l3 = $t1;
$t2 = __loadI64($l2 + 24);
$l4 = $t2;
$t3 = __loadI64($l2 + 16);
$l5 = $t3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
