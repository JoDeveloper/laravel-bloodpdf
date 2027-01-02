<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1779 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F1396::run(($l9 + 40) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, 0);
if ((((namespace\__loadI328U($l9 + 40)) !== 1))) { goto B8; }
$l10 = (namespace\__loadF64($l9 + 56));
namespace\__storeF64($l9 + 16, $l10);
$l11 = (namespace\__loadF64($l9 + 48));
namespace\__storeF64($l9 + 8, $l11);
namespace\__storeF64($l9 + 32, (namespace\__loadF64($l9 + 72)) - $l10);
namespace\__storeF64($l9 + 24, (namespace\__loadF64($l9 + 64)) - $l11);
F2159::run(($l0 + 8) & 0xFFFFFFFF, $l1, ($l9 + 8) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B7;
B8:
namespace\__copy($__bloodpdfEngineM, $l0, $l1, 40);
B7:
$__bloodpdfEngineG0 = ($l9 + 80) & 0xFFFFFFFF;
}
}
