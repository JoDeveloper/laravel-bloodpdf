<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1940 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1794::run($l3, $l0, $l1, $l2, 0);
$l1 = (namespace\__loadI64($l3));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l1 !== 0));
}
}
