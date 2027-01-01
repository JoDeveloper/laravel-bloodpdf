<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1176 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = 0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F634::run(($l1 + 8) & 0xFFFFFFFF, 0, 0);
F114::run($l0, ($l1 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
}
}
