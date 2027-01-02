<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2260 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 64);
namespace\__storeI64($l5 + 56, 0);
F1917::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l2, $l3);
if (((namespace\__loadI328U($l5 + 56)))) { goto B13; }
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l5 + 152, $l6);
namespace\__storeI64($l5 + 144, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l5 + 136, (namespace\__loadI64($l4)));
if ((($l6 > 0))) { goto B24; }
if ((($l6 !== -5764607523034234880))) { goto B12; }
B24:
namespace\f115(($l5 + 136) & 0xFFFFFFFF);
goto B12;
B13:
namespace\__storeI64($l5 + 152, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l5 + 144, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l5 + 136, (namespace\__loadI64($l5 + 64)));
B12:
namespace\__storeI64($l5 + 128, (namespace\__loadI64($l5 + 152)));
namespace\__storeI64($l5 + 120, (namespace\__loadI64($l5 + 144)));
namespace\__storeI64($l5 + 112, (namespace\__loadI64($l5 + 136)));
namespace\f65(($l5 + 32) & 0xFFFFFFFF, ($l5 + 112) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 48));
namespace\__storeI64($l5 + 104, $l6);
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l5 + 32)));
if ((((namespace\__loadI64($l5 + 128)) < 1))) { goto B54; }
namespace\f64(($l5 + 112) & 0xFFFFFFFF);
B54:
F1910::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 24));
$l8 = (namespace\__loadI64($l5 + 16));
$l4 = (namespace\__loadI32($l5 + 8));
if ((($l6 < 1))) { goto B67; }
namespace\f64(($l5 + 88) & 0xFFFFFFFF);
B67:
namespace\__storeI32($l0, $l4);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
