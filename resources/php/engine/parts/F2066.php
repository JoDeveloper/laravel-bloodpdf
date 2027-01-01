<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2066 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__storeI328($l3, 12);
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l1 + 24)));
namespace\__copy($__bloodpdfEngineM, ($l3 + 40) & 0xFFFFFFFF, $l2, 64);
F60::run($l0, $l3);
$__bloodpdfEngineG0 = ($l3 + 624) & 0xFFFFFFFF;
}
}
