<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F615 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B13; }
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$t3 = (namespace\__loadI328U((($l1 + 216) & 0xFFFFFFFF)));
if ($t3 === 0) { goto B11; } elseif ($t3 === 1) { goto B12; } elseif ($t3 === 2) { goto B12; } elseif ($t3 === 3) { goto B12; } elseif ($t3 === 4) { goto B11; } else { goto B12; }
B13:
namespace\__storeI64($l0 + 88, 0);
namespace\__storeI64($l0 + 80, 4618441417868443648);
namespace\__storeI64($l0 + 96, 0);
namespace\__storeI64($l0 + 104, 0);
namespace\__storeI64($l0 + 120, 0);
namespace\__storeI64($l0 + 112, 4616189618054758400);
namespace\__storeI64($l0 + 128, 0);
namespace\__storeI64($l0 + 136, 0);
namespace\__storeI32($l0 + 144, 0);
namespace\__storeI328($l0 + 14, 1);
namespace\__storeI3216($l0 + 12, 258);
namespace\__storeI32($l0 + 8, 4287137928);
namespace\__storeI64($l0, 4602678819172646912);
namespace\__fill($__bloodpdfEngineM, ($l0 + 15) & 0xFFFFFFFF, 0, 65);
return;
B12:
$l7 = 0.0;
$l8 = (namespace\f245(($l1 + 200) & 0xFFFFFFFF, $l3));
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B42; }
$l7 = $l8;
if ((($l8 != (0.0)))) { goto B42; }
$l7 = 0.0;
B42:
$l6 = 1;
B11:
$l8 = (namespace\f245($l4, $l3));
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B54; }
$l5 = $l8;
if ((($l8 != (0.0)))) { goto B54; }
$l5 = 0.0;
B54:
$l8 = 0.0;
$l9 = 0.0;
$l10 = (namespace\f245(($l1 + 32) & 0xFFFFFFFF, $l2));
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B66; }
$l9 = $l10;
if ((($l10 != (0.0)))) { goto B66; }
$l9 = 0.0;
B66:
$l3 = (namespace\f245(($l1 + 56) & 0xFFFFFFFF, $l3));
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B76; }
$l8 = $l3;
if ((($l3 != (0.0)))) { goto B76; }
$l8 = 0.0;
B76:
$l3 = 0.0;
$l10 = 0.0;
$l11 = (namespace\f245(($l1 + 80) & 0xFFFFFFFF, $l2));
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B88; }
$l10 = $l11;
if ((($l11 != (0.0)))) { goto B88; }
$l10 = 0.0;
B88:
$l11 = (namespace\f245(($l1 + 104) & 0xFFFFFFFF, $l2));
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B98; }
$l3 = $l11;
if ((($l11 != (0.0)))) { goto B98; }
$l3 = 0.0;
B98:
$l11 = 0.0;
$l12 = 0.0;
$l13 = (namespace\f245(($l1 + 128) & 0xFFFFFFFF, $l2));
if (((((int)(($l13 >= (0.0)))) === 0))) { goto B110; }
$l12 = $l13;
if ((($l13 != (0.0)))) { goto B110; }
$l12 = 0.0;
B110:
$l13 = (namespace\f245(($l1 + 152) & 0xFFFFFFFF, $l2));
if (((((int)(($l13 >= (0.0)))) === 0))) { goto B120; }
$l11 = $l13;
if ((($l13 != (0.0)))) { goto B120; }
$l11 = 0.0;
B120:
$l13 = 0.0;
$l2 = (namespace\f245(($l1 + 176) & 0xFFFFFFFF, $l2));
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B131; }
$l13 = $l2;
if ((($l2 != (0.0)))) { goto B131; }
$l13 = 0.0;
B131:
namespace\__storeF64($l0 + 136, $l13);
namespace\__storeF64($l0 + 128, $l11);
namespace\__storeF64($l0 + 120, $l12);
namespace\__storeF64($l0 + 112, $l3);
namespace\__storeF64($l0 + 104, $l10);
namespace\__storeF64($l0 + 96, $l8);
namespace\__storeF64($l0 + 88, $l9);
namespace\__storeF64($l0 + 80, $l5);
namespace\__storeI64($l0, (namespace\__loadI64($l1 + 248)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 256)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 264)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 272)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l1 + 288)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l1 + 280)));
namespace\__storeI32($l0 + 144, (namespace\__loadI32($l1 + 312)));
namespace\__storeF64($l0 + 72, $l7);
namespace\__storeI64($l0 + 64, $l6);
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l1 + 304)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l1 + 296)));
}
}
