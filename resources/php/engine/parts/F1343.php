<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1343 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
if ((($l2 < 14))) { goto B2; }
$t1 = namespace\__loadI64($l1 + 32);
$l3 = ($l2 + 4294967282) & 0xFFFFFFFF;
if ((!(($l3 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B2; }
$t3 = namespace\__loadI32($l1 + 24);
namespace\__copy($__bloodpdfEngineM, $l0, ($t3 + ((($l3 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF, 40);
return;
B2:
F713::run($l0, (((($l2 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l2 : 0);
}
}
