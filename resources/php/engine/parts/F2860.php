<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2860 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (\is_int($v64 = $l2 + -8) ? $v64 : namespace\__add64($l2, -8));
$l8 = (\is_int($v64 = $l4 + -8) ? $v64 : namespace\__add64($l4, -8));
$l9 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B15; }
if ((((99999999999 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B13; }
if (((($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B13; }
$l10 = (namespace\__loadI64($l9));
$l11 = $l10 ^ 3472328296227680304;
$l12 = (((\is_int($v64 = $l11 + 434041037028460038) ? $v64 : namespace\__add64($l11, 434041037028460038))) | $l11) & -1085102592571150096;
if ((($l12 !== 0))) { goto B26; }
$l12 = 0;
if ((($l5 !== 0))) { goto B35; }
if ((($l10 === 3472328296227680304))) { goto B34; }
B35:
$l12 = namespace\__add64((F2746::run($l11)), ((\is_int($v64 = $l5 * 100000000) ? $v64 : namespace\__mul64($l5, 100000000))));
B34:
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
$l5 = $l12;
continue 1;
B26:
break;
}
$l10 = namespace\__ctz64($l12);
$l12 = (($l10 >> 3) & 2305843009213693951);
if (((((int)(($l12 === 0))) === 0))) { goto B52; }
$l10 = 0;
goto B51;
B52:
$t10 = namespace\__loadI64((((((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1288808) & 0xFFFFFFFF));
$l10 = $l10 & 56;
$t11 = F2746::run($l11 << (((\is_int($v64 = 64 - $l10) ? $v64 : namespace\__sub64(64, $l10))) & 63));
$l5 = namespace\__add64(((\is_int($v64 = $t10 * $l5) ? $v64 : namespace\__mul64($t10, $l5))), $t11);
$l3 = (\is_int($v64 = $l12 + $l3) ? $v64 : namespace\__add64($l12, $l3));
B51:
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 24, (int)((((namespace\__shru64($l11, $l10)) & 255) === 30)));
goto B14;
B15:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B72; }
$l11 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
if ((!(($l11 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B75; }
$t14 = namespace\__loadI64((((((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1277784) & 0xFFFFFFFF));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B75; }
F2858::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 24, (namespace\__loadI328U($l6 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 8)));
goto B14;
B75:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B96; }
$l3 = $l4;
$l9 = 0;
goto B92;
B96:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B12; }
$l13 = (namespace\__loadI328U($l9));
$l1 = ($l13 + 4294967248) & 0xFFFFFFFF;
if (((($l1 & 255) > 9))) { goto B93; }
if ((!namespace\__ltu64($l5, 1000000000000000000))) { goto B110; }
$l5 = namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), ($l1 & 255));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
B110:
break;
}
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI328($l0, 1);
goto B14;
B93:
$l9 = (int)((($l13 & 255) === 46));
B92:
namespace\__storeI328($l0 + 24, $l9);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI328($l0, 0);
goto B14;
B72:
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI328($l0, 0);
B14:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return;
B13:
namespace\f48(265761589, 20);
namespace\__trap();
B12:
namespace\f48(265761589, 156);
namespace\__trap();
}
}
