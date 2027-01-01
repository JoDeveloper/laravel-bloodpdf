<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1867 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 8);
$l7 = 0;
if (((F2082::run($l1, $l2, $l3, $l4, $l5, 1.0, 0.0, 0.0, 1.0, 0, ($l6 + 8) & 0xFFFFFFFF)) & 1)) { goto B10; }
if ((((namespace\__loadI64($l6 + 24)) === 0))) { goto B9; }
namespace\f85((namespace\__loadI6432U($l6 + 8)));
goto B9;
B10:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 8)));
$l7 = 1;
B9:
namespace\__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
