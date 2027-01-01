<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1608 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 64);
namespace\__storeI64($l2 + 56, 0);
$l3 = 1;
if (((F1603::run($l0, $l1, 1244256)) & 1)) { goto B12; }
$l3 = 1;
if (((F1603::run($l0, $l1, 1221136)) & 1)) { goto B12; }
$l3 = 0;
if (((((F1603::run($l0, $l1, 1244352)) & 1) === 0))) { goto B12; }
F726::run(($l2 + 56) & 0xFFFFFFFF, $l0, $l1, 1246512);
if (((namespace\__loadI328U($l2 + 56)))) { goto B26; }
$l4 = 0;
$l5 = 4;
$l1 = 0;
$l0 = 1050532;
goto B25;
B26:
$l4 = (namespace\__loadI64($l2 + 80));
$l5 = (namespace\__loadI64($l2 + 72));
$l1 = (namespace\__loadI32($l2 + 68));
$l0 = (namespace\__loadI32($l2 + 64));
B25:
namespace\__storeI64($l2 + 120, $l5);
namespace\__storeI32($l2 + 116, $l1);
namespace\__storeI32($l2 + 112, $l0);
namespace\__storeI64($l2 + 128, $l4);
namespace\f65(($l2 + 32) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 104, $l5);
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 88, (namespace\__loadI64($l2 + 32)));
if ((($l4 < 1))) { goto B57; }
namespace\f64(($l2 + 112) & 0xFFFFFFFF);
B57:
F884::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 152, $l4);
namespace\__storeI64($l2 + 144, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l2 + 136, (namespace\__loadI64($l2 + 8)));
if ((($l5 < 1))) { goto B70; }
namespace\f64(($l2 + 88) & 0xFFFFFFFF);
B70:
$l1 = (namespace\f386(1221016, ($l2 + 136) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B77; }
namespace\f64(($l2 + 136) & 0xFFFFFFFF);
B77:
$l3 = $l1 ^ 1;
B12:
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
return $l3;
}
}
