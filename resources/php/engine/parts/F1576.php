<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1576 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 !== 0))) { goto B6; }
namespace\__zero24($l3 + 24);
goto B5;
B6:
$l4 = (namespace\f267($l2, 1, 2102627401));
namespace\__storeI64($l3 + 40, $l2);
namespace\__storeI64($l3 + 32, $l2);
namespace\__storeI6432($l3 + 24, $l4);
namespace\__storeI32($l3 + 28, 0);
F2034::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l3 + 8);
$t3 = namespace\__loadI64($l3 + 16);
F1637::run($t2, $t3, $l1, $l2);
B5:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 24)));
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
