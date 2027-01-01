<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3206 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3115::run($l0);
F3180::run(($l0 + 24) & 0xFFFFFFFF);
F3207::run(($l0 + 48) & 0xFFFFFFFF);
F285::run(($l0 + 72) & 0xFFFFFFFF);
F3095::run(($l0 + 96) & 0xFFFFFFFF);
F2851::run(($l0 + 120) & 0xFFFFFFFF);
F3095::run(($l0 + 144) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 184)) === 0))) { goto B14; }
$l2 = (namespace\__loadI64($l0 + 176));
if ((($l2 !== 0))) { goto B18; }
$l3 = ($l0 + 168) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B14;
B18:
$t4 = namespace\__loadI32($l0 + 168);
namespace\f2348(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 16, 8, 1);
$l2 = (namespace\__loadI64($l1 + 24));
$l4 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l0 + 184, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l0 + 176, $l4);
namespace\__storeI32($l0 + 172, 0);
namespace\__storeI6432($l0 + 168, $l2);
B14:
if ((((namespace\__loadI64($l0 + 208)) === 0))) { goto B41; }
$l2 = (namespace\__loadI64($l0 + 200));
if ((($l2 !== 0))) { goto B45; }
$l0 = ($l0 + 192) & 0xFFFFFFFF;
namespace\__zero24($l0);
goto B41;
B45:
$t12 = namespace\__loadI32($l0 + 192);
namespace\f2348($l1, $t12, $l2, $l2, 20, 4, 1);
$l2 = (namespace\__loadI64($l1));
$l4 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l0 + 208, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 200, $l4);
namespace\__storeI32($l0 + 196, 0);
namespace\__storeI6432($l0 + 192, $l2);
B41:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
