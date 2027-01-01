<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1124 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1914::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l0);
$l0 = (F903::run($l0, ($l6 + 8) & 0xFFFFFFFF));
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l0;
}
}
