<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1863 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l3 <= (0.01)))) { goto B6; }
$l6 = (namespace\__loadF64($l4));
$l7 = (namespace\__loadI328U($l4 + 12));
if ((($l7 !== 2))) { goto B11; }
namespace\__storeF64($l5 + 24, $l6);
namespace\__storeF64($l5 + 16, $l3);
namespace\__storeF64($l5 + 8, $l2);
namespace\__storeF64($l5, $l1);
$t4 = namespace\__loadI32($l4 + 8);
F1853::run($l0, $l5, $t4);
goto B6;
B11:
$l2 = $l2 + ($l6 * (0.5));
$t5 = namespace\__loadI32($l4 + 8);
F1977::run($l0, $l1, $l2, $l1 + $l3, $l2, $t5, $l6, $l7);
B6:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
