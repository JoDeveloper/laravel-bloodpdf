<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F644 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F297::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
$t0 = F302::run(($l3 + 8) & 0xFFFFFFFF, $l2);
$l2 = $t0;
do {
$t1 = __loadI328U($l3 + 8);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F292::run(($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l2;
}
}
