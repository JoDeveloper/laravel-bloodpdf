<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2751 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l7 = 0;
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B3; }
$l6 = (\is_int($v64 = $l4 + -8) ? $v64 : namespace\__add64($l4, -8));
if ((namespace\__ltu64(((\is_int($v64 = $l2 + -8) ? $v64 : namespace\__add64($l2, -8))), $l6))) { goto B3; }
$t2 = namespace\__loadI64((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
$l2 = ($t2 ^ 3472328296227680304) & (-1 << (((\is_int($v64 = $l6 * 56) ? $v64 : namespace\__mul64($l6, 56))) & 63));
$l7 = (((\is_int($v64 = $l2 + 434041037028460038) ? $v64 : namespace\__add64($l2, 434041037028460038))) | $l2) & -1085102592571150096;
if (((((int)(($l7 === 0))) === 0))) { goto B10; }
$t4 = namespace\__loadI64(((((((($l6 & 0xFFFFFFFF)) & 7) << (3 & 31)) & 0xFFFFFFFF) + 1288616) & 0xFFFFFFFF));
$t5 = F2640::run($l2);
$l5 = namespace\__add64(((\is_int($v64 = $t4 * $l5) ? $v64 : namespace\__mul64($t4, $l5))), $t5);
$l1 = 0;
goto B9;
B10:
$l7 = namespace\__ctz64($l7);
$l4 = (namespace\__add64(((($l7 >> 3) & 2305843009213693951)), $l6)) & 7;
if ((($l4 !== 0))) { goto B24; }
$l6 = $l7 & 56;
$l4 = $l3;
goto B23;
B24:
$t7 = namespace\__loadI64((((((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1288616) & 0xFFFFFFFF));
$l6 = $l7 & 56;
$t8 = F2640::run($l2 << (((\is_int($v64 = 0 - $l6) ? $v64 : namespace\__sub64(0, $l6))) & 63));
$l5 = namespace\__add64(((\is_int($v64 = $t7 * $l5) ? $v64 : namespace\__mul64($t7, $l5))), $t8);
$l4 = (\is_int($v64 = $l4 + $l3) ? $v64 : namespace\__add64($l4, $l3));
B23:
$l1 = (int)((((namespace\__shru64($l2, $l6)) & 255) === 30));
B9:
namespace\__storeI328($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l5);
return;
B3:
namespace\f48(1120601904, 14);
namespace\__trap();
}
}
