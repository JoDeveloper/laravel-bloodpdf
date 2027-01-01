<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F592 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l4 = $l4 + $l5;
$l13 = 0;
$l7 = $l7 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l13))) { goto B10; }
$l13 = $l1;
goto B7;
B10:
$l5 = 0.0;
if ((($l7 === 0))) { goto B17; }
$l5 = (namespace\__loadF64((($l0 + 4294967280) & 0xFFFFFFFF))) - $l6;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B20; }
if ((($l5 != (0.0)))) { goto B17; }
B20:
$l5 = 0.0;
B17:
$t5 = namespace\__loadF64($l0);
$t6 = $l2 + $l5;
$l5 = $t5;
$l2 = $t6 + $l5;
if (((((int)(((((($l12 === $l13)) ? $l3 : (0.0)) + $l2) <= $l4))) === 0))) { goto B7; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$t8 = namespace\__loadF64((($l0 + 4294967280) & 0xFFFFFFFF));
$l6 = $l5 + $t8;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
B7:
if ((($l13 === 0))) { goto B48; }
if (($l10 & 1)) { goto B46; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B46; }
if (((($l13 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B47; }
goto B46;
B48:
if (($l10 & 1)) { goto B46; }
B47:
$l1 = -1;
goto B45;
B46:
$l12 = (((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : 1;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B45; }
$l1 = (\is_int($v64 = $l1 - $l12) ? $v64 : namespace\__sub64($l1, $l12));
if (((($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B44; }
goto B43;
B45:
$s0 = $l1;
return $s0;
B44:
$l1 = (\is_int($v64 = $l9 - $l1) ? $v64 : namespace\__sub64($l9, $l1));
if (((($l11 & 1) === 0))) { goto B77; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B43; }
$l13 = (\is_int($v64 = $l12 - $l1) ? $v64 : namespace\__sub64($l12, $l1));
$l13 = ((($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l8;
$s0 = ((($l1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? (((($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l13 : $l12) : $l8;
return $s0;
B77:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B43; }
$l13 = (\is_int($v64 = $l12 - $l1) ? $v64 : namespace\__sub64($l12, $l1));
$s0 = ((($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l12 : $l13;
return $s0;
B43:
return $l12;
}
}
