<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1389 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l8 = ($__bloodpdfEngineG0 - 2832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 2784) & 0xFFFFFFFF, 0, 48);
if (((namespace\__loadI328U($l7)))) { goto B9; }
$t2 = namespace\__loadF64($l5 + 16);
$t3 = namespace\__loadF64($l5 + 24);
F1390::run(($l8 + 160) & 0xFFFFFFFF, $l3, $t2, $t3);
goto B8;
B9:
namespace\__copy($__bloodpdfEngineM, ($l8 + 160) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF, 2496);
B8:
namespace\__fill($__bloodpdfEngineM, ($l8 + 32) & 0xFFFFFFFF, 0, 128);
F1391::run(($l8 + 2784) & 0xFFFFFFFF, $l3, $l4, $l5, $l2, $l6, ($l8 + 160) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, 1);
if ((((namespace\__loadI64($l8 + 2816)) === 0))) { goto B23; }
$l7 = ($l8 + 2808) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l10 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l11 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l8 + 24, $l11);
namespace\__storeI64($l8 + 16, $l10);
namespace\__storeI64($l8 + 8, $l9);
F1392::run(($l8 + 2656) & 0xFFFFFFFF, $l1, ($l8 + 8) & 0xFFFFFFFF);
F1391::run(($l8 + 32) & 0xFFFFFFFF, $l3, $l4, $l5, $l2, $l6, ($l8 + 160) & 0xFFFFFFFF, ($l8 + 2656) & 0xFFFFFFFF, 1);
F383::run(($l8 + 160) & 0xFFFFFFFF);
$t9 = namespace\__loadI32($l8 + 2784);
$t10 = namespace\__loadI64($l8 + 2792);
$t11 = namespace\__loadI64($l8 + 2800);
F1393::run($t9, $t10, $t11, 0, 0, 0);
namespace\__copy($__bloodpdfEngineM, ($l8 + 2784) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, 48);
$t12 = namespace\__loadI32($l8 + 2808);
$t13 = namespace\__loadI64($l8 + 2816);
$t14 = namespace\__loadI64($l8 + 2824);
F1394::run($t12, $t13, $t14);
goto B22;
B23:
$t15 = namespace\__loadI32($l8 + 2808);
$t16 = namespace\__loadI64($l8 + 2824);
F1394::run($t15, 0, $t16);
F383::run(($l8 + 160) & 0xFFFFFFFF);
B22:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l8 + 2800)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l8 + 2792)));
namespace\__storeI64($l0, (namespace\__loadI64($l8 + 2784)));
$__bloodpdfEngineG0 = ($l8 + 2832) & 0xFFFFFFFF;
}
}
