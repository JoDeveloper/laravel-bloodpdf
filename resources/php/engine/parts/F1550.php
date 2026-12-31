<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1550 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l4 = __fdiv(($l1 + (16.0)), (116.0));
$l3 = $l4 + (__fdiv($l3, (-200.0)));
$l5 = $l3 * ($l3 * $l3);
do {
$l2 = (__fdiv($l2, (500.0))) + $l4;
$l6 = $l2 * ($l2 * $l2);
$t0 = ($l6 > (0.008856451679035631));
if ($t0) { break 1; }
$l6 = __fdiv((($l2 * (116.0)) + (-16.0)), (903.2962962962963));
} while (false);
do {
$t1 = ($l5 > (0.008856451679035631));
if ($t1) { break 1; }
$l5 = __fdiv((($l3 * (116.0)) + (-16.0)), (903.2962962962963));
} while (false);
__storeF64($l0 + 16, $l5 * (0.8251046025104602));
__storeF64($l0, $l6 * (0.9642956764295677));
__storeF64($l0 + 8, (($l1 > (8.0))) ? ($l4 * ($l4 * $l4)) : (__fdiv($l1, (903.2962962962963))));
}
}
