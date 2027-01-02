<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F781 {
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
$l28 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = namespace\__rotl64((namespace\__mul64($l1, -3372029247567499371)), 32);
$l5 = (namespace\__loadI64($l0 + 8));
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B32; }
$l6 = (namespace\__loadI64($l0 + 72));
if ((($l6 < 1))) { goto B32; }
$l7 = (namespace\__loadI32($l0));
$l8 = ((\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2))) & $l4;
$l9 = ($l7 + (((((((\is_int($v64 = $l5 + 4294967294) ? $v64 : namespace\__add64($l5, 4294967294))) & $l8) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = (namespace\__loadI328U($l9));
$l11 = ((($l4 >> 25) & 549755813887)) & 127;
$l12 = ($l11 & 0xFFFFFFFF);
$l13 = (namespace\__loadI328U($l9 + 1));
$l14 = (namespace\__loadI328U($l9 + 2));
$l15 = (namespace\__loadI328U($l9 + 3));
$l16 = (namespace\__loadI328U($l9 + 4));
$l17 = (namespace\__loadI328U($l9 + 5));
$l18 = (namespace\__loadI328U($l9 + 6));
$l19 = (namespace\__loadI328U($l9 + 7));
$l20 = (namespace\__loadI328U($l9 + 8));
$l21 = (namespace\__loadI328U($l9 + 9));
$l22 = (namespace\__loadI328U($l9 + 10));
$l23 = (namespace\__loadI328U($l9 + 11));
$l24 = (namespace\__loadI328U($l9 + 12));
$l25 = (namespace\__loadI328U($l9 + 13));
$l26 = (namespace\__loadI328U($l9 + 14));
$l27 = (namespace\__loadI328U($l9 + 15));
$l9 = (namespace\f584((0 - ((int)(($l10 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l12)))) & 0xFFFFFFFF));
if ((($l9 === 0))) { goto B41; }
if (($l9 & (($l9 + 4294967295) & 0xFFFFFFFF))) { goto B32; }
$l28 = ($l8 << (3 & 63)) | (((namespace\__ctz32($l9)) & 15));
$t24 = namespace\__loadI64($l0 + 32);
if ((!(($l28 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B86; }
$t26 = namespace\__loadI64($l0 + 56);
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 24)) + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l28 = $l9;
if ((!(($l28 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B31; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 48)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l4 & 0xFFFFFFFF))))) { goto B41; }
$t33 = F782::run($l0, $l1, $l2, $l4, $l28);
goto B28;
B86:
namespace\f48(685772678, 66);
namespace\__trap();
B41:
$l9 = (namespace\f584((0 - ((int)(($l10 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF));
if ((($l9 === 0))) { goto B32; }
namespace\__storeI64($l0 + 72, (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1)));
$l6 = ($l8 << (3 & 63)) | (((namespace\__ctz32($l9)) & 15));
$l8 = (($l6 >> 3) & 2305843009213693951);
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B30; }
$l28 = (namespace\__loadI64($l0 + 88));
$l9 = ((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l7 + $l9) & 0xFFFFFFFF))) ^ (($l11 | 128) << (($l6 << (3 & 63)) & 63));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B122; }
namespace\__store24($l3 + 8, 0, $l5, $l7);
F586::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 543884325);
$l7 = (namespace\__loadI32($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l5, $l7);
B122:
namespace\__storeI64((($l7 + $l9) & 0xFFFFFFFF), $l8);
$l5 = (namespace\__loadI64($l0 + 32));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B29; }
$l9 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B148; }
namespace\__store24($l3 + 8, 0, $l5, $l9);
namespace\f579(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 543884325);
$l9 = (namespace\__loadI32($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 24, (namespace\__loadI64($l3 + 24)), $l5, $l9);
B148:
namespace\__storeI6432((($l9 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l28);
namespace\__storeI6432((namespace\f69(($l0 + 48) & 0xFFFFFFFF, 4, 543884325)), $l4);
namespace\__storeI32((namespace\f69(($l0 + 80) & 0xFFFFFFFF, 4, 543884325)), $l1);
$l9 = (namespace\f69(($l0 + 104) & 0xFFFFFFFF, 24, 543884325));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l2)));
goto B28;
B32:
$t58 = F782::run($l0, $l1, $l2, $l4, -1);
goto B28;
B31:
namespace\f48(685772678, 74);
namespace\__trap();
B30:
namespace\f48(271942162, 31);
namespace\__trap();
B29:
namespace\f48(271942162, 42);
namespace\__trap();
B28:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
