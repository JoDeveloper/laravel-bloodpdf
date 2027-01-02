<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1050 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 16));
$l5 = (namespace\__loadI64($l0 + 8));
$l6 = ($l3 + 8) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l0));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l8))) { goto B13; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l5 === 0))) { goto B19; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
namespace\__copy($__bloodpdfEngineM, ($l3 + 232) & 0xFFFFFFFF, ($l7 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
if ((($l4 !== 0))) { goto B24; }
namespace\__store24($l3 + 344, 0, $l5, $l7);
namespace\f528(($l3 + 344) & 0xFFFFFFFF, $l5, $l5, 1627311993);
$l5 = (namespace\__loadI64($l3 + 352));
$l7 = (namespace\__loadI32($l3 + 344));
$l4 = (namespace\__loadI64($l3 + 360));
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l7);
F424::run(($l3 + 232) & 0xFFFFFFFF);
B24:
namespace\__storeI64($l0 + 8, $l5);
namespace\__copy($__bloodpdfEngineM, $l6, ($l3 + 232) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, ($l3 + 120) & 0xFFFFFFFF, $l6, 112);
$t9 = namespace\f69($l1, 112, 1724786551);
namespace\__copy($__bloodpdfEngineM, $t9, ($l3 + 120) & 0xFFFFFFFF, 112);
continue 1;
B19:
$l5 = 0;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l3 + 368) & 0xFFFFFFFF;
}
}
