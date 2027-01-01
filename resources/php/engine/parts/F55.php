<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F55 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (namespace\__loadI32(0 + 1297800));
if ((($l1 === 0))) { goto B3; }
if (((((namespace\__loadI64($l1 + 8)) ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN)))) { goto B3; }
$t4 = namespace\__loadI32($l1);
namespace\__storeI32(0 + 1297800, $t4);
$t5 = namespace\__loadI32($l1 + 16);
$t6 = namespace\__loadI64($l1 + 24);
$t7 = namespace\__loadI32($l1 + 32);
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$t7])($t5, $t6);
continue 1;
}
B3:
namespace\__storeI64(0 + 1297808, $l0);
}
}
