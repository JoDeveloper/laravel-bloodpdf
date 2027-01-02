<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1775 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI32($l0 + 728);
$t1 = namespace\__loadI64($l0 + 736);
F554::run($l3, $t0, $t1, $l1);
if ((((namespace\__loadI328U($l3 + 336)) !== 1))) { goto B7; }
F1149::run(($l3 + 336) & 0xFFFFFFFF);
B7:
namespace\__storeI328($l3 + 336, 0);
namespace\__storeI64($l3 + 1496, (namespace\__loadI64($l2)));
namespace\__storeI64($l3 + 1504, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 1512, (namespace\__loadI64($l2 + 16)));
$l0 = (F134::run(($l0 + 472) & 0xFFFFFFFF, $l3));
$__bloodpdfEngineG0 = ($l3 + 3152) & 0xFFFFFFFF;
return $l0;
}
}
