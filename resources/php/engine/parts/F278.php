<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F278 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__zero24($l8 + 72);
if ((($l3 === 0))) { goto B22; }
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B22; }
if ((!namespace\__ltu64($l4, ((\is_int($v64 = $l3 + 10) ? $v64 : namespace\__add64($l3, 10)))))) { goto B21; }
B22:
namespace\__zero24($l0);
goto B20;
B21:
$l9 = (namespace\f256($l1, $l2, (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4))));
$l10 = (namespace\f256($l1, $l2, (\is_int($v64 = $l3 + 6) ? $v64 : namespace\__add64($l3, 6))));
$l11 = namespace\__add64($l3, ($l9 & 65535));
$l12 = (\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B41; }
$l13 = namespace\__add64($l3, ($l10 & 65535));
$l14 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B41; }
$l3 = 0;
$l15 = (namespace\f256($l1, $l2, $l11));
$l16 = $l15 & 65535;
if ((namespace\__ltu64($l4, (namespace\__add64(((\is_int($v64 = $l16 * 6) ? $v64 : namespace\__mul64($l16, 6))), $l12))))) { goto B51; }
$l3 = (\is_int($v64 = $l11 + 6) ? $v64 : namespace\__add64($l11, 6));
$l12 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B60; }
$l9 = (F255::run($l1, $l2, (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4))));
$t11 = namespace\f256($l1, $l2, $l3);
$l18 = namespace\__add64($l11, ($t11 & 65535));
$l10 = (int)(($l9 === $l5));
$l17 = ($l10) ? $l18 : $l17;
$l12 = ($l10) ? $l12 : ((($l9 !== 1145457748)) ? $l12 : $l18);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l3 = (\is_int($v64 = $l3 + 6) ? $v64 : namespace\__add64($l3, 6));
continue 1;
}
B60:
$l3 = (($l17 === 0)) ? $l12 : $l17;
B51:
$l10 = (namespace\f256($l1, $l2, $l13));
$l16 = $l10 & 65535;
if ((!namespace\__ltu64($l4, (namespace\__add64(((\is_int($v64 = $l16 * 6) ? $v64 : namespace\__mul64($l16, 6))), $l14))))) { goto B79; }
namespace\__zero24($l0);
goto B20;
B79:
namespace\__zero24($l8 + 48);
if ((($l3 === 0))) { goto B95; }
if ((!namespace\__ltu64($l4, ((\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)))))) { goto B94; }
B95:
if (($l15 & 65535)) { goto B93; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l3))) { goto B93; }
namespace\__storeI6416((namespace\f74(($l8 + 48) & 0xFFFFFFFF, 2, 1708200981)), $l3);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B94:
$l9 = (namespace\f256($l1, $l2, $l3));
if (((($l9 & 65535) === 0))) { goto B93; }
$l16 = namespace\__add64($l3, ($l9 & 65535));
$l3 = (\is_int($v64 = $l16 + 6) ? $v64 : namespace\__add64($l16, 6));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B93; }
$l16 = (namespace\f256($l1, $l2, (\is_int($v64 = $l16 + 4) ? $v64 : namespace\__add64($l16, 4)))) & 65535;
if ((namespace\__ltu64($l4, (namespace\__add64(($l16 << (1 & 63)), $l3))))) { goto B93; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B93; }
$l9 = (namespace\f256($l1, $l2, $l3));
namespace\__storeI3216((namespace\f74(($l8 + 48) & 0xFFFFFFFF, 2, 1708200981)), $l9);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
continue 1;
}
B93:
$l18 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l11 = (\is_int($v64 = $l13 + 6) ? $v64 : namespace\__add64($l13, 6));
$l7 = (\is_int($v64 = $l13 + 4) ? $v64 : namespace\__add64($l13, 4));
$l12 = 0;
$l19 = (namespace\__loadI32($l8 + 48));
$l17 = (namespace\__loadI64($l8 + 56));
$l20 = $l10 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l17))) { goto B148; }
$l9 = ($l12 & 0xFFFFFFFF);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l9 = (namespace\__loadI3216U((($l19 + (($l9 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l9 >= $l20))) { continue 1; }
$l16 = (\is_int($v64 = $l9 * 6) ? $v64 : namespace\__mul64($l9, 6));
$l15 = (F255::run($l1, $l2, (\is_int($v64 = $l16 + $l14) ? $v64 : namespace\__add64($l16, $l14))));
$l3 = $l18;
$l9 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ($l9 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if ((($l3 === 0))) { continue 2; }
$l5 = (namespace\__loadI32($l9));
$l9 = $l10;
if ((($l15 !== $l5))) { continue 1; }
break;
}
$l16 = (namespace\f256($l1, $l2, (\is_int($v64 = $l11 + $l16) ? $v64 : namespace\__add64($l11, $l16)))) & 65535;
$l3 = (\is_int($v64 = $l7 + $l16) ? $v64 : namespace\__add64($l7, $l16));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { continue 1; }
$l16 = (namespace\f256($l1, $l2, (\is_int($v64 = $l14 + $l16) ? $v64 : namespace\__add64($l14, $l16)))) & 65535;
if ((namespace\__ltu64($l4, (namespace\__add64(($l16 << (1 & 63)), $l3))))) { continue 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { continue 2; }
$l9 = (namespace\f256($l1, $l2, $l3));
namespace\__storeI3216((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 2, 1708200981)), $l9);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
continue 1;
}
break;
}
B148:
if ((((namespace\__loadI64($l8 + 64)) === 0))) { goto B201; }
namespace\f85($l19);
B201:
$l16 = (namespace\__loadI64($l8 + 80));
if (((($l16 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B207; }
namespace\f78($l8, 0, 0, 0, 8, $l16, 0, 1708200981);
namespace\__storeI64($l8 + 32, 0);
namespace\__storeI32($l8 + 28, 0);
namespace\__storeI64($l8 + 40, (namespace\__loadI64($l8 + 16)));
namespace\__storeI6432($l8 + 24, (namespace\__loadI64($l8)));
$l3 = $l16;
$l1 = (namespace\__loadI32($l8 + 72));
$l9 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B223; }
$l2 = (namespace\__loadI6416U($l9));
namespace\__storeI64((namespace\f74(($l8 + 24) & 0xFFFFFFFF, 8, 1708200981)), $l2);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B223:
$l15 = (namespace\__loadI32($l8 + 24));
$l2 = (namespace\__loadI64($l8 + 32));
F273::run($l15, $l2);
if ((($l2 === 0))) { goto B40; }
namespace\__storeI6416($l1, (namespace\__loadI64($l15)));
$l12 = 1;
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l15 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l19 = ($l1 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l19 + 4294967294) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l3))) { goto B253; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l10 = (namespace\__loadI3216U($l9));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t59 = namespace\__loadI3216U($l5);
if ((($l10 === $t59))) { continue 1; }
break;
}
if ((($l12 === $l16))) { goto B39; }
namespace\__storeI3216($l19, $l10);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
B253:
break;
}
if ((((namespace\__loadI64($l8 + 40)) === 0))) { goto B275; }
namespace\f85($l15);
B275:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B207; }
namespace\__storeI64($l8 + 80, $l12);
B207:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l8 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l8 + 80)));
namespace\__storeI64($l0, (namespace\__loadI64($l8 + 72)));
goto B20;
B41:
namespace\__zero24($l0);
goto B20;
B40:
namespace\f48(854100490, 356);
namespace\__trap();
B39:
namespace\f48(854100490, 380);
namespace\__trap();
B20:
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
}
}
