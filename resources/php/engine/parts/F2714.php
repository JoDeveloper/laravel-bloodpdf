<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2714 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l3 = (F2717::run($l1, $l2, $l3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l5 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l5 !== 46))) { goto B11; }
F2715::run($l4, $l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)), 0);
$l3 = (namespace\__loadI64($l4 + 8));
$l2 = (namespace\__loadI64($l4));
goto B5;
B11:
if (((($l5 & 223) !== 69))) { goto B6; }
F2716::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
$l3 = (namespace\__loadI64($l4 + 24));
$l2 = (namespace\__loadI64($l4 + 16));
goto B5;
B6:
$l2 = 0;
B5:
namespace\__storeI64($l0, $l2);
namespace\__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
