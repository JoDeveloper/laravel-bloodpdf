<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2618 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$l6 = ((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
$l7 = $l6 & 255;
if ((($l7 > 9))) { goto B9; }
if (($l7)) { goto B18; }
$l8 = 0;
$l5 = 0;
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if (((F2615::run($l0, $l1, $l9)) & 1)) { goto B17; }
goto B9;
B18:
namespace\__storeI64($l4 + 8, $l6 & 255);
$l9 = (F2612::run($l0, $l1, $l2, ($l4 + 8) & 0xFFFFFFFF));
if ((($l9 !== ((\is_int($v64 = $l2 + 19) ? $v64 : namespace\__add64($l2, 19)))))) { goto B30; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B30; }
$l7 = ((namespace\__loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l7 & 255) > 9))) { goto B30; }
$l2 = (namespace\__loadI64($l4 + 8));
$l8 = $l7 & 255;
if ((namespace\__ltu64((namespace\__divu64(($l8 ^ -1), 10)), $l2))) { goto B9; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if (((((F2615::run($l0, $l1, $l9)) & 1) === 0))) { goto B9; }
$l8 = namespace\__add64(((\is_int($v64 = $l2 * 10) ? $v64 : namespace\__mul64($l2, 10))), $l8);
goto B17;
B30:
$l8 = (namespace\__loadI64($l4 + 8));
if (((((F2615::run($l0, $l1, $l9)) & 1) === 0))) { goto B9; }
B17:
namespace\__storeI64($l3, $l8);
$l5 = $l9;
B9:
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
}
}
