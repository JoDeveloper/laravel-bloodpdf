<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F384 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 16, $l4);
namespace\__storeI64($l6 + 8, $l3);
namespace\__storeI32($l6 + 4, $l2);
namespace\__storeI32($l6, $l1);
$l7 = namespace\__rotl64((namespace\__mul64((F828::run($l6)), -3372029247567499371)), 32);
$l8 = (namespace\__loadI64($l0 + 8));
if (((($l8 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B39; }
$l9 = (namespace\__loadI64($l0 + 72));
if ((($l9 < 1))) { goto B39; }
$l10 = ((($l7 >> 25) & 549755813887)) & 127;
$l11 = ($l10 & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l0));
$l13 = ((\is_int($v64 = $l8 + -2) ? $v64 : namespace\__add64($l8, -2))) & $l7;
$l14 = ($l12 + (((((((\is_int($v64 = $l8 + 4294967294) ? $v64 : namespace\__add64($l8, 4294967294))) & $l13) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l14));
$l16 = ($l15 & 0xFFFFFFFF);
$l17 = $l16 & 255;
$l18 = ($l16 & 65280) >> (8 & 31);
$l19 = $l16 >> (24 & 31);
$l20 = ($l16 >> (16 & 31)) & 255;
$l16 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l21 = $l16 & 255;
$l22 = ($l16 & 65280) >> (8 & 31);
$l23 = (((($l15 >> 56) & 255)) & 0xFFFFFFFF);
$l24 = ((((($l15 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l15 = (namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF)));
$l16 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l14 = $l16 & 255;
$l25 = ($l16 & 65280) >> (8 & 31);
$l26 = (((($l15 >> 56) & 255)) & 0xFFFFFFFF);
$l27 = ((((($l15 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l16 = ($l15 & 0xFFFFFFFF);
$l28 = $l16 & 255;
$l29 = ($l16 & 65280) >> (8 & 31);
$l30 = $l16 >> (24 & 31);
$l16 = ($l16 >> (16 & 31)) & 255;
$l11 = ((((((int)(($l11 === $l17))) | ((((int)(($l11 === $l18))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l19))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l20))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l11 === $l21))) | ((((int)(($l11 === $l22))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l23))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l11 === $l14))) | ((((int)(($l11 === $l25))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l26))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l27))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l11 === $l28))) | ((((int)(($l11 === $l29))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l30))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l16))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ((($l11 === 0))) { goto B48; }
if (($l11 & (($l11 + 4294967295) & 0xFFFFFFFF))) { goto B39; }
$l15 = ($l13 << (3 & 63)) | ((namespace\__ctz32($l11)));
$t10 = namespace\__loadI64($l0 + 32);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B36; }
$t12 = namespace\__loadI64($l0 + 56);
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 24)) + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = $l11;
if ((!(($l15 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B37; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 48)) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l7 & 0xFFFFFFFF))))) { goto B48; }
$t19 = F829::run($l0, $l1, $l2, $l3, $l4, $l5, $l7, $l15);
goto B38;
B48:
$l11 = (((((int)(($l17 === 128))) | ((((int)(($l18 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l19 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l21 === 128))) | ((((int)(($l22 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l14 === 128))) | ((((int)(($l25 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l26 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l27 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l28 === 128))) | ((((int)(($l29 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l30 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l16 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (((($l11 & 65535) === 0))) { goto B39; }
namespace\__storeI64($l0 + 72, (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1)));
$l15 = ($l13 << (3 & 63)) | ((namespace\__ctz32($l11)));
$l9 = (($l15 >> 3) & 2305843009213693951);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B35; }
$l13 = (namespace\__loadI64($l0 + 88));
$l11 = ((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l12 + $l11) & 0xFFFFFFFF))) ^ (($l10 | 128) << (($l15 << (3 & 63)) & 63));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B115; }
namespace\__store24($l6 + 24, 0, $l8, $l12);
F593::run(($l6 + 24) & 0xFFFFFFFF, $l8, $l8, 543884325);
$l12 = (namespace\__loadI32($l6 + 24));
$l8 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l0, (namespace\__loadI64($l6 + 40)), $l8, $l12);
B115:
namespace\__storeI64((($l12 + $l11) & 0xFFFFFFFF), $l9);
$l8 = (namespace\__loadI64($l0 + 32));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B34; }
$l11 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B141; }
namespace\__store24($l6 + 24, 0, $l8, $l11);
F586::run(($l6 + 24) & 0xFFFFFFFF, $l8, $l8, 543884325);
$l11 = (namespace\__loadI32($l6 + 24));
$l8 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l0 + 24, (namespace\__loadI64($l6 + 40)), $l8, $l11);
B141:
namespace\__storeI6432((($l11 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l13);
namespace\__storeI6432((namespace\f74(($l0 + 48) & 0xFFFFFFFF, 4, 543884325)), $l7);
$l11 = (namespace\f74(($l0 + 80) & 0xFFFFFFFF, 24, 543884325));
namespace\__storeI64($l11 + 16, $l4);
namespace\__storeI64($l11 + 8, $l3);
namespace\__storeI32($l11 + 4, $l2);
namespace\__storeI32($l11, $l1);
namespace\__storeI32((namespace\f74(($l0 + 104) & 0xFFFFFFFF, 4, 543884325)), $l5);
goto B38;
B39:
$t40 = F829::run($l0, $l1, $l2, $l3, $l4, $l5, $l7, -1);
B38:
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
return;
B37:
namespace\f48(685772678, 74);
namespace\__trap();
B36:
namespace\f48(685772678, 66);
namespace\__trap();
B35:
namespace\f48(271942162, 31);
namespace\__trap();
B34:
namespace\f48(271942162, 42);
namespace\__trap();
}
}
