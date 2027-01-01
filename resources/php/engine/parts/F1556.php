<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1556 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI328($l4, 20);
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l1 + 24)));
namespace\__copy($__bloodpdfEngineM, ($l4 + 40) & 0xFFFFFFFF, $l2, 64);
namespace\__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, $l3, 152);
F60::run($l0, $l4);
$__bloodpdfEngineG0 = ($l4 + 624) & 0xFFFFFFFF;
}
}
