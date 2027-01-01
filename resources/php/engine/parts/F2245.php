<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2245 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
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
$l29 = 0;
$l30 = 0;
$l5 = (namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF)));
if ((!((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B28; }
$l6 = (namespace\__loadI64($l0 + 32));
if ((($l6 === 0))) { goto B28; }
$l7 = (\is_int($v64 = $l5 + 4294967294) ? $v64 : namespace\__add64($l5, 4294967294));
$l8 = (\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2));
$l9 = (($l4 & 0xFFFFFFFF)) >> (25 & 31);
$l10 = (namespace\__loadI32($l0));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l4 & $l8;
$l13 = ($l10 + ((((($l7 & $l12) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l13));
$l14 = ($l4 & 0xFFFFFFFF);
$l15 = $l14 & 255;
$l16 = ($l14 & 65280) >> (8 & 31);
$l17 = $l14 >> (24 & 31);
$l18 = ($l14 >> (16 & 31)) & 255;
$l14 = (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l19 = $l14 & 255;
$l20 = ($l14 & 65280) >> (8 & 31);
$l21 = (((($l4 >> 56) & 255)) & 0xFFFFFFFF);
$l22 = ((((($l4 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l4 = (namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF)));
$l14 = (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l23 = $l14 & 255;
$l24 = ($l14 & 65280) >> (8 & 31);
$l25 = (((($l4 >> 56) & 255)) & 0xFFFFFFFF);
$l26 = ((((($l4 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l14 = ($l4 & 0xFFFFFFFF);
$l27 = $l14 & 255;
$l28 = ($l14 & 65280) >> (8 & 31);
$l29 = $l14 >> (24 & 31);
$l30 = ($l14 >> (16 & 31)) & 255;
$l14 = (((((int)(($l9 === $l15))) | ((((int)(($l9 === $l16))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l17))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l18))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l9 === $l19))) | ((((int)(($l9 === $l20))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l21))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l22))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l9 === $l23))) | ((((int)(($l9 === $l24))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l25))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l26))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l9 === $l27))) | ((((int)(($l9 === $l28))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l29))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l30))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$l14 = ($l14 & ((($l11 === 0)) ? (($l14 + 4294967295) & 0xFFFFFFFF) : 65535)) & 65535;
$l5 = $l12 << (3 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B74; }
$l4 = namespace\__add64($l5, ((namespace\__ctz32($l14))));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B28; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 24)) + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l4 = $l13;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B82; }
if ((((namespace\__loadI32((($l1 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === $l3))) { goto B27; }
B82:
$l14 = (($l14 + 4294967295) & 0xFFFFFFFF) & $l14;
continue 1;
}
B74:
if ((((((((int)(($l15 === 128))) | ((((int)(($l16 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l17 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l18 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l19 === 128))) | ((((int)(($l20 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l21 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l22 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l23 === 128))) | ((((int)(($l24 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l25 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l26 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l27 === 128))) | ((((int)(($l28 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l29 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l30 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535)) { goto B28; }
$l11 = (\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2));
$l4 = (\is_int($v64 = $l12 + $l11) ? $v64 : namespace\__add64($l12, $l11));
continue 1;
}
B28:
$l4 = -1;
B27:
return $l4;
}
}
