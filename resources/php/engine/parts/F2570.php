<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2570 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < (281474976710655 ^ \PHP_INT_MIN)))) { goto B2; }
$l7 = 4;
if (((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B6; }
$l7 = (((140737488355327 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? 281474976710655 : (1 << ((namespace\__sub64(64, (namespace\__clz64($l2)))) & 63));
B6:
$l2 = (F2571::run($l1, $l3, (\is_int($v64 = $l4 * $l2) ? $v64 : namespace\__mul64($l4, $l2)), $l7, $l4, $l5, $l6));
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0, $l2);
return;
B2:
F24::run(7, $l6);
namespace\__trap();
}
}
