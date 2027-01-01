<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1382 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__storeI32($l3 + 8, $l1);
namespace\__storeI328($l3, 26);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l2 + 24)));
F918::run($l0, $l3);
$__bloodpdfEngineG0 = ($l3 + 624) & 0xFFFFFFFF;
}
}
