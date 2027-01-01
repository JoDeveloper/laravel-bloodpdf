<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2464 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
namespace\f65(($l1 + 24) & 0xFFFFFFFF, $l0);
$l2 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 88, $l2);
namespace\__storeI64($l1 + 80, (namespace\__loadI64($l1 + 32)));
namespace\__storeI64($l1 + 72, (namespace\__loadI64($l1 + 24)));
F1744::run($l1, ($l1 + 72) & 0xFFFFFFFF);
namespace\__storeI32($l1 + 52, 0);
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 64, $l3);
namespace\__storeI64($l1 + 56, (namespace\__loadI64($l1 + 8)));
namespace\__storeI32($l1 + 48, (namespace\__loadI32($l1)));
if ((($l2 < 1))) { goto B23; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
B23:
$l0 = (namespace\f383(1240432, ($l1 + 48) & 0xFFFFFFFF));
if ((($l3 < 1))) { goto B30; }
namespace\f64(($l1 + 48) & 0xFFFFFFFF);
B30:
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l0;
}
}
