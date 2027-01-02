<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1991 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 8));
if ((($l3 === 0))) { goto B7; }
$l4 = (namespace\__loadI64($l1 + 16));
$l5 = (namespace\__loadI32($l1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l5 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
if ((($l4 !== 0))) { goto B18; }
namespace\__store24($l2 + 632, 0, $l3, $l5);
F519::run(($l2 + 632) & 0xFFFFFFFF, $l3, $l3, 1627311993);
$l3 = (namespace\__loadI64($l2 + 640));
$l5 = (namespace\__loadI32($l2 + 632));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 648)));
namespace\__storeI32($l1 + 4, 0);
namespace\__storeI32($l1, $l5);
F1882::run(($l2 + 8) & 0xFFFFFFFF);
B18:
namespace\__storeI328($l0, 0);
namespace\__storeI64($l1 + 8, $l3);
namespace\__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 624);
goto B6;
B7:
namespace\__storeI328($l0, 1);
B6:
$__bloodpdfEngineG0 = ($l2 + 656) & 0xFFFFFFFF;
}
}
