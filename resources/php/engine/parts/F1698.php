<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1698 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 8816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F365::run(($l2 + 5880) & 0xFFFFFFFF, $l0, $l1);
F1063::run(($l2 + 2944) & 0xFFFFFFFF, ($l2 + 5880) & 0xFFFFFFFF);
__storeI328($l2 + 5795, 0);
$t0 = F1799::run(($l2 + 5880) & 0xFFFFFFFF, $l1, ($l2 + 2944) & 0xFFFFFFFF);
$l1 = $t0;
F918::run(($l2 + 5880) & 0xFFFFFFFF);
__storeI32($l2 + 5748, $l1);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 2944) & 0xFFFFFFFF, 2936);
$t1 = F168::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t1;
$__bloodpdfEngineG0 = ($l2 + 8816) & 0xFFFFFFFF;
return $l1;
}
}
