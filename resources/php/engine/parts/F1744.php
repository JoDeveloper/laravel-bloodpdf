<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1744 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
namespace\f93(($l2 + 24) & 0xFFFFFFFF, $l3);
$t2 = namespace\__loadI32($l1);
$l1 = ($l4) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B14; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\ord($__bloodpdfEngineM[$addr]));
namespace\f95(($l2 + 24) & 0xFFFFFFFF, ((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l4 | 32) : $l4);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B14:
F734::run($l2, ($l2 + 24) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l2 + 4));
$l3 = (namespace\__loadI64($l2 + 8));
$l5 = (namespace\__loadI64($l2 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l2)));
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
