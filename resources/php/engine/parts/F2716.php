<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2716 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__storeI64($l5 + 40, -8070450532247928832);
namespace\__storeI64($l5 + 32, $l2);
$l6 = ($l1 & 0xFFFFFFFF);
namespace\__storeI32($l5 + 24, $l6);
$l7 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
namespace\__storeI32($l5 + 28, $l7);
$l1 = (namespace\__loadI64($l0 + 16));
if ((($l1 === (PHP_INT_MIN)))) { goto B14; }
$t2 = namespace\__loadI64($l0 + 8);
if (((($l1 | $t2) !== 0))) { goto B13; }
B14:
namespace\__storeI64($l0 + 16, -8070450532247928832);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l7);
namespace\__storeI32($l0, $l6);
goto B12;
B13:
F505::run($l0, ($l5 + 24) & 0xFFFFFFFF, 16, 1668674289);
B12:
if ((!(($l4 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B31; }
namespace\__storeI64($l5 + 16, -8646911284551352320);
namespace\__storeI64($l5 + 8, 0);
$l6 = ($l3 & 0xFFFFFFFF);
namespace\__storeI32($l5, $l6);
$l7 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
namespace\__storeI32($l5 + 4, $l7);
$l1 = (namespace\__loadI64($l0 + 16));
if ((($l1 === (PHP_INT_MIN)))) { goto B42; }
$t7 = namespace\__loadI64($l0 + 8);
if (((($l1 | $t7) !== 0))) { goto B41; }
B42:
namespace\__storeI64($l0 + 16, -8646911284551352320);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI32($l0 + 4, $l7);
namespace\__storeI32($l0, $l6);
goto B40;
B41:
F505::run($l0, $l5, 8, 1668674289);
B40:
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return;
B31:
namespace\f48(834337144, 26);
namespace\__trap();
}
}
