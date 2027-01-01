<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2429 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F500::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2);
__storeI64($l4 + 2704, 0);
__storeI32($l4 + 3032, 0);
__storeI64($l4 + 2711, 0);
__storeI64($l4 + 2720, 0);
__storeI64($l4 + 2727, 0);
__storeI64($l4 + 2736, 0);
__storeI64($l4 + 2743, 0);
__storeI64($l4 + 2752, 0);
__storeI64($l4 + 2759, 0);
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
__storeI328($l4 + 3046, 1);
} while (false);
$t1 = __loadF64($l4 + 2832);
$l5 = $t1;
$t2 = F139::run($l1, ($l4 + 8) & 0xFFFFFFFF);
$l1 = $t2;
__storeF64($l0 + 8, $l5);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 3136) & 0xFFFFFFFF;
}
}
