<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1187 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((namespace\__loadI328U($l2 + 3)) === 0))) { goto B8; }
$l6 = (namespace\__loadI64($l0 + 1592));
$l7 = (namespace\__loadI32($l1 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B7; }
$l8 = (namespace\__loadI32($l0 + 1584));
if (((namespace\__loadI328U((((($l8 + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3051) & 0xFFFFFFFF))))) { goto B8; }
$t8 = namespace\__loadI32($l3);
if ((($l7 !== $t8))) { goto B24; }
$l0 = (namespace\__loadI32($l4));
goto B23;
B24:
F554::run($l5, $l8, $l6, $l7);
namespace\__storeI32($l5 + 3048, (namespace\__loadI32($l2)));
$l0 = (F134::run(($l0 + 1328) & 0xFFFFFFFF, $l5));
namespace\__storeI32($l4, $l0);
namespace\__storeI32($l3, $l7);
B23:
namespace\__storeI32($l1 + 84, $l0);
B8:
$__bloodpdfEngineG0 = ($l5 + 3152) & 0xFFFFFFFF;
return;
B7:
namespace\f48(824746089, 5);
namespace\__trap();
}
}
