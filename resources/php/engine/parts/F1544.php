<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1544 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
namespace\__storeI328($l3 + 55, 1);
$l4 = (namespace\__loadF64($l1 + 216));
namespace\__storeI64($l3 + 32, (F1551::run($l4)));
namespace\__storeI64($l3 + 40, (F1551::run($l2)));
$t3 = namespace\__loadI32($l1 + 192);
$l5 = (namespace\__loadI64($l1 + 200));
F1552::run($l3, $l0, (($l5 === 0)) ? 1299584 : $t3, $l5, $l4, $l2);
F408::run($l3);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
