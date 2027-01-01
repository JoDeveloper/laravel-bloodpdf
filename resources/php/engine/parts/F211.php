<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F211 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((namespace\__loadI328U($l2)) === 5))) { goto B6; }
namespace\__copy($__bloodpdfEngineM, $l0, $l1, 56);
if ((((namespace\__loadI328U($l0)) < 2))) { goto B4; }
goto B5;
B6:
if ((((namespace\__loadI328U($l1)) === 5))) { goto B16; }
namespace\__copy($__bloodpdfEngineM, $l0, $l2, 56);
if ((((namespace\__loadI328U($l0)) >= 2))) { goto B5; }
goto B4;
B16:
namespace\__fill($__bloodpdfEngineM, ($l3 + 64) & 0xFFFFFFFF, 0, 48);
F244::run(($l3 + 64) & 0xFFFFFFFF, $l1, $l2);
namespace\__storeI328($l3 + 8, 0);
F244::run(($l3 + 64) & 0xFFFFFFFF, $l2, ($l3 + 8) & 0xFFFFFFFF);
namespace\__storeI328($l0, 5);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 80)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 88)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l3 + 104)));
goto B4;
B5:
F245::run($l0);
B4:
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
