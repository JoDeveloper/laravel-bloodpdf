<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1963 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = __fdiv(($l1 + (16.0)), (116.0));
$l3 = $l5 + (__fdiv($l3, (-200.0)));
$l6 = $l3 * ($l3 * $l3);
do {
$l2 = (__fdiv($l2, (500.0))) + $l5;
$l7 = $l2 * ($l2 * $l2);
$t0 = ($l7 > (0.008856451679035631));
if ($t0) { break 1; }
$l7 = __fdiv((($l2 * (116.0)) + (-16.0)), (903.2962962962963));
} while (false);
do {
$t1 = ($l6 > (0.008856451679035631));
if ($t1) { break 1; }
$l6 = __fdiv((($l3 * (116.0)) + (-16.0)), (903.2962962962963));
} while (false);
F1967::run(($l4 + 24) & 0xFFFFFFFF, $l7 * (0.9642956764295677), (($l1 > (8.0))) ? ($l5 * ($l5 * $l5)) : (__fdiv($l1, (903.2962962962963))), $l6 * (0.8251046025104602));
$t2 = __loadF64($l4 + 24);
$t3 = __loadF64($l4 + 32);
$t4 = __loadF64($l4 + 40);
F1965::run($l4, $t2, $t3, $t4);
$t5 = __loadF64($l4);
$l5 = $t5;
$t6 = __loadF64($l4 + 8);
$l1 = $t6;
$t7 = __loadF64($l4 + 16);
__storeF64($l0 + 16, $t7);
__storeF64($l0 + 8, $l1);
__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
