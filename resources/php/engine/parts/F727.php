<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F727 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 8);
$l4 = 4294967295;
$l5 = (namespace\__loadI64($l1 + 152));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B11; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B11:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B21; }
namespace\__storeI32((namespace\f74(($l3 + 8) & 0xFFFFFFFF, 4, 4200064557)), $l4);
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B20; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B21:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 8)));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B20:
namespace\f48(2100032278, 18);
namespace\__trap();
}
}
