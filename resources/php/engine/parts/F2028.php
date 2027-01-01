<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2028 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 12, 0);
namespace\__storeI32($l6 + 8, 1097352);
namespace\__storeI64($l6 + 20, 0);
namespace\__storeI32($l6 + 28, 0);
namespace\__storeI32($l6 + 4, (namespace\__loadI32($l1 + 3600)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B11; }
F882::run($l1, $l2, $l3, $l5, 1, 0, ($l6 + 4) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B11:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 8)));
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
