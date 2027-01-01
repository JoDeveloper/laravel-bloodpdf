<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1864 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadF64($l1 + 16));
if ((($l11 <= (0.001)))) { goto B7; }
$l12 = (namespace\__loadF64($l1 + 24));
if ((($l12 <= (0.001)))) { goto B7; }
$l8 = $l8 + (($l2 * $l6) + ($l3 * $l7));
$l6 = namespace\__fdiv((($l4 - $l2) * $l6), $l11);
$l7 = namespace\__fdiv((($l5 - $l3) * $l7), $l12);
$l3 = ($l6 * $l6) + ($l7 * $l7);
if (((((int)(($l3 < (1.0E-12)))) === 0))) { goto B17; }
$l7 = (namespace\f353($l8, 0.0, 1.0));
$l13 = (namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF)));
if (((((int)(($l13 === 0))) === 0))) { goto B26; }
$l9 = 0;
goto B25;
B26:
$l9 = (namespace\__loadI32($l9));
$l14 = ($l9 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t9 = namespace\__loadI328U((($l14 + 4294967291) & 0xFFFFFFFF));
$t10 = namespace\__loadI328U($l9 + 35);
$l6 = (float)$t10;
$l6 = (($l7 * (((float)$t9) - $l6)) + $l6) + (0.5);
$t11 = namespace\__loadI328U((($l14 + 4294967290) & 0xFFFFFFFF));
$t12 = namespace\__loadI328U($l9 + 34);
$t13 = (((($l6 != $l6)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l6, (0.0))), (255.0)))))) << (24 & 31)) & 0xFFFFFFFF;
$l6 = (float)$t12;
$l6 = (($l7 * (((float)$t11) - $l6)) + $l6) + (0.5);
$t14 = namespace\__loadI328U((($l14 + 4294967289) & 0xFFFFFFFF));
$t15 = namespace\__loadI328U($l9 + 33);
$t16 = $t13 | ((((($l6 != $l6)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l6, (0.0))), (255.0)))))) << (16 & 31)) & 0xFFFFFFFF);
$l6 = (float)$t15;
$l6 = (($l7 * (((float)$t14) - $l6)) + $l6) + (0.5);
$t17 = namespace\__loadI328U((($l14 + 4294967288) & 0xFFFFFFFF));
$t18 = namespace\__loadI328U($l9 + 32);
$t19 = $t16 | ((((($l6 != $l6)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l6, (0.0))), (255.0)))))) << (8 & 31)) & 0xFFFFFFFF);
$l6 = (float)$t18;
$l7 = (($l7 * (((float)$t17) - $l6)) + $l6) + (0.5);
$l9 = $t19 | ((($l7 != $l7)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l7, (0.0))), (255.0))))));
B25:
F1853::run($l0, $l1, $l9);
goto B7;
B17:
namespace\__storeI64($l10 + 72, (namespace\__loadI64($l9)));
namespace\__storeI64($l10 + 80, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l10 + 88, (namespace\__loadI64($l9 + 16)));
$l2 = (namespace\__loadF64($l1));
$l5 = (namespace\__loadF64($l1 + 8));
$l4 = (namespace\__loadF64($l9 + 24));
F1558::run(($l10 + 72) & 0xFFFFFFFF);
namespace\__storeF64($l10 + 96, $l4);
namespace\__storeI3216($l10 + 137, 1);
$l4 = namespace\__fdiv($l8, $l3);
namespace\__storeF64($l10 + 112, $l5 - ($l7 * $l4));
namespace\__storeF64($l10 + 104, $l2 - ($l6 * $l4));
namespace\__storeI328($l10 + 136, (namespace\__loadI328U($l9 + 64)));
$l3 = namespace\__fdiv(((1.0) - $l8), $l3);
namespace\__storeF64($l10 + 128, $l5 + ($l7 * $l3));
namespace\__storeF64($l10 + 120, $l2 + ($l6 * $l3));
namespace\__fill($__bloodpdfEngineM, ($l10 + 8) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l10 + 48, -4647714812233515008);
namespace\__storeI64($l10 + 40, -4647714812233515008);
F1559::run($l0, $l1, ($l10 + 8) & 0xFFFFFFFF, ($l10 + 72) & 0xFFFFFFFF);
B7:
$__bloodpdfEngineG0 = ($l10 + 144) & 0xFFFFFFFF;
}
}
