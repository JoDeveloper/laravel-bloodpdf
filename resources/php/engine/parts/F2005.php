<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2005 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((((namespace\f66($l1, 1241664)) & 1) === 0))) { goto B9; }
$l3 = (namespace\__loadI64($l1 + 16));
$t3 = namespace\__loadI64($l1 + 8);
namespace\f67(($l2 + 8) & 0xFFFFFFFF, $l1, 8, (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3);
$l3 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 72, $l3);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 64, $l4);
$l5 = (namespace\__loadI32($l2 + 12));
namespace\__storeI32($l2 + 60, $l5);
$l6 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 56, $l6);
$t8 = F1083::run(($l2 + 56) & 0xFFFFFFFF);
if (((F1084::run(1244680, $t8)) & 1)) { goto B8; }
if ((($l3 < 1))) { goto B9; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
B9:
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 48, $l3);
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l1)));
if ((($l3 > 0))) { goto B45; }
if ((($l3 !== -5764607523034234880))) { goto B44; }
B45:
namespace\f115(($l2 + 32) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 48));
B44:
$l6 = (namespace\__loadI32($l2 + 32));
$l4 = (namespace\__loadI64($l2 + 40));
$l5 = (namespace\__loadI32($l2 + 36));
B8:
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI32($l0, $l6);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
