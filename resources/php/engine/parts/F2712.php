<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2712 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
$l5 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
$l1 = ((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l4))) { goto B14; }
$l4 = $l5;
goto B11;
B14:
if ((($l1 === $l4))) { goto B10; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = $l6 & 24;
$l8 = (namespace\__loadI328U($l0));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
if ((($l8 === (($l3 >> ($l7 & 31)) & 255)))) { continue 1; }
break;
}
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
B11:
$s0 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
return $s0;
B10:
namespace\f48(1385837523, 11);
namespace\__trap();
}
}
