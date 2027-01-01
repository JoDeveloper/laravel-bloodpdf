<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2639 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 2;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
if ((((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B6; }
$l6 = 1;
$l3 = (F2632::run($l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1))));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
if ((((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B17; }
$l5 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l6 = 0;
goto B6;
B17:
F2638::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, 1, ($l4 + 31) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 16));
$l6 = (namespace\__loadI64($l4 + 8));
B6:
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
