<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2051 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1897::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l2);
if ((((namespace\__loadI328U($l4 + 8)) === 0))) { goto B5; }
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l4 + 16)));
$l3 = (F2052::run(($l4 + 40) & 0xFFFFFFFF, $l3));
if ((((namespace\__loadI64($l4 + 56)) <= 0))) { goto B5; }
namespace\f64(($l4 + 40) & 0xFFFFFFFF);
B5:
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l3;
}
}
