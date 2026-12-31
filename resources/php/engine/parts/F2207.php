<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2207 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = 0;
do {
$l3 = $l1 * (0.6366197723675814);
$l3 = __ftrunc(($l3 + ((($l3 < (0.0))) ? (-0.5) : (0.5))));
$l4 = $l3 * (-9.920935739593517E-10);
$l5 = $l1 + ($l3 * (-1.570796325802803));
$l1 = $l4 + $l5;
$t0 = (((int)(((\abs($l1)) >= (3.0517578125E-5)))) === 0);
if ($t0) { break 1; }
$l6 = $l1 - $l5;
$l5 = ((($l4 - $l6) + ($l5 - ($l1 - $l6))) + ($l3 * (-5.721188709663575E-18))) + ($l3 * (-1.6446256936324258E-26));
$l4 = $l1 + $l5;
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 24, $l5 - ($l4 - $l1));
$l2 = 1;
} while (false);
__storeI328($l0 + 8, $l2);
__storeF64($l0, $l3);
}
}
