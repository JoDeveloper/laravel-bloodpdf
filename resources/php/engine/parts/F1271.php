<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1271 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F1273::run(($l9 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, 1, 1);
$t0 = namespace\__loadI32($l9 + 120);
F537::run($l9, $t0, ($l1 + 3024) & 0xFFFFFFFF);
$l8 = (namespace\__loadF64($l9 + 8));
$l7 = (namespace\__loadF64($l9 + 48));
$l10 = (namespace\__loadF64($l9 + 24));
$l11 = (namespace\__loadF64($l9 + 16));
$l12 = (namespace\__loadF64($l9 + 56));
$l13 = (namespace\__loadF64($l9));
namespace\__copy($__bloodpdfEngineM, $l0, ($l9 + 32) & 0xFFFFFFFF, 112);
namespace\__storeF64($l0 + 152, $l11 + ($l12 + $l13));
namespace\__storeF64($l0 + 144, $l8 + ($l7 + $l10));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l9 + 24)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l9)));
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
