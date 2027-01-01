<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1694 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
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
$l22 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l1 + 472) & 0xFFFFFFFF;
$t0 = namespace\__loadI32($l2 + 84);
F544::run(($l8 + 200) & 0xFFFFFFFF, $l9, $t0);
$t1 = namespace\__loadI64($l1 + 3160);
$l10 = (namespace\__loadI32($l2 + 88));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B22; }
$l10 = ((namespace\__loadI32($l1 + 3152)) + ((($l10 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadF64($l10 + 88));
$l12 = (namespace\__loadF64($l10 + 80));
$l13 = (namespace\__loadF64($l10 + 72));
$l14 = (namespace\__loadF64($l10 + 64));
$l15 = (namespace\__loadF64($l10 + 56));
$l16 = (namespace\__loadF64($l10 + 48));
$l17 = (namespace\__loadF64($l10 + 40));
$l18 = (namespace\__loadF64($l10 + 32));
$l19 = (namespace\__loadF64($l10 + 24));
$l20 = (namespace\__loadF64($l10 + 16));
$l21 = (namespace\__loadF64($l10 + 8));
$l22 = (namespace\__loadF64($l10));
if (((namespace\__loadI328U($l8 + 3285)))) { goto B21; }
if (($l5 & 1)) { goto B57; }
namespace\__storeI64($l8 + 2903, 0);
namespace\__storeI64($l8 + 2896, 0);
namespace\__storeI64($l8 + 960, 0);
namespace\__storeI64($l8 + 968, 0);
$l22 = 0.0;
$l18 = 0.0;
$l14 = 0.0;
B57:
if (($l6 & 1)) { goto B20; }
namespace\__storeI64($l8 + 2935, 0);
namespace\__storeI64($l8 + 2928, 0);
namespace\__storeI64($l8 + 976, 0);
namespace\__storeI64($l8 + 984, 0);
$l20 = 0.0;
$l12 = 0.0;
$l16 = 0.0;
goto B20;
B22:
namespace\f48(175180376, 8);
namespace\__trap();
B21:
$l20 = ($l6 & 1) ? $l20 : (0.0);
$l22 = ($l5 & 1) ? $l22 : (0.0);
B20:
$l10 = (F140::run($l9, ($l8 + 200) & 0xFFFFFFFF));
namespace\__storeF64($l8 + 88, $l11);
namespace\__storeF64($l8 + 80, $l12);
namespace\__storeF64($l8 + 72, $l13);
namespace\__storeF64($l8 + 64, $l14);
namespace\__storeF64($l8 + 56, $l15);
namespace\__storeF64($l8 + 48, $l16);
namespace\__storeF64($l8 + 40, $l17);
namespace\__storeF64($l8 + 32, $l18);
namespace\__storeF64($l8 + 24, $l19);
namespace\__storeF64($l8 + 16, $l20);
namespace\__storeF64($l8 + 8, $l21);
namespace\__storeF64($l8, $l22);
$l9 = ($l1 + 3024) & 0xFFFFFFFF;
$l6 = (F145::run($l9, $l8));
$t23 = namespace\__loadI328U($l2 + 102);
F146::run(($l8 + 96) & 0xFFFFFFFF, $t23, $l3, $l10, $l6, 0, 0, $l7);
namespace\__storeI32($l8 + 176, (namespace\__loadI32($l2 + 80)));
F147::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l9, ($l1 + 4104) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 96) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l8 + 3328) & 0xFFFFFFFF;
}
}
