<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2277 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if (((($l1 & 1) === 0))) { goto B5; }
F2097::run($l7, $l0, $l2, $l5, $l6);
$t1 = namespace\__loadF64($l7 + 8);
$l6 = (((namespace\__loadI64($l7)) === 0)) ? (0.0) : $t1;
goto B4;
B5:
$t3 = F2081::run($l0, 0.0);
$l6 = $l3 + ($l4 * $t3);
B4:
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
return $l6;
}
}
