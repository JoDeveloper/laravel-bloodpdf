<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2794 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineG0;
$l12 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__storeI64($l12 + 72, $l6);
namespace\__storeI64($l12 + 64, $l5);
namespace\__storeI32($l12 + 56, $l4);
namespace\__storeI64($l12 + 48, $l9);
namespace\__storeI64($l12 + 40, $l8);
namespace\__storeI32($l12 + 32, $l7);
$l6 = (F2808::run($l0, $l1, $l2, $l3, ($l12 + 56) & 0xFFFFFFFF, ($l12 + 32) & 0xFFFFFFFF, $l11));
if (((((int)(($l6 === 0))) === 0))) { goto B11; }
$t2 = namespace\__loadI32($l12 + 32);
$t3 = namespace\__loadI64($l12 + 40);
$t4 = namespace\__loadI64($l12 + 48);
F2796::run($t2, $t3, $t4);
$t5 = namespace\__loadI32($l12 + 56);
$t6 = namespace\__loadI64($l12 + 64);
$t7 = namespace\__loadI64($l12 + 72);
F2809::run($t5, $t6, $t7);
goto B10;
B11:
namespace\__storeI64($l12 + 24, (namespace\__loadI64($l12 + 72)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l12 + 64)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l12 + 56)));
$l4 = (namespace\f69($l10, 56, 1583044579));
namespace\__storeI328($l4, 5);
namespace\__storeI64($l4 + 1, (namespace\__loadI64($l12 + 1)));
namespace\__storeI64($l4 + 9, (namespace\__loadI64($l12 + 9)));
namespace\__storeI64($l4 + 17, (namespace\__loadI64($l12 + 17)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l12 + 24)));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l12 + 32)));
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l12 + 40)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l12 + 48)));
B10:
$__bloodpdfEngineG0 = ($l12 + 80) & 0xFFFFFFFF;
return $l6;
}
}
