<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2754 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (\is_int($v64 = $l1 + 342) ? $v64 : namespace\__add64($l1, 342));
if (((($l3 ^ \PHP_INT_MIN) < (651 ^ \PHP_INT_MIN)))) { goto B8; }
$l0 = (($l1 < -342)) ? 0 : 9218868437227405312;
goto B7;
B8:
$t1 = namespace\__loadI64((((((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1283008) & 0xFFFFFFFF));
$l4 = namespace\__clz64($l0);
$l0 = $l0 << ($l4 & 63);
namespace\f20($l2, $t1, 0, $l0, 0);
$l5 = (namespace\__loadI64($l2));
$l6 = (namespace\__loadI64($l2 + 8));
if (((($l6 & 511) !== 511))) { goto B21; }
$l0 = (F2734::run($l0, $l3));
$l5 = (\is_int($v64 = $l0 + $l5) ? $v64 : namespace\__add64($l0, $l5));
$l6 = namespace\__add64((((int)((($l5 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))))), $l6);
$l0 = -1;
if ((($l5 !== -1))) { goto B21; }
$l5 = -1;
if (((($l6 & 511) === 511))) { goto B7; }
B21:
$l0 = -1;
$t8 = namespace\__sub64(((namespace\__add64(((\is_int($v64 = $l1 * 217706) ? $v64 : namespace\__mul64($l1, 217706))), 71106560)) >> (16 & 63)), $l4);
$l1 = (($l6 >> 63) & 1);
$l3 = (\is_int($v64 = $t8 + $l1) ? $v64 : namespace\__add64($t8, $l1));
if ((((2045 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = namespace\__shru64($l6, ((\is_int($v64 = $l1 + 9) ? $v64 : namespace\__add64($l1, 9))));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B44; }
if (((($l4 & 3) !== 1))) { goto B44; }
$l0 = -1;
if (((((namespace\__add64((512 << ($l1 & 63)), -1)) & $l6) === 0))) { goto B7; }
B44:
$l0 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))), 1)), ($l3 << (52 & 63)));
B7:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}
}
