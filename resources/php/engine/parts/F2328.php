<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2328 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 4848));
if ((($l3 === 0))) { goto B7; }
$l4 = (namespace\__loadI64($l1 + 4856));
$l5 = (namespace\__loadI32($l1 + 4840));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
namespace\__copy($__bloodpdfEngineM, ($l2 + 200) & 0xFFFFFFFF, ($l5 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 192))) & 0xFFFFFFFF, 192);
if ((($l4 !== 0))) { goto B18; }
namespace\__store24($l2 + 392, 0, $l3, $l5);
F1201::run(($l2 + 392) & 0xFFFFFFFF, $l3, $l3, 1627311993);
$l3 = (namespace\__loadI64($l2 + 400));
$l5 = (namespace\__loadI32($l2 + 392));
namespace\__storeI64($l1 + 4856, (namespace\__loadI64($l2 + 408)));
namespace\__storeI32($l1 + 4844, 0);
namespace\__storeI32($l1 + 4840, $l5);
F2667::run(($l2 + 200) & 0xFFFFFFFF);
B18:
namespace\__storeI64($l1 + 4848, $l3);
$l1 = ($l2 + 8) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l1, ($l2 + 200) & 0xFFFFFFFF, 192);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, $l1, 192);
goto B6;
B7:
namespace\__storeI328($l0, 0);
B6:
$__bloodpdfEngineG0 = ($l2 + 416) & 0xFFFFFFFF;
}
}
