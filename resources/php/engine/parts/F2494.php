<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2494 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 3168) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((namespace\__loadI328U($l0)))) { goto B4; }
$t2 = namespace\__loadF64($l4 + 8);
$t3 = namespace\__loadF64($l4 + 72);
$t4 = namespace\__loadF64($l4 + 16);
$t5 = namespace\__loadF64($l4 + 24);
F2496::run(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $t2, $t3, $t4, $t5, 1, 0, 0);
namespace\__storeI328($l5 + 8, 1);
namespace\__copy($__bloodpdfEngineM, $l0, ($l5 + 8) & 0xFFFFFFFF, 3160);
B4:
$__bloodpdfEngineG0 = ($l5 + 3168) & 0xFFFFFFFF;
}
}
