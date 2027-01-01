<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2606 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = ((namespace\__loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l5 & 255) > 9))) { goto B8; }
$t3 = namespace\__loadI64($l3);
$l6 = namespace\__add64(((\is_int($v64 = $t3 * 10) ? $v64 : namespace\__mul64($t3, 10))), ($l5 & 255));
namespace\__storeI64($l3, $l6);
$l4 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = ((namespace\__loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l5 & 255) > 9))) { goto B8; }
$l6 = namespace\__add64(((\is_int($v64 = $l6 * 10) ? $v64 : namespace\__mul64($l6, 10))), ($l5 & 255));
namespace\__storeI64($l3, $l6);
$l4 = (\is_int($v64 = $l2 + 3) ? $v64 : namespace\__add64($l2, 3));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
if (((((((namespace\__loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B8; }
$l7 = (\is_int($v64 = $l2 + 12) ? $v64 : namespace\__add64($l2, 12));
$l8 = (\is_int($v64 = $l1 + -8) ? $v64 : namespace\__add64($l1, -8));
$l0 = ((((($l2 & 0xFFFFFFFF)) + $l0) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B40; }
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B40; }
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B39; }
B40:
$l2 = (\is_int($v64 = $l2 + 19) ? $v64 : namespace\__add64($l2, 19));
$l1 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l1 : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = ((namespace\__loadI328U($l0)) + 4294967248) & 0xFFFFFFFF;
if (((($l5 & 255) > 9))) { goto B8; }
$l6 = namespace\__add64(((\is_int($v64 = $l6 * 10) ? $v64 : namespace\__mul64($l6, 10))), ($l5 & 255));
namespace\__storeI64($l3, $l6);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B39:
$l9 = (namespace\__loadI64($l0)) ^ 3472328296227680304;
$l10 = (((\is_int($v64 = $l9 + 434041037028460038) ? $v64 : namespace\__add64($l9, 434041037028460038))) | $l9) & -1085102592571150096;
if ((($l10 === 0))) { goto B65; }
$l1 = namespace\__ctz64($l10);
if (((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B8; }
$l2 = (($l1 >> 3) & 2305843009213693951);
$t19 = namespace\__loadI64((((((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1266360) & 0xFFFFFFFF));
$t20 = F2631::run($l9 << ((namespace\__sub64(64, ($l1 & 56))) & 63));
namespace\__storeI64($l3, namespace\__add64(((\is_int($v64 = $t19 * $l6) ? $v64 : namespace\__mul64($t19, $l6))), $t20));
$l4 = (\is_int($v64 = $l2 + $l4) ? $v64 : namespace\__add64($l2, $l4));
goto B8;
B65:
$t21 = F2631::run($l9);
$l6 = namespace\__add64(((\is_int($v64 = $l6 * 100000000) ? $v64 : namespace\__mul64($l6, 100000000))), $t21);
namespace\__storeI64($l3, $l6);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 8) ? $v64 : namespace\__add64($l4, 8));
continue 1;
}
B8:
return $l4;
}
}
