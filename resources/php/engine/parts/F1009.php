<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1009 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
$l13 = 0;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B4; }
F1010::run($l1, ($l10 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF);
$l13 = ((namespace\__loadI32($l1 + 3580)) + 1) & 0xFFFFFFFF;
if ((($l13 === 0))) { goto B3; }
namespace\__storeI32($l1 + 3580, $l13);
F573::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$l9 = (namespace\__loadI32($l1 + 3580));
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l9))) { goto B2; }
namespace\__storeI32($l1 + 3580, $l7);
F1010::run($l1, ((($l10 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF) + 4294967208) & 0xFFFFFFFF);
return;
B4:
namespace\f48(935955442, 5);
namespace\__trap();
B3:
namespace\f45(935955442, 9);
namespace\__trap();
B2:
namespace\f45(935955442, 27);
namespace\__trap();
}
}
