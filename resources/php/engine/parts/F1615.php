<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1615 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
if ((((128 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B12; }
$l7 = (namespace\__loadI32($l6));
if ((($l7 === 0))) { goto B12; }
$l8 = (namespace\__loadI64($l0 + 152));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B22; }
$l9 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l10 = (namespace\__loadI32($l0 + 144));
$l11 = (namespace\__loadI32((((($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
$l12 = ($l4 & 0xFFFFFFFF);
$l13 = ($l12 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l11;
if ((($l2 === 4294967295))) { goto B12; }
if ((($l7 === 0))) { goto B12; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B21; }
$l14 = ($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l14 + 8));
if ((((namespace\__loadI328U($l14 + 26)) !== 1))) { continue 1; }
namespace\__storeI32($l6, ($l7 + 4294967295) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l3 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B20; }
$t15 = namespace\__loadI32($l3);
if (((((F1604::run($l0, $l1, $l2, ($t15 + $l13) & 0xFFFFFFFF, $l5, $l6)) & 1) === 0))) { goto B55; }
if ((($l9 !== $l15))) { goto B60; }
$s0 = 1;
return $s0;
B60:
$t19 = namespace\__loadI64($l3 + 32);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B19; }
$l14 = 1;
$t22 = namespace\__loadI328U((((namespace\__loadI32($l3 + 24)) + $l12) & 0xFFFFFFFF));
if (((F1611::run($l0, $l1, $l2, $t22, $l3, $l9, $l5, $l6)) & 1)) { goto B11; }
B55:
$l14 = 1;
if (((F1615::run($l0, $l1, $l2, $l3, $l4, $l5, $l6)) & 1)) { goto B11; }
$l7 = (namespace\__loadI32($l6));
continue 1;
}
B22:
namespace\f48(1597168157, 13);
namespace\__trap();
B21:
namespace\f48(1597168157, 30);
namespace\__trap();
B20:
namespace\f48(1597168157, 55);
namespace\__trap();
B19:
namespace\f48(1597168157, 80);
namespace\__trap();
B12:
$l14 = 0;
B11:
return $l14;
}
}
