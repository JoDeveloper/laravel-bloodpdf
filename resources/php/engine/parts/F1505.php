<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1505 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B3; }
if (((((int)(($l6 === 0))) === 0))) { goto B6; }
namespace\__storeI328($l0, 0);
return;
B6:
$t2 = (int)(($l1 < $l2));
$l2 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
if ((($t2 !== ((int)(($l2 < 0)))))) { goto B2; }
F1871::run($l7, $l2, $l4, $l5, $l6);
namespace\__storeI328($l0, 1);
return;
B3:
$l2 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l7, ($l3 + (((($l2 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
return;
B20:
if ((($l6 === 0))) { goto B28; }
namespace\__copy($__bloodpdfEngineM, $l7, ($l5 + (((((namespace\__remu64(((\is_int($v64 = $l2 - $l4) ? $v64 : namespace\__sub64($l2, $l4))), $l6)) & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
namespace\__storeI328($l0, 1);
return;
B28:
namespace\__storeI328($l0, 0);
return;
B2:
namespace\f45(901771476, 15);
namespace\__trap();
}
}
