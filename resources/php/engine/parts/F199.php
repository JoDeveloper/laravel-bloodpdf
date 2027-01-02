<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F199 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 72, $l4);
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B12; }
if ((($l4 !== -5764607523034234880))) { goto B11; }
B12:
namespace\f115(($l3 + 56) & 0xFFFFFFFF);
B11:
$l1 = (namespace\f69($l0, 24, 124518313));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 56)));
namespace\__copy($__bloodpdfEngineM, $l3, $l2, 56);
if ((((namespace\__loadI328U($l3)) < 2))) { goto B29; }
F237::run($l3);
B29:
$t11 = namespace\f69(($l0 + 24) & 0xFFFFFFFF, 56, 124518313);
namespace\__copy($__bloodpdfEngineM, $t11, $l3, 56);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
