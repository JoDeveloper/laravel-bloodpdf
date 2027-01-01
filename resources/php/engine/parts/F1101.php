<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1101 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeI32($l2 + 12, $l1);
namespace\__storeI328($l2 + 11, 1);
$l3 = (F2175::run($l0, ($l2 + 11) & 0xFFFFFFFF, 0, 0));
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
