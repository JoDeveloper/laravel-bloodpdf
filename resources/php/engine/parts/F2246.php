<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2246 {
public static function run($l0, $l1) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = (namespace\__loadI64(0 + 1297504));
if ((($l2 === -1))) { goto B4; }
$l3 = 0;
if (((((int)((($l1 & ((\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1)))) === 0))) === 0))) { goto B11; }
$l4 = (namespace\__loadI64(0 + 1297512));
$l5 = namespace\__add64(((\is_int($v64 = $l0 + $l1) ? $v64 : namespace\__add64($l0, $l1))), 8);
$l0 = (F2579::run($l5));
if ((($l0 === 0))) { goto B11; }
namespace\__storeI64(0 + 1297512, (\is_int($v64 = $l5 + $l4) ? $v64 : namespace\__add64($l5, $l4)));
namespace\__storeI64(0 + 1297504, (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1)));
$l3 = (namespace\__add64(((\is_int($v64 = $l0 + $l1) ? $v64 : namespace\__add64($l0, $l1))), 7)) & ((\is_int($v64 = 0 - $l1) ? $v64 : namespace\__sub64(0, $l1)));
$l1 = (\is_int($v64 = $l3 + -8) ? $v64 : namespace\__add64($l3, -8));
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B10; }
namespace\__storeI64((($l1 & 0xFFFFFFFF)), $l0);
B11:
$s0 = $l3;
return $s0;
B10:
namespace\f45(1655168434, 92);
namespace\__trap();
B4:
F24::run(11, 0);
namespace\__trap();
}
}
