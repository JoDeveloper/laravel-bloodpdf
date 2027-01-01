<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1643 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = ($l0 + 776) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l1 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l0 = 4294967295;
if ((($l2 === 4294967295))) { goto B9; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B9; }
if (((((F573::run($l3, $l2)) & 1) === 0))) { goto B8; }
$l0 = $l2;
B9:
$s0 = $l0;
return $s0;
B8:
$l2 = (namespace\__loadI32((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
}
return $s0;
}
}
