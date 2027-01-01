<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2386 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l4 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l4 === 0))) { goto B12; }
$l5 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B11; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B10; }
$l1 = ((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l6 = ($l0 + (namespace\__mul32((($l1 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t3 = namespace\__loadF64($l6);
$l7 = ($l0 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l7));
$l9 = $t3 - $l8;
$l10 = 0.0;
$l3 = ($l3 & 1) ? 16 : 8;
$l11 = (namespace\__loadF64((($l7 + $l3) & 0xFFFFFFFF)));
$l12 = 0.0;
$l0 = ($l0 + (namespace\__mul32((((namespace\__sub64($l2, (((int)(($l2 !== 0)))))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t6 = namespace\__loadF64($l0);
$l8 = $l8 - $t6;
if ((($l8 == (0.0)))) { goto B33; }
$t8 = namespace\__loadF64((($l0 + $l3) & 0xFFFFFFFF));
$l12 = namespace\__fdiv(($l11 - $t8), $l8);
B33:
if ((($l9 == (0.0)))) { goto B42; }
$l10 = namespace\__fdiv(((namespace\__loadF64((($l6 + $l3) & 0xFFFFFFFF))) - $l11), $l9);
B42:
if ((($l2 !== 0))) { goto B48; }
$l9 = $l10;
goto B9;
B48:
if ((($l2 !== $l1))) { goto B54; }
$s0 = $l12;
return $s0;
B54:
$l9 = 0.0;
if (((($l12 * $l10) <= (0.0)))) { goto B9; }
$s0 = namespace\__fdiv((($l12 + $l12) * $l10), ($l12 + $l10));
return $s0;
B12:
namespace\f45(1173522097, 11);
namespace\__trap();
B11:
namespace\f45(1173522097, 14);
namespace\__trap();
B10:
namespace\f48(1173522097, 20);
namespace\__trap();
B9:
return $l9;
}
}
