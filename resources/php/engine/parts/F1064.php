<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1064 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0.0;
$l7 = 0.0;
$t0 = __loadF64($l4);
$t1 = __loadF64($l0 + 8);
$t2 = F638::run($l0, $l1, $t1);
$t3 = __loadF64($l3);
$l6 = $t3;
$t4 = F152::run($t0, $t2 + $l6);
__storeF64($l4, $t4);
$t5 = __loadI328U($l5);
$t6 = __loadF64($l0 + 24);
$l7 = $t6;
$l4 = (int)(($l7 > (0.0)));
__storeI328($l5, $t5 | $l4);
do {
do {
$t7 = $l4;
if ($t7) { break 1; }
$t8 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
__storeF64($l3, $l2 + ($l6 + $l7));
} while (false);
}
}
