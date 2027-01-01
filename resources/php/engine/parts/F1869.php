<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1869 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadF64($l4));
$l7 = (namespace\__loadI328U($l4 + 12));
if ((($l7 !== 2))) { goto B7; }
namespace\__storeF64($l5 + 16, $l6);
namespace\__storeF64($l5, $l1);
namespace\__storeF64($l5 + 8, $l2);
namespace\__storeF64($l5 + 24, $l3 - $l2);
$t3 = namespace\__loadI32($l4 + 8);
F1853::run($l0, $l5, $t3);
goto B6;
B7:
$l1 = $l1 + ($l6 * (0.5));
$t4 = namespace\__loadI32($l4 + 8);
F1977::run($l0, $l1, $l2, $l1, $l3, $t4, $l6, $l7);
B6:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
