<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2006 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI328U($l0 + 3128));
$t1 = namespace\__loadI328U($l0 + 3078);
F2481::run(($l5 + 48) & 0xFFFFFFFF, $l2, $l6, $t1);
$l7 = (namespace\__loadI64($l5 + 64));
namespace\__storeI64($l5 + 136, $l7);
namespace\__storeI64($l5 + 128, (namespace\__loadI64($l5 + 56)));
namespace\__storeI64($l5 + 120, (namespace\__loadI64($l5 + 48)));
namespace\f65(($l5 + 24) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 88, $l8);
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 24)));
F284::run($l5, ($l5 + 72) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 112, $l9);
$l10 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l5 + 104, $l10);
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l5)));
if ((($l8 < 1))) { goto B36; }
namespace\f64(($l5 + 72) & 0xFFFFFFFF);
B36:
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 0))) { goto B43; }
if ((($l9 < 1))) { goto B46; }
namespace\f64(($l5 + 96) & 0xFFFFFFFF);
B46:
$l0 = 0;
if ((($l7 < 1))) { goto B41; }
goto B42;
B43:
$l0 = (F1082::run($l0, $l1, ($l5 + 120) & 0xFFFFFFFF, $l3, ($l5 + 96) & 0xFFFFFFFF, $l6, $l4));
if ((($l9 < 1))) { goto B58; }
namespace\f64(($l5 + 96) & 0xFFFFFFFF);
B58:
if ((($l7 < 1))) { goto B41; }
B42:
namespace\f64(($l5 + 120) & 0xFFFFFFFF);
B41:
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
return $l0;
}
}
