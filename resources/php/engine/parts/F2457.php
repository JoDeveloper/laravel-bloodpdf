<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2457 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l0 + 8));
$l6 = (namespace\__loadI64($l0 + 16));
if ((($l6 < 1))) { goto B9; }
$l7 = (\is_int($v64 = $l5 + $l2) ? $v64 : namespace\__add64($l5, $l2));
if (((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B9; }
$l8 = ($l2 & 0xFFFFFFFF);
if ((($l8 === 0))) { goto B17; }
$t5 = namespace\__loadI32($l0);
namespace\__copy($__bloodpdfEngineM, ($t5 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l8);
B17:
namespace\__storeI64($l0 + 8, $l7);
goto B8;
B9:
namespace\__storeI64($l4 + 40, $l6);
namespace\__storeI64($l4 + 32, $l5);
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l0)));
F224::run($l4, (($l4 + 24) & 0xFFFFFFFF), $l1, $l2, $l3);
$l1 = (namespace\__loadI32($l4));
$l8 = (namespace\__loadI32($l4 + 4));
$l2 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l8);
namespace\__storeI32($l0, $l1);
B8:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
