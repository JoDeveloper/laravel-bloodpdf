<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2740 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI328U($l1));
if (($l5 & 1)) { goto B9; }
F2744::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l2, $l3, $l2, $l4);
$l3 = (namespace\__loadI64($l6 + 80));
$l4 = (namespace\__loadI64($l6 + 72));
if ((((namespace\__loadI328U($l6 + 64)) === 0))) { goto B17; }
F2741::run(($l6 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0, 0);
$l8 = (namespace\__loadI64($l6 + 56));
$l2 = (namespace\__loadI64($l6 + 48));
goto B7;
B17:
$l8 = 0;
if (((((namespace\__loadI328U($l6 + 88)) & 1) === 0))) { goto B8; }
B9:
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
F2744::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l2, $l8, $l2, $l4);
$l3 = (namespace\__loadI64($l6 + 80));
$l8 = (\is_int($v64 = $l8 - $l3) ? $v64 : namespace\__sub64($l8, $l3));
$l4 = (namespace\__loadI64($l6 + 72));
if ((((namespace\__loadI328U($l6 + 64)) !== 1))) { goto B8; }
F2741::run($l6, $l1, $l2, $l3, $l4, $l8, 1);
$l8 = (namespace\__loadI64($l6 + 8));
$l2 = (namespace\__loadI64($l6));
goto B7;
B8:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B50; }
F2743::run(($l6 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l8);
$l8 = (namespace\__loadI64($l6 + 40));
if ((((namespace\__loadI64($l6 + 32)) === 0))) { goto B50; }
$l2 = 1;
goto B7;
B50:
F2610::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l4, $l8, (($l7 === 45)) ? (PHP_INT_MIN) : 0);
$l8 = (namespace\__loadI64($l6 + 24));
$l2 = (namespace\__loadI64($l6 + 16));
B7:
namespace\__storeI64($l0, $l2);
namespace\__storeI64($l0 + 8, $l8);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
