<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2068 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0.0;
do {
do {
$t0 = ($l4 <= $l2);
if ($t0) { break 1; }
$t1 = ($l5 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 36);
$t3 = ($t2 === 0);
if ($t3) { break 2; }
$t4 = F104::run(($l1 + 32) & 0xFFFFFFFF, $l6);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 2; }
$t6 = __loadF64($l1 + 8);
$t7 = (((int)(((\abs(($l3 - $t6))) < (0.001)))) === 0);
if ($t7) { break 2; }
$t8 = __loadF64($l1 + 24);
$t9 = (((int)(((\abs(($l5 - $t8))) < (0.001)))) === 0);
if ($t9) { break 2; }
$t10 = __loadF64($l1 + 16);
$l8 = $t10;
$t11 = (((int)(($l4 >= $l8))) === 0);
if ($t11) { break 2; }
$t12 = (((int)(($l2 <= ($l8 + (0.01))))) === 0);
if ($t12) { break 2; }
__storeF64($l1 + 16, $l4);
} while (false);
return;
} while (false);
F2069::run($l0, $l1, $l7);
__storeF64($l1 + 24, $l5);
__storeF64($l1 + 16, $l4);
__storeF64($l1 + 8, $l3);
__storeF64($l1, $l2);
__storeI328($l1 + 36, 1);
$t13 = __loadI32($l6);
__storeI32($l1 + 32, $t13);
}
}
