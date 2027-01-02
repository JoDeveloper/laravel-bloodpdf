<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1299 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
$l12 = 0;
$l11 = (namespace\__loadI32($l1 + 4948));
if ((($l11 <= 255))) { goto B2; }
F703::run($l0, 4, 0);
return;
B2:
namespace\__storeI32($l1 + 4948, ($l11 + 1) & 0xFFFFFFFF);
$l11 = (namespace\__loadI32($l1 + 4952));
$l12 = ($l11 + 12) & 0xFFFFFFFF;
if ((($l12 < $l11))) { goto B14; }
namespace\__storeI32($l1 + 4952, $l12);
$l11 = ((namespace\__loadI32($l1 + 4936)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B13; }
namespace\__storeI32($l1 + 4936, $l11);
F1807::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
F1808::run($l1);
$l0 = (namespace\__loadI32($l1 + 4952));
$l11 = ($l0 + 4294967284) & 0xFFFFFFFF;
if ((($l11 > $l0))) { goto B12; }
namespace\__storeI32($l1 + 4952, $l11);
$l0 = (namespace\__loadI32($l1 + 4948));
$l11 = ($l0 + 4294967295) & 0xFFFFFFFF;
if ((($l11 > $l0))) { goto B11; }
namespace\__storeI32($l1 + 4948, $l11);
return;
B14:
namespace\f45(1519689483, 21);
namespace\__trap();
B13:
namespace\f45(1519689483, 28);
namespace\__trap();
B12:
namespace\f45(1519689483, 48);
namespace\__trap();
B11:
namespace\f45(1519689483, 55);
namespace\__trap();
}
}
