<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2205 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
$l10 = 4294967295;
$l11 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B3; }
$l10 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B3:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l10;
if ((($l1 === 4294967295))) { goto B12; }
F2209::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$l10 = 4294967295;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { continue 1; }
$l10 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B12:
}
}
