<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2132 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F2184::run($l1, $l2, $l3, $l4);
$l2 = (namespace\__loadI64($l4 + 32));
if ((($l2 !== 0))) { goto B7; }
namespace\__zero24($l5 + 24);
goto B6;
B7:
$l6 = (namespace\f267($l2, 1, 1743424031));
namespace\__storeI64($l5 + 40, $l2);
namespace\__storeI64($l5 + 32, $l2);
namespace\__storeI32($l5 + 28, 0);
namespace\__storeI6432($l5 + 24, $l6);
F2034::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t3 = namespace\__loadI32($l5 + 8);
$t4 = namespace\__loadI64($l5 + 16);
$t5 = namespace\__loadI32($l4 + 24);
F1637::run($t3, $t4, $t5, $l2);
B6:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 24)));
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
