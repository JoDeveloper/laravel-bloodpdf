<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2558 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F2559::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2);
$l2 = (namespace\__loadI32($l6 + 8));
$l7 = (namespace\__loadI64($l6 + 16));
F2560::run($l0, $l1, (($l7 === 0)) ? 1299584 : $l2, $l7, $l3, $l4, $l5);
if ((((namespace\__loadI64($l6 + 24)) === 0))) { goto B11; }
namespace\f80($l2);
B11:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
