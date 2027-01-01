<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1691 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadI32($l2 + 84);
F561::run(($l8 + 200) & 0xFFFFFFFF, $l1, $t0);
$t1 = namespace\__loadI64($l1 + 2136);
$l9 = (namespace\__loadI32($l2 + 88));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B21; }
$l9 = ((namespace\__loadI32($l1 + 2128)) + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadF64($l9 + 88));
$l11 = (namespace\__loadF64($l9 + 80));
$l12 = (namespace\__loadF64($l9 + 72));
$l13 = (namespace\__loadF64($l9 + 64));
$l14 = (namespace\__loadF64($l9 + 56));
$l15 = (namespace\__loadF64($l9 + 48));
$l16 = (namespace\__loadF64($l9 + 40));
$l17 = (namespace\__loadF64($l9 + 32));
$l18 = (namespace\__loadF64($l9 + 24));
$l19 = (namespace\__loadF64($l9 + 16));
$l20 = (namespace\__loadF64($l9 + 8));
$l21 = (namespace\__loadF64($l9));
if (((namespace\__loadI328U($l8 + 3285)))) { goto B20; }
if (($l5 & 1)) { goto B56; }
namespace\__storeI64($l8 + 2903, 0);
namespace\__storeI64($l8 + 2896, 0);
namespace\__storeI64($l8 + 960, 0);
namespace\__storeI64($l8 + 968, 0);
$l21 = 0.0;
$l17 = 0.0;
$l13 = 0.0;
B56:
if (($l6 & 1)) { goto B19; }
namespace\__storeI64($l8 + 2935, 0);
namespace\__storeI64($l8 + 2928, 0);
namespace\__storeI64($l8 + 976, 0);
namespace\__storeI64($l8 + 984, 0);
$l19 = 0.0;
$l11 = 0.0;
$l15 = 0.0;
goto B19;
B21:
namespace\f48(175180376, 8);
namespace\__trap();
B20:
$l19 = ($l6 & 1) ? $l19 : (0.0);
$l21 = ($l5 & 1) ? $l21 : (0.0);
B19:
$l9 = (F140::run($l1, ($l8 + 200) & 0xFFFFFFFF));
namespace\__storeF64($l8 + 88, $l10);
namespace\__storeF64($l8 + 80, $l11);
namespace\__storeF64($l8 + 72, $l12);
namespace\__storeF64($l8 + 64, $l13);
namespace\__storeF64($l8 + 56, $l14);
namespace\__storeF64($l8 + 48, $l15);
namespace\__storeF64($l8 + 40, $l16);
namespace\__storeF64($l8 + 32, $l17);
namespace\__storeF64($l8 + 24, $l18);
namespace\__storeF64($l8 + 16, $l19);
namespace\__storeF64($l8 + 8, $l20);
namespace\__storeF64($l8, $l21);
$l6 = ($l1 + 2000) & 0xFFFFFFFF;
$l5 = (F145::run($l6, $l8));
$t23 = namespace\__loadI328U($l2 + 102);
F146::run(($l8 + 96) & 0xFFFFFFFF, $t23, $l3, $l9, $l5, 0, 0, $l7);
namespace\__storeI32($l8 + 176, (namespace\__loadI32($l2 + 80)));
F147::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l6, ($l1 + 3080) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 96) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l8 + 3328) & 0xFFFFFFFF;
}
}
