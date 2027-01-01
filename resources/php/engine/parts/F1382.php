<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1382 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ((namespace\__loadI32($l1 + 3128)) + 72) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l1 + 3136));
$l7 = ($l6 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B12; }
$l8 = (namespace\__loadI32($l5));
$l7 = (($l8 > $l7)) ? $l8 : $l7;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 96) & 0xFFFFFFFF;
continue 1;
}
B12:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B25; }
$l5 = (namespace\__loadI32($l1 + 3568));
F296::run(($l4 + 32) & 0xFFFFFFFF, ($l1 + 2688) & 0xFFFFFFFF, (($l5 > $l7)) ? $l5 : $l7, $l2);
if (((namespace\__loadI328U($l4 + 32)))) { goto B33; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 272) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, 112);
if (((namespace\__loadI328U($l4 + 272)))) { goto B39; }
namespace\f65(($l4 + 8) & 0xFFFFFFFF, $l2);
$l6 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 192, $l6);
$l9 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 184, $l9);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 8)));
$l9 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l9;
if ((($l6 < 1))) { goto B53; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B53:
if ((($l9 === 0))) { goto B38; }
if (((($l3 & 1) === 0))) { goto B60; }
namespace\__storeI328($l1 + 3657, 1);
goto B38;
B60:
namespace\__storeI328($l1 + 3656, 1);
goto B38;
B39:
namespace\__storeI64($l4 + 168, 0);
namespace\__storeI32($l4 + 156, 0);
$l7 = $l3 & 1;
namespace\__storeI64($l4 + 160, ($l7) ? 8 : 3);
namespace\__storeI32($l4 + 152, ($l7) ? 1058883 : 1056982);
F379::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, ($l1 + 3344) & 0xFFFFFFFF);
B38:
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 272) & 0xFFFFFFFF, 112);
goto B32;
B33:
$l6 = (namespace\__loadI64($l4 + 56));
namespace\__storeI64($l4 + 264, $l6);
namespace\__storeI64($l4 + 256, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 240, 0);
namespace\__storeI32($l4 + 228, 0);
namespace\__storeI64($l4 + 204, 0);
namespace\__storeI32($l4 + 200, 1097352);
namespace\__storeI64($l4 + 212, 0);
namespace\__storeI32($l4 + 220, 0);
$l7 = $l3 & 1;
namespace\__storeI64($l4 + 232, ($l7) ? 8 : 3);
namespace\__storeI32($l4 + 224, ($l7) ? 1058883 : 1056982);
namespace\f191(($l4 + 224) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
namespace\f186(($l4 + 200) & 0xFFFFFFFF, 1093575, 16, 1596444081);
namespace\f191(($l4 + 248) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
if ((($l6 < 1))) { goto B98; }
namespace\f64(($l4 + 248) & 0xFFFFFFFF);
B98:
$t20 = namespace\__loadI32($l4 + 200);
$t21 = namespace\__loadI32($l4 + 204);
$t22 = namespace\__loadI64($l4 + 208);
$t23 = namespace\__loadI64($l4 + 216);
F343::run(($l1 + 3344) & 0xFFFFFFFF, $t20, $t21, $t22, $t23);
namespace\__storeI328($l0, 0);
B32:
$__bloodpdfEngineG0 = ($l4 + 384) & 0xFFFFFFFF;
return;
B25:
namespace\f45(798222040, 21);
namespace\__trap();
}
}
