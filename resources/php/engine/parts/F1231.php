<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1231 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l11 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI32($l1 + 3608));
if ((($l12 <= 255))) { goto B11; }
F632::run($l0, 6, 0);
goto B10;
B11:
namespace\__storeI32($l1 + 3608, ($l12 + 1) & 0xFFFFFFFF);
$l12 = 0;
$t2 = namespace\__loadI64($l1 + 1424);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B21; }
$l12 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B21:
F1490::run(($l11 + 8) & 0xFFFFFFFF, $l1, $l3);
$l13 = (namespace\__loadI32($l1 + 3612));
$l14 = ($l13 + 17) & 0xFFFFFFFF;
if ((($l14 < $l13))) { goto B9; }
namespace\__storeI32($l1 + 3612, $l14);
$l13 = (namespace\__loadI32($l11 + 8));
$l15 = (namespace\__loadI64($l11 + 16));
F936::run($l0, $l1, $l2, $l3, $l12, (($l15 === 0)) ? 1298688 : $l13, $l15, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
if ((((namespace\__loadI64($l11 + 24)) === 0))) { goto B41; }
namespace\f85($l13);
B41:
$l3 = (namespace\__loadI32($l1 + 3612));
$l0 = ($l3 + 4294967279) & 0xFFFFFFFF;
if ((($l0 > $l3))) { goto B8; }
namespace\__storeI32($l1 + 3612, $l0);
$l3 = (namespace\__loadI32($l1 + 3608));
$l0 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ((($l0 > $l3))) { goto B7; }
namespace\__storeI32($l1 + 3608, $l0);
B10:
$__bloodpdfEngineG0 = ($l11 + 32) & 0xFFFFFFFF;
return;
B9:
namespace\f45(544628883, 32);
namespace\__trap();
B8:
namespace\f45(544628883, 53);
namespace\__trap();
B7:
namespace\f45(544628883, 60);
namespace\__trap();
}
}
