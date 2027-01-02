<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1423 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B2; }
$t2 = namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t3 = namespace\__loadI328U((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = (($t2 << (8 & 31)) & 0xFFFFFFFF) | $t3;
return $s0;
B3:
namespace\f48(83526851, 3);
namespace\__trap();
B2:
namespace\f48(83526851, 8);
namespace\__trap();
}
}
