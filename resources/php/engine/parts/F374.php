<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F374 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 1152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 152));
$l4 = 0;
$t1 = namespace\__loadI32($l0 + 3096);
$t2 = namespace\__loadI32($l0 + 3100);
$t3 = namespace\__loadI328U($l0 + 456);
$t4 = namespace\__loadI328U($l0 + 457);
$t5 = namespace\__loadI328U($l0 + 458);
$t6 = namespace\__loadI328U($l0 + 459);
F1009::run(($l2 + 912) & 0xFFFFFFFF, $l1, ($l0 + 256) & 0xFFFFFFFF, 4294967295, 0, $t1, $t2, $t3, $t4, $t5, $t6);
if ((($l3 === 0))) { goto B16; }
$l4 = ((namespace\f272($l3, 4, 1580435971)) & 0xFFFFFFFF);
B16:
if ((((namespace\__loadI64($l0 + 2576)) === 0))) { goto B22; }
namespace\f85((namespace\__loadI6432U($l0 + 2560)));
B22:
namespace\__store24($l0 + 2560, $l3, $l3, $l4);
$l5 = (namespace\__loadI32($l1 + 276));
$l6 = (namespace\__loadI32($l1 + 272));
namespace\f75($l2, 0, 0, 0, 16, 1580435971);
$l3 = (namespace\__loadI64($l2 + 8));
$l4 = (namespace\__loadI32($l2));
namespace\__storeI64($l4 + 8, -4294967296);
namespace\__storeI32($l4 + 4, $l6);
namespace\__storeI32($l4, (($l5 === 4294967295)) ? $l6 : $l5);
namespace\__storeI64($l2 + 896, 1);
namespace\__storeI32($l2 + 892, 0);
namespace\__storeI64($l2 + 904, $l3);
namespace\__storeI32($l2 + 888, $l4);
F486::run(($l2 + 264) & 0xFFFFFFFF);
$l4 = ($l0 + 464) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 576) & 0xFFFFFFFF, $l4, 312);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 264) & 0xFFFFFFFF, 312);
F1644::run($l0, $l1, ($l2 + 912) & 0xFFFFFFFF, ($l2 + 576) & 0xFFFFFFFF, ($l2 + 888) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 904)) === 0))) { goto B54; }
namespace\f85((namespace\__loadI6432U($l2 + 888)));
B54:
F487::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 576) & 0xFFFFFFFF, 312);
if ((((namespace\__loadI328U($l0 + 462)) !== 1))) { goto B64; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 24) & 0xFFFFFFFF, ($l2 + 912) & 0xFFFFFFFF, 240);
if ((((namespace\__loadI328U($l0 + 1056)) !== 1))) { goto B69; }
F542::run(($l0 + 1056) & 0xFFFFFFFF);
B69:
namespace\__storeI328($l0 + 1056, 1);
namespace\__copy($__bloodpdfEngineM, ($l0 + 1057) & 0xFFFFFFFF, ($l2 + 17) & 0xFFFFFFFF, 247);
goto B63;
B64:
F1645::run(($l2 + 912) & 0xFFFFFFFF);
B63:
$__bloodpdfEngineG0 = ($l2 + 1152) & 0xFFFFFFFF;
}
}
