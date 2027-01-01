<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2067 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l2 = (\is_int($v64 = $l3 * $l2) ? $v64 : namespace\__mul64($l3, $l2));
$l1 = ((($l5) ? $l1 : $t2) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B11; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
$t5 = namespace\__loadI328U($l1);
namespace\f99($l0, $t5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B11:
return;
B10:
namespace\f48(2104498385, 9);
namespace\__trap();
}
}
