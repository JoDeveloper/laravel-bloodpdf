<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1138 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f968(($l3 + 8) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 24));
$l1 = (namespace\__loadI32($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
if (((((int)(($l5 === 0))) === 0))) { goto B15; }
namespace\f315($l1, 0, $l4);
goto B14;
B15:
F927::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI328U($l3 + 80)) === 1))) { goto B13; }
namespace\f315($l1, $l5, $l4);
B14:
$l1 = 0;
goto B12;
B13:
$l6 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 104)));
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 88)));
if ((($l5 === 1))) { goto B40; }
F927::run(($l3 + 80) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
namespace\f315($l1, $l5, $l4);
if (((namespace\__loadI328U($l3 + 80)))) { goto B45; }
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l3 + 56)));
goto B39;
B45:
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 104)));
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l3 + 88)));
goto B39;
B40:
namespace\f315($l1, 1, $l4);
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l3 + 56)));
B39:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l6, (namespace\__loadI64($l3 + 56)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l3 + 48)));
$l1 = 1;
B12:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
