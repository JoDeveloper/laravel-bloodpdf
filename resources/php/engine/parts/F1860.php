<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1860 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t1 = (namespace\__loadI328U($l0));
if ($t1 === 0) { goto B6; } elseif ($t1 === 1) { goto B5; } elseif ($t1 === 2) { goto B7; } else { goto B6; }
B7:
$l1 = $l2;
goto B5;
B6:
$l5 = (namespace\__loadI64($l0 + 24));
namespace\__storeI64($l4 + 24, $l5);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l0 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l0 + 8)));
if (((((($l5 & 0xFFFFFFFF)) & 255) === 0))) { goto B5; }
$l1 = (namespace\f245(($l4 + 8) & 0xFFFFFFFF, $l3));
B5:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}
}
