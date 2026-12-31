<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1205 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l11 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F410::run(($l11 + 248) & 0xFFFFFFFF);
__storeI328($l11 + 490, 1);
$t0 = F243::run($l1, ($l11 + 248) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, 1, $l10, 0);
F1193::run(($l11 + 8) & 0xFFFFFFFF, ($l11 + 248) & 0xFFFFFFFF, $t0);
F411::run(($l11 + 248) & 0xFFFFFFFF);
__storeF64($l11 + 152, $l6);
__copy($__bloodpdfEngineM, $l0, ($l11 + 8) & 0xFFFFFFFF, 240);
$__bloodpdfEngineG0 = ($l11 + 496) & 0xFFFFFFFF;
}
}
