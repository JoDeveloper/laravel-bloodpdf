<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1222 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = 0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F632::run(($l1 + 8) & 0xFFFFFFFF, 0, 0);
F113::run($l0, ($l1 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
}
}
