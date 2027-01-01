<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1138 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((namespace\__loadI328U($l2 + 3)) === 0))) { goto B6; }
$t2 = namespace\__loadI64($l0 + 1568);
$l6 = (namespace\__loadI32($l1 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B5; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3027) & 0xFFFFFFFF))))) { goto B6; }
$t8 = namespace\__loadI32($l3);
if ((($l6 !== $t8))) { goto B20; }
$l0 = (namespace\__loadI32($l4));
goto B19;
B20:
$l0 = ($l0 + 1304) & 0xFFFFFFFF;
F497::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l6);
namespace\__storeI32($l5 + 3032, (namespace\__loadI32($l2)));
$l0 = (F139::run($l0, ($l5 + 8) & 0xFFFFFFFF));
namespace\__storeI32($l4, $l0);
namespace\__storeI32($l3, $l6);
B19:
namespace\__storeI32($l1 + 84, $l0);
B6:
$__bloodpdfEngineG0 = ($l5 + 3136) & 0xFFFFFFFF;
return;
B5:
namespace\f48(824746089, 5);
namespace\__trap();
}
}
