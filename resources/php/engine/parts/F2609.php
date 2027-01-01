<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2609 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l4 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
$l4 = ((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? 0 : $l4;
$l1 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l1 === 0))) === 0))) { goto B10; }
$s0 = 1;
return $s0;
B10:
if ((($l4 === 0))) { goto B7; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = (namespace\__loadI328U($l0));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l5 + 1250052) & 0xFFFFFFFF))) < 16))) { continue 1; }
break;
}
$s0 = 2;
return $s0;
B7:
namespace\f48(211057489, 14);
namespace\__trap();
}
}
