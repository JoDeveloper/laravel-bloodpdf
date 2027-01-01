<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1716 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
if ((($l4 === 0))) { goto B7; }
F282::run(($l5 + 8) & 0xFFFFFFFF, 96, $l4, 3981850977);
$l6 = (namespace\__loadI32($l5 + 8));
$l7 = (namespace\__loadI64($l5 + 16));
B7:
namespace\__store24($l5 + 136, $l7, 0, $l6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B20; }
$t4 = F68::run(($l5 + 136) & 0xFFFFFFFF, 96, 3981850977);
namespace\__copy($__bloodpdfEngineM, $t4, $l3, 96);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = ($l3 + 96) & 0xFFFFFFFF;
continue 1;
}
B20:
namespace\__copy($__bloodpdfEngineM, ((($l5 + 28) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, $l2, 104);
$l3 = (namespace\f74($l0, 184, 3981850977));
namespace\__storeI32($l3, $l1);
namespace\__copy($__bloodpdfEngineM, ($l3 + 4) & 0xFFFFFFFF, ($l5 + 28) & 0xFFFFFFFF, 108);
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l5 + 152)));
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l5 + 144)));
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l5 + 136)));
namespace\__fill($__bloodpdfEngineM, ($l3 + 136) & 0xFFFFFFFF, 0, 48);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
