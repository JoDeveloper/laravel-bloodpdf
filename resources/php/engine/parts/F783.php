<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F783 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l1;
$l1 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l2))) { goto B9; }
if ((($l4 === $l2))) { goto B8; }
if ((((namespace\__loadI328U($l0)) === 0))) { goto B7; }
$l1 = $l2;
B9:
$s0 = $l1;
return $s0;
B8:
namespace\f48(1240266388, 10);
namespace\__trap();
B7:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
return $s0;
}
}
