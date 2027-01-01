<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2711 {
public static function run($l0, $l1, $l2) {
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B1; }
if (((((int)(($l2 === 0))) === 0))) { goto B4; }
$s0 = 0;
return $s0;
B4:
$l1 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((((namespace\__loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF))) > 191))) { goto B10; }
$l1 = 1;
if ((($l2 === 1))) { goto B10; }
$l1 = (\is_int($v64 = $l2 + -2) ? $v64 : namespace\__add64($l2, -2));
if ((((namespace\__loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF))) > 223))) { goto B10; }
$l1 = 2;
if ((!((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B10; }
$l1 = (\is_int($v64 = $l2 + -3) ? $v64 : namespace\__add64($l2, -3));
$l1 = (((namespace\__loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF))) > 239)) ? $l1 : $l2;
B10:
$s0 = $l1;
return $s0;
B1:
F49::run(35134629);
namespace\__trap();
}
}
