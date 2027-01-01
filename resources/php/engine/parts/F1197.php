<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1197 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI328U($l1 + 237));
if ((($l3 !== 1))) { goto B14; }
$l4 = (namespace\__loadF64($l1 + 104));
$l5 = (namespace\__loadF64($l1 + 96));
$l6 = $l4 + $l5;
$l7 = (namespace\__loadF64($l1 + 120));
$l8 = (namespace\__loadF64($l1 + 112));
goto B13;
B14:
$l8 = (namespace\__loadF64($l1 + 112));
$l7 = (namespace\__loadF64($l1 + 120));
$l6 = $l8 + $l7;
$l4 = (namespace\__loadF64($l1 + 104));
$l5 = (namespace\__loadF64($l1 + 96));
B13:
namespace\__storeF64($l2 + 104, (namespace\__loadF64($l1 + 200)));
namespace\__storeF64($l2 + 96, (namespace\__loadF64($l1 + 192)));
namespace\__storeF64($l2 + 88, (namespace\__loadF64($l1 + 184)));
namespace\__storeF64($l2 + 80, (namespace\__loadF64($l1 + 176)));
$l9 = (namespace\__loadI32($l1 + 224));
$l10 = (namespace\__loadI328U($l1 + 236));
namespace\__storeI328($l2 + 57, $l3);
namespace\__storeI328($l2 + 56, $l10);
namespace\__storeF64($l2 + 48, $l4);
namespace\__storeF64($l2 + 40, $l5);
namespace\__storeF64($l2 + 32, $l7);
namespace\__storeF64($l2 + 24, $l8);
namespace\__storeI32($l2 + 16, $l9);
namespace\__storeI328($l2 + 8, 7);
$t16 = namespace\__loadI32($l1 + 228);
$t17 = namespace\__loadI32($l1 + 232);
$t18 = namespace\__loadF64($l1 + 144);
$t19 = namespace\__loadF64($l1 + 152);
$t20 = namespace\__loadF64($l1 + 160);
F1362::run($l0, ($l2 + 8) & 0xFFFFFFFF, $l1, $t16, 4294967295, $t17, $l6, $t18, $t19, $t20, ($l2 + 80) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF, 0, 0.0, 0.0);
$l11 = (namespace\__loadI64($l0 + 8));
$l12 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B66; }
$l3 = (namespace\__loadI32($l0));
$l4 = (namespace\__loadF64($l1 + 168));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B76; }
namespace\__store24($l2 + 8, 0, $l11, $l3);
F1181::run(($l2 + 8) & 0xFFFFFFFF, $l11, $l11, 1341325431);
$l3 = (namespace\__loadI32($l2 + 8));
$l11 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0, (namespace\__loadI64($l2 + 24)), $l11, $l3);
B76:
namespace\__storeF64((((($l3 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 224) & 0xFFFFFFFF), $l4);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
return;
B66:
namespace\f45(670662715, 66);
namespace\__trap();
}
}
