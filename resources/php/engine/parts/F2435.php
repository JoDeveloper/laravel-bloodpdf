<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2435 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI64($l1 + 1592);
if (((($l0 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B5; }
namespace\f48(1091251121, 2);
namespace\__trap();
B5:
$t2 = namespace\__loadI32($l1 + 1584);
F961::run($l2, ($t2 + ((($l0 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 0.0, -1.0, 0);
$l3 = (namespace\__loadF64($l2 + 8));
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
