<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F99 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI328U($l0 + 62);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 3);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, 307292);
F89::run($l1, ($l2 + 24) & 0xFFFFFFFF);
do {
$t2 = __loadI64($l0 + 24);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
F120::run(($l2 + 8) & 0xFFFFFFFF, $l0);
$t4 = __loadI32($l2 + 8);
$t5 = __loadI64($l2 + 16);
F90::run($l1, $t4, $t5);
__storeI64($l0 + 24, 0);
} while (false);
__storeI3216($l0 + 62, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
