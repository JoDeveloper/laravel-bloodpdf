<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1236 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
$l12 = 0;
$l11 = (namespace\__loadI32($l1 + 4640));
if ((($l11 <= 255))) { goto B2; }
F679::run($l0, 4, 0);
return;
B2:
namespace\__storeI32($l1 + 4640, ($l11 + 1) & 0xFFFFFFFF);
$l11 = (namespace\__loadI32($l1 + 4644));
$l12 = ($l11 + 12) & 0xFFFFFFFF;
if ((($l12 < $l11))) { goto B13; }
namespace\__storeI32($l1 + 4644, $l12);
F1797::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
$l0 = (namespace\__loadI32($l1 + 4644));
$l11 = ($l0 + 4294967284) & 0xFFFFFFFF;
if ((($l11 > $l0))) { goto B12; }
namespace\__storeI32($l1 + 4644, $l11);
$l0 = (namespace\__loadI32($l1 + 4640));
$l11 = ($l0 + 4294967295) & 0xFFFFFFFF;
if ((($l11 > $l0))) { goto B11; }
namespace\__storeI32($l1 + 4640, $l11);
return;
B13:
namespace\f45(1519689483, 21);
namespace\__trap();
B12:
namespace\f45(1519689483, 39);
namespace\__trap();
B11:
namespace\f45(1519689483, 46);
namespace\__trap();
}
}
