<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F116 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__storeI64($l5 + 40, $l4);
namespace\__storeI64($l5 + 32, $l3);
namespace\__storeI32($l5 + 28, $l2);
namespace\__storeI32($l5 + 24, $l1);
$l6 = ($l0 + 920) & 0xFFFFFFFF;
$l7 = (F334::run($l6, ($l5 + 24) & 0xFFFFFFFF));
if (((($l7 & 255) !== 1))) { goto B12; }
$l0 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((($l4 < 1))) { goto B11; }
namespace\f64(($l5 + 24) & 0xFFFFFFFF);
goto B11;
B12:
namespace\__storeI64($l5, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l5 + 32)));
$l7 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 16, $l7);
$l8 = ($l0 + 1328) & 0xFFFFFFFF;
$l0 = (namespace\__loadI32($l0 + 1336));
if ((($l7 > 0))) { goto B35; }
if ((($l7 !== -5764607523034234880))) { goto B34; }
B35:
namespace\f115($l5);
B34:
$l8 = (namespace\f69($l8, 24, 2950132361));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l5)));
F338::run($l6, $l1, $l2, $l3, $l4, $l0);
B11:
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return $l0;
}
}
