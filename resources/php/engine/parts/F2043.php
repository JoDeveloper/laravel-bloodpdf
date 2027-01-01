<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2043 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1885::run(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
$l0 = (namespace\__loadI328U($l2 + 8));
$l3 = (namespace\__loadF64($l2 + 16));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return (($l0 === 1)) ? $l3 : $l1;
}
}
