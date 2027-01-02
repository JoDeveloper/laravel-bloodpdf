<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2283 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B9; }
$l4 = (($l2 >> 13) & 2251799813685247);
$t1 = namespace\__loadI64($l1 + 32);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = $l2 & 8191;
$l6 = (\is_int($v64 = 8192 - $l5) ? $v64 : namespace\__sub64(8192, $l5));
$l7 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l6 : $l7;
$l8 = ((namespace\__loadI32($l1 + 24)) + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l8 + 8));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l6 + $l5) ? $v64 : namespace\__add64($l6, $l5)))))) { goto B7; }
$t6 = namespace\__loadI32($l8);
F1698::run($l0, (($l4 === 0)) ? 1299584 : (($t6 + (((($l5 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
$l2 = (\is_int($v64 = $l6 + $l2) ? $v64 : namespace\__add64($l6, $l2));
continue 1;
}
B9:
return;
B8:
namespace\f48(131740957, 23);
namespace\__trap();
B7:
namespace\f48(131740957, 22);
namespace\__trap();
}
}
