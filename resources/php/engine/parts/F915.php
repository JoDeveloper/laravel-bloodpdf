<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F915 {
public static function run($l0, $l1) {
$l2 = (namespace\__loadI32($l0 + 96));
if ((($l2 !== 4294967295))) { goto B1; }
$l2 = (namespace\__loadI32($l1 + 160));
namespace\__storeI32($l0 + 96, $l2);
$l0 = (namespace\f249(($l1 + 152) & 0xFFFFFFFF, 88, 4140070261));
namespace\__storeI64($l0 + 80, -1);
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI328($l0, 0);
$t4 = namespace\__loadI64($l1 + 160);
namespace\__storeI64($l1 + 160, (\is_int($v64 = $t4 + 1) ? $v64 : namespace\__add64($t4, 1)));
B1:
return $l2;
}
}
