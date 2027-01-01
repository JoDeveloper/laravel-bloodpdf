<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F212 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 === 0))) { goto B10; }
$l4 = (namespace\__loadI32($l0));
$l5 = (namespace\__loadI64($l0 + 8));
$l6 = (\is_int($v64 = $l5 + $l2) ? $v64 : namespace\__add64($l5, $l2));
$l7 = (namespace\__loadI64($l0 + 16));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B15; }
$l8 = $l7 << (1 & 63);
namespace\f78(($l3 + 8) & 0xFFFFFFFF, $l4, $l5, $l7, $l5, ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8, 1, 1657584233);
$l4 = (namespace\__loadI32($l3 + 8));
$l7 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l4);
B15:
namespace\__storeI64($l0 + 8, $l6);
if ((namespace\__ltu64(4294967295, ($l6 | $l5)))) { goto B9; }
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B9; }
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l2) ? $v64 : namespace\__sub64($l7, $l2))), $l5))) { goto B9; }
$l0 = ($l2 & 0xFFFFFFFF);
if ((($l0 === 0))) { goto B10; }
namespace\__copy($__bloodpdfEngineM, ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l0);
B10:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B9:
namespace\f48(828792116, 28);
namespace\__trap();
}
}
