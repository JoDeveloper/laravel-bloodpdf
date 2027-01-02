<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1774 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI64($l1 + 2432));
$l12 = $l3;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10; }
$l13 = (namespace\__loadI32($l1 + 2424));
$l14 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($l13 + $l14) & 0xFFFFFFFF)));
if (((((int)(((namespace\__loadI64($l1 + 2440)) === 0))) === 0))) { goto B21; }
namespace\__store24($l10 + 8, 0, $l11, $l13);
namespace\f579(($l10 + 8) & 0xFFFFFFFF, $l11, $l11, 3767126435);
$l13 = (namespace\__loadI32($l10 + 8));
$l11 = (namespace\__loadI64($l10 + 16));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l10 + 24)), $l11, $l13);
B21:
namespace\__storeI32((($l13 + $l14) & 0xFFFFFFFF), $l4);
$l13 = (namespace\__loadI32($l1 + 4952));
$l4 = ($l13 + 3) & 0xFFFFFFFF;
if ((($l4 < $l13))) { goto B9; }
namespace\__storeI32($l1 + 4952, $l4);
F508::run($l0, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9);
$l13 = (namespace\__loadI32($l1 + 4952));
$l4 = ($l13 + 4294967293) & 0xFFFFFFFF;
if ((($l4 > $l13))) { goto B8; }
namespace\__storeI32($l1 + 4952, $l4);
$l11 = (namespace\__loadI64($l1 + 2432));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B7; }
$l13 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B60; }
namespace\__store24($l10 + 8, 0, $l11, $l13);
namespace\f579(($l10 + 8) & 0xFFFFFFFF, $l11, $l11, 3767126435);
$l13 = (namespace\__loadI32($l10 + 8));
$l12 = (namespace\__loadI64($l10 + 16));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l10 + 24)), $l12, $l13);
B60:
namespace\__storeI32((($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
return;
B10:
namespace\f48(1883563217, 6);
namespace\__trap();
B9:
namespace\f45(1883563217, 17);
namespace\__trap();
B8:
namespace\f45(1883563217, 34);
namespace\__trap();
B7:
namespace\f48(1883563217, 38);
namespace\__trap();
}
}
