<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2735 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((!(($l5 ^ \PHP_INT_MIN) < (10000 ^ \PHP_INT_MIN)))) { goto B7; }
$l6 = $l6 | 9218868437227405312;
goto B6;
B7:
if ((!((-54 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B6; }
$l8 = namespace\__add64((namespace\__sub64(((($l3 >> 63) & 1)), $l5)), 9);
$l5 = namespace\__shru64($l3, $l8);
$l8 = (-1 << ($l8 & 63)) ^ -1;
$l3 = $l3 & $l8;
if ((((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
if ((($l3 !== 0))) { goto B20; }
if (((($l5 & 3) === 1))) { goto B19; }
B20:
if (((($l4 ^ \PHP_INT_MIN) < (-2 ^ \PHP_INT_MIN)))) { goto B28; }
if ((($l3 === $l8))) { goto B19; }
B28:
$l6 = (namespace\__shru64(((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1))), 1)) | $l6;
goto B6;
B19:
F2736::run($l7, $l1, $l2);
$l6 = (namespace\__loadI64($l7 + 8));
$l5 = (namespace\__loadI64($l7));
goto B5;
B6:
$l5 = 0;
B5:
namespace\__storeI64($l0, $l5);
namespace\__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
