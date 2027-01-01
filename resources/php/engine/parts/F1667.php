<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1667 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
if ((($l3 === 0))) { goto B7; }
F282::run(($l4 + 8) & 0xFFFFFFFF, 96, $l3, 2795045457);
$l5 = (namespace\__loadI32($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 16));
B7:
namespace\__store24($l4 + 200, $l6, 0, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B20; }
$t4 = F68::run(($l4 + 200) & 0xFFFFFFFF, 96, 2795045457);
namespace\__copy($__bloodpdfEngineM, $t4, $l2, 96);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 96) & 0xFFFFFFFF;
continue 1;
}
B20:
namespace\__fill($__bloodpdfEngineM, ($l4 + 152) & 0xFFFFFFFF, 0, 48);
namespace\__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, $l1, 104);
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4 + 216)));
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l4 + 208)));
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l4 + 200)));
F1670::run($l0, ($l4 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
}
}
