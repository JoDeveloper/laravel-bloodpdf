<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2364 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l7 = 0;
if ((($l5 === 0))) { goto B3; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
$l5 = (\is_int($v64 = $l4 - $l5) ? $v64 : namespace\__sub64($l4, $l5));
if ((((7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B9; }
$l3 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l2 = ($l2 << (8 & 63)) | ((($l1 >> 56) & 255));
$l5 = $l5 << (3 & 63);
$l6 = -1 << ($l5 & 63);
$l1 = (($l1 & ($l6 ^ -1)) | (46 << ($l5 & 63))) | (($l6 & $l1) << (8 & 63));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
goto B3;
B9:
$l6 = $l5 << (3 & 63);
if ((((15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B22; }
$l3 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l5 = (\is_int($v64 = $l6 + -64) ? $v64 : namespace\__add64($l6, -64));
$l6 = -1 << ($l5 & 63);
$l2 = (($l2 & ($l6 ^ -1)) | (46 << ($l5 & 63))) | (($l6 & $l2) << (8 & 63));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
goto B3;
B22:
$l5 = $l6 & 56;
$l6 = -1 << ($l5 & 63);
$l3 = (($l3 & ($l6 ^ -1)) | (46 << ($l5 & 63))) | (($l6 & $l3) << (8 & 63));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
goto B3;
B6:
$l4 = ((\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4))) << (3 & 63);
$l7 = (\is_int($v64 = 48 - $l4) ? $v64 : namespace\__sub64(48, $l4));
$l6 = (\is_int($v64 = $l4 + 16) ? $v64 : namespace\__add64($l4, 16));
$l3 = (namespace\__shru64($l2, $l7)) | ($l3 << ($l6 & 63));
$l2 = (namespace\__shru64($l1, $l7)) | ($l2 << ($l6 & 63));
$l1 = ((namespace\__add64((65536 << ($l4 & 63)), 4611686018427387888)) & 3472328296227679792) | ($l1 << ($l6 & 63));
$l4 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
B3:
namespace\__storeI64($l0 + 24, $l4);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0, $l1);
}
}
