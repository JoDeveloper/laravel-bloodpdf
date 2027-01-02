<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1396 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineG0;
$l11 = 0;
$l9 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadI328U($l1 + 106));
if ((($l10 === 3))) { goto B7; }
if ((($l10 === 14))) { goto B7; }
$t3 = namespace\__loadI64($l2 + 264);
$l11 = (namespace\__loadI32($l1 + 84));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B5; }
$l10 = 0;
if (((namespace\__loadI328U((((namespace\__loadI32($l2 + 256)) + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3062)))) { goto B6; }
B7:
$l10 = 1;
F755::run(($l9 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l8 + 1) & 0xFFFFFFFF);
B6:
namespace\__storeI328($l9 + 8, $l10);
F1490::run($l0, $l1, ($l9 + 8) & 0xFFFFFFFF, $l2, $l3, $l5, $l6);
$__bloodpdfEngineG0 = ($l9 + 48) & 0xFFFFFFFF;
return;
B5:
namespace\f48(33158362, 14);
namespace\__trap();
}
}
