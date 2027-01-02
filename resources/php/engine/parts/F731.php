<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F731 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B8; }
$l2 = ((F737::run($l0, $l1, $l3)) + $l2) & 0xFFFFFFFF;
$l3 = $l4;
continue 1;
}
B8:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B20; }
$l5 = ($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ((namespace\__loadI328U($l5)) << (24 & 31)) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
if (((($l3 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B26; }
$l0 = (((namespace\__loadI328U((($l5 + 1) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF) | $l0;
if ((($l3 === 2))) { goto B26; }
$l0 = (((namespace\__loadI328U((($l5 + 2) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF) | $l0;
B26:
$l2 = ($l0 + $l2) & 0xFFFFFFFF;
B20:
return $l2;
}
}
