<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1087 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__fill($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, 0, 40);
F1105::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 32));
$l4 = (namespace\__loadI64($l2 + 24));
$l5 = (namespace\__loadI64($l2 + 16));
if ((((namespace\__loadI328U($l2 + 40)) === 0))) { goto B18; }
$l1 = (namespace\__loadI32($l2 + 44));
namespace\__storeI32($l0 + 80, 0);
if ((((namespace\__loadI64($l0 + 40)) < 1))) { goto B25; }
namespace\f64(($l0 + 24) & 0xFFFFFFFF);
B25:
namespace\__storeI64($l0 + 28, 0);
namespace\__storeI32($l0 + 24, 1097352);
namespace\__storeI64($l0 + 36, 0);
namespace\__storeI32($l0 + 44, 0);
namespace\__storeI32($l0 + 76, (($l1 > 1)) ? $l1 : 1);
if ((((namespace\__loadI64($l0 + 64)) < 1))) { goto B36; }
namespace\f64(($l0 + 48) & 0xFFFFFFFF);
B36:
namespace\__storeI64($l0 + 64, $l3);
namespace\__storeI64($l0 + 56, $l4);
namespace\__storeI64($l0 + 48, $l5);
goto B17;
B18:
$l1 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l0 + 80, $l1);
$l6 = (($l3 >> 56) & 255);
if ((((namespace\__loadI64($l0 + 40)) < 1))) { goto B51; }
namespace\f64(($l0 + 24) & 0xFFFFFFFF);
B51:
$l7 = (int)(($l3 < -6917529027641081856));
$l6 = $l6 & 31;
namespace\__storeI64($l0 + 40, $l3);
namespace\__storeI64($l0 + 32, $l4);
namespace\__storeI64($l0 + 24, $l5);
if ((((namespace\__loadI64($l0 + 64)) < 1))) { goto B62; }
namespace\f64(($l0 + 48) & 0xFFFFFFFF);
B62:
$l3 = ($l7) ? $l6 : $l4;
namespace\__storeI64($l0 + 52, 0);
namespace\__storeI32($l0 + 48, 1097352);
namespace\__storeI64($l0 + 60, 0);
namespace\__storeI32($l0 + 68, 0);
if (($l1)) { goto B75; }
if ((($l3 === 0))) { goto B74; }
B75:
$l7 = (namespace\__loadI32($l0 + 72));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(1)))) { goto B73; }
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) <= ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7)))) { goto B73; }
$l4 = (namespace\__loadI64($l0 + 16));
$t21 = namespace\__loadI64($l0 + 8);
if (((($l3 | ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t21)) !== 0))) { goto B73; }
namespace\__storeI32($l0 + 76, ($l1 - $l7) & 0xFFFFFFFF);
goto B17;
B74:
namespace\__storeI32($l0 + 76, 1);
goto B17;
B73:
namespace\__storeI32($l0 + 76, 1);
B17:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
