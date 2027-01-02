<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2072 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l3 === 0))) === 0))) { goto B7; }
$l4 = 1299584;
goto B6;
B7:
$l4 = (namespace\__loadI32($l1));
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B6; }
namespace\__store24($l2 + 8, 0, $l3, $l4);
F1983::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l3, 943634705);
$l4 = (namespace\__loadI32($l2 + 8));
$l5 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l1, (namespace\__loadI64($l2 + 24)), $l5, $l4);
B6:
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0, $l4);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
