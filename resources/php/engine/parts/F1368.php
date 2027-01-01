<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1368 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F720::run(($l4 + 96) & 0xFFFFFFFF, $l0, $l1, $l2);
if ((((namespace\__loadI328U($l4 + 96)) === 0))) { goto B8; }
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 104)));
namespace\f65(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 64, $l5);
$l6 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 56, $l6);
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 24)));
if ((((namespace\__loadI64($l4 + 88)) < 1))) { goto B27; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
B27:
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 0))) { goto B33; }
if ((($l5 < 1))) { goto B8; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
goto B8;
B33:
F2032::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 16));
$l7 = (namespace\__loadI64($l4 + 8));
if ((($l5 < 1))) { goto B46; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B46:
$l5 = (($l7 === 0)) ? $l3 : $l6;
$l3 = (($l5 === 0)) ? $l3 : (($l5 & 0xFFFFFFFF));
B8:
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l3;
}
}
