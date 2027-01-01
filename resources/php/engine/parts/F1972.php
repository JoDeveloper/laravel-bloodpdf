<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1972 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadF64($l1));
if ((($l10 <= (0.0)))) { goto B7; }
$l11 = (namespace\__loadI328U($l1 + 12));
if ((($l11 < 2))) { goto B7; }
if ((((namespace\__loadI328U($l1 + 11)) === 0))) { goto B7; }
if ((($l11 !== 2))) { goto B20; }
F1413::run(($l9 + 24) & 0xFFFFFFFF, $l2);
F1842::run($l0, ($l9 + 24) & 0xFFFFFFFF, 0);
$t7 = namespace\__loadI32($l1 + 8);
F1853::run($l0, $l3, $t7);
goto B19;
B20:
F1413::run($l9, $l2);
F1842::run($l0, $l9, 0);
$l12 = (namespace\__loadF64($l3 + 16));
if (((((int)(($l12 > $l10))) === 0))) { goto B31; }
$l13 = (namespace\__loadF64($l3 + 24));
if (((((int)(($l13 > $l10))) === 0))) { goto B31; }
namespace\__storeF64($l9 + 136, $l13 - $l10);
namespace\__storeF64($l9 + 128, $l12 - $l10);
$l8 = $l10 * (0.5);
$t12 = namespace\__loadF64($l3 + 8);
namespace\__storeF64($l9 + 120, $l8 + $t12);
$t13 = namespace\__loadF64($l3);
namespace\__storeF64($l9 + 112, $l8 + $t13);
F1401::run(($l9 + 48) & 0xFFFFFFFF, $l4, $l8);
$t14 = namespace\__loadI32($l1 + 8);
F1834::run($l0, ($l9 + 112) & 0xFFFFFFFF, ($l9 + 48) & 0xFFFFFFFF, $t14, $l10, $l11);
goto B19;
B31:
$t15 = namespace\__loadI32($l1 + 8);
F1974::run($l0, $l5, $l6, $l7, $l8, $t15, $l10, $l11);
B19:
F1409::run($l0);
B7:
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
