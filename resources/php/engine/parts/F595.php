<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F595 {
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
$l15 = ($l11 + ((((($l7 & $l14) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l15));
$l16 = ($l5 & 0xFFFFFFFF);
$l17 = $l16 & 255;
$l18 = ($l16 & 65280) >> (8 & 31);
$l19 = $l16 >> (24 & 31);
$l20 = ($l16 >> (16 & 31)) & 255;
$l16 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l21 = $l16 & 255;
$l22 = ($l16 & 65280) >> (8 & 31);
$l23 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l24 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l5 = (namespace\__loadI64((($l15 + 8) & 0xFFFFFFFF)));
$l16 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l25 = $l16 & 255;
$l26 = ($l16 & 65280) >> (8 & 31);
$l27 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l28 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l16 = ($l5 & 0xFFFFFFFF);
$l29 = $l16 & 255;
$l30 = ($l16 & 65280) >> (8 & 31);
$l31 = $l16 >> (24 & 31);
$l32 = ($l16 >> (16 & 31)) & 255;
$l16 = ((((((int)(($l10 === $l17))) | ((((int)(($l10 === $l18))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l19))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l20))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l10 === $l21))) | ((((int)(($l10 === $l22))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l23))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l10 === $l25))) | ((((int)(($l10 === $l26))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l27))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l28))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l10 === $l29))) | ((((int)(($l10 === $l30))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l31))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l32))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$l33 = $l14 << (3 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B85; }
$l5 = namespace\__add64($l33, ((namespace\__ctz32($l16))));
$t6 = namespace\__loadI64($l1 + 32);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B84; }
$t8 = namespace\__loadI64($l1 + 56);
$t9 = namespace\__loadI32($l1 + 24);
$l34 = ($l5 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32((($t9 + (($l34 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l5 = $l15;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B53; }
$t12 = namespace\__loadI32($l1 + 48);
$l35 = ($l15 << (2 & 31)) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($t12 + $l35) & 0xFFFFFFFF))) !== $l9))) { goto B102; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B52; }
if ((((namespace\__loadI32((($l2 + $l35) & 0xFFFFFFFF))) !== $l4))) { goto B102; }
namespace\__storeI32($l0 + 12, $l15);
namespace\__storeI32($l0 + 8, $l34);
namespace\__storeI328($l0, 0);
return;
B102:
$l16 = (($l16 + 4294967295) & 0xFFFFFFFF) & $l16;
continue 1;
}
B85:
$l16 = (((((int)(($l17 === 128))) | ((((int)(($l18 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l19 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l21 === 128))) | ((((int)(($l22 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l25 === 128))) | ((((int)(($l26 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l28 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l29 === 128))) | ((((int)(($l30 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l31 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l32 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (((($l16 & 65535) === 0))) { goto B122; }
$t19 = namespace\__add64($l33, ((namespace\__ctz32($l16))));
$l16 = (int)(($l13 !== -1));
$l5 = ($l16) ? $l13 : $t19;
$l33 = (($l5 >> 3) & 2305843009213693951);
if ((!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B51; }
$l14 = (namespace\__loadI64($l1 + 72));
namespace\__storeI32($l0 + 12, $l9);
namespace\__storeI6432($l0 + 8, $l5);
namespace\__storeI328($l0, 1);
namespace\__storeI328($l0 + 24, (F864::run($l6, $l14, $l3, $l16, $l12)) & 1);
namespace\__storeI64($l0 + 16, (namespace\__loadI64((($l11 + (((($l33 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
return;
B122:
if ((($l13 !== -1))) { goto B143; }
$l16 = (((((int)(($l17 === 254))) | ((((int)(($l18 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l19 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === 254))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l21 === 254))) | ((((int)(($l22 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 254))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l25 === 254))) | ((((int)(($l26 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l28 === 254))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l29 === 254))) | ((((int)(($l30 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l31 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l32 === 254))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$l13 = ($l16 & 65535) ? (namespace\__add64($l33, ((namespace\__ctz32($l16))))) : -1;
B143:
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
$l5 = (\is_int($v64 = $l14 + $l12) ? $v64 : namespace\__add64($l14, $l12));
continue 1;
B84:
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
