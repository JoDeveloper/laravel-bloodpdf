<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F235 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f175(($l2 + 48) & 0xFFFFFFFF, $l1, 1234512);
$l3 = (namespace\f188(($l2 + 48) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l2 + 48)) < 2))) { goto B9; }
namespace\f171(($l2 + 48) & 0xFFFFFFFF);
B9:
if (((((int)(($l3 < (1.0)))) === 0))) { goto B15; }
namespace\__store24($l2 + 104, 0, 10, 1091148);
F201::run($l2, (($l3 < (0.0))) ? (0.0) : $l3);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 40, $l4);
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l2)));
namespace\f184(($l2 + 24) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
if ((($l4 < 1))) { goto B31; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B31:
namespace\f179(($l2 + 104) & 0xFFFFFFFF, 1092127, 1, 4122274715);
namespace\f180($l0, ($l2 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 120)) < 1))) { goto B15; }
namespace\f64(($l2 + 104) & 0xFFFFFFFF);
B15:
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
