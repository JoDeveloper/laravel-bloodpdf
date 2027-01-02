<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F972 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((((F536::run($l1, $l2, 1248608)) & 1) === 0))) { goto B7; }
F285::run(($l4 + 72) & 0xFFFFFFFF, $l1, $l2, 1231032);
if ((((namespace\__loadI328U($l4 + 72)) === 0))) { goto B7; }
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l4 + 80)));
namespace\f65($l4, ($l4 + 104) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 64, $l5);
$l6 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 56, $l6);
$l2 = (namespace\__loadI32($l4 + 4));
namespace\__storeI32($l4 + 52, $l2);
$l1 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 48, $l1);
if ((((namespace\__loadI64($l4 + 120)) < 1))) { goto B34; }
namespace\f64(($l4 + 104) & 0xFFFFFFFF);
B34:
if (((((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6) === 0))) === 0))) { goto B6; }
if ((($l5 < 1))) { goto B7; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B7:
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l4 + 40, $l5);
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l3)));
if ((($l5 > 0))) { goto B54; }
if ((($l5 !== -5764607523034234880))) { goto B53; }
B54:
namespace\f115(($l4 + 24) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 40));
B53:
$l1 = (namespace\__loadI32($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 32));
$l2 = (namespace\__loadI32($l4 + 28));
B6:
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI32($l0 + 4, $l2);
namespace\__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
