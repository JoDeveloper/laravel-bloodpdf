<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F101 {
public static function run($l0) {
$l2 = 0;
$l3 = 0;
$l1 = 16777217;
if (((namespace\__loadI328U($l0 + 865)))) { goto B5; }
$l1 = (namespace\__loadI64($l0 + 832));
$l2 = (namespace\__loadI64((($l0 + 696) & 0xFFFFFFFF)));
$l3 = (\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2));
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B4; }
$l1 = ((($l3 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN))) ? $l2 : 16777217;
B5:
$s0 = $l1;
return $s0;
B4:
namespace\f45(491288641, 6);
namespace\__trap();
}
}
