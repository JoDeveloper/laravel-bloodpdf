<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1960 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F375::run($l2, 0.0, 1.0);
$l2 = $t0;
$t1 = F375::run($l3, 0.0, 1.0);
$l3 = $t1;
$l5 = $l2 + $l3;
$t2 = (((int)(($l5 >= (1.0)))) === 0);
if ($t2) { break 1; }
$l2 = __fdiv($l2, $l5);
$l3 = $l2;
$l1 = $l2;
break 2;
} while (false);
F1958::run(($l4 + 8) & 0xFFFFFFFF, $l1, 1.0, 0.5);
$l5 = ((1.0) - $l2) - $l3;
$t3 = __loadF64($l4 + 24);
$l1 = $l2 + ($l5 * $t3);
$t4 = __loadF64($l4 + 16);
$l3 = $l2 + ($l5 * $t4);
$t5 = __loadF64($l4 + 8);
$l2 = $l2 + ($l5 * $t5);
} while (false);
__storeF64($l0 + 16, $l1);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
