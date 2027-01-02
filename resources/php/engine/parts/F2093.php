<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2093 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (((((F334::run($l0, $l1)) & 255) !== 0))) { goto B5; }
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 24, $l4);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B17; }
if ((($l4 !== -5764607523034234880))) { goto B16; }
B17:
namespace\f115(($l3 + 8) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 24));
B16:
$t8 = namespace\__loadI32($l3 + 8);
$t9 = namespace\__loadI32($l3 + 12);
$t10 = namespace\__loadI64($l3 + 16);
F338::run($l0, $t8, $t9, $t10, $l4, $l2);
B5:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
