<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2393 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI328U($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadF64($l4 + 8);
$t3 = __loadF64($l4 + 72);
$t4 = __loadF64($l4 + 16);
$t5 = __loadF64($l4 + 24);
F2395::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $t2, $t3, $t4, $t5, 1, 0, 0);
__storeI328($l5, 1);
__copy($__bloodpdfEngineM, $l0, $l5, 3136);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 3136) & 0xFFFFFFFF;
}
}
