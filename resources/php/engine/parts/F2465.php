<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2465 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f175(($l4 + 120) & 0xFFFFFFFF, $l2, 1244864);
$l5 = (namespace\f188(($l4 + 120) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 120)) < 2))) { goto B15; }
namespace\f171(($l4 + 120) & 0xFFFFFFFF);
B15:
$l6 = (namespace\__loadF64($l3));
$l7 = (namespace\__loadF64($l3 + 16));
namespace\f175(($l4 + 64) & 0xFFFFFFFF, $l2, 1244936);
$l8 = (namespace\f188(($l4 + 64) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 64)) < 2))) { goto B28; }
namespace\f171(($l4 + 64) & 0xFFFFFFFF);
B28:
$l5 = $l5 * $l7;
$l9 = (namespace\__loadF64($l3 + 8));
$l10 = (namespace\__loadF64($l3 + 24));
namespace\f175(($l4 + 8) & 0xFFFFFFFF, $l2, 1234320);
$l8 = $l10 * ((1.0) - $l8);
$l11 = (namespace\f188(($l4 + 8) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 8)) < 2))) { goto B43; }
namespace\f171(($l4 + 8) & 0xFFFFFFFF);
B43:
$l12 = $l6 + $l5;
$l5 = $l9 + $l8;
if (((($l1 & 1) === 0))) { goto B52; }
$l6 = $l6 + ($l7 * $l11);
$l7 = $l12;
goto B51;
B52:
$l6 = $l9 + ($l10 * ((1.0) - $l11));
$l7 = $l5;
$l5 = $l12;
B51:
namespace\__storeF64($l0 + 16, $l6);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
