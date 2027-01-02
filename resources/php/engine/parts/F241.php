<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F241 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F242::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0, 0);
F328::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$l6 = (namespace\__loadF64($l5 + 8));
$l7 = (namespace\__loadF64($l5 + 16));
F309::run(($l5 + 24) & 0xFFFFFFFF);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeF64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 592) & 0xFFFFFFFF;
}
}
