<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F650 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l1 + 2144) & 0xFFFFFFFF;
F655::run(($l9 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l1 + 1304) & 0xFFFFFFFF, $l10, ($l1 + 2616) & 0xFFFFFFFF);
$t0 = namespace\__loadI64($l1 + 2280);
$l7 = (namespace\__loadI32($l9 + 96));
if (((($l7 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
namespace\f48(1118131758, 1);
namespace\__trap();
B6:
$t3 = namespace\__loadI32($l1 + 2272);
namespace\__copy($__bloodpdfEngineM, ($l9 + 112) & 0xFFFFFFFF, ($t3 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
namespace\__storeF64($l9 + 136, (namespace\__loadF64($l8 + 24)));
namespace\__storeF64($l9 + 120, (namespace\__loadF64($l8 + 8)));
$t6 = namespace\__loadF64($l8 + 16);
namespace\__storeF64($l9 + 128, ($l6 & 1) ? $t6 : (0.0));
$t7 = namespace\__loadF64($l8);
namespace\__storeF64($l9 + 112, ($l5 & 1) ? $t7 : (0.0));
namespace\__storeI32($l9 + 96, (F145::run($l10, ($l9 + 112) & 0xFFFFFFFF)));
namespace\__copy($__bloodpdfEngineM, $l0, ($l9 + 8) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l9 + 208) & 0xFFFFFFFF;
}
}
