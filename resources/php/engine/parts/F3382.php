<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3382 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3123::run($l0);
F3061::run(($l0 + 4624) & 0xFFFFFFFF);
F424::run(($l0 + 4424) & 0xFFFFFFFF);
F3061::run(($l0 + 4648) & 0xFFFFFFFF);
F3061::run(($l0 + 4672) & 0xFFFFFFFF);
F3061::run(($l0 + 4696) & 0xFFFFFFFF);
F2361::run(($l0 + 4720) & 0xFFFFFFFF);
F3177::run(($l0 + 4744) & 0xFFFFFFFF);
F3383::run(($l0 + 3504) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4784)) === 0))) { goto B16; }
$l2 = (namespace\__loadI64($l0 + 4776));
if ((($l2 !== 0))) { goto B20; }
$l3 = ($l0 + 4768) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B16;
B20:
$t4 = namespace\__loadI32($l0 + 4768);
namespace\f2422(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 24, 8, 1);
$l2 = (namespace\__loadI64($l1 + 24));
$l4 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l0 + 4784, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l0 + 4776, $l4);
namespace\__storeI32($l0 + 4772, 0);
namespace\__storeI6432($l0 + 4768, $l2);
B16:
F3199::run(($l0 + 4792) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4832)) === 0))) { goto B44; }
$l2 = (namespace\__loadI64($l0 + 4824));
if ((($l2 !== 0))) { goto B48; }
$l3 = ($l0 + 4816) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B44;
B48:
$t12 = namespace\__loadI32($l0 + 4816);
namespace\f2422($l1, $t12, $l2, $l2, 40, 8, 1);
$l2 = (namespace\__loadI64($l1));
$l4 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l0 + 4832, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 4824, $l4);
namespace\__storeI32($l0 + 4820, 0);
namespace\__storeI6432($l0 + 4816, $l2);
B44:
F3384::run(($l0 + 4840) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
