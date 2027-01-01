<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2482 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1101::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l3);
if ((((namespace\__loadI328U($l4 + 8)) !== 1))) { goto B5; }
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l1, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l4 + 56)));
B5:
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
