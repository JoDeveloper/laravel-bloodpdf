<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2687 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l6 = $l6 & 1;
$t0 = namespace\__mul64((($l6) ? 1 : $l2), $l4);
$l2 = ($l6) ? $l5 : $l2;
$l5 = (($l5 === 0)) ? ((((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 1) : $l5;
$l4 = (F2675::run($l1, $l3, $t0, $l5, ($l6) ? 1 : $l4, $l7, $l8));
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, ((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l2 : $l5);
namespace\__storeI64($l0, $l4);
}
}
