<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2767 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2757::run(($l2 + 32) & 0xFFFFFFFF, $l0, $l0);
F2757::run(($l2 + 16) & 0xFFFFFFFF, $l1, $l1);
$l0 = (namespace\__loadF64($l2 + 32));
$l3 = (namespace\__loadF64($l2 + 16));
$l1 = $l0 + $l3;
$l4 = (namespace\__loadF64($l2 + 40));
$l5 = (namespace\__loadF64($l2 + 24));
$l3 = $l3 - ($l1 - $l0);
$l0 = sqrt(($l1 + (($l4 + $l5) + $l3)));
F2757::run($l2, $l0, $l0);
$l6 = (namespace\__loadF64($l2 + 8));
$l7 = (namespace\__loadF64($l2));
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0 + (namespace\__fdiv(((($l1 - $l7) + ($l4 - $l6)) + ($l5 + $l3)), ($l0 + $l0)));
}
}
