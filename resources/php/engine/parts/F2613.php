<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2613 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
if ((namespace\__ltu64(((\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3))), 8))) { goto B11; }
$l6 = 0;
$l7 = (namespace\__loadI64((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) ^ 3472328296227680304;
$l8 = namespace\__ctz64(((((\is_int($v64 = $l7 + 434041037028460038) ? $v64 : namespace\__add64($l7, 434041037028460038))) | $l7) & -1085102592571150096));
if (((($l8 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B9; }
$l9 = 0;
$l10 = (($l8 >> 3) & 2305843009213693951);
if ((namespace\__ltu64(19, ((\is_int($v64 = $l10 + $l4) ? $v64 : namespace\__add64($l10, $l4)))))) { goto B8; }
$t5 = namespace\__loadI64((((((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1266744) & 0xFFFFFFFF));
$t6 = F2637::run($l7 << ((namespace\__sub64(0, ($l8 & 56))) & 63));
$l9 = namespace\__add64(((\is_int($v64 = $t5 * $l5) ? $v64 : namespace\__mul64($t5, $l5))), $t6);
if ((!(($l8 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B29; }
$l6 = $l10;
goto B8;
B29:
$l6 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
goto B10;
B11:
$l9 = $l5;
$l6 = $l3;
B10:
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l2;
$l4 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
$l1 = ($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l6))) { goto B47; }
$l11 = ((namespace\__loadI328U($l1)) + 4294967248) & 0xFFFFFFFF;
if (((($l11 & 255) <= 9))) { goto B46; }
$l2 = $l6;
B47:
$l6 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
goto B8;
B46:
if ((!namespace\__ltu64(18, ((\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6)))))) { goto B59; }
$l6 = 0;
goto B9;
B59:
$l9 = namespace\__add64(((\is_int($v64 = $l9 * 10) ? $v64 : namespace\__mul64($l9, 10))), ($l11 & 255));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B9:
$l9 = 0;
B8:
namespace\__storeI64($l0, $l6);
namespace\__storeI64($l0 + 8, $l9);
}
}
