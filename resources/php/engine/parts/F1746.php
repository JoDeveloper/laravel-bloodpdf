<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1746 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F285::run($l5, ($l1 + 2496) & 0xFFFFFFFF, $l3, 1231104);
if ((((namespace\__loadI328U($l5)) === 0))) { goto B10; }
$l1 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l5 + 24));
$t3 = namespace\__loadI64($l5 + 16);
if (((((int)((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t3) === 0))) === 0))) { goto B9; }
if ((($l6 < 1))) { goto B20; }
namespace\f64($l1);
B20:
namespace\__storeI64($l0, 0);
namespace\__storeI32($l0 + 48, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0 + 16, 0);
goto B8;
B10:
namespace\__storeI32($l0 + 48, 0);
namespace\__storeI64($l0 + 8, 4622945017495814144);
namespace\__storeI64($l0, 4622945017495814144);
namespace\__storeI328($l0 + 16, 0);
goto B8;
B9:
$t6 = namespace\__loadI32($l4 + 1976);
$t7 = namespace\__loadI64((($l4 + 1984) & 0xFFFFFFFF));
$t8 = namespace\__loadI3216U($l4 + 3036);
$t9 = namespace\__loadI328U($l4 + 3073);
$t10 = namespace\__loadF64($l4 + 2984);
$l3 = (F1239::run($l2, $t6, $t7, $t8, $t9, $t10));
$l7 = (F1240::run($l2, $l3, $l4));
$t13 = namespace\__loadF64($l4 + 2832);
$t14 = namespace\__loadF64($l4 + 2848);
$t15 = namespace\__loadI328U($l4 + 3126);
$t16 = namespace\__loadI328U($l4 + 3127);
$l8 = (F1250::run($l2, $l3, $l1, $t13, $t14, $t15, $t16));
namespace\__storeI328($l0 + 16, 1);
namespace\__storeI32($l0 + 48, $l3);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeF64($l0, $l8);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
B8:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
