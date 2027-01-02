<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1264 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI328U($l1 + 237));
if ((($l3 !== 1))) { goto B18; }
$l4 = (namespace\__loadF64($l1 + 104));
$l5 = (namespace\__loadF64($l1 + 96));
$l6 = $l4 + $l5;
$l7 = (namespace\__loadF64($l1 + 120));
$l8 = (namespace\__loadF64($l1 + 112));
goto B17;
B18:
$l8 = (namespace\__loadF64($l1 + 112));
$l7 = (namespace\__loadF64($l1 + 120));
$l6 = $l8 + $l7;
$l4 = (namespace\__loadF64($l1 + 104));
$l5 = (namespace\__loadF64($l1 + 96));
B17:
$l9 = (namespace\__loadF64($l1 + 200));
$l10 = (namespace\__loadF64($l1 + 192));
$l11 = (namespace\__loadF64($l1 + 184));
$l12 = (namespace\__loadF64($l1 + 176));
$l13 = (namespace\__loadI32($l1 + 224));
$l14 = (namespace\__loadI328U($l1 + 236));
namespace\__storeI328($l2 + 57, $l3);
namespace\__storeI328($l2 + 56, $l14);
namespace\__storeF64($l2 + 48, $l4);
namespace\__storeF64($l2 + 40, $l5);
namespace\__storeF64($l2 + 32, $l7);
namespace\__storeF64($l2 + 24, $l8);
namespace\__storeI32($l2 + 16, $l13);
namespace\__storeI328($l2 + 8, 7);
$t16 = namespace\__loadI32($l1 + 228);
$t17 = namespace\__loadI32($l1 + 232);
$t18 = namespace\__loadF64($l1 + 144);
$t19 = namespace\__loadF64($l1 + 152);
$t20 = namespace\__loadF64($l1 + 160);
F1360::run($l0, ($l2 + 8) & 0xFFFFFFFF, $l1, $t16, 4294967295, $t17, $l6, $t18, $t19, $t20, $l12, $l11, $l10, $l9, ($l1 + 72) & 0xFFFFFFFF, 0, 0.0, 0.0);
$l15 = (namespace\__loadI64($l0 + 8));
$l16 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if (((($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B70; }
$l3 = (namespace\__loadI32($l0));
$l4 = (namespace\__loadF64($l1 + 168));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B80; }
namespace\__store24($l2 + 8, 0, $l15, $l3);
F1248::run(($l2 + 8) & 0xFFFFFFFF, $l15, $l15, 1341325431);
$l3 = (namespace\__loadI32($l2 + 8));
$l15 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0, (namespace\__loadI64($l2 + 24)), $l15, $l3);
B80:
namespace\__storeF64((($l3 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 224, $l4);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
B70:
namespace\f45(670662715, 66);
namespace\__trap();
}
}
