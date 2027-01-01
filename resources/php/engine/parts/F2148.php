<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2148 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeI64($l2 + 12, 0);
namespace\__storeI32($l2 + 8, 1098060);
namespace\__storeI64($l2 + 20, 0);
namespace\__storeI32($l2 + 28, 0);
$l3 = \unpack('q', \pack('e', $l1))[1];
$l4 = $l3 & 4503599627370495;
$l5 = ((($l3 >> 52) & 4095)) & 2047;
if ((($l5 === 0))) { goto B23; }
if ((($l5 !== 2047))) { goto B22; }
F2150::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l4);
goto B21;
B23:
if ((($l4 !== 0))) { goto B32; }
F2151::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF));
goto B21;
B32:
F2152::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), 0, $l4);
goto B21;
B22:
$l6 = (F2153::run($l5, $l4));
if ((($l6 === 0))) { goto B44; }
if ((!((99999999 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B43; }
F2154::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l6, 0);
goto B21;
B44:
if ((($l4 !== 0))) { goto B42; }
if ((($l5 === 1))) { goto B42; }
F2152::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l5, 0);
goto B21;
B43:
$l5 = (F2155::run(($l6 & 0xFFFFFFFF)));
$l4 = (namespace\__ctz64($l5)) & 56;
$l5 = namespace\__shru64(($l5 | 3472328296227680304), $l4);
$l6 = (($l4 >> 3) & 2305843009213693951);
if (((((int)(($l4 === 0))) === 0))) { goto B67; }
$l4 = 12334;
goto B66;
B67:
$l4 = ((\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4))) & 56;
$l5 = ((3472328296227680304 << ($l4 & 63)) | $l5) ^ (30 << ($l4 & 63));
$l4 = 48;
B66:
$l7 = (\is_int($v64 = 10 - $l6) ? $v64 : namespace\__sub64(10, $l6));
$l6 = 0;
goto B41;
B42:
F2156::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l4 | 4503599627370496);
$t10 = namespace\__loadI64($l2 + 40);
$l5 = (namespace\__loadI64($l2 + 56));
$l8 = (namespace\__loadI64($l2 + 48));
$l7 = (\is_int($v64 = $l5 + $l8) ? $v64 : namespace\__add64($l5, $l8));
$l4 = namespace\__add64($t10, (((int)((($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))))));
$l6 = namespace\__divu64($l4, 100000000);
$l9 = ((namespace\__add64(((\is_int($v64 = $l6 * 4194967296) ? $v64 : namespace\__mul64($l6, 4194967296))), $l4)) & 0xFFFFFFFF);
$l10 = ($l6 & 0xFFFFFFFF);
$l11 = (F2155::run($l10));
$l4 = $l11 | 3472328296227680304;
$l12 = (int)(($l10 < 10000000));
$l6 = ($l12) ? 16 : 17;
$t14 = namespace\__loadI64($l2 + 32);
$l13 = (\is_int($v64 = $l6 + $t14) ? $v64 : namespace\__add64($l6, $t14));
if ((!namespace\__ltu64($l7, ($l5 << (1 & 63))))) { goto B100; }
if ((($l9 === 0))) { goto B104; }
$l5 = (F2155::run($l9));
$l6 = (namespace\__clz64($l5)) & 56;
$l7 = $l5 | 3472328296227680304;
$l5 = (namespace\__shru64(-1, $l6)) & $l7;
$l10 = (int)(($l10 < 10000000));
$l5 = ($l10) ? ((($l5 >> 8) & 72057594037927935)) : $l5;
$l4 = ($l10) ? (($l7 << (56 & 63)) | ((($l4 >> 8) & 72057594037927935))) : $l4;
$l6 = namespace\__sub64((($l10) ? 15 : 16), ((($l6 >> 3) & 2305843009213693951)));
goto B103;
B104:
$l5 = 0;
$l6 = namespace\__clz64($l11);
$t18 = $l4 << (($l6 & 56) & 63);
$l6 = (namespace\__add64(((($l10 < 10000000)) ? 8 : 0), $l6)) & 56;
$l4 = namespace\__shru64($t18, $l6);
$l6 = namespace\__sub64(8, ((($l6 >> 3) & 2305843009213693951)));
B103:
$l7 = 0;
goto B99;
B100:
$l5 = (F2157::run($l9));
$l8 = (F2158::run($l8)) | 48;
$l7 = ($l12) ? 0 : $l8;
$l4 = ($l12) ? (($l5 << (56 & 63)) | ((($l4 >> 8) & 72057594037927935))) : $l4;
$l5 = ($l12) ? (($l8 << (56 & 63)) | ((($l5 >> 8) & 72057594037927935))) : $l5;
B99:
F2159::run(($l2 + 32) & 0xFFFFFFFF, $l4, $l5, $l7, $l6, $l13, 3, 0);
$l7 = (namespace\__loadI64($l2 + 56));
$l6 = (namespace\__loadI64($l2 + 48));
$l4 = (namespace\__loadI64($l2 + 40));
$l5 = (namespace\__loadI64($l2 + 32));
B41:
$l10 = (int)(($l3 < 0));
F2160::run(($l2 + 8) & 0xFFFFFFFF, ($l10) ? (($l5 << (8 & 63)) | 45) : $l5, ($l10) ? (($l4 << (8 & 63)) | ((($l5 >> 56) & 255))) : $l4, ($l10) ? (($l6 << (8 & 63)) | ((($l4 >> 56) & 255))) : $l6, namespace\__add64($l7, ((($l3 >> 63) & 1))));
B21:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 8)));
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
