<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2392 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((F1393::run($l1)) & 1)) { goto B6; }
$l2 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l1)));
$l6 = (namespace\__loadI64($l0 + 24));
if ((($l6 > 0))) { goto B18; }
if ((($l6 !== -5764607523034234880))) { goto B17; }
B18:
namespace\f73($l2);
B17:
namespace\__storeI328($l0, 1);
goto B5;
B6:
namespace\__zero24($l5 + 56);
namespace\__storeI328($l5 + 24, 0);
namespace\__storeI32($l5 + 16, 0);
namespace\__storeI328($l5 + 20, 0);
namespace\__storeI64($l5 + 8, 0);
$t8 = namespace\__loadI32($l2 + 144);
$l6 = (namespace\__loadI64($l2 + 152));
F1824::run($l0, $l1, 1298688, 0, (($l6 === 0)) ? 1298688 : $t8, $l6, $l3, $l4, ($l5 + 56) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l5 + 24)) !== 1))) { goto B42; }
F1024::run(($l5 + 24) & 0xFFFFFFFF);
B42:
namespace\f344(0, 0, 0);
namespace\f344(0, 0, 0);
B5:
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
