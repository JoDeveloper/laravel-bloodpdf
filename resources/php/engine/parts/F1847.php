<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1847 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI328($l6, 18);
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 32, (namespace\__loadI64($l1 + 24)));
namespace\__copy($__bloodpdfEngineM, ($l6 + 40) & 0xFFFFFFFF, $l2, 64);
namespace\__storeI328($l6 + 120, $l5);
namespace\__storeF64($l6 + 112, $l4);
namespace\__storeI32($l6 + 104, $l3);
F60::run($l0, $l6);
$__bloodpdfEngineG0 = ($l6 + 624) & 0xFFFFFFFF;
}
}
