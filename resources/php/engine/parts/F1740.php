<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1740 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = (\is_int($v64 = $l4 - $l1) ? $v64 : namespace\__sub64($l4, $l1));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2; }
$t3 = namespace\__loadI32($l0);
$l0 = ((((($l4 & 0xFFFFFFFF)) + (($l3) ? $l0 : $t3)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l2))) { goto B17; }
$l3 = ((namespace\__loadI328U($l0)) + 4294967287) & 0xFFFFFFFF;
if ((($l3 > 23))) { goto B20; }
if ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B16; }
B20:
$l1 = (\is_int($v64 = $l4 - $l2) ? $v64 : namespace\__sub64($l4, $l2));
B17:
$s0 = $l1;
return $s0;
B16:
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B2:
namespace\f45(508216544, 2);
namespace\__trap();
}
}
