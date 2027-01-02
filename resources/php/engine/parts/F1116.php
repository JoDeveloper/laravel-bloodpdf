<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1116 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, $l3, 0, 48);
F1145::run($l3, $l1, $l2);
$t0 = namespace\__loadI32($l3 + 24);
$t1 = namespace\__loadI64($l3 + 32);
$t2 = namespace\__loadI64($l3 + 40);
F1115::run($t0, $t1, $t2);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l3)));
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
