<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1421 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F839::run(($l2 + 13) & 0xFFFFFFFF, $l0, $l1);
$t0 = __loadI328U($l2 + 14);
$l0 = $t0;
$t1 = __loadI328U($l2 + 13);
$l3 = $t1;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l3 | $l0) ^ 1;
}
}
