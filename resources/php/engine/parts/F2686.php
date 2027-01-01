<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2686 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = (F2683::run($l0, $l1, $l2, $l3, $l6));
if ((($l9 === 0))) { goto B10; }
$l8 = 0;
namespace\__zero24($l7 + 24);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI64($l7 + 16, 0);
$l10 = 0;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B24; }
if ((((namespace\__loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 125))) { goto B27; }
$l0 = (namespace\f74($l5, 56, 1482472315));
namespace\__storeI328($l0, 5);
namespace\__fill($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, 0, 48);
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
goto B10;
B27:
if ((($l4 === 0))) { goto B24; }
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
$l2 = (((1541 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? 256 : ((namespace\__divu(((($l2 & 0xFFFFFFFF)) & 65535), 6)));
if ((($l2 === 0))) { goto B23; }
$l8 = ((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l2 : $l4;
F857::run(($l7 + 24) & 0xFFFFFFFF, $l8);
F2191::run($l7, $l8);
$l8 = (namespace\__loadI64($l7 + 16));
$l11 = (namespace\__loadI64($l7 + 8));
$l10 = (namespace\__loadI32($l7));
$l12 = (namespace\__loadI64($l7 + 40));
$l13 = (namespace\__loadI64($l7 + 32));
$l14 = (namespace\__loadI32($l7 + 24));
goto B23;
B24:
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
B23:
$l8 = (F2688::run($l0, $l1, $l9, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)), $l14, $l13, $l12, $l10, $l11, $l8, $l5, $l6));
B10:
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return $l8;
}
}
