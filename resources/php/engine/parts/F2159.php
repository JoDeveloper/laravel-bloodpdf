<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2159 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l9 = 0;
$l10 = 0;
$l8 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((((15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B5; }
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B9; }
if ((!(($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B13; }
$l2 = 3472328296227680304;
$l1 = (3472328296227680304 << (($l4 << (3 & 63)) & 63)) | $l1;
goto B12;
B13:
if ((((15 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
$l2 = (3472328296227680304 << ((namespace\__add64(($l4 << (3 & 63)), -64)) & 63)) | $l2;
B12:
if ((((7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B24; }
$l4 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l1 = $l1 ^ (30 << (($l5 << (3 & 63)) & 63));
$l9 = 3472328296227680304;
goto B3;
B24:
if ((((15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B32; }
$l4 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l2 = $l2 ^ (30 << ((namespace\__add64(($l5 << (3 & 63)), -64)) & 63));
$l9 = 3472328296227680304;
goto B3;
B32:
$l4 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l9 = 12334;
goto B3;
B9:
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B4; }
if ((((15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B46; }
$l9 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l5 = namespace\__add64(($l5 << (3 & 63)), -64);
$l3 = -1 << ($l5 & 63);
$l2 = (($l2 & ($l3 ^ -1)) | (46 << ($l5 & 63))) | (($l3 & $l2) << (8 & 63));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
goto B3;
B46:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l9 = ($l3 << (8 & 63)) | 46;
goto B3;
B5:
$l9 = 0;
if ((namespace\__ltu64($l6, ((\is_int($v64 = 0 - $l5) ? $v64 : namespace\__sub64(0, $l5)))))) { goto B61; }
$l6 = (\is_int($v64 = 2 - $l5) ? $v64 : namespace\__sub64(2, $l5));
$l5 = $l6 << (3 & 63);
$l8 = (\is_int($v64 = 0 - $l5) ? $v64 : namespace\__sub64(0, $l5));
$l9 = (namespace\__shru64($l2, $l8)) | ($l3 << ($l5 & 63));
$l2 = (namespace\__shru64($l1, $l8)) | ($l2 << ($l5 & 63));
$l1 = (((-1 << ($l5 & 63)) ^ -1) & 13563782407138864) | ($l1 << ($l5 & 63));
$l4 = (\is_int($v64 = $l6 + $l4) ? $v64 : namespace\__add64($l6, $l4));
goto B3;
B61:
if ((!(($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B74; }
$l2 = 0;
$l4 = 1;
goto B73;
B74:
$l9 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l2 = ($l2 << (8 & 63)) | ((($l1 >> 56) & 255));
$l1 = (($l1 & 255) | (($l1 << (8 & 63)) & -65536)) | 11776;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
B73:
$l10 = (int)(($l8 < 0));
$l3 = (namespace\__loadI6432U(((((((((($l10) ? ((\is_int($v64 = 1 - $l5) ? $v64 : namespace\__sub64(1, $l5))) : $l8) & 0xFFFFFFFF)) & 511) << (2 & 31)) & 0xFFFFFFFF) + 1260664) & 0xFFFFFFFF)));
$l7 = $l7 & 1;
$l6 = ($l10) ? 2 : (($l7) ? 2 : 1);
$l5 = (($l3 & 16777215) << (($l6 << (3 & 63)) & 63)) | (($l10) ? 11621 : (($l7) ? 11109 : 101));
if (((($l4 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B93; }
$l9 = ($l5 << (($l4 << (3 & 63)) & 63)) | $l9;
goto B92;
B93:
$l8 = $l4 << (3 & 63);
if (((($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B100; }
$l8 = $l8 & 56;
$l9 = (namespace\__shru64(((($l5 >> 1) & 9223372036854775807)), ($l8 ^ 63))) | $l9;
$l2 = ($l5 << ($l8 & 63)) | $l2;
goto B92;
B100:
$l1 = ($l5 << ($l8 & 63)) | $l1;
$l2 = (namespace\__shru64($l5, (((\is_int($v64 = 0 - $l8) ? $v64 : namespace\__sub64(0, $l8))) & 56))) | $l2;
B92:
$l4 = namespace\__add64(((\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6))), ((($l3 >> 24) & 1099511627775)));
goto B3;
B4:
$l9 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l2 = ($l2 << (8 & 63)) | ((($l1 >> 56) & 255));
$l5 = $l5 << (3 & 63);
$l3 = -1 << ($l5 & 63);
$l1 = (($l1 & ($l3 ^ -1)) | (46 << ($l5 & 63))) | (($l3 & $l1) << (8 & 63));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
B3:
namespace\__storeI64($l0 + 24, $l4);
namespace\__storeI64($l0 + 16, $l9);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0, $l1);
}
}
