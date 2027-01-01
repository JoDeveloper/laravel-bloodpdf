<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F208 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l1 = (F246::run($l1, 1245968));
if ((($l1 === 0))) { goto B7; }
if ((((namespace\__loadI328U($l1)) !== 4))) { goto B7; }
$l4 = (F185::run($l1));
if ((($l4 === 0))) { goto B7; }
F194::run(($l3 + 24) & 0xFFFFFFFF, $l1, namespace\__remu64($l2, $l4));
namespace\f190($l3, ($l3 + 24) & 0xFFFFFFFF, 1060402, 0, 7, 0);
$l2 = (namespace\__loadI64($l3 + 16));
$l4 = (namespace\__loadI64($l3 + 8));
$l5 = (namespace\__loadI32($l3 + 4));
$l1 = (namespace\__loadI32($l3));
if ((((namespace\__loadI328U($l3 + 24)) < 2))) { goto B6; }
namespace\f179(($l3 + 24) & 0xFFFFFFFF);
goto B6;
B7:
$l4 = 7;
$l1 = 1088624;
$l2 = namespace\__remu64($l2, 9);
if ((((7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B37; }
$l1 = (namespace\__loadI32((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1217784));
B37:
$l2 = 0;
$l5 = 0;
B6:
namespace\__storeI32($l0, $l1);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
