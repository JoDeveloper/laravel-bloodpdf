<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1354 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, 6);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, 265467);
F297::run(($l4 + 160) & 0xFFFFFFFF, $l1, ($l4 + 216) & 0xFFFFFFFF);
$t0 = F302::run(($l4 + 160) & 0xFFFFFFFF, 1.0);
$l5 = $t0;
do {
$t1 = __loadI328U($l4 + 160);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F292::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 144, 5);
__storeI32($l4 + 140, 0);
__storeI32($l4 + 136, 266886);
F297::run(($l4 + 80) & 0xFFFFFFFF, $l1, ($l4 + 136) & 0xFFFFFFFF);
$t3 = F302::run(($l4 + 80) & 0xFFFFFFFF, 0.0);
$l6 = $t3;
do {
$t4 = __loadI328U($l4 + 80);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F292::run(($l4 + 80) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 18);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, 271208);
F297::run($l4, $l1, ($l4 + 56) & 0xFFFFFFFF);
$t6 = F302::run($l4, 0.8);
$l7 = $t6;
do {
$t7 = __loadI328U($l4);
$t8 = ($t7 < 2);
if ($t8) { break 1; }
F292::run($l4);
} while (false);
$t9 = F319::run(1.0, $l5);
$t10 = $l3 * $l7;
$l3 = $t9;
$l5 = __fdiv($t10, $l3);
__storeF64($l0 + 8, $l5);
__storeF64($l0, ((($l6 + (0.5)) - ($l3 * (0.5))) * $l5) + $l2);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
