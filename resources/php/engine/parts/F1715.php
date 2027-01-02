<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1715 {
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
$l8 = ($__bloodpdfEngineG0 - 3360) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadI32($l1 + 728);
$t1 = namespace\__loadI64($l1 + 736);
$t2 = namespace\__loadI32($l2 + 84);
F554::run(($l8 + 208) & 0xFFFFFFFF, $t0, $t1, $t2);
$t3 = namespace\__loadI64($l1 + 3160);
$l9 = (namespace\__loadI32($l2 + 88));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B23; }
$l9 = ((namespace\__loadI32($l1 + 3152)) + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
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
if (((namespace\__loadI328U($l8 + 3317)))) { goto B22; }
if (($l5 & 1)) { goto B58; }
namespace\__storeI64($l8 + 2935, 0);
namespace\__storeI64($l8 + 2928, 0);
namespace\__storeI64($l8 + 968, 0);
namespace\__storeI64($l8 + 976, 0);
$l21 = 0.0;
$l17 = 0.0;
$l13 = 0.0;
B58:
if (($l6 & 1)) { goto B21; }
namespace\__storeI64($l8 + 2967, 0);
namespace\__storeI64($l8 + 2960, 0);
namespace\__storeI64($l8 + 984, 0);
namespace\__storeI64($l8 + 992, 0);
$l19 = 0.0;
$l11 = 0.0;
$l15 = 0.0;
goto B21;
B23:
namespace\f48(175180376, 8);
namespace\__trap();
B22:
$l19 = ($l6 & 1) ? $l19 : (0.0);
$l21 = ($l5 & 1) ? $l21 : (0.0);
B21:
$l9 = (F134::run(($l1 + 472) & 0xFFFFFFFF, ($l8 + 208) & 0xFFFFFFFF));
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
$l6 = (F140::run(($l1 + 3024) & 0xFFFFFFFF, $l8));
$t25 = namespace\__loadI328U($l2 + 106);
F141::run(($l8 + 96) & 0xFFFFFFFF, $t25, $l3, $l9, $l6, 0, 0, $l7);
namespace\__storeI32($l8 + 176, (namespace\__loadI32($l2 + 80)));
namespace\__storeI32($l8 + 192, (namespace\__loadI32($l2 + 96)));
$t28 = namespace\__loadI32($l1 + 3152);
$t29 = namespace\__loadI64($l1 + 3160);
F142::run(($l8 + 96) & 0xFFFFFFFF, $l4, $t28, $t29, ($l1 + 4352) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 96) & 0xFFFFFFFF, 112);
$__bloodpdfEngineG0 = ($l8 + 3360) & 0xFFFFFFFF;
}
}
