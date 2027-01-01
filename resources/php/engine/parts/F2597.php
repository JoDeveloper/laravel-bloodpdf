<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2597 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B2; }
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2; }
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l4 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l2))) { goto B12; }
if ((((namespace\__loadI328U($l0)) !== $l4))) { goto B11; }
$l3 = $l2;
B12:
$s0 = $l3;
return $s0;
B11:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B2:
F49::run(2135471510);
namespace\__trap();
}
}
