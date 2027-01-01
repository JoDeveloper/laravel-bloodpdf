<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2492 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
do {
$l5 = sqrt((($l1 * $l1) + ($l2 * $l2)));
$t0 = (((int)(($l5 > (1.0E-6)))) === 0);
if ($t0) { break 1; }
$l3 = __fdiv($l2, $l5);
$l4 = __fdiv($l1, $l5);
} while (false);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l4);
}
}
