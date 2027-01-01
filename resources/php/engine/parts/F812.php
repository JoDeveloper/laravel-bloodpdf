<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F812 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if ((($l4 >= 256))) { goto B5; }
$l5 = (namespace\__loadI32($l0 + 92));
if ((($l5 === 4294967295))) { goto B8; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = ($l1 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64((($l5 + 536) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B8; }
$l5 = (namespace\__loadI32((($l5 + 528) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B8; }
$l7 = (namespace\__loadI32($l5));
namespace\__storeI32((namespace\f74($l3, 4, 2386685009)), $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
B8:
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l0 + 40));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B5; }
F812::run(((namespace\__loadI32($l0 + 32)) + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B5:
}
}
