<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2208 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1563::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0.0, 0.0);
$l7 = (namespace\__loadI32($l6 + 8));
$l8 = (namespace\__loadI64($l6 + 16));
F1567::run($l0, (($l8 === 0)) ? 1298688 : $l7, $l8, $l5);
if ((((namespace\__loadI64($l6 + 24)) === 0))) { goto B12; }
namespace\f85($l7);
B12:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
