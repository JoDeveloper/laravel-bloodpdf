<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1029 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f97(($l3 + 24) & 0xFFFFFFFF, $l2 << (1 & 63));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B8; }
$l4 = (namespace\__loadI32($l1));
F1030::run(($l3 + 24) & 0xFFFFFFFF, (($l4 < 1114112)) ? ((((($l4 + 4294909952) & 0xFFFFFFFF) < 4294965248)) ? $l4 : 65533) : 65533);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
B8:
F264::run($l3, ($l3 + 24) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l3 + 4));
$l2 = (namespace\__loadI64($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l3)));
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
