<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1523 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((($l1 & 1) === 0))) { goto B6; }
$l3 = (namespace\__loadI64($l0 + 3304));
if ((($l3 === 0))) { goto B6; }
$l4 = (namespace\__loadI64($l0 + 3312));
$l1 = (namespace\__loadI32($l0 + 3296));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
namespace\__copy($__bloodpdfEngineM, ($l2 + 120) & 0xFFFFFFFF, ($l1 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
if ((($l4 !== 0))) { goto B19; }
namespace\__store24($l2, 0, $l3, $l1);
F2116::run($l2, $l3, $l3);
$l3 = (namespace\__loadI64($l2 + 8));
$l1 = (namespace\__loadI32($l2));
namespace\__storeI64($l0 + 3312, (namespace\__loadI64($l2 + 16)));
namespace\__storeI32($l0 + 3300, 0);
namespace\__storeI32($l0 + 3296, $l1);
namespace\f73(($l2 + 120) & 0xFFFFFFFF);
B19:
namespace\__storeI64($l0 + 3304, $l3);
$l0 = ($l2 + 7) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 120) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, $l0, 56);
namespace\f64(($l2 + 64) & 0xFFFFFFFF);
B6:
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
}
}
