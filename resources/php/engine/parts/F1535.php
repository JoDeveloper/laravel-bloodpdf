<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1535 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F931::run(($l2 + 13) & 0xFFFFFFFF, $l0, $l1);
$l0 = (namespace\__loadI328U($l2 + 14));
$l3 = (namespace\__loadI328U($l2 + 13));
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l3 | $l0) ^ 1;
}
}
