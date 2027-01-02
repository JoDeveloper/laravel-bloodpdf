<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1157 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l9 = ($__bloodpdfEngineG0 - 3328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = namespace\__loadI32($l1 + 728);
$t1 = namespace\__loadI64($l1 + 736);
F554::run(($l9 + 152) & 0xFFFFFFFF, $t0, $t1, $l3);
$l10 = ($l9 + 88) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l9 + 3203)))) { goto B12; }
if ((((namespace\__loadF64($l9 + 2872)) > (0.0)))) { goto B12; }
if ((((namespace\__loadF64($l9 + 2888)) > (0.0)))) { goto B12; }
if ((((namespace\__loadF64($l9 + 2904)) > (0.0)))) { goto B12; }
if ((((namespace\__loadF64($l9 + 2920)) > (0.0)))) { goto B12; }
namespace\f888(($l9 + 152) & 0xFFFFFFFF);
goto B11;
B12:
namespace\__storeI32($l9 + 3200, 0);
namespace\__fill($__bloodpdfEngineM, ($l9 + 2872) & 0xFFFFFFFF, 0, 63);
$l3 = (F134::run(($l1 + 472) & 0xFFFFFFFF, ($l9 + 152) & 0xFFFFFFFF));
B11:
namespace\__fill($__bloodpdfEngineM, $l10, 0, 64);
namespace\__storeI64($l9 + 80, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l9 + 72, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l9 + 64, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l9 + 56, (namespace\__loadI64($l4)));
$l4 = (F140::run(($l1 + 3024) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF));
namespace\__storeI64($l9 + 32, 0);
namespace\__storeI64($l9 + 24, 0);
namespace\__storeF64($l9 + 48, $l6);
namespace\__storeF64($l9 + 40, $l5);
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l9 + 16, 0);
F141::run($l0, 13, ($l9 + 24) & 0xFFFFFFFF, $l3, $l4, 0, 0, $l9);
$l11 = (F143::run($l0, ($l1 + 4352) & 0xFFFFFFFF));
$l12 = (namespace\__loadI64($l1 + 4360));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B55; }
$l4 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B64; }
namespace\__store24($l9 + 3304, 0, $l12, $l4);
namespace\f144(($l9 + 3304) & 0xFFFFFFFF, $l12, $l12, 2248191925);
$l4 = (namespace\__loadI32($l9 + 3304));
$l12 = (namespace\__loadI64($l9 + 3312));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l9 + 3320)), $l12, $l4);
B64:
$l4 = ($l4 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t27 = namespace\__loadI32($l4 + 240);
$t28 = namespace\__loadI64($l4 + 248);
$t29 = namespace\__loadI64($l4 + 256);
F300::run($t27, $t28, $t29);
namespace\__storeI64($l4 + 256, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l4 + 240, (namespace\__loadI64($l7)));
F905::run($l1, $l0, $l2, $l8);
$__bloodpdfEngineG0 = ($l9 + 3328) & 0xFFFFFFFF;
return;
B55:
namespace\f48(1124095962, 92);
namespace\__trap();
}
}
