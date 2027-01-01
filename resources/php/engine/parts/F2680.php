<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2680 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$t0 = namespace\__loadI64($l4 + 16);
if (((($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B1; }
namespace\__storeI328($l4 + 24, 1);
namespace\__storeI64($l4 + 8, 0);
namespace\__storeI64($l4, $l2);
$s0 = 0;
return $s0;
B1:
return (F2611::run($l0, $l1, (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1))));
}
}
