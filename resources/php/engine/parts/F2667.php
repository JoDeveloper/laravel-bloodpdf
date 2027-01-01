<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2667 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2670::run($l3, $l0, $l1, $l2);
$l2 = (namespace\__loadI64($l3));
$l1 = (namespace\__loadI64($l3 + 8));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return (($l2 === 0)) ? $l1 : 0;
}
}
