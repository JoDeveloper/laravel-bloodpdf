<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F308 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F242::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 0, 1245920, 0, 0);
$t0 = namespace\__loadI328U($l2 + 300);
F323::run($l0, $t0, ($l3 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 576) & 0xFFFFFFFF;
}
}
