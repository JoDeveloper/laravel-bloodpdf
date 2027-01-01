<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2041 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65($l2, $l0);
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l2)));
if (((((namespace\f887(($l2 + 24) & 0xFFFFFFFF, 1246584)) & 1) === 0))) { goto B12; }
$l1 = (F2043::run(($l2 + 24) & 0xFFFFFFFF, $l1 * (100.0)));
if ((((namespace\__loadI64($l2 + 40)) < 1))) { goto B18; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B18:
$l1 = namespace\__fdiv($l1, (100.0));
goto B11;
B12:
$l1 = (F2043::run(($l2 + 24) & 0xFFFFFFFF, $l1));
if ((((namespace\__loadI64($l2 + 40)) <= 0))) { goto B11; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l1;
}
}
