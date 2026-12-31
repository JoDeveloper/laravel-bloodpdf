<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1084 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI32($l1 + 12, 0);
__storeI328($l1 + 11, 0);
$t0 = F1556::run($l0, ($l1 + 11) & 0xFFFFFFFF, 0);
$l2 = $t0;
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2 & 1099511627775;
}
}
