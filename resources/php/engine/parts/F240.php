<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F240 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f183(($l4 + 24) & 0xFFFFFFFF, $l1, $l2);
$l3 = (namespace\f196(($l4 + 24) & 0xFFFFFFFF, $l3));
if ((((namespace\__loadI328U($l4 + 24)) < 2))) { goto B9; }
namespace\f179(($l4 + 24) & 0xFFFFFFFF);
B9:
F209::run($l4, $l3);
$l2 = (namespace\__loadI32($l4 + 4));
$l5 = (namespace\__loadI64($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l4)));
namespace\__storeI64($l0 + 16, $l6);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI32($l0 + 4, $l2);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
