<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1131 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__fill($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, 0, 40);
F1150::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 32));
$l4 = (namespace\__loadI64($l2 + 24));
$l5 = (namespace\__loadI64($l2 + 16));
if ((((namespace\__loadI328U($l2 + 40)) !== 1))) { goto B16; }
$l1 = (namespace\__loadI32($l2 + 44));
namespace\__storeI32($l0 + 72, 0);
if ((((namespace\__loadI64($l0 + 16)) < 1))) { goto B23; }
namespace\f64($l0);
B23:
namespace\__storeI64($l0 + 4, 0);
namespace\__storeI32($l0, 1098293);
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 20, 0);
namespace\__storeI32($l0 + 76, (($l1 > 1)) ? $l1 : 1);
if ((((namespace\__loadI64($l0 + 64)) < 1))) { goto B34; }
namespace\f64(($l0 + 48) & 0xFFFFFFFF);
B34:
namespace\__storeI64($l0 + 64, $l3);
namespace\__storeI64($l0 + 56, $l4);
namespace\__storeI64($l0 + 48, $l5);
goto B15;
B16:
$l1 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l0 + 72, $l1);
if ((((namespace\__loadI64($l0 + 16)) < 1))) { goto B48; }
namespace\f64($l0);
B48:
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l5);
if (($l1)) { goto B15; }
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 0))) { goto B15; }
if (((namespace\__loadI32($l0 + 80)))) { goto B15; }
$l3 = (namespace\__loadI64($l0 + 40));
$t18 = namespace\__loadI64($l0 + 32);
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t18) !== 0))) { goto B15; }
namespace\__storeI32($l0 + 76, 1);
if ((((namespace\__loadI64($l0 + 64)) < 1))) { goto B70; }
namespace\f64(($l0 + 48) & 0xFFFFFFFF);
B70:
namespace\__storeI64($l0 + 52, 0);
namespace\__storeI32($l0 + 48, 1098293);
namespace\__storeI64($l0 + 60, 0);
namespace\__storeI32($l0 + 68, 0);
B15:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
