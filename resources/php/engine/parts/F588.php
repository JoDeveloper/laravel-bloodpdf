<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F588 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B7; }
$l10 = 0.0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B13; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B6; }
$l0 = ($l0 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0)) === 0))) { goto B13; }
$t5 = namespace\__loadI64($l6 + 264);
$l11 = (namespace\__loadI32($l0 + 92));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B12; }
$t9 = namespace\__loadI328U((((((namespace\__loadI32($l6 + 256)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
if (((((F798::run($l4, $t9)) & 1) === 0))) { goto B13; }
$t12 = namespace\__loadI32((($l0 + 96) & 0xFFFFFFFF));
F110::run($l9, $t12, $l7);
$t13 = namespace\__loadF64($l9);
$t14 = F582::run($l5, $t13);
$t15 = F604::run(($l0 + 8) & 0xFFFFFFFF, $l6, $l7, $l8 * (0.5));
$l10 = $t14 + $t15;
B13:
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
B12:
namespace\f48(1722318773, 19);
namespace\__trap();
B7:
namespace\f45(1722318773, 3);
namespace\__trap();
B6:
namespace\f48(1722318773, 11);
namespace\__trap();
}
}
