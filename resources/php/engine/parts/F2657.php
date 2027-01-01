<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2657 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
if (((($l3 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN)))) { goto B7; }
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l5 = 0;
$l6 = (namespace\__loadI328U($l2)) & 255;
$l7 = ((($l3 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U((($l2 + $l7) & 0xFFFFFFFF))) & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
if ((((namespace\__loadI328U($l0)) !== $l6))) { goto B23; }
if ((((namespace\__loadI328U((($l0 + $l7) & 0xFFFFFFFF))) !== $l8))) { goto B23; }
if (((((F2656::run($l0, $l3, $l2, $l3)) & 1) === 0))) { goto B23; }
$l1 = $l5;
goto B7;
B23:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B7:
return $l1;
}
}
