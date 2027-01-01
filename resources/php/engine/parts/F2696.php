<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2696 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineG0;
$l12 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__storeI64($l12 + 24, $l9);
namespace\__storeI64($l12 + 16, $l8);
namespace\__storeI32($l12 + 8, $l7);
if ((($l3 !== 0))) { goto B8; }
$l3 = (F2685::run($l0, $l1, $l2, $l4, ($l12 + 8) & 0xFFFFFFFF, $l11));
if (((((int)(($l3 === 0))) === 0))) { goto B8; }
$t3 = namespace\__loadI32($l12 + 8);
$t4 = namespace\__loadI64($l12 + 16);
$t5 = namespace\__loadI64($l12 + 24);
F2690::run($t3, $t4, $t5);
$l1 = 0;
goto B7;
B8:
$l3 = (F2614::run($l0, $l1, $l3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B22; }
$l7 = (namespace\__loadI328U((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l7 === 125))) { goto B27; }
if ((($l7 !== 44))) { goto B22; }
$t11 = namespace\__loadI32($l12 + 8);
$t12 = namespace\__loadI64($l12 + 16);
$t13 = namespace\__loadI64($l12 + 24);
$l1 = (F2695::run($l0, $l1, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)), $l4, $l5, $l6, $t11, $t12, $t13, $l10, $l11));
goto B7;
B27:
$t15 = namespace\__loadI32($l12 + 8);
$t16 = namespace\__loadI64($l12 + 16);
$t17 = namespace\__loadI64($l12 + 24);
F2694::run($l5, $l6, $t15, $t16, $t17, $l10);
$l1 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
goto B7;
B22:
$t18 = namespace\__loadI32($l12 + 8);
$t19 = namespace\__loadI64($l12 + 16);
$t20 = namespace\__loadI64($l12 + 24);
F2690::run($t18, $t19, $t20);
namespace\__storeI328($l11 + 24, 5);
$l1 = 0;
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI64($l11, $l3);
B7:
$__bloodpdfEngineG0 = ($l12 + 32) & 0xFFFFFFFF;
return $l1;
}
}
