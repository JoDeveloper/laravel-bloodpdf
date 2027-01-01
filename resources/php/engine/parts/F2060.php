<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2060 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$t0 = namespace\__loadI32($l1 + 80);
$t1 = namespace\__loadI64((($l1 + 88) & 0xFFFFFFFF));
$l5 = (F591::run($l1, $t0, $t1, $l2));
$t3 = namespace\__loadI64($l1 + 112);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B5; }
$l1 = ((namespace\__loadI32($l1 + 104)) + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l1 + 16)));
F1762::run(($l3 + 8) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 8)));
$l4 = 1;
B5:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
