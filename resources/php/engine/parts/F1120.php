<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1120 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l9 = ($__bloodpdfEngineG0 - 3312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l1 + 472) & 0xFFFFFFFF;
F544::run(($l9 + 160) & 0xFFFFFFFF, $l10, $l3);
$l11 = ($l9 + 96) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l9 + 3187)))) { goto B11; }
if ((((namespace\__loadF64($l9 + 2856)) > (0.0)))) { goto B11; }
if ((((namespace\__loadF64($l9 + 2872)) > (0.0)))) { goto B11; }
if ((((namespace\__loadF64($l9 + 2888)) > (0.0)))) { goto B11; }
if ((((namespace\__loadF64($l9 + 2904)) > (0.0)))) { goto B11; }
namespace\f854(($l9 + 160) & 0xFFFFFFFF);
goto B10;
B11:
$l3 = ($l9 + 2856) & 0xFFFFFFFF;
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2872) & 0xFFFFFFFF;
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2888) & 0xFFFFFFFF;
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2904) & 0xFFFFFFFF;
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 7, 0);
namespace\__storeI32($l9 + 3184, 0);
$l3 = (F140::run($l10, ($l9 + 160) & 0xFFFFFFFF));
B10:
namespace\__fill($__bloodpdfEngineM, $l11, 0, 64);
namespace\__storeI64($l9 + 88, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l9 + 80, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l9 + 72, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l9 + 64, (namespace\__loadI64($l4)));
$l4 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l9 + 64) & 0xFFFFFFFF));
namespace\__storeI64($l9 + 40, 0);
namespace\__storeI64($l9 + 32, 0);
namespace\__storeF64($l9 + 56, $l6);
namespace\__storeF64($l9 + 48, $l5);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l9 + 24, 0);
F146::run($l0, 13, ($l9 + 32) & 0xFFFFFFFF, $l3, $l4, 0, 0, ($l9 + 8) & 0xFFFFFFFF);
$l12 = (F148::run($l0, ($l1 + 4104) & 0xFFFFFFFF));
$l13 = (namespace\__loadI64($l1 + 4112));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B65; }
$l4 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B74; }
namespace\__store24($l9 + 3288, 0, $l13, $l4);
namespace\f149(($l9 + 3288) & 0xFFFFFFFF, $l13, $l13, 2248191925);
$l4 = (namespace\__loadI32($l9 + 3288));
$l13 = (namespace\__loadI64($l9 + 3296));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l9 + 3304)), $l13, $l4);
B74:
$l4 = ($l4 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 240) & 0xFFFFFFFF;
$t25 = namespace\__loadI32($l3);
$l11 = ($l4 + 248) & 0xFFFFFFFF;
$t26 = namespace\__loadI64($l11);
$l4 = ($l4 + 256) & 0xFFFFFFFF;
$t27 = namespace\__loadI64($l4);
F330::run($t25, $t26, $t27);
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l11, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l7)));
F871::run($l1, $l0, $l2, $l8);
$__bloodpdfEngineG0 = ($l9 + 3312) & 0xFFFFFFFF;
return;
B65:
namespace\f48(1124095962, 92);
namespace\__trap();
}
}
