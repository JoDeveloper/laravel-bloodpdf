<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F561 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = namespace\__loadI64($l1 + 264);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B1; }
$t2 = namespace\__loadI32($l1 + 256);
namespace\__copy($__bloodpdfEngineM, $l0, ($t2 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run($l0);
return;
B1:
F837::run($l0);
}
}
