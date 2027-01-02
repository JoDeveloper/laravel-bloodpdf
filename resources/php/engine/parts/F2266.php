<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2266 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1368::run(($l2 + 8) & 0xFFFFFFFF, $l1, 0, 8.0);
$l1 = (namespace\__loadI32($l2 + 12));
$l3 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\__loadI64($l2 + 24));
namespace\__storeI32($l0, (namespace\__loadI32($l2 + 8)));
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
