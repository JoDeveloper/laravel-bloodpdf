<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3153 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
__storeI64($l1 + 8, 0);
__storeI64($l1 + 24, 0);
__storeI32($l1 + 8, $l0 & 4294967294);
__storeI64($l1 + 16, ($l0 & 1));
F53::run(($l1 + 8) & 0xFFFFFFFF, 58);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
