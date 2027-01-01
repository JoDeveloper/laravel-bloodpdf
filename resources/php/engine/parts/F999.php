<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F999 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1955::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = __loadF64($l2 + 8);
$t1 = F1636::run($t0 * (255.0));
$l3 = $t1;
$t2 = __loadF64($l2 + 16);
$t3 = F1636::run($t2 * (255.0));
$l4 = $t3;
$t4 = __loadF64($l2 + 24);
$t5 = F1636::run($t4 * (255.0));
$l5 = $t5;
$t6 = __loadF64($l1 + 24);
$t7 = F1636::run($t6 * (255.0));
__storeI328($l0 + 3, $t7);
__storeI328($l0 + 2, $l5);
__storeI328($l0 + 1, $l4);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
