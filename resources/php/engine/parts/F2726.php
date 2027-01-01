<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2726 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
$l3 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
if (((($l3 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B7; }
$l3 = (namespace\__loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l3 = ((namespace\__add64($l3, 5063812098665367110)) | (namespace\__add64($l3, -3472328296227680304))) & -9187201950435737472;
if ((($l3 === 0))) { goto B11; }
$s0 = namespace\__add64((namespace\__shru64((namespace\__ctz64($l3)), 3)), $l2);
return $s0;
B11:
$l4 = (\is_int($v64 = $l2 + 8) ? $v64 : namespace\__add64($l2, 8));
$l3 = (namespace\__loadI64((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l3 = ((namespace\__add64($l3, 5063812098665367110)) | (namespace\__add64($l3, -3472328296227680304))) & -9187201950435737472;
if ((($l3 === 0))) { goto B20; }
$s0 = namespace\__add64((namespace\__shru64((namespace\__ctz64($l3)), 3)), $l4);
return $s0;
B20:
$s0 = (F2700::run($l0, $l1, (\is_int($v64 = $l2 + 16) ? $v64 : namespace\__add64($l2, 16))));
return $s0;
B7:
if ((((7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B3; }
B4:
$s0 = (F2700::run($l0, $l1, $l2));
return $s0;
B3:
$l3 = (namespace\__loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l3 = ((namespace\__add64($l3, 5063812098665367110)) | (namespace\__add64($l3, -3472328296227680304))) & -9187201950435737472;
if ((($l3 === 0))) { goto B41; }
$s0 = namespace\__add64((namespace\__shru64((namespace\__ctz64($l3)), 3)), $l2);
return $s0;
B41:
return (F2700::run($l0, $l1, (\is_int($v64 = $l2 + 8) ? $v64 : namespace\__add64($l2, 8))));
}
}
