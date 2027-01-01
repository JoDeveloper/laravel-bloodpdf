<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1196 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((namespace\__loadI328U($l1 + 2976)) !== 1))) { goto B6; }
if ((((namespace\__loadI32($l1 + 2984)) !== $l3))) { goto B6; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 3016)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 3008)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 3000)));
namespace\__storeI64($l0, (namespace\__loadI64($l1 + 2992)));
goto B5;
B6:
$t8 = namespace\__loadI64($l1 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B4; }
$t10 = namespace\__loadI32($l1 + 256);
F1184::run(($l4 + 48) & 0xFFFFFFFF, $l2, ($t10 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
namespace\__storeI32($l1 + 2984, $l3);
namespace\__storeI328($l1 + 2976, 1);
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l4 + 48)));
namespace\__copy($__bloodpdfEngineM, ($l1 + 2988) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, 36);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 48)));
B5:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
B4:
namespace\f48(858062416, 13);
namespace\__trap();
}
}
