<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1366 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l1 = (F1282::run($l1));
namespace\__storeF64($l13 + 16, $l2);
namespace\__storeI328($l13, 8);
namespace\__storeI32($l13 + 8, $l1);
namespace\__storeI64($l13 + 144, (namespace\__loadI64($l12)));
namespace\__storeI64($l13 + 152, (namespace\__loadI64($l12 + 8)));
$l14 = (namespace\__loadI64($l12 + 16));
namespace\__storeI64($l13 + 160, $l14);
if ((($l14 > 0))) { goto B20; }
if ((($l14 !== -5764607523034234880))) { goto B19; }
B20:
namespace\f115(($l13 + 144) & 0xFFFFFFFF);
B19:
$l15 = 0.0;
$l16 = $l6 - $l2;
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B29; }
$l15 = $l16;
if ((($l16 != (0.0)))) { goto B29; }
$l15 = 0.0;
B29:
namespace\__copy($__bloodpdfEngineM, ($l13 + 72) & 0xFFFFFFFF, $l3, 72);
namespace\__storeF64($l13 + 248, $l10);
namespace\__storeF64($l13 + 240, $l9);
namespace\__storeF64($l13 + 232, $l8);
namespace\__storeI32($l13 + 324, $l4);
namespace\__storeI32($l13 + 320, 4294967295);
namespace\__storeI64($l13 + 312, -1);
namespace\__storeI328($l13 + 344, 0);
namespace\__storeF64($l13 + 224, $l7);
namespace\__storeF64($l13 + 216, $l6);
namespace\__storeF64($l13 + 208, $l15);
namespace\__storeF64($l13 + 200, $l2);
namespace\__storeF64($l13 + 192, $l5);
namespace\__storeF64($l13 + 256, $l11);
namespace\__fill($__bloodpdfEngineM, ($l13 + 264) & 0xFFFFFFFF, 0, 48);
namespace\__storeI64($l13 + 336, -1);
namespace\__storeI64($l13 + 328, -4294967296);
namespace\__storeI328($l13 + 345, 0);
namespace\__storeI32($l13 + 168, 1098293);
namespace\__storeI64($l13 + 172, 0);
namespace\__storeI64($l13 + 180, 0);
namespace\__storeI32($l13 + 188, 0);
F1242::run($l0, $l13);
$__bloodpdfEngineG0 = ($l13 + 352) & 0xFFFFFFFF;
}
}
