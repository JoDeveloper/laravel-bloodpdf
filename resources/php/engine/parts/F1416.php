<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1416 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B7; }
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B6; }
$l4 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B5; }
$l5 = (\is_int($v64 = $l2 + 3) ? $v64 : namespace\__add64($l2, 3));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B4; }
$t4 = namespace\__loadI328U((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = namespace\__loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = namespace\__loadI328U((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = (((($t4 << (16 & 31)) & 0xFFFFFFFF) | (($t5 << (24 & 31)) & 0xFFFFFFFF)) | (($t6 << (8 & 31)) & 0xFFFFFFFF)) | $t7;
return $s0;
B7:
namespace\f48(1166255171, 5);
namespace\__trap();
B6:
namespace\f48(1166255171, 11);
namespace\__trap();
B5:
namespace\f48(1166255171, 19);
namespace\__trap();
B4:
namespace\f48(1166255171, 26);
namespace\__trap();
}
}
