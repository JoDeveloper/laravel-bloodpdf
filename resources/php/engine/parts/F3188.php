<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3188 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F2845::run($l0);
F2931::run(($l0 + 4360) & 0xFFFFFFFF);
F310::run(($l0 + 4200) & 0xFFFFFFFF);
F2931::run(($l0 + 4384) & 0xFFFFFFFF);
F2931::run(($l0 + 4408) & 0xFFFFFFFF);
F2931::run(($l0 + 4432) & 0xFFFFFFFF);
F1761::run(($l0 + 4456) & 0xFFFFFFFF);
F2932::run(($l0 + 4480) & 0xFFFFFFFF);
F3189::run(($l0 + 3280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4520)) === 0))) { goto B16; }
$l2 = (namespace\__loadI64($l0 + 4512));
if ((($l2 !== 0))) { goto B20; }
$l3 = ($l0 + 4504) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B16;
B20:
$t4 = namespace\__loadI32($l0 + 4504);
namespace\f2351(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 24, 8, 1);
$l2 = (namespace\__loadI64($l1 + 24));
$l4 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l0 + 4520, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l0 + 4512, $l4);
namespace\__storeI32($l0 + 4508, 0);
namespace\__storeI6432($l0 + 4504, $l2);
B16:
F2878::run(($l0 + 4528) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4568)) === 0))) { goto B44; }
$l2 = (namespace\__loadI64($l0 + 4560));
if ((($l2 !== 0))) { goto B48; }
$l0 = ($l0 + 4552) & 0xFFFFFFFF;
namespace\__zero24($l0);
goto B44;
B48:
$t12 = namespace\__loadI32($l0 + 4552);
namespace\f2351($l1, $t12, $l2, $l2, 40, 8, 1);
$l2 = (namespace\__loadI64($l1));
$l4 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l0 + 4568, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 4560, $l4);
namespace\__storeI32($l0 + 4556, 0);
namespace\__storeI6432($l0 + 4552, $l2);
B44:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
