<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1196 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l1 = (namespace\__loadI32($l0 + 3448));
$l2 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l1 = (((($l1 * 920) & 0xFFFFFFFF)) + 1520) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l0 + 2872));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
$t4 = namespace\__loadI64((((namespace\__loadI32($l0 + 2864)) + $l1) & 0xFFFFFFFF));
$l5 = (\is_int($v64 = $l4 + $t4) ? $v64 : namespace\__add64($l4, $t4));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l1 = ($l1 + 920) & 0xFFFFFFFF;
$l4 = $l5;
continue 1;
}
B11:
$s0 = $l4;
return $s0;
B10:
namespace\f45(1278307457, 14);
namespace\__trap();
}
}
