<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2756 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l1 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l3))) { goto B6; }
$l6 = ((namespace\__loadI328U($l1)) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) < 10))) { goto B11; }
$l2 = 1;
goto B5;
B11:
$l4 = (($l4 < 1000000000000)) ? (namespace\__add64(((\is_int($v64 = $l4 * 10) ? $v64 : namespace\__mul64($l4, 10))), ($l6 & 255))) : $l4;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B6:
$l2 = 0;
$l4 = (($l4 < 1000000000000)) ? $l4 : 1000000000000;
$l3 = ($l5 & 1) ? ((\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4))) : $l4;
B5:
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0, $l2);
}
}
