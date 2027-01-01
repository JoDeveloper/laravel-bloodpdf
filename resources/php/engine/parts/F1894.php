<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1894 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1895::run($l5, $l0, $l1, $l2, $l3, $l4);
$l6 = (namespace\__loadI64($l5));
$l4 = (namespace\__loadF64($l5 + 8));
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return (($l6 === 0)) ? (0.0) : $l4;
}
}
