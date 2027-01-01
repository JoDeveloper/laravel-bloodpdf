<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2402 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
namespace\__storeI32($l1 + 12, 0);
namespace\__storeI328($l1 + 11, 0);
$l2 = (F2169::run($l0, ($l1 + 11) & 0xFFFFFFFF, 0, 0));
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}
}
