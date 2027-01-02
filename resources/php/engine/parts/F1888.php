<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1888 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (((((int)(($l4 === 0))) === 0))) { goto B1; }
namespace\__fill($__bloodpdfEngineM, $l0, 0, 64);
return;
B1:
if ((($l1 > -1))) { goto B8; }
$l1 = namespace\__rems64((namespace\__sub64($l4, (namespace\__remu64(((\is_int($v64 = 0 - $l1) ? $v64 : namespace\__sub64(0, $l1))), $l4)))), $l4);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B7; }
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + (((($l1 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
return;
B8:
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + (((((namespace\__remu64(((($l1 < $l2)) ? 0 : ((\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2)))), $l4)) & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
return;
B7:
namespace\f48(1576976669, 30);
namespace\__trap();
}
}
