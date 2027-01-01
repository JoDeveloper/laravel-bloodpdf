<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2966 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F2967::run($l0);
F2905::run(($l0 + 4344) & 0xFFFFFFFF);
F329::run(($l0 + 4184) & 0xFFFFFFFF);
F2905::run(($l0 + 4368) & 0xFFFFFFFF);
F2905::run(($l0 + 4392) & 0xFFFFFFFF);
F2905::run(($l0 + 4416) & 0xFFFFFFFF);
F681::run(($l0 + 4440) & 0xFFFFFFFF);
F2906::run(($l0 + 4464) & 0xFFFFFFFF);
F2968::run(($l0 + 3264) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4504)) === 0))) { goto B16; }
$l2 = (namespace\__loadI64($l0 + 4496));
if ((($l2 !== 0))) { goto B20; }
$l3 = ($l0 + 4488) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B16;
B20:
$t4 = namespace\__loadI32($l0 + 4488);
namespace\f2349(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 24, 8, 1);
$l2 = (namespace\__loadI64($l1 + 24));
$l4 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l0 + 4504, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l0 + 4496, $l4);
namespace\__storeI32($l0 + 4492, 0);
namespace\__storeI6432($l0 + 4488, $l2);
B16:
F2846::run(($l0 + 4512) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4552)) === 0))) { goto B44; }
$l2 = (namespace\__loadI64($l0 + 4544));
if ((($l2 !== 0))) { goto B48; }
$l0 = ($l0 + 4536) & 0xFFFFFFFF;
namespace\__zero24($l0);
goto B44;
B48:
$t12 = namespace\__loadI32($l0 + 4536);
namespace\f2349($l1, $t12, $l2, $l2, 40, 8, 1);
$l2 = (namespace\__loadI64($l1));
$l4 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l0 + 4552, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 4544, $l4);
namespace\__storeI32($l0 + 4540, 0);
namespace\__storeI6432($l0 + 4536, $l2);
B44:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
