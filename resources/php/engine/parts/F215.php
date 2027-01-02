<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F215 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F201::run($l2, $l1);
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 40, $l3);
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l2)));
namespace\f180($l0, ($l2 + 24) & 0xFFFFFFFF);
if ((($l3 < 1))) { goto B14; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B14:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
