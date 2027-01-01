<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1854 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1855::run($l5, $l0, $l1, $l2, $l3, $l4);
$t0 = __loadI64($l5);
$l6 = $t0;
$t1 = __loadF64($l5 + 8);
$l4 = $t1;
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return (($l6 === 0)) ? (0.0) : $l4;
}
}
