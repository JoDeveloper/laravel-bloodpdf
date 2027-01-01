<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1639 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l5 = (namespace\__loadI64($l2 + 152));
$l6 = (namespace\__loadI64($l1 + 2304));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B4; }
$l7 = ($l1 + 2296) & 0xFFFFFFFF;
F1643::run($l7, (\is_int($v64 = $l5 - $l6) ? $v64 : namespace\__sub64($l5, $l6)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(((namespace\__loadI64($l1 + 2304)) ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
namespace\__storeI32((namespace\f74($l7, 4, 2962238985)), 0);
continue 1;
}
B4:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3; }
namespace\__storeI64($l1 + 2304, $l5);
B3:
$t7 = namespace\__loadI32($l1 + 2832);
$t8 = namespace\__loadI32($l1 + 2836);
$t9 = namespace\__loadI328U($l1 + 456);
$t10 = namespace\__loadI328U($l1 + 457);
$t11 = namespace\__loadI328U($l1 + 458);
$t12 = namespace\__loadI328U($l1 + 459);
F1644::run($l0, $l2, ($l1 + 256) & 0xFFFFFFFF, $l3, $l4, $t7, $t8, $t9, $t10, $t11, $t12);
}
}
