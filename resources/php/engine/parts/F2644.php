<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2644 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$t0 = ((($l4 & 0xFFFFFFFF)) + 4294967294) & 0xFFFFFFFF;
if ($t0 === 0) { goto B6; } elseif ($t0 === 1) { goto B4; } elseif ($t0 === 2) { goto B5; } else { goto B4; }
B6:
$l4 = (namespace\__loadI64($l0 + 8));
if (((($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B3; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2))), $l1))) { goto B3; }
$t4 = namespace\__loadI32($l0);
$t5 = namespace\__loadI3216U($l2);
namespace\__storeI3216((($t4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t5);
return;
B5:
if ((!((3 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2; }
$l4 = (namespace\__loadI64($l0 + 8));
if (((($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B1; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 + -4) ? $v64 : namespace\__add64($l4, -4))), $l1))) { goto B1; }
$t10 = namespace\__loadI32($l0);
$t11 = namespace\__loadI32($l2);
namespace\__storeI32((($t10 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t11);
return;
B4:
$t12 = namespace\__loadI32($l0);
$t13 = namespace\__loadI64($l0 + 8);
F2599::run($t12, $t13, $l1, $l2, $l3, 0, $l4);
return;
B3:
namespace\f48(449186426, 4);
namespace\__trap();
B2:
namespace\f48(449186426, 17);
namespace\__trap();
B1:
namespace\f48(449186426, 14);
namespace\__trap();
}
}
