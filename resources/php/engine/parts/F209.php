<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F209 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeI64($l2 + 12, 0);
namespace\__storeI32($l2 + 8, 1097744);
namespace\__storeI64($l2 + 20, 0);
namespace\__storeI32($l2 + 28, 0);
$l3 = \unpack('q', \pack('e', $l1))[1];
$l4 = $l3 & 4503599627370495;
$l5 = ((($l3 >> 52) & 4095)) & 2047;
if ((($l5 !== 2047))) { goto B19; }
F2147::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l4);
goto B18;
B19:
$l6 = (int)(($l5 === 0));
$l7 = ($l6) ? $l4 : ($l4 | 4503599627370496);
$l8 = (\is_int($v64 = $l7 * 625) ? $v64 : namespace\__mul64($l7, 625));
$l4 = ($l6) ? -1074 : ((\is_int($v64 = $l5 + -1075) ? $v64 : namespace\__add64($l5, -1075)));
if ((($l4 > -5))) { goto B32; }
if (((($l4 ^ \PHP_INT_MIN) < (-67 ^ \PHP_INT_MIN)))) { goto B30; }
$l4 = namespace\__add64((namespace\__shru64($l8, ((\is_int($v64 = -4 - $l4) ? $v64 : namespace\__sub64(-4, $l4))))), ((namespace\__shru64($l8, ((\is_int($v64 = -5 - $l4) ? $v64 : namespace\__sub64(-5, $l4))))) & 1));
goto B31;
B32:
if ((($l4 < 60))) { goto B43; }
if ((($l7 === 0))) { goto B30; }
goto B42;
B43:
$l5 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
if ((($l5 === 0))) { goto B41; }
if ((((namespace\__shru64($l8, ((\is_int($v64 = 60 - $l4) ? $v64 : namespace\__sub64(60, $l4))))) === 0))) { goto B41; }
B42:
F2368::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l7, $l4);
goto B18;
B41:
$l4 = $l8 << ($l5 & 63);
B31:
if ((($l4 !== 0))) { goto B29; }
B30:
if ((($l3 > -1))) { goto B64; }
F2365::run(($l2 + 8) & 0xFFFFFFFF, 1088876, 2, 1921421463);
goto B18;
B64:
F2365::run(($l2 + 8) & 0xFFFFFFFF, 1088945, 1, 1921421463);
goto B18;
B29:
if (((($l4 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN)))) { goto B73; }
$l5 = namespace\__divu64($l4, 10000000000000000);
$l6 = (F2369::run(($l5 & 0xFFFFFFFF)));
$l8 = namespace\__divu64($l4, 100000000);
$l7 = (F2152::run(((namespace\__add64(((\is_int($v64 = $l5 * 4194967296) ? $v64 : namespace\__mul64($l5, 4194967296))), $l8)) & 0xFFFFFFFF))) | 3472328296227680304;
$l5 = ((namespace\__ctz32($l6)) & 24);
$l9 = (\is_int($v64 = 32 - $l5) ? $v64 : namespace\__sub64(32, $l5));
$l10 = $l5 | 32;
$t12 = ($l7 << ($l9 & 63)) | (namespace\__shru64((($l6 | 808464432)), $l5));
$l6 = ((namespace\__add64(((\is_int($v64 = $l8 * 4194967296) ? $v64 : namespace\__mul64($l8, 4194967296))), $l4)) & 0xFFFFFFFF);
$l4 = (F2152::run($l6));
$l8 = $l4 | 3472328296227680304;
$l4 = namespace\__shru64((namespace\__clz64($l4)), 3);
$l4 = ($l6) ? (((($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l4 : 4) : 4;
F2370::run(($l2 + 32) & 0xFFFFFFFF, $t12, namespace\__add64((namespace\__shru64($l7, $l10)), ($l8 << ($l9 & 63))), namespace\__shru64($l8, $l10), namespace\__sub64(20, (namespace\__add64(((($l5 >> 3) & 2305843009213693951)), $l4))), (\is_int($v64 = 4 - $l4) ? $v64 : namespace\__sub64(4, $l4)));
$l4 = (namespace\__loadI64($l2 + 32));
$l6 = (int)(($l3 < 0));
$l5 = (namespace\__loadI64($l2 + 40));
$t16 = namespace\__loadI64($l2 + 48);
$t17 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t18 = ($l6) ? (($l5 << (8 & 63)) | ((($l4 >> 56) & 255))) : $l5;
$l4 = $t16;
$t19 = namespace\__loadI64($l2 + 56);
F2157::run(($l2 + 8) & 0xFFFFFFFF, $t17, $t18, ($l6) ? (($l4 << (8 & 63)) | ((($l5 >> 56) & 255))) : $l4, namespace\__add64($t19, ((($l3 >> 63) & 1))));
goto B18;
B73:
if ((((99999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B107; }
$l5 = (F2152::run(($l4 & 0xFFFFFFFF)));
$l4 = (namespace\__ctz64($l5)) & 56;
$l8 = namespace\__shru64(($l5 | 3472328296227680304), $l4);
$l5 = namespace\__shru64((namespace\__clz64($l5)), 3);
$l7 = 0;
$l9 = 8;
goto B106;
B107:
$l8 = namespace\__divu64($l4, 100000000);
$l5 = (F2152::run(($l8 & 0xFFFFFFFF)));
$l6 = ((namespace\__add64(((\is_int($v64 = $l8 * 4194967296) ? $v64 : namespace\__mul64($l8, 4194967296))), $l4)) & 0xFFFFFFFF);
$l9 = (F2152::run($l6));
$l7 = $l9 | 3472328296227680304;
$l4 = (namespace\__ctz64($l5)) & 56;
$l8 = (($l7 << (8 & 63)) << (($l4 ^ 56) & 63)) | (namespace\__shru64(($l5 | 3472328296227680304), $l4));
$l7 = namespace\__shru64($l7, $l4);
if ((($l6 === 0))) { goto B130; }
$l5 = namespace\__shru64((namespace\__clz64($l9)), 3);
goto B129;
B130:
$l5 = namespace\__add64((namespace\__shru64((namespace\__clz64($l5)), 3)), 8);
B129:
$l9 = 16;
B106:
$t25 = (($l4 >> 3) & 2305843009213693951);
$l4 = ((($l5 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l5 : 4;
F2370::run(($l2 + 32) & 0xFFFFFFFF, $l8, $l7, 0, namespace\__sub64($l9, ((\is_int($v64 = $t25 + $l4) ? $v64 : namespace\__add64($t25, $l4)))), (\is_int($v64 = 4 - $l4) ? $v64 : namespace\__sub64(4, $l4)));
$l4 = (namespace\__loadI64($l2 + 32));
$l6 = (int)(($l3 < 0));
$l5 = (namespace\__loadI64($l2 + 40));
$t28 = namespace\__loadI64($l2 + 48);
$t29 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t30 = ($l6) ? (($l5 << (8 & 63)) | ((($l4 >> 56) & 255))) : $l5;
$l4 = $t28;
$t31 = namespace\__loadI64($l2 + 56);
F2157::run(($l2 + 8) & 0xFFFFFFFF, $t29, $t30, ($l6) ? (($l4 << (8 & 63)) | ((($l5 >> 56) & 255))) : $l4, namespace\__add64($t31, ((($l3 >> 63) & 1))));
B18:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 8)));
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
