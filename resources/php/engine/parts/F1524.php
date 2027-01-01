<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1524 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((namespace\__loadI328U($l1 + 336)))) { goto B7; }
$l6 = 0;
$l7 = 0;
goto B6;
B7:
namespace\__storeF64($l5 + 24, ((namespace\__loadI328U($l1 + 3037))) ? ($l2 + $l4) : $l2);
namespace\__storeI64($l5 + 16, 1);
F1114::run($l5, ($l1 + 344) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, $l3);
$l7 = (namespace\__loadI64($l5 + 8));
$l6 = (namespace\__loadI64($l5));
B6:
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
