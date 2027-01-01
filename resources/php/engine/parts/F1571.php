<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1571 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F2048::run(($l10 + 144) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1228848, $l9);
if (((namespace\__loadI328U($l10 + 144)))) { goto B20; }
$l1 = 0;
goto B19;
B20:
$l11 = (namespace\__loadI328U($l10 + 250));
$l12 = (namespace\__loadI328U($l10 + 249));
$l3 = (namespace\__loadI32($l10 + 224));
$l9 = (namespace\__loadI328U($l10 + 248));
$l13 = (namespace\__loadI64($l10 + 240));
$l14 = (namespace\__loadI64($l10 + 232));
namespace\__copy($__bloodpdfEngineM, ($l10 + 96) & 0xFFFFFFFF, ((($l10 + 144) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 48);
$l4 = (($l14 === 0)) ? 1298688 : $l3;
$l15 = (namespace\__loadF64($l2 + 328));
$l16 = (F2049::run($l1, $l4, $l14, 1228848, 1233984, $l9, $l7, 0.0, 0.0, $l15));
$l17 = (F2049::run($l1, $l4, $l14, 1228848, 1233504, $l9, $l8, 0.0, 0.0, $l15));
$l18 = (F2049::run($l1, $l4, $l14, 1228848, 1234464, $l9, $l7, $l7, 1.0, $l15));
$l19 = (F2049::run($l1, $l4, $l14, 1228848, 1233744, $l9, $l8, 0.0, 0.0, $l15));
if ((($l13 === 0))) { goto B51; }
namespace\f85($l3);
B51:
F912::run(($l10 + 80) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l16, $l17);
$l7 = (namespace\__loadF64($l10 + 88));
$l15 = (namespace\__loadF64($l10 + 80));
F912::run(($l10 + 64) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l18, $l19);
$l8 = (namespace\__loadF64($l10 + 72));
$l20 = (namespace\__loadF64($l10 + 64));
$l1 = $l9 & 1;
if (($l1)) { goto B66; }
$l21 = (namespace\__loadF64($l5 + 8));
$l22 = (namespace\__loadF64($l5 + 24));
$l8 = $l21 + ($l8 * $l22);
$l23 = (namespace\__loadF64($l5));
$l24 = (namespace\__loadF64($l5 + 16));
$l20 = $l23 + ($l20 * $l24);
$l7 = $l21 + ($l7 * $l22);
$l15 = $l23 + ($l15 * $l24);
B66:
F912::run(($l10 + 48) & 0xFFFFFFFF, $l6, $l15, $l7);
$l7 = (namespace\__loadF64($l10 + 56));
$l15 = (namespace\__loadF64($l10 + 48));
F912::run(($l10 + 32) & 0xFFFFFFFF, $l6, $l20, $l8);
$l8 = (namespace\__loadF64($l10 + 40));
$l20 = (namespace\__loadF64($l10 + 32));
F912::run(($l10 + 16) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, $l16 - ($l19 - $l17), $l17 + ($l18 - $l16));
$l16 = (namespace\__loadF64($l10 + 24));
$l17 = (namespace\__loadF64($l10 + 16));
if (($l1)) { goto B98; }
$t30 = namespace\__loadF64($l5 + 8);
$t31 = namespace\__loadF64($l5 + 24);
$l16 = $t30 + ($l16 * $t31);
$t32 = namespace\__loadF64($l5);
$t33 = namespace\__loadF64($l5 + 16);
$l17 = $t32 + ($l17 * $t33);
B98:
F912::run($l10, $l6, $l17, $l16);
$l16 = (namespace\__loadF64($l10)) - $l15;
$l17 = (namespace\__loadF64($l10 + 8)) - $l7;
$l18 = ($l16 * $l16) + ($l17 * $l17);
if (((((int)(($l18 > (0.0)))) === 0))) { goto B109; }
$l19 = (($l20 - $l15) * $l16) + (($l8 - $l7) * $l17);
if (((((int)(((\abs($l19)) > ($l18 * (1.0E-6))))) === 0))) { goto B109; }
$l8 = $l8 - (namespace\__fdiv(($l17 * $l19), $l18));
$l20 = $l20 - (namespace\__fdiv(($l16 * $l19), $l18));
B109:
if (((($l12 & 1) === 0))) { goto B123; }
$l8 = $l8 - $l7;
$l8 = $l7 + ($l8 + $l8);
$l20 = $l20 - $l15;
$l20 = $l15 + ($l20 + $l20);
B123:
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$l16 = (F22::run((F1675::run($l20 - $l15, -($l8 - $l7))) * (57.29577951308232), 360.0));
if (((((int)(($l16 < (0.0)))) === 0))) { goto B132; }
$l16 = $l16 + (360.0);
if ((($l16 != (360.0)))) { goto B132; }
$l16 = 0.0;
B132:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 216)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 208)));
namespace\__storeI64($l1, (namespace\__loadI64($l10 + 200)));
namespace\__storeF64($l0 + 32, $l16);
$l1 = 1;
namespace\__storeI3216($l0 + 73, 1);
namespace\__storeF64($l0 + 64, $l8);
namespace\__storeF64($l0 + 56, $l20);
namespace\__storeF64($l0 + 48, $l7);
namespace\__storeF64($l0 + 40, $l15);
namespace\__storeI328($l0 + 72, $l11 & 1);
B19:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
}
}
