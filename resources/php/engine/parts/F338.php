<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F338 {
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
$l31 = 0;
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 16, $l4);
namespace\__storeI64($l6 + 8, $l3);
namespace\__storeI32($l6 + 4, $l2);
namespace\__storeI32($l6, $l1);
$l7 = namespace\__rotl64((namespace\__mul64((F855::run($l6)), -3372029247567499371)), 32);
$l8 = (namespace\__loadI64($l0 + 8));
if (((($l8 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B40; }
$l9 = (namespace\__loadI64($l0 + 72));
if ((($l9 < 1))) { goto B40; }
$l10 = (namespace\__loadI32($l0));
$l11 = ((\is_int($v64 = $l8 + -2) ? $v64 : namespace\__add64($l8, -2))) & $l7;
$l12 = ($l10 + (((((((\is_int($v64 = $l8 + 4294967294) ? $v64 : namespace\__add64($l8, 4294967294))) & $l11) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U($l12));
$l14 = ((($l7 >> 25) & 549755813887)) & 127;
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = (namespace\__loadI328U($l12 + 1));
$l17 = (namespace\__loadI328U($l12 + 2));
$l18 = (namespace\__loadI328U($l12 + 3));
$l19 = (namespace\__loadI328U($l12 + 4));
$l20 = (namespace\__loadI328U($l12 + 5));
$l21 = (namespace\__loadI328U($l12 + 6));
$l22 = (namespace\__loadI328U($l12 + 7));
$l23 = (namespace\__loadI328U($l12 + 8));
$l24 = (namespace\__loadI328U($l12 + 9));
$l25 = (namespace\__loadI328U($l12 + 10));
$l26 = (namespace\__loadI328U($l12 + 11));
$l27 = (namespace\__loadI328U($l12 + 12));
$l28 = (namespace\__loadI328U($l12 + 13));
$l29 = (namespace\__loadI328U($l12 + 14));
$l30 = (namespace\__loadI328U($l12 + 15));
$l12 = (namespace\f584((0 - ((int)(($l13 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l15)))) & 0xFFFFFFFF));
if ((($l12 === 0))) { goto B49; }
if (($l12 & (($l12 + 4294967295) & 0xFFFFFFFF))) { goto B40; }
$l31 = ($l11 << (3 & 63)) | (((namespace\__ctz32($l12)) & 15));
$t25 = namespace\__loadI64($l0 + 32);
if ((!(($l31 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B37; }
$t27 = namespace\__loadI64($l0 + 56);
$l12 = (namespace\__loadI32((((namespace\__loadI32($l0 + 24)) + (((($l31 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l31 = $l12;
if ((!(($l31 ^ \PHP_INT_MIN) < ($t27 ^ \PHP_INT_MIN)))) { goto B38; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 48)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l7 & 0xFFFFFFFF))))) { goto B49; }
$t34 = F856::run($l0, $l1, $l2, $l3, $l4, $l5, $l7, $l31);
goto B39;
B49:
$l12 = (namespace\f584((0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF));
if ((($l12 === 0))) { goto B40; }
namespace\__storeI64($l0 + 72, (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1)));
$l9 = ($l11 << (3 & 63)) | (((namespace\__ctz32($l12)) & 15));
$l11 = (($l9 >> 3) & 2305843009213693951);
if ((!(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B36; }
$l31 = (namespace\__loadI64($l0 + 88));
$l12 = ((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l10 + $l12) & 0xFFFFFFFF))) ^ (($l14 | 128) << (($l9 << (3 & 63)) & 63));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B126; }
namespace\__store24($l6 + 24, 0, $l8, $l10);
F586::run(($l6 + 24) & 0xFFFFFFFF, $l8, $l8, 543884325);
$l10 = (namespace\__loadI32($l6 + 24));
$l8 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l0, (namespace\__loadI64($l6 + 40)), $l8, $l10);
B126:
namespace\__storeI64((($l10 + $l12) & 0xFFFFFFFF), $l11);
$l8 = (namespace\__loadI64($l0 + 32));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B35; }
$l12 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B152; }
namespace\__store24($l6 + 24, 0, $l8, $l12);
namespace\f579(($l6 + 24) & 0xFFFFFFFF, $l8, $l8, 543884325);
$l12 = (namespace\__loadI32($l6 + 24));
$l8 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l0 + 24, (namespace\__loadI64($l6 + 40)), $l8, $l12);
B152:
namespace\__storeI6432((($l12 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
namespace\__storeI6432((namespace\f69(($l0 + 48) & 0xFFFFFFFF, 4, 543884325)), $l7);
$l12 = (namespace\f69(($l0 + 80) & 0xFFFFFFFF, 24, 543884325));
namespace\__storeI64($l12 + 16, $l4);
namespace\__storeI64($l12 + 8, $l3);
namespace\__storeI32($l12 + 4, $l2);
namespace\__storeI32($l12, $l1);
namespace\__storeI32((namespace\f69(($l0 + 104) & 0xFFFFFFFF, 4, 543884325)), $l5);
goto B39;
B40:
$t56 = F856::run($l0, $l1, $l2, $l3, $l4, $l5, $l7, -1);
B39:
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
return;
B38:
namespace\f48(685772678, 74);
namespace\__trap();
B37:
namespace\f48(685772678, 66);
namespace\__trap();
B36:
namespace\f48(271942162, 31);
namespace\__trap();
B35:
namespace\f48(271942162, 42);
namespace\__trap();
}
}
