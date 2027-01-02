<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2767 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = (namespace\__loadI328U($l1));
$l4 = (namespace\__loadI648U((($l3 + 1267000) & 0xFFFFFFFF)));
$l5 = 0;
$l6 = 256;
$l7 = 1;
$l8 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = $l3 & 255;
$l11 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l11))) { goto B20; }
$l3 = (namespace\__loadI328U($l9));
$l12 = (namespace\__loadI648U((($l3 + 1267000) & 0xFFFFFFFF)));
if (((($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B19; }
$l3 = ((int)(($l3 !== $l10))) & ((int)((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))));
$l8 = ($l3) ? $l11 : $l8;
$l6 = ($l3) ? $l12 : $l6;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
B20:
namespace\__storeI64($l0, $l5);
namespace\__storeI64($l0 + 8, (($l8 === $l2)) ? ((\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1))) : $l8);
return;
B19:
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l6 = $l4;
$l8 = $l5;
$l4 = $l12;
$l5 = $l11;
continue 1;
}
}
}
