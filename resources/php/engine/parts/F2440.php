<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2440 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l1 + 8));
if ((($l6 === 0))) { goto B4; }
$t2 = namespace\__loadI32($l1);
F2448::run(($l5 + 40) & 0xFFFFFFFF, $l0, $t2, $l6, 0, $l2, $l3);
namespace\__storeI64($l1 + 8, 0);
if ((((namespace\__loadI64($l5 + 48)) === 0))) { goto B12; }
namespace\__storeI648((($l5 + 31) & 0xFFFFFFFF), 0);
namespace\__storeI6416((($l5 + 29) & 0xFFFFFFFF), 0);
namespace\__storeI6432($l5 + 25, 0);
namespace\__storeI32($l5 + 32, 0);
namespace\__storeI328($l5 + 24, 0);
namespace\__storeI3216($l5 + 36, 8);
namespace\__storeI64($l5, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l5 + 48)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l5 + 56)));
F2441::run($l4, $l5);
goto B4;
B12:
$t8 = namespace\__loadI32($l5 + 40);
$t9 = namespace\__loadI64($l5 + 56);
F1155::run($t8, 0, $t9);
B4:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
