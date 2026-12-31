<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1880 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1404::run($l3, $l0, $l1, $l2, 0);
$t0 = __loadI64($l3);
$l1 = $t0;
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l1 !== 0));
}
}
