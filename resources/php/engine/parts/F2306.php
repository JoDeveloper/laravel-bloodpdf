<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2306 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadF64($l1 + 232);
$l4 = $t0;
__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l1, 312);
F1392::run(($l3 + 392) & 0xFFFFFFFF);
do {
$t1 = __loadI328U($l3 + 688);
$t2 = __loadI328U($l3 + 680);
$t3 = $t1 | $t2;
if ($t3) { break 1; }
__storeI32($l3 + 685, 4278190080);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 392) & 0xFFFFFFFF, 312);
F75::run($l3, 0, 2, 0, 624, 620923019);
$t4 = __loadI64($l3 + 8);
$l5 = $t4;
$t5 = __loadI32($l3);
$l6 = $t5;
__storeI328($l6, 2);
__storeI328((($l6 + 624) & 0xFFFFFFFF), 25);
__copy($__bloodpdfEngineM, ($l6 + 625) & 0xFFFFFFFF, ($l3 + 41) & 0xFFFFFFFF, 319);
__storeI328((($l6 + 1248) & 0xFFFFFFFF), 3);
__storeI64($l3 + 32, $l5);
__storeI64($l3 + 24, 3);
__storeI32($l3 + 20, 0);
__storeI32($l3 + 16, $l6);
F1710::run($l0, 1, ($l3 + 16) & 0xFFFFFFFF);
__storeF64($l3 + 384, $l4 * (3.0));
$l7 = $l4 + $l4;
$t6 = __loadF64($l1 + 256);
__storeF64($l3 + 376, $l7 + $t6);
$t7 = __loadF64($l1 + 224);
__storeF64($l3 + 368, $t7 - $l7);
$t8 = __loadF64($l1 + 216);
__storeF64($l3 + 360, $t8 - $l4);
F1817::run($l0, ($l3 + 360) & 0xFFFFFFFF, $l2);
F1824::run($l0);
$__bloodpdfEngineG0 = ($l3 + 704) & 0xFFFFFFFF;
}
}
