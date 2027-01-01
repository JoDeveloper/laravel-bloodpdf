<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1362 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
$l16 = (namespace\__loadF64($l10 + 24));
$l17 = (namespace\__loadF64($l10 + 16));
$l18 = (namespace\__loadF64($l10 + 8));
$l19 = (namespace\__loadF64($l10));
$l20 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l15 + 160, $l20);
namespace\__storeI64($l15 + 152, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l15 + 144, (namespace\__loadI64($l11)));
if ((($l20 > 0))) { goto B20; }
if ((($l20 !== -5764607523034234880))) { goto B19; }
B20:
namespace\f73(($l15 + 144) & 0xFFFFFFFF);
B19:
namespace\__copy($__bloodpdfEngineM, $l15, $l1, 72);
namespace\__copy($__bloodpdfEngineM, ($l15 + 72) & 0xFFFFFFFF, $l2, 72);
namespace\__storeI32($l15 + 324, $l5);
namespace\__storeI32($l15 + 320, $l4);
namespace\__storeI32($l15 + 316, 4294967295);
namespace\__storeI32($l15 + 312, $l3);
namespace\__storeI328($l15 + 344, $l12 & 1);
namespace\__storeF64($l15 + 256, $l16);
namespace\__storeF64($l15 + 248, $l17);
namespace\__storeF64($l15 + 240, $l18);
namespace\__storeF64($l15 + 232, $l19);
namespace\__storeF64($l15 + 224, $l9);
namespace\__storeF64($l15 + 216, $l9);
namespace\__storeF64($l15 + 208, $l8);
namespace\__storeF64($l15 + 200, $l7);
namespace\__storeF64($l15 + 192, $l6);
namespace\__storeI32($l15 + 328, 0);
namespace\__storeI64($l15 + 264, 0);
namespace\__storeI64($l15 + 272, 0);
namespace\__storeF64($l15 + 288, $l14);
namespace\__storeF64($l15 + 280, $l13);
namespace\__storeI64($l15 + 304, 0);
namespace\__storeI64($l15 + 296, 0);
namespace\__storeI32($l15 + 340, 4294967295);
namespace\__storeI64($l15 + 332, -1);
namespace\__storeI32($l15 + 168, 1097744);
namespace\__storeI328($l15 + 345, 0);
namespace\__storeI64($l15 + 172, 0);
namespace\__storeI64($l15 + 180, 0);
namespace\__storeI32($l15 + 188, 0);
F1175::run($l0, $l15);
$__bloodpdfEngineG0 = ($l15 + 352) & 0xFFFFFFFF;
}
}
