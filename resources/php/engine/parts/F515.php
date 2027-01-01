<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F515 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l2 === 0))) { goto B8; }
$l5 = (namespace\__loadI64($l0 + 8));
$l6 = (namespace\__loadI64($l0 + 16));
$l7 = (namespace\__loadI32($l0));
if ((($l7 === 0))) { goto B15; }
if ((($l6 < 1))) { goto B15; }
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 - $l5) ? $v64 : namespace\__sub64($l6, $l5))), $l2))) { goto B15; }
$l8 = ($l2 & 0xFFFFFFFF);
if ((($l8 === 0))) { goto B26; }
namespace\__copy($__bloodpdfEngineM, ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l8);
B26:
namespace\__storeI64($l0 + 8, (\is_int($v64 = $l5 + $l2) ? $v64 : namespace\__add64($l5, $l2)));
goto B8;
B15:
namespace\__storeI64($l4 + 40, $l6);
namespace\__storeI64($l4 + 32, $l5);
namespace\__storeI32($l4 + 24, $l7);
namespace\__storeI32($l4 + 28, (namespace\__loadI32($l0 + 4)));
F93::run($l4, (($l4 + 24) & 0xFFFFFFFF), $l1, $l2, $l3);
$l1 = (namespace\__loadI32($l4));
$l7 = (namespace\__loadI32($l4 + 4));
$l2 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l7);
namespace\__storeI32($l0, $l1);
B8:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
