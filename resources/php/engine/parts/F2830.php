<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2830 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (F2832::run($l1, $l2, $l3));
if (($l4 & 255)) { goto B7; }
if ((($l6 !== $l3))) { goto B7; }
$l3 = (($l3 === $l2)) ? 1 : 2;
$l6 = 0;
goto B6;
B7:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B16; }
if (((((namespace\__loadI328U((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 223) !== 69))) { goto B16; }
F2831::run($l5, $l1, $l2, $l6);
$l6 = (namespace\__loadI64($l5 + 8));
$l3 = (namespace\__loadI64($l5));
goto B6;
B16:
$l3 = 0;
B6:
namespace\__storeI64($l0, $l3);
namespace\__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
