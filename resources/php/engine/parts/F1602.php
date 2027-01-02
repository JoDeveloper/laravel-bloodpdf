<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1602 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((($l1 & 1) === 0))) { goto B6; }
$l3 = (namespace\__loadI64($l0 + 4624));
if ((($l3 === 0))) { goto B6; }
$l4 = (namespace\__loadI64($l0 + 4632));
$l1 = (namespace\__loadI32($l0 + 4616));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
namespace\__copy($__bloodpdfEngineM, ($l2 + 120) & 0xFFFFFFFF, ($l1 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
if ((($l4 !== 0))) { goto B19; }
namespace\__store24($l2, 0, $l3, $l1);
F2157::run($l2, $l3, $l3);
$l3 = (namespace\__loadI64($l2 + 8));
$l1 = (namespace\__loadI32($l2));
namespace\__storeI64($l0 + 4632, (namespace\__loadI64($l2 + 16)));
namespace\__storeI32($l0 + 4620, 0);
namespace\__storeI32($l0 + 4616, $l1);
namespace\f115(($l2 + 120) & 0xFFFFFFFF);
B19:
namespace\__storeI64($l0 + 4624, $l3);
$l0 = ($l2 + 7) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 120) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, $l0, 56);
namespace\f64(($l2 + 64) & 0xFFFFFFFF);
B6:
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
}
}
