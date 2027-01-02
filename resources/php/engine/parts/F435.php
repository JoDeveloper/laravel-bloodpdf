<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F435 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI32($l1 + 92));
if ((($l3 === 4294967295))) { goto B8; }
$t2 = namespace\__loadI64($l0 + 2848);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B8; }
$l3 = ((namespace\__loadI32($l0 + 2840)) + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l3 + 676));
if ((($l4 === 4294967295))) { goto B8; }
namespace\__storeI32($l0 + 3464, $l4);
namespace\__storeI32($l0 + 3468, (namespace\__loadI32($l3 + 680)));
goto B7;
B8:
$l5 = (namespace\__loadI64($l0 + 1592));
$l3 = (namespace\__loadI32($l1 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = (namespace\__loadI32($l0 + 1584));
$l6 = ($l4 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l6 + 3051) & 0xFFFFFFFF))) === 0))) { goto B7; }
namespace\__storeI32($l0 + 3488, (namespace\__loadI32($l6 + 3048)));
F554::run($l2, $l4, $l5, $l3);
namespace\__storeI32($l2 + 3048, 0);
namespace\__storeI32($l1 + 84, (F134::run(($l0 + 1328) & 0xFFFFFFFF, $l2)));
B7:
$__bloodpdfEngineG0 = ($l2 + 3152) & 0xFFFFFFFF;
}
}
