<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2700 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l3 = (\is_int($v64 = $l1 + -8) ? $v64 : namespace\__add64($l1, -8));
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (int)((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l4)) { goto B11; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B10; }
B11:
$l5 = ((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
if (((((((namespace\__loadI328U($l0)) + 4294967248) & 0xFFFFFFFF) & 255) <= 9))) { goto B22; }
$s0 = $l2;
return $s0;
B22:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B10:
$l5 = (namespace\__loadI64($l0));
$l5 = ((namespace\__add64($l5, 5063812098665367110)) | (namespace\__add64($l5, -3472328296227680304))) & -9187201950435737472;
if ((($l5 === 0))) { goto B8; }
$l5 = namespace\__add64((namespace\__shru64((namespace\__ctz64($l5)), 3)), $l2);
B9:
$s0 = $l5;
return $s0;
B8:
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 8) ? $v64 : namespace\__add64($l2, 8));
continue 1;
}
return $s0;
}
}
