<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1141 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l4 = ((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$l5 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B11; }
if ((($l2 === $l5))) { goto B10; }
$l6 = ($l0 + (((($l2 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l6 + 8));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ((namespace\__mul32((($l3 & 0xFFFFFFFF)), 28)) + 22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l3))) { goto B25; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l9 = ((namespace\__loadI32($l6)) + $l8) & 0xFFFFFFFF;
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l10 = (namespace\__loadI6416U($l9));
if (((($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l10 = (\is_int($v64 = $l2 + $l10) ? $v64 : namespace\__add64($l2, $l10));
$l10 = ((($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l10 : $l1;
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l4;
continue 1;
B25:
break;
}
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B11:
$s0 = $l4;
return $s0;
B10:
namespace\f48(1417849040, 18);
namespace\__trap();
}
}
