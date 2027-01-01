<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F282 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2572::run(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, $l1, $l2, 0, 8, $l3);
$l3 = (namespace\__loadI64($l4 + 8));
if ((($l3 === 0))) { goto B5; }
$l1 = (namespace\__loadI64($l4 + 24));
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
namespace\__storeI64($l0 + 8, $l1);
namespace\__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
B5:
F50::run(1789127653, 0);
namespace\__trap();
}
}
