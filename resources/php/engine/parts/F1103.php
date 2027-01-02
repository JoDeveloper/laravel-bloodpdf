<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1103 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__storeI32($l3 + 12, $l1);
namespace\__storeI328($l3 + 11, 1);
$l4 = (F2217::run($l0, ($l3 + 11) & 0xFFFFFFFF, $l2, 0));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}
