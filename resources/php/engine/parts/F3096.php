<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3096 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
__storeI64($l3 + 8, 0);
__storeI64($l3 + 24, $l2);
__storeI64($l3 + 16, $l1);
__storeI32($l3 + 8, $l0);
F53::run(($l3 + 8) & 0xFFFFFFFF, 45);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
