<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F577 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 7408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F675::run($l5, $l2);
F468::run(($l5 + 2792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5);
F469::run(($l5 + 2792) & 0xFFFFFFFF, $l1);
__copy($__bloodpdfEngineM, $l5, ($l5 + 2792) & 0xFFFFFFFF, 2792);
F470::run(($l5 + 5584) & 0xFFFFFFFF, $l5);
__copy($__bloodpdfEngineM, $l0, ($l5 + 5584) & 0xFFFFFFFF, 1360);
__fill($__bloodpdfEngineM, ($l5 + 5584) & 0xFFFFFFFF, 0, 1360);
F554::run(($l5 + 5584) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l5 + 7408) & 0xFFFFFFFF;
}
}
