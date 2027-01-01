<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2471 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 8);
namespace\__storeI64($l4, 0);
$t0 = namespace\__loadI64($l3 + 2432);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B9; }
F2066::run($l4, ($l3 + 472) & 0xFFFFFFFF, $l2);
if (((namespace\__loadI328U($l4)))) { goto B14; }
namespace\__zero24($l0);
goto B8;
B14:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 8)));
goto B8;
B9:
F2476::run($l0, $l1, $l2);
B8:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
