<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2474 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 24);
$l3 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l2 : $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B9; }
$t1 = namespace\__loadI32($l1);
F1070::run(($l4 + 24) & 0xFFFFFFFF, $t1);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
B9:
F734::run($l4, ($l4 + 24) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l4 + 4));
$l3 = (namespace\__loadI64($l4 + 8));
$l2 = (namespace\__loadI64($l4 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l4)));
namespace\__storeI64($l0 + 16, $l2);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
