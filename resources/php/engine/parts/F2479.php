<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2479 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l6 = 0;
$l4 = 0;
$l5 = (\is_int($v64 = $l2 + 6) ? $v64 : namespace\__add64($l2, 6));
if (((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
if (((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
if (((((((namespace\f257($l0, $l1, $l2)) + 4294967292) & 0xFFFFFFFF) & 65535) < 65533))) { goto B3; }
$l6 = (F262::run($l0, $l1, (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2))));
$l4 = ((((F262::run($l0, $l1, (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4)))) & 65535) << (32 & 63)) | (($l6 & 65535) << (16 & 63))) | 1;
B3:
return $l4;
}
}
