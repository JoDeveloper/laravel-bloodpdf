<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2007 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1846::run(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
$t0 = __loadI328U($l2 + 8);
$l0 = $t0;
$t1 = __loadF64($l2 + 16);
$l3 = $t1;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return (($l0 === 1)) ? $l3 : $l1;
}
}
