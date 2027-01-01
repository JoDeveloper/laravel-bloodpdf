<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F260 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F262::run(($l4 + 12) & 0xFFFFFFFF, $l1, $l2, $l3);
$l3 = 1;
if ((((namespace\__loadI328U($l4 + 12)) !== 1))) { goto B7; }
$l3 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l3, (namespace\__loadI64($l4 + 16)));
$l3 = 0;
goto B6;
B7:
namespace\__store24($l0 + 8, 0, 26, 1058597);
B6:
namespace\__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
