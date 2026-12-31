<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F67 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI32($l2 + 12, $l1);
__storeI328($l2 + 11, 1);
$t0 = F1556::run($l0, ($l2 + 11) & 0xFFFFFFFF, 0);
$l3 = $t0;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3 & 1099511627775;
}
}
