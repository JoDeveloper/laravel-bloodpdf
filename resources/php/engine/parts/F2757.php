<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2757 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = 0;
do {
$l3 = ($l1 * (0.6366197723675814)) + (6755399441055744.0);
$l4 = $l3 + (-6755399441055744.0);
$l5 = $l1 + ($l4 * (-1.570796325802803));
$l6 = $l4 * (9.920935739593517E-10);
$l1 = $l5 - $l6;
$t0 = (((int)(((\abs($l1)) >= (3.0517578125E-5)))) === 0);
if ($t0) { break 1; }
$l5 = (($l5 - $l1) - $l6) + ($l4 * (-5.721188726109832E-18));
$l6 = $l1 + $l5;
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 32, $l5 + ($l1 - $l6));
$l2 = 1;
} while (false);
__storeI328($l0 + 16, $l2);
__storeF64($l0, $l4);
__storeI64($l0 + 8, (\unpack('q', \pack('e', $l3))[1]) & 3);
}
}
