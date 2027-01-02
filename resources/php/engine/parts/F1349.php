<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1349 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((($l1 === $l2))) { goto B9; }
if (((($l1 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B12; }
$l2 = (\is_int($v64 = $l1 + -3) ? $v64 : namespace\__add64($l1, -3));
$l5 = (namespace\__loadI64($l0 + 16));
$t3 = namespace\__loadI64($l0 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
if ((!namespace\__ltu64($l2, (($l6) ? (((($l5 >> 56) & 255)) & 31) : $t3)))) { goto B8; }
$t5 = namespace\__loadI32($l0);
if ((((namespace\__loadI328U((((($l6) ? $l0 : $t5) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 226))) { goto B12; }
F155::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l2);
$l6 = (namespace\__loadI32($l3 + 16));
if ((($l6 === 8212))) { goto B9; }
if ((($l6 === 8288))) { goto B9; }
B12:
$l2 = (\is_int($v64 = $l1 + 3) ? $v64 : namespace\__add64($l1, 3));
if (((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = 1;
$l1 = (namespace\__loadI64($l0 + 16));
$t13 = namespace\__loadI64($l0 + 8);
if ((!namespace\__ltu64($l2, ((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t13)))) { goto B9; }
F155::run($l3, $l0, $l2);
$l4 = (int)(((namespace\__loadI32($l3)) !== 8288));
B9:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B8:
namespace\f48(589654777, 14);
namespace\__trap();
B7:
namespace\f45(589654777, 41);
namespace\__trap();
}
}
