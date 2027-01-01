<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1090 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F62::run(($l1 + 8) & 0xFFFFFFFF, $l0);
namespace\__store24($l1 + 32, 0, 104, 1069325);
$l2 = (namespace\__loadI64($l1 + 24));
namespace\__storeI64($l1 + 72, $l2);
namespace\__storeI64($l1 + 64, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l1 + 56, (namespace\__loadI64($l1 + 8)));
$l0 = (namespace\f63(($l1 + 32) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF));
if ((($l2 < 1))) { goto B20; }
namespace\f64(($l1 + 56) & 0xFFFFFFFF);
B20:
$l3 = 10;
if ((($l0 > 11))) { goto B26; }
$l3 = (namespace\__loadI328U($l0 + 1221288));
B26:
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
}
}
