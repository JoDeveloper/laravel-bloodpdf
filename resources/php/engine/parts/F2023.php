<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2023 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B10; }
$l3 = ($l0 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64((($l3 + 32) & 0xFFFFFFFF)));
$l4 = 0;
$l5 = 0;
$l6 = ($l3 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B19; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l6)) + $l5) & 0xFFFFFFFF)));
$l7 = $l3;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
if ((((namespace\__loadI328U((((($l0 + ((($l3 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF))) === 0))) { goto B31; }
$l3 = 0;
$l7 = 1;
goto B30;
B31:
$t8 = F2023::run($l0, $l1, $l7);
$l7 = (\is_int($v64 = $t8 + 1) ? $v64 : namespace\__add64($t8, 1));
$l3 = (int)(($l7 === 0));
B30:
if (($l3 & 1)) { goto B8; }
$l7 = (\is_int($v64 = $l4 + $l7) ? $v64 : namespace\__add64($l4, $l7));
if (((($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B7; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l4 = $l7;
continue 1;
}
B19:
$s0 = $l4;
return $s0;
B10:
namespace\f48(574169100, 9);
namespace\__trap();
B9:
namespace\f48(574169100, 25);
namespace\__trap();
B8:
namespace\f45(574169100, 22);
namespace\__trap();
B7:
namespace\f45(574169100, 20);
namespace\__trap();
}
}
