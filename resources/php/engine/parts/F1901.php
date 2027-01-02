<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1901 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
$t2 = namespace\__loadI32($l0);
$l0 = ((($l3) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l1))) { goto B13; }
$l3 = (namespace\__loadI328U($l0));
if ((((int)(($l3 < 33))) & (((namespace\__shru64(4294981120, $l3)) & 0xFFFFFFFF)))) { goto B12; }
if ((($l3 === 44))) { goto B12; }
$l2 = $l1;
B13:
$s0 = $l2;
return $s0;
B12:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
continue 1;
}
return $s0;
}
}
