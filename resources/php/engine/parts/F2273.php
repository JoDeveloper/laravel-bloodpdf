<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2273 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F285::run(($l4 + 96) & 0xFFFFFFFF, $l1, $l2, $l3);
if (((namespace\__loadI328U($l4 + 96)))) { goto B10; }
$l5 = 0;
$l6 = 0;
goto B9;
B10:
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 104)));
namespace\f65(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 64, $l7);
$l5 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 56, $l5);
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 24)));
if ((((namespace\__loadI64($l4 + 88)) < 1))) { goto B33; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
B33:
$l6 = 0;
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B41; }
$l8 = 0;
$l5 = 0;
if ((($l7 >= 1))) { goto B40; }
goto B9;
B41:
F925::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 8));
$l8 = (namespace\__loadI64($l4 + 16));
$l5 = $l8;
if ((($l7 < 1))) { goto B9; }
B40:
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
$l5 = $l8;
B9:
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
