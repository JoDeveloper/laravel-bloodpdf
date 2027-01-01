<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F635 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 32) & 0xFFFFFFFF;
F632::run($l9, $l1);
$l10 = 0.0;
$l11 = (namespace\__loadF64($l0 + 8));
$l12 = ((namespace\__loadF64($l0 + 24)) - $l6) - $l7;
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B12; }
$l10 = $l12;
if ((($l12 != (0.0)))) { goto B12; }
$l10 = 0.0;
B12:
namespace\__storeF64($l8 + 32, $l10);
namespace\__storeF64($l8 + 24, (namespace\__loadF64($l0 + 16)));
namespace\__storeF64($l8 + 8, (namespace\__loadF64($l0)));
namespace\__storeF64($l8 + 16, $l7 + ($l6 + $l11));
F146::run(($l8 + 40) & 0xFFFFFFFF, 8, ($l8 + 8) & 0xFFFFFFFF, $l4, $l5, 0, 0, $l2);
namespace\f454($l9, ($l8 + 40) & 0xFFFFFFFF);
F632::run($l9, $l3);
$__bloodpdfEngineG0 = ($l8 + 144) & 0xFFFFFFFF;
}
}
