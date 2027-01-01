<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2743 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 1;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
if (((((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 223) === 69))) { goto B11; }
$l2 = $l3;
goto B8;
B11:
$l6 = 1;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B19; }
$l2 = $l3;
goto B8;
B19:
$l7 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l3 = namespace\__add64($l3, (((int)((((($l7 + 4294967253) & 0xFFFFFFFF) & 253) === 0)))));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B26; }
$l8 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
if (((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B33; }
if ((((4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B33; }
$l9 = ((namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF))) ^ 808464432) & ((4294967295 << ((namespace\__mul32((($l8 & 0xFFFFFFFF)), 24)) & 31)) & 0xFFFFFFFF);
if ((((((($l9 + 101058054) & 0xFFFFFFFF) | $l9) & 4042322160) === 0))) { goto B38; }
F2747::run($l5, $l1, $l2, $l3, 0, (int)((($l7 & 255) === 45)));
$l2 = (namespace\__loadI64($l5 + 8));
$l6 = (namespace\__loadI64($l5));
goto B8;
B38:
$l6 = 0;
$l2 = ((namespace\__mul32(((((($l9 * 2561) & 0xFFFFFFFF)) >> (8 & 31)) & 16711935), 6553601)) >> (16 & 31));
$l2 = namespace\__add64((((($l7 & 255) === 45)) ? ((\is_int($v64 = 0 - $l2) ? $v64 : namespace\__sub64(0, $l2))) : $l2), $l4);
goto B8;
B33:
$l9 = ((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l9 & 255) > 9))) { goto B26; }
if ((($l8 !== 1))) { goto B59; }
$l6 = 0;
$l2 = $l9 & 255;
$l2 = namespace\__add64((((($l7 & 255) === 45)) ? ((\is_int($v64 = 0 - $l2) ? $v64 : namespace\__sub64(0, $l2))) : $l2), $l4);
goto B8;
B59:
F2747::run(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)), $l9 & 255, (int)((($l7 & 255) === 45)));
$l1 = (int)(((namespace\__loadI64($l5 + 16)) !== 0));
$t16 = namespace\__loadI64($l5 + 24);
$l2 = namespace\__add64((($l1) ? 0 : $l4), $t16);
$l6 = $l1;
goto B8;
B26:
$l2 = $l3;
B8:
namespace\__storeI64($l0, $l6);
namespace\__storeI64($l0 + 8, $l2);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
