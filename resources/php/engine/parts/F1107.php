<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1107 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F62::run($l1, $l0);
$l2 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 40, $l2);
namespace\__storeI64($l1 + 32, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l1 + 24, (namespace\__loadI64($l1)));
$l0 = (namespace\f63(1225248, ($l1 + 24) & 0xFFFFFFFF));
if ((($l2 < 1))) { goto B16; }
namespace\f64(($l1 + 24) & 0xFFFFFFFF);
B16:
$l3 = 8;
if ((($l0 > 11))) { goto B22; }
$l3 = (namespace\__loadI328U($l0 + 1225554));
B22:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l3;
}
}
