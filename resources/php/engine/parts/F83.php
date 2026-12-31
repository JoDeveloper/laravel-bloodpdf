<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F83 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 104);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, 279074);
$l2 = 10;
do {
$t0 = F58::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = $t0;
$t1 = ($l0 > 11);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 378376);
$l2 = $t2;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
