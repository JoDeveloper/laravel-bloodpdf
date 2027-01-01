<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F242 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f182(($l2 + 48) & 0xFFFFFFFF, $l1, 1234272);
$l3 = (namespace\f195(($l2 + 48) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l2 + 48)) < 2))) { goto B9; }
namespace\f178(($l2 + 48) & 0xFFFFFFFF);
B9:
if (((((int)(($l3 < (1.0)))) === 0))) { goto B15; }
namespace\__store24($l2 + 104, 0, 10, 1090207);
F208::run($l2, (($l3 < (0.0))) ? (0.0) : $l3);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 40, $l4);
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l2)));
namespace\f191(($l2 + 24) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
if ((($l4 < 1))) { goto B31; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B31:
namespace\f186(($l2 + 104) & 0xFFFFFFFF, 1091186, 1, 4122274715);
namespace\f187($l0, ($l2 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 120)) < 1))) { goto B15; }
namespace\f64(($l2 + 104) & 0xFFFFFFFF);
B15:
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
