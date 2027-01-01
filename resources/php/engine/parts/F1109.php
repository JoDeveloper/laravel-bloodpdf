<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1109 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l9 = ($__bloodpdfEngineG0 - 3312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F497::run(($l9 + 160) & 0xFFFFFFFF, $l1, $l3);
$l10 = ($l9 + 96) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l9 + 3187)))) { goto B10; }
if ((((namespace\__loadF64($l9 + 2856)) > (0.0)))) { goto B10; }
if ((((namespace\__loadF64($l9 + 2872)) > (0.0)))) { goto B10; }
if ((((namespace\__loadF64($l9 + 2888)) > (0.0)))) { goto B10; }
if ((((namespace\__loadF64($l9 + 2904)) > (0.0)))) { goto B10; }
namespace\f865(($l9 + 160) & 0xFFFFFFFF);
goto B9;
B10:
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
$l3 = (F139::run($l1, ($l9 + 160) & 0xFFFFFFFF));
B9:
namespace\__fill($__bloodpdfEngineM, $l10, 0, 64);
namespace\__storeI64($l9 + 88, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l9 + 80, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l9 + 72, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l9 + 64, (namespace\__loadI64($l4)));
$l4 = (F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l9 + 64) & 0xFFFFFFFF));
namespace\__storeI64($l9 + 40, 0);
namespace\__storeI64($l9 + 32, 0);
namespace\__storeF64($l9 + 56, $l6);
namespace\__storeF64($l9 + 48, $l5);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l9 + 24, 0);
F145::run($l0, 13, ($l9 + 32) & 0xFFFFFFFF, $l3, $l4, 0, 0, ($l9 + 8) & 0xFFFFFFFF);
$l11 = (F147::run($l0, ($l1 + 3080) & 0xFFFFFFFF));
$l12 = (namespace\__loadI64($l1 + 3088));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B64; }
$l4 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B73; }
namespace\__store24($l9 + 3288, 0, $l12, $l4);
namespace\f148(($l9 + 3288) & 0xFFFFFFFF, $l12, $l12, 2248191925);
$l4 = (namespace\__loadI32($l9 + 3288));
$l12 = (namespace\__loadI64($l9 + 3296));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l9 + 3304)), $l12, $l4);
B73:
$l4 = ($l4 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 240) & 0xFFFFFFFF;
$t25 = namespace\__loadI32($l3);
$l10 = ($l4 + 248) & 0xFFFFFFFF;
$t26 = namespace\__loadI64($l10);
$l4 = ($l4 + 256) & 0xFFFFFFFF;
$t27 = namespace\__loadI64($l4);
F349::run($t25, $t26, $t27);
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l10, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l7)));
F872::run($l1, $l0, $l2, $l8);
$__bloodpdfEngineG0 = ($l9 + 3312) & 0xFFFFFFFF;
return;
B64:
namespace\f48(1124095962, 92);
namespace\__trap();
}
}
