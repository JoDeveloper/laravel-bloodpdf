<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F193 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((namespace\__loadI328U($l1)) !== 4))) { goto B5; }
$t2 = namespace\__loadI64($l1 + 16);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B5; }
$t4 = namespace\__loadI32($l1 + 8);
namespace\__copy($__bloodpdfEngineM, ($l3 + 72) & 0xFFFFFFFF, ($t4 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
if ((((namespace\__loadI328U($l3 + 72)) < 2))) { goto B14; }
F244::run(($l3 + 72) & 0xFFFFFFFF);
B14:
$l1 = ($l3 + 16) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l1, ($l3 + 72) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l0, $l1, 56);
goto B4;
B5:
namespace\__storeI328($l0, 0);
B4:
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
