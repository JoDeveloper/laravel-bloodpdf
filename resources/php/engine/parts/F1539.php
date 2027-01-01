<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1539 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 6256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l0 = ($l0 + 472) & 0xFFFFFFFF;
F544::run(($l3 + 3128) & 0xFFFFFFFF, $l0, $l1);
$l1 = (namespace\__loadI328U($l3 + 4616));
if ((($l1 === 2))) { goto B7; }
if ((($l1 !== 3))) { goto B6; }
if ((((namespace\__loadF64($l3 + 4608)) == (0.0)))) { goto B6; }
B7:
namespace\__storeI328($l3 + 4616, 0);
namespace\__storeI64($l3 + 4608, 0);
namespace\__storeI64($l3 + 4600, 0);
B6:
$l1 = (namespace\__loadI328U($l3 + 4688));
if ((($l1 === 2))) { goto B23; }
if ((($l1 !== 3))) { goto B22; }
if ((((namespace\__loadF64($l3 + 4680)) == (0.0)))) { goto B22; }
B23:
$l1 = ($l3 + 4672) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1, 0);
namespace\__storeI328($l3 + 4688, ($l2 ^ 4294967295) & 1);
B22:
$l1 = (namespace\__loadI328U($l3 + 4712));
if ((($l1 === 2))) { goto B40; }
if ((($l1 !== 3))) { goto B39; }
if ((((namespace\__loadF64($l3 + 4704)) == (0.0)))) { goto B39; }
B40:
namespace\__storeI64($l3 + 4704, 0);
namespace\__storeI64($l3 + 4696, 0);
namespace\__storeI328($l3 + 4712, ($l2 & 1) ? 0 : 4);
B39:
namespace\__copy($__bloodpdfEngineM, $l3, ($l3 + 3128) & 0xFFFFFFFF, 3128);
$l2 = (F140::run($l0, $l3));
$__bloodpdfEngineG0 = ($l3 + 6256) & 0xFFFFFFFF;
return $l2;
}
}
