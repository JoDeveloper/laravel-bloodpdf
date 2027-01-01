<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F364 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (F356::run((namespace\__loadF64($l2 + 264))));
F248::run($l5, $l1, $l2, $l3, $l4);
$l7 = (namespace\__loadF64($l5));
namespace\__storeF64($l0 + 8, (\ceil((((namespace\__fdiv((namespace\__loadF64($l5 + 8)), $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
namespace\__storeF64($l0, (\ceil((((namespace\__fdiv($l7, $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
