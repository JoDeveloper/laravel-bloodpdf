<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F767 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = namespace\__rotl64((namespace\__mul64($l1, -3372029247567499371)), 32);
$l5 = (namespace\__loadI64($l0 + 8));
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B31; }
$l6 = (namespace\__loadI64($l0 + 72));
if ((($l6 < 1))) { goto B31; }
$l7 = ((($l4 >> 25) & 549755813887)) & 127;
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = (namespace\__loadI32($l0));
$l10 = ((\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2))) & $l4;
$l11 = ($l9 + (((((((\is_int($v64 = $l5 + 4294967294) ? $v64 : namespace\__add64($l5, 4294967294))) & $l10) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l11));
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = $l13 & 255;
$l15 = ($l13 & 65280) >> (8 & 31);
$l16 = $l13 >> (24 & 31);
$l17 = ($l13 >> (16 & 31)) & 255;
$l13 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l18 = $l13 & 255;
$l19 = ($l13 & 65280) >> (8 & 31);
$l20 = (((($l12 >> 56) & 255)) & 0xFFFFFFFF);
$l21 = ((((($l12 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l12 = (namespace\__loadI64((($l11 + 8) & 0xFFFFFFFF)));
$l13 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l11 = $l13 & 255;
$l22 = ($l13 & 65280) >> (8 & 31);
$l23 = (((($l12 >> 56) & 255)) & 0xFFFFFFFF);
$l24 = ((((($l12 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l13 = ($l12 & 0xFFFFFFFF);
$l25 = $l13 & 255;
$l26 = ($l13 & 65280) >> (8 & 31);
$l27 = $l13 >> (24 & 31);
$l13 = ($l13 >> (16 & 31)) & 255;
$l8 = ((((((int)(($l8 === $l14))) | ((((int)(($l8 === $l15))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l16))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l17))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l8 === $l18))) | ((((int)(($l8 === $l19))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l20))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l21))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l8 === $l11))) | ((((int)(($l8 === $l22))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l23))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l8 === $l25))) | ((((int)(($l8 === $l26))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l27))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l13))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ((($l8 === 0))) { goto B40; }
if (($l8 & (($l8 + 4294967295) & 0xFFFFFFFF))) { goto B31; }
$l12 = ($l10 << (3 & 63)) | ((namespace\__ctz32($l8)));
$t9 = namespace\__loadI64($l0 + 32);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B76; }
$t11 = namespace\__loadI64($l0 + 56);
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 24)) + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l12 = $l8;
if ((!(($l12 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B30; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 48)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l4 & 0xFFFFFFFF))))) { goto B40; }
$t18 = F768::run($l0, $l1, $l2, $l4, $l12);
goto B27;
B76:
namespace\f48(685772678, 66);
namespace\__trap();
B40:
$l8 = (((((int)(($l14 === 128))) | ((((int)(($l15 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l16 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l17 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l18 === 128))) | ((((int)(($l19 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l21 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l11 === 128))) | ((((int)(($l22 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l25 === 128))) | ((((int)(($l26 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l13 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (((($l8 & 65535) === 0))) { goto B31; }
namespace\__storeI64($l0 + 72, (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1)));
$l12 = ($l10 << (3 & 63)) | ((namespace\__ctz32($l8)));
$l6 = (($l12 >> 3) & 2305843009213693951);
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B29; }
$l10 = (namespace\__loadI64($l0 + 88));
$l8 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64((($l9 + $l8) & 0xFFFFFFFF))) ^ (($l7 | 128) << (($l12 << (3 & 63)) & 63));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B111; }
namespace\__store24($l3 + 8, 0, $l5, $l9);
F534::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 543884325);
$l9 = (namespace\__loadI32($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l5, $l9);
B111:
namespace\__storeI64((($l9 + $l8) & 0xFFFFFFFF), $l6);
$l5 = (namespace\__loadI64($l0 + 32));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B28; }
$l8 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B137; }
namespace\__store24($l3 + 8, 0, $l5, $l8);
F527::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 543884325);
$l8 = (namespace\__loadI32($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 24, (namespace\__loadI64($l3 + 24)), $l5, $l8);
B137:
namespace\__storeI6432((($l8 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
namespace\__storeI6432((namespace\f74(($l0 + 48) & 0xFFFFFFFF, 4, 543884325)), $l4);
namespace\__storeI32((namespace\f74(($l0 + 80) & 0xFFFFFFFF, 4, 543884325)), $l1);
$l8 = (namespace\f74(($l0 + 104) & 0xFFFFFFFF, 24, 543884325));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l2)));
goto B27;
B31:
$t42 = F768::run($l0, $l1, $l2, $l4, -1);
goto B27;
B30:
namespace\f48(685772678, 74);
namespace\__trap();
B29:
namespace\f48(271942162, 31);
namespace\__trap();
B28:
namespace\f48(271942162, 42);
namespace\__trap();
B27:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
