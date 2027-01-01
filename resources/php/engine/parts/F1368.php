<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1368 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l1 = (F1215::run($l1));
namespace\__storeF64($l10 + 16, $l2);
namespace\__storeI328($l10, 8);
namespace\__storeI32($l10 + 8, $l1);
namespace\__storeI64($l10 + 144, (namespace\__loadI64($l9)));
namespace\__storeI64($l10 + 152, (namespace\__loadI64($l9 + 8)));
$l11 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l10 + 160, $l11);
$l12 = (namespace\__loadF64($l8 + 24));
$l13 = (namespace\__loadF64($l8 + 16));
$l14 = (namespace\__loadF64($l8 + 8));
$l15 = (namespace\__loadF64($l8));
if ((($l11 > 0))) { goto B32; }
if ((($l11 !== -5764607523034234880))) { goto B31; }
B32:
namespace\f73(($l10 + 144) & 0xFFFFFFFF);
B31:
$l16 = 0.0;
$l17 = $l6 - $l2;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B41; }
$l16 = $l17;
if ((($l17 != (0.0)))) { goto B41; }
$l16 = 0.0;
B41:
namespace\__copy($__bloodpdfEngineM, ($l10 + 72) & 0xFFFFFFFF, $l3, 72);
namespace\__storeI32($l10 + 324, $l4);
namespace\__storeI32($l10 + 320, 4294967295);
namespace\__storeI64($l10 + 312, -1);
namespace\__storeI328($l10 + 344, 0);
namespace\__storeF64($l10 + 256, $l12);
namespace\__storeF64($l10 + 248, $l13);
namespace\__storeF64($l10 + 240, $l14);
namespace\__storeF64($l10 + 232, $l15);
namespace\__storeF64($l10 + 224, $l7);
namespace\__storeF64($l10 + 216, $l6);
namespace\__storeF64($l10 + 208, $l16);
namespace\__storeF64($l10 + 200, $l2);
namespace\__storeF64($l10 + 192, $l5);
namespace\__storeI32($l10 + 328, 0);
namespace\__fill($__bloodpdfEngineM, ($l10 + 264) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l10 + 340, 4294967295);
namespace\__storeI64($l10 + 332, -1);
namespace\__storeI328($l10 + 345, 0);
namespace\__storeI32($l10 + 168, 1097352);
namespace\__storeI64($l10 + 172, 0);
namespace\__storeI64($l10 + 180, 0);
namespace\__storeI32($l10 + 188, 0);
F1176::run($l0, $l10);
$__bloodpdfEngineG0 = ($l10 + 352) & 0xFFFFFFFF;
}
}
