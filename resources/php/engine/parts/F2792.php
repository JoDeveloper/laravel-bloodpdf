<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2792 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = ($l6 & 0xFFFFFFFF);
if ((($l7 === 0))) { goto B1; }
namespace\__copy($__bloodpdfEngineM, (((\is_int($v64 = $l3 + $l2) ? $v64 : namespace\__add64($l3, $l2))) & 0xFFFFFFFF), ($l5 & 0xFFFFFFFF), $l7);
B1:
$l6 = (\is_int($v64 = $l6 + $l3) ? $v64 : namespace\__add64($l6, $l3));
namespace\__storeI64((((($l1 & 0xFFFFFFFF)) + 8) & 0xFFFFFFFF), $l6);
if ((namespace\__ltu64(($l4 | $l6), 2147483648))) { goto B9; }
namespace\__trap();
B9:
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI6432($l0, $l2);
namespace\__storeI6432($l0 + 4, (($l2 >> 32) & 4294967295));
}
}
