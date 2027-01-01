<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F532 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
do {
$t0 = ((\abs($l2)) <= (0.001));
if ($t0) { break 1; }
$t1 = __loadF64($l1);
$l3 = $t1;
F113::run($l0, $l1, $l2, 0.0);
__storeF64($l1, $l3);
} while (false);
}
}
