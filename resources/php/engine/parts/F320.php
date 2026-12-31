<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F320 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 5);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 270031);
F297::run($l0, $l1, ($l2 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l1, 56);
$t2 = __loadI328U($l0);
$t3 = ($t2 < 2);
if ($t3) { break 1; }
F304::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
