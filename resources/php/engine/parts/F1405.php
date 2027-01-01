<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1405 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F1406::run(($l9 + 32) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
$l10 = (namespace\__loadF64($l9 + 32));
F1406::run(($l9 + 16) & 0xFFFFFFFF, $l2 + (1.0), $l3, $l4, $l5, $l6, $l7, $l8);
$l11 = (namespace\__loadF64($l9 + 16));
F1406::run($l9, $l2, $l3 + (1.0), $l4, $l5, $l6, $l7, $l8);
$t2 = namespace\__loadF64($l9 + 24);
$l8 = (namespace\__loadF64($l9 + 40));
$l7 = $t2 - $l8;
namespace\__storeF64($l9 + 56, $l7);
$l6 = (namespace\__loadF64($l9 + 8)) - $l8;
namespace\__storeF64($l9 + 72, $l6);
namespace\__storeF64($l9 + 88, $l8 - (($l2 * $l7) + ($l3 * $l6)));
$l8 = $l11 - $l10;
namespace\__storeF64($l9 + 48, $l8);
$l7 = (namespace\__loadF64($l9)) - $l10;
namespace\__storeF64($l9 + 64, $l7);
namespace\__storeF64($l9 + 80, $l10 - (($l2 * $l8) + ($l3 * $l7)));
F1407::run($l0, ($l9 + 48) & 0xFFFFFFFF);
F1408::run($l0, $l1);
F1409::run($l0);
$__bloodpdfEngineG0 = ($l9 + 96) & 0xFFFFFFFF;
}
}
