<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F360 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F252::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 0, 1244696, 0, 0);
$t0 = __loadI328U($l2 + 276);
F374::run($l0, $t0, ($l3 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 576) & 0xFFFFFFFF;
}
}
