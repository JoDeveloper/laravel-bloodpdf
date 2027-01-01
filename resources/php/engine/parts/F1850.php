<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1850 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__storeI328($l5, 16);
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l5 + 32, (namespace\__loadI64($l1 + 24)));
namespace\__copy($__bloodpdfEngineM, ($l5 + 40) & 0xFFFFFFFF, $l2, 64);
namespace\__storeF64($l5 + 112, $l4);
namespace\__storeI32($l5 + 104, $l3);
F60::run($l0, $l5);
$__bloodpdfEngineG0 = ($l5 + 624) & 0xFFFFFFFF;
}
}
