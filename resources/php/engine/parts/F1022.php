<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1022 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 416);
$t1 = ($t0 !== 0);
if ($t1) { break 1; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 32);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, 306528);
$l0 = ($l0 + 392) & 0xFFFFFFFF;
F89::run($l0, ($l2 + 24) & 0xFFFFFFFF);
F522::run($l0, $l1 * (4.166666667249075E-8));
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 4);
__storeI32($l2 + 4, 0);
__storeI32($l2, 306783);
F89::run($l0, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
