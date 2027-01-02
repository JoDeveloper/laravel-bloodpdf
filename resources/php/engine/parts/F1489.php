<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1489 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F446::run($l5, $l1, $l2, $l3, $l4);
$l6 = (namespace\__loadF64($l1 + 8));
$l7 = (namespace\__loadF64($l5));
namespace\__storeF64($l0 + 16, (namespace\__loadF64($l5 + 16)));
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeF64($l0, $l7);
namespace\__storeF64($l0 + 24, (namespace\__loadF64($l1 + 24)));
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
