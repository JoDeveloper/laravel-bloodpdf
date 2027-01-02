<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2185 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 16, $l5);
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
$l1 = ($l4 + 24) & 0xFFFFFFFF;
if ((($l5 > 0))) { goto B13; }
if ((($l5 !== -5764607523034234880))) { goto B12; }
B13:
namespace\f115($l4);
B12:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l2)));
$l5 = (namespace\__loadI64($l4 + 40));
if ((($l5 > 0))) { goto B28; }
if ((($l5 !== -5764607523034234880))) { goto B27; }
B28:
namespace\f115($l1);
B27:
namespace\__storeI64($l4 + 48, 0);
namespace\__storeI328($l4 + 72, 1);
namespace\__storeI64($l4 + 56, 0);
namespace\__storeI32($l4 + 64, 0);
namespace\__storeI32($l4 + 68, $l3);
$t11 = namespace\f69($l0, 80, 2532400137);
namespace\__copy($__bloodpdfEngineM, $t11, $l4, 80);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
