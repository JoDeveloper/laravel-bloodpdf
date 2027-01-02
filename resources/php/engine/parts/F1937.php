<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1937 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if (((($l5 & 1) === 0))) { goto B5; }
F1651::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l6);
$l5 = (namespace\__loadI32($l7 + 8));
$l4 = (namespace\__loadI64($l7 + 16));
F2445::run($l0, $l1, $l2, (($l4 === 0)) ? 1299584 : $l5, $l4, 1);
if ((((namespace\__loadI64($l7 + 24)) === 0))) { goto B4; }
namespace\f80($l5);
goto B4;
B5:
F2445::run($l0, $l1, $l2, $l3, $l4, 0);
B4:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
