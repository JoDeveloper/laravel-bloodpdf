<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2571 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l7 = (int)(($l0 === 0));
if (($l7)) { goto B4; }
if ((($l1 === 0))) { goto B4; }
if ((((16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B4; }
if ((namespace\__ltu64(4294967295, (($l3 | $l1) | $l4)))) { goto B4; }
F2566::run($l6);
if ((!(($l0 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN)))) { goto B3; }
$l4 = (\is_int($v64 = $l4 * $l3) ? $v64 : namespace\__mul64($l4, $l3));
$t5 = ($l0 & 0xFFFFFFFF);
$l0 = (\is_int($v64 = $l4 + 8) ? $v64 : namespace\__add64($l4, 8));
$l7 = (F19::run($t5, (((2147483647 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 4294967295 : (($l0 & 0xFFFFFFFF))));
if ((($l7 === 0))) { goto B2; }
$t8 = namespace\__loadI64(0 + 1297832);
namespace\__storeI64(0 + 1297832, (\is_int($v64 = $t8 + $l0) ? $v64 : namespace\__add64($t8, $l0)));
namespace\__storeI64((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$s0 = $l7;
return $s0;
B4:
$l5 = (F2568::run($l3, $l4, $l5, $l6));
if (($l7)) { goto B32; }
$l3 = (\is_int($v64 = $l4 * $l3) ? $v64 : namespace\__mul64($l4, $l3));
$l3 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l2 : $l3;
$l4 = (\is_int($v64 = $l4 * $l1) ? $v64 : namespace\__mul64($l4, $l1));
$l7 = (int)(($l1 === 0));
$l4 = ($l7) ? $l3 : (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l3 : $l4);
if ((($l4 === 0))) { goto B35; }
$l8 = ($l4 & 0xFFFFFFFF);
if ((($l8 === 0))) { goto B35; }
namespace\__copy($__bloodpdfEngineM, ($l5 & 0xFFFFFFFF), ($l0 & 0xFFFFFFFF), $l8);
B35:
if (($l7)) { goto B32; }
F16::run(($l0 & 0xFFFFFFFF));
B32:
$s0 = $l5;
return $s0;
B3:
namespace\__trap();
B2:
F24::run(7, $l6);
namespace\__trap();
}
}
