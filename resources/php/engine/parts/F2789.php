<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2789 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 24, $l4);
namespace\__storeI64($l6 + 16, $l3);
namespace\__storeI64($l6 + 8, $l2);
$l3 = (namespace\__loadI64($l0 + 8));
$l4 = (namespace\__loadI64($l1));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = (\is_int($v64 = $l4 + $l5) ? $v64 : namespace\__add64($l4, $l5));
$l4 = ((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? -1 : $l5;
goto B7;
B8:
$t3 = namespace\__loadI32($l0);
$t4 = namespace\__loadI64($l0 + 8);
$l3 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
F2608::run($t3, $t4, $l4, ($l6 + 8) & 0xFFFFFFFF, 24, 0, ((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l5 : $l3);
$l4 = (\is_int($v64 = $l4 + $l5) ? $v64 : namespace\__add64($l4, $l5));
B7:
namespace\__storeI64($l1, $l4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
