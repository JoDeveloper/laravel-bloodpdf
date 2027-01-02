<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F588 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l6 = (namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF)));
if ((((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B31; }
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI6432($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, 0);
namespace\__storeI328($l0, 1);
return;
B31:
$l7 = (\is_int($v64 = $l6 + 4294967294) ? $v64 : namespace\__add64($l6, 4294967294));
$l8 = (\is_int($v64 = $l6 + -2) ? $v64 : namespace\__add64($l6, -2));
$l9 = ($l5 & 0xFFFFFFFF);
$l10 = $l9 >> (25 & 31);
$l11 = (namespace\__loadI32($l1));
$l12 = 0;
$l13 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l5 & $l8;
$l15 = $l14 << (3 & 63);
$l16 = ($l11 + ((((($l7 & $l14) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l16));
$l18 = (namespace\__loadI328U($l16 + 1));
$l19 = (namespace\__loadI328U($l16 + 2));
$l20 = (namespace\__loadI328U($l16 + 3));
$l21 = (namespace\__loadI328U($l16 + 4));
$l22 = (namespace\__loadI328U($l16 + 5));
$l23 = (namespace\__loadI328U($l16 + 6));
$l24 = (namespace\__loadI328U($l16 + 7));
$l25 = (namespace\__loadI328U($l16 + 8));
$l26 = (namespace\__loadI328U($l16 + 9));
$l27 = (namespace\__loadI328U($l16 + 10));
$l28 = (namespace\__loadI328U($l16 + 11));
$l29 = (namespace\__loadI328U($l16 + 12));
$l30 = (namespace\__loadI328U($l16 + 13));
$l31 = (namespace\__loadI328U($l16 + 14));
$l32 = (namespace\__loadI328U($l16 + 15));
$l16 = (namespace\f584((0 - ((int)(($l17 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l10)))) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B94; }
$l5 = namespace\__add64($l15, ((namespace\__ctz32($l16))));
$t21 = namespace\__loadI64($l1 + 32);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B93; }
$t23 = namespace\__loadI64($l1 + 56);
$t24 = namespace\__loadI32($l1 + 24);
$l33 = ($l5 & 0xFFFFFFFF);
$l34 = (namespace\__loadI32((($t24 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l5 = $l34;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B53; }
$t27 = namespace\__loadI32($l1 + 48);
$l35 = ($l34 << (2 & 31)) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($t27 + $l35) & 0xFFFFFFFF))) !== $l9))) { goto B111; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B52; }
if ((((namespace\__loadI32((($l2 + $l35) & 0xFFFFFFFF))) !== $l4))) { goto B111; }
namespace\__storeI32($l0 + 12, $l34);
namespace\__storeI32($l0 + 8, $l33);
namespace\__storeI328($l0, 0);
return;
B111:
$l16 = (($l16 + 4294967295) & 0xFFFFFFFF) & $l16;
continue 1;
}
B94:
$l16 = (namespace\f584((0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 128)))) & 0xFFFFFFFF));
if ((($l16 === 0))) { goto B131; }
$t35 = namespace\__add64($l15, ((namespace\__ctz32($l16))));
$l16 = (int)(($l13 !== -1));
$l5 = ($l16) ? $l13 : $t35;
$l15 = (($l5 >> 3) & 2305843009213693951);
if ((!(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B51; }
$l14 = (namespace\__loadI64($l1 + 72));
namespace\__storeI32($l0 + 12, $l9);
namespace\__storeI6432($l0 + 8, $l5);
namespace\__storeI328($l0, 1);
namespace\__storeI328($l0 + 24, (F892::run($l6, $l14, $l3, $l16, $l12)) & 1);
namespace\__storeI64($l0 + 16, (namespace\__loadI64((($l11 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
return;
B131:
if ((($l13 !== -1))) { goto B153; }
$l16 = (namespace\f584((0 - ((int)(($l17 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 254)))) & 0xFFFFFFFF));
$l13 = ($l16) ? (namespace\__add64($l15, ((namespace\__ctz32($l16))))) : -1;
B153:
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
$l5 = (\is_int($v64 = $l14 + $l12) ? $v64 : namespace\__add64($l14, $l12));
continue 1;
B93:
break;
}
namespace\f48(335030644, 76);
namespace\__trap();
B53:
namespace\f48(335030644, 89);
namespace\__trap();
B52:
namespace\f48(335030644, 99);
namespace\__trap();
B51:
namespace\f48(335030644, 150);
namespace\__trap();
}
}
