<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2771 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2))), $l4))) { goto B5; }
$l7 = 0;
if ((!((16 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B11; }
$l1 = (\is_int($v64 = $l4 + -8) ? $v64 : namespace\__add64($l4, -8));
$t3 = namespace\__loadI64((($l0 + ((((\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = namespace\__loadI64((($l3 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if ((($t3 !== $t4))) { goto B11; }
$t6 = namespace\__loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = namespace\__loadI64($l3);
if ((($t6 !== $t7))) { goto B11; }
$t9 = namespace\__loadI64($l5);
$l1 = (\is_int($v64 = $t9 + 1) ? $v64 : namespace\__add64($t9, 1));
namespace\__storeI64($l5, $l1);
if (((($l1 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B11; }
namespace\f20($l6, $l1, 0, $l4, 0);
$t11 = namespace\__loadI64($l6 + 8);
$t12 = namespace\__loadI64($l6);
$l7 = ((int)(($t11 !== 0))) | ((int)(namespace\__ltu64(($l2 << (1 & 63)), $t12)));
B11:
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B5:
F49::run(270533999);
namespace\__trap();
}
}
