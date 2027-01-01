<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2546 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l5 = ((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$l3 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
$t2 = namespace\__loadI32($l0);
$l0 = ((($l4) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l1))) { goto B12; }
if ((($l5 === $l1))) { goto B11; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l4 = (namespace\__loadI328U($l0));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if (((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { continue 1; }
break;
}
$l3 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
B12:
$s0 = (int)(!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
return $s0;
B11:
namespace\f48(1460778531, 9);
namespace\__trap();
}
}
