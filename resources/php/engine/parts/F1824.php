<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1824 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l3 <= (0.01));
if ($t0) { break 1; }
$t1 = __loadF64($l4);
$l6 = $t1;
do {
$t2 = __loadI328U($l4 + 12);
$l7 = $t2;
$t3 = ($l7 !== 2);
if ($t3) { break 1; }
__storeF64($l5 + 24, $l6);
__storeF64($l5 + 16, $l3);
__storeF64($l5 + 8, $l2);
__storeF64($l5, $l1);
$t4 = __loadI32($l4 + 8);
F1814::run($l0, $l5, $t4);
break 2;
} while (false);
$l2 = $l2 + ($l6 * (0.5));
$t5 = __loadI32($l4 + 8);
F1934::run($l0, $l1, $l2, $l1 + $l3, $l2, $t5, $l6, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
