<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1744 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = (namespace\__loadI64($l0 + 128));
$t1 = namespace\__loadI64($l0 + 120);
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
$l1 = (namespace\__loadI64($l0 + 168));
$l4 = ((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$t3 = namespace\__loadI32($l0 + 112);
$l2 = ((($l2) ? (($l0 + 112) & 0xFFFFFFFF) : $t3) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l1))) { goto B12; }
$l3 = (namespace\__loadI648U($l2));
if ((((32 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B12; }
if (((((((namespace\__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0))) { goto B12; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
namespace\__storeI64($l0 + 168, $l1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B12:
}
}
