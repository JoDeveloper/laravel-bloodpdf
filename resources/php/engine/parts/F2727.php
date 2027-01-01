<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2727 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((($l2 !== 0))) { goto B11; }
$l2 = 1;
goto B10;
B11:
$l5 = (namespace\__loadI328U($l1));
$l6 = ($l5 + 4294967253) & 0xFFFFFFFF;
$l4 = ((int)((($l6 & 253) === 0)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B17; }
$l6 = $l6 & 4294967293;
$l7 = (\is_int($v64 = $l2 - $l4) ? $v64 : namespace\__sub64($l2, $l4));
if ((($l7 === 8))) { goto B25; }
if ((((($l7 & 0xFFFFFFFF)) !== 3))) { goto B17; }
$l6 = ($l1 + ((int)((($l6 & 255) === 0)))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U((($l6 + 2) & 0xFFFFFFFF))) | 32;
$l9 = (namespace\__loadI328U((($l6 + 1) & 0xFFFFFFFF))) | 32;
$l6 = ((namespace\__loadI328U($l6)) | 32) & 255;
if ((($l6 !== 105))) { goto B36; }
if (((($l9 & 255) !== 110))) { goto B36; }
if (((($l8 & 255) !== 102))) { goto B36; }
$l4 = ((($l5 & 255) === 45)) ? -4503599627370496 : 9218868437227405312;
$l2 = 0;
goto B10;
B36:
if ((($l6 !== 110))) { goto B17; }
if (((($l9 & 255) !== 97))) { goto B17; }
if (((($l8 & 255) !== 110))) { goto B17; }
$l4 = ((($l5 & 255) === 45)) ? -2251799813685248 : 9221120237041090560;
$l2 = 0;
goto B10;
B25:
if (((((namespace\__loadI64((($l1 + ((int)((($l6 & 255) === 0)))) & 0xFFFFFFFF))) & -2314885530818453537) !== 6436850368004902473))) { goto B17; }
$l4 = ((($l5 & 255) === 45)) ? -4503599627370496 : 9218868437227405312;
$l2 = 0;
goto B10;
B17:
F2728::run($l3, $l1, $l2, $l4, ((($l5 & 255) === 45)) ? (-1.0) : (1.0));
$l4 = (namespace\__loadI64($l3 + 8));
$l2 = (namespace\__loadI64($l3));
B10:
namespace\__storeI64($l0, $l2);
namespace\__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
