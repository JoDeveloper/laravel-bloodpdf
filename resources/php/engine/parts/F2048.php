<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2048 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((($l1 < 0))) { goto B11; }
F738::run($l0, $l1);
goto B10;
B11:
$l1 = (\is_int($v64 = 0 - $l1) ? $v64 : namespace\__sub64(0, $l1));
if ((((9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B17; }
F727::run($l0, (((($l1 & 0xFFFFFFFF)) << (8 & 31)) & 0xFFFFFFFF) | 12333);
goto B10;
B17:
if ((((99 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B24; }
$l3 = ((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$l4 = ((namespace\__loadI328U((($l3 + 1277584) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U((($l3 + 1277585) & 0xFFFFFFFF)));
$l3 = (namespace\__loadI32($l0));
$l6 = (namespace\__loadI64($l0 + 8));
$l1 = (\is_int($v64 = $l6 + 3) ? $v64 : namespace\__add64($l6, 3));
$l7 = (namespace\__loadI64($l0 + 16));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B34; }
$l8 = $l7 << (1 & 63);
namespace\f73(($l2 + 8) & 0xFFFFFFFF, $l3, $l6, $l7, $l6, (($l7 === 0)) ? $l1 : (((($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l8), 1, 1221769007);
$l3 = (namespace\__loadI32($l2 + 8));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l3);
B34:
namespace\__storeI64($l0 + 8, $l1);
$l0 = ($l3 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l0, $l4 | 45);
namespace\__storeI328((($l0 + 2) & 0xFFFFFFFF), $l5);
goto B10;
B24:
F2838::run($l0, $l1, 1);
B10:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
