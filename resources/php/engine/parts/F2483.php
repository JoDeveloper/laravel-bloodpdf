<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2483 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 344);
namespace\__fill($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, 0, 97);
namespace\__fill($__bloodpdfEngineM, ($l4 + 80) & 0xFFFFFFFF, 0, 129);
namespace\__storeI32($l4 + 40, 0);
namespace\__storeI328($l4 + 48, 0);
namespace\__storeI328($l4 + 44, 0);
namespace\__storeI64($l4 + 32, 0);
F1824::run($l4, $l1, $l2, $l3, 1299072, 0, 4294967295, ($l4 + 80) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l4 + 48)) !== 1))) { goto B14; }
F1026::run(($l4 + 48) & 0xFFFFFFFF);
B14:
F2115::run(($l4 + 80) & 0xFFFFFFFF);
namespace\f346(0, 0, 0);
$t2 = namespace\__loadI64($l4 + 24);
$l2 = (namespace\__loadI328U($l4));
namespace\__storeI64($l0 + 16, ($l2) ? $t2 : 0);
$t4 = namespace\__loadI64($l4 + 16);
namespace\__storeI64($l0 + 8, ($l2) ? $t4 : 0);
$t5 = namespace\__loadI32($l4 + 12);
namespace\__storeI32($l0 + 4, ($l2) ? $t5 : 0);
$t6 = namespace\__loadI32($l4 + 8);
namespace\__storeI32($l0, ($l2) ? $t6 : 1097744);
$__bloodpdfEngineG0 = ($l4 + 368) & 0xFFFFFFFF;
}
}
