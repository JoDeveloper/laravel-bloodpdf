<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1142 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F1139::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l3);
__storeI328($l7 + 15, 1);
$t0 = __loadF64($l7 + 16);
$t1 = __loadF64($l7 + 24);
$t2 = __loadF64($l7 + 32);
$t3 = __loadF64($l7 + 40);
F1133::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 1, $t0, $t1, $t2, $t3, ($l7 + 15) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
}
}
