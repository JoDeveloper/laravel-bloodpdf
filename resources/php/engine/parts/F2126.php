<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2126 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__storeI32($l3 + 24, 0);
namespace\__storeI64($l3 + 16, 0);
$l1 = ($l1 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B8; }
F2124::run(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, $l1);
namespace\__storeI32($l3 + 24, (namespace\__loadI32($l3 + 12)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l3 + 4)));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
B8:
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l3 + 24)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 16)));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
