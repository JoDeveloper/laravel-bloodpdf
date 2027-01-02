<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1781 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f94($l0, 1062309, 5);
namespace\__storeI64($l2 + 24, 0);
$t0 = namespace\__loadI32($l1);
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (int)(($l3 < -6917529027641081856));
namespace\__storeI32($l2 + 8, ($l4) ? $l1 : $t0);
$t2 = namespace\__loadI64($l1 + 8);
namespace\__storeI64($l2 + 16, ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (F728::run(($l2 + 8) & 0xFFFFFFFF));
if ((($l1 === 1114112))) { goto B16; }
F1783::run($l0, $l1);
continue 1;
}
B16:
namespace\f95($l0, 62);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
