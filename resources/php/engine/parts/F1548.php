<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1548 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F1549::run(($l7 + 14) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI328U($l7 + 15));
$l1 = (namespace\__loadI328U($l7 + 14));
if (((((int)(($l3 > (0.0)))) === 0))) { goto B13; }
if (((((int)(($l5 > (0.0)))) === 0))) { goto B13; }
if (((($l1 & 255) !== 2))) { goto B13; }
$l9 = 1.0;
$l10 = \floor(((namespace\__fdiv($l3, $l5)) + (0.5)));
if ((($l10 < (1.0)))) { goto B21; }
if ((($l10 != $l10))) { goto B21; }
$l9 = $l10;
if ((($l10 != (1.0)))) { goto B21; }
$l9 = 1.0;
B21:
$l3 = namespace\__fdiv($l3, $l9);
if (((($l8 & 255) === 2))) { goto B12; }
if (((namespace\__loadI328U($l2 + 40)) & 255)) { goto B12; }
if (((((((namespace\__loadI328U($l2 + 48)) + 4294967295) & 0xFFFFFFFF) & 255) < 2))) { goto B12; }
$l6 = $l6 * (namespace\__fdiv($l3, $l5));
goto B12;
B13:
$l3 = $l5;
B12:
if (((((int)(($l6 > (0.0)))) === 0))) { goto B47; }
if (((((int)(($l4 > (0.0)))) === 0))) { goto B47; }
if (((($l8 & 255) !== 2))) { goto B47; }
$l10 = 1.0;
$l5 = \floor(((namespace\__fdiv($l4, $l6)) + (0.5)));
if ((($l5 < (1.0)))) { goto B55; }
if ((($l5 != $l5))) { goto B55; }
$l10 = $l5;
if ((($l5 != (1.0)))) { goto B55; }
$l10 = 1.0;
B55:
$l5 = namespace\__fdiv($l4, $l10);
if (((($l1 & 255) === 2))) { goto B46; }
if (((namespace\__loadI328U($l2 + 16)) & 255)) { goto B46; }
if (((((((namespace\__loadI328U($l2 + 48)) + 4294967295) & 0xFFFFFFFF) & 255) < 2))) { goto B46; }
$l3 = $l3 * (namespace\__fdiv($l5, $l6));
goto B46;
B47:
$l5 = $l6;
B46:
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
