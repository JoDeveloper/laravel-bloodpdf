<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2692 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = (F2661::run($l0, $l1, $l2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B6; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B6; }
$l9 = (namespace\__loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((F2690::run($l9, $l3)) & 1) === 0))) { goto B6; }
F642::run(($l6 + 8) & 0xFFFFFFFF, ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l2) ? $v64 : namespace\__sub64($l8, $l2)), 2414365139);
$l2 = (namespace\__loadI64($l6 + 8));
$l1 = (namespace\__loadI64($l6 + 16));
$l7 = (namespace\__loadI64($l6 + 24));
$l0 = (namespace\f74($l4, 56, 2414365139));
namespace\__storeI64($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI328($l0, 2);
namespace\__storeI328($l5, $l9);
$l7 = $l8;
B6:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l7;
}
}
