<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1833 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadF64($l4);
$l6 = $t0;
do {
do {
$t1 = __loadI328U($l4 + 12);
$l7 = $t1;
$t2 = ($l7 !== 2);
if ($t2) { break 1; }
__storeF64($l5 + 16, $l6);
__storeF64($l5, $l1);
__storeF64($l5 + 8, $l2);
__storeF64($l5 + 24, $l3 - $l2);
$t3 = __loadI32($l4 + 8);
F1817::run($l0, $l5, $t3);
break 2;
} while (false);
$l1 = $l1 + ($l6 * (0.5));
$t4 = __loadI32($l4 + 8);
F1938::run($l0, $l1, $l2, $l1, $l3, $t4, $l6, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
