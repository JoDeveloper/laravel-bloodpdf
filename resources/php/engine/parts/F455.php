<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F455 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if ((((namespace\__loadI328U($l0 + 3271)) === 0))) { goto B5; }
$t2 = namespace\__loadI32($l1 + 32);
$t3 = namespace\__loadI64($l1 + 40);
$t4 = namespace\__loadI64($l1 + 48);
namespace\f456($t2, $t3, $t4);
goto B4;
B5:
namespace\__storeI328($l8, 1);
namespace\__copy($__bloodpdfEngineM, ($l8 + 8) & 0xFFFFFFFF, $l1, 104);
F658::run($l0, $l8, $l2, 0, $l3, $l4, $l5, $l6, $l7);
if ((((namespace\__loadI328U($l8)) !== 1))) { goto B4; }
F613::run($l8);
B4:
$__bloodpdfEngineG0 = ($l8 + 112) & 0xFFFFFFFF;
}
}
