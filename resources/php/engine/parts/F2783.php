<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2783 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = namespace\__fdiv($l0, $l2);
F2763::run($l4, $l5, $l2);
$l6 = (namespace\__loadF64($l4));
$l7 = (namespace\__loadF64($l4 + 8));
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5 + (namespace\__fdiv((($l1 + (($l0 - $l6) - $l7)) - ($l5 * $l3)), $l2));
}
}
